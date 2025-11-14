<?php
session_start();
include("../../config/conexion.php");

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'sede') {
    header("Location: ../login.php");
    exit;
}

$sede_id = $_SESSION['usuario']['sede_id'];
$sede_nombre = $_SESSION['usuario']['sede_nombre'];

$productos = $conn->query("SELECT nombre, descripcion, cantidad, precio, categoria FROM productos WHERE sede_id = $sede_id ORDER BY nombre");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inventario - <?= htmlspecialchars($sede_nombre) ?></title>
  <link rel="stylesheet" href="../assets/css/estilos.css">
  <link rel="icon" type="image/png" href="../assets/img/coffe1.png">
</head>
<body>
  <h2>📦 Inventario - <?= htmlspecialchars($sede_nombre) ?></h2>
  <a href="panel.php" class="btn-volver">⬅ Volver</a>
  <table border="1" cellpadding="8">
    <tr>
      <th>Nombre</th>
      <th>Descripción</th>
      <th>Categoría</th>
      <th>Cantidad</th>
      <th>Precio</th>
    </tr>
    <?php while ($p = $productos->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($p['nombre']) ?></td>
      <td><?= htmlspecialchars($p['descripcion']) ?></td>
      <td><?= htmlspecialchars($p['categoria']) ?></td>
      <td><?= $p['cantidad'] ?></td>
      <td>$<?= number_format($p['precio'], 2) ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
