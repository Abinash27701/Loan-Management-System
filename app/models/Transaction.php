<?php
class Transaction extends Model
{
    public function create(array $data): int
    {
        $this->db->query(
            'INSERT INTO transactions (user_id, loan_application_id, type, amount, transaction_date, remarks) VALUES (?, ?, ?, ?, NOW(), ?)',
            [$data['user_id'], $data['loan_application_id'], $data['type'], $data['amount'], $data['remarks']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function recentByUser(int $userId): array
    {
        $stmt = $this->db->query('SELECT * FROM transactions WHERE user_id = ? ORDER BY transaction_date DESC LIMIT 10', [$userId]);
        return $stmt->fetchAll();
    }
}
