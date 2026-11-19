<div class="card card-info card-outline card-outline-tabs">
<div class="card-header p-0 border-bottom-0">
<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
<li class="nav-item">
<a class="nav-link active" id="custom-tabs-1-tab" data-toggle="pill" href="#custom-tabs-1" role="tab" aria-controls="custom-tabs-1" aria-selected="true">ID Pasien</a>
</li>
<li class="nav-item">
<a class="nav-link" id="custom-tabs-2-tab" data-toggle="pill" href="#custom-tabs-2" role="tab" aria-controls="custom-tabs-2" aria-selected="false">Tambah Order</a>
</li>

</ul>
</div>
<div class="card-body">
<div class="tab-content" id="custom-tabs-four-tabContent">
<div class="tab-pane fade show active" id="custom-tabs-1" role="tabpanel" aria-labelledby="custom-tabs-1-tab">
   <div class="row borders-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                    No RM
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$rpx[0]['no_mr']?> 
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                    Klinik/Kamar
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$rpx[0]['nama_kamar']?>
                </div>
                                        
            </div>
                                     
            <div class="row borders-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                    Nama Pasien
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?php echo '<strong>'.strtoupper($rpx[0]['nama_lengkap']).'</strong>'; ?>
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Cara Bayar
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?php if ($rpx[0]['pembayaran']=='Sendiri') {
					$carabayar = 'Bayar Sendiri';
				} else if ($rpx[0]['pembayaran']=='Kerja Sama'){
					if ($rpx[0]['admission']!='') {
						$carabayar = $rpx[0]['admission'];
					} else if($rpx[0]['asuransi']!='') {
						$carabayar = $rpx[0]['asuransi'];
					} else if ($rpx[0]['asuransi']=='' AND $rpx[0]['admission']==''){
						$carabayar =$rpx[0]['instansi'];
					}
				}

                if ($carabayar=='BPJS' OR $carabayar=='COVID') {
                   echo  $carabayar.'(No Kartu:'.substr_replace($rpx[0]['no_bpjs'],'***',-5).', Kelas:'.$rpx[0]['kelas_bpjs'].')';   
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
                    : <?=$rpx[0]['alamat']?> <?=$rpx[0]['kecamatan']?>, <?=$rpx[0]['kabupaten']?>
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Kelas
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$rpx[0]['kelas']?>
                </div>
            </div>

            <div class="row borders-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Jenis Kelamin
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$this->lapp->get_jeniskelamin($rpx[0]['sex'])?>
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Tgl MRS
                </div>
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=dateformatindo($rpx[0]['tgl_mrs'])?>
                </div>
                
            </div>

            <div class="row borders-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Tanggal Lahir
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    :  <?=dateformatindo($rpx[0]['tgl_lahir'],71)?>
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Status Kunjungan
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                : <?=$rpx[0]['kunjungan']?>
                </div>
            </div>

            <div class="row borders-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Umur
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$rpx[0]['umur']?>
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Nama Ibu
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                : <?=$rpx[0]['ibu_kandung']?>
                </div>
            </div>
                                      
            <div class="row borders-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                No NIK
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$rpx[0]['jenis_kartu']?> <?php if($rpx[0]['no_jeniskartu']!='') { echo '('.substr_replace($rpx[0]['no_jeniskartu'],'***',-5).')'; } ?>
                </div>
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Nama PJ / Telp PJ
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                : <?=$rpx[0]['nama_pj']?> / <?=$rpx[0]['telp_pj']?></div>
            </div>
                
            <div class="row borders-bottom">
                <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                Agama
                </div>
                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                    : <?=$rpx[0]['agama']?></div>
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
                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" id="blinker1"><strong>
                <?php echo $this->lapp->get_alergi($idp); ?>
                
                </strong>
                </div>
                                      
            </div>
                                     
</div>
	
<div class="tab-pane fade" id="custom-tabs-2" role="tabpanel" aria-labelledby="custom-tabs-2-tab">
<?php if ($this->router->fetch_method()=='formorder') { ?>
<form id="addform" name="addform" method="post" action="<?=base_url()?>laboratorium/save_addorderlab">

		<table  id="data_add" class="table table-bordered table-striped table-hover" width="100%">                  
			<thead class="bg-gradient-cyan">
				<tr>
				<th width="5%"><input type="checkbox" name="check_all" id="check_all" class="form-control-sm"></th>
				<th>Nama Tindakan</th>
				<th width="5%">Qty</th>
				<th width="10%">Tarif</th>
				<th width="20%">Dokter</th>
				<th width="20%">Catatan</th>
				</tr>
			</thead>
			<tbody>
				<?php
					$qaddlab = $this->mpenunjang->alltarif_lab(); 
					foreach  ($qaddlab->result_array() as $rlab) {
	            ?>
				<tr>
				<td width="5%"><input type="checkbox" name="check[]" id="check" class="form-control-sm required"  value="<?=$rlab['id_tarif']?>"></td>
				<td><?php echo $rlab['jenis'].' - '.$rlab['uraian']; ?></td>
				<td width="5%"><select name="selqty_<?=$rlab['id_tarif']?>" id="selqty_<?=$rlab['id_tarif']?>">
										<?php
                    for ($loop=1;$loop<=10;$loop++) :
									  echo '<option value="'.$loop.'">'.$loop.'</option>';
									  endfor;
									  ?></select></td>
				<td><?php 
                    $tarif =  substr($rlab[''.strtolower($kelas).''], 1);  
					echo numformat($tarif,0,'');	
                ?></td>
				<td><?php 
			 $this->db1 = $this->load->database( 'db1', true );			
		$qkar = $this->db1->query("select id_karyawan,nama,gelar,titel from hrd.karyawan where aktif='1' and id_jnsuser='2' order by nama asc");
		echo '<select name="seldokter_'.$rlab['id_tarif'].'" id="seldokter_'.$rlab['id_tarif'].'" class="select2 form-control form-control-sm">';
		echo '<option value="">[Pilih Dokter]</option>';
		foreach ($qkar->result_array() as $rk) {
	  $title = (@$rk['titel']!='')?$rk['titel']:'';
		$gelar = (@$rk['gelar']!='')?$rk['gelar']:'';
			echo '<option value="'.$rk['id_karyawan'].'">'.$title.''.$rk['nama'].''.$gelar.'</option>';				
		}	
			echo '</select>'; 
		 ?> </td>
				<td><?php echo text_simple_size('txtcatatan_add_'.$rlab['id_tarif'].'','','250','','30'); ?></td>
				</tr>
					<?php } ?>
				</tbody>
		</table>
		
	  <?php
	  	echo hidden_('txtidxdaftar',$idxdaftar);
	    echo hidden_('txtidxpasien',$idxpasien);
	    echo hidden_('txtidkamar',$idkamar);
	    echo hidden_('txtjenis',$res_order[0]['JENIS']);
	    echo hidden_('txtjenis_layanan',$res_order[0]['JENIS_LAYANAN']);
	    echo hidden_('txtnott',$res_order[0]['NOTT']);
	 	echo hidden_('txtkhash',$khash); 
        echo hidden_('txtcatatan',$res_order[0]['KET']);
        echo hidden_('txtdiag',$res_order[0]['DIAGNOSA']);
        echo hidden_('txtkelas', $rpx[0]['kelas']);
		?>
		 
                                           

        <?php if ($res_order[0]['STATUSID']=='1') { ?>
            <input type="submit" name="save" value="Simpan" class="btn btn-sm btn-primary">
        <?php } ?>
	
	
</form>
<?php } else  if ($this->router->fetch_method()=='formorder_pasito') { ?>
<form id="addform" name="addform" method="post" action="<?=base_url()?>laboratorium/save_addorderpasito">

    <table  id="data_add" class="table table-bordered table-striped table-hover" width="100%">                  
        <thead class="bg-gradient-cyan">
            <tr>
            <th width="5%"><input type="checkbox" name="check_all" id="check_all" class="form-control-sm"></th>
            <th>Nama Tindakan</th>
            <th width="5%">Qty</th>
            <th width="10%">Tarif</th>
            <th width="20%">Dokter</th>
            <th width="20%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $qaddlab = $this->mpenunjang->alltarif_pasito(); 
                foreach  ($qaddlab->result_array() as $rlab) {
    ?>
            <tr>
            <td width="5%"><input type="checkbox" name="check[]" id="check" class="form-control-sm required"  value="<?=$rlab['id_tarif']?>"></td>
            <td><?php echo $rlab['jenis'].' - '.$rlab['uraian']; ?></td>
            <td width="5%"><select name="selqty_<?=$rlab['id_tarif']?>" id="selqty_<?=$rlab['id_tarif']?>">
                                    <?php
                for ($loop=1;$loop<=10;$loop++) :
                                echo '<option value="'.$loop.'">'.$loop.'</option>';
                                endfor;
                                ?></select></td>
            <td><?php 
    $tarif =  substr($rlab[''.strtolower($kelas).''], 1);  
                echo numformat($tarif,0,'');	
    ?></td>
            <td><?php 
        $this->db1 = $this->load->database( 'db1', true );			
    $qkar = $this->db1->query("select id_karyawan,nama,gelar,titel from hrd.karyawan where aktif='1' and id_jnsuser='2' order by nama asc");
    echo '<select name="seldokter_'.$rlab['id_tarif'].'" id="seldokter_'.$rlab['id_tarif'].'" class="select2 form-control form-control-sm">';
    echo '<option value="">[Pilih Dokter]</option>';
    foreach ($qkar->result_array() as $rk) {
    $title = (@$rk['titel']!='')?$rk['titel']:'';
    $gelar = (@$rk['gelar']!='')?$rk['gelar']:'';
        echo '<option value="'.$rk['id_karyawan'].'">'.$title.''.$rk['nama'].''.$gelar.'</option>';				
    }	
        echo '</select>'; 
    ?> </td>
            <td><?php echo text_simple_size('txtcatatan_add','','250','','30'); ?></td>
            </tr>
                <?php } ?>
            </tbody>
    </table>

    <?php
    echo hidden_('txtidxdaftar',$idxdaftar);
    echo hidden_('txtidxpasien',$idxpasien);
    echo hidden_('txtidkamar',$idkamar);
    echo hidden_('txtjenis',$res_order[0]['JENIS']);
    echo hidden_('txtjenis_layanan',$res_order[0]['JENIS_LAYANAN']);
    echo hidden_('txtnott',$res_order[0]['NOTT']);
    echo hidden_('txtkhash',$khash); 
    echo hidden_('txtcatatan',$res_order[0]['KET']);
    echo hidden_('txtdiag',$res_order[0]['DIAGNOSA']);
    echo hidden_('txtkelas', $rpx[0]['kelas']);

    echo hidden_('txtlokasi_spesimen',$res_order[0]['LOKASI_SPESIMEN']);
    echo hidden_('txtfiksasi',$res_order[0]['FIKSASI']);
    echo hidden_('txtpemeriksaan_sebelumnya',$res_order[0]['PEMERIKSAAN_SEBELUMNYA']);
    echo hidden_('txtjenis_tindakan',$res_order[0]['JENIS_TINDAKAN']);    
    ?>
    
                                    

    <?php if ($res_order[0]['STATUSID']=='1') { ?>
        <input type="submit" name="save" value="Simpan" class="btn btn-sm btn-primary">
    <?php } ?>


</form>
<?php } else  if ($this->router->fetch_method()=='formorder_pahisto') { ?>
<form id="addform" name="addform" method="post" action="<?=base_url()?>laboratorium/save_addorderpahisto">

    <table  id="data_add" class="table table-bordered table-striped table-hover" width="100%">                  
        <thead class="bg-gradient-cyan">
            <tr>
            <th width="5%"><input type="checkbox" name="check_all" id="check_all" class="form-control-sm"></th>
            <th>Nama Tindakan</th>
            <th width="5%">Qty</th>
            <th width="10%">Tarif</th>
            <th width="20%">Dokter</th>
            <th width="20%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $qaddlab = $this->mpenunjang->alltarif_pahisto(); 
                foreach  ($qaddlab->result_array() as $rlab) {
    ?>
            <tr>
            <td width="5%"><input type="checkbox" name="check[]" id="check" class="form-control-sm required"  value="<?=$rlab['id_tarif']?>"></td>
            <td><?php echo $rlab['jenis'].' - '.$rlab['uraian']; ?></td>
            <td width="5%"><select name="selqty_<?=$rlab['id_tarif']?>" id="selqty_<?=$rlab['id_tarif']?>">
                                    <?php
                for ($loop=1;$loop<=10;$loop++) :
                                echo '<option value="'.$loop.'">'.$loop.'</option>';
                                endfor;
                                ?></select></td>
            <td><?php 
    $tarif =  substr($rlab[''.strtolower($kelas).''], 1);  
                echo numformat($tarif,0,'');	
    ?></td>
            <td><?php 
        $this->db1 = $this->load->database( 'db1', true );			
    $qkar = $this->db1->query("select id_karyawan,nama,gelar,titel from hrd.karyawan where aktif='1' and id_jnsuser='2' order by nama asc");
    echo '<select name="seldokter_'.$rlab['id_tarif'].'" id="seldokter_'.$rlab['id_tarif'].'" class="select2 form-control form-control-sm">';
    echo '<option value="">[Pilih Dokter]</option>';
    foreach ($qkar->result_array() as $rk) {
    $title = (@$rk['titel']!='')?$rk['titel']:'';
    $gelar = (@$rk['gelar']!='')?$rk['gelar']:'';
        echo '<option value="'.$rk['id_karyawan'].'">'.$title.''.$rk['nama'].''.$gelar.'</option>';				
    }	
        echo '</select>'; 
    ?> </td>
            <td><?php echo text_simple_size('txtcatatan_add','','250','','30'); ?></td>
            </tr>
                <?php } ?>
            </tbody>
    </table>

    <?php
    echo hidden_('txtidxdaftar',$idxdaftar);
    echo hidden_('txtidxpasien',$idxpasien);
    echo hidden_('txtidkamar',$idkamar);
    echo hidden_('txtjenis',$res_order[0]['JENIS']);
    echo hidden_('txtjenis_layanan',$res_order[0]['JENIS_LAYANAN']);
    echo hidden_('txtnott',$res_order[0]['NOTT']);
    echo hidden_('txtkhash',$khash); 
    echo hidden_('txtcatatan',$res_order[0]['KET']);
    echo hidden_('txtdiag',$res_order[0]['DIAGNOSA']);
    echo hidden_('txtkelas', $rpx[0]['kelas']);
    echo hidden_('txtlokasi_spesimen',$res_order[0]['LOKASI_SPESIMEN']);
    echo hidden_('txtfiksasi',$res_order[0]['FIKSASI']);
    echo hidden_('txtpemeriksaan_sebelumnya',$res_order[0]['PEMERIKSAAN_SEBELUMNYA']);
    echo hidden_('txtjenis_tindakan',$res_order[0]['JENIS_TINDAKAN']);    
    ?>

                                    

    <?php if ($res_order[0]['STATUSID']=='1') { ?>
        <input type="submit" name="save" value="Simpan" class="btn btn-sm btn-primary">
    <?php } ?>


</form>
<?php } ?>    


    </div>

</div>
</div>

</div>



<?php 
	$qa = $this->mrajal->qget_alergi($idp);
	if ($qa->num_rows() > 0 ) : ?>
		<script>
	var $div2blink = $("#blinker,#blinker1"); 
	var backgroundInterval = setInterval(function(){
	$div2blink.toggleClass("bg-red");
	},1500)
	</script>
	<?php endif; ?>