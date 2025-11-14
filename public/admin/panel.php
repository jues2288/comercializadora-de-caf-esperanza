<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/conexion.php";

$nombreUsuario = $_SESSION['usuario']['nombre'] ?? 'Administrador';

// Consultar sedes
$sedesQuery = $conn->query("SELECT id, nombre FROM sedes ORDER BY nombre");
$sedes = $sedesQuery->fetch_all(MYSQLI_ASSOC);

// Consultar productos por sede
$productosQuery = $conn->query("
    SELECT p.id, p.nombre, p.cantidad, s.id AS sede_id, s.nombre AS sede
    FROM productos p
    INNER JOIN sedes s ON p.sede_id = s.id
    ORDER BY s.nombre, p.nombre
");
$productos = $productosQuery->fetch_all(MYSQLI_ASSOC);

// Agrupar productos por sede
$productosPorSede = [];
foreach ($productos as $p) {
    $productosPorSede[$p['sede']][] = $p;
}

// 🔽 Orden personalizado de sedes
$ordenDeseado = ['Sede Central', 'Canalón', 'A.Lopez', 'Pescador', 'Finca'];

$productosPorSedeOrdenado = [];
foreach ($ordenDeseado as $nombreSede) {
    if (isset($productosPorSede[$nombreSede])) {
        $productosPorSedeOrdenado[$nombreSede] = $productosPorSede[$nombreSede];
    }
}

// Usar el array ordenado
$productosPorSede = $productosPorSedeOrdenado;


// Calcular total general por producto
$totalesQuery = $conn->query("
    SELECT nombre, SUM(cantidad) AS total
    FROM productos
    GROUP BY nombre
    ORDER BY nombre
");
$totales = $totalesQuery->fetch_all(MYSQLI_ASSOC);

// 🔹 Calcular total global (suma de todos los productos de todas las sedes)
$totalGlobal = 0;
foreach ($totales as $t) {
    $totalGlobal += $t['total'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración - Inventario Multisede</title>
    <link rel="stylesheet" href="../assets/css/admin/paneladmin.css">
    <link rel="icon" type="image/png" href="../assets/img/coffe1.png">
</head>
<body>
    <div class="contenedor">
        <header>
            <div class="header-top">
                <h1>📦 Panel de Administración</h1>
                
            </div>

            <h2>Bienvenido, <?= htmlspecialchars($nombreUsuario) ?> 👋</h2>

            <nav>
                <ul>
                    <li><a href="agregar_producto.php">➕ Agregar Producto</a></li>
                    <li><a href="actualizar_cantidad_admin.php">🔄 Actualizar Cantidad</a></li>
                    <li><a href="agregar_sede.php">🏢 Agregar Sede</a></li>
                    <li><a href="usuarios.php">👥 Usuarios</a></li>
                    <li><a href="resumen_diario.php">🫘 Compras de Café</a></li>
                    <li><a href="compras_personas.php">👤 Vendedores</a></li>
                    <li><a href="../logout.php">🚪 Cerrar Sesión</a></li>
                </ul>
            </nav>
        </header>

        <main class="panel-central">
            <section class="seccion-sedes">
                <h2>📊 Inventario por Sede</h2>
                <?php if (!empty($productosPorSede)): ?>
                    <div class="grid-sedes">
                        <?php foreach ($productosPorSede as $sedeNombre => $listaProductos): ?>
                            <div class="tarjeta-sede">
                                <h3>🏢 <?= htmlspecialchars($sedeNombre) ?></h3>
                                <table>
                                    <tr>
                                        
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                    </tr>
                                    <?php foreach ($listaProductos as $p): ?>
                                        <tr>
                                            
                                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                                            <td><?= $p['cantidad'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>No hay productos registrados aún.</p>
                <?php endif; ?>
            </section>

            <aside class="seccion-totalidad">
                <h2>📈 Totales Generales</h2>
                <?php if (!empty($totales)): ?>
                    <table class="tabla-totalidad">
                        <tr>
                            <th>Producto</th>
                            <th>Total</th>
                        </tr>
                        <?php foreach ($totales as $t): ?>
                            <tr>
                                <td><?= htmlspecialchars($t['nombre']) ?></td>
                                <td><?= $t['total'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>No hay datos de totales.</p>
                <?php endif; ?>
            </aside>
        </main>
    </div>
</body>
</html>
