<?php
$fpost = $this->request->getPost();
$id 	= trim(@$fpost['txtID']);
$idxdaftar = $fpost['txtidxdaftar'];
$idxpasien = $fpost['txtidxpasien'];
$id_kategori = ''; //hand_checkbox($fpost['askep_kategori']);
$id_diagnosis = hand_checkbox($fpost['askep_diagnosis']);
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
$menjalar_nyeri = hand_radio_with_text(@$fpost['selmenjalar_nyeri'],trim(@$fpost['txtmenjalar_nyeri']),'1'); 
$riwayat_operasi  =  hand_radio_with_text(@$fpost['selriwayat_operasi'],trim(@$fpost['txtriwayat_operasi']),'1'); 
$pernah_ranap = hand_radio_with_text(@$fpost['selpernah_ranap'],trim(@$fpost['txtpernah_ranap']),'1'); 
$selpsi1 =  hand_checkbox(@$fpost['selpsi1']);
$selpsi3 = hand_checkbox(@$fpost['selpsi3']);
$selpsi4 = hand_checkbox(@$fpost['selpsi4']);
$selpsi7 =hand_radio_with_text(@$fpost['selpsi7'],trim(@$fpost['txtpsi7']),'1'); 
$selmasalah_sosial1 =  hand_checkbox(@$fpost['selmasalah_sosial1']);
$selmasalah_spiritual2 = hand_radio_with_text(@$fpost['selmasalah_spiritual2'],trim($fpost['txtmasalah_spiritual2']),'2'); 
$selmasalah_ekonomi1 = hand_checkbox_with_text(@$fpost['selmasalah_ekonomi1'],@$fpost['txtselmasalah_ekonomi1']);
$selbreathing1 = hand_checkbox_with_text(@$fpost['selbreathing1'],@$fpost['txtselbreathing1']);
$selbreathing2 = hand_checkbox_with_text(@$fpost['selbreathing2'],@$fpost['txtselbreathing2']);
$selbreathing3 = hand_radio_with_text(@$fpost['selbreathing3'],trim(@$fpost['txtbreathing3']),'1'); 
$selbreathing4 = hand_radio_with_text(@$fpost['selbreathing4'],trim(@$fpost['txtbreathing4']),'1'); 
$selbreathing5 = hand_checkbox_with_text(@$fpost['selbreathing5'],@$fpost['txtselbreathing5']);
$selbreathing6 = hand_radio_with_text(@$fpost['selbreathing6'],trim(@$fpost['txtbreathing6']),'2'); 
$selbreathing7 = hand_radio_with_text(@$fpost['selbreathing7'],trim(@$fpost['txtbreathing7']),'1'); 
$selblood2 = hand_radio_with_text(@$fpost['selblood2'],trim(@$fpost['txtblood2']),'3'); 
$selblood12 = hand_radio_with_text(@$fpost['selblood12'],trim(@$fpost['txtblood12']),'1'); 
$selbrain2 = hand_checkbox_with_text(@$fpost['selbrain2'],@$fpost['txtselbrain2']);
$selbrain3 = hand_checkbox_with_text(@$fpost['selbrain3'],@$fpost['txtselbrain3']);
$selbrain4 = hand_checkbox_with_text(@$fpost['selbrain4'],@$fpost['txtselbrain4']);
$selbrain5 =hand_radio_with_text(@$fpost['selbrain5'],trim(@$fpost['txtbrain5']),'1'); 
$selbrain6 =hand_radio_with_text(@$fpost['selbrain6'],trim(@$fpost['txtbrain6']),'1'); 
$selbrain7 =hand_radio_with_text(@$fpost['selbrain7'],trim(@$fpost['txtbrain7']),'1'); 
$selbrain8 =hand_radio_with_text(@$fpost['selbrain8'],trim(@$fpost['txtbrain8']),'1'); 
$selbrain10 = hand_checkbox_with_text(@$fpost['selbrain10'],@$fpost['txtselbrain10']);
$selbrain17 =hand_radio_with_text(@$fpost['selbrain17'],trim(@$fpost['txtbrain17']),'1'); 
$selbrain18 =hand_radio_with_text(@$fpost['selbrain18'],trim(@$fpost['txtbrain18']),'1'); 
$selbladder1 = hand_radio_with_text(@$fpost['selbladder1'],trim(@$fpost['txtbladder1']),'1'); 
$selbladder2 = hand_radio_with_text(@$fpost['selbladder2'],trim(@$fpost['txtbladder2']),'1'); 
$selbowel1 = hand_radio_with_text(@$fpost['selbowel1'],trim(@$fpost['txtbowel1']),'0'); 
$selbowel4 = hand_checkbox_with_text(@$fpost['selbowel4'],@$fpost['txtselbowel4']);
$selbowel6 = hand_radio_with_text(@$fpost['selbowel6'],trim(@$fpost['txtbowel6']),'1'); 
$selbowel7 = hand_checkbox_with_text(@$fpost['selbowel7'],@$fpost['txtselbowel7']);
$selbowel8 = hand_checkbox_with_text(@$fpost['selbowel8'],@$fpost['txtselbowel8']);
$selbowel9 = hand_checkbox_with_text(@$fpost['selbowel9'],@$fpost['txtselbowel9']);
$selbowel10 = hand_checkbox_with_text(@$fpost['selbowel10'],@$fpost['txtselbowel10']);
$selbowel12 = hand_radio_with_text(@$fpost['selbowel12'],trim(@$fpost['txtbowel12']),'1'); 
$selbowel14 = hand_radio_with_text(@$fpost['selbowel14'],trim(@$fpost['txtbowel14']),'1'); 
$selbowel15 = hand_radio_with_text(@$fpost['selbowel15'],trim(@$fpost['txtbowel15']),'1'); 
$selbone6 = hand_radio_with_text(@$fpost['selbone6'],trim(@$fpost['txtbone6']),'1'); 
$selbone7 = hand_radio_with_text(@$fpost['selbone7'],trim(@$fpost['txtbone7']),'1'); 
$selbone8 = hand_radio_with_text(@$fpost['selbone8'],trim(@$fpost['txtbone8']),'1');
$selbone9 = hand_radio_with_text(@$fpost['selbone9'],trim(@$fpost['txtbone9']),'1');
$selrestrain1 = hand_checkbox(@$fpost['selrestrain1']);
$selrestrain3_ya = hand_checkbox(@$fpost['selrestrain3_ya']);
$selrestrain4 = hand_radio_with_text(@$fpost['selrestrain4'],trim($fpost['txtrestrain4']),'1');
$selrestrain5 = hand_radio_with_text(@$fpost['selrestrain5'],trim($fpost['txtrestrain5']),'1');
$seldisc5 = hand_checkbox_with_text(@$fpost['seldisc5'],$fpost['txtseldisc5']);
$seledukasi1 = hand_radio_with_text(@$fpost['seledukasi1'],trim($fpost['txtedukasi1']),'1');
$seledukasi2 = hand_checkbox(@$fpost['seledukasi2']);
$seledukasi6 = hand_checkbox_with_text(@$fpost['seledukasi6'],$fpost['txtseledukasi6']);
$seledukasi7 = hand_checkbox_with_text(@$fpost['seledukasi7'],$fpost['txtseledukasi7']);
$seledukasi8 = hand_radio_with_text(@$fpost['seledukasi8'],trim($fpost['txtedukasi8']),'7');
$seledukasi9 = hand_checkbox_with_text(@$fpost['seledukasi9'],$fpost['txtseledukasi9']);
$seledukasi10 = hand_checkbox_with_text(@$fpost['seledukasi10'],$fpost['txtseledukasi10']);
$idresep = is_array(@$this->request->getPost('selobat')) ? implode(',', @$this->request->getPost('selobat')) : '';
$idresep_racikan = is_array(@$this->request->getPost('selobat1')) ? implode(',', @$this->request->getPost('selobat1')) : '';
$diagkhusus = hand_checkbox_with_text(@$fpost['seldiagkhusus'],@$fpost['txtseldiagkhusus']);
$seltumbuh1 = hand_radio_with_text(@$fpost['seltumbuh1'],trim(@$fpost['txttumbuh1']),'0'); 
$seltumbuh6 = hand_checkbox_with_text(@$fpost['seltumbuh6'],@$fpost['txtseltumbuh6']);
$seltumbuh7 = hand_radio_with_text(@$fpost['seltumbuh7'],trim(@$fpost['txttumbuh7']),'1'); 
$seltumbuh8 = hand_radio_with_text(@$fpost['seltumbuh8'],trim(@$fpost['txttumbuh8']),'1'); 
$seltumbuh14 = hand_checkbox_with_text(@$fpost['seltumbuh14'],@$fpost['txtseltumbuh14']);
$seltumbuh15 = hand_radio_with_text(@$fpost['seltumbuh15'],trim(@$fpost['txttumbuh15']),'1'); 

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
    'DPJP'=>@$fpost['seldpjp'],
    'KODE_RM'=>trim($fpost['txtkode_rm'])
);

