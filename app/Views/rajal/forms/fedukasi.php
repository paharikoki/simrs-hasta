
      <table width="100%" class="table table-bordered table-hover">
        <tbody>
          <tr class="bg-teal">
            <td colspan="2">A. ASESMEN KEBUTUHAN EDUKASI</td>
          </tr>
          <tr>
            <td width="15%">Tingal Bersama</td>
            <td><?php 
							$array_item = ['Anak'=>'1','Orang Tua'=>'2','Sendiri'=>'3','Suami/Istri'=>'4'];
							echo radio_keyval('seltinggal',$TINGGAL_BERSAMA,$array_item,'required');
							?></td>
          </tr>
          <tr>
            <td width="15%">Hambatan</td>
            <td><?php echo radio_ya_tidak('selhambatan',$HAMBATAN_EDUKASI,1); ?>
						<br>
						  <div id="hambatan_ada">
      <?php
        $_arrp1 = array('Gangguan Pendengaran'=>'1','Gangguan Emosi'=>'2','Gangguan Penglihatan'=>'3','Gangguan Bicara'=>'4','Motivasi Kurang/Buruk'=>'5','Memori Hilang'=>'6','Fisik Lemah'=>'7','Alkoholik'=>'8','Secara Fisiologi tidak mampu belajar'=>'9', 'Perokok Pasif'=>'10','Perokok Aktif'=>'11');
		$_arr = explode('#',$HAMBATAN_EDUKASI_ADA);
	  foreach ($_arrp1 as $key => $val ):
	  $sel = (in_array($val,$_arr,true))?' checked':'';
	  	echo ' <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple required" value="'.$val.'" name="selhambatan_ada[]" id="selhambatan_ada" '.$sel.'> '.$key.' &nbsp; </label>';
	  endforeach;
		?>
        </div>
						</td>
          </tr>
        </tbody>
      </table>
    
      <table width="100%" class="table table-bordered table-hover">
        <tbody>
          <tr>
            <td width="15%">Edukasi diberikan kepada</td>
            <td width="35%"> <?php $_arrp1 = array('Pasien','Ayah Pasien','Ibu Pasien','Suami/Istri','Kakak','Adik','Anak Pasien','Teman','Saudara/Keluarga'); 
	  $_arr = explode('#',$EDUKASI_KEPADA);
	  foreach ($_arrp1 as $val ):
	  $sel = (in_array($val,$_arr,true))?' checked':'';
	  	echo ' <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple required" value="'.$val.'" name="seledukasi_kepada[]" id="seledukasi_kepada" '.$sel.'> 
					'.$val.' &nbsp;</label>';
	  endforeach;
	  
	  ?></td>
            <td width="15%">Kepercayaan Lainnya</td>
            <td width="35%"><?php
						
						$array_item	= ['Ada'=>'1','Tidak Ada'=>'0'];
						echo radio_keyval('selkepercayaan',$KEPERCAYAAN,$array_item,'required');
		 		
		 				?>
        	</td>
          </tr>
          <tr>
            <td>Kemampuan Bahasa</td>
            <td><?php

$_arredu_bahasa = array ('Indonesia pasif','Indonesia aktif','Inggris pasif','Inggris aktif');
 $_arr = explode('#',$BAHASA);
foreach ($_arredu_bahasa as $val) :
if ($BAHASA!='') {
$sel = (in_array($val,$_arr,true))?' checked':'';	
} else {
$sel = ($val=='Indonesia aktif')?' checked':'';
}
?> 
 <label class="checkbox-inline font-weight-normal"><input type="checkbox" name="selbahasa[]" id="selbahasa" value="<?=$val?>" class="required simple" <?=$sel?>> <?=$val?> &nbsp;</label>
<?php endforeach; ?>

