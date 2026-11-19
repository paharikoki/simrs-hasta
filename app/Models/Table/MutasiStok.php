<?php

namespace App\Models\Table;

use CodeIgniter\Model;

class MutasiStok extends Model
{
    protected $table = 't_mutasi_stok';
    protected $primaryKey = 'ID';
    protected $allowedFields = ['TANGGAL', 'KETERANGAN', 'DEPO_ASAL_ID', 'DEPO_TUJUAN_ID', 'CREATED_AT', 'UPDATED_AT'];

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

    public function getMutasiStokWithDepo()
    {
        return $this->db->table('t_mutasi_stok m')
            ->select('m.ID, m.TANGGAL, m.KETERANGAN, m.NAMA_DEPO_ASAL,  m.NAMA_DEPO_TUJUAN, m.CREATED_AT')
            ->orderBy('m.TANGGAL', 'DESC')
            ->get()
            ->getResultArray();
    }
}