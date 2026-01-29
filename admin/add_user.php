<?php
session_start();
include '../mahasiswa/db.php';

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Gunakan Prepared Statement untuk keamanan
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'member')");
    $stmt->bind_param("ss", $username, $password);
    
    if ($stmt->execute()) {
        $successMessage = "Pengguna berhasil ditambahkan!";
    } else {
        $errorMessage = "Terjadi kesalahan: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna - Admin</title>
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
<body class="bg-white">

    <div class="bg-white overflow-hidden flex flex-col md:flex-row w-full min-h-screen">
        
        <div class="w-full md:w-1/2 bg-[#F2F9F2] p-8 flex flex-col items-center justify-center text-center border-r border-gray-100">
            <div class="w-full max-w-sm mb-8">
               <img src="../asset/gambar-1.png" alt="Illustration" class="w-full h-auto object-contain">
            </div>

            <div class="max-w-xs">
                <h2 class="text-2xl font-bold text-gray-800 leading-tight">
                    Manajemen <span class="text-green-600">Pengguna</span> Perpustakaan
                </h2>
                <p class="text-gray-500 text-sm mt-4">Tambahkan anggota baru untuk memberikan akses ke koleksi buku digital.</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-16 flex flex-col justify-center">
            <div class="max-w-md mx-auto w-full"> <h1 class="text-3xl font-bold text-gray-800 mb-2">Tambah Anggota</h1>
                <p class="text-gray-500 text-sm mb-8">Isi formulir di bawah ini untuk mendaftarkan member baru.</p>

                <?php if ($successMessage): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4 text-sm">
                        <?php echo $successMessage; ?>
                    </div>
                <?php endif; ?>

                <?php if ($errorMessage): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                        <?php echo $errorMessage; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1 ml-4">Username</label>
                        <input type="text" name="username" placeholder="Masukkan username baru" required 
                            class="w-full px-5 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1 ml-4">Password</label>
                        <input type="password" name="password" placeholder="Masukkan password" required 
                            class="w-full px-5 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 transition">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-4">
                        <button type="submit" class="flex-1 bg-black text-white py-3 rounded-full font-semibold hover:bg-gray-800 transition duration-300">
                            Simpan Member
                        </button>
                        <a href="dashboard.php" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-full font-semibold hover:bg-gray-300 transition duration-300 text-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>

</body>
</html>