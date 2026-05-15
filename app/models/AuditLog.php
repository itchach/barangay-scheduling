<?php
class AuditLog extends Model {
    protected string $table = 'audit_logs';
    protected string $primaryKey = 'log_id';

    public function log(int $userId, string $action): void {
        $this->db->execute(
            "INSERT INTO audit_logs (user_id, action) VALUES (?, ?)",
            [$userId, $action]
        );
    }

    public function getRecent(int $limit = 50): array {
        return $this->db->fetchAll(
            "SELECT al.*, u.first_name, u.last_name
             FROM audit_logs al
             JOIN users u ON al.user_id = u.user_id
             ORDER BY al.log_time DESC LIMIT ?",
            [$limit]
        );
    }
}
