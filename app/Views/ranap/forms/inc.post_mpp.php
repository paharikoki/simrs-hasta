<?php
$fpost = $this->request->getPost();
$id = trim($fpost['txtID']);
$kelola_mpp1 = hand_checkbox(@$fpost['selkelola_mpp']);


  $data_ins = array('TANGGAL'=>date_saveto_db(@$fpost['txttgl']),
  'ID_ADMISSION'=>@$fpost['txtida'],
  'IDXPASIEN'=>@$fpost['txtidxpasien'],
  'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
  'IDRUANG'=>@$fpost['txtikamar'],
  'NOTT'=>@$fpost['txtnott'],
  'KELOLA_MPP'=>@$kelola_mpp1,
  'KESIMPULAN_MPP'=>@$fpost['txtkesimpulan_kasus_mpp'],
  'TERMINASI_ALERT'=>0,
  'STATUSID'=>1
 );

$this->db->transBegin();
try {		
if ($id=='') {
    // print_r($data_ins);
    // exit();
    $data_ins+=['CREATED_DATE'=>datenow(),'CREATED_BY'=>session()->get('idp')];
    $this->db->table('t_mpp')->insert($data_ins);
} else {
    // print_r($data_upd);
    // exit();
    $data_ins+=['MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp')];
    $this->db->table('t_mpp')->where('ID', $id)->update($data_ins);
}
		
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>        