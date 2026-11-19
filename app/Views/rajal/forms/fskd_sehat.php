
<table class="table table-bordered table-striped table-hover" width="100%">
  <tr>
    <td width="15%">Tanggal Surat</td>
    <td width="35%"><?=text_date('txttgl_surat',@$TANGGAL,'10','required','[Tanggal Surat]')  ?></td>
      <td width="15%">Dokter Pemeriksa</td>
    <td width="35%"><?=$this->simrs->get_alldokter_1(@$KDDOKTER,'1','seldokter_pemeriksa')?></td>
  </tr>
  <tr>
    <td width="15%">Tujuan Surat</td>
    <td width="35%"><?=textarea_('txttujuan_surat',@$KETERANGAN,'255','required','[Tujuan Surat]')?> </td>
    <td width="15%">TB / BB</td>
    <td width="35%"><?= text_number_satuan('txttb',@$TB,'5','col-3','[TB]','cm') ?> 
    <?= text_number_satuan('txtbb',@$BB,'5','col-3','[BB]','kg' ) ?></td>
  </tr>

      <tr>
    <td width="15%">Gol. Darah</td>
    <td width="35%"><?php $array_item = goldarah(); echo select_('selgol_darah',@$GOLDARAH,$array_item,'required','Gol. Darah') ?> </td>
    <td width="15%">Buta Warna</td>
    <td width="35%"><?php $array_item =['Ya'=>1,'Tidak'=>0]; echo radio_keyval('selbuta_warna',@$BUTAWARNA,$array_item,'required'); ?></td>
  </tr>
  
</table>
<br>