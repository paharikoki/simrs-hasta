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
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>

.page-header, .page-header-space {
  height: 170px;
}

.page-footer, .page-footer-space {
  height: 20px;

}

.page-footer {
  position: fixed;
  bottom: 0;
  width: 100%;
  border-top: 1px solid black; 
  
}

.page-header {
  position: fixed;
  top: 0mm;
  width: 100%;
   
}

.page {
  page-break-after: always;
}

@page {
    margin-top:7px;
    margin-left: 5px;
	margin-right: 7px;
}

@media print {
   thead {display: table-header-group;} 
   tfoot {display: table-footer-group;}
   
   button {display: none;}
   
   body {margin: 0;}
   
   
}
</style>
<?php 
$koderm = 'RM-77a';		
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    return redirect()->to(base_url('gizi'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        return redirect()->to(base_url('gizi'));
        exit();
} else {

     $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
    $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
      $namapx = $rpx[0]['NAMA'];
      $idxdaftar = $rpx[0]['IDXDAFTAR'];
      $idxpasien =  $rpx[0]['IDXPASIEN'];
      $nomr= $rpx[0]['NOMR'];
      $umur_th = $rpx[0]['UMUR'];
      $umur_th_only = trim(substr($umur_th, 0, 3));
      $kdpoly = $rpx[0]['KDPOLY'];
      $nama_kamar =  $rpx[0]['namaklinik'];
      $carabayar =  $rpx[0]['carabayar'];
      $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
      $kelompok_pasien =  $rpx[0]['namakelompok'];
      $cara_masuk = $rpx[0]['KDRUJUK'];
      $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
      $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
      $tgl_mrs = $rpx[0]['JAMREG'];
    } else {
        return redirect()->to(base_url('gizi'));
        exit();
    }
} 
			
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_asuhan_gizi set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."' and STATUSID='1'"); 
	
?> 
<script type="text/javascript">
var lama = 1000000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()">
<?php
} else {
echo '<body>';
}
?>
	<div class="page-header">

<?php
$data=array(); 
$koderm = 'RM-77a';
$diag_qry = $this->mpenunjang->qasuhan_gizi($idx,'3');
   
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
'JAWABAN_1',
'JAWABAN_2',
'JAWABAN_3',
'JAWABAN_4',
'JAWABAN_5',
'MATERI_KONSULTASI'];
 foreach ( $_arrvar_gizi as $val) :  
				${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
		 endforeach;

$tanggal_diag =!empty($dvd['TANGGAL']) ? $dvd['TANGGAL'] : date('Y-m-d');
$jam_mulai	= !empty($dvd['JAM_MULAI']) ?  date('H:i:s',strtotime($dvd['JAM_MULAI']))  : '';
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';
//tindak lanjut
$created_by = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : session()->get('idp');				
      
  include APPPATH.'Views/inc.header_label.php'; ?>

 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
       <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>ASUHAN GIZI PASIEN RAWAT JALAN</strong></span> 
    </td>
  </tr>
</table>   
<p>&nbsp;</p>  
  
</div>

<table width="100%">
<thead>
		<tr>
			<td>
				<!--place holder for the fixed-position header-->
				<div class="page-header-space"></div>
			</td>
		</tr>
	</thead>

	<tbody>
		<tr>
			<td>  
			<div class="page">
			 <table width="100%" border="0">
			<tbody>
				<tr>
					<td width="10%">Klinik / Ruang</td>
					<td width="25%">: <?=$nama_kamar?></td>
					<td width="10%">Tgl MRS</td>
					<td width="20%">: <?=dateformatindo($tgl_mrs,92)?></td>
					<td width="10%">Cara Bayar</td>
					<td width="25%">:  <?=$carabayar?></td>
				</tr>
			</tbody>
</table>
			  <table  width="100%" cellspacing="0" cellpadding="2" border="1">
		<tr>
			<td width="20%" bgcolor="#DADADA"><strong>DIISI OLEH AHLI GIZI</strong></td>
			<td>Tanggal : <?=$tanggal_diag?>
			Jam : <?=$jam_mulai?> s/d  <?=$jam_selesai?>
			Pemeriksa : 
      			
                  <?php
								 $qd = $this->mpenunjang->ahligizi_x_diagnosis($idxdaftar,$koderm);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['CREATED_BY'])=='0' && session()->get('idprofesi')=='9') {
									    echo session()->get('nama');
									 } else if (trim($rd['CREATED_BY'])!='0') {
										 	echo $this->simrs->get_nama_karyawan($rd['CREATED_BY']); 
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='9' OR session()->get('levelid')=='1') { 
								    echo session()->get('nama');
									  } else {
									   echo 'Belum Ada Ahli Gizi Yang Menangani';
									  }
								  }
								 ?>

            
   
			</td>
		</tr>	 
