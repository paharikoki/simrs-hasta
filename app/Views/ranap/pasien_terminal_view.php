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
    <h5 class="pt-3 border-bottom">Form Akhir Kehidupan (RM-23.6)</h5>
<?php 
$jenis_layanan=4;
$sql2 = "SELECT *
		  FROM t_terminal
		  WHERE IDXPASIEN='".$idxpasien."' AND IDXDAFTAR='".$idxdaftar."' and JENIS_RAWAT='".$jenis_layanan."' and STATUSID='1' limit 1";

$qry2 =$this->db->query($sql2);
$total_rows = $qry2->getNumRows();
foreach ($qry2->getResultArray() as $rdata2); 
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$IDRUANG	= !empty($rdata2['IDRUANG']) ? $rdata2['IDRUANG'] : @$idkamar;
$NOTT	= !empty($rdata2['NOTT']) ? $rdata2['NOTT'] : @$nott;
$TGL_INPUT=!empty($rdata2['TANGGAL']) ? $rdata2['TANGGAL'] : datenow();
$GCS	= !empty($rdata2['GCS']) ? $rdata2['GCS'] : '';
$TENSI	= !empty($rdata2['TENSI']) ? $rdata2['TENSI'] : '';
$TENSI_DIASTOLE	= !empty($rdata2['TENSI_DIASTOLE']) ? $rdata2['TENSI_DIASTOLE'] : '';
$NADI	= !empty($rdata2['NADI']) ? $rdata2['NADI'] : '';
$NADI_NOTE	= !empty($rdata2['NADI_NOTE']) ? $rdata2['NADI_NOTE'] : '';
$RR	= !empty($rdata2['RR']) ? $rdata2['RR'] : '';
$SUHU	= !empty($rdata2['SUHU']) ? $rdata2['SUHU'] : '';
$SPO2	= !empty($rdata2['SPO2']) ? $rdata2['SPO2'] : '';
$PUPIL	= !empty($rdata2['PUPIL']) ? $rdata2['PUPIL'] : '';
$PROFESI = !empty($rdata2['RENCANA_TINDAKAN']) ? $rdata2['RENCANA_TINDAKAN'] : '';
$PETUGAS_MEDIS = !empty($rdata2['PETUGAS_MEDIS']) ? $rdata2['PETUGAS_MEDIS'] : session()->get('idp');
$CREATED_BY= !empty($rdata2['CREATED_BY']) ? $rdata2['CREATED_BY']:'';
// Auto-fill TTV dari asesmen medis rawat inap dewasa (RM-4), fallback ke TTV perawat terakhir (t_pemeriksaan_ttv)
$dvd = [];
$qasmedis = $this->db->query("SELECT a.*,b.* FROM t_diagnosaterapi_ranap a LEFT JOIN t_detail_diagnosaterapi_ranap b ON a.IDXTERAPI=b.IDXTERAPI WHERE a.IDXPASIEN='".$idxpasien."' AND a.IDXDAFTAR='".$idxdaftar."' AND a.STATUSID='1' AND a.KODE_RM='RM-4' ORDER BY a.IDXTERAPI DESC LIMIT 1");
foreach ($qasmedis->getResultArray() as $row_asmedis) { $dvd = $row_asmedis; }
$dvd_ttv = [];
$qttv = $this->db->query("SELECT * FROM t_pemeriksaan_ttv WHERE IDXPASIEN='".$idxpasien."' AND IDXDAFTAR='".$idxdaftar."' AND STATUSID='1' ORDER BY TANGGAL DESC, ID DESC LIMIT 1");
foreach ($qttv->getResultArray() as $row_ttv) { $dvd_ttv = $row_ttv; }
if (empty($dvd)) {
	$qasmedis2 = $this->db->query("SELECT a.*,b.* FROM t_diagnosadanterapi a LEFT JOIN t_detail_diagnosadanterapi b ON a.IDXTERAPI=b.IDXTERAPI WHERE a.IDXPASIEN='".$idxpasien."' AND a.IDXDAFTAR='".$idxdaftar."' AND a.STATUSID='1' ORDER BY a.IDXTERAPI DESC LIMIT 1");
	foreach ($qasmedis2->getResultArray() as $row_asmedis2) { $dvd = $row_asmedis2; }
}
$dvd_val = function($key) use ($dvd) {
	$v = isset($dvd[$key]) ? trim((string)$dvd[$key]) : '';
	return ($v === '' || $v === '-' || $v === 'null') ? '' : $v;
};
$ttv_val = function($key) use ($dvd_ttv) {
	$v = isset($dvd_ttv[$key]) ? trim((string)$dvd_ttv[$key]) : '';
	return ($v === '' || $v === '-' || $v === 'null') ? '' : $v;
};
$empty_check = function($v) { $t = trim((string)$v); return $t === '' || $v === null; };
// Prioritas: t_terminal > asmedis > TTV terakhir
$GCS			= $empty_check($GCS) ? $dvd_val('GCS') : $GCS;
if ($empty_check($GCS)) $GCS = $ttv_val('KESADARAN');
$TENSI		= $empty_check($TENSI) ? $dvd_val('TEKANAN_DARAH') : $TENSI;
if ($empty_check($TENSI)) $TENSI = $ttv_val('BLOOD_PRESSURE');
$TENSI_DIASTOLE	= $empty_check($TENSI_DIASTOLE) ? $dvd_val('TEKANAN_DARAH_DIASTOLE') : $TENSI_DIASTOLE;
if ($empty_check($TENSI_DIASTOLE)) $TENSI_DIASTOLE = $ttv_val('BLOOD_PRESSURE_DIAS');
$NADI			= $empty_check($NADI) ? $dvd_val('NADI') : $NADI;
if ($empty_check($NADI)) $NADI = $ttv_val('HEART_RATE');
$NADI_NOTE	= $empty_check($NADI_NOTE) ? $dvd_val('NADI_NOTE') : $NADI_NOTE;
$RR				= $empty_check($RR) ? $dvd_val('PERNAFASAN') : $RR;
if ($empty_check($RR)) $RR = $ttv_val('RESP_RATE');
$SUHU			= $empty_check($SUHU) ? $dvd_val('SUHU') : $SUHU;
if ($empty_check($SUHU)) $SUHU = $ttv_val('TEMPERATUR');
$SPO2			= $empty_check($SPO2) ? $dvd_val('SPO2') : $SPO2;
if ($empty_check($SPO2)) $SPO2 = $ttv_val('SPO2');
// Pupil juga auto-fill dari TTV terakhir bila kosong
if ($empty_check($PUPIL)) $PUPIL = $ttv_val('PUPIL');
?>
<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
											 
