<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>My Leave History</h3></div><div class="card-body">
<table id="myLeavesTable" class="table table-bordered table-striped"><thead><tr><th>Academic Year</th><th>Leave Type</th><th>From</th><th>To</th><th>Days</th><th>Remarks</th></tr></thead><tbody>
<?php foreach($leaves as $l): ?><tr><td><?= e($l['year_name']) ?></td><td><?= e($l['leave_code']) ?></td><td><?= e($l['from_date']) ?></td><td><?= e($l['to_date']) ?></td><td><?= (int)$l['number_of_days'] ?></td><td><?= e($l['remarks']??'') ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<script>$(function(){$('#myLeavesTable').DataTable({dom:'Blfrtip',buttons:['csvHtml5','excelHtml5','pdfHtml5','print'],responsive:true,pageLength:25});});</script>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
