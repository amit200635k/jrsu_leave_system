<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login — FLMS</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
*{font-family:'Inter',sans-serif;}
body{min-height:100vh; background:linear-gradient(135deg,#4f46e5 0%,#7c3aed 50%,#0ea5e9 100%); display:flex; align-items:center; justify-content:center; padding:1rem;}
.login-card{border:none; border-radius:16px; box-shadow:0 20px 40px rgba(0,0,0,0.15); overflow:hidden; max-width:420px; width:100%;}
.login-header{background:linear-gradient(135deg,#4f46e5,#7c3aed); color:#fff; padding:2rem; text-align:center;}
.login-header .icon{width:56px; height:56px; background:rgba(255,255,255,0.15); border-radius:12px; display:flex; align-items:center; justify-content:center; margin:0 auto 1rem; backdrop-filter:blur(10px);}
.login-header h4{font-family:'Poppins',sans-serif; font-weight:600; margin:0; letter-spacing:0.3px;}
.login-header p{opacity:0.85; font-size:0.85rem; margin:0.35rem 0 0;}
.login-body{padding:1.75rem; background:#fff;}
.form-control{border-radius:10px; padding:0.7rem 0.9rem; border:1px solid #e2e8f0; font-size:0.9rem;}
.form-control:focus{border-color:#4f46e5; box-shadow:0 0 0 3px rgba(79,70,229,0.1);}
.btn-primary{background:linear-gradient(135deg,#4f46e5,#7c3aed); border:none; border-radius:10px; padding:0.7rem; font-weight:600; letter-spacing:0.3px; box-shadow:0 4px 12px rgba(79,70,229,0.25);}
.btn-primary:hover{transform:translateY(-1px); box-shadow:0 6px 16px rgba(79,70,229,0.3);}
.captcha-box{background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:0.75rem;}
</style></head><body>
<div class="login-card">
<div class="login-header"><div class="icon"><i class="fas fa-graduation-cap fa-lg"></i></div><h4>FLMS</h4><p>Faculty Leave Management System</p></div>
<div class="login-body">
<?php if(!empty($error)): ?><div class="alert alert-danger d-flex align-items-center gap-2" style="border-radius:10px;"><i class="fas fa-exclamation-circle"></i><div><?= e($error) ?></div></div><?php endif; ?>
<?php if(!empty($_SESSION['error'])): ?><div class="alert alert-danger d-flex align-items-center gap-2" style="border-radius:10px;"><i class="fas fa-exclamation-circle"></i><div><?= e($_SESSION['error']); unset($_SESSION['error']); ?></div></div><?php endif; ?>
<form method="POST" action="<?= APP_URL ?>login/do-login">
<?= generate_csrf_field() ?>
<div class="mb-3"><label class="form-label" style="font-weight:500; font-size:0.85rem; color:#334155;"><i class="fas fa-user me-1 text-muted"></i>Username</label><input type="text" name="username" class="form-control" placeholder="Enter username" required></div>
<div class="mb-3"><label class="form-label" style="font-weight:500; font-size:0.85rem; color:#334155;"><i class="fas fa-lock me-1 text-muted"></i>Password</label><input type="password" name="password" class="form-control" placeholder="Enter password" required></div>
<div class="mb-3"><label class="form-label" style="font-weight:500; font-size:0.85rem; color:#334155;"><i class="fas fa-shield-alt me-1 text-muted"></i>CAPTCHA</label><div class="captcha-box"><?= $captcha ?? '' ?></div></div>
<button type="submit" class="btn btn-primary w-100"><i class="fas fa-sign-in-alt me-1"></i> Sign In</button>
</form>
<div class="text-center mt-3" style="font-size:0.75rem; color:#94a3b8;"><i class="fas fa-lock me-1"></i>Secure • Encrypted • Audited</div>
</div>
</div>
</body></html>