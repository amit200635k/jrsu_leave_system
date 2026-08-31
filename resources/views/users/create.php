<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Create User</h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>users/store"><?= generate_csrf_field() ?>
<div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
<div class="mb-3"><label>Full Name</label><input type="text" name="full_name" class="form-control" required></div>
<div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control"></div>
<div class="mb-3"><label>Password (12+ chars)</label><input type="password" name="password" class="form-control" required></div>
<div class="mb-3"><label>Role</label><select name="role" class="form-control"><option value="VIEWER">VIEWER</option><option value="FACULTY">FACULTY</option><option value="SUPER_ADMIN">SUPER_ADMIN</option></select></div>
<div class="mb-3"><label>Faculty (for FACULTY role)</label><select name="faculty_id" class="form-control"><option value="">None</option><?php foreach($faculties as $f): ?><option value="<?= $f['id'] ?>"><?= e($f['full_name']) ?> (<?= e($f['employee_id']) ?>)</option><?php endforeach; ?></select></div>
<button class="btn btn-primary">Create</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
