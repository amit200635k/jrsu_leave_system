# Faculty Leave Management System

## Complete Architecture & AI Coding Agent Specification

**Project:** Faculty Leave Management System (FLMS)\
**Technology:** Core PHP + MySQL + Bootstrap 5 + AdminLTE\
**PHP:** 8.2+ recommended\
**Database:** MySQL 8+\
**Architecture:** Custom MVC-like architecture without any PHP framework

------------------------------------------------------------------------

# 1. Objective

Build a highly secure Faculty Leave Management System for recording,
calculating, viewing, and reporting faculty leave data.

The application is primarily an administrative system.

The system has:

1.  A server-level password-protected directory before the application.
2.  Application login.
3.  Super Admin with complete administrative access.
4.  Viewer users with read-only access.
5.  A Permission Manager that can grant selected faculty permission to
    view their own leave information.
6.  Faculty self-view access without giving faculty administrative
    capabilities.
7.  Department, faculty, leave type, academic year, and sanctioned leave
    masters.
8.  Leave entry by authorized administrators.
9.  Leave summary and detailed reports.
10. Excel and PDF exports.
11. Strong security controls, auditing, rate limiting, CSRF protection,
    session hardening, authorization checks, and secure database access.

The system must be designed so that **security is enforced
server-side**. Hiding buttons in the UI is never considered
authorization.

------------------------------------------------------------------------

# 2. Important Terminology

## 2.1 Super Admin

Full administrative user.

Can:

-   Manage departments.
-   Manage faculty.
-   Manage leave types.
-   Manage academic years.
-   Manage sanctioned leave.
-   Enter leave.
-   Edit leave.
-   Delete/deactivate records according to business rules.
-   View all reports.
-   Export reports.
-   Manage application users.
-   Manage faculty self-view permissions.
-   View audit/security logs.
-   Change own password.

## 2.2 Viewer

Read-only application user.

Can:

-   View permitted application data.
-   View reports.
-   View faculty information where permitted.
-   View leave data.
-   Export reports if export permission is enabled for the role.

Cannot:

-   Create.
-   Edit.
-   Delete.
-   Deactivate.
-   Configure masters.
-   Enter leave.
-   Change another user's permissions.

## 2.3 Faculty User

A faculty user is an application user linked to exactly one faculty
record.

The faculty user is **not an administrator**.

By default, a faculty user has no leave-data access until the Super
Admin grants permission through the Permission Manager.

When permission is granted, the faculty user can view only their own
permitted leave information.

Faculty users must never be able to:

-   View another faculty's leave.
-   Modify their leave.
-   Create leave.
-   Delete leave.
-   Edit masters.
-   Access admin functions.
-   Access unrestricted reports.
-   Change permissions.

------------------------------------------------------------------------

# 3. Application Access Flow

The complete access flow is:

``` text
Browser
   |
   v
HTTPS
   |
   v
Server-Level Protected Directory
   |
   | HTTP Basic Authentication
   |
   v
Application
   |
   v
Application Login
   |
   +-------------------+
   |                   |
   v                   v
SUPER_ADMIN          VIEWER / FACULTY
   |                   |
   |                   |
   +---------+---------+
             |
             v
       Authenticated Session
             |
             v
       Authorization Layer
             |
       +-----+-----------------------+
       |                             |
       v                             v
Admin Permissions              Self-Service Permission
       |                             |
       v                             v
Full Application            Own Faculty Data Only
```

------------------------------------------------------------------------

# 4. Layer 1 - Password Protected Directory

The application should be deployed inside a password-protected server
directory.

Prefer HTTP Basic Authentication at Apache/Nginx/server level.

Do not implement the first directory password as a PHP/MySQL login.

Example Apache concept:

``` apache
AuthType Basic
AuthName "Restricted Area"
AuthUserFile /secure/path/.htpasswd
Require valid-user
```

The `.htpasswd` file must:

-   Be outside the public web root where possible.
-   Never be committed to Git.
-   Have restrictive filesystem permissions.
-   Never be downloadable through HTTP.

This creates two independent authentication layers:

``` text
Layer 1 = Server/Directory authentication
Layer 2 = Application authentication
```

------------------------------------------------------------------------

# 5. Technology Requirements

Use:

-   PHP 8.2+
-   MySQL 8+
-   PDO
-   Bootstrap 5
-   AdminLTE
-   Vanilla JavaScript
-   HTML5
-   CSS3
-   Composer only for third-party PHP libraries
-   PhpSpreadsheet for Excel
-   Dompdf or mPDF for PDF

Do NOT use:

-   Laravel
-   Symfony
-   CodeIgniter
-   CakePHP
-   Any PHP MVC framework
-   ORM
-   WordPress

A clean custom MVC-like architecture is required.

------------------------------------------------------------------------

# 6. Project Structure

``` text
leave-management/
│
├── app/
│   ├── Config/
│   │   ├── app.php
│   │   ├── database.php
│   │   ├── security.php
│   │   └── constants.php
│   │
│   ├── Core/
│   │   ├── Database.php
│   │   ├── Router.php
│   │   ├── Controller.php
│   │   ├── Model.php
│   │   ├── Request.php
│   │   ├── Response.php
│   │   ├── Session.php
│   │   ├── Auth.php
│   │   ├── Csrf.php
│   │   ├── Validator.php
│   │   ├── RateLimiter.php
│   │   ├── Captcha.php
│   │   ├── AuditLogger.php
│   │   └── Security.php
│   │
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── DepartmentController.php
│   │   ├── FacultyController.php
│   │   ├── LeaveTypeController.php
│   │   ├── AcademicYearController.php
│   │   ├── SanctionedLeaveController.php
│   │   ├── LeaveController.php
│   │   ├── ReportController.php
│   │   ├── UserController.php
│   │   ├── PermissionController.php
│   │   └── AuditController.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Department.php
│   │   ├── Faculty.php
│   │   ├── LeaveType.php
│   │   ├── AcademicYear.php
│   │   ├── SanctionedLeave.php
│   │   ├── Leave.php
│   │   ├── Permission.php
│   │   ├── AuditLog.php
│   │   └── LoginAttempt.php
│   │
│   ├── Services/
│   │   ├── AuthService.php
│   │   ├── FacultyService.php
│   │   ├── LeaveService.php
│   │   ├── ReportService.php
│   │   ├── ExportService.php
│   │   ├── PermissionService.php
│   │   └── AuditService.php
│   │
│   ├── Repositories/
│   │   ├── UserRepository.php
│   │   ├── DepartmentRepository.php
│   │   ├── FacultyRepository.php
│   │   ├── LeaveTypeRepository.php
│   │   ├── AcademicYearRepository.php
│   │   ├── SanctionedLeaveRepository.php
│   │   ├── LeaveRepository.php
│   │   ├── PermissionRepository.php
│   │   └── ReportRepository.php
│   │
│   ├── Middleware/
│   │   ├── AuthMiddleware.php
│   │   ├── SuperAdminMiddleware.php
│   │   ├── ViewerMiddleware.php
│   │   ├── FacultyMiddleware.php
│   │   ├── PermissionMiddleware.php
│   │   ├── CsrfMiddleware.php
│   │   └── SecurityHeadersMiddleware.php
│   │
│   └── Helpers/
│       ├── url.php
│       ├── csrf.php
│       ├── format.php
│       ├── date.php
│       ├── response.php
│       └── auth.php
│
├── bootstrap/
│   └── app.php
│
├── config/
│   └── environment.php
│
├── database/
│   ├── schema.sql
│   ├── migrations/
│   └── seeds/
│
├── public/
│   ├── index.php
│   ├── .htaccess
│   └── assets/
│       ├── css/
│       ├── js/
│       ├── bootstrap/
│       └── adminlte/
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── auth/
│   │   ├── dashboard/
│   │   ├── departments/
│   │   ├── faculty/
│   │   ├── leave-types/
│   │   ├── academic-years/
│   │   ├── sanctioned-leaves/
│   │   ├── leaves/
│   │   ├── reports/
│   │   ├── users/
│   │   ├── permissions/
│   │   └── errors/
│   └── templates/
│
├── storage/
│   ├── logs/
│   ├── exports/
│   ├── cache/
│   └── sessions/
│
├── vendor/
├── .env
├── .env.example
├── composer.json
└── README.md
```

