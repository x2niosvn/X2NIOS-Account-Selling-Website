<?php
/**
 * EmailTemplate Model - Mẫu email thông báo
 */

require_once ROOT_PATH . '/core/Model.php';

class EmailTemplate extends Model
{
    protected string $table = 'email_templates';

    /**
     * Lấy template theo key
     */
    public function getByKey(string $key): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE template_key = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$key]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Simple render thay thế biến {{var}}
     */
    public function renderBody(string $body, array $vars): string
    {
        $search = [];
        $replace = [];
        foreach ($vars as $k => $v) {
            $search[] = '{{' . $k . '}}';
            $replace[] = (string)$v;
        }
        return str_replace($search, $replace, $body);
    }
}

