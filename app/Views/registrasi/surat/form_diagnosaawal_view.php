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
$query = $this->db->query("select a.*,b.UMUR,b.KDDOKTER,b.KDPOLY,b.TGLREG,b.IDCARABAYAR,b.KDRUJUK,b.IDXPASIEN,b.NAMA_PPK_RUJUK,
b.PJ_NAMA,b.PJ_ALAMAT,b.PJ_HUBUNGAN,
b.PJ_PHONE,b.TL_RANAP_KDDOKTER,c.NOMR,c.NAMA,c.TITLE,c.NOKTP,c.TEMPAT,c.TGLLAHIR,c.ALAMAT,c.IDKELURAHAN,c.IDKECAMATAN,c.IDKOTA,
c.JENISKELAMIN,d.NAMA as namaklinik,d.KODE_BPJS,g.NAMA CARABAYAR, h.DIAGNOSA_MEDIS, h.DIAGNOSA_MEDIS2,h.DPJP, i.NAMAKECAMATAN
from t_admission a
left join t_pendaftaran b on b.IDXDAFTAR=a.IDXDAFTAR
left join  m_pasien c on c.ID=b.IDXPASIEN
left join m_poly d on d.ID=b.KDPOLY 
left join m_carabayar g on g.ID=b.IDCARABAYAR
left join t_diagnosadanterapi h on h.IDXDAFTAR=b.IDXDAFTAR
left join m_kecamatan i on c.IDKECAMATAN=i.IDKECAMATAN
WHERE a.ID_ADMISSION='".$ida."'
");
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
           <span class="font14" align="center"><strong><u>FORMULIR KETERANGAN DIAGNOSA AWAL<u></strong></span> 
          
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
      <table width="100%" border="0" class="font11">
         
           <tr>
            <td align="left"><strong>KETERANGAN BIAYA PELAYANAN DIAGNOSA AWAL</strong></td>
          </tr>
          <tr>
            <td><table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
              <tbody>
                <tr>
                  <td width="20%">PERIHAL</td>
                  <td>: <strong>DENDA RAWAT INAP</strong></td>
                </tr>
                <tr>
                  <td width="20%">Kepada YTH</td>
                  <td> : Kantor Cabang BPJS</td>
                </tr>
                 <tr>
                  <td width="20%">Kode RS</td>
                  <td>: <strong><?=KODE_BPJS?></strong></td>
                </tr>
                <tr>
                  <td width="20%">Nama Penderita</td>
                  <td>: <strong><?=html_decode($rpx[0]['NAMA'])?></strong></td>
                </tr>
                <tr>
                  <td width="20%">Nomor RM</td>
                  <td>: <?=$rpx[0]['NOMR']?></td>
                </tr>
                <tr>
                  <td width="20%">Nomor Kartu JKN</td>
                  <td>: <?=$rpx[0]['NOKARTU']?></td>
                </tr>
                <tr>
                  <td width="20%">Tanggal MRS AWAL</td>
                  <td>: <?=dateformatindo($rpx[0]['TGL_MASUKRS_AWAL'])?> &nbsp; &nbsp;  &nbsp;</td>
                </tr>
                <tr>
                  <td>Diagnosa Awal</td>
                  <td>: 
				  <?php
          echo $rpx[0]['DIAGNOSA_MEDIS']; 
				  ?>
				  </td>
                </tr>
              </tbody>
            </table>
              <br>
              <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
                <tbody>
                  <tr>
                    <td width="34%" align="center" valign="top">Mengetahui,<br>
                      Penanggung Jawab Pasien</td>
                    <td valign="top">&nbsp;</td>
                    <td width="35%" align="center" valign="top">Kepanjen, <?=dateformatindo(date('Y-m-d'),2)?><br>
                      Dokter yang memeriksa</td>
                  </tr>
                  <tr>
                    <td width="34%" align="center" valign="top">
                   <p>&nbsp;</p>
                    <p>&nbsp;</p><br>
                   <strong>( ...................................... )</strong><br></td>
                    <td valign="top">&nbsp;</td>
                    <td width="35%" align="center" valign="top">
                    <?php
                    echo $this->simrs->dsp_ttd_large(@$rpx[0]['DPJP']).'<br>';
                    echo $this->simrs->get_nama_karyawan(@$rpx[0]['DPJP']);
                    ?>
                    </td>
                  </tr>
                
                </tbody>
            </table>
           <div class="font10">
            <strong >Keterangan : </strong><br>
           Peserta atau keluarga agar menyelesaikan administrasi tunggakan/denda rawat inap ke <strong>Kantor Pos/teller Bank Mandiri</strong> terdekat, besaran (nominal) biaya yang harus dibayarkan akan diberitahukan oleh petugas <?=METATITLE?> melalui no WhatsApp (WA), maksimal 3 (tiga) hari jam kerja sejak tanggal rawat inap, jika sampai melebihi 3 (tiga) hari maka dianggap pasien umum (bayar sendiri)</div></td>
          </tr>
        </table>
        
        <!-- S: KEDUA -->
        <hr style="border-top: dotted 3px; #000" />
 <!-- S: PERATAMA -->
 <?php include APPPATH.'Views/inc.header_label.php'; ?>

        
        <table width="100%" border="0" class="font11">
         <tr>
            <td align="center"><u><strong>FORMULIR KETERANGAN DIAGNOSA AWAL<br>
            </strong></u></td>
          </tr>
           <tr>
            <td align="left"><strong>KETERANGAN BIAYA PELAYANAN DIAGNOSA AWAL</strong></td>
          </tr>
          <tr>
            <td><table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
              <tbody>
                <tr>
                  <td width="20%">PERIHAL</td>
                  <td>: <strong>DENDA RAWAT INAP</strong></td>
                </tr>
                <tr>
                  <td width="20%">Kepada YTH</td>
                  <td> : Kantor Cabang BPJS</td>
                </tr>
                 <tr>
                  <td width="20%">Kode RS</td>
                  <td>: <strong><?=KODE_BPJS?></strong></td>
                </tr>
                <tr>
                  <td width="20%">Nama Penderita</td>
                  <td>: <strong><?=$rpx[0]['NAMA']?></strong></td>
                </tr>
                <tr>
                  <td width="20%">Nomor RM</td>
                  <td>: <?=$rpx[0]['NOMR']?></td>
                </tr>
                <tr>
                  <td width="20%">Nomor Kartu JKN</td>
                  <td>: <?=$rpx[0]['NOKARTU']?></td>
                </tr>
                <tr>
                  <td width="20%">Tanggal MRS AWAL</td>
                  <td>: <?=dateformatindo($rpx[0]['TGL_MASUKRS_AWAL'])?> &nbsp; &nbsp;  &nbsp;</td>
                </tr>
                  <tr>
                  <td>Diagnosa Awal</td>
                  <td>: 
				  <?php
                  echo $rpx[0]['DIAGNOSA_MEDIS']
				  ?>
				  </td>
                </tr>
              </tbody>
            </table>
              <br>
              <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
                <tbody>
                  <tr>
                    <td width="34%" align="center" valign="top">Mengetahui,<br>
                      Penanggung Jawab Pasien</td>
                    <td valign="top">&nbsp;</td>
                    <td width="35%" align="center" valign="top">Kepanjen, <?=dateformatindo(date('Y-m-d'),2)?><br>
                      Dokter yang memeriksa</td>
                  </tr>
                  <tr>
                    <td width="34%" align="center" valign="top">
                   <p>&nbsp;</p>
                    <p>&nbsp;</p><br>
                   <strong>( ...................................... )</strong><br></td>
                    <td valign="top">&nbsp;</td>
                    <td width="35%" align="center" valign="top">
                  <?php
                  echo $this->simrs->dsp_ttd_large(@$rpx[0]['DPJP']).'<br>';
                  echo $this->simrs->get_nama_karyawan(@$rpx[0]['DPJP']);
                  ?>
                    </td>
                  </tr>
                
                </tbody>
            </table>
            <div class="font10">
            <strong >Keterangan : </strong><br>
             Peserta atau keluarga agar menyelesaikan administrasi tunggakan/denda rawat inap ke <strong>Kantor Pos/teller Bank Mandiri</strong> terdekat, besaran (nominal) biaya yang harus dibayarkan akan diberitahukan oleh petugas <?=METATITLE?> melalui no WhatsApp (WA), maksimal 3 (tiga) hari jam kerja sejak tanggal rawat inap, jika sampai melebihi 3 (tiga) hari maka dianggap pasien umum (bayar sendiri)</div></td>
          </tr>
        </table>
      
        <br>
				<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>



</table>				

</body>
	</html>	