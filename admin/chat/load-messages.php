<?php
session_start();
header('Content-Type: application/json');
require_once '../../config.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['messages' => []]);
    exit;
}

$user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
if ($user_id <= 0) {
    echo json_encode(['messages' => []]);
    exit;
}

$result = $conn->query("SELECT id, is_from_user, pesan, created_at FROM chat_messages WHERE user_id = $user_id ORDER BY created_at ASC");

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = [
        'id' => $row['id'],
        'is_from_user' => $row['is_from_user'],
        'pesan' => htmlspecialchars($row['pesan']),
        'time' => date('H:i', strtotime($row['created_at']))
    ];
}

$conn->query("UPDATE chat_notifikasi SET total_unread = 0 WHERE user_id = $user_id");
echo json_encode(['messages' => $messages]);
?>