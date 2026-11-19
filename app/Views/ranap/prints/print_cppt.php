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
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_cppt_ranap set \"PRINT_COUNTER\"=\"PRINT_COUNTER\"+1,\"PRINT_BY\"='".$this->session->userdata('user_id')."',\"PRINT_DATE\"='".datenow()."' where \"IDXDAFTAR\"='".trim($this->request->getGet('idx'))."'"); 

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
        RM-6 &nbsp; &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>CATATAN PERKEMBANGAN PASIEN TERINTEGRASI<u></strong></span> 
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
				

<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="15%">Ruang / NO TT </td>
      <td width="35%"><?=$namaunit?> / <?=$namakamar?></td>
			 <td width="15%">Tgl MRS</td>
      <td><?=dateformatindo($rpx[0]['tgl_mrs'])?></td>
    </tr>
  </tbody>
</table>
				
				
<?php
 $i=1;
  $qt = $this->db->query("SELECT *
		  FROM t_cppt_ranap
		  WHERE \"IDXDAFTAR\"='".$idxdaftar."' and \"IDXPASIEN\"='".$idxpasien."' and \"STATUSID\"='1' order by \"CREATED_DATE\" ASC,\"ID\" ASC");
		  ?>
  <table width="100%" border="1" cellspacing="0" cellpadding="2" class="font11">
<thead>
    <tr>
      <th width="5%">TANGGAL</th>
      <th width="5%">PROFESIONAL PEMBERI ASUHAN (PPA)</th>
     <th width="50%">HASIL ASESMEN DAN PEMBERIAN PELAYANAN</th>
     <th width="20%">INSTRUKSI PPA
(TERMASUK PASCA BEDAH)</th>
       <th width="20%">REVIEW DAN VERIFIKASI DPJP</th>  
    </tr>
    </thead>
      <tbody>
    <? foreach ($qt->getResultArray() as $rt) : ?>
    <tr valign="top" bgcolor="<? if (trim($rt['CATATAN_DPJP_DATE'])!='') { echo '#eaeaea'; }?>">
    
      <td><?=$rt['CREATED_DATE']?></td>
        <td><?=$rt['PROFESI']?></td>
     <td>
   <?php 
	  if (trim($rt['CATATAN_DPJP'])!='') {
		 echo '<strong>CATATAN / NOTASI DPJP :</strong><br>'. $rt['CATATAN_DPJP'].'<br>';   
		 
		echo  '<div class="text-right">	'.$this->lportal->get_ttd1($rt['CATATAN_DPJP_ID']).'
		</div>';
	  
    
	  } else {
      if (trim($rt['PROFESI'])=='9') {
        echo '<strong>A :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_S']).'<br>'; 
        echo '<strong>D :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_O']).'<br>'; 
        echo '<strong>I :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_A']).'<br>'; 
        echo '<strong>ME :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_P']).'<br>'; 
        } else {
        echo '<strong>S :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_S']).'<br>'; 
        echo '<strong>O :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_O']).'<br>'; 
        echo '<strong>A :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_A']).'<br>'; 
        echo '<strong>P :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_P']).'<br>'; 
       } 
	 ?>
     <div class="align-right">	<? echo $this->lapp->dsp_ttd_small($rt['CREATED_BY']);
		?></div>
       <?php } ?> 
     </td>
   
      <td>   <? echo $rt['INSTRUKSI']; ?>
	 </td> 
        <td>
           <?php
	  
		if ($rt['VERIFIKASI']=='1') {
        echo 'Telah dibaca dan diperiksa kebenarannya oleh';
		echo $this->lapp->dsp_ttd_small($rt['VERIFIKASI_ID']);
		echo dateformatindo($rt['VERIFIKASI_DATE']); 
		
		} else { 
		
		echo 'Belum Diverifikasi'; 
		
		} 
		
		
		?>
        </td>
    </tr>
      <? $i++; endforeach; ?>
  </tbody>

</table>

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
         Kepanjen, <?=date('d-m-Y')?><br>
       
       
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