------------------------------------------------------------------------

# 7. Database Design

All tables should use:

``` sql
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci
```

Use foreign keys wherever appropriate.

Use `BIGINT UNSIGNED` IDs for primary keys.

------------------------------------------------------------------------

# 8. Users Table

``` sql
users
```

Fields:

``` text
id
username
password_hash
full_name
email
role
faculty_id
is_active
failed_login_attempts
locked_until
last_login_at
last_login_ip
password_changed_at
created_at
updated_at
```

Roles:

``` text
SUPER_ADMIN
VIEWER
FACULTY
```

Important:

-   `faculty_id` is required for FACULTY users.
-   `faculty_id` must be NULL for non-faculty users unless future
    functionality explicitly requires otherwise.
-   A FACULTY user is linked to one faculty record.
-   Username must be unique.

Password:

``` php
password_hash($password, PASSWORD_ARGON2ID)
```

Never store plaintext passwords.

------------------------------------------------------------------------

# 9. Departments Table

``` sql
departments
```

Fields:

``` text
id
department_code
department_name
is_active
created_at
updated_at
```

Constraints:

``` text
department_code UNIQUE
department_name UNIQUE
```

------------------------------------------------------------------------

# 10. Faculty Table

``` sql
faculty
```

Fields:

``` text
id
employee_id
full_name
designation
department_id
date_of_joining
date_of_birth
is_active
created_at
updated_at
```

Constraints:

``` text
employee_id UNIQUE
```

Foreign key:

``` text
department_id -> departments.id
```

Faculty should normally be deactivated instead of physically deleted.

------------------------------------------------------------------------

# 11. Leave Types Table

``` sql
leave_types
```

Fields:

``` text
id
leave_code
leave_name
description
is_active
created_at
updated_at
```

Examples:

``` text
CL - Casual Leave
EL - Earned Leave
PL - Privilege Leave
ML - Medical Leave
```

Leave types must not be hard-coded.

------------------------------------------------------------------------

# 12. Academic Years Table

``` sql
academic_years
```

Fields:

``` text
id
year_name
start_date
end_date
is_current
is_active
created_at
updated_at
```

Example:

``` text
2026-27
2026-04-01
2027-03-31
```

Business rules:

-   Start date must be before end date.
-   Academic years must not overlap.
-   Normally only one active academic year should be current.

------------------------------------------------------------------------

# 13. Sanctioned Leaves Table

``` sql
sanctioned_leaves
```

Fields:

``` text
id
academic_year_id
leave_type_id
sanctioned_days
applicable_to
created_at
updated_at
```

Example:

  Academic Year   Leave Type     Sanctioned
  --------------- ------------ ------------
  2026-27         CL                     12
  2026-27         EL                     30
  2026-27         PL                     15
  2026-27         ML                     10

Since sanctioned counts apply to all faculty, the initial implementation
should use:

``` text
applicable_to = ALL_FACULTY
```

Unique constraint:

``` text
academic_year_id + leave_type_id
```

Do not create individual faculty allocation records unless future
requirements demand it.

------------------------------------------------------------------------

# 14. Leaves Table

``` sql
leaves
```

Fields:

``` text
id
faculty_id
academic_year_id
leave_type_id
from_date
to_date
number_of_days
remarks
entered_by
created_at
updated_at
```

Foreign keys:

``` text
faculty_id -> faculty.id
academic_year_id -> academic_years.id
leave_type_id -> leave_types.id
entered_by -> users.id
```

------------------------------------------------------------------------

# 15. Permission Manager

This is a core feature.

The Super Admin must be able to grant a faculty user permission to view
their own leave information.

The permission system must be designed so it can be expanded later.

Do not hard-code:

``` text
if user == faculty then allow
```

Instead implement a permission system.

------------------------------------------------------------------------

# 16. Permission Concepts

There are two separate concepts:

## Role

Determines the user's general capabilities.

``` text
SUPER_ADMIN
VIEWER
FACULTY
```

## Permission

Determines access to a specific feature/data scope.

For faculty users, permissions should include at minimum:

``` text
FACULTY_SELF_VIEW
FACULTY_SELF_LEAVE_VIEW
FACULTY_SELF_LEAVE_DETAIL
FACULTY_SELF_REPORT_VIEW
FACULTY_SELF_EXPORT
```

The initial permission manager can expose these as simple selectable
permissions.

------------------------------------------------------------------------

# 17. Recommended Permission Table

``` sql
permissions
```

Fields:

``` text
id
permission_code
permission_name
description
is_active
created_at
updated_at
```

Seed permissions:

``` text
FACULTY_SELF_VIEW
FACULTY_SELF_LEAVE_VIEW
FACULTY_SELF_LEAVE_DETAIL
FACULTY_SELF_REPORT_VIEW
FACULTY_SELF_EXPORT
```

Future permissions may include:

``` text
FACULTY_SELF_LEAVE_BALANCE
FACULTY_SELF_LEAVE_REGISTER
```

------------------------------------------------------------------------

# 18. User Permissions Table

``` sql
user_permissions
```

Fields:

``` text
id
user_id
permission_id
granted_by
granted_at
revoked_at
is_active
created_at
updated_at
```

Foreign keys:

``` text
user_id -> users.id
permission_id -> permissions.id
granted_by -> users.id
```

Unique active permission:

``` text
user_id + permission_id
```

Do not physically remove permission history when possible.

Instead:

``` text
is_active = 0
revoked_at = current timestamp
```

This preserves an audit trail.

------------------------------------------------------------------------

# 19. Permission Manager UI

Super Admin navigation:

``` text
SYSTEM
├── Users
├── Permission Manager
└── Audit Logs
```

Permission Manager page:

``` text
Permission Manager

Search Faculty/User
[________________________]

----------------------------------------------------

User
Amit Kumar
Employee ID: EMP001
Role: FACULTY
Department: Computer Science

Permissions

[x] View Own Profile
[x] View Own Leave
[x] View Own Leave Details
[x] View Own Reports
[ ] Export Own Leave Report

                [Save Permissions]
```

Only Super Admin sees the Save button.

------------------------------------------------------------------------

# 20. Better Permission Manager Workflow

The Super Admin should:

``` text
1. Open Permission Manager.
2. Search/select faculty user.
3. System displays linked faculty information.
4. Display all available permissions.
5. Existing permissions are checked.
6. Admin selects/deselects permissions.
7. Click Save.
8. Server validates Super Admin authorization.
9. Server updates permission records.
10. Audit log records old and new permission state.
11. Show success message.
```

------------------------------------------------------------------------

# 21. Faculty Self-Service Flow

When a faculty user logs in:

``` text
Faculty Login
     |
     v
Authentication
     |
     v
Load User
     |
     v
Load Faculty
     |
     v
Load Permissions
     |
     +---- No self-view permission
     |          |
     |          v
     |      Access Denied
     |
     +---- Permission granted
                |
                v
        Faculty Self Dashboard
                |
                v
        Own Leave Information
```

The faculty user must always be restricted to their own `faculty_id`.

------------------------------------------------------------------------

# 22. Faculty Dashboard

If the faculty user has permission:

