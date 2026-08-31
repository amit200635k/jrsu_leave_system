<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Security;
use App\Core\Request;
use App\Repositories\DepartmentRepository;
use App\Repositories\FacultyRepository;
use App\Repositories\LeaveTypeRepository;
use App\Repositories\AcademicYearRepository;
use App\Repositories\SanctionedLeaveRepository;
use App\Repositories\LeaveRepository;
use App\Repositories\UserRepository;
use App\Repositories\AuditLogRepository;
class ApiController {
 public function handle(): void {
  Auth::requireLogin();
  $res = Request::segment(2);
  $p = Request::all();
  $data = null;
   switch($res){
    case 'departments': $data=(new DepartmentRepository())->getForDatatable($p); break;
    case 'faculty': $data=(new FacultyRepository())->getForDatatable($p); break;
    case 'faculty-list': $deptId = isset($p['department_id']) && $p['department_id']!=='' ? (int)$p['department_id'] : null; $data=(new FacultyRepository())->getActiveForDept($deptId); break;
    case 'leave-types': $data=(new LeaveTypeRepository())->getForDatatable($p); break;
    case 'academic-years': $data=(new AcademicYearRepository())->getForDatatable($p); break;
    case 'sanctioned-leaves': $data=(new SanctionedLeaveRepository())->getForDatatable($p); break;
    case 'leaves': $data=(new LeaveRepository())->getForDatatable($p); break;
    case 'users': $data=(new UserRepository())->getAllForDatatable($p); break;
    case 'audit-logs': $data=(new AuditLogRepository())->getForDatatable($p); break;
    default: Security::errorResponse('Resource not found',404);
   }
  Security::jsonResponse($data);
 }
}
