<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: auth/form_login.php");
    exit();
}

require('fpdf/fpdf.php');
include 'koneksi.php';

// Ambil parameter tanggal & device
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$device = isset($_GET['device']) ? intval($_GET['device']) : null;

$pdf = new FPDF();
$pdf->AddPage();

// Judul
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, utf8_decode("Laporan Kelembapan Tanah"), 0, 1, 'C');

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 8, "Tanggal: $tanggal", 0, 1, 'C');
if ($device !== null) {
    $pdf->Cell(0, 8, "Device ID: $device", 0, 1, 'C');
}
$pdf->Ln(5);

// Header tabel
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(10, 10, 'No', 1);
$pdf->Cell(25, 10, 'Device', 1);
$pdf->Cell(35, 10, 'Nilai', 1);
$pdf->Cell(60, 10, 'Waktu', 1);
$pdf->Ln();

// Query data
if ($device !== null) {
    $stmt = $conn->prepare("SELECT id_device, nilai, waktu FROM data_kelembapan WHERE DATE(waktu) = ? AND id_device = ?");
    $stmt->bind_param("si", $tanggal, $device);
} else {
    $stmt = $conn->prepare("SELECT id_device, nilai, waktu FROM data_kelembapan WHERE DATE(waktu) = ?");
    $stmt->bind_param("s", $tanggal);
}

$stmt->execute();
$result = $stmt->get_result();

// Isi tabel
$pdf->SetFont('Arial', '', 12);
$no = 1;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(10, 10, $no++, 1);
        $pdf->Cell(25, 10, $row['id_device'], 1);
        $pdf->Cell(35, 10, $row['nilai'], 1);
        $pdf->Cell(60, 10, $row['waktu'], 1);
        $pdf->Ln();
    }
} else {
    $pdf->Cell(130, 10, 'Tidak ada data untuk device ini.', 1, 1, 'C');
}

$pdfName = "Transkrip_Kelembapan_" . $tanggal;
if ($device !== null) {
    $pdfName .= "_Device$device";
}
$pdfName .= ".pdf";

$pdf->Output("D", $pdfName);
