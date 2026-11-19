<p class="text-bold pt-2">Untuk usia < 3 tahun dengan FLACC</p>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tbody>
    <tr valign="top">
      <td width="5%"><strong>No</strong></td>
      <td width="15%"><strong>Indikator</strong></td>
      <td width="70%"><strong>Deskripsi</strong></td>
      <td width="10%"><strong>Skor</strong></td>
    </tr>
    <tr>
      <td>1</td>
      <td>Face (Wajah)</td>
      <td><?php $array_item=['Tidak ada ekspresi tertentu / tersenyum'=>'0','Sesekali meringis,mengerutkan dahi,tidak tertarik'=>'1','Sering mengerutkan dahi, rahang, terkatup, dagu gemetar'=>'2']; 
				echo extract_radio_single($FLACC_WAJAH, $array_item);
     
					?></td>
      <td><span id="skor_flacc_1"><?=$FLACC_WAJAH?></span></td>
    </tr>
    <tr>
      <td>2</td>
      <td>Legs (Kaki)</td>
      <td><?php $array_item=['Normal / Santai'=>'0','Cemas, gelisah, tegang'=>'1','Menendang, menarik kaki'=>'2']; 
				echo extract_radio_single($FLACC_KAKI, $array_item);
       					
					?></td>
      <td><span id="skor_flacc_2"><?=$FLACC_KAKI?></td>
    </tr>
    <tr>
      <td>3</td>
      <td>Activity (Aktifitas)</td>
      <td><?php $array_item=['Berbaring tenang, posisi normal, bergerak mudah'=>'0','Menggeliat, tegang'=>'1','Melengkung, kaku, menyentak'=>'2']; 
				echo extract_radio_single($FLACC_AKTIFITAS, $array_item);
       
					?></td>
      <td><span id="skor_flacc_3"><?=$FLACC_AKTIFITAS?></td>
    </tr>
    <tr>
      <td>4</td>
      <td>Cry (tangis)</td>
      <td><?php $array_item=['Tidak ada teriakan, tenang'=>'0','Mengerang, merintih, mengeluh'=>'1','Menangis terus, terisak, mengeluh terus-terusan'=>'2']; 
			echo extract_radio_single($FLACC_MENANGIS, $array_item);
       		
					?></td>
      <td><span id="skor_flacc_4"><?=$FLACC_MENANGIS?></td>
    </tr>
    <tr>
      <td>5</td>
      <td>Consolabilty</td>
      <td><?php $array_item=['Puas, tenang, santai'=>'0','Sesekali dihibur, dialihkan, diyakinkan dengan sentuhan'=>'1','Sulit untuk dihibur dan dibuat nyaman'=>'2']; 
      	echo extract_radio_single($FLACC_BERSUARA, $array_item);
					?></td>
      <td><span id="skor_flacc_5"><?=$FLACC_BERSUARA?></td>
    </tr>
    <tr>
      <td colspan="3">Total</td>
			<td><span id="total_skor_flacc"><?=$FLACC_SKOR?> </span>
				<?=hidden_('txtskor_flacc',$FLACC_SKOR)?></td>
    </tr>
		 <tr>
      <td colspan="3">Kesimpulan : <span id="flacc_kesimpulan" class="text-bold text-info h5">
				<?php 
		if ($FLACC_SKOR!='' && $FLACC_SKOR==0) {
		 	echo 'Tidak Nyeri';	
	  } else  if ($FLACC_SKOR>=1 && $FLACC_SKOR<=3) {
	   	echo 'Nyeri Ringan';	
	  } else if ($FLACC_SKOR>=4 && $FLACC_SKOR<=6) {
			echo 'Nyeri Sedang';	
		} else if ($FLACC_SKOR>=7 && $FLACC_SKOR<=9) {
			echo 'Nyeri Berat';	
		} else if ($FLACC_SKOR>=10) {
			echo 'Nyeri Sangat Berat';	
		} else {
      echo '';
    } ?> </span></td>
      <td></td>
    </tr>
  </tbody>
</table><br>
     