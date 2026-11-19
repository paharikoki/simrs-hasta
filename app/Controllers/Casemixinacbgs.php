<?php

namespace App\Controllers;

use App\Helpers\BpjsHelper;
use App\Libraries\Lbridgeeklaim;
use App\Libraries\Lapp;
// use App\Libraries\Lbpjs_vclaim;
use App\Libraries\Lbridgevclaim;


use App\Models\Mapp;
// use App\Models\Mdt;
// use App\Models\Mdt_cbg;
// use App\Models\Mdt_reg;
// use App\Models\Mfarmasi;
// use App\Models\Mrajal;
use App\Models\Mreg;
// use App\Models\Table\DiagnosaModel;
// use App\Models\Table\ProsedurModel;
use App\Models\Mklaim;

use DateTime;

class Casemixinacbgs extends SimrsController
{
	protected $request;
	protected $db;
	protected $vfolder;
	// protected $aCaraPulang;
	// protected $aCaraMasuk;
	protected $aPayor;
	protected $leklaim;
	protected $mklaim;
	protected $bpjshelper;
	protected $lapp;
	protected $mapp;
	protected $response;
	protected $aTarif;

	public function __construct()
	{
		$this->db = db_connect();
		$this->vfolder = 'casemix/';
		$this->leklaim = new Lbridgeeklaim();
		$this->mklaim = new MKlaim();
		$this->bpjshelper = new BpjsHelper();
		$this->lapp = new Lapp;
		$this->mapp = new Mapp;

		$this->aPayor = [
			['00003', 'JKN', 'JKN'],
			['00078', 'JAMINAN KK/PAK', 'JKKPAK'],
			['00077', 'JAMINAN PEMULIHAN KESEHATAN PRIORITAS', 'JPKP'],
			['00076', 'JAMPERSAL', 'JPS'],
			['00071', 'JAMINAN COVID-19', 'COVID-19'],
			['00072', 'JAMINAN KIPI', 'KIPI'],
			['00073', 'JAMINAN BAYI BARU LAHIR', 'BBL'],
			['00074', 'JAMINAN PERPANJANGAN MASA RAWAT', 'PMR'],
			['00075', 'JAMINAN CO-INSIDENSE', 'CO-INS'],
		];

		$this->aTarif = [
			0 => ['', '', ''],
			1 => ['', '', ''],
			2 => ['Prosedur Non Bedah', 'tarif_prosedur_non_bedah', ''],
			3 => ['Prosedur Bedah', 'tarif_prosedur_bedah', ''],
			4 => ['Konsultasi', 'tarif_konsultasi', ''],
			5 => ['Tenaga Ahli', 'tarif_tenaga_ahli', ''],
			6 => ['Keperawatan', 'tarif_keperawatan', ''],
			7 => ['Penunjang', 'tarif_penunjang', ''],
			8 => ['Laboratorium', 'tarif_laboratorium', ''],
			9 => ['Pelayanan Darah', 'tarif_pelayanan_darah', ''],
			10 => ['Radiologi', 'tarif_radiologi', ''],
			11 => ['Rehabilitasi', 'tarif_rehabilitasi', ''],
			12 => ['Kamar / Akomodasi', 'tarif_kamar', ''], // 02-03-2026
			13 => ['Rawat Intensif', 'tarif_rawat_intensif', ''],
			14 => ['Obat', 'tarif_obat', ''],
			15 => ['Alkes', 'tarif_alkes', ''],
			16 => ['BMHP', 'tarif_bmhp', ''],
			17 => ['Sewa Alat', 'tarif_sewa_alat', ''],
			18 => ['Obat Kronis', 'tarif_obat_kronis', ''],
			19 => ['Obat Kemoterapi', 'tarif_obat_kemoterapi', ''],
		];
	}

	public function index()
	{
		return redirect()->to('/casemixinacbgs/tracer');
	}

