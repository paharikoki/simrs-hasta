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
$riwayat_alergi = hand_radio_with_text(@$fpost['selalergi'],trim(@$fpost['txtalergi']),'1');
$masalah_sosial = hand_radio_with_text(@$fpost['selsosial'],trim(@$fpost['txtsosial']),'1');
$masalah_spiritual = hand_radio_with_text(@$fpost['selspiritual'],trim(@$fpost['txtspiritual']),'1');
$masalah_bahasa = hand_radio_with_text(@$fpost['selbahasa'],trim(@$fpost['txtbahasa']),'1');
$masalah_ekonomi = hand_radio_with_text(@$fpost['selekonomi'],trim(@$fpost['txtekonomi']),'1');
$masalah_psikologi = hand_radio_with_text(@$fpost['selpsikologis'],trim(@$fpost['txtpsikologis']),'1');
$masalah_keyakinan = hand_radio_with_text(@$fpost['selkeyakinan'],trim(@$fpost['txtkeyakinan']),'1');
$diagkhusus = hand_checkbox_with_text(@$fpost['seldiagkhusus'],@$fpost['txtseldiagkhusus']);
$batuk = hand_radio_with_text(@$fpost['selbatuk'],trim(@$fpost['txtbatuk']),'2');
$endema = hand_radio_with_text(@$fpost['selendema'],trim(@$fpost['txtendema']),'1');
$luka_operasi = hand_radio_with_text(@$fpost['sellukaoperasi'],trim(@$fpost['txtlukaoperasi']),'1');
$luka_kronis= hand_radio_with_text(@$fpost['sellukakronis'],trim(@$fpost['sellukakronis']),'1'); 
$edukasi = hand_checkbox_with_text(@$fpost['seledukasi'],@$fpost['txtseledukasi']);
$berkas_dibawa = hand_checkbox_with_text(@$fpost['selberkas'],@$fpost['txtselberkas']);
$menjalar_nyeri =  hand_radio_with_text(@$fpost['selmenjalar_nyeri'],trim(@$fpost['txtmenjalar_nyeri']),'1');
$jenis_layanan = @$fpost['seljenis_pelayanan'];
$transportasi_pulang =  hand_radio_with_text(@$fpost['seltransportasi_pulang'],trim(@$fpost['txttransportasi_pulang']),'Lainnya');
$warna_gelang_penanda =  hand_checkbox(@$fpost['selwarna_gelang_penanda']);
$jenis_rawat = 2;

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
    'SPESIALIS_IGD'=>$jenis_layanan,
    'jenis_rawat'=>$jenis_rawat
);	

