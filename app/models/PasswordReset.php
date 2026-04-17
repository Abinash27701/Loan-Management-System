<?php
class PasswordReset extends Model
{
    public function create(int $userId, string $token, string $expiresAt): int
    {
        $this->db->query(
            'INSERT INTO password_resets (user_id, token, expires_at, created_at) VALUES (?, ?, ?, NOW())',
            [$userId, $token, $expiresAt]
        );
        return (int) $this->db->lastInsertId();
    }

    public function findByToken(string $token): ?array
    {
        $stmt = $this->db->query('SELECT pr.*, u.email FROM password_resets pr JOIN users u ON pr.user_id = u.id WHERE pr.token = ?', [$token]);
        return $stmt->fetch() ?: null;
    }

    public function deleteByToken(string $token): void
    {
        $this->db->query('DELETE FROM password_resets WHERE token = ?', [$token]);
    }

    public function deleteExpired(): void
    {
        $this->db->query('DELETE FROM password_resets WHERE expires_at < NOW()');
    }
}
