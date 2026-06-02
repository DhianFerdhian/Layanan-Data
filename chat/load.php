<?php
session_start();
header('Content-Type: application/json');

require_once '../config.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['messages' => []]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil SEMUA pesan user
$result = $conn->query("SELECT id, is_from_user, pesan, created_at 
                        FROM chat_messages 
                        WHERE user_id = $user_id 
                        ORDER BY created_at ASC");

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = [
        'id' => $row['id'],
        'is_from_user' => $row['is_from_user'],
        'pesan' => htmlspecialchars($row['pesan']),
        'time' => date('H:i', strtotime($row['created_at'])),
        'full_date' => date('d/m/Y H:i', strtotime($row['created_at']))
    ];
}

// Mark as read for user
if (!empty($messages)) {
    $conn->query("UPDATE chat_messages SET dibaca = 1 WHERE user_id = $user_id AND is_from_user = 0 AND dibaca = 0");
}

echo json_encode(['messages' => $messages]);
?>