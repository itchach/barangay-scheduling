<?php
class User extends Model {
    protected string $table = 'users';
    protected string $primaryKey = 'user_id';

    public function findByEmail(string $email): array|false {
        return $this->db->fetchOne(
            "SELECT * FROM users WHERE email = ?", [$email]
        );
    }

    public function create(array $data): int {
        return $this->db->insert(
            "INSERT INTO users (first_name, last_name, email, password, phone, address, role)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['first_name'], $data['last_name'], $data['email'],
                password_hash($data['password'], PASSWORD_BCRYPT),
                $data['phone'] ?? null, $data['address'] ?? null,
                $data['role'] ?? 'resident'
            ]
        );
    }

    public function update(int $id, array $data): int {
        $fields = [];
        $params = [];
        $allowed = ['first_name','last_name','phone','address','role'];
        foreach ($allowed as $f) {
            if (isset($data[$f])) { $fields[] = "{$f} = ?"; $params[] = $data[$f]; }
        }
        if (isset($data['password']) && $data['password'] !== '') {
            $fields[] = "password = ?";
            $params[] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        if (empty($fields)) return 0;
        $params[] = $id;
        return $this->db->execute(
            "UPDATE users SET " . implode(', ', $fields) . " WHERE user_id = ?", $params
        );
    }

    public function verifyPassword(string $plain, string $hash): bool {
        return password_verify($plain, $hash);
    }

    public function getAllWithStats(): array {
        return $this->db->fetchAll(
            "SELECT u.*, COUNT(r.reservation_id) as reservation_count
             FROM users u
             LEFT JOIN reservations r ON u.user_id = r.user_id
             GROUP BY u.user_id
             ORDER BY u.created_at DESC"
        );
    }

    public function emailExists(string $email, int $excludeId = 0): bool {
        $row = $this->db->fetchOne(
            "SELECT user_id FROM users WHERE email = ? AND user_id != ?",
            [$email, $excludeId]
        );
        return (bool)$row;
    }
}
