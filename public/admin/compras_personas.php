<?php
include("../../config/conexion.php");

// Obtener la fecha (por defecto hoy)
$fecha_busqueda = $_GET['fecha'] ?? date('Y-m-d');

// Validar formato de fecha
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_busqueda)) {
    $fecha_busqueda = date('Y-m-d');
}

// 🔹 Consulta principal con parámetros preparados
$stmt = $conn->prepare("
    SELECT nombre, apellido, cedula, tipo_cafe, peso, valor_kilo, total, fecha
    FROM compras_cafe
    WHERE DATE(fecha) = ?
    ORDER BY fecha DESC
");
$stmt->bind_param("s", $fecha_busqueda);
$stmt->execute();
$result = $stmt->get_result();

// 🔹 Total general pagado del día
$stmt_total = $conn->prepare("
    SELECT SUM(total) AS total_pagado
    FROM compras_cafe
    WHERE DATE(fecha) = ?
");
$stmt_total->bind_param("s", $fecha_busqueda);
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
    <h2>👥 Registro de Compras de Café por Persona</h2>

    <form method="GET" class="form-fecha">
      <label for="fecha">Selecciona una fecha:</label>
      <input type="date" id="fecha" name="fecha" value="<?= htmlspecialchars($fecha_busqueda) ?>" required>
      <button type="submit" class="btn-buscar">Buscar</button>
      <a href="panel.php" class="btn-volver">⬅ Volver</a>
    </form>

    <h3>Compras registradas el <span><?= htmlspecialchars($fecha_busqueda) ?></span></h3>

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
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="8">No hay compras registradas en esta fecha.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="total-general">
      💰 <strong>Total pagado el <?= htmlspecialchars($fecha_busqueda) ?>:</strong>
      <span>$<?= number_format($total_pagado, 0) ?></span>
    </div>

    <div class="acciones">
      <button onclick="window.print()" class="btn-pdf">📄 Exportar a PDF</button>
      <button onclick="exportarExcel()" class="btn-excel">📊 Exportar a Excel</button>
    </div>
  </div>

  <script>
  // Exportar tabla a Excel (versión mejorada con título y totales)
  function exportarExcel() {
    const fecha = "<?= $fecha_busqueda ?>";
    const tabla = document.getElementById('tabla-compras').outerHTML;
    const contenido = `
      <html>
        <head><meta charset="UTF-8"></head>
        <body>
          <h2>Registro de Compras de Café por Persona - ${fecha}</h2>
          ${tabla}
          <p><strong>Total pagado:</strong> $<?= number_format($total_pagado, 0) ?></p>
        </body>
      </html>`;
    
    const blob = new Blob([contenido], { type: 'application/vnd.ms-excel' });
    const enlace = document.createElement('a');
    enlace.href = URL.createObjectURL(blob);
    enlace.download = 'compras_cafe_' + fecha + '.xls';
    enlace.click();
  }
  </script>
</body>
</html>
