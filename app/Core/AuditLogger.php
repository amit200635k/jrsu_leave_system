<?php
namespace App\Core;

use App\Repositories\AuditLogRepository;

class AuditLogger
{
    public static function log(string $action, string $module, array $data = []): void
    {
        try {
            $repo = new AuditLogRepository();
            $repo->create([
                'user_id' => $data['user_id'] ?? Auth::currentUserId(),
                'action' => $action,
                'module' => $module,
                'record_id' => $data['record_id'] ?? null,
                'old_values' => $data['old_values'] ?? null,
                'new_values' => $data['new_values'] ?? null,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            ]);
        } catch (\Throwable $e) {
            if (APP_DEBUG) error_log($e->getMessage());
        }
    }
}
