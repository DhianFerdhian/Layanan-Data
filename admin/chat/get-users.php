<?php
session_start();
header('Content-Type: application/json');
require_once '../../config.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['users' => []]);
    exit;
}

// Hanya ambil user yang memiliki pesan di chat_messages
$result = $conn->query("
    SELECT DISTINCT u.id, u.nama, u.email,
           (SELECT pesan FROM chat_messages WHERE user_id = u.id ORDER BY created_at DESC LIMIT 1) as last_message,
           (SELECT created_at FROM chat_messages WHERE user_id = u.id ORDER BY created_at DESC LIMIT 1) as last_time,
           COALESCE(cn.total_unread, 0) as unread
    FROM users u
    INNER JOIN chat_messages cm ON u.id = cm.user_id
    LEFT JOIN chat_notifikasi cn ON u.id = cn.user_id
    WHERE u.role = 'user'
    GROUP BY u.id
    ORDER BY last_time DESC
");

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = [
        'id' => $row['id'],
        'nama' => $row['nama'],
        'email' => $row['email'],
        'last_message' => htmlspecialchars(substr($row['last_message'] ?? '', 0, 50)),
        'unread' => (int)$row['unread']
    ];
}
echo json_encode(['users' => $users]);
?>