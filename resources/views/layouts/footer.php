</div></section></div>
<footer class="main-footer"><strong>FLMS</strong> Faculty Leave Management System</footer>
</div>
<script>$.ajaxSetup({headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')}});</script>
<script>
$(function(){
  var today = new Date().toISOString().split('T')[0];
  $('input[type="date"]').attr('max', today);
  $('input[type="date"]').on('change', function(){
    if($(this).val() && $(this).val() > today){
      alert('Future dates not allowed');
      $(this).val('');
      $('#number_of_days').val('');
    }
  });
});
</script>
</body></html>
