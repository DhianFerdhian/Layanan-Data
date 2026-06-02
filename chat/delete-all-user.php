<?php
session_start();
header('Content-Type: application/json');

require_once '../config.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    echo json_encode(['success' => false]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Hapus semua chat user
$conn->query("DELETE FROM chat_messages WHERE user_id = $user_id");
$conn->query("DELETE FROM chat_notifikasi WHERE user_id = $user_id");

echo json_encode(['success' => true]);
?>