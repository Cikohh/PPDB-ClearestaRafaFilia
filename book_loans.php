<?php
// book_loans.php

session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    // Jika belum login, redirect ke halaman login
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Pinjaman</title>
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
                <li><a href="student_dashboard.php">Dashboard</a></li>
                <li><a href="book_loans.php" class="active">Buku Pinjaman</a></li>
                <li><a href="assignments.php">Tugas</a></li>
                <li><a href="profile.php">Profil</a></li>
                <li><a href="edit_profile_picture.php">Edit Foto Profil</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="content-section">
                <h2>Daftar Buku Pinjaman</h2>
                <p>Fitur ini akan menampilkan daftar buku yang sedang kamu pinjam dari perpustakaan sekolah.</p>
                <p>Untuk saat ini, fitur ini masih dalam pengembangan.</p>
            </div>
            
            <div class="content-section">
                <h2>Riwayat Peminjaman</h2>
                <p>Fitur ini akan menampilkan riwayat peminjaman buku kamu.</p>
                <p>Untuk saat ini, fitur ini masih dalam pengembangan.</p>
            </div>
        </div>
    </div>
</body>
</html>