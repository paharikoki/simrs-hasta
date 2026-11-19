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
                    <td width="30%"><?=@${"nama_icd9".$l}?></td>
                    <td><?=@${"icd9_name1_" . $l}?></td>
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
          <td width="10%">Jumlah</td>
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
          <td width="10%">Jumlah</td>
          <td width="10%">Signa</td>
        </tr>
     
      <?php
      $btn_minus = $open_div = $closed_div = '';
      $table_div = '';

      $qtot = $this->mrajal->terapi_obat_racikan3( $idxpasien, $idxdaftar,'2,3' );
			//$qtpl = $this->mapp->tpl_obat_racikan();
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
			<?php echo nl2br(str_replace(['#'],[' + '],$row['NAMA_OBAT']));?>
          </td>
          <td width="20%"><?=$row['BENTUK_RACIKAN']?></td>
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
</table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td  colspan="4" class="bg-teal"><strong>RENCANA ASUHAN (TERAPI/INSTRUKSI/STANDING ORDER/INTERVENSI)</strong></td>
  </tr>
  <tr>
    <td width="15%">Frekuensi Terapi</td>
    <td width="35%"><?php
    echo @$FREKUENSI_TERAPI;
    ?></td>
     <td width="15%">Lama Terapi</td>
    <td width="35%"><?php
    
     echo @$LAMA_TERAPI;
    ?></td>
  </tr>
   <tr>
    <td width="15%">Anjuran</td>
    <td width="35%"><?php
    echo @$ANJURAN;
    ?></td>
     <td width="15%">Evaluasi</td>
    <td width="35%"><?php
     echo @$EVALUASI_AWAL;
      echo @$EVALUASI_LANJUTAN;
    ?></td>
  </tr>
   
   <tr>
    <td width="15%">Tolak Ukur/Sasaran yang akan dicapai</td>
    <td width="35%"><?php
    echo @$SASARAN_TERAPI;
    ?></td>
     <td width="15%">Suspek Penyakit Akibat Kerja</td>
    <td width="35%"><?php
      $array_item = [ '0' => 'Tidak', '1' => 'Ya' ];
      echo extract_radio_text( @$PENYAKIT_AKIBAT_KERJA, $array_item);
   ?></td>
  </tr>
  <tr>
    <td width="15%">Rencana Tindak Lanjut</td>
    <td width="35%"><?php
    echo @$RENCANA_TL_REHAB;
    ?></td>
     <td width="15%">Kondisi Pasien Selesai Pelayanan ( CLINICAL IMPRESSION )</td>
    <td width="35%"><?php echo @$CLINICAL_IMPRESSION; ?></td>
  </tr>
   <tr>
    <td width="15%">Saran Diet</td>
    <td>
      <?php
			echo  @$SARAN_DIET;
      ?>
     </td>
      <td width="15%">&nbsp;</td>
    <td width="35%">
     &nbsp;
     </td>
  </tr>
   
</table>
