<?php
// api/get_coins.php
include '../includes/db.php';

header('Content-Type: application/json');

$sql = "SELECT id, price, change_24h, market_cap FROM coins";
$result = $conn->query($sql);

$data = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[$row['id']] = $row;
    }
}

echo json_encode($data);
?>