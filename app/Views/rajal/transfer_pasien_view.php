<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->db = db_connect();
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/rajal/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT JALAN</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
						 <h5 class="pt-3 border-bottom">Transfer Pasien</h5>
             <?php
					
          $sql2 = "SELECT *
           FROM t_transfer_internal
           WHERE  IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."' and JENIS_LAYANAN='3' and STATUSID='1'";
     
     $qry2 =$this->db->query($sql2);
     $total_row = $qry2->getNumRows();
     foreach ($qry2->getResultArray() as $rdata2);
     
     $sql1 = $this->mrajal->asmedis_for_sharing_data($idxpasien,$idxdaftar);
     foreach ($sql1->getResultArray() as $dvd);							
                 
     $IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
     $TGL_TRANSFER = !empty($rdata2['TGL_TRANSFER']) ? $rdata2['TGL_TRANSFER'] : datenow();
     $TGL_TERIMA = !empty($rdata2['TGL_TERIMA']) ? $rdata2['TGL_TERIMA'] : datenow();
     $ALASAN_TRANSFER= !empty($rdata2['ALASAN_TRANSFER']) ? $rdata2['ALASAN_TRANSFER'] : '';
     
     $CREATED_BY	= !empty($rdata2['CREATED_BY']) ? $rdata2['CREATED_BY'] : '';
     $namakamar = $rpx[0]['namaklinik'];						
     $IDRUANG_ASAL= !empty($rdata2['IDRUANG_ASAL']) ? $rdata2['IDRUANG_ASAL'] : $idkamar;
     $NOTT_ASAL= !empty($rdata2['NOTT_ASAL']) ? $rdata2['NOTT_ASAL'] : '';
     $KELAS_RAWAT_ASAL= !empty($rdata2['KELAS_RAWAT_ASAL']) ? $rdata2['KELAS_RAWAT_ASAL'] : $kelas;
                 
     $IDRUANG_TUJUAN= !empty($rdata2['IDRUANG_TUJUAN']) ? $rdata2['IDRUANG_TUJUAN'] : '';
     if ($IDRUANG_TUJUAN!='') {
       $qkamar = $this->mapp->qkamarkelas($IDRUANG_TUJUAN);
       $rkamar = $qkamar->getResultArray();
       $namakamar_tujuan = $rkamar[0]['NAMA'];
     }	else {					
       $namakamar_tujuan ='';
     }
     $NOTT_TUJUAN= !empty($rdata2['NOTT_TUJUAN']) ? $rdata2['NOTT_TUJUAN'] : '';
     $KELAS_RAWAT_TUJUAN= !empty($rdata2['KELAS_RAWAT_TUJUAN']) ? $rdata2['KELAS_RAWAT_TUJUAN'] : '';
       
     $RIWAYAT_PENYAKIT = !empty($rdata2['RIWAYAT_PENYAKIT']) ? $rdata2['RIWAYAT_PENYAKIT'] : @$dvd['RIWAYAT_PENYAKIT'];
     $KELUHAN_UTAMA = !empty($rdata2['KELUHAN_UTAMA']) ? $rdata2['KELUHAN_UTAMA'] : @$dvd['KELUHAN_UTAMA'];
     $RIWAYAT_ALERGI= (!empty($rdata2['RIWAYAT_ALERGI']) OR @$rdata2['RIWAYAT_ALERGI']!='') ? $rdata2['RIWAYAT_ALERGI'] : @$dvd['RIWAYAT_ALERGI'];
                 
     $GCS = !empty($rdata2['GCS']) ? $rdata2['GCS'] : @$dvd['GCS'];
     $TENSI= (!empty($rdata2['TENSI']) OR @$rdata2['TENSI']!='') ? $rdata2['TENSI'] : @$dvd['TEKANAN_DARAH'];
     $TENSI_DIASTOLE= !empty($rdata2['TENSI_DIASTOLE']) ? $rdata2['TENSI_DIASTOLE'] : @$dvd['TEKANAN_DARAH_DIASTOLE'];								
     $NADI= !empty($rdata2['NADI']) ? $rdata2['NADI'] : @$dvd['NADI'];
     $NADI_NOTE= !empty($rdata2['NADI_NOTE']) ? $rdata2['NADI_NOTE'] : @$dvd['NADI_NOTE'];
                        
     $SUHU= !empty($rdata2['SUHU']) ? $rdata2['SUHU'] : @$dvd['SUHU'];
     $PERNAFASAN= !empty($rdata2['PERNAFASAN']) ? $rdata2['PERNAFASAN'] : @$dvd['PERNAFASAN'];
     $SPO2= !empty($rdata2['SPO2']) ? $rdata2['SPO2'] : @$dvd['SPO2'];												 
     $NYERI= !empty($rdata2['NYERI']) ? $rdata2['NYERI'] : '';
     if (@$dvd['ICD_10DOK']!='') {
       $nama_icd = $this->mapp->get_icd10(@$dvd['ICD_10DOK']);
     } else {
       $nama_icd = '';
     }
     $ICD_10DOK= !empty($rdata2['ICD_10DOK']) ? $rdata2['ICD_10DOK'] : $nama_icd;					
     $KDDOKTER_PJ	= !empty($rdata2['KDDOKTER_PJ']) ? $rdata2['KDDOKTER_PJ'] : @$dvd['DPJP'];	
     $PETUGAS_PEMINDAH = !empty($rdata2['PETUGAS_PEMINDAH']) ? $rdata2['PETUGAS_PEMINDAH'] :  session()->get('idp');			
                 
     $pemeriksaan_penunjang = @$dvd['PENUNJANG_LAB'].'<br>'.@$dvd['PENUNJANG_RADIOLOGI'].'<br>'.@$dvd['PENUNJANG_ECG'];						
     $PEMERIKSAAN_PENUNJANG= !empty($rdata2['PEMERIKSAAN_PENUNJANG']) ? $rdata2['PEMERIKSAAN_PENUNJANG'] : $pemeriksaan_penunjang;		
     $BAK = !empty($rdata2['BAK']) ? $rdata2['BAK'] : '1';		
     $BAB= !empty($rdata2['BAB']) ? $rdata2['BAB'] : '1';		
     $MOBILISASI= !empty($rdata2['MOBILISASI']) ? $rdata2['MOBILISASI'] : '1';			
     $MAKAN = !empty($rdata2['MAKAN']) ? $rdata2['MAKAN'] : '1';								
                 
     $_arrvar_perawat = array('ALASAN_MASUK',
     'TERAPI_OBAT',
     'INJEKSI',
     'KATEGORI_TRANSFER',
     'TGL_TERIMA',
     'KDDOKTER_PENGIRIM',
     'PETUGAS_PENDAMPING',
     'JENIS_LAYANAN',
     'PETUGAS_PENERIMA',
     'KDDOKTER_RAWAT_BERSAMA_1',
     'KDDOKTER_RAWAT_BERSAMA_2',
     'PUPIL',
     'REFLEK_CAHAYA',
     'DIET',
     'PENGGUNAAN_ALAT',
     'PROSEDUR_MEDIS',
     'RENCANA_OPERASI',
     'TEMUAN_SIGNIFIKAN',
     'HASIL_PENUNJANG_MEDIS',
     'NADI_AFTER',
     'NADI_NOTE_AFTER',
     'TENSI_DIASTOLE_AFTER',														 
     'SUHU_AFTER',
     'TENSI_AFTER',
     'SPO2_AFTER',
     'PERNAFASAN_AFTER',
     'GCS_AFTER',
     'NYERI_AFTER',
     'PUPIL_AFTER',
     'REFLEK_CAHAYA_AFTER',
     'TENSI_DIASTOLE_AFTER',
     'INFUS','MAKAN','DRAIN','IVFD','O2','PERAWATAN_LAIN'												
     );
       foreach ( $_arrvar_perawat as $val) :  
          ${$val} = (!empty($rdata2[''.$val.'']) OR @$rdata2[''.$val.'']!='')?@$rdata2[''.$val.'']:'';
       endforeach;
       $PETUGAS_PENERIMA = (!empty($rdata2['PETUGAS_PENERIMA']) OR @$rdata2['PETUGAS_PENERIMA']!='')?@$rdata2['PETUGAS_PENERIMA']: session()->get('idp');
       $PENERIMA_FORMBY = (!empty($rdata2['PENERIMA_FORMBY']) OR @$rdata2['PENERIMA_FORMBY']!='')?@$rdata2['PENERIMA_FORMBY']:'';
       $PENERIMA_CREATED_DATE = (!empty($rdata2['PENERIMA_CREATED_DATE']) OR @$rdata2['PENERIMA_CREATED_DATE']!='')?@$rdata2['PENERIMA_CREATED_DATE']:'';
         
         if ($total_row > 0 ) {
         ?>
         <div class="text-right p-2 pr-2"><a href="<?=base_url()?>rawatjalan/print_transfer_rajal?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&idt=<?=$IDT?>&print=ok" target="_blank">
           <?=btn_print_small('btncetak','Cetak Form Transfer')?>
           </a> </div>
         <?php } ?>
     
        
         <?php //} ?>
         <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatjalan/save_transfer">
           <?=hidden_('txtidxdaftar',$idxdaftar)?>
           <?=hidden_('txtidxpasien',$idxpasien)?>
           <?=hidden_('baru',$this->request->getGet('baru'))?>
           <?=hidden_('txtID',$IDT)?>
           <?=hidden_('txtidkamar',$idkamar)?>
           <?=hidden_('txtjenis_layanan','3')?>
          
         <?php include (APPPATH."Views/rajal/forms/ftransfer_pasien.php"); ?> 	
         <div class="p-2 sticky-save-button">
              <?php if ($CREATED_BY=='' OR session()->get('idp')==$CREATED_BY) echo btn_submit(); ?>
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
  $('#myform').validate({
    	ignore: [],
		submitHandler: function(form) {
				let $btn = $('button#save, input#save');
				$btn.filter('button').html(
						'<i class="fa fa-spinner fa-spin"></i> Loading...'
				);
				$btn.filter('input').val('Loading...');
				$btn.prop('disabled', true);
				form.submit();
    }
  });

$( "#txttgl_transfer,#txttgl_terima" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

$(document).on('click', '#btnkamar_tujuan', function(event) {
	  var num = $(this).data('num');
	open_modal('Pilih Kamar Rawat Inap','<?=base_url()?>browse/pilih_kamar_ranap/'+num,'loading..');	
});

<?php
/* s: validate for checkbox with Lain-lain */
$_arrcek_lain = array("#txtselpenggunaan_alat"=>"selpenggunaan_alat","#txtselalasan_transfer"=>"selalasan_transfer");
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
$_arrcek_lain = array("#txtseldrain"=>"seldrain","#txtselivfd"=>"selivfd","#txtselo2"=>"selo2");
foreach ($_arrcek_lain as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>').change(function() {
      if ($(this).is(':checked')) {
        $('<?=$idtext?>').addClass('required');
      } else {
        $('<?=$idtext?>').removeClass('required');
      }
    });
<?php  
} ?>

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