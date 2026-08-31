<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Security;
use App\Core\Request;
use App\Core\Csrf;
use App\Repositories\LeaveTypeRepository;
use App\Services\AuditService;

class LeaveTypeController
{
    public function index(): void
    {
        Auth::requireLogin();
        view('leave-types/index');
    }

    public function create(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        view('leave-types/create');
    }

    public function store(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        Csrf::check();
        $data = Security::sanitizeArray($_POST);
        $repo = new LeaveTypeRepository();
        if ($repo->findByCode($data['leave_code'])) {
            $_SESSION['error'] = 'Leave code already exists.';
            redirect(APP_URL . 'leave-types/create');
        }
        $repo->create($data);
        AuditService::log('LEAVE_TYPE_CREATED', 'leave_types', ['record_id' => $id]);
        redirect(APP_URL . 'leave-types');
    }

    public function edit(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        $id = (int)(Request::input('id') ?? 0);
        $repo = new LeaveTypeRepository();
        $lt = $repo->find($id);
        if (!$lt) { Security::errorResponse('Not found', 404); }
        view('leave-types/edit', ['leaveType' => $lt]);
    }

    public function update(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        Csrf::check();
        $id = (int)($_POST['id'] ?? 0);
        $repo = new LeaveTypeRepository();
        $repo->update($id, Security::sanitizeArray($_POST));
        AuditService::log('LEAVE_TYPE_UPDATED', 'leave_types', ['record_id' => $id]);
        redirect(APP_URL . 'leave-types');
    }

    public function deactivate(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        Csrf::check();
        $id = (int)(Request::input('id') ?? Request::input('id') ?? 0);
        $repo = new LeaveTypeRepository();
        $repo->deactivate($id);
        AuditService::log('LEAVE_TYPE_DEACTIVATED', 'leave_types', ['record_id' => $id]);
        redirect(APP_URL . 'leave-types');
    }
}
