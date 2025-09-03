<?php
// config.php

// Informasi koneksi database
$host = 'localhost';
$db   = 'ppdbadvanced';
$user = 'root'; // Default user XAMPP
$pass = '';     // Default password XAMPP kosong
$charset = 'utf8mb4';

// Data Source Name (DSN) untuk PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opsi PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Membuat koneksi PDO
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Tangani error koneksi
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

?>