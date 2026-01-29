<?php
session_start();
include '../mahasiswa/db.php';

$successMessage = "";
$errorMessage = "";

// Ambil semua data rak untuk ditampilkan di dropdown
$shelves_query = $conn->query("SELECT * FROM shelves ORDER BY id_shelf ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $published_year = $_POST['published_year'];
    $shelf_id = $_POST['shelf_id'];
    
    // --- Logika Unggah Gambar ---
    $gambar_nama = $_FILES['cover']['name'];
    $gambar_tmp  = $_FILES['cover']['tmp_name'];
    $direktori   = "../asset/"; 
    
    $gambar_baru = date('dmYHis') . "_" . $gambar_nama;
    $target_file = $direktori . $gambar_baru;

    // 1. Validasi Input Angka
    if (!is_numeric($published_year)) {
        $errorMessage = "Tahun Terbit harus berupa angka.";
    } else {
        // 2. Cek apakah ID Rak benar-benar ada di database (Double Check)
        $query_check = $conn->prepare("SELECT id_shelf FROM shelves WHERE id_shelf = ?");
        $query_check->bind_param("i", $shelf_id);
        $query_check->execute();
        $res_check = $query_check->get_result();

        if ($res_check->num_rows == 0) {
            $errorMessage = "ID Rak tidak valid atau tidak ditemukan.";
        } else {
            // 3. Proses Unggah dan Simpan
            if (move_uploaded_file($gambar_tmp, $target_file)) {
                $stmt = $conn->prepare("INSERT INTO books (title, author, published_year, shelf_id, cover) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("ssiis", $title, $author, $published_year, $shelf_id, $gambar_baru);

                if ($stmt->execute()) {
                    $successMessage = "Buku berhasil ditambahkan ke Rak #$shelf_id!";
                } else {
                    $errorMessage = "Gagal menyimpan ke database.";
                }
                $stmt->close();
            } else {
                $errorMessage = "Gagal mengunggah gambar. Cek izin folder 'asset'.";
            }
        }
        $query_check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white">

    <div class="bg-white overflow-hidden flex flex-col md:flex-row w-full min-h-screen">
        
        <div class="w-full md:w-1/2 bg-[#F2F9F2] p-8 flex flex-col items-center justify-center text-center border-r border-gray-100">
            <div class="w-full max-w-sm mb-8">
               <img src="../asset/gambar-1.png" alt="Book Illustration" class="w-full h-auto object-contain">
            </div>
            <div class="max-w-xs">
                <h2 class="text-2xl font-bold text-gray-800 leading-tight">
                    Kelola <span class="text-green-600">Rak Buku</span>
                </h2>
                <p class="text-gray-500 text-sm mt-4">Sistem sekarang hanya mengizinkan buku ditempatkan pada rak yang sudah terdaftar.</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-16 flex flex-col justify-center bg-white">
            <div class="max-w-md mx-auto w-full">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Input Buku Baru</h1>
                <p class="text-gray-500 text-sm mb-6">Lengkapi informasi dan pilih lokasi rak.</p>

                <?php if ($successMessage): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4 text-sm flex items-center">
                        <i class="fas fa-check-circle mr-2"></i> <?php echo $successMessage; ?>
                    </div>
                <?php endif; ?>

                <?php if ($errorMessage): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4 text-sm flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i> <?php echo $errorMessage; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="text" name="title" placeholder="Judul Buku" required 
                        class="w-full px-5 py-3 rounded-full border border-gray-300 focus:ring-2 focus:ring-green-400 focus:outline-none transition">
                    
                    <input type="text" name="author" placeholder="Nama Penulis" required 
                        class="w-full px-5 py-3 rounded-full border border-gray-300 focus:ring-2 focus:ring-green-400 focus:outline-none transition">
                    
                    <div class="flex gap-3">
                        <input type="number" name="published_year" placeholder="Tahun Terbit" required 
                            class="w-1/2 px-5 py-3 rounded-full border border-gray-300 focus:ring-2 focus:ring-green-400 focus:outline-none transition text-sm">
                        
                        <select name="shelf_id" required 
                            class="w-1/2 px-5 py-3 rounded-full border border-gray-300 focus:ring-2 focus:ring-green-400 focus:outline-none transition text-sm bg-white appearance-none cursor-pointer">
                            <option value="" disabled selected>Pilih Rak</option>
                            <?php while($shelf = $shelves_query->fetch_assoc()): ?>
                                <option value="<?php echo $shelf['id_shelf']; ?>">
                                    Rak #<?php echo $shelf['id_shelf']; ?> (<?php echo $shelf['shelf_name']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mt-2">
                        <label class="block text-[10px] font-black text-gray-400 mb-1 ml-4 uppercase tracking-widest">Unggah Sampul</label>
                        <input type="file" name="cover" accept="image/*" required
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-6">
                        <button type="submit" class="flex-1 bg-black text-white py-3 rounded-full font-bold hover:bg-gray-800 transition shadow-lg transform active:scale-95">
                            Simpan Buku
                        </button>
                        <a href="dashboard.php" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-full font-bold hover:bg-gray-300 transition text-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>