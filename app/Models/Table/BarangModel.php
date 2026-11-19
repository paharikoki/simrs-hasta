<?php

namespace App\Models\Table;

use CodeIgniter\Model;


class BarangModel extends Model
{
    protected $table = 'f_barang';
    protected $primaryKey = 'ID';
    protected $allowedFields = ['NAMA', 'KODE_BARANG', 'ID_JENIS', 'CREATED_AT', 'UPDATED_AT'];

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect('dbfarmasi');
    }
}