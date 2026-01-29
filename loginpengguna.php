<?php
include('mahasiswa/db.php');

session_start();

$error = ""; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password']; 

    // Menggunakan Prepared Statement untuk keamanan
    $query = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id']; 

        // Redirect berdasarkan role
        if ($user['role'] === 'member') {
            header("Location: books.php");
            exit();
        } else {
            header("Location: login.php");
            exit();
        }
    } else {
        $error = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengguna - Perpustakaan</title>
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

    <div class="bg-white overflow-hidden flex flex-col md:flex-row w-full min-h-screen">
        
        <div class="w-full md:w-1/2 p-8 md:p-16 flex flex-col justify-center">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">Login Pengguna</h1>
            <p class="text-gray-500 text-sm mb-8">Perpustakaan adalah jendela pengetahuan dan sumber belajar sepanjang hayat.</p>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded-lg mb-4 text-sm flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-4">Username</label>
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

                <button type="submit" class="w-full bg-black text-white py-3 rounded-full font-semibold hover:bg-gray-800 transition duration-300 text-center shadow-lg transform active:scale-95">
                    Login
                </button>
            </form>

            <div class="mt-8 space-y-2 text-center">
                <p class="text-sm text-gray-500">
                    Belum punya akun? 
                    <a href="register.php" class="text-green-600 font-bold hover:text-green-700 hover:underline transition">
                        Daftar Sekarang
                    </a>
                </p>
            </div>
        </div>

        <div class="w-full md:w-1/2 bg-[#F2F9F2] p-8 flex flex-col items-center justify-center text-center">
            <div class="w-full max-w-sm mb-8 transform hover:scale-105 transition duration-500">
               <img src="asset/gambar-1.png" alt="Illustration" class="w-full h-auto object-contain">
            </div>

            <div class="w-full-xs">
                <h2 class="text-2xl font-bold text-gray-800 leading-tight">
                    -- Every book is a step toward a brighter future -- <span class="text-green-600">Perpustakaan</span>
                </h2>
                <div class="flex justify-center space-x-2 mt-6">
                    <span class="w-2 h-2 rounded-full bg-gray-300"></span>
                    <span class="w-2 h-2 rounded-full bg-gray-300"></span>
                    <span class="w-5 h-2 rounded-full bg-black"></span>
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