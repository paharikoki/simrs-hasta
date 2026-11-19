<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mpenunjang = new Mpenunjang();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/gizi/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD GIZI</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr(354,$current); ?> 
					<?php
$koderm = 'RM-77a';
echo '<h5 class="pt-3 border-bottom">Asuhan Gizi ('.$koderm.')</h5>';
$diag_qry = $this->mpenunjang->qasuhan_gizi($idxdaftar,'3');
foreach ($diag_qry->getResultArray() as $dvd);
$total_rows = $diag_qry->getNumRows();						

$ID	= !empty($dvd['ID']) ? $dvd['ID'] : '';
$kasus_bl	= !empty($dvd['KASUS_BL']) ? $dvd['KASUS_BL'] : '';
$KELUHAN_UTAMA = !empty($dvd['KELUHAN_UTAMA']) ? $dvd['KELUHAN_UTAMA'] : '';
$RIWAYAT_PENYAKIT = !empty($dvd['RIWAYAT_PENYAKIT']) ? $dvd['RIWAYAT_PENYAKIT'] : '';
$RIWAYAT_PENGOBATAN = !empty($dvd['RIWAYAT_PENGOBATAN']) ? $dvd['RIWAYAT_PENGOBATAN'] : '';
$RIWAYAT_ALERGI = !empty($dvd['RIWAYAT_ALERGI']) ? $dvd['RIWAYAT_ALERGI'] : '0';						
$KDDOKTER = !empty($dvd['KDDOKTER']) ? $dvd['KDDOKTER'] : '';					
$_arrvar_gizi=['DIAGNOSA',
'BB',
'TB',
'IMT',
'BBI',
'LLA',
'BBU',
'TBU',
'BB_TB',
'STATUS_GIZI',
'LABORATORIUM',
'TENSI',
'TENSI_DIASTOLE',
'SUHU',
'MASALAH_SALURAN_CERNA',
'POLA_MAKAN',
'KONSUMSI_HEWANI',
'KONSUMSI_NABATI',
'KONSUMSI_SAYUR',
'KONSUMSI_BUAH',
'KONSUMSI_MAKANAN_POKOK',
'KONSUMSI_CAMILAN',
'CARA_PEMASAKAN',
'FOOD_SUPLEMEN',
'FOOD_ADDITIVE',
'ALERGI',
'KEBIASAAN_OLAHRAGA',
'LAIN_LAIN',
'SOSIAL_EKONOMI',
'DIAGNOSIS_GIZI',
'TUJUAN_DIET',
'PRINSIP_DIET',
'RENCANA_TERAPI',
'MATERI_KONSULTASI'];
foreach ( $_arrvar_gizi as $val) :  
  ${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;
$JAWABAN_1=!empty($dvd['JAWABAN_1']) ? $dvd['JAWABAN_1'] : '1';
$JAWABAN_2=!empty($dvd['JAWABAN_2']) ? $dvd['JAWABAN_2'] : '1';
$JAWABAN_3=!empty($dvd['JAWABAN_3']) ? $dvd['JAWABAN_3'] : '1';
$JAWABAN_4=!empty($dvd['JAWABAN_4']) ? $dvd['JAWABAN_4'] : '1';
$JAWABAN_5=!empty($dvd['JAWABAN_5']) ? $dvd['JAWABAN_5'] : '1';
$tanggal_diag =!empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : curdate();
$jam_mulai	= !empty($dvd['JAM_MULAI']) ?  date('Y-m-d H:i:s',strtotime($dvd['JAM_MULAI']))  : datenow();
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';
//tindak lanjut
$CREATED_BY = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : session()->get('idp');				
$sel1=$sel2='';
?>						

<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
<?php
	
		$url_print = 'print_asuhan_gizi';
										 
?>												 
<a href="<?=base_url()?>gizi/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asuhan Gizi')?> </a>
	</div>
<br>
<?php } 
// echo session()->get('levelid');
?>
    