``` text
My Dashboard

Faculty Profile
--------------------------------
Name
Employee ID
Designation
Department
Date of Joining
--------------------------------

Leave Summary
--------------------------------
Academic Year: 2026-27

CL    Sanctioned 12 | Taken 4 | Remaining 8
EL    Sanctioned 30 | Taken 7 | Remaining 23
PL    Sanctioned 15 | Taken 2 | Remaining 13
--------------------------------
```

Below:

``` text
My Leave History
```

------------------------------------------------------------------------

# 23. Faculty Data Isolation

This is a critical security requirement.

A faculty user must never be allowed to supply another faculty ID and
retrieve that faculty's data.

Bad:

``` text
GET /faculty/25/leaves
```

where the backend simply trusts `25`.

Correct logic:

``` text
currentUser.faculty_id
```

must be used for FACULTY users.

For example:

``` php
if ($currentUser->role === 'FACULTY') {
    $facultyId = $currentUser->faculty_id;
}
```

Never accept a user-supplied `faculty_id` for self-service requests.

------------------------------------------------------------------------

# 24. IDOR Protection for Faculty

The following must all be protected:

``` text
/faculty/{id}
/leaves/{id}
/reports/faculty-detail
/reports/faculty-summary
/api/faculty/details
/api/reports/*
/reports/export/*
```

For FACULTY role:

``` text
requested faculty_id must equal session user's faculty_id
```

If not:

``` text
403 Forbidden
```

Do not return:

``` text
Faculty not found
```

in a way that leaks whether another ID exists.

------------------------------------------------------------------------

# 25. Faculty Permissions Must Be Data-Scoped

A permission such as:

``` text
FACULTY_SELF_LEAVE_VIEW
```

means:

``` text
View leave records belonging to the currently authenticated faculty user.
```

It does NOT mean:

``` text
View all faculty leave records.
```

This distinction must exist in the authorization service.

------------------------------------------------------------------------

# 26. Authorization Service

Create:

``` text
PermissionService.php
```

Methods:

``` text
hasPermission(userId, permissionCode)
requirePermission(permissionCode)
canViewOwnFacultyData()
canViewFaculty(userId, facultyId)
canExportOwnData()
```

Example logic:

``` text
SUPER_ADMIN
    -> unrestricted

VIEWER
    -> application read-only permissions

FACULTY
    -> only explicitly granted self permissions
```

Never use role checks alone where data scope matters.

------------------------------------------------------------------------

# 27. Leave Entry Process

Only:

``` text
SUPER_ADMIN
```

can create leave entries initially.

Flow:

``` text
Leave Entry
   |
   v
Select Department
   |
   v
Load Active Faculty
   |
   v
Select Faculty
   |
   v
Display Faculty Details
   |
   v
Select Academic Year
   |
   v
Select Leave Type
   |
   v
Select From Date
   |
   v
Select To Date
   |
   v
Calculate Days
   |
   v
Validate
   |
   v
Check Overlap
   |
   v
Save
   |
   v
Audit
```

------------------------------------------------------------------------

# 28. Leave Date Calculation

For initial implementation:

``` text
number_of_days = inclusive calendar days
```

Example:

``` text
10 Aug to 12 Aug = 3 days
```

Client-side JavaScript may display the calculated number, but the server
must calculate it again.

Never trust a browser-submitted `number_of_days`.

------------------------------------------------------------------------

# 29. Leave Validation

Before saving:

-   Faculty exists.
-   Faculty is active.
-   Department relationship is valid.
-   Academic year exists.
-   Academic year is active.
-   Leave type exists.
-   Leave type is active.
-   From date is valid.
-   To date is valid.
-   From date \<= To date.
-   Dates are inside selected academic year.
-   Calculated days \> 0.
-   No prohibited overlap exists.
-   User is Super Admin.

------------------------------------------------------------------------

# 30. Leave Overlap

Reject overlapping leave for the same faculty.

Example existing:

``` text
10 Aug - 15 Aug
```

New:

``` text
12 Aug - 18 Aug
```

Reject.

Also reject:

``` text
05 Aug - 12 Aug
```

and:

``` text
15 Aug - 20 Aug
```

unless business rules are later changed.

------------------------------------------------------------------------

# 31. Leave Balance

Never store a mutable remaining balance.

Calculate:

``` text
Taken = SUM(valid leave records)
Remaining = Sanctioned - Taken
```

For:

``` text
Faculty
Academic Year
Leave Type
```

Example:

``` text
CL sanctioned = 12
CL taken = 4
CL remaining = 8
```

This prevents balance corruption.

------------------------------------------------------------------------

# 32. Reports

Create:

``` text
/reports/faculty-summary
/reports/faculty-detail
/reports/leave-balance
/reports/leave-register
```

Filters:

``` text
Academic Year
Department
Faculty
Leave Type
From Date
To Date
```

------------------------------------------------------------------------

# 33. Faculty Summary Report

Example:

  Faculty      Employee ID   Department     CL   EL   PL   ML   Total
  ------------ ------------- ------------ ---- ---- ---- ---- -------
  Amit Kumar   EMP001        CSE             4    7    2    0      13

Each faculty row should be clickable.

------------------------------------------------------------------------

# 34. Leave Balance Report

  Faculty      Leave Type     Sanctioned   Taken   Remaining
  ------------ ------------ ------------ ------- -----------
  Amit Kumar   CL                     12       4           8
  Amit Kumar   EL                     30       7          23

------------------------------------------------------------------------

# 35. Faculty Detailed Leave

Clicking a faculty summary opens:

``` text
Faculty Leave Details

Faculty:
Amit Kumar
Employee ID:
EMP001
Department:
CSE
Academic Year:
2026-27
```

Then:

  From   To   Leave Type     Days Remarks   Entered By
  ------ ---- ------------ ------ --------- ------------

------------------------------------------------------------------------

# 36. Faculty Self Report

A faculty user with permission must see only:

``` text
My Leave Summary
My Leave Balance
My Leave Details
```

depending on granted permissions.

Example:

``` text
Academic Year
[2026-27]

CL
Sanctioned: 12
Taken: 4
Remaining: 8

EL
Sanctioned: 30
Taken: 7
Remaining: 23
```

The faculty user must never receive unrestricted report filters such as:

``` text
Department = All
Faculty = All
```

The backend must force the faculty scope.

------------------------------------------------------------------------

# 37. Faculty Self Export

If:

``` text
FACULTY_SELF_EXPORT
```

is granted:

``` text
[Export Excel]
[Export PDF]
```

can appear.

Export must be generated using the authenticated user's `faculty_id`.

A malicious request such as:

``` text
/export?faculty_id=999
```

must be ignored/rejected.

------------------------------------------------------------------------

# 38. Viewer Access

Viewer users are read-only.

They may see:

``` text
Departments
Faculty
Leave Types
Academic Years
Sanctioned Leaves
Leave Records
Reports
```

according to configured role permissions.

They cannot:

``` text
Create
Update
Delete
Deactivate
Create users
Grant permissions
Enter leave
```

------------------------------------------------------------------------

# 39. Authorization Matrix

  Feature                     Super Admin              Viewer                 Faculty
  ------------------------- ------------- ------------------- -----------------------
  Dashboard                           Yes                 Yes             Conditional
  Departments View                    Yes                 Yes          No/Conditional
  Department Manage                   Yes                  No                      No
  Faculty View                        Yes                 Yes   Own only if permitted
  Faculty Manage                      Yes                  No                      No
  Leave Types View                    Yes                 Yes                      No
  Leave Types Manage                  Yes                  No                      No
  Academic Year View                  Yes                 Yes          No/Conditional
  Academic Year Manage                Yes                  No                      No
  Sanctioned Leave View               Yes                 Yes          No/Conditional
  Sanctioned Leave Manage             Yes                  No                      No
  Leave View All                      Yes                 Yes                      No
  Leave Create                        Yes                  No                      No
  Leave Edit                          Yes                  No                      No
  Leave Delete                        Yes                  No                      No
  Reports All                         Yes                 Yes                      No
  Own Leave View                      Yes   Yes if applicable     Permission required
  Own Leave Detail                    Yes   Yes if applicable     Permission required
  Own Leave Report                    Yes   Yes if applicable     Permission required
  Own Export                          Yes   Yes if applicable     Permission required
  User Management                     Yes                  No                      No
  Permission Manager                  Yes                  No                      No
  Audit Logs                          Yes                  No                      No

