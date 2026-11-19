<?php 

use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();

$idp = trim($this->request->getGet('idp'));
$norawat = trim($this->request->getGet('norawat'));

$q_pasien = $this->mrajal->get_pasien_bykunjungan_1($idp,$norawat);
		foreach ($q_pasien->getResultArray() as $userdata) 	
    $nomr=$userdata['NOMR'];
    $idxdaftar=$userdata['IDXDAFTAR'];
    $idxpasien=$userdata['IDXPASIEN'];
    $kdpoly=$userdata['KDPOLY'];
    $namaklinik=$userdata['namaklinik'];
    $kddokter=$userdata['KDDOKTER'];
    $tglreg=$userdata['TGLREG'];
    $kdcarabayar = $userdata['IDCARABAYAR'];
    $kdrujuk = $userdata['KDRUJUK'];
    $namapasien=$userdata['NAMA'];
    $is_baru = $userdata['PASIENBARU'];
    $jenis_kasus = $userdata['JENISKASUS'];	

  
  $rs = $this->mreg->qbillrajal_status($idp,$norawat,'BELUM');
  if ($rs->getNumRows() > 0 ) { 

?> 
<html>
<style type="text/css">
.font12 { font-family:Arial, Helvetica, sans-serif; font-size:16px; color:#000000; }
.font14 { font-family:Arial, Helvetica, sans-serif; font-size:14px; color:#000000; }
.font12 { font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#000000; }
.font11 { font-family:Arial, Helvetica, sans-serif; font-size:11px; color:#000000; }
.font10 { font-family:Arial, Helvetica, sans-serif; font-size:10px; color:#000000; }

/*page[size="A4"] {
  background: white;
  width: 10cm;
  height: 21cm;
  display: block;
  margin: 0 auto;
  margin-bottom: 0.5cm;
  /*box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
}
@media print {
  body, page[size="A4"] {
    margin: 1px;
    box-shadow: 0;
  }
}*/
@page {
    margin-left: 5px;
	margin-right: 5px;
}
</style>

<script type="text/javascript">
var lama = 30000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()">
<!-- <body> -->
<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
  <tbody>
    <tr>
      <td width="50%" valign="top"><page size="A4">
        <table width="100%" border="0" class="font11" cellpadding="2" cellspacing="2">
          <tr>
            <td width="20%" align="left" valign="top"><img src="<?=STATIC_PATH?>img/BankMandiriLogo.png" width="70" align="absmiddle"><br>
            <? echo date("d/m/Y"); ?>
            </td>
            <td width="25%" align="center" valign="top"> <p class="font12" align="center"><strong><u>BUKTI PEMBAYARAN</u><br>
            <?php
	?>
     NO. <?=$norawat?><br></strong>
            </p></td>
            <td width="55%" valign="top"><img src="<?=UPLOAD_URL?>images/logo/<?=LOGO_KECIL?>" height="50" align="left" vspace="5" hspace="10">
<span class="font10"><strong><?=METATITLE?></strong></span><br>
<span class="font10"><?=CONTACT_ADDRESS?>, Telp. <?=CONTACT_PHONE?>, Fax. <?=CONTACT_FAX?><br>
email : <?=CONTACT_EMAIL?></span></td>
          </tr>
        </table>
  
  <?php
  $i=1;
  
  ?>    
  <table width="100%" border="0" cellspacing="0" cellpadding="2">
    <tbody>
      <tr>
        <td width="50%" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
          <tbody>
            <tr>
              <td width="25%">No Rekening</td>
              <td>: ..........</td>
              </tr>
            <tr>
              <td width="25%">Nama Pemilik Rekening</td>
              <td>: Bendahara Penerima <?=METATITLE?></td>
              </tr>
            <tr>
              <td width="25%">Nama Penyetor</td>
              <td>: Ybs</td>
              </tr>
            <tr>
              <td width="25%">Klinik Tujuan</td>
              <td>: <?=$userdata['namaklinik']?></td>
            </tr>
            <tr>
              <td width="25%">No RM</td>
              <td>:
                <?=$nomr?></td>
            </tr>
            <tr>
              <td width="25%">Nama Pasien</td>
              <td>: <?=html_decode($namapasien)?></td>
            </tr>
          </tbody>
        </table>
          <br>
          <table width="100%" border="0" cellspacing="0" cellpadding="2" class="font10">
            <tbody>
              <tr>
                <td>Ket :</td>
              </tr>
              <tr>
                <td>- Untuk rincian penunjang resep obat di print tersendiri sebagai lampiran pada formulir setoran</td>
              </tr>
              <tr>
                <td>- Transaksi sah apabila Slip penyetoran ini divalidasi dan dibubuhi tanda tangan teller, lembar 1 untuk Bank</td>
              </tr>
              <tr>
                <td>- Lembar 2,3 untuk Rumah Sakit (Keuangan, Layanan Penunjang/Obat). Lembar 4 Untuk Penyetor</td>
              </tr>
            </tbody>
          </table></td>
        <td width="50%" valign="top"><table width="98%" border="1" align="center" cellspacing="0" class="font11" id="data">
        <thead>
          <tr>
            <th width="3%">NO </th>
            <th width="77%">Nama Jasa</th>
            <th width="20%">Jumah(Rp)</th>
          </tr>

        </thead> 
        <tbody>
        <?php
		    $subtotal = 0; $total_biaya = 0;
        foreach ($rs->getResultArray() as $row) {
			  $subtotal = ($row['TARIFRS']*$row['QTY'])-$row['KERINGANAN'];
        ?>
          <tr>
              <td width="3%"><?=$i?></td>
              <td width="77%"><?=$row['nama_jasa']?></td>
              <td width="20%" align="right"><?=numformat($subtotal)?></td>
          </tr>

        <?php 
          $i++; 
          $total_biaya = $total_biaya + $subtotal;
        }
        ?>
          
        </tbody>
<tr>
  <td colspan="2" align="center"><strong>Total yang dibayarkan</strong></td>
  <td width="20%" align="right"><?=numformat($total_biaya)?></td>
</tr>
          
    </table>
         <div class="font11"> 
          <strong>Terbilang :</strong><br>
          <em><?=Terbilang($total_biaya)?> rupiah</em><br></div>
          <table width="90%" border="0" align="center" cellpadding="2" cellspacing="0" class="font10">
            <tbody>
              <tr>
                <td width="30%">Verifikasi</td>
                <td width="30%">&nbsp;</td>
                <td width="30%">&nbsp;</td>
              </tr>
              <tr>
                <td width="30%" align="center">Keuangan</td>
                <td width="30%" align="center">Teller</td>
                <td width="30%" align="center">Penyetor</td>
              </tr>
              <tr>
                <td width="30%"><p>&nbsp;</p>
                  <p>&nbsp;</p></td>
                <td width="30%">&nbsp;</td>
                <td width="30%">&nbsp;</td>
              </tr>
              <tr>
                <td width="30%" align="center">........................................</td>
                <td width="30%" align="center">........................................</td>
                <td width="30%" align="center">........................................</td>
              </tr>
            </tbody>
          </table></td>
      </tr>
    </tbody>
  </table>
 </page>      
</body>
</html>
<? }
else  {
echo 'Semua Transaksi Sudah Dibayar Lunas';
}
?>