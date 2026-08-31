<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Edit Leave Type</h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>leave-types/update"><?= generate_csrf_field() ?><input type="hidden" name="id" value="<?= $leaveType['id'] ?>">
<div class="mb-3"><label>Code</label><input type="text" name="leave_code" value="<?= e($leaveType['leave_code']) ?>" class="form-control" required></div>
<div class="mb-3"><label>Name</label><input type="text" name="leave_name" value="<?= e($leaveType['leave_name']) ?>" class="form-control" required></div>
<div class="mb-3"><label>Description</label><input type="text" name="description" value="<?= e($leaveType['description']) ?>" class="form-control"></div>
<button class="btn btn-primary">Update</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
