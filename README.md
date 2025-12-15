# Mini CoinMarket PHP

CREATE DATABASE coinmarket;

CREATE TABLE coins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    coin_id VARCHAR(50) UNIQUE,
    name VARCHAR(100),
    symbol VARCHAR(20),
    price DECIMAL(18,8),
    market_cap BIGINT,
    change_24h DECIMAL(10,2),
    updated_at DATETIME
);
