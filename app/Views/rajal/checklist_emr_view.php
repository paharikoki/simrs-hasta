<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/rajal/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT JALAN</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
		<h5 class="pt-3 border-bottom">Checklist EMR Rawat Jalan</h5>
    <div class="row match-height">
      <div class="col-6">
        <table class="table table-striped table-hover" class="table-sm" id="tblchecklistemr">
          <thead  class="bg-lightblue">
            <tr>
              <th width="50%">Nama Pemeriksaan</th>
              <th width="50%">Checklist</th>
          
          </thead>
          <tbody>
            </tr>
            <tr>
              <td>Pengkajian  Medis</td>
              <td><?php $idxdaftar = trim($this->request->getGet('idx')); $idxpasien = trim($this->request->getGet('idp')); $baru = trim($this->request->getGet('baru')); 
              echo $this->simrs->cek_row_available('t_diagnosadanterapi', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM RJ 1' ", 'rawatjalan/asmedis_rajal?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
             <tr>
              <td>Pengkajian  Medis Anak</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosadanterapi', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43e' ", 'rawatjalan/asmedis_anak?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Pengkajian  Medis Bedah</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosadanterapi', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43f' ", 'rawatjalan/asmedis_bedah?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Pengkajian  Medis Gigi dan Mulut</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosadanterapi', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43h' ", 'rawatjalan/asmedis_gigi?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Pengkajian  Medis Mata</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosadanterapi', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43i' ", 'rawatjalan/asmedis_mata?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Pengkajian  Medis Obsgyn</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosadanterapi', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43g' ", 'rawatjalan/asmedis_obsgyn?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Pengkajian  Medis Penyakit Dalam</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosadanterapi', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43d' ", 'rawatjalan/asmedis_pd?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Pengkajian Medis THT</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosadanterapi', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43j' ", 'rawatjalan/asmedis_tht?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Pengkajian  Rehabilitasi Medis</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosadanterapi', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-94e' ", 'rawatjalan/asmedis_rehab?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
           
            <tr>
              <td>E-resep</td>
              <td><?php echo $this->simrs->cek_row_available('t_terapi_obat', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatjalan/eresep?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Konsultasi Dokter</td>
              <td><?php echo $this->simrs->cek_row_available('t_konsul_ranap', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatjalan/konsultasi_dokter?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Order Laboratorium</td>
              <td><?php echo $this->simrs->cek_row_available('t_orderlab', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatjalan/orderlab?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Order PA Sitologi</td>
              <td><?php echo $this->simrs->cek_row_available('t_orderpa', " and JENIS=1 and IDXDAFTAR='".$idxdaftar."' ", 'rawatjalan/orderpa_sito?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Order PA Histopatologi</td>
              <td><?php echo $this->simrs->cek_row_available('t_orderpa', " and JENIS=2 and IDXDAFTAR='".$idxdaftar."' ", 'rawatjalan/orderpa_histo?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Order Radiologi</td>
              <td><?php echo $this->simrs->cek_row_available('t_radiologi', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatjalan/orderrad?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Order OK</td>
              <td><?php echo $this->simrs->cek_row_available('t_order_operasi', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatjalan/orderok?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
           
          </tbody>       
        </table>    
      </div>
      <div class="col-6">
        <table class="table table-striped table-hover" class="table-sm" id="tblchecklistemr2">
          <thead  class="bg-lightblue">
            <tr>
              <th width="50%">Nama Pemeriksaan</th>
              <th width="50%">Checklist</th>
          
          </thead>
          <tbody>
            </tr>
            <tr>
              <td>Pengkajian  Keperawatan Anak</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosakep', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43c'", 'rawatjalan/asperawat_anak?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            
               <tr>
              <td>Pengkajian  Keperawatan Dewasa</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosakep', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM RJ 2'", 'rawatjalan/asperawat_dewasa?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
               <tr>
              <td>Pengkajian  Keperawatan Geriatri</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosakep', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43k'", 'rawatjalan/asperawat_geriatri?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Skrining Dalam Rawat Jalan / Poliklinik</td>
              <td><?php echo $this->simrs->cek_row_available('t_skrining_rajal', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM RJ 4'", 'rawatjalan/skrining_rajal?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Pengkajian  Kebidanan</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosakep', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43b' ", 'rawatjalan/asperawat_kebidanan?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Pengkajian Fisioterapi</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosakep', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-59'", 'rawatjalan/asperawat_fisioterapi?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Catatan Edukasi Terintegrasi</td>
              <td><?php echo $this->simrs->cek_row_available('t_edukasi_pasien', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatjalan/edukasi_pasien?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
              <td>Form PPI</td>
              <td><?php echo $this->simrs->cek_row_available('t_ppi', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatjalan/form_ppi?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
            <tr>
            <td>Transfer Pasien ke Rawat Inap</td>
              <td><?php echo $this->simrs->cek_row_available('t_transfer_internal', " and IDXDAFTAR='".$idxdaftar."' and JENIS_LAYANAN=3 ", 'rawatjalan/transfer_pasien?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
             <tr>
            <td>Upload Dokumen</td>
              <td><?php echo $this->simrs->cek_row_available('t_penunjang_lainnya', " and IDXDAFTAR='".$idxdaftar."'  ", 'rawatjalan/penunjang_lainnya?idx='.$idxdaftar.'&idp='.$idxpasien.'&baru='.$baru); ?></td>
            </tr>
          </tbody>       
        </table>    
      </div>  
    </div>
         
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>

<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
   $.ajaxSetup({
  async: true,
	cache: true 
 });
	
  $('a.dropdown-toggle').each(function() {
    if (!$(this).siblings('.dropdown-menu').length) {
      $(this).removeClass('dropdown-toggle');
      $(this).removeAttr('data-toggle');
    }
  });
   <?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>