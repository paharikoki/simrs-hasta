<?php
$fpost = $this->request->getPost();
$asisten_1 = (trim(@$fpost['selasisten_1'])=='')?NULL:trim(@$fpost['selasisten_1']);
$asisten_2 = (trim(@$fpost['selasisten_2'])=='')?NULL:trim(@$fpost['selasisten_2']);
$operator_2 = (trim(@$fpost['seloperator1'])=='')?NULL:trim(@$fpost['seloperator1']);
$instrumen =  (trim(@$fpost['selinstrumen'])=='')?NULL:trim(@$fpost['selinstrumen']);
if (@$fpost['seljoin_op']=='1') {
  $salt  = @$fpost['seloperator'].session()->get('idp').@$fpost['txtidxdaftar'].date('ymdHi',strtotime(trim(@$fpost['txttgl_rencana']))); 
  $khash = sha1($salt);
} else {
  $salt = '';
  $khash = '';
}
$data_upd =[
'DIAGNOSA' => trim($fpost['txtdiag']),
'PROSES' => 1,
'STATUSID' => 2,
'ID_OPERATOR' => trim(@$fpost['seloperator']),	
'ID_OPERATOR_1' => $operator_2,	
'ID_ANESTESI' => trim(@$fpost['selanestesi']),		
'ID_ASISTEN_1' => $asisten_1,		
'ID_ASISTEN_2' => $asisten_2,		
'ID_INSTRUMEN' => $instrumen,		
'TANGGAL_RENCANA_SET' => date_saveto_db($fpost['txttgl_rencana']),	
'NAMA_OPERASI' => trim(@$fpost['txtnama_operasi']),
'IDKAMAR_OK' => 10,
'NOTT_OK' => trim(@$fpost['selidkamar_ok']),
'SET_BY' => session()->get('idp'),		
'SET_DATE'=> datenow(),
'JOIN_OPERATOR'=>@$fpost['seljoin_op'],
'KHASH' => $khash
];
$tgl = date('ymd',strtotime($fpost['txttgl_rencana']));

//$tgl1 = date('ymd',strtotime($fpost['txttgl_rencana']));
$this->db->transBegin();
try {
//update order	
$this->db->table('t_order_operasi')->where('ID', trim($fpost['txtID']))->update($data_upd);

$qantri = $this->mok->get_no_antrian_ok($tgl);
$row = $qantri->getResultArray();
if ($qantri->getNumRows() > 0 ) {
  $no_antrian = $row[0]['NO_ANTRIAN']+1;
  $this->mok->upd_no_antrian_ok($tgl,$no_antrian);
  
} else {
  $no_antrian = 1;
  $this->mok->ins_no_antrian_ok($tgl,$no_antrian);
}

//insert ke rencana operasi
$data_ins = [
  'IDORDER' => trim($fpost['txtID']),
  'KDDOKTER' => trim(@$fpost['seloperator']),	
  'KDDOKTER_AN' => trim(@$fpost['selanestesi']),
  'ASISTEN_1' => $asisten_1,		
  'ASISTEN_2' => $asisten_2,		
  'TANGGAL_OP' => date_saveto_db($fpost['txttgl_rencana'],1),	
  'JAM_MULAI' => date_saveto_db($fpost['txttgl_rencana']),	
  'IDXPASIEN' => trim($fpost['txtidxpasien']),
  'IDXDAFTAR' => trim($fpost['txtidxdaftar']),
  'IDRUANG' => trim($fpost['txtidkamar']),
  'NOTT' => trim(@$fpost['txtnott']),
  'NAMA_TINDAKAN' => trim($fpost['txtnama_operasi']),
  'IDKAMAR_OK' => trim($fpost['selidkamar_ok']),
  'STATUSID' => 1,
  'JENIS_LAYANAN' => trim($fpost['txtjenis_layanan']),
  'IDKAMAR_OK' => 10,
  'NOTT_OK' => trim(@$fpost['selidkamar_ok']),
  'NO_ANTRIAN' => $tgl.$no_antrian,
  'ID_INSTRUMEN' => $instrumen,
  'ID_OPERATOR_2' => $operator_2,
  'DRPENGIRIM' => trim(@$fpost['txtdrpengirim']),
  'JENIS_OP' => trim($fpost['seljenis']),
  'DIAG_PRA_BEDAH'=> trim($fpost['txtdiag']),
  'JOIN_OPERATOR'=>@$fpost['seljoin_op'],
  'KHASH'=>$khash
];

$qcek = $this->db->query("select * from t_operasi where IDORDER = '".trim($fpost['txtID'])."' and STATUSID='1' limit 1");
if ($qcek->getNumRows() > 0){
  $data_ins += ['MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow()];
  $this->db->table('t_operasi')->where('IDORDER', trim($fpost['txtID']))->update($data_ins);
} else {
  $data_ins += ['CREATED_BY'=>session()->get('idp'),'CREATED_DATE'=>datenow()];
  $this->db->table('t_operasi')->insert($data_ins);
}			

$this->db->transCommit();
} catch(\Exception $e){
  $this->db->transRollback();
  return $e->getMessage();
}
?>