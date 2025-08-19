<?php
// Deteksi halaman saat ini
$current_page = basename($_SERVER['PHP_SELF']);

// Tentukan link transkrip data sesuai halaman dashboard
if ($current_page == 'udara.php') {
    $transkrip_link = 'transkrip_data_udara.php';
} elseif ($current_page == 'tanah.php') {
    $transkrip_link = 'transkripdata.php';
} else {
    // Default
    $transkrip_link = 'transkripdata.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../cabbage.png" type="image/png" />
    <title>Greenhouse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply font-sans;
            }
        }
    </style>
</head>
<body class="bg-gray-100">

<header class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
        
        <div class="flex items-center space-x-3">
            <span class="text-2xl">🌿</span>
            <h1 class="text-xl font-bold text-green-700">Greenhouse</h1>
        </div>

        <button id="hamburger-menu" class="md:hidden text-gray-700 focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path id="hamburger-icon-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                <path id="hamburger-icon-close" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <nav id="nav-menu" class="hidden md:flex md:space-x-6">
            <a href="<?php echo $transkrip_link; ?>" class="text-gray-700 hover:text-green-700 font-medium">Transkrip Data</a>
            <a href="history.php" class="text-gray-700 hover:text-green-700 font-medium">Riwayat Data</a>
            <a href="dashboard.php" class="text-gray-700 hover:text-green-700 font-medium">Dashboard</a>
            <a href="../auth/logout.php" class="text-red-600 hover:text-red-800 font-medium">Logout</a>
        </nav>
    </div>

    <div id="dropdown-menu" class="hidden md:hidden bg-white shadow-lg py-2">
        <a href="<?php echo $transkrip_link; ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Transkrip Data</a>
        <a href="history.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Riwayat Data</a>
        <a href="dashboard.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Dashboard</a>
        <a href="../auth/logout.php" class="block px-4 py-2 text-red-600 hover:bg-gray-100">Logout</a>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const hamburgerBtn = document.getElementById('hamburger-menu');
        const dropdownMenu = document.getElementById('dropdown-menu');
        const openIcon = document.getElementById('hamburger-icon-open');
        const closeIcon = document.getElementById('hamburger-icon-close');

        hamburgerBtn.addEventListener('click', () => {
            dropdownMenu.classList.toggle('hidden');
            openIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });

        dropdownMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                dropdownMenu.classList.add('hidden');
                openIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            });
        });
    });
</script>

</body>
</html>
