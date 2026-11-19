<table class="table table-bordered" width="100%">
		<tr class="bg-teal">
			<td width="20%">DIISI OLEH DOKTER</td>
			<td width="30%">Tanggal & Jam  : <?=text_datetime('txttgl_asesmen',@$tanggal_diag,'20','required','[Tanggal Asesmen]')?> 
			
            
			</td>
			<td>Oleh : <select name="dokter" id="dokter" class="form-control form-control-sm required">
                  <?php
								 $qd = $this->db->query("select CREATED_DATE,CREATED_BY from t_medis_prasedasi where IDXDAFTAR='".$idxdaftar."' and STATUSID=1 limit 1");
								
								 $cekrow = $qd->getNumRows();
								 foreach ($qd->getResultArray() as $rd);
								 if ($cekrow > 0 ) {
								     if (trim($rd['CREATED_BY'])==0 && session()->get('idprofesi')=='4') {
									    echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
									 } else if (trim($rd['CREATED_BY'])!=0) {
										 	echo '<option value="'.$rd['CREATED_BY'].'">'.$this->simrs->get_nama_karyawan($rd['CREATED_BY']).'</option>'; 
									 } 
									 
								  } else if ($cekrow==0 ) {
								    if (session()->get('idprofesi')=='4') { 
								    echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
									  } else {
									   echo '<option value="0">Belum Ada Dokter Yang Menangani</option>';
									  }
								  }
								 ?>
                            </select></td>
		</tr>	 
</table>
<table class="table table-bordered" width="100%">
    <tr>
        <td width="15%">Dokter Anastesi</td>
        <td width="35%"><?=$this->simrs->get_alldokter(@$DOKTER_AN,1)?></td>
        <td width="15%">Asal Nasuk</td>
        <td width="35%"><?php
  $array_item = ['IGD'=>'1',
'Rajal'=>'2',
'UPI'=>'3',
'Stroke'=>'4','Rawat Inap'=>'5'];
echo checkbox_lain('selasal_masuk',@$ASAL_MASUK,$array_item,'100','','30');
?></td>
    </tr>
    <tr>
        <td>Diagnosa</td>
        <td><?=text_('txtdiag',@$DIAGNOSA,'255','required','[Diagnosa]')?></td>
        <td>Nama Prosedur</td>
        <td><?=text_('txtprosedur',@$NAMA_PROSEDUR,'255','required','[Nama Prosedur]')?></td>                          
    </tr>
