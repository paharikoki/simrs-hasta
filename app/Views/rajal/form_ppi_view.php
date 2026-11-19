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
<?php include(APPPATH.'Views/rajal/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT JALAN</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 

<?php 
$jenis_layanan = 2;
$kode_rm = 'RM-15D';
echo  '<h5 class="pt-3 border-bottom">Form PPI ('.$kode_rm.')</h5>';
if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_ppi') {
$sql2 = "SELECT *
		  FROM t_ppi
		  WHERE ID='".$this->request->getGet('idt')."' limit 1";

$qry2 =$this->db->query($sql2);
	$judul = '<i class="fa fa-edit"></i> Edit Data';
				$collapse = '';
foreach ($qry2->getResultArray() as $rdata2); 
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$IDRUANG	= !empty($rdata2['IDRUANG']) ? $rdata2['IDRUANG'] : '';
$NOTT	= !empty($rdata2['NOTT']) ? $rdata2['NOTT'] : '';
$TANGGAL=$rdata2['TANGGAL'];
$PETUGAS_MEDIS= $rdata2['PETUGAS_MEDIS'];  
$TANGGAL_KELUAR = $rdata2['TANGGAL_KELUAR'];
$NO_ABOKAT = $rdata2['NO_ABOKAT'];
$SEBAB_KELUAR = $rdata2['SEBAB_KELUAR'];
$DIAGNOSA_AKHIR = $rdata2['DIAGNOSA_AKHIR'];
$FAKTOR_RESIKO = $rdata2['FAKTOR_RESIKO'];
$DOKTER_OP = $rdata2['DOKTER_OP'];
$PERAWAT_SCRUB = $rdata2['PERAWAT_SCRUB'];
$JENIS_OP = $rdata2['JENIS_OP'];
$TIPE_OP = $rdata2['TIPE_OP'];
$LAMA_OP = $rdata2['LAMA_OP'];
$ASA_SKOR = $rdata2['ASA_SKOR'];
$RISK_SKOR = $rdata2['RISK_SKOR'];
$CATETER_PERIFER = $rdata2['CATETER_PERIFER'];
$_CATETER_PERIFER = explode('#', $CATETER_PERIFER);
$CATETER_PERIFER_1 = date_empty_1970($_CATETER_PERIFER[0]);
$CATETER_PERIFER_2 = date_empty_1970($_CATETER_PERIFER[1]);

$CATETER_SENTRAL = $rdata2['CATETER_SENTRAL'];
$_CATETER_SENTRAL = explode('#', $CATETER_SENTRAL);
$CATETER_SENTRAL_1 = date_empty_1970($_CATETER_SENTRAL[0]);
$CATETER_SENTRAL_2 = date_empty_1970($_CATETER_SENTRAL[1]);

$CATETER_URINE = $rdata2['CATETER_URINE'];
$_CATETER_URINE = explode('#', $CATETER_URINE);
$CATETER_URINE_1 = date_empty_1970($_CATETER_URINE[0]);
$CATETER_URINE_2 = date_empty_1970($_CATETER_URINE[1]);

$VENTILASI_MEKANIK = $rdata2['VENTILASI_MEKANIK'];
$_VENTILASI_MEKANIK = explode('#', $VENTILASI_MEKANIK);
$VENTILASI_MEKANIK_1 = date_empty_1970($_VENTILASI_MEKANIK[0]);
$VENTILASI_MEKANIK_2 = date_empty_1970($_VENTILASI_MEKANIK[1]);

$ANTIBIOTIKA = $rdata2['ANTIBIOTIKA'];
$PROFILAKSIS = $rdata2['PROFILAKSIS'];
$JENIS_OBAT = $rdata2['JENIS_OBAT'];
$BAKTEREMIA = $rdata2['BAKTEREMIA'];
$VAP = $rdata2['VAP'];
$INFEKSI_KEMIH = $rdata2['INFEKSI_KEMIH'];
$INFEKSI_LUKA_OP = $rdata2['INFEKSI_LUKA_OP'];
$DEKUBITUS = $rdata2['DEKUBITUS'];
$PLENITIS = $rdata2['PLENITIS'];

$CREATED_BY= $rdata2['CREATED_BY'];

 
 }  else {
	$judul = '<i class="fa fa-plus"></i> Tulis Data';
	$collapse = 'collapsed-card';
	$TANGGAL=datenow();
	$IDT = $CREATED_BY = '';
	$IDRUANG=@$idkamar; $NOTT=@$nott;
	$TANGGAL_KELUAR = datenow();
	$ASA_SKOR = $RISK_SKOR= '';
 
 }
	?>
								<section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
     
    </div>
    <div class="card-body">
      <form method="post" name="form_ppi" id="form_ppi" action="<?=base_url()?>rawatjalan/save_form_ppi">
	        <?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar',$IDRUANG)?>
					<?=hidden_('txtjenis_layanan', $jenis_layanan)?>
					<?=hidden_('txtID', @$IDT)?>		
					<?=hidden_('txtnott',@$NOTT)?> 
          <?=hidden_('baru',@$this->request->getGet('baru'))?>
				
        <?php include (APPPATH."Views/ranap/forms/fppi.php"); ?> 
        <div class="pt-2 pb-2">
        <?php $button = btn_submit_small(); 
          
          echo $button;
          ?>
        </div>

      </form>
			
			<br>
						
		</div>
</section>	

