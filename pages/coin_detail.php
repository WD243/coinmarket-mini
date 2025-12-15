<?php
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM coins WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$coin = $stmt->get_result()->fetch_assoc();

if (!$coin) {
    echo "<p>Coin not found</p>";
    include __DIR__ . '/../includes/footer.php';
    exit;
}

$changeClass = $coin['change_24h'] >= 0 ? 'up' : 'down';
?>

<div class="coin-detail">

    <!-- TOP INFO -->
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

    <!-- STATS -->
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

    <!-- CHART -->
    <div class="chart-box">
        <h3>Price Chart (24h)</h3>
        <div class="chart-placeholder">
            Chart will be here
        </div>
    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
