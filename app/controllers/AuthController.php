<?php
require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/models/Role.php';
require_once dirname(__DIR__) . '/models/PasswordReset.php';

class AuthController extends Controller
{
    public function login(): void
    {
        if ($this->auth->isAuthenticated()) {
            $this->redirect('/dashboard');
        }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $validator = new Validator();

            if (!$this->auth->validateCsrf($_POST['csrf_token'] ?? '')) {
                $errors['general'] = 'Invalid CSRF token';
            } else {
                $validator->required('email', $email, 'Email is required')->email('email', $email, 'Invalid email');
                $validator->required('password', $password, 'Password is required');

                if (!$validator->hasErrors()) {
                    if ($this->auth->attempt($email, $password)) {
                        $this->redirect('/dashboard');
                    }
                    $errors['general'] = 'Invalid credentials';
                }
            }

            $errors = array_merge($errors, $validator->getErrors());
        }

        $this->view('auth/login', ['errors' => $errors, 'old' => $_POST]);
    }

    public function register(): void
    {
        if ($this->auth->isAuthenticated()) {
            $this->redirect('/dashboard');
        }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = trim($_POST['first_name'] ?? '');
            $lastName = trim($_POST['last_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $validator = new Validator();

            if (!$this->auth->validateCsrf($_POST['csrf_token'] ?? '')) {
                $errors['general'] = 'Invalid CSRF token';
            } else {
                $validator->required('first_name', $firstName, 'First name is required')
                    ->required('last_name', $lastName, 'Last name is required')
                    ->required('email', $email, 'Email is required')->email('email', $email, 'Invalid email')
                    ->required('phone', $phone, 'Phone is required')->phone('phone', $phone, 'Invalid phone number')
                    ->required('password', $password, 'Password is required')->minLength('password', $password, 8, 'Password must be at least 8 chars')
                    ->matches('confirm_password', $confirmPassword, $password, 'Passwords do not match');

                if (!$validator->hasErrors()) {
                    $userModel = new User($this->db);
                    if ($userModel->findByEmail($email)) {
                        $errors['email'] = 'Email already registered';
                    } else {
                        $userModel->create([
                            'first_name' => $firstName,
                            'last_name' => $lastName,
                            'email' => $email,
                            'phone' => $phone,
                            'password' => password_hash($password, PASSWORD_DEFAULT),
                            'role_id' => 2,
                        ]);
                        flash($this->session, 'success', 'Registration successful. Please log in.');
                        $this->redirect('/login');
                    }
                }
            }
            $errors = array_merge($errors, $validator->getErrors());
        }

        $this->view('auth/register', ['errors' => $errors, 'old' => $_POST]);
    }

    public function home(): void
    {
        if ($this->auth->isAuthenticated()) {
            $this->redirect('/dashboard');
        }

        $this->view('home');
    }

    public function forgotPassword(): void
    {
        if ($this->auth->isAuthenticated()) {
            $this->redirect('/dashboard');
        }

        $errors = [];
        $success = '';
        $resetLink = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $validator = new Validator();

            if (!$this->auth->validateCsrf($_POST['csrf_token'] ?? '')) {
                $errors['general'] = 'Invalid CSRF token';
            } else {
                $validator->required('email', $email, 'Email is required')->email('email', $email, 'Invalid email address');

                if (!$validator->hasErrors()) {
                    $userModel = new User($this->db);
                    $user = $userModel->findByEmail($email);
                    if ($user) {
                        $token = bin2hex(random_bytes(24));
                        $expiresAt = date('Y-m-d H:i:s', strtotime('+60 minutes'));
                        $passwordResetModel = new PasswordReset($this->db);
                        $passwordResetModel->deleteExpired();
                        $passwordResetModel->create((int) $user['id'], $token, $expiresAt);
                        $success = 'A password recovery link has been generated.';
                        $resetLink = $this->config['app']['base_url'] . '/reset-password?token=' . $token;
                    } else {
                        $success = 'If an account with that email exists, a recovery link has been sent.';
                    }
                }
            }

            $errors = array_merge($errors, $validator->getErrors());
        }

        $this->view('auth/forget-password', ['errors' => $errors, 'success' => $success, 'resetLink' => $resetLink, 'old' => $_POST]);
    }

    public function resetPassword(): void
    {
        if ($this->auth->isAuthenticated()) {
            $this->redirect('/dashboard');
        }

        $token = trim($_GET['token'] ?? $_POST['token'] ?? '');
        $errors = [];
        $success = '';

        if (!$token) {
            $errors['general'] = 'Password reset token is missing.';
            $this->view('auth/reset-password', ['errors' => $errors, 'success' => $success, 'token' => '']);
            return;
        }

        $passwordResetModel = new PasswordReset($this->db);
        $resetRow = $passwordResetModel->findByToken($token);

        if (!$resetRow || strtotime($resetRow['expires_at']) < time()) {
            $errors['general'] = 'This reset link is invalid or has expired.';
            $this->view('auth/reset-password', ['errors' => $errors, 'success' => $success, 'token' => '']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $validator = new Validator();

            if (!$this->auth->validateCsrf($_POST['csrf_token'] ?? '')) {
                $errors['general'] = 'Invalid CSRF token';
            } else {
                $validator->required('password', $password, 'Password is required')->minLength('password', $password, 8, 'Password must be at least 8 chars')
                    ->matches('confirm_password', $confirmPassword, $password, 'Passwords do not match');

                if (!$validator->hasErrors()) {
                    $userModel = new User($this->db);
                    $userModel->updatePassword((int) $resetRow['user_id'], password_hash($password, PASSWORD_DEFAULT));
                    $passwordResetModel->deleteByToken($token);
                    flash($this->session, 'success', 'Your password has been updated successfully. You can now login.');
                    $this->redirect('/login');
                }
            }

            $errors = array_merge($errors, $validator->getErrors());
        }

        $this->view('auth/reset-password', ['errors' => $errors, 'success' => $success, 'token' => $token]);
    }

    public function logout(): void
    {
        $this->auth->logout();
        $this->redirect('/login');
    }

    public function dashboard(): void
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/login');
        }

        $user = $this->auth->user();
        if ($user['role_name'] === 'admin') {
            $dashboardData = $this->getAdminSummary();
            $this->view('admin/dashboard', ['dashboardData' => $dashboardData]);
        } else {
            $borrowerData = $this->getBorrowerSummary($user['id']);
            $this->view('borrower/dashboard', ['borrowerData' => $borrowerData]);
        }
    }

    private function getAdminSummary(): array
    {
        $totals = $this->db->query('SELECT
            (SELECT COUNT(*) FROM loan_applications) AS total_applications,
            (SELECT COUNT(*) FROM loan_applications WHERE status = "approved") AS approved_loans,
            (SELECT COUNT(*) FROM loan_applications WHERE status = "pending") AS pending_loans,
            (SELECT COUNT(*) FROM repayments WHERE status = "overdue") AS overdue_installments,
            (SELECT COUNT(*) FROM users WHERE role_id = 2) AS borrowers
        ')->fetch();
        return $totals ?: [];
    }

    private function getBorrowerSummary(int $userId): array
    {
        $summary = $this->db->query('SELECT
            (SELECT COUNT(*) FROM loan_applications WHERE user_id = ?) AS total_applications,
            (SELECT COUNT(*) FROM loan_applications WHERE user_id = ? AND status = "approved") AS approved_loans,
            (SELECT COUNT(*) FROM loan_applications WHERE user_id = ? AND status = "rejected") AS rejected_loans
        ', [$userId, $userId, $userId])->fetch();
        return $summary ?: [];
    }
}
