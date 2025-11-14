<?php
require_once "../../config/conexion.php";

// Verificar que se haya pasado el ID de la persona o compra
$persona_id = $_GET['persona_id'] ?? null;
$fecha = $_GET['fecha'] ?? date('Y-m-d');

if (!$persona_id) {
    die("⚠️ No se especificó un vendedor válido.");
}

// Consultar datos personales desde compras_cafe (si no hay tabla 'personas')
$stmt = $conn->prepare("SELECT nombre, apellido, cedula FROM compras_cafe WHERE persona_id = ? LIMIT 1");
$stmt->bind_param("i", $persona_id);
$stmt->execute();
$persona = $stmt->get_result()->fetch_assoc();

if (!$persona) {
    die("❌ No se encontró la persona.");
}

// Consultar todas las compras de ese día
$query = $conn->prepare("
    SELECT tipo_cafe AS producto, peso_total AS peso, valor_kilo, (peso_total * valor_kilo) AS total
    FROM compras_cafe
    WHERE persona_id = ? AND DATE(fecha) = ?
");
$query->bind_param("is", $persona_id, $fecha);
$query->execute();
$compras = $query->get_result();

// Calcular total general
$total_general = 0;
$detalle = [];
while ($fila = $compras->fetch_assoc()) {
    $detalle[] = $fila;
    $total_general += $fila['total'];
}

// Formatear fecha y hora
$fecha_impresion = date("d/m/Y h:i A");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ticket de Compra - Café Esperanza</title>
<link rel="stylesheet" href="../assets/css/ticket_compra.css">
</head>
<body>
    <h2>COMERCIALIZADORA<br>CAFÉ ESPERANZA</h2>
    <p class="subtitulo">NIT: 900.XXX.XXX-1</p>
    <p class="subtitulo">📍 Pescador - Cauca</p>
    <hr>

    <p><strong>Vendedor:</strong><br>
    <?= htmlspecialchars($persona['nombre'] . ' ' . $persona['apellido']) ?><br>
    <strong>Cédula:</strong> <?= htmlspecialchars($persona['cedula']) ?></p>

    <p><strong>Fecha:</strong> <?= $fecha_impresion ?></p>
    <hr>

    <table>
        <tr>
            <th>Producto</th>
            <th>Peso (kg)</th>
            <th>$/kg</th>
            <th>Total</th>
        </tr>
        <?php if (!empty($detalle)): ?>
            <?php foreach ($detalle as $d): ?>
            <tr>
                <td><?= strtoupper(htmlspecialchars($d['producto'])) ?></td>
                <td><?= number_format($d['peso'], 2) ?></td>
                <td>$<?= number_format($d['valor_kilo'], 0) ?></td>
                <td>$<?= number_format($d['total'], 0) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4" style="text-align:center;">Sin registros</td></tr>
        <?php endif; ?>
    </table>

    <hr>
    <p class="total">TOTAL GENERAL: $<?= number_format($total_general, 0) ?></p>
    <hr>
    <footer>
        <p>Gracias por su entrega 🌿<br>Comercializadora Café Esperanza</p>
    </footer>

    <button onclick="window.print()">🖨️ Imprimir Ticket</button>
</body>
</html>
