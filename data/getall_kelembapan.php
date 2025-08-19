<?php
include '../koneksi.php'; // Pastikan koneksi tersambung dan variabel $conn tersedia

header('Content-Type: application/json');

$id_device = isset($_GET['id_device']) ? intval($_GET['id_device']) : null;
$limit = 10; // Jumlah data terbaru yang ingin diambil

if (!$id_device) {
    echo json_encode(["error" => "ID device tidak valid"]);
    exit;
}

$query = "SELECT nilai, waktu FROM data_kelembapan WHERE id_device = ? ORDER BY waktu DESC LIMIT ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $id_device, $limit);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Urutkan dari waktu terlama ke terbaru (karena query DESC)
$data = array_reverse($data);

echo json_encode($data);
?>
