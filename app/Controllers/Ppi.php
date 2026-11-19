<?php
namespace App\Controllers;

class Ppi extends SimrsController
{
	protected $db;

	public function __construct()
	{
		$this->db = db_connect();
	}

    public function index()
	{
		return redirect()->to('/ppi/laphais_ruangan');
	}


	public function laphais_ruangan()
	{
		$menuid = 579;
        if (session()->get('logged_in')==FALSE && !session()->get('idp')) {
			return redirect()->to('login');
		}

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }

		$data['content_title']='Laporan HAIS Ruangan';
		$data['menunav'] =  $this->lapp->menu_navigation(578);
		$data['breadcrumb']= $this->lapp->breadcrumb($menuid);
		
        return view('ppi/lap_hais_view',$data);
	}

	public function get_data_laphais_ruangan(){
		$start = (int) $this->request->getPost('start');
		$length = (int) $this->request->getPost('length');
		$draw = (int) $this->request->getPost('draw');

		if ($length < 1) {
			$length = 10;
		}

		$totalBuilder = $this->getPpiBaseBuilder();
		$recordsTotal = $totalBuilder->countAllResults();

		$filteredBuilder = $this->getPpiBaseBuilder();
		$this->applyPpiFilters($filteredBuilder);
		$recordsFiltered = $filteredBuilder->countAllResults();

		$dataBuilder = $this->getPpiBaseBuilder();
		$this->applyPpiFilters($dataBuilder);
		$dataBuilder->orderBy('a.TANGGAL', 'DESC');
		$dataBuilder->orderBy('a.ID', 'DESC');
		$dataBuilder->limit($length, $start);
		$query = $dataBuilder->get();

		$data = [];
		$no = $start;
		foreach ($query->getResultArray() as $rowData) {
			$no++;
			$row = [];
			$row[] = $no;
			$row[] = dateformatindo($rowData['TANGGAL'], 92);
			$row[] = $rowData['NAMA_PASIEN'];
			$row[] = $rowData['NOMR'];
			$row[] = $rowData['ALAMAT'];
			$row[] = $this->getPpiLokasi($rowData['JENIS_RAWAT'], $rowData['IDRUANG'], $rowData['NOTT']);
			$row[] = $this->getJenisOperasiText($rowData['JENIS_OP']);
			$row[] = $this->getAntibiotikaText($rowData);
			$row[] = $this->normalizePpiValue($rowData['BAKTEREMIA']);
			$row[] = $this->normalizePpiValue($rowData['VAP']);
			$row[] = $this->normalizePpiValue($rowData['INFEKSI_KEMIH']);
			$row[] = $this->normalizePpiValue($rowData['INFEKSI_LUKA_OP']);
			$row[] = $this->normalizePpiValue($rowData['DEKUBITUS']);
			$row[] = $this->normalizePpiValue($rowData['PLENITIS']);
			$row[] = $this->simrs->get_nama_karyawan($rowData['PETUGAS_MEDIS'] ?: $rowData['CREATED_BY']);
			$data[] = $row;
		}

		$output = [
			'draw' => $draw,
			'recordsTotal' => $recordsTotal,
			'recordsFiltered' => $recordsFiltered,
			'data' => $data,
		];

		return $this->response->setJSON($output);
	}

    public function lap_jenis()
	{
		$menuid = 581;
        if (session()->get('logged_in')==FALSE && !session()->get('idp')) {
			return redirect()->to('login');
		}

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }

		$data['content_title']='Laporan HAIS Jenis';
		$data['menunav'] =  $this->lapp->menu_navigation(578);
		$data['breadcrumb']= $this->lapp->breadcrumb($menuid);
		
        return view('ppi/lap_jenis_view',$data);
	}

	public function get_data_laphais_jenis()
	{
		$start = (int) $this->request->getPost('start');
		$length = (int) $this->request->getPost('length');
		$draw = (int) $this->request->getPost('draw');

		if ($length < 1) {
			$length = 10;
		}

		$totalBuilder = $this->getPpiBaseBuilder();
		$recordsTotal = $totalBuilder->countAllResults();

		$filteredBuilder = $this->getPpiBaseBuilder();
		$this->applyPpiFilters($filteredBuilder);
		$this->applyPpiJenisFilter($filteredBuilder);
		$recordsFiltered = $filteredBuilder->countAllResults();

		$dataBuilder = $this->getPpiBaseBuilder();
		$this->applyPpiFilters($dataBuilder);
		$this->applyPpiJenisFilter($dataBuilder);
		$dataBuilder->orderBy('a.TANGGAL', 'DESC');
		$dataBuilder->orderBy('a.ID', 'DESC');
		$dataBuilder->limit($length, $start);
		$query = $dataBuilder->get();

		$data = [];
		$no = $start;
		foreach ($query->getResultArray() as $rowData) {
			$no++;
			$row = [];
			$row[] = $no;
			$row[] = dateformatindo($rowData['TANGGAL'], 92);
			$row[] = $rowData['NOMR'];
			$row[] = $rowData['NAMA_PASIEN'];
			$row[] = $this->getJenisRawatText($rowData['JENIS_RAWAT']);
			$row[] = $this->getPpiLokasi($rowData['JENIS_RAWAT'], $rowData['IDRUANG'], $rowData['NOTT']);
			$row[] = $this->getJenisHaisText($rowData, trim((string) $this->request->getPost('seljenis_hais')));
			$row[] = $this->getAntibiotikaText($rowData);
			$row[] = $this->simrs->get_nama_karyawan($rowData['PETUGAS_MEDIS'] ?: $rowData['CREATED_BY']);
			$data[] = $row;
		}

		$output = [
			'draw' => $draw,
			'recordsTotal' => $recordsTotal,
			'recordsFiltered' => $recordsFiltered,
			'data' => $data,
		];

		return $this->response->setJSON($output);
	}

	private function getPpiBaseBuilder()
	{
		return $this->db->table('t_ppi a')
			->select('a.*, b.NAMA as NAMA_PASIEN, b.NOMR, b.ALAMAT')
			->join('m_pasien b', 'a.IDXPASIEN=b.ID', 'left')
			->where('a.STATUSID', 1);
	}

	private function applyPpiFilters($builder)
	{
		$tgl1 = trim((string) $this->request->getPost('txttgl1'));
		$tgl2 = trim((string) $this->request->getPost('txttgl2'));
		$jenisRawat = trim((string) $this->request->getPost('seljenis_rawat'));
		$selRuang = trim((string) $this->request->getPost('selruang'));
		$search = trim((string) $this->request->getPost('txtsearch'));

		if ($tgl1 !== '') {
			$builder->where('a.TANGGAL >=', $this->normalizeDateStart($tgl1));
		}

		if ($tgl2 !== '') {
			$builder->where('a.TANGGAL <=', $this->normalizeDateEnd($tgl2));
		}

		if ($jenisRawat !== '') {
			$builder->where('a.JENIS_RAWAT', $jenisRawat);
		}

		if ($selRuang !== '') {
			$builder->where('a.IDRUANG', $selRuang);
		}

		// DataTable native search[value]
		$dtSearch = $this->request->getPost('search');
		$dtSearchVal = is_array($dtSearch) ? trim($dtSearch['value'] ?? '') : '';
		$keyword = $search !== '' ? $search : $dtSearchVal;

		if ($keyword !== '') {
			$builder->groupStart()
				->like('b.NAMA', $keyword)
				->orLike('b.NOMR', $keyword)
				->orLike('a.NOTT', $keyword)
				->orLike('a.NO_ABOKAT', $keyword)
				->orLike('a.DIAGNOSA_AKHIR', $keyword)
			->groupEnd();
		}
	}

	private function applyPpiJenisFilter($builder)
	{
		$jenisHais = trim((string) $this->request->getPost('seljenis_hais'));
		$fieldMap = [
			'bakteremia' => 'a.BAKTEREMIA',
			'vap' => 'a.VAP',
			'kemih' => 'a.INFEKSI_KEMIH',
			'luka_op' => 'a.INFEKSI_LUKA_OP',
			'dekubitus' => 'a.DEKUBITUS',
			'plenitis' => 'a.PLENITIS',
		];

		if ($jenisHais !== '' && isset($fieldMap[$jenisHais])) {
			$builder->where($fieldMap[$jenisHais].' !=', '');
		}
	}

	private function normalizeDateStart($dateValue)
	{
		$date = \DateTime::createFromFormat('d-m-Y', $dateValue);
		if (!$date) {
			return date('Y-m-d 00:00:00');
		}

		return $date->format('Y-m-d 00:00:00');
	}

	private function normalizeDateEnd($dateValue)
	{
		$date = \DateTime::createFromFormat('d-m-Y', $dateValue);
		if (!$date) {
			return date('Y-m-d 23:59:59');
		}

		return $date->format('Y-m-d 23:59:59');
	}

	private function getPpiLokasi($jenisRawat, $idRuang, $noTt)
	{
		$namaRuang = '';
		if ((string) $jenisRawat === '4') {
			$qRuang = $this->mapp->qkamarkelas($idRuang);
		} else {
			$qRuang = $this->mapp->qpoly($idRuang);
		}

		if ($qRuang && $qRuang->getNumRows() > 0) {
			$rRuang = $qRuang->getRowArray();
			$namaRuang = $rRuang['NAMA'];
		}

		if ((string) $jenisRawat === '4' && trim((string) $noTt) !== '') {
			return trim($namaRuang.' / '.$noTt);
		}

		return $namaRuang;
	}

	private function getJenisRawatText($jenisRawat)
	{
		$items = [
			'2' => 'IGD',
			'3' => 'Rawat Jalan',
			'4' => 'Rawat Inap',
		];

		return $items[(string) $jenisRawat] ?? '-';
	}

	private function getJenisOperasiText($jenisOperasi)
	{
		if (trim((string) $jenisOperasi) === '') {
			return '-';
		}

		$arrayItem = ['App' => '1', 'Hernia' => '2', 'CABG' => '3'];
		return extract_checkbox_val($jenisOperasi, $arrayItem);
	}

	private function getAntibiotikaText($rowData)
	{
		$text = [];
		$antibiotika = $this->normalizeAntibiotikaValue($rowData['ANTIBIOTIKA']);
		if ($antibiotika !== '') {
			$text[] = 'Antibiotika: '.$antibiotika;
		}
		if (trim((string) $rowData['PROFILAKSIS']) !== '') {
			$text[] = 'Profilaksis/Pengobatan: '.$rowData['PROFILAKSIS'];
		}
		if (trim((string) $rowData['JENIS_OBAT']) !== '') {
			$text[] = 'Jenis Obat: '.$rowData['JENIS_OBAT'];
		}

		return empty($text) ? '-' : implode('<br>', $text);
	}

	private function normalizeAntibiotikaValue($value)
	{
		$value = trim((string) $value);
		if ($value === '') {
			return '';
		}

		// Legacy format: 1|... (Tidak Ada) or 2|... (Ada + detail)
		if (preg_match('/^(1|2)\s*\|\s*(.*)$/', $value, $match)) {
			$kode = $match[1];
			$detail = trim($match[2]);
			if ($kode === '1') {
				return 'Tidak Ada';
			}
			return $detail !== '' ? $detail : '';
		}

		if ($value === '1') {
			return 'Tidak Ada';
		}

		if ($value === '2') {
			return 'Ada';
		}

		if (preg_match('/^ada\s*:\s*(.*)$/i', $value, $match)) {
			$detail = trim($match[1]);
			return $detail !== '' ? $detail : '';
		}

		if (preg_match('/^ada$/i', $value)) {
			return '';
		}

		return $value;
	}

	private function getJenisHaisText($rowData, $selectedJenis = '')
	{
		$map = [
			'bakteremia' => ['label' => 'Bakteremia/Sepsis', 'field' => 'BAKTEREMIA'],
			'vap' => ['label' => 'VAP', 'field' => 'VAP'],
			'kemih' => ['label' => 'Infeksi Saluran Kemih', 'field' => 'INFEKSI_KEMIH'],
			'luka_op' => ['label' => 'Infeksi Luka Operasi', 'field' => 'INFEKSI_LUKA_OP'],
			'dekubitus' => ['label' => 'Dekubitus', 'field' => 'DEKUBITUS'],
			'plenitis' => ['label' => 'Plenitis', 'field' => 'PLENITIS'],
		];

		if ($selectedJenis !== '' && isset($map[$selectedJenis])) {
			$fieldName = $map[$selectedJenis]['field'];
			$value = trim((string) $rowData[$fieldName]);
			return $map[$selectedJenis]['label'].': '.($value !== '' ? $value : '-');
		}

		$items = [];
		foreach ($map as $item) {
			$value = trim((string) $rowData[$item['field']]);
			if ($value !== '') {
				$items[] = $item['label'].': '.$value;
			}
		}

		return empty($items) ? '-' : implode('<br>', $items);
	}

	private function normalizePpiValue($value)
	{
		$value = trim((string) $value);
		return $value !== '' ? $value : '-';
	}


}
