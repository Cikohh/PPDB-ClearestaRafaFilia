<?php
// edit_profile_picture.php

// Sertakan file koneksi
require_once 'config.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    // Jika belum login, redirect ke halaman login
    header("Location: login.php");
    exit;
}

// Untuk sekarang, halaman ini hanya menampilkan placeholder
// Kita akan implementasikan fitur upload foto profil nanti
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Foto Profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Foto Profil</h1>
        
        <div class="message error">
            <p>Fitur upload foto profil belum diimplementasikan.</p>
            <p>Fitur ini akan tersedia di versi selanjutnya.</p>
        </div>
        
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="student_dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>