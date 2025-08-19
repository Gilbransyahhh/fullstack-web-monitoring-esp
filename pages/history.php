<?php
session_start();

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/dashboard.php"); // arahkan ke login jika bukan admin
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Riwayat Sensor</title>
    <link rel="icon" href="../cabbage.png" type="image/png" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 text-gray-800 min-h-screen">

  <header class="bg-green-600 text-white p-4 shadow-lg rounded-xl mb-8 mx-4 md:mx-7 mt-6">
    <div class="container mx-auto flex justify-between items-center">
        <span class="text-2xl">🌿Greenhouse</span>

        <!-- Menu Desktop -->
        <nav class="hidden md:flex space-x-6 text-lg">
            <a href="../pages/tanah.php" class="hover:text-green-200 transition-colors duration-300">Dashboard Tanah</a>
            <a href="../pages/udara.php" class="hover:text-green-200 transition-colors duration-300">Dashboard Udara</a>
            <a href="../pages/transkripdata.php" class="hover:text-green-200 transition-colors duration-300">Transkrip Data</a>
            <a href="../auth/logout.php" class="text-red-600 hover:text-red-800 font-medium">Logout</a>
        </nav>

        <!-- Tombol Hamburger untuk Mobile -->
        <button id="hamburger-button" class="md:hidden text-white focus:outline-none" aria-label="Toggle menu">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16m-7 6h7"></path>
            </svg>
        </button>
    </div>

    <!-- Menu Mobile yang bisa ditutup -->
    <nav id="mobile-menu" class="hidden md:hidden mt-4 space-y-2 text-center mx-4">
        <a href="../pages/tanah.php" class="block py-2 rounded-lg hover:bg-green-700 transition-colors duration-300">Dashboard Tanah</a>
        <a href="../pages/udara.php" class="block py-2 rounded-lg hover:bg-green-700 transition-colors duration-300">Dashboard Udara</a>
        <a href="../pages/transkripdata.php" class="block py-2 rounded-lg hover:bg-green-700 transition-colors duration-300">Transkrip Data</a>
        <a href="../auth/logout.php" class="block px-4 py-2 text-red-600 hover:bg-gray-100 rounded-lg">Logout</a>
    </nav>
  </header>

  <div class="max-w-6xl mx-auto py-8 px-4">
      <h1 class="text-3xl font-bold mb-6 text-center">📊 Riwayat Sensor</h1>

      <!-- Form Filter -->
      <form class="flex flex-col md:flex-row gap-4 items-center mb-6" id="filterForm">
          <input type="date" name="tanggal" id="tanggal" class="border p-2 rounded w-full md:w-auto" value="<?= date('Y-m-d') ?>">
          <select name="device" id="device" class="border p-2 rounded w-full md:w-auto">
              <option value="1">Device 1</option>
              <option value="2">Device 2</option>
              <option value="3">Device 3</option>
              <option value="4">Device 4</option>
          </select>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full md:w-auto hover:bg-blue-700 transition-colors">Tampilkan</button>
      </form>

      <!-- Chart -->
      <div class="bg-white p-4 rounded shadow overflow-x-auto">
          <canvas id="chartTanah" class="mb-8" style="height: 256px; width: 100%;"></canvas>
          <canvas id="chartUdara" class="hidden" style="height: 256px; width: 100%;"></canvas>
      </div>
  </div>

<script>
    const hamburgerButton = document.getElementById('hamburger-button');
    const mobileMenu = document.getElementById('mobile-menu');

    hamburgerButton.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

    const ctxTanah = document.getElementById('chartTanah').getContext('2d');
    const ctxUdara = document.getElementById('chartUdara').getContext('2d');

    const chartTanah = new Chart(ctxTanah, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Kelembapan Tanah (%)',
                data: [],
                borderColor: '#3b82f6',
                borderWidth: 2,
                fill: false,
                tension: 0.3,
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: { title: { display: true, text: 'Waktu' }},
                y: { beginAtZero: true, title: { display: true, text: '%' }}
            }
        }
    });

    const chartUdara = new Chart(ctxUdara, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Kelembapan Udara (%)',
                data: [],
                borderColor: '#16a34a',
                borderWidth: 2,
                fill: false,
                tension: 0.3,
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: { title: { display: true, text: 'Waktu' }},
                y: { beginAtZero: true, title: { display: true, text: '%' }}
            }
        }
    });

    document.getElementById('filterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const tanggal = document.getElementById('tanggal').value;
        const device = document.getElementById('device').value;

        // Fetch kelembapan tanah
        fetch(`../data/get_riwayat_kelembapan.php?tanggal=${tanggal}&id_device=${device}`)
            .then(res => res.json())
            .then(data => {
                const labels = data.map(d => d.waktu);
                const values = data.map(d => d.nilai);
                chartTanah.data.labels = labels;
                chartTanah.data.datasets[0].data = values;
                chartTanah.update();
            })
            .catch(() => alert("Gagal mengambil data tanah"));

        // Tampilkan udara jika device 3/4
        if (device === "3" || device === "4") {
            document.getElementById('chartUdara').classList.remove("hidden");

            fetch(`../data/get_riwayat_udara.php?tanggal=${tanggal}&id_device=${device}`)
                .then(res => res.json())
                .then(data => {
                    const labels = data.map(d => d.waktu);
                    const values = data.map(d => d.kelembapan);
                    chartUdara.data.labels = labels;
                    chartUdara.data.datasets[0].data = values;
                    chartUdara.update();
                })
                .catch(() => alert("Gagal mengambil data udara"));
        } else {
            document.getElementById('chartUdara').classList.add("hidden");
            chartUdara.data.labels = [];
            chartUdara.data.datasets[0].data = [];
            chartUdara.update();
        }
    });
</script>

</body>
</html>
