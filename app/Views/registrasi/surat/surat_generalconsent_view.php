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
 <script src="<?=PLUGIN_URL?>jquery/jquery.min.js"></script>
	<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>imgnotes.min.css">

<?php 
$koderm = '';
if (strlen($this->request->getGet('ida'))>'9' OR ctype_digit($this->request->getGet('ida'))==FALSE) {
  return redirect()->to(base_url('registrasi/datapasienrawatinap'));
    exit();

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
$ida = trim($this->request->getGet('ida'));
$query = $this->mranap->get_pasien_ranap($ida);
$rpx = $query->getResultArray();
$idxdaftar = $rpx[0]['IDXDAFTAR'];
$idxpasien = $rpx[0]['IDXPASIEN'];
$nomr = $rpx[0]['NOMR'];
$tglreg= date('Y-m-d',strtotime($rpx[0]['TGLREG']));
if ($query->getNumRows() > 0 ) {
?>

<div class="page-header">

        
<?php include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right"> <?=$koderm?>
    </td>
 </tr>
 <tr>
            <td align="center"><span class="font14"><u><strong>SURAT GENERAL CONSENT</strong></u></span><u><strong><br>
            FORMULIR PERSETUJUAN UMUM UNTUK PENERIMA PELAYANAN KESEHATAN
           </strong></u></td>
          </tr>
          
  <tr>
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
      <table width="100%" border="0" class="font12">
       
            <td><br>
              <table width="94%" border="0" cellpadding="2" cellspacing="0" class="font12">
              <tr>
                  <td width="4%">&nbsp;</td>
                  <td colspan="2">Yang bertanda tangan dibawah ini :</td>
                </tr>
                <tr>
                  <td width="4%">&nbsp;</td>
                  <td width="24%" valign="top">Nama </td>
                  <td width="72%" valign="top">: <?=$rpx[0]['PJ_1']?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td valign="top">Hubungan</td>
                  <td valign="top">: <?php $qh = $this->mapp->qhubungankeluarga(@$rpx[0]['HUBPJ_1']); 
                  $rh = $qh->getRow();
                  echo $rh->HUBUNGAN;
                  ?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td valign="top">Alamat</td>
                  <td valign="top">: <?=$rpx[0]['ALAMATPJ_1']?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td colspan="2" valign="top">Sebagai penanggung jawab dari :</td>
                </tr>
              </table>
              <table width="94%" border="0" cellpadding="2" cellspacing="0" class="font12">
                <tr>
                  <td width="4%">&nbsp;</td>
                  <td width="24%">No. RM</td>
                  <td width="72%">: <?=$nomr?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>Nama Pasien</td>
                  <td>: <?=html_decode($rpx[0]['namapasien'])?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>Tanggal Lahir</td>
                  <td>: <?=dateformatindo($rpx[0]['TGLLAHIR'],2)?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>Kamar</td>
                  <td>: <?=$rpx[0]['namakamar']?> / <?=$rpx[0]['NOTT']?></td>
                </tr>
              </table>
              <br>
            <ol>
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
            </ol>            <p>Dengan ini saya menyatakan bahwa saya telah menerima dan memahami informasi sebagaimana diatas dan menyetujuinya.
            </p>

            <table width="80%" border="0" align="center" cellpadding="3" cellspacing="0" class="font12">
              <tr>
                <td width="64%"><div align="right">Kepanjen, tanggal :</div></td>
                <td width="36%"><?=dateformatindo($rpx[0]['TGL_MASUKRS_AWAL'],2)?></td>
              </tr>
              <tr>
                <td><div align="right">Jam :</div></td>
                <td><?=dateformatindo($rpx[0]['TGL_MASUKRS_AWAL'],10)?></td>
              </tr>
            </table>
            <br>
          
            <table width="80%" border="0" align="center" cellpadding="0" cellspacing="0" class="font12">
              <tr>
                <td width="25%"><div align="center">Pasien / Keluarga / <br>
                Penanggung Jawab</div></td>
                <td width="25%"><div align="center">Pemberi</div></td>
                <td width="5%">&nbsp;</td>
                <td width="25%"><div align="center">Saksi</div></td>
              </tr>
              <tr>
                <td width="25%"><div align="center"><br>
                <?=$this->simrs->dsp_ttd_pasien($idxpasien)?><br>
                  ( <?=$rpx[0]['PJ_1']?> )<br>
                </div></td>
                <td width="25%"><div align="center">
                <?=$this->simrs->dsp_ttd_large(session()->get('idp'))?><br>
                ( <?=session()->get('nama')?> )</div></td>
                <td width="5%"><br>
                <br>
                <br>
                <br>
                <br></td>
                <td width="25%"><div align="center"><br>
                <br>
                  <br>
                  <br><br>
                  ( ............................. )</div></td>
              </tr>
            </table>
            </td>
          </tr>
        </table>
<br>
				<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>



</table>				
<?php } ?>
</body>
	</html>	