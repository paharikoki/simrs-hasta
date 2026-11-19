<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-primary">
    <div class="card-header">
      <h3 class="card-title"><?=$content_title?></h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    Pemilik Aplikasi ini adalah RSK Bedah Hasta Husada dan di kembangkan Instalasi IT <?=METATITLE?> <br>

    <p><img src="<?=UPLOAD_URL?>images/logo/LOGO_RSHH_big.png" class="img-fluid" width="400" align="center" alt="Logo RS"></p>
    Credits : <br>
    Web Developer : Tim IT <?=METATITLE?><br>
    Analis dan Implementasi : Tim IT RS, Dokter dan Perawat <?=METATITLE?><br>
    Support : Jajaran Direksi dan Tim IT<br>
    Start Date : 1 Nov 2024<!--11 Maret 2024 -->
    </div>
  </div>
</section>
<?= $this->endSection() ?>