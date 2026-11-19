<?php
	$fpost = $this->request->getPost();
	$id = trim($fpost['txtID']);
	// $_nama_op = explode('#', @$fpost['selnama_operasi']);
    // $idtarif = @$_nama_op[0];
    // $nama_op = @$_nama_op[1];
    $nama_op =trim(@$fpost['selnama_operasi']);

    $selp3 = hand_radio_with_text(@$fpost['selp3'],@$fpost['txtp3'],'1');
    $selp6 = hand_radio_with_text(@$fpost['selp6'],@$fpost['txtp6'],'1');
    $selp8 = hand_radio_with_text(@$fpost['selp8'],@$fpost['txtp8'],'1');
    $selp9 = hand_radio_with_text(@$fpost['selp9'],@$fpost['txtp9'],'1');
    $selp12 = hand_radio_with_text(@$fpost['selp12'],@$fpost['txtp12'],'1');
    $selanreg7 = @$fpost['anreg7'].'|'.@$fpost['txtanreg7'];
    $selanlokal8 =@$fpost['anlokal8'].'|'.@$fpost['txtanlokal8'];
    $selsedasi6 = @$fpost['sedasi6'].'|'.@$fpost['txtsedasi6'];


	$data_ins = ['P1'=>trim(@$fpost['selp1']),
    'P2'=>trim(@$fpost['selp2']),
    'P3'=>@$selp3,
    'P4'=>trim(@$fpost['selp4']),
    'P5'=>trim(@$fpost['selp5']),
    'P6'=>@$selp6,
    'P7'=>trim(@$fpost['selp7']),
    'P8'=>@$selp8,
    'P9'=>@$selp9,
    'P10'=>trim(@$fpost['selp10']),
    'P11'=>trim(@$fpost['selp11']),
    'P12'=>@$selp12,
    'DOK_ANREG_1'=>trim(@$fpost['selanreg1']),
    'DOK_ANREG_2'=>trim(@$fpost['selanreg2']),
    'DOK_ANREG_3'=>trim(@$fpost['selanreg3']),
    'DOK_ANREG_4'=>trim(@$fpost['selanreg4']),
    'DOK_ANREG_5'=>trim(@$fpost['selanreg5']),
    'DOK_ANREG_6'=>trim(@$fpost['selanreg6']),
    'DOK_ANREG_7'=>@$selanreg7,
    'DOK_ANLOKAL_1'=>trim(@$fpost['selanlokal1']),
    'DOK_ANLOKAL_2'=>trim(@$fpost['selanlokal2']),
    'DOK_ANLOKAL_3'=>trim(@$fpost['selanlokal3']),
    'DOK_ANLOKAL_4'=>trim(@$fpost['selanlokal4']),
    'DOK_ANLOKAL_5'=>trim(@$fpost['selanlokal5']),
    'DOK_ANLOKAL_6'=>trim(@$fpost['selanlokal6']),
    'DOK_ANLOKAL_7'=>trim(@$fpost['selanlokal7']),
    'DOK_ANLOKAL_8'=>@$selanlokal8,
    'DOK_SEDASI_1'=>trim(@$fpost['selsedasi1']),
    'DOK_SEDASI_2'=>trim(@$fpost['selsedasi2']),
    'DOK_SEDASI_3'=>trim(@$fpost['selsedasi3']),
    'DOK_SEDASI_4'=>trim(@$fpost['selsedasi4']),
    'DOK_SEDASI_5'=>trim(@$fpost['selsedasi5']),
    'DOK_SEDASI_6'=>@$selsedasi6,
    'ALAT_BANTU'=>trim(@$fpost['selalat_bantu']),
    'ALAT_BANTU_YA_1'=>trim(@$fpost['txtalat1']).'#'.trim(@$fpost['txtalat1_jumlah']),
    'ALAT_BANTU_YA_2'=>trim(@$fpost['txtalat2']).'#'.trim(@$fpost['txtalat2_jumlah']),
    'ALAT_BANTU_YA_3'=>trim(@$fpost['txtalat3']).'#'.trim(@$fpost['txtalat3_jumlah']),
    'CATATAN'=>trim(@$fpost['txtcatatan']),
    'PERAWAT_PEMINDAH'=>trim(@$fpost['selperawat_pemindah']),
    'PERAWAT_PENERIMA'=>trim(@$fpost['selperawat_penerima']),
    'ID_OPERATOR'=>trim(@$fpost['seloperator']),
    'ID_ANESTESI'=>trim(@$fpost['selanestesi']),
    'IDTARIF'=>@$idtarif,
    'RENCANA_OPERASI'=>@$nama_op,
    'RENCANA_PEMBIUSAN'=>trim($fpost['txtrencana_pembiusan']),
    'TANGGAL_OPERASI'=>date_saveto_db($fpost['txttgl_rencana']),
    'STATUSID'=>'1',
    'IDXPASIEN'=>trim($fpost['txtidxpasien']),
    'IDXDAFTAR'=>trim($fpost['txtidxdaftar']),
    'JENIS_LAYANAN'=>trim($fpost['txtjenis_layanan']),
    'IDKAMAR'=>trim($fpost['txtidkamar']),
    'NOTT'=>trim(@$fpost['txtnott'])
 ];
	
	if (trim($id)=='') {
        $data_ins += ['CREATED_BY'=>session()->get('idp'),'CREATED_DATE'=>datenow()];
	    $builder = $this->db->table('t_persiapan_ok');
        $builder->insert($data_ins);
	
	} else {
		
        $data_ins += ['MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow()];
        $builder = $this->db->table('t_persiapan_ok');
		$builder->where('ID', $id);
		$builder->update($data_ins);
	
	}
?>            