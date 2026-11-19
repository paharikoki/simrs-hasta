<?php
    $fpost = $this->request->getPost();
    $id 	= $fpost['txtID'];
    $alasan_transfer = hand_checkbox_with_text(@$fpost['selalasan_transfer'],$fpost['txtselalasan_transfer']);
    $penggunaan_alat = hand_checkbox_with_text(@$fpost['selpenggunaan_alat'],$fpost['txtselpenggunaan_alat']);
    $riwayat_alergi = hand_radio_with_text(@$fpost['selalergi'],trim(@$fpost['txtalergi']),'1');
    $dokter_rawat1 = (trim(@$fpost['seldokter_rawat1'])=='')? NULL:trim(@$fpost['seldokter_rawat1']);
    $dokter_rawat2 = (trim(@$fpost['seldokter_rawat2'])=='')? NULL:trim(@$fpost['seldokter_rawat2']);
    $petugas_pendamping = (trim(@$fpost['selkaryawan'])=='')? NULL:trim(@$fpost['selkaryawan']);
    $petugas_pemindah = (trim(@$fpost['selperawat'])=='')? NULL:trim(@$fpost['selperawat']);
    $tgl_transfer = (trim(@$fpost['txttgl_transfer'])=='')? NULL:date_saveto_db($fpost['txttgl_transfer']);
    $kategori_transfer =  (trim(@$fpost['selderajat_pasien'])=='')? NULL:trim($fpost['selderajat_pasien']);
    
    $data_ins = array('IDXDAFTAR'=>trim($fpost['txtidxdaftar']),
        'IDXPASIEN'=>trim($fpost['txtidxpasien']),
        'ALASAN_MASUK'=>trim($fpost['txtalasan_admisi']),
        'TGL_TRANSFER'=>$tgl_transfer,
        'ALASAN_TRANSFER'=>$alasan_transfer,
        'RIWAYAT_PENYAKIT'=>trim($fpost['txtriwayat_penyakit']),
        'KELUHAN_UTAMA'=>trim($fpost['txtkeluhan_utama']),
        'GCS'=>trim($fpost['txtgcs']),
        'TENSI'=>trim($fpost['txttekanan_darah']),
        'TENSI_DIASTOLE'=>trim($fpost['txttekanan_darah_diastole']),
        'NADI'=>trim($fpost['txtnadi']),
        'NADI_NOTE'=>trim(@$fpost['selnadi_note']),
        'SPO2'=>trim($fpost['txtspo2']),
        'SUHU'=>trim($fpost['txtsuhu']),
        'PERNAFASAN'=>trim($fpost['txtrr']),
        'NYERI'=>trim($fpost['txtskala_nyeri']),
        'RIWAYAT_ALERGI'=>$riwayat_alergi,
        'ICD_10DOK'=>trim($fpost['txtdiag']),
        'TERAPI_OBAT'=>trim(@$fpost['txtobat']),
        'INJEKSI'=>trim(@$fpost['txtinjeksi']),
        'KATEGORI_TRANSFER'=>@$kategori_transfer,
        'KDDOKTER_PJ'=>trim(@$fpost['seldokter']),
        'PETUGAS_PENDAMPING'=>$petugas_pendamping,
        'PETUGAS_PEMINDAH'=>$petugas_pemindah,
        'IDRUANG_ASAL'=>trim($fpost['txtidkamar_asal']),
        'NOTT_ASAL'=>trim($fpost['txtnott_asal']),
        'KELAS_RAWAT_ASAL'=>trim($fpost['txtkelas_asal']),
        'IDRUANG_TUJUAN'=>trim($fpost['txtidkamar_tujuan']),
        'NOTT_TUJUAN'=>trim($fpost['txtnott_tujuan']),
        'KELAS_RAWAT_TUJUAN'=>trim($fpost['txtkelas_tujuan']),
        'JENIS_LAYANAN'=>trim($fpost['txtjenis_layanan']),
        'KDDOKTER_RAWAT_BERSAMA_1'=>$dokter_rawat1,
        'KDDOKTER_RAWAT_BERSAMA_2'=>$dokter_rawat2,
        'PUPIL'=>trim($fpost['txtpupil']),
        'REFLEK_CAHAYA'=>trim($fpost['txtreflek_cahaya']),
        'DIET'=>trim($fpost['txtdiet']),
        'BAK'=>trim(@$fpost['selbak']),
        'BAB'=>trim(@$fpost['selbab']),
        'MOBILISASI'=>trim(@$fpost['selmobilisasi']),												
        'PENGGUNAAN_ALAT'=>$penggunaan_alat,
        'PROSEDUR_MEDIS'=>trim($fpost['txtprosedur_medis']),
        'PEMERIKSAAN_PENUNJANG'=>trim($fpost['txtpemeriksaan_penunjang']),
        'RENCANA_OPERASI'=>trim($fpost['txtrencana_operasi']),
        'TEMUAN_SIGNIFIKAN'=>trim($fpost['txttemuan_signifikan']),
        'HASIL_PENUNJANG_MEDIS'=>trim($fpost['txthasil_penunjang']),
        'INFUS'=>trim($fpost['txtinfus']),
        'MAKAN'=>trim(@$fpost['selmakan']),
        'DRAIN'=>trim($fpost['txtseldrain']),
        'IVFD'=>trim($fpost['txtselivfd']),
        'O2'=>trim($fpost['txtselo2']),
        'PERAWATAN_LAIN'=>trim($fpost['txtperawatan_lain'])							
    );

        
    
    $this->db->transBegin();
    try {
    if (trim($id)=='') {

        $data_ins+= ['JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
        'CREATED_BY'=>session()->get('idp'),
        'CREATED_DATE'=>datenow(),
        'STATUSID'=>1];

    // print_r($data_ins);
    // exit();
    $this->db->table('t_transfer_internal')->insert($data_ins);

  
    
    } else {
        $data_ins+= [
        'MOD_BY'=>session()->get('idp'),
        'MOD_DATE'=>datenow(),
       ];
    /* print_r($data_ins);
    exit();*/
    $this->db->table('t_transfer_internal')->where('ID', $id)->update($data_ins);
    
        
    }
        
    $this->db->transCommit();
} catch(\Exception $e){
$this->db->transRollback();
return $e->getMessage();
}
?>            