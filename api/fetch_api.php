<?php
include '../includes/db.php';

// URL API lấy Full dữ liệu (Sparkline false, có price change %)
$url = "https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd&order=market_cap_desc&per_page=50&page=1&sparkline=false&price_change_percentage=1h,24h,7d,14d,30d,1y";

$opts = [
    "http" => ["method" => "GET", "header" => "User-Agent: PHP_CoinMarket_Student_Project"],
    "ssl" => ["verify_peer" => false, "verify_peer_name" => false]
];
$context = stream_context_create($opts);

$json = file_get_contents($url, false, $context);
if ($json === FALSE) die("❌ Lỗi kết nối API CoinGecko. Hãy thử lại sau vài giây.");

$data = json_decode($json, true);

foreach ($data as $coin) {
    // 1. Lấy dữ liệu cơ bản
    $name = $coin['name'];
    $symbol = strtoupper($coin['symbol']);
    $price = $coin['current_price'] ?? 0;
    $market_cap = $coin['market_cap'] ?? 0;
    $fdv = $coin['fully_diluted_valuation'] ?? 0;
    $vol_24h = $coin['total_volume'] ?? 0;
    
    // 2. Supply
    $circulating = $coin['circulating_supply'] ?? 0;
    $total_supply = $coin['total_supply'] ?? 0;
    $max_supply = $coin['max_supply'] ?? 0;
    
    // 3. ATH/ATL
    $ath = $coin['ath'] ?? 0;
    $atl = $coin['atl'] ?? 0;

    // 4. Biến động giá
    $c1h  = $coin['price_change_percentage_1h_in_currency'] ?? 0;
    $c24h = $coin['price_change_percentage_24h_in_currency'] ?? 0;
    $c7d  = $coin['price_change_percentage_7d_in_currency'] ?? 0;
    $c14d = $coin['price_change_percentage_14d_in_currency'] ?? 0;
    $c30d = $coin['price_change_percentage_30d_in_currency'] ?? 0;
    $c1y  = $coin['price_change_percentage_1y_in_currency'] ?? 0;

    // 5. Query Insert/Update
    $sql = "INSERT INTO coins (
                name, symbol, price, market_cap, fdv, vol_24h,
                circulating_supply, total_supply, max_supply,
                ath, atl,
                change_1h, change_24h, change_7d, change_14d, change_30d, change_1y
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
            ON DUPLICATE KEY UPDATE 
                price=VALUES(price), market_cap=VALUES(market_cap), fdv=VALUES(fdv), vol_24h=VALUES(vol_24h),
                circulating_supply=VALUES(circulating_supply), total_supply=VALUES(total_supply), max_supply=VALUES(max_supply),
                ath=VALUES(ath), atl=VALUES(atl),
                change_1h=VALUES(change_1h), change_24h=VALUES(change_24h), change_7d=VALUES(change_7d),
                change_14d=VALUES(change_14d), change_30d=VALUES(change_30d), change_1y=VALUES(change_1y)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssddddddddddddddd", 
        $name, $symbol, $price, $market_cap, $fdv, $vol_24h,
        $circulating, $total_supply, $max_supply,
        $ath, $atl,
        $c1h, $c24h, $c7d, $c14d, $c30d, $c1y
    );
    $stmt->execute();
}

echo "<h1>✔ update API data successfully</h1><a href='../pages/index.php'>Back to MiniCoinMarket</a>";
?>
