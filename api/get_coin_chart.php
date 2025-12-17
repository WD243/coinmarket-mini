<?php
header('Content-Type: application/json');

$coin_id = $_GET['coin_id'] ?? '';
$days = intval($_GET['days'] ?? 30);

if (!$coin_id) {
    echo json_encode([]);
    exit;
}

$url = "https://api.coingecko.com/api/v3/coins/$coin_id/market_chart"
     . "?vs_currency=usd&days=$days";

echo file_get_contents($url);
