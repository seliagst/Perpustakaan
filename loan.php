<?php
session_start();
include 'mahasiswa/db.php';

// Proteksi halaman member
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'member') {
    header("Location: loginpengguna.php"); 
    exit();
}

$message = ""; 
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = $_POST['book_id'];
    $loan_date = date('Y-m-d'); 
    $return_date = date('Y-m-d', strtotime('+7 days')); 

    // Menggunakan Prepared Statement untuk keamanan
    $stmt_insert = $conn->prepare("INSERT INTO loans (user_id, book_id, loan_date, return_date) VALUES (?, ?, ?, ?)");
    $stmt_insert->bind_param("iiss", $user_id, $book_id, $loan_date, $return_date);

    if ($stmt_insert->execute()) {
        $message = "Buku berhasil dipinjam! Harap kembalikan sebelum " . $return_date;
    } else {
        $message = "Terjadi kesalahan: " . $conn->error;
    }
}

// Ambil daftar buku untuk dropdown
$result_books = $conn->query("SELECT id, title FROM books");

// Ambil riwayat peminjaman user ini
$sql_loans = "SELECT b.title, l.loan_date, l.return_date 
              FROM loans l 
              JOIN books b ON l.book_id = b.id 
              WHERE l.user_id = ? ORDER BY l.loan_date DESC";
$stmt_loans = $conn->prepare($sql_loans);
$stmt_loans->bind_param('i', $user_id);
$stmt_loans->execute();
$result_loans = $stmt_loans->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman - Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fcfbf9; }
    </style>
</head>
<body class="p-4 md:p-10">

    <div class="w-full-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Peminjaman Buku</h1>
            <a href="books.php" class="text-sm font-semibold text-gray-500 hover:text-black transition">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Galeri
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-8 mb-10 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-book-reader mr-3 text-green-600"></i> Pinjam Koleksi Baru
            </h2>
            
            <form method="post" class="flex flex-col md:flex-row gap-4">
                <div class="flex-grow">
                    <select name="book_id" id="book_id" required 
                        class="w-full px-5 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-400 appearance-none bg-gray-50 transition cursor-pointer">
                        <option value="" disabled selected>Pilih buku yang ingin dipinjam...</option>
                        <?php while ($row = $result_books->fetch_assoc()): ?>
                            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['title']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" class="bg-black text-white px-8 py-3 rounded-full font-bold hover:bg-gray-800 transition shadow-lg transform active:scale-95">
                    Pinjam Sekarang
                </button>
            </form>

            <?php if (!empty($message)): ?>
                <div class="mt-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl text-sm animate-bounce">
                    <i class="fas fa-info-circle mr-2"></i> <?= htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <div class="px-8 py-6 border-b border-gray-50">
                <h2 class="text-xl font-bold text-gray-800 italic">Riwayat Peminjaman Anda</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-400 text-xs uppercase tracking-widest">
                            <th class="px-8 py-4 font-semibold text-center">Judul Buku</th>
                            <th class="px-8 py-4 font-semibold text-center">Tanggal Pinjam</th>
                            <th class="px-8 py-4 font-semibold text-center">Batas Kembali</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if ($result_loans->num_rows > 0): ?>
                            <?php while ($loan = $result_loans->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-8 py-5 text-gray-800 font-medium text-left">
                                        <?= htmlspecialchars($loan['title']) ?>
                                    </td>
                                    
                                    <td class="px-8 py-5 text-gray-500 text-sm text-center">
                                        <i class="far fa-calendar-alt mr-2"></i><?= htmlspecialchars($loan['loan_date']) ?>
                                    </td>
                                    <td class="px-8 py-5 text-center">
                                        <span class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs font-bold">
                                            <?= htmlspecialchars($loan['return_date']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="px-8 py-12 text-center text-gray-400 italic">
                                    Belum ada data peminjaman terdeteksi.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <p class="mt-8 text-center text-gray-400 text-xs italic">
            * Batas waktu peminjaman standar adalah 7 hari kalender.
        </p>
    </div>

</body>
</html>