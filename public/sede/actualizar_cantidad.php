<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'sede') {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/conexion.php";

$sede_id = $_SESSION['usuario']['sede_id'];
$mensaje = "";

// --- Procesar actualización ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = (int) $_POST['producto_id'];
    $nueva_cantidad = (int) $_POST['nueva_cantidad'];

    if ($producto_id > 0 && $nueva_cantidad >= 0) {
        // Actualizar cantidad
        $update = $conn->prepare("UPDATE productos SET cantidad = ? WHERE id = ? AND sede_id = ?");
        $update->bind_param("iii", $nueva_cantidad, $producto_id, $sede_id);

        if ($update->execute()) {
            // Registrar en movimientos
            $stmtMov = $conn->prepare("INSERT INTO movimientos (tipo, producto_id, cantidad, sede_id, fecha) VALUES ('actualización', ?, ?, ?, NOW())");
            $stmtMov->bind_param("iii", $producto_id, $nueva_cantidad, $sede_id);
            $stmtMov->execute();

            $mensaje = "✅ Cantidad actualizada correctamente.";
        } else {
            $mensaje = "❌ Error al actualizar la cantidad.";
        }
    } else {
        $mensaje = "⚠️ Por favor selecciona un producto y una cantidad válida.";
    }
}

// Obtener lista de productos de la sede
$productos = $conn->query("SELECT id, nombre, cantidad FROM productos WHERE sede_id = '$sede_id' ORDER BY nombre ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualizar Cantidad</title>
  <link rel="stylesheet" href="../assets/css/sede/actualizar_cantidad.css">
  <link rel="icon" type="image/png" href="../assets/img/coffe1.png">
</head>
<body>
  <div class="contenedor">
    <h2>
    
      Actualizar Cantidad de Producto
    </h2>

    <form method="POST">
  <label>Producto:</label>
    <select name="producto_id" required>
        <?php while ($p = $productos->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?> (<?= $p['cantidad'] ?> disponibles)</option>
        <?php endwhile; ?>
    </select>

  <label for="cantidad">Nueva Cantidad:</label>
  <input type="number" id="cantidad" name="nueva_cantidad" required min="0">

  <button type="submit">Actualizar Cantidad</button>
</form>

    <a href="panel.php">⬅ Volver al Panel</a>
  </div>
</body>
</html>
