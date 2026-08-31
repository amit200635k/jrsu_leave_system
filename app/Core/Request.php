<?php
namespace App\Core;
class Request {
 public static function uri(): string { return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'; }
 public static function method(): string { return $_SERVER['REQUEST_METHOD'] ?? 'GET'; }
 public static function input(string $k,$d=null){ return $_POST[$k] ?? $_GET[$k] ?? $d; }
 public static function all(): array { return array_merge($_GET,$_POST); }
 public static function json(): array { return json_decode(file_get_contents('php://input'),true)?:[]; }
 public static function segments(): array {
  $uri=trim(self::uri(),'/');
  $parts=explode('/',$uri);
  $base=['jrsu_leave_system','public'];
  foreach($base as $b){ if(($parts[0]??'')===$b) array_shift($parts); }
  if(($parts[0]??'')==='index.php') array_shift($parts);
  return array_values(array_filter($parts));
 }
 public static function segment(int $i): ?string { $s=self::segments(); return $s[$i-1]??null; }
 public static function getPage(): string { return self::segment(1)?:'dashboard'; }
 public static function getAction(): string { return self::segment(2)?:'index'; }
}
