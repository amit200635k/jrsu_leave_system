<?php
namespace App\Services;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Csrf;
use App\Core\Security;
use App\Repositories\LeaveRepository;
use App\Repositories\FacultyRepository;
use App\Repositories\AcademicYearRepository;
use App\Repositories\SanctionedLeaveRepository;
use App\Repositories\AuditLogRepository;

class LeaveService
{
    public static function validateLeave(array $data): array
    {
        $errors = [];
        if (empty($data['faculty_id'])) $errors['faculty_id'] = 'Faculty is required.';
        if (empty($data['academic_year_id'])) $errors['academic_year_id'] = 'Academic year is required.';
        if (empty($data['leave_type_id'])) $errors['leave_type_id'] = 'Leave type is required.';
        if (empty($data['from_date'])) $errors['from_date'] = 'From date is required.';
        if (empty($data['to_date'])) $errors['to_date'] = 'To date is required.';
        return $errors;
    }

    public static function calculateDays(string $from, string $to): int
    {
        $fromDate = new \DateTime($from);
        $toDate = new \DateTime($to);
        return (int)$fromDate->diff($toDate)->days + 1;
    }

    public static function createLeave(array $data, array $user): array
    {
        $errors = self::validateLeave($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $facultyId = (int)$data['faculty_id'];
        $fromDate = $data['from_date'];
        $toDate = $data['to_date'];
        $today = date('Y-m-d');
        error_log("LeaveService: from=$fromDate to=$toDate today=$today");
        if ($fromDate > $today || $toDate > $today) {
            return ['success' => false, 'errors' => ['dates' => 'Future dates not allowed. Max date is today ('.$today.').']];
        }
        if ($fromDate > $toDate) {
            return ['success' => false, 'errors' => ['dates' => 'From date cannot be after To date.']];
        }

        $days = self::calculateDays($fromDate, $toDate);
        if ($days <= 0) {
            return ['success' => false, 'errors' => ['days' => 'Invalid date range.']];
        }

        $db = Database::getPDO();
        $faculty = (new FacultyRepository())->find($facultyId);
        if (!$faculty || !$faculty['is_active']) {
            return ['success' => false, 'errors' => ['faculty_id' => 'Faculty not found or inactive.']];
        }

        $ayRepo = new AcademicYearRepository();
        $ay = $ayRepo->find((int)$data['academic_year_id']);
        if (!$ay || !$ay['is_active']) {
            return ['success' => false, 'errors' => ['academic_year_id' => 'Academic year not found or inactive.']];
        }
        if ($fromDate < $ay['start_date'] || $toDate > $ay['end_date']) {
            return ['success' => false, 'errors' => ['dates' => 'Leave dates must be within the academic year.']];
        }

        $ltRepo = new \App\Repositories\LeaveTypeRepository();
        $lt = $ltRepo->find((int)$data['leave_type_id']);
        if (!$lt || !$lt['is_active']) {
            return ['success' => false, 'errors' => ['leave_type_id' => 'Leave type not found or inactive.']];
        }

        $leaveRepo = new LeaveRepository();
        if ($leaveRepo->hasOverlap($facultyId, $fromDate, $toDate)) {
            return ['success' => false, 'errors' => ['overlap' => 'Leave dates overlap with existing leave.']];
        }

        $slRepo = new SanctionedLeaveRepository();
        $sl = $slRepo->getByYearAndType((int)$data['academic_year_id'], (int)$data['leave_type_id']);
        if (!$sl) {
            return ['success' => false, 'errors' => ['leave_type_id' => 'No sanctioned leave configured for this type/year.']];
        }

        $taken = $leaveRepo->getTakenDays($facultyId, (int)$data['academic_year_id'], (int)$data['leave_type_id']);
        if ($taken + $days > (int)$sl['sanctioned_days']) {
            return ['success' => false, 'errors' => ['days' => 'Exceeds sanctioned leave days.']];
        }

        $db->beginTransaction();
        try {
            $id = $leaveRepo->create([
                'faculty_id' => $facultyId,
                'academic_year_id' => (int)$data['academic_year_id'],
                'leave_type_id' => (int)$data['leave_type_id'],
                'from_date' => $fromDate,
                'to_date' => $toDate,
                'number_of_days' => $days,
                'remarks' => $data['remarks'] ?? null,
                'entered_by' => $user['id'],
            ]);
            $auditRepo = new AuditLogRepository();
            $auditRepo->create([
                'action' => 'LEAVE_CREATED',
                'module' => 'leave_management',
                'record_id' => $id,
                'old_values' => null,
                'new_values' => json_encode(['faculty_id' => $facultyId, 'leave_type_id' => $data['leave_type_id'], 'days' => $days]),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            ]);
            $db->commit();
            return ['success' => true, 'message' => 'Leave record created.', 'id' => $id];
        } catch (\Exception $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Failed to create leave record.'];
        }
    }

    public static function deleteLeave(int $id, array $user): array
    {
        $db = Database::getPDO();
        $db->beginTransaction();
        try {
            $leaveRepo = new LeaveRepository();
            $leave = $leaveRepo->find($id);
            if (!$leave) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Leave not found.'];
            }
            if (!PermissionService::canAccessLeave($user, $id)) {
                $db->rollBack();
                return ['success' => false, 'message' => 'Access denied.'];
            }
            $stmt = $db->prepare("UPDATE leaves SET is_deleted = 1 WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $auditRepo = new AuditLogRepository();
            $auditRepo->create([
                'action' => 'LEAVE_DELETED',
                'module' => 'leave_management',
                'record_id' => $id,
                'old_values' => json_encode($leave),
                'new_values' => null,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            ]);
            $db->commit();
            return ['success' => true, 'message' => 'Leave deleted.'];
        } catch (\Exception $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Failed to delete leave.'];
        }
    }
}
