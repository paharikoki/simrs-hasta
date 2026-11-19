<?php

namespace App\Models\Table;

use CodeIgniter\Model;


class ReturObatDetail extends Model
{
    protected $table = 't_retur_obat_detail';
    protected $primaryKey = 'ID';
    protected $allowedFields = [];

    public function __construct()
    {
        parent::__construct();

        // Menggunakan koneksi database khusus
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

    public function getUsersNotIn(array $excludedIds)
    {
        return $this->whereNotIn('id', $excludedIds)->findAll();
    }
}
