<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Tgl. MRS</td>
      <td width="35%"> <?=dateformatindo(@$tgl_masukrs_awal)?> </td>
      <td width="15%">Tgl. KRS </td>
      <td> <?php echo text_datetime('txttgl_keluar',$TGL_KRS,'20','required','[Tgl KRS]'); ?> </td>
    </tr>
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Indikasi Dirawat</td>
      <td> <?php echo textarea_('txtindikasi_dirawat',$INDIKASI_DIRAWAT,'10000','ckeditor required','[Indikasi Dirawat]'); ?></td>
     
    </tr>
  </tbody>
</table>
<?php if ($jenis_kelamin=='P') { include (APPPATH.'Views/ranap/forms/inc.form_resume_obsgyn.php');  } ?>
<?php include (APPPATH.'Views/rajal/forms/inc.diagnosa_new.php'); ?>
<table width="100%" class="table table-bordered table-hover">

    <tr>
      <td width="15%">Temuan Fisik dan Temuan Lain</td>
      <td> <?php echo  textarea_('txtpemeriksaan_fisik',$PEMERIKSAAN_FISIK,'1000','required','[Temuan Fisik dan Temuan Lain]'); ?></td>
      <td width="15%">Pemeriksaan Penunjang & Tindakan Diagnostik</td>
      <td> 
         <?=$this->simrs->button_hasil_lab($idxpasien,$idxdaftar,'0')?> <?=$this->simrs->button_hasilpa($idxpasien,$idxdaftar,'0')?> <?=$this->simrs->button_hasil_rad($idxpasien,$idxdaftar,'0')?><br>
      <?php echo textarea_('txtpemeriksaan_penunjang',$PENUNJANG_LAIN,'1000','','[Pemeriksaan Penunjang & Tindakan Diagnostik]'); ?></td>
    </tr>
		

