<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Manage Permissions for <?= e($user['full_name']) ?> (<?= e($user['role']) ?>)</h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>permissions/update"><?= generate_csrf_field() ?><input type="hidden" name="user_id" value="<?= $user['id'] ?>">
<?php foreach($permissions as $p): ?><div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="<?= e($p['permission_code']) ?>" <?= in_array($p['permission_code'],$userPermissions)?'checked':'' ?>><label class="form-check-label"><?= e($p['permission_name']) ?> (<?= e($p['permission_code']) ?>)</label><small class="text-muted d-block"><?= e($p['description']) ?></small></div><?php endforeach; ?>
<button class="btn btn-primary mt-3">Save Permissions</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
