<?php
/* controller for Gizi by irfani@gmail.com on 12 April 2023*/

namespace App\Controllers;

use App\Libraries\Lbridgeapol;

class Bpjsapol extends SimrsController
{
	protected $db, $dbfarmasi, $bridge, $request, $vfolder, $response;
	public function __construct()
	{
		$this->db = db_connect();
		$this->dbfarmasi = db_connect('dbfarmasi');
		$this->vfolder = 'bpjsapol/';
		$this->bridge = new Lbridgeapol();
		$this->request = \Config\Services::request();
	}

	// Referensi
	public function save_dpho()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$dbTransStarted = false;
		try {
			$fresh = $this->request->getPost('fresh');
			// Bridge gagal atau list kosong harus batal sebelum data lama dihapus.
			$payload = $this->parseBridgeResponse($this->bridge->refDpho(), 'Gagal mengambil DPHO BPJS');
			$list = $this->normalizeBridgeList($payload['list'] ?? []);
			if (empty($list)) {
				throw new \Exception('DPHO BPJS kosong, data DPHO lama tidak diubah');
			}

			$db->transBegin();
			$dbTransStarted = true;
			$now = date('Y-m-d H:i:s');
			// IDOBAT/NAMAOBAT adalah pemetaan obat SIMRS milik user, jangan pernah ditimpa sinkronisasi.
			$lama = array_column(
				$db->table('bpjs_dpho')->select('KODE, NAMA, PRB, KRONIS, KEMOTERAPI, HARGA, RESTRIKSI, GENERIK, SEDIA, STOK')->get()->getResultArray(),
				null,
				'KODE'
			);
			$berubah = function (array $baru, ?array $lamaRow): bool {
				if ($lamaRow === null) return true;
				foreach ($baru as $kolom => $nilai) {
					$nilaiLama = $lamaRow[$kolom] ?? null;
					if (is_numeric($nilai) && is_numeric($nilaiLama)) {
						if ((float) $nilai !== (float) $nilaiLama) return true;
						continue;
					}
					if ((string) $nilai !== (string) $nilaiLama) return true;
				}
				return false;
			};

			$kodeBpjs = [];
			// BPJS bisa mengirim satu kode obat berkali-kali dengan stok beda, baris terakhir yang dipakai.
			$baru = [];
			foreach ($list as $value) {
				$kode = trim((string) ($value['kodeobat'] ?? ''));
				if ($kode === '') continue;
				$baru[$kode] = [
					'NAMA' => $value['namaobat'],
					'PRB' => $value['prb'] == 'False' ? 0 : 1,
					'KRONIS' => $value['kronis']  == 'False' ? 0 : 1,
					'KEMOTERAPI' => $value['kemo']  == 'False' ? 0 : 1,
					'HARGA' => $value['harga'],
					'RESTRIKSI' => $value['restriksi'],
					'GENERIK' => $value['generik'],
					'SEDIA' => $value['sedia'],
					'STOK' => $value['stok'],
				];
			}
			if (empty($baru)) {
				throw new \Exception('DPHO BPJS tidak punya kode obat yang valid, data DPHO lama tidak diubah');
			}

			$ditambah = 0;
			$diupdate = 0;
			foreach ($baru as $kode => $data) {
				$kodeBpjs[] = $kode;
				if (!$berubah($data, $lama[$kode] ?? null)) continue;

				if (isset($lama[$kode])) {
					$db->table('bpjs_dpho')->where('KODE', $kode)->update($data + ['MODDATE' => $now]);
					$diupdate++;
					continue;
				}
				$db->table('bpjs_dpho')->insert($data + ['KODE' => $kode, 'AKTIF' => 1, 'CREATEDDATE' => $now]);
				$ditambah++;
			}

			// fresh: buang DPHO yang sudah tidak ada di daftar BPJS, bukan hapus semua.
			$dihapus = 0;
			if ($fresh == '1') {
				$usang = array_column(
					$db->table('bpjs_dpho')->select('KODE')->whereNotIn('KODE', $kodeBpjs)->get()->getResultArray(),
					'KODE'
				);
				if (!empty($usang)) {
					$db->table('f_obat')->whereIn('KODEBPJS_OBAT', $usang)->update(['KODEBPJS_OBAT' => '']);
					$db->table('bpjs_dpho')->whereIn('KODE', $usang)->delete();
					$dihapus = count($usang);
				}
			}
			if ($db->transStatus() === false) {
				$db->transRollback();
				$dbTransStarted = false;
				throw new \Exception('Gagal menyimpan data DPHO');
			}
			$db->transCommit();
			$dbTransStarted = false;
			return $this->response->setJSON([
				'status' => 'success',
				'message' => 'Sinkron DPHO selesai: ' . count($kodeBpjs) . ' obat BPJS, ' . $ditambah . ' baru, ' . $diupdate . ' diperbarui' . ($dihapus > 0 ? ', ' . $dihapus . ' usang dihapus' : '')
			]);
		} catch (\Exception $e) {
			if ($dbTransStarted) {
				$db->transRollback();
			}
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function dphoobat_detail()
	{
		$id = enc_dec(2, $this->request->getVar('id'));
		$data['dpho'] = $this->dbfarmasi->table('bpjs_dpho')->where('ID', $id)->get()->getRowArray();
		$data['idobat'] = array_values(array_filter(explode('#', $data['dpho']['IDOBAT'] ?? '')));
		$data['namaobat'] = array_values(array_filter(explode('#', $data['dpho']['NAMAOBAT'] ?? '')));

		$menuid = 387;
		$data['content_title'] = 'Daftar Plafon dan Harga Obat BPJS';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';

		return view($this->vfolder . '/dpho/dphodetail_view', $data);
	}
	public function referensi_dpho_data()
	{
		try {
			$payload = $this->parseBridgeResponse($this->bridge->refDpho(), 'Gagal mengambil DPHO BPJS');
			$list = $this->normalizeBridgeList($payload['list'] ?? []);

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $list,
				'jumlahdata' => count($list),
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function referensi_dpho_lokal_data()
	{
		try {
			$list = $this->dbfarmasi->table('bpjs_dpho')
				->select('ID, KODE, NAMA, IDOBAT, NAMAOBAT, CREATEDDATE, MODDATE')
				->orderBy('KODE', 'ASC')
				->get()
				->getResultArray();

			foreach ($list as &$row) {
				$row['ID_ENC'] = enc_dec(1, $row['ID']);
				$row['OBAT_SIMRS'] = implode(', ', array_filter(explode('#', $row['NAMAOBAT'] ?? '')));
				$row['TANGGAL_UPDATE'] = !empty($row['MODDATE']) ? dateformatindo($row['MODDATE'], 92) : dateformatindo($row['CREATEDDATE'], 92);
			}
			unset($row);

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $list,
				'jumlahdata' => count($list),
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function referensi()
	{
		$menuid = 292;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Referensi BPJS APOL';
		$data['menunav'] =  $this->lapp->menu_navigation(84);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['kodeapotek'] = '';

		return view($this->vfolder . '/referensi/referensi_view', $data);
	}
	public function referensi_poli_data()
	{
		try {
			$parameter = trim((string) $this->request->getPost('parameter'));
			if ($parameter === '') {
				throw new \Exception('Kode atau nama poli belum diisi');
			}

			$payload = $this->parseBridgeResponse($this->bridge->refPoli($parameter), 'Gagal mengambil referensi poli');
			$list = $this->normalizeBridgeList($payload['poli'] ?? []);

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $list,
				'jumlahdata' => count($list),
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function referensi_ppk_data()
	{
		try {
			$jenis = trim((string) $this->request->getPost('jenis'));
			$parameter = trim((string) $this->request->getPost('parameter'));
			if (!in_array($jenis, ['1', '2'], true)) {
				throw new \Exception('Jenis faskes tidak valid');
			}
			if ($parameter === '') {
				throw new \Exception('Nama faskes belum diisi');
			}

			$payload = $this->parseBridgeResponse($this->bridge->refPpk($jenis, $parameter), 'Gagal mengambil referensi faskes');
			$list = $this->normalizeBridgeList($payload['faskes'] ?? []);

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $list,
				'jumlahdata' => count($list),
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function referensi_settingapotek_data()
	{
		try {
			$kode = trim((string) $this->request->getPost('kode'));
			if ($kode === '') {
				throw new \Exception('Kode apotek belum diisi');
			}

			$payload = $this->parseBridgeResponse($this->bridge->refSettingPpk($kode), 'Gagal mengambil setting apotek');

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $payload,
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function referensi_spesialistik_data()
	{
		try {
			$payload = $this->parseBridgeResponse($this->bridge->refSpesialistik(), 'Gagal mengambil referensi spesialistik');
			$list = $this->normalizeBridgeList($payload['list'] ?? []);

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $list,
				'jumlahdata' => count($list),
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function referensi_obat_data()
	{
		try {
			$jenisObat = (int) $this->request->getPost('jenis_obat');
			$tglResep = trim((string) $this->request->getPost('tgl_resep'));
			$filter = trim((string) $this->request->getPost('filter'));

			if (!in_array($jenisObat, [0, 1, 2, 3], true)) {
				throw new \Exception('Jenis obat tidak valid');
			}
			if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglResep)) {
				throw new \Exception('Tanggal resep tidak valid');
			}
			if ($filter === '') {
				throw new \Exception('Kode atau nama obat belum diisi');
			}

			$payload = $this->parseBridgeResponse($this->bridge->refObat($jenisObat, $tglResep, $filter), 'Gagal mengambil referensi obat');
			$list = $this->normalizeBridgeList($payload['list'] ?? []);

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $list,
				'jumlahdata' => count($list),
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}
	public function update_dpho()
	{
		$id = enc_dec(2, $this->request->getPost('dpho_id'));
		$kodeObatList = $this->request->getPost('kode_obat') ?? [];
		$dbTransStarted = false;

		try {
			if (empty($id)) {
				throw new \Exception('Data DPHO tidak valid');
			}

			$dpho = $this->dbfarmasi->table('bpjs_dpho')->where('ID', $id)->get()->getRowArray();
			if (empty($dpho)) {
				throw new \Exception('Data DPHO tidak ditemukan');
			}
			$items = [];
			foreach ($kodeObatList as $kodeObat) {
				$kodeObat = trim((string) $kodeObat);
				if ($kodeObat === '' || isset($items[$kodeObat])) {
					continue;
				}
				$items[$kodeObat] = true;
			}
			if (empty($items)) {
				throw new \Exception('Isi minimal satu kode obat SIMRS');
			}
			$kodeObatInput = array_keys($items);
			$obat = $this->dbfarmasi->table('f_obat')
				->select('ID, KODE_OBAT, BARANG_PROD, NAMA_OBAT')
				->whereIn('KODE_OBAT', $kodeObatInput)
				->get()
				->getResultArray();
			$obatMap = [];
			foreach ($obat as $row) {
				$obatMap[$row['KODE_OBAT']][] = $row;
			}
			$kodeDitemukan = array_intersect($kodeObatInput, array_keys($obatMap));
			if (count($kodeDitemukan) !== count($kodeObatInput)) {
				throw new \Exception('Sebagian kode obat SIMRS tidak ditemukan');
			}
			$idObat = [];
			$namaObatValid = [];
			foreach ($kodeObatInput as $kodeObat) {
				$namaList = [];
				foreach ($obatMap[$kodeObat] as $row) {
					$namaList[] = $row['BARANG_PROD'] ?: $row['NAMA_OBAT'];
				}
				$idObat[] = $kodeObat;
				$namaObatValid[] = implode(' | ', array_unique($namaList));
			}
			$kodeBpjsColumn = 'KODEBPJS_OBAT';
			$this->dbfarmasi->transBegin();
			$dbTransStarted = true;
			$this->dbfarmasi->table('bpjs_dpho')
				->where('ID', $id)
				->update([
					'IDOBAT' => implode('#', $idObat),
					'NAMAOBAT' => implode('#', $namaObatValid),
					'MODDATE' => date('Y-m-d H:i:s'),
				]);
			$this->dbfarmasi->table('f_obat')
				->where($kodeBpjsColumn, $dpho['KODE'])
				->update([$kodeBpjsColumn => '']);
			$this->dbfarmasi->table('f_obat')
				->whereIn('KODE_OBAT', $idObat)
				->update([$kodeBpjsColumn => $dpho['KODE']]);
			if ($this->dbfarmasi->transStatus() === false) {
				$this->dbfarmasi->transRollback();
				$dbTransStarted = false;
				throw new \Exception('Gagal update data DPHO');
			}
			$this->dbfarmasi->transCommit();
			$dbTransStarted = false;
			return $this->response->setJSON([
				'status' => 'success',
				'message' => 'Data DPHO berhasil diupdate'
			]);
		} catch (\Exception $e) {
			if ($dbTransStarted) {
				$this->dbfarmasi->transRollback();
			}
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function monitoringklaim()
	{
		$menuid = 387;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Monitoring Klaim APOL';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . '/monitoring/klaim_view', $data);
	}

	public function monitoringklaim_data()
	{
		try {
			$bulan = (int) $this->request->getPost('bulan');
			$tahun = (int) $this->request->getPost('tahun');
			$jenisObat = (int) $this->request->getPost('jenis_obat');
			$status = (int) $this->request->getPost('status');

			if ($bulan < 1 || $bulan > 12) {
				throw new \Exception('Bulan tidak valid');
			}
			if ($tahun < 2000) {
				throw new \Exception('Tahun tidak valid');
			}
			if (!in_array($jenisObat, [0, 1, 2, 3], true)) {
				throw new \Exception('Jenis obat tidak valid');
			}
			if (!in_array($status, [0, 1], true)) {
				throw new \Exception('Status klaim tidak valid');
			}

			$result = $this->bridge->monitoringKlaim($bulan, $tahun, $jenisObat, $status);
			if ($result['code'] != 200) {
				$message = is_string($result['response']) ? $result['response'] : 'Gagal mengambil data monitoring klaim';
				throw new \Exception($message);
			}

			$response = json_decode($result['response'], true);
			if (json_last_error() !== JSON_ERROR_NONE) {
				throw new \Exception('Response monitoring klaim tidak valid');
			}

			$payload = $response['response'] ?? $response;
			$rekap = $payload['rekap'] ?? [];
			$list = $rekap['listsep'] ?? [];

			return $this->response->setJSON([
				'status' => 'success',
				'rekap' => [
					'jumlahdata' => $rekap['jumlahdata'] ?? count($list),
					'totalbiayapengajuan' => $rekap['totalbiayapengajuan'] ?? 0,
					'totalbiayasetuju' => $rekap['totalbiayasetuju'] ?? 0,
				],
				'data' => $list,
				'duration' => $result['duration'] ?? null
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function rekappesertaprb()
	{
		$menuid = 387;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Rekap Peserta PRB APOL';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . '/prb/rekappeserta_view', $data);
	}

	public function rekappesertaprb_data()
	{
		try {
			$tahun = (int) $this->request->getPost('tahun');
			$bulan = (int) $this->request->getPost('bulan');

			if ($tahun < 2000) {
				throw new \Exception('Tahun tidak valid');
			}
			if ($bulan < 1 || $bulan > 12) {
				throw new \Exception('Bulan tidak valid');
			}

			$result = $this->bridge->rekapPesertaPrb($tahun, $bulan);
			if ($result['code'] != 200) {
				$message = is_string($result['response']) ? $result['response'] : 'Gagal mengambil data rekap peserta PRB';
				throw new \Exception($message);
			}

			$response = json_decode($result['response'], true);
			if (json_last_error() !== JSON_ERROR_NONE) {
				throw new \Exception('Response rekap peserta PRB tidak valid');
			}

			$payload = $response['response'] ?? $response;
			$list = $payload['list'] ?? [];

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $list,
				'jumlahdata' => count($list),
				'duration' => $result['duration'] ?? null
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function daftarresep()
	{
		$menuid = 292;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Daftar Resep APOL';
		$data['menunav'] =  $this->lapp->menu_navigation(84);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . '/resep/daftarresep_view', $data);
	}

	public function daftarresep_bridge_data()
	{
		try {
			$kdppk = trim((string) $this->request->getPost('kdppk'));
			$jenisObat = (string) $this->request->getPost('jenis_obat');
			$jnsTgl = trim((string) $this->request->getPost('jenis_tanggal'));
			$tglMulai = trim((string) $this->request->getPost('tgl_mulai'));
			$tglAkhir = trim((string) $this->request->getPost('tgl_akhir'));

			if ($kdppk === '') {
				throw new \Exception('Kode PPK belum diisi');
			}
			if (!in_array((int) $jenisObat, [0, 1, 2, 3], true)) {
				throw new \Exception('Jenis obat tidak valid');
			}
			if (!in_array($jnsTgl, ['TGLPELSJP', 'TGLRSP'], true)) {
				throw new \Exception('Jenis tanggal tidak valid');
			}
			$this->validateApolDateRange($tglMulai, $tglAkhir);

			$result = $this->bridge->resepDaftar([
				'kdppk' => $kdppk,
				'KdJnsObat' => $jenisObat,
				'JnsTgl' => $jnsTgl,
				'TglMulai' => $tglMulai . ' 00:00:00',
				'TglAkhir' => $tglAkhir . ' 23:59:59',
			]);
			if ($result['code'] != 200) {
				$message = is_string($result['response']) ? $result['response'] : 'Gagal mengambil daftar resep APOL';
				throw new \Exception($message);
			}

			$response = json_decode($result['response'], true);
			if (json_last_error() !== JSON_ERROR_NONE) {
				throw new \Exception('Response daftar resep APOL tidak valid');
			}

			$payload = $response['response'] ?? $response;
			$list = $this->normalizeApolResepList($payload['resep'] ?? []);

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $list,
				'jumlahdata' => count($list),
				'duration' => $result['duration'] ?? null
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function daftarresep_db_data()
	{
		try {
			if (!$this->dbfarmasi->tableExists('bpjs_apol_resep')) {
				throw new \Exception('Tabel bpjs_apol_resep belum tersedia');
			}

			$jenisObat = (int) $this->request->getPost('jenis_obat');
			$status = trim((string) $this->request->getPost('status'));
			$jnsTgl = trim((string) $this->request->getPost('jenis_tanggal'));
			$tglMulai = trim((string) $this->request->getPost('tgl_mulai'));
			$tglAkhir = trim((string) $this->request->getPost('tgl_akhir'));

			if (!in_array($jenisObat, [0, 1, 2, 3], true)) {
				throw new \Exception('Jenis obat tidak valid');
			}
			if (!in_array($jnsTgl, ['APOL_SENT_AT', 'CREATED_AT', 'APOL_DELETED_AT'], true)) {
				throw new \Exception('Jenis tanggal tidak valid');
			}
			$this->validateApolDateRange($tglMulai, $tglAkhir);

			$builder = $this->dbfarmasi->table('bpjs_apol_resep ar')
				->select("
					ar.ID,
					ar.ID_BILLING_OBAT,
					ar.NOAPOTIK_APOL,
					ar.APOL_STATUS,
					ar.APOL_REFASALSJP,
					ar.APOL_JNS_OBAT,
					ar.APOL_SENT_AT,
					ar.APOL_DELETED_AT,
					ar.CREATED_AT,
					ar.UPDATED_AT,
					bo.NORESEP,
					bo.TGL_PENJUALAN
				")
				->join('t_billing_obat bo', 'bo.ID = ar.ID_BILLING_OBAT', 'left')
				->where('ar.' . $jnsTgl . ' >=', $tglMulai . ' 00:00:00')
				->where('ar.' . $jnsTgl . ' <=', $tglAkhir . ' 23:59:59');

			if ($jenisObat > 0) {
				$builder->where('ar.APOL_JNS_OBAT', (string) $jenisObat);
			}
			if ($status !== '') {
				$builder->where('ar.APOL_STATUS', $status);
			}

			$list = $builder->orderBy('ar.' . $jnsTgl, 'DESC')
				->get()
				->getResultArray();

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $list,
				'jumlahdata' => count($list),
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function daftarresep_simrs_data()
	{
		try {
			$tglMulai = trim((string) $this->request->getPost('tgl_mulai'));
			$tglAkhir = trim((string) $this->request->getPost('tgl_akhir'));
			$this->validateApolDateRange($tglMulai, $tglAkhir);

			$hasApolTable = $this->dbfarmasi->tableExists('bpjs_apol_resep');
			$apolSelect = $hasApolTable
				? "
					bo.ID AS ID_BILLING_OBAT,
					bo.NORESEP,
					bo.NOTRX_PENJUALAN,
					bo.TGL_PENJUALAN,
					bo.JENIS_RAWAT,
					bo.STATUS AS STATUS_PENJUALAN,
					bo.TOTAL_APOL,
					d.NOMR,
					d.NO_SEP,
					p.NAMA AS PASIEN,
					p.JENISKELAMIN,
					cb.NAMA AS CARABAYAR,
					pl.NAMA AS UNIT_ASAL,
					ar.NOAPOTIK_APOL,
					ar.APOL_STATUS,
					ar.APOL_JNS_OBAT,
					ar.APOL_SENT_AT,
					ar.APOL_DELETED_AT,
					ar.UPDATED_AT
				"
				: "
					bo.ID AS ID_BILLING_OBAT,
					bo.NORESEP,
					bo.NOTRX_PENJUALAN,
					bo.TGL_PENJUALAN,
					bo.JENIS_RAWAT,
					bo.STATUS AS STATUS_PENJUALAN,
					bo.TOTAL_APOL,
					d.NOMR,
					d.NO_SEP,
					p.NAMA AS PASIEN,
					p.JENISKELAMIN,
					cb.NAMA AS CARABAYAR,
					pl.NAMA AS UNIT_ASAL,
					'' AS NOAPOTIK_APOL,
					'' AS APOL_STATUS,
					'' AS APOL_JNS_OBAT,
					'' AS APOL_SENT_AT,
					'' AS APOL_DELETED_AT,
					'' AS UPDATED_AT
				";

			$builder = $this->dbfarmasi->table('t_billing_obat bo')
				->select($apolSelect)
				->join('esirs_rshasta.t_pendaftaran d', 'd.IDXDAFTAR = bo.IDXDAFTAR AND d.IDXPASIEN = bo.IDXPASIEN', 'left')
				->join('esirs_rshasta.m_pasien p', 'p.ID = bo.IDXPASIEN', 'left')
				->join('esirs_rshasta.m_carabayar cb', 'cb.ID = d.IDCARABAYAR', 'left')
				->join('esirs_rshasta.m_poly pl', 'pl.ID = d.KDPOLY', 'left')
				->where('DATE(bo.TGL_PENJUALAN) >=', $tglMulai)
				->where('DATE(bo.TGL_PENJUALAN) <=', $tglAkhir)
				->where('bo.TOTAL_APOL >', 0)
				->where('bo.ISOBAT', '1')
				->whereIn('bo.STATUS', ['final', 'ambil'])
				->where('cb.JKN', '1');

			if ($hasApolTable) {
				$builder->join('bpjs_apol_resep ar', 'ar.ID_BILLING_OBAT = bo.ID', 'left');
			}

			$list = $builder->orderBy('bo.TGL_PENJUALAN', 'DESC')
				->get()
				->getResultArray();

			foreach ($list as &$row) {
				$row['JENIS_RAWAT_LABEL'] = $this->labelJenisRawatFarmasi($row['JENIS_RAWAT'] ?? '');
				$row['TOTAL_APOL_FORMAT'] = number_format((float) ($row['TOTAL_APOL'] ?? 0), 0, ',', '.');
			}
			unset($row);

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $list,
				'jumlahdata' => count($list),
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function daftarresep_simrs_detail_data()
	{
		try {
			$idBilling = (int) $this->request->getPost('id_billing_obat');
			if (empty($idBilling)) {
				throw new \Exception('ID billing obat tidak valid');
			}

			$list = $this->dbfarmasi->table('t_billing_obat_detail bod')
				->select("
					bod.ID,
					bod.KODE_OBAT,
					bod.JUMLAH,
					bod.JUMLAH_APOL,
					bod.HARGA,
					bod.TOTAL,
					bod.TOTAL_APOL,
					bod.KRONIS,
					bod.PERUNTUKAN_KRONIS,
					o.KODE_OBAT AS KODE_SIMRS,
					o.KODEBPJS_OBAT,
					o.BARANG_PROD AS NAMA_OBAT,
					so.SATUAN,
					COALESCE(dpho.HARGA, 0) AS HARGA_BPJS,
					(bod.JUMLAH_APOL * COALESCE(dpho.HARGA, 0)) AS TOTAL_BPJS
				")
				->join('f_obat o', 'o.ID = bod.KODE_OBAT', 'left')
				->join('f_satuan_obat so', 'so.ID = o.SATUAN', 'left')
				->join('bpjs_dpho dpho', 'dpho.KODE = o.KODEBPJS_OBAT', 'left')
				->where('bod.ID_BILLING_OBAT', $idBilling)
				->where('bod.TOTAL_APOL >', 0)
				->orderBy('o.BARANG_PROD', 'ASC')
				->get()
				->getResultArray();

			return $this->response->setJSON([
				'status' => 'success',
				'data' => $list,
				'jumlahdata' => count($list),
			]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function resep_kirim()
	{
		$dbTransStarted = false;
		try {
			$idBilling = (int) $this->request->getPost('id_billing_obat');
			$jenisObat = $this->request->getPost('jenis_obat');
			if (empty($idBilling)) {
				throw new \Exception('ID billing obat tidak valid');
			}

			$payload = $this->buildApolResepPayload($idBilling, $jenisObat);
			$result = $this->bridge->resepInsert($payload);
			$response = is_string($result['response']) ? json_decode($result['response'], true) : $result['response'];
			$responsePayload = $response['response'] ?? [];
			$noApotik = $responsePayload['noApotik'] ?? '';
			$status = $result['code'] == 200 ? 'success' : 'failed';
			$message = $status == 'success' ? 'Resep berhasil dikirim ke APOL' : (is_string($result['response']) ? $result['response'] : 'Gagal kirim resep APOL');

			$this->dbfarmasi->transBegin();
			$dbTransStarted = true;
			$this->saveApolResepLog($idBilling, 'insert', $payload, $result, $status, $message, $noApotik);
			$this->upsertApolResep($idBilling, [
				'NOAPOTIK_APOL' => $noApotik,
				'APOL_STATUS' => $status,
				'APOL_RESPONSE' => is_string($result['response']) ? $result['response'] : json_encode($result['response']),
				'APOL_SENT_AT' => date('Y-m-d H:i:s'),
				'APOL_REFASALSJP' => $payload['REFASALSJP'],
				'APOL_JNS_OBAT' => $payload['KDJNSOBAT'],
			]);
			if ($this->dbfarmasi->transStatus() === false) {
				$this->dbfarmasi->transRollback();
				$dbTransStarted = false;
				throw new \Exception('Gagal menyimpan log resep APOL');
			}
			$this->dbfarmasi->transCommit();
			$dbTransStarted = false;

			if ($status !== 'success') {
				throw new \Exception($message);
			}

			// Kirim data detail obat ke BPJS APOL
			$details = $this->dbfarmasi->table('t_billing_obat_detail bod')
				->select("
					bod.JUMLAH_APOL,
					bod.KRONIS,
					bod.PERUNTUKAN_KRONIS,
					bod.ISRACIK,
					bod.JUMLAH_RACIK,
					bod.BENTUK_RACIK,
					bod.RACIKKE,
					bod.KETERANGAN,
					o.KODEBPJS_OBAT,
					o.BARANG_PROD AS NAMA_OBAT,
					s.NAMA AS NAMA_SIGNA
				")
				->join('f_obat o', 'o.ID = bod.KODE_OBAT', 'left')
				->join('f_signa s', 's.ID = bod.IDSIGNA', 'left')
				->where('bod.ID_BILLING_OBAT', $idBilling)
				->where('bod.TOTAL_APOL >', 0)
				->get()
				->getResultArray();

			foreach ($details as $item) {
				$signaData = $this->parseSigna($item['NAMA_SIGNA'] ?? '');
				$signa1 = (float)$signaData['signa1'];
				$signa2 = (float)$signaData['signa2'];
				$jumlahApol = (float)$item['JUMLAH_APOL'];

				if (empty($item['ISRACIK']) || $item['ISRACIK'] == '0') {
					// --- Obat Non-Racikan ---
					if ($signa1 > 0 && $signa2 > 0) {
						$jho = ceil($jumlahApol / ($signa1 * $signa2));
					} else {
						$jho = 1;
					}

					$detailPayload = [
						'NOSJP'      => $noApotik,
						'NORESEP'    => $payload['NORESEP'],
						'KDOBT'      => $item['KODEBPJS_OBAT'],
						'NMOBAT'     => !empty($item['NAMA_OBAT']) ? $item['NAMA_OBAT'] : '',
						'SIGNA1OBT'  => (int)$signa1,
						'SIGNA2OBT'  => (float)$signa2,
						'JMLOBT'     => (float)$jumlahApol,
						'JHO'        => (int)$jho,
						'CatKhsObt'  => !empty($item['KETERANGAN']) ? $item['KETERANGAN'] : '',
					];

					$detailRes = $this->bridge->nonracikInsert($detailPayload);

					$this->dbfarmasi->transBegin();
					$dbTransStarted = true;
					$this->saveApolResepLog($idBilling, 'detail_nonracik_insert', $detailPayload, $detailRes, $detailRes['code'] == 200 ? 'success' : 'failed', $detailRes['code'] == 200 ? 'Sukses' : (is_string($detailRes['response']) ? $detailRes['response'] : 'Gagal'), $noApotik);
					if ($this->dbfarmasi->transStatus() === false) {
						$this->dbfarmasi->transRollback();
						$dbTransStarted = false;
						throw new \Exception('Gagal menyimpan log detail non-racik APOL');
					}
					$this->dbfarmasi->transCommit();
					$dbTransStarted = false;

					if ($detailRes['code'] != 200) {
						$err = is_string($detailRes['response']) ? $detailRes['response'] : 'Gagal insert detail obat non-racik';
						throw new \Exception("Gagal mengirim detail non-racik ({$item['KODEBPJS_OBAT']}): " . $err);
					}
				} else {
					// --- Obat Racikan ---
					$permintaan = (float)($item['JUMLAH_RACIK'] ?: 1);
					if ($signa1 > 0 && $signa2 > 0) {
						$jho = ceil($permintaan / ($signa1 * $signa2));
					} else {
						$jho = 1;
					}

					$detailPayload = [
						'NOSJP'      => $noApotik,
						'NORESEP'    => $payload['NORESEP'],
						'JNSROBT'    => 'R.' . sprintf('%02d', $item['RACIKKE'] ?: 1),
						'KDOBT'      => $item['KODEBPJS_OBAT'],
						'NMOBAT'     => !empty($item['NAMA_OBAT']) ? $item['NAMA_OBAT'] : '',
						'SIGNA1OBT'  => (int)$signa1,
						'SIGNA2OBT'  => (float)$signa2,
						'PERMINTAAN' => (float)$permintaan,
						'JMLOBT'     => (float)$jumlahApol,
						'JHO'        => (int)$jho,
						'CatKhsObt'  => !empty($item['BENTUK_RACIK']) ? $item['BENTUK_RACIK'] : 'RACIKAN ' . $item['RACIKKE'],
					];

					$detailRes = $this->bridge->racikInsert($detailPayload);

					$this->dbfarmasi->transBegin();
					$dbTransStarted = true;
					$this->saveApolResepLog($idBilling, 'detail_racik_insert', $detailPayload, $detailRes, $detailRes['code'] == 200 ? 'success' : 'failed', $detailRes['code'] == 200 ? 'Sukses' : (is_string($detailRes['response']) ? $detailRes['response'] : 'Gagal'), $noApotik);
					if ($this->dbfarmasi->transStatus() === false) {
						$this->dbfarmasi->transRollback();
						$dbTransStarted = false;
						throw new \Exception('Gagal menyimpan log detail racik APOL');
					}
					$this->dbfarmasi->transCommit();
					$dbTransStarted = false;

					if ($detailRes['code'] != 200) {
						$err = is_string($detailRes['response']) ? $detailRes['response'] : 'Gagal insert detail obat racik';
						throw new \Exception("Gagal mengirim detail racikan ({$item['KODEBPJS_OBAT']}): " . $err);
					}
				}
			}

			return $this->response->setJSON([
				'status' => 'success',
				'message' => $message,
				'no_apotik' => $noApotik,
				'response' => $responsePayload
			]);
		} catch (\Exception $e) {
			if ($dbTransStarted) {
				$this->dbfarmasi->transRollback();
			}
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	private function parseSigna(string $signaText): array
	{
		$signa1 = 1;
		$signa2 = 1;

		$text = strtoupper(trim(preg_replace('/\s+/', ' ', $signaText)));

		if (preg_match('/(\d+)\s*X\s*(?:SEHARI|SE HARI)\s*([0-9\.\/]+)/i', $text, $matches)) {
			$signa1 = (int)$matches[1];
			$signa2 = $matches[2];
			if (strpos($signa2, '/') !== false) {
				$parts = explode('/', $signa2);
				if (count($parts) == 2 && $parts[1] != 0) {
					$signa2 = (float)$parts[0] / (float)$parts[1];
				}
			}
		} else if (preg_match('/(\d+)\s*X\s*(?:SEHARI|SE HARI)/i', $text, $matches)) {
			$signa1 = (int)$matches[1];
			$signa2 = 1;
		}

		return [
			'signa1' => (string)$signa1,
			'signa2' => (string)$signa2
		];
	}

	public function resep_hapus()
	{
		$dbTransStarted = false;
		try {
			$idBilling = (int) $this->request->getPost('id_billing_obat');
			if (empty($idBilling)) {
				throw new \Exception('ID billing obat tidak valid');
			}

			$billing = $this->dbfarmasi->table('t_billing_obat')->where('ID', $idBilling)->get()->getRowArray();
			if (empty($billing)) {
				throw new \Exception('Data billing obat tidak ditemukan');
			}

			$apolResep = $this->getApolResep($idBilling);
			$lastLog = $this->dbfarmasi->table('bpjs_apol_resep_log')
				->where('ID_BILLING_OBAT', $idBilling)
				->where('ACTION', 'insert')
				->where('STATUS', 'success')
				->orderBy('ID', 'DESC')
				->get()
				->getRowArray();

			$lastPayload = $lastLog ? json_decode($lastLog['PAYLOAD'], true) : [];
			$noApotik = $apolResep['NOAPOTIK_APOL'] ?? ($lastLog['NO_APOTIK'] ?? '');
			$refAsalSjp = $apolResep['APOL_REFASALSJP'] ?? ($lastPayload['REFASALSJP'] ?? '');
			// Harus nomor 5 digit yang dulu dikirim, bukan NORESEP billing.
			$noResep = trim((string) ($apolResep['NORESEP_APOL'] ?? ($lastPayload['NORESEP'] ?? '')));
			if (empty($noApotik) || empty($refAsalSjp) || $noResep === '') {
				throw new \Exception('Data No Apotik, No SEP, atau No Resep APOL belum lengkap');
			}

			$payload = [
				'nosjp' => $noApotik,
				'refasalsjp' => $refAsalSjp,
				'noresep' => $noResep,
			];
			$result = $this->bridge->resepHapus($payload);
			$status = $result['code'] == 200 ? 'success' : 'failed';
			$message = $status == 'success' ? 'Resep APOL berhasil dihapus' : (is_string($result['response']) ? $result['response'] : 'Gagal hapus resep APOL');

			$this->dbfarmasi->transBegin();
			$dbTransStarted = true;
			$this->saveApolResepLog($idBilling, 'delete', $payload, $result, $status, $message, $noApotik);
			$this->upsertApolResep($idBilling, [
				'APOL_STATUS' => $status == 'success' ? 'deleted' : 'delete_failed',
				'APOL_RESPONSE' => is_string($result['response']) ? $result['response'] : json_encode($result['response']),
				'APOL_DELETED_AT' => date('Y-m-d H:i:s'),
			]);
			if ($this->dbfarmasi->transStatus() === false) {
				$this->dbfarmasi->transRollback();
				$dbTransStarted = false;
				throw new \Exception('Gagal menyimpan log hapus resep APOL');
			}
			$this->dbfarmasi->transCommit();
			$dbTransStarted = false;

			if ($status !== 'success') {
				throw new \Exception($message);
			}

			return $this->response->setJSON([
				'status' => 'success',
				'message' => $message
			]);
		} catch (\Exception $e) {
			if ($dbTransStarted) {
				$this->dbfarmasi->transRollback();
			}
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	private function buildApolResepPayload(int $idBilling, $jenisObat = null): array
	{
		$billing = $this->dbfarmasi->table('t_billing_obat')->where('ID', $idBilling)->get()->getRowArray();
		if (empty($billing)) {
			throw new \Exception('Data billing obat tidak ditemukan');
		}
		if (empty($billing['NORESEP'])) {
			throw new \Exception('Nomor resep belum tersedia');
		}

		$daftar = $this->db->table('t_pendaftaran d')
			->select('d.NO_SEP, d.KDPOLY')
			->where('d.IDXDAFTAR', $billing['IDXDAFTAR'])
			->where('d.IDXPASIEN', $billing['IDXPASIEN'])
			->get()
			->getRowArray();

		if (empty($daftar['NO_SEP'])) {
			throw new \Exception('No SEP pasien belum tersedia');
		}

		$jenisObat = in_array((int) $jenisObat, [1, 2, 3], true) ? (int) $jenisObat : $this->inferApolJenisObat($idBilling);
		$tglResep = $billing['TGL_PENJUALAN'] ?? date('Y-m-d H:i:s');
		$jenisRawat = (string) ($billing['JENIS_RAWAT'] ?? '');
		$poliRsp = $jenisRawat === '3' ? 'IPD' : ($daftar['KDPOLY'] ?? 'RJTL');

		return [
			'TGLSJP' => date('Y-m-d H:i:s'),
			'REFASALSJP' => $daftar['NO_SEP'],
			'POLIRSP' => $poliRsp,
			'KDJNSOBAT' => (string) $jenisObat,
			'NORESEP' => $this->resolveNoResepApol($idBilling),
			'IDUSERSJP' => $this->idUserApol(),
			'TGLRSP' => date('Y-m-d H:i:s', strtotime($tglResep)),
			'TGLPELRSP' => date('Y-m-d H:i:s', strtotime($tglResep)),
			'KdDokter' => (string) ($billing['KODE_DOKTER'] ?? '0'),
			'iterasi' => empty($billing['ITERASI']) || $billing['ITERASI'] == '0' ? '0' : '1',
		];
	}

	// IDUSERSJP wajib minimal 5 karakter, ID user SIMRS terlalu pendek.
	private function idUserApol(): string
	{
		$idp = trim((string) session()->get('idp'));
		return 'USR-' . str_pad($idp === '' ? '0' : $idp, 3, '0', STR_PAD_LEFT);
	}

	// NORESEP APOL wajib tepat 5 digit, jadi digenerate sendiri dan disimpan per billing.
	private function resolveNoResepApol(int $idBilling): string
	{
		$tersimpan = trim((string) ($this->getApolResep($idBilling)['NORESEP_APOL'] ?? ''));
		if ($tersimpan !== '') return $tersimpan;

		$tabel = $this->dbfarmasi->table('bpjs_apol_resep');
		for ($i = 0; $i < 20; $i++) {
			$kode = strtoupper(str_pad(base_convert((string) random_int(0, 60466175), 10, 36), 5, '0', STR_PAD_LEFT));
			if ($tabel->where('NORESEP_APOL', $kode)->countAllResults() === 0) {
				$this->upsertApolResep($idBilling, ['NORESEP_APOL' => $kode]);
				return $kode;
			}
		}
		throw new \Exception('Gagal generate nomor resep APOL yang unik');
	}

	private function inferApolJenisObat(int $idBilling): int
	{
		$details = $this->dbfarmasi->table('t_billing_obat_detail bod')
			->select('bod.KRONIS, bod.PERUNTUKAN_KRONIS, bod.JUMLAH_APOL, o.NAMA_OBAT, o.BARANG_PROD, o.KODEBPJS_OBAT, dpho.PRB, dpho.KRONIS AS DPHO_KRONIS, dpho.KEMOTERAPI')
			->join('f_obat o', 'o.ID = bod.KODE_OBAT', 'left')
			->join('bpjs_dpho dpho', 'dpho.KODE = o.KODEBPJS_OBAT', 'left', false)
			->where('bod.ID_BILLING_OBAT', $idBilling)
			->where('bod.JUMLAH_APOL >', 0)
			->get()
			->getResultArray();

		if (empty($details)) {
			throw new \Exception('Tidak ada obat dengan jumlah APOL');
		}

		$obatTanpaKodeBpjs = [];
		foreach ($details as $detail) {
			if (trim((string) ($detail['KODEBPJS_OBAT'] ?? '')) === '') {
				$namaObat = trim((string) ($detail['BARANG_PROD'] ?? '')) ?: trim((string) ($detail['NAMA_OBAT'] ?? ''));
				$obatTanpaKodeBpjs[] = $namaObat ?: 'Obat ID tidak terbaca';
			}
		}
		if (!empty($obatTanpaKodeBpjs)) {
			throw new \Exception('Obat belum mempunyai kode BPJS: ' . implode(', ', array_unique($obatTanpaKodeBpjs)));
		}

		foreach ($details as $detail) {
			if ((int) ($detail['KEMOTERAPI'] ?? 0) === 1) {
				return 3;
			}
		}
		foreach ($details as $detail) {
			if ((int) ($detail['PRB'] ?? 0) === 1 || (int) ($detail['PERUNTUKAN_KRONIS'] ?? 0) === 1) {
				return 1;
			}
		}
		foreach ($details as $detail) {
			if ((int) ($detail['DPHO_KRONIS'] ?? 0) === 1 || (int) ($detail['KRONIS'] ?? 0) === 1 || (float) ($detail['JUMLAH_APOL'] ?? 0) > 0) {
				return 2;
			}
		}

		throw new \Exception('Jenis obat APOL tidak dapat ditentukan');
	}

	private function validateApolDateRange(string $tglMulai, string $tglAkhir)
	{
		if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglMulai) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglAkhir)) {
			throw new \Exception('Format tanggal tidak valid');
		}
		if (strtotime($tglMulai) > strtotime($tglAkhir)) {
			throw new \Exception('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
		}
	}

	private function normalizeApolResepList($resep): array
	{
		if (empty($resep) || !is_array($resep)) {
			return [];
		}
		if (isset($resep['list']) && is_array($resep['list'])) {
			return array_values($resep['list']);
		}
		if (isset($resep['NORESEP']) || isset($resep['NOAPOTIK'])) {
			return [$resep];
		}
		return array_values($resep);
	}

	private function labelJenisRawatFarmasi($jenisRawat): string
	{
		$labels = [
			'3' => 'Rawat Jalan',
			'4' => 'Rawat Inap',
		];
		return $labels[(string) $jenisRawat] ?? (string) $jenisRawat;
	}

	private function parseBridgeResponse(array $result, string $defaultMessage): array
	{
		if ($result['code'] != 200) {
			$message = is_string($result['response']) ? $result['response'] : $defaultMessage;
			throw new \Exception($message);
		}

		$response = json_decode($result['response'], true);
		if (json_last_error() !== JSON_ERROR_NONE) {
			throw new \Exception('Response BPJS APOL tidak valid');
		}

		return $response['response'] ?? $response;
	}

	private function normalizeBridgeList($list): array
	{
		if (empty($list) || !is_array($list)) {
			return [];
		}
		if (array_keys($list) !== range(0, count($list) - 1)) {
			return [$list];
		}
		return array_values($list);
	}

	private function saveApolResepLog(int $idBilling, string $action, array $payload, array $result, string $status, string $message, string $noApotik = '')
	{
		$this->dbfarmasi->table('bpjs_apol_resep_log')->insert([
			'ID_BILLING_OBAT' => $idBilling,
			'ACTION' => $action,
			'PAYLOAD' => json_encode($payload),
			'RESPONSE' => is_string($result['response']) ? $result['response'] : json_encode($result['response']),
			'CODE' => $result['code'] ?? null,
			'HTTP_CODE' => $result['httpCode'] ?? null,
			'STATUS' => $status,
			'MESSAGE' => $message,
			'NO_APOTIK' => $noApotik,
			'CREATED_BY' => session()->get('idp'),
			'CREATED_AT' => date('Y-m-d H:i:s'),
		]);
	}

	private function getApolResep(int $idBilling): array
	{
		if (!$this->dbfarmasi->tableExists('bpjs_apol_resep')) {
			return [];
		}

		return $this->dbfarmasi->table('bpjs_apol_resep')
			->where('ID_BILLING_OBAT', $idBilling)
			->get()
			->getRowArray() ?? [];
	}

	private function upsertApolResep(int $idBilling, array $data)
	{
		if (!$this->dbfarmasi->tableExists('bpjs_apol_resep')) {
			throw new \Exception('Tabel bpjs_apol_resep belum tersedia');
		}

		$fields = $this->dbfarmasi->getFieldNames('bpjs_apol_resep');
		$update = [];
		foreach ($data as $field => $value) {
			if (in_array($field, $fields, true)) {
				$update[$field] = $value;
			}
		}
		if (empty($update)) {
			return;
		}

		if (in_array('UPDATED_AT', $fields, true)) {
			$update['UPDATED_AT'] = date('Y-m-d H:i:s');
		}

		$exists = $this->dbfarmasi->table('bpjs_apol_resep')
			->where('ID_BILLING_OBAT', $idBilling)
			->countAllResults();

		if ($exists > 0) {
			$this->dbfarmasi->table('bpjs_apol_resep')
				->where('ID_BILLING_OBAT', $idBilling)
				->update($update);
			return;
		}

		$insert = $update;
		$insert['ID_BILLING_OBAT'] = $idBilling;
		if (in_array('CREATED_BY', $fields, true)) {
			$insert['CREATED_BY'] = session()->get('idp');
		}
		if (in_array('CREATED_AT', $fields, true)) {
			$insert['CREATED_AT'] = date('Y-m-d H:i:s');
		}
		$this->dbfarmasi->table('bpjs_apol_resep')->insert($insert);
	}
}
