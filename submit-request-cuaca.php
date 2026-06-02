<?php
// submit-request-cuaca.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

// Fungsi upload file
function uploadFile($file, $subfolder = 'surat') {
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

// Ambil data dari form
$nama_pemohon = isset($_POST['nama_pemohon']) ? trim($_POST['nama_pemohon']) : '';
$no_wa = isset($_POST['no_wa']) ? trim($_POST['no_wa']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$jenis_data = isset($_POST['jenis_data']) ? trim($_POST['jenis_data']) : '';
$periode = isset($_POST['periode']) ? trim($_POST['periode']) : '';
$tipe_data = isset($_POST['tipe_data']) ? trim($_POST['tipe_data']) : '';
$catatan = isset($_POST['catatan']) ? trim($_POST['catatan']) : '';

// Validasi
if (empty($nama_pemohon) || empty($no_wa) || empty($email) || empty($jenis_data)) {
    header("Location: permintaan-data-cuaca.php?error=Semua field wajib diisi");
    exit;
}

// Upload file KTP (wajib)
$file_ktp = uploadFile($_FILES['file_ktp'] ?? null, 'ktp');
if (empty($file_ktp)) {
    header("Location: permintaan-data-cuaca.php?error=Foto KTP wajib diupload");
    exit;
}

// Upload file surat (opsional)
$file_surat = uploadFile($_FILES['file_surat'] ?? null, 'surat');

// Escape data
$nama_pemohon = $conn->real_escape_string($nama_pemohon);
$no_wa = $conn->real_escape_string($no_wa);
$email = $conn->real_escape_string($email);
$jenis_data = $conn->real_escape_string($jenis_data);
$periode = $conn->real_escape_string($periode);
$tipe_data = $conn->real_escape_string($tipe_data);
$catatan = $conn->real_escape_string($catatan);
$file_ktp = $conn->real_escape_string($file_ktp);
$file_surat = $conn->real_escape_string($file_surat);

// Cek apakah kolom file_ktp sudah ada, jika belum tambahkan
$check_column = $conn->query("SHOW COLUMNS FROM permintaan_data LIKE 'file_ktp'");
if ($check_column->num_rows == 0) {
    $conn->query("ALTER TABLE `permintaan_data` ADD COLUMN `file_ktp` VARCHAR(255) NULL AFTER `email`");
}

// Simpan ke database
$sql = "INSERT INTO `permintaan_data` 
        (`nama_pemohon`, `no_wa`, `email`, `file_ktp`, `jenis_data`, `periode`, `tipe_data`, `note`, `file_surat`, `status`) 
        VALUES 
        ('$nama_pemohon', '$no_wa', '$email', '$file_ktp', '$jenis_data', '$periode', '$tipe_data', '$catatan', '$file_surat', 'pending')";

if ($conn->query($sql)) {
    header("Location: permintaan-data-cuaca.php?success=1");
    exit;
} else {
    header("Location: permintaan-data-cuaca.php?error=" . urlencode($conn->error));
    exit;
}

$conn->close();
?>