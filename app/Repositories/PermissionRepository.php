<?php
namespace App\Repositories;
use PDO;

use App\Models\Model;

class PermissionRepository extends Model
{
    protected string $table = 'permissions';

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY permission_name");
        return $stmt->fetchAll();
    }

    public function getUserPermissions(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.* FROM user_permissions up JOIN permissions p ON p.id = up.permission_id WHERE up.user_id = :uid AND up.is_active = 1"
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function getUserPermissionCodes(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.permission_code FROM user_permissions up JOIN permissions p ON p.id = up.permission_id WHERE up.user_id = :uid AND up.is_active = 1"
        );
        $stmt->execute([':uid' => $userId]);
        return array_column($stmt->fetchAll(), 'permission_code');
    }

    public function grantPermission(int $userId, int $permissionId, int $grantedBy): bool
    {
        $stmt = $this->db->prepare("INSERT INTO user_permissions (user_id, permission_id, granted_by) VALUES (:uid, :pid, :gid) ON DUPLICATE KEY UPDATE is_active = 1, revoked_at = NULL, granted_by = :gid, updated_at = NOW()");
        return $stmt->execute([':uid' => $userId, ':pid' => $permissionId, ':gid' => $grantedBy]);
    }

    public function revokePermission(int $userId, int $permissionId): bool
    {
        $stmt = $this->db->prepare("UPDATE user_permissions SET is_active = 0, revoked_at = NOW() WHERE user_id = :uid AND permission_id = :pid AND is_active = 1");
        return $stmt->execute([':uid' => $userId, ':pid' => $permissionId]);
    }

    public function getPendingPermissions(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT permission_id FROM user_permissions WHERE user_id = :uid AND is_active = 0 AND revoked_at IS NOT NULL");
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
