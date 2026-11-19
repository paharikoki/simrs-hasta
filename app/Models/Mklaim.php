<?php

namespace App\Models;

use CodeIgniter\Model;

class Mklaim extends Model
{

	protected $table = 't_klaim';
	protected $allowedFields;
	protected $request;
	protected $dt;
	protected $dbfarmasi;

	public function __construct()
	{
		$this->request = \Config\Services::request();
		$this->db = db_connect();
		$this->dbfarmasi = db_connect('dbfarmasi');
	}

	public function getDataRawat($id_pasien, $id_daftar, $id_rawat)
	{
		if ($id_rawat == 1) { // RANAP
			// $q	= $this->db->query("SELECT a.IDXDAFTAR, ad.ID_ADMISSION, ad.NORAWAT, a.IDXPASIEN, ad.NOKARTU, ad.NOKARTU AS NO_PESERTA, ad.NOSEP AS NO_SEP, 
			// 	pd.UMUR, pd.COB, pd.KDRUJUK, pd.COB_CARABAYAR_1, cob.NAMA nama_cob,
			// 	pa.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN,
			// 	'' AS JENISPOLY, '' AS EKSEKUTIF,
			// 	dok.KDDOKTER_HFIS AS kode_dokter, dok.fullname AS nama_dokter,
			// 	a.TENSI AS TEKANAN_DARAH, a.TENSI_DIASTOLE AS TEKANAN_DARAH_DIASTOLE,
			// 	ru.NAMA AS nama_lokasi, a.IDRUANG AS id_lokasi,
			// 	a.CARA_KELUAR AS kode_keluar, '' AS kasus_baru, sk.NAMASTATUS AS status_keluar,
			// 	ad.TGL_MASUKRS_AWAL AS tgl_masuk, a.TGL_KRS AS tgl_keluar
			// FROM t_resumemedis_ranap a
			// JOIN t_admission ad ON a.IDXDAFTAR = ad.IDXDAFTAR
			// JOIN t_pendaftaran pd ON a.IDXDAFTAR = pd.IDXDAFTAR
			// JOIN m_pasien pa ON a.ID = pa.ID
			// JOIN m_status_keluarranap sk ON a.CARA_KELUAR = sk.ID
			// LEFT JOIN v_alldokter dok ON dok.ID = a.KDDOKTER_PJ
			// JOIN m_carabayar cb ON ad.KDCARABAYAR = cb.ID
			// JOIN m_ruang ru ON a.IDRUANG = ru.ID
			// LEFT JOIN m_cob cob ON cob.ID = pd.COB_CARABAYAR_1
			// WHERE a.STATUSID=1 AND a.IDXPASIEN = ? AND a.IDXDAFTAR = ?", [$id_pasien, $id_daftar]);
			//--- 05-03-2026 (jika resume=null ->dokter=dpjp, tensi=as_awal)
			$q	= $this->db->query("SELECT ad.IDXDAFTAR, ad.ID_ADMISSION, ad.NORAWAT, ad.IDXPASIEN, ad.NOKARTU, ad.NOKARTU AS NO_PESERTA, ad.NOSEP AS NO_SEP, 
				pd.UMUR, pd.COB, pd.KDRUJUK, pd.COB_CARABAYAR_1, cob.NAMA nama_cob,
				pa.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN,
				'' AS JENISPOLY, '' AS EKSEKUTIF,
				IF(res.ID IS NULL, dpjp.KDDOKTER_HFIS, dok.KDDOKTER_HFIS) AS kode_dokter, 
				IF(res.ID IS NULL, dpjp.fullname, dok.fullname) AS nama_dokter,
				IF(res.ID IS NULL, dd.TEKANAN_DARAH, res.TENSI) AS TEKANAN_DARAH, 
				IF(res.ID IS NULL, dd.TEKANAN_DARAH_DIASTOLE, res.TENSI_DIASTOLE) AS TEKANAN_DARAH_DIASTOLE,
				ru.NAMA AS nama_lokasi, ad.IDRUANG AS id_lokasi,
				ad.ALASAN_KELUAR AS kode_keluar, dd.KASUS_BL AS kasus_baru, sk.NAMASTATUS AS status_keluar,
				ad.TGL_MASUKRS_AWAL AS tgl_masuk, ad.TGL_KELUARRS AS tgl_keluar, ad.KELAS_ASAL AS KELAS_JKN, pd.KELAS_RAWAT,
				ad.TGL_MASUKRS_AWAL AS JAM_MULAI
				FROM t_admission ad
				LEFT JOIN t_resumemedis_ranap res ON ad.IDXDAFTAR = res.IDXDAFTAR
				LEFT JOIN t_pendaftaran pd ON ad.IDXDAFTAR = pd.IDXDAFTAR
				LEFT JOIN m_pasien pa ON ad.IDXPASIEN = pa.ID
				LEFT JOIN m_status_keluarranap sk ON ad.ALASAN_KELUAR = sk.ID
				LEFT JOIN v_alldokter dok ON res.KDDOKTER_PJ = dok.ID
				LEFT JOIN t_diagnosaterapi_ranap dt ON ad.IDXDAFTAR = dt.IDXDAFTAR
				LEFT JOIN t_detail_diagnosaterapi_ranap dd ON dt.IDXTERAPI = dd.IDXTERAPI
				LEFT JOIN v_alldokter dpjp ON ad.DOKTERPJ = dpjp.ID
				LEFT JOIN m_carabayar cb ON ad.KDCARABAYAR = cb.ID
				LEFT JOIN m_ruang ru ON ad.IDRUANG = ru.ID
				LEFT JOIN m_cob cob ON pd.COB_CARABAYAR_1 = cob.ID
				WHERE ad.STATUSID!=0 AND ad.IDXPASIEN = ? AND ad.IDXDAFTAR = ?", [$id_pasien, $id_daftar]);
		} else {
			$q	= $this->db->query("SELECT a.IDXDAFTAR, '' AS ID_ADMISSION, a.NORAWAT, a.IDXPASIEN, a.NOKARTU, a.NO_PESERTA, a.NO_SEP, 
				a.UMUR, a.COB, a.KDRUJUK, a.COB_CARABAYAR_1, cob.NAMA nama_cob,
				pa.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN,
				dok.KDDOKTER_HFIS AS kode_dokter, dok.fullname AS nama_dokter,
				dd.TEKANAN_DARAH, dd.TEKANAN_DARAH_DIASTOLE,
				po.NAMA AS nama_lokasi, po.ID AS id_lokasi, po.JENISPOLY, po.EKSEKUTIF,
				dt.TINDAK_LANJUT AS kode_keluar, dd.KASUS_BL AS kasus_baru, sk.keterangan AS status_keluar,
				a.JAMREG AS tgl_masuk, dt.JAM_SELESAI AS tgl_keluar, a.KELAS_JKN, a.KELAS_RAWAT, 
				dt.JAM_MULAI
			FROM t_pendaftaran a 
			JOIN t_diagnosadanterapi dt ON dt.IDXDAFTAR = a.IDXDAFTAR
			JOIN t_detail_diagnosadanterapi dd ON dt.IDXTERAPI = dd.IDXTERAPI
			JOIN m_statuskeluar sk ON sk.`status` = dt.TINDAK_LANJUT
			JOIN m_pasien pa ON pa.ID = a.IDXPASIEN
			LEFT JOIN v_alldokter dok ON dok.ID = dt.DPJP
			JOIN m_poly po ON po.ID = dt.KDPOLY
			LEFT JOIN m_cob cob ON cob.ID = a.COB_CARABAYAR_1
			WHERE a.IDXPASIEN = ? AND a.IDXDAFTAR = ?", [$id_pasien, $id_daftar]);
		}
		return $q->getRow();
	}

	public function getKlaim($id_pasien, $id_daftar, $prediksi = false)
	{
		$table = $prediksi ? 't_klaim_prediksi' : 't_klaim';
		$q	= $this->db->query("SELECT a.*, ec.FIRSTNAME AS CREATED_NAME, em.FIRSTNAME AS MOD_NAME FROM " . $table . " a 
		LEFT JOIN employees ec ON a.CREATED_BY = ec.ID
		LEFT JOIN employees em ON a.CODER_NIK = em.NO_IDENTITAS
		WHERE a.STATUSID!=0 AND a.IDXPASIEN = ? AND a.IDXDAFTAR = ?", [$id_pasien, $id_daftar]);
		return $q->getRow();
	}

	public function insertKlaim($data)
	{
		$builder = $this->db->table('t_klaim');
		return $builder->insert($data);
	}

	public function updateKlaim($data, $id)
	{
		$builder = $this->db->table('t_klaim');
		$builder->where('IDXKLAIM', $id);
		return $builder->update($data);
	}

	public function getIDRG($param, $sys, $row = true)
	{
		$system = $sys == 'ICD9' ? 'ICD_9CM_2010_IM' : 'ICD_10_2010_IM';
		$sql = "SELECT `DESCRIPTION`, CODE, VALIDCODE, ACCPDX, ASTERISK FROM m_idrg WHERE `SYSTEM`='" . $system . "' ";
		if ($row) {
			$query = $this->db->query($sql . "AND CODE='" . $param . "' ");
			return $query->getRow();
		} else {
			// 28-04-2026
			$find = strpos($param, ' ');
			$sqlwhere = '';
			if ($find !== false) {
				$words = explode(" ", $param);
				foreach ($words as $word) {
					$aWhere[] = "`DESCRIPTION` LIKE '%" . $word . "%'";
				}
				$sqlwhere .= implode(" AND ", $aWhere);
			} else {
				$sqlwhere = "`DESCRIPTION` LIKE '%" . $param . "%'";
			}
			$query = $this->db->query($sql . "AND ((" . $sqlwhere . ") OR CODE LIKE '%" . $param . "%' OR CODE2 LIKE '%" . $param . "%') ORDER BY CODE LIMIT 20");
			return $query->getResult();
		}
	}

	public function getINACBG($param, $sys, $row = true)
	{
		$system = $sys == 'ICD9' ? 'ICD_9CM_2010' : 'ICD_10_2010';
		$sql = "  SELECT `DESCRIPTION`, CODE, VALIDCODE FROM m_inacbg WHERE `SYSTEM`='" . $system . "' ";
		if ($row) {
			$query = $this->db->query($sql . "AND CODE='" . $param . "' ");
			return $query->getRow();
		} else {
			// 28-04-2026
			$find = strpos($param, ' ');
			$sqlwhere = '';
			if ($find !== false) {
				$words = explode(" ", $param);
				foreach ($words as $word) {
					$aWhere[] = "`DESCRIPTION` LIKE '%" . $word . "%'";
				}
				$sqlwhere .= implode(" AND ", $aWhere);
			} else {
				$sqlwhere = "`DESCRIPTION` LIKE '%" . $param . "%'";
			}
			$query = $this->db->query($sql . "AND ((" . $sqlwhere . ") OR CODE LIKE '%" . $param . "%' OR CODE2 LIKE '%" . $param . "%') ORDER BY CODE LIMIT 20");
			return $query->getResult();
		}
	}

	public function insertUpload($data)
	{
		$builder = $this->db->table('t_klaim_upload');
		return $builder->insert($data);
	}

	public function updateUpload($data, $id)
	{
		$builder = $this->db->table('t_klaim_upload');
		$builder->where('ID', $id);
		return $builder->update($data);
	}

	public function downloadUpload($id)
	{
		return $this->db->query('UPDATE t_klaim_upload SET DOWNLOAD_DATE=NOW(), DOWNLOAD_COUNT=DOWNLOAD_COUNT+1 WHERE ID = ?', $id);
	}

	public function listUpload($id)
	{
		$query = $this->db->query("SELECT a.*, em.FIRSTNAME AS nama FROM t_klaim_upload a LEFT JOIN employees em ON a.CREATED_BY=em.ID WHERE a.STATUSID=1 AND a.IDXKLAIM = ? ORDER BY a.SEQ ASC", $id);
		return $query->getResult();
	}

	public function getUpload($id)
	{
		$q	= $this->db->query("SELECT * FROM t_klaim_upload WHERE ID = ?", $id);
		return $q->getRow();
	}

	//s: cbg Rajal
	public function _dt_query_cbgrajal($tbl, $column_search, $column_order, $order)
	{
		$fpost = $this->request->getPost();

		$this->dt = $this->db->table($tbl);

		// $this->dt->select('
		// 	a.NORAWAT, a.IDXPASIEN, e.NOMR, e.NAMA, e.TGLLAHIR, e.JENISKELAMIN, a.IDXDAFTAR,
		//  sub.PASIENBARU, sub.IDXDAFTAR as SUB_IDXDAFTAR, sub.nama_poli, sub.kode_dokter, sub.nama_dokter,
		// 	d.`status`, d.keterangan, sub.id_cara_bayar, sub.cara_bayar,
		// 	b.START_DAFTAR, sub.JAM_SELESAI
		// ');
		// $this->dt->join('t_pendaftaran_iso b', 'b.IDXDAFTAR = a.IDXDAFTAR');
		// $this->dt->join('t_diagnosadanterapi c', 'c.IDXDAFTAR = a.IDXDAFTAR');
		// $this->dt->join('m_statuskeluar d', 'd.status = c.TINDAK_LANJUT');
		// $this->dt->join('m_pasien e', 'e.ID = a.IDXPASIEN');
		// $this->dt->join('esirs_rshasta_farmasi.t_billing_obat f', 'f.IDXDAFTAR = a.IDXDAFTAR', 'left');
		// $this->dt->join('(
		// 	SELECT IDXDAFTAR, ISDIKERJAKAN, MIN(ID) as min_obat
		// 	FROM t_terapi_obat
		// 	GROUP BY IDXDAFTAR
		// ) as g', 'g.IDXDAFTAR = a.IDXDAFTAR', 'left');
		// $this->dt->join('(
		// 	SELECT IDXDAFTAR, ISDIKERJAKAN, MIN(ID) as min_obat
		// 	FROM t_terapi_obat_racikan
		// 	GROUP BY IDXDAFTAR
		// ) as h', 'h.IDXDAFTAR = a.IDXDAFTAR', 'left');
		// $this->dt->join("(
		// 	SELECT 
		// 		z.NORAWAT,
		// 		z.IDXDAFTAR,
		// 		z.PASIENBARU,
		// 		u.ID as id_poli,
		// 		u.NAMA as nama_poli,
		// 		x.DPJP,
		// 		q.KDDOKTER_HFIS as kode_dokter,
		// 		q.fullname as nama_dokter,
		// 		w.ID as id_cara_bayar,
		// 		w.NAMA as cara_bayar,
		// 		x.JAM_SELESAI
		// 	FROM t_pendaftaran z
		// 	JOIN t_pendaftaran_iso y ON y.IDXDAFTAR = z.IDXDAFTAR
		// 	JOIN t_diagnosadanterapi x ON x.IDXDAFTAR = z.IDXDAFTAR
		// 	JOIN m_poly u ON u.ID = x.KDPOLY
		// 	JOIN m_carabayar w ON w.ID = z.IDCARABAYAR
		// 	LEFT JOIN v_alldokter q ON q.ID = x.DPJP
		// 	JOIN (
		// 		SELECT NORAWAT, MIN(IDXDAFTAR) AS MIN_IDXDAFTAR
		// 		FROM t_pendaftaran
		// 		GROUP BY NORAWAT
		// 	) zz ON zz.MIN_IDXDAFTAR = z.IDXDAFTAR
		// 	WHERE y.KDPOLY IS NOT NULL
		// ) sub", 'sub.NORAWAT = a.NORAWAT');
		// $this->dt->where('b.KDPOLY IS NOT NULL')
		// 	->groupStart()
		// 	->whereIn('d.status', ['1', '8', '9'])
		// 	->groupEnd()
		// 	->groupStart()
		// 	->groupStart()
		// 	->where('g.ISDIKERJAKAN IS NULL')
		// 	->where('h.ISDIKERJAKAN IS NULL')
		// 	->groupEnd()
		// 	->orGroupStart()
		// 	->where('f.STATUS', 'final')
		// 	->groupStart()
		// 	->where('g.ISDIKERJAKAN', 1)
		// 	->orWhere('h.ISDIKERJAKAN', 1)
		// 	->groupEnd()
		// 	->groupEnd()
		// 	->groupEnd();

		$this->dt->select("a.IDXDAFTAR, a.NORAWAT, a.IDXPASIEN, a.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN, a.PASIENBARU, a.NO_SEP, 
			dt.DPJP, dok.fullname AS nama_dokter, a.KDPOLY as id_poli, po.NAMA as nama_poli, a.TGLREG, a.JAMREG AS TGL_MASUK, dt.JAM_SELESAI AS TGL_KELUAR,
			sk.keterangan, cb.NAMA AS cara_bayar, a.IDCARABAYAR,
			kl.CLAIM_SEND, kl.INACBG_FINAL, kl.IDRG_FINAL, kl.SET_CLAIM_DATA, kl.DIAGNOSA, kl.TARIF_TOTAL, kl.MERGER,
			kl.BASE_TARIF, kl.CBG_TARIF, kl.CBG_CODE, kl.CBG_DESCRIPTION, kl.DRG_CODE, kl.DRG_DESCRIPTION, kl.COST_WEIGHT, kl.NBR, kl.TARIF_IDRG")
			->join('m_pasien pa', 'a.IDXPASIEN = pa.ID')
			->join('t_diagnosadanterapi dt', 'a.IDXDAFTAR = dt.IDXDAFTAR AND dt.STATUSID=1')
			->join('m_poly po', 'a.KDPOLY = po.ID')
			->join('v_alldokter dok', 'a.DPJP = dok.ID', 'LEFT')
			->join('m_carabayar cb', 'a.IDCARABAYAR = cb.ID')
			->join('m_statuskeluar sk', 'dt.TINDAK_LANJUT = sk.`status`')
			->join('t_klaim kl', 'a.IDXDAFTAR = kl.IDXDAFTAR AND kl.STATUSID!=0', 'LEFT');

		if ($this->request->getPost('norm') && trim($this->request->getPost('norm')) != '') {
			$this->dt->where('a.NOMR LIKE "%' . trim($this->request->getPost('norm')) . '%"');
		}
		if ($this->request->getPost('nama') && $this->request->getPost('nama') != '') {
			$this->dt->where('pa.NAMA LIKE "%' . trim($this->request->getPost('nama')) . '%"');
		}
		if ($this->request->getPost('tgl1') != '' && $this->request->getPost('tgl2') != '') {
			$this->dt->where("a.TGLREG BETWEEN '" . date_saveto_db($this->request->getPost('tgl1'), 1) . "' AND '" . date_saveto_db($this->request->getPost('tgl2'), 1) . "'");
		}
		if ($this->request->getPost('klinik') && $this->request->getPost('klinik') != '') {
			$this->dt->where('a.KDPOLY', $this->request->getPost('klinik'));
		}
		if ($this->request->getPost('penjamin') && $this->request->getPost('penjamin') != '') {
			$this->dt->where('a.IDCARABAYAR', $this->request->getPost('penjamin'));
		}
		if ($this->request->getPost('rawat_inap') != 1) {
			$this->dt->where('dt.TINDAK_LANJUT !=', 2);
		}

		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($fpost['search']['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $fpost['search']['value']);
				} else {
					$this->dt->orLike($item, $fpost['search']['value']);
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

	public function get_dt_cbgrajal($tbl, $column_search, $column_order, $order, $addwhere = '')
	{
		$this->_dt_query_cbgrajal($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_cbgrajal($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_cbgrajal($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_cbgrajal($tbl, $addwhere)
	{
		$this->dt = $this->db->table($tbl)->select('a.IDXDAFTAR');
		// $this->dt->select('a.*')
		// 	->join('t_pendaftaran_iso b', 'b.IDXDAFTAR = a.IDXDAFTAR')
		// 	->join('t_diagnosadanterapi c', 'c.IDXDAFTAR = a.IDXDAFTAR')
		// 	->join('m_statuskeluar d', 'd.status = c.TINDAK_LANJUT')
		// 	->join('m_pasien e', 'e.ID = a.IDXPASIEN')
		// 	->join('esirs_rshasta_farmasi.t_billing_obat f', 'f.IDXDAFTAR = a.IDXDAFTAR', 'left')
		// 	->join('(
		// 	SELECT IDXDAFTAR, ISDIKERJAKAN, MIN(ID) as min_obat
		// 	FROM t_terapi_obat
		// 	GROUP BY IDXDAFTAR
		// ) as g', 'g.IDXDAFTAR = a.IDXDAFTAR', 'left')
		// 	->join('(
		// 	SELECT IDXDAFTAR, ISDIKERJAKAN, MIN(ID) as min_obat
		// 	FROM t_terapi_obat_racikan
		// 	GROUP BY IDXDAFTAR
		// ) as h', 'h.IDXDAFTAR = a.IDXDAFTAR', 'left')
		// 	->join("(
		// 	SELECT 
		// 		z.NORAWAT,
		// 		z.IDXDAFTAR,
		// 		z.PASIENBARU,
		// 		u.ID as id_poli,
		// 		u.NAMA as nama_poli,
		// 		x.DPJP,
		// 		q.KDDOKTER_HFIS as kode_dokter,
		// 		q.fullname as nama_dokter,
		// 		w.ID as id_cara_bayar,
		// 		w.NAMA as cara_bayar,
		// 		x.JAM_SELESAI
		// 	FROM t_pendaftaran z
		// 	JOIN t_pendaftaran_iso y ON y.IDXDAFTAR = z.IDXDAFTAR
		// 	JOIN t_diagnosadanterapi x ON x.IDXDAFTAR = z.IDXDAFTAR
		// 	JOIN m_poly u ON u.ID = x.KDPOLY
		// 	JOIN m_carabayar w ON w.ID = z.IDCARABAYAR
		// 	LEFT JOIN v_alldokter q ON q.ID = x.DPJP
		// 	JOIN (
		// 		SELECT NORAWAT, MIN(IDXDAFTAR) AS MIN_IDXDAFTAR
		// 		FROM t_pendaftaran
		// 		GROUP BY NORAWAT
		// 	) zz ON zz.MIN_IDXDAFTAR = z.IDXDAFTAR
		// 	WHERE y.KDPOLY IS NOT NULL
		// ) sub", 'sub.NORAWAT = a.NORAWAT');
		// $this->dt->where('b.KDPOLY IS NOT NULL')
		// 	->groupStart()
		// 	->whereIn('d.status', ['1', '8', '9'])
		// 	->groupEnd()
		// 	->groupStart()
		// 	->groupStart()
		// 	->where('g.ISDIKERJAKAN IS NULL')
		// 	->where('h.ISDIKERJAKAN IS NULL')
		// 	->groupEnd()
		// 	->orGroupStart()
		// 	->where('f.STATUS', 'final')
		// 	->groupStart()
		// 	->where('g.ISDIKERJAKAN', 1)
		// 	->orWhere('h.ISDIKERJAKAN', 1)
		// 	->groupEnd()
		// 	->groupEnd()
		// 	->groupEnd();

		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	//e: cbg Rajal

	//s: cbg Ranap
	public function _dt_query_cbgranapX($tbl, $column_search, $column_order, $order) // not used 04-03-2026
	{
		$fpost = $this->request->getPost();

		$this->dt = $this->db->table($tbl);
		// $this->dt->select('
		// 	a.NORAWAT, a.IDXPASIEN,	e.NOMR,	e.NAMA,	e.TGLLAHIR,	e.JENISKELAMIN,
		// 	sub.PASIENBARU,	a.IDXDAFTAR, sub.IDXDAFTAR as SUB_IDXDAFTAR,
		// 	sub.kode_dokter, sub.nama_dokter,
		// 	d.ID as id_keluar, d.NAMASTATUS as ket_keluar,
		// 	sub.id_cara_bayar, sub.cara_bayar,
		// 	b.START_DAFTAR, c.TGL_KELUARRS,
		// ');
		// $this->dt->join('t_pendaftaran_iso_ranap b', 'b.IDXDAFTAR = a.IDXDAFTAR');
		// $this->dt->join('t_admission c', 'c.ID_ADMISSION = b.ID_ADMISSION');
		// $this->dt->join('m_status_keluarranap d', 'd.ID = c.ALASAN_KELUAR');
		// $this->dt->join('m_pasien e', 'e.ID = a.IDXPASIEN');
		// $this->dt->join("(
		// 	SELECT 
		// 		z.NORAWAT, z.IDXDAFTAR, z.PASIENBARU, x.DOKTERPJ, q.KDDOKTER_HFIS as kode_dokter,
		// 		q.fullname as nama_dokter, w.ID as id_cara_bayar, w.NAMA as cara_bayar
		// 	FROM t_pendaftaran z
		// 		JOIN t_pendaftaran_iso_ranap y ON y.IDXDAFTAR = z.IDXDAFTAR
		// 		JOIN t_admission x ON x.ID_ADMISSION = y.ID_ADMISSION
		// 		LEFT JOIN v_alldokter q ON q.ID = x.DOKTERPJ
		// 		JOIN m_carabayar w ON w.ID = z.IDCARABAYAR
		// 		JOIN (
		// 			SELECT NORAWAT, MIN(IDXDAFTAR) AS MIN_IDXDAFTAR
		// 			FROM t_pendaftaran
		// 			GROUP BY NORAWAT
		// 		) zz ON zz.MIN_IDXDAFTAR = z.IDXDAFTAR
		// 	WHERE y.ID_ADMISSION IS NOT NULL
		// ) sub", 'sub.NORAWAT = c.NORAWAT');
		// $this->dt->where('b.ID_ADMISSION IS NOT NULL');

		// 01-12-2025 indra
		$this->dt->select("ad.NORAWAT, a.IDXPASIEN, a.IDXDAFTAR, a.TGL_KRS AS TGL_KELUAR,
      		ad.TGL_MASUKRS_AWAL AS TGL_MASUK, ad.TGL_KELUARRS, 
			pa.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN, pd.PASIENBARU,
      		dok.fullname AS NAMADOKTER, sk.NAMASTATUS AS CARAKELUAR,
      		cb.NAMA AS CARABAYAR, ad.KDCARABAYAR,
      		ru.NAMA AS NAMARUANG, a.IDRUANG,
			kl.CLAIM_SEND, kl.INACBG_FINAL, kl.IDRG_FINAL, kl.SET_CLAIM_DATA, kl.DIAGNOSA, 
			kl.BASE_TARIF, kl.CBG_CODE, kl.CBG_DESCRIPTION, kl.DRG_CODE, kl.DRG_DESCRIPTION, kl.COST_WEIGHT, kl.NBR, kl.TARIF_TOTAL, kl.MERGER")
			->join('t_admission ad', 'a.IDXDAFTAR = ad.IDXDAFTAR')
			->join('t_pendaftaran pd', 'a.IDXDAFTAR = pd.IDXDAFTAR')
			->join('m_pasien pa', 'a.IDXPASIEN = pa.ID')
			->join('m_status_keluarranap sk', 'a.CARA_KELUAR = sk.ID')
			->join('v_alldokter dok', 'a.KDDOKTER_PJ = dok.ID', 'LEFT')
			->join('m_carabayar cb', 'ad.KDCARABAYAR = cb.ID')
			->join('m_ruang ru', 'a.IDRUANG = ru.ID')
			->join('t_klaim kl', 'a.IDXDAFTAR = kl.IDXDAFTAR AND kl.STATUSID!=0', 'LEFT');

		if ($this->request->getPost('norm') && trim($this->request->getPost('norm')) != '') {
			$this->dt->where('pa.NOMR LIKE "%' . trim($this->request->getPost('norm')) . '%"');
		}
		if ($this->request->getPost('nama') && $this->request->getPost('nama') != '') {
			$this->dt->where('pa.NAMA LIKE "%' . trim($this->request->getPost('nama')) . '%"');
		}
		if ($this->request->getPost('tgl1') != '' && $this->request->getPost('tgl2') != '') {
			$this->dt->where("a.TGL_KRS BETWEEN '" . date_saveto_db($this->request->getPost('tgl1'), 1) . " 00:00:00' AND '" . date_saveto_db($this->request->getPost('tgl2'), 1) . " 23:59:59'");
		}
		if ($this->request->getPost('kamar') && $this->request->getPost('kamar') != '') {
			$this->dt->where('a.IDRUANG', $this->request->getPost('kamar'));
		}
		if ($this->request->getPost('penjamin') && $this->request->getPost('penjamin') != '') {
			$this->dt->where('ad.KDCARABAYAR', $this->request->getPost('penjamin'));
		}

		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($fpost['search']['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $fpost['search']['value']);
				} else {
					$this->dt->orLike($item, $fpost['search']['value']);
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

	public function _dt_query_cbgranap($tbl, $column_search, $column_order, $order)
	{
		$fpost = $this->request->getPost();

		$this->dt = $this->db->table($tbl);

		// 04-03-2026
		$this->dt->select("ad.ID_ADMISSION, ad.NORAWAT, ad.IDXPASIEN, ad.IDXDAFTAR, ad.STATUSID, ad.NOSEP,
			ad.TGL_KELUARRS AS TGL_KELUAR, ad.TGL_MASUKRS_AWAL AS TGL_MASUK, ad.TGL_KELUARRS,
			pa.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN, pd.PASIENBARU,
			dok.fullname AS NAMADOKTER, 
			sk.NAMASTATUS AS CARAKELUAR,
			cb.NAMA AS CARABAYAR, ad.KDCARABAYAR,
			ru.NAMA AS NAMARUANG, ad.IDRUANG,
			kl.CLAIM_SEND, kl.INACBG_FINAL, kl.IDRG_FINAL, kl.SET_CLAIM_DATA, kl.DIAGNOSA, kl.TARIF_TOTAL, kl.MERGER,
			kl.BASE_TARIF, kl.CBG_TARIF, kl.CBG_CODE, kl.CBG_DESCRIPTION, kl.DRG_CODE, kl.DRG_DESCRIPTION, kl.COST_WEIGHT, kl.NBR, kl.TARIF_IDRG")
			->join('t_pendaftaran pd', 'ad.IDXDAFTAR = pd.IDXDAFTAR', 'LEFT')
			->join('m_pasien pa', 'ad.IDXPASIEN = pa.ID', 'LEFT')
			->join('m_status_keluarranap sk', 'ad.ALASAN_KELUAR = sk.ID', 'LEFT')
			->join('v_alldokter dok', 'ad.DOKTERPJ = dok.ID', 'LEFT')
			->join('m_carabayar cb', 'ad.KDCARABAYAR = cb.ID', 'LEFT')
			->join('m_ruang ru', 'ad.IDRUANG = ru.ID', 'LEFT')
			->join('t_klaim kl', 'ad.IDXDAFTAR = kl.IDXDAFTAR AND kl.STATUSID!=0', 'LEFT');

		if ($this->request->getPost('norm') && trim($this->request->getPost('norm')) != '') {
			$this->dt->where('pa.NOMR LIKE "%' . trim($this->request->getPost('norm')) . '%"');
		}
		if ($this->request->getPost('nama') && $this->request->getPost('nama') != '') {
			$this->dt->where('pa.NAMA LIKE "%' . trim($this->request->getPost('nama')) . '%"');
		}
		$tglkeluar_between = "(ad.TGL_KELUARRS BETWEEN '" . date_saveto_db($this->request->getPost('tgl1'), 1) . " 00:00:00' AND '" . date_saveto_db($this->request->getPost('tgl2'), 1) . " 23:59:59')";
		if ($this->request->getPost('belumkrs') == 1) {
			$this->dt->groupStart();
			$this->dt->where($tglkeluar_between);
			$this->dt->orWhere('ad.TGL_KELUARRS IS NULL OR ad.TGL_KELUARRS = "0000-00-00 00:00:00"');
			$this->dt->groupEnd();
		} elseif ($this->request->getPost('tgl1') != '' && $this->request->getPost('tgl2') != '') {
			$this->dt->where($tglkeluar_between);
		}
		if ($this->request->getPost('kamar') && $this->request->getPost('kamar') != '') {
			$this->dt->where('ad.IDRUANG', $this->request->getPost('kamar'));
		}
		if ($this->request->getPost('penjamin') && $this->request->getPost('penjamin') != '') {
			$this->dt->where('ad.KDCARABAYAR', $this->request->getPost('penjamin'));
		}

		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($fpost['search']['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $fpost['search']['value']);
				} else {
					$this->dt->orLike($item, $fpost['search']['value']);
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

	public function get_dt_cbgranap($tbl, $column_search, $column_order, $order, $addwhere = '')
	{
		$this->_dt_query_cbgranap($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_cbgranap($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_cbgranap($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_cbgranap($tbl, $addwhere)
	{
		$this->dt = $this->db->table($tbl)->select('a.ID');
		// ->join('t_pendaftaran_iso_ranap b', 'b.IDXDAFTAR = a.IDXDAFTAR')
		// ->join('t_admission c', 'c.ID_ADMISSION = b.ID_ADMISSION')
		// ->join('m_status_keluarranap d', 'd.ID = c.ALASAN_KELUAR')
		// ->join('m_pasien e', 'e.ID = a.IDXPASIEN')
		// ->where('b.ID_ADMISSION IS NOT NULL');

		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	//e: cbg Ranap

	public function getLaborat($id)
	{
		$q	= $this->db->query("SELECT * FROM t_hasillab WHERE IDXDAFTAR = ?", $id);
		return $q->getRow();
	}

	public function getRadiologi($id)
	{
		$q	= $this->db->query("SELECT * FROM t_radiologi_expertise WHERE IDXDAFTAR = ?", $id);
		return $q->getRow();
	}

	public function getOperasi($id)
	{
		$q	= $this->db->query("SELECT * FROM t_laporan_operasi WHERE IDXDAFTAR = ?", $id);
		return $q->getRow();
	}

	public function getNIK($id)
	{
		$q	= $this->db->query("SELECT NO_IDENTITAS AS NIK, FIRSTNAME AS NAMA FROM employees WHERE ID = ?", $id);
		return $q->getRow();
	}

	public function tarifObat($id) // upd:03-07-2026
	{
		$q	= $this->dbfarmasi->query("SELECT SUM(TOTAL_APOL) AS APOL, SUM(TOTAL_INACBG) AS INACBG, SUM(TOTAL_BMHP) AS BMHP, SUM(TOTAL_ALKES) AS ALKES FROM t_billing_obat WHERE STATUS IN ('ambil','final') AND IDXDAFTAR=?", $id);
		return $q->getRow();
	}

	#region PREDIKSI
	public function _dt_query_prediksi($tbl, $column_search, $column_order, $order)
	{
		$fpost = $this->request->getPost();

		$this->dt = $this->db->table($tbl);

		// 05-02-2026
		$sql_backup = "SELECT a.NORAWAT, a.IDXPASIEN, a.IDXDAFTAR,
      		a.TGL_MASUKRS_AWAL AS TGL_MASUK, a.TGL_KELUARRS, 
			pa.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN, pd.PASIENBARU,
      		dok.fullname AS NAMADOKTER, sk.NAMASTATUS AS CARAKELUAR,
      		cb.NAMA AS CARABAYAR, a.KDCARABAYAR,
      		ru.NAMA AS NAMARUANG, a.IDRUANG,
			kl.CLAIM_SEND, kl.INACBG_FINAL, kl.IDRG_FINAL, kl.SET_CLAIM_DATA, kl.DIAGNOSA, kl.TARIF_TOTAL, kl.MERGER,
			kl.BASE_TARIF, kl.CBG_TARIF, kl.CBG_CODE, kl.CBG_DESCRIPTION, kl.DRG_CODE, kl.DRG_DESCRIPTION, kl.COST_WEIGHT, kl.NBR, kl.TARIF_IDRG
			FROM t_admission a 
			LEFT JOIN t_resumemedis_ranap r ON a.IDXDAFTAR = r.IDXDAFTAR
			JOIN t_pendaftaran pd ON a.IDXDAFTAR = pd.IDXDAFTAR
			JOIN m_pasien pa ON a.IDXPASIEN = pa.ID
			LEFT JOIN m_status_keluarranap sk ON a.ALASAN_KELUAR = sk.ID
			LEFT JOIN v_alldokter dok ON a.DOKTERPJ = dok.ID
			JOIN m_carabayar cb ON a.KDCARABAYAR = cb.ID
			JOIN m_ruang ru ON a.IDRUANG = ru.ID
			LEFT JOIN t_klaim_prediksi kl ON a.IDXDAFTAR = kl.IDXDAFTAR AND kl.STATUSID!=0 ORDER BY a.IDXDAFTAR DESC LIMIT 100 ";

		$this->dt->select("a.NORAWAT, a.IDXPASIEN, a.IDXDAFTAR,
      		a.TGL_MASUKRS_AWAL AS TGL_MASUK, a.TGL_KELUARRS, 
			pa.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN, pd.PASIENBARU,
      		dok.fullname AS NAMADOKTER, sk.NAMASTATUS AS CARAKELUAR,
      		cb.NAMA AS CARABAYAR, a.KDCARABAYAR,
      		ru.NAMA AS NAMARUANG, a.IDRUANG,
			kl.CLAIM_SEND, kl.INACBG_FINAL, kl.IDRG_FINAL, kl.SET_CLAIM_DATA, kl.DIAGNOSA, kl.TARIF_TOTAL, kl.MERGER,
			kl.BASE_TARIF, kl.CBG_TARIF, kl.CBG_CODE, kl.CBG_DESCRIPTION, kl.DRG_CODE, kl.DRG_DESCRIPTION, kl.COST_WEIGHT, kl.NBR, kl.TARIF_IDRG")
			// ->join('t_admission ad', 'a.IDXDAFTAR = ad.IDXDAFTAR')
			->join('t_pendaftaran pd', 'a.IDXDAFTAR = pd.IDXDAFTAR')
			->join('m_pasien pa', 'a.IDXPASIEN = pa.ID')
			->join('m_status_keluarranap sk', 'a.ALASAN_KELUAR = sk.ID', 'LEFT')
			->join('v_alldokter dok', 'a.DOKTERPJ = dok.ID', 'LEFT')
			->join('m_carabayar cb', 'a.KDCARABAYAR = cb.ID')
			->join('m_ruang ru', 'a.IDRUANG = ru.ID')
			->join('t_klaim_prediksi kl', 'a.IDXDAFTAR = kl.IDXDAFTAR AND kl.STATUSID!=0', 'LEFT');

		if ($this->request->getPost('norm') && trim($this->request->getPost('norm')) != '') {
			$this->dt->where('pa.NOMR LIKE "%' . trim($this->request->getPost('norm')) . '%"');
		}
		if ($this->request->getPost('nama') && $this->request->getPost('nama') != '') {
			$this->dt->where('pa.NAMA LIKE "%' . trim($this->request->getPost('nama')) . '%"');
		}
		if ($this->request->getPost('periode') && $this->request->getPost('periode') == 1) {
			if ($this->request->getPost('tgl1') != '' && $this->request->getPost('tgl2') != '') {
				$this->dt->where("a.TGL_MASUKRS_AWAL BETWEEN '" . date_saveto_db($this->request->getPost('tgl1'), 1) . " 00:00:00' AND '" . date_saveto_db($this->request->getPost('tgl2'), 1) . " 23:59:59'");
			}
		} else {
			$this->dt->where("a.STATUSID=1");
		}
		if ($this->request->getPost('kamar') && $this->request->getPost('kamar') != '') {
			$this->dt->where('a.IDRUANG', $this->request->getPost('kamar'));
		}
		if ($this->request->getPost('penjamin') && $this->request->getPost('penjamin') != '') {
			$this->dt->where('a.KDCARABAYAR', $this->request->getPost('penjamin'));
		}


		$i = 0;
		foreach ($column_search as $item) {
			if (!empty($fpost['search']['value'])) {
				if ($i === 0) {
					$this->dt->groupStart();
					$this->dt->like($item, $fpost['search']['value']);
				} else {
					$this->dt->orLike($item, $fpost['search']['value']);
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

	public function get_dt_prediksi($tbl, $column_search, $column_order, $order, $addwhere = '')
	{
		$this->_dt_query_prediksi($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_prediksi($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_prediksi($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_prediksi($tbl, $addwhere)
	{
		$this->dt = $this->db->table($tbl)->select('a.ID');

		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function getDataPrediksi($id_pasien, $id_daftar, $id_rawat)
	{
		if ($id_rawat == 1) { // RANAP
			$q	= $this->db->query("SELECT a.IDXDAFTAR, a.ID_ADMISSION, a.NORAWAT, a.IDXPASIEN, a.NOKARTU, a.NOKARTU AS NO_PESERTA, a.NOSEP AS NO_SEP, 
				pd.UMUR, pd.COB, pd.KDRUJUK, pd.COB_CARABAYAR_1, cob.NAMA nama_cob,
				pa.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN,
				'' AS JENISPOLY, '' AS EKSEKUTIF,
				dok.KDDOKTER_HFIS AS kode_dokter, dok.fullname AS nama_dokter,
				'' AS TEKANAN_DARAH, '' AS TEKANAN_DARAH_DIASTOLE,
				ru.NAMA AS nama_lokasi, a.IDRUANG AS id_lokasi,
				a.ALASAN_KELUAR AS kode_keluar, '' AS kasus_baru, sk.NAMASTATUS AS status_keluar,
				a.TGL_MASUKRS_AWAL AS tgl_masuk, a.TGL_KELUARRS AS tgl_keluar
			FROM t_admission a
			JOIN t_pendaftaran pd ON a.IDXDAFTAR = pd.IDXDAFTAR
			JOIN m_pasien pa ON a.IDXPASIEN = pa.ID
			LEFT JOIN m_status_keluarranap sk ON a.ALASAN_KELUAR = sk.ID
			LEFT JOIN v_alldokter dok ON a.DOKTERPJ = dok.ID
			JOIN m_carabayar cb ON a.KDCARABAYAR = cb.ID
			JOIN m_ruang ru ON a.IDRUANG = ru.ID
			LEFT JOIN m_cob cob ON cob.ID = pd.COB_CARABAYAR_1
			WHERE a.STATUSID!=0 AND a.IDXPASIEN = ? AND a.IDXDAFTAR = ?", [$id_pasien, $id_daftar]);
		} else {
			$q	= $this->db->query("SELECT a.IDXDAFTAR, '' AS ID_ADMISSION, a.NORAWAT, a.IDXPASIEN, a.NOKARTU, a.NO_PESERTA, a.NO_SEP, 
				a.UMUR, a.COB, a.KDRUJUK, a.COB_CARABAYAR_1, cob.NAMA nama_cob,
				pa.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN,
				dok.KDDOKTER_HFIS AS kode_dokter, dok.fullname AS nama_dokter,
				dd.TEKANAN_DARAH, dd.TEKANAN_DARAH_DIASTOLE,
				po.NAMA AS nama_lokasi, po.ID AS id_lokasi, po.JENISPOLY, po.EKSEKUTIF,
				dt.TINDAK_LANJUT AS kode_keluar, dd.KASUS_BL AS kasus_baru, sk.keterangan AS status_keluar,
				a.JAMREG AS tgl_masuk, dt.JAM_SELESAI AS tgl_keluar
			FROM t_pendaftaran a 
			JOIN t_diagnosadanterapi dt ON dt.IDXDAFTAR = a.IDXDAFTAR
			JOIN t_detail_diagnosadanterapi dd ON dt.IDXTERAPI = dd.IDXTERAPI
			JOIN m_statuskeluar sk ON sk.`status` = dt.TINDAK_LANJUT
			JOIN m_pasien pa ON pa.ID = a.IDXPASIEN
			LEFT JOIN v_alldokter dok ON dok.ID = dt.DPJP
			JOIN m_poly po ON po.ID = dt.KDPOLY
			LEFT JOIN m_cob cob ON cob.ID = a.COB_CARABAYAR_1
			WHERE a.IDXPASIEN = ? AND a.IDXDAFTAR = ?", [$id_pasien, $id_daftar]);
		}
		return $q->getRow();
		$q->freeResult();
	}

	public function getDiagPrediksi($id_pasien, $id_daftar)
	{
		$tDiag = 'dt.ICD_10DOK AS ICD_10DOK1, dt.ICD_9DOK AS ICD_9DOK1, dt.DIAGNOSA_MEDIS AS DIAGNOSA_MEDIS1, dt.NAMA_ICD9 AS NAMA_ICD91, ';
		for ($i = 2; $i <= 10; $i++) {
			$tDiag .= 'dt.ICD_10DOK' . $i . ', dt.ICD_9DOK' . $i . ', dt.DIAGNOSA_MEDIS' . $i . ', dt.NAMA_ICD9' . $i . ', ';
		}
		$q	= $this->db->query("SELECT " . $tDiag . " 'Asesmen Awal Rawat Inap' AS sumber_data FROM t_diagnosaterapi_ranap dt WHERE dt.STATUSID=1 AND dt.IDXPASIEN = ? AND dt.IDXDAFTAR = ?", [$id_pasien, $id_daftar]);
		$row = $q->getRow();
		if (!isset($row)) {
			// ranap not found try find rajal
			$q	= $this->db->query("SELECT " . $tDiag . " 'Asesmen Rawat Jalan' AS sumber_data FROM t_diagnosadanterapi dt WHERE dt.STATUSID=1 AND dt.IDXPASIEN = ? AND dt.IDXDAFTAR = ?", [$id_pasien, $id_daftar]);
			$row = $q->getRow();
		}
		return $row;
		$q->freeResult();
	}

	public function insertKlaimPrediksi($data)
	{
		$builder = $this->db->table('t_klaim_prediksi');
		return $builder->insert($data);
	}

	public function updateKlaimPrediksi($data, $id)
	{
		$builder = $this->db->table('t_klaim_prediksi');
		$builder->where('IDXKLAIM', $id);
		return $builder->update($data);
	}

	#endregion PREDIKSI


	public function insertPersalinan($data)
	{
		$builder = $this->db->table('t_persalinan');
		return $builder->insert($data);
	}

	public function cleanPersalinan($idxdaftar)
	{
		$this->db->table('t_persalinan')->where(["IDXDAFTAR" => $idxdaftar])->delete();
	}

	public function deletePersalinan($id)
	{
		$this->db->table('t_persalinan')->where(["ID" => $id])->delete();
	}

	public function updatePersalinan($data, $id) // not used
	{
		$builder = $this->db->table('t_persalinan');
		$builder->where('ID', $id);
		return $builder->update($data);
	}

	public function getPersalinan($id_pasien, $id_daftar)
	{
		return $this->db->query("SELECT * FROM t_persalinan WHERE IDXPASIEN = ? AND IDXDAFTAR = ?", [$id_pasien, $id_daftar])->getResult();
	}

	public function total()
	{
		$tgl1 = date('Y-m-d', strtotime($this->request->getPost('tgl1')));
		$tgl2 = date('Y-m-d', strtotime($this->request->getPost('tgl2')));
		$penjamin = $this->request->getPost('penjamin');
		$ranap = $this->request->getPost('ranap');
		$prediksi = $this->request->getPost('prediksi');

		if ($prediksi != 1) {
			if ($ranap != 1) {
				$klinik = $this->request->getPost('klinik');
				$builder = $this->db->table('t_pendaftaran a')
					->select("COUNT(a.IDXDAFTAR) AS JUMLAH, COUNT(kl.CLAIM_SEND) AS CLAIM_SEND, COUNT(kl.MERGER) AS COUNT_MERGE, COUNT(kl.SET_CLAIM_DATA) AS SET_CLAIM_DATA,
					SUM(CAST(kl.CBG_TARIF AS FLOAT)) AS CBG_TARIF, SUM(CAST(kl.TARIF_IDRG AS FLOAT)) AS TARIF_IDRG,
					SUM(kl.TARIF_TOTAL) AS TARIF_TOTAL")
					->join('t_diagnosadanterapi dt', 'a.IDXDAFTAR=dt.IDXDAFTAR')
					->join('t_klaim kl', 'a.IDXDAFTAR = kl.IDXDAFTAR AND kl.STATUSID!=0', 'left')
					->where('a.BATAL', 0)->where('dt.TINDAK_LANJUT !=', 2)
					->where('a.TGLREG BETWEEN "' . $tgl1 . '" AND "' . $tgl2 . '"');
				if ($penjamin != "") $builder->where('a.IDCARABAYAR', $penjamin);
				if ($klinik != "") $builder->where('a.KDPOLY', $klinik);
				return $builder->get()->getRow();
			} else {
				$kamar = $this->request->getPost('kamar');
				$builder = $this->db->table('t_admission ad')
					->select("COUNT(ad.ID_ADMISSION) AS JUMLAH, COUNT(kl.CLAIM_SEND) AS CLAIM_SEND, COUNT(kl.MERGER) AS COUNT_MERGE, COUNT(kl.SET_CLAIM_DATA) AS SET_CLAIM_DATA,
					SUM(CAST(kl.CBG_TARIF AS FLOAT)) AS CBG_TARIF, SUM(CAST(kl.TARIF_IDRG AS FLOAT)) AS TARIF_IDRG,
					SUM(kl.TARIF_TOTAL) AS TARIF_TOTAL")
					->join('t_klaim kl', 'ad.IDXDAFTAR = kl.IDXDAFTAR AND kl.STATUSID!=0', 'left')
					->where('ad.STATUSID!=', 0);
				$tglkeluar_between = 'ad.TGL_KELUARRS BETWEEN "' . $tgl1 . ' 00:00:00" AND "' . $tgl2 . ' 23:59:59"';
				if ($this->request->getPost('belumkrs') == 1) {
					$builder->groupStart();
					$builder->where($tglkeluar_between);
					$builder->orWhere('ad.TGL_KELUARRS IS NULL OR ad.TGL_KELUARRS = "0000-00-00 00:00:00"');
					$builder->groupEnd();
				} elseif ($this->request->getPost('tgl1') != '' && $this->request->getPost('tgl2') != '') {
					$builder->where($tglkeluar_between);
				}
				if ($penjamin != "") $builder->where('ad.KDCARABAYAR', $penjamin);
				if ($kamar != "") $builder->where('ad.IDRUANG', $kamar);
				return $builder->get()->getRow();
			}
		} else {
			$kamar = $this->request->getPost('kamar');
			$periode = $this->request->getPost('periode');
			$builder = $this->db->table('t_admission ad')
				->select("COUNT(ad.ID_ADMISSION) AS JUMLAH, COUNT(kl.CLAIM_SEND) AS CLAIM_SEND, COUNT(kl.MERGER) AS COUNT_MERGE, COUNT(kl.SET_CLAIM_DATA) AS SET_CLAIM_DATA,
					SUM(CAST(kl.CBG_TARIF AS FLOAT)) AS CBG_TARIF, SUM(CAST(kl.TARIF_IDRG AS FLOAT)) AS TARIF_IDRG,
					SUM(kl.TARIF_TOTAL) AS TARIF_TOTAL")
				->join('t_klaim_prediksi kl', 'ad.IDXDAFTAR = kl.IDXDAFTAR AND kl.STATUSID!=0', 'left')
				->where('ad.STATUSID!=', 0);
			if ($periode == 1) {
				$builder->where("ad.TGL_MASUKRS_AWAL BETWEEN '" . $tgl1 . " 00:00:00" . "' AND '" . $tgl2 . " 23:59:59'");
			} else {
				$builder->where("ad.STATUSID=1");
			}
			if ($penjamin != "") $builder->where('ad.KDCARABAYAR', $penjamin);
			if ($kamar != "") $builder->where('ad.IDRUANG', $kamar);
			return $builder->get()->getRow();
		}
	}







	//
}
