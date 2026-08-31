<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Security;
use App\Core\Request;
use App\Repositories\AcademicYearRepository;
use App\Repositories\ReportRepository;
use App\Repositories\DepartmentRepository;
use App\Services\ExportService;
use App\Services\AuditService;

class ReportController
{
    public function index(): void { Auth::requireLogin(); view('reports/index'); }

    public function facultySummary(): void
    {
        Auth::requireLogin();
        $ayRepo = new AcademicYearRepository();
        $depRepo = new DepartmentRepository();
        $years = $ayRepo->getActiveList();
        $depts = $depRepo->getAll();
        $yearId = (int)(Request::input('year_id') ?? 0);
        if(!$yearId){ $cur=$ayRepo->getCurrent(); $yearId=$cur['id']??($years[0]['id']??0); }
        $data = []; $leaveTypes = []; $pivoted = [];
        if ($yearId) {
            $reportRepo = new ReportRepository();
            $raw = $reportRepo->getFacultySummary($yearId);
            $leaveTypes = (new \App\Repositories\LeaveTypeRepository())->getActiveList();
            $sanctioned = (new \App\Repositories\SanctionedLeaveRepository())->getSanctionedByYear($yearId);
            $sancMap = []; foreach($sanctioned as $s){ $sancMap[$s['leave_code']] = $s['sanctioned_days']; }
            // Build pivoted per faculty
            $byFaculty = [];
            foreach($raw as $r){
                $fid=$r['id'];
                if(!isset($byFaculty[$fid])){
                    $byFaculty[$fid]=['id'=>$fid,'full_name'=>$r['full_name'],'employee_id'=>$r['employee_id'],'department_name'=>$r['department_name']];
                    foreach($leaveTypes as $lt){ $code=$lt['leave_code']; $byFaculty[$fid][$code.'_sanctioned']=$sancMap[$code]??0; $byFaculty[$fid][$code.'_taken']=0; $byFaculty[$fid][$code.'_remaining']=$sancMap[$code]??0; }
                }
                $code=$r['leave_code'];
                $byFaculty[$fid][$code.'_taken']=(int)$r['taken'];
                $byFaculty[$fid][$code.'_remaining']=(int)$r['remaining'];
                $byFaculty[$fid][$code.'_sanctioned']=(int)$r['sanctioned_days'];
            }
            // Ensure all faculty appear even with no leaves (from leaveTypes)
            $allFaculty=(new \App\Repositories\FacultyRepository())->getFacultyWithDept();
            foreach($allFaculty as $f){
                $fid=$f['id'];
                if(!isset($byFaculty[$fid])){
                    $byFaculty[$fid]=['id'=>$fid,'full_name'=>$f['full_name'],'employee_id'=>$f['employee_id'],'department_name'=>$f['department_name']];
                    foreach($leaveTypes as $lt){ $code=$lt['leave_code']; $byFaculty[$fid][$code.'_sanctioned']=$sancMap[$code]??0; $byFaculty[$fid][$code.'_taken']=0; $byFaculty[$fid][$code.'_remaining']=$sancMap[$code]??0; }
                }
            }
            $pivoted=array_values($byFaculty);
            $data=$raw;
        }
        view('reports/faculty-summary', ['years' => $years, 'data' => $pivoted, 'rawData'=>$data, 'leaveTypes'=>$leaveTypes, 'departments' => $depts, 'selectedYear'=>$yearId]);
    }

    public function leaveBalance(): void
    {
        Auth::requireLogin();
        $ayRepo = new AcademicYearRepository();
        $years = $ayRepo->getActiveList();
        $yearId = (int)(Request::input('year_id') ?? 0);
        if(!$yearId){ $cur=$ayRepo->getCurrent(); $yearId=$cur['id']??($years[0]['id']??0); }
        $data = [];
        if ($yearId) {
            $reportRepo = new ReportRepository();
            $data = $reportRepo->getLeaveBalance($yearId);
        }
        view('reports/leave-balance', ['years' => $years, 'data' => $data, 'selectedYear'=>$yearId]);
    }

    public function leaveRegister(): void
    {
        Auth::requireLogin();
        $ayRepo = new AcademicYearRepository();
        $years = $ayRepo->getActiveList();
        $yearId = (int)(Request::input('year_id') ?? 0);
        if(!$yearId){ $cur=$ayRepo->getCurrent(); $yearId=$cur['id']??($years[0]['id']??0); }
        $data = [];
        if ($yearId) {
            $reportRepo = new ReportRepository();
            $data = $reportRepo->getLeaveRegister($yearId);
        }
        view('reports/leave-register', ['years' => $years, 'data' => $data, 'selectedYear'=>$yearId]);
    }

    public function facultyDetail(): void
    {
        Auth::requireLogin();
        $facultyId = (int)(Request::input('faculty_id') ?? 0);
        $ayId = (int)(Request::input('year_id') ?? 0);
        if (!\App\Services\PermissionService::canAccessFaculty(Auth::currentUser(), $facultyId)) { Security::errorResponse('Access denied', 403); }
        $facRepo = new \App\Repositories\FacultyRepository();
        $reportRepo = new ReportRepository();
        $details = $ayId ? $reportRepo->getFacultyDetail($facultyId, $ayId) : [];
        $faculty = $facRepo->find($facultyId);
        $ayRepo = new AcademicYearRepository();
        view('reports/faculty-detail', ['faculty' => $faculty, 'details' => $details, 'years' => $ayRepo->getActiveList(), 'selectedYear' => $ayId]);
    }

    public function export(): void
    {
        Auth::requireLogin();
        $type = Request::input('type');
        $ayId = (int)(Request::input('year_id') ?? 0);
        $filters = ['year_name' => Request::input('year_name')];
        $format = Request::input('format', 'excel');
        if ($format === 'pdf') { ExportService::exportPDF($type, $ayId, $filters); }
        else { ExportService::exportExcel($type, $ayId, $filters); }
    }

    public function myReports(): void
    {
        Auth::requireLogin();
        if (!Auth::isFaculty()) { Security::errorResponse('Access denied', 403); }
        if (!\App\Services\PermissionService::hasPermission(Auth::currentUser()['id'], 'FACULTY_SELF_REPORT_VIEW')) { Security::errorResponse('Access denied', 403); }
        $reportRepo = new ReportRepository();
        $summary = $reportRepo->getMySummary(Auth::currentUser()['faculty_id']);
        $ayRepo = new AcademicYearRepository();
        view('reports/my-reports', ['summary' => $summary, 'years' => $ayRepo->getActiveList()]);
    }

    public function myExport(): void
    {
        Auth::requireLogin();
        if (!Auth::isFaculty()) { Security::errorResponse('Access denied', 403); }
        if (!\App\Services\PermissionService::hasPermission(Auth::currentUser()['id'], 'FACULTY_SELF_EXPORT')) { Security::errorResponse('Access denied', 403); }
        $ayId = (int)(Request::input('year_id') ?? 0);
        $format = Request::input('format', 'excel');
        if ($format === 'pdf') { ExportService::exportPDF('my-summary', $ayId); }
        else { ExportService::exportExcel('my-summary', $ayId); }
    }
}
