<?php
if ($tindak_lanjut=='2') { /* rujuk ranap */
//pendaftran ke ranap	
	
  	$sql_cek = $this->db->query("SELECT * FROM t_orderadmission WHERE IDXDAFTAR='".$this->request->getPost('txtidxdaftar')."'");
		
		
		
	 $data_cek = $sql_cek->getResultArray();
		$idxpasien=@$data_cek[0]['IDXDAFTAR'];
		//validasi data pasien
		if( $sql_cek->getNumRows() > 0 && ($idxdaftar == $idxpasien)){
		$this->db->query("UPDATE t_orderadmission SET NOMR='".$nomr."',POLYPENGIRIM='".$kdpoly."',DRPENGIRIM='".$kddokter."', KDCARABAYAR='".$kdcarabayar."', KDRUJUK='".$kdrujuk."', TGLORDER=CURDATE() WHERE IDXDAFTAR='".$idxdaftar."'");
		}else{
		$this->db->query("INSERT INTO t_orderadmission (IDXDAFTAR,NOMR,POLYPENGIRIM,DRPENGIRIM,KDCARABAYAR,KDRUJUK,TGLORDER) 
					  VALUES('".$idxdaftar."','".$nomr."','".$kdpoly."','".$kddokter."','".$kdcarabayar."','".$kdrujuk."',CURDATE())");
					  
		}

		
} 


else if ($tindak_lanjut=='5' OR $tindak_lanjut=='13') {  /* rujuk atau konsul ke klinik lain */
    /* cek apakah udah ada belom di pendaftaran */ 

    $qcheck1 = $this->db->query("select IDXDAFTAR,NOMR,KDPOLY,TL_KE_KLINIK_LAIN from t_pendaftaran where IDPASIEN='".$this->request->getPost('txtidxpasien')."' and KDPOLY='".$this->request->getPost('selklinikrujuk')."' and NOMR='".$this->request->getPost('txtnomr')."' and TGLREG=CURDATE() order by IDXDAFTAR DESC limit 1"); 
	/*echo $this->request->getPost('selklinikrujuk').' '.$this->request->getPost('txtidxpasien').' '.$this->request->getPost('txtnomr');
	print_r ($qcheck1->getResultArray());*/
	if ($qcheck1->getNumRows()>0 ) {
	//update
	
	//echo 'Ada';
	$rdaftar = $qcheck1->getResultArray();
	$new_idxdaftar = $rdaftar[0]['IDXDAFTAR'];
	
	//echo $new_idxdaftar;
	
	$this->db->query("update t_pendaftaran set KDPOLY='".$this->request->getPost('selklinikrujuk')."',KET_STATUS_KELUAR='".$this->request->getPost('txtcatatan_rujuk')."',NORAWAT='".$this->request->getPost('seljenis_klinik')."' where IDXDAFTAR='".$new_idxdaftar."'");
	} else {
	//echo 'Belum Ada';	
	//insert
	$this->db->query("CREATE TEMPORARY TABLE tmp SELECT * FROM t_pendaftaran WHERE IDXDAFTAR='".$idxdaftar."'");
	$this->db->query("UPDATE tmp SET IDXDAFTAR=NULL");
    $this->db->query("INSERT INTO t_pendaftaran  SELECT * FROM tmp");

// 	$this->db->table('t_pendaftaran')
//     ->where('IDXDAFTAR', $idxdaftar)
//     ->get()
//     ->result();

// $this->db->table('tmp')
//     ->set('IDXDAFTAR', null)
//     ->update();

// $this->db->table('t_pendaftaran')
//     ->insertBatch($tmp);


	/*$this->db->query("insert into t_pendaftaran select * from t_pendaftaran where IDXDAFTAR='".$idxdaftar."'");	*/
	$sql_max = $this->db->query("select MAX(IDXDAFTAR) as maxid from t_pendaftaran limit 1");
	$rmax = $sql_max->getResultArray();
	$maxid = $rmax[0]['maxid'];
	
	$this->db->query("update t_pendaftaran set IDXDAFTAR_LAMA=0,TGLREG=CURDATE(),MASUKPOLY='',KELUARPOLY='',JAMREG=NOW(),NIP='".session()->get('idp')."',CREATED_DATE=NOW(),CREATED_BY='".session()->get('idp')."',KDPOLY='".$this->request->getPost('selklinikrujuk')."',CATATAN='".$this->request->getPost('txtcatatan_rujuk')."',JENISKASUS='".$this->request->getPost('seljenis_klinik')."',KDDOKTER=0,STATUS_KELUAR=0,KET_STATUS_KELUAR='',TL_RANAP_KDDOKTER='',TL_KE_KLINIK_LAIN='',TL_RUMAHSAKIT_ALASAN='',TL_RUMAHSAKIT_LAIN_NAMA='' where IDXDAFTAR='".$maxid."'");
	
	}
} 
?>