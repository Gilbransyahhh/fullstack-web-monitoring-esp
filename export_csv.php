<?php
session_start();

// Proteksi akses: hanya admin yang bisa mengakses
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: auth/form_login.php");
    exit();
}

include 'koneksi.php';

// Ambil parameter tanggal dan device
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$id_device = isset($_GET['device']) ? (int)$_GET['device'] : 1;

// Set header untuk file CSV
header('Content-Type: text/csv');
header("Content-Disposition: attachment; filename=transkrip_{$tanggal}_device{$id_device}.csv");

// Mulai output CSV
$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'ID Device', 'Nilai', 'Waktu']);

// Ambil data dari database
$query = "SELECT id, id_device, nilai, waktu FROM data_kelembapan 
          WHERE DATE(waktu) = '$tanggal' AND id_device = $id_device 
          ORDER BY waktu ASC";
$result = mysqli_query($conn, $query);

// Isi baris CSV
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, [
            $row['id'],
            'ESP' . $row['id_device'],
            $row['nilai'],
            $row['waktu']
        ]);
    }
} else {
    // Jika tidak ada data, bisa tetap isi 1 baris kosong
    fputcsv($output, ['Tidak ada data untuk tanggal dan device ini']);
}

fclose($output);
exit;
