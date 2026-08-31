<?php
namespace App\Controllers;
use App\Core\Auth; use App\Core\Security; use App\Core\Request; use App\Core\Csrf;
use App\Repositories\UserRepository; use App\Services\AuditService;
class UserController {
 public function index(): void { Auth::requireLogin(); \App\Services\PermissionService::requireSuperAdmin(); view('users/index'); }
 public function create(): void { Auth::requireLogin(); \App\Services\PermissionService::requireSuperAdmin(); view('users/create',['faculties'=>(new UserRepository())->getFacultiesWithoutUser()]); }
 public function store(): void { Auth::requireLogin(); \App\Services\PermissionService::requireSuperAdmin(); Csrf::check(); $d=Security::sanitizeArray($_POST); if((new UserRepository())->findByUsername($d['username'])){ $_SESSION['error']='Username exists'; redirect(APP_URL.'users/create'); } (new UserRepository())->create($d); AuditService::log('USER_CREATED','users',['record_id'=>0]); redirect(APP_URL.'users'); }
 public function edit(): void { Auth::requireLogin(); \App\Services\PermissionService::requireSuperAdmin(); $id=(int)(Request::input('id')??0); $u=(new UserRepository())->find($id); if(!$u) Security::errorResponse('Not found',404); view('users/edit',['user'=>$u]); }
 public function update(): void { Auth::requireLogin(); \App\Services\PermissionService::requireSuperAdmin(); Csrf::check(); $id=(int)($_POST['id']??0); (new UserRepository())->update($id,Security::sanitizeArray($_POST)); AuditService::log('USER_UPDATED','users',['record_id'=>$id]); redirect(APP_URL.'users'); }
 public function deactivate(): void { Auth::requireLogin(); \App\Services\PermissionService::requireSuperAdmin(); Csrf::check(); $id=(int)(Request::input('id')??Request::input('id')??0); (new UserRepository())->deactivate($id); AuditService::log('USER_DEACTIVATED','users',['record_id'=>$id]); redirect(APP_URL.'users'); }
}
