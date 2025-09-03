<?php
// admin_login.php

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
        // Cari admin berdasarkan username dan password (tanpa hash)
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);
        $admin = $stmt->fetch();

        if ($admin) {
            // Simpan data admin ke session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            
            // Redirect ke dashboard admin
            header("Location: admin_dashboard.php");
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
    <title>Login Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Login Admin</h1>
        
        <!-- Tampilkan pesan -->
        <?php if ($message): ?>
            <?php echo $message; ?>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-group">
                <label for="username">Username Admin:</label>
                <input type="text" id="username" name="username" placeholder="Username Admin" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password Admin:</label>
                <input type="password" id="password" name="password" placeholder="Password Admin" required>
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