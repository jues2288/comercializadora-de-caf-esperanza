<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'sede') {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/conexion.php";

$sede_id = $_SESSION['usuario']['sede_id'];

// Obtener productos de la sede
$productos = $conn->query("SELECT id, nombre, cantidad FROM productos WHERE sede_id = $sede_id");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = $_POST['producto_id'];
    $cantidad = $_POST['cantidad'];

    // Obtener cantidad actual
    $res = $conn->query("SELECT cantidad FROM productos WHERE id = $producto_id AND sede_id = $sede_id");
    $row = $res->fetch_assoc();
    $cantidad_actual = $row['cantidad'];

    if ($cantidad > 0 && $cantidad <= $cantidad_actual) {
        // Registrar movimiento
        $stmt = $conn->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, sede_id) VALUES (?, 'salida', ?, ?)");
        $stmt->bind_param("iii", $producto_id, $cantidad, $sede_id);
        $stmt->execute();

        // Actualizar inventario
        $conn->query("UPDATE productos SET cantidad = cantidad - $cantidad WHERE id = $producto_id AND sede_id = $sede_id");

        $mensaje = "Salida registrada correctamente.";
    } else {
        $mensaje = "Cantidad inválida o mayor al inventario disponible.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Salida</title>
    <link rel="stylesheet" href="../assets/css/sede/registro_salida.css">
    <link rel="icon" type="image/png" href="../assets/img/coffe1.png">
</head>
<body>
  <div class="contenedor">
    <h2>📤 Registrar Salida de Productos</h2>

    <?php if (isset($mensaje)) echo "<p>$mensaje</p>"; ?>

    <form method="POST">
        <label>Producto:</label>
        <select name="producto_id" required>
            <?php while ($p = $productos->fetch_assoc()): ?>
                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?> (<?= $p['cantidad'] ?> disponibles)</option>
            <?php endwhile; ?>
        </select>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" min="1" required>

        <button type="submit">Registrar Salida</button>
    </form>

    <a href="panel.php">⬅️ Volver al Panel</a>
  </div>
</body>
</html>

