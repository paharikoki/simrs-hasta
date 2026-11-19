<?php 
use App\Models\Mapp;
use App\Models\Mreg;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->db = db_connect();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->mranap = new Mranap();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();

if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
      return redirect()->to(base_url('rawatinap'));
      exit();
} else {

    $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
	  $khash=trim($this->request->getGet('khash'));
    $qpx = $this->mranap->get_pasien_ranap_1($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
        $rpx = $qpx->getResultArray();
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
        $no_sep =  $rpx[0]['NOSEP'];
        $no_kartu =  $rpx[0]['NOKARTU'];

      $qdiag = $this->mranap->asmedis_ranap_for_sharing_data($idxpasien,$idxdaftar);
			$rdiag = $qdiag->getResultArray();
			$tb = @$rdiag[0]['TINGGI_BADAN'];
			$bb =  @$rdiag[0]['BERAT_BADAN'];

			$tgl_asesmen = 	dateformatindo(@$rdiag[0]['TANGGAL'],71);
		
			
    } else {
      return redirect()->to(base_url('rawatinap'));
      exit();
    }
} 

$delimiter_space = '&nbsp;  &nbsp; &nbsp; ';
if ($this->request->getGet('khash') && trim($this->request->getGet('khash'))!='') {
$q = $this->mrajal->terapi_obat1($idp,$idx,$khash);
$q1 = $this->mrajal->terapi_obat_racikan1($idp,$idx,$khash);
} else { $q = $this->mrajal->terapi_obat($idp,$idx);
$q1 = $this->mrajal->terapi_obat_racikan($idp,$idx);
}

foreach ($q->getResultArray() as $rd);
foreach ($q1->getResultArray() as $rd1);
$created_by =  (trim(@$rd['CREATED_BY'])!='')?@$rd['CREATED_BY']:@$rd1['CREATED_BY'];
$tgl_resep = 	(trim(@$rd['TGL_RESEP'])!='')?dateformatindo(@$rd['TGL_RESEP'],71):dateformatindo(@$rd1['TGL_RESEP'],71);
?> 
<html>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>
@page {
  margin-left: 0.5cm;
	margin-right: 0.5cm;
}

</style>

<script type="text/javascript">
var lama = 100000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()" >
<!-- <body> -->
<page size="A4">
<table width="100%" border="0" cellspacing="0" cellpadding="2" class="font11">
  <tbody>
    <tr>
      <td width="70%" valign="top"><table width="100%" border="0" class="font10" cellpadding="2" cellspacing="2">
        <tr>
            <td width="10%" align="center" valign="top"><img class="brand-image" alt="" src="<?=UPLOAD_URL?>images/logo/<?=LOGO_KECIL?>" height="50"> </td>
            <td width="25%" valign="top"><?=METATITLE?><br><strong>E-RESEP</strong></td>
            <td align="center" valign="top">
							<div align="right">FU 024 &nbsp; &nbsp;</div>
							<table width="90%" border="0"  class="font10" cellpadding="2" cellspacing="2" align="right">
  <tbody>
    <tr>
      <td width="15%">Tgl. Resep</td>
      <td idth="85%"><?=$tgl_resep?></td>
    </tr>
    <tr>
      <td width="10%">Nama Dokter</td>
      <td><?=$this->simrs->get_nama_karyawan($created_by)?> (NO SIP: <?=$this->mapp->get_sip_dokter($created_by)?>)</td>
    </tr>
  </tbody>
</table>
</td>
            </tr>
      </table>
       <hr noshade color="#666666">
       <table width="100%" class="font11" cellspacing="0" cellpadding="2" border="0">
         <?php
	  if ($q->getNumRows() > 0 ) {
      foreach ($q->getResultArray() as $row) {
		  //$row['CREATED_BY']
		  if (trim($row['NAMA_OBAT'])!='') :
      ?>
         <tr valign="top">
      <td>
     <!-- <p><strong class="font14">R/</strong>   <?=$row['NAMA_OBAT']?> | <?=$row['JUMLAH_HARI']?> X <?=$row['JUMLAH_DOSIS']?> | <?=$row['JUMLAH']?> |  <?=$row['SIGNA']?> |<?=$row['RUTE']?> | <?=$row['WAKTU']?> </p>-->
     
  <p><strong class="font14">R/</strong>   <?=$row['NAMA_OBAT']?>  NO. <?=number2roman($row['JUMLAH'])?> <br>
  <?=$delimiter_space?> S. <?=$row['SIGNA']?> <?=$row['RUTE']?> <?=$row['WAKTU']?> <br>
  
  ----------------------------------------------------------------- <?=$this->simrs->dsp_ttd_small($row['CREATED_BY'])?>
  
  </p>

      <td>
      </tr>
      <? endif; } } ?>
       <?php
	  if ($q1->getNumRows() > 0 ) {
      foreach ($q1->getResultArray() as $row1) {
		    if (trim($row1['NAMA_OBAT'])!='') :
      ?>
      <tr valign="top">
      <td>
  <p><strong class="font14">R/</strong>   <?php //echo nl2br(str_replace(['#'],[' + '],$row1['NAMA_OBAT']));
   $_nama_obat = explode('#', $row1['NAMA_OBAT']);
   $_dosis_obat = explode('#', $row1['JUMLAH_DOSIS']);
   $_satuan_obat = explode('#', $row1['CATATAN']);
  
  for ($i=0; $i < count($_nama_obat); $i++) {
  if ($i==0) {
    echo ' ';
  } else {
    echo $delimiter_space;
  }
  echo @$_nama_obat[$i].', '.@$_dosis_obat[$i].' '.@$_satuan_obat[$i].' <br> ';
  }
  echo $delimiter_space;
  ?>
  <?=$row1['BENTUK_RACIKAN']?> NO. <?=number2roman($row1['JUMLAH'])?> <br>
  <?=$delimiter_space?> S. <?=$row1['SIGNA']?> 
  <br>
 
  ----------------------------------------------------------------- <?=$this->simrs->dsp_ttd_small($row1['CREATED_BY'])?>
  </p>

      <td>
      </tr>
      <? endif; } } ?>
    </table>
    <table width="100%" border="0"  class="font10">
  <tbody>
    <tr valign="top">
      <td width="70%"><table width="100%" border="0">
  <tbody>
    <tr>
      <td width="20%">No.RM</td>
      <td width="80%"> <?=$nomr?></td>
    </tr>
    <tr>
      <td>Nama Pasien</td>
      <td> <?=$namapx?></td>
    </tr>
    <tr>
      <td>Alamat</td>
      <td><?=$rpx[0]['ALAMAT']?> <?=$rpx[0]['NAMAKECAMATAN']?></td>
    </tr>
    <tr>
      <td>Tgl Lahir</td>
      <td>  <?=dateformatindo($rpx[0]['TGLLAHIR'],71)?></td>
    </tr>
    <tr>
      <td>Umur / TB / BB</td>
      <td><?=$umur_th?> / <?=$tb?> cm / <?=$bb?> kg</td>
    </tr>
    <tr>
      <td>Kamar / Kelas</td>
      <td><?=$namakamar?> / <?=$this->mapp->get_kelas($kelaskamar)?></td>
    </tr>
    <tr>
      <td>Alergi</td>
      <td> <?php echo $this->simrs->get_alergi($idp); ?></td>
    </tr>
    <tr>
      <td>Cara Bayar</td>
      <td> <?php
             echo $carabayar;
             if ($idcarabayar=='2') {
              echo '<br> NOSEP : '.$no_sep;
            }
            ?></td>
    </tr>
  </tbody>
