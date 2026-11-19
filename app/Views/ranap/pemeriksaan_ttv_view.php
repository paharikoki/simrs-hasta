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
    <h5 class="pt-3 border-bottom">Pemeriksaan TTV</h5>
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
$RESP_RATE	= !empty($rdata2['RESP_RATE']) ? $rdata2['RESP_RATE'] : '';
$SPO2	= !empty($rdata2['SPO2']) ? $rdata2['SPO2'] : '';
$INSPIRED_O2	= (!empty($rdata2['INSPIRED_O2']) OR $rdata2['INSPIRED_O2']!='') ? $rdata2['INSPIRED_O2'] : '';
$TEMPERATUR	= !empty($rdata2['TEMPERATUR']) ? $rdata2['TEMPERATUR'] : '';
$BLOOD_PRESSURE	= !empty($rdata2['BLOOD_PRESSURE']) ? $rdata2['BLOOD_PRESSURE'] : '';
$BLOOD_PRESSURE_DIAS = !empty($rdata2['BLOOD_PRESSURE_DIAS']) ? $rdata2['BLOOD_PRESSURE_DIAS'] : '';
$HEART_RATE = !empty($rdata2['HEART_RATE']) ? $rdata2['HEART_RATE'] : '';
$KESADARAN	= (!empty($rdata2['KESADARAN']) OR $rdata2['KESADARAN']!='') ? $rdata2['KESADARAN'] : '';
$TOTAL_SCORE = !empty($rdata2['TOTAL_SCORE']) ? $rdata2['TOTAL_SCORE'] : '';
$EPS	= !empty($rdata2['EPS']) ? $rdata2['EPS'] : '';  
  
$CREATED_BY= $rdata2['CREATED_BY'];
$TGL_INPUT=$rdata2['TANGGAL'];
 
 }  else {
	$judul = '<i class="fa fa-plus"></i> Tulis Data';
	$collapse = 'collapsed-card';
	$TGL_INPUT=datenow();
	$IDT = $CREATED_BY = '';
	$IDRUANG=@$idkamar; $NOTT=@$nott;
	$RESP_RATE = $INSPIRED_O2 = $SPO2 = $TEMPERATUR = $BLOOD_PRESSURE = $HEART_RATE = $KESADARAN =$BLOOD_PRESSURE_DIAS='';
	$TOTAL_SCORE = $EPS= '';
 
 }
	?>
								<section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
     
    </div>
    <div class="card-body">
           <form method="post" name="form_ttv" id="form_ttv" action="<?=base_url()?>rawatinap/save_ttv">
	<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar',$IDRUANG)?>
					<?=hidden_('txtjenis_layanan', '4')?>
					<?=hidden_('txtID', $IDT)?>		
					<?=hidden_('txtkelas',$kelas)?>	
					<?=hidden_('txtnott',$nott)?> 
					<?=hidden_('txtida',$ida)?>
 <?php include (APPPATH."Views/ranap/forms/fttv.php"); ?> 
<div class="pt-2 pb-2">
<?php $button = btn_submit_small(); 
	
	echo $button;
	?>
</div>

</form>
			
			<br>
						
							</div>
						</section>	
						Keterangan : <br>
<table class="table table-bordered" width="100%">
	<tr>
		<td width="20%" bgcolor="#77db7c">Skor 0-1</td>
		<td>Pasien kondisi stabil. monitoring tiap shift</td>
	</tr>
	<tr>
		<td width="20%" bgcolor="#f6ff00">Skor 2-4</td>
		<td>Katim/PJ shift melakukan pengkajian ulang, laporkan kepada dokter jaga jika kondisi masih tetap atau peningkatan skor, observasi setiap 2 jam</td>
	</tr>
	<tr>
		<td width="20%" bgcolor="#ff9103">Skor 5-6</td>
		<td>Katim/PJ shift melakukan pengkajian ulang, kemudian dilaporkan ke DPJP untuk mendapatkan instruksi tatalaksana,pertimbangkan pasien pindah ke ruang intensif, observasi setiap 1 jam</td>
	</tr>
	<tr>
		<td width="20%" bgcolor="#F00A0E">Skor >= 7</td>
		<td>Dokter jaga wajib datang, katim/PJ shift dan dokter jaga melakukan pengkajian ulang kemudian dilaporkan ke DPJP untuk mendapatkan instruksi tatalaksana, pindahkan pasien ke ruang intensif, observasi tiap 15 menit</td>
	</tr>
