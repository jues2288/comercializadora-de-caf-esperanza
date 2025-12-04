<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

$movimientos = $conn->query("
  SELECT m.*, p.nombre AS producto_nombre, 
         so.nombre AS sede_origen_nombre, 
         sd.nombre AS sede_destino_nombre
  FROM movimientos m
  INNER JOIN productos p ON m.producto_id = p.id
  LEFT JOIN sedes so ON m.sede_origen = so.id
  LEFT JOIN sedes sd ON m.sede_destino = sd.id
  ORDER BY m.fecha DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historial de Movimientos</title>
  <link rel="stylesheet" href="../public/assets/css/estilos.css">
  <link rel="icon" type="image/png" href="../public/assets/img/coffe1.png">
</head>
<body>
  <h2>📜 Historial de Movimientos</h2>
  <a href="panel.php" class="btn-volver">⬅ Volver</a>

  <table border="1" cellpadding="8">
    <tr>
      <th>ID</th>
      <th>Producto</th>
      <th>Tipo</th>
      <th>Cantidad</th>
      <th>Sede Origen</th>
      <th>Sede Destino</th>
      <th>Fecha</th>
    </tr>
    <?php while ($m = $movimientos->fetch_assoc()): ?>
    <tr>
      <td><?= $m['id'] ?></td>
      <td><?= htmlspecialchars($m['producto_nombre']) ?></td>
      <td><?= ucfirst($m['tipo']) ?></td>
      <td><?= $m['cantidad'] ?></td>
      <td><?= $m['sede_origen_nombre'] ?? '—' ?></td>
      <td><?= $m['sede_destino_nombre'] ?? '—' ?></td>
      <td><?= $m['fecha'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
