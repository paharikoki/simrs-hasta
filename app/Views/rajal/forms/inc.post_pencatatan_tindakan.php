<?php
$fpost = $this->request->getPost();
$id 	= $fpost['txtID'];
$idxdaftar = @$fpost['txtidxdaftar'];
$idxpasien = @$fpost['txtidxpasien'];
$jenis_anastesi = hand_checkbox_with_text(@$fpost['seljenis_anastesi'],@$fpost['txtseljenis_anastesi']);
$data_ins = ['IDXPASIEN'=>$idxpasien,
'IDXDAFTAR'=>$idxdaftar,
'IDRUANG'=>trim(@$fpost['txtidkamar']),
'DIAGNOSA'=>trim(@$fpost['txtdiag']),
'NAMA_TINDAKAN'=>@$fpost['txtnama'],
'JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
'JENIS_ANASTESI'=>@$jenis_anastesi,
'LAPORAN_TINDAKAN'=>@$fpost['txtlaporan'],
'DOKTER_OPERATOR'=>@$fpost['seldokter'],
'ASISTEN_OPERATOR'=>@$fpost['selkaryawan']
];

$this->db->transBegin();
try{
			if (trim($id)=='') {
			
			$data_ins += ['TANGGAL_TINDAKAN'=>date_saveto_db($fpost['txttgl_tindakan']),
			'CREATED_DATE'=>datenow(),
			'CREATED_BY'=>session()->get('idp')];
			// print_r($data_ins);
			// exit();
            $builder = $this->db->table('t_pencatatan_tindakan');
			$builder->insert($data_ins);
			
				
			} else {
				
			/* print_r($data_ins);
			exit();*/
            $data_ins +=['MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp')];
            $builder = $this->db->table('t_pencatatan_tindakan');
            $builder->where('ID', $id);
            $builder->update($data_ins);
            
				
			}
				
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
        

?>