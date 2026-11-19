<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Tanggal Transfer</td>
      <td width="85%"><?=text_datetime('txttgl_transfer',$TGL_TRANSFER,'20','col-4 required','[dd-mm-yy H:i]')?></td>
    </tr>
	</tbody>
</table>
<table width="100%" class="table table-hover table-bordered table-striped">
  <tbody>
    <tr>
			<td width="15%">Dari Ruang / Kamar</td>
      <td width="35%"><?php 
				echo text_simple_size_readonly('txtkamar_asal',$namakamar,'100','','20');
				echo  hidden_('txtidkamar_asal',$IDRUANG_ASAL);
				echo  hidden_('txtnott_asal',$NOTT_ASAL);
        echo  hidden_('txtkelas_asal',$KELAS_RAWAT_ASAL);
			
				?></td>
      <td width="15%">Ruang / Kamar Tujuan</td>
      <td width="35%"><?php 
      	 	echo ' &nbsp; <button type="button" class="btn btn-info btn-sm" id="btnkamar_tujuan" data-num="1">Pilih Kamar</button><br>'; 
          
					echo text_simple_size_readonly('txtkamar_tujuan', $namakamar_tujuan ,'100','required col-10','20','[Kamar Tujuan]');
          echo text_simple_size_readonly('txtnott_tujuan',  $NOTT_TUJUAN ,'100','required col-4','10','[NO TT Tujuan]');
					echo  hidden_('txtidkamar_tujuan',$IDRUANG_TUJUAN);
					echo  hidden_('txtkodetarif','');
          echo  hidden_('txtkelas_tujuan',$KELAS_RAWAT_TUJUAN);
				
			
				?></td>
    </tr>
   
  </tbody>
</table>
   
	<table width="100%" class="table table-hover table-bordered">
    <tr>
      <td width="50%">Dokter PJ <?=$this->simrs->get_alldokter($KDDOKTER_PJ,'1')?></td>
      <td width="50%">Dokter Rawat Bersama <?=$this->simrs->get_alldokter_1($KDDOKTER_RAWAT_BERSAMA_1,'','seldokter_rawat1')?> <br>
				<?=$this->simrs->get_alldokter_1($KDDOKTER_RAWAT_BERSAMA_2,'','seldokter_rawat2')?></td>
    </tr>
</table>
<table width="100%" class="table table-hover table-bordered table-striped">
		<tr>
      <td width="50%">Keluhan Utama <?php
        echo textarea_('txtkeluhan_utama',$KELUHAN_UTAMA,'500','required ckeditor','[Keluhan Utama]');
        ?></td>
      <td>Riwayat Penyakit<?php
        echo textarea_('txtriwayat_penyakit',$RIWAYAT_PENYAKIT,'500','required ckeditor','[Riwayat Penyakit]');
        ?></td>
    </tr>
</table>
<table width="100%" class="table table-hover table-bordered table-striped">    
    <tr>
      <td width="15%">Alergi</td>
      <td width="35%"><?php 
        $array_item=['0'=>'Tidak','1'=>'Ya']; 
        echo radio_with_text('alergi',$RIWAYAT_ALERGI,$array_item,'required'); ?></td>
      <td width="15%">Diagnosa</td>
      <td><?=text_('txtdiag',$ICD_10DOK,'255','required','[Diagnosa Medis]')?></td>
    </tr>
	
    <tr>
      <td width="15%">Alasan Admisi</td>
      <td width="35%"><?=text_('txtalasan_admisi',$ALASAN_MASUK,'255','','[Alasan Admisi]')?></td>
    </tr>
