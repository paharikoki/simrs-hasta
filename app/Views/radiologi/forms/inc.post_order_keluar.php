	<?php
  $fpost = $this->request->getPost();
	
		$ip	= get_ip(); 
		$kode1 = [];
		foreach($this->request->getPost('kodetarif') as $kode) {
			$kode1[] = $kode;
		}
		$jml_kode	= count($this->request->getPost('kodetarif')); 
    $this->db->transBegin();
		try {
		for ($i = 0; $i < $jml_kode	; $i++) {

			$kdcarabayar=@$fpost['txtkdcarabayar'];
				if ($kdcarabayar==2) {
				$kelompok_pasien = 2;
				$status_bayar = 'LUNAS';
				$is_lunas = 1;
				$selesai = datenow();
			} else if ($kdcarabayar==7) {
				$kelompok_pasien = 3;
				$status_bayar = 'BELUM';
				$is_lunas = 0;
				$selesai = '';
			} else {
				$kelompok_pasien = 1;
				$status_bayar = 'BELUM';
				$is_lunas = 0;
				$selesai = '';
			}

			$data_ins[$i] = array(
				'KODEJASA'=> @$kode1[$i],
				'QTY'=>'1',
				'IP'=>$ip,
				'KET'=>trim(@$fpost['txtalasan_permintaan']),
				'KDDOKTER'=>trim(@$fpost['seldokter']),
				'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
				'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
				'TGLDAFTAR'=>date_saveto_db(@$fpost['txttgl_order']),
				'TGL_MULAI_PERIKSA'=>date_saveto_db(@$fpost['txttgl_periksa']),
				'DIAGNOSA'=>trim(@$fpost['txtdiag']),
        'PEMERIKSAAN_SEBELUMNYA'=>trim(@$fpost['txtpemeriksaan_sebelumnya']),
				'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
				'IDRUANG'=>@$fpost['txtidkamar'],
				'NOTT'=>@$fpost['txtnott'],
				'KHASH'=>@$fpost['txtkhash'],
				'STATUSID'=>2,
				'KELAS'=>@$fpost['txtkelas'],
				'CARABAYAR'=>@$fpost['txtkdcarabayar'],
				'CREATED_BY'=>session()->get('idp'),
				'CREATED_DATE'=>datenow(),
				'ORDER_KELUAR'=>1
			);
			//print_r ($data);
			
			$this->db->table('tmp_cartorderrad')->insert($data_ins[$i]);

			$sql_nourut = $this->mpenunjang->getmax_nomer_penunjang(date('ym'),2);
				if ($sql_nourut->getNumRows() > 0 ) {
					$dat_nourut = $sql_nourut->getResultArray();
					$nourut = $dat_nourut[0]['maxno'] + 1;
					$nolab = date('ym').$nourut;
				} else {
					$nourut = 1;
					$nolab = date('ym').$nourut;
					$this->mpenunjang->ins_nomer_penunjang($nourut,2);
				}

				$tarif[$i] = $this->simrs->get_tarif_nominal(@$kode1[$i],$kelompok_pasien);
				

			$data_ins_2[$i] = array('KODEJASA'=>@$kode1[$i],
					'QTY'=>1,
					'TARIFRS'=>@$tarif[$i],
					'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
					'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
					'TANGGAL_ORDER'=>date_saveto_db(@$fpost['txttgl_order']),
					'KDDOKTER'=>trim(@$fpost['seldokter']),
					'STATUSID'=>'1',
					'PETUGAS'=>session()->get('idp'),
          'PEMERIKSAAN_SEBELUMNYA'=>@$fpost['txtpemeriksaan_sebelumnya'],
					'CREATED_BY'=>session()->get('idp'),
					'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
					'DRPENGIRIM'=>trim(@$fpost['seldokter']),
					'DIAGNOSA'=>trim(@$fpost['txtdiag']),
					'KET'=>trim(@$fpost['txtalasan_permintaan']),
					'CATATAN_ADDORDER'=>'',
					'IDRUANG'=>@$fpost['txtidkamar'],
					'NOTT'=>@$fpost['txtnott'],
					'KHASH'=>@$fpost['txtkhash'],
					'TGL_MULAI'=>date_saveto_db(@$fpost['txttgl_periksa']),
					'NOPERIKSA'=>trim($fpost['txtno_periksa']),
          'KDDOKTER_PEMBACA'=>trim($fpost['seldokter_pembaca']),
					'UKURAN_FILM'=>trim($fpost['txtukuran_film']),
					'IP'=>$ip,
					'KELAS'=>trim(@$fpost['txtkelas']),
					'NORAD'=>$nolab,
					'CREATED_DATE'=>datenow(),
					'ORDER_KELUAR'=>1
	 			);
				
					//print_r($data_ins[$i]);
					//exit();
					$this->db->table('t_radiologi')->insert($data_ins_2[$i]);

					 //insert billing detail
				$data_ins_bill = array('IDTARIF'=>@$kode1[$i],
				'NORAWAT'=>@$fpost['txtnorawat'],
				'ID_ADMISSION'=>trim(@$fpost['txtida']),
				'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
				'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
				'KDPOLY'=>@$fpost['txtidkamar'],
				'IDRUANG'=>@$fpost['txtidkamar'],
				'NOTT'=>@$fpost['txtnott'],
				'TGL_BAYAR'=>curdate(),
				'SHIFT'=>1,
				'PETUGAS_INPUT'=>session()->get('idp'),
				'MULAI'=>datenow(),
				'SELESAI'=>$selesai,
				'STATUS'=>$status_bayar,
				'CARABAYAR'=>@$fpost['txtkdcarabayar'],
				'UNIT'=>29,
				'QTY'=>1,
				'TARIFRS'=>@$tarif[$i],
				'KDDOKTER'=>trim(@$fpost['seldokter']),
				'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
				'CREATED_BY'=>session()->get('idp'),
				'CREATED_DATE'=>datenow()
				);
				
				$this->db->table('t_billing_detail')->insert($data_ins_bill);

    }  

			$this->db->query("update no_penunjang set nomer='".$nourut."' where tanggal='".date('ym')."' and jenis='2'");

			//update billing bayar

			 $qtot = $this->db->query("select SUM(KERINGANAN) keringanan,SUM(TARIFRS) totaltarif from t_billing_detail where NORAWAT ='".$fpost['txtnorawat']."'  and IDXDAFTAR='".trim(@$fpost['txtidxdaftar'])."'");
		   $rtot = $qtot->getResultArray();
		   $tot_keringanan = $rtot[0]['keringanan'];
		   $tottarifs = $rtot[0]['totaltarif'];
		   $jmbayar = $tottarifs - $tot_keringanan;
		   

			$data_bayar  = array('IDXPASIEN' =>trim(@$fpost['txtidxpasien']),
				'IDXDAFTAR' =>trim(@$fpost['txtidxdaftar']),
				'NORAWAT' =>@$fpost['txtnorawat'],
				'TOTTARIFRS' =>@$tottarifs,
				'TOTCOSTSHARING'=> @$tot_keringanan,
				'CARABAYAR' =>@$fpost['txtkdcarabayar'],
				'JMBAYAR'=>$jmbayar,
				'SHIFT'=>1, 
				'UNIT'=>29,
				'LUNAS'=>$is_lunas,
				'STATUS' => $status_bayar,
				'TGLBAYAR'=>curdate(),
				'JAMBAYAR'=>datenow(),
				'MOD_DATE'=>datenow(),
				'MOD_BY'=>session()->get('idp')
			);

				$this->db->table('t_billing')->where('NORAWAT',@$fpost['txtnorawat'])->update($data_bayar);

		$this->db->transCommit();
		} catch(\Exception $e){
			$this->db->transRollback();
			return $e->getMessage();
		}

?>      