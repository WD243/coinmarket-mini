
CREATE DATABASE IF NOT EXISTS coinmarket;
USE coinmarket;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS watchlist;
DROP TABLE IF EXISTS coins;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user', 
    status TINYINT DEFAULT 1,        
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password, role, status) VALUES 
('admin', 'admin123', 'admin', 1),  
('user1', 'user123', 'user', 1),    
('user2', 'pass234', 'user', 1),
('user3', 'mypassword', 'user', 1),
('user4', 'abc123', 'user', 1),
('user5', 'qwerty', 'user', 1);


CREATE TABLE coins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    symbol VARCHAR(20) UNIQUE,
    price DOUBLE DEFAULT 0,
    market_cap DOUBLE DEFAULT 0,
    fdv DOUBLE DEFAULT 0,             
    vol_24h DOUBLE DEFAULT 0,        
    circulating_supply DOUBLE DEFAULT 0,
    total_supply DOUBLE DEFAULT 0,
    max_supply DOUBLE DEFAULT 0,
    ath DOUBLE DEFAULT 0,            
    atl DOUBLE DEFAULT 0,             
    change_1h DOUBLE DEFAULT 0,
    change_24h DOUBLE DEFAULT 0,
    change_7d DOUBLE DEFAULT 0,
    change_14d DOUBLE DEFAULT 0,
    change_30d DOUBLE DEFAULT 0,
    change_1y DOUBLE DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE watchlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    coin_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (coin_id) REFERENCES coins(id) ON DELETE CASCADE,
    
    UNIQUE(user_id, coin_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;