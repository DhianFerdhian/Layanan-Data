<?php
session_start();
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Harus login']);
    exit;
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);
$pesan = trim($data['pesan'] ?? '');

if (empty($pesan)) {
    echo json_encode(['success' => false, 'message' => 'Pesan tidak boleh kosong']);
    exit;
}

$pesan = $conn->real_escape_string($pesan);
$sql = "INSERT INTO chat_messages (user_id, is_from_user, pesan, created_at) VALUES ($user_id, 1, '$pesan', NOW())";

if ($conn->query($sql)) {
    $new_id = $conn->insert_id;
    
    // Update notifikasi untuk admin
    $conn->query("INSERT INTO chat_notifikasi (user_id, total_unread) VALUES ($user_id, 1)
                  ON DUPLICATE KEY UPDATE total_unread = total_unread + 1");
    
    echo json_encode([
        'success' => true, 
        'message' => 'Pesan terkirim',
        'id' => $new_id,
        'pesan' => htmlspecialchars($pesan),
        'time' => date('H:i'),
        'is_from_user' => 1
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
}
?>