<a href="<?=base_url()?>rawatinap/print_pasien_terminal?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Form Ini')?> </a>
	</div>
<br>
<?php } 

?>
    
</div>								
<form method="post" name="form_terminal" id="form_terminal" action="<?=base_url()?>rawatinap/save_pasien_terminal">
		<?=hidden_('txtidxdaftar',$idxdaftar)?>
		<?=hidden_('txtidxpasien',$idxpasien)?>
		<?=hidden_('txtidkamar',$IDRUANG)?>
		<?=hidden_('txtjenis_layanan', $jenis_layanan)?>
		<?=hidden_('txtID', $IDT)?>		
		<?=hidden_('txtkelas',@$kelas)?>	
		<?=hidden_('txtnott',@$NOTT)?> 
		<?=hidden_('txtida',@$ida)?> 
					
 <?php include (APPPATH."Views/ranap/forms/fpasien_terminal.php"); ?> 
<div class="sticky-save-button p-2">
  <?php if ($CREATED_BY=='' OR session()->get('idp')==$CREATED_BY) echo btn_submit(); ?>
	
</div>

</form>
<p>&nbsp;</p>

    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
		<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
		<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script>
    function toTimeZone(time, zone) {
    var format = 'HH:mm:ss';
    return moment(time, format).tz(zone).format(format);
}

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

  $('#form_terminal').validate();
	
	 /*$("#txtresp,#txtspo2,#txtbp,#txtbp1,#txthr").select2();*/
	
$( "#txttanggal" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-5:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});
	
$('#data tbody').on('click', '#hapus_data', function () {
	 if(confirm('Apakah Mau Menghapus data ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url('rawatinap/del_pasien_terminal')?>',{kode:kode},function(data){
		window.location="<?=base_url('rawatinap/pasien_terminal?ida='.$this->request->getGet('ida').'')?>";
		});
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