<?php
include '../koneksi.php'; // Pastikan koneksi tersambung dan variabel $conn tersedia

header('Content-Type: application/json');

$id_device = isset($_GET['id_device']) ? intval($_GET['id_device']) : null;

if (!$id_device) {
    echo json_encode(["error" => "ID device tidak valid"]);
    exit;
}

$query = "SELECT nilai, waktu FROM data_kelembapan WHERE id_device = ? ORDER BY waktu DESC LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_device);
$stmt->execute();
$result = $stmt->get_result();

$data = $result->fetch_assoc();
echo json_encode($data);
?>
