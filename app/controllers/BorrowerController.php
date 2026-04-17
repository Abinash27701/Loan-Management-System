<?php
require_once dirname(__DIR__) . '/models/LoanType.php';
require_once dirname(__DIR__) . '/models/LoanApplication.php';
require_once dirname(__DIR__) . '/models/Repayment.php';
require_once dirname(__DIR__) . '/models/Transaction.php';
require_once dirname(__DIR__) . '/models/AuditLog.php';

class BorrowerController extends Controller
{
    public function __construct($db, $session, $auth, $config)
    {
        parent::__construct($db, $session, $auth, $config);
        $this->protectRoute(['borrower']);
    }

    public function apply(): void
    {
        $loanTypeModel = new LoanType($this->db);
        $loanTypes = $loanTypeModel->getActive();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->auth->validateCsrf($_POST['csrf_token'] ?? '')) {
                $errors['general'] = 'Invalid CSRF token';
            } else {
                $loanTypeId = intval($_POST['loan_type_id'] ?? 0);
                $amount = floatval($_POST['amount'] ?? 0);
                $termMonths = intval($_POST['term_months'] ?? 0);
                $reason = trim($_POST['reason'] ?? '');
                $document = $_FILES['document'] ?? null;
                $validator = new Validator();
                $validator->numeric('loan_type_id', $loanTypeId, 'Please select a loan product')
                    ->numeric('amount', $amount, 'Loan amount is required')
                    ->numeric('term_months', $termMonths, 'Loan term is required')
                    ->required('reason', $reason, 'Please describe the loan purpose');
                if (!$validator->hasErrors()) {
                    $documentPath = $this->validateUpload($document, $errors);
                    if (!$errors) {
                        $applicationModel = new LoanApplication($this->db);
                        $id = $applicationModel->create([
                            'user_id' => $this->auth->user()['id'],
                            'loan_type_id' => $loanTypeId,
                            'amount' => $amount,
                            'term_months' => $termMonths,
                            'reason' => $reason,
                            'status' => 'pending',
                            'document_path' => $documentPath,
                        ]);
                        flash($this->session, 'success', 'Loan application submitted.');
                        $this->redirect('/borrower/loans');
                    }
                }
                $errors = array_merge($errors, $validator->getErrors());
            }
        }

        $this->view('borrower/apply', ['loanTypes' => $loanTypes, 'errors' => $errors, 'success' => flash($this->session, 'success')]);
    }

    public function loans(): void
    {
        $applicationModel = new LoanApplication($this->db);
        $loans = $applicationModel->getByUser($this->auth->user()['id']);
        $this->view('borrower/loans', ['loans' => $loans, 'success' => flash($this->session, 'success')]);
    }

    public function repayments(): void
    {
        $repaymentModel = new Repayment($this->db);
        $payments = $repaymentModel->allByUser($this->auth->user()['id']);
        $this->view('borrower/repayments', ['payments' => $payments]);
    }

    private function validateUpload($document, array &$errors): ?string
    {
        if (empty($document) || $document['error'] !== UPLOAD_ERR_OK) {
            $errors['document'] = 'Required document upload failed';
            return null;
        }
        if ($document['size'] > $this->config['app']['max_upload_size']) {
            $errors['document'] = 'Document exceeds maximum upload size';
            return null;
        }
        if (!in_array($document['type'], $this->config['app']['allowed_upload_types'], true)) {
            $errors['document'] = 'Document type is not allowed';
            return null;
        }
        $filename = bin2hex(random_bytes(12)) . '_' . basename($document['name']);
        $targetPath = $this->config['app']['upload_dir'] . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($document['tmp_name'], $targetPath)) {
            $errors['document'] = 'Unable to save uploaded document';
            return null;
        }
        return $filename;
    }
}