//detail
$data_ins_detail = array('ANAMNESIS'=>trim(@$fpost['txtkeluhan_utama']),
'AUTO_ANAMNESIS'=>trim(@$fpost['selauto_anamnesis']),         
'HETERO_ANAMNESIS'=>trim(@$fpost['selhetero_anamnesis']),    
'HETERO_ANAMNESIS_DARI'=>trim(@$fpost['txthetero_dari']),
'HETERO_ANAMNESIS_HUBUNGAN'=>trim(@$fpost['txthetero_hubungan']),
'CARA_MASUK'=>trim(@$fpost['selcaramasuk']),
'ASAL_MASUK' => trim(@$fpost['selasalmasuk']),
'RIWAYAT_PENYAKIT'=>trim(@$fpost['txtriwayat_penyakit']),
'RIWAYAT_PENGOBATAN'=>trim(@$fpost['txtriwayat_obat']),
'RIWAYAT_OPERASI'=>@$riwayat_operasi,
'RIWAYAT_ALERGI'=>$riwayat_alergi,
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
'TEKANAN_DARAH_DIASTOLE'=>trim(@$fpost['txttekanan_darah_diastole']),
'NADI_NOTE'=>trim(@$fpost['selnadi_note']),
'NYERI'=>trim(@$fpost['selnyeri']),
'SKALA_NYERI'=>trim(@$fpost['selskala_nyeri']),
'SKOR_NYERI'=>trim(@$fpost['selskor_nyeri']),
'PEMICU_NYERI'=>trim(@$fpost['txtpemicu_nyeri']),
'MENJALAR_NYERI'=>$menjalar_nyeri,
'KUALITAS_NYERI'=>trim(@$fpost['selkualitas_nyeri']),
'FAKTOR_NYERI'=>trim(@$fpost['txtfaktor_nyeri']),
'FREKUENSI_NYERI'=>trim(@$fpost['selfrekuensi_nyeri']),    
'LAMA_NYERI'=>trim(@$fpost['txtlama_nyeri']),
'LOKASI_NYERI'=>trim(@$fpost['txtlokasi_nyeri']),
'FLACC_WAJAH'=>trim(@$fpost['selflacc_1']),
'FLACC_KAKI'=>trim(@$fpost['selflacc_2']),
'FLACC_AKTIFITAS'=>trim(@$fpost['selflacc_3']),
'FLACC_MENANGIS'=>trim(@$fpost['selflacc_4']),
'FLACC_BERSUARA'=>trim(@$fpost['selflacc_5']),
'FLACC_SKOR'=>trim(@$fpost['txtskor_flacc']),
'RESIKO_MALNUTRISI_1'=>trim(@$fpost['selgizi_1']),
'RESIKO_MALNUTRISI_2'=>trim(@$fpost['selgizi_2']),
'RESIKO_MALNUTRISI_3'=>trim(@$fpost['selgizi_3']),
'RESIKO_MALNUTRISI_4'=>trim(@$fpost['selgizi_4']),
'RESIKO_MALNUTRISI_PENYAKIT'=>$diagkhusus,
'RESIKO_MALNUTRISI_SKOR'=>trim(@$fpost['txtgizi_skor']), 
'PEMERIKSAAN_PENUNJANG'=>trim(@$fpost['txtpenunjang']),
'PENUNJANG_RADIOLOGI'=>trim(@$fpost['txtpenunjang_rad']),
'PENUNJANG_ECG'=>trim(@$fpost['txtpenunjang_ecg']),
'LAIN_LAIN'=>trim(@$fpost['txtlainlain']),
'RESIKO_DEKUBITUS_1'=>trim(@$fpost['seldekubitus_1']),
'RESIKO_DEKUBITUS_2'=>trim(@$fpost['seldekubitus_2']),
'RESIKO_DEKUBITUS_3'=>trim(@$fpost['seldekubitus_3']),
'RESIKO_DEKUBITUS_4'=>trim(@$fpost['seldekubitus_4']),
'RESIKO_DEKUBITUS_5'=>trim(@$fpost['seldekubitus_5']),
'RESIKO_DEKUBITUS_6'=>trim(@$fpost['seldekubitus_6']),
'RESIKO_DEKUBITUS_SKOR'=>trim(@$fpost['txtdekubitus_skor']),
'SKOR_CPOT'=>trim(@$fpost['txtskor_cpot']),
'KORBAN_KEKERASAN'=>trim(@$fpost['selkorban_kekerasan']),
'PERNAH_RANAP'=>@$pernah_ranap, 
'MASALAH_PSIKOLOGIS_1' => @$selpsi1,
'MASALAH_PSIKOLOGIS_2' => trim(@$fpost['selpsi2']),
'MASALAH_PSIKOLOGIS_3' => @$selpsi3,
'MASALAH_PSIKOLOGIS_4' => @$selpsi4,
'MASALAH_PSIKOLOGIS_5' => trim(@$fpost['selpsi5']),
'MASALAH_PSIKOLOGIS_6' => trim(@$fpost['selpsi6']),
'MASALAH_PSIKOLOGIS_7' => @$selpsi7,
'MASALAH_PSIKOLOGIS_8' => trim(@$fpost['txtpsi8']),
'MASALAH_SOSIAL_1' => $selmasalah_sosial1,
'MASALAH_SOSIAL_2' => trim(@$fpost['txtmasalah_sosial2']),
'MASALAH_SOSIAL_3' => trim(@$fpost['selmasalah_sosial3']),
'MASALAH_SOSIAL_4' => trim(@$fpost['txtmasalah_sosial4']),
'MASALAH_SPIRITUAL_1' => trim(@$fpost['selmasalah_spiritual1']),
'MASALAH_SPIRITUAL_2' => @$selmasalah_spiritual2,
'MASALAH_SPIRITUAL_3' => trim(@$fpost['selmasalah_spiritual3']),
'MASALAH_SPIRITUAL_4' => trim(@$fpost['txtmasalah_spiritual4']),
'MASALAH_SPIRITUAL_5' => trim(@$fpost['txtmasalah_spiritual5']),
'MASALAH_EKONOMI_1' => @$selmasalah_ekonomi1,
'MASALAH_EKONOMI_2'  => trim(@$fpost['selmasalah_ekonomi2']),
'MASALAH_BUDAYA_1' => trim(@$fpost['txtbudaya1']),
'MASALAH_BUDAYA_2' => trim(@$fpost['txtbudaya2']),
'BREATHING_1' => @$selbreathing1,
'BREATHING_2' => @$selbreathing2,
'BREATHING_3' => @$selbreathing3,
'BREATHING_4' => @$selbreathing4,
'BREATHING_5' => @$selbreathing5,
'BREATHING_6' => @$selbreathing6,
'BREATHING_7' => @$selbreathing7,
'BREATHING_8' => trim(@$fpost['selbreathing8']),       
'BLOOD_1' => trim(@$fpost['selblood1']),
'BLOOD_2' => @$selblood2,
'BLOOD_3' => trim(@$fpost['selblood3']),
'BLOOD_4' => trim(@$fpost['selblood4']),
'BLOOD_5' => trim(@$fpost['selblood5']),
'BLOOD_6' => trim(@$fpost['selblood6']),
'BLOOD_7' => trim(@$fpost['selblood7']),
'BLOOD_8' => trim(@$fpost['selblood8']),
'BLOOD_9' => trim(@$fpost['selblood9']),
'BLOOD_10' => trim(@$fpost['selblood10']),
'BLOOD_11'  => trim(@$fpost['selblood11']),
'BLOOD_12'  => @$selblood12,
'BRAIN_1' => trim(@$fpost['txtbrain1']),
'BRAIN_2' => @$selbrain2,
'BRAIN_3' => @$selbrain3,
'BRAIN_4' => @$selbrain4,
'BRAIN_5' => @$selbrain5,
'BRAIN_6' => @$selbrain6,
'BRAIN_7' => @$selbrain7,
'BRAIN_8' => @$selbrain8,
'BRAIN_9' => trim(@$fpost['selbrain9']),
'BRAIN_10' => @$selbrain10,
'BRAIN_11' => trim(@$fpost['selbrain11']),
'BRAIN_12' => trim(@$fpost['selbrain12']),
'BRAIN_13' => trim(@$fpost['selbrain13']),
'BRAIN_14' => trim(@$fpost['selbrain14']),
'BRAIN_15' => trim(@$fpost['selbrain15']),
'BRAIN_16' => trim(@$fpost['selbrain16']),
'BRAIN_17' => @$selbrain17,   
'BRAIN_18' => @$selbrain18,
'BLADDER_1' => @$selbladder1,
'BLADDER_2' => @$selbladder2,
'BLADDER_3' => trim(@$fpost['selbladder3']),
'BLADDER_4' => trim(@$fpost['txtbladder4']),
'BLADDER_5' => trim(@$fpost['txtbladder5']),
'BOWEL_1' => @$selbowel1,
'BOWEL_2' => trim(@$fpost['txtbowel2']),
'BOWEL_3' => trim(@$fpost['txtbowel3']),
'BOWEL_4' => @$selbowel4,
'BOWEL_5' => trim(@$fpost['txtbowel5']),
'BOWEL_6' => @$selbowel6,
'BOWEL_7' => @$selbowel7,
'BOWEL_8' => @$selbowel8,
'BOWEL_9' => @$selbowel9,
'BOWEL_10' => @$selbowel10,
'BOWEL_11' => trim(@$fpost['txtbowel11']),
'BOWEL_12' => @$selbowel12,
'BOWEL_13' => trim(@$fpost['txtbowel13']),
'BOWEL_14' => @$selbowel14,
'BOWEL_15' => @$selbowel15,
'BONE_1' => trim(@$fpost['selbone1']),
'BONE_2' => trim(@$fpost['selbone2']),
'BONE_3' => trim(@$fpost['txtbone3']),
'BONE_3_1' => trim(@$fpost['txtbone3_1']),
'BONE_3_2' => trim(@$fpost['txtbone3_2']),
'BONE_3_3' => trim(@$fpost['txtbone3_3']),
'BONE_4' => trim(@$fpost['selbone4']),
'BONE_5' => trim(@$fpost['selbone5']),
'BONE_6' => @$selbone6,
'BONE_7' => @$selbone7,
'BONE_8' => @$selbone8,
'BONE_9' => @$selbone9,
'BONE_10' => trim(@$fpost['selbone10']),
'GDS'=>trim(@$fpost['txtgds'])
);

