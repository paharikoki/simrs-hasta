<?php
/* model for web app by irfani@gmail.com */

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class Msimrs_lama extends Model
{

	public function __construct()
	{
		$this->db = db_connect();
		$this->dblama = db_connect('dblama');
		$this->request = \Config\Services::request();
	
	}

  public function qkunjungan_pasien($norm)
  {
     $q = $this->dblama->query("  SELECT   reg.no_reg,
		reg.tgl_reg, 
    reg.no_peserta_as, 
    reg.no_rm, 
    reg.jns_rawat, 
    reg.status_pengunjung, 
    datang.ket, 
    bayar.cara_bayar, 
    kelas.nama_kelas,
    reg.kd_dokter, 
    dpjp.nama_gelar,
    unit.nama_sub,
    per.keluhan_utama, 
    per.darah_atas, 
    per.darah_bawah, 
    per.nadi_atas, 
    per.nadi_bawah, 
    per.respirasi_atas, 
    per.respirasi_bawah, 
    per.tinggi_badan
FROM rm.registrasi reg 
LEFT JOIN rm.periksa per ON reg.no_reg = per.no_reg 
LEFT JOIN rm.m_cara_bayar bayar ON bayar.kd_cara_bayar = reg.kd_cara_bayar
LEFT JOIN rm.m_cara_datang datang ON datang.kd_cara_datang = reg.kd_cara_datang
LEFT JOIN rm.m_kelas kelas ON kelas.kd_kelas = reg.kd_kelas_as
LEFT JOIN son.m_pegawai dpjp ON dpjp.kd_pegawai = reg.kd_dokter
LEFT JOIN rm.m_sub_unit unit ON unit.kd_sub_unit = reg.kd_sub_unit
WHERE reg.no_rm = '".$norm."' order by reg.no_reg desc");
      
     return $q;
  }

}  
