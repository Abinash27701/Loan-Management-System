<?php
require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/models/LoanType.php';
require_once dirname(__DIR__) . '/models/LoanApplication.php';
require_once dirname(__DIR__) . '/models/AuditLog.php';

class AdminController extends Controller
{
    public function __construct($db, $session, $auth, $config)
    {
        parent::__construct($db, $session, $auth, $config);
        $this->protectRoute(['admin']);
    }

    public function users(): void
    {
        $userModel = new User($this->db);
        $users = $userModel->all();
        $this->view('admin/users', ['users' => $users, 'success' => flash($this->session, 'success')]);
    }

    public function loanTypes(): void
    {
        $loanTypeModel = new LoanType($this->db);
        $loanTypes = $loanTypeModel->all();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->auth->validateCsrf($_POST['csrf_token'] ?? '')) {
                $errors['general'] = 'Invalid CSRF token';
            } else {
                $name = trim($_POST['name'] ?? '');
                $interestRate = floatval($_POST['interest_rate'] ?? 0);
                $termMonths = intval($_POST['term_months'] ?? 0);
                $penaltyRate = floatval($_POST['penalty_rate'] ?? 0);
                $status = isset($_POST['status']) ? 1 : 0;
                $validator = new Validator();
                $validator->required('name', $name, 'Loan name is required')
                    ->numeric('interest_rate', $interestRate, 'Valid interest rate is required')
                    ->numeric('term_months', $termMonths, 'Term length is required')
                    ->numeric('penalty_rate', $penaltyRate, 'Penalty rate is required');
                if (!$validator->hasErrors()) {
                    $loanTypeModel->create([
                        'name' => $name,
                        'interest_rate' => $interestRate,
                        'term_months' => $termMonths,
                        'penalty_rate' => $penaltyRate,
                        'status' => $status,
                    ]);
                    flash($this->session, 'success', 'Loan type created successfully.');
                    $this->redirect('/admin/loan-types');
                }
                $errors = array_merge($errors, $validator->getErrors());
            }
        }

        $this->view('admin/loan_types', ['loanTypes' => $loanTypes, 'errors' => $errors, 'success' => flash($this->session, 'success')]);
    }

    public function applications(): void
    {
        $applicationModel = new LoanApplication($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->auth->validateCsrf($_POST['csrf_token'] ?? '')) {
                flash($this->session, 'error', 'Invalid CSRF token');
            } else {
                $id = intval($_POST['application_id'] ?? 0);
                $newStatus = $_POST['status'] === 'approved' ? 'approved' : 'rejected';
                $application = $applicationModel->find($id);
                if (!$application) {
                    flash($this->session, 'error', 'Application not found.');
                } elseif ($application['status'] === $newStatus) {
                    flash($this->session, 'error', 'Application already marked as ' . $newStatus . '.');
                } elseif ($application['status'] !== 'pending') {
                    flash($this->session, 'error', 'Only pending applications can be updated.');
                } else {
                    $applicationModel->updateStatus($id, $newStatus);
                    $audit = new AuditLog($this->db);
                    $audit->record($newStatus, $this->auth->user()['id'], "Application {$id} {$newStatus}");
                    flash($this->session, 'success', 'Application status updated.');
                }
                $this->redirect('/admin/applications');
            }
        }

        $applications = $applicationModel->all();
        $this->view('admin/applications', ['applications' => $applications, 'success' => flash($this->session, 'success'), 'error' => flash($this->session, 'error')]);
    }

    public function reports(): void
    {
        $totals = $this->db->query('SELECT COUNT(*) AS total_users, SUM(amount) AS total_requested, SUM(CASE WHEN status = "approved" THEN amount ELSE 0 END) AS total_approved FROM loan_applications')->fetch();
        $audit = new AuditLog($this->db);
        $logs = $audit->recent(15);
        $this->view('admin/reports', ['totals' => $totals, 'logs' => $logs]);
    }
}
