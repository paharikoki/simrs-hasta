<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Kondisi Setelah Transfer</td>
      <td>Tanggal & Jam Terima 
      <?=text_datetime('txttgl_terima',$TGL_TERIMA,'20','required col-4','[dd-mm-yy H:i]')?></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><table width="100%" border="0">
    <tr>
      <td width="10%">Pernafasan</td>
      <td width="25%">
      <?php echo text_number_satuan('txtrr_after',@$PERNAFASAN_AFTER,'5','col-4','[RR]','x/menit'); ?>
    </td>
      <td width="10%">Tensi</td>
      <td width="25%"><?php
			  echo text_awalan_satuan('txttekanan_darah_after',@$TENSI_AFTER,'5','col-4','[Tekanan Darah Sistole]','Sistole','mmHg');
              echo text_awalan_satuan('txttekanan_darah_diastole_after',@$TENSI_DIASTOLE_AFTER,'5','col-4','[Tekanan Darah Diastole]','Diastole','mmHg');
        
          ?></td>
      <td width="10%">Nadi</td>
      <td width="20%"><?php
               echo text_number_satuan('txtnadi_after',@$NADI_AFTER,'5','col-5','[Nadi]','x/menit');
               $array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
                echo radio_keyval( 'selnadi_note_after', $NADI_NOTE_AFTER, $array_item, '');
          ?></td>
    </tr>
    <tr>
      <td>SPO2</td>
      <td><?php echo text_number_satuan('txtspo2_after',@$SPO2_AFTER,'5','col-4','[SpO2]',' % '); ?></td>
      <td>Suhu</td>
      <td><?php echo text_number_satuan('txtsuhu_after',@$SUHU_AFTER,'5','col-4','[Suhu]','<sup style="margin-top:0.7em">o</sup>C'); ?>
        </td>
      <td>GCS</td>
      <td><?=text_simple_size('txtgcs_after',$GCS_AFTER,'5','','10')?></td>
    </tr>
    <tr>
      <td>Pupil</td>
      <td><?=text_simple_size('txtpupil_after',$PUPIL_AFTER,'10','','10')?></td>
      <td>Reflek Cahaya</td>
      <td><?=text_simple_size('txtreflek_cahaya_after',$REFLEK_CAHAYA_AFTER,'10','','10')?></td>
      <td>Skala Nyeri</td>
      <td><?=text_simple_size('txtskala_nyeri_after',$NYERI_AFTER,'2','','10')?></td>
    </tr>
</table></td>
    </tr>
  </tbody>
</table>
			<table width="100%" class="table table-bordered table-hover">

    <tr>
      <td width="15%">Perawat yang menerima</td>
      <td><div class="col-6"><?=$this->simrs->get_allperawat_1($PETUGAS_PENERIMA,'1','selperawat_penerima')?></div></td>
    </tr>

</table>
