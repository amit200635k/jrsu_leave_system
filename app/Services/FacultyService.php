<?php
namespace App\Services;

use App\Core\Database;
use App\Repositories\FacultyRepository;
use App\Repositories\UserRepository;

class FacultyService
{
    public static function getDashboardStats(): array
    {
        $db = Database::getPDO();
        $stats['total_departments'] = (int)$db->query("SELECT COUNT(*) FROM departments WHERE is_active = 1")->fetchColumn();
        $stats['total_faculty'] = (int)$db->query("SELECT COUNT(*) FROM faculty WHERE is_active = 1")->fetchColumn();
        $stats['total_leave_types'] = (int)$db->query("SELECT COUNT(*) FROM leave_types WHERE is_active = 1")->fetchColumn();
        $current = $db->query("SELECT * FROM academic_years WHERE is_current = 1 AND is_active = 1 LIMIT 1")->fetch();
        $stats['current_year'] = $current['year_name'] ?? 'N/A';
        $stats['total_leave_entries'] = (int)$db->query("SELECT COUNT(*) FROM leaves")->fetchColumn();
        return $stats;
    }

    public static function getFacultyLeaveSummary(): array
    {
        $db = Database::getPDO();
        $stmt = $db->query("SELECT f.id, f.full_name, f.employee_id, COUNT(l.id) as leave_count FROM faculty f LEFT JOIN leaves l ON f.id = l.faculty_id WHERE f.is_active = 1 GROUP BY f.id ORDER BY f.full_name");
        return $stmt->fetchAll();
    }
}
