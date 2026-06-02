<?php 
$page_title = "Pelayanan Data PNBP";
include 'config.php';

// Ambil data tarif dari database
$tarif_data = $conn->query("SELECT * FROM master_tarif_pnbp WHERE status = 1 ORDER BY urutan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMKG Stasiun Klimatologi Jambi - <?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pelayanan-pnbp.css">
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
            <li><a href="profil.php">Profil</a></li>
            <li><a href="pelayanan-data.php" class="active">Pelayanan Data</a></li>
            <li><a href="informasi-magang.php">Informasi Magang</a></li>
        </ul>
    </nav>

    <main>
        <div class="container">
            <div class="pnbp-container">
                <h2>Pelayanan Data PNBP</h2>
                <p>Layanan permintaan data berbayar untuk keperluan komersial, perusahaan, dan instansi.</p>
                
                <div class="info-pnbp">
                    <div class="tarif-card">
                        <h3>💰 Tarif Layanan Data</h3>
                        <table class="tarif-table">
                            <thead>
                                <tr><th>Jenis Data</th><th>Tarif</th><th>Keterangan</th>
                            </thead>
                            <tbody>
                                <?php if ($tarif_data && $tarif_data->num_rows > 0): ?>
                                    <?php while ($row = $tarif_data->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['jenis_data']); ?></td>
                                        <td>Rp <?php echo number_format($row['tarif'], 0, ',', '.'); ?></td>
                                        <td><?php echo htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" style="text-align: center;">Belum ada data tarif</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <p class="catatan">*Tarif sesuai Peraturan Pemerintah tentang PNBP BMKG</p>
                    </div>
                    
                    <div class="prosedur-card">
                        <h3>📋 Prosedur Pengajuan</h3>
                        <ol>
                            <li>Isi formulir permintaan data di bawah</li>
                            <li>Unggah surat permohonan resmi dari instansi/perusahaan</li>
                            <li>Unggah foto KTP</li>
                            <li>Admin akan menghubungi untuk konfirmasi biaya</li>
                            <li>Lakukan pembayaran sesuai tarif yang ditentukan</li>
                            <li>Data akan dikirim setelah pembayaran terverifikasi</li>
                        </ol>
                    </div>
                </div>
                
                <div class="form-container">
                    <h3>Formulir Permintaan Data PNBP</h3>
                    
                    <form action="submit-pnbp.php" method="POST" enctype="multipart/form-data" id="pnbpForm">
                        <div class="form-group">
                            <label>Nama Instansi/Perusahaan *</label>
                            <input type="text" name="nama_instansi" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Nama Penanggung Jawab *</label>
                            <input type="text" name="nama_pj" required>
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
                            <label>Jenis Data yang Diminta *</label>
                            <select name="jenis_data" required>
                                <option value="">Pilih Jenis Data</option>
                                <?php 
                                $tarif_select = $conn->query("SELECT * FROM master_tarif_pnbp WHERE status = 1 ORDER BY urutan ASC");
                                while ($row = $tarif_select->fetch_assoc()): 
                                ?>
                                <option value="<?php echo htmlspecialchars($row['jenis_data']); ?>">
                                    <?php echo htmlspecialchars($row['jenis_data']); ?> (Rp <?php echo number_format($row['tarif'], 0, ',', '.'); ?>)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Periode Data yang Dibutuhkan *</label>
                            <input type="text" name="periode" placeholder="Contoh: Januari 2020 - Desember 2024" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Tujuan Penggunaan Data *</label>
                            <textarea name="tujuan" rows="3" placeholder="Jelaskan tujuan penggunaan data..." required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Upload Surat Permohonan dari Instansi *</label>
                            <input type="file" name="file_surat" accept=".pdf,.jpg,.jpeg,.png" required>
                            <small>Format PDF/JPG/PNG, maksimal 2MB</small>
                        </div>
                        
                        <div id="messageArea"></div>
                        <button type="submit" class="btn-submit">Kirim Permintaan PNBP</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> BMKG Stasiun Klimatologi Jambi. All rights reserved.</p>
        </div>
    </footer>

    <style>
        .pnbp-container { max-width: 900px; margin: 0 auto; }
        .info-pnbp { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin: 30px 0; }
        .tarif-card, .prosedur-card { background: #f9f9f9; padding: 20px; border-radius: 10px; }
        .tarif-card h3, .prosedur-card h3 { margin-top: 0; color: #1a5276; }
        .tarif-table { width: 100%; border-collapse: collapse; }
        .tarif-table th, .tarif-table td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        .tarif-table th { background: #1a5276; color: white; }
        .catatan { font-size: 11px; color: #666; margin-top: 10px; font-style: italic; }
        .prosedur-card ol { padding-left: 20px; }
        .prosedur-card li { margin: 10px 0; }
        .form-container { background: #f9f9f9; padding: 25px; border-radius: 10px; margin-top: 30px; }
        .form-container h3 { margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-submit { background: #00337c; color: white; padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-submit:hover { background: #ffcc00; color: #00337c; }
        .info { background: #cfe2ff; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .success { background: #d1e7dd; color: #0f5132; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .error { background: #f8d7da; color: #842029; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        @media (max-width: 768px) { .info-pnbp { grid-template-columns: 1fr; } }
    </style>

    <script>
    document.getElementById('pnbpForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const messageDiv = document.getElementById('messageArea');
        messageDiv.innerHTML = '<div class="info">⏳ Mengirim permintaan...</div>';
        
        try {
            const response = await fetch('submit-pnbp.php', { method: 'POST', body: formData });
            const result = await response.json();
            if (result.success) {
                messageDiv.innerHTML = `<div class="success">✅ ${result.message}<br>Admin akan segera menghubungi Anda untuk konfirmasi biaya.</div>`;
                document.getElementById('pnbpForm').reset();
                setTimeout(() => { window.location.href = 'pelayanan-data.php'; }, 4000);
            } else {
                messageDiv.innerHTML = `<div class="error">❌ ${result.message}</div>`;
            }
        } catch (error) {
            messageDiv.innerHTML = '<div class="error">❌ Terjadi kesalahan. Silakan coba lagi.</div>';
        }
    });
    </script>
</body>
</html>