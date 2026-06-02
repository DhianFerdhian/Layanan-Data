<?php
session_start();

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// ==============================================
// DATA CONTOH FILE YANG SUDAH DIUPLOAD
// Nanti diambil dari tabel data_files
// ==============================================

$data_files = [
    ['id' => 1, 'judul' => 'Data Curah Hujan Jambi 2023', 'jenis' => 'Curah Hujan', 'tahun' => '2023', 'kategori' => 'gratis', 'download' => 45, 'tanggal' => '2026-04-10'],
    ['id' => 2, 'judul' => 'Data Suhu Kota Jambi 2020-2024', 'jenis' => 'Suhu', 'tahun' => '2020-2024', 'kategori' => 'gratis', 'download' => 28, 'tanggal' => '2026-04-08'],
    ['id' => 3, 'judul' => 'Data Angin Stasiun Klimatologi', 'jenis' => 'Angin', 'tahun' => '2022', 'kategori' => 'premium', 'download' => 12, 'tanggal' => '2026-04-05'],
    ['id' => 4, 'judul' => 'Data Kelembaban Provinsi Jambi', 'jenis' => 'Kelembaban', 'tahun' => '2021-2023', 'kategori' => 'gratis', 'download' => 67, 'tanggal' => '2026-04-01'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola File Data - Admin BMKG Jambi</title>
    <link rel="stylesheet" href="../css/admin-style.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <img src="../assets/logo-bmkg.webp" alt="BMKG" width="50">
                <h3>Admin Panel</h3>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="requests.php?type=cuaca">📝 Permintaan Cuaca</a></li>
                <li><a href="requests.php?type=skripsi">📚 Permintaan Skripsi</a></li>
                <li><a href="requests.php?type=magang">🎓 Pendaftaran Magang</a></li>
                <li><a href="upload-data.php">📤 Upload Data</a></li>
                <li><a href="manage-files.php" class="active">📁 Kelola File Data</a></li>
                <li><a href="logout.php" class="logout">🚪 Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="top-bar">
                <h2>Kelola File Data</h2>
                <div class="user-info">
                    👤 <?php echo $_SESSION['admin_nama']; ?>
                </div>
            </div>
            
            <div style="background: white; border-radius: 10px; padding: 20px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul File</th>
                            <th>Jenis Data</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Download</th>
                            <th>Tanggal Upload</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data_files as $file): ?>
                        <tr>
                            <td><?php echo $file['id']; ?></td>
                            <td><strong><?php echo $file['judul']; ?></strong></td>
                            <td><?php echo $file['jenis']; ?></td>
                            <td><?php echo $file['tahun']; ?></td>
                            <td>
                                <?php if ($file['kategori'] == 'gratis'): ?>
                                    <span style="background:#4caf50; color:white; padding:2px 8px; border-radius:20px; font-size:11px;">🎓 GRATIS</span>
                                <?php else: ?>
                                    <span style="background:#ff9800; color:white; padding:2px 8px; border-radius:20px; font-size:11px;">💼 PREMIUM</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $file['download']; ?> kali</td>
                            <td><?php echo $file['tanggal']; ?></td>
                            <td>
                                <button class="btn-view" onclick="alert('Download file: <?php echo $file['judul']; ?>')">Download</button>
                                <button class="btn-edit" onclick="alert('Edit file: <?php echo $file['judul']; ?>')">Edit</button>
                                <button class="btn-delete" onclick="alert('Hapus file: <?php echo $file['judul']; ?>')">Hapus</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Informasi Database -->
            <div style="margin-top: 20px; background: #e8f4f8; border-radius: 10px; padding: 15px;">
                <p><strong>📌 Informasi Database (Nanti):</strong></p>
                <ul style="margin-left: 20px; margin-top: 5px;">
                    <li><small>Data diambil dari tabel: <strong>data_files</strong></small></li>
                    <li><small>File fisik disimpan di: <strong>uploads/data-files/</strong></small></li>
                    <li><small>GRATIS → Untuk mahasiswa/skripsi (bisa download langsung)</small></li>
                    <li><small>PREMIUM → Untuk perusahaan (perlu verifikasi admin)</small></li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>