</table>
</td>
      <td width="50%"><table width="100%" border="1" cellpadding="2" cellspacing="2"  class="font10">
  <tbody>
    <tr>
      <td width="70%" align="center">Telaah</td>
      <td width="15%" align="center">Ada</td>
      <td width="15%" align="center">Tidak</td>
    </tr>
    <tr>
      <td>Nama Obat,</td>
      <td align="center">&#10003;</td>
      <td align="center">&nbsp;</td>
    </tr>
    <tr>
      <td>Rute, dosis</td>
      <td align="center">&#10003;</td>
      <td align="center">&nbsp;</td>
    </tr>
    <tr>
      <td>Alergi</td>
      <td align="center"><?php 	$q = $this->mrajal->qget_alergi($idp, '1');
		    if ($q->getNumRows() > 0 ) {
          $flag = '&#10003;';
          $flag1='';
        } else {
          $flag = '';
          $flag1='X';
        }  
        echo $flag;
        ?></td>
      <td align="center"><?=$flag1?></td>
    </tr>
    <tr>
      <td>Interaksi</td>
      <td align="center">&nbsp;</td>
      <td align="center">X</td>
    </tr>
    <tr>
      <td>Duplikasi</td>
      <td align="center">&nbsp;</td>
      <td align="center">X</td>
    </tr>
  </tbody>
</table>
</td>
    </tr>
  </tbody>
</table>
	<hr>
				<p class="font10 bold">Kontrol Penyiapan Resep </p>
				<table width="100%" border="1" cellpadding="2" cellspacing="2" class="font10">
  <tbody>
    <tr>
      <td width="15%">Jam Terima</td>
      <td width="35%">&nbsp;</td>
      <td width="15%">Penyiapan</td>
      <td width="35%">&nbsp;</td>
    </tr>
    <tr>
      <td>Jam Penyerahan</td>
      <td>&nbsp;</td>
      <td>Penyerahan</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>Telaah</td>
      <td>&nbsp;</td>
      <td>No HP</td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>
       <p class="font10">
         -- Semoga Lekas Sembuh --
       </p>     </td>
      <td width="50%" valign="top">
	    <?php include APPPATH."Views/cetak/cek_kelengkapan_resep_view.php"; ?>
	  <br>
	  ID PASIEN <br><img alt="<?=$idp?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idp?>" width="100" align="left" hspace="3"/> <em>dicetak oleh : <?=session()->get('nama')?> tgl. <?=datenow()?> </em></td>
    </tr>
  </tbody>
</table>
 </page> 
</body>
</html>
<?php 
if ($this->request->getGet('idp') &&  $this->request->getGet('idx') && $_GET['print']=='ok' && $q->getNumRows() > 0) {
  $builder = $this->db->table('t_terapi_obat');
  $builder->set('LAST_PRINT_BY', session()->get('idp'));
  $builder->set('PRINT_COUNTER', 'PRINT_COUNTER+1');
  $builder->where('KHASH', $khash);
  $builder->update();


}
if ($this->request->getGet('idp') &&  $this->request->getGet('idx') && $_GET['print']=='ok' && $q1->getNumRows() > 0) {
  $builder = $this->db->table('t_terapi_obat_racikan');
  $builder->set('LAST_PRINT_BY', session()->get('idp'));
  $builder->set('PRINT_COUNTER', 'PRINT_COUNTER+1');
  $builder->where('KHASH', $khash);
  $builder->update();
 
}
	

?>