<?php
session_start();
header('Content-Type: application/json');
require_once '../../config.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$user_id = (int)($data['user_id'] ?? 0);
$pesan = trim($data['pesan'] ?? '');

if ($user_id <= 0 || empty($pesan)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

$pesan = $conn->real_escape_string($pesan);
$conn->query("INSERT INTO chat_messages (user_id, is_from_user, pesan, created_at) VALUES ($user_id, 0, '$pesan', NOW())");
$conn->query("INSERT INTO chat_notifikasi (user_id, total_unread) VALUES ($user_id, 1) ON DUPLICATE KEY UPDATE total_unread = total_unread + 1");

echo json_encode(['success' => true]);
?>