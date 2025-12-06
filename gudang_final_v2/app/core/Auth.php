<?php

class Auth
{
    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check()
    {
        return isset($_SESSION['user']);
    }

    public static function login(array $user)
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role']
        ];
    }

    public static function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header('Location: index.php?url=auth/login');
            exit;
        }
    }

    public static function requireRole($roles)
    {
        self::requireLogin();
        $user = self::user();
        $roles = is_array($roles) ? $roles : [$roles];
        if (!in_array($user['role'], $roles)) {
            http_response_code(403);
            echo 'Akses ditolak.';
            exit;
        }
    }
}
