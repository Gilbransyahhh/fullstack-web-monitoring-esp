<?php
include 'koneksi.php'; // Pastikan koneksi pakai $conn

header('Content-Type: application/json');

// Ambil data dari POST
$id_device = isset($_POST['id_device']) ? intval($_POST['id_device']) : null;
$kelembapan_tanah = isset($_POST['kelembapan_tanah']) ? intval($_POST['kelembapan_tanah']) : null;
$kelembapan_udara = isset($_POST['kelembapan_udara']) ? floatval($_POST['kelembapan_udara']) : null;
$suhu = isset($_POST['suhu']) ? floatval($_POST['suhu']) : null;

// Validasi parameter wajib
if ($id_device === null || $kelembapan_tanah === null) {
    echo json_encode([
        "status" => "error",
        "message" => "❗ Parameter tidak lengkap. Minimal butuh id_device dan kelembapan_tanah."
    ]);
    exit;
}

// Simpan ke data_kelembapan
$stmt1 = $conn->prepare("INSERT INTO data_kelembapan (nilai, id_device) VALUES (?, ?)");
$stmt1->bind_param("ii", $kelembapan_tanah, $id_device);
$sukses1 = $stmt1->execute();
$stmt1->close();

// Simpan ke data_udara jika device 3 atau 4 dan ada nilai kelembapan_udara
$sukses2 = true;
if (($id_device == 3 || $id_device == 4) && $kelembapan_udara !== null) {
    if ($suhu !== null) {
        // Jika suhu juga ada
        $stmt2 = $conn->prepare("INSERT INTO data_udara (suhu, kelembapan, id_device) VALUES (?, ?, ?)");
        $stmt2->bind_param("ddi", $suhu, $kelembapan_udara, $id_device);
    } else {
        // Jika hanya kelembapan udara saja
        $stmt2 = $conn->prepare("INSERT INTO data_udara (kelembapan, id_device) VALUES (?, ?)");
        $stmt2->bind_param("di", $kelembapan_udara, $id_device);
    }

    $sukses2 = $stmt2->execute();
    $stmt2->close();
}

// Respon akhir
if ($sukses1 && $sukses2) {
    echo json_encode([
        "status" => "success",
        "message" => "✅ Data berhasil disimpan."
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "⚠️ Gagal menyimpan data ke salah satu atau kedua tabel."
    ]);
}
?>
