<?php include '../header.php'; 
$page_type = 'udara'; 
?>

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kelembapan dan Suhu Udara</title>
    <link rel="icon" href="../cabbage.png" type="image/png" />
    <!-- Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply font-sans;
            }
        }
    </style>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gradient-to-br from-green-50 via-emerald-50 to-green-100 min-h-screen p-6 md:p-10">
<div class="bg-green-50 text-gray-900 min-h-screen flex flex-col p-6 md:p-10">
    <h1 class="text-2xl md:text-3xl lg:text-4xl font-extrabold mb-8 text-center text-blue-700 mb-4">
        🌡️ Dashboard Kelembapan dan Suhu Udara
    </h1>
    
    <div class="w-full max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8">
        <!-- Template untuk setiap device -->
        <?php foreach ([3, 4] as $i): ?>
        <!-- Card untuk setiap device -->
        <div class="bg-white p-6 rounded-2xl shadow-lg transition-shadow duration-300 hover:shadow-xl">
            <h2 class="text-xl font-bold mb-2 text-gray-800">Device ESP<?= $i ?></h2>
            
            <!-- Info nilai terkini -->
            <div class="flex flex-col sm:flex-row sm:gap-4 mb-4 text-sm text-gray-600 font-mono">
                <div>Suhu: <span id="suhu-<?= $i ?>" class="font-semibold text-gray-900">-°C</span></div>
                <div>Kelembapan: <span id="kelembapan-<?= $i ?>" class="font-semibold text-gray-900">-%</span></div>
            </div>
            
            <!-- Kontainer Chart Suhu -->
            <div class="relative w-full h-64 mb-6">
                <canvas id="suhu-chart-<?= $i ?>" class="min-w-[100%] max-w-full h-full"></canvas>
            </div>
            
            <!-- Kontainer Chart Kelembapan -->
            <div class="relative w-full h-64">
                <canvas id="kelembapan-chart-<?= $i ?>" class="min-w-[100%] max-w-full h-full"></canvas>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Script JavaScript -->
    <script>
    const deviceIds = [3, 4];
    const charts = {};
    const MAX_POINTS = 20;

    function formatWaktu(waktuStr) {
        const date = new Date(waktuStr);
        return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }

    function createChart(canvasId, label, data, color) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        return new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: label,
                    data: data.values,
                    borderColor: color,
                    backgroundColor: `${color}40`,
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 2,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                scales: {
                    x: {
                        title: { display: true, text: 'Waktu' },
                        ticks: { font: { size: 10 } }
                    },
                    y: {
                        title: { display: true, text: label },
                        beginAtZero: false,
                        ticks: { font: { size: 10 } }
                    }
                },
                plugins: {
                    legend: { display: true, labels: { font: { size: 12 } } },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: ctx => `${ctx.dataset.label}: ${ctx.parsed.y}`
                        }
                    }
                }
            }
        });
    }

    function updateDeviceData(id) {
        // Tambahkan timestamp agar tidak di-cache
        fetch(`../data/getall_udara.php?id_device=${id}&t=${Date.now()}`)
        .then(res => res.json())
        .then(data => {
            if (!data || data.length === 0) return;
            
            const slicedData = data.slice(-MAX_POINTS);
            const waktu = slicedData.map(d => formatWaktu(d.waktu));
            const suhu = slicedData.map(d => d.suhu);
            const kelembapan = slicedData.map(d => d.kelembapan);
            
            // Update info nilai terkini
            const latestSuhu = suhu[suhu.length - 1];
            const latestKelembapan = kelembapan[kelembapan.length - 1];
            document.getElementById(`suhu-${id}`).innerText = `${latestSuhu}°C`;
            document.getElementById(`kelembapan-${id}`).innerText = `${latestKelembapan}%`;
            
            // Perbarui chart suhu
            if (!charts[`suhu-${id}`]) {
                charts[`suhu-${id}`] = createChart(`suhu-chart-${id}`, 'Suhu (°C)', { labels: waktu, values: suhu }, '#dc2626');
            } else {
                charts[`suhu-${id}`].data.labels = waktu;
                charts[`suhu-${id}`].data.datasets[0].data = suhu;
                charts[`suhu-${id}`].update();
            }
            
            // Perbarui chart kelembapan
            if (!charts[`kelembapan-${id}`]) {
                charts[`kelembapan-${id}`] = createChart(`kelembapan-chart-${id}`, 'Kelembapan (%)', { labels: waktu, values: kelembapan }, '#3b82f6');
            } else {
                charts[`kelembapan-${id}`].data.labels = waktu;
                charts[`kelembapan-${id}`].data.datasets[0].data = kelembapan;
                charts[`kelembapan-${id}`].update();
            }
        })
        .catch(err => console.error(`Gagal update data untuk device ${id}`, err));
    }

    // Inisialisasi dan update data saat halaman dimuat
    document.addEventListener('DOMContentLoaded', () => {
        deviceIds.forEach(updateDeviceData);

        // Auto update setiap 60 detik
        setInterval(() => {
            if (!document.hidden) { // hanya update jika tab aktif
                deviceIds.forEach(updateDeviceData);
            }
        }, 60000);
    });
    </script>
</div>
</body>
</html>
<?php include '../footer.php'; ?>
