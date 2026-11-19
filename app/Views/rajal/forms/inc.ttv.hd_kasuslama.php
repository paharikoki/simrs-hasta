<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td colspan="2" class="bg-teal">OBYEKTIF</td>
  </tr>
	 <tr>
        <td colspan="2">Tanda-tanda Vital</td>
      
    </tr>
	  <tr>
    <td width="20%">GCS</td>
    <td><?php
    echo text_simple_size( 'txtgcs', $GCS, '10', '', '[GCS (EVM)]' );
    ?></td>
  </tr>
  <tr>
    <td colspan="2"><table width="100%">
        <tr class="border-bottom">
          <td width="15%">Tekanan Darah</td>
          <td width="30%"><?php
			
          echo 'Sistole : '.text_simple_size( 'txttekanan_darah', $TEKANAN_DARAH, '10', 'required required', '[Tekanan Darah Sistole]').' mmHg <br>';
					echo 'Diastole : '.text_simple_size( 'txttekanan_darah_diastole',  $TEKANAN_DARAH_DIASTOLE, '10', 'required', '[Tekanan Darah Diastole]').' mmHg <br>';	
          ?>
        </td>
          <td width="15%">BB Kering</td>
          <td width="30%"><?php
          echo text_number( 'txtbb', $BERAT_BADAN, '10', '', '[Berat Badan]' );
          ?>
            kg</td>
        </tr>
        <tr>
          <td>Nadi</td>
          <td><?php
          echo text_simple_size( 'txtnadi', $NADI, '10', 'required', '[Nadi]').' x/menit <br>';
					$array_item = [ 'Reguler' => '1', 'Ireguler' => '0', 'Takikardi' => '2', 'Bradikardi' => '3' ];
          echo radio_keyval( 'selnadi_note', $NADI_NOTE, $array_item, 'required');
    
          ?>
            </td>
          <td>Pre HD</td>
          <td><?php
          echo text_number( 'txtbb_sebelumnya', $BB_SEBELUMNYA, '10', '', '[Berat Badan Pre HD]' );
          ?>
kg</td>
        </tr>
        <tr>
          <td>Suhu</td>
          <td><?php
          echo text_simple_size( 'txtsuhu', $SUHU, '5', '', '[Suhu]' );
          ?>
            <sup>&deg;</sup>C</td>
          <td>Tinggi Badan</td>
          <td><?php
          echo text_number( 'txttb', $TINGGI_BADAN, '10', '', '[Tinggi Badan]' );
          ?>
cm</td>
        </tr>
        <tr>
          <td>RR</td>
          <td><?php
          echo text_simple_size( 'txtrr', $PERNAFASAN, '10', '', '[RR]' );
          ?>
            x/menit</td>
          <td>IMT </td>
          <td><?php
          echo text_simple_size( 'txtimt', $IMT, '10', '', '[IMT]' );
          ?></td>
        </tr>
        <tr>
          <td>GDS</td>
          <td><?php
          echo text_simple_size( 'txtgds', $GDS, '10', '', '[GDS]' );
          ?>
mg/dlt</td>
          <td>SpO2</td>
          <td><?php
          echo text_simple_size( 'txtspo2', $SPO2, '5', '', '[SpO2]' );
          ?>
%</td>
        </tr>
      </table></td>
  </tr>


</table>
<table class="table table-bordered table-hover" width="100%">
  <tr>  
    <td width="15%">Obyektif Lainnya</td>
    <td><?=textarea_( 'txtobyektif_lainnya', $OBYEKTIF_LAIN, '300', 'ckeditor', '[Obyektif Lainnya]' )?></td>
  </tr>
</table>