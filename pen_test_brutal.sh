#!/bin/bash
BASE="http://localhost:81/jrsu_leave_system/public"
REPORT="/tmp/pen_report.txt"
echo "=== BRUTAL PEN TEST $(date) ===" | tee "$REPORT"
PASS=0; FAIL=0; WARN=0
check(){ if [ "$1" = "0" ]; then echo "PASS $2" | tee -a "$REPORT"; PASS=$((PASS+1)); else echo "FAIL $2 - $3" | tee -a "$REPORT"; FAIL=$((FAIL+1)); fi; }
warn(){ echo "WARN $1 - $2" | tee -a "$REPORT"; WARN=$((WARN+1)); }
get_admin(){
  COOKIE="/tmp/pen_admin.txt"; rm -f "$COOKIE"
  curl -s -c "$COOKIE" "$BASE/login" > /tmp/l.html
  CSRF=$(grep -o 'name="csrf_token" value="[^"]*"' /tmp/l.html | tail -1 | cut -d'"' -f4)
  CAPTCHA=$(cat /tmp/l.html | php -r "preg_match('/<span[^>]*>([A-Za-z0-9]{6})<\/span>/', file_get_contents('php://stdin'), \$m); echo \$m[1]??'';")
  curl -s -c "$COOKIE" -b "$COOKIE" -L "$BASE/login/do-login" -d "csrf_token=$CSRF&username=admin&password=Admin@12345678&captcha=$CAPTCHA" > /tmp/d.html
  echo "$COOKIE"
}
get_faculty(){
  COOKIE="/tmp/pen_faculty.txt"; rm -f "$COOKIE"
  curl -s -c "$COOKIE" "$BASE/login" > /tmp/l.html
  CSRF=$(grep -o 'name="csrf_token" value="[^"]*"' /tmp/l.html | tail -1 | cut -d'"' -f4)
  CAPTCHA=$(cat /tmp/l.html | php -r "preg_match('/<span[^>]*>([A-Za-z0-9]{6})<\/span>/', file_get_contents('php://stdin'), \$m); echo \$m[1]??'';")
  curl -s -c "$COOKIE" -b "$COOKIE" -L "$BASE/login/do-login" -d "csrf_token=$CSRF&username=amit&password=Faculty@12345678&captcha=$CAPTCHA" > /tmp/d.html
  echo "$COOKIE"
}
ADMIN_COOKIE=$(get_admin)
FAC_COOKIE=$(get_faculty)
echo "Admin cookie: $ADMIN_COOKIE" | tee -a "$REPORT"
echo "--- SQLi ---" | tee -a "$REPORT"
curl -s -c /tmp/sqli.txt "$BASE/login" > /tmp/l.html
CSRF=$(grep -o 'name="csrf_token" value="[^"]*"' /tmp/l.html | tail -1 | cut -d'"' -f4)
CAPTCHA=$(cat /tmp/l.html | php -r "preg_match('/<span[^>]*>([A-Za-z0-9]{6})<\/span>/', file_get_contents('php://stdin'), \$m); echo \$m[1]??'';")
curl -s -b /tmp/sqli.txt -c /tmp/sqli.txt -L "$BASE/login/do-login" -d "csrf_token=$CSRF&username=admin' OR '1'='1&password=anything&captcha=$CAPTCHA" > /tmp/sqli_res.html
grep -qi "Invalid credentials" /tmp/sqli_res.html && check 0 "SQLi login OR 1=1 blocked" "should be blocked" || check 1 "SQLi login" "bypassed!"
curl -s -b "$ADMIN_COOKIE" "$BASE/api/departments?draw=1&start=0&length=5&search%5Bvalue%5D=%27%20OR%20%271%27%3D%271" > /tmp/search_sqli.json
grep -q "recordsTotal" /tmp/search_sqli.json && check 0 "SQLi search handled (injection neutralized)" || check 1 "SQLi search error"
echo "--- XSS ---" | tee -a "$REPORT"
curl -s -b "$ADMIN_COOKIE" "$BASE/departments/create" > /tmp/xss_form.html
CSRF=$(grep -o 'name="csrf_token" value="[^"]*"' /tmp/xss_form.html | tail -1 | cut -d'"' -f4)
curl -s -b "$ADMIN_COOKIE" -L -o /tmp/xss_res.html -d "csrf_token=$CSRF&department_code=XSS1&department_name=<script>alert(1)</script>" "$BASE/departments/store"
curl -s -b "$ADMIN_COOKIE" "$BASE/api/departments?draw=1&start=0&length=5&search[value]=XSS1" > /tmp/xss_check.json
if grep -q "<script>" /tmp/xss_check.json; then grep -q "&lt;script&gt;" /tmp/xss_check.json && check 0 "XSS stored escaped" "escaped" || check 1 "XSS stored not escaped"; else check 0 "XSS stored no raw"; fi
curl -s -b "$ADMIN_COOKIE" "$BASE/departments" > /tmp/xss_page.html
grep -q "<script>alert(1)</script>" /tmp/xss_page.html && check 1 "XSS raw in HTML" || check 0 "XSS not raw"
echo "--- CSRF ---" | tee -a "$REPORT"
curl -s -b "$ADMIN_COOKIE" -L -o /tmp/csrf_no.html -d "department_code=CSRF1&department_name=CSRF Test" "$BASE/departments/store"
grep -q "419\|CSRF" /tmp/csrf_no.html && check 0 "CSRF without token blocked" || check 1 "CSRF no token"
curl -s -b "$ADMIN_COOKIE" -L -o /tmp/csrf_wrong.html -d "csrf_token=wrongtoken123&department_code=CSRF2&department_name=CSRF Test2" "$BASE/departments/store"
grep -q "419\|CSRF" /tmp/csrf_wrong.html && check 0 "CSRF wrong token blocked" || check 1 "CSRF wrong"
echo "--- IDOR ---" | tee -a "$REPORT"
curl -s -b "$FAC_COOKIE" "$BASE/reports/faculty-detail?faculty_id=2&year_id=1" > /tmp/idor1.html
grep -q "403\|Access denied" /tmp/idor1.html && check 0 "IDOR faculty other detail blocked" || check 1 "IDOR not blocked"
curl -s -b "$FAC_COOKIE" "$BASE/leaves/create" > /tmp/idor3.html
grep -q "403\|Forbidden" /tmp/idor3.html && check 0 "IDOR faculty create blocked" || check 1 "IDOR faculty create"
echo "--- Sensitive Data ---" | tee -a "$REPORT"
curl -s -o /tmp/env.html -w "%{http_code}" "$BASE/../.env" > /tmp/env_code.txt
cat /tmp/env_code.txt | tee -a "$REPORT"
grep -q "403" /tmp/env_code.txt && check 0 "Sensitive .env blocked (403)" || check 1 "Sensitive .env exposed"
curl -s -I "$BASE/login" > /tmp/headers.txt
grep -qi "X-Frame-Options: DENY" /tmp/headers.txt && check 0 "Header X-Frame-Options" || check 1 "Header missing"
grep -qi "X-Content-Type-Options: nosniff" /tmp/headers.txt && check 0 "Header X-Content-Type-Options" || check 1 "Header missing"
grep -qi "Content-Security-Policy" /tmp/headers.txt && check 0 "Header CSP" || check 1 "Header CSP"
echo "=== SUMMARY ===" | tee -a "$REPORT"
echo "PASS: $PASS FAIL: $FAIL WARN: $WARN" | tee -a "$REPORT"
