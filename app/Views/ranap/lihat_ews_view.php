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
$this->db = db_connect();

//echo strlen($this->request->getGet('idx'));
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        return redirect()->to(base_url('rawatinap'));
        exit();
} else {

    $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
    $qpx = $this->mranap->get_pasien_ranap_1($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
        $rpx = $qpx->getResultArray();
        $ida = $rpx[0]['ID_ADMISSION'];
        $idxdaftar = $idx =  $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $namapx = $rpx[0]['namapasien'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $umur_th = $rpx[0]['UMUR'];
        $umur_th_only = trim(substr($umur_th, 0, 3));
        $kdrujuk = $rpx[0]['KDRUJUK'];
    $kdpoly = $idkamar  = $rpx[0]['IDRUANG'];
        $dpjp =  $rpx[0]['DOKTERPJ'];
    $namakamar =  $rpx[0]['namakamar'];
        $nott = $rpx[0]['NOTT'];
        $kelaskamar = $rpx[0]['kelaskamar'];
        $idcarabayar = $rpx[0]['KDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $idkelompok_pasien =  $rpx[0]['IDKELOMPOK_PASIEN'];
        $cara_masuk = $rpx[0]['KDRUJUK'];
        $kelas = $rpx[0]['KELAS_RAWAT'];
        $tgl_masukrs_awal = $rpx[0]['TGL_MASUKRS_AWAL'];
        $tgl_masukrs = $rpx[0]['TGL_MASUKRS'];
        $titipan = $rpx[0]['IS_TITIPAN'];
        $kelas_asal = $rpx[0]['KELAS_ASAL'];
        $alamat = $rpx[0]['ALAMAT'];
        $idkecamatan = $rpx[0]['IDKECAMATAN'];
        $status_masuk = $rpx[0]['statusmasuk'];
        $status_keluar = $rpx[0]['statuskeluar'];
    } else {
        return redirect()->to(base_url('rawatinap'));
        exit();
    }
}  
?>
<?=$this->include('tpl/header')?>

<script type="text/javascript">
function pilihval(IDCPPT){
	window.opener.CKEDITOR.instances.txtevaluasi_o.insertHtml(IDCPPT);
    window.opener.document.form_cppt.txtevaluasi_o.focus();
    window.close();
    
  }
  </script>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
              
                <h3 class="card-title">Lihat Pemeriksaan TTV</h3>
                <div class="card-tools"><input type="button" name="back" onClick="javascript:window.close()" value="Close" class="pull-right btn btn-primary btn-sm"></div>
            </div>
            <div class="card-body">
           
<div class="content">
           <table width="100%" class="table table-bordered pb-2">
                <tr><td width="10%">No RM</td><td> : <?=$nomr?></td></tr>
                <tr><td>Nama</td><td> : <?=$namapx?></td></tr>
    </table>
   <p>&nbsp;&nbsp; </p>
	<?php


$i =1;

$qh = $this->db->query("select a.*,b.NAMA nama_ruang from t_pemeriksaan_ttv a 
left join m_ruang b on a.IDRUANG=b.ID
where a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID=1 ORDER BY a.TANGGAL DESC");

if ($qh->getNumRows() > 0 ) { 
?>
               <table width="100%" class="table table-bordered table-hover table-responsive" id="data">
  
  <thead>
    <tr class="bg-cyan">
     
      <th width="15%">Tgl Input</th>
      <th width="7%">Interpretasi Skor</th>
       <th>Ruang/Nott</th>
      <th>Resp. Rate(/menit)</th>
      <th>SpO<sub>2</sub>(%)</th>
      <th>Inspired O<sub>2</sub></th>
      <th>Temperatur(°C)</th>
      <th>Blood Pressure sistolik (mmHg)</th>
      <th>Blood Pressure diastolik (mmHg)</th>
      <th>Heart Rate (/menit)</th>
      <th>Level Of Cons.</th>
      <th>Total Score</th>
      <th>EPS</th>
      <th>Petugas</th>
    </tr>
    </thead>
    <tbody>
    <?
	$i =1;
	foreach ($qh->getResultArray() as $rh) :
	$int_score='';
	if($rh['TOTAL_SCORE']=='0') {
		 $int_score ='LOW (RENDAH) ';
		 $bgcolor='#77db7c';     
	 }
	else if($rh['TOTAL_SCORE'] >= '1' && $rh['TOTAL_SCORE'] <= '4') {
		 $int_score ='LOW (RENDAH) ';
		 $bgcolor='#f6ff00';     
	 } else if($rh['TOTAL_SCORE'] >= '5' && $rh['TOTAL_SCORE'] <='6') {
		 $int_score ='MEDIUM (SEDANG) ';
		 $bgcolor='#ff9103';     
	        }
	else if($rh['TOTAL_SCORE'] >= '7') {
		 $int_score ='HIGH (TINGGI) ';
		 $bgcolor='#5fc0fe';     
	        }	
			
	$ket = ($rh['INSPIRED_O2']==0)?'tanpa O2':'dengan O2';		
				
	?>
    <tr>
    
      <td><?=$rh['TANGGAL']?><br>
       <input type="button" name="input" value="Pilih" id="input"  class="btn btn-primary btn-sm" kode="<?=$rh['ID']?>" ct="Rr : <?=$rh['RESP_RATE']?> x/menit<br>
        Suhu : <?=$rh['TEMPERATUR']?> &deg;C <br>
        Nadi : <?=$rh['HEART_RATE']?> x/menit<br>
        TD : <?=$rh['BLOOD_PRESSURE']?>/<?=$rh['BLOOD_PRESSURE_DIAS']?> mmHg<br>
        SpO2 : <?=$rh['SPO2']?>% <?=$ket?>
        ">
      </td>
       <td bgcolor="<?=$bgcolor?>"><?
	   echo '<strong>'.$int_score.'</strong>'; 
		   ?></td>
       <td><?=$rh['nama_ruang']?>/<?=$rh['NOTT']?></td>
      <td><?=$rh['RESP_RATE']?></td>
      <td><?=$rh['SPO2']?></td>
      <td>
	  <?  $_arryes = array('0'=>'Tidak','2'=>'Ya');
	 
	  echo $_arryes[$rh['INSPIRED_O2']];
	  
	  ?>
	  </td>
      <td><?=$rh['TEMPERATUR']?></td>
      <td><?=$rh['BLOOD_PRESSURE']?></td>
       <td><?=$rh['BLOOD_PRESSURE_DIAS']?></td>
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
      <td><?
	  $eps =($rh['EPS']==1)?'Ya':'Tidak'; 
	  echo $eps;
	  ?></td>
       <td><?=$this->simrs->get_nama_karyawan($rh['CREATED_BY'])?>
       
	
       </td>
    </tr>
   <?php $i++; endforeach; ?>
  </tbody>
</table>
<?php } else { echo 'Data Belum Ada'; }?>
 </div>               
           
            </div>
        </div> 
    </section>
 
<?=$this->include('tpl/footer_popup')?>

<script type="text/javascript">

  $(document).ready(function(){
   <?=$add_js?>
   $('#data tbody td').on("click","input#input",function() {
    var idcppt	= $(this).attr('ct');
    pilihval(idcppt);
/*alert(idcppt);*/
 });
var oTable = $('#data').dataTable();
    



  });

</script>                       

</body>
</html>