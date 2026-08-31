#!/bin/bash
BASE="http://localhost:81/jrsu_leave_system/public"
COOKIE="/tmp/valid_cookie.txt"
rm -f "$COOKIE"
# Login
curl -s -c "$COOKIE" "$BASE/login" > /tmp/v_login.html
CSRF=$(grep -o 'name="csrf_token" value="[^"]*"' /tmp/v_login.html | tail -1 | cut -d'"' -f4)
CAPTCHA=$(cat /tmp/v_login.html | php -r "preg_match('/<span[^>]*>([A-Za-z0-9]{6})<\/span>/', file_get_contents('php://stdin'), \$m); echo \$m[1]??'';")
curl -s -c "$COOKIE" -b "$COOKIE" -L "$BASE/login/do-login" -d "csrf_token=$CSRF&username=admin&password=Admin@12345678&captcha=$CAPTCHA" > /tmp/v_dash.html
if grep -q "Departments" /tmp/v_dash.html; then echo "PASS Login admin"; else echo "FAIL Login"; fi

get_csrf() {
  curl -s -b "$COOKIE" "$1" > /tmp/v_form.html
  grep -o 'name="csrf_token" value="[^"]*"' /tmp/v_form.html | tail -1 | cut -d'"' -f4
}

# Dept valid
CSRF=$(get_csrf "$BASE/departments/create")
curl -s -b "$COOKIE" -c "$COOKIE" -L -o /tmp/v_resp.html -w "HTTP:%{http_code}\n" -d "csrf_token=$CSRF&department_code=CHE&department_name=Chemical" "$BASE/departments/store" > /tmp/v_http.txt
cat /tmp/v_http.txt
if grep -q "Departments" /tmp/v_resp.html; then echo "PASS Dept valid CHE"; else echo "FAIL Dept valid"; fi
# Dept duplicate
CSRF=$(get_csrf "$BASE/departments/create")
curl -s -b "$COOKIE" -L -o /tmp/v_resp2.html -d "csrf_token=$CSRF&department_code=CSE&department_name=Dup" "$BASE/departments/store"
if grep -q "already exists" /tmp/v_resp2.html; then echo "PASS Dept duplicate rejected"; else echo "FAIL Dept duplicate"; cat /tmp/v_resp2.html | head -20; fi

# Faculty valid
CSRF=$(get_csrf "$BASE/faculty/create")
curl -s -b "$COOKIE" -L -o /tmp/v_f.html -d "csrf_token=$CSRF&employee_id=EMP005&full_name=Validation Faculty&designation=Lecturer&department_id=1" "$BASE/faculty/store"
if grep -q "Faculty" /tmp/v_f.html; then echo "PASS Faculty EMP005"; else echo "FAIL Faculty"; fi
# Faculty duplicate
CSRF=$(get_csrf "$BASE/faculty/create")
curl -s -b "$COOKIE" -L -o /tmp/v_f2.html -d "csrf_token=$CSRF&employee_id=EMP001&full_name=Dup" "$BASE/faculty/store"
if grep -q "already exists" /tmp/v_f2.html; then echo "PASS Faculty duplicate rejected"; else echo "FAIL Faculty dup"; fi

# LeaveType valid
CSRF=$(get_csrf "$BASE/leave-types/create")
curl -s -b "$COOKIE" -L -o /tmp/v_lt.html -d "csrf_token=$CSRF&leave_code=SL&leave_name=Sick Leave" "$BASE/leave-types/store"
if grep -q "Leave Types" /tmp/v_lt.html; then echo "PASS LeaveType SL"; else echo "FAIL LeaveType"; head -20 /tmp/v_lt.html; fi
# LeaveType duplicate
CSRF=$(get_csrf "$BASE/leave-types/create")
curl -s -b "$COOKIE" -L -o /tmp/v_lt2.html -d "csrf_token=$CSRF&leave_code=CL&leave_name=Dup" "$BASE/leave-types/store"
if grep -q "already exists" /tmp/v_lt2.html; then echo "PASS LeaveType dup rejected"; else echo "FAIL LeaveType dup"; fi

# Academic Year valid 2028-29
CSRF=$(get_csrf "$BASE/academic-years/create")
curl -s -b "$COOKIE" -L -o /tmp/v_ay.html -d "csrf_token=$CSRF&year_name=2028-29&start_date=2028-04-01&end_date=2029-03-31&is_current=0" "$BASE/academic-years/store"
if grep -q "Academic Years" /tmp/v_ay.html; then echo "PASS AY 2028-29"; else echo "FAIL AY"; fi
# Overlap
CSRF=$(get_csrf "$BASE/academic-years/create")
curl -s -b "$COOKIE" -L -o /tmp/v_ay2.html -d "csrf_token=$CSRF&year_name=2026-OVER&start_date=2026-06-01&end_date=2026-09-30&is_current=0" "$BASE/academic-years/store"
if grep -q "overlap" /tmp/v_ay2.html; then echo "PASS AY overlap rejected"; else echo "FAIL AY overlap"; fi

