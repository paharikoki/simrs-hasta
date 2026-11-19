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
<?php include(APPPATH.'Views/ranap/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT INAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
    <h5 class="pt-3 border-bottom">Pemeriksaan TTV Neonatus (NEWS)</h5>
<?php 

if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_ttv') {
$sql2 = "SELECT *
		  FROM t_pemeriksaan_ttv
		  WHERE ID='".$this->request->getGet('idt')."' limit 1";

$qry2 =$this->db->query($sql2);
	$judul = '<i class="fa fa-edit"></i> Edit Data';
				$collapse = '';
foreach ($qry2->getResultArray() as $rdata2); 
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$IDRUANG	= !empty($rdata2['IDRUANG']) ? $rdata2['IDRUANG'] : '';
$NOTT	= !empty($rdata2['NOTT']) ? $rdata2['NOTT'] : '';
$EWS_1	= !empty($rdata2['RESP_RATE']) ? $rdata2['RESP_RATE'] : '';
$EWS_2	= !empty($rdata2['SPO2']) ? $rdata2['SPO2'] : '';
$EWS_3	= (!empty($rdata2['INSPIRED_O2']) OR $rdata2['INSPIRED_O2']!='') ? $rdata2['INSPIRED_O2'] : '';
$EWS_4	= !empty($rdata2['TEMPERATUR']) ? $rdata2['TEMPERATUR'] : '';
$EWS_5	= !empty($rdata2['BLOOD_PRESSURE']) ? $rdata2['BLOOD_PRESSURE'] : '';
$EWS_6 = !empty($rdata2['HEART_RATE']) ? $rdata2['HEART_RATE'] : '';
$EWS_7	= (!empty($rdata2['KESADARAN']) OR $rdata2['KESADARAN']!='') ? $rdata2['KESADARAN'] : '';

$EWS_9 = (!empty($rdata2['KAPILLA_REFFIL']) OR $rdata2['KAPILLA_REFFIL']!='') ? $rdata2['KAPILLA_REFFIL'] :  '';
$EWS_SKOR = !empty($rdata2['TOTAL_SCORE']) ? $rdata2['TOTAL_SCORE'] : '';
$PUPIL	= !empty($rdata2['PUPIL']) ? $rdata2['PUPIL'] : '';  
$PUPIL	= !empty($rdata2['PUPIL']) ? $rdata2['PUPIL'] : '';  
$ALAT_INFASIF = !empty($rdata2['ALAT_INFASIF']) ? $rdata2['ALAT_INFASIF'] : '';  
$CREATED_BY= $rdata2['CREATED_BY'];
$TGL_INPUT=$rdata2['TANGGAL'];
  

 
 }  else {
	$judul = '<i class="fa fa-plus"></i> Tulis Data';
	$collapse = 'collapsed-card';
	$TGL_INPUT=date('Y-m-d H:i:s');
	$IDT = $CREATED_BY = '';
	$IDRUANG=@$idkamar; $NOTT=@$nott;
	$EWS_1 = $EWS_2 =  $EWS_3 = $EWS_4 = $EWS_5 = $EWS_6 = $EWS_7 = $EWS_8 = $EWS_9 = '';
	$TOTAL_SCORE = $PUPIL = $ALAT_INFASIF = '';
 }
	?>
								<section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
     
    </div>
    <div class="card-body">
           <form method="post" name="form_ttv" id="form_ttv" action="<?=base_url()?>rawatinap/save_ttv_neonatus">
	<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar',$idkamar)?>
					<?=hidden_('txtjenis_layanan', '4')?>
					<?=hidden_('txtID', $IDT)?>		
					<?=hidden_('txtkelas',$kelas)?>	
					<?=hidden_('txtnott',$nott)?> 
					<?=hidden_('txtida',$ida)?>
 <?php include (APPPATH."Views/ranap/forms/fttv_neonatus.php"); ?> 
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
<h5>Data Pemeriksaan TTV Neonatus</h5>
<?php
$qh = $this->db->query("select a.*,b.NAMA nama_ruang from t_pemeriksaan_ttv a 
left join m_ruang b on a.IDRUANG=b.ID
where a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID=1  AND a.NEONATAL='1' ORDER BY a.TANGGAL DESC");
?>
 <div align="right"><a href="<?=base_url()?>rawatinap/grafik_ttv?ida=<?=$ida?>" title="Lihat Grafik TTV" class="btn btn-sm btn-default" id="print_data" target="_blank"><i class="fa fa-chart-line" ></i> Lihat Grafik TTV</a>
  <a href="<?=base_url()?>rawatinap/print_ttv_neonatus?ida=<?=$ida?>&print=ok" title="Print Data" class="btn btn-sm btn-default" id="print_data" target="_blank"><i class="fa fa-print" ></i> Print Data</a></div> <br>
 <table width="100%" class="table table-bordered table-hover table-responsive" id="data">
  
  <thead class="bg-teal">
    <tr>
     <th width="3%">No</th>
      <th width="7%">Tgl Input</th>
      <th width="7%">Interpretasi Skor</th>
       <th>Kamar/Nott</th>
      <th>Pernafasan (/menit)</th>
	    <th>SPO<sub>2</sub>(%)</th>
      <th>Oksigen</th>
      <th>Suhu(°C)</th>
      <th>Denyut Jantung (/menit)</th>
	  	<th>Kapilla Reffil</th>
      <th>Tingkat Kesadaran</th>
      <th>Total Score</th>
      <th>Pemeriksa</th>
    </tr>
    </thead>
    <tbody>
    <?
	$i =1;
	foreach ($qh->getResultArray() as $rh) :
	$int_score='';
	if($rh['TOTAL_SCORE']=='0') {
		 $int_score ='NORMAL';
		 $bgcolor='#FFFFFF';     
	 }
	else if($rh['TOTAL_SCORE'] >= '1' && $rh['TOTAL_SCORE'] <= '4') {
		 $int_score ='LOW (RENDAH) ';
		 $bgcolor='#77db7c';     
	 }
	else if($rh['TOTAL_SCORE'] >= '5' && $rh['TOTAL_SCORE'] <= '6') {
		 $int_score ='MEDIUM (SEDANG) ';
		 $bgcolor='#f6ff00';     
	 } 
	else if($rh['TOTAL_SCORE'] >= '7') {
		 $int_score ='HIGH (TINGGI) ';
		 $bgcolor='#ff0000';     
	 }		
	?>
    <tr>
      <td><?=$i?></td>
      <td><?=$rh['TANGGAL']?></td>
       <td bgcolor="<?=$bgcolor?>"><?
	   echo '<strong>'.$int_score.'</strong>'; 
		   ?></td>
       <td><?=$rh['nama_ruang']?>/<?=$rh['NOTT']?></td>
      <td><?=$rh['RESP_RATE']?></td>
	    <td><?=$rh['SPO2']?></td>
      <td>
	  <?php    $array_item = array('Tanpa O<sub>2</sub>'=>'0','1 - 3 lpm'=>'1','4 - 8 lpm (Jackson Rees)'=>'2','>  8 (C-PAP)'=>'3');
	 	foreach ( $array_item as $key => $val) :
			if ($rh['INSPIRED_O2']==$val):
			echo $key;
			endif;
			endforeach;
	 
	  ?>
	  </td>
      <td><?=$rh['TEMPERATUR']?></td>
      <td><?=$rh['HEART_RATE']?></td>
	  <td><?php	$array_item = array('< 3 detik'=>'0','3 detik'=>'1','4 detik'=>'2','> 4 detik'=>'3');
			foreach ($array_item as $key => $val) :
				if ($rh['KAPILLA_REFFIL']==$val):
				echo $key;
				endif;
				endforeach;
			?></td>
      <td>
	  <?php
	   $array_item = array('Biasa'=>0,'Mengantuk'=>1, 'Iritabel'=>2, 'Mengantuk'=>3);
		foreach ($array_item as $key => $val) :
		if ($rh['KESADARAN']==$val):
		echo $key;
		endif;
		endforeach;
		?>
	</td>
      <td><?=$rh['TOTAL_SCORE']?></td>
    
       <td><?=$this->simrs->get_nama_karyawan($rh['CREATED_BY'])?>
       
	   <?php
	   if (session()->get('idp')==$rh['CREATED_BY']) :
	   ?>
       <a href="<?=base_url()?>rawatinap/pemeriksaan_ttv_neonatus?ida=<?=$ida?>&mod=edit_ttv&idt=<?=$rh['ID']?>" title="Edit Data" class="btn btn-sm btn-info"><i class="fa fa-edit"></i></a> 
       <a href="#" title="Hapus Data" class="btn btn-sm btn-danger" id="hapus_data" kode="<?=$rh['ID']?>"><i class="fa fa-times" ></i></a> 
       <?php endif; ?>
       </td>
    </tr>
   <?php $i++; endforeach; ?>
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

  $('#form_ttv').validate();
	
	 /*$("#txtresp,#txtspo2,#txtbp,#txtbp1,#txthr").select2();*/
	
	$( "#txttgl" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-90:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});
	
$('#data tbody').on('click', '#hapus_data', function () {
	 if(confirm('Apakah Mau Menghapus data ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url('rawatinap/del_ttv')?>',{kode:kode},function(data){
		window.location="<?=base_url('rawatinap/pemeriksaan_ttv_neonatus?ida='.$this->request->getGet('ida').'')?>";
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