</table></td>
   </tr>
<p>&nbsp;</p>
<h5>Data Pemeriksaan TTV</h5>
<?php
$qh = $this->db->query("select a.*,b.NAMA nama_ruang from t_pemeriksaan_ttv a 
left join m_ruang b on a.IDRUANG=b.ID
where a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID=1  AND a.RETRAKSI_DADA IS NULL ORDER BY a.TANGGAL DESC");
?>
 <div align="right"><a href="<?=base_url()?>rawatinap/grafik_ttv?ida=<?=$ida?>" title="Lihat Grafik TTV" class="btn btn-sm btn-default" id="print_data" target="_blank"><i class="fa fa-chart-line" ></i> Lihat Grafik TTV</a> <a href="<?=base_url()?>rawatinap/print_ttv?ida=<?=$ida?>&print=ok" title="Print Data" class="btn btn-sm btn-default" id="print_data" target="_blank"><i class="fa fa-print" ></i> Print Data</a></div> <br>
<table width="100%" class="table table-bordered table-hover table-responsive" id="data">
  
  <thead class="bg-teal">
    <tr>
     <th width="3%">No</th>
      <th width="7%">Tgl Input</th>
      <th width="7%">Interpretasi Skor</th>
       <th>Ruang/Nott</th>
      <th>Resp. Rate(/menit)</th>
      <th>SpO<sub>2</sub>(%)</th>
      <th>Inspired O<sub>2</sub></th>
      <th>Temperatur(°C)</th>
      <th>Blood Pressure (mmHg)</th>
      <th>Heart Rate (/menit)</th>
      <th>Level Of Cons.</th>
      <th>Total Score</th>
      <th>Petugas</th>
    </tr>
    </thead>
    <tbody>
    <?
	$i =1;
	foreach ($qh->getResultArray() as $rh) :
	$int_score='';
	if($rh['TOTAL_SCORE']<='1') {
		 $int_score ='LOW (RENDAH) ';
		 $bgcolor='#77db7c';     
	 }
	else if($rh['TOTAL_SCORE'] > '1' && $rh['TOTAL_SCORE'] <= '4') {
		 $int_score ='LOW (RENDAH) ';
		 $bgcolor='#f6ff00';     
	 } else if($rh['TOTAL_SCORE'] >= '5' && $rh['TOTAL_SCORE'] <='6') {
		 $int_score ='MEDIUM (SEDANG) ';
		 $bgcolor='#ff9103';     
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
	  <?php  $_arryes = array('Tidak'=>'0','Ya'=>'2');
	 	foreach ( $_arryes as $key => $val) :
			if ($rh['INSPIRED_O2']==$val):
			echo $key;
			endif;
			endforeach;
	 
	 
	  ?>
	  </td>
      <td><?=$rh['TEMPERATUR']?></td>
      <td><?=$rh['BLOOD_PRESSURE']?></td>
      <td><?=$rh['HEART_RATE']?></td>
      <td>
	  <?
	    $_arrhr = array('Alert/sadar penuh'=>'0','V/P/U (respon terhadap verbal, pain (nyeri)  unrespon (tidak respon))'=>'3');
		foreach ( $_arrhr as $key => $val) :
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
       <a href="<?=base_url()?>rawatinap/pemeriksaan_ttv?ida=<?=$ida?>&mod=edit_ttv&idt=<?=$rh['ID']?>" title="Edit Data" class="btn btn-sm btn-info"><i class="fa fa-edit"></i></a> 
       <a href="#" title="Hapus Data" class="btn btn-sm btn-danger" id="hapus_data" kode="<?=$rh['ID']?>"><i class="fa fa-times" ></i></a> 
       <? endif; ?>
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
		window.location="<?=base_url('rawatinap/pemeriksaan_ttv?ida='.$this->request->getGet('ida').'')?>";
		});
	 } 
	});

