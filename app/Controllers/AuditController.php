<?php
namespace App\Controllers;
use App\Core\Auth; use App\Services\PermissionService;
class AuditController {
 public function index(): void { Auth::requireLogin(); PermissionService::requireSuperAdmin(); view('audit/index'); }
}
