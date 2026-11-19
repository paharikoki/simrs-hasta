<?php
$fpost = $this->request->getPost();
$id 	= $fpost['txtID'];
$idxdaftar = $fpost['txtidxdaftar'];
$idxpasien = $fpost['txtidxpasien'];


$data_ins = array( 'IDXDAFTAR'=>$fpost['txtidxdaftar'],'IDXPASIEN'=>$fpost['txtidxpasien'],'IDRUANG'=>$fpost['txtidkamar'],
    'KASUS_BL'=>@$fpost['seljenis_kasus'],
    'NIP_PERAWAT'=>session()->get('idp'),
    'DIAGNOSA'=>@$fpost['txtdiagnosa'],
    'DOKTER_PENGIRIM'=>@$fpost['seldokter'],
    'KELUHAN_UTAMA'=>trim(addslashes(@$fpost['txtkeluhan_utama'])),
    'RIWAYAT_PENYAKIT'=>trim(addslashes(@$fpost['txtriwayat_penyakit'])),
    'TEKANAN_DARAH'=>trim(@$fpost['txttekanan_darah']),
    'NADI'=>trim(@$fpost['txtnadi']),
    'SUHU'=>trim(@$fpost['txtsuhu']),
    'TEKANAN_DARAH_DIASTOLE'=>trim(@$fpost['txttekanan_darah_diastole']),
    'NADI_NOTE'=>trim(@$fpost['selnadi_note']),
    'BAHASA_1' => trim(@$fpost['selbahasa1']),
    'BAHASA_2' => trim(@$fpost['selbahasa2']),
    'BAHASA_KET_1' => trim(@$fpost['selbahasa_ket1']),
    'BAHASA_KET_2' => trim(@$fpost['selbahasa_ket2']),
    'BICARA_1'=> trim(@$fpost['selbicara1']),
    'BICARA_2'=> trim(@$fpost['selbicara2']),
    'BICARA_3'=> trim(@$fpost['selbicara3']),
    'BICARA_4'=> trim(@$fpost['selbicara4']),
    'BICARA_5'=> trim(@$fpost['selbicara5']),
    'BICARA_KET_1'=> trim(@$fpost['selbicara_ket1']),
    'BICARA_KET_2'=> trim(@$fpost['selbicara_ket2']),
    'BICARA_KET_3'=> trim(@$fpost['selbicara_ket3']),
    'BICARA_KET_4'=> trim(@$fpost['selbicara_ket4']),
    'BICARA_KET_5'=> trim(@$fpost['selbicara_ket5']),
    'SUARA_1'=> trim(@$fpost['selsuara1']),
    'SUARA_KET_1'=> trim(@$fpost['selsuara_ket1']),
    'IRAMA_1'=> trim(@$fpost['selirama1']),
    'IRAMA_KET_1'=> trim(@$fpost['selirama_ket1']),
    'ORAL_1'=> trim(@$fpost['seloral1']),
    'ORAL_KET_1'=> trim(@$fpost['seloral_ket1']),
    'ORAL_2'=> trim(@$fpost['seloral2']),
    'ORAL_KET_2'=> trim(@$fpost['seloral_ket2']),
    'ORAL_3'=> trim(@$fpost['seloral3']),
    'ORAL_KET_3'=> trim(@$fpost['seloral_ket3']),
    'ORAL_4'=> trim(@$fpost['seloral4']),
    'ORAL_KET_4'=> trim(@$fpost['seloral_ket4']),
    'MAKAN_1'=> trim(@$fpost['selmakan1']),
    'MAKAN_KET_1'=> trim(@$fpost['selmakan_ket1']),
    'MAKAN_2'=> trim(@$fpost['selmakan2']),
    'MAKAN_KET_2'=> trim(@$fpost['selmakan_ket2']),
    'MAKAN_3'=> trim(@$fpost['selmakan3']),
    'MAKAN_KET_3'=> trim(@$fpost['selmakan_ket3']),
    'MAKAN_4'=> trim(@$fpost['selmakan4']),
    'MAKAN_KET_4'=> trim(@$fpost['selmakan_ket4']),
    'MAKAN_5'=> trim(@$fpost['selmakan5']),
    'MAKAN_KET_5'=> trim(@$fpost['selmakan_ket5']),
    'MAKAN_6'=> trim(@$fpost['selmakan6']),
    'MAKAN_KET_6'=> trim(@$fpost['selmakan_ket6']),
    'DIAGNOSA_TERAPI'=> trim(@$fpost['txtdiag_terapi']),
    'PROGRAM_TERAPI'=> trim(@$fpost['txtprogram']),
    'INTERVENSI'=> trim(@$fpost['txtintervensi'])
);	

$this->db->transBegin();
try{
if (trim($id)=='') {

    $data_ins += ['JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
    'JAM_MULAI'=>date_saveto_db($fpost['start_daftar']),
    'CREATED_BY'=>session()->get('idp'),
    'TGL_ASESMEN'=>date_saveto_db($fpost['txttgl_periksa']),
    'CREATED_DATE'=>datenow(),
    'JAM_SELESAI'=>datenow()
    ];


/*print_r($data_ins);
exit();*/
$builder = $this->db->table('t_terapi_wicara');
$builder->insert($data_ins);


} else {

/* print_r($data_ins);  print_r($data_ins_detail); 
exit();*/
$data_ins += ['MOD_DATE'=>datenow()];
$builder = $this->db->table('t_terapi_wicara');
$builder->where('ID', $id);
$builder->update($data_ins);

/*print_r($data_upd); print_r($data_upd_detail);
exit();*/


}
    
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>            
