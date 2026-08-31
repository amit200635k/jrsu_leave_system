<?php
namespace App\Core;

class RateLimiter
{
    public static function checkLogin(string $username): bool
    {
        $lockUntil = self::getLockTime($username);
        if ($lockUntil && time() < $lockUntil) {
            return false;
        }
        return true;
    }

    public static function getLockTime(string $username): ?int
    {
        $db = \App\Core\Database::getPDO();
        $stmt = $db->prepare(
            'SELECT COUNT(*) as attempts, MAX(attempted_at) as last_attempt '
            . 'FROM login_attempts WHERE username = :username AND success = 0 AND attempted_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)'
        );
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch();
        if (!$row || (int)$row['attempts'] < LOGIN_MAX_ATTEMPTS) return null;
        return (int)$row['last_attempt'] + LOGIN_LOCK_TIME;
    }

    public static function recordAttempt(string $username, bool $success): void
    {
        $db = \App\Core\Database::getPDO();
        $stmt = $db->prepare(
            'INSERT INTO login_attempts (username, ip_address, user_agent, attempted_at, success) VALUES (:username, :ip, :ua, NOW(), :success)'
        );
        $stmt->execute([
            'username' => $username,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'ua' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'success' => $success ? 1 : 0,
        ]);
        try {
            $db->prepare('DELETE FROM login_attempts WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 30 DAY)')->execute();
        } catch (\Throwable $e) {}
    }

    public static function isLocked(string $username): bool
    {
        $lockUntil = self::getLockTime($username);
        return $lockUntil !== null && time() < $lockUntil;
    }

    public static function remainingAttempts(string $username): int
    {
        $db = \App\Core\Database::getPDO();
        $stmt = $db->prepare(
            'SELECT COUNT(*) as attempts FROM login_attempts WHERE username = :username AND success = 0 AND attempted_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)'
        );
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch();
        return max(0, LOGIN_MAX_ATTEMPTS - (int)($row['attempts'] ?? 0));
    }
}
