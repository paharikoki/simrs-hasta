<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <!-- <tr>
      <td width="20%">Pendidikan kesehatan pasien pulang</td>
      <td width="80%">
		 <?php 
				$array_item = ['Pola makan/minum dan diet'=>'1','Cara konsumsi obat oral'=>'2','Obat non oral'=>'3','Personal hygiene dan perawatan luka'=>'4'];
				echo checkbox_lain('seledukasi',$EDUKASI_PASIEN,$array_item,'150','required','30'); 
			?>		
</td>
    </tr> -->
	<tr>
		<td width="20%">Planning</td>
		<td><?=textarea_('txtplanning', $PLANNING, '1000', 'required', '[Planning]')?></td>
	</tr>
    <tr>
      <td>Berkas yang dibawakan saat pulang / pindah</td>
      <td>
			<?php 
				$array_item = ['Hasil Laboratorium'=>'1','Rontgen/USG/CT Scan/MRI'=>'2','Surat Kontrol'=>'3','Surat Ket. Sakit'=>'4'];
				echo checkbox_lain('selberkas',$BERKAS_DIBAWA,$array_item,'150','required','30'); 
				
			?>	
			</td>
    </tr>
		<tr>
			  <td>Tanggal Kontrol</td>
			<td>
			<div class="col-4"><?=text_date('txttgl_kontrol', date_empty_1970(@$TGL_KONTROL), '20', '', '[Tgl Kontrol]')?></div>
			</td>
		</tr>
  </tbody>
</table>