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
$countSql = "
    SELECT COUNT(*) AS total
    FROM coins
    WHERE name LIKE ? OR symbol LIKE ?
";
$countStmt = $conn->prepare($countSql);
$countStmt->bind_param("ss", $search, $search);
$countStmt->execute();
$totalRow = $countStmt->get_result()->fetch_assoc()['total'];
$totalPage = ceil($totalRow / $limit);

?>

<h2 class="title">Today's Cryptocurrency Prices</h2>

<!-- SEARCH -->
<form class="search-box" method="GET">
    <input type="text" name="q" placeholder="Search coin..."
           value="<?= htmlspecialchars($q) ?>">
</form>

<!-- SORT -->
<div class="sort">
    Sort by:
    <a href="?sort=market_cap&q=<?= urlencode($q) ?>">Market Cap</a>
    <a href="?sort=price&q=<?= urlencode($q) ?>">Price</a>
    <a href="?sort=change_24h&q=<?= urlencode($q) ?>">24h</a>
</div>


<p style="font-size:12px; color:#666; margin-bottom:6px">
    Last updated: <span id="last-update">--</span>
</p>

<!-- TABLE -->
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
    $changeClass = $row['change_24h'] >= 0 ? 'up' : 'down';
?>
<tr>
    <td class="col-rank"><?= $i++ ?></td>

    <td class="col-coin">
        <a href="coin_detail.php?id=<?= $row['id'] ?>" class="coin-link">
            <strong><?= htmlspecialchars($row['name']) ?></strong>
        </a><br>
        <small><?= strtoupper($row['symbol']) ?></small>
    </td>

    <td class="col-price">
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


<!-- PAGINATION -->
<div class="pagination">
<?php for ($i = 1; $i <= $totalPage; $i++): ?>
    <a href="?page=<?= $i ?>&q=<?= urlencode($q) ?>&sort=<?= $sort ?>"
       class="<?= $i == $page ? 'active' : '' ?>">
       <?= $i ?>
    </a>
<?php endfor; ?>
</div>

<!-- AJAX AUTO UPDATE -->
<script>
function updateCoins() {
    fetch("../api/get_coins.php")
        .then(res => res.json())
        .then(data => {

            document.querySelectorAll("tr[data-id]").forEach(row => {
                let id = row.dataset.id;
                if (!data[id]) return;

                let price = parseFloat(data[id].price);
                let change = parseFloat(data[id].change_24h);
                let marketcap = parseFloat(data[id].market_cap);

                row.querySelector(".price").innerHTML =
                    "$" + price.toLocaleString(undefined, {minimumFractionDigits: 2});

                let changeCell = row.querySelector(".change");
                changeCell.innerHTML = change.toFixed(2) + "%";
                changeCell.className = "change " + (change >= 0 ? "up" : "down");

                row.querySelector(".marketcap").innerHTML =
                    "$" + marketcap.toLocaleString();
            });

            document.getElementById("last-update").innerText =
                new Date().toLocaleTimeString();
        });
}


// auto refresh mỗi 5 giây
setInterval(updateCoins, 5000);
</script>

<?php include '../includes/footer.php'; ?>
