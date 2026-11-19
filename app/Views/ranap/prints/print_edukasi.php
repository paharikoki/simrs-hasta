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
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
  return redirect()->to(base_url('rawatjalan'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
  return redirect()->to(base_url('rawatjalan'));
        exit();
} else {



  $idx=trim($this->request->getGet('idx'));
  $idp=trim($this->request->getGet('idp'));
  $qpx = $this->mranap->get_pasien_ranap_1($idx,$idp);
  if (count($qpx->getResult()) > 0 ) {
    $rpx = $qpx->getResult('array');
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
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_edukasi_pasien set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".$idxdaftar."' and RAJAL=0"); 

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
//echo strlen($this->request->getGet('idx'));
$qry2 =$this->mrajal->get_edukasi_pasien_1($idx);
$total_row = $qry2->getNumRows();
foreach ($qry2->getResultArray() as $rdata2);
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$TANGGAL	= !empty($rdata2['TANGGAL']) ? $rdata2['TANGGAL'] : datenow();
$TGL_JAM = !empty($rdata2['TGL_JAM']) ? $rdata2['TGL_JAM'] : datenow();
$TGL_RE_EDUKASI = !empty($rdata2['TGL_RE_EDUKASI']) ? $rdata2['TGL_RE_EDUKASI'] : datenow();
$PENERIMA_EDUKASI= !empty($rdata2['PENERIMA_EDUKASI']) ? $rdata2['PENERIMA_EDUKASI'] : '';

$CREATED_BY	= !empty($rdata2['CREATED_BY']) ? $rdata2['CREATED_BY'] : '';

$_arrvar_perawat = array('TINGGAL_BERSAMA','HAMBATAN_EDUKASI','HAMBATAN_EDUKASI_ADA','EDUKASI_KEPADA','BAHASA','BAHASA_DAERAH','BAHASA_LAIN','MENERIMA_EDUKASI','PENERJEMAH','BACA_TULIS','KEPERCAYAAN','MENERIMA_EDUKASI','CARA_EDUKASI','KEBUTUHAN_EDUKASI','KEBUTUHAN_EDUKASI_LAIN');
  foreach ( $_arrvar_perawat as $val) :  
		 ${$val} = (!empty($rdata2[''.$val.'']) OR @$rdata2[''.$val.'']!='')?@$rdata2[''.$val.'']:'';
  endforeach;
        
           include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
         RM-83a  &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>CATATAN EDUKASI PASIEN TERINTEGRASI<u></strong></span> 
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
      <td width="10%">Kamar / NoTT</td>
      <td width="40%">: <?=$namakamar?> / <?=$nott?></td>
			<td width="10%">Tgl MRS Awal</td>
      <td>: <?=dateformatindo($tgl_masukrs_awal,92)?></td>
    </tr>
  </tbody>
</table>
	 
 <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
        <tbody>
          <tr >
            <td colspan="2"><strong>A. ASESMEN KEBUTUHAN EDUKASI</strong></td>
          </tr>
          <tr>
            <td width="15%" valign="top">Tingal Bersama</td>
            <td valign="top"><?php 
							$array_item = ['Anak'=>'1','Orang Tua'=>'2','Sendiri'=>'3','Suami/Istri'=>'4'];
							$key = array_search($TINGGAL_BERSAMA,$array_item);
							echo $key;
							
							?></td>
          </tr>
          <tr>
            <td width="15%" valign="top">Hambatan</td>
            <td valign="top"><?php echo $HAMBATAN_EDUKASI; ?>
						<br>
						  
      <?php
				if ($HAMBATAN_EDUKASI_ADA!='') {
        $_arrp1 = array('Gangguan Pendengaran'=>'1','Gangguan Emosi'=>'2','Gangguan Penglihatan'=>'3','Gangguan Bicara'=>'4','Motivasi Kurang/Buruk'=>'5','Memori Hilang'=>'6','Fisik Lemah'=>'7','Alkoholik'=>'8','Secara Fisiologi tidak mampu belajar'=>'9', 'Perokok Pasif'=>'10','Perokok Aktif'=>'11');
	
				echo extract_checkbox_val($HAMBATAN_EDUKASI_ADA,$_arrp1);
				}
		?>
        
						</td>
          </tr>
        </tbody>
      </table>
    
      <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
        <tbody>
          <tr>
            <td width="15%" valign="top">Edukasi diberikan kepada</td>
            <td width="35%" valign="top"> <?php 
	
	 echo str_replace('#',', ',$EDUKASI_KEPADA);
	  
	  ?></td>
            <td width="15%" valign="top">Kepercayaan Lainnya</td>
            <td width="35%" valign="top"><?php
						$array_item	= ['Ada'=>'1','Tidak Ada'=>'0'];
						$key = array_search($KEPERCAYAAN, $array_item);
						echo $key;
		 				?>
        	</td>
          </tr>
          <tr>
            <td valign="top">Kemampuan Bahasa</td>
            <td valign="top"><?php

$_arredu_bahasa = array ('Indonesia pasif','Indonesia aktif','Inggris pasif','Inggris aktif');
echo str_replace(['#','Daerah,','Lain-lain'],[', ','',''],$BAHASA);
if(trim($BAHASA_DAERAH)!='') echo 'Bahasa Daerah : '. $BAHASA_DAERAH.', <br>'; 
if(trim($BAHASA_LAIN)!='') echo 'Bahasa Lainnya : '.$BAHASA_LAIN; 
?>
</td>
            <td valign="top">Kebutuhan Menerima Edukasi</td>
            <td valign="top"><?php echo $MENERIMA_EDUKASI; ?></td>
          </tr>
          <tr>
            <td valign="top">Perlu Penerjemah</td>
            <td valign="top"><?php echo $PENERJEMAH; ?></td>
            <td valign="top">Cara Edukasi</td>
            <td valign="top"><?php
						$array_item	= ['Lisan'=>'1','Tulisan'=>'2'];
						$key = array_search($CARA_EDUKASI, $array_item);
						echo $key;
		 				?>
         		</td>
          </tr>
          <tr>
            <td>Baca Tulis</td>
            <td><?php
						$array_item	= ['Bisa'=>'1','Tidak'=>'0'];
						$key = array_search($BACA_TULIS, $array_item);
						echo $key;	
		 				?>
            </td>
          </tr>
        </tbody>
</table>
      <table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
        <tr>
          <td width="15%" valign="top">Kebutuhan Edukasi</td>
          <td valign="top"> <?php
        $_arrp1 = array('Hak Untuk Berpastisipasi Pada Proses Pelayanan'=>'1','Prosedur Pemeriksaan Penunjang'=>'2','Kondisi Kesehatan'=>'3','Diagnosa Pasti dan Penatalaksanaan'=>'4', 'Proses Pemberian Informed Consent'=>'5','Diet dan Nutrisi'=>'6','Penggunaan Obat Secara Efektif &amp; Aman'=>'7','Efek Samping serta Interaksinya'=>'8','Penggunaan Alat Medis Yang Aman'=>'9', 'Manajemen Nyeri'=>'10','Teknik Rehabilitasi'=>'11','Cuci Tangan Yang Benar'=>'12','Bahaya Merokok'=>'13','Rujukan Edukasi'=>'14');
		echo extract_checkbox_val($KEBUTUHAN_EDUKASI,$_arrp1);
		if ($KEBUTUHAN_EDUKASI_LAIN!='') {
			echo 'Lain-lain : '.$KEBUTUHAN_EDUKASI_LAIN;
		}
		?>
       </td>
        </tr>
</table>
			<br>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
        <tr >
          <td><strong>B. EDUKASI</strong></td>
        </tr>
      </table>	
	 <?php $qedu = $this->db->query("select * from t_edukasi_pasien_detail where STATUSID='1' and IDEDUKASI='".$IDT."' order by TANGGAL asc");
	    ?>  	
      <table id="datalist" width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
        <tbody>
          <tr align="center">
            <td width="10%" valign="top">Tgl & Jam</td>
            <td width="20%" valign="top">Materi Edukasi Berdasarkan Kebutuhan</td>
            <td width="15%" valign="top">Metode</td>
            <td width="15%" valign="top">Media</td>
            <td width="5%" valign="top">Lama Edukasi (menit)</td>
            <td width="5%" valign="top">Hasil Edukasi</td>
            <td width="10%" valign="top">Tgl Re-Demonstrasi</td>
            <td width="10%" valign="top">Pemberi Edukasi</td>
            <td width="10%" valign="top">Diberikan Kepada</td>
          </tr>
					<?php foreach ($qedu->getResultArray() as $redu): ?>
          <tr>
            <td valign="top"><?=dateformatindo($redu['TANGGAL'],92)?>
						</td>
            <td valign="top"><?=$redu['MATERI_EDUKASI']?></td>
            <td valign="top"><?php
							$_arr_m = array('Wawancara'=>'1','Diskusi Kelompok'=>'2','Ceramah'=>'3', 'Demonstrasi'=>'4'); 
							echo  extract_checkbox_val($redu['METODE_EDUKASI'],$_arr_m); ?></td>
            <td valign="top"><?php $_arrp1 = array('Leaflet'=>'1','Booklet'=>'2','Lembar Balik'=>'3', 'Audiovisual'=>'4','Lisan'=>'5');  echo  extract_checkbox_val($redu['MEDIA_EDUKASI'],$_arrp1); ?></td>
            <td valign="top"><?=$redu['LAMA_EDUKASI']?></td>
            <td valign="top"><?php $_arrp1 = array('Sudah Mengerti'=>'1','Belum Memahami'=>'2','Tidak Memahami'=>'3'); 
					  $key = array_search($redu['HASIL_VERIFIKASI'], $_arrp1);
						echo $key;
						?></td>
            <td valign="top"><?=dateformatindo($redu['TGL_RE_EDUKASI'],92)?></td>
            <td valign="top" align="center"><?php 
							$qk = $this->mapp->users_select($redu['PEMBERI_EDUKASI']);
							$rk = $qk->getResultArray();
							echo '<p>'.$this->simrs->dsp_ttd_small($redu['PEMBERI_EDUKASI']).'</p>';	
					  	
							echo $this->simrs->get_nama_karyawan($redu['PEMBERI_EDUKASI']);
						 ?></td>
            <td valign="top" align="center"><?php 
            echo $redu['NAMA_PENERIMA_EDUKASI'].'<br>';
							$_arr = explode('#',$redu['PENERIMA_EDUKASI']);
							for ($i=0;$i<count($_arr);$i++) :
							  echo '<br>';
							  echo $_arr[$i];
							endfor;
							/*echo str_replace('#',', ',$redu['PENERIMA_EDUKASI'])*/ ?></td>
          </tr>
					<?php endforeach; ?>
        </tbody>
      </table><br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         Petugas Edukasi,<br>
         <?php
            if ($CREATED_BY!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($CREATED_BY).'</p>';			 
            echo $this->simrs->get_nama_karyawan($CREATED_BY).'<br>';
            endif; 
			?>
        </td>
    </tr>
</table><br>
				<div class="font9"><em>dicetak oleh:<?=session()->get('nama');?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>



</table>				

</body>
	</html>	