</table>	 
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
   
    <tr>
      <td width="15%">Diagnosa</td>
      <td width="35%"><?=$DIAGNOSA?></td>
			 <td width="15%">Dokter</td>
      <td><?php echo $this->simrs->get_nama_karyawan($KDDOKTER)?></td>
    </tr>
    
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td align="center" bgcolor="#DADADA"><strong>Antropometri</strong></td>
    </tr>
    <tr>
      <td>
			<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td width="15%">BB saat ini</td>
      <td width="35%"><?=$BB?> Kg</td>
      <td width="15%">BB/U</td>
      <td width="35%"><?=$BBU?> Kg</td>
    </tr>
    <tr>
      <td width="15%">BBI</td>
      <td width="35%"><?=$BBI?> Kg</td>
      <td width="15%">TB/U</td>
      <td width="35%"><?=$TBU?> cm</td>
    </tr>
    <tr>
      <td width="15%">TB</td>
      <td width="35%"><?=$TB?> cm</td>
      <td width="15%">BB/TB</td>
      <td width="35%"><?=$BB_TB?></td>
    </tr>
    <tr>
      <td width="15%">IMT</td>
      <td width="35%"><?=$IMT?> Kg/m<sup>2</sup></td>
      <td width="15%">Status Gizi</td>
      <td width="35%"><?=$STATUS_GIZI?></td>
    </tr>
    <tr>
      <td width="15%">LLA</td>
      <td width="35%"><?=$LLA?></td>
      <td width="15%">&nbsp;</td>
      <td width="35%">&nbsp;</td>
    </tr>
  </tbody>
</table>
			</td>
    </tr>
    <tr>
      <td align="center" bgcolor="#DADADA"><strong>Biokimia / Laboratorium</strong></td>
    </tr>
    <tr>
      <td align="center"><?=$LABORATORIUM?></td>
    </tr>
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td colspan="2" align="center" bgcolor="#DADADA"><strong>Klinis ( Riwayat Penyakit dan Fisik Klinis )</strong></td>
    </tr>
    <tr>
      <td width="15%">Keluhan</td>
      <td><?=$KELUHAN_UTAMA?></td>
    </tr>
    <tr>
      <td width="15%">Riwayat Penyakit</td>
      <td><?=$RIWAYAT_PENYAKIT?></td>
    </tr>
    <tr>
      <td width="15%">Tensi</td>
      <td><table width="100%" class="table">
  <tbody>
    <tr>
      <td width="50%"><?php
			
          echo 'Sistole : '.$TENSI.' mmHg <br>';
					echo 'Diastole : '.$TENSI_DIASTOLE.' mmHg <br>';	
          ?></td>
      <td width="15%">Suhu</td>
      <td><?=$SUHU?> <sup>o</sup>C</td>
    </tr>
  </tbody>
</table>
</td>
    </tr>
    <tr>
      <td width="15%">Masalah Saluran Cerna</td>
      <td><?php 
		$array_item = ['Mual/Muntah'=>'1','Diare/ Sembelit'=>'2','Sulit mengunyah'=>'3','Sulit menelan'=>'4','Penurunan nafsu makan'=>'4'];
	echo extract_checkbox_val($MASALAH_SALURAN_CERNA,$array_item);
			
			?>	</td>
    </tr>
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td colspan="2" align="center" bgcolor="#DADADA"><strong>Riwayat Gizi</strong></td>
    </tr>
    <tr>
      <td width="15%">Pola makan sehari</td>
      <td><?=$POLA_MAKAN?></td>
    </tr>
    <tr>
      <td width="15%">Konsumsi</td>
      <td><table width="100%" class="table">
  <tbody>
    <tr>
      <td width="15%">Lauk Hewani</td>
      <td width="35%"><?php 
				
				echo str_replace(['Lainnya|'],['Lainnya : '],$KONSUMSI_HEWANI);
				 ?></td>
      <td width="15%">Lauk Nabati</td>
      <td width="35%"><?php 
				echo str_replace(['Lainnya|'],['Lainnya : '],$KONSUMSI_NABATI);
					 ?></td>
			
    </tr>
    <tr>
      <td>Sayur</td>
      <td><?php 
				echo str_replace(['Lainnya|'],['Lainnya : '],$KONSUMSI_SAYUR);
			 ?></td>
      <td>Buah</td>
      <td><?php 
					echo str_replace(['Lainnya|'],['Lainnya : '],$KONSUMSI_BUAH);
			 ?></td>
    </tr>
		 <tr>
      <td>Makanan Pokok</td>
      <td><?php 
				echo str_replace(['Lainnya|'],['Lainnya : '],$KONSUMSI_MAKANAN_POKOK);
				 ?></td>
      <td>Camilan</td>
      <td><?=$KONSUMSI_CAMILAN?></td>
    </tr>
  </tbody>
