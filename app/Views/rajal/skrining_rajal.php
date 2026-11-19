<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/rajal/inc.pasien_bar.php')?>

<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT JALAN</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?>

            <?php
$koderm = 'RM RJ 4';
echo  '<h5 class="pt-3 border-bottom">Skrining Dalam Rawat Jalan / Poliklinik ('.$koderm.')</h5>';
$sql1 = $this->mrajal->skrining_rajal($idxpasien,$idxdaftar);
$total_rows = $sql1->getNumRows();
foreach ($sql1->getResultArray() as $rdata);

$_arrvar_skrining = ['CARA_DATANG','KONDISI_UMUM','KONDISI_UMUM_STATUS','KESADARAN','KESADARAN_STATUS','WARNA_KULIT','WARNA_KULIT_STATUS','PERNAFASAN_EV','PERNAFASAN_STATUS','KEMAMPUAN_JALAN','KEMAMPUAN_JALAN_STATUS','NYERI_HEBAT','NYERI_HEBAT_STATUS',
'LAMA_KELUHAN','KUNJUNGAN_PERTAMA','KUNJUNGAN_KE','DIAGNOSIS_KUNJUNGAN','RIWAYAT_PENYAKIT_DAHULU','RIWAYAT_PENYAKIT_DAHULU_TEXT','RIWAYAT_ALERGI','RIWAYAT_ALERGI_TEXT',
'TD_SISTOLIK','TD_DIASTOLIK','NADI','RR','SUHU','SPO2',
'SKR_TBC','SKR_NYERI_NRS','SKR_NYERI_KATEGORI','SKR_JATUH','SKR_GERIATRI','SKOR_AMT',
'KEPUTUSAN','KEPUTUSAN_POLI','NIP_PERAWAT','NAMA_PERAWAT'];
foreach ( $_arrvar_skrining as $val) :
	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;
$KELUHAN_UTAMA = !empty($rdata['KELUHAN_UTAMA']) ? $rdata['KELUHAN_UTAMA'] : '';
$ALASAN_KEPUTUSAN = !empty($rdata['ALASAN_KEPUTUSAN']) ? $rdata['ALASAN_KEPUTUSAN'] : '';
$TGL_SKRINING = !empty($rdata['TGL_SKRINING']) ? date('Y-m-d',strtotime($rdata['TGL_SKRINING'])) : date('Y-m-d');
$JAM_SKRINING = !empty($rdata['JAM_SKRINING']) ? $rdata['JAM_SKRINING'] : date('H:i');

/* prefill dari asesmen perawat (t_detail_diagnosakep) jika skrining belum diisi */
if ($total_rows == 0) {
	$qaskep = $this->mrajal->asperawat($idxpasien,$idxdaftar,'RM RJ 2');
	$raskep = $qaskep->getRowArray();
	if (!empty($raskep['ID_DETAIL'])) {
		$KELUHAN_UTAMA = @$raskep['ANAMNESIS'];
		$_alergi_arr = explode('|',@$raskep['RIWAYAT_ALERGI']);
		$RIWAYAT_ALERGI = (@$_alergi_arr[0]=='1')?'1':'0';
		$RIWAYAT_ALERGI_TEXT = (@$_alergi_arr[0]=='1')?@$_alergi_arr[1]:'';
		$TD_SISTOLIK = @$raskep['TEKANAN_DARAH'];
		$TD_DIASTOLIK = @$raskep['TEKANAN_DARAH_DIASTOLE'];
		$NADI = @$raskep['NADI'];
		$RR = @$raskep['PERNAFASAN'];
		$SUHU = @$raskep['SUHU'];
		$SPO2 = @$raskep['SPO2'];
	}
}

if ($total_rows == 0) {
?>
 <div class="row pb-2">  <div class="col text-center"><button type="button" class="mulai btn btn-info btn-md">MULAI PERIKSA</button> &nbsp;
                                <button type="button" class="batal btn btn-warning btn-md">BATAL PERIKSA</button></div></div>
  <?php } ?>
<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
<a href="<?=base_url()?>rawatjalan/print_skrining_rajal?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Skrining Ini')?> </a>
	</div>
<br>
<?php }
?>

</div>
 <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatjalan/save_skrining_rajal">
	<?=hidden_('txtidxdaftar',$idxdaftar)?>
	<?=hidden_('txtidxpasien',$idxpasien)?>
	<?=hidden_('txtkode_rm',$koderm)?>
	<?=hidden_('txtID', !empty($rdata['ID']) ? $rdata['ID'] : '')?>

  <?php
  include (APPPATH."Views/rajal/forms/f_skrining_rajal.php");
  ?>
   <div class="sticky-save-button p-2">
<?php
if ($total_rows > 0 ) {
	if (trim($rdata['NIP_PERAWAT'])!='0' && $rdata['NIP_PERAWAT']==session()->get('idp')) {
	echo btn_submit();
	}
	else if (trim($rdata['NIP_PERAWAT'])=='0' OR $total_rows==0) {
	echo btn_submit();
	}

	} else if ($total_rows==0 ) {
	echo btn_submit();
}
?>
		</div>
		<p>&nbsp;</p>
 </form>

    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>

<script>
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

<?php if ($jam_mulai=='') { ?>
$('form#myform').hide();
<?php } else { ?>
$('form#myform').show();
<?php } ?>

 $('button.mulai').on('click', function(event){
	 event.preventDefault();
	 $('form#myform').show().slideDown('fast');
	 var d = new Date();
	 var curr_hour = d.getHours();
	 var curr_min = d.getMinutes();
	 var curr_sec = d.getSeconds();
	 var time = curr_hour + ":" + curr_min+ ":" + curr_sec;
	 var cur_time = toTimeZone(time,'Asia/Jakarta');

$('button.mulai').hide();

	 <?php if ($jam_mulai=='') { ?>
	 $("#start_daftar").val(cur_time);
	 <?php } else { ?>
	 $("#start_daftar").val('<?=$jam_mulai?>');
	 <?php } ?>

 })

$('button.batal,input[name=resetfrm]').on('click', function(event){
     event.preventDefault();

    $(':input').not(':button, :submit, :reset, :hidden').removeAttr('checked').removeAttr('selected').not(':checkbox, :radio, select').val('');
       <?php if ($total_rows==0) { ?>
		    $('button.mulai').show();
        $('form#myform').hide().slideUp('fast');
		    <?php } ?>
     });

/* s: kunjungan pertama ya/tidak */
$('input:radio[name=selkunjungan_pertama]').change(function(event){
 	var val = $('input:radio[name=selkunjungan_pertama]:checked');
     if (val.val()=='0') {
     	$('#kunjungan_ke_div').show();
     	$('#txtkunjungan_ke,#txtdiagnosis_kunjungan').addClass('required');
     } else {
     	$('#kunjungan_ke_div').hide();
     	$('#txtkunjungan_ke,#txtdiagnosis_kunjungan').removeClass('required').val('');
     }
 });
<?php if ($KUNJUNGAN_PERTAMA=='0') { ?>
$('#kunjungan_ke_div').show();
<?php } ?>

/* s: auto status evaluasi visual - isi Status = Temuan jika hanya 1 status, kosongkan bila "Normal" */
$('input.ev-param').on('change', function(){
  var field = $(this).data('field');
  var val = $(this).val();
  var $status = $('input:radio[name=sel'+field+'_STATUS]');
  if (val=='Normal') {
    $status.filter('[value="Normal"]').prop('checked', true);
  }
});

/* e: auto status evaluasi visual */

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
