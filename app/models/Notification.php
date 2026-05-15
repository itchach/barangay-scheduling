<?php
class Notification extends Model {
    protected string $table = 'notifications';
    protected string $primaryKey = 'notification_id';

    public function createForUser(int $userId, string $message): int {
        return $this->db->insert(
            "INSERT INTO notifications (user_id, message) VALUES (?, ?)",
            [$userId, $message]
        );
    }

    public function getByUser(int $userId, int $limit = 20): array {
        return $this->db->fetchAll(
            "SELECT * FROM notifications WHERE user_id = ?
             ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    public function getUnreadCount(int $userId): int {
        $row = $this->db->fetchOne(
            "SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0",
            [$userId]
        );
        return (int)($row['cnt'] ?? 0);
    }

    public function markRead(int $id, int $userId): void {
        $this->db->execute(
            "UPDATE notifications SET is_read = 1 WHERE notification_id = ? AND user_id = ?",
            [$id, $userId]
        );
    }

    public function markAllRead(int $userId): void {
        $this->db->execute(
            "UPDATE notifications SET is_read = 1 WHERE user_id = ?", [$userId]
        );
    }
}