------------------------------------------------------------------------

# 40. Permission Manager Must Be Server-Side Protected

Every permission management endpoint must require:

``` text
authenticated = true
role = SUPER_ADMIN
```

Example:

``` text
GET  /permissions
GET  /permissions/user/{id}
POST /permissions/user/{id}/update
```

Viewer and Faculty must receive:

``` text
403 Forbidden
```

even if they manually call the endpoint.

------------------------------------------------------------------------

# 41. Permission Audit

Every permission change must generate an audit record.

Example:

``` json
{
  "action": "PERMISSIONS_UPDATED",
  "module": "permission_manager",
  "record_id": 25,
  "old_values": {
    "FACULTY_SELF_VIEW": true,
    "FACULTY_SELF_LEAVE_VIEW": false,
    "FACULTY_SELF_LEAVE_DETAIL": false
  },
  "new_values": {
    "FACULTY_SELF_VIEW": true,
    "FACULTY_SELF_LEAVE_VIEW": true,
    "FACULTY_SELF_LEAVE_DETAIL": true
  }
}
```

Record:

``` text
admin user
target user
timestamp
IP
user agent
old permissions
new permissions
```

------------------------------------------------------------------------

# 42. User Management

Super Admin can create:

``` text
VIEWER
FACULTY
```

For FACULTY:

``` text
Username
Full Name
Email
Faculty
Password
Confirm Password
Status
```

The faculty selector must only show active faculty who are not already
linked to another FACULTY account, unless account reassignment is
deliberately implemented.

Do not allow multiple active faculty accounts for the same faculty
record unless explicitly required.

------------------------------------------------------------------------

# 43. Super Admin Account

Do not use default credentials.

During installation:

``` text
Username
Full Name
Password
Confirm Password
```

Password minimum:

``` text
12 characters
```

Prefer a strong passphrase.

Do not expose Super Admin credentials in source code.

------------------------------------------------------------------------

# 44. Login Security

Super Admin login must have:

-   CAPTCHA.
-   Rate limiting.
-   Password hashing.
-   Session regeneration.
-   Secure cookies.
-   Failed login tracking.
-   Temporary lockout.

Suggested initial rate limit:

``` text
5 failed attempts per 15 minutes
```

Then:

``` text
15 minute temporary lock
```

Implement both:

``` text
IP-based throttling
Username/account-based throttling
```

to reduce brute-force attacks.

------------------------------------------------------------------------

# 45. Login Attempts Table

``` sql
login_attempts
```

Fields:

``` text
id
username
ip_address
user_agent
attempted_at
success
```

Indexes:

``` text
username
ip_address
attempted_at
```

Old records should be periodically cleaned.

------------------------------------------------------------------------

# 46. CAPTCHA

CAPTCHA must be verified server-side.

The CAPTCHA secret must never appear in:

-   JavaScript.
-   HTML.
-   Database records.
-   Git repository.

Store secrets in `.env`.

------------------------------------------------------------------------

# 47. Session Security

On login:

``` php
session_regenerate_id(true);
```

Use:

``` text
HttpOnly
Secure
SameSite=Lax or Strict
```

Set explicit timezone:

``` text
Asia/Kolkata
```

Implement idle session timeout.

Suggested default:

``` text
30 minutes
```

After timeout:

``` text
Destroy session
Redirect to login
```

------------------------------------------------------------------------

# 48. CSRF

All state-changing requests require CSRF protection.

Protect:

``` text
POST
PUT
PATCH
DELETE
```

Use cryptographically secure tokens.

Compare using:

``` php
hash_equals()
```

AJAX requests must also carry CSRF protection.

------------------------------------------------------------------------

# 49. SQL Injection Protection

Use PDO prepared statements everywhere.

Never concatenate user input into SQL.

Bad:

``` php
$sql = "SELECT * FROM faculty WHERE id = " . $_GET['id'];
```

Correct:

``` php
$stmt = $pdo->prepare(
    "SELECT id, employee_id, full_name
     FROM faculty
     WHERE id = :id"
);

$stmt->execute(['id' => $id]);
```

------------------------------------------------------------------------

# 50. XSS Protection

Create:

``` php
e($value)
```

which uses:

``` php
htmlspecialchars(
    $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
```

All database values rendered into HTML must be escaped.

This includes:

-   Faculty names.
-   Department names.
-   Designations.
-   Remarks.
-   Leave type names.
-   User names.

------------------------------------------------------------------------

# 51. IDOR Protection

Every record-specific request must verify authorization.

Examples:

``` text
/faculty/123
/leaves/456
/users/20
/permissions/user/25
```

Do not assume the URL ID is authorized.

For FACULTY:

``` text
faculty ID must equal authenticated user's faculty_id
```

For Viewer:

``` text
only allowed read scope
```

For Super Admin:

``` text
full access
```

------------------------------------------------------------------------

# 52. Mass Assignment Protection

Never copy the complete POST body into database updates.

Explicitly whitelist fields.

Example:

``` text
Allowed faculty update fields:

full_name
employee_id
designation
department_id
date_of_joining
date_of_birth
is_active
```

Ignore unexpected parameters.

------------------------------------------------------------------------

# 53. Security Headers

At minimum implement:

``` text
Strict-Transport-Security
X-Content-Type-Options: nosniff
X-Frame-Options: DENY
Referrer-Policy: strict-origin-when-cross-origin
Content-Security-Policy
Permissions-Policy
```

CSP must be compatible with AdminLTE and required local assets.

------------------------------------------------------------------------

# 54. File System Security

The browser must not access:

``` text
.env
.git/
app/
config/
database/
storage/
vendor/
```

Only the `public/` directory should be web-accessible.

No arbitrary upload functionality is required.

Do not add a PHP file manager.

------------------------------------------------------------------------

# 55. Environment Configuration

`.env`:

``` text
APP_ENV=production
APP_DEBUG=false
APP_URL=https://example.com/leave/

APP_TIMEZONE=Asia/Kolkata

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=leave_management
DB_USERNAME=leave_app
DB_PASSWORD=CHANGE_ME

SESSION_SECURE=true
SESSION_TIMEOUT=1800

LOGIN_MAX_ATTEMPTS=5
LOGIN_LOCK_MINUTES=15

CAPTCHA_SITE_KEY=
CAPTCHA_SECRET_KEY=
```

Never commit `.env`.

------------------------------------------------------------------------

# 56. MySQL Security

Never use MySQL root from the application.

Create a dedicated DB user:

``` text
leave_app
```

Grant only required permissions on the application database.

Do not give unnecessary global privileges.

------------------------------------------------------------------------

# 57. Audit Logging

Table:

``` sql
audit_logs
```

Fields:

``` text
id
user_id
action
module
record_id
old_values
new_values
ip_address
user_agent
created_at
```

Log at minimum:

``` text
LOGIN_SUCCESS
LOGIN_FAILED
LOGOUT
PASSWORD_CHANGED

DEPARTMENT_CREATED
DEPARTMENT_UPDATED
DEPARTMENT_DEACTIVATED

FACULTY_CREATED
FACULTY_UPDATED
FACULTY_DEACTIVATED

LEAVE_TYPE_CREATED
LEAVE_TYPE_UPDATED
LEAVE_TYPE_DEACTIVATED

ACADEMIC_YEAR_CREATED
ACADEMIC_YEAR_UPDATED

SANCTIONED_LEAVE_CREATED
SANCTIONED_LEAVE_UPDATED

LEAVE_CREATED
LEAVE_UPDATED
LEAVE_DELETED

USER_CREATED
USER_UPDATED
USER_DEACTIVATED

PERMISSIONS_UPDATED

REPORT_EXPORTED
```

