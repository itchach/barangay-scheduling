<?php
class Approval extends Model {
    protected string $table = 'approvals';
    protected string $primaryKey = 'approval_id';

    public function create(int $reservationId, int $adminId, string $decision, string $remarks = ''): int {
        return $this->db->insert(
            "INSERT INTO approvals (reservation_id, approved_by, decision, remarks)
             VALUES (?, ?, ?, ?)",
            [$reservationId, $adminId, $decision, $remarks]
        );
    }

    public function getByReservation(int $reservationId): array|false {
        return $this->db->fetchOne(
            "SELECT a.*, u.first_name, u.last_name
             FROM approvals a JOIN users u ON a.approved_by = u.user_id
             WHERE a.reservation_id = ?", [$reservationId]
        );
    }
}
