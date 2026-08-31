#!/bin/bash
BASE="http://localhost:81/jrsu_leave_system/public"
COOKIE="/tmp/final_cookie.txt"
rm -f "$COOKIE"
curl -s -c "$COOKIE" "$BASE/login" > /tmp/f_login.html
CSRF=$(grep -o 'name="csrf_token" value="[^"]*"' /tmp/f_login.html | tail -1 | cut -d'"' -f4)
CAPTCHA=$(cat /tmp/f_login.html | php -r "preg_match('/<span[^>]*>([A-Za-z0-9]{6})<\/span>/', file_get_contents('php://stdin'), \$m); echo \$m[1]??'';")
curl -s -c "$COOKIE" -b "$COOKIE" -L "$BASE/login/do-login" -d "csrf_token=$CSRF&username=admin&password=Admin@12345678&captcha=$CAPTCHA" > /tmp/f_dash.html
if grep -q "Departments" /tmp/f_dash.html; then echo "PASS Login admin"; else echo "FAIL Login"; exit 1; fi
get_csrf(){ curl -s -b "$COOKIE" "$1" > /tmp/f_form.html; grep -o 'name="csrf_token" value="[^"]*"' /tmp/f_form.html | tail -1 | cut -d'"' -f4; }
TS=$(date +%s)
echo "Testing with TS=$TS"

# Dept valid with unique code
CSRF=$(get_csrf "$BASE/departments/create")
CODE="TST$TS"
curl -s -b "$COOKIE" -L -o /tmp/f_resp.html -d "csrf_token=$CSRF&department_code=$CODE&department_name=TestDept$TS" "$BASE/departments/store"
if grep -qi "already exists" /tmp/f_resp.html; then echo "FAIL Dept valid $CODE rejected as duplicate"; else echo "PASS Dept valid $CODE"; fi
# Verify via DB
"C:/xampp/mysql/bin/mysql.exe" -u root leave_management -e "SELECT department_code FROM departments WHERE department_code='$CODE';" 2>&1 | grep -q "$CODE" && echo "PASS Dept DB $CODE exists" || echo "FAIL Dept DB"

# Dept duplicate
CSRF=$(get_csrf "$BASE/departments/create")
curl -s -b "$COOKIE" -L -o /tmp/f_dup.html -d "csrf_token=$CSRF&department_code=CSE&department_name=Dup" "$BASE/departments/store"
if grep -qi "already exists" /tmp/f_dup.html; then echo "PASS Dept duplicate CSE rejected"; else echo "FAIL Dept duplicate"; fi

# Faculty valid
CSRF=$(get_csrf "$BASE/faculty/create")
EMP="EMP$TS"
curl -s -b "$COOKIE" -L -o /tmp/f_fac.html -d "csrf_token=$CSRF&employee_id=$EMP&full_name=Valid Faculty $TS&designation=Lecturer&department_id=1" "$BASE/faculty/store"
if grep -qi "already exists" /tmp/f_fac.html; then echo "FAIL Faculty $EMP duplicate"; else echo "PASS Faculty $EMP"; fi
"C:/xampp/mysql/bin/mysql.exe" -u root leave_management -e "SELECT employee_id FROM faculty WHERE employee_id='$EMP';" 2>&1 | grep -q "$EMP" && echo "PASS Faculty DB $EMP" || echo "FAIL Faculty DB"

# Faculty duplicate EMP001
CSRF=$(get_csrf "$BASE/faculty/create")
curl -s -b "$COOKIE" -L -o /tmp/f_facdup.html -d "csrf_token=$CSRF&employee_id=EMP001&full_name=Dup" "$BASE/faculty/store"
if grep -qi "already exists" /tmp/f_facdup.html; then echo "PASS Faculty dup EMP001 rejected"; else echo "FAIL Faculty dup"; fi

