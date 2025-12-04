<?php
session_start();
include("../config/conexion.php");

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

$mensaje = "";

// Procesar traslado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = intval($_POST['producto_id']);
    $cantidad = intval($_POST['cantidad']);
    $sede_destino = intval($_POST['sede_destino']);

    // Obtener info del producto y sede origen
    $producto = $conn->query("SELECT * FROM productos WHERE id = $producto_id")->fetch_assoc();
    $sede_origen = $producto['sede_id'];

    if ($producto && $cantidad > 0 && $sede_destino && $sede_origen != $sede_destino) {
        if ($producto['cantidad'] >= $cantidad) {
            // Restar cantidad en sede origen
            $conn->query("UPDATE productos SET cantidad = cantidad - $cantidad WHERE id = $producto_id");

            // Verificar si el producto ya existe en la sede destino
            $verificar = $conn->prepare("SELECT id FROM productos WHERE nombre = ? AND sede_id = ?");
            $verificar->bind_param("si", $producto['nombre'], $sede_destino);
            $verificar->execute();
            $res = $verificar->get_result();

            if ($res->num_rows > 0) {
                $destinoProd = $res->fetch_assoc();
                $conn->query("UPDATE productos SET cantidad = cantidad + $cantidad WHERE id = {$destinoProd['id']}");
            } else {
                // Crear nuevo registro en sede destino
                $sql = $conn->prepare("INSERT INTO productos (nombre, descripcion, cantidad, precio, categoria, sede_id, fecha_ingreso)
                                       VALUES (?, ?, ?, ?, ?, ?, ?)");
                $fecha = date('Y-m-d');
                $sql->bind_param("ssidsis", $producto['nombre'], $producto['descripcion'], $cantidad, $producto['precio'], $producto['categoria'], $sede_destino, $fecha);
                $sql->execute();
            }

            // Registrar movimiento
            $fecha_mov = date('Y-m-d H:i:s');
            $mov = $conn->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, sede_origen, sede_destino, fecha)
                                   VALUES (?, 'traslado', ?, ?, ?, ?)");
            $mov->bind_param("iiiis", $producto_id, $cantidad, $sede_origen, $sede_destino, $fecha_mov);
            $mov->execute();

            $mensaje = "✅ Traslado realizado correctamente.";
        } else {
            $mensaje = "⚠️ No hay suficiente cantidad en la sede origen.";
        }
    } else {
        $mensaje = "⚠️ Datos inválidos o sede destino igual a la origen.";
    }
}

// Datos para formulario
$productos = $conn->query("SELECT p.id, p.nombre, s.nombre AS sede_nombre, p.cantidad
                           FROM productos p
                           INNER JOIN sedes s ON p.sede_id = s.id
                           ORDER BY s.nombre, p.nombre");

$sedes = $conn->query("SELECT * FROM sedes");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Traslado de Productos</title>
  <link rel="stylesheet" href="../public/assets/css/estilos.css">
  <link rel="icon" type="image/png" href="../public/assets/img/coffe1.png">
</head>
<body>
  <div class="contenedor-principal">
    <h2>🚚 Traslado de Productos</h2>
    <?php if ($mensaje) echo "<p>$mensaje</p>"; ?>

    <form method="POST">
      <label>Producto:</label>
      <select name="producto_id" required>
        <option value="">Seleccione un producto</option>
        <?php while ($p = $productos->fetch_assoc()): ?>
          <option value="<?= $p['id'] ?>">
            <?= htmlspecialchars($p['nombre']) ?> (<?= htmlspecialchars($p['sede_nombre']) ?> - <?= $p['cantidad'] ?> uds)
          </option>
        <?php endwhile; ?>
      </select>

      <label>Cantidad a trasladar:</label>
      <input type="number" name="cantidad" min="1" required>

      <label>Sede destino:</label>
      <select name="sede_destino" required>
        <option value="">Seleccione una sede</option>
        <?php while ($s = $sedes->fetch_assoc()): ?>
          <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nombre']) ?></option>
        <?php endwhile; ?>
      </select>

      <button type="submit">Ejecutar Traslado</button>
      <a href="panel.php" class="btn-volver">⬅ Volver al Panel</a>
    </form>
  </div>
</body>
</html>
