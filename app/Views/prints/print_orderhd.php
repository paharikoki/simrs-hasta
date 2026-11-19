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
    return redirect()->to(base_url('rawatinap'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        return redirect()->to(base_url('rawatinap'));
        exit();
} else {

    $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
    $qpx = $this->mranap->get_pasien_bykunjungan_ranap($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
        $namapx = $rpx[0]['NAMA'];
        $idxdaftar = $rpx[0]['id_mrs'];
        $idxpasien =  $rpx[0]['id_mr'];
        $nomr= $rpx[0]['no_mr'];
        $cara_masuk= $rpx[0]['cara_masuk'];
        $perujuk = $rpx[0]['perujuk'];
        $nama_perujuk = $rpx[0]['nama_perujuk'];
		    $umur_th = $rpx[0]['umur_thn'];
			  $idkamar = $rpx[0]['id_kamar'];
        $namakamar = $rpx[0]['nama_kamar'];
			 	$kelas= $rpx[0]['kelas'];
				$idunit = $rpx[0]['id_unit'];
        $namaunit = $rpx[0]['nama_unit'];
        
    } else {
        return redirect()->to(base_url('rawatinap'));
        exit();
    }
} 
$id = trim($this->request->getGet('idt'));
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_orderhd set \"PRINT_COUNTER\"=\"PRINT_COUNTER\"+1,\"PRINT_BY\"='".session()->get('idp')."',\"PRINT_DATE\"='".datenow()."' where \"ID\"='".trim($this->request->getGet('idt'))."'"); 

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


        
<?php include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
        &nbsp; &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>PERMINTAAN / ORDER HEMODIALISIS<u></strong></span> 
    </td>
  </tr>
</table>   
<p>&nbsp;</p> 
<?php

$sql2 =$this->mranap->get_orderhd($id);

foreach ($sql2->getResultArray() as $rdata2); 
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$IDRUANG	= !empty($rdata2['IDRUANG']) ? $rdata2['IDRUANG'] : '';
$NOTT	= !empty($rdata2['NOTT']) ? $rdata2['NOTT'] : '';
$TGL	= !empty($rdata2['TANGGAL']) ? $rdata2['TANGGAL'] : '';
$SP = (!empty($rdata2['SP']) OR  @$rdata2['SP']!='') ? $rdata2['SP'] : '';
$SIFAT = !empty($rdata2['SIFAT']) ? $rdata2['SIFAT'] : '';
$GCS = !empty($rdata2['GCS']) ? $rdata2['GCS'] : '';
$TEKANAN_DARAH = !empty($rdata2['TEKANAN_DARAH']) ? $rdata2['TEKANAN_DARAH'] : '';
$TEKANAN_DARAH_DIASTOLE = !empty($rdata2['TEKANAN_DARAH_DIASTOLE']) ? $rdata2['TEKANAN_DARAH_DIASTOLE'] : '';
$SPO2 = !empty($rdata2['SPO2']) ? $rdata2['SPO2'] : '';
$NADI = !empty($rdata2['NADI']) ? $rdata2['NADI'] : '';
$SUHU = !empty($rdata2['SUHU']) ? $rdata2['SUHU'] : '';
$PERNAFASAN = !empty($rdata2['PERNAFASAN']) ? $rdata2['PERNAFASAN'] : '';
$TEKANAN_DARAH = !empty($rdata2['TEKANAN_DARAH']) ? $rdata2['TEKANAN_DARAH'] : '';
$HBSAG = !empty($rdata2['HBSAG']) ? $rdata2['HBSAG'] : '';
$UREUM = !empty($rdata2['UREUM']) ? $rdata2['UREUM'] : '';
$CREATININ = !empty($rdata2['CREATININ']) ? $rdata2['CREATININ'] : '';
$HB = !empty($rdata2['HB']) ? $rdata2['HB'] : '';
$TRANFUSI = (!empty($rdata2['TRANFUSI']) OR  @$rdata2['TRANFUSI']!='')? $rdata2['TRANFUSI'] : '';
$DARAH = (!empty($rdata2['DARAH']) OR  @$rdata2['DARAH']!='') ? $rdata2['DARAH'] : '';
$DOSIS_HD = (!empty($rdata2['DOSIS_HD']) OR  @$rdata2['DOSIS_HD']!='') ? $rdata2['DOSIS_HD'] : '';
$KONSUL_DPJP = (!empty($rdata2['KONSUL_DPJP']) OR  @$rdata2['KONSUL_DPJP']!='') ? $rdata2['KONSUL_DPJP'] : '';
$KELUHAN_SEKARANG = !empty($rdata2['KELUHAN_SEKARANG']) ? $rdata2['KELUHAN_SEKARANG'] : '';
$DIKERJAKAN_JAM = !empty($rdata2['DIKERJAKAN_JAM']) ? dateformatindo($rdata2['DIKERJAKAN_JAM']) : '';
$PERAWAT_HD = !empty($rdata2['PERAWAT_HD']) ? $rdata2['PERAWAT_HD'] : '';
$PERAWAT_UNIT = !empty($rdata2['PERAWAT_UNIT']) ? $rdata2['PERAWAT_UNIT'] : '';
$NADI_NOTE = (!empty($rdata2['NADI_NOTE']) OR  @$rdata2['NADI_NOTE']!='')? $rdata2['NADI_NOTE'] : '';
$LAINNYA = !empty($rdata2['LAINNYA']) ? $rdata2['LAINNYA'] : '';

