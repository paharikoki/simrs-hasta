<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr class="bold">
		<td>RENCANA DENGAN SASARAN YANG TERUKUR</td>
	</tr>
	<tr> <td>     
		<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
        <tbody class="bg-warning">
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
                  ${"icd9_name1_" . $l}='';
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
    <td width="25%">Rencana Tindakan & Tata Laksana Medis ( PLAN OF CARE )</td>
    <td>
    	<?=$PLANCARE?>
     </td>
  </tr>
  <tr>
    <td width="25%">Penghentian Tindakan / Pengobatan (waktu, nama, tindakan, penyebab dihentikan)</td>
    <td><?=$PENGHENTIAN_TINDAKAN?></td>
  </tr>
</table>