<?php    
$fpost = $this->request->getPost();    
$id = $fpost['txtidt'];
   $tgl_keluarrs = (trim($fpost['txttgl_keluar'])!='')?date_saveto_db($fpost['txttgl_keluar']):NULL;	
		
		$tgl_kontrol = trim($fpost['txttgl_kontrol'])!=''?date('Y-m-d',strtotime($fpost['txttgl_kontrol'])):NULL;	
		$klinik = (trim($fpost['selklinik'])!='')?$fpost['selklinik']:NULL;	
		  
		$icd10_kode1 =$icd10_kode2='';
		$diagnosa_medis1 =$diagnosa_medis2='';
		for ($i=1;$i<=10;$i++) {
		  ${"icd10_kode$i"} = $this->request->getPost('txticd10_kode_'.$i.'') ? $this->request->getPost('txticd10_kode_'.$i.'') : ''; 
		  ${"diagnosa_medis$i"} = $this->request->getPost('txticd10x_'.$i.'') ? $this->request->getPost('txticd10x_'.$i.'') : ''; 
		}


     	$icd9_kode1 =$icd9_kode2='';
		$nama_icd91 = $nama_icd92='';
		for ($i=1;$i<=10;$i++) {	    	
		  ${"icd9_kode$i"} =  $this->request->getPost('txticd9_kode_'.$i.'') ? $this->request->getPost('txticd9_kode_'.$i.'') : '';        
		  ${"nama_icd9$i"} = $this->request->getPost('txticd9x_'.$i.'') ? $this->request->getPost('txticd9x_'.$i.'') : '';  
		}
		
		// $idresep = @implode(',',@$fpost['selobat']);
		// $idresep_racikan = @implode(',',@$fpost['selobat1']);

		$idresep = is_array(@$this->request->getPost('selobat')) ? implode(',', @$this->request->getPost('selobat')) : '';
		$idresep_racikan = is_array(@$this->request->getPost('selobat1')) ? implode(',', @$this->request->getPost('selobat1')) : '';

		// $idresep = @implode(',',array_filter(@$this->request->getPost('selobat')));
		// $idresep_racikan = @implode(',',array_filter(@$this->request->getPost('selobat1')));

		$data_ins = array(
		'IDXPASIEN'=>@$fpost['txtidxpasien'],
		'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
		'TGL_KRS'=>$tgl_keluarrs,
		'PEMERIKSAAN_FISIK'=>trim(@$fpost['txtpemeriksaan_fisik']),
		'KDDOKTER_PJ'=>@$fpost['seldokter'],
		'KDDOKTER_RUANGAN'=>@$fpost['seldokter_rawat1'],
		'KDDOKTER_RUANGAN1'=>@$fpost['seldokter_rawat2'],
		'ICD_CODE1'=>$icd10_kode1,	
		'ICD_CODE2'=>$icd10_kode2,	
		'ICD_CODE3'=>$icd10_kode3,
		'ICD_CODE4'=>$icd10_kode4,	
		'ICD_CODE5'=>$icd10_kode5,	
		'ICD_CODE6'=>$icd10_kode6,	
		'ICD_CODE7'=>$icd10_kode7,	
		'ICD_CODE8'=>$icd10_kode8,	
		'ICD_CODE9'=>$icd10_kode9,	
		'ICD_CODE10'=>$icd10_kode10,	
		'DIAGNOSA_MEDIS'=>$diagnosa_medis1,
		'DIAGNOSA_MEDIS2'=>$diagnosa_medis2,
		'DIAGNOSA_MEDIS3'=>$diagnosa_medis3,
		'DIAGNOSA_MEDIS4'=>$diagnosa_medis4,
		'DIAGNOSA_MEDIS5'=>$diagnosa_medis5,
		'DIAGNOSA_MEDIS6'=>$diagnosa_medis6,
		'DIAGNOSA_MEDIS7'=>$diagnosa_medis7,
		'DIAGNOSA_MEDIS8'=>$diagnosa_medis8,
		'DIAGNOSA_MEDIS9'=>$diagnosa_medis9,
		'DIAGNOSA_MEDIS10'=>$diagnosa_medis10,
		'NAMA_ICD9'=>$nama_icd91,
		'NAMA_ICD92'=>$nama_icd92,
		'NAMA_ICD93'=>$nama_icd93,
		'NAMA_ICD94'=>$nama_icd94,
		'NAMA_ICD95'=>$nama_icd95,
		'NAMA_ICD96'=>$nama_icd96,
		'NAMA_ICD97'=>$nama_icd97,
		'NAMA_ICD98'=>$nama_icd98,
		'NAMA_ICD99'=>$nama_icd99,
		'NAMA_ICD910'=>$nama_icd910,
		'ICD_91'=>$icd9_kode1,	
		'ICD_92'=>$icd9_kode2,	
		'ICD_93'=>$icd9_kode3,	
		'ICD_94'=>$icd9_kode4,	
		'ICD_95'=>$icd9_kode5,	
		'ICD_96'=>$icd9_kode6,	
		'ICD_97'=>$icd9_kode7,
		'ICD_98'=>$icd9_kode8,	
		'ICD_99'=>$icd9_kode9,	
		'ICD_910'=>$icd9_kode10,
		'TENSI'=>trim(@$fpost['txttekanan_darah']),
		'NADI'=>trim(@$fpost['txtnadi']),
		'PERNAFASAN'=>trim(@$fpost['txtrr']),
		'SUHU'=>trim(@$fpost['txtsuhu']),
		'TGL_KONTROL'=>$tgl_kontrol,
		'KDPOLY'=>$klinik,
		'CARA_KELUAR'=>@$fpost['selkeluar'],
		'NAMA_RS'=>trim(@$fpost['txtrs']),
		'IDRUANG'=>$fpost['txtidkamar'],
		'NOTT'=>$fpost['txtnott'],
		'IDRESEP'=>@$idresep,
		'IDRESEP_RACIKAN'=>@$idresep_racikan,
		'CATATAN'=>trim($fpost['txtcatatan']),
		'INDIKASI_DIRAWAT'=>trim($fpost['txtindikasi_dirawat']),
		'INSTRUKSI_TINDAK_LANJUT'=>trim($fpost['txtanjuran']),
		'PENUNJANG_LAIN'=>trim(@$fpost['txtpemeriksaan_penunjang']),
		'NADI_NOTE'=>trim(@$fpost['selnadi_note']),
		'TENSI_DIASTOLE'=>trim($fpost['txttekanan_darah_diastole']),
		'KESADARAN_UMUM'=>trim($fpost['txtkesadaran_umum']),
		'SKOR_NYERI'=>@$fpost['selskor_nyeri'],
		'OBAT_PULANG'=>trim(@$fpost['txtobat_pulang']),
		'STATUSID'=>1,		
		'IS_PERSALINAN'=>@$fpost['cekpersalinan'] ?? 0
		);

		$data_persalinan = [
			'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
			'NORAWAT'=>@$fpost['txtnorawat'],
			'IDXPASIEN'=>@$fpost['txtidxpasien'],
			'NOMR'=>@$fpost['txtnomr'],
			'USIA_KEHAMILAN'=>trim(@$fpost['txtusia_kehamilan']),
			'GRAVIDA'=>trim(@$fpost['txtgravida']),
			'PARTUS'=>trim(@$fpost['txtpartus']),
			'ABORTUS'=>trim(@$fpost['txtabortus']),
			'ONSET_KONTRAKSI'=>trim(@$fpost['selonset_kontraksi']),
			'DELIVERY_SEQUENCE'=>1,
			'DELIVERY_DTTM'=>date_saveto_db(trim(@$fpost['txtwaktu_kelahiran'])),
			'DELIVERY_METHOD'=>trim(@$fpost['selcara_kelahiran']),
			'LETAK_JANIN'=>trim(@$fpost['selletak_presentasi']),
			'KONDISI'=>trim(@$fpost['selkondisi']),
			'SHK_SPESIMEN_AMBIL'=>trim(@$fpost['selshk_ambil']),
			'SHK_LOKASI'=>trim(@$fpost['sellokasi_ambil']),
			'SHK_SPESIMEN_DTTM'=>date_saveto_db(trim(@$fpost['txtwaktu_ambil_shk'])),
			'SHK_ALASAN'=>trim(@$fpost['seltidak_ambil'])
			];


		// print_r($data_persalinan);
		// exit();