Never log:

``` text
password
password_hash
session ID
CSRF token
CAPTCHA secret
database password
```

------------------------------------------------------------------------

# 58. Leave Deletion Policy

Historical leave data should not normally be physically deleted.

If deletion is required:

-   Super Admin only.
-   Explicit confirmation.
-   CSRF protection.
-   Audit log.
-   Database transaction.
-   Record the deleted data in the audit record where appropriate.

Prefer soft deletion for leave records if operational requirements
permit:

``` text
is_deleted
deleted_at
deleted_by
```

Reports must exclude deleted records.

------------------------------------------------------------------------

# 59. Transactions

Critical operations must use transactions.

Leave creation:

``` text
BEGIN

Validate
Calculate
Check overlap
Insert leave
Write audit log

COMMIT
```

On failure:

``` text
ROLLBACK
```

Permission update:

``` text
BEGIN

Read old permissions
Apply new permissions
Write audit log

COMMIT
```

------------------------------------------------------------------------

# 60. API/AJAX Architecture

Internal AJAX endpoints may include:

``` text
/api/faculty/by-department
/api/faculty/details
/api/leave/calculate
/api/reports/summary
/api/permissions/user
```

Every endpoint must:

1.  Authenticate.
2.  Authorize.
3.  Validate input.
4.  Execute safe database query.
5.  Return controlled JSON.
6.  Never expose SQL errors.

Response:

``` json
{
  "success": true,
  "data": []
}
```

Error:

``` json
{
  "success": false,
  "message": "Unable to process request."
}
```

Do not expose technical exception messages.

------------------------------------------------------------------------

# 61. Route Architecture

``` text
GET  /
GET  /login
POST /login
POST /logout

GET  /dashboard

GET  /departments
GET  /departments/create
POST /departments
GET  /departments/{id}
GET  /departments/{id}/edit
POST /departments/{id}/update
POST /departments/{id}/deactivate

GET  /faculty
GET  /faculty/create
POST /faculty
GET  /faculty/{id}
GET  /faculty/{id}/edit
POST /faculty/{id}/update
POST /faculty/{id}/deactivate

GET  /leave-types
POST /leave-types
POST /leave-types/{id}/update
POST /leave-types/{id}/deactivate

GET  /academic-years
POST /academic-years
POST /academic-years/{id}/update

GET  /sanctioned-leaves
POST /sanctioned-leaves
POST /sanctioned-leaves/{id}/update

GET  /leaves
GET  /leaves/create
POST /leaves
GET  /leaves/{id}
POST /leaves/{id}/update
POST /leaves/{id}/delete

GET  /reports/faculty-summary
GET  /reports/faculty-detail
GET  /reports/leave-balance
GET  /reports/leave-register

GET  /reports/export/excel
GET  /reports/export/pdf

GET  /users
GET  /users/create
POST /users
GET  /users/{id}
POST /users/{id}/update
POST /users/{id}/deactivate

GET  /permissions
GET  /permissions/user/{id}
POST /permissions/user/{id}/update

GET  /audit-logs

GET  /account/password
POST /account/password

GET  /my-dashboard
GET  /my-leaves
GET  /my-leaves/{id}
GET  /my-reports
GET  /my-reports/export/excel
GET  /my-reports/export/pdf
```

The `/my-*` routes must enforce FACULTY role and appropriate self
permissions.

------------------------------------------------------------------------

# 62. Controller/Service/Repository Separation

Controllers handle:

``` text
HTTP request
Input collection
Validation invocation
Service invocation
Response
```

Services handle:

``` text
Business rules
Authorization decisions
Transactions
Calculations
Workflow
```

Repositories handle:

``` text
Database operations
Queries
Inserts
Updates
Aggregations
```

Do not put SQL inside views.

Do not put business logic inside views.

Do not duplicate business rules across controllers.

------------------------------------------------------------------------

# 63. PermissionService Responsibilities

`PermissionService.php` must centralize authorization logic.

Required methods:

``` text
hasPermission($userId, $permissionCode)
requirePermission($permissionCode)
requireRole($role)
requireSuperAdmin()
requireFacultySelfPermission($permissionCode)
canAccessFaculty($user, $facultyId)
canAccessLeave($user, $leaveId)
canExportOwnData($user)
```

Important:

``` text
hasPermission()
```

checks whether a permission exists.

But:

``` text
canAccessFaculty()
```

must additionally enforce data scope.

This prevents the dangerous situation where a faculty user has a general
permission but can change a URL parameter to access someone else's
records.

------------------------------------------------------------------------

# 64. Faculty Self-Access Rules

For a FACULTY user:

### Profile

Allowed only if:

``` text
FACULTY_SELF_VIEW
```

### Leave list

Allowed only if:

``` text
FACULTY_SELF_LEAVE_VIEW
```

### Leave detail

Allowed only if:

``` text
FACULTY_SELF_LEAVE_DETAIL
```

### Reports

Allowed only if:

``` text
FACULTY_SELF_REPORT_VIEW
```

### Export

Allowed only if:

``` text
FACULTY_SELF_EXPORT
```

And all queries must force:

``` text
leaves.faculty_id = authenticated_user.faculty_id
```

------------------------------------------------------------------------

# 65. Faculty User Cannot Modify Data

Even if a faculty user has:

``` text
FACULTY_SELF_LEAVE_VIEW
FACULTY_SELF_EXPORT
```

they still cannot:

``` text
POST /leaves
POST /leaves/123/update
POST /leaves/123/delete
```

These are separate capabilities.

Do not accidentally make "view own leave" equivalent to "manage own
leave".

------------------------------------------------------------------------

# 66. AdminLTE Sidebar

Super Admin:

``` text
Dashboard

MASTER DATA
├── Departments
├── Faculty
├── Leave Types
├── Academic Years
└── Sanctioned Leaves

LEAVE MANAGEMENT
└── Leave Entry

REPORTS
├── Faculty Summary
├── Leave Balance
└── Leave Register

SYSTEM
├── Users
├── Permission Manager
├── Audit Logs
└── Change Password
```

Viewer:

``` text
Dashboard

MASTER DATA
├── Departments
├── Faculty
├── Leave Types
└── Academic Years

REPORTS
├── Faculty Summary
├── Leave Balance
└── Leave Register

ACCOUNT
└── Change Password
```

Faculty:

``` text
My Dashboard
My Profile
My Leave
My Reports
Change Password
```

Only display Faculty items if the corresponding permissions exist.

Again, UI visibility is not the security mechanism.

------------------------------------------------------------------------

# 67. Faculty Permission UX

The Permission Manager should make scope obvious.

Do NOT label a permission simply:

``` text
View Leave
```

Use:

``` text
View Own Leave
View Own Leave Details
View Own Leave Reports
Export Own Leave
```

This prevents administrators from misunderstanding the permission scope.

------------------------------------------------------------------------

# 68. Permission Revocation

When Super Admin unchecks a permission:

``` text
1. Verify Super Admin.
2. Verify target user.
3. Verify permission.
4. Set user_permissions.is_active = 0.
5. Set revoked_at.
6. Record granted_by/current admin.
7. Write audit record.
8. Commit transaction.
```

The faculty user's next request must immediately reflect the revoked
permission.

Do not cache permissions indefinitely.

------------------------------------------------------------------------

# 69. Permission Changes and Sessions

