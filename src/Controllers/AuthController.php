<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\User;
use App\Services\Validator;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class AuthController {
    public function loginForm(): void {
        if (Auth::check()) {
            header('Location: ' . BASE . '/dashboard', true, 303);
            exit;
        }
        View::render('auth/login', [
            'title'  => 'Log in',
            'flash'  => Flash::get(),
            'errors' => Flash::errors(),
            'old'    => Flash::old(),
            'csrf'   => Csrf::field(),
        ]);
    }

    public function login(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . BASE . '/login', true, 303);
            exit;
        }

        [$data, $errors] = Validator::login($_POST);
        $user = null;

        if (!$errors) {
            $user = User::findByEmail($data['email']);
            if (!$user || !password_verify($data['password'], $user['password_hash'])) {
                $errors['login'] = 'Incorrect email or password.';
            }
        }

        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld(['email' => $data['email']]);
            header('Location: ' . BASE . '/login', true, 303);
            exit;
        }

        Auth::login($user);
        Flash::set('success', 'Welcome back, ' . $user['username'] . '!');
        header('Location: ' . BASE . '/dashboard', true, 303);
        exit;
    }

    public function registerForm(): void {
        if (Auth::check()) {
            header('Location: ' . BASE . '/dashboard', true, 303);
            exit;
        }
        View::render('auth/register', [
            'title'  => 'Create account',
            'flash'  => Flash::get(),
            'errors' => Flash::errors(),
            'old'    => Flash::old(),
            'csrf'   => Csrf::field(),
        ]);
    }

    public function register(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . BASE . '/register', true, 303);
            exit;
        }

        [$data, $errors] = Validator::register($_POST);

        if (User::emailExists($data['email'])) {
            $errors['email'] = 'This email is already registered.';
        }

        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld(['username' => $data['username'], 'email' => $data['email']]);
            header('Location: ' . BASE . '/register', true, 303);
            exit;
        }

        try {
            $id = User::create([
                'username'      => $data['username'],
                'email'         => $data['email'],
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role'          => 'user', // role can never be chosen by the public
            ]);
            Flash::set('success', 'Account #' . $id . ' created. Please log in.');
            header('Location: ' . BASE . '/login', true, 303);
            exit;
        } catch (\PDOException $e) {
            error_log('Registration failed: ' . $e->getMessage());
            Flash::set('error', 'Registration failed. Please try again.');
            Flash::setOld(['username' => $data['username'], 'email' => $data['email']]);
            header('Location: ' . BASE . '/register', true, 303);
            exit;
        }
    }

    public function logout(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . BASE . '/dashboard', true, 303);
            exit;
        }
        Auth::logout();
        Flash::set('success', 'You have been logged out.');
        header('Location: ' . BASE . '/login', true, 303);
        exit;
    }
}
