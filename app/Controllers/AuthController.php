<?php
declare(strict_types=1);

class AuthController
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            redirect(Auth::isStaff() ? 'admin' : 'account');
        }
        View::render('auth/login', ['title' => 'Customer Login'], 'auth');
    }

    public function login(): void
    {
        csrf_verify();
        $email = trim((string) input('email'));
        $password = (string) input('password');
        if (!Auth::attempt($email, $password)) {
            flash('error', 'Invalid email or password.');
            set_old($_POST);
            redirect('login');
        }
        clear_old();
        $intended = $_SESSION['_intended'] ?? null;
        unset($_SESSION['_intended']);
        if ($intended) {
            header('Location: ' . $intended);
            exit;
        }
        redirect(Auth::isStaff() ? 'admin' : 'account');
    }

    public function registerForm(): void
    {
        View::render('auth/register', ['title' => 'Create account'], 'auth');
    }

    public function register(): void
    {
        csrf_verify();
        $name = trim((string) input('name'));
        $email = trim((string) input('email'));
        $phone = trim((string) input('phone'));
        $password = (string) input('password');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            flash('error', 'Provide a name, valid email and password (6+ characters).');
            set_old($_POST);
            redirect('register');
        }
        if (Database::fetch('SELECT id FROM users WHERE email = ?', [$email])) {
            flash('error', 'That email is already registered.');
            redirect('register');
        }
        Auth::register([
            'name'     => $name,
            'email'    => $email,
            'phone'    => $phone,
            'password' => $password,
            'company'  => input('company'),
            'address'  => input('address'),
            'city'     => input('city'),
        ]);
        Auth::attempt($email, $password);
        flash('success', 'Welcome to Chiggah Manalone.');
        $intended = $_SESSION['_intended'] ?? null;
        unset($_SESSION['_intended']);
        if ($intended) {
            header('Location: ' . $intended);
            exit;
        }
        redirect('account');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('');
    }
}
