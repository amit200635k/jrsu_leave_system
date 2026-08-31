<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Edit Sanctioned Leave</h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>sanctioned-leaves/update"><?= generate_csrf_field() ?><input type="hidden" name="id" value="<?= $sl['id'] ?>">
<div class="mb-3"><label>Academic Year</label><select name="academic_year_id" class="form-control"><?php foreach($years as $y): ?><option value="<?= $y['id'] ?>" <?= $y['id']==$sl['academic_year_id']?'selected':'' ?>><?= e($y['year_name']) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label>Leave Type</label><select name="leave_type_id" class="form-control"><?php foreach($types as $t): ?><option value="<?= $t['id'] ?>" <?= $t['id']==$sl['leave_type_id']?'selected':'' ?>><?= e($t['leave_name']) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label>Sanctioned Days</label><input type="number" name="sanctioned_days" value="<?= e($sl['sanctioned_days']) ?>" class="form-control" required></div>
<button class="btn btn-primary">Update</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