</table>
<table width="100%" class="table table-hover table-bordered table-striped">
    <tr>
      
      <td>Kondisi saat akan ditransfer
        <table width="100%" class="table table-bordered table-hover">
    <tr>
      <td width="10%">Pernafasan</td>
      <td width="25%"><?=text_number_satuan('txtrr',@$PERNAFASAN,'5','col-6','[RR]','x/menit')?></td>
      <td width="10%">Tensi</td>
      <td width="25%"><?php

			     echo text_awalan_satuan('txttekanan_darah',@$TENSI,'5','col-6','[Tekanan Darah Sistole]','Sistole','mmHg');
           echo text_awalan_satuan('txttekanan_darah_diastole',@$TENSI_DIASTOLE,'5','col-6','[Tekanan Darah Diastole]','Diastole','mmHg');
          ?></td>
      <td width="10%">Nadi</td>
      <td width="20%"><?php
          echo text_number_satuan('txtnadi',@$NADI,'5','col-6','[Nadi]','x/menit');
					$array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
          echo radio_keyval( 'selnadi_note', $NADI_NOTE, $array_item, '');
    
          ?></td>
    </tr>
    <tr>
      <td>SPO2</td>
      <td><?=text_number_satuan('txtspo2',@$SPO2,'5','col-6','[SpO2]',' % ')?></td>
      <td>Suhu</td>
      <td><?=text_number_satuan('txtsuhu',@$SUHU,'5','col-6','[Suhu]','<sup style="margin-top:0.7em">o</sup>C')?></td>
      <td>GCS</td>
      <td><?=text_('txtgcs',$GCS,'4','col-12','[GCS (EVM)]')?></td>
    </tr>
    <tr>
      <td>Pupil</td>
      <td>
      <?=text_('txtpupil',$PUPIL,'50','col-12','[Pupil]')?>
    </td>
      <td>Reflek Cahaya</td>
      <td> <?=text_('txtreflek_cahaya',$REFLEK_CAHAYA,'50','col-12','[Reflek Cahaya]')?>
    
   </td>
      <td>Skala Nyeri</td>
      <td> <?=text_('txtskala_nyeri',$NYERI,'2','col-12','[Skala Nyeri]')?>
     </td>
    </tr>
</table></td>
    </tr>
</table>
<table width="100%" class="table table-hover table-bordered table-striped">    
		<tr>
      <td width="15%">Diet</td>
      <td width="35%"><?=text_('txtdiet',$DIET,'100','','[Diet]')?></td> 
      <td width="15%">Makan</td>
      <td width="35%">
			   <?php $array_item = ['Oral'=>'1','Sonde'=>'2']; 
				echo radio_keyval('selmakan',$MAKAN,$array_item,''); ?>
				
			</td>
    </tr>
		<tr>
      <td>BAK</td>
      <td><?php $array_item =['Tidak'=>'0','Spontan'=>'1','Inkontinen'=>'2','Dower Kateter'=>'3','Kondom Kateter'=>'4'];
	echo radio_keyval('selbak',$BAK,$array_item,'required'); ?></td>
   
      <td>BAB</td>
      <td><?php $array_item =['Tidak'=>'0','Rutin'=>'1','Inkontinen'=>'2','Anuspreter'=>'3'];
	echo radio_keyval('selbab',$BAB,$array_item,'required'); ?></td>
    </tr>
		<tr>
      <td>Mobilisasi</td>
      <td><?php $array_item =['Jalan'=>'1','Duduk'=>'2','Tirah Baring'=>'3'];
	echo radio_keyval('selmobilisasi',$MOBILISASI,$array_item,'required'); ?></td>
   
      <td>Saat ini menggunakan</td>
      <td><?php 
				echo checkbox_sebutkan_only('seldrain',$DRAIN,'Drain, Jenis / Di bagian / Tekanan','100','','25').'<br>';
				echo checkbox_sebutkan_only('selivfd',$IVFD,'IVFD, P / D / VIP Score / Lokasi ','100','','25').'<br>';
				echo checkbox_sebutkan_only('selo2',$O2,'O2, Metode Pemberian','100','','25').'<br>';
				$array_item = ['Pipa Lambung'=>'1'];
				echo checkbox_lain_br('selpenggunaan_alat',$PENGGUNAAN_ALAT,$array_item,'100','','25'); ?></td>
    </tr>
