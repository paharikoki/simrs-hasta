<?php

namespace App\Models\Table;

use CodeIgniter\Model;


class PendaftaranModel extends Model
{
    protected $table = 't_pendaftaran';
    protected $primaryKey = 'ID';
    protected $allowedFields = [];

    public function __construct()
    {
        parent::__construct();
        $this->initializeAllowedFields();
    }

    private function initializeAllowedFields()
    {
        $fieldData = $this->db->getFieldData($this->table);
        foreach ($fieldData as $field) {
            $this->allowedFields[] = $field->name;
        }
    }

    public function get_pasien_ranap($idx, $idp)
    {
        $q = $this->db->query("select a.*, x.UMUR,x.JENISKASUS,x.PASIENBARU,x.KDDOKTER,x.TGLREG,x.KDPOLY,b.TITLE,
			b.NAMA as namapasien,b.NAMA,b.NOMR,b.ALAMAT,b.JENISKELAMIN,b.TEMPAT,b.TGLLAHIR,b.IDKECAMATAN,b.IDKOTA,b.WARGA_NEGARA,b.NOTELP,b.NOKTP,
			b.NAMA_AYAH,b.NAMA_IBU,b.AGAMA,b.PENDIDIKAN,b.PEKERJAAN,b.STATUS_KAWIN,b.ISTRISUAMI,
			c.NAMA as carabayar, d.NAMA as POLY, a.KDCARABAYAR,e.nama namakamar,e.KODETARIF,e.KELAS as kelaskamar,
            f.NAMASTATUS statusmasuk,g.NAMASTATUS statuskeluar,h.PENDIDIKAN pendidikan,i.NAMAKECAMATAN
from t_admission a
left join t_pendaftaran x on a.IDXDAFTAR=x.IDXDAFTAR
left join m_pasien b on a.IDXPASIEN=b.ID
left join m_carabayar c on a.KDCARABAYAR=c.ID
left join m_poly d on d.ID=x.KDPOLY
left join m_ruang e on a.IDRUANG=e.ID
left join m_status_masukranap f on a.ALASAN_MASUK=f.ID
left join m_status_keluarranap g on a.ALASAN_KELUAR=g.ID
left join m_pendidikan h on b.PENDIDIKAN=h.ID
left join m_kecamatan i on b.IDKECAMATAN=i.IDKECAMATAN
where a.IDXDAFTAR='" . $idx . "' AND a.IDXPASIEN='" . $idp . "' limit 1");

        return $q->getRowArray();
    }
}
