<?php
namespace App\Core;

class Captcha
{
    public static function generate(): string
    {
        $code = substr(str_shuffle('0123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz'), 0, 6);
        $_SESSION['captcha_code'] = strtoupper($code);
        $_SESSION['captcha_time'] = time();
        return $code;
    }

    public static function verify(string $input): bool
    {
        $sessionCode = $_SESSION['captcha_code'] ?? '';
        $sessionTime = $_SESSION['captcha_time'] ?? 0;
        if (!$sessionCode || !$sessionTime) return false;
        if (time() - $sessionTime > 300) return false;
        unset($_SESSION['captcha_code'], $_SESSION['captcha_time']);
        return strtoupper(trim($input)) === strtoupper(trim($sessionCode));
    }

    public static function render(): string
    {
        $code = self::generate();
        return '<div style="display:flex;align-items:center;gap:10px;"><span style="font-size:24px;letter-spacing:6px;font-weight:bold;background:#f0f0f0;padding:8px 16px;border-radius:4px;user-select:none;">' . e($code) . '</span><input type="text" name="captcha" placeholder="Enter code above" required class="form-control" style="max-width:180px;"></div><input type="hidden" name="captcha_time" value="' . e($_SESSION['captcha_time']) . '">';
    }
}
