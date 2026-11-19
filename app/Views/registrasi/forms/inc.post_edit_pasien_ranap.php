<?php
$fpost = $this->request->getPost();
$this->db->transBegin();
try {
	  
		$tgl_masuk = date_saveto_db(@$fpost['txttgl_masuk']);
		$a = datediff_($tgl_masuk, datenow());
		$qty = ($a[2]<=1)?1:$a[2];
		
	
		$kdrujuk = @$fpost['selrujukan'];

			// s: create / insert billing ranap
			if ($fpost['selpenjamin'] >= 2) {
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

			//edit data di admission
			$data_upd = array('IDXDAFTAR'=>@$fpost['txtidxdaftar'],
			'IDXPASIEN'=>@$fpost['txtidxpasien'],	
			'NORAWAT'=>@$fpost['txtnorawat'],	
			'IDKELOMPOK_PASIEN'=>@$idkelompok_pasien,
			'DOKTERPENGIRIM'=>@$fpost['kddokter'],	
			'KDCARABAYAR'=>@$fpost['selpenjamin'],
			'NOKARTU'=>trim(@$fpost['txtnokartu']),	
			'NOSEP'=>trim(@$fpost['txtnosep_ranap']),
			'NOSPRI'=>trim(@$fpost['txtnospri']),
			'TGLSPRI'=>date_saveto_db(@$fpost['txttgl_spri']),
			'PJ_1'=>@$fpost['txtnama_pj'],	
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
			'MOD_DATE'=>datenow(),
			'MOD_BY'=>session()->get('idp'));

  // print_r($data_upd);
	// exit();
	$this->db->table('t_admission')->where('ID_ADMISSION', trim($fpost['txtida']))->update($data_upd);
		
			
		//update history ranap based on id histori

		$data_upd_his1 = array('KELAS_RAWAT'=>@$fpost['selkelas_rawat'],'TGL_MASUKRS'=>$tgl_masuk,'ALASAN_MASUK'=>@$fpost['selmasuk'],
		'DOKTERPJ'=>@$fpost['seldokter_pj'],'MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow());
		$this->db->table('t_history_ranap')->where('ID', @$fpost['txtidhis'])->update($data_upd_his1);  
	  // print_r($data_upd_his1);
		// exit();

		/* jika <=1 dari tanggal masuk, update billranap dan bayarranap */
		if ($a[2]<=1 ) {
				
				/*t_history_ranap : update old than insert new*/

			$data_upd_his = array('STATUSID'=>0,'MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow());
			$this->db->table('t_history_ranap')->where('ID', $this->request->getPost('txtidhis'))->update($data_upd_his); 
			//print_r($data_upd_his);

			$data_ins_his = array(
			'ID_ADMISSION'=>	$this->request->getPost('txtida'),
			'IDXDAFTAR'=>$this->request->getPost('txtidxdaftar'),
			'IDXPASIEN'=>	$this->request->getPost('txtidxpasien'),
			'KDCARABAYAR'=>$this->request->getPost('selpenjamin'),
			'NOKARTU'=>trim($this->request->getPost('txtnokartu')),
			'IDRUANG'=>$this->request->getPost('txtidkamar'),
			'NOTT'=>$this->request->getPost('txtnott'),
			'KELAS_RAWAT'=>$this->request->getPost('selkelas_rawat'),
			'TGL_MASUKRS'=>$tgl_masuk,
			'ALASAN_MASUK'=>	$this->request->getPost('selmasuk'),	
			'DOKTERPJ'=>	$this->request->getPost('seldokter_pj'),
			'NIP'=>session()->get('idp'),
			'STATUSID'=>1,
			'CREATED_DATE'=>datenow()
			);	

			$this->db->table('t_history_ranap')->insert($data_ins_his);
			//print_r($data_ins_his);
			
					
			//get no billing
			$qmax = $this->db->query("select NORAWAT from t_billing where IDXDAFTAR='".$this->request->getPost('txtidxdaftar')."' and IDXPASIEN='".$this->request->getPost('txtidxpasien')."' limit 1");
			if ($qmax->getNumRows() > 0 ) {
						$rbill = $qmax->getResultArray();
						$nobill = @$rbill[0]['NORAWAT'];
			} 
					
			$qmaxhis = $this->db->query("select max(ID) maxid1 from t_history_ranap where ID_ADMISSION='".$this->request->getPost('txtida')."' and STATUSID=1 limit 1");
			$rmaxhis = $qmaxhis->getResultArray();
			$idhisranap= @$rmaxhis[0]['maxid1'];

					//khusus tarif akomodasi ganti dengan yg baru, yg tindakan ganti ruang
					
			//s: update semua transaksi bill ranap dengan koreksi ruangan dan nott 
			$data_bill_update = array(
			'STATUS'=>$status_final,	
			'CARABAYAR'=>$this->request->getPost('selpenjamin'),	
			'IDRUANG'=>$this->request->getPost('txtidkamar'),	
			'NOTT'=>	$this->request->getPost('txtnott'),
			'MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow()
			);
		
			$this->db->table('t_billing_detail')->where('ID_ADMISSION', $this->request->getPost('txtida'))->update($data_bill_update); 
			// print_r($data_bill_update);
      // exit();
			//upd khusus tarif akomodasi

			$data_upd_billranap = array('IDTARIF'=>$this->request->getPost('txtkodetarif'),'QTY'=>$qty,'TARIFRS'=>@$tarif_nominal,'IDHISRANAP'=>$idhisranap,'MOD_DATE'=>datenow());
			$this->db->table('t_billing_detail')->where(array('ID_ADMISSION'=>$this->request->getPost('txtida'),'IDTARIF'=>$this->request->getPost('txtkodetarif_awal')))->update($data_upd_billranap);


			//s: update bayar ranap
			$total_bill = 0;
			$qsum = $this->db->query("select IDTARIF,(QTY*TARIFRS) as SUBTOTAL from t_billing_detail where ID_ADMISSION='".$this->request->getPost('txtida')."'");
			foreach ($qsum->getResultArray() as $rsum) :
			$total_bill = $total_bill + $rsum['SUBTOTAL'];
			endforeach;

			$data_bayar_upd = array(
			'CARABAYAR'=>$this->request->getPost('selpenjamin'),	
			'TOTTARIFRS'=>$total_bill,	
			'JMLBAYAR'=>$total_bill,
			'LUNAS'=>$status_final,
			'STATUS'=>$status_bayar,
			'MOD_BY'=>session()->get('idp'),
			'MOD_DATE'=>datenow()
			);	
		
			$this->db->table('t_billing')->where('NORAWAT', $nobill)->update($data_bayar_upd);
		//print_r($data_bayar);
		}


	if ($this->db->transStatus() === false) {
    print_r($this->db->error());
    $this->db->transRollback();
    exit('Query gagal');
	}

	$this->db->transCommit();
	} catch(\Exception $e){
		$this->db->transRollback();
		return $e->getMessage();
	}

	
?>