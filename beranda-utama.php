<?php 
session_start();
$page_title = "BMKG Stasiun Klimatologi Jambi";
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMKG Stasiun Klimatologi Jambi - Informasi Cuaca & Klimatologi</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/beranda-utama.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="logo-area">
                <a href="admin/index.php">
<img id="adminLoginTrigger" src="assets/logo-bmkg.webp" alt="BMKG JAMBI" width="50" style="cursor: pointer;" />
                </a>
                <div class="title-area">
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
            <div class="auth-buttons">
                <a href="login.php" class="btn-login">Masuk</a>
                <a href="register.php" class="btn-register">Daftar</a>
            </div>
        </div>
    </header>

    <nav class="main-nav">
        <div class="container">
            <ul>
                <li><a href="beranda-utama.php">Beranda</a></li>
                <li><a href="#informasi-terkini">Informasi Terkini</a></li>
                <li><a href="#tentang">Tentang BMKG</a></li>
                <li><a href="#buletin">Buletin & Koesioner</a></li>
                <li><a href="#layanan">Layanan</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h2>Selamat Datang di</h2>
                    <h1>BMKG Stasiun Klimatologi Jambi</h1>
                    <p>Melayani informasi cuaca, iklim untuk wilayah Jambi dan sekitarnya</p>
                    <div class="hero-buttons">
                        <a href="register.php" class="btn-primary">Daftar Sekarang</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- INFORMASI TERKINI - PETA & IKLIM -->
        <section id="informasi-terkini" class="peta-section">
            <div class="container">
                <div class="section-title">
                    <h2>🗺️ Informasi Peta & Iklim</h2>
                    <div class="title-line"></div>
                </div>

                <div class="peta-slider-wrapper">
                    <div class="peta-slider-container">
                        <div class="peta-slider" id="petaSlider">
                            <?php 
                            $peta = $conn->query("SELECT * FROM konten_beranda WHERE jenis='peta' AND status=1 ORDER BY urutan");
                            $peta_data = [];
                            if ($peta && $peta->num_rows > 0):
                                while($row = $peta->fetch_assoc()):
                                    $peta_data[] = $row;
                                endwhile;
                            endif;
                            
                            $chunked_data = array_chunk($peta_data, 2);
                            if (!empty($chunked_data)):
                                foreach($chunked_data as $slide_index => $slide_data):
                            ?>
                            <div class="peta-slide" data-slide-index="<?php echo $slide_index; ?>">
                                <?php 
                                $item_count = count($slide_data);
                                foreach($slide_data as $item_index => $item): 
                                ?>
                                <div class="peta-card-wrapper">
                                    <div class="peta-card">
                                        <div class="peta-image">
                                            <img src="assets/konten/<?php echo $item['gambar']; ?>" alt="<?php echo htmlspecialchars($item['judul']); ?>">
                                        </div>
                                    </div>
                                    <div class="card-nav">
                                        <button class="card-prev" data-slide="<?php echo $slide_index; ?>" data-card="<?php echo $item_index; ?>">❮</button>
                                        <button class="card-next" data-slide="<?php echo $slide_index; ?>" data-card="<?php echo $item_index; ?>">❯</button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php if($item_count == 1): ?>
                                <div class="peta-card-wrapper placeholder-wrapper">
                                    <div class="peta-card placeholder-card">
                                        <div class="peta-image placeholder">
                                            <span>Tidak ada gambar</span>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php 
                                endforeach;
                            else:
                            ?>
                            <div class="peta-slide">
                                <div class="peta-card-wrapper">
                                    <div class="peta-card">
                                        <div class="peta-image">
                                            <img src="assets/logo-bmkg.webp" alt="BMKG">
                                        </div>
                                    </div>
                                    <div class="card-nav">
                                        <button class="card-prev" disabled>❮</button>
                                        <button class="card-next" disabled>❯</button>
                                    </div>
                                </div>
                                <div class="peta-card-wrapper placeholder-wrapper">
                                    <div class="peta-card placeholder-card">
                                        <div class="peta-image placeholder">
                                            <span>Tidak ada gambar</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="slider-dots" id="sliderDots">
                    <?php for($i = 0; $i < count($chunked_data); $i++): ?>
                    <span class="dot <?php echo $i == 0 ? 'active' : ''; ?>" data-slide="<?php echo $i; ?>"></span>
                    <?php endfor; ?>
                </div>
            </div>
        </section>

        <section id="tentang" class="tentang">
            <div class="container">
                <div class="section-title">
                    <h2>Tentang BMKG Jambi</h2>
                    <div class="title-line"></div>
                </div>
                <div class="tentang-grid">
                    <div class="tentang-text">
                        <p>BMKG Stasiun Klimatologi Jambi merupakan institusi teknis di bawah Badan Meteorologi, Klimatologi, dan Geofisika (BMKG) yang berdiri sejak tahun 1997. Selama lebih dari 26 tahun, kami telah menjadi mitra terpercaya masyarakat Jambi dalam menyediakan informasi dan data klimatologi yang akurat dan tepat waktu. Dengan visi menjadi pusat informasi klimatologi terdepan di Provinsi Jambi, kami terus berinovasi dan meningkatkan kualitas pelayanan.

Didukung oleh tim profesional yang kompeten di bidangnya serta peralatan modern yang terkalibrasi secara berkala, BMKG Stasiun Klimatologi Jambi mampu memberikan layanan yang prima kepada seluruh pemangku kepentingan. Layanan unggulan kami meliputi penyediaan data cuaca dan iklim harian, bulanan, hingga tahunan, analisis iklim untuk perencanaan pembangunan, prediksi musim kemarau dan penghujan, serta informasi kebencanaan terkait hidrometeorologi.

Selain itu, kami juga membuka kesempatan magang bagi mahasiswa yang ingin memperdalam pengetahuan di bidang klimatologi dan meteorologi. Kami percaya bahwa kolaborasi dengan institusi pendidikan melalui program magang dan penelitian bersama akan melahirkan generasi penerus yang kompeten di bidang ilmu kebumian.

BMKG Stasiun Klimatologi Jambi berkomitmen untuk terus memberikan kontribusi nyata bagi kemajuan Provinsi Jambi melalui penyediaan data dan informasi klimatologi yang berkualitas. Kami mengundang seluruh masyarakat, akademisi, peneliti, dan pelaku usaha untuk memanfaatkan layanan kami guna mendukung keberhasilan berbagai kegiatan dan pembangunan di Bumi Sepucuk Jambi Sembilan Lurah.</p>
                        <div class="statistik-singkat">
                            <div class="stat-item">
                                <span class="stat-angka" id="tahunPengalaman">0</span>
                                <span class="stat-label">Tahun Pengalaman</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-angka" id="totalPermintaan">0</span>
                                <span class="stat-label">Permintaan Terlayani</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-angka">24/7</span>
                                <span class="stat-label">Layanan Monitoring</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="buletin"class="buletin-section">
            <div class="container">
                <div class="section-title">
                    <h2>📰 Buletin & Artikel</h2>
                    <div class="title-line"></div>
                </div>
                <div class="buletin-grid">
                    <?php
                    $buletin = $conn->query("SELECT * FROM konten_beranda WHERE jenis='buletin' AND status=1 ORDER BY urutan LIMIT 3");
                    if ($buletin && $buletin->num_rows > 0):
                        while($row = $buletin->fetch_assoc()):
                    ?>
                    <div class="buletin-card">
                        <div class="buletin-image">
                            <img src="assets/konten/<?php echo $row['gambar']; ?>" alt="<?php echo htmlspecialchars($row['judul']); ?>">
                        </div>
                        <div class="buletin-content">
                            <h3><?php echo htmlspecialchars($row['judul']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($row['deskripsi'], 0, 100)); ?>...</p>
                            <div class="buletin-footer">
                                <span class="date"><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></span>
                                <?php if($row['link']): ?>
                                    <a href="<?php echo $row['link']; ?>" class="read-more" target="_blank">Selengkapnya →</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <div class="buletin-card">
                        <div class="buletin-image">
                            <img src="assets/logo-bmkg.webp" alt="BMKG">
                        </div>
                        <div class="buletin-content">
                            <h3>Buletin Iklim Provinsi Jambi</h3>
                            <p>Belum ada data buletin.</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="kuesioner-section">
            <div class="container">
                <div class="section-title">
                    <h2>📋 Kuesioner Kepuasan Pelanggan</h2>
                    <div class="title-line"></div>
                </div>
                <div class="kuesioner-grid">
                    <?php
                    $kuesioner = $conn->query("SELECT * FROM konten_beranda WHERE jenis='kuesioner' AND status=1 ORDER BY urutan LIMIT 3");
                    if ($kuesioner && $kuesioner->num_rows > 0):
                        while($row = $kuesioner->fetch_assoc()):
                    ?>
                    <div class="kuesioner-card">
                        <div class="kuesioner-image">
                            <img src="assets/konten/<?php echo $row['gambar']; ?>" alt="<?php echo htmlspecialchars($row['judul']); ?>">
                        </div>
                        <div class="kuesioner-content">
                            <h3><?php echo htmlspecialchars($row['judul']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($row['deskripsi'], 0, 100)); ?>...</p>
                            <?php if($row['link']): ?>
                                <a href="<?php echo $row['link']; ?>" class="btn-kuesioner" target="_blank">Isi Kuesioner →</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <div class="kuesioner-card">
                        <div class="kuesioner-image">
                            <img src="assets/logo-bmkg.webp" alt="BMKG">
                        </div>
                        <div class="kuesioner-content">
                            <h3>Survey Kepuasan Pelanggan</h3>
                            <p>Belum ada data kuesioner.</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section id="layanan" class="layanan">
            <div class="container">
                <div class="section-title">
                    <h2>Layanan Kami</h2>
                    <div class="title-line"></div>
                </div>
                <div class="layanan-grid">
                    <div class="layanan-card">
                        <div class="layanan-icon">🌤️</div>
                        <h3>Data Cuaca</h3>
                        <p>Informasi data cuaca real-time untuk wilayah Jambi dan sekitarnya</p>
                    </div>
                    <div class="layanan-card">
                        <div class="layanan-icon">📊</div>
                        <h3>Data Klimatologi</h3>
                        <p>Data iklim untuk keperluan penelitian dan perencanaan</p>
                    </div>
                    <div class="layanan-card">
                        <div class="layanan-icon">📚</div>
                        <h3>Data Skripsi</h3>
                        <p>Layanan khusus untuk mahasiswa yang membutuhkan data skripsi</p>
                    </div>
                    <div class="layanan-card">
                        <div class="layanan-icon">🎓</div>
                        <h3>Program Magang</h3>
                        <p>Kesempatan magang bagi mahasiswa yang ingin belajar</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="alur">
            <div class="container">
                <div class="section-title">
                    <h2>Bagaimana Cara Mendapatkan Data?</h2>
                    <div class="title-line"></div>
                </div>
                <div class="alur-grid">
                    <div class="alur-step"><div class="step-number">1</div><h3>Daftar Akun</h3><p>Registrasi akun terlebih dahulu</p></div>
                    <div class="alur-step"><div class="step-number">2</div><h3>Pilih Layanan</h3><p>Pilih jenis data yang dibutuhkan</p></div>
                    <div class="alur-step"><div class="step-number">3</div><h3>Isi Formulir</h3><p>Lengkapi formulir permintaan data</p></div>
                    <div class="alur-step"><div class="step-number">4</div><h3>Data Dikirim</h3><p>Admin akan mengirim data ke email Anda</p></div>
                </div>
            </div>
        </section>

        <section class="testimoni">
            <div class="container">
                <div class="section-title"><h2>Apa Kata Mereka?</h2><div class="title-line"></div></div>
                <div class="testimoni-grid">
                    <div class="testimoni-card"><div class="quote">"</div><p>"Data yang diberikan sangat akurat dan cepat. Sangat membantu penelitian saya."</p><h4>- Mahasiswa Universitas Jambi</h4></div>
                    <div class="testimoni-card"><div class="quote">"</div><p>"Pelayanan yang ramah dan profesional. Terima kasih BMKG Jambi."</p><h4>- Peneliti</h4></div>
                </div>
            </div>
        </section>

        <section class="cta">
            <div class="container">
                <div class="cta-content">
                    <h2>Siap Mengajukan Permintaan Data?</h2>
                    <p>Daftar sekarang dan dapatkan data klimatologi yang Anda butuhkan</p>
                    <a href="register.php" class="btn-cta">Daftar Sekarang →</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-info">
                    <img src="assets/logo-bmkg.webp" alt="BMKG" width="30">
                    <h3>BMKG Stasiun Klimatologi Jambi</h3>
                    <p>Jl. Jambi - Muara Bulian No.Km.18<br>Simpang Sungai Duren, Kec. Jambi Luar Kota<br>Kabupaten Muaro Jambi, Jambi 36361</p>
                </div>
                <div class="footer-contact">
                    <h3>Kontak</h3>
                    <p>📞 (0741) 583500</p>
                    <p>✉️ bmkg.jambi@bmkg.go.id</p>
                </div>
                <div class="footer-links">
                    <h3>Link Terkait</h3>
                    <p><a href="https://www.bmkg.go.id">BMKG Pusat</a></p>
                    <p><a href="profil.php">Profil</a></p>
                    <p><a href="pelayanan-data.php">Layanan</a></p>
                    <p><a href="informasi-magang.php">Magang</a></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> BMKG Stasiun Klimatologi Jambi. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Hitung tahun pengalaman
        document.getElementById('tahunPengalaman').innerText = new Date().getFullYear() - 1997;
        
        // Hitung total permintaan
        fetch('get-total-requests.php')
            .then(response => response.json())
            .then(data => { if (data.total) document.getElementById('totalPermintaan').innerText = data.total; })
            .catch(error => console.error('Error:', error));
        
        // Smooth scroll sederhana
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // ============================================
        // SLIDER PETA
        // ============================================
        let currentSlide = 0;
        const slides = document.querySelectorAll('.peta-slide');
        const totalSlides = slides.length;
        const slider = document.querySelector('.peta-slider');
        let autoSlideInterval;
        const autoSlideDelay = 5000;
        
        if (slider && slides.length > 0) {
            function updateSlider() {
                const slideWidth = 100;
                slider.style.transform = `translateX(-${currentSlide * slideWidth}%)`;
                
                const dots = document.querySelectorAll('.dot');
                dots.forEach((dot, index) => {
                    if (index === currentSlide) dot.classList.add('active');
                    else dot.classList.remove('active');
                });
                
                updateCardNavButtons();
            }
            
            function updateCardNavButtons() {
                const currentSlideElement = slides[currentSlide];
                if (!currentSlideElement) return;
                const cards = currentSlideElement.querySelectorAll('.peta-card-wrapper');
                cards.forEach((card, cardIndex) => {
                    const prevBtn = card.querySelector('.card-prev');
                    const nextBtn = card.querySelector('.card-next');
                    if (prevBtn) prevBtn.disabled = (currentSlide === 0 && cardIndex === 0);
                    if (nextBtn) nextBtn.disabled = (currentSlide === totalSlides - 1 && cardIndex === cards.length - 1);
                });
            }
            
            function nextSlide() {
                if (currentSlide < totalSlides - 1) currentSlide++;
                else currentSlide = 0;
                updateSlider();
            }
            
            function prevSlide() {
                if (currentSlide > 0) currentSlide--;
                else currentSlide = totalSlides - 1;
                updateSlider();
            }
            
            function startAutoSlide() {
                if (autoSlideInterval) clearInterval(autoSlideInterval);
                autoSlideInterval = setInterval(nextSlide, autoSlideDelay);
            }
            
            function stopAutoSlide() {
                if (autoSlideInterval) clearInterval(autoSlideInterval);
            }
            
            document.querySelectorAll('.card-prev').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    stopAutoSlide();
                    prevSlide();
                    startAutoSlide();
                });
            });
            
            document.querySelectorAll('.card-next').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    stopAutoSlide();
                    nextSlide();
                    startAutoSlide();
                });
            });
            
            document.querySelectorAll('.dot').forEach(dot => {
                dot.addEventListener('click', () => {
                    const slideIndex = parseInt(dot.getAttribute('data-slide'));
                    if (!isNaN(slideIndex)) {
                        stopAutoSlide();
                        currentSlide = slideIndex;
                        updateSlider();
                        startAutoSlide();
                    }
                });
            });
            
            const sliderContainer = document.querySelector('.peta-slider-container');
            if (sliderContainer) {
                sliderContainer.addEventListener('mouseenter', stopAutoSlide);
                sliderContainer.addEventListener('mouseleave', startAutoSlide);
            }
            
            startAutoSlide();
            updateSlider();
        }
    </script>
</body>
</html>