# Sanctioned valid
CSRF=$(get_csrf "$BASE/sanctioned-leaves/create")
curl -s -b "$COOKIE" -L -o /tmp/v_sl.html -d "csrf_token=$CSRF&academic_year_id=2&leave_type_id=2&sanctioned_days=20" "$BASE/sanctioned-leaves/store"
if grep -q "Sanctioned" /tmp/v_sl.html; then echo "PASS Sanctioned valid"; else echo "FAIL Sanctioned"; fi
# Duplicate sanctioned
CSRF=$(get_csrf "$BASE/sanctioned-leaves/create")
curl -s -b "$COOKIE" -L -o /tmp/v_sl2.html -d "csrf_token=$CSRF&academic_year_id=1&leave_type_id=1&sanctioned_days=99" "$BASE/sanctioned-leaves/store"
if grep -q "already exists" /tmp/v_sl2.html; then echo "PASS Sanctioned dup rejected"; else echo "FAIL Sanctioned dup"; fi

# Leaves valid
CSRF=$(get_csrf "$BASE/leaves/create")
curl -s -b "$COOKIE" -L -o /tmp/v_lv.html -w "HTTP:%{http_code}\n" -d "csrf_token=$CSRF&faculty_id=1&academic_year_id=1&leave_type_id=2&from_date=2026-09-15&to_date=2026-09-16&remarks=Validation" "$BASE/leaves/store" > /tmp/v_lv_http.txt
cat /tmp/v_lv_http.txt
if grep -q "Leave Records" /tmp/v_lv.html; then echo "PASS Leave valid EL"; else echo "FAIL Leave"; cat /tmp/v_lv.html | head -20; fi
# Overlap leave
CSRF=$(get_csrf "$BASE/leaves/create")
curl -s -b "$COOKIE" -L -o /tmp/v_lv2.html -d "csrf_token=$CSRF&faculty_id=1&academic_year_id=1&leave_type_id=1&from_date=2026-08-11&to_date=2026-08-13&remarks=Overlap" "$BASE/leaves/store"
if grep -q "overlap" /tmp/v_lv2.html; then echo "PASS Leave overlap rejected"; else echo "FAIL Leave overlap"; cat /tmp/v_lv2.html | head -20; fi
# Date outside AY
CSRF=$(get_csrf "$BASE/leaves/create")
curl -s -b "$COOKIE" -L -o /tmp/v_lv3.html -d "csrf_token=$CSRF&faculty_id=1&academic_year_id=1&leave_type_id=1&from_date=2028-01-01&to_date=2028-01-02&remarks=Outside" "$BASE/leaves/store"
if grep -q "inside" /tmp/v_lv3.html; then echo "PASS Leave outside AY rejected"; else echo "FAIL Leave outside"; cat /tmp/v_lv3.html | head -20; fi

# Users valid
CSRF=$(get_csrf "$BASE/users/create")
UNAME="testuser$(date +%s)"
curl -s -b "$COOKIE" -L -o /tmp/v_user.html -d "csrf_token=$CSRF&username=$UNAME&full_name=Test User&email=test@example.com&password=TestPass@123456&role=VIEWER" "$BASE/users/store"
if grep -q "Users" /tmp/v_user.html; then echo "PASS User $UNAME"; else echo "FAIL User"; fi
# Duplicate user
CSRF=$(get_csrf "$BASE/users/create")
curl -s -b "$COOKIE" -L -o /tmp/v_user2.html -d "csrf_token=$CSRF&username=admin&full_name=Dup&password=TestPass@123456&role=VIEWER" "$BASE/users/store"
if grep -q "already exists" /tmp/v_user2.html; then echo "PASS User dup rejected"; else echo "FAIL User dup"; fi

# Permissions
curl -s -b "$COOKIE" "$BASE/permissions" > /tmp/v_perm.html
if grep -q "Permission Manager" /tmp/v_perm.html; then echo "PASS Permissions page"; else echo "FAIL Permissions"; fi

# DT checks
curl -s -b "$COOKIE" "$BASE/api/departments?draw=1&start=0&length=5" > /tmp/v_dt.json
if grep -q "recordsTotal" /tmp/v_dt.json; then echo "PASS DT departments API"; else echo "FAIL DT"; fi
curl -s -b "$COOKIE" "$BASE/api/leaves?draw=1&start=0&length=5" > /tmp/v_dt2.json
if grep -q "Amit Kumar" /tmp/v_dt2.json; then echo "PASS DT leaves API shows data"; else echo "FAIL DT leaves"; fi

# Viewer blocked
curl -s -c /tmp/viewer_cookie.txt "$BASE/login" > /tmp/v_login2.html
CSRF=$(grep -o 'name="csrf_token" value="[^"]*"' /tmp/v_login2.html | tail -1 | cut -d'"' -f4)
CAPTCHA=$(cat /tmp/v_login2.html | php -r "preg_match('/<span[^>]*>([A-Za-z0-9]{6})<\/span>/', file_get_contents('php://stdin'), \$m); echo \$m[1]??'';")
curl -s -c /tmp/viewer_cookie.txt -b /tmp/viewer_cookie.txt -L "$BASE/login/do-login" -d "csrf_token=$CSRF&username=viewer&password=Viewer@12345678&captcha=$CAPTCHA" > /tmp/v_viewer_dash.html
curl -s -b /tmp/viewer_cookie.txt "$BASE/departments/create" > /tmp/v_viewer_create.html
if grep -q "403" /tmp/v_viewer_create.html; then echo "PASS Viewer blocked 403"; else echo "FAIL Viewer block"; fi

echo "=== VALIDATION DONE ==="
