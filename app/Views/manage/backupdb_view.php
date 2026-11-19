<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    
    <div class="card-body">
    <form action="<?=base_url('manage/dobackup')?>" method="post" enctype="multipart/form-data">
      <input type="submit" value="Backup DB" class="btn btn-md btn-dark">
    </form>
    <br>
<div class="progress pt-1">
    <div class="bar"></div >
    <div class="percent">0%</div >
</div>

<div id="status"></div>
      
      <hr>
      <h5 class="pt-3"> List File Backup</h5>
      <?=$list_file?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>

<script type="text/javascript">
$(function() {

var bar = $('.bar');
var percent = $('.percent');
var status = $('#status');

$('form').ajaxForm({
    beforeSend: function() {
        status.empty();
        var percentVal = '0%';
        bar.width(percentVal);
        percent.html(percentVal);
    },
    uploadProgress: function(event, position, total, percentComplete) {
        var percentVal = percentComplete + '%';
        bar.width(percentVal);
        percent.html(percentVal);
    },
    complete: function(xhr) {
        status.html(xhr.responseText);
    }
});
}); 
</script>
<?= $this->endSection() ?>
