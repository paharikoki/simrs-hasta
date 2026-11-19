<?php
$fpost = $this->request->getPost();
$idxterapi 	= $fpost['txtidxterapi'];
$idxdaftar = $fpost['txtidxdaftar'];
$idxpasien = $fpost['txtidxpasien'];
$tgl_masuk = date_saveto_db(trim(@$fpost['txttgl_masuk']));
$jam_mulai = $fpost['txtjam_mulai'];
$jam_selesai = date('Y-m-d H:i:s');

$jenis_layanan = $fpost['seljenis_pelayanan'];
$alergi = hand_radio_with_text(@$fpost['selalergi'],@$fpost['txtalergi'],'1');
$jenis_gawat = $fpost['seljenis_kegawatan'];
/* hanya indikator pada level yang dipilih yang disimpan, level lain dikosongkan */
$kolom_gawat = kolom_triase($jenis_gawat);
$p1 = $p2 = $p3 = $p4 = $p5 = $p0 = '';
if ($kolom_gawat!='') {
	$sel_gawat = strtolower($kolom_gawat);
	${$sel_gawat} = hand_checkbox_with_text(@$fpost['sel'.$sel_gawat],@$fpost['txtsel'.$sel_gawat]);
}
$jam_keputusan =  date_saveto_db(trim(@$fpost['txttgl_keputusan']));
$keputusan = hand_checkbox_with_text(@$fpost['selkeputusan'],@$fpost['txtselkeputusan']);
$spesialis = @$fpost['selspesialis'];
$transportasi = hand_radio_with_text(@$fpost['seltransportasi'],@$fpost['txttransportasi'],'Lainnya');
$kegawatan = hand_checkbox(@$fpost['selkegawatan']);

$data_ins = array(  
'IDXDAFTAR'=>$idxdaftar,
'IDXPASIEN'=>$idxpasien,
'TANGGAL_MASUK'=>$tgl_masuk,
'TEKANAN_DARAH'=>trim(@$fpost['txttekanan_darah']),
'TEKANAN_DARAH_DIASTOLE'=>trim(@$fpost['txttekanan_darah_diastole']),
'NADI'=>trim(@$fpost['txtnadi']),
'SUHU'=>trim(@$fpost['txtsuhu']),
'PERNAFASAN'=>trim(@$fpost['txtrr']),
'SPO2'=>trim(@$fpost['txtspo2']),
'GDS'=>trim(@$fpost['txtgds']),
'KEADAAN_UMUM'=>trim(@$fpost['txtkeadaan_umum']),
'GCS'=>trim($fpost['txtgcs']),
'KELUHAN_UTAMA'=>trim(@$fpost['txtkeluhan_utama']),
'CREATED_BY'=>session()->get('idp'),
'JENIS_PELAYANAN'=>$jenis_layanan,
'ALERGI'=>$alergi,
'P1'=>$p1,
'P2'=>$p2,
'P3'=>$p3,
'P4'=>$p4,
'P5'=>$p5,
'P0'=>$p0,
'JENIS_KEGAWATAN'=>$jenis_gawat,
'KEGAWATDARURATAN'=>@$kegawatan,
'KETERANGAN'=>trim(@$fpost['txtketerangan']),
'KEPUTUSAN'=>$keputusan,
'JAM_KEPUTUSAN'=>$jam_keputusan,
'SPESIALIS'=>$spesialis,
'NADI_NOTE'=>@$fpost['selnadi_note'],
'TRANSPORTASI'=>$transportasi
);

$this->db->transBegin();
try{

if (trim($this->request->getPost('txtidxterapi')=='')) {

$data_ins+= ['STATUSID'=>'1','JAM_MULAI'=> $jam_mulai,
    'JAM_SELESAI'=>$jam_selesai,
    'CREATED_DATE'=>datenow()];

    $builder = $this->db->table('t_triase_igd');
    $builder->insert($data_ins);
    
} else {
/* print_r($data_ins);
exit();*/

$builder = $this->db->table('t_triase_igd');
$builder->where('IDXTERAPI', $idxterapi);
$builder->update($data_ins);
}	
$this->db->transCommit();
} catch(\Exception $e){
    $this->db->transRollback();
    return $e->getMessage();
}
					
?>            