</table>	
<table class="table table-bordered" width="100%">
  <tr>
    <td colspan="2" class="bg-teal">ANAMNESIS</td>
  </tr>
  <tr>
    <td width="20%">Keluhan Utama</td>
    <td width="80%"><?php
    echo textarea_( 'txtkeluhan_utama', @$KELUHAN_UTAMA, '300', 'required ckeditor', '[Keluhan Utama]' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Riwayat Penyakit (Sekarang, dahulu dan keluarga )</td>
    <td><?php
    echo textarea_('txtriwayat_penyakit', @$RIWAYAT_PENYAKIT, '300', 'ckeditor', '[Riwayat Penyakit]' );
    ?></td>
  </tr>

  <tr>
    <td width="20%">Riwayat Pengobatan Sebelumnya ( Termasuk konsumsi obat saat ini )</td>
    <td><?php
    echo textarea_( 'txtriwayat_obat', @$RIWAYAT_PENGOBATAN, '300', 'ckeditor', '[Riwayat Pengobatan]' );
    ?></td>
  </tr>
	  <tr>
    <td width="20%">Riwayat Alergi</td>
    <td><?php
    $array_item = [ '0' => 'Tidak', '1' => 'Ya, Bahan Alergen' ];
    echo radio_with_text( 'alergi', @$RIWAYAT_ALERGI, $array_item, '' );
    ?></td>
  </tr>
  <tr>
    <td width="20%">Reaksi yang ditimnbulkan</td>
    <td><?php
    echo textarea_( 'txtreaksi', @$REAKSI_TIMBUL, '255', '', '[Reaksi yang ditimnbulkan]' );
    ?></td>
  </tr>
  
</table>
<?php include (APPPATH."Views/okrajal/forms/inc.ttv_prasedasi.php"); ?>
<table class="table table-bordered" width="100%">
    <tr>
        <td width="15%">Informasi yang terkait dengan pembiusan</td>
        <td width="35%">
            <?php
                $array_item = ['Riwayat pembiusan dalam 1 tahun terakhir'=>'1',
        'Riwayat kesulitan pada intubasi'=>'2',
        'Reaksi yg merugikan pada pembiusan'=>'3',
        'Hyperthermi'=>'4',
        'Mual/muntah'=>'5'];
        echo checkbox_1('selpembiusan',@$INFORMASI_PEMBIUSAN,$array_item,'');
        ?></td>
        <td width="15%">Neurologi</td>
        <td width="35%">
        <?php
                $array_item = ['Stroke / Mini Stroke'=>'1',
        'Kejang'=>'2',
        'Pembatasan fisik'=>'3',
        'Sering lupa,kehilangan ingatan,bingung'=>'4',
        'Multile sclerisis / muscular dystrophy'=>'5', 'Nerve / Sinal cordinjury'=>'6'];
        echo checkbox_1('selneurologi',@$NEUROLOGI,$array_item,'');
        ?>
</td>
    <tr>
    <tr>
        <td>Respiratory Disease</td>
        <td>  
            <?php
            
            $_arr = explode('#',$MEROKOK);
            // echo count($_arr);
            if (count($_arr)>=1) {
                $merokok_bungkus = @$_arr[0];
                $merokok_sejak =  @$_arr[1];
        
            } else {
                $merokok_bungkus = '';
                $merokok_sejak =  '';
               
            }
            ?>
             
           <?=text_awalan_satuan('txtmerokok_bungkus',@$merokok_bungkus,'3','col-3','[Merokok Berapa Bungkus/hari?]','Merokok,','Bungkus/hari,')?> 
           <?=text_awalan_satuan('txtmerokok_sejak',@$merokok_sejak,'3','col-3','[Merokok Sejak?]','Sejak : ','')?>
          
            <?php
            $array_item = ['Asma'=>'1',
'Emphysema / Bronchitis'=>'2',
'Sesak nafas saat istirahat'=>'3',
'ISPA dalam 2 minggu'=>'4','Apneu'=>'5','CPAP'=>'6'];
echo checkbox_lain('selresp',@$RESP_DISEASE,$array_item,'100','','30');
?>
</td>
        <td>Follow up tentang</td>
        <td><?php $array_item = ['Riwayat memakai alkohol dalam 24 jam terakhir'=>'1',
'Penggunaan steroid/kortison dalam 1 thn terakhir'=>'2',
'Riwayat pemakaian obat - obat dalam 1 bulan terakhir'=>'3',
'Adakah gigi yang goyang / gigi palsu'=>'4'];
echo checkbox_1('selfollow',@$FOLLOW_UP,$array_item,'');
?>
   </td>
    <tr>
    <tr>
        <td>Cardiovascular</td>
        <td>
            <?php
            $array_item = ['Nyeri dada / serangan jantung'=>'1',
'Gangguan irama jantung'=>'2',
'Pacemaker/Defibrilator'=>'3',
'Hypertensi'=>'4'];
echo checkbox_lain('selcardio',@$CARDIO,$array_item,'100','','30');
?>
</td>
        <td>Masalah Pada Perdarahan</td>
        <td>  <?php
            $array_item = ['Riwayat tranfusi'=>'1',
'Riwayat perdarahan yang sulit berhenti'=>'2',
'PHIV/AIDS'=>'3'];
echo checkbox_lain('selperdarahan',@$MASALAH_PERDARAHAN,$array_item,'100','','30');
?></td>
    <tr>
</table>
<?php include APPPATH.'Views/rajal/forms/inc.nyeri.php'; ?>        
<table class="table table-bordered" width="100%">
    <tr>
        <td width="20%">Catatan Khusus Dokter</td>
        <td><?=textarea_('txtcatatan',@$CATATAN_KHUSUS,'500'.'','[Catatan Khusus Dokter]')?></td>
        
    </tr>
</table>    
<?php include APPPATH.'Views/rajal/forms/inc.perawat_penunjang_new.php'; ?>