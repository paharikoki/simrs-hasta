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
$idhis = trim($this->request->getGet('hid'));
$query = $this->mranap->get_pasien_ranap($ida);
$rpx = $query->getResultArray();
$idxdaftar = $rpx[0]['IDXDAFTAR'];
$idxpasien = $rpx[0]['IDXPASIEN'];
$namapasien = html_decode($rpx[0]['namapasien']);
$tempat = $rpx[0]['TEMPAT'];
$tgl_lahir = $rpx[0]['TGLLAHIR'];
$nomr = $rpx[0]['NOMR'];

$tglreg= date('Y-m-d',strtotime($rpx[0]['TGLREG']));


$q = $this->mranap->get_hisranap_2($idhis);
if ($q->getNumRows() > 0 ) {


	foreach ($q->getResultArray() as $row) 


  $qnext = $this->db->query("select ID from t_history_ranap where ID_ADMISSION='".$row['ID_ADMISSION']."' AND ID > ".$idhis." and STATUSID=1 limit 1");
	$rnext = $qnext->getResultArray();
	$idnext = @$rnext[0]['ID'];
	
	$q1  = $this->mranap->get_hisranap_2($idnext);
	foreach ($q1->getResultArray() as $row1) 
?>

<div class="page-header">

        
<?php include APPPATH.'Views/inc.header_label.php'; ?>
  <table width="100%" border="0" class="font12">
         <tr>
            <td align="center"><u><strong>NOTA  DINAS<br>
            </strong></u></td>
          </tr>
          
          <tr>
            <td><table width="100%" border="0" cellpadding="2" cellspacing="0" class="font12">
              <tbody>
                <tr>
                  <td width="15%">PERIHAL</td>
                  <td>: <strong>MUTASI KELAS</strong></td>
                </tr>
                <tr>
                  <td width="15%">Kepada YTH</td>
                  <td> : Sdr. Kepala Ruang <?=$row1['nmruang']?></td>
                </tr>
                <tr>
                  <td width="15%">Nama Penderita</td>
                  <td>: <strong><?=$namapasien?></strong></td>
                </tr>
                <tr>
                  <td width="15%">Nomor RM</td>
                  <td>: <?=$nomr?></td>
                </tr>
                <tr>
                  <td width="15%">Jenis Kelamin</td>
                  <td>: <?php echo get_jenis_kelamin($row['JENISKELAMIN']); ?></td>
                </tr>
                <tr>
                  <td width="15%">Tempat / Tgl Lahir</td>
                  <td>: <?=$tempat?> / <?=dateformatindo($tgl_lahir,71)?></td>
                </tr>
                <tr>
                  <td width="15%">Tanggal MRS AWAL</td>
                  <td>: <?=dateformatindo($row['TGL_MASUKRS_AWAL'])?> &nbsp; &nbsp;  &nbsp; TGL MASUK RUANG : <?=dateformatindo($row['TGL_MASUKRS'])?></td>
                </tr>
              </tbody>
            </table>
              <table width="100%" border="0" cellpadding="4" cellspacing="0" class="font12">
                <tbody>
                  <tr>
                    <td width="33%">Kelas Asal : <?=$this->mapp->get_kelas($row['KELAS_RAWAT'])?></td>
                    <td width="33%">Ruang Asal : <?=$row['nmruang']?> / <?=$row['NOTT']?></td>
                    <td>Cara Bayar : <?=$row['carabayar']?></td>
                  </tr>
                  <tr>
                    <td colspan="3" align="center"><u><strong>HARAP DIPINDAHKAN KE :</strong></u></td>
                  </tr>
                  <tr>
                    <td width="33%">Kelas Baru : <?=$this->mapp->get_kelas($row1['KELAS_RAWAT'])?></td>
                    <td width="33%">Ruang Baru : <?=$row1['nmruang']?> / <?=$row1['NOTT']?></td>
                    <td>Cara Bayar : <?=$row1['carabayar']?></td>
                  </tr>
                </tbody>
            </table>
            <br>
              <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font12">
                <tbody>
                  <tr>
                    <td width="34%" align="center" valign="top">Mengetahui,<br>
                      Ka. Instalasi Rekam Medis</td>
                    <td valign="top">&nbsp;</td>
                    <td width="35%" align="center" valign="top">Kepanjen, <?=dateformatindo(date('Y-m-d'),2)?><br>
                      Petugas Admisi</td>
                  </tr>
                  <tr>
                    <td width="34%" align="center" valign="top">
                 <img src="<?=UPLOAD_URL?>images/ttd/Mas%20benny%20TTD.png" class="img" width="80"><br>
                   <strong><u>Benny Hadi P</u></strong><br>NIP. 090312020</td>
                    <td valign="top">&nbsp;</td>
                    <td width="35%" align="center" valign="top"><?=$this->simrs->dsp_ttd_large(session()->get('idp'))?><br>
                    (<?=$this->simrs->get_nama_karyawan(session()->get('idp'))?> )</td>
                  </tr>
                
                </tbody>
            </table>
            <br>
            Tembusan : <br>
            1. Ka. Sub. Bag. Keuangan<br>
            2. Arsip</td>
          </tr>
        </table>

        <?php } ?>
        

</body>
	</html>	