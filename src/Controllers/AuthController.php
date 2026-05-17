<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Support\Response;

class AuthController
{
    public function loginView(): void
    {
        Response::view('auth/login', ['title' => 'Đăng nhập']);
    }

    public function login(): void
    {
        $_SESSION['is_logged_in'] = true;
        $_SESSION['user_name'] = trim($_POST['username'] ?? '') ?: 'Giáo viên Titan';
        
        Response::redirect('/?login=success');
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        Response::redirect('/');
    }
}
