<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Create Leave Type</h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>leave-types/store"><?= generate_csrf_field() ?>
<div class="mb-3"><label>Code</label><input type="text" name="leave_code" class="form-control" required></div>
<div class="mb-3"><label>Name</label><input type="text" name="leave_name" class="form-control" required></div>
<div class="mb-3"><label>Description</label><input type="text" name="description" class="form-control"></div>
<button class="btn btn-primary">Save</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
