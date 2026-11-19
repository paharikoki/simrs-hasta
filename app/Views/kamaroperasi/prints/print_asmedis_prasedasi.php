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
    return redirect()->to(base_url('okrajal'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        return redirect()->to(base_url('okrajal'));
        exit(); 
} else {

  $idx=trim($this->request->getGet('idx'));
  $idp=trim($this->request->getGet('idp'));
  $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
  if ($qpx->getNumRows() > 0 ) {
    $rpx = $qpx->getResult('array');
    $namapx = $rpx[0]['NAMA'];
    $idxdaftar = $rpx[0]['IDXDAFTAR'];
    $idxpasien =  $rpx[0]['IDXPASIEN'];
    $norawat = $rpx[0]['NORAWAT'];
    $nomr= $rpx[0]['NOMR'];
    $umur_th = $rpx[0]['UMUR'];
    $umur_th_only = trim(substr($umur_th, 0, 3));
    $kdrujuk = $rpx[0]['KDRUJUK'];
    $kdpoly = $idkamar  = $rpx[0]['KDPOLY'];
    $kddokter =  $rpx[0]['KDDOKTER'];
    $dpjp =  $rpx[0]['DPJP'];
    $namaklinik =  $rpx[0]['namaklinik'];
    $idcarabayar = $rpx[0]['IDCARABAYAR'];
    $carabayar =  $rpx[0]['carabayar'];
    $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
    $idkelompok_pasien =  $rpx[0]['ID_KELOMPOK_PASIEN'];
    $kelompok_pasien =  $rpx[0]['namakelompok'];
    $cara_masuk = $rpx[0]['KDRUJUK'];
    $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
    $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
    $kelas = $rpx[0]['KELAS_RAWAT'];
     $tgl_mrs = $rpx[0]['JAMREG'];
    } else {
        return redirect()->to(base_url('okrajal'));
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
    $this->db->query("update t_medis_prasedasi set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".$idx."' AND IDXPASIEN='".$idp."'"); 
  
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
 
$koderm = 'RM-44h';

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


           include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="0" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
         <?=$koderm?> &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong>ASESMEN PRA SEDASI<u></strong></span> 
         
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
      <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
					<tr>
						<td width="15%">Klinik / Ruang</td>

						<td> <?=$namaklinik?></td>
					</tr>
					<tr>
						<td width="15%">Tgl MRS</td>

						<td> <?=dateformatindo($tgl_mrs,92)?></td>
					</tr>
					<tr>
						<td width="15%">Cara Bayar</td>

						<td><?php 
              if ($idcarabayar=='2') {
              echo  $carabayar.'(No Kartu:'.substr_replace($rpx[0]['NOKARTU'],'***',-5).', Kelas:'.$rpx[0]['KELAS_JKN'].')';   
              } else {
                  echo $carabayar;
              }
                ?></td>
					</tr>
          </table>				
          <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
		<tr class="bg-teal">
			<td width="15%">DIISI OLEH DOKTER</td>
			<td width="35%">Tanggal & Jam  : <?=dateformatindo(@$tanggal_diag)?> 
			
            
			</td>
			<td>Oleh : <?=$this->simrs->get_nama_karyawan($CREATED_BY)?></td>
		</tr>	 
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td width="15%">Dokter Anastesi</td>
        <td width="35%"><?=$this->simrs->get_nama_karyawan($DOKTER_AN)?></td>
        <td width="15%">Asal Nasuk</td>
        <td width="35%"><?php
             $array_item = ['IGD'=>'1',
             'Rajal'=>'2',
             'UPI'=>'3',
             'Stroke'=>'4','Rawat Inap'=>'5'];
echo extract_checkbox_val($ASAL_MASUK,$array_item);
?></td>
    </tr>
    <tr>
        <td>Diagnosa</td>
        <td><?=@$DIAGNOSA?></td>
        <td>Nama Prosedur</td>
        <td><?=@$NAMA_PROSEDUR?></td>                          
    </tr>
</table>	
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr>
    <td colspan="2" class="bg-teal">ANAMNESIS</td>
  </tr>
  <tr>
    <td width="20%">Keluhan Utama</td>
    <td width="80%"><?php
    echo @$KELUHAN_UTAMA;
    ?></td>
  </tr>
  <tr>
    <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
    <td><?php
    echo @$RIWAYAT_PENYAKIT;
    ?></td>
  </tr>

  <tr>
    <td width="20%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )</td>
    <td><?php
    echo @$RIWAYAT_PENGOBATAN;
    ?></td>
  </tr>
	  <tr>
    <td width="20%">Riwayat Alergi</td>
    <td><?php
   		echo str_replace(['0','1|'],['Tidak','Ya, Bahan Alergen : '],$RIWAYAT_ALERGI);
    ?></td>
  </tr>
  <tr>
    <td width="20%">Reaksi yang ditimnbulkan</td>
    <td><?php
    echo @$REAKSI_TIMBUL;
    ?></td>
  </tr>
  
</table>
<?php include (APPPATH."Views/okrajal/prints/print_ttv_prasedasi.php"); ?>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td width="15%">Informasi yang terkait dengan pembiusan</td>
        <td width="35%">
            <?php
                $array_item = ['Riwayat pembiusan dalam 1 tahun terakhir'=>1,
        'Riwayat kesulitan pada intubasi'=>2,
        'Reaksi yg merugikan pada pembiusan'=>3,
        'Hyperthermi'=>4,
        'Mual/muntah'=>5];
      
        echo extract_checkbox_val(@$INFORMASI_PEMBIUSAN,$array_item);
        ?></td>
        <td width="15%">Neurologi</td>
        <td width="35%">
        <?php
                $array_item = ['Stroke / Mini Stroke'=>1,
        'Kejang'=>2,
        'Pembatasan fisik'=>3,
        'Sering lupa,kehilangan ingatan,bingung'=>4,
        'Multile sclerisis / muscular dystrophy'=>5, 'Nerve / Sinal cordinjury'=>6];
        echo extract_checkbox_val(@$NEUROLOGI,$array_item);
      
        ?>
</td>
    <tr>
    <tr>
        <td>Respiratory Disease</td>
        <td>  
            <?php
            $_arr = explode('#',$MEROKOK);
            // echo count($_arr);
            if (count($_arr)>=1) {
                $merokok_bungkus = $_arr[0].' bungkus / hari, ';
                $merokok_sejak =  ' sejak '. $_arr[1];
                echo 'Merokok '.$merokok_bungkus.$merokok_sejak;
            } else {
                $merokok_bungkus = '';
                $merokok_sejak =  '';
               
            }
            ?>
          <br>
            <?php
            $array_item = ['Asma'=>1,
'Emphysema / Bronchitis'=>2,
'Sesak nafas saat istirahat'=>3,
'ISPA dalam 2 minggu'=>4,'Apneu'=>5,'CPAP'=>6];
echo extract_checkbox_val(@$RESP_DISEASE,$array_item);

?>
</td>
        <td>Follow up tentang</td>
        <td><?php $array_item = ['Riwayat memakai alkohol dalam 24 jam terakhir'=>1,
'Penggunaan steroid/kortison dalam 1 thn terakhir'=>2,
'Riwayat pemakaian obat - obat dalam 1 bulan terakhir'=>3,
'Adakah gigi yang goyang / gigi palsu'=>4];
echo extract_checkbox_val(@$FOLLOW_UP,$array_item);
?>
   </td>
    <tr>
    <tr>
        <td>Cardiovascular</td>
        <td>
            <?php
            $array_item = ['Nyeri dada / serangan jantung'=>1,
'Gangguan irama jantung'=>2,
'Pacemaker/Defibrilator'=>3,
'Hypertensi'=>4];
echo extract_checkbox_val(@$CARDIO,$array_item);
?>
</td>
        <td>Masalah Pada Perdarahan</td>
        <td>  <?php
            $array_item = ['Riwayat tranfusi'=>1,
'Riwayat perdarahan yang sulit berhenti'=>2,
'PHIV/AIDS'=>3];
echo extract_checkbox_val(@$MASALAH_PERDARAHAN,$array_item);
?></td>
    <tr>
</table>
<?php include APPPATH.'Views/rajal/prints/inc.print_nyeri.php'; ?>        
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td width="20%">Catatan Khusus Dokter</td>
        <td><?=@$CATATAN_KHUSUS?></td>
        
    </tr>
</table>    
<?php include APPPATH.'Views/rajal/prints/inc.print_penunjang_perawat.php'; ?>
				<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         Dokter Anastesi,<br>
       

         <?php
            if ($DOKTER_AN!='') :
           
						echo '<p>'.$this->simrs->dsp_ttd_large($DOKTER_AN).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($DOKTER_AN).')';
            endif; 
			?>
        </td>
    </tr>
</table><br>
				<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
	  </div>
	 </td>
	</tr>
</tbody>



</table>

	</body>
	</html>
