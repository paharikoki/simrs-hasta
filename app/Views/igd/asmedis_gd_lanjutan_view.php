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
<?php
if (strlen($idx)>'9' OR ctype_digit($idx)==FALSE) {
    return redirect()->to(base_url('igd'));
    exit();
} 
else if (ctype_digit($idp)==FALSE) {
        return redirect()->to(base_url('igd'));
        exit();
} else {

    $idx=trim($idx);
    $idp=trim($idp);
    $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
        $rpx = $qpx->getResultArray();
        $namapx = $rpx[0]['NAMA'];
        $idxdaftar = $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $umur_th = $rpx[0]['UMUR'];
        $umur_th_only = trim(substr($umur_th, 0, 3));
        $kdrujuk = $rpx[0]['KDRUJUK'];
		    $kdpoly = $idkamar  = $rpx[0]['KDPOLY'];
        $kddokter =  $rpx[0]['KDDOKTER'];
        $dpjp =  $rpx[0]['DPJP'];
		    $namaklinik =  $rpx[0]['namaklinik'];
        $idcarabayar = $rpx[0]['IDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $idkelompok_pasien =  $rpx[0]['ID_KELOMPOK_PASIEN'];
        $kelompok_pasien =  $rpx[0]['namakelompok'];
        $cara_masuk = $rpx[0]['KDRUJUK'];
        $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
        $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
        $kelas = $rpx[0]['KELAS_RAWAT'];
    } else {
        return redirect()->to(base_url('igd'));
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Hasil Penunjang Lainnya</title>
<?=$this->include('tpl/header')?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
</head>
<body class="hold-transition text-sm">


<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pengkajian Medis Gawat Darurat Lanjutan</h3>
            
            </div>
            <div class="card-body">
            <div align="right">&nbsp; <input type="button" name="back" id="close" value="Close" class="btn btn-warning btn-sm" onClick="javascript:window.close();">
</div><br>
<div class="content">
    <table width="100%" class="table table-bordered">
        <tr><td width="10%">No RM</td><td> : <?=$nomr?></td><td width="10%">Klinik / Ruang</td><td> : <?=$namaklinik?></td></tr>
        <tr><td>Nama</td><td> : <?=$namapx?></td> <td width="10%">Tgl MRS</td><td> : <?=dateformatindo($rpx[0]['JAMREG'])?></td></tr>
    </table> <br>
  <?php
$koderm = 'RM IGD 1';
$diag_qry = $this->mrajal->asmedis_gd_lanjutan($idxpasien,$idxdaftar,$koderm,'2');
   
foreach ($diag_qry->getResultArray() as $dvd);
$total_rows = $diag_qry->getNumRows();						

	$sql1 = $this->mrajal->asmedis_for_sharing_data($idxpasien,$idxdaftar);
foreach ($sql1->getResultArray() as $rdata);			
				 
$sql2 = $this->mrajal->asperawat_for_sharing_data($idxpasien,$idxdaftar);
foreach ($sql2->getResultArray() as $rdata2);						 


$kasus_bl	= !empty($dvd['KASUS_BL']) ? $dvd['KASUS_BL'] : '';
$IDXTERAPI	= !empty($dvd['IDXTERAPI']) ? $dvd['IDXTERAPI'] : '';
$KELUHAN_UTAMA = (!empty($dvd['KELUHAN_UTAMA']) OR @$dvd['KELUHAN_UTAMA']!='') ? $dvd['KELUHAN_UTAMA'] : @$rdata['KELUHAN_UTAMA'];
$RIWAYAT_PENYAKIT = !empty($dvd['RIWAYAT_PENYAKIT']) ? $dvd['RIWAYAT_PENYAKIT'] :  @$rdata['RIWAYAT_PENYAKIT'];
$RIWAYAT_PENGOBATAN = !empty($dvd['RIWAYAT_PENGOBATAN']) ? $dvd['RIWAYAT_PENGOBATAN'] :  @$rdata['RIWAYAT_PENGOBATAN'];
$_arrvar_dokter = ['KDPOLYRUJUK',
'ALASAN_TINDAK_LANJUT',
'CATATAN_TINDAK_LANJUT'];
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;	
$TINDAK_LANJUT = (!empty($dvd['TINDAK_LANJUT']) OR @$dvd['TINDAK_LANJUT']!='')? @$dvd['TINDAK_LANJUT'] : '1';
foreach ( $_arrvar_dokter as $val) :  
	${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;									

$icd_code1 = !empty($dvd['ICD_10DOK']) ? $dvd['ICD_10DOK'] : @$rdata['ICD_10DOK'];
$diagnosa_medis1 = !empty($dvd['DIAGNOSA_MEDIS']) ? $dvd['DIAGNOSA_MEDIS'] : @$rdata['DIAGNOSA_MEDIS'] ;
for ($a=2;$a<=10;$a++) {
 ${"icd_code".$a}= !empty($dvd['ICD_10DOK'.$a.'']) ? $dvd['ICD_10DOK'.$a.''] : @$rdata['ICD_10DOK'.$a.''];
 ${"diagnosa_medis".$a}= !empty($dvd['DIAGNOSA_MEDIS'.$a.'']) ? $dvd['DIAGNOSA_MEDIS'.$a.''] : @$rdata['DIAGNOSA_MEDIS'.$a.''];
}

$icdcm_code1 = !empty($dvd['ICD_9DOK']) ? $dvd['ICD_9DOK'] : @$rdata['ICD_9DOK'];
$nama_icd91 = !empty($dvd['NAMA_ICD9']) ? $dvd['NAMA_ICD9'] : @$rdata['NAMA_ICD9'];
for ($j=2;$j<=10;$j++) :
${"icdcm_code".$j} = !empty($dvd['ICD_9DOK'.$j.'']) ? $dvd['ICD_9DOK'.$j.''] : @$rdata['ICD_9DOK'.$j.''];
${"nama_icd9".$j} = !empty($dvd['NAMA_ICD9'.$j.'']) ? $dvd['NAMA_ICD9'.$j.''] : @$rdata['NAMA_ICD9'.$j.''];
endfor;

$ID_DETAIL	= !empty($dvd['ID']) ? $dvd['ID'] : '';

				 
$RIWAYAT_ALERGI= !empty($dvd['RIWAYAT_ALERGI']) ? $dvd['RIWAYAT_ALERGI'] : @$rdata['RIWAYAT_ALERGI'];	
$PENGHENTIAN_TINDAKAN= !empty($dvd['PENGHENTIAN_TINDAKAN']) ? $dvd['PENGHENTIAN_TINDAKAN'] : @$rdata['PENGHENTIAN_TINDAKAN'];					 
$SARAN= !empty($dvd['SARAN']) ? $dvd['SARAN'] : @$rdata['SARAN'];	
$PLANCARE= !empty($dvd['PLANCARE']) ? $dvd['PLANCARE'] : @$rdata['PLANCARE'];			
$PENUNJANG_LAB= !empty($dvd['PENUNJANG_LAB']) ? $dvd['PENUNJANG_LAB'] : @$rdata['PENUNJANG_LAB'];				
$PENUNJANG_RADIOLOGI= !empty($dvd['PENUNJANG_RADIOLOGI']) ? $dvd['PENUNJANG_RADIOLOGI'] : @$rdata['PENUNJANG_RADIOLOGI'];				
$PENUNJANG_ECG= !empty($dvd['PENUNJANG_ECG']) ? $dvd['PENUNJANG_ECG'] : @$rdata['PENUNJANG_ECG'];		
$PENUNJANG_LAIN= !empty($dvd['PENUNJANG_LAIN']) ? $dvd['PENUNJANG_LAIN'] : @$rdata['PENUNJANG_LAIN'];		
$MASALAH_MEDIS= !empty($dvd['MASALAH_MEDIS']) ? $dvd['MASALAH_MEDIS'] : @$rdata['MASALAH_MEDIS'];					
$STATUS_LOKALIS= !empty($dvd['STATUS_LOKALIS']) ? $dvd['STATUS_LOKALIS'] : @$rdata['STATUS_LOKALIS'];		 
				 
$_arrvar_dokter = ['GCS',
'TEKANAN_DARAH',
'SPO2',
'TINGGI_BADAN',
'BERAT_BADAN',
'IMT',
'NADI',
'SUHU',
'PERNAFASAN'];
foreach ( $_arrvar_dokter as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;		

$_arrvar_dokter = [
'KONDISI_NUTRISI',
'KESADARAN',
'GCS',
'KEBUTUHAN_PELAYANAN','DPJP_RANAP','SPESIALIS_IGD'];		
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
$MASALAH_KEPERAWATAN = !empty($dvd['MASALAH_KEPERAWATAN']) ? $dvd['MASALAH_KEPERAWATAN'] : @$rdata['MASALAH_KEPERAWATAN'];
$_arrvar_dokter = ['KUADRAN_1','KUADRAN_2','KUADRAN_3','KUADRAN_4','KUADRAN_5','KUADRAN_6','KUADRAN_7','KUADRAN_8','KUADRAN_9'];
foreach ( $_arrvar_dokter as $val) :  
		${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:@$rdata[''.$val.''];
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
 <? } ?>
<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
<?php
	if (@$dvd['KODE_RM']=='' OR @$rdata2['KODE_RM']==$koderm) {
		
		$url_print = 'print_asperawat_gd_lanjutan';
	}	 else {
		$url_print = 'print_asbidan_gd_lanjutan';
		
	}	

?>												 
<a href="<?=base_url()?>igd/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>
	<a href="<?=base_url()?>cetak/print_resep_obat?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&khash=<?=$khash?>&print=ok" target="_blank"><?=btn_print_small('btneresep','Cetak E-Resep')?></a> 
<a href="<?=base_url()?>cetak/suratkontrol?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank"> <?=btn_print_small('btnsurat_kontrol','Cetak Surat Kontrol')?></a>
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
     <form method="post" name="myform" id="myform" action="<?=base_url()?>igd/save_asmedis_gd_lanjutan">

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
 
    include (APPPATH."Views/igd/forms/fasmedis_gd_lanjutan.php");
    include (APPPATH."Views/rajal/forms/inc.button_save_asmedis.php");
  ?>
   
 </form>
      
</div>               
           
            </div>
        </div> 
    </section>
</div>
    <?=$this->include('tpl/footer_popup')?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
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
	


<?php if ($jam_mulai=='') {	?>        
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
		/*var zone = moment.tz(time, 'YYYY/MM/DD HH:mm:ss ZZ','Asia/Jakarta');
		 var b = moment.tz("May 12th 2014 8PM", "MMM Do YYYY hA", "America/Toronto");
		*/
	 var cur_time = toTimeZone(time,'Asia/Jakarta');

$('button.mulai').hide(); 

	 <?php if ($jam_mulai=='') { ?>
	 $("#start_daftar").val(cur_time);
	 $("#txttgl_periksa").val('<?=$tanggal_diag?>');
	 <?php } else { ?>
	 $("#start_daftar").val('<?=$jam_mulai?>');
		$("#txttgl_periksa").val('<?=$tanggal_diag?>');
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
        <?php if ($total_rows==0) { ?> 
		    $('button.mulai').show();
        $('form#myform').hide().slideUp('fast');
		    <? } ?>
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

	
<?php include (APPPATH."Views/rajal/forms/inc.script_asmedis_default.php"); ?>
<?php include (APPPATH."Views/rajal/forms/inc.script_btn_hasil.php"); ?>
<?php
// if (@$ID_DETAIL=='') {
//    echo '$(\'textarea\').val(\'\');';
// }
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
</body>
</html>