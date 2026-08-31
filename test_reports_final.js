const { chromium } = require('playwright');
const BASE='http://localhost:81/jrsu_leave_system/public';
async function getCaptcha(p){await p.goto(BASE+'/login',{waitUntil:'networkidle'});const csrf=await p.getAttribute('input[name="csrf_token"]','value');const cap=await p.textContent('span[style*="letter-spacing"]');return {csrf,cap:cap.trim()};}
async function login(p,u,pp){const {csrf,cap}=await getCaptcha(p);await p.fill('input[name="username"]',u);await p.fill('input[name="password"]',pp);await p.fill('input[name="captcha"]',cap);await p.evaluate(t=>document.querySelector('input[name="csrf_token"]').value=t,csrf);await p.click('button[type="submit"]');await p.waitForLoadState('networkidle');}
(async()=>{
  const b=await chromium.launch({headless:true});
  const ctx=await b.newContext();
  const p=await ctx.newPage();
  await login(p,'admin','Admin@12345678');
  console.log('admin login ok');
  for(const rpt of ['faculty-summary','leave-balance','leave-register']){
    await p.goto(BASE+'/reports/'+rpt,{waitUntil:'networkidle'});
    await p.waitForTimeout(1500);
    const rows = await p.$$eval('#reportTable tbody tr, #reportTable2 tbody tr, #reportTable3 tbody tr', els=>els.length);
    const hasExport = await p.$('a[href*="export"]') !== null;
    const hasDT = await p.evaluate(()=> !!window.jQuery && !!window.jQuery.fn.DataTable);
    console.log(`${rpt}: rows=${rows} export=${hasExport} DT=${hasDT}`);
  }
  // Test faculty my-reports
  const ctx2=await b.newContext();
  const p2=await ctx2.newPage();
  await login(p2,'amit','Faculty@12345678');
  await p2.goto(BASE+'/my-reports',{waitUntil:'networkidle'});
  await p2.waitForTimeout(1500);
  const myRows = await p2.$$eval('#myReportTable tbody tr', els=>els.length);
  console.log(`my-reports rows=${myRows}`);
  await b.close();
})();
