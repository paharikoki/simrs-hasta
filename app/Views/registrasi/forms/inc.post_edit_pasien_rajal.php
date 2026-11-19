<?php
 $fpost = $this->request->getPost();
$this->db->transBegin();
try {
    /* s: define variable post */
   
    $status_pasien   = @$fpost['selstatus_pasien'];
    $dokter= @$fpost['seldokter']; $total_billing = 0;
		$ketemu=0;  
    $shift=1;
    $nomr = trim(@$fpost['txtnomr']);
    $idpasien = trim(@$fpost['txtID']);
    $idxdaftar = trim(@$fpost['txtidxdaftar']);
    $tgl_lahir = date_saveto_db(@$fpost['txttgl_lahir'],1); 
    $kdpoly    = @$fpost['selklinik'];
    $jenis_kasus = @$fpost['seljenis_kasus'];
    $nama_pasien = trim(esc(@$fpost['txtnama']));

    $tgl_reg = date_saveto_db(@$fpost['txttgl_kunjungan'],1); 
   
    $jenis_penjamin = @$fpost['selpenjamin'];
			// $kelompok_pasien = ($jenis_penjamin==2)?'2':'1';
			if ($jenis_penjamin==2) {
				$kelompok_pasien = 2;
				$status_bayar = 'LUNAS';
				$is_lunas = 1;
				$selesai = datenow();
			} else if ($jenis_penjamin==7) {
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


  if (@$fpost['selrujukan']!==1) {
				$kdrujuk = @$fpost['selrujukan'];
			} else {
				$kdrujuk =  @$fpost['selrujukan'];
			}
			
		  $transportasi = hand_radio_with_text(@$fpost['seltransportasi'],trim(@$fpost['txttransportasi']),6);
			$jenis_layanan = 3;

    /* e: define variable post */
      
    	$data_pasien = array('NOMR'=>@$nomr,
			'TITLE'=>trim(@$fpost['seltitle']),
			'NAMA'=>$nama_pasien,
			'TEMPAT'=>trim(@$fpost['txttempat_lahir']),
			'TGLLAHIR'=>$tgl_lahir,
			'JENISKELAMIN'=>trim(@$fpost['selgender']),
			'ALAMAT'=>trim(@$fpost['txtalamat']),
			'ALAMAT_KTP'=>trim(@$fpost['txtalamat_ktp']),											
			'NOKTP'=>trim(@$fpost['txtnik']),											
			'IDKELURAHAN'=>trim(@$fpost['selkelurahan']),
			'IDKECAMATAN'=>trim(@$fpost['selkecamatan']),
			'IDKOTA'=>trim(@$fpost['selkota']),
			'IDPROVINSI'=>trim(@$fpost['selprovinsi']),
			'NOHP'=>trim(@$fpost['txtno_hp']),
			'NOTELP'=>trim(@$fpost['txtno_telp']),
			'STATUS_KAWIN'=>trim(@$fpost['selstatus_kawin']),
			'ISTRISUAMI'=>trim(esc(@$fpost['txtnama_pasangan'])),											
			'AGAMA'=>trim(@$fpost['selagama']),
			'PENDIDIKAN'=>trim(@$fpost['selpendidikan']),											
			'PEKERJAAN'=>trim(@$fpost['selpekerjaan']),
			'IDCARABAYAR'=>$jenis_penjamin,
			'WARGA_NEGARA'=>trim(@$fpost['selwn']),
			'ASAL_WNA'=>trim(@$fpost['txtnegara']),											
			'PJ_NAMA'=>trim(@$fpost['txtnama_pj']),
			'PJ_HUBUNGAN'=>trim(@$fpost['selhubungan_pj']),
			'PJ_ALAMAT'=>trim(@$fpost['txtalamat_pj']),
			'PJ_PHONE'=>trim(@$fpost['txthp_pj']),
			// 'PJ_PHONE_1'=>trim(@$fpost['txttelp_pj']),
			// 'PJ_JENIS_KELAMIN'=>@$fpost['selgender_pj'],
			// 'PJ_TGL_LAHIR'=>@$tgl_lahir_pj,
			// 'PJ_PEKERJAAN'=>trim(@$fpost['selpekerjaan_pj']),
			'PASIEN_IS_PJ'=>trim(@$fpost['pasien_is_pj']),
			'NAMA_AYAH'=>trim(@$fpost['txtayah']),
			'NAMA_IBU'=>trim(@$fpost['txtibu']),
			'ALAMAT_ORTU'=>'',
			'PEKERJAAN_ORTU'=>trim(@$fpost['selpekerjaan_ortu']),
			'STATUSID'=>1,
			'SUKU_BANGSA'=>trim(@$fpost['selsuku']),
			'BAHASA'=>trim(@$fpost['selbahasa']),
			'CACAT_FISIK'=>trim(@$fpost['selcacat']),
			'ID_KELOMPOK_PASIEN'=>@$kelompok_pasien,
			'NO_KARTU'=>trim(@$fpost['txtno_peserta']),
			'MOD_BY'=>session()->get('idp'),
      'MOD_DATE'=>datenow(),
			);

  //  print_r($data_pasien);
	// exit();
	  $this->db->table('m_pasien')->where('ID', @$fpost['txtID'])->update($data_pasien); 

    
      
      //update pendaftaran
    	$data_daftar = ['IDXPASIEN'=>$fpost['txtidxpasien'],'NOMR'=>$nomr,
			'TGLREG'=>$tgl_reg,
			'UMUR'=>trim(@$fpost['txtumur']),
			'SHIFT'=>'1',
			'NORAWAT'=>trim(@$fpost['txtnorawat']),
			'PASIENBARU'=>$status_pasien,
			'KDPOLY'=>$kdpoly,
			'KDDOKTER'=>$dokter,
			'BATAL'=>0,													 
			'TRANSPORTASI_DATANG'=>@$transportasi,
			'KASUS_POLISI'=>@$fpost['selkasus_polisi'],
			'KLL'=>@$fpost['selkll'],
			'CATATAN'=>trim(@$fpost['txtcatatan']),
			'IDCARABAYAR'=>$jenis_penjamin,
			'NOKARTU'=>trim(@$fpost['txtno_peserta']),
			'NO_SEP'=>trim(@$fpost['txtno_sep']),
			'COB'=>@$fpost['selcob'],
			'COB_CARABAYAR_1'=>@$fpost['selcob_penjamin_1'],
			'COB_NOKARTU_1'=>@$fpost['txtcob_no_peserta_1'],
			'KDRUJUK'=>@$kdrujuk,
			'NO_KONTROL'=>@$fpost['txtno_kontrol'],
			'NORUJUK'=>@$fpost['txtno_rujukan'],
			'TGLRUJUK'=>date_saveto_db(@$fpost['txttgl_rujukan'],1),
			'KODE_PPK_RUJUK'=>trim(@$fpost['txtkode_ppk']),
			'NAMA_PPK_RUJUK'=>trim(@$fpost['txtnama_ppk_perujuk']),
			'ICD_AWAL'=> ($kdpoly=='14'?trim(@$fpost['txtdiag_awal_1']):trim(@$fpost['txtdiag_awal'])),
			'KETERANGAN_RUJUK'=>trim(@$fpost['txtketerangan_rujukan']),
			'PASIEN_IS_PJ'=>trim(@$fpost['pasien_is_pj']),													 
			'PJ_NAMA'=>trim(esc(@$fpost['txtnama_pj'])),
			'PJ_HUBUNGAN'=>trim(@$fpost['selhubungan_pj']),
			'PJ_ALAMAT'=>trim(@$fpost['txtalamat_pj']),
			'PJ_PHONE'=>trim(@$fpost['txtthp_pj']),
			// 'PJ_PHONE_1'=>trim(@$fpost['txttelp_pj']),													 
			// 'PJ_JENIS_KELAMIN'=>@$fpost['selgender_pj'],
			// 'PJ_TGL_LAHIR'=>$tgl_lahir_pj,
			// 'PJ_PEKERJAAN'=>trim(@$fpost['selpekerjaan_pj']),
			'KELAS_RAWAT'=>5,
			'JNS_RAWAT'=>$jenis_layanan,
			'IDKELOMPOK_PASIEN'=>@$kelompok_pasien,
			'NO_ANTREAN'=>trim(@$fpost['txt_noantrian']),
			'JAM_AMBIL'=>date_saveto_db(trim(@$fpost['txt_ambilantrian'])),
			'JAM_PANGGIL'=>date_saveto_db(trim(@$fpost['txt_panggilantrian'])),
			'SELISIH_PANGGIL'=>trim(@$fpost['txt_selisihantrian']),
			'ISRESERVASI'=>@$fpost['regonline'],
			'ID_ANTREAN'=>trim(@$fpost['txt_idantrian']),
			'ID_RESERVASI'=>trim(@$fpost['txt_idreservasi']),
			'JENIS_RESERVASI'=>trim(@$fpost['seljenis_reservasi']),
			'KODE_RESERVASI'=>trim(@$fpost['txt_noreservasi']),
			'JENIS_KLL'=>@$fpost['sellakalantas'],
			'TGL_KLL'=>date_saveto_db(@$fpost['txttgl_laka'],1),
			'NOLP_KLL'=>trim(@$fpost['txtno_lp']),
			'KETERANGAN_KLL'=>trim(@$fpost['txtket_laka']),
			'SUPLESI_KLL'=>trim(@$fpost['selsuplesi']),
			'NOSUPLESI_KLL'=>trim(@$fpost['txtno_suplesi']),
			'IDPROVINSI_KLL'=>trim(@$fpost['selprovinsi_kll']),
			'IDKOTA_KLL'=>trim(@$fpost['selkota_kll']),
			'IDKECAMATAN_KLL'=>trim(@$fpost['selkecamatan_kll']),
			'KELOMPOK_PESERTA'=>trim(@$fpost['txtkelompok_peserta']),
			'PASIEN_RB'=>trim(@$fpost['txtprb']),
			'PASIEN_RB_KET'=>trim(@$fpost['txtprb_ket']),
			'KUNJUNGAN_JKN'=>trim(@$fpost['selkunjungan']),
			'PROCEDURE_JKN'=>trim(@$fpost['selprocedure']),
			'ASESMEN_JKN'=>trim(@$fpost['selasesmen']),
			'KATARAK_JKN'=>@$fpost['selkatarak'],
			'TGL_KONTROL_JKN'=>date_saveto_db(@$fpost['txttgl_kontrol'],1),
      'MOD_DATE'=>datenow(),
			'MOD_BY'=>session()->get('idp')
			];

  //  print_r($data_daftar);
	// 	exit();
  	$this->db->table('t_pendaftaran')->where('IDXDAFTAR', @$fpost['txtidxdaftar'])->update($data_daftar);  



    //update billrajal, KDPOLY,CARABAYAR, STATUS,MOD_DATE, MODBY
    $data_upd = array('KDPOLY'=>$kdpoly,'CARABAYAR'=>$jenis_penjamin,'STATUS'=>$status_bayar,
    'MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow());
    $this->db->table('t_billing')->where('IDXDAFTAR', @$fpost['txtidxdaftar'])->update($data_upd);  

				
$this->db->transCommit();
} catch(\Exception $e){
  $this->db->transRollback();
  return $e->getMessage();
}
?>