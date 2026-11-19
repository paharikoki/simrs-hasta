<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-primary">
    <div class="card-header">
      <h3 class="card-title"><?=$content_title?></h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    Pemilik Aplikasi ini adalah RSK Bedah Hasta Husada dan di kembangkan Instalasi IT RSK Bedah Hasta Husada <br>

    </div>
  </div>
</section>
<?= $this->endSection() ?>