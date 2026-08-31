<?php
function check_permission(int $userId, string $permissionCode): bool
{
    $db = \App\Core\Database::getPDO();
    $stmt = $db->prepare(
        'SELECT up.id FROM user_permissions up '
        . 'JOIN permissions p ON p.id = up.permission_id '
        . 'WHERE up.user_id = :userId AND p.permission_code = :code AND up.is_active = 1'
    );
    $stmt->execute(['userId' => $userId, 'code' => $permissionCode]);
    return (bool)$stmt->fetch();
}

function get_user_permissions(int $userId): array
{
    $db = \App\Core\Database::getPDO();
    $stmt = $db->prepare(
        'SELECT p.permission_code FROM user_permissions up '
        . 'JOIN permissions p ON p.id = up.permission_id '
        . 'WHERE up.user_id = :userId AND up.is_active = 1'
    );
    $stmt->execute(['userId' => $userId]);
    return array_column($stmt->fetchAll(), 'permission_code');
}
