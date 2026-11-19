<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr class="bg-teal">
      <td colspan="4"><strong>Riwayat Kelahiran dan Tumbuh Kembang</strong></td>
    </tr>
    <tr>
      <td width="15%">Prenatal</td>
      <td width="35%"><?php
				echo str_replace(['1','0|'],['Normal','Tidak Normal, Jelaskan : '],$TUMBUHKEMBANG_1);
				?></td>
      <td width="15%">Natal</td>
      <td width="35%"><?php
				$array_item =['Spontan'=>'1','Sectio Caeseria'=>'2'];
				echo extract_radio_single_1($TUMBUHKEMBANG_2, $array_item);
		
				?></td>
    </tr>
    <tr>
      <td>Berat Badan Lahir</td>
      <td><?=$TUMBUHKEMBANG_3?> gr</td>
      <td>Panjang Badan Lahir</td>
      <td><?=$TUMBUHKEMBANG_4?> cm</td>
    </tr>
    <tr>
      <td>Menangis saat Lahir</td>
      <td><?php
				echo yesno($TUMBUHKEMBANG_5);
				?></td>
      <td>Post Natal</td>
      <td><?php 
        $array_item=['Tidak ada kelainan'=>'1','Gangguan nafas'=>'2','Kejang'=>'3','Demam'=>'4','Ikterik'=>'5']; 
				echo extract_checkbox_val($TUMBUHKEMBANG_6,$array_item);
       
       ?></td>
    </tr>
	 <tr>
      <td>Minum ASI</td>
      <td><?php 
       	echo str_replace(['0','1|'],['Tidak','Ya, sampai usia: '],$TUMBUHKEMBANG_7);
				 ?> bln/th</td>
      <td>Minum PASI</td>
      <td><?php 
       echo str_replace(['0','1|'],['Tidak','Ya, sampai usia: '],$TUMBUHKEMBANG_8);
       ?> bln/th</td>
  </tr>
	 	 <tr>
      <td>Tengkurap</td>
      <td><?=$TUMBUHKEMBANG_9?> bln/th</td>
      <td>Duduk</td>
      <td><?=$TUMBUHKEMBANG_10?> bln/th</td>
  </tr>
<tr>
      <td>Merangkak</td>
      <td><?=$TUMBUHKEMBANG_11?> bln/th</td>
      <td>Berdiri</td>
      <td><?=$TUMBUHKEMBANG_12?> bln/th</td>
</tr>
<tr>
      <td>Jalan</td>
      <td><?=$TUMBUHKEMBANG_13?> bln/th</td>
      <td></td>
      <td>
					
			</td>
</tr>
<tr>
      <td>Riwayat Imunisasi</td>
      <td><?php 
      $array_item = ['DPT I'=>'1','DPT II'=>'2','DPT III'=>'3','BCG'=>'4','MMR'=>'5','HIB'=>'6','Influenza'=>'7','Thypus'=>'8','Varicella'=>'9','Polio I'=>'10','Polio II'=>'11','Polio III'=>'12','Campak'=>'13','Hepatitis I'=>'14','Hepatitis II'=>'15','Hepatitis III'=>'16'];
      echo extract_checkbox_val($TUMBUHKEMBANG_14,$array_item); ?> </td>
      <td>Vaksin Ulang</td>
      <td>
					<?=extract_radio_val($TUMBUHKEMBANG_15,'')?> 
			</td>
</tr>
	
  
</table>