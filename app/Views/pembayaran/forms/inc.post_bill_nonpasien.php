<?php
$fpost = $this->request->getPost();
$id = trim($fpost['txtID']);
$cek =$this->request->getPost('check');
$notrx = date('ymd').uniqid();
// echo $notrx;
// exit();

  $data_ins = [ 'TGLBAYAR' => date_saveto_db(@$fpost['txttgl']),
          'NAMA' => trim(esc(@$fpost['txtnama'])),
          'ALAMAT' => trim(@$fpost['txtalamat']),
          'TELP' => trim(@$fpost['txttelp']),
          'NOTRX' => $notrx,
          'TOTTARIFRS' => trim(@$fpost['txttotal_tagihan']),
          'JMLBAYAR' =>  trim(@$fpost['txttotal_bayar']),
          'LUNAS' => 1,
          'STATUS' => 'SELESAI',
          'BAYAR_DENGAN_CARA' => @$fpost['selbayarpake'],
          'BAYAR_NO_KARTU' => trim(@$fpost['txtnokartu']),
          'BAYAR_NAMA_BANK' => trim(@$fpost['txtnamabank']),
          'BAYAR_ADMIN_BANK' => trim(@$fpost['txtadmin_bank']),
          'JUMLAH_UANG_PASIEN' => trim(@$fpost['txtjumlah_uang']),
          'JUMLAH_UANG_KEMBALIAN' => trim(@$fpost['txtjumlah_kembalian']),
          'IDPETUGAS' => @$fpost['selkasir'],
          'CATATAN' => trim(@$fpost['txtcatatan'])
          ];

// print_r($data_ins);
// exit();

$this->db->transBegin();
try {

if ($id=='') {
  $data_ins += ['CREATED_DATE' =>datenow(), 'CREATED_BY' => session()->get('idp')];   
  $this->db->table('t_billing_lain')->insert($data_ins);
  foreach ($cek as $val) {
   $data_ins_detail = [
    'IDTARIF' => $val,
    'NOTRX' => $notrx,
    'TGL_BAYAR' => date_saveto_db($fpost['txttgl']),
    'QTY' => @$fpost['selqty_'.$val],
    'TARIFRS' => @$fpost['txttarif_'.$val],
    'CREATED_DATE' => datenow(),
    'CREATED_BY' => session()->get('idp')];
//     print_r($data_ins_detail);
// exit();

    $this->db->table('t_billing_detail_lain')->insert($data_ins_detail);
  }
   
} else {
  $data_ins += ['MOD_DATE' =>datenow(), 'MOD_BY' =>  session()->get('idp')]; 
  $this->db->table('t_billing_lain')->update($data_ins, ['ID' => @$id]);

  $this->db->table('t_billing_detail_lain')->delete(['NOTRX' => @$fpost['txtnotrx']]);
  foreach ($cek as $val) {
  $data_ins_detail = [
    'IDTARIF' => $val,
    'NOTRX' => $notrx,
    'TGL_BAYAR' => date_saveto_db($fpost['txttgl']),
    'QTY' => @$fpost['selqty_'.$val],
    'TARIFRS' => @$fpost['txttarif_'.$val],
    'CREATED_DATE' => datenow(),
    'CREATED_BY' => session()->get('idp'),
    'MOD_DATE' => datenow(),
    'MOD_BY' => session()->get('idp')];
    $this->db->table('t_billing_detail_lain')->insert($data_ins_detail);
  }
  
} 

    if ($this->db->transStatus() === false) {
				print_r($this->db->error());
				$this->db->transRollback();
				exit('Query gagal');
		}

  $this->db->transCommit();
  } catch(\Exception $e){
  $this->db->transRollback();
  return $e->getMessage();
  }


?>