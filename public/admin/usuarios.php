<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/conexion.php";

$nombreUsuario = $_SESSION['usuario']['nombre'] ?? 'Administrador';

// Eliminar usuario
if (isset($_GET['eliminar'])) {
    $idEliminar = intval($_GET['eliminar']);
    $conn->query("DELETE FROM usuarios WHERE id = $idEliminar");
    header("Location: usuarios.php");
    exit;
}

// Cambiar rol
if (isset($_POST['cambiar_rol'])) {
    $id = intval($_POST['id']);
    $nuevoRol = $_POST['rol'];
    $stmt = $conn->prepare("UPDATE usuarios SET rol = ? WHERE id = ?");
    $stmt->bind_param("si", $nuevoRol, $id);
    $stmt->execute();
    header("Location: usuarios.php");
    exit;
}

// Obtener todos los usuarios
$result = $conn->query("SELECT id, nombre, email, rol FROM usuarios ORDER BY id ASC");
$usuarios = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="../assets/css/admin/usuarios.css">
    <link rel="icon" type="image/png" href="../assets/img/coffe1.png">

</head>
<body>
    <h1>Gestión de Usuarios</h1>
    <p>Bienvenido, <?= htmlspecialchars($nombreUsuario) ?></p>

    <nav>
        <a href="panel.php">Volver al Panel</a>
    </nav>

    <table border="1" cellpadding="5">
        <tr>
            
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($usuarios as $u): ?>
            <tr>
                
                <td><?= htmlspecialchars($u['nombre']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <select name="rol">
                            <option value="admin" <?= $u['rol'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="sede" <?= $u['rol'] === 'sede' ? 'selected' : '' ?>>Sede</option>
                        </select>
                        <button type="submit" name="cambiar_rol">Cambiar</button>
                    </form>
                </td>
                <td>
                    <a href="usuarios.php?eliminar=<?= $u['id'] ?>" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
