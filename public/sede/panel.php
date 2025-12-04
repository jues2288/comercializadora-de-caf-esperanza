<?php
session_start();

// Verificar que el usuario esté autenticado y sea de tipo sede
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'sede') {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/conexion.php";

$sede_id = $_SESSION['usuario']['sede_id'];
$nombreUsuario = $_SESSION['usuario']['nombre'] ?? 'Usuario';
$email = $_SESSION['usuario']['email'];

// Consultar información de la sede
$stmtSede = $conn->prepare("SELECT nombre FROM sedes WHERE id = ?");
$stmtSede->bind_param("i", $sede_id);
$stmtSede->execute();
$resultSede = $stmtSede->get_result();
$sede = $resultSede->fetch_assoc();
$nombreSede = $sede['nombre'] ?? 'Sede desconocida';

// Consultar productos de esa sede
$stmtProductos = $conn->prepare("
    SELECT id, nombre, cantidad 
    FROM productos 
    WHERE sede_id = ?
    ORDER BY nombre
");
$stmtProductos->bind_param("i", $sede_id);
$stmtProductos->execute();
$resultProductos = $stmtProductos->get_result();
$productos = $resultProductos->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Sede - <?= htmlspecialchars($nombreSede) ?></title>
    <link rel="stylesheet" href="../assets/css/sede/panelsede.css">
    <link rel="icon" type="image/png" href="../assets/img/coffe1.png">
</head>
<body>
    <div class="contenedor">
        <h1>🏢 Panel de Sede</h1>
        <h2>Bienvenido, <?= htmlspecialchars($nombreUsuario) ?> 👋</h2>
        <p><strong>Sede:</strong> <?= htmlspecialchars($nombreSede) ?></p>
        

        <nav>
            <ul>
                <li><a href="entrada.php">📥 Registrar Entrada</a></li>
                <li><a href="salida.php">📤 Registrar Salida</a></li>
                <li><a href="actualizar_cantidad.php">📤 Actualizar Cantidad</a></li>
                <li><a href="../admin/compras_personas.php">👥 Vendedores</a></li>
                <li><a href="../admin/resumen_diario.php">🫘 Compras de Café</a></li>
                <li><a href="../logout.php">🚪 Cerrar Sesión</a></li>
            </ul>
        </nav>

        <h3>📊 Inventario de esta Sede</h3>
        <?php if (count($productos) > 0): ?>
            <table border="1" cellpadding="8">
                <tr>
                    
                    <th>Producto</th>
                    <th>Cantidad</th>
                </tr>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td><?= $p['cantidad'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No hay productos registrados en esta sede.</p>
        <?php endif; ?>
    </div>
</body>
</html>
