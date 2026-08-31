<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card" style="border-radius:12px; overflow:hidden;"><div class="card-header" style="background:linear-gradient(135deg,#f8fafc,#fff); border-bottom:2px solid #e2e8f0;"><h3>Create Department</h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>departments/store"><?= generate_csrf_field() ?>
<div class="mb-3"><label>Code</label><input type="text" name="department_code" class="form-control" required></div>
<div class="mb-3"><label>Name</label><input type="text" name="department_name" class="form-control" required></div>
<button class="btn btn-primary" style="border-radius:8px; padding:0.6rem 1.5rem; box-shadow:0 2px 8px rgba(79,70,229,0.2);">Save</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
