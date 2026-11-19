<?php
$fpost = $this->request->getPost();
$id 	= trim(@$fpost['txtID']);
$data_ins = array(
    'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
    'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
    'TANGGAL'=>date_saveto_db(trim(@$fpost['txtkonsultasi_jam'])),
    'IDRUANG'=>trim(@$fpost['txtidkamar']),
    'NOTT'=>trim(@$fpost['txtnott']),
    'KDDOKTER'=>trim(@$fpost['seldokter']),
    'SITUATION'=>trim(@$fpost['txtsituation']),
    'JAWABAN'=>trim(@$fpost['txtjawaban_konsultasi']),
    'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
    'STATUSID'=>1
    );   

$this->db->transBegin();
try{
if ($id=='') {

    $data_ins += ['CREATED_DATE'=>datenow(),
			'CREATED_BY'=>session()->get('idp')];
			/*print_r($data_ins);
			//exit();*/
    $builder = $this->db->table('t_konsul_ranap');
    $builder->insert($data_ins);

} else {
    
    /* print_r($data_ins);
			exit();*/
            $data_ins +=['MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp')];
            $builder = $this->db->table('t_konsul_ranap');
            $builder->where('ID', $id);
            $builder->update($data_ins);
}

$this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>         