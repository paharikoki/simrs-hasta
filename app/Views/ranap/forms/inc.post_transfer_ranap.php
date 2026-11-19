<?php
    $fpost = $this->request->getPost();
    $id 	= $fpost['txtID'];
    $alasan_transfer = hand_checkbox_with_text(@$fpost['selalasan_transfer'],$fpost['txtselalasan_transfer']);
    $penggunaan_alat = hand_checkbox_with_text(@$fpost['selpenggunaan_alat'],$fpost['txtselpenggunaan_alat']);
    $riwayat_alergi = hand_radio_with_text(@$fpost['selalergi'],trim(@$fpost['txtalergi']),'1');
    $dokter_rawat1 = (trim(@$fpost['seldokter_rawat1'])=='')? NULL:trim(@$fpost['seldokter_rawat1']);
    $dokter_rawat2 = (trim(@$fpost['seldokter_rawat2'])=='')? NULL:trim(@$fpost['seldokter_rawat2']);
    $petugas_pendamping = (trim(@$fpost['selkaryawan'])=='')? NULL:trim(@$fpost['selkaryawan']);
    $petugas_pemindah = (trim(@$fpost['selperawat'])=='')? NULL:trim(@$fpost['selperawat']);
    $tgl_transfer = (trim(@$fpost['txttgl_transfer'])=='')? NULL:date_saveto_db($fpost['txttgl_transfer']);
    $kategori_transfer =  (trim(@$fpost['selderajat_pasien'])=='')? NULL:trim($fpost['selderajat_pasien']);
    
    $data_ins = array('IDXDAFTAR'=>trim($fpost['txtidxdaftar']),
        'IDXPASIEN'=>trim($fpost['txtidxpasien']),
        'ALASAN_MASUK'=>trim($fpost['txtalasan_admisi']),
        'TGL_TRANSFER'=>$tgl_transfer,
        'ALASAN_TRANSFER'=>$alasan_transfer,
        'RIWAYAT_PENYAKIT'=>trim($fpost['txtriwayat_penyakit']),
        'KELUHAN_UTAMA'=>trim($fpost['txtkeluhan_utama']),
        'GCS'=>trim($fpost['txtgcs']),
        'TENSI'=>trim($fpost['txttekanan_darah']),
        'TENSI_DIASTOLE'=>trim($fpost['txttekanan_darah_diastole']),
        'NADI'=>trim($fpost['txtnadi']),
        'NADI_NOTE'=>trim(@$fpost['selnadi_note']),
        'SPO2'=>trim($fpost['txtspo2']),
        'SUHU'=>trim($fpost['txtsuhu']),
        'PERNAFASAN'=>trim($fpost['txtrr']),
        'NYERI'=>trim($fpost['txtskala_nyeri']),
        'RIWAYAT_ALERGI'=>$riwayat_alergi,
        'ICD_10DOK'=>trim($fpost['txtdiag']),
        'TERAPI_OBAT'=>trim(@$fpost['txtobat']),
        'INJEKSI'=>trim(@$fpost['txtinjeksi']),
        'KATEGORI_TRANSFER'=>@$kategori_transfer,
        'KDDOKTER_PJ'=>trim(@$fpost['seldokter']),
        'PETUGAS_PENDAMPING'=>$petugas_pendamping,
        'PETUGAS_PEMINDAH'=>$petugas_pemindah,
        'IDRUANG_ASAL'=>trim($fpost['txtidkamar_asal']),
        'NOTT_ASAL'=>trim(@$fpost['txtnott_asal']),
        'KELAS_RAWAT_ASAL'=>trim(@$fpost['txtkelas_asal']),
        'IDRUANG_TUJUAN'=>trim(@$fpost['txtidkamar_tujuan']),
        'NOTT_TUJUAN'=>trim(@$fpost['txtnott_tujuan']),
        'KELAS_RAWAT_TUJUAN'=>trim(@$fpost['txtkelas_tujuan']),
        'JENIS_LAYANAN'=>trim($fpost['txtjenis_layanan']),
        'KDDOKTER_RAWAT_BERSAMA_1'=>$dokter_rawat1,
        'KDDOKTER_RAWAT_BERSAMA_2'=>$dokter_rawat2,
        'PUPIL'=>trim($fpost['txtpupil']),
        'REFLEK_CAHAYA'=>trim($fpost['txtreflek_cahaya']),
        'DIET'=>trim($fpost['txtdiet']),
        'BAK'=>trim(@$fpost['selbak']),
        'BAB'=>trim(@$fpost['selbab']),
        'MOBILISASI'=>trim(@$fpost['selmobilisasi']),												
        'PENGGUNAAN_ALAT'=>$penggunaan_alat,
        'PROSEDUR_MEDIS'=>trim($fpost['txtprosedur_medis']),
        'PEMERIKSAAN_PENUNJANG'=>trim($fpost['txtpemeriksaan_penunjang']),
        'RENCANA_OPERASI'=>trim($fpost['txtrencana_operasi']),
        'TEMUAN_SIGNIFIKAN'=>trim($fpost['txttemuan_signifikan']),
        'HASIL_PENUNJANG_MEDIS'=>trim($fpost['txthasil_penunjang']),
        'INFUS'=>trim($fpost['txtinfus']),
        'MAKAN'=>trim(@$fpost['selmakan']),
        'DRAIN'=>trim($fpost['txtseldrain']),
        'IVFD'=>trim($fpost['txtselivfd']),
        'O2'=>trim($fpost['txtselo2']),
        'PERAWATAN_LAIN'=>trim($fpost['txtperawatan_lain'])							
    );

    $tarif = $this->simrs->get_tarif_nominal(@$fpost['txtkodetarif'],@$fpost['txtkelompok_pasien']);
		
		if ($this->request->getPost('txtkdcarabayar') >= 2) {
	 	$status='LUNAS';
	 	$status_bayar='LUNAS';
		} else {
	 	$status='BELUM';
	 	$status_bayar='BELUM';
		}    
    
    // $this->db->transBegin();
    // try {
    if (trim($id)=='') {

        $data_ins+= ['JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
        'CREATED_BY'=>session()->get('idp'),
        'CREATED_DATE'=>datenow(),
        'STATUSID'=>1];

   //print_r($data_ins);
   
   $this->db->table('t_transfer_internal')->insert($data_ins);
    
    $qmax = $this->db->query("select max(ID) maxid from t_transfer_internal limit 1");
    $rmax = $qmax->getResultArray();
    $idtransfer = $rmax[0]['maxid'];
    
      //s: auto update @admission
      $data_upd = array('IDRUANG'=>trim(@$fpost['txtidkamar_tujuan']),
      'NOTT'=>trim(@$fpost['txtnott_tujuan']),
      'KELAS_RAWAT'=>trim(@$fpost['txtkelas_tujuan']),
      'IDRUANG_ASAL'=>@$fpost['txtidkamar_asal'],
      'NOTT_ASAL'=>@$fpost['txtnott_asal'],
      'TGL_MASUKRS'=>$tgl_transfer,
      'TGL_KELUARRS'=>'',
      'ALASAN_MASUK'=>6,
      'ALASAN_KELUAR'=>0,
      'TGL_PINDAH'=>$tgl_transfer,
      'NIP_PINDAH'=>session()->get('idp'),
      'DOKTERPJ'=>trim(@$fpost['seldokter']),
      'MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow(),'STATUSID'=>1);
      // print_r($data_upd);
     
      $this->db->table('t_admission')->where('ID_ADMISSION', trim(@$fpost['txtida']))->update($data_upd);
      //e: auto update @admission
		 
      //s: auto update @history admission old
      $data_upd1 = array(
      'TGL_KELUARRS'=>$tgl_transfer,
      'ALASAN_KELUAR'=>5,
      'MOD_BY'=>session()->get('idp'),
      'MOD_DATE'=>datenow(),
      'STATUSID'=>1
      );
      // print_r($data_upd1);
      // exit();
      $this->db->table('t_history_ranap')->where('ID', trim(@$fpost['txtidhis']))->update($data_upd1);
      //e: auto update @history admission old
		 
		  //s: auto upd @ bill ranap old
    $data_upd_bill = array(
    'STATUS'=>$status,	
    'CARABAYAR'=>@$fpost['txtkdcarabayar'],	
    'SELESAI'=>$tgl_transfer,
    'MOD_BY'=>session()->get('idp'),
    'MOD_DATE'=>datenow()
    );
		
 		 $this->db->table('t_billing_detail')->where('IDXBILL', trim(@$fpost['txtidxbill']))->update($data_upd_bill);
		 //e: auto upd @ bill ranap old
		 
    //s: auto add @history admission
    $data_ins_his  = array('ID_ADMISSION'=>trim(@$fpost['txtida']),
    'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
    'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
    'KDCARABAYAR'=>trim(@$fpost['txtkdcarabayar']),
    'NOKARTU'=>trim(@$fpost['txtnokartu']),
    'IDRUANG'=>trim(@$fpost['txtidkamar_tujuan']),
    'NOTT'=>trim(@$fpost['txtnott_tujuan']),
    'KELAS_RAWAT'=>trim(@$fpost['txtkelas_tujuan']),
    'TGL_MASUKRS'=>$tgl_transfer,
    'TGL_KELUARRS'=>'',
    'ALASAN_MASUK'=>6,
    'ALASAN_KELUAR'=>'',
    'DOKTERPJ'=>trim(@$fpost['seldokter']),
    'NIP'=>session()->get('idp'),
    'CREATED_DATE'=>datenow(),
    'ID_TRANSFER'=>$idtransfer,
    'STATUSID'=>1
    );
		
 		 $this->db->table('t_history_ranap')->insert($data_ins_his);
		 //e: auto add @history admission
		
		 
      //s: auto add @ bill ranap
      $qmaxhis1 = $this->db->query("select max(ID) maxid from t_history_ranap where ID_ADMISSION='".@$fpost['txtida']."' and STATUSID=1");
      $rhismax1 = $qmaxhis1->getResultArray();
      $idhisranap = @$rhismax1[0]['maxid'];
 
 
      //insert to bill detail ranap
      $data_bill = array('IDTARIF'=>@$fpost['txtkodetarif'],	
      'ID_ADMISSION'=>@$fpost['txtida'],	
      'KDPOLY'=>@$fpost['txtkdpoly'],	
      'SHIFT'=>1,	
      'IDXPASIEN'=>@$fpost['txtidxpasien'],
      'IDXDAFTAR'=>@$fpost['txtidxdaftar'],	
      'NORAWAT'=>@$fpost['txtnorawat'],	
      'KDDOKTER'=>@$fpost['dokterpj'],	
      'JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
      'KETERANGAN'=>'',	
      'STATUS'=>$status,	
      'CARABAYAR'=>@$fpost['txtkdcarabayar'],	
      'QTY'=>1,
      'UNIT'=>1,	
      'TARIFRS'=>@$tarif,	
      'IDRUANG'=>@$fpost['txtidkamar_tujuan'],	
      'NOTT'=>	@$fpost['txtnott_tujuan'],
      'MULAI'=>$tgl_transfer,
      'IDHISRANAP'=>$idhisranap,
      'TGL_BAYAR'=>curdate(),
      'CREATED_BY'=>session()->get('idp'),	
      'CREATED_DATE'=>datenow()
      );

      $this->db->table('t_billing_detail')->insert($data_bill);
          //e: auto add @ bill ranap
		 
  
    
    } else {
        $data_ins+= [
        'MOD_BY'=>session()->get('idp'),
        'MOD_DATE'=>datenow(),
       ];
    /* print_r($data_ins);
    exit();*/
    $this->db->table('t_transfer_internal')->where('ID', $id)->update($data_ins);
    
        
    }
        
// $this->db->transCommit();
//return true;
// } catch(\Exception $e){
// $this->db->transRollback();
// return $e->getMessage();
// }
?>            