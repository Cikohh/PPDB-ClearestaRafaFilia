<?php
// debug_admin.php

// Sertakan file koneksi
require_once 'config.php';

try {
    // Cek koneksi
    echo "<h2>Koneksi Database:</h2>";
    echo "Status: Terhubung<br><br>";
    
    // Ambil data admin
    $stmt = $pdo->query("SELECT * FROM admins WHERE username = 'AdminSangar'");
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<h2>Data Admin:</h2>";
        echo "ID: " . $admin['id'] . "<br>";
        echo "Username: " . $admin['username'] . "<br>";
        echo "Password (hashed): " . $admin['password'] . "<br><br>";
        
        // Coba verifikasi password
        $password = '123koeanakmonyet456';
        if (password_verify($password, $admin['password'])) {
            echo "<h2>Verifikasi Password:</h2>";
            echo "Status: Password benar!<br>";
        } else {
            echo "<h2>Verifikasi Password:</h2>";
            echo "Status: Password salah!<br>";
        }
    } else {
        echo "<h2>Data Admin:</h2>";
        echo "Status: Admin tidak ditemukan!<br>";
    }
} catch (Exception $e) {
    // Tangani error
    echo "Terjadi kesalahan: " . $e->getMessage();
}
?>