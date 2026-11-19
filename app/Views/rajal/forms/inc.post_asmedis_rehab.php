<?php
$fpost = $this->request->getPost();
$id 	= $fpost['txtID'];
$idxdaftar = $fpost['txtidxdaftar'];
$idxpasien = $fpost['txtidxpasien'];
$riwayat_alergi = hand_radio_with_text(@$fpost['selalergi'],trim(@$fpost['txtalergi']),'1');
$kesadaran = hand_checkbox_with_text(@$fpost['selkesadaran'],@$fpost['txtselkesadaran']);
$menjalar_nyeri =  hand_radio_with_text(@$fpost['selmenjalar_nyeri'],trim(@$fpost['txtmenjalar_nyeri']),'1');

$tindak_lanjut = $fpost['seltindaklanjut'];
$alasan_tindak_lanjut = @$fpost['alasan_rujuk'];
$catatan_tindak_lanjut = trim(@$fpost['txtcatatan_tindak_lanjut']);
$kebutuhan_pelayanan = hand_checkbox(@$fpost['selkeb_pelayanan']);
$kdpolyrujuk=@$fpost['selklinikrujuk'];
$kdpolykontrol=@$fpost['selklinikkontrol'];
$dpjp_ranap=@$fpost['seldokter_ranap'];
$tgl_kontrol = (trim(@$fpost['txttgl_kontrol'])=='')?NULL:date_saveto_db(@$fpost['txttgl_kontrol'],1);

$jumlah_item_1 = $fpost['jumlah_item_1'];
$jumlah_item_2 = $fpost['jumlah_item_2'];
// $jumlah_item_3 = $fpost['jumlah_item_3'];
// $jumlah_item_4 = $fpost['jumlah_item_4'];

$jumlah1 = $jumlah_item_1+1;
$jumlah2 = $jumlah_item_2+1;
// $jumlah3 = $jumlah_item_3+1;
// $jumlah4 = $jumlah_item_4+1;

$icd10_kode1 =$icd10_kode2='';
$diagnosa_medis1 =$diagnosa_medis2='';
for ($i=1;$i<=10;$i++) {
  ${"icd10_kode$i"} = $this->request->getPost('txticd10_kode_'.$i.'') ? $this->request->getPost('txticd10_kode_'.$i.'') : ''; 
  ${"diagnosa_medis$i"} = $this->request->getPost('txticd10x_'.$i.'') ? $this->request->getPost('txticd10x_'.$i.'') : ''; 
}
 
 
$icd9_kode1 =$icd9_kode2='';
$nama_icd91 = $nama_icd92='';
for ($i=1;$i<=10;$i++) {	    	
${"icd9_kode$i"} =  $this->request->getPost('txticd9_kode_'.$i.'') ? $this->request->getPost('txticd9_kode_'.$i.'') : '';        
${"nama_icd9$i"} = $this->request->getPost('txticd9x_'.$i.'') ? $this->request->getPost('txticd9x_'.$i.'') : '';  
}

@$penyakit_akibat_kerja = hand_radio_with_text(@$fpost['selpenyakit_akibat_kerja'],trim(@$fpost['txtpenyakit_akibat_kerja']),'1');

$khash = @$fpost['txtkhash'];