$data_ins_detail_2 = array('RISIKO_INFEKSIUS' => trim(@$fpost['selrisiko_infeksius']),
'ENDOKRIN_1' => trim(@$fpost['selendokrin1']),
'ENDOKRIN_2' => trim(@$fpost['selendokrin2']),
'ENDOKRIN_3' => trim(@$fpost['selendokrin3']),
'ENDOKRIN_4' => trim(@$fpost['selendokrin4']),
'HYGIENE_1' => trim(@$fpost['txthygiene1']),
'HYGIENE_2' => trim(@$fpost['txthygiene2']),
'HYGIENE_3' => trim(@$fpost['txthygiene3']),
'HYGIENE_4' => trim(@$fpost['txthygiene4']),
'HYGIENE_5' => trim(@$fpost['txthygiene5']),
'HYGIENE_6' => trim(@$fpost['selhygiene6']),
'BARTHEL_1' => trim(@$fpost['selbarthel_1']),
'BARTHEL_2' => trim(@$fpost['selbarthel_2']),
'BARTHEL_3' => trim(@$fpost['selbarthel_3']),
'BARTHEL_4' => trim(@$fpost['selbarthel_4']),
'BARTHEL_5' => trim(@$fpost['selbarthel_5']),
'BARTHEL_6' => trim(@$fpost['selbarthel_6']),
'BARTHEL_7' => trim(@$fpost['selbarthel_7']),
'BARTHEL_8' => trim(@$fpost['selbarthel_8']),
'BARTHEL_9' => trim(@$fpost['selbarthel_9']),
'BARTHEL_10' => trim(@$fpost['selbarthel_10']),
'BARTHEL_SKOR' => trim(@$fpost['txtbarthel_skor']),
'MORSEFALL_1' => trim(@$fpost['selmorse_1']),
'MORSEFALL_2' => trim(@$fpost['selmorse_2']),
'MORSEFALL_3' => trim(@$fpost['selmorse_3']),
'MORSEFALL_4' => trim(@$fpost['selmorse_4']),
'MORSEFALL_5' => trim(@$fpost['selmorse_5']),
'MORSEFALL_6' => trim(@$fpost['selmorse_6']),
'MORSEFALL_SKOR' => trim(@$fpost['txtmorse_skor']),
'RISIKO_INFEKSIUS' => trim(@$fpost['selrisiko_infeksius']),
'RESTRAIN_1' => @$selrestrain1, 
'RESTRAIN_2' => trim(@$fpost['selrestrain2']),
'RESTRAIN_3' =>  trim(@$fpost['selrestrain3']),
'RESTRAIN_3_YA' => @$selrestrain3_ya,
'RESTRAIN_4' => @$selrestrain4,
'RESTRAIN_5' => @$selrestrain5,
'EWS_1' => trim(@$fpost['txtews_1']),
'EWS_2' => trim(@$fpost['txtews_2']),
'EWS_3' => trim(@$fpost['txtews_3']),
'EWS_4' => trim(@$fpost['txtews_4']),
'EWS_5' => trim(@$fpost['txtews_5']),
'EWS_6' => trim(@$fpost['txtews_6']),
'EWS_7' => trim(@$fpost['txtews_7']),
'EWS_8' => trim(@$fpost['txtews_8']),
'EWS_9' => trim(@$fpost['txtews_9']),
'EWS_SKOR' => trim(@$fpost['txtews_skor']),
'DISCPLAN_1' => trim(@$fpost['seldisc1']),
'DISCPLAN_2' => trim(@$fpost['seldisc2']),
'DISCPLAN_3' => trim(@$fpost['seldisc3']),
'DISCPLAN_4' => trim(@$fpost['seldisc4']),
'DISCPLAN_5' => @$seldisc5,
'EDUKASI_1' => @$seledukasi1,
'EDUKASI_2' => @$seledukasi2,
'EDUKASI_3' => trim(@$fpost['seledukasi3']),
'EDUKASI_4' => trim(@$fpost['seledukasi4']),  
'EDUKASI_5' => trim(@$fpost['seledukasi5']),
'EDUKASI_6' => @$seledukasi6,
'EDUKASI_7' => @$seledukasi7,
'EDUKASI_8' => @$seledukasi8,
'EDUKASI_9' => @$seledukasi9,
'EDUKASI_10' => @$seledukasi10,
'HUMTY_1' => trim(@$fpost['selhumty_1']),
'HUMTY_2' => trim(@$fpost['selhumty_2']),
'HUMTY_3' => trim(@$fpost['selhumty_3']),
'HUMTY_4' => trim(@$fpost['selhumty_4']),
'HUMTY_5' => trim(@$fpost['selhumty_5']),
'HUMTY_6' => trim(@$fpost['selhumty_6']),
'HUMTY_7' => trim(@$fpost['selhumty_7']),
'HUMTY_SKOR' => trim(@$fpost['txthumty_skor']),
'TUMBUHKEMBANG_1'=>@$seltumbuh1,
'TUMBUHKEMBANG_2'=>trim(@$fpost['seltumbuh2']),
'TUMBUHKEMBANG_3'=>trim(@$fpost['txttumbuh3']),
'TUMBUHKEMBANG_4'=>trim(@$fpost['txttumbuh4']),
'TUMBUHKEMBANG_5'=>trim(@$fpost['seltumbuh5']),
'TUMBUHKEMBANG_6'=>@$seltumbuh6,
'TUMBUHKEMBANG_7'=>@$seltumbuh7,
'TUMBUHKEMBANG_8'=>@$seltumbuh8,
'TUMBUHKEMBANG_9'=>trim(@$fpost['txttumbuh9']),
'TUMBUHKEMBANG_10'=>trim(@$fpost['txttumbuh10']),
'TUMBUHKEMBANG_11'=>trim(@$fpost['txttumbuh11']),
'TUMBUHKEMBANG_12'=>trim(@$fpost['txttumbuh12']),
'TUMBUHKEMBANG_13'=>trim(@$fpost['txttumbuh13']),
'TUMBUHKEMBANG_14'=>@$seltumbuh14,
'TUMBUHKEMBANG_15'=>@$seltumbuh15,
'BAHASA_DAERAH' => trim(@$fpost['txtbahasa_daerah']),
'BAHASA_LAIN' => trim(@$fpost['txtbahasa_lain']),
'NAMA_PENERIMA_EDUKASI' => trim(@$fpost['txtnama_penerima_edukasi']),
'TGL_DPJP' => date_saveto_db(trim(@$fpost['txttgl_lapor_dpjp'])),
'IDRESEP'=>@$idresep,
'IDRESEP_RACIKAN'=>@$idresep_racikan
);


