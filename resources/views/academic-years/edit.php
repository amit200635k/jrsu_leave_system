<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Edit Academic Year</h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>academic-years/update"><?= generate_csrf_field() ?><input type="hidden" name="id" value="<?= $ay['id'] ?>">
<div class="mb-3"><label>Year Name</label><input type="text" name="year_name" value="<?= e($ay['year_name']) ?>" class="form-control" required></div>
<div class="mb-3"><label>Start Date</label><input type="date" max="<?= date("Y-m-d") ?>" name="start_date" value="<?= e($ay['start_date']) ?>" class="form-control" required></div>
<div class="mb-3"><label>End Date</label><input type="date" max="<?= date("Y-m-d") ?>" name="end_date" value="<?= e($ay['end_date']) ?>" class="form-control" required></div>
<div class="mb-3"><label>Is Current</label><select name="is_current" class="form-control"><option value="0" <?= !$ay['is_current']?'selected':'' ?>>No</option><option value="1" <?= $ay['is_current']?'selected':'' ?>>Yes</option></select></div>
<button class="btn btn-primary">Update</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
