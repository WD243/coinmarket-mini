<?php
include '../includes/db.php';
include '../includes/header.php';

/* ========= SEARCH ========= */
$q = $_GET['q'] ?? '';

/* ========= SORT ========= */
$sort = $_GET['sort'] ?? 'market_cap';
$allow = ['price','market_cap','change_24h'];
if (!in_array($sort, $allow)) {
    $sort = 'market_cap';
}

/* ========= PAGINATION ========= */
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

/* ========= SQL ========= */
$sql = "
    SELECT *
    FROM coins
    WHERE name LIKE ? OR symbol LIKE ?
    ORDER BY $sort DESC
    LIMIT ? OFFSET ?
";

$stmt = $conn->prepare($sql);
$search = "%$q%";
$stmt->bind_param("ssii", $search, $search, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

/* ========= TOTAL ========= */
$countSql = "SELECT COUNT(*) AS total FROM coins WHERE name LIKE ? OR symbol LIKE ?";
$countStmt = $conn->prepare($countSql);
$countStmt->bind_param("ss", $search, $search);
$countStmt->execute();
$totalRow = $countStmt->get_result()->fetch_assoc()['total'];
$totalPage = ceil($totalRow / $limit);
?>

<div class="container" style="padding-bottom:50px;">
    
    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
        <h2 class="title" style="color:#fff; margin:0;">Today's Cryptocurrency Prices</h2>
        <p style="font-size:12px; color:#8892b0; margin:0;">
            Last updated: <span id="last-update" style="color:#64ffda">--</span>
        </p>
    </div>

    <div style="display:flex; justify-content:space-between; margin: 20px 0;">
        <form class="search-box" method="GET">
            <input type="text" name="q" placeholder="Search coin..." 
                   value="<?= htmlspecialchars($q) ?>"
                   style="padding:10px; border-radius:5px; border:1px solid #233554; background:#112240; color:#fff;">
        </form>

        <div class="sort" style="color:#8892b0;">
            Sort by:
            <a href="?sort=market_cap&q=<?= urlencode($q) ?>" style="margin-left:5px; color:<?= $sort=='market_cap'?'#64ffda':'inherit' ?>">Market Cap</a> | 
            <a href="?sort=price&q=<?= urlencode($q) ?>" style="margin-left:5px; color:<?= $sort=='price'?'#64ffda':'inherit' ?>">Price</a> | 
            <a href="?sort=change_24h&q=<?= urlencode($q) ?>" style="margin-left:5px; color:<?= $sort=='change_24h'?'#64ffda':'inherit' ?>">24h</a>
        </div>
    </div>

    <table class="coin-table">
        <thead>
        <tr>
            <th class="col-rank">#</th>
            <th class="col-coin">Coin</th>
            <th class="col-price">Price</th>
            <th class="col-change">24h</th>
            <th class="col-marketcap">Market Cap</th>
        </tr>
        </thead>

        <tbody id="coin-body">
        <?php
        $i = $offset + 1;
        while ($row = $result->fetch_assoc()):
            // SỬA LỖI 1: Đổi class 'up'/'down' thành 'text-up'/'text-down' cho khớp CSS
            $changeClass = $row['change_24h'] >= 0 ? 'text-up' : 'text-down';
        ?>
       <tr data-id="<?= $row['id'] ?>" data-symbol="<?= strtolower($row['symbol']) ?>usdt">
            <td class="col-rank" style="color:#8892b0;"><?= $i++ ?></td>

            <td class="col-coin">
                <a href="coin_detail.php?id=<?= $row['id'] ?>" class="coin-link" style="display:flex; align-items:center;">
                    <strong style="color:#fff; font-size:16px;"><?= htmlspecialchars($row['name']) ?></strong>
                    <span style="color:#8892b0; margin-left:8px; font-size:12px;"><?= strtoupper($row['symbol']) ?></span>
                </a>
            </td>

            <td class="col-price" style="font-weight:bold;">
                $<?= number_format($row['price'], 2) ?>
            </td>

            <td class="col-change <?= $changeClass ?>">
                <?= number_format($row['change_24h'], 2) ?>%
            </td>

            <td class="col-marketcap">
                $<?= number_format($row['market_cap']) ?>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <div class="pagination" style="margin-top:20px; text-align:center;">
        <?php for ($i = 1; $i <= $totalPage; $i++): ?>
            <a href="?page=<?= $i ?>&q=<?= urlencode($q) ?>&sort=<?= $sort ?>"
               style="padding:5px 10px; margin:0 2px; border:1px solid #233554; border-radius:3px; color: <?= $i == $page ? '#0a192f' : '#8892b0' ?>; background: <?= $i == $page ? '#64ffda' : 'transparent' ?>;">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

</div>

<script>
function startRealtimeClock() {
    function updateTime() {
        const now = new Date();
        // Hiển thị giờ:phút:giây (Ví dụ: 10:05:30 AM)
        document.getElementById("last-update").innerText = now.toLocaleTimeString();
    }
    
    updateTime(); // Chạy ngay lập tức để không bị hiện "--"
    setInterval(updateTime, 1000); // Lặp lại mỗi 1 giây
}

function connectWebSocket() {
    let symbols = [];
    document.querySelectorAll("tr[data-symbol]").forEach(row => {
        let sym = row.dataset.symbol; 
        symbols.push(sym + "@trade"); 
    });

    if (symbols.length === 0) return;

    let streamName = symbols.join("/");
    let socket = new WebSocket("wss://stream.binance.com:9443/ws/" + streamName);

    socket.onmessage = function(event) {
        let data = JSON.parse(event.data);
        let symbol = data.s.toLowerCase(); 
        let price = parseFloat(data.p);

        let row = document.querySelector(`tr[data-symbol='${symbol}']`);
        if (row) {
            let priceCell = row.querySelector(".col-price");
            let oldPrice = parseFloat(priceCell.innerText.replace(/[$,]/g, ''));
            
            priceCell.innerHTML = "$" + price.toLocaleString(undefined, {minimumFractionDigits: 2});
            
            if (price > oldPrice) {
                priceCell.style.color = "#00c853";
                setTimeout(() => priceCell.style.color = "", 500);
            } else if (price < oldPrice) {
                priceCell.style.color = "#ff3d00";
                setTimeout(() => priceCell.style.color = "", 500);
            }
        }
    };
    
    console.log("⚡ Connected to Binance WebSocket");
}

function fetchNewDataFromCoinGecko() {
    console.log("🔄 Syncing DB...");
    fetch("../api/fetch_api.php").catch(err => console.error(err));
}

startRealtimeClock();       
connectWebSocket();         
setInterval(fetchNewDataFromCoinGecko, 60000); 
</script>
<?php include '../includes/footer.php'; ?>