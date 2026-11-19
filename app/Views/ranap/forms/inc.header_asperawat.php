<table class="table table-bordered" width="100%">
		<tr class="bg-teal">
			<td width="20%">DIISI OLEH PERAWAT</td>
			<td width="30%">Tanggal & Jam  : <?=text_datetime('txttgl_asesmen',$jam_mulai,'20','required','[Tanggal Asesmen]')?> 
			
            
			</td>
			<td>Oleh : <select name="perawat" id="perawat" class="form-control form-control-sm required" style="background-color:pink; font-size:16px; font-weight:bold; padding:8px 12px; border:2px solid pink; border-radius:5px;">
                  <?php
								 $qd = $this->mranap->perawat_x_diagnosis($idxdaftar,$koderm);
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
									if (trim($rd['created_by'])=='0' && session()->get('idprofesi')=='6') {
									   echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
									} else if (trim($rd['created_by'])!='0') {
											echo '<option value="'.$rd['created_by'].'">'.$this->simrs->get_nama_karyawan($rd['created_by']).'</option>'; 
									} 
									
								 } else if ($cekrow==0 ) {
								   if (session()->get('idprofesi')=='6') { 
								   echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
									 } else {
									  echo '<option value="0">Belum Ada Perawat Yang Menangani</option>';
									 }
								 }
								 ?>
                            </select></td>
		</tr>	 
</table>