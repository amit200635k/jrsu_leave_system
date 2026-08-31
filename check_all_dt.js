const { chromium } = require('playwright');
const BASE='http://localhost:81/jrsu_leave_system/public';
async function getCaptcha(p){await p.goto(BASE+'/login',{waitUntil:'networkidle'});const csrf=await p.getAttribute('input[name="csrf_token"]','value');const cap=await p.textContent('span[style*="letter-spacing"]');return {csrf,cap:cap.trim()};}
async function login(p,u,pp){const {csrf,cap}=await getCaptcha(p);await p.fill('input[name="username"]',u);await p.fill('input[name="password"]',pp);await p.fill('input[name="captcha"]',cap);await p.evaluate(t=>document.querySelector('input[name="csrf_token"]').value=t,csrf);await p.click('button[type="submit"]');await p.waitForLoadState('networkidle');}
(async()=>{
  const b=await chromium.launch({headless:true});
  const ctx=await b.newContext();
  const p=await ctx.newPage();
  await login(p,'admin','Admin@12345678');
  const pages=[
    {url:BASE+'/departments', id:'#dt', name:'Departments'},
    {url:BASE+'/faculty', id:'#dt', name:'Faculty'},
    {url:BASE+'/leave-types', id:'#dt', name:'LeaveTypes'},
    {url:BASE+'/academic-years', id:'#dt', name:'AcademicYears'},
    {url:BASE+'/sanctioned-leaves', id:'#dt', name:'Sanctioned'},
    {url:BASE+'/leaves', id:'#dt', name:'Leaves'},
    {url:BASE+'/users', id:'#dt', name:'Users'},
    {url:BASE+'/reports/faculty-summary?year_id=1', id:'#reportTable', name:'FacultySummary'},
  ];
  for(const pg of pages){
    await p.goto(pg.url,{waitUntil:'networkidle'});
    await p.waitForTimeout(2500);
    const res=await p.evaluate((id)=>{
      try{
        const dt=window.jQuery(id).DataTable();
        return {rows: dt.rows().count(), data: dt.data().length, hasButtons: document.querySelectorAll('.dt-button, .buttons-html5').length, html: document.querySelector(id) ? 'found' : 'not found'};
      }catch(e){return {error:e.message};}
    }, pg.id);
    console.log(`${pg.name}: ${JSON.stringify(res)} - ${res.rows>0||res.data>0 ? 'HAS DATA' : 'NO DATA'}`);
    // also check via API
    const apiUrl = pg.name==='Departments' ? BASE+'/api/departments?draw=1&start=0&length=5' : pg.name==='Faculty' ? BASE+'/api/faculty?draw=1&start=0&length=5' : null;
    if(apiUrl){
      const api=await p.evaluate(async (u)=>{const r=await fetch(u,{credentials:'include'});const j=await r.json();return j;}, apiUrl);
      console.log(`  API ${pg.name}: recordsTotal=${api.recordsTotal}`);
    }
  }
  await b.close();
})();
