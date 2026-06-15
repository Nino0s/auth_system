<?php
session_start();
define('BASE_PATH', __DIR__);
require_once BASE_PATH . '/vendor/autoload.php';

$pdo = require BASE_PATH . '/db.php';
require_once BASE_PATH . '/app/AuthController.php';
require_once BASE_PATH . '/app/DashboardController.php';
require_once BASE_PATH . '/app/User.php'; 

$route = $_GET['route'] ?? 'login';

switch ($route) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            $auth = new AuthController($pdo);
            $result = $auth->login(); 
            echo json_encode($result);
            exit;
        }
        include BASE_PATH . '/views/login.php';
        break;

    case 'register':
        $auth = new AuthController($pdo);
        $message = $auth->register();
        include BASE_PATH . '/views/register.php';
        break;

    case 'dashboard':
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?route=login");
            exit;
        }
        $dashboard = new DashboardController();
        $dashboard->checkAccess();
        include BASE_PATH . '/views/dashboard.php';
        break;

    case 'logout':
        $auth = new AuthController($pdo);
        $auth->logout();
        break;

    default:
        http_response_code(404);
        echo "404 - Page Not Found";
        break;
}