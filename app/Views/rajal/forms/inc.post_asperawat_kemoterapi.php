<?php
$fpost = $this->request->getPost();
$id 	= $fpost['txtID'];
$idxdaftar = $fpost['txtidxdaftar'];
$idxpasien = $fpost['txtidxpasien'];
$id_kategori = ''; //hand_checkbox($fpost['askep_kategori']);
$id_diagnosis = hand_checkbox(@$fpost['askep_diagnosis']);
$id_penyebab = hand_checkbox(@$fpost['askep_penyebab']);
$id_gejala = hand_checkbox(@$fpost['askep_gejala']);
$id_kriteria_luaran = hand_checkbox(@$fpost['askep_luaran']);
$id_kriteria_hasil = hand_checkbox(@$fpost['askep_kriteriahasil']);
$id_int_observasi = hand_checkbox(@$fpost['askep_int_observasi']);
$id_int_terapeutik = hand_checkbox(@$fpost['askep_int_terapi']);
$id_int_edukasi = hand_checkbox(@$fpost['askep_int_edukasi']);
$id_int_kolaborasi = hand_checkbox(@$fpost['askep_int_kolaborasi']);
$id_imp_observasi = hand_checkbox(@$fpost['askep_imp_observasi']);
$id_imp_edukasi = hand_checkbox(@$fpost['askep_imp_edukasi']);
$id_imp_terapeutik = hand_checkbox(@$fpost['askep_imp_terapi']);
$id_imp_kolaborasi = hand_checkbox(@$fpost['askep_imp_kolaborasi']);
$penunjang_pendukung = hand_checkbox(@$fpost['selpenunjang_pendukung']);
$riwayat_operasi = hand_radio_with_text($fpost['selriwayat_operasi'],trim($fpost['txtriwayat_operasi']),'1');
$riwayat_radioterapi  = hand_radio_with_text($fpost['selriwayat_radioterapi'],trim($fpost['txtriwayat_radioterapi']),'1');
$riwayat_kemoterapi  = hand_radio_with_text($fpost['selriwayat_kemoterapi'],trim($fpost['txtriwayat_kemoterapi']),'1');
$reaksi_kemoterapi  = hand_radio_with_text($fpost['selreaksi_kemoterapi'],trim($fpost['txtreaksi_kemoterapi']),'1');
$karnofsky_deskripsi = hand_checkbox(@$fpost['selkarnofsky']);
$pemasangan_alat = hand_checkbox_with_text(@$fpost['selpemasangan_alat'],@$fpost['txtselpemasangan_alat']);
$luka_operasi = hand_radio_with_text(@$fpost['sellukaoperasi'],trim(@$fpost['txtlukaoperasi']),'1');
$menjalar_nyeri =  hand_radio_with_text(@$fpost['selmenjalar_nyeri'],trim(@$fpost['txtmenjalar_nyeri']),'1');
$tgl_obat_kemoterapi = date_saveto_db(trim($fpost['txttgl_pemberian_obat']),1);
$tgl_kontrol = (trim(@$fpost['txttgl_kontrol'])=='')?NULL:date_saveto_db(@$fpost['txttgl_kontrol'],1);

$data_ins = array(  
    'IDXDAFTAR'=>$idxdaftar,
    'IDXPASIEN'=>$idxpasien,
    'id_kategori'=>$id_kategori,
    'id_diagnosis'=>$id_diagnosis,
    'id_penyebab'=>$id_penyebab,
    'id_gejala'=>$id_gejala,
    'id_kriteria_luaran'=>$id_kriteria_luaran,
    'id_kriteria_hasil'=>$id_kriteria_hasil,
    'id_int_observasi'=>$id_int_observasi,
    'id_int_terapeutik'=>$id_int_terapeutik,
    'id_int_edukasi'=>$id_int_edukasi,
    'id_int_kolaborasi'=>$id_int_kolaborasi,
    'id_imp_observasi'=>$id_imp_observasi,
    'id_imp_terapeutik'=>$id_imp_terapeutik,
    'id_imp_edukasi'=>$id_imp_edukasi,
    'id_imp_kolaborasi'=>$id_imp_kolaborasi,
    'KDPOLY'=>$fpost['txtidkamar'],
    'KODE_RM'=>$fpost['txtkode_rm'],
    'PERLU_KONTROL'=>@$fpost['seltgl_kontrol'],
'TGL_KONTROL'=>$tgl_kontrol,
    'DPJP'=>@$fpost['seldokter']
);	

