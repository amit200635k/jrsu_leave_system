<?php $user=\App\Core\Session::user(); $role=$user['role']??''; $initials=strtoupper(substr($user['full_name']??'U',0,1).substr(explode(' ', $user['full_name']??'U')[1]??'',0,1)); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>FLMS — Faculty Leave Management</title>
<?= csrf_meta() ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.9/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
:root{--primary:#4f46e5;--primary-dark:#4338ca;--bg:#f8fafc;--card:#ffffff;--muted:#64748b;--border:#e2e8f0;}
*{font-family:'Inter',sans-serif;}
h1,h2,h3,h4,h5,.brand-text{font-family:'Poppins',sans-serif;}
body{background:var(--bg);}
.main-header.navbar{backdrop-filter:blur(12px); background:rgba(255,255,255,0.9)!important; border-bottom:1px solid var(--border); box-shadow:0 1px 3px rgba(0,0,0,0.05);}
.main-sidebar{background:linear-gradient(180deg,#1e293b 0%,#0f172a 100%)!important; border-right:1px solid #1e293b;}
.main-sidebar .brand-link{background:rgba(255,255,255,0.05); border-bottom:1px solid rgba(255,255,255,0.08); backdrop-filter:blur(10px);}
.brand-link .brand-text{font-weight:600; letter-spacing:0.5px; color:#f8fafc;}
.nav-sidebar .nav-header{color:#94a3b8; font-size:0.68rem; letter-spacing:1px; padding-top:1.2rem;}
.nav-sidebar .nav-link{border-radius:8px; margin:2px 8px; color:#cbd5e1; transition:all 0.2s;}
.nav-sidebar .nav-link:hover{background:rgba(255,255,255,0.08); color:#fff; transform:translateX(2px);}
.nav-sidebar .nav-link.active{background:linear-gradient(135deg,var(--primary),#7c3aed)!important; color:#fff; box-shadow:0 4px 12px rgba(79,70,229,0.3);}
.nav-sidebar .nav-icon{color:#94a3b8;}
.nav-sidebar .nav-link.active .nav-icon{color:#fff;}
.content-wrapper{background:var(--bg);}
.card{border:1px solid var(--border); border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.05), 0 1px 2px rgba(0,0,0,0.03); transition:all 0.2s; background:var(--card);}
.card:hover{box-shadow:0 4px 12px rgba(0,0,0,0.08);}
.card-header{background:#fff; border-bottom:1px solid var(--border); border-radius:12px 12px 0 0!important; padding:1rem 1.25rem;}
.card-header h3{font-size:1rem; font-weight:600; color:#0f172a; margin:0;}
.small-box{border-radius:12px; overflow:hidden; position:relative; box-shadow:0 4px 12px rgba(0,0,0,0.08); border:none; transition:transform 0.2s;}
.small-box:hover{transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,0,0,0.12);}
.small-box .inner{padding:1.25rem;}
.small-box h3{font-weight:700; font-size:1.8rem;}
.small-box .icon{opacity:0.15;}
.btn{border-radius:8px; font-weight:500; padding:0.5rem 1rem; letter-spacing:0.2px; transition:all 0.2s;}
.btn-primary{background:linear-gradient(135deg,var(--primary),#7c3aed); border:none; box-shadow:0 2px 8px rgba(79,70,229,0.2);}
.btn-primary:hover{transform:translateY(-1px); box-shadow:0 4px 12px rgba(79,70,229,0.3);}
.btn-info{background:#0ea5e9; border:none;}
.btn-success{background:#10b981; border:none;}
.btn-danger{background:#ef4444; border:none;}
.btn-warning{background:#f59e0b; border:none; color:#fff;}
.table thead th{background:#f8fafc; color:#475569; font-weight:600; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.5px; border-bottom:2px solid var(--border); white-space:nowrap;}
.table tbody td{vertical-align:middle; font-size:0.9rem; border-bottom:1px solid #f1f5f9;}
.table tbody tr:hover{background:#f8fafc;}
.badge{font-weight:500; padding:0.35em 0.7em; border-radius:6px; font-size:0.75rem;}
.dataTables_wrapper .dt-buttons .btn{padding:0.35rem 0.75rem; font-size:0.8rem; border-radius:6px;}
.form-control, .form-select{border-radius:8px; border:1px solid var(--border); padding:0.6rem 0.9rem; font-size:0.9rem; transition:all 0.2s;}
.form-control:focus, .form-select:focus{border-color:var(--primary); box-shadow:0 0 0 3px rgba(79,70,229,0.08);}
.alert{border-radius:10px; border:none; box-shadow:0 2px 8px rgba(0,0,0,0.05);}
.user-avatar{width:36px; height:36px; border-radius:50%; background:linear-gradient(135deg,var(--primary),#7c3aed); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:600; font-size:0.85rem;}
.main-footer{background:#fff; border-top:1px solid var(--border); color:var(--muted); font-size:0.85rem;}
</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.9/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.9/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.0/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.0/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
</head><body class="hold-transition sidebar-mini">
<div class="wrapper">
<nav class="main-header navbar navbar-expand navbar-white navbar-light px-3"><ul class="navbar-nav"><li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li><li class="nav-item d-none d-md-block"><span class="nav-link text-muted" style="font-size:0.9rem;">Faculty Leave Management System</span></li></ul><ul class="navbar-nav ms-auto align-items-center gap-2"><li class="nav-item"><span class="badge bg-light text-dark border" style="font-weight:500;"><i class="fas fa-shield-alt text-primary me-1"></i><?= e($role) ?></span></li><li class="nav-item d-flex align-items-center gap-2"><div class="user-avatar"><?= e($initials) ?></div><div class="d-none d-md-block text-start" style="line-height:1.1;"><div style="font-size:0.85rem; font-weight:600; color:#0f172a;"><?= e($user['full_name']??'') ?></div><div style="font-size:0.7rem; color:var(--muted);"><?= e($user['username']??'') ?></div></div></li><li class="nav-item ms-2"><a class="btn btn-sm btn-outline-danger" href="<?= APP_URL ?>login/logout" style="border-radius:8px;"><i class="fas fa-sign-out-alt me-1"></i> Logout</a></li></ul></nav>
<aside class="main-sidebar sidebar-dark-primary elevation-4"><a href="<?= APP_URL ?>dashboard" class="brand-link d-flex align-items-center gap-2 py-3"><div style="width:36px; height:36px; background:linear-gradient(135deg,var(--primary),#7c3aed); border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff;"><i class="fas fa-graduation-cap"></i></div><span class="brand-text fw-light" style="font-size:1.1rem;">FLMS</span><span class="brand-text" style="font-size:0.65rem; color:#94a3b8; margin-left:4px;">v2.0</span></a><div class="sidebar"><nav class="mt-2"><ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
<li class="nav-item"><a href="<?= APP_URL ?>dashboard" class="nav-link"><i class="nav-icon fas fa-th-large"></i><p>Dashboard</p></a></li>
<?php if($role==='SUPER_ADMIN'): ?>
<li class="nav-header">MASTER DATA</li>
<li class="nav-item"><a href="<?= APP_URL ?>departments" class="nav-link"><i class="nav-icon fas fa-building"></i><p>Departments</p></a></li>
<li class="nav-item"><a href="<?= APP_URL ?>faculty" class="nav-link"><i class="nav-icon fas fa-users"></i><p>Faculty</p></a></li>
<li class="nav-item"><a href="<?= APP_URL ?>leave-types" class="nav-link"><i class="nav-icon fas fa-tags"></i><p>Leave Types</p></a></li>
<li class="nav-item"><a href="<?= APP_URL ?>academic-years" class="nav-link"><i class="nav-icon fas fa-calendar-alt"></i><p>Academic Years</p></a></li>
<li class="nav-item"><a href="<?= APP_URL ?>sanctioned-leaves" class="nav-link"><i class="nav-icon fas fa-check-circle"></i><p>Sanctioned Leaves</p></a></li>
<li class="nav-header">LEAVE MANAGEMENT</li>
<li class="nav-item"><a href="<?= APP_URL ?>leaves" class="nav-link"><i class="nav-icon fas fa-clipboard-list"></i><p>Leave Entries</p></a></li>
<li class="nav-item"><a href="<?= APP_URL ?>leaves/create" class="nav-link"><i class="nav-icon fas fa-plus-circle"></i><p>Add Leave</p></a></li>
<?php endif; ?>
<?php if($role==='VIEWER'||$role==='SUPER_ADMIN'): ?>
<li class="nav-header">REPORTS & ANALYTICS</li>
<li class="nav-item"><a href="<?= APP_URL ?>reports/faculty-summary" class="nav-link"><i class="nav-icon fas fa-chart-pie"></i><p>Faculty Summary</p></a></li>
<li class="nav-item"><a href="<?= APP_URL ?>reports/leave-balance" class="nav-link"><i class="nav-icon fas fa-balance-scale"></i><p>Leave Balance</p></a></li>
<li class="nav-item"><a href="<?= APP_URL ?>reports/leave-register" class="nav-link"><i class="nav-icon fas fa-book-open"></i><p>Leave Register</p></a></li>
<?php endif; ?>
<?php if($role==='FACULTY'): ?>
<li class="nav-header">MY WORKSPACE</li>
<li class="nav-item"><a href="<?= APP_URL ?>my-dashboard" class="nav-link"><i class="nav-icon fas fa-user-circle"></i><p>My Dashboard</p></a></li>
<li class="nav-item"><a href="<?= APP_URL ?>my-leaves" class="nav-link"><i class="nav-icon fas fa-history"></i><p>My Leaves</p></a></li>
<li class="nav-item"><a href="<?= APP_URL ?>my-reports" class="nav-link"><i class="nav-icon fas fa-chart-line"></i><p>My Reports</p></a></li>
<?php endif; ?>
<?php if($role==='SUPER_ADMIN'): ?>
<li class="nav-header">SYSTEM</li>
<li class="nav-item"><a href="<?= APP_URL ?>users" class="nav-link"><i class="nav-icon fas fa-user-shield"></i><p>Users</p></a></li>
<li class="nav-item"><a href="<?= APP_URL ?>permissions" class="nav-link"><i class="nav-icon fas fa-key"></i><p>Permissions</p></a></li>
<li class="nav-item"><a href="<?= APP_URL ?>audit-logs" class="nav-link"><i class="nav-icon fas fa-history"></i><p>Audit Logs</p></a></li>
<?php endif; ?>
<li class="nav-item mt-3"><a href="<?= APP_URL ?>account/password" class="nav-link"><i class="nav-icon fas fa-lock"></i><p>Change Password</p></a></li>
</ul></nav></div></aside>
<div class="content-wrapper" style="background:var(--bg);"><section class="content pt-4"><div class="container-fluid">
<?php if(!empty($_SESSION['success'])): ?><div class="alert alert-success d-flex align-items-center gap-2"><i class="fas fa-check-circle"></i><div><?= e($_SESSION['success']); unset($_SESSION['success']); ?></div></div><?php endif; ?>
<?php if(!empty($_SESSION['error'])): ?><div class="alert alert-danger d-flex align-items-center gap-2"><i class="fas fa-exclamation-circle"></i><div><?= e($_SESSION['error']); unset($_SESSION['error']); ?></div></div><?php endif; ?>