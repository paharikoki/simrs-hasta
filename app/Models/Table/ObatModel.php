<?php

namespace App\Models\Table;

use CodeIgniter\Model;


class ObatModel extends Model
{
    protected $table = 'f_obat';
    protected $primaryKey = 'ID';
    protected $allowedFields = ['NAMA_OBAT'];

    public function __construct()
    {
        parent::__construct();

        // Menggunakan koneksi database khusus
        $this->db = \Config\Database::connect('dbfarmasi');
    }
}
