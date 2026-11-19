<?php
/* controller for Antrian by irfani@gmail.com on 23 Maret 2023*/

namespace App\Controllers;

use App\Libraries\Lafter;
use App\Libraries\Lantrian;
use App\Libraries\Lapp;
use App\Libraries\Lbridgeantrean;
use App\Libraries\Lbridgevclaim;
use App\Libraries\Lfrista;
use App\Libraries\Lsocket;
use App\Models\Mdt_antrian;

class Antrian extends SimrsController
{
	protected $dbantrean, $vfolder, $mantrean, $request, $libantrean, $lapp, $db, $bridge, $bridgevclaim;
	public function __construct()
	{
		$this->dbantrean = db_connect('dbantrian');
		$this->db = db_connect();
		$this->vfolder = 'antrian/';
		$this->mantrean = new Mdt_antrian();
		$this->libantrean = new Lantrian();
		$this->request = \Config\Services::request();
		$this->lapp = new Lapp();
		$this->bridge = new Lbridgeantrean();
		$this->bridgevclaim = new Lbridgevclaim();
	}

	public function getDeviceId()
	{
		try {
			$idp = session()->get('idp');
			$db = db_connect();
			$group = $db->table('employees e')
				->select('g.NAME')
				->join('user_level g', 'g.ID = e.LEVELID')
				->where('e.ID', $idp)
				->get()->getRowArray();
			$id = trim($this->request->getPost('id'));
			$dataPusher = [
				'queueId' => $id,
				'action' => 'deviceId',
				'group' => $group['NAME']
			];

			$socket = (new Lsocket())->sendSocket($dataPusher, 'trigger');
			$result = json_decode($socket, true); // decode string JSON jadi array

			if (isset($result['status']) && $result['status'] == false) {
				throw new \Exception('Gagal trigger: ' . ($result['message'] ?? ''));
			}

			return json_encode(['status' => true, 'message' => 'Trigger berhasil', 'data' => $dataPusher]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function getPrinters()
	{
		try {
			$id = $this->request->getPost('id');
			$dataPusher = [
				'queue_id' => rand(),
				'deviceId' => $id,
				'action' => 'listprinter',
			];

			$socket = (new Lsocket())->sendSocket($dataPusher, 'trigger');
			$result = json_decode($socket, true); // decode string JSON jadi array

			if (isset($result['status']) && $result['status'] == false) {
				throw new \Exception('Gagal trigger: ' . ($result['message'] ?? ''));
			}

			return json_encode(['status' => true, 'message' => 'Trigger berhasil', 'data' => $dataPusher]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	// s: Pendaftaran
	public function reg_ambiltiket()
	{
		$menuid = 367;
		$table = 'channel_display';
		$join_antrian = 'antrian_register';
		$lists = $this->mantrean->get_channel_display($table, $join_antrian);

		$data['content_title'] = 'Ambil Antrean';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['js_global'] = (new Lsocket())->js_waiting_socket();
		$data['display'] = $lists;
		return view($this->vfolder . 'ambiltiket/regular', $data);
	}
	public function get_jadwal()
	{
		try {
			$jenis = $this->request->getPost('jenis');

			if (!in_array($jenis, ['1', '2'])) {
				throw new \Exception('Parameter jenis tidak valid.');
			}
			$hari = dateformatindo(date('Y-m-d'), '13');
			$db   = db_connect();
			if ($jenis === '1') {
				$filterJenisPoly = [2, 3];
			} else {
				$filterJenisPoly = [5, 6];
			}

			$builder = $db->table('m_jadwal_dokter a')
				->select('
					a.ID,
					b.ID AS IDPOLY,
					c.ID AS DPJP,
					b.NAMA,
					c.fullname,
					b.JENISPOLY,
					b.KODE_BPJS,
					a.JAM_MULAI,
					a.JAM_SELESAI
				')
				->join('m_poly b', 'a.KDPOLY = b.ID', 'left')
				->join('v_alldokter c', 'a.IDDOKTER = c.ID', 'left')
				->where('a.HARI', $hari)
				->whereIn('b.JENISPOLY', $filterJenisPoly)
				->where('a.STATUSID', 1);
			$data = $builder->get()->getResultArray();

			$now = date('H:i');
			$hasil = [];
			foreach ($data as $row) {
				$jamMulai   = date('H:i', strtotime($row['JAM_MULAI'] . ' -1 hour'));
				$jamSelesai = date('H:i', strtotime($row['JAM_SELESAI']));
				if ($now >= $jamMulai && $now <= $jamSelesai) {
					$hasil[] = $row;
				}
			}
			return $this->response->setJSON([
				'status' => true,
				'data'   => $hasil
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function send_antrean_register()
	{
		try {
			$channel = trim($this->request->getPost('channel'));
			$jadwal = trim($this->request->getPost('jadwal'));
			$poli = trim($this->request->getPost('poli'));
			$dpjp = trim($this->request->getPost('dpjp'));
			$deviceId = trim($this->request->getPost('deviceId'));
			$queueId = trim($this->request->getPost('queueId'));
			$this->assertRegularScheduleAvailable($jadwal, $poli, $dpjp);
			$namaPoli = $this->libantrean->get_poli_array()[$poli] ?? '';
			$namaChannel = $this->libantrean->get_channel_display()[$channel];
			$where = "AND `IDJADWAL` = '{$jadwal}' AND `IDPOLY` = '{$poli}' AND `DPJP` = '{$dpjp}'";
			$nomor = ($this->mantrean->antrian_max(date('Y-m-d'), $where)[0]['NOMOR'] ?? 0) + 1;
			$code = $this->mantrean->antrian_code($poli, $dpjp)[0]['KODE'] ?? 'A';
			$antrean = $code . '-' . $nomor;
			$estimasi = $this->mantrean->estimasi_klinik($jadwal, $poli, $dpjp, date('Y-m-d'));

			$data = [
				'id' => $channel,
				'antrean' => $antrean,
				'poli' => $namaPoli,
				'channel' => $namaChannel,
				'estimasi' => $estimasi,
			];
			$dataPusher = [
				'queueId' => $queueId,
				'action' => 'take',
				'deviceId' => $deviceId,
				'print' => 'ok',
				'data' => $data
			];
			$socket = (new Lsocket())->sendSocket($dataPusher, 'updateAntreanChannel');
			$result = json_decode($socket, true);
			if (isset($result['status']) && $result['status'] == false) {
				throw new \Exception('Socket error: ' . ($result['message'] ?? ''));
			}
			return json_encode(['status' => true, 'message' => 'Antrean berhasil dikirim', 'data' => $data]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function create_antrian_regular()
	{
		$db = \Config\Database::connect('dbantrian');
		$db->transStart();
		try {
			$channel = trim($this->request->getPost('channel'));
			$jadwal = trim($this->request->getPost('jadwal'));
			$poli = trim($this->request->getPost('poli'));
			$dpjp = trim($this->request->getPost('dpjp'));
			$this->assertRegularScheduleAvailable($jadwal, $poli, $dpjp);
			$namaPoli = $this->libantrean->get_poli_array()[$poli] ?? '';
			$namaChannel = $this->libantrean->get_channel_display()[$channel];
			$where = "AND `IDJADWAL` = '{$jadwal}' AND `IDPOLY` = '{$poli}' AND `DPJP` = '{$dpjp}'";
			$nomor = ($this->mantrean->antrian_max(date('Y-m-d'), $where)[0]['NOMOR'] ?? 0) + 1;
			$code = $this->mantrean->antrian_code($poli, $dpjp)[0]['KODE'] ?? 'A';
			$antrean = $code . '-' . $nomor;

			$regTable = $db->table('antrian_register');
			$register = $this->mantrean->antrian_insert($regTable, $channel, $jadwal, $poli, $dpjp, $antrean, $nomor, 1, date('Y-m-d'));
			$antrian_id = $db->insertID();
			if ($register != true) throw new \Exception('Antrian gagal dibuat');

			$estimasi = $this->mantrean->estimasi_klinik($jadwal, $poli, $dpjp, date('Y-m-d'));
			$poliTable = $db->table('antrian_klinik');
			$klinik = $this->mantrean->antrian_klinik_farmasi_insert($poliTable, $antrian_id, $estimasi['estmulai'], $estimasi['estselesai']);
			if ($klinik != true) throw new \Exception('Antrian klinik gagal dibuat');

			$farmasiTable = $db->table('antrian_farmasi');
			$farmasi = $this->mantrean->antrian_klinik_farmasi_insert($farmasiTable, $antrian_id, null, null);
			if ($farmasi != true) throw new \Exception('Antrian farmasi gagal dibuat');

			$updTable = $db->table('update_antrian_klinik');
			$cekUpdate = $this->mantrean->cek_update($updTable, $poli, $dpjp, 0, date('Y-m-d'));
			if ($cekUpdate['status'] != true) throw new \Exception($cekUpdate['message']);

			$logTable = $db->table('log_task');
			$log = $this->mantrean->log_antrian_insert($logTable, 1, $antrian_id);
			if ($log != true) {
				throw new \Exception('Log antrian gagal dibuat');
			}

			$data = [
				'id' => $channel,
				'idreg' => $antrian_id,
				'antrean' => $antrean,
				'poli' => $namaPoli,
				'channel' => $namaChannel,
				'estimasi' => $estimasi
			];

			// $dataPusher = [
			// 	'queue_id' => rand(),
			// 	'action' => 'take',
			// 	'data' => $data
			// ];
			// $lsocket = new Lsocket();
			// $socket = $lsocket->sendSocket($dataPusher, 'updateAntreanChannel');
			// $result = json_decode($socket, true);
			// if (isset($result['status']) && $result['status'] == false) {
			// 	throw new \Exception('Socket error: ' . ($result['message'] ?? ''));
			// }

			$db->transComplete();

			return json_encode(['status' => true, 'message' => 'Antrian Berhasil dibuat', 'data' => $data]);
		} catch (\Exception $e) {
			$db->transRollback();
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function reg_panggil()
	{
		$menuid = 368;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Panggil Antrean Pendaftaran';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['js_global'] = (new Lsocket())->js_connection();

		return view($this->vfolder . 'reg_panggil', $data);
	}
	public function panggilan_register_channel()
	{
		$channel = $this->request->getPost('channel');
		$poli = $this->request->getPost('poli');
		$loket = $this->request->getPost('loket');
		$bayar = $this->request->getPost('bayar');
		$kedatangan = $this->request->getPost('kedatangan');
		try {
			$poliWhere = $poli != null ? "AND `antrian`.`IDPOLY` = '{$poli}'" : "";
			$bayarWhere = $bayar != null ? "AND `antrian`.`CARA_BAYAR` = '{$bayar}'" : "";
			$kedatanganWhere = $kedatangan != null ? ($kedatangan == '1' ? "AND `antrian`.`ID_RESERVASI` IS NULL" : "AND `antrian`.`ID_RESERVASI` IS NOT NULL") : "";
			$where = "AND (`antrian`.`STATUS` = 'belum' OR `antrian`.`STATUS` = 'terpanggil') AND `antrian`.`ID_CHANNEL_DISPLAY` = '{$channel}' AND (`antrian`.`ID_LOKET` = '{$loket}' OR `antrian`.`ID_LOKET` IS NULL) AND `reg`.`IDXDAFTAR` IS NULL {$poliWhere} {$bayarWhere} {$kedatanganWhere}";
			$data = $this->get_update_klinik($where);
			if (empty($data)) {
				$where = "AND `antrian`.`STATUS` = 'lewati' AND `antrian`.`ID_CHANNEL_DISPLAY` = '{$channel}' AND `reg`.`IDXDAFTAR` IS NULL {$poliWhere} {$bayarWhere} {$kedatanganWhere}";
				$data = $this->get_update_klinik($where);
				if (empty($data)) {
					$where = "AND (`antrian`.`STATUS` = 'selesai' OR `antrian`.`STATUS` = 'terpanggil') AND `antrian`.`ID_CHANNEL_DISPLAY` = '{$channel}' AND `reg`.`IDXDAFTAR` IS NOT NULL {$poliWhere} {$bayarWhere} {$kedatanganWhere}";
					$max = $this->mantrean->antrian_done_max($where);
					if (empty($max)) throw new \Exception('Tidak ada antrean');
					return json_encode([
						'status' => 'error',
						'message' => 'Data tidak ditemukan',
						'antrean' => $max[0]['ANTRIAN'] ?? '0',
						'poli' => $max[0]['IDPOLY'] ?? '',
					]);
				} else {
					return json_encode([
						'status' => 'success',
						'message' => 'Data berhasil di ambil',
						'data' => $data
					]);
				}
			} else {
				return json_encode([
					'status' => 'success',
					'message' => 'Data berhasil di ambil',
					'data' => $data
				]);
			}
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	private function get_update_klinik($where)
	{
		$antrian = $this->mantrean->panggil_pendaftaran($where);
		$data = [];
		foreach ($antrian as $index => $value) {
			$data[$index] = $value;
			$klinik = $this->mantrean->update_klinik($value['IDPOLY'], $value['DPJP'], date('Y-m-d'));
			$data[$index]['TOTAL_ANTRIAN'] = $klinik[0]['TOTAL_ANTRIAN'];
			$data[$index]['SISA_ANTRIAN'] = $klinik[0]['SISA_ANTRIAN'];
			$data[$index]['SISA_ANTRIAN'] = $klinik[0]['SISA_ANTRIAN'];
			$data[$index]['KUOTA_JKN'] = $klinik[0]['KUOTA_JKN'];
			$data[$index]['KUOTA_NONJKN'] = $klinik[0]['KUOTA_NONJKN'];
			$data[$index]['SISA_JKN'] = $klinik[0]['SISA_JKN'];
			$data[$index]['SISA_NONJKN'] = $klinik[0]['SISA_NONJKN'];
			$data[$index]['BELUM_PROSES'] = $this->mantrean->total_antrian($value['IDPOLY'], $value['DPJP'], "b.IDXDAFTAR IS NULL AND (a.STATUS = 'lewati' OR a.STATUS = 'belum')");
		}
		return $data;
	}
	public function update_panggilan_register()
	{
		$antrean_id = $this->request->getPost('id');
		$before_id = $this->request->getPost('before');
		$code = $this->request->getPost('code');
		$loket_id = $this->request->getPost('loket');
		$channel_id = $this->request->getPost('channel');
		$nomor_antrian = $this->request->getPost('nomor');
		$antrean = $this->request->getPost('antrean');
		$action = $this->request->getPost('action');

		$db = \Config\Database::connect('dbantrian');
		try {
			$where = "AND `antrian`.`ID` = '{$antrean_id}'";
			$antrean = $this->mantrean->panggil_pendaftaran($where);
			if ($action == 'next' || $action == 'skip') {
				if ($action == 'next') {
					$cekDaftar = $this->mantrean->antrian_cek_daftar($where);
					if (empty($cekDaftar)) throw new \Exception('Silahkan daftarkan antrean untuk melanjutkan');
				}
				$whereBefore = "AND `antrian`.`ID` = '{$before_id}'";
				$antreanBefore = $this->mantrean->panggil_pendaftaran($whereBefore);
			}

			$db->transStart();
			$antreanDb = $db->table('antrian_register');
			if ($action == 'just-skip') {
				$antreanDb->where('ID', $antrean_id)
					->update([
						'STATUS' => 'lewati',
						'ID_LOKET' => $loket_id
					]);
				$message = 'Antrean berhasil di lewati';
			} else {
				if ($antrean && isset($antrean[0]['JAM_AMBIL'])) {
					if ($antrean[0]['STATUS'] == 'belum' || $antrean[0]['STATUS'] == 'lewati') {
						$jam_ambil = new \DateTime($antrean[0]['JAM_AMBIL']);
						$jam_panggil = new \DateTime();

						$interval = $jam_ambil->diff($jam_panggil);
						// $selisih_menit = ($interval->h * 60) + $interval->i;
						$selisih_detik = ($interval->h * 3600) + ($interval->i * 60) + $interval->s;

						$jam   = $interval->h;
						$menit = $interval->i;
						$detik = $interval->s;
						$selisih_value = "{$jam} Jam {$menit} Menit {$detik} Detik";

						$antreanDb->where('ID', $antrean_id)
							->update([
								'STATUS' => 'terpanggil',
								'ID_LOKET' => $loket_id,
								'JAM_PANGGIL' => $jam_panggil->format('Y-m-d H:i:s'),
								'SELISIH_DETIK' => $selisih_detik,
								'SELISIH_VALUE' => $selisih_value,
								'TASK_ID' => 2
							]);

						$logTable = $db->table('log_task');
						$log = $this->mantrean->log_antrian_insert($logTable, 2, $antrean_id);
						if ($log != true) {
							new \Exception('Log antrian gagal dibuat');
						}

						if ($action == 'next' || $action == 'skip') {
							if (isset($antreanBefore[0])) {
								$antreanDb->where('ID', $before_id)
									->update([
										'STATUS' => $action == 'next' ? 'selesai' : 'lewati'
									]);
							} else {
								throw new \Exception("Data antrian sebelumnya tidak ditemukan.");
							}
						}

						// Bridging Antrol - Update Waktu Antrean
						// if(isset($antrean[0]['KODE'])) {
						// $bridge = new Lbridgeantrean();
						// $antrol = $bridge->updateWaktuAntrean($antrean[0]['KODE'], '2', $jam_panggil->format('Y-m-d H:i:s'));
						// if($antrol['code'] != '200') {
						// 	throw new \Exception($antrol['message']);
						// }
						// }
					}

					$dataPusher = [
						'queue_id' => rand(),
						'action' => 'call-register',
						'loket' => $loket_id,
						'channel' => $channel_id,
						'code' => $code,
						'nomor' => $nomor_antrian
					];
					$socket = (new Lsocket())->sendSocket($dataPusher, 'updateQueue');
					$result = json_decode($socket, true);
					if (isset($result['status']) && $result['status'] == false) {
						throw new \Exception('Socket error: ' . ($result['message'] ?? ''));
					}
					$message = 'Antrean berhasil di panggil';
				}
			}
			$db->transComplete();
			return json_encode([
				'status' => 'success',
				'message' => $message
			]);
		} catch (\Exception $e) {
			$db->transRollback();
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function listantreanskip()
	{
		$data = [];
		return view($this->vfolder . '/list_antrean_skip_view', $data);
	}
	public function antreanskip_getdata()
	{
		$tgl = date('Y-m-d');
		$loketActive = $this->request->getPost('loket');
		$where = "AND `antrian`.`ID_LOKET` = {$loketActive} AND `reg`.`IDXDAFTAR` IS NULL AND `antrian`.`STATUS` = 'terpanggil'";
		$cekDaftar = $this->mantrean->antrian_cek_daftar_left($where);
		$tbl = "antrian_register a";
		$column_order = ['a.ID', 'a.ANTRIAN', 'e.NAME', 'c.NAMA', 'd.fullname', 'a.ID_LOKET', 'a.JAM_AMBIL'];
		$column_search = ['a.ANTRIAN', 'c.NAMA', 'd.fullname'];
		$order = ['a.JAM_AMBIL' => 'asc'];
		$addwhere = "(a.STATUS = 'lewati' OR a.STATUS = 'terpanggil') AND a.TANGGAL = '{$tgl}' AND b.ID_ANTREAN IS NULL";
		if ($this->request->getPost()) {
			$lists = $this->mantrean->get_dt_register($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$disabled = empty($cekDaftar) && $arow->STATUS == 'lewati' ? '' : (($arow->STATUS == 'terpanggil' && empty($arow->IDXDAFTAR) && $loketActive == $arow->ID_LOKET) ? '' : 'disabled');
				$btn_act = '';
				if ($arow->STATUS == 'lewati') {
					$value = 'Pangggil Antrean';
					$btn = 'info';
				} else {
					$value = 'Sudah terpanggil';
					$btn = 'default';
				}
				$loket = 'LOKET ' . $arow->ID_LOKET;
				$btn_act .= '<a id="btn-panggil-lewati" class="btn btn-' . $btn . ' btn-xs ' . $disabled . '" data-id="' . $arow->ID . '" data-antrean="' . $arow->ANTRIAN . '"><i class="fa fa-volume-up mr-1"></i> ' . $value . '</a> ';
				if ($arow->STATUS == 'terpanggil' && empty($arow->IDXDAFTAR) && $loketActive == $arow->ID_LOKET) $btn_act .= '<a href="' . base_url('registrasi/pendaftaranrajal') . '?ant=' . $arow->ANTRIAN . '&ja=' . $arow->JAM_AMBIL . '&jp=' . $arow->JAM_PANGGIL . '&poly=' . $arow->IDPOLY . '&idant=' . $arow->ID . '" target="_blank" class="btn btn-xs btn-primary"><i class="fa fa-chevron-right mr-1"></i> Proses Pendaftaran</a>';
				$row[0] = $btn_act;
				$row[1] = $arow->ANTRIAN;
				$row[2] = $arow->CHANNEL;
				$row[3] = $arow->NAMAPOLY;
				$row[4] = $arow->NAMADPJP;
				$row[5] = $arow->STATUS == 'lewati' ? $loket : '';
				$row[6] = $arow->STATUS == 'terpanggil' ? $loket : '';
				$row[7] = explode(' ', $arow->JAM_AMBIL)[1] ?? '';
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mantrean->count_all_register($tbl, $addwhere),
				"recordsFiltered" => $this->mantrean->count_filtered_register($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function reg_display()
	{
		$menuid = 369;
		$this->dbantrean = db_connect('dbantrian');
		$where = "AND `antrian`.`STATUS` = 'terpanggil'";
		$displayMax = $this->mantrean->display_max_panggil($where);
		$loketMax = $this->mantrean->display_max_panggil_loket();
		$video = $this->dbantrean->table('setting_register')->where('STATUSID', 1)->get()->getResultArray();
		$playlist = array_column($video, 'VIDEOID');
		$playlistFirst = $playlist[0] ?? null;
		$playlists = implode(',', $playlist);

		$data['content_title'] = 'Display Antrean Pendaftaran';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['js_global'] = (new Lsocket())->js_connection();
		$data['displayMax'] = $displayMax;
		$data['loketMax'] = $loketMax;
		$data['playlistFirst'] = $playlistFirst;
		$data['playlists'] = $playlists;

		return view($this->vfolder . 'reg_display', $data);
	}
	public function reg_setting_loket()
	{
		$menuid = 370;
		$data['content_title'] = 'Setting Loket Pendaftaran';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/loket_regular_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/profesi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('antrian/save_loket_reg'));
		return view($this->vfolder . 'req_setting_loket', $data);
	}
	public function loket_regular_getdata()
	{
		$tbl = "loket_register";
		$column_order = ['ID',  'NAME', 'TYPE'];
		$column_search = ['NAME', 'TYPE'];
		$order = ['NAME' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mantrean->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NAME;
				$row[2] = $arow->TYPE;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[3] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mantrean->count_all($tbl, $addwhere),
				"recordsFiltered" => $this->mantrean->count_filtered($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function save_loket_reg()
	{
		$table = 'loket_register';
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mantrean->loket_upd($table, $id);
			} else {
				$this->mantrean->loket_insert($table);
			}
		}
	}
	public function reg_setting()
	{
		$menuid = 370;
		$data['content_title'] = 'Setting Antrian Pendaftaran';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/setting_regular_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('antrian/setting_regular_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('antrian/save_setting_register'));
		return view($this->vfolder . 'req_setting', $data);
	}
	public function setting_regular_getdata()
	{
		$tbl = "setting_register";
		$column_order = ['ID',  'SOURCE_VIDEO'];
		$column_search = ['SOURCE_VIDEO'];
		$order = ['SOURCE_VIDEO' => 'asc'];
		$addwhere = ['STATUSID' => '1'];
		if ($this->request->getPost()) {
			$lists = $this->mantrean->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->SOURCE_VIDEO;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
					<a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[2] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mantrean->count_all($tbl, $addwhere),
				"recordsFiltered" => $this->mantrean->count_filtered($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function save_setting_register()
	{
		try {
			$table = 'setting_register';
			if ($this->request->getPost('save')) {
				$id = trim($this->request->getPost('txtID'));
				if ($id != '') {
					$model = $this->mantrean->setting_upd($table, $id);
				} else {
					$model = $this->mantrean->setting_insert($table);
				}
				if (!$model['status']) {
					throw new \Exception($model['message']);
				}
			}
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function setting_regular_del()
	{
		try {
			$table = 'setting_register';
			$id = enc_dec(2, $this->request->getPost('kode'));
			$model = $this->mantrean->setting_del($table, $id);
			if (!$model['status']) {
				throw new \Exception($model['message']);
			}
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	// e: Pendaftaran

	// s: Klinik
	public function klinik_panggil()
	{
		$menuid = 372;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Panggil Antrean Klinik';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['js_global'] = (new Lsocket())->js_connection();

		return view($this->vfolder . 'klinik_panggil', $data);
	}
	public function klinik_panggil_getdata()
	{
		$tanggal = date('Y-m-d');
		$tbl = "antrian_klinik a";
		$column_order = ['a.ID', 'c.ANTRIAN', 'c.NOMOR_ANTRIAN', 'f.NAMA'/*PASIEN*/, 'e.NAMA'/*POLI*/, 'd.fullname', 'b.JAMREG', 'g.JAM_MULAI', 'a.STATUS'];
		$order = ['a.STATUS' => 'ASC', 'c.ANTRIAN NOT LIKE "EE-%"' => 'DESC', 'c.NOMOR_ANTRIAN' => 'ASC'];
		$addwhere = "c.TANGGAL = '{$tanggal}' AND b.TGLREG = '{$tanggal}' AND a.STATUS IN ('belum', 'siap', 'terpanggil')";
		$column_search = ['c.ANTRIAN', 'f.NAMA', 'e.NAMA', 'd.fullname'];
		if ($this->request->getPost()) {
			$lists = $this->mantrean->get_dt_panggil_klinik($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$btn_act = '';
				$url = base_url('rawatjalan/asperawat_rajal?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&baru=' . $arow->PASIENBARU);
				if (session()->get('idprofesi') == '4') {
					if ($arow->KODE_POLI == 'BED') $url = base_url('rawatjalan/asmedis_bedah?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&baru=' . $arow->PASIENBARU);
					elseif ($arow->KODE_POLI == 'ANA') $url = base_url('rawatjalan/asmedis_anak?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&baru=' . $arow->PASIENBARU);
					elseif ($arow->KODE_POLI == 'GIGI') $url = base_url('rawatjalan/asmedis_gigi?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&baru=' . $arow->PASIENBARU);
					elseif ($arow->KODE_POLI == 'MAT') $url = base_url('rawatjalan/asmedis_mata?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&baru=' . $arow->PASIENBARU);
					elseif ($arow->KODE_POLI == 'OBG') $url = base_url('rawatjalan/asmedis_obsgyn?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&baru=' . $arow->PASIENBARU);
					elseif ($arow->KODE_POLI == 'INT') $url = base_url('rawatjalan/asmedis_pd?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&baru=' . $arow->PASIENBARU);
					elseif ($arow->KODE_POLI == 'THT') $url = base_url('rawatjalan/asmedis_tht?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&baru=' . $arow->PASIENBARU);
					elseif ($arow->KODE_POLI == 'IRM') $url = base_url('rawatjalan/asmedis_rehab?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&baru=' . $arow->PASIENBARU);
					else $url = base_url('rawatjalan/asmedis_rajal?idx=' . $arow->IDXDAFTAR . '&idp=' . $arow->IDXPASIEN . '&baru=' . $arow->PASIENBARU);
				}
				if ($arow->STATUS == 'siap') {
					$value = 'Pangggil Antrean';
					$btn = 'info';
				} else {
					$value = 'Sudah terpanggil';
					$btn = 'default';
				}
				$btn_act .= '<a id="btn-panggil" class="btn btn-' . $btn . ' btn-xs" data-id="' . $arow->ID . '" data-antrean="' . $arow->ANTRIAN . '" data-poli="' . $arow->KODE_POLI . '" data-idpoli="' . $arow->IDPOLY . '"><i class="fa fa-volume-up mr-1"></i> ' . $value . '</a> ';
				if ($arow->STATUS == 'terpanggil' && !empty($arow->IDXDAFTAR) && !empty($arow->IDXPASIEN)) $btn_act .= '<a href="' . $url . '" target="_blank" class="btn btn-lg btn-primary"><i class="fa fa-chevron-right mr-1"></i> Periksa</a>';
				$row[0] = $btn_act;
				$row[1] = $arow->ANTRIAN;
				$row[2] = $arow->NOMOR_ANTRIAN;
				$pasien = esc($arow->PASIEN);
				if (isset($arow->IDCARABAYAR) && (string)$arow->IDCARABAYAR === '1') {
					$pasien .= ' <span class="badge badge-success ml-1">Umum</span>';
				}
				$row[3] = $pasien;
				$row[4] = $arow->JAMREG;
				$row[5] = $arow->NAMA_POLI;
				$row[6] = $arow->NAMA_DPJP;
				$row[7] = dateformatindo($arow->JAMREG, 92);
				$row[8] = $arow->JAM_MULAI . '-' . $arow->JAM_SELESAI;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mantrean->count_all_panggil_klinik($tbl, $addwhere),
				"recordsFiltered" => $this->mantrean->count_filtered_panggil_klinik($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function update_panggilan_klinik()
	{
		$id = $this->request->getPost('id');
		$idpoli = $this->request->getPost('idpoli');
		$poli = $this->request->getPost('poli');
		$nomor = $this->request->getPost('nomor');
		$code = $this->request->getPost('code');
		$db = \Config\Database::connect('dbantrian');
		try {
			$where = "AND `antrian`.`ID` = '{$id}'";
			$antrean = $this->mantrean->panggil_klinik($where);

			$db->transStart();
			if ($antrean && isset($antrean[0]['JAM_MULAI'])) {
				if ($antrean[0]['STATUS'] == 'siap') {
					$jam_ambil = new \DateTime($antrean[0]['JAM_MULAI']);
					$jam_panggil = new \DateTime();

					$interval = $jam_ambil->diff($jam_panggil);
					$selisih_detik = ($interval->h * 3600) + ($interval->i * 60) + $interval->s;

					$jam   = $interval->h;
					$menit = $interval->i;
					$detik = $interval->s;
					$selisih_value = "{$jam} Jam {$menit} Menit {$detik} Detik";

					$klinik = $db->table('antrian_klinik');
					$klinik->where('ID', $id)
						->update([
							'STATUS' => 'terpanggil',
							'JAM_PANGGIL' => $jam_panggil->format('Y-m-d H:i:s'),
							'SELISIH_DETIK' => $selisih_detik,
							'SELISIH_VALUE' => $selisih_value,
						]);
					$reg = $db->table('antrian_register');
					$reg->where('ID', $antrean[0]['IDREG_ANTRIAN'])
						->update([
							'TASK_ID' => 4
						]);

					$logTable = $db->table('log_task');
					$log = $this->mantrean->log_antrian_insert($logTable, 4, $antrean[0]['IDREG_ANTRIAN']);
					if ($log != true) {
						new \Exception('Log antrian gagal dibuat');
					}

					// Bridging Antrol - Update Waktu Antrean
					// if(isset($antrean[0]['KODE'])) {
					// $bridge = new Lbridgeantrean();
					// $antrol = $bridge->updateWaktuAntrean($antrean[0]['KODE'], '4', $jam_panggil->format('Y-m-d H:i:s'));
					// if($antrol['code'] != '200') {
					// 	throw new \Exception($antrol['message']);
					// }
					// }
				}

				$dataPusher = [
					'queue_id' => rand(),
					'action' => 'call-klinik',
					'idpoli' => $idpoli,
					'poli' => $poli,
					'nomor' => $nomor,
					'code' => $code
				];
				$socket = (new Lsocket())->sendSocket($dataPusher, 'updateQueueKlinik');
				$result = json_decode($socket, true);
				if (isset($result['status']) && $result['status'] == false) {
					throw new \Exception('Socket error: ' . ($result['message'] ?? ''));
				}
			}
			$db->transComplete();
			return json_encode([
				'status' => 'success',
				'message' => 'Data berhasil di panggil'
			]);
		} catch (\Exception $e) {
			$db->transRollback();
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function klinik_display()
	{
		$menuid = 373;
		$data['content_title'] = 'Display Antrian Klinik';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['js_global'] = (new Lsocket())->js_connection();

		return view($this->vfolder . 'klinik_display', $data);
	}
	public function update_klinik_display()
	{
		$poli = $this->request->getPost('poli');
		try {
			$where = "AND `poli`.`ID` IN(" . $poli . ")";
			$data = $this->mantrean->klinik_display_max($where);
			$datemin = date('H:i', strtotime(date('Y-m-d H:i:s') . ' -1 hour'));
			$display = [];
			foreach ($data as $row) {
				$jamPanggil   = date('H:i', strtotime($row['JAM_PANGGIL']));
				if ($datemin <= $jamPanggil) {
					$display[] = $row;
				}
			}
			if (empty($data) || empty($display)) json_encode(['status' => false, 'message' => 'Display klinik tidak ada']);
			else return json_encode(['status' => true, 'message' => 'Display klinik berhasil di kirim', 'data' => $display]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function klinik_setting()
	{
		$menuid = 374;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Setting Antrian Klinik';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/setting_klinik_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/profesi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('antrian/save_setting_klinik'));
		return view($this->vfolder . 'klinik_setting', $data);
	}
	// e: Klinik

	// s: Farmasi
	public function farmasi_panggil()
	{
		$menuid = 377;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Panggil Antrean Farmasi';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/farmasi_panggil_getdata', 1);
		$data['js_global'] = (new Lsocket())->js_connection();

		return view($this->vfolder . 'farmasi_panggil', $data);
	}
	public function farmasi_panggil_getdata()
	{
		$tanggal = date('Y-m-d');
		$tbl = "antrian_farmasi a";
		$column_order = ['a.ID', 'c.ANTRIAN', 'g.JAM_MULAI', 'f.NAMA'/*PASIEN*/, 'e.NAMA'/*POLI*/, 'd.fullname'];
		$column_search = ['c.ANTRIAN', 'g.JAM_MULAI', 'f.NAMA', 'e.NAMA', 'd.fullname'];
		$order = ['c.JAM_PANGGIL' => 'ASC'];
		$addwhere = "c.TANGGAL = '{$tanggal}' AND (a.STATUS = 'siap' OR a.STATUS = 'terpanggil')";
		if ($this->request->getPost()) {
			$lists = $this->mantrean->get_dt_panggil_klinik($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$btn_act = '';
				if ($arow->STATUS == 'siap') {
					$value = 'Pangggil Antrean';
					$btn = 'info';
				} else {
					$value = 'Sudah terpanggil';
					$btn = 'default';
				}
				$btn_act .= '<a id="btn-panggil" class="btn btn-' . $btn . ' btn-xs" data-id="' . $arow->ID . '" data-antrean="' . $arow->ANTRIAN . '"><i class="fa fa-volume-up mr-1"></i> ' . $value . '</a>';
				$row[0] = $btn_act;
				$row[1] = $arow->ANTRIAN;
				$row[2] = $arow->JAM_MULAI . '-' . $arow->JAM_SELESAI;
				$row[3] = $arow->PASIEN;
				$row[4] = $arow->NAMA_POLI;
				$row[5] = $arow->NAMA_DPJP;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mantrean->count_all_panggil_klinik($tbl, $addwhere),
				"recordsFiltered" => $this->mantrean->count_filtered_panggil_klinik($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function update_panggilan_farmasi()
	{
		$id = $this->request->getPost('id');
		$nomor = $this->request->getPost('nomor');
		$code = $this->request->getPost('code');
		$db = \Config\Database::connect('dbantrian');
		try {
			$where = "AND `antrian`.`ID` = '{$id}'";
			$antrean = $this->mantrean->panggil_farmasi($where);

			$db->transStart();
			if ($antrean && isset($antrean[0]['JAM_MULAI'])) {
				if ($antrean[0]['STATUS'] == 'siap') {
					$jam_ambil = new \DateTime($antrean[0]['JAM_MULAI']);
					$jam_panggil = new \DateTime();

					$interval = $jam_ambil->diff($jam_panggil);
					$selisih_detik = ($interval->h * 3600) + ($interval->i * 60) + $interval->s;

					$jam   = $interval->h;
					$menit = $interval->i;
					$detik = $interval->s;
					$selisih_value = "{$jam} Jam {$menit} Menit {$detik} Detik";

					$klinik = $db->table('antrian_farmasi');
					$klinik->where('ID', $id)
						->update([
							'STATUS' => 'terpanggil',
							'JAM_PANGGIL' => $jam_panggil->format('Y-m-d H:i:s'),
							'SELISIH_DETIK' => $selisih_detik,
							'SELISIH_VALUE' => $selisih_value,
						]);
					// $reg = $db->table('antrian_register');
					// $reg->where('ID', $antrean[0]['IDREG_ANTRIAN'])
					// ->update([
					// 	'TASK_ID' => 6
					// ]);

					// $logTable = $db->table('log_task');
					// $log = $this->mantrean->log_antrian_insert($logTable, 6, $antrean[0]['IDREG_ANTRIAN']);
					// if($log != true) {
					// 	new \Exception('Log antrian gagal dibuat');
					// }

					// Bridging Antrol - Update Waktu Antrean
					// if(isset($antrean[0]['KODE'])) {
					// $bridge = new Lbridgeantrean();
					// $antrol = $bridge->updateWaktuAntrean($antrean[0]['KODE'], '6', $jam_panggil->format('Y-m-d H:i:s'));
					// if($antrol['code'] != '200') {
					// 	throw new \Exception($antrol['message']);
					// }
					// }
				}
				$dataPusher = [
					'queue_id' => rand(),
					'action' => 'call-farmasi',
					'nomor' => $nomor,
					'code' => $code
				];
				$socket = (new Lsocket())->sendSocket($dataPusher, 'updateQueueFarmasi');
				$result = json_decode($socket, true);
				if (isset($result['status']) && $result['status'] == false) {
					throw new \Exception('Socket error: ' . ($result['message'] ?? ''));
				}
			}
			$db->transComplete();
			return json_encode([
				'status' => 'success',
				'message' => 'Data berhasil di panggil'
			]);
		} catch (\Exception $e) {
			$db->transRollback();
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function farmasi_display()
	{
		$menuid = 378;
		$data['content_title'] = 'Display Antrian Farmasi';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['js_global'] = (new Lsocket())->js_connection();

		return view($this->vfolder . 'farmasi_display', $data);
	}
	public function update_farmasi_display()
	{
		try {
			$data = $this->mantrean->farmasi_display();
			if (empty($data)) json_encode(['status' => false, 'message' => 'Display farmasi tidak ada']);
			else return json_encode(['status' => true, 'message' => 'Display farmasi berhasil di kirim', 'data' => $data]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function farmasi_setting()
	{
		$menuid = 379;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Setting Antrian Farmasi';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/setting_farmasi_getdata', 1);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('master/profesi_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('antrian/save_farmasi_setting'));
		return view($this->vfolder . 'farmasi_setting', $data);
	}
	// e: Farmasi

	// s: Kode Antrean
	public function kode_antrian()
	{
		$menuid = 678;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Kode Antrean';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/kodeantrian_getdata', 3);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('antrian/kodeantrian_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('antrian/kodeantrian_save'));
		return view($this->vfolder . 'master/kodeantrian_view', $data);
	}
	public function kodeantrian_getdata()
	{
		$tbl = "kode_antrian a";
		$column_order = ['a.ID', 'a.KODE', 'b.NAMA', 'c.fullname'];
		$column_search = ['a.KODE', 'b.NAMA', 'c.fullname'];
		$order = ['b.NAMA' => 'asc'];
		$addwhere = ['a.STATUSID' => 1];
		if ($this->request->getPost()) {
			$lists = $this->mantrean->get_dt_kode($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->KODE;
				$row[2] = $arow->NAMA;
				$row[3] = $arow->fullname;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
					<a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[4] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mantrean->count_all_kode($tbl, $addwhere),
				"recordsFiltered" => $this->mantrean->count_filtered_kode($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function get_dpjp()
	{
		try {
			$poli = $this->request->getPost('poli');
			$ids = $this->libantrean->get_dpjp_by_poli($poli);
			$dpjp = empty($ids) ? [] : $this->libantrean->get_alldpjp_array($ids);
			return json_encode(['status' => true, 'data' => $dpjp]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function kodeantrian_save()
	{
		try {
			if ($this->request->getPost('save')) {
				$id = trim($this->request->getPost('txtID'));
				if ($id != '') {
					$model = $this->mantrean->kodeantrian_upd($id);
				} else {
					$model = $this->mantrean->kodeantrian_insert();
				}
				if (!$model['status']) {
					throw new \Exception($model['message']);
				}
			}
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function kodeantrian_del()
	{
		try {
			$id = enc_dec(2, $this->request->getPost('txtID'));
			$model = $this->mantrean->kodeantrian_del($id);
			if (!$model['status']) {
				throw new \Exception($model['message']);
			}
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	// e: Kode Antrean

	// s: Task id
	public function task_id()
	{
		$menuid = 379;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Task Id';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('antrian/taskid_getdata', 2);
		return view($this->vfolder . 'master/taskid_view', $data);
	}
	public function taskid_getdata()
	{
		$tbl = "task_id";
		$column_order = ['ID', 'ID', 'NAMA', 'DESKRIPSI', 'STATUS'];
		$column_search = ['ID', 'NAMA', 'DESKRIPSI', 'STATUS'];
		$order = ['ID' => 'asc'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mantrean->get_dt($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->ID;
				$row[2] = $arow->NAMA;
				$row[3] = $arow->DESKRIPSI;
				$row[4] = $arow->STATUS;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mantrean->count_all($tbl, $addwhere),
				"recordsFiltered" => $this->mantrean->count_filtered($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	// e: Task id

	// s: Monitoring Waktu Antrean
	public function monitoringwaktuantrean()
	{
		$menuid = 379;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Monitoring Waktu Antrean';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder . 'monitoringwaktuantrean_view', $data);
	}
	public function monitoringwaktuantrean_getdata()
	{
		$tbl = "esirs_rshasta.t_pendaftaran d";
		$column_order = ['d.IDXDAFTAR', 'p.NAMA', 'd.NOMR', 'k.NAMA', 'b.NAMA', 'd.JAMREG', 'a.ANTRIAN', 'r.KODE', 't1.IS_SYNC', 't2.IS_SYNC', 't3.IS_SYNC', 't4.IS_SYNC', 't5.IS_SYNC', 't6.IS_SYNC', 't7.IS_SYNC', null];
		$column_search = ['p.NAMA', 'd.NOMR', 'k.NAMA', 'b.NAMA', 'd.JAMREG', 'a.ANTRIAN', 'r.KODE'];
		$order = ['d.JAMREG' => 'desc'];
		$addwhere = ['k.JENISPOLY' => '3', 'd.BATAL' => '0', 'k.KODE_BPJS !=' => 'IRM'];
		if ($this->request->getPost()) {
			$lists = $this->mantrean->get_dt_waktuantrean($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$statusantrean = empty($arow->ANTRIAN) ? ($arow->ID_ANTREAN == 0 ? 2 : 1) : 3;
				$statusbooking = empty($arow->BOOKING) ? 1 : ($arow->ANTREAN_STATUS == 0 ? 2 : 3);
				$btn_act = '';
				$btn_act .= !empty($arow->BOOKING)
					? '<a href="#" id="btndetail" data-booking="' . $arow->BOOKING . '" data-nik="' . $arow->NOKTP . '" class="btn btn-info btn-xs" title="Detail"><i class="fas fa-info-circle"></i></a> '
					: '';
				$btn_act .= (empty($arow->BOOKING) || (empty($arow->T1_STATUS) || empty($arow->T2_STATUS) || empty($arow->T3_STATUS) || empty($arow->T4_STATUS) || empty($arow->T5_STATUS) || empty($arow->T6_STATUS) || empty($arow->T7_STATUS)))
					? '<a href="#" id="add" data-id="' . $arow->IDXDAFTAR . '" data-nama="' . $arow->NAMA . '" class="btn btn-primary btn-xs" title="Lengkapi Data"><i class="fas fa-plus"></i></a> '
					: '';
				$btn_act .= !empty($arow->BOOKING)
					? '<a href="#" id="sync" data-booking="' . $arow->BOOKING . '" class="btn btn-success btn-xs" title="Kirim BPJS"><i class="fas fa-paper-plane"></i></a> '
					: '';
				$btn_act .= (empty($arow->BOOKING) || (empty($arow->T1_STATUS) || empty($arow->T2_STATUS) || empty($arow->T3_STATUS) || empty($arow->T4_STATUS) || empty($arow->T5_STATUS) || empty($arow->T6_STATUS) || empty($arow->T7_STATUS)))
					? '<a href="#" id="addfresh" data-id="' . $arow->IDXDAFTAR . '" data-nama="' . $arow->NAMA . '" class="btn btn-warning btn-xs" title="Lengkapi Ulang & Kirim BPJS"><i class="fas fa-sync-alt"></i></a>'
					: '';
				$btn_act = trim($btn_act) !== '' ? '<div class="queue-actions">' . $btn_act . '</div>' : '';
				$waktu1 = $this->waktuTunggu($arow->TASK_1_UPDATE, $arow->TASK_2_UPDATE);
				$waktu2 = $this->waktuTunggu($arow->TASK_2_UPDATE, $arow->TASK_3_UPDATE);
				$waktu3 = $this->waktuTunggu($arow->TASK_3_UPDATE, $arow->TASK_4_UPDATE);
				$waktu4 = $this->waktuTunggu($arow->TASK_4_UPDATE, $arow->TASK_5_UPDATE);
				$waktu5 = $this->waktuTunggu($arow->TASK_5_UPDATE, $arow->TASK_6_UPDATE);
				$waktu6 = $this->waktuTunggu($arow->TASK_6_UPDATE, $arow->TASK_7_UPDATE);
				$carabayar = $arow->CARABAYAR;
				if ($arow->IDCARABAYAR == '2' && !empty($arow->NO_SEP)) {
					$carabayar .= '<br>(' . $arow->NO_SEP . ')';
					if (!empty($arow->INSERT_SEP_BPJS)) {
						$carabayar .= '<div class="task-meta">' . $this->taskTimeRow('SEP', $arow->INSERT_SEP_BPJS) . '</div>';
					}
				}
				$row = [];
				$row[0] = '<div class="custom-control custom-checkbox d-inline-block"><input type="checkbox" class="custom-control-input row-checkbox" id="chk_' . $arow->IDXDAFTAR . '" value="' . $arow->IDXDAFTAR . '" data-booking="' . htmlspecialchars($arow->BOOKING ?? '', ENT_QUOTES, 'UTF-8') . '"><label class="custom-control-label font-weight-normal text-muted" for="chk_' . $arow->IDXDAFTAR . '">' . $no . '</label></div>';
				$row[1] = html_decode($arow->NAMA);
				$row[2] = esc($arow->NOMR);
				$row[3] = $arow->POLY;
				$row[4] = $carabayar;
				$row[5] = date('d-m-Y H:i:s', strtotime($arow->JAMREG));
				$row[6] = $this->valueStatus($statusantrean, $arow->ANTRIAN, $arow->NO_ANTREAN);
				$row[7] = $this->valueStatus($statusbooking, $arow->BOOKING, $arow->BOOKING, $arow->ANTREAN_ERROR, $arow->ANTREAN_CREATE, $arow->ANTREAN_SEND);
				$row[8] = $this->valueStatus($this->getStatus($arow->T1_STATUS, $arow->T1_ERROR), 'SYNC', 'NO SYNC', $arow->T1_ERROR, $arow->TASK_1_UPDATE, $arow->TASK_1_SEND);
				$row[9] = $this->valueStatus($this->getStatus($arow->T2_STATUS, $arow->T2_ERROR), 'SYNC', 'NO SYNC', $arow->T2_ERROR, $arow->TASK_2_UPDATE, $arow->TASK_2_SEND, $waktu1);
				$row[10] = $this->valueStatus($this->getStatus($arow->T3_STATUS, $arow->T3_ERROR), 'SYNC', 'NO SYNC', $arow->T3_ERROR, $arow->TASK_3_UPDATE, $arow->TASK_3_SEND, $waktu2);
				$row[11] = $this->valueStatus($this->getStatus($arow->T4_STATUS, $arow->T4_ERROR), 'SYNC', 'NO SYNC', $arow->T4_ERROR, $arow->TASK_4_UPDATE, $arow->TASK_4_SEND, $waktu3);
				$row[12] = $this->valueStatus($this->getStatus($arow->T5_STATUS, $arow->T5_ERROR), 'SYNC', 'NO SYNC', $arow->T5_ERROR, $arow->TASK_5_UPDATE, $arow->TASK_5_SEND, $waktu4);
				$row[13] = $this->valueStatus($this->getStatus($arow->T6_STATUS, $arow->T6_ERROR), 'SYNC', 'NO SYNC', $arow->T6_ERROR, $arow->TASK_6_UPDATE, $arow->TASK_6_SEND, $waktu5);
				$row[14] = $this->valueStatus($this->getStatus($arow->T7_STATUS, $arow->T7_ERROR), 'SYNC', 'NO SYNC', $arow->T7_ERROR, $arow->TASK_7_UPDATE, $arow->TASK_7_SEND, $waktu6);
				$row[15] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mantrean->count_all_waktuantrean($tbl, $addwhere),
				"recordsFiltered" => $this->mantrean->count_filtered_waktuantrean($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data,
				"stats" => $this->mantrean->get_waktuantrean_stats($tbl, $addwhere)
			];
			echo json_encode($output);
		}
	}
	public function monitoringwaktuantrean_sync_run_log()
	{
		$menuid = 379;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$tglMulaiInput = trim((string) ($this->request->getGet('tglmulai') ?: date('d-m-Y')));
		$tglAkhirInput = trim((string) ($this->request->getGet('tglakhir') ?: date('d-m-Y')));
		$tglMulai = date_saveto_db($tglMulaiInput, 1);
		$tglAkhir = date_saveto_db($tglAkhirInput, 1);
		if ($tglMulai > $tglAkhir) {
			[$tglMulai, $tglAkhir] = [$tglAkhir, $tglMulai];
			[$tglMulaiInput, $tglAkhirInput] = [$tglAkhirInput, $tglMulaiInput];
		}

		$runs = $this->dbantrean->table('antrol_sync_run')
			->where('CREATED_AT >=', $tglMulai . ' 00:00:00')
			->where('CREATED_AT <=', $tglAkhir . ' 23:59:59')
			->orderBy('ID', 'DESC')
			->get()
			->getResultArray();

		$stepsByRun = [];
		$runIds = array_column($runs, 'RUN_ID');
		if ($runIds !== []) {
			$steps = $this->dbantrean->table('antrol_sync_run_step')
				->whereIn('RUN_ID', $runIds)
				->orderBy('ID', 'ASC')
				->get()
				->getResultArray();
			foreach ($steps as $step) {
				$stepsByRun[$step['RUN_ID']][] = $step;
			}
		}

		return view($this->vfolder . 'monitoringwaktuantrean_sync_run_log_view', [
			'content_title' => 'Log Sinkronisasi Antrean BPJS',
			'menunav' => $this->lapp->menu_navigation(365),
			'breadcrumb' => $this->lapp->breadcrumb($menuid),
			'add_js' => '',
			'tglmulai' => $tglMulaiInput,
			'tglakhir' => $tglAkhirInput,
			'runs' => $runs,
			'stepsByRun' => $stepsByRun,
		]);
	}

	public function monitoringwaktuantrean_bridge_getdata()
	{
		if (!$this->request->getPost()) return $this->response->setJSON(['data' => []]);

		$tglMulai = date_saveto_db($this->request->getPost('tglmulai') ?: date('d-m-Y'), 1);
		$tglAkhir = date_saveto_db($this->request->getPost('tglakhir') ?: date('d-m-Y'), 1);
		$carabayar = trim($this->request->getPost('carabayar') ?? '');
		$statussync = trim($this->request->getPost('statussync') ?? '');
		$lists = $this->mantrean->get_waktuantrean_bridge_history($tglMulai, $tglAkhir, $carabayar);
		$data = [];
		$no = 0;

		foreach ($lists as $arow) {
			if (!$this->bridgeLogMatchStatus($arow->IS_SYNC ?? null, $statussync)) continue;

			$no++;
			$row = [];
			$row[0] = $no;
			$row[1] = html_decode($arow->NAMA);
			$row[2] = esc($arow->NOMR);
			$row[3] = esc($arow->POLY);
			$row[4] = esc($arow->CARABAYAR);
			$row[5] = dateformatindo($arow->TGLREG, 71);
			$row[6] = esc($arow->ANTRIAN);
			$row[7] = esc($arow->BOOKING);
			$row[8] = '<span class="badge badge-info">' . esc($arow->SOURCE_LABEL) . '</span>';
			$row[9] = $this->bridgeLogStatusCell($arow->IS_SYNC ?? null, $arow->ERROR ?? null);
			$row[10] = empty($arow->SEND_DATE) ? '' : dateformatindo($arow->SEND_DATE, 92);
			$row[11] = $this->bridgeLogCell($arow->PAYLOAD);
			$row[12] = $this->bridgeLogCell($arow->RESPONSE);
			$data[] = $row;
		}

		return $this->response->setJSON(['data' => $data]);
	}

	public function monitoringwaktuantrean_api_getdata()
	{
		$tbl = "log_api_service";
		$column_order = ['ID', 'ENDPOINT', 'METHOD', 'STATUS_CODE', 'IS_SUCCESS', 'IP_ADDRESS', 'CREATED_AT', 'ERROR_MESSAGE', 'PAYLOAD', 'RESPONSE'];
		$column_search = ['ENDPOINT', 'METHOD', 'STATUS_CODE', 'ERROR_MESSAGE', 'IP_ADDRESS', 'PAYLOAD', 'RESPONSE'];
		$order = ['ID' => 'desc'];
		$addwhere = '';

		if ($this->request->getPost()) {
			$lists = $this->mantrean->get_dt_log_api_service($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$isSuccess = $arow->IS_SUCCESS == 1;
				$statusBadge = $isSuccess
					? '<span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Sukses (' . esc($arow->STATUS_CODE) . ')</span>'
					: '<span class="badge badge-danger"><i class="fas fa-times-circle mr-1"></i>Gagal (' . esc($arow->STATUS_CODE) . ')</span>';

				$errorText = !empty($arow->ERROR_MESSAGE)
					? '<span class="text-danger font-weight-bold">' . esc($arow->ERROR_MESSAGE) . '</span>'
					: '-';

				$row = [];
				$row[0] = $no;
				$row[1] = '<code class="highlighter-rouge">' . esc($arow->ENDPOINT) . '</code>';
				$row[2] = '<span class="badge badge-info">' . esc($arow->METHOD) . '</span>';
				$row[3] = esc($arow->STATUS_CODE);
				$row[4] = $statusBadge;
				$row[5] = esc($arow->IP_ADDRESS ?? '-');
				$row[6] = date('d-m-Y H:i:s', strtotime($arow->CREATED_AT));
				$row[7] = $errorText;
				$row[8] = $this->bridgeLogCell($arow->PAYLOAD);
				$row[9] = $this->bridgeLogCell($arow->RESPONSE);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mantrean->count_all_log_api_service($tbl, $addwhere),
				"recordsFiltered" => $this->mantrean->count_filtered_log_api_service($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data,
			];
			echo json_encode($output);
		}
	}
	private function bridgeLogMatchStatus($sync, $status)
	{
		if ($status === '') return true;

		$isSuccess = (string) ($sync ?? '') === '1';
		if ($status === 'sukses') return $isSuccess;
		if ($status === 'gagal') return !$isSuccess;
		return true;
	}
	private function waktuTunggu($mulai, $selesai)
	{
		if (empty($mulai) || empty($selesai)) return null;
		$jammulai = new \DateTime($mulai);
		$jamselesai = new \DateTime($selesai);

		$interval = $jammulai->diff($jamselesai);
		$jam   = $interval->h;
		$menit = $interval->i;
		$detik = $interval->s;
		$value = "{$detik} Detik";
		if ($menit > 0) $value = "{$menit} Menit {$value}";
		if ($jam > 0) $value = "{$jam} Jam {$value}";
		return $value;
	}
	private function bridgeLogCell($value)
	{
		if ($value === null || $value === '') return '<span class="text-muted">-</span>';
		$decoded = json_decode($value, true);
		if (json_last_error() === JSON_ERROR_NONE) {
			$value = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		}
		return '<pre class="bridge-log-code">' . esc($value) . '</pre>';
	}
	private function bridgeLogStatusCell($sync, $error)
	{
		$sync = (string) ($sync ?? '');
		$error = trim((string) ($error ?? ''));

		if ($sync === '1') {
			return '<span class="badge badge-success">Sukses</span>';
		}
		if ($sync === '0' && $error !== '') {
			return '<span class="badge badge-danger" title="' . esc($error, 'attr') . '">Error</span>';
		}
		if ($sync === '0') {
			return '<span class="badge badge-warning">Belum Sync</span>';
		}
		return '<span class="badge badge-secondary">Tidak Ada</span>';
	}
	public function valueStatus($status, $sync, $nosync, $error = null, $updatedate = null, $senddate = null, $tunggu = null)
	{
		$colorMap = [
			3 => 'success',
			2 => 'warning',
			1 => 'secondary',
		];
		$labelMap = [
			3 => $sync,
			2 => $nosync,
			1 => 'TIDAK ADA',
		];
		$hasKnownStatus = isset($colorMap[$status]);
		$color = $colorMap[$status] ?? 'danger';
		$label = $hasKnownStatus ? $labelMap[$status] : 'ERROR';
		$isTaskLabel = in_array($label, ['SYNC', 'NO SYNC', 'ERROR'], true);

		$value = '<div class="task-status task-status-' . $color . '">';
		if (!$isTaskLabel) {
			$value .= '<span class="task-pill bg-' . $color . '">' . esc($label) . '</span>';
		}
		if ($updatedate !== null) {
			if ($tunggu !== null) {
				$value .= '<span class="task-duration">' . esc($tunggu) . '</span>';
			}
			$value .= '<div class="task-meta">';
			$value .= $this->taskTimeRow('SYNC', $updatedate);
			if ($senddate !== null) {
				$value .= $this->taskTimeRow('SEND', $senddate);
			}
			$value .= '</div>';
		}
		if ($error !== null && $status != 3) {
			$value .= '<div class="task-error" title="' . esc($error, 'attr') . '">' . esc($error) . '</div>';
		}
		$value .= '</div>';
		return $value;
	}
	private function taskTimeRow($label, $datetime)
	{
		$timestamp = strtotime($datetime);
		if ($timestamp === false) return '';
		return '<div class="task-meta-row"><strong>' . esc($label) . '</strong><span><em>' . date('d-m-Y', $timestamp) . '</em><em>' . date('H:i:s', $timestamp) . '</em></span></div>';
	}
	private function getStatus($status, $error)
	{
		if ($status === null) return 1;
		if ($status == 0 && empty($error)) return 2;
		if ($status == 0 && !empty($error)) return 0;
		return 3;
	}
	public function antreanadd()
	{
		$id = trim($this->request->getPost('id') ?? '');
		$datestart = date('Y-m-d', strtotime($this->request->getPost('datestart') ?? date('Y-m-d')));
		$dateend = date('Y-m-d', strtotime($this->request->getPost('dateend') ?? date('Y-m-d')));
		$ids = $this->request->getPost('ids');
		if (is_string($ids)) {
			$ids = array_filter(explode(',', $ids));
		}
		if ($id === '') {
			$antrean = $this->mantrean->antreanaddmulti($datestart, $dateend, $ids);
			$data = $this->libantrean->prosesantreanadd($antrean);
			return $this->response->setJSON($data);
		} else {
			$antrean = $this->mantrean->antreanaddsingle($id);
			$data = $this->libantrean->prosesantreanadd($antrean, 0);
			if ($data['status'] === false) return $this->response->setStatusCode(500)->setJSON(['error' => $data['message']]);
			return $this->response->setJSON($data);
		}
	}
	public function antreanaddfresh()
	{
		$id = trim($this->request->getPost('id') ?? '');
		$datestart = date('Y-m-d', strtotime($this->request->getPost('datestart') ?? date('Y-m-d')));
		$dateend = date('Y-m-d', strtotime($this->request->getPost('dateend') ?? date('Y-m-d')));
		$ids = $this->request->getPost('ids');
		if (is_string($ids)) {
			$ids = array_filter(explode(',', $ids));
		}
		if ($id === '') {
			$antrean = $this->mantrean->antreanaddmulti($datestart, $dateend, $ids);
			$data = $this->libantrean->prosesantreanadd($antrean, 1, 1);
			if ($data['status'] === true) {
				$antreanSync = $this->mantrean->antreansyncmulti($datestart, $dateend, $ids);
				$dataSync = $this->libantrean->prosesantreansync($antreanSync, 1, 1);
				return $this->response->setJSON($dataSync);
			}
			return $this->response->setJSON($data);
		} else {
			$antrean = $this->mantrean->antreanaddsingle($id);
			$data = $this->libantrean->prosesantreanadd($antrean, 0, 1);
			if ($data['status'] === false) return $this->response->setStatusCode(500)->setJSON(['error' => $data['message']]);

			$antreanSync = $this->mantrean->antreansyncmulti($datestart, $dateend, [$id]);
			if (!empty($antreanSync)) {
				$dataSync = $this->libantrean->prosesantreansync($antreanSync, 0, 1);
				if ($dataSync['status'] === false) return $this->response->setStatusCode(500)->setJSON(['error' => $dataSync['message']]);
				return $this->response->setJSON($dataSync);
			}
			return $this->response->setJSON($data);
		}
	}
	public function antreansync()
	{
		$booking = trim($this->request->getPost('booking') ?? '');
		$datestart = date('Y-m-d', strtotime($this->request->getPost('datestart') ?? date('Y-m-d')));
		$dateend = date('Y-m-d', strtotime($this->request->getPost('dateend') ?? date('Y-m-d')));
		$ids = $this->request->getPost('ids');
		if (is_string($ids)) {
			$ids = array_filter(explode(',', $ids));
		}
		if ($booking === '') {
			$antrean = $this->mantrean->antreansyncmulti($datestart, $dateend, $ids);
			$data = $this->libantrean->prosesantreansync($antrean, 1, 1);
			return $this->response->setJSON($data);
		} else {
			$antrean = $this->mantrean->antreansyncsingle($booking);
			$data = $this->libantrean->prosesantreansync($antrean, 0, 1);
			if ($data['status'] === false) return $this->response->setStatusCode(500)->setJSON(['error' => $data['message']]);
			return $this->response->setJSON($data);
		}
	}

	// e: Monitoring Waktu Antrean

	// s: Antrean Booking
	public function antreanpasienbook()
	{
		$menuid = 738;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Antrean Pasien Booking';
		$data['menunav'] =  $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder . 'antreanpasienbook_view', $data);
	}
	public function antreanpasienbook_getdata()
	{
		$tbl = "reservasi a";
		$column_order = ['a.ID', 'b.ANTRIAN', 'a.KODE', 'a.NOMOR_REFERENSI', 'a.TANGGAL', 'e.ID', 'a.NORM', 'g.NOKTP', 'a.CREATEDDATE', 'a.STATUS', 'a.JENIS'];
		$column_search = ['b.ANTRIAN', 'a.KODE', 'a.NOMOR_REFERENSI', 'a.TANGGAL', 'e.ID', 'a.NORM', 'g.NOKTP'];
		$order = ['a.CREATEDDATE' => 'asc'];
		$addwhere = [];
		if ($this->request->getPost()) {
			$lists = $this->mantrean->get_dt_antreanpasienbook($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$tgl = $this->request->getPost('tanggal') ?? date('d-m-Y');
				$btnCheckin = ($arow->STATUS == 'take' && $tgl == date('d-m-Y')) ? '<br>
				<button type="button" class="btn btn-sm btn-outline-primary btn-checkin mt-2"
					data-booking="' . $arow->KODE . '" 
					data-antrean="' . $arow->ANTRIAN . '" 
					data-poli="' . $arow->KODEPOLY . '" 
					data-dpjp="' . $arow->KODEDPJP . '"
					data-tanggal="' . $arow->TANGGAL . '"
					data-jenis="' . $arow->JENIS_RUJUKAN . '"
					data-referensi="' . $arow->NOMOR_REFERENSI . '"
					data-rm="' . $arow->NORM . '"
					data-kartu="' . $arow->NOMOR_KARTU . '"
					data-nik="' . $arow->NOKTP . '"
					data-hp="' . $arow->NOHP . '"
					data-createdate="' . $arow->CREATEDDATE . '"
					data-status="in">Check-in
				</button>' : '';
				$btnBatal = ($arow->STATUS != 'cancel' && (int) $arow->TASK_LAST <= 3) ? '<br>
				<button type="button" class="btn btn-sm btn-outline-danger btn-batal mt-2"
					data-booking="' . esc($arow->KODE, 'attr') . '">Batalkan
				</button>' : '';
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->ANTRIAN . $btnCheckin . $btnBatal;
				$row[2] = $arow->KODE;
				$row[3] = $arow->NOMOR_REFERENSI;
				$row[4] = $arow->TANGGAL;
				$row[5] = $arow->NAMADPJP . '<br>' . $arow->JAM_MULAI . '-' . $arow->JAM_SELESAI . '<br>' . $arow->NAMAPOLY;
				$row[6] = $arow->NORM;
				$row[7] = $arow->NOKTP . '<br>' . $arow->NOMOR_KARTU . '<br>' . $arow->NOHP;
				$row[8] = dateformatindo($arow->CREATEDDATE, 92);
				$row[9] = $arow->TASK_STATUS;
				$row[10] = $arow->JENIS == '1' ? 'Mobile JKN' : 'Bridging Antrean';
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mantrean->count_all_antreanpasienbook($tbl, $addwhere),
				"recordsFiltered" => $this->mantrean->count_filtered_antreanpasienbook($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function batalkan_antreanpasienbook()
	{
		$kodeBooking = trim((string) $this->request->getPost('kodebooking'));
		$keterangan = trim((string) $this->request->getPost('keterangan'));
		$transactionStarted = false;

		try {
			if ($kodeBooking === '') {
				throw new \InvalidArgumentException('Kode booking wajib diisi');
			}

			$reservasi = $this->dbantrean->table('reservasi r')
				->select('r.ID, r.STATUS, ar.ID AS ID_ANTREAN, d.IDXDAFTAR,
					COALESCE((SELECT MAX(lt.ID_TASK) FROM log_task lt WHERE lt.ID_ANTRIAN = ar.ID), 0) AS TASK_LAST', false)
				->join('antrian_register ar', 'ar.ID_RESERVASI = r.ID')
				->join('esirs_rshasta.t_pendaftaran d', 'd.ID_ANTREAN = ar.ID', 'left')
				->where('r.KODE', $kodeBooking)
				->get()->getRowArray();

			if (empty($reservasi)) {
				throw new \RuntimeException('Data antrean tidak ditemukan');
			}
			if ($reservasi['STATUS'] === 'cancel') {
				throw new \RuntimeException('Antrean sudah dibatalkan');
			}
			if ((int) $reservasi['TASK_LAST'] > 3) {
				throw new \RuntimeException('Antrean tidak dapat dibatalkan karena task ID terakhir lebih dari 3');
			}

			$response = $this->bridge->antreanBatal($kodeBooking, $keterangan);
			$isSuccess = (string) ($response['code'] ?? '') === '200';
			$trace = $this->libantrean->bridgeTraceData($response);
			$logData = array_merge($trace, [
				'SEND_DATE' => date('Y-m-d H:i:s'),
				'ERROR' => $isSuccess ? null : $this->libantrean->bridgeResponseMessage($response),
			]);

			if (!$isSuccess) {
				$this->mantrean->updateAntreanBridgeLog($this->dbantrean->table('reservasi'), $reservasi['ID'], $logData);
				throw new \RuntimeException($this->libantrean->bridgeResponseMessage($response) ?: 'BPJS gagal membatalkan antrean');
			}

			$this->dbantrean->transBegin();
			$transactionStarted = true;
			$updated = $this->mantrean->updateAntreanBridgeLog(
				$this->dbantrean->table('reservasi'),
				$reservasi['ID'],
				array_merge($logData, ['STATUS' => 'cancel'])
			);
			if ($updated === false) {
				throw new \RuntimeException('Status reservasi gagal diperbarui');
			}

			$log = $this->mantrean->log_antrian_insert(
				$this->dbantrean->table('log_task'),
				99,
				$reservasi['ID_ANTREAN'],
				empty($reservasi['IDXDAFTAR']) ? null : $reservasi['IDXDAFTAR']
			);
			if ($log === false) {
				throw new \RuntimeException('Log pembatalan antrean gagal dibuat');
			}

			$this->dbantrean->transCommit();
			$transactionStarted = false;
			return $this->response->setJSON(['success' => true, 'message' => 'Antrean berhasil dibatalkan']);
		} catch (\Throwable $e) {
			if ($transactionStarted) {
				$this->dbantrean->transRollback();
			}
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	// e: Antrean Booking

	// s: Anjungan Pendaftaran Mandiri
	public function apm()
	{
		$menuid = 738;
		if (session()->get('logged_in') == false && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Anjungan Pendaftaran Mandiri';
		$data['menunav'] = $this->lapp->menu_navigation(365);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		$data['apm_route'] = 'antrian';
		$data['apm_legacy_socket'] = true;
		$data['display'] = $this->mantrean->get_channel_display('channel_display', 'antrian_register');
		$data['js_waiting_socket'] = (new Lsocket())->js_waiting_socket();
		$data['js_fingerprint'] = (new Lsocket())->js_fingerprint();
		$data['js_wait_fingerprint'] = (new Lsocket())->js_wait_fingerprint();
		return view($this->vfolder . 'apm/index', $data);
	}

	public function apm_checkin()
	{
		$kodeBooking = strtoupper(trim((string) $this->request->getPost('kodebooking')));
		$encoding = json_decode((string) $this->request->getPost('encoding'), true);
		$image = trim((string) $this->request->getPost('image'));
		$transactionStarted = false;

		try {
			if ($kodeBooking === '') {
				throw new \InvalidArgumentException('Kode booking wajib diisi');
			}
			if (!is_array($encoding) || count($encoding) !== 128) {
				throw new \InvalidArgumentException('Data wajah tidak valid. Silakan ambil gambar kembali');
			}

			$reservasi = $this->dbantrean->table('reservasi r')
				->select('r.ID, r.KODE, r.TANGGAL, r.STATUS, r.NOMOR_KARTU, p.NOKTP, ar.ID AS ID_ANTREAN')
				->join('antrian_register ar', 'ar.ID_RESERVASI = r.ID')
				->join('esirs_rshasta.m_pasien p', 'p.ID = r.IDXPASIEN', 'left')
				->where('r.KODE', $kodeBooking)
				->get()->getRowArray();

			if (empty($reservasi)) {
				throw new \RuntimeException('Kode booking tidak ditemukan');
			}
			$alreadyCheckedIn = $reservasi['STATUS'] === 'in';
			if ($reservasi['STATUS'] === 'cancel') {
				throw new \RuntimeException('Antrean sudah dibatalkan');
			}
			if ($reservasi['TANGGAL'] !== date('Y-m-d')) {
				throw new \RuntimeException('Hanya bisa check-in pasien dengan antrean hari ini');
			}

			// Pencocokan wajah FRISTA harus berhasil sebelum transaksi database dimulai.
			$frista = (new Lfrista())->verify(trim((string) $reservasi['NOKTP']), $encoding, $image);
			if ($frista['success'] !== true) {
				throw new \RuntimeException($frista['message']);
			}

			// FRISTA yang berhasil tetap harus dipastikan memiliki validasi fingerprint BPJS.
			$noKartu = preg_replace('/\D/', '', (string) ($reservasi['NOMOR_KARTU'] ?? ''));
			if (!preg_match('/^\d{13}$/', $noKartu)) {
				throw new \RuntimeException('Nomor kartu BPJS pasien tidak valid untuk pemeriksaan fingerprint');
			}
			$fingerprint = $this->bridgevclaim->cekFingerPrint($noKartu, (string) $reservasi['TANGGAL']);
			$fingerprintData = json_decode((string) ($fingerprint['response'] ?? ''), true);
			if ((string) ($fingerprint['code'] ?? '') !== '200' || !is_array($fingerprintData)) {
				throw new \RuntimeException(is_string($fingerprint['response'] ?? null)
					? $fingerprint['response']
					: 'Status fingerprint BPJS gagal diperiksa');
			}
			if ((string) ($fingerprintData['kode'] ?? '0') === '0') {
				throw new \RuntimeException($fingerprintData['status'] ?? 'Pasien belum didaftarkan fingerprint di BPJS');
			}

			if (!$alreadyCheckedIn) $this->completeApmCheckin($reservasi);

			return $this->response->setJSON([
				'success' => true,
				'verificationStatus' => $frista['status'] ?? null,
				'verifiedNow' => $frista['verified_now'] ?? false,
				'enrolledNow' => $frista['enrolled_now'] ?? false,
				'enrollmentMethod' => $frista['enrollment_method'] ?? null,
				'registerResponse' => $frista['register_response'] ?? null,
				'encodingResponse' => $frista['encoding_response'] ?? null,
				'message' => ($frista['enrolled_now'] ?? false)
					? 'Check-in berhasil. Perekaman dan verifikasi wajah FRISTA berhasil.'
					: (($frista['verified_now'] ?? false)
						? 'Check-in berhasil. Wajah pasien berhasil diverifikasi oleh FRISTA.'
						: 'Check-in berhasil. Peserta sudah tercatat melakukan verifikasi FRISTA hari ini, wajah dari kamera saat ini tidak diverifikasi ulang.'),
			]);
		} catch (\Throwable $e) {
			if ($transactionStarted) {
				$this->dbantrean->transRollback();
			}
			return $this->response->setStatusCode(422)->setJSON([
				'success' => false,
				'error' => $e->getMessage(),
			]);
		}
	}

	public function apm_checkin_prepare()
	{
		try {
			$reservasi = $this->getApmReservasi(
				strtoupper(trim((string) $this->request->getPost('kodebooking'))),
				true,
				true
			);
			$pendaftaran = $this->db->table('t_pendaftaran')
				->select('IDXDAFTAR')
				->where('ID_ANTREAN', $reservasi['ID_ANTREAN'])
				->where('TGLREG', date('Y-m-d'))
				->where('BATAL', 0)
				->orderBy('IDXDAFTAR', 'DESC')->get()->getRowArray();
			return $this->response->setJSON([
				'success' => true,
				'booking' => (string) $reservasi['KODE'],
				'antrean' => (string) ($reservasi['ANTRIAN'] ?? ''),
				'reservation' => [
					'patientName' => (string) ($reservasi['NAMAPASIEN'] ?? ''),
					'medicalRecord' => (string) ($reservasi['NORM'] ?? ''),
					'clinicName' => (string) ($reservasi['NAMAPOLI'] ?? ''),
					'doctorName' => (string) ($reservasi['NAMADOKTER'] ?? ''),
					'antrean' => (string) ($reservasi['ANTRIAN'] ?? ''),
				],
				'isJkn' => (int) ($reservasi['JKN'] ?? 0) === 1,
				'isCheckedIn' => (bool) ($reservasi['ALREADY_CHECKED_IN'] ?? false),
				'isFingerprintValid' => $this->isApmFingerprintValid($reservasi),
				'isAdmitted' => !empty($pendaftaran['IDXDAFTAR']),
				'isNewPatient' => (int) ($reservasi['PASIENBARU'] ?? 0) === 1,
			]);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['success' => false, 'error' => $e->getMessage()]);
		}
	}

	public function apm_face_recognition_test()
	{
		try {
			$identity = trim((string) $this->request->getPost('identity'));
			$encoding = json_decode((string) $this->request->getPost('encoding'), true);
			$image = trim((string) $this->request->getPost('image'));
			if (!is_array($encoding) || count($encoding) !== 128) {
				throw new \InvalidArgumentException('Data wajah tidak valid. Silakan ambil gambar kembali');
			}

			if ($identity !== '') {
				$result = (new Lfrista())->verify($identity, $encoding, $image);
				if (($result['success'] ?? false) !== true) {
					throw new \RuntimeException($result['message'] ?? 'Verifikasi wajah FRISTA gagal');
				}
				return $this->response->setJSON([
					'success' => true,
					'verificationStatus' => $result['status'] ?? null,
					'verifiedNow' => $result['verified_now'] ?? false,
					'enrolledNow' => $result['enrolled_now'] ?? false,
					'enrollmentMethod' => $result['enrollment_method'] ?? null,
					'registerResponse' => $result['register_response'] ?? null,
					'encodingResponse' => $result['encoding_response'] ?? null,
					'message' => $result['message'] ?? 'Wajah pasien berhasil diverifikasi oleh BPJS FRISTA',
					'data' => $result
				]);
			}

			$result = (new Lfrista())->recognition($encoding);
			if (!is_array($result)) throw new \RuntimeException('FRISTA tidak memberikan respons');

			$recognized = ($result['status'] ?? false) === true;
			if (!$recognized) {
				$errMsg = $result['message'] ?? 'Wajah tidak dikenali oleh FRISTA';
				if ($errMsg === 'Internal Server Error') {
					$errMsg = 'Wajah belum terdaftar atau tidak cocok pada database BPJS FRISTA';
				}
				throw new \RuntimeException($errMsg);
			}

			$data = is_array($result['data'] ?? null) ? $result['data'] : [];
			$identityName = $data['nama'] ?? $data['name'] ?? $data['nik'] ?? $data['nokartu'] ?? '';
			return $this->response->setJSON([
				'success' => true,
				'message' => $identityName !== '' ? 'Wajah dikenali sebagai ' . $identityName : ($result['message'] ?? 'Wajah berhasil dikenali oleh FRISTA'),
				'data' => $data,
			]);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['success' => false, 'error' => $e->getMessage()]);
		}
	}

	public function apm_fingerprint_after_test()
	{
		try {
			$identity = trim((string) $this->request->getPost('identity'));
			$minutiae = trim((string) $this->request->getPost('minutiae'));

			if ($identity === '') {
				throw new \InvalidArgumentException('NIK (16 digit) atau Nomor Kartu BPJS (13 digit) wajib diisi');
			}

			$result = (new Lafter())->verify($identity, $minutiae);

			if (($result['success'] ?? false) !== true) {
				throw new \RuntimeException($result['message'] ?? 'Verifikasi sidik jari AFTER gagal');
			}

			return $this->response->setJSON([
				'success' => true,
				'message' => $result['message'] ?? 'Sidik jari berhasil diverifikasi oleh BPJS AFTER',
				'data' => $result['raw'] ?? [],
			]);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON([
				'success' => false,
				'error' => $e->getMessage(),
			]);
		}
	}

	public function apm_trigger_fingerprint()
	{
		try {
			$identity = trim((string) $this->request->getPost('identity'));
			$deviceId = trim((string) $this->request->getPost('deviceId'));
			if ($identity === '') {
				throw new \InvalidArgumentException('NIK atau Nomor Kartu BPJS wajib diisi');
			}
			$result = (new Lsocket())->requestFingerprintSocket($identity, $deviceId);
			return $this->response->setJSON($result);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => $e->getMessage()]);
		}
	}

	public function apm_checkin_direct()
	{
		try {
			$reservasi = $this->getApmReservasi(strtoupper(trim((string) $this->request->getPost('kodebooking'))), true);
			$alreadyCheckedIn = (bool) ($reservasi['ALREADY_CHECKED_IN'] ?? false);
			$isReprint = $alreadyCheckedIn && $this->request->getPost('reprint') === '1';
			if (!$alreadyCheckedIn) $this->completeApmCheckin($reservasi);
			return $this->response->setJSON([
				'success' => true,
				'isReprint' => $isReprint,
				'message' => $isReprint
					? 'Antrean akan dicetak ulang.'
					: ((int) ($reservasi['JKN'] ?? 0) === 1
						? 'Check-in JKN berhasil dilanjutkan tanpa verifikasi biometrik.'
						: 'Check-in berhasil. Pasien non-JKN tidak memerlukan verifikasi biometrik.'),
			]);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['success' => false, 'error' => $e->getMessage()]);
		}
	}

	public function apm_fingerprint_prepare()
	{
		try {
			$reservasi = $this->getApmReservasi(strtoupper(trim((string) $this->request->getPost('kodebooking'))), true);
			$noKartu = preg_replace('/\D/', '', (string) $reservasi['NOMOR_KARTU']);
			if (!preg_match('/^\d{13}$/', $noKartu)) throw new \RuntimeException('Nomor kartu BPJS pasien tidak valid');
			return $this->response->setJSON(['success' => true, 'noKartu' => $noKartu]);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['success' => false, 'error' => $e->getMessage()]);
		}
	}

	public function apm_fingerprint_checkin()
	{
		try {
			$reservasi = $this->getApmReservasi(strtoupper(trim((string) $this->request->getPost('kodebooking'))), true);
			$bridgeResult = $this->bridgevclaim->cekFingerPrint($reservasi['NOMOR_KARTU'], $reservasi['TANGGAL']);
			$data = json_decode((string) ($bridgeResult['response'] ?? ''), true);
			if ((string) ($bridgeResult['code'] ?? '') !== '200' || !is_array($data) || (string) ($data['kode'] ?? '0') === '0') {
				throw new \RuntimeException(is_array($data) ? ($data['status'] ?? 'Fingerprint belum valid') : 'Fingerprint belum valid');
			}
			if (!(bool) ($reservasi['ALREADY_CHECKED_IN'] ?? false)) $this->completeApmCheckin($reservasi);
			return $this->response->setJSON(['success' => true, 'message' => 'Check-in berhasil. Fingerprint pasien telah tervalidasi.']);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['success' => false, 'error' => $e->getMessage()]);
		}
	}

	public function apm_fingerprint_status()
	{
		try {
			$reservasi = $this->getApmReservasi(strtoupper(trim((string) $this->request->getPost('kodebooking'))), true);
			$result = $this->bridgevclaim->cekFingerPrint($reservasi['NOMOR_KARTU'], $reservasi['TANGGAL']);
			$data = json_decode((string) ($result['response'] ?? ''), true);
			if ((string) ($result['code'] ?? '') !== '200' || !is_array($data)) throw new \RuntimeException(is_string($result['response'] ?? null) ? $result['response'] : 'VClaim gagal diperiksa');
			$valid = (string) ($data['kode'] ?? '0') !== '0';
			return $this->response->setJSON(['success' => true, 'valid' => $valid, 'status' => $data['status'] ?? ($valid ? 'Fingerprint valid' : 'Menunggu fingerprint')]);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['success' => false, 'error' => $e->getMessage()]);
		}
	}

	private function assertRegularScheduleAvailable(string $jadwal, string $poli, string $dpjp): void
	{
		$row = $this->db->table('m_jadwal_dokter')
			->select('JAM_MULAI, JAM_SELESAI')
			->where('ID', $jadwal)->where('KDPOLY', $poli)->where('IDDOKTER', $dpjp)
			->where('HARI', dateformatindo(date('Y-m-d'), '13'))->where('STATUSID', 1)
			->get()->getRowArray();
		if (!$row) throw new \RuntimeException('Jadwal poli atau dokter tidak tersedia');
		$now = date('H:i');
		$start = date('H:i', strtotime($row['JAM_MULAI'] . ' -1 hour'));
		$end = date('H:i', strtotime($row['JAM_SELESAI']));
		if ($now < $start || $now > $end) throw new \RuntimeException('Jadwal poli atau dokter sudah berakhir');
	}

	public function apm_direct_admission()
	{
		try {
			$kodeBooking = strtoupper(trim((string) $this->request->getPost('kodebooking')));
			if ($kodeBooking === '') {
				throw new \InvalidArgumentException('Kode booking wajib diisi');
			}
			$userId = (int) (session()->get('idp') ?? 1);
			$lapm = new \App\Libraries\Lapm();
			$result = $lapm->directRajalAdmission($kodeBooking, $userId);
			return $this->response->setJSON(array_merge(['success' => true], $result));
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON([
				'success' => false,
				'error' => $e->getMessage()
			]);
		}
	}

	public function apm_print_antrean()
	{
		try {
			$kodeBooking = strtoupper(trim((string) $this->request->getPost('kodebooking')));
			$deviceId = trim((string) $this->request->getPost('deviceId'));
			$queueId = trim((string) $this->request->getPost('queueId'));
			if ($kodeBooking === '' || $deviceId === '' || $queueId === '') {
				throw new \InvalidArgumentException('Data printer atau kode booking belum lengkap');
			}

			$antrean = $this->dbantrean->table('reservasi r')
				->select('ar.ID_CHANNEL_DISPLAY, ar.IDPOLY, ar.ANTRIAN, cd.NAME AS NAMACHANNEL, ak.ESTIMASI_MULAI, ak.ESTIMASI_SELESAI')
				->join('antrian_register ar', 'ar.ID_RESERVASI = r.ID')
				->join('channel_display cd', 'cd.ID = ar.ID_CHANNEL_DISPLAY', 'left')
				->join('antrian_klinik ak', 'ak.IDREG_ANTRIAN = ar.ID', 'left')
				->where('r.KODE', $kodeBooking)
				->get()->getRowArray();
			if (!$antrean) throw new \RuntimeException('Data antrean tidak ditemukan');

			$data = [
				'id' => $antrean['ID_CHANNEL_DISPLAY'],
				'antrean' => $antrean['ANTRIAN'],
				'poli' => $this->libantrean->get_poli_array()[$antrean['IDPOLY']] ?? '',
				'channel' => $antrean['NAMACHANNEL'] ?? '',
				'estimasi' => [
					'estmulai' => $antrean['ESTIMASI_MULAI'] ?? null,
					'estselesai' => $antrean['ESTIMASI_SELESAI'] ?? null,
				],
			];
			$result = json_decode((new Lsocket())->sendSocket([
				'queueId' => $queueId,
				'action' => 'take',
				'deviceId' => $deviceId,
				'print' => 'ok',
				'data' => $data,
			], 'updateAntreanChannel'), true);
			if (($result['status'] ?? true) === false) {
				throw new \RuntimeException('Socket error: ' . ($result['message'] ?? 'printer tidak tersedia'));
			}
			return $this->response->setJSON(['success' => true, 'message' => 'Antrean berhasil dikirim ke printer']);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['success' => false, 'error' => $e->getMessage()]);
		}
	}

	public function apm_fingerprint_test_status()
	{
		try {
			$noKartu = preg_replace('/\D/', '', (string) $this->request->getPost('noKartu'));
			if (!preg_match('/^\d{13}$/', $noKartu)) {
				throw new \InvalidArgumentException('Nomor kartu BPJS harus 13 digit');
			}
			$result = $this->bridgevclaim->cekFingerPrint($noKartu, date('Y-m-d'));
			$data = json_decode((string) ($result['response'] ?? ''), true);
			if ((string) ($result['code'] ?? '') !== '200' || !is_array($data)) {
				throw new \RuntimeException(is_string($result['response'] ?? null) ? $result['response'] : 'VClaim gagal diperiksa');
			}
			$valid = (string) ($data['kode'] ?? '0') !== '0';
			return $this->response->setJSON([
				'success' => true,
				'valid' => $valid,
				'status' => $data['status'] ?? ($valid ? 'Fingerprint valid' : 'Menunggu fingerprint'),
			]);
		} catch (\Throwable $e) {
			return $this->response->setStatusCode(422)->setJSON(['success' => false, 'error' => $e->getMessage()]);
		}
	}

	private function getApmReservasi(
		string $identifier,
		bool $allowCheckedIn = false,
		bool $resolveIdentifier = false
	): array {
		$identifier = trim($identifier);
		if ($identifier === '') {
			throw new \InvalidArgumentException('Kode booking, No. RM, NIK, No. Kartu, atau No. Referensi wajib diisi');
		}
		$builder = $this->dbantrean->table('reservasi r')
			->select('r.ID, r.KODE, r.TANGGAL, r.STATUS, r.NOMOR_KARTU, r.NOMOR_REFERENSI, r.NORM, r.CARA_BAYAR, r.PASIENBARU, r.CREATEDDATE, cb.JKN, p.NAMA AS NAMAPASIEN, p.NOMR, p.NOKTP, p.NO_KARTU, ar.ID AS ID_ANTREAN, ar.ANTRIAN, mp.NAMA AS NAMAPOLI, vd.fullname AS NAMADOKTER')
			->join('antrian_register ar', 'ar.ID_RESERVASI = r.ID')
			->join('esirs_rshasta.m_pasien p', 'p.ID = r.IDXPASIEN', 'left')
			->join('esirs_rshasta.m_carabayar cb', 'cb.ID = r.CARA_BAYAR', 'left')
			->join('esirs_rshasta.m_poly mp', 'mp.ID = ar.IDPOLY', 'left')
			->join('esirs_rshasta.v_alldokter vd', 'vd.ID = ar.DPJP', 'left')
			->where('r.TANGGAL', date('Y-m-d'));
		if ($resolveIdentifier) {
			$builder->groupStart()
				->where('r.KODE', $identifier)
				->orWhere('r.NORM', $identifier)
				->orWhere('r.NOMOR_KARTU', $identifier)
				->orWhere('r.NOMOR_REFERENSI', $identifier)
				->orWhere('p.NOMR', $identifier)
				->orWhere('p.NOKTP', $identifier)
				->orWhere('p.NO_KARTU', $identifier)
				->groupEnd();
		} else {
			$builder->where('r.KODE', $identifier);
		}
		$data = $builder->orderBy('r.CREATEDDATE', 'DESC')
			->orderBy('r.ID', 'DESC')
			->limit(1)
			->get()->getRowArray();
		if (!$data) {
			throw new \RuntimeException('Reservasi kunjungan hari ini tidak ditemukan');
		}
		if ($data['STATUS'] === 'in') {
			if (!$allowCheckedIn) throw new \RuntimeException('Antrean sudah check-in');
			$data['ALREADY_CHECKED_IN'] = true;
		}
		if ($data['STATUS'] === 'cancel') throw new \RuntimeException('Antrean sudah dibatalkan');
		if ($data['TANGGAL'] !== date('Y-m-d')) throw new \RuntimeException('Hanya bisa check-in pasien dengan antrean hari ini');
		return $data;
	}

	private function isApmFingerprintValid(array $reservasi): bool
	{
		$noKartu = preg_replace('/\D/', '', (string) ($reservasi['NOMOR_KARTU'] ?? ''));
		if ((int) ($reservasi['JKN'] ?? 0) !== 1 || !preg_match('/^\d{13}$/', $noKartu)) return false;
		try {
			$result = $this->bridgevclaim->cekFingerPrint($noKartu, (string) $reservasi['TANGGAL']);
			$data = json_decode((string) ($result['response'] ?? ''), true);
			return (string) ($result['code'] ?? '') === '200' && is_array($data) && (string) ($data['kode'] ?? '0') !== '0';
		} catch (\Throwable $e) {
			return false;
		}
	}

	private function completeApmCheckin(array $reservasi): void
	{
		$this->libantrean->checkinReservasi((string) $reservasi['KODE']);
	}
	// e: Anjungan Pendaftaran Mandiri

	// s: BPJS Antrian
	public function getPoli($hari)
	{
		$data = $this->db->query("
            SELECT DISTINCT b.ID, b.NAMA
			FROM m_jadwal_dokter a
			JOIN m_poly b ON b.ID = a.KDPOLY
			WHERE b.JENISPOLY in(2,3) AND a.HARI = ?
        ", [$hari])->getResult();
		return $this->response->setJSON($data ?? (object)[]);
	}
	public function getDpjp($hari, $poli)
	{
		$data = $this->db->query("
			SELECT DISTINCT b.ID, b.fullname as NAMA, a.ID AS ID_JADWAL,
				a.JAM_MULAI, a.JAM_SELESAI
			FROM m_jadwal_dokter a
			JOIN v_alldokter b ON b.ID = a.IDDOKTER
			WHERE a.HARI = ? AND a.KDPOLY = ?
			ORDER BY JAM_MULAI, NAMA
        ", [$hari, $poli])->getResult();
		return $this->response->setJSON($data ?? (object)[]);
	}
	public function apm_patient_search()
	{
		$type = strtolower(trim((string) $this->request->getGet('type')));
		$value = trim((string) $this->request->getGet('value'));
		$columns = ['rm' => 'NOMR', 'nik' => 'NOKTP', 'kartu' => 'NO_KARTU'];

		if (!isset($columns[$type]) || $value === '') {
			return $this->response->setStatusCode(422)->setJSON(['success' => false, 'error' => 'Jenis dan kata kunci pencarian wajib diisi']);
		}

		$patient = $this->db->table('m_pasien')
			->select('ID, NOMR, NAMA, NOKTP, TGLLAHIR, NOHP, NO_KARTU')
			->where($columns[$type], $value)
			->where('STATUSID', 1)
			->get()->getRowArray();

		if (!$patient) {
			return $this->response->setStatusCode(404)->setJSON(['success' => false, 'error' => 'Data pasien tidak ditemukan']);
		}

		return $this->response->setJSON(['success' => true, 'data' => $patient]);
	}
	public function getJadwal($hari, $poli, $dpjp)
	{
		$data = $this->db->query("
            SELECT ID, JAM_MULAI, JAM_SELESAI
            FROM m_jadwal_dokter
            WHERE HARI = ? AND KDPOLY = ? AND IDDOKTER = ?
        ", [$hari, $poli, $dpjp])->getRow();
		return $this->response->setJSON($data ?? (object)[]);
	}
	public function getPasienbyrm($rm)
	{
		$data = $this->db->query("
            SELECT a.*, b.NOKARTU
			FROM m_pasien a
			LEFT JOIN t_pendaftaran b ON b.IDXPASIEN = a.ID
			WHERE a.NOMR = ?
			ORDER BY b.IDXDAFTAR DESC limit 1
        ", [$rm])->getRow();
		return $this->response->setJSON($data);
	}
	// s: BPJS Antrian


	public function cetak_antrean()
	{
		$data['idantrean'] = $this->request->getGet('id_ant');
		$data['antrean'] = $this->dbantrean->table('antrian_register ar')->select('ar.ANTRIAN, ar.ID_CHANNEL_DISPLAY, cd.NAME AS NAMACHANNEL, ak.ESTIMASI_MULAI, ak.ESTIMASI_SELESAI')
			->join('antrian_klinik ak', 'ak.IDREG_ANTRIAN = ar.ID')
			->join('channel_display cd', 'cd.ID = ar.ID_CHANNEL_DISPLAY')
			->where('ar.ID', $data['idantrean'])->get()->getRowArray();
		return view($this->vfolder . 'print/antrian', $data);
	}
}
