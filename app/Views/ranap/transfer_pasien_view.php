<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->db = db_connect();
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
						 <h5 class="pt-3 border-bottom">Transfer Pasien Antar Kamar</h5>
             <?php 
      		
          if ($this->request->getGet('mod') && ($this->request->getGet('mod')=='edit_transfer' OR $this->request->getGet('mod')=='edit_transfer_ranap')) {
                $sql2 = "SELECT *
                      FROM t_transfer_internal
                      WHERE ID='".$this->request->getGet('idt')."' limit 1";
                
                $qry2 =$this->db->query($sql2);
                $total_row = $qry2->getNumRows();
                foreach ($qry2->getResultArray() as $rdata2); 
                $IDT	= $rdata2['ID'];
                $TGL_TRANSFER = $rdata2['TGL_TRANSFER'];
                $TGL_TERIMA = $rdata2['TGL_TERIMA'];
                $ALASAN_TRANSFER= $rdata2['ALASAN_TRANSFER'];
                
                $CREATED_BY	= $rdata2['CREATED_BY'];
                            
                $IDRUANG_ASAL= $rdata2['IDRUANG_ASAL'];
                  if ($IDRUANG_ASAL!='') {
                    $qkamar = $this->mapp->qkamarkelas(@$IDRUANG_ASAL);
                    $rkamar = $qkamar->getResultArray();
                    $namakamar_asal = $rkamar[0]['NAMA'];
                  }	else {					
                    $namakamar_asal ='';
                  }
                $NOTT_ASAL= $rdata2['NOTT_ASAL'];
                $KELAS_RAWAT_ASAL= $rdata2['KELAS_RAWAT_ASAL'];
                            
                $IDRUANG_TUJUAN= $rdata2['IDRUANG_TUJUAN'];
                  if ($IDRUANG_TUJUAN!='') {
                    $qkamar = $this->mapp->qkamarkelas(@$IDRUANG_TUJUAN);
                    $rkamar = $qkamar->getResultArray();
                    $namakamar_tujuan = $rkamar[0]['NAMA'];
                  }	else {					
                    $namakamar_tujuan ='';
                  }
                $NOTT_TUJUAN= $rdata2['NOTT_TUJUAN'];
                $KELAS_RAWAT_TUJUAN= $rdata2['KELAS_RAWAT_TUJUAN'];
                  
                $RIWAYAT_PENYAKIT = $rdata2['RIWAYAT_PENYAKIT'];
                $KELUHAN_UTAMA = $rdata2['KELUHAN_UTAMA'];
                $RIWAYAT_ALERGI= $rdata2['RIWAYAT_ALERGI'];
                            
                $GCS = $rdata2['GCS'];
                $TENSI= $rdata2['TENSI'];
                $TENSI_DIASTOLE= $rdata2['TENSI_DIASTOLE'];								
                $NADI= $rdata2['NADI'];
                $NADI_NOTE= $rdata2['NADI_NOTE'];
                                   
                $SUHU= $rdata2['SUHU'];
                $PERNAFASAN= $rdata2['PERNAFASAN'];
                $SPO2= $rdata2['SPO2'];												 
                $NYERI= $rdata2['NYERI'];
                
                $ICD_10DOK= $rdata2['ICD_10DOK'];					
                $KDDOKTER_PJ	= $rdata2['KDDOKTER_PJ'];	
                $PETUGAS_PEMINDAH =  $rdata2['PETUGAS_PEMINDAH'];			
                            
                         
                $PEMERIKSAAN_PENUNJANG= $rdata2['PEMERIKSAAN_PENUNJANG'];		
                $BAK = $rdata2['BAK'];		
                $BAB= $rdata2['BAB'];		
                $MOBILISASI= $rdata2['MOBILISASI'];			
                $MAKAN = $rdata2['MAKAN'];								
                            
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
                'TENSI_DIASTOLE',
                'TENSI_DIASTOLE_AFTER',
                'INFUS','MAKAN','DRAIN','IVFD','O2','PERAWATAN_LAIN'												
                );
                  foreach ( $_arrvar_perawat as $val) :  
                     ${$val} =  @$rdata2[''.$val.''];
                  endforeach;
                  $PETUGAS_PENERIMA = $rdata2['PETUGAS_PENERIMA'];
                  $PENERIMA_FORMBY = $rdata2['PENERIMA_FORMBY'];
                  $PENERIMA_CREATED_DATE = $rdata2['PENERIMA_CREATED_DATE'];
                
                    
          }  else {
                  $total_row = 0;
                  $sql1 = $this->mrajal->asmedis_for_sharing_data(@$idxpasien,@$idxdaftar);
                  foreach ($sql1->getResultArray() as $dvd);
                  $IDT = '';
                  $TGL_TRANSFER = datenow();
                  $TGL_TERIMA = datenow();
                  $ALASAN_TRANSFER=  '';
                  $CREATED_BY	= '';
                  $namakamar = $namakamar;						
                  $IDRUANG_ASAL= $idkamar;
                  $NOTT_ASAL= $nott;
                  $KELAS_RAWAT_ASAL= $kelas;
                  $IDRUANG_TUJUAN= $namakamar_tujuan = '';				
                  $NOTT_TUJUAN=  '';
                  $KELAS_RAWAT_TUJUAN= '';
                  $RIWAYAT_PENYAKIT = @$dvd['RIWAYAT_PENYAKIT'];
                  $KELUHAN_UTAMA =  @$dvd['KELUHAN_UTAMA'];
                  $RIWAYAT_ALERGI=  @$dvd['RIWAYAT_ALERGI'];
                  $GCS =  @$dvd['GCS'];
                  $TENSI=  @$dvd['TEKANAN_DARAH'];
                  $TENSI_DIASTOLE= @$dvd['TEKANAN_DARAH_DIASTOLE'];								
                  $NADI=  @$dvd['NADI'];
                  $NADI_NOTE= @$dvd['NADI_NOTE'];
                  $SUHU= @$dvd['SUHU'];
                  $PERNAFASAN= @$dvd['PERNAFASAN'];
                  $SPO2= @$dvd['SPO2'];												 
                  $NYERI= '';
                  if (@$dvd['ICD_10DOK']!='') {
                    $nama_icd = $this->mapp->get_icd10(@$dvd['ICD_10DOK']);
                  } else {
                    $nama_icd = '';
                  }
                  $ICD_10DOK= $nama_icd;					
                  $KDDOKTER_PJ	=  @$dvd['DPJP'];	
                  $PETUGAS_PEMINDAH =  session()->get('idp');			
                  $pemeriksaan_penunjang = @$dvd['PENUNJANG_LAB'].'<br>'.@$dvd['PENUNJANG_RADIOLOGI'].'<br>'.@$dvd['PENUNJANG_ECG'];						
                  $PEMERIKSAAN_PENUNJANG= $pemeriksaan_penunjang;		
                  $BAK = '1';		
                  $BAB= '1';		
                  $MOBILISASI=  '1';			
                  $MAKAN = '1';								
                              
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
                  'TENSI_DIASTOLE',
                  'TENSI_DIASTOLE_AFTER',
                  'INFUS','MAKAN','DRAIN','IVFD','O2','PERAWATAN_LAIN'												
                  );
                    foreach ( $_arrvar_perawat as $val) :  
                       ${$val} = '';
                    endforeach;
                    $PETUGAS_PENERIMA = session()->get('idp');
                    $PENERIMA_FORMBY = '';
                    $PENERIMA_CREATED_DATE = '';
                  
          }
                
                if ($this->request->getGet('mod') && ($this->request->getGet('mod')=='edit_transfer' OR $this->request->getGet('mod')=='edit_transfer_ranap')) {
                  $judul = '<i class="fa fa-edit"></i> Edit Transfer Pasien';
                          $collapse = '';
                 } else {
                  $judul = '<i class="fa fa-plus"></i> Tulis Transfer Pasien';
                        $collapse = 'collapsed-card';
                 }
                 
      ?>
      	<section id="adddata" class="content pt-2">
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
     
    </div>
    <div class="card-body">
         <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatinap/save_transfer_ranap">
           <?=hidden_('txtidxdaftar',$idxdaftar)?>
           <?=hidden_('txtidxpasien',$idxpasien)?>
           <?=hidden_('txtida',$ida)?>
           <?=hidden_('txtID',$IDT)?>
           <?=hidden_('txtidkamar',$idkamar)?>
           <?=hidden_('txtnott',$nott)?>
           <?=hidden_('txtnorawat',$norawat)?>
           <?=hidden_('txtjenis_layanan','4')?>
           <?=hidden_('txtkelompok_pasien',$idkelompok_pasien)?>
           
