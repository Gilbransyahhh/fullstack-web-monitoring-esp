<?php include '../header.php';
$page_type = 'tanah';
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../cabbage.png" type="image/png" />
    <title>Dashboard Kelembapan Tanah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply font-sans;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <!-- Konten halaman sekarang dibungkus dalam div dengan latar belakang hijau -->
    <div class="bg-gradient-to-br from-green-50 via-emerald-50 to-green-100 min-h-screen flex flex-col p-6 md:p-10">
        <h1 class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-center text-blue-700 mb-4">
            📊 Grafik Kelembapan Tanah Semua Device
        </h1>

        <div class="w-full max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <div class="bg-white p-6 rounded-2xl shadow-lg transition-shadow duration-300 hover:shadow-xl">
                    <h2 class="text-xl font-bold mb-2 text-gray-800">Device ESP<?= $i ?></h2>
                    <p class="text-sm text-gray-600 mb-4 font-mono" id="info<?= $i ?>">Nilai: - | Kelembapan: -%</p>
                    
                    <div class="relative w-full h-80 overflow-hidden">
                        <canvas id="chart<?= $i ?>" class="min-w-[100%] max-w-full h-full"></canvas>
                    </div>
                </div>
            <?php endfor; ?>
        </div>

        <script>
            // Array warna untuk setiap chart
            const chartColors = [
                '#34D399', // Green
                '#60A5FA', // Blue
                '#FBBF24', // Yellow
                '#FB7185', // Rose
            ];

            const MAX_POINTS = 10;
            const chartRefs = {};

            function formatWaktu(waktuServer) {
                const waktu = new Date(waktuServer);
                return waktu.toLocaleTimeString('id-ID', { hour12: false });
            }

            function hitungPersenKelembapan(nilaiADC) {
                const persen = ((1023 - nilaiADC) / 1023) * 100;
                return persen.toFixed(1);
            }

            function initChart(deviceId) {
                const ctx = document.getElementById(`chart${deviceId}`).getContext('2d');
                const color = chartColors[deviceId - 1] || chartColors[0];

                chartRefs[deviceId] = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: [],
                        datasets: [{
                            label: `Kelembapan ESP${deviceId}`,
                            data: [],
                            borderColor: color,
                            backgroundColor: `${color}40`,
                            fill: true,
                            tension: 0.3,
                            pointBackgroundColor: color,
                            pointBorderColor: '#fff',
                            pointHoverBackgroundColor: '#fff',
                            pointHoverBorderColor: color,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: false,
                        scales: {
                            x: {
                                title: { display: true, text: 'Waktu' },
                                ticks: { color: '#4B5563', font: { size: 11 } },
                                grid: { color: 'rgba(0,0,0,0.1)' }
                            },
                            y: {
                                title: { display: true, text: 'Nilai ADC (0-1023)' },
                                ticks: { color: '#4B5563' },
                                grid: { color: 'rgba(0,0,0,0.1)' },
                                min: 0,
                                max: 1023,
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                backgroundColor: 'rgba(0,0,0,0.8)',
                                titleFont: { size: 14 },
                                bodyFont: { size: 12 },
                                callbacks: {
                                    label: ctx => {
                                        const nilai = ctx.parsed.y;
                                        const persen = hitungPersenKelembapan(nilai);
                                        return `Nilai: ${nilai} | Kelembapan: ${persen}%`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            function updateChart(deviceId) {
                fetch(`../data/getall_kelembapan.php?id_device=${deviceId}&t=${Date.now()}`, { cache: "no-store" })
                    .then(res => res.json())
                    .then(data => {
                        if (!data || !Array.isArray(data)) return;

                        const labels = data.map(item => formatWaktu(item.waktu));
                        const values = data.map(item => parseInt(item.nilai));

                        const chart = chartRefs[deviceId];
                        chart.data.labels = labels.slice(-MAX_POINTS);
                        chart.data.datasets[0].data = values.slice(-MAX_POINTS);
                        chart.update();

                        const lastValue = values[values.length - 1];
                        const persen = hitungPersenKelembapan(lastValue);
                        const infoText = `Nilai: ${lastValue} | Kelembapan: ${persen}%`;
                        document.getElementById(`info${deviceId}`).textContent = infoText;
                    })
                    .catch(err => console.error(`Device ${deviceId} error:`, err));
            }

            document.addEventListener('DOMContentLoaded', () => {
                [1, 2, 3, 4].forEach(deviceId => {
                    initChart(deviceId);
                    updateChart(deviceId);
                });

                // Auto update tiap 10 detik
                setInterval(() => {
                    [1, 2, 3, 4].forEach(updateChart);
                }, 10000);
            });
        </script>
    </div>
</body>
</html>
<?php include '../footer.php'; ?>
