<?php 
$page_title = "Permintaan Data Cuaca";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMKG Stasiun Klimatologi Jambi - <?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/permintaan-data-cuaca.css">
</head>
<body>
    <header>
        <div class="container" style="display: flex; align-items: center; gap: 15px;">
            <a href="admin/index.php">
                <img src="assets/logo-bmkg.webp" alt="BMKG JAMBI" width="80" style="cursor: pointer;" />
            </a>
            <div>
                <a href="admin/index.php" style="text-decoration: none; color: inherit;">
                    <h1 style="cursor: pointer; transition: opacity 0.3s;" 
                        onmouseover="this.style.opacity='0.7'" 
                        onmouseout="this.style.opacity='1'">
                        Stasiun Klimatologi Jambi
                    </h1>
                </a>
                <p>Badan Meteorologi, Klimatologi, dan Geofisika</p>
            </div>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="dashboard-user.php">Dashboard</a></li>
            <li><a href="pelayanan-data.php">Pelayanan Data</a></li>
            <li><a href="informasi-magang.php">Informasi Magang</a></li>
        </ul>
    </nav>

    <main>
        <div class="container">
            <div class="request-form-container">
                <h2>Formulir Permintaan Data Cuaca</h2>
                <p>Silakan lengkapi formulir di bawah ini untuk mengajukan permintaan data cuaca.</p>
                
                <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div style="background:#d4edda; color:#155724; padding:15px; border-radius:5px; margin-bottom:20px; border-left:4px solid #28a745;">
                        ✅ Permintaan berhasil dikirim! Admin akan segera memproses.
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['error'])): ?>
                    <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:5px; margin-bottom:20px; border-left:4px solid #dc3545;">
                        ❌ <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php endif; ?>
                
                <form action="submit-request-cuaca.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama Pemohon / Instansi *</label>
                        <input type="text" name="nama_pemohon" required>
                    </div>
                    
                    <div class="form-group">
                        <label>No. WhatsApp *</label>
                        <input type="tel" name="no_wa" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload Foto KTP *</label>
                        <input type="file" name="file_ktp" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small>Format PDF/JPG/PNG, maksimal 2MB</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Jenis Data *</label>
                        <select name="jenis_data" required>
                            <option value="">Pilih Jenis Data</option>
                            <option value="Suhu">Data Suhu</option>
                            <option value="Curah Hujan">Data Curah Hujan</option>
                            <option value="Kelembaban">Data Kelembaban</option>
                            <option value="Kecepatan Angin">Data Kecepatan Angin</option>
                            <option value="Penyinaran Matahari">Data Penyinaran Matahari</option>
                            <option value="Kombinasi">Data Kombinasi</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Periode Data *</label>
                        <input type="text" name="periode" placeholder="Contoh: Januari 2020 - Desember 2023" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Tipe Data *</label>
                        <select name="tipe_data" required>
                            <option value="Harian">Harian</option>
                            <option value="Bulanan">Bulanan</option>
                            <option value="Tahunan">Tahunan</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload Surat Permohonan (opsional)</label>
                        <input type="file" name="file_surat" accept=".pdf,.jpg,.jpeg,.png">
                        <small>Format PDF/JPG/PNG, maksimal 2MB</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Keperluan / Catatan</label>
                        <textarea name="catatan" rows="4" placeholder="Jelaskan keperluan data..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">Kirim Permintaan</button>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> BMKG Stasiun Klimatologi Jambi. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>