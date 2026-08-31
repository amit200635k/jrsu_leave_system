<?php
if(!defined('APP_PATH')) define('APP_PATH', dirname(__DIR__));
require_once APP_PATH . '/vendor/autoload.php';
if(file_exists(APP_PATH.'/.env')){ $lines=file(APP_PATH.'/.env',FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES); foreach($lines as $l){ if(str_starts_with(trim($l),'#')) continue; if(!str_contains($l,'=')) continue; [$k,$v]=explode('=',$l,2); $k=trim($k); $v=trim($v); if(!getenv($k)) putenv("$k=$v"); $_ENV[$k]=$v; } }
require_once APP_PATH . '/app/Config/constants.php';
require_once APP_PATH . '/app/Config/database.php';
require_once APP_PATH . '/app/Config/security.php';
require_once APP_PATH . '/app/Helpers/response.php';
require_once APP_PATH . '/app/Helpers/auth.php';
date_default_timezone_set(APP_TIMEZONE);
