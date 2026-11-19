<?php 
 $this->db =db_connect();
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
	  $khash=trim($this->request->getGet('khash'));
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
        $tgl_mrs = $rpx[0]['tgl_mrs'];
			 	$umur_th = $rpx[0]['umur_thn'];
			  $nama_kamar = $rpx[0]['nama_kamar'];
			  $kdpoly = $rpx[0]['id_kamar'];
			
			$qdiag = $this->mrajal->asbidan($idxpasien,$idxdaftar,'RM-03');
			$rdiag = $qdiag->getResultArray();
			$tb = @$rdiag[0]['TINGGI_BADAN'];
			$bb =  @$rdiag[0]['BERAT_BADAN'];
		
			
    } else {
      return redirect()->to(base_url('rawatinap'));
      exit();
    }
} 

$delimiter_space = '&nbsp;  &nbsp; &nbsp; ';
if ($this->request->getGet('khash',true) && trim($this->request->getGet('khash'))!='') {
$q = $this->mrajal->terapi_obat1($idp,$idx,$khash);
$q1 = $this->mrajal->terapi_obat_racikan1($idp,$idx,$khash);
} else { $q = $this->mrajal->terapi_obat($idp,$idx);
$q1 = $this->mrajal->terapi_obat_racikan($idp,$idx);
}

foreach ($q->getResultArray() as $rd);
foreach ($q1->getResultArray() as $rd1);
$created_by =  (trim(@$rd['CREATED_BY'])!='')?@$rd['CREATED_BY']:@$rd1['CREATED_BY'];
$tgl_resep = 	(trim(@$rd['CREATED_DATE'])!='')?dateformatindo(@$rd['CREATED_DATE'],71):dateformatindo(@$rd1['CREATED_DATE'],71);
?> 
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>
@page {
  margin-left: 0.5cm;
	margin-right: 0.5cm;
}

</style>

<script type="text/javascript">
var lama = 100000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()" >
<!-- <body> -->
<page size="A4">
<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
  <tbody>
    <tr>
      <td width="70%" valign="top"><table width="100%" border="0" class="font10" cellpadding="2" cellspacing="2">
        <tr>
            <td width="15%" align="center" valign="top"><img class="brand-image" alt="" src="<?=UPLOAD_URL?>images/logo/logo_rs.png" height="50"></td>
            <td align="center" valign="top">
							<div align="right">FU 024 &nbsp; &nbsp;</div>
							<table width="90%" border="0"  class="font10" cellpadding="2" cellspacing="2" align="right">
  <tbody>
    <tr>
      <td width="15%">Tgl. Resep</td>
      <td idth="85%"><?=$tgl_resep?></td>
    </tr>
    <tr>
      <td width="10%">Nama Dokter</td>
      <td><?=$this->simrs->get_nama_karyawan($created_by)?></td>
    </tr>
  </tbody>
