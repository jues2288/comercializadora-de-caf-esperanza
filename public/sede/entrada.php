<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'sede') {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/conexion.php";

$sede_id = $_SESSION['usuario']['sede_id'];
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $cantidad = isset($_POST['cantidad']) ? (int) $_POST['cantidad'] : 0;

    if ($nombre !== '' && $cantidad >= 0) { // 🔹 Acepta 0 también
        // Verificar si el producto ya existe en la sede
        $check = $conn->prepare("SELECT id, cantidad FROM productos WHERE nombre = ? AND sede_id = ?");
        $check->bind_param("si", $nombre, $sede_id);
        $check->execute();
        $resultado = $check->get_result();

        if ($resultado->num_rows > 0) {
            $producto = $resultado->fetch_assoc();
            $producto_id = $producto['id'];
            $nuevaCantidad = $producto['cantidad'] + $cantidad;

            $update = $conn->prepare("UPDATE productos SET cantidad = ? WHERE id = ?");
            $update->bind_param("ii", $nuevaCantidad, $producto_id);
            $update->execute();
        } else {
            $insert = $conn->prepare("INSERT INTO productos (nombre, cantidad, sede_id) VALUES (?, ?, ?)");
            $insert->bind_param("sii", $nombre, $cantidad, $sede_id);
            $insert->execute();
            $producto_id = $conn->insert_id;
        }

        // Registrar movimiento
        $stmtMov = $conn->prepare("INSERT INTO movimientos (tipo, producto_id, cantidad, sede_id, fecha) VALUES ('entrada', ?, ?, ?, NOW())");
        $stmtMov->bind_param("iii", $producto_id, $cantidad, $sede_id);
        $stmtMov->execute();

        $mensaje = "✅ Entrada registrada correctamente.";
    } else {
        $mensaje = "⚠️ Por favor, completa todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Entrada - Sede</title>
    <link rel="stylesheet" href="../assets/css/sede/registro_producto.css">
    <link rel="icon" type="image/png" href="../assets/img/coffe1.png">
</head>
<body>
    <div class="contenedor">
        <h1>📥 Registrar Entrada de Producto</h1>

        <?php if (!empty($mensaje)): ?>
            <p><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Nombre del Producto:</label><br>
            <input type="text" name="nombre" required><br><br>

            <label>Cantidad:</label><br>
            <input type="number" name="cantidad" min="0" required><br><br>

            <button type="submit">Registrar Entrada</button>
        </form>

        <br>
        <a href="panel.php">⬅️ Volver al Panel</a>
    </div>
</body>
</html>
