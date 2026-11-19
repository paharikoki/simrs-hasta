<?php

namespace App\Models\Table;

use CodeIgniter\Model;


class TerapiObatRacikan extends Model
{
    protected $table = 't_terapi_obat_racikan';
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

    public function getUsersNotIn(array $excludedIds)
    {
        return $this->whereNotIn('id', $excludedIds)->findAll();
    }
}