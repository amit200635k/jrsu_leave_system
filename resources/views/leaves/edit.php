<?php include APP_PATH.'/resources/views/layouts/main.php'; ?>
<div class="card" style="border-radius:12px; overflow:hidden;"><div class="card-header" style="background:linear-gradient(135deg,#f8fafc,#fff); border-bottom:2px solid #e2e8f0;"><h3>Edit Leave #<?= e($leave['id']) ?></h3></div><div class="card-body">
<form method="POST" action="<?= APP_URL ?>leaves/<?= $leave['id'] ?>/update"><?= generate_csrf_field() ?><input type="hidden" name="id" value="<?= $leave['id'] ?>">
<div class="mb-3"><label>Department</label><select id="department_id" class="form-control" required><option value="">Select Department</option><?php foreach($departments as $d): ?><option value="<?= $d['id'] ?>" <?= $d['id']==$selectedDept?'selected':'' ?>><?= e($d['department_name']) ?> (<?= e($d['department_code']) ?>)</option><?php endforeach; ?></select></div>
<div class="mb-3"><label>Faculty</label><select id="faculty_id" name="faculty_id" class="form-control" required><option value="">Select Faculty</option><?php foreach($faculty as $f): ?><option value="<?= $f['id'] ?>" <?= $f['id']==$leave['faculty_id']?'selected':'' ?>><?= e($f['full_name']) ?> (<?= e($f['employee_id']) ?>)</option><?php endforeach; ?></select></div>
<div class="mb-3"><label>Academic Year</label><select name="academic_year_id" class="form-control" required><?php foreach($years as $y): ?><option value="<?= $y['id'] ?>" <?= $y['id']==$leave['academic_year_id']?'selected':'' ?>><?= e($y['year_name']) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label>Leave Type</label><select name="leave_type_id" class="form-control" required><?php foreach($types as $t): ?><option value="<?= $t['id'] ?>" <?= $t['id']==$leave['leave_type_id']?'selected':'' ?>><?= e($t['leave_name']) ?> (<?= e($t['leave_code']) ?>)</option><?php endforeach; ?></select></div>
<div class="mb-3"><label>From Date</label><input type="date" max="<?= date("Y-m-d") ?>" name="from_date" id="from_date" value="<?= e($leave['from_date']) ?>" class="form-control" required></div>
<div class="mb-3"><label>To Date</label><input type="date" max="<?= date("Y-m-d") ?>" name="to_date" id="to_date" value="<?= e($leave['to_date']) ?>" class="form-control" required></div>
<div class="mb-3"><label>No. of Days</label><input type="number" name="number_of_days" id="number_of_days" value="<?= e($leave['number_of_days']) ?>" class="form-control" readonly required></div>
<div class="mb-3"><label>Remarks</label><textarea name="remarks" class="form-control"><?= e($leave['remarks']??'') ?></textarea></div>
<button class="btn btn-primary" style="border-radius:8px; padding:0.6rem 1.5rem; box-shadow:0 2px 8px rgba(79,70,229,0.2);">Update Leave</button></form></div></div>
<script>
$(function(){
  function calcDays(){
    var from = $('#from_date').val();
    var to = $('#to_date').val();
    if(from && to){
      var d1 = new Date(from);
      var d2 = new Date(to);
      var diff = Math.floor((d2 - d1)/(1000*60*60*24)) + 1;
      if(diff>0 && !isNaN(diff)) $('#number_of_days').val(diff); else $('#number_of_days').val('');
    } else { $('#number_of_days').val(''); }
  }
  $('#from_date, #to_date').on('change', calcDays);
  var initialFaculty = '<?= $leave['faculty_id'] ?>';
  $('#department_id').on('change', function(){
    var deptId = $(this).val();
    var facultySelect = $('#faculty_id');
    var currentVal = facultySelect.val();
    facultySelect.html('<option value="">Loading...</option>');
    if(!deptId){ facultySelect.html('<option value="">Select Department First</option>'); return; }
    $.getJSON('<?= APP_URL ?>api/faculty-list', {department_id: deptId}, function(data){
      var opts = '<option value="">Select Faculty</option>';
      $.each(data, function(i, f){
        var sel = (f.id == initialFaculty) ? ' selected' : (f.id == currentVal ? ' selected' : '');
        opts += '<option value="'+f.id+'"'+sel+'>'+f.full_name+' ('+f.employee_id+')</option>';
      });
      if(data.length===0) opts = '<option value="">No faculty in this department</option>';
      facultySelect.html(opts);
      if(initialFaculty) facultySelect.val(initialFaculty);
    }).fail(function(){ facultySelect.html('<option value="">Error loading faculty</option>'); });
  });
});
</script>
<?php include APP_PATH.'/resources/views/layouts/footer.php'; ?>
