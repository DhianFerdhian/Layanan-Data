<?php 
$page_title = "Profil";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMKG Stasiun Klimatologi Jambi - <?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/profil.css">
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
            <li><a href="profil.php" class="active">Profil</a></li>
            <li><a href="pelayanan-data.php">Pelayanan Data</a></li>
            <li><a href="informasi-magang.php">Informasi Magang</a></li>
        </ul>
    </nav>

    <main>
        <div class="container">
            <div class="profile-section">
                <div class="profile-header">
                    <h2>BADAN METEOROLOGI KLIMATOLOGI DAN GEOFISIKA</h2>
                    <h3>STASIUN KLIMATOLOGI JAMBI</h3>
                    <img src="assets/logo-bmkg.webp" alt="BMKG Jambi" width="120">
                </div>
                
                <div class="tugas-deskripsi">
                    <p>Dalam rangka mendukung dan mengemban tugas pokok dan fungsi serta memperhatikan kewenangan BMKG agar lebih efektif dan efisien, maka diperlukan aparatur yang profesional, bertanggung jawab dan berwibawa serta bebas dari Korupsi, Kolusi, dan Nepotisme (KKN), disamping itu harus dapat menjunjung tinggi kedisiplinan, kejujuran dan kebenaran guna ikut serta memberikan pelayanan informasi yang cepat, tepat dan akurat. Oleh karena itu kebijakan yang akan dilakukan BMKG Tahun 2010-2014 adalah mengacu pada Visi, Misi, dan Tujuan BMKG yang telah ditetapkan.</p>
                </div>
                
                <div class="vision-mission">
                    <div class="vision-box">
                        <h3>VISI</h3>
                        <p>Mewujudkan BMKG yang handal, tanggap dan mampu dalam rangka mendukung keselamatan masyarakat serta keberhasilan pembangunan nasional, dan berperan aktif di tingkat Internasional.</p>
                        <ul class="visi-list">
                            <li>Penyajian data, informasi pelayanan jasa meteorologi, klimatologi, kualitas udara, dan geofisika yang akurat, tepat sasaran, tepat guna, cepat, lengkap, dan dapat dipertanggungjawabkan.</li>
                            <li>Dapat menangkap dan merumuskan kebutuhan stakeholder akan data, informasi, dan jasa meteorologi, klimatologi, kualitas udara, dan geofisika serta mampu memberikan pelayanan sesuai dengan kebutuhan pengguna jasa.</li>
                        </ul>
                    </div>
                    <div class="mission-box">
                        <h3>MISI</h3>
                        <p>Dalam rangka mewujudkan Visi BMKG, maka diperlukan misi yang jelas yaitu berupa langkah-langkah BMKG untuk mewujudkan visi yang telah ditetapkan yaitu:</p>
                        <ul>
                            <li>Mengamati dan memahami fenomena meteorologi, klimatologi, kualitas udara dan geofisika.</li>
                            <li>Menyediakan data, informasi dan jasa meteorologi, klimatologi, kualitas udara dan geofisika yang handal dan terpercaya.</li>
                            <li>Mengkoordinasikan dan memfasilitasi kegiatan di bidang meteorologi, klimatologi, kualitas udara dan geofisika.</li>
                            <li>Berpartisipasi aktif dalam kegiatan internasional di Bidang meteorologi, klimatologi, kualitas udara dan geofisika.</li>
                        </ul>
                    </div>
                </div>
                
                <!-- STRUKTUR ORGANISASI (DATA DARI DATABASE) -->
                <div class="struktur-organisasi">
                    <h3>STRUKTUR ORGANISASI</h3>
                    <h4>KELOMPOK KERJA STASIUN KLIMATOLOGI JAMBI</h4>
                    
                    <?php
                    // Ambil data dari database
                    include 'config.php';
                    
                    $kepala = $conn->query("SELECT * FROM struktur_organisasi WHERE jenis = 'kepala' ORDER BY urutan LIMIT 1")->fetch_assoc();
                    $koordinator = $conn->query("SELECT * FROM struktur_organisasi WHERE jenis = 'koordinator' ORDER BY urutan");
                    $staff = $conn->query("SELECT * FROM struktur_organisasi WHERE jenis = 'staff' ORDER BY bidang, urutan");
                    
                    $staff_by_bidang = [];
                    while ($row = $staff->fetch_assoc()) {
                        $staff_by_bidang[$row['bidang']][] = $row;
                    }
                    ?>
                    
                    <div class="org-tree-simple">
                        <!-- KEPALA STASIUN -->
                        <div class="tree-root">
                            <div class="org-card-kepala">
                                <strong><?php echo htmlspecialchars($kepala['nama'] ?? 'Belum diisi'); ?></strong>
                                <?php if (!empty($kepala['nip'])): ?>
                                    <small><?php echo htmlspecialchars($kepala['nip']); ?></small>
                                <?php endif; ?>
                                <div class="jabatan-kepala"><?php echo htmlspecialchars($kepala['jabatan'] ?? 'KEPALA STASIUN'); ?></div>
                            </div>
                        </div>
                        
                        <!-- GARIS -->
                        <div class="tree-line-vertical"></div>
                        <div class="tree-line-horizontal"></div>
                        <div class="tree-branches">
                            <div class="tree-branch-vertical"></div>
                            <div class="tree-branch-vertical"></div>
                            <div class="tree-branch-vertical"></div>
                        </div>
                        
                        <!-- 3 KOORDINATOR -->
                        <div class="tree-children">
                            <?php 
                            $koord_index = 0;
                            while ($row = $koordinator->fetch_assoc()): 
                            ?>
                            <div class="tree-child">
                                <div class="org-card-koordinator">
                                    <strong><?php echo htmlspecialchars($row['nama']); ?></strong>
                                    <?php if (!empty($row['nip'])): ?>
                                        <small><?php echo htmlspecialchars($row['nip']); ?></small>
                                    <?php endif; ?>
                                    <div class="jabatan-koordinator"><?php echo htmlspecialchars($row['jabatan']); ?> <?php echo htmlspecialchars($row['bidang']); ?></div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                        
                        <!-- GARIS TURUN -->
                        <div class="tree-children">
                            <div class="tree-child"><div class="child-line"></div></div>
                            <div class="tree-child"><div class="child-line"></div></div>
                            <div class="tree-child"><div class="child-line"></div></div>
                        </div>
                        
                        <!-- STAFF BERDASARKAN BIDANG -->
                        <div class="staff-container">
                            <?php foreach ($staff_by_bidang as $bidang => $staff_list): ?>
                            <div class="staff-card">
                                <h5>▸ STAFF <?php echo htmlspecialchars($bidang); ?></h5>
                                <div class="staff-list">
                                    <?php foreach ($staff_list as $staff_item): ?>
                                    <div class="staff-list-item">
                                        <strong><?php echo htmlspecialchars($staff_item['nama']); ?></strong>
                                        <?php if (!empty($staff_item['nip'])): ?>
                                            <small><?php echo htmlspecialchars($staff_item['nip']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <div class="contact-info">
                    <h3>Kontak Kami</h3>
                    <div class="contact-details">
                        <div>
                            <strong>Alamat:</strong><br>
                            Jl. Jambi - Muara Bulian No.Km.18, Simpang Sungai Duren, Kec. Jambi Luar Kota, Kabupaten Muaro Jambi, Jambi 36361
                        </div>
                        <div>
                            <strong>Telepon:</strong><br>
                             (0741) 583500
                        </div>
                        <div>
                            <strong>Email:</strong><br>
                            bmkg.jambi@bmkg.go.id
                        </div>
                    </div>
                </div>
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