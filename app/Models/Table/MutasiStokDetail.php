<?php

namespace App\Models\Table;

use CodeIgniter\Model;

class MutasiStokDetail extends Model
{
    protected $table = 't_mutasi_stok_detail';
    protected $primaryKey = 'ID';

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