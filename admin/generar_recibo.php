<?php
require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../fpdf/fpdf186/fpdf.php";
require_once __DIR__ . "/../vendor/autoload.php";

use Picqer\Barcode\BarcodeGeneratorPNG;

if (!isset($_GET['factura'])) {
    die("⚠️ Factura no proporcionada");
}

$factura = $_GET['factura'];

$stmt = $conn->prepare("
    SELECT nombre, apellido, cedula, tipo_cafe, peso, valor_kilo, total, fecha, grupo
    FROM compras_cafe
    WHERE factura = ?
");
$stmt->bind_param("s", $factura);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ No se encontraron registros para esta factura.");
}

$data = $result->fetch_assoc();
$result->data_seek(0);

// =======================================
//  CALCULAR PESO TOTAL & CODIGO PRODUCTO
// =======================================
$peso_total = 0;
$total_pagado = 0;
$codigos = [];

$cafes_273 = ["R", "ST1", "ST2", "P1"];

while ($r = $result->fetch_assoc()) {

    $tipo = strtoupper(trim($r['tipo_cafe']));

    $peso_total += $r["peso"];
    $total_pagado += $r["total"];

    // Código 273 (café)
    if (in_array($tipo, $cafes_273)) {
        $codigos[] = 273;
    }

    // Código 279 (cacao)
    if ($tipo === "CACAO") {
        $codigos[] = 279;
    }
}

$codigos = array_unique($codigos);
$cadena_codigos = implode(",", $codigos);

// ===============================
//  CADENA DEL CÓDIGO DE BARRAS
// ===============================
$cadena_barcode =
    $cadena_codigos . "|" .
    $data["cedula"] . "|" .
    strtoupper($data["nombre"]) . "|" .
    strtoupper($data["apellido"]) . "|" .
    $peso_total . "|" .
    $total_pagado;

// ===============================
//  GENERAR PNG DEL CÓDIGO DE BARRAS
// ===============================
$generator = new BarcodeGeneratorPNG();
$barcodeData = $generator->getBarcode($cadena_barcode, $generator::TYPE_CODE_128);

$barcodePath = __DIR__ . "/../temp/barcode_{$factura}.png";
file_put_contents($barcodePath, $barcodeData);

// ===============================
// 📄 PDF (80mm impresora POS)
// ===============================
$pdf = new FPDF('P', 'mm', array(80,180));
$pdf->SetMargins(4, 4, 4);
$pdf->AddPage();

// LOGO
$pdf->SetFont('Arial', 'B', 10);
$logoWidth = 50;
$posX = ($pdf->GetPageWidth() - $logoWidth) / 2;
$pdf->Image('../assets/img/logo.jpg', $posX, 5, $logoWidth);
$pdf->Ln(20);

// HEADER
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 5, utf8_decode("COMERCIALIZADORA LA ESPERANZA"), 0, 1, 'C');

$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 4, utf8_decode("NIT: 10.487.968-0"), 0, 1, 'C');
$pdf->Cell(0, 4, utf8_decode("CR 13 #1-25 - Morales Duque - Quilichao"), 0, 1, 'C');
$pdf->Cell(0, 4, utf8_decode("Tel: 312 8672941"), 0, 1, 'C');

$pdf->Ln(3);

// DATOS
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 5, "Factura: $factura", 0, 1);
$pdf->Cell(0, 5, "Fecha: " . date("Y-m-d", strtotime($data['fecha'])), 0, 1);
$pdf->Cell(0, 5, "Hora: " . date("H:i:s", strtotime($data['fecha'])), 0, 1);
$pdf->Cell(0, 5, "Nombre: " . utf8_decode($data['nombre'] . " " . $data['apellido']), 0, 1);
$pdf->Cell(0, 5, "Cedula: {$data['cedula']}", 0, 1);
$pdf->Cell(0, 5, "Grupo: " . utf8_decode($data['grupo']), 0, 1);

$pdf->Ln(3);

// =====================================
//  TABLA DE PRODUCTOS
// =====================================
$col1 = 26;
$col2 = 14;
$col3 = 14;
$col4 = 18;

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell($col1, 6, "Producto", 1, 0, 'C');
$pdf->Cell($col2, 6, "Kg", 1, 0, 'C');
$pdf->Cell($col3, 6, "$/Kg", 1, 0, 'C');
$pdf->Cell($col4, 6, "Total", 1, 1, 'C');

$pdf->SetFont('Arial', '', 9);

$result->data_seek(0);
$total_general = 0;

while ($row = $result->fetch_assoc()) {

    $pdf->Cell($col1, 6, strtoupper($row['tipo_cafe']), 1, 0, 'C');
    $pdf->Cell($col2, 6, number_format($row['peso'], 2), 1, 0, 'C');
    $pdf->Cell($col3, 6, number_format($row['valor_kilo'], 0), 1, 0, 'C');
    $pdf->Cell($col4, 6, number_format($row['total'], 0), 1, 1, 'C');

    $total_general += $row['total'];
}

$pdf->Ln(5);

// TOTAL
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "TOTAL: $" . number_format($total_general, 0), 0, 1, 'C');

// =====================================
//  IMAGEN DEL CÓDIGO DE BARRAS
// =====================================
$pdf->Ln(5);
$pdf->Image($barcodePath, 5, null, 70, 15); 

$pdf->Ln(2);
$pdf->SetFont('Arial', '', 8);
$pdf->Cell(0, 4, $cadena_barcode, 0, 1, 'C');

$pdf->Ln(6);

// PIE
$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(0, 6, utf8_decode("Gracias por su venta."), 0, 1, 'C');

$pdf->Output("I", "recibo_{$factura}.pdf");
?>
