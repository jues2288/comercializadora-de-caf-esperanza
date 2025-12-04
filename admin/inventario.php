<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

$productos = $conn->query("
  SELECT p.*, s.nombre AS sede_nombre
  FROM productos p
  INNER JOIN sedes s ON p.sede_id = s.id
  ORDER BY s.nombre, p.nombre
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inventario General</title>
  <link rel="stylesheet" href="../public/assets/css/estilos.css">
  <link rel="icon" type="image/png" href="../public/assets/img/coffe1.png">
</head>
<body>
  <h2>📋 Inventario General</h2>
  <a href="panel.php" class="btn-volver">⬅ Volver</a>

  <table border="1" cellpadding="8">
    <tr>
      <th>ID</th>
      <th>Producto</th>
      <th>Categoría</th>
      <th>Cantidad</th>
      <th>Precio</th>
      <th>Sede</th>
      <th>Fecha Ingreso</th>
    </tr>
    <?php while ($p = $productos->fetch_assoc()): ?>
    <tr>
      <td><?= $p['id'] ?></td>
      <td><?= htmlspecialchars($p['nombre']) ?></td>
      <td><?= htmlspecialchars($p['categoria']) ?></td>
      <td><?= $p['cantidad'] ?></td>
      <td>$<?= number_format($p['precio'], 2) ?></td>
      <td><?= htmlspecialchars($p['sede_nombre']) ?></td>
      <td><?= $p['fecha_ingreso'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
