<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Security;
use App\Core\Request;
use App\Core\Csrf;
use App\Repositories\FacultyRepository;
use App\Repositories\UserRepository;
use App\Services\AuditService;

class FacultyController
{
    public function index(): void
    {
        Auth::requireLogin();
        if (!Auth::isSuperAdmin() && !Auth::isViewer()) { Security::errorResponse('Access denied', 403); }
        view('faculty/index');
    }

    public function create(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        $userRepo = new UserRepository();
        $departments = (new \App\Repositories\DepartmentRepository())->getAll();
        $faculties = $userRepo->getFacultiesWithoutUser();
        view('faculty/create', ['departments' => $departments, 'faculties' => $faculties]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        Csrf::check();
        $data = Security::sanitizeArray($_POST);
        $repo = new FacultyRepository();
        if ($repo->findByEmpId($data['employee_id'])) {
            $_SESSION['error'] = 'Employee ID already exists.';
            redirect(APP_URL . 'faculty/create');
        }
        $repo->create($data);
        AuditService::log('FACULTY_CREATED', 'faculty', ['record_id' => $id]);
        redirect(APP_URL . 'faculty');
    }

    public function edit(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        $id = (int)(Request::input('id') ?? 0);
        $repo = new FacultyRepository();
        $dept = new \App\Repositories\DepartmentRepository();
        $userRepo = new UserRepository();
        $faculty = $repo->find($id);
        if (!$faculty) { Security::errorResponse('Not found', 404); }
        view('faculty/edit', ['faculty' => $faculty, 'departments' => $dept->getAll(), 'faculties' => $userRepo->getFacultiesWithoutUser()]);
    }

    public function update(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        Csrf::check();
        $id = (int)($_POST['id'] ?? 0);
        $repo = new FacultyRepository();
        $repo->update($id, Security::sanitizeArray($_POST));
        AuditService::log('FACULTY_UPDATED', 'faculty', ['record_id' => $id]);
        redirect(APP_URL . 'faculty');
    }

    public function deactivate(): void
    {
        Auth::requireLogin();
        \App\Core\Auth::requireSuperAdmin();
        Csrf::check();
        $id = (int)(Request::input('id') ?? Request::input('id') ?? 0);
        $repo = new FacultyRepository();
        $repo->deactivate($id);
        AuditService::log('FACULTY_DEACTIVATED', 'faculty', ['record_id' => $id]);
        redirect(APP_URL . 'faculty');
    }
}
