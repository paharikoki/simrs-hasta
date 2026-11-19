<table width="100%" class="table table-bordered">
  <tr class="bg-teal">
		<td>PENATALAKSANAAN TERAPI/PENGOBATAN/RENCANA TINDAKAN</td>
	</tr>
	<tr> <td>      
		<table width="100%" class="table table-hover table-bordered">
        <tbody>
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
              $icdcm_name1 = $ricdcm[ 'DESKRIPSI_PANJANG' ];
              $icdcm_name1_1 = $ricdcm[ 'KODE' ] . ' - ' . $ricdcm[ 'DESKRIPSI_PANJANG' ];
            }
            ?>
              <table width="100%" class="table table-hover">
                <tr>
                  <td width="10%">1.</td>
                  <td width="65%"><input type="text" name="txticd9_1" id="txticd9_1" class="icd9 form-control form-control-sm" value="<?=$icdcm_name1_1?>"></td>
                  <td width="25%"><input type="text" name="txticd9_kode_1" id="txticd9_kode_1" class="icd9_kode form-control form-control-sm" value="<?=$icdcm_code1?>"></td>
                </tr>
              </table>
              <div id="add_item_2">
                <?php
                for ( $l = 2; $l <= 10; $l++ ) {
                  $ {
                    "icdcm_name" . $l
                  } = '';
                  if ( $ {
                      "icdcm_code" . $l
                    } != '' ):
                    $qicdcm_1 = $this->mapp->get_icd9_1( $ {
                      "icdcm_code" . $l
                    } );

                  foreach ( $qicdcm_1->getResultArray() as $ricdcm_1 );
                  if ( $qicdcm_1->getNumRows() > 0 ) {
                    $ {
                      "icdcm_name" . $l
                    } = $ricdcm_1[ 'DESKRIPSI_PANJANG' ];
                  }
                  ?>
                <table width="100%" class="table table-hover" id="icd9Div">
                  <tr>
                    <td width="10%"><?=$l?>
                      . </td>
                    <td width="65%"><input type="text" name="txticd9_<?=$l?>" id="txticd9_<?=$l?>" class="icd9 required form-control form-control-sm" value="<?=${"icdcm_code".$l}?>-<?=${"icdcm_name".$l}?>"></td>
                    <td width="25%"><input type="text" name="txticd9_kode_<?=$l?>" id="txticd9_kode_<?=$l?>" class="icd9_kode required form-control form-control-sm" value="<?=${"icdcm_code".$l}?>"></td>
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

<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="25%">Rencana Tindakan & Tata Laksana Medis ( PLAN OF CARE )</td>
    <td>
       
			<?=textarea_('txtplancare', $PLANCARE, '300', 'ckeditor required', '[Plan Of Care]' );?>
     </td>
  </tr>
  <tr>
    <td width="25%">Penghentian Tindakan / Pengobatan (waktu, nama, tindakan, penyebab dihentikan)</td>
    <td><?=textarea_( 'txtpenghentian', $PENGHENTIAN_TINDAKAN, '300', 'ckeditor', '[Penghentian Tindakan]' );?></td>
  </tr>
</table>
