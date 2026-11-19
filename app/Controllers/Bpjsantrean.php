<?php
/* controller for Gizi by irfani@gmail.com on 12 April 2023*/

namespace App\Controllers;

use App\Libraries\BpjsService;
use App\Libraries\Lantrian;
use App\Libraries\Lbridgeantrean;
use App\Libraries\Lsocket;
use App\Models\Mdt_antrian;

class Bpjsantrean extends SimrsController
{
    protected $db, $bridge, $vfolder, $dbantrean, $request, $mdt, $lib;
    public function __construct()
    {
        $this->db = db_connect();
        $this->vfolder = 'bpjsantrean/';
        $this->bridge = new Lbridgeantrean();
        $this->dbantrean = db_connect('dbantrian');
        $this->request = \Config\Services::request();
        $this->mdt = new Mdt_antrian();
        $this->lib = new Lantrian();
    }


    public function index()
    {
        return redirect()->to('/bpjsantrean/antreanpasien');
    }

    public function antreanpasien()
    {
        $menuid = 493;
        if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
            return redirect()->to('/login');
        }

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }

        $data['content_title'] = 'Antrean Pasien';
        $data['menunav'] =  $this->lapp->menu_navigation(492);
        $data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
        $data['main_content'] = '';
        $data['add_js'] = '';
        $data['add_js'] .= $this->lapp->js_post_validasi(base_url('bpjsantrean/antreanpasien_save'));
        return view($this->vfolder . 'antreanpasien_view', $data);
    }

    public function antreanpasien_save()
    {
        try {
            $fpost = $this->request->getPost();
            $rm = trim(@$fpost['norm']);
            $kartu = trim(@$fpost['kartu']);
            $nik = trim(@$fpost['nik']);
            $namapasien = trim(@$fpost['nama']);
            $hp = trim(@$fpost['hp']);
            $poli = trim(@$fpost['poli']);
            $dpjp = trim(@$fpost['dpjp']);
            $jadwal = trim(@$fpost['jadwal']);
            $idjadwal = trim(@$fpost['idjadwal']);
            $tanggal = trim(@$fpost['tglperiksa']);
            $jnskunjungan = trim(@$fpost['jnskunjungan']);
            $referensi = trim(@$fpost['referensi']);
            $idpasien = trim(@$fpost['idpasien'] ?? '');
            $pasienbaru = trim(@$fpost['pasienbaru'] ?? 0);
            if ($this->request->getPost('save')) {
                $insert = $this->lib->antreanreservasi_insert(
                    $tanggal,
                    '',
                    $kartu,
                    $hp,
                    $rm,
                    $jnskunjungan,
                    $referensi,
                    'take',
                    datenow(),
                    2,
                    0,
                    '',
                    $poli,
                    $dpjp,
                    2,
                    $idjadwal,
                    $idpasien,
                    'JKN',
                    $jadwal,
                    $pasienbaru,
                    $nik,
                    $namapasien
                );
                if (!$insert['status']) {
                    throw new \Exception($insert['message']);
                }
            }
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }
    }

    public function monitoringantrean()
    {
        $menuid = 494;
        if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
            return redirect()->to('/login');
        }

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }

        $data['content_title'] = 'Monitoring Antrean';
        $data['menunav'] =  $this->lapp->menu_navigation(492);
        $data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
        $data['main_content'] = '';
        $data['add_js'] = '';
        return view($this->vfolder . 'monitoringantrean_view', $data);
    }

    public function monitoringmjkn()
    {
        $menuid = 494;
        if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
            return redirect()->to('/login');
        }

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }

        $data['content_title'] = 'Monitoring MJKN';
        $data['menunav'] =  $this->lapp->menu_navigation(492);
        $data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
        $data['main_content'] = '';
        $data['add_js'] = '';
        $tanggal = date('Y-m-d');
        if (!empty($this->request->getVar('tanggal'))) {
            $tanggal = $this->request->getVar('tanggal');
        }
        $data['add_js'] .= $this->lapp->js_dt_set('bpjsantrean/monitoringmjkn_getdata?tanggal=' . $tanggal, 9);

        return view($this->vfolder . 'monitoringmjkn_view', $data);
    }

    public function detailantrean()
    {
        $menuid = 494;
        if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
            return redirect()->to('/login');
        }

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }

        $data['content_title'] = 'Detail Task Pasien';
        $data['menunav'] =  $this->lapp->menu_navigation(492);
        $data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
        $data['kode'] = $this->request->getVar('kode');
        $data['nik'] = $this->request->getVar('nik');
        $data['listtask'] = $this->bridge->getListTask($data['kode']);
        $data['pasien'] = $this->db->table('m_pasien p')->select('p.NAMA AS PASIEN, r.TANGGAL, dok.fullname AS DPJP, po.NAMA AS POLI')
            ->join('t_pendaftaran d', 'd.IDXPASIEN = p.ID')
            ->join('esirs_rshasta_antrian.antrian_register ar', 'ar.ID = d.ID_ANTREAN')
            ->join('esirs_rshasta_antrian.reservasi r', 'r.ID = ar.ID_RESERVASI')
            ->join('m_poly po', 'po.ID = ar.IDPOLY')
            ->join('v_alldokter dok', 'dok.ID = ar.DPJP')
            ->where('p.NOKTP', $data['nik'])->where('r.KODE', $data['kode'])->get()->getRowArray();

        return view($this->vfolder . 'detailantrean_view', $data);
    }

    public function monitoringmjkn_getdata()
    {
        $paginationService = new BpjsService();

        // Ambil data dari bridge
        $response = $this->bridge->antreanPerTanggal(date('Y-m-d'))['response'];

        if (isset($response['code']) && $response['code'] == '204') {
            $output = [
                "draw" => $this->request->getPost('draw') ?? 1,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => []
            ];
            echo json_encode($output);
            return;
        }

        $dataArray = json_decode($response, true);


        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->response->setJSON([
                'error' => 'Error decoding JSON: ' . json_last_error_msg()
            ]);
        }

        $filteredArray = array_filter($dataArray, function ($item) {
            return isset($item['sumberdata']) && $item['sumberdata'] === "Mobile JKN";
        });

        $recordsTotal = count($filteredArray);

        // Ambil parameter pagination dan search
        $start = (int) ($this->request->getPost('start') ?? 0);
        $length = (int) ($this->request->getPost('length') ?? 10);
        $search = $this->request->getPost('search')['value'] ?? '';

        // Paginate data
        $paginationResult = $paginationService->paginate(
            $dataArray,
            $start,
            $length,
            $search,
            ['kodebooking', 'tanggal', 'kodedokter', 'norekammedis', 'kodepoli']
        );

        $recordsFiltered = $paginationResult['recordsFiltered'];
        $pagedData = $paginationResult['pagedData'];

        // Ambil semua kodedokter dan data terkait
        // whereIn dengan array kosong menghasilkan SQL error, jadi dijaga di sini.
        $kodeDokterList = array_column($pagedData, 'kodedokter');
        $dokterData = $kodeDokterList ? $this->db->table('v_alldokter')->whereIn('KDDOKTER_HFIS', $kodeDokterList)->get()->getResultArray() : [];

        $kodePolyList = array_column($pagedData, 'kodepoli');
        $polyData = $kodePolyList ? $this->db->table('m_poly')->whereIn('KODE_BPJS', $kodePolyList)->get()->getResultArray() : [];

        $pendaftaranList = array_column($pagedData, 'norekammedis');
        $pendaftaranData = $pendaftaranList ? $this->db->table('t_pendaftaran')->whereIn('NOMR', $pendaftaranList)->get()->getResultArray() : [];

        // Buat mapping kodedokter => nama dokter
        $namaDokterMap = [];
        foreach ($dokterData as $dokter) {
            $gelarDepan = $dokter['GELAR_DEPAN'] ? $dokter['GELAR_DEPAN'] . ' ' : '';
            $firstName = $dokter['FIRSTNAME'] ? $dokter['FIRSTNAME'] . ' ' : '';
            $lastName = $dokter['LASTNAME'] ? $dokter['LASTNAME'] . ' ' : '';
            $gelarBelakang = $dokter['GELAR_BELAKANG'] ? ', ' . $dokter['GELAR_BELAKANG'] : '';

            $namaDokterMap[$dokter['KDDOKTER_HFIS']] = $gelarDepan . $firstName . $lastName . $gelarBelakang;
        }

        $polyMap = [];
        foreach ($polyData as $poly) {
            $polyMap[$poly['KODE_BPJS']] = $poly['NAMA'];
        }

        $pendaftaranMap = [];
        foreach ($pendaftaranData as $daftar) {
            $pendaftaranMap[$daftar['NOMR']] = [
                'no_rawat' => $daftar['NORAWAT'] ?? '-',
                'no_sep' => $daftar['NO_SEP'] ?? '-',
                'no_kartu' => $daftar['NOKARTU'] ?? '-',
                'jam_reg' => $daftar['JAMREG'] ?? '-',
            ];
        }

        // Format data untuk output
        $data = [];
        $no = $start;
        foreach ($pagedData as $item) {
            $no++;
            $namaDokter = $namaDokterMap[$item['kodedokter']] ?? 'Tidak Diketahui';
            $namaPoly = $polyMap[$item['kodepoli']] ?? 'Tidak Diketahui - ' . $item['kodepoli'];
            $pendaftaran = $pendaftaranMap[$item['norekammedis']] ?? null;

            $nosep = $pendaftaran['no_sep'] ?? '-';
            $nokartu = $pendaftaran['no_kartu'] ?? '-';
            $jamreg = $pendaftaran['jam_reg'] ?? '-';

            $data[] = [
                $no,
                $item['tanggal'],
                $item['tanggal'],
                $item['kodebooking'],
                $item['noantrean'],
                $namaPoly,
                $namaDokter,
                $nosep,
                $item['norekammedis'],
                $nokartu,
                $jamreg,
            ];
        }

        // Output response
        return $this->response->setJSON([
            "draw" => (int) ($this->request->getPost('draw') ?? 1),
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data" => $data
        ]);
    }

    public function dashboardantrean()
    {
        $menuid = 495;
        if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
            return redirect()->to('/login');
        }

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }

        $data['content_title'] = 'Dashboard Antrean';
        $data['menunav'] =  $this->lapp->menu_navigation(492);
        $data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
        $data['main_content'] = '';
        $data['add_js'] = '';
        $tanggal = date('Y-m-d');
        if (!empty($this->request->getVar('tanggal'))) {
            $tanggal = $this->request->getVar('tanggal');
        }
        // $data['add_js'] .= $this->lapp->js_dt_set('bpjsantrean/dashboardantrean_getdata?tanggal=' . $tanggal, 6);

        return view($this->vfolder . 'dashboardantrean_view', $data);
    }

    public function dashboardantrean_getdata()
    {
        $bpjsService = new BpjsService();
        $response = $this->bridge->dashboardPerTanggal()['response'];

        if (!isset($response['list']) || !is_array($response['list'])) {
            $output = [
                "draw" => $this->request->getPost('draw') ?? 1,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => []
            ];
            echo json_encode($output);
            return;
        }

        $dataArray = $response['list'];
        $recordsTotal = count($dataArray);

        if (json_last_error() !== JSON_ERROR_NONE) {
            echo 'Error decoding JSON: ' . json_last_error_msg();
            return;
        }

        $recordsFiltered = count($dataArray);
        $data = [];
        $no = 0;
        foreach ($dataArray as $item) {
            $no++;
            $row = [];
            $row[0] = $no;
            $row[1] = $item['namapoli'];
            $row[2] = $item['jumlah_antrean'];
            $row[3] = $bpjsService->convertSecondsToMinutes($item['waktu_task1']);
            $row[4] = $bpjsService->convertSecondsToMinutes($item['waktu_task2']);
            $row[5] = $bpjsService->convertSecondsToMinutes($item['waktu_task3']);
            $row[6] = $bpjsService->convertSecondsToMinutes($item['waktu_task4']);
            $row[7] = $bpjsService->convertSecondsToMinutes($item['waktu_task5']);
            $row[8] = $bpjsService->convertSecondsToMinutes($item['waktu_task6']);

            $data[] = $row;
        }

        $output = [
            "draw" => $this->request->getPost('draw') ?? 1,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data" => $data
        ];

        echo json_encode($output);
    }

    public function dataantrean()
    {
        $menuid = 496;
        if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
            return redirect()->to('/login');
        }

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }

        $data['content_title'] = 'Data Antrean';
        $data['menunav'] =  $this->lapp->menu_navigation(492);
        $data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
        $data['main_content'] = '';
        $data['add_js'] = '';
        $tanggal = date('Y-m-d');
        if (!empty($this->request->getVar('tanggal'))) {
            $tanggal = $this->request->getVar('tanggal');
        }
        $data['add_js'] .= $this->lapp->js_dt_set('bpjsantrean/dataantrean_getdata?tanggal=' . $tanggal, 7);

        return view($this->vfolder . 'dataantrean_view', $data);
    }

    public function dataantrean_getdata()
    {
        $paginationService = new BpjsService();

        // Ambil data dari bridge
        $response = $this->bridge->antreanPerTanggal()['response'];

        if (isset($response['code']) && $response['code'] == '204') {
            $output = [
                "draw" => $this->request->getPost('draw') ?? 1,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => []
            ];
            echo json_encode($output);
            return;
        }
        $dataArray = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->response->setJSON([
                'error' => 'Error decoding JSON: ' . json_last_error_msg()
            ]);
        }

        $recordsTotal = count($dataArray);

        // Ambil parameter pagination dan search
        $start = (int) ($this->request->getPost('start') ?? 0);
        $length = (int) ($this->request->getPost('length') ?? 10);
        $search = $this->request->getPost('search')['value'] ?? '';

        // Paginate data
        $paginationResult = $paginationService->paginate(
            $dataArray,
            $start,
            $length,
            $search,
            ['kodebooking', 'tanggal', 'kodedokter', 'norekammedis', 'kodepoli']
        );

        $recordsFiltered = $paginationResult['recordsFiltered'];
        $pagedData = $paginationResult['pagedData'];

        // Ambil semua kodedokter dan data terkait
        // whereIn dengan array kosong menghasilkan SQL error, jadi dijaga di sini.
        $kodeDokterList = array_column($pagedData, 'kodedokter');
        $dokterData = $kodeDokterList ? $this->db->table('v_alldokter')->whereIn('KDDOKTER_HFIS', $kodeDokterList)->get()->getResultArray() : [];

        $kodePolyList = array_column($pagedData, 'kodepoli');
        $polyData = $kodePolyList ? $this->db->table('m_poly')->whereIn('KODE_BPJS', $kodePolyList)->get()->getResultArray() : [];


        // Buat mapping kodedokter => nama dokter
        $namaDokterMap = [];
        foreach ($dokterData as $dokter) {
            $gelarDepan = $dokter['GELAR_DEPAN'] ? $dokter['GELAR_DEPAN'] . ' ' : '';
            $firstName = $dokter['FIRSTNAME'] ? $dokter['FIRSTNAME'] . ' ' : '';
            $lastName = $dokter['LASTNAME'] ? $dokter['LASTNAME'] . ' ' : '';
            $gelarBelakang = $dokter['GELAR_BELAKANG'] ? ', ' . $dokter['GELAR_BELAKANG'] : '';

            $namaDokterMap[$dokter['KDDOKTER_HFIS']] = $gelarDepan . $firstName . $lastName . $gelarBelakang;
        }

        $polyMap = [];
        foreach ($polyData as $poly) {
            $polyMap[$poly['KODE_BPJS']] = $poly['NAMA'];
        }

        // Format data untuk output
        $data = [];
        $no = $start;
        foreach ($pagedData as $item) {
            $no++;
            $namaDokter = $namaDokterMap[$item['kodedokter']] ?? 'Tidak Diketahui';
            $namaPoly = $polyMap[$item['kodepoli']] ?? 'Tidak Diketahui - ' . $item['kodepoli'];

            $data[] = [
                $no,
                $item['kodebooking'],
                $item['tanggal'],
                $namaDokter . "<br>" . $item['jampraktek'] . "<br>" . $namaPoly,
                $item['norekammedis'],
                $item['nik'] . "<br>" . $item['nohp'],
                $item['sumberdata'],
                $item['noantrean'],
                $item['status'],
            ];
        }

        // Output response
        return $this->response->setJSON([
            "draw" => (int) ($this->request->getPost('draw') ?? 1),
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data" => $data
        ]);
    }

    public function jadwaldokter()
    {
        $menuid = 497;
        if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
            return redirect()->to('/login');
        }

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }


        $data['content_title'] = 'Jadwal Dokter HFIS BPJS';
        $data['menunav'] =  $this->lapp->menu_navigation(492);
        $data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
        $data['main_content'] = '';
        $data['add_js'] = '';
        if (!empty($this->request->getVar('tanggal')) && !empty($this->request->getVar('kode_poli'))) {
            $tanggal = $this->request->getVar('tanggal');
            $poli = $this->request->getVar('kode_poli');
            $response = $this->bridge->jadwalDokter()['response'];
            $data['add_js'] .= $this->lapp->js_dt_set('bpjsantrean/jadwaldokter_getdata?tanggal=' . $tanggal . '&kode_poli=' . $poli, 6);
        }
        $data['bbpjs_json'] = $response ?? '';
        $data['kode_poli'] = $poli ?? '';
        $data['tanggal'] = $tanggal ?? '';

        return view($this->vfolder . 'jadwaldokter_view', $data);
    }

    public function update_jadwal_dokter()
    {
        try {
            $response = $this->bridge->updateJadwalDokter();
            $data = json_decode($response['response'], true);
            if ($response['code'] != '200') {
                throw new \Exception($response['response']);
            }
            return $this->response->setJSON(['status' => true, 'message' => 'Jadwal berhasil diubah', 'data' => $data]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }
    }

    public function jadwaldokter_getdata()
    {
        $response = $this->bridge->jadwalDokter()['response'];
        $dataArray = json_decode($response, true);
        $recordsTotal = count($dataArray);

        if (json_last_error() !== JSON_ERROR_NONE) {
            echo 'Error decoding JSON: ' . json_last_error_msg();
            return;
        }

        $start = $this->request->getPost('start') ?? 0; // Default ke 0
        $length = $this->request->getPost('length') ?? 10; // Default ke 10
        $search = $this->request->getPost('search')['value'] ?? ''; // Pencarian global

        if (!empty($search)) {
            $dataArray = array_filter($dataArray, function ($item) use ($search) {
                return stripos($item['nmpoli'], $search) !== false ||
                    stripos($item['namasubspesialis'], $search) !== false ||
                    stripos($item['kdpoli'], $search) !== false;
            });
        }

        $recordsFiltered = count($dataArray);
        $pagedData = array_slice($dataArray, $start, $length);
        $data = [];
        $no = $start;
        foreach ($pagedData as $item) {
            $no++;
            $row = [];

            $btn_act = '<button type="button" data-kode="' . $item['kodedokter'] . '" 
                                              data-poli="' . $item['kodepoli'] . '" 
                                              data-subspesialis="' . $item['kodesubspesialis'] . '"
                                              data-namadokter="' . $item['namadokter'] . '"
                                              data-hari="' . $item['namahari'] . '"  class="btn btn-sm btn-outline-info btn-update"><i
                                    class="fas fa-edit"></i> Update </button>';

            $row[0] = $no;
            $row[1] = $item['namahari'];
            $row[2] = $item['jadwal'];
            $row[3] = $item['namapoli'];
            $row[4] = $item['namasubspesialis'];
            $row[5] = $item['namadokter'];
            $row[6] = $item['kapasitaspasien'];
            $row[7] = $btn_act;

            $data[] = $row;
        }

        $output = [
            "draw" => $this->request->getPost('draw') ?? 1,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data" => $data
        ];

        echo json_encode($output);
    }

    public function referensipoli()
    {
        $menuid = 498;
        if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
            return redirect()->to('/login');
        }

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }

        $data['content_title'] = 'Referensi Poli HFIS BPJS';
        $data['menunav'] =  $this->lapp->menu_navigation(492);
        $data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
        $data['main_content'] = '';
        $data['add_js'] = '';
        $data['add_js'] .= $this->lapp->js_dt_set('bpjsantrean/poli_getdata', 3);

        return view($this->vfolder . 'referensipoli_view', $data);
    }

    public function poli_getdata()
    {
        $response = $this->bridge->refPoli()['response'];
        $dataArray = json_decode($response, true);
        $recordsTotal = count($dataArray);

        if (json_last_error() !== JSON_ERROR_NONE) {
            echo 'Error decoding JSON: ' . json_last_error_msg();
            return;
        }

        $start = $this->request->getPost('start') ?? 0; // Default ke 0
        $length = $this->request->getPost('length') ?? 10; // Default ke 10
        $search = $this->request->getPost('search')['value'] ?? ''; // Pencarian global

        if (!empty($search)) {
            $dataArray = array_filter($dataArray, function ($item) use ($search) {
                return stripos($item['nmpoli'], $search) !== false ||
                    stripos($item['nmsubspesialis'], $search) !== false ||
                    stripos($item['kdsubspesialis'], $search) !== false ||
                    stripos($item['kdpoli'], $search) !== false;
            });
        }

        $recordsFiltered = count($dataArray);
        $pagedData = array_slice($dataArray, $start, $length);

        $data = [];
        $no = $start;
        foreach ($pagedData as $item) {
            $no++;
            $row = [];
            $row[0] = $no;
            $row[1] = $item['nmpoli'];
            $row[2] = $item['nmsubspesialis'];
            $row[3] = $item['kdsubspesialis'];
            $row[4] = $item['kdpoli'];

            $data[] = $row;
        }

        $output = [
            "draw" => $this->request->getPost('draw') ?? 1,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data" => $data
        ];

        echo json_encode($output);
    }

    public function referensidokter()
    {
        $menuid = 499;
        if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
            return redirect()->to('/login');
        }

        if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
            return redirect()->to(base_url('warning/alert/2'));
        }

        $data['content_title'] = 'Referensi Dokter HFIS BPJS';
        $data['menunav'] =  $this->lapp->menu_navigation(492);
        $data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
        $data['main_content'] = '';
        $data['add_js'] = '';
        $data['add_js'] .= $this->lapp->js_dt_set('bpjsantrean/dokter_getdata', 1);

        return view($this->vfolder . 'referensidokter_view', $data);
    }

    public function dokter_getdata()
    {
        $response = $this->bridge->refDokter()['response'];

        $dataArray = json_decode($response, true);
        $recordsTotal = count($dataArray);

        if (json_last_error() !== JSON_ERROR_NONE) {
            echo 'Error decoding JSON: ' . json_last_error_msg();
            return;
        }

        $start = $this->request->getPost('start') ?? 0;
        $length = $this->request->getPost('length') ?? 10;
        $search = $this->request->getPost('search')['value'] ?? '';

        if (!empty($search)) {
            $dataArray = array_filter($dataArray, function ($item) use ($search) {
                return stripos($item['namadokter'], $search) !== false ||
                    stripos($item['kodedokter'], $search) !== false;
            });
        }

        $recordsFiltered = count($dataArray);
        $pagedData = array_slice($dataArray, $start, $length);

        $data = [];
        $no = $start;
        foreach ($pagedData as $item) {
            $no++;
            $row = [];
            $row[0] = $no;
            $row[1] = $item['namadokter'];
            $row[2] = $item['kodedokter'];
            $data[] = $row;
        }

        $output = [
            "draw" => $this->request->getPost('draw') ?? 1,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data" => $data
        ];

        echo json_encode($output);
    }

    public function batalkan_antrean()
    {
        $dbantrian = \Config\Database::connect('dbantrian');
        $dbantrian->transBegin();
        try {
            $booking = $this->request->getPost('kodebooking');
            $keterangan = $this->request->getPost('keterangan') ?? '';

            $dbantrian->table('reservasi')->where('KODE', $booking)->update(['STATUS' => 'cancel']);
            if ($dbantrian->affectedRows() < 1) throw new \Exception('Antrean sudah dibatalkan');

            $book = $dbantrian->table('reservasi')->where('KODE', $booking)->get()->getRowArray();
            $antrean = $dbantrian->table('antrian_register ar')
                ->join('esirs_rshasta.t_pendaftaran d', 'd.ID_ANTREAN = ar.ID', 'left')
                ->where('ar.ID_RESERVASI', $book['ID'])->get()->getRowArray();
            $idx = empty($antrean['IDXDAFTAR']) ? null : $antrean['IDXDAFTAR'];
            $log = $this->mdt->log_antrian_insert($dbantrian->table('log_task'), 99, $antrean['ID'], $idx);
            if ($log === false) throw new \Exception('Log antrian gagal dibuat');

            $response = $this->bridge->antreanBatal($booking, $keterangan);
            if ($response['code'] != 200) throw new \Exception($response['response']);

            $dbantrian->transCommit();
            return $this->response->setJSON(['success' => true, 'message' => 'Antrean berhasil di batalkan']);
        } catch (\Exception $e) {
            $dbantrian->transRollback();
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }
    }

    public function checkin()
    {
        try {
            $kode = trim($this->request->getPost('booking') ?? '');
            $rm = trim($this->request->getPost('rm') ?? '');
            $poli = trim($this->request->getPost('poli') ?? '');
            $dpjp = trim($this->request->getPost('dpjp') ?? '');
            $tanggal = trim($this->request->getPost('tanggal') ?? '');
            $nik = trim($this->request->getPost('nik') ?? '');
            $kartu = trim($this->request->getPost('kartu') ?? '');
            $hp = trim($this->request->getPost('hp') ?? '');
            $jnskunjungan = trim($this->request->getPost('jenis') ?? '');
            $referensi = trim($this->request->getPost('referensi') ?? '');
            $statusreservasi = trim($this->request->getPost('status') ?? 'take');
            $timestampreservasi = trim($this->request->getPost('createddate') ?? '');
            if ($timestampreservasi === '') {
                $timestampreservasi = datenow();
            }
            $antrean = trim($this->request->getPost('antrean') ?? '');
            $carabayar = trim($this->request->getPost('carabayar') ?? 2);
            $statusantrol = trim($this->request->getPost('statusantrol') ?? 1);
            $idjadwal = trim($this->request->getPost('idjadwal') ?? '');
            $idpasien = trim($this->request->getPost('idpasien') ?? '');
            $jenispasien = trim($this->request->getPost('jenispasien') ?? 'JKN');
            $jampraktek = trim($this->request->getPost('jampraktek') ?? '');
            $pasienbaru = trim($this->request->getPost('pasienbaru') ?? 0);
			$namapasien = trim($this->request->getPost('nama') ?? '');
			$tgllahir = trim($this->request->getPost('tgllahir') ?? '');
            $book = $this->dbantrean->table('reservasi')->where('KODE', $kode)->get()->getRowArray();
            $data = [];
            if (empty($book)) {
                $insert = $this->lib->antreanreservasi_insert(
                    $tanggal,
                    $kode,
                    $kartu,
                    $hp,
                    $rm,
                    $jnskunjungan,
                    $referensi,
                    $statusreservasi,
                    $timestampreservasi,
                    2,
                    $statusantrol,
                    $antrean,
                    $poli,
                    $dpjp,
                    $carabayar,
                    $idjadwal,
                    $idpasien,
                    $jenispasien,
                    $jampraktek,
                    $pasienbaru,
					$nik,
					$namapasien,
					$tgllahir
                );
                if ($insert['status'] === false) {
                    throw new \Exception($insert['message']);
                }
                $data = $insert['data'];
            } else {
				if ($statusreservasi !== 'in') throw new \Exception('Kode booking reservasi sudah digunakan');
				$data = $this->lib->checkinReservasi($kode);
            }
            $message = 'Antrian berhasil dibuat';
            if ($statusreservasi == 'in') {
                $message = 'Antrian berhasil check-in';
                $dataPusher = [
                    'queueId' => null,
                    'action' => 'take',
                    'deviceId' => null,
                    'print' => 'no',
                    'data' => ['id' => '1']
                ];
                $lsocket = new Lsocket();
                $socket = $lsocket->sendSocket($dataPusher, 'updateAntreanChannel');
                $result = json_decode($socket, true);
                if (isset($result['status']) && $result['status'] == false) {
                    $message .= ', sayangnya socket error: ' . $result['message'];
                }
            }
            return $this->response->setJSON(['status' => true, 'message' => $message, 'data' => $data]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON(['error' => $e->getMessage()]);
        }
    }
}
