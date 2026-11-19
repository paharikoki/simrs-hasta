<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">My Profile</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
      <?=$main_content?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
  
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>