</div>						
     <form method="post" name="myform" id="myform" action="<?=base_url()?>gizi/save_asuhan_gizi_rajal">
		<?=hidden_('txtidxdaftar',$idxdaftar)?>
		<?=hidden_('txtidxpasien',$idxpasien)?>
		<?=hidden_('txtidkamar',$idkamar)?>
		<?=hidden_('baru',$this->request->getGet('baru'))?>
		<?=hidden_('txtID', $ID)?>
		<?=hidden_('txtkode_rm',$koderm)?> 
		<?=hidden_('txtjenis_layanan','3')?> 
    <?php
      include (APPPATH."Views/gizi/forms/fasuhan_gizi.php");
    ?>
    <div class="text-left p-2 sticky-save-button">
		 <?php
		  if ($total_rows > 0 ) {
          if (session()->get('idprofesi')!='9' && session()->get('levelid')!='1') {
            echo '';
          }
          else  if (trim($dvd['CREATED_BY'])!='0' && $dvd['CREATED_BY']==session()->get('idp') ) {
            echo btn_submit();
          }
          else  if (session()->get('levelid')=='1') {
            echo btn_submit();
          }  
          else  if (trim($dvd['CREATED_BY'])!='0' && $dvd['CREATED_BY']!=session()->get('idp')) {
            echo '';
          }  
            
      } else if ($total_rows==0 ) {
          if (session()->get('idprofesi')=='9' OR session()->get('levelid')=='1') { 
            echo btn_submit();
          } else {
            echo '';
          }
			}
		 ?>
		 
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
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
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

 $( "#txttgl_periksa" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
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
      }
	
},
messages : {

"txtkeluhan_utama": { required: "Harus Diisi"},
"txtriwayat_penyakit": { required: "Harus Diisi"},
"txtriwayat_obat": { required: "Harus Diisi"}
},
errorPlacement: function(error, element) {

							if (element.attr("name")=="txtkeluhan_utama" && element.attr("name")=="txtriwayat_penyakit" && element.attr("name")=="txtriwayat_obat")
							{
												
									error.insertBefore("textarea.ckeditor");
							}

							else {
									error.insertAfter(element);
							}
				}
} );	
	

<?php
/* s: validate for radio  with text */
$_arrcek_ya = array("#txtkonsumsi_hewani"=>"selkonsumsi_hewani","#txtkonsumsi_nabati"=>"selkonsumsi_nabati","#txtkonsumsi_sayur"=>"selkonsumsi_sayur","#txtkonsumsi_buah"=>"selkonsumsi_buah","#txtkonsumsi_makanan_pokok"=>"selkonsumsi_makanan_pokok");
foreach ($_arrcek_ya as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>').on('click',function(){
var val = $('input#<?=$kelasnya?>:checked');
if (val.val()=='Lainnya') {
    $('<?=$idtext?>').addClass('required');
    } else {
    $('<?=$idtext?>').removeClass('required');
    }
});
<?php  
} ?>		
/* e : radio with text */		
	
<?php
/* s: validate for checkbox with Lain-lain */
$_arrcek_lain = array("#txtselmasalah_cerna"=>'selmasalah_cerna',"#txtselmasalah_ekonomi2"=>'selmasalah_ekonomi2',"#txtselintake_1"=>'selintake_1',
"#txtselintake_2"=>'selintake_2',"#txtselintake_3"=>'selintake_3',"#txtselklinik_1"=>'selklinik_1',"#txtselklinik_2"=>'selklinik_2',"#txtselklinik_3"=>'selklinik_3',
"#txtselbehaviour_1"=>'selbehaviour_1',"#txtselbehaviour_2"=>'selbehaviour_2',"#txtselbehaviour_3"=>'selbehaviour_3',"#txtseltujuan_diet"=>'seltujuan_diet',
"#txtseltindak_lanjut"=>'seltindak_lanjut',"#txtselkonsultasi"=>'selkonsultasi');
foreach ($_arrcek_lain as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>[value="Lain-lain"]').on('change',function() {
      if ($(this).is(':checked')) {
        $('<?=$idtext?>').addClass('required');
      } else {
        $('<?=$idtext?>').removeClass('required');
      }
    });
<?php  
} ?>	
 /* e: validate for checkbox with Lain-lain */	
	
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