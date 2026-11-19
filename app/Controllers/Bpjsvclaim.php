<?php
/* controller for Gizi by irfani@gmail.com on 12 April 2023*/

namespace App\Controllers;

use App\Libraries\Lbpjs_vclaim;
use App\Libraries\Lbridgeantrean;
use App\Libraries\Lbridgevclaim;


class Bpjsvclaim extends SimrsController
{
	protected $db, $bridge, $request, $vfolder, $response, $lib;
	public function __construct()
	{
		$this->db = db_connect();
		$this->vfolder = 'bpjsvclaim/';
		$this->bridge = new Lbridgevclaim();
		$this->lib = new Lbpjs_vclaim();
		$this->request = \Config\Services::request();
	}

	public function index()
	{
		return redirect()->to('/bpjsvclaim/buatsep');
	}

	// Buat SEP
	public function buatsep()
	{
		$menuid = 387;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'SEP (Surat Eligibilitas Peserta)';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['js_global'] = $this->lib->js_hitung_umur();

		return view($this->vfolder . '/buatsep_view', $data);
	}

	public function get_peserta()
	{
		try {
			$no = trim($this->request->getPost('no'));
			$jenis = trim($this->request->getPost('jenis'));
			$tgl = trim($this->request->getPost('tgl') ?? date('Y-m-d'));
			$peserta = $this->peserta($no, $jenis, $tgl);
			if ($peserta['status'] == false) {
				throw new \Exception($peserta['message']);
			}
			return $this->response->setJSON(['status' => true, 'message' => $peserta['message'], 'data' => $peserta['data']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function get_rujukanByPeserta()
	{
		try {
			$no = trim($this->request->getPost('no'));
			$jenis = trim($this->request->getPost('jenis'));
			$tgl = trim($this->request->getPost('tgl') ?? date('Y-m-d'));
			$peserta = $this->peserta($no, $jenis, $tgl);
			if ($peserta['status'] == false) {
				throw new \Exception($peserta['message']);
			}
			$data = $peserta['data'];

			if ($jenis == '1') {
				$no = $data['peserta']['noKartu'];
			}
			$bridge = new Lbridgevclaim();
			$statusRujukan = 1;
			$response = $bridge->rujukanByNoKartuRS($no);
			if ($response['code'] != 200) {
				$response = $bridge->rujukanByNoKartu($no);
				if ($response['code'] != 200) $statusRujukan = 0;
			}
			$rujukan = json_decode($response['response'], true);


			$data['rujukan'] = $rujukan;
			$message = $statusRujukan == 1 ? 'Rujukan berhasil diambil' : 'Tidak ada rujukan';
			return $this->response->setJSON(['status' => true, 'message' => $message, 'data' => $data]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function get_rujukanByRujukan()
	{
		try {
			$no = trim($this->request->getPost('no'));
			$asal = trim($this->request->getPost('asal'));
			$response = ($asal == 1) ? $this->bridge->rujukanByRujukan($no) : $this->bridge->rujukanByRujukanRS($no);
			$data = json_decode($response['response'], true);
			if ($response['code'] != 200) {
				throw new \Exception($response['response'] ?? 'Rujukan tidak ditemukan');
			}
			return $this->response->setJSON(['status' => true, 'message' => 'Rujukan berhasil diambil', 'data' => $data]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function get_sepBySep()
	{
		$no = trim((string) ($this->request->getPost('no') ?? ''));
		if ($no === '') {
			return $this->response->setStatusCode(400)->setJSON([
				'status' => false,
				'error' => 'Nomor SEP wajib diisi',
			]);
		}

		try {
			$sep = $this->sepBySep($no);
			if (empty($sep['status'])) {
				throw new \Exception($sep['message']);
			}

			$data = $sep['data'];
			$poli = [];
			$diagnosa = [];

			if (!empty($data['poli'])) {
				$poli = $this->db->table('m_poly')
					->like('NAMA', $data['poli'])
					->get(1)
					->getRowArray() ?? [];
			}

			if (!empty($data['diagnosa'])) {
				$diagnosa = $this->db->table('icd10')
					->like('JENIS_PENYAKIT', $data['diagnosa'])
					->get(1)
					->getRowArray() ?? [];
			}

			$data['kodePoli'] = $poli['KODE_BPJS'] ?? '';
			$data['kodeDiagnosa'] = $diagnosa['KODE'] ?? '';

			$noSurat = trim((string) ($data['kontrol']['noSurat'] ?? ''));
			if ($noSurat !== '') {
				$kontrol = $this->kontrolByKontrol($noSurat);
				if (!empty($kontrol['status']) && !empty($kontrol['data'])) {
					$data['kontrolEks'] = $kontrol['data'];
				}
			}

			return $this->response->setJSON(['status' => true, 'message' => 'SEP berhasil diambil', 'data' => $data]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON([
				'status' => false,
				'error' => $e->getMessage(),
			]);
		}
	}

	private function sepBySep(string $no)
	{
		try {
			$response = $this->bridge->sepBySep($no);
			if (($response['code'] ?? 0) != 200) {
				throw new \Exception($response['response'] ?? 'SEP tidak ditemukan');
			}

			$data = json_decode($response['response'] ?? '', true);
			if (!is_array($data)) {
				throw new \Exception('Respons data SEP tidak valid');
			}

			$noKartu = trim((string) ($data['peserta']['noKartu'] ?? ''));
			$tglSep = trim((string) ($data['tglSep'] ?? date('Y-m-d')));
			if ($noKartu !== '') {
				$responsePeserta = $this->bridge->pesertaByNoKartu($noKartu, $tglSep);
				if (($responsePeserta['code'] ?? 0) == 200) {
					$peserta = json_decode($responsePeserta['response'] ?? '', true);
					if (is_array($peserta) && isset($peserta['peserta'])) {
						$data['pesertaEks'] = $peserta['peserta'];
					}
				}
			}

			$data['rujukanEks'] = [];
			$noRujukan = trim((string) ($data['noRujukan'] ?? ''));
			if ($noRujukan !== '') {
				$responseRujukan = $this->bridge->rujukanByRujukan($noRujukan);
				if (($responseRujukan['code'] ?? 0) != 200) {
					$responseRujukan = $this->bridge->rujukanByRujukanRS($noRujukan);
				}

				if (($responseRujukan['code'] ?? 0) == 200) {
					$rujukan = json_decode($responseRujukan['response'] ?? '', true);
					if (is_array($rujukan)) {
						$data['rujukanEks'] = $rujukan;
					}
				}
			}

			return ['status' => true, 'message' => 'SEP Berhasil diambil', 'data' => $data];
		} catch (\Exception $e) {
			return ['status' => false, 'message' => $e->getMessage()];
		}
	}

	private function peserta(string $no, int $jenis, string $tgl)
	{
		try {
			if ($jenis == '1') {
				$response = $this->bridge->pesertaByNIK($no, $tgl);
				$data = json_decode($response['response'], true);
				if ($response['code'] != 200) {
					throw new \Exception($response['response'] ?? 'NIK tidak ditemukan');
				}
				$no = $data['peserta']['noKartu'];
			} else {
				$bridge = new Lbridgevclaim();
				$response = $bridge->pesertaByNoKartu($no, $tgl);
				$data = json_decode($response['response'], true);
				if ($response['code'] != 200) {
					throw new \Exception($response['response'] ?? 'Nomor kartu tidak ditemukan');
				}
			}
			return ['status' => true, 'message' => 'Peserta Berhasil diambil', 'data' => $data];
		} catch (\Exception $e) {
			return ['status' => false, 'message' => $e->getMessage()];
		}
	}

	public function get_search()
	{
		$search = $this->request->getPost('search');
		$kode = $this->request->getPost('kode');
		$tgl = $this->request->getPost('tgl') ?? date('Y-m-d');
		$status = $this->request->getPost('status') ?? 'bridge';
		$run = false;
		if ($status == 'bridge') {
			$list = $this->list_referensi($search, $kode, $tgl);
			$response = $list['data'];
			if ($response['code'] == 200) {
				$dataArr = json_decode($response['response'], true);
				$run = true;
				$dataArray = $dataArr[$list['group']];
			}
		}
		if ($run) {
			$data = '';
			$no = 0;
			foreach ($dataArray as $value) {
				$data .= '<tr onClick="setSearch(\'' . $value['kode'] . '\', \'' . $value['nama'] . '\')" style="cursor: pointer;">
					<td>' . ++$no . '</td>
					<td>' . $value['kode'] . '</td>
					<td>' . $value['nama'] . '</td>
				</tr>';
			}
			$response['response'] = $data;
		}
		return $this->response->setJSON($response);
	}

	public function autocomplete_search()
	{
		try {
			$search  = trim($this->request->getVar('search'));
			$kode  = trim($this->request->getVar('kode'));
			$tgl  = trim($this->request->getVar('tgl') ?? date('Y-m-d'));
			$pelayanan  = trim($this->request->getVar('pelayanan') ?? 1);
			$poli  = trim($this->request->getVar('poli') ?? '');
			$kodeNew = ($search == 'dpjp' && $pelayanan == 2) ? $poli : $kode;
			if ($search == 'dpjp' && $pelayanan == 2 && $poli == '') throw new \Exception('Poli harus diisi');
			$data = [];
			$list = $this->list_referensi($search, $kodeNew, $tgl, $pelayanan);
			$response = $list['data'];
			if ($response['code'] != 200) {
				throw new \Exception($response['response']);
			}
			$dataArr = json_decode($response['response'], true);
			$dataArray = $dataArr[$list['group']];
			foreach ($dataArray as $item) {
				$match = stripos($item['nama'], $kode) !== false;
				if ($search === 'dpjp' && !$match) {
					continue;
				}
				$data[] = [
					'label'     => $item['nama'],
					'value'     => $item['kode']
				];
			}
			if (empty($data)) throw new \Exception('Data tidak ada');
			return $this->response->setJSON(['status' => true, 'message' => 'Data berhasil diambil', 'data' => $data]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function save_sep()
	{
		try {
			$params = $this->request->getPost();
			$response = $this->lib->save_sep(
				trim($params['txtno_peserta'] ?? ''),
				trim($params['txttgl_sep'] ?? date('Y-m-d')),
				trim($params['selpelayanan'] ?? ''),
				trim($params['txtkode_hak_kls'] ?? ''),
				trim($params['chknaik_kelas'] ?? '0'),
				trim($params['selkelas'] ?? ''),
				trim($params['chkcara_bayar'] ?? ''),
				trim($params['txtpenanggung_jawab'] ?? ''),
				trim($params['txtmr'] ?? ''),
				trim($params['selasal_rujukan'] ?? ''),
				trim($params['txttgl_rujukan'] ?? ''),
				trim($params['txtno_rujukan'] ?? ''),
				trim($params['txtkode_ppk_rujukan'] ?? ''),
				trim($params['txtcatatan'] ?? ''),
				trim($params['txtkode_diagnosa'] ?? ''),
				trim($params['txtkode_poli'] ?? ''),
				trim($params['seleksekutif'] ?? '0'),
				trim($params['chkcob'] ?? '0'),
				trim($params['selkatarak'] ?? '0'),
				trim($params['sellakalantas'] == '' ? '0' : $params['sellakalantas']),
				trim($params['txtno_lp'] ?? ''),
				trim($params['txttgl_laka'] ?? ''),
				trim($params['txtket_laka'] ?? ''),
				trim($params['selsuplesi'] == '' ? '0' : $params['selsuplesi']),
				trim($params['txtno_suplesi'] ?? ''),
				trim($params['selprovinsi'] ?? ''),
				trim($params['selkota'] ?? ''),
				trim($params['selkecamatan'] ?? ''),
				trim($params['selkunjungan'] == '' ? '0' : $params['selkunjungan']),
				trim($params['selprocedure'] ?? ''),
				'',
				trim($params['selasesmen'] ?? ''),
				trim($params['txtno_kontrol'] ?? ''),
				trim($params['txtkode_dpjp_kontrol'] ?? ''),
				trim($params['txtkode_dpjp_kunjungan'] ?? ''),
				trim($params['txttelp'] ?? ''),
				trim($params['txtumur'] ?? '')
			);
			if ($response['status'] == false) throw new \Exception($response['message']);
			$sep = $response['data']['sep']['noSep'];
			$message = $response['message'];
			// update ke sep ke pendaftaran
			$pendaftaran = $this->db->table('t_pendaftaran')->where('NOKARTU', trim($params['txtno_peserta'] ?? ''))->where('TGLREG', trim($params['txttgl_sep'] ?? ''));
			if ($pendaftaran->countAllResults(false) > 0) {
				$update = $pendaftaran->update(['NO_SEP' => $sep]);
				if ($update == false) $message .= ". Update sep di pendaftaran gagal";
				else $message .= ". Update sep di pendaftaran berhasil";
			}
			return $this->response->setJSON(['status' => true, 'message' => $message, 'data' => $sep]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function update_sep()
	{
		try {
			$params = $this->request->getPost();
			$response = $this->lib->update_sep(
				trim($params['txtno_sep'] ?? ''),
				trim($params['selpelayanan'] ?? ''),
				trim($params['txtkode_hak_kls'] ?? ''),
				trim($params['chknaik_kelas'] ?? ''),
				trim($params['selkelas'] ?? ''),
				trim($params['chkcara_bayar'] ?? ''),
				trim($params['txtpenanggung_jawab'] ?? ''),
				trim($params['txtmr'] ?? ''),
				trim($params['txtcatatan'] ?? ''),
				trim($params['txtkode_diagnosa'] ?? ''),
				trim($params['txtkode_poli'] ?? ''),
				trim($params['seleksekutif'] ?? ''),
				trim($params['chkcob'] ?? ''),
				trim($params['selkatarak'] ?? ''),
				trim($params['sellakalantas'] ?? ''),
				trim($params['txttgl_laka'] ?? ''),
				trim($params['txtket_laka'] ?? ''),
				trim($params['selsuplesi'] ?? ''),
				trim($params['txtno_suplesi'] ?? ''),
				trim($params['selprovinsi'] ?? ''),
				trim($params['selkota'] ?? ''),
				trim($params['selkecamatan'] ?? ''),
				trim($params['txtkode_dpjp_kunjungan'] ?? ''),
				trim($params['txttelp'] ?? '')
			);
			if ($response['status'] == false) throw new \Exception($response['message']);
			return $this->response->setJSON(['status' => true, 'message' => $response['message'], 'data' => $response['data']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function delete_sep()
	{
		try {
			$response = $this->lib->delete_sep(trim($this->request->getPost('noSep') ?? null));
			if ($response['status'] == false) throw new \Exception($response['message']);
			return $this->response->setJSON(['status' => true, 'message' => $response['message'], 'data' => $response['data']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function histori_sep()
	{
		try {
			$no = trim($this->request->getPost('no'));
			$tglMulai = date("Y-m-d", strtotime("-90 days"));
			$tglSampai = date("Y-m-d");
			$response = $this->bridge->historyMonitoring($no, $tglMulai, $tglSampai);
			$dataArr = json_decode($response['response'], true);
			if ($response['code'] != 200) {
				throw new \Exception($response['response'] ?? 'History gagal diambil');
			}
			$no = 0;
			$data = '<table id="tb-histori" class="table table-bordered table-striped table-hover" style="width: 100%;">
				<thead class="bg-gradient-lightblue">
					<tr>
						<th>No.</th>
						<th style="width:7%;">Action</th>
						<th>No.SEP</th>
						<th>Tgl. SEP</th>
						<th>Jenis</th>
						<th>No. Kartu</th>
						<th>Nama Peserta</th>
						<th>No.Rujukan</th>
						<th>PPK Pelayanan</th>
						<th>Poli</th>
						<th>Diagnosa</th>
						<th>Kelas</th>
						<th>Tgl. Pulang</th>
					</tr>
				</thead>
				<tbody>';
			foreach ($dataArr['histori'] as $value) {
				$action = '<button type="button" class="btn btn-xs btn-primary" onclick="detailSep(\'' . $value['noSep'] . '\');"><i class="fa fa-eye" title="Detail SEP"></i></button>
					<button type="button" class="btn btn-xs btn-danger" onclick="deleteSep(\'' . $value['noSep'] . '\');"><i class="fa fa-trash" title="Delete SEP"></i></button>
					<button type="button" class="btn btn-xs btn-secondary" onclick="popUp(\'' . base_url() . 'bpjsvclaim/print_sep?sep=' . $value['noSep'] . '\');"><i class="fa fa-print" title="Print SEP"></i></button>';
				$data .= '<tr>
					<td><span>' . ++$no . '</span></td>
					<td>' . $action . '</td>
					<td>' . $value['noSep'] . '</td>
					<td>' . $value['tglSep'] . '</td>
					<td>' . ($value['jnsPelayanan'] == '2' ? 'Rawat Jalan' : 'Rawat Inap') . '</td>
					<td>' . $value['noKartu'] . '</td>
					<td>' . $value['namaPeserta'] . '</td>
					<td>' . $value['noRujukan'] . '</td>
					<td>' . $value['ppkPelayanan'] . '</td>
					<td>' . $value['poli'] . '</td>
					<td>' . $value['diagnosa'] . '</td>
					<td>' . $value['kelasRawat'] . '</td>
					<td>' . $value['tglPlgSep'] . '</td>
				</tr>';
			}
			$data .= '</tbody></table>';

			return $this->response->setJSON(['status' => true, 'message' => 'History berhasil diambil', 'data' => $data]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function print_sep()
	{
		$sep = trim($this->request->getGet('sep'));
		$data = $this->sepBySep($sep);
		return view($this->vfolder . 'print/sep', $data);
	}

	public function get_rujukanMulti()
	{
		try {
			$no = trim($this->request->getPost('no') ?? '');
			$tgl = trim($this->request->getPost('tgl') ?? date('Y-m-d'));
			$asal = trim($this->request->getPost('asal') ?? 1);
			$jenis = trim($this->request->getPost('jenis') ?? 1);
			$rujukan = $this->rujukanMulti($no, $jenis, $tgl, $asal);
			if ($rujukan['status'] == false) throw new \Exception($rujukan['message']);
			$data = $rujukan['data'];
			$table = $this->tbl_listrujukan($data['rujukan'], $asal);
			return $this->response->setJSON(['status' => true, 'message' => 'Rujukan berhasil diambil', 'data' => $data, 'table' => $table]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	private function rujukanMulti($no, $jenis, $tgl, $asal)
	{
		try {
			if ($jenis == 1) {
				$response = $this->bridge->pesertaByNIK($no, $tgl);
				$no = json_decode($response['response'], true)['peserta']['noKartu'] ?? '';
				if ($response['code'] != 200) {
					throw new \Exception('NIK tidak ditemukan');
				}
			}
			$bridge = new Lbridgevclaim();
			$response = ($asal == 1) ? $bridge->rujukanByNoKartu($no) : $bridge->rujukanByNoKartuMultiRS($no);
			$rujukan = json_decode($response['response'], true);
			if ($response['code'] != 200) {
				throw new \Exception($response['response'] ?? 'Rujukan tidak ditemukan');
			}
			if ($rujukan['asalFaskes'] != $asal) {
				throw new \Exception('Rujukan dengan faskes yang dipilih tidak ditemukan');
			}
			return [
				'status' => true,
				'message' => 'Rujukan berhasil diambil',
				'data' => $rujukan
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}

	public function listrujukan()
	{
		$data['data'] = '';
		$no = trim($this->request->getGet('no') ?? '');
		$tgl = trim($this->request->getGet('tgl') ?? date('Y-m-d'));
		$asal = trim($this->request->getGet('asal') ?? 1);
		$jenis = trim($this->request->getGet('jenis') ?? 1);
		if ($no != '') {
			$rujukan = $this->rujukanMulti($no, $jenis, $tgl, $asal);
			if ($rujukan['status'] == true) {
				$data['data'] = $this->tbl_listrujukan($rujukan['data']['rujukan'], $asal);
			}
		}
		return view($this->vfolder . '/list_rujukan_view', $data);
	}

	private function tbl_listrujukan($data, $asal)
	{
		$output = '';
		$no = 0;
		if (isset($data['noKunjungan'])) {
			$data = [$data];
		}
		foreach ($data as $value) {
			$output .= '<tr>
				<td>' . ++$no . '</td>
				<td>
					<button class="btn btn-sm btn-default" onClick="setRujukan(\'' . $value['noKunjungan'] . '\',\'' . $asal . '\')">
						' . $value['noKunjungan'] . '
					</button>
				</td>
				<td>' . $value['peserta']['nama'] . '</td>
				<td>' . $value['tglKunjungan'] . '</td>
				<td>' . $value['peserta']['noKartu'] . '</td>
				<td>' . $value['provPerujuk']['nama'] . '</td>
				<td>' . $value['poliRujukan']['nama'] . '</td>
			</tr>';
		}
		$output .= '</tbody></table>';
		return $output;
	}

	public function sepinternal()
	{
		$data['data'] = '';
		$sep = trim($this->request->getGet('sep') ?? '');
		if ($sep != '') {
			$response = $this->bridge->sepInternal($sep);
			$sepInternal = json_decode($response['response'], true);
			if ($response['code'] == 200 && $sepInternal['count'] > 1) {
				$data['data'] = $this->tbl_sepinternal($sepInternal['list']);
			}
		}
		return view($this->vfolder . '/sep_internal_view', $data);
	}

	private function tbl_sepinternal($data)
	{
		$output = '';
		$no = 0;
		foreach ($data as $value) {
			$output .= '<tr>
				<td>' . ++$no . '</td>
				<td>' . $value['nosep'] . '</td>
				<td>' . $value['nosurat'] . '</td>
				<td>' . $value['tglrujukinternal'] . '</td>
				<td>' . $value['nmpoliasal'] . '</td>
				<td>' . $value['nmtujuanrujuk'] . '</td>
				<td>' . $value['nmdokter'] . '</td>
				<td>' . $value['nmdiag'] . '</td>
				<td>
					<button class="btn btn-sm btn-danger" onClick="deleteSepInternal(\'' . $value['nosep'] . '\')"><i class="fa fa-trash"></i> Hapus</button>
				</td>
			</tr>';
		}
		$output .= '</tbody></table>';
		return $output;
	}
	// End Buat SEP

	// Rujukan
	public function rujukan()
	{
		$menuid = 388;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'BPJS VCLAIM - Rujukan';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . '/rujukan_view', $data);
	}

	public function get_sep()
	{
		$no = $this->request->getPost('no');
		$response = $this->lib->sep_peserta($no);
		return $this->response->setJSON($response);
	}

	public function get_rujukan_keluar()
	{
		$no = $this->request->getPost('no');
		$response = $this->lib->data_print_rujukan($no);
		return $this->response->setJSON($response);
	}

	public function get_srb()
	{
		$srb = $this->request->getPost('srb');
		$sep = $this->request->getPost('sep');
		$response = $this->bridge->srbBySrb($srb, $sep);
		if ($response['code'] == '200') {
			$response['response'] = json_decode($response['response'], true);
		}
		return $this->response->setJSON($response);
	}

	public function get_rujukan()
	{
		$no = $this->request->getPost('no');
		$response = $this->bridge->rujukanByRujukan($no);
		if ($response['code'] == '200') {
			$rujukan = json_decode($response['response'], true);
			$response['response'] = array(
				'noRujukan' => $rujukan['rujukan']['noKunjungan'],
				'noKartu' => $rujukan['rujukan']['peserta']['noKartu'],
				'nama' => $rujukan['rujukan']['peserta']['nama'],
			);
		}
		return $this->response->setJSON($response);
	}

	public function save_rujukan()
	{
		parse_str($this->request->getPost('params'), $params);
		$response = $this->lib->save_rujukan(
			trim($params['txtsep_rujukan']),
			trim($params['txttgl_rujukan']),
			trim($params['txttgl_kunjungan_rujukan']),
			trim($params['txtkode_ppk_rujukan']),
			trim($params['selpelayanan_rujukan']),
			trim($params['txtcatatan_rujukan']),
			trim($params['txtkode_diagnosa_rujukan']),
			trim($params['seljenis_rujukan']),
			trim($params['txtkode_poli_rujukan'])
		);
		return $this->response->setJSON($response);
	}

	public function update_rujukan()
	{
		parse_str($this->request->getPost('params'), $params);
		$response = $this->lib->update_rujukan(
			trim($params['no_rujukan']),
			trim($params['txttgl_rujukan']),
			trim($params['txttgl_kunjungan_rujukan']),
			trim($params['txtkode_ppk_rujukan']),
			trim($params['selpelayanan_rujukan']),
			trim($params['txtcatatan_rujukan']),
			trim($params['txtkode_diagnosa_rujukan']),
			trim($params['seljenis_rujukan']),
			trim($params['txtkode_poli_rujukan'])
		);
		return $this->response->setJSON($response);
	}

	public function delete_rujukan()
	{
		$response = $this->lib->delete_rujukan(trim($this->request->getPost('rujukan')));
		return $this->response->setJSON($response);
	}

	public function save_rk()
	{
		parse_str($this->request->getPost('params'), $params);
		$response = $this->lib->save_rk(
			trim($params['txtno_rk']),
			trim($params['txtkode_diag1_rk']),
			trim($params['txtkode_diag2_rk']),
			trim($params['txtkode_proce_rk'])
		);
		return $this->response->setJSON($response);
	}

	public function delete_rk()
	{
		$response = $this->lib->delete_rk(trim($this->request->getPost('id')), trim($this->request->getPost('no')));
		return $this->response->setJSON($response);
	}

	public function save_prb()
	{
		parse_str($this->request->getPost('params'), $params);
		$response = $this->lib->save_srb(
			trim($params['txtsep_prb']),
			trim($params['txtkartu_prb']),
			trim($params['txtalamat_prb']),
			trim($params['txtemail_prb']),
			trim($params['txtkode_program_prb']),
			trim($params['txtkode_dpjp_prb']),
			trim($params['txtketerangan_prb']),
			trim($params['txtsaran_prb']),
			$this->request->getPost('obat')
		);
		return $this->response->setJSON($response);
	}

	public function update_prb()
	{
		parse_str($this->request->getPost('params'), $params);
		$response = $this->lib->update_srb(
			trim($params['txtsrb']),
			trim($params['txtsep_prb']),
			trim($params['txtalamat_prb']),
			trim($params['txtemail_prb']),
			trim($params['txtkode_dpjp_prb']),
			trim($params['txtketerangan_prb']),
			trim($params['txtsaran_prb']),
			trim($this->request->getPost('obat'))
		);
		return $this->response->setJSON($response);
	}

	public function delete_prb()
	{
		$response = $this->lib->delete_srb(trim($this->request->getPost('srb')), trim($this->request->getPost('sep')));
		return $this->response->setJSON($response);
	}

	public function rujukan_list($tglStart = '', $tglEnd = '')
	{
		$data = array(
			'tglStart' => $tglStart,
			'tglEnd' => $tglEnd
		);
		return view($this->vfolder . 'rujukan_form/frujukan', $data);
	}

	public function prb_list($tglStart = '', $tglEnd = '')
	{
		$data = array(
			'tglStart' => $tglStart,
			'tglEnd' => $tglEnd
		);
		return view($this->vfolder . 'rujukan_form/fprb', $data);
	}

	public function rujukan_sarana_list($ppk = '')
	{
		$data = array(
			'ppk' => $ppk
		);
		return view($this->vfolder . 'rujukan_form/fsarana', $data);
	}

	public function rujukan_spesialis_list($ppk = '', $tgl = '')
	{
		$data = array(
			'ppk' => $ppk,
			'tgl' => $tgl
		);
		return view($this->vfolder . 'rujukan_form/fspesialis', $data);
	}

	public function rujukan_khusus_list($bulan = '', $tahun = '')
	{
		$data = array(
			'bulan' => $bulan,
			'tahun' => $tahun
		);
		return view($this->vfolder . 'rujukan_form/fkhusus', $data);
	}

	public function print_rujukan()
	{
		$rujukan = trim($this->request->getGet('rujukan'));
		$data = $this->lib->data_print_rujukan($rujukan);
		return view($this->vfolder . 'print/rujukan', $data);
	}

	public function print_srb()
	{
		$srb = trim($this->request->getGet('no'));
		$sep = trim($this->request->getGet('sep'));
		$data = $this->lib->data_print_srb($srb, $sep);
		return view($this->vfolder . 'print/srb', $data);
	}
	// End Rujukan

	// Rencana Kontrol
	public function rencana_kontrol()
	{
		$menuid = 389;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Rencana Kontrol / Rawat Inap';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['js_global'] = $this->lib->js_debounce_auto();
		return view($this->vfolder . '/rencana_kontrol_view', $data);
	}

	public function kontrol_list($filter = '', $tglStart = '', $tglEnd = '', $noka = '', $kartu = '', $bulan = '', $tahun = '')
	{
		$filter = trim($this->request->getPost('filter') ?? $filter);
		$tglStart = trim($this->request->getPost('tglStart') ?? $this->request->getPost('tglmulaivclaim') ?? $tglStart);
		$tglEnd = trim($this->request->getPost('tglEnd') ?? $this->request->getPost('tglakhirvclaim') ?? $tglEnd);
		$noka = trim($this->request->getPost('noka') ?? $noka);
		$kartu = trim($this->request->getPost('kartuL') ?? $this->request->getPost('kartu') ?? $kartu);
		$bulan = trim($this->request->getPost('bulan') ?? $bulan);
		$tahun = trim($this->request->getPost('tahun') ?? $tahun);
		$data = array(
			'filter' => $filter ?: 1,
			'tglStart' => $tglStart ?: date('d-m-Y'),
			'tglEnd' => $tglEnd ?: date('d-m-Y'),
			'noka' => $noka ?: 0,
			'kartu' => $kartu ?: 0,
			'bulan' => $bulan ?: date('m'),
			'tahun' => $tahun ?: date('Y')
		);
		return view($this->vfolder . 'kontrol_form/flist', $data);
	}

	public function get_kontrolBySep()
	{
		try {
			$no = trim($this->request->getPost('no'));
			$response = $this->bridge->kontrolBySep($no);
			$data = json_decode($response['response'], true);
			if ($response['code'] != 200) {
				throw new \Exception($response['response'] ?? 'Kontrol tidak ditemukan');
			}
			return $this->response->setJSON(['status' => true, 'message' => 'Kontrol berhasil diambil', 'data' => $data]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function get_kontrolByKontrol()
	{
		try {
			$no = trim($this->request->getPost('no'));
			$kartu = trim($this->request->getPost('kartu'));
			$kontrol = $this->kontrolByKontrol($no, $kartu);
			if ($kontrol['status'] == false) {
				throw new \Exception($kontrol['message']);
			}
			return $this->response->setJSON(['status' => true, 'message' => $kontrol['message'], 'data' => $kontrol['data']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	private function kontrolByKontrol(string $no, string $kartu = '')
	{
		try {
			$response = $this->bridge->kontrolBySurat($no);
			$data = json_decode($response['response'], true);
			if ($response['code'] != 200) {
				throw new \Exception($response['response'] ?? 'Kontrol tidak ditemukan');
			}
			$message = 'Kontrol berhasil diambil';
			$noKartu = trim($data['sep']['peserta']['noKartu']) ?? null;
			if (empty($noKartu)) {
				$noKartu = $kartu;
			}
			$response = $this->bridge->pesertaByNoKartu($noKartu, date('Y-m-d'));
			$peserta = json_decode($response['response'], true);
			if ($response['code'] != 200) {
				$message = $response['response'] ?? 'Peserta tidak ditemukan';
			}
			$data['peserta'] = $peserta['peserta'] ?? null;
			return ['status' => true, 'message' => $message, 'data' => $data];
		} catch (\Exception $e) {
			return ['status' => false, 'message' => $e->getMessage()];
		}
	}

	public function save_rencana_kontrol()
	{
		try {
			$response = $this->lib->save_surkon(
				trim($this->request->getPost('txtno')),
				trim($this->request->getPost('txtkode_dpjp')),
				trim($this->request->getPost('txtkode_poli')),
				trim($this->request->getPost('txttgl_rencana'))
			);
			if ($response['status'] == false) throw new \Exception($response['message']);
			$surkon = $response['data']['noSuratKontrol'];
			return $this->response->setJSON(['status' => true, 'message' => $response['message'], 'data' => $surkon]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function update_rencana_kontrol()
	{
		try {
			$response = $this->lib->update_surkon(
				trim($this->request->getPost('txtno_surat')),
				trim($this->request->getPost('txtno')),
				trim($this->request->getPost('txtkode_dpjp')),
				trim($this->request->getPost('txtkode_poli')),
				trim($this->request->getPost('txttgl_rencana'))
			);
			if ($response['status'] == false) throw new \Exception($response['message']);
			$surkon = $response['data']['noSuratKontrol'];
			return $this->response->setJSON(['status' => true, 'message' => $response['message'], 'data' => $surkon]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function delete_rencana_kontrol()
	{
		try {
			$response = $this->lib->delete_surkon(trim($this->request->getPost('no')));
			if ($response['status'] == false) throw new \Exception($response['message']);
			return $this->response->setJSON(['status' => true, 'message' => $response['message'], 'data' => $response['data']]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function save_spri()
	{
		try {
			$response = $this->lib->save_spri(
				trim($this->request->getPost('txtno')),
				trim($this->request->getPost('txtkode_dpjp')),
				trim($this->request->getPost('txtkode_poli')),
				trim($this->request->getPost('txttgl_rencana'))
			);
			if ($response['status'] == false) throw new \Exception($response['message']);
			$spri = $response['data']['noSPRI'];
			return $this->response->setJSON(['status' => true, 'message' => $response['message'], 'data' => $spri]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function update_spri()
	{
		try {
			$response = $this->lib->update_spri(
				trim($this->request->getPost('txtno_surat')),
				trim($this->request->getPost('txtkode_dpjp')),
				trim($this->request->getPost('txtkode_poli')),
				trim($this->request->getPost('txttgl_rencana'))
			);
			if ($response['status'] == false) throw new \Exception($response['message']);
			$spri = $response['data']['noSPRI'];
			return $this->response->setJSON(['status' => true, 'message' => $response['message'], 'data' => $spri]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
		}
	}

	public function print_surkon()
	{
		$no = trim($this->request->getGet('no'));
		$kartu = trim($this->request->getGet('kartu'));
		$data = $this->kontrolByKontrol($no, $kartu);
		return view($this->vfolder . 'print/surkon', $data);
	}
	// End Rencana Kontrol

	// Monitoring
	public function monitoring()
	{
		$menuid = 390;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Monitoring SEP';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . '/monitoring_view', $data);
	}

	public function monitoring_kunjungan($pelayanan = '', $tgl = '')
	{
		$pelayanan = trim($this->request->getPost('pelayanan') ?? $pelayanan);
		$tgl = trim($this->request->getPost('tgl') ?? $tgl);
		$data = array(
			'pelayanan' => $pelayanan ?: 1,
			'tgl' => $tgl ?: date('d-m-Y')
		);
		return view($this->vfolder . 'monitoring_form/fkunjungan', $data);
	}

	public function monitoring_histori($kartu = '', $tglStart = '', $tglEnd = '')
	{
		$kartu = trim($this->request->getPost('kartu') ?? $kartu);
		$tglStart = trim($this->request->getPost('tglStart') ?? $tglStart);
		$tglEnd = trim($this->request->getPost('tglEnd') ?? $tglEnd);
		$data = array(
			'kartu' => $kartu,
			'tglStart' => $tglStart ?: date('d-m-Y'),
			'tglEnd' => $tglEnd ?: date('d-m-Y')
		);
		return view($this->vfolder . 'monitoring_form/fhistori', $data);
	}

	public function monitoring_klaim($pelayanan = '', $klaim = '', $tgl = '')
	{
		$pelayanan = trim($this->request->getPost('pelayananK') ?? $this->request->getPost('pelayanan') ?? $pelayanan);
		$klaim = trim($this->request->getPost('klaim') ?? $klaim);
		$tgl = trim($this->request->getPost('tglK') ?? $this->request->getPost('tgl') ?? $tgl);
		$data = array(
			'pelayanan' => $pelayanan ?: 1,
			'klaim' => $klaim ?: 1,
			'tgl' => $tgl ?: date('d-m-Y')
		);
		return view($this->vfolder . 'monitoring_form/fklaim', $data);
	}

	public function monitoring_raharja($pelayanan = '', $tglStart = '', $tglEnd = '')
	{
		$pelayanan = trim($this->request->getPost('pelayananR') ?? $this->request->getPost('pelayanan') ?? $pelayanan);
		$tglStart = trim($this->request->getPost('tglStartR') ?? $this->request->getPost('tglStart') ?? $tglStart);
		$tglEnd = trim($this->request->getPost('tglEndR') ?? $this->request->getPost('tglEnd') ?? $tglEnd);
		$data = array(
			'pelayanan' => $pelayanan ?: 1,
			'tglStart' => $tglStart ?: date('d-m-Y'),
			'tglEnd' => $tglEnd ?: date('d-m-Y')
		);
		return view($this->vfolder . 'monitoring_form/fraharja', $data);
	}
	public function monitoring_simrs()
	{
		$tglMulai = trim($this->request->getPost('tglmulaivclaim') ?? $this->request->getPost('tglvclaim') ?? date('d-m-Y', strtotime('-7 days')));
		$tglAkhir = trim($this->request->getPost('tglakhirvclaim') ?? $this->request->getPost('tglvclaim') ?? date('d-m-Y'));
		$method = trim($this->request->getPost('method') ?? '');
		$status = trim($this->request->getPost('status') ?? '');
		$keyword = trim($this->request->getPost('keyword') ?? '');
		$data = [
			'tglMulaiVclaim' => $tglMulai,
			'tglAkhirVclaim' => $tglAkhir,
			'method' => $method,
			'status' => $status,
			'keyword' => $keyword,
		];
		return view($this->vfolder . 'monitoring_form/fsimrs', $data);
	}
	// End Monitoring

	// SEP Update Pulang
	public function ranap_pulang()
	{
		$menuid = 391;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Rawat Inap SEP Update Pulang';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . '/ranap_pulang_view', $data);
	}

	public function pulang_update($kartu = '')
	{
		$data = array('kartu' => $kartu);
		return view($this->vfolder . 'pulang_form/fpulang', $data);
	}

	public function pulang_histori($bulan = '', $tahun = '')
	{
		$data = array(
			'bulan' => $bulan,
			'tahun' => $tahun
		);
		return view($this->vfolder . 'pulang_form/fhistori', $data);
	}

	public function input_pulang()
	{
		$data = array(
			'sep' => trim($this->request->getGet('sep')),
			'kll' => 0
		);
		return view($this->vfolder . 'pulang_form/fupdate_pulang', $data);
	}

	public function update_pulang()
	{
		$postedParams = $this->request->getPost('params');
		if ($postedParams !== null) {
			parse_str($postedParams, $params);
		} else {
			$params = $this->request->getPost();
		}

		$noSep = trim($params['sep'] ?? '');
		$statusPulang = trim($params['selstatus_pulang'] ?? '');
		$tglPulang = trim($params['txttgl_pulang'] ?? '');

		if ($noSep === '' || $statusPulang === '' || $tglPulang === '') {
			return $this->response->setStatusCode(400)->setJSON([
				'code' => '400',
				'response' => 'No. SEP, status pulang, dan tanggal pulang wajib diisi'
			]);
		}

		$noSuratMeninggal = trim($params['txtno_meninggal'] ?? '');
		$tglMeninggal = trim($params['txttgl_meninggal'] ?? '');

		if ($statusPulang === '4' && ($noSuratMeninggal === '' || $tglMeninggal === '')) {
			return $this->response->setStatusCode(400)->setJSON([
				'code' => '400',
				'response' => 'No. surat meninggal dan tanggal meninggal wajib diisi'
			]);
		}

		$response = $this->lib->update_pulang(
			$noSep,
			$statusPulang,
			$noSuratMeninggal,
			$tglMeninggal,
			$tglPulang,
			trim($params['txtno_lp'] ?? '')
		);
		return $this->response->setJSON($response);
	}
	// End SEP Update Pulang

	// SEP Penjamin
	public function sep_penjaminan()
	{
		$menuid = 392;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Penjaminan SEP (Surat Eligibilitas Peserta)';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . '/sep_penjaminan_view', $data);
	}

	public function buatsep_penjaminan()
	{
		$postedParams = $this->request->getPost('params');
		if ($postedParams !== null) {
			parse_str($postedParams, $params);
		} else {
			$params = $this->request->getPost();
		}

		$noKartu = trim($params['txtno_kartu'] ?? '');
		$tglSep = trim($params['txttgl_sep'] ?? '');
		$jnsPelayanan = trim($params['selpelayanan'] ?? '');
		$jnsPengajuan = trim($params['selpengajuan'] ?? '');
		$keterangan = trim($params['txtketerangan'] ?? '');

		if ($noKartu === '' || $tglSep === '' || $jnsPelayanan === '' || $jnsPengajuan === '' || $keterangan === '') {
			return $this->response->setStatusCode(400)->setJSON([
				'code' => '400',
				'response' => 'No. kartu, tanggal SEP, pelayanan, pengajuan, dan keterangan wajib diisi'
			]);
		}

		$response = $this->lib->save_penjamin(
			$noKartu,
			$tglSep,
			$jnsPelayanan,
			$jnsPengajuan,
			$keterangan
		);
		return $this->response->setJSON($response);
	}

	public function listsep_penjaminan()
	{
		$bulan = trim($this->request->getPost('bulan') ?? '');
		$tahun = trim($this->request->getPost('tahun') ?? '');

		if ($bulan === '' || $tahun === '') {
			return $this->response->setStatusCode(400)->setJSON([
				'code' => '400',
				'response' => 'Bulan dan tahun wajib diisi'
			]);
		}

		$response = $this->bridge->listPersetujuanPenjaminan($bulan, $tahun);
		if ($response['code'] == 200) {
			$dataArr = json_decode($response['response'], true);
			$data = '<thead>
				<tr class="table-active">
					<th>NO</th>
					<th>NO. KARTU</th>
					<th>NAMA</th>
					<th>TANGGAL</th>
					<th>JENIS PELAYANAN</th>
					<th>PERSETUJUAN</th>
					<th>STATUS</th>
				</tr>
			</thead>
			<tbody>';
			$no = 0;
			foreach (($dataArr['list'] ?? []) as $value) {
				$data .= '<tr>
					<td>' . ++$no . '</td>
					<td>' . esc($value['noKartu'] ?? '') . '</td>
					<td>' . esc($value['nama'] ?? '') . '</td>
					<td>' . esc($value['tglsep'] ?? '') . '</td>
					<td>' . esc($value['jnspelayanan'] ?? '') . '</td>
					<td>' . esc($value['persetujuan'] ?? '') . '</td>
					<td>' . esc($value['status'] ?? '') . '</td>
				</tr>';
			}
			$data .= '</tbody>';
			$response['response'] = $data;
		}
		return $this->response->setJSON($response);
	}
	// End SEP Penjamin

	// SEP Finger
	public function sep_finger()
	{
		$menuid = 393;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'SEP (Surat Eligibilitas Peserta) - Finger Print';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . '/sep_finger_view', $data);
	}


	public function finger_cek($kartu = '', $tgl = '')
	{
		$kartu = trim($this->request->getPost('kartu') ?? $kartu);
		$tgl = trim($this->request->getPost('tgl') ?? $this->request->getPost('tglvclaim') ?? $tgl);
		$data = array(
			'kartu' => $kartu,
			'tgl' => $tgl ?: date('d-m-Y')
		);
		return view($this->vfolder . 'finger_form/fcek', $data);
	}

	public function finger_list($tgl = '')
	{
		$tgl = trim($this->request->getPost('tglL') ?? $this->request->getPost('tgl') ?? $this->request->getPost('tglvclaim') ?? $tgl);
		$data = array('tgl' => $tgl ?: date('d-m-Y'));
		return view($this->vfolder . 'finger_form/flist', $data);
	}

	// End SEP Finger

	// Log VClaim
	public function log_vclaim()
	{
		return redirect()->to(base_url('bpjsvclaim/monitoring?tab=simrs'));
	}

	public function log_vclaim_data()
	{
		if (!$this->db->tableExists('bpjs_vclaim_log')) {
			return $this->response->setJSON(['data' => []]);
		}

		$tglStart = trim($this->request->getPost('tglmulaivclaim') ?? $this->request->getPost('tglvclaim') ?? $this->request->getPost('tgl_start') ?? date('d-m-Y', strtotime('-7 days')));
		$tglEnd = trim($this->request->getPost('tglakhirvclaim') ?? $this->request->getPost('tglvclaim') ?? $this->request->getPost('tgl_end') ?? date('d-m-Y'));
		$tglStartDb = date_saveto_db($tglStart, 1);
		$tglEndDb = date_saveto_db($tglEnd, 1);
		$method = trim($this->request->getPost('method') ?? '');
		$status = trim($this->request->getPost('status') ?? '');
		$keyword = trim($this->request->getPost('keyword') ?? '');

		$builder = $this->db->table('bpjs_vclaim_log')
			->select('bpjs_vclaim_log.ID, bpjs_vclaim_log.IDXPASIEN, bpjs_vclaim_log.CREATED_AT, METHOD, ENDPOINT, META_CODE, HTTP_CODE, DURATION, IS_SUCCESS, ERROR_MESSAGE, bpjs_vclaim_log.NO_SEP, bpjs_vclaim_log.NO_KARTU, NO_RUJUKAN, NO_SURAT_KONTROL, NO_SPRI, USER_NAME, REQUEST_PAYLOAD, RESPONSE_PAYLOAD, pasien.NAMA AS NAMA_PASIEN, pasien.NOMR AS NOMR_PASIEN')
			->join('m_pasien AS pasien', 'pasien.ID = bpjs_vclaim_log.IDXPASIEN', 'left')
			->where('bpjs_vclaim_log.CREATED_AT >=', $tglStartDb . ' 00:00:00')
			->where('bpjs_vclaim_log.CREATED_AT <=', $tglEndDb . ' 23:59:59');

		if ($method !== '') {
			$builder->where('METHOD', $method);
		}

		if ($status !== '') {
			$builder->where('IS_SUCCESS', $status);
		}

		if ($keyword !== '') {
			$likeKeyword = $this->db->escape('%' . $this->db->escapeLikeString($keyword) . '%');
			$builder->groupStart()
				->like('ENDPOINT', $keyword)
				->orLike('NO_SEP', $keyword)
				->orLike('NO_KARTU', $keyword)
				->orLike('NO_RUJUKAN', $keyword)
				->orLike('NO_SURAT_KONTROL', $keyword)
				->orLike('NO_SPRI', $keyword)
				->orWhere("(pasien.NAMA LIKE {$likeKeyword} ESCAPE '!' OR pasien.NOMR LIKE {$likeKeyword} ESCAPE '!')")
				->orLike('USER_NAME', $keyword)
				->groupEnd();
		}

		try {
			$rows = $builder->orderBy('bpjs_vclaim_log.ID', 'DESC')->limit(500)->get()->getResultArray();
		} catch (\Throwable $e) {
			log_message('error', 'Log VClaim gagal diambil: ' . $e->getMessage());
			return $this->response->setJSON(['data' => []]);
		}
		$data = [];
		$no = 0;
		foreach ($rows as $row) {
			$data[] = [
				++$no,
				$row['CREATED_AT'] ?? '',
				esc($row['NOMR_PASIEN'] ?? ''),
				esc($row['NAMA_PASIEN'] ?? ''),
				esc($row['METHOD'] ?? ''),
				esc($row['ENDPOINT'] ?? ''),
				$this->vclaimStatusCell($row),
				isset($row['DURATION']) ? esc($row['DURATION']) . ' dtk' : '',
				esc($row['NO_SEP'] ?? ''),
				esc($row['NO_KARTU'] ?? ''),
				esc($row['NO_SURAT_KONTROL'] ?: ($row['NO_SPRI'] ?: ($row['NO_RUJUKAN'] ?? ''))),
				esc($row['USER_NAME'] ?? ''),
				$this->bridgeLogCell($row['REQUEST_PAYLOAD'] ?? null),
				$this->bridgeLogCell($row['RESPONSE_PAYLOAD'] ?? null),
				$this->bridgeLogCell($row['ERROR_MESSAGE'] ?? null),
			];
		}

		return $this->response->setJSON(['data' => $data]);
	}
	private function vclaimStatusCell(array $row): string
	{
		if ((int) ($row['IS_SUCCESS'] ?? 0) === 1) {
			return '<span class="badge badge-success">200 Sukses</span>';
		}

		$code = $row['META_CODE'] ?: ($row['HTTP_CODE'] ?: '-');
		return '<span class="badge badge-danger">' . esc($code) . ' Gagal</span>';
	}
	private function bridgeLogCell($value): string
	{
		if ($value === null || $value === '') return '<span class="text-muted">-</span>';
		$decoded = json_decode($value, true);
		if (json_last_error() === JSON_ERROR_NONE) {
			$value = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		}
		return '<pre class="bridge-log-code">' . esc($value) . '</pre>';
	}
	// End Log VClaim

	// Koneksi
	public function cek_koneksi()
	{
		$menuid = 394;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Cek Koneksi Server BPJS';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . '/cek_koneksi_view', $data);
	}

	public function load_koneksi()
	{
		$menu = trim($this->request->getPost('menu'));
		if ($menu == "kelas") {
			$response = $this->bridge->refKelasRawat();
		} else if ($menu == "peserta") {
			$response = $this->bridge->pesertaByNoKartu('0003005136494', date('Y-m-d'));
		} else if ($menu == "rujukan") {
			$response = $this->bridge->listRujukan(date('Y-m-d', strtotime('-30 days')), date('Y-m-d'));
		} else if ($menu == "antrean") {
			$bridgeAntrean = new Lbridgeantrean();
			$response = $bridgeAntrean->antreanBelumDilayani();
		}
		return $this->response->setJSON($response);
	}
	// End Koneksi

	// Referensi
	public function referensi()
	{
		$menuid = 395;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$response = $this->bridge->refSpesialistik();

		$data['response'] = $response;
		$data['content_title'] = 'Referensi vClaim BPJS';
		$data['menunav'] =  $this->lapp->menu_navigation(386);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder . '/referensi_view', $data);
	}

	public function load_referensi()
	{
		$keyword = trim($this->request->getPost('keyword'));
		$kode = trim($this->request->getPost('kode'));
		$tgl = trim($this->request->getPost('tgl') ?? date('Y-m-d'));
		$response = $this->list_referensi($keyword, $kode, $tgl);
		return $this->response->setJSON($response['data']);
	}

	public function list_referensi($keyword = '', $kode = '', $tgl = '', $pelayanan = 2)
	{
		$bridge = new Lbridgevclaim();
		if ($keyword == 'diagnosa') {
			$response = $bridge->refDiagnosa($kode);
			$group = 'diagnosa';
		} else if ($keyword == 'dokter') {
			$response = $bridge->refDokter($kode);
			$group = 'list';
		} else if ($keyword == 'poli') {
			$response = $bridge->refPoli($kode);
			$group = 'poli';
		} else if ($keyword == 'faskes1') {
			$response = $bridge->refFaskes($kode, 1);
			$group = 'faskes';
		} else if ($keyword == 'faskes2') {
			$response = $bridge->refFaskes($kode, 2);
			$group = 'faskes';
		} else if ($keyword == 'procedure') {
			$response = $bridge->refProcedure($kode);
			$group = 'procedure';
		} else if ($keyword == 'kelasrawat') {
			$response = $bridge->refKelasRawat();
			$group = 'list';
		} else if ($keyword == 'ruangrawat') {
			$response = $bridge->refRuangRawat($kode);
			$group = 'list';
		} else if ($keyword == 'spesialistik') {
			$response = $bridge->refSpesialistik();
			$group = 'list';
		} else if ($keyword == 'carakeluar') {
			$response = $bridge->refCaraKeluar();
			$group = 'list';
		} else if ($keyword == 'pascapulang') {
			$response = $bridge->refPascaPulang();
			$group = 'list';
		} else if ($keyword == 'propinsi') {
			$response = $bridge->refPropinsi();
			$group = 'list';
		} else if ($keyword == 'kabupaten') {
			$response = $bridge->refKabupaten($kode);
			$group = 'list';
		} else if ($keyword == 'kecamatan') {
			$response = $bridge->refKecamatan($kode);
			$group = 'list';
		} else if ($keyword == 'dpjp_rjtl') {
			$response = $bridge->refDpjp(2, $tgl, $kode);
			$group = 'list';
		} else if ($keyword == 'dpjp_ritl') {
			$response = $bridge->refDpjp(1, $tgl, $kode);
			$group = 'list';
		} else if ($keyword == 'dpjp') {
			$response = $bridge->refDpjp($pelayanan, $tgl, $kode);
			$group = 'list';
		} else if ($keyword == 'diagnosa_prb') {
			$response = $bridge->refDiagnosaPrb();
			$group = 'list';
		} else if ($keyword == 'obat_prb') {
			$response = $bridge->refObatPrb($kode);
			$group = 'list';
		}
		return array('data' => $response, 'group' => $group);
	}
	// End Referensi
}
