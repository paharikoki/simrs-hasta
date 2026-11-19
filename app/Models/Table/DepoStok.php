<?php

namespace App\Models\Table;

use CodeIgniter\Model;


class DepoStok extends Model
{
    protected $table = 'f_depo_stok';
    protected $allowedFields = [];

    public function __construct()
    {
        parent::__construct();

        // Menggunakan koneksi database khusus
        $this->db = \Config\Database::connect('dbfarmasi');
    }
}
