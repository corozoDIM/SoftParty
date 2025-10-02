<?php


require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/lib/fpdf.php';

function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($n){ return number_format((float)$n, 0, ',', '.'); }

$TARIFA_HORA = 3000; 
$con = conectar();


$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$ahoraParam = isset($_POST['ahora']) ? trim($_POST['ahora']) : ''; 

if ($id <= 0 || $ahoraParam === '') {
    die('Faltan parámetros para generar el PDF.');
}


$sql = "SELECT id, nombre, identificacion, placa, tipo, hora, contacto
        FROM vehiculo
        WHERE id = $id
        LIMIT 1";
$rs = mysqli_query($con, $sql);
if (!$rs || mysqli_num_rows($rs) !== 1) {
    die('Vehículo no encontrado.');
}
$veh = mysqli_fetch_assoc($rs);


$ingresoRaw = (string)($veh['hora'] ?? '');
if (preg_match('/^\d{4}-\d{2}-\d{2}/', $ingresoRaw)) {
    $ingresoDT = date_create($ingresoRaw);
} else {
    $ingresoDT = date_create(date('Y-m-d') . ' ' . $ingresoRaw);
}
$salidaDT = date_create($ahoraParam);

if (!$ingresoDT || !$salidaDT) {
    die('No se pudo interpretar hora de ingreso/salida.');
}

$diff = $salidaDT->getTimestamp() - $ingresoDT->getTimestamp();
if ($diff < 0) $diff = -$diff;

$minutos = (int) round($diff / 60);
$horasDec = $diff / 3600.0;
$horasCobro = (int) ceil($horasDec);
$total = $horasCobro * $TARIFA_HORA;


$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();
$pdf->SetTitle('Factura Parqueadero');
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,utf8_decode('Factura de Parqueadero'),0,1,'C');

$pdf->SetFont('Arial','',11);
$pdf->Ln(2);
$pdf->Cell(0,6,utf8_decode('Fecha de emisión: ') . date('Y-m-d H:i'),0,1,'R');
$pdf->Ln(2);


$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,utf8_decode('Datos del dueño del vehículo'),0,1);
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,6,utf8_decode('Nombre: ') . utf8_decode($veh['nombre']),0,1);
$pdf->Cell(0,6,utf8_decode('Identificación: ') . utf8_decode($veh['identificacion']),0,1);
$pdf->Cell(0,6,utf8_decode('Contacto: ') . utf8_decode($veh['contacto']),0,1);

$pdf->Ln(2);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,utf8_decode('Datos del vehículo'),0,1);
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,6,utf8_decode('Placa: ') . utf8_decode($veh['placa']),0,1);
$pdf->Cell(0,6,utf8_decode('Tipo: ') . utf8_decode($veh['tipo']),0,1);

$pdf->Ln(2);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,utf8_decode('Tiempos'),0,1);
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,6,utf8_decode('Hora de entrada: ') . $ingresoDT->format('Y-m-d H:i'),0,1);
$pdf->Cell(0,6,utf8_decode('Hora de salida: ') . $salidaDT->format('Y-m-d H:i'),0,1);
$pdf->Cell(0,6,utf8_decode('Tiempo total: ') . $minutos . utf8_decode(' min (') . number_format($horasDec, 2, ',', '.') . ' h)',0,1);

$pdf->Ln(2);


$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,utf8_decode('Cobro'),0,1);
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,6,utf8_decode('Horas para cobro (redondeo arriba): ') . $horasCobro . ' h',0,1);
$pdf->Cell(0,6,utf8_decode('Tarifa por hora: $ ') . money($TARIFA_HORA),0,1);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,utf8_decode('TOTAL A PAGAR: $ ') . money($total),0,1);

$pdf->Ln(8);
$pdf->SetFont('Arial','I',9);
$pdf->MultiCell(0,5,utf8_decode('Gracias por su visita. Este documento es generado automáticamente.'),0,'L');


$pdf->Output('I', 'factura_parqueadero_' . $veh['placa'] . '.pdf');