<p>&nbsp;</p>
<h5>Data PPI</h5>
<?php
$qh = $this->db->query("select a.* from t_ppi a 
where a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID=1  ORDER BY a.TANGGAL DESC,a.ID DESC");
?>

<table width="100%" class="table table-bordered table-hover table-responsive" id="data">
  
  <thead class="bg-teal">
    <tr>
     <th width="3%">No</th>
      <th width="7%">Tgl Input</th>
      <th>Ruang/Nott</th>
      <th width="15%">Jenis Operasi</th>
      <th width="15%">Nama Antibiotika</th>
      <th>Bakteremia/Sepsis</th>
      <th>VAP</th>
      <th>Inf. Saluran Kemih</th>
      <th>Inf. Luka Operasi</th>
      <th>Dekubitus</th>
      <th>Phlebitis</th>
      <th width="10%">Pemeriksa</th>
    </tr>
    </thead>
    <tbody>
    <?
	$i =1;
	foreach ($qh->getResultArray() as $rh) :
	
	?>
    <tr>
      <td><?=$i?></td>
      <td><?=$rh['TANGGAL']?></td>
       
       <td><?php
       if ($rh['JENIS_RAWAT']=='4') {
        $qk = $this->mapp->qkamarkelas($rh['IDRUANG']);
        $rk = $qk->getRowArray();
        echo $rk['NAMA'].' / '.$rh['NOTT'];
       } else {
        $qk = $this->mapp->qpoly($rh['IDRUANG']);
        $rk = $qk->getRowArray();
        echo $rk['NAMA'];
       }
       ?></td>
      <td><?php $array_item = array('App' => '1', 'Hernia' => '2', 'CABG' => '3'); echo extract_checkbox_val($rh['JENIS_OP'],$array_item); ?></td>
      <td><?php 
      if ($rh['ANTIBIOTIKA']!='') :
           $array_item = [ '1' => 'Tidak Ada', '2' => 'Ada' ];
       echo 'Antibiotika : '.extract_radio_text($rh['ANTIBIOTIKA'], $array_item);
      endif;
      if ($rh['PROFILAKSIS']!='') :
        echo '<br>Profilaksis/Pengobatan : '.$rh['PROFILAKSIS'];
      endif;
      if ($rh['JENIS_OBAT']!='') :
       echo '<br>Jenis Obat :'.$rh['JENIS_OBAT'];
      endif;
      ?></td>
      <td><?=$rh['BAKTEREMIA']?></td>
      <td><?=$rh['VAP']?></td>
      <td><?=$rh['INFEKSI_KEMIH']?></td>
      <td><?=$rh['INFEKSI_LUKA_OP']?></td>
			<td><?=$rh['DEKUBITUS']?></td>
			<td><?=$rh['PLENITIS']?></td>
     
  
    
       <td><?=$this->simrs->get_nama_karyawan($rh['CREATED_BY'])?>
       
	   <?php
	   if (session()->get('idp')==$rh['CREATED_BY']) :
	   ?>
       <a href="<?=base_url()?>rawatjalan/form_ppi?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=<?=$this->request->getGet('baru')?>&mod=edit_ppi&idt=<?=$rh['ID']?>" title="Edit Data" class="btn btn-xs btn-info"><i class="fa fa-edit"></i></a> 
       <a href="#" title="Hapus Data" class="btn btn-xs btn-danger" id="hapus_data" kode="<?=$rh['ID']?>"><i class="fa fa-times" ></i></a> 
       <? endif; ?>
      <a href="<?=base_url()?>cetak/print_ppi?idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>&idt=<?=$rh['ID']?>&print=ok" title="Print Data" class="btn btn-xs btn-default" id="print_data" target="_blank"><i class="fa fa-print" ></i> </a>
      </td>
    </tr>
   <? $i++; endforeach; ?>
  </tbody>
</table>
            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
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

  $('#form_ppi').validate();
	
	 /*$("#txtresp,#txtspo2,#txtbp,#txtbp1,#txthr").select2();*/
	
$( "#txttglkeluar,#txttgl" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-7:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

$( "#txtintra_vena_cateter_perifer_1" ).datetimepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txtintra_vena_cateter_perifer_2" ).datepicker( "option", "minDate", selectedDate );
}
});
$( "#txtintra_vena_cateter_perifer_2" ).datetimepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txtintra_vena_cateter_perifer_1" ).datepicker( "option", "maxDate", selectedDate );
}
});

$( "#txtintra_vena_cateter_sentral_1" ).datetimepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txtintra_vena_cateter_sentral_2" ).datepicker( "option", "minDate", selectedDate );
}
});
$( "#txtintra_vena_cateter_sentral_2" ).datetimepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txtintra_vena_cateter_sentral_1" ).datepicker( "option", "maxDate", selectedDate );
}
});

$( "#txtkateter_urine_1" ).datetimepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txtkateter_urine_2" ).datepicker( "option", "minDate", selectedDate );
}
});
$( "#txtkateter_urine_2" ).datetimepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txtkateter_urine_1" ).datepicker( "option", "maxDate", selectedDate );
}
});

$( "#txtventilasi_mekanik_1" ).datetimepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txtventilasi_mekanik_2" ).datepicker( "option", "minDate", selectedDate );
}
});
$( "#txtventilasi_mekanik_2" ).datetimepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#ttxtventilasi_mekanik_1" ).datepicker( "option", "maxDate", selectedDate );
}
});
	
$('#data tbody').on('click', '#hapus_data', function () {
	 if(confirm('Apakah Mau Menghapus data ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url('rawatjalan/del_form_ppi')?>',{kode:kode},function(data){
		window.location="<?=base_url('rawatjalan/form_ppi?idx='.$this->request->getGet('idx').'&idp='.$this->request->getGet('idp').'&baru='.$this->request->getGet('baru').'')?>";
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