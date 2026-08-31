<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Change Password</h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>account/password"><?= generate_csrf_field() ?>
<div class="mb-3"><label>Old Password</label><input type="password" name="old_password" class="form-control" required></div>
<div class="mb-3"><label>New Password (12+ chars)</label><input type="password" name="new_password" class="form-control" required></div>
<button class="btn btn-primary">Update</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
