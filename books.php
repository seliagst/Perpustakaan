<?php
include 'mahasiswa/db.php';

// Ambil data buku termasuk kolom cover
$sql = "SELECT * FROM books";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fcfbf9; }
        .book-card:hover img { transform: scale(1.05); }
        /* Style untuk modal zoom */
        #imageModal { transition: opacity 0.3s ease; }
        #imageModal.hidden { display: none; opacity: 0; }
        #imageModal.flex { display: flex; opacity: 1; }
    </style>
</head>
<body class="p-4 md:p-10">

    <div id="imageModal" class="hidden fixed inset-0 z-50 bg-black/90 items-center justify-center p-4" onclick="closeModal()">
        <button class="absolute top-5 right-5 text-white text-3xl hover:text-gray-300 transition">
            <i class="fas fa-times"></i>
        </button>
        <img id="modalImg" src="" alt="Zoomed Cover" class="max-h-[90vh] max-w-full rounded-lg shadow-2xl transition-transform duration-300 scale-95 md:scale-100">
    </div>

    <div class="max-w-7xl mx-auto flex justify-between items-center mb-10">
        <div>
            <h1 class="text-4xl font-bold text-gray-800 tracking-tight">Keep the story going..</h1>
            <p class="text-gray-500 mt-2">Klik sampul untuk memperbesar atau lihat detail buku.</p>
        </div>
        <div class="flex gap-4">
            <a href="index.php" class="p-3 bg-white border border-gray-200 rounded-full hover:bg-gray-50 transition shadow-sm">
                <i class="fas fa-home text-gray-600"></i>
            </a>
            <a href="loan.php" class="bg-black text-white px-6 py-3 rounded-full font-semibold hover:bg-gray-800 transition shadow-lg">
                Start reading <i class="fas fa-arrow-right ml-2 text-sm"></i>
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8">
        
        <?php while($row = $result->fetch_assoc()) { 
            $coverPath = !empty($row['cover']) ? "asset/" . $row['cover'] : "asset/default-cover.png";
        ?>
            <div class="book-card group block cursor-pointer">
                <div class="relative overflow-hidden rounded-2xl aspect-[3/4] bg-gray-100 mb-4 transition-all duration-500 shadow-md group-hover:shadow-xl" 
                     onclick="openModal('<?php echo $coverPath; ?>')">
                    <img src="<?php echo $coverPath; ?>" 
                        alt="<?php echo $row['title']; ?>" 
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <i class="fas fa-search-plus text-white text-3xl"></i>
                    </div>
                </div>
                
                <div class="px-1">
                    <a href="admin/view_book.php?id=<?php echo $row['id']; ?>">
                        <h3 class="font-extrabold text-gray-900 text-lg leading-tight truncate hover:text-gray-600 transition-colors">
                            <?php echo $row['title']; ?>
                        </h3>
                    </a>
                    <p class="text-gray-400 text-sm mt-1 font-medium italic">
                        <?php echo $row['author']; ?>
                    </p>
                    
                    <div class="flex items-center mt-3 gap-2 text-[10px] font-bold uppercase tracking-tighter text-gray-500">
                        <span class="bg-gray-100 px-2 py-1 rounded">
                            <?php echo $row['published_year']; ?>
                        </span>
                        <span class="text-gray-300">|</span>
                        <span>Shelf: <?php echo $row['shelf_id']; ?></span>
                    </div>
                </div>
            </div>
        <?php } ?>

    </div>

    <div class="max-w-7xl mx-auto mt-16 pt-8 border-t border-gray-200 flex justify-between items-center text-sm text-gray-400">
        <p><i class="fas fa-info-circle mr-2"></i>Klik pada gambar untuk melihat sampul lebih besar.</p>
        <p class="font-bold text-gray-600"><?php echo $result->num_rows; ?> / 60 books</p>
    </div>

    <script>
        function openModal(imgSrc) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImg');
            
            modalImg.src = imgSrc;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            // Prevent scrolling when modal is open
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('imageModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            // Re-enable scrolling
            document.body.style.overflow = 'auto';
        }

        // Tutup modal jika menekan tombol Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") closeModal();
        });
    </script>

</body>
</html>