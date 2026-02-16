<?php
/**
 * SiteSettings Model - Cài đặt thông tin web
 */

require_once ROOT_PATH . '/core/Model.php';

class SiteSettings extends Model
{
    protected string $table = 'site_settings';

    public function get(): ?array
    {
        $row = $this->findById(1);
        return $row ?: null;
    }

    public function save(array $data): bool
    {
        $defaults = [
            'site_title' => 'X2NIOS',
            'site_description' => '',
            'site_keywords' => '',
            'home_title' => 'Mua tài khoản giá rẻ',
            'home_subtitle' => 'Netflix, Spotify, Game và nhiều tài khoản khác với giá ưu đãi',
            'social_facebook' => '',
            'social_telegram' => '',
            'social_zalo' => '',
            'social_discord' => '',
            'social_twitter' => '',
            'social_youtube' => '',
            'social_tiktok' => '',
            'logo_url' => '',
            'favicon_url' => '',
            'banner_enabled' => 0,
            'banner_left_type' => 'image',
            'banner_left_image_url' => '',
            'banner_left_link' => '',
            'banner_left_html' => '',
            'banner_right_type' => 'image',
            'banner_right_image_url' => '',
            'banner_right_link' => '',
            'banner_right_html' => '',
            'announcement_enabled' => 0,
            'announcement_content' => '',
            'low_stock_threshold' => 2,
            'discord_webhook_url' => '',
            'cron_stock_token' => '',
            'cron_topup_secret' => '',
            'cron_support_token' => '',
            'ticket_auto_close_days' => 1,
            'cron_support_notify_token' => '',
        ];
        $data = array_merge($defaults, $data);
        $clean = [];
        foreach ($defaults as $k => $v) {
            $val = $data[$k] ?? '';
            $clean[$k] = is_string($val) ? trim($val) : $val;
        }
        $exists = $this->get();
        if ($exists) {
            return $this->update(1, $clean);
        }
        $this->insert(array_merge($clean, ['id' => 1]));
        return true;
    }

    /**
     * Chỉ cập nhật các cột liên quan cron (dùng cho trang Cài đặt Cron)
     */
    public function updateCron(array $data): bool
    {
        $allowed = [
            'low_stock_threshold',
            'discord_webhook_url',
            'cron_stock_token',
            'cron_topup_secret',
            'cron_support_token',
            'ticket_auto_close_days',
            'cron_support_notify_token',
        ];
        $set = [];
        $params = [];
        foreach ($allowed as $k) {
            if (!array_key_exists($k, $data)) continue;
            $v = $data[$k];
            $set[] = "`{$k}` = ?";
            $params[] = is_int($v) ? $v : trim((string) $v);
        }
        if (empty($set)) return true;
        $params[] = 1;
        $sql = "UPDATE {$this->table} SET " . implode(', ', $set) . " WHERE id = ?";
        return $this->db->prepare($sql)->execute($params);
    }
}
