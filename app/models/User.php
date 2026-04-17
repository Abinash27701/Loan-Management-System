<?php
class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->query('SELECT * FROM users WHERE email = ?', [$email]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->query('SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?', [$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $this->db->query(
            'INSERT INTO users (first_name, last_name, email, phone, password, role_id, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())',
            [$data['first_name'], $data['last_name'], $data['email'], $data['phone'], $data['password'], $data['role_id']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT u.id, u.first_name, u.last_name, u.email, u.phone, r.name AS role_name, u.status FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.created_at DESC');
        return $stmt->fetchAll();
    }

    public function updatePassword(int $id, string $hash): void
    {
        $this->db->query('UPDATE users SET password = ? WHERE id = ?', [$hash, $id]);
    }
}
