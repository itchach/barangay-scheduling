<?php
abstract class Controller {
    protected Session $session;

    public function __construct() {
        $this->session = Session::getInstance();
    }

    protected function view(string $path, array $data = []): void {
        extract($data);
        $viewFile = APP_PATH . '/views/' . str_replace('.', '/', $path) . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(404);
            die("View not found: {$viewFile}");
        }
        require $viewFile;
    }

    protected function redirect(string $url): void {
        header("Location: " . BASE_URL . $url);
        exit;
    }

    protected function json(mixed $data, int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function isPost(): bool {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function isAjax(): bool {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    protected function requireAuth(): void {
        if (!$this->session->isLoggedIn()) {
            $this->redirect('/auth/login');
        }
    }

    protected function requireAdmin(): void {
        $this->requireAuth();
        $role = $this->session->get('role');
        if (!in_array($role, ['admin', 'staff'])) {
            $this->redirect('/dashboard');
        }
    }

    protected function input(string $key, mixed $default = null): mixed {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function sanitize(string $value): string {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    protected function flash(string $type, string $message): void {
        $this->session->flash($type, $message);
    }
}