$data_ins = array(  
    'IDXDAFTAR'=>$idxdaftar,
    'IDXPASIEN'=>$idxpasien,
    'KDPOLY'=>$fpost['txtidkamar'],
    'DPJP'=>$fpost['dokter'],
    'AUTO_ANAMNESIS'=>trim(@$fpost['selauto_anamnesis']),
    'HETERO_ANAMNESIS'=>trim(@$fpost['selhetero_anamnesis']),
    'HETERO_ANAMNESIS_DARI'=>trim(@$fpost['txthetero_dari']),
    'HETERO_ANAMNESIS_HUBUNGAN'=>trim(@$fpost['txthetero_hubungan']),
    'ICD_CODE'=>$icd10_kode1,
    'ICD_10DOK'=>$icd10_kode1,
    'ICD_10DOK2'=>$icd10_kode2,
    'ICD_10DOK3'=>$icd10_kode3,
    'ICD_10DOK4'=>$icd10_kode4,
    'ICD_10DOK5'=>$icd10_kode5,
    'ICD_10DOK6'=>$icd10_kode6,
    'ICD_10DOK7'=>$icd10_kode7,
    'ICD_10DOK8'=>$icd10_kode8,
    'ICD_10DOK9'=>$icd10_kode9,
    'ICD_10DOK10'=>$icd10_kode10,
    'ICD_9DOK'=>$icd9_kode1,
    'ICD_9DOK2'=>$icd9_kode2,
    'ICD_9DOK3'=>$icd9_kode3,
    'ICD_9DOK4'=>$icd9_kode4,
    'ICD_9DOK5'=>$icd9_kode5,
    'ICD_9DOK6'=>$icd9_kode6,
    'ICD_9DOK7'=>$icd9_kode7,
    'ICD_9DOK8'=>$icd9_kode8,
    'ICD_9DOK9'=>$icd9_kode9,
    'ICD_9DOK10'=>$icd9_kode10,
    'DIAGNOSA_MEDIS'=>$diagnosa_medis1,
    'DIAGNOSA_MEDIS2'=>$diagnosa_medis2,
    'DIAGNOSA_MEDIS3'=>$diagnosa_medis3,
    'DIAGNOSA_MEDIS4'=>$diagnosa_medis4,
    'DIAGNOSA_MEDIS5'=>$diagnosa_medis5,
    'DIAGNOSA_MEDIS6'=>$diagnosa_medis6,
    'DIAGNOSA_MEDIS7'=>$diagnosa_medis7,
    'DIAGNOSA_MEDIS8'=>$diagnosa_medis8,
    'DIAGNOSA_MEDIS9'=>$diagnosa_medis9,
    'DIAGNOSA_MEDIS10'=>$diagnosa_medis10, 
    'NAMA_ICD9'=>$nama_icd91,
    'NAMA_ICD92'=>$nama_icd92,
    'NAMA_ICD93'=>$nama_icd93,
    'NAMA_ICD94'=>$nama_icd94,
    'NAMA_ICD95'=>$nama_icd95,
    'NAMA_ICD96'=>$nama_icd96,
    'NAMA_ICD97'=>$nama_icd97,
    'NAMA_ICD98'=>$nama_icd98,
    'NAMA_ICD99'=>$nama_icd99,
    'NAMA_ICD910'=>$nama_icd910,  
    'TGL_KONTROL'=>$tgl_kontrol,	
    'TINDAK_LANJUT'=>$tindak_lanjut,
    'ALASAN_TINDAK_LANJUT'=>$alasan_tindak_lanjut,
    'CATATAN_TINDAK_LANJUT'=>$catatan_tindak_lanjut,
    'KEBUTUHAN_PELAYANAN'=>$kebutuhan_pelayanan,
    'KDPOLYRUJUK'=>$kdpolyrujuk,
    'DPJP_RANAP'=>$dpjp_ranap,
    'KDDOKTER_RUJUK_KLINIK'=>@$fpost['seldokterrujuk'],
    'CLINICAL_IMPRESSION'=>trim(@$fpost['selclinical_impression']),
     'SARAN_DIET'=>trim(@$fpost['txtsaran_diet']),
    'KODE_RM'=>@$fpost['txtkode_rm'],
    'STATUSID'=>1
);	

