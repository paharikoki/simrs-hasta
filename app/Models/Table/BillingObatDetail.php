<?php

namespace App\Models\Table;

use CodeIgniter\Model;


class BillingObatDetail extends Model
{
    protected $table = 't_billing_obat_detail';
    protected $primaryKey = 'ID';
    protected $allowedFields = [];

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect('dbfarmasi');

        $this->initializeAllowedFields();
    }

    private function initializeAllowedFields()
    {
        $fieldData = $this->db->getFieldData($this->table);
        foreach ($fieldData as $field) {
            $this->allowedFields[] = $field->name;
        }
    }

    public function getDetailObat(array $where = [])
    {
        $dbfarmasi = $this->db->table('t_billing_obat_detail a')
            ->select('a.*, c.SATUAN, b.PERUNTUKAN, d.NAMA as NAMA_SIGNA, d.JUMLAH as JUMLAH_PERHARI, e.SIGNA, f.SIGNA as SIGNA_RACIK')
            ->join('f_obat b', 'b.ID = a.KODE_OBAT', 'left')
            ->join('f_satuan_obat c', 'c.ID = b.SATUAN', 'left')
            ->join('f_signa d', 'd.ID = a.IDSIGNA', 'left')
            ->join('t_terapi_obat e', 'e.ID = a.IDRESEP AND a.ISRACIK = 0', 'left')
            ->join('t_terapi_obat_racikan f', 'f.ID = a.IDRESEP AND a.ISRACIK = 1', 'left');

        if (!empty($where)) {
            $dbfarmasi->where($where);
        }

        return $dbfarmasi->get()->getResultArray();
    }
}
