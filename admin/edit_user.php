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

// Ambil data pengguna lama
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $query = "UPDATE users SET username = ?, password = ?, role = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sssi', $username, $password, $role, $id);
    
    if ($stmt->execute()) {
        $successMessage = "Data pengguna berhasil diperbarui!";
        // Refresh data terbaru di form
        $user['username'] = $username;
        $user['password'] = $password;
        $user['role'] = $role;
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
    <title>Edit Pengguna - Admin</title>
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

    <div class="flex flex-col md:flex-row w-full min-h-screen overflow-hidden bg-white">
        
        <div class="w-full md:w-2/5 bg-[#F2F9F2] p-8 md:p-16 flex flex-col items-center justify-center text-center border-r border-gray-100">
            <div class="bg-white p-8 rounded-full shadow-lg mb-8">
                <i class="fas fa-user-edit text-6xl text-green-600"></i>
            </div>
            <div class="max-w-xs">
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight uppercase">Manajemen Akun</h2>
                <p class="text-gray-500 text-sm mt-4 leading-relaxed">Pastikan hak akses (role) diberikan secara tepat untuk menjaga keamanan sistem perpustakaan.</p>
            </div>
        </div>

        <div class="w-full md:w-3/5 p-8 md:p-24 flex flex-col justify-center">
            <div class="max-w-xl mx-auto w-full"> <h1 class="text-4xl font-extrabold text-gray-800 mb-2 text-left">Edit Pengguna</h1>
                <p class="text-gray-500 text-base mb-10 text-left tracking-tight">ID Pengguna: #<?php echo $id; ?></p>

                <?php if ($successMessage): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6 text-sm">
                        <i class="fas fa-check-circle mr-2"></i> <?php echo $successMessage; ?>
                    </div>
                <?php endif; ?>

                <?php if ($errorMessage): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6 text-sm">
                        <i class="fas fa-exclamation-triangle mr-2"></i> <?php echo $errorMessage; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6 text-left">
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase mb-2 ml-4 tracking-widest">Username</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required 
                            class="w-full px-6 py-4 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-400 transition bg-gray-50 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase mb-2 ml-4 tracking-widest">Password</label>
                        <input type="password" name="password" value="<?php echo htmlspecialchars($user['password']); ?>" required 
                            class="w-full px-6 py-4 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-400 transition bg-gray-50 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase mb-2 ml-4 tracking-widest">Hak Akses (Role)</label>
                        <div class="relative">
                            <select name="role" required
                                class="w-full px-6 py-4 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-400 appearance-none bg-gray-50 transition cursor-pointer text-gray-700 shadow-sm">
                                <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin (Akses Penuh)</option>
                                <option value="member" <?php echo $user['role'] == 'member' ? 'selected' : ''; ?>>Member (Peminjam)</option>
                            </select>
                            <div class="absolute inset-y-0 right-6 flex items-center pointer-events-none text-gray-400">
                                <i class="fas fa-chevron-down text-sm"></i>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-8">
                        <button type="submit" class="flex-[2] bg-black text-white py-4 rounded-full font-bold text-lg hover:bg-gray-800 transition shadow-xl transform active:scale-95">
                            Update Pengguna
                        </button>
                        <a href="dashboard.php" class="flex-1 bg-gray-200 text-gray-800 py-4 rounded-full font-bold text-lg hover:bg-gray-300 transition text-center shadow-md">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>