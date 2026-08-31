<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Create Sanctioned Leave</h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>sanctioned-leaves/store"><?= generate_csrf_field() ?>
<div class="mb-3"><label>Academic Year</label><select name="academic_year_id" class="form-control" required><?php foreach($years as $y): ?><option value="<?= $y['id'] ?>"><?= e($y['year_name']) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label>Leave Type</label><select name="leave_type_id" class="form-control" required><?php foreach($types as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['leave_name']) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label>Sanctioned Days</label><input type="number" name="sanctioned_days" class="form-control" required></div>
<button class="btn btn-primary">Save</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
