<?php
include '../koneksi.php';

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$id_device = $_GET['device'] ?? 'all';

$query = "SELECT * FROM data_kelembapan WHERE DATE(waktu) = '$tanggal'";
if ($id_device !== 'all') {
    $query .= " AND id_device = " . intval($id_device);
}
$query .= " ORDER BY waktu DESC";

$result = mysqli_query($conn, $query);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
