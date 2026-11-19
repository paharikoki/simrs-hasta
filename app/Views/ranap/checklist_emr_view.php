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
<?php include(APPPATH.'Views/ranap/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT INAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
		<h5 class="pt-3 border-bottom">Checklist EMR Rawat Inap</h5>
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
              <td>Pengkajian Awal Medis</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosaterapi_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-4' ", 'rawatinap/asmedis_ranap?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
             <tr>
              <td>Pengkajian Awal Medis Anak</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosaterapi_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-94b' ", 'rawatinap/asmedis_ranap_anak?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
             <tr>
              <td>Pengkajian Awal Medis Bedah</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosaterapi_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-94d' ", 'rawatinap/asmedis_ranap_bedah?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
             <tr>
              <td>Pengkajian Awal Medis Obsgyn</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosaterapi_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43g' ", 'rawatinap/asmedis_ranap_obsgyn?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
             <tr>
              <td>Pengkajian Awal Penyakit Dalam</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosaterapi_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-94a' ", 'rawatinap/asmedis_ranap_pd?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
              <tr>
              <td>Pengkajian Awal Rehabilitasi Medis</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosaterapi_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-94e' ", 'rawatinap/asmedis_ranap_rehab?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>CPPT</td>
              <td><?php echo $this->simrs->cek_row_available('t_cppt_ranap', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/cppt?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>E-resep</td>
              <td><?php echo $this->simrs->cek_row_available('t_terapi_obat', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/eresep?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Konsultasi Dokter</td>
              <td><?php echo $this->simrs->cek_row_available('t_konsul_ranap', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/konsultasi_dokter?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
              <tr>
              <td>Ringkasan Pulang / Resume Medis</td>
              <td><?php echo $this->simrs->cek_row_available('t_resumemedis_ranap', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/ringkasan_pulang?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Order Laboratorium</td>
              <td><?php echo $this->simrs->cek_row_available('t_orderlab', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/orderlab?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Order PA Sitologi</td>
              <td><?php echo $this->simrs->cek_row_available('t_orderpa', " and JENIS=1 and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/orderpa_sito?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Order PA Histopatologi</td>
              <td><?php echo $this->simrs->cek_row_available('t_orderpa', " and JENIS=2 and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/orderpa_histo?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Order Radiologi</td>
              <td><?php echo $this->simrs->cek_row_available('t_radiologi', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/orderrad?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Order OK</td>
              <td><?php echo $this->simrs->cek_row_available('t_order_operasi', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/orderok?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Order Diet Khusus</td>
              <td><?php echo $this->simrs->cek_row_available('t_diet_khusus', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/order_diet?ida='.$this->request->getGet('ida')); ?></td>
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
              <td>Pengkajian Awal Keperawatan Anak</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosakep_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-4b'", 'rawatinap/asperawat_ranap_anak?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            
               <tr>
              <td>Pengkajian Awal Keperawatan Dewasa</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosakep_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-4C'", 'rawatinap/asperawat_ranap?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
               <tr>
              <td>Pengkajian Awal Keperawatan Geriatri</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosakep_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-4D'", 'rawatinap/asperawat_ranap_geriatri?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
               <tr>
              <td>Pengkajian Awal Keperawatan Neonatus</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosakep_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-4A'", 'rawatinap/asperawat_ranap_neonatus?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Pengkajian  Kebidanan</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosakep_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-43b' ", 'rawatinap/asbidan_kaber?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Pengkajian Fisioterapi</td>
              <td><?php echo $this->simrs->cek_row_available('t_diagnosakep_ranap', " and IDXDAFTAR='".$idxdaftar."' and KODE_RM='RM-59'", 'rawatinap/asperawat_fisioterapi?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Pemeriksaan TTV</td>
              <td><?php echo $this->simrs->cek_row_available('t_pemeriksaan_ttv', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/pemeriksaan_ttv?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Catatan Edukasi Terintegrasi</td>
              <td><?php echo $this->simrs->cek_row_available('t_edukasi_pasien', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/edukasi_pasien?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
              <td>Form PPI</td>
              <td><?php echo $this->simrs->cek_row_available('t_ppi', " and IDXDAFTAR='".$idxdaftar."' ", 'rawatinap/form_ppi?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
            <tr>
            <td>Transfer Pasien Rawat Inap</td>
              <td><?php echo $this->simrs->cek_row_available('t_transfer_internal', " and IDXDAFTAR='".$idxdaftar."' and JENIS_LAYANAN=4 ", 'rawatinap/transfer_pasien?ida='.$this->request->getGet('ida')); ?></td>
            </tr>
             <tr>
            <td>Upload Dokumen</td>
              <td><?php echo $this->simrs->cek_row_available('t_penunjang_lainnya', " and IDXDAFTAR='".$idxdaftar."'  ", 'rawatinap/penunjang_lainnya?ida='.$this->request->getGet('ida')); ?></td>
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