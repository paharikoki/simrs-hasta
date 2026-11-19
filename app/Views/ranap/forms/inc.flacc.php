<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td colspan="2" class="bg-teal">Asesmen Nyeri</td>
  </tr>
  <tr>
    <td valign="top" width="20%"><p>Apakah Ada Keluhan Nyeri ?</p>
      <?php
     $array_item=['Tidak'=>'0','Ya'=>'1']; 
    echo radio_keyval('selnyeri',$NYERI,$array_item,'required');
    ?></td>
    <td valign="top"><?php
       
            echo '<img src="'.UPLOAD_URL.'images/asesmen/wong-baker-faces-scale.png" class="img-fluid text-center">';
      
        ?>
      
        <div id="adanyeri">
			
        			<p class="text-bold pt-2">Untuk usia < 3 tahun dengan FLACC</p>
<table width="100%" class="table table-bordered table-hover table-striped">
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
       						echo radio_keyval_simple_skoring('selflacc_1',$FLACC_WAJAH,$array_item,'');
					?></td>
      <td><span id="skor_flacc_1"><?=$FLACC_WAJAH?></span></td>
    </tr>
    <tr>
      <td>2</td>
      <td>Legs (Kaki)</td>
      <td><?php $array_item=['Normal / Santai'=>'0','Cemas, gelisah, tegang'=>'1','Menendang, menarik kaki'=>'2']; 
       						echo radio_keyval_simple_skoring('selflacc_2',$FLACC_KAKI,$array_item,'');
					?></td>
      <td><span id="skor_flacc_2"><?=$FLACC_KAKI?></td>
    </tr>
    <tr>
      <td>3</td>
      <td>Activity (Aktifitas)</td>
      <td><?php $array_item=['Berbaring tenang, posisi normal, bergerak mudah'=>'0','Menggeliat, tegang'=>'1','Melengkung, kaku, menyentak'=>'2']; 
       						echo radio_keyval_simple_skoring('selflacc_3',$FLACC_AKTIFITAS,$array_item,'');
					?></td>
      <td><span id="skor_flacc_3"><?=$FLACC_AKTIFITAS?></td>
    </tr>
    <tr>
      <td>4</td>
      <td>Cry (tangis)</td>
      <td><?php $array_item=['Tidak ada teriakan, tenang'=>'0','Mengerang, merintih, mengeluh'=>'1','Menangis terus, terisak, mengeluh terus-terusan'=>'2']; 
       						echo radio_keyval_simple_skoring('selflacc_4',$FLACC_MENANGIS,$array_item,'');
					?></td>
      <td><span id="skor_flacc_4"><?=$FLACC_MENANGIS?></td>
    </tr>
    <tr>
      <td>5</td>
      <td>Consolabilty</td>
      <td><?php $array_item=['Puas, tenang, santai'=>'0','Sesekali dihibur, dialihkan, diyakinkan dengan sentuhan'=>'1','Sulit untuk dihibur dan dibuat nyaman'=>'2']; 
       						echo radio_keyval_simple_skoring('selflacc_5',$FLACC_BERSUARA,$array_item,'');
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
      </div></td>
  </tr>
</table>
<script>
  	 /* s: skoring FLACC */

     $('input#selflacc_1,input#selflacc_2,input#selflacc_3,input#selflacc_4,input#selflacc_5').change(function(event){
 	event.preventDefault();
	<?php 
	for ($i=1;$i<=5;$i++) :  
	
 	echo 'var flacc'.$i.' = $(\'input#selflacc_'.$i.':checked\').attr(\'data-skor\');'; 
		echo  '$(\'span#skor_flacc_'.$i.'\').text(flacc'.$i.');';
	 endfor; 
	 ?>
	
	 var total_flacc = getNum(parseInt(flacc1))+getNum(parseInt(flacc2))+getNum(parseInt(flacc3))+getNum(parseInt(flacc4))+getNum(parseInt(flacc5));
	 if (total_flacc==0) { 
	  var hasil_flacc ='Tidak Nyeri';
	 } else if (total_flacc>=1 && total_flacc<=3) { 
	  var hasil_flacc ='Nyeri Ringan';
	 } else if (total_flacc>=4 && total_flacc<=6) { 
	  var hasil_flacc ='Nyeri Sedang';
	 } else if (total_flacc>=7 && total_flacc<=9) { 
	  var hasil_flacc ='Nyeri Berat';
	 } else if (total_flacc==10) { 
	  var hasil_flacc ='Nyeri Sangat Berat';
	 } else {
	   var hasil_flacc='';
	 }
	 $('span#flacc_kesimpulan').text(hasil_flacc);	
	 $('#total_skor_flacc').text(total_flacc);	
	 $('input#txtskor_flacc').val(total_flacc);	
	 
	});
 /* e: skoring FLACC */


</script>
