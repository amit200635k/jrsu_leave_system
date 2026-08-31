<?php
require_once APP_PATH . '/bootstrap/app.php';
use App\Core\Database;

$db = Database::getPDO();

// Insert permissions
$permissions = [
    ['FACULTY_SELF_VIEW', 'View Own Profile', 'Faculty can view their own profile information'],
    ['FACULTY_SELF_LEAVE_VIEW', 'View Own Leave', 'Faculty can view their own leave records'],
    ['FACULTY_SELF_LEAVE_DETAIL', 'View Own Leave Details', 'Faculty can view detailed information for own leave records'],
    ['FACULTY_SELF_REPORT_VIEW', 'View Own Reports', 'Faculty can view their own leave summary/balance reports'],
    ['FACULTY_SELF_EXPORT', 'Export Own Leave Report', 'Faculty can export their own leave reports'],
];
$stmt = $db->prepare('INSERT IGNORE INTO permissions (permission_code, permission_name, description, is_active) VALUES (?, ?, ?, 1)');
foreach ($permissions as $p) {
    $stmt->execute($p);
}

// Insert leave types
$leaveTypes = [
    ['CL', 'Casual Leave', 'Casual leave for personal reasons'],
    ['EL', 'Earned Leave', 'Earned leave accumulated over service'],
    ['PL', 'Privilege Leave', 'Privilege/earned leave'],
    ['ML', 'Medical Leave', 'Medical leave for health reasons'],
];
$stmt = $db->prepare('INSERT IGNORE INTO leave_types (leave_code, leave_name, description, is_active) VALUES (?, ?, ?, 1)');
foreach ($leaveTypes as $lt) {
    $stmt->execute($lt);
}

// Insert academic year
$stmt = $db->prepare('INSERT IGNORE INTO academic_years (year_name, start_date, end_date, is_current, is_active) VALUES (?, ?, ?, 1, 1)');
$stmt->execute(['2026-27', '2026-04-01', '2027-03-31']);

// Insert sanctioned leaves for 2026-27
$ayId = $db->lastInsertId();
$stmt = $db->prepare('INSERT IGNORE INTO sanctioned_leaves (academic_year_id, leave_type_id, sanctioned_days, applicable_to) VALUES (?, ?, ?, "ALL_FACULTY")');
$types = $db->query("SELECT id FROM leave_types WHERE leave_code IN ('CL','EL','PL','ML')")->fetchAll();
$sanctioned = ['CL' => 12, 'EL' => 30, 'PL' => 15, 'ML' => 10];
foreach ($types as $t) {
    if (isset($sanctioned[$t['leave_code']])) {
        $stmt->execute([$ayId, $t['id'], $sanctioned[$t['leave_code']]]);
    }
}

echo "Seeds completed successfully.\n";
