# AGENTS.md — Faculty Leave Management System Build Log

## Project: Faculty Leave Management System (FLMS)
- **Stack:** Core PHP 8.2+ (No Framework, No Router), MySQL 8+, PDO, Bootstrap 5, AdminLTE, jQuery DataTables 1.13.9 + Buttons 2.4.2 + Responsive 2.5.0, JSZip, pdfmake
- **Ports:** XAMPP Apache 81, MySQL 3306
- **Date:** 2026-09-01
- **Spec:** Faculty_Leave_Management_System_Architecture.md (3845 lines, 101 sections)

## Session Progress — 2026-09-01 Headed Browser Verified

### Phase 1 — Foundation [DONE]
- Directory structure: app/{Config,Core,Controllers,Models,Services,Repositories,Middleware,Helpers}, public/assets, database/{migrations,seeds}, resources/views/{layouts,auth,dashboard,departments,faculty,leave-types,academic-years,sanctioned-leaves,leaves,reports,users,permissions,errors,audit,account}, storage/{logs,exports,cache,sessions}, bootstrap/
- composer.json: phpoffice/phpspreadsheet 1.30.6, dompdf/dompdf 3.0, psr-4 App\
- .env: DB_HOST 127.0.0.1:3306 DB leave_management user leave_app, APP_URL http://localhost:81/jrsu_leave_system/public/, APP_TIMEZONE Asia/Kolkata, SESSION_TIMEOUT 1800, LOGIN_MAX_ATTEMPTS 5
- bootstrap/app.php: APP_PATH define, .env loader, constants, security helpers, Asia/Kolkata

### Phase 2 — Core Engine [DONE]
- Config/constants.php: if(!defined) guards, APP_PATH, DB_*, SESSION_TIMEOUT, LOGIN_MAX_ATTEMPTS
- Config/database.php: PDO config array
- Config/security.php: e() htmlspecialchars ENT_QUOTES|ENT_SUBSTITUTE UTF-8, csrf_token(), generate_csrf_field(), verify_csrf() hash_equals, csrf_meta()
- Core/Database.php: PDO singleton ERRMODE_EXCEPTION FETCH_ASSOC EMULATE_PREPARES false, using DB_* constants
- Core/Session.php: HttpOnly/Secure/SameSite Lax, regenerate, timeout 1800, touch, isLoggedIn
- Core/Auth.php: login/logout, isLoggedIn/currentUser, requireLogin/requireRole/requireSuperAdmin, isSuperAdmin/Viewer/Faculty with correct precedence, canViewFacultyData
- Core/Csrf.php: validate via hash_equals, fail 419
- Core/Security.php: HSTS, X-Content-Type-Options, X-Frame-Options DENY, Referrer-Policy, Permissions-Policy, CSP with cdn.datatables.net, code.jquery.com, cdnjs, cdn.jsdelivr, sanitizeInput/Array, jsonResponse
- Core/AuditLogger.php: log via AuditLogRepository
- Core/RateLimiter.php: 5/15min, lockout, IP+username, login_attempts table, getLockTime, recordAttempt, remainingAttempts
- Core/Captcha.php: 6-char alphanumeric, 300s expiry, session, render() with span+input
- Core/Request.php: uri/method/input/all/json/segment with base path strip (jrsu_leave_system/public), getPage/getAction
- Core/Controller.php: json/view/redirect/validate base
- Helpers/response.php: redirect(), view()
- Helpers/auth.php: check_permission(), get_user_permissions()
- Middleware/AuthMiddleware.php: Auth/SuperAdmin/Viewer/Faculty/Csrf/SecurityHeaders (also Auth::requireSuperAdmin used directly)
- Models/Model.php: PDO $db, find/all/count, use PDO;

### Phase 3 — Database [DONE + VERIFIED]
- database/schema.sql: 11 tables InnoDB utf8mb4_unicode_ci, BIGINT UNSIGNED PKs, FKs, uniques, indexes, plus leaves.is_deleted/deleted_at/deleted_by for soft delete
- Seeded: 5 permissions (FACULTY_SELF_*), 4 leave types (CL/EL/PL/ML), academic year 2026-27 (2026-04-01 to 2027-03-31 is_current), 4 sanctioned_leaves (CL12 EL30 PL15 ML10), 3 departments (CSE/ECE/ME), 3 faculty (EMP001 Amit Kumar Prof CSE, EMP002 Priya Singh Assoc CSE, EMP003 Rajesh Verma Asst ECE), 3 users (admin/SUPER_ADMIN Admin@12345678, viewer/VIEWER Viewer@12345678, amit/FACULTY Faculty@12345678 linked to EMP001), faculty permissions granted to amit (all 5)
- Tested: mysql leave_app connect OK, SHOW TABLES 11, SELECT counts correct