When permissions change, do not require the faculty user to log out
before changes take effect.

Permission checks should query the current permission state or use a
short-lived cache.

Recommended initial implementation:

``` text
Load permissions on each protected self-service request.
```

For a small/medium system this is simple and reliable.

If caching is introduced later, invalidate permission cache immediately
when permissions change.

------------------------------------------------------------------------

# 70. Report Export

Use PhpSpreadsheet for Excel.

Use Dompdf or mPDF for PDF.

Exports:

``` text
Faculty Summary.xlsx
Leave Balance.xlsx
Leave Register.xlsx
Faculty Detail.xlsx
```

For faculty users:

``` text
My Leave Summary.xlsx
My Leave Details.xlsx
```

if `FACULTY_SELF_EXPORT` is granted.

------------------------------------------------------------------------

# 71. Export Security

Never allow:

``` text
/export?faculty_id=999
```

to override the current user's data scope.

For faculty users:

``` text
effectiveFacultyId = sessionUser.faculty_id
```

For Super Admin:

``` text
effectiveFacultyId = validated filter
```

For Viewer:

``` text
effectiveFacultyId = validated report scope
```

All export endpoints require authentication.

------------------------------------------------------------------------

# 72. Report Query Performance

Use SQL aggregation.

Avoid:

``` text
Load all leaves into PHP
Loop over every faculty
Run another SQL query for each faculty
```

This creates N+1 queries.

Prefer SQL:

``` text
SUM()
COUNT()
GROUP BY
JOIN
```

with appropriate indexes.

------------------------------------------------------------------------

# 73. Required Database Indexes

At minimum:

``` text
faculty.employee_id
faculty.department_id
faculty.is_active

leaves.faculty_id
leaves.academic_year_id
leaves.leave_type_id
leaves.from_date
leaves.to_date

sanctioned_leaves.academic_year_id
sanctioned_leaves.leave_type_id

login_attempts.username
login_attempts.ip_address
login_attempts.attempted_at

audit_logs.user_id
audit_logs.created_at

user_permissions.user_id
user_permissions.permission_id
user_permissions.is_active
```

Add composite indexes based on actual report query plans.

------------------------------------------------------------------------

# 74. Date/Timezone Rules

Use:

``` text
Asia/Kolkata
```

for application timezone.

Use MySQL:

``` text
DATE
```

for:

``` text
DOB
DOJ
academic year dates
leave dates
```

Use timestamps for:

``` text
created_at
updated_at
login attempts
audit events
permission grants/revocations
```

Store timestamps consistently.

------------------------------------------------------------------------

# 75. Error Handling

Provide:

``` text
404 Not Found
403 Forbidden
419 CSRF Error
429 Too Many Requests
500 Internal Server Error
```

Never expose:

``` text
SQL query
filesystem path
stack trace
database credentials
PHP warning
exception details
```

Generate a safe reference ID:

``` text
ERR-20260901-ABC123
```

Log technical details server-side.

------------------------------------------------------------------------

# 76. Production Logging

Application log:

``` text
storage/logs/app.log
```

Security log:

``` text
storage/logs/security.log
```

Business audit:

``` text
audit_logs
```

Never expose storage directory publicly.

------------------------------------------------------------------------

# 77. Installation

Provide a secure installer or CLI setup.

Process:

``` text
1. Check PHP version.
2. Check required extensions.
3. Check database connectivity.
4. Create database/schema.
5. Create required seed permissions.
6. Create initial Super Admin.
7. Configure environment.
8. Verify application.
9. Disable/remove installer.
```

Required PHP extensions:

``` text
PDO
pdo_mysql
mbstring
openssl
json
fileinfo
```

Additional extensions may be required by the PDF/Excel libraries.

------------------------------------------------------------------------

# 78. Initial Seed Data

Seed only development-safe data.

Suggested leave types:

``` text
CL
EL
PL
ML
```

Do not assume these are the final institutional leave types.

Admin must be able to manage them.

Do not seed a production password.

------------------------------------------------------------------------

# 79. Backup

Document:

``` text
Database backup
Application backup
Configuration backup
```

Use:

``` text
mysqldump
```

Recommended retention:

``` text
Daily
Weekly
Monthly
```

Backups must not be inside the public directory.

------------------------------------------------------------------------

# 80. Security Test Matrix

The AI coding agent must test:

``` text
[ ] SQL injection on every input
[ ] XSS in faculty name
[ ] XSS in department name
[ ] XSS in designation
[ ] XSS in remarks
[ ] CSRF on every mutation
[ ] Viewer cannot mutate data
[ ] Faculty cannot mutate data
[ ] Faculty cannot view another faculty
[ ] Faculty cannot manipulate faculty_id
[ ] Faculty cannot manipulate leave_id
[ ] Faculty cannot manipulate export filters
[ ] Faculty cannot access admin routes
[ ] Viewer cannot access Permission Manager
[ ] Faculty cannot access Permission Manager
[ ] Non-admin cannot grant permissions
[ ] Revoked permission immediately blocks access
[ ] Missing permission blocks access
[ ] Brute force login is rate limited
[ ] CAPTCHA is enforced for Super Admin
[ ] Session ID regenerates after login
[ ] Session expires after inactivity
[ ] IDOR is blocked
[ ] Path traversal is blocked
[ ] Open redirect is blocked
[ ] .env is inaccessible
[ ] storage is inaccessible
[ ] application source is inaccessible
[ ] SQL errors are not exposed
[ ] Export endpoints require authentication
[ ] Export respects authorization
[ ] Leave overlap is rejected
[ ] Invalid academic year dates are rejected
[ ] Invalid leave dates are rejected
[ ] Inactive faculty cannot receive new leave
[ ] Inactive leave type cannot receive new leave
[ ] Days are calculated server-side
```

------------------------------------------------------------------------

# 81. Functional Test Cases

## Department

``` text
Create
View
Edit
Deactivate
Duplicate code rejected
Duplicate name rejected
```

## Faculty

``` text
Create
View
Edit
Deactivate
Duplicate employee ID rejected
Department filtering
Faculty detail
```

## Leave Type

``` text
Create
Edit
Deactivate
Duplicate code rejected
```

## Academic Year

``` text
Create
Edit
Current year
Overlapping year rejected
```

## Sanctioned Leave

``` text
Create
Edit
Duplicate year/type rejected
Correct sanctioned value
```

## Leave

``` text
Create
View
Edit
Delete according to policy
Correct day calculation
Overlap rejection
Balance calculation
```

## Users

``` text
Create Viewer
Create Faculty user
Deactivate user
Reset/change password
Duplicate username rejected
```

## Permissions

``` text
Grant own-profile view
Grant own-leave view
Grant own-detail view
Grant own-report view
Grant export
Revoke permission
Audit permission changes
```

------------------------------------------------------------------------

# 82. Permission Test Scenarios

These are mandatory.

## Scenario A

Faculty user has no permissions.

Expected:

``` text
Login succeeds.
Dashboard access is limited.
Own leave data is not accessible.
```

## Scenario B

Grant:

``` text
FACULTY_SELF_LEAVE_VIEW
```

Expected:

``` text
Faculty can view own leave list.
```

Cannot:

``` text
View another faculty.
View leave details if detail permission is not granted.
Export unless export permission exists.
Modify anything.
```

## Scenario C

Grant:

``` text
FACULTY_SELF_LEAVE_DETAIL
```

Expected:

``` text
Faculty can open their own leave details.
```

## Scenario D

Grant:

``` text
FACULTY_SELF_EXPORT
```

Expected:

``` text
Faculty can export only their own data.
```

## Scenario E

Revoke all permissions.

Expected:

``` text
Faculty immediately loses self-service access.
```

## Scenario F

Faculty changes URL:

``` text
/my-leaves?faculty_id=999
```

Expected:

