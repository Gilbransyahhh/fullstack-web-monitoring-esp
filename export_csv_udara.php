<?php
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

// Set header untuk download file CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=transkrip_udara_'.$tanggal.'.csv');

// Buka output sebagai file
$output = fopen('php://output', 'w');

// Header kolom
fputcsv($output, array('ID', 'ID Device', 'Suhu (°C)', 'Kelembapan (%)', 'Waktu'));

// Isi data
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, array(
            $row['id'],
            'ESP'.$row['id_device'],
            $row['suhu'],
            $row['kelembapan'],
            $row['waktu']
        ));
    }
} else {
    fputcsv($output, array('Tidak ada data.'));
}

fclose($output);
