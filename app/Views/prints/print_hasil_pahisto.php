<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mpenunjang = new Mpenunjang();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();
?>
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>

.page-header, .page-header-space {
  height: 185px;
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
  $idt = trim($this->request->getGet('idt'));
  $qpx=  $this->db->query("select a.*,b.DRPENGIRIM,b.DIAGNOSA,b.JENIS_TINDAKAN,b.LOKASI_SPESIMEN,b.PEMERIKSAAN_SEBELUMNYA,b.NOPERIKSA,c.TITLE,c.NOKTP,c.NAMA,c.NOMR,c.TGLLAHIR,c.JENISKELAMIN,c.ALAMAT,c.IDKECAMATAN,
  d.NORAWAT,d.UMUR,d.IDCARABAYAR,d.IDKELOMPOK_PASIEN,e.NAMAKECAMATAN 
  from t_hasilpa a 
  left join t_orderpa b on a.KHASH=b.KHASH
  left join m_pasien c on a.IDXPASIEN=c.ID
  left join t_pendaftaran d on a.IDXDAFTAR=d.IDXDAFTAR
  left join m_kecamatan e on c.IDKECAMATAN=e.IDKECAMATAN
  where a.ID='".$idt."' and a.STATUSID=1 limit 1");
  if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
      
      $idxdaftar = $idx =  $rpx[0]['IDXDAFTAR'];
      $idxpasien =  $rpx[0]['IDXPASIEN'];
      $namapx = $rpx[0]['NAMA'];
      $jenis_kelamin = $rpx[0]['JENISKELAMIN'];
      $norawat = $rpx[0]['NORAWAT'];
      $nomr= $rpx[0]['NOMR'];
      $umur_th = $rpx[0]['UMUR'];
      $umur_th_only = trim(substr($umur_th, 0, 3));
      $kdpoly = $idkamar  = $rpx[0]['IDRUANG'];
      $nott = $rpx[0]['NOTT'];
      $idcarabayar = $rpx[0]['IDCARABAYAR'];
      $idkelompok_pasien =  $rpx[0]['IDKELOMPOK_PASIEN'];
      $alamat = $rpx[0]['ALAMAT'];
      $idkecamatan = $rpx[0]['IDKECAMATAN'];
      $khash = $rpx[0]['KHASH']; 
      $nolab = $rpx[0]['NOLAB'];
      $noperiksa = $rpx[0]['NOPERIKSA'];
      $makro = str_replace(array('<p>','</p>'),array('','<br>'),$rpx[0]['MAKROSKOPIS']).'';
      $mikro = str_replace(array('<p>','</p>'),array('','<br>'),$rpx[0]['MIKROSKOPIS']).'';
      $kesimpulan = str_replace(array('<p>','</p>'),array('','<br>'),$rpx[0]['KESIMPULAN']).''; 
      $tgl_hasil = $rpx[0]['TGLHASIL'];
      $jenis_tindakan = $rpx[0]['JENIS_TINDAKAN'];
      $lokasi_spesimen = $rpx[0]['LOKASI_SPESIMEN'];
      $pemeriksaan_sebelumnya= $rpx[0]['PEMERIKSAAN_SEBELUMNYA'];
      $kddokter = $rpx[0]['KDDOKTER'];
      $drpengirim = $rpx[0]['DRPENGIRIM'];
      $diagnosa = $rpx[0]['DIAGNOSA'];
      $created_by = $rpx[0]['CREATED_BY']; 
      $jenis_layanan = $rpx[0]['JENIS_RAWAT'];
        
  
}  else {
    return redirect()->to(base_url());
    exit();
}
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_hasilpa set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where ID='".trim($this->request->getGet('idt'))."' limit 1"); 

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
   
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>HASIL PEMERIKSAAN HISTOPATOLOGI</u></strong></span> 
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
				

<table width="100%" border="1" cellpadding="2" cellspacing="2" class="font11">
  <tbody>
    <tr>
      <td width="15%">No Periksa / No Lab </td>
      <td width="35%"><?=$noperiksa?> / <?=$nolab?></td>
			 <td width="15%">Tanggal </td>
      <td><?=dateformatindo($tgl_hasil)?></td>
    </tr>
      <tr>
      <td width="15%">Nama </td>
      <td width="35%"><?=$namapx?></td>
			 <td width="15%">Jenis Tindakan </td>
      <td><?=$jenis_tindakan?></td>
    </tr>
      <tr>
      <td width="15%">Klinik / Ruang </td>
      <td width="35%"><?php
      if ($jenis_layanan==4) {
         $qr = $this->mapp->qkamarkelas($idkamar); 
         $rr = $qr->getResultArray();
         echo @$rr[0]['NAMA'].' / '.$nott;
      } else {
        $qr = $this->mapp->qpoly($idkamar); 
        $rr = $qr->getResultArray();
        echo $rr[0]['NAMA'];
      }
      ?></td>
			 <td width="15%">Atas Permintaan </td>
      <td><?=$this->simrs->get_nama_karyawan($drpengirim)?> </td>
    </tr>
    <tr>
      <td width="15%">Cara Bayar </td>
      <td width="35%"><?php
      $qcb = $this->mapp->qpenjamin($idcarabayar); 
      $rcb = $qcb->getResultArray();
      echo @$rcb[0]['NAMA'];
      ?></td>
			 <td>Diagnosa Klinis </td>
      <td><?=$diagnosa?></td>
    </tr>
    <tr>
      <td width="15%">Lokasi Pengambilan Spesimen </td>
      <td width="35%"><?=$lokasi_spesimen?></td>
			 <td>Pemeriksaan PA Sebelumnya </td>
      <td><?=$pemeriksaan_sebelumnya?></td>
    </tr>
    
    
  </tbody>
</table>
<p class="font13"><strong>Makroskopis :</strong></p>
<?=$makro?>
<br>
<p class="font13"><strong>Mikroskopis :</strong></p>
<?=$mikro?>
<br>
<p class="font13"><strong>Kesimpulan :</strong></p>
<?=$kesimpulan?>				

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
        Kepanjen, <?=dateformatindo($tgl_hasil,71)?><br>
        Spesialis Patologi Anatomi <br><br>
       <?=$this->simrs->dsp_ttd_large($kddokter)?> <br><br>
        <?=$this->simrs->get_nama_karyawan($kddokter)?>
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