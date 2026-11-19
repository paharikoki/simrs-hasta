<?php 
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$router = service('router');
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
    <h5 class="pt-3 border-bottom">Ringkasan Pulang (RM-19) - Diisi DPJP ketika pasien akan pulang</h5>
<?php
 $diag_sql = "SELECT *
		  FROM t_resumemedis_ranap 
		  WHERE IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."' and STATUSID=1 order by ID DESC limit 1";
$diag_qry =$this->db->query($diag_sql);
foreach ($diag_qry->getResultArray() as $dvd);

$qdata = $this->mranap->asmedis_ranap_for_sharing_data($idxpasien,$idxdaftar);
foreach ($qdata->getResultArray() as $rdata);


$cekrow =$diag_qry->getNumRows();
$ID_RESUME = !empty($dvd['ID']) ? $dvd['ID'] : '';
$TGL_KRS = (!empty($dvd['TGL_KRS']) && $dvd['TGL_KRS']!='0000-00-00 00:00:00')? $dvd['TGL_KRS'] : '';
$INDIKASI_DIRAWAT= !empty($dvd['INDIKASI_DIRAWAT']) ? $dvd['INDIKASI_DIRAWAT'] : @$rdata['KELUHAN_UTAMA'].'<br>'.@$rdata['RIWAYAT_PENYAKIT'];	
$IS_PERSALINAN= !empty($dvd['IS_PERSALINAN']) ? $dvd['IS_PERSALINAN'] : '';
$PEMERIKSAAN_FISIK= !empty($dvd['PEMERIKSAAN_FISIK']) ? $dvd['PEMERIKSAAN_FISIK'] : @$rdata['STATUS_LOKALIS'];	
$KDPOLY= !empty($dvd['KDPOLY']) ? $dvd['KDPOLY'] : '';
$TGL_KONTROL= (!empty($dvd['TGL_KONTROL']) && $dvd['TGL_KONTROL']!='0000-00-00') ? $dvd['TGL_KONTROL'] : '';	
$KDDOKTER_PJ= (!empty($dvd['KDDOKTER_PJ']) OR @$dvd['KDDOKTER_PJ']!='') ? @$dvd['KDDOKTER_PJ'] : session()->get('idp');	
$KDDOKTER_RUANGAN= (!empty($dvd['KDDOKTER_RUANGAN']) OR @$dvd['KDDOKTER_RUANGAN']!='') ? @$dvd['KDDOKTER_RUANGAN'] : '';	
$KDDOKTER_RUANGAN1= (!empty($dvd['KDDOKTER_RUANGAN1']) OR @$dvd['KDDOKTER_RUANGAN1']!='') ? @$dvd['KDDOKTER_RUANGAN1'] : '';	
$JENIS_KASUS= (!empty($dvd['JENIS_KASUS']) OR @$dvd['JENIS_KASUS']!='') ? $dvd['JENIS_KASUS'] : @$rdata['JENIS_KASUS'];	
$IDRESEP	= !empty($dvd['IDRESEP']) ? $dvd['IDRESEP'] : '';
$IDRESEP_RACIKAN	= !empty($dvd['IDRESEP_RACIKAN']) ? $dvd['IDRESEP_RACIKAN'] : '';

$icd_code1= !empty($dvd['ICD_CODE1']) ? $dvd['ICD_CODE1'] : @$rdata['ICD_10DOK'];	
$diagnosa_medis1 = !empty($dvd['DIAGNOSA_MEDIS']) ? $dvd['DIAGNOSA_MEDIS'] : @$rdata['DIAGNOSA_MEDIS'];
for ($a=2;$a<=10;$a++) {
 ${"icd_code".$a}= !empty($dvd['ICD_CODE'.$a.'']) ? $dvd['ICD_CODE'.$a.''] : @$rdata['ICD_10DOK'.$a.''];
 ${"diagnosa_medis".$a}= !empty($dvd['DIAGNOSA_MEDIS'.$a.'']) ? $dvd['DIAGNOSA_MEDIS'.$a.''] : @$rdata['DIAGNOSA_MEDIS'.$a.''];
}

