<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td colspan="2" class="bg-teal">OBYEKTIF</td>
  </tr>
	 <tr>
        <td colspan="2">Tanda-tanda Vital</td>
      
    </tr>
	
  <tr>
    <td colspan="2">  <table width="100%">
        <tr class="border-bottom">
          <td width="15%">Tekanan Darah</td>
          <td width="30%"><?php
			   echo text_awalan_satuan('txttekanan_darah',@$TEKANAN_DARAH,'5','required col-3','[Tekanan Darah Sistole]','Sistole','mmHg');
          echo text_awalan_satuan('txttekanan_darah_diastole',$TEKANAN_DARAH_DIASTOLE,'5','required col-3','[Tekanan Darah Diastole]','Diastole','mmHg');
			   ?>
        </td>
          <td width="15%">Nadi</td>
          <td width="30%"><?php
         
          echo text_number_satuan('txtnadi',@$NADI,'5','required col-3','[Nadi]','x/menit');
					$array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
          echo radio_keyval( 'selnadi_note', $NADI_NOTE, $array_item, '');
    
          ?>
           </td>
        </tr>
        <tr>
          <td>RR</td>
          <td><?php
          echo text_number_satuan('txtrr',@$PERNAFASAN,'5','required col-3','[RR]','x/menit');
          ?>
           
            </td>
          <td>Berat Badan </td>
          <td><?php
          echo text_number_satuan('txtbb',@$BERAT_BADAN,'5','col-3','[Berat Badan]','Kg');
          ?> </td>
        </tr>
        <tr>
          <td>Tinggi Badan </td>
          <td><?php
            echo text_number_satuan('txttb',@$TINGGI_BADAN,'5','col-3','[Tinggi Badan]','Cm');
          ?>
            
          </td>
          <td>IMT </td>
          <td><?php
        echo text_('txtimt',@$IMT,'10','col-3','[IMT]')
        
          ?></td>
        </tr>
        <tr>
          <td>Suhu</td>
          <td><?php
          echo text_number_satuan('txtsuhu',@$SUHU,'5','required col-3','[Suhu]','<sup style="margin-top:0.7em">o</sup>C');
          ?>   </td>
          <td>SpO2</td>
          <td><?php
          echo text_number_satuan('txtspo2',@$SPO2,'5','required col-3','[SpO2]',' % ');
          ?>
           </td>
        </tr>
      </table></td>
  </tr>


</table>
<table class="table table-bordered table-hover" width="100%">
  <tr>  
    <td width="17%">Obyektif Lainnya</td>
    <td><?=textarea_( 'txtobyektif_lainnya', $OBYEKTIF_LAIN, '300', 'ckeditor', '[Obyektif Lainnya]' )?></td>
  </tr>
</table>