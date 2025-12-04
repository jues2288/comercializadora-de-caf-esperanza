<?php
session_start();
include("../../config/conexion.php");

// =============================
// VALIDAR SESIÓN Y SEDE
// =============================
if (!isset($_SESSION['usuario'])) {
    die("⛔ Acceso no autorizado.");
}

$sede_id = $_SESSION['usuario']['sede_id'] ?? null;

if (!$sede_id) {
    die("❌ No se detectó la sede del usuario.");
}

// =============================
// OBTENER FECHA
// =============================
$fecha_busqueda = $_GET['fecha'] ?? date('Y-m-d');

// Validar fecha
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_busqueda)) {
    $fecha_busqueda = date('Y-m-d');
}

// =============================
// CONSULTAS FILTRADAS POR SEDE
// =============================

// --- Totales de CAFÉ ---
$stmt_cafe = $conn->prepare("
    SELECT tipo_cafe, SUM(peso) AS total_peso
    FROM compras_cafe
    WHERE DATE(fecha) = ?
      AND sede_id = ?
      AND tipo_cafe NOT LIKE '%CACAO%'
    GROUP BY tipo_cafe
");
$stmt_cafe->bind_param("si", $fecha_busqueda, $sede_id);
$stmt_cafe->execute();
$result_cafe = $stmt_cafe->get_result();

// Total general café
$stmt_total_cafe = $conn->prepare("
    SELECT SUM(peso) AS total
    FROM compras_cafe
    WHERE DATE(fecha) = ?
      AND sede_id = ?
      AND tipo_cafe NOT LIKE '%CACAO%'
");
$stmt_total_cafe->bind_param("si", $fecha_busqueda, $sede_id);
$stmt_total_cafe->execute();
$total_cafe = $stmt_total_cafe->get_result()->fetch_assoc()['total'] ?? 0;


// --- Totales de CACAO ---
$stmt_cacao = $conn->prepare("
    SELECT tipo_cafe, SUM(peso) AS total_peso
    FROM compras_cafe
    WHERE DATE(fecha) = ?
      AND sede_id = ?
      AND tipo_cafe LIKE '%CACAO%'
    GROUP BY tipo_cafe
");
$stmt_cacao->bind_param("si", $fecha_busqueda, $sede_id);
$stmt_cacao->execute();
$result_cacao = $stmt_cacao->get_result();

// Total general cacao
$stmt_total_cacao = $conn->prepare("
    SELECT SUM(peso) AS total
    FROM compras_cafe
    WHERE DATE(fecha) = ?
      AND sede_id = ?
      AND tipo_cafe LIKE '%CACAO%'
");
$stmt_total_cacao->bind_param("si", $fecha_busqueda, $sede_id);
$stmt_total_cacao->execute();
$total_cacao = $stmt_total_cacao->get_result()->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte Diario Café y Cacao - Multisede</title>
  <link rel="stylesheet" href="../assets/css/admin/reporte_cafe.css">
  <link rel="icon" type="image/png" href="../assets/img/coffe1.png">
</head>
<body>
  <div class="reporte-container">
    <h2>📊 Reporte Diario de Compras (Café y Cacao)</h2>

    <form method="GET" class="form-fecha">
      <label for="fecha">Selecciona una fecha:</label>
      <input type="date" id="fecha" name="fecha" value="<?= htmlspecialchars($fecha_busqueda) ?>" required>
      <button type="submit" class="btn-buscar">Buscar</button>
      <a href="panel.php" class="btn-volver">⬅ Volver</a>
    </form>

    <h3>Compras registradas el <span><?= htmlspecialchars($fecha_busqueda) ?></span></h3>

    <!-- === CAFÉ === -->
    <h4>☕ Totales de Café</h4>
    <table id="tabla-cafe">
      <thead>
        <tr>
          <th>Tipo de Café</th>
          <th>Total (kg)</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result_cafe->num_rows > 0): ?>
          <?php while ($row = $result_cafe->fetch_assoc()): ?>
            <tr>
              <td><?= strtoupper(htmlspecialchars($row['tipo_cafe'])) ?></td>
              <td><?= number_format($row['total_peso'], 2) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="2">No hay registros de café para esta fecha.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <!-- === CACAO === -->
    <h4>🍫 Totales de Cacao</h4>
    <table id="tabla-cacao">
      <thead>
        <tr>
          <th>Tipo de Cacao</th>
          <th>Total (kg)</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result_cacao->num_rows > 0): ?>
          <?php while ($row = $result_cacao->fetch_assoc()): ?>
            <tr>
              <td><?= strtoupper(htmlspecialchars($row['tipo_cafe'])) ?></td>
              <td><?= number_format($row['total_peso'], 2) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="2">No hay registros de cacao para esta fecha.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <!-- === FINAL === -->
    <div class="totales-separados">
      <p><strong>☕ Total general de Café:</strong> <?= number_format($total_cafe, 2) ?> kg</p>
      <p><strong>🍫 Total general de Cacao:</strong> <?= number_format($total_cacao, 2) ?> kg</p>
    </div>

    <div class="acciones">
      <button onclick="window.print()" class="btn-pdf">📄 Exportar a PDF</button>
      <button onclick="exportarExcel()" class="btn-excel">📊 Exportar a Excel</button>
    </div>
  </div>

  <script>
  function exportarExcel() {
    const fecha = "<?= $fecha_busqueda ?>";
    const contenido = `
      <html>
        <head><meta charset="UTF-8"></head>
        <body>
          <h2>Reporte de Compras - ${fecha}</h2>
          <h3>Totales de Café</h3>
          ${document.getElementById('tabla-cafe').outerHTML}
          <h3>Totales de Cacao</h3>
          ${document.getElementById('tabla-cacao').outerHTML}
          <p><strong>☕ Total general de Café:</strong> <?= number_format($total_cafe, 2) ?> kg</p>
          <p><strong>🍫 Total general de Cacao:</strong> <?= number_format($total_cacao, 2) ?> kg</p>
        </body>
      </html>`;
    
    const blob = new Blob([contenido], { type: 'application/vnd.ms-excel' });
    const enlace = document.createElement('a');
    enlace.href = URL.createObjectURL(blob);
    enlace.download = `reporte_cafe_cacao_${fecha}.xls`;
    enlace.click();
  }
  </script>

</body>
</html>
