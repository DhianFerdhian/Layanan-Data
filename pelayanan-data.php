<?php 
$page_title = "Pelayanan Data";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMKG Stasiun Klimatologi Jambi - <?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pelayanan-data.css">
</head>
<body>
    <header>
        <div class="container" style="display: flex; align-items: center; gap: 15px;">
            <a>
                <img src="assets/logo-bmkg.webp" alt="BMKG JAMBI" width="80" style="cursor: pointer;" />
            </a>
            <div>
                    <h1>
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
            <h2>Layanan Data BMKG Jambi</h2>
            <p>Kami menyediakan berbagai layanan data untuk memenuhi kebutuhan informasi klimatologi Anda.</p>
            
            <div class="services-container">
                <!-- Card 1: Permintaan Data Nol Rupiah (Gratis) -->
                <div class="service-card">
                    <div class="service-icon">
                        <i>🌤️</i>
                    </div>
                    <div class="service-content">
                        <h3>Permintaan Data Nol Rupiah</h3>
                        <p>Layanan permintaan data cuaca GRATIS untuk masyarakat umum, pelajar, mahasiswa, dan penelitian.</p>
                        <ul class="service-features">
                            <li>✅ Data suhu, curah hujan, angin</li>
                            <li>✅ Resolusi harian & bulanan</li>
                            <li>✅ Periode data fleksibel</li>
                            <li>💰 <strong>GRATIS (Nol Rupiah)</strong></li>
                        </ul>
                        <a href="permintaan-data-cuaca.php" class="btn-service" target="_blank">Ajukan Permintaan →</a>
                    </div>
                </div>
                
                <!-- Card 2: Pelayanan Data PNBP (Berbayar) -->
                <div class="service-card">
                    <div class="service-icon">
                        <i>📊</i>
                    </div>
                    <div class="service-content">
                        <h3>Pelayanan Data PNBP</h3>
                        <p>Layanan permintaan data berbayar untuk keperluan komersial, perusahaan, dan instansi.</p>
                        <ul class="service-features">
                            <li>📈 Data lengkap klimatologi</li>
                            <li>📋 Analisis dan rekomendasi</li>
                            <li>📄 Surat keterangan resmi</li>
                            <li>💰 <strong>Tarif sesuai PNBP</strong></li>
                        </ul>
                        <a href="pelayanan-pnbp.php" class="btn-service" target="_blank">Ajukan Permintaan →</a>
                    </div>
                </div>
                <div class="service-card">
    <div class="service-icon">
        <i>📋</i>
    </div>
    <div class="service-content">
        <h3>Survey Kepuasan Masyarakat</h3>
        <p>Berikan penilaian dan masukan Anda terhadap pelayanan BMKG Stasiun Klimatologi Jambi.</p>
        <ul class="service-features">
            <li>⭐ Penilaian kepuasan layanan</li>
            <li>💬 Saran dan masukan untuk perbaikan</li>
            <li>📊 Evaluasi mutu pelayanan BMKG</li>
            <li>🎁 <strong>Ikuti survey sekarang!</strong></li>
        </ul>
        <a href="https://eskm.bmkg.go.id/survey/663850/0/1/2026-03/2026/0" class="btn-service" target="_blank"> Survey Kepuasan →</a>
    </div>
</div>
            </div>
            
            <div class="info-box">
                <h4>📌 Informasi Penting</h4>
                <p>Untuk pengajuan permintaan data, harap melengkapi semua persyaratan yang diperlukan dan mengunggah surat permohonan resmi (untuk instansi/perusahaan). Proses permintaan data membutuhkan waktu 3-5 hari kerja.</p>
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