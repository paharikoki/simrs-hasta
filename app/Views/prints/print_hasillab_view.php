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
  $qpx=  $this->db->query("select a.*,b.TGL_MULAI,b.TGLPENGAMBILAN,b.DRPENGIRIM,c.NAMA,c.JENISKELAMIN,c.TITLE,c.NOMR,c.TGLLAHIR,c.ALAMAT,c.IDKECAMATAN,c.NOKTP,d.IDKELOMPOK_PASIEN,d.NORAWAT
  ,d.UMUR,d.IDCARABAYAR,e.NAMAKECAMATAN  from t_hasillab a 
  left join t_orderlab b on a.IDORDER=b.IDXORDERLAB
  left join m_pasien c on a.IDXPASIEN=c.ID
  left join t_pendaftaran d on a.IDXDAFTAR=d.IDXDAFTAR
  left join m_kecamatan e on c.IDKECAMATAN=e.IDKECAMATAN
  where a.ID='".$idt."' and a.STATUSID=1 limit 1");
  if ($qpx->getNumRows() > 0 ) {
      $rpx = $qpx->getResultArray();
      $idhasil = $rpx[0]['ID'];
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
      $nolab = $rpx[0]['NOHASIL'];
      $kesimpulan = str_replace(array('<p>','</p>'),array('','<br>'),$rpx[0]['KESIMPULAN']).''; 
      $tgl_mulai = $rpx[0]['TGL_MULAI'];
      $tgl_hasil = $rpx[0]['TGLHASIL'];
      $tgl_diambil = $rpx[0]['TGLDIAMBIL'];
      $tgl_pengambilan_sample = $rpx[0]['TGLPENGAMBILAN'];
      $kddokter = $rpx[0]['KDDOKTER'];
      $kdanalis_lab = $rpx[0]['KDANALIS_LAB'];
      $drpengirim = $rpx[0]['DRPENGIRIM'];
      $created_by = $rpx[0]['CREATED_BY']; 
      $jenis_layanan = $rpx[0]['JENIS_RAWAT'];
      $spesimen = str_replace(array('#'),array(','),$rpx[0]['SPESIMEN']);
      if ($jenis_layanan==4 ) {
        $qruang = $this->db->query("select NAMA AS NAMARUANG from m_ruang where ID='".$kdpoly."' limit 1");
        $rruang = $qruang->getResultArray();
        $namaruang = @$rruang[0]['NAMARUANG'].'/'.$nott;

        $qcarabayar = $this->db->query("select b.NAMA from t_admission a left join m_carabayar b on a.KDCARABAYAR=b.ID where IDXDAFTAR='".$idxdaftar."' limit 1");
        $rcarabayar = $qcarabayar->getResultArray();
        $carabayar = @$rcarabayar[0]['NAMA'];
       
      } else {
        $qruang = $this->db->query("select NAMA from m_poly where ID='".$kdpoly."' limit 1");
      
        $rruang = $qruang->getResultArray();
        $namaruang = @$rruang[0]['NAMA'];

        $qcarabayar = $this->db->query("select b.NAMA from t_pendaftaran a left join m_carabayar b on a.IDCARABAYAR=b.ID where IDXDAFTAR='".$idxdaftar."' limit 1");
        $rcarabayar = $qcarabayar->getResultArray();
        $carabayar = @$rcarabayar[0]['NAMA'];
      }
        
  
}  else {
    return redirect()->to(base_url());
    exit();
}
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_hasillab set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where ID='".trim($this->request->getGet('idt'))."' limit 1"); 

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
   &nbsp;  &nbsp;
    </td>
 </tr>
  <tr>
    <td align="center" class="font14">
           <strong>LABORATORIUM PATOLOGI KLINIK<br><u> HASIL PEMERIKSAAN LABORATORIUM</u></strong>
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
				
<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr>
      <td width="15%">No Lab
      </td>
      <td width="35%"> : <?=$nolab?>
      </td>
       <td width="15%">Asal / Pengirim
      </td>
      <td width="35%"> : <?=$namaruang?> / <?=$this->simrs->get_nama_karyawan($drpengirim)?>
      </td>
    </tr> 
     <tr>
      <td width="15%"> Spesimen
      </td>
      <td width="35%"> : <?=$spesimen?>
      </td>
       <td width="15%">Cara Bayar
      </td>
      <td width="35%"> : <?=$carabayar?>
      </td>
    </tr>      
    <tr>
      <td width="15%">Tgl/Jam diambil
      </td>
      <td width="35%">: <?=dateformatindo($tgl_pengambilan_sample,92)?> 
      </td>
       <td width="15%">
      </td>
      <td width="35%">
      </td>
    </tr>
    <tr>
      <td width="15%">Tgl/Jam diterima 
      </td>
      <td width="35%"> : <?=dateformatindo($tgl_mulai,92)?>       </td>
       <td width="15%">
      </td>
      <td width="35%">
      </td>
    </tr> 
     <tr>
      <td width="15%"> Tgl/Jam selesai
      </td>
      <td width="35%"> :  <?=dateformatindo($tgl_hasil,92)?>
      </td>
       <td width="15%">
      </td>
      <td width="35%">
      </td>
    </tr>                     
</table>
<br>
<?php
$qhl = $this->mpenunjang->qhasil_lab_header_1($khash)->getResultArray();

$jumlah = count($qhl);  

?>

<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr class="font13 bold" style="border-bottom: 1px solid black;">
      <td width="40%">Jenis Pemeriksaan
      </td>
      <td width="10%">Hasil
      </td>
      <td width="10%">Satuan
      </td>
      <td width="15%">Nilai Rujukan
      </td>
      <td width="15%">Keterangan
      </td>
    </tr>	
<?php foreach ($qhl as $rhl) { ?>
    <tr class="bold">
      <td width="40%"><?=$rhl['namakelompok']?>
      </td>
      <td width="10%">
      </td>
      <td width="10%">
      </td>
      <td width="15%">
      </td>
      <td width="15%">
      </td>
    </tr>	
<?php 
$qhl_detail = $this->db->query("select a.* from t_hasillab_detail a where a.IDHASIL='".$rhl['idhasil']."' and a.IDKELOMPOKLAB='".$rhl['IDKELOMPOKLAB']."' and TAMPIL='1' order by a.ID ASC");
foreach ($qhl_detail->getResultArray() as $rhl_detail) { ?>
    <tr>
      <td> &nbsp; &nbsp; <?=$rhl_detail['NAMA_PEMERIKSAAN']?>
      </td>
      <td><?php echo ($rhl_detail['IS_UBNORMAL']== '1')? '<span style="color:red;">'.$rhl_detail['NILAI_HASIL'].' *</span>' :$rhl_detail['NILAI_HASIL']; ?>
      </td>
      <td><?=$rhl_detail['SATUAN']?>
      </td>
      <td width="15%"><?=$rhl_detail['NILAI_RUJUKAN_ATAS']?>
      </td>
      <td width="15%"><?=$rhl_detail['KETERANGAN']?>
      </td>
    </tr>	
   
  
    <?php } }  ?>
</table> <hr><br>
Kesan / Kesimpulan : <?=$kesimpulan?>
<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr>
       <td width="30%" align="center">
          Kepanjen, <?=dateformatindo($tgl_hasil,71)?><br>
       Analis Pemeriksa Laboratorium <br><br>
       <?=$this->simrs->dsp_ttd_large($kdanalis_lab)?> <br><br>
        <?=$this->simrs->get_nama_karyawan_1($kdanalis_lab)?>
      
        </td>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
       Dokter Penanggung Jawab Laboratorium <br>
       <?=$this->simrs->dsp_ttd_large($kddokter)?> <br><br>
        <?=$this->simrs->get_nama_karyawan_1($kddokter)?>
        </td>
    </tr>
</table><br>
Catatan : <br>
- Kesimpulan diatas ini hanya berdasarkan dari pemeriksaan laboratorium pada saat ini dan dari keterangan klinis yang di cantumkan<br>
- *) Nilai Kritis<br>
<br>
				<div class="font9"><em>dicetak oleh:<?=session()->get('nama')?> tgl. <?=datenow()?> </em></div>
</div>
	 </td>
	</tr>
</tbody>
</table>				
</body>
</html>	