<?php
class Controller
{
    protected Database $db;
    protected Session $session;
    protected Auth $auth;
    protected array $config;

    public function __construct(Database $db, Session $session, Auth $auth, array $config)
    {
        $this->db = $db;
        $this->session = $session;
        $this->auth = $auth;
        $this->config = $config;
    }

    protected function view(string $path, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require dirname(__DIR__) . '/views/layout/header.php';
        require dirname(__DIR__) . '/views/' . $path . '.php';
        require dirname(__DIR__) . '/views/layout/footer.php';
    }

    protected function redirect(string $route): void
    {
        header('Location: ' . $this->config['app']['base_url'] . $route);
        exit;
    }

    protected function protectRoute(array $roles = []): void
    {
        if (!$this->auth->isAuthenticated()) {
            $this->redirect('/login');
        }
        if (!empty($roles) && !in_array($this->auth->user()['role_name'], $roles, true)) {
            http_response_code(403);
            echo 'Access denied';
            exit;
        }
    }
}
