<?php
$fpost = $this->request->getPost();
$id= trim(@$fpost['txtidt']);
$tindak_lanjut = hand_checkbox(@$fpost['seltindak_lanjut']);
$data_ins = array(
  'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
  'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
  'JENIS'=>trim(@$fpost['selrekonsiliasi']),
  'TANGGAL_PEMBERIAN'=>date_saveto_db(@$fpost['txttgl_pemberian']),
  'IDRUANG'=>trim(@$fpost['txtidruang']),
  'NOTT'=>trim(@$fpost['txtnott']),
  'NAMA_OBAT'=>trim(@$fpost['txtnama_obat']),
  'DOSIS'=>trim(@$fpost['txtdosis']),
  'FREKUENSI'=>trim(@$fpost['txtfrekuensi']),
  'CARA_PEMBERIAN'=>trim(@$fpost['txtcara_pemberian']),
  'TINDAK_LANJUT'=>@$tindak_lanjut,
  'KETERANGAN'=>trim(@$fpost['txtketerangan']),
  'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
  'STATUSID'=>1
 
  );
if ($id=='') {
  $data_ins += ['CREATED_DATE'=>datenow(),
      'CREATED_BY'=>session()->get('idp')];
  $this->db->table('t_rekonsiliasi_obat')->insert($data_ins);
} else {
  $data_ins += ['MOD_DATE'=>datenow(),
      'MOD_BY'=>session()->get('idp')];
  $this->db->table('t_rekonsiliasi_obat')->where('ID', $id)->update($data_ins);
}
?>