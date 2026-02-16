-- Bảng cài đặt thông tin web (1 dòng duy nhất)
CREATE TABLE IF NOT EXISTS site_settings (
    id INT PRIMARY KEY DEFAULT 1,
    site_title VARCHAR(100) NOT NULL DEFAULT 'X2NIOS' COMMENT 'Title trang web',
    site_description TEXT COMMENT 'Meta description SEO',
    site_keywords VARCHAR(255) DEFAULT '' COMMENT 'Meta keywords SEO',
    home_title VARCHAR(200) NOT NULL DEFAULT 'Mua tài khoản giá rẻ' COMMENT 'Tiêu đề hero trang chủ',
    home_subtitle VARCHAR(500) DEFAULT 'Netflix, Spotify, Game và nhiều tài khoản khác với giá ưu đãi' COMMENT 'Mô tả phụ trang chủ',
    social_facebook VARCHAR(255) DEFAULT '',
    social_telegram VARCHAR(255) DEFAULT '',
    social_zalo VARCHAR(255) DEFAULT '',
    social_discord VARCHAR(255) DEFAULT '',
    social_twitter VARCHAR(255) DEFAULT '',
    social_youtube VARCHAR(255) DEFAULT '',
    social_tiktok VARCHAR(255) DEFAULT '',
    footer_text VARCHAR(500) DEFAULT '' COMMENT 'Nội dung footer',
    logo_url VARCHAR(500) DEFAULT '' COMMENT 'URL logo header',
    favicon_url VARCHAR(500) DEFAULT '' COMMENT 'URL favicon',
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CHECK (id = 1)
) ENGINE=InnoDB;
INSERT IGNORE INTO site_settings (id, site_title, home_title, home_subtitle) 
VALUES (1, 'X2NIOS', 'Mua tài khoản giá rẻ', 'Netflix, Spotify, Game và nhiều tài khoản khác với giá ưu đãi');
