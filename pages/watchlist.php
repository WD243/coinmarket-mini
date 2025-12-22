<?php
// pages/watchlist.php
include '../includes/db.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<div class='container' style='padding-top:50px; text-align:center;'>";
    echo "<h2 style='color:#fff;'>Please login to view your Watchlist</h2>"; // Đã sửa: Vui lòng đăng nhập...
    echo "<a href='../auth/login.php' style='color:#64ffda; text-decoration:underline; font-size:18px;'>Go to Login page</a>"; // Đã sửa: Đến trang đăng nhập
    echo "</div>";
    include '../includes/footer.php';
    exit;
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách coin user đang theo dõi
$sql = "
    SELECT c.* FROM coins c
    JOIN watchlist w ON c.id = w.coin_id
    WHERE w.user_id = ?
    ORDER BY w.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container" style="padding-bottom: 50px;">
    <h1 style="margin-top: 30px; margin-bottom: 20px; color: #fff;">My Watchlist ⭐</h1>

    <?php if ($result->num_rows == 0): ?>
        <div style="text-align:center; margin-top:50px; color:#8892b0;">
            <h3>Your Watchlist is empty</h3>
<p>Go to the homepage and add your favorite coins!</p>
<a href="index.php" style="color:#64ffda; font-weight:bold; margin-top:20px; display:inline-block;">Back to Homepage</a>
        </div>
    <?php else: ?>
        <table class="coin-table">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Coin</th>
                    <th>Price</th>
                    <th>24h %</th>
                    <th>Market Cap</th>
                    <th style="text-align:center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $rank = 1;
                while ($row = $result->fetch_assoc()): 
                    // Xác định màu sắc cho biến động giá
                    $changeClass = $row['change_24h'] >= 0 ? 'text-up' : 'text-down';
                ?>
                <tr id="row-<?= $row['id'] ?>">
                    <td><?= $rank++ ?></td>
                    
                    <td>
                        <a href="coin_detail.php?id=<?= $row['id'] ?>" style="font-weight:bold; display:flex; align-items:center;">
                            <span><?= htmlspecialchars($row['name']) ?></span>
                            <span style="color:#8892b0; margin-left:8px; font-size:14px;"><?= strtoupper($row['symbol']) ?></span>
                        </a>
                    </td>

                    <td style="font-weight:bold;">
                        $<?= number_format($row['price'], 2) ?>
                    </td>

                    <td class="<?= $changeClass ?>">
                        <?= number_format($row['change_24h'], 2) ?>%
                    </td>

                    <td>
                        $<?= number_format($row['market_cap']) ?>
                    </td>

                    <td style="text-align:center;">
                        <button onclick="removeFromWatchlist(<?= $row['id'] ?>)" 
                                style="background:transparent; border:1px solid #ff3d00; color:#ff3d00; padding:5px 10px; border-radius:5px; cursor:pointer; font-size:12px;">
                            Remove ❌
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script>
// Hàm xóa coin khỏi watchlist ngay tại trang Watchlist
function removeFromWatchlist(coinId) {
if (!confirm('Are you sure you want to remove this coin?')) return;
    let formData = new FormData();
    formData.append('coin_id', coinId);

    fetch('../api/toggle_watchlist.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success' && data.action === 'removed') {
            let row = document.getElementById('row-' + coinId);
            if (row) {
                row.style.opacity = '0';
                setTimeout(() => row.remove(), 300); 
            }
            
            if (document.querySelectorAll('tbody tr').length <= 1) {
                setTimeout(() => location.reload(), 300);
            }
        } else {
            alert(data.message || 'Có lỗi xảy ra');
        }
    })
    .catch(err => console.error(err));
}
</script>

<?php include '../includes/footer.php'; ?>