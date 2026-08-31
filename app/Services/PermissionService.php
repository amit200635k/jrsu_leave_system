<?php
namespace App\Services;

use App\Core\Database;
use App\Core\Auth;

class PermissionService
{
    public static function hasPermission(int $userId, string $permissionCode): bool
    {
        if ($userId === 0) return false;
        $user = Auth::currentUser();
        if ($user && ($user['role'] === 'SUPER_ADMIN')) return true;
        $db = Database::getPDO();
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM user_permissions up JOIN permissions p ON p.id = up.permission_id WHERE up.user_id = :uid AND p.permission_code = :code AND up.is_active = 1"
        );
        $stmt->execute([':uid' => $userId, ':code' => $permissionCode]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function requirePermission(string $permissionCode): void
    {
        $user = Auth::currentUser();
        if (!$user) {
            http_response_code(403);
            exit('403 Forbidden');
        }
        if (!self::hasPermission($user['id'], $permissionCode)) {
            http_response_code(403);
            exit('403 Forbidden');
        }
    }

    public static function requireRole(string $role): void
    {
        $user = Auth::currentUser();
        if (!$user || ($user['role'] ?? '') !== $role) {
            http_response_code(403);
            exit('403 Forbidden');
        }
    }

    public static function requireSuperAdmin(): void
    {
        $user = Auth::currentUser();
        if (!$user || ($user['role'] ?? '') !== 'SUPER_ADMIN') {
            http_response_code(403);
            exit('403 Forbidden');
        }
    }

    public static function canAccessFaculty(array $user, int $facultyId): bool
    {
        if ($user['role'] === 'SUPER_ADMIN') return true;
        if ($user['role'] === 'VIEWER') return true;
        if ($user['role'] === 'FACULTY') {
            return (int)$user['faculty_id'] === $facultyId;
        }
        return false;
    }

    public static function canAccessLeave(array $user, int $leaveId): bool
    {
        if ($user['role'] === 'SUPER_ADMIN') return true;
        if ($user['role'] === 'VIEWER') return true;
        if ($user['role'] === 'FACULTY') {
            $db = Database::getPDO();
            $stmt = $db->prepare("SELECT faculty_id FROM leaves WHERE id = :id AND faculty_id = :fid");
            $stmt->execute([':id' => $leaveId, ':fid' => $user['faculty_id']]);
            return (bool)$stmt->fetch();
        }
        return false;
    }

    public static function canExportOwnData(array $user): bool
    {
        if ($user['role'] === 'SUPER_ADMIN') return true;
        if ($user['role'] === 'VIEWER') return true;
        if ($user['role'] === 'FACULTY') {
            return self::hasPermission($user['id'], 'FACULTY_SELF_EXPORT');
        }
        return false;
    }

    public static function canViewOwnLeave(array $user): bool
    {
        if ($user['role'] === 'SUPER_ADMIN') return true;
        if ($user['role'] === 'VIEWER') return true;
        if ($user['role'] === 'FACULTY') {
            return self::hasPermission($user['id'], 'FACULTY_SELF_LEAVE_VIEW');
        }
        return false;
    }
}
