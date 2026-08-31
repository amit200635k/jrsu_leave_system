<?php
namespace App\Core;
use PDO; use PDOException;
class Database {
 private static ?PDO $instance=null;
 public static function connect(): PDO {
  if(self::$instance!==null) return self::$instance;
  $dsn=sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s',DB_HOST,DB_PORT,DB_DATABASE,DB_CHARSET);
  $opts=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];
  try{ self::$instance=new PDO($dsn,DB_USERNAME,DB_PASSWORD,$opts); }catch(PDOException $e){ if(defined('APP_DEBUG')&&APP_DEBUG) throw new \RuntimeException('DB failed: '.$e->getMessage()); throw new \RuntimeException('DB failed'); }
  return self::$instance;
 }
 public static function getPDO(): PDO { return self::connect(); }
}
