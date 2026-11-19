<?php
    $fpost = $this->request->getPost();
    $id 	= $fpost['txtID'];
    $idxdaftar = $fpost['txtidxdaftar'];
    $idxpasien = $fpost['txtidxpasien'];
    
    $oedem = hand_radio_with_text(@$fpost['seloedem'],trim(@$fpost['txtoedem']),'1');
    $atropi = hand_radio_with_text(@$fpost['selatropi'],trim(@$fpost['txtatropi']),'1');
    $dekubitus = hand_radio_with_text(@$fpost['seldekubitus'],trim(@$fpost['txtdekubitus']),'1');
    $tgl_kontrol = (trim(@$fpost['txttgl_kontrol'])=='')?NULL:date_saveto_db(@$fpost['txttgl_kontrol']);
    
    $data_ins = array(  
        'IDXDAFTAR'=>$idxdaftar,
        'IDXPASIEN'=>$idxpasien,
        'KDPOLY'=>$fpost['txtidkamar'],
        'KODE_RM'=>$fpost['txtkode_rm'],
        'TGL_KONTROL'=>@$tgl_kontrol
    );	
    // print_r($data_ins);
    // exit();

    $data_ins_detail = array(
        'KASUS_BL'=>$fpost['seljenis_kasus'],
        'ANAMNESIS'=>trim(addslashes($fpost['txtkeluhan_utama'])),
        'AUTO_ANAMNESIS'=>@$fpost['selauto_anamnesis'],
        'HETERO_ANAMNESIS'=>@$fpost['selhetero_anamnesis'],
        'HETERO_ANAMNESIS_DARI'=>@$fpost['txthetero_dari'],
        'HETERO_ANAMNESIS_HUBUNGAN'=>@$fpost['txthetero_hubungan'],
        'CARA_MASUK'=>@$fpost['selcaramasuk'],
        'RIWAYAT_PENYAKIT'=>trim(addslashes(@$fpost['txtriwayat_penyakit'])),
        'RIWAYAT_PENGOBATAN'=>trim(addslashes(@$fpost['txtriwayat_obat'])),
        'NIP_PERAWAT'=>session()->get('idp'),
        'TEKANAN_DARAH'=>trim(@$fpost['txttekanan_darah']),
        'SPO2'=>trim(@$fpost['txtspo2']),
        'TINGGI_BADAN'=>trim(@$fpost['txttb']),                                              
        'BERAT_BADAN'=>trim(@$fpost['txtbb']),
        'IMT'=>trim(@$fpost['txtimt']),
        'NADI'=>trim(@$fpost['txtnadi']),
        'SUHU'=>trim(@$fpost['txtsuhu']),
        'PERNAFASAN'=>trim(@$fpost['txtrr']),
        'PEMERIKSAAN_PENUNJANG'=>trim(@$fpost['txtpenunjang']),
        'OEDEM'=>$oedem,	
        'ATROPI'=>$atropi,	
        'DEKUBITUS'=>$dekubitus,	
        'TONUS'=>trim(@$fpost['seltonus']),
        'APHASIA'=>trim(@$fpost['selaphasia']),	
        'NERVUS_CRANIALIS'=>trim(@$fpost['txtnervus']),	
        'AUSKULTASI'=>trim(@$fpost['selaus']),	
        'PEMERIKSAAN_KHUSUS'=>trim(@$fpost['txtpemeriksaan_khusus']),	
        'IMPARTEMENT'=>trim(@$fpost['txtimpartement']),	
        'FUNCTIONAL_LIMITATION'=>trim(@$fpost['txtfunctional']),	
        'RENCANA_INTERVENSI'=>trim(@$fpost['txtrencana_intervensi']),	
        'INTERVENSI'=>trim(@$fpost['txtintervensi']),
        'TEKANAN_DARAH_DIASTOLE'=>trim(@$fpost['txttekanan_darah_diastole']),
        'NADI_NOTE'=>trim(@$fpost['selnadi_note'])	
    );	

    $this->db->transBegin();
    try{
    if (trim($id)=='') {

        $data_ins += ['jenis_rawat'=>'3',
        'jam_mulai'=>date_saveto_db($fpost['start_daftar']),
        'created_by'=>session()->get('idp'),
        'TGL_ASESMEN'=>date_saveto_db($fpost['txttgl_periksa']),
        'created_date'=>datenow(),
        'jam_selesai'=>datenow()
        ];
    
 
    /*print_r($data_ins);
    exit();*/
    $builder = $this->db->table('t_diagnosakep');
    $builder->insert($data_ins);

    $qmax = $this->db->query("select MAX(id_diagnosakep) as maxid from t_diagnosakep where IDXDAFTAR='".$fpost['txtidxdaftar']."' limit 1");	
    $rmax = $qmax->getResultArray();
    
    /*print_r($data_ins); print_r($data_ins_detail);
    exit();*/
    $data_ins_detail += ['ID_DIAGNOSAKEP'=>$rmax[0]['maxid']];
    $builder = $this->db->table('t_detail_diagnosakep');
    $builder->insert($data_ins_detail);
        
    } else {
    
    /* print_r($data_ins);  print_r($data_ins_detail); 
    exit();*/
    $data_ins += ['mod_date'=>datenow()];
    $builder = $this->db->table('t_diagnosakep');
    $builder->where('id_diagnosakep', $id);
    $builder->update($data_ins);
    
    /*print_r($data_upd); print_r($data_upd_detail);
    exit();*/

    $builder = $this->db->table('t_detail_diagnosakep');
    $builder->where('ID_DETAIL', trim($fpost['txtid_detail']));
    $builder->update($data_ins_detail);
  
    }
        
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>            