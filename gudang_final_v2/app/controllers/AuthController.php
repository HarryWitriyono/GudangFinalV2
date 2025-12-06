<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $csrf     = $_POST['csrf_token'] ?? '';

            Security::verifyCsrf($csrf);

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                $_SESSION['flash_error'] = 'Email atau password salah.';
                header('Location: index.php?url=auth/login');
                exit;
            }

            Auth::login($user);
            $_SESSION['flash_success'] = 'Login berhasil. Selamat datang, ' . $user['name'] . '!';
            header('Location: index.php?url=dashboard/index');
            exit;
        }

        $this->view('auth/login', [
            'title' => 'Login - Gudang Final v2',
            'view'  => 'auth/login'
        ]);
    }

    public function logout()
    {
        Auth::logout();
        header('Location: index.php?url=auth/login');
        exit;
    }
}
