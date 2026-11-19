<?php include (APPPATH."Views/rajal/forms/inc.header_asperawat.php"); ?>
<table class="table table-bordered table-hover" width="100%">
<tr>
			<td width="15%">DPJP</td>
			<td width="35%">
			   
				<div class="col-10">	
				 <?php echo $this->simrs->get_alldokter($DPJP); ?>
				</div>
		  </td>
 
      <td width="15%">Kemo & Siklus Ke</td>
			<td width="35%">
			
				 <?php echo text_('txtsikluskemo',$SIKLUS_KEMOTERAPI,'200','required','[Kemo & Siklus Ke]')?>
			
		  </td>
     
		</tr>
	
    <tr>
    <td width="15%">Hasil Pemeriksaan penunjang lain yang mendukung diagnosa medis</td>
        <td width="35%"><?php
					$array_item =['PA'=>'1','Imunohistokimia'=>'2','Laboratorium'=>'3','Radiologi'=>'4'];
        echo  checkbox_('selpenunjang_pendukung',$PENUNJANG_PENDUKUNG,$array_item,'required');
        ?>
       </td>
       <td width="15%">Riwayat Operasi</td>
        <td><?php
         $array_item=['0'=>'Tidak','1'=>'Ya, Kapan & Jenis Operasi']; 
        echo radio_with_text('riwayat_operasi',$RIWAYAT_OPERASI,$array_item,'required'); 
        ?></td>
      
    </tr>
  
    <tr>
    <td width="15%">Luka Operasi</td>
        <td><?php
        $array_item=['0'=>'Tidak','1'=>'Ada, Kondisi']; 
        echo radio_with_text('lukaoperasi',$LUKA_OPERASI,$array_item,'required'); 
        ?></td>
          <td width="15%">Riwayat Radioterapi</td>
        <td><?php
        $array_item=['0'=>'Tidak','1'=>'Ya, Kapan & Jenis']; 
        echo radio_with_text('riwayat_radioterapi',$RIWAYAT_RADIOTERAPI,$array_item,'required'); 
        ?></td>
       
    </tr>
  
	 <tr>
      <td width="15%">Riwayat Kemoterapi</td>
      <td><?php
      $array_item=['0'=>'Tidak','1'=>'Ya, Kapan & Jenis']; 
      echo radio_with_text('riwayat_kemoterapi',$RIWAYAT_KEMOTERAPI,$array_item,'required'); 
      ?></td>
      <td width="15%">Reaksi Kemoterapi / Radioterapi sebelumnya</td>
      <td><?php 
      $array_item=['0'=>'Tidak','1'=>'Ada, Sebutkan']; 
      echo radio_with_text('reaksi_kemoterapi',$REAKSI_KEMOTERAPI,$array_item,'required'); ?>
      </td>
    </tr>
    <tr>
    <td>Saat ini Menstruasi</td>
    <td>
		 <?php 
				$array_item = ['Tidak'=>'0','Ya'=>'1'];
				echo radio_keyval_simple('selmenstruasi',$MENSTRUASI,$array_item,''); 
			?>		
			</td>
      <td>&nbsp;</td>
    </tr>
