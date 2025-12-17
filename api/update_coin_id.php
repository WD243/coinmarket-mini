<?php
include __DIR__ . '/../includes/db.php';

$map = [
    'BTC' => 'bitcoin',
    'ETH' => 'ethereum',
    'BNB' => 'binancecoin',
    'SOL' => 'solana',
    'ADA' => 'cardano',
    'XRP' => 'ripple',
    'DOGE' => 'dogecoin'
];

$result = $conn->query("SELECT id, symbol FROM coins");

while ($row = $result->fetch_assoc()) {
    $symbol = strtoupper($row['symbol']);
    if (isset($map[$symbol])) {
        $stmt = $conn->prepare("UPDATE coins SET coin_id=? WHERE id=?");
        $stmt->bind_param("si", $map[$symbol], $row['id']);
        $stmt->execute();
    }
}

echo "Update coin_id done!";
