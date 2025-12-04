<?php
require_once __DIR__ . '/../config/conexion.php';

$sede_id = $_SESSION['usuario']['sede_id'];

// ------------------------------
// OBTENER FILTROS
// ------------------------------
$fecha_busqueda = $_GET['fecha'] ?? date('Y-m-d');
$cedula_busqueda = $_GET['cedula'] ?? "";

// Validar formato de fecha
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_busqueda)) {
    $fecha_busqueda = date('Y-m-d');
}

// ------------------------------
// CONSULTA PRINCIPAL (INCLUYE GRUPO Y FACTURA)
// ------------------------------
$query = "
    SELECT id, nombre, apellido, cedula, tipo_cafe, peso, valor_kilo, total, fecha, factura, grupo
    FROM compras_cafe 
    WHERE sede_id = ?
";

$paramTypes = "i";
$params = [ $sede_id ];

if (!empty($cedula_busqueda)) {
    $query .= " AND cedula = ? ORDER BY fecha DESC";
    $paramTypes .= "s";
    $params[] = $cedula_busqueda;
} else {
    $query .= " AND DATE(fecha) = ? ORDER BY fecha DESC";
    $paramTypes .= "s";
    $params[] = $fecha_busqueda;
}

$stmt = $conn->prepare($query);
$stmt->bind_param($paramTypes, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// ------------------------------
// TOTAL PAGADO
// ------------------------------
if (!empty($cedula_busqueda)) {
    $stmt_total = $conn->prepare("
        SELECT SUM(total) AS total_pagado 
        FROM compras_cafe 
        WHERE cedula = ? AND sede_id = ?
    ");
    $stmt_total->bind_param("si", $cedula_busqueda, $sede_id);
} else {
    $stmt_total = $conn->prepare("
        SELECT SUM(total) AS total_pagado 
        FROM compras_cafe 
        WHERE DATE(fecha) = ? AND sede_id = ?
    ");
    $stmt_total->bind_param("si", $fecha_busqueda, $sede_id);
}

$stmt_total->execute();
$res_total = $stmt_total->get_result();
$total_pagado = $res_total->fetch_assoc()['total_pagado'] ?? 0;

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Compras de Café por Persona</title>
  <link rel="stylesheet" href="../assets/css/admin/compras_personas.css">
  <link rel="icon" type="image/png" href="../assets/img/coffe1.png">
</head>
<body>
  <div class="reporte-container">
    <h2>👥 Registro de Compras de Café</h2>

    <!-- FORMULARIO DE BÚSQUEDA -->
    <form method="GET" class="form-fecha">
      <div>
        <label for="fecha">Buscar por fecha:</label>
        <input type="date" id="fecha" name="fecha" value="<?= htmlspecialchars($fecha_busqueda) ?>">
      </div>

      <div>
        <label for="cedula">Buscar por cédula:</label>
        <input type="text" id="cedula" name="cedula" placeholder="Ej: 123456789" value="<?= htmlspecialchars($cedula_busqueda) ?>">
      </div>

      <button type="submit" class="btn-buscar">Buscar</button>
      <a href="../admin/panelA.php" class="btn-volver">⬅ Volver</a>
    </form>

    <h3>
      Resultados 
      <?php if (!empty($cedula_busqueda)): ?>
        para la cédula <span><?= htmlspecialchars($cedula_busqueda) ?></span>
      <?php else: ?>
        del día <span><?= htmlspecialchars($fecha_busqueda) ?></span>
      <?php endif; ?>
    </h3>

    <table id="tabla-compras">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Cédula</th>
          <th>Tipo de Café</th>
          <th>Peso (kg)</th>
          <th>Valor Kilo</th>
          <th>Total Pagado</th>
          <th>Hora</th>
          <th>Grupo</th>
          <th>Factura</th>
          <th>Recibo</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['nombre']) ?></td>
            <td><?= htmlspecialchars($row['apellido']) ?></td>
            <td><?= htmlspecialchars($row['cedula']) ?></td>
            <td><?= strtoupper(htmlspecialchars($row['tipo_cafe'])) ?></td>
            <td><?= number_format($row['peso'], 2) ?></td>
            <td>$<?= number_format($row['valor_kilo'], 0) ?></td>
            <td><strong>$<?= number_format($row['total'], 0) ?></strong></td>
            <td><?= date('H:i:s', strtotime($row['fecha'])) ?></td>

            <td><?= strtoupper(htmlspecialchars($row['grupo'])) ?></td>
            <td><?= htmlspecialchars($row['factura']) ?></td>

            <!-- 🔹 BOTÓN ACTUALIZADO (ENVÍA FACTURA Y GRUPO AL PDF) -->
            <td>
                <a class="btn-recibo" 
                   href="recibo.php?factura=<?= $row['factura'] ?>&grupo=<?= $row['grupo'] ?>" 
                   target="_blank">📄 Descargar</a>
            </td>

          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="11">No hay compras registradas.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="total-general">
      💰 <strong>Total:</strong>
      <span>$<?= number_format($total_pagado, 0) ?></span>
    </div>

    <div class="acciones">
      <button onclick="window.print()" class="btn-pdf">📄 Exportar a PDF</button>
      <button onclick="exportarExcel()" class="btn-excel">📊 Exportar a Excel</button>
    </div>
  </div>

  <script>
  function exportarExcel() {
    const tabla = document.getElementById('tabla-compras').outerHTML;
    const contenido = `
      <html>
        <head><meta charset="UTF-8"></head>
        <body>
          <h2>Registro de Compras de Café</h2>
          ${tabla}
          <p><strong>Total:</strong> $<?= number_format($total_pagado, 0) ?></p>
        </body>
      </html>`;
    
    const blob = new Blob([contenido], { type: 'application/vnd.ms-excel' });
    const enlace = document.createElement('a');
    enlace.href = URL.createObjectURL(blob);
    enlace.download = 'compras_cafe.xls';
    enlace.click();
  }
  </script>

</body>
</html>
