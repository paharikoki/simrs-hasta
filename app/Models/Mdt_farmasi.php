<?php
/* sepecific datatable model by irfani@gmail.com created on 30 Mar 2021*/

namespace App\Models;

use CodeIgniter\Model;

class Mdt_farmasi extends Model
{
	protected $dbfarmasi, $request, $db;
	private string $dt_sql   = '';
	private array  $dt_binds = [];
	public function __construct()
	{
		$this->request = \Config\Services::request();
		$this->dbfarmasi = db_connect('dbfarmasi');
		$this->db = db_connect();
	}

	private function _dt_query($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}

	public function get_dt($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered($tbl, $column_search, $column_order, $order, $addwhere)
	{

		$this->_dt_query($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}

	/* s: global join 2 table */
	private function _dt_query_join2($tbl, $select_field, $tbl_join, $join_on, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select($select_field);
		$this->dt->join($tbl_join, $join_on, 'left');
		/*$this->dt->select('a.*,b.NAME_CAT');
		$this->dt->join('task_category b', 'b.ID = a.IDCAT','left');*/

		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}

	public function get_dt_join2($tbl, $select_field, $tbl_join, $join_on, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_join2($tbl, $select_field, $tbl_join, $join_on, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_join2($tbl, $select_field, $tbl_join, $join_on, $column_search, $column_order, $order, $addwhere)
	{

		$this->_dt_query_join2($tbl, $select_field, $tbl_join, $join_on, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_join2($tbl, $select_field, $tbl_join, $join_on, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select($select_field);
		$this->builder->join($tbl_join, $join_on, 'left');

		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* s: global join 2 table */

	/* s: dt obat */
	private function _dt_query_obat($tbl, $column_search, $column_order, $order)
	{
		$post = $this->request->getPost();
		$this->dt = $this->dbfarmasi->table($tbl);
		if ($this->request->getPost('depo') != '') $this->dt->select('a.*, b.NAMA_PRODUSEN, c.NAMA, d.NAMA_GOLONGAN, e.STOK AS STOK_DEPO, f.SATUAN as NAMA_SATUAN, COALESCE(g.HARGA, 0) AS HARGA_APOL', false)->join('f_depo_stok e', 'e.IDOBAT = a.ID AND e.IDDEPO = ' . $post['depo']);
		else $this->dt->select('a.*, b.NAMA_PRODUSEN, c.NAMA, d.NAMA_GOLONGAN, f.SATUAN as NAMA_SATUAN, COALESCE(g.HARGA, 0) AS HARGA_APOL', false);
		$this->dt->join('f_produsen b', 'a.IDPROD = b.ID', 'left')
			->join('f_kategori_barang c', 'a.IDKATEGORI_BARANG = c.ID', 'left')
			->join('f_golongan_obat d', 'a.IDGOLONGAN = d.ID', 'left')
			->join('f_satuan_obat f', 'a.SATUAN = f.ID', 'left')
			->join('bpjs_dpho g', 'g.KODE = a.KODEBPJS_OBAT', 'left');
		if ($this->request->getPost('kategori') != '') {
			$this->dt->where('a.IDJENIS', $this->request->getPost('kategori'));
		}
		if ($this->request->getPost('golongan') != '') {
			$this->dt->where('a.IDGOLONGAN', $this->request->getPost('golongan'));
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($post['search']['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $post['search']['value']);
				} else {
					$this->dt->orLike($item, $post['search']['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}
		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$post['order']['0']['column']], $post['order']['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_obat($tbl, $column_search, $column_order, $order, $addwhere = '')
	{
		$post = $this->request->getPost();
		$this->_dt_query_obat($tbl, $column_search, $column_order, $order);
		if ($post['length'] != -1)
			$this->dt->limit($post['length'], $post['start']);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_obat($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_obat($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_obat($tbl, $addwhere, $depo)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		if ($depo != '') $this->builder->select('a.*')->join('f_depo_stok e', 'e.IDOBAT = a.ID AND e.IDDEPO = ' . $depo);
		else $this->builder->select('a.*');
		$this->builder->join('f_produsen b', 'a.IDPROD = b.ID', 'left')
			->join('f_kategori_barang c', 'a.IDKATEGORI_BARANG = c.ID', 'left')
			->join('f_golongan_obat d', 'a.IDGOLONGAN = d.ID', 'left')
			->join('f_satuan_obat f', 'a.SATUAN = f.ID', 'left')
			->join('bpjs_dpho g', 'g.KODE = a.KODEBPJS_OBAT', 'left');
		if ($this->request->getPost('kategori') != '') {
			$this->builder->where('a.IDJENIS', $this->request->getPost('kategori'));
		}
		if ($this->request->getPost('golongan') != '') {
			$this->builder->where('a.IDGOLONGAN', $this->request->getPost('golongan'));
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: dt obat */

	/* s: data penjualan Rajal */
	private function _dt_query_penjualan_rajal($tbl, $column_search, $column_order, $order, $farmasi)
	{
		$isHutangBilling = trim($tbl) === 't_billing_obat a';
		$isHutangHistory = trim($tbl) === 't_hutang_obat a';
		$selectObatHutang = $isHutangBilling ? ', obathutang.OBAT_HUTANG' : '';
		$jumlahHutangFormatted = "REPLACE(TRIM(TRAILING '.' FROM TRIM(TRAILING '0' FROM CAST(CAST(bod.JUMLAH_HUTANG AS DECIMAL(18,3)) AS CHAR))), '.', ',')";
		if ($farmasi) {
			$this->dt = $this->dbfarmasi->table($tbl)
				->select('a.*, b.NOMR, c.NAMA as PASIEN, c.JENISKELAMIN, d.NAMA as CARABAYAR, e.NAMA as NAMAPOLY, f.NAMA as NAMADEPO, b.NO_SEP, d.JKN, bd.TOTALOBAT, af.ID as IDFARMASI, ar.ANTRIAN, ar.TANGGAL as TANGGALANTRIAN, af.STATUS as STATUSFARMASI' . $selectObatHutang)
				->join('(SELECT ID_BILLING_OBAT, SUM(TOTAL) as TOTALOBAT FROM t_billing_obat_detail GROUP BY ID_BILLING_OBAT) bd', 'bd.ID_BILLING_OBAT = a.ID', 'left');
		} else {
			$this->dt = $this->db->table($tbl)
				->select('a.*, b.NOMR, c.NAMA as PASIEN, c.JENISKELAMIN, d.NAMA as CARABAYAR, e.NAMA as NAMAPOLY, f.NAMA as NAMADEPO, b.NO_SEP, d.JKN');
		}
		if ($isHutangBilling) {
			$this->dt->join("(
				SELECT ids.ID_REF, (CONCAT_WS('\n', nonracik.NONRACIK, racik.RACIK)) AS OBAT_HUTANG
				FROM (
					SELECT DISTINCT ID_BILLING_OBAT AS ID_REF
					FROM t_billing_obat_detail
					WHERE JUMLAH_HUTANG IS NOT NULL AND JUMLAH_HUTANG != '0'
				) ids
				LEFT JOIN (
					SELECT 
						bod.ID_BILLING_OBAT AS ID_REF,
						CONCAT(
							'NON RACIK:',
							'\n',
							GROUP_CONCAT(
								CONCAT(
									'- ',
									COALESCE(NULLIF(bod.NAMA_OBAT, ''), NULLIF(o.BARANG_PROD, ''), o.NAMA_OBAT),
									' (', {$jumlahHutangFormatted}, ')'
								)
								ORDER BY COALESCE(NULLIF(bod.NAMA_OBAT, ''), NULLIF(o.BARANG_PROD, ''), o.NAMA_OBAT)
								SEPARATOR '\n'
							)
						) AS NONRACIK
					FROM t_billing_obat_detail bod
					LEFT JOIN f_obat o ON o.ID = bod.KODE_OBAT
					WHERE bod.JUMLAH_HUTANG IS NOT NULL AND bod.JUMLAH_HUTANG != '0' AND bod.ISRACIK = '0'
					GROUP BY bod.ID_BILLING_OBAT
				) nonracik ON nonracik.ID_REF = ids.ID_REF
				LEFT JOIN (
					SELECT ID_REF, CONCAT('RACIK:', '\n', GROUP_CONCAT(RACIK_LINE ORDER BY RACIKKE SEPARATOR '\n')) AS RACIK
					FROM (
						SELECT 
							bod.ID_BILLING_OBAT AS ID_REF,
							bod.RACIKKE,
							CONCAT(
								'- Racikan ', bod.RACIKKE,
								CASE WHEN COALESCE(NULLIF(bod.BENTUK_RACIK, ''), '') != '' THEN CONCAT(' (', bod.BENTUK_RACIK, ')') ELSE '' END,
								': ',
								GROUP_CONCAT(
									CONCAT(
										COALESCE(NULLIF(bod.NAMA_OBAT, ''), NULLIF(o.BARANG_PROD, ''), o.NAMA_OBAT),
										' (', {$jumlahHutangFormatted}, ')'
									)
									ORDER BY COALESCE(NULLIF(bod.NAMA_OBAT, ''), NULLIF(o.BARANG_PROD, ''), o.NAMA_OBAT)
									SEPARATOR ', '
								)
							) AS RACIK_LINE
						FROM t_billing_obat_detail bod
						LEFT JOIN f_obat o ON o.ID = bod.KODE_OBAT
						WHERE bod.JUMLAH_HUTANG IS NOT NULL AND bod.JUMLAH_HUTANG != '0' AND bod.ISRACIK = '1'
						GROUP BY bod.ID_BILLING_OBAT, bod.RACIKKE, bod.BENTUK_RACIK
					) racikgroup
					GROUP BY ID_REF
				) racik ON racik.ID_REF = ids.ID_REF
			) obathutang", 'obathutang.ID_REF = a.ID', 'left');
		}
		$this->dt->join('esirs_rshasta.t_pendaftaran b', 'b.IDXDAFTAR = a.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_pasien c', 'c.ID = a.IDXPASIEN', 'left')
			->join('esirs_rshasta.m_carabayar d', 'b.IDCARABAYAR = d.ID', 'left')
			->join('esirs_rshasta.m_poly e', 'e.ID = b.KDPOLY', 'left')
			->join('esirs_rshasta_farmasi.f_depo f', 'f.ID = a.IDDEPO', 'left')
			->join('esirs_rshasta_antrian.antrian_register ar', 'ar.ID = b.ID_ANTREAN', 'left')
			->join('(
				SELECT af1.*
				FROM esirs_rshasta_antrian.antrian_farmasi af1
				JOIN (
					SELECT IDREG_ANTRIAN, MAX(ID) AS ID
					FROM esirs_rshasta_antrian.antrian_farmasi
					GROUP BY IDREG_ANTRIAN
				) afmax ON afmax.ID = af1.ID
			) af', 'af.IDREG_ANTRIAN = ar.ID', 'left');
		//add filter
		$tgldari   	= $this->request->getPost('tgldari');
		$tglsampai 	= $this->request->getPost('tglsampai');
		$status    	= $this->request->getPost('status');
		$kronis    	= $this->request->getPost('kronis');
		$allretur   = $this->request->getPost('allretur');
		$khash     	= $this->request->getPost('khash');
		$allalkes  	= $this->request->getPost('allalkes');
		$idx  		= $this->request->getPost('idx');
		$idp  		= $this->request->getPost('idp');
		if (!empty($tgldari) && !empty($tglsampai)) {
			$startDate = date_saveto_db($tgldari, 1);
			$endDate   = date_saveto_db($tglsampai, 1);
			if ($farmasi) {
				if ($isHutangHistory || ($allretur !== '' && $allretur !== null)) {
					$this->dt->where('DATE(a.CREATED_DATE) >=', $startDate)
						->where('DATE(a.CREATED_DATE) <=', $endDate);
				} else {
					$this->dt->where('DATE(a.TGL_PENJUALAN) >=', $startDate)
						->where('DATE(a.TGL_PENJUALAN) <=', $endDate);
				}
			} else {
				$this->dt->where('DATE(a.TGL_RESEP) >=', $startDate)
					->where('DATE(a.TGL_RESEP) <=', $endDate);
			}
		}
		if ($allalkes === '0' && !empty($idx) && !empty($idp)) {
			$this->dt->where('a.IDXDAFTAR', $idx)->where('a.IDXPASIEN', $idp);
		}
		if ($allretur === '0' && !empty($khash)) {
			$this->dt->where('a.KHASH', $khash);
		}
		if ($status !== '' && $status !== null) {
			if ($farmasi) {
				if ($allretur === '0' || $allretur === '1') {
					$this->dt->where('a.STATUS', $status);
				} else {
					$status = $status == '1' ? ['final', 'ambil'] : ['proses', 'pending'];
					$this->dt->whereIn('a.STATUS', $status);
				}
			} else {
				$this->dt->where('a.ISDIKERJAKAN', $status);
			}
		}
		if ($farmasi && $kronis !== '' && $kronis !== null) {
			if ($kronis === '1') {
				$this->dt->where('a.TOTAL_APOL !=', 0);
			} else {
				$this->dt->where('a.TOTAL_APOL', 0);
			}
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}
		if (!empty($order) && is_array($order)) {
			foreach ($order as $col => $dir) {
				$this->dt->orderBy($col, $dir, false);
			}
		}
		if ($this->request->getPost('order')) {
			$orderColIdx = $this->request->getPost('order')['0']['column'];
			$orderDir    = $this->request->getPost('order')['0']['dir'];

			if (isset($column_order[$orderColIdx]) && !empty($column_order[$orderColIdx])) {
				$this->dt->orderBy($column_order[$orderColIdx], $orderDir);
			}
		}
	}
	public function get_dt_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere = '', $farmasi = true)
	{
		$this->_dt_query_penjualan_rajal($tbl, $column_search, $column_order, $order, $farmasi);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_penjualan_rajal($tbl, $column_search, $column_order, $order, $addwhere, $farmasi = true)
	{
		$this->_dt_query_penjualan_rajal($tbl, $column_search, $column_order, $order, $farmasi);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_penjualan_rajal($tbl, $addwhere, $farmasi = true)
	{
		$isHutangHistory = trim($tbl) === 't_hutang_obat a';
		$this->builder = $farmasi ? $this->dbfarmasi->table($tbl) : $this->db->table($tbl);
		$this->builder->select('a.*')
			->join('esirs_rshasta.t_pendaftaran b', 'b.IDXDAFTAR = a.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_pasien c', 'c.ID = a.IDXPASIEN', 'left')
			->join('esirs_rshasta.m_carabayar d', 'b.IDCARABAYAR = d.ID', 'left')
			->join('esirs_rshasta.m_poly e', 'e.ID = b.KDPOLY', 'left')
			->join('esirs_rshasta_farmasi.f_depo f', 'f.ID = a.IDDEPO', 'left')
			->join('esirs_rshasta_antrian.antrian_register ar', 'ar.ID = b.ID_ANTREAN', 'left')
			->join('(
				SELECT af1.*
				FROM esirs_rshasta_antrian.antrian_farmasi af1
				JOIN (
					SELECT IDREG_ANTRIAN, MAX(ID) AS ID
					FROM esirs_rshasta_antrian.antrian_farmasi
					GROUP BY IDREG_ANTRIAN
				) afmax ON afmax.ID = af1.ID
			) af', 'af.IDREG_ANTRIAN = ar.ID', 'left');
		//add filter
		$tgldari   	= $this->request->getPost('tgldari');
		$tglsampai 	= $this->request->getPost('tglsampai');
		$status    	= $this->request->getPost('status');
		$kronis    	= $this->request->getPost('kronis');
		$allretur  	= $this->request->getPost('allretur');
		$khash     	= $this->request->getPost('khash');
		$allalkes  	= $this->request->getPost('allalkes');
		$idx  		= $this->request->getPost('idx');
		$idp  		= $this->request->getPost('idp');
		if (!empty($tgldari) && !empty($tglsampai)) {
			$startDate = date_saveto_db($tgldari, 1);
			$endDate   = date_saveto_db($tglsampai, 1);
			if ($farmasi) {
				if ($isHutangHistory || ($allretur !== '' && $allretur !== null)) {
					$this->builder->where('DATE(a.CREATED_DATE) >=', $startDate)
						->where('DATE(a.CREATED_DATE) <=', $endDate);
				} else {
					$this->builder->where('DATE(a.TGL_PENJUALAN) >=', $startDate)
						->where('DATE(a.TGL_PENJUALAN) <=', $endDate);
				}
			} else {
				$this->builder->where('DATE(a.TGL_RESEP) >=', $startDate)
					->where('DATE(a.TGL_RESEP) <=', $endDate);
			}
		}
		if ($allalkes === '0' && !empty($idx) && !empty($idp)) {
			$this->builder->where('a.IDXDAFTAR', $idx)->where('a.IDXPASIEN', $idp);
		}
		if ($allretur === '0' && !empty($khash)) {
			$this->builder->where('a.KHASH', $khash);
		}
		if ($status !== '' && $status !== null) {
			if ($farmasi) {
				if ($allretur === '0' || $allretur === '1') {
					$this->builder->where('a.STATUS', $status);
				} else {
					$status = $status == '1' ? ['final', 'ambil'] : ['proses', 'pending'];
					$this->builder->whereIn('a.STATUS', $status);
				}
			} else {
				$this->builder->where('a.ISDIKERJAKAN', $status);
			}
		}
		if ($farmasi && $kronis !== '' && $kronis !== null) {
			if ($kronis === '1') {
				$this->builder->where('a.TOTAL_APOL !=', 0);
			} else {
				$this->builder->where('a.TOTAL_APOL', 0);
			}
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: data penjualan Rajal */

	/* s: data penjualan Ranap */
	private function _dt_query_penjualan_ranap($tbl, $column_search, $column_order, $order, $farmasi)
	{
		$this->dt = $farmasi ? $this->dbfarmasi->table($tbl) : $this->db->table($tbl);
		$this->dt->select('a.*, b.NOMR, c.NAMA as PASIEN, c.JENISKELAMIN, d.NAMA as CARABAYAR, f.NAMA as NAMARUANG, f.RUANG_UNIT, e.NOTT as NOTTRUANG, g.NAMA as NAMADEPO, b.NO_SEP, d.JKN')
			->join('esirs_rshasta.t_pendaftaran b', 'b.IDXDAFTAR = a.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_pasien c', 'c.ID = a.IDXPASIEN', 'left')
			->join('esirs_rshasta.t_admission e', 'e.IDXDAFTAR = b.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_carabayar d', 'e.KDCARABAYAR = d.ID', 'left')
			->join('esirs_rshasta.m_ruang f', 'e.IDRUANG = f.ID', 'left')
			->join('esirs_rshasta_farmasi.f_depo g', 'g.ID = a.IDDEPO', 'left');
		//add filter
		$tgldari   	= $this->request->getPost('tgldari');
		$tglsampai 	= $this->request->getPost('tglsampai');
		$status    	= $this->request->getPost('status');
		$allretur  	= $this->request->getPost('allretur');
		$khash     	= $this->request->getPost('khash');
		$allalkes  	= $this->request->getPost('allalkes');
		$idx  		= $this->request->getPost('idx');
		$idp  		= $this->request->getPost('idp');
		if (!empty($tgldari) && !empty($tglsampai)) {
			$startDate = date_saveto_db($tgldari, 1);
			$endDate   = date_saveto_db($tglsampai, 1);
			if ($farmasi) {
				if ($allretur !== '' && $allretur !== null) {
					$this->dt->where('DATE(a.CREATED_DATE) >=', $startDate)
						->where('DATE(a.CREATED_DATE) <=', $endDate);
				} else {
					$this->dt->where('DATE(a.TGL_PENJUALAN) >=', $startDate)
						->where('DATE(a.TGL_PENJUALAN) <=', $endDate);
				}
			} else {
				$this->dt->where('DATE(a.TGL_RESEP) >=', $startDate)
					->where('DATE(a.TGL_RESEP) <=', $endDate);
			}
		}
		if ($allalkes === '0' && !empty($idx) && !empty($idp)) {
			$this->dt->where('a.IDXDAFTAR', $idx)->where('a.IDXPASIEN', $idp);
		}
		if ($allretur === '0' && !empty($khash)) {
			$this->dt->where('a.KHASH', $khash);
		}
		if ($status !== '' && $status !== null) {
			if ($farmasi) {
				if ($allretur === '0' || $allretur === '1') {
					$this->dt->where('a.STATUS', $status);
				} else {
					$status = $status == '1' ? ['final', 'ambil'] : ['proses', 'pending'];
					$this->dt->whereIn('a.STATUS', $status);
				}
			} else {
				$this->dt->where('a.ISDIKERJAKAN', $status);
			}
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if (!empty($order) && is_array($order)) {
			foreach ($order as $col => $dir) {
				$this->dt->orderBy($col, $dir, false);
			}
		}
		if ($this->request->getPost('order')) {
			$orderColIdx = $this->request->getPost('order')['0']['column'];
			$orderDir    = $this->request->getPost('order')['0']['dir'];

			if (isset($column_order[$orderColIdx]) && !empty($column_order[$orderColIdx])) {
				$this->dt->orderBy($column_order[$orderColIdx], $orderDir);
			}
		}
	}
	public function get_dt_penjualan_ranap($tbl, $column_search, $column_order, $order, $addwhere = '', $farmasi = true)
	{

		$this->_dt_query_penjualan_ranap($tbl, $column_search, $column_order, $order, $farmasi);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_penjualan_ranap($tbl, $column_search, $column_order, $order, $addwhere, $farmasi = true)
	{
		$this->_dt_query_penjualan_ranap($tbl, $column_search, $column_order, $order, $farmasi);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_penjualan_ranap($tbl, $addwhere, $farmasi = true)
	{
		$this->builder = $farmasi ? $this->dbfarmasi->table($tbl) : $this->db->table($tbl);
		$this->builder->select('a.*')
			->join('esirs_rshasta.t_pendaftaran b', 'b.IDXDAFTAR = a.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_pasien c', 'c.ID = a.IDXPASIEN', 'left')
			->join('esirs_rshasta.t_admission e', 'e.IDXDAFTAR = b.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_carabayar d', 'e.KDCARABAYAR = d.ID', 'left')
			->join('esirs_rshasta.m_ruang f', 'e.IDRUANG = f.ID', 'left')
			->join('esirs_rshasta_farmasi.f_depo g', 'g.ID = a.IDDEPO', 'left');
		//add filter
		$tgldari   	= $this->request->getPost('tgldari');
		$tglsampai 	= $this->request->getPost('tglsampai');
		$status    	= $this->request->getPost('status');
		$allretur  	= $this->request->getPost('allretur');
		$khash     	= $this->request->getPost('khash');
		$allalkes  	= $this->request->getPost('allalkes');
		$idx  		= $this->request->getPost('idx');
		$idp  		= $this->request->getPost('idp');
		if (!empty($tgldari) && !empty($tglsampai)) {
			$startDate = date_saveto_db($tgldari, 1);
			$endDate   = date_saveto_db($tglsampai, 1);
			if ($farmasi) {
				if ($allretur !== '' && $allretur !== null) {
					$this->builder->where('DATE(a.CREATED_DATE) >=', $startDate)
						->where('DATE(a.CREATED_DATE) <=', $endDate);
				} else {
					$this->builder->where('DATE(a.TGL_PENJUALAN) >=', $startDate)
						->where('DATE(a.TGL_PENJUALAN) <=', $endDate);
				}
			} else {
				$this->builder->where('DATE(a.TGL_RESEP) >=', $startDate)
					->where('DATE(a.TGL_RESEP) <=', $endDate);
			}
		}
		if ($allalkes === '0' && !empty($idx) && !empty($idp)) {
			$this->builder->where('a.IDXDAFTAR', $idx)->where('a.IDXPASIEN', $idp);
		}
		if ($allretur === '0' && !empty($khash)) {
			$this->builder->where('a.KHASH', $khash);
		}
		if ($status !== '' && $status !== null) {
			if ($farmasi) {
				if ($allretur === '0' || $allretur === '1') {
					$this->builder->where('a.STATUS', $status);
				} else {
					$status = $status == '1' ? ['final', 'ambil'] : ['proses', 'pending'];
					$this->builder->whereIn('a.STATUS', $status);
				}
			} else {
				$this->builder->where('a.ISDIKERJAKAN', $status);
			}
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: data penjualan Ranap */

	/* s: data opname */
	private function _dt_query_opname($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select('a.*, b.NAMA as NAMADEPO')
			->join('f_depo b', 'b.ID = a.IDDEPO', 'left');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->dt->where("DATE_FORMAT(a.TANGGAL_OPNAME,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.TANGGAL_OPNAME,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($this->request->getPost('status') != '') {
			$this->dt->where('a.STATUS', $this->request->getPost('status'));
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_opname($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_opname($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_opname($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_opname($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_opname($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select('a.*')
			->join('f_depo b', 'b.ID = a.IDDEPO', 'left');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(a.TANGGAL_OPNAME,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.TANGGAL_OPNAME,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($this->request->getPost('status') != '') {
			$this->builder->where('a.STATUS', $this->request->getPost('status'));
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: data opname */

	/* s: data permintaan unit */
	private function _dt_query_permintaan_unit($tbl, $column_search, $column_order, $order, $validasi)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select('a.*, b.NAMA as UNITASAL, c.NAMA as UNITTUJUAN')
			->join('f_depo b', 'b.ID = a.UNIT_ASAL', 'left')
			->join('f_depo c', 'c.ID = a.UNIT_TUJUAN', 'left');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->dt->where("DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($this->request->getPost('status') != '') {
			$this->dt->where('a.STATUS', $this->request->getPost('status'));
		} else {
			if ($validasi == true) $this->dt->where('a.STATUS !=', 'draft');
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_permintaan_unit($tbl, $column_search, $column_order, $order, $addwhere = '', $validasi = false)
	{

		$this->_dt_query_permintaan_unit($tbl, $column_search, $column_order, $order, $validasi);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_permintaan_unit($tbl, $column_search, $column_order, $order, $addwhere, $validasi = false)
	{
		$this->_dt_query_permintaan_unit($tbl, $column_search, $column_order, $order, $validasi);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_permintaan_unit($tbl, $addwhere, $validasi = false)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select('a.*, b.NAMA as UNITASAL, c.NAMA as UNITTUJUAN')
			->join('f_depo b', 'b.ID = a.UNIT_ASAL', 'left')
			->join('f_depo c', 'c.ID = a.UNIT_TUJUAN', 'left');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($this->request->getPost('status') != '') {
			$this->builder->where('a.STATUS', $this->request->getPost('status'));
		} else {
			if ($validasi == true) $this->dt->where('a.STATUS !=', 'draft');
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: data permintaan unit */

	/* s: data pemesanan barang */
	private function _dt_query_pemesanan_barang($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select('a.*, b.NAMA')
			->join('f_supplier b', 'b.ID = a.IDSUPPLIER', 'left');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->dt->where("DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($this->request->getPost('status') != '') {
			$this->dt->where('a.STATUS', $this->request->getPost('status'));
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_pemesanan_barang($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_pemesanan_barang($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_pemesanan_barang($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_pemesanan_barang($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_pemesanan_barang($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select('a.*, b.NAMA')
			->join('f_supplier b', 'b.ID = a.IDSUPPLIER', 'left');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($this->request->getPost('status') != '') {
			$this->builder->where('a.STATUS', $this->request->getPost('status'));
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: data pemesanan barang */

	/* s: data penerimaan barang */
	private function _dt_query_penerimaan_barang($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select('a.*, b.NAMA, c.KODE as PESANAN')
			->join('f_supplier b', 'b.ID = a.IDSUPPLIER', 'left')
			->join('t_pemesanan_barang c', 'c.ID = a.ID_PESANAN', 'left');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			if ($this->request->getPost('status') != '') {
				if ($this->request->getPost('status') == 'ordered')
					$this->dt->where("DATE_FORMAT(a.CREATED_AT,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.CREATED_AT,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
				else
					$this->dt->where("DATE_FORMAT(a.TGL_TERIMA,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.TGL_TERIMA,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
			} else {
				$this->dt->where("DATE_FORMAT(a.CREATED_AT,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.CREATED_AT,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
			}
		}
		if ($this->request->getPost('status') != '') {
			$this->dt->where('a.STATUS', $this->request->getPost('status'));
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_penerimaan_barang($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_penerimaan_barang($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_penerimaan_barang($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_penerimaan_barang($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_penerimaan_barang($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select('a.*, b.NAMA, c.KODE as PESANAN')
			->join('f_supplier b', 'b.ID = a.IDSUPPLIER', 'left')
			->join('t_pemesanan_barang c', 'c.ID = a.ID_PESANAN', 'left');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			if ($this->request->getPost('status') != '') {
				if ($this->request->getPost('status') == 'ordered')
					$this->builder->where("DATE_FORMAT(a.CREATED_AT,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.CREATED_AT,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
				else
					$this->builder->where("DATE_FORMAT(a.TGL_TERIMA,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.TGL_TERIMA,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
			} else {
				$this->builder->where("DATE_FORMAT(a.CREATED_AT,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(a.CREATED_AT,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
			}
		}
		if ($this->request->getPost('status') != '') {
			$this->builder->where('a.STATUS', $this->request->getPost('status'));
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: data penerimaan barang */

	/* s: data monitoring stok */
	private function _dt_query_monitoring_stok($column_search, $column_order, $order)
	{
		$subquery = $this->dbfarmasi->table('t_mutasi_stok_detail a')
			->select('a.ID_BARANG, b.IDDEPO, MAX(a.ID) AS IDMAX')
			->join('t_mutasi_stok b', 'b.ID = a.ID_MUTASI');
		if ($this->request->getPost('tgl') != '') {
			$subquery->where("DATE_FORMAT(b.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tgl'), 1) . "'");
		}
		if ($this->request->getPost('depo') != '') {
			$subquery->where('b.IDDEPO', $this->request->getPost('depo'));
		}
		$subquery->groupBy('a.ID_BARANG, b.IDDEPO');

		$this->dt = $this->dbfarmasi->table('t_mutasi_stok_detail a');
		$this->dt->select('c.KODE,
			c.KODE_RELASI,
			c.IDDEPO,
			d.NAMA as DEPO,
			c.TANGGAL,
			a.ID,
			a.ID_MUTASI,
			a.ID_BARANG,
			e.KODE_OBAT,
			a.NAMA_BARANG,
			a.KODE_BATCH,
			a.EXPIRED_DATE,
			a.QTY_MASUK,
			a.QTY_KELUAR,
			a.SALDO_DEPO,
			f.NAMA as NAMA_KATEGORI,
			g.NAMA_GOLONGAN')
			->join('t_mutasi_stok c', 'c.ID = a.ID_MUTASI', 'left')
			->join('(' . $subquery->getCompiledSelect() . ') b', 'a.ID_BARANG = b.ID_BARANG AND a.ID = b.IDMAX AND c.IDDEPO = b.IDDEPO')
			->join('f_depo d', 'd.ID = c.IDDEPO', 'left')
			->join('f_obat e', 'e.ID = a.ID_BARANG', 'left')
			->join('f_kategori_barang f', 'f.ID = e.IDKATEGORI_BARANG', 'left')
			->join('f_golongan_obat g', 'g.ID = e.IDGOLONGAN', 'left');

		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_monitoring_stok($column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_monitoring_stok($column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_monitoring_stok($column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_monitoring_stok($column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_monitoring_stok($addwhere)
	{
		$subquery = $this->dbfarmasi->table('t_mutasi_stok_detail a')
			->select('a.ID_BARANG, b.IDDEPO, MAX(a.ID) AS IDMAX')
			->join('t_mutasi_stok b', 'b.ID = a.ID_MUTASI');
		if ($this->request->getPost('tgl') != '') {
			$subquery->where("DATE_FORMAT(b.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tgl'), 1) . "'");
		}
		if ($this->request->getPost('depo') != '') {
			$subquery->where('b.IDDEPO', $this->request->getPost('depo'));
		}
		$subquery->groupBy('a.ID_BARANG, b.IDDEPO');

		$this->builder = $this->dbfarmasi->table('t_mutasi_stok_detail a');
		$this->builder->select('*')
			->join('t_mutasi_stok c', 'c.ID = a.ID_MUTASI', 'left')
			->join('(' . $subquery->getCompiledSelect() . ') b', 'a.ID_BARANG = b.ID_BARANG AND a.ID = b.IDMAX AND c.IDDEPO = b.IDDEPO')
			->join('f_depo d', 'd.ID = c.IDDEPO', 'left')
			->join('f_obat e', 'e.ID = a.ID_BARANG', 'left')
			->join('f_kategori_barang f', 'f.ID = e.IDKATEGORI_BARANG', 'left')
			->join('f_golongan_obat g', 'g.ID = e.IDGOLONGAN', 'left');

		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: data monitoring stok */

	/* s: data monitoring stok detail */
	private function _dt_query_monitoring_stok_detail($column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table('t_mutasi_stok_detail a');
		$this->dt->select('a.ID,
			a.ID_MUTASI,
			b.KODE_RELASI,
			a.ID_BARANG,
			c.NAMA as DEPOASAL,
			d.NAMA as DEPOTUJUAN,
			b.TANGGAL,
			a.NAMA_BARANG,
			a.QTY_MASUK,
			a.QTY_KELUAR,
			a.SALDO_DEPO,
			e.NAMA as MUTASI,
			b.CREATED_AT,
			b.CREATED_BY')
			->join('t_mutasi_stok b', 'b.ID = a.ID_MUTASI')
			->join('f_depo c', 'c.ID = b.DEPO_ASAL', 'left')
			->join('f_depo d', 'd.ID = b.DEPO_TUJUAN', 'left')
			->join('f_status_mutasi e', 'e.ID = a.STATUS_MUTASI', 'left');
		//add filter
		$this->dt->where("DATE(b.TANGGAL) <=", date_saveto_db($this->request->getPost('tgl'), 1));
		$this->dt->where('a.ID_BARANG', $this->request->getPost('id'));
		$this->dt->where('b.IDDEPO', $this->request->getPost('depo'));
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_monitoring_stok_detail($column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_monitoring_stok_detail($column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_monitoring_stok_detail($column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_monitoring_stok_detail($column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_monitoring_stok_detail($addwhere)
	{
		$this->builder = $this->dbfarmasi->table('t_mutasi_stok_detail a');
		$this->builder->select('*')
			->join('t_mutasi_stok b', 'b.ID = a.ID_MUTASI')
			->join('f_depo c', 'c.ID = b.DEPO_ASAL', 'left')
			->join('f_depo d', 'd.ID = b.DEPO_TUJUAN', 'left')
			->join('f_status_mutasi e', 'e.ID = a.STATUS_MUTASI', 'left');
		//add filter
		$this->builder->where("DATE_FORMAT(b.TANGGAL, '%Y-%m-%d') <=", date_saveto_db($this->request->getPost('tgl'), 1));
		$this->builder->where('a.ID_BARANG', $this->request->getPost('id'));
		$this->builder->where('b.IDDEPO', $this->request->getPost('depo'));
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: data monitoring stok detail */

	/* s: Laporan */
	/* s: Laporan Penjualan Barang */
	private function _dt_query_laporan_penjualanbarang($tbl, $column_search, $column_order, $order)
	{
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		if ($tgldari != '' && $tglsampai != '') {
			$tglDariDb   = date_saveto_db($tgldari, 1);
			$tglSampaiDb = date_saveto_db($tglsampai, 1);
			$rataRataSql = "SUM(bod.JUMLAH) / (DATEDIFF('{$tglSampaiDb}', '{$tglDariDb}') + 1) AS RATA_RATA";
		} else {
			$rataRataSql = "SUM(bod.JUMLAH) / 1 AS RATA_RATA"; // fallback
		}
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select([
			'o.ID AS ID_OBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD',
			'so.ID AS IDSATUAN',
			'so.SATUAN',
			'SUM(bod.JUMLAH) AS JUMLAH',
			$rataRataSql,
			'SUM(bod.TOTAL) AS TOTAL',
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->groupBy([
				'o.ID',
				'o.KODE_OBAT',
				'o.BARANG_PROD',
				'so.ID',
				'so.SATUAN',
			]);
		//add filter
		if ($tgldari != '' && $tglsampai != '') {
			$this->dt->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($tgldari, 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($tglsampai, 1) . "'");
		}
		if ($this->request->getPost('golongan') != '') {
			$this->dt->where('IDGOLONGAN', $this->request->getPost('golongan'));
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_laporan_penjualanbarang($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_laporan_penjualanbarang($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_laporan_penjualanbarang($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_laporan_penjualanbarang($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_laporan_penjualanbarang($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select([
			'o.ID AS ID_OBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD',
			'o.NAMA_OBAT',
			'so.ID AS IDSATUAN',
			'so.SATUAN',
			'SUM(bod.JUMLAH) AS JUMLAH',
			'AVG(bod.JUMLAH) AS RATA_RATA',
			'SUM(bod.TOTAL) AS TOTAL',
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->groupBy([
				'o.ID',
				'o.KODE_OBAT',
				'o.BARANG_PROD',
				'o.NAMA_OBAT',
				'so.ID',
				'so.SATUAN',
			]);
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($this->request->getPost('golongan') != '') {
			$this->builder->where('IDGOLONGAN', $this->request->getPost('golongan'));
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: Laporan Penjualan Barang */
	/* s: Laporan Penjualan Kronis */
	private function _dt_query_laporan_penjualankronis($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select([
			'd.IDXDAFTAR',
			'd.TGLREG',
			'd.NOMR',
			'p.NAMA AS PASIEN',
			'po.NAMA AS UNIT_ASAL',
			'd.NO_SEP AS NO_JAMINAN',
			'bo.NOTRX_PENJUALAN AS NO_NOTA',
			'o.ID AS IDOBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD AS OBAT',
			'so.SATUAN',
			'bod.JUMLAH',
			'bod.JUMLAH_INACBG',
			'bod.JUMLAH_APOL',
			'bod.TOTAL',
			'bod.TOTAL_INACBG',
			'bod.TOTAL_APOL',
		], false)
			->join('esirs_rshasta.t_pendaftaran d', 'd.IDXDAFTAR = bo.IDXDAFTAR')
			->join('esirs_rshasta.m_pasien p', 'p.ID = bo.IDXPASIEN')
			->join('esirs_rshasta.m_poly po', 'po.ID = d.KDPOLY')
			->join('t_billing_obat_detail bod', 'bod.ID_BILLING_OBAT = bo.ID')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN')
			->join('esirs_rshasta.m_carabayar cb', 'cb.ID = d.IDCARABAYAR', 'left')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->where('bo.JENIS_RAWAT', '3')
			->where('bo.ISOBAT', '1')
			->where('bo.TOTAL_INACBG >', '0')
			->where('bo.TOTAL_APOL >', '0')
			->where('cb.JKN', '1')
			->where('bod.KRONIS', '1');
		//add filter
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		if ($tgldari != '' && $tglsampai != '') {
			$this->dt->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($tgldari, 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($tglsampai, 1) . "'");
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_laporan_penjualankronis($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_laporan_penjualankronis($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_laporan_penjualankronis($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_laporan_penjualankronis($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_laporan_penjualankronis($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select([
			'd.IDXDAFTAR',
			'd.TGLREG',
			'd.NOMR',
			'p.NAMA AS PASIEN',
			'po.NAMA AS UNIT_ASAL',
			'd.NO_SEP AS NO_JAMINAN',
			'bo.NOTRX_PENJUALAN AS NO_NOTA',
			'o.ID AS IDOBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD AS OBAT',
			'so.SATUAN',
			'bod.JUMLAH',
			'bod.JUMLAH_INACBG',
			'bod.JUMLAH_APOL',
			'bod.TOTAL',
			'bod.TOTAL_INACBG',
			'bod.TOTAL_APOL',
		], false)
			->join('esirs_rshasta.t_pendaftaran d', 'd.IDXDAFTAR = bo.IDXDAFTAR')
			->join('esirs_rshasta.m_pasien p', 'p.ID = bo.IDXPASIEN')
			->join('esirs_rshasta.m_poly po', 'po.ID = d.KDPOLY')
			->join('t_billing_obat_detail bod', 'bod.ID_BILLING_OBAT = bo.ID')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN')
			->join('esirs_rshasta.m_carabayar cb', 'cb.ID = d.IDCARABAYAR', 'left')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->where('bo.JENIS_RAWAT', '3')
			->where('bo.ISOBAT', '1')
			->where('bo.TOTAL_INACBG >', '0')
			->where('bo.TOTAL_APOL >', '0')
			->where('cb.JKN', '1')
			->where('bod.KRONIS', '1');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: Laporan Penjualan Kronis */
	/* s: Laporan Penjualan Klaim Rawat Jalan */
	private function _dt_query_laporan_penjualanklaimrajal($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select([
			'd.IDXDAFTAR',
			'd.TGLREG',
			'd.NOMR',
			'p.NAMA AS PASIEN',
			'po.NAMA AS UNIT_ASAL',
			'd.NO_SEP AS NO_JAMINAN',
			'bo.NOTRX_PENJUALAN AS NO_NOTA',
			'o.ID AS IDOBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD AS OBAT',
			'so.SATUAN',
			'bod.JUMLAH',
			'bod.JUMLAH_INACBG',
			'bod.JUMLAH_APOL',
			'bod.TOTAL',
			'bod.TOTAL_INACBG',
			'bod.TOTAL_APOL',
		], false)
			->join('esirs_rshasta.t_pendaftaran d', 'd.IDXDAFTAR = bo.IDXDAFTAR')
			->join('esirs_rshasta.m_pasien p', 'p.ID = bo.IDXPASIEN')
			->join('esirs_rshasta.m_poly po', 'po.ID = d.KDPOLY')
			->join('t_billing_obat_detail bod', 'bod.ID_BILLING_OBAT = bo.ID')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN')
			->join('esirs_rshasta.m_carabayar cb', 'cb.ID = d.IDCARABAYAR', 'left')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->where('bo.JENIS_RAWAT', '3')
			->where('bo.ISOBAT', '1')
			->where('bo.TOTAL_INACBG >', '0')
			->where('bo.TOTAL_APOL >', '0')
			->where('cb.JKN', '1')
			->where('d.NO_SEP IS NOT NULL');
		//add filter
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		if ($tgldari != '' && $tglsampai != '') {
			$this->dt->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($tgldari, 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($tglsampai, 1) . "'");
		}
		$selklaim = $this->request->getPost('selklaim') ?? $this->request->getPost('klaim');
		if ($selklaim == 'inacbg') {
			$this->dt->where('bod.JUMLAH_INACBG IS NOT NULL');
			$this->dt->where('bod.JUMLAH_INACBG !=', 0);
		} else if ($selklaim == 'apol') {
			$this->dt->where('bod.JUMLAH_APOL IS NOT NULL');
			$this->dt->where('bod.JUMLAH_APOL !=', 0);
		}

		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}

	public function get_dt_laporan_penjualanklaimrajal($tbl, $column_search, $column_order, $order, $addwhere = '')
	{
		$this->_dt_query_laporan_penjualanklaimrajal($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_laporan_penjualanklaimrajal($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_laporan_penjualanklaimrajal($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_laporan_penjualanklaimrajal($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select([
			'd.IDXDAFTAR',
			'd.TGLREG',
			'd.NOMR',
			'p.NAMA AS PASIEN',
			'po.NAMA AS UNIT_ASAL',
			'd.NO_SEP AS NO_JAMINAN',
			'bo.NOTRX_PENJUALAN AS NO_NOTA',
			'o.ID AS IDOBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD AS OBAT',
			'so.SATUAN',
			'bod.JUMLAH',
			'bod.JUMLAH_INACBG',
			'bod.JUMLAH_APOL',
			'bod.TOTAL',
			'bod.TOTAL_INACBG',
			'bod.TOTAL_APOL',
		], false)
			->join('esirs_rshasta.t_pendaftaran d', 'd.IDXDAFTAR = bo.IDXDAFTAR')
			->join('esirs_rshasta.m_pasien p', 'p.ID = bo.IDXPASIEN')
			->join('esirs_rshasta.m_poly po', 'po.ID = d.KDPOLY')
			->join('t_billing_obat_detail bod', 'bod.ID_BILLING_OBAT = bo.ID')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN')
			->join('esirs_rshasta.m_carabayar cb', 'cb.ID = d.IDCARABAYAR', 'left')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->where('bo.JENIS_RAWAT', '3')
			->where('bo.ISOBAT', '1')
			->where('bo.TOTAL_INACBG >', '0')
			->where('bo.TOTAL_APOL >', '0')
			->where('cb.JKN', '1')
			->where('d.NO_SEP IS NOT NULL');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		$selklaim = $this->request->getPost('selklaim') ?? $this->request->getPost('klaim');
		if ($selklaim == 'inacbg') {
			$this->builder->where('bod.JUMLAH_INACBG IS NOT NULL');
			$this->builder->where('bod.JUMLAH_INACBG !=', 0);
		} else if ($selklaim == 'apol') {
			$this->builder->where('bod.JUMLAH_APOL IS NOT NULL');
			$this->builder->where('bod.JUMLAH_APOL !=', 0);
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: Laporan Penjualan Klaim Rawat Jalan */
	/* s: Laporan Penjualan Narkotika & Psikotropika */
	private function _dt_query_laporan_penjualannarkotika($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select([
			'go.ID AS IDGOLONGAN',
			'go.NAMA_GOLONGAN AS GOLONGAN',
			'o.ID AS IDOBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD AS OBAT',
			'd.IDXDAFTAR',
			'd.TGLREG',
			'd.NOMR',
			'p.ID AS IDPASIEN',
			'p.NAMA AS PASIEN',
			'p.ALAMAT',
			'dt.ID AS IDDPJP',
			'dt.fullname AS DPJP',
			'SUM(bod.JUMLAH) AS JUMLAH',
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_golongan_obat go', 'go.ID = o.IDGOLONGAN')
			->join('esirs_rshasta.t_pendaftaran d', 'd.IDXDAFTAR = bo.IDXDAFTAR')
			->join('esirs_rshasta.m_pasien p', 'p.ID = bo.IDXPASIEN')
			->join('esirs_rshasta.v_alldokter dt', 'dt.ID = d.KDDOKTER')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->whereIn('go.ID', [1, 2])
			->groupBy([
				'go.ID',
				'go.NAMA_GOLONGAN',
				'o.ID',
				'o.KODE_OBAT',
				'o.BARANG_PROD',
				'd.IDXDAFTAR',
				'd.TGLREG',
				'd.NOMR',
				'p.ID',
				'p.NAMA',
				'p.ALAMAT',
				'dt.ID',
				'dt.fullname',
			]);
		//add filter
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		if ($tgldari != '' && $tglsampai != '') {
			$this->dt->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($tgldari, 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($tglsampai, 1) . "'");
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_laporan_penjualannarkotika($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_laporan_penjualannarkotika($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_laporan_penjualannarkotika($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_laporan_penjualannarkotika($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_laporan_penjualannarkotika($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select([
			'go.ID AS IDGOLONGAN',
			'go.NAMA_GOLONGAN AS GOLONGAN',
			'o.ID AS IDOBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD AS OBAT',
			'd.IDXDAFTAR',
			'd.TGLREG',
			'd.NOMR',
			'p.ID AS IDPASIEN',
			'p.NAMA AS PASIEN',
			'p.ALAMAT',
			'dt.ID AS IDDPJP',
			'dt.fullname AS DPJP',
			'SUM(bod.JUMLAH) AS JUMLAH',
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_golongan_obat go', 'go.ID = o.IDGOLONGAN')
			->join('esirs_rshasta.t_pendaftaran d', 'd.IDXDAFTAR = bo.IDXDAFTAR')
			->join('esirs_rshasta.m_pasien p', 'p.ID = bo.IDXPASIEN')
			->join('esirs_rshasta.v_alldokter dt', 'dt.ID = d.KDDOKTER')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->whereIn('go.ID', [1, 2])
			->groupBy([
				'go.ID',
				'go.NAMA_GOLONGAN',
				'o.ID',
				'o.KODE_OBAT',
				'o.BARANG_PROD',
				'd.IDXDAFTAR',
				'd.TGLREG',
				'd.NOMR',
				'p.ID',
				'p.NAMA',
				'p.ALAMAT',
				'dt.ID',
				'dt.fullname',
			]);
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: Laporan Penjualan Narkotika & Psikotropika */
	/* s: Laporan Penjualan DPJP */
	private function _dt_query_laporan_penjualandpjp($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select([
			'COALESCE(d.ID, 0) AS IDDPJP',
			'COALESCE(d.fullname, \'Penjualan Bebas / Tanpa DPJP\') AS DPJP',
			'o.ID AS IDOBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD AS OBAT',
			'so.ID AS IDSATUAN',
			'so.SATUAN',
			'SUM(bod.JUMLAH) AS JUMLAH',
			'SUM(bod.TOTAL) AS TOTAL',
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN', 'left')
			->join('esirs_rshasta.v_alldokter d', 'd.ID = bo.KODE_DOKTER', 'left')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->groupBy([
				'COALESCE(d.ID, 0)',
				'COALESCE(d.fullname, \'Penjualan Bebas / Tanpa DPJP\')',
				'o.ID',
				'o.KODE_OBAT',
				'o.BARANG_PROD',
				'so.ID',
				'so.SATUAN',
			]);
		//add filter
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		if ($tgldari != '' && $tglsampai != '') {
			$this->dt->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($tgldari, 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($tglsampai, 1) . "'");
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_laporan_penjualandpjp($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_laporan_penjualandpjp($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_laporan_penjualandpjp($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_laporan_penjualandpjp($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_laporan_penjualandpjp($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select([
			'COALESCE(d.ID, 0) AS IDDPJP',
			'COALESCE(d.fullname, \'Penjualan Bebas / Tanpa DPJP\') AS DPJP',
			'o.ID AS IDOBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD AS OBAT',
			'so.ID AS IDSATUAN',
			'so.SATUAN',
			'SUM(bod.JUMLAH) AS JUMLAH',
			'SUM(bod.TOTAL) AS TOTAL',
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN', 'left')
			->join('esirs_rshasta.v_alldokter d', 'd.ID = bo.KODE_DOKTER', 'left')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->groupBy([
				'COALESCE(d.ID, 0)',
				'COALESCE(d.fullname, \'Penjualan Bebas / Tanpa DPJP\')',
				'o.ID',
				'o.KODE_OBAT',
				'o.BARANG_PROD',
				'so.ID',
				'so.SATUAN',
			]);
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: Laporan Penjualan DPJP */
	/* s: Laporan Penjualan Cara Bayar */
	private function _dt_query_laporan_penjualanbayar($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select([
			'COALESCE(b.ID, 0) AS IDBAYAR',
			'COALESCE(b.NAMA, \'Umum / Direct\') AS BAYAR',
			'o.ID AS IDOBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD AS OBAT',
			'so.ID AS IDSATUAN',
			'so.SATUAN',
			'SUM(bod.JUMLAH) AS JUMLAH',
			'SUM(bod.TOTAL) AS TOTAL',
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN', 'left')
			->join('esirs_rshasta.t_pendaftaran d', 'd.IDXDAFTAR = bo.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_carabayar b', 'b.ID = d.IDCARABAYAR', 'left')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->groupBy([
				'COALESCE(b.ID, 0)',
				'COALESCE(b.NAMA, \'Umum / Direct\')',
				'o.ID',
				'o.KODE_OBAT',
				'o.BARANG_PROD',
				'so.ID',
				'so.SATUAN',
			]);
		//add filter
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		if ($tgldari != '' && $tglsampai != '') {
			$this->dt->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($tgldari, 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($tglsampai, 1) . "'");
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_laporan_penjualanbayar($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_laporan_penjualanbayar($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_laporan_penjualanbayar($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_laporan_penjualanbayar($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_laporan_penjualanbayar($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select([
			'COALESCE(b.ID, 0) AS IDBAYAR',
			'COALESCE(b.NAMA, \'Umum / Direct\') AS BAYAR',
			'o.ID AS IDOBAT',
			'o.KODE_OBAT',
			'o.BARANG_PROD AS OBAT',
			'so.ID AS IDSATUAN',
			'so.SATUAN',
			'SUM(bod.JUMLAH) AS JUMLAH',
			'SUM(bod.TOTAL) AS TOTAL',
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN', 'left')
			->join('esirs_rshasta.t_pendaftaran d', 'd.IDXDAFTAR = bo.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_carabayar b', 'b.ID = d.IDCARABAYAR', 'left')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->groupBy([
				'COALESCE(b.ID, 0)',
				'COALESCE(b.NAMA, \'Umum / Direct\')',
				'o.ID',
				'o.KODE_OBAT',
				'o.BARANG_PROD',
				'so.ID',
				'so.SATUAN',
			]);
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: Laporan Penjualan Cara Bayar */
	/* s: Laporan Penjualan Rajal */
	private function _dt_query_laporan_penjualanrajal($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select([
			'd.ID AS IDDEPO',
			'd.NAMA AS DEPO',
			'p.ID AS IDPOLI',
			'p.NAMA AS POLI',
			'SUM(bod.JUMLAH) AS JUMLAH',
			'SUM(bod.TOTAL) AS TOTAL',
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('f_depo d', 'd.ID = bo.IDDEPO')
			->join('esirs_rshasta.t_pendaftaran pd', 'pd.IDXDAFTAR = bo.IDXDAFTAR')
			->join('esirs_rshasta.m_poly p', 'p.ID = pd.KDPOLY')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->where('p.JENISPOLY', '3')
			->where('d.ID', '2')
			->groupBy([
				'd.ID',
				'd.NAMA',
				'p.ID',
				'p.NAMA',
			]);
		//add filter
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		if ($tgldari != '' && $tglsampai != '') {
			$this->dt->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($tgldari, 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($tglsampai, 1) . "'");
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_laporan_penjualanrajal($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_laporan_penjualanrajal($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_laporan_penjualanrajal($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_laporan_penjualanrajal($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_laporan_penjualanrajal($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select([
			'd.ID AS IDDEPO',
			'd.NAMA AS DEPO',
			'p.ID AS IDPOLI',
			'p.NAMA AS POLI',
			'SUM(bod.JUMLAH) AS JUMLAH',
			'SUM(bod.TOTAL) AS TOTAL',
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('f_depo d', 'd.ID = bo.IDDEPO')
			->join('esirs_rshasta.t_pendaftaran pd', 'pd.IDXDAFTAR = bo.IDXDAFTAR')
			->join('esirs_rshasta.m_poly p', 'p.ID = pd.KDPOLY')
			->whereIn('bo.STATUS', ['final', 'ambil'])
			->where('p.JENISPOLY', '3')
			->where('d.ID', '2')
			->groupBy([
				'd.ID',
				'd.NAMA',
				'p.ID',
				'p.NAMA',
			]);
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: Laporan Penjualan Rajal */
	/* s: Laporan Penjualan Ranap */
	private function _dt_query_laporan_penjualanranap($column_search, $column_order, $order)
	{
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		$binds     = [];

		$tglWhere = '';
		if ($tgldari != '' && $tglsampai != '') {
			$tglWhere  = " AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= ?";
			$tglWhere .= " AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= ?";
		}

		$sql1  = "SELECT
					d.ID AS IDDEPO, d.NAMA AS DEPO,
					r.ID AS IDRUANG, r.NAMA AS RUANG,
					SUM(bod.JUMLAH) AS JUMLAH,
					SUM(bod.TOTAL) AS TOTAL
				FROM t_billing_obat_detail bod
				JOIN t_billing_obat bo ON bo.ID = bod.ID_BILLING_OBAT
				JOIN f_depo d ON d.ID = bo.IDDEPO
				JOIN esirs_rshasta.t_admission a ON a.IDXDAFTAR = bo.IDXDAFTAR
				JOIN esirs_rshasta.m_ruang r ON r.ID = a.IDRUANG
				WHERE bo.STATUS IN ('final','ambil')
					AND d.ID = '2'
					AND r.ID != '10'
				{$tglWhere}
				GROUP BY d.ID, d.NAMA, r.ID, r.NAMA";

		if ($tglWhere) {
			$binds[] = date_saveto_db($tgldari, 1);
			$binds[] = date_saveto_db($tglsampai, 1);
		}

		$sql2  = "SELECT
					d.ID AS IDDEPO, d.NAMA AS DEPO,
					r.ID AS IDRUANG, r.NAMA AS RUANG,
					SUM(bod.JUMLAH) AS JUMLAH,
					SUM(bod.TOTAL) AS TOTAL
				FROM t_billing_obat_detail bod
				JOIN t_billing_obat bo ON bo.ID = bod.ID_BILLING_OBAT
				JOIN f_depo d ON d.ID = bo.IDDEPO
				JOIN esirs_rshasta.t_operasi o ON o.IDXDAFTAR = bo.IDXDAFTAR
				JOIN esirs_rshasta.m_ruang r ON r.ID = o.IDKAMAR_OK
				WHERE bo.STATUS IN ('final','ambil')
					AND d.ID = '8'
				{$tglWhere}
				GROUP BY d.ID, d.NAMA, r.ID, r.NAMA";

		if ($tglWhere) {
			$binds[] = date_saveto_db($tgldari, 1);
			$binds[] = date_saveto_db($tglsampai, 1);
		}

		$searchValue = $this->request->getPost('search')['value'] ?? '';
		$havingWhere = '';
		if (!empty($searchValue)) {
			$likeClauses = [];
			foreach ($column_search as $item) {
				$likeClauses[] = "{$item} LIKE ?";
				$binds[]       = '%' . $searchValue . '%';
			}
			$havingWhere = ' WHERE (' . implode(' OR ', $likeClauses) . ')';
		}

		$orderSql = '';
		$postOrder = $this->request->getPost('order');
		if ($postOrder) {
			$colIndex  = $postOrder[0]['column'];
			$colDir    = strtoupper($postOrder[0]['dir']) === 'DESC' ? 'DESC' : 'ASC';
			$colName   = $column_order[$colIndex] ?? 'IDDEPO';
			$orderSql  = " ORDER BY {$colName} {$colDir}";
		} elseif (isset($order)) {
			$colName  = key($order);
			$colDir   = strtoupper($order[$colName]) === 'DESC' ? 'DESC' : 'ASC';
			$orderSql = " ORDER BY {$colName} {$colDir}";
		}

		$this->dt_sql   = "SELECT * FROM ({$sql1} UNION {$sql2}) AS resep {$havingWhere} {$orderSql}";
		$this->dt_binds = $binds;
	}
	public function get_dt_laporan_penjualanranap($column_search, $column_order, $order)
	{
		$this->_dt_query_laporan_penjualanranap($column_search, $column_order, $order);
		$sql    = $this->dt_sql;
		$binds  = $this->dt_binds;
		$length = $this->request->getPost('length');
		$start  = $this->request->getPost('start');
		if ($length != -1) {
			$sql    .= " LIMIT ? OFFSET ?";
			$binds[] = (int) $length;
			$binds[] = (int) $start;
		}
		return $this->dbfarmasi->query($sql, $binds)->getResult();
	}
	public function count_filtered_laporan_penjualanranap($column_search, $column_order, $order)
	{
		$this->_dt_query_laporan_penjualanranap($column_search, $column_order, $order);
		$sql    = "SELECT COUNT(*) AS cnt FROM ({$this->dt_sql}) AS counted";
		$result = $this->dbfarmasi->query($sql, $this->dt_binds)->getRow();
		return $result->cnt ?? 0;
	}
	public function count_all_laporan_penjualanranap()
	{
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		$binds     = [];

		$tglWhere = '';
		if ($tgldari != '' && $tglsampai != '') {
			$tglWhere  = " AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= ?";
			$tglWhere .= " AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= ?";
			$binds[]   = date_saveto_db($tgldari, 1);
			$binds[]   = date_saveto_db($tglsampai, 1);
			$binds[]   = date_saveto_db($tgldari, 1);
			$binds[]   = date_saveto_db($tglsampai, 1);
		}

		$sql = "SELECT COUNT(*) AS cnt FROM (
            SELECT 1
            FROM t_billing_obat_detail bod
            JOIN t_billing_obat bo ON bo.ID = bod.ID_BILLING_OBAT
            JOIN f_depo d ON d.ID = bo.IDDEPO
            JOIN esirs_rshasta.t_admission a ON a.IDXDAFTAR = bo.IDXDAFTAR
            JOIN esirs_rshasta.m_ruang r ON r.ID = a.IDRUANG
            WHERE bo.STATUS IN ('final','ambil') AND d.ID = '2' AND r.ID != '10' {$tglWhere}
            GROUP BY d.ID, d.NAMA, r.ID, r.NAMA
            UNION
            SELECT 1
            FROM t_billing_obat_detail bod
            JOIN t_billing_obat bo ON bo.ID = bod.ID_BILLING_OBAT
            JOIN f_depo d ON d.ID = bo.IDDEPO
            JOIN esirs_rshasta.t_operasi o ON o.IDXDAFTAR = bo.IDXDAFTAR
            JOIN esirs_rshasta.m_ruang r ON r.ID = o.IDKAMAR_OK
            WHERE bo.STATUS IN ('final','ambil') AND d.ID = '8' {$tglWhere}
            GROUP BY d.ID, d.NAMA, r.ID, r.NAMA
        ) AS total";

		$result = $this->dbfarmasi->query($sql, $binds)->getRow();
		return $result->cnt ?? 0;
	}
	/* e: Laporan Penjualan Ranap */
	/* s: Laporan Kunjungan Resep */
	private function _dt_query_laporan_kunjunganresep($column_search, $column_order, $order)
	{
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		$binds     = [];

		$tglWhere = '';
		if ($tgldari != '' && $tglsampai != '') {
			$tglWhere  = " AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= ?";
			$tglWhere .= " AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= ?";
			$binds[]   = date_saveto_db($tgldari, 1);
			$binds[]   = date_saveto_db($tglsampai, 1);
		}

		$baseSql = "SELECT
				DATE_FORMAT(bo.TGL_PENJUALAN, '%Y-%m-01') AS BULAN_SORT,
				CONCAT(
					CASE MONTH(bo.TGL_PENJUALAN)
						WHEN 1 THEN 'Januari'
						WHEN 2 THEN 'Februari'
						WHEN 3 THEN 'Maret'
						WHEN 4 THEN 'April'
						WHEN 5 THEN 'Mei'
						WHEN 6 THEN 'Juni'
						WHEN 7 THEN 'Juli'
						WHEN 8 THEN 'Agustus'
						WHEN 9 THEN 'September'
						WHEN 10 THEN 'Oktober'
						WHEN 11 THEN 'November'
						WHEN 12 THEN 'Desember'
					END,
					' ',
					YEAR(bo.TGL_PENJUALAN)
				) AS BULAN,
				SUM(CASE WHEN COALESCE(CASE WHEN bo.JENIS_RAWAT = '4' THEN cb_ranap.JKN ELSE cb_rajal.JKN END, '') = '0' THEN 1 ELSE 0 END) AS UMUM,
				SUM(CASE WHEN COALESCE(CASE WHEN bo.JENIS_RAWAT = '4' THEN cb_ranap.JKN ELSE cb_rajal.JKN END, '') = '1' THEN 1 ELSE 0 END) AS JKN,
				SUM(CASE WHEN bo.JENIS_RAWAT = '4' THEN 1 ELSE 0 END) AS RANAP,
				SUM(CASE WHEN bo.JENIS_RAWAT IN ('2', '3') THEN 1 ELSE 0 END) AS RAJAL,
				COUNT(bo.ID) AS TOTAL
			FROM t_billing_obat bo
			LEFT JOIN esirs_rshasta.t_pendaftaran pd ON pd.IDXDAFTAR = bo.IDXDAFTAR
			LEFT JOIN esirs_rshasta.m_carabayar cb_rajal ON cb_rajal.ID = pd.IDCARABAYAR
			LEFT JOIN esirs_rshasta.t_admission adm ON adm.IDXDAFTAR = bo.IDXDAFTAR
			LEFT JOIN esirs_rshasta.m_carabayar cb_ranap ON cb_ranap.ID = adm.KDCARABAYAR
			WHERE bo.STATUS IN ('final', 'ambil')
				AND bo.ISOBAT = '1'
				AND bo.TGL_PENJUALAN IS NOT NULL
				{$tglWhere}
			GROUP BY DATE_FORMAT(bo.TGL_PENJUALAN, '%Y-%m-01'), YEAR(bo.TGL_PENJUALAN), MONTH(bo.TGL_PENJUALAN)";

		$searchValue = $this->request->getPost('search')['value'] ?? '';
		$havingWhere = '';
		if (!empty($searchValue)) {
			$likeClauses = [];
			foreach ($column_search as $item) {
				$likeClauses[] = "{$item} LIKE ?";
				$binds[]       = '%' . $searchValue . '%';
			}
			$havingWhere = ' WHERE (' . implode(' OR ', $likeClauses) . ')';
		}

		$orderSql = '';
		$postOrder = $this->request->getPost('order');
		if ($postOrder) {
			$colIndex = $postOrder[0]['column'];
			$colDir   = strtoupper($postOrder[0]['dir']) === 'DESC' ? 'DESC' : 'ASC';
			$colName  = $column_order[$colIndex] ?? 'BULAN_SORT';
			$orderSql = " ORDER BY {$colName} {$colDir}";
		} elseif (isset($order)) {
			$colName  = key($order);
			$colDir   = strtoupper($order[$colName]) === 'DESC' ? 'DESC' : 'ASC';
			$orderSql = " ORDER BY {$colName} {$colDir}";
		}

		$this->dt_sql   = "SELECT * FROM ({$baseSql}) AS resep {$havingWhere} {$orderSql}";
		$this->dt_binds = $binds;
	}
	public function get_dt_laporan_kunjunganresep($column_search, $column_order, $order)
	{
		$this->_dt_query_laporan_kunjunganresep($column_search, $column_order, $order);
		$sql    = $this->dt_sql;
		$binds  = $this->dt_binds;
		$length = $this->request->getPost('length');
		$start  = $this->request->getPost('start');
		if ($length != -1) {
			$sql     .= " LIMIT ? OFFSET ?";
			$binds[]  = (int) $length;
			$binds[]  = (int) $start;
		}
		return $this->dbfarmasi->query($sql, $binds)->getResult();
	}
	public function count_filtered_laporan_kunjunganresep($column_search, $column_order, $order)
	{
		$this->_dt_query_laporan_kunjunganresep($column_search, $column_order, $order);
		$sql    = "SELECT COUNT(*) AS cnt FROM ({$this->dt_sql}) AS counted";
		$result = $this->dbfarmasi->query($sql, $this->dt_binds)->getRow();
		return $result->cnt ?? 0;
	}
	public function count_all_laporan_kunjunganresep()
	{
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		$binds     = [];

		$tglWhere = '';
		if ($tgldari != '' && $tglsampai != '') {
			$tglWhere  = " AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= ?";
			$tglWhere .= " AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= ?";
			$binds[]   = date_saveto_db($tgldari, 1);
			$binds[]   = date_saveto_db($tglsampai, 1);
		}

		$sql = "SELECT COUNT(*) AS cnt FROM (
			SELECT 1
			FROM t_billing_obat bo
			WHERE bo.STATUS IN ('final', 'ambil')
				AND bo.ISOBAT = '1'
				AND bo.TGL_PENJUALAN IS NOT NULL
				{$tglWhere}
			GROUP BY DATE_FORMAT(bo.TGL_PENJUALAN, '%Y-%m-01')
		) AS total";

		$result = $this->dbfarmasi->query($sql, $binds)->getRow();
		return $result->cnt ?? 0;
	}
	/* e: Laporan Kunjungan Resep */
	/* s: Laporan Penerimaan Barang */
	private function _dt_query_laporan_penerimaanbarang($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select([
			'pb.KODE',
			'pb.NO_FAKTUR',
			'pb.TGL_TERIMA',
			'pb.IDSUPPLIER',
			's.NAMA AS NAMASUPPLIER',
			'so.SATUAN',
			'o.KODE_OBAT',
			'pbd.*',
			'(pbd.SUB_TOTAL + (pbd.SUB_TOTAL * pbd.PPN / 100)) AS TOTAL',
		], false)
			->join('t_penerimaan_barang pb', 'pb.ID = pbd.ID_TERIMA')
			->join('f_supplier s', 's.ID = pb.IDSUPPLIER')
			->join('f_obat o', 'o.ID = pbd.ID_BARANG')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN');
		//add filter
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		if ($tgldari != '' && $tglsampai != '') {
			$this->dt->where("DATE_FORMAT(pb.TGL_TERIMA,'%Y-%m-%d') >= '" . date_saveto_db($tgldari, 1) . "' AND DATE_FORMAT(pb.TGL_TERIMA,'%Y-%m-%d') <= '" . date_saveto_db($tglsampai, 1) . "'");
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_laporan_penerimaanbarang($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_laporan_penerimaanbarang($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_laporan_penerimaanbarang($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_laporan_penerimaanbarang($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_laporan_penerimaanbarang($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select([
			'pb.KODE',
			'pb.NO_FAKTUR',
			'pb.TGL_TERIMA',
			'pb.IDSUPPLIER',
			's.NAMA AS NAMASUPPLIER',
			'so.SATUAN',
			'o.KODE_OBAT',
			'pbd.*',
			'(pbd.SUB_TOTAL + (pbd.SUB_TOTAL * pbd.PPN / 100)) AS TOTAL',
		], false)
			->join('t_penerimaan_barang pb', 'pb.ID = pbd.ID_TERIMA')
			->join('f_supplier s', 's.ID = pb.IDSUPPLIER')
			->join('f_obat o', 'o.ID = pbd.ID_BARANG')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(pb.TGL_TERIMA,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) . "' AND DATE_FORMAT(pb.TGL_TERIMA,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: Laporan Penerimaan Barang */
	/* s: Laporan Stok Opname */
	private function _dt_query_laporan_stokopname($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select([
			'o.KODE_OBAT',
			'opd.NAMA_OBAT',
			'so.SATUAN',
			'opd.HPP',
			'opd.EXPIRED_DATE',
			'od.BATCH_FAKTUR',
			'opd.STOK_SISTEM',
			'opd.STOK_AKTUAL',
			'opd.SELISIH',
			'opd.SUB_TOTAL_AKTUAL',
			'opd.SUB_TOTAL_SELISIH'
		], false)
			->join('t_opname op', 'op.ID = opd.ID_OPNAME')
			->join('f_obat_detail od', 'od.ID = opd.KODE_BATCH')
			->join('f_obat o', 'o.ID = opd.ID_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN');
		//add filter
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		if ($tgldari != '' && $tglsampai != '') {
			$this->dt->where("DATE_FORMAT(op.TANGGAL_OPNAME,'%Y-%m-%d') >= '" . date_saveto_db($tgldari, 1) .
				"' AND DATE_FORMAT(op.TANGGAL_OPNAME,'%Y-%m-%d') <= '" . date_saveto_db($tglsampai, 1) . "'");
		}
		$depo = $this->request->getPost('depo');
		if ($depo != '') {
			$this->dt->where('op.IDDEPO', $depo);
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_laporan_stokopname($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_laporan_stokopname($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_laporan_stokopname($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_laporan_stokopname($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_laporan_stokopname($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select([
			'o.KODE_OBAT',
			'opd.NAMA_OBAT',
			'so.SATUAN',
			'opd.HPP',
			'opd.EXPIRED_DATE',
			'od.BATCH_FAKTUR',
			'opd.STOK_SISTEM',
			'opd.STOK_AKTUAL',
			'opd.SELISIH',
			'opd.SUB_TOTAL_AKTUAL',
			'opd.SUB_TOTAL_SELISIH'
		], false)
			->join('t_opname op', 'op.ID = opd.ID_OPNAME')
			->join('f_obat_detail od', 'od.ID = opd.KODE_BATCH')
			->join('f_obat o', 'o.ID = opd.ID_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN');
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(op.TANGGAL_OPNAME,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) .
				"' AND DATE_FORMAT(op.TANGGAL_OPNAME,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		$depo = $this->request->getPost('depo');
		if ($depo != '') {
			$this->dt->where('op.IDDEPO', $depo);
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: Laporan Stok Opname */
	/* s: Laporan Kartu Stok */
	private function _laporan_kartustok_filter_sql()
	{
		$where = ["o.STATUSID = 1"];
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		$depo      = $this->request->getPost('depo');
		$obat      = $this->request->getPost('obat');
		$search    = $this->request->getPost('search')['value'] ?? '';

		if ($tgldari != '' && $tglsampai != '') {
			$where[] = "DATE(ms.TANGGAL) >= " . $this->dbfarmasi->escape(date_saveto_db($tgldari, 1));
			$where[] = "DATE(ms.TANGGAL) <= " . $this->dbfarmasi->escape(date_saveto_db($tglsampai, 1));
		}
		if ($depo != '') {
			$where[] = "ms.IDDEPO = " . $this->dbfarmasi->escape($depo);
		}
		if ($obat != '') {
			$where[] = "msd.ID_BARANG = " . $this->dbfarmasi->escape($obat);
		}
		if ($search != '') {
			$like = $this->dbfarmasi->escape('%' . $this->dbfarmasi->escapeLikeString($search) . '%');
			$where[] = "(ms.KODE_RELASI LIKE {$like} OR o.KODE_OBAT LIKE {$like} OR msd.NAMA_BARANG LIKE {$like} OR sm.NAMA LIKE {$like} OR od.BATCH_FAKTUR LIKE {$like})";
		}

		return implode(' AND ', $where);
	}
	private function _laporan_kartustok_mutasi_sql()
	{
		$where = $this->_laporan_kartustok_filter_sql();
		return "
			SELECT
				1 AS SORT_ROW,
				msd.ID,
				'MUTASI' AS JENIS_ROW,
				ms.TANGGAL,
				ms.CREATED_AT,
				ms.KODE_RELASI,
				da.NAMA AS DEPO_ASAL,
				dt.NAMA AS DEPO_TUJUAN,
				o.KODE_OBAT,
				msd.NAMA_BARANG,
				so.SATUAN,
				od.BATCH_FAKTUR,
				msd.EXPIRED_DATE,
				sm.NAMA AS MUTASI,
				COALESCE(msd.QTY_MASUK, 0) AS QTY_MASUK,
				COALESCE(msd.QTY_KELUAR, 0) AS QTY_KELUAR,
				msd.SALDO_DEPO
			FROM t_mutasi_stok_detail msd
			JOIN t_mutasi_stok ms ON ms.ID = msd.ID_MUTASI
			JOIN f_obat o ON o.ID = msd.ID_BARANG
			LEFT JOIN f_obat_detail od ON od.ID = msd.KODE_BATCH
			LEFT JOIN f_satuan_obat so ON so.ID = o.SATUAN
			LEFT JOIN f_depo da ON da.ID = ms.DEPO_ASAL
			LEFT JOIN f_depo dt ON dt.ID = ms.DEPO_TUJUAN
			LEFT JOIN f_status_mutasi sm ON sm.ID = msd.STATUS_MUTASI
			WHERE {$where}
		";
	}
	private function _laporan_kartustok_saldo_awal_sql()
	{
		$tgldari = $this->request->getPost('tgldari');
		$depo    = $this->request->getPost('depo');
		$obat    = $this->request->getPost('obat');
		$search  = $this->request->getPost('search')['value'] ?? '';

		if ($tgldari == '' || $depo == '' || $obat == '' || $search != '') {
			return "
				SELECT
					0 AS SORT_ROW,
					0 AS ID,
					'SALDO AWAL' AS JENIS_ROW,
					NULL AS TANGGAL,
					NULL AS CREATED_AT,
					NULL AS KODE_RELASI,
					NULL AS DEPO_ASAL,
					NULL AS DEPO_TUJUAN,
					NULL AS KODE_OBAT,
					NULL AS NAMA_BARANG,
					NULL AS SATUAN,
					NULL AS BATCH_FAKTUR,
					NULL AS EXPIRED_DATE,
					'SALDO AWAL' AS MUTASI,
					0 AS QTY_MASUK,
					0 AS QTY_KELUAR,
					0 AS SALDO_DEPO
				FROM f_obat
				WHERE 1 = 0
			";
		}

		$tanggal = $this->dbfarmasi->escape(date_saveto_db($tgldari, 1));
		$idDepo = $this->dbfarmasi->escape($depo);
		$idObat = $this->dbfarmasi->escape($obat);

		return "
			SELECT
				0 AS SORT_ROW,
				0 AS ID,
				'SALDO AWAL' AS JENIS_ROW,
				NULL AS TANGGAL,
				NULL AS CREATED_AT,
				NULL AS KODE_RELASI,
				NULL AS DEPO_ASAL,
				NULL AS DEPO_TUJUAN,
				o.KODE_OBAT,
				o.BARANG_PROD AS NAMA_BARANG,
				so.SATUAN,
				NULL AS BATCH_FAKTUR,
				NULL AS EXPIRED_DATE,
				'SALDO AWAL' AS MUTASI,
				0 AS QTY_MASUK,
				0 AS QTY_KELUAR,
				COALESCE((
					SELECT msd2.SALDO_DEPO
					FROM t_mutasi_stok_detail msd2
					JOIN t_mutasi_stok ms2 ON ms2.ID = msd2.ID_MUTASI
					WHERE DATE(ms2.TANGGAL) < {$tanggal}
						AND ms2.IDDEPO = {$idDepo}
						AND msd2.ID_BARANG = {$idObat}
					ORDER BY ms2.TANGGAL DESC, ms2.CREATED_AT DESC, msd2.ID DESC
					LIMIT 1
				), 0) AS SALDO_DEPO
			FROM f_obat o
			LEFT JOIN f_satuan_obat so ON so.ID = o.SATUAN
			WHERE o.ID = {$idObat}
		";
	}
	public function get_dt_laporan_kartustok()
	{
		$saldoAwal = $this->_laporan_kartustok_saldo_awal_sql();
		$mutasi    = $this->_laporan_kartustok_mutasi_sql();
		$length    = (int) $this->request->getPost('length');
		$start     = (int) $this->request->getPost('start');
		$limit     = $length != -1 ? " LIMIT {$length} OFFSET {$start}" : "";
		$sql       = "
			SELECT *
			FROM (
				{$saldoAwal}
				UNION ALL
				{$mutasi}
			) kartu
			ORDER BY SORT_ROW ASC, TANGGAL ASC, CREATED_AT ASC, ID ASC
			{$limit}
		";

		return $this->dbfarmasi->query($sql)->getResult();
	}
	public function count_filtered_laporan_kartustok()
	{
		$saldoAwal = $this->_laporan_kartustok_saldo_awal_sql();
		$mutasi    = $this->_laporan_kartustok_mutasi_sql();
		$sql       = "
			SELECT COUNT(*) AS JUMLAH
			FROM (
				{$saldoAwal}
				UNION ALL
				{$mutasi}
			) kartu
		";

		$row = $this->dbfarmasi->query($sql)->getRowArray();
		return (int) ($row['JUMLAH'] ?? 0);
	}
	public function count_all_laporan_kartustok()
	{
		return $this->count_filtered_laporan_kartustok();
	}
	/* e: Laporan Kartu Stok */
	/* s: Laporan Stok Opname */
	private function _dt_query_laporan_penjualannota($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select([
			'bo.TGL_PENJUALAN as TGL',
			'bo.NOTRX_PENJUALAN as NOTA',
			'ps.NAMA as PASIEN',
			'pd.NOMR',
			'pl.NAMA as UNIT',
			'dk.fullname as DOKTER',
			'cb.NAMA as CARABAYAR',
			'pd.NOKARTU',
			'pd.NO_SEP',
			'o.KODE_OBAT',
			'o.BARANG_PROD',
			'so.SATUAN',
			'bod.JUMLAH',
			'bod.HARGA',
			'COALESCE(bod.DISKON, 0) as DISKON',
			'COALESCE(bod.SUBTOTAL, bod.TOTAL) as SUB_TOTAL',
			'0 as PPN',
			'bod.TOTAL'
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('esirs_rshasta.m_pasien ps', 'ps.ID = bo.IDXPASIEN', 'left')
			->join('esirs_rshasta.t_pendaftaran pd', 'pd.IDXDAFTAR = bo.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_carabayar cb', 'cb.ID = pd.IDCARABAYAR', 'left')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN', 'left')
			->join('esirs_rshasta.m_poly pl', 'pl.ID = pd.KDPOLY', 'left')
			->join('esirs_rshasta.v_alldokter dk', 'dk.ID = pd.KDDOKTER', 'left')
			->whereIn('bo.STATUS', ['final', 'ambil']);
		//add filter
		$tgldari   = $this->request->getPost('tgldari');
		$tglsampai = $this->request->getPost('tglsampai');
		if ($tgldari != '' && $tglsampai != '') {
			$this->dt->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($tgldari, 1) .
				"' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($tglsampai, 1) . "'");
		}
		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				} else {
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}

		if ($this->request->getPost('order')) {
			$this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
		} else if (isset($order)) {
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}
	public function get_dt_laporan_penjualannota($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_laporan_penjualannota($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}
	public function count_filtered_laporan_penjualannota($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_laporan_penjualannota($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	public function count_all_laporan_penjualannota($tbl, $addwhere)
	{
		$this->builder = $this->dbfarmasi->table($tbl);
		$this->builder->select([
			'bo.TGL_PENJUALAN as TGL',
			'bo.NOTRX_PENJUALAN as NOTA',
			'ps.NAMA as PASIEN',
			'pd.NOMR',
			'pl.NAMA as UNIT',
			'dk.fullname as DOKTER',
			'cb.NAMA as CARABAYAR',
			'pd.NOKARTU',
			'pd.NO_SEP',
			'o.KODE_OBAT',
			'o.BARANG_PROD',
			'so.SATUAN',
			'bod.JUMLAH',
			'bod.HARGA',
			'COALESCE(bod.DISKON, 0) as DISKON',
			'COALESCE(bod.SUBTOTAL, bod.TOTAL) as SUB_TOTAL',
			'0 as PPN',
			'bod.TOTAL'
		], false)
			->join('t_billing_obat bo', 'bo.ID = bod.ID_BILLING_OBAT')
			->join('esirs_rshasta.m_pasien ps', 'ps.ID = bo.IDXPASIEN', 'left')
			->join('esirs_rshasta.t_pendaftaran pd', 'pd.IDXDAFTAR = bo.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_carabayar cb', 'cb.ID = pd.IDCARABAYAR', 'left')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT')
			->join('f_satuan_obat so', 'so.ID = o.SATUAN', 'left')
			->join('esirs_rshasta.m_poly pl', 'pl.ID = pd.KDPOLY', 'left')
			->join('esirs_rshasta.v_alldokter dk', 'dk.ID = pd.KDDOKTER', 'left')
			->whereIn('bo.STATUS', ['final', 'ambil']);
		//add filter
		if ($this->request->getPost('tgldari') != '' && $this->request->getPost('tglsampai') != '') {
			$this->builder->where("DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') >= '" . date_saveto_db($this->request->getPost('tgldari'), 1) .
				"' AND DATE_FORMAT(bo.TGL_PENJUALAN,'%Y-%m-%d') <= '" . date_saveto_db($this->request->getPost('tglsampai'), 1) . "'");
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: Laporan Stok Opname */

	public function get_laporan_fastslow()
	{
		$tglDari = $this->request->getPost('tgldari');
		$tglSampai = $this->request->getPost('tglsampai');
		$tglDari = $tglDari ? date_saveto_db($tglDari, 1) : date('Y-m-d', strtotime('-89 days'));
		$tglSampai = $tglSampai ? date_saveto_db($tglSampai, 1) : date('Y-m-d');
		$depo = (int) $this->request->getPost('depo');
		$kategori = (int) $this->request->getPost('kategori');

		if ($tglDari > $tglSampai) {
			[$tglDari, $tglSampai] = [$tglSampai, $tglDari];
		}

		$depoMutasiSql = $depo > 0 ? ' AND ms.IDDEPO = ' . $depo : '';
		$kategoriSql = $kategori > 0 ? ' AND o.IDKATEGORI_BARANG = ' . $kategori : '';

		$sql = "
			WITH opening_ranked AS (
				SELECT
					msd.ID_BARANG,
					ms.IDDEPO,
					COALESCE(msd.SALDO_DEPO, 0) AS SALDO_DEPO,
					ROW_NUMBER() OVER (
						PARTITION BY msd.ID_BARANG, ms.IDDEPO
						ORDER BY ms.TANGGAL DESC, ms.CREATED_AT DESC, msd.ID DESC
					) AS RN
				FROM t_mutasi_stok ms
				JOIN t_mutasi_stok_detail msd ON msd.ID_MUTASI = ms.ID
				WHERE ms.STATUS = 1
					AND ms.TANGGAL < ?
					{$depoMutasiSql}
			),
			opening_stock AS (
				SELECT ID_BARANG, SUM(SALDO_DEPO) AS PERSEDIAAN_AWAL
				FROM opening_ranked
				WHERE RN = 1
				GROUP BY ID_BARANG
			),
			movement AS (
				SELECT
					msd.ID_BARANG,
					SUM(COALESCE(msd.QTY_MASUK, 0)) AS BARANG_MASUK,
					SUM(COALESCE(msd.QTY_KELUAR, 0)) AS BARANG_KELUAR
				FROM t_mutasi_stok ms
				JOIN t_mutasi_stok_detail msd ON msd.ID_MUTASI = ms.ID
				WHERE ms.STATUS = 1
					AND ms.TANGGAL >= ?
					AND ms.TANGGAL < DATE_ADD(?, INTERVAL 1 DAY)
					{$depoMutasiSql}
				GROUP BY msd.ID_BARANG
			),
			base AS (
				SELECT
					o.ID,
					o.KODE_OBAT,
					o.BARANG_PROD,
					COALESCE(k.NAMA, 'TANPA KATEGORI') AS KATEGORI,
					COALESCE(so.SATUAN, '') AS SATUAN,
					COALESCE(os.PERSEDIAAN_AWAL, 0) AS PERSEDIAAN_AWAL,
					COALESCE(m.BARANG_MASUK, 0) AS BARANG_MASUK,
					COALESCE(m.BARANG_KELUAR, 0) AS BARANG_KELUAR
				FROM f_obat o
				LEFT JOIN f_kategori_barang k ON k.ID = o.IDKATEGORI_BARANG
				LEFT JOIN f_satuan_obat so ON so.ID = o.SATUAN
				LEFT JOIN opening_stock os ON os.ID_BARANG = o.ID
				LEFT JOIN movement m ON m.ID_BARANG = o.ID
				WHERE o.STATUSID = 1
					{$kategoriSql}
			), calculated AS (
				SELECT base.*,
					(PERSEDIAAN_AWAL + BARANG_MASUK) - BARANG_KELUAR AS PERSEDIAAN_AKHIR
				FROM base
			), ratio AS (
				SELECT calculated.*,
					(PERSEDIAAN_AWAL + PERSEDIAAN_AKHIR) / 2 AS RATA_RATA_PERSEDIAAN
				FROM calculated
			)
			SELECT
				ratio.*,
				CASE
					WHEN RATA_RATA_PERSEDIAAN > 0 THEN BARANG_KELUAR / RATA_RATA_PERSEDIAAN
					WHEN BARANG_KELUAR > 0 THEN NULL
					ELSE 0
				END AS TURN_OVER_RATIO,
				CASE
					WHEN RATA_RATA_PERSEDIAAN > 0 AND BARANG_KELUAR / RATA_RATA_PERSEDIAAN > 3 THEN 'FAST MOVING'
					WHEN RATA_RATA_PERSEDIAAN > 0 AND BARANG_KELUAR / RATA_RATA_PERSEDIAAN >= 1 THEN 'SLOW MOVING'
					ELSE 'NON MOVING'
				END AS KLASIFIKASI
			FROM ratio
			ORDER BY
				FIELD(KLASIFIKASI, 'FAST MOVING', 'SLOW MOVING', 'NON MOVING'),
				TURN_OVER_RATIO DESC,
				BARANG_PROD ASC
		";

		return $this->dbfarmasi
			->query($sql, [$tglDari, $tglDari, $tglSampai])
			->getResult();
	}

	/* e: Laporan */
}
