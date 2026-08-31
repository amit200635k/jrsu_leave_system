<?php
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Security;
use App\Core\Request;
use App\Core\Csrf;
use App\Repositories\FacultyRepository;
use App\Repositories\AcademicYearRepository;
use App\Repositories\LeaveTypeRepository;
use App\Repositories\SanctionedLeaveRepository;
use App\Repositories\LeaveRepository;
use App\Services\LeaveService;
use App\Services\AuditService;
class LeaveController {
 public function index(): void { Auth::requireLogin(); view('leaves/index', ['years'=>(new AcademicYearRepository())->getActiveList(), 'faculty'=>(new FacultyRepository())->getActiveForDept()]); }
 public function create(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); view('leaves/create', ['years'=>(new AcademicYearRepository())->getActiveList(), 'departments'=>(new \App\Repositories\DepartmentRepository())->getAll(), 'faculty'=>(new FacultyRepository())->getActiveForDept(), 'types'=>(new LeaveTypeRepository())->getActiveList()]); }
 public function store(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); Csrf::check(); $data=Security::sanitizeArray($_POST); $user=Auth::currentUser(); $result=LeaveService::createLeave($data,$user); if(!$result['success']){ $msg=$result['message']??''; if(empty($msg) && !empty($result['errors'])) $msg=implode(', ', $result['errors']); if(empty($msg)) $msg='Failed to create leave.'; $_SESSION['error']=$msg; if(!empty($result['errors'])) $_SESSION['errors']=$result['errors']; redirect(APP_URL.'leaves/create'); } AuditService::log('LEAVE_CREATED','leaves',['record_id'=>$result['id']]); redirect(APP_URL.'leaves'); }
 public function show(): void { Auth::requireLogin(); $id=(int)(Request::input('id')??0); $leave=(new LeaveRepository())->find($id); if(!$leave) Security::errorResponse('Not found',404); $user=Auth::currentUser(); if(!\App\Services\PermissionService::canAccessLeave($user,$id)) Security::errorResponse('Access denied',403); view('leaves/show',['leave'=>$leave]); }
 public function edit(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); $id=(int)(Request::input('id')??0); $leave=(new LeaveRepository())->find($id); if(!$leave) Security::errorResponse('Not found',404); $fac=(new FacultyRepository())->find($leave['faculty_id']); $deptId=$fac['department_id']??null; view('leaves/edit',['leave'=>$leave,'years'=>(new AcademicYearRepository())->getActiveList(),'departments'=>(new \App\Repositories\DepartmentRepository())->getAll(),'faculty'=>($deptId?(new FacultyRepository())->getActiveForDept((int)$deptId):(new FacultyRepository())->getActiveForDept()),'selectedDept'=>$deptId,'types'=>(new LeaveTypeRepository())->getActiveList()]); }
 public function update(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); Csrf::check(); $id=(int)($_POST['id']??0); $data=Security::sanitizeArray($_POST); $data['number_of_days']=LeaveService::calculateDays($data['from_date'],$data['to_date']); (new LeaveRepository())->update($id,$data); AuditService::log('LEAVE_UPDATED','leaves',['record_id'=>$id]); redirect(APP_URL.'leaves'); }
 public function deactivate(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); Csrf::check(); $id=(int)(Request::input('id')??Request::input('id')??0); $result=LeaveService::deleteLeave($id,Auth::currentUser()); redirect(APP_URL.'leaves'); }
}
