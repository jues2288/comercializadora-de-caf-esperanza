<?php

require_once __DIR__ . '/../config/conexion.php';

// Verificar que el usuario sea administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $cantidad = isset($_POST['cantidad']) ? (int) $_POST['cantidad'] : 0;
    $sede_id = isset($_POST['sede_id']) ? (int) $_POST['sede_id'] : 0;

    if ($nombre !== '' && $sede_id > 0) {
        // Verificar si el producto ya existe en la sede
        $check = $conn->prepare("SELECT id, cantidad FROM productos WHERE nombre = ? AND sede_id = ?");
        $check->bind_param("si", $nombre, $sede_id);
        $check->execute();
        $resultado = $check->get_result();

        if ($resultado->num_rows > 0) {
            // Actualizar cantidad si ya existe
            $producto = $resultado->fetch_assoc();
            $producto_id = $producto['id'];
            $nuevaCantidad = $producto['cantidad'] + max(0, $cantidad);

            $update = $conn->prepare("UPDATE productos SET cantidad = ? WHERE id = ?");
            $update->bind_param("ii", $nuevaCantidad, $producto_id);
            $update->execute();
        } else {
            // Insertar nuevo producto
            $insert = $conn->prepare("INSERT INTO productos (nombre, cantidad, sede_id) VALUES (?, ?, ?)");
            $insert->bind_param("sii", $nombre, $cantidad, $sede_id);
            $insert->execute();
            $producto_id = $conn->insert_id;
        }

        // Registrar movimiento (verificando si la tabla tiene columna 'fecha')
        $columnas = [];
        $colsResult = $conn->query("SHOW COLUMNS FROM movimientos");
        while ($col = $colsResult->fetch_assoc()) {
            $columnas[] = $col['Field'];
        }

        if (in_array('fecha', $columnas)) {
            $stmtMov = $conn->prepare("INSERT INTO movimientos (tipo, producto_id, cantidad, sede_id, fecha) VALUES ('entrada', ?, ?, ?, NOW())");
            $stmtMov->bind_param("iii", $producto_id, $cantidad, $sede_id);
        } else {
            $stmtMov = $conn->prepare("INSERT INTO movimientos (tipo, producto_id, cantidad, sede_id) VALUES ('entrada', ?, ?, ?)");
            $stmtMov->bind_param("iii", $producto_id, $cantidad, $sede_id);
        }
        $stmtMov->execute();

        $mensaje = "✅ Producto registrado correctamente.";
    } else {
        $mensaje = "⚠️ Por favor completa todos los campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Producto - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin/registro_productos.css">
    <link rel="icon" type="image/png" href="../assets/img/coffe1.png">
</head>
<body>
    <div class="container">
        <h1>Registrar Producto (Administrador)</h1>

        <?php if (!empty($mensaje)): ?>
            <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Nombre del Producto:</label>
            <input type="text" name="nombre" required>

            <label>Cantidad:</label>
            <input type="number" name="cantidad" min="0" required>

            <label>Sede:</label>
            <select name="sede_id" required>
                <option value="">Seleccione una sede</option>
                <?php
                $sedes = $conn->query("SELECT id, nombre FROM sedes ORDER BY nombre");
                while ($s = $sedes->fetch_assoc()) {
                    echo "<option value='{$s['id']}'>" . htmlspecialchars($s['nombre']) . "</option>";
                }
                ?>
            </select>

            <button type="submit">Registrar Producto</button>
        </form>

        <a href="../admin/panelA.php">⬅️ Volver al Panel</a>
    </div>
</body>
</html>
