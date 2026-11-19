<?php
$fpost = $this->request->getPost();
$id = trim($fpost['txtID']);
$pupil = (array) @$fpost['selpupil'];
if (trim((string) @$fpost['txtselpupil']) != '') {
  $pupil[] = 'Lain-lain|' . trim($fpost['txtselpupil']);
}
$pupil = implode('#', array_filter($pupil));

$data_ins = [
  'IDXPASIEN' => trim($fpost['txtidxpasien']),
  'IDXDAFTAR' => trim($fpost['txtidxdaftar']),
  'TANGGAL' => date_saveto_db($fpost['txttanggal']),
  'IDRUANG' => trim($fpost['txtidkamar']),
  'NOTT' => trim(@$fpost['txtnott']),
  'GCS' => trim(@$fpost['txtgcs']),
  'TENSI' => trim(@$fpost['txttekanan_darah']),
  'TENSI_DIASTOLE' => trim(@$fpost['txttekanan_darah_diastole']),
  'NADI' => trim(@$fpost['txtnadi']),
  'NADI_NOTE' => trim(@$fpost['selnadi_note']),
  'RR' => trim(@$fpost['txtrr']),
  'SUHU' => trim(@$fpost['txtsuhu']),
  'SPO2' => trim(@$fpost['txtspo2']),
  'PUPIL' => $pupil,
  'RENCANA_TINDAKAN' => trim(@$fpost['txtprofesi']),
  'KEADAAN_UMUM' => trim(@$fpost['txtkeadaan_umum']),
  'PERFUSI' => trim(@$fpost['txtperfusi']),
  'POLA_NAFAS' => trim(@$fpost['txtpola_nafas']),
  'KONDISI_LAIN' => trim(@$fpost['txtkondisi_lain']),
  'ALAT_BANTU' => trim(@$fpost['txtalat_bantu']),
  'KONDISI_PSIKOLOGIS' => trim(@$fpost['txtkondisi_psikologis']),
  'PENERIMAAN_KONDISI' => trim(@$fpost['txtpenerimaan_kondisi']),
  'PSIKOLOGIS_KELUARGA' => trim(@$fpost['txtpsikologis_keluarga']),
  'HUBUNGAN_KELUARGA' => trim(@$fpost['txthubungan_keluarga']),
  'PETUGAS_MEDIS' => @$fpost['selperawat'],
  'JENIS_RAWAT' => @$fpost['txtjenis_layanan']
];

$this->db->transBegin();
try {
  if ($id == '') {
    $data_ins['STATUSID'] = 1;
    $data_ins['CREATED_BY'] = session()->get('idp');
    $data_ins['CREATED_DATE'] = datenow();
    $this->db->table('t_terminal')->insert($data_ins);
    $message = 'Data berhasil disimpan';
  } else {
    $data_ins['UPDATED_BY'] = session()->get('idp');
    $data_ins['UPDATED_DATE'] = datenow();
    $this->db->table('t_terminal')->where('ID', $id)->update($data_ins);
    $message = 'Data berhasil diperbarui';
  }
  $this->db->transCommit();
} catch (\Throwable $e) {
  $this->db->transRollback();
  $message = 'Gagal menyimpan data : ' . $e->getMessage();
}

session()->setFlashdata('message', $message);
return redirect()->to(base_url('rawatinap/pasien_terminal?ida=' . @$fpost['txtida']));
