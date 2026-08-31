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
  await p.waitForTimeout(2000);
  const deptOpts = await p.$$eval('#department_id option', els=>els.map(e=>({value:e.value, text:e.textContent})));
  console.log('deptOpts',JSON.stringify(deptOpts,null,2));
  const facOpts = await p.$$eval('#faculty_id option', els=>els.map(e=>({value:e.value, text:e.textContent})));
  console.log('facOpts initial',JSON.stringify(facOpts,null,2));
  // Try selecting via evaluate
  await p.evaluate(()=>{ document.querySelector('#department_id').value='1'; document.querySelector('#department_id').dispatchEvent(new Event('change', {bubbles:true})); });
  await p.waitForTimeout(2000);
  const facAfter = await p.$$eval('#faculty_id option', els=>els.map(e=>({value:e.value, text:e.textContent})));
  console.log('facAfter dept1',JSON.stringify(facAfter,null,2));
  await b.close();
})();
