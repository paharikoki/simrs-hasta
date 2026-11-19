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
									 
<?php
$koderm = 'RM-94e';	
echo '<h5 class="pt-3 border-bottom">Pengkajian Medis Rawat Inap Rehab Medik ('.$koderm.')</h5>';	
$diag_qry = $this->mranap->asmedis($idxpasien,$idxdaftar,$koderm);
   
foreach ($diag_qry->getResultArray() as $dvd);
$total_rows = $diag_qry->getNumRows();	

$qdata = $this->mrajal->asmedis_for_sharing_data($idxpasien,$idxdaftar);
foreach ($qdata->getResultArray() as $rdata);

$qdata1 = $this->mranap->asperawat_for_sharing_data($idxpasien,$idxdaftar);
$rdata2 = $qdata1->getRowArray();


$kasus_bl	= (!empty($dvd['KASUS_BL']) OR @$dvd['KASUS_BL']!='') ? $dvd['KASUS_BL'] : '0';
$IDXTERAPI	= !empty($dvd['IDXTERAPI']) ? $dvd['IDXTERAPI'] : '';
$KELUHAN_UTAMA = !empty($dvd['KELUHAN_UTAMA']) ? $dvd['KELUHAN_UTAMA'] : @$rdata['KELUHAN_UTAMA'];
$RIWAYAT_PENYAKIT = !empty($dvd['RIWAYAT_PENYAKIT']) ? $dvd['RIWAYAT_PENYAKIT'] : @$rdata['RIWAYAT_PENYAKIT'];
$RIWAYAT_PENGOBATAN = !empty($dvd['RIWAYAT_PENGOBATAN']) ? $dvd['RIWAYAT_PENGOBATAN'] : @$rdata['RIWAYAT_PENGOBATAN'];
$RIWAYAT_KELAHIRAN = !empty($dvd['RIWAYAT_KELAHIRAN']) ? $dvd['RIWAYAT_KELAHIRAN'] : '';


$icd_code1 = !empty($dvd['ICD_10DOK']) ? $dvd['ICD_10DOK'] : @$rdata['ICD_10DOK'];
$diagnosa_medis1 = !empty($dvd['DIAGNOSA_MEDIS']) ? $dvd['DIAGNOSA_MEDIS'] : @$rdata['DIAGNOSA_MEDIS'];
for ($a=2;$a<=10;$a++) {
 ${"icd_code".$a}= !empty($dvd['ICD_10DOK'.$a.'']) ? $dvd['ICD_10DOK'.$a.''] :  @$rdata['ICD_10DOK'.$a.''];
 ${"diagnosa_medis".$a}= !empty($dvd['DIAGNOSA_MEDIS'.$a.'']) ? $dvd['DIAGNOSA_MEDIS'.$a.''] : @$rdata['DIAGNOSA_MEDIS'.$a.''];
}

$icdcm_code1 = !empty($dvd['ICD_9DOK']) ? $dvd['ICD_9DOK'] : @$rdata['ICD_9DOK'];
$nama_icd91 = !empty($dvd['NAMA_ICD9']) ? $dvd['NAMA_ICD9'] : @$rdata['NAMA_ICD9'];
for ($j=2;$j<=10;$j++) :
${"icdcm_code".$j} = !empty($dvd['ICD_9DOK'.$j.'']) ? $dvd['ICD_9DOK'.$j.''] : @$rdata['ICD_9DOK'.$j.''];
${"nama_icd9".$j} = !empty($dvd['NAMA_ICD9'.$j.'']) ? $dvd['NAMA_ICD9'.$j.''] : @$rdata['NAMA_ICD9'.$j.''];
endfor;

$ID_DETAIL	= !empty($dvd['ID']) ? $dvd['ID'] : '';

$_arrvar_dokter = ['RIWAYAT_ALERGI','GCS',
'TEKANAN_DARAH',
'TEKANAN_DARAH_DIASTOLE', 
'SPO2',
'TINGGI_BADAN',
'BERAT_BADAN',
'IMT',
'NADI',
'SUHU',
'PERNAFASAN'];
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:@$rdata2[''.$val.''];
endforeach;		

$NADI_NOTE = !empty($dvd['NADI_NOTE']) ? $dvd['NADI_NOTE'] :'1';
$CARA_MASUK = (!empty($dvd['CARA_MASUK']) OR @$dvd['CARA_MASUK']!='')?@$dvd['CARA_MASUK']:'';
$_arrvar_dokter = ['PENGHENTIAN_TINDAKAN','SARAN',
'PLANCARE',	
'KONDISI_NUTRISI',
'KESADARAN',
'PENUNJANG_LAB',
'PENUNJANG_RADIOLOGI',
'PENUNJANG_ECG',
'PENUNJANG_LAIN',
'MASALAH_MEDIS','STATUS_LOKALIS','KEBUTUHAN_PELAYANAN','DPJP_RANAP'];		
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:@$rdata[''.$val.''];
endforeach;						

$MASALAH_KEPERAWATAN = !empty($dvd['MASALAH_KEPERAWATAN']) ? $dvd['MASALAH_KEPERAWATAN'] :@$rdata['MASALAH_KEPERAWATAN'];