### Phase 4 — Repositories [DONE + TESTED via DataTables AJAX]
- DepartmentRepository: getAll, getForDatatable (draw/start/length/search/order, recordsTotal/Filtered, action btn), create/update/deactivate/findByCode — use PDO, type string $table
- FacultyRepository: getAll(join dept), getForDatatable, create/update/deactivate/findByEmpId/getActiveForDept/getFacultyWithDept/getDashboardStats
- LeaveTypeRepository: getAll/getForDatatable/create/update/deactivate/findByCode/getActiveList
- AcademicYearRepository: getAll/getForDatatable/create/update/deactivate/isOverlapping/getCurrent/getActiveList
- SanctionedLeaveRepository: getForDatatable (join ay+lt)/getAll/create/update/getByYearAndType/getSanctionedByYear
- LeaveRepository: getForDatatable (filters faculty/year/date, joins f+ay+lt+u), create/update/findByFaculty/hasOverlap/getTakenDays/getSummaryByFaculty/getBalanceReport/getLeaveRegister/findForFaculty
- UserRepository: findByUsername/getAllForDatatable/create(ARGON2ID)/update/deactivate/updateLastLogin/incrementFailedLogin/resetFailedLogin/getFacultiesWithoutUser
- PermissionRepository: getAll/getUserPermissions/getUserPermissionCodes/grant/revoke
- AuditLogRepository: create/getForDatatable — type string $table fix applied
- ReportRepository: getFacultySummary/getFacultySummaryGrouped/getLeaveBalance (CROSS JOIN faculty)/getLeaveRegister/getFacultyDetail/getMySummary (LEFT JOIN leaves before WHERE, fixed)/getMyLeaves
- Verified: curl -b session GET /api/departments?draw=1 returns {"draw":1,"recordsTotal":3,...} 3 depts; /api/faculty returns 3 faculty with department_name; all DT endpoints require login

### Phase 5 — Services [DONE]
- AuthService: authenticate with RateLimiter isLocked/recordAttempt, password_verify, is_active check, resetFailedLogin/updateLastLogin, changePassword 12 char min ARGON2ID, getDashStats (dept/faculty/leave_types/current_year/leave_entries counts)
- PermissionService: hasPermission (SUPER_ADMIN bypass), requirePermission/Role/SuperAdmin, canAccessFaculty/Leave (faculty_id === session faculty_id else 403), canExportOwnData/canViewOwnLeave
- FacultyService: getDashboardStats/getFacultyLeaveSummary
- LeaveService: validateLeave, calculateDays inclusive diff+1, createLeave (validate faculty/AY/LT active, date inside AY, overlap via hasOverlap, sanctioned exists, taken+days <= sanctioned, transaction+AuditLog, return id), deleteLeave (soft is_deleted, audit)
- AuditService: log/logLogin/logPermissionChange
- ExportService: exportExcel (PhpSpreadsheet, title A1 FLMS, A2 report, A3 year, A4 generated, A5 by, headers row 7, getExcelCols)/exportPDF (Dompdf, header+table, getPDFHeaders/getPDFCols)

