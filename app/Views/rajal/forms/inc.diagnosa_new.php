<table class="table table-bordered table-hover" width="100%">
  <!-- <tr>
    <td class="text-bold">DIAGNOSA KERJA DAN BANDING</td>
  </tr> -->
  <tr>
    <td>
			<table width="100%" class="table table-hover table-bordered">
        <tbody class="bg-warning">
          <tr>
            <td width="50%"><strong><u>DIAGNOSIS SESUAI ICD-10</u></strong> &nbsp; <a href="javascript:;" id="add_button" onclick="return add_icd10(10);" class="btn btn-info btn-sm">Add</a> 
            <a href="javascript:;" id="remove_button" onclick="return removeElement_new('icd10Div','jumlah_item_1','add_item_1');" class="btn btn-info btn-sm">Remove</a></td>
          </tr>
          <tr>
            <td width="50%" valign="top">
						<?php
            $loop = 1;
            $loop1 = 1;
            $icd10_name1 = $icd10_name1_1 = $icdcm_name1_1 = '';
            
              $qicd10 = $this->mapp->get_icd10_1($icd_code1);

              foreach ( $qicd10->getResultArray() as $ricd10 );
              if ( $qicd10->getNumRows() > 0 ) {
                $icd10_code1 = $ricd10[ 'KODE' ];
                $icd10_name1 = $ricd10[ 'JENIS_PENYAKIT' ];
                $icd10_name1_1 = $ricd10[ 'KODE' ] . ' - ' . $ricd10[ 'JENIS_PENYAKIT' ];
							}
              ?>
              <table width="100%" class="table table-hover">
                <tr>
                  <td width="5%">1.</td>
                  <td width="45%"><input type="text" name="txticd10x_1" id="txticd10x_1" class="required icd10x  form-control form-control-sm" value="<?=$diagnosa_medis1?>" maxlength="300" placeholder="[Diagnosa Medis Narasi]"></td>
                  <td width="40%"><input type="text" name="txticd10_1" id="txticd10_1" class=" icd10  form-control form-control-sm" value="<?=@$icd10_name1_1?>" placeholder="[Diagnosa Medis ICD-10]"></td>
                  <td width="10%"><input type="text" name="txticd10_kode_1" id="txticd10_kode_1" class="icd10_kode  form-control form-control-sm" value="<?=@$icd_code1?>" readonly></td>
                </tr>
              </table>
              <div id="add_item_1">
                <?php
                for ( $k = 2; $k <= 10; $k++ ) {
                  $ {"icd10_name" . $k} = '';
                  if ( $ {"diagnosa_medis" . $k}!='' OR $ {"icd_code" . $k} != '' ):
                    $qicd10_1 = $this->mapp->get_icd10_1( $ {"icd_code" . $k} );

                  foreach ( $qicd10_1->getResultArray() as $ricd10_1 );
                  if ( $qicd10_1->getNumRows() > 0 ) {
                    $ {"icd10_name" . $k} = $ricd10_1[ 'JENIS_PENYAKIT' ];
                    $ {"icd10_name1_" . $k}= ${"icd_code".$k}.'-'.${"icd10_name".$k};
                  }
                  ?>
                <table width="100%" class="table table-hover" id="icd10Div">
                  <tr>
                    <td width="5%"><?=$k?>
                      .</td>
                      <td width="45%"><input type="text" name="txticd10x_<?=$k?>" id="txticd10x_<?=$k?>" class="required icd10x  form-control form-control-sm" value="<?=${"diagnosa_medis".$k}?>" maxlength="300" placeholder="[Diagnosa Medis Narasi]"></td>
                    <td width="40%"><input type="text" name="txticd10_<?=$k?>" id="txticd10_<?=$k?>" class="icd10  form-control form-control-sm" value="<?=@${"icd10_name1_".$k}?>" placeholder="[Diagnosa Medis ICD-10]"></td>
                   <td width="10%"><input type="text" name="txticd10_kode_<?=$k?>" id="txticd10_kode_<?=$k?>" class="icd10_kode form-control form-control-sm" value="<?=@${"icd_code".$k}?>" readonly></td>
                  </tr>
                </table>
                <?php
                $loop++;
                endif;
                }
                ?>
                <input type="hidden"  id="jumlah_item_1" name="jumlah_item_1" value="<?=$loop?>"/>
              </div>
              </td>
          </tr>
        </tbody>
      </table></td>
  </tr>
</table>
<?php //include (APPPATH."Views/rajal/inc.diagnosa_medis_text.php"); ?>