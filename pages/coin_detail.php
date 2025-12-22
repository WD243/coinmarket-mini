<?php
include '../includes/db.php';
include '../includes/header.php';

$id = intval($_GET['id'] ?? 0);
$sql = "SELECT * FROM coins WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$coin = $stmt->get_result()->fetch_assoc();

if (!$coin) die("<div class='container'><h2>Coin not found</h2></div>");

// Tính toán
$vol_cap_ratio = ($coin['market_cap'] > 0) ? ($coin['vol_24h'] / $coin['market_cap']) : 0;
$tvSymbol = "BINANCE:" . strtoupper($coin['symbol']) . "USDT";
function cls($val) { return $val >= 0 ? 'text-up' : 'text-down'; }
?>

<div class="detail-container">
    <div class="detail-header">
        <div>
            <h1 style="display:inline-block; margin:0;"><?= htmlspecialchars($coin['name']) ?></h1>
            <span style="color:#8892b0; font-size:20px; margin-left:10px;">(<?= strtoupper($coin['symbol']) ?>)</span>
          <h2 id="detail-price" class="main-price" style="margin:5px 0 0 0;">$<?= number_format($coin['price'], 2) ?></h2>
        </div>
        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
                <button onclick="toggleWatchlist(<?= $coin['id'] ?>)" class="btn-watch">⭐ Add to Watchlist</button>
            <?php endif; ?>
        </div>
    </div>

    <div class="chart-box">
        <div id="tradingview_chart" style="height:500px"></div>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <h3>Market Data</h3>
            <ul class="data-list">
                <li><span>Market Cap</span><strong>$<?= number_format($coin['market_cap']) ?></strong></li>
                <li><span>Fully Diluted (FDV)</span><strong>$<?= number_format($coin['fdv']) ?></strong></li>
                <li><span>24h Vol</span><strong>$<?= number_format($coin['vol_24h']) ?></strong></li>
                <li><span>Vol/Market Cap</span><strong><?= number_format($vol_cap_ratio, 4) ?></strong></li>
            </ul>
        </div>

        <div class="info-card">
            <h3>Supply Information</h3>
            <ul class="data-list">
                <li><span>Circulating Supply</span><strong><?= number_format($coin['circulating_supply']) ?></strong></li>
                <li><span>Total Supply</span><strong><?= number_format($coin['total_supply']) ?></strong></li>
                <li><span>Max Supply</span><strong><?= $coin['max_supply'] > 0 ? number_format($coin['max_supply']) : '∞' ?></strong></li>
            </ul>
            <?php if($coin['max_supply'] > 0): ?>
                <div class="supply-bar"><div class="fill" style="width: <?= ($coin['circulating_supply']/$coin['max_supply'])*100 ?>%"></div></div>
                <small><?= number_format(($coin['circulating_supply']/$coin['max_supply'])*100, 1) ?>% minted</small>
            <?php endif; ?>
        </div>

        <div class="info-card">
            <h3>Historical Price</h3>
            <ul class="data-list">
                <li><span>ATH</span><strong>$<?= number_format($coin['ath'], 2) ?></strong></li>
                <li><span>ATL</span><strong>$<?= number_format($coin['atl'], 2) ?></strong></li>
                <li><span>From ATH</span><strong class="<?= cls($coin['price'] - $coin['ath']) ?>"><?= number_format((($coin['price'] - $coin['ath'])/$coin['ath'])*100, 2) ?>%</strong></li>
            </ul>
        </div>
    </div>

    <div class="performance-section">
        <h3>Price Performance</h3>
        <table class="perf-table">
            <thead>
                <tr><th>1h</th><th>24h</th><th>7d</th><th>14d</th><th>30d</th><th>1y</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td class="<?= cls($coin['change_1h']) ?>"><?= number_format($coin['change_1h'], 2) ?>%</td>
                    <td class="<?= cls($coin['change_24h']) ?>"><?= number_format($coin['change_24h'], 2) ?>%</td>
                    <td class="<?= cls($coin['change_7d']) ?>"><?= number_format($coin['change_7d'], 2) ?>%</td>
                    <td class="<?= cls($coin['change_14d']) ?>"><?= number_format($coin['change_14d'], 2) ?>%</td>
                    <td class="<?= cls($coin['change_30d']) ?>"><?= number_format($coin['change_30d'], 2) ?>%</td>
                    <td class="<?= cls($coin['change_1y']) ?>"><?= number_format($coin['change_1y'], 2) ?>%</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script type="text/javascript" src="https://s3.tradingview.com/tv.js"></script>
<script>
new TradingView.widget({
    "width": "100%", "height": 500, "symbol": "<?= $tvSymbol ?>",
    "interval": "D", "timezone": "Asia/Ho_Chi_Minh", "theme": "dark", "style": "1",
    "locale": "en", "toolbar_bg": "#f1f3f6", "enable_publishing": false,
    "allow_symbol_change": true, "container_id": "tradingview_chart", "backgroundColor": "#112240"
});

function toggleWatchlist(id) {
    let fd = new FormData(); fd.append('coin_id', id);
    fetch('../api/toggle_watchlist.php', {method:'POST', body:fd})
    .then(r=>r.json()).then(d=>alert(d.status==='success' ? (d.action==='added'?'Added to your watchlist!':'Removed from your watchlist!') : d.message));
}
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const rawSymbol = "<?= strtolower($coin['symbol']) ?>";
    const pair = rawSymbol + "usdt"; // Ghép thêm usdt để khớp với Binance

    const socket = new WebSocket("wss://stream.binance.com:9443/ws/" + pair + "@trade");

    const priceElement = document.getElementById("detail-price");
    let currentPrice = parseFloat("<?= $coin['price'] ?>"); // Giá gốc ban đầu

    socket.onmessage = function(event) {
        let data = JSON.parse(event.data);
        let newPrice = parseFloat(data.p); // Giá mới từ Binance

        priceElement.innerText = "$" + newPrice.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});

        if (newPrice > currentPrice) {
            priceElement.style.color = "#00c853"; // Xanh
        } else if (newPrice < currentPrice) {
            priceElement.style.color = "#ff3d00"; // Đỏ
        }

        setTimeout(() => {
            priceElement.style.color = "#ffffff"; 
        }, 500);

        currentPrice = newPrice;
    };
});
</script>

<?php include '../includes/footer.php'; ?>