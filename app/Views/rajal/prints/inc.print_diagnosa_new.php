<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tr class="bold">
    <td>DIAGNOSA KERJA DAN BANDING</td>
  </tr>
  <tr>
    <td>
			<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
        <tbody>
          <tr>
            <td width="50%"><strong><u>DIAGNOSA MEDIS</u></strong> </td>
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
              <table width="100%" cellpadding="2" cellspacing="0" class="font11">
                <tr>
                  <td width="5%">1.</td>
                  <td width="30%"><?=$diagnosa_medis1?></td>
                  <td><?=$icd10_name1_1?></td>
                 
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
                <table width="100%" cellpadding="2" cellspacing="0" class="font11">
                  <tr>
                    <td width="5%"><?=$k?>
                      .</td>
                    <td width="30%"><?=${"diagnosa_medis".$k}?></td>
                    <td><?=@${"icd10_name1_" . $k}?></td>
                   
                  </tr>
                </table>
                <?php
                $loop++;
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