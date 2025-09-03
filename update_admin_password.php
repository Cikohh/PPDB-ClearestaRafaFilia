<?php
// update_admin_password.php

// Sertakan file koneksi
require_once 'config.php';

// Username dan password admin
$username = 'AdminSangar';
$password = '123koeanakmonyet456';

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // Update password admin
    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
    $stmt->execute([$hashed_password, $username]);
    
    echo "Password admin berhasil diperbarui!";
} catch (Exception $e) {
    // Tangani error
    die("Terjadi kesalahan: " . $e->getMessage());
}
?>