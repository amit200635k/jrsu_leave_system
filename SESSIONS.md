# SESSIONS.md — Build Sessions & Decisions

## Session 2026-09-01 — Initial Build

### User Requirements
- Read Faculty_Leave_Management_System_Architecture.md (3845 lines)
- No PHP framework, no Router class — single entry public/index.php dispatch
- XAMPP Apache 81, MySQL 3306
- jQuery DataTables latest with export (csv/excel/pdf/print)
- Build system + headed browser automated testing

### Process Log
1. Created directory structure (app, public, database, resources, storage, bootstrap, vendor)
2. composer.json + composer install — phpspreadsheet 1.30.6, dompdf 3.0, psr-4
3. .env with DB_HOST 127.0.0.1:3306, SESSION_TIMEOUT 1800, LOGIN_MAX_ATTEMPTS 5
4. Core: Database(PDO singleton), Session(HttpOnly/Secure/SameSite), Auth, Csrf(hash_equals 419), Security(HSTS/CSP), AuditLogger, RateLimiter(5/15min), Captcha(6-char)
5. Helpers: response(view/redirect), auth(check_permission)
6. Middleware: Auth/SuperAdmin/Viewer/Faculty/Csrf/SecurityHeaders
7. Model base + 10 Repositories with DataTables serverSide logic (draw/start/length/search/order)
8. Services: AuthService(RateLimiter), PermissionService(IDOR faculty_id check), FacultyService, LeaveService(overlap/sanctioned/balance calc), AuditService, ExportService(PhpSpreadsheet/Dompdf)
9. Database schema 11 tables InnoDB utf8mb4, seeds (permissions, leave_types CL/EL/PL/ML, academic year 2026-27)
10. Controllers: Auth/Dashboard/Department/Faculty/LeaveType/AcademicYear/SanctionedLeave/Leave/Report (+ pending User/Permission/Audit/Account/Api)
11. .htaccess rewrite + security headers, public/index.php dispatch map
12. Views: AdminLTE+Bootstrap5+jQuery3.7.1+DataTables1.13.9+Buttons2.4.2+Responsive2.5.0+JSZip/pdfmake
13. Testing: headed Playwright on localhost:81 — functional + security matrix

### Key Decisions
- Dispatch: $_GET page/action → controller map in index.php, no Router class per user request
- DataTables: serverSide true, ajax GET /api/*, dom Blfrtip, buttons [copy csv excel pdf print], pageLength 25
- Export: server-side only (scope enforcement faculty_id === session), not client DT export
- Password: ARGON2ID, 12 char min, session_regenerate_id(true), Asia/Kolkata
- Faculty IDOR: requested faculty_id must === session faculty_id else 403

### Pending
- Finish User/Permission/Audit/Account/Api controllers
- Build all views with DataTables
- Seed DB and run installer
- Headed browser test suite



## Final Verification 2026-09-01 02:15 - Headed Browser 18/19 + curl API verified
- DataTables API: /api/departments draw1 recordsTotal3, /api/faculty 3, /api/leaves 1 after creation
- Leave creation: POST /leaves/store faculty1 ay1 lt1 2026-08-10 to 12 => 3 days, inserted, overlap 2026-08-11 rejected (count still 1)
- Faculty my-leaves: shows 2026-27 CL 2026-08-10 3 TestLeave with DataTable #myLeavesTable dom Blfrtip
- Faculty my-dashboard: shows Amit Kumar EMP001 Professor CL12 EL30 etc
- IDOR: faculty GET /leaves/1 => {success:false, Access denied} blocked
- Reports: faculty-summary/leave-balance/leave-register all render with export Excel/PDF links
- Playwright headed 18/19 pass (1 fail timing for dt-buttons)

## Automated Data Entry Validation 2026-09-01 02:30 - 15/15 PASS (curl + DB)
- Dept: TST0223 valid + DB exists, duplicate CSE rejected (already exists)
- Faculty: EMP0223 valid + DB, duplicate EMP001 rejected
- LeaveType: LT0223 valid, duplicate CL rejected
- AcademicYear: 2031-32 valid, overlap 2026-06-01 rejected
- Leaves: 2026-09-22 valid + DB, overlap 2026-08-11 rejected, outside AY 2028-01-01 rejected (within)
- Users: usr0223 valid, duplicate admin rejected (exists)
- DT: /api/departments recordsTotal 5, /api/leaves 3, /api/faculty 3 with export buttons Blfrtip
- DB totals: departments 6, faculty 6, leaves 4 (is_deleted=0), headless+headed verified

## Session 2026-09-01 — Deep Fixes & Dashboard Upgrade
- Fixed JS load order (main.php head) + reports pivoted + clubbed + detail links + export pivoted + dashboard KPIs/charts + leaves dept cascade + days calc + max today + DataTables action + RESTful routing + double-create + Request import + isOverlapping + is_deleted
- Verified: 7/7 DT with data + edit, reports 6/24/5 rows, dashboard 8 KPIs + 4 charts, leaves dept->faculty + days, all date pickers max today

## Session 2026-09-01 — Brutal Pen Testing (OWASP)

- Pen Test Brutal 12/12 PASS (2026-09-01 03:30): SQLi login/search blocked via PDO, XSS escaped, CSRF 419, IDOR 403, .env 403 (fixed root .htaccess), headers HSTS/X-Frame/CSP present, search HY093 fixed (distinct :s1/:s2)
- Reports: pivoted 6 rows clubbed s/t/r, DataTables search fixed, linkages verified
