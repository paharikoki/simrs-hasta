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
<?php include(APPPATH.'Views/gizi_ranap/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD GIZI RAWAT INAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr(653,$current); ?> 
					<?php
$koderm = 'RM-77b';
echo '<h5 class="pt-3 border-bottom">Asuhan Gizi Pasien Rawat Inap ('.$koderm.')</h5>';
$diag_qry = $this->mpenunjang->qasuhan_gizi($idxdaftar,'4');
   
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
'TINGGI_LUTUT',
'LABORATORIUM',
'TENSI',
'TENSI_DIASTOLE',
'SUHU',
'NADI',
'PERNAFASAN',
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
$DIAG_INTAKE_1 = (!empty($dvd['DIAG_INTAKE_1']) OR @$dvd['DIAG_INTAKE_1']!='') ? $dvd['DIAG_INTAKE_1'] : ''; 
$DIAG_INTAKE_2 = (!empty($dvd['DIAG_INTAKE_2']) OR @$dvd['DIAG_INTAKE_2']!='') ? $dvd['DIAG_INTAKE_2'] : '';
$DIAG_INTAKE_3 = (!empty($dvd['DIAG_INTAKE_3']) OR @$dvd['DIAG_INTAKE_3']!='') ? $dvd['DIAG_INTAKE_3'] : '';
$DIAG_KLINIK_1 = (!empty($dvd['DIAG_KLINIK_1']) OR @$dvd['DIAG_KLINIK_1']!='') ? $dvd['DIAG_KLINIK_1'] : '';
$DIAG_KLINIK_2 = (!empty($dvd['DIAG_KLINIK_2']) OR @$dvd['DIAG_KLINIK_2']!='') ? $dvd['DIAG_KLINIK_2'] : '';
$DIAG_KLINIK_3 = (!empty($dvd['DIAG_KLINIK_3']) OR @$dvd['DIAG_KLINIK_3']!='') ? $dvd['DIAG_KLINIK_3'] : '';
$DIAG_BEHAVIOUR_1 = (!empty($dvd['DIAG_BEHAVIOUR_1']) OR @$dvd['DIAG_BEHAVIOUR_1']!='') ? $dvd['DIAG_BEHAVIOUR_1'] : '';
$DIAG_BEHAVIOUR_2 = (!empty($dvd['DIAG_BEHAVIOUR_2']) OR @$dvd['DIAG_BEHAVIOUR_2']!='') ? $dvd['DIAG_BEHAVIOUR_2'] : '';
$DIAG_BEHAVIOUR_3 = (!empty($dvd['DIAG_BEHAVIOUR_3']) OR @$dvd['DIAG_BEHAVIOUR_3']!='') ? $dvd['DIAG_BEHAVIOUR_3'] : '';
$SOSIAL_EKONOMI_1 = (!empty($dvd['SOSIAL_EKONOMI_1']) OR @$dvd['SOSIAL_EKONOMI_1']!='') ? $dvd['SOSIAL_EKONOMI_1'] : '';
$SOSIAL_EKONOMI_2 = (!empty($dvd['SOSIAL_EKONOMI_2']) OR @$dvd['SOSIAL_EKONOMI_2']!='') ? $dvd['SOSIAL_EKONOMI_2'] : '';
$RENCANA_TINDAK_LANJUT = (!empty($dvd['RENCANA_TINDAK_LANJUT']) OR @$dvd['RENCANA_TINDAK_LANJUT']!='') ? $dvd['RENCANA_TINDAK_LANJUT'] : '';
$MONEV_1 = (!empty($dvd['MONEV_1']) OR @$dvd['MONEV_1']!='') ? $dvd['MONEV_1'] : '';
$_monev1 = explode("#",$MONEV_1);
$MONEV_2 = (!empty($dvd['MONEV_2']) OR @$dvd['MONEV_2']!='') ? $dvd['MONEV_2'] : '';
$_monev2 = explode("#",$MONEV_2);
$MONEV_3 = (!empty($dvd['MONEV_3']) OR @$dvd['MONEV_3']!='') ? $dvd['MONEV_3'] : '';
$_monev3 = explode("#",$MONEV_3);
$MONEV_4 = (!empty($dvd['MONEV_4']) OR @$dvd['MONEV_4']!='') ? $dvd['MONEV_4'] : '';
$_monev4 = explode("#",$MONEV_4);
$MONEV_5 = (!empty($dvd['MONEV_5']) OR @$dvd['MONEV_5']!='') ? $dvd['MONEV_5'] : '';
$_monev5 = explode("#",$MONEV_5);
$MONEV_6 = (!empty($dvd['MONEV_6']) OR @$dvd['MONEV_6']!='') ? $dvd['MONEV_6'] : '';
$_monev6 = explode("#",$MONEV_6);
$MONEV_LAIN = (!empty($dvd['MONEV_LAIN']) OR @$dvd['MONEV_LAIN']!='') ? $dvd['MONEV_LAIN'] : '';
$MONEV_LAIN_1 = (!empty($dvd['MONEV_LAIN_1']) OR @$dvd['MONEV_LAIN_1']!='') ? $dvd['MONEV_LAIN_1'] : '';
$_monevlain1 = explode("#",$MONEV_LAIN_1);

$ALERGI_MAKANAN = (!empty($dvd['ALERGI_MAKANAN']) OR @$dvd['ALERGI_MAKANAN']!='') ? $dvd['ALERGI_MAKANAN'] : '';
$PERKRIPSI_DIET = (!empty($dvd['PERKRIPSI_DIET']) OR @$dvd['PERKRIPSI_DIET']!='') ? $dvd['PERKRIPSI_DIET'] : '';
$RESIKO_MALNUTRISI = (!empty($dvd['RESIKO_MALNUTRISI']) OR @$dvd['RESIKO_MALNUTRISI']!='') ? $dvd['RESIKO_MALNUTRISI'] : '';
$KONDISI_UMUM = (!empty($dvd['KONDISI_UMUM']) OR @$dvd['KONDISI_UMUM']!='') ? $dvd['KONDISI_UMUM'] : '';


$PRINSIP_DIET_1 = (!empty($dvd['PRINSIP_DIET_1']) OR @$dvd['PRINSIP_DIET_1']!='') ? $dvd['PRINSIP_DIET_1'] : '';
$PRINSIP_DIET_2 = (!empty($dvd['PRINSIP_DIET_2']) OR @$dvd['PRINSIP_DIET_2']!='') ? $dvd['PRINSIP_DIET_2'] : '';
$PRINSIP_DIET_3 = (!empty($dvd['PRINSIP_DIET_3']) OR @$dvd['PRINSIP_DIET_3']!='') ? $dvd['PRINSIP_DIET_3'] : '';
$PRINSIP_DIET_4 = (!empty($dvd['PRINSIP_DIET_4']) OR @$dvd['PRINSIP_DIET_4']!='') ? $dvd['PRINSIP_DIET_4'] : '';
$PRINSIP_DIET_5 = (!empty($dvd['PRINSIP_DIET_5']) OR @$dvd['PRINSIP_DIET_5']!='') ? $dvd['PRINSIP_DIET_5'] : '';
$PRINSIP_DIET_6 = (!empty($dvd['PRINSIP_DIET_6']) OR @$dvd['PRINSIP_DIET_6']!='') ? $dvd['PRINSIP_DIET_6'] : '';
$PRINSIP_DIET_7 = (!empty($dvd['PRINSIP_DIET_7']) OR @$dvd['PRINSIP_DIET_7']!='') ? $dvd['PRINSIP_DIET_7'] : '';
$TERAPI_DIET_1 = (!empty($dvd['TERAPI_DIET_1']) OR @$dvd['TERAPI_DIET_1']!='') ? $dvd['TERAPI_DIET_1'] : '';
$TERAPI_DIET_2 = (!empty($dvd['TERAPI_DIET_2']) OR @$dvd['TERAPI_DIET_2']!='') ? $dvd['TERAPI_DIET_2'] : '';
$_terapi_diet2 = explode("#",$TERAPI_DIET_2);
$TERAPI_DIET_3 = (!empty($dvd['TERAPI_DIET_3']) OR @$dvd['TERAPI_DIET_3']!='') ? $dvd['TERAPI_DIET_3'] : '';
$_terapi_diet3 = explode("#",$TERAPI_DIET_3);
$TERAPI_DIET_4 = (!empty($dvd['TERAPI_DIET_4']) OR @$dvd['TERAPI_DIET_4']!='') ? $dvd['TERAPI_DIET_4'] : '';
$_terapi_diet4 = explode("#",$TERAPI_DIET_4);
$TERAPI_DIET_5 = (!empty($dvd['TERAPI_DIET_5']) OR @$dvd['TERAPI_DIET_5']!='') ? $dvd['TERAPI_DIET_5'] : '';
$TERAPI_DIET_6 = (!empty($dvd['TERAPI_DIET_6']) OR @$dvd['TERAPI_DIET_6']!='') ? $dvd['TERAPI_DIET_6'] : '';
$TERAPI_DIET_7 = (!empty($dvd['TERAPI_DIET_7']) OR @$dvd['TERAPI_DIET_7']!='') ? $dvd['TERAPI_DIET_7'] : '';
$PERUBAHAN_DIET = (!empty($dvd['PERUBAHAN_DIET']) OR @$dvd['PERUBAHAN_DIET']!='') ? $dvd['PERUBAHAN_DIET'] : '';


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
<a href="<?=base_url()?>giziranap/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asuhan Gizi')?> </a>
	</div>
<br>
<?php } 
?>
    
</div>						
     <form method="post" name="myform" id="myform" action="<?=base_url()?>giziranap/save_asuhan_gizi_ranap">
		<?=hidden_('txtidxdaftar',$idxdaftar)?>
		<?=hidden_('txtidxpasien',$idxpasien)?>
    <?=hidden_('txtida',$ida)?>
		<?=hidden_('txtidkamar',$idkamar)?>
		<?=hidden_('baru',$this->request->getGet('baru'))?>
		<?=hidden_('txtID', $ID)?>
		<?=hidden_('txtkode_rm',$koderm)?> 
		<?=hidden_('txtjenis_layanan','4')?> 
    <?php
      include (APPPATH."Views/gizi_ranap/forms/fasuhan_gizi_ranap.php");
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