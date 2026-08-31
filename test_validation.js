const { chromium } = require('playwright');
const BASE = 'http://localhost:81/jrsu_leave_system/public';
async function getCaptcha(page){
  await page.goto(BASE+'/login', {waitUntil:'networkidle'});
  const csrf = await page.getAttribute('input[name="csrf_token"]','value');
  const cap = await page.textContent('span[style*="letter-spacing"]');
  return {csrf, captcha: cap.trim()};
}
async function login(page, u, p){
  const {csrf, captcha}=await getCaptcha(page);
  await page.fill('input[name="username"]', u);
  await page.fill('input[name="password"]', p);
  await page.fill('input[name="captcha"]', captcha);
  await page.evaluate((tok)=>{ document.querySelector('input[name="csrf_token"]').value=tok; }, csrf);
  await page.click('button[type="submit"]');
  await page.waitForLoadState('networkidle');
  return page.url();
}
async function fetchCsrf(page, url){
  await page.goto(url, {waitUntil:'networkidle'});
  return await page.getAttribute('input[name="csrf_token"]','value');
}
(async()=>{
  const browser = await chromium.launch({headless:false, slowMo:200});
  const ctx = await browser.newContext();
  const page = await ctx.newPage();
  const results=[];
  const log=(name,ok,detail='')=>{ results.push({name,ok,detail}); console.log((ok?'PASS':'FAIL')+' '+name+(detail?' - '+detail:'')); };
  try{
    let url = await login(page,'admin','Admin@12345678');
    log('Login admin', url.includes('dashboard'), url);
    // Dept valid PHY
    await page.goto(BASE+'/departments/create', {waitUntil:'networkidle'});
    await page.fill('input[name="department_code"]','PHY');
    await page.fill('input[name="department_name"]','Physics');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('Dept valid PHY', (await page.content()).includes('Departments'), 'created');
    // Dept duplicate CSE
    await page.goto(BASE+'/departments/create', {waitUntil:'networkidle'});
    await page.fill('input[name="department_code"]','CSE');
    await page.fill('input[name="department_name"]','Duplicate CSE');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    let dupDept = await page.content();
    log('Dept duplicate CSE rejected', dupDept.includes('already exists') || dupDept.includes('Create Department'), 'validation');
    // Faculty valid EMP004
    await page.goto(BASE+'/faculty/create', {waitUntil:'networkidle'});
    await page.fill('input[name="employee_id"]','EMP004');
    await page.fill('input[name="full_name"]','Test Faculty');
    await page.fill('input[name="designation"]','Lecturer');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('Faculty valid EMP004', (await page.content()).includes('Faculty'), 'created');
    // Faculty duplicate EMP001
    await page.goto(BASE+'/faculty/create', {waitUntil:'networkidle'});
    await page.fill('input[name="employee_id"]','EMP001');
    await page.fill('input[name="full_name"]','Dup Faculty');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('Faculty duplicate EMP001 rejected', (await page.content()).includes('already exists'), 'validation');
    // LeaveType SL
    await page.goto(BASE+'/leave-types/create', {waitUntil:'networkidle'});
    await page.fill('input[name="leave_code"]','SL');
    await page.fill('input[name="leave_name"]','Sick Leave');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('LeaveType SL valid', (await page.content()).includes('Leave Types'), 'created');
    // LeaveType duplicate CL
    await page.goto(BASE+'/leave-types/create', {waitUntil:'networkidle'});
    await page.fill('input[name="leave_code"]','CL');
    await page.fill('input[name="leave_name"]','Duplicate CL');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('LeaveType duplicate CL rejected', (await page.content()).includes('already exists'), 'validation');
    // Academic Year 2027-28
    await page.goto(BASE+'/academic-years/create', {waitUntil:'networkidle'});
    await page.fill('input[name="year_name"]','2027-28');
    await page.fill('input[name="start_date"]','2027-04-01');
    await page.fill('input[name="end_date"]','2028-03-31');
    await page.selectOption('select[name="is_current"]','0');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('Academic Year 2027-28 valid', (await page.content()).includes('Academic Years'), 'created');
    // Overlap year
    await page.goto(BASE+'/academic-years/create', {waitUntil:'networkidle'});
    await page.fill('input[name="year_name"]','2026-27');
    await page.fill('input[name="start_date"]','2026-06-01');
    await page.fill('input[name="end_date"]','2026-09-30');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('Academic Year overlap rejected', (await page.content()).includes('overlap'), 'validation');
    // Sanctioned valid 2027-28 CL10
    await page.goto(BASE+'/sanctioned-leaves/create', {waitUntil:'networkidle'});
    await page.selectOption('select[name="academic_year_id"]','2');
    await page.selectOption('select[name="leave_type_id"]','1');
    await page.fill('input[name="sanctioned_days"]','10');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('Sanctioned valid 2027-28 CL10', (await page.content()).includes('Sanctioned'), 'created');
    // Duplicate sanctioned
    await page.goto(BASE+'/sanctioned-leaves/create', {waitUntil:'networkidle'});
    await page.selectOption('select[name="academic_year_id"]','1');
    await page.selectOption('select[name="leave_type_id"]','1');
    await page.fill('input[name="sanctioned_days"]','99');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('Sanctioned duplicate rejected', (await page.content()).includes('already exists'), 'validation');
    // Leaves valid EL
    await page.goto(BASE+'/leaves/create', {waitUntil:'networkidle'});
    await page.selectOption('select[name="faculty_id"]','1');
    await page.selectOption('select[name="academic_year_id"]','1');
    await page.selectOption('select[name="leave_type_id"]','2');
    await page.fill('input[name="from_date"]','2026-09-10');
    await page.fill('input[name="to_date"]','2026-09-11');
    await page.fill('textarea[name="remarks"]','Validation test EL');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('Leave valid EL 2026-09-10', (await page.content()).includes('Leave Records'), 'created');
    // Overlap leave
    await page.goto(BASE+'/leaves/create', {waitUntil:'networkidle'});
    await page.selectOption('select[name="faculty_id"]','1');
    await page.selectOption('select[name="academic_year_id"]','1');
    await page.selectOption('select[name="leave_type_id"]','1');
    await page.fill('input[name="from_date"]','2026-08-11');
    await page.fill('input[name="to_date"]','2026-08-13');
    await page.fill('textarea[name="remarks"]','Overlap test');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('Leave overlap rejected', (await page.content()).includes('overlap') || (await page.content()).includes('error'), 'validation');
    // Date outside AY
    await page.goto(BASE+'/leaves/create', {waitUntil:'networkidle'});
    await page.selectOption('select[name="faculty_id"]','1');
    await page.selectOption('select[name="academic_year_id"]','1');
    await page.selectOption('select[name="leave_type_id"]','1');
    await page.fill('input[name="from_date"]','2028-01-01');
    await page.fill('input[name="to_date"]','2028-01-02');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
    log('Leave date outside AY rejected', (await page.content()).includes('inside') || (await page.content())
