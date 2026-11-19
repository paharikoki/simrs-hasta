
<table class="table table-bordered table-striped table-hover" width="100%">
  <tr>
    <td width="15%">Tanggal Surat</td>
    <td width="35%"><?=text_date('txttgl_surat',@$TANGGAL,'10','required','[Tanggal Surat]')  ?></td>
      <td width="15%">Dokter Pemeriksa</td>
    <td width="35%"><?=$this->simrs->get_alldokter_1(@$KDDOKTER,'1','seldokter_pemeriksa')?></td>
  </tr>
    <tr>
    <td width="15%">Nama Ibu</td>
    <td width="35%"><?=text_('txtnama_ibu',@$NAMA_IBU,'200','required','[Nama Ibu]')  ?> </td>
    <td width="15%">Nama Ayah</td>
    <td width="35%"><?=text_('txtnama_ayah',@$NAMA_AYAH,'200','required','[Nama Ayah]')  ?></td>
  </tr>
  <tr>
    <td width="15%">Tanggal Jam Lahir</td>
    <td width="35%"><?=text_datetime('txttgl_lahir',@$TGL_LAHIR,'20','required','[Tanggal Lahir]')  ?></td>
    <td width="15%">Anak Ke</td>
    <td width="35%"><?=text_number('txtanak_ke',@$ANAK_KE,'4','col-4 required','[Anak Ke]')  ?></td>
  </tr>

  <tr>
    <td width="15%">Status Bayi</td>
    <td width="35%"><?php $array_item = ['Tunggal'=>'Tunggal','Kembar'=>'Kembar']; echo select_('selstatus_bayi',@$STATUS_BAYI,$array_item,'required','Status Bayi') ?> </td>
    <td width="15%">BB / Panjang Badan</td>
    <td width="35%"><?= text_number_satuan('txtbb',@$BB,'5','col-3','[BB]','gram' ) ?> <?= text_number_satuan('txtpb',@$PB,'5','col-3','[PB]','cm') ?> </td>
  </tr>
    
  <tr>
    <td width="15%">Nama Bayi</td>
    <td width="35%"><?=text_('txtnama_bayi',@$NAMA_BAYI,'200','required uppercase','[Nama Bayi]')  ?>  </td>
    <td width="15%">Jenis Kelamin</td>
    <td width="35%"><?php $array_item =jenis_kelamin(); echo radio_keyval('seljk',@$JENIS_KELAMIN,$array_item,'required'); ?></td>
  </tr>
  
</table>