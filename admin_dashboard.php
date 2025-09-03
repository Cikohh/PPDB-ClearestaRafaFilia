<?php
// admin_dashboard.php

// Sertakan file koneksi
require_once 'config.php';
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    // Jika belum login, redirect ke halaman login admin
    header("Location: admin_login.php");
    exit;
}

// Handle terima/tolak siswa
if (isset($_POST['action']) && isset($_POST['student_id'])) {
    $student_id = $_POST['student_id'];
    $action = $_POST['action'];
    
    try {
        if ($action == 'accept') {
            // Update status siswa menjadi diterima
            $stmt = $pdo->prepare("UPDATE students SET status = 'diterima' WHERE id = ?");
            $stmt->execute([$student_id]);
        } elseif ($action == 'reject') {
            // Update status siswa menjadi ditolak
            $stmt = $pdo->prepare("UPDATE students SET status = 'ditolak' WHERE id = ?");
            $stmt->execute([$student_id]);
        }
    } catch (Exception $e) {
        // Tangani error
        die("Terjadi kesalahan: " . $e->getMessage());
    }
}

// Tambahkan kolom status ke tabel students jika belum ada
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM students LIKE 'status'");
    $column_exists = $stmt->fetch();
    
    if (!$column_exists) {
        $pdo->exec("ALTER TABLE students ADD COLUMN status VARCHAR(20) DEFAULT 'pending'");
    }
} catch (Exception $e) {
    // Abaikan error jika kolom sudah ada
}

// Ambil daftar semua siswa dari database
try {
    $stmt = $pdo->query("SELECT s.id, s.name, s.email, s.phone, s.major, s.major_backup, s.status, s.created_at FROM students s ORDER BY s.created_at DESC");
    $students = $stmt->fetchAll();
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
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Style khusus untuk halaman admin */
        .admin-container {
            max-width: 1400px; /* Lebih lebar */
            margin: 2rem auto;
            background-color: rgba(255, 255, 255, 0.7);
            padding: 1.5rem; /* Lebih kecil */
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--primary-color);
        }
        
        .admin-header h1 {
            margin: 0;
            font-size: 2rem;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-diterima {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-ditolak {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .action-buttons form {
            margin: 0;
        }
        
        .btn-small {
            padding: 5px 10px;
            font-size: 0.8rem;
        }
        
        .btn-accept {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }
        
        .btn-reject {
            background-color: var(--error-color);
            border-color: var(--error-color);
        }
        
        .btn-accept:hover, .btn-reject:hover {
            background-color: white;
        }
        
        @media (max-width: 768px) {
            .admin-container {
                margin: 1rem;
                padding: 1rem;
            }
            
            .admin-header {
                flex-direction: column;
                text-align: center;
            }
            
            .admin-header h1 {
                font-size: 1.5rem;
                margin-bottom: 1rem;
            }
            
            table {
                font-size: 0.8rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Dashboard Admin <span><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span></h1>
            <a href="admin_logout.php" class="btn">Logout</a>
        </div>
        
        <h2>Daftar Siswa Terdaftar</h2>
        
        <?php if (count($students) > 0): ?>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Pilihan Jurusan</th>
                            <th>Jurusan Cadangan</th>
                            <th>Status</th>
                            <th>Tanggal Pendaftaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['id']); ?></td>
                                <td><?php echo htmlspecialchars($student['name']); ?></td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                <td><?php echo htmlspecialchars($student['major']); ?></td>
                                <td><?php echo htmlspecialchars($student['major_backup']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo htmlspecialchars($student['status']); ?>">
                                        <?php echo ucfirst(htmlspecialchars($student['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($student['created_at']); ?></td>
                                <td>
                                    <?php if ($student['status'] == 'pending'): ?>
                                        <div class="action-buttons">
                                            <form method="post" style="display: inline;">
                                                <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                                <input type="hidden" name="action" value="accept">
                                                <input type="submit" value="Terima" class="btn btn-small btn-accept">
                                            </form>
                                            <form method="post" style="display: inline;">
                                                <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <input type="submit" value="Tolak" class="btn btn-small btn-reject">
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>Tidak ada siswa yang terdaftar.</p>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="index.php" class="btn btn-secondary">Kembali ke Halaman Utama</a>
        </div>
    </div>
</body>
</html>