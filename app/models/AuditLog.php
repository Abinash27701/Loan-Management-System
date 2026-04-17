<?php
class AuditLog extends Model
{
    public function record(string $action, int $userId, string $details): void
    {
        $this->db->query('INSERT INTO audit_logs (user_id, action, details, created_at) VALUES (?, ?, ?, NOW())', [$userId, $action, $details]);
    }

    public function recent(int $limit = 20): array
    {
        $stmt = $this->db->query('SELECT al.*, u.first_name, u.last_name FROM audit_logs al JOIN users u ON al.user_id = u.id ORDER BY al.created_at DESC LIMIT ?', [$limit]);
        return $stmt->fetchAll();
    }
}
