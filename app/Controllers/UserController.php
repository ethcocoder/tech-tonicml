<?php

namespace App\Controllers;

use App\Helpers\Session;
use App\Helpers\Csrf;
use App\Models\User;

class UserController {
    public function profileView() {
        if (!Session::get('user_id')) {
            header('Location: /login');
            exit;
        }

        $userId = Session::get('user_id');
        $userModel = new User();
        $user = $userModel->getById($userId);

        if (!$user) {
            Session::flash('error', 'User not found.');
            header('Location: /dashboard');
            exit;
        }

        $pageTitle = 'User Profile';
        require __DIR__ . '/../../resources/views/user/profile_view.php';
    }

    public function profileSettings() {
        if (!Session::get('user_id')) {
            header('Location: /login');
            exit;
        }

        $userId = Session::get('user_id');
        $userModel = new User();
        $user = $userModel->getById($userId);

        if (!$user) {
            Session::flash('error', 'User not found.');
            header('Location: /dashboard');
            exit;
        }

        $pageTitle = 'Profile Settings';
        require __DIR__ . '/../../resources/views/user/profile_settings.php';
    }

    public function updateProfileSettings() {
        if (!Session::get('user_id')) {
            header('Location: /login');
            exit;
        }

        if (!Csrf::verify(filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING))) {
            Session::flash('error', 'Invalid CSRF token.');
            header('Location: /profile-settings');
            exit;
        }

        $userId = Session::get('user_id');
        $userModel = new User();

            $name = htmlspecialchars($_POST['name'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = htmlspecialchars($_POST['password'] ?? '');

        if (empty($name) || empty($email)) {
            Session::flash('error', 'Name and Email cannot be empty.');
            header('Location: /profile-settings');
            exit;
        }

        // Check if email already exists for another user
        $existingUser = $userModel->findByEmail($email);
        if ($existingUser && $existingUser['id'] !== $userId) {
            Session::flash('error', 'Email already in use by another account.');
            header('Location: /profile-settings');
            exit;
        }

        $data = [
            'name' => $name,
            'email' => $email,
        ];

        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($userModel->update($userId, $data)) {
            Session::flash('success', 'Settings updated successfully!');
            // Update session name if changed
            Session::set('user_name', $name);
        } else {
            Session::flash('error', 'Failed to update profile settings.');
        }

        header('Location: /profile-settings');
        exit;
    }
}