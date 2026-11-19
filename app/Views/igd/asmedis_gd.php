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
<?php include(APPPATH.'Views/igd/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD GAWAT DARURAT</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
						
    
<?php
$koderm = 'RM IGD 1';
echo ' <h5 class="pt-3 border-bottom">Pengkajian Medis Gawat Darurat ('.$koderm.')</h5>';
$qt = $this->mrajal->triase_for_sharing_data($idxpasien,$idxdaftar);
foreach ($qt->getResultArray() as $rt);						
$cek_triase = $qt->getNumRows();	
if ($cek_triase > 0 ) { 

$diag_qry = $this->mrajal->asmedis($idxpasien,$idxdaftar,$koderm);
   
foreach ($diag_qry->getResultArray() as $dvd);
//$total_rows = count($diag_qry->getResult());						
$total_rows = $diag_qry->getNumRows();	
$sql1 = $this->mrajal->asperawat_for_sharing_data($idxpasien,$idxdaftar);
foreach ($sql1->getResultArray() as $rdata);						
												

$kasus_bl	= !empty($dvd['KASUS_BL']) ? $dvd['KASUS_BL'] : '';
$IDXTERAPI	= !empty($dvd['IDXTERAPI']) ? $dvd['IDXTERAPI'] : '';
$KELUHAN_UTAMA = !empty($dvd['KELUHAN_UTAMA']) ? $dvd['KELUHAN_UTAMA'] : @$rdata['ANAMNESIS'];
$RIWAYAT_PENYAKIT = !empty($dvd['RIWAYAT_PENYAKIT']) ? $dvd['RIWAYAT_PENYAKIT'] : '';
$RIWAYAT_PENGOBATAN = !empty($dvd['RIWAYAT_PENGOBATAN']) ? $dvd['RIWAYAT_PENGOBATAN'] : '';
$RIWAYAT_ALERGI = (!empty($dvd['RIWAYAT_ALERGI']) && @$dvd['RIWAYAT_ALERGI']!='') ? $dvd['RIWAYAT_ALERGI'] :  @$rdata['RIWAYAT_ALERGI'];
							

$icd_code1 = !empty($dvd['ICD_10DOK']) ? $dvd['ICD_10DOK'] : '';
$diagnosa_medis1 = !empty($dvd['DIAGNOSA_MEDIS']) ? $dvd['DIAGNOSA_MEDIS'] : '';
for ($a=2;$a<=10;$a++) {
 ${"icd_code".$a}= !empty($dvd['ICD_10DOK'.$a.'']) ? $dvd['ICD_10DOK'.$a.''] : '';
 ${"diagnosa_medis".$a}= !empty($dvd['DIAGNOSA_MEDIS'.$a.'']) ? $dvd['DIAGNOSA_MEDIS'.$a.''] : '';
}

$icdcm_code1 = !empty($dvd['ICD_9DOK']) ? $dvd['ICD_9DOK'] : '';
$nama_icd91 = !empty($dvd['NAMA_ICD9']) ? $dvd['NAMA_ICD9'] : '';
for ($j=2;$j<=10;$j++) :
${"icdcm_code".$j} = !empty($dvd['ICD_9DOK'.$j.'']) ? $dvd['ICD_9DOK'.$j.''] : '';
${"nama_icd9".$j} = !empty($dvd['NAMA_ICD9'.$j.'']) ? $dvd['NAMA_ICD9'.$j.''] : '';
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
'PERNAFASAN','OBYEKTIF_LAIN'];
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:@$rdata[''.$val.''];
endforeach;		

$_arrvar_dokter = ['PENGHENTIAN_TINDAKAN','SARAN',
'PLANCARE',	
'KONDISI_NUTRISI',
'KESADARAN',
'GCS',
'PENUNJANG_LAB',
'PENUNJANG_RADIOLOGI',
'PENUNJANG_ECG',
'PENUNJANG_LAIN',
'MASALAH_MEDIS',
'STATUS_LOKALIS','KEBUTUHAN_PELAYANAN','SPESIALIS_IGD'];		
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;						
if (@$rdata['id_diagnosis']!='') {						
$id_diagnosis = "'".str_replace("#","','",@$rdata['id_diagnosis'])."'";	
	
$sql_askep	= $this->db->query("select GROUP_CONCAT(NAMA_DIAGNOSIS SEPARATOR ', ') as nama_diagnosis from askep_diagnosis where KODE IN (".$id_diagnosis.")");	
$raskep = 	$sql_askep->getResultArray();
	$askep_diagnosis = @$raskep[0]['nama_diagnosis']; 
} else {
	$askep_diagnosis = '';
}
$MASALAH_KEPERAWATAN = !empty($dvd['MASALAH_KEPERAWATAN']) ? $dvd['MASALAH_KEPERAWATAN'] : $askep_diagnosis;

$_arrvar_dokter = ['KUADRAN_1','KUADRAN_2','KUADRAN_3','KUADRAN_4','KUADRAN_5','KUADRAN_6','KUADRAN_7','KUADRAN_8','KUADRAN_9'];
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;	

$_arrvar_dokter = ['KDPOLYRUJUK','TINDAK_LANJUT',
'ALASAN_TINDAK_LANJUT',
'CATATAN_TINDAK_LANJUT','KEBUTUHAN_PELAYANAN','DPJP_RANAP','KDDOKTER_RUJUK_KLINIK'];
foreach ( $_arrvar_dokter as $val) :  
	${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;

$tanggal_diag =!empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : curdate();
$TGL_KONTROL =(@$dvd['TGL_KONTROL']!='' && !empty($dvd['TGL_KONTROL'])) ? date('d-m-Y',strtotime($dvd['TGL_KONTROL'])) : '';
$POLY_KONTROL =(@$dvd['POLY_KONTROL']!='' && !empty($dvd['POLY_KONTROL'])) ? $dvd['POLY_KONTROL'] : $kdpoly;
$jam_mulai	= !empty($dvd['JAM_MULAI']) ?  date('H:i:s',strtotime($dvd['JAM_MULAI']))  :'';
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';
//tindak lanjut
$CREATED_BY = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : session()->get('idp');				
$jam_mulai1 = ($jam_mulai!='')?$jam_mulai : curtime();
$tanggal_diag1 = date('Ymd',strtotime($tanggal_diag)).date('Hi',strtotime($jam_mulai1));		
$khash = enc_dec(1,$idxdaftar.$CREATED_BY.$koderm.$tanggal_diag1);
$khash = str_replace('+','',$khash);
			
$qobat = $this->mrajal->terapi_obat1($idxpasien,$idxdaftar,$khash);
$qobat1 = $this->mrajal->terapi_obat_racikan1($idxpasien,$idxdaftar,$khash);
$total_obat = $qobat->getNumRows() ;
$total_obat1 = $qobat1->getNumRows() ;



$btn_obat='';
if ($total_obat > 0 || $total_obat1 > 0) :
$btn_obat ='<a href="'.base_url().'cetak/print_resep_obat?idp='.$idxpasien.'&idx='.$idxdaftar.'&khash='.$khash.'&print=ok" target="_blank">
<button type="button" class="btn btn-default btn-sm"><i class="fa fa-print"></i> Print Resep Obat</button></a> &nbsp; &nbsp;
';
endif;						


$sel1=$sel2='';
						
 if ($jam_mulai=='') {
?>
<div class="row pb-2">  
	<div class="col text-center">
		<button type="button" class="mulai btn btn-info btn-md">MULAI PERIKSA</button> &nbsp; 
		<button type="button" class="batal btn btn-warning btn-md">BATAL PERIKSA</button>
	</div>
</div>
 <?php } ?>
<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
<?php
  
	if (@$rdata['KODE_RM']==$koderm) {
		
		$url_print = 'print_asperawat_gd';
	}	 else {
		$url_print = 'print_asbidan_gd';
		
	}										 
?>												 
<a href="<?=base_url()?>igd/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>
	<?=$btn_obat?>
<a href="<?=base_url()?>cetak/suratkontrol?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&khash=<?=$khash?>&print=ok" target="_blank"> <?=btn_print_small('btnsurat_kontrol','Cetak Surat Kontrol')?></a>
<?php 
	if($TINDAK_LANJUT==2) : 
		echo '<a href="'.base_url().'prints/surat_pengantar_ranap?idp='.$idxpasien.'&idx='.$idxdaftar.'&print=ok" target="_blank">'.btn_print_small('btnsuratranap','Cetak Surat Pengantar Ranap').'</a>'; 
	endif; 
?>
	

	</div>
<br>
<?php } 

?>
    
</div>						
     <form method="post" name="myform" id="myform" action="<?=base_url()?>igd/save_asmedis_gd">
		<?=hidden_('txtidxdaftar',$idxdaftar)?>
		<?=hidden_('txtidxpasien',$idxpasien)?>
		<?=hidden_('txtidkamar',$kdpoly)?>
		<?=hidden_('baru','1')?>
		<?=hidden_('txtID', $IDXTERAPI)?>
		<?=hidden_('txtid_detail',$ID_DETAIL)?>
		<?=hidden_('txtkode_rm',$koderm)?> 
		<?=hidden_('txtkhash',$khash)?> 	
		<?=hidden_('kdrujuk',$kdrujuk)?>
		<?=hidden_('kdcarabayar',$idcarabayar)?>
		<?=hidden_('txtjenis_layanan','2')?>
		<?=hidden_('txtnorawat',$norawat)?> 
  <?php
 
    include (APPPATH."Views/igd/forms/fasmedis_gd.php");
	include (APPPATH."Views/rajal/forms/inc.button_save_asmedis.php");
  ?>
  <p>&nbsp;</p>
  
		<div class="pt-2">
			<?php
			
			if ($TINDAK_LANJUT=='12') {
				
					echo ' <h5 class="pt-3 border-bottom">'.btn_custom_small('btn_igd_lanjutan',' Pengkajian Medis IGD Lanjutan &raquo; ','btn-info',' <i class="fa fa-user-md"></i> ').'</h5>';
				  $ql = $this->mrajal->asmedis_gd_lanjutan($idxpasien,$idxdaftar,$koderm,'2');
					if ($ql->getNumRows() > 0 ) {
						foreach ($ql->getResultArray() as $dl);
						$_arrvar_rujuk = ['IDXDAFTAR','TANGGAL','JAM_MULAI','JAM_SELESAI','KDPOLYRUJUK','TINDAK_LANJUT',
'ALASAN_TINDAK_LANJUT','CATATAN_TINDAK_LANJUT','DPJP_RANAP','KEBUTUHAN_PELAYANAN','TGL_KONTROL'];
foreach ( $_arrvar_rujuk as $val) :  
				${$val} = (!empty($dl[''.$val.'']) OR @$dl[''.$val.'']!='')?@$dl[''.$val.'']:'';
endforeach;	?>
						<table  width="100%" class="table table-bordered">
		<tr>
			<td bgcolor="#DADADA">
			Tanggal : <?=$TANGGAL?>
			Jam : <?=$JAM_MULAI?> s/d  <?=$JAM_SELESAI?>
			Pemeriksa : 
                  <?php
								 $qd1 = $this->mrajal->dokter_x_diagnosis_lanjutan($dl['IDXDAFTAR'],$koderm);
								
								 $cekrow1 = $qd1->getNumRows();
								 foreach ($qd1->getResultArray() as $rd1);
								 if ($cekrow1 > 0 ) {
								    
								
									 	 echo '<strong>'.$this->simrs->get_nama_karyawan($rd1['CREATED_BY']).'</strong>';
									
								  }
								 ?>
                            </select>
            
			</td>
		</tr>	 
</table>
			<?php include (APPPATH."Views/rajal/prints/inc.print_tindak_lanjut.php"); }
				  
			}
		 ?>
		 
		</div>
 </form>

 <?php } else { echo '<h3 class="text-red">Triase Belum Diisi, <a href="'.base_url().'igd/triase?idx='.$idxdaftar.'&idp='.$idxpasien.'">Klik Disini</a> untuk isi triase </h3>'; } ?>
         

            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<?php include (APPPATH."Views/rajal/forms/inc.imgnotes_script.php"); ?>	