</table>

  <table class="table table-bordered table-hover" width="100%">
   
		<tr>
      <td width="20%">Saat ini Menstruasi</td>
      <td width="80%">
		 <?php 
				$array_item = ['Tidak'=>'0','Ya'=>'1'];
				echo radio_keyval_simple('selmenstruasi',$MENSTRUASI,$array_item,''); 
			?>		
			</td>
    </tr>
    </table>
    <?php if ($rpx[0]['JENISKELAMIN']=='P') : include (APPPATH."Views/rajal/forms/inc.status_kehamilan.php");  endif; ?>

  <?php include (APPPATH."Views/rajal/forms/inc.ttv.php"); ?>
   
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
    <td valign="top">
        <?php
        if ($umur_th_only < 14) {
            echo '<img src="'.UPLOAD_URL.'images/asesmen/wong-baker-faces-scale.png" class="img-fluid text-center">';
        } else {
            echo '<img src="'.UPLOAD_URL.'images/asesmen/Skala-Nyeri-FIX.jpg" class="img-fluid text-center">';
        }
        ?>
        <div id="adanyeri">
        <table class="table table-bordered table-hover" id="tblnyeri" width="100%">
					<tr>
                <td width="15%">Skor Nyeri</td>
                <td width="35%"><?php
     echo '<select name="selskor_nyeri" id="selskor_nyeri">';
      echo '<option value="">--Pilih Skor--</option>';
     for  ($i=1;$i<=10;$i++) :
			$sel = ($i==$SKOR_NYERI)?' selected':'';
      echo '<option value="'.$i.'"'.$sel.'>'.$i.'</option>';
     endfor;
     echo '</select> &nbsp; &nbsp;';
   
    ?></td>
                <td width="15%">Skala Nyeri</td>
                <td width="35%"><?php  
								$_arr_p1 =array('Ringan','Sedang','Berat');
   							echo radio_simple('selskala_nyeri',$SKALA_NYERI,$_arr_p1,'');
     ?></td>
            </tr>
            <tr>
                <td width="15%">Frekuensi Nyeri</td>
                <td width="35%"><?php
     $array_item=['Jarang'=>'1','Hilang timbul'=>'2','Terus Menerus'=>'3']; 
    echo radio_keyval('selfrekuensi_nyeri',$FREKUENSI_NYERI,$array_item,'');
    ?></td>
                <td width="15%">Lama Nyeri</td>
                <td width="35%"><?php echo text_('txtlama_nyeri',$LAMA_NYERI,'10','','[Lama Nyeri]'); ?></td>
            </tr>
            <tr>
                <td width="15%">Menjalar</td>
                <td width="35%"><?php $array_item=['0'=>'Tidak','1'=>'Ya, ke']; 
        echo radio_with_text('menjalar_nyeri',$MENJALAR_NYERI,$array_item,''); ?></td>
                <td width="15%">Kualitas Nyeri</td>
                <td width="35%"><?php
     $array_item=['Tumpul'=>'1','Tajam'=>'2','Panas/terbakar Faktor'=>'3']; 
    echo radio_keyval('selkualitas_nyeri',$KUALITAS_NYERI,$array_item,'');
    ?></td>
            </tr>
            <tr>
                <td width="15%">Pemicu</td>
                <td width="35%"><?php echo text_('txtpemicu_nyeri',$PEMICU_NYERI,'100','','[Pemicu/yang memperberat]'); ?></td>
                <td width="15%">Faktor pengurang / penghilang nyeri</td>
                <td width="35%"><?php echo text_('txtfaktor_nyeri',$FAKTOR_NYERI,'100','','[Faktor pengurang / penghilang nyeri]'); ?></td>
            </tr>
            <tr>
                <td width="15%">Lokasi Nyeri</td>
                <td width="35%"><?php echo text_('txtlokasi_nyeri',$LOKASI_NYERI,'100','','[Lokasi Nyeri]'); ?></td>
                <td width="15%"></td>
                <td width="35%"></td>
            </tr>
        </table>
       </div>
		</td>
  </tr>
    </table>
		<table class="table table-bordered" width="100%">
			<tr>
			 <td><strong>Karnofsky Score</strong>
		   <?php 
			$array_item=['Normal, tidak ada keluhan'=>'100','Dapat mengerjakan aktivitas normal, mempunyai keluhan minor atau tanda dari suatu penyakit'=>'90','Dapat melakukan aktivitas normal dengan usaha'=>'80','Dapat melayani diri sendiri, tidak dapat melakukan aktvitas normal atau kerja aktif'=>'70','Membutuhkan bantuan sesekali, tetapi mampu merawat sebagian besar kebutuhan pribadi'=>'60','Lebih sering membutuhkan bantuan dan perlu perawatan'=>'50','Membutuhkan bantuan khusus, cacat'=>'40','Membutuhkan perawatan di RS tetapi tidak ada ancaman kematian'=>'30','Sakit berat, memerlukan perawatan RS, memerlukan bantuan terapi aktif'=>'20','Terancam kematian'=>'10','Mati'=>'0'];  
			
			?>
			
				<table width="100%" class="table table-bordered table-hover">
					<tbody>
						<tr>
							<td width="90%">Deskripsi</td>
							<td width="10%">Skala (%)</td>
						</tr>
						<?php
						$i=1;
						 $_arr = explode('#',$KARNOFSKY_DESKRIPSI);
						foreach ($array_item as $key => $val_) :
						
		        $sel = (in_array( $val_,$_arr,true))?' checked':'';
						$skala = (in_array($val_,$_arr,true)) ?$val_:''; 
							
						?>
						<tr>
							<td><?php 
			echo '<label class="checkbox-inline font-weight-normal"> <input type="checkbox" name="selkarnofsky[]" id="selkarnofsky_'.$i.'" data-skor="'.$val_.'" class="selkarnofsky required simple" value="'.$val_.'" '.$sel.'> '.$key.' ('.$val_.')</label>  &nbsp; ';
								?>
								</td>
							<td><span id="karnofsky_skala_<?=$i?>"> <?=$skala?>
						  </span></td>
						</tr>
						<?php $i++; endforeach;	?>	
						<tr>
							<td>Total</td>
							<td><span id="karnofsky_skor"><?=$KARNOFSKY_SKOR?></span>
							<?=hidden_('txtkarnofsky_skor',$KARNOFSKY_SKOR)?>
							</td>
						</tr>
						<tr>
							<td>Kesimpulan : <strong><span id="karnofsky_kesimpulan" class="text-info">
								<?php if ($KARNOFSKY_SKOR >'60') echo 'Dapat dilakukan Tindakan Kuratif'; else echo 'Perbaikan Kondisi'; ?></span></strong></td>
							<td></td>
						</tr>
					</tbody>
				</table>
			 </td>
			</tr>
		</table>	
    <table class="table table-bordered table-hover" width="100%">
    <tr>
        <td colspan="2" class="bg-teal">Asesmen Fungsional & Risiko Jatuh</td>
    </tr>
    <tr>
        <td width="20%"><strong>Asesmen Fungsional</strong></td>
        <td> Ketergantungan  &nbsp;&nbsp;&nbsp; <?php
        $array_item =['Mandiri','Partial','Total'];
        echo radio_('selketergantungan',$KETERGANTUNGAN,$array_item,'required');
        ?></td>
    </tr>
    <tr>
     
        <td colspan="2"><strong>Asesmen Risiko Jatuh (get up and go test)</strong>
