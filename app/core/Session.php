<?php
class Session {
    private static ?Session $instance = null;

    private function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_set_cookie_params([
                'lifetime' => SESSION_LIFETIME,
                'path'     => '/',
                'secure'   => false,
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
            session_start();
        }
    }

    public static function getInstance(): Session {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function set(string $key, mixed $value): void {
        $_SESSION[$key] = $value;
    }

    public function get(string $key, mixed $default = null): mixed {
        return $_SESSION[$key] ?? $default;
    }

    public function has(string $key): bool {
        return isset($_SESSION[$key]);
    }

    public function remove(string $key): void {
        unset($_SESSION[$key]);
    }

    public function destroy(): void {
        session_unset();
        session_destroy();
    }

    public function isLoggedIn(): bool {
        return $this->has('user_id');
    }

    public function getUserId(): ?int {
        return $this->get('user_id');
    }

    public function flash(string $type, string $message): void {
        $_SESSION['_flash'][$type] = $message;
    }

    public function getFlash(string $type): ?string {
        $msg = $_SESSION['_flash'][$type] ?? null;
        unset($_SESSION['_flash'][$type]);
        return $msg;
    }

    public function hasFlash(string $type): bool {
        return isset($_SESSION['_flash'][$type]);
    }

    public function regenerate(): void {
        session_regenerate_id(true);
    }
}