$data_ins_detail = array(
    'KASUS_BL'=>$fpost['seljenis_kasus'],
    'KELUHAN_UTAMA'=>trim(addslashes($fpost['txtkeluhan_utama'])),
    'RIWAYAT_PENYAKIT'=>trim(addslashes(@$fpost['txtriwayat_penyakit'])),
    'RIWAYAT_PENGOBATAN'=>trim(addslashes(@$fpost['txtriwayat_obat'])),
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
    'PENGHENTIAN_TINDAKAN'=>trim(@$fpost['txtpenghentian']),
    'SARAN'=>trim(@$fpost['txtsaran']),
    'PLANCARE'=>trim(@$fpost['txtplancare']),
    'KONDISI_NUTRISI'=>trim(@$fpost['selkondisi_nutrisi']),
    'KESADARAN'=>$kesadaran,
    'PENUNJANG_LAB'=>trim(@$fpost['txtpenunjang_lab']),
    'PENUNJANG_RADIOLOGI'=>trim(@$fpost['txtpenunjang_rad']),
    'PENUNJANG_ECG'=>trim(@$fpost['txtpenunjang_ecg']),
    'PENUNJANG_LAIN'=>trim(@$fpost['txtpenunjang_lain']),
    'MASALAH_MEDIS'=>trim(@$fpost['txtmasalah_medis']),
    'MASALAH_KEPERAWATAN'=>trim(@$fpost['txtmasalah_keperawatan']),
    'STATUS_LOKALIS'=>trim(@$fpost['txtstatus_lokalis']),
    'OBYEKTIF_LAIN'=>trim(@$fpost['txtobyektif_lainnya']),
    'STATUS_SOSIAL'=>trim(@$fpost['txtstatus_sosial']),
    'AMBULASI'=>trim(@$fpost['txtambulasi']),
    'ORTHOSIS'=>trim(@$fpost['txtorthosis']),
    'PROTHESA'=>trim(@$fpost['txtprothesa']),
    'KEPALA_LEHER'=>trim(@$fpost['txtkepala']),
    'THORAX'=>trim(@$fpost['txtthorax']),
    'ABDOMEN'=>trim(@$fpost['txtabdomen']),
    'EXTREMITAS'=>trim(@$fpost['txtextremitas']),
    'STATUS_MUSKULOS'=>trim(@$fpost['txtstatus_muskulos']),
    'RING_MOVEMENT'=>trim(@$fpost['txtring_movement']),
    'MUSCLE_TEST'=>trim(@$fpost['txtmuscle_test']),
    'SPASTISITAS'=>trim(@$fpost['txtspastisitas']),
    'REFLEK_FISIOLOGIS'=>trim(@$fpost['txtfisiologis']),
    'REFLEK_PATOLOGIS'=>trim(@$fpost['txtpatologis']),
    'SENSORIS'=>trim(@$fpost['txtsensoris']),
    'KLONUS'=>trim(@$fpost['txtklonus']),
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
    'GAIT'=>trim(@$fpost['txtgait']),
    'CARA_MASUK'=>@$fpost['selcaramasuk'],
    'INSPEKSI'=>trim(@$fpost['txtinspeksi']),
    'PALPASI'=>trim(@$fpost['txtpalpasi']),
    'SPESIAL_TEST'=>trim(@$fpost['txtspasial_test']),
    'NERVUS_CRANIALIS'=>trim(@$fpost['txtnervus']),
    'FREKUENSI_TERAPI'=>trim(@$fpost['txtfrekuensi_terapi']),
    'LAMA_TERAPI'=>trim(@$fpost['txtlama_terapi']),
    'ANJURAN'=>trim(@$fpost['txtanjuran']),
    'EVALUASI_AWAL'=>trim(@$fpost['txtevaluasi_awal']),
    'EVALUASI_LANJUTAN'=>trim(@$fpost['txtevaluasi_lanjutan']),
    'SASARAN_TERAPI'=>trim(@$fpost['txtsasaran']),
    'PENYAKIT_AKIBAT_KERJA'=>@$penyakit_akibat_kerja,
    'RENCANA_TL_REHAB'=>@$fpost['selrencana_tl_rehab']
 
    );	

    $is_kontrol = (trim(@$fpost['txttgl_kontrol'])=='')?1:0;
    $data_daftar = [
        'DPJP'=>@$fpost['dokter'],
        'STATUS_KELUAR'=>$tindak_lanjut,
        'KET_STATUS_KELUAR'=>trim($this->request->getPost('txtcatatan_rujuk')),
        'TL_RANAP_KDDOKTER'=>$dpjp_ranap,
        'TL_KE_KLINIK_LAIN'=>$kdpolyrujuk,
        'TL_RUMAHSAKIT_ALASAN'=>$alasan_tindak_lanjut,
        'TL_RUMAHSAKIT_LAIN_NAMA'=>$catatan_tindak_lanjut,
        'TL_IS_KONTROL'=>$is_kontrol,
        'TL_TGL_KONTROL'=>$tgl_kontrol,
        'TL_POLY_KONTROL'=>$kdpolykontrol
    ];
  

  /* s: create no resep */
