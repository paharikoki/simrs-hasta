<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td colspan="4"><strong>Pengkajian Restrain</strong></td>
  </tr>
	<tr>
    <td width="15%">Indikasi Pemasangan</td>
    <td width="35%"><?php
				$array_item = ['Gelisah'=>'1','Menyerang/berontak'=>'2','Ketidakmampuan dalam mengikuti perintah untuk meninggalkan tempat'=>'3'];
				echo extract_checkbox_val($RESTRAIN_1,$array_item);
				?></td>
    <td width="15%">Pertimbangan Klinis</td>
    <td width="35%"><?php
				$array_item = ['Membahayakan diri sendiri'=>'1','Membahayakan orang lain'=>'2'];
				echo extract_radio_single_1($RESTRAIN_2, $array_item);
			
				?></td>
  </tr>
	<tr>
    <td width="15%">Risiko melarikan diri</td>
    <td width="35%"><?php 	$array_item = ['Tidak'=>'0','Ya, Risiko Karena'=>'1'];
					echo str_replace(['0','1|'],['Tidak','Ya, Risiko karena : '],$RESTRAIN_3); 
	            if ($RESTRAIN_3!='0') {
					$array_item = ['Gangguan status mental'=>'1','Bingung'=>'2','Dementia'=>'3','Menolak tinggal di RS'=>'4','Tinggal lingkungan yang diawasi'=>'4'];
					echo extract_checkbox_val($RESTRAIN_3_YA,$array_item);
				}
			    
				
				?>
			</div>
		
		</td>
    <td width="15%">Restrain terdahulu</td>
    <td width="35%"><?php 
       
		echo str_replace(['0','1|'],['Tidak ada','Ada, Jenis dan Lokasi : '],$RESTRAIN_4);
         ?></td>
  </tr>
	<tr>
    <td width="15%">Rencana pemasangan restrain</td>
    <td width="35%"><?php 
       
		echo str_replace(['0','1|'],['Tidak','Ya, Jenis dan Lokasi : '],$RESTRAIN_5);
         ?></td>
    <td width="15%"></td>
    <td width="35%"></td>
  </tr>
</table>	
