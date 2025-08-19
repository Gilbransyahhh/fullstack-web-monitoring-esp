<?php
include '../koneksi.php';

session_start();

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/dashboard.php"); // arahkan ke login jika bukan admin
    exit();
}

$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$id_device = isset($_GET['device']) ? (int)$_GET['device'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : null;

$query = "SELECT * FROM data_kelembapan WHERE DATE(waktu) = '$tanggal' AND id_device = $id_device ORDER BY waktu ASC";
if ($limit) {
    $query .= " LIMIT $limit";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transkrip Data</title>
    <link rel="icon" href="../cabbage.png" type="image/png" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply font-sans;
            }
        }
    </style>
</head>
<body class="bg-green-50 text-gray-900 p-6 min-h-screen">

    <!-- Header dengan Navigasi dan Hamburger Menu -->
    <header class="bg-green-600 text-white p-4 shadow-lg rounded-xl mb-8">
        <div class="container mx-auto flex justify-between items-center">
            <span class="text-2xl">🌿Greenhouse</span>
            <nav class="hidden md:flex space-x-6 text-lg">
                <a href="../pages/tanah.php" class="hover:text-green-200 transition-colors duration-300">Dashboard Tanah</a>
                <a href="../pages/udara.php" class="hover:text-green-200 transition-colors duration-300">Dashboard Udara</a>
                <a href="../pages/history.php" class="hover:text-green-200 transition-colors duration-300">History Data</a>
                <a href="../auth/logout.php" class="text-red-600 hover:text-red-800 font-medium">Logout</a>
            </nav>
            <button id="hamburger-button" class="md:hidden text-white focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </button>
        </div>
        <nav id="mobile-menu" class="hidden md:hidden mt-4 space-y-2 text-center">
            <a href="../pages/tanah.php" class="block py-2 rounded-lg hover:bg-green-700 transition-colors duration-300">Dashboard Tanah</a>
            <a href="../pages/udara.php" class="block py-2 rounded-lg hover:bg-green-700 transition-colors duration-300">Dashboard Udara</a>
            <a href="../pages/history.php" class="block py-2 rounded-lg hover:bg-green-700 transition-colors duration-300">History Data</a>
            <a href="../auth/logout.php" class="block px-4 py-2 text-red-600 hover:bg-gray-100">Logout</a>

        </nav>
    </header>

    <h1 class="text-2xl font-bold mb-6">📄 Transkrip Data Kelembapan Tanah</h1>

    <form method="get" class="flex flex-wrap gap-4 items-end mb-6">
        <div>
            <label for="tanggal" class="block font-medium mb-1">Pilih Tanggal:</label>
            <input type="date" name="tanggal" id="tanggal" value="<?= $tanggal ?>" class="border px-3 py-2 rounded">
        </div>
        <div>
            <label for="device" class="block font-medium mb-1">Pilih Device:</label>
            <select name="device" id="device" class="border px-3 py-2 rounded">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <option value="<?= $i ?>" <?= $id_device == $i ? 'selected' : '' ?>>ESP<?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div>
            <label for="limit" class="block font-medium mb-1">Jumlah Data:</label>
            <select name="limit" id="limit" class="border px-3 py-2 rounded">
                <option value="">Semua</option>
                <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>50</option>
                <option value="100" <?= $limit == 100 ? 'selected' : '' ?>>100</option>
                <option value="200" <?= $limit == 200 ? 'selected' : '' ?>>200</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">Tampilkan</button>
    </form>

    <div class="mb-6 flex flex-wrap gap-4">
        <a href="../export_pdf.php?tanggal=<?= $tanggal ?>&device=<?= $id_device ?>&limit=<?= $limit ?>" 
           class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
            📅 Download PDF
        </a>
        <a href="../export_csv.php?tanggal=<?= $tanggal ?>&device=<?= $id_device ?>&limit=<?= $limit ?>" 
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            📅 Download CSV
        </a>
    </div>

    <div class="overflow-x-auto bg-white rounded-xl shadow p-4">
        <table class="min-w-full border border-gray-300">
            <thead>
                <tr class="bg-green-100 text-left">
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">ID Device</th>
                    <th class="px-4 py-2">Nilai ADC</th>
                    <th class="px-4 py-2">Waktu</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="hover:bg-green-50 border-b">
                            <td class="px-4 py-2"><?= $row['id'] ?></td>
                            <td class="px-4 py-2">ESP<?= $row['id_device'] ?></td>
                            <td class="px-4 py-2"><?= $row['nilai'] ?></td>
                            <td class="px-4 py-2"><?= $row['waktu'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-500">Data tidak ditemukan untuk tanggal dan device ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        const hamburgerButton = document.getElementById('hamburger-button');
        const mobileMenu = document.getElementById('mobile-menu');
        hamburgerButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

</body>
</html>
