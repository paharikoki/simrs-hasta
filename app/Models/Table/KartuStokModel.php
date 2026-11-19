<?php

namespace App\Models\Table;

use CodeIgniter\Model;

class KartuStokModel extends Model
{
    protected $table = 't_kartu_stok';
    protected $primaryKey = 'ID';
    protected $allowedFields = ['ID_OBAT', 'BATCH', 'EXPIRED_DATE', 'IN', 'OUT', 'TOTAL', 'CREATED_AT', 'UPDATED_AT', 'KETERANGAN', 'TANGGAL'];

    public function __construct()
    {
        parent::__construct(); // Call the parent constructor
        $this->request = \Config\Services::request();
        $this->db = db_connect('dbfarmasi');
    }


    private function data_query($column_search, $column_order, $order)
    {
        $post = $this->request->getPost();

        $this->dt = $this->db->table($this->table . ' t')
            ->select('t.*, SUM(t.IN) as TOTAL_MASUK, SUM(t.OUT) as TOTAL_KELUAR')
            ->groupBy('t.ID_OBAT');

        $i = 0;
        foreach ($column_search as $item) {
            if (!empty($post['search']['value'])) {
                if ($i === 0) {
                    $this->dt->groupStart();
                    $this->dt->like($item, $post['search']['value']);
                } else {
                    $this->dt->orLike($item, $post['search']['value']);
                }
                if (count($column_search) - 1 == $i) {
                    $this->dt->groupEnd();
                }
            }
            $i++;
        }
    }

    public function get_data($column_search, $column_order, $order, $addwhere = '')
    {
        $post = $this->request->getPost();
        $this->data_query($column_search, $column_order, $order);
        if ($post['length'] != -1)
            $this->dt->limit($post['length'], $post['start']);
        if ($addwhere != '') {
            $this->dt->where($addwhere);
        }
        $query = $this->dt->get();
        return $query->getResultArray();
    }
}