</table>
<table width="100%" class="table table-hover table-bordered  bg-warning">
                <tbody>
                  <tr>
                
                    <td width="50%"><strong><u>PROSEDUR/TINDAKAN (SESUAI ICD-9-CM)</u></strong> &nbsp; <a href="javascript:;" id="add_button" onclick="return add_icd9(10);" class="btn btn-info btn-sm">Add</a> 
                    <a href="javascript:;" id="remove_button" onclick="return removeElement_new('icd9Div','jumlah_item_2','add_item_2');" class="btn btn-info btn-sm">Remove</a></td>
                  </tr>
                  <tr>
                    <td><?php
		$qicdcm = $this->mapp->get_icd9_1($icdcm_code1);
        $icdcm_name1=''; 
        
         foreach ($qicdcm->getResultArray() as $ricdcm);
           if ($qicdcm->getNumRows() > 0 ) {
	         $icdcm_code1= $ricdcm['KODE'];
           	$icdcm_name1= $ricdcm['DESKRIPSI_PANJANG'];
           		$icdcm_name1_1 = $ricdcm['KODE'].' - '.$ricdcm['DESKRIPSI_PANJANG'];
           }
         ?>
                      <table width="100%" class="table table-hover">
                        <tr>
                          <!-- <td width="5%">1.</td>
                          <td width="30%"><input type="text" name="txticd9_1" id="txticd9_1" class="icd9 form-control-sm form-control" value="<?=$icdcm_name1_1?>"></td>
                          <td width="25%"><input type="text" name="txticd9_kode_1" id="txticd9_kode_1" class="icd9_kode form-control-sm form-control" value="<?=$icdcm_code1?>"></td> -->
                          <td width="5%">1.</td>
                          <td width="45%"><input type="text" name="txticd9x_1" id="txticd9x_1" class="required icd9x  form-control form-control-sm" value="<?=$nama_icd91?>" maxlength="300" placeholder="[ICD-9 CM Narasi]"></td>
                          <td width="40%"><input type="text" name="txticd9_1" id="txticd9_1" class="icd9 form-control form-control-sm" value="<?=$icdcm_name1_1?>" placeholder="[ICD-9 CM]"></td>
                          <td width="10%"><input type="text" name="txticd9_kode_1" id="txticd9_kode_1" class="icd9_kode form-control form-control-sm" value="<?=$icdcm_code1?>" readonly></td>
                        </tr>
                      </table>
                      <div id="add_item_2">
                        <?php
        for ($l=2;$l<=10;$l++) {
         ${"icdcm_name".$l} ='';
        if (${"nama_icd9".$l}!='' OR ${"icdcm_code".$l}!='') :
        	$qicdcm_1 = $this->mapp->get_icd9_1(${"icdcm_code".$l});

         foreach ($qicdcm_1->getResultArray() as $ricdcm_1);
           if ($qicdcm_1->getNumRows() > 0 ) {
           //${"icdcm_name".$l}= $ricdcm_1['deskripsi_panjang'];
           ${"icdcm_name".$l}= ${"icdcm_code".$l}.' - '.$ricdcm_1['DESKRIPSI_PANJANG'];
           }
        	?>
                        <table width="100%" class="table table-hover" id="icd9Div">
                          <tr>
                            <!-- <td width="10%"><?=$l?>. </td>
                            <td width="65%"><input type="text" name="txticd9_<?=$l?>" id="txticd9_<?=$l?>" class="icd9 required form-control-sm form-control" value="<?=${"icdcm_code".$l}?>-<?=${"icdcm_name".$l}?>"></td>
                            <td width="25%"><input type="text" name="txticd9_kode_<?=$l?>" id="txticd9_kode_<?=$l?>" class="icd9_kode required form-control-sm form-control" value="<?=${"icdcm_code".$l}?>"></td> -->
                            <td width="5%"><?=$l?>. </td>
                    <td width="45%"><input type="text" name="txticd9x_<?=$l?>" id="txticd9x_<?=$l?>" class="required icd9x  form-control form-control-sm" value="<?=${"nama_icd9".$l}?>" maxlength="300" placeholder="[ICD-9 CM Narasi]"></td>
                    <td width="40%"><input type="text" name="txticd9_<?=$l?>" id="txticd9_<?=$l?>" class="icd9 form-control form-control-sm" value="<?=${"icdcm_name".$l}?>" placeholder="[ICD-9 CM]"></td>
                    <td width="10%"><input type="text" name="txticd9_kode_<?=$l?>" id="txticd9_kode_<?=$l?>" class="icd9_kode form-control form-control-sm" value="<?=${"icdcm_code".$l}?>" readonly></td>
                          </tr>
                        </table>
                        <?
		  $loop1++;
		  endif;
	     }
		?>
                      </div>
                      <input type="hidden"  id="jumlah_item_2" name="jumlah_item_2" value="<?=$loop1?>"/></td>
                  </tr>
                </tbody>
              </table>
