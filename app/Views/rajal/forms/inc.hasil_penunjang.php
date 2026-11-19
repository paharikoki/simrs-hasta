<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td colspan="2" class="bg-teal">PEMERIKSAAN PENUNJANG</td>
  </tr>
  <tr>
    <td width="50%">Laboratorium 
      <?=$this->simrs->button_hasil_lab($idxpasien,$idxdaftar,'0')?> <?=$this->simrs->button_hasilpa($idxpasien,$idxdaftar,'0')?><br>
      <?php echo textarea_( 'txtpenunjang_lab', $PENUNJANG_LAB, '300', 'ckeditor', '[Laboratorium]' ); ?>
		
		</td>
    <td width="50%">Radiologi
    <?=$this->simrs->button_hasil_rad($idxpasien,$idxdaftar,'0')?><br>
    <?php
   echo textarea_( 'txtpenunjang_rad', $PENUNJANG_RADIOLOGI, '300', 'ckeditor', '[Radiologi]' );
    ?></td>
  </tr>
 
 
  <tr>
  <td width="50%">ECG <?php
    echo textarea_( 'txtpenunjang_ecg', $PENUNJANG_ECG, '300', 'ckeditor', '[Lain]' );
    ?></td>
    <td width="50%">Lain-lain <br><?=$this->simrs->button_hasil_penunjang_lain($idxpasien,$idxdaftar,'0')?> <?php
    echo textarea_( 'txtpenunjang_lain', $PENUNJANG_LAIN, '300', 'ckeditor', '[Lain]' );
    ?></td>
   
  </tr>
 </table>