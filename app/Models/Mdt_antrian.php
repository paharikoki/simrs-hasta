<?php
/* sepecific datatable model by irfani@gmail.com created on 30 Mar 2021*/

namespace App\Models;

use CodeIgniter\Model;

class Mdt_antrian extends Model
{
	protected $request, $db;
	private ?string $bridgeRunId = null;
	private ?int $bridgeRunStepId = null;

	public function __construct()
	{
		$this->request = \Config\Services::request();
		$this->db = db_connect('dbantrian');
	}

	public function setBridgeLogContext(?string $runId, ?int $runStepId): void
	{
		$this->bridgeRunId = $runId;
		$this->bridgeRunStepId = $runStepId;
	}

	private function _dt_query($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->db->table($tbl);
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
		$this->builder = $this->db->table($tbl);
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}

	private function getBuilderTableName($builder)
	{
		if (is_string($builder)) {
			return $builder;
		}

		if (!is_object($builder)) {
			throw new \InvalidArgumentException('Table harus berupa nama tabel atau Query Builder');
		}

		foreach (['tableName', 'QBFrom'] as $property) {
			if (!property_exists($builder, $property)) {
				continue;
			}

			$reflection = new \ReflectionProperty($builder, $property);
			$reflection->setAccessible(true);
			$value = $reflection->getValue($builder);

			if (is_array($value)) {
				return reset($value);
			}

			if (!empty($value)) {
				return $value;
			}
		}

		throw new \InvalidArgumentException('Nama tabel tidak dapat dibaca dari Query Builder');
	}

	public function updateAntreanBridgeLog($table, $id, $data)
	{
		static $fieldCache = [];
		$builder = is_object($table) ? $table : $this->db->table($table);
		$tableName = $this->getBuilderTableName($table);
		$baseTableName = strtolower(trim(str_replace('`', '', $tableName)));
		if (strpos($baseTableName, '.') !== false) {
			$baseTableName = substr($baseTableName, strrpos($baseTableName, '.') + 1);
		}

		if (!isset($fieldCache[$tableName])) {
			$fieldCache[$tableName] = array_flip($this->db->getFieldNames($tableName));
		}

		$data = array_intersect_key($data, $fieldCache[$tableName]);

		if (empty($data)) {
			return false;
		}

		$historyTables = [
			'reservasi' => ['table' => 'log_reservasi_bridge', 'foreign_key' => 'ID_RESERVASI'],
			'log_task' => ['table' => 'log_task_bridge', 'foreign_key' => 'ID_LOG_TASK'],
		];
		$history = $historyTables[$baseTableName] ?? null;
		$hasTrace = array_key_exists('PAYLOAD', $data) || array_key_exists('RESPONSE', $data);

		$this->db->transStart();
		$updated = $builder->where('ID', $id)->update($data);

		if ($updated && $history !== null && $hasTrace) {
			$historyData = [
				$history['foreign_key'] => $id,
				'PAYLOAD' => $data['PAYLOAD'] ?? null,
				'RESPONSE' => $data['RESPONSE'] ?? null,
				'SEND_DATE' => $data['SEND_DATE'] ?? date('Y-m-d H:i:s'),
				'IS_SYNC' => $baseTableName === 'reservasi'
					? ($data['SEND_ANTROL_JKN'] ?? (empty($data['ERROR']) ? 1 : 0))
					: ($data['IS_SYNC'] ?? null),
				'ERROR' => $data['ERROR'] ?? null,
				'CREATED_AT' => date('Y-m-d H:i:s'),
			];
			if ($this->bridgeRunId !== null) {
				$historyData['RUN_ID'] = $this->bridgeRunId;
				$historyData['RUN_STEP_ID'] = $this->bridgeRunStepId;
			}
			$this->db->table($history['table'])->insert($historyData);
		}

		$this->db->transComplete();
		return $updated && $this->db->transStatus();
	}

