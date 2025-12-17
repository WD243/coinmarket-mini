<?php
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM coins WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$coin = $stmt->get_result()->fetch_assoc();

if (!$coin) {
    echo "<p style='padding:20px'>Coin not found</p>";
    include __DIR__ . '/../includes/footer.php';
    exit;
}

$changeClass = $coin['change_24h'] >= 0 ? 'up' : 'down';
?>

<div class="coin-detail">

    <!-- ===== COIN HEADER ===== -->
    <div class="coin-header">
        <div class="coin-name">
            <h2>
                <?= htmlspecialchars($coin['name']) ?>
                <span><?= strtoupper($coin['symbol']) ?></span>
            </h2>
            <p class="rank">Rank #<?= $coin['id'] ?></p>
        </div>

        <div class="coin-price">
            <div class="price-main">
                $<?= number_format($coin['price'], 2) ?>
            </div>
            <div class="price-change <?= $changeClass ?>">
                <?= number_format($coin['change_24h'], 2) ?>%
            </div>
        </div>
    </div>

    <!-- ===== STATS ===== -->
    <div class="coin-stats">
        <div class="stat-card">
            <span>Market Cap</span>
            <strong>$<?= number_format($coin['market_cap']) ?></strong>
        </div>

        <div class="stat-card">
            <span>24h Change</span>
            <strong class="<?= $changeClass ?>">
                <?= number_format($coin['change_24h'], 2) ?>%
            </strong>
        </div>

        <div class="stat-card">
            <span>Symbol</span>
            <strong><?= strtoupper($coin['symbol']) ?></strong>
        </div>
    </div>

    <!-- ===== CHART ===== -->
    <div class="chart-box">
        <div class="chart-header">
            <h3>Price Chart</h3>
            <div class="chart-buttons">
                <button onclick="loadChart(1, this)">24h</button>
                <button onclick="loadChart(30, this)" class="active">1 Month</button>
                <button onclick="loadChart(365, this)">1 Year</button>
            </div>
        </div>

        <canvas id="priceChart" height="100"></canvas>

        <p class="last-update">
            Last update: <span id="chart-update">--:--</span>
        </p>
    </div>
</div>

<!-- ===== CHART.JS ===== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const coinId = "<?= $coin['coin_id'] ?>";
let chart;

function loadChart(days, btn) {
    fetch(`../api/get_coin_chart.php?coin_id=${coinId}&days=${days}`)
        .then(res => res.json())
        .then(data => {

            const prices = data.prices.map(p => p[1]);
            const labels = data.prices.map(p => {
                const d = new Date(p[0]);
                if (days === 1) return d.getHours() + ":00";
                if (days <= 30) return d.getDate() + "/" + (d.getMonth()+1);
                return (d.getMonth()+1) + "/" + d.getFullYear();
            });

            if (chart) chart.destroy();

            chart = new Chart(document.getElementById('priceChart'), {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        data: prices,
                        borderWidth: 2,
                        tension: 0.35,
                        fill: false,
                        borderColor: "#3861fb"
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    }
                }
            });

            document.getElementById("chart-update").innerText =
                new Date().toLocaleTimeString();

            document.querySelectorAll(".chart-buttons button")
                .forEach(b => b.classList.remove("active"));
            btn.classList.add("active");
        });
}

// load mặc định 1 tháng
loadChart(30, document.querySelector(".chart-buttons button.active"));
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
