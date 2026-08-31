<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Create Academic Year</h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>academic-years/store"><?= generate_csrf_field() ?>
<div class="mb-3"><label>Year Name</label><input type="text" name="year_name" placeholder="2026-27" class="form-control" required></div>
<div class="mb-3"><label>Start Date</label><input type="date" max="<?= date("Y-m-d") ?>" name="start_date" class="form-control" required></div>
<div class="mb-3"><label>End Date</label><input type="date" max="<?= date("Y-m-d") ?>" name="end_date" class="form-control" required></div>
<div class="mb-3"><label>Is Current</label><select name="is_current" class="form-control"><option value="0">No</option><option value="1">Yes</option></select></div>
<button class="btn btn-primary">Save</button></form></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
