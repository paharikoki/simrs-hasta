<table class="table table-bordered" width="100%">
    <tr>
      <td colspan="4"><strong>Pengkajian Fungsi Kognitif (Short Portable Mental Status Questionnaire/SPMSQ)</strong>
		</tr>
		<tr>
			<td width="5%">No</td>
			<td width="70%">Pertanyaan</td>
			<td width="25%">Jawaban</td>
		</tr>
		<tr>
			<td>1</td>
			<td>Tanggal berapa hari ini?</td>
			<td><?php 
				$array_item=['Benar'=>'0','Salah'=>'1'];
				echo radio_keyval_simple_skoring_1('selkognitif_1',$KOGNITIF_1,$array_item,'required');
				?>
			</td>
		
		</tr>
		<tr>
				<td>2</td>
				<td>Hari apa sekarang?<br></td>
				<td><?php 
				echo radio_keyval_simple_skoring_1('selkognitif_2',$KOGNITIF_2,$array_item,'required');
					?>
				</td>
			
		</tr>
		<tr>
					<td>3</td>
					<td>Apa nama tempat ini?</td>
					<td><?php 
								echo radio_keyval_simple_skoring_1('selkognitif_3',$KOGNITIF_3,$array_item,'required');
									?></td>
					
	</tr>
		<tr>
					<td>4</td>
					<td>Dimana alamat anda?</td>
					<td><?php 
								echo radio_keyval_simple_skoring_1('selkognitif_4',$KOGNITIF_4,$array_item,'required');
									?></td>
				
	</tr>
			<tr>
						<td>5</td>
						<td>Berapa alamat anda?</td>
						<td><?php 
								echo radio_keyval_simple_skoring_1('selkognitif_5',$KOGNITIF_5,$array_item,'required');
									?></td>
						
			</tr>
			<tr>
						<td>6</td>
						<td>Berapa anda lahir?</td>
						<td><?php 
								echo radio_keyval_simple_skoring_1('selkognitif_6',$KOGNITIF_6,$array_item,'required');
									?></td>
					

			</tr>
			<tr>
						<td>7</td>
						<td>Siapa presiden Indonesia?</td>
						<td><?php 
							echo radio_keyval_simple_skoring_1('selkognitif_7',$KOGNITIF_7,$array_item,'required');
									?></td>
					

			</tr>
	<tr>
						<td>8</td>
						<td>Siapa presiden Indonesia sebelumnya?</td>
						<td><?php 
							echo radio_keyval_simple_skoring_1('selkognitif_8',$KOGNITIF_8,$array_item,'required');
									?></td>
					

			</tr>
	<tr>
						<td>9</td>
						<td>Siapa nama ibu anda?</td>
						<td><?php 
							echo radio_keyval_simple_skoring_1('selkognitif_9',$KOGNITIF_9,$array_item,'required');
									?></td>
					

			</tr>
	<tr>
						<td>10</td>
						<td>Kurangi 3 dari 20 dan tetap pengurangan 3 dari setiap angka baru, semua secara menurun?</td>
						<td><?php 
								echo radio_keyval_simple_skoring_1('selkognitif_10',$KOGNITIF_10,$array_item,'required');
									?></td>
					

			</tr>
			<tr>
					<td colspan="2">Total Salah<br>
					 <?=hidden_('txtkognitif_skor',$KOGNITIF_SKOR)?>
				Kesimpulan :  <span id="kesimpulan_kognitif" class="text-bold h5 text-info">
				<?php
				if ($KOGNITIF_SKOR!='' && $KOGNITIF_SKOR<=3) {
					echo 'Fungsi Intelektual Utuh';	
				} else if ($KOGNITIF_SKOR>=4 && $KOGNITIF_SKOR<=5) {
					echo 'Fungsi Intelektual Kerusakan Ringan';
				} else if ($KOGNITIF_SKOR>=6 && $KOGNITIF_SKOR<=8) {
					echo 'Fungsi Intelektual Kerusakan Sedang';
				} else if ($KOGNITIF_SKOR>=9 && $KOGNITIF_SKOR<=10) {
					echo 'Fungsi Intelektual Kerusakan Berat';
				} else  if($KOGNITIF_SKOR!=''){
					echo '';
				}  
				?>
				</span> 
					
					</td>
					<td><span id="skor_kognitif_total"><?=get_skor($KOGNITIF_SKOR)?></span></td>
				</tr>
</table>
<script>
 /* s: skorin kognitif */
 function hitungPilihanSalah() {
        var totalPilihanSalah = 0;

        $("input[id^='selkognitif_'][value='Salah#1']:checked").each(function() {
            totalPilihanSalah++;
        });
		return totalPilihanSalah;
        console.log("Total pilihan Salah: " + totalPilihanSalah);
    }

    // Memanggil fungsi hitungPilihanSalah saat halaman dimuat
    //hitungPilihanSalah();
 $('input[id^="selkognitif_"]').on('change', function() { 
	var total  = hitungPilihanSalah();
	$('#skor_kognitif_total').text(total);
	if (total<=3) {
		var hasil_kognitif ='Fungsi Intelektual Utuh';
	 } else if (total>=4 && total<=5){
		var hasil_kognitif ='Fungsi Intelektual Kerusakan Ringan';	 
	 } else if (total>=6 && total<=8){
		var hasil_kognitif ='Fungsi Intelektual Kerusakan Sedang';	 
	 } else if (total>=9 && total<=10){
		var hasil_kognitif ='Fungsi Intelektual Kerusakan Berat';	 
	 } 
	 $('span#kesimpulan_kognitif').text(hasil_kognitif);	

	 $('input#txtkognitif_skor').val(total);	

});
 /* e: skoring kognitif */
</script>