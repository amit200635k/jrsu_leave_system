const { chromium } = require('playwright');
const BASE='http://localhost:81/jrsu_leave_system/public';
async function getCaptcha(p){await p.goto(BASE+'/login',{waitUntil:'networkidle'});const csrf=await p.getAttribute('input[name="csrf_token"]','value');const cap=await p.textContent('span[style*="letter-spacing"]');return {csrf,cap:cap.trim()};}
async function login(p,u,pp){const {csrf,cap}=await getCaptcha(p);await p.fill('input[name="username"]',u);await p.fill('input[name="password"]',pp);await p.fill('input[name="captcha"]',cap);await p.evaluate(t=>document.querySelector('input[name="csrf_token"]').value=t,csrf);await p.click('button[type="submit"]');await p.waitForLoadState('networkidle');}
(async()=>{
  const b=await chromium.launch({headless:true});
  const ctx=await b.newContext();
  const p=await ctx.newPage();
  await login(p,'admin','Admin@12345678');
  console.log('login ok');
  await p.goto(BASE+'/leaves/create',{waitUntil:'networkidle'});
  // Check department dropdown exists
  const hasDept = await p.$('#department_id') !== null;
  console.log('hasDept',hasDept);
  const hasFac = await p.$('#faculty_id') !== null;
  console.log('hasFac',hasFac);
  let opts = await p.$$eval('#faculty_id option', els=>els.map(e=>e.textContent));
  console.log('initial faculty opts',opts);
  // Select department 1 (CSE)
  await p.selectOption('#department_id','1');
  await p.waitForTimeout(1500);
  opts = await p.$$eval('#faculty_id option', els=>els.map(e=>e.textContent));
  console.log('after dept1 faculty opts',opts);
  // Should have 5 options for CSE
  console.log('faculty count after dept1',opts.length);
  // Select faculty 1
  await p.selectOption('#faculty_id','1');
  // Fill rest and submit
  await p.selectOption('select[name="academic_year_id"]','1');
  await p.selectOption('select[name="leave_type_id"]','2');
  await p.fill('input[name="from_date"]','2026-10-01');
  await p.fill('input[name="to_date"]','2026-10-02');
  await p.fill('textarea[name="remarks"]','DeptFacTest');
  await p.click('button[type="submit"]');
  await p.waitForLoadState('networkidle');
  const url = p.url();
  console.log('after submit url',url);
  const content = await p.content();
  console.log('has Leave Records', content.includes('Leave Records'));
  // Check DB via API
  const api = await p.evaluate(async ()=>{ const r=await fetch(BASE+'/api/leaves?draw=1&start=0&length=5',{credentials:'include'}); const j=await r.json(); return j; });
  console.log('leaves API total',api.recordsTotal);
  // Test edit
  await p.goto(BASE+'/leaves/1/edit',{waitUntil:'networkidle'});
  const editDept = await p.$eval('#department_id', el=>el.value);
  const editFac = await p.$eval('#faculty_id', el=>el.value);
  console.log('edit dept',editDept,'fac',editFac);
  // Change department to 2 (ECE) and see faculty updates
  await p.selectOption('#department_id','2');
  await p.waitForTimeout(1500);
  opts = await p.$$eval('#faculty_id option', els=>els.map(e=>e.textContent));
  console.log('edit after dept2 faculty opts',opts);
  await b.close();
  console.log('TEST DONE');
})();
