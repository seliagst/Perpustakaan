<?php
session_start();
include '../mahasiswa/db.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'];

// 1. Ambil Data Profil Pengguna
$query_user = "SELECT * FROM users WHERE id = ?";
$stmt_user = $conn->prepare($query_user);
$stmt_user->bind_param('i', $id);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();

// 2. Ambil Daftar Buku yang Sedang Dipinjam
$query_loans = "SELECT l.id AS loan_id, b.title, l.loan_date, l.return_date 
                FROM loans l 
                JOIN books b ON l.book_id = b.id 
                WHERE l.user_id = ?";
$stmt_loans = $conn->prepare($query_loans);
$stmt_loans->bind_param('i', $id);
$stmt_loans->execute();
$result_loans = $stmt_loans->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - Admin</title>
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

    <div class="w-full min-h-screen p-6 md:p-12">
        
        <div class="flex items-center justify-between mb-10">
            <a href="dashboard.php" class="text-sm font-semibold text-gray-500 hover:text-black transition">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
            <div class="flex gap-3">
                <a href="edit_user.php?id=<?= $id ?>" class="bg-blue-50 text-blue-600 px-6 py-2.5 rounded-full text-sm font-bold hover:bg-blue-100 transition shadow-sm">
                    Edit Profil
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <div class="bg-white p-10 border border-gray-100 text-center shadow-sm">
                    <div class="w-32 h-32 bg-gradient-to-tr from-[#A87676] to-[#E1ACAC] rounded-full mx-auto flex items-center justify-center text-white text-4xl font-bold mb-6 shadow-lg">
                        <?= strtoupper(substr($user['username'], 0, 1)) ?>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800"><?= htmlspecialchars($user['username']) ?></h2>
                    <p class="text-sm text-gray-400 font-medium uppercase tracking-widest mt-2"><?= $user['role'] ?></p>
                    
                    <div class="mt-10 pt-10 border-t border-gray-50 text-left space-y-5">
                        <div class="flex items-center text-base text-gray-500">
                            <i class="fas fa-id-badge w-8 text-gray-300"></i>
                            <span>User ID: <span class="font-mono">#<?= $user['id'] ?></span></span>
                        </div>
                        <div class="flex items-center text-base text-gray-500">
                            <i class="fas fa-lock w-8 text-gray-300"></i>
                            <span>Pass: <span class="blur-[4px] hover:blur-0 transition cursor-help"><?= $user['password'] ?></span></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white border border-gray-100 shadow-sm min-h-[500px]">
                    <div class="px-8 py-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                        <h3 class="text-xl font-bold text-gray-800">Buku yang Masih Dipinjam</h3>
                        <span class="bg-black text-white text-[11px] px-4 py-1.5 rounded-full uppercase font-black tracking-wider">
                            <?= $result_loans->num_rows ?> Aktif
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[11px] uppercase tracking-[0.2em] text-gray-400 border-b border-gray-50">
                                    <th class="px-8 py-5 font-black">Judul Buku</th>
                                    <th class="px-8 py-5 font-black text-center">Tgl Pinjam</th>
                                    <th class="px-8 py-5 font-black text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php if ($result_loans->num_rows > 0): ?>
                                    <?php while ($loan = $result_loans->fetch_assoc()): ?>
                                        <tr class="hover:bg-gray-50/80 transition">
                                            <td class="px-8 py-6 text-base font-bold text-gray-800"><?= htmlspecialchars($loan['title']) ?></td>
                                            <td class="px-8 py-6 text-sm text-gray-500 text-center font-medium">
                                                <?= $loan['loan_date'] ?>
                                            </td>
                                            <td class="px-8 py-6 text-center">
                                                <a href="return_loan.php?id=<?= $loan['loan_id'] ?>&user_id=<?= $id ?>" 
                                                   onclick="return confirm('Apakah buku ini sudah dikembalikan secara fisik?')"
                                                   class="bg-green-50 text-green-600 px-5 py-2.5 rounded-full text-xs font-black uppercase hover:bg-green-600 hover:text-white transition shadow-sm">
                                                    Selesai / Kembali
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="px-8 py-32 text-center text-gray-400 italic">
                                            <i class="fas fa-box-open mb-4 text-4xl block text-gray-100"></i>
                                            <span class="text-lg">Tidak ada peminjaman aktif untuk pengguna ini.</span>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>