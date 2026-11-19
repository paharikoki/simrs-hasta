<?php
	$fpost = $this->request->getPost();
    $id 	= $fpost['txtID'];
    $idxdaftar = $fpost['txtidxdaftar'];
    $idxpasien = $fpost['txtidxpasien'];
    $riwayat_alergi = hand_radio_with_text(@$fpost['selalergi'],trim(@$fpost['txtalergi']),'1');
    $kesadaran = hand_checkbox_with_text(@$fpost['selkesadaran'],@$fpost['txtselkesadaran']);

    $tindak_lanjut = $fpost['seltindaklanjut'];
    $alasan_tindak_lanjut = @$fpost['alasan_rujuk'];
    $catatan_tindak_lanjut = trim(@$fpost['txtcatatan_tindak_lanjut']);
    $kebutuhan_pelayanan = hand_checkbox(@$fpost['selkeb_pelayanan']);
    $kdpolyrujuk=@$fpost['selklinikrujuk'];
    $dpjp_ranap=@$fpost['seldokter_ranap'];
    $tgl_kontrol = (@$fpost['txttgl_kontrol']!='')?date_saveto_db(@$fpost['txttgl_kontrol']):NULL;
    

    $jumlah_item_1 = $this->request->getPost('jumlah_item_1');
    $jumlah_item_2 = $this->request->getPost('jumlah_item_2');
    $jumlah_item_3 = $this->request->getPost('jumlah_item_3');
    $jumlah_item_4 = $this->request->getPost('jumlah_item_4');

    $jumlah1 = $jumlah_item_1+1;
    $jumlah2 = $jumlah_item_2+1;
    $jumlah3 = $jumlah_item_3+1;
    $jumlah4 = $jumlah_item_4+1;

    $icd10_kode1 =$icd10_kode2='';
    for ($i=1;$i<=10;$i++) {
      ${"icd10_kode$i"} = $this->request->getPost('txticd10_kode_'.$i.'',true) ? $this->request->getPost('txticd10_kode_'.$i.'') : ''; 
    }


    $icd9_kode1 =$icd9_kode2='';
    for ($i=1;$i<=10;$i++) {	    	
      ${"icd9_kode$i"} =  $this->request->getPost('txticd9_kode_'.$i.'',true) ? $this->request->getPost('txticd9_kode_'.$i.'') : '';         
    }

    $khash = @$fpost['txtkhash'];
    $data_ins = array(  
        'IDXDAFTAR'=>$idxdaftar,
        'IDXPASIEN'=>$idxpasien,
        'KDPOLY'=>$fpost['txtidkamar'],
        'DPJP'=>$fpost['dokter'],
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
        'TGL_KONTROL'=>$tgl_kontrol,
        'TINDAK_LANJUT'=>$tindak_lanjut,
        'ALASAN_TINDAK_LANJUT'=>$alasan_tindak_lanjut,
        'CATATAN_TINDAK_LANJUT'=>$catatan_tindak_lanjut,
        'KEBUTUHAN_PELAYANAN'=>$kebutuhan_pelayanan,
        'KDPOLYRUJUK'=>$kdpolyrujuk,
        'DPJP_RANAP'=>$dpjp_ranap,
        'KODE_RM'=>$fpost['txtkode_rm'],
        'IGD_LANJUTAN'=>'2'
    );	

    $data_ins_detail = array(
        'KASUS_BL'=>1,
        'KELUHAN_UTAMA'=>trim(addslashes($fpost['txtkeluhan_utama'])),
        'RIWAYAT_PENYAKIT'=>trim(addslashes(@$fpost['txtriwayat_penyakit'])),
        'RIWAYAT_PENGOBATAN'=>trim(addslashes(@$fpost['txtriwayat_obat'])),
        'RIWAYAT_ALERGI'=>$riwayat_alergi,
        'GCS'=>trim(@$fpost['txtgcs']),
        'TEKANAN_DARAH'=>trim(@$fpost['txttekanan_darah']),
        'SPO2'=>trim(@$fpost['txtspo2']),
        'TINGGI_BADAN'=>trim(@$fpost['txttb']),
        'BERAT_BADAN'=>trim(@$fpost['txtbb']),
        'IMT'=>trim(@$fpost['txtimt']),
        'NADI'=>trim(@$fpost['txtnadi']),
        'SUHU'=>trim(@$fpost['txtsuhu']),
        'PERNAFASAN'=>trim(@$fpost['txtrr']),
        'KONSULTASI_KEPADA'=>trim($this->request->getPost('seldokter')),
        'KONSULTASI_JAM'=>trim($this->request->getPost('txtkonsultasi_jam')),
        'KONSULTASI_SITUATION'=>trim($this->request->getPost('txtsituation')),
        'KONSULTASI_BACKGROUND'=>trim($this->request->getPost('txtbackground')),
        'KONSULTASI_ASESMEN'=>trim($this->request->getPost('txtassessment')),
        'KONSULTASI_RECOMMENDATION'=>trim($this->request->getPost('txtrecommendation')),
        'KONSULTASI_JAWABAN'=>trim($this->request->getPost('txtjawaban_konsultasi')),
        'PENGHENTIAN_TINDAKAN'=>trim($fpost['txtpenghentian']),
        'SARAN'=>trim($fpost['txtsaran']),
        'PLANCARE'=>trim($fpost['txtplancare']),
        'KONDISI_NUTRISI'=>trim(@$fpost['selkondisi_nutrisi']),
        'KESADARAN'=>$kesadaran,
        'PENUNJANG_LAB'=>trim($fpost['txtpenunjang_lab']),
        'PENUNJANG_RADIOLOGI'=>trim($fpost['txtpenunjang_rad']),
        'PENUNJANG_ECG'=>trim($fpost['txtpenunjang_ecg']),
        'PENUNJANG_LAIN'=>trim($fpost['txtpenunjang_lain']),
        'MASALAH_MEDIS'=>trim($fpost['txtmasalah_medis']),
        'MASALAH_KEPERAWATAN'=>trim($fpost['txtmasalah_keperawatan']),
        'STATUS_LOKALIS'=>trim($fpost['txtstatus_lokalis'])
        );	

        $qnr = $this->db->query("select KHASH from t_terapi_obat where IDXPASIEN='".$idxpasien."' and IDXDAFTAR='".$idxdaftar."' group by KHASH");
        $rnr = $qnr->getResultArray();
        $tnr = $qnr->getNumRows();
        $seq =0;
        if ($tnr > 0 ) {
            $seq = $tnr+1;
           $noresep =  $idxdaftar.'RJ'.$seq;
        } else {
            $noresep = $idxdaftar.'RJ1';
        }


