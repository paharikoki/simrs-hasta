<table width="100%" class="table table-bordered table-hover">
  <tbody>
		<tr>
			<td>Type File</td>
			<td><?php $array_item =['Image (jpg, jpeg, png, gif)'=>'1','Non Image ( pdf, excel, csv, zip, rar )'=>'2'];
               echo radio_keyval('seltype',$type,$array_item,'required');
								?>
		 </td>
		</tr>
    <tr>
      <td width="15%">Tgl Pemeriksaan </td>
      <td width="85%"><?=text_date('txttgl_pemeriksaan',$tgl,'20','col-4 required','[Tanggal Pemeriksaan]')?></td>
    </tr>
    <tr>
      <td>Judul Dokumen / Berkas</td>
      <td><?=text_('txtjudul_dokumen',$judul_dokumen,'255','required col-6','[Judul Dokumen/Berkas]')?></td>
    </tr>
    <tr>
      <td>Jenis Dokumen / Berkas</td>
      <td><?php 
				$array_item = jenis_dokumen_penunjang();
				echo select_keyval('seljenis_dokumen', $jenis_dokumen,$array_item,'col-4 required','Jenis Berkas');
				?></td>
    </tr>
    <tr>
      <td>Nama Perusahaan / Instansi</td>
      <td><?=text_('txtinstansi',$nama_perusahaan,'100','required col-6','[Nama Perusahaan / Instansi]')?></td>
    </tr>
    <tr>
      <td>Pemeriksa</td>
      <td><?=text_('txtpemeriksa',$pemeriksa,'100','required col-6','[Pemeriksa]')?></td>
    </tr>
		<tr>
      <td>File Upload</td>
      <td><?php $output ='';
					      if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id')) {
                $output.='Preview :<br />';
                  if ($type=='1') {
                    $output.= '<img src="'.UPLOAD_URL.'files/penunjang_lainnya/thumb/t_'.$filename.'" width="150"/>';
                  } else {
                    $output.= '<i class="fa fa-file fa-2x"> </i>';
                  }
                $output.= '<br>( Size : '.$filesize.' kb ; Ext : '.$filetype.')<br/><label class="radio-inline font-weight-normal"
><input name="txtstatus_edit" type="radio" value="Keep" checked="checked" onclick="javascript: $(\'#upload_files\').attr(\'disabled\',true);"/> Keep</label> 
                <label class="radio-inline font-weight-normal"><input name="txtstatus_edit" type="radio" value="Change" onclick="javascript: $(\'#upload_files\').removeAttr(\'disabled\');$(\'#upload_files\').focus();"/> Change</label>';
									  $output.='<br>Pilih Files :
                <input type="file" name="upload_files[]" id="upload_files"  class="field" runat="server"/>';
                } else { 
                $output.='<br>Pilih Files :
                <input type="file" name="upload_files[]" id="upload_files"  class="field" multiple runat="server"/>';
								}
				echo $output;
				
				?>
               </td>
    </tr>
  </tbody>
</table>