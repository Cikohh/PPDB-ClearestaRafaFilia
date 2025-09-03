-- Buat database
CREATE DATABASE IF NOT EXISTS ppdbadvanced;
USE ppdbadvanced;

-- Buat tabel students
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Buat tabel users (untuk login siswa)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Akan disimpan dalam bentuk hash
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Buat tabel admins
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL -- Akan disimpan dalam bentuk hash
);

-- Insert admin default
INSERT INTO admins (username, password) VALUES ('AdminSangar', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- Password: 123koeanakmonyet456 (sudah di-hash)