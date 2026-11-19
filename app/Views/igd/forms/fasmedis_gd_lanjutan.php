<table class="table table-bordered" width="100%">
		<tr class="bg-teal">
			<td width="20%">DIISI OLEH DOKTER</td>
			<td>Tanggal : <input name="txttgl_periksa" type="text" id="txttgl_periksa" value="<?=$tanggal_diag?>" size="10" maxlength="10" /> 
			Jam : <input name="start_daftar" type="text" id="start_daftar" value="<?=$jam_mulai?>" size="10" maxlength="10" />
			Pemeriksa : 
			<select name="dokter" id="dokter" class="required">
                  <?php
								 $qd = $this->mrajal->dokter_x_diagnosis_lanjutan($idxdaftar,$koderm);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
                                    if (trim($rd['CREATED_BY'])=='0' && session()->get('idprofesi')=='4') {
                                       echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
                                    } else if (trim($rd['CREATED_BY'])!='0') {
                                     echo '<option value="'.$rd['CREATED_BY'].'">'.$this->simrs->get_nama_karyawan($rd['CREATED_BY']).'</option>'; 
                                    }
                                } else if ($cekrow==0 ) {
                                   if (session()->get('idprofesi')=='4') { 
                                   echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
                                     } else {
                                      echo '<option value="0">Belum Ada Dokter Yang Menangani</option>';
                                     }
                                 }
								 ?>
                            </select>
            
			</td>
		</tr>	 
</table>
	
<table class="table table-bordered" width="100%">
  <tr>
    <td colspan="2" class="bg-teal">SUBYEKTIF</td>
  </tr>
  <tr>
  <td width="20%">Keluhan Utama dan riwayat penyakit sekarang</td>
    <td><?php
    echo textarea_( 'txtkeluhan_utama', $KELUHAN_UTAMA, '1000', 'ckeditor required', '[Keluhan Utama]' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Riwayat Penyakit (Dahulu dan keluarga )</td>
    <td><?php
    echo textarea_('txtriwayat_penyakit', $RIWAYAT_PENYAKIT, '300', 'ckeditor required', '[Riwayat Penyakit]' );
    ?></td>
  </tr>

  <tr>
    <td width="20%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )</td>
    <td><?php
    echo textarea_( 'txtriwayat_obat', $RIWAYAT_PENGOBATAN, '300', 'ckeditor required', '[Riwayat Pengobatan]' );
    ?></td>
  </tr>
	  <tr>
    <td width="20%">Riwayat Alergi</td>
    <td><?php
    $array_item = [ '0' => 'Tidak', '1' => 'Ya, Bahan Alergen' ];
    echo radio_with_text( 'alergi', $RIWAYAT_ALERGI, $array_item, 'required' );
    ?></td>
  </tr>
  
</table>

<div id="dspimgnotes">	
<table width="100%" class="table table-hover table-bordered" id="tblgambar" >
<tr>
    <td colspan="2" class="bg-teal">OBYEKTIF ( Pemeriksaan Fisik )</td>
				</tr>
        <tr>
          <td width="40%"><img src="<?=$this->simrs->dsp_diag_img($id_gambar)?>"  alt="gambar asesmen" width="400" style="margin: auto;" id="tern"></td>
          <td  width="60%"> 
						<?php
             $qnotes = $this->mrajal->get_img_anno($idxpasien,$idxdaftar);

	$jumnotes = $qnotes->getNumRows();
	$z =1;
	foreach ($qnotes->getResultArray() as $rnotes) {
      
	  $dsp_note=trim($rnotes['note']);
	 echo $z.'. '.$dsp_note.'';
	 if (session()->get('idp')==$rnotes['CREATED_BY']): 
	 echo '<a href="#" id="delklik" kode="'.$rnotes['ID'].'" title="Hapus"> <i class="fas fa-times"> </i></a>';
	 endif;
	 echo '<input type="hidden" name="x'.$z.'" value="'.$rnotes['x1'].'" ><input type="hidden" name="y'.$z.'" value="'.$rnotes['y1'].'"><input type="hidden" name="h'.$z.'" value="'.$rnotes['height'].'"><input type="hidden" name="w'.$z.'" value="'.$rnotes['width'].'"><input type="hidden" name="n'.$z.'" value="'.$rnotes['note'].'">';
	 echo '<br><br>';
	 $z++;
     }
     ?>   <p>Pemeriksaan Fisik : <br><?=textarea_('txtstatus_lokalis',$STATUS_LOKALIS,'700','','[Pemeriksaan Fisik]')?></p> </td>
	</tr>
</table>
</div>		
<?php include (APPPATH."Views/rajal/forms/inc.form_kuadran.php"); ?>	
<?php include (APPPATH."Views/rajal/forms/inc.hasil_penunjang.php"); ?>
<table class="table table-bordered" width="100%">
  <tr>
    <td colspan="2" class="bg-teal">ASESMEN</td>
  </tr>
</table>
<?php include (APPPATH."Views/rajal/forms/inc.diagnosa_new.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="20%">Permasalahan Medis</td>
    <td width="80%"><?php
    echo textarea_( 'txtmasalah_medis', $MASALAH_MEDIS, '300', '', '[Permasalahan / Daftar masalah Medis]' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Permasalahan Keperawatan</td>
    <td width="80%"><?php
    echo textarea_( 'txtmasalah_keperawatan', $MASALAH_KEPERAWATAN, '300', '', '[Keperawatan]' );
    ?></td>
  </tr>
</table>
<?php include (APPPATH."Views/rajal/forms/inc.penatalaksanaan_new.php"); ?>
<?php //include (APPPATH."Views/rajal/forms/inc.konsul.php"); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="20%">Saran / Anjuran</td>
    <td width="80%"><?php
    echo textarea_( 'txtsaran', $SARAN, '300', '', '[Saran/Anjuran]' );
    ?></td>
  </tr>
</table>	
 <?php include (APPPATH."Views/rajal/forms/inc.tindak_lanjut.php"); ?>