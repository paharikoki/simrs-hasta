<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mok;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mok = new Mok();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/kamaroperasi/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD OK RANAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); $koderm = 'RM-44h'; ?> 
						 <h5 class="pt-3 border-bottom">Asemen Medis Pra Sedasi (<?=$koderm?>)</h5>
             <?php
             $diag_qry = $this->mok->qasmedis_prasedasi($idxdaftar,$idxpasien); 
             foreach ($diag_qry->getResultArray() as $dvd);
              $total_rows = $diag_qry->getNumRows(); 
              $id	= !empty($dvd['ID']) ? $dvd['ID'] : '';
              $tanggal_diag	= !empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : datenow();
              $DOKTER_AN  = (!empty($dvd['DOKTER_AN']) OR @$dvd['DOKTER_AN']!='')?@$dvd['DOKTER_AN']:'';
              $DIAGNOSA  = (!empty($dvd['DIAGNOSA']) OR @$dvd['DIAGNOSA']!='')?@$dvd['DIAGNOSA']:'';
              $NAMA_PROSEDUR  = (!empty($dvd['NAMA_PROSEDUR']) OR @$dvd['NAMA_PROSEDUR']!='')?@$dvd['NAMA_PROSEDUR']:'';
              $ASAL_MASUK = (!empty($dvd['ASAL_MASUK']) OR @$dvd['ASAL_MASUK']!='')?@$dvd['ASAL_MASUK']:'';
              $KELUHAN_UTAMA = !empty($dvd['KELUHAN_UTAMA']) ? $dvd['KELUHAN_UTAMA'] : '';
              $RIWAYAT_PENYAKIT = !empty($dvd['RIWAYAT_PENYAKIT_DAHULU']) ? $dvd['RIWAYAT_PENYAKIT_DAHULU'] : '';
              $RIWAYAT_PENGOBATAN = !empty($dvd['RIWAYAT_PENGOBATAN']) ? $dvd['RIWAYAT_PENGOBATAN'] : '';
              $_arrvar_dokter = ['RIWAYAT_ALERGI','REAKSI_TIMBUL',
              'TEKANAN_DARAH',
              'TEKANAN_DARAH_DIASTOLE',
              'SPO2',
              'TINGGI_BADAN',
              'BERAT_BADAN',
              'IMT',
              'NADI',
              'NADI_NOTE',									 
              'SUHU',
              'PERNAFASAN','NYERI',
              'SKALA_NYERI',
              'SKOR_NYERI',
              'PEMICU_NYERI',
              'MENJALAR_NYERI',
              'KUALITAS_NYERI',
              'FAKTOR_NYERI',
              'FREKUENSI_NYERI',
              'LAMA_NYERI',
              'LOKASI_NYERI',
              'SKOR_ASA'];
              foreach ( $_arrvar_dokter as $val) :  
                      ${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:@$rdata[''.$val.''];
              endforeach;	
              $_arrvar_dokter = ['MEROKOK',
                'INFORMASI_PEMBIUSAN',
                'NEUROLOGI',
                'RESP_DISEASE',
                'FOLLOW_UP',
                'CARDIO','MASALAH_PERDARAHAN'];		
                foreach ( $_arrvar_dokter as $val) :  
                        ${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
                endforeach;

              $_arrvar_dokter = [
              'PEMERIKSAAN_PENUNJANG',
              'PENUNJANG_RADIOLOGI',
              'PENUNJANG_ECG',
              'LAIN_LAIN',
              'CATATAN_KHUSUS'];		
              foreach ( $_arrvar_dokter as $val) :  
                      ${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
              endforeach;

              $CREATED_BY = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : '';
              $CREATED_DATE = !empty($dvd['CREATED_DATE']) ? $dvd['CREATED_DATE'] : '';
             ?>
				<div class="text-right pb-1">
	<?php
 if ($total_rows  > 0 ) { ?>
<div align="right">
<a href="<?=base_url()?>kamaroperasi/print_asmedis_prasedasi?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen ini')?> </a>
</div>
<br>
<?php } 

?>
    
</div>		
     <form name="myform1" id="myform1" method="post" action="<?=base_url('kamaroperasi/save_asmedis_prasedasi')?>"> 
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
          <?=hidden_('txtID',$id)?>
					<?=hidden_('txtidkamar',$idkamar)?>
          <?=hidden_('txtnott',@$nott)?>
					<?=hidden_('txtjenis_layanan', '4')?>
					<?=hidden_('txtkelas',$kelas)?>	
			 		<?=hidden_('txtkode_rm',$koderm)?> 
           <?=hidden_('txtida',$ida)?> 
		
        <?php include (APPPATH."Views/okrajal/forms/fasmedis_prasedasi.php"); ?> 
							<div class=" p-2 sticky-save-button">
        <?php
          $button = btn_submit_small();
          if ( session()->get('idprofesi') == '4'
            OR session()->get('idprofesi') == '6' ) {
            echo $button;
          } else {
            echo '';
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
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>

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
  $('#myform1').validate({
ignore: [],
debug : false,
rules: {
        txtkeluhan_utama: { 
          required: function(){CKEDITOR.instances.txtkeluhan_utama.updateElement();}
        },
	 			txtriwayat_penyakit: { 
          required: function(){CKEDITOR.instances.txtriwayat_penyakit.updateElement();}
        },
				txtriwayat_obat: { 
          required: function(){CKEDITOR.instances.txtriwayat_obat.updateElement();}
        }
				
},
messages : {
txtkeluhan_utama: { required: "Harus Diisi"},
txtriwayat_penyakit: { required: "Harus Diisi"},
txtriwayat_obat: { required: "Harus Diisi"}
},
errorPlacement: function(error, element) 
{
    if (element.attr("name")=="txtkeluhan_utama" && element.attr("name")=="txtriwayat_penyakit" && element.attr("name")=="txtriwayat_obat") 
    {
        error.insertBefore("textarea.ckeditor");
    } else {
      error.insertAfter(element);
    }
	if ( element.prop( "type" ) == "checkbox" || element.prop( "type" ) == "radio") {
      error.insertAfter( element.closest( ".form-group" ) );
    } else {
        error.insertAfter( element );
    }
}
})
  $( "#txttgl_asesmen" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

$("#txtbb, #txttb").on('input',function() {
    
    var weight = parseInt($('#txtbb').val(), 10);
    var height = parseInt($('#txttb').val(), 10);
    var bmi = weight / (height / 100 * height / 100);
	
    $('#txtimt').val(isNaN(bmi) ? '' : (bmi).toFixed(2));
});
/* s: nyeri */
<?php if (@$NYERI==1) { ?>
$('div#adanyeri').show();	
$('table#nyeri_cpot').show();		
<?php }  else {
?>
$('div#adanyeri').hide();
$('table#nyeri_cpot').hide();			
<?php } ?>
$('input:radio[name=selnyeri]').on('change',function(event){
 	event.preventDefault();
 	var val = $('input:radio[name=selnyeri]:checked'); 
     if (val.val()==1) {
     	$('div#adanyeri').show();
			$('table#nyeri_cpot').show();		
     	$('#selskor_nyeri,#selskala_nyeri').addClass('required');
	   } else {
     	$('div#adanyeri').hide();
     	$('#selskor_nyeri').removeClass('required').val('');
		  $('#selskala_nyeri').removeClass('required').removeAttr('checked');
			 $('table#nyeri_cpot').hide();	
     }

 }); 
/* e: nyeri */	

<?php
/* s: validate for checkbox with Lain-lain */
$_arrcek_lain = array("#txtselresp"=>"selresp","#txtselcardio"=>"selcardio","#txtselperdarahan"=>"selperdarahan","#txtselasal_masuk"=>"selasal_masuk");
foreach ($_arrcek_lain as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>[value="Lain-lain"]').change(function() {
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