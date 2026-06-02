<?php 
$page_title = "Informasi Magang";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMKG Stasiun Klimatologi Jambi - <?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/informasi-magang.css">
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
            <li><a href="pelayanan-data.php">Pelayanan Data</a></li>
            <li><a href="informasi-magang.php" class="active">Informasi Magang</a></li>
        </ul>
    </nav>

    <main>
        <div class="container">
            <h2>Informasi Program Magang</h2>
            <p>Bergabunglah menjadi mahasiswa magang di BMKG Stasiun Klimatologi Jambi.</p>
            
            <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                <div style="background:#d4edda; color:#155724; padding:15px; border-radius:5px; margin-bottom:20px; border-left:4px solid #28a745;">
                    ✅ Pendaftaran magang berhasil dikirim! Admin akan segera memproses.
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:5px; margin-bottom:20px; border-left:4px solid #dc3545;">
                    ❌ <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            
            <div class="magang-info">
                <div class="info-card">
                    <h3>📋 Program Magang BMKG Stasiun Klimatologi Jambi</h3>
                    <h4>Persyaratan :</h4>
                    <ul>
                        <li>1.Mahasiswa aktif</li>
                        <li>2.Foto KTM/KTP</li>
                        <li>3.IPK minimal 3.00</li>
                        <li>4.Bersedia mengikuti aturan magang</li>
                        <li>5.Surat permohonan dari universitas</li>
                        <li>5.CV dan transkrip nilai</li>
                        <li>6.Proposal Magang </li>
                        <li>7.Sertifikat Pendukung</li>
                        
                    </ul>
                    <h4>Benefit:</h4>
                    <ul>
                        <li>1.Pengalaman Teknis Dunia Kerja</li>
                        <li>2.Memahami proses kerja di instansi pemerintah</li>
                        <li>3.Pemahaman Standar Global</li>
                        <li>4.Mendapat sertifikat magang</li>
                    </ul>
                </div>
            </div>
            
            <div class="registration-form">
                <h3>Formulir Pendaftaran Magang</h3>
                <p>Silakan isi formulir di bawah ini dengan lengkap dan upload berkas dengan format jpg/pdf.</p>
                
                <form action="submit_magang.php" method="POST" enctype="multipart/form-data" id="magangForm">
                    <div class="form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text" name="nama" required>
                    </div>
                    
                    <div class="form-group">
                        <label>NIM *</label>
                        <input type="text" name="nim" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Universitas *</label>
                        <input type="text" name="universitas" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Program Studi *</label>
                        <input type="text" name="prodi" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Semester *</label>
                        <select name="semester" required>
                            <option value="">Pilih Semester</option>
                            <option value="4">Semester 4</option>
                            <option value="5">Semester 5</option>
                            <option value="6">Semester 6</option>
                            <option value="7">Semester 7</option>
                            <option value="8">Semester 8</option>
                        </select>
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
    <label>Upload Foto KTP/KTM *</label>
    <input type="file" name="file_ktp" accept=".pdf,.jpg,.jpeg,.png" required>
    <small>Format PDF/JPG/PNG, maksimal 2MB</small>
</div>
                    
                    <div class="form-group">
                        <label>Upload Surat Permohonan Magang *</label>
                        <input type="file" name="surat_permohonan" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small>Format PDF/JPG/PNG, maksimal 2MB</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload CV ,Transkip Nilai dan Sertifikat Pendukung *</label>
                        <input type="file" name="cv_file" accept=".pdf,.jpg,.jpeg,.png,.xlsx,.xls" required>
                        <small>Format PDF/JPG/PNG/Excel, maksimal 2MB (PDF lebih disarankan)</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload Surat Rekomendasi Kampus*</label>
                        <input type="file" name="surat_rekomendasi" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small>Format PDF/JPG/PNG, maksimal 2MB</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload Proposal Magang*</label>
                        <input type="file" name="proposal_magang" accept=".pdf" required>
                        <small>Format PDF, maksimal 2MB (jika ada)</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Alasan Melamar Magang *</label>
                        <textarea name="alasan" rows="4" placeholder="Jelaskan alasan Anda ingin magang di BMKG Jambi..." required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Harapan Setelah Magang</label>
                        <textarea name="harapan" rows="3" placeholder="Apa yang Anda harapkan setelah menyelesaikan program magang? (opsional)"></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">Daftar Magang</button>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> BMKG Stasiun Klimatologi Jambi. All rights reserved.</p>
        </div>
    </footer>

    <script>
    // Validasi file sebelum submit
    document.getElementById('magangForm').addEventListener('submit', function(e) {
        const cvFile = document.querySelector('input[name="cv_file"]').files[0];
        const suratFile = document.querySelector('input[name="surat_permohonan"]').files[0];
        
        const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
        const maxSize = 2 * 1024 * 1024; // 2MB
        
        if (cvFile) {
            if (!allowedTypes.includes(cvFile.type)) {
                alert('Format file CV tidak didukung! Gunakan PDF, JPG, PNG, atau Excel.');
                e.preventDefault();
                return false;
            }
            if (cvFile.size > maxSize) {
                alert('Ukuran file CV maksimal 2MB!');
                e.preventDefault();
                return false;
            }
        }
        
        if (suratFile) {
            if (!allowedTypes.includes(suratFile.type)) {
                alert('Format file Surat Permohonan tidak didukung! Gunakan PDF, JPG, atau PNG.');
                e.preventDefault();
                return false;
            }
            if (suratFile.size > maxSize) {
                alert('Ukuran file Surat Permohonan maksimal 2MB!');
                e.preventDefault();
                return false;
            }
        }
    });
    </script>
</body>
</html>