<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Security;
use App\Core\Request;
use App\Core\Csrf;
use App\Repositories\AcademicYearRepository;
use App\Services\AuditService;

class AcademicYearController
{
    public function index(): void { Auth::requireLogin(); view('academic-years/index'); }
    public function create(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); view('academic-years/create'); }
    public function store(): void
    {
        Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); Csrf::check();
        $data = Security::sanitizeArray($_POST);
        $repo = new AcademicYearRepository();
        if ($repo->isOverlapping($data['start_date'], $data['end_date'])) { $_SESSION['error'] = 'Academic year overlaps.'; redirect(APP_URL . 'academic-years/create'); }
        $repo->create($data);
        AuditService::log('ACADEMIC_YEAR_CREATED', 'academic_years', ['record_id' => $id]);
        redirect(APP_URL . 'academic-years');
    }
    public function edit(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); $id = (int)(Request::input('id') ?? 0); $repo = new AcademicYearRepository(); $ay = $repo->find($id); if (!$ay) { Security::errorResponse('Not found', 404); } view('academic-years/edit', ['ay' => $ay]); }
    public function update(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); Csrf::check(); $id = (int)($_POST['id'] ?? 0); $repo = new AcademicYearRepository(); $repo->update($id, Security::sanitizeArray($_POST)); AuditService::log('ACADEMIC_YEAR_UPDATED', 'academic_years', ['record_id' => $id]); redirect(APP_URL . 'academic-years'); }
    public function deactivate(): void { Auth::requireLogin(); \App\Core\Auth::requireSuperAdmin(); Csrf::check(); $id = (int)(Request::input('id') ?? Request::input('id') ?? 0); (new AcademicYearRepository())->deactivate($id); AuditService::log('ACADEMIC_YEAR_DEACTIVATED', 'academic_years', ['record_id' => $id]); redirect(APP_URL . 'academic-years'); }
}
