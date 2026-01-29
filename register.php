<?php
session_start();
include 'mahasiswa/db.php';

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password']; 
    
    // Gunakan Prepared Statement untuk keamanan
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'member')");
    $stmt->bind_param("ss", $username, $password);
    
    if ($stmt->execute()) {
        $successMessage = "Pengguna berhasil didaftarkan! Silakan login.";
    } else {
        $errorMessage = "Terjadi kesalahan atau username sudah digunakan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="bg-white overflow-hidden flex flex-col md:flex-row-reverse w-full min-h-screen">
        
        <div class="w-full md:w-1/2 p-8 md:p-16 flex flex-col justify-center bg-white">
            <div class="max-w-md mx-auto w-full">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">Join us!</h1>
                <p class="text-gray-500 text-sm mb-8">Mulai petualangan literasimu dengan membuat akun perpustakaan hari ini.</p>

                <?php if ($successMessage): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded-lg mb-4 text-sm flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?php echo $successMessage; ?>
                    </div>
                <?php endif; ?>

                <?php if ($errorMessage): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded-lg mb-4 text-sm flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?php echo $errorMessage; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-4">Username Baru</label>
                        <input type="text" name="username" placeholder="Masukkan username" required 
                            class="w-full px-5 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 transition">
                    </div>
                    <div class="relative">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-4">Password</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required 
                            class="w-full px-5 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 transition">
                        <button type="button" onclick="togglePassword()" class="absolute right-4 top-10 text-gray-400 hover:text-gray-600 transition">
                            <i id="eye-icon" class="far fa-eye-slash"></i>
                        </button>
                    </div>

                    <button type="submit" class="w-full bg-black text-white py-3 rounded-full font-semibold hover:bg-gray-800 transition duration-300 shadow-lg transform active:scale-95">
                        Daftar Sekarang
                    </button>
                </form>

                <p class="text-center text-sm text-gray-500 mt-8">
                    Already have an account? 
                    <a href="loginpengguna.php" class="text-green-600 font-bold hover:text-green-700 hover:underline transition">Login here</a>
                </p>
            </div>
        </div>

        <div class="w-full md:w-1/2 bg-[#F2F9F2] p-8 flex flex-col items-center justify-center text-center">
            <div class="w-full max-w-sm mb-8 transform hover:scale-105 transition duration-500">
               <img src="asset/gambar-1.png" alt="Illustration" class="w-full h-auto object-contain">
            </div>

            <div class="max-w-xs">
                <h2 class="text-2xl font-bold text-gray-800 leading-tight">
                    Create an account to <br><span class="text-green-600">Access Books</span>
                </h2>
                <div class="flex justify-center space-x-2 mt-6">
                    <span class="w-5 h-2 rounded-full bg-black"></span>
                    <span class="w-2 h-2 rounded-full bg-gray-300"></span>
                    <span class="w-2 h-2 rounded-full bg-gray-300"></span>
                </div>
            </div>
        </div>

    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }
    </script>
</body>
</html>