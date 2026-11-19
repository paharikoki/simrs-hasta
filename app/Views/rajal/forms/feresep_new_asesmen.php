<table class="table table-bordered table-hover" width="100%">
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
<div class="mt-2 mb-2">
<a href="<?=base_url()?>rawatjalan/eresep?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&baru=<?=$this->request->getGet('baru')?>" class="btn btn-info btn-sm" target="_blank">Buat Resep</a>
</div>