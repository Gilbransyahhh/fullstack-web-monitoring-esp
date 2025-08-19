<?php
session_start(); // harus ada sebelum output HTML

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    // Jika belum login, arahkan ke halaman login
    header("Location: ../auth/form_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Dashboard Monitoring</title>
    <link rel="icon" href="../cabbage.png" type="image/png" />

    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 via-emerald-50 to-green-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl sm:text-2xl font-bold text-green-600">🌿 Dashboard Greenhouse</h1>
            <div class="text-sm sm:text-base flex gap-4 text-gray-600">
                <?= date('d M Y') ?>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- Kartu 1 -->
            <a href="../pages/tanah.php" class="block hover:scale-[1.03] transition-transform duration-200">
                <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center">
                    <h2 class="text-lg sm:text-xl font-semibold mb-2">Kelembapan Tanah</h2>
                    <p class="text-5xl sm:text-6xl font-bold text-blue-500">🌱</p>
                    <p class="text-gray-500 text-xs sm:text-sm mt-2">Update terakhir: 1 menit lalu</p>
                </div>
            </a>

            <!-- Kartu 2 -->
            <a href="../pages/udara.php" class="block hover:scale-[1.03] transition-transform duration-200">
                <div class="bg-white shadow-md rounded-lg p-6 flex flex-col items-center text-center">
                    <h2 class="text-lg sm:text-xl font-semibold mb-2">Kelembapan Udara</h2>
                    <p class="text-5xl sm:text-6xl font-bold text-green-500">💨 </p>
                    <p class="text-gray-500 text-xs sm:text-sm mt-2">Update terakhir: 1 menit lalu</p>
                </div>
            </a>

        </div>
    </main>

</body>
</html>
<?php include '../footer.php'; ?>
