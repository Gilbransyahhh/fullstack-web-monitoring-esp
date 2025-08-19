<?php
include 'koneksi.php'; // pastikan variabel koneksinya sesuai

// Ambil data kelembapan > 7 hari
$sql = "SELECT * FROM data_kelembapan WHERE waktu < NOW() - INTERVAL 7 DAY";
$result = $conn->query($sql); // atau $koneksi->query sesuai nama di koneksi.php

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $insert = $conn->prepare("INSERT INTO kelembapanarsip (nilai, waktu) VALUES (?, ?)");
        $insert->bind_param("is", $row['nilai'], $row['waktu']);
        $insert->execute();

        $delete = $conn->prepare("DELETE FROM data_kelembapan WHERE id = ?");
        $delete->bind_param("i", $row['id']);
        $delete->execute();
    }
    echo "Auto arsip kelembapan selesai.<br>";
} else {
    echo "Tidak ada data kelembapan yang perlu diarsipkan.<br>";
}

// Ambil data udara > 7 hari
$sql = "SELECT * FROM data_udara WHERE waktu < NOW() - INTERVAL 7 DAY";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $insert = $conn->prepare("INSERT INTO kelembapanarsip_udara (suhu, kelembapan, waktu) VALUES (?, ?, ?)");
        $insert->bind_param("dds", $row['suhu'], $row['kelembapan'], $row['waktu']);
        $insert->execute();

        $delete = $conn->prepare("DELETE FROM data_udara WHERE id = ?");
        $delete->bind_param("i", $row['id']);
        $delete->execute();
    }
    echo "Auto arsip udara selesai.<br>";
} else {
    echo "Tidak ada data udara yang perlu diarsipkan.<br>";
}

$conn->close();
?>
