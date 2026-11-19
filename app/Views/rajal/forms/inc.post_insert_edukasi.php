<?php
$fpost = $this->request->getPost();
$id 	= $fpost['txtID'];
$idxdaftar = $fpost['txtidxdaftar'];
$idxpasien = $fpost['txtidxpasien'];
if ($fpost['selhambatan']=='Ya') {
$hambatan_edukasi_ada=hand_checkbox(@$fpost['selhambatan_ada']);
} else {$hambatan_edukasi_ada=''; }
$edukasi_kepada=hand_checkbox(@$fpost['seledukasi_kepada']);
$bahasa = hand_checkbox(@$fpost['selbahasa']);
$kebutuhan_edukasi = hand_checkbox(@$fpost['selkebutuhan_edukasi']);

$metode_edukasi =  hand_checkbox(@$fpost['selmetode_edukasi']);
$media_edukasi=  hand_checkbox(@$fpost['selsarana_edukasi']);
$penerima_edukasi = hand_checkbox(@$fpost['selpenerima_edukasi']);
$tgl_reedukasi = (trim(@$fpost['txttgl_reedukasi'])=='')?NULL:date_saveto_db(@$fpost['txttgl_reedukasi']);
    
$data_ins = array(  
    'IDXDAFTAR'=>$idxdaftar,
    'IDXPASIEN'=>$idxpasien,
    'KDPOLY'=>$fpost['txtidkamar'],
    'IDRUANG'=>$fpost['txtidkamar'],
    'NOTT'=>trim(@$fpost['txtnott']),
    'TINGGAL_BERSAMA'=>@$fpost['seltinggal'],
    'HAMBATAN_EDUKASI'=>@$fpost['selhambatan'],
    'HAMBATAN_EDUKASI_ADA'=>$hambatan_edukasi_ada,
    'EDUKASI_KEPADA'=>$edukasi_kepada,
    'KEPERCAYAAN'=>@$fpost['selkepercayaan'],
    'BAHASA'=>$bahasa,
    'BAHASA_DAERAH'=>@$fpost['txtbahasa_daerah'],
    'BAHASA_LAIN'=>@$fpost['txtbahasa_lain'],
    'MENERIMA_EDUKASI'=>@$fpost['selkebutuhan'],
    'PENERJEMAH'=>@$fpost['selpenerjemah'],
    'BACA_TULIS'=>@$fpost['selbacatulis'],
    'CARA_EDUKASI'=>@$fpost['selcara_edukasi'],
    'KEBUTUHAN_EDUKASI'=>$kebutuhan_edukasi,
    'KEBUTUHAN_EDUKASI_LAIN'=>@$fpost['txtkebutuhan_edukasi'],
    'RAJAL'=>@$fpost['txtrajal'],
    'CREATED_BY'=>session()->get('idp')
);

$this->db->transBegin();
try{
if (trim($id)=='') {
$data_ins+=[
    'TANGGAL'=>date_saveto_db(@$fpost['txttgl_edukasi']),
    'CREATED_DATE'=>datenow()
];

// print_r($data_ins);
// exit();
$builder = $this->db->table('t_edukasi_pasien');
$builder->insert($data_ins);

$qmax = $this->db->query("select MAX(ID) as maxid from t_edukasi_pasien where IDXDAFTAR='".$fpost['txtidxdaftar']."' limit 1");	
$rmax = $qmax->getResultArray();
$data_ins_detail = array(
    'IDEDUKASI'=>$rmax[0]['maxid'],
    'TANGGAL'=>date_saveto_db($fpost['txttgl_edukasi']),
    'METODE_EDUKASI'=>$metode_edukasi,
    'LAMA_EDUKASI'=>trim($fpost['txtlama_edukasi']),
    'HASIL_VERIFIKASI'=>$fpost['selhasil_ver'],
    'TGL_RE_EDUKASI'=>$tgl_reedukasi,
    'CREATED_BY'=>session()->get('idp'),
    'MATERI_EDUKASI'=>trim($fpost['txtmateri']),
    'MEDIA_EDUKASI'=>$media_edukasi,
    'PEMBERI_EDUKASI'=>$fpost['selkaryawan'],
    'PENERIMA_EDUKASI'=>$penerima_edukasi,
    'NAMA_PENERIMA_EDUKASI'=>trim(@$fpost['txtnama_penerima_edukasi']),
    'IDKAMAR'=>trim(@$fpost['txtidkamar']),
    'NOTT'=>trim(@$fpost['txtnott'])
);	

$data_ins_detail+=[
    'CREATED_DATE'=>datenow()
];

/*print_r($data_ins);
//exit();*/
$builder = $this->db->table('t_edukasi_pasien_detail');
$builder->insert($data_ins_detail);

    
} else {
    $data_upd = array(  
    'IDXDAFTAR'=>$idxdaftar,
    'IDXPASIEN'=>$idxpasien,
    'KDPOLY'=>$fpost['txtidkamar'],
    'IDRUANG'=>$fpost['txtidkamar'],
    'TINGGAL_BERSAMA'=>$fpost['seltinggal'],
    'HAMBATAN_EDUKASI'=>$fpost['selhambatan'],
    'HAMBATAN_EDUKASI_ADA'=>$hambatan_edukasi_ada,
    'EDUKASI_KEPADA'=>$edukasi_kepada,
    'KEPERCAYAAN'=>$fpost['selkepercayaan'],
    'BAHASA'=>$bahasa,
    'BAHASA_DAERAH'=>$fpost['txtbahasa_daerah'],
    'BAHASA_LAIN'=>$fpost['txtbahasa_lain'],
    'MENERIMA_EDUKASI'=>$fpost['selkebutuhan'],
    'PENERJEMAH'=>$fpost['selpenerjemah'],
    'BACA_TULIS'=>$fpost['selbacatulis'],
    'CARA_EDUKASI'=>$fpost['selcara_edukasi'],
    'KEBUTUHAN_EDUKASI'=>$kebutuhan_edukasi,
    'KEBUTUHAN_EDUKASI_LAIN'=>$fpost['txtkebutuhan_edukasi'],
    'MOD_BY'=>session()->get('idp')
);
/* print_r($data_ins);
exit();*/
$data_upd+=[
    'MOD_DATE'=>datenow()
];

$builder = $this->db->table('t_edukasi_pasieni');
$builder->where('ID', $id);
$builder->update($data_upd);
 
}
    
$this->db->transCommit();
} catch(\Exception $e){
    $this->db->transRollback();
    return $e->getMessage();
}
?>