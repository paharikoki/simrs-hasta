<?php
$fpost = $this->request->getPost();
$id = $fpost['txtID'];
$tgl_asesmen = date_saveto_db(trim($fpost['txttgl_asesmen']));
$asal_masuk = hand_checkbox_with_text(@$fpost['selasal_masuk'],@$fpost['txtselasal_masuk']);
$riwayat_alergi = hand_radio_with_text(@$fpost['selalergi'],trim(@$fpost['txtalergi']),'1');
$skor_asa = hand_checkbox(@$fpost['selskor_asa']);
$informasi_pembiusan = hand_checkbox(@$fpost['selpembiusan']);
$neurologi =  hand_checkbox(@$fpost['selneurologi']);
$resp_disease =  hand_checkbox_with_text(@$fpost['selresp'],@$fpost['txtselresp']);		
$follow_up =  hand_checkbox(@$fpost['selfollow']);		
$cardio =   hand_checkbox_with_text(@$fpost['selcardio'],@$fpost['txtselcardio']);		
$masalah_perdarahan =  hand_checkbox_with_text(@$fpost['selperdarahan'],@$fpost['txtselperdarahan']);		
$merokok = trim(@$fpost['txtmerokok_bungkus']).'#'.trim(@$fpost['txtmerokok_sejak']);
$menjalar_nyeri =  hand_radio_with_text(@$fpost['selmenjalar_nyeri'],trim(@$fpost['txtmenjalar_nyeri']),'1');

$data_ins = array(
    'IDXPASIEN'=>$fpost['txtidxpasien'],
    'IDXDAFTAR'=>$fpost['txtidxdaftar'],
    'DOKTER_AN'=>@$fpost['seldokter'],		
    'DIAGNOSA'=>trim(@$fpost['txtdiag']),		
    'NAMA_PROSEDUR'=>trim(@$fpost['txtprosedur']),		
    'ASAL_MASUK'=>$asal_masuk,	
    'KELUHAN_UTAMA'=>trim($fpost['txtkeluhan_utama']),		
    'RIWAYAT_PENYAKIT_DAHULU'=>trim($fpost['txtriwayat_penyakit']),	
    'RIWAYAT_PENGOBATAN'=>trim($fpost['txtriwayat_obat']),	
    'RIWAYAT_ALERGI'=>$riwayat_alergi,		
    'REAKSI_TIMBUL'=>@$fpost['txtreaksi'],		
    'TEKANAN_DARAH'=>trim($fpost['txttekanan_darah']),
    'TEKANAN_DARAH_DIASTOLE'=>trim($fpost['txttekanan_darah_diastole']),
    'SPO2'=>trim($fpost['txtspo2']),
    'TINGGI_BADAN'=>trim($fpost['txttb']),
    'BERAT_BADAN'=>trim($fpost['txtbb']),
    'IMT'=>trim($fpost['txtimt']),
    'NADI'=>trim($fpost['txtnadi']),
    'NADI_NOTE'=>trim(@$fpost['selnadi_note']),
    'SUHU'=>trim($fpost['txtsuhu']),
    'PERNAFASAN'=>trim($fpost['txtrr']),
    'SKOR_ASA'=>@$skor_asa,		
    'INFORMASI_PEMBIUSAN'=>@$informasi_pembiusan,		
    'NEUROLOGI'=>@$neurologi,		
    'RESP_DISEASE'=>@$resp_disease,		
    'FOLLOW_UP'=>@$follow_up,		
    'CARDIO'=>@$cardio,		
    'HAMIL'=>'',		
    'HPHT'=>'',		
    'HYSTERECTOMY'=>'',		
    'MASALAH_PERDARAHAN'=>@$masalah_perdarahan,	
    'NYERI'=>$fpost['selnyeri'],
    'SKALA_NYERI'=>@$fpost['selskala_nyeri'],
    'SKOR_NYERI'=>@$fpost['selskor_nyeri'],
    'PEMICU_NYERI'=>trim(@$fpost['txtpemicu_nyeri']),
    'MENJALAR_NYERI'=>$menjalar_nyeri,
    'KUALITAS_NYERI'=>@$fpost['selkualitas_nyeri'],
    'FAKTOR_NYERI'=>trim(@$fpost['txtfaktor_nyeri']),
    'FREKUENSI_NYERI'=>@$fpost['selfrekuensi_nyeri'],
    'LAMA_NYERI'=>trim(@$fpost['txtlama_nyeri']),
    'LOKASI_NYERI'=>trim(@$fpost['txtlokasi_nyeri']),
    'CATATAN_KHUSUS'=>trim(@$fpost['txtcatatan']),		
    'PEMERIKSAAN_PENUNJANG'=>trim(@$fpost['txtpenunjang']),		
    'PENUNJANG_RADIOLOGI'=>trim(@$fpost['txtpenunjang_rad']),			
    'PENUNJANG_ECG'=>trim(@$fpost['txtpenunjang_ecg']),	
    'LAIN_LAIN'=>trim(@$fpost['txtlainlain']),		
    'TANGGAL'=>$tgl_asesmen,
    'MEROKOK'=>$merokok
    );

  
$this->db->transBegin();
try {
if ($id=='') {
    $data_ins+= ['STATUSID'=>1,'CREATED_DATE'=>datenow(),'CREATED_BY'=>session()->get('idp')];
    // print_r($data_ins);
    // exit();
    $this->db->table('t_medis_prasedasi')->insert($data_ins);
    
} else {
    $data_ins+= ['MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp')];
     // print_r($data_ins);
    // exit();
    $this->db->table('t_medis_prasedasi')->where('ID', $id)->update($data_ins);
   
}

$this->db->transCommit();
return true;
} catch (\Throwable $e) {
  $this->db->transRollback();
  return false;
}



?>