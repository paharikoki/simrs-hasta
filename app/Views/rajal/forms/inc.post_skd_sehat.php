<?php
$fpost = $this->request->getPost();
$id = trim($fpost['txtID']);
$data_ins = [
   'IDXPASIEN' => @$fpost['txtidxpasien'],
   'IDXDAFTAR' => @$fpost['txtidxdaftar'], 
   'TANGGAL' => date_saveto_db($fpost['txttgl_surat']),
   'KETERANGAN' => trim($fpost['txttujuan_surat']),
   'GOLDARAH' => trim($fpost['selgol_darah']),
   'BB' => trim($fpost['txtbb']),
   'TB' => trim($fpost['txttb']),
   'BUTAWARNA' => trim($fpost['selbuta_warna']),
   'KDDOKTER' => trim($fpost['seldokter_pemeriksa']),
   'JENIS_RAWAT' => trim($fpost['txtjenis_layanan']), 
   'IDRUANG' => trim($fpost['txtidruang']),
   'STATUSID' => '1'
 ];
 try {
  $this->db->transBegin();
if ($id== '') {
  $nomer = $this->mrajal->update_nomer_skd('SEHAT',date('Y'));
  $data_ins += [
    'CREATED_BY' => session()->get('idp'),
    'CREATED_DATE' =>datenow(),
    'NOMER'=>@$nomer
  ];
  
  $this->db->table('t_skd_sehatfisik')->insert($data_ins);
} else {
  $data_ins += [
    'MOD_DATE' =>datenow()
  ];
  $this->db->table('t_skd_sehatfisik')->where('ID', $id)->update($data_ins);
}
  $this->db->transCommit();
  } catch (\Exception $e) {
    $this->db->transRollback();
    throw $e;
  }
?>