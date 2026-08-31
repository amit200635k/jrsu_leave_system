<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header d-flex justify-content-between"><h3>Users</h3><a href="<?= APP_URL ?>users/create" class="btn btn-primary btn-sm" style="border-radius:8px; box-shadow:0 2px 8px rgba(79,70,229,0.2);"><i class="fas fa-plus me-1"></i>Create</a></div>
<div class="card-body"><table id="dt" class="table table-bordered"><thead><tr><th>ID</th><th>Username</th><th>Name</th><th>Role</th><th>Active</th><th>Action</th></tr></thead></table></div></div>
<script>$(function(){$('#dt').DataTable({processing:true,serverSide:true,ajax:'<?= APP_URL ?>api/users',columns:[{data:'id'},{data:'username'},{data:'full_name'},{data:'role'},{data:'is_active'},{data:'action',orderable:false,searchable:false}],dom:'Blfrtip',buttons:['copyHtml5','csvHtml5','excelHtml5','pdfHtml5','print'],responsive:true,pageLength:25});});</script>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
