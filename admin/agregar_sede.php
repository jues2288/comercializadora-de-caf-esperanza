<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}
include("../config/conexion.php");

// Verificar que el usuario tenga rol de administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    if ($nombre === '' || $direccion === '') {
        $mensaje = "⚠️ Todos los campos son obligatorios.";
    } else {
        $stmt = $conn->prepare("INSERT INTO sedes (nombre, direccion) VALUES (?, ?)");
        $stmt->bind_param("ss", $nombre, $direccion);

        if ($stmt->execute()) {
            $mensaje = "✅ Sede agregada correctamente.";
        } else {
            $mensaje = "❌ Error al agregar la sede: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Sede</title>
    <link rel="stylesheet" href="../public/assets/css/admin/registro_sede.css">
    <link rel="icon" type="image/png" href="../public/assets/img/coffe1.png">
</head>
<body>
    <div class="container">
        <h1>🏢 Agregar Nueva Sede</h1>

        <?php if (!empty($mensaje)): ?>
            <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Nombre de la Sede:</label>
            <input type="text" name="nombre" required>

            <label>Dirección:</label>
            <textarea name="direccion" rows="2" required></textarea>

            <button type="submit">Guardar Sede</button>
        </form>

        <a href="panel.php" class="btn-volver">⬅️ Volver al Panel</a>
    </div>
</body>
</html>
