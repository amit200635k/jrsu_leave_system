<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Security;
use App\Services\AuthService;
use App\Services\AuditService;

class DashboardController
{
    public function index(): void
    {
        Auth::requireLogin();
        $user = Auth::currentUser();
        $stats = AuthService::getDashStats();
        if ($user['role'] === 'FACULTY') {
            $this->facultyDashboard($user);
            return;
        }
        view('dashboard/index', ['stats' => $stats, 'user' => $user]);
    }

    public function facultyDashboard(array $user = null): void
    {
        Auth::requireLogin();
        if (!Auth::isFaculty()) { Security::errorResponse('Access denied', 403); }
        $user = $user ?? Auth::currentUser();
        $facRepo = new \App\Repositories\FacultyRepository();
        $faculty = $facRepo->find($user['faculty_id']);
        $ayRepo = new \App\Repositories\AcademicYearRepository();
        $currentAY = $ayRepo->getCurrent();
        $summary = [];
        if ($currentAY) {
            $reportRepo = new \App\Repositories\ReportRepository();
            $summary = $reportRepo->getMySummary($user['faculty_id']);
        }
        view('dashboard/my-dashboard', ['faculty' => $faculty, 'summary' => $summary, 'currentAY' => $currentAY]);
    }

    public function myLeaves(): void
    {
        Auth::requireLogin();
        if (!Auth::isFaculty()) { Security::errorResponse('Access denied', 403); }
        $user = Auth::currentUser();
        $reportRepo = new \App\Repositories\ReportRepository();
        $leaves = $reportRepo->getMyLeaves($user['faculty_id']);
        view('dashboard/my-leaves', ['leaves' => $leaves]);
    }
}
