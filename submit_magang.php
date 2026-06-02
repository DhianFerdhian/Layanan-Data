<?php
// submit_magang.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

// Fungsi upload file
function uploadFileMagang($file, $subfolder = 'magang') {
    if (!isset($file) || $file['error'] != 0) {
        return '';
    }
    
    $target_dir = "uploads/" . $subfolder . "/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $file_name = time() . '_' . uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $file_name;
    }
    return '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: informasi-magang.php?error=1");
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$nim = trim($_POST['nim'] ?? '');
$universitas = trim($_POST['universitas'] ?? '');
$prodi = trim($_POST['prodi'] ?? '');
$semester = trim($_POST['semester'] ?? '');
$no_wa = trim($_POST['no_wa'] ?? '');
$email = trim($_POST['email'] ?? '');
$alasan = trim($_POST['alasan'] ?? '');
$harapan = trim($_POST['harapan'] ?? '');

// Validasi
if (empty($nama) || empty($nim) || empty($universitas) || empty($no_wa) || empty($email)) {
    header("Location: informasi-magang.php?error=1");
    exit;
}

// Upload file KTP/KTM (wajib)
$file_ktp = uploadFileMagang($_FILES['file_ktp'] ?? null, 'ktp');
if (empty($file_ktp)) {
    header("Location: informasi-magang.php?error=Foto KTP/KTM wajib diupload");
    exit;
}

// Upload file Surat Permohonan (wajib)
$surat_permohonan = uploadFileMagang($_FILES['surat_permohonan'] ?? null, 'magang');
if (empty($surat_permohonan)) {
    header("Location: informasi-magang.php?error=Surat permohonan wajib diupload");
    exit;
}

// Upload file CV (wajib)
$cv_file = uploadFileMagang($_FILES['cv_file'] ?? null, 'magang');
if (empty($cv_file)) {
    header("Location: informasi-magang.php?error=CV dan dokumen pendukung wajib diupload");
    exit;
}

// Upload proposal magang (wajib)
$proposal_magang = uploadFileMagang($_FILES['proposal_magang'] ?? null, 'magang');
if (empty($proposal_magang)) {
    header("Location: informasi-magang.php?error=Proposal magang wajib diupload");
    exit;
}

// Escape data
$nama = $conn->real_escape_string($nama);
$nim = $conn->real_escape_string($nim);
$universitas = $conn->real_escape_string($universitas);
$prodi = $conn->real_escape_string($prodi);
$semester = $conn->real_escape_string($semester);
$no_wa = $conn->real_escape_string($no_wa);
$email = $conn->real_escape_string($email);
$alasan = $conn->real_escape_string($alasan);
$harapan = $conn->real_escape_string($harapan);
$file_ktp = $conn->real_escape_string($file_ktp);
$surat_permohonan = $conn->real_escape_string($surat_permohonan);
$cv_file = $conn->real_escape_string($cv_file);
$proposal_magang = $conn->real_escape_string($proposal_magang);

// Update tabel pendaftaran_magang dengan kolom file_ktp
$conn->query("CREATE TABLE IF NOT EXISTS `pendaftaran_magang` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `nim` VARCHAR(30) NOT NULL,
    `universitas` VARCHAR(100) NOT NULL,
    `prodi` VARCHAR(100),
    `semester` VARCHAR(10),
    `no_wa` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `alasan` TEXT,
    `harapan` TEXT,
    `file_ktp` VARCHAR(255),
    `surat_permohonan` VARCHAR(255),
    `cv_file` VARCHAR(255),
    `proposal_magang` VARCHAR(255),
    `status` VARCHAR(20) DEFAULT 'pending',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Cek dan tambah kolom file_ktp jika belum ada
$check_column = $conn->query("SHOW COLUMNS FROM pendaftaran_magang LIKE 'file_ktp'");
if ($check_column->num_rows == 0) {
    $conn->query("ALTER TABLE pendaftaran_magang ADD COLUMN file_ktp VARCHAR(255) NULL");
}

// Simpan ke database
$sql = "INSERT INTO `pendaftaran_magang` 
        (`nama`, `nim`, `universitas`, `prodi`, `semester`, `no_wa`, `email`, `alasan`, `harapan`, `file_ktp`, `surat_permohonan`, `cv_file`, `proposal_magang`, `status`) 
        VALUES 
        ('$nama', '$nim', '$universitas', '$prodi', '$semester', '$no_wa', '$email', '$alasan', '$harapan', '$file_ktp', '$surat_permohonan', '$cv_file', '$proposal_magang', 'pending')";

if ($conn->query($sql)) {
    header("Location: informasi-magang.php?success=1");
    exit;
} else {
    header("Location: informasi-magang.php?error=" . urlencode($conn->error));
    exit;
}

$conn->close();
?>