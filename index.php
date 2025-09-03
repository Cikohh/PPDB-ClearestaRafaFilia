<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Advanced</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Selamat Datang di <span>PPDB</span> SMK Negeri 1 Pusat</h1>
        <p>Sistem Penerimaan Peserta Didik Baru yang Modern dan Efisien</p>
        
        <nav>
            <ul>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="student_dashboard.php">Dashboard Siswa</a></li>
                    <li><a href="logout.php" class="secondary">Logout</a></li>
                <?php elseif (isset($_SESSION['admin_id'])): ?>
                    <li><a href="admin_dashboard.php">Dashboard Admin</a></li>
                    <li><a href="admin_logout.php" class="secondary">Logout</a></li>
                <?php else: ?>
                    <li><a href="register.php">Daftar Siswa Baru</a></li>
                    <li><a href="login.php" class="secondary">Login Siswa</a></li>
                    <li><a href="admin_login.php" class="secondary">Login Admin</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        
        <footer>
            <p>&copy; 2025 PPDB Advanced. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>