	/* s: global join 2 table */
	private function _dt_query_join2($tbl, $select_field, $tbl_join, $join_on, $column_search, $column_order, $order)
	{
		$this->dt = $this->db->table($tbl);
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
		$this->builder = $this->db->table($tbl);
		$this->builder->select($select_field);
		$this->builder->join($tbl_join, $join_on, 'left');

		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* s: global join 2 table */

	// s: Antrean Pendaftaran
	private function _dt_query_register($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*, c.NAMA AS NAMAPOLY, d.fullname AS NAMADPJP, e.NAME AS CHANNEL, b.IDXDAFTAR')
			->join('esirs_rshasta.t_pendaftaran b', 'b.ID_ANTREAN = a.ID', 'left')
			->join('esirs_rshasta.m_poly c', 'c.ID = a.IDPOLY', 'left')
			->join('esirs_rshasta.v_alldokter d', 'd.ID = a.DPJP', 'left')
			->join('channel_display e', 'e.ID = a.ID_CHANNEL_DISPLAY', 'left');

		if (trim($this->request->getPost('poli')) != '') {
			$this->dt->where('c.ID', $this->request->getPost('poli'));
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

	public function get_dt_register($tbl, $column_search, $column_order, $order, $addwhere = '')
	{
		$this->_dt_query_register($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_register($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_register($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_register($tbl, $addwhere)
	{
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*')
			->join('esirs_rshasta.t_pendaftaran b', 'b.ID_ANTREAN = a.ID', 'left')
			->join('esirs_rshasta.m_poly c', 'c.ID = a.IDPOLY', 'left')
			->join('esirs_rshasta.v_alldokter d', 'd.ID = a.DPJP', 'left')
			->join('channel_display e', 'e.ID = a.ID_CHANNEL_DISPLAY', 'left');

		if (trim($this->request->getPost('poli')) != '') {
			$this->dt->where('c.ID', $this->request->getPost('poli'));
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	public function get_channel_display($table, $join)
	{
		$tanggal = date('Y-m-d');
		$query = $this->db->query("SELECT
			`display`.`ID`,
			`display`.`NAME`,
			`display`.`CODE`,
			COUNT(`antrian`.ID) as NOMOR
		FROM
			`{$table}` AS `display`
			LEFT JOIN `{$join}` AS `antrian` ON `display`.`ID` = `antrian`.`ID_CHANNEL_DISPLAY`  AND DATE(antrian.CREATEDDATE) = '{$tanggal}'
		GROUP BY display.ID");
		return $query->getResultArray();
	}

	public function estimasi_klinik($jadwal, $poli, $dpjp, $tanggal)
	{
		$where = "AND `reg`.`IDJADWAL` = '{$jadwal}' AND `reg`.`IDPOLY` = '{$poli}' AND `reg`.`DPJP` = '{$dpjp}'";
		$max = $this->antrian_klinik_max($tanggal, $where);
		$mulai = null;
		if (empty($max)) {
			$now = date('H:i', strtotime('+5 minutes'));
			$mulai = $this->jadwal_dokter($poli, $dpjp, $tanggal)[0]['JAM_MULAI'] ?? $now;
			if ($now >= $mulai) {
				$mulai = $now;
			}
		} else {
			$mulai = date('H:i', strtotime($max[0]['MAX'] . ' +2 minutes'));
			$now = date('H:i', strtotime('+5 minutes'));
			if ($now >= $mulai) {
				$mulai = $now;
			}
		}
		$selesai = date('H:i', strtotime($mulai . ' +10 minutes'));
		$estimasi['estmulai'] = $mulai;
		$estimasi['estselesai'] = $selesai;
		return $estimasi;
	}

	public function cek_update($table, $poli, $dpjp, $jkn, $tanggal, $batal = false)
	{
		try {
			$jadwal = $this->jadwal_dokter($poli, $dpjp, $tanggal);
			$update = $this->update_klinik($poli, $dpjp, $tanggal);
			if (!$batal) {
				if (empty($update)) {
					$updateInsert = $this->update_klinik_insert($table, $jadwal, $poli, $dpjp, $jkn, $tanggal);
					if ($updateInsert != true) throw new \Exception('Update antrian gagal di tambahkan');
				} else {
					$updateUpd = $this->update_klinik_upd($table, $update, $jkn);
					if ($updateUpd != true) throw new \Exception('Update antrian gagal di ubah');
				}
			} else {
				if (empty($update)) throw new \Exception('Data update antrean klinik tidak ditemukan');
				$updateCancel = $this->update_klinik_cancel($table, $update, $jkn);
				if ($updateCancel != true) throw new \Exception('Update antrian gagal di batalkan');
			}
			return ['status' => true, 'message' => 'Update antrian berhasil'];
		} catch (\Exception $e) {
			return ['status' => false, 'message' => $e->getMessage()];
		}
	}

	public function reservasi_insert($table, $jadwal, $pasien, $kode, $tanggal, $kartu, $hp, $rm, $jenis, $referensi, $status, $createdate, $by, $statusantrol = 1, $pasienbaru = 0, $caraBayar = null)
	{
		$data = array(
			'IDJADWAL'			=> $jadwal,
			'IDXPASIEN'			=> $pasien,
			'KODE'				=> $kode,
			'TANGGAL'			=> $tanggal,
			'NOMOR_KARTU'		=> $kartu,
			'NOHP'				=> $hp,
			'NORM'				=> $rm,
			'JENIS_RUJUKAN'		=> $jenis,
			'NOMOR_REFERENSI'	=> $referensi,
			'STATUS'			=> $status,
			'CREATEDDATE'		=> $createdate,
			'JENIS'				=> $by,
			'PASIENBARU'		=> $pasienbaru,
			'CARA_BAYAR'		=> $caraBayar,
			'SEND_ANTROL_JKN'	=> $statusantrol
		);

		return $table->insert($data);
	}
	public function antrian_insert($table, $channel, $jadwal, $poli, $dpjp, $antrean, $nomor, $bayar = 1, $tanggal, $ambil = 1, $reservasi = null, $status = 'belum', $jamambil = null)
	{
		$data = array(
			'ID_CHANNEL_DISPLAY' 	=> $channel,
			'IDJADWAL' 				=> $jadwal,
			'ID_RESERVASI' 			=> $reservasi,
			'IDPOLY' 				=> $poli,
			'DPJP' 					=> $dpjp,
			'NOMOR_ANTRIAN' 		=> $nomor,
			'ANTRIAN' 				=> $antrean,
			'TANGGAL' 				=> $tanggal,
			'CREATEDDATE' 			=> datenow(),
			'JAM_AMBIL' 			=> $ambil == 1 ? ($jamambil == null ? datenow() : $jamambil) : null,
			'STATUS' 				=> $ambil == 0 ? 'reservasi' : $status,
			'TASK_ID' 				=> 1,
			'CARA_BAYAR' 			=> $bayar
		);

		return $table->insert($data);
	}

	public function antrian_update($data, $where, $table = null)
	{
		if ($table === null) $table = $this->db->table('antrian_register');
		return $table->where($where)->update($data);
	}

	public function antrian_max($tanggal, $where)
	{
		$lists = $this->db->query("SELECT
			`IDJADWAL`,
			MAX(`NOMOR_ANTRIAN`) AS `NOMOR`
		FROM
			`antrian_register` 
		WHERE `TANGGAL` = '{$tanggal}' {$where}
		GROUP BY `IDJADWAL`")->getResultArray();
		return $lists;
	}

	public function antrian_cek_daftar($where)
	{
		$tanggal = date('Y-m-d');
		$lists = $this->db->query("SELECT
			`antrian`.`ID`,
			`reg`.`IDXDAFTAR`
		FROM
			`antrian_register` AS `antrian`
			JOIN `esirs_rshasta`.`t_pendaftaran` AS `reg` ON `reg`.`ID_ANTREAN` = `antrian`.`ID`
		WHERE `antrian`.`TANGGAL` = '{$tanggal}' {$where}")->getResultArray();
		return $lists;
	}

	public function antrian_cek_daftar_left($where)
	{
		$tanggal = date('Y-m-d');
		$lists = $this->db->query("SELECT
			`antrian`.`ID`,
			`reg`.`IDXDAFTAR`
		FROM
			`antrian_register` AS `antrian`
			LEFT JOIN `esirs_rshasta`.`t_pendaftaran` AS `reg` ON `reg`.`ID_ANTREAN` = `antrian`.`ID`
		WHERE `antrian`.`TANGGAL` = '{$tanggal}' {$where}")->getResultArray();
		return $lists;
	}

	public function antrian_code($poli, $dpjp)
	{
		$lists = $this->db->query("SELECT
			`KODE`
		FROM
			`kode_antrian` 
		WHERE `IDPOLY` = '{$poli}' AND `dpjp` = '{$dpjp}'")->getResultArray();
		return $lists;
	}

	public function panggil_pendaftaran($where)
	{
		$tanggal = date('Y-m-d');
		$lists = $this->db->query("SELECT
			`channel`.`ID`,
			`channel`.`NAME`,
			`channel`.`CODE`,
			`loket`.`ID` as `ID_LOKET`,
			`loket`.`NAME` as `NAME_LOKET`,
			`antrian`.`ID` as `ID_REG`,
			`antrian`.`NOMOR_ANTRIAN` as `NOMOR`,
			`antrian`.`ANTRIAN`,
			`antrian`.`JAM_AMBIL`,
			`antrian`.`JAM_PANGGIL`,
			`antrian`.`SELISIH_VALUE`,
			`antrian`.`IDPOLY`,
			`antrian`.`DPJP`,
			`antrian`.`STATUS`,
			`reg`.`IDXDAFTAR`,
			`pas`.`NAMA` as `NAMAPASIEN`,
			`resv`.`KODE`,
			`dpjp`.`fullname`
		FROM
			`antrian_register` AS `antrian`
			LEFT JOIN `channel_display` AS `channel` ON `channel`.`ID` = `antrian`.`ID_CHANNEL_DISPLAY` 
			LEFT JOIN `loket_register` AS `loket` ON `loket`.`ID` = `antrian`.`ID_LOKET`
			LEFT JOIN `reservasi` AS `resv` ON `resv`.`ID` = `antrian`.`ID_RESERVASI`
			LEFT JOIN `esirs_rshasta`.`t_pendaftaran` AS `reg` ON `reg`.`ID_ANTREAN` = `antrian`.`ID`
			LEFT JOIN `esirs_rshasta`.`m_pasien` AS `pas` ON `reg`.`IDXPASIEN` = `pas`.`ID`
			LEFT JOIN `esirs_rshasta`.`v_alldokter` AS `dpjp` ON `dpjp`.`ID` = `antrian`.`DPJP`
		WHERE `antrian`.`TANGGAL` = '{$tanggal}' {$where} 
		ORDER BY `antrian`.`JAM_AMBIL` ASC LIMIT 2")->getResultArray();
		return $lists;
	}

	public function antrian_done_max($where)
	{
		$tanggal = date('Y-m-d');
		$sql = "
			SELECT antrian.ID_CHANNEL_DISPLAY,
				antrian.ANTRIAN,
				antrian.IDPOLY,
				dpjp.fullname as DPJP,
				antrian.JAM_PANGGIL
			FROM antrian_register antrian
			JOIN esirs_rshasta.t_pendaftaran reg 
				ON reg.ID_ANTREAN = antrian.ID
			LEFT JOIN esirs_rshasta.v_alldokter dpjp 
				ON dpjp.ID = antrian.DPJP
			JOIN (
				SELECT 
					ID_CHANNEL_DISPLAY,
					MAX(JAM_PANGGIL) AS max_jam
				FROM antrian_register
				WHERE TANGGAL = '{$tanggal}'
				GROUP BY ID_CHANNEL_DISPLAY
			) x 
				ON antrian.ID_CHANNEL_DISPLAY = x.ID_CHANNEL_DISPLAY
			AND antrian.JAM_PANGGIL = x.max_jam
			WHERE antrian.TANGGAL = '{$tanggal}' {$where}
		";
		return $this->db->query($sql)->getResultArray();
	}

	public function display_max_panggil($where = '')
	{
		$tanggal = date('Y-m-d');
		$lists = $this->db->query("SELECT
			`antrian`.`ID_LOKET`,
			`antrian`.`TANGGAL`,
			`antrian`.`ANTRIAN`
		FROM
			`antrian_register` AS `antrian` 
		WHERE `antrian`.`TANGGAL` = '{$tanggal}' {$where}
		ORDER BY `antrian`.`CREATEDDATE` DESC LIMIT 1")->getResultArray();
		return $lists;
	}

	public function display_max_panggil_loket()
	{
		$tanggal = date('Y-m-d');
		$lists = $this->db->query("
		SELECT ID_LOKET, ANTRIAN, JAM_PANGGIL AS PANGGIL
		FROM (
			SELECT *,
				ROW_NUMBER() OVER (
					PARTITION BY ID_LOKET 
					ORDER BY JAM_PANGGIL DESC
				) AS rn
			FROM antrian_register
			WHERE TANGGAL = '{$tanggal}'
			AND STATUS = 'terpanggil'
		) x
		WHERE rn = 1
		")->getResultArray();
		return $lists;
	}

	public function log_antrian_insert($table, $idtask, $idantrean = null, $idxdaftar = null, $jenisresep = '', $jamupdated = null, $updatejamstatus = 0)
	{
		if ($idantrean == null) return false;
		$log = $this->db->table('log_task')
			->where('ID_ANTRIAN', $idantrean)
			->where('ID_TASK', $idtask)
			->get()->getRowArray();
		$data = array(
			'IDXDAFTAR' 		=> $idxdaftar,
			'ID_ANTRIAN' 		=> $idantrean,
			'ID_TASK' 			=> $idtask,
			'JENIS_RESEP' 		=> $jenisresep,
			'JAM_UPDATED_EMPTY' => $updatejamstatus ?? 0,
			'CREATED_BY' 		=> session()->get('idp'),
		);
		if (empty($log)) {
			$data['JAM_UPDATED'] = $jamupdated ?? datenow();
			return $table->insert($data);
		} else {
			if ($updatejamstatus == 1) $data['JAM_UPDATED'] = $jamupdated ?? datenow();
			return $table->where('ID', $log['ID'])->update($data);
		}
	}

	public function total_antrian($poli, $dpjp, $where = '')
	{
		$tanggal = date('Y-m-d');
		$lists = $this->db->table('antrian_register a')
			->join('esirs_rshasta.t_pendaftaran b', 'b.ID_ANTREAN = a.ID', 'left')
			->where('a.TANGGAL', $tanggal)
			->where('a.IDPOLY', $poli)
			->where('a.DPJP', $dpjp);
		if ($where != '') $lists->where($where);
		return $lists->countAllResults();
	}
	// e: Antrean Pendaftaran

	// s: Antrean Klinik
	private function _dt_query_panggil_klinik($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*, b.PASIENBARU, b.JAMREG, c.IDPOLY, c.ANTRIAN, c.NOMOR_ANTRIAN, e.NAMA as NAMA_POLI, e.KODE_BPJS as KODE_POLI, d.fullname as NAMA_DPJP, d.KDDOKTER_HFIS as KODE_DPJP, f.TITLE, f.NAMA as PASIEN, g.JAM_MULAI, g.JAM_SELESAI, b.IDXDAFTAR, b.IDXPASIEN,b.IDCARABAYAR')
			->join('antrian_register c', 'c.ID = a.IDREG_ANTRIAN')
			->join('esirs_rshasta.t_pendaftaran b', 'b.ID_ANTREAN = c.ID')
			->join('esirs_rshasta.m_pasien f', 'f.ID = b.IDXPASIEN')
			->join('esirs_rshasta.v_alldokter d', 'd.ID = b.KDDOKTER')
			->join('esirs_rshasta.m_poly e', 'e.ID = b.KDPOLY')
			->join('esirs_rshasta.m_jadwal_dokter g', 'g.ID = c.IDJADWAL');

		if (trim($this->request->getPost('poli')) != '') {
			$this->dt->where('e.ID', $this->request->getPost('poli'));
		}
		if (trim($this->request->getPost('dpjp')) != '') {
			$this->dt->where('d.ID', $this->request->getPost('dpjp'));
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
			foreach ($order as $col => $dir) {
				$this->dt->orderBy($col, $dir);
			}
		}
	}

	public function get_dt_panggil_klinik($tbl, $column_search, $column_order, $order, $addwhere = '')
	{
		$this->_dt_query_panggil_klinik($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_panggil_klinik($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_panggil_klinik($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_panggil_klinik($tbl, $addwhere)
	{
		$hari = dateformatindo(date('Y-m-d'), '13');
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*')
			->join('antrian_register c', 'c.ID = a.IDREG_ANTRIAN')
			->join('esirs_rshasta.t_pendaftaran b', 'b.ID_ANTREAN = c.ID', 'left')
			->join('esirs_rshasta.m_pasien f', 'f.ID = b.IDXPASIEN', 'left')
			->join('esirs_rshasta.v_alldokter d', 'd.ID = c.DPJP')
			->join('esirs_rshasta.m_poly e', 'e.ID = c.IDPOLY')
			->join('esirs_rshasta.m_jadwal_dokter g', 'g.ID = c.IDJADWAL');

		if (trim($this->request->getPost('poli')) != '') {
			$this->builder->where('e.ID', $this->request->getPost('poli'));
		}
		if (trim($this->request->getPost('dpjp')) != '') {
			$this->builder->where('d.ID', $this->request->getPost('dpjp'));
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}

	public function antrian_klinik_farmasi_insert($table, $antrian, $estmulai, $estselesai)
	{
		$data = array(
			'IDREG_ANTRIAN' => $antrian,
			'ESTIMASI_MULAI' => $estmulai,
			'ESTIMASI_SELESAI' => $estselesai,
			'CREATEDDATE' => datenow(),
			'STATUS' => 'belum'
		);

		return $table->insert($data);
	}

	public function antrian_klinik_max($tanggal, $where = '')
	{
		$lists = $this->db->query("SELECT
			`reg`.`IDJADWAL`,
			MAX(`poli`.`ESTIMASI_SELESAI`) as MAX
		FROM
			`antrian_klinik` AS `poli`
			JOIN `antrian_register` AS `reg` ON `reg`.`ID` = `poli`.`IDREG_ANTRIAN`
		WHERE `reg`.`TANGGAL` = '{$tanggal}' {$where}
		GROUP BY `reg`.`IDJADWAL`");

		return $lists->getResultArray();
	}

	public function get_utama_id($table, $id)
	{
		$dbutama = db_connect();
		$lists = $dbutama->table($table)
			->where('ID', $id)
			->get()->getRowArray();
		return $lists;
	}

	public function jadwal_dokter($poli, $dpjp, $tanggal)
	{
		$hari = dateformatindo($tanggal, '13');
		$dbutama = db_connect();
		$lists = $dbutama->table('m_jadwal_dokter')
			->where('HARI', $hari)
			->where('KDPOLY', $poli)
			->where('IDDOKTER', $dpjp)
			->where('STATUSID', 1)->get()->getResultArray();
		return $lists;
	}

	public function update_klinik($poli, $dpjp, $tanggal)
	{
		$lists = $this->db->table('update_antrian_klinik')
			->where('TANGGAL', $tanggal)
			->where('IDPOLY', $poli)
			->where('DPJP', $dpjp)->get()->getResultArray();
		return $lists;
	}

	public function update_klinik_insert($table, $jadwal, $poli, $dpjp, $jkn, $tanggal)
	{
		$sisa = (int) $jadwal[0]['KUOTA_JKN'] + (int) $jadwal[0]['KUOTA_NONJKN'];
		$data = array(
			'IDJADWAL' => $jadwal[0]['ID'],
			'IDPOLY' => $poli,
			'DPJP' => $dpjp,
			'TANGGAL' => $tanggal,
			'TOTAL_ANTRIAN' => 1,
			'SISA_ANTRIAN' => ($sisa - 1) < 0 ? 0 : $sisa - 1,
			'KUOTA_JKN' => $jadwal[0]['KUOTA_JKN'],
			'KUOTA_NONJKN' => $jadwal[0]['KUOTA_NONJKN'],
			'SISA_JKN' => $jkn == 0 ? $jadwal[0]['KUOTA_JKN'] : (($jadwal[0]['KUOTA_JKN'] - 1) < 0 ? 0 : $jadwal[0]['KUOTA_JKN'] - 1),
			'SISA_NONJKN' => $jkn == 0 ? (($jadwal[0]['KUOTA_NONJKN'] - 1) < 0 ? 0 : $jadwal[0]['KUOTA_NONJKN'] - 1) : $jadwal[0]['KUOTA_NONJKN'],
			'CREATEDDATE' => datenow()
		);
		return $table->insert($data);
	}

	public function update_klinik_upd($table, $update, $jkn)
	{
		$data = array(
			'TOTAL_ANTRIAN' => $update[0]['TOTAL_ANTRIAN'] + 1,
			'SISA_ANTRIAN' => ($update[0]['SISA_ANTRIAN'] - 1) < 0 ? 0 : $update[0]['SISA_ANTRIAN'] - 1
		);
		if ($jkn == 0) $data['SISA_NONJKN'] = ($update[0]['SISA_NONJKN'] - 1) < 0 ? 0 : $update[0]['SISA_NONJKN'] - 1;
		else $data['SISA_JKN'] = ($update[0]['SISA_JKN'] - 1) < 0 ? 0 : $update[0]['SISA_JKN'] - 1;
		return $table->where('ID', $update[0]['ID'])->update($data);
	}

	public function update_klinik_cancel($table, $update, $jkn)
	{
		$totalKuota = (int) $update[0]['KUOTA_JKN'] + (int) $update[0]['KUOTA_NONJKN'];
		$data = array(
			'TOTAL_ANTRIAN' => max(0, (int) $update[0]['TOTAL_ANTRIAN'] - 1),
			'SISA_ANTRIAN' => min($totalKuota, (int) $update[0]['SISA_ANTRIAN'] + 1)
		);
		if ($jkn == 0) $data['SISA_NONJKN'] = ($update[0]['SISA_NONJKN'] + 1) > $update[0]['KUOTA_NONJKN'] ? $update[0]['KUOTA_NONJKN'] : $update[0]['SISA_NONJKN'] + 1;
		else $data['SISA_JKN'] = ($update[0]['SISA_JKN'] + 1) > $update[0]['KUOTA_JKN'] ? $update[0]['KUOTA_JKN'] : $update[0]['SISA_JKN'] + 1;
		return $table->where('ID', $update[0]['ID'])->update($data);
	}

	public function panggil_klinik($where)
	{
		$tanggal = date('Y-m-d');
		$lists = $this->db->query("SELECT
			`antrian`.`ID`,
			`antrian`.`IDREG_ANTRIAN`,
			`poli`.`ID` as `ID_POLI`,
			`poli`.`NAMA` as `NAMA_POLI`,
			`dpjp`.`ID` as `ID_DPJP`,
			`dpjp`.`fullname` as `NAMA_DPJP`,
			`antrian_reg`.`ANTRIAN`,
			`antrian`.`JAM_MULAI`,
			`antrian`.`STATUS`,
			`resv`.`KODE`
		FROM
			`antrian_klinik` AS `antrian`
			JOIN `antrian_register` AS `antrian_reg` ON `antrian_reg`.`ID` = `antrian`.`IDREG_ANTRIAN`
			LEFT JOIN `esirs_rshasta`.`t_pendaftaran` AS `reg` ON `reg`.`ID_ANTREAN` = `antrian_reg`.`ID` 
			JOIN `esirs_rshasta`.`m_poly` AS `poli` ON `poli`.`ID` = `antrian_reg`.`IDPOLY`
			JOIN `esirs_rshasta`.`v_alldokter` AS `dpjp` ON `dpjp`.`ID` = `antrian_reg`.`DPJP`
			LEFT JOIN `reservasi` AS `resv` ON `resv`.`ID` = `antrian_reg`.`ID_RESERVASI`
		WHERE `antrian_reg`.`TANGGAL` = '{$tanggal}' {$where} 
		ORDER BY `antrian_reg`.`ANTRIAN` ASC")->getResultArray();
		return $lists;
	}

	public function klinik_display_max($where = '')
	{
		$tanggal = date('Y-m-d');
		$hari = dateformatindo(date('Y-m-d'), '13');
		$lists = $this->db->query("SELECT
			`klinik`.*,
			`poli`.`NAMA` as NAMAPOLY,
			`dpjp`.`fullname` as NAMADPJP,
			`register`.`ANTRIAN`,
			`jadwal`.`JAM_MULAI`,
			`jadwal`.`JAM_SELESAI`,
			`update`.`TOTAL_ANTRIAN`,
			`update`.`SISA_ANTRIAN`
		FROM
			`antrian_klinik` AS `klinik`
			JOIN (
				SELECT 
					`ak`.`ID`,
					`ar`.`IDPOLY`,
					`ar`.`DPJP`,
					`ak`.`JAM_PANGGIL` AS `MAXPANGGIL`
				FROM `antrian_klinik` AS `ak`
					JOIN `antrian_register` AS `ar` ON `ak`.`IDREG_ANTRIAN` = `ar`.`ID`
				WHERE `ar`.`TANGGAL` = '{$tanggal}'
					AND `ak`.`JAM_PANGGIL` = (
						SELECT MAX(`a2`.`JAM_PANGGIL`)
						FROM `antrian_klinik` `a2`
							JOIN `antrian_register` `ar2` ON `a2`.`IDREG_ANTRIAN` = `ar2`.`ID`
						WHERE `ar2`.`TANGGAL` = '{$tanggal}'
							AND `ar2`.`IDPOLY` = `ar`.`IDPOLY`
							AND `ar2`.`DPJP` = `ar`.`DPJP`
					)
			) AS `max` ON `max`.`ID` = `klinik`.`ID`
			JOIN `antrian_register` AS `register` ON `register`.`ID` = `klinik`.`IDREG_ANTRIAN`
			JOIN `esirs_rshasta`.`m_poly` AS `poli` ON `poli`.`ID` = `register`.`IDPOLY`
			JOIN `esirs_rshasta`.`v_alldokter` AS `dpjp` ON `dpjp`.`ID` = `register`.`DPJP`
			JOIN `esirs_rshasta`.`m_jadwal_dokter` AS `jadwal` ON `dpjp`.`ID` = `jadwal`.`IDDOKTER` AND `poli`.`ID` = `jadwal`.`KDPOLY` AND `jadwal`.`HARI` = '{$hari}' AND `jadwal`.`STATUSID` = '1'
			LEFT JOIN `update_antrian_klinik` AS `update` ON `dpjp`.`ID` = `update`.`DPJP` AND `poli`.`ID` = `update`.`IDPOLY` AND `update`.`TANGGAL` = '{$tanggal}'
		WHERE `klinik`.`STATUS` = 'terpanggil' {$where}
		ORDER BY `klinik`.`JAM_PANGGIL` DESC")->getResultArray();
		return $lists;
	}
	// e: Antrean Klinik

	// s: Antrean Farmasi
	public function panggil_farmasi($where)
	{
		$tanggal = date('Y-m-d');
		$lists = $this->db->query("SELECT
			`antrian`.`ID`,
			`antrian`.`IDREG_ANTRIAN`,
			`poli`.`ID` as `ID_POLI`,
			`poli`.`NAMA` as `NAMA_POLI`,
			`dpjp`.`ID` as `ID_DPJP`,
			`dpjp`.`fullname` as `NAMA_DPJP`,
			`antrian_reg`.`ANTRIAN`,
			`antrian`.`JAM_MULAI`,
			`antrian`.`STATUS`,
			`resv`.`KODE`
		FROM
			`antrian_farmasi` AS `antrian`
			JOIN `antrian_register` AS `antrian_reg` ON `antrian_reg`.`ID` = `antrian`.`IDREG_ANTRIAN`
			LEFT JOIN `esirs_rshasta`.`t_pendaftaran` AS `reg` ON `reg`.`ID_ANTREAN` = `antrian_reg`.`ID` 
			JOIN `esirs_rshasta`.`m_poly` AS `poli` ON `poli`.`ID` = `antrian_reg`.`IDPOLY`
			JOIN `esirs_rshasta`.`v_alldokter` AS `dpjp` ON `dpjp`.`ID` = `antrian_reg`.`DPJP`
			LEFT JOIN `reservasi` AS `resv` ON `resv`.`ID` = `antrian_reg`.`ID_RESERVASI`
		WHERE `antrian_reg`.`TANGGAL` = '{$tanggal}' {$where} 
		ORDER BY `antrian_reg`.`ANTRIAN` ASC")->getResultArray();
		return $lists;
	}

	public function farmasi_display($where = '')
	{
		$tanggal = date('Y-m-d');
		$hari = dateformatindo(date('Y-m-d'), '13');
		$lists = $this->db->query("SELECT
			`farmasi`.*,
			`poli`.`NAMA` as NAMAPOLY,
			`dpjp`.`fullname` as NAMADPJP,
			`register`.`ANTRIAN`,
			`jadwal`.`JAM_MULAI`,
			`jadwal`.`JAM_SELESAI`,
			`pasien`.`NAMA` as NAMAPASIEN,
			`update`.`TOTAL_ANTRIAN`,
			`update`.`TOTAL_NONRACIK`,
			`update`.`TOTAL_RACIK`
		FROM
			(
				SELECT `af`.`ID`
				FROM `antrian_farmasi` AS `af`
					JOIN `antrian_register` AS `ar` ON `ar`.`ID` = `af`.`IDREG_ANTRIAN`
				WHERE `ar`.`TANGGAL` = '{$tanggal}' AND `af`.`STATUS` = 'terpanggil' {$where}
				ORDER BY `af`.`JAM_PANGGIL` DESC
				LIMIT 4
			) AS `lastcall`
			JOIN `antrian_farmasi` AS `farmasi` ON `farmasi`.`ID` = `lastcall`.`ID`
			JOIN `antrian_register` AS `register` ON `register`.`ID` = `farmasi`.`IDREG_ANTRIAN`
			JOIN `esirs_rshasta`.`t_pendaftaran` AS `reg` ON `reg`.`ID_ANTREAN` = `register`.`ID`
			JOIN `esirs_rshasta`.`m_pasien` AS `pasien` ON `pasien`.`ID` = `reg`.`IDXPASIEN`
			JOIN `esirs_rshasta`.`m_poly` AS `poli` ON `poli`.`ID` = `register`.`IDPOLY`
			JOIN `esirs_rshasta`.`v_alldokter` AS `dpjp` ON `dpjp`.`ID` = `register`.`DPJP`
			JOIN `esirs_rshasta`.`m_jadwal_dokter` AS `jadwal` ON `dpjp`.`ID` = `jadwal`.`IDDOKTER` AND `poli`.`ID` = `jadwal`.`KDPOLY` AND `jadwal`.`HARI` = '{$hari}' AND `jadwal`.`STATUSID` = '1'
			LEFT JOIN `update_antrian_farmasi` AS `update` ON `update`.`TANGGAL` = '{$tanggal}'
		ORDER BY `farmasi`.`JAM_PANGGIL` DESC")->getResultArray();
		return $lists;
	}

	public function updateantrian_farmasi($tanggal, $jenisresep = 'non racikan')
	{
		$tgl = date_saveto_db($tanggal, 1);
		$antrian = $this->db->table('update_antrian_farmasi')->where('TANGGAL', $tgl)->get()->getRowArray();
		if (empty($antrian)) {
			$totalnonracik = $jenisresep === 'non racikan' ? 1 : 0;
			$totalracik = $jenisresep === 'non racikan' ? 0 : 1;
			$data = [
				'TANGGAL' 			=> $tgl,
				'TOTAL_ANTRIAN' 	=> 1,
				'TOTAL_NONRACIK' 	=> $totalnonracik,
				'TOTAL_RACIK' 		=> $totalracik,
				'CREATEDDATE' 		=> date('Y-m-d H:i:s'),
			];
			return $this->db->table('update_antrian_farmasi')->insert($data);
		} else {
			$data['TOTAL_ANTRIAN'] = $antrian['TOTAL_ANTRIAN'] + 1;
			if ($jenisresep === 'non racikan') $data['TOTAL_NONRACIK'] = $antrian['TOTAL_NONRACIK'] + 1;
			else $data['TOTAL_RACIK'] = $antrian['TOTAL_RACIK'] + 1;
			return $this->db->table('update_antrian_farmasi')->where('ID', $antrian['ID'])->update($data);
		}
	}

	// e: Antrean Farmasi

	// s: Setting
	public function setting_insert($table)
	{

		$url = trim($this->request->getPost('txtlink'));
		$parsedUrl = parse_url($url);
		if (isset($parsedUrl['query'])) {
			parse_str($parsedUrl['query'], $queryParams);
			if (isset($queryParams['v'])) {
				$videoId = $queryParams['v'];
			} else {
				return [
					'status' => false,
					'message' => "Parameter 'v' not found in the URL."
				];
			}
		} else {
			return [
				'status' => false,
				'message' => "Invalid URL format."
			];
		}

		$data = array(
			'SOURCE_VIDEO' => $url,
			'VIDEOID' => $videoId,
			'CREATEDDATE' => datenow(),
			'CREATEDBY' => session()->get('idp'),
			'STATUSID' => 1
		);
		$builder = $this->db->table($table);
		$builder->insert($data);

		return [
			'status' => true
		];
	}

	public function setting_upd($table, $id)
	{
		$url = trim($this->request->getPost('txtlink'));
		$parsedUrl = parse_url($url);
		if (isset($parsedUrl['query'])) {
			parse_str($parsedUrl['query'], $queryParams);
			if (isset($queryParams['v'])) {
				$videoId = $queryParams['v'];
			} else {
				return [
					'status' => false,
					'message' => "Parameter 'v' not found in the URL."
				];
			}
		} else {
			return [
				'status' => false,
				'message' => "Invalid URL format."
			];
		}

		$data = array('SOURCE_VIDEO' => $url, 'VIDEOID' => $videoId);
		$builder = $this->db->table($table);
		$builder->where('ID', $id);
		$builder->update($data);

		return [
			'status' => true
		];
	}

	public function setting_del($table, $id)
	{
		$db = db_connect('dbantrian');
		$builder = $db->table($table);
		$builder->where('ID', $id);
		$builder->update(['STATUSID' => 0]);
		if ($db->affectedRows() === 0) {
			return [
				'status' => false,
				'message' => 'Gagal menghapus data atau data tidak berubah.'
			];
		}

		return [
			'status' => true,
		];
	}
	// e: Setting

	// s: Master
	private function _dt_query_kode($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*, b.NAMA, c.fullname')
			->join('esirs_rshasta.m_poly b', 'b.ID = a.IDPOLY', 'left')
			->join('esirs_rshasta.v_alldokter c', 'c.ID = a.DPJP', 'left');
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

	public function get_dt_kode($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_kode($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_kode($tbl, $column_search, $column_order, $order, $addwhere)
	{

		$this->_dt_query_kode($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_kode($tbl, $addwhere)
	{
		$this->builder = $this->db->table($tbl);
		$this->builder->join('esirs_rshasta.m_poly b', 'b.ID = a.IDPOLY')
			->join('esirs_rshasta.v_alldokter c', 'c.ID = a.DPJP');
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}

	public function qkodeantrian($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from kode_antrian order by ID ASC");
		} else {
			$q = $this->db->query("select * from kode_antrian where ID='" . $id . "' LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function kodeantrian_insert()
	{
		$fpost = $this->request->getPost();
		$kode = trim(@$fpost['txtkode']);
		$poli = trim(@$fpost['selpoli']);
		$dpjp = trim(@$fpost['seldpjp']);

		$cek = $this->cek_dup($kode, $poli, $dpjp);

		if (!$cek['status']) {
			return [
				'status' => false,
				'message' => $cek['message']
			];
		}

		$data = array(
			'KODE' => $kode,
			'IDPOLY' => $poli,
			'DPJP' => $dpjp,
		);

		$this->db->table('kode_antrian')->insert($data);

		return [
			'status' => true,
		];
	}
	public function kodeantrian_upd($id)
	{
		$fpost = $this->request->getPost();
		$kode = trim(@$fpost['txtkode']);
		$poli = trim(@$fpost['selpoli']);
		$dpjp = trim(@$fpost['seldpjp']);

		$cek = $this->cek_dup($kode, $poli, $dpjp, $id);

		if (!$cek['status']) {
			return [
				'status' => false,
				'message' => $cek['message']
			];
		}

		$data = [
			'KODE' => $kode,
			'IDPOLY' => $poli,
			'DPJP' => $dpjp,
		];

		$this->db->table('kode_antrian')->where('ID', $id)->update($data);

		return [
			'status' => true,
		];
	}

	public function cek_dup($kode, $poli, $dpjp, $id = 0)
	{
		$builderKode = $this->db->table('kode_antrian')
			->where('KODE', $kode)
			->where('STATUSID', 1);
		if ($id != 0) {
			$builderKode->where('ID !=', $id);
		}
		if ($builderKode->countAllResults() > 0) {
			return [
				'status' => false,
				'message' => 'Kode sudah terpakai.'
			];
		}

		$builderDup = $this->db->table('kode_antrian')
			->where('IDPOLY', $poli)
			->where('DPJP', $dpjp)
			->where('STATUSID', 1);
		if ($id != 0) {
			$builderDup->where('ID !=', $id);
		}
		if ($builderDup->countAllResults() > 0) {
			return [
				'status' => false,
				'message' => 'Poli & DPJP tersebut sudah memiliki kode antrian.'
			];
		}

		return [
			'status' => true
		];
	}

	public function kodeantrian_del($id)
	{
		$db = db_connect('dbantrian');
		$builder = $db->table('kode_antrian');
		$builder->where('ID', $id);
		$builder->update(['STATUSID' => 0]);
		if ($db->affectedRows() === 0) {
			return [
				'status' => false,
				'message' => 'Gagal menghapus data atau data tidak berubah.'
			];
		}

		return [
			'status' => true,
		];
	}
	// e: Master

	// s: Monitoring Waktu Antrean
	private function _dt_query_waktuantrean($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->db->table($tbl);
		$this->dt->select("
			d.IDXDAFTAR,
			d.TGLREG,
			d.JAMREG,
			d.NOMR,
			p.NAMA,
			p.NOKTP,
			b.NAMA AS CARABAYAR,
			k.NAMA AS POLY,
			a.ID AS IDANTREAN,
			a.ANTRIAN,
			d.ID_ANTREAN,
			d.NO_ANTREAN,
			d.IDCARABAYAR,
			d.NO_SEP,
			bvl.CREATED_AT as INSERT_SEP_BPJS,
			r.KODE AS BOOKING,
			r.SEND_ANTROL_JKN AS ANTREAN_STATUS,
			r.ERROR AS ANTREAN_ERROR,
			r.CREATEDDATE AS ANTREAN_CREATE,
			r.SEND_DATE AS ANTREAN_SEND,
			a.TASK_ID AS TASK_LAST,
			t1.IS_SYNC as T1_STATUS,
			t1.JAM_UPDATED AS TASK_1_UPDATE,
			t1.SEND_DATE AS TASK_1_SEND,
			t1.ERROR AS T1_ERROR,
			t2.IS_SYNC as T2_STATUS,
			t2.JAM_UPDATED AS TASK_2_UPDATE,
			t2.SEND_DATE AS TASK_2_SEND,
			t2.ERROR AS T2_ERROR,
			t3.IS_SYNC as T3_STATUS,
			t3.JAM_UPDATED AS TASK_3_UPDATE,
			t3.SEND_DATE AS TASK_3_SEND,
			t3.ERROR AS T3_ERROR,
			t4.IS_SYNC as T4_STATUS,
			t4.JAM_UPDATED AS TASK_4_UPDATE,
			t4.SEND_DATE AS TASK_4_SEND,
			t4.ERROR AS T4_ERROR,
			t5.IS_SYNC as T5_STATUS,
			t5.JAM_UPDATED AS TASK_5_UPDATE,
			t5.SEND_DATE AS TASK_5_SEND,
			t5.ERROR AS T5_ERROR,
			t6.IS_SYNC as T6_STATUS,
			t6.JAM_UPDATED AS TASK_6_UPDATE,
			t6.SEND_DATE AS TASK_6_SEND,
			t6.ERROR AS T6_ERROR,
			t7.IS_SYNC as T7_STATUS,
			t7.JAM_UPDATED AS TASK_7_UPDATE,
			t7.SEND_DATE AS TASK_7_SEND,
			t7.ERROR AS T7_ERROR")
			->join('esirs_rshasta.m_pasien p', 'p.ID = d.IDXPASIEN', 'left')
			->join('esirs_rshasta.m_carabayar b', 'b.ID = d.IDCARABAYAR', 'left')
			->join('esirs_rshasta.m_poly k', 'k.ID = d.KDPOLY', 'left')
			->join('antrian_register a', 'd.ID_ANTREAN = a.ID', 'left')
			->join('reservasi r', 'r.ID = a.ID_RESERVASI', 'left')
			->join('log_task t1', 't1.ID_ANTRIAN = a.ID AND t1.ID_TASK = 1', 'left')
			->join('log_task t2', 't2.ID_ANTRIAN = a.ID AND t2.ID_TASK = 2', 'left')
			->join('log_task t3', 't3.ID_ANTRIAN = a.ID AND t3.ID_TASK = 3', 'left')
			->join('log_task t4', 't4.ID_ANTRIAN = a.ID AND t4.ID_TASK = 4', 'left')
			->join('log_task t5', 't5.ID_ANTRIAN = a.ID AND t5.ID_TASK = 5', 'left')
			->join('log_task t6', 't6.ID_ANTRIAN = a.ID AND t6.ID_TASK = 6', 'left')
			->join('log_task t7', 't7.ID_ANTRIAN = a.ID AND t7.ID_TASK = 7', 'left')
			->join('esirs_rshasta.bpjs_vclaim_log bvl', 'bvl.NO_SEP = d.NO_SEP AND bvl.IS_SUCCESS = 1 AND bvl.ENDPOINT = "SEP/2.0/insert"', 'left');

		if ($this->request->getPost('tglmulai') != '' && $this->request->getPost('tglakhir') != '') {
			$tglMulai = date_saveto_db($this->request->getPost('tglmulai'), 1);
			$tglAkhir = date_saveto_db($this->request->getPost('tglakhir'), 1);
			$this->dt->where('d.TGLREG >=', $tglMulai);
			$this->dt->where('d.TGLREG <=', $tglAkhir);
		}
		if (trim($this->request->getPost('carabayar') ?? '') != '') {
			$this->dt->where('d.IDCARABAYAR', $this->request->getPost('carabayar'));
		}
		$this->applyWaktuAntreanSyncFilter($this->dt);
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

	public function get_dt_waktuantrean($tbl, $column_search, $column_order, $order, $addwhere = '')
	{
		$this->_dt_query_waktuantrean($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_waktuantrean($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_waktuantrean($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_waktuantrean($tbl, $addwhere)
	{
		$this->builder = $this->db->table($tbl)
			->join('esirs_rshasta.m_pasien p', 'p.ID = d.IDXPASIEN', 'left')
			->join('esirs_rshasta.m_carabayar b', 'b.ID = d.IDCARABAYAR', 'left')
			->join('esirs_rshasta.m_poly k', 'k.ID = d.KDPOLY', 'left')
			->join('antrian_register a', 'd.ID_ANTREAN = a.ID', 'left')
			->join('reservasi r', 'r.ID = a.ID_RESERVASI', 'left')
			->join('log_task t1', 't1.ID_ANTRIAN = a.ID AND t1.ID_TASK = 1', 'left')
			->join('log_task t2', 't2.ID_ANTRIAN = a.ID AND t2.ID_TASK = 2', 'left')
			->join('log_task t3', 't3.ID_ANTRIAN = a.ID AND t3.ID_TASK = 3', 'left')
			->join('log_task t4', 't4.ID_ANTRIAN = a.ID AND t4.ID_TASK = 4', 'left')
			->join('log_task t5', 't5.ID_ANTRIAN = a.ID AND t5.ID_TASK = 5', 'left')
			->join('log_task t6', 't6.ID_ANTRIAN = a.ID AND t6.ID_TASK = 6', 'left')
			->join('log_task t7', 't7.ID_ANTRIAN = a.ID AND t7.ID_TASK = 7', 'left');

		if ($this->request->getPost('tglmulai') != '' && $this->request->getPost('tglakhir') != '') {
			$tglMulai = date_saveto_db($this->request->getPost('tglmulai'), 1);
			$tglAkhir = date_saveto_db($this->request->getPost('tglakhir'), 1);

			$this->builder->where('d.TGLREG >=', $tglMulai);
			$this->builder->where('d.TGLREG <=', $tglAkhir);
		}
		if (trim($this->request->getPost('carabayar') ?? '') != '') {
			$this->builder->where('d.IDCARABAYAR', $this->request->getPost('carabayar'));
		}
		$this->applyWaktuAntreanSyncFilter($this->builder);

		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}

	public function get_waktuantrean_stats($tbl, $addwhere)
	{
		$builder = $this->db->table($tbl)
			->join('esirs_rshasta.m_pasien p', 'p.ID = d.IDXPASIEN', 'left')
			->join('esirs_rshasta.m_carabayar b', 'b.ID = d.IDCARABAYAR', 'left')
			->join('esirs_rshasta.m_poly k', 'k.ID = d.KDPOLY', 'left')
			->join('antrian_register a', 'd.ID_ANTREAN = a.ID', 'left')
			->join('reservasi r', 'r.ID = a.ID_RESERVASI', 'left')
			->join('log_task t1', 't1.ID_ANTRIAN = a.ID AND t1.ID_TASK = 1', 'left')
			->join('log_task t2', 't2.ID_ANTRIAN = a.ID AND t2.ID_TASK = 2', 'left')
			->join('log_task t3', 't3.ID_ANTRIAN = a.ID AND t3.ID_TASK = 3', 'left')
			->join('log_task t4', 't4.ID_ANTRIAN = a.ID AND t4.ID_TASK = 4', 'left')
			->join('log_task t5', 't5.ID_ANTRIAN = a.ID AND t5.ID_TASK = 5', 'left')
			->join('log_task t6', 't6.ID_ANTRIAN = a.ID AND t6.ID_TASK = 6', 'left')
			->join('log_task t7', 't7.ID_ANTRIAN = a.ID AND t7.ID_TASK = 7', 'left');

		if ($this->request->getPost('tglmulai') != '' && $this->request->getPost('tglakhir') != '') {
			$tglMulai = date_saveto_db($this->request->getPost('tglmulai'), 1);
			$tglAkhir = date_saveto_db($this->request->getPost('tglakhir'), 1);
			$builder->where('d.TGLREG >=', $tglMulai);
			$builder->where('d.TGLREG <=', $tglAkhir);
		}
		if (trim($this->request->getPost('carabayar') ?? '') != '') {
			$builder->where('d.IDCARABAYAR', $this->request->getPost('carabayar'));
		}
		$this->applyWaktuAntreanSyncFilter($builder);

		// Apply search filter if search value is present
		$i = 0;
		$column_search = ['p.NAMA', 'k.NAMA', 'b.NAMA', 'd.TGLREG', 'a.ANTRIAN', 'r.KODE'];
		foreach ($column_search as $item) {
			if (!empty($this->request->getPost('search')['value'])) {
				if ($i === 0) {
					$builder->groupStart();
					$builder->like($item, $this->request->getPost('search')['value']);
				} else {
					$builder->orLike($item, $this->request->getPost('search')['value']);
				}
				if (count($column_search) - 1 == $i)
					$builder->groupEnd();
			}
			$i++;
		}

		if ($addwhere != '') {
			$builder->where($addwhere);
		}

		$select = "
			COUNT(*) as total_rows,
			SUM(CASE WHEN r.KODE IS NOT NULL AND r.KODE != '' THEN 1 ELSE 0 END) as booking_total,
			SUM(CASE WHEN r.KODE IS NOT NULL AND r.KODE != '' AND r.SEND_ANTROL_JKN = '1' THEN 1 ELSE 0 END) as booking_sukses,
			SUM(CASE WHEN r.KODE IS NOT NULL AND r.KODE != '' AND (r.SEND_ANTROL_JKN = '0' OR r.SEND_ANTROL_JKN IS NULL) AND r.ERROR IS NOT NULL AND r.ERROR != '' THEN 1 ELSE 0 END) as booking_gagal,
			SUM(CASE WHEN r.KODE IS NOT NULL AND r.KODE != '' AND (r.SEND_ANTROL_JKN = '0' OR r.SEND_ANTROL_JKN IS NULL) AND (r.ERROR IS NULL OR r.ERROR = '') THEN 1 ELSE 0 END) as booking_belum_sync,
			SUM(CASE WHEN r.KODE IS NULL OR r.KODE = '' THEN 1 ELSE 0 END) as booking_tidak_ada
		";

		for ($j = 1; $j <= 7; $j++) {
			$select .= ",
				SUM(CASE WHEN t{$j}.IS_SYNC IS NOT NULL THEN 1 ELSE 0 END) as t{$j}_total,
				SUM(CASE WHEN t{$j}.IS_SYNC = '1' THEN 1 ELSE 0 END) as t{$j}_sukses,
				SUM(CASE WHEN t{$j}.IS_SYNC = '0' AND t{$j}.ERROR IS NOT NULL AND t{$j}.ERROR != '' THEN 1 ELSE 0 END) as t{$j}_gagal,
				SUM(CASE WHEN t{$j}.IS_SYNC = '0' AND (t{$j}.ERROR IS NULL OR t{$j}.ERROR = '') THEN 1 ELSE 0 END) as t{$j}_belum_sync
			";
		}

		$builder->select($select);
		return $builder->get()->getRowArray();
	}


	private function applyWaktuAntreanSyncFilter($builder)
	{
		$status = trim($this->request->getPost('statussync') ?? '');
		if ($status === 'sukses') {
			$builder->where('r.SEND_ANTROL_JKN', '1');
		} elseif ($status === 'gagal') {
			$builder->groupStart()
				->where('r.SEND_ANTROL_JKN !=', '1')
				->orWhere('r.SEND_ANTROL_JKN IS NULL', null, false)
				->groupEnd();
		}
	}

	public function get_waktuantrean_bridge_logs($tglMulai, $tglAkhir, $carabayar = '')
	{
		$builder = $this->db->table('esirs_rshasta.t_pendaftaran d')
			->select("
				d.IDXDAFTAR,
				d.TGLREG,
				d.NOMR,
				p.NAMA,
				k.NAMA AS POLY,
				b.NAMA AS CARABAYAR,
				a.ANTRIAN,
				r.KODE AS BOOKING,
				r.SEND_ANTROL_JKN AS RESERVASI_SYNC,
				r.ERROR AS RESERVASI_ERROR,
				r.PAYLOAD AS RESERVASI_PAYLOAD,
				r.RESPONSE AS RESERVASI_RESPONSE,
				r.SEND_DATE AS RESERVASI_SEND,
				t1.IS_SYNC AS T1_SYNC,
				t1.ERROR AS T1_ERROR,
				t1.PAYLOAD AS T1_PAYLOAD,
				t1.RESPONSE AS T1_RESPONSE,
				t1.SEND_DATE AS T1_SEND,
				t2.IS_SYNC AS T2_SYNC,
				t2.ERROR AS T2_ERROR,
				t2.PAYLOAD AS T2_PAYLOAD,
				t2.RESPONSE AS T2_RESPONSE,
				t2.SEND_DATE AS T2_SEND,
				t3.IS_SYNC AS T3_SYNC,
				t3.ERROR AS T3_ERROR,
				t3.PAYLOAD AS T3_PAYLOAD,
				t3.RESPONSE AS T3_RESPONSE,
				t3.SEND_DATE AS T3_SEND,
				t4.IS_SYNC AS T4_SYNC,
				t4.ERROR AS T4_ERROR,
				t4.PAYLOAD AS T4_PAYLOAD,
				t4.RESPONSE AS T4_RESPONSE,
				t4.SEND_DATE AS T4_SEND,
				t5.IS_SYNC AS T5_SYNC,
				t5.ERROR AS T5_ERROR,
				t5.PAYLOAD AS T5_PAYLOAD,
				t5.RESPONSE AS T5_RESPONSE,
				t5.SEND_DATE AS T5_SEND,
				t6.IS_SYNC AS T6_SYNC,
				t6.ERROR AS T6_ERROR,
				t6.PAYLOAD AS T6_PAYLOAD,
				t6.RESPONSE AS T6_RESPONSE,
				t6.SEND_DATE AS T6_SEND,
				t7.IS_SYNC AS T7_SYNC,
				t7.ERROR AS T7_ERROR,
				t7.PAYLOAD AS T7_PAYLOAD,
				t7.RESPONSE AS T7_RESPONSE,
				t7.SEND_DATE AS T7_SEND
			")
			->join('esirs_rshasta.m_pasien p', 'p.ID = d.IDXPASIEN', 'left')
			->join('esirs_rshasta.m_carabayar b', 'b.ID = d.IDCARABAYAR', 'left')
			->join('esirs_rshasta.m_poly k', 'k.ID = d.KDPOLY', 'left')
			->join('antrian_register a', 'd.ID_ANTREAN = a.ID', 'left')
			->join('reservasi r', 'r.ID = a.ID_RESERVASI', 'left')
			->join('log_task t1', 't1.ID_ANTRIAN = a.ID AND t1.ID_TASK = 1', 'left')
			->join('log_task t2', 't2.ID_ANTRIAN = a.ID AND t2.ID_TASK = 2', 'left')
			->join('log_task t3', 't3.ID_ANTRIAN = a.ID AND t3.ID_TASK = 3', 'left')
			->join('log_task t4', 't4.ID_ANTRIAN = a.ID AND t4.ID_TASK = 4', 'left')
			->join('log_task t5', 't5.ID_ANTRIAN = a.ID AND t5.ID_TASK = 5', 'left')
			->join('log_task t6', 't6.ID_ANTRIAN = a.ID AND t6.ID_TASK = 6', 'left')
			->join('log_task t7', 't7.ID_ANTRIAN = a.ID AND t7.ID_TASK = 7', 'left')
			->where('d.TGLREG >=', $tglMulai)
			->where('d.TGLREG <=', $tglAkhir)
			->where('d.BATAL', '0')
			->where('k.JENISPOLY', '3')
			->where('k.KODE_BPJS !=', 'IRM')
			->groupStart()
			->where('r.PAYLOAD IS NOT NULL', null, false)
			->orWhere('r.RESPONSE IS NOT NULL', null, false)
			->orWhere('t1.PAYLOAD IS NOT NULL', null, false)
			->orWhere('t1.RESPONSE IS NOT NULL', null, false)
			->orWhere('t2.PAYLOAD IS NOT NULL', null, false)
			->orWhere('t2.RESPONSE IS NOT NULL', null, false)
			->orWhere('t3.PAYLOAD IS NOT NULL', null, false)
			->orWhere('t3.RESPONSE IS NOT NULL', null, false)
			->orWhere('t4.PAYLOAD IS NOT NULL', null, false)
			->orWhere('t4.RESPONSE IS NOT NULL', null, false)
			->orWhere('t5.PAYLOAD IS NOT NULL', null, false)
			->orWhere('t5.RESPONSE IS NOT NULL', null, false)
			->orWhere('t6.PAYLOAD IS NOT NULL', null, false)
			->orWhere('t6.RESPONSE IS NOT NULL', null, false)
			->orWhere('t7.PAYLOAD IS NOT NULL', null, false)
			->orWhere('t7.RESPONSE IS NOT NULL', null, false)
			->groupEnd()
			->orderBy('d.TGLREG', 'DESC')
			->orderBy('p.NAMA', 'ASC');

		if (trim($carabayar) != '') {
			$builder->where('d.IDCARABAYAR', $carabayar);
		}

		return $builder->get()->getResult();
	}

	public function get_waktuantrean_bridge_history($tglMulai, $tglAkhir, $carabayar = '')
	{
		$carabayarSql = trim($carabayar) === '' ? '' : ' AND d.IDCARABAYAR = ?';
		$baseSelect = "
			d.IDXDAFTAR, d.TGLREG, d.NOMR, p.NAMA, k.NAMA AS POLY,
			b.NAMA AS CARABAYAR, a.ANTRIAN, r.KODE AS BOOKING";

		$sql = "
			SELECT {$baseSelect}, 'Reservasi' AS SOURCE_LABEL,
				h.PAYLOAD, h.RESPONSE, h.SEND_DATE, h.IS_SYNC, h.ERROR, h.CREATED_AT
			FROM log_reservasi_bridge h
			JOIN reservasi r ON r.ID = h.ID_RESERVASI
			LEFT JOIN antrian_register a ON a.ID_RESERVASI = r.ID
			LEFT JOIN esirs_rshasta.t_pendaftaran d ON d.ID_ANTREAN = a.ID
			LEFT JOIN esirs_rshasta.m_pasien p ON p.ID = d.IDXPASIEN
			LEFT JOIN esirs_rshasta.m_carabayar b ON b.ID = d.IDCARABAYAR
			LEFT JOIN esirs_rshasta.m_poly k ON k.ID = d.KDPOLY
			WHERE d.TGLREG >= ? AND d.TGLREG <= ? AND d.BATAL = '0'
				AND k.JENISPOLY = '3' AND k.KODE_BPJS != 'IRM'{$carabayarSql}
			UNION ALL
			SELECT {$baseSelect}, CONCAT('Task ', t.ID_TASK) AS SOURCE_LABEL,
				h.PAYLOAD, h.RESPONSE, h.SEND_DATE, h.IS_SYNC, h.ERROR, h.CREATED_AT
			FROM log_task_bridge h
			JOIN log_task t ON t.ID = h.ID_LOG_TASK
			JOIN antrian_register a ON a.ID = t.ID_ANTRIAN
			LEFT JOIN reservasi r ON r.ID = a.ID_RESERVASI
			LEFT JOIN esirs_rshasta.t_pendaftaran d ON d.ID_ANTREAN = a.ID
			LEFT JOIN esirs_rshasta.m_pasien p ON p.ID = d.IDXPASIEN
			LEFT JOIN esirs_rshasta.m_carabayar b ON b.ID = d.IDCARABAYAR
			LEFT JOIN esirs_rshasta.m_poly k ON k.ID = d.KDPOLY
			WHERE d.TGLREG >= ? AND d.TGLREG <= ? AND d.BATAL = '0'
				AND k.JENISPOLY = '3' AND k.KODE_BPJS != 'IRM'{$carabayarSql}
			ORDER BY CREATED_AT DESC";

		$params = [$tglMulai, $tglAkhir];
		if ($carabayarSql !== '') $params[] = $carabayar;
		$params[] = $tglMulai;
		$params[] = $tglAkhir;
		if ($carabayarSql !== '') $params[] = $carabayar;

		return $this->db->query($sql, $params)->getResult();
	}
	// e: Monitoring Waktu Antrean

	// s: Antrean Pasien Booking
	private function _dt_query_antreanpasienbook($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*, b.ANTRIAN,
				COALESCE(lt_last.TASK_LAST, 0) AS TASK_LAST,
				(CASE WHEN a.STATUS = \'cancel\' THEN \'Dibatalkan\' ELSE COALESCE(ti.STATUS, \'Belum diproses\') END) AS TASK_STATUS,
				c.NAMA AS NAMAPOLY, c.KODE_BPJS AS KODEPOLY,
				d.fullname AS NAMADPJP, d.KDDOKTER_HFIS AS KODEDPJP, e.HARI, e.JAM_MULAI, e.JAM_SELESAI,
				f.ESTIMASI_MULAI, f.ESTIMASI_SELESAI, g.NOKTP', false)
			->join('antrian_register b', 'b.ID_RESERVASI = a.ID')
			->join('(SELECT ID_ANTRIAN, MAX(ID_TASK) AS TASK_LAST FROM log_task GROUP BY ID_ANTRIAN) lt_last', 'lt_last.ID_ANTRIAN = b.ID', 'left', false)
			->join('task_id ti', 'ti.ID = lt_last.TASK_LAST', 'left')
			->join('esirs_rshasta.m_poly c', 'c.ID = b.IDPOLY')
			->join('esirs_rshasta.v_alldokter d', 'd.ID = b.DPJP')
			->join('esirs_rshasta.m_jadwal_dokter e', 'e.ID = a.IDJADWAL')
			->join('esirs_rshasta.m_pasien g', 'g.ID = a.IDXPASIEN')
			->join('antrian_klinik f', 'f.IDREG_ANTRIAN = b.ID');
		if ($this->request->getPost('tanggal') != '') {
			$this->dt->where('a.TANGGAL =', date_saveto_db($this->request->getPost('tanggal'), 1));
		}
		if ($this->request->getPost('poli') != '') {
			$this->dt->where('c.ID =', $this->request->getPost('poli'));
		}
		if ($this->request->getPost('dpjp') != '') {
			$this->dt->where('d.ID =', $this->request->getPost('dpjp'));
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

	public function get_dt_antreanpasienbook($tbl, $column_search, $column_order, $order, $addwhere = '')
	{

		$this->_dt_query_antreanpasienbook($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_antreanpasienbook($tbl, $column_search, $column_order, $order, $addwhere)
	{

		$this->_dt_query_antreanpasienbook($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_antreanpasienbook($tbl, $addwhere)
	{
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*')
			->join('antrian_register b', 'b.ID_RESERVASI = a.ID')
			->join('esirs_rshasta.m_poly c', 'c.ID = b.IDPOLY')
			->join('esirs_rshasta.v_alldokter d', 'd.ID = b.DPJP')
			->join('esirs_rshasta.m_jadwal_dokter e', 'e.ID = a.IDJADWAL')
			->join('antrian_klinik f', 'f.IDREG_ANTRIAN = b.ID');
		if ($this->request->getPost('tanggal') != '') {
			$tgl = date_saveto_db($this->request->getPost('tanggal'), 1);
			$this->builder->where('a.TANGGAL =', $tgl);
		}
		if ($this->request->getPost('poli') != '') {
			$this->builder->where('c.ID =', $this->request->getPost('poli'));
		}
		if ($this->request->getPost('dpjp') != '') {
			$this->builder->where('d.ID =', $this->request->getPost('dpjp'));
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}

	private function antreanaddQuery($where, $params)
	{
		$sql = "
		SELECT
			d.IDXDAFTAR, d.IDXPASIEN, d.TGLREG,
			d.JAMREG AS DAFTAR_CREATE,
			d.ID_ANTREAN, d.NO_ANTREAN,
			d.MASUKPOLY, d.KELUARPOLY,
			dt.JAM_MULAI, dt.JAM_SELESAI,
			d.KDDOKTER, d.KDPOLY, d.IDCARABAYAR, b.JKN,
			d.KDRUJUK, d.NORUJUK, d.NO_KONTROL,
			d.NOKARTU, d.NOMR,
			p.NOHP, d.PASIENBARU,
			ar.ID AS IDANTREAN,
			ar.CREATEDDATE AS ANTREAN_CREATE,
			ar.JAM_AMBIL,
			ar.JAM_PANGGIL,
			ak.JAM_PANGGIL AS POLI_PANGGIL,
			r.ID AS IDRESERVASI,
			r.KODE AS BOOKING,
			t1.IS_SYNC AS TASK_1_SYNC,
			t1.ERROR AS TASK_1_ERROR,
			t1.JAM_UPDATED AS TASK_1_UPDATE,
			t1.JAM_UPDATED_EMPTY AS TASK_1_UPDATE_EMPTY,
			t2.IS_SYNC AS TASK_2_SYNC,
			t2.ERROR AS TASK_2_ERROR,
			t2.JAM_UPDATED AS TASK_2_UPDATE,
			t2.JAM_UPDATED_EMPTY AS TASK_2_UPDATE_EMPTY,
			t3.IS_SYNC AS TASK_3_SYNC,
			t3.ERROR AS TASK_3_ERROR,
			t3.JAM_UPDATED AS TASK_3_UPDATE,
			t3.JAM_UPDATED_EMPTY AS TASK_3_UPDATE_EMPTY,
			t4.IS_SYNC AS TASK_4_SYNC,
			t4.ERROR AS TASK_4_ERROR,
			t4.JAM_UPDATED AS TASK_4_UPDATE,
			t4.JAM_UPDATED_EMPTY AS TASK_4_UPDATE_EMPTY,
			t5.IS_SYNC AS TASK_5_SYNC,
			t5.ERROR AS TASK_5_ERROR,
			t5.JAM_UPDATED AS TASK_5_UPDATE,
			t5.JAM_UPDATED_EMPTY AS TASK_5_UPDATE_EMPTY,
			t6.IS_SYNC AS TASK_6_SYNC,
			t6.ERROR AS TASK_6_ERROR,
			t6.JAM_UPDATED AS TASK_6_UPDATE,
			t6.JAM_UPDATED_EMPTY AS TASK_6_UPDATE_EMPTY,
			t7.IS_SYNC AS TASK_7_SYNC,
			t7.ERROR AS TASK_7_ERROR,
			t7.JAM_UPDATED AS TASK_7_UPDATE,
			t7.JAM_UPDATED_EMPTY AS TASK_7_UPDATE_EMPTY,
			bo.TGL_PENJUALAN,
			bo.CREATED_DATE AS PENJUALAN_CREATE,
			bo.MODDATE AS PENJUALAN_UPDATE,
			bod.ISRACIK
		FROM esirs_rshasta.t_pendaftaran d
		JOIN esirs_rshasta.m_pasien p ON p.ID = d.IDXPASIEN
		JOIN esirs_rshasta.m_poly k ON k.ID = d.KDPOLY
		JOIN esirs_rshasta.m_carabayar b ON b.ID = d.IDCARABAYAR
		LEFT JOIN esirs_rshasta.t_diagnosadanterapi dt ON dt.IDXDAFTAR = d.IDXDAFTAR
		LEFT JOIN esirs_rshasta_antrian.antrian_register ar ON ar.ID = d.ID_ANTREAN
		LEFT JOIN esirs_rshasta_antrian.reservasi r ON r.ID = ar.ID_RESERVASI
		LEFT JOIN esirs_rshasta_antrian.antrian_klinik ak ON ak.IDREG_ANTRIAN = ar.ID
		LEFT JOIN esirs_rshasta_antrian.log_task t1 ON t1.ID_ANTRIAN = ar.ID AND t1.ID_TASK = '1'
		LEFT JOIN esirs_rshasta_antrian.log_task t2 ON t2.ID_ANTRIAN = ar.ID AND t2.ID_TASK = '2'
		LEFT JOIN esirs_rshasta_antrian.log_task t3 ON t3.ID_ANTRIAN = ar.ID AND t3.ID_TASK = '3'
		LEFT JOIN esirs_rshasta_antrian.log_task t4 ON t4.ID_ANTRIAN = ar.ID AND t4.ID_TASK = '4'
		LEFT JOIN esirs_rshasta_antrian.log_task t5 ON t5.ID_ANTRIAN = ar.ID AND t5.ID_TASK = '5'
		LEFT JOIN esirs_rshasta_antrian.log_task t6 ON t6.ID_ANTRIAN = ar.ID AND t6.ID_TASK = '6'
		LEFT JOIN esirs_rshasta_antrian.log_task t7 ON t7.ID_ANTRIAN = ar.ID AND t7.ID_TASK = '7'
		LEFT JOIN esirs_rshasta_farmasi.t_billing_obat bo 
			ON bo.IDXDAFTAR = d.IDXDAFTAR AND bo.IDXPASIEN = d.IDXPASIEN
		LEFT JOIN esirs_rshasta_farmasi.t_billing_obat_detail bod
			ON bod.ID = (
				SELECT x.ID
				FROM esirs_rshasta_farmasi.t_billing_obat_detail x
				WHERE x.ID_BILLING_OBAT = bo.ID
				AND x.ISRACIK = '1'
				ORDER BY x.ID ASC
				LIMIT 1
			)
		WHERE {$where}
		AND d.BATAL = '0'
		AND r.STATUS != 'cancel'
		AND k.JENISPOLY = '3'
		AND k.KODE_BPJS != 'IRM'
		ORDER BY d.JAMREG ASC
		";
		return $this->db->query($sql, $params)->getResultArray() ?? [];
	}

	public function antreanaddmulti($startdate, $enddate, $ids = [])
	{
		if (!empty($ids)) {
			$placeholders = implode(',', array_fill(0, count($ids), '?'));
			return $this->antreanaddQuery("d.IDXDAFTAR IN ($placeholders)", $ids);
		}
		return $this->antreanaddQuery('d.TGLREG >= ? AND d.TGLREG <= ?', [$startdate, $enddate]);
	}

	public function antreanaddsingle($id)
	{
		return $this->antreanaddQuery('d.IDXDAFTAR = ?', [$id]);
	}

	private function antreansyncQuery($where, $params)
	{
		$sql = "
		SELECT
			d.IDXDAFTAR,
			d.IDCARABAYAR,
			d.KDPOLY,
			d.KDDOKTER,
			d.NOMR,
			d.NO_SEP,
			d.NORUJUK,
			d.NO_KONTROL,
			d.KDRUJUK,
			p.NOKTP,
			b.JKN,
			ar.ID AS IDANTREAN,
			ar.ANTRIAN,
			ar.NOMOR_ANTRIAN,
			ak.ESTIMASI_MULAI,
			r.*,
			t1.ID AS TASK_1_ID,
			t1.JAM_UPDATED AS TASK_1_UPDATE,
			t1.IS_SYNC AS TASK_1_SYNC,
			t2.ID AS TASK_2_ID,
			t2.JAM_UPDATED AS TASK_2_UPDATE,
			t2.IS_SYNC AS TASK_2_SYNC,
			t3.ID AS TASK_3_ID,
			t3.JAM_UPDATED AS TASK_3_UPDATE,
			t3.IS_SYNC AS TASK_3_SYNC,
			t4.ID AS TASK_4_ID,
			t4.JAM_UPDATED AS TASK_4_UPDATE,
			t4.IS_SYNC AS TASK_4_SYNC,
			t5.ID AS TASK_5_ID,
			t5.JAM_UPDATED AS TASK_5_UPDATE,
			t5.IS_SYNC AS TASK_5_SYNC,
			t5.JENIS_RESEP,
			t6.ID AS TASK_6_ID,
			t6.JAM_UPDATED AS TASK_6_UPDATE,
			t6.IS_SYNC AS TASK_6_SYNC,
			t7.ID AS TASK_7_ID,
			t7.JAM_UPDATED AS TASK_7_UPDATE,
			t7.IS_SYNC AS TASK_7_SYNC,
			bod.ISRACIK
		FROM esirs_rshasta.t_pendaftaran d
		JOIN esirs_rshasta.m_pasien p ON p.ID = d.IDXPASIEN
		JOIN esirs_rshasta.m_poly k ON k.ID = d.KDPOLY
		JOIN esirs_rshasta.m_carabayar b ON b.ID = d.IDCARABAYAR
		JOIN esirs_rshasta_antrian.antrian_register ar ON ar.ID = d.ID_ANTREAN
		JOIN esirs_rshasta_antrian.reservasi r ON r.ID = ar.ID_RESERVASI
		JOIN esirs_rshasta_antrian.antrian_klinik ak ON ak.IDREG_ANTRIAN = ar.ID
		LEFT JOIN esirs_rshasta_antrian.log_task t1 ON t1.ID_ANTRIAN = ar.ID AND t1.ID_TASK = '1'
		LEFT JOIN esirs_rshasta_antrian.log_task t2 ON t2.ID_ANTRIAN = ar.ID AND t2.ID_TASK = '2'
		LEFT JOIN esirs_rshasta_antrian.log_task t3 ON t3.ID_ANTRIAN = ar.ID AND t3.ID_TASK = '3'
		LEFT JOIN esirs_rshasta_antrian.log_task t4 ON t4.ID_ANTRIAN = ar.ID AND t4.ID_TASK = '4'
		LEFT JOIN esirs_rshasta_antrian.log_task t5 ON t5.ID_ANTRIAN = ar.ID AND t5.ID_TASK = '5'
		LEFT JOIN esirs_rshasta_antrian.log_task t6 ON t6.ID_ANTRIAN = ar.ID AND t6.ID_TASK = '6'
		LEFT JOIN esirs_rshasta_antrian.log_task t7 ON t7.ID_ANTRIAN = ar.ID AND t7.ID_TASK = '7'
		LEFT JOIN esirs_rshasta_farmasi.t_billing_obat bo 
			ON bo.IDXDAFTAR = d.IDXDAFTAR AND bo.IDXPASIEN = d.IDXPASIEN
		LEFT JOIN esirs_rshasta_farmasi.t_billing_obat_detail bod
			ON bod.ID = (
				SELECT x.ID
				FROM esirs_rshasta_farmasi.t_billing_obat_detail x
				WHERE x.ID_BILLING_OBAT = bo.ID
				AND x.ISRACIK = '1'
				ORDER BY x.ID ASC
				LIMIT 1
			)
		WHERE {$where}
		AND d.BATAL = '0'
		AND r.STATUS != 'cancel'
		AND k.JENISPOLY = '3'
		AND k.KODE_BPJS != 'IRM'
		ORDER BY d.JAMREG ASC
		";
		return $this->db->query($sql, $params)->getResultArray() ?? [];
	}

	public function antreansyncmulti($startdate, $enddate, $ids = [])
	{
		if (!empty($ids)) {
			$placeholders = implode(',', array_fill(0, count($ids), '?'));
			return $this->antreansyncQuery("d.IDXDAFTAR IN ($placeholders)", $ids);
		}
		return $this->antreansyncQuery('d.TGLREG >= ? AND d.TGLREG <= ?', [$startdate, $enddate]);
	}

	public function antreansyncsingle($id)
	{
		return $this->antreansyncQuery('r.KODE = ?', [$id]);
	}

	private function _dt_query_log_api_service($tbl, $column_search, $column_order, $order)
	{
		$this->dt = $this->db->table($tbl);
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

	public function get_dt_log_api_service($tbl, $column_search, $column_order, $order, $addwhere = '')
	{
		$this->_dt_query_log_api_service($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('tglmulai') != '' && $this->request->getPost('tglakhir') != '') {
			$tglMulai = date_saveto_db($this->request->getPost('tglmulai'), 1) . ' 00:00:00';
			$tglAkhir = date_saveto_db($this->request->getPost('tglakhir'), 1) . ' 23:59:59';
			$this->dt->where('CREATED_AT >=', $tglMulai);
			$this->dt->where('CREATED_AT <=', $tglAkhir);
		}
		$status = trim($this->request->getPost('statussync') ?? '');
		if ($status === 'sukses') {
			$this->dt->where('IS_SUCCESS', 1);
		} elseif ($status === 'gagal') {
			$this->dt->where('IS_SUCCESS', 0);
		}
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_log_api_service($tbl, $column_search, $column_order, $order, $addwhere = '')
	{
		$this->_dt_query_log_api_service($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('tglmulai') != '' && $this->request->getPost('tglakhir') != '') {
			$tglMulai = date_saveto_db($this->request->getPost('tglmulai'), 1) . ' 00:00:00';
			$tglAkhir = date_saveto_db($this->request->getPost('tglakhir'), 1) . ' 23:59:59';
			$this->dt->where('CREATED_AT >=', $tglMulai);
			$this->dt->where('CREATED_AT <=', $tglAkhir);
		}
		$status = trim($this->request->getPost('statussync') ?? '');
		if ($status === 'sukses') {
			$this->dt->where('IS_SUCCESS', 1);
		} elseif ($status === 'gagal') {
			$this->dt->where('IS_SUCCESS', 0);
		}
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_log_api_service($tbl, $addwhere = '')
	{
		$this->builder = $this->db->table($tbl);
		if ($this->request->getPost('tglmulai') != '' && $this->request->getPost('tglakhir') != '') {
			$tglMulai = date_saveto_db($this->request->getPost('tglmulai'), 1) . ' 00:00:00';
			$tglAkhir = date_saveto_db($this->request->getPost('tglakhir'), 1) . ' 23:59:59';
			$this->builder->where('CREATED_AT >=', $tglMulai);
			$this->builder->where('CREATED_AT <=', $tglAkhir);
		}
		$status = trim($this->request->getPost('statussync') ?? '');
		if ($status === 'sukses') {
			$this->builder->where('IS_SUCCESS', 1);
		} elseif ($status === 'gagal') {
			$this->builder->where('IS_SUCCESS', 0);
		}
		if ($addwhere != '') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	// e: Antrean Pasien Booking
}
