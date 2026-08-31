<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card" style="border-radius:12px; overflow:hidden;"><div class="card-header" style="background:linear-gradient(135deg,#f8fafc,#fff); border-bottom:2px solid #e2e8f0;"><h3>Edit Faculty</h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>faculty/update"><?= generate_csrf_field() ?><input type="hidden" name="id" value="<?= $faculty['id'] ?>">
<div class="mb-3"><label>Employee ID</label><input type="text" name="employee_id" value="<?= e($faculty['employee_id']) ?>" class="form-control" required></div>
<div class="mb-3"><label>Full Name</label><input type="text" name="full_name" value="<?= e($faculty['full_name']) ?>" class="form-control" required></div>
<div class="mb-3"><label>Designation</label><input type="text" name="designation" value="<?= e($faculty['designation']) ?>" class="form-control"></div>
<div class="mb-3"><label>Department</label><select name="department_id" class="form-control"><?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>" <?= $d['id']==$faculty['department_id']?'selected':'' ?>><?= e($d['department_name']) ?></option><?php endforeach; ?></select></div>
<button class="btn btn-primary" style="border-radius:8px; padding:0.6rem 1.5rem; box-shadow:0 2px 8px rgba(79,70,229,0.2);">Update</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
