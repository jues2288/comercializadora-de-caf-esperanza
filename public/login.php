<?php
session_start();
require_once "../config/conexion.php";

// Si ya hay sesión iniciada, redirigir
if (isset($_SESSION['usuario']) && is_array($_SESSION['usuario'])) {
    if ($_SESSION['usuario']['rol'] === 'admin') {
        header("Location: ../public/admin/panelA.php");
    } else {
        header("Location: ../public/sede/panels.php");
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Consulta usuario por email
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $user = $resultado->fetch_assoc();

        // Verificamos la contraseña encriptada
        if (password_verify($password, $user['password'])) {
            // Guardamos la sesión
            $_SESSION['usuario'] = [
                'id' => $user['id'],
                'nombre' => $user['nombre'] ?? '',
                'email' => $user['email'],
                'rol' => $user['rol'],
                'sede_id' => $user['sede_id']
            ];

            // Redirigir según el rol
            if ($user['rol'] === 'admin') {
                header("Location: ../public/admin/panelA.php");
            } else {
                header("Location: ../public/sede/panels.php");
            }
            exit;
        } else {
            $error = "❌ Contraseña incorrecta.";
        }
    } else {
        $error = "❌ Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Inventario Multisede</title>
    <link rel="stylesheet" href="assets/css/login/login.css">
    <link rel="icon" type="image/png" href="assets/img/coffe1.png">

</head>
<body>
    <div class="contenedor">
        <h2>🔐 Iniciar Sesión</h2>

        <?php if (isset($error)): ?>
            <p style="color:red;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Email:</label><br>
            <input type="email" name="email" required><br><br>

            <label>Contraseña:</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit">Ingresar</button>
        </form>

       <!-- <p>¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p> -->
    </div>
</body>
</html>
