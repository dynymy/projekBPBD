<?php
require_once '../models/User.php';

class AuthController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    public function showLogin() {
        if (isset($_SESSION['loggedin'])) {
            header('Location: /arsip-dokumen/public/dashboard');
            exit;
        }
        require_once '../views/auth/login.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            if ($this->user->login($username, $password)) {
                $_SESSION['loggedin'] = true;
                header('Location: /arsip-dokumen/public/dashboard');
            } else {
                echo "Username atau password salah!";
            }
        }
    }

    public function logout() {
        session_destroy();
        header('Location: /arsip-dokumen/public/login');
    }
}
?>