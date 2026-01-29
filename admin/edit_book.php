<?php
session_start();
include '../mahasiswa/db.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'];
$successMessage = ""; 
$errorMessage = ""; 

// 1. Ambil semua daftar rak untuk dropdown
$shelves_query = $conn->query("SELECT * FROM shelves ORDER BY id_shelf ASC");

// 2. Ambil data buku lama
$query = "SELECT * FROM books WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $published_year = $_POST['published_year'];
    $author = $_POST['author'];
    $shelf_id = $_POST['shelf_id']; 
    
    // Logika Ganti Gambar
    $gambar_nama = $_FILES['cover']['name'];
    $gambar_tmp  = $_FILES['cover']['tmp_name'];
    
    if (!empty($gambar_nama)) {
        $direktori = "../asset/";
        $gambar_baru = date('dmYHis') . "_" . $gambar_nama;
        move_uploaded_file($gambar_tmp, $direktori . $gambar_baru);
        
        if ($book['cover'] && file_exists($direktori . $book['cover'])) {
            unlink($direktori . $book['cover']);
        }
    } else {
        $gambar_baru = $book['cover'];
    }

    if (!is_numeric($published_year) || $published_year < 1900 || $published_year > 2099) {
        $errorMessage = "Masukkan tahun yang valid (1900 - 2099).";
    } else {
        // UPDATE query
        $query = "UPDATE books SET title = ?, published_year = ?, author = ?, cover = ?, shelf_id = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('sissii', $title, $published_year, $author, $gambar_baru, $shelf_id, $id);
        
        if ($stmt->execute()) {
            $successMessage = "Informasi buku dan rak berhasil diperbarui!";
            // Refresh data untuk tampilan terbaru
            $book['title'] = $title;
            $book['author'] = $author;
            $book['published_year'] = $published_year;
            $book['cover'] = $gambar_baru;
            $book['shelf_id'] = $shelf_id;
        } else {
            $errorMessage = "Terjadi kesalahan: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white">

    <div class="bg-white overflow-hidden flex flex-col md:flex-row w-full min-h-screen">
        
        <div class="w-full md:w-1/2 bg-[#F2F9F2] p-8 flex flex-col items-center justify-center text-center border-r border-gray-100">
            <div class="w-56 h-80 mb-6 shadow-2xl rounded-lg overflow-hidden bg-gray-200">
                <?php 
                    $coverPath = !empty($book['cover']) ? "../asset/" . $book['cover'] : "../asset/default-cover.png";
                ?>
                <img src="<?php echo $coverPath; ?>" alt="Cover Preview" class="w-full h-full object-cover">
            </div>
            <div class="max-w-xs">
                <div class="bg-black text-white px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest mb-3 inline-block">
                    Lokasi: Rak #<?php echo htmlspecialchars($book['shelf_id']); ?>
                </div>
                <h2 class="text-xl font-bold text-gray-800 uppercase tracking-wider">Pratinjau Sampul</h2>
                <p class="text-gray-500 text-xs mt-2 italic">Pastikan informasi rak sudah sesuai dengan penempatan fisik buku.</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-16 flex flex-col justify-center bg-white">
            <div class="max-w-md mx-auto w-full">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Data Buku</h1>
                <p class="text-gray-500 text-sm mb-8">Ubah informasi koleksi dengan memilih rak yang tersedia.</p>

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
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-4 text-left">Judul Buku</label>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required 
                            class="w-full px-5 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-400 transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-4 text-left">Nama Penulis</label>
                            <input type="text" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required 
                                class="w-full px-5 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-400 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-4 text-left">Pilih Rak</label>
                            <select name="shelf_id" required 
                                class="w-full px-5 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-400 transition bg-white cursor-pointer appearance-none">
                                <?php 
                                // Reset pointer result set rak
                                $shelves_query->data_seek(0);
                                while($shelf = $shelves_query->fetch_assoc()): 
                                    $selected = ($shelf['id_shelf'] == $book['shelf_id']) ? "selected" : "";
                                ?>
                                    <option value="<?php echo $shelf['id_shelf']; ?>" <?php echo $selected; ?>>
                                        Rak #<?php echo $shelf['id_shelf']; ?> (<?php echo $shelf['shelf_name']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-4 text-left">Tahun Terbit</label>
                        <input type="number" name="published_year" value="<?php echo $book['published_year']; ?>" required min="1900" max="2099"
                            class="w-full px-5 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-400 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-4 text-left">Ganti Sampul (Opsional)</label>
                        <input type="file" name="cover" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-6">
                        <button type="submit" class="flex-1 bg-black text-white py-3 rounded-full font-bold hover:bg-gray-800 transition shadow-lg transform active:scale-95">
                            Simpan Perubahan
                        </button>
                        <a href="dashboard.php" class="flex-1 bg-gray-200 text-gray-800 py-3 rounded-full font-bold hover:bg-gray-300 transition text-center flex items-center justify-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>