<?php
  echo hidden_('txtkdcarabayar',@$idcarabayar);	
  echo hidden_('txtnokartu',@$nokartu);	
$qhis = $this->db->query("select max(ID) idhis from t_history_ranap where ID_ADMISSION='".$ida."' and STATUSID=1 limit 1");
$rhis = $qhis->getResultArray();
$idhis = @$rhis[0]['idhis'];

$qbill = $this->db->query("select max(IDXBILL) idxbill from t_billing_detail where IDHISRANAP='".$idhis."' limit 1");
$rbill = $qbill->getResultArray();
$idxbill = @$rbill[0]['idxbill'];
		   
echo hidden_('txtidhis',@$idhis);	
echo hidden_('txtidxbill',@$idxbill);	
?>
          
         <?php include (APPPATH."Views/ranap/forms/ftransfer_pasien.php"); ?> 	
         <div class="p-2 sticky-save-button">
              <?php if ($CREATED_BY=='' OR session()->get('idp')==$CREATED_BY) echo btn_submit(); ?>
           </div>
         </form>

         </div>
			</div>
		</section>	
    <p>&nbsp;</p>
    <!-- s:list transfer px -->

<?php
$i =1;
$qt = $this->db->query("SELECT *
		  FROM t_transfer_internal
		  WHERE IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."' and JENIS_LAYANAN='4' and STATUSID='1' order by ID DESC");
		  
