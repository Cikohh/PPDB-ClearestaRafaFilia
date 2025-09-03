<?php
// student_dashboard.php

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
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container {
            display: flex;
            min-height: calc(100vh - 100px);
            margin: 20px auto;
            max-width: 1200px;
            background-color: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            overflow: hidden;
        }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        
        .sidebar h2 {
            color: var(--text-color);
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }
        
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        
        .sidebar li {
            margin-bottom: 15px;
        }
        
        .sidebar a {
            display: block;
            padding: 12px 15px;
            color: var(--text-color);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.3);
            transform: translateX(5px);
        }
        
        .main-content {
            flex: 1;
            padding: 30px;
        }
        
        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--primary-color);
        }
        
        .profile-picture {
            width: 100px;
            height: 100px;
            border-radius: 50%; /* Bulet simetris */
            object-fit: cover;
            margin-right: 20px;
            /* Bayangan item untuk efek 3D */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3), 0 6px 20px rgba(0, 0, 0, 0.2);
            /* Border ijo dihapus */
            background-color: var(--secondary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-color);
            font-weight: bold;
            font-size: 2rem;
        }
        
        .profile-info h1 {
            color: var(--text-color);
            margin-bottom: 10px;
            font-size: 1.5rem; /* Ukuran lebih kecil */
        }
        
        .profile-info p {
            margin: 5px 0;
            color: var(--text-color);
        }
        
        .edit-profile-btn {
            margin-top: 15px;
        }
        
        .content-section {
            background-color: rgba(255, 255, 255, 0.5);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .content-section h2 {
            color: var(--secondary-color);
            margin-top: 0;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Menu Siswa</h2>
            <ul>
                <li><a href="student_dashboard.php" class="active">Dashboard</a></li>
                <li><a href="book_loans.php">Buku Pinjaman</a></li>
                <li><a href="assignments.php">Tugas</a></li>
                <li><a href="profile.php">Profil</a></li>
                <li><a href="edit_profile_picture.php">Edit Foto Profil</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="profile-header">
                <!-- Placeholder untuk foto profil -->
                <div class="profile-picture">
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
                <div class="profile-info">
                    <h1>Selamat Datang, <?php echo htmlspecialchars($student['name']); ?>!</h1>
                    <p>Email: <?php echo htmlspecialchars($student['email']); ?></p>
                    <p>Jurusan: <?php echo htmlspecialchars($student['major']); ?></p>
                    <div class="edit-profile-btn">
                        <a href="edit_profile_picture.php" class="btn">Edit Foto Profil</a>
                    </div>
                </div>
            </div>
            
            <div class="content-section">
                <h2>Informasi Akun</h2>
                <p>Ini adalah halaman dashboard siswa. Di sini kamu bisa mengakses berbagai fitur seperti melihat buku pinjaman, tugas yang diberikan, dan mengelola profil kamu.</p>
            </div>
            
            <div class="content-section">
                <h2>Pengumuman</h2>
                <p>Belum ada pengumuman terbaru.</p>
            </div>
        </div>
    </div>
</body>
</html>