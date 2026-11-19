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

?>

<div class="page-header">

        
<?php include APPPATH.'Views/inc.header_label.php'; ?>
 <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
 <tr> 
    <td align="right"> <?=$koderm?>
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>HAK DAN KEWAJIBAN PASIEN<u></strong></span> 
         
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
      <table width="64%" border="0" cellpadding="2" cellspacing="0" class="font12">
                <tr>
                  <td width="4%">&nbsp;</td>
                  <td width="24%">No. RM</td>
                  <td width="72%">: <?=$nomr?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>Nama Pasien</td>
                  <td>: <?=html_decode($rpx[0]['namapasien']?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>Tanggal Lahir</td>
                  <td>: <?=dateformatindo($rpx[0]['TGLLAHIR'],2)?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>Tanggal MRS</td>
                  <td>: <?=dateformatindo($rpx[0]['TGL_MASUKRS_AWAL'])?></td>
                </tr>
              </table>
              <br>
             
               <p align="center"><strong><u>HAK PASIEN</u></strong></p>
              <ol>
                <li>Memperoleh  informasi mengenai tata tertib dan peraturan yang berlaku di Rumah Sakit;</li>
                <li>Memperoleh informasi tentang hak dan kewajiban pasien;</li>
                <li>Memperoleh layanan yang manusiawi, adil, jujur, dan tanpa diskriminasi;</li>
                <li>Memperoleh layanan kesehatan yang bermutu sesuai dengan standar profesi dan standar prosedur operasional;</li>
                <li>Memperoleh layanan yang efektif dan efisien sehingga pasien terhindar dari kerugian fisik dan materi;</li>
                <li>Mengajukan pengaduan atas kualitas pelayanan yang didapatkan;</li>
                <li>Memilih dokter dan kelas perawatan sesuai dengan keinginannya dan peraturan yang berlaku di Rumah Sakit;</li>
                <li>Meminta konsultasi tentang penyakit yang dideritanya kepada dokter lain yang mempunyai Surat Izin Praktik (SIP) baik di dalam maupun di luar Rumah Sakit;</li>
                <li>Mendapatkan privasi dan kerahasiaan penyakit yang diderita termasuk data-data medisnya;</li>
                <li>Mendapat informasi yang meliputi diagnosis dan tata cara tindakan medis, tujuan tindakan medis, alternatif tindakan, risiko dan komplikasi yang mungkin terjadi, dan prognosis terhadap tindakan yang dilakukan serta perkiraan biaya pengobatan;</li>
                <li>Memberikan persetujuan atau menolak atas tindakan yang akan dilakukan oleh tenaga kesehatan terhadap penyakit yang dideritanya;</li>
                <li>Didampingi keluarganya dalam keadaan kritis;</li>
                <li>Menjalankan ibadah sesuai agama atau kepercayaan yang dianutnya selama hal itu tidak mengganggu pasien lainnya;</li>
                <li>Memperoleh keamanan dan keselamatan dirinya selama dalam perawatan di Rumah Sakit;</li>
                <li>Mengajukan usul, saran, perbaikan atas perlakuan Rumah Sakit terhadap dirinya;</li>
                <li>Menolak pelayanan bimbingan rohani yang tidak sesuai dengan agama dan kepercayaan yang dianutnya;</li>
                <li>Pasien berhak menggugat dan/atau menuntut Rumah Sakit apabila Rumah Sakit diduga memberikan pelayanan yang tidak sesuai dengan standar baik secara perdata maupun pidana.</li>
                <li>Pasien berhak mengeluhkan pelayanan Rumah Sakit yang tidak sesuai dengan standar pelayanan melalui media cetak dan elektronik sesuai dengan ketentuan peraturan perundang-undangan.</li>
              </ol>
              <p align="center"><strong><u>KEWAJIBAN PASIEN</u></strong></p>
              <ol>
                <li>Mematuhi peraturan yang berlaku di rumah sakit;
</li>
                <li>Menggunakan fasilitas Rumah Sakit secara bertanggung jawab;</li>
                <li>Menghormati hak pasien lain, pengunjung dan hak tenaga kesehatan serta petugas lainnya yang bekerja
di rumah sakit;</li>
                <li>Memberikan informasi yang jujur, lengkap dan akurat sesuai dengan kemampuan dan pengetahuannya tentang masalah kesehatannya;</li>
                <li>Memberikan informasi mengenai kemampuan finansial dan jaminan kesehatan yang dimilikinya;</li>
                <li>Mematuhi rencana terapi yang direkomendasikan oleh Tenaga Kesehatan di Rumah Sakit dan disetujui oleh
pasien yang bersangkutan setelah mendapatkan penjelasan sesuai dengan ketentuan peraturan
perundang-undangan;</li>
                <li>Menerima segala konsekuensi atas keputusan pribadinya untuk menolak rencana terapi yang direkomendasikan oleh tenaga kesehatan dan/atau tidak mematuhi petunjuk yang diberikan oleh tenaga kesehatan untuk penyembuhan penyakit atau masalah kesehatannya;</li>
                <li>Memberikan imbalan jasa atas pelayanan yang diterima;</li>
                
                
              </ol>
              <br>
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
            <table width="80%" border="0" align="center" cellpadding="2" cellspacing="0" class="font12">
              <tr>
                <td width="30%"><div align="center">
                  Petugas yang memberi penjelasan
                </div></td>
                <td width="20%">&nbsp;</td>
                <td width="30%">
                  <p align="center">Yang diberi penjelasan</p>
                </td>
              </tr>
              <tr>
                <td width="30%" valign="top"><div align="center"> <?=$this->simrs->dsp_ttd_large(session()->get('idp'))?><br>
                ( <?=session()->get('nama')?> )</div></td>
                <td width="20%" valign="top">
               
                <br>
                <br>
               </td>
                <td width="30%" valign="top"><div align="center"><br>
                <br>
                  <br>
                  <br>
                  <br> <br>
                ( <?=$rpx[0]['PJ_1']?> )</div></td>
              </tr>
            </table>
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