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
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
						
             <?php
$koderm = 'RM-04';		
$jenis_layanan = 4;  
$modul_name=basename(str_replace('\\', '/', service('router')->controllerName()));
echo 	 '<h5 class="pt-3 border-bottom">SURAT KETERANGAN KEMATIAN ('.$koderm.')</h5>';		

 $qk = $this->mrajal->qskd_kematian($idxpasien,$idxdaftar);
  $total_rows = $qk->getNumRows();
if ($total_rows > 0) {
$rk = $qk->getRowArray();
$id =$rk['ID'];
$STATUS_KEPENDUDUKAN = $rk['STATUS_KEPENDUDUKAN'];
$TGL_MENINGGAL=$rk['TGL_MENINGGAL'];	
$UMUR_MENINGGAL = $rk['UMUR_MENINGGAL'];
$LAHIR_MATI = $rk['LAHIR_MATI'];
$MENINGGAL_WANITA = $rk['MENINGGAL_WANITA'];
$LAMA_DIRAWAT = $rk['LAMA_DIRAWAT'];
$DOA = $rk['DOA'];
$TEMPAT_MENINGGAL = $rk['TEMPAT_MENINGGAL'];
$DASAR_DIAGNOSA = $rk['DASAR_DIAGNOSA'];
$KELOMPOK_PENYEBAB_KEMATIAN = $rk['KELOMPOK_PENYEBAB_KEMATIAN'];
$PENYEBAB_KEMATIAN = $rk['PENYEBAB_KEMATIAN'];
if (trim($PENYEBAB_KEMATIAN)!='') {
	$penyebab_kematian = explode('#', $PENYEBAB_KEMATIAN);
} else {
	$penyebab_kematian = '';
}
$SELANG_WAKTU = $rk['SELANG_WAKTU'];
if (trim($SELANG_WAKTU)!='') {
	$selang_waktu = explode('#', $SELANG_WAKTU);
} else {
	$selang_waktu = '';
}
$ICD_CODE = $rk['ICD_CODE'];

if (trim($ICD_CODE)!='') {
	$icd_code = explode('#',$ICD_CODE);
} else {
	$icd_code = '';
}
$PENYAKIT_LAIN = $rk['PENYAKIT_LAIN'];
$SELANG_WAKTU_LAIN = $rk['SELANG_WAKTU_LAIN'];
$ICD_CODE_LAIN = $rk['ICD_CODE_LAIN'];
$PENYEBAB_UTAMA_BAYI = $rk['PENYEBAB_UTAMA_BAYI'];
$WAKTU_UTAMA_BAYI = $rk['WAKTU_UTAMA_BAYI'];
$ICD_UTAMA_BAYI = $rk['ICD_UTAMA_BAYI'];
$PENYEBAB_LAIN_BAYI = $rk['PENYEBAB_LAIN_BAYI'];
$WAKTU_LAIN_BAYI = $rk['WAKTU_LAIN_BAYI'];
$ICD_LAIN_BAYI = $rk['ICD_LAIN_BAYI'];
$PENYEBAB_UTAMA_IBU = $rk['PENYEBAB_UTAMA_IBU'];
$WAKTU_UTAMA_IBU = $rk['WAKTU_UTAMA_IBU'];
$ICD_UTAMA_IBU = $rk['ICD_UTAMA_IBU'];
$PENYEBAB_LAIN_IBU = $rk['PENYEBAB_LAIN_IBU'];
$WAKTU_LAIN_IBU = $rk['WAKTU_LAIN_IBU'];
$ICD_LAIN_IBU = $rk['ICD_LAIN_IBU'];
$FUCOD = $rk['FUCOD'];
$ICD_FUCOD = $rk['ICD_FUCOD'];
$PIHAK_YANG_MENERIMA = $rk['PIHAK_YANG_MENERIMA'];
$HUBUNGAN_DENGAN_JENAZAH = $rk['HUBUNGAN_DENGAN_JENAZAH'];
$KDDOKTER = $rk['KDDOKTER'];
$CREATED_BY = $rk['CREATED_BY'];	
$CREATED_DATE = $rk['CREATED_DATE'];

} else {

$created_by = $total_rows = ''; 
$TGL_MENINGGAL = date('Y-m-d H:i');
$UMUR_MENINGGAL = $umur_th;
$LAHIR_MATI = '0';
$DOA = '0';
$LAMA_DIRAWAT =  datediff_getday($rpx[0]['TGL_MASUKRS_AWAL'], datenow()).' Hari';
}

