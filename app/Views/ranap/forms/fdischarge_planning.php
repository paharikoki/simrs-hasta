<table width="95%" class="table table-bordered table-hover">
  <tr>
    <td width="15%">Tanggal & Jam</td>
    <td width="35%"><?=text_datetime('txttgl',$tgl,'20','required col-6','[yyyy-mm-dd HH:mm]')?>
     </td>
     <td width="15%">Profesi</td>
    <td width="35%"> <?php echo $this->simrs->profesi_cppt($PROFESI); ?>
     </td>
  </tr>
  <tr valign="top">
    <td>Catatan</td>
    <td>
    <?=textarea_('txtcatatan',$catatan,'500','required ckeditor','[Catatan]')?>
      
      </td>
      <td>Petugas Medis</td>
    <td>
			 <?=$this->simrs->get_karyawan_medis($IDKARYAWAN)?>
    
      </td>
  </tr>
 
</table>