$CREATED_BY= $rdata2['CREATED_BY'];
$CREATED_DATE=$rdata2['CREATED_DATE'];
 ?>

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
				

<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="15%">Ruang / NO TT </td>
      <td width="35%"><?=$namaunit?> / <?=$namakamar?></td>
			 <td width="15%">Tgl. MRS</td>
      <td><?=dateformatindo($rpx[0]['tgl_mrs'])?> </td>
    </tr>
  </tbody>
</table>

<table width="100%" cellpadding="2" cellspacing="0" border="1">
    <tr>
        <td width="15%">Tgl Order</td>
        <td width="35%"><?=dateformatindo($TGL)?></td>
        <td width="15%">SP</td>
        <td width="35%"><?php $array_item = ['Sudah'=>'1','Belum'=>'0']; echo extract_radio_single_1($SP, $array_item); ?></td>
    </tr>
    <tr>
        <td width="15%">Sifat</td>
        <td width="35%"><?php $array_item = ['Cito'=>'c','Elektif'=>'e']; echo extract_radio_single_1($SIFAT, $array_item); ?></td>
        <td width="15%">GCS</td>
        <td width="35%"><?=$GCS?></td>
    </tr>
</table>
<table width="100%" cellpadding="2" cellspacing="0" border="1">

	 <tr>
        <td colspan="2">Tanda-tanda Vital</td>
      
    </tr>
	<tr>
    <td colspan="2"><table width="100%" cellpadding="2" cellspacing="0" border="1">
        <tr class="border-bottom">
          <td width="15%">Tekanan Darah</td>
          <td width="35%"><?php
			
          echo 'Sistole : '.$TEKANAN_DARAH.' mmHg <br>';
					echo 'Diastole : '.$TEKANAN_DARAH_DIASTOLE.' mmHg <br>';	
          ?>
        </td>
          <td width="15%">Nadi</td>
          <td width="35%"><?php
          echo $NADI.' x/menit <br>';
					$array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
          echo extract_radio_single_1($NADI_NOTE, $array_item);
    
          ?>
           </td>
        </tr>
        <tr>
          <td>RR</td>
          <td><?php
          echo $PERNAFASAN;
          ?>
            x/menit
            </td>
            <td>Suhu</td>
          <td><?php
          echo $SUHU;
          ?>   <sup>&deg;</sup>C</td>
        </tr>
      
        <tr>
          <td>SpO2</td>
          <td><?php
          echo $SPO2;
          ?>
            %</td>
            <td></td>
          <td></td>
        </tr>
		
			
      </table></td>
  </tr>


</table>
<table width="100%" cellpadding="2" cellspacing="0" border="1">
    <tr>
        <td width="15%">HbsAg</td>
        <td width="35%"><?php $array_item = ['Positif'=>'+','Negatif'=>'-']; echo extract_radio_single_1($HBSAG, $array_item); ?></td>
        <td width="15%">Ureum</td>
        <td width="35%"><?=$UREUM?></td>
    </tr>
    <tr>
        <td>Creatinin</td>
        <td><?=$CREATININ?></td>
        <td>Hb</td>
        <td><?=$HB?></td>
    </tr>
    <tr>
        <td>Tranfusi</td>
        <td><?php echo extract_radio_val_1($TRANFUSI,' '); if ($TRANFUSI!=0) {echo ' Labu';} else { echo '';}?> </td>
        <td>Darah</td>
        <td><?php $array_item = ['Siap'=>'1','Belum'=>'0','Berangkat'=>'2']; echo extract_radio_single_1($DARAH, $array_item); ?></td>
    </tr>
    <tr>
        <td>Dosis HD</td>
        <td><?php $array_item = ['Ada'=>'1','Tidak'=>'0']; echo extract_radio_single_1($DOSIS_HD, $array_item); ?></td>
        <td>Konsul DPJP</td>
        <td><?php $array_item = ['Sudah'=>'1','Belum'=>'0']; echo extract_radio_single_1($KONSUL_DPJP, $array_item); ?></td>
    </tr>
    <tr>
        <td>Keluhan saat ini</td>
        <td><?=$KELUHAN_SEKARANG?></td>
        <td>Dikerjakan jam</td>
        <td><?=$DIKERJAKAN_JAM?></td>
    </tr>
    <tr>
        <td>Perawat HD</td>
        <td><?php 
        echo $this->simrs->get_nama_karyawan ($PERAWAT_HD); 
        ?></td>
        <td>Perawat Unit</td>
        <td><?php 
        echo $this->simrs->get_nama_karyawan($PERAWAT_UNIT); 
        ?></td>
    </tr>
    <tr>
        <td>Lain-lain</td>
        <td><?=$LAINNYA?></td>
        <td></td>
        <td></td>
    </tr>
</table>    		

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=dateformatindo($TGL,71)?><br>
        Perawat,<br>
         <?php
            if ($PERAWAT_UNIT!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_large($PERAWAT_UNIT).'</p>';			 
           echo '('.$this->simrs->get_nama_karyawan($PERAWAT_UNIT).')<br>';
            endif; 
			?>

       
        </td>
    </tr>
</table><br>
				<div class="font9"><em>dicetak oleh:<?=$this->session->userdata('user_fullname')?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>



</table>				

</body>
	</html>	