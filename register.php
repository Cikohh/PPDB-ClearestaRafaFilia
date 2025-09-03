<?php
// register.php

// Sertakan file koneksi
require_once 'config.php';

// Inisialisasi variabel pesan
$message = '';

// Daftar jurusan
$majors = [
    'Akuntansi',
    'Teknik Komputer dan Jaringan (TKJ)',
    'Teknik Elektronika (TE)',
    'Rekayasa Perangkat Lunak (RPL)',
    'Teknik Pemasaran',
    'Tata Busana',
    'Teknik Otomotif',
    'Tata Boga',
    'Desain Komunikasi dan Visual (DKV)',
    'Teknik Perkantoran',
    'Teknik Perikanan'
];

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $major = $_POST['major'];
    $major_backup = $_POST['major_backup'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validasi jurusan
    if (!in_array($major, $majors) || !in_array($major_backup, $majors)) {
        $message = "<div class='message error'>Jurusan yang dipilih tidak valid!</div>";
    } else {
        try {
            // Mulai transaksi
            $pdo->beginTransaction();

            // Masukkan data ke tabel students (dengan profile_picture null sebagai placeholder)
            $stmt = $pdo->prepare("INSERT INTO students (name, email, phone, address, major, major_backup, profile_picture) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $address, $major, $major_backup, null]);
            $student_id = $pdo->lastInsertId(); // Dapatkan ID siswa yang baru saja dimasukkan

            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Masukkan data ke tabel users
            $stmt = $pdo->prepare("INSERT INTO users (student_id, username, password) VALUES (?, ?, ?)");
            $stmt->execute([$student_id, $username, $hashed_password]);

            // Commit transaksi
            $pdo->commit();

            // Set pesan sukses
            $message = "<div class='message success'>Pendaftaran berhasil! Silakan <a href='login.php'>login</a>.</div>";
        } catch (Exception $e) {
            // Rollback transaksi jika terjadi error
            $pdo->rollback();
            // Set pesan error
            $message = "<div class='message error'>Terjadi kesalahan: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Daftar Siswa Baru</h1>
        
        <!-- Tampilkan pesan -->
        <?php if ($message): ?>
            <?php echo $message; ?>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-group">
                <label for="name">Nama Lengkap:</label>
                <input type="text" id="name" name="name" placeholder="Nama Lengkap" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Email" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Nomor Telepon:</label>
                <input type="text" id="phone" name="phone" placeholder="Nomor Telepon">
            </div>
            
            <div class="form-group">
                <label for="address">Alamat:</label>
                <textarea id="address" name="address" placeholder="Alamat"></textarea>
            </div>
            
            <div class="form-group">
                <label for="major">Pilihan Jurusan:</label>
                <div class="custom-select">
                    <select id="major" name="major" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?php echo htmlspecialchars($m); ?>"><?php echo htmlspecialchars($m); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="major_backup">Jurusan Cadangan:</label>
                <div class="custom-select">
                    <select id="major_backup" name="major_backup" required>
                        <option value="">-- Pilih Jurusan Cadangan --</option>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?php echo htmlspecialchars($m); ?>"><?php echo htmlspecialchars($m); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" placeholder="Username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            
            <div style="text-align: center; margin-top: 2rem;">
                <input type="submit" value="Daftar" class="btn">
            </div>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="index.php" class="btn btn-secondary">Kembali ke Halaman Utama</a>
        </div>
    </div>
</body>
</html>
    </div>
</body>
</html>