</table>
<table width="100%" class="table table-hover table-bordered table-striped">    
		<tr>
      <td colspan="2">Terapi</td>
     
    </tr>
    <tr>
      <td colspan="2">	<?php
	 $qlist = $this->mrajal->qpemberian_obat($id=0,$idxpasien,$idxdaftar);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>		
   <span class="text-bold border-bottom">Data Pemberian Obat</span>			
 <table width="100%" class="table table-bordered table-hover table-striped" id="dataobat">
  <thead>
    <tr class="bg-white text-bold">
      <td width="20%">Tanggal dan Jam</td>
      <td width="30%">Nama Obat</td>
			<td width="25%">Dosis dan Rute Pemberian</td>
      <td width="25%">Petugas Medis</td>
     
     
    </tr>
	</thead>	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
       <td><?php echo $rlist['TANGGAL'];
				 ?></td>
      <td><?=$rlist['NAMA_OBAT']?></td>
			 <td><?=$rlist['DOSIS_RUTE']?></td>
      <td align="center"><?php	
            echo $this->simrs->get_nama_karyawan($rlist['PETUGAS_MEDIS']); ?></td>
     
    </tr>
		 <?php endforeach; ?>
  </tbody>
</table>
					<?php } else {
					  echo '';	
	 				}
					?>	</td>
    </tr>
		<tr>
    <td width="50%">Infus (dalam 24 jam)
    <?php   echo textarea_('txtinfus',$INFUS,'270','ckeditor','[Infus]'); ?>
    </td>
    <td>Obat Injeksi <?php
        echo textarea_('txtinjeksi',$INJEKSI,'200','ckeditor','[Obat Injeksi]');
        ?></td>
    </tr>
</table>

<table width="100%" class="table table-hover table-bordered table-striped">    
	<tr>
      <td>Obat Oral</td>
      <td>
        <?php
        echo textarea_('txtobat',$TERAPI_OBAT,'500','ckeditor','[Obat Oral]');
        ?></td>
    </tr>
		
  </tbody>
</table>
<table width="100%" class="table table-bordered table-hover">
    <tr>
      <td width="50%">Prosedur Medis yang telah dilakukan (jelaskan : jenis, tanggal pelaksaan, hasil, komplikasi, dll)<?php
        echo textarea_('txtprosedur_medis',$PROSEDUR_MEDIS,'500','required ckeditor','[Prosedur Medis yang telah dilakukan]');
        ?></td>
   
      <td width="50%">Pemeriksaan Penunjang<?php
        echo textarea_('txtpemeriksaan_penunjang',$PEMERIKSAAN_PENUNJANG,'500','required ckeditor','[Pemeriksaan Penunjang]');
        ?></td>
    </tr>
    <tr>
     
      <td>Rencana Operasi / Tindakan Medis / Pemeriksaan Penunjang Medis (kapan, dimana, persiapan yang telah dilakukan)<?php
        echo textarea_('txtrencana_operasi',$RENCANA_OPERASI,'200','required ckeditor','[Rencana Tindakan]');
        ?></td>
  
      <td>Perawatan lain yang diterima oleh pasien <?php
        echo textarea_('txtperawatan_lain',$PERAWATAN_LAIN,'200','required ckeditor','[Perawatan lain yang diterima oleh pasien]');
        ?></td>
    </tr>
    <tr>
  
      <td>Temuan signifikan dan hal-hal yang berhubungan dengan kondisi pasien (Dekubitus, Rendam, dll)<?php
        echo textarea_('txttemuan_signifikan',$TEMUAN_SIGNIFIKAN,'200','ckeditor','[Temuan Signifikan]');
        ?></td>
   
      <td>Hasil Penunjang Medis yang disertakan<?php
        echo textarea_('txthasil_penunjang',$HASIL_PENUNJANG_MEDIS,'255',' ckeditor','[Hasil Penunjang Medis yang disertakan]');
        ?></td>
    </tr>
 </table>
