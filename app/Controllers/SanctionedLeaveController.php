<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Security;
use App\Core\Request;
use App\Core\Csrf;
use App\Repositories\AcademicYearRepository;
use App\Repositories\SanctionedLeaveRepository;
use App\Repositories\LeaveTypeRepository;
use App\Services\AuditService;

class SanctionedLeaveController
{
    public function index(): void { Auth::requireLogin(); view('sanctioned-leaves/index'); }
    public function create(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); $ayRepo = new AcademicYearRepository(); $ltRepo = new LeaveTypeRepository(); view('sanctioned-leaves/create', ['years' => $ayRepo->getActiveList(), 'types' => $ltRepo->getActiveList()]); }
    public function store(): void
    {
        Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); Csrf::check();
        $data = Security::sanitizeArray($_POST);
        $repo = new SanctionedLeaveRepository();
        if ($repo->getByYearAndType((int)$data['academic_year_id'], (int)$data['leave_type_id'])) { $_SESSION['error'] = 'Already exists for this year/type.'; redirect(APP_URL . 'sanctioned-leaves/create'); }
        $repo->create($data);
        AuditService::log('SANCTIONED_LEAVE_CREATED', 'sanctioned_leaves', ['record_id' => $id]);
        redirect(APP_URL . 'sanctioned-leaves');
    }
    public function edit(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); $id = (int)(Request::input('id') ?? 0); $repo = new SanctionedLeaveRepository(); $sl = $repo->find($id); if (!$sl) { Security::errorResponse('Not found', 404); } $ayRepo = new AcademicYearRepository(); $ltRepo = new LeaveTypeRepository(); view('sanctioned-leaves/edit', ['sl' => $sl, 'years' => $ayRepo->getActiveList(), 'types' => $ltRepo->getActiveList()]); }
    public function update(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); Csrf::check(); $id = (int)($_POST['id'] ?? 0); (new SanctionedLeaveRepository())->update($id, Security::sanitizeArray($_POST)); AuditService::log('SANCTIONED_LEAVE_UPDATED', 'sanctioned_leaves', ['record_id' => $id]); redirect(APP_URL . 'sanctioned-leaves'); }
    public function deactivate(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); Csrf::check(); $id = (int)(Request::input('id') ?? Request::input('id') ?? 0); (new SanctionedLeaveRepository())->deactivate($id); AuditService::log('SANCTIONED_LEAVE_DEACTIVATED', 'sanctioned_leaves', ['record_id' => $id]); redirect(APP_URL . 'sanctioned-leaves'); }
}
