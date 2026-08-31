const { chromium } = require('playwright');
const BASE='http://localhost:81/jrsu_leave_system/public';
async function getCaptcha(p){await p.goto(BASE+'/login',{waitUntil:'networkidle'});const csrf=await p.getAttribute('input[name="csrf_token"]','value');const cap=await p.textContent('span[style*="letter-spacing"]');return {csrf,cap:cap.trim()};}
async function login(p,u,pp){const {csrf,cap}=await getCaptcha(p);await p.fill('input[name="username"]',u);await p.fill('input[name="password"]',pp);await p.fill('input[name="captcha"]',cap);await p.evaluate(t=>document.querySelector('input[name="csrf_token"]').value=t,csrf);await p.click('button[type="submit"]');await p.waitForLoadState('networkidle');}
(async()=>{
  const b=await chromium.launch({headless:true});
  const ctx=await b.newContext();
  const p=await ctx.newPage();
  await login(p,'admin','Admin@12345678');
  await p.goto(BASE+'/leaves/create',{waitUntil:'networkidle'});
  // Check dept dropdown exists and has CSE
  const deptOpts = await p.$$eval('#department_id option', els=>els.map(e=>e.textContent));
  console.log('dept opts',deptOpts.slice(0,3));
  // Check initial faculty
  let facOpts = await p.$$eval('#faculty_id option', els=>els.map(e=>e.textContent));
  console.log('initial fac',facOpts);
  // Select dept 1 (CSE)
  await p.selectOption('#department_id','1');
  await p.waitForTimeout(1500);
  facOpts = await p.$$eval('#faculty_id option', els=>els.map(e=>e.textContent));
  console.log('after dept1 fac',facOpts.slice(0,3), 'count',facOpts.length);
  // Check number_of_days calc
  await p.fill('#from_date','2026-11-01');
  await p.fill('#to_date','2026-11-03');
  await p.evaluate(()=>{ document.querySelector('#to_date').dispatchEvent(new Event('change',{bubbles:true})); });
  await p.waitForTimeout(500);
  const days = await p.inputValue('#number_of_days');
  console.log('days calculated',days, days==='3'?'PASS':'FAIL');
  // Select faculty and submit
  await p.selectOption('#faculty_id','1');
  await p.selectOption('select[name="academic_year_id"]','1');
  await p.selectOption('select[name="leave_type_id"]','1');
  await p.click('button[type="submit"]');
  await p.waitForLoadState('networkidle');
  console.log('after submit url',p.url());
  console.log('has Leave Records', (await p.content()).includes('Leave Records'));
  await b.close();
})();
