<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
  <tr>
    <td colspan="2"><strong>PLANNING</strong></td>
  </tr>
  <tr>
      <td width="20%">Planning</td>
      <td>
			<?php 
			
				echo $PLANNING;
				
			?>	
			</td>
    </tr>
    <tr>
      <td width="20%">Berkas yang dibawakan saat pulang / pindah</td>
      <td>
			<?php 
				$array_item = ['Hasil Laboratorium'=>'1','Rontgen/USG/CT Scan/MRI'=>'2','Surat Kontrol'=>'3','Surat Ket. Sakit'=>'4'];
				echo extract_checkbox_val($BERKAS_DIBAWA,$array_item);
				
			?>	
			</td>
    </tr>
			<tr>
		<td>Tanggal Kontrol
			</td>
				<td><?php 
				echo @$TGL_KONTROL;
				
			?>	
			</td>
		</tr>
  </tbody>
</table>