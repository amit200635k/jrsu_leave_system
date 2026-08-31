<?php
namespace App\Middleware;

use App\Core\Auth;

class AuthMiddleware
{
    public static function handle(): void
    {
        Auth::requireLogin();
    }
}

class SuperAdminMiddleware
{
    public static function handle(): void
    {
        Auth::requireSuperAdmin();
    }
}

class ViewerMiddleware
{
    public static function handle(): void
    {
        if (!Auth::isViewer() && !Auth::isSuperAdmin()) {
            http_response_code(403);
            exit('403 Forbidden');
        }
    }
}

class FacultyMiddleware
{
    public static function handle(): void
    {
        if (!Auth::isFaculty()) {
            http_response_code(403);
            exit('403 Forbidden');
        }
    }
}

class CsrfMiddleware
{
    public static function handle(): void
    {
        if (Request::method() !== 'GET') {
            \App\Core\Csrf::check();
        }
    }
}

class SecurityHeadersMiddleware
{
    public static function handle(): void
    {
        \App\Core\Security::sendHeaders();
    }
}
