<table width="100%" class="table table-bordered table-hover">
    <tr class="bg-teal">
      <td colspan="4">Psiko, Sosio, Sipiritual, Nilai Budaya, Ekonomi dan Keyakinan (Pengkajian kepada keluarga atau orang tua)</td>
    </tr>
    <tr>
      <td colspan="4"><strong>Masalah Psikologis</strong></td>
    </tr>
    <tr>
      <td width="15%">Sikap / perilaku</td>
      <td width="35%"><?php
				$array_item = ['Normal'=>'1','Disoerintasi tempat'=>'2','Disoerintasi waktu'=>'3','Disoerintasi orang'=>'4','Tidak ada respon'=>'5'];
				echo checkbox_('selpsi1',$MASALAH_PSIKOLOGIS_1,$array_item,'');
				?></td>
     <td>Pola mengatasi masalah</td>
      <td><?php
				$array_item = ['Tenang'=>'1','Sedih'=>'2','Mudah Panik'=>'3','Menarik Diri'=>'4'];
				echo checkbox_('selpsi4',$MASALAH_PSIKOLOGIS_4,$array_item,'');
			
				?>	</td>
    </tr>
   
    <tr>
      <td>Kognitif</td>
      <td><?php
				$array_item =['Mudah memahami'=>'1','Tidak memahami'=>'0'];
				echo radio_keyval('selpsi5',$MASALAH_PSIKOLOGIS_5,$array_item,'');
				?></td>
      <td>Koping Keluarga / Orang Terdekat</td>
      <td><?php
				$array_item =['Mendukung'=>'1','Tidak mendukung'=>'0'];
				echo radio_keyval('selpsi6',$MASALAH_PSIKOLOGIS_6,$array_item,'');
				?></td>
    </tr>
    <tr>
      <td>Lain-lain</td>
      <td><?=text_('txtpsi8',$MASALAH_PSIKOLOGIS_8,'100','','Lain-lain')?></td>
      <td></td>
      <td></td>
    </tr>
</table>
<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Sosial</strong></td>
    </tr>
    <tr>
      <td width="15%">Daerah Tinggal</td>
      <td width="35%"><?php
				$array_item = ['Perkotaan'=>'1','Pedesaan'=>'2','Perumahan'=>'3'];
				echo checkbox_('selmasalah_sosial1',$MASALAH_SOSIAL_1,$array_item,'');
			
				?>	</td>
      <td width="15%">Status di keluarga anak ke</td>
      <td width="35%"><?php
				$_arr2 = explode ('|',$MASALAH_SOSIAL_2);
      echo text_simple_size('txtmasalah_sosial2',@$_arr2[0],'100','required','20').'<br>';
      $array_item = ['Anak Kandung'=>'1','Anak Angkat'=>'2','Anak Tiri'=>'3'];
      echo radio_keyval('selmasalah_sosial2',@$_arr2[1],$array_item,'');   
      ?>
    </td>
    </tr>
    <tr>
      <td>Hobi</td>
      <td><?=text_('txtmasalah_sosial3',$MASALAH_SOSIAL_3,'100','','[Hobi]');?></td>
      <td>Lain-lain</td>
      <td><?=text_('txtmasalah_sosial4',$MASALAH_SOSIAL_4,'100','','Lain-lain')?></td>
    </tr>
</table>
<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Spiritual</strong></td>
  </tr>
    <tr>
      <td width="15%">Agama</td>
      <td width="35%"><?php
				$array_item = agama();
				echo radio_keyval_simple('selmasalah_spiritual1',$MASALAH_SPIRITUAL_1,$array_item,'');
				?></td>
      <td width="15%">Persepsi pasien terhadap kondisinya saat ini</td>
      <td width="35%"><?php
				$array_item =['0'=>'Tidak Menerima','1'=>'Menerima','2'=>'Lain-lain'];
			  echo radio_with_text('masalah_spiritual2',$MASALAH_SPIRITUAL_2,$array_item,''); ?></td>
    </tr>
    <tr>
      <td>Kebutuhan pelayanan rohani</td>
      <td><?=radio_ya_tidak_1('selmasalah_spiritual3',$MASALAH_SPIRITUAL_3,'')?></td>
      <td>Harapan pasien terhadap perawatan dan pengobatan</td>
      <td><?=text_('txtmasalah_spiritual4',$MASALAH_SPIRITUAL_4,'100',$addclass='','[Harapan pasien terhadap perawatan dan pengobatan]')?></td>
    </tr>
	 <tr>
      <td>Lain-lain</td>
     <td><?=text_('txtmasalah_spiritual5',$MASALAH_SPIRITUAL_5,'100','','Lain-lain')?></td>
      <td></td>
      <td>&nbsp;</td>
  </tr>
</table>
<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Ekonomi</strong></td>
    </tr>
    <tr>
      <td width="15%">Pekerjaan</td>
      <td width="35%"><?php
	$array_item= ['Petani'=>'1','PNS/ASN'=>'2','TNI/POLRI'=>'3','Pegawai Swasta'=>'4','Wiraswasta'=>'5','Buruh'=>'6','Pensiunan'=>'7','Tidak/Belum Bekerja'=>'8'];
		echo checkbox_lain('selmasalah_ekonomi1',$MASALAH_EKONOMI_1,$array_item,'100','','30');
				?>
			</td>
      <td width="15%">Pasien dan keluarga paham dan mampu terhadap administrasi pembayaran</td>
      <td width="35%"><?=radio_ya_tidak_1('selmasalah_ekonomi2',$MASALAH_EKONOMI_2,'')?></td>
    </tr>
  
</table>
<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td colspan="4"><strong>Nilai Budaya</strong></td>
    </tr>
    <tr>
      <td width="15%">Hal yang bertentangan dengan nilai budaya / keyakinan</td>
      <td width="35%"><?=text_('txtbudaya1',$MASALAH_BUDAYA_1,'100','','[Hal yang bertentangan dengan nilai budaya / keyakinan]')?></td>
      <td width="15%">Lain-lain</td>
      <td width="35%"><?=text_('txtbudaya2',$MASALAH_BUDAYA_2,'100','','[Lain-lain]')?></td>
    </tr>
  
</table>