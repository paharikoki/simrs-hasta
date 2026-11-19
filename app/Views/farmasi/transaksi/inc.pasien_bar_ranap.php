<?php
$adm = $this->db->table('t_admission')->where('IDXDAFTAR', $idx)->where('IDXPASIEN', $idp)->get()->getRowArray();
$qpx = $this->mranap->get_pasien_ranap($adm['ID_ADMISSION']);

//if ($qpx->getResult()) {
$rpx = $qpx->getResultArray();
$ida = $rpx[0]['ID_ADMISSION'];
$idxdaftar = $rpx[0]['IDXDAFTAR'];
$idxpasien =  $rpx[0]['IDXPASIEN'];
$namapx = html_decode($rpx[0]['namapasien']);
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
?>
<section id="idpxtop" class="content sticky-top">
       <div class="alert bg-secondary bg-gradient opacity-25 bold">
        <?php 
				 echo 'No RM :'.$nomr.'; ';  
				 echo '<strong>'.strtoupper(html_decode($namapx)).' ('.$rpx[0]['JENISKELAMIN'].')</strong>; '; 
				 echo dateformatindo($rpx[0]['TGLLAHIR'],71).'; ';
				 echo 'Kamar  :'.$namakamar.'/'.$nott.'; ';
				 echo 'Tgl MRS Awal:'.dateformatindo($tgl_masukrs_awal).'; ';
                 echo 'Cara Bayar :';
                 if ($idcarabayar=='2') {
                    //echo  $carabayar.'(No Kartu:'.substr_replace($nokartu,'***',-5).', Kelas:'.$this->mapp->get_kelas($kelas_asal).')';  
                    echo  $carabayar.'(No Kartu:'.$nokartu.', Kelas:'.$this->mapp->get_kelas($kelas_asal).')';   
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
                    <a class="nav-link active" id="pasien-tab" data-toggle="tab" href="#pasien" aria-controls="custom-tabs-four-home" aria-selected="true">ID Pasien</a>
                </li>
                <?php if (!empty($dataObat) || !empty($dataObatRacik)) { ?>
                <li class="nav-item">
                    <a class="nav-link" id="resep-tab" data-toggle="tab" href="#resep">Resep Dokter</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" OnClick="popUp('<?=base_url()?>browse/riwayat_pasien/<?=$idxdaftar?>/<?=$idxpasien?>?s=4');" id="riwayat_pasien">Riwayat Pemeriksaan</a>
                </li>
                <?php } ?>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane fade active show" id="pasien" role="tabpanel" aria-labelledby="pasien-tab">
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
                            : <?php echo '<strong>'.strtoupper(html_decode($namapx)).'</strong>'; ?>
                        </div>
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        Cara Bayar
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                            : <?php
                                if ($idcarabayar=='2') {
                                    //echo  $carabayar.'(No Kartu:'.substr_replace($rpx[0]['NOKARTU'],'***',-5).', Kelas:'.$this->mapp->get_kelas($kelas_asal).')'; 
                                    echo  $carabayar.'( '.$rpx[0]['NOKARTU'].', Kelas:'.$this->mapp->get_kelas($kelas_asal).')'; 
                                    echo (trim($rpx[0]['NOSEP'])!='')?'<br>No SEP : '.$rpx[0]['NOSEP'].'':'';  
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
                            :  <?php if (trim($dpjp)!='') { echo '<strong>'.$this->simrs->get_nama_karyawan($dpjp).'</strong>'; } ?>
                            <?php
                            $qk = $this->db->query("select KDDOKTER from t_konsul_ranap where IDXDAFTAR='".$idxdaftar."' and JENIS_LAYANAN='4' and STATUSID=1 group by KDDOKTER order by ID ASC");
                            if ($qk->getNumRows() > 0) {
                            ?>
                            <div class="text-xs pl-2">Dokter Rawat Bersama : <br>
                            <?php
                            $i=1;
                            foreach ($qk->getResultArray() as $rk) {
                                $dokter = $this->simrs->get_nama_karyawan($rk['KDDOKTER']);
                                echo $i.'. '.$dokter.' <br>';
                                $i++;   
                            }
                        
                            ?>
                            </div>
                            <?php } ?>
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
                            
                        
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2" id="blinker">
                                <strong>                                    
                            Alergi
                                </strong>
                        
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" id="blinker1">
                        <?php echo $this->simrs->get_alergi($idxpasien); ?>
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
<script type="text/javascript" src="<?=JS_URL?>toaster.js"></script>
<?php 
	$qa = $this->mrajal->qget_alergi($idxpasien);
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

        function display_mpp ()
			{
				var priority = 'danger';
				var title    = 'Catatan';
				var message  = 'Pasien ini Ada Kasus Kelola MPP <?php if (session()->get('levelid')==9 OR session()->get('levelid')==8 OR session()->get('levelid')==1) { echo '<br><button class="btn-sm btn-default" id="btnterminasi_mpp" kode="'.$idxdaftar.'">Terminasi</button>\';'; } else { echo '\';'; }  ?>

				$.toaster({ priority : priority, title : title, message : message });
			}
			
			function display_ttv_med()
			{
				var priority = 'warning';
				var title    = 'Catatan';
				var message  = 'Pasien <strong>EWS MEDIUM</strong> harus TTV tiap 1 Jam, sesuaikan tindak lanjut asuhan yg diberikan';
				$.toaster({ priority : priority, title : title, message : message });
			}
			
			function display_ttv_high()
			{
				var priority = 'warning';
				var title    = 'Catatan';
				var message  = 'Pasien <strong>EWS HIGH</strong> harus TTV tiap 15 menit, sesuaikan tindak lanjut asuhan yg diberikan';
				$.toaster({ priority : priority, title : title, message : message });
			}
			
    function start ()
			{
				if (!interval)
				{
					interval = setInterval(function ()
					{
						
						display_mpp();
						
					}, 1500);
				}
				this.blur();
			}
			
			 function start1 ()
			{
				if (!interval1)
				{
					interval1 = setInterval(function ()
					{
						
						display_ttv_med();
					}, 1500);
				}
				this.blur();
			}
			
			 function start2 ()
			{
				if (!interval2)
				{
					interval2 = setInterval(function ()
					{
						
						display_ttv_high();
					}, 1500);
				}
				this.blur();
			}
		 
    var running = true;
    var interval;
    var interval1;
    var interval2;
    $(document).ready(function(){
    <?php 
	$qmpp = $this->db->query("select KESIMPULAN_MPP from t_mpp where IDXDAFTAR='".$idxdaftar."' and COALESCE(TERMINASI_ALERT, 0) <> 1 order by ID DESC limit 1");
	if ($qmpp->getNumRows() > 0 ) {
	  $rmpp = $qmpp->getResultArray();	
	if (@$rmpp[0]['KESIMPULAN_MPP']==1) : ?>
	display_mpp ();	
	start();
	<?php endif; } ?>
	
	 <?php 
	$qmpp1 = $this->db->query("
select TOTAL_SCORE from t_pemeriksaan_ttv where IDXDAFTAR='".$idxdaftar."' and STATUSID=1 order by ID DESC limit 1");
	if ($qmpp1->getNumRows() > 0 ) {
	  $rmpp1 = $qmpp1->getResultArray();	
	if (@$rmpp1[0]['TOTAL_SCORE']>=5 and @$rmpp1[0]['TOTAL_SCORE']<=6) { ?>
	display_ttv_med();	
	start1();
	<?php } else if (@$rmpp1[0]['TOTAL_SCORE']>=7) {?>
	display_ttv_high();	
	start2();
	<?php }} ?>
    $('body #toaster').on('click', '#btnterminasi_mpp', function () {
		var kode 	= $(this).attr('kode');
	 open_modal('Terminasi MPP','<?=base_url()?>rawatinap/terminasi_mpp_konfirm/'+kode,'Loading..');
    });
});


		    

</script>