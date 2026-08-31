<?php
namespace App\Core;
use App\Repositories\UserRepository;
class Auth {
 public static function login(array $user): void { Session::regenerate(); Session::set('user',$user); Session::touch(); (new UserRepository())->updateLastLogin((int)$user['id']); }
 public static function logout(): void { Session::remove('user'); Session::destroy(); }
 public static function isLoggedIn(): bool { return Session::isLoggedIn(); }
 public static function currentUser(): ?array { return Session::user(); }
 public static function currentUserId(): int { return (int)(Session::user()['id']??0); }
 public static function requireLogin(): void { if(!Session::isLoggedIn()||Session::timeout()){ header('Location: '.APP_URL.'login'); exit; } Session::touch(); }
 public static function requireRole(string $role): void { self::requireLogin(); $u=Session::user(); if(($u['role']??'')!==$role){ http_response_code(403); exit('403 Forbidden'); } }
 public static function requireSuperAdmin(): void { self::requireLogin(); $u=Session::user(); if(($u['role']??'')!=='SUPER_ADMIN'){ http_response_code(403); exit('403 Forbidden'); } }
 public static function isSuperAdmin(): bool { $u=Session::user(); return ($u['role']??'')==='SUPER_ADMIN'; }
 public static function isViewer(): bool { $u=Session::user(); return ($u['role']??'')==='VIEWER'; }
 public static function isFaculty(): bool { $u=Session::user(); return ($u['role']??'')==='FACULTY'; }
 public static function canViewFacultyData(): bool { $u=Session::user(); if(!$u) return false; if($u['role']==='SUPER_ADMIN') return true; if($u['role']==='VIEWER') return true; if($u['role']==='FACULTY') return \App\Services\PermissionService::hasPermission($u['id'],'FACULTY_SELF_VIEW'); return false; }
}
