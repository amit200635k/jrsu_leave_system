<?php
namespace App\Core;

class Csrf
{
    public static function validate(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') return true;
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return verify_csrf($token);
    }

    public static function fail(): void
    {
        http_response_code(419);
        exit('CSRF token validation failed.');
    }

    public static function check(): void
    {
        if (!self::validate()) {
            self::fail();
        }
    }
}