$data_ins_detail = array(
    'KASUS_BL'=>1,
    'ANAMNESIS'=>trim(addslashes($fpost['txtkeluhan_utama'])),
    'AUTO_ANAMNESIS'=>@$fpost['selauto_anamnesis'],
    'HETERO_ANAMNESIS'=>@$fpost['selhetero_anamnesis'],
    'HETERO_ANAMNESIS_DARI'=>@$fpost['txthetero_dari'],
    'HETERO_ANAMNESIS_HUBUNGAN'=>@$fpost['txthetero_hubungan'],
    'CARA_MASUK'=>@$fpost['selcaramasuk'],
    'RIWAYAT_PENYAKIT'=>trim(addslashes(@$fpost['txtriwayat_penyakit'])),
    'RIWAYAT_PENGOBATAN'=>trim(addslashes(@$fpost['txtriwayat_obat'])),
    'RIWAYAT_ALERGI'=>$riwayat_alergi,
    'RESIKO_JATUH'=>'',
    'RESIKO_JATUH_1'=>@$fpost['selresiko_jatuh_1'],
    'RESIKO_JATUH_2'=>@$fpost['selresiko_jatuh_2'],
    'RESIKO_JATUH_SKOR'=>$fpost['txtresiko_jatuh_skor'],
    'BB_LAHIR'=>trim($fpost['txtbb_lahir']),	
    'EVALUASI_S'=>trim(addslashes(@$fpost['txtsubyektif'])),
    'EVALUASI_O'=>trim(addslashes(@$fpost['txtobyektif'])),
    'EVALUASI_A'=>trim(addslashes(@$fpost['txtasesmen'])),
    'EVALUASI_P'=>trim(addslashes(@$fpost['txtplanning'])),
    'NIP_PERAWAT'=>session()->get('idp'),
    'GCS'=>trim(@$fpost['txtgcs']),
    'TEKANAN_DARAH'=>trim(@$fpost['txttekanan_darah']),
    'TEKANAN_DARAH_DIASTOLE'=>trim(@$fpost['txttekanan_darah_diastole']),
    'SPO2'=>trim(@$fpost['txtspo2']),
    'TINGGI_BADAN'=>trim(@$fpost['txttb']),
    'BERAT_BADAN'=>trim(@$fpost['txtbb']),
    'IMT'=>trim(@$fpost['txtimt']),
    'NADI'=>trim(@$fpost['txtnadi']),
    'NADI_NOTE'=>trim(@$fpost['selnadi_note']),
    'SUHU'=>trim(@$fpost['txtsuhu']),
    'PERNAFASAN'=>trim(@$fpost['txtrr']),
    'GDS'=>trim(@$fpost['txtgds']),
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
    'SKOR_CPOT'=>trim(@$fpost['selskor_cpot']),
    'FLACC_WAJAH'=>trim(@$fpost['selflacc_1']),
    'FLACC_KAKI'=>trim(@$fpost['selflacc_2']),
    'FLACC_AKTIFITAS'=>trim(@$fpost['selflacc_3']),
    'FLACC_MENANGIS'=>trim(@$fpost['selflacc_4']),
    'FLACC_BERSUARA'=>trim(@$fpost['selflacc_5']),
    'FLACC_SKOR'=>trim(@$fpost['txtskor_flacc']),
    'RESIKO_MALNUTRISI_1'=>@$fpost['selgizi_1'],
    'RESIKO_MALNUTRISI_2'=>@$fpost['selgizi_2'],
    'RESIKO_MALNUTRISI_3'=>@$fpost['selgizi_3'],
    'RESIKO_MALNUTRISI_4'=>'',
    'RESIKO_MALNUTRISI_PENYAKIT'=>$diagkhusus,
    'RESIKO_MALNUTRISI_SKOR'=>$fpost['txtgizi_skor'],
    'MASALAH_SOSIAL'=>$masalah_sosial,
    'MASALAH_SPIRITUAL'=>$masalah_spiritual,
    'MASALAH_BAHASA'=>$masalah_bahasa,
    'MASALAH_EKONOMI'=>$masalah_ekonomi,
    'MASALAH_PSIKOLOGI'=>$masalah_psikologi,
    'MASALAH_KEYAKINAN'=>$masalah_keyakinan,
    'RIWAYAT_KELAHIRAN'=>@$fpost['selriwayat_kelahiran'],
    'BB_LAHIR'=>trim(@$fpost['txtbb_lahir']),
    'STATUS_HAMIL'=>@$fpost['selstatus_hamil'],
    'HAMIL_G'=>trim(@$fpost['txtgravida']),
    'HAMIL_P'=>trim(@$fpost['txtpenanda']),
    'HAMIL_AB'=>trim(@$fpost['txtabortus']),
    'USIA_KEHAMILAN'=>trim(@$fpost['txtusia_kehamilan']),
    'HPHT'=>trim(@$fpost['txthpht']),
    'JALAN_NAFAS'=>@$fpost['seljalan_nafas'],
    'POLA_NAFAS'=>@$fpost['selpolanafas'],
    'SIRKULASI'=>@$fpost['selsirkulasi'],
    'AKRAL'=>@$fpost['selakral'],
    'LAIN_LAIN'=>trim(@$fpost['txtlainlain']),
    'PEMERIKSAAN_PENUNJANG'=>trim(@$fpost['txtpenunjang']),
    'PENUNJANG_RADIOLOGI'=>trim(@$fpost['txtpenunjang_rad']),
    'PENUNJANG_ECG'=>trim(@$fpost['txtpenunjang_ecg']),
    'EDUKASI_PASIEN'=>$edukasi,
    'BERKAS_DIBAWA'=>$berkas_dibawa,
    'KETERGANTUNGAN'=>trim($fpost['selketergantungan']),
    'RESIKO_DEKUBITUS_1'=>trim($fpost['seldekubitus_1']),		
    'RESIKO_DEKUBITUS_2'=>trim($fpost['seldekubitus_2']),		
    'RESIKO_DEKUBITUS_3'=>trim($fpost['seldekubitus_3']),		
    'RESIKO_DEKUBITUS_4'=>trim($fpost['seldekubitus_4']),		
    'RESIKO_DEKUBITUS_5'=>trim($fpost['seldekubitus_5']),		
    'LOKASI_DEKUBITUS'=>trim($fpost['txtlokasi_dekubitus']),
    'PEMASANG_GELANG_IDENTITAS'=>trim($fpost['txtpemasang_gelang_identitas']),		
    'WARNA_GELANG_IDENTITAS'=>trim($fpost['selwarna_gelang_identitas']),		
    'PEMASANG_GELANG_PENANDA'=>trim($fpost['txtpemasang_gelang_penanda']),		
    'WARNA_GELANG_PENANDA'=>$warna_gelang_penanda,		
    'TGL_EVALUASI'=>date_saveto_db(@$fpost['txttgl_evaluasi']),	
    'KONDISI_PASIEN'=>trim($fpost['txtkondisi_pasien']),		
    'GCS_AFTER'=>trim($fpost['txtgcs_after']),		
    'TEKANAN_DARAH_AFTER'=>trim($fpost['txttekanan_darah_after']),	
    'TEKANAN_DARAH_DIASTOLE_AFTER'=>trim($fpost['txttekanan_darah_diastole_after']),	
    'SUHU_AFTER'=>trim($fpost['txtsuhu_after']),		
    'NADI_AFTER'=>trim($fpost['txtnadi_after']),
    'NADI_NOTE_AFTER'=>trim($fpost['selnadi_note_after']),		
    'SPO2_AFTER'=>trim($fpost['txtspo2_after']),		
    'RR_AFTER'=>trim($fpost['txtrr_after']),		
    'NATIONAL_EWS_SCORE'=>trim($fpost['txtnational_ews_score']),		
    'PEDRIATIC_EWS_SCORE'=>trim($fpost['txtpedriatic_ews_score']),		
    'DOWN_SCORE'=>trim($fpost['txtdown_score']),
    'EVALUASI_A_AFTER'=>trim(addslashes($fpost['txtasesmen_after'])),
    'EVALUASI_P_AFTER'=>trim(addslashes($fpost['txtplanning_after'])),
    'TRANSPORTASI_PULANG'=>$transportasi_pulang,
    'JALAN_NAFAS_AFTER'=>@$fpost['seljalan_nafas_after'],
    'POLA_NAFAS_AFTER'=>@$fpost['selpolanafas_after'],
    'SIRKULASI_AFTER'=>@$fpost['selsirkulasi_after'],
    'AKRAL_AFTER'=>@$fpost['selakral_after'],
    'ALAT_PERIKSA'=>@$fpost['txtalat_periksa'],
    'LEOPOLD_I'=>trim(@$fpost['txtleopold1']),
    'LEOPOLD_II'=>trim(@$fpost['txtleopold2']),
    'LEOPOLD_III'=>trim(@$fpost['txtleopold3']),
    'LEOPOLD_IV'=>trim(@$fpost['txtleopold4']),
    'HIS'=>trim(@$fpost['txthis']),
    'TBJ'=>trim(@$fpost['txttbj']),
    'DJJ'=>trim(@$fpost['txtdjj']),
    'VV'=>trim(@$fpost['txtvv']),
    'VT'=>trim(@$fpost['txtvt'])
  
);	

