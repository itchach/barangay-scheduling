<?php
class Facility extends Model {
    protected string $table = 'facilities';
    protected string $primaryKey = 'facility_id';

    public function getAllAvailable(): array {
        return $this->db->fetchAll(
            "SELECT * FROM facilities WHERE status = 'available' ORDER BY facility_name"
        );
    }

    public function getWithImages(int $id): array|false {
        $facility = $this->findById($id);
        if (!$facility) return false;
        $facility['images'] = $this->db->fetchAll(
            "SELECT * FROM facility_images WHERE facility_id = ?", [$id]
        );
        $facility['rules'] = $this->db->fetchAll(
            "SELECT * FROM facility_rules WHERE facility_id = ? ORDER BY rule_id", [$id]
        );
        return $facility;
    }

    public function create(array $data): int {
        return $this->db->insert(
            "INSERT INTO facilities (facility_name, description, image, capacity, availability_start, availability_end, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['facility_name'], $data['description'], $data['image'] ?? null,
                $data['capacity'], $data['availability_start'], $data['availability_end'],
                $data['status'] ?? 'available'
            ]
        );
    }

    public function update(int $id, array $data): int {
        $fields = [];
        $params = [];
        $allowed = ['facility_name','description','image','capacity','availability_start','availability_end','status'];
        foreach ($allowed as $f) {
            if (array_key_exists($f, $data)) { $fields[] = "{$f} = ?"; $params[] = $data[$f]; }
        }
        if (empty($fields)) return 0;
        $params[] = $id;
        return $this->db->execute(
            "UPDATE facilities SET " . implode(', ', $fields) . " WHERE facility_id = ?", $params
        );
    }

    public function getPopular(): array {
        return $this->db->fetchAll(
            "SELECT f.*, COUNT(r.reservation_id) as booking_count
             FROM facilities f
             LEFT JOIN reservations r ON f.facility_id = r.facility_id
             GROUP BY f.facility_id
             ORDER BY booking_count DESC
             LIMIT 5"
        );
    }

    public function search(string $term): array {
        return $this->db->fetchAll(
            "SELECT * FROM facilities
             WHERE facility_name LIKE ? OR description LIKE ?
             ORDER BY facility_name",
            ["%{$term}%", "%{$term}%"]
        );
    }
}
