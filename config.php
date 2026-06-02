<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'bmkg_jambi';
$port = 3306;

$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// ID Admin = 7
define('ADMIN_ID', 7);

// Buat folder uploads jika belum ada
$folders = ['uploads/chat', 'uploads/data_files', 'uploads/magang', 'uploads/pnbp', 'uploads/skripsi', 'uploads/surat'];
foreach ($folders as $folder) {
    if (!file_exists($folder)) {
        mkdir($folder, 0777, true);
    }
}
?>