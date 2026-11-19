<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
					<tr>
                <td colspan="3"><strong>Skrining Nutrisional dengan Strong Kid</strong></td>
							
          </tr>
          <tr>
                <td width="5%">No</td>
							  <td>Parameter</td>
                <td width="10%">Skor</td>
            </tr>
            <tr>
							  <td>1</td>
                <td>Apakah pasien tampak kurus? <br>
								<?php
       				    $array_item=['Tidak'=>'0','Ya'=>'1']; 
									echo extract_radio_single($RESIKO_MALNUTRISI_1, $array_item);
       						
							
									?>
							  </td>
                <td><span id="skor_malnutrisi_1"><?=$RESIKO_MALNUTRISI_1?></span></td>
            </tr>
						<tr>
							  <td>2</td>
                <td>Apakah terdapat penurunan berat badan selama satu bulan terakhir? (Berdasarkan penilaian obyektif data berat badan bila ada atau penilaian subyektif orang tua pasien atau untuk bayi < 1 tahun berat badan tidak naik selama 3 bulan terakhir) <br>
									<?php  $array_item=['Tidak'=>'0','Ya'=>'1']; 
										echo extract_radio_single($RESIKO_MALNUTRISI_2, $array_item);
       						?>
							  </td>
							<td><span id="skor_malnutrisi_2"><?=$RESIKO_MALNUTRISI_2?></span></td>
            </tr>
						<tr>
							  <td>3</td>
                <td>Apakah terdapat salah satu dari kondisi ini? (Diare >= 5 kali/hari dan muntah > 3 kali/hari dalam seminggu terakhir atau asupan makanan berkurang selama 1 minggu terakhir) <br>
									<?php  $array_item=['Tidak'=>'0','Ya'=>'1']; 
									echo extract_radio_single($RESIKO_MALNUTRISI_3, $array_item);
       						
									?>
							  </td>
							<td><span id="skor_malnutrisi_3"><?=$RESIKO_MALNUTRISI_3?></span></td>
            </tr>
						<tr>
							  <td>4</td>
                <td>Apakah terdapat penyakit atau keadaan yang mengakibatkan pasien berisiko mengalami malnutrisi? <br> <?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
									echo extract_radio_single($RESIKO_MALNUTRISI_2, $array_item);
       echo '<br>';
							echo '<div id="diagkhusus_ya">';		
							$array_item = ['DM'=>'1','CKD'=>'2','CVA'=>'3','Jantung'=>'4','Kemoterapi'=>'5','Geriatri'=>'6','Imunitas menurun'=>'7'];
								echo extract_checkbox_val($RESIKO_MALNUTRISI_PENYAKIT,$array_item);
								
									echo '</div>';
										?> <br>
								
										<strong class="text-bold text-info h5">
<div id="gizi_kesimpulan">
    <?php
	if ($RESIKO_MALNUTRISI_SKOR<=1 && $RESIKO_MALNUTRISI_SKOR!='') {
	  echo 'Tidak Berisiko Malnutrisi';	
	} else if ($RESIKO_MALNUTRISI_SKOR>=2) {
		 echo 'Berisiko Malnutrisi, rujuk ke ahli gizi mendapatkan terapi gizi lebih lanjut';	
	} else {
		echo '';
	}  

	?>
    </div <br>
							  </td>
							<td><span id="skor_malnutrisi_4"><?=$RESIKO_MALNUTRISI_4?></span></td>
            </tr>
						<tr>
							  <td>&nbsp;</td>
                <td>Total Skor</td>
                <td><div id="total_skor_gizi"><?=$RESIKO_MALNUTRISI_SKOR?></div><input type="hidden" value="<?=$RESIKO_MALNUTRISI_SKOR?>" name="txtgizi_skor" id="txtgizi_skor"></td>
            </tr>
						<tr>
							  <td></td>
                <td> Kesimpulan : 
								
										<span id="gizi_kesimpulan" class="text-bold text-info h5">

    <?php
	if ($RESIKO_MALNUTRISI_SKOR!='' &&  $RESIKO_MALNUTRISI_SKOR==0) {
	  echo 'Risiko Rendah';								 
	} else if ($RESIKO_MALNUTRISI_SKOR>=1 && $RESIKO_MALNUTRISI_SKOR<=3) {
	  echo 'Risiko Sedang';	
	} else if ($RESIKO_MALNUTRISI_SKOR>=4 && $RESIKO_MALNUTRISI_SKOR<=5) {
		 echo 'Risiko Tinggi';	
	} else {
		echo '';
	}  

	?>
   </span>
							  </td>
                <td></td>
            </tr>
</table>
