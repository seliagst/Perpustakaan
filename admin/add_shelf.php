<?php
session_start();
include '../mahasiswa/db.php';

// Proteksi halaman admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$error = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $shelf_name = $_POST['shelf_name'];

    if (empty($shelf_name)) {
        $error = "Nama rak tidak boleh kosong!";
    } else {
        $stmt = $conn->prepare("INSERT INTO shelves (shelf_name) VALUES (?)");
        $stmt->bind_param("s", $shelf_name);

        if ($stmt->execute()) {
            $new_shelf_id = $stmt->insert_id;
            $success_message = "Rak dengan ID $new_shelf_id dan nama '$shelf_name' berhasil ditambahkan!";
        } else {
            $error = "Terjadi kesalahan: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Rak - Perpustakaan</title>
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
               <img src="../asset/gambar-1.png" alt="Shelf Illustration" class="w-full h-auto object-contain">
            </div>

            <div class="max-w-xs">
                <h2 class="text-2xl font-bold text-gray-800 leading-tight">
                    Kelola <span class="text-green-600">Organisasi Rak</span>
                </h2>
                <p class="text-gray-500 text-sm mt-4">Menambah rak baru memudahkan pengelompokan buku berdasarkan kategori atau genre.</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-16 flex flex-col justify-center bg-white">
            <div class="max-w-md mx-auto w-full"> <h1 class="text-3xl font-bold text-gray-800 mb-2">Tambah Rak Baru</h1>
                <p class="text-gray-500 text-sm mb-8">Masukkan nama kategori rak yang ingin Anda tambahkan.</p>

                <?php if ($error): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4 text-sm animate-pulse">
                        <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4 text-sm">
                        <i class="fas fa-check-circle mr-2"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-2 ml-4">Nama Rak / Kategori</label>
                        <input type="text" name="shelf_name" placeholder="Contoh: Sains, Sejarah, Fiksi" required 
                            class="w-full px-5 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-400 transition">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-4">
                        <button type="submit" class="flex-1 bg-black text-white py-3 rounded-full font-semibold hover:bg-gray-800 transition duration-300 shadow-lg">
                            Tambah Rak
                        </button>
                        <a href="dashboard.php" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-full font-semibold hover:bg-gray-300 transition duration-300 text-center">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>

</body>
</html>