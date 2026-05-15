<?php
class Reservation extends Model {
    protected string $table = 'reservations';
    protected string $primaryKey = 'reservation_id';

    public function create(array $data): int {
        return $this->db->insert(
            "INSERT INTO reservations (user_id, facility_id, event_name, reservation_date, start_time, end_time, participants, purpose, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')",
            [
                $data['user_id'], $data['facility_id'], $data['event_name'],
                $data['reservation_date'], $data['start_time'], $data['end_time'],
                $data['participants'] ?? null, $data['purpose'] ?? null
            ]
        );
    }

    public function getByUser(int $userId, string $status = ''): array {
        $sql = "SELECT r.*, f.facility_name, f.image as facility_image
                FROM reservations r
                JOIN facilities f ON r.facility_id = f.facility_id
                WHERE r.user_id = ?";
        $params = [$userId];
        if ($status) { $sql .= " AND r.status = ?"; $params[] = $status; }
        $sql .= " ORDER BY r.reservation_date DESC, r.start_time DESC";
        return $this->db->fetchAll($sql, $params);
    }

    public function getAllWithDetails(string $status = '', int $facilityId = 0): array {
        $sql = "SELECT r.*, u.first_name, u.last_name, u.email,
                       f.facility_name, f.image as facility_image
                FROM reservations r
                JOIN users u ON r.user_id = u.user_id
                JOIN facilities f ON r.facility_id = f.facility_id
                WHERE 1=1";
        $params = [];
        if ($status) { $sql .= " AND r.status = ?"; $params[] = $status; }
        if ($facilityId) { $sql .= " AND r.facility_id = ?"; $params[] = $facilityId; }
        $sql .= " ORDER BY r.created_at DESC";
        return $this->db->fetchAll($sql, $params);
    }

    public function getWithDetails(int $id): array|false {
        return $this->db->fetchOne(
            "SELECT r.*, u.first_name, u.last_name, u.email, u.phone,
                    f.facility_name, f.image as facility_image, f.capacity
             FROM reservations r
             JOIN users u ON r.user_id = u.user_id
             JOIN facilities f ON r.facility_id = f.facility_id
             WHERE r.reservation_id = ?",
            [$id]
        );
    }

    public function hasConflict(int $facilityId, string $date, string $startTime, string $endTime, int $excludeId = 0): bool {
        $row = $this->db->fetchOne(
            "SELECT reservation_id FROM reservations
             WHERE facility_id = ? AND reservation_date = ?
               AND status IN ('pending','approved')
               AND reservation_id != ?
               AND start_time < ? AND end_time > ?",
            [$facilityId, $date, $excludeId, $endTime, $startTime]
        );
        return (bool)$row;
    }

    public function updateStatus(int $id, string $status): int {
        return $this->db->execute(
            "UPDATE reservations SET status = ? WHERE reservation_id = ?", [$status, $id]
        );
    }

    public function getCalendarData(int $facilityId, string $month): array {
        return $this->db->fetchAll(
            "SELECT reservation_date, start_time, end_time, status, event_name
             FROM reservations
             WHERE facility_id = ? AND DATE_FORMAT(reservation_date, '%Y-%m') = ?
               AND status IN ('pending','approved')
             ORDER BY reservation_date, start_time",
            [$facilityId, $month]
        );
    }

    public function getCountByStatus(): array {
        $rows = $this->db->fetchAll(
            "SELECT status, COUNT(*) as cnt FROM reservations GROUP BY status"
        );
        $result = ['pending'=>0,'approved'=>0,'rejected'=>0,'completed'=>0,'cancelled'=>0];
        foreach ($rows as $row) {
            $result[$row['status']] = (int)$row['cnt'];
        }
        return $result;
    }

    public function getMonthlyStats(): array {
        return $this->db->fetchAll(
            "SELECT DATE_FORMAT(reservation_date, '%Y-%m') as month,
                    COUNT(*) as total,
                    SUM(status='approved') as approved,
                    SUM(status='pending') as pending
             FROM reservations
             WHERE reservation_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
             GROUP BY month
             ORDER BY month ASC"
        );
    }

    public function getTodaysPending(): array {
        return $this->db->fetchAll(
            "SELECT r.*, u.first_name, u.last_name, f.facility_name
             FROM reservations r
             JOIN users u ON r.user_id = u.user_id
             JOIN facilities f ON r.facility_id = f.facility_id
             WHERE r.status = 'pending'
             ORDER BY r.created_at DESC
             LIMIT 5"
        );
    }
}
