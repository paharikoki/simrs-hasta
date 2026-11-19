<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->db = db_connect();
if (strlen($idx)>'9' OR ctype_digit($idx)==FALSE) {
    redirect()->to(base_url(), 'refresh');
    exit();
} 
else if (ctype_digit($idp)==FALSE) {
    redirect()->to(base_url(), 'refresh');
        exit();
} else {

    $idx=trim($idx);
    $idp=trim($idp);
    $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
        $rpx = $qpx->getResultArray();
        $namapx = $rpx[0]['NAMA'];
        $idxdaftar = $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $umur_th = $rpx[0]['UMUR'];
				$umur_th_only = trim(substr($umur_th, 0, 3));
        $kdpoly = $idkamar  = $rpx[0]['KDPOLY'];
        $kddokter =  $rpx[0]['KDDOKTER'];
        $dpjp =  $rpx[0]['DPJP'];
        $namaklinik =  $rpx[0]['namaklinik'];
        $idcarabayar = $rpx[0]['IDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $kelompok_pasien =  $rpx[0]['namakelompok'];
        $cara_masuk = $rpx[0]['KDRUJUK'];
        $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
        $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
        $kelas = $rpx[0]['KELAS_RAWAT'];
    } else {
        redirect()->to(base_url(), 'refresh');
        exit();
    }
}
?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">PROFIL RINGKASAN MEDIS RAWAT JALAN </h3>
            
            </div>
            <div class="card-body">
            <div align="right">
<a href="<?=base_url('browse/prmrj_ekspor/'.$idx.'/'.$idp.'')?>"><input type="button" name="back" value="Export to Excel" class="btn btn-success btn-sm"></a>  &nbsp; <input type="button" name="back" id="close" value="Close" class="btn btn-primary btn-sm" onClick="javascript:window.close();">
</div><br>
<div class="content">
           <table width="100%" class="table table-bordered">
                <tr><td width="10%">No RM</td><td> : <?=$nomr?></td></tr>
                <tr><td>Nama</td><td> : <?=$namapx?></td></tr>
    </table>
    <h5>Riwayat Pemeriksaan Dokter</h5>
	<?php 
	$qr = $this->mrajal->riwayat_asmedis($idxpasien); 
	$NO=1;
	?>
                <table border="1" class="table table-bordered table-responsive table-hover table-striped" width="98%" title="Ringkasan Riwayat Rawat Jalan Pasien">
                    <tr valign="top">
                    <thead  class="bg-gradient-cyan">
                        <th width="5%">No</th>
                        <th width="10%">Tanggal &amp; Jam</th>
                        <th width="10%">Kamar / Ruang</th>
                        <th width="15%">Alasan Konsul</th>
                        <th width="10%">Nama Dokter</th>
                        <th width="10%">Diagnosis</th>
                        <th width="20%">Terapi</th>
                        <th width="10%">Planning</th>
                       
                    </thead>
                    </tr>
      <?php foreach($qr->getResultArray() as $rr) { ?>              
                    <tr valign="top">
                        <td><?=$NO?></td>
                        <td><?=$rr['TANGGAL']?> <?=$rr['JAM_MULAI']?>
                        <?php
						$qcek_medis = $this->mrajal->cek_diagnosaterapi($rr['IDXDAFTAR']);
                      if ($rr['KASUS_BL']=='1') {  
				$_link_medis = $this->mapp->linkasesmen_klinik($rr['KDPOLY'],'1.0');
                      } else {
                        $_link_medis = $this->mapp->linkasesmen_klinik($rr['KDPOLY'],'1.1');
                      }
				$link_as_medis = base_url().$_link_medis.'?idx='.$rr['IDXDAFTAR'].'&idp='.$rr['IDXPASIEN'].'&print=ok';
				if ($qcek_medis->getNumRows() > 0 ) {
				$btn_act1 = '
				<a href="'.$link_as_medis.'" target="_blank" class="btn btn-success btn-sm" type="button" title="Asesmen Dokter">
				 Detail
				</a>
				';
				} else {
				$btn_act1 = '
				<span class="btn btn-info btn-sm" type="button" title="Asesmen Dokter">
				 Belum Diperiksa 
				</span>
				';
				} 
                echo '<br>'.$btn_act1;
                ?>
		                  
                        </td>
                        <td><?php $qp = $this->mapp->qpoly($rr['KDPOLY']); 
													$rp = $qp->getResultArray();
													echo $rp[0]['NAMA'];
													?></td>
                         <td><?=$rr['KONSULTASI_SITUATION']?></td>
                         <td><?=$this->simrs->get_nama_karyawan($rr['DPJP'])?></td>
                         
                         <td><?php 
	echo '- '.$this->mapp->get_icd10($rr['ICD_10DOK']).'<br>';
	if (trim($rr['ICD_10DOK2'])!='')  { echo $this->mapp->get_icd10($rr['ICD_10DOK2']); } ?></td>
						
                          <td><?php
	$qobat = $this->mrajal->terapi_obat(trim($rr['IDXPASIEN']),trim($rr['IDXDAFTAR']));
  if ($qobat->getNumRows() > 0 ) : 
  foreach ($qobat->getResultArray() as  $robat ) {
	  if ($robat['NAMA_OBAT']!='') : 
	echo  '- '.$robat['NAMA_OBAT'].' | '.$robat['JUMLAH'].' | '.$robat['WAKTU'].' | '.$robat['SIGNA'].' | '.$robat['RUTE'].'<br> '; 
	  endif;
  }
  endif;
  											 
                         
	$qobat = $this->mrajal->terapi_obat_racikan(trim($rr['IDXPASIEN']),trim($rr['IDXDAFTAR']));
  if ($qobat->getNumRows() > 0 ) : 
  foreach ($qobat->getResultArray() as  $robat ) {
	  if ($robat['NAMA_OBAT']!='') : 
	echo  '- '.nl2br(str_replace('#',' + ',$robat['NAMA_OBAT'])).' | '.$robat['JUMLAH'].' | '.$robat['WAKTU'].' | '.$robat['SIGNA'].' | '.$robat['RUTE'].'<br> '; 
	  endif;
  }
  endif;
				
  ?></td>
                           <td><?=$rr['PLANCARE']?></td>
                         
                    </tr>
           <?php $NO++; } ?>         
                   
                </table>
 </div>               
           
            </div>
        </div> 
    </section>
</div> 
 
    <?=$this->include('tpl/footer_popup')?>

</body>
</html>