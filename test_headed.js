const { chromium } = require('playwright');
const BASE = 'http://localhost:81/jrsu_leave_system/public';
async function getCaptchaAndCsrf(page){
  await page.goto(BASE+'/login', {waitUntil:'networkidle'});
  const csrf = await page.getAttribute('input[name="csrf_token"]','value');
  const cap = await page.textContent('span[style*="letter-spacing"]');
  return {csrf, captcha: cap.trim()};
}
async function login(page, user, pass){
  const {csrf, captcha} = await getCaptchaAndCsrf(page);
  await page.fill('input[name="username"]', user);
  await page.fill('input[name="password"]', pass);
  await page.fill('input[name="captcha"]', captcha);
  await page.click('button[type="submit"]');
  await page.waitForLoadState('networkidle');
  return page.url();
}
(async()=>{
  const browser = await chromium.launch({headless:false, slowMo:300});
  const context = await browser.newContext();
  const page = await context.newPage();
  page.on('console', m=>console.log('BROWSER:',m.text()));
  const results=[];
  function log(name, ok, detail=''){ results.push({name,ok,detail}); console.log((ok?'PASS':'FAIL')+' '+name+(detail?' - '+detail:'')); }
  try{
    // Test 1: Login as admin
    let url = await login(page,'admin','Admin@12345678');
    log('Admin login', url.includes('dashboard'), url);

    // Test 2: Dashboard stats visible
    let txt = await page.textContent('body');
    log('Dashboard stats', txt.includes('Departments') && txt.includes('Faculty'), 'stats visible');

    // Test 3: Departments DataTable loads
    await page.goto(BASE+'/departments', {waitUntil:'networkidle'});
    await page.waitForSelector('#dt', {timeout:5000});
    await page.waitForFunction(()=> window.jQuery && window.jQuery.fn.DataTable, {timeout:5000});
    await page.waitForTimeout(3500);
    let deptData = await page.evaluate(()=> {
      const dt = window.jQuery('#dt').DataTable();
      return dt.data().length;
    });
    log('Departments DataTable', deptData>=0, `rows: ${deptData}`);

    // Test 4: Check DataTable export buttons exist
    await page.waitForTimeout(1000);
    let btnCount = await page.evaluate(()=> document.querySelectorAll('.dt-button, .buttons-html5, .dt-buttons button').length);
    log('DataTable export buttons', btnCount>=1, `found ${btnCount} buttons`);

    // Test 5: Faculty DataTable
    await page.goto(BASE+'/faculty', {waitUntil:'networkidle'});
    await page.waitForTimeout(2000);
    let hasDT = await page.$('#dt') !== null;
    log('Faculty DataTable', hasDT, 'faculty page loaded');

    // Test 6: Leave Types
    await page.goto(BASE+'/leave-types', {waitUntil:'networkidle'});
    await page.waitForTimeout(1500);
    log('Leave Types page', await page.$('#dt')!==null, 'dt exists');

    // Test 7: Academic Years
    await page.goto(BASE+'/academic-years', {waitUntil:'networkidle'});
    await page.waitForTimeout(1500);
    log('Academic Years page', await page.$('#dt')!==null, 'dt exists');

    // Test 8: Sanctioned Leaves
    await page.goto(BASE+'/sanctioned-leaves', {waitUntil:'networkidle'});
    await page.waitForTimeout(1500);
    log('Sanctioned Leaves page', await page.$('#dt')!==null, 'dt exists');

    // Test 9: Leaves page
    await page.goto(BASE+'/leaves', {waitUntil:'networkidle'});
    await page.waitForTimeout(1500);
    log('Leaves page', await page.$('#dt')!==null, 'dt exists');

    // Test 10: Leave creation - check form exists
    await page.goto(BASE+'/leaves/create', {waitUntil:'networkidle'});
    let hasForm = await page.$('form') !== null;
    log('Leave create form', hasForm, 'form exists');

    // Test 11: Reports
    await page.goto(BASE+'/reports/faculty-summary', {waitUntil:'networkidle'});
    await page.waitForTimeout(1500);
    log('Faculty Summary report', await page.$('#reportTable')!==null, 'report table exists');

    await page.goto(BASE+'/reports/leave-balance', {waitUntil:'networkidle'});
    await page.waitForTimeout(1500);
    log('Leave Balance report', await page.$('#reportTable2')!==null, 'balance table');

    await page.goto(BASE+'/reports/leave-register', {waitUntil:'networkidle'});
    await page.waitForTimeout(1500);
    log('Leave Register report', await page.$('#reportTable3')!==null, 'register table');

    // Test 12: Users
    await page.goto(BASE+'/users', {waitUntil:'networkidle'});
    await page.waitForTimeout(1500);
    log('Users page', await page.$('#dt')!==null, 'users dt');

    // Test 13: Permissions
    await page.goto(BASE+'/permissions', {waitUntil:'networkidle'});
    await page.waitForTimeout(1500);
    log('Permissions page', txt.includes('Permission')|| await page.$('#permTable')!==null, 'permissions');

    // Test 14: Viewer login (separate context)
    const context2 = await browser.newContext();
    const page2 = await context2.newPage();
    let url2 = await login(page2,'viewer','Viewer@12345678');
    log('Viewer login', url2.includes('dashboard'), url2);
    await page2.goto(BASE+'/departments', {waitUntil:'networkidle'});
    log('Viewer can view departments', (await page2.content()).includes('Departments'), 'viewer access');
    await context2.close();

    // Test 15: Faculty login
    const context3 = await browser.newContext();
    const page3 = await context3.newPage();
    let url3 = await login(page3,'amit','Faculty@12345678');
    log('Faculty login', url3.includes('dashboard') || url3.includes('my-dashboard'), url3);
    await page3.goto(BASE+'/my-dashboard', {waitUntil:'networkidle'});
    let fContent = await page3.content();
    log('Faculty my-dashboard', fContent.includes('My Profile')||fContent.includes('Amit'), 'faculty dashboard');
    await context3.close();

  }catch(e){
    log('Exception', false, e.message);
    console.log(e.stack);
  }
  console.log('\n=== RESULTS ===');
  results.forEach(r=> console.log((r.ok?'[PASS]':'[FAIL]')+' '+r.name + (r.detail?' - '+r.detail:'')));
  let passed = results.filter(r=>r.ok).length;
  console.log(`\nTOTAL: ${passed}/${results.length} passed`);
  await page.waitForTimeout(3000);
  await browser.close();
  process.exit(passed===results.length?0:1);
})();
