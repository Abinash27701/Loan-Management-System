<?php
class Auth
{
    private Database $db;
    private Session $session;
    private array $config;

    public function __construct(Database $db, Session $session, array $config)
    {
        $this->db = $db;
        $this->session = $session;
        $this->config = $config;
    }

    public function attempt(string $email, string $password): bool
    {
        $stmt = $this->db->query('SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = ?', [$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $this->session->set('user', [
                'id' => $user['id'],
                'email' => $user['email'],
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'role_id' => $user['role_id'],
                'role_name' => $user['role_name'],
            ]);
            $this->session->set('csrf_token', bin2hex(random_bytes(32)));
            return true;
        }
        return false;
    }

    public function logout(): void
    {
        $this->session->destroy();
    }

    public function isAuthenticated(): bool
    {
        return (bool) $this->session->get('user');
    }

    public function user(): array
    {
        return $this->session->get('user', []);
    }

    public function csrfToken(): string
    {
        $token = $this->session->get('csrf_token', '');
        if (!$token) {
            $token = bin2hex(random_bytes(32));
            $this->session->set('csrf_token', $token);
        }
        return $token;
    }

    public function validateCsrf(string $token): bool
    {
        return hash_equals($this->csrfToken(), $token);
    }
}