<table width="100%" class="table table-bordered table-hover">

    <tr>
      <td width="15%">Alasan transfer</td>
      <td width="35%"><?php $array_item = ['Indikasi Medis'=>'1','Permintaan Pasien/keluarga'=>'2','Penyesuaian Kelas'=>'3'];
	  	echo checkbox_lain('selalasan_transfer',$ALASAN_TRANSFER,$array_item,$maxchar='255','required','20'); ?></td>
   
      <td width="15%">Kategori Pasien Transfer</td>
      <td width="35%">Derajat Pasien
      <br>        <?php $array_item =['Derajat 0'=>'0','Derajat 1'=>'1','Derajat 2'=>'2','Derajat 3'=>'3'];
	echo radio_keyval('selderajat_pasien',$KATEGORI_TRANSFER,$array_item,''); ?></td>
    </tr>
 

  <tr>
      <td width="15%">Perawat yang memindahkan</td>
      <td width="35%"><?=$this->simrs->get_allperawat($PETUGAS_PEMINDAH,'1')?></td>
   
      <td width="15%">Nama Petugas Pendamping</td>
      <td width="35%"><?php echo $this->simrs->get_karyawan_medis($PETUGAS_PENDAMPING,''); ?></td>
    </tr>

</table>
<?php
if ($PENERIMA_FORMBY!='') {
?>  
  <table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Kondisi Setelah Transfer</td>
      <td>Tanggal & Jam Terima : <br> 
      <?=dateformatindo($TGL_TERIMA)?></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><table width="100%" border="0">
    <tr>
      <td width="10%">Pernafasan</td>
      <td width="25%"><?=$PERNAFASAN_AFTER?> x/menit</td>
      <td width="10%">Tensi</td>
      <td width="25%"><?php
			
          echo 'Sistole : '.$TENSI_AFTER.' mmHg <br>';
					echo 'Diastole : '.$TENSI_DIASTOLE_AFTER.' mmHg <br>';	
          ?></td>
      <td width="10%">Nadi</td>
      <td width="20%"><?php
          echo $NADI_AFTER.' x/menit <br>';
					$array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
          echo extract_radio_single_1($NADI_NOTE_AFTER, $array_item);
          ?></td>
    </tr>
    <tr>
      <td>SPO2</td>
      <td><?=$SPO2_AFTER?> %</td>
      <td>Suhu</td>
      <td><?=$SUHU_AFTER?> <sup>o</sup>C</td>
      <td>GCS</td>
      <td><?=$GCS_AFTER?></td>
    </tr>
    <tr>
      <td>Pupil</td>
      <td><?=$PUPIL_AFTER?></td>
      <td>Reflek Cahaya</td>
      <td><?=$REFLEK_CAHAYA_AFTER?></td>
      <td>Skala Nyeri</td>
      <td><?=$NYERI_AFTER?></td>
    </tr>
</table></td>
    </tr>
  </tbody>
</table>
			<table width="100%" class="table table-bordered table-hover">

    <tr>
      <td width="20%">Perawat yang menerima</td>
      <td><?=$this->simrs->get_nama_karyawan($PETUGAS_PENERIMA)?></td>
    </tr>

</table>

<?php }
?>

<!-- <?php 
if ($total_row==0 ) {

?>
<script>
   /*$('#btnload').on('click',function(){*/
    $(document).ready(function(){
      
    
    $.ajax({
                url: '<?php echo base_url()."ajaxload/get_kamar_tpp?idx=".$idxdaftar; ?>',
                type: 'GET',
                success: function(data) {
                  try {
            var j = JSON.parse(data);
            
            if (j.length === 0) {
                // Handle empty data case
                console.log("No data found.");
                //alert("No data found.");
                return;
            }
            
            var idkamar = j[0].id_kamar;
            var namakamar = j[0].nama_kamar;
            var kelas = j[0].kelas;
            
            $('#txtidkamar_tujuan').val(idkamar);
            $('#txtnott_tujuan').val(idkamar);
            $('#txtkamar_tujuan').val(namakamar);
            $('#txtkelas_tujuan').val(kelas);
            } catch (e) {
                console.log("Error parsing JSON:", e);
                //alert("Error processing data.");
            }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data:", error);
                }
            });
   }); 
</script>
<?php } ?> -->