$this->db->transBegin();
try {
if ($id=='') {
    $data_ins+=[
        'jenis_rawat'=>4,
        'jam_mulai'=>date_saveto_db($fpost['txttgl_asesmen']),
        'created_by'=>session()->get('idp'),
        'TGL_ASESMEN'=>date_saveto_db($fpost['txttgl_asesmen']),
        'created_date'=>datenow(),
        'jam_selesai'=>datenow()
       ];

    // print_r($data_ins);
    // exit();
    $this->db->table('t_diagnosakep_ranap')->insert($data_ins);
    $qmax = $this->db->query("select MAX(id_diagnosakep) as maxid from t_diagnosakep_ranap where IDXDAFTAR='".$fpost['txtidxdaftar']."' 
    and KODE_RM='".trim($fpost['txtkode_rm'])."' and STATUSID='1' limit 1");	
    $rmax = $qmax->getResultArray();
    
    // print_r($data_ins); print_r($data_ins_detail);
    // exit();
    
    $data_ins_detail+=['ID_DIAGNOSAKEP'=>$rmax[0]['maxid']];  
    $data_ins_detail_2+=['ID_DIAGNOSAKEP'=>$rmax[0]['maxid']];  
    $this->db->table('t_detail_diagnosakep_ranap')->insert($data_ins_detail);
    $this->db->table('t_detail_diagnosakep_ranap_2')->insert($data_ins_detail_2);
} else {
   
   // print_r($data_ins);  print_r($data_ins_detail); 
	// exit();
    $data_ins +=['mod_date'=>datenow()];
    $this->db->table('t_diagnosakep_ranap')->where('id_diagnosakep', $id)->update($data_ins);
//  print_r($data_ins); print_r($data_ins_detail); print_r($data_ins_detail_2);
// exit();
    
    $this->db->table('t_detail_diagnosakep_ranap')->where('ID_DETAIL', trim($fpost['txtid_detail']))->update($data_ins_detail);	
    $this->db->table('t_detail_diagnosakep_ranap_2')->where('ID_DIAGNOSAKEP', $id)->update($data_ins_detail_2);
}
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>