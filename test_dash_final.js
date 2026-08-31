const { chromium } = require('playwright');
const BASE='http://localhost:81/jrsu_leave_system/public';
async function getCaptcha(p){await p.goto(BASE+'/login',{waitUntil:'networkidle'});const csrf=await p.getAttribute('input[name="csrf_token"]','value');const cap=await p.textContent('span[style*="letter-spacing"]');return {csrf,cap:cap.trim()};}
async function login(p,u,pp){const {csrf,cap}=await getCaptcha(p);await p.fill('input[name="username"]',u);await p.fill('input[name="password"]',pp);await p.fill('input[name="captcha"]',cap);await p.evaluate(t=>document.querySelector('input[name="csrf_token"]').value=t,csrf);await p.click('button[type="submit"]');await p.waitForLoadState('networkidle');}
(async()=>{
  const b=await chromium.launch({headless:true});
  const ctx=await b.newContext();
  const p=await ctx.newPage();
  await login(p,'admin','Admin@12345678');
  await p.goto(BASE+'/dashboard',{waitUntil:'networkidle'});
  await p.waitForTimeout(2000);
  const hasTop = await p.$('text=Top Leave Taker') !== null;
  console.log('hasTop',hasTop);
  const topName = await p.textContent('.card-primary .card-body h4').catch(()=> 'not found');
  console.log('topName',topName);
  const hasChart = await p.$('#typeChart') !== null;
  console.log('hasChart',hasChart);
  const chartVisible = await p.isVisible('#typeChart');
  console.log('chartVisible',chartVisible);
  // Check that charts have data via evaluate
  const chartData = await p.evaluate(()=>{
    const typeChart = Chart.getChart(document.getElementById('typeChart'));
    return typeChart ? typeChart.data.datasets[0].data : null;
  });
  console.log('typeChart data',chartData);
  await b.close();
})();