if ($total_rows > 0) {
	echo '<div class="text-right pb-2 pr-4">
	<a href="'.base_url().'prints/print_skd_kematian?idp='.$idxpasien.'&idx='.$idxdaftar.'&print=ok" target="_blank" class="btn btn-default btn-sm"><i class="fa fa-print"></i> Print</a></div>';
}
?>		
					
     <form method="post" role="form"  name="formskd" id="formskd" action="<?=base_url(cleanteks($modul_name).'/save_skd_kematian')?>">
   
        <?=hidden_('txtidxdaftar',$idxdaftar)?>
        <?=hidden_('txtidxpasien',$idxpasien)?>
         <?=hidden_('txtida',$ida)?>
      
        <?=hidden_('txtidkamar',@$idkamar)?>
        	<?=hidden_('txtnott',@$nott)?>
				<?=hidden_('baru',$this->request->getGet('baru'))?>
        <?=hidden_('txtID',@$id)?>
        <?=hidden_('txtjenis_layanan', $jenis_layanan)?>		
        <?php
        include (APPPATH."Views/rajal/forms/fskd_kematian.php");
        ?>
          <div class="p-2 sticky-save-button">
          <?php
          $button = btn_submit_small();
          //echo $button;
          $qsup = $this->db->query("SELECT * from employees where IS_SUPERVISOR = 1 and STATUSID=1 and  ID = '".session()->get('idp')."' limit 1");
          $total_sup = $qsup->getNumRows();
          if ( $total_rows > 0 ) {
            if ( $CREATED_BY == session()->get( 'idp' )  OR 	$total_sup > 0 ) {
              echo $button;
                echo ' &nbsp; <button class="btn btn-danger btn-sm" id="batal_skd" name="batal_skd" type="button" title="Batalkan SKD Kematian" kode="'.$id.'"><i class="fa fa-times-circle"></i> Batal </button>';
            } else {
              echo '';
            }
          
          } else  {
            
              echo $button;
          
          }
          ?>
              </div>
      </form>
	<?php 
	if ($total_rows > 0) {
    	echo ' <p><div class="alert alert-default-warning pt-2 col-6"> Diinput oleh <strong>'.$this->simrs->get_nama_karyawan($CREATED_BY).'</strong> pada tanggal '.dateformatindo($CREATED_DATE).' </div></p>';
		
	} 
	?>
  <p>&nbsp;</p>
            


            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
		<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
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
  $('#formskd').validate();

  $('button#batal_skd').on('click',function(){
		if(confirm('Apakah Mau Membatalkan Data Ini ?')){
    var id = $(this).attr('kode');
    $.post('<?=base_url('rawatjalan/batal_skd_kematian')?>',{id:id},function(){
      window.location="<?=base_url('rawatinap/skd_penyebab_kematian?ida='.$ida.'')?>";
    });
	}
  });

	$( "#txttgl_meninggal" ).datetimepicker({
	changeMonth: true,
	changeYear: true,
	yearRange: "-2:+1",
	dateFormat: "dd-mm-yy",
	timeFormat: "HH:mm"
	});

	
  $('#btn_ttd').on('click', function(event){
    event.preventDefault();
		let penerima = $('#txtpihak_menerima').val();
    open_modal('TTD Penanggung Jawab Pasien','<?=base_url()?>browse/ttd_pj_pasien/<?=$idxpasien?>?nm='+encodeURIComponent(penerima),'Loading...');
  })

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