<?php
class LoanType extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM loan_types ORDER BY name');
        return $stmt->fetchAll();
    }

    public function getActive(): array
    {
        $stmt = $this->db->query('SELECT * FROM loan_types WHERE status = 1 ORDER BY name');
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $this->db->query(
            'INSERT INTO loan_types (name, interest_rate, term_months, penalty_rate, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
            [$data['name'], $data['interest_rate'], $data['term_months'], $data['penalty_rate'], $data['status']]
        );
        return (int) $this->db->lastInsertId();
    }
}
