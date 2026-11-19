<?php
$qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);

//if ($qpx->getResult()) {
$rpx = $qpx->getResult('array');
$namapx = $rpx[0]['NAMA'];
$idxdaftar = $rpx[0]['IDXDAFTAR'];
$idxpasien =  $rpx[0]['IDXPASIEN'];
$norawat = $rpx[0]['NORAWAT'];
$nomr= $rpx[0]['NOMR'];
$umur_th = $rpx[0]['UMUR'];
$umur_th_only = trim(substr($umur_th, 0, 3));
$kdrujuk = $rpx[0]['KDRUJUK'];
$kdpoly = $idkamar  = $rpx[0]['KDPOLY'];
$kddokter =  $rpx[0]['KDDOKTER'];
$dpjp =  $rpx[0]['DPJP'];
$namaklinik =  $rpx[0]['namaklinik'];
$idcarabayar = $rpx[0]['IDCARABAYAR'];
$carabayar =  $rpx[0]['carabayar'];
$kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
$idkelompok_pasien =  $rpx[0]['ID_KELOMPOK_PASIEN'];
$kelompok_pasien =  $rpx[0]['namakelompok'];
$cara_masuk = $rpx[0]['KDRUJUK'];
$transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
$transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
$kelas = $rpx[0]['KELAS_RAWAT'];
?>
<section id="idpxtop" class="content sticky-top">
       <div class="alert bg-secondary bg-gradient opacity-25 bold">
        <?php 
				 echo 'No RM :'.$nomr.'; ';  
				 echo '<strong>'.strtoupper($namapx).' ('.$rpx[0]['JENISKELAMIN'].')</strong>; '; 
				 echo dateformatindo($rpx[0]['TGLLAHIR'],71).'; ';
				 echo 'Klinik  :'.$rpx[0]['namaklinik'].'; ';
				 echo 'Tgl MRS :'.dateformatindo($rpx[0]['JAMREG']).'; ';
                 echo 'Cara Bayar :';
                 if ($idcarabayar=='2') {
                    echo  $carabayar.'(No Kartu:'.substr_replace($rpx[0]['NOKARTU'],'***',-5).', Kelas:'.$rpx[0]['KELAS_JKN'].')';   
                 } else {
                    echo $carabayar;
                 }
		?>
         <br> 
                <a class="btn btn-sm btn-info" href="#" OnClick="popUp('<?=base_url()?>browse/riwayat_pasien/<?=$this->request->getGet('idx')?>/<?=$this->request->getGet('idp')?>?s=3');" id="riwayat_pasien">
                Riwayat Pemeriksaan</a>
	</div>
