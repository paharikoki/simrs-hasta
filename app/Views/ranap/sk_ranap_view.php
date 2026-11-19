<?php
use App\Models\Mapp;
use App\Models\Mranap;
use App\Models\Mrajal;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mranap = new Mranap();
$this->mrajal = new Mrajal();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/ranap/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT INAP</h3>
      <?= card_element() ?>
    </div>
    <div class="card-body">
      <?php echo $this->lapp->menu_emr($menuid, $current); ?>
      <h5 class="pt-3 border-bottom">Surat Keterangan Rawat Inap</h5>
      <p>&nbsp;</p>
      <form method="post" action="<?= base_url('rawatinap/print_surat_keterangan_rawat_inap') ?>" target="_blank" id="formSuratRawatInap" >
        <input type="hidden" name="ida" value="<?= esc($ida) ?>">
        <div class="row">
          <div class="col-md-3">
            <div class="form-group">
              <label for="tgl_mulai">Mulai rawat inap</label>
              <!-- <input type="text" class="form-control required" id="tgl_mulai" name="tgl_mulai" value="<?= date('d-m-Y', strtotime($tgl_masukrs_awal)) ?>" autocomplete="off"> -->
              <?=text_date('tgl_mulai', date('d-m-Y'), '20', 'required', '[Tanggal Mulai]' ) ?>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label for="tgl_selesai">Selesai rawat inap</label>
              <!-- <input type="text" class="form-control required" id="tgl_selesai" name="tgl_selesai" value="<?= date('d-m-Y') ?>" autocomplete="off"> -->
               <?=text_date('tgl_selesai', date('d-m-Y'), '20', 'required', '[Tanggal Selesai]' ) ?>
            </div>
          </div>
          <div class="col-md-2">
            <div class="form-group">
              <label for="lama_rawat">Lama rawat inap (hari)</label>
              <input type="number" min="1" class="form-control form-control-sm required" id="lama_rawat" name="lama_rawat" value="1">
            </div>
          </div>
           <div class="col-md-4">
             <div class="form-group">
              <label for="dokter">Dokter yang menandatangani</label>
              <?= $this->simrs->get_alldokter_1($dpjp, '1', 'dokter') ?>
            </div>
          </div>
        </div>
       
        <button type="submit" class="btn btn-default btn-sm"><i class="fas fa-print"></i> Cetak</button>
      </form>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script>
$(function () {
  <?= $add_js ?>
  $('#formSuratRawatInap').validate();
  $('#tgl_tindakan, #tgl_mulai, #tgl_selesai').datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: 'dd-mm-yy',
    yearRange: '-10:+1'
  });

  function tanggalIndonesia(nilai) {
    var bagian = nilai.split('-');
    return bagian.length === 3 ? new Date(bagian[2], bagian[1] - 1, bagian[0]) : null;
  }

  function hitungLamaRawat() {
    var mulai = tanggalIndonesia($('#tgl_mulai').val());
    var selesai = tanggalIndonesia($('#tgl_selesai').val());
    if (mulai && selesai && selesai >= mulai) {
      $('#lama_rawat').val(Math.floor((selesai - mulai) / 86400000) + 1);
    }
  }

  $('#tgl_mulai, #tgl_selesai').on('change', hitungLamaRawat);
  
  // Hitung otomatis saat halaman pertama kali dimuat
  hitungLamaRawat();
});
</script>
<?= $this->endSection() ?>
