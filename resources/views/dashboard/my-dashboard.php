<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>My Profile</h3></div><div class="card-body">
<p><strong>Name:</strong> <?= e($faculty['full_name']??'') ?></p>
<p><strong>Employee ID:</strong> <?= e($faculty['employee_id']??'') ?></p>
<p><strong>Designation:</strong> <?= e($faculty['designation']??'') ?></p>
</div></div>
<div class="card"><div class="card-header"><h3>My Leave Summary</h3></div><div class="card-body"><table class="table table-bordered">
<tr><th>Leave Type</th><th>Sanctioned</th><th>Taken</th><th>Remaining</th></tr>
<?php foreach($summary as $s): ?><tr><td><?= e($s['leave_code']) ?></td><td><?= (int)$s['sanctioned_days'] ?></td><td><?= (int)$s['taken'] ?></td><td><?= (int)$s['remaining'] ?></td></tr><?php endforeach; ?>
</table></div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