``` text
Parameter ignored or request rejected.
No data for faculty 999 returned.
```

## Scenario G

Faculty calls:

``` text
/leaves/999
```

where leave 999 belongs to another faculty.

Expected:

``` text
403 Forbidden
```

------------------------------------------------------------------------

# 83. Recommended Permission Seed

``` text
FACULTY_SELF_VIEW
    View own faculty profile

FACULTY_SELF_LEAVE_VIEW
    View own leave records

FACULTY_SELF_LEAVE_DETAIL
    View detailed information for own leave records

FACULTY_SELF_REPORT_VIEW
    View own leave summary/balance reports

FACULTY_SELF_EXPORT
    Export own leave reports
```

Optional future permission:

``` text
FACULTY_SELF_LEAVE_BALANCE
```

------------------------------------------------------------------------

# 84. Permission Architecture Example

``` text
User
 |
 +-- role = FACULTY
 |
 +-- faculty_id = 25
 |
 +-- permissions
       |
       +-- FACULTY_SELF_VIEW
       +-- FACULTY_SELF_LEAVE_VIEW
       +-- FACULTY_SELF_LEAVE_DETAIL
       +-- FACULTY_SELF_REPORT_VIEW
       +-- FACULTY_SELF_EXPORT
```

When requesting:

``` text
GET /my-leaves
```

authorization flow:

``` text
Authenticated?
    |
    YES
    |
    v
Role = FACULTY?
    |
    YES
    |
    v
Has FACULTY_SELF_LEAVE_VIEW?
    |
    YES
    |
    v
Use session faculty_id
    |
    v
Query leaves WHERE faculty_id = session faculty_id
```

Never:

``` text
Query leaves WHERE faculty_id = $_GET['faculty_id']
```

for self-service.

------------------------------------------------------------------------

# 85. Dashboard Design

Super Admin dashboard:

``` text
Total Departments
Total Faculty
Active Faculty
Leave Types
Current Academic Year
Total Leave Entries
Leave Taken This Year
```

Viewer dashboard:

``` text
Faculty Count
Current Academic Year
Leave Statistics
```

Faculty dashboard:

``` text
My Profile
My Leave Summary
My Leave Balance
My Recent Leave
```

Only show faculty widgets for which permission exists.

------------------------------------------------------------------------

# 86. Master Screen Standards

All masters should use a consistent AdminLTE design:

``` text
Page Header
Breadcrumb
Card
Search/filter
DataTable
Pagination
Create button where permitted
Action column where permitted
```

Viewer/FACULTY views must not show write controls.

However, backend authorization remains mandatory.

------------------------------------------------------------------------

# 87. Leave Entry UI

``` text
------------------------------------------------
Leave Entry
------------------------------------------------

Department
[ Computer Science ▼ ]

Faculty
[ Amit Kumar - EMP001 ▼ ]

Faculty Information
-----------------------------------------------
Employee ID
Name
Designation
Department
Date of Joining
Date of Birth
-----------------------------------------------

Academic Year
[ 2026-27 ▼ ]

Leave Type
[ Casual Leave ▼ ]

From Date
[ 10/08/2026 ]

To Date
[ 12/08/2026 ]

Number of Days
[ 3 ]

Remarks
[........................................]

[ Save Leave ]
```

Only Super Admin can access this screen.

------------------------------------------------------------------------

# 88. Faculty Self UI

``` text
------------------------------------------------
My Leave
------------------------------------------------

Faculty
Amit Kumar
EMP001
Computer Science

Academic Year
[ 2026-27 ]

------------------------------------------------

Leave Balance

CL     12 sanctioned | 4 taken | 8 remaining
EL     30 sanctioned | 7 taken | 23 remaining
PL     15 sanctioned | 2 taken | 13 remaining

------------------------------------------------

Leave History

From       To         Type    Days
10-Aug     12-Aug     CL      3
15-Sep     17-Sep     EL      3
```

No:

``` text
Edit
Delete
Save
Approve
```

buttons.

------------------------------------------------------------------------

# 89. Report Export Design

Every report export should include:

``` text
Institution Name
Faculty Leave Management System
Report Title
Academic Year
Selected filters
Generated date/time
Generated by
```

PDF:

``` text
Header
Report information
Data table
Footer
Page number
```

Excel:

``` text
Report title
Filters
Generated metadata
Data
```

------------------------------------------------------------------------

# 90. Performance Requirements

Target:

``` text
10,000+ faculty
500,000+ leave records
```

Use:

-   Indexed columns.
-   Server-side pagination.
-   SQL aggregation.
-   Prepared statements.
-   Select only required columns.
-   Avoid N+1 queries.
-   Avoid loading unnecessary leave history.

------------------------------------------------------------------------

# 91. Data Integrity

Use foreign keys.

Do not allow:

``` text
leave.faculty_id
```

to reference an invalid faculty.

Do not allow:

``` text
sanctioned_leave.leave_type_id
```

to reference a nonexistent leave type.

Do not allow orphan permission records.

------------------------------------------------------------------------

# 92. Concurrency

Critical operations should be transaction-safe.

For sanctioned leave configuration:

``` text
academic_year_id + leave_type_id
```

must be unique.

For permissions:

``` text
user_id + permission_id
```

must not produce multiple active duplicate records.

For leave:

Use transaction and overlap checking carefully to reduce race
conditions.

------------------------------------------------------------------------

# 93. Security Philosophy

The application must follow:

``` text
Never trust:
- URL parameters
- POST data
- GET data
- hidden fields
- JavaScript
- dropdown values
- client-side calculations
- cookies
- user-controlled IDs
```

Always verify server-side:

``` text
Identity
Role
Permission
Data scope
Record state
Business rules
CSRF
Input format
```

------------------------------------------------------------------------

# 94. No Unnecessary Attack Surface

Do not implement:

``` text
File upload
PHP file manager
Remote URL downloader
Command execution
SQL console
Plugin installer
Dynamic PHP execution
User HTML editor
```

unless explicitly requested later.

------------------------------------------------------------------------

# 95. Development Phases

## Phase 1 - Foundation

Implement:

``` text
Project structure
Composer
Environment
PDO
Router
Request
Response
Error handling
Logging
```

## Phase 2 - Security

Implement:

``` text
Authentication
Session security
RBAC
Permission service
CSRF
Rate limiting
CAPTCHA
Security headers
Audit logging
```

## Phase 3 - Database

Implement:

``` text
users
departments
faculty
leave_types
academic_years
sanctioned_leaves
leaves
permissions
user_permissions
audit_logs
login_attempts
```

## Phase 4 - UI

Implement:

``` text
AdminLTE
Bootstrap 5
Login
Dashboard
Sidebar
Navbar
Tables
Forms
Modals
Alerts
```

## Phase 5 - Masters

Implement:

``` text
Departments
Faculty
Leave Types
Academic Years
Sanctioned Leaves
```

## Phase 6 - Users & Permissions

Implement:

``` text
User Management
Faculty User Linking
Permission Manager
Permission Audit
```

## Phase 7 - Leave Management

Implement:

``` text
Department filtering
Faculty filtering
Faculty detail
Leave entry
Date calculation
Overlap protection
Leave balance
```

## Phase 8 - Reports

Implement:

``` text
Faculty Summary
Leave Balance
Leave Register
Faculty Detail
Faculty Self Reports
```

## Phase 9 - Export

Implement:

``` text
Excel
PDF
```

## Phase 10 - Security Testing

Run the full security matrix.

## Phase 11 - Deployment

Configure:

``` text
HTTPS
Server directory password
PHP
MySQL
Database permissions
Filesystem permissions
Backups
Logs
```

------------------------------------------------------------------------

# 96. AI Coding Agent Rules

The coding agent MUST follow these rules:

