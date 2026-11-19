<?php
$fpost = $this->request->getPost();
$id 	= $fpost['txtID'];
$idxdaftar = $fpost['txtidxdaftar'];
$idxpasien = $fpost['txtidxpasien'];
$data_ins = ['IDXPASIEN'=>$idxpasien,
'IDXDAFTAR'=>$idxdaftar,
'JENIS_CAIRAN'=>trim(@$fpost['txtjenis_cairan']),
'JUMLAH_TETES'=>trim(@$fpost['txtjumlah_tetes']),
'JUMLAH_MASUK'=>trim(@$fpost['txtjumlah_masuk']),
'PETUGAS_MEDIS'=>@$fpost['selkaryawan']
];

$this->db->transBegin();
try{
			if (trim($id)=='') {
			
			$data_ins += ['TANGGAL'=>date_saveto_db($fpost['txttgl_tindakan']),
			'CREATED_DATE'=>datenow(),
			'CREATED_BY'=>session()->get('idp')];
			/*print_r($data_ins);
			//exit();*/
            $builder = $this->db->table('t_pemberian_cairan');
			$builder->insert($data_ins);
			
				
			} else {
				
			/* print_r($data_ins);
			exit();*/
            $data_ins +=['MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp')];
            $builder = $this->db->table('t_pemberian_cairan');
            $builder->where('ID', $id);
            $builder->update($data_ins);
            
				
			}
				
$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>