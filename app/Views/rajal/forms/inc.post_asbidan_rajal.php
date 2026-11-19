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
$riwayat_alergi = hand_radio_with_text($fpost['selalergi'],trim($fpost['txtalergi']),'1');
$masalah_sosial = hand_radio_with_text(@$fpost['selsosial'],trim(@$fpost['txtsosial']),'1');
$masalah_spiritual = hand_radio_with_text(@$fpost['selspiritual'],trim(@$fpost['txtspiritual']),'1');
$masalah_bahasa = hand_radio_with_text(@$fpost['selbahasa'],trim(@$fpost['txtbahasa']),'1');
$masalah_ekonomi = hand_radio_with_text(@$fpost['selekonomi'],trim(@$fpost['txtekonomi']),'1');
$masalah_psikologi = hand_radio_with_text(@$fpost['selpsikologis'],trim(@$fpost['txtpsikologis']),'1');
$masalah_keyakinan = hand_radio_with_text(@$fpost['selkeyakinan'],trim(@$fpost['txtkeyakinan']),'1');
$riwayat_kontrasepsi = hand_checkbox_with_text(@$fpost['selriwayat_kontrasepsi'],@$fpost['txtselriwayat_kontrasepsi']);
$diagkhusus = hand_checkbox_with_text(@$fpost['seldiagkhusus'],@$fpost['txtseldiagkhusus']);
$edukasi = hand_checkbox_with_text(@$fpost['seledukasi'],@$fpost['txtseledukasi']);
$berkas_dibawa = hand_checkbox_with_text(@$fpost['selberkas'],@$fpost['txtselberkas']);
$menjalar_nyeri =  hand_radio_with_text(@$fpost['selmenjalar_nyeri'],trim(@$fpost['txtmenjalar_nyeri']),'1');
$tindak_lanjut = @$fpost['seltindaklanjut'];
$alasan_tindak_lanjut = @$fpost['alasan_rujuk'];
$catatan_tindak_lanjut = trim(@$fpost['txtcatatan_tindak_lanjut']);
$kebutuhan_pelayanan = hand_checkbox(@$fpost['selkeb_pelayanan']);
$kdpolyrujuk=@$fpost['selklinikrujuk'];
$dpjp_ranap=@$fpost['seldokter_ranap'];
$tgl_kontrol = (@$fpost['txttgl_kontrol']!='')?date_saveto_db(@$fpost['txttgl_kontrol'],1):'';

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
    'DIAGNOSIS_KEB'=>trim(@$fpost['txtdiagnosis_keb']),
    // 'TINDAK_LANJUT'=>$tindak_lanjut,
    // 'ALASAN_TINDAK_LANJUT'=>$alasan_tindak_lanjut,
    // 'CATATAN_TINDAK_LANJUT'=>$catatan_tindak_lanjut,
    // 'KEBUTUHAN_PELAYANAN'=>$kebutuhan_pelayanan,
    // 'KDPOLYRUJUK'=>$kdpolyrujuk,
    // 'DPJP_RANAP'=>$dpjp_ranap,
    'TGL_KONTROL'=>date_saveto_db(@$fpost['txttgl_kontrol'],1)
);	