</table>
</td>
    </tr>
   
    <tr>
      <td>Cara pemasakan</td>
      <td><?=$CARA_PEMASAKAN?></td>
    </tr>
    <tr>
      <td>Food suplemen</td>
      <td><?=$FOOD_SUPLEMEN?></td>
    </tr>
    <tr>
      <td>Food additive</td>
      <td><?=$FOOD_ADDITIVE?></td>
    </tr>
    <tr>
      <td>Alergi</td>
      <td><?php 
     
   		echo str_replace(['0','1|'],['Tidak','Ya, Bahan Alergen : '],$RIWAYAT_ALERGI);
    ?> </td>
    </tr>
    <tr>
      <td>Kebiasaan olah raga</td>
      <td><?=$KEBIASAAN_OLAHRAGA?></td>
    </tr>
    <tr>
      <td>Keterangan lain-lain</td>
      <td><?=$LAIN_LAIN?></td>
    </tr>
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td colspan="2" align="center" bgcolor="#DADADA"><strong>Sosial Ekonomi &amp; Obat-Obatan</strong></td>
    </tr>
    <tr>
      <td width="15%">Sosial Ekonomi</td>
      <td><?=$SOSIAL_EKONOMI?></td>
    </tr>
    <tr>
      <td width="15%">Riwayat Pengobatan</td>
      <td><?=$RIWAYAT_PENGOBATAN?></td>
    </tr>
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td align="center" bgcolor="#DADADA"><strong>Diagnosis Gizi</strong></td>
    </tr>
    <tr>
      <td align="center"><?=$DIAGNOSIS_GIZI?></td>
    </tr>
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td colspan="2" align="center" bgcolor="#DADADA"><strong>Rencana Intervensi</strong></td>
    </tr>
    <tr>
      <td width="15%">Tujuan Diet</td>
      <td><?=$TUJUAN_DIET?></td>
    </tr>
    <tr>
      <td>Prinsip Diet</td>
      <td><?=$PRINSIP_DIET?></td>
    </tr>
    <tr>
      <td>Rencana Terapi Gizi</td>
      <td><?=$RENCANA_TERAPI?></td>
    </tr>
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td align="center" bgcolor="#DADADA"><strong>Monitoring dan Evaluasi</strong></td>
    </tr>
    <tr>
      <td>
			<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td width="5%">No</td>
      <td width="70%">Pertanyaan</td>
      <td width="25%">Jawaban</td>
    </tr>
    <tr>
      <td width="5%">1</td>
      <td width="70%">Tujuan pemberian diet</td>
      <td width="25%"><?php $array_item=['Benar'=>'1','Salah'=>'0']; echo extract_radio_single_1($JAWABAN_1, $array_item); ?></td>
    </tr>
    <tr>
      <td width="5%">2</td>
      <td width="70%">Pola makan yang dianjurkan</td>
      <td width="25%"><?php $array_item=['Benar'=>'1','Salah'=>'0']; echo extract_radio_single_1($JAWABAN_2, $array_item); ?></td>
    </tr>
    <tr>
      <td width="5%">3</td>
      <td width="70%">Bahan makanan yang boleh / aman dikonsumsi</td>
      <td width="25%"><?php $array_item=['Benar'=>'1','Salah'=>'0']; echo extract_radio_single_1($JAWABAN_3, $array_item); ?></td>
    </tr>
    <tr>
      <td width="5%">4</td>
      <td width="70%">Bahan makanan yang dibatasi</td>
      <td width="25%"><?php $array_item=['Benar'=>'1','Salah'=>'0']; echo extract_radio_single_1($JAWABAN_4, $array_item); ?></td>
    </tr>
    <tr>
      <td width="5%">5</td>
      <td width="70%">Bahan makanan yang dilarang</td>
      <td width="25%"><?php $array_item=['Benar'=>'1','Salah'=>'0']; echo extract_radio_single_1($JAWABAN_5, $array_item); ?></td>
    </tr>
  </tbody>
</table>
			
			</td>
    
    </tr>
  </tbody>
</table>
<table width="100%" cellspacing="0" cellpadding="2" border="1">
  <tbody>
    <tr>
      <td colspan="2" align="center" bgcolor="#DADADA"><strong>Konsultasi</strong></td>
    </tr>
    <tr>
      <td width="15%">Materi Konsultasi</td>
      <td><?=$MATERI_KONSULTASI?></td>
    </tr>
  </tbody>
</table>



 
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center" valign="top">
         Kepanjen, <?=date('d-m-Y')?><br>
         Ahli Gizi,<br>
         <?php
            if ($created_by!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($created_by).'</p>';			 
              echo '('.$this->simrs->get_nama_karyawan($created_by).')';
            endif; 
			?>
        </td>
    </tr>
</table><br>
 <div class="font9"><em>dicetak ke-<?php echo $this->mpenunjang->asgizi_print_counter($idxpasien,$idxdaftar,$koderm); ?> oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
      </div>
	 </td>
	</tr>
</tbody>


</table>

</body>
	</html>	