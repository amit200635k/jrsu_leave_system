<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Security;
use App\Core\Captcha;
use App\Core\Session;
use App\Services\AuthService;
use App\Services\AuditService;

class AuthController
{
    public function login(): void
    {
        if (Auth::isLoggedIn()) { header('Location: ' . APP_URL . 'dashboard'); exit; }
        view('auth/login', ['captcha' => Captcha::render()]);
    }

    public function doLogin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect(APP_URL . 'login'); }
        if (!verify_csrf($_POST['csrf_token'] ?? '')) { http_response_code(419); exit('CSRF validation failed'); }
        $username = Security::sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $captcha = $_POST['captcha'] ?? '';
        if (!Captcha::verify($captcha)) { AuditService::logLogin(0, false); view('auth/login', ['captcha' => Captcha::render(), 'error' => 'Invalid CAPTCHA.']); exit; }
        $result = AuthService::authenticate($username, $password);
        if ($result['success']) {
            AuditService::logLogin($result['user']['id'], true);
            header('Location: ' . APP_URL . 'dashboard');
            exit;
        }
        view('auth/login', ['captcha' => Captcha::render(), 'error' => $result['message']]);
    }

    public function doLogout(): void
    {
        $user = Auth::currentUser();
        if ($user) { AuditService::log('LOGOUT', 'authentication', ['user_id' => $user['id']]); }
        Auth::logout();
        header('Location: ' . APP_URL . 'login');
        exit;
    }
}
