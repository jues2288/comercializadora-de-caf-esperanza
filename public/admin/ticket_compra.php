<?php
require_once "../../config/conexion.php";

// ID de la compra (porque no existe persona_id)
$compra_id = $_GET['id'] ?? null;

if (!$compra_id) {
    die("⚠️ No se especificó una compra válida.");
}

// Obtener la compra específica
$stmt = $conn->prepare("
    SELECT nombre, apellido, cedula, tipo_cafe, peso, valor_kilo, total, fecha
    FROM compras_cafe
    WHERE id = ?
");
$stmt->bind_param("i", $compra_id);
$stmt->execute();
$compra = $stmt->get_result()->fetch_assoc();

if (!$compra) {
    die("❌ No se encontró la compra.");
}

// Formato de fecha
$fecha_impresion = date("d/m/Y h:i A");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ticket de Compra - Café Esperanza</title>
<link rel="stylesheet" href="../assets/css/ticket_compra.css">
<link rel="icon" type="image/png" href="../assets/img/coffe1.png">
</head>
<body>
    <img src="../assets/img/logo.jpg" 
     alt="Logo Café Esperanza" 
     style="width:220px; display:block; margin-left:0; margin-top:5px;">

    <h3>MARIO SAUL TROCHEZ Y/O<br>COMERCIALIZADORA <br>LA ESPERANZA</h3>
    <p class="subtitulo">NIT: 10.487.968-0</p>
    <p class="subtitulo">CR 13 #1-25 BRR MORALES DUQUE</p>
    <p class="subtitulo">📍 Santander de Quilichao - Cauca</p>
    <hr>

    <p><strong>Vendedor:</strong><br>
    <?= $compra['nombre'] . " " . $compra['apellido'] ?><br>
    <strong>Cédula:</strong> <?= $compra['cedula'] ?></p>

    <p><strong>Fecha:</strong> <?= $fecha_impresion ?></p>
    <hr>

    <table>
        <tr>
            <th>Producto</th>
            <th>Peso (kg)</th>
            <th>$/kg</th>
            <th>Total</th>
        </tr>

        <tr>
            <td><?= strtoupper($compra['tipo_cafe']) ?></td>
            <td><?= number_format($compra['peso'], 2) ?></td>
            <td>$<?= number_format($compra['valor_kilo'], 0) ?></td>
            <td>$<?= number_format($compra['total'], 0) ?></td>
        </tr>

    </table>

    <hr>
    <p class="total">TOTAL GENERAL: $<?= number_format($compra['total'], 0) ?></p>
    <hr>
    <footer>
        <p>Gracias por su entrega 🌿<br>Comercializadora La Esperanza</p>
    </footer>

    <button onclick="window.print()">🖨️ Imprimir Ticket</button>
</body>
</html>
