<?php
require_once 'User.php';

class AuthController {
    private $userModel;
    private $pdo;

    public function __construct($pdo) {
        if ($pdo) {
            $this->pdo = $pdo;
            $this->userModel = new User($pdo);
        }
    }

    public function register() {
        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            if (!empty($username) && !empty($password)) {
                try {
                    $this->userModel->create($username, $password);
                    $message = "Registration successful! <a href='index.php?route=login' class='font-bold text-indigo-600 underline'>Login here</a>";
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $message = "Error: Username '" . htmlspecialchars($username) . "' already exists.";
                    } else {
                        $message = "An unexpected database error occurred: " . $e->getMessage();
                    }
                }
            } else {
                $message = "Validation Error: All form fields are required.";
            }
        }
        return $message;
    }

public function login() {
    $message = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (!empty($username) && !empty($password)) {
            $user = $this->userModel->authenticate($username, $password);
            
            if ($user) {
                // REMOVED: 2FA Interceptor logic
                
                // Normal login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'] ?? 'user';
                
                header('Content-Type: application/json');
                echo json_encode(['status' => 'success', 'redirect' => 'index.php?route=dashboard']);
                exit;
            } else {
                http_response_code(401);
                exit("Invalid username or password.");
            }
        }
        // ... (rest of the method)
    }
    return $message;
}

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = array();
        session_unset();
        session_destroy();
        header("Location: index.php?route=login");
        exit;
    }
}