# LeaveType valid with unique
CSRF=$(get_csrf "$BASE/leave-types/create")
LCODE="LT$TS"
LCODE=${LCODE:0:6}
curl -s -b "$COOKIE" -L -o /tmp/f_lt.html -d "csrf_token=$CSRF&leave_code=$LCODE&leave_name=TestLeave$TS" "$BASE/leave-types/store"
if grep -qi "already exists" /tmp/f_lt.html; then echo "FAIL LeaveType $LCODE"; else echo "PASS LeaveType $LCODE"; fi

# LeaveType duplicate CL
CSRF=$(get_csrf "$BASE/leave-types/create")
curl -s -b "$COOKIE" -L -o /tmp/f_ltdup.html -d "csrf_token=$CSRF&leave_code=CL&leave_name=Dup" "$BASE/leave-types/store"
if grep -qi "already exists" /tmp/f_ltdup.html; then echo "PASS LeaveType dup CL rejected"; else echo "FAIL LeaveType dup"; fi

# Academic Year valid 2030-31
CSRF=$(get_csrf "$BASE/academic-years/create")
curl -s -b "$COOKIE" -L -o /tmp/f_ay.html -d "csrf_token=$CSRF&year_name=2030-31&start_date=2030-04-01&end_date=2031-03-31&is_current=0" "$BASE/academic-years/store"
if grep -qi "overlap" /tmp/f_ay.html; then echo "FAIL AY 2030 valid rejected as overlap"; else echo "PASS AY 2030-31"; fi

# Overlap
CSRF=$(get_csrf "$BASE/academic-years/create")
curl -s -b "$COOKIE" -L -o /tmp/f_ay2.html -d "csrf_token=$CSRF&year_name=OVER$TS&start_date=2026-06-01&end_date=2026-09-30&is_current=0" "$BASE/academic-years/store"
if grep -qi "overlap" /tmp/f_ay2.html; then echo "PASS AY overlap rejected"; else echo "FAIL AY overlap"; fi

# Sanctioned valid for new year 2030-31 with new leave type
# Need to get IDs: 2030-31 id and LT id
AYID=$(C:/xampp/mysql/bin/mysql.exe -u root -N -e "SELECT id FROM leave_management.academic_years WHERE year_name='2030-31';" 2>&1 | tail -1 | tr -d ' ')
LTID=$(C:/xampp/mysql/bin/mysql.exe -u root -N -e "SELECT id FROM leave_management.leave_types WHERE leave_code='$LCODE';" 2>&1 | tail -1 | tr -d ' ')
echo "AYID=$AYID LTID=$LTID"
if [ -n "$AYID" ] && [ -n "$LTID" ]; then
  CSRF=$(get_csrf "$BASE/sanctioned-leaves/create")
  curl -s -b "$COOKIE" -L -o /tmp/f_sl.html -d "csrf_token=$CSRF&academic_year_id=$AYID&leave_type_id=$LTID&sanctioned_days=12" "$BASE/sanctioned-leaves/store"
  if grep -qi "already exists" /tmp/f_sl.html; then echo "FAIL Sanctioned valid"; else echo "PASS Sanctioned $AYID/$LTID"; fi
  # Duplicate
  CSRF=$(get_csrf "$BASE/sanctioned-leaves/create")
  curl -s -b "$COOKIE" -L -o /tmp/f_sl2.html -d "csrf_token=$CSRF&academic_year_id=1&leave_type_id=1&sanctioned_days=99" "$BASE/sanctioned-leaves/store"
  if grep -qi "already exists" /tmp/f_sl2.html; then echo "PASS Sanctioned dup rejected"; else echo "FAIL Sanctioned dup"; fi
else
  echo "SKIP Sanctioned - IDs not found"
fi

