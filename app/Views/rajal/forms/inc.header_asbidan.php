<table class="table table-bordered" width="100%">
		<tr class="bg-teal">
			<td width="20%">DIISI OLEH BIDAN</td>
			<td>Tanggal : <input name="txttgl_periksa" type="text" id="txttgl_periksa" value="<?=$tanggal_diag?>" size="10" maxlength="10" /> 
			Jam : <input name="start_daftar" type="text" id="start_daftar" value="<?=$jam_mulai?>" size="10" maxlength="10" />
			Pemeriksa : <!-- <input name="idperawat" type="text" id="idperawat" value="" size="20" maxlength="100" /> -->
			<select name="perawat" id="perawat" class="required" style="background-color:pink; font-size:16px; font-weight:bold; padding:8px 12px; border:2px solid pink; border-radius:5px;"
    aria-invalid="false">
                  <?php
								 $qd = $this->mrajal->perawat_x_diagnosis($idxdaftar,$koderm);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['created_by'])=='0' && (session()->get('idprofesi')=='3' || session()->get('idprofesi')=='6')) {
									    echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
									 } else if (trim($rd['created_by'])!='0') {
										 	echo '<option value="'.$rd['created_by'].'">'.$this->simrs->get_nama_karyawan($rd['created_by']).'</option>'; 
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='3' || session()->get('idprofesi')=='6') { 
								    echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
									  } else {
									   echo '<option value="0">Belum Ada Bidan Yang Menangani</option>';
									  }
								  }
								 ?>
                            </select>
            
			</td>
		</tr>	 
</table>	