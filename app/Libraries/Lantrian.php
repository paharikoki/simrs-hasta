<?php

namespace App\Libraries;

use App\Models\Mdt_antrian;
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;

class Lantrian
{
	protected $db, $dbantrean, $mdt, $mapp, $mreg, $simrs;

	public function __construct()
	{
		$this->db = db_connect();
		$this->dbantrean = db_connect('dbantrian');
		$this->mdt = new Mdt_antrian();
		$this->mapp = new Mapp();
		$this->mreg = new Mreg();
		$this->simrs = new Lsimrs();
	}

	public function setBridgeLogContext(?string $runId, ?int $runStepId): void
	{
		$this->mdt->setBridgeLogContext($runId, $runStepId);
	}

	public function get_loket()
	{
		$data = $this->dbantrean->table('loket_register')->get()->getResultArray();
		foreach ($data as $row) {
			$loket[$row['ID']] = $row['NAME'];
		}
		return $loket;
	}

	public function get_channel_display()
	{
		$data = $this->dbantrean->table('channel_display')->get()->getResultArray();
		foreach ($data as $row) {
			$channel[$row['ID']] = $row['NAME'];
		}
		return $channel;
	}

	public function get_code_channel_display()
	{
		$data = $this->dbantrean->table('channel_display')->get()->getResultArray();
		foreach ($data as $row) {
			$channel[$row['ID']] = $row['CODE'];
		}
		return $channel;
	}

	public function get_poli()
	{
		$hari = dateformatindo(date('Y-m-d'), '13');
		$data = $this->db->table('m_jadwal_dokter a')
			->select('b.ID, b.NAMA, c.fullname, b.JENISPOLY, b.KODE_BPJS, a.JAM_MULAI, a.JAM_SELESAI')
			->join('m_poly b', 'a.KDPOLY = b.ID', 'left')
			->join('v_alldokter c', 'a.IDDOKTER = c.ID', 'left')
			->where('a.HARI', $hari)
			->whereIn('b.JENISPOLY', [2, 3])
			->where('a.STATUSID', 1)->get()->getResultArray();

		$now = date('H:i');
		$poli = [];
		foreach ($data as $row) {
			$jamMulai   = date('H:i', strtotime($row['JAM_MULAI'] . ' -1 hour'));
			$jamSelesai = date('H:i', strtotime($row['JAM_SELESAI']));
			if ($now >= $jamMulai && $now <= $jamSelesai) {
				$poli[] = $row;
			}
		}
		return $poli;
	}

	public function get_penunjang()
	{
		$hari = dateformatindo(date('Y-m-d'), '13');
		$data = $this->db->table('m_jadwal_dokter a')
			->select('b.ID, b.NAMA, b.JENISPOLY, b.KODE_BPJS, a.JAM_MULAI, a.JAM_SELESAI')
			->join('m_poly b', 'a.KDPOLY = b.ID', 'left')
			->where('a.HARI', $hari)
			->whereIn('b.JENISPOLY', [5, 6])
			->where('a.STATUSID', 1)->get()->getResultArray();

		$now = date('H:i');
		$penunjang = [];
		foreach ($data as $row) {
			$jamMulai   = date('H:i', strtotime($row['JAM_MULAI'] . ' -1 hour'));
			$jamSelesai = date('H:i', strtotime($row['JAM_SELESAI']));
			if ($now >= $jamMulai && $now <= $jamSelesai) {
				$penunjang[] = $row;
			}
		}
		return $penunjang;
	}

	public function get_penunjang_array()
	{
		$data = $this->db->table('m_poly')->whereIn('JENISPOLY', [6])->get()->getResultArray();
		foreach ($data as $row) {
			$poli[$row['ID']] = $row['NAMA'];
		}
		return $poli;
	}

	public function get_poli_array()
	{
		$data = $this->db->table('m_poly')->whereIn('JENISPOLY', [2, 3])->get()->getResultArray();
		foreach ($data as $row) {
			$poli[$row['ID']] = $row['NAMA'];
		}
		return $poli;
	}

	public function get_bayar_array()
	{
		$data = $this->db->table('m_carabayar')->get()->getResultArray();
		foreach ($data as $row) {
			$poli[$row['ID']] = $row['NAMA'];
		}
		return $poli;
	}

	public function get_allpoli_array($where = [])
	{
		$builder = $this->db->table('m_poly');
		if (!empty($where)) {
			$builder->where($where);
		}
		$data = $builder->get()->getResultArray();
		$poli = [];
		foreach ($data as $row) {
			$poli[$row['ID']] = $row['NAMA'];
		}
		return $poli;
	}

	public function get_allpoli_array_2($where = [])
	{
		$builder = $this->db->table('m_poly');
		if (!empty($where)) {
			$builder->where($where);
		}
		$data = $builder->get()->getResultArray();
		$poli = [];
		foreach ($data as $row) {
			$poli[$row['ID']] = $row['KODE_BPJS'] . '-' . $row['NAMA'];
		}
		return $poli;
	}

	public function get_allpolicode_array($where = [])
	{
		$builder = $this->db->table('m_poly');
		if (!empty($where)) {
			$builder->where($where);
		}
		$data = $builder->get()->getResultArray();
		$poli = [];
		foreach ($data as $row) {
			$poli[$row['KODE_BPJS']] = $row['ID'] . '-' . $row['NAMA'];
		}
		return $poli;
	}

	public function get_alldpjp_array($ids = [])
	{
		$builder = $this->db->table('v_alldokter');
		if (!empty($ids)) {
			$builder->whereIn('ID', $ids);
		}
		$data = $builder->get()->getResultArray();
		$dpjp = [];
		foreach ($data as $row) {
			$dpjp[$row['ID']] = $row['fullname'];
		}
		return $dpjp;
	}

	public function get_alldpjp_array_2($where = [])
	{
		$builder = $this->db->table('v_alldokter');
		if (!empty($where)) {
			$builder->where($where);
		}
		$data = $builder->get()->getResultArray();
		$dpjp = [];
		foreach ($data as $row) {
			$dpjp[$row['ID']] = $row['KDDOKTER_HFIS'] . '-' . $row['fullname'];
		}
		return $dpjp;
	}

	public function get_alldpjpcode_array($codes = [])
	{
		$builder = $this->db->table('v_alldokter');
		if (!empty($codes)) {
			$builder->whereIn('KDDOKTER_HFIS', $codes);
		}
		$data = $builder->get()->getResultArray();
		$dpjp = [];
		foreach ($data as $row) {
			$dpjp[$row['KDDOKTER_HFIS']] = $row['ID'] . '-' . $row['fullname'];
		}
		return $dpjp;
	}

	public function get_dpjp_by_poli($poli)
	{
		$rows = $this->db->table('m_jadwal_dokter')->select('IDDOKTER')->distinct()->where('KDPOLY', $poli)->get()->getResultArray();
		$dpjp = array_column($rows, 'IDDOKTER');
		return $dpjp;
	}

	public function get_poli_by_dpjp($dpjp)
	{
		$rows = $this->db->table('m_jadwal_dokter')->select('KDPOLY')->distinct()->where('IDDOKTER', $dpjp)->get()->getRowArray();
		return $rows['KDPOLY'];
	}

	public function get_allruangunit_array($where = [])
	{
		$model = $this->db->table('m_ruang')->select('KODERUANG_UNIT, RUANG_UNIT')->distinct();
		if (!empty($where)) {
			$model->where($where);
		}
		$data = $model->get()->getResultArray();
		$ruang = [];
		foreach ($data as $row) {
			$ruang[$row['KODERUANG_UNIT']] = $row['RUANG_UNIT'];
		}
		return $ruang;
	}

	public function generateKodeBooking($attempt = 0)
	{
		if ($attempt > 10) return ['status' => false, 'message' => 'Gagal generate kode booking unik'];
		$timestamp = strtoupper(base_convert((string) round(microtime(true) * 1000), 10, 36));
		$random = strtoupper(substr(base_convert(mt_rand(0, 1679615), 10, 36), 0, 4));
		$kode = substr($random . $timestamp, 0, 10);
		$exist = $this->dbantrean->table('reservasi')
			->where('KODE', $kode)
			->countAllResults();
		if ($exist > 0) {
			return $this->generateKodeBooking($attempt + 1);
		}
		return ['status' => true, 'kode' => $kode];
	}

	public function estimasi_pelayanan()
	{
		$data = [5, 10, 10];
		return $data;
	}

	public function encodeBridgeTrace($data)
	{
		if ($data === null || $data === '') {
			return null;
		}

		if (is_string($data)) {
			return $data;
		}

		return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
	}

	public function bridgeTraceData($bridge)
	{
		$isSuccess = $this->bridgeTaskSuccess($bridge);
		return [
			'PAYLOAD' => $this->encodeBridgeTrace([
				'endpoint' => $bridge['endpoint'] ?? null,
				'method' => $bridge['method'] ?? null,
				'data' => $bridge['payload'] ?? null,
			]),
			'RESPONSE' => $this->encodeBridgeTrace([
				'status' => $isSuccess ? 'Sukses' : 'Gagal',
				'is_success' => $isSuccess,
				'code' => $bridge['code'] ?? null,
				'httpCode' => $bridge['httpCode'] ?? null,
				'duration' => $bridge['duration'] ?? null,
				'response' => $bridge['response'] ?? null,
			]),
		];
	}

	public function bridgeResponseMessage($bridge)
	{
		return $this->encodeBridgeTrace($bridge['response'] ?? '');
	}

	private function bridgeTaskSuccess($bridge)
	{
		return in_array((string) ($bridge['code'] ?? ''), ['200', '208'], true);
	}

	private function collectTaskFailure($task, &$gagal, &$taskgagal)
	{
		$gagal = true;
		$taskgagal[] = (string) $task;
	}

	private function updateWaktuAntreanBridge($kode, $task, $waktu, $jenisresep = null)
	{
		$bridge = new Lbridgeantrean();
		if ($jenisresep === null) {
			return $bridge->updateWaktuAntrean($kode, $task, $waktu);
		}

		return $bridge->updateWaktuAntrean($kode, $task, $waktu, $jenisresep);
	}

