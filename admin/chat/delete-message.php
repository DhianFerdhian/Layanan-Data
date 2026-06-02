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

if ($message_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID pesan tidak valid']);
    exit;
}

$check = $conn->query("SELECT user_id FROM chat_messages WHERE id = $message_id");
if ($check && $check->num_rows > 0) {
    $row = $check->fetch_assoc();
    $user_id = $row['user_id'];
    $conn->query("DELETE FROM chat_messages WHERE id = $message_id");
    
    $remaining = $conn->query("SELECT COUNT(*) as total FROM chat_messages WHERE user_id = $user_id");
    $remaining_count = $remaining->fetch_assoc()['total'];
    if ($remaining_count == 0) {
        $conn->query("DELETE FROM chat_notifikasi WHERE user_id = $user_id");
    }
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Pesan tidak ditemukan']);
}
?>