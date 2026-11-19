<?php

namespace App\Controllers;

use App\Libraries\Lsatusehat;
use App\Models\Mklaim;
use App\Models\Mapp;

class Satusehat extends SimrsController
{

	protected $db;
	protected $lsatusehat;
	protected $vfolder;
	protected $mapp;
	protected $lapp;
	protected $request;
	protected $mklaim;

	public function __construct()
	{
		$this->db = db_connect();
		$this->vfolder = 'satusehat/';
		$this->lsatusehat = new Lsatusehat();
		$this->mklaim = new MKlaim();
	}

	#region LIST DATA

	public function index()
	{
		return redirect()->to('/satusehat/datas');
	}

	public function datas()
	{
		$menuid = 501;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Data Satu Sehat';
		$data['menunav'] = $this->lapp->menu_navigation(500);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . 'data_satusehat_view', $data);
	}

	public function satusehat_getdata()
	{
		$tbl = "t_pendaftaran a";
		$column_order = ['', '', 'dt.JAM_SELESAI', 'a.NOMR', 'pa.NAMA', 'pa.TGLLAHIR', 'a.PASIENBARU', 'po.NAMA', 'dok.fullname', 'cb.NAMA', 'sk.keterangan'];
		$column_search = ['dt.JAM_SELESAI', 'a.NOMR', 'pa.NAMA', 'pa.JENISKELAMIN', 'pa.TGLLAHIR', 'a.PASIENBARU', ' po.NAMA', 'dok.fullname', 'cb.NAMA', 'sk.keterangan'];
		$order = ['a.TGLREG' => 'ASC'];
		$addwhere = ['a.BATAL' => 0];

		if ($this->request->getPost()) {

			$lists = $this->get_dt_satusehat($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$complete = $this->request->getPost('complete') == "1" ? true : false;
			foreach ($lists as $arow) {
				$resource = '';
				// $arrResource = $arow->RESOURCE == null ? [] : explode('#', $arow->RESOURCE);
				// foreach ($arrResource as $r) {

				if ($arow->ST_FINISH == 1) {
					$resource .= ' <span class="my-box color1" title="Encounter Finish">E</span>';
				} elseif ($arow->ST_ENCOUNTER == 1) {
					$resource .= ' <span class="my-box color0" title="Encounter Arrive">E</span>';
				} else {
					$resource = $arow->MESSAGE;
				}

				if ($arow->ST_OBSERVATION == 1) $resource .= ' <span class="my-box color2" title="Observation">O</span>';
				if ($arow->ST_IMPRESSION == 1) $resource .= ' <span class="my-box color3" title="Clinical Impression">I</span>';
				if ($arow->ST_CONDITION == 1) $resource .= ' <span class="my-box color4" title="Condition">C</span>'; // Diagnosis
				if ($arow->ST_PROCEDURE == 1) $resource .= ' <span class="my-box color5" title="Procedure">P</span>';
				if ($arow->ST_MEDICATION == 1) $resource .= ' <span class="my-box color6" title="Medication">M</span>';
				if ($arow->ST_LABORATORIUM == 1) $resource .= ' <span class="my-box color7" title="Laboratorium">L</span>';
				if ($arow->ST_ALLERGY == 1) $resource .= ' <span class="my-box color8" title="Allergy">A</span>';
				if ($arow->ST_COMPOSITION == 1) $resource .= ' <span class="my-box color9" title="Composition Diet Gizi">G</span>'; // Diet Gizi
				if ($arow->ST_RADIOLOGI == 1) $resource .= ' <span class="my-box color10" title="Radiologi">R</span>';
				if ($arow->ST_IMMUNIZATION == 1) $resource .= ' <span class="my-box color10" title="Immunization">Im</span>';
				if (!empty($arow->encounter_id_ranap)) {
					$resource .= ' <span class="my-box color20" title="Rawat Inap">RI</span>';
					if ($arow->condition_ranap == 1) $resource .= ' <span class="my-box color21" title="Diagnosis Rawat Inap">C</span>';
					if ($arow->procedure_ranap == 1) $resource .= ' <span class="my-box color22" title="Procedure Rawat Inap">P</span>';
					if ($arow->medication_ranap == 1) $resource .= ' <span class="my-box color23" title="Medication Rawat Inap">M</span>';
					if ($arow->laboratorium_ranap == 1) $resource .= ' <span class="my-box color24" title="Laboratorium Rawat Inap">L</span>';
					$view = '<button type="button" class="btn btn-sm btn-info" onclick="viewEncounter(' . $arow->IDXDAFTAR . ', 1);"><i class="fas fa-eye"></i>&nbsp; View</button> ';
				} else {
					$view = $arow->ENCOUNTER_ID != '' ? '<button type="button" class="btn btn-sm btn-info" onclick="viewEncounter(' . $arow->IDXDAFTAR . ', 2);"><i class="fas fa-eye"></i>&nbsp; View</button> ' : '';
				}

				$inap = 0;
				if ($arow->TINDAK_LANJUT == 1) {
					$txtKeluar = 'Diijinkan';
				} elseif ($arow->TINDAK_LANJUT == 2) {
					$txtKeluar = 'Rawat Inap';
					$inap = 1;
				} else {
					$txtKeluar = $arow->keterangan;
				}

				// }
				$send = ''; //'<button type="button" class="btn btn-sm btn-success" onclick="postEncounter(' . $arow->IDXDAFTAR . ');" title="' . $arow->IDXDAFTAR . '"><i class="fas fa-paper-plane"></i>&nbsp; Send</button> ';
				// $cek = '<button type="button" class="btn btn-sm btn-default" onclick="cekData(' . $arow->IDXDAFTAR . ');" title="Cek Data"><i class="fas fa-code"></i></button>';

				$action = $send . $view .
					'<button class="btn btn-default btn-sm dropdown-toggle btn-menu" type="button" id="ddMenu' . $no . '" ' .
					'data-id="' . $arow->IDXDAFTAR . '" data-pasien="' . $arow->IDXPASIEN . '" data-dokter="' . $arow->DPJP . '" data-inap="' . $inap . '" ' .
					'data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-cog"></i></button>' .
					'<div class="dropdown-menu" aria-labelledby="ddMenu' . $no . '" id="dd-item-' . $arow->IDXDAFTAR . '"></div>';
				if ($complete) {
					if ($arow->ST_CONDITION != 1) {
						$sql = "SELECT IDXDAFTAR FROM t_koding WHERE IDXDAFTAR=" . $arow->IDXDAFTAR . " AND STATUSID!=0 LIMIT 1";
						if ($this->db->query($sql)->getRow()) $action .= '&nbsp; <span class="badge bg-secondary">Diagnosis</span>';
					}
					if ($arow->ST_MEDICATION != 1) {
						$sql = "SELECT IDXDAFTAR FROM t_terapi_obat WHERE IDXDAFTAR = " . $arow->IDXDAFTAR . " AND STATUSID!=0 LIMIT 1";
						if ($this->db->query($sql)->getRow()) $action .= '&nbsp; <span class="badge bg-info">Medication</span>';
					}
					if ($arow->ST_LABORATORIUM != 1) {
						$sql = "SELECT IDORDER FROM t_hasillab WHERE IDXDAFTAR = " . $arow->IDXDAFTAR . " AND STATUSID!=0 LIMIT 1";
						if ($this->db->query($sql)->getRow()) $action .= '&nbsp; <span class="badge bg-warning">Laborat</span>';
					}

					// $action .= '<span class="badge bg-success">Complete</span>';
				}

				$row = [];
				$no++;
				$row[0] = $no;
				$row[1] = dateformatindo($arow->JAMREG, 92);
				$row[2] = $arow->NOMR;
				$row[3] = '<b>' . $arow->NAMA . '</b><br><span class="badge bg-' . ($arow->JENISKELAMIN == 'P' ? 'success' : 'primary') . '">' . $arow->JENISKELAMIN . '</span>&nbsp; ' . date('d-m-Y', strtotime($arow->TGLLAHIR));
				$row[4] = '<b>' . ($arow->lokasi ?? '') . '</b>' . ($arow->nama_dokter ? '<br>' . $arow->nama_dokter : '');
				$row[5] = $arow->carabayar;
				$row[6] = $txtKeluar;
				$row[7] = $resource . ' <span id="tanda-' . $arow->IDXDAFTAR . '"></span>';
				$row[8] = $action;
				$data[] = $row;
			}

			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->count_all_satusehat($tbl, $addwhere),
				"recordsFiltered" => $this->count_filtered_satusehat($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	function _dt_query_satusehat($tbl, $column_search, $column_order, $order)
	{
		$fpost = $this->request->getPost();

		$this->dt = $this->db->table($tbl);

		$this->dt->select("a.IDXDAFTAR, a.NORAWAT, a.IDXPASIEN, a.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN, pa.PATIENT_ID,
			dt.DPJP, dok.fullname AS nama_dokter, a.KDPOLY as id_poli, po.NAMA as lokasi, a.TGLREG, a.JAMREG, dt.TINDAK_LANJUT,
			sk.keterangan, cb.NAMA AS carabayar, a.IDCARABAYAR, ss.ENCOUNTER_ID, ss.CREATED_DATE, ss.MOD_DATE, ss.MESSAGE,
			ss.ST_ENCOUNTER, ss.ST_OBSERVATION, ss.ST_CONDITION, ss.ST_PROCEDURE, ss.ST_MEDICATION, ss.ST_LABORATORIUM, ss.ST_ALLERGY, ss.ST_IMPRESSION, ss.ST_IMMUNIZATION, ss.ST_COMPOSITION, ss.ST_RADIOLOGI, ss.ST_FINISH,
			si.ENCOUNTER_ID AS encounter_id_ranap, si.ST_CONDITION AS condition_ranap, si.ST_PROCEDURE AS procedure_ranap, si.ST_MEDICATION AS medication_ranap, si.ST_LABORATORIUM AS laboratorium_ranap")
			->join('m_pasien pa', 'a.IDXPASIEN = pa.ID')
			->join('t_diagnosadanterapi dt', 'a.IDXDAFTAR = dt.IDXDAFTAR', 'LEFT')
			->join('m_poly po', 'a.KDPOLY = po.ID')
			->join('v_alldokter dok', 'a.DPJP = dok.ID', 'LEFT')
			->join('m_carabayar cb', 'a.IDCARABAYAR = cb.ID')
			->join('m_statuskeluar sk', 'dt.TINDAK_LANJUT = sk.`status`')
			->join('t_satusehat ss', 'a.IDXDAFTAR = ss.IDXDAFTAR', 'LEFT')
			->join('t_satusehat_ranap si', 'dt.TINDAK_LANJUT = 2 AND a.IDXDAFTAR = si.IDXDAFTAR', 'LEFT');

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
		if ($this->request->getPost('fail') && $this->request->getPost('fail') == 1) {
			$this->dt->where('ss.ST_FAIL', 1);
		}
		if ($this->request->getPost('belum') && $this->request->getPost('belum') == 1) {
			$this->dt->where('ss.ST_ENCOUNTER IS NULL');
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

	function get_dt_satusehat($tbl, $column_search, $column_order, $order, $addwhere = '')
	{
		$this->_dt_query_satusehat($tbl, $column_search, $column_order, $order);
		if ($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		$query = $this->dt->get();
		return $query->getResult();
	}

	function count_filtered_satusehat($tbl, $column_search, $column_order, $order, $addwhere)
	{
		$this->_dt_query_satusehat($tbl, $column_search, $column_order, $order);
		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	function count_all_satusehat($tbl, $addwhere)
	{
		$this->dt = $this->db->table($tbl)->select('a.IDXDAFTAR');

		if ($addwhere != '') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	#endregion

	#region KYC

	public function kyc()
	{
		$menuid = 502;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'KYC Satu Sehat';
		$data['menunav'] = $this->lapp->menu_navigation(500);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . 'kyc_view', $data);
	}

	#endregion

	#region GET

	public function token($reset = '')
	{
		$bReset = $reset == 'reset' ? true : false;
		$token = $this->lsatusehat->getTokenCache($bReset);
		$this->viewJSON($token);
	}

	public function patient()
	{
		echo $this->lsatusehat->patient($this->request->getGet('nik'));
	}

	public function organization()
	{
		$result = $this->lsatusehat->organization();
		$arr = json_decode($result, true);
		$this->viewJSON($arr);
	}

	public function location()
	{
		if ($this->request->getGet('list') == 1) {
			$arr = json_decode($this->lsatusehat->location(), true);
			echo '<table>';
			foreach ($arr['result']['entry'] as $entry) {
				echo '<tr><td>' . $entry['resource']['name'] . '</td><td>' . $entry['resource']['id'] . '</td></tr>';
			}
			echo '</table>';
		} else {
			$result = $this->lsatusehat->location();
			$arr = json_decode($result, true);
			$this->viewJSON($arr);
		}
	}

	public function practitioner()
	{
		if ($this->request->getGet('nik') != '') {
			echo $this->lsatusehat->practitioner($this->request->getGet('nik'));
		} else {
			echo $this->lsatusehat->request('Practitioner?name=' . $this->request->getGet('name') . '&gender=' . $this->request->getGet('gender') . '&birthdate=' . $this->request->getGet('birthdate')); // Practitioner?name=***&gender=male&birthdate=1995-02-02
		}
	}

	function getRajal($idxdaftar)
	{
		$sql = "SELECT pd.IDXDAFTAR, pd.TGLREG, pd.JAMREG, pd.NORAWAT, pd.IDXPASIEN, pd.KDPOLY, pd.MASUKPOLY, pd.KELUARPOLY,
				po.LOCATION_ID, po.LOCATION_NAME,
				pas.NOMR, pas.NAMA AS NAMA_PASIEN, pas.PATIENT_ID, pas.PATIENT_NAME, dt.DPJP, dok.PRACTITIONER_ID, dok.PRACTITIONER_NAME, 
				dt.CLINICAL_IMPRESSION, dt.IDXTERAPI, ss.ENCOUNTER_ID
				FROM t_pendaftaran pd 
				LEFT JOIN m_pasien pas ON pd.IDXPASIEN=pas.ID
				LEFT JOIN m_poly po ON pd.KDPOLY=po.ID
				LEFT JOIN t_diagnosadanterapi dt ON pd.IDXDAFTAR=dt.IDXDAFTAR
				LEFT JOIN employees dok ON dt.DPJP=dok.ID
				LEFT JOIN t_satusehat ss ON pd.IDXDAFTAR=ss.IDXDAFTAR
				WHERE pd.IDXDAFTAR=" . $idxdaftar . " LIMIT 1";
		$row = $this->db->query($sql)->getRow();

		$gmDaftar = gmdate('c', strtotime($row->JAMREG));
		$stt1 = empty($row->MASUKPOLY) ? strtotime($row->JAMREG) : strtotime($row->MASUKPOLY);
		$stt2 = strtotime($row->KELUARPOLY);
		if ($stt2 < $stt1)
			$stt2 = strtotime($row->MASUKPOLY . ' +30 minute');
		$gmMasuk = gmdate('c', $stt1);
		$gmKeluar = gmdate('c', $stt2);

		if ($row->KDPOLY == 14) { // IGD 21-06-2026
			$sql = "SELECT NADI, PERNAFASAN, TEKANAN_DARAH, TEKANAN_DARAH_DIASTOLE, SUHU, ALERGI
				FROM t_triase_igd
				WHERE IDXDAFTAR=" . $idxdaftar . " AND STATUSID=1 LIMIT 1";
			$row2 = $this->db->query($sql)->getRow();
		} else { // Rawat Jalan 21-06-2026
			if ($row->IDXTERAPI != '') {
				$sql = "SELECT NADI, PERNAFASAN, TEKANAN_DARAH, TEKANAN_DARAH_DIASTOLE, SUHU, RIWAYAT_ALERGI AS ALERGI
				FROM t_detail_diagnosadanterapi
				WHERE IDXTERAPI=" . $row->IDXTERAPI . " LIMIT 1";
				$row2 = $this->db->query($sql)->getRow();
			} else {
				$row2 = [];
			}
		}

		$nadi = !empty($row2->NADI) ? (float) $row2->NADI : 0;
		$sistolik = !empty($row2->TEKANAN_DARAH) ? (float) $row2->TEKANAN_DARAH : 0;
		$diastolik = !empty($row2->TEKANAN_DARAH_DIASTOLE) ? (float) $row2->TEKANAN_DARAH_DIASTOLE : 0;
		$pernafasan = !empty($row2->PERNAFASAN) ? (float) $row2->PERNAFASAN : 0;
		$suhu = !empty($row2->SUHU) ? (float) $row2->SUHU : 0;
		$alergi = !empty($row2->ALERGI) && substr($row2->ALERGI, 0, 1) == '1' ? explode('|', $row2->ALERGI)[1] : '';

		return [
			'idxdaftar' => $row->IDXDAFTAR,
			'nomr' => $row->NOMR,
			'tglreg' => $row->TGLREG,
			'norawat' => $row->NORAWAT,
			'igd' => $row->KDPOLY == 14 ? 1 : 0,
			'inap' => 0,
			'idxpasien' => $row->IDXPASIEN,
			'dokterId' => $row->DPJP,
			'daftar' => $gmDaftar,
			'masuk' => $gmMasuk,
			'keluar' => $gmKeluar,
			'patientId' => $row->PATIENT_ID, // 'P02478375538', // dummy $row->NOMR,
			'patientName' => $row->PATIENT_NAME, // 'Ardianto Putra', // dummy $row->NAMA_PASIEN,
			'practitionerId' => $row->PRACTITIONER_ID, // '10009880728', // dummy
			'practitionerName' => $row->PRACTITIONER_NAME, //'dr. Alexander', // dummy $row->NAMA_DOKTER,
			'locationId' => $row->LOCATION_ID, // '2df78a12-7c3e-4d70-8703-b71d45876ac4', // test urology
			'locationName' => $row->LOCATION_NAME,
			'nadi' => $nadi != 0 ? (string) $nadi : "",
			'sistolik' => $sistolik != 0 ? (string) $sistolik : "",
			'diastolik' => $diastolik != 0 ? (string) $diastolik : "",
			'pernafasan' => $pernafasan != 0 ? (string) $pernafasan : "",
			'suhu' => $suhu != 0 ? (string) $suhu : "",
			'alergi' => $alergi,
			'prognosis' => $row->CLINICAL_IMPRESSION,
			// 'performerId' => '10014058550',
			// 'performerName' => 'Sheila Annisa S.Kep',

			'encounterId' => $row->ENCOUNTER_ID,
			'mulai' => $gmKeluar,
			'selesai' => gmdate('c', strtotime('+15 minutes', $stt2)) // default sementara waktu akhir

		];
	}

	public function getMedication($idxdaftar, $inap = 0)
	{

		$sqlRanap = $inap == 1 ? " AND a.JENIS_RAWAT=4" : " AND a.JENIS_RAWAT!=4"; // igd = 2, rajal = 3, ranap = 4

		$sql = "SELECT a.ID, a.KODE_OBAT, a.NAMA_OBAT, a.JUMLAH_DOSIS AS DOSIS_RESEP, a.JUMLAH_HARI, a.JUMLAH, a.SIGNA, a.RUTE, a.WAKTU, a.TGL_RESEP,
				b.KFA1_CODE, b.KFA1_NAME, b.KFA2_CODE, b.KFA2_NAME, b.KFA3_CODE, b.KFA3_NAME, 
				b.NUMERATOR_VALUE, b.NUMERATOR_CODE, b.NUMERATOR_SYSTEM, b.DENOMINATOR_VALUE, b.DENOMINATOR_CODE, b.DENOMINATOR_SYSTEM, b.DENOMINATOR_UNIT, b.FORM_CODE, b.FORM_NAME,
				a.NORESEP, a.JENIS_RAWAT
                FROM t_terapi_obat a 
                LEFT JOIN m_obat_kfa b ON a.KODE_OBAT = b.KODE_OBAT
                WHERE a.IDXDAFTAR = " . $idxdaftar . " AND b.KODE_OBAT IS NOT NULL AND a.STATUSID!=0 AND b.STATUSID=1" . $sqlRanap . " GROUP BY a.KODE_OBAT";

		$result = $this->db->query($sql)->getResult();

		$data = [];
		foreach ($result as $row) {
			if ($row->JUMLAH > 0) {
				$obat_code = $obat_display = '';
				if (empty($row->KFA3_CODE)) {
					if (empty($row->KFA2_CODE)) {
						$obat_code = $row->KFA1_CODE;
						$obat_display = $row->KFA1_NAME;
					} else {
						$obat_code = $row->KFA2_CODE;
						$obat_display = $row->KFA2_NAME;
					}
				} else {
					$obat_code = $row->KFA3_CODE;
					$obat_display = $row->KFA3_NAME;
				}

				$jumlah_dosis = 1;
				$jumlah_hari = $row->JUMLAH / $jumlah_dosis;

				$data[] = [
					'noresep' => $row->NORESEP,
					'obat_code' => $obat_code,
					'obat_display' => $obat_display,
					'bentuk_code' => $row->FORM_CODE,
					'bentuk_display' => $row->FORM_NAME,
					'bahan_code' => $row->KFA1_CODE,
					'bahan_display' => $row->KFA1_NAME,
					'num_value' => $row->NUMERATOR_VALUE,
					'num_code' => $row->NUMERATOR_CODE,
					'num_system' => $row->NUMERATOR_SYSTEM,
					'den_value' => $row->DENOMINATOR_VALUE,
					'den_code' => $row->DENOMINATOR_CODE,
					'den_system' => $row->DENOMINATOR_SYSTEM,
					'den_unit' => $row->DENOMINATOR_UNIT,
					'jenis_code' => 'NC', // NC - Non-compound (Non Racikan), SD - Gives of such doses, EP - Divide into equal parts
					'jenis_display' => 'Non-compound',
					'kode_obat' => $row->KODE_OBAT,
					'quantity' => $row->JUMLAH,
					'signa' => $row->SIGNA,
					'jumlah_dosis' => $jumlah_dosis, //$row->DOSIS_RESEP
					'jumlah_hari' => $jumlah_hari, //$row->JUMLAH_HARI'] < 1 ? 1 : $v['JUMLAH_HARI'];
					'route_code' => 'O', // default
					'route_display' => 'Oral', // default
					'category_code' => 'outpatient', // outpatient (rajal), inpatient (ranap), community, discharge (pulang ranap)
					'category_display' => 'Outpatient',
					'apotekerId' => '10012200230',
					'apotekerName' => 'DWITA YULIANDARI WAHYUNINGTYAS',
					'locationId' => '441e006e-7835-4ac8-9750-001bb5de6b5b',
					'locationName' => 'Instalasi Farmasi',
					'mulai' => gmdate('c', strtotime($row->TGL_RESEP)),
					'selesai' => gmdate('c', strtotime($row->TGL_RESEP . ' +15 minutes')), // default sementara waktu akhir
					'pengkajian' => 0,
				];
			}
		}
		// echo json_encode($data);
		return $data;
	}

	public function getLaborat($idxdaftar, $inap = 0)
	{
		$sqlRanap = $inap == 1 ? " AND a.JENIS_RAWAT=4" : " AND a.JENIS_RAWAT!=4"; // igd = 2, rajal = 3, ranap = 4

		$sql = "SELECT a.IDORDER, a.TGLHASIL, b.NILAI_HASIL, b.NILAI_RUJUKAN_ATAS, c.*, d.DIAGNOSA, d.NOMR, 
			ord.TANGGAL_ORDER, ord.TGL_MULAI, ord.KET, ord.DIAGNOSA,
			a.SPESIMEN, b.NAMA_PEMERIKSAAN AS NAMA_PEMERIKSAAN1, b.SATUAN AS SATUAN1, b.NILAI_RUJUKAN_ATAS,
			dok.ID AS ID_DOKTER, dok.PRACTITIONER_ID AS PRACTITIONER_ID1, dok.PRACTITIONER_NAME AS PRACTITIONER_NAME1, dok.FIRSTNAME AS NAMA1,
			exp.ID AS ID_EXP, exp.PRACTITIONER_ID AS PRACTITIONER_ID2, exp.PRACTITIONER_NAME AS PRACTITIONER_NAME2, exp.FIRSTNAME AS NAMA2,
			ana.ID AS ID_ANALIS, ana.PRACTITIONER_ID AS PRACTITIONER_ID3, ana.PRACTITIONER_NAME AS PRACTITIONER_NAME3, ana.FIRSTNAME AS NAMA3
			FROM t_hasillab a 
			LEFT JOIN t_hasillab_detail b ON a.ID=b.IDHASIL
			LEFT JOIN m_laborat_loinc c ON b.IDJENIS_PEMERIKSAAN=c.KODE_LABORAT
			LEFT JOIN t_klaim d ON a.IDXDAFTAR=d.IDXDAFTAR
			LEFT JOIN t_orderlab ord ON a.IDORDER=ord.IDXORDERLAB
			LEFT JOIN employees dok ON ord.KDDOKTER=dok.ID
			LEFT JOIN employees exp ON a.KDDOKTER=exp.ID
			LEFT JOIN employees ana ON a.KDANALIS_LAB=ana.ID
			WHERE a.IDXDAFTAR=" . $idxdaftar . " AND a.STATUSID!=0 AND b.STATUSID!=0 AND c.KODE_LABORAT IS NOT NULL AND c.STATUSID!=0" . $sqlRanap . " GROUP BY c.KODE_LABORAT";
		$result = $this->db->query($sql)->getResult();

		$requestID = $reqPractitionerId = $reqPractitionerName = '';
		$expId = $expPractitionerId = $expPractitionerName = '';
		$analisId = $anaPractitionerId = $anaPractitionerName = '';

		$data = [];
		foreach ($result as $row) {

			// if ($row->PRACTITIONER_ID1 == '') {
			// 	if ($requestID != $row->ID_DOKTER) {
			// 		$practitioner = $this->updatePractitioner($row->ID_DOKTER);
			// 		$result = $practitioner['RESULT'];
			// 		if ($practitioner['PRACTITIONER_ID'] != '') {
			// 			$requestID = $row->ID_DOKTER;
			// 			$reqPractitionerId = $practitioner['PRACTITIONER_ID'];
			// 			$reqPractitionerName = $practitioner['PRACTITIONER_NAME'];
			// 		} else {
			// 			$requestID = $reqPractitionerId = $reqPractitionerName = '';
			// 		}
			// 	}
			// } else {
			// $requestID = $row->ID_DOKTER;
			$reqPractitionerId = $row->PRACTITIONER_ID1;
			$reqPractitionerName = $row->PRACTITIONER_NAME1;
			// }

			// if ($row->PRACTITIONER_ID2 == '') {
			// 	if ($expId != $row->ID_EXP) {
			// 		$practitioner = $this->updatePractitioner($row->ID_EXP);
			// 		$result = $practitioner['RESULT'];
			// 		if ($practitioner['PRACTITIONER_ID'] != '') {
			// 			$expId = $row->ID_EXP;
			// 			$expPractitionerId = $practitioner['PRACTITIONER_ID'];
			// 			$expPractitionerName = $practitioner['PRACTITIONER_NAME'];
			// 		} else {
			// 			$expId = $expPractitionerId = $expPractitionerName = '';
			// 		}
			// 	}
			// } else {
			// $expId = $row->ID_EXP;
			$expPractitionerId = $row->PRACTITIONER_ID2;
			$expPractitionerName = $row->PRACTITIONER_NAME2;
			// }

			if ($row->PRACTITIONER_ID3 == '') {
				if ($analisId != $row->ID_ANALIS)
					$practitioner = $this->updatePractitioner($row->ID_ANALIS);
				$result = $practitioner['RESULT'];
				if ($practitioner['PRACTITIONER_ID'] != '') {
					$analisId = $row->ID_ANALIS;
					$anaPractitionerId = $practitioner['PRACTITIONER_ID'];
					$anaPractitionerName = $practitioner['PRACTITIONER_NAME'];
				} else {
					$analisId = $anaPractitionerId = $anaPractitionerName = '';
				}
			} else {
				$analisId = $row->ID_ANALIS;
				$anaPractitionerId = $row->PRACTITIONER_ID3;
				$anaPractitionerName = $row->PRACTITIONER_NAME3;
			}


			$data[] = [

				'loinc_code' => $row->LOINC_CODE,
				'loinc_display' => $row->LOINC_NAME,
				'nama_pemeriksaan' => $row->NAMA_PEMERIKSAAN,
				// 'encounter_display' => "Permintaan Pemeriksaan " . $row['nama_pemeriksaan'] . " " . tgl($row['tanggal'], true),
				'waktu_order' => gmdate('c', strtotime($row->TANGGAL_ORDER)),
				'reason' => $row->KET . ' , ' . $row->DIAGNOSA,

				// SPECIMEN
				'waktu_mulai' => gmdate('c', strtotime($row->TGL_MULAI)),
				'specimen_code' => $row->SPECIMEN_CODE,
				'specimen_name' => $row->SPECIMEN_NAME,
				'specimen_collection_code' => $row->SPECIMEN_COLLECTION_CODE,
				'specimen_collection_name' => $row->SPECIMEN_COLLECTION_NAME,

				'specimen_id' => '',
				// 'kode_lis' 			=> $row->KODE_LIS,
				'hasil_value' => $row->NILAI_HASIL,
				'hasil_satuan' => $row->SATUAN,
				'waktu_hasil' => gmdate('c', strtotime($row->TGLHASIL)),


				// Diagnostic Report
				'category_code' => $row->CATEGORY_CODE,
				'category_name' => $row->CATEGORY_NAME,
				// $dt['conclusion'] = $v['DIAGNOSIS'];
				// $dt['waktu_diag_mulai'] = $v['TGL_MULAI'];
				// $dt['waktu_diag_selesai'] = $v['TGL_SELESAI'];
				// $dt['diagnostic_report_id'] = '';
				'reqPractitionerId' => $reqPractitionerId,
				'reqPractitionerName' => $reqPractitionerName,
				'expPractitionerId' => $expPractitionerId,
				'expPractitionerName' => $expPractitionerName,
				'anaPractitionerId' => $anaPractitionerId,
				'anaPractitionerName' => $anaPractitionerName,

				'data_test' => $row->NAMA_PEMERIKSAAN1 . ' - ' . $row->SATUAN1 . ' - ' . $row->SPESIMEN . ' - ' . $row->NILAI_RUJUKAN_ATAS,
			];
		}
		return $data;
		// echo '<pre>' . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
	}

	public function getRadiologi($idxdaftar)
	{
		$sql = "SELECT a.KODEJASA, t.NAMA_TARIF AS NAMA_PEMERIKSAAN, a.IDXORDERRAD, a.TANGGAL_ORDER, a.TGL_MULAI, a.TGL_SELESAI, a.KET, a.DIAGNOSA,
			dok1.ID AS ID_DOK1, dok1.PRACTITIONER_ID AS PRACTITIONER_ID1, dok1.PRACTITIONER_NAME AS PRACTITIONER_NAME1, dok1.FIRSTNAME AS NAMA1,
			dok2.ID AS ID_DOK2, dok2.PRACTITIONER_ID AS PRACTITIONER_ID2, dok2.PRACTITIONER_NAME AS PRACTITIONER_NAME2, dok2.FIRSTNAME AS NAMA2,
			exp.HASIL, exp.KESIMPULAN,
			lo.LOINC_CODE, lo.LOINC_NAME
			FROM t_radiologi a 
			LEFT JOIN m_tarif t ON a.KODEJASA=t.ID
			LEFT JOIN m_radiologi_loinc lo ON a.KODEJASA=lo.KODE_RADIOLOGI
			LEFT JOIN employees dok1 ON a.KDDOKTER=dok1.ID
			LEFT JOIN employees dok2 ON a.KDDOKTER_PEMBACA=dok2.ID
			LEFT JOIN t_radiologi_expertise exp ON a.KHASH=exp.KHASH
			WHERE a.IDXDAFTAR=" . $idxdaftar . " AND a.STATUSID!=0 AND lo.KODE_RADIOLOGI IS NOT NULL AND lo.STATUSID!=0";
		$result = $this->db->query($sql)->getResult();

		$requestID = $reqPractitionerId = $reqPractitionerName = '';
		$expId = $expPractitionerId = $expPractitionerName = '';
		// $analisId = $anaPractitionerId = $anaPractitionerName = '';

		$data = [];
		foreach ($result as $row) {

			if ($row->PRACTITIONER_ID1 == '') {
				if ($requestID != $row->ID_DOK1) {
					$practitioner = $this->updatePractitioner($row->ID_DOK1);
					$result = $practitioner['RESULT'];
					if ($practitioner['PRACTITIONER_ID'] != '') {
						$requestID = $row->ID_DOK1;
						$reqPractitionerId = $practitioner['PRACTITIONER_ID'];
						$reqPractitionerName = $practitioner['PRACTITIONER_NAME'];
					} else {
						$requestID = $reqPractitionerId = $reqPractitionerName = '';
					}
				}
			} else {
				$requestID = $row->ID_DOK1;
				$reqPractitionerId = $row->PRACTITIONER_ID1;
				$reqPractitionerName = $row->PRACTITIONER_NAME1;
			}

			if ($row->PRACTITIONER_ID2 == '') {
				if ($expId != $row->ID_DOK2) {
					$practitioner = $this->updatePractitioner($row->ID_DOK2);
					$result = $practitioner['RESULT'];
					if ($practitioner['PRACTITIONER_ID'] != '') {
						$expId = $row->ID_DOK2;
						$expPractitionerId = $practitioner['PRACTITIONER_ID'];
						$expPractitionerName = $practitioner['PRACTITIONER_NAME'];
					} else {
						$expId = $expPractitionerId = $expPractitionerName = '';
					}
				}
			} else {
				$expId = $row->ID_DOK2;
				$expPractitionerId = $row->PRACTITIONER_ID2;
				$expPractitionerName = $row->PRACTITIONER_NAME2;
			}

			$data[] = [

				'loinc_code' => $row->LOINC_CODE,
				'loinc_display' => $row->LOINC_NAME,
				'nama_pemeriksaan' => $row->NAMA_PEMERIKSAAN,
				// 'encounter_display' => "Permintaan Pemeriksaan " . $row['nama_pemeriksaan'] . " " . tgl($row['tanggal'], true),
				'waktu_order' => gmdate('c', strtotime($row->TANGGAL_ORDER)),
				'reason' => $row->KET . ' , ' . $row->DIAGNOSA,
				//'acsn'				=> 'ACSN-',

				// Diagnostic Report
				// 'category_code' 	=> $row->CATEGORY_CODE,
				// 'category_name' 	=> $row->CATEGORY_NAME,
				'reqPractitionerId' => $reqPractitionerId,
				'reqPractitionerName' => $reqPractitionerName,
				'radPractitionerId' => $expPractitionerId,
				'radPractitionerName' => $expPractitionerName,
				// 'anaPractitionerId' 		=> $anaPractitionerId,
				// 'anaPractitionerName' 		=> $anaPractitionerName

			];
		}
		return $data;
		// echo '<pre>' . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
	}

	public function getRanap($idxdaftar)
	{
		$sql = "SELECT pd.IDXDAFTAR, pd.TGLREG, pd.JAMREG, pd.NORAWAT, pd.IDXPASIEN, pd.KDPOLY,
				ru.LOCATION_ID, ru.LOCATION_NAME, ss.ENCOUNTER_ID AS ENCOUNTER_ID_RAJAL, si.ENCOUNTER_ID,
				pas.NOMR, pas.NAMA AS NAMA_PASIEN, pas.PATIENT_ID, pas.PATIENT_NAME, 
				dok.PRACTITIONER_ID AS PERFORMER_ID, dok.PRACTITIONER_NAME AS PERFORMER_NAME,
				ad.TGL_MASUKRS_AWAL, ad.TGL_KELUARRS, ad.ICD_MASUK_1, ad.ICD_MASUK_2,
				ord.PRACTITIONER_ID, ord.PRACTITIONER_NAME
				FROM t_pendaftaran pd 
        		LEFT JOIN t_admission ad ON pd.IDXDAFTAR=ad.IDXDAFTAR
				LEFT JOIN m_pasien pas ON pd.IDXPASIEN=pas.ID
				LEFT JOIN employees dok ON ad.DOKTERPJ=dok.ID
				LEFT JOIN employees ord ON ad.DOKTERPENGIRIM=ord.ID
				LEFT JOIN m_ruang ru ON ad.IDRUANG=ru.ID
				LEFT JOIN t_satusehat ss ON ss.IDXDAFTAR=pd.IDXDAFTAR
				LEFT JOIN t_satusehat_ranap si ON si.IDXDAFTAR=pd.IDXDAFTAR
				WHERE pd.IDXDAFTAR=" . $idxdaftar . " LIMIT 1";
		$row = $this->db->query($sql)->getRow();

		$sql2 = "SELECT DIAGNOSIS, PROSEDUR FROM t_koding WHERE IDXDAFTAR=" . $idxdaftar;
		$row2 = $this->db->query($sql2)->getRow();

		$icd10code = $icd10display = '';
		if (!empty($row2)) {
			$diag = explode('#', $row2->DIAGNOSIS);
			$icd10 = $this->mklaim->getIDRG($diag[0], 'ICD10');
			$icd10code = $icd10->CODE;
			$icd10display = $icd10->DESCRIPTION;
		}

		return [
			'idxdaftar' => $row->IDXDAFTAR,
			'nomr' => $row->NOMR,
			'tglreg' => $row->TGLREG,
			'tgl_masuk' => $row->TGL_MASUKRS_AWAL,
			'tgl_keluar' => $row->TGL_KELUARRS,
			'norawat' => $row->NORAWAT,
			'igd' => $row->KDPOLY == 14 ? 1 : 0,
			'inap' => 1,
			'idxpasien' => $row->IDXPASIEN,
			// 'dokterId' => $row->DPJP,
			// 'daftar' => $gmDaftar,
			'daftar' => gmdate('c', strtotime($row->JAMREG)),
			'masuk' => gmdate('c', strtotime($row->TGL_MASUKRS_AWAL)),
			'keluar' => gmdate('c', strtotime($row->TGL_KELUARRS)),
			'patientId' => $row->PATIENT_ID,
			'patientName' => $row->PATIENT_NAME,
			'practitionerId' => $row->PRACTITIONER_ID,
			'practitionerName' => $row->PRACTITIONER_NAME,
			'performerId' => $row->PERFORMER_ID,
			'performerName' => $row->PERFORMER_NAME,
			'locationId' => $row->LOCATION_ID,
			'locationName' => $row->LOCATION_NAME,
			'icd10Code' => $icd10code,
			'icd10Display' => $icd10display,
			'reason' => $row->ICD_MASUK_1 . ($row->ICD_MASUK_2 != '' ? ', ' . $row->ICD_MASUK_2 : ''),
			'patientInstruction' => 'Pasien mendapatkan perawatan rawat inap', // PLANCARE
			'prognosis' => '',
			'encounterId' => $row->ENCOUNTER_ID,
			'encounterIdRajal' => $row->ENCOUNTER_ID_RAJAL,
			// 'mulai' => $gmKeluar,
			// 'selesai' => gmdate('c', strtotime('+15 minutes', $stt2)) // default sementara waktu akhir

		];
	}

	#endregion

	#region POST/PUT

	public function postEncounter($idx = '', $data = [], $cek = 0)
	{
		if ($idx == '') $idx = $this->request->getGet('idx');
		if (empty($data)) $data = $this->getRajal($idx);
		$result = $message = '';
		if ($cek == 1 || $this->request->getGet('cek') == 1) {
			$arr = ['data' => $data, 'request' => json_decode($this->lsatusehat->encounter($data, true), true)];
			echo '<pre>' . json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
		} else {

			if ($data['patientId'] == '') {
				$patient = $this->updatePatient($data['idxpasien']);
				$result = $patient['RESULT'];
				if ($patient['PATIENT_ID'] != '') {
					$data['patientId'] = $patient['PATIENT_ID'];
					$data['patientName'] = $patient['PATIENT_NAME'];
				} else {
					$message .= 'Patient Fail, ';
				}
			}

			if ($data['practitionerId'] == '' && $data['dokterId'] != '') { // && $next
				$practitioner = $this->updatePractitioner($data['dokterId']);
				$result = $practitioner['RESULT'];
				if ($practitioner['PRACTITIONER_ID'] != '') {
					$data['practitionerId'] = $practitioner['PRACTITIONER_ID'];
					$data['practitionerName'] = $practitioner['PRACTITIONER_NAME'];
				} else {
					$message .= 'Practitioner Fail, ';
				}
			}

			if ($data['patientId'] != '' && $data['practitionerId'] != '') {
				$result = $this->lsatusehat->encounter($data);
				$arrResult = json_decode($result, true);
				// $arrResource = [];
				if (isset($arrResult['http_code'])) {
					if ($arrResult['http_code'] == 200) {
						$entry = $arrResult['result']['entry'];
						foreach ($entry as $rEntry) {
							$_resourceType = $rEntry['response']['resourceType'];
							$_resourceID = $rEntry['response']['resourceID'];
							if ($_resourceType == 'Encounter') {
								$data['encounterId'] = $_resourceID;
								$data['stEncounter'] = 1;
							} elseif ($_resourceType == 'Observation') {
								$data['stObservation'] = 1;
								// } elseif ($_resourceType == 'Condition') {
								// 	$arrResource['ST_CONDITION'] = 1;
								// } elseif ($_resourceType == 'Procedure') {
								// 	$arrResource['ST_PROCEDURE'] = 1;
							} elseif ($_resourceType == 'AllergyIntolerance') {
								$data['stAllergy'] = 1;
							}
						}
					}
				}
				// $data['resource'] = implode('#', $arrResource);
				$data['response'] = '';
				$data['stFail'] = 0;
			} else {
				$data['response'] = $result;
				$data['stEncounter'] = 0;
				$data['stFail'] = 1;
				$message .= 'Encounter Fail, ';
			}

			$data['message'] = $message;
			$this->save($data);
			echo $result;
		}
	}

	public function postMedication($idx = '', $data = [], $inap = 0, $cek = 0)
	{
		$idx = $this->request->getGet('idx');
		$inap = ($inap == 1 || $this->request->getGet('inap') == 1) ? 1 : 0;
		$cek = ($cek == 1 || $this->request->getGet('cek') == 1) ? 1 : 0;
		if (empty($data)) $data = $inap == 1 ? $this->getRanap($idx) : $this->getRajal($idx);

		$data['medication'] = $this->getMedication($idx, $inap);
		$result = '';
		if ($cek == 1) {
			// ------------ CEK ALL OBAT
			$sqlRanap = $inap == 1 ? " AND a.JENIS_RAWAT=4" : " AND a.JENIS_RAWAT!=4"; // igd = 2, rajal = 3, ranap = 4

			$sql = "SELECT a.ID, a.KODE_OBAT, a.NAMA_OBAT, a.JUMLAH, a.TGL_RESEP, a.NORESEP, a.JENIS_RAWAT, b.KFA3_CODE, b.KFA3_NAME
                FROM t_terapi_obat a 
                LEFT JOIN m_obat_kfa b ON a.KODE_OBAT = b.KODE_OBAT
                WHERE a.IDXDAFTAR = " . $idx . " AND a.STATUSID!=0 " . $sqlRanap . " GROUP BY a.KODE_OBAT";
			$cek = $this->db->query($sql)->getResultArray();

			// -------------
			$arr = ['data' => $data, 'request' => json_decode($this->lsatusehat->medication($data, true), true), 'cek' => $cek];
			echo '<pre>' . json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
		} else {
			$result = $this->lsatusehat->medication($data);
			$arrResult = json_decode($result, true);
			$update = [];
			if (isset($arrResult['http_code']) && $arrResult['http_code'] == 200) {
				$update['ST_MEDICATION'] = 1;
			} else {
				$update['RESPONSE'] = $result;
			}
			if (!empty($update)) {
				$table = $inap == 1 ? 't_satusehat_ranap' : 't_satusehat';
				$this->db->table($table)->where('IDXDAFTAR', $idx)->update($update);
			}
		}
		echo $result;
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

	public function postDiagnosis($idx = '', $data = [], $inap = 0, $cek = 0)
	{
		if ($idx == '') $idx = $this->request->getGet('idx');
		$inap = ($inap == 1 || $this->request->getGet('inap') == 1) ? 1 : 0;
		if (empty($data)) $data = $inap == 1 ? $this->getRanap($idx) : $this->getRajal($idx);

		// $data['prognosis'] = 'baik'; //default
		$result = '';
		$sql = "SELECT DIAGNOSIS, PROSEDUR FROM t_koding WHERE IDXDAFTAR=" . $idx . " AND JENIS_RAWAT=" . ($inap == 1 ? '1' : '2');
		$row = $this->db->query($sql)->getRow();

		if (!empty($row)) {
			$diagnosis = [];
			$expDiag = explode('#', $row->DIAGNOSIS);
			if (!empty(array_filter($expDiag))) {
				foreach ($expDiag as $val) {
					$icd10 = $this->mklaim->getIDRG($val, 'ICD10');
					$diagnosis[] = ['code' => $icd10->CODE, 'display' => $icd10->DESCRIPTION];
				}
			}
			$data['diagnosis'] = $diagnosis;

			$procedure = [];
			if (!empty($row) && $row->PROSEDUR != '') {
				$expProc = explode('#', $row->PROSEDUR);
				if (!empty(array_filter($expProc))) {
					foreach ($expProc as $val) {
						$icd9 = $this->mklaim->getIDRG($val, 'ICD9');
						$procedure[] = ['code' => $icd9->CODE, 'display' => $icd9->DESCRIPTION];
					}
				}
			}
			$data['procedure'] = $procedure;

			if ($cek == 1 || $this->request->getGet('cek') == 1) {
				$arr = ['data' => $data, 'request' => json_decode($this->lsatusehat->diagnosis($data, true), true)];
				echo '<pre>' . json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
			} else {
				$result = $this->lsatusehat->diagnosis($data);
				$arrResult = json_decode($result, true);

				if (isset($arrResult['http_code'])) {
					if ($arrResult['http_code'] == 200) {
						$entry = $arrResult['result']['entry'];
						foreach ($entry as $rEntry) {
							$_resourceType = $rEntry['response']['resourceType'];
							if ($_resourceType == 'Condition') {
								$update['ST_CONDITION'] = 1;
							} elseif ($_resourceType == 'Procedure') {
								$update['ST_PROCEDURE'] = 1;
							} elseif ($_resourceType == 'ClinicalImpression') {
								$update['ST_IMPRESSION'] = 1;
							}
						}
					} else {
						$update['RESPONSE'] = $result;
					}
				}
				if (!empty($update)) {
					$table = $inap == 1 ? 't_satusehat_ranap' : 't_satusehat';
					$this->db->table($table)->where('IDXDAFTAR', $idx)->update($update);
				}
			}
		} else {
			$result = json_encode(['empty']);
		}
		echo $result;
	}

	public function putEncounter($idx = '', $data = [], $cek = 0)
	{
		if ($idx == '') $idx = $this->request->getGet('idx');
		if (empty($data)) $data = $this->getRajal($idx);

		$tmpCondition = [];
		if ($data['encounterId'] != '') {
			$condition = $this->lsatusehat->request("Condition?encounter=" . $data['encounterId']);
			$arrCondition = json_decode($condition)->result->entry;
			foreach ($arrCondition as $row) {
				$tmpCondition[] = [
					'id' => $row->resource->id,
					'display' => $row->resource->code->coding[0]->code . ' - ' . $row->resource->code->coding[0]->display
				];
			}
		}
		$data['condition'] = $tmpCondition;

		$result = '';
		if ($cek == 1 || $this->request->getGet('cek') == 1) {
			$arr = ['data' => $data, 'request' => json_decode($this->lsatusehat->putEncounter($data, true), true)];
			echo '<pre>' . json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
		} else {
			$result = $this->lsatusehat->putEncounter($data);
			$arrResult = json_decode($result, true);

			if (isset($arrResult['http_code'])) {
				if ($arrResult['http_code'] == 200) {
					$update['ST_FINISH'] = 1;
					$update['FINISH_DATE'] = date('Y-m-d H:i:s');
				} else {
					$update['RESPONSE'] = $result;
				}
			}
			if (!empty($update)) {
				$this->db->table('t_satusehat')->where('IDXDAFTAR', $idx)->update($update);
			}
		}
		echo $result;
	}

	public function postLaboratorium($idx = '', $data = [], $inap = 0, $cek = 0)
	{
		$idx = $this->request->getGet('idx');
		$inap = ($inap == 1 || $this->request->getGet('inap') == 1) ? 1 : 0;
		$cek = ($cek == 1 || $this->request->getGet('cek') == 1) ? 1 : 0;
		if (empty($data)) $data = $inap == 1 ? $this->getRanap($idx) : $this->getRajal($idx);
		$data['laborat'] = $this->getLaborat($idx, $inap);
		$result = '';
		if ($cek == 1) {
			$arr = ['data' => $data, 'request' => json_decode($this->lsatusehat->laboratorium($data, true), true)];
			echo '<pre>' . json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
		} else {
			$result = $this->lsatusehat->laboratorium($data);
			$arrResult = json_decode($result, true);
			$update = [];
			if (isset($arrResult['http_code']) && $arrResult['http_code'] == 200) {
				$update['ST_LABORATORIUM'] = 1;
			} else {
				$update['RESPONSE'] = $result;
			}
			if (!empty($update)) {
				$table = $inap == 1 ? 't_satusehat_ranap' : 't_satusehat';
				$this->db->table($table)->where('IDXDAFTAR', $idx)->update($update);
			}
		}
		echo $result;
	}

	public function postDietGizi()
	{
		$idx = $this->request->getGet('idx');
		$data = $this->getRajal($idx);
		$sql = "SELECT TERAPI_DIET_1, TERAPI_DIET_2, TERAPI_DIET_3, TERAPI_DIET_4 FROM t_asuhan_gizi WHERE IDXDAFTAR=" . $idx;
		$row = $this->db->query($sql)->getRow();
		$diet = '';
		if (!empty($row)) {
			$diet .= ($row->TERAPI_DIET_1 != '') ? 'Kalori : ' . $row->TERAPI_DIET_1 . ' kkal/hari , ' : '';
			$TD2 = @explode('#', $row->TERAPI_DIET_2)[0];
			$diet .= ($TD2 != '') ? 'Karbohidrat : ' . $TD2 . ' % , ' : '';
			$TD3 = @explode('#', $row->TERAPI_DIET_3)[0];
			$diet .= ($TD2 != '') ? 'Protein : ' . $TD3 . ' % , ' : '';
			$TD4 = @explode('#', $row->TERAPI_DIET_2)[0];
			$diet .= ($TD2 != '') ? 'Lemak : ' . $TD4 . ' %' : '';
		}
		$data['diet'] = $diet;

		if ($this->request->getGet('cek') == 1) {
			$arr = ['data' => $data, 'request' => json_decode($this->lsatusehat->dietGizi($data, true), true)];
			echo '<pre>' . json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
		} else {
			return $this->lsatusehat->dietGizi($data);
			// $arrResult = json_decode($result, true);
			// echo '<pre>' . json_encode($arrResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
		}
	}

	public function postImunisasi()
	{
		$idx = $this->request->getGet('idx');
		$data = $this->getRajal($idx);

		if ($this->request->getGet('cek') == 1) {
			$arr = ['data' => $data, 'request' => json_decode($this->lsatusehat->imunisasi($data, true), true)];
			echo '<pre>' . json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
		} else {
			return $this->lsatusehat->imunisasi($data);
			// $arrResult = json_decode($result, true);
			// echo '<pre>' . json_encode($arrResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
		}
	}

	public function postCoditionStable($idx = '', $data = [], $cek = 0)
	{
		if ($idx == '') $idx = $this->request->getGet('idx');
		if (empty($data)) $data = $this->getRajal($idx);

		$result = '';
		if ($cek == 1 || $this->request->getGet('cek') == 1) {
			$arr = ['data' => $data, 'request' => json_decode($this->lsatusehat->conditionStable($data, true), true)];
			echo '<pre>' . json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
		} else {
			$result = $this->lsatusehat->conditionStable($data);
		}
		echo $result;
	}

	public function postRadiologi()
	{
		$idx = $this->request->getGet('idx');
		$data = $this->getRajal($idx);
		$data['radiologi'] = $this->getRadiologi($idx);

		if ($this->request->getGet('cek') == 1) {
			$arr = ['data' => $data, 'request' => json_decode($this->lsatusehat->radiologi($data, true), true)];
			echo '<pre>' . json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
		} else {
			return $this->lsatusehat->radiologi($data);
		}
	}

	public function postRawatInap()
	{
		$idx = $this->request->getGet('idx');
		$data = $this->getRanap($idx);
		$result = $message = '';

		if ($this->request->getGet('cek') == 1) {
			$arr = ['data' => $data, 'request' => json_decode($this->lsatusehat->rawatInap($data, true), true)];
			echo '<pre>' . json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
		} else {
			$result = $this->lsatusehat->rawatInap($data);
			$arrResult = json_decode($result, true);
			if (isset($arrResult['http_code'])) {
				if ($arrResult['http_code'] == 200) {
					$entry = $arrResult['result']['entry'];
					foreach ($entry as $rEntry) {
						$_resourceType = $rEntry['response']['resourceType'];
						$_resourceID = $rEntry['response']['resourceID'];
						if ($_resourceType == 'Encounter') {
							$data['encounterId'] = $_resourceID;
							$data['stEncounter'] = 1;
							// } elseif ($_resourceType == 'Observation') {
							// 	$data['stObservation'] = 1;
							// } elseif ($_resourceType == 'Condition') {
							// 	$arrResource['ST_CONDITION'] = 1;
							// } elseif ($_resourceType == 'Procedure') {
							// 	$arrResource['ST_PROCEDURE'] = 1;
						}
					}
				}

				$data['response'] = '';
				$data['stFail'] = 0;
			} else {
				$data['response'] = $result;
				$data['stEncounter'] = 0;
				$data['stFail'] = 1;
				$message .= 'Encounter Fail, ';
			}

			$data['message'] = $message;
			$this->saveRanap($data);
			echo $result;
		}
	}

	public function send()
	{
		$start = $this->request->getGet('start');
		$end = $this->request->getGet('end');
		$idx = $this->request->getGet('idx');
		$cek = $this->request->getGet('cek');
		$resend = $this->request->getGet('resend');
		$limit = $this->request->getGet('limit');
		// $finish = $this->request->getGet('finish');

		if ($start == '' && $idx == '') return false;
		$sqlWhere = '';
		if ($start != '') {
			if (empty($end)) $end = $start;
			$sqlWhere .= "AND (pd.TGLREG BETWEEN '" . $start . " 00:00:00' AND '" . $end . " 23:59:59') ";
		}
		if ($idx != '') $sqlWhere .= "AND pd.IDXDAFTAR=" . $idx . " ";
		// if ($finish == 0) {
		// 	$sqlWhere .= "AND ss.ST_FINISH IS NULL AND pas.PATIENT_ID != '' ";
		// } else {
		if ($resend != 1) $sqlWhere .= "AND ss.ST_ENCOUNTER IS NULL ";
		// }
		if ($limit != '') {
			$sqlLimit = " LIMIT " . $limit;
		} else {
			$sqlLimit = " LIMIT 10";
		}

		$sql = "SELECT pd.JAMREG, pd.IDXDAFTAR, pd.NOMR, pas.NAMA, pas.PATIENT_ID, po.LOCATION_NAME, ko.DIAGNOSIS,
				ss.ENCOUNTER_ID, ss.ST_ENCOUNTER, ss.ST_CONDITION, ss.ST_MEDICATION, ss.ST_LABORATORIUM, ss.ST_RADIOLOGI, ss.ST_FINISH, ss.ST_FAIL, ss.MESSAGE
			FROM t_pendaftaran pd 
			LEFT JOIN m_pasien pas ON pd.IDXPASIEN=pas.ID
			LEFT JOIN m_poly po ON pd.KDPOLY=po.ID
			LEFT JOIN t_satusehat ss ON pd.IDXDAFTAR=ss.IDXDAFTAR
			LEFT JOIN t_koding ko ON pd.IDXDAFTAR=ko.IDXDAFTAR
			WHERE pd.BATAL = 0 AND po.LOCATION_ID != '' " . $sqlWhere .
			"ORDER BY pd.IDXDAFTAR" . $sqlLimit; // AND ko.DIAGNOSIS != '' 
		$result = $this->db->query($sql)->getResult();
		echo '<html><head><style>body { font-family:sans-serif; } ' .
			'table, th, td { border: 1px solid black; border-collapse: collapse; font-size:0.8rem; }</style></head>' .
			'<body><table cellpadding="5">';
		$no = 1;

		if (count($result) > 0) {

			ini_set('zlib.output_compression', '0');
			ini_set('implicit_flush', '1');

			while (ob_get_level() > 0) {
				ob_end_flush();
			}

			ob_start();

			foreach ($result as $row) {
				echo '<tr><td>' . $no . '</td><td>' . $row->JAMREG . '</td><td>' . $row->IDXDAFTAR . '</td><td>' . $row->NOMR . '</td><td>' . $row->NAMA . '</td><td>' . $row->LOCATION_NAME . '</td></tr>';
				echo '<tr><td colspan="6">';

				$time1 = NOW();
				$idx = $row->IDXDAFTAR;
				$dt = $this->getRajal($idx);
				$encounterId = $row->ENCOUNTER_ID;

				if ($row->ST_FAIL == 1 && $resend != 1) { // sudah send tapi error
					echo '<h3>' . $row->MESSAGE . '</h3>';
				} else {
					if (empty($encounterId)) {
						$this->postEncounter($idx, $dt, $cek);
						ob_flush();
						flush();
						sleep(1);
						// reload Patient Practitioner
						$sql = "SELECT pas.PATIENT_ID, pas.PATIENT_NAME, dok.PRACTITIONER_ID, dok.PRACTITIONER_NAME FROM t_pendaftaran pd 
						LEFT JOIN t_diagnosadanterapi dt ON pd.IDXDAFTAR=dt.IDXDAFTAR
						LEFT JOIN m_pasien pas ON pd.IDXPASIEN=pas.ID 
						LEFT JOIN employees dok ON dt.DPJP=dok.ID
						WHERE pd.IDXDAFTAR=" . $idx . " LIMIT 1";
						$rowP = $this->db->query($sql)->getRow();
						$dt['patientId'] = $rowP->PATIENT_ID;
						$dt['patientName'] = $rowP->PATIENT_NAME;
						$dt['practitionerId'] = $rowP->PRACTITIONER_ID;
						$dt['practitionerName'] = $rowP->PRACTITIONER_NAME;
						$ss = $this->getSatuSehat($idx, 0);
						if (!empty($ss)) {
							$encounterId = $ss->ENCOUNTER_ID;
							$dt['encounterId'] = $encounterId;
						}
					}

					if (!empty($encounterId) || $cek == 1) {
						echo '<br>';
						// $prognosis = false;
						if ($row->ST_CONDITION != 1) {
							if ($row->DIAGNOSIS != '') {
								echo '--- <b>Post Diagnosis :</b><br>';
								$this->postDiagnosis($idx, $dt, 0, $cek);
								ob_flush();
								flush();
							}
							// else {
							// 	if ($dt['prognosis'] == 'Baik' || $dt['prognosis'] == 'Cenderung Baik') {
							// 		echo '--- <b>Post Codition Stable</b><br>';
							// 		$this->postCoditionStable($idx, $dt, $cek);
							// 		ob_flush();
							// 		flush();
							// 		$prognosis = true;
							// 	}
							// }
						}

						if ($row->ST_FINISH != 1 && ($row->DIAGNOSIS != '')) { // || $prognosis == true)) {
							echo '<br>--- <b>Put Encounter (Finish)</b><br>';
							$this->putEncounter($idx, $dt, $cek);
							ob_flush();
							flush();
						}
					} else {
						echo '<h3>Encounter ID Empty.. Fail !!</h3>';
					}
				}

				$time2 = NOW();
				echo '<br>--- <b>Time : ' . date('d-m-Y H:i:s', $time1) . ' - ' . date('d-m-Y H:i:s', $time2) . ' = ' . ($time2 - $time1) . 's</b></td></tr>';
				$no++;
			}
			ob_end_flush();
		} else {
			echo '<tr><td>Data Empty</td></tr>';
		}
		echo '</table></body></html>';
	}

	#endregion

	#region SAVE/UPDATE

	function save($data)
	{
		extract($data);
		$insert = [
			'IDXDAFTAR' => $idxdaftar,
			'TGLREG' => $tglreg,
			'NORAWAT' => $norawat,
			'IDXPASIEN' => $idxpasien,
			'NOMR' => $nomr
		];
		$update = [
			'ENCOUNTER_ID' => $encounterId,
			'RESPONSE' => $response,
			// 'RESOURCE' => $resource,
			'MESSAGE' => @$message,
			'ST_ENCOUNTER' => @$stEncounter,
			'ST_OBSERVATION' => @$stObservation,
			'ST_ALLERGY' => @$stAllergy,
			'ST_FAIL' => @$stFail,
		];

		$table = $this->db->table('t_satusehat');
		$builder = $table->where('IDXDAFTAR', $idxdaftar);
		if (empty($builder->get()->getResult())) {
			$table->insert(array_merge($insert, $update));
		} else {
			$table->where('IDXDAFTAR', $idxdaftar)->update($update);
		}
	}

	function saveRanap($data)
	{
		extract($data);
		$insert = [
			'IDXDAFTAR' => $idxdaftar,
			'TGLREG' => $tglreg,
			'NORAWAT' => $norawat,
			'IDXPASIEN' => $idxpasien,
			'NOMR' => $nomr,
			'TGL_MASUK' => $tgl_masuk
		];
		$update = [
			'ENCOUNTER_ID' => $encounterId,
			'RESPONSE' => $response,
			'MESSAGE' => @$message,
			'ST_ENCOUNTER' => @$stEncounter,
			// 'ST_OBSERVATION' => @$stObservation,
			'ST_FAIL' => @$stFail,
			'TGL_KELUAR' => $tgl_keluar
		];

		$table = $this->db->table('t_satusehat_ranap');
		$builder = $table->where('IDXDAFTAR', $idxdaftar);
		if (empty($builder->get()->getResult())) {
			$table->insert(array_merge($insert, $update));
		} else {
			$table->where('IDXDAFTAR', $idxdaftar)->update($update);
		}
	}

	function getSatuSehat($idxdaftar, $inap = 0)
	{
		if ($inap == 1) {
			$sql = "SELECT * FROM t_satusehat_ranap WHERE IDXDAFTAR=" . $idxdaftar;
		} else {
			$sql = "SELECT * FROM t_satusehat WHERE IDXDAFTAR=" . $idxdaftar;
		}
		return $this->db->query($sql)->getRow();
	}

	public function getPatient($id, $json = '')
	{
		$sql = "SELECT NAMA, TGLLAHIR, JENISKELAMIN, NOKTP FROM m_pasien WHERE ID=" . $id;
		$row = $this->db->query($sql)->getRow();
		$gender = ($row->JENISKELAMIN == 'P' ? 'female' : 'male');
		$birthdate = date('Y-m-d', strtotime($row->TGLLAHIR));
		$nik = $row->NOKTP;
		$patient_id = $patient_name = $result = '';
		$url = "/Patient?name=" . urlencode($row->NAMA) . "&birthdate=" . $birthdate . "&gender=" . $gender;
		$result = $this->lsatusehat->request($url);
		$arr = json_decode($result, true);
		if (@$arr['result']['total'] > 0) {
			$patient_id = @$arr['result']['entry'][0]['resource']['id'];
			$patient_name = @$arr['result']['entry'][0]['resource']['name'][0]['text'];
		} elseif ($nik != '') {
			$url = "/Patient?identifier=https://fhir.kemkes.go.id/id/nik|" . $nik;
			$result = $this->lsatusehat->request($url);
			$arr = json_decode($result, true);
			$patient_id = @$arr['result']['entry'][0]['resource']['id'];
			$patient_name = $row->NAMA; // resource-name-text = hidden *
		}
		if ($json == 'JSON') {
			if ($patient_id == '') {
				$arr['data'] = (array)$row;
				$arr['url'] = $url;
			}
			$this->viewJSON($arr);
		} else {
			return ['PATIENT_ID' => $patient_id, 'PATIENT_NAME' => $patient_name, 'RESULT' => $result];
		}
	}

	public function updatePatient($id)
	{
		// $idxpasien = $this->request->getGet('id');
		if ($id == '') return false;
		$result = $this->getPatient($id);
		if ($result['PATIENT_ID'] != '') {
			$this->db->table('m_pasien')->where('ID', $id)->update(['PATIENT_ID' => $result['PATIENT_ID'], 'PATIENT_NAME' => $result['PATIENT_NAME']]);
		}
		// echo json_encode([$patient_id, $patient_name]);
		return $result;
	}

	public function getRiwayat($id)
	{
		$patientId = $this->db->query("SELECT PATIENT_ID FROM m_pasien WHERE ID=" . $id)->getRow()->PATIENT_ID;
		$url = "/Encounter?subject=" . $patientId;
		$result = $this->lsatusehat->request($url);
		$arr = json_decode($result, true);
		$this->viewJSON($arr);
	}

	public function getPractitioner($id, $json = '')
	{
		$sql = "SELECT CONCAT(FIRSTNAME, ' ', LASTNAME) AS NAMA, BIRTH_DATE, GENDER, NIK_ASLI FROM `employees` WHERE ID=" . $id;
		$row = $this->db->query($sql)->getRow();
		$gender = ($row->GENDER == 'P' ? 'female' : 'male');
		$birthdate = date('Y-m-d', strtotime($row->BIRTH_DATE));
		$nik = $row->NIK_ASLI;
		$practitioner_id = $practitioner_name = $result = '';
		$url = "/Practitioner?name=" . urlencode($row->NAMA) . "&birthdate=" . $birthdate . "&gender=" . $gender;
		$result = $this->lsatusehat->request($url);
		$arr = json_decode($result, true);
		if (@$arr['result']['total'] > 0) {
			$practitioner_id = @$arr['result']['entry'][0]['resource']['id'];
			$practitioner_name = @$arr['result']['entry'][0]['resource']['name'][0]['text'];
		} elseif ($nik != '') {
			$url = "/Practitioner?identifier=https://fhir.kemkes.go.id/id/nik|" . $nik;
			$result = $this->lsatusehat->request($url);
			$arr = json_decode($result, true);
			$practitioner_id = @$arr['result']['entry'][0]['resource']['id'];
			$practitioner_name = $row->NAMA; // resource-name-text = hidden * --> @$arr['result']['entry'][0]['resource']['name'][0]['text'];
		}
		if ($json == 'JSON') {
			if ($practitioner_id == '') {
				$arr['data'] = (array)$row;
				$arr['url'] = $url;
			}
			$this->viewJSON($arr);
		} else {
			return ['PRACTITIONER_ID' => $practitioner_id, 'PRACTITIONER_NAME' => $practitioner_name, 'RESULT' => $result];
		}
	}

	public function updatePractitioner($id)
	{
		// $id = $this->request->getGet('id');
		if ($id == '') return false;
		$result = $this->getPractitioner($id);
		if ($result['PRACTITIONER_ID'] != '') {
			$this->db->table('employees')->where('ID', $id)->update(['PRACTITIONER_ID' => $result['PRACTITIONER_ID'], 'PRACTITIONER_NAME' => $result['PRACTITIONER_NAME']]);
		}
		return $result;
	}

	#endregion

	#region VIEW

	public function viewEncounter()
	{
		$idx = $this->request->getGet('idx');
		$inap = $this->request->getGet('inap');
		$inap = $inap == '' ? 0 : $inap;
		$row = $this->getSatuSehat($idx, $inap);
		$encounter_id = $row->ENCOUNTER_ID;
		$result = $this->lsatusehat->request("Encounter/" . $encounter_id);
		$deResult = json_decode($result);
		if ($deResult->http_code != 200) {
			echo $result;
			return false;
		}
		$encounter = json_decode($this->lsatusehat->request("Encounter/" . $encounter_id))->result;

		$data = [
			'idxdaftar' => $idx,
			'encounter_id' => $encounter_id,
			'encounter' => $encounter,
			'observation' => [],
			'medication' => [],
			'condition' => [],
			'procedure' => [],
			// 'request' => json_decode($this->lsatusehat->request("ServiceRequest?encounter=" . $encounter_id))->result->entry,
			'allergy' => [],
			'composition' => [],
			'impression' => [],
			'immunization' => []
		];

		if ($row->ST_OBSERVATION == 1 || $row->ST_LABORATORIUM == 1)
			$data['observation'] = json_decode($this->lsatusehat->request("Observation?encounter=" . $encounter_id))->result->entry;
		if ($row->ST_MEDICATION == 1)
			$data['medication'] = json_decode($this->lsatusehat->request("MedicationRequest?encounter=" . $encounter_id))->result->entry;
		if ($row->ST_CONDITION == 1)
			$data['condition'] = json_decode($this->lsatusehat->request("Condition?encounter=" . $encounter_id))->result->entry;
		if ($row->ST_PROCEDURE == 1)
			$data['procedure'] = json_decode($this->lsatusehat->request("Procedure?encounter=" . $encounter_id))->result->entry;
		if ($row->ST_RADIOLOGI == 1)
			$data['service_request'] = json_decode($this->lsatusehat->request("ServiceRequest?encounter=" . $encounter_id))->result->entry;

		if ($inap != 1) {
			if ($row->ST_ALLERGY == 1 || $row->ST_IMMUNIZATION == 1) {
				$patient_id = @explode('/', $encounter->subject->reference)[1];
				if ($row->ST_ALLERGY == 1)
					$data['allergy'] = json_decode($this->lsatusehat->request("AllergyIntolerance?patient=" . $patient_id))->result->entry;
				if ($row->ST_IMMUNIZATION == 1)
					$data['immunization'] = json_decode($this->lsatusehat->request("Immunization?patient=" . $patient_id))->result->entry;
			}
			if ($row->ST_COMPOSITION == 1)
				$data['composition'] = json_decode($this->lsatusehat->request("Composition?encounter=" . $encounter_id))->result->entry;
			if ($row->ST_IMPRESSION == 1)
				$data['impression'] = json_decode($this->lsatusehat->request("ClinicalImpression?encounter=" . $encounter_id))->result->entry;
		}

		// echo header('Content-Type: application/json');
		// echo json_encode($data, JSON_PRETTY_PRINT);
		return view($this->vfolder . 'encounter_view', $data);
	}

	function viewJSON($data)
	{
		echo '<pre>' . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
	}

	public function viewCek()
	{
		$idx = $this->request->getGet('idx');
		$req = $this->request->getGet('req');
		$row = $this->getSatuSehat($idx);
		$encounter_id = $row->ENCOUNTER_ID;

		$arr = json_decode($this->lsatusehat->request("/" . $req . "?encounter=" . $encounter_id));
		$this->viewJSON($arr);
	}

	public function formAsesmenRajal()
	{
		$url = '';
		$this->mapp = new Mapp;
		$idx = $this->request->getGet('idx');
		$sql = "SELECT dt.IDXPASIEN, dt.KDPOLY, dd.KASUS_BL FROM t_diagnosadanterapi dt 
				LEFT JOIN t_detail_diagnosadanterapi dd ON dt.IDXTERAPI = dd.IDXTERAPI WHERE dt.IDXDAFTAR=" . $idx;
		$row = $this->db->query($sql)->getRow();
		if (!empty($row)) {
			$kasus_bl = $row->KASUS_BL == 1 ? 1 : 0;
			$igdrajal = $row->KDPOLY == 14 ? 'igd/asmedis_gd' : 'rawatjalan/asmedis_rajal'; // IGD
			$url = base_url($igdrajal . '?idx=' . $idx . '&idp=' . $row->IDXPASIEN . '&baru=' . $kasus_bl);
		}
		echo json_encode(['url' => $url]);
	}

	#endregion

	#region DEV
	public function newLocation()
	{
		// $data = ['kode' => 'IFAR', 'nama' => 'Instalasi Farmasi', 'deskripsi' => 'Instalasi Farmasi RS Bedah Hasta Husada'];
		// $data = ['kode' => 'IGD', 'nama' => 'Instalasi Gawat Darurat', 'deskripsi' => 'Instalasi Gawat Darurat RS Bedah Hasta Husada'];
		// $data = ['kode' => 'IRIN', 'nama' => 'Instalasi Rawat Inap', 'deskripsi' => 'Instalasi Rawat Inap RS Bedah Hasta Husada'];
		// echo $this->lsatusehat->newLocation($data);
	}

	public function newRuang()
	{
		// $data = ['kode' => 'RGAR3A', 'nama' => 'Ruang Garuda 3 Anak', 'deskripsi' => 'Ruang Garuda 3 Anak','kelas_code'=> '3','kelas_nama' => 'Kelas 3'];
		// echo $this->lsatusehat->newRuang($data);
	}

	public function kfa_getdata() // API
	{
		$kode = $this->request->getPost('kode');
		$cari = $this->request->getPost('cari');
		$result = $this->lsatusehat->findKFA($kode, $cari);
		$arr = json_decode($result, true);
		$this->viewJSON($arr);
	}
	#endregion


}
