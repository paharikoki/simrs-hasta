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
  $idt = trim($this->request->getGet('idt'));
  $qpx=  $this->db->query("select a.*,c.TITLE,c.NOKTP,c.NAMA,c.NOMR,c.TGLLAHIR,c.JENISKELAMIN,c.ALAMAT,c.IDKECAMATAN,
  d.NORAWAT,d.UMUR,d.IDCARABAYAR,d.IDKELOMPOK_PASIEN,e.NAMAKECAMATAN 
  from t_ppi a 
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
      $TANGGAL=$rpx[0]['TANGGAL'];
      $PETUGAS_MEDIS= $rpx[0]['PETUGAS_MEDIS'];  
      $TANGGAL_KELUAR = $rpx[0]['TANGGAL_KELUAR'];
      $NO_ABOKAT = $rpx[0]['NO_ABOKAT'];
      $SEBAB_KELUAR = $rpx[0]['SEBAB_KELUAR'];
      $DIAGNOSA_AKHIR = $rpx[0]['DIAGNOSA_AKHIR'];
      $FAKTOR_RESIKO = $rpx[0]['FAKTOR_RESIKO'];
      $DOKTER_OP = $rpx[0]['DOKTER_OP'];
      $PERAWAT_SCRUB = $rpx[0]['PERAWAT_SCRUB'];
      $JENIS_OP = $rpx[0]['JENIS_OP'];
      $TIPE_OP = $rpx[0]['TIPE_OP'];
      $LAMA_OP = $rpx[0]['LAMA_OP'];
      $ASA_SKOR = $rpx[0]['ASA_SKOR'];
      $RISK_SKOR = $rpx[0]['RISK_SKOR'];
      $CATETER_PERIFER = $rpx[0]['CATETER_PERIFER'];
      $_CATETER_PERIFER = explode('#', $CATETER_PERIFER);
      $CATETER_PERIFER_1 = date_empty_1970($_CATETER_PERIFER[0]);
      $CATETER_PERIFER_2 = date_empty_1970($_CATETER_PERIFER[1]);

      $CATETER_SENTRAL = $rpx[0]['CATETER_SENTRAL'];
      $_CATETER_SENTRAL = explode('#', $CATETER_SENTRAL);
      $CATETER_SENTRAL_1 = date_empty_1970($_CATETER_SENTRAL[0]);
      $CATETER_SENTRAL_2 = date_empty_1970($_CATETER_SENTRAL[1]);

      $CATETER_URINE = $rpx[0]['CATETER_URINE'];
      $_CATETER_URINE = explode('#', $CATETER_URINE);
      $CATETER_URINE_1 = date_empty_1970($_CATETER_URINE[0]);
      $CATETER_URINE_2 = date_empty_1970($_CATETER_URINE[1]);

      $VENTILASI_MEKANIK = $rpx[0]['VENTILASI_MEKANIK'];
      $_VENTILASI_MEKANIK = explode('#', $VENTILASI_MEKANIK);
      $VENTILASI_MEKANIK_1 = date_empty_1970($_VENTILASI_MEKANIK[0]);
      $VENTILASI_MEKANIK_2 = date_empty_1970($_VENTILASI_MEKANIK[1]);

      $ANTIBIOTIKA = $rpx[0]['ANTIBIOTIKA'];
      $PROFILAKSIS = $rpx[0]['PROFILAKSIS'];
      $JENIS_OBAT = $rpx[0]['JENIS_OBAT'];
      $BAKTEREMIA = $rpx[0]['BAKTEREMIA'];
      $VAP = $rpx[0]['VAP'];
      $INFEKSI_KEMIH = $rpx[0]['INFEKSI_KEMIH'];
      $INFEKSI_LUKA_OP = $rpx[0]['INFEKSI_LUKA_OP'];
      $DEKUBITUS = $rpx[0]['DEKUBITUS'];
      $PLENITIS = $rpx[0]['PLENITIS'];

      $CREATED_BY= $rpx[0]['CREATED_BY'];
      $jenis_layanan = $rpx[0]['JENIS_RAWAT'];
        
  
}  else {
    return redirect()->to(base_url());
    exit();
}
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 
 $this->db->query("update t_ppi set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where ID='".trim($this->request->getGet('idt'))."' limit 1"); 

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
     RM-15D  &nbsp; &nbsp; 
    </td>
 </tr>
  <tr>
    <td align="center">
           <span class="font14" align="center"><strong><u>Form PPI<u></strong></span> 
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
				
      <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr>
    <td width="15%">Tgl periksa</td>
    <td width="35%"><?=dateformatindo(@$TANGGAL)?></td>
    <td width="15%">Petugas Medis</td>
    <td width="35%"><?php echo $this->simrs->get_nama_karyawan(@$PETUGAS_MEDIS); ?></td>
  </tr>
  <tr>
    <td width="15%">No. Abokat</td>
    <td width="35%"><?=@$NO_ABOKAT?></td>
    <td width="15%">Cara Dirawat</td>
    <td width="35%"><?php echo ($jenis_layanan == 2) ? 'IGD' : (($jenis_layanan == 3) ? 'Rawat jalan' : 'Rawat inap'); ?></td>
  </tr>
