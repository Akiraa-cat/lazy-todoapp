<?php
// src/controllers/AuthController.php
require_once __DIR__.'/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            
            if (empty($username) || empty($password)) {
                $_SESSION['error'] = 'Username and password are required';
                return false;
            }
            
            if (strlen($password) < 8) {
                $_SESSION['error'] = 'Password must be at least 8 characters';
                return false;
            }
            
            $existingUser = $this->userModel->find($username);
            if ($existingUser) {
                $_SESSION['error'] = 'Username already taken';
                return false;
            }
            
            if ($this->userModel->create($username, $password)) {
                $_SESSION['success'] = 'Registration successful. Please login.';
                header('Location: login.php');
                exit;
            } else {
                $_SESSION['error'] = 'Registration failed';
                return false;
            }
        }
        return false;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            
            $user = $this->userModel->verify($username, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: index.php');
                exit;
            } else {
                $_SESSION['error'] = 'Invalid username or password';
                return false;
            }
        }
        return false;
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: login.php');
        exit;
    }
}