$data_ins_detail = array(
    'KASUS_BL'=>$fpost['seljenis_kasus'],
    'CARA_MASUK'=>@$fpost['selcaramasuk'],
    'RESIKO_JATUH_1'=>@$fpost['selresiko_jatuh_1'],
    'RESIKO_JATUH_2'=>@$fpost['selresiko_jatuh_2'],
    'RESIKO_JATUH_SKOR'=>@$fpost['txtresiko_jatuh_skor'],
    'NIP_PERAWAT'=>session()->get('idp'),
    'GCS'=>trim(@$fpost['txtgcs']),
    'TEKANAN_DARAH'=>trim(@$fpost['txttekanan_darah']),
    'SPO2'=>trim(@$fpost['txtspo2']),
    'TINGGI_BADAN'=>trim(@$fpost['txttb']),
    'BERAT_BADAN'=>trim(@$fpost['txtbb']),
    'IMT'=>trim(@$fpost['txtimt']),
    'NADI'=>trim(@$fpost['txtnadi']),
    'SUHU'=>trim(@$fpost['txtsuhu']),
    'PERNAFASAN'=>trim(@$fpost['txtrr']),
    'NYERI'=>@$fpost['selnyeri'],
    'SKALA_NYERI'=>@$fpost['selskala_nyeri'],
    'SKOR_NYERI'=>@$fpost['selskor_nyeri'],
    'PEMICU_NYERI'=>trim(@$fpost['txtpemicu_nyeri']),
    'MENJALAR_NYERI'=>$menjalar_nyeri,
    'KUALITAS_NYERI'=>@$fpost['selkualitas_nyeri'],
    'FAKTOR_NYERI'=>trim(@$fpost['txtfaktor_nyeri']),
    'FREKUENSI_NYERI'=>@$fpost['selfrekuensi_nyeri'],
    'LAMA_NYERI'=>trim(@$fpost['txtlama_nyeri']),
    'LOKASI_NYERI'=>trim(@$fpost['txtlokasi_nyeri']),
    'STATUS_HAMIL'=>@$fpost['selstatus_hamil'],
    'HAMIL_G'=>trim(@$fpost['txtgravida']),
    'HAMIL_P'=>trim(@$fpost['txtpenanda']),
    'HAMIL_AB'=>trim(@$fpost['txtabortus']),
    'USIA_KEHAMILAN'=>trim(@$fpost['txtusia_kehamilan']),
    'HPHT'=>trim(@$fpost['txthpht']),
    'LUKA_OPERASI'=>$luka_operasi,
    'LAIN_LAIN'=>@$fpost['txtlainlain'],
    'PEMERIKSAAN_PENUNJANG'=>@$fpost['txtpenunjang'],
    'KETERGANTUNGAN'=>trim(@$fpost['selketergantungan']),
    'SIKLUS_KEMOTERAPI'=>trim(@$fpost['txtsikluskemo']),
    'PENUNJANG_PENDUKUNG'=>$penunjang_pendukung,
    'RIWAYAT_OPERASI'=>$riwayat_operasi,
    'RIWAYAT_RADIOTERAPI'=>$riwayat_radioterapi,
    'RIWAYAT_KEMOTERAPI'=>$riwayat_kemoterapi,
    'REAKSI_KEMOTERAPI'=>$reaksi_kemoterapi,
    'MENSTRUASI'=>@$fpost['selmenstruasi'],
    'KARNOFSKY_DESKRIPSI'=>$karnofsky_deskripsi,
    'KARNOFSKY_SKOR'=>trim(@$fpost['txtkarnofsky_skor']),
    'TGL_OBAT_KEMOTERAPI'=>$tgl_obat_kemoterapi,
    'JENIS_OBAT'=>trim(@$fpost['txtjenis_obat']),
    'PEMASANGAN_ALAT'=>$pemasangan_alat,	
    'PROTOKOL_KEMOTERAPI'=>$fpost['selprotokol_kemoterapi'],
    'TEKANAN_DARAH_DIASTOLE'=>trim($fpost['txttekanan_darah_diastole']),
    'NADI_NOTE'=>trim($fpost['selnadi_note']),
    'OBYEKTIF_LAIN'=>trim(@$fpost['txtobyektif_lainnya']),
    'PENUNJANG_RADIOLOGI'=>trim(@$fpost['txtpenunjang_rad']),
    'PENUNJANG_ECG'=>trim(@$fpost['txtpenunjang_ecg']),
    'PLANNING'=>trim(@$fpost['txtplanning'])			
);	

$this->db->transBegin();
try{
    if (trim($id)=='') {
    $data_ins += ['jenis_rawat'=>'3',
    'jam_mulai'=>date_saveto_db($fpost['start_daftar']),
    'created_by'=>session()->get('idp'),
    'TGL_ASESMEN'=>date_saveto_db($fpost['txttgl_periksa']),
    'created_date'=>datenow(),
    'jam_selesai'=>datenow()
    ];
   
    // print_r($data_ins);
    // exit();
    $builder = $this->db->table('t_diagnosakep');
    $builder->insert($data_ins);
    $qmax = $this->db->query("select MAX(id_diagnosakep) as maxid from t_diagnosakep where IDXDAFTAR='".$fpost['txtidxdaftar']."' limit 1");	
    $rmax = $qmax->getResultArray();
    
    /*print_r($data_ins); print_r($data_ins_detail);
    exit();*/
    $data_ins_detail += ['ID_DIAGNOSAKEP'=>$rmax[0]['maxid']];
    $builder = $this->db->table('t_detail_diagnosakep');
    $builder->insert($data_ins_detail);
        
    } else {
    
    /* print_r($data_ins);  
    print_r($data_ins_detail); 
    exit();*/
    $data_ins += ['mod_date'=>datenow()];
    $builder = $this->db->table('t_diagnosakep');
    $builder->where('id_diagnosakep', $id);
    $builder->update($data_ins);
   
    
    /*print_r($data_upd); print_r($data_upd_detail);
    exit();*/
    
    $builder = $this->db->table('t_detail_diagnosakep');
    $builder->where('ID_DETAIL', trim($fpost['txtid_detail']));
    $builder->update($data_ins_detail);
    }
        
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>