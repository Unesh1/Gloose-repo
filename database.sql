CREATE DATABASE IF NOT EXISTS gloose_db;
USE gloose_db;

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    service VARCHAR(50) NOT NULL,
    appointment_date DATETIME NOT NULL,
    transaction_id VARCHAR(100),
    payment_status VARCHAR(20) DEFAULT 'Pending',
    amount INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