</table>
</td>
            </tr>
      </table>
       <hr noshade color="#666666">
       <table width="100%" class="font11" cellspacing="0" cellpadding="2" border="0">
         <?php
	  if ($q->getNumRows() > 0 ) {
      foreach ($q->getResultArray() as $row) {
		  //$row['CREATED_BY']
		  if (trim($row['NAMA_OBAT'])!='') :
      ?>
         <tr valign="top">
      <td>
     <!-- <p><strong class="font14">R/</strong>   <?=$row['NAMA_OBAT']?> | <?=$row['JUMLAH_HARI']?> X <?=$row['JUMLAH_DOSIS']?> | <?=$row['JUMLAH']?> |  <?=$row['SIGNA']?> |<?=$row['RUTE']?> | <?=$row['WAKTU']?> </p>-->
     
  <p><strong class="font14">R/</strong>   <?=$row['NAMA_OBAT']?>  NO. <?=number2roman($row['JUMLAH'])?> <br>
  <?=$delimiter_space?> S. <?=$row['SIGNA']?> <?=$row['RUTE']?> <?=$row['WAKTU']?> <br>
  
  ----------------------------------------------------------------- <?=$this->lapp->dsp_ttd_small($row['CREATED_BY'])?>
  
  </p>

      <td>
      </tr>
      <? endif; } } ?>
       <?php
	  if ($q1->getNumRows() > 0 ) {
      foreach ($q1->getResultArray() as $row1) {
		    if (trim($row1['NAMA_OBAT'])!='') :
      ?>
      <tr valign="top">
      <td>
  <p><strong class="font14">R/</strong>   <?php //echo nl2br(str_replace(['#'],[' + '],$row1['NAMA_OBAT']));
   $_nama_obat = explode('#', $row1['NAMA_OBAT']);
   $_dosis_obat = explode('#', $row1['JUMLAH_DOSIS']);
   $_satuan_obat = explode('#', $row1['CATATAN']);
  
  for ($i=0; $i < count($_nama_obat); $i++) {
  if ($i==0) {
    echo ' ';
  } else {
    echo $delimiter_space;
  }
  echo $_nama_obat[$i].', '.$_dosis_obat[$i].' '.$_satuan_obat[$i].' <br> ';
  }
  echo $delimiter_space;
  ?>
  <br> <?=$row1['BENTUK_RACIKAN']?> NO. <?=number2roman($row1['JUMLAH'])?> <br>
  <?=$delimiter_space?> S. <?=$row1['SIGNA']?> 
  <br>
 
  ----------------------------------------------------------------- <?=$this->lapp->dsp_ttd_small($row1['CREATED_BY'])?>
  </p>

      <td>
      </tr>
      <? endif; } } ?>
    </table>
				<table width="100%" border="0"  class="font10">
  <tbody>
    <tr valign="top">
      <td width="70%"><table width="100%" border="0">
  <tbody>
    <tr>
      <td width="20%">No.RM</td>
      <td width="80%"> <?=$nomr?></td>
    </tr>
    <tr>
      <td>Nama Pasien</td>
      <td> <?=$namapx?></td>
    </tr>
    <tr>
      <td>Alamat</td>
      <td><?=$rpx[0]['alamat']?> <?=$rpx[0]['kecamatan']?>, <?=$rpx[0]['kabupaten']?></td>
    </tr>
    <tr>
      <td>Tgl Lahir</td>
      <td>  <?=dateformatindo($rpx[0]['tgl_lahir'],71)?></td>
    </tr>
    <tr>
      <td>Umur / TB / BB</td>
      <td><?=$rpx[0]['umur']?> / <?=$tb?> cm / <?=$bb?> kg</td>
    </tr>
    <tr>
      <td>Kamar/ Kelas</td>
      <td><?=$nama_kamar?> / <?=$rpx[0]['kelas']?></td>
    </tr>
    <tr>
      <td>Alergi</td>
      <td> <?php echo $this->lapp->get_alergi($idp); ?></td>
    </tr>
    <tr>
      <td>Cara Bayar</td>
      <td> <?php if ($rpx[0]['pembayaran']=='Sendiri') {
					$carabayar = 'Bayar Sendiri';
				} else if ($rpx[0]['pembayaran']=='Kerja Sama'){
					if ($rpx[0]['admission']!='') {
						$carabayar = $rpx[0]['admission'];
					} else if($rpx[0]['asuransi']!='') {
						$carabayar = $rpx[0]['asuransi'];
					} else if ($rpx[0]['asuransi']=='' AND $rpx[0]['admission']==''){
						$carabayar =$rpx[0]['instansi'];
					}
				}

                if ($carabayar=='BPJS' OR $carabayar=='COVID') {
                   echo  $carabayar.'(No Kartu:'.substr_replace($rpx[0]['no_bpjs'],'***',-5).', Kelas:'.$rpx[0]['kelas_bpjs'].')';   
                } else {
                    echo $carabayar;
                }
                ?></td>
    </tr>
  </tbody>
</table>
</td>
      <td width="50%"><table width="100%" border="1" cellpadding="2" cellspacing="2"  class="font10">
  <tbody>
    <tr>
      <td width="70%" align="center">Telaah</td>
      <td width="15%" align="center">Ada</td>
      <td width="15%" align="center">Tidak</td>
    </tr>
    <tr>
      <td>Nama Obat,</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Rute, dosis</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Alergi</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Interaksi</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Duplikasi</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
</td>
    </tr>
  </tbody>
</table>
	<hr>
				<p class="font10 bold">Kontrol Penyiapan Resep </p>
				<table width="100%" border="1" cellpadding="2" cellspacing="2" class="font10">
  <tbody>
    <tr>
      <td width="15%">Jam Terima</td>
      <td width="35%">&nbsp;</td>
      <td width="15%">Penyiapan</td>
      <td width="35%">&nbsp;</td>
    </tr>
    <tr>
      <td>Jam Penyerahan</td>
      <td>&nbsp;</td>
      <td>Penyerahan</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Telaah</td>
      <td>&nbsp;</td>
      <td>No HP</td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
       <p class="font10">
         -- Semoga Lekas Sembuh --
       </p>     </td>
      <td width="50%" valign="top">
	  <? include APPPATH."Views/prints/cek_kelengkapan_resep_view.php"; ?>
	  <br>
	  ID PASIEN <br><img alt="<?=$idp?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idp?>" width="100" align="left" hspace="3"/> <em>dicetak oleh : <?=$this->session->userdata('user_fullname')?> tgl. <?=date('Y-m-d H:i:s')?> </em></td>
    </tr>
  </tbody>
</table>
 </page> 
</body>
</html>
<?php 
if ($this->request->getGet('idp',true) &&  $this->request->getGet('idx',true) && $_GET['print']=='ok' && $q->getNumRows() > 0) {
  $this->db->query("update t_terapi_obat set \"LAST_PRINT_BY\"='".session()->get('idp')."',\"PRINT_COUNTER\"=\"PRINT_COUNTER\"+1 where \"KHASH\"='".$khash."'"); 
 }
 if ($this->request->getGet('idp',true) &&  $this->request->getGet('idx',true) && $_GET['print']=='ok' && $q1->getNumRows() > 0) {
  $this->db->query("update t_terapi_obat_racikan set  \"LAST_PRINT_BY\"='".session()->get('idp')."',\"PRINT_COUNTER\"=\"PRINT_COUNTER\"+1 where \"KHASH\"='".$khash."'"); 
 }

?>