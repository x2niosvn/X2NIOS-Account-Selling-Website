-- Bảng cấu hình API nạp tiền (1 dòng duy nhất)
CREATE TABLE IF NOT EXISTS topup_settings (
    id INT PRIMARY KEY DEFAULT 1,
    account_number VARCHAR(20) NOT NULL DEFAULT '',
    bank_password VARCHAR(255) NOT NULL DEFAULT '',
    api_token VARCHAR(255) NOT NULL DEFAULT '',
    bank_code VARCHAR(10) DEFAULT 'MB' COMMENT 'Mã ngân hàng VietQR: MB, VCB, TCB...',
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CHECK (id = 1)
) ENGINE=InnoDB;
INSERT IGNORE INTO topup_settings (id, account_number, bank_password, api_token) VALUES (1, '', '', '');

-- Mã chờ nạp (user tạo mã khi vào trang nạp tiền)
CREATE TABLE IF NOT EXISTS topup_pending (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    add_info VARCHAR(50) NOT NULL COMMENT 'Mã random để check trong description',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_add_info (add_info),
    INDEX idx_expires (expires_at)
) ENGINE=InnoDB;

-- Lịch sử giao dịch đã cộng tiền (tránh cộng 2 lần)
CREATE TABLE IF NOT EXISTS topup_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    transaction_id VARCHAR(50) NOT NULL UNIQUE COMMENT 'transactionID từ API',
    amount DECIMAL(12,2) NOT NULL,
    add_info VARCHAR(50) NOT NULL,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uk_transaction_id (transaction_id),
    INDEX idx_user (user_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;
