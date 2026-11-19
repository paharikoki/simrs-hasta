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
<style>
	table.dataTable tbody th,
	table.dataTable tbody td {
    white-space: nowrap;
}
</style>
<?php include(APPPATH.'Views/ranap/inc.pasien_bar.php')?> 

<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT INAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
						
            <?php 
$koderm = 'RM-59';
echo  '<h5 class="pt-3 border-bottom">Pengkajian Fisioterapi Rawat Inap ('.$koderm.')</h5>';
$sql1 = $this->mranap->asperawat($idxpasien,$idxdaftar,$koderm);		
     foreach ($sql1->getResultArray() as $rdata);
		$total_rows = $sql1->getNumRows();
		$id_diagnosakep	= !empty($rdata['id_diagnosakep']) ? $rdata['id_diagnosakep'] : '';
		$id_kategori	= !empty($rdata['id_kategori']) ? $rdata['id_kategori'] : '11';
		$_arrvar_perawat = ['id_diagnosis','id_penyebab','id_gejala','id_kriteria_luaran','id_kriteria_hasil','id_int_observasi','id_int_terapeutik','id_int_edukasi','id_int_kolaborasi','id_imp_observasi','id_imp_terapeutik','id_imp_edukasi','id_imp_kolaborasi']; 	

	foreach ( $_arrvar_perawat as $val) :  
	 	${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
   	endforeach;
						
		$KASUS_BL_PERAWAT = (!empty($rdata['KASUS_BL']) OR @$rdata['KASUS_BL']!='')?$rdata['KASUS_BL']:0;
		$ANAMNESIS	= !empty($rdata['ANAMNESIS']) ? $rdata['ANAMNESIS'] : '';
		$AUTO_ANAMNESIS	= !empty($rdata['AUTO_ANAMNESIS']) ? $rdata['AUTO_ANAMNESIS'] : '';
		$HETERO_ANAMNESIS	= !empty($rdata['HETERO_ANAMNESIS']) ? $rdata['HETERO_ANAMNESIS'] : '';
		$HETERO_ANAMNESIS_DARI	= !empty($rdata['HETERO_ANAMNESIS_DARI']) ? $rdata['HETERO_ANAMNESIS_DARI'] : '';
		$HETERO_ANAMNESIS_HUBUNGAN	= !empty($rdata['HETERO_ANAMNESIS_HUBUNGAN']) ? $rdata['HETERO_ANAMNESIS_HUBUNGAN'] : '';
		$CARA_MASUK	= !empty($rdata['CARA_MASUK']) ? $rdata['CARA_MASUK'] : 'Jalan tanpa bantuan';
		$KDPOLY= !empty($rdata['KDPOLY']) ? $rdata['KDPOLY'] : $kdpoly;
		$created_by= !empty($rdata['created_by']) ? $rdata['created_by'] : '';	
		$ID_DETAIL= !empty($rdata['ID_DETAIL']) ? $rdata['ID_DETAIL'] : '';	
		
		$_arrvar_perawat = ['RIWAYAT_PENYAKIT',
		'RIWAYAT_PENGOBATAN',
		'RIWAYAT_ALERGI'];
		 foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
		 endforeach;

$_arrvar_perawat = ['GCS',
'TEKANAN_DARAH',
'TEKANAN_DARAH_DIASTOLE',
'SPO2',
'TINGGI_BADAN',
'BERAT_BADAN',
'IMT',
'NADI',
'SUHU',
'PERNAFASAN'];
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;						
				
$NADI_NOTE = (!empty($rdata['NADI_NOTE']) OR @$rdata['NADI_NOTE']!='')?@$rdata['NADI_NOTE']:1;												
	
$_arrvar_perawat =['PEMERIKSAAN_PENUNJANG',
'TONUS',
'APHASIA',	
'NERVUS_CRANIALIS',	
'AUSKULTASI',	
'PEMERIKSAAN_KHUSUS',	
'IMPARTEMENT',	
'FUNCTIONAL_LIMITATION',	
'RENCANA_INTERVENSI',	
'INTERVENSI'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
endforeach;		

$_arrvar_perawat =['OEDEM',	
'ATROPI',	
'DEKUBITUS'];	
foreach ( $_arrvar_perawat as $val) :  
				${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'0';
endforeach;							

$_arrvar_perawat =['OBYEKTIF_LAIN',
	'PENUNJANG_RADIOLOGI',
	'PENUNJANG_ECG',
	'PLANNING'];	
	foreach ( $_arrvar_perawat as $val) :  
		${$val} = (!empty($rdata[''.$val.'']) OR @$rdata[''.$val.'']!='')?@$rdata[''.$val.'']:'';
	endforeach;	
						
	    $TGL_KONTROL =!empty($rdata['TGL_KONTROL']) ? date('d-m-Y',strtotime($rdata['TGL_KONTROL'] )): '';
			$tanggal_diag =!empty($rdata['TGL_ASESMEN']) ? date('Y-m-d',strtotime($rdata['TGL_ASESMEN'] )): date('Y-m-d');
      $jam_mulai =  !empty($rdata['jam_mulai']) ? date('H:i:s',strtotime($rdata['jam_mulai'])) : curtime();

 ?>
<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
											 
<a href="<?=base_url()?>rawatinap/print_asperawat_fisioterapi?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>
	</div>
<br>
<?php } 

?>
    
</div>
 <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatinap/save_asperawat_fisioterapi">
	<?=hidden_('txtidxdaftar',$idxdaftar)?>
	<?=hidden_('txtidxpasien',$idxpasien)?>
	<?=hidden_('txtidkamar',$idkamar)?>
	<?=hidden_('txtID', $id_diagnosakep)?>
	<?=hidden_('txtid_detail',$ID_DETAIL)?>
	<?=hidden_('txtkode_rm',$koderm)?> 
	<?=hidden_('txtnott',$nott)?> 
    <?=hidden_('txtida',$ida)?>
	<?=hidden_('txtjenis_layanan',4)?>
    
    <table class="table table-hover">
	<tr>

		<td width="20%">Jenis Kasus </td>
		<td>
		<?php 
			$array_item = ['Lama'=>'0','Baru'=>'1'];
			echo radio_keyval_simple('seljenis_kasus',@$KASUS_BL_PERAWAT,$array_item,'required');
			?>
 
  
		</td>
	</tr>
</table>


  <?php
 
    include (APPPATH."Views/ranap/forms/fperawat_ranap_fisioterapi.php");
 
  ?>
   <div class="sticky-save-button p-2">
<?php
if ($total_rows > 0 ) {
	if (session()->get('idprofesi')!='6' && session()->get('idprofesi')!='13') {
	echo '';
	}
	else  if (trim($rdata['created_by'])!='0' && $rdata['created_by']==session()->get('idp') && (session()->get('idprofesi')=='6' OR session()->get('idprofesi')=='13')) {
	echo btn_submit();
	}
	else  if (trim($rdata['created_by'])=='0' && (session()->get('idprofesi')=='6' OR session()->get('idprofesi')=='13')) {
	echo btn_submit();
	}  
	else  if (trim($rdata['created_by'])!='0' && $rdata['created_by']!=session()->get('idp') && (session()->get('idprofesi')=='6' OR session()->get('idprofesi')=='13')) {
	echo '';
	}  

	} else if ($total_rows==0 ) {
	if (session()->get('idprofesi')=='6' OR session()->get('idprofesi')=='13') { 
	echo btn_submit();
	} else {
	echo '';
	}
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
 




	
	 $("#txtbb, #txttb").on('input',function() {
    
    var weight = parseInt($('#txtbb').val(), 10);
    var height = parseInt($('#txttb').val(), 10);
    var bmi = weight / (height / 100 * height / 100);
	
    $('#txtimt').val(isNaN(bmi) ? '' : (bmi).toFixed(2));
});


	 

<?php
 /* validate for radio ya / tidak with text */
$_arrcek_ya = array("#txtoedem"=>"seloedem","#txtatropi"=>"selatropi","#txtdekubitus"=>"seldekubitus");
foreach ($_arrcek_ya as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>').on('click',function(){
var val = $('input#<?=$kelasnya?>:checked');
if (val.val()=='1') {
    $('<?=$idtext?>').addClass('required');
    } else {
    $('<?=$idtext?>').removeClass('required');
    }
});
<?php  
} ?>		
/* e : radio with text */	
	


$('#myform').validate({
ignore: [],
debug : false,
rules: {
        txtkeluhan_utama: { 
          required: function(){CKEDITOR.instances.txtkeluhan_utama.updateElement();}
        },
	 			txtriwayat_penyakit: { 
          required: function(){CKEDITOR.instances.txtriwayat_penyakit.updateElement();}
        }
				
},
messages : {
txtkeluhan_utama: { required: "Harus Diisi"},
txtriwayat_penyakit: { required: "Harus Diisi"},
txtriwayat_obat: { required: "Harus Diisi"}
},
errorPlacement: function(error, element) 
  {
    if (element.attr("name")=="txtkeluhan_utama" && element.attr("name")=="txtriwayat_penyakit") 
      {
        error.insertBefore("textarea.ckeditor");
      } else {
      error.insertAfter(element);
    }
 

	}
})


<?php include (APPPATH."Views/ranap/forms/inc.script_btn_hasil.php"); ?>
<?php
if ($ID_DETAIL=='') {
   echo '$(\'textarea\').val(\'\');';
}
?>
 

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