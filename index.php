<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus | Gerbang Utama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        .full-min-height {
            min-height: 100vh;
        }
    </style>
</head>
<body class="bg-white">

    <div class="flex flex-col md:flex-row w-full full-min-height">
        
        <div class="w-full md:w-1/2 p-10 md:p-24 flex flex-col justify-center bg-white">
            <div class="max-w-md mx-auto w-full"> 
                <div class="mb-12 text-left">
                    <span class="text-xs font-bold uppercase tracking-[0.4em] text-gray-400 block mb-4">Digital Library</span>
                    <h1 class="text-5xl font-extrabold text-gray-900 leading-tight tracking-tight">Selamat Datang.</h1>
                    <p class="text-gray-500 mt-4 text-lg leading-relaxed">Pilih gerbang masuk untuk mulai menjelajahi jendela dunia.</p>
                </div>

                <div class="space-y-6">
                    <a href="loginpengguna.php" class="flex items-center justify-between p-6 bg-black text-white rounded-2xl shadow-2xl shadow-black/20 hover:bg-gray-800 transition-all group">
                        <div class="flex items-center">
                            <i class="fas fa-users mr-4 text-xl"></i>
                            <span class="font-bold text-lg tracking-tight">Login Pengguna</span>
                        </div>
                        <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                    </a>

                    <a href="login.php" class="flex items-center justify-between p-6 bg-white border-2 border-gray-100 rounded-2xl text-gray-700 font-bold hover:border-black hover:text-black transition-all group shadow-sm">
                        <div class="flex items-center">
                            <i class="fas fa-user-shield mr-4 text-xl"></i>
                            <span class="text-lg tracking-tight">Akses Administrator</span>
                        </div>
                        <i class="fas fa-chevron-right text-gray-300 group-hover:text-black transition-colors"></i>
                    </a>
                </div>

                <div class="mt-16 pt-8 border-t border-gray-100">
                    <p class="text-gray-500 text-sm">Belum punya akun? 
                        <a href="register.php" class="text-black font-extrabold hover:underline ml-1">
                            Daftar Member Baru
                        </a>
                    </p>
                    <p class="text-[10px] text-gray-300 uppercase font-bold tracking-[0.3em] mt-8">© 2026 E-Library System</p>
                </div>
            </div>
        </div>

        <div class="w-full md:w-1/2 bg-black flex flex-col items-center justify-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-white/5 rounded-full blur-[100px]"></div>

            <div class="relative z-10 w-full px-12 md:px-24 text-center">
                <img src="asset/gambar-2.png" 
                    alt="Illustration" 
                    class="w-full max-w-sm mx-auto block transition-transform duration-700 transform hover:scale-[1.05]">
                
                <div class="mt-12 text-center text-white px-4">
                    <h2 class="text-2xl font-normal leading-tight tracking-wide">
                        "Open a book, <br>
                        <span class="font-extrabold italic text-gray-400 uppercase tracking-[0.2em] text-xl">Open your mind</span>"
                    </h2>
                </div>
            </div>
        </div>

    </div>

</body>
</html>