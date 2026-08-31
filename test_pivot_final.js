const { chromium } = require('playwright');
const BASE='http://localhost:81/jrsu_leave_system/public';
async function getCaptcha(p){await p.goto(BASE+'/login',{waitUntil:'networkidle'});const csrf=await p.getAttribute('input[name="csrf_token"]','value');const cap=await p.textContent('span[style*="letter-spacing"]');return {csrf,cap:cap.trim()};}
async function login(p,u,pp){const {csrf,cap}=await getCaptcha(p);await p.fill('input[name="username"]',u);await p.fill('input[name="password"]',pp);await p.fill('input[name="captcha"]',cap);await p.evaluate(t=>document.querySelector('input[name="csrf_token"]').value=t,csrf);await p.click('button[type="submit"]');await p.waitForLoadState('networkidle');}
(async()=>{
  const b=await chromium.launch({headless:true});
  const ctx=await b.newContext();
  const p=await ctx.newPage();
  await login(p,'admin','Admin@12345678');
  await p.goto(BASE+'/reports/faculty-summary',{waitUntil:'networkidle'});
  await p.waitForTimeout(2000);
  const headers = await p.$$eval('#reportTable thead th', els=>els.map(e=>e.textContent.trim()));
  console.log('Headers:',headers.slice(0,10).join(' | '));
  console.log('Total headers',headers.length);
  const firstRow = await p.$$eval('#reportTable tbody tr:first-child td', els=>els.map(e=>e.textContent.trim()));
  console.log('First row:',firstRow.slice(0,10).join(' | '));
  const rows = await p.$$eval('#reportTable tbody tr', els=>els.length);
  console.log('Rows',rows);
  const hasExport = await p.$('a[href*="export"]') !== null;
  console.log('Has export',hasExport);
  // Check that CL columns are correct for Amit (should be 12,6,6)
  console.log('CL for Amit:',firstRow[3],firstRow[4],firstRow[5]);
  await b.close();
})();
