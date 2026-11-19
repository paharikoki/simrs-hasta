<?php
$fpost = $this->request->getPost();
$id 	= $fpost['txtID'];
$idxdaftar = $fpost['txtidxdaftar'];
$idxpasien = $fpost['txtidxpasien'];
$tranfusi = hand_radio_with_text($fpost['seltranfusi'],$fpost['txttranfusi'],1);
$dikerjakan_jam = (trim(@$fpost['txttgl_dikerjakan'])=='')?NULL:trim(date_saveto_db($fpost['txttgl_dikerjakan']));
$perawat_hd = (trim($fpost['selperawat_hd'])!='')?trim($fpost['selperawat_hd']):NULL;
$salt  = @$fpost['selperawat_unit'].session()->get('idp').@$fpost['txtidxdaftar'].date('ymdHi',strtotime(trim(@$fpost['txttgl_order']))); 
$khash = sha1($salt);


$data_ins = array( 'IDXDAFTAR'=>$fpost['txtidxdaftar'],'IDXPASIEN'=>$fpost['txtidxpasien'],
'IDRUANG'=>$fpost['txtidkamar'],
'NOTT'=>$fpost['txtnott'],
'TANGGAL'=>date_saveto_db(@$fpost['txttgl_order']),
'SP'=>@$fpost['selsp'],
'SIFAT'=>@$fpost['selsifat'],
'GCS'=>trim(@$fpost['txtgcs']),
'TEKANAN_DARAH'=>trim(@$fpost['txttekanan_darah']),
'TEKANAN_DARAH_DIASTOLE' => trim(@$fpost['txttekanan_darah_diastole']),
'NADI'=>trim(@$fpost['txtnadi']),
'NADI_NOTE'=>@$fpost['selnadi_note'],
'PERNAFASAN'=>trim(@$fpost['txtrr']),
'SUHU'=>trim(@$fpost['txtsuhu']),
'SPO2'=>trim(@$fpost['txtspo2']),
'HBSAG'=>@$fpost['selhbs'],
'UREUM'=>trim(@$fpost['txtureum']),
'CREATININ'=>trim(@$fpost['txtcreatinin']),
'HB'=>trim(@$fpost['txthb']),
'TRANFUSI'=>@$tranfusi,
'DARAH'=>@$fpost['seldarah'],
'DOSIS_HD'=>@$fpost['seldosis_hd'],
'KONSUL_DPJP'=>@$fpost['selkonsul'],
'KELUHAN_SEKARANG'=>trim(@$fpost['txtkeluhan']),
'DIKERJAKAN_JAM'=>@$dikerjakan_jam,
'PERAWAT_HD'=>@$perawat_hd,
'PERAWAT_UNIT'=>@$fpost['selperawat_unit'],
'LAINNYA'=>trim(@$fpost['txtlain']),
'KHASH'=>@$khash,
'IDRUANG_HD'=>@$fpost['txtidkamar_hd']
);
$this->db->transBegin();
try {
if (trim($id)=='') {

$this->db->set('JENIS_LAYANAN', $fpost['txtjenis_layanan']);
$this->db->set('CREATED_BY',session()->get('idp'));
$this->db->set('CREATED_DATE', datenow());
// print_r($data_ins);
// exit();
$this->db->insert('t_orderhd', $data_ins);
    
} else {
$this->db->set('MOD_DATE', datenow());
$this->db->set('MOD_BY', session()->get('idp'));
$this->db->where('ID', $id);
$this->db->update('t_orderhd', $data_ins);

/*print_r($data_upd); print_r($data_upd_detail);
exit();*/

}
    
if ($this->db->trans_status() === FALSE)
{
    $this->db->trans_rollback();
}
else
{
    $this->db->trans_commit();
}
?>