<table width="100%" class="table table-bordered table-hover">
   <tbody>
     <tr>
       <td>Terapi Pengobatan</td>
      </tr> 
     <tr>
       <td>
       <table width="100%" class="table table-bordered table-hover">
         <tr>
           <td width="50%">Obat Selama Dirawat</td>
           <td width="50%">Obat Yang di bawa Pulang <a href="<?=base_url()?>rawatinap/eresep?ida=<?=$ida?>" class="btn btn-info btn-xs" target="_blank"> Add E-Resep </a></td>
         </tr>
         <tr>
           <td width="50%">
              <table class="table table-bordered table-hover" width="100%">
                <tr class="bg-info">
                  <td>Nama Obat</td>
                </tr>  
                 <tr>
                <td>  
                <?php
                $qgobat = $this->mrajal->terapi_obat($idxpasien, $idxdaftar);
                $obat[] = '';
                foreach ($qgobat->getResultArray() as $rg) :
                  $obat[] = $rg['NAMA_OBAT'];
                //echo $rg['NAMA_OBAT'].', ';
             
                endforeach;
                //echo implode(', ', $obat).'<br>';
                echo ltrim(implode(', ', $obat), ', ') . '<br>';
                ?>
                </td>
                </tr>
                <?php
                $qgobat1 = $this->mrajal->terapi_obat_racikan($idxpasien, $idxdaftar);
                foreach ($qgobat1->getResultArray() as $rg1) :
                ?>
                <tr>
                <td><?=str_replace('#',' + ',$rg1['NAMA_OBAT'])?></td>
                </tr>
                <?php
                endforeach;
                ?>
               
    </table>    
                      

           </td>
           <td width="50%">Obat Non Racikan &nbsp; &nbsp;<select name="selobat[]" id="selobat" class="" multiple="multiple">
       <?php
    $qgobat = $this->db->query("select a.CREATED_DATE,a.KHASH,a.CREATED_BY from t_terapi_obat a
    where a.IDXPASIEN='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' group by a.KHASH,a.CREATED_DATE,a.CREATED_BY 
    order by a.CREATED_DATE DESC");
	$g = 1;
	foreach ($qgobat->getResultArray() as $rg) :
	echo  '<optgroup label="R/ Tgl '.$rg['CREATED_DATE'].' oleh '.$this->simrs->get_nama_karyawan($rg['CREATED_BY']).'" class="group-'.$g.'" style="background:#dadada;color:blue;">';
	  $qlist = $this->db->query("select * from t_terapi_obat where KHASH='".$rg['KHASH']."' order by CREATED_DATE DESC");
	 foreach ($qlist->getResultArray() as $rl) {
	echo '<option value="'.$rl['ID'].'">'.$rl['NAMA_OBAT'].' NO. '.number2roman($rl['JUMLAH']).' 
  &nbsp; S. '.$rl['SIGNA'].' '.$rl['RUTE'].' '.$rl['WAKTU'].'</option>';
	 }
	echo '</optgroup>';
	$g++;
	endforeach;
?>	

</select>

<br> Obat Racikan
<select name="selobat1[]" id="selobat1" class="" multiple="multiple">
<?php
   $qgobat = $this->db->query("select a.CREATED_DATE,a.KHASH,a.CREATED_BY from t_terapi_obat_racikan a
    where a.IDXPASIEN='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' group by a.KHASH,a.CREATED_DATE,a.CREATED_BY 
    order by a.CREATED_DATE DESC");
	$g = 1;
	foreach ($qgobat->getResultArray() as $rg) :
	echo  '<optgroup label="R/ Tgl '.$rg['CREATED_DATE'].' oleh '.$this->simrs->get_nama_karyawan($rg['CREATED_BY']).'" class="group-'.$g.'" style="background:#dadada;color:blue;">';
	  $qlist = $this->db->query("select * from t_terapi_obat_racikan where KHASH='".$rg['KHASH']."' order by CREATED_DATE DESC");
	 foreach ($qlist->getResultArray() as $rl) {
		  $sel = (strpos($rl['ID'], $IDRESEP_RACIKAN) !== false)?' selected':''; 
	echo '<option value="'.$rl['ID'].'"'.$sel.'>'.$rl['NAMA_OBAT'].' NO. '.number2roman($rl['JUMLAH']).' 
  &nbsp; S. '.$rl['SIGNA'].' '.$rl['RUTE'].' '.$rl['WAKTU'].'</option>';
	 }
	echo '</optgroup>';
	$g++;
	endforeach; 
?>	

</select>
 <p class="pt-2"><?=textarea_('txtobat_pulang',$OBAT_PULANG,'500','','[Obat Yang dibawa Pulang]')?>  </p>     
        
</td>
         </tr>
       </table>
       </td>
     </tr>
</table>
<table class="table table-bordered table-hover" width="100%">    
     <tr>
       <td width="15%">Instruksi Tindak Lanjut </td>
       <td>
       <?php echo text_('txtanjuran',$INSTRUKSI_TINDAK_LANJUT,'255','','[Instruksi Tindak Lanjut]'); ?> 
      </td>
     </tr>
   </tbody>
 </table>
 <table width="100%" class="table table-bordered table-hover">
   <tbody>
     <tr>
       <td width="15%">Tanggal Kontrol </td>
       <td width="35%"> 
       <?php echo text_datetime('txttgl_kontrol',$TGL_KONTROL,'20','col-4','[Tgl Kontrol]'); ?> 
    </td>
    <td width="15%">Di Klinik</td>
    <td width="35%"><?php echo $this->simrs->poliklinik($KDPOLY,''); ?></td>
     </tr>
  
   </tbody>
</table>
 <table width="100%" class="table table-bordered table-hover">
   <tbody>
     <tr>
       <td width="15%">Cara keluar rumah sakit</td>
       <td><?php
       $output='';
  	$q = $this->mranap->qstatuskeluarranap(0);
  	echo '<select name="selkeluar" id="selkeluar" class="col-4 form-control form-control-sm required">';
  	echo '<option value="">[ Pilih ]</option>';

  	foreach ($q->getResultArray() as $row) {
  		$sel =($row['ID']==$CARA_KELUAR)?' selected="selected"':'';
  		echo '<option value="'.$row['ID'].'"'.$sel.'>'.$row['NAMASTATUS'].'</option>';
   	}
  	echo '</select>';?>
    <div id="nama_rs"><br>Nama RS : <input type="input" name="txtrs" id="txtrs" maxlength="100" size="30" value="<?=$NAMA_RS?>"></div>
    </td>
     </tr>
     <tr>
       <td width="15%">Kondisi Waktu Keluar ( Status Present )</td>
       <td width="35%">
        <table width="100%" class="table table-bordered table-hover">
          <tr>
            <td width="15%">Kesadaran Umum</td>
            <td width="35%"><?php
          echo text_( 'txtkesadaran_umum', $KESADARAN_UMUM, '100', '', '[Kesadaran Umum]' );
          ?></td>
            <td width="15%">Skala Nyeri</td>
            <td width="35%"><?php
     echo '<select name="selskor_nyeri" id="selskor_nyeri" class="form-control form-control-sm col-4">';
      echo '<option value="">[Pilih Skor]</option>';
     for  ($i=1;$i<=10;$i++) :
			$sel = ($i==$SKOR_NYERI)?' selected':'';
      echo '<option value="'.$i.'"'.$sel.'>'.$i.'</option>';
     endfor;
     echo '</select> &nbsp; &nbsp;';
   
    ?></td>
          </tr>
          <tr>
            <td width="15%">Tensi</td>
            <td width="35%"><?php
			   echo text_awalan_satuan('txttekanan_darah',@$TENSI,'5','col-3','Tekanan Darah Sistole]','Sistole','mmHg');
         echo text_awalan_satuan('txttekanan_darah_diastole',$TENSI_DIASTOLE,'5','col-3','[Tekanan Darah Diastole]','Diastole','mmHg');
 
      ?></td>
            <td width="15%">Nadi</td>
            <td width="35%"><?php

          echo text_number_satuan('txtnadi',@$NADI,'5','col-3','[Nadi]','x/menit');
					$array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
          echo radio_keyval( 'selnadi_note', $NADI_NOTE, $array_item, '');
     
    
          ?></td>
          </tr>
          <tr>
            <td width="15%">Suhu</td>
            <td width="35%"><?php
               echo text_number_satuan('txtsuhu',@$SUHU,'5','col-3','[Suhu]','<sup style="margin-top:0.7em">o</sup>C');
    
          ?>  </td>
            <td width="15%">Rr</td>
            <td width="35%"><?php
               echo text_number_satuan('txtrr',@$PERNAFASAN,'5','col-3','[RR]','x/menit');
    
          ?></td>
          </tr>
        </table>  
       </td>
     </tr>
		   <tr>
       <td width="15%">Catatan / Lain-lain</td>
       <td width="35%"> <?php 
       echo textarea_('txtcatatan',$CATATAN,'255','','[Catatan / Lain-lain]'); 
       ?> </td>
     </tr>
   
     
   </tbody>
 </table>
 <table width="100%" class="table table-hover table-bordered">
    <tr>
      <td width="50%">Dokter PJ <?=$this->simrs->get_alldokter(@$KDDOKTER_PJ,'1')?></td>
      <td width="50%">Dokter Rawat Bersama <?=$this->simrs->get_alldokter_1(@$KDDOKTER_RUANGAN,'','seldokter_rawat1')?> <br>
				<?=$this->simrs->get_alldokter_1(@$KDDOKTER_RUANGAN1,'','seldokter_rawat2')?></td>
    </tr>
</table>