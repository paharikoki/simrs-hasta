<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td colspan="2" class="text-bold">PEMERIKSAAN PENUNJANG</td>
  </tr>
  <tr>
    <td width="50%">Laboratorium
      <?=$this->simrs->button_hasil_lab($idxpasien,$idxdaftar,'0')?>
		
			<br>
      <?php
    echo textarea_( 'txtpenunjang', $PEMERIKSAAN_PENUNJANG, '500', 'ckeditor', '[Laboratorium]' );
    ?>
		
		</td>
    <td width="50%">Radiologi   <?=$this->simrs->button_hasil_rad($idxpasien,$idxdaftar,'0')?>
    <?php
    echo textarea_( 'txtpenunjang_rad', $PENUNJANG_RADIOLOGI, '500', 'ckeditor', '[Radiologi]' );
    ?>
  </td>
  </tr>
  <tr>
    <td width="50%">ECG <br>
    <?=$this->simrs->button_hasil_ecg($idxpasien,$idxdaftar,'0')?>
   <?php
    echo textarea_( 'txtpenunjang_ecg', $PENUNJANG_ECG, '500', 'ckeditor', '[ECG]' );
    ?>
      </td>
    <td>Lain-lain <br><?=$this->simrs->button_hasil_penunjang_lain($idxpasien,$idxdaftar,'0')?>
   <?php
   echo textarea_( 'txtlainlain', $LAIN_LAIN, '500', 'ckeditor', '[Lain]' );
   ?>
    </td>
  </tr>
 
</table>