$this->db->transBegin();
try{
    if (trim($id)=='') {
        $data_ins+= ['jenis_rawat'=>$jenis_rawat,
        'jam_mulai'=>date_saveto_db($fpost['start_daftar']),
        'created_by'=>session()->get('idp'),
        'TGL_ASESMEN'=>date_saveto_db($fpost['txttgl_periksa']),
        'created_date'=>datenow(),
        'jam_selesai'=>datenow()];
    
    // print_r($data_ins);
    // exit();
    $builder = $this->db->table('t_diagnosakep');
    $builder->insert($data_ins);
    
    
    $qmax = $this->db->query("select MAX(id_diagnosakep) as maxid from t_diagnosakep where IDXDAFTAR='".$fpost['txtidxdaftar']."' limit 1");	
    $rmax = $qmax->getResultArray();
    
    /*print_r($data_ins); print_r($data_ins_detail);
    exit();*/
    $data_ins_detail +=['ID_DIAGNOSAKEP'=>$rmax[0]['maxid']];
    $builder = $this->db->table('t_detail_diagnosakep');
    $builder->insert($data_ins_detail);
    
        
    } else {
    
    /* print_r($data_ins);  print_r($data_ins_detail); 
    exit();*/
    $data_ins+= ['mod_date'=>datenow()];
    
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