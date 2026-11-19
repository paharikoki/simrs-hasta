<?php
    $fpost = $this->request->getPost();
    $id 	= $fpost['txtID'];
    $sphd_jauh = trim(@$fpost['txtsphd_jauh_1']).'#'.trim(@$fpost['txtsphd_jauh_2']);
    $cyld_jauh = trim(@$fpost['txtcyld_jauh_1']).'#'.trim(@$fpost['txtcyld_jauh_2']);
    $cylaxis_jauh = trim(@$fpost['txtaxis_jauh_1']).'#'.trim(@$fpost['txtaxis_jauh_2']);
    $sphd_dekat = trim(@$fpost['txtsphd_dekat_1']).'#'.trim(@$fpost['txtsphd_dekat_2']);
    $cyld_dekat = trim(@$fpost['txtcyld_dekat_1']).'#'.trim(@$fpost['txtcyld_dekat_2']);
    $cylaxis_dekat = trim(@$fpost['txtaxis_dekat_1']).'#'.trim(@$fpost['txtaxis_dekat_2']);
    $prisma_kanan = trim(@$fpost['txtprisma_kanan_1']).'#'.trim(@$fpost['txtprisma_kanan_2']);
    $prisma_kiri = trim(@$fpost['txtprisma_kiri_1']).'#'.trim(@$fpost['txtprisma_kiri_2']);
    $jembatan_hidung_ukuran = trim(@$fpost['seljembatan_hidung_ukuran_1']).'#'.trim(@$fpost['txtjembatan_hidung_ukuran_2']).'#'.trim(@$fpost['seljembatan_hidung_ukuran_3']);
    
    $data_ins = array('IDXDAFTAR'=>trim($fpost['txtidxdaftar']),
        'IDXPASIEN'=>trim($fpost['txtidxpasien']),
        'KDDOKTER'=>trim($fpost['seldokter']),
        'TGL_RESEP'=>date_saveto_db(@$fpost['txttgl_resep']),
        'SPHD_JAUH'=>$sphd_jauh,
        'CYLD_JAUH'=>$cyld_jauh,
        'CYLAXIS_JAUH'=>$cylaxis_jauh,
        'SPHD_DEKAT'=>$sphd_dekat,
        'CYLD_DEKAT'=>$cyld_dekat,
        'CYLAXIS_DEKAT'=>$cylaxis_dekat, 
        'PRISMA_KANAN'=>$prisma_kanan,
        'PRISMA_KIRI'=>$prisma_kiri,
        'CENTRA_JAUH'=>trim($fpost['txtcentra_jauh']),
        'CENTRA_DEKAT'=>trim($fpost['txtcentra_dekat']),
        'JEMBATAN_HIDUNG'=>trim($fpost['txtjembatan_hidung']),
        'JEMBATAN_HIDUNG_UKURAN'=>$jembatan_hidung_ukuran,
        'LEBAR_HIDUNG'=>trim($fpost['txtlebar_hidung']),
        'LEBAR_MUKA'=>trim($fpost['txtlebar_muka']),
        'GAIT'=>trim($fpost['txtgait']),
        'CONDONG'=>trim($fpost['txtcondong']),
        'JENIS_WARNA_KACA'=>trim($fpost['txtjenis_kaca']),
        'MODEL_REGANGAN'=>trim($fpost['txtregangan']),
        'IDRUANG'=>trim(@$fpost['txtidkamar']),
        'NOTT'=>trim(@$fpost['txtnott'])
    );
    
    $this->db->transBegin();
    try {
    if (trim($id)=='') {

        $data_ins+= ['JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
        'CREATED_BY'=>session()->get('idp'),
        'CREATED_DATE'=>datenow(),
        'STATUSID'=>1];
    // echo '<pre>';
    // print_r($data_ins);
    // echo '</pre>';
    // exit();
    $this->db->table('t_resep_kacamata')->insert($data_ins);

  
    
    } else {
        $data_ins+= [
        'MOD_BY'=>session()->get('idp'),
        'MOD_DATE'=>datenow(),
       ];
    /* print_r($data_ins);
    exit();*/
    $this->db->table('t_resep_kacamata')->where('ID', $id)->update($data_ins);
    
        
    }
        
    $this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>            