</section>
<section id="idpx" class="content">
    <div class="card card-info card-outline card-outline-tabs">
        <div class="card-header p-0 border-bottom-0">
            <?=card_element()?>
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link active" id="pasien-tab" data-toggle="tab" href="#pasien" aria-controls="custom-tabs-four-home" aria-selected="true">ID Pasien</a>
                </li>
                <?php if (!empty($dataObat) || !empty($dataObatRacik)) { ?>
                <li class="nav-item">
                    <a class="nav-link" id="resep-tab" data-toggle="tab" href="#resep">Resep Dokter</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" OnClick="popUp('<?=base_url()?>browse/riwayat_pasien/<?=$this->request->getGet('idx')?>/<?=$this->request->getGet('idp')?>?s=3');" id="riwayat_pasien">Riwayat Pemeriksaan</a>
                </li>
                <?php } ?>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane fade active show" id="pasien" role="tabpanel" aria-labelledby="pasien-tab">
                    <div class="row borders-bottom">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                            No RM
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?=$nomr?> 
                        </div>
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                            Klinik/Kamar
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?=$rpx[0]['namaklinik']?>
                        </div>
                    </div>
                    
                    <div class="row borders-bottom">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                            Nama Pasien
                        </div>
                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?php echo '<strong>'.strtoupper($rpx[0]['NAMA']).'</strong>'; ?>
                        </div>
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Cara Bayar
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?php
                                if ($idcarabayar=='2') {
                                    echo  $carabayar.'(No Kartu:'.substr_replace($rpx[0]['NOKARTU'],'***',-5).', Kelas:'.$rpx[0]['KELAS_JKN'].')';   
                                } else {
                                    echo $carabayar;
                                }
                                ?>
                        </div>
                    
                    </div>

                    <div class="row borders-bottom">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Alamat Pasien
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?=$rpx[0]['ALAMAT']?> <?=$rpx[0]['NAMAKECAMATAN']?>
                        </div>
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                    DPJP
                        </div>
                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            :  <?php if (trim($dpjp)=='') { echo $this->simrs->get_nama_karyawan($kddokter); } else { echo $this->simrs->get_nama_karyawan($dpjp); } ?>
                        </div>
                    </div>

                    <div class="row borders-bottom">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Jenis Kelamin
                        </div>
                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?=get_jenis_kelamin($rpx[0]['JENISKELAMIN'])?>
                        </div>
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Tgl MRS
                        </div>
                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?=dateformatindo($rpx[0]['JAMREG'])?>
                        </div>
                        
                    </div>

                    <div class="row borders-bottom">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Tanggal Lahir
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            :  <?=dateformatindo($rpx[0]['TGLLAHIR'],71)?>
                        </div>
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Status Kunjungan
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$kunjungan?>
                        </div>
                    </div>

                    <div class="row borders-bottom">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Umur
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?=$rpx[0]['UMUR']?>
                        </div>
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Nama Ibu
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$rpx[0]['NAMA_IBU']?>
                        </div>
                    </div>
                                            
                    <div class="row borders-bottom">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        No NIK
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?php if(!empty($rpx[0]['NOKTP'])) { echo substr_replace($rpx[0]['NOKTP'],'***',-5); } ?>
                        </div>
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Nama PJ / Telp PJ
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        : <?=$rpx[0]['PJ_NAMA']?> / <?=$rpx[0]['PJ_PHONE']?></div>
                    </div>
                        
                    <div class="row borders-bottom">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Agama
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?=get_agama($rpx[0]['AGAMA'])?></div>
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                        
                        </div>
                    </div>
                                            
                    <div class="row borders-bottom">
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Pendidikan
                        </div>
                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?=$rpx[0]['pendidikan']?></div>
                            
                        
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2" id="blinker">
                                <strong>                                    
                            Alergi
                                </strong>
                        
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" id="blinker1">
                        <?php echo $this->simrs->get_alergi($idp); ?>
                        
                        
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="resep" role="tabpanel" aria-labelledby="resep-tab">
                    <?php if (!empty($dataObat)) { ?>
                        <table class="table table-bordered">
                            <thead>
                                <td colspan="6">Obat</td>
                                <tr>
                                    <td width="3%">No.</td>
                                    <td width="37%">Nama Obat / Cairan</td>
                                    <td width="15%">Jumlah</td>
                                    <td width="15%">Signa</td>
                                    <td width="15%">Rute</td>
                                    <td width="15%">Waktu/Jam</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($dataObat as $obat) { ?>
                                <tr>
                                    <td><?= $no++ ?>.</td>
                                    <td><?= $obat['NAMA_OBAT'] ?></td>
                                    <td><?= $obat['JUMLAH'] ?></td>
                                    <td><?= $obat['SIGNA'] ?></td>
                                    <td><?= $obat['RUTE'] ?></td>
                                    <td><?= $obat['WAKTU'] ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php } ?>
                    <?php if (!empty($dataObatRacik)) { ?>
                        <table class="table table-bordered">
                            <thead>
                                <td colspan="6">Obat Racikan</td>
                                <tr>
                                    <td width="3%">No.</td>
                                    <td width="52%">Nama Obat / Cairan</td>
                                    <td width="15%">Bentuk Racikan</td>
                                    <td width="15%">Jumlah</td>
                                    <td width="15%">Signa</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($dataObatRacik as $racik) { ?>
                                <tr>
                                    <td><?= $no++ ?>.</td>
                                    <td>
                                        <?php $nama = explode('#', $racik['NAMA_OBAT']);
                                        $dosis = explode('#', $racik['JUMLAH_DOSIS']);
                                        $catatan = explode('#', $racik['CATATAN']);
                                        $noObat = 1;
                                        foreach($nama as $key => $value) { ?>
                                        <?= $noObat++ ?>. <?= $value ?> - <?= $dosis[$key] ?> <?= $catatan[$key] ?><br>
                                        <?php } ?>
                                    </td>
                                    <td><?= $racik['BENTUK_RACIKAN'] ?></td>
                                    <td><?= $racik['JUMLAH'] ?></td>
                                    <td><?= $racik['SIGNA'] ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>  
</section>  
<?php 
	$qa = $this->mrajal->qget_alergi($idp);
	if ($qa->getNumRows() > 0 ) : ?>
	<script>
	var $div2blink = $("#blinker,#blinker1"); 
	var backgroundInterval = setInterval(function(){
	$div2blink.toggleClass("bg-red");
	},1500)
	</script>
	<?php endif; ?>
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
    // Listen for the message from the child window
    function reloadDiv(idp,idx,khash) {
            $.ajax({
                url: '<?=base_url('ajaxload/load_eresepto_asmedis')?>?idp='+idp+'&idx='+idx+'&khash='+khash+'', 
                method: 'GET',
                success: function(data) {
                    $('#reload_obat').html(data);  
                }
            });
    }


</script>