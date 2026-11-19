<?php
if ($tindak_lanjut=='2') { /* rujuk ranap */
//pendaftran ke ranap	
	
  	$sql_cek = $this->db->query("SELECT * FROM t_orderadmission WHERE IDXDAFTAR='".$idxdaftar."'");
		
	 $data_cek = $sql_cek->getResultArray();
	 $idxdaftar1=@$data_cek[0]['IDXDAFTAR'];
		//validasi data pasien
		$data_upd1 = array(
			'IDXPASIEN'=>$idxpasien,
			'IDXDAFTAR'=>$idxdaftar,
			'POLYPENGIRIM'=>$this->request->getPost('txtidkamar'),
			'DRPENGIRIM'=>$this->request->getPost('dokter'),
			'KDCARABAYAR'=>$this->request->getPost('kdcarabayar'),
			'KDRUJUK'=>$this->request->getPost('kdrujuk'),
			'TGLORDER'=>datenow()
		);
		if( $sql_cek->getNumRows() > 0 && ($idxdaftar == $idxdaftar1)){

			$builder = $this->db->table('t_orderadmission');	
			$builder->where(['IDXDAFTAR'=>$idxdaftar,'IDXPASIEN'=>$idxpasien]);
			$builder->update($data_upd1);
		// $this->db->query("UPDATE t_orderadmission SET NOMR='".$nomr."',POLYPENGIRIM='".$kdpoly."',DRPENGIRIM='".$kddokter."', KDCARABAYAR='".$kdcarabayar."', KDRUJUK='".$kdrujuk."', TGLORDER=CURDATE() WHERE IDXDAFTAR='".$idxdaftar."'");
		}else{
			$builder = $this->db->table('t_orderadmission');	
			$builder->insert($data_upd1);
		}

		
} 


else if ($tindak_lanjut=='5' OR $tindak_lanjut=='13') {  /* rujuk ke klinik lain */
    /* cek apakah udah ada belom di pendaftaran */ 
    $qcheck1 = $this->db->query("select IDXDAFTAR,IDXPASIEN,KDPOLY,TL_KE_KLINIK_LAIN from t_pendaftaran where IDXPASIEN='".$this->request->getPost('txtidxpasien')."' and KDPOLY='".$this->request->getPost('selklinikrujuk')."' and TGLREG='".curdate()."' 
	order by IDXDAFTAR DESC limit 1"); 
	/*echo $this->request->getPost('selklinikrujuk').' '.$this->request->getPost('txtidxpasien').' '.$this->request->getPost('txtnomr');
	print_r ($qcheck1->getResultArray());*/
	if ($qcheck1->getNumRows()>0 ) {
	//update
	
	//echo 'Ada';
	$rdaftar = $qcheck1->getResultArray();
	$new_idxdaftar = $rdaftar[0]['IDXDAFTAR'];
	
	//echo $new_idxdaftar;
	$data_upd1= array(
		'KDPOLY'=>$this->request->getPost('selklinikrujuk'),
		'KET_STATUS_KELUAR'=>$this->request->getPost('txtcatatan_rujuk')
		// 'JENISKASUS'=$this->request->getPost('seljenis_klinik')
	);
	$builder = $this->db->table('t_pendaftaran');
	$builder->where('IDXDAFTAR',$new_idxdaftar);
	$builder->update($data_upd1);
	// $this->db->query("update t_pendaftaran set KDPOLY='".$this->request->getPost('selklinikrujuk')."',KET_STATUS_KELUAR='".$this->request->getPost('txtcatatan_rujuk')."',JENISKASUS='".$this->request->getPost('seljenis_klinik')."' where IDXDAFTAR='".$new_idxdaftar."'");
	} else {
	//echo 'Belum Ada';	
	//insert
	// $this->db->query("CREATE TEMPORARY TABLE tmp SELECT * FROM t_pendaftaran WHERE IDXDAFTAR='".$idxdaftar."'");
	// $this->db->query("UPDATE tmp SET IDXDAFTAR=NULL");
    // $this->db->query("INSERT INTO t_pendaftaran  SELECT * FROM tmp");
// Ambil data dari t_pendaftaran berdasarkan IDXDAFTAR
$builder = $this->db->table('t_pendaftaran');
$query   = $builder->getWhere(['IDXDAFTAR' => $idxdaftar]);
$data    = $query->getResultArray();

// Ubah nilai IDXDAFTAR menjadi NULL
foreach ($data as &$row) {
    $row['IDXDAFTAR'] = null;
}

// Masukkan data baru ke dalam t_pendaftaran
if (!empty($data)) {
    $this->db->table('t_pendaftaran')->insertBatch($data);
}


	/*$this->db->query("insert into t_pendaftaran select * from t_pendaftaran where IDXDAFTAR='".$idxdaftar."'");	*/
	$sql_max = $this->db->query("select MAX(IDXDAFTAR) as maxid from t_pendaftaran limit 1");
	$rmax = $sql_max->getResultArray();
	$maxid = $rmax[0]['maxid'];
	
	$data_upd1 = array(
		 'TGLREG'=>curdate(),
		 'MASUKPOLY'=>'',
		 'KELUARPOLY'=>'',
		 'JAMREG'=>datenow(),
		 'CREATED_DATE'=>datenow(),
		 'CREATED_BY'=>session()->get('idp'),
		 'KDPOLY'=>$this->request->getPost('selklinikrujuk'),
		 'CATATAN'=>$this->request->getPost('txtcatatan_rujuk'),
		 'JENISKASUS'=>$this->request->getPost('seljenis_klinik'),
		 'KDDOKTER'=>@$this->request->getPost('seldokterrujuk'),
		 'STATUS_KELUAR'=>'',
		 'KET_STATUS_KELUAR'=>'',
		 'TL_RANAP_KDDOKTER'=>'',
		 'TL_KE_KLINIK_LAIN'=>'',
		 'TL_RUMAHSAKIT_ALASAN'=>'',
		 'TL_RUMAHSAKIT_LAIN_NAMA'=>'',
		 'TL_KDDOKTER_RUJUK_KLINIK'=>''
	);
	$builder = $this->db->table('t_pendaftaran');
	$builder->where('IDXDAFTAR',$maxid);
	$builder->update($data_upd1);

	$data_daftar_iso = array('IDXDAFTAR' => $maxid, 'IDXPASIEN'=>$idxpasien,'START_DAFTAR' => datenow(),'KDPOLY'=>$this->request->getPost('selklinikrujuk'));
	$builder = $this->db->table('t_pendaftaran_iso');		

	// s: hit to antrian / antrol jkn

	//e: hit to antrian / antrol jkn
     //then stop daftar get datime from antrol 
	$data_daftar_iso += array('STOP_DAFTAR'=>date('Y-m-d H:i:s', strtotime('+2 minutes')));											 
	
	//print_r($data_daftar_iso);
	//exit();
	$builder->insert($data_daftar_iso);
	}
} 
?>