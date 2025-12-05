<?php

namespace App\Controllers;

use App\Models\User;
use App\Helpers\Session;
use App\Helpers\Csrf;

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                Session::flash('error', 'Invalid CSRF token.');
                header('Location: /login');
                exit;
            }

            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                Session::set('user_id', $user['id']);
                Session::set('user_role', $user['role']);
                Session::set('user_name', $user['name']);
                
                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header('Location: /admin');
                } else {
                    header('Location: /dashboard');
                }
                exit;
            } else {
                Session::flash('error', 'Invalid credentials.');
                header('Location: /login');
                exit;
            }
        }
        
        // Render View
        require __DIR__ . '/../../resources/views/auth/login.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
                Session::flash('error', 'Invalid CSRF token.');
                header('Location: /register');
                exit;
            }

            $name = htmlspecialchars($_POST['name'] ?? '');
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['password_confirm'] ?? '';

            if ($password !== $confirm) {
                Session::flash('error', 'Passwords do not match.');
                header('Location: /register');
                exit;
            }

            $userModel = new User();
            if ($userModel->findByEmail($email)) {
                Session::flash('error', 'Email already registered.');
                header('Location: /register');
                exit;
            }

            if ($userModel->create($name, $email, $password)) {
                Session::flash('success', 'Registration successful! Please login.');
                header('Location: /login');
                exit;
            } else {
                Session::flash('error', 'Registration failed. Please try again.');
                header('Location: /register');
                exit;
            }
        }

        // Render View
        require __DIR__ . '/../../resources/views/auth/register.php';
    }

    public function logout() {
        Session::destroy();
        header('Location: /');
        exit;
    }
}
