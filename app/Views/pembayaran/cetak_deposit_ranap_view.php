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


if (ctype_digit($this->request->getGet('ida'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
    exit();
} else {

   $ida = trim($this->request->getGet('ida'));
    $qpx = $this->mranap->get_pasien_ranap($ida);
    if (count($qpx->getResult()) > 0 ) {
      //if ($qpx->getResult()) {
        $rpx = $qpx->getResult('array');
        $ida = $rpx[0]['ID_ADMISSION'];
        $idxdaftar = $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $namapx = $rpx[0]['namapasien'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $umur_th = $rpx[0]['UMUR'];
        $umur_th_only = trim(substr($umur_th, 0, 3));
        $kdrujuk = $rpx[0]['KDRUJUK'];
				$kdpoly = $idkamar  = $rpx[0]['IDRUANG'];
        $dpjp =  $rpx[0]['DOKTERPJ'];
				$namakamar =  $rpx[0]['namakamar'];
        $nott = $rpx[0]['NOTT'];
        $kelaskamar = $rpx[0]['kelaskamar'];
        $idcarabayar = $rpx[0]['KDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $nokartu = $rpx[0]['NOKARTU'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $idkelompok_pasien =  $rpx[0]['IDKELOMPOK_PASIEN'];
        $cara_masuk = $rpx[0]['KDRUJUK'];
        $kelas = $rpx[0]['KELAS_RAWAT'];
        $tgl_masukrs_awal = $rpx[0]['TGL_MASUKRS_AWAL'];
        $tgl_masukrs = $rpx[0]['TGL_MASUKRS'];
        $titipan = $rpx[0]['IS_TITIPAN'];
        $kelas_asal = $rpx[0]['KELAS_ASAL'];
        $alamat = $rpx[0]['ALAMAT'];
        $idkecamatan = $rpx[0]['IDKECAMATAN'];
        $status_masuk = $rpx[0]['statusmasuk'];
        $status_keluar = $rpx[0]['statuskeluar'];

    } else {
        return redirect()->to(base_url('rawatinap'));
        exit();
    }
}  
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

<script src="<?=JS_URL?>jquery.calculation.js" type="text/javascript"></script>
<script type="text/javascript">
var lama = 10000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}
</script>
<body OnLoad="Tutup()">
<div id="popup-windows" class="font11">
<form id="form-popup"><h3>
<img src="<?=UPLOAD_URL?>images/logo/<?=LOGO_KECIL?>" width="30"  valign="middle" halign="5" align="left">  <?=METATITLE?><br>
Kwitansi Uang Titipan Pasien Rawat Inap</h3>
<p>Telah terima sebesar <strong>Rp. <?=numformat($this->request->getGet('depo'))?> ( <?=Terbilang($this->request->getGet('depo'))?> rupiah ) </strong>untuk uang titipan perawatan pasien</p>

<table width="100%" class="font11">
<tr><td>Nama Pasien</td><td><?php echo $namapx;?></td></tr>
<tr><td style="width:200px;">NOMR</td><td><?php echo $nomr;?></td></tr>
<tr>
  <td>Ruang / No TT</td><td><?php echo $namakamar;?> / <?php echo $nott;?></td></tr>
<tr>
  <td>Tgl Masuk RS</td><td><?php echo  $tgl_masukrs_awal;?></td></tr>
</table>
<hr>
Kepanjen, <?=dateformatindo(date('Y-m-d'),2)?>
<p>&nbsp;</p>
<?=session()->get('nama')?>
<br>
( petugas )<br>
<br>
*) Harap dibawa saat pelunasan pembayaran pasien
</form>
</div>

</body>
</html>
<? 
?>