$data_ins_detail = array(
    'KASUS_BL'=>$fpost['seljenis_kasus'],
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
    'RESIKO_JATUH_SKOR'=>@$fpost['txtresiko_jatuh_skor'],
    // 'EVALUASI_S'=>trim(addslashes($fpost['txtsubyektif'])),
    // 'EVALUASI_O'=>trim(addslashes($fpost['txtobyektif'])),
    // 'EVALUASI_A'=>trim(addslashes($fpost['txtasesmen'])),
    // 'EVALUASI_P'=>trim(addslashes($fpost['txtplanning'])),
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
    'RESIKO_MALNUTRISI_1'=>@$fpost['selgizi_1'],
    'RESIKO_MALNUTRISI_2'=>@$fpost['selgizi_2'],
    'RESIKO_MALNUTRISI_3'=>@$fpost['selgizi_3'],
    'RESIKO_MALNUTRISI_4'=>'',
    'RESIKO_MALNUTRISI_PENYAKIT'=>$diagkhusus,
    'RESIKO_MALNUTRISI_SKOR'=>@$fpost['txtgizi_skor'],
    'MASALAH_SOSIAL'=>$masalah_sosial,
    'MASALAH_SPIRITUAL'=>$masalah_spiritual,
    'MASALAH_BAHASA'=>$masalah_bahasa,
    'MASALAH_EKONOMI'=>$masalah_ekonomi,
    'MASALAH_PSIKOLOGI'=>$masalah_psikologi,
    'MASALAH_KEYAKINAN'=>$masalah_keyakinan,
    'LAIN_LAIN'=>@$fpost['txtlainlain'],
    'PEMERIKSAAN_PENUNJANG'=>@$fpost['txtpenunjang'],
    'EDUKASI_PASIEN'=>$edukasi,
    'BERKAS_DIBAWA'=>$berkas_dibawa,
    'BERKAS_KETERANGAN'=>trim(@$fpost['txtketberkas']),
    'KETERGANTUNGAN'=>trim(@$fpost['selketergantungan']),
    'BB_SEBELUM_HAMIL'=>trim(@$fpost['txtbb_sebelumnya']),
    'SPR_1'=>trim(@$fpost['selspr1']),
    'SPR_2'=>trim(@$fpost['selspr2']),
    'SPR_3'=>trim(@$fpost['selspr3']),
    'SPR_4'=>trim(@$fpost['selspr4']),
    'SPR_5'=>trim(@$fpost['selspr5']),
    'SPR_6'=>trim(@$fpost['selspr6']),
    'SPR_7'=>trim(@$fpost['selspr7']),
    'SPR_8'=>trim(@$fpost['selspr8']),
    'SPR_9'=>trim(@$fpost['selspr9']),
    'SPR_10'=>trim(@$fpost['selspr10']),
    'SPR_11'=>trim(@$fpost['selspr11']),
    'SPR_12'=>trim(@$fpost['selspr12']),
    'SPR_13'=>trim(@$fpost['selspr13']),
    'SPR_14'=>trim(@$fpost['selspr14']),
    'SPR_15'=>trim(@$fpost['selspr15']),
    'SPR_16'=>trim(@$fpost['selspr16']),
    'SPR_17'=>trim(@$fpost['selspr17']),
    'SPR_18'=>trim(@$fpost['selspr18']),
    'SPR_19'=>trim(@$fpost['selspr19']),
    'SPR_20'=>trim(@$fpost['selspr20']),
    'SPR_21'=>trim(@$fpost['selspr21']),
    'SPR_22'=>trim(@$fpost['selspr22']),
    'SPR_SKOR'=>trim(@$fpost['txttotal_skor_spr']),
    'SPR_KESIMPULAN'=>trim(@$fpost['txtspr_kesimpulan']),
    'RIWAYAT_KEHAMILAN_DULU'=>trim(@$fpost['txtriwayat_kehamilan_dulu']),
    'HAID_DIUSIA'=>trim(@$fpost['txthaid_diusia']),
    'HPHT'=>trim(@$fpost['txthpht']),
    'USIA_KEHAMILAN'=>trim(@$fpost['txtusia_kehamilan']),
    'POLA'=>trim(@$fpost['txtpola']),
    'MENIKAH_USIA'=>trim(@$fpost['txtmenikah_usia']),
    'MENIKAH_PERTAMA'=>trim(@$fpost['txtmenikah_pertama']),
    'NAMA_SUAMI'=>trim(@$fpost['txtnama_suami']),
    'TGL_LAHIR_SUAMI'=>trim(@$fpost['txttgl_lahir_suami']),
    'RIWAYAT_KONTRASEPSI'=>$riwayat_kontrasepsi,
    'ANC'=>trim(@$fpost['txtanc']),
    'TEMPAT'=>trim(@$fpost['txttempat']),
    'MASALAH'=>trim(@$fpost['txtmasalah_kehamilan']),
    'LEOPOLD_I'=>trim(@$fpost['txtleopold1']),
    'LEOPOLD_II'=>trim(@$fpost['txtleopold2']),
    'LEOPOLD_III'=>trim(@$fpost['txtleopold3']),
    'LEOPOLD_IV'=>trim(@$fpost['txtleopold4']),
    'HIS'=>trim(@$fpost['txthis']),
    'TBJ'=>trim(@$fpost['txttbj']),
    'DJJ'=>trim(@$fpost['txtdjj']),
    'VV'=>trim(@$fpost['txtvv']),
    'VT'=>trim(@$fpost['txtvt']),
    'TEKANAN_DARAH_DIASTOLE'=>trim(@$fpost['txttekanan_darah_diastole']),
    'NADI_NOTE'=>trim(@$fpost['selnadi_note']),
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
'created_date'=> datenow(),
'jam_selesai'=> datenow()
];
$builder = $this->db->table('t_diagnosakep');
$builder->insert($data_ins);
/*print_r($data_ins);
//exit();*/

$qmax = $this->db->query("select MAX(id_diagnosakep) as maxid from t_diagnosakep where IDXDAFTAR='".$fpost['txtidxdaftar']."' limit 1");	
$rmax = $qmax->getResultArray();

/*print_r($data_ins); print_r($data_ins_detail);
exit();*/
$data_ins_detail += ['ID_DIAGNOSAKEP'=>$rmax[0]['maxid']];
$builder = $this->db->table('t_detail_diagnosakep_bidan');
$builder->insert($data_ins_detail);
    
} else {

/* print_r($data_ins);  print_r($data_ins_detail); 
exit();*/
$data_ins += ['mod_date'=>datenow()];
$builder = $this->db->table('t_diagnosakep');
$builder->where('id_diagnosakep', $id);
$builder->update($data_ins);

/*print_r($data_upd); print_r($data_upd_detail);
exit();*/
$builder = $this->db->table('t_detail_diagnosakep_bidan');
$builder->where('ID_DETAIL', trim($fpost['txtid_detail']));
$builder->update($data_ins_detail);

}
    
$this->db->transCommit();
} catch(\Exception $e){
    $this->db->transRollback();
    return $e->getMessage();
}

?>
