<?php
namespace App\Core;
class Session {
 public static function start(): void { if(session_status()===PHP_SESSION_NONE){ ini_set('session.cookie_httponly','1'); ini_set('session.use_strict_mode','1'); session_start(); } }
 public static function regenerate(): void { self::start(); session_regenerate_id(true); }
 public static function set(string $k,$v): void { self::start(); $_SESSION[$k]=$v; }
 public static function get(string $k,$d=null){ self::start(); return $_SESSION[$k]??$d; }
 public static function remove(string $k): void { self::start(); unset($_SESSION[$k]); }
 public static function destroy(): void { self::start(); $_SESSION=[]; if(ini_get('session.use_cookies')){ $p=session_get_cookie_params(); setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']); } session_destroy(); }
 public static function user(): ?array { return self::get('user'); }
 public static function isLoggedIn(): bool { self::start(); return isset($_SESSION['user']) && is_array($_SESSION['user']); }
 public static function timeout(): bool { self::start(); if(!isset($_SESSION['last_activity'])) return false; if(time()-$_SESSION['last_activity']>SESSION_TIMEOUT){ self::destroy(); return true; } $_SESSION['last_activity']=time(); return false; }
 public static function touch(): void { self::start(); $_SESSION['last_activity']=time(); }
}
