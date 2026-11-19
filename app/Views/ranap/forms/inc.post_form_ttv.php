<?php
    $fpost = $this->request->getPost();
    $id 	= trim($fpost['txtID']);
    
   $data_ins = array(
  'IDXPASIEN'=>trim($fpost['txtidxpasien']),
  'IDXDAFTAR'=>trim($fpost['txtidxdaftar']),
  'TANGGAL'=>date_saveto_db($fpost['txttgl']),
  'IDRUANG'=>trim($fpost['txtidkamar']),
  'NOTT'=>trim($fpost['txtnott']),
  'RESP_RATE'=>trim($fpost['txtresp']),
  'SPO2'=>trim($fpost['txtspo2']),
  'INSPIRED_O2'=>trim($fpost['txtinso2']),
  'TEMPERATUR'=>trim($fpost['txttemp']),
  'BLOOD_PRESSURE'=>trim(@$fpost['txtbp']),
  'BLOOD_PRESSURE_DIAS'=>trim($fpost['txtbp1']),
  'HEART_RATE'=>trim(@$fpost['txthr']),
  'KESADARAN'=>trim(@$fpost['txtlc']),
  'TOTAL_SCORE'=>trim(@$fpost['txttotalskor'])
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