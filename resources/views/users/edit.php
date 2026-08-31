<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Edit User: <?= e($user['username']) ?></h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>users/<?= $user['id'] ?>/update"><?= generate_csrf_field() ?><input type="hidden" name="id" value="<?= $user['id'] ?>">
<div class="mb-3"><label>Username</label><input type="text" value="<?= e($user['username']) ?>" class="form-control" disabled><small class="text-muted">Username cannot be changed</small></div>
<div class="mb-3"><label>Full Name</label><input type="text" name="full_name" value="<?= e($user['full_name']) ?>" class="form-control" required></div>
<div class="mb-3"><label>Email</label><input type="email" name="email" value="<?= e($user['email']) ?>" class="form-control"></div>
<div class="mb-3"><label>New Password (leave blank to keep)</label><input type="password" name="password" class="form-control" placeholder="12+ chars"></div>
<div class="mb-3"><label>Role</label><select name="role" class="form-control"><option value="SUPER_ADMIN" <?= $user['role']=='SUPER_ADMIN'?'selected':'' ?>>SUPER_ADMIN</option><option value="VIEWER" <?= $user['role']=='VIEWER'?'selected':'' ?>>VIEWER</option><option value="FACULTY" <?= $user['role']=='FACULTY'?'selected':'' ?>>FACULTY</option></select></div>
<button class="btn btn-primary">Update User</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
