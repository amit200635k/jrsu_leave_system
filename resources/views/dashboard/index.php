<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
.kpi-card{border-radius:14px; border:none; position:relative; overflow:hidden; transition:all 0.3s;}
.kpi-card::before{content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,var(--primary),#7c3aed);}
.kpi-card .card-body{padding:1.25rem;}
.kpi-icon{width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.1rem; }
.kpi-value{font-size:1.7rem; font-weight:700; color:#0f172a; line-height:1;}
.kpi-label{font-size:0.75rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.5px; font-weight:600; margin-top:4px;}
.trend-up{color:#10b981; font-size:0.8rem;}
.chart-card .card-header{background:linear-gradient(135deg,#f8fafc,#fff);}
</style>

<div class="d-flex align-items-center justify-content-between mb-3">
<div><h4 style="font-weight:700; color:#0f172a; margin:0;">Dashboard</h4><p class="text-muted mb-0" style="font-size:0.85rem;">Welcome back, <?= e($user['full_name']??'') ?> • <?= e($stats['current_year']??'') ?></p></div>
<div><span class="badge bg-white border text-dark" style="padding:0.6rem 0.9rem; border-radius:8px;"><i class="fas fa-calendar text-primary me-1"></i><?= e($stats['current_year']??'N/A') ?></span></div>
</div>

<div class="row g-3 mb-4">
<?php $kpis=[
  ['Departments',$stats['total_departments']??0,'fa-building','linear-gradient(135deg,#4f46e5,#7c3aed)'],
  ['Faculty',$stats['total_faculty']??0,'fa-users','linear-gradient(135deg,#0ea5e9,#06b6d4)'],
  ['Leave Types',$stats['total_leave_types']??0,'fa-tags','linear-gradient(135deg,#f59e0b,#f97316)'],
  ['Leave Entries',$stats['total_leave_entries']??0,'fa-clipboard-list','linear-gradient(135deg,#ef4444,#dc2626)'],
  ['Academic Years',$stats['total_academic_years']??0,'fa-calendar-alt','linear-gradient(135deg,#10b981,#059669)'],
  ['Users',$stats['total_users']??0,'fa-user-shield','linear-gradient(135deg,#6366f1,#8b5cf6)'],
  ['Total Days',$stats['total_leave_days']??0,'fa-clock','linear-gradient(135deg,#ec4899,#be185d)'],
  ['This Month',$stats['leaves_this_month']??0,'fa-calendar-check','linear-gradient(135deg,#14b8a6,#0d9488)'],
]; foreach($kpis as $k): ?>
<div class="col-xl-3 col-md-6"><div class="card kpi-card h-100"><div class="card-body d-flex align-items-center gap-3"><div class="kpi-icon text-white" style="background:<?= $k[3] ?>;"><i class="fas <?= $k[2] ?>"></i></div><div><div class="kpi-value"><?= $k[1] ?></div><div class="kpi-label"><?= $k[0] ?></div></div></div></div></div>
<?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card kpi-card h-100"><div class="card-body text-center p-4"><div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:56px; height:56px; border-radius:12px; background:linear-gradient(135deg,#4f46e5,#7c3aed); color:#fff;"><i class="fas fa-trophy"></i></div><h6 class="text-muted mb-1" style="font-size:0.75rem; letter-spacing:1px;">TOP LEAVE TAKER</h6><h5 style="font-weight:700;"><?= e($stats['top_taker']['full_name']??'N/A') ?></h5><p class="text-muted mb-2" style="font-size:0.85rem;"><?= e($stats['top_taker']['employee_id']??'') ?> • <?= e($stats['top_taker']['department_name']??'') ?></p><div style="font-size:1.8rem; font-weight:800; background:linear-gradient(135deg,#4f46e5,#7c3aed); -webkit-background-clip:text; -webkit-text-fill-color:transparent;"><?= (int)($stats['top_taker']['total']??0) ?> <span style="font-size:0.9rem; font-weight:600;">days</span></div></div></div></div>
<div class="col-md-4"><div class="card kpi-card h-100"><div class="card-body text-center p-4"><div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:56px; height:56px; border-radius:12px; background:linear-gradient(135deg,#10b981,#059669); color:#fff;"><i class="fas fa-leaf"></i></div><h6 class="text-muted mb-1" style="font-size:0.75rem; letter-spacing:1px;">LEAST LEAVE TAKER</h6><h5 style="font-weight:700;"><?= e($stats['least_taker']['full_name']??'N/A') ?></h5><p class="text-muted mb-2" style="font-size:0.85rem;"><?= e($stats['least_taker']['employee_id']??'') ?> • <?= e($stats['least_taker']['department_name']??'') ?></p><div style="font-size:1.8rem; font-weight:800; color:#10b981;"><?= (int)($stats['least_taker']['total']??0) ?> <span style="font-size:0.9rem;">days</span></div></div></div></div>
<div class="col-md-4"><div class="card kpi-card h-100"><div class="card-body p-4"><div class="d-flex align-items-center gap-2 mb-3"><div style="width:36px; height:36px; border-radius:8px; background:#fef3c7; color:#d97706; display:flex; align-items:center; justify-content:center;"><i class="fas fa-chart-bar"></i></div><h6 style="font-weight:700; margin:0;">Leave Type Usage</h6></div><div class="d-flex justify-content-between align-items-center p-3 mb-2" style="background:#fef2f2; border-radius:10px; border:1px solid #fecaca;"><div><small class="text-muted">MOST USED</small><div style="font-weight:700;"><?= e($stats['most_type']['leave_code']??'-') ?> <span class="text-muted" style="font-weight:400; font-size:0.85rem;"><?= e($stats['most_type']['leave_name']??'') ?></span></div></div><span class="badge bg-danger" style="font-size:0.85rem; padding:0.5em 0.8em;"><?= (int)($stats['most_type']['total']??0) ?>d / <?= (int)($stats['most_type']['cnt']??0) ?></span></div><div class="d-flex justify-content-between align-items-center p-3" style="background:#f0fdf4; border-radius:10px; border:1px solid #bbf7d0;"><div><small class="text-muted">LEAST USED</small><div style="font-weight:700;"><?= e($stats['least_type']['leave_code']??'-') ?> <span class="text-muted" style="font-weight:400; font-size:0.85rem;"><?= e($stats['least_type']['leave_name']??'') ?></span></div></div><span class="badge bg-success" style="font-size:0.85rem; padding:0.5em 0.8em;"><?= (int)($stats['least_type']['total']??0) ?>d</span></div></div></div></div>
</div>

<div class="row g-3 mb-4">
<div class="col-md-6"><div class="card chart-card h-100"><div class="card-header d-flex justify-content-between align-items-center"><h3 class="card-title" style="font-weight:600;"><i class="fas fa-chart-line text-primary me-2"></i>Monthly Trend (Last 6 Months)</h3><span class="badge bg-light text-dark border">Trend</span></div><div class="card-body"><canvas id="trendChart" height="140"></canvas></div></div></div>
<div class="col-md-6"><div class="card chart-card h-100"><div class="card-header d-flex justify-content-between align-items-center"><h3 class="card-title" style="font-weight:600;"><i class="fas fa-calendar text-info me-2"></i>Month Extremes</h3></div><div class="card-body"><div class="row g-3"><div class="col-6 text-center p-3" style="background:linear-gradient(135deg,#eff6ff,#dbeafe); border-radius:12px; border:1px solid #bfdbfe;"><div style="width:48px; height:48px; background:#3b82f6; color:#fff; border-radius:10px; display:flex; align-items:center; justify-content:center; margin:0 auto 0.75rem;"><i class="fas fa-arrow-up"></i></div><small class="text-muted" style="letter-spacing:0.5px; font-weight:600;">MOST LEAVES</small><h4 style="font-weight:800; color:#1e40af; margin:0.5rem 0;"><?= e($stats['most_month']['mon']??'-') ?></h4><span class="badge bg-primary"><?= (int)($stats['most_month']['cnt']??0) ?> leaves</span> <span class="badge bg-light text-dark border ms-1"><?= (int)($stats['most_month']['days']??0) ?> days</span></div><div class="col-6 text-center p-3" style="background:#f8fafc; border-radius:12px; border:1px solid #e2e8f0;"><div style="width:48px; height:48px; background:#64748b; color:#fff; border-radius:10px; display:flex; align-items:center; justify-content:center; margin:0 auto 0.75rem;"><i class="fas fa-arrow-down"></i></div><small class="text-muted" style="letter-spacing:0.5px; font-weight:600;">LEAST LEAVES</small><h4 style="font-weight:800; color:#334155; margin:0.5rem 0;"><?= e($stats['least_month']['mon']??'-') ?></h4><span class="badge bg-secondary"><?= (int)($stats['least_month']['cnt']??0) ?> leaves</span> <span class="badge bg-light text-dark border ms-1"><?= (int)($stats['least_month']['days']??0) ?> days</span></div></div></div></div></div>
</div>

<div class="row g-3 mb-4">
<div class="col-md-6"><div class="card chart-card h-100"><div class="card-header"><h3 class="card-title" style="font-weight:600;"><i class="fas fa-chart-pie text-warning me-2"></i>Leaves by Type (Days)</h3></div><div class="card-body"><canvas id="typeChart" height="160"></canvas></div></div></div>
<div class="col-md-6"><div class="card chart-card h-100"><div class="card-header"><h3 class="card-title" style="font-weight:600;"><i class="fas fa-building text-info me-2"></i>Leaves by Department (Days)</h3></div><div class="card-body"><canvas id="deptChart" height="160"></canvas></div></div></div>
</div>

<div class="row g-3 mb-4">
<div class="col-md-6"><div class="card chart-card h-100"><div class="card-header"><h3 class="card-title" style="font-weight:600;"><i class="fas fa-users text-primary me-2"></i>Faculty by Department</h3></div><div class="card-body"><canvas id="facDeptChart" height="160"></canvas></div></div></div>
<div class="col-md-6"><div class="card h-100"><div class="card-header d-flex justify-content-between align-items-center"><h3 class="card-title" style="font-weight:600;"><i class="fas fa-trophy text-warning me-2"></i>Top 5 Faculty by Leaves</h3><span class="badge bg-warning text-dark">Top</span></div><div class="card-body p-0"><table class="table table-hover mb-0"><thead><tr><th style="font-size:0.75rem;">Faculty</th><th style="font-size:0.75rem;">Dept</th><th style="font-size:0.75rem;">Days</th></tr></thead><tbody><?php foreach($stats['top5_faculty']??[] as $i=>$f): ?><tr><td><div class="d-flex align-items-center gap-2"><span class="badge <?= $i===0?'bg-warning':($i===1?'bg-secondary':($i===2?'bg-info':'bg-light text-dark border')) ?>" style="width:22px; height:22px; display:flex; align-items:center; justify-content:center; border-radius:50%; font-size:0.7rem;"><?= $i+1 ?></span><div><div style="font-weight:600; font-size:0.9rem;"><?= e($f['full_name']) ?></div><small class="text-muted"><?= e($f['employee_id']) ?></small></div></div></td><td><span class="badge bg-light text-dark border"><?= e($f['department_name']) ?></span></td><td><span class="badge bg-primary" style="font-size:0.85rem;"><?= (int)$f['total'] ?></span></td></tr><?php endforeach; ?></tbody></table></div></div></div>
</div>

<div class="card chart-card"><div class="card-header d-flex justify-content-between align-items-center"><h3 class="card-title" style="font-weight:600;"><i class="fas fa-history text-secondary me-2"></i>Recent Leaves (Last 5)</h3><a href="<?= APP_URL ?>leaves" class="btn btn-sm btn-outline-primary" style="border-radius:8px;">View All <i class="fas fa-arrow-right ms-1"></i></a></div><div class="card-body p-0"><table class="table table-hover mb-0"><thead><tr><th>Faculty</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th></tr></thead><tbody><?php foreach($stats['recent_leaves']??[] as $l): ?><tr><td><div style="font-weight:600;"><?= e($l['full_name']) ?></div><small class="text-muted"><?= e($l['employee_id']) ?></small></td><td><span class="badge" style="background:linear-gradient(135deg,#4f46e5,#7c3aed); color:#fff;"><?= e($l['leave_code']) ?></span></td><td><?= e($l['from_date']) ?></td><td><?= e($l['to_date']) ?></td><td><span class="badge bg-light text-dark border"><?= (int)$l['number_of_days'] ?>d</span></td><td><span class="badge bg-success"><i class="fas fa-check me-1"></i>Recorded</span></td></tr><?php endforeach; ?></tbody></table></div></div>

<script>
const typeLabels = <?= json_encode($stats['chart_by_type_labels']??[]) ?>;
const typeData = <?= json_encode($stats['chart_by_type_data']??[]) ?>;
const deptLabels = <?= json_encode($stats['chart_by_dept_labels']??[]) ?>;
const deptData = <?= json_encode($stats['chart_by_dept_data']??[]) ?>;
const trendLabels = <?= json_encode($stats['trend_labels']??[]) ?>;
const trendData = <?= json_encode($stats['trend_data']??[]) ?>;
const facDeptLabels = <?= json_encode($stats['fac_dept_labels']??[]) ?>;
const facDeptData = <?= json_encode($stats['fac_dept_data']??[]) ?>;
new Chart(document.getElementById('typeChart'), {type:'doughnut', data:{labels:typeLabels, datasets:[{data:typeData, backgroundColor:['#4f46e5','#06b6d4','#f59e0b','#ef4444','#8b5cf6','#10b981','#ec4899'], borderWidth:0}]}, options:{responsive:true, cutout:'65%', plugins:{legend:{position:'bottom', labels:{padding:14, font:{size:11}, usePointStyle:true, pointStyleWidth:8}}}}});
new Chart(document.getElementById('deptChart'), {type:'bar', data:{labels:deptLabels, datasets:[{label:'Days', data:deptData, backgroundColor:'#0ea5e9', borderRadius:6, borderSkipped:false}]}, options:{responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true, grid:{color:'#f1f5f9'}}, x:{grid:{display:false}}}}});
new Chart(document.getElementById('trendChart'), {type:'line', data:{labels:trendLabels, datasets:[{label:'Leaves', data:trendData, borderColor:'#4f46e5', backgroundColor:'rgba(79,70,229,0.08)', fill:true, tension:0.4, pointBackgroundColor:'#4f46e5', pointRadius:4, borderWidth:2}]}, options:{responsive:true, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true, grid:{color:'#f1f5f9'}}, x:{grid:{display:false}}}}});
new Chart(document.getElementById('facDeptChart'), {type:'doughnut', data:{labels:facDeptLabels, datasets:[{data:facDeptData, backgroundColor:['#4f46e5','#0ea5e9','#f59e0b','#10b981','#ef4444'], borderWidth:0}]}, options:{responsive:true, cutout:'60%', plugins:{legend:{position:'bottom', labels:{padding:12, font:{size:11}, usePointStyle:true}}}}});
</script>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>