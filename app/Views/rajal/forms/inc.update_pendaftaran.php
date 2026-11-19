<?php
$data_asesmen = [
    'MASUKPOLY'=>,
    'KELUARPOLY'=>,
    'DPJP'=>$dpjp,
    'STATUS_KELUAR'=>,
    'TL_RANAP_KDDOKTER'=>,
    'TL_KE_KLINIK_LAIN'=>,
    'TL_RUMAHSAKIT_ALASAN'=>,
    'TL_RUMAHSAKIT_LAIN_NAMA'=>,
    'TL_IS_KONTROL'=>,
    'TL_TGL_KONTROL'=>,
    'TL_POLY_KONTROL'=>,

];
$builder = $this->db->table('t_pendaftaran');
$builder->where('IDXDAFTAR',$idxdaftar);
$builder->update($data_asesmen);

?>