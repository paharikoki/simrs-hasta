<?php
$fpost = $this->request->getPost();
$id = trim($fpost['txtID']);
$data_ins = [
   'IDXPASIEN' => @$fpost['txtidxpasien'],
   'IDXDAFTAR' => @$fpost['txtidxdaftar'], 
   'TANGGAL' => date_saveto_db($fpost['txttgl_surat']),
   'NAMA_IBU' => trim($fpost['txtnama_ibu']),
   'NAMA_AYAH' => trim($fpost['txtnama_ayah']),
   'TGL_LAHIR' => date_saveto_db(trim($fpost['txttgl_lahir'])),
   'NAMA_BAYI' => trim($fpost['txtnama_bayi']),
   'JENIS_KELAMIN' => trim($fpost['seljk']),
   'ANAK_KE' => trim($fpost['txtanak_ke']),
   'STATUS_BAYI' => trim(@$fpost['selstatus_bayi']),
   'BB' => trim(@$fpost['txtbb']),
   'PB' => trim(@$fpost['txtpb']),
   'KDDOKTER' => trim(@$fpost['seldokter_pemeriksa']),
   'JENIS_RAWAT' => trim(@$fpost['txtjenis_layanan']), 
   'IDRUANG' => trim(@$fpost['txtidruang']),
   'STATUSID' => '1'
 ];
 try {
  $this->db->transBegin();
if ($id== '') {
  $nomer = $this->mrajal->update_nomer_skd('LAHIR',date('Y'));
  $data_ins += [
    'CREATED_BY' => session()->get('idp'),
    'CREATED_DATE' =>datenow(),
    'NOMER'=>@$nomer
  ];
  
  $this->db->table('t_skd_kelahiran')->insert($data_ins);
} else {
  $data_ins += [
    'MOD_DATE' =>datenow()
  ];
  $this->db->table('t_skd_kelahiran')->where('ID', $id)->update($data_ins);
}
 $this->db->transCommit();
} catch (\Exception $e) {
  $this->db->transRollback();
  throw $e;
}

?>