<table class="table table-bordered" width="100%">
        <tr>
                <td width="80%">Parameter</td>
              <td width="20%"></td>
                
            </tr>
            <tr>
                <td>a. Cara berjalan pasien tidak seimbang/sempoyongan/limbung/menggunakan alat bantu</td>
                <td><?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
									$sel = get_skor($RESIKO_JATUH_1);
       						echo radio_keyval_simple_skoring('selresiko_jatuh_1',$RESIKO_JATUH_1,$array_item,'required');
									?></td>
                
            </tr>
					  <tr>
                <td>b. Menompang saat akan duduk (memegang pinggiran kursi/tempat tidur/ benda lain saat akan duduk )</td>
                <td><?php $array_item=['Ya'=>'1','Tidak'=>'0']; 
        	echo radio_keyval_simple_skoring('selresiko_jatuh_2',$RESIKO_JATUH_2,$array_item,'required'); ?></td>
                
            </tr>
					<tr>
                <td>Kesimpulan</td>
                <td><strong class="text-sm text-info"><div id="resiko_jatuh_skor">
    <?php
	if ($RESIKO_JATUH_SKOR==1) {
		 echo 'Risiko Rendah';	
	  
	} else  if ($RESIKO_JATUH_SKOR==2) {
	   
		 echo 'Risiko Tinggi';	
	}  else if ($RESIKO_JATUH_SKOR==0 && $RESIKO_JATUH_SKOR!='') {
	  echo 'Tidak Berisiko';	
	}  
	?>
    </div></strong>
    <?=hidden_('txtresiko_jatuh_skor',$RESIKO_JATUH_SKOR)?></td>
                
          </tr>
        </table>

        </td>
    </tr>
		<?php include (APPPATH."Views/rajal/forms/inc.perawat_penunjang_new.php"); ?>
<table width="100%" class="table table-bordered table-hover">
  <tbody>
		<tr>
      <td class="bg-teal" colspan="2">Persiapan Pemberian Obat Kemoterapi</td>
		</tr>	
    <tr>
      <td width="20%">Tanggal pemberian obat kemoterapi</td>
      <td width="80%"><div class="col-4">
		 <?php 
      if ($TGL_OBAT_KEMOTERAPI=='' OR $TGL_OBAT_KEMOTERAPI=='01-01-1970') {
        $TGL_OBAT_KEMOTERAPI='';
         } else {
        $TGL_OBAT_KEMOTERAPI=$TGL_OBAT_KEMOTERAPI;
         }
       	echo text_date('txttgl_pemberian_obat',$TGL_OBAT_KEMOTERAPI,'20',$addclass='','[Tgl Pemberian Obat]')
			?>	</div>	
			</td>
    </tr>
		 <tr>
      <td width="20%">Jenis Obat</td>
      <td width="80%">
		 <?php 
				echo text_('txtjenis_obat',$JENIS_OBAT,'100','','[Jenis Obat]')
			?>		
			</td>
    </tr>
		 <tr>
      <td width="20%">Pemasangan Alat</td>
      <td width="80%">
		 <?php 
				$array_item = ['IV Kateter'=>'1','Urin Kateter'=>'2'];
				echo checkbox_lain('selpemasangan_alat',$PEMASANGAN_ALAT,$array_item,'150','','30'); 
			?>		
			</td>
    </tr>
		<tr>
      <td width="20%">Protokol Kemoterapi</td>
      <td width="80%">
		 <?php 
				$array_item = ['Tidak'=>'0','Ada'=>'1'];
				echo radio_keyval_simple('selprotokol_kemoterapi',$PROTOKOL_KEMOTERAPI,$array_item,'required'); 
			?>		
			</td>
    </tr>
   	<tr>
			  <td>Tanggal Kontrol</td>
			<td>
			<div class="col-4"><?=text_date('txttgl_kontrol', @$TGL_KONTROL, '20', '', '[Tgl Kontrol]')?></div>
			</td>
		</tr>
  </tbody>
</table>