# Leaves valid
CSRF=$(get_csrf "$BASE/leaves/create")
curl -s -b "$COOKIE" -L -o /tmp/f_lv.html -d "csrf_token=$CSRF&faculty_id=1&academic_year_id=1&leave_type_id=2&from_date=2026-09-20&to_date=2026-09-21&remarks=FinalValidation" "$BASE/leaves/store"
if grep -qi "overlap\|inside\|already exists" /tmp/f_lv.html; then echo "FAIL Leave valid rejected"; else echo "PASS Leave valid 2026-09-20"; fi
# Verify DB
"C:/xampp/mysql/bin/mysql.exe" -u root leave_management -e "SELECT from_date, to_date FROM leaves WHERE remarks='FinalValidation';" 2>&1 | grep -q "2026-09-20" && echo "PASS Leave DB" || echo "FAIL Leave DB"

# Overlap
CSRF=$(get_csrf "$BASE/leaves/create")
curl -s -b "$COOKIE" -L -o /tmp/f_lv2.html -d "csrf_token=$CSRF&faculty_id=1&academic_year_id=1&leave_type_id=1&from_date=2026-08-11&to_date=2026-08-13&remarks=OverlapFinal" "$BASE/leaves/store"
if grep -qi "overlap" /tmp/f_lv2.html; then echo "PASS Leave overlap rejected"; else echo "FAIL Leave overlap"; cat /tmp/f_lv2.html | head -20; fi
# Check DB count unchanged for overlap
CNT=$(C:/xampp/mysql/bin/mysql.exe -u root -N -e "SELECT COUNT(*) FROM leave_management.leaves WHERE remarks='OverlapFinal';" 2>&1 | tail -1)
if [ "$CNT" = "0" ]; then echo "PASS Leave overlap DB 0"; else echo "FAIL Leave overlap DB $CNT"; fi

# Date outside AY
CSRF=$(get_csrf "$BASE/leaves/create")
curl -s -b "$COOKIE" -L -o /tmp/f_lv3.html -d "csrf_token=$CSRF&faculty_id=1&academic_year_id=1&leave_type_id=1&from_date=2028-01-01&to_date=2028-01-02&remarks=OutsideFinal" "$BASE/leaves/store"
if grep -qi "inside" /tmp/f_lv3.html; then echo "PASS Leave outside AY rejected"; else echo "FAIL Leave outside"; fi

# Users valid
CSRF=$(get_csrf "$BASE/users/create")
UNAME="usr$TS"
curl -s -b "$COOKIE" -L -o /tmp/f_user.html -d "csrf_token=$CSRF&username=$UNAME&full_name=Test User $TS&email=test$TS@example.com&password=TestPass@123456&role=VIEWER" "$BASE/users/store"
if grep -qi "already exists" /tmp/f_user.html; then echo "FAIL User $UNAME"; else echo "PASS User $UNAME"; fi

# Duplicate user
CSRF=$(get_csrf "$BASE/users/create")
curl -s -b "$COOKIE" -L -o /tmp/f_user2.html -d "csrf_token=$CSRF&username=admin&full_name=Dup&password=TestPass@123456&role=VIEWER" "$BASE/users/store"
if grep -qi "exists" /tmp/f_user2.html; then echo "PASS User dup admin rejected"; else echo "FAIL User dup"; fi

# Viewer blocked
curl -s -c /tmp/viewer2.txt "$BASE/login" > /tmp/f_vlogin.html
CSRF=$(grep -o 'name="csrf_token" value="[^"]*"' /tmp/f_vlogin.html | tail -1 | cut -d'"' -f4)
CAPTCHA=$(cat /tmp/f_vlogin.html | php -r "preg_match('/<span[^>]*>([A-Za-z0-9]{6})<\/span>/', file_get_contents('php://stdin'), \$m); echo \$m[1]??'';")
curl -s -c /tmp/viewer2.txt -b /tmp/viewer2.txt -L "$BASE/login/do-login" -d "csrf_token=$CSRF&username=viewer&password=Viewer@12345678&captcha=$CAPTCHA" > /tmp/f_viewer_dash.h
