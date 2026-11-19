<?php
    $fpost = $this->request->getPost();
    $id 	= trim($fpost['txtID']);
    $pupil = hand_checkbox_with_text(@$fpost['selpupil'],@$fpost['txtselpupil']);
    $alat_infasif = hand_checkbox_with_text(@$fpost['selalat'],@$fpost['txtselalat']);
    
   $data_ins = array(
  'IDXPASIEN'=>trim($fpost['txtidxpasien']),
  'IDXDAFTAR'=>trim($fpost['txtidxdaftar']),
  'TANGGAL'=>date_saveto_db($fpost['txttgl']),
  'IDRUANG'=>trim($fpost['txtidkamar']),
  'NOTT'=>trim($fpost['txtnott']),
  'RESP_RATE'=>trim($fpost['txtews_1']),
  'SPO2'=>trim($fpost['txtews_2']),
  'INSPIRED_O2'=>trim($fpost['txtews_3']),
  'TEMPERATUR'=>trim($fpost['txtews_4']),
  'BLOOD_PRESSURE'=>trim(@$fpost['txtews_5']),
  'HEART_RATE'=>trim(@$fpost['txtews_6']),
  'KESADARAN'=>trim(@$fpost['txtews_7']),
  'KAPILLA_REFFIL'=>trim($fpost['txtews_9']),
  'TOTAL_SCORE'=>trim(@$fpost['txtews_skor']),
  'NEONATAL'=>'1',
  'PUPIL'=>@$pupil,
  'ALAT_INFASIF'=>@$alat_infasif
  ); 
        
    
$this->db->transBegin();
try {
    if (trim($id)=='') {
        $data_ins+=[
            'CREATED_BY'=>session()->get('idp'),
            'CREATED_DATE'=>datenow(),
            'STATUSID'=>1
        ];

    /*print_r($data_ins);
    exit();*/
    $this->db->table('t_pemeriksaan_ttv')->insert($data_ins);
    
    } else {
    
    /* print_r($data_ins);
    exit();*/
    $data_ins+=[
        'MOD_DATE'=>datenow(),
        'MOD_BY'=>session()->get('idp')
    ];
   
    $this->db->table('t_pemeriksaan_ttv')->where('ID',$id)->update($data_ins);
        
    }
        
 $this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>            