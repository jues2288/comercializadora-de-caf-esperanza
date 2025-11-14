<?php
include("../config/conexion.php");

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];
    $sede_id = !empty($_POST['sede_id']) ? intval($_POST['sede_id']) : NULL;

    // Si el usuario es admin, no necesita sede
    if ($rol === 'admin') {
        $sede_id = NULL;
    }

    // Verificar si ya existe el correo
    $check = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $mensaje = "⚠️ Ya existe un usuario con ese correo.";
    } else {
        // Registrar usuario
        $query = $conn->prepare("INSERT INTO usuarios (nombre, email, password, rol, sede_id) VALUES (?, ?, ?, ?, ?)");
        $query->bind_param("ssssi", $nombre, $email, $password, $rol, $sede_id);

        if ($query->execute()) {
            $mensaje = "✅ Usuario registrado correctamente.";
        } else {
            $mensaje = "❌ Error al registrar: " . $conn->error;
        }
    }

    $check->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Usuario</title>
  <link rel="stylesheet" href="./assets/css/estilos.css">
  <<link rel="icon" type="image/png" href="assets/img/coffe1.png">
  <style>
    body {
      background-color: #f6f8fa;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .contenedor-login {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 350px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    input, select {
      width: 100%;
      padding: 8px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #0078d7;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }

    button:hover {
      background-color: #0078d7;
    }

    p {
      text-align: center;
      color: #d9534f;
    }
  </style>
</head>
<body>
  <div class="contenedor-login">
    <h2>📝 Registrar Usuario</h2>

    <?php if (!empty($mensaje)) echo "<p>$mensaje</p>"; ?>

    <form method="POST">
      <label>Nombre:</label>
      <input type="text" name="nombre" required>

      <label>Email:</label>
      <input type="email" name="email" required>

      <label>Contraseña:</label>
      <input type="password" name="password" required>

      <label>Rol:</label>
      <select name="rol" required onchange="toggleSede(this.value)">
        <option value="">Seleccione...</option>
        <option value="admin">Administrador</option>
        <option value="sede">Sede</option>
      </select>

      <div id="sedeBox">
        <label>Sede:</label>
        <select name="sede_id">
          <option value="">Seleccione una sede</option>
          <?php
          $res = $conn->query("SELECT id, nombre FROM sedes");
          while ($row = $res->fetch_assoc()) {
              echo "<option value='{$row['id']}'>{$row['nombre']}</option>";
          }
          ?>
        </select>
      </div>

      <button type="submit">Registrar</button>
    </form>

    <p style="margin-top: 10px;"><a href="login.php">🔑 Iniciar sesión</a></p>
  </div>

  <script>
    function toggleSede(rol) {
      const box = document.getElementById('sedeBox');
      box.style.display = (rol === 'sede') ? 'block' : 'none';
    }
    // Ocultar sede al cargar
    toggleSede("");
  </script>
</body>
</html>
