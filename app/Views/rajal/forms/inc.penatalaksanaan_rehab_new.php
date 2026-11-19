<table width="100%" class="table table-bordered">
  <tr class="bg-teal">
		<td>PLANNING</td>
	</tr>
	<tr> <td>      
		<table width="100%" class="table table-hover table-bordered">
        <tbody class="bg-warning">
          <tr>
            <td width="50%"><strong><u>PENATALAKSANAAN (SESUAI ICD-9-CM)</u></strong> &nbsp; <a href="javascript:;" id="add_button2" onclick="return add_icd9(10);" class="btn btn-info btn-sm">Add</a> <a href="javascript:;" id="remove_button2" onclick="return removeElement_new('icd9Div','jumlah_item_2','add_item_2');" class="btn btn-info btn-sm">Remove</a></td>
          </tr>
          <tr>
            <td><?php
            $qicdcm = $this->mapp->get_icd9_1( $icdcm_code1 );
            $icdcm_name1 = '';
            foreach ( $qicdcm->getResultArray() as $ricdcm );
            if ( $qicdcm->getNumRows() > 0 ) {
              $icdcm_code1 = $ricdcm[ 'KODE' ];
              $icdcm_name1 = $ricdcm[ 'DESKRIPSI_PANJANG'];
              $icdcm_name1_1 = $ricdcm[ 'KODE' ] . ' - ' . $ricdcm[ 'DESKRIPSI_PANJANG' ];
            }
            ?>
              <table width="100%" class="table table-hover">
                <tr>
                  <td width="5%">1.</td>
                  <td width="45%"><input type="text" name="txticd9x_1" id="txticd9x_1" class="icd9x  form-control form-control-sm" value="<?=@$nama_icd91?>" maxlength="300" placeholder="[ICD-9 CM Narasi]"></td>
                  <td width="40%"><input type="text" name="txticd9_1" id="txticd9_1" class="icd9 form-control form-control-sm" value="<?=@$icdcm_name1_1?>" placeholder="[ICD-9 CM]"></td>
                  <td width="10%"><input type="text" name="txticd9_kode_1" id="txticd9_kode_1" class="icd9_kode form-control form-control-sm" value="<?=@$icdcm_code1?>" readonly></td>
                </tr>
              </table>
              <div id="add_item_2">
                <?php
                for ( $l = 2; $l <= 10; $l++ ) {
                  ${"icdcm_name" . $l} = '';
                  if ( $ {"nama_icd9" . $l}!='' OR ${"icdcm_code" . $l} != ''):
                    $qicdcm_1 = $this->mapp->get_icd9_1( $ {
                      "icdcm_code" . $l
                    } );

                  foreach ( $qicdcm_1->getResultArray() as $ricdcm_1 );
                  if ( $qicdcm_1->getNumRows() > 0 ) {
                    $ {
                      "icdcm_name" . $l
                    } = $ricdcm_1[ 'DESKRIPSI_PANJANG' ];
                    $ {"icd9_name1_" . $l}= ${"icdcm_code".$l}.'-'.${"icdcm_name".$l};
                  }
                  ?>
                <table width="100%" class="table table-hover" id="icd9Div">
                  <tr>
                    <td width="5%"><?=$l?> . </td>
                    <td width="45%"><input type="text" name="txticd9x_<?=$l?>" id="txticd9x_<?=$l?>" class="icd9x  form-control form-control-sm" value="<?=@${"nama_icd9".$l}?>" maxlength="300" placeholder="[ICD-9 CM Narasi]"></td>
                    <td width="40%"><input type="text" name="txticd9_<?=$l?>" id="txticd9_<?=$l?>" class="icd9 form-control form-control-sm" value="<?=@${"icd9_name1_" . $l}?>" placeholder="[ICD-9 CM]"></td>
                    <td width="10%"><input type="text" name="txticd9_kode_<?=$l?>" id="txticd9_kode_<?=$l?>" class="icd9_kode form-control form-control-sm" value="<?=@${"icdcm_code".$l}?>" readonly></td>
                  </tr>
                </table>
                <?php
                $loop1++;
                endif;
                }
                ?>
              </div>
              <input type="hidden"  id="jumlah_item_2" name="jumlah_item_2" value="<?=$loop1?>"/></td>
          </tr>
        </tbody>
      </table></td>
  </tr>
</table>
<!-- s: eresep obat -->
<?php include(APPPATH.'Views/rajal/forms/feresep_new_asesmen.php'); ?>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td  colspan="4" class="bg-teal">Rencana Asuhan (Terapi/Instruksi/Standing Order/Intervensi)</td>
  </tr>
  <tr>
    <td width="15%">Frekuensi Terapi</td>
    <td width="35%">
    <?php
    echo text_('txtfrekuensi_terapi',@$FREKUENSI_TERAPI,'100','col-6','[Frekuensi Terapi]');
    ?>
    </td>
     <td width="15%">Lama Terapi</td>
    <td width="35%"><?php
     echo text_('txtlama_terapi',@$LAMA_TERAPI,'100','col-6','[Lama Terapi]');
    ?></td>
  </tr>
   <tr>
    <td width="15%">Anjuran</td>
    <td width="35%"><?php
    echo textarea_( 'txtanjuran', @$ANJURAN, '500', '', '[Anjuran]' );
    ?></td>
     <td width="15%">Evaluasi</td>
    <td width="35%"<?php
     echo text_awalan_satuan( 'txtevaluasi_awal', @$EVALUASI_AWAL, '100', 'col-6', '[Evaluasi Awal]', 'Evaluasi Awal' );
      echo text_awalan_satuan( 'txtevaluasi_lanjutan', @$EVALUASI_LANJUTAN, '100', 'col-6', '[Evaluasi Lanjutan]', 'Evaluasi Lanjutan' );
    ?></td>
  </tr>
   
   <tr>
    <td width="15%">Tolak Ukur/Sasaran yang akan dicapai</td>
    <td width="35%"><?php
    echo textarea_( 'txtsasaran', @$SASARAN_TERAPI, '500', 'required', '[Sasaran Terapi]' );
    ?></td>
     <td width="15%">Suspek Penyakit Akibat Kerja</td>
    <td width="35%"><?php
      $array_item = [ '0' => 'Tidak', '1' => 'Ya' ];
    echo radio_with_text( 'penyakit_akibat_kerja', @$PENYAKIT_AKIBAT_KERJA, $array_item, '' );
    ?></td>
  </tr>
   <tr>
    <td width="15%">Rencana Tindak Lanjut</td>
    <td width="35%"><?php
    $_array_item = [ 'Evaluasi' => 'Evaluasi', 'Rujuk' => 'Rujuk', 'Selesai' => 'Selesai' ];
    echo radio_( 'selrencana_tl_rehab', @$RENCANA_TL_REHAB, $_array_item, 'required' );
    ?></td>
     <td width="15%">Kondisi Pasien Selesai Pelayanan ( CLINICAL IMPRESSION )</td>
    <td width="35%">  <?php $array_item = ['Baik', 'Cenderung Baik', 'Tidak Baik', 'Cenderung Tidak Baik'];
			echo radio_( 'selclinical_impression', @$CLINICAL_IMPRESSION, $array_item, 'required');
      ?></td>
  </tr>
   <tr>
    <td width="15%">Saran Diet</td>
    <td>
      <?php
			echo text_( 'txtsaran_diet', @$SARAN_DIET, '255', '', '[Saran Diet]' );
      ?>
     </td>
      <td width="15%"></td>
    <td width="35%">
     
     </td>
  </tr>
   
</table>
