<?php

require_once __DIR__ . '/../config/conexion.php';

// Verificar si el usuario es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Buscar la sede principal (puedes cambiar el nombre si es distinto)
$sedeCentral = $conn->query("SELECT id FROM sedes WHERE nombre = 'Sede Central' LIMIT 1")->fetch_assoc();

$sede_id = $sedeCentral ? $sedeCentral['id'] : 0;

if ($sede_id === 0) {
    die("⚠️ No se encontró la sede principal en la base de datos.");
}

$mensaje = "";

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = $_POST['producto_id'] ?? 0;
    $nueva_cantidad = $_POST['cantidad'] ?? 0;

    if ($producto_id && $nueva_cantidad >= 0) {
        $stmt = $conn->prepare("UPDATE productos SET cantidad = ? WHERE id = ? AND sede_id = ?");
        $stmt->bind_param("iii", $nueva_cantidad, $producto_id, $sede_id);
        $stmt->execute();

        $mensaje = "✅ Cantidad actualizada correctamente.";
    } else {
        $mensaje = "⚠️ Selecciona un producto y una cantidad válida.";
    }
}

// Obtener productos solo de la sede central
$productos = $conn->prepare("SELECT id, nombre, cantidad FROM productos WHERE sede_id = ? ORDER BY nombre");
$productos->bind_param("i", $sede_id);
$productos->execute();
$resultado = $productos->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Cantidad - Sede Principal</title>
    <link rel="stylesheet" href="../assets/css/admin/actualizar_cantidad.css">
    <link rel="icon" type="image/png" href="../assets/img/coffe1.png">
</head>
<body>
    <div class="container">
        <h1>Actualizar Cantidad (Sede Principal)</h1>

        <?php if (!empty($mensaje)): ?>
            <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Producto:</label>
            <select name="producto_id" required>
                <option value="">Seleccione un producto</option>
                <?php while ($p = $resultado->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= htmlspecialchars($p['nombre']) ?> (<?= $p['cantidad'] ?> actuales)
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Nueva Cantidad:</label>
            <input type="number" name="cantidad" min="0" required>

            <button type="submit">Actualizar Cantidad</button>
        </form>

        <a href="../admin/panelA.php">⬅ Volver al Panel</a>
    </div>
</body>
</html>
