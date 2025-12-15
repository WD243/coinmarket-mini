<?php
include 'includes/db.php';

$url = "https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd&order=market_cap_desc&per_page=50&page=1";

$context = stream_context_create([
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: PHP"
    ],
    "ssl" => [
        "verify_peer" => false,
        "verify_peer_name" => false
    ]
]);

$json = file_get_contents($url, false, $context);

if ($json === FALSE) {
    die("❌ Không lấy được dữ liệu API");
}

$data = json_decode($json, true);

foreach ($data as $coin) {
    $name = $coin['name'];
    $symbol = strtoupper($coin['symbol']);
    $price = $coin['current_price'];
    $market_cap = $coin['market_cap'];
    $change_24h = $coin['price_change_percentage_24h'];

    $sql = "
        INSERT INTO coins (name, symbol, price, market_cap, change_24h)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            price = VALUES(price),
            market_cap = VALUES(market_cap),
            change_24h = VALUES(change_24h)
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssddd", $name, $symbol, $price, $market_cap, $change_24h);
    $stmt->execute();
}

echo "✔ Lấy dữ liệu thành công!";
