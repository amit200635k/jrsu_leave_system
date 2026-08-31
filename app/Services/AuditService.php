<?php
namespace App\Services;

use App\Core\AuditLogger;

class AuditService
{
    public static function log(string $action, string $module, array $data = []): void
    {
        AuditLogger::log($action, $module, $data);
    }

    public static function logLogin(int $userId, bool $success): void
    {
        AuditLogger::log($success ? 'LOGIN_SUCCESS' : 'LOGIN_FAILED', 'authentication', [
            'user_id' => $userId,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        ]);
    }

    public static function logPermissionChange(int $adminId, int $targetUserId, array $oldVals, array $newVals): void
    {
        AuditLogger::log('PERMISSIONS_UPDATED', 'permission_manager', [
            'user_id' => $adminId,
            'record_id' => $targetUserId,
            'old_values' => json_encode($oldVals),
            'new_values' => json_encode($newVals),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        ]);
    }
}
