<?php
//echo strlen($idxdaftar);
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    return redirect()->to(base_url('laboratorium'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
      return redirect()->to(base_url('laboratorium'));
      exit();
} else {

  $idx = $idxdaftar = trim($this->request->getGet('idx'));
  $idp = $idxpasien = trim($this->request->getGet('idp'));
  $khash = trim($this->request->getGet('khash'));
  $qpx = $this->mranap->get_pasien_ranap_1($idx,$idp);
    if (count($qpx->getResult()) > 0 ) {
        $rpx = $qpx->getResult('array');
        $ida = $rpx[0]['ID_ADMISSION'];
        $idxdaftar = $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $namapx = $rpx[0]['namapasien'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $umur_th = $rpx[0]['UMUR'];
        $umur_th_only = trim(substr($umur_th, 0, 2));
        $umur_px = preg_match('/(\d+)\s*tahun\s*(\d+)\s*bulan\s*(\d+)\s*hari/', $umur_th, $matches);
        $umur_tahun = @$matches[1];
        $umur_bulan = @$matches[2];
        $umur_hari  = @$matches[3];
        $jenis_kelamin = $rpx[0]['JENISKELAMIN'];
        $kdrujuk = $rpx[0]['KDRUJUK'];
		$kdpoly = $idkamar  = $rpx[0]['IDRUANG'];
        $dpjp =  $rpx[0]['DOKTERPJ'];
		$namakamar =  $rpx[0]['namakamar'];
        $nott = $rpx[0]['NOTT'];
        $kelaskamar = $rpx[0]['kelaskamar'];
        $idcarabayar = $kdcarabayar = $rpx[0]['KDCARABAYAR'];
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
        return redirect()->to(base_url('laboratorium'));
        exit();
    }
}  


?>
<section id="idpxtop" class="content sticky-top">
      <div class="alert bg-secondary bg-gradient opacity-25 bold">
        <?php 
				  echo 'No RM :'.$nomr.'; ';  
				  echo '<strong>'.strtoupper($namapx).' ('.$rpx[0]['JENISKELAMIN'].')</strong>; '; 
				  echo dateformatindo($rpx[0]['TGLLAHIR'],71).'; ';
				  echo 'Kamar  :'.$namakamar.'/'.$nott.'; ';
				  echo 'Tgl MRS Awal:'.dateformatindo($tgl_masukrs_awal).'; ';
          echo 'Cara Bayar :';
            if ($idcarabayar=='2') {
              echo  $carabayar.'(No Kartu:'.substr_replace($nokartu,'***',-5).', Kelas:'.$this->mapp->get_kelas($kelas_asal).')';   
            } else {
              echo $carabayar;
            }
		    ?>
         <br> 
        <a class="btn btn-sm btn-info" href="#" OnClick="popUp('<?=base_url()?>browse/riwayat_pasien/<?=$idxdaftar?>/<?=$idxpasien?>?s=4');" id="riwayat_pasien">
                Riwayat Pemeriksaan</a>
	</div>
</section>
<section id="idpx" class="content">

<div class="card card-info card-outline card-outline-tabs">
    <div class="card-header p-0 border-bottom-0">
        <?=card_element()?>
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" id="idpx" data-toggle="pill" href="#idpx" role="tab" aria-controls="custom-tabs-four-home" aria-selected="true">ID Pasien</a>
            </li>
              <li class="nav-item">
                <a class="nav-link" href="#addorder"  id="addorder-tab" data-toggle="tab" role="tab"><i class="fa fa-plus"></i> Tambah Order</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" OnClick="popUp('<?=base_url()?>browse/riwayat_pasien/<?=$idxdaftar?>/<?=$idxpasien?>?s=4');" id="riwayat_pasien">Riwayat Pemeriksaan</a>
            </li>
        
            <li class="nav-item">
                <a class="nav-link" href="#" OnClick="popUp('<?=base_url()?>browse/status_pembayaran?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>');" id="status_pembayaran">Status Pembayaran</a>
            </li>
      
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">
            <div class="tab-pane fade active show" id="idpx" role="tabpanel">
            <div class="row border-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                    No RM
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$nomr?> 
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                  Kamar / NoTT
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$namakamar?> / <?=$nott?>
                </div>
                                        
            </div>
            <div class="row border-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                    Nama Pasien
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?php echo '<strong>'.strtoupper($namapx).'</strong>'; ?>
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Cara Bayar
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?php
                        if ($idcarabayar=='2') {
                          echo  $carabayar.'(No Kartu:'.substr_replace($rpx[0]['NOKARTU'],'***',-5).', Kelas:'.$this->mapp->get_kelas($kelas_asal).')';   
                        } else {
                          echo $carabayar;
                        }
                      ?>
                </div>
            
            </div>

            <div class="row border-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Alamat Pasien
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$alamat?> 
                    <?php 
                    if($idkecamatan!='') {
                        $qkec = $this->mapp->qkecamatan($idkecamatan);
                        if ($qkec->getNumRows() > 0) {
                            $rkec = $qkec->getResultArray();
                            $namakecamatan = 'Kec. '.@$rkec[0]['NAMAKECAMATAN'];
                        } else {
                            $namakecamatan = '';
                        }
                    }        
                    ?>      
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
              DPJP
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    :  <?php if (trim($dpjp)!='') { echo $this->simrs->get_nama_karyawan($dpjp); } ?>
                </div>
            </div>

            <div class="row border-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Jenis Kelamin
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=get_jenis_kelamin($rpx[0]['JENISKELAMIN'])?>
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Tgl MRS Awal / Tgl M Ruang
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=dateformatindo($tgl_masukrs_awal)?> / <?=dateformatindo($tgl_masukrs)?>
                </div>
                
            </div>

            <div class="row border-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Tanggal Lahir
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    :  <?=dateformatindo($rpx[0]['TGLLAHIR'],71)?>
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
               Status Masuk Ranap
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                : <?=$status_masuk?>
                </div>
            </div>

            <div class="row border-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Umur
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$umur_th?>
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Status Kunjungan
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                : <?=$kunjungan?>
                </div>
            </div>
                                      
            <div class="row border-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                No NIK
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?php if(!empty($rpx[0]['NOKTP'])) { echo substr_replace($rpx[0]['NOKTP'],'***',-5); } ?>
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Nama Ayah / Ibu
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                : <?=$rpx[0]['NAMA_AYAH']?> / <?=$rpx[0]['NAMA_IBU']?>
                </div>
            </div>
                
            <div class="row border-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Agama
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=get_agama($rpx[0]['AGAMA'])?></div>
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Nama PJ / Telp PJ
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                : <?=$rpx[0]['PJ_1']?> / <?=$rpx[0]['TELP_PJ1']?></div>
            </div>
                                      
            <div class="row border-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Pendidikan
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$rpx[0]['pendidikan']?></div>
                    
                
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                    Norawat
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 text-bold">
                  : <?=$norawat?>
                </div>
                                      
            </div>
        </div>
        <div class="tab-pane fade" id="addorder" role="tabpanel">
            <?php include APPPATH.'Views/lab/forms/inc.addorder.php'; ?>
          </div>
    </div>

</div>  

</section>  

<script>
$('section#idpxtop').hide();	
$(document).scroll(function() {	
	 var y = $(this).scrollTop();
  if (y > 300) {
    $('section#idpxtop').show();
  } else {
    $('section#idpxtop').hide();
  }

});

</script>