$icdcm_code1 = !empty($dvd['ICD_91']) ? $dvd['ICD_91'] : @$rdata['ICD_9DOK'];
$nama_icd91 = !empty($dvd['NAMA_ICD9']) ? $dvd['NAMA_ICD9'] :  @$rdata['NAMA_ICD9'];
for ($j=2;$j<=10;$j++) :
${"icdcm_code".$j} = !empty($dvd['ICD_9'.$j.'']) ? $dvd['ICD_9'.$j.''] : @$rdata['ICD_9DOK'.$j.''];
${"nama_icd9".$j} = !empty($dvd['NAMA_ICD9'.$j.'']) ? $dvd['NAMA_ICD9'.$j.''] : @$rdata['NAMA_ICD9'.$j.''];
endfor;

$KESADARAN_UMUM= !empty($dvd['KESADARAN_UMUM']) ? $dvd['KESADARAN_UMUM'] : '';	
$SKOR_NYERI= !empty($dvd['SKOR_NYERI']) ? $dvd['SKOR_NYERI'] : '';	
$TENSI= !empty($dvd['TENSI']) ? $dvd['TENSI'] : '';	
$TENSI_DIASTOLE= !empty($dvd['TENSI_DIASTOLE']) ? $dvd['TENSI_DIASTOLE'] : '';	
$NADI= !empty($dvd['NADI']) ? $dvd['NADI'] : '';	
$NADI_NOTE= !empty($dvd['NADI_NOTE']) ? $dvd['NADI_NOTE'] : '';	
$PERNAFASAN	= !empty($dvd['PERNAFASAN']) ? $dvd['PERNAFASAN'] : '';
$SUHU= !empty($dvd['SUHU']) ? $dvd['SUHU'] : '';	
$PENUNJANG_LAIN= !empty($dvd['PENUNJANG_LAIN']) ? $dvd['PENUNJANG_LAIN'] : '';	

$INSTRUKSI_TINDAK_LANJUT = !empty($dvd['INSTRUKSI_TINDAK_LANJUT']) ? $dvd['INSTRUKSI_TINDAK_LANJUT'] : '';
$CATATAN = !empty($dvd['CATATAN']) ? $dvd['CATATAN'] : '';
$OBAT_PULANG = !empty($dvd['OBAT_PULANG']) ? $dvd['OBAT_PULANG'] : '';
$ANJURAN_PULANG	= !empty($dvd['ANJURAN_PULANG']) ? $dvd['ANJURAN_PULANG'] : '';
$TGL_KONTROL= (!empty($dvd['TGL_KONTROL']) && $dvd['TGL_KONTROL']!='0000-00-00') ? dateformatindo($dvd['TGL_KONTROL'],6) : '';	
$KDPOLY	= !empty($dvd['KDPOLY']) ? $dvd['KDPOLY'] : '';
$TGL_KONTROL_2= (!empty($dvd['TGL_KONTROL_2']) && $dvd['TGL_KONTROL_2']!='0000-00-00') ? $dvd['TGL_KONTROL_2'] : '';	
$KDPOLY_2	= !empty($dvd['KDPOLY_2']) ? $dvd['KDPOLY_2'] : '';

$CARA_KELUAR	= !empty($dvd['CARA_KELUAR']) ? $dvd['CARA_KELUAR'] : '';
$NAMA_RS	= !empty($dvd['NAMA_RS']) ? $dvd['NAMA_RS'] : '';
$JAM_MULAI	= !empty($dvd['JAM_MULAI']) ? $dvd['JAM_MULAI'] : '';
$JAM_SELESAI= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';	
$CREATED_DATE= !empty($dvd['CREATED_DATE']) ? $dvd['CREATED_DATE'] : '';	
$CREATED_BY= !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : '';	
$MOD_DATE= !empty($dvd['MOD_DATE']) ? $dvd['MOD_DATE'] : '';	
$MOD_BY= !empty($dvd['MOD_BY']) ? $dvd['MOD_BY'] : '';	




