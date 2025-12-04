<?php
include("../../config/conexion.php");
require("../../fpdf/fpdf186/fpdf.php");

// Validar ID
if (!isset($_GET['id'])) {
    die("ID no proporcionado");
}

$id = $_GET['id'];

// Traer datos de la compra
$stmt = $conn->prepare("
    SELECT nombre, apellido, cedula, tipo_cafe, peso, valor_kilo, total, fecha
    FROM compras_cafe
    WHERE id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Recibo no encontrado");
}

$data = $result->fetch_assoc();

// ----------------------
// GENERAR PDF
// ----------------------
$pdf = new FPDF();
$pdf->AddPage();

// ============= ENCABEZADO EMPRESARIAL =============
$pdf->SetFont('Arial', 'B', 18);
//$pdf->Cell(0, 10, utf8_decode("COMERCIALIZADORA CAFÉ ESPERANZA"), 0, 1, 'C');
$logoWidth = 80; 
$posX = ($pdf->GetPageWidth() - $logoWidth) / 2;
$pdf->Image('../assets/img/logo.jpg', $posX, 5, $logoWidth);
$pdf->Ln(20);


$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode("MARIO SAUL TROCHEZ Y/O "), 0, 1, 'C');
$pdf->Cell(0, 10, utf8_decode("COMERCIALIZADORA LA ESPERANZA"), 0, 1, 'C');

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 7, utf8_decode("NIT: 10.487.968-0"), 0, 1, 'C');
$pdf->Cell(0, 7, utf8_decode("Dirección: CR 13 # 1-25 BRR MORALES DUQUE - SANTANDER DE QUILICHAO, Cauca"), 0, 1, 'C');
$pdf->Cell(0, 7, utf8_decode("Teléfono: 312 8083263"), 0, 1, 'C');


$pdf->Ln(8);

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode("RECIBO DE COMPRA DE CAFÉ"), 0, 1, 'C');

$pdf->Ln(5);

// ============= DATOS GENERALES DE LA COMPRA =============
$pdf->SetFont('Arial', 'B', 13);
$pdf->Cell(0, 10, utf8_decode("Información de la compra"), 0, 1);
$pdf->SetFont('Arial', '', 12);

$pdf->Cell(60, 8, "Fecha:");
$pdf->Cell(60, 8, date("Y-m-d", strtotime($data['fecha'])), 0, 1);

$pdf->Cell(60, 8, "Hora:");
$pdf->Cell(60, 8, date("H:i:s", strtotime($data['fecha'])), 0, 1);

$pdf->Cell(60, 8, "Tipo de cafe:");
$pdf->Cell(60, 8, strtoupper($data['tipo_cafe']), 0, 1);

$pdf->Cell(60, 8, "Peso comprado (kg):");
$pdf->Cell(60, 8, number_format($data['peso'], 2), 0, 1);

$pdf->Cell(60, 8, "Valor por kilo:");
$pdf->Cell(60, 8, "$" . number_format($data['valor_kilo'], 0), 0, 1);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(60, 8, "TOTAL PAGADO:");
$pdf->Cell(60, 8, "$" . number_format($data['total'], 0), 0, 1);

$pdf->Ln(8);

// ============= DATOS DEL PRODUCTOR =============
$pdf->SetFont('Arial', 'B', 13);
$pdf->Cell(0, 10, utf8_decode("Datos del productor"), 0, 1);

$pdf->SetFont('Arial', '', 12);

$pdf->Cell(60, 8, "Nombre:");
$pdf->Cell(60, 8, utf8_decode($data['nombre'] . " " . $data['apellido']), 0, 1);

$pdf->Cell(60, 8, utf8_decode("Cédula:"));
$pdf->Cell(60, 8, $data['cedula'], 0, 1);

$pdf->Ln(15);

// ============= PIE DE PÁGINA =============
$pdf->SetFont('Arial', 'I', 11);
$pdf->Cell(0, 10, utf8_decode("Gracias por confiar en Comercializadora La Esperanza."), 0, 1, 'C');
$pdf->Cell(0, 7, utf8_decode("Comprometidos con nuestros caficultores y la calidad."), 0, 1, 'C');

// Salida del PDF
$pdf->Output("I", "recibo_cafe_{$id}.pdf");
?>
