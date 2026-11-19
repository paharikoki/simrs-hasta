<?php
$fpost = $this->request->getPost();
$id 	= trim(@$fpost['txtID']);
$idxdaftar = $fpost['txtidxdaftar'];
$idxpasien = $fpost['txtidxpasien'];
$id_kategori = '';//hand_checkbox($fpost['askep_kategori']);
$id_diagnosis = hand_checkbox(@$fpost['askep_diagnosis']);
$id_penyebab = hand_checkbox(@$fpost['askep_penyebab']);
$id_gejala = hand_checkbox(@$fpost['askep_gejala']);
$id_kriteria_luaran = hand_checkbox(@$fpost['askep_luaran']);
$id_kriteria_hasil = hand_checkbox(@$fpost['askep_kriteriahasil']);
$id_int_observasi = hand_checkbox(@$fpost['askep_int_observasi']);
$id_int_terapeutik = hand_checkbox(@$fpost['askep_int_terapi']);
$id_int_edukasi = hand_checkbox(@$fpost['askep_int_edukasi']);
$id_int_kolaborasi = hand_checkbox(@$fpost['askep_int_kolaborasi']);
$id_imp_observasi = hand_checkbox(@$fpost['askep_imp_observasi']);
$id_imp_edukasi = hand_checkbox(@$fpost['askep_imp_edukasi']);
$id_imp_terapeutik = hand_checkbox(@$fpost['askep_imp_terapi']);
$id_imp_kolaborasi = hand_checkbox(@$fpost['askep_imp_kolaborasi']);

$data_ins = array(
    'IDXDAFTAR'=>$idxdaftar,
    'IDXPASIEN'=>$idxpasien,
    'IDRUANG'=>trim($fpost['txtidruang']),
    'NOTT'=>trim($fpost['txtnott']),
    'id_kategori'=>$id_kategori,
    'id_diagnosis'=>$id_diagnosis,
    'id_penyebab'=>$id_penyebab,
    'id_gejala'=>$id_gejala,
    'id_kriteria_luaran'=>$id_kriteria_luaran,
    'id_kriteria_hasil'=>$id_kriteria_hasil,
    'id_int_observasi'=>$id_int_observasi,
    'id_int_terapeutik'=>$id_int_terapeutik,
    'id_int_edukasi'=>$id_int_edukasi,
    'id_int_kolaborasi'=>$id_int_kolaborasi,
    'id_imp_observasi'=>$id_imp_observasi,
    'id_imp_terapeutik'=>$id_imp_terapeutik,
    'id_imp_edukasi'=>$id_imp_edukasi,
    'id_imp_kolaborasi'=>$id_imp_kolaborasi,
    'SHIFT'=>trim($fpost['selshift']),
    'KETERANGAN'=>trim($fpost['txtketerangan']),
    'STATUSID'=>1
);


$this->db->transBegin();
try {
if ($id=='') {
    $data_ins+=[
        'TGL_ASESMEN'=>date_saveto_db($fpost['txttgl']),
        'JENIS_RAWAT'=>$fpost['txtjenis_layanan'],
        'jam_mulai'=>date_saveto_db($fpost['txttgl']),
        'jam_selesai'=>datenow(),
        'CREATED_BY'=>session()->get('idp'),
        'CREATED_DATE'=>datenow()

    ];

    // print_r($data_ins);
    // exit();
    $this->db->table('t_diagnosakeb_implementasi')->insert($data_ins);
 

} else {
   
    /* print_r($data_ins);  print_r($data_ins_detail); 
	exit();*/
    $data_ins+=['MOD_DATE'=>datenow()];
	$this->db->table('t_diagnosakeb_implementasi')->where('id_diagnosakep', $id)->update($data_ins);

}

$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>