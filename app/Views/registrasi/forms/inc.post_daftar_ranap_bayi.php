<?php
$fpost = $this->request->getPost();
$tgl_masuk =  date_saveto_db($fpost['txttgl_kunjungan'].' '.$fpost['start_daftar']);
$start_daftar  =  date_saveto_db($fpost['start_daftar']);
$a = datediff_($tgl_masuk, datenow());
$qty = ($a[2]<=1)?1:$a[2];
$idkelompok_pasien = $kelompok_pasien;
$tarif_nominal= $this->simrs->get_tarif_nominal(@$fpost['txtkodetarif'],@$idkelompok_pasien);
if (@$fpost['selrujukan']!==1) {
    $kdrujuk = @$fpost['selrujukan'];
} else {
    $kdrujuk =  @$fpost['selrujukan'];
}

// s: create / insert billing ranap
if (@$fpost['selpenjamin'] == 2) {
    $status_lunas=1;
    $status_final='LUNAS';
    $status_bayar='SELESAI';
} else {
    $status_lunas=0;
    $status_final='BELUM';
    $status_bayar='BELUM';
} 

// s: tarif admin ranap
$idtarif_admin = 8;
$qty_admin = 1;
$tarif_nominal_admin = $this->simrs->get_tarif_nominal($idtarif_admin,@$idkelompok_pasien);
// e: tarif admin ranap

//s: insert order admisi ranap
$data_ins_order = ['IDXDAFTAR'=>$id_daftar,
'IDXPASIEN'=>$idpasien,
'POLYPENGIRIM'=>0,
'DRPENGIRIM'=>@$fpost['seldokter'],
'KDCARABAYAR'=>@$fpost['selpenjamin'],
'KDRUJUK'=>@$kdrujuk,
'TGLORDER'=>curdate()];
$this->db->table('t_orderadmission')->insert($data_ins_order);
//e: insert order admisi ranap

$qmax_order = $this->db->query("select max(IDXORDER) maxid from t_orderadmission limit 1");
$rmax_order = $qmax_order->getResultArray();
$id_order= $rmax_order[0]['maxid'];

$data_ins = array('IDXORDER'=>$id_order,	
'IDXDAFTAR'=>$id_daftar,
'IDXPASIEN'=>$idpasien,	
'NORAWAT'=>$norawat,	
'IDKELOMPOK_PASIEN'=>@$idkelompok_pasien,
'DOKTERPENGIRIM'=>@$fpost['seldokter'],	
'KDCARABAYAR'=>@$fpost['selpenjamin'],
'NOKARTU'=>@$fpost['txtnokartu'],	
'PJ_1'=>trim(esc(@$fpost['txtnama_pj'])),	
'HUBPJ_1'=>@$fpost['selhubungan_pj'],
'ALAMATPJ_1'=>@$fpost['txtalamat_pj'],
'TELP_PJ1'=>@$fpost['txthp_pj'],
'IDRUANG'=>@$fpost['txtidkamar'],
'NOTT'=>@$fpost['txtnott'],
'KELAS_RAWAT'=>@$fpost['selkelas_rawat'],
'TGL_MASUKRS_AWAL'=>$tgl_masuk,
'TGL_MASUKRS'=>$tgl_masuk,
'ALASAN_MASUK'=>1,
'NIP'=>session()->get('idp'),	
'KDRUJUK'=>@$kdrujuk,	
'DOKTERPJ'=>@$fpost['seldokter'],
'IS_TITIPAN'=>0,	
'KELAS_ASAL'=>5,
'KETERANGAN_STATUS_RANAP'=>1,
'STATUSID'=>1,
'PJ_PULANG'=>trim(esc(@$fpost['txtnama_pj'])),	
'HUBPJ_PULANG'=>@$fpost['selhubungan_pj'],
'ALAMATPJ_PULANG'=>@$fpost['txtalamat_pj'],
'TELPPJ_PULANG'=>@$fpost['txthp_pj'],
'CREATED_DATE'=>datenow()
);

// print_r($data_ins);
$this->db->table('t_admission')->insert($data_ins);

$qmax = $this->db->query("select max(ID_ADMISSION) maxid from t_admission limit 1");
$rmax = $qmax->getResultArray();
$id_admission= $rmax[0]['maxid'];

/*INSERT INTO t_history_ranap */
$data_ins_his = array(
'ID_ADMISSION'=>$id_admission,
'IDXDAFTAR'=>$id_daftar,
'IDXPASIEN'=>$idpasien,
'IDKELOMPOK_PASIEN'=>@$idkelompok_pasien,
'KDCARABAYAR'=>@$fpost['selpenjamin'],
'NOKARTU'=>@$fpost['txtnokartu'],
'IDRUANG'=>@$fpost['txtidkamar'],
'NOTT'=>@$fpost['txtnott'],
'KELAS_RAWAT'=>@$fpost['selkelas_rawat'],
'TGL_MASUKRS'=>$tgl_masuk,
'ALASAN_MASUK'=>1,	
'DOKTERPJ'=>@$fpost['seldokter'],
'NIP'=>session()->get('idp'),
'IS_TITIPAN'=>0,	
'KELAS_ASAL'=>5,
'KETERANGAN_STATUS_RANAP'=>1,
'STATUSID'=>1,
'CREATED_DATE'=>datenow()
);	

$this->db->table('t_history_ranap')->insert($data_ins_his);
// print_r($data_ins_his);


$qmaxhis = $this->db->query("select max(ID) maxid1 from t_history_ranap where ID_ADMISSION='".$id_admission."' AND STATUSID=1 limit 1");
$rmaxhis = $qmaxhis->getResultArray();
$idhisranap= @$rmaxhis[0]['maxid1'];

//s: insert billing
//$total_tarif = $tarif_nominal*$qty;
$total_tarif = ($tarif_nominal*$qty) + ($tarif_nominal_admin*$qty_admin); 

$data_bayar = array(
'NORAWAT'=>$norawat,
'IDXPASIEN'=>$idpasien,
'IDXDAFTAR'=>$id_daftar,
'TGLBAYAR'=>$tgl_masuk,   
'JAMBAYAR'=>@$fpost['start_daftar'], 
'SHIFT'=>1,
'UNIT'=>14,
'TOTTARIFRS'=>$total_tarif,
'LUNAS'=>$status_lunas,
'STATUS'=>$status_bayar,
'CREATED_BY'=>session()->get('idp'),
'CREATED_DATE'=>datenow()
);	

$this->db->table('t_billing')->insert($data_bayar);
// print_r($data_bayar);

//s: insert billing detail
$data_bill = array(
//'IDTARIF'=>@$fpost['txtkodetarif'],	
'NORAWAT'=>$norawat,
'IDXPASIEN'=>$idpasien,
'IDXDAFTAR'=>$id_daftar,	
'KDPOLY'=>0,	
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
'KDDOKTER'=>@$fpost['seldokter'],
'TGL_BAYAR'=>curdate(),
'CREATED_DATE'=>datenow(),
'CREATED_BY'=>session()->get('idp'),
'JENIS_LAYANAN'=>4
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




/* s: insert daftar iso ranap */
$data_daftar_iso = array('idxdaftar' => $id_daftar, 
'IDXPASIEN'=>$idpasien,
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
$this->db->table('t_orderadmission')->where('IDXDAFTAR',$id_daftar)->update($data_upd_order);