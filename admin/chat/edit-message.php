<?php
session_start();
header('Content-Type: application/json');
require_once '../../config.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$message_id = (int)($data['message_id'] ?? 0);
$new_pesan = trim($data['pesan'] ?? '');

if ($message_id <= 0 || empty($new_pesan)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$check = $conn->query("SELECT id FROM chat_messages WHERE id = $message_id AND is_from_user = 0");
if ($check->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Pesan tidak ditemukan atau bukan pesan admin']);
    exit;
}

$new_pesan = $conn->real_escape_string($new_pesan);
$conn->query("UPDATE chat_messages SET pesan = '$new_pesan', edited_at = NOW() WHERE id = $message_id");

echo json_encode(['success' => true]);
?>