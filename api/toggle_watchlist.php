<?php
session_start();
include '../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error', 'message'=>'Vui lòng đăng nhập']);
    exit;
}

$user_id = $_SESSION['user_id'];
$coin_id = intval($_POST['coin_id'] ?? 0);

if ($coin_id <= 0) {
    echo json_encode(['status'=>'error', 'message'=>'Invalid ID']); exit;
}

// Check exists
$check = $conn->query("SELECT id FROM watchlist WHERE user_id=$user_id AND coin_id=$coin_id");

if ($check->num_rows > 0) {
    $conn->query("DELETE FROM watchlist WHERE user_id=$user_id AND coin_id=$coin_id");
    echo json_encode(['status'=>'success', 'action'=>'removed']);
} else {
    $conn->query("INSERT INTO watchlist (user_id, coin_id) VALUES ($user_id, $coin_id)");
    echo json_encode(['status'=>'success', 'action'=>'added']);
}
?>