1.  Do not use a PHP framework.
2.  Use Core PHP.
3.  Use PDO prepared statements for all SQL.
4.  Never concatenate untrusted input into SQL.
5.  Never trust client-side validation.
6.  Every mutation requires CSRF validation.
7.  Every protected endpoint requires authentication.
8.  Every administrative endpoint requires Super Admin authorization.
9.  Viewer is read-only.
10. Faculty is read-only unless future functionality explicitly changes
    this.
11. Faculty permissions are self-data permissions only.
12. Never trust a faculty_id supplied by a faculty user.
13. Always use authenticated session `faculty_id` for self-service.
14. Every record-specific request must perform authorization.
15. Passwords must use secure password hashing.
16. Never store plaintext passwords.
17. Super Admin login requires CAPTCHA.
18. Login must be rate limited.
19. Sessions must be regenerated after login.
20. Sessions must have secure cookie flags.
21. Sessions must expire after inactivity.
22. All important actions must be audited.
23. Never log secrets.
24. Leave balance must be calculated, not manually stored.
25. Leave days must be calculated server-side.
26. Validate leave against academic year.
27. Prevent overlapping leave.
28. Use transactions for critical operations.
29. Never expose database errors.
30. Never expose `.env`.
31. Never expose application source.
32. Never expose storage.
33. Escape HTML output.
34. Prevent IDOR.
35. Prevent mass assignment.
36. Validate report filters server-side.
37. Exports require authorization.
38. Faculty exports must always be scoped to the authenticated faculty.
39. Permission changes must be audited.
40. Revoked permissions must take effect immediately.
41. Do not add unrequested features.
42. Do not rely on UI button hiding for security.
43. Test every endpoint directly, not only through the UI.
44. Include functional tests.
45. Include security tests.
46. Do not leave default production credentials.
47. Do not leave installer enabled after setup.
48. Use Asia/Kolkata timezone.
49. Optimize report queries for large datasets.
50. Before declaring completion, execute the complete functional and
    security checklist.

------------------------------------------------------------------------

# 97. Final Architecture

``` text
                         INTERNET
                            |
                            v
                         HTTPS
                            |
                            v
                 DIRECTORY PASSWORD
                  HTTP BASIC AUTH
                            |
                            v
                       WEB SERVER
                            |
                            v
                   public/index.php
                            |
                            v
                         ROUTER
                            |
                            v
                 SECURITY MIDDLEWARE
                            |
            +---------------+----------------+
            |               |                |
            v               v                v
       Authentication   CSRF Check      Authorization
                                            |
                         +------------------+----------------+
                         |                  |                |
                         v                  v                v
                    SUPER_ADMIN          VIEWER           FACULTY
                         |                  |                |
                         |                  |                |
                         v                  v                v
                   Full Access        Read Access      Permission Scope
                                                              |
                                                              v
                                                       Own Faculty Only
                         |
                         v
                    CONTROLLER
                         |
                         v
                      SERVICE
                         |
             +-----------+------------+
             |                        |
             v                        v
        REPOSITORY              AUDIT SERVICE
             |                        |
             v                        v
            PDO                  Audit Logs
             |
             v
           MySQL
```

------------------------------------------------------------------------

# 98. Core Security Boundary

The most important rule in the entire application is:

``` text
Authentication != Authorization
Role != Permission
Permission != Data Scope
```

For example:

``` text
FACULTY
+
FACULTY_SELF_LEAVE_VIEW
```

means:

``` text
Authenticated faculty user
can view
only their own leave records
```

It does NOT mean:

``` text
can view every leave record
```

Likewise:

``` text
FACULTY_SELF_EXPORT
```

means:

``` text
export own data only
```

It does NOT mean:

``` text
export arbitrary faculty data by changing URL parameters
```

------------------------------------------------------------------------

# 99. Expected Final Deliverables

The AI coding agent must deliver:

``` text
✓ Complete Core PHP application
✓ MySQL schema
✓ Database migrations/schema
✓ Development seed data
✓ AdminLTE + Bootstrap 5 UI
✓ HTTP directory protection documentation
✓ Super Admin login
✓ Viewer login
✓ Faculty login
✓ CAPTCHA
✓ Login rate limiting
✓ Session hardening
✓ CSRF protection
✓ RBAC
✓ Permission Manager
✓ Faculty self-service permissions
✓ Department Master
✓ Faculty Master
✓ Leave Type Master
✓ Academic Year Master
✓ Sanctioned Leave Master
✓ User Management
✓ Leave Entry
✓ Faculty filtering
✓ Faculty details
✓ Leave validation
✓ Leave overlap validation
✓ Leave balance calculation
✓ Faculty Summary
✓ Leave Balance
✓ Leave Register
✓ Faculty Detail Report
✓ Faculty Self Reports
✓ Excel export
✓ PDF export
✓ Audit logs
✓ Security logging
✓ Error handling
✓ Security headers
✓ Production configuration
✓ Database backup documentation
✓ Deployment documentation
✓ Functional tests
✓ Security tests
✓ README
```

------------------------------------------------------------------------

# 100. Definition of Done

The project is NOT considered complete until all of the following are
true:

``` text
[ ] Application runs on supported PHP version.
[ ] MySQL schema installs cleanly.
[ ] Super Admin can log in.
[ ] Super Admin login has CAPTCHA and rate limiting.
[ ] Viewer can log in.
[ ] Faculty user can log in.
[ ] Faculty can be linked to a faculty master record.
[ ] Permission Manager works.
[ ] Super Admin can grant own-data permissions.
[ ] Super Admin can revoke own-data permissions.
[ ] Permission changes are audited.
[ ] Faculty can only see their own data.
[ ] Faculty cannot manipulate faculty_id to see another user.
[ ] Faculty cannot access admin functions.
[ ] Viewer cannot perform write operations.
[ ] Department Master works.
[ ] Faculty Master works.
[ ] Leave Type Master works.
[ ] Academic Year Master works.
[ ] Sanctioned Leave Master works.
[ ] Leave Entry works.
[ ] Leave dates are validated.
[ ] Leave days are calculated server-side.
[ ] Overlapping leave is rejected.
[ ] Leave balance is correct.
[ ] Faculty Summary works.
[ ] Detailed report works.
[ ] Leave Balance report works.
[ ] Leave Register works.
[ ] Excel export works.
[ ] PDF export works.
[ ] Faculty self-export respects own-data scope.
[ ] CSRF protection works.
[ ] SQL injection tests pass.
[ ] XSS tests pass.
[ ] IDOR tests pass.
[ ] Session security tests pass.
[ ] Rate limiting tests pass.
[ ] Sensitive directories are inaccessible.
[ ] Production debug mode is disabled.
[ ] No plaintext passwords exist.
[ ] No secrets are committed.
[ ] Audit logs work.
[ ] Backup procedure is documented.
[ ] Deployment procedure is documented.
```

------------------------------------------------------------------------

# 101. Final Implementation Principle

Build the system as a **secure administrative application with
controlled self-service**, not as a collection of CRUD pages.

The permission model must be:

``` text
User
  |
  +-- Role
  |
  +-- Permissions
  |
  +-- Data Scope
```

For Super Admin:

``` text
SUPER_ADMIN
    -> full system scope
```

For Viewer:

``` text
VIEWER
    -> read-only application scope
```

For Faculty:

``` text
FACULTY
    -> explicitly granted permissions
    -> own faculty record only
    -> own leave data only
    -> no write access
```

Every request must pass:

``` text
Authentication
      ↓
Role Authorization
      ↓
Permission Authorization
      ↓
Data-Scope Authorization
      ↓
Business Validation
      ↓
Database Operation
      ↓
Audit
```

This architecture should be treated as the authoritative specification
for the AI coding agent. Do not simplify the permission/security layers
merely to reduce implementation effort.
