<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Audit Logs</h3></div>
<div class="card-body"><table id="dt" class="table table-bordered"><thead><tr><th>ID</th><th>Action</th><th>Module</th><th>Record</th><th>IP</th><th>Date</th></tr></thead></table></div></div>
<script>$(function(){$('#dt').DataTable({processing:true,serverSide:true,ajax:'<?= APP_URL ?>api/audit-logs',columns:[{data:'id'},{data:'action'},{data:'module'},{data:'record_id'},{data:'ip_address'},{data:'created_at'}],dom:'Blfrtip',buttons:['copyHtml5','csvHtml5','excelHtml5','pdfHtml5','print'],responsive:true,pageLength:25});});</script>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