?>		
<?php if ($cekrow > 0 ) :
echo '<div class="text-right pb-2"><a href="'.base_url().'cetak/print_ringkasan_pulang?ida='.$ida.'&print=ok" target="_blank">
<button type="button" class="btn btn-default btn-sm"><i class="fa fa-print"></i> Print Ringkasan Pulang</button></a> &nbsp; &nbsp;</div>
';
echo '<div class="p-2 text-bold callout callout-warning">Diisi pada tgl : '.$CREATED_DATE.', oleh : '.$this->simrs->get_nama_karyawan($CREATED_BY).'';
if ($MOD_BY!=='') { echo ', diupdate pada tgl : '.$MOD_DATE.', oleh : '.$this->simrs->get_nama_karyawan($MOD_BY);
}
echo '</div>';
endif;
?>

     <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatinap/save_ringkasan_pulang">
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar',$idkamar)?>
					<?=hidden_('txtjenis_layanan', '4')?>
					<?=hidden_('txtidt', $ID_RESUME)?>		
					<?=hidden_('txtkelas',@$kelas)?>	
          <?=hidden_('txtnott',$nott)?> 
          <?=hidden_('txtida',$ida)?>
          <?= hidden_('txtnorawat',@$norawat) ?>
        <?= hidden_('txtnomr',@$nomr) ?>
	<?php
  include (APPPATH."Views/ranap/forms/fringkasan_pulang.php");

  if (session()->get('idprofesi')==4) {
		echo '<div class="p-2 sticky-save-button">'.btn_submit_small().'</div>';
	}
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
    <link rel="stylesheet" href="<?=PLUGIN_URL?>bs-multiselect/css/bootstrap-multiselect.css" type="text/css">
    <script type="text/javascript" src="<?=PLUGIN_URL?>bs-multiselect/js/bootstrap-multiselect.js" ></script>
    <?php include (APPPATH."Views/rajal/forms/inc.as_script_new.php"); ?>	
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


	
    $( "#txttgl_masuk,#txttgl_keluar,#txtwaktu_kelahiran,#txtwaktu_ambil_shk" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-10:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

$( "#txttgl_kontrol,#txttgl_kontrol2" ).datepicker({
changeMonth: true,
changeYear: true,
yearRange: "-1:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

$("#myform").validate({
  ignore: [],
rules: {

    "txtindikasi_dirawat": {
        required: function(){CKEDITOR.instances.txtindikasi_dirawat.updateElement();}
    }
	
},
messages : {
"txtindikasi_dirawat": { required: "Harus Diisi"}
},
errorPlacement: function(error, element) {

							if (element.attr("name")=="txtindikasi_dirawat")
							{
												
									error.insertBefore("textarea.ckeditor");
							}

							else {
									error.insertAfter(element);
							}
							
				}
}); 
/* s: icd 10 default */
var cache = {}; 
<?php
for ($i=1;$i<=10;$i++) :
?>
$("input#txticd10_<?=$i?>").autocomplete({
minLength: 3,
delay: 300,
source: function( request, response ) {

var term = request.term;
if ( term in cache ) {
response( cache[ term ] );
return;
}
$.getJSON( "<?=base_url()?>ajaxload/autocomplete_icd10_full_1", request, function( data, status, xhr ) {
cache[ term ] = data;
response( data );
 
});
},
select: function(event, ui) {
      $('input#txticd10_<?=$i?>').val(ui.item.value);
      $('input#txticd10_kode_<?=$i?>').val(ui.item.idnya);
 },
  
 close: function( event, ui ) {
    $(this).data().term = null;
 } 

});
<?php endfor; ?>
/* e: icd 10 default */
/* s: icd 9 default */
var cache1 = {}; 
<?php for ($i=1;$i<=10;$i++) : ?>
$("input#txticd9_<?=$i?>").autocomplete({
minLength: 2,
delay: 300,
source: function( request, response ) {

var term = request.term;
if ( term in cache1 ) {
response( cache1[ term ] );
return;
}
$.getJSON( "<?=base_url()?>ajaxload/autocomplete_icd9_full", request, function( data, status, xhr ) {
cache1[ term ] = data;
response( data );
 
});
},
  

select: function(event, ui) {
    
      $('input#txticd9_<?=$i?>').val(ui.item.value);
      $('input#txticd9_kode_<?=$i?>').val(ui.item.idnya);
              return false;
  }

});
<?php endfor; ?>
/* e: icd 9 default */

$('#selobat').multiselect({
            includeSelectAllOption: true,
            enableCaseInsensitiveFiltering: true,
			 enableClickableOptGroups: true,
			filterPlaceholder: 'Cari...'
        });
	<?php if ($ID_RESUME!='') { ?>

	var data = '<?=$IDRESEP?>';
        var valArr = data.split(",");
        var i = 0, size = valArr.length;
        for (i; i < size; i++) {
            $('#selobat').multiselect('select', valArr[i]);
       }
	<?php } ?>   
			
 $('#selobat1').multiselect({
            includeSelectAllOption: true,
            enableCaseInsensitiveFiltering: true,
			 enableClickableOptGroups: true,
			filterPlaceholder: 'Cari...'
        });
	<?php if ($ID_RESUME!='') { ?>

	var data = '<?=$IDRESEP_RACIKAN?>';
        var valArr = data.split(",");
        var i = 0, size = valArr.length;
        for (i; i < size; i++) {
            $('#selobat1').multiselect('select', valArr[i]);
       }
	<?php } ?>   
	
<?php if ($CARA_KELUAR==4) { ?>
	$("#nama_rs").show();

<?php } else { ?>
$("#nama_rs").hide();
<?php } ?>
$("#selkeluar").on("change", function() {
	var selkeluar = $("#selkeluar").val();
	if (selkeluar=='4') {
		$("input#txtrs").addClass('required');
		$("#nama_rs").show();
	} else {
		$("#nama_rs").hide();
		$("input#txtrs").val('').removeClass('required');
		
	}
});			
$('input#txticd10_1').on('blur',function() {
  if ($(this).val().trim() != '') {
    $('input#txticd10_kode_1').addClass('required').focus();
  } else {
	$('input#txticd10_kode_1').attr("readonly", false); 
    $('input#txticd10_kode_1').removeClass('required').val('');
	$('input#txticd10_kode_1').attr("readonly", true); 
  }
});		

$('input#txticd9_1').on('blur',function() {
  if ($(this).val().trim() != '') {
    $('input#txticd9_kode_1').addClass('required').focus();
  } else {
	$('input#txticd9_kode_1').attr("readonly", false); 
    $('input#txticd9_kode_1').removeClass('required').val('');
	$('input#txticd9_kode_1').attr("readonly", true); 
  }
});	

$('a#hasil_lab').on('click',function() {
  popUp('<?=base_url()?>browse/hasillab/<?=$idxdaftar?>/<?=$idxpasien?>');
})
	
$('a#hasil_pasito').on('click',function() {
  popUp('<?=base_url()?>browse/hasilpa_sito/<?=$idxdaftar?>/<?=$idxpasien?>');
})	
	
$('a#hasil_pahisto').on('click',function() {
  popUp('<?=base_url()?>browse/hasilpa_histo/<?=$idxdaftar?>/<?=$idxpasien?>');
})	

$('a#hasil_pa').on('click',function() {
  popUp('<?=base_url()?>browse/hasilpa/<?=$idxdaftar?>/<?=$idxpasien?>');
})	


$('a#hasil_rad').on('click',function() {
  popUp('<?=base_url()?>browse/hasilrad/<?=$idxdaftar?>/<?=$idxpasien?>');
})



    // Tampilkan/sembunyikan form persalinan saat halaman pertama kali dibuka
    <?php if ($IS_PERSALINAN == 1): ?>
        $('#cekpersalinan').prop('checked', true);
    <?php else: ?>
        $('#cekpersalinan').prop('checked', false);
    <?php endif; ?>

    // Fungsi untuk mengatur tampilan persalinan
    function togglePersalinan() {
        if ($('#cekpersalinan').is(':checked')) {
            $('#tbl_obsgyn').show();

            $('#txtusia_kehamilan').addClass('required').focus();
            $('#selcara_kelahiran').addClass('required');
            $('#txtwaktu_kelahiran').addClass('required');
            $('#selkondisi').addClass('required');
        } else {
            $('#tbl_obsgyn').hide();

            $('#txtusia_kehamilan').removeClass('required').val('');
            $('#selcara_kelahiran').removeClass('required').val('');
            $('#txtwaktu_kelahiran').removeClass('required');
            $('#selkondisi').removeClass('required').val('');
            $('#sellokasi_ambil').removeClass('required').val('');
            $('#seltidak_ambil').removeClass('required').val('');
        }
    }

    // Fungsi untuk mengatur tampilan SHK
    function toggleSHK() {
        var nilai = $('#selshk_ambil').val();

        if (nilai === 'ya' || nilai === '') {
            $('#ya_ambil').show();
            $('#tidak_ambil').hide();

            /*$('#sellokasi_ambil').addClass('required');*/
            $('#seltidak_ambil').removeClass('required').val('');
        } else {
            $('#ya_ambil').hide();
            $('#tidak_ambil').show();
            $('#seltidak_ambil').addClass('required');
            $('#sellokasi_ambil').removeClass('required').val('');
        }
    }

    // Jalankan saat halaman pertama kali dibuka
    togglePersalinan();
    toggleSHK();

    // Event ketika checkbox persalinan berubah
    $('#cekpersalinan').on('change', function () {
        togglePersalinan();
    });

    // Event ketika pilihan SHK berubah
    $('#selshk_ambil').on('change', function () {
        toggleSHK();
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