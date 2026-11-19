<?php
  $fpost = $this->request->getPost();
  $id = @$fpost['txtID'];
  $golongan_op =hand_checkbox(@$fpost['selgolongan_op']);
  $jenis_anestesi = hand_checkbox(@$fpost['seljenis_anestesi']);
  $komplikasi = hand_radio_with_text(@$fpost['selkomplikasi'],trim(@$fpost['txtkomplikasi']),'1');
  $dikirim_ya = hand_checkbox_with_text(@$fpost['seldikirim_ya'],@$fpost['txtseldikirim_ya']);
  $waktu = date_substract(date_saveto_db(trim(@$fpost['txtjam_mulai'])),date_saveto_db(trim(@$fpost['txtjam_selesai'])),2);
  $asisten_2 = (trim(@$fpost['selasisten_2'])=='')?NULL:trim(@$fpost['selasisten_2']);
  $instrumen =  (trim(@$fpost['selinstrumen'])=='')?NULL:trim(@$fpost['selinstrumen']);

  if (@$fpost['seljoin_op']=='1') {
    $salt  = @$fpost['seloperator'].session()->get('idp').@$fpost['txtidxdaftar'].date('ymdHi',strtotime(trim(@$fpost['txtjam_mulai']))); 
    $khash = sha1($salt);
  } else {
    $salt = '';
    $khash = '';
  }

  $data_ins =[
    'IDOPERASI'=>trim(@$fpost['txtIDOPERASI']),
    'KDDOKTER'=>trim(@$fpost['seloperator']),
    'KDDOKTER_AN'=>trim(@$fpost['selanestesi']),
    'ASISTEN_1'=>trim(@$fpost['selasisten_1']),
    'ASISTEN_2'=>@$asisten_2,
    'TANGGAL_OP'=>date_saveto_db(trim(@$fpost['txtjam_mulai']),1),
    'JAM_MULAI'=>date_saveto_db(trim(@$fpost['txtjam_mulai'])),
    'JAM_SELESAI'=>date_saveto_db(trim(@$fpost['txtjam_selesai'])),
    'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
    'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
    'IDKAMAR'=>trim(@$fpost['txtidkamar']),
    'NOTT'=>trim(@$fpost['txtnott']),
    'IDKAMAR_OK'=>trim(@$fpost['txtidkamar_ok']),
    'NOTT_OK'=>trim(@$fpost['txtnott_ok']),
    'NAMA_TINDAKAN'=>trim(@$fpost['txtnama_operasi']),
    'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
    'JENIS_OP'=>trim(@$fpost['seljenis']),
    'GOLONGAN_OP'=>$golongan_op,
    'JENIS_ANESTESI'=>$jenis_anestesi,
    'KOMPLIKASI'=>$komplikasi,
    'DIKIRIM_PEMERIKSAAN'=>trim(@$fpost['seldikirim']),
    'DIKIRIM_PEMERIKSAAN_YA'=>$dikirim_ya,
    'JARINGAN_SISI'=>trim(@$fpost['txtjaringan']),
    'TRANFUSI'=>trim(@$fpost['txttranfusi']),
    'DRAIN_TAMPON'=>trim(@$fpost['seldrain_tampon']),
    'PERDARAHAN'=>trim(@$fpost['txtperdarahan']),
    'JENIS_IMPLAN'=>trim(@$fpost['txtjenis_implan']),
    'DIAG_PRA_BEDAH'=>trim(@$fpost['txtdiag_pra_bedah']),
    'DIAG_PASCA_BEDAH'=>trim(@$fpost['txtdiag_pasca_bedah']),
    'LAPORAN_RINCIAN'=>trim(@$fpost['txtlaporan']),
    'INSTRUKSI_PASCA'=>trim(@$fpost['txtinstruksi_pasca']),
    'WAKTU'=>@$waktu,
    'KODE_RM'=>trim(@$fpost['txtkode_rm']),
    'ID_INSTRUMEN'=>@$instrumen,
    'JOIN_OPERATOR'=>@$fpost['seljoin_op'],
    'STATUSID' =>'1',
  ];
  // print_r($data_ins);
  // exit();

  $this->db->transBegin();
  try {
    if ($id == '') {
      $data_ins += ['KHASH'=>$khash, 'CREATED_DATE'=>datenow(), 'CREATED_BY'=>session()->get('idp')];
      $this->db->table('t_laporan_operasi')->insert($data_ins)	;
    } else {
      $data_ins += ['MOD_DATE'=>datenow(), 'MOD_BY'=>session()->get('idp')];
      $this->db->table('t_laporan_operasi')->where('ID', $id)->update($data_ins);
    }

    //data update ke t_operasi
    $data_operasi = [
      'STATUSID'=>2,
      'MOD_DATE'=>datenow(),
      'MOD_BY'=>session()->get('idp')
    ];
    
    $this->db->table('t_operasi')->where('ID', trim($fpost['txtIDOPERASI']))->update($data_operasi);

  $this->db->transCommit();
  } catch (\Exception $e) {
    $this->db->transRollback();
    return $e->getMessage();
  }

?>            