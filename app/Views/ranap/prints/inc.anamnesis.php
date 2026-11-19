<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
        <td colspan="2"><strong>Anamnesis</strong></td>
    </tr>
    <tr>
			<td>Informasi di dapat dari</td>
			<td><div class="row">
			       <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
			       	<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" value="1" name="selauto_anamnesis" <? if($AUTO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
					Auto Anamnesis</label>
			       </div>
					
				<div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
					<label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple" value="1" name="selhetero_anamnesis" <? if($HETERO_ANAMNESIS==1) echo'checked="checked"';  else echo''; ?>>
					Hetero Anamnesis dari</label> 
				
					:<?=$HETERO_ANAMNESIS_DARI?>
				</div>
				<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">	
					<label class="font-weight-normal">Hubungan :</label> : <?=$HETERO_ANAMNESIS_HUBUNGAN?>
				</div>
				</div>
		  </td>
		</tr>
	
  <tr>
        <td width="20%">Keluhan Utama</td>
        <td width="80%"><?php
        echo $ANAMNESIS;
        ?>
       </td>
    </tr>
    <tr>
        <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
        <td><?php
        echo $RIWAYAT_PENYAKIT;
        ?></td>
    </tr>
    <tr>
        <td width="20%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )</td>
        <td><?php
        echo $RIWAYAT_PENGOBATAN;
        ?></td>
    </tr>
	 <tr>
        <td width="20%">Apakah pasien termasuk korban kekerasan atau kesewenangan?</td>
        <td><?php 
        $array_item=['Tidak'=>'0','Ya'=>'1']; 
        echo str_replace(['0','1'],['Tidak','Ya'],$KORBAN_KEKERASAN);
        if ($KORBAN_KEKERASAN=='1') {
            echo '<strong> ( Jika Ya, lanjutkan asesmen korban kekerasan RM-140)</strong>';
        }
       ?>
		
		 </td>
  </tr>
		<tr>
        <td width="20%">Apakah Pernah Rawat Inap?</td>
        <td><?php 
        echo strpos($PERNAH_RANAP, '1|') === 0 ? 'Ya,  Kapan dan Sebutkan Diagnosa : ' . substr($PERNAH_RANAP, 2) : 'Tidak';
        // echo str_replace(['0','1|'],['Tidak','Ya, Kapan dan Sebutkan Diagnosa : '],$PERNAH_RANAP);
         ?></td>
    </tr>
		<tr>
        <td width="20%">Riwayat Operasi</td>
        <td><?php 
          echo strpos($RIWAYAT_OPERASI, '1|') === 0 ? 'Ya, Kapan dan Sebutkan Jenis Operasi : ' . substr($RIWAYAT_OPERASI, 2) : 'Tidak';
        //echo str_replace(['0','1|'],['Tidak','Ya, Kapan dan Sebutkan Jenis Operasi : '],$RIWAYAT_OPERASI);
       ?></td>
    </tr>
    <tr>
        <td width="20%">Riwayat Alergi</td>
        <td><?php 
      echo strpos($RIWAYAT_ALERGI, '1|') === 0 ? 'Ya,Bahan Alergen : ' . substr($RIWAYAT_ALERGI, 2) : 'Tidak';
      	//echo str_replace(['0','1|'],['Tidak','Ya, Bahan Alergen : '],$RIWAYAT_ALERGI);
        ?></td>
    </tr>
</table>