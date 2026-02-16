<?php
/**
 * Base Controller
 * Các controller khác kế thừa từ class này
 */

class Controller
{
    protected PDO $db;
    protected array $user = [];

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->loadUser();
    }

    protected function loadUser(): void
    {
        if (isset($_SESSION['user_id'])) {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ? AND status = ?");
            $stmt->execute([$_SESSION['user_id'], STATUS_ACTIVE]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user) {
                $this->user = $user;
            }
        }
    }

    protected function view(string $view, array $data = []): void
    {
        $data['user'] = $data['user'] ?? $this->user;
        extract($data);
        $viewFile = ROOT_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            throw new Exception("View not found: {$view}");
        }
    }

    protected function redirect(string $url, int $statusCode = 302): void
    {
        header("Location: {$url}", true, $statusCode);
        exit;
    }

    protected function json(array $data): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function requireLogin(): void
    {
        if (empty($this->user)) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Vui lòng đăng nhập']);
            }
            $this->redirect(url('login'));
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireLogin();
        if ((int)$this->user['role'] < ROLE_ADMIN) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Không có quyền truy cập']);
            }
            $this->redirect(url());
        }
    }

    /** Support hoặc Admin mới vào được khu vực support */
    protected function requireSupport(): void
    {
        $this->requireLogin();
        if ((int)$this->user['role'] < ROLE_SUPPORT) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Không có quyền truy cập']);
            }
            $this->redirect(url());
        }
    }

    protected function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) 
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function validateCsrf(?string $token): bool
    {
        return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
    }
}
