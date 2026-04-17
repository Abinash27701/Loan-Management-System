<?php
class Repayment extends Model
{
    public function allByUser(int $userId): array
    {
        $stmt = $this->db->query(
            'SELECT r.*, la.status AS application_status, la.amount, la.term_months FROM repayments r JOIN loan_applications la ON r.loan_application_id = la.id WHERE la.user_id = ? ORDER BY r.due_date ASC',
            [$userId]
        );
        return $stmt->fetchAll();
    }

    public function createSchedule(int $loanApplicationId, float $monthlyPayment, int $termMonths, string $startDate): void
    {
        $dueDate = new DateTime($startDate);
        for ($i = 1; $i <= $termMonths; $i++) {
            $dueDate->modify($i === 1 ? '+0 days' : '+1 month');
            $this->db->query('INSERT INTO repayments (loan_application_id, installment_number, amount_due, due_date, status) VALUES (?, ?, ?, ?, ?)', [$loanApplicationId, $i, $monthlyPayment, $dueDate->format('Y-m-d'), 'pending']);
        }
    }

    public function getOutstandingByLoan(int $loanApplicationId): array
    {
        $stmt = $this->db->query('SELECT SUM(amount_due) AS total_due, SUM(amount_paid) AS total_paid, SUM(penalty_amount) AS total_penalty FROM repayments WHERE loan_application_id = ?', [$loanApplicationId]);
        return $stmt->fetch() ?: ['total_due' => 0, 'total_paid' => 0, 'total_penalty' => 0];
    }
}
