<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr class="bold">
      <td colspan="4">Psiko, Sosio, Sipiritual, Nilai Budaya, Ekonomi dan Keyakinan (Pengkajian kepada keluarga atau orang tua)</td>
    </tr>
    <tr>
      <td colspan="4"><strong>Masalah Psikologis</strong></td>
    </tr>
    <tr>
      <td width="15%">Sikap / perilaku</td>
      <td width="35%"><?php
				$array_item = ['Normal'=>'1','Disoerintasi tempat'=>'2','Disoerintasi waktu'=>'3','Disoerintasi orang'=>'4','Tidak ada respon'=>'5'];
				echo extract_checkbox_val($MASALAH_PSIKOLOGIS_1,$array_item);
				?></td>
     <td width="15%">Pola mengatasi masalah</td>
      <td><?php
				$array_item = ['Tenang'=>'1','Sedih'=>'2','Mudah Panik'=>'3','Menarik Diri'=>'4'];
				echo extract_checkbox_val($MASALAH_PSIKOLOGIS_4,$array_item);
				?>	</td>
    </tr>
   
    <tr>
      <td>Kognitif</td>
      <td><?php
				$array_item =['Mudah memahami'=>'1','Tidak memahami'=>'0'];
				echo  extract_radio_single_1($MASALAH_PSIKOLOGIS_5, $array_item);
				?></td>
      <td>Koping Keluarga / Orang Terdekat</td>
      <td><?php
				$array_item =['Mendukung'=>'1','Tidak mendukung'=>'0'];
					echo  extract_radio_single_1($MASALAH_PSIKOLOGIS_6, $array_item);
				
				?></td>
    </tr>
    <tr>
      <td>Lain-lain</td>
      <td><?=$MASALAH_PSIKOLOGIS_8?></td>
      <td></td>
      <td></td>
    </tr>
</table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Sosial</strong></td>
    </tr>
    <tr>
      <td width="15%">Daerah Tinggal</td>
      <td width="35%"><?php
				$array_item = ['Perkotaan'=>'1','Pedesaan'=>'2','Perumahan'=>'3'];
				echo extract_checkbox_val($MASALAH_SOSIAL_1,$array_item);
				?>	</td>
      <td width="15%">Status di keluarga anak ke</td>
      <td width="35%"><?php
				$_arr2 = explode('|',$MASALAH_SOSIAL_2); 
      echo @$_arr2[0].'<br>';
      $array_item = ['Anak Kandung'=>'1','Anak Angkat'=>'2','Anak Tiri'=>'3'];
			echo extract_radio_single_1(@$_arr2[1],$array_item);
      ?>
    </td>
    </tr>
    <tr>
      <td>Hobi</td>
      <td><?=$MASALAH_SOSIAL_3?></td>
      <td>Lain-lain</td>
      <td><?=$MASALAH_SOSIAL_4?></td>
    </tr>
</table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Spiritual</strong></td>
  </tr>
    <tr>
      <td width="15%">Agama</td>
      <td width="35%"><?php
				$array_item = agama();
					echo  extract_radio_single_1($MASALAH_SPIRITUAL_1, $array_item);

				?></td>
      <td width="15%">Persepsi pasien terhadap kondisinya saat ini</td>
      <td width="35%"><?php
       echo str_replace(['0','1','2|'],['Tidak Menerima','Menerima','Lain-lain : '],$MASALAH_SPIRITUAL_2);
			 ?></td>
    </tr>
    <tr>
      <td>Kebutuhan pelayanan rohani</td>
      <td><?=yesno($MASALAH_SPIRITUAL_3)?></td>
      <td>Harapan pasien terhadap perawatan dan pengobatan</td>
      <td><?=$MASALAH_SPIRITUAL_4?></td>
    </tr>
	 <tr>
      <td>Lain-lain</td>
     <td><?=$MASALAH_SPIRITUAL_5?></td>
      <td></td>
      <td>&nbsp;</td>
  </tr>
</table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Ekonomi</strong></td>
    </tr>
    <tr>
      <td width="15%">Pekerjaan</td>
      <td width="35%"><?php
	$array_item= ['Petani'=>'1','PNS/ASN'=>'2','TNI/POLRI'=>'3','Pegawai Swasta'=>'4','Wiraswasta'=>'5','Buruh'=>'6','Pensiunan'=>'7','Tidak/Belum Bekerja'=>'8'];
					echo extract_checkbox_val($MASALAH_EKONOMI_1,$array_item);
	
				?>
			</td>
      <td width="15%">Pasien dan keluarga paham dan mampu terhadap administrasi pembayaran</td>
      <td width="35%"><?=yesno($MASALAH_EKONOMI_2)?></td>
    </tr>
  
</table>
<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Nilai Budaya</strong></td>
    </tr>
    <tr>
      <td width="15%">Hal yang bertentangan dengan nilai budaya / keyakinan</td>
      <td width="35%"><?=$MASALAH_BUDAYA_1?></td>
      <td width="15%">Lain-lain</td>
      <td width="35%"><?=$MASALAH_BUDAYA_2?></td>
    </tr>
  
</table>