<?php
    $fpost = $this->request->getPost();
    $id 	= trim($fpost['txtID']);
    $jenis_op = hand_checkbox_with_text(@$fpost['seljenis_operasi'],@$fpost['txtseljenis_operasi']);
    $cateter_perifer = date_saveto_db(trim(@$fpost['txtintra_vena_cateter_perifer_1'])).'#'.date_saveto_db(trim(@$fpost['txtintra_vena_cateter_perifer_2']));
    $cateter_sentral = date_saveto_db(trim(@$fpost['txtintra_vena_cateter_sentral_1'])).'#'.date_saveto_db(trim(@$fpost['txtintra_vena_cateter_sentral_2']));
    $cateter_urine = date_saveto_db(trim(@$fpost['txtkateter_urine_1'])).'#'.date_saveto_db(trim(@$fpost['txtkateter_urine_2']));
    $ventilasi_mekanik = date_saveto_db(trim(@$fpost['txtventilasi_mekanik_1'])).'#'.date_saveto_db(trim(@$fpost['txtventilasi_mekanik_2']));
    $antibiotika = hand_radio_with_text(@$fpost['selantibiotika'],trim(@$fpost['txtantibiotika']),2);
   
    
   $data_ins = array(
  'IDXPASIEN'=>trim($fpost['txtidxpasien']),
  'IDXDAFTAR'=>trim($fpost['txtidxdaftar']),
  'IDRUANG'=>trim(@$fpost['txtidkamar']),
  'NOTT'=>trim(@$fpost['txtnott']),
  'JENIS_RAWAT'=>trim(@$fpost['txtjenis_layanan']),
  'TANGGAL'=>date_saveto_db($fpost['txttgl']),
  'PETUGAS_MEDIS'=>@$fpost['selkaryawan'],
  'TANGGAL_KELUAR'=>date_saveto_db($fpost['txttglkeluar']),
  'NO_ABOKAT'=>@$fpost['txtabokat'],
  'SEBAB_KELUAR'=>@$fpost['txtsebab_keluar'],
  'DIAGNOSA_AKHIR'=>@$fpost['txtdiagnosa_akhir'],
  'FAKTOR_RESIKO'=>@$fpost['txtfaktor_resiko'],
  'DOKTER_OP'=>@$fpost['seldokter'],
  'PERAWAT_SCRUB'=>@$fpost['selperawat'],
  'JENIS_OP'=>@$jenis_op,
  'TIPE_OP'=>@$fpost['seltipe_operasi'],
  'LAMA_OP'=>@$fpost['sellama_operasi'],
  'ASA_SKOR'=>@$fpost['selasa_skor'],
  'RISK_SKOR'=>@$fpost['txtrisk_skor'],
  'ANTIBIOTIKA'=>@$antibiotika,
  'PROFILAKSIS'=>@$fpost['txtprofilaksis'],
  'JENIS_OBAT'=>@$fpost['txtjenis_obat'],
  'CATETER_PERIFER'=>@$cateter_perifer,
  'CATETER_SENTRAL'=>@$cateter_sentral,
  'CATETER_URINE'=>@$cateter_urine,
  'VENTILASI_MEKANIK'=>@$ventilasi_mekanik,
  'BAKTEREMIA'=>@$fpost['txtbakteremia'],
  'VAP'=>@$fpost['txtvap'],
  'INFEKSI_KEMIH'=>@$fpost['txtinfeksi_saluran_kemih'],
  'INFEKSI_LUKA_OP'=>@$fpost['txtinfeksi_luka_operasi'],
  'DEKUBITUS'=>@$fpost['txtdekubitus'],
  'PLENITIS'=>@$fpost['txtplenitis'],
  'STATUSID'=>1,

  ); 
        
    
$this->db->transBegin();
try {
    if (trim($id)=='') {
        $data_ins+=[
            'CREATED_BY'=>session()->get('idp'),
            'CREATED_DATE'=>datenow(),
            'STATUSID'=>1
        ];

    // print_r($data_ins);
    // exit();   
    $this->db->table('t_ppi')->insert($data_ins);
    
    } else {
    
    /* print_r($data_ins);
    exit();*/
    $data_ins+=[
        'MOD_DATE'=>datenow(),
        'MOD_BY'=>session()->get('idp')
    ];
   
    $this->db->table('t_ppi')->where('ID',$id)->update($data_ins);
        
    }
        
 $this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>            