<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr class="bold">
		<td>PENATALAKSANAAN TERAPI/PENGOBATAN/RENCANA TINDAKAN</td>
	</tr>
	<tr> <td>     
		<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
        <tbody >
          <tr>
            <td width="50%"><strong><u>PENATALAKSANAAN (SESUAI ICD-9-CM)</u></strong></td>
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
                  <td width="5%">1.</td>
                  <td width="30%"><?=$nama_icd91?></td>
                  <td><?=$icdcm_name1_1?></td>
                
                </tr>
              </table>
              <div id="add_item_2">
                <?php
                for ( $l = 2; $l <= 10; $l++ ) {
                  $ {
                    "icdcm_name" . $l
                  } = '';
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
                    <td width="5%"><?=$l?>. </td>
                    <td width="30%"><?=${"nama_icd9".$l}?></td>
                    <td><?=${"icd9_name1_" . $l}?></td>
                  </tr>
                </table>
                <?php
                $loop1++;
                endif;
                }
                ?>
              </div>
             </td>
          </tr>
        </tbody>
      </table></td>
  </tr>
</table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td><strong><u>PEMBERIAN OBAT / INFUS</u></strong> &nbsp; 
      </td>
  </tr>
  <tr>
    <td><table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
        <tr>
          <td width="5%">&nbsp;</td>
          <td width="35%">Nama Obat / Cairan</td>
          <td width="10%">Jumlah Hari</td>
          <td width="10%">Jumlah Sediaan</td>
          <td width="10%">Jumlah (Hari x Sediaan )</td>
          <td width="10%">Signa</td>
          <td width="10%">Rute</td>
          <td width="10%">Waktu / Jam</td>
        </tr>
      
      <?php
      $btn_minus = $open_div = $closed_div = '';
      $table_div = '';
      $arr_rute = rute_obat();
      $qtot = $this->mrajal->terapi_obat3( $idxpasien, $idxdaftar,'2,3' );
      $total = $qtot->getNumRows();
      $btn_minus = 1;
      if ( $total > 0 ) {
        $i = 0;
        foreach ( $qtot->getResultArray() as $row ) {
          $j = $i + 1;

          if ( $j >= 1 ) {
            $btn_minus = $j;
            $open_div = ' <div id="add_item_3">';
            $closed_div = '</div>';
            $table_div = 'id="obatDiv"';
          }
          //echo $open_div;

          ?>
    
        <tr>
          <td width="5%"><?=$btn_minus?>
            .</td>
          <td width="35%"><?=$row['NAMA_OBAT']?></td>
          <td width="10%"><?=$row['JUMLAH_HARI']?></td>
          <td width="10%"><?=$row['JUMLAH_DOSIS']?></td>
          <td width="10%"><?=$row['JUMLAH']?></td>
          <td width="10%"><?=$row['SIGNA']?></td>
          <td width="10%"><?=$row['RUTE']?></td>
          <td width="10%"><?=@$row['WAKTU']?></td>
        </tr>
     
      <?php
      $i++;
      }
      echo $open_div . $closed_div;
      }
      ?> </table></td>
  </tr>
  <tr>
    <td><strong><u>PEMBERIAN OBAT RACIKAN</u></strong> </td>
  </tr>
  <tr>
    <td><table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
        <tr>
          <td width="5%">&nbsp;</td>
          <td width="35%">Nama Obat / Cairan</td>
          <td width="20%">Bentuk Racikan</td>
          <td width="10%">Jumlah Hari</td>
          <td width="10%">Jumlah Sediaan</td>
          <td width="10%">Jumlah (Hari x Sediaan )</td>
          <td width="10%">Signa</td>
        </tr>
     
      <?php
      $btn_minus = $open_div = $closed_div = '';
      $table_div = '';

      $qtot = $this->mrajal->terapi_obat_racikan3( $idxpasien, $idxdaftar,'2,3' );
			//$qtpl = $this->mrajal->tpl_obat_racikan();
      $total = $qtot->getNumRows();
      $btn_minus = 1;
      if ( $total > 0 ) {
        $i = 0;
        foreach ( $qtot->getResultArray() as $row ) {
          $j = $i + 1;

          if ( $j >= 1 ) {
            $btn_minus = $j;
            $open_div = ' <div id="add_item_4">';
            $closed_div = '</div>';
            $table_div = 'id="obatracikanDiv"';
          }
          //echo $open_div;

          ?>
        <tr>
          <td width="5%"><?=$btn_minus?>
            .</td>
          <td width="35%">
						<?php
					
						/*echo '<select name="seltpl_obat_'.$j.'" id="seltpl_obat_'.$j.'" class="select2 form-control form-control-sm required">';
						echo '<option value="">[Pilih Template]</option>';
					  foreach ($qtpl->getResultArray() as $rtpl) {
							$sel ='';
							echo '<option value="'.$rtpl['nama'].'"> '.$rtpl['nama'].'</option>';			
						}
					  echo '</select><br>';*/
						?>
					<?=$row['NAMA_OBAT']?>
            </td>
          <td width="20%"><?=$row['BENTUK_RACIKAN']?></td>
          <td width="10%"><?=$row['JUMLAH_HARI']?></td>
          <td width="10%"><?=$row['JUMLAH_DOSIS']?></td>
          <td width="10%"><?=$row['JUMLAH']?></td>
          <td width="10%"><?=$row['SIGNA']?></td>
        </tr>
     
      <?php
      $i++;
      }
      echo $open_div . $closed_div;
      }
      ?> </table></td>
  </tr>
</table> -->
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td width="25%">Rencana Tindakan & Tata Laksana Medis ( PLAN OF CARE )</td>
    <td>
    	<?=$PLANCARE?>
     </td>
  </tr>

</table>