if ($qt->getNumRows() > 0 ) {
?>
<h5> Data Transfer Pasien Dalam RS </h5>
<table class="table table-bordered table-striped" id="data">
 <thead>
<tr class="bg-gradient-lightblue">
    <th width="3%">No</th>
    <th width="5%">Tanggal Transfer</th>
    <th width="10%">Dari</th>
    <th width="10%">Ke</th>
    <th>Alasan Transfer</th>
    <th width="10%">Dokter PJ</th>
    <th width="10%">Petugas</th>
    <th width="10%">&nbsp;</th>
</tr>
</thead>
<tbody>
<? foreach ($qt->getResultArray() as $rt) : ?>
<tr valign="top">
 
      <td><?=$i?></td>
      <td>
       <?php if ($rt['TGL_TRANSFER']!='0000-00-00 00:00:00' AND $rt['TGL_TRANSFER']!='') {
   echo dateformatindo($rt['TGL_TRANSFER'],92); }
   else {
	echo '<strong>Belum Diisi</strong>';   
   }
    ?>
	  </td>
     <td><?php
     $qkamar = $this->mapp->qkamarkelas(@$rt['IDRUANG_ASAL']);
	  $rkamar = $qkamar->getResultArray();
	  $namakamar =  @$rkamar[0]['NAMA'];
	 echo $namakamar.' / '. $rt['NOTT_ASAL'];?></td>
     <td>
	 <?
     $qkamar = $this->mapp->qkamarkelas(@$rt['IDRUANG_TUJUAN']);
	  $rkamar = $qkamar->getResultArray();
	  $namakamar =  @$rkamar[0]['NAMA'];
	 echo $namakamar.' / '. $rt['NOTT_TUJUAN'];?>
	 </td>
     <td><?php $array_item = ['Indikasi Medis'=>'1','Permintaan Pasien/keluarga'=>'2','Penyesuaian Kelas'=>'3'];
     echo extract_checkbox_val($rt['ALASAN_TRANSFER'],$array_item); ?></td>
     <td>
	  <?php
      echo $this->simrs->get_nama_karyawan($rt['KDDOKTER_PJ']);
	  ?>
	</td>
      <td><?=$this->simrs->get_nama_karyawan($rt['PETUGAS_PEMINDAH'])?></td>
       <td><a href="<?=base_url()?>rawatinap/print_transfer?idt=<?=$rt['ID']?>&idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>&print=ok" class="btn btn-sm btn-default" target="_blank"><i class="fa fa-print"></i></a> 
      
       <a href="<?=base_url('rawatinap/transfer_pasien?ida='.$this->request->getGet('ida').'&mod=edit_transfer_ranap&idt='.$rt['ID'].'')?>" title="Edit Data" class="btn btn-sm btn-info"><i class="fa fa-edit" ></i></a> 
     <?php 
		 if (session()->get('idp')!=$rt['CREATED_BY']) :
	   ?>
       <a href="#" title="Form Penerima" class="btn btn-sm btn-primary" onClick="popUp('<?=base_url()?>browse/terima_transfer_rajalranap?idt=<?=$rt['ID']?>');"><i class="fas fa-check" ></i></a> 
        <?php 
		
        endif;
		$days1 = datediff_getday($rt['TGL_TRANSFER'], datenow());
		if ($i==1) :
		if ($days1 <= 1)  {
       echo '<a href="#" class="btn btn-sm btn-danger" id="btndel" kode="'.$rt['ID'].'" khash="'.$_GET['ida'].'" title="Batal Transfer"><i class="fa fa-times"></i></a>';
		} endif;
		 ?>
       </td>
</tr>
<?php  $i++; endforeach; ?>
</tbody>

</table>
<?php } ?>
<!-- e:list transfer px -->   
    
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

$('#data tbody').on('click', '#btndel', function () {
	 if(confirm('Apakah Mau Menghapus data ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url('rawatinap/del_transfer_pasien')?>',{kode:kode},function(data){
		window.location="<?=base_url('rawatinap/transfer_pasien?ida='.$this->request->getGet('ida').'')?>";
		});
	 } 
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