<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\User;
use App\Services\Validator;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class ProfileController {
    public function index(): void {
        View::render('profile/index', [
            'title'  => 'My profile',
            'flash'  => Flash::get(),
            'errors' => Flash::errors(),
            'user'   => User::findById(Auth::id()),
            'csrf'   => Csrf::field(),
        ]);
    }

    public function update(): void {
        [$data, $errors] = Validator::profile($_POST);
        $user = User::findById(Auth::id());

        if (User::emailExists($data['email'], Auth::id())) {
            $errors['email'] = 'This email is already registered.';
        }
        if ($data['new_password'] !== '' &&
            !password_verify($data['current_password'], (string)$user['password_hash'])) {
            $errors['current_password'] = 'Current password is incorrect.';
        }

        if ($errors) {
            Flash::setErrors($errors);
            Flash::setOld(['username' => $data['username'], 'email' => $data['email']]);
            header('Location: ' . BASE . '/profile', true, 303);
            exit;
        }

        User::updateProfile(Auth::id(), ['username' => $data['username'], 'email' => $data['email']]);

        if ($data['new_password'] !== '') {
            User::updatePassword(Auth::id(), password_hash($data['new_password'], PASSWORD_DEFAULT));
        }

        $_SESSION['user']['username'] = $data['username'];
        $_SESSION['user']['email']    = $data['email'];
        Flash::set('success', 'Profile updated.');
        header('Location: ' . BASE . '/profile', true, 303);
        exit;
    }
}
