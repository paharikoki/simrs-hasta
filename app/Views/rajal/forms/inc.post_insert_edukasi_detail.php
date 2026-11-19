<?php
    $fpost = $this->request->getPost();
    $id 	= @$fpost['txtID'];
    $metode_edukasi =  hand_checkbox(@$fpost['selmetode_edukasi']);
    $media_edukasi=  hand_checkbox(@$fpost['selsarana_edukasi']);
    $penerima_edukasi = hand_checkbox(@$fpost['selpenerima_edukasi']);
    $tgl_reedukasi = (trim(@$fpost['txttgl_reedukasi'])=='')?NULL:date_saveto_db(@$fpost['txttgl_reedukasi']);
    
    $data_ins = array(
        'IDEDUKASI'=>@$fpost['txtid_edukasi'],
        'TANGGAL'=>date_saveto_db(@$fpost['txttgl_edukasi']),
        'METODE_EDUKASI'=>$metode_edukasi,
        'LAMA_EDUKASI'=>trim(@$fpost['txtlama_edukasi']),
        'HASIL_VERIFIKASI'=>@$fpost['selhasil_ver'],
        'TGL_RE_EDUKASI'=>$tgl_reedukasi,
        'MATERI_EDUKASI'=>trim(@$fpost['txtmateri']),
        'MEDIA_EDUKASI'=>$media_edukasi,
        'PEMBERI_EDUKASI'=>@$fpost['selkaryawan'],
        'PENERIMA_EDUKASI'=>$penerima_edukasi,
        'NAMA_PENERIMA_EDUKASI'=>trim(@$fpost['txtnama_penerima_edukasi']),
        'IDKAMAR'=>trim(@$fpost['txtidkamar'])
    );
        
    
$this->db->transBegin();
try{
    if (trim($id)=='') {
    $data_ins+=[
        'CREATED_BY'=>session()->get('idp'),
        'CREATED_DATE'=>datenow()
    ];    

    //print_r($data_ins);
    //exit();
    $builder = $this->db->table('t_edukasi_pasien_detail');
    $builder->insert($data_ins);
   
        
    } else {
    
    /* print_r($data_ins);
    exit();*/
    $data_ins+=[
        'MOD_DATE'=>datenow(),
        'MOD_BY'=>session()->get('idp')
    ];

    $builder = $this->db->table('t_edukasi_pasien_detail');
    $builder->where('ID', $id);
    $builder->update($data_ins);
        
    }
        
$this->db->transCommit();
} catch(\Exception $e){
    $this->db->transRollback();
    return $e->getMessage();
}
?>            