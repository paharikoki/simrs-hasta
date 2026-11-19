<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr>
      <td colspan="4"><strong>Psiko, Sosio, Sipiritual, Nilai Budaya, Ekonomi dan Keyakinan</strong></td>
    </tr>
    <tr>
      <td colspan="4"><strong>Masalah Psikologis</strong></td>
    </tr>
    <tr>
      <td width="15%">Orientasi</td>
      <td width="35%"><?php
				$array_item = ['Normal'=>'1','Disoerintasi tempat'=>'2','Disoerintasi waktu'=>'3','Disoerintasi orang'=>'4','Tidak ada respon'=>'5'];
				echo extract_checkbox_val($MASALAH_PSIKOLOGIS_1,$array_item);
   
				?></td>
      <td width="15%">Tahap sakit terminal (kondisi menjelang ajal)</td>
      <td width="35%">
      <?php
       echo str_replace(['0','1'],['Tidak','Ya'],$MASALAH_PSIKOLOGIS_2);
       if ($MASALAH_PSIKOLOGIS_2=='1') {
           echo ' <strong>(Lanjutkan ke asesmen pasien terminal RM-95)</strong>';
       }
      ?>
      </td>
    </tr>
    <tr>
      <td>Status Mental</td>
      <td><?php
				$array_item = ['Kooperatif'=>'1','Menarik diri'=>'2','Menyerang/berontak'=>'3','Gelisah'=>'4','Tidak ada respon'=>'5','Risiko bunuh diri'=>'6'];
		    echo extract_checkbox_val($MASALAH_PSIKOLOGIS_3,$array_item);
				if ($MASALAH_PSIKOLOGIS_3!='') echo'  <strong>( lanjutkan ke asesmen gangguan emosional RM-139)</strong>';
       ?> 
      </td>
      <td>Ekspresi terhadap sakit</td>
      <td><?php
				$array_item = ['Tenang'=>'1','Sedih'=>'2','Mudah Panik'=>'3','Menarik Diri'=>'4'];
        echo extract_checkbox_val($MASALAH_PSIKOLOGIS_4,$array_item);
			
				?>	</td>
    </tr>
    <tr>
      <td>Kognitif</td>
      <td><?php
				echo str_replace(['0','1'],['Tidak memahami','Mudah memahami'],$MASALAH_PSIKOLOGIS_5);
				?></td>
      <td>Koping Keluarga / Orang Terdekat</td>
      <td><?php
			  echo str_replace(['0','1'],['Tidak mendukung','mendukung'],$MASALAH_PSIKOLOGIS_5);
				?></td>
    </tr>
    <tr>
      <td>Halusinasi</td>
      <td><?php
			  echo str_replace(['0','1|'],['Tidak','Ya, Jenis : '],$MASALAH_PSIKOLOGIS_7);
			  ?> </td>
      <td>Lain-lain</td>
      <td><?=$MASALAH_PSIKOLOGIS_8?></td>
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
      <td width="15%">Tinggal Bersama</td>
      <td width="35%"><?=$MASALAH_SOSIAL_2?></td>
    </tr>
    <tr>
      <td>Mengikuti Kegiatan di masyarakat</td>
      <td><?=yesno($MASALAH_SOSIAL_3)?></td>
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
        echo extract_radio_single_1($MASALAH_SPIRITUAL_1, $array_item) ;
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