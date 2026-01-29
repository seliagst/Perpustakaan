<?php
session_start();
include '../mahasiswa/db.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM books WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

// Jika buku tidak ditemukan
if (!$book) {
    echo "Buku tidak ditemukan.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - <?php echo htmlspecialchars($book['title']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #fcfbf9; 
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body class="min-h-screen">

    <div class="w-full min-h-screen flex flex-col">
        
        <div class="p-6 md:px-12 bg-white/50 backdrop-blur-sm border-b border-gray-100">
            <a href="dashboard.php" class="text-sm font-semibold text-gray-500 hover:text-black transition inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="flex-1 flex flex-col md:flex-row bg-white overflow-hidden">
            
            <div class="w-full md:w-2/5 bg-gray-50 flex items-center justify-center p-10 md:p-20 border-r border-gray-100">
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-gray-200 to-gray-100 rounded-lg blur opacity-25"></div>
                    <?php 
                        $coverPath = !empty($book['cover']) ? "../asset/" . $book['cover'] : "../asset/default-cover.png";
                    ?>
                    <img src="<?php echo $coverPath; ?>" 
                         alt="Cover Buku" 
                         class="relative w-72 md:w-80 h-auto object-cover rounded-lg shadow-2xl transform transition duration-500 group-hover:scale-105">
                </div>
            </div>

            <div class="w-full md:w-3/5 p-8 md:p-20 flex flex-col justify-center">
                <div class="max-w-2xl">
                    <span class="text-sm font-bold text-green-600 uppercase tracking-widest mb-4 block">Informasi Koleksi</span>
                    <h1 class="text-5xl font-extrabold text-gray-800 leading-tight mb-8">
                        <?php echo htmlspecialchars($book['title']); ?>
                    </h1>
                    
                    <div class="space-y-8">
                        <div class="flex items-start">
                            <div class="bg-gray-100 p-4 rounded-2xl mr-6">
                                <i class="fas fa-pen-nib text-xl text-gray-600"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mb-1">Penulis</p>
                                <p class="text-2xl text-gray-700 font-semibold"><?php echo htmlspecialchars($book['author']); ?></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                            <div class="flex items-start">
                                <div class="bg-gray-100 p-4 rounded-2xl mr-6">
                                    <i class="fas fa-calendar-alt text-xl text-gray-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mb-1">Tahun Terbit</p>
                                    <p class="text-2xl text-gray-700 font-semibold"><?php echo htmlspecialchars($book['published_year']); ?></p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-gray-100 p-4 rounded-2xl mr-6">
                                    <i class="fas fa-layer-group text-xl text-gray-600"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mb-1">Lokasi Rak</p>
                                    <p class="text-2xl text-gray-700 font-semibold">#<?php echo htmlspecialchars($book['shelf_id']); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-10 mt-10 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-6">
                            <div class="text-sm text-gray-400 font-mono tracking-tight">Database Record ID: <?php echo $book['id']; ?></div>
                            <div class="flex gap-4 w-full sm:w-auto">
                                 <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="w-full sm:w-auto text-center bg-black text-white px-10 py-4 rounded-full text-sm font-bold hover:bg-gray-800 transition shadow-xl transform hover:-translate-y-1">
                                    Edit Informasi Buku
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 text-center bg-gray-50 border-t border-gray-100">
            <p class="text-gray-400 text-xs italic tracking-wide">
                Data ini dikelola secara real-time melalui sistem manajemen perpustakaan digital pusat.
            </p>
        </div>
    </div>

</body>
</html>