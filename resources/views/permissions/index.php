<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card"><div class="card-header"><h3>Permission Manager</h3></div><div class="card-body"><table id="permTable" class="table table-bordered"><thead><tr><th>User</th><th>Role</th><th>Action</th></tr></thead><tbody><?php foreach($users as $u): ?><tr><td><?= e($u['full_name']) ?> (<?= e($u['username']) ?>)</td><td><?= e($u['role']) ?></td><td><a href="<?= APP_URL ?>permissions/user/<?= $u['id'] ?>" class="btn btn-sm btn-info">Manage</a></td></tr><?php endforeach; ?></tbody></table></div></div>
<script>$(function(){$('#permTable').DataTable({dom:'Blfrtip',buttons:['csvHtml5','excelHtml5','pdfHtml5'],responsive:true});});</script>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