</table>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr class="bg-teal">
    <td>Tempat dirawat</td>
  </tr>
   <tr>
    <td> <?php
        $qr = $this->db->query("select a.JAMREG,a.KELUARPOLY,b.NAMA as poly
from t_pendaftaran a 
left join m_poly b on a.KDPOLY=b.ID
where a.IDXDAFTAR='".$idxdaftar."' and a.BATAL=0 order by a.JAMREG asc");
   $qr1 = $this->db->query("select a.TGL_MASUKRS,a.TGL_KELUARRS,b.NAMA as namaruang,a.NOTT
from t_history_ranap a 
left join m_ruang b on a.IDRUANG=b.ID
where a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID=1 order by a.TGL_MASUKRS asc");
        echo '<table width="98%" border="1" cellpadding="2" cellspacing="0" class="font11" align="center">';
        echo '<tr>';
        echo '<td width="20%">Klinik/Ruang</td>';
        echo '<td width="40%">Tanggal Masuk</td>';
        echo '<td width="40%">Tanggal Keluar</td>';
        echo '</tr>';
        foreach ($qr->getResultArray() as $rr) {
          echo '<tr>';
          echo '<td width="20%">'.$rr['poly'].'</td>';
          echo '<td width="40%">'.date_empty_1970(dateformatindo($rr['JAMREG'],92)).'</td>';
          echo '<td width="40%">'.date_empty_1970(dateformatindo($rr['KELUARPOLY'],92)).'</td>';
          echo '</tr>';
        }
         foreach ($qr1->getResultArray() as $rr1) {
          echo '<tr>';
          echo '<td width="20%">'.$rr1['namaruang'].' / '.$rr1['NOTT'].'</td>';
          echo '<td width="40%">'.date_empty_1970(dateformatindo($rr1['TGL_MASUKRS'],92)).'</td>';
          echo '<td width="40%">'.date_empty_1970(dateformatindo($rr1['TGL_KELUARRS'],92)).'</td>';
          echo '</tr>';
        }
        echo '</table>';
      ?></td>
  </tr>
</table>
<table  width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr>
    <td width="15%">Tanggal Keluar</td>
    <td width="35%"><?=date_empty_1970(dateformatindo(@$TANGGAL_KELUAR,92))?></td>
     <td width="15%">Sebab Keluar</td>
    <td width="35%"><?=@$SEBAB_KELUAR?></td>
  </tr>
   <tr>
    <td width="15%">Diagnosa Akhir</td>
    <td width="35%"><?=@$DIAGNOSA_AKHIR?></td>
     <td width="15%">Faktor Resiko</td>
    <td width="35%"><?=@$FAKTOR_RESIKO?></td>
  </tr>
</table>
<table  width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr  class="bg-teal">
    <td colspan="4">Operasi</td>
  </tr>
  <tr>
    <td width="15%">Ahli Bedah</td>
    <td width="35%"><?=$this->simrs->get_nama_karyawan(@$DOKTER_OP)?></td>
    <td width="15%">Scrub Nurse</td>
    <td width="35%"><?=$this->simrs->get_nama_karyawan(@$PERAWAT_SCRUB)?></td>
  </tr>
  <tr>
    <td width="15%">Jenis Operasi</td>
    <td width="35%"><?php $array_item = array('App' => '1', 'Hernia' => '2', 'CABG' => '3'); echo extract_checkbox_val(@$JENIS_OP,$array_item); ?></td>
    <td width="15%">Tipe Operasi</td>
    <td width="35%"><?php $array_item = array('Terbuka'=>'1','Tertutup'=>'2'); echo extract_radio_single_1(@$TIPE_OP,$array_item); ?></td>
  </tr>
   <tr>
    <td width="15%">Lama Operasi</td>
    <td width="35%"><?php $array_item = array('Bersih'=>'1','Bersih Kontaminasi'=>'2','Kontaminasi'=>'3','Kotor'=>'4'); echo extract_radio_single_1(@$LAMA_OP,$array_item); ?></td>
    <td width="15%">ASA Score</td>
    <td width="35%"><?php $array_item = array('1 jam'=>'1','2 jam'=>'2','5 jam'=>'3'); echo extract_radio_single_1(@$ASA_SKOR,$array_item); ?></td>
  </tr>
   <tr>
    <td width="15%">Risk Score</td>
    <td width="35%"><?=@$RISK_SKOR?></td>
    <td width="15%"></td>
    <td width="35%"></td>
  </tr>
</table>
<table  width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr  class="bg-teal">
    <td colspan="4">Pemasangan Alat</td>
  </tr>
  <tr>
    <td width="15%">Intra vena cateter perifer</td>
    <td width="35%"><?=date_empty_1970(dateformatindo(@$CATETER_PERIFER_1,92))?> s/d 
    <?=date_empty_1970(dateformatindo(@$CATETER_PERIFER_2,92))?>
    </td>
    <td width="15%">Intra vena cateter sentral</td>
    <td width="35%"><?=date_empty_1970(dateformatindo(@$CATETER_SENTRAL_1,92))?> s/d 
    <?=date_empty_1970(dateformatindo(@$CATETER_SENTRAL_2,92))?></td>
  </tr>
  <tr>
    <td width="15%">Kateter Urine</td>
    <td width="35%"><?=date_empty_1970(dateformatindo(@$CATETER_URINE_1,92))?> s/d 
    <?=dateformatindo(@$CATETER_URINE_2,92)?></td>
    <td width="15%">Ventilasi Mekanik</td>
    <td width="35%"><?=date_empty_1970(dateformatindo(@$VENTILASI_MEKANIK_1,92))?> s/d 
    <?=date_empty_1970(dateformatindo(@$VENTILASI_MEKANIK_2,92))?>
    </td>
  </tr>
  
</table>
<table  width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
 
  <tr>
    <td width="15%">Nama Antibiotika</td>
    <td width="35%"><?php	
    $array_item = [ '1' => 'Tidak Ada', '2' => 'Ada' ];
    echo extract_radio_text(@$ANTIBIOTIKA, $array_item);
    ?></td>
    <td width="15%">Profilaksis / Pengobatan</td>
    <td width="35%"><?=@$PROFILAKSIS?></td>
  </tr>
  <tr>
    <td width="15%">Nama / Jenis Obat</td>
    <td width="35%"><?=@$JENIS_OBAT?></td>
    <td width="15%"></td>
    <td width="35%"></td>
  </tr>
  
</table>
<table  width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr  class="bg-teal">
    <td colspan="4">Infeksi Nosokomial yang terjadi</td>
  </tr>
  <tr>
    <td width="15%">Bakteremia / sepsis</td>
    <td width="35%"><?=@$BAKTEREMIA?></td>
    <td width="15%">VAP</td>
    <td width="35%"><?=@$VAP?></td>
  </tr>
  <tr>
    <td width="15%">Infeksi saluran kemih</td>
    <td width="35%"><?=@$INFEKSI_KEMIH?></td>
    <td width="15%">Infeksi luka operasi</td>
    <td width="35%"><?=@$INFEKSI_LUKA_OP?></td>
  </tr>
   <tr>
    <td width="15%">Dekubitus</td>
    <td width="35%"><?=@$DEKUBITUS?></td>
    <td width="15%">Phlebitis</td>
    <td width="35%"><?=@$PLENITIS?></td>
  </tr>
</table>
				

<br><br>
<table width="100%" border="0" cellpadding="2" cellspacing="2" class="font11">
    <tr>
        <td align="center">
        ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>
        </td>
        <td width="30%" align="center">
        Kepanjen, <?=dateformatindo($TANGGAL,71)?><br>
        Petugas Medis <br><br>
       <?=$this->simrs->dsp_ttd_large($PETUGAS_MEDIS)?> <br><br>
        <?=$this->simrs->get_nama_karyawan($PETUGAS_MEDIS)?>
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