	/* s: tracer */
	public function tracer()
	{
		$menuid = 113;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Tracer';
		$data['menunav'] =  $this->lapp->menu_navigation(82);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . 'tracer_view', $data);
	}
	/* e: tracer */

	#region LIST KLAIM
	public function admklaimrajal()
	{
		$menuid = 170;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Adm Klaim Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(82);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		//$data['add_js'] .= $this->lapp->js_dt_set('casemixinacbgs/cbgrajal_getdata', 0);

		return view($this->vfolder . 'klaim_rajal_view', $data);
	}

	public function cbgrajal_getdata()
	{
		$tbl = "t_pendaftaran a";
		$column_order = ['', '', 'dt.JAM_SELESAI', 'a.NOMR', 'pa.NAMA', 'pa.TGLLAHIR', 'a.PASIENBARU', 'po.NAMA', 'dok.fullname', 'cb.NAMA', 'sk.keterangan', 'kl.MERGER, kl.CLAIM_SEND, kl.INACBG_FINAL, kl.IDRG_FINAL', 'kl.DIAGNOSA', 'kl.CBG_TARIF', 'kl.TARIF_TOTAL', '(kl.CBG_TARIF-kl.TARIF_TOTAL)', '(kl.CBG_TARIF-kl.TARIF_TOTAL)', 'kl.TARIF_IDRG', 'kl.CBG_CODE', 'kl.CBG_DESCRIPTION', 'kl.DRG_CODE', 'kl.DRG_DESCRIPTION', 'kl.COST_WEIGHT', 'kl.NBR'];
		$column_search = ['dt.JAM_SELESAI', 'a.NOMR', 'pa.NAMA', 'pa.JENISKELAMIN', 'pa.TGLLAHIR', 'a.PASIENBARU', ' po.NAMA', 'dok.fullname', 'cb.NAMA', 'sk.keterangan', 'kl.MERGER', 'kl.DIAGNOSA'];
		$order = ['a.TGLREG' => 'DESC']; // ['sub.JAM_SELESAI' => 'DESC'];
		$addwhere = ['a.BATAL' => 0]; //['sub.id_cara_bayar' => '2'];

		if ($this->request->getPost()) {

			$lists = $this->mklaim->get_dt_cbgrajal($tbl, $column_search, $column_order, $order, $addwhere);

			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$isbaru = ($arow->PASIENBARU == '0') ? 'Lama' : 'Baru';
				$kunjungan_color = ($arow->PASIENBARU == '0') ? 'bg-secondary' : 'bg-success';
				$link = base_url('casemixinacbgs/coding?pelayanan=' . enc_dec(1, 2) . '&no_rawat=' . enc_dec(1, $arow->NORAWAT) . '&id_daftar=' . enc_dec(1, $arow->IDXDAFTAR) . '&id_pasien=' . enc_dec(1, $arow->IDXPASIEN));

				if ($arow->MERGER == 1) {
					$st_color = 'warning';
					$sKlaim = 'Merger';
				} elseif ($arow->CLAIM_SEND == 1) {
					$st_color = 'success';
					$sKlaim = 'Send Claim';
				} elseif ($arow->INACBG_FINAL == 1) {
					$st_color = 'primary';
					$sKlaim = 'Final INACBG';
				} elseif ($arow->IDRG_FINAL == 1) {
					$st_color = 'primary';
					$sKlaim = 'Final IDRG';
				} elseif ($arow->SET_CLAIM_DATA == 1) {
					$st_color = 'info';
					$sKlaim = 'Set Data';
				} else {
					$st_color = 'secondary';
					$sKlaim = 'Belum';
				}
				$btn_proses = '<a href="' . $link . '" id="btnedit" class="btn btn-primary btn-sm">Coding</a>';

				$totalKlaim = (float)$arow->CBG_TARIF;
				$totalRS = (float)$arow->TARIF_TOTAL;
				$selisih =  $totalKlaim - $totalRS;
				$persen = $totalKlaim > 0 ? ($totalRS / $totalKlaim) : 0;
				if ($persen >= 0.75 && $persen <= 1) { // < 75% normal, 75-100 kuning, >100% merah
					$cPersen = 'warning';
				} elseif ($persen > 1) {
					$cPersen = 'danger';
				} else {
					$cPersen = 'default';
				}
				$tPersen = $persen != 0 ? '<span class="badge bg-' . $cPersen . ' badge-pill my-badge">' . round($persen * 100) . ' %</span>' : '';
				$nosep = $arow->IDCARABAYAR == 2 && strlen($arow->NO_SEP) > 15 ? ' &nbsp;<i class="fas fa-check-circle text-success" title="' . $arow->NO_SEP . '"></i>' : '';

				$row[0] = $no;
				$row[1] = $btn_proses;
				$row[2] = dateformatindo($arow->TGL_KELUAR, 92);
				$row[3] = $arow->NOMR;
				$row[4] = html_decode($arow->NAMA) . ' &nbsp;  <span class="badge bg-primary">' . $arow->JENISKELAMIN . '</span>';
				$row[5] = dateformatindo($arow->TGLLAHIR, 71);
				$row[6] = '<span class="badge ' . $kunjungan_color . '">' . $isbaru . '</span>';
				$row[7] = $arow->nama_poli;
				$row[8] = $arow->nama_dokter;
				$row[9] = $arow->cara_bayar . $nosep;
				$row[10] = $arow->keterangan;
				$row[11] =  '<span class="badge bg-' . $st_color . ' badge-pill my-badge">' . $sKlaim . '</span>';
				$row[12] = explode('#', $arow->DIAGNOSA)[0];
				$row[13] = number_format($totalKlaim, 0, ',', '.');
				$row[14] = number_format($totalRS, 0, ',', '.');
				$row[15] = number_format($selisih, 0, ',', '.');
				$row[16] = $tPersen;
				$row[17] = number_format((float)$arow->TARIF_IDRG, 0, ',', '.');
				$row[18] = $arow->CBG_CODE;
				$row[19] = $arow->CBG_DESCRIPTION;
				$row[20] = $arow->DRG_CODE;
				$row[21] = $arow->DRG_DESCRIPTION;
				$row[22] = $arow->COST_WEIGHT;
				$row[23] = $arow->NBR;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mklaim->count_all_cbgrajal($tbl, $addwhere),
				"recordsFiltered" => $this->mklaim->count_filtered_cbgrajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	public function admklaimranap()
	{

		// echo $this->lapp->js_dt_set('casemixinacbgs/cbgranap_getdata', 0);
		// return false;

		$menuid = 170;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Adm Klaim Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(82);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		// $data['add_js'] .= $this->lapp->js_dt_set('casemixinacbgs/cbgranap_getdata', 0);

		return view($this->vfolder . 'klaim_ranap_view', $data);
	}

	public function cbgranap_getdata()
	{
		$tbl = "t_admission ad";
		$column_order = ['', '', 'ad.TGL_KELUARRS', 'ad.TGL_MASUKRS_AWAL', 'pa.NOMR', 'pa.NAMA', 'pa.TGLLAHIR', 'pd.PASIENBARU', 'ru.NAMA', 'dok.fullname', 'cb.NAMA', 'sk.NAMASTATUS', 'kl.MERGER, kl.CLAIM_SEND, kl.INACBG_FINAL, kl.IDRG_FINAL', 'kl.DIAGNOSA', 'kl.CBG_TARIF', 'kl.TARIF_TOTAL', '(kl.CBG_TARIF-kl.TARIF_TOTAL)', '(kl.CBG_TARIF-kl.TARIF_TOTAL)', 'kl.TARIF_IDRG', 'kl.CBG_CODE', 'kl.CBG_DESCRIPTION', 'kl.DRG_CODE', 'kl.DRG_DESCRIPTION', 'kl.COST_WEIGHT', 'kl.NBR'];
		$column_search = ['ad.TGL_KELUARRS', 'ad.TGL_MASUKRS_AWAL', 'pa.NOMR', 'pa.NAMA', 'pa.JENISKELAMIN', 'pa.TGLLAHIR', 'pd.PASIENBARU', 'ru.NAMA', 'dok.fullname', 'cb.NAMA', 'sk.NAMASTATUS', 'kl.MERGER', 'kl.DIAGNOSA'];
		$order = ['ad.TGL_KELUARRS' => 'DESC'];
		$addwhere = ['ad.STATUSID !=' => 0];
		//if ($this->request->getPost()) {
		$lists = $this->mklaim->get_dt_cbgranap($tbl, $column_search, $column_order, $order, $addwhere);
		$data = [];
		$no = $this->request->getPost("start");
		foreach ($lists as $arow) {
			$no++;
			$row = [];
			$isbaru = ($arow->PASIENBARU == '0') ? 'Lama' : 'Baru';
			$kunjungan_color = ($arow->PASIENBARU == '0') ? 'bg-secondary' : 'bg-success';
			$link = base_url('casemixinacbgs/coding?pelayanan=' . enc_dec(1, 1) . '&no_rawat=' . enc_dec(1, $arow->NORAWAT) . '&id_daftar=' . enc_dec(1, $arow->IDXDAFTAR) . '&id_pasien=' . enc_dec(1, $arow->IDXPASIEN));

			if ($arow->MERGER == 1) {
				$st_color = 'warning';
				$sKlaim = 'Merger';
			} elseif ($arow->CLAIM_SEND == 1) {
				$st_color = 'success';
				$sKlaim = 'Send Claim';
			} elseif ($arow->INACBG_FINAL == 1) {
				$st_color = 'primary';
				$sKlaim = 'Final INACBG';
			} elseif ($arow->IDRG_FINAL == 1) {
				$st_color = 'primary';
				$sKlaim = 'Final IDRG';
			} elseif ($arow->SET_CLAIM_DATA == 1) {
				$st_color = 'info';
				$sKlaim = 'Set Data';
			} else {
				$st_color = 'secondary';
				$sKlaim = 'Belum';
			}
			$btn_proses = $arow->KDCARABAYAR == '2' ? '<a href="' . $link . '" id="btnedit" class="btn btn-primary btn-sm">Coding</a>' : '';

			$totalKlaim = (float)$arow->CBG_TARIF;
			$totalRS = (float)$arow->TARIF_TOTAL;
			$selisih =  $totalKlaim - $totalRS;
			$persen = $totalKlaim > 0 ? ($totalRS / $totalKlaim) : 0;
			if ($persen >= 0.75 && $persen <= 1) { // < 75% normal, 75-100 kuning, >100% merah
				$cPersen = 'warning';
			} elseif ($persen > 1) {
				$cPersen = 'danger';
			} else {
				$cPersen = 'default';
			}
			$tPersen = $persen != 0 ? '<span class="badge bg-' . $cPersen . ' badge-pill my-badge">' . round($persen * 100) . ' %</span>' : '';
			$nosep = $arow->KDCARABAYAR == 2 && strlen($arow->NOSEP) > 15 ? ' &nbsp;<i class="fas fa-check-circle text-success" title="' . $arow->NOSEP . '"></i>' : '';

			$row[0] = $no;
			$row[1] = $btn_proses;
			$row[2] = $arow->TGL_KELUAR != '' && $arow->TGL_KELUAR != '0000-00-00 00:00:00' ? dateformatindo($arow->TGL_KELUAR, 92) : '<span class="badge bg-warning badge-pill">Belum</span>';
			$row[3] = dateformatindo($arow->TGL_MASUK, 92);
			$row[4] = $arow->NOMR;
			$row[5] = html_decode($arow->NAMA) . ' &nbsp;  <span class="badge bg-' . ($arow->JENISKELAMIN == 'P' ? 'success' : 'primary') . '">' . $arow->JENISKELAMIN . '</span>';
			$row[6] = dateformatindo($arow->TGLLAHIR, 71);
			$row[7] = '<span class="badge ' . $kunjungan_color . '">' . $isbaru . '</span>';
			$row[8] = $arow->NAMARUANG ?? '';
			$row[9] = $arow->NAMADOKTER ?? '';
			$row[10] = $arow->CARABAYAR . $nosep;
			$row[11] = $arow->CARAKELUAR;
			$row[12] = '<span class="badge bg-' . $st_color . ' badge-pill my-badge">' . $sKlaim . '</span>';
			$row[13] = explode('#', $arow->DIAGNOSA)[0];
			$row[14] = number_format($totalKlaim, 0, ',', '.');
			$row[15] = number_format($totalRS, 0, ',', '.');
			$row[16] = number_format($selisih, 0, ',', '.');
			$row[17] = $tPersen;
			$row[18] = number_format((float)$arow->TARIF_IDRG, 0, ',', '.');
			$row[19] = $arow->CBG_CODE;
			$row[20] = $arow->CBG_DESCRIPTION;
			$row[21] = $arow->DRG_CODE;
			$row[22] = $arow->DRG_DESCRIPTION;
			$row[23] = $arow->COST_WEIGHT;
			$row[24] = $arow->NBR;

			$data[] = $row;
		}
		$output = [
			"draw" => $this->request->getPost('draw'),
			"recordsTotal" => $this->mklaim->count_all_cbgranap($tbl, $addwhere),
			"recordsFiltered" => $this->mklaim->count_filtered_cbgranap($tbl, $column_search, $column_order, $order, $addwhere),
			"data" => $data
		];
		echo json_encode($output);
		//}
	}
	#endregion

	#region RIWAYAT
	public function riwayatrajal()
	{
		$menuid = 172;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Riwayat Pasien Rajal';
		$data['menunav'] =  $this->lapp->menu_navigation(82);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . 'riwayat_rajal_view', $data);
	}

	public function riwayatranap()
	{
		$menuid = 173;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Riwayat Pasien Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(82);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . 'riwayat_ranap_view', $data);
	}
	#endregion

	#region AUTOCOMPLETE
	public function autocomplete_diagnosa()
	{
		$term = $this->request->getVar('query');
		$result = $this->mklaim->getIDRG($term, 'ICD10', false);
		$data = [];
		foreach ($result as $item) {
			$data[] = [
				'label' => $item->CODE . ' - ' . $item->DESCRIPTION,
				'value' => $item->CODE,
				'desc' => $item->DESCRIPTION,
				'VALIDCODE' => $item->VALIDCODE,
				'ACCPDX' => $item->ACCPDX,
				'ASTERISK' => $item->ASTERISK
			];
		}
		return $this->response->setJSON($data);
	}

	public function autocomplete_diagnosa_inacbg()
	{
		$term = $this->request->getVar('query');
		$result = $this->mklaim->getINACBG($term, 'ICD10', false);
		$data = [];
		foreach ($result as $item) {
			$data[] = [
				'label' => $item->CODE . ' - ' . $item->DESCRIPTION,
				'value' => $item->CODE,
				'desc' => $item->DESCRIPTION,
				'VALIDCODE' => $item->VALIDCODE,
			];
		}
		return $this->response->setJSON($data);
	}

	public function autocomplete_prosedur()
	{
		$term = $this->request->getVar('query');
		$result = $this->mklaim->getIDRG($term, 'ICD9', false);
		$data = [];
		foreach ($result as $item) {
			$data[] = [
				'label' => $item->CODE . ' - ' . $item->DESCRIPTION,
				'value' => $item->CODE,
				'desc' => $item->DESCRIPTION,
				'VALIDCODE' => $item->VALIDCODE,
				'ACCPDX' => $item->ACCPDX,
				'ASTERISK' => $item->ASTERISK
			];
		}
		return $this->response->setJSON($data);
	}

	public function autocomplete_prosedur_inacbg()
	{
		$term = $this->request->getVar('query');
		$result = $this->mklaim->getINACBG($term, 'ICD9', false);
		$data = [];
		foreach ($result as $item) {
			$data[] = [
				'label' => $item->CODE . ' - ' . $item->DESCRIPTION,
				'value' => $item->CODE,
				'desc' => $item->DESCRIPTION,
				'VALIDCODE' => $item->VALIDCODE,
			];
		}
		return $this->response->setJSON($data);
	}
	#endregion

	#region PROSES CODING

	function fillDataKlaim($data, $prediksi = false)
	{
		$mreg = new Mreg();

		$pelayanan = enc_dec(2, $data['pelayanan']);
		$jenis_rawat = $pelayanan; // == 4 ? 1 : 2; // igd = 2, rajal = 3, ranap = 4
		$id_pasien = enc_dec(2, $data['id_pasien']);
		$id_daftar = enc_dec(2, $data['id_daftar']);
		$no_rawat = enc_dec(2, $data['no_rawat']);

		if ($prediksi) {
			$rData = $this->mklaim->getDataPrediksi($id_pasien, $id_daftar, $jenis_rawat);
		} else {
			$rData = $this->mklaim->getDataRawat($id_pasien, $id_daftar, $jenis_rawat);
		}

		$arrPayor = [];
		foreach ($this->aPayor as $row) {
			$arrPayor[$row[1]] = $row[0];
		}

		$aTarif = $this->aTarif;
		$arrUmur = $this->umur($rData->TGLLAHIR, $rData->tgl_masuk);

		$data = [
			'id_daftar' => $id_daftar,
			'id_admission' => $rData->ID_ADMISSION,
			'id_pasien' => $id_pasien,
			'no_rawat' => $no_rawat,
			//'pelayanan' => $pelayanan,
			'jenis_rawat' => $jenis_rawat,
			'nama_rawat' => $jenis_rawat == 2 ? 'Rawat Jalan' : 'Rawat Inap',
			'nomor_rm' => $rData->NOMR,
			'nama_pasien' => $rData->NAMA,
			'tgl_lahir' => date('d-m-Y', strtotime($rData->TGLLAHIR)),
			'gender' => $rData->JENISKELAMIN == 'L' ? 1 : 2,
			'umur' => $arrUmur[0],
			'umur_satuan' => $arrUmur[1],

			'cob_cd' => str_pad($rData->COB_CARABAYAR_1, 4, '0', STR_PAD_LEFT) ?? '',
			'nama_cob' => $rData->nama_cob ?? '-',
			'lokasi' => $rData->nama_lokasi,
			'id_lokasi' => $rData->id_lokasi,
			'kasus_baru' => $rData->kasus_baru,
			'arr_payor' => $arrPayor,

			'sumber_data' => 'Asesmen belum ada',
			'icd10_text' => '',
			'icd9_text' => '',
			'diagnosa_text' => '',
			'procedure_text' => ''
		];

		$tmp_icd10 = $tmp_icd9 = '';
		if ($prediksi) {
			$rDiag = $this->mklaim->getDiagPrediksi($id_pasien, $id_daftar);
			if (!empty($rDiag)) {
				$data['sumber_data'] = $rDiag->sumber_data;
				$tmp_icd10 = $tmp_icd9 = $tmp_diag = $tmp_proc = '';
				for ($i = 1; $i <= 10; $i++) {
					$tmp_icd10 .= $rDiag->{'ICD_10DOK' . $i} != '' ? $rDiag->{'ICD_10DOK' . $i} . '#' : '';
					$tmp_icd9 .= $rDiag->{'ICD_9DOK' . $i} != '' ? $rDiag->{'ICD_9DOK' . $i} . '#' : '';
					$tmp_diag .= $rDiag->{'DIAGNOSA_MEDIS' . $i} != '' ? $rDiag->{'DIAGNOSA_MEDIS' . $i} . ' ; ' : '';
					$tmp_proc .= $rDiag->{'NAMA_ICD9' . $i} != '' ? $rDiag->{'NAMA_ICD9' . $i} . ' ; ' : '';
				}
				$tmp_icd10 = rtrim($tmp_icd10, '#');
				$tmp_icd9 = rtrim($tmp_icd9, '#');
				$data['icd10_text'] = $tmp_icd10;
				$data['icd9_text'] = $tmp_icd9;
				$data['diagnosa_text'] = rtrim($tmp_diag, ' ; ');
				$data['procedure_text'] = rtrim($tmp_proc, ' ; ');
			}

			// SEP PREDIKSI
			$kode_rs = '0187R018';
			$NO_SEP = $kode_rs . 'P' . $no_rawat;
			$data['coder_nik'] = '123123123123'; // default user inacbg

			$rKlaim = $this->mklaim->getKlaim($id_pasien, $id_daftar, true);
		} else {

			$NO_SEP = trim($rData->NO_SEP);
			$row = $this->mklaim->getNIK(session()->get('idp')); // 15-01-2026
			$data['coder_nik'] = !empty($row) ? $row->NIK : '';

			$rKlaim = $this->mklaim->getKlaim($id_pasien, $id_daftar);
		}

		if (empty($rKlaim)) {

			// kelas rawat
			// 3 = regular, 1 = eksekutif
			// if ($rData->EKSEKUTIF == 1 || $rData->JENISPOLY == 5) {
			// 	$kelas_rawat = 1;
			// }
			$id_kelas = '';
			if ($jenis_rawat == 2) { // 06-04-2026 rawat jalan = kelas 3
				$kelas_rawat = 3;
			} else {
				if (!empty($rData->KELAS_JKN)) {
					$id_kelas = $rData->KELAS_JKN;
				} elseif (!empty($rData->KELAS_RAWAT)) {
					$id_kelas = $rData->KELAS_RAWAT;
				}
				if ($id_kelas == 3) { // Mapping 3=1, 4=2, 5=3
					$kelas_rawat = 1;
				} elseif ($id_kelas == 4) {
					$kelas_rawat = 2;
				} else {
					$kelas_rawat = 3;
				}
			}

			// cara masuk
			$kdrujuk = $rData->KDRUJUK;
			if ($rData->JENISPOLY == '1') {
				$cara_masuk = 'emd';
			} elseif ($rData->id_lokasi == 18 && $jenis_rawat == 2) {
				$cara_masuk = 'rehab';
			} else {
				if ($kdrujuk == 1) {
					$cara_masuk = 'outp';
				} elseif ($kdrujuk == 2) {
					$cara_masuk = 'gp';
				} elseif ($kdrujuk == 3) {
					$cara_masuk = 'hosp-trans';
				} elseif ($kdrujuk == 4) {
					$cara_masuk = 'mp';
				} else {
					$cara_masuk = 'other';
				}
			}
			// cara pulang
			$status_pulang = $rData->kode_keluar;
			if ($status_pulang == '1') {
				$cara_pulang = 1;
			} elseif ($status_pulang == '8') {
				$cara_pulang = 4;
			} elseif ($status_pulang == '9') {
				$cara_pulang = 3;
			} else {
				$cara_pulang = 5;
			}

			$tgl_masuk = $rData->tgl_masuk;
			$tgl_pulang = $rData->tgl_keluar;
			$ts_keluar = strtotime($rData->tgl_keluar);
			if ($jenis_rawat == 2) { // RAJAL
				$tgl_pulang_pass = date('Y-m-d H:i:s', strtotime($tgl_masuk . ' + 1 hour'));
				$sameDates = $this->compareDatesOnly($rData->tgl_masuk, $rData->tgl_keluar); // 06-05-2026 tanggal keluar tidak sama
				if (!$sameDates) {
					$tgl_pulang = $tgl_pulang_pass;
				}
			} else { // RANAP
				$tgl_pulang_pass = date('Y-m-d H:i:s');
			}
			if ($ts_keluar === false || $ts_keluar <= 0) { // tanggal keluar kosong
				$tgl_pulang = $tgl_pulang_pass;
			}

			$dataKlaim = [ // default
				'id_klaim' => '',
				'new_claim' => '',
				'tgl_masuk' => $tgl_masuk, //dateformatindo($tgl_masuk, 92),
				'tgl_pulang' => $tgl_pulang, //dateformatindo($tgl_pulang, 92),
				'nomor_sep' => $NO_SEP, //($rData->NO_SEP),
				'nomor_kartu' => trim($rData->NOKARTU),
				'nama_dokter' => $rData->nama_dokter,
				'sistole' => $rData->TEKANAN_DARAH,
				'diastole' => $rData->TEKANAN_DARAH_DIASTOLE,
				'eksekutif' => $rData->EKSEKUTIF,
				'kelas_rawat' => $kelas_rawat,
				'cara_masuk' => $cara_masuk,
				'cara_pulang' => $cara_pulang,
				'response_idrg'	=> '',
				'diagnosa' => $tmp_icd10,
				'procedure' => $tmp_icd9,
				'diagnosa_inacbg' => '',
				'procedure_inacbg' => '',
				'grouper_idrg' => '',
				'idrg_final' => '',
				'grouper_inacbg_1' => '',
				'grouper_inacbg_2' => '',
				'cbg_code' => '',
				'inacbg_final' => '',
				'response_inacbg' => '',
				'special_cmg_option' => '',
				'special_cmg' => '',
				'alteplase_ind' => '',
				'dializer_single_use' => '',
				'kantong_darah' => '',

				'claim_final' => '',
				'claim_send' => '',
				'coder_info' => '',

				'payor_id' => '00003',
				//'payor_code' => '',
				'intensif' => '',
				'intensif_los' => '',
				'icu_los' => '',
				'ventilator' => '',
				'ventilator_start' => '',
				'ventilator_stop' => '',
				'ventilator_hour' => '',
				'upgrade_class_ind' => '',
				'upgrade_class' => '',
				'upgrade_class_los' => '',
				'birth_weight' => '',
				'tb' => '',
				'no_sitb' => '',
				'adl_sub_acute' => '',
				'adl_chronic' => '',
				'tarif_poli_eks' => '',
				'kode_tarif' => 'CS',
				'catatan' => '',

				'apgar_1' => ['', '', '', '', ''],
				'apgar_5' => ['', '', '', '', ''],
				'persalinan' => '',

			];

			// GET TARIF RS
			$billing = $this->getBilling($id_daftar); // 16-05-2026
			foreach ($billing as $kbill => $vbill) {
				foreach ($aTarif as $k => $v) {
					if ($kbill == $k) $aTarif[$k][2] = number_format($vbill, 0, ',', '.');
				}
			}
			$rObat = $this->mklaim->tarifObat($id_daftar); // 25-01-2026
			$aTarif[14][2] = number_format($rObat->INACBG, 0, ',', '.');
			$aTarif[15][2] = number_format($rObat->ALKES, 0, ',', '.'); // 03-07-2026
			$aTarif[16][2] = number_format($rObat->BMHP, 0, ',', '.'); // 03-07-2026
			$aTarif[18][2] = number_format($rObat->APOL, 0, ',', '.');

			//
		} else {
			$tgl_masuk = $rKlaim->TGL_MASUK;
			$tgl_pulang = $rKlaim->TGL_PULANG;

			if ($prediksi) {
				$coder_info = ($rKlaim->MOD_BY != '' ? 'updated : '  . $rKlaim->MOD_NAME . ' @ ' . date('d-m-Y H:i', strtotime($rKlaim->MOD_DATE)) : 'created : ' . $rKlaim->CREATED_NAME . ' @ ' . date('d-m-Y H:i', strtotime($rKlaim->CREATED_DATE)));
			} else {
				$coder_info = 'CODER : ' . $rKlaim->MOD_NAME . ' / NIK : ' . $rKlaim->CODER_NIK . ' - ' . ($rKlaim->MOD_BY != '' ? 'updated : ' . date('d-m-Y H:i', strtotime($rKlaim->MOD_DATE)) : 'created : ' . date('d-m-Y H:i', strtotime($rKlaim->CREATED_DATE)));
			}

			$dataKlaim = [ // load t_klaim
				'id_klaim' => $rKlaim->IDXKLAIM,
				'new_claim' => $rKlaim->NEW_CLAIM,
				'tgl_masuk' => $tgl_masuk, // dateformatindo($tgl_masuk, 92),
				'tgl_pulang' => $tgl_pulang, // dateformatindo($tgl_pulang, 92),
				'nomor_sep' => trim($rKlaim->NOMOR_SEP),
				'nomor_kartu' => trim($rKlaim->NOMOR_KARTU),
				'nama_dokter' => $rKlaim->NAMA_DOKTER,
				'sistole' => $rKlaim->SISTOLE,
				'diastole' => $rKlaim->DIASTOLE,
				'eksekutif' => $rKlaim->TARIF_POLI_EKS > 0 ? 1 : 0,
				'kelas_rawat' => $rKlaim->KELAS_RAWAT,
				'cara_masuk' => $rKlaim->CARA_MASUK,
				'cara_pulang' => $rKlaim->DISCHARGE_STATUS,
				'response_idrg'	=> $rKlaim->RESPONSE_IDRG,
				'diagnosa' => $rKlaim->DIAGNOSA != '' ? $rKlaim->DIAGNOSA : $tmp_icd10,
				'procedure' => $rKlaim->PROCEDURE != '' ? $rKlaim->PROCEDURE : $tmp_icd9,
				'diagnosa_inacbg' => $rKlaim->DIAGNOSA_INACBG,
				'procedure_inacbg' => $rKlaim->PROCEDURE_INACBG,
				'grouper_idrg' => $rKlaim->GROUPER_IDRG,
				'idrg_final' => $rKlaim->IDRG_FINAL,
				'grouper_inacbg_1' => $rKlaim->GROUPER_INACBG_1,
				'grouper_inacbg_2' => $rKlaim->GROUPER_INACBG_2,
				'cbg_code' => $rKlaim->CBG_CODE,
				'inacbg_final' => $rKlaim->INACBG_FINAL,
				'response_inacbg' => $rKlaim->RESPONSE_INACBG,
				'special_cmg_option' => $rKlaim->SPECIAL_CMG_OPTION,
				'special_cmg' => $rKlaim->SPECIAL_CMG,
				'alteplase_ind' => $rKlaim->ALTEPLASE_IND,
				'dializer_single_use' => $rKlaim->DIALIZER_SINGLE_USE,
				'kantong_darah' => $rKlaim->KANTONG_DARAH,

				'claim_final' => $rKlaim->CLAIM_FINAL,
				'claim_send' => $rKlaim->CLAIM_SEND,
				'coder_info' => $coder_info,
				'payor_id' => $rKlaim->PAYOR_ID,
				//'payor_code' => $rKlaim->PAYOR_CD,
				'intensif' => $rKlaim->ICU_INDIKATOR,
				'intensif_los' => $rKlaim->ICU_LOS,
				'ventilator' => $rKlaim->VENTILATOR_USE_IND,
				'ventilator_start' => $rKlaim->VENTILATOR_START_DTTM,
				'ventilator_stop' => $rKlaim->VENTILATOR_STOP_DTTM,
				'ventilator_hour' => $rKlaim->VENTILATOR_HOUR,
				'upgrade_class_ind' => $rKlaim->UPGRADE_CLASS_IND,
				'upgrade_class' => $rKlaim->UPGRADE_CLASS_CLASS,
				'upgrade_class_los' => $rKlaim->UPGRADE_CLASS_LOS,
				'birth_weight' => $rKlaim->BIRTH_WEIGHT,
				'tb' => $rKlaim->TUBERCULOSIS,
				'no_sitb' => $rKlaim->NOSITB,
				'adl_sub_acute' => $rKlaim->ADL_SUB_ACUTE,
				'adl_chronic' => $rKlaim->ADL_CHRONIC,
				'tarif_poli_eks' => number_format($rKlaim->TARIF_POLI_EKS, 0, '', '.'),
				'jenis_rawat' => $rKlaim->JENIS_RAWAT,
				'kode_tarif' => $rKlaim->KODE_TARIF,
				'catatan' => $rKlaim->CATATAN,

				'apgar_1' => explode('#', $rKlaim->APGAR_1),
				'apgar_5' => explode('#', $rKlaim->APGAR_5),
				'persalinan' => $rKlaim->PERSALINAN
			];

			$aTarif[2][2] = number_format($rKlaim->TARIF_PROSEDUR_NON_BEDAH, 0, ',', '.');
			$aTarif[3][2] = number_format($rKlaim->TARIF_PROSEDUR_BEDAH, 0, ',', '.');
			$aTarif[4][2] = number_format($rKlaim->TARIF_KONSULTASI, 0, ',', '.');
			$aTarif[5][2] = number_format($rKlaim->TARIF_TENAGA_AHLI, 0, ',', '.');
			$aTarif[6][2] = number_format($rKlaim->TARIF_KEPERAWATAN, 0, ',', '.');
			$aTarif[7][2] = number_format($rKlaim->TARIF_PENUNJANG, 0, ',', '.');
			$aTarif[10][2] = number_format($rKlaim->TARIF_RADIOLOGI, 0, ',', '.');
			$aTarif[8][2] = number_format($rKlaim->TARIF_LABORATORIUM, 0, ',', '.');
			$aTarif[9][2] = number_format($rKlaim->TARIF_PELAYANAN_DARAH, 0, ',', '.');
			$aTarif[11][2] = number_format($rKlaim->TARIF_REHABILITASI, 0, ',', '.');
			$aTarif[12][2] = number_format($rKlaim->TARIF_KAMAR, 0, ',', '.');
			$aTarif[13][2] = number_format($rKlaim->TARIF_RAWAT_INTENSIF, 0, ',', '.');
			$aTarif[14][2] = number_format($rKlaim->TARIF_OBAT, 0, ',', '.');
			$aTarif[18][2] = number_format($rKlaim->TARIF_OBAT_KRONIS, 0, ',', '.');
			$aTarif[19][2] = number_format($rKlaim->TARIF_OBAT_KEMOTERAPI, 0, ',', '.');
			$aTarif[15][2] = number_format($rKlaim->TARIF_ALKES, 0, ',', '.');
			$aTarif[16][2] = number_format($rKlaim->TARIF_BMHP, 0, ',', '.');
			$aTarif[17][2] = number_format($rKlaim->TARIF_SEWA_ALAT, 0, ',', '.');
		}
		$data['aTarif'] = $aTarif;

		// 	// los
		// $start = new DateTime($tgl_masuk);
		// $end = new DateTime($tgl_pulang);
		// $selisih = $start->diff($end);
		// $los = $selisih->days == 0 ? 1 : $selisih->days;
		$dataKlaim['los'] = ((strtotime(date('Y-m-d', strtotime($tgl_pulang))) - strtotime(date('Y-m-d', strtotime($tgl_masuk)))) / (60 * 60 * 24)) + 1; // 03-03-2026 eKlaim H+1


		return array_replace($data, $dataKlaim);
	}

	public function coding()
	{
		$menuid = 170;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$get['pelayanan'] = $this->request->getGet('pelayanan');
		$get['id_pasien'] = $this->request->getGet('id_pasien');
		$get['id_daftar'] = $this->request->getGet('id_daftar');
		$get['no_rawat'] = $this->request->getGet('no_rawat');
		$get['reset_tarif'] = $this->request->getGet('reset_tarif');

		$data = $this->fillDataKlaim($get);
		$data['content_title'] = 'Coding Klaim ' . $data['nama_rawat'];
		$data['menunav'] =  $this->lapp->menu_navigation(82);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . 'form/fklaim_view', $data);
	}

	public function ajaxIDRG()
	{
		$exp = explode('#', $_POST['kode']);
		$result = [];
		if (!empty(array_filter($exp))) {
			foreach ($exp as $val) {
				$multiplicity = 1;
				if ($_POST['system'] == 'ICD9') {
					$exp_multi = explode('+', $val); // clean multi
					$val = $exp_multi[0];
					$multiplicity = isset($exp_multi[1]) ? $exp_multi[1] : 1;
				} else {
					$val = $val;
				}
				$row = $this->mklaim->getIDRG($val, $_POST['system']);
				$result[] = [
					'label' => $row->CODE . ' - ' . $row->DESCRIPTION,
					'value' => $row->CODE,
					'desc' => $row->DESCRIPTION,
					'VALIDCODE' => $row->VALIDCODE,
					'ACCPDX' => $row->ACCPDX,
					'ASTERISK' => $row->ASTERISK,
					'multiplicity' => $multiplicity
				];
			}
		}
		return json_encode($result);
	}

	public function ajaxINACBG()
	{
		$exp = explode('#', $_POST['kode']);
		$result = [];
		if (!empty(array_filter($exp))) {
			foreach ($exp as $val) {
				$row = $this->mklaim->getINACBG($val, $_POST['system']);
				if ($row) {
					$result[] = [
						'label' => $row->CODE . ' - ' . $row->DESCRIPTION,
						'value' => $row->CODE,
						'desc' => $row->DESCRIPTION,
						'VALIDCODE' => $row->VALIDCODE,
						'message' => ''
					];
				} else {
					$row = $this->mklaim->getIDRG($val, $_POST['system']); // 30-11-2025 fix kode not found result import : Try cek on m_idrg
					$desc = $row ? $row->DESCRIPTION : '';
					$result[] = [
						'label' => $val . ' - ' . $desc,
						'value' => $val,
						'desc' => $desc,
						'VALIDCODE' => 0,
						'message' => '&nbsp;<span class="badge bg-danger">Not Valid Code</span>'
					];
				}
			}
		}
		return json_encode($result);
	}

	public function fillTarif()
	{
		$id_daftar = $this->request->getPost('id_daftar');
		$aTarif = $this->aTarif;

		$billing = $this->getBilling($id_daftar); // 16-05-2026
		foreach ($billing as $kbill => $vbill) {
			foreach ($aTarif as $k => $v) {
				if ($kbill == $k) $aTarif[$k][2] = number_format($vbill, 0, ',', '.');
			}
		}

		$rObat = $this->mklaim->tarifObat($id_daftar); // 25-01-2026
		$aTarif[14][2] = number_format($rObat->INACBG, 0, ',', '.');
		$aTarif[15][2] = number_format($rObat->ALKES, 0, ',', '.'); // 03-07-2026
		$aTarif[16][2] = number_format($rObat->BMHP, 0, ',', '.'); // 03-07-2026
		$aTarif[18][2] = number_format($rObat->APOL, 0, ',', '.');
		echo json_encode($aTarif);
	}

	public function save()
	{

		// $post = $this->request->getPost();
		// echo json_encode($post);
		// return false;

		// parse_str($_REQUEST['params'], $p);

		$bh = $this->bpjshelper;

		$data = [
			'IDXDAFTAR' 				=> $this->request->getPost('id_daftar'),
			'IDXPASIEN' 				=> $this->request->getPost('id_pasien'),
			'NORAWAT' 					=> $this->request->getPost('no_rawat'),
			'NOMR' 						=> $this->request->getPost('nomor_rm'),
			'JENIS_RAWAT' 				=> $this->request->getPost('jenis_rawat'),
			'KELAS_RAWAT' 				=> $this->request->getPost('kelas_rawat'),
			'NOMOR_KARTU' 				=> $this->request->getPost('nomor_kartu'),
			'NOMOR_SEP' 				=> $this->request->getPost('nomor_sep'),
			'PAYOR_ID' 					=> sprintf('%05d', $this->request->getPost('payor_id')),
			'PAYOR_CD' 					=> $this->request->getPost('payor_cd'),
			// //--    'cob_cd' => $this->input->post('cob_cd'),
			'TUBERCULOSIS' 				=> $this->request->getPost('tb'),
			'NOSITB' 					=> $this->request->getPost('no_sitb'),
			'CARA_MASUK' 				=> $this->request->getPost('cara_masuk'),
			'JENIS_RAWAT' 				=> $this->request->getPost('jenis_rawat'),
			'KELAS_RAWAT' 				=> $this->request->getPost('kelas_rawat'),
			'UPGRADE_CLASS_IND' 		=> $this->request->getPost('upgrade_class_ind'),
			'UPGRADE_CLASS_CLASS' 		=> $this->request->getPost('upgrade_class'),
			'UPGRADE_CLASS_LOS' 		=> $this->request->getPost('upgrade_class_los'),
			//	'upgrade_class_payor' => isset($this->request->getPost('upgrade_class_payor')) ? $this->request->getPost('upgrade_class_payor') : '',
			'TGL_MASUK' 				=> date('Y-m-d H:i', strtotime($this->request->getPost('tgl_masuk'))),
			'TGL_PULANG' 				=> date('Y-m-d H:i', strtotime($this->request->getPost('tgl_pulang'))),
			'DISCHARGE_STATUS' 			=> $this->request->getPost('cara_pulang'),
			'ICU_INDIKATOR' 			=> $this->request->getPost('intensif'),
			'ICU_LOS' 					=> $this->request->getPost('intensif_los'),
			'VENTILATOR_USE_IND' 		=> $this->request->getPost('ventilator'),
			'VENTILATOR_HOUR' 			=> $this->request->getPost('ventilator_hour'),
			'VENTILATOR_START_DTTM' 	=> $this->request->getPost('ventilator_start'),
			'VENTILATOR_STOP_DTTM' 		=> $this->request->getPost('ventilator_stop'),
			'NAMA_DOKTER' 				=> $this->request->getPost('nama_dokter'),
			'KODE_TARIF' 				=> $this->request->getPost('kode_tarif'),
			'SISTOLE' 					=> $this->request->getPost('sistole'),
			'DIASTOLE' 					=> $this->request->getPost('diastole'),
			'BIRTH_WEIGHT' 				=> $this->request->getPost('birth_weight'),
			'TARIF_PROSEDUR_NON_BEDAH' 	=> $bh->tarif_convert(2, $this->request->getPost('tarif_prosedur_non_bedah')),
			'TARIF_PROSEDUR_BEDAH' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_prosedur_bedah')),
			'TARIF_KONSULTASI' 			=> $bh->tarif_convert(2, $this->request->getPost('tarif_konsultasi')),
			'TARIF_TENAGA_AHLI' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_tenaga_ahli')),
			'TARIF_KEPERAWATAN' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_keperawatan')),
			'TARIF_PENUNJANG' 			=> $bh->tarif_convert(2, $this->request->getPost('tarif_penunjang')),
			'TARIF_RADIOLOGI' 			=> $bh->tarif_convert(2, $this->request->getPost('tarif_radiologi')),
			'TARIF_LABORATORIUM' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_laboratorium')),
			'TARIF_PELAYANAN_DARAH' 	=> $bh->tarif_convert(2, $this->request->getPost('tarif_pelayanan_darah')),
			'TARIF_REHABILITASI' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_rehabilitasi')),
			'TARIF_KAMAR' 				=> $bh->tarif_convert(2, $this->request->getPost('tarif_kamar')),
			'TARIF_RAWAT_INTENSIF' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_rawat_intensif')),
			'TARIF_OBAT' 				=> $bh->tarif_convert(2, $this->request->getPost('tarif_obat')),
			'TARIF_OBAT_KRONIS' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_obat_kronis')),
			'TARIF_OBAT_KEMOTERAPI' 	=> $bh->tarif_convert(2, $this->request->getPost('tarif_obat_kemoterapi')),
			'TARIF_ALKES' 				=> $bh->tarif_convert(2, $this->request->getPost('tarif_alkes')),
			'TARIF_BMHP' 				=> $bh->tarif_convert(2, $this->request->getPost('tarif_bmhp')),
			'TARIF_SEWA_ALAT' 			=> $bh->tarif_convert(2, $this->request->getPost('tarif_sewa_alat')),
			'TARIF_TOTAL'				=> $bh->tarif_convert(2, $this->request->getPost('tarif_total_rs')),
			// //-- 'kantong_darah' => NULL, 'cbg_base_tariff' => NULL, 'cbg_code' => NULL, 'cbg_description' => NULL, 'special_cmg_procedure' => NULL, 'special_cmg_procedure_desc' => NULL, 'procedure_tariff' => NULL, 'special_cmg_prosthesis' => NULL, 'special_cmg_prosthesis_desc' => NULL, 'prosthesis_tariff' => NULL, 'special_cmg_investigation' => NULL, 'special_cmg_investigation_desc' => NULL, 'investigation_tariff' => NULL, 'special_cmg_drug' => NULL, 'special_cmg_drug_desc' => NULL, 'drug_tariff' => NULL, 'cbg_tariff' => NULL, 'add_payment_amt' => NULL, 'add_payment_pct' => NULL, 'mdc_number' => NULL, 'mdc_description' => NULL, 'drg_code' => NULL, 'drg_description' => NULL, 

			'CODER_NIK' 				=> $this->request->getPost('coder_nik'),
			'STATUSID' 					=> 1,
			// 'status_klaim' => 'grouping',
			// 'registry_id' => $id_reg,
			// //-- 'usia_kehamilan' => NULL, 'gravida' => NULL, 'partus' => NULL, 'abortus' => NULL,
			// //-- 'appear_1' => NULL, 'pulse_1' => NULL, 'grimace_1' => NULL, 'activity_1' => NULL, 'resp_1' => NULL, 'appear_5' => NULL, 'pulse_5' => NULL, 'grimace_5' => NULL, 'activity_5' => NULL, 'resp_5' => NULL
			'APGAR_1' 					=> implode('#', $this->request->getPost('apgar_1')),
			'APGAR_5' 					=> implode('#', $this->request->getPost('apgar_5')),
			// 'DIALIZER_SINGLE_USE' 		=> $this->request->getPost('dializer_single_use'),
			// 'KANTONG_DARAH' 			=> $this->request->getPost('kantong_darah'),

			'ADL_SUB_ACUTE' 			=> $this->request->getPost('adl_sub_acute'),
			'ADL_CHRONIC' 				=> $this->request->getPost('adl_chronic'),
			'TARIF_POLI_EKS' 			=> $bh->tarif_convert(2, $this->request->getPost('tarif_poli_eks'))
		];

		// echo json_encode($p);
		// return false;
		$msg = '';

		if ($this->request->getPost('new_claim') != '1') {
			$response = $this->leklaim->newClaim(
				[
					'nomor_kartu' 	=> $this->request->getPost('nomor_kartu'),
					'nomor_sep' 	=>  $this->request->getPost('nomor_sep'),
					'nomor_rm' 		=> $this->request->getPost('nomor_rm'),
					'nama_pasien' 	=> $this->request->getPost('nama_pasien'),
					'tgl_lahir' 	=> date('Y-m-d', strtotime($this->request->getPost('tgl_lahir'))),
					'gender' 		=> $this->request->getPost('gender')
				]
			);
			if (!empty($response) && $response['metadata']['code'] == 200) {
				$data = array_merge($data,  [
					'NEW_CLAIM' => 1,
					'CBG_PATIENT_ID' => $response["response"]["patient_id"],
					'CBG_ADMISSION_ID' => $response["response"]["admission_id"],
					'CBG_HOSPITAL_ID' => $response["response"]["hospital_admission_id"],
					//	'jenis_rawat' => $this->input->post('jenis_rawat'),
				]);
				$msg .= "New Claim : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
			} elseif ($response["metadata"]["code"] == "400") {
				//"message": "Duplikasi nomor SEP", "error_no": "E2007"
				if (isset($response["metadata"]["error_no"]) && $response["metadata"]["error_no"] == "E2007") {
					$data = array_merge($data, ['NEW_CLAIM' => 1]);
				}
				$msg .= "New Claim : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
			}
			// ob_flush(); // set_claim_data wait...
			// flush();
		}

		//---- SET CLAIM DATA
		$response = $this->leklaim->setClaimData($data);
		if ($response["metadata"]["code"] == 200) {
			$data['SET_CLAIM_DATA'] =  1;
			$st = true;
			$msg .= "Set Claim Data : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		} else {
			$data['SET_CLAIM_DATA'] =  0;
			$st = false;
			$msg .= "Set Claim Data : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		}
		$data['JSON_RESPONSE'] = json_encode($response);

		$id_klaim = $this->request->getPost('id_klaim');
		if ($id_klaim == '') {
			$rKlaim = $this->mklaim->getKlaim($this->request->getPost('id_pasien'), $this->request->getPost('id_daftar')); // 08-07-2026 cek ulang hindari double
			if (!empty($rKlaim->IDXKLAIM)) $id_klaim = $rKlaim->IDXKLAIM;
		}
		if ($id_klaim != '') {
			$data['MOD_BY'] = session()->get('idp');
			$bSave = $this->mklaim->updateKlaim($data, $id_klaim);
			$tSave = 'Update Data ';
		} else {
			$data['CREATED_BY'] = session()->get('idp');
			$bSave = $this->mklaim->insertKlaim($data);
			$tSave = 'Simpan Data ';
		}
		$msg .= $tSave . ($bSave ? 'Berhasil !' : 'Gagal !');

		// echo json_encode($data);
		// return false;

		echo $this->message($msg, $st);

		// }
	}

	#endregion

	#region GROUPING

	function setDiagnosaIDRG($data)
	{
		extract($data);
		$msg = "";

		$st = $this->mklaim->updateKlaim([
			'DIAGNOSA' => $diagnosa,
			'PROCEDURE' => $procedure,
			'MOD_BY' => session()->get('idp')
		], $id_klaim);

		if ($st) {
			$msg .= "Simpan iDRG Berhasil <br>";
		} else {
			$msg .= "Simpan iDRG Gagal <br>";
		}

		$return = true;
		$response = [];

		if ($return) {
			$response = $this->leklaim->idrgDiagnosaSet(['nomor_sep' => $nomor_sep, 'diagnosa' => $diagnosa]);
			$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
			if ($flag == 0) $return = false;
			$this->mklaim->updateKlaim(['IDRG_DIAGNOSA' => $flag, 'MOD_BY' => session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
			$msg .= "IDRG Diagnosa  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		}

		if ($return) {
			if ($procedure == '') $procedure = '#'; // 13-03-2026
			$response = $this->leklaim->idrgProcedureSet(['nomor_sep' => $nomor_sep, 'procedure' => $procedure]);
			$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
			if ($flag == 0) $return = false;
			$this->mklaim->updateKlaim(['IDRG_PROCEDURE' => $flag, 'MOD_BY' => session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
			$msg .= "IDRG Procedure  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		}

		return ['msg' => $msg, 'return' => $return];
	}

	function groupingStageIDRG($data)
	{
		extract($data);
		$return = false;
		$msg = '';
		$mdc_number = $drg_description = '';
		$request = [
			'nomor_sep' => $nomor_sep,
			'stage' => $stage
		];
		if ($stage == 2 && $topup_codes != '') $request['topup_codes'] = $topup_codes;
		$response = $this->leklaim->grouperIdrg($request);
		if ($response["metadata"]["code"] == 200) {
			$mdc_number = $response["response_idrg"]["mdc_number"];
			$drg_description = $response["response_idrg"]["drg_description"];
			$response_idrg = $response["response_idrg"];
			$dataUpdate = [
				'GROUPER_IDRG' => 1,
				'MDC_NUMBER' => $mdc_number,
				'MDC_DESCRIPTION' => $response_idrg["mdc_description"],
				'DRG_CODE' => $response_idrg["drg_code"],
				'DRG_DESCRIPTION' => $drg_description,
				'COST_WEIGHT' => $response_idrg["cost_weight"],
				'NBR' => $response_idrg["nbr"],
				'RESPONSE_IDRG' => json_encode($response["response_idrg"]),
				'JSON_RESPONSE' => json_encode($response),
				'MOD_BY' => session()->get('idp')
			];
			if ($stage == 2) {
				$dataUpdate['IDRG_TOPUP'] = $response_idrg["topup"][0]["cost_weight"]; // varchar 18-06-2026
				$dataUpdate['TARIF_IDRG'] =  round((float)$response_idrg["nbr"] * ((float)$response_idrg["cost_weight"] + (float)$response_idrg["topup"][0]["cost_weight"]), 0, PHP_ROUND_HALF_UP);
			} else {
				$dataUpdate['TARIF_IDRG'] =  round((float)$response_idrg["nbr"] * ((float)$response_idrg["cost_weight"]), 0, PHP_ROUND_HALF_UP);
			}
			if (isset($response_idrg["kris_cost_weight"])) { // 08-07-2026
				$dataUpdate['COST_WEIGHT_KRIS'] = (float)$response_idrg["kris_cost_weight"];
			}
			$return = true;
		} else {
			$dataUpdate = [
				'GROUPER_IDRG' => 0,
				'JSON_RESPONSE' => json_encode($response),
				'MOD_BY' => session()->get('idp')
			];
			$return = false;
		}

		$this->mklaim->updateKlaim($dataUpdate, $id_klaim);
		if ($mdc_number == 36) {
			$return = false;
			$msg .= "<span style='color:blue'><b>Ungroupable IDRG</b> :<br>" . $drg_description . "</span>";
		} else {
			$msg .= "Grouping IDRG  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		}

		return ['msg' => $msg, 'return' => $return];
	}

	public function groupingIDRG()
	{

		$p = $this->request->getPost();

		$id_klaim = $p['id_klaim'];
		$nomor_sep = $p['nomor_sep'];
		// echo json_encode($p);
		// return false;
		if ($id_klaim == '' || $nomor_sep == '') return false;

		$return = false;
		$resp1 = $this->setDiagnosaIDRG([
			'id_klaim' => $id_klaim,
			'nomor_sep' => $nomor_sep,
			'diagnosa' => $p['diagnosa'],
			'procedure' => $p['procedure']
		]);
		$msg = $resp1['msg'];
		$return = $resp1['return'];

		if ($return) {
			$resp2 = $this->groupingStageIDRG([
				'id_klaim' => $id_klaim,
				'nomor_sep' => $nomor_sep,
				'stage' => 1
			]);
			$msg .= $resp2['msg'];
			$return = $resp2['return'];
		}

		//echo json_encode($hasil);
		echo $this->message($msg, $return);
	}

	public function finalIDRG()
	{
		// echo json_encode($_POST);
		// return false;
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		$topup_codes = $this->request->getPost('topup_code');
		// $topup_cost_weight = $this->request->getPost('topup_cost_weight');

		if ($id_klaim == '' || $nomor_sep == '') return false;

		$msg = '';
		if ($topup_codes != '') {
			$resp2 = $this->groupingStageIDRG([
				'id_klaim' => $id_klaim,
				'nomor_sep' => $nomor_sep,
				'stage' => 2,
				'topup_codes' => $topup_codes,
			]);
			$msg .= $resp2['msg'];
		}

		$response = $this->leklaim->methodRequest(['method' => 'idrg_grouper_final', 'nomor_sep' => $nomor_sep]);
		$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
		$this->mklaim->updateKlaim(['IDRG_FINAL' => $flag, 'MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
		$msg .= "Final IDRG  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		//echo json_encode($response);
		echo $this->message($msg, ($flag == 1 ? true : false));
	}

	public function editIDRG()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->methodRequest(['method' => 'idrg_grouper_reedit', 'nomor_sep' => $nomor_sep]);
		if ($response["metadata"]["code"] == 200) {
			$data = ['IDRG_FINAL' => 0, 'INACBG_FINAL' => 0];
			$st = true;
		} else {
			$data = [];
			$st = false;
		}
		$this->mklaim->updateKlaim(array_merge($data, ['MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)]), $id_klaim);
		$msg = "Re-Edit IDRG  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, $st);
	}

	public function importCoding()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$msg_get = '';
		$response = $this->leklaim->methodRequest(['method' => 'idrg_to_inacbg_import', 'nomor_sep' => $nomor_sep]);
		if ($response["metadata"]["code"] == 200) {
			$response_diagnosa = $this->leklaim->methodRequest(['method' => 'inacbg_diagnosa_get', 'nomor_sep' => $nomor_sep]);
			$msg_get .= "Get Diagnosa  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
			$response_procedure = $this->leklaim->methodRequest(['method' => 'inacbg_procedure_get', 'nomor_sep' => $nomor_sep]);
			$msg_get .= "Get Procedure  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
			$st = true;
		} else {
			$response_diagnosa = $response_procedure = '';
			$st = false;
		}
		$this->mklaim->updateKlaim(['IMPORT_CODING' => ($st ? 1 : 0), 'MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);

		$msg = "Import Coding  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>" . $msg_get;
		echo json_encode(['import' => $response, 'diagnosa' => $response_diagnosa, 'procedure' => $response_procedure, 'msg' => $msg, 'st' => $st]);
	}

	public function groupingINACBG()
	{
		$p = $this->request->getPost();

		$id_klaim = $p['id_klaim'];
		$nomor_sep = $p['nomor_sep'];
		// echo json_encode($p);
		// return false;
		if ($id_klaim == '' || $nomor_sep == '') return false;

		$diagnosa = $p['diagnosa_ina'];
		$procedure = $p['procedure_ina'];

		$msg = "";
		$st = $this->mklaim->updateKlaim([
			'DIAGNOSA_INACBG' => $diagnosa,
			'PROCEDURE_INACBG' => $procedure,
			'MOD_BY' => session()->get('idp')
		], $id_klaim);

		if ($st) {
			$msg .= "Simpan INACBG Berhasil <br>";
		} else {
			$msg .= "Simpan INACBG Gagal <br>";
		}

		$return = true;
		$response = [];

		if ($return) {
			$response = $this->leklaim->inacbgDiagnosaSet(['nomor_sep' => $nomor_sep, 'diagnosa' => $diagnosa]);
			$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
			if ($flag == 0) $return = false;
			$this->mklaim->updateKlaim(['INACBG_DIAGNOSA' => $flag, 'MOD_BY' => session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
			$msg .= "INACBG Diagnosa  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		}

		if ($return) {
			if ($procedure == '') $procedure = '#'; // 13-03-2026
			$response = $this->leklaim->inacbgProcedureSet(['nomor_sep' => $nomor_sep, 'procedure' => $procedure]);
			$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
			if ($flag == 0) $return = false;
			$this->mklaim->updateKlaim(['INACBG_PROCEDURE' => $flag, 'MOD_BY' => session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
			$msg .= "INACBG Procedure  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		}

		if ($return) {
			$response = $this->leklaim->grouperInacbg1(['nomor_sep' => $nomor_sep]);
			if ($response["metadata"]["code"] == 200) {
				$resInacbg = isset($response['response_inacbg']) ? $response['response_inacbg'] : '';
				$dataUpdate = [
					'GROUPER_INACBG_1' => 1,
					'CBG_CODE' => $resInacbg["cbg"]["code"],
					'CBG_DESCRIPTION' => $resInacbg["cbg"]["description"],
					'CBG_TARIF' => isset($resInacbg["tariff"]) ? $resInacbg["tariff"] : '',
					'BASE_TARIF' => isset($resInacbg["base_tariff"]) ? $resInacbg["base_tariff"] : '',
					'INACBG_VERSION' =>  $resInacbg["inacbg_version"],
					'SPECIAL_CMG_OPTION' => isset($response['special_cmg_option']) ? json_encode($response['special_cmg_option']) : '',
					'RESPONSE_INACBG' => isset($response['response_inacbg']) ? json_encode($response['response_inacbg']) : '',
					'JSON_RESPONSE' => json_encode($response),
					'MOD_BY' => session()->get('idp')
				];
				if (substr($resInacbg["cbg"]["code"], 0, 1) == 'X') { // 30-11-2025 fix ungroupable
					// fail
					$msg .= "Grouping INACBG : " . $resInacbg["cbg"]["description"] . " " . $resInacbg["cbg"]["code"] . "<br>";
					$return = false;
				} else {
					// success
					$msg .= "Grouping INACBG : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
				}
			} else {
				$dataUpdate = [
					'GROUPER_INACBG_1' => 0,
					'JSON_RESPONSE' => json_encode($response),
					'MOD_BY' => session()->get('idp')
				];
				// fail
				$msg .= "Grouping INACBG : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
				$return = false;
			}

			$this->mklaim->updateKlaim($dataUpdate, $id_klaim);
		}
		echo $this->message($msg, $return);
	}

	public function groupingINACBG2() // STAGE 2
	{
		$p = $this->request->getPost();

		$id_klaim = $p['id_klaim'];
		$nomor_sep = $p['nomor_sep'];
		if ($id_klaim == '' || $nomor_sep == '') return false;

		$special_cmg = "";
		if (!empty($p["special_cmg"])) {
			$data_special_cmg = [];
			foreach ($p["special_cmg"] as $val) {
				if ($val != "") { // clean empty
					$data_special_cmg[] = $val;
				}
			}
			$special_cmg = implode("#", $data_special_cmg);
		}

		$msg = "";

		$response = $this->leklaim->grouperInacbg2(['nomor_sep' => $nomor_sep, 'special_cmg' => $special_cmg]);
		if ($response["metadata"]["code"] == 200) {
			$dataUpdate = [
				'GROUPER_INACBG_2' => 1,
				'CBG_CODE' => $response["response_inacbg"]["cbg"]["code"],
				'CBG_DESCRIPTION' => $response["response_inacbg"]["cbg"]["description"],
				'CBG_TARIF' => isset($response["response_inacbg"]["tariff"]) ? $response["response_inacbg"]["tariff"] : '',
				'BASE_TARIF' => isset($response["response_inacbg"]["base_tariff"]) ? $response["response_inacbg"]["base_tariff"] : '',
				'INACBG_VERSION' =>  $response["response_inacbg"]["inacbg_version"],
				'SPECIAL_CMG' => $special_cmg,
				'RESPONSE_INACBG' => isset($response['response_inacbg']) ? json_encode($response['response_inacbg']) : '',
				'JSON_RESPONSE' => json_encode($response),
				'MOD_BY' =>  session()->get('idp')
			];
			$st = true;
		} else {
			$dataUpdate = [
				'GROUPER_INACBG_2' => 0,
				'JSON_RESPONSE' => json_encode($response),
				'MOD_BY' =>  session()->get('idp')
			];
			$st = false;
		}

		$this->mklaim->updateKlaim($dataUpdate, $id_klaim);

		$msg .= "Grouping INACBG Stage 2 : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";

		echo $this->message($msg, $st);
	}

	public function finalINACBG()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		// echo json_encode($this->request->getPost());
		// return false;

		$msg = '';
		// 01-04-2026 -- SAVE ALTEPLASE, DIALIZER_SINGLE_USE, KANTONG_DARAH
		$alteplase = $this->request->getPost('alteplase_ind');
		$dializer_single_use = $this->request->getPost('dializer_single_use');
		$kantong_darah = $this->request->getPost('kantong_darah');

		if ($alteplase != '' || $dializer_single_use != '' || $kantong_darah != '') {
			// Edit IDRG
			$resp1 = $this->leklaim->methodRequest(['method' => 'idrg_grouper_reedit', 'nomor_sep' => $nomor_sep]);
			$msg .= "Reedit IDRG : " . $resp1["metadata"]["message"] . " (" . $resp1["metadata"]["code"] . ") <br>";
			// Set Claim Data
			$resp2 = $this->leklaim->setClaimDataFinal([
				'alteplase_ind' => $alteplase,
				'dializer_single_use' => $dializer_single_use,
				'kantong_darah' => $kantong_darah,
				'nomor_sep' => $this->request->getPost('nomor_sep'),
				'coder_nik' => $this->request->getPost('coder_nik'),
				'payor_id' => $this->request->getPost('payor_id'),
			]);
			$msg .= "Set Claim Data : " . $resp2["metadata"]["message"] . " (" . $resp2["metadata"]["code"] . ") <br>";
			// Final IDRG
			$resp3 = $this->leklaim->methodRequest(['method' => 'idrg_grouper_final', 'nomor_sep' => $nomor_sep]);
			$msg .= "Final IDRG : " . $resp3["metadata"]["message"] . " (" . $resp3["metadata"]["code"] . ") <br>";
			// Grouping INACBG
			$resp4 = $this->leklaim->grouperInacbg1(['nomor_sep' => $nomor_sep]);
			$msg .= "Final IDRG : " . $resp4["metadata"]["message"] . " (" . $resp4["metadata"]["code"] . ") <br>";

			$resInacbg = isset($resp4['response_inacbg']) ? $resp4['response_inacbg'] : '';
			$dataUpdate = [
				'ALTEPLASE_IND' => $alteplase,
				'DIALIZER_SINGLE_USE' => $dializer_single_use,
				'KANTONG_DARAH' => $kantong_darah,

				'GROUPER_INACBG_1' => 1,
				'CBG_CODE' => $resInacbg["cbg"]["code"],
				'CBG_DESCRIPTION' => $resInacbg["cbg"]["description"],
				'CBG_TARIF' => isset($resInacbg["tariff"]) ? $resInacbg["tariff"] : '',
				'BASE_TARIF' => isset($resInacbg["base_tariff"]) ? $resInacbg["base_tariff"] : '',
				'INACBG_VERSION' =>  $resInacbg["inacbg_version"],
				'SPECIAL_CMG_OPTION' => isset($resp4['special_cmg_option']) ? json_encode($resp4['special_cmg_option']) : '',
				'RESPONSE_INACBG' => isset($resp4['response_inacbg']) ? json_encode($resp4['response_inacbg']) : '',
				'JSON_RESPONSE' => json_encode($resp4),
				'MOD_BY' => session()->get('idp')
			];
			$this->mklaim->updateKlaim($dataUpdate, $id_klaim);
		}

		$response = $this->leklaim->methodRequest(['method' => 'inacbg_grouper_final', 'nomor_sep' => $nomor_sep]);
		$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
		$this->mklaim->updateKlaim(['INACBG_FINAL' => $flag, 'MOD_BY' => session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
		$msg .= "Final INACBG : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, ($flag == 1 ? true : false));
	}

	public function editINACBG()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->methodRequest(['method' => 'inacbg_grouper_reedit', 'nomor_sep' => $nomor_sep]);
		if ($response["metadata"]["code"] == 200) {
			$data = ['INACBG_FINAL' => 0];
			$st = true;
		} else {
			$data = [];
			$st = false;
		}
		$this->mklaim->updateKlaim(array_merge($data, ['MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)]), $id_klaim);

		$msg = "Re-Edit INACBG  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, $st);
	}

	#endregion

	#region CLAIM

	public function claimFinal()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		$coder_nik = $this->request->getPost('coder_nik');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->claimFinal(['nomor_sep' => $nomor_sep, 'coder_nik' => $coder_nik]);
		$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
		$this->mklaim->updateKlaim(['CLAIM_FINAL' => $flag, 'MOD_BY' => session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
		$msg = "Final Klaim  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, ($flag == 1 ? true : false));
	}

	public function editClaim()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->methodRequest(['method' => 'reedit_claim', 'nomor_sep' => $nomor_sep]);
		if ($response["metadata"]["code"] == 200) {
			$data = ['CLAIM_FINAL' => 0];
			$st = true;
		} else {
			$data = [];
			$st = false;
		}
		$this->mklaim->updateKlaim(array_merge($data, ['MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)]), $id_klaim);
		$msg = "Re-Edit CLAIM  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, $st);
	}

	public function printClaim()
	{
		$nomor_sep = $this->request->getGet('nosep');
		if ($nomor_sep != '') {
			$response = $this->leklaim->claimPrint($nomor_sep);
			if (isset($response["metadata"]["code"])) {
				if ($response["metadata"]["code"] == 200) {
					$pdf = base64_decode($response["data"]);
					file_put_contents(FCPATH . "klaim.pdf", $pdf);
					header("Content-type:application/pdf");
					header("Content-Disposition:attachment;filename=eKlaim_" . $nomor_sep . ".pdf");
					echo $pdf;
					echo $this->message("Berhasil Print Klaim", true);
				} else {
					echo $this->message("Gagal Print Klaim", false);
				}
			} else {
				echo json_encode($response);
			}
		}
	}

	public function sendClaim()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->methodRequest(['method' => 'send_claim_individual', 'nomor_sep' => $nomor_sep]);
		$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
		$this->mklaim->updateKlaim(['CLAIM_SEND' => $flag, 'MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
		$msg = "Send Claim  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, ($flag == 1 ? true : false));
	}

	public function deleteClaim()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		$coder_nik = $this->request->getPost('coder_nik');
		if ($id_klaim == '' || $nomor_sep == '' || $coder_nik == '') return false;
		$response = $this->leklaim->deleteClaim(['nomor_sep' => $nomor_sep, 'coder_nik' => $coder_nik]);
		$flag = $response["metadata"]["code"] == 200 ? 0 : 1;
		$this->mklaim->updateKlaim(['STATUSID' =>  $flag, 'MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
		$msg = "Delete Claim  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, ($flag == 0 ? true : false));
	}

	public function validasiSITB()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		$nomor_sitb = $this->request->getPost('nomor_sitb');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->validasiSITB(['nomor_sep' => $nomor_sep, 'nomor_sitb' => $nomor_sitb]);
		$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
		$this->mklaim->updateKlaim(['SITB_VALIDATE' => $flag, 'MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
		//$msg = "SITB Validate  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		//echo $this->message($msg, ($flag == 1 ? true : false));
		echo json_encode($response);
	}

	public function save_catatan() // 08-07-2026
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$st = $this->mklaim->updateKlaim(['CATATAN' => $this->request->getPost('catatan')], $id_klaim);
		echo $this->message("Simpan Catatan", $st);
	}

	public function getClaimData()
	{
		$response = $this->leklaim->methodRequest(['method' => 'get_claim_data', 'nomor_sep' => $this->request->getGet('nosep')]);
		$this->response->setHeader('Content-Type', "application/json");
		echo json_encode($response, JSON_PRETTY_PRINT);
	}

	public function message($message, $status)
	{
		$session = session();
		$session->setFlashdata('toast_message', $message);
		$session->setFlashdata('toast_status', $status);
		return json_encode(['message' => $message, 'status' => $status]);
	}

	#endregion CLAIM

	#region UPLOAD LOCAL

	public function listUpload()
	{
		$data = [];

		$no = 1;

		$result = $this->mklaim->listUpload($this->request->getGet('id'));

		foreach ($result as $row) {
			$action =
				'<button type="button" class="preview-upload btn btn-sm btn-default" data-path="' . $row->PATHNAME . $row->FILENAME . '"><i class="fas fa-file-pdf"></i>&nbsp; View</button> &nbsp;' .
				'<button type="button" class="download-file btn btn-sm btn-warning" data-id="' . $row->ID . '" title="Download Data"><i class="fa fa-download"></i></button> &nbsp;' .
				'<button type="button" class="edit-upload btn btn-sm btn-info" data-id="' . $row->ID . '" data-nama="' . $row->TITLE . '" data-urut="' . $row->SEQ . '" title="Edit Data"><i class="fas fa-edit"></i></button> &nbsp;' .
				'<button type="button" class="delete-upload btn btn-sm btn-danger" data-id="' . $row->ID . '" data-nama="' . $row->TITLE . '" title="Delete File"><i class="fa fa-times"></i></a>';

			$data[] = [
				'nomor' => $no,
				'CREATED_DATE' => $row->CREATED_DATE,
				'JUDUL' => $row->TITLE,
				'FILENAME' => $row->FILENAME,
				'SEQUENCE' => $row->SEQ,
				'nama' => $row->nama,
				'status_download' => ($row->DOWNLOAD_COUNT > 0 ? $row->DOWNLOAD_COUNT . ' @ ' . $row->DOWNLOAD_DATE : ''),
				'action' => $action
			];
			$no++;
		}

		echo json_encode($data);
	}

	public function upload($data)
	{
		extract($data);
		$stt_tanggal = strtotime($tanggal);
		$pathname =  date("Ym", $stt_tanggal) . "/" . $rawat . "/" . date("Ymd", $stt_tanggal) . "/" . $nomr . "/";
		$foldername = FCPATH . 'public/uploads/files/klaim/' . $pathname;
		if (!is_dir($foldername)) {
			@mkdir($foldername, 0777, true);
		}
		$target =  $foldername . $file_name;

		if (move_uploaded_file($file_temp, $target)) {
			$data = [
				"IDXDAFTAR" => $idxdaftar,
				"IDXKLAIM" => $idxklaim,
				"NOMR" => $nomr,
				"TANGGAL" => date("Y-m-d", $stt_tanggal),
				"TITLE" => $title,
				"PATHNAME" => $pathname,
				"FILENAME" => $file_name,
				"FILESIZE" =>  $file_size,
				"SEQ" => $urut,
				"CREATED_BY" => session()->get('idp'),
				"RAWAT" => ($rawat == 'RANAP' ? 1 : 2),
				'NOMOR_SEP' => $nomor_sep,
				'IDXPASIEN' => $idxpasien,
				"STATUSID" => 1,
				//"KHASH" => base64_encode($idxdaftar . $nomr . date("YmdHi") . "0")
			];
			$this->mklaim->insertUpload($data);
			$status = true;
			$message = 'Upload Berhasil ! ';
		} else {
			$status = false;
			$message = 'Upload Gagal ! ';
		}
		return ['status' => $status, 'message' => $message];
	}

	public function uploadFile()
	{
		$result = ['status' => false, 'message' => ''];
		$message = '';
		if (isset($_FILES) && isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] == 0) {
			$data = [
				'file_name' => preg_replace("/[^A-Z0-9._-]/i", "_", $_FILES["file_upload"]["name"]),
				'file_temp' => $_FILES['file_upload']['tmp_name'],
				'file_size' => $_FILES["file_upload"]["size"],
				'tanggal' => $this->request->getPost("up_tanggal"),
				'nomr' => $this->request->getPost("up_nomr"),
				'idxdaftar' => $this->request->getPost("up_idxdaftar"),
				'rawat' => $this->request->getPost("up_rawat"),
				'title' => trim($this->request->getPost("up_title")),
				'idxklaim' => $this->request->getPost("up_idxklaim"),
				'urut' => $this->request->getPost("up_urut"),
				'nomor_sep' => $this->request->getPost("up_nosep"),
				'idxpasien' => $this->request->getPost("up_idxpasien")
			];
			$result = $this->upload($data);
		} else {
			$error_messages = array(
				UPLOAD_ERR_OK         => 'There is no error, the file uploaded with success',
				UPLOAD_ERR_INI_SIZE   => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
				UPLOAD_ERR_FORM_SIZE  => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
				UPLOAD_ERR_PARTIAL    => 'The uploaded file was only partially uploaded',
				UPLOAD_ERR_NO_FILE    => 'No file was uploaded',
				UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder',
				UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
				UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the file upload',
			);
			$message = $error_messages[$_FILES['file_upload']['error']];
			$result = ['status' => false, 'message' => $message];
		}
		echo json_encode($result);
	}

	public function previewUpload()
	{
		$file = FCPATH . 'public/uploads/files/klaim/' . $this->request->getGet('path');
		if (file_exists($file)) {
			$this->response->setHeader('Content-Type', "application/pdf");
			readfile($file);
		} else {
			echo 'File tidak ada !';
		}
	}

	public function updateUpload()
	{
		$status = $this->mklaim->updateUpload([
			"TITLE" => $this->request->getPost('nama'),
			"SEQ" => $this->request->getPost('urut'),
			"MOD_BY" => session()->get('idp'),
		], $this->request->getPost('id'));
		$message = $status ? "Berhasil Update Data Upload" : "Gagal Update Data Upload";
		echo json_encode(['status' => $status, 'message' => $message]);
	}

	public function deleteUpload()
	{
		$id = $this->request->getPost('id');
		$row = $this->mklaim->getUpload($id);
		$status = false;
		$message = '';
		if (!empty($row)) {
			$file = FCPATH . 'public/uploads/files/klaim/' . $row->PATHNAME . $row->FILENAME;
			if (file_exists($file)) {
				unlink($file);
				// 05-03-2026 status MERGE=0
				if ($row->TITLE == 'MERGE') {
					$this->mklaim->updateKlaim(['MERGER' => 0], $row->IDXKLAIM);
				}
				$message = "Berhasil Hapus File Upload";
			} else {
				$message = "File tidak ada (Hapus Data Upload)";
			}
			$this->mklaim->updateUpload(["MOD_BY" => session()->get('idp'), "STATUSID" => 0,], $id);
		}
		echo json_encode(['status' => $status, 'message' => $message]);
	}

	public function downloadFile()
	{
		$id = $this->request->getGet('id');
		$row = $this->mklaim->getUpload($id);
		if (!empty($row)) {
			$path = FCPATH . 'public/uploads/files/klaim/' . $row->PATHNAME . $row->FILENAME;
			if (file_exists($path)) {
				$this->response
					->setHeader('Content-Type', 'application/pdf')
					->setHeader('Content-Disposition', 'attachment; filename="' . $row->FILENAME . '"')
					->setHeader('Content-Transfer-Encoding', 'binary');
				readfile($path);

				$this->mklaim->downloadUpload($id);
			}
		}
	}

	public function uploadEKlaim()
	{
		$result = ['status' => false, 'message' => ''];
		$nomor_sep = $this->request->getPost('up_nosep');
		if ($nomor_sep != '') {
			$response = $this->leklaim->claimPrint($nomor_sep);
			if ($response["metadata"]["code"] == 200) {
				$filename = "EKLAIM_" . $nomor_sep . ".pdf";
				$tanggal = $this->request->getPost("up_tanggal");
				$nomr = $this->request->getPost("up_nomr");
				$rawat = $this->request->getPost("up_rawat");
				$stt_tanggal = strtotime($tanggal);

				$pathname =  date("Ym", $stt_tanggal) . "/" . $rawat . "/" . date("Ymd", $stt_tanggal) . "/" . $nomr . "/";
				$foldername = FCPATH . 'public/uploads/files/klaim/' . $pathname;
				if (!is_dir($foldername)) {
					@mkdir($foldername, 0777, true);
				}
				$file_temp = $foldername . $filename;
				$pdf = base64_decode($response["data"]);
				$bytes_written = @file_put_contents($file_temp, $pdf);

				if ($bytes_written !== false) {
					$message = "Berhasil Upload.. $bytes_written bytes";
					$status = true;
				} else {
					$message = "Gagal Upload.. ";
					$error_details = error_get_last();
					if ($error_details) {
						$message .= $error_details['message'];
					}
				}
				$data = [
					"IDXDAFTAR" => $this->request->getPost("up_idxdaftar"),
					"IDXKLAIM" => $this->request->getPost("up_idxklaim"),
					"NOMR" => $nomr,
					"TANGGAL" => date("Y-m-d", $stt_tanggal),
					"TITLE" => 'EKLAIM',
					"PATHNAME" => $pathname,
					"FILENAME" => $filename,
					"FILESIZE" => filesize($file_temp),
					"SEQ" => 1,
					"CREATED_BY" => session()->get('idp'),
					"RAWAT" => ($rawat == 'RANAP' ? 1 : 2),
					'NOMOR_SEP' => $nomor_sep,
					'IDXPASIEN' => $this->request->getPost("up_idxpasien"),
					"STATUSID" => 1,
				];
				$this->mklaim->insertUpload($data);
			}
			$result = ['status' => $status, 'message' => $message];
		}
		echo json_encode($result);
	}

	public function mergeFile()
	{

		$idxklaim = $this->request->getGet('id');
		$ru = $this->mklaim->listUpload($idxklaim);
		if (!empty($ru)) {
			$files = '';
			$seq_last = 0;
			foreach ($ru as $row) {
				$filePath = FCPATH . 'public/uploads/files/klaim/' . $row->PATHNAME . $row->FILENAME;
				$files .= escapeshellarg($filePath) . ' ';
				$seq_last = $row->SEQ + 1;
			}
			// print_r($ru);
			// return false;

			$idxdaftar = $ru[0]->IDXDAFTAR;
			$nomor_sep = $ru[0]->NOMOR_SEP;
			$tanggal = $ru[0]->TANGGAL;
			$idxpasien = $ru[0]->IDXPASIEN;
			$nomr = $ru[0]->NOMR;
			$rawat = $ru[0]->RAWAT;
			$srawat = $rawat == 1 ? 'RANAP' : 'RAJAL';

			$filename = $nomor_sep . ".pdf"; // 02-03-2026
			$stt_tanggal = strtotime($tanggal);

			$pathname =  date("Ym", $stt_tanggal) . "/" . $srawat . "/" . date("Ymd", $stt_tanggal) . "/" . trim($nomr) . "/";
			$foldername = FCPATH . 'public/uploads/files/klaim/' . $pathname;
			$outputName = $foldername . $filename;
			putenv('PATH=/opt/local/bin:/usr/local/bin:/usr/bin:/bin');
			$cmd = 'gs -dNOPAUSE -dBATCH -sDEVICE=pdfwrite '
				. '-sOutputFile=' . escapeshellarg($outputName) . ' '
				. $files . ' 2>&1';


			$message = shell_exec($cmd);
			$status = true;

			$data = [
				"IDXDAFTAR" => $idxdaftar,
				"IDXKLAIM" => $idxklaim,
				"NOMR" => $nomr,
				"TANGGAL" => date("Y-m-d", $stt_tanggal),
				"TITLE" => 'MERGE',
				"PATHNAME" => $pathname,
				"FILENAME" => $filename,
				"FILESIZE" => @filesize($outputName),
				"SEQ" => $seq_last,
				"CREATED_BY" => session()->get('idp'),
				"RAWAT" => ($rawat == 'RANAP' ? 1 : 2),
				'NOMOR_SEP' => $nomor_sep,
				'IDXPASIEN' => $idxpasien,
				"STATUSID" => 1,
			];
			$this->mklaim->insertUpload($data);

			$this->mklaim->updateKlaim(['MERGER' => 1, 'MOD_BY' =>  session()->get('idp')], $idxklaim);
		} else {
			$status = false;
			$message = 'Files not found !';
		}
		echo json_encode(['status' => $status, 'message' => $message]);
	}

	#endregion

	public function listPrint()
	{
		$idx = $this->request->getGet('idx');
		$data = array();
		$row = $this->mklaim->getLaborat($idx);
		if (!empty($row)) {
			$data[] = ['LABORAT', $row->KHASH, $row->ID, $row->JENIS_RAWAT];
		}
		$row = $this->mklaim->getRadiologi($idx);
		if (!empty($row)) {
			$data[] = ['RADIOLOGI', $row->KHASH, $row->ID, $row->JENIS_RAWAT];
		}
		$row = $this->mklaim->getOperasi($idx);
		if (!empty($row)) {
			$data[] = ['OPERASI', $row->KHASH];
		}
		echo json_encode($data);
	}

	public function print_sep() // not finish
	{

		$sep = '0187R0180226V000012'; //$this->request->getGet('sep');
		$lvclaim = new Lbridgevclaim();
		try {
			$response = $lvclaim->sepBySep($sep);
			$data = json_decode($response['response'], true);
			if ($response['code'] != 200) {
				throw new \Exception($response['response'] ?? 'SEP tidak ditemukan');
			}
			$response = $lvclaim->pesertaByNoKartu($data['peserta']['noKartu'], $data['tglSep']);
			$peserta = json_decode($response['response'], true);
			if ($response['code'] != 200) {
				throw new \Exception($response['response'] ?? 'Peserta tidak ditemukan');
			}
			$data['pesertaEks'] = $peserta['peserta'];
			$data_view = ['status' => true, 'message' => 'SEP Berhasil diambil', 'data' => $data];
			return view('bpjsvclaim/print/sep', $data_view);
		} catch (\Exception $e) {
			$result = ['status' => false, 'message' => $e->getMessage()];
			echo json_encode($result);
		}

		return false;

		ob_start();
		require_once APPPATH . 'ThirdParty/tcpdf/tcpdf.php';
		$pdf = new \TCPDF(); //PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		// $pdf->SetCreator(PDF_CREATOR);
		// $pdf->SetAuthor('Rumah Sakit');
		// $pdf->SetTitle('judul');
		// $pdf->SetSubject('Rumah Sakit');
		// $pdf->SetKeywords('Rumah Sakit');
		// $pdf->setPrintHeader(false);
		// $pdf->SetMargins(8, 5, 8);
		// $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
		// $pdf->setFontSubsetting(true);
		// $pdf->SetFont('helvetica', '', 10, '', true);

		$pdf->AddPage();
		$html =
			'<html><body>' .
			'<p>Put your html here, or generate it with your favourite ' .
			'templating system.</p>' .
			'</body></html>';
		$pdf->WriteHTML($html);
		$filename = 'test000002.pdf';
		//$this->response->setContentType('application/pdf');
		//$this->response->setHeader('Content-Type', 'application/pdf');
		$pdf->Output(__DIR__ . '/' . $filename, 'I');
		ob_end_clean();
	}

	function umur($lahir, $daftar)
	{
		$dtLahir = new DateTime($lahir);
		$dtDaftar = new DateTime($daftar);
		$selisih = $dtDaftar->diff($dtLahir);
		if ($selisih->y > 0) {
			return [$selisih->y, 'tahun'];
		} elseif ($selisih->m > 0) {
			return [$selisih->m, 'bulan'];
		} elseif ($selisih->d >= 0) {
			return [$selisih->d, 'hari'];
		} else {
			return ['', ''];
		}
	}

	public function savePersalinan()
	{
		$status = $this->mklaim->cleanPersalinan($this->request->getPost('id_daftar'));

		$arr = [];
		foreach ($this->request->getPost('urutan') as $key => $val) {
			$DELIVERY_DTTM = $this->request->getPost('delivery_dttm')[$key];
			$SHK_SPESIMEN_DTTM = $this->request->getPost('shk_spesimen_dttm')[$key];
			$insert = [
				'IDXKLAIM' 			=> $this->request->getPost('id_klaim'),
				'IDXDAFTAR' 		=> $this->request->getPost('id_daftar'),
				'NORAWAT' 			=> $this->request->getPost('no_rawat'),
				'IDXPASIEN' 		=> $this->request->getPost('id_pasien'),
				'NOMR' 				=> $this->request->getPost('nomor_rm'),
				'USIA_KEHAMILAN'    => $this->request->getPost('usia_kehamilan'),
				'GRAVIDA'           => $this->request->getPost('gravida'),
				'PARTUS'            => $this->request->getPost('partus'),
				'ABORTUS'           => $this->request->getPost('abortus'),
				'ONSET_KONTRAKSI'   => $this->request->getPost('onset_kontraksi'),
				'DELIVERY_SEQUENCE'	=> $this->request->getPost('urutan')[$key],
				'DELIVERY_DTTM'     => $DELIVERY_DTTM != '' ? date('Y-m-d H:i:s', strtotime($DELIVERY_DTTM)) : '',
				'DELIVERY_METHOD'   => $this->request->getPost('delivery_method')[$key],
				'USE_MANUAL'		=> $this->request->getPost('use_manual')[$key],
				'USE_FORCEP'		=> $this->request->getPost('use_forcep')[$key],
				'USE_VACUUM'		=> $this->request->getPost('use_vacuum')[$key],
				'LETAK_JANIN'       => $this->request->getPost('letak')[$key],
				'KONDISI'           => $this->request->getPost('kondisi')[$key],
				'SHK_SPESIMEN_AMBIL' => $this->request->getPost('shk')[$key],
				'SHK_LOKASI'        => $this->request->getPost('shk_lokasi')[$key],
				'SHK_SPESIMEN_DTTM' => $SHK_SPESIMEN_DTTM != '' ? date('Y-m-d H:i:s', strtotime($SHK_SPESIMEN_DTTM)) : '',
				'SHK_ALASAN'        => $this->request->getPost('shk_alasan')[$key],
				'CREATED_BY' => session()->get('idp')
			];

			$status = $this->mklaim->insertPersalinan($insert);
			$arr[] = array_merge($insert, [
				'nomor_sep' => $this->request->getPost('nomor_sep'),
				"coder_nik" => $this->request->getPost('coder_nik'),
				'payor_id' => $this->request->getPost('payor_id'),
			]);
		}

		if ($status) $this->mklaim->updateKlaim(['PERSALINAN' => 1], $this->request->getPost('id_klaim'));

		// echo json_encode(['status' => $status]);
		$response = $this->leklaim->setPersalinan($arr);
		// echo json_encode($response);
		$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
		$msg = ($status ? "Berhasil" : "Gagal") . " Simpan Data Persalinan<br>" .
			"Set Claim Data Persalinan : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, ($flag == 1 ? true : false));
	}

	public function deletePersalinan()
	{
		$status = $this->mklaim->deletePersalinan($this->request->getPost('id'));
		echo json_encode(['status' => $status]);
	}

	public function getPersalinan()
	{
		$id_daftar = $this->request->getPost('id_daftar');
		$id_pasien = $this->request->getPost('id_pasien');
		$result = $this->mklaim->getPersalinan($id_pasien, $id_daftar);
		echo json_encode($result);
	}

	public function cekSEP()
	{
		$lvclaim = new Lbridgevclaim();
		try {
			$response = $lvclaim->sepBySep($this->request->getPost('nosep'));
			if ($response['code'] != 200) {
				$response = $lvclaim->historyMonitoring($this->request->getPost('noka'), date('Y-m-d', strtotime("-1 month")), date('Y-m-d'));
				$status = 2; // list
			} else {
				$status = 1; // sep
			}
			$result = ['status' => $status, 'data' => json_decode($response['response'], true)];
		} catch (\Exception $e) {
			$result = ['status' => 0, 'data' => $e->getMessage()];
		}
		echo json_encode($result);
	}

	public function linkAsesmen() // 26-05-2026
	{
		$kodeform = [
			'RM-4' => ['asmedis_ranap', 'print_asmedis_ranap'],
			'RM-94d' => ['asmedis_ranap_bedah', 'print_asmedis_bedah'],
			'RM-94b' => ['asmedis_ranap_anak', 'print_asmedis_anak'],
			'RM-94a' => ['asmedis_ranap_pd', 'print_asmedis_pd'],
			'RM-43g' => ['asmedis_ranap_obsgyn', 'print_asmedis_obsgyn'],
			'RM-94e' => ['asmedis_ranap_rehab', 'print_asmedis_rehab'],
			'RM-43b' => ['asbidan_kaber', 'print_asbidan_kaber'],
		];

		$idxdaftar = $this->request->getGet('idx');
		$print = $this->request->getGet('print');
		$rawat = $this->request->getGet('rawat');
		$link_asesmen = $link_print = '';
		if ($rawat == 2) { // rajal
			$q = $this->db->query("SELECT pd.IDXPASIEN, dt.KDPOLY, dd.KASUS_BL, li.LINK_AS_DOKTER, 
					IF(dd.KASUS_BL=1, li.PRINT_AS_MEDIS_BARU, li.PRINT_AS_MEDIS_LAMA) AS PRINT_AS_MEDIS,
					IF(dd.KASUS_BL=1, li.PRINT_AS_PERAWAT_BARU, li.PRINT_AS_PERAWAT_LAMA) AS PRINT_AS_PERAWAT
					FROM t_pendaftaran pd 
					LEFT JOIN t_diagnosadanterapi dt ON pd.IDXDAFTAR=dt.IDXDAFTAR
					LEFT JOIN t_detail_diagnosadanterapi dd ON dt.IDXTERAPI=dd.IDXTERAPI
					LEFT JOIN m_link_asesmen li ON li.JENIS_LAYANAN!=4 AND li.IDKAMAR=dt.KDPOLY
					WHERE pd.IDXDAFTAR=" . $idxdaftar);
			if (count($q->getResult()) > 0) {
				$row = $q->getRow();
				if ($row->LINK_AS_DOKTER) {
					$link_asesmen = $row->LINK_AS_DOKTER . '?idx=' . $idxdaftar . '&idp=' . $row->IDXPASIEN . '&baru=' . $row->KASUS_BL;
					if ($row->KDPOLY == 14) { // IGD
						$link_print = $row->PRINT_AS_PERAWAT;
					} else {
						$link_print = $row->PRINT_AS_MEDIS;
					}
					$link_print .= '?idx=' . $idxdaftar . '&idp=' . $row->IDXPASIEN . '&print=ok';
				} else {
					$link_asesmen = 'rawatjalan/asmedis_rajal?idx=' . $idxdaftar . '&idp=' . $row->IDXPASIEN . '&baru=' . $row->KASUS_BL;
					$link_print = 'rawatjalan/print_asmedis_' . ($row->KASUS_BL == 1 ? 'baru' : 'lama') . '?idx=' . $idxdaftar . '&idp=' . $row->IDXPASIEN;
				}
			}
		} else { // ranap
			$q = $this->db->query("SELECT ad.ID_ADMISSION, dr.KODE_RM FROM t_admission ad 
					LEFT JOIN t_diagnosaterapi_ranap dr ON ad.IDXDAFTAR=dr.IDXDAFTAR
					WHERE ad.IDXDAFTAR=" . $idxdaftar);
			if (count($q->getResult()) > 0) {
				$row = $q->getRow();
				if (!empty($row->KODE_RM) && isset($kodeform[$row->KODE_RM])) {
					$link_asesmen = 'rawatinap/' . $kodeform[$row->KODE_RM][0] . '?ida=' . $row->ID_ADMISSION;
					$link_print = 'rawatinap/' . $kodeform[$row->KODE_RM][1] . '?ida=' . $row->ID_ADMISSION . '&print=ok';
				} else {
					$link_asesmen = 'rawatinap/asmedis_ranap?ida=' . $row->ID_ADMISSION;
					$link_print = 'rawatinap/print_asmedis_ranap?ida=' . $row->ID_ADMISSION . '&print=ok';
				}
			}
		}
		$link = $print == 1 ? $link_print : $link_asesmen;
		echo base_url($link);
		// echo json_encode(htmlspecialchars($link));
	}

	#---------------------------------------------------------------------------------------------------------

	#region PREDIKSI KLAIM

	public function prediksi()
	{
		$menuid = 685;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$get['pelayanan'] = $this->request->getGet('pelayanan');
		$get['id_pasien'] = $this->request->getGet('id_pasien');
		$get['id_daftar'] = $this->request->getGet('id_daftar');
		$get['no_rawat'] = $this->request->getGet('no_rawat');

		$data = $this->fillDataKlaim($get, true);

		$data['content_title'] = 'Prediksi Klaim ' . $data['nama_rawat'];
		$data['menunav'] =  $this->lapp->menu_navigation(582);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . 'form/fprediksi_view', $data);
	}

	public function prediksi_klaim() // LIST
	{

		// echo $this->lapp->js_dt_set('casemixinacbgs/cbgranap_getdata', 0);
		// return false;

		$menuid = 685;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Prediksi Klaim';
		$data['menunav'] =  $this->lapp->menu_navigation(582);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		// $data['add_js'] .= $this->lapp->js_dt_set('casemixinacbgs/cbgranap_getdata', 0);

		return view($this->vfolder . 'prediksi_list_view', $data);
	}

	public function prediksi_data()
	{
		$tbl = "t_admission a";
		$column_order = ['', '', 'a.TGL_MASUKRS_AWAL', 'pa.NOMR', 'pa.NAMA', 'pa.TGLLAHIR', 'pd.PASIENBARU', 'ru.NAMA', 'dok.fullname', 'cb.NAMA', 'sk.NAMASTATUS', 'kl.INACBG_FINAL, kl.IDRG_FINAL, kl.SET_CLAIM_DATA', 'kl.DIAGNOSA', 'kl.CBG_TARIF', 'kl.TARIF_TOTAL', '(kl.CBG_TARIF-kl.TARIF_TOTAL)', '(kl.CBG_TARIF-kl.TARIF_TOTAL)', 'kl.TARIF_IDRG', 'kl.CBG_CODE', 'kl.CBG_DESCRIPTION', 'kl.DRG_CODE', 'kl.DRG_DESCRIPTION', 'kl.COST_WEIGHT', 'kl.NBR'];
		$column_search = ['a.TGL_MASUKRS_AWAL', 'pa.NOMR', 'pa.NAMA', 'pa.JENISKELAMIN', 'pa.TGLLAHIR', 'pd.PASIENBARU', 'ru.NAMA', 'dok.fullname', 'cb.NAMA', 'sk.NAMASTATUS', 'kl.INACBG_FINAL', 'kl.DIAGNOSA', 'kl.CBG_TARIF', 'kl.TARIF_TOTAL'];
		$order = ['a.TGL_MASUKRS_AWAL' => 'DESC'];
		$addwhere = ['a.STATUSID !=' => 0];
		//if ($this->request->getPost()) {
		$lists = $this->mklaim->get_dt_prediksi($tbl, $column_search, $column_order, $order, $addwhere);
		$data = [];
		$no = $this->request->getPost("start");
		foreach ($lists as $arow) {
			$no++;
			$row = [];
			$isbaru = ($arow->PASIENBARU == '0') ? 'Lama' : 'Baru';
			$kunjungan_color = ($arow->PASIENBARU == '0') ? 'bg-secondary' : 'bg-success';
			$link = base_url('casemixinacbgs/prediksi?pelayanan=' . enc_dec(1, 1) . '&no_rawat=' . enc_dec(1, $arow->NORAWAT) . '&id_daftar=' . enc_dec(1, $arow->IDXDAFTAR) . '&id_pasien=' . enc_dec(1, $arow->IDXPASIEN));

			if ($arow->MERGER == 1) {
				$st_color = 'warning';
				$sKlaim = 'Merger';
			} elseif ($arow->CLAIM_SEND == 1) {
				$st_color = 'success';
				$sKlaim = 'Send Claim';
			} elseif ($arow->INACBG_FINAL == 1) {
				$st_color = 'primary';
				$sKlaim = 'Final INACBG';
			} elseif ($arow->IDRG_FINAL == 1) {
				$st_color = 'primary';
				$sKlaim = 'Final IDRG';
			} elseif ($arow->SET_CLAIM_DATA == 1) {
				$st_color = 'info';
				$sKlaim = 'Set Data';
			} else {
				$st_color = 'secondary';
				$sKlaim = 'Belum';
			}
			$btn_proses = '<a href="' . $link . '" id="btnedit" class="btn btn-primary btn-sm">Prediksi</a>';

			$totalKlaim = (float)$arow->CBG_TARIF;
			$totalRS = (float)$arow->TARIF_TOTAL;
			$selisih =  $totalKlaim - $totalRS;
			$persen = $totalKlaim > 0 ? ($totalRS / $totalKlaim) : 0;
			if ($persen >= 0.75 && $persen <= 1) { // < 75% normal, 75-100 kuning, >100% merah
				$cPersen = 'warning';
			} elseif ($persen > 1) {
				$cPersen = 'danger';
			} else {
				$cPersen = 'default';
			}
			$tPersen = $persen != 0 ? '<span class="badge bg-' . $cPersen . ' badge-pill my-badge">' . round($persen * 100) . ' %</span>' : '';

			$row[0] = $no;
			$row[1] = $btn_proses;
			// $row[2] = dateformatindo($arow->TGL_KELUAR, 92);
			$row[2] = dateformatindo($arow->TGL_MASUK, 92);
			$row[3] = $arow->NOMR;
			$row[4] = $arow->NAMA . ' &nbsp;  <span class="badge bg-' . ($arow->JENISKELAMIN == 'P' ? 'success' : 'primary') . '">' . $arow->JENISKELAMIN . '</span>';
			$row[5] = dateformatindo($arow->TGLLAHIR, 71);
			$row[6] = '<span class="badge ' . $kunjungan_color . '">' . $isbaru . '</span>';
			$row[7] = $arow->NAMARUANG ?? '';
			$row[8] = $arow->NAMADOKTER ?? '';
			$row[9] = $arow->CARABAYAR;
			$row[10] = $arow->CARAKELUAR;
			$row[11] = '<span class="badge bg-' . $st_color . ' badge-pill my-badge">' . $sKlaim . '</span>';
			$row[12] = explode('#', $arow->DIAGNOSA)[0];
			$row[13] = number_format($totalKlaim, 0, ',', '.');
			$row[14] = number_format($totalRS, 0, ',', '.');
			$row[15] = number_format($selisih, 0, ',', '.');
			$row[16] = $tPersen;
			$row[17] = number_format((float)$arow->TARIF_IDRG, 0, ',', '.');
			$row[18] = $arow->CBG_CODE;
			$row[19] = $arow->CBG_DESCRIPTION;
			$row[20] = $arow->DRG_CODE;
			$row[21] = $arow->DRG_DESCRIPTION;
			$row[22] = $arow->COST_WEIGHT;
			$row[23] = $arow->NBR;

			$data[] = $row;
		}
		$output = [
			"draw" => $this->request->getPost('draw'),
			"recordsTotal" => $this->mklaim->count_all_prediksi($tbl, $addwhere),
			"recordsFiltered" => $this->mklaim->count_filtered_prediksi($tbl, $column_search, $column_order, $order, $addwhere),
			"data" => $data
		];
		echo json_encode($output);
		//}
	}

	public function save_prediksi()
	{
		// parse_str($_REQUEST['params'], $p);
		$bh = $this->bpjshelper;

		$data = [
			'IDXDAFTAR' 				=> $this->request->getPost('id_daftar'),
			'IDXPASIEN' 				=> $this->request->getPost('id_pasien'),
			'NORAWAT' 					=> $this->request->getPost('no_rawat'),
			'NOMR' 						=> $this->request->getPost('nomor_rm'),
			'JENIS_RAWAT' 				=> $this->request->getPost('jenis_rawat'),
			'KELAS_RAWAT' 				=> $this->request->getPost('kelas_rawat'),
			'NOMOR_KARTU' 				=> $this->request->getPost('nomor_kartu'),
			'NOMOR_SEP' 				=> $this->request->getPost('nomor_sep'),
			'PAYOR_ID' 					=> sprintf('%05d', $this->request->getPost('payor_id')),
			'PAYOR_CD' 					=> $this->request->getPost('payor_cd'),
			// //--    'cob_cd' => $this->input->post('cob_cd'),
			'TUBERCULOSIS' 				=> $this->request->getPost('tb'),
			'NOSITB' 					=> $this->request->getPost('no_sitb'),
			'CARA_MASUK' 				=> $this->request->getPost('cara_masuk'),
			'JENIS_RAWAT' 				=> $this->request->getPost('jenis_rawat'),
			'KELAS_RAWAT' 				=> $this->request->getPost('kelas_rawat'),
			'UPGRADE_CLASS_IND' 		=> $this->request->getPost('upgrade_class_ind'),
			'UPGRADE_CLASS_CLASS' 		=> $this->request->getPost('upgrade_class'),
			'UPGRADE_CLASS_LOS' 		=> $this->request->getPost('upgrade_class_los'),
			//	'upgrade_class_payor' => isset($p['upgrade_class_payor']) ? $p['upgrade_class_payor'] : '',
			'TGL_MASUK' 				=> date('Y-m-d H:i', strtotime($this->request->getPost('tgl_masuk'))),
			'TGL_PULANG' 				=> date('Y-m-d H:i', strtotime($this->request->getPost('tgl_pulang'))),
			'DISCHARGE_STATUS' 			=> $this->request->getPost('cara_pulang'),
			'ICU_INDIKATOR' 			=> $this->request->getPost('intensif'),
			'ICU_LOS' 					=> $this->request->getPost('intensif_los'),
			'VENTILATOR_USE_IND' 		=> $this->request->getPost('ventilator'),
			'VENTILATOR_HOUR' 			=> $this->request->getPost('ventilator_hour'),
			'VENTILATOR_START_DTTM' 	=> $this->request->getPost('ventilator_start'),
			'VENTILATOR_STOP_DTTM' 		=> $this->request->getPost('ventilator_stop'),
			'NAMA_DOKTER' 				=> $this->request->getPost('nama_dokter'),
			'KODE_TARIF' 				=> $this->request->getPost('kode_tarif'),
			'SISTOLE' 					=> $this->request->getPost('sistole'),
			'DIASTOLE' 					=> $this->request->getPost('diastole'),
			'BIRTH_WEIGHT' 				=> $this->request->getPost('birth_weight'),
			'TARIF_PROSEDUR_NON_BEDAH' 	=> $bh->tarif_convert(2, $this->request->getPost('tarif_prosedur_non_bedah')),
			'TARIF_PROSEDUR_BEDAH' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_prosedur_bedah')),
			'TARIF_KONSULTASI' 			=> $bh->tarif_convert(2, $this->request->getPost('tarif_konsultasi')),
			'TARIF_TENAGA_AHLI' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_tenaga_ahli')),
			'TARIF_KEPERAWATAN' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_keperawatan')),
			'TARIF_PENUNJANG' 			=> $bh->tarif_convert(2, $this->request->getPost('tarif_penunjang')),
			'TARIF_RADIOLOGI' 			=> $bh->tarif_convert(2, $this->request->getPost('tarif_radiologi')),
			'TARIF_LABORATORIUM' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_laboratorium')),
			'TARIF_PELAYANAN_DARAH' 	=> $bh->tarif_convert(2, $this->request->getPost('tarif_pelayanan_darah')),
			'TARIF_REHABILITASI' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_rehabilitasi')),
			'TARIF_KAMAR' 				=> $bh->tarif_convert(2, $this->request->getPost('tarif_kamar')),
			'TARIF_RAWAT_INTENSIF' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_rawat_intensif')),
			'TARIF_OBAT' 				=> $bh->tarif_convert(2, $this->request->getPost('tarif_obat')),
			'TARIF_OBAT_KRONIS' 		=> $bh->tarif_convert(2, $this->request->getPost('tarif_obat_kronis')),
			'TARIF_OBAT_KEMOTERAPI' 	=> $bh->tarif_convert(2, $this->request->getPost('tarif_obat_kemoterapi')),
			'TARIF_ALKES' 				=> $bh->tarif_convert(2, $this->request->getPost('tarif_alkes')),
			'TARIF_BMHP' 				=> $bh->tarif_convert(2, $this->request->getPost('tarif_bmhp')),
			'TARIF_SEWA_ALAT' 			=> $bh->tarif_convert(2, $this->request->getPost('tarif_sewa_alat')),
			'TARIF_TOTAL'				=> $bh->tarif_convert(2, $this->request->getPost('tarif_total_rs')),

			'CODER_NIK' 				=> $this->request->getPost('coder_nik'),
			'STATUSID' => 1,

			'APGAR_1' 					=> implode('#', $this->request->getPost('apgar_1')),
			'APGAR_5' 					=> implode('#', $this->request->getPost('apgar_5')),
			'ADL_SUB_ACUTE' 			=> $this->request->getPost('adl_sub_acute'),
			'ADL_CHRONIC' 				=> $this->request->getPost('adl_chronic'),
			'TARIF_POLI_EKS' 			=> $bh->tarif_convert(2, $this->request->getPost('tarif_poli_eks'))
		];

		// echo json_encode($p);
		// return false;
		$msg = '';

		if ($this->request->getPost('new_claim') != '1') {
			$response = $this->leklaim->newClaim(
				[
					'nomor_kartu' 	=> $this->request->getPost('nomor_kartu'),
					'nomor_sep' 	=>  $this->request->getPost('nomor_sep'),
					'nomor_rm' 		=> $this->request->getPost('nomor_rm'),
					'nama_pasien' 	=> $this->request->getPost('nama_pasien'),
					'tgl_lahir' 	=> date('Y-m-d', strtotime($this->request->getPost('tgl_lahir'))),
					'gender' 		=> $this->request->getPost('gender')
				],
				true
			);
			if (!empty($response) && $response['metadata']['code'] == 200) {
				$data = array_merge($data,  [
					'NEW_CLAIM' => 1,
					'CBG_PATIENT_ID' => $response["response"]["patient_id"],
					'CBG_ADMISSION_ID' => $response["response"]["admission_id"],
					'CBG_HOSPITAL_ID' => $response["response"]["hospital_admission_id"],
					//	'jenis_rawat' => $this->input->post('jenis_rawat'),
				]);
				$msg .= "New Claim : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
			} elseif ($response["metadata"]["code"] == "400") {
				//"message": "Duplikasi nomor SEP", "error_no": "E2007"
				if (isset($response["metadata"]["error_no"]) && $response["metadata"]["error_no"] == "E2007") {
					$data = array_merge($data, ['NEW_CLAIM' => 1]);
				}
				$msg .= "New Claim : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
			}
			// ob_flush(); // set_claim_data wait...
			// flush();
		}

		//---- SET CLAIM DATA
		$response = $this->leklaim->setClaimData($data, true);
		if ($response["metadata"]["code"] == 200) {
			$data['SET_CLAIM_DATA'] =  1;
			$st = true;
			$msg .= "Set Claim Data : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		} else {
			$data['SET_CLAIM_DATA'] =  0;
			$st = false;
			$msg .= "Set Claim Data : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		}
		$data['JSON_RESPONSE'] = json_encode($response);
		if ($this->request->getPost('id_klaim') != '') {
			$data['MOD_BY'] = session()->get('idp');
			$bSave = $this->mklaim->updateKlaimPrediksi($data, $this->request->getPost('id_klaim'));
			$tSave = 'Update Data ';
		} else {
			$data['CREATED_BY'] = session()->get('idp');
			$bSave = $this->mklaim->insertKlaimPrediksi($data);
			$tSave = 'Simpan Data ';
		}
		$msg .= $tSave . ($bSave ? 'Berhasil !' : 'Gagal !');

		// echo json_encode($data);
		// return false;

		echo $this->message($msg, $st);

		// }
	}

	#region GROUPING

	function setDiagnosaIDRG_prediksi($data)
	{
		extract($data);
		$msg = "";

		$st = $this->mklaim->updateKlaimPrediksi([
			'DIAGNOSA' => $diagnosa,
			'PROCEDURE' => $procedure,
			'MOD_BY' => session()->get('idp')
		], $id_klaim);

		if ($st) {
			$msg .= "Simpan iDRG Berhasil <br>";
		} else {
			$msg .= "Simpan iDRG Gagal <br>";
		}

		$return = true;
		$response = [];

		if ($return) {
			$response = $this->leklaim->idrgDiagnosaSet(['nomor_sep' => $nomor_sep, 'diagnosa' => $diagnosa], true);
			$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
			if ($flag == 0) $return = false;
			$this->mklaim->updateKlaimPrediksi(['IDRG_DIAGNOSA' => $flag, 'MOD_BY' => session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
			$msg .= "IDRG Diagnosa  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		}

		if ($return) {
			if ($procedure == '') $procedure = '#'; // 13-03-2026
			$response = $this->leklaim->idrgProcedureSet(['nomor_sep' => $nomor_sep, 'procedure' => $procedure], true);
			$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
			if ($flag == 0) $return = false;
			$this->mklaim->updateKlaimPrediksi(['IDRG_PROCEDURE' => $flag, 'MOD_BY' => session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
			$msg .= "IDRG Procedure  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		}

		return ['msg' => $msg, 'return' => $return];
	}

	function groupingStageIDRG_prediksi($data)
	{
		extract($data);
		$return = false;
		$msg = '';
		$mdc_number = $drg_description = '';
		$request = [
			'nomor_sep' => $nomor_sep,
			'stage' => $stage
		];
		if ($stage == 2 && $topup_codes != '') $request['topup_codes'] = $topup_codes;
		$response = $this->leklaim->grouperIdrg($request, true);
		if ($response["metadata"]["code"] == 200) {
			$mdc_number = $response["response_idrg"]["mdc_number"];
			$drg_description = $response["response_idrg"]["drg_description"];
			$response_idrg = $response["response_idrg"];
			$dataUpdate = [
				'GROUPER_IDRG' => 1,
				'MDC_NUMBER' => $mdc_number,
				'MDC_DESCRIPTION' => $response_idrg["mdc_description"],
				'DRG_CODE' => $response_idrg["drg_code"],
				'DRG_DESCRIPTION' => $drg_description,
				'COST_WEIGHT' => $response_idrg["cost_weight"],
				'NBR' => $response_idrg["nbr"],
				'RESPONSE_IDRG' => json_encode($response["response_idrg"]),
				'JSON_RESPONSE' => json_encode($response),
				'MOD_BY' => session()->get('idp')
			];
			if ($stage == 2) {
				$dataUpdate['IDRG_TOPUP'] = $response_idrg["topup"][0]["cost_weight"]; // varchar 18-06-2026
				$dataUpdate['TARIF_IDRG'] =  round((float)$response_idrg["nbr"] * ((float)$response_idrg["cost_weight"] + (float)$response_idrg["topup"][0]["cost_weight"]), 0, PHP_ROUND_HALF_UP);
			} else {
				$dataUpdate['TARIF_IDRG'] =  round((float)$response_idrg["nbr"] * ((float)$response_idrg["cost_weight"]), 0, PHP_ROUND_HALF_UP);
			}
			if (isset($response_idrg["kris_cost_weight"])) { // 08-07-2026
				$dataUpdate['COST_WEIGHT_KRIS'] = (float)$response_idrg["kris_cost_weight"];
			}
			$return = true;
		} else {
			$dataUpdate = [
				'GROUPER_IDRG' => 0,
				'JSON_RESPONSE' => json_encode($response),
				'MOD_BY' => session()->get('idp')
			];
			$return = false;
		}

		$this->mklaim->updateKlaimPrediksi($dataUpdate, $id_klaim);
		if ($mdc_number == 36) {
			$return = false;
			$msg .= "<span style='color:blue'><b>Ungroupable IDRG</b> :<br>" . $drg_description . "</span>";
		} else {
			$msg .= "Grouping IDRG  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		}

		return ['msg' => $msg, 'return' => $return];
	}

	public function groupingIDRG_prediksi()
	{

		$p = $this->request->getPost();
		// echo json_encode($p);
		// return false;

		$id_klaim = $p['id_klaim'];
		$nomor_sep = $p['nomor_sep'];

		if ($id_klaim == '' || $nomor_sep == '') return false;

		$return = false;
		$resp1 = $this->setDiagnosaIDRG_prediksi([
			'id_klaim' => $id_klaim,
			'nomor_sep' => $nomor_sep,
			'diagnosa' => $p['diagnosa'],
			'procedure' => $p['procedure']
		]);
		$msg = $resp1['msg'];
		$return = $resp1['return'];

		if ($return) {
			$resp2 = $this->groupingStageIDRG_prediksi([
				'id_klaim' => $id_klaim,
				'nomor_sep' => $nomor_sep,
				'stage' => 1
			]);
			$msg .= $resp2['msg'];
			$return = $resp2['return'];
		}

		//echo json_encode($hasil);
		echo $this->message($msg, $return);
	}

	public function finalIDRG_prediksi()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		$topup_codes = $this->request->getPost('topup_code');

		if ($id_klaim == '' || $nomor_sep == '') return false;

		$msg = '';
		if ($topup_codes != '') {
			$resp2 = $this->groupingStageIDRG_prediksi([
				'id_klaim' => $id_klaim,
				'nomor_sep' => $nomor_sep,
				'stage' => 2,
				'topup_codes' => $topup_codes,
			]);
			$msg .= $resp2['msg'];
		}

		$response = $this->leklaim->methodRequest(['method' => 'idrg_grouper_final', 'nomor_sep' => $nomor_sep], true);
		$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
		$this->mklaim->updateKlaimPrediksi(['IDRG_FINAL' => $flag, 'MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
		$msg = "Final IDRG  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		//echo json_encode($response);
		echo $this->message($msg, ($flag == 1 ? true : false));
	}

	public function editIDRG_prediksi()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->methodRequest(['method' => 'idrg_grouper_reedit', 'nomor_sep' => $nomor_sep], true);
		if ($response["metadata"]["code"] == 200) {
			$data = ['IDRG_FINAL' => 0, 'INACBG_FINAL' => 0];
			$st = true;
		} else {
			$data = [];
			$st = false;
		}
		$this->mklaim->updateKlaimPrediksi(array_merge($data, ['MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)]), $id_klaim);
		$msg = "Re-Edit IDRG  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, $st);
	}

	public function importCoding_prediksi()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$msg_get = '';
		$response = $this->leklaim->methodRequest(['method' => 'idrg_to_inacbg_import', 'nomor_sep' => $nomor_sep], true);
		if ($response["metadata"]["code"] == 200) {
			$response_diagnosa = $this->leklaim->methodRequest(['method' => 'inacbg_diagnosa_get', 'nomor_sep' => $nomor_sep], true);
			$msg_get .= "Get Diagnosa  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
			$response_procedure = $this->leklaim->methodRequest(['method' => 'inacbg_procedure_get', 'nomor_sep' => $nomor_sep], true);
			$msg_get .= "Get Procedure  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
			$st = true;
		} else {
			$response_diagnosa = $response_procedure = '';
			$st = false;
		}
		$this->mklaim->updateKlaimPrediksi(['IMPORT_CODING' => ($st ? 1 : 0), 'MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);

		$msg = "Import Coding  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>" . $msg_get;
		echo json_encode(['import' => $response, 'diagnosa' => $response_diagnosa, 'procedure' => $response_procedure, 'msg' => $msg, 'st' => $st]);
	}

	public function groupingINACBG_prediksi()
	{
		$p = $this->request->getPost();

		$id_klaim = $p['id_klaim'];
		$nomor_sep = $p['nomor_sep'];
		// echo json_encode($p);
		// return false;
		if ($id_klaim == '' || $nomor_sep == '') return false;

		$diagnosa = $p['diagnosa_ina'];
		$procedure = $p['procedure_ina'];

		$msg = "";
		$st = $this->mklaim->updateKlaimPrediksi([
			'DIAGNOSA_INACBG' => $diagnosa,
			'PROCEDURE_INACBG' => $procedure,
			'MOD_BY' => session()->get('idp')
		], $id_klaim);

		if ($st) {
			$msg .= "Simpan INACBG Berhasil <br>";
		} else {
			$msg .= "Simpan INACBG Gagal <br>";
		}

		$return = true;
		$response = [];

		if ($return) {
			$response = $this->leklaim->inacbgDiagnosaSet(['nomor_sep' => $nomor_sep, 'diagnosa' => $diagnosa], true);
			$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
			if ($flag == 0) $return = false;
			$this->mklaim->updateKlaimPrediksi(['INACBG_DIAGNOSA' => $flag, 'MOD_BY' => session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
			$msg .= "INACBG Diagnosa  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
		}

		if ($return) {
			if ($procedure != '') {
				$response = $this->leklaim->inacbgProcedureSet(['nomor_sep' => $nomor_sep, 'procedure' => $procedure], true);
				$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
				if ($flag == 0) $return = false;
				$this->mklaim->updateKlaimPrediksi(['INACBG_PROCEDURE' => $flag, 'MOD_BY' => session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
				$msg .= "INACBG Procedure  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
			}
		}

		if ($return) {
			$response = $this->leklaim->grouperInacbg1(['nomor_sep' => $nomor_sep], true);
			if ($response["metadata"]["code"] == 200) {
				$resInacbg = isset($response['response_inacbg']) ? $response['response_inacbg'] : '';
				$dataUpdate = [
					'GROUPER_INACBG_1' => 1,
					'CBG_CODE' => $resInacbg["cbg"]["code"],
					'CBG_DESCRIPTION' => $resInacbg["cbg"]["description"],
					'CBG_TARIF' => isset($resInacbg["tariff"]) ? $resInacbg["tariff"] : '',
					'BASE_TARIF' => isset($resInacbg["base_tariff"]) ? $resInacbg["base_tariff"] : '',
					'INACBG_VERSION' =>  $resInacbg["inacbg_version"],
					'SPECIAL_CMG_OPTION' => isset($response['special_cmg_option']) ? json_encode($response['special_cmg_option']) : '',
					'RESPONSE_INACBG' => isset($response['response_inacbg']) ? json_encode($response['response_inacbg']) : '',
					'JSON_RESPONSE' => json_encode($response),
					'MOD_BY' => session()->get('idp')
				];
				if (substr($resInacbg["cbg"]["code"], 0, 1) == 'X') { // 30-11-2025 fix ungroupable
					// fail
					$msg .= "Grouping INACBG : " . $resInacbg["cbg"]["description"] . " " . $resInacbg["cbg"]["code"] . "<br>";
					$return = false;
				} else {
					// success
					$msg .= "Grouping INACBG : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
				}
			} else {
				$dataUpdate = [
					'GROUPER_INACBG_1' => 0,
					'JSON_RESPONSE' => json_encode($response),
					'MOD_BY' => session()->get('idp')
				];
				// fail
				$msg .= "Grouping INACBG : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ") <br>";
				$return = false;
			}

			$this->mklaim->updateKlaimPrediksi($dataUpdate, $id_klaim);
		}
		echo $this->message($msg, $return);
	}

	public function groupingINACBG2_prediksi() // STAGE 2
	{
		$p = $this->request->getPost();

		$id_klaim = $p['id_klaim'];
		$nomor_sep = $p['nomor_sep'];
		if ($id_klaim == '' || $nomor_sep == '') return false;

		$special_cmg = "";
		if (!empty($p["special_cmg"])) {
			$data_special_cmg = [];
			foreach ($p["special_cmg"] as $val) {
				if ($val != "") { // clean empty
					$data_special_cmg[] = $val;
				}
			}
			$special_cmg = implode("#", $data_special_cmg);
		}

		$msg = "";

		$response = $this->leklaim->grouperInacbg2(['nomor_sep' => $nomor_sep, 'special_cmg' => $special_cmg], true);
		if ($response["metadata"]["code"] == 200) {
			$dataUpdate = [
				'GROUPER_INACBG_2' => 1,
				'CBG_CODE' => $response["response_inacbg"]["cbg"]["code"],
				'CBG_DESCRIPTION' => $response["response_inacbg"]["cbg"]["description"],
				'CBG_TARIF' => isset($response["response_inacbg"]["tariff"]) ? $response["response_inacbg"]["tariff"] : '',
				'BASE_TARIF' => isset($response["response_inacbg"]["base_tariff"]) ? $response["response_inacbg"]["base_tariff"] : '',
				'INACBG_VERSION' =>  $response["response_inacbg"]["inacbg_version"],
				'SPECIAL_CMG' => $special_cmg,
				'RESPONSE_INACBG' => isset($response['response_inacbg']) ? json_encode($response['response_inacbg']) : '',
				'JSON_RESPONSE' => json_encode($response),
				'MOD_BY' =>  session()->get('idp')
			];
			$st = true;
		} else {
			$dataUpdate = [
				'GROUPER_INACBG_2' => 0,
				'JSON_RESPONSE' => json_encode($response),
				'MOD_BY' =>  session()->get('idp')
			];
			$st = false;
		}

		$this->mklaim->updateKlaimPrediksi($dataUpdate, $id_klaim);

		$msg .= "Grouping INACBG Stage 2 : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";

		echo $this->message($msg, $st);
	}

	public function finalINACBG_prediksi()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->methodRequest(['method' => 'inacbg_grouper_final', 'nomor_sep' => $nomor_sep], true);
		$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
		$this->mklaim->updateKlaimPrediksi(['INACBG_FINAL' =>  $flag, 'MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
		$msg = "Final INACBG  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, ($flag == 1 ? true : false));
	}

	public function editINACBG_prediksi()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->methodRequest(['method' => 'inacbg_grouper_reedit', 'nomor_sep' => $nomor_sep], true);
		if ($response["metadata"]["code"] == 200) {
			$data = ['INACBG_FINAL' => 0];
			$st = true;
		} else {
			$data = [];
			$st = false;
		}
		$this->mklaim->updateKlaimPrediksi(array_merge($data, ['MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)]), $id_klaim);

		$msg = "Re-Edit INACBG  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, $st);
	}

	#endregion

	public function validasiSITB_prediksi()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		$nomor_sitb = $this->request->getPost('nomor_sitb');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->validasiSITB(['nomor_sep' => $nomor_sep, 'nomor_sitb' => $nomor_sitb]);
		$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
		$this->mklaim->updateKlaimPrediksi(['SITB_VALIDATE' => $flag, 'MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
		echo json_encode($response);
	}

	public function save_catatan_prediksi()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$st = $this->mklaim->updateKlaimPrediksi(['CATATAN' => $this->request->getPost('catatan')], $id_klaim);

		$msg = "Simpan Catatan";
		echo $this->message($msg, $st);
	}

	public function update_tarif_prediksi() // 28-05-2026
	{
		$id_daftar = $this->request->getPost('id_daftar');
		$id_klaim = $this->request->getPost('id_klaim');
		if ($id_daftar == '' || $id_klaim == '') return false;

		$aTarif = $this->aTarif;

		$billing = $this->getBilling($id_daftar);
		foreach ($billing as $kbill => $vbill) {
			foreach ($aTarif as $k => $v) {
				if ($kbill == $k) $aTarif[$k][2] = $vbill;
			}
		}

		$rObat = $this->mklaim->tarifObat($id_daftar);
		$aTarif[14][2] = $rObat->INACBG;
		$aTarif[15][2] = $rObat->ALKES; // 03-07-2026
		$aTarif[16][2] = $rObat->BMHP;
		$aTarif[18][2] = $rObat->APOL;

		$fTarif = [];
		$total = 0;
		foreach ($aTarif as $k => $v) {
			$fTarif[$v[1]] = (float) $v[2];
			$total += (float)$v[2];
		}

		$data = array(
			'TARIF_PROSEDUR_NON_BEDAH' => (float)@$fTarif['tarif_prosedur_non_bedah'],
			'TARIF_PROSEDUR_BEDAH' => (float)@$fTarif['tarif_prosedur_bedah'],
			'TARIF_KONSULTASI' => (float)@$fTarif['tarif_konsultasi'],
			'TARIF_TENAGA_AHLI' => (float)@$fTarif['tarif_tenaga_ahli'],
			'TARIF_KEPERAWATAN' => (float)@$fTarif['tarif_keperawatan'],
			'TARIF_PENUNJANG' => (float)@$fTarif['tarif_penunjang'],
			'TARIF_RADIOLOGI' => (float)@$fTarif['tarif_radiologi'],
			'TARIF_LABORATORIUM' => (float)@$fTarif['tarif_laboratorium'],
			'TARIF_PELAYANAN_DARAH' => (float)@$fTarif['tarif_pelayanan_darah'],
			'TARIF_REHABILITASI' => (float)@$fTarif['tarif_rehabilitasi'],
			'TARIF_KAMAR' => (float)@$fTarif['tarif_kamar'],
			'TARIF_RAWAT_INTENSIF' => (float)@$fTarif['tarif_rawat_intensif'],
			'TARIF_OBAT' => (float)@$fTarif['tarif_obat'],
			'TARIF_OBAT_KRONIS' => (float)@$fTarif['tarif_obat_kronis'],
			'TARIF_OBAT_KEMOTERAPI' => (float)@$fTarif['tarif_obat_kemoterapi'],
			'TARIF_ALKES' => (float)@$fTarif['tarif_alkes'],
			'TARIF_BMHP' => (float)@$fTarif['tarif_bmhp'],
			'TARIF_SEWA_ALAT' => (float)@$fTarif['tarif_sewa_alat'],
			'TARIF_TOTAL' => $total,
			'MOD_BY' => session()->get('idp')
		);

		$st = $this->mklaim->updateKlaimPrediksi($data, $id_klaim);
		$msg = "Update Tarif Rumah Sakit";
		echo $this->message($msg, $st);
	}

	public function claimFinal_prediksi()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		$coder_nik = $this->request->getPost('coder_nik');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->claimFinal(['nomor_sep' => $nomor_sep, 'coder_nik' => $coder_nik], true);
		$flag = $response["metadata"]["code"] == 200 ? 1 : 0;
		$this->mklaim->updateKlaimPrediksi(['CLAIM_FINAL' => $flag, 'MOD_BY' => session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)], $id_klaim);
		$msg = "Final Klaim  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, ($flag == 1 ? true : false));
	}

	public function editClaim_prediksi()
	{
		$id_klaim = $this->request->getPost('id_klaim');
		$nomor_sep = $this->request->getPost('nomor_sep');
		if ($id_klaim == '' || $nomor_sep == '') return false;
		$response = $this->leklaim->methodRequest(['method' => 'reedit_claim', 'nomor_sep' => $nomor_sep], true);
		if ($response["metadata"]["code"] == 200) {
			$data = ['CLAIM_FINAL' => 0];
			$st = true;
		} else {
			$data = [];
			$st = false;
		}
		$this->mklaim->updateKlaimPrediksi(array_merge($data, ['MOD_BY' =>  session()->get('idp'), 'JSON_RESPONSE' => json_encode($response)]), $id_klaim);
		$msg = "Re-Edit CLAIM  : " . $response["metadata"]["message"] . " (" . $response["metadata"]["code"] . ")";
		echo $this->message($msg, $st);
	}

	public function printClaim_prediksi()
	{
		$nomor_sep = $this->request->getGet('nosep');
		if ($nomor_sep != '') {
			$response = $this->leklaim->claimPrint($nomor_sep, true);
			if (isset($response["metadata"]["code"])) {
				if ($response["metadata"]["code"] == 200) {
					$pdf = base64_decode($response["data"]);
					file_put_contents(FCPATH . "klaim.pdf", $pdf);
					header("Content-type:application/pdf");
					header("Content-Disposition:attachment;filename=eKlaim_" . $nomor_sep . ".pdf");
					echo $pdf;
					echo $this->message("Berhasil Print Klaim", true);
				} else {
					echo $this->message("Gagal Print Klaim", false);
				}
			} else {
				echo json_encode($response);
			}
		}
	}

	#endregion


	public function cek()
	{
		$json = '{"metadata": {"method": "search_diagnosis_inagrouper"}, "data": {"keyword": "D63"}}';
		$request = $this->leklaim->request($json);
		echo json_encode($request);
	}

	function compareDatesOnly($date1, $date2)
	{
		$d1 = new DateTime($date1);
		$d2 = new DateTime($date2);
		$d1Formatted = $d1->format('Y-m-d');
		$d2Formatted = $d2->format('Y-m-d');
		if ($d1Formatted === $d2Formatted) {
			return true;
		} else {
			return false;
		}
	}

	function getBilling($idxdaftar, $detail = false) // 17-05-2026
	{

		// $idxdaftar = $this->request->getGet('idx');
		$row = $this->db->query('SELECT * FROM t_pendaftaran WHERE IDXDAFTAR=' . $idxdaftar)->getRow();

		$query  = $this->db->query("SELECT DATE_FORMAT(a.CREATED_DATE, '%d-%m-%Y %H:%i') AS TANGGAL, c.ID AS ID_TARIF, 
			LEFT(c.NAMA_TARIF,80) AS NAMA_TARIF, 
			c.ID_KELOMPOK, c.ID_KELOMPOK_EKLAIM AS ID_KLAIM, 
			IF(c.ID_KELOMPOK_EKLAIM=4,'Periksa/Visit Dokter',e.NAMA) as NAMA_KLAIM, 
			a.JENIS_LAYANAN, a.IDHISRANAP, a.QTY, a.TARIFRS, a.KERINGANAN
            FROM t_billing_detail a
            LEFT JOIN t_billing b ON a.NORAWAT = b.NORAWAT
            LEFT JOIN m_tarif c ON a.IDTARIF = c.ID 
            LEFT JOIN m_carabayar d ON d.ID = a.CARABAYAR
            LEFT JOIN m_kelompok_tarif_eklaim e ON e.ID = c.ID_KELOMPOK_EKLAIM
            -- LEFT JOIN jenis_layanan f ON a.JENIS_LAYANAN = f.ID
			WHERE a.`STATUS` != 'BATAL' AND a.IDXDAFTAR=" . $idxdaftar . " ORDER BY c.ID_KELOMPOK_EKLAIM, a.JENIS_LAYANAN, a.IDXBILL ASC");

		$result = $query->getResult();

		// 21-07-2026 no cek last
		// $cako = 0;
		// foreach ($result as $row) { // CEK LAST AKOMODASI
		// 	if ($row->JENIS_LAYANAN == 4 && $row->ID_KELOMPOK == 4) {
		// 		$cako++;
		// 	}
		// }

		$data = [];
		$klaim = [];
		$iako = 1;
		foreach ($result as $row) {
			$tmp = (array)$row;

			// AKOMODASI 16-05-2026
			if ($row->JENIS_LAYANAN == 4 && $row->ID_KELOMPOK == 4) {
				$rhis = $this->db->query("SELECT TGL_MASUKRS, TGL_KELUARRS, KDCARABAYAR FROM t_history_ranap WHERE ID=" . $row->IDHISRANAP)->getRow();
				if ($rhis->TGL_KELUARRS != '' && $rhis->TGL_KELUARRS != '0000-00-00 00:00:00') {
					$tgl_keluar = $rhis->TGL_KELUARRS;
				} else {
					$tgl_keluar = date('Y-m-d H:i:s');
				}

				$jml_hari = datediff_getday($rhis->TGL_MASUKRS, $tgl_keluar);
				// if ($cako == $iako) { // 21-07-2026 no cek last
				$jml_hari = ($jml_hari < 1) ? 1 : $jml_hari; // 26-05-2026
				// }
				$iako++;
				$tmp['QTY'] = $jml_hari; //$total_jmlhari;
			}

			$tmp['SUBTOTAL'] = $tmp['QTY'] * $row->TARIFRS;
			$tmp['LAYANAN'] = $this->jenisLayanan($row->JENIS_LAYANAN);

			$data[] = $tmp;
			$klaim[$row->ID_KLAIM] = isset($klaim[$row->ID_KLAIM]) ? $klaim[$row->ID_KLAIM] + $tmp['SUBTOTAL'] : $tmp['SUBTOTAL'];
		}

		if (!$detail) {
			return $klaim;
		} else {
			return $data;
		}
	}

	function getObat($idxdaftar) // 17-05-2026
	{
		$dbfarmasi = db_connect('dbfarmasi');
		$query = $dbfarmasi->query("SELECT a.NORESEP, DATE_FORMAT(a.TGL_PENJUALAN, '%d-%m-%Y %H:%i') AS TANGGAL, a.JENIS_RAWAT, b.NAMA_OBAT, b.JUMLAH, b.HARGA, b.TOTAL 
				FROM t_billing_obat a 
				LEFT JOIN t_billing_obat_detail b ON a.ID=b.ID_BILLING_OBAT
				WHERE a.`STATUS` IN ('ambil','final') AND a.IDXDAFTAR=" . $idxdaftar);
		$result = $query->getResult();
		$data = [];
		foreach ($result as $row) {
			$tmp = (array)$row;
			$tmp['JUMLAH'] = (float)$row->JUMLAH;
			$tmp['LAYANAN'] = $this->jenisLayanan($row->JENIS_RAWAT);
			$data[] = $tmp;
		}
		return $data;
	}

	public function ajaxBilling()
	{
		$idxdaftar = $this->request->getGet('idx');
		$billing['billing'] = $this->getBilling($idxdaftar, true);
		$billing['obat'] = $this->getObat($idxdaftar);
		echo json_encode($billing, JSON_PRETTY_PRINT);
	}

	function jenisLayanan($id)
	{
		if ($id == 4) {
			return 'INAP';
		} elseif ($id == 3) {
			return 'JALAN';
		} elseif ($id == 2) {
			return 'IGD';
		} else {
			return 'LAIN';
		}
	}

	function total()
	{
		$data = $this->mklaim->total();
		echo json_encode([
			'total_tarif_rs' => 'Rp. ' . number_format($data->TARIF_TOTAL, 0, ',', '.'),
			'total_tarif_inacbg' => 'Rp. ' . number_format($data->CBG_TARIF, 0, ',', '.'),
			'total_tarif_idrg' => 'Rp. ' . number_format($data->TARIF_IDRG, 0, ',', '.'),
			'jumlah' => $data->JUMLAH,
			'send' => $data->CLAIM_SEND,
			'merge' => $data->COUNT_MERGE,
			'input' => $data->SET_CLAIM_DATA
		]);
	}

	public function getTambahBiaya()
	{
		$idxdaftar = $this->request->getGet('idxdaftar');
		$prediksi = $this->request->getGet('prediksi');
		$table = $prediksi ? 't_klaim_prediksi' : 't_klaim';
		$sql = "SELECT IDXKLAIM, NORAWAT, IDXPASIEN, NOMR, JENIS_RAWAT, KELAS_RAWAT, UPGRADE_CLASS_CLASS, RESPONSE_INACBG, TARIF_TOTAL, CBG_TARIF 
				FROM $table WHERE UPGRADE_CLASS_IND=1 AND IDXDAFTAR=" . $idxdaftar . " AND STATUSID=1";
		$row = $this->db->query($sql)->getRow();
		$biaya = $tarif = 0;
		if ($this->isJson($row->RESPONSE_INACBG)) {
			$cbg = json_decode($row->RESPONSE_INACBG, true);
			$biaya = isset($cbg['add_payment_amt']) ? $cbg['add_payment_amt'] : 0;
			$tarif = isset($cbg['tariff']) ? $cbg['tariff'] : 0;
		}

		$data = [
			'NORAWAT' => $row->NORAWAT,
			'NOMR' => $row->NOMR,
			'JENIS_RAWAT' => $row->JENIS_RAWAT,
			'TARIF_RS' => $row->TARIF_TOTAL,
			'TARIF_KLAIM' => $tarif,
			'BIAYA' => $biaya,
		];
		return json_encode($data);
	}

	function isJson(string $string): bool
	{
		json_decode($string);
		return json_last_error() === JSON_ERROR_NONE;
	}


	// end
}
