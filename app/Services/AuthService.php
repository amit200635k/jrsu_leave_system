<?php
namespace App\Services;

use App\Core\Auth;
use App\Core\RateLimiter;
use App\Core\Database;
use App\Repositories\UserRepository;

class AuthService
{
    public static function authenticate(string $username, string $password, string $captcha = ''): array
    {
        if (RateLimiter::isLocked($username)) {
            return ['success' => false, 'message' => 'Account locked. Try again later.'];
        }
        $user = (new UserRepository())->findByUsername($username);
        if (!$user) {
            RateLimiter::recordAttempt($username, false);
            return ['success' => false, 'message' => 'Invalid credentials.'];
        }
        if (!password_verify($password, $user['password_hash'])) {
            RateLimiter::recordAttempt($username, false);
            (new UserRepository())->incrementFailedLogin($username);
            return ['success' => false, 'message' => 'Invalid credentials.'];
        }
        if (!$user['is_active']) {
            return ['success' => false, 'message' => 'Account deactivated.'];
        }
        RateLimiter::recordAttempt($username, true);
        (new UserRepository())->resetFailedLogin($username);
        Auth::login($user);
        return ['success' => true, 'message' => 'Login successful.', 'user' => $user];
    }

    public static function changePassword(int $userId, string $oldPass, string $newPass): array
    {
        $user = (new UserRepository())->find($userId);
        if (!$user || !password_verify($oldPass, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Current password is incorrect.'];
        }
        if (strlen($newPass) < 12) {
            return ['success' => false, 'message' => 'Password must be at least 12 characters.'];
        }
        $hash = password_hash($newPass, PASSWORD_ARGON2ID);
        $db = Database::getPDO();
        $stmt = $db->prepare("UPDATE users SET password_hash = :hash, password_changed_at = NOW() WHERE id = :id");
        $stmt->execute([':hash' => $hash, ':id' => $userId]);
        return ['success' => true, 'message' => 'Password changed successfully.'];
    }

    public static function getDashStats(): array
    {
        $db = Database::getPDO();
        $stats = [];
        $stats['total_departments'] = (int)$db->query("SELECT COUNT(*) FROM departments WHERE is_active=1")->fetchColumn();
        $stats['total_faculty'] = (int)$db->query("SELECT COUNT(*) FROM faculty WHERE is_active = 1")->fetchColumn();
        $stats['total_leave_types'] = (int)$db->query("SELECT COUNT(*) FROM leave_types WHERE is_active = 1")->fetchColumn();
        $stats['total_academic_years'] = (int)$db->query("SELECT COUNT(*) FROM academic_years WHERE is_active=1")->fetchColumn();
        $stats['total_users'] = (int)$db->query("SELECT COUNT(*) FROM users WHERE is_active=1")->fetchColumn();
        $current = $db->query("SELECT * FROM academic_years WHERE is_current = 1 AND is_active = 1 LIMIT 1")->fetch();
        $stats['current_year'] = $current['year_name'] ?? 'N/A';
        $stats['current_year_id'] = $current['id'] ?? 0;
        $stats['total_leave_entries'] = (int)$db->query("SELECT COUNT(*) FROM leaves WHERE is_deleted=0")->fetchColumn();
        $stats['total_leave_days'] = (int)$db->query("SELECT COALESCE(SUM(number_of_days),0) FROM leaves WHERE is_deleted=0")->fetchColumn();
        $stats['leaves_this_month'] = (int)$db->query("SELECT COUNT(*) FROM leaves WHERE is_deleted=0 AND DATE_FORMAT(from_date,'%Y-%m')=DATE_FORMAT(CURDATE(),'%Y-%m')")->fetchColumn();
        $stats['leaves_this_year'] = (int)$db->query("SELECT COUNT(*) FROM leaves WHERE is_deleted=0 AND YEAR(from_date)=YEAR(CURDATE())")->fetchColumn();
        // Top leave taker
        $top = $db->query("SELECT f.id, f.full_name, f.employee_id, d.department_name, COALESCE(SUM(l.number_of_days),0) as total FROM faculty f LEFT JOIN leaves l ON f.id=l.faculty_id AND l.is_deleted=0 LEFT JOIN departments d ON f.department_id=d.id WHERE f.is_active=1 GROUP BY f.id ORDER BY total DESC LIMIT 1")->fetch();
        $stats['top_taker'] = $top ?: ['full_name'=>'N/A','employee_id'=>'-','total'=>0,'department_name'=>'-'];
        // Least leave taker (with at least 1 faculty, including 0)
        $least = $db->query("SELECT f.id, f.full_name, f.employee_id, d.department_name, COALESCE(SUM(l.number_of_days),0) as total FROM faculty f LEFT JOIN leaves l ON f.id=l.faculty_id AND l.is_deleted=0 LEFT JOIN departments d ON f.department_id=d.id WHERE f.is_active=1 GROUP BY f.id ORDER BY total ASC LIMIT 1")->fetch();
        $stats['least_taker'] = $least ?: ['full_name'=>'N/A','employee_id'=>'-','total'=>0,'department_name'=>'-'];
        // Most/least leave type
        $mostType = $db->query("SELECT lt.leave_code, lt.leave_name, COALESCE(SUM(l.number_of_days),0) as total, COUNT(l.id) as cnt FROM leave_types lt LEFT JOIN leaves l ON lt.id=l.leave_type_id AND l.is_deleted=0 WHERE lt.is_active=1 GROUP BY lt.id ORDER BY total DESC LIMIT 1")->fetch();
        $stats['most_type'] = $mostType ?: ['leave_code'=>'-','leave_name'=>'N/A','total'=>0,'cnt'=>0];
        $leastType = $db->query("SELECT lt.leave_code, lt.leave_name, COALESCE(SUM(l.number_of_days),0) as total, COUNT(l.id) as cnt FROM leave_types lt LEFT JOIN leaves l ON lt.id=l.leave_type_id AND l.is_deleted=0 WHERE lt.is_active=1 GROUP BY lt.id ORDER BY total ASC LIMIT 1")->fetch();
        $stats['least_type'] = $leastType ?: ['leave_code'=>'-','leave_name'=>'N/A','total'=>0,'cnt'=>0];
        // Month with most/least leaves
        $mostMonth = $db->query("SELECT DATE_FORMAT(from_date,'%Y-%m') as mon, COUNT(*) as cnt, COALESCE(SUM(number_of_days),0) as days FROM leaves WHERE is_deleted=0 GROUP BY mon ORDER BY cnt DESC LIMIT 1")->fetch();
        $stats['most_month'] = $mostMonth ?: ['mon'=>'-','cnt'=>0,'days'=>0];
        $leastMonth = $db->query("SELECT DATE_FORMAT(from_date,'%Y-%m') as mon, COUNT(*) as cnt, COALESCE(SUM(number_of_days),0) as days FROM leaves WHERE is_deleted=0 GROUP BY mon ORDER BY cnt ASC LIMIT 1")->fetch();
        $stats['least_month'] = $leastMonth ?: ['mon'=>'-','cnt'=>0,'days'=>0];
        // Chart data: leaves by type
        $byType = $db->query("SELECT lt.leave_code, COALESCE(SUM(l.number_of_days),0) as total FROM leave_types lt LEFT JOIN leaves l ON lt.id=l.leave_type_id AND l.is_deleted=0 WHERE lt.is_active=1 GROUP BY lt.id ORDER BY lt.leave_code")->fetchAll();
        $stats['chart_by_type_labels'] = array_column($byType, 'leave_code');
        $stats['chart_by_type_data'] = array_map('intval', array_column($byType, 'total'));
        // Leaves by department
        $byDept = $db->query("SELECT d.department_name, COALESCE(SUM(l.number_of_days),0) as total FROM departments d LEFT JOIN faculty f ON f.department_id=d.id AND f.is_active=1 LEFT JOIN leaves l ON f.id=l.faculty_id AND l.is_deleted=0 WHERE d.is_active=1 GROUP BY d.id ORDER BY d.department_name")->fetchAll();
        $stats['chart_by_dept_labels'] = array_column($byDept, 'department_name');
        $stats['chart_by_dept_data'] = array_map('intval', array_column($byDept, 'total'));
        // Monthly trend last 6 months
        $trend = $db->query("SELECT DATE_FORMAT(from_date,'%Y-%m') as mon, COUNT(*) as cnt FROM leaves WHERE is_deleted=0 AND from_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY mon ORDER BY mon")->fetchAll();
        $stats['trend_labels'] = array_column($trend, 'mon');
        $stats['trend_data'] = array_map('intval', array_column($trend, 'cnt'));
        if(empty($stats['trend_labels'])){ $stats['trend_labels']=['No data']; $stats['trend_data']=[0]; }
        // Faculty by dept pie
        $facByDept = $db->query("SELECT d.department_name, COUNT(f.id) as cnt FROM departments d LEFT JOIN faculty f ON f.department_id=d.id AND f.is_active=1 WHERE d.is_active=1 GROUP BY d.id")->fetchAll();
        $stats['fac_dept_labels'] = array_column($facByDept, 'department_name');
        $stats['fac_dept_data'] = array_map('intval', array_column($facByDept, 'cnt'));
        // Recent leaves
        $stats['recent_leaves'] = $db->query("SELECT l.*, f.full_name, f.employee_id, lt.leave_code FROM leaves l JOIN faculty f ON l.faculty_id=f.id JOIN leave_types lt ON l.leave_type_id=lt.id WHERE l.is_deleted=0 ORDER BY l.created_at DESC LIMIT 5")->fetchAll();
        // Top 5 faculty by leaves
        $stats['top5_faculty'] = $db->query("SELECT f.full_name, f.employee_id, d.department_name, COALESCE(SUM(l.number_of_days),0) as total FROM faculty f LEFT JOIN leaves l ON f.id=l.faculty_id AND l.is_deleted=0 LEFT JOIN departments d ON f.department_id=d.id WHERE f.is_active=1 GROUP BY f.id ORDER BY total DESC LIMIT 5")->fetchAll();
        return $stats;
    }
}