<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="selbahasa[]" id="selbahasa" value="Daerah" class="required simple selbahasa_daerah" <?php if(trim($BAHASA_DAERAH)!='') echo 'checked'; else echo ''; ?>> Daerah, jelaskan</label> 
<select name="txtbahasa_daerah" id="txtbahasa_daerah">
<option value="">[Pilih Bahasa Daerah]</option>
<?php
$_arrbahasa = array('Jawa','Ngapak','Sunda','Madura','Melayu','Batak','Minangkabau','Bugis','Aceh','Bali','Banjar','Nusa Tenggara','Ambon','Papua','Mandarin','Arab');
foreach ($_arrbahasa as $val):
   $sel = ($val==$BAHASA_DAERAH)?' selected':'';
  echo '<option value="'.$val.'"'.$sel.'>'.$val.'</option>';
endforeach;
?>
</select> &nbsp;

<!-- <input type="text" name="txtbahasa_daerah" id="txtbahasa_daerah" class="text" maxlength="200" size="20"> --> &nbsp;
<label class="checkbox-inline font-weight-normal"><input type="checkbox" name="selbahasa[]" id="selbahasa" value="Lain-lain" class="requred simple selbahasa_lain" <?php if(trim($BAHASA_LAIN)!='') echo 'checked'; else echo ''; ?>> Lain-lain, jelaskan</label>
<input type="text" name="txtbahasa_lain" id="txtbahasa_lain" class="text" maxlength="200" size="20" value="<?=$BAHASA_LAIN?>"></td>
            <td>Kebutuhan Menerima Edukasi</td>
            <td><?php echo radio_ya_tidak('selkebutuhan',$MENERIMA_EDUKASI,1); ?></td>
          </tr>
          <tr>
            <td>Perlu Penerjemah</td>
            <td><?php echo radio_ya_tidak('selpenerjemah',$PENERJEMAH,1); ?></td>
            <td>Cara Edukasi</td>
            <td><?php
						$array_item	= ['Lisan'=>'1','Tulisan'=>'2'];
						echo radio_keyval('selcara_edukasi',$CARA_EDUKASI,$array_item,'required');
		 		?>
         		</td>
          </tr>
          <tr>
            <td>Baca Tulis</td>
            <td><?php
						$array_item	= ['Bisa'=>'1','Tidak'=>'0'];
						echo radio_keyval('selbacatulis',$BACA_TULIS,$array_item,'required');
		 				?>
            </td>
          </tr>
        </tbody>
      </table>
      <table class="table table-bordered table-hover" width="100%">
        <tr>
          <td width="15%">Kebutuhan Edukasi</td>
          <td> <?php
        $_arrp1 = array('Hak Untuk Berpastisipasi Pada Proses Pelayanan'=>'1','Prosedur Pemeriksaan Penunjang'=>'2','Kondisi Kesehatan'=>'3','Diagnosa Pasti dan Penatalaksanaan'=>'4', 'Proses Pemberian Informed Consent'=>'5','Diet dan Nutrisi'=>'6','Penggunaan Obat Secara Efektif &amp; Aman'=>'7','Efek Samping serta Interaksinya'=>'8','Penggunaan Alat Medis Yang Aman'=>'9', 'Manajemen Nyeri'=>'10','Teknik Rehabilitasi'=>'11','Cuci Tangan Yang Benar'=>'12','Bahaya Merokok'=>'13','Rujukan Edukasi'=>'14');
		$_arr = explode('#',$KEBUTUHAN_EDUKASI);
		$_arr_end = end($_arr);
	  foreach ($_arrp1 as $key => $val ):
	  $sel = (in_array($val,$_arr,true))?' checked':'';
	  	echo ' <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple required" value="'.$val.'" name="selkebutuhan_edukasi[]" id="selkebutuhan_edukasi" '.$sel.'> '.$key.' &nbsp;</label>';
	  endforeach;
		?>
        <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple required" value="20" name="selkebutuhan_edukasi[]" id="selkebutuhan_edukasi"  <? if($_arr_end=='20') echo 'checked'; else echo ''; ?>> Lain-Lain &nbsp;</label>  <input type="text" name="txtkebutuhan_edukasi" id="txtkebutuhan_edukasi" size="30" maxlength="200" value="<?=$KEBUTUHAN_EDUKASI_LAIN?>"></td>
        </tr>
      </table>
			<?php 
			$btn_add = ($total_row > 0)?btn_custom_small('btnadd_edukasi','Add Edukasi','btn btn-info btn-sm','<i class="fa fa-plus"></i>'):'';
			?>
      <table class="table table-bordered table-hover" width="100%">
        <tr class="bg-teal">
          <td>B. EDUKASI  &nbsp; <?=$btn_add?></td>
        </tr>
      </table>
			<?php 
				if ($total_row == 0) { ?>
			<table class="table table-bordered table-hover" width="100%">
				<tr>
					<td width="15%">Tanggal & Jam</td>
					<td><?=text_datetime('txttgl_edukasi',date('Y-m-d H:i'),'20','required col-sm-4','[Tanggal & Jam Edukasi]')?></td>
				</tr>
				<tr>
					<td>Materi Edukasi Berdasarkan Kebutuhan</td>
					<td><?=textarea_('txtmateri','','1000','required','[Materi Edukasi Berdasarkan Kebutuhan]')?></td>
				</tr>
			</table>
			<table class="table table-bordered table-hover" width="100%">
				<tr>
					<td width="15%">Metode</td>
					<td width="35%"><?php $_arr_m = array('Wawancara'=>'1','Diskusi Kelompok'=>'2','Ceramah'=>'3', 'Demonstrasi'=>'4'); 
	  
	  foreach ($_arr_m as $key => $val ):
	  
	  	echo ' <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple required" value="'.$val.'" name="selmetode_edukasi[]" id="selmetode_edukasi">
					'.$key.'</label>';
	  endforeach;
	  
	  ?></td>
					<td width="15%">Media</td>
					<td width="35%"><? $_arrp1 = array('Leaflet'=>'1','Booklet'=>'2','Lembar Balik'=>'3', 'Audiovisual'=>'4','Lisan'=>'5'); 
	  
	  foreach ($_arrp1 as $key => $val ):
	  $sel = (in_array($val,$_arrp1,true))?' checked':'';
	  	echo ' <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple required" value="'.$val.'" name="selsarana_edukasi[]" id="selsarana_edukasi" >
					'.$key.'</label>';
	  endforeach;
	  
	  ?></td>
				</tr>
				<tr>
					<td width="15%">Lama Edukasi</td>
					<td width="35%"><?=text_('txtlama_edukasi','','4','required','[Lama Edukasi]')?> menit</td>
					<td width="15%">Hasil Edukasi</td>
					<td width="35%"><?php $_arrp1 = array('Sudah Mengerti'=>'1','Belum Memahami'=>'2','Tidak Memahami'=>'3'); 
	
	  foreach ($_arrp1 as $key => $val ):
	  
	  	echo ' <label class="radio-inline font-weight-normal"><input type="radio" class="simple required" value="'.$val.'" name="selhasil_ver" id="selhasil_ver" >
					 '.$key.' &nbsp; </label>';
	  endforeach;
	  
	  ?></td>
				</tr>
				<tr>
					<td width="15%">Tgl. Re-Edukasi / Re-Demonstrasi</td>
					<td width="35%"><?=text_datetime('txttgl_reedukasi','','20','','[Tgl. Re-Edukasi / Re-Demonstrasi]')?></td>
					<td width="15%">Penerima Edukasi</td>
					<td width="35%"><?php $_arrp1 = array('Pasien','Ayah Pasien','Ibu Pasien','Suami/Istri','Kakak','Adik','Anak Pasien','Teman','Saudara/Keluarga'); 
	 
	  foreach ($_arrp1 as $val ):
	
	  	echo ' <label class="checkbox-inline font-weight-normal"><input type="checkbox" class="simple required" value="'.$val.'" name="selpenerima_edukasi[]" id="selpenerima_edukasi"> 
					'.$val.' &nbsp;</label>';
	  endforeach; ?></td>
				
				</tr>
				<tr>
					<td width="15%">Pemberi Edukasi</td>
					<td width="35%"><?php 
				    
						echo $this->simrs->get_karyawan_medis(session()->get('idp'));
						?></td>
					<td width="15%">Nama Penerima Edukasi</td>
					<td width="35%"><?=text_('txtnama_penerima_edukasi','','100','required','[Nama Penerima Edukasi]')?></td>
				</tr>
			</table>
			
			<?php } else { 
			
			$qedu = $this->db->query("select * from t_edukasi_pasien_detail where STATUSID='1' and IDEDUKASI='".$IDT."' order by TANGGAL asc");
			if ($qedu->getNumRows() > 0 ) {		
	    ?>  	
      <table id="datalist" width="100%" class="table table-bordered table-hover table-responsive">
        <tbody>
          <tr align="center" class="bg-info">
            <td width="10%">Tgl & Jam</td>
            <td width="20%">Materi Edukasi Berdasarkan Kebutuhan</td>
            <td width="15%">Metode</td>
            <td width="15%">Media</td>
            <td width="5%">Lama Edukasi (menit)</td>
            <td width="5%">Hasil Edukasi</td>
            <td width="10%">Tgl Re-Demonstrasi</td>
            <td width="10%">Pemberi Edukasi</td>
            <td width="10%">Diberikan Kepada</td>
          </tr>
					<?php foreach ($qedu->getResultArray() as $redu): ?>
          <tr>
            <td><?=dateformatindo($redu['TANGGAL'],92)?>
						<?php
							if ($redu['CREATED_BY']==session()->get('idp')) {
								echo '<br><a href="#" OnCLick="popUp(\''.base_url().'rawatjalan/form_edukasi_detail/'.enc_dec(1,$IDT).'/'.$idkamar.'?mod=edit&id='.enc_dec(1,$redu['ID']).'\')" class="btn btn-xs btn-info" title="Edit Data"><i class="fa fa-edit"></i></a>  &nbsp;';
								echo '<a href="#" id="btndel" kode="'.enc_dec(1,$redu['ID']).'" class="btn btn-xs btn-danger" title="Hapus Data"><i class="fa fa-times"></i></a>';
							}
				 		?>
						</td>
            <td><?=$redu['MATERI_EDUKASI']?></td>
            <td><?php
							$_arr_m = array('Wawancara'=>'1','Diskusi Kelompok'=>'2','Ceramah'=>'3', 'Demonstrasi'=>'4'); 
							echo  extract_checkbox_val($redu['METODE_EDUKASI'],$_arr_m); ?></td>
            <td><?php $_arrp1 = array('Leaflet'=>'1','Booklet'=>'2','Lembar Balik'=>'3', 'Audiovisual'=>'4','Lisan'=>'5');  echo  extract_checkbox_val($redu['MEDIA_EDUKASI'],$_arrp1); ?></td>
            <td><?=$redu['LAMA_EDUKASI']?></td>
            <td><?php $_arrp1 = array('Sudah Mengerti'=>'1','Belum Memahami'=>'2','Tidak Memahami'=>'3'); 
					  $key = array_search($redu['HASIL_VERIFIKASI'], $_arrp1);
						echo $key;
						?></td>
            <td><?=date_empty_1970(dateformatindo($redu['TGL_RE_EDUKASI'],92))?></td>
            <td align="center"><?php 
							echo '<p>'.$this->simrs->dsp_ttd_small($redu['PEMBERI_EDUKASI']).'</p>';	
							echo  $this->simrs->get_nama_karyawan($redu['PEMBERI_EDUKASI']);
						
						 ?></td>
            <td><?php  echo $redu['NAMA_PENERIMA_EDUKASI'].'<br>'; echo str_replace('#',', ',$redu['PENERIMA_EDUKASI'])?></td>
          </tr>
					<?php endforeach; ?>
        </tbody>
      </table>
			<?php } else { echo ''; } } ?>
    