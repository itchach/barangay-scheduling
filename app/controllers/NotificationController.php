<?php
class NotificationController extends Controller {

    public function index(): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Notification.php';
        $notifications = (new Notification())->getByUser($this->session->getUserId(), 50);
        $this->view('notifications', compact('notifications'));
    }

    public function markRead(string $id): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Notification.php';
        (new Notification())->markRead((int)$id, $this->session->getUserId());
        $this->json(['success' => true]);
    }

    public function markAllRead(): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Notification.php';
        (new Notification())->markAllRead($this->session->getUserId());
        $this->json(['success' => true]);
    }

    public function unreadCount(): void {
        $this->requireAuth();
        require_once APP_PATH . '/models/Notification.php';
        $count = (new Notification())->getUnreadCount($this->session->getUserId());
        $this->json(['count' => $count]);
    }
}