	public function prosesantreanadd($antrean, $multi = 1, $fresh = 0)
	{
		try {
			$total = count($antrean);
			$eksekusi = 0;
			foreach ($antrean as $a) {
				$poli = $a['KDPOLY'];
				$dpjp = $a['KDDOKTER'];
				$tanggal = $a['TGLREG'];
				$cekantrean = $this->dbantrean->table('antrian_register ar')->select('ar.ID, d.IDXDAFTAR, r.KODE')
					->join('esirs_rshasta.t_pendaftaran d', 'd.ID_ANTREAN = ar.ID', 'left')
					->join('reservasi r', 'r.ID = ar.ID_RESERVASI', 'left')
					->where('ar.ANTRIAN', empty($a['NO_ANTREAN']) ? '1' : $a['NO_ANTREAN'])->where('ar.TANGGAL', $tanggal)->get()->getRowArray();

				$idantrian = empty($a['IDANTREAN']) ? '' : $a['IDANTREAN'];
				$idreservasi = empty($a['IDRESERVASI']) ? '' : $a['IDRESERVASI'];
				$jamambil = empty($a['JAM_AMBIL']) ? date('Y-m-d H:i:s', strtotime($a['DAFTAR_CREATE'] . ' - 8 minutes')) : $a['JAM_AMBIL'];
				$jampanggil = empty($a['JAM_PANGGIL']) ? date('Y-m-d H:i:s', strtotime($a['DAFTAR_CREATE'] . ' - 5 minutes')) : $a['JAM_PANGGIL'];

				if (empty($a['ID_ANTREAN']) && $a['NO_ANTREAN'] !== null && empty($cekantrean['IDXDAFTAR'])) {
					$this->db->table('t_pendaftaran')->where('IDXDAFTAR', $a['IDXDAFTAR'])->update(['ID_ANTREAN' => $cekantrean['ID']]);
					if ($this->db->affectedRows() < 1) {
						if ($multi !== 1) throw new \Exception('Gagal update antrean');
						else continue;
					}
					$idantrian = $cekantrean['ID'];
				} elseif ((empty($a['ID_ANTREAN']) && $a['NO_ANTREAN'] !== null && !empty($cekantrean['IDXDAFTAR'])) || (empty($a['ID_ANTREAN']) && empty($a['NO_ANTREAN']))) {
					$book = $this->generateKodeBooking();
					if ($book['status'] == false) {
						if ($multi !== 1) throw new \Exception('Kode booking gagal generate');
						else continue;
					}
					$jadwaldokter = $this->mdt->jadwal_dokter($poli, $dpjp, $tanggal);
					if (empty($jadwaldokter)) {
						if ($multi !== 1) throw new \Exception('Jadwal dokter tidak ditemukan');
						else continue;
					}
					$jadwal = $jadwaldokter[0]['ID'];
					$insert = $this->mdt->reservasi_insert(
						$this->dbantrean->table('reservasi'),
						$jadwal,
						$a['IDXPASIEN'],
						$book['kode'],
						$tanggal,
						$a['NOKARTU'],
						$a['NOHP'],
						$a['NOMR'],
						$a['JKN'] == '0' ? '1' : $a['KDRUJUK'],
						$a['KDRUJUK'] == '3' ? $a['NO_KONTROL'] : $a['NORUJUK'],
						'in',
						date('Y-m-d H:i:s'),
						'2',
						'0',
						$a['PASIENBARU'],
						$a['IDCARABAYAR']
					);
					$idreservasi = $this->dbantrean->insertID();
					if ($insert == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert reservasi');
						else continue;
					}
					$where = "AND `IDJADWAL` = '{$jadwal}' AND `IDPOLY` = '{$poli}' AND `DPJP` = '{$dpjp}'";
					$nomor = ($this->mdt->antrian_max($tanggal, $where)[0]['NOMOR'] ?? 0) + 1;
					$code = $this->mdt->antrian_code($poli, $dpjp)[0]['KODE'] ?? 'AA';
					$antreannew = $code . '-' . $nomor;
					$jamambil = date('Y-m-d H:i:s', strtotime($a['DAFTAR_CREATE'] . ' - 8 minutes'));
					$jampanggil = date('Y-m-d H:i:s', strtotime($a['DAFTAR_CREATE'] . ' - 5 minutes'));
					$register = $this->mdt->antrian_insert($this->dbantrean->table('antrian_register'), 1, $jadwal, $poli, $dpjp, $antreannew, $nomor, $a['IDCARABAYAR'], $tanggal, 1, $idreservasi, 'terpanggil', $jamambil);
					$idantrian = $this->dbantrean->insertID();
					if ($register == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert antrian');
						else continue;
					}
					$estimasi = $this->mdt->estimasi_klinik($jadwal, $poli, $dpjp, $tanggal);
					$klinik = $this->mdt->antrian_klinik_farmasi_insert($this->dbantrean->table('antrian_klinik'), $idantrian, $estimasi['estmulai'], $estimasi['estselesai']);
					if ($klinik == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert antrian klinik');
						else continue;
					}
					$cekUpdate = $this->mdt->cek_update($this->dbantrean->table('update_antrian_klinik'), $poli, $dpjp, $a['JKN'], $tanggal);
					if ($cekUpdate['status'] == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert update antrian klinik');
						else continue;
					}
					$log = $this->mdt->log_antrian_insert($this->dbantrean->table('log_task'), 1, $idantrian, $a['IDXDAFTAR'], '', $jamambil);
					if ($log == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert log antrian task 1');
						else continue;
					}
					$log = $this->mdt->log_antrian_insert($this->dbantrean->table('log_task'), 2, $idantrian, $a['IDXDAFTAR'], '', $jampanggil);
					if ($log == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert log antrian task 2');
						else continue;
					}
					$this->db->table('t_pendaftaran')->where('IDXDAFTAR', $a['IDXDAFTAR'])->update(['ID_ANTREAN' => $idantrian, 'NO_ANTREAN' => $antreannew]);
					if ($this->db->affectedRows() < 1) {
						if ($multi !== 1) throw new \Exception('Gagal update no antrian');
						else continue;
					}
				}
				if ((!empty($a['IDANTREAN']) || $idantrian !== '') && (empty($a['IDRESERVASI']) || $idreservasi === '')) {
					$book = $this->generateKodeBooking();
					if ($book['status'] == false) {
						if ($multi !== 1) throw new \Exception('Gagal generate kode booking');
						else continue;
					}
					$jadwaldokter = $this->mdt->jadwal_dokter($poli, $dpjp, $tanggal);
					if (empty($jadwaldokter)) {
						if ($multi !== 1) throw new \Exception('Gagal ambil jadwal dokter');
						else continue;
					}
					$jadwal = $jadwaldokter[0]['ID'];
					$insert = $this->mdt->reservasi_insert(
						$this->dbantrean->table('reservasi'),
						$jadwal,
						$a['IDXPASIEN'],
						$book['kode'],
						$tanggal,
						$a['NOKARTU'],
						$a['NOHP'],
						$a['NOMR'],
						$a['JKN'] == '0' ? '1' : $a['KDRUJUK'],
						$a['KDRUJUK'] == '3' ? $a['NO_KONTROL'] : $a['NORUJUK'],
						'in',
						date('Y-m-d H:i:s'),
						'2',
						'0',
						$a['PASIENBARU'],
						$a['IDCARABAYAR']
					);
					$idreservasi = $this->dbantrean->insertID();
					if ($insert == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert reservasi');
						else continue;
					}
					$this->dbantrean->table('antrian_register')->where('ID', $idantrian)->update(['ID_RESERVASI' => $idreservasi]);
					if ($this->dbantrean->affectedRows() < 1) {
						if ($multi !== 1) throw new \Exception('Gagal update id reservasi');
						else continue;
					}
				}
				$jamupdate1 = $a['TASK_1_UPDATE'];
				if (empty($a['TASK_1_UPDATE']) || ($fresh == 1 && $a['TASK_1_SYNC'] == '0')) {
					$jamupdate1 = $jamambil;
					$log = $this->mdt->log_antrian_insert($this->dbantrean->table('log_task'), 1, $idantrian, $a['IDXDAFTAR'], '', $jamupdate1, 1);
					if ($log == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert log antrian task 1');
						else continue;
					}
				}
				$jamupdate2 = ($a['TASK_2_SYNC'] == '0' && !empty($a['TASK_2_ERROR'])) ? date('Y-m-d H:i:s', strtotime($jamupdate1 . ' + 5 minutes')) : (empty($a['TASK_2_UPDATE']) ? $jampanggil : $a['TASK_2_UPDATE']);
				if (empty($a['TASK_2_UPDATE']) || ($fresh == 1 && $a['TASK_2_SYNC'] == '0')) {
					$log = $this->mdt->log_antrian_insert($this->dbantrean->table('log_task'), 2, $idantrian, $a['IDXDAFTAR'], '', $jamupdate2, 1);
					if ($log == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert log antrian task 2');
						else continue;
					}
				}
				$jamupdate3 = ($a['TASK_3_SYNC'] == '0' && !empty($a['TASK_3_ERROR'])) ? date('Y-m-d H:i:s', strtotime($jamupdate2 . ' + 5 minutes')) : (empty($a['TASK_3_UPDATE']) ? $a['DAFTAR_CREATE'] : $a['TASK_3_UPDATE']);
				if (empty($a['TASK_3_UPDATE']) || ($fresh == 1 && $a['TASK_3_SYNC'] == '0')) {
					$log = $this->mdt->log_antrian_insert($this->dbantrean->table('log_task'), 3, $idantrian, $a['IDXDAFTAR'], '', $jamupdate3, 1);
					if ($log == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert log antrian task 3');
						else continue;
					}
				}
				$jamupdate4 = ($a['TASK_4_SYNC'] == '0' && !empty($a['TASK_4_ERROR'])) ? date('Y-m-d H:i:s', strtotime($jamupdate3 . ' + 5 minutes')) : (empty($a['TASK_4_UPDATE']) ? (empty($a['POLI_PANGGIL']) ? (empty($a['MASUKPOLY']) ? ($a['JAM_MULAI'] ?? date('Y-m-d H:i:s', strtotime($a['DAFTAR_CREATE'] . ' + 5 minutes'))) : $a['MASUKPOLY']) : $a['POLI_PANGGIL']) : $a['TASK_4_UPDATE']);
				if (empty($a['TASK_4_UPDATE']) || ($fresh == 1 && $a['TASK_4_SYNC'] == '0')) {
					$log = $this->mdt->log_antrian_insert($this->dbantrean->table('log_task'), 4, $idantrian, $a['IDXDAFTAR'], '', $jamupdate4, 1);
					if ($log == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert log antrian task 4');
						else continue;
					}
				}
				$jamupdate5 = ($a['TASK_5_SYNC'] == '0' && !empty($a['TASK_5_ERROR'])) ? date('Y-m-d H:i:s', strtotime($jamupdate4 . ' + 15 minutes')) : (empty($a['TASK_5_UPDATE']) ? (empty($a['KELUARPOLY']) ? ($a['JAM_SELESAI'] ?? date('Y-m-d H:i:s', strtotime($a['DAFTAR_CREATE'] . ' + 15 minutes'))) : $a['KELUARPOLY']) : $a['TASK_5_UPDATE']);
				$jenisresep = empty($a['TGL_PENJUALAN']) ? 'Tidak ada' : (!empty($a['ISRACIK']) ? 'Racikan' : 'Non racikan');
				if (empty($a['TASK_5_UPDATE']) || ($fresh == 1 && $a['TASK_5_SYNC'] == '0')) {
					$log = $this->mdt->log_antrian_insert($this->dbantrean->table('log_task'), 5, $idantrian, $a['IDXDAFTAR'], $jenisresep, $jamupdate5, 1);
					if ($log == false) {
						if ($multi !== 1) throw new \Exception('Gagal insert log antrian task 5');
						else continue;
					}
				}
				if (!empty($a['TGL_PENJUALAN'])) {
					$jamfarmasi = empty($a['PENJUALAN_CREATE']) ? $a['PENJUALAN_UPDATE'] : $a['PENJUALAN_CREATE'];
					$jamupdate6 = ($a['TASK_6_SYNC'] == '0' && !empty($a['TASK_6_ERROR'])) ? date('Y-m-d H:i:s', strtotime($jamupdate5 . ' + 5 minutes')) : (empty($a['TASK_6_UPDATE']) ? $jamfarmasi : $a['TASK_6_UPDATE']);
					if (empty($a['TASK_6_UPDATE']) || ($fresh == 1 && $a['TASK_6_SYNC'] == '0')) {
						$log = $this->mdt->log_antrian_insert($this->dbantrean->table('log_task'), 6, $idantrian, $a['IDXDAFTAR'], '', $jamupdate6, 1);
						if ($log == false) {
							if ($multi !== 1) throw new \Exception('Gagal insert log antrian task 6');
							else continue;
						}
					}
					$jamupdate7 = date('Y-m-d H:i:s', strtotime($jamupdate6 . ' + 15 minutes'));
					if (empty($a['TASK_7_UPDATE']) || ($fresh == 1 && $a['TASK_7_SYNC'] == '0')) {
						$log = $this->mdt->log_antrian_insert($this->dbantrean->table('log_task'), 7, $idantrian, $a['IDXDAFTAR'], '', $jamupdate7, 1);
						if ($log == false) {
							if ($multi !== 1) throw new \Exception('Gagal insert log antrian task 7');
							else continue;
						}
					}
				}
				$eksekusi++;
			}
			return [
				'status' => true,
				'total' => $total,
				'eksekusi' => $eksekusi,
				'gagal' => $total - $eksekusi
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}

	public function prosesantreansync($antrean, $multi = 1, $fresh = 0)
	{
		try {
			$total = count($antrean);
			$eksekusi = 0;
			foreach ($antrean as $a) {
				$gagal = false;
				$taskgagal = [];
				if (empty($a['KODE'])) {
					if ($multi !== 1) throw new \Exception('Kode booking tidak ditemukan');
					else continue;
				}
				$poli = $a['KDPOLY'];
				$dpjp = $a['KDDOKTER'];
				$tanggal = $a['TANGGAL'];
				$getjadwal = $this->mdt->get_utama_id('m_jadwal_dokter', $a['IDJADWAL']);
				if (empty($getjadwal)) {
					if ($multi !== 1) throw new \Exception('Jam praktek dokter tidak ditemukan');
					else continue;
				}
				if ($a['SEND_ANTROL_JKN'] == '0' && empty($a['NO_SEP'])) {
					$praktekjam = $getjadwal['JAM_MULAI'] . '-' . $getjadwal['JAM_SELESAI'];
					try {
						$params = [
							'jadwal' => $a['IDJADWAL'],
							'poli' => $poli,
							'dpjp' => $dpjp,
							'tanggal' => $tanggal,
							'estimasi' => ['estmulai' => $a['ESTIMASI_MULAI']],
							'kode' => $a['KODE'],
							'jenispasien' => $a['JKN'] == '0' ? 'NON JKN' : 'JKN',
							'kartu' => $a['NOMOR_KARTU'],
							'nik' => $a['NOKTP'],
							'hp' => $a['NOHP'],
							'pasienbaru' => $a['PASIENBARU'],
							'rm' => $a['NOMR'],
							'praktekjam' => $praktekjam,
							'jnskunjungan' => empty($a['NOMOR_REFERENSI']) ? ($a['JKN'] == '0' ? '1' : ($a['KDRUJUK'] == '99' ? '1' : $a['KDRUJUK'])) : $a['JENIS_RUJUKAN'],
							'referensi' => empty($a['NOMOR_REFERENSI']) ? ($a['KDRUJUK'] == '3' ? $a['NO_KONTROL'] : $a['NORUJUK']) : $a['NOMOR_REFERENSI'],
							'antrean' => $a['ANTRIAN'],
							'nomor' => $a['NOMOR_ANTRIAN']
						];
						$antreanbpjs = $this->sendTambahAntreanBpjs($this->dbantrean, $a['ID'], $params);
						if ($antreanbpjs['code'] != 200) {
							$bridgeMessage = $this->bridgeResponseMessage($antreanbpjs);
							if ($multi !== 1) throw new \Exception($bridgeMessage);
							else continue;
						}
					} catch (\Exception $e) {
						if ($multi !== 1) throw $e;
						else continue;
					}
				}
				if (!empty($a['TASK_1_UPDATE']) && ($a['TASK_1_SYNC'] == '0' || $fresh === 1) && $a['PASIENBARU'] == '1') {
					$log = $this->updateWaktuAntreanBridge($a['KODE'], '1', $a['TASK_1_UPDATE']);
					if (!$this->bridgeTaskSuccess($log)) {
						$bridgeMessage = $this->bridgeResponseMessage($log);
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_1_ID'], array_merge(['IS_SYNC' => 0, 'ERROR' => $bridgeMessage, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
						$this->collectTaskFailure('1', $gagal, $taskgagal);
					} else {
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_1_ID'], array_merge(['IS_SYNC' => 1, 'ERROR' => null, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
					}
				}
				if (!empty($a['TASK_2_UPDATE']) && ($a['TASK_2_SYNC'] == '0' || $fresh === 1) && $a['PASIENBARU'] == '1') {
					$log = $this->updateWaktuAntreanBridge($a['KODE'], '2', $a['TASK_2_UPDATE']);
					if (!$this->bridgeTaskSuccess($log)) {
						$bridgeMessage = $this->bridgeResponseMessage($log);
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_2_ID'], array_merge(['IS_SYNC' => 0, 'ERROR' => $bridgeMessage, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
						$this->collectTaskFailure('2', $gagal, $taskgagal);
					} else {
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_2_ID'], array_merge(['IS_SYNC' => 1, 'ERROR' => null, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
					}
				}
				if (!empty($a['TASK_3_UPDATE']) && ($a['TASK_3_SYNC'] == '0' || $fresh === 1)) {
					$log = $this->updateWaktuAntreanBridge($a['KODE'], '3', $a['TASK_3_UPDATE']);
					if (!$this->bridgeTaskSuccess($log)) {
						$bridgeMessage = $this->bridgeResponseMessage($log);
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_3_ID'], array_merge(['IS_SYNC' => 0, 'ERROR' => $bridgeMessage, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
						$this->collectTaskFailure('3', $gagal, $taskgagal);
					} else {
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_3_ID'], array_merge(['IS_SYNC' => 1, 'ERROR' => null, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
					}
				}
				if (!empty($a['TASK_4_UPDATE']) && ($a['TASK_4_SYNC'] == '0' || $fresh === 1)) {
					$log = $this->updateWaktuAntreanBridge($a['KODE'], '4', $a['TASK_4_UPDATE']);
					if (!$this->bridgeTaskSuccess($log)) {
						$bridgeMessage = $this->bridgeResponseMessage($log);
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_4_ID'], array_merge(['IS_SYNC' => 0, 'ERROR' => $bridgeMessage, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
						$this->collectTaskFailure('4', $gagal, $taskgagal);
					} else {
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_4_ID'], array_merge(['IS_SYNC' => 1, 'ERROR' => null, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
					}
				}
				if (!empty($a['TASK_5_UPDATE']) && ($a['TASK_5_SYNC'] == '0' || $fresh === 1)) {
					$jenisresep = !empty($a['JENIS_RESEP']) ? $a['JENIS_RESEP'] : 'Tidak ada';
					if (!empty($a['TASK_6_UPDATE'])) {
						$jenisresep = !empty($a['ISRACIK']) && $a['ISRACIK'] == '1' ? 'Racikan' : 'Non racikan';
					}
					$log = $this->updateWaktuAntreanBridge($a['KODE'], '5', $a['TASK_5_UPDATE'], $jenisresep);
					if (!$this->bridgeTaskSuccess($log)) {
						$bridgeMessage = $this->bridgeResponseMessage($log);
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_5_ID'], array_merge(['IS_SYNC' => 0, 'ERROR' => $bridgeMessage, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
						$this->collectTaskFailure('5', $gagal, $taskgagal);
					} else {
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_5_ID'], array_merge(['IS_SYNC' => 1, 'ERROR' => null, 'JENIS_RESEP' => $jenisresep, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
					}
				}
				if (!empty($a['TASK_6_UPDATE']) && ($a['TASK_6_SYNC'] == '0' || $fresh === 1)) {
					$log = $this->updateWaktuAntreanBridge($a['KODE'], '6', $a['TASK_6_UPDATE']);
					if (!$this->bridgeTaskSuccess($log)) {
						$bridgeMessage = $this->bridgeResponseMessage($log);
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_6_ID'], array_merge(['IS_SYNC' => 0, 'ERROR' => $bridgeMessage, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
						$this->collectTaskFailure('6', $gagal, $taskgagal);
					} else {
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_6_ID'], array_merge(['IS_SYNC' => 1, 'ERROR' => null, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
					}
				}
				if (!empty($a['TASK_7_UPDATE']) && ($a['TASK_7_SYNC'] == '0' || $fresh === 1)) {
					$log = $this->updateWaktuAntreanBridge($a['KODE'], '7', $a['TASK_7_UPDATE']);
					if (!$this->bridgeTaskSuccess($log)) {
						$bridgeMessage = $this->bridgeResponseMessage($log);
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_7_ID'], array_merge(['IS_SYNC' => 0, 'ERROR' => $bridgeMessage, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
						$this->collectTaskFailure('7', $gagal, $taskgagal);
					} else {
						$this->mdt->updateAntreanBridgeLog('log_task', $a['TASK_7_ID'], array_merge(['IS_SYNC' => 1, 'ERROR' => null, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($log)));
					}
				}
				if ($gagal === true) {
					$messagegagal = ($fresh === 1 ? 'Gagal eksekusi ulang task: ' : 'Gagal eksekusi task: ') . implode(', ', $taskgagal);
					if ($multi !== 1) throw new \Exception($messagegagal);
				}
				$eksekusi++;
			}
			return [
				'status' => true,
				'total' => $total,
				'eksekusi' => $eksekusi
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}

	public function prosesantreanexpired($tanggal = null)
	{
		try {
			$tanggal = $tanggal ?: date('Y-m-d');
			$sql = "
				SELECT
					r.ID,
					r.KODE,
					r.TANGGAL,
					r.IDJADWAL,
					r.STATUS,
					r.SEND_ANTROL_JKN,
					j.JAM_SELESAI,
					ar.ID AS IDANTREAN,
					d.IDXDAFTAR,
					d.PASIENBARU,
					t5.IS_SYNC AS TASK_5_SYNC,
					t3.IS_SYNC AS TASK_3_SYNC,
					t1.IS_SYNC AS TASK_1_SYNC
				FROM esirs_rshasta_antrian.reservasi r
				LEFT JOIN esirs_rshasta.m_jadwal_dokter j ON j.ID = r.IDJADWAL
				LEFT JOIN esirs_rshasta_antrian.antrian_register ar ON ar.ID_RESERVASI = r.ID
				LEFT JOIN esirs_rshasta.t_pendaftaran d ON d.ID_ANTREAN = ar.ID
				LEFT JOIN esirs_rshasta_antrian.log_task t5 ON t5.ID_ANTRIAN = ar.ID AND t5.ID_TASK = 5
				LEFT JOIN esirs_rshasta_antrian.log_task t3 ON t3.ID_ANTRIAN = ar.ID AND t3.ID_TASK = 3
				LEFT JOIN esirs_rshasta_antrian.log_task t1 ON t1.ID_ANTRIAN = ar.ID AND t1.ID_TASK = 1
				WHERE r.TANGGAL = ?
				  AND r.STATUS IN ('take', 'in')
				  AND r.SEND_ANTROL_JKN = 1
			";
			$reservasi = $this->dbantrean->query($sql, [$tanggal])->getResultArray() ?? [];

			$total = count($reservasi);
			$eksekusi = 0;
			$now = date('Y-m-d H:i:s');

			foreach ($reservasi as $a) {
				if (empty($a['KODE']) || empty($a['JAM_SELESAI'])) {
					continue;
				}

				$jamSelesaiPraktek = date('Y-m-d H:i:s', strtotime($a['TANGGAL'] . ' ' . $a['JAM_SELESAI']));

				if (strtotime($now) > strtotime($jamSelesaiPraktek)) {
					$status = $a['STATUS'];
					if (empty($a['IDXDAFTAR'])) {
						if ($status == 'take') {
							$bridge = new Lbridgeantrean();
							$log = $bridge->antreanBatal($a['KODE'], 'Pasien tidak datang');
							$this->mdt->updateAntreanBridgeLog($this->dbantrean->table('reservasi'), $a['ID'], array_merge(['STATUS' => 'cancel', 'KETERANGAN_BATAL' => 'Pasien tidak datang'], $this->bridgeTraceData($log)));
						}
						$eksekusi++;
						continue;
					} else {
						$this->dbantrean->table('reservasi')->where('ID', $a['ID'])->update([
							'STATUS' => 'in',
						]);
						$status = 'in';
					}

					if ($status == 'in' && empty($a['TASK_5_SYNC'])) {
						if ((($a['PASIENBARU'] == 0 && empty($a['TASK_3_SYNC'])) || ($a['PASIENBARU'] == 1 && empty($a['TASK_1_SYNC'])))) {
							$bridge = new Lbridgeantrean();
							$log = $bridge->antreanBatal($a['KODE'], 'Pasien tidak datang');
							$this->mdt->updateAntreanBridgeLog($this->dbantrean->table('reservasi'), $a['ID'], array_merge(['STATUS' => 'cancel', 'KETERANGAN_BATAL' => 'Pasien tidak datang'], $this->bridgeTraceData($log)));
						} else if (($a['PASIENBARU'] == 0 && !empty($a['TASK_3_SYNC']) && $a['TASK_3_SYNC'] == 1) || ($a['PASIENBARU'] == 1 && !empty($a['TASK_1_SYNC']) && $a['TASK_1_SYNC'] == 1)) {
							$task99 = $this->dbantrean->table('log_task')
								->where('ID_ANTRIAN', $a['IDANTREAN'])
								->where('ID_TASK', 99)
								->get()->getRowArray();
							if (!empty($task99) && $task99['IS_SYNC'] == 1) {
								continue;
							}
							$waktu99 = date('Y-m-d H:i:s');
							$log = $this->updateWaktuAntreanBridge($a['KODE'], '99', $waktu99);

							$this->dbantrean->table('antrian_register')->where('ID_RESERVASI', $a['ID'])->update([
								'TASK_ID' => 99
							]);

							$isSuccess = $this->bridgeTaskSuccess($log);
							$bridgeMessage = $isSuccess ? null : $this->bridgeResponseMessage($log);
							$logData = array_merge([
								'IS_SYNC' => $isSuccess ? 1 : 0,
								'ERROR' => $bridgeMessage,
								'SEND_DATE' => date('Y-m-d H:i:s')
							], $this->bridgeTraceData($log));

							if (!empty($task99)) {
								$this->mdt->updateAntreanBridgeLog('log_task', $task99['ID'], $logData);
							} else {
								$this->dbantrean->table('log_task')->insert(array_merge([
									'ID_ANTRIAN' => $a['IDANTREAN'],
									'IDXDAFTAR' => $a['IDXDAFTAR'],
									'ID_TASK' => 99,
									'JAM_UPDATED' => $waktu99,
								], $logData));
								$task99Id = (int) $this->dbantrean->insertID();
								if ($task99Id > 0) {
									$this->mdt->updateAntreanBridgeLog('log_task', $task99Id, $logData);
								}
							}
						}
						$eksekusi++;
						continue;
					}
				}
			}

			return [
				'status' => true,
				'total' => $total,
				'eksekusi' => $eksekusi
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}

	private function resolveKodeBooking($kodeBook = '')
	{
		if (trim((string) $kodeBook) != '') return $kodeBook;

		$book = $this->generateKodeBooking();
		if ($book['status'] == false) throw new \Exception($book['message'] ?? 'Gagal generate kode booking');
		return $book['kode'];
	}

	private function resolvePasienReservasi($db, $idpasien, $rm, $pasienbaru, $namapasien, $kartu, $nik, $hp, $tgllahir = '')
	{
		$pasienTable = $db->table('m_pasien');
		$correctionData = ['NOKTP' => $nik, 'NOHP' => $hp];
		if (trim((string) $tgllahir) !== '') $correctionData['TGLLAHIR'] = $tgllahir;
		if (trim((string) $idpasien) != '') {
			if ($pasienTable->where('ID', $idpasien)->update($correctionData) === false) throw new \Exception('Data pasien gagal diperbarui');
			return $idpasien;
		}
		if ($pasienbaru == 0) {
			$pasienArray = $pasienTable->where('NOMR', $rm)->get()->getRowArray();
			if (empty($pasienArray)) throw new \Exception('Pasien dengan No RM tersebut tidak ditemukan');
			if ($pasienTable->where('ID', $pasienArray['ID'])->update($correctionData) === false) throw new \Exception('Data pasien gagal diperbarui');
			return $pasienArray['ID'];
		}

		if (trim((string) $rm) === '') {
			$lastRm = $pasienTable->selectMax('NOMR', 'MAX_RM')->get()->getRowArray();
			$rm = (string) (((int) ($lastRm['MAX_RM'] ?? 0)) + 1);
		}
		$patientData = $correctionData + ['NAMA' => $namapasien, 'NO_KARTU' => $kartu, 'NOMR' => $rm, 'STATUSID' => 1, 'TGLDAFTAR' => date('Y-m-d'), 'CREATED_DATE' => datenow(), 'CREATED_BY' => session()->get('idp')];
		$pasieninsert = $pasienTable->insert($patientData);
		if ($pasieninsert == false) throw new \Exception('Data pasien gagal disimpan');
		return $db->insertID();
	}

	private function resolveJadwalPraktek($poli, $dpjp, $tanggal, $idjadwal = '', $jampraktek = '')
	{
		if (trim((string) $idjadwal) == '') {
			$jadwaldokter = $this->mdt->jadwal_dokter($poli, $dpjp, $tanggal);
			if (empty($jadwaldokter)) throw new \Exception('Jadwal dokter tidak ditemukan');
			return [
				'jadwal' => $jadwaldokter[0]['ID'],
				'praktekjam' => trim((string) $jampraktek) == '' ? $jadwaldokter[0]['JAM_MULAI'] . '-' . $jadwaldokter[0]['JAM_SELESAI'] : $jampraktek,
			];
		}

		if (trim((string) $jampraktek) != '') {
			return ['jadwal' => $idjadwal, 'praktekjam' => $jampraktek];
		}

		$getjadwal = $this->mdt->get_utama_id('m_jadwal_dokter', $idjadwal);
		if (empty($getjadwal)) throw new \Exception('Jam praktek dokter tidak ditemukan');
		return [
			'jadwal' => $idjadwal,
			'praktekjam' => $getjadwal['JAM_MULAI'] . '-' . $getjadwal['JAM_SELESAI'],
		];
	}

	private function resolveNomorAntrean($tanggal, $jadwal, $poli, $dpjp, $antrean = '')
	{
		if (trim((string) $antrean) != '') {
			$antreanArray = explode('-', $antrean);
			$code = $antreanArray[0] ?? '';
			$nomor = (int) ($antreanArray[1] ?? 0);
			if ($nomor < 1) throw new \Exception('Format nomor antrean tidak valid');
			return ['antrean' => $code . '-' . $nomor, 'nomor' => $nomor];
		}

		$where = "AND `IDJADWAL` = '{$jadwal}' AND `IDPOLY` = '{$poli}' AND `DPJP` = '{$dpjp}'";
		$nomor = ($this->mdt->antrian_max($tanggal, $where)[0]['NOMOR'] ?? 0) + 1;
		$code = $this->mdt->antrian_code($poli, $dpjp)[0]['KODE'] ?? 'AA';
		return ['antrean' => $code . '-' . $nomor, 'nomor' => $nomor];
	}

	private function createAntreanReservasi($dbantrean, $jadwal, $poli, $dpjp, $tanggal, $carabayar, $jkn, $idreservasi, $antrean, $ambil = 1, $estimasi = null, $idxdaftar = null, $jamreg = null, $logTasks = [])
	{
		$nomorAntrean = $this->resolveNomorAntrean($tanggal, $jadwal, $poli, $dpjp, $antrean);
		$estimasi = $estimasi ?? $this->mdt->estimasi_klinik($jadwal, $poli, $dpjp, $tanggal);
		if (empty($estimasi['estmulai'])) throw new \Exception('Estimasi pelayanan klinik tidak ditemukan');

		$register = $this->mdt->antrian_insert($dbantrean->table('antrian_register'), 1, $jadwal, $poli, $dpjp, $nomorAntrean['antrean'], $nomorAntrean['nomor'], $carabayar, $tanggal, $ambil, $idreservasi);
		$idantrian = $dbantrean->insertID();
		if ($register == false) throw new \Exception('Antrian gagal dibuat');

		$klinik = $this->mdt->antrian_klinik_farmasi_insert($dbantrean->table('antrian_klinik'), $idantrian, $estimasi['estmulai'], $estimasi['estselesai']);
		if ($klinik == false) throw new \Exception('Antrian klinik gagal dibuat');

		$farmasi = $this->mdt->antrian_klinik_farmasi_insert($dbantrean->table('antrian_farmasi'), $idantrian, null, null);
		if ($farmasi == false) throw new \Exception('Antrian farmasi gagal dibuat');

		$cekUpdate = $this->mdt->cek_update($dbantrean->table('update_antrian_klinik'), $poli, $dpjp, $jkn, $tanggal);
		if ($cekUpdate['status'] == false) throw new \Exception($cekUpdate['message']);

		foreach ($logTasks as $task) {
			$jamupdated = null;
			if (!empty($jamreg)) {
				$offset = $task == 1 ? ' -7 minutes' : ' -5 minutes';
				$jamupdated = date('Y-m-d H:i:s', strtotime($jamreg . $offset));
			}
			$log = $this->mdt->log_antrian_insert($dbantrean->table('log_task'), $task, $idantrian, $idxdaftar, '', $jamupdated);
			if ($log == false) throw new \Exception('Log antrian gagal dibuat');
		}

		return [
			'id' => $idantrian,
			'antrean' => $nomorAntrean['antrean'],
			'nomor' => $nomorAntrean['nomor'],
			'estimasi' => $estimasi,
		];
	}

	private function getBpjsAntreanContext($dbantrean, $jadwal, $poli, $dpjp, $tanggal, $estimasi)
	{
		$poliarray = explode('-', $this->get_allpoli_array_2(['ID' => $poli])[$poli] ?? '-');
		$dpjparray = explode('-', $this->get_alldpjp_array_2(['ID' => $dpjp])[$dpjp] ?? '-');
		$kodepoli = $poliarray[0] ?? '';
		$namapoli = $poliarray[1] ?? '';
		$kodedpjp = $dpjparray[0] ?? '';
		$namadpjp = $dpjparray[1] ?? '';
		if ($kodepoli === '' || $kodedpjp === '') throw new \Exception('Kode poli atau dokter BPJS tidak ditemukan');

		$jumlahantrean = $dbantrean->table('update_antrian_klinik')
			->where('IDJADWAL', $jadwal)
			->where('IDPOLY', $poli)
			->where('DPJP', $dpjp)
			->where('TANGGAL', $tanggal)
			->get()
			->getRowArray();
		if (empty($jumlahantrean)) throw new \Exception('Data kuota antrean klinik tidak ditemukan');
		if (empty($estimasi['estmulai'])) throw new \Exception('Estimasi pelayanan klinik tidak ditemukan');

		return [
			'kodepoli' => $kodepoli,
			'namapoli' => $namapoli,
			'kodedpjp' => $kodedpjp,
			'namadpjp' => $namadpjp,
			'estimasi_dilayani' => date('Y-m-d H:i:s', strtotime($tanggal . ' ' . $estimasi['estmulai'])),
			'jumlahantrean' => $jumlahantrean,
		];
	}

	private function sendTambahAntreanBpjs($dbantrean, $idreservasi, $params, $status = 'in')
	{
		$ctx = $this->getBpjsAntreanContext($dbantrean, $params['jadwal'], $params['poli'], $params['dpjp'], $params['tanggal'], $params['estimasi']);
		$jumlahantrean = $ctx['jumlahantrean'];
		$bridge = new Lbridgeantrean();
		$antreanbpjs = $bridge->tambahAntrean(
			$params['kode'],
			$params['jenispasien'],
			$params['kartu'],
			$params['nik'],
			$params['hp'],
			$ctx['kodepoli'],
			$ctx['namapoli'],
			$params['pasienbaru'],
			$params['rm'],
			$params['tanggal'],
			$ctx['kodedpjp'],
			$ctx['namadpjp'],
			$params['praktekjam'],
			$params['jnskunjungan'],
			$params['referensi'],
			$params['antrean'],
			$params['nomor'],
			$ctx['estimasi_dilayani'],
			$jumlahantrean['SISA_JKN'],
			$jumlahantrean['KUOTA_JKN'],
			$jumlahantrean['SISA_NONJKN'],
			$jumlahantrean['KUOTA_NONJKN']
		);
		if ($antreanbpjs['code'] != 200) {
			$this->mdt->updateAntreanBridgeLog($dbantrean->table('reservasi'), $idreservasi, array_merge(['STATUS' => $status, 'SEND_ANTROL_JKN' => 0, 'SEND_DATE' => date('Y-m-d H:i:s'), 'ERROR' => $this->bridgeResponseMessage($antreanbpjs)], $this->bridgeTraceData($antreanbpjs)));
		} else {
			$this->mdt->updateAntreanBridgeLog($dbantrean->table('reservasi'), $idreservasi, array_merge(['STATUS' => $status, 'SEND_ANTROL_JKN' => 1, 'SEND_DATE' => date('Y-m-d H:i:s')], $this->bridgeTraceData($antreanbpjs)));
		}
		return $antreanbpjs;
	}

	public function antreanreservasi_insert($tanggal, $kodeBook = '', $kartu, $hp, $rm, $jnskunjungan, $referensi, $statusreservasi, $timestampreservasi, $byreservasi, $statusantrol, $antrean, $poli, $dpjp, $carabayar = 2, $idjadwal = '', $idpasien = '', $jenispasien = 'JKN', $jampraktek = '', $pasienbaru = 0, $nik = '', $namapasien = '', $tgllahir = '')
	{
		$this->db->transBegin();
		$this->dbantrean->transBegin();
		try {
			if ($statusreservasi == 'in' && $tanggal != date('Y-m-d')) throw new \Exception('Hanya bisa check-in pasien dengan antrean hari ini saja');
			$kode = $this->resolveKodeBooking($kodeBook);
			$pasien = $this->resolvePasienReservasi($this->db, $idpasien, $rm, $pasienbaru, $namapasien, $kartu, $nik, $hp, $tgllahir);
			if (trim((string) $rm) === '') {
				$patientRow = $this->db->table('m_pasien')->select('NOMR')->where('ID', $pasien)->get()->getRowArray();
				$rm = (string) ($patientRow['NOMR'] ?? '');
			}
			$jadwalPraktek = $this->resolveJadwalPraktek($poli, $dpjp, $tanggal, $idjadwal, $jampraktek);
			$jadwal = $jadwalPraktek['jadwal'];
			$praktekjam = $jadwalPraktek['praktekjam'];
			if ($statusreservasi == 'in') $this->assertJadwalBelumSelesai($jadwal, $tanggal);
			$jnskunjungan = $jnskunjungan == '99' ? '1' : $jnskunjungan;

			$reservasiTable = $this->dbantrean->table('reservasi');
			$insert = $this->mdt->reservasi_insert(
				$reservasiTable,
				$jadwal,
				$pasien,
				$kode,
				$tanggal,
				$kartu,
				$hp,
				$rm,
				$jnskunjungan,
				$referensi,
				$statusreservasi,
				$timestampreservasi,
				$byreservasi,
				$statusantrol,
				$pasienbaru,
				$carabayar
			);
			if ($insert == false) throw new \Exception('Reservasi gagal disimpan');
			$idreservasi = $this->dbantrean->insertID();

			$ambil = $statusreservasi == 'in' ? 1 : 0;
			$logTasks = $statusreservasi == 'in' ? [1] : [];
			$jkn = $this->db->table('m_carabayar')->select('JKN')->where('ID', $carabayar)->get()->getRowArray();
			$jkn = $jkn['JKN'] ?? 0;
			$antreanData = $this->createAntreanReservasi($this->dbantrean, $jadwal, $poli, $dpjp, $tanggal, $carabayar, $jkn, $idreservasi, $antrean, $ambil, null, null, null, $logTasks);
			$idantrian = $antreanData['id'];
			$antreanfull = $antreanData['antrean'];
			$nomor = $antreanData['nomor'];
			$estimasi = $antreanData['estimasi'];

			$data = [
				'id_antrean' => $idantrian,
				'antrean' => $antreanfull,
				'booking' => $kode,
				'channel' => $this->get_channel_display()[1],
				'poli' => $this->get_poli_array()[$poli],
				'estimasi' => $estimasi
			];

			if ($statusantrol == 0) {
				$this->sendTambahAntreanBpjs($this->dbantrean, $idreservasi, [
					'jadwal' => $jadwal,
					'poli' => $poli,
					'dpjp' => $dpjp,
					'tanggal' => $tanggal,
					'estimasi' => $estimasi,
					'kode' => $kode,
					'jenispasien' => $jenispasien,
					'kartu' => $kartu,
					'nik' => $nik,
					'hp' => $hp,
					'pasienbaru' => $pasienbaru,
					'rm' => $rm,
					'praktekjam' => $praktekjam,
					'jnskunjungan' => $jnskunjungan,
					'referensi' => $referensi,
					'antrean' => $antreanfull,
					'nomor' => $nomor,
				], $statusreservasi);
			}

			$this->dbantrean->transCommit();
			$this->db->transCommit();
			return [
				'status' => true,
				'message' => 'Antrean berhasil dibuat dengan antrean = ' . $antreanfull,
				'data' => $data
			];
		} catch (\Exception $e) {
			$this->dbantrean->transRollback();
			$this->db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}

	public function batalkan_antrean_referensi(string $noReferensi, string $keterangan = ''): array
	{
		$noReferensi = trim($noReferensi);
		if ($noReferensi === '') return ['status' => false, 'message' => 'Nomor referensi kosong'];

		try {
			$reservasi = $this->dbantrean->table('reservasi r')
				->select('r.ID, r.KODE, r.SEND_ANTROL_JKN, ar.ID AS ID_ANTREAN, d.IDXDAFTAR,
					COALESCE((SELECT MAX(lt.ID_TASK) FROM log_task lt WHERE lt.ID_ANTRIAN = ar.ID), 0) AS TASK_LAST', false)
				->join('antrian_register ar', 'ar.ID_RESERVASI = r.ID', 'left')
				->join('esirs_rshasta.t_pendaftaran d', 'd.ID_ANTREAN = ar.ID', 'left')
				->where('r.NOMOR_REFERENSI', $noReferensi)
				->where('r.STATUS !=', 'cancel')
				->orderBy('r.ID', 'DESC')
				->get(1)->getRowArray();
			if (empty($reservasi)) {
				return ['status' => true, 'message' => 'Tidak ada antrean aktif untuk nomor referensi ' . $noReferensi, 'dibatalkan' => false];
			}
			if ((int) $reservasi['TASK_LAST'] > 3) {
				throw new \Exception('Antrean ' . $reservasi['KODE'] . ' tidak dapat dibatalkan karena pasien sudah dilayani (task ' . $reservasi['TASK_LAST'] . ')');
			}

			$logData = ['SEND_DATE' => date('Y-m-d H:i:s')];
			if ($reservasi['SEND_ANTROL_JKN'] == '1') {
				$bridge = new Lbridgeantrean();
				$response = $bridge->antreanBatal($reservasi['KODE'], $keterangan);
				$logData = array_merge($logData, $this->bridgeTraceData($response));
				if ((string) ($response['code'] ?? '') !== '200') {
					$logData['ERROR'] = $this->bridgeResponseMessage($response);
					$this->mdt->updateAntreanBridgeLog($this->dbantrean->table('reservasi'), $reservasi['ID'], $logData);
					throw new \Exception($this->bridgeResponseMessage($response) ?: 'BPJS gagal membatalkan antrean');
				}
			}

			$this->dbantrean->transBegin();
			try {
				$updated = $this->mdt->updateAntreanBridgeLog($this->dbantrean->table('reservasi'), $reservasi['ID'], array_merge($logData, ['STATUS' => 'cancel', 'KETERANGAN_BATAL' => $keterangan]));
				if ($updated === false) throw new \Exception('Status reservasi gagal diperbarui');
				if (!empty($reservasi['ID_ANTREAN'])) {
					// antrian_register.STATUS tidak punya nilai 'cancel', penanda batal cukup log_task 99.
					$log = $this->mdt->log_antrian_insert($this->dbantrean->table('log_task'), 99, $reservasi['ID_ANTREAN'], empty($reservasi['IDXDAFTAR']) ? null : $reservasi['IDXDAFTAR']);
					if ($log === false) throw new \Exception('Log pembatalan antrean gagal dibuat');
				}
				$this->dbantrean->transCommit();
			} catch (\Throwable $e) {
				$this->dbantrean->transRollback();
				throw $e;
			}

			return ['status' => true, 'message' => 'Antrean ' . $reservasi['KODE'] . ' berhasil dibatalkan', 'dibatalkan' => true, 'booking' => $reservasi['KODE']];
		} catch (\Exception $e) {
			return ['status' => false, 'message' => $e->getMessage()];
		}
	}

	private function assertJadwalBelumSelesai($idjadwal, $tanggal)
	{
		$jadwal = $this->mdt->get_utama_id('m_jadwal_dokter', $idjadwal);
		$jamSelesai = trim((string) ($jadwal['JAM_SELESAI'] ?? ''));
		if ($jamSelesai === '') return;

		$batas = strtotime($tanggal . ' ' . $jamSelesai);
		if ($batas === false) return;
		if (strtotime(datenow()) > $batas) {
			throw new \Exception('Jadwal praktek dokter sudah selesai pada jam ' . date('H:i', $batas) . ', check-in tidak bisa dilakukan');
		}
	}

	private function adaJadwalBelumTutup(array $jadwalList, string $tanggal): bool
	{
		$sekarang = strtotime(datenow());
		foreach ($jadwalList as $jadwal) {
			$jamMulai = trim((string) ($jadwal['JAM_MULAI'] ?? ''));
			$jamSelesai = trim((string) ($jadwal['JAM_SELESAI'] ?? ''));
			$batas = strtotime($tanggal . ' ' . $jamSelesai);
			if ($jamSelesai === '' || $batas === false) return true;

			if ($jamSelesai <= $jamMulai) $batas = strtotime('+1 day', $batas);
			if ($sekarang <= $batas) return true;
		}
		return false;
	}

	public function checkinReservasi(string $kode): array
	{
		$book = $this->dbantrean->table('reservasi')->where('KODE', trim($kode))->get()->getRowArray();
		if (empty($book)) throw new \Exception('Kode booking tidak ditemukan');
		if ($book['STATUS'] === 'in') throw new \Exception('Antrean sudah check-in');
		if ($book['STATUS'] === 'cancel') throw new \Exception('Antrean sudah dibatalkan');
		if ($book['TANGGAL'] !== date('Y-m-d')) throw new \Exception('Hanya bisa check-in pasien dengan antrean hari ini saja');
		$this->assertJadwalBelumSelesai($book['IDJADWAL'], $book['TANGGAL']);

		$this->dbantrean->transBegin();
		try {
			$this->dbantrean->table('reservasi')->where('ID', $book['ID'])->where('STATUS', 'take')->update(['STATUS' => 'in']);
			if ($this->dbantrean->affectedRows() !== 1) throw new \Exception('Reservasi gagal diperbarui atau sudah diproses');
			$this->dbantrean->table('antrian_register')->where('ID_RESERVASI', $book['ID'])->update(['STATUS' => 'belum', 'JAM_AMBIL' => datenow()]);
			if ($this->dbantrean->affectedRows() < 1) throw new \Exception('Status antrean gagal diperbarui');
			$antrean = $this->dbantrean->table('antrian_register')->where('ID_RESERVASI', $book['ID'])->get()->getRowArray();
			if (empty($antrean)) throw new \Exception('Data antrean register tidak ditemukan untuk reservasi ini');
			if (!$this->mdt->log_antrian_insert($this->dbantrean->table('log_task'), 1, $antrean['ID'])) throw new \Exception('Log antrean gagal dibuat');
			$this->dbantrean->transCommit();
			return $antrean;
		} catch (\Throwable $e) {
			$this->dbantrean->transRollback();
			throw $e;
		}
	}

	public function resolveAntreanKlinik($idantrean)
	{
		$register = $this->dbantrean->table('antrian_register')->where('ID', $idantrean)->get()->getRowArray();
		if (empty($register)) throw new \Exception('Data antrean register tidak ditemukan');
		if (empty($register['JAM_AMBIL'])) {
			$this->dbantrean->table('antrian_register')->where('ID', $idantrean)->update(['STATUS' => 'selesai', 'JAM_AMBIL' => datenow(), 'JAM_PANGGIL' => datenow(), 'SELISIH_DETIK' => 0, 'SELISIH_VALUE' => '0 detik', 'TASK_ID' => 3]);
			if ($this->dbantrean->affectedRows() < 1) throw new \Exception('Status antrean gagal diperbarui');
		}
		$klinik = $this->dbantrean->table('antrian_klinik')->where('IDREG_ANTRIAN', $idantrean)->get()->getRowArray();
		if (empty($klinik)) throw new \Exception('Data antrean klinik tidak ditemukan untuk reservasi ini');
		if (empty($klinik['JAM_MULAI'])) {
			$this->dbantrean->table('antrian_klinik')->where('ID', $klinik['ID'])->update(['STATUS' => 'siap', 'JAM_MULAI' => datenow()]);
			if ($this->dbantrean->affectedRows() < 1) throw new \Exception('Status antrean klinik gagal diperbarui');
		}
	}

	public function antreanreservasi_pendaftaran($idx)
	{
		$this->db->transBegin();
		$this->dbantrean->transBegin();
		try {
			$pendaftaran = $this->db->table('t_pendaftaran d')
				->select("
					d.IDXDAFTAR,
					d.IDXPASIEN,
					d.TGLREG,
					d.JAMREG,
					d.KDPOLY,
					d.KDDOKTER,
					d.IDCARABAYAR,
					d.KDRUJUK,
					d.NORUJUK,
					d.NO_KONTROL,
					d.NOKARTU,
					d.NOMR,
					d.ID_ANTREAN,
					d.NO_ANTREAN,
					d.PASIENBARU,
					p.NOKTP,
					p.NOHP,
					b.JKN
				")
				->join('m_pasien p', 'p.ID = d.IDXPASIEN', 'left')
				->join('m_carabayar b', 'b.ID = d.IDCARABAYAR', 'left')
				->where('d.IDXDAFTAR', $idx)
				->get()->getRowArray();
			if (empty($pendaftaran)) throw new \Exception('Data pendaftaran tidak ditemukan');

			$tanggal = $pendaftaran['TGLREG'];
			$poli = $pendaftaran['KDPOLY'];
			$dpjp = $pendaftaran['KDDOKTER'];
			$idantrean = $pendaftaran['ID_ANTREAN'];
			$antrean = trim($pendaftaran['NO_ANTREAN'] ?? '');
			if ($antrean === '' || empty($idantrean)) throw new \Exception('Nomor antrean belum tersedia');

			$jadwalPraktek = $this->resolveJadwalPraktek($poli, $dpjp, $tanggal);
			$jadwal = $jadwalPraktek['jadwal'];
			$praktekjam = $jadwalPraktek['praktekjam'];

			$jenisKunjungan = $pendaftaran['JKN'] == '0' ? '1' : ($pendaftaran['KDRUJUK'] == '99' ? '1' : $pendaftaran['KDRUJUK']);
			$referensi = $pendaftaran['KDRUJUK'] == '3' ? $pendaftaran['NO_KONTROL'] : $pendaftaran['NORUJUK'];

			$reservasi = $this->dbantrean->table('reservasi r')
				->select('r.*, ar.ID AS IDANTREAN, ar.ANTRIAN')
				->join('antrian_register ar', 'ar.ID_RESERVASI = r.ID')
				->where('r.IDXPASIEN', $pendaftaran['IDXPASIEN'])
				->where('r.IDJADWAL', $jadwal)
				->where('r.TANGGAL', $tanggal)
				->where('r.STATUS !=', 'cancel')
				->orderBy('r.ID', 'DESC')
				->get()->getRowArray();
			if (!empty($reservasi) && $reservasi['IDANTREAN'] != $idantrean) {
				$this->db->table('t_pendaftaran')
					->where('IDXDAFTAR', $pendaftaran['IDXDAFTAR'])
					->update([
						'ID_ANTREAN' => $reservasi['IDANTREAN'],
						'NO_ANTREAN' => $reservasi['ANTRIAN']
					]);
				$idantrean = $reservasi['IDANTREAN'];
				$antrean = $reservasi['ANTRIAN'];
			}
			if (empty($reservasi) && !empty($idantrean)) {
				$reservasi = $this->dbantrean->table('reservasi r')
					->select('r.*')
					->join('antrian_register ar', 'ar.ID_RESERVASI = r.ID')
					->where('ar.ID', $idantrean)
					->where('r.IDXPASIEN', $pendaftaran['IDXPASIEN'])
					->where('r.IDJADWAL', $jadwal)
					->where('r.TANGGAL', $tanggal)
					->where('r.STATUS !=', 'cancel')
					->orderBy('r.ID', 'DESC')
					->get()->getRowArray();
			}

			$estimasi = $this->mdt->estimasi_klinik($jadwal, $poli, $dpjp, $tanggal);
			$reservasinew = false;
			$caraBayarBerubah = false;
			if (!empty($reservasi)) {
				$idreservasi = $reservasi['ID'];
				$kode = $reservasi['KODE'];
				$this->dbantrean->table('reservasi')
					->where('ID', $idreservasi)
					->update([
						'NOMOR_KARTU' => $pendaftaran['NOKARTU'],
						'JENIS_RUJUKAN' => $jenisKunjungan,
						'NOMOR_REFERENSI' => $referensi,
						'CARA_BAYAR' => $pendaftaran['IDCARABAYAR'],
						'STATUS' => 'in'
					]);
				$cekjkn = $this->dbantrean->table('reservasi r')
					->select('r.CARA_BAYAR, cb.JKN, ar.ANTRIAN')
					->join('esirs_rshasta.m_carabayar cb', 'cb.ID = r.CARA_BAYAR')
					->join('antrian_register ar', 'r.ID = ar.ID_RESERVASI', 'left')
					->where('r.ID', $idreservasi)
					->get()->getRowArray();
				$batalnewreservasi = false;
				if ($reservasi['SEND_ANTROL_JKN'] == '1') {
					if ($cekjkn['JKN'] != $pendaftaran['JKN']) {
						$bridge = new Lbridgeantrean();
						$batal = $bridge->antreanBatal($reservasi['KODE'], 'Pasien ubah cara bayar');
						$this->mdt->updateAntreanBridgeLog($this->dbantrean->table('reservasi'), $reservasi['ID'], array_merge(['STATUS' => 'cancel', 'KETERANGAN_BATAL' => 'Pasien ubah cara bayar'], $this->bridgeTraceData($batal)));
						if ($batal['code'] != 200) throw new \Exception('Batal antrean gagal');
						$batalnewreservasi = true;
					} else {
						$this->resolveAntreanKlinik($idantrean);
						$this->db->transCommit();
						$this->dbantrean->transCommit();
						return [
							'status' => true,
							'message' => 'Reservasi BPJS sudah pernah terkirim',
							'data' => [
								'id_reservasi' => $reservasi['ID'],
								'booking' => $reservasi['KODE'],
								'antrean' => $antrean,
								'send_antrol' => 1,
							],
						];
					}
				} else {
					if ($cekjkn['JKN'] != $pendaftaran['JKN']) {
						$this->dbantrean->table('reservasi')
							->where('ID', $reservasi['ID'])
							->update([
								'STATUS' => 'cancel',
								'KETERANGAN_BATAL' => 'Pasien ubah cara bayar',
							]);
						$batalnewreservasi = true;
					}
				}
				if (empty($cekjkn['ANTRIAN'])) {
					$reservasinew = true;
				}
				if ($batalnewreservasi) {
					$caraBayarBerubah = true;
					$kode = $this->resolveKodeBooking();
					$cekUpdate = $this->mdt->cek_update($this->dbantrean->table('update_antrian_klinik'), $poli, $dpjp, $pendaftaran['JKN'] == '1' ? 0 : 1, $tanggal, true);
					if ($cekUpdate['status'] == false) throw new \Exception($cekUpdate['message']);
					$insert = $this->mdt->reservasi_insert(
						$this->dbantrean->table('reservasi'),
						$jadwal,
						$pendaftaran['IDXPASIEN'],
						$kode,
						$tanggal,
						$pendaftaran['NOKARTU'],
						$pendaftaran['NOHP'],
						$pendaftaran['NOMR'],
						$jenisKunjungan,
						$referensi,
						'in',
						$pendaftaran['JAMREG'] ?? datenow(),
						2,
						0,
						$pendaftaran['PASIENBARU'] ?? 0,
						$pendaftaran['IDCARABAYAR']
					);
					if ($insert == false) throw new \Exception('Reservasi gagal disimpan');
					$idreservasi = $this->dbantrean->insertID();
					$reservasinew = true;
				}
			} else {
				$kode = $this->resolveKodeBooking();
				$insert = $this->mdt->reservasi_insert(
					$this->dbantrean->table('reservasi'),
					$jadwal,
					$pendaftaran['IDXPASIEN'],
					$kode,
					$tanggal,
					$pendaftaran['NOKARTU'],
					$pendaftaran['NOHP'],
					$pendaftaran['NOMR'],
					$jenisKunjungan,
					$referensi,
					'in',
					$pendaftaran['JAMREG'] ?? datenow(),
					2,
					0,
					$pendaftaran['PASIENBARU'] ?? 0,
					$pendaftaran['IDCARABAYAR']
				);
				if ($insert == false) throw new \Exception('Reservasi gagal disimpan');
				$idreservasi = $this->dbantrean->insertID();
				$reservasinew = true;
			}
			if ($reservasinew) {
				$antreanreg = $this->dbantrean->table('antrian_register')
					->where('ID', $idantrean)
					->where('TANGGAL', $tanggal)
					->where('IDJADWAL', $jadwal)
					->where('IDPOLY', $poli)
					->where('DPJP', $dpjp)
					->get()->getRowArray();
				if (!empty($antreanreg)) {
					$updated = $this->dbantrean->table('antrian_register')
						->where('ID', $idantrean)
						->update([
							'ID_RESERVASI' => $idreservasi,
							'CARA_BAYAR' => $pendaftaran['IDCARABAYAR'],
						]);
					if ($updated == false) throw new \Exception('Relasi antrean gagal diperbarui');
					$antrean = $antreanreg['ANTRIAN'];

					if ($caraBayarBerubah) {
						$cekUpdate = $this->mdt->cek_update($this->dbantrean->table('update_antrian_klinik'), $poli, $dpjp, $pendaftaran['JKN'], $tanggal);
						if ($cekUpdate['status'] == false) throw new \Exception($cekUpdate['message']);
					}
				} else {
					$antreanData = $this->createAntreanReservasi($this->dbantrean, $jadwal, $poli, $dpjp, $tanggal, $pendaftaran['IDCARABAYAR'], $pendaftaran['JKN'], $idreservasi, '', 1, $estimasi, $pendaftaran['IDXDAFTAR'], $pendaftaran['JAMREG'] ?? null, [1, 2]);
					$idantrean = $antreanData['id'];
					$antrean = $antreanData['antrean'];
					$estimasi = $antreanData['estimasi'];
					$updated = $this->db->table('t_pendaftaran')
						->where('IDXDAFTAR', $pendaftaran['IDXDAFTAR'])
						->update([
							'ID_ANTREAN' => $idantrean,
							'NO_ANTREAN' => $antrean,
						]);
					if ($updated == false) throw new \Exception('Antrean pendaftaran gagal diperbarui');
				}
			}
			$this->resolveAntreanKlinik($idantrean);

			$antreanArray = explode('-', $antrean);
			$nomor = (int) end($antreanArray);
			if ($nomor < 1) throw new \Exception('Format nomor antrean tidak valid');

			$send = $this->sendTambahAntreanBpjs($this->dbantrean, $idreservasi, [
				'jadwal' => $jadwal,
				'poli' => $poli,
				'dpjp' => $dpjp,
				'tanggal' => $tanggal,
				'estimasi' => $estimasi,
				'kode' => $kode,
				'jenispasien' => $pendaftaran['JKN'] == '1' ? 'JKN' : 'NON JKN',
				'kartu' => $pendaftaran['NOKARTU'],
				'nik' => $pendaftaran['NOKTP'],
				'hp' => $pendaftaran['NOHP'],
				'pasienbaru' => $pendaftaran['PASIENBARU'] ?? 0,
				'rm' => $pendaftaran['NOMR'],
				'praktekjam' => $praktekjam,
				'jnskunjungan' => $jenisKunjungan,
				'referensi' => $referensi,
				'antrean' => $antrean,
				'nomor' => $nomor,
			]);
			if ($send['code'] != 200) $message = 'Reservasi berhasil disimpan, namun gagal terkirim ke BPJS';
			else $message = 'Reservasi berhasil dikirim ke BPJS';

			$this->db->transCommit();
			$this->dbantrean->transCommit();
			return [
				'status' => true,
				'message' => $message,
				'data' => [
					'id_reservasi' => $idreservasi,
					'booking' => $kode,
					'antrean' => $antrean,
					'send_antrol' => $send['code'] == 200 ? 1 : 0
				],
			];
		} catch (\Exception $e) {
			$this->db->transRollback();
			$this->dbantrean->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
			];
		}
	}

	public function tindaklanjutKontrolDanRujukInternal(int $idxdaftar, string $kunjungan = 'kontrol'): array
	{
		if ($idxdaftar <= 0) {
			throw new \InvalidArgumentException('Parameter idxdaftar wajib diisi dan berupa angka valid.');
		}

		// 1. Ambil data pendaftaran awal
		$daftarAwal = $this->db->table('t_pendaftaran a')
			->select('a.*, b.NAMA as NAMA_PASIEN')
			->join('m_pasien b', 'b.ID = a.IDXPASIEN', 'left')
			->where('a.IDXDAFTAR', $idxdaftar)
			->get()->getRowArray();

		if (empty($daftarAwal) || (int) $daftarAwal['BATAL'] !== 0) {
			$namaPasien = !empty($daftarAwal['NAMA_PASIEN']) ? $daftarAwal['NAMA_PASIEN'] : "IDXDAFTAR {$idxdaftar}";
			throw new \RuntimeException("Data pendaftaran dengan nama pasien {$namaPasien} tidak ditemukan atau telah dibatalkan.");
		}

		$norawat = trim((string) ($daftarAwal['NORAWAT'] ?? ''));
		if ($norawat === '') {
			$namaPasien = !empty($daftarAwal['NAMA_PASIEN']) ? $daftarAwal['NAMA_PASIEN'] : "IDXDAFTAR {$idxdaftar}";
			throw new \RuntimeException("Nomor rawat tidak ditemukan pada pendaftaran dengan nama pasien {$namaPasien}.");
		}

		$tgl = !empty($daftarAwal['TL_TGL_KONTROL']) ? $daftarAwal['TL_TGL_KONTROL'] : (!empty($daftarAwal['TL_TANGGAL_KONTROL']) ? $daftarAwal['TL_TANGGAL_KONTROL'] : date('Y-m-d'));
		$now = datenow();
		$hari = dateformatindo($tgl, '13');
		$idPasien = (int) $daftarAwal['IDXPASIEN'];
		$nomr = trim((string) ($daftarAwal['NOMR'] ?? ''));

		// 2. Ambil data master pasien
		$pasien = $this->db->table('m_pasien')
			->where('ID', $idPasien)
			->get()->getRowArray();

		// 3. Tentukan poli tujuan: kontrol dari TL_POLY_KONTROL, rujuk internal dari TL_KE_KLINIK_LAIN
		$kdPoly = $kunjungan == 'kontrol' ? $daftarAwal['TL_POLY_KONTROL'] : $daftarAwal['TL_KE_KLINIK_LAIN'];
		if (empty($kdPoly)) {
			throw new \RuntimeException("Poli tujuan {$kunjungan} kosong atau tidak valid");
		}

		// 4. Tentukan dokter tujuan: kontrol di poli yang sama boleh memakai dokter kunjungan asal,
		// sedangkan kontrol beda poli dan rujuk internal wajib memilih dokter di form tindak lanjut
		$kdDokter = $daftarAwal['TL_KDDOKTER_RUJUK_KLINIK'];
		if (empty($kdDokter) && $kunjungan == 'kontrol' && $kdPoly == $daftarAwal['KDPOLY']) {
			$kdDokter = !empty($daftarAwal['KDDOKTER']) ? $daftarAwal['KDDOKTER'] : $daftarAwal['DPJP'];
		}
		if (empty($kdDokter)) {
			throw new \RuntimeException("Dokter tujuan {$kunjungan} kosong atau tidak valid");
		}

		// 5. Cari jadwal dokter aktif di poli hari ini
		$jadwal = 0;
		$jadwalList = $this->mdt->jadwal_dokter($kdPoly, $kdDokter, $tgl);
		if (!empty($jadwalList)) {
			$jadwal = (int) $jadwalList[0]['ID'];
		} else {
			$namaPoli = $this->db->table('m_poly')->where('ID', $kdPoly)->get()->getRowArray()['NAMA'];
			throw new \RuntimeException("Jadwal dokter tidak ditemukan di poli {$namaPoli} pada hari {$hari}.");
		}

		$today = date('Y-m-d');
		$jenisKunjungan = $kunjungan == 'kontrol' ? '3' : '2';
		$noReferensi = $kunjungan == 'kontrol'
			? (!empty($daftarAwal['TL_SURKON']) ? $daftarAwal['TL_SURKON'] : (!empty($daftarAwal['NO_KONTROL']) ? $daftarAwal['NO_KONTROL'] : ($daftarAwal['NO_SEP'] ?? '')))
			: (!empty($daftarAwal['NORUJUK']) ? $daftarAwal['NORUJUK'] : ($daftarAwal['NO_SEP'] ?? ''));
		$noKartu = $daftarAwal['NOKARTU'];
		$noHp = $pasien['NOHP'];
		$idCarabayar = (int) ($daftarAwal['IDCARABAYAR'] ?: 1);
		$kelompokPasien = (int) ($daftarAwal['IDKELOMPOK_PASIEN'] ?? ($idCarabayar == 2 ? 2 : ($idCarabayar == 7 ? 3 : 1)));
		$isJkn = ($idCarabayar == 2) ? 1 : 0;
		$statusAntrol = $isJkn == 1 ? 0 : 1;
		$poliarray = explode('-', $this->get_allpoli_array_2(['ID' => $kdPoly])[$kdPoly] ?? '-');
		$dpjparray = explode('-', $this->get_alldpjp_array_2(['ID' => $kdDokter])[$kdDokter] ?? '-');
		$poli = $poliarray[0] ?? '';
		$dpjp = $dpjparray[0] ?? '';
		if ($poli === '' || $dpjp === '') {
			throw new \RuntimeException("Poli/dokter BPJS belum dipetakan ke master lokal");
		}

		if ($tgl > $today) {
			if ($kunjungan == 'kontrol') {
				if ($kdPoly == $daftarAwal['KDPOLY'] && $kdDokter == $daftarAwal['KDDOKTER'] && !empty($daftarAwal['NO_SEP']) && $isJkn == 1) {
					return (new Lbpjs_vclaim)->save_surkon($daftarAwal['NO_SEP'], $dpjp, $poli, $tgl, $idxdaftar);
				}
			}

			// Cek apakah reservasi sudah pernah dibuat sebelumnya untuk kunjungan selain kontrol JKN dokter/poli sama
			$cekReservasiLain = $this->dbantrean->table('reservasi r')
				->select('r.*, ar.ANTRIAN, ar.NOMOR_ANTRIAN, ar.ID as ID_ANTREAN')
				->join('antrian_register ar', 'ar.ID_RESERVASI = r.ID', 'left')
				->where('r.IDXPASIEN', $idPasien)
				->where('r.TANGGAL', $tgl)
				->where('r.STATUS !=', 'cancel');
			if (!empty($noReferensi)) {
				$cekReservasiLain->where('r.NOMOR_REFERENSI', $noReferensi);
			}
			$existReservasiLain = $cekReservasiLain->orderBy('r.ID', 'DESC')->get(1)->getRowArray();
			if (!empty($existReservasiLain)) {
				return [
					'status' => true,
					'message' => 'Antrean reservasi sudah pernah dibuat sebelumnya.',
					'data' => [
						'id_reservasi' => $existReservasiLain['ID'],
						'booking' => $existReservasiLain['KODE'],
						'id_antrean' => $existReservasiLain['ID_ANTREAN'],
						'antrean' => $existReservasiLain['ANTRIAN'] ?? '',
					]
				];
			}

			return $this->antreanreservasi_insert(
				$tgl,
				'',
				$noKartu,
				$noHp,
				$nomr,
				$jenisKunjungan,
				$noReferensi,
				'take',
				$now,
				2,
				$statusAntrol,
				'',
				$kdPoly,
				$kdDokter,
				$idCarabayar,
				'',
				$idPasien,
				$isJkn ? 'JKN' : 'NON JKN',
				'',
				0,
				$pasien['NOKTP']
			);
		}

		if ($tgl < $today) {
			throw new \RuntimeException("Tanggal tindak lanjut ({$tgl}) tidak boleh tanggal yang sudah lewat.");
		}

		// 6. Cek pendaftaran
		$cekDaftar = $this->db->table('t_pendaftaran')
			->where('NORAWAT', $norawat)
			->where('KDPOLY', $kdPoly)
			->where('TGLREG', $tgl)
			->where('BATAL', 0)
			->where('IDXDAFTAR !=', $idxdaftar)
			->get()->getRowArray();

		if (!empty($cekDaftar)) {
			$cekAsesment = $this->db->table('t_diagnosadanterapi')->where('IDXDAFTAR', $cekDaftar['IDXDAFTAR'])->get()->getRowArray();
			if (!empty($cekDaftar['ID_ANTREAN']) && empty($cekAsesment)) {
				$this->dbantrean->table('antrian_klinik')
					->where('IDREG_ANTRIAN', $cekDaftar['ID_ANTREAN'])
					->update([
						'STATUS'    => 'siap',
						'JAM_MULAI' => $now,
					]);
			}

			return [
				'status'           => true,
				'already_admitted' => true,
				'message'          => 'Pendaftaran kontrol hari yang sama sudah pernah diproses untuk pasien ini.',
				'idxdaftar'        => $cekDaftar['IDXDAFTAR'],
				'norawat'          => $norawat,
				'id_antrean'       => $cekDaftar['ID_ANTREAN'],
				'antrean'          => $cekDaftar['NO_ANTREAN'],
				'kdpoly'           => $kdPoly,
				'kddokter'         => $kdDokter
			];
		}

		// Dicek setelah cek pendaftaran agar tembak ulang pasien yang sudah terdaftar tetap mengembalikan datanya
		if (!$this->adaJadwalBelumTutup($jadwalList, $tgl)) {
			$jamPraktek = implode(', ', array_map(static fn($j) => $j['JAM_MULAI'] . '-' . $j['JAM_SELESAI'], $jadwalList));
			throw new \RuntimeException("Poli " . ($poliarray[1] ?? '') . " sudah tutup hari ini (jam praktek {$jamPraktek}).");
		}

		// 7. Status pembayaran hari ini
		if ($idCarabayar == 2) {
			$statusBayarDetail = 'LUNAS';
			$statusBayarHeader = 'SELESAI';
			$isLunas = 1;
			$selesai = $now;
		} elseif ($idCarabayar == 7) {
			$statusBayarDetail = 'BELUM';
			$statusBayarHeader = 'BELUM';
			$isLunas = 0;
			$selesai = null;
		} else {
			$statusBayarDetail = 'BELUM';
			$statusBayarHeader = 'BELUM';
			$isLunas = 0;
			$selesai = null;
		}

		$this->db->transBegin();
		$this->dbantrean->transBegin();

		try {
			// A. Buat Data Reservasi
			$kodeBooking = $this->resolveKodeBooking();

			$this->mdt->reservasi_insert(
				$this->dbantrean->table('reservasi'),
				$jadwal,
				$idPasien,
				$kodeBooking,
				$tgl,
				$noKartu,
				$noHp,
				$nomr,
				$jenisKunjungan,
				$noReferensi,
				'in',
				$now,
				2,
				$statusAntrol,
				0,
				$idCarabayar
			);
			$idReservasi = $this->dbantrean->insertID();

			// B. Hitung Nomor Antrean
			$where = "AND `IDJADWAL` = '{$jadwal}' AND `IDPOLY` = '{$kdPoly}' AND `DPJP` = '{$kdDokter}'";
			$maxAntrean = $this->mdt->antrian_max($tgl, $where);
			$nomor = ($maxAntrean[0]['NOMOR'] ?? 0) + 1;
			$codeList = $this->mdt->antrian_code($kdPoly, $kdDokter);
			$code = $codeList[0]['KODE'] ?? 'A';
			$antrean = $code . '-' . $nomor;

			// C. Buat Antrian di antrian_register
			$dataAntrianReg = [
				'ID_CHANNEL_DISPLAY' => 1,
				'ID_LOKET'           => 1,
				'ID_RESERVASI'       => $idReservasi,
				'IDJADWAL'           => $jadwal,
				'IDPOLY'             => $kdPoly,
				'DPJP'               => $kdDokter,
				'NOMOR_ANTRIAN'      => $nomor,
				'ANTRIAN'            => $antrean,
				'TANGGAL'            => $tgl,
				'JAM_AMBIL'          => $now,
				'JAM_PANGGIL'        => $now,
				'SELISIH_DETIK'      => '0',
				'SELISIH_VALUE'      => '00:00:00',
				'CARA_BAYAR'         => $idCarabayar,
				'STATUS'             => 'terpanggil',
				'TASK_ID'            => 3,
				'CREATEDDATE'        => $now,
			];
			$this->dbantrean->table('antrian_register')->insert($dataAntrianReg);
			$idAntrean = $this->dbantrean->insertID();
			if (!$idAntrean) {
				throw new \RuntimeException('Gagal membuat antrean di tabel antrian_register.');
			}

			// D. Buat Antrian di antrian_klinik dengan STATUS 'siap' (Siap Panggil)
			$estimasi = $this->mdt->estimasi_klinik($jadwal, $kdPoly, $kdDokter, $tgl);
			if (empty($estimasi['estmulai'])) {
				$jamMulaiPraktek = !empty($jadwalList[0]['JAM_MULAI']) ? $jadwalList[0]['JAM_MULAI'] : date('H:i');
				$estimasi = [
					'estmulai'   => $jamMulaiPraktek,
					'estselesai' => !empty($jadwalList[0]['JAM_SELESAI']) ? $jadwalList[0]['JAM_SELESAI'] : date('H:i', strtotime('+15 minutes'))
				];
			}
			$dataAntrianKlinik = [
				'IDREG_ANTRIAN'    => $idAntrean,
				'JAM_MULAI'        => $now,
				'ESTIMASI_MULAI'   => $estimasi['estmulai'] ?? null,
				'ESTIMASI_SELESAI' => $estimasi['estselesai'] ?? null,
				'STATUS'           => 'siap',
				'CREATEDDATE'      => $now,
			];
			$this->dbantrean->table('antrian_klinik')->insert($dataAntrianKlinik);

			// E. Buat Antrian di antrian_farmasi
			$dataAntrianFarmasi = [
				'IDREG_ANTRIAN'    => $idAntrean,
				'ESTIMASI_MULAI'   => null,
				'ESTIMASI_SELESAI' => null,
				'STATUS'           => 'belum',
				'CREATEDDATE'      => $now,
			];
			$this->dbantrean->table('antrian_farmasi')->insert($dataAntrianFarmasi);

			$this->mdt->cek_update($this->dbantrean->table('update_antrian_klinik'), $kdPoly, $kdDokter, $isJkn, $tgl);

			// F. Insert ke t_pendaftaran
			$dataDaftar = [
				'NORAWAT'             => $norawat,
				'IDXPASIEN'           => $idPasien,
				'NOMR'                => $nomr,
				'TGLREG'              => $tgl,
				'JAMREG'              => $now,
				'UMUR'                => $daftarAwal['UMUR'] ?? '',
				'SHIFT'               => 1,
				'PASIENBARU'          => 0,
				'KDDOKTER'            => $kdDokter,
				'DPJP'                => $kdDokter,
				'KDPOLY'              => $kdPoly,
				'JENISKASUS'          => $daftarAwal['JENISKASUS'] ?? null,
				'MINTA_RUJUKAN'       => $daftarAwal['MINTA_RUJUKAN'] ?? null,
				'IDCARABAYAR'         => $idCarabayar,
				'KDRUJUK'             => $daftarAwal['KDRUJUK'] ?: 3,
				'KDRUJUK_LAIN'        => $daftarAwal['KDRUJUK_LAIN'] ?? null,
				'STATUS_KELUAR'       => null,
				'KET_STATUS_KELUAR'   => null,
				'IDKELOMPOK_PASIEN'   => $kelompokPasien,
				'NOKARTU'             => $noKartu,
				'NO_PESERTA'          => $daftarAwal['NO_PESERTA'] ?? null,
				'NO_SEP'              => $daftarAwal['NO_SEP'] ?? null,
				'NORUJUK'             => $kunjungan == 'rujuk' ? $noReferensi : ($daftarAwal['NORUJUK'] ?? ''),
				'NO_KONTROL'          => $kunjungan == 'kontrol' ? $noReferensi : ($daftarAwal['NO_KONTROL'] ?? ''),
				'TGLRUJUK'            => $daftarAwal['TGLRUJUK'] ?? null,
				'KODE_PPK_RUJUK'      => $daftarAwal['KODE_PPK_RUJUK'] ?? null,
				'NAMA_PPK_RUJUK'      => $daftarAwal['NAMA_PPK_RUJUK'] ?? null,
				'ICD_AWAL'            => $daftarAwal['ICD_AWAL'] ?? null,
				'KELAS_RAWAT'         => $daftarAwal['KELAS_RAWAT'] ?? 5,
				'JNS_RAWAT'           => 3,
				'ID_ANTREAN'          => $idAntrean,
				'NO_ANTREAN'          => $antrean,
				'JAM_AMBIL'           => $now,
				'JAM_PANGGIL'         => $now,
				'SELISIH_PANGGIL'     => '00:00:00',
				'ISRESERVASI'         => 1,
				'ID_RESERVASI'        => $idReservasi,
				'KODE_RESERVASI'      => $kodeBooking,
				'BATAL'               => 0,
				'CREATED_DATE'        => $now,
				'CREATED_BY'          => session()->get('idp'),
				'PJ_NAMA'             => $daftarAwal['PJ_NAMA'] ?? null,
				'PJ_JENIS_KELAMIN'    => $daftarAwal['PJ_JENIS_KELAMIN'] ?? null,
				'PJ_TGL_LAHIR'        => $daftarAwal['PJ_TGL_LAHIR'] ?? null,
				'PJ_HUBUNGAN'         => $daftarAwal['PJ_HUBUNGAN'] ?? null,
				'PJ_ALAMAT'           => $daftarAwal['PJ_ALAMAT'] ?? null,
				'PJ_PHONE'            => $daftarAwal['PJ_PHONE'] ?? null,
				'PJ_PHONE_1'          => $daftarAwal['PJ_PHONE_1'] ?? null,
				'PJ_PEKERJAAN'        => $daftarAwal['PJ_PEKERJAAN'] ?? null,
				'PJ_NOKTP'            => $daftarAwal['PJ_NOKTP'] ?? null,
				'PASIEN_IS_PJ'        => $daftarAwal['PASIEN_IS_PJ'] ?? 1,
				'TRANSPORTASI_DATANG' => $daftarAwal['TRANSPORTASI_DATANG'] ?? null,
				'CATATAN'             => "Lanjutan tindak lanjut {$kunjungan} hari yang sama (IDX: {$idxdaftar})"
			];
			$this->db->table('t_pendaftaran')->insert($dataDaftar);
			$newIdxDaftar = $this->db->insertID();

			if (!$newIdxDaftar) {
				throw new \RuntimeException('Gagal insert data ke tabel t_pendaftaran.');
			}

			// G. Catat Log Task 3
			$this->dbantrean->table('log_task')->insert([
				'IDXDAFTAR'   => $newIdxDaftar,
				'ID_ANTRIAN'  => $idAntrean,
				'ID_TASK'     => 3,
				'JAM_UPDATED' => $now,
				'CREATED_BY'  => session()->get('idp')
			]);

			// H. Insert ke t_pendaftaran_iso (Pencatatan SLA ISO)
			$this->db->table('t_pendaftaran_iso')->insert([
				'IDXDAFTAR'    => $newIdxDaftar,
				'IDXPASIEN'    => $idPasien,
				'START_DAFTAR' => $now,
				'STOP_DAFTAR'  => $now,
				'KDPOLY'       => $kdPoly,
			]);

			// I. Insert ke t_billing_detail
			$unitTarif = 0;
			if ($kunjungan == 'kontrol') {
				$idTarifKonsul = 1549; // Konsultasi Dokter Spesialis Klinik
				$tarifKonsul = $this->db->table('m_tarif')
					->where('ID', $idTarifKonsul)
					->get()->getRowArray();

				$tarifNominal = (float) $this->simrs->get_tarif_nominal($idTarifKonsul, $kelompokPasien);
				$totalBilling = $tarifNominal;
				$unitTarif = !empty($tarifKonsul['ID_UNIT']) ? (int) $tarifKonsul['ID_UNIT'] : 0;

				$this->db->table('t_billing_detail')->insert([
					'IDTARIF'       => $idTarifKonsul,
					'NORAWAT'       => $norawat,
					'IDXPASIEN'     => $idPasien,
					'IDXDAFTAR'     => $newIdxDaftar,
					'KDPOLY'        => $kdPoly,
					'SHIFT'         => 1,
					'PETUGAS_INPUT' => session()->get('idp'),
					'CARABAYAR'     => $idCarabayar,
					'UNIT'          => $unitTarif,
					'QTY'           => 1,
					'TARIFRS'       => $tarifNominal,
					'JENIS_LAYANAN' => 3,
					'STATUS'        => $statusBayarDetail,
					'KDDOKTER'      => $kdDokter,
					'TGL_BAYAR'     => $tgl,
					'CREATED_DATE'  => $now,
					'CREATED_BY'    => session()->get('idp'),
					'MULAI'         => $now,
					'SELESAI'       => $selesai
				]);
			} else {
				$defaultTarif = $this->mapp->get_default_tarif($kdPoly, $kelompokPasien);
				$totalBilling = 0;
				if (!empty($defaultTarif)) {
					foreach ($defaultTarif->getResultArray() as $dt) {
						$unitTarif = !empty($dt['ID_UNIT']) ? (int) $dt['ID_UNIT'] : $unitTarif;
						$idTarifArr = explode(',', (string) ($dt['ID_TARIF'] ?? ''));
						foreach ($idTarifArr as $singleIdTarif) {
							$singleIdTarif = trim($singleIdTarif);
							if ($singleIdTarif === '') continue;
							$tarifNominal = (float) $this->simrs->get_tarif_nominal($singleIdTarif, $kelompokPasien);
							$totalBilling += $tarifNominal;
							$this->db->table('t_billing_detail')->insert([
								'IDTARIF'       => $singleIdTarif,
								'NORAWAT'       => $norawat,
								'IDXPASIEN'     => $idPasien,
								'IDXDAFTAR'     => $newIdxDaftar,
								'KDPOLY'        => $kdPoly,
								'SHIFT'         => 1,
								'PETUGAS_INPUT' => session()->get('idp'),
								'CARABAYAR'     => $idCarabayar,
								'UNIT'          => $dt['ID_UNIT'] ?? 0,
								'QTY'           => 1,
								'TARIFRS'       => $tarifNominal,
								'JENIS_LAYANAN' => 3,
								'STATUS'        => $statusBayarDetail,
								'KDDOKTER'      => $kdDokter,
								'TGL_BAYAR'     => $tgl,
								'CREATED_DATE'  => $now,
								'CREATED_BY'    => session()->get('idp'),
								'MULAI'         => $now,
								'SELESAI'       => $selesai
							]);
						}
					}
				}
			}

			// J. Insert Header t_billing
			$this->db->table('t_billing')->insert([
				'NORAWAT'      => $norawat,
				'IDXPASIEN'    => $idPasien,
				'IDXDAFTAR'    => $newIdxDaftar,
				'TGLBAYAR'     => $tgl,
				'JAMBAYAR'     => date('H:i:s'),
				'SHIFT'        => 1,
				'TOTTARIFRS'   => $totalBilling,
				'CARABAYAR'    => $idCarabayar,
				'UNIT'         => $unitTarif,
				'STATUS'       => $statusBayarHeader,
				'LUNAS'        => $isLunas,
				'CREATED_DATE' => $now,
				'CREATED_BY'   => session()->get('idp')
			]);
			$idBilling = $this->db->insertID();

			// K. Kirim data reservasi ke BPJS jika statusAntrol == 0 (pasien JKN)
			$sendBpjs = null;
			if ($statusAntrol == 0) {
				$praktekJam = !empty($jadwalList[0]['JAM_MULAI']) ? $jadwalList[0]['JAM_MULAI'] . '-' . $jadwalList[0]['JAM_SELESAI'] : '08:00-16:00';
				try {
					$sendBpjs = $this->sendTambahAntreanBpjs($this->dbantrean, $idReservasi, [
						'jadwal'       => $jadwal,
						'poli'         => $kdPoly,
						'dpjp'         => $kdDokter,
						'tanggal'      => $tgl,
						'estimasi'     => $estimasi,
						'kode'         => $kodeBooking,
						'jenispasien'  => $isJkn ? 'JKN' : 'NON JKN',
						'kartu'        => $noKartu,
						'nik'          => $pasien['NOKTP'] ?? '',
						'hp'           => $noHp,
						'pasienbaru'   => 0,
						'rm'           => $nomr,
						'praktekjam'   => $praktekJam,
						'jnskunjungan' => $jenisKunjungan,
						'referensi'    => $noReferensi ?? '',
						'antrean'      => $antrean,
						'nomor'        => $nomor,
					], 'in');
				} catch (\Throwable $e) {
					$this->dbantrean->table('reservasi')->where('ID', $idReservasi)->update([
						'STATUS'          => 'in',
						'SEND_ANTROL_JKN' => 0,
						'SEND_DATE'       => date('Y-m-d H:i:s'),
						'ERROR'           => $e->getMessage(),
					]);
				}
			}

			$this->db->transCommit();
			$this->dbantrean->transCommit();

			return [
				'status'         => true,
				'message'        => "Tindak lanjut {$kunjungan} hari yang sama berhasil diproses dengan norawat yang sama.",
				'idxdaftar'      => $newIdxDaftar,
				'idxdaftar_asal' => $idxdaftar,
				'norawat'        => $norawat,
				'id_antrean'     => $idAntrean,
				'antrean'        => $antrean,
				'nomor_antrean'  => $nomor,
				'booking'        => $kodeBooking,
				'kdpoly'         => $kdPoly,
				'kddokter'       => $kdDokter,
				'id_billing'     => $idBilling,
				'total_billing'  => $totalBilling,
				'bpjs_antrean'   => $sendBpjs
			];
		} catch (\Throwable $e) {
			$this->db->transRollback();
			$this->dbantrean->transRollback();
			throw $e;
		}
	}
}