$_arrvar_dokter = ['STATUS_SOSIAL','GAIT',
'AMBULASI',	
'ORTHOSIS',
'PROTHESA',
'KEPALA_LEHER',
'THORAX',
'ABDOMEN',
'EXTREMITAS','STATUS_MUSKULOS','RING_MOVEMENT','MUSCLE_TEST','SPASTISITAS','REFLEK_FISIOLOGIS','REFLEK_PATOLOGIS','SENSORIS','KLONUS','STATUS_LOKAL','INSPEKSI','PALPASI','SPESIAL_TEST','NERVUS_CRANIALIS'];		
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;									
$tanggal_diag =!empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : date('Y-m-d');
$jam_mulai	= !empty($dvd['JAM_MULAI']) ?  date('H:i:s',strtotime($dvd['JAM_MULAI']))  : date('H:i:s');
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';
//tindak lanjut
$CREATED_BY = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : session()->get('idp');				
$khash = enc_dec(1,$idxdaftar.$CREATED_BY.$koderm.$tanggal_diag);
$khash = str_replace('+','',$khash);
$sel1=$sel2='';
?>		
<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
												 
<a href="<?=base_url()?>rawatinap/print_asmedis_rehab?ida=<?=$ida?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>
</div>
<br>
<?php } 

?>
    
</div>				
     <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatinap/save_asmedis_rehab">
     <?=hidden_('txtidxdaftar',$idxdaftar)?>
		<?=hidden_('txtidxpasien',$idxpasien)?>
		<?=hidden_('txtID', $IDXTERAPI)?>
		<?=hidden_('txtid_detail',$ID_DETAIL)?>
		<?=hidden_('txtkode_rm',$koderm)?> 
		<?=hidden_('txtidkamar',$idkamar)?>
    <?=hidden_('txtnott',$nott)?> 
    <?=hidden_('txtida',$ida)?>
		
  <?php
    include (APPPATH."Views/ranap/forms/fasmedis_ranap_rehab.php");
    include (APPPATH."Views/ranap/forms/inc.button_save_asmedis.php");
 
  ?>
  
 </form>
    <p>&nbsp;</p>       


    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
		<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
		<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
		
		<?php include (APPPATH."Views/rajal/forms/inc.as_script_new.php"); ?>	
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

 $("#txtbb,#txttb").on('input',function() {

var weight = parseInt($('#txtbb').val(), 10);
var height = parseInt($('#txttb').val(), 10);
var bmi = weight / (height / 100 * height / 100);

$('#txtimt').val(isNaN(bmi) ? '' : (bmi).toFixed(2));
});
	
$("#myform").validate( {
ignore: [],
rules: {

               "txtkeluhan_utama": {
                    required: function(){CKEDITOR.instances.txtkeluhan_utama.updateElement();}
                },
                "txtriwayat_penyakit": {
                    required: function(){CKEDITOR.instances.txtriwayat_penyakit.updateElement();}
                },
								"txtriwayat_obat": {
                    required: function(){CKEDITOR.instances.txtriwayat_obat.updateElement();}
                },
								"txtplancare": {
                    required: function(){CKEDITOR.instances.txtplancare.updateElement();}
                }
	
},
messages : {

"txtkeluhan_utama": { required: "Harus Diisi"},
"txtriwayat_penyakit": { required: "Harus Diisi"},
"txtriwayat_obat": { required: "Harus Diisi"},
"txtplancare": { required: "Harus Diisi"}
},
errorPlacement: function(error, element) {

							if (element.attr("name")=="txtkeluhan_utama" && element.attr("name")=="txtriwayat_penyakit" && element.attr("name")=="txtriwayat_obat" && element.attr("name")=="txtplancare")
							{
												
									error.insertBefore("textarea.ckeditor");
							}

							else {
									error.insertAfter(element);
							}

            if ( element.prop( "type" ) == "checkbox" || element.prop( "type" ) == "radio") {
            error.insertAfter( element.closest( ".form-group" ) );
            } else {
            error.insertAfter( element );
            }
				}
} );	
	

$('a#delklik').on('click',function() {
    var kode = $(this).attr('kode');
		var id_gambar = '<?php echo $id_gambar; ?>';
		var idxpasien = '<?php echo $idxpasien; ?>';
		var idxdaftar = '<?php echo $idxdaftar; ?>';
	
    //alert (kode);
	if(confirm('Apakah Mau Hapus Data ini?')){
		
		$.post('<?=base_url('rawatinap/del_imgnotes')?>',{kode:kode,idxpasien:idxpasien,idxdaftar:idxdaftar,id_gambar:id_gambar},function(data){
		$('#dspimgnotes').load('<?=base_url('rawatinap/load_action_imgnotes/'.$idxpasien.'/'.$idxdaftar.'/'.$id_gambar.'')?>');
		$('html, body').animate({
        scrollTop: $('#dspimgnotes').offset().top
    }, 1000);
		});
	 } 
});

<?php include (APPPATH."Views/rajal/forms/inc.script_asmedis_default.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.script_btn_hasil.php"); ?>

	
$(".btn_reset_empty").on("click", function() {
      $(':input','form#myform')
      .not(':button, :submit, :reset, :hidden, input#txttgl_periksa,input#start_daftar,#seljenis_kasus')
      .val('')
      .removeAttr('checked')
      .removeAttr('selected');
      $('#txtstatus_lokalis').val('');
      CKEDITOR.instances.txtkeluhan_utama.editable().setHtml('');
      CKEDITOR.instances.txtriwayat_penyakit.editable().setHtml('');
      CKEDITOR.instances.txtkeluhan_utama.editable().setHtml('');
      CKEDITOR.instances.txtriwayat_obat.editable().setHtml('');
      CKEDITOR.instances.txtplancare.editable().setHtml('');
      CKEDITOR.instances.txtpenghentian.editable().setHtml('');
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