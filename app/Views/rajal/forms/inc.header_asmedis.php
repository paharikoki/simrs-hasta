<table class="table table-bordered" width="100%">
		<tr class="bg-teal">
			<td width="20%">DIISI OLEH DOKTER</td>
			<td>Tanggal : <input name="txttgl_periksa" type="text" id="txttgl_periksa" value="<?=$tanggal_diag?>" size="10" maxlength="10" /> 
			Jam : <input name="start_daftar" type="text" id="start_daftar" value="<?=$jam_mulai?>" size="10" maxlength="10" />
			Pemeriksa : 
			<select name="dokter" id="dokter" class="required" style="background-color:gold; font-size:16px; font-weight:bold; padding:8px 12px; border:2px solid gold; border-radius:5px;"
    aria-invalid="false">
                  <?php
								 $qd = $this->mrajal->dokter_x_diagnosis($idxdaftar,$koderm);
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['CREATED_BY'])=='0' && session()->get('idprofesi')=='4') {
									    echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
									 } else if (trim($rd['CREATED_BY'])!='0') {
									  echo '<option value="'.$rd['CREATED_BY'].'">'.$this->simrs->get_nama_karyawan($rd['CREATED_BY']).'</option>'; 
									 }
								 } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='4') { 
								    echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
									  } else {
									   echo '<option value="0">Belum Ada Dokter Yang Menangani</option>';
									  }
								  }
								 ?>
                            </select>
            
			</td>
		</tr>	 
</table>	