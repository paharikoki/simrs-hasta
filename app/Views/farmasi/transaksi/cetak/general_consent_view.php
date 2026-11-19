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
   echo 'no data';
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        echo 'no data';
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
       echo 'no data';
        exit();
    }
} 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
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
 include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="0" cellspacing="0" class="font11">
 <tr> 
    <td align="right">
          &nbsp; &nbsp;
    </td>
 </tr>
<tr>
  <td align="center">
        <span class="font14" align="center"><strong><u>FORMULIR PERSETUJUAN UMUM (GENERAL CONSENT) <br>  UNTUK PENERIMA PELAYANAN KESEHATAN<u></strong></span> 
  </td>
</tr>
</table>   
<p>&nbsp;</p>  
</div>
<table width="100%">
<thead>
		<tr>
			<td>
				<div class="page-header-space"></div>
			</td>
		</tr>
</thead>
<tbody>
	<tr>
    <td>  
      <div class="page"> 
      <table width="100%" border="0" cellpadding="1" cellspacing="0" class="font11">
               <tr>
                  <td width="3%">&nbsp;</td>
                  <td colspan="2">Yang bertanda tangan dibawah ini :</td>
                </tr>
                <tr>
                  <td width="3%">&nbsp;</td>
                  <td width="16%">Nama</td>
                  <td width="81%">: <?=$rpx[0]['PJ_NAMA']?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td width="16%">Hubungan</td>
                  <td width="81%">: <?php 
                  if ($rpx[0]['PJ_HUBUNGAN']!='' OR $rpx[0]['PJ_HUBUNGAN']!=0) {
                    $qhub=$this->mapp->qhubungankeluarga($rpx[0]['PJ_HUBUNGAN']);
                    $rhub = $qhub->getRowArray();
                    echo $rhub['HUBUNGAN'];
                  }
                
                  
                  ?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td width="16%">Alamat</td>
                  <td width="81%">: <?=$rpx[0]['PJ_ALAMAT']?></td>
                </tr>
                 <tr>
                  <td>&nbsp;</td>
                  <td colspan="2">Sebagai penanggung jawab dari :</td>
                </tr>
                <tr>
                  <td width="3%">&nbsp;</td>
                  <td width="16%">No. RM</td>
                  <td width="81%">: <?=$nomr?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td width="16%">Nama Pasien</td>
                  <td width="81%">: <?=$namapx?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td width="16%">Tanggal Lahir</td>
                  <td width="81%">: <?=dateformatindo($rpx[0]['TGLLAHIR'],71)?> (<?=$umur_th?>)</td>
                </tr>
                 <tr>
                  <td>&nbsp;</td>
                  <td width="16%">Alamat</td>
                  <td width="81%">: <?=$rpx[0]['ALAMAT']?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td width="16%">Klinik</td>
                  <td width="81%">: <?=$namaklinik?></td>
                </tr>
              </table>   
      <ol style="margin-left:-5px;">
              <li>Hak dan Kewajiban sebagai pasien : Dengan menandatangani dokumen ini saya mengakui bahwa pada proses pendaftaran untuk mendapatkan perawatan di RSK Bedah Hasta Husada telah mendapat informasi tentang hal - hak dan kewajiban saya sebagai pasien.</li>
              <li>Saya menyetujui dan memberikan persetujuan untuk dirawat di RSK Bedah Hasta Husada dan dengan ini saya meminta dan memberikan kuasa kepada RSK Bedah Hasta Husada, dokter dan perawat, didampingi oleh pegawai RSK Bedah Hasta Husada untuk memberikan asuhan perawatan, pemeriksaan fisik yang dilakukan oleh dokter dan perawat dan melakukan prosedur diagnostik, radiologi dan atau terapi dan tatalaksana sesuai pertimbangan dokter yang diperlukan atau disarankan pada perawatan saya. Hal ini mencakup seluruh pemeriksaan dan prosedur diagnostik rutin, termasuk x-ray, pemberian dan atau penyuntikan produk farmasi dan obat - obatan, pemasanganalat kesehatan (kecuali yang membutuhkan persetujuan khusus) dan pengambilan darah untuk pemeriksaan laboratorium atau pemeriksaan patologi.</li>
              <li>Saya setuju RSK Bedah Hasta Husada wajib menjamin kerahasiaan informasi medis saya baik untuk kepentingan perawatan dan pengobatan, pendidikan maupun penelitian kecuali saya mengungkapkan sendiri atau orang lain yang saya beri kuasa untuk itu (orang tua kandung / suami istri / kakak / adik saya).</li>
              <li>Saya memberi kuasa kepada RSK Bedah Hasta Husada untuk menjaga privasi dan kerahasiaan penyakit saya selama dalam perawatan.</li>
              <li>Saya menyetujui jika suatu saat dokumen rekam medis digunakan untuk pendidikan dan penelitian, sepanjang tidak menyebut identitas dan sesuai dengan peraturan perundangan yang berlaku</li>
              <li>Saya menyetujui data rekam medik yang dipersyaratkan oleh pihak penjamin (asuransi kesehatan) sebagai lampiran klaim oleh RSK Bedah Hasta Husada.</li>
              <li>Saya menyatakan bahwa saya telah menerima informasi tentang adanya tatacara mengajukan dan mengatasi keluhan terkait pelayanan medik yang diberikan terhadap diri saya. Saya setuju untuk mengikuti tatacara mengajukan keluhan sesuai prosedur yang ada.</li>
              <li>Saya menyatakan setuju, baik sebagai wali atau sebagai pasien, bahwa sesuai pertimbangan pelayanan yang diberikan kepada pasien, maka saya wajib untuk membayar total biaya perawatan yang diberikan  sesuai acuan biaya dan ketentuan RSK Bedah Hasta Husada dengan jaminan atau pribadi.</li>
              <li>Saya mengijinkan petugas RSK Bedah Hasta Husada untuk memfoto pasien guna keperluan identifikasi.</li>
              <li>Melalui dokumen ini, saya menegaskan kembali bahwa saya mempercayakan kepada semua tenaga kesehatan RSK Bedah Hasta Husada untuk memberikan perawatan, diagnostik dan terapi kepada saya sebagai pasien  rawat jalan  termasuk semua pemeriksaan penunjang yang dibutuhkan untuk pengobatan dan tindakan yang aman.</li>
             
            </ol>            
            <p>&nbsp; &nbsp;Dengan ini saya menyatakan bahwa saya telah menerima dan memahami informasi sebagaimana diatas dan menyetujuinya.</p>
            <table width="80%" border="0" align="center" cellpadding="2" cellspacing="0" class="font12">
              <tr>
                <td width="64%"><div align="right">Kepanjen, tanggal :</div></td>
                <td width="36%"><?=dateformatindo($rpx[0]['JAMREG'],71)?></td>
              </tr>
              <tr>
                <td><div align="right">Jam :</div></td>
                <td><?=dateformatindo($rpx[0]['JAMREG'],10)?></td>
              </tr>
            </table>
            <br>
            <table width="80%" border="0" align="center" cellpadding="0" cellspacing="0" class="font12">
            
              <tr valign="top">
              <td width="10%">
               
                </td>
                <td width="25%"><div align="center">Pasien / Keluarga / <br>
                Penanggung Jawab</div></td>
                <td width="25%"><div align="center">Pemberi</div></td>
              </tr>
              <tr>
              <td width="10%" align="center">
                  ID PASIEN<br>
                  <img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="120"/>
                </td>
                <td width="25%"><div align="center">
                  <?=$this->simrs->dsp_ttd_pasien($rpx[0]['IDXPASIEN'])?>
                  <br>
                  (<?=$rpx[0]['PJ_NAMA']?>)
                </div></td>
                <td width="25%"><div align="center">
                <?=$this->simrs->dsp_ttd_large(session()->get('idp'))?> <br> (<?=$this->simrs->get_nama_karyawan(session()->get('idp'))?>)  </div>
               
              </td>
              </tr>
            </table>
            <br>
            <div class="font9"><em>dicetak oleh:<?=session()->get('nama');?> tgl. <?=datenow()?> </em></div>
      </div>
   
    </td>
	</tr>
</tbody>
</table>
</body>
</html>
