<?php
// profile.php

// Sertakan file koneksi
require_once 'config.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    // Jika belum login, redirect ke halaman login
    header("Location: login.php");
    exit;
}

// Ambil data siswa dari database
try {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_SESSION['student_id']]);
    $student = $stmt->fetch();

    if (!$student) {
        // Jika data siswa tidak ditemukan, redirect ke halaman login
        header("Location: login.php");
        exit;
    }
} catch (Exception $e) {
    // Tangani error
    die("Terjadi kesalahan: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Profil Siswa</h1>
        
        <div style="text-align: center; margin-bottom: 2rem;">
            <!-- Placeholder untuk foto profil -->
            <div style="width: 200px; height: 200px; border-radius: 50%; /* Bulet simetris */ margin: 0 auto; 
                        /* Bayangan item untuk efek 3D */
                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3), 0 6px 20px rgba(0, 0, 0, 0.2);
                        /* Border ijo dihapus */
                        background-color: var(--secondary-color); display: flex; align-items: center; justify-content: center; color: var(--text-color); font-weight: bold; font-size: 4rem;">
                <?php 
                // Tampilkan inisial nama
                $initials = '';
                $names = explode(' ', $student['name']);
                foreach ($names as $name) {
                    $initials .= strtoupper($name[0]);
                }
                echo htmlspecialchars($initials);
                ?>
            </div>
            <div style="margin-top: 1rem;">
                <a href="edit_profile_picture.php" class="btn">Edit Foto Profil</a>
            </div>
        </div>
        
        <div class="profile-info">
            <h2>Data Pribadi</h2>
            <p><strong>Nama:</strong> <?php echo htmlspecialchars($student['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
            <p><strong>Telepon:</strong> <?php echo htmlspecialchars($student['phone']); ?></p>
            <p><strong>Alamat:</strong> <?php echo htmlspecialchars($student['address']); ?></p>
            <p><strong>Pilihan Jurusan:</strong> <?php echo htmlspecialchars($student['major']); ?></p>
            <p><strong>Jurusan Cadangan:</strong> <?php echo htmlspecialchars($student['major_backup']); ?></p>
            <p><strong>Tanggal Pendaftaran:</strong> <?php echo htmlspecialchars($student['created_at']); ?></p>
        </div>
        
        <div style="margin-top: 2rem;">
            <p><a href="student_dashboard.php" class="btn">Kembali ke Dashboard</a></p>
            <p><a href="logout.php" class="btn btn-secondary">Logout</a></p>
        </div>
    </div>
</body>
</html>