$('input#txtresp,input#txtspo2,input#txtinso2,input#txttemp,input#txtbp,input#txthr,select#txtlc').on('keyup change  blur',function(event){
 	event.preventDefault();
 	var resp = $('input#txtresp').val(); 
	var spo2 = $('input#txtspo2').val(); 
	var inso2 = $('input#txtinso2:checked').attr('data-skor'); 
	var skor = sk_resp = sk_spo2 = sk_bp = sk_hr = '';
	var temp = $('input#txttemp').val(); 
	var bp = $('input#txtbp').val(); 
	var hr = $('input#txthr').val(); 
	var lc = $('select#txtlc option:selected').attr('data-skor');
		
	 if (temp>35 && temp<=36) {
		 var skor=1; 
	  } 
	  else if (temp>36 && temp<=38) {
		 var skor=0; 
	  } 
	  else  if (temp>38 && temp<=39) {
		 var skor=1; 
	  } 
	    else  if (temp>39) {
		 var skor=2; 
	  } 
	  else {
		var skor=3;   
	  }
	
	 if (resp>=9 && resp<=11) {
		 var sk_resp=1; 
	  } 
	  else if (resp>=12 && resp<=20) {
		 var sk_resp=0; 
	  }
	  else if (resp>=21 && resp<=24) {
		 var sk_resp=2; 
	  }
	  else {
		 var sk_resp = 3;  
	  }
	
	if (spo2>=92 && spo2<=93) {
		 var sk_spo2=2; 
	  } 
	  else if (spo2>=94 && spo2<=95) {
		 var sk_spo2=1; 
	  } 
	  else  if (spo2>=96) {
		 var sk_spo2=0; 
	  } 
	  else {
		 var sk_spo2=3;   
	  }
	
	if (bp>=91 && bp<=100) {
		 var sk_bp=2; 
	  } 
	  else if (bp>=101 && bp<=110) {
		var sk_bp=1; 
	  } else if (bp>=111 && bp<=219) {
		 var sk_bp=0; 
	  }  else {
		   var sk_bp=3; 
	  }
	
	 if (hr>=41 && hr<=50) {
		 var sk_hr=1; 
	  } 
	  else if (hr>=51 && hr<=90) {
		 var sk_hr=0; 
	  } else if (hr>=91 && hr<=110) {
		 var sk_hr=1; 
	  }  
	  else if (hr>=111 && hr<=130) {
		 var sk_hr=2; 
	  } 
	  else {
		 var sk_hr=3; 
	  }
	
	
	/*alert (resp);*/
	skor_resp = $('span#skor1').text(sk_resp);
	skor_spo2 = $('span#skor2').text(sk_spo2);
	skor_inso2 = $('span#skor3').text(inso2);
	skor_temp = $('span#skor4').text(skor);
	skor_bp = $('span#skor5').text(sk_bp);
	skor_hr = $('span#skor6').text(sk_hr);
	skor_lc = $('span#skor7').text(lc);
	
	 var total = getNum(parseInt(skor_resp.text()))+getNum(parseInt(skor_spo2.text()))+getNum(parseInt(skor_inso2.text()))+getNum(parseInt(skor_temp.text()))+getNum(parseInt(skor_bp.text()))+getNum(parseInt(skor_hr.text()))+getNum(parseInt(skor_lc.text()));
	 $('div#totalskor').text(total);	
	 $('input#txttotalskor').val(total);	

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