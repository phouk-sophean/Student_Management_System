<?php

class AuthController
{
    public function login(): void
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($username === '' || $password === '') {
                $error = 'Please fill in all fields.';
            } elseif ($username === 'admin' && $password === 'secret123') {
                $_SESSION['user'] = $username;
                header('Location: index.php?action=dashboard');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        }

        require __DIR__ . '/../views/login.php';
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}