//   if (trim($fpost['txtnoresep'])=='') {
//     $qnr = $this->db->query("select DISTINCT KHASH from t_terapi_obat WHERE IDXPASIEN = '".$idxpasien."'  AND IDXDAFTAR = '".$idxdaftar."' AND JENIS_RAWAT='".@$fpost['txtjenis_layanan']."' 
//     UNION 
//     select DISTINCT KHASH from t_terapi_obat_racikan WHERE IDXPASIEN = '".$idxpasien."'   AND IDXDAFTAR = '".$idxdaftar."' AND JENIS_RAWAT='".@$fpost['txtjenis_layanan']."'");
//     $tnr = $qnr->getNumRows();
//     $rnr = $qnr->getResultArray();
//     //echo $rnr[0]['khash_count'];
//     $seq = 0;
//     if ($tnr > 0 ) {
//         $seq = $tnr+1;
//         $noresep =  $idxdaftar.'RJ'.$seq;
//         // echo $noresep;
//         // exit();
//     } else {
//         $noresep = $idxdaftar.'RJ1';
//     }  
// } else {
//     $noresep = $fpost['txtnoresep'];
// }
/* e: create no resep */	

$this->db->transBegin();
try{
if (trim($id)=='') {
$data_ins+= ['JENIS_RAWAT'=>@$fpost['txtjenis_layanan'],
'JAM_MULAI'=>date_saveto_db($fpost['start_daftar']),
'CREATED_BY'=>session()->get('idp'),
'TANGGAL'=>date_saveto_db($fpost['txttgl_periksa']),
'CREATED_DATE'=>datenow(),
'JAM_SELESAI'=>datenow()];

// print_r($data_ins);
// exit();
$builder = $this->db->table('t_diagnosadanterapi');
$builder->insert($data_ins);

$qmax = $this->db->query("select MAX(IDXTERAPI) as maxid from t_diagnosadanterapi where IDXDAFTAR='".$fpost['txtidxdaftar']."' and JENIS_RAWAT='".@$fpost['txtjenis_layanan']."' limit 1");   $rmax = $qmax->getResultArray();

/*print_r($data_ins); print_r($data_ins_detail);
exit();*/
$data_ins_detail+= ['IDXTERAPI'=>$rmax[0]['maxid']];
$builder = $this->db->table('t_detail_diagnosadanterapi');
$builder->insert($data_ins_detail);

//include (APPPATH."Views/rajal/forms/inc.post_insert_obat_eresep_new.php");
include (APPPATH."Views/rajal/forms/inc.post_tindak_lanjut.php");


$data_daftar += [
'MASUKPOLY'=>date_saveto_db($fpost['start_daftar']),
'KELUARPOLY'=>datenow(),

];
$builder = $this->db->table('t_pendaftaran');
$builder->where('IDXDAFTAR',$idxdaftar);
$builder->update($data_daftar);

    
} else {
/* print_r($data_ins);  print_r($data_ins_detail); 
exit();*/
$data_ins+= ['TGL_UPD_DIAG'=>datenow()];

$builder = $this->db->table('t_diagnosadanterapi');
$builder->where('IDXTERAPI', $id);
$builder->update($data_ins);

/*print_r($data_upd); print_r($data_upd_detail);
exit();*/
$builder = $this->db->table('t_detail_diagnosadanterapi');
$builder->where('ID', trim($fpost['txtid_detail']));
$builder->update($data_ins_detail);

//include (APPPATH."Views/rajal/forms/inc.post_update_obat_eresep_new.php");
include (APPPATH."Views/rajal/forms/inc.post_tindak_lanjut.php");

$builder = $this->db->table('t_pendaftaran');
$builder->where('IDXDAFTAR',$idxdaftar);
$builder->update($data_daftar);
    
}

$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>            