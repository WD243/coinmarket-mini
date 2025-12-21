<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini CoinMarket</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="header">
    <div class="header-container">

        <div class="header-left">
            <a href="index.php" class="logo" style="text-decoration: none; color: inherit;">🪙 MiniCoinMarket</a>

            <nav class="nav">
                <a href="index.php">Cryptocurrencies</a>
                
                <a href="watchlist.php">Watchlist</a>
            </nav>
        </div>

        <div class="header-right">
            <span class="market-status">● Market Open</span>

            <?php if(isset($_SESSION['username'])): ?>
                <span style="margin-left: 10px; font-size: 14px; opacity: 0.8;">| <?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="../auth/logout.php" style="margin-left: 10px; font-size: 14px; color: #ff6b6b; text-decoration: none;">Logout</a>
            <?php else: ?>
                <a href="../auth/login.php" style="margin-left: 10px; font-size: 14px; color: inherit; text-decoration: none;">Login</a>
            <?php endif; ?>
        </div>

    </div>
</header>

<div class="container">