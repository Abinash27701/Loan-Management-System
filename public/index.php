<?php
session_start();

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/app/core/Database.php';
require_once dirname(__DIR__) . '/app/core/Session.php';
require_once dirname(__DIR__) . '/app/core/Controller.php';
require_once dirname(__DIR__) . '/app/core/Model.php';
require_once dirname(__DIR__) . '/app/core/Auth.php';
require_once dirname(__DIR__) . '/app/core/Validator.php';
require_once dirname(__DIR__) . '/app/core/Helpers.php';

$config = require dirname(__DIR__) . '/config/config.php';
$db = new Database($config['db']);
$session = new Session();
$auth = new Auth($db, $session, $config);

$requestUri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$baseUri = trim(parse_url($config['app']['base_url'], PHP_URL_PATH), '/');
$route = '/' . trim($requestUri, '/');
if ($baseUri && strpos($route, '/' . $baseUri) === 0) {
    $route = '/' . trim(substr($route, strlen($baseUri) + 1), '/');
}
$route = preg_replace('#^/index\.php#', '', $route);
$route = $route === '/' || $route === '' ? '/' : $route;

$routes = [
    '/' => ['controller' => 'AuthController', 'action' => 'home'],
    '/login' => ['controller' => 'AuthController', 'action' => 'login'],
    '/logout' => ['controller' => 'AuthController', 'action' => 'logout'],
    '/register' => ['controller' => 'AuthController', 'action' => 'register'],
    '/forgot-password' => ['controller' => 'AuthController', 'action' => 'forgotPassword'],
    '/forget-password.php' => ['controller' => 'AuthController', 'action' => 'forgotPassword'],
    '/reset-password' => ['controller' => 'AuthController', 'action' => 'resetPassword'],
    '/dashboard' => ['controller' => 'AuthController', 'action' => 'dashboard'],
    '/admin/users' => ['controller' => 'AdminController', 'action' => 'users'],
    '/admin/loan-types' => ['controller' => 'AdminController', 'action' => 'loanTypes'],
    '/admin/applications' => ['controller' => 'AdminController', 'action' => 'applications'],
    '/admin/reports' => ['controller' => 'AdminController', 'action' => 'reports'],
    '/borrower/apply' => ['controller' => 'BorrowerController', 'action' => 'apply'],
    '/borrower/loans' => ['controller' => 'BorrowerController', 'action' => 'loans'],
    '/borrower/repayments' => ['controller' => 'BorrowerController', 'action' => 'repayments'],
];

if (!isset($routes[$route])) {
    http_response_code(404);
    require dirname(__DIR__) . '/app/views/errors/404.php';
    exit;
}

$routeInfo = $routes[$route];
$controllerName = $routeInfo['controller'];
$action = $routeInfo['action'];
require_once dirname(__DIR__) . '/app/controllers/' . $controllerName . '.php';
$controller = new $controllerName($db, $session, $auth, $config);
$controller->$action();
