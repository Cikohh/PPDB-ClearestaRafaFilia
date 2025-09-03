<?php
// login.php

// Sertakan file koneksi
require_once 'config.php';
session_start();

// Inisialisasi variabel pesan
$message = '';

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        // Cari user berdasarkan username
        $stmt = $pdo->prepare("SELECT u.id, u.student_id, u.password, s.name FROM users u JOIN students s ON u.student_id = s.id WHERE u.username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Verifikasi password
        if ($user && password_verify($password, $user['password'])) {
            // Simpan data user ke session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['username'] = $user['name']; // Simpan nama siswa
            
            // Redirect ke halaman dashboard siswa
            header("Location: student_dashboard.php");
            exit;
        } else {
            // Set pesan error
            $message = "<div class='message error'>Username atau password salah!</div>";
        }
    } catch (Exception $e) {
        // Set pesan error
        $message = "<div class='message error'>Terjadi kesalahan: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Login Siswa</h1>
        
        <!-- Tampilkan pesan -->
        <?php if ($message): ?>
            <?php echo $message; ?>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" placeholder="Username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            
            <div style="text-align: center; margin-top: 2rem;">
                <input type="submit" value="Login" class="btn">
            </div>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="index.php" class="btn btn-secondary">Kembali ke Halaman Utama</a>
        </div>
    </div>
</body>
</html>