<?php
class LoanApplication extends Model
{
    public function create(array $data): int
    {
        $this->db->query(
            'INSERT INTO loan_applications (user_id, loan_type_id, amount, term_months, reason, status, document_path, applied_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())',
            [$data['user_id'], $data['loan_type_id'], $data['amount'], $data['term_months'], $data['reason'], $data['status'], $data['document_path']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->db->query(
            'SELECT la.*, lt.name AS loan_type, lt.interest_rate, lt.penalty_rate FROM loan_applications la JOIN loan_types lt ON la.loan_type_id = lt.id WHERE la.user_id = ? ORDER BY la.applied_at DESC',
            [$userId]
        );
        return $stmt->fetchAll();
    }

    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT la.*, u.first_name, u.last_name, lt.name AS loan_type FROM loan_applications la JOIN users u ON la.user_id = u.id JOIN loan_types lt ON la.loan_type_id = lt.id ORDER BY la.applied_at DESC'
        );
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        $this->db->query('UPDATE loan_applications SET status = ?, reviewed_at = NOW() WHERE id = ?', [$status, $id]);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->query('SELECT la.*, u.first_name, u.last_name, u.email, u.phone, lt.name AS loan_type, lt.interest_rate, lt.penalty_rate FROM loan_applications la JOIN users u ON la.user_id = u.id JOIN loan_types lt ON la.loan_type_id = lt.id WHERE la.id = ?', [$id]);
        return $stmt->fetch() ?: null;
    }
}
