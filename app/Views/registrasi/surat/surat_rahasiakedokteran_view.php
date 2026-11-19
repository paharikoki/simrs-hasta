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
           <span class="font14" align="center"><strong><u>PERNYATAAN MEMBUKA RAHASIA KEDOKTERAN<u></strong></span> 
          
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
      <table width="100%" border="0" class="font12">
       
          
          <tr>
            <td><p>Saya yang bertandatangan dibawah ini :</p>
              <table width="64%" border="0" cellpadding="3" cellspacing="0" class="font12">
                <tr>
                  <td width="4%">&nbsp;</td>
                  <td width="24%">Nama</td>
                  <td width="72%">: <?=$rpx[0]['PJ_1']?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>Alamat</td>
                  <td>: <?=$rpx[0]['ALAMATPJ_1']?></td>
                </tr>
            </table>
              <p>Bertindak sebagai penanggung jawab pasien,dengan:</p>
<table width="64%" border="0" cellpadding="3" cellspacing="0" class="font12">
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
                  <td>: <?=dateformatindo($rpx[0]['TGLLAHIR'],2)?>...................................................................................... (<?=$rpx[0]['JENISKELAMIN']?>)</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td>Tanggal MRS</td>
                  <td>: <?=dateformatindo($rpx[0]['TGL_MASUKRS_AWAL'])?></td>
                </tr>
            </table>
<p>Menyatakan bahwa sesuai kewajiban simpan rahasia kedokteran dan mengacu pada peraturan perundang undangan <strong>Peraturan Menteri Kesehatan Republik Indonesia No 269/Menkes/Per/III/2008,</strong> saya <em>menyetujui / tidak menyetujui</em> *) pemberian penjelasan yang terkait kondisi kesehatan kepada : </p>
<table width="100%" border="0" cellpadding="3" cellspacing="0" class="font12">
  <tr>
    <td width="3%"></td>
    <td width="15%">Nama</td>
    <td>: <?=$rpx[0]['PJ_1']?></td>
  </tr>
  <tr>
    <td width="3%">&nbsp;</td>
    <td width="15%">Telepon</td>
    <td>: <?=$rpx[0]['TELP_PJ1']?></td>
  </tr>
  <tr>
    <td width="3%">&nbsp;</td>
    <td width="15%">Hubungan dg pasien</td>
    <td>: <?php $qh = $this->mapp->qhubungankeluarga(@$rpx[0]['HUBPJ_1']); 
                  $rh = $qh->getRow();
                  echo $rh->HUBUNGAN;
                  ?></td>
  </tr>
</table>
<br>

<p>Demikian pernyataan ini dibuat dengan penuh kesadaran dan tanpa paksaan agar dapat digunakan sebagaimana mestinya.</p>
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
<table width="80%" border="0" align="center" cellpadding="0" cellspacing="0" class="font12">
  <tr>
    <td width="20%"><div align="center">
      <p align="center">&nbsp;</p>
    </div></td>
    <td width="37%">&nbsp;</td>
    <td width="20%"><div align="center">
      <p align="center">Yang membuat pernyataan</p>
    </div></td>
  </tr>
  <tr>
    <td width="20%"><div align="center"><br>
      <br>
      <br>
      <br>
    </div></td>
    <td><br>
      <br>
      <br>
      <br>
      <br></td>
    <td width="20%"><div align="center"><br>
      <br>
      <br>
      <br>
     ( <?=$rpx[0]['PJ_1']?> )</div></td>
  </tr>
</table></td>
          </tr>
        </table>
				<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>



</table>				

</body>
	</html>	