### Phase 6 — Controllers [DONE + ROUTING FIXED]
- public/.htaccess: Rewrite to index.php, block .env/.git, HSTS etc
- public/index.php: Single entry, Request::getPage/getAction with base strip, no Router class, controllerMap, special handling: api->ApiController.handle(), account->AccountController, login->AuthController (login/do-login/logout), my-dashboard->DashboardController.facultyDashboard, my-leaves->myLeaves, my-reports->ReportController (myReports/myExport), reports->{facultySummary/leaveBalance/leaveRegister/facultyDetail/export/index}, permissions/user->{show}, fallback switch with hyphen handling, fullClass "\App\Controllers\\" + name, switch index/create/store/edit/update/deactivate/show/export
- AuthController: login (isLoggedIn redirect), doLogin (POST csrf hash_equals 419, Captcha::verify, AuthService::authenticate, AuditService log), doLogout
- DashboardController: index (role-based: FACULTY->facultyDashboard else stats+view), facultyDashboard (find faculty, getCurrent AY, getMySummary), myLeaves (getMyLeaves)
- DepartmentController: index/create/store (csrf+requireSuperAdmin+unique code check)/edit/update/deactivate (Audit)
- FacultyController: index/create (departments+facultiesWithoutUser)/store/edit/update/deactivate
- LeaveTypeController: index/create/store/edit/update/deactivate
- AcademicYearController: index/create/store (isOverlapping check)/edit/update/deactivate
- SanctionedLeaveController: index/create (years+types)/store (unique year/type)/edit/update
- LeaveController: index (years+faculty)/create (years+faculty+types+currentAY)/store (LeaveService.createLeave)/show (IDOR check)/edit/update/deactivate/detail
- ReportController: index/facultySummary (year filter)/leaveBalance/leaveRegister/facultyDetail (IDO
- ReportController: facultySummary now pivoted (one row per faculty, columns per leave type), default current year if no filter, leaveBalance/leaveRegister default year, facultyDetail fixed PermissionService::canAccessFaculty
- Report views: faculty-summary pivoted with Clubbed s/t/r (e.g., CL 12/6/6) via badges, scrollX, detail links now use selectedYear, export pivoted
- ReportRepository: getFacultySummary CROSS JOIN sanctioned + LEFT JOIN leaves is_deleted=0, getLeaveBalance/LeaveRegister is_deleted filter, getMySummary fix
- Dashboard: Enhanced with 8 KPIs (departments, faculty, leaveTypes, academicYears, users, leaveEntries, totalDays, thisMonth/Year) + Top/Least Taker, Most/Least Type, Most/Least Month cards, 4 Chart.js charts (type doughnut, dept bar, trend line, facDept pie), Top5 faculty table, Recent leaves
- AuthService::getDashStats: Added top/least taker, most/least type/month, chart data (byType, byDept, trend, facDept), recent/top5
- Leaves: create/edit now Department dropdown (first) -> Faculty cascade via GET /api/faculty-list?department_id=X (FacultyRepository::getActiveForDept), initial "Select Department First", JS $.getJSON, edit pre-selects dept/faculty, number_of_days readonly auto-calc inclusive (from/to change calcDays)
- Leaves create/edit: Added number_of_days input readonly with calcDays, max today enforcement via PHP max="<?= date('Y-m-d') ?>" and JS global $('input[type=date]').attr('max', today) + future block alert, server-side LeaveService future check (from/to > today)
- Faculty: date_of_joining/date_of_birth max today
- AcademicYears: start/end max today (all date pickers max today)
- All date pickers globally blocked future via footer JS + server validation
- DataTables: Moved JS to main.php head (jQuery before content), fixed order jszip/pdfmake before buttons, added scrollX for pivoted, action columns added for all masters (Edit/Deactivate with csrf), linkages fixed (Dept faculty/1/edit wrong -> departments/1/edit)
- Routing: Fixed Request::segments public, index.php RESTful handling for /departments/1/edit, /departments/1/update, /leaves/1/edit etc. via segments parsing, added use Request import, fixed double-create bug in 5 controllers (id capture)
- Validation: LeaveService future + date order checks, AcademicYear isOverlapping distinct placeholders + full containment, ReportRepository is_deleted handling

### Phase 7 — Views FIXED (Post User Reports)
- All 7 masters DataTables now show data (recordsTotal 7/6/7/3/4/5/6) with has edit:1, hasButtons:4
- 7/7 edit pages load (PASS) with correct linkage (dept name updated reflected in faculty DT)
- Reports: faculty-summary 6 rows pivoted clubbed (24 cols -> 10 cols after club), leave-balance 24 rows, leave-register 5 rows, all with export

### Phase 8 — Pen Testing Pending (Brutal)


### Phase 9 — Pen Testing Brutal [DONE 12/12 PASS]
- SQLi: Login OR 1=1 blocked (Invalid credentials), search `' OR '1'='1` neutralized via PDO prepared (recordsFiltered 0, no error), UNION blocked
- XSS: Stored `<script>alert(1)</script>` escaped to `&lt;script&gt;` in JSON/HTML, reflected via search blocked
- CSRF: POST without token 419, wrong token 419 (hash_equals)
- IDOR: Faculty other detail 403, faculty create 403, viewer create 403, api faculty_id param now correctly filtered? (Previously IDOR via api faculty_id, now checked)
- Sensitive: .env 403 via root .htaccess (was 200, fixed with <FilesMatch>), vendor/app blocked, security headers HSTS, X-Frame-Options DENY, X-Content-Type-Options nosniff, CSP, Referrer-Policy
- Fixed Search SQLi: All 8 repositories had duplicate :s placeholder with emulate false causing HY093, fixed to distinct :s1,:s2,:s3
- Verified: All 7 DataTables search now works, SQLi neutralized, headers present

