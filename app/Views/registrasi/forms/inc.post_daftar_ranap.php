<?php
$fpost = $this->request->getPost();
$this->db->transBegin();
try {
$tgl_masuk = date_saveto_db(@$fpost['txttgl_masuk']);
$start_daftar  = date('H:i:s',strtotime(@$fpost['start_daftar']));
$a = datediff_($tgl_masuk, datenow());
$qty = ($a[2]<=1)?1:$a[2];


$kdrujuk = hand_radio_with_text(@$fpost['selrujukan'],@$fpost['selrujukan'],@$fpost['txtrujukan']);

// s: create / insert billing ranap
if (@$fpost['selpenjamin'] == 2) {
    $status_lunas=1;
    $status_bayar = 'SELESAI';
    $status_final='LUNAS';
    $idkelompok_pasien =  2;
} else {
    $status_lunas=0;
     $status_bayar = 'BELUM';
    $status_final='BELUM';
    $idkelompok_pasien =  trim(@$fpost['txtidkelompok_pasien']);
} 
 $tarif_nominal= $this->simrs->get_tarif_nominal(@$fpost['txtkodetarif'],@$idkelompok_pasien);
// s: tarif admin ranap
$idtarif_admin = 8;
$qty_admin = 1;
$tarif_nominal_admin = $this->simrs->get_tarif_nominal($idtarif_admin,@$idkelompok_pasien);
// e: tarif admin ranap

$data_ins = array('IDXORDER'=>@$fpost['txtidxorder'],	
'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
'IDXPASIEN'=>@$fpost['txtidxpasien'],	
'NORAWAT'=>@$fpost['txtnorawat'],	
'IDKELOMPOK_PASIEN'=>@$idkelompok_pasien,
'DOKTERPENGIRIM'=>@$fpost['kddokter'],	
'KDCARABAYAR'=>@$fpost['selpenjamin'],
'NOKARTU'=>trim(@$fpost['txtnokartu']),	
'NOSEP'=>trim(@$fpost['txtnosep_ranap']),
'NOSPRI'=>trim(@$fpost['txtnospri']),
'TGLSPRI'=>date_saveto_db(@$fpost['txttgl_spri']),
'PJ_1'=>trim(esc(@$fpost['txtnama_pj'])),	
'HUBPJ_1'=>@$fpost['selhubungan_pj'],
'ALAMATPJ_1'=>@$fpost['txtalamat_pj'],
'TELP_PJ1'=>@$fpost['txthp_pj'],
'IDRUANG'=>@$fpost['txtidkamar'],
'NOTT'=>@$fpost['txtnott'],
'KELAS_RAWAT'=>@$fpost['selkelas_rawat'],
'TGL_MASUKRS_AWAL'=>$tgl_masuk,
'TGL_MASUKRS'=>$tgl_masuk,
'ICD_MASUK_1'=>@$fpost['txtdiagnosa_1'],	
'ICD_MASUK_2'=>@$fpost['txtdiagnosa_2'],
'ICD10_MASUK'=>trim(@$fpost['txticd10_masuk']),	
'ALASAN_MASUK'=>@$fpost['selmasuk'],
'NIP'=>session()->get('idp'),	
'KDRUJUK'=>@$kdrujuk,	
'DOKTERPJ'=>@$fpost['seldokter_pj'],	
'IS_TITIPAN'=>@$fpost['selpasien_titipan'],
'KETERANGAN_STATUS_RANAP'=>@$fpost['selketerangan'],
'KELAS_ASAL'=>@$fpost['selkelas_asal'],
'STATUSID'=>1,
'PJ_PULANG'=>trim(esc(@$fpost['txtnama_pj'])),	
'HUBPJ_PULANG'=>@$fpost['selhubungan_pj'],
'ALAMATPJ_PULANG'=>@$fpost['txtalamat_pj'],
'TELPPJ_PULANG'=>@$fpost['txthp_pj'],
'CREATED_DATE'=>datenow()
);

// print_r($data_ins);
// exit();
$this->db->table('t_admission')->insert($data_ins);


$qmax = $this->db->query("select max(ID_ADMISSION) maxid from t_admission limit 1");
$rmax = $qmax->getResultArray();
$id_admission= $rmax[0]['maxid'];


/*INSERT INTO t_history_ranap */
$data_ins_his = array(
'ID_ADMISSION'=>$id_admission,
'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
'IDXPASIEN'=>	@$fpost['txtidxpasien'],
'IDKELOMPOK_PASIEN'=>@$idkelompok_pasien,
'KDCARABAYAR'=>@$fpost['selpenjamin'],
'NOKARTU'=>@$fpost['txtnokartu'],
'IDRUANG'=>@$fpost['txtidkamar'],
'NOTT'=>@$fpost['txtnott'],
'KELAS_RAWAT'=>@$fpost['selkelas_rawat'],
'TGL_MASUKRS'=>$tgl_masuk,
'ALASAN_MASUK'=>@$fpost['selmasuk'],	
'DOKTERPJ'=>@$fpost['dokterpj'],
'NIP'=>session()->get('idp'),
'STATUSID'=>1,
'IS_TITIPAN'=>@$fpost['selpasien_titipan'],
'KETERANGAN_STATUS_RANAP'=>@$fpost['selketerangan'],
'ID_TRANSFER'=>@$fpost['txtid_transfer'],
'KELAS_ASAL'=>@$fpost['selkelas_asal'],
'CREATED_DATE'=>datenow()
);	

$this->db->table('t_history_ranap')->insert($data_ins_his);
// print_r($data_ins_his);


$qmaxhis = $this->db->query("select max(ID) maxid1 from t_history_ranap where ID_ADMISSION='".$id_admission."' AND STATUSID=1 limit 1");
$rmaxhis = $qmaxhis->getResultArray();
$idhisranap= @$rmaxhis[0]['maxid1'];

//s: insert billing detail
$data_bill = array(
//'IDTARIF'=>@$fpost['txtkodetarif'],	
'NORAWAT'=>$fpost['txtnorawat'],
'IDXPASIEN'=>@$fpost['txtidxpasien'],
'IDXDAFTAR'=>@$fpost['txtidxdaftar'],	
'KDPOLY'=>@$fpost['klinik_asal'],	
'IDRUANG'=>@$fpost['txtidkamar'],	
'NOTT'=>@$fpost['txtnott'],
'SHIFT'=>1,	
'PETUGAS_INPUT'=>session()->get('idp'),
'MULAI'=>$tgl_masuk,
'STATUS'=>$status_final,	
'JENIS_LAYANAN'=>4,
'CARABAYAR'=>@$fpost['selpenjamin'],	
'UNIT'=>14, //id unit ins. ranap
//'QTY'=>$qty,
//'TARIFRS'=>$tarif_nominal,	
'IDHISRANAP'=>$idhisranap,
'TGL_BAYAR'=>curdate(),
'CREATED_BY'=>session()->get('idp'),
'CREATED_DATE'=>datenow(),
);



$data_insert = [
    array_merge($data_bill, [
        'IDTARIF' => @$fpost['txtkodetarif'],
        'QTY' => $qty,
        'TARIFRS' => $tarif_nominal,
        
    ]),
    array_merge($data_bill, [
        'IDTARIF' => $idtarif_admin,
        'QTY' => $qty_admin,
        'TARIFRS' => $tarif_nominal_admin,
    ]),
];

$this->db->table('t_billing_detail')->insertBatch($data_insert);

//$this->db->table('t_billing_detail')->insert($data_bill);
// print_r($data_bill);


//s: insert bayar ranap
$total_tarif = ($tarif_nominal*$qty) + ($tarif_nominal_admin*$qty_admin); 

$data_bayar = array(
'TOTTARIFRS'=>$total_tarif,
'LUNAS'=>$status_lunas,
'STATUS'=>$status_bayar
);	

$this->db->table('t_billing')->where('NORAWAT',@$fpost['NORAWAT'])->update($data_bayar);
// print_r($data_bayar);

/* s: insert daftar iso ranap */
$data_daftar_iso = array('idxdaftar' => $fpost['txtidxdaftar'], 
'IDXPASIEN'=>$fpost['txtidxpasien'],
'start_daftar' => $start_daftar,
'stop_daftar' => curtime(),
'ID_ADMISSION'=>$id_admission);

$this->db->table('t_pendaftaran_iso_ranap')->insert($data_daftar_iso);
// print_r($data_daftar_iso);
//exit();
/* s: insert daftar iso ranap */
$data_upd_order =['STATUS'=>2,'MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp')];
// print_r($data_upd_order);
// exit();
$this->db->table('t_orderadmission')->where('IDXDAFTAR',$fpost['txtidxdaftar'])->update($data_upd_order);

$this->db->transCommit();
} catch(\Exception $e){
    $this->db->transRollback();
    return $e->getMessage();
}
?>