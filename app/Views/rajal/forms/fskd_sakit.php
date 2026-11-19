<table class="table table-bordered table-striped table-hover" width="100%">
  <tr>
    <td width="15%">Tanggal Surat</td>
    <td width="35%"><?=text_date('txttgl_surat',@$TANGGAL,'10','required','[Tanggal Surat]')  ?></td>
      <td width="15%">Dokter Pemeriksa</td>
    <td width="35%"><?=$this->simrs->get_alldokter_1(@$KDDOKTER,'1','seldokter_pemeriksa')?></td>
  </tr>
  <tr>
    <td width="15%">Tanggal Istirahat</td>
    <td width="35%"><?=text_date('txttgl1',@$TGL1,'10','required','[Tanggal 1]')  ?> <?=text_date('txttgl2',@$TGL2,'10','required','[Tanggal 2]')  ?> </td>
    <td width="15%">Lama Istirahat</td>
    <td width="35%"><?=text_number_satuan('txtlama',@$LAMA,'5','col-3','[Lama Istirahat]','Hari') ?></td>
  </tr>
</table>
<br>