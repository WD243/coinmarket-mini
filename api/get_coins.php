<?php
include '../includes/db.php';

$sql = "SELECT coin_id, price, change_24h, market_cap FROM coins";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[$row['coin_id']] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
