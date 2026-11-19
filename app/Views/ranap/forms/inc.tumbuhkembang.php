<table width="100%" class="table table-bordered table-hover">
    <tr class="bg-teal">
      <td colspan="4"><strong>Riwayat Kelahiran dan Tumbuh Kembang</strong></td>
    </tr>
    <tr>
      <td width="15%">Prenatal</td>
      <td width="35%"><?php
			 $array_item=['1'=>'Normal','0'=>'Tidak Normal, Jelaskan']; 
       echo radio_with_text('tumbuh1',$TUMBUHKEMBANG_1,$array_item,'required');
				?></td>
      <td width="15%">Natal</td>
      <td width="35%"><?php
				$array_item =['Spontan'=>'1','Sectio Caeseria'=>'2'];
				echo radio_keyval('seltumbuh2',$TUMBUHKEMBANG_2,$array_item,'required');
				?></td>
    </tr>
    <tr>
      <td>Berat Badan Lahir</td>
      <td><?=text_simple_size('txttumbuh3',$TUMBUHKEMBANG_3,'5','required','20')?> gr</td>
      <td>Panjang Badan Lahir</td>
      <td><?=text_simple_size('txttumbuh4',$TUMBUHKEMBANG_4,'5','required','20')?> cm</td>
    </tr>
    <tr>
      <td>Menangis saat Lahir</td>
      <td><?php
				echo radio_ya_tidak('seltumbuh5',$TUMBUHKEMBANG_5,1);
				?></td>
      <td>Post Natal</td>
      <td><?php 
        $array_item=['Tidak ada kelainan'=>'1','Gangguan nafas'=>'2','Kejang'=>'3','Demam'=>'4','Ikterik'=>'5']; 
        echo checkbox_lain('seltumbuh6',$TUMBUHKEMBANG_6,$array_item,'255','required','30')
       ?></td>
    </tr>
	 <tr>
      <td>Minum ASI</td>
      <td><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya, Sampai usia']; 
        echo radio_with_text('tumbuh7',$TUMBUHKEMBANG_7,$array_item,'required'); ?> bln/th</td>
      <td>Minum PASI</td>
      <td><?php 
         $array_item=['0'=>'Tidak','1'=>'Ya, Mulai usia']; 
        echo radio_with_text('tumbuh8',$TUMBUHKEMBANG_8,$array_item,'required'); ?> bln/th</td>
  </tr>
	 	 <tr>
      <td>Tengkurap</td>
      <td><?=text_simple_size('txttumbuh9',$TUMBUHKEMBANG_9,'5','','20')?> bln/th</td>
      <td>Duduk</td>
      <td><?=text_simple_size('txttumbuh10',$TUMBUHKEMBANG_10,'5','','20')?> bln/th</td>
  </tr>
<tr>
      <td>Merangkak</td>
      <td><?=text_simple_size('txttumbuh11',$TUMBUHKEMBANG_11,'5','','20')?> bln/th</td>
      <td>Berdiri</td>
      <td><?=text_simple_size('txttumbuh12',$TUMBUHKEMBANG_12,'5','','20')?> bln/th</td>
</tr>
	<tr>
      <td>Jalan</td>
      <td><?=text_simple_size('txttumbuh13',$TUMBUHKEMBANG_13,'5','','20')?> bln/th</td>
      <td></td>
      <td>
				
			</td>
</tr>
	
  
</table>
<table class="table table-bordered table-hover" width="100%">
    <tr>
    <td valign="top" width="20%">Riwayat Imunisasi</td>
      <td valign="top">	<?php $array_item = ['DPT I'=>'1','DPT II'=>'2','DPT III'=>'3','BCG'=>'4','MMR'=>'5','HIB'=>'6','Influenza'=>'7','Thypus'=>'8','Varicella'=>'9','Polio I'=>'10','Polio II'=>'11','Polio III'=>'12','Campak'=>'13','Hepatitis I'=>'14','Hepatitis II'=>'15','Hepatitis III'=>'16'];
				echo checkbox_lain('seltumbuh14',$TUMBUHKEMBANG_14,$array_item,'150','','30');
			?></td>
  </tr>
		 <tr>
    <td valign="top" width="20%">Vaksin Ulang</td>
    <td valign="top"><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('tumbuh15',$TUMBUHKEMBANG_15,$array_item,''); ?></td>
  </tr>
    </table>