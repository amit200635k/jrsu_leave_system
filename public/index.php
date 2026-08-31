<?php
require_once __DIR__ . '/../bootstrap/app.php';
use App\Core\Request;
use App\Core\Security;
use App\Core\Session;
use App\Core\Auth;
Security::sendHeaders();
Session::start();
if (Session::isLoggedIn() && Session::timeout()) { Session::destroy(); header('Location: ' . APP_URL . 'login'); exit; }
Session::touch();
$segments = Request::segments();
$page = $segments[0] ?? 'dashboard';
$s1 = $segments[1] ?? null;
$s2 = $segments[2] ?? null;
$publicPages = ['login'];
if (!in_array($page, $publicPages) && !Auth::isLoggedIn()) { header('Location: ' . APP_URL . 'login'); exit; }
$controllerMap = [
    'departments' => 'DepartmentController',
    'faculty' => 'FacultyController',
    'leave-types' => 'LeaveTypeController',
    'academic-years' => 'AcademicYearController',
    'sanctioned-leaves' => 'SanctionedLeaveController',
    'leaves' => 'LeaveController',
    'reports' => 'ReportController',
    'users' => 'UserController',
    'permissions' => 'PermissionController',
    'audit-logs' => 'AuditController',
    'dashboard' => 'DashboardController',
];
if ($page === 'api') { require_once __DIR__ . '/../app/Controllers/ApiController.php'; (new \App\Controllers\ApiController())->handle(); exit; }
if ($page === 'account') { require_once __DIR__ . '/../app/Controllers/AccountController.php'; $c=new \App\Controllers\AccountController(); $act = $s1 ?? 'password'; if($act==='password' && Request::method()==='GET') $c->password(); else $c->updatePassword(); exit; }
if ($page === 'login') { require_once __DIR__ . '/../app/Controllers/AuthController.php'; $c=new \App\Controllers\AuthController(); $act = $s1 ?? 'login'; if($act==='do-login') $c->doLogin(); elseif($act==='logout') $c->doLogout(); else $c->login(); exit; }
if ($page === 'my-dashboard') { require_once __DIR__ . '/../app/Controllers/DashboardController.php'; (new \App\Controllers\DashboardController())->facultyDashboard(); exit; }
if ($page === 'my-leaves') { require_once __DIR__ . '/../app/Controllers/DashboardController.php'; (new \App\Controllers\DashboardController())->myLeaves(); exit; }
if ($page === 'my-reports') { require_once __DIR__ . '/../app/Controllers/ReportController.php'; $c=new \App\Controllers\ReportController(); $act=$s1??'index'; if($act==='export') $c->myExport(); else $c->myReports(); exit; }
if ($page === 'reports') {
  require_once __DIR__ . '/../app/Controllers/ReportController.php'; $c=new \App\Controllers\ReportController();
  $act=$s1??'index';
  if($act==='faculty-summary') $c->facultySummary();
  elseif($act==='leave-balance') $c->leaveBalance();
  elseif($act==='leave-register') $c->leaveRegister();
  elseif($act==='faculty-detail') $c->facultyDetail();
  elseif($act==='export') $c->export();
  else $c->index();
  exit;
}
if ($page === 'permissions' && $s1==='user' && is_numeric($s2)) { $_GET['user_id']=$s2; require_once __DIR__ . '/../app/Controllers/PermissionController.php'; (new \App\Controllers\PermissionController())->show(); exit; }
if ($page === 'permissions' && $s1==='update') { require_once __DIR__ . '/../app/Controllers/PermissionController.php'; (new \App\Controllers\PermissionController())->update(); exit; }
// Handle RESTful routes for masters
if (isset($controllerMap[$page])) {
  $controllerName = $controllerMap[$page];
  $controllerFile = __DIR__ . '/../app/Controllers/' . $controllerName . '.php';
  require_once $controllerFile;
  $fullClass = "\App\Controllers\\" . $controllerName;
  $controller = new $fullClass();
  // Determine action and id
  if ($s1===null) { $controller->index(); exit; }
  if ($s1==='create') { $controller->create(); exit; }
  if ($s1==='store' && Request::method()==='POST') { $controller->store(); exit; }
  if (is_numeric($s1) && $s2==='edit') { $_GET['id']=$s1; $controller->edit(); exit; }
  if (is_numeric($s1) && $s2==='update') { $_POST['id']=$s1; $controller->update(); exit; }
  if (is_numeric($s1) && ($s2==='deactivate' || $s2==='delete')) { $_POST['id']=$s1; $_GET['id']=$s1; $controller->deactivate(); exit; }
  if (is_numeric($s1) && $s2===null) { $_GET['id']=$s1; $controller->show(); exit; }
  // Fallback for direct action names like index, create etc without id
  $act = $s1;
  switch($act){
    case 'index': $controller->index(); break;
    case 'create': $controller->create(); break;
    case 'store': $controller->store(); break;
    case 'edit': $controller->edit(); break;
    case 'update': $controller->update(); break;
    case 'deactivate': case 'delete': $controller->deactivate(); break;
    case 'show': $controller->show(); break;
    default: if(method_exists($controller,$act)) $controller->$act(); else $controller->index();
  }
  exit;
}
require_once __DIR__ . '/../app/Controllers/DashboardController.php'; (new \App\Controllers\DashboardController())->index();