<?php include (APPPATH."Views/rajal/forms/inc.as_script_new.php"); ?>	
<script>
function toTimeZone(time, zone) {
    var format = 'HH:mm:ss';
    return moment(time, format).tz(zone).format(format);
}

	
$(document).ready(function(){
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

<?php if (@$jam_mulai=='') {	?>        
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

	 <?php if (@$jam_mulai=='') { ?>
	 $("#start_daftar").val(cur_time);
	 $("#txttgl_periksa").val('<?=@$tanggal_diag?>');
	 <?php } else { ?>
	 $("#start_daftar").val('<?=$jam_mulai?>');
		$("#txttgl_periksa").val('<?=@$tanggal_diag?>');
		<?php } ?>

 })

$('button.batal,input[name=resetfrm]').on('click', function(event){
     event.preventDefault();
    
     //$("form#myform").trigger("reset");
     $(':input').not(':button, :submit, :reset, :hidden').removeAttr('checked').removeAttr('selected').not(':checkbox, :radio, select').val('');
          /*$("form#myform").each (function(){
              this.reset();
              $("form#myform")[0].reset();
          }); */
        <?php if (@$total_rows==0) { ?> 
		    $('button.mulai').show();
        $('form#myform').hide().slideUp('fast');
		    <?php } ?>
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
				}
} );	
	
$(document).on('click','a#delklik',function() {
    var kode = $(this).attr('kode');
		var idxpasien = '<?php echo $idxpasien; ?>';
		var idxdaftar = '<?php echo $idxdaftar; ?>';
    //alert (kode);
	if(confirm('Apakah Mau Hapus Data ini?')){
		
		$.post('<?=base_url('rawatjalan/del_imgnotes')?>',{kode:kode,idxpasien:idxpasien,idxdaftar:idxdaftar},function(data){
		$('#dspimgnotes').load('<?=base_url('rawatjalan/load_action_imgnotes/'.$idxpasien.'/'.$idxdaftar.'/'.$id_gambar.'')?>');
		$('html, body').animate({
        scrollTop: $('#dspimgnotes').offset().top
    }, 1000);
		});
	 } 
});

$('button#btn_igd_lanjutan').on('click',function() {
  popUp('<?=base_url()?>igd/asmedis_gd_lanjutan/<?=$idxdaftar?>/<?=$idxpasien?>');
})

<?php include (APPPATH."Views/rajal/forms/inc.script_asmedis_default.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.script_btn_hasil.php"); ?>
<?php
if (@$ID_DETAIL=='') {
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
	
});
</script>
<?= $this->endSection() ?>