$this->db->transBegin();
try{
    if (trim($id)=='') {
        
    
    $data_ins+= ['JENIS_RAWAT'=>'2',
    'JAM_MULAI'=>date_saveto_db($fpost['start_daftar']),
    'CREATED_BY'=>session()->get('idp'),
    'TANGGAL'=>date_saveto_db($fpost['txttgl_periksa']),
    'CREATED_DATE'=>datenow(),
    'JAM_SELESAI'=>datenow()];
;
/*print_r($data_ins);
//exit();*/
$builder = $this->db->table('t_diagnosadanterapi');
$builder->insert($data_ins);

    $qmax = $this->db->query("select MAX(IDXTERAPI) as maxid from t_diagnosadanterapi where IDXDAFTAR='".$fpost['txtidxdaftar']."' and JENIS_RAWAT='2' limit 1");   
    $rmax = $qmax->getResultArray();
    
    /*print_r($data_ins); print_r($data_ins_detail);
    exit();*/
    $data_ins_detail +=['IDXTERAPI'=>$rmax[0]['maxid']];
    $builder = $this->db->table('t_detail_diagnosadanterapi');
    $builder->insert($data_ins_detail);
   

   
    
    } else {
    /* print_r($data_ins);  print_r($data_ins_detail); 
    exit();*/
    $data_ins+= ['TGL_UPD_DIAG'=>datenow(),];

    $builder = $this->db->table('t_diagnosadanterapi');
    $builder->where('IDXTERAPI', $id);
    $builder->update($data_ins);

    /*print_r($data_upd); print_r($data_upd_detail);
    exit();*/
    $builder = $this->db->table('t_detail_diagnosadanterapi');
    $builder->where('ID', trim($fpost['txtid_detail']));
    $builder->update($data_ins_detail);
    
  

    }
        
    $this->db->transCommit();
} catch(\Exception $e){
    $this->db->transRollback();
    return $e->getMessage();
}
?>