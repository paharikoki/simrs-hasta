<?php
	$fpost = $this->request->getPost();
	$id = trim($fpost['txtID']);
	$ip	= get_ip();

	$anastesi = (trim(@$fpost['selanastesi'])=='')?NULL:trim(@$fpost['selanastesi']);
	
	$data_ins = ['IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
	'TANGGAL_RENCANA'=>date_saveto_db(@$fpost['txttgl_rencana']),
	'DIAGNOSA'=>trim(@$fpost['txtdiag']),
	'STATUSID'=>'1',
	'IDRUANG'=>trim(@$fpost['txtidkamar']),
	'NOTT'=>trim(@$fpost['txtnott']),
	'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
	'DRPENGIRIM'=>trim(@$fpost['seldokter']),
	'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
	'JNSOPERASI'=>trim(@$fpost['seljenis']),
	'IP'=>$ip,
	'KELAS'=>@$fpost['txtkelas'],
	'ID_OPERATOR'=>trim(@$fpost['seloperator']),
	'ID_ANESTESI'=>$anastesi,
	'NAMA_OPERASI'=>trim(@$fpost['txtnama']),
	'CATATAN'=>trim(@$fpost['txtcatatan'])];
	
	if (trim($id)=='') {
		$data_ins += array ('CREATED_BY'=>session()->get('idp'),'CREATED_DATE'=>datenow());
		
		$builder = $this->db->table('t_order_operasi');
		$builder->insert($data_ins);

	} else {
		$data_ins += array ('MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow());
		$builder = $this->db->table('t_order_operasi');
		$builder->where('ID', $id);
		$builder->update($data_ins);

	}
?>            