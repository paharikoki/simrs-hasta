<?php
    $fpost = $this->request->getPost();
    $id 	= trim($fpost['txtID']);
    
   $data_ins = array(
  'IDXPASIEN'=>trim($fpost['txtidxpasien']),
  'IDXDAFTAR'=>trim($fpost['txtidxdaftar']),
  'TANGGAL'=>date_saveto_db(@$fpost['txttgl']),
  'IDRUANG'=>trim(@$fpost['txtidruang']),
  'NOTT'=>trim(@$fpost['txtnott']),
  'PROFESI'=>trim(@$fpost['selprofesi']),
  'CATATAN'=>trim($fpost['txtcatatan']),
  'IDKARYAWAN'=>trim($fpost['selkaryawan'])
  ); 
        
    
$this->db->transBegin();
try {
    if (trim($id)=='') {
    
     $data_ins += [
     'CREATED_BY'=>session()->get('idp'),
     'CREATED_DATE'=>datenow(),
     'STATUSID'=>1
     ];   
    /*print_r($data_ins);
    exit();*/
    $this->db->table('t_discharge')->insert($data_ins);
    
    } else {
    
    /* print_r($data_ins);
    exit();*/
    $data_ins += [
    'MOD_BY'=>session()->get('idp'),
    'MOD_DATE'=>datenow()   
    ];
    $this->db->table('t_discharge')->where('ID', $id)->update($data_ins);
        
    }
        
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>            