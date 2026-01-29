<?php
session_start();
// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

include '../mahasiswa/db.php'; 

// Query Data - Menggunakan ORDER BY agar data terbaru muncul di atas
$result_users = $conn->query("SELECT * FROM users ORDER BY id DESC");
$result_books = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fcfbf9; scroll-behavior: smooth; margin: 0; padding: 0; }
        tr { transition: all 0.2s ease-in-out; }
    </style>
</head>
<body class="p-8 md:p-12">

    <div class="w-full">
        <header class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Admin Dashboard</h1>
                <p class="text-gray-500 mt-2 font-medium italic">"Keep the story going, manage the legacy."</p>
            </div>
            
            <div class="flex flex-wrap gap-3">
                <a href="add_user.php" class="bg-white border border-gray-200 px-5 py-2.5 rounded-full text-sm font-bold hover:shadow-md hover:border-blue-200 transition flex items-center">
                    <i class="fas fa-user-plus mr-2 text-blue-500"></i> Tambah User
                </a>
                <a href="add_book.php" class="bg-white border border-gray-200 px-5 py-2.5 rounded-full text-sm font-bold hover:shadow-md hover:border-green-200 transition flex items-center">
                    <i class="fas fa-plus mr-2 text-green-500"></i> Tambah Buku
                </a>
                <a href="add_shelf.php" class="bg-white border border-gray-200 px-5 py-2.5 rounded-full text-sm font-bold hover:shadow-md hover:border-orange-200 transition flex items-center">
                    <i class="fas fa-layer-group mr-2 text-orange-500"></i> Tambah Rak
                </a>
                <a href="logout.php" class="bg-black text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-lg hover:bg-gray-800 transition">
                    Keluar Sistem
                </a>
            </div>
        </header>

        <div class="grid grid-cols-1 gap-12">
            
            <section id="users">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-users-cog mr-3 text-gray-400"></i> Manajemen Pengguna
                    </h2>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-100 px-3 py-1 rounded-full">
                        <?= $result_users->num_rows ?> Terdaftar
                    </span>
                </div>
                
                <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50/50 border-b border-gray-100">
                                <tr class="text-[10px] uppercase tracking-[0.2em] text-gray-400 font-black">
                                    <th class="px-8 py-4 text-center">ID</th>
                                    <th class="px-8 py-4">Username</th>
                                    <th class="px-8 py-4">Akses / Role</th>
                                    <th class="px-8 py-4 text-center">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php while ($user = $result_users->fetch_assoc()): ?>
                                <tr class="hover:bg-blue-50/30 transition-all">
                                    <td class="px-8 py-5 text-sm font-mono text-gray-400 text-center">#<?= $user['id'] ?></td>
                                    <td class="px-8 py-5 text-sm font-bold text-gray-800"><?= htmlspecialchars($user['username']) ?></td>
                                    <td class="px-8 py-5">
                                        <span class="px-3 py-1 text-[9px] font-black uppercase rounded-full <?= $user['role'] == 'admin' ? 'bg-purple-100 text-purple-600' : 'bg-blue-100 text-blue-600' ?>">
                                            <?= $user['role'] ?>
                                        </span>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="flex justify-center gap-2">
                                            <a href="view_user.php?id=<?= $user['id'] ?>" class="p-2 text-gray-300 hover:text-green-500 transition-colors" title="Lihat Profil"><i class="fas fa-eye"></i></a>
                                            <a href="edit_user.php?id=<?= $user['id'] ?>" class="p-2 text-gray-300 hover:text-blue-500 transition-colors" title="Edit Data"><i class="fas fa-pen-to-square"></i></a>
                                            <button onclick="confirmDelete('u', <?= $user['id'] ?>)" class="p-2 text-gray-300 hover:text-red-500 transition-colors" title="Hapus"><i class="fas fa-trash-can"></i></button>
                                            
                                            <form id="del-u-<?= $user['id'] ?>" action="delete_user.php" method="POST" class="hidden">
                                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="books">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-book-open mr-3 text-gray-400"></i> Inventaris Koleksi
                    </h2>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-100 px-3 py-1 rounded-full">
                        <?= $result_books->num_rows ?> Judul
                    </span>
                </div>
                
                <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50/50 border-b border-gray-100">
                                <tr class="text-[10px] uppercase tracking-[0.2em] text-gray-400 font-black">
                                    <th class="px-8 py-4 text-center">ID</th>
                                    <th class="px-8 py-4">Judul Buku</th>
                                    <th class="px-8 py-4">Penulis</th>
                                    <th class="px-8 py-4 text-center">Tahun</th>
                                    <th class="px-8 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php while ($book = $result_books->fetch_assoc()): ?>
                                <tr class="hover:bg-green-50/30 transition-all">
                                    <td class="px-8 py-5 text-sm font-mono text-gray-400 text-center"><?= $book['id'] ?></td>
                                    <td class="px-8 py-5 text-sm font-bold text-gray-800 leading-tight"><?= htmlspecialchars($book['title']) ?></td>
                                    <td class="px-8 py-5 text-sm text-gray-500 italic"><?= htmlspecialchars($book['author']) ?></td>
                                    <td class="px-8 py-5 text-sm text-gray-600 text-center font-medium"><?= $book['published_year'] ?></td>
                                    <td class="px-8 py-5">
                                        <div class="flex justify-center gap-2">
                                            <a href="view_book.php?id=<?= $book['id'] ?>" class="p-2 text-gray-300 hover:text-green-600 transition-colors"><i class="fas fa-info-circle"></i></a>
                                            <a href="edit_book.php?id=<?= $book['id'] ?>" class="p-2 text-gray-300 hover:text-blue-600 transition-colors"><i class="fas fa-edit"></i></a>
                                            <button onclick="confirmDelete('b', <?= $book['id'] ?>)" class="p-2 text-gray-300 hover:text-red-500 transition-colors"><i class="fas fa-trash"></i></button>
                                            
                                            <form id="del-b-<?= $book['id'] ?>" action="delete_book.php" method="POST" class="hidden">
                                                <input type="hidden" name="id" value="<?= $book['id'] ?>">
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <footer class="mt-20 py-8 border-t border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-[10px] font-black text-gray-300 uppercase tracking-[0.3em]">© 2026 Perpustakaan Digital System</p>
            <div class="flex gap-6">
                <a href="#" class="text-gray-200 hover:text-pink-400 transition transform hover:scale-110"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-gray-200 hover:text-black transition transform hover:scale-110"><i class="fab fa-github"></i></a>
            </div>
        </footer>
    </div>

    <script>
        function confirmDelete(type, id) {
            const message = type === 'u' ? 'Hapus pengguna ini?' : 'Hapus buku ini dari database?';
            if (confirm(message)) {
                document.getElementById('del-' + type + '-' + id).submit();
            }
        }
    </script>
</body>
</html>