<?php
require('fpdf/fpdf.php');
include('conexion.php');
require 'phpqrcode/qrlib.php';

if (!isset($_GET['id_invitado']) || !is_numeric($_GET['id_invitado'])) {
    die("Falta el ID del invitado");
}

$id_invitado = (int)$_GET['id_invitado'];

$stmt = $conn->prepare("
    SELECT i.nombre, i.carrera, i.semestre, i.fecha, i.hora, i.asiento, e.nombre_evento 
    FROM invitados i 
    JOIN eventos e ON i.id_evento = e.id 
    WHERE i.id = ?
");
$stmt->bind_param("i", $id_invitado);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $nombre = $row['nombre'];
    $carrera = $row['carrera'];
    $semestre = $row['semestre'];
    $fecha = $row['fecha'];
    $hora = $row['hora'];
    $asiento = $row['asiento'];
    $nombre_evento = $row['nombre_evento'];
} else {
    die("Invitado no encontrado.");
}
$stmt->close();
$conn->close();

$tempDir = sys_get_temp_dir();
$filename = $tempDir . '/qr_inv_' . $id_invitado . '.png';

$contenidoQR = "Evento: $nombre_evento\nInvitado: $nombre\nCarrera: $carrera\nSemestre: $semestre\nAsiento: $asiento\nFecha: $fecha $hora";

QRcode::png($contenidoQR, $filename, QR_ECLEVEL_L, 4);


class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',16);
        $this->Cell(0,10,'Invitación Confirmada',0,1,'C');
        $this->Ln(5);
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial','',12);

$pdf->Cell(0,10, "Evento: $nombre_evento", 0,1);
$pdf->Cell(0,10, "Nombre: $nombre", 0,1);
$pdf->Cell(0,10, "Carrera: $carrera", 0,1);
$pdf->Cell(0,10, "Semestre: $semestre", 0,1);
$pdf->Cell(0,10, "Asiento: $asiento", 0,1);
$pdf->Cell(0,10, "Fecha: $fecha $hora", 0,1);

$pdf->Ln(10);

$pdf->Image($filename, $pdf->GetX() + 50, $pdf->GetY(), 50, 50);

$pdf->Output('D', "Invitacion_".preg_replace('/\W+/', '', $nombre_evento).".pdf");

unlink($filename);
