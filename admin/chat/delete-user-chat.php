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

if ($user_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'User ID tidak valid']);
    exit;
}

$conn->query("DELETE FROM chat_messages WHERE user_id = $user_id");
$conn->query("DELETE FROM chat_notifikasi WHERE user_id = $user_id");

echo json_encode(['success' => true]);
?>