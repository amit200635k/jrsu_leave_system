<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Security;
use App\Core\Request;
use App\Core\Csrf;
use App\Repositories\DepartmentRepository;
use App\Services\AuditService;

class DepartmentController
{
    public function index(): void
    {
        Auth::requireLogin();
        view('departments/index');
    }

    public function create(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        view('departments/create');
    }

    public function store(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        Csrf::check();
        $data = Security::sanitizeArray($_POST);
        $repo = new DepartmentRepository();
        if ($repo->findByCode($data['department_code'])) {
            $_SESSION['error'] = 'Department code already exists.';
            redirect(APP_URL . 'departments/create');
        }
        $id = $repo->create($data); AuditService::log('DEPARTMENT_CREATED', 'departments', ['record_id' => $id]);
        redirect(APP_URL . 'departments');
    }

    public function edit(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        $id = (int)(Request::input('id') ?? 0);
        $repo = new DepartmentRepository();
        $dept = $repo->find($id);
        if (!$dept) { Security::errorResponse('Not found', 404); }
        view('departments/edit', ['department' => $dept]);
    }

    public function update(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        Csrf::check();
        $id = (int)($_POST['id'] ?? 0);
        $repo = new DepartmentRepository();
        $repo->update($id, Security::sanitizeArray($_POST));
        AuditService::log('DEPARTMENT_UPDATED', 'departments', ['record_id' => $id]);
        redirect(APP_URL . 'departments');
    }

    public function deactivate(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        Csrf::check();
        $id = (int)(Request::input('id') ?? Request::input('id') ?? 0);
        $repo = new DepartmentRepository();
        $repo->deactivate($id);
        AuditService::log('DEPARTMENT_DEACTIVATED', 'departments', ['record_id' => $id]);
        redirect(APP_URL . 'departments');
    }
}
