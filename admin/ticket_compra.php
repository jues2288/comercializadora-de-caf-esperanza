<?php
require_once __DIR__ . "/../config/conexion.php";
date_default_timezone_set("America/Bogota");
require_once __DIR__ . '/../vendor/autoload.php';

use Picqer\Barcode\BarcodeGeneratorPNG;

$factura = $_GET['factura'] ?? null;

if (!$factura) {
    die("⚠️ No se especificó factura.");
}

// Obtener registros de la factura
$sql = "SELECT * FROM compras_cafe WHERE factura = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $factura);
$stmt->execute();
$result = $stmt->get_result();

$compra = $result->fetch_assoc();

if (!$compra) {
    die("❌ No se encontraron productos para esta factura.");
}

$result->data_seek(0);

// ------------------------------------------------------
// CALCULAR CÓDIGOS DE PRODUCTO
// ------------------------------------------------------
$codigos_productos = [];
$cafes_273 = ["R", "ST1", "ST2", "P1"];

$result2 = $conn->prepare("SELECT tipo_cafe FROM compras_cafe WHERE factura = ?");
$result2->bind_param("s", $factura);
$result2->execute();
$res = $result2->get_result();

while ($r = $res->fetch_assoc()) {
    $tipo = strtoupper(trim($r['tipo_cafe']));

    if (in_array($tipo, $cafes_273)) {
        $codigos_productos[] = 273;
    }

    if ($tipo === "CACAO") {
        $codigos_productos[] = 279;
    }
}

$codigos_productos = array_unique($codigos_productos);

// Si hay varios códigos, usar el primero
$codigo_final = count($codigos_productos) > 0 ? $codigos_productos[0] : 000;

// ------------------------------------------------------
// GENERAR CÓDIGO DE BARRAS (GRUESO, ALTO, NÍTIDO + MARGEN)
// ------------------------------------------------------
$cedula = preg_replace('/\D/', '', $compra['cedula']);
$cadena_barcode = $codigo_final . $cedula;

$generator = new BarcodeGeneratorPNG();
$barcodeData = $generator->getBarcode(
    $cadena_barcode,
    $generator::TYPE_CODE_128,
    6,      // grosor aumentado
    130     // altura aumentada
);

// Crear imagen con margen para mejorar lectura
$barcodeImage = imagecreatefromstring($barcodeData);
$width = imagesx($barcodeImage);
$height = imagesy($barcodeImage);

// Lienzo con margen blanco
$canvas = imagecreatetruecolor($width + 40, $height + 40);
$white = imagecolorallocate($canvas, 255, 255, 255);
imagefill($canvas, 0, 0, $white);

// Copiar código dentro del lienzo con márgenes
imagecopy($canvas, $barcodeImage, 20, 20, 0, 0, $width, $height);

$barcodeFile = "barcode_{$factura}.png";
imagepng($canvas, $barcodeFile);

imagedestroy($barcodeImage);
imagedestroy($canvas);

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ticket de Compra - Café Esperanza</title>

<style>
body {
    font-family: monospace;
    width: 420px;
    margin: 0 auto;
    font-size: 18px;
    text-align: center;
}

h3 { 
    margin: 8px 0; 
    font-size: 22px;
}

p { 
    margin: 5px 0; 
    font-size: 18px;
}

hr {
    border: 0;
    border-top: 2px dashed #000;
    margin: 10px 0;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 17px;
}

table th, table td {
    padding: 8px 0;
    border-bottom: 2px dashed #000;
}

th { 
    font-weight: bold;
    font-size: 18px;
}

img {
    margin-top: 10px;
}

@media print {
    button { display: none !important; }
    body { margin: 0; }
}
</style>
</head>
<body>

<!-- LOGO -->
<img src="../assets/img/logo.jpg" style="width:220px; margin-top:5px;">

<h3>COMERCIALIZADORA LA ESPERANZA</h3>
<p>NIT: 10.487.968-0</p>
<p>CR 13 #1-25 BRR MORALES DUQUE</p>
<p>Santander de Quilichao - Cauca</p>
<p>Tel: 312 8672941</p>

<hr>

<p style="text-align:left;">
<strong>Vendedor:</strong> <?= $compra['nombre'] . " " . $compra['apellido'] ?><br>
<strong>Cédula:</strong> <?= $compra['cedula'] ?><br>
<strong>Grupo:</strong> <?= strtoupper($compra['grupo']) ?><br>
<strong>Factura:</strong> <?= $factura ?><br>
<strong>Fecha:</strong> <?= date("d/m/Y h:i:s A") ?>
</p>

<hr>

<!-- TABLA DE PRODUCTOS -->
<table>
    <tr>
        <th style="text-align:left;">Producto</th>
        <th>Peso</th>
        <th>$/Kg</th>
        <th>Total</th>
    </tr>

<?php 
$total_general = 0;
$result->data_seek(0);

while($row = $result->fetch_assoc()) { ?>
<tr>
    <td style="text-align:left;"><?= strtoupper($row['tipo_cafe']) ?></td>
    <td><?= number_format($row['peso'], 2) ?></td>
    <td>$<?= number_format($row['valor_kilo'], 0) ?></td>
    <td>$<?= number_format($row['total'], 0) ?></td>
</tr>
<?php $total_general += $row['total']; } ?>
</table>

<hr>

<h3 style="font-size:20px;">TOTAL: $<?= number_format($total_general, 0) ?></h3>

<hr>

<!-- CÓDIGO DE BARRAS FINAL -->
<img src="<?= $barcodeFile ?>" style="width:95%; margin-top:8px;">
<p style="font-size:16px; font-weight:bold;"><?= $cadena_barcode ?></p>

<hr>

<p>Gracias por su entrega 🌿<br>Comercializadora La Esperanza</p>

<br>

<button onclick="window.print()">🖨️ Imprimir Ticket</button>

</body>
</html>