$this->db->transBegin();
try {		
		if ($id=='') {
			// print_r($data_ins);
			// exit();
			$data_ins+=[
				'CREATED_BY'=>session()->get('idp'),
				'CREATED_DATE'=>datenow()				
			];
		
			$this->db->table('t_resumemedis_ranap')->insert($data_ins);

			if (@$fpost['cekpersalinan']=='1') : 
				$record = $this->db->table('t_persalinan')
				->where('IDXDAFTAR', @$fpost['txtidxdaftar'])
				->where('IDXPASIEN', @$fpost['txtidxpasien'])
				->where('DELIVERY_SEQUENCE', 1)
				->where('STATUSID', 1)
				->get()
				->getFirstRow();  

				if ($record) {
						$this->db->table('t_persalinan')->where('ID', $record->ID)->update($data_persalinan);
				} else {
					$data_persalinan += [
						'CREATED_BY'=>session()->get('idp'),
						'CREATED_DATE'=>datenow(),
						'STATUSID'=>1
					];
						$this->db->table('t_persalinan')->insert($data_persalinan);
				}
			endif;
		 	   
		} else {
			//print_r($data_ins);
			//exit();
			$data_ins+=[
				'MOD_BY'=>session()->get('idp'),
				'MOD_DATE'=>datenow()				
			];
		
			$this->db->table('t_resumemedis_ranap')->where('ID', $id)->update($data_ins);

			if (@$fpost['cekpersalinan']=='1') : 
				$record = $this->db->table('t_persalinan')
				->where('IDXDAFTAR', @$fpost['txtidxdaftar'])
				->where('IDXPASIEN', @$fpost['txtidxpasien'])
				->where('DELIVERY_SEQUENCE', 1)
				->where('STATUSID', 1)
				->get()
				->getFirstRow();  

				if ($record) {
						$this->db->table('t_persalinan')->where('ID', $record->ID)->update($data_persalinan);
				} else {
						$data_persalinan += [
						'CREATED_BY'=>session()->get('idp'),
						'CREATED_DATE'=>datenow(),
						'STATUSID'=>1
					];
						$this->db->table('t_persalinan')->insert($data_persalinan);
				}
			endif;

		}

		if ($this->db->transStatus() === false) {
        throw new \RuntimeException($this->db->error()['message']);
    }

    $this->db->transCommit();


} catch (\Throwable $e) {
    $this->db->transRollback();
    return $e->getMessage();
}
?>		