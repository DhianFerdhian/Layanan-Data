<?php
session_start();
header('Content-Type: application/json');

require_once '../config.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Harus login']);
    exit;
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);
$message_id = (int)($data['message_id'] ?? 0);
$new_pesan = trim($data['pesan'] ?? '');

if ($message_id <= 0 || empty($new_pesan)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

// Cek apakah pesan milik user
$check = $conn->query("SELECT id FROM chat_messages WHERE id = $message_id AND user_id = $user_id AND is_from_user = 1");
if ($check->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Pesan tidak ditemukan atau bukan milik Anda']);
    exit;
}

$new_pesan = $conn->real_escape_string($new_pesan);
$conn->query("UPDATE chat_messages SET pesan = '$new_pesan', edited_at = NOW() WHERE id = $message_id");

echo json_encode(['success' => true, 'message' => 'Pesan berhasil diedit']);
?>