<?php
// submit-pnbp.php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

function uploadFilePnbp($file, $subfolder = 'pnbp') {
    if (!isset($file) || $file['error'] != 0) {
        return '';
    }
    $target_dir = "uploads/" . $subfolder . "/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $file_name = time() . '_' . uniqid() . '.' . $file_extension;
    move_uploaded_file($file['tmp_name'], $target_dir . $file_name);
    return $file_name;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
    exit;
}

$nama_instansi = trim($_POST['nama_instansi'] ?? '');
$nama_pj = trim($_POST['nama_pj'] ?? '');
$no_wa = trim($_POST['no_wa'] ?? '');
$email = trim($_POST['email'] ?? '');
$jenis_data = trim($_POST['jenis_data'] ?? '');
$periode = trim($_POST['periode'] ?? '');
$tujuan = trim($_POST['tujuan'] ?? '');

if (empty($nama_instansi) || empty($nama_pj) || empty($no_wa) || empty($email) || empty($jenis_data)) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
    exit;
}

// Upload file KTP (wajib)
$file_ktp = uploadFilePnbp($_FILES['file_ktp'] ?? null, 'ktp');
if (empty($file_ktp)) {
    echo json_encode(['success' => false, 'message' => 'Foto KTP wajib diupload']);
    exit;
}

// Upload file surat (wajib)
$file_surat = uploadFilePnbp($_FILES['file_surat'] ?? null, 'pnbp');
if (empty($file_surat)) {
    echo json_encode(['success' => false, 'message' => 'Surat permohonan wajib diupload']);
    exit;
}

$conn->query("CREATE TABLE IF NOT EXISTS `permintaan_pnbp` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_instansi` VARCHAR(100) NOT NULL,
    `nama_pj` VARCHAR(100) NOT NULL,
    `no_wa` VARCHAR(20) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `jenis_data` VARCHAR(100),
    `periode` VARCHAR(100),
    `tujuan` TEXT,
    `file_ktp` VARCHAR(255),
    `file_surat` VARCHAR(255),
    `status` VARCHAR(20) DEFAULT 'pending',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$sql = "INSERT INTO permintaan_pnbp (nama_instansi, nama_pj, no_wa, email, jenis_data, periode, tujuan, file_ktp, file_surat, status) 
        VALUES ('$nama_instansi', '$nama_pj', '$no_wa', '$email', '$jenis_data', '$periode', '$tujuan', '$file_ktp', '$file_surat', 'pending')";

if ($conn->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Permintaan PNBP berhasil dikirim!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan: ' . $conn->error]);
}
$conn->close();
?>