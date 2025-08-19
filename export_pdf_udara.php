<?php
require('fpdf/fpdf.php'); // pastikan FPDF sudah ada di folder fpdf/
include 'koneksi.php';

$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$id_device = isset($_GET['device']) ? (int)$_GET['device'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : null;

// Query data
$query = "SELECT * FROM data_udara WHERE DATE(waktu) = '$tanggal' AND id_device = $id_device ORDER BY waktu ASC";
if ($limit) {
    $query .= " LIMIT $limit";
}
$result = mysqli_query($conn, $query);

// Buat PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,"Transkrip Data Udara - $tanggal",0,1,'C');

$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,10,'ID',1);
$pdf->Cell(30,10,'ID Device',1);
$pdf->Cell(30,10,'Suhu (°C)',1);
$pdf->Cell(40,10,'Kelembapan (%)',1);
$pdf->Cell(50,10,'Waktu',1);
$pdf->Ln();

$pdf->SetFont('Arial','',12);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $pdf->Cell(10,10,$row['id'],1);
        $pdf->Cell(30,10,'ESP'.$row['id_device'],1);
        $pdf->Cell(30,10,$row['suhu'],1);
        $pdf->Cell(40,10,$row['kelembapan'],1);
        $pdf->Cell(50,10,$row['waktu'],1);
        $pdf->Ln();
    }
} else {
    $pdf->Cell(160,10,'Tidak ada data.',1,0,'C');
}

$pdf->Output();
