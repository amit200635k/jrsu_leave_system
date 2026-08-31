const { chromium } = require('playwright');
const BASE='http://localhost:81/jrsu_leave_system/public';
async function getCaptcha(p){await p.goto(BASE+'/login',{waitUntil:'networkidle'});const csrf=await p.getAttribute('input[name="csrf_token"]','value');const cap=await p.textContent('span[style*="letter-spacing"]');return {csrf,cap:cap.trim()};}
async function login(p,u,pp){const {csrf,cap}=await getCaptcha(p);await p.fill('input[name="username"]',u);await p.fill('input[name="password"]',pp);await p.fill('input[name="captcha"]',cap);await p.evaluate(t=>document.querySelector('input[name="csrf_token"]').value=t,csrf);await p.click('button[type="submit"]');await p.waitForLoadState('networkidle');}
(async()=>{
  const b=await chromium.launch({headless:true});
  const ctx=await b.newContext();
  const p=await ctx.newPage();
  p.on('console',m=>console.log('BROWSER:'+m.text()));
  p.on('pageerror',e=>console.log('PAGEERROR:'+e.message));
  await login(p,'admin','Admin@12345678');
  console.log('login done url',p.url());
  await p.goto(BASE+'/departments',{waitUntil:'networkidle'});
  await p.waitForTimeout(3000);
  // Check for JS errors and DataTables
  const hasDT = await p.evaluate(()=>{
    try{
      const dt = window.jQuery && window.jQuery('#dt').DataTable();
      return {hasJQuery: !!window.jQuery, hasDT: !!dt, rows: dt? dt.rows().count() : -1, data: dt? dt.data().length : -1, html: document.documentElement.innerHTML.slice(0,500)};
    }catch(e){ return {error:e.message, html: document.documentElement.innerHTML.slice(0,500)}; }
  });
  console.log('DT check', JSON.stringify(hasDT,null,2));
  // Also check network for api
  const apiOk = await p.evaluate(async ()=>{
    const r=await fetch(BASE+'/api/departments?draw=1&start=0&length=5',{credentials:'include'});
    const j=await r.json();
    return j;
  });
  console.log('API direct', JSON.stringify(apiOk).slice(0,500));
  // Check faculty
  await p.goto(BASE+'/faculty',{waitUntil:'networkidle'});
  await p.waitForTimeout(3000);
  const fac = await p.evaluate(()=>{ try{const dt=window.jQuery('#dt').DataTable(); return dt.rows().count();}catch(e){return -1;}});
  console.log('Faculty rows',fac);
  await b.close();
})();
