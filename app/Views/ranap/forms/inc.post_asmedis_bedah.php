<?php
   $fpost = $this->request->getPost();
   $id 	= $fpost['txtID'];
   $idxdaftar = $fpost['txtidxdaftar'];
   $idxpasien = $fpost['txtidxpasien'];
   $riwayat_alergi = hand_radio_with_text(@$fpost['selalergi'],trim(@$fpost['txtalergi']),'1');
   $kesadaran = hand_checkbox_with_text(@$fpost['selkesadaran'],@$fpost['txtselkesadaran']);
  
   
   $jumlah_item_1 = $this->request->getPost('jumlah_item_1');
   $jumlah_item_2 = $this->request->getPost('jumlah_item_2');
   
   $jumlah1 = $jumlah_item_1+1;
   $jumlah2 = $jumlah_item_2+1;


   $icd10_kode1 =$icd10_kode2='';
   $diagnosa_medis1 =$diagnosa_medis2='';
   for ($i=1;$i<=10;$i++) {
     ${"icd10_kode$i"} = $this->request->getPost('txticd10_kode_'.$i.'',true) ? $this->request->getPost('txticd10_kode_'.$i.'') : ''; 
     ${"diagnosa_medis$i"} = $this->request->getPost('txticd10x_'.$i.'',true) ? $this->request->getPost('txticd10x_'.$i.'') : ''; 
   }


    $icd9_kode1 =$icd9_kode2='';
  $nama_icd91 = $nama_icd92='';
  for ($i=1;$i<=10;$i++) {	    	
    ${"icd9_kode$i"} =  $this->request->getPost('txticd9_kode_'.$i.'',true) ? $this->request->getPost('txticd9_kode_'.$i.'') : '';        
    ${"nama_icd9$i"} = $this->request->getPost('txticd9x_'.$i.'',true) ? $this->request->getPost('txticd9x_'.$i.'') : '';  
  }

   $data_ins = array(  
       'IDXDAFTAR'=>$idxdaftar,
       'IDXPASIEN'=>$idxpasien,
       'IDUNIT'=>$fpost['txtidunit'],
       'IDKAMAR'=>$fpost['txtidkamar'],
       'KDDOKTER'=>$fpost['dokter'],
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
       'KODE_RM'=>$fpost['txtkode_rm'],
       'STATUSID'=>1
   );	

   $data_ins_detail = array(
       'KASUS_BL'=>$fpost['seljenis_kasus'],
       'KELUHAN_UTAMA'=>trim(addslashes($fpost['txtkeluhan_utama'])),
       'RIWAYAT_PENYAKIT'=>trim(addslashes(@$fpost['txtriwayat_penyakit'])),
       'RIWAYAT_PENGOBATAN'=>trim(addslashes(@$fpost['txtriwayat_obat'])),
       'RIWAYAT_ALERGI'=>$riwayat_alergi, 
       'RIWAYAT_KELAHIRAN'=>trim(addslashes(@$fpost['txtriwayat_kelahiran'])),
       'GCS'=>trim($fpost['txtgcs']),
       'TEKANAN_DARAH'=>trim($fpost['txttekanan_darah']),
       'TEKANAN_DARAH_DIASTOLE'=>trim($fpost['txttekanan_darah_diastole']),
       'SPO2'=>trim($fpost['txtspo2']),
       'TINGGI_BADAN'=>trim($fpost['txttb']),
       'BERAT_BADAN'=>trim($fpost['txtbb']),
       'IMT'=>trim($fpost['txtimt']),
       'NADI'=>trim($fpost['txtnadi']),
       'NADI_NOTE'=>trim($fpost['selnadi_note']),
       'SUHU'=>trim($fpost['txtsuhu']),
       'PERNAFASAN'=>trim($fpost['txtrr']),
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
       'STATUS_LOKALIS'=>trim(@$fpost['txtstatus_lokalis'])
       );	

   $this->db->transBegin();
try {
   if (trim($id)=='') {
   
   $this->db->set('JAM_MULAI',date_saveto_db($fpost['start_daftar']));
   $this->db->set('CREATED_BY',session()->get('idp'));
   $this->db->set('TANGGAL',date_saveto_db($fpost['txttgl_periksa']));
   $this->db->set('CREATED_DATE', datenow());
   $this->db->set('JAM_SELESAI', datenow());
   /*print_r($data_ins);
   //exit();*/
   $this->db->insert('t_diagnosaterapi_ranap', $data_ins);
   $qmax = $this->db->query("select MAX(\"IDXTERAPI\") as maxid from t_diagnosaterapi_ranap where \"IDXDAFTAR\"='".$fpost['txtidxdaftar']."' and \"KODE_RM\"='".$fpost['txtkode_rm']."' limit 1");   
   $rmax = $qmax->getResultArray();
   
   /*print_r($data_ins); print_r($data_ins_detail);
   exit();*/
   $this->db->set('IDXTERAPI',$rmax[0]['maxid']);	
   $this->db->insert('t_detail_diagnosaterapi_ranap', $data_ins_detail);

             
   } else {
   /* print_r($data_ins);  print_r($data_ins_detail); 
   exit();*/
   $this->db->set('TGL_UPD_DIAG', datenow());
   $this->db->where('IDXTERAPI', $id);
   $this->db->update('t_diagnosaterapi_ranap', $data_ins);
   
   $this->db->where('ID', trim($fpost['txtid_detail']));
   $this->db->update('t_detail_diagnosaterapi_ranap', $data_ins_detail);	
   
   
     }
       
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
   
?>            