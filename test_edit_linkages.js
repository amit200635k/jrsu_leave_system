const { chromium } = require('playwright');
const BASE='http://localhost:81/jrsu_leave_system/public';
async function getCaptcha(p){await p.goto(BASE+'/login',{waitUntil:'networkidle'});const csrf=await p.getAttribute('input[name="csrf_token"]','value');const cap=await p.textContent('span[style*="letter-spacing"]');return {csrf,cap:cap.trim()};}
async function login(p,u,pp){const {csrf,cap}=await getCaptcha(p);await p.fill('input[name="username"]',u);await p.fill('input[name="password"]',pp);await p.fill('input[name="captcha"]',cap);await p.evaluate(t=>document.querySelector('input[name="csrf_token"]').value=t,csrf);await p.click('button[type="submit"]');await p.waitForLoadState('networkidle');}
(async()=>{
  const b=await chromium.launch({headless:true});
  const ctx=await b.newContext();
  const p=await ctx.newPage();
  p.on('console',m=>console.log('BROWSER:'+m.text()));
  await login(p,'admin','Admin@12345678');
  console.log('login ok');
  const tests=[];
  const log=(n,ok,d='')=>{tests.push({n,ok}); console.log((ok?'PASS':'FAIL')+` ${n} ${d}`);};
  // Test Departments edit
  try{
    await p.goto(BASE+'/departments',{waitUntil:'networkidle'});
    await p.waitForTimeout(2000);
    const deptEditHref = await p.evaluate(()=>{ const a=document.querySelector('#dt a.btn-info'); return a? a.getAttribute('href') : null; });
    log('Dept edit link exists', !!deptEditHref && deptEditHref.includes('/departments/') && deptEditHref.includes('/edit'), deptEditHref);
    if(deptEditHref){
      await p.goto(deptEditHref,{waitUntil:'networkidle'});
      const hasForm = await p.$('form') !== null;
      const codeVal = await p.getAttribute('input[name="department_code"]','value');
      log('Dept edit form loads', hasForm && !!codeVal, `code=${codeVal}`);
      // Try updating with same code but new name
      const newName = 'Computer Science Updated '+Date.now();
      await p.fill('input[name="department_name"]', newName);
      await p.click('button[type="submit"]');
      await p.waitForLoadState('networkidle');
      const after = await p.content();
      log('Dept update works', after.includes('Departments'), 'redirect to list');
      // Verify via API that name updated
      const api = await p.evaluate(async ()=>{ const r=await fetch(BASE+'/api/departments?draw=1&start=0&length=5',{credentials:'include'}); const j=await r.json(); return j; });
      const found = api.data.some(d=>d.department_name===newName);
      log('Dept linkage updated in DT', found, `found ${newName}`);
      // Verify faculty linkage shows updated dept name
      await p.goto(BASE+'/faculty',{waitUntil:'networkidle'});
      await p.waitForTimeout(2000);
      const facDept = await p.evaluate(()=>{ const dt=window.jQuery('#dt').DataTable(); const d=dt.data().toArray(); return d[0]?.department_name; });
      log('Faculty linkage shows dept', facDept && facDept.includes('Computer'), `dept=${facDept}`);
    }
  }catch(e){log('Dept edit',false,e.message);}

  // Test Faculty edit
  try{
    await p.goto(BASE+'/faculty',{waitUntil:'networkidle'});
    await p.waitForTimeout(2000);
    const facEditHref = await p.evaluate(()=> document.querySelector('#dt a.btn-info')?.getAttribute('href'));
    log('Faculty edit link exists', !!facEditHref && facEditHref.includes('/faculty/'), facEditHref);
    if(facEditHref){
      await p.goto(facEditHref,{waitUntil:'networkidle'});
      const hasEmp = await p.getAttribute('input[name="employee_id"]','value');
      log('Faculty edit form loads', !!hasEmp, `emp=${hasEmp}`);
      await p.fill('input[name="designation"]','Senior Professor '+Date.now());
      await p.click('button[type="submit"]');
      await p.waitForLoadState('networkidle');
      log('Faculty update works', (await p.content()).includes('Faculty'), 'redirect');
    }
  }catch(e){log('Faculty edit',false,e.message);}

  // Test LeaveTypes edit
  try{
    await p.goto(BASE+'/leave-types',{waitUntil:'networkidle'});
    await p.waitForTimeout(2000);
    const ltHref = await p.evaluate(()=> document.querySelector('#dt a.btn-info')?.getAttribute('href'));
    log('LeaveType edit link', !!ltHref && ltHref.includes('/leave-types/'), ltHref);
    if(ltHref){
      await p.goto(ltHref,{waitUntil:'networkidle'});
      log('LeaveType edit form', await p.$('input[name="leave_code"]')!==null, 'form');
      await p.fill('input[name="leave_name"]','Casual Leave Updated');
      await p.click('button[type="submit"]');
      await p.waitForLoadState('networkidle');
      log('LeaveType update', (await p.content()).includes('Leave Types'), 'ok');
    }
  }catch(e){log('LeaveType edit',false,e.message);}

  // Test AcademicYears edit
  try{
    await p.goto(BASE+'/academic-years',{waitUntil:'networkidle'});
    await p.waitForTimeout(2000);
    const ayHref = await p.evaluate(()=> document.querySelector('#dt a.btn-info')?.getAttribute('href'));
    log('AY edit link', !!ayHref && ayHref.includes('/academic-years/'), ayHref);
    if(ayHref){
      await p.goto(ayHref,{waitUntil:'networkidle'});
      log('AY edit form', await p.$('input[name="year_name"]')!==null, 'form');
    }
  }catch(e){log('AY edit',false,e.message);}

  // Test Sanctioned edit
  try{
    await p.goto(BASE+'/sanctioned-leaves',{waitUntil:'networkidle'});
    await p.waitForTimeout(2000);
    const slHref = await p.evaluate(()=> document.querySelector('#dt a.btn-info')?.getAttribute('href'));
    log('Sanctioned edit link', !!slHref && slHref.includes('/sanctioned-leaves/'), slHref);
  }catch(e){log('Sanctioned edit',false,e.message);}

  // Test Leaves edit
  try{
    await p.goto(BASE+'/leaves',{waitUntil:'networkidle'});
    await p.waitForTimeout(2000);
    const lvHref = await p.evaluate(()=> document.querySelector('#dt a.btn-warning')?.getAttribute('href'));
    log('Leaves edit link', !!lvHref && lvHref.includes('/leaves/'), lvHref);
    if(lvHref){
      await p.goto(lvHref,{waitUntil:'networkidle'});
      log('Leaves edit form', await p.$('select[name="faculty_id"]')!==null, 'form has faculty linkage');
      const hasAY = await p.$('select[name="academic_year_id"]')!==null;
      const hasLT = await p.$('select[name="leave_type_id"]')!==null;
      log('Leaves edit linkages AY/LT', hasAY && hasLT, 'linkages');
    }
  }catch(e){log('Leaves edit',false,e.message);}

  // Test Users edit
  try{
    await p.goto(BASE+'/users',{waitUntil:'networkidle'});
    await p.waitForTimeout(2000);
    const uHref = await p.evaluate(()=> document.querySelector('#dt a.btn-info')?.getAttribute('href'));
    log('Users edit link', !!uHref && uHref.includes('/users/'), uHref);
    if(uHref){
      await p.goto(uHref,{waitUntil:'networkidle'});
      log('Users edit form', await p.$('input[name="full_name"]')!==null, 'form');
    }
  }catch(e){log('Users edit',false,e.message);}

  // Test Reports linkage
  try{
    await p.goto(BASE+'/reports/faculty-summary?year_id=1',{waitUntil:'networkidle'});
    await p.waitForTimeout(1500);
    const hasTable = await p.$('#reportTable')!==null;
    log('Report faculty-summary table', hasTable, 'table');
    const hasExport = await p.$('a[href*="export"]')!==null;
    log('Report export linkage', hasExport, 'export link');
  }catch(e){log('Reports',false,e.message);}

  console.log('\n=== EDIT LINKAGE RESULTS ===');
  tests.forEach(t=>console.log((t.ok?'[PASS]':'[FAIL]')+' '+t.n));
  console.log(`TOTAL: ${tests.filter(t=>t.ok).length}/${tests.length} passed`);
  await b.close();
})();
