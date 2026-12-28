<?php
class AuthController
{
    public function login(): void
    {
        if (Auth::check()) {
            redirect(url('dashboard'));
        }
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = trim($_POST['username'] ?? '');
            $password = (string) ($_POST['password'] ?? '');
            if ($login === '' || $password === '') {
                $error = 'Username dan password wajib diisi.';
            } elseif (Auth::attempt($login, $password)) {
                redirect(url('dashboard'));
            } else {
                $error = 'Username atau password salah.';
            }
        }
        View::render('auth/login', ['error' => $error, 'login' => $_POST['username'] ?? ''], 'layout/guest');
    }

    public function logout(): void
    {
        Auth::logout();
        session_start();
        Flash::set('success', 'Anda telah keluar dari sistem.');
        redirect(url('auth', 'login'));
    }
}
