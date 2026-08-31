<?php
namespace App\Controllers;
use App\Core\Auth; use App\Core\Security; use App\Core\Request; use App\Core\Csrf;
use App\Repositories\PermissionRepository; use App\Repositories\UserRepository; use App\Services\AuditService; use App\Core\Database;
class PermissionController {
 public function index(): void { Auth::requireLogin(); \App\Services\PermissionService::requireSuperAdmin(); view('permissions/index',['users'=>(new UserRepository())->getAll(),'permissions'=>(new PermissionRepository())->getAll()]); }
 public function show(): void { Auth::requireLogin(); \App\Services\PermissionService::requireSuperAdmin(); $uid=(int)(Request::segment(3)??Request::input('user_id')??0); $pr=new PermissionRepository(); view('permissions/manage',['user'=>(new UserRepository())->find($uid),'permissions'=>$pr->getAll(),'userPermissions'=>$pr->getUserPermissionCodes($uid)]); }
 public function update(): void { Auth::requireLogin(); \App\Services\PermissionService::requireSuperAdmin(); Csrf::check(); $uid=(int)($_POST['user_id']??0); $selected=$_POST['permissions']??[]; $pr=new PermissionRepository(); $old=$pr->getUserPermissionCodes($uid); $db=Database::getPDO(); $db->beginTransaction(); try{ $all=$pr->getAll(); foreach($all as $p){ $pid=(int)$p['id']; $code=$p['permission_code']; $should=in_array($code,$selected)||in_array((string)$pid,$selected); $has=in_array($code,$old); if($should && !$has) $pr->grantPermission($uid,$pid,Auth::currentUser()['id']); if(!$should && $has) $pr->revokePermission($uid,$pid); } $new=$pr->getUserPermissionCodes($uid); AuditService::logPermissionChange(Auth::currentUser()['id'],$uid,$old,$new); $db->commit(); }catch(\Exception $e){ $db->rollBack(); } redirect(APP_URL.'permissions'); }
}
