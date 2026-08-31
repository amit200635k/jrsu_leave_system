<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Leave Detail #<?= e($leave['id']) ?></h3></div><div class="card-body">
<p><strong>Faculty ID:</strong> <?= e($leave['faculty_id']) ?></p>
<p><strong>From:</strong> <?= e($leave['from_date']) ?> <strong>To:</strong> <?= e($leave['to_date']) ?></p>
<p><strong>Days:</strong> <?= (int)$leave['number_of_days'] ?></p>
<p><strong>Remarks:</strong> <?= e($leave['remarks']??'') ?></p>
</div></div>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
