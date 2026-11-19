<?php
$fpost = $this->request->getPost();
$id = $this->request->getPost('txtID');
$spesimen = hand_checkbox(@$fpost['txtspesimen'],'#');

$data_ins = array(
    'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
    'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
    'IDORDER'=>trim(@$fpost['txtidorder']),
    'JENIS_RAWAT'=>trim(@$fpost['txtjenis_layanan']),
    'IDRUANG'=>@$fpost['txtidruang'],
    'NOTT'=>@$fpost['txtnott'],
    'TGLHASIL'=>date_saveto_db(@$fpost['txttgl_hasil']),
    'TGLDIAMBIL'=>date_saveto_db(@$fpost['txttgl_diambil']),
    'KDANALIS_LAB'=>trim(@$fpost['selperawat']),
    'KDDOKTER'=>trim(@$fpost['seldokter']),
    'SPESIMEN'=>$spesimen,
    'NOHASIL'=>trim(@$fpost['txtnolab']),
    'KESIMPULAN'=>trim(@$fpost['txtkesimpulan']),
    'KHASH'=>@$fpost['txtkhash'],
   
    'STATUSID'=>1
);

$jml_item	=  (int) trim($fpost['jumlah_item_1']);
$this->db->transBegin();
try {
  if ($id=='') {
     $data_ins+=['CREATED_BY'=>session()->get('idp'),
    'CREATED_DATE'=>datenow()];
      $this->db->table('t_hasillab')->insert($data_ins);
      $qmax = $this->db->query("select max(ID) maxid from t_hasillab where IDXDAFTAR='".trim(@$fpost['txtidxdaftar'])."' limit 1")->getResultArray();
      $idhasil_lab = $qmax[0]['maxid'];
    
     $data_ins_2 = [];

      for ($i = 1; $i <= $jml_item; $i++) {

          if (!empty($fpost['txthasil_pemeriksaan_' . $i]) 
              && is_array($fpost['txthasil_pemeriksaan_' . $i])) {

              $kelompok_lab = trim(@$fpost['seljenis_pemeriksaan_'.$i]);

              foreach ($fpost['txthasil_pemeriksaan_' . $i] as $val => $hasil) {

                  // SKIP kalau kosong
                  if (trim($hasil) === '') {
                      continue;
                  }

                  $nilai_bawah = trim(@$fpost['txtnilai_rujukan_bawah_'.$i][$val]);
                  $nilai_atas  = trim(@$fpost['txtnilai_normal_'.$i][$val]);

                  

                  $ubnormal = @$fpost['txtsel_ubnormal_'.$i][$val] ?? 0;
                  //$nilai_kritis = 0;
                  // if ($hasil < $nilai_bawah || $hasil > $nilai_atas) {
                  //     $nilai_kritis = 1;
                  // }
                  if ($ubnormal == 1) {
                      $nilai_kritis = 1;// Override nilai kritis jika ubnormal dipilih
                  } else {
                      $nilai_kritis = 0;
                     
                  }

                  $data_ins_2[] = [
                      'IDHASIL' => $idhasil_lab,
                      'IDKELOMPOKLAB' => $kelompok_lab,
                      'IDJENIS_PEMERIKSAAN' => trim(@$fpost['txtidpemeriksaan_'.$i][$val]),
                      'NAMA_PEMERIKSAAN' => trim(@$fpost['txtnamapemeriksaan_'.$i][$val]),
                      'METODE' => trim(@$fpost['txtmetode_'.$i][$val]),
                      'NILAI_HASIL' => $hasil,
                      'SATUAN' => trim(@$fpost['txtsatuan_'.$i][$val]),
                      'NILAI_RUJUKAN_ATAS' => $nilai_atas,
                      'NILAI_RUJUKAN_BAWAH' => '',
                      'JENIS_KELAMIN' => trim(@$fpost['txtjenis_kelamin_'.$i][$val]),
                      'IS_UBNORMAL' => $ubnormal,
                      'IS_KRITIS' => $nilai_kritis,
                      'TAMPIL' => @$fpost['txttampil_'.$i][$val] ?? 1,
                      'STATUSID' => 1
                  ];
              }
          }
      }

      // INSERT kalau ada isinya
      if (!empty($data_ins_2)) {
          $this->db->table('t_hasillab_detail')->insertBatch($data_ins_2);
      }

  } else {
     $data_ins+=['MOD_BY'=>session()->get('idp'),
    'MOD_DATE'=>datenow()];
      $this->db->table('t_hasillab')->where('ID',$id)->update($data_ins);
      //$this->db->query("delete from t_hasillab_detail where IDHASIL='".$id."' and STATUSID=1");
      $this->db->table('t_hasillab_detail')
    ->where('IDHASIL', $id)
    ->where('STATUSID', 1)
    ->delete();
     $data_ins_2 = [];

      for ($i = 1; $i <= $jml_item; $i++) {

          if (!empty($fpost['txthasil_pemeriksaan_' . $i]) 
              && is_array($fpost['txthasil_pemeriksaan_' . $i])) {

              $kelompok_lab = trim(@$fpost['seljenis_pemeriksaan_'.$i]);

              foreach ($fpost['txthasil_pemeriksaan_' . $i] as $val => $hasil) {

                  // SKIP kalau kosong
                  if (trim($hasil) === '') {
                      continue;
                  }

                  $nilai_bawah = trim(@$fpost['txtnilai_rujukan_bawah_'.$i][$val]);
                  $nilai_atas  = trim(@$fpost['txtnilai_normal_'.$i][$val]);

                  

                  $ubnormal = @$fpost['txtsel_ubnormal_'.$i][$val] ?? 0;
                  //$nilai_kritis = 0;
                  // if ($hasil < $nilai_bawah || $hasil > $nilai_atas) {
                  //     $nilai_kritis = 1;
                  // }
                  if ($ubnormal == 1) {
                      $nilai_kritis = 1;// Override nilai kritis jika ubnormal dipilih
                  } else {
                      $nilai_kritis = 0;
                     
                  }

                  $data_ins_2[] = [
                      'IDHASIL' => $id,
                      'IDKELOMPOKLAB' => $kelompok_lab,
                      'IDJENIS_PEMERIKSAAN' => trim(@$fpost['txtidpemeriksaan_'.$i][$val]),
                      'NAMA_PEMERIKSAAN' => trim(@$fpost['txtnamapemeriksaan_'.$i][$val]),
                      'METODE' => trim(@$fpost['txtmetode_'.$i][$val]),
                      'NILAI_HASIL' => $hasil,
                      'SATUAN' => trim(@$fpost['txtsatuan_'.$i][$val]),
                      'NILAI_RUJUKAN_ATAS' => $nilai_atas,
                      'NILAI_RUJUKAN_BAWAH' => '',
                      'JENIS_KELAMIN' => trim(@$fpost['txtjenis_kelamin_'.$i][$val]),
                      'IS_UBNORMAL' => $ubnormal,
                      'IS_KRITIS' => $nilai_kritis,
                      'TAMPIL' => @$fpost['txttampil_'.$i][$val] ?? 1,
                      'STATUSID' => 1
                  ];
              }
          }
      }

      // INSERT kalau ada isinya
      if (!empty($data_ins_2)) {
          $this->db->table('t_hasillab_detail')->insertBatch($data_ins_2);
      }
  }

$this->db->transCommit();
} catch(\Exception $e){
  $this->db->transRollback();
  return $e->getMessage();
}

?>      