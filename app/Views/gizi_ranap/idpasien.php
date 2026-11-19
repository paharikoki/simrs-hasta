
<div class="card card-info card-outline card-outline-tabs">
    <div class="card-header p-0 border-bottom-0">
    <?=card_element()?>
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link active" id="idpx" data-toggle="pill" href="#idpx" role="tab" aria-controls="custom-tabs-four-home" aria-selected="true">ID Pasien</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" OnClick="popUp('<?=base_url()?>browse/riwayat_pasien/<?=$this->request->getGet('idx')?>/<?=$this->request->getGet('idp')?>?s=4');" id="riwayat_pasien">Riwayat Pemeriksaan</a>
        </li>
      
        <li class="nav-item">
            <a class="nav-link" href="#" OnClick="popUp('<?=base_url()?>browse/status_pembayaran?idx=<?=$this->request->getGet('idx')?>&idp=<?=$this->request->getGet('idp')?>');" id="status_pembayaran">Status Pembayaran</a>
        </li>
       <li class="nav-item">
            <a class="nav-link" href="#" OnClick="popUp('<?=base_url()?>browse/pmrj/<?=$this->request->getGet('idx')?>/<?=$this->request->getGet('idp')?>');" id="pmrj"> <i class="fa fa-stethoscope"></i> PRMRJ</a>
        </li>
    </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">
            <div class="tab-pane fade active show" id="idpx" role="tabpanel">
            <div class="row borders-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                    No RM
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$nomr?> 
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                    Kamar / NOTT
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
                    :  <?php if ($idcarabayar=='2') {
                    echo  $carabayar.'(No Kartu:'.substr_replace($rpx[0]['NOKARTU'],'***',-5).', Kelas:'.$rpx[0]['KELAS_JKN'].')';   
                 } else {
                    echo $carabayar;
                 } ?>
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
               Kelompok Pasien
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    :  <?=$kelompok_pasien?> 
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
                Tgl MRS Awal / Tgl M. Ruang
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=dateformatindo($rpx[0]['JAMREG'])?> /  <?=dateformatindo($rpx[0]['JAMREG'])?>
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
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">Status Masuk Ranap
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                <?=$rpx[0]['pendidikan']?>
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
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" id="blinker1"><strong>
                <?php //echo $this->simrs->get_alergi($idp); 
        $alergi = ''; $output='';
		$i = 1;
		$q = $this->mrajal->qget_alergi($idp,'2');
		foreach ($q->getResultArray() as $row) {
            $alergi = str_replace(['1|'],[''],$row['riwayat_alergi']);
            $oleh = $this->simrs->get_nama_karyawan($row['createdby']);
            $tgl = $row['tanggal'];
            $output.= '- '.$alergi. ' <em class="text-xs">(Diperiksa: '.$oleh.' - '.$tgl.' )</em><br>';	
            $i++;	
		}
		//return substr_replace($alergi,"",-2);
		echo $output;?>
                </strong>
                </div>
                                      
            </div>
                                     
                                   
            
        </div>
    </div>

</div>  
