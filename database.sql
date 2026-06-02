-- ========================================
-- 1. TABEL PERMINTAAN DATA CUACA (GRATIS)
-- ========================================
CREATE TABLE IF NOT EXISTS `permintaan_data` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_pemohon` VARCHAR(100) NOT NULL,
    `no_wa` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `jenis_data` VARCHAR(50),
    `periode` VARCHAR(100),
    `tipe_data` VARCHAR(50),
    `note` TEXT,
    `file_surat` VARCHAR(255),
    `file_data` VARCHAR(255),
    `download_token` VARCHAR(100),
    `expired_date` DATETIME,
    `kode_unik` VARCHAR(50) UNIQUE,
    `status` ENUM('pending','proses','selesai','ditolak') DEFAULT 'pending',
    `download_count` INT DEFAULT 0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `processed_at` DATETIME
);

-- ========================================
-- 2. TABEL PERMINTAAN DATA SKRIPSI
-- ========================================
CREATE TABLE IF NOT EXISTS `permintaan_skripsi` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_mahasiswa` VARCHAR(100) NOT NULL,
    `nim` VARCHAR(30) NOT NULL,
    `universitas` VARCHAR(100) NOT NULL,
    `judul_skripsi` VARCHAR(200) NOT NULL,
    `no_wa` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `jenis_data` VARCHAR(50),
    `periode` VARCHAR(100),
    `file_surat` VARCHAR(255),
    `file_proposal` VARCHAR(255),
    `kode_unik` VARCHAR(50) UNIQUE,
    `status` ENUM('pending','proses','selesai','ditolak') DEFAULT 'pending',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- 3. TABEL PENDAFTARAN MAGANG
-- ========================================
CREATE TABLE IF NOT EXISTS `pendaftaran_magang` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `nim` VARCHAR(30) NOT NULL,
    `universitas` VARCHAR(100) NOT NULL,
    `prodi` VARCHAR(100),
    `semester` VARCHAR(10),
    `program_magang` VARCHAR(50),
    `no_wa` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `alasan` TEXT,
    `harapan` TEXT,
    `cv_file` VARCHAR(255),
    `surat_permohonan` VARCHAR(255),
    `surat_rekomendasi` VARCHAR(255),
    `proposal_magang` VARCHAR(255),
    `kode_unik` VARCHAR(50) UNIQUE,
    `status` VARCHAR(20) DEFAULT 'pending',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- 4. TABEL PERMINTAAN PNBP (BERBAYAR)
-- ========================================
CREATE TABLE IF NOT EXISTS `permintaan_pnbp` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_instansi` VARCHAR(100) NOT NULL,
    `nama_pj` VARCHAR(100) NOT NULL,
    `no_wa` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `jenis_data` VARCHAR(100),
    `periode` VARCHAR(100),
    `tujuan` TEXT,
    `file_surat` VARCHAR(255),
    `file_kuasa` VARCHAR(255),
    `status` VARCHAR(20) DEFAULT 'pending',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `processed_at` DATETIME
);

-- ========================================
-- 5. TABEL SURVEY MASYARAKAT
-- ========================================
CREATE TABLE IF NOT EXISTS `survey_masyarakat` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `no_wa` VARCHAR(20),
    `email` VARCHAR(100),
    `instansi` VARCHAR(100),
    `kemudahan_akses` VARCHAR(50),
    `kecepatan_respons` VARCHAR(50),
    `keakuratan_data` VARCHAR(50),
    `keramahan` VARCHAR(50),
    `kepuasan` VARCHAR(50),
    `saran` TEXT,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- 6. TABEL STRUKTUR ORGANISASI
-- ========================================
CREATE TABLE IF NOT EXISTS `struktur_organisasi` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `jenis` ENUM('kepala', 'koordinator', 'staff') NOT NULL,
    `nama` VARCHAR(200) NOT NULL,
    `nip` VARCHAR(50),
    `jabatan` VARCHAR(200) NOT NULL,
    `bidang` VARCHAR(100),
    `urutan` INT DEFAULT 0,
    `status` TINYINT DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME ON UPDATE CURRENT_TIMESTAMP
);