<?php

namespace App\Models\Table;

use CodeIgniter\Model;


class PengajuanBarang extends Model
{
    protected $table = 't_pengajuan_barang';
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
}