<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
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
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
  return redirect()->to(base_url('igd'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
  return redirect()->to(base_url('igd'));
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
      $namaklinik =  $rpx[0]['namaklinik'];
      $carabayar =  $rpx[0]['carabayar'];
      $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
      $kelompok_pasien =  $rpx[0]['namakelompok'];
      $cara_masuk = $rpx[0]['KDRUJUK'];
      $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
      $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
      
       
    } else {
      return redirect()->to(base_url('igd'));
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_triase_igd set PRINT_COUNTER=PRINT_COUNTER+1,LASTPRINT_BY='".session()->get('idp')."',LASTPRINT_DATE='".datenow()."' where IDXDAFTAR='".trim($this->request->getGet('idx'))."'"); 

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
 
    
          $diag_qry =$this->db->query("select * from t_triase_igd  where IDXDAFTAR='".$idxdaftar."' and STATUSID='1'");
          foreach ($diag_qry->getResultArray() as $dvd);
          $total_rows =$diag_qry->getNumRows();
          $idxterapi	= !empty($dvd['IDXTERAPI']) ? $dvd['IDXTERAPI'] : '';
          $TANGGAL_MASUK = !empty($dvd['TANGGAL_MASUK']) ? $dvd['TANGGAL_MASUK'] : datenow();
          $CREATED_BY = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : '';
          $JAM_MULAI = !empty($dvd['JAM_MULAI']) ? $dvd['JAM_MULAI'] : datenow();
          $JAM_SELESAI = !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : '';
          $JENIS_KEGAWATAN = !empty($dvd['JENIS_KEGAWATAN']) ? $dvd['JENIS_KEGAWATAN'] : '';
          $TRANSPORTASI= !empty($dvd['TRANSPORTASI']) ? $dvd['TRANSPORTASI'] : '';
          $TEKANAN_DARAH= !empty($dvd['TEKANAN_DARAH']) ? $dvd['TEKANAN_DARAH'] : '';
		      $TEKANAN_DARAH_DIASTOLE = !empty( $dvd[ 'TEKANAN_DARAH_DIASTOLE' ] ) ? $dvd[ 'TEKANAN_DARAH_DIASTOLE' ] : '';
          $NADI= !empty($dvd['NADI']) ? $dvd['NADI'] : '';
          $SUHU = !empty($dvd['SUHU']) ? $dvd['SUHU'] : '';
          $PERNAFASAN = !empty($dvd['PERNAFASAN']) ? $dvd['PERNAFASAN'] : '';
          $SPO2 = !empty($dvd['SPO2']) ? $dvd['SPO2'] : '';
          $GDS= !empty($dvd['GDS']) ? $dvd['GDS'] : '';
          $KEADAAN_UMUM= !empty($dvd['KEADAAN_UMUM']) ? $dvd['KEADAAN_UMUM'] : '';
          $GCS= !empty($dvd['GCS']) ? $dvd['GCS'] : '';
          $KELUHAN_UTAMA = !empty($dvd['KELUHAN_UTAMA']) ? $dvd['KELUHAN_UTAMA'] : '';
          $JENIS_PELAYANAN = !empty($dvd['JENIS_PELAYANAN']) ? $dvd['JENIS_PELAYANAN'] : '';
          $ALERGI = !empty($dvd['ALERGI']) ? $dvd['ALERGI'] : '';
          $P1 = !empty($dvd['P1']) ? $dvd['P1'] : '';
          $P2 = !empty($dvd['P2']) ? $dvd['P2'] : '';
          $P3 = !empty($dvd['P3']) ? $dvd['P3'] : '';
          $P4 = !empty($dvd['P4']) ? $dvd['P4'] : '';
          $P5 = !empty($dvd['P5']) ? $dvd['P5'] : '';
          $P0= !empty($dvd['P0']) ? $dvd['P0'] : '';
          $KETERANGAN = !empty($dvd['KETERANGAN']) ? $dvd['KETERANGAN'] : '';
          $KEPUTUSAN = !empty($dvd['KEPUTUSAN']) ? $dvd['KEPUTUSAN'] : '';
          $KEGAWATDARURATAN = !empty( $dvd[ 'KEGAWATDARURATAN' ] ) ? $dvd[ 'KEGAWATDARURATAN' ] : '';
          $JAM_KEPUTUSAN = !empty($dvd['JAM_KEPUTUSAN']) ? dateformatindo($dvd['JAM_KEPUTUSAN'],92) : '';
          $SPESIALIS = !empty($dvd['SPESIALIS']) ? $dvd['SPESIALIS'] : '';
          $NADI_NOTE= !empty($dvd['NADI_NOTE']) ? $dvd['NADI_NOTE'] : '';
        
           include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="0" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
         RM-00a  &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>TRIASE GAWAT DARURAT<u></strong></span> 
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
  <td width="50%">Tanggal dan Jam Masuk Triase : 
    <?php echo dateformatindo($TANGGAL_MASUK,92); ?>
 </td>
 <td width="50%">Jenis Layanan :
    <?php 
    $array_item =['Bedah'=>'1','Non Bedah'=>'2','Kebidanan'=>'3','Anak'=>'4','Psikiatrik'=>'5'];
    echo extract_checkbox_val($JENIS_PELAYANAN,$array_item);
	?>
 </td>
</tr>
<tr>
<td width="50%"> Cara Masuk : 
<?=get_jenis_rujukan($cara_masuk)?>
  
 </td>
 <td width="50%">
  Transportasi ke IGD : 
<?php
echo  get_jenis_transportasi($TRANSPORTASI);
?>

</td>
</tr>
</table>  
 
<table width="100%" border="1" cellspacing="0" cellpadding="2" class="font11">
<tr>
 <td width="20%">Keluhan Utama</td>
 <td><?php echo $KELUHAN_UTAMA; ?></td>    
</tr>
<tr>
 <td width="20%">Alergi</td>
 <td><?php 
     
     echo str_replace(array('0','1|'),array('Tidak','Ya : '),$ALERGI); ?></td>   
</tr>
<tr>
<td width="20%">Pemeriksaan Fisik</td>
 <td>
   <p>Keadaan Umum : <?php echo $KEADAAN_UMUM; ?></p>
   GCS : <?php echo $GCS; ?>
 </td>   
</tr>
<tr>
<td width="20%">Tanda-tanda Vital</td>
 <td>
 <table width="90%" border="0" cellpadding="0" cellspacing="0" class="font11">
             <tr class="border-bottom">
                 <td width="15%">Tekanan Darah</td>
                 <td width="35%"><?php
			
          echo 'Sistole : '.$TEKANAN_DARAH.' mmHg <br>';
					echo 'Diastole : '.$TEKANAN_DARAH_DIASTOLE.' mmHg <br>';	
          ?></td>
                 <td width="15%">RR</td>
                 <td><?php
     echo $PERNAFASAN;
     ?> x/menit</td>
             </tr>
             <tr>
                 <td>Nadi</td>
                 <td><?php
     echo $NADI;
     ?> x/menit ( 
     <?php 
     echo $NADI_NOTE=='1'?'Reguler':'Ireguler'; 
     ?> )
     </td>
                 <td>SpO2</td>
                 <td><?php
     echo $SPO2;
    
     ?> %</td>
             </tr>
             <tr>
                 <td>Suhu</td>
                 <td><?php
     echo $SUHU;
     ?> <sup>&deg;</sup>C</td>
                 <td>GDS</td>
                 <td><?php
     echo $GDS;
     ?> Mg/dl</td>
             </tr>
            
         </table>
 </td>   
</tr>
</table>  
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
<?php
   $_lvl_cetak = $JENIS_KEGAWATAN;
   $_kat_cetak = kategori_triase($_lvl_cetak);
?>
<tr>
 <td width="20%">Jenis Kegawatan</td>
 <td style="background-color: <?=$_kat_cetak['bgcolor']?>;color: <?=$_kat_cetak['fontcolor']?>;font-weight:bold"><?php
   echo label_triase($_lvl_cetak).' - '.$_kat_cetak['kategori'];
   ?></td>
</tr>
 </table>
 <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
 <?php
$_nilai_cetak = ['P1'=>$P1,'P2'=>$P2,'P3'=>$P3,'P4'=>$P4,'P5'=>$P5,'P0'=>$P0];
if (isset($_nilai_cetak[$_lvl_cetak])) :
?>
<tr>
 <td class="font12 bold" align="center" style="background-color: <?=$_kat_cetak['bgcolor']?>;color: <?=$_kat_cetak['fontcolor']?>"><?=strtoupper(label_triase($_lvl_cetak))?> - <?=strtoupper($_kat_cetak['kategori'])?></td>
</tr>
<tr>
 <td> <strong><?=$_kat_cetak['uraian']?></strong><br>
   <?php
   echo extract_checkbox_val($_nilai_cetak[$_lvl_cetak],indikator_triase($_lvl_cetak));
   ?>
   </td>
</tr>
<?php
endif;
?>
</table>  

<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">

<tr> 
 <td width="20%">Kriteria Kegawat daruratan sesuai Perpres No 82 Th 2018</td>
 <td><?php
 $array_item = ['Mengancam nyawa, membahayakan diri dan orang lain / lingkungan'=>1,
 'Adanya gangguan pada jalan nafas, pernafasan dan sirkulasi'=>2,
 'Adanya Penurunan kesadaran'=>3,
 'Adanya gangguan hemodinamik'=>4,
 'Memerlukan tindakan segera'=>5];
 echo extract_checkbox_val($KEGAWATDARURATAN,$array_item) ;
 ?></td>
</tr>
<tr> 
 <td width="20%">Keterangan Lain</td>
 <td><?php
 echo  $KETERANGAN;
 ?></td>
</tr>
<tr>
 <td width="20%">Keputusan</td>
 <td><?php
   echo '<div class="col-sm-4 radio-inline">Jam :'.$JAM_KEPUTUSAN.'</div>';
   $array_item =['Ruang Resusitasi IGD'=>'1','Ruang Non Resusitasi IGD'=>'2','Klinik 24 Jam IGD'=>'3'];
   echo extract_checkbox_val($KEPUTUSAN,$array_item);
   ?></td>
</tr>

</table>  <br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
         PPA,<br>
       

         <?php
            if ($CREATED_BY!='') :
         		echo '<p>'.$this->simrs->dsp_ttd_large($CREATED_BY).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($CREATED_BY).')';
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
