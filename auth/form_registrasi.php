<?php
session_start();

// Kalau user sudah login, jangan izinkan ke halaman login lagi
if (isset($_SESSION['username'])) {
    header("Location: ../pages/dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>
    <link rel="icon" href="../cabbage.png" type="image/png" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 via-emerald-50 to-green-100 flex items-center justify-center min-h-screen p-6">

    <div class="absolute inset-0 bg-cover bg-center opacity-20" style="background-image: url('https://images.unsplash.com/photo-1579546995646-c2253303666d?q=80&w=2940&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');"></div>
    <div class="relative z-10 bg-white/80 backdrop-blur-md p-8 sm:p-12 rounded-3xl shadow-2xl border border-gray-200 w-full max-w-md text-center transform transition-all duration-300 hover:scale-[1.01]">
        
        <div class="mb-8">
            <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Buat Akun Baru 🌱</h1>
            <p class="mt-2 text-gray-500 text-lg">Daftar sekarang untuk memulai.</p>
        </div>
        
        <form action="register.php" method="post" class="space-y-6">
            <div>
                <label for="username" class="block text-left text-sm font-medium text-gray-600 mb-2">Username</label>
                <div class="relative">
                    <input type="text" name="username" id="username" required
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl bg-white focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-200 peer"
                           placeholder="Pilih username Anda">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400 peer-focus:text-green-500 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
            </div>

            <div>
                <label for="password" class="block text-left text-sm font-medium text-gray-600 mb-2">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl bg-white focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-200 peer"
                           placeholder="Buat password">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400 peer-focus:text-green-500 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15a2 2 0 110-4 2 2 0 010 4z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19.5l-7.25-4.18V8.68L12 4.5l7.25 4.18v6.64L12 19.5z" />
                    </svg>
                </div>
            </div>
            
            <div>
                <label for="confirm_password" class="block text-left text-sm font-medium text-gray-600 mb-2">Konfirmasi Password</label>
                <div class="relative">
                    <input type="password" name="confirm_password" id="confirm_password" required
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl bg-white focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-200 peer"
                           placeholder="Ulangi password Anda">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400 peer-focus:text-green-500 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15a2 2 0 110-4 2 2 0 010 4z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19.5l-7.25-4.18V8.68L12 4.5l7.25 4.18v6.64L12 19.5z" />
                    </svg>
                </div>
            </div>

            <button type="submit"
                    class="w-full p-3 bg-green-500 text-white font-bold rounded-xl shadow-lg hover:bg-green-600 transition-all duration-300 transform hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-green-300">
                Daftar
            </button>
        </form>
        <div class="mt-6 text-sm text-gray-600">
            Sudah punya akun?
            <a href="form_login.php" class="text-green-600 font-semibold hover:underline">Login sekarang</a>
        </div>
    </div>
</body>
</html>