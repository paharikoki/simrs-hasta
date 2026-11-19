<?php
/* controller for Antrian by irfani@gmail.com on 23 Maret 2023*/
namespace App\Controllers;
use App\Models\Mdt;

class Dashboard extends SimrsController
{
	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->vfolder = 'dashboard/';
	}

	public function index()
	{
		return redirect()->to('/dashboard/rajal');
	}

	public function rajal()
	{
		$menuid = 381;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Dashboard';	
		$data['menunav'] =  $this->lapp->menu_navigation(380);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';

		
        return view($this->vfolder.'dashboard_view',$data);
	}

	public function ranap()
	{
		$menuid = 382;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Dashboard';
		$data['menunav'] =  $this->lapp->menu_navigation(380);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
        return view($this->vfolder.'dashboard_view',$data);
	}

	public function dataInfo()
	{
		$update = isset($_GET['update']) && $_GET['update'] == 1 ? true : false;
		$cache = \Config\Services::cache();
		$cacheKey  = 'dashboard_info';
		$data = $cache->get($cacheKey);

		if (!$data || $update) {
			$sql = "SELECT 
                    SUM(IF(KDPOLY=14,1,0)) AS igd, 
                    SUM(IF(KDPOLY NOT IN (14,15,16,22),1,0)) AS poli,
                    SUM(IF(KDPOLY IN (15,22),1,0)) AS laboratorium,
                    SUM(IF(KDPOLY=16,1,0)) AS radiologi
                    FROM t_pendaftaran WHERE 
                    TGLREG=curdate() 
                    AND BATAL<>1";
			$row = $this->db->query($sql)->getRow();
			$data = [
				'igd' => $row->igd,
				'poliklinik' => $row->poli,
				'rawat_inap' => $this->mapp->record_count('t_admission', 'DATE(TGL_MASUKRS_AWAL)=curdate() and STATUSID=1'),
				'laboratorium' => $row->laboratorium,
				'radiologi' => $row->radiologi,
				'operasi' => $this->mapp->record_count('t_operasi', 'TANGGAL_OP=curdate() and STATUSID=1'),
				'update' => date("d-m-Y H:i")
			];
			$cache->save($cacheKey, $data, 3600);
		}
		return json_encode($data);
	}

	public function chartRawatJalanHarian()
	{
		$update = isset($_GET['update']) && $_GET['update'] == 1 ? true : false;

		$bln = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];

		$cache = \Config\Services::cache();
		$cacheKey  = 'chart_rawat_jalan_harian';
		$data = $cache->get($cacheKey);

		if (!$data || $update) {
			$now = date('Y-m-d');
			$start = date('Y-m-d', strtotime($now . " -9 DAYS"));
			$sql = "SELECT a.TGLREG, COUNT(a.IDXDAFTAR) AS JML,
                SUM(IF(a.KDPOLY=1,1,0)) P01, SUM(IF(a.KDPOLY=2,1,0)) P02, SUM(IF(a.KDPOLY=3,1,0)) P03, 
                SUM(IF(a.KDPOLY=6,1,0)) P06, SUM(IF(a.KDPOLY=7,1,0)) P07, SUM(IF(a.KDPOLY=8,1,0)) P08,
                SUM(IF(a.KDPOLY=9,1,0)) P09, SUM(IF(a.KDPOLY=10,1,0)) P10, SUM(IF(a.KDPOLY=12,1,0)) P12, 
                SUM(IF(a.KDPOLY=13,1,0)) P13, SUM(IF(a.KDPOLY=14,1,0)) P14, SUM(IF(a.KDPOLY=18,1,0)) P18, 
                SUM(IF(a.KDPOLY=21,1,0)) P21, SUM(IF(a.KDPOLY=23,1,0)) P23    
                FROM t_pendaftaran a   
                INNER JOIN m_poly b on a.KDPOLY = b.ID
                WHERE a.BATAL != 1 AND b.STATUSID = 1 
                AND a.TGLREG >= '" . $start . "' AND a.TGLREG <= '" . $now . "'
                GROUP BY a.TGLREG ORDER BY a.TGLREG ASC";
			$result = $this->db->query($sql)->getResult();

			// SUM(IF(a.KDPOLY=4,1,0)) P04, SUM(IF(a.KDPOLY=5,1,0)) P05, SUM(IF(a.KDPOLY=11,1,0)) P11, 
			// SUM(IF(a.KDPOLY=15,1,0)) P15, SUM(IF(a.KDPOLY=16,1,0)) P16, SUM(IF(a.KDPOLY=17,1,0)) P17, 
			// SUM(IF(a.KDPOLY=19,1,0)) P19, SUM(IF(a.KDPOLY=20,1,0)) P20, SUM(IF(a.KDPOLY=22,1,0)) P22, 

			$categories = [];
			$P01 = $P02 = $P03 = $P06 = $P07 = $P08 = $P09 = $P10 = $P12 = $P13 = $P14 = $P18 = $P21 = $P22 = $P23 = [];

			if (!empty($result)) {
				foreach ($result as $k => $row) {

					$stt = strtotime($row->TGLREG);
					$tgl = date('j', $stt) . ' ' . $bln[date('n', $stt)];

					$categories[$k] = $tgl;
					$P01[] = (int) $row->P01;
					$P02[] = (int) $row->P02;
					$P03[] = (int) $row->P03;
					$P06[] = (int) $row->P06;
					$P07[] = (int) $row->P07;
					$P08[] = (int) $row->P08;
					$P09[] = (int) $row->P09;
					$P10[] = (int) $row->P10;
					$P12[] = (int) $row->P12;
					$P13[] = (int) $row->P13;
					$P14[] = (int) $row->P14;
					$P18[] = (int) $row->P18;
					$P21[] = (int) $row->P21;
					$P23[] = (int) $row->P23;
				}
			}

			$data = [
				'categories' => $categories,
				'series'     => [
					['name' => 'Anak', 'data' => $P01],
					['name' => 'Bedah', 'data' => $P02],
					['name' => 'Intern', 'data' => $P03],
					['name' => 'Jantung', 'data' => $P06],
					['name' => 'Kulit', 'data' => $P07],
					['name' => 'Mata', 'data' => $P08],
					['name' => 'Obgyn', 'data' => $P09],
					['name' => 'Ortho', 'data' => $P10],
					['name' => 'Saraf', 'data' => $P12],
					['name' => 'THT', 'data' => $P13],
					['name' => 'IGD', 'data' => $P14],
					['name' => 'Rehab', 'data' => $P18],
					['name' => 'Urologi', 'data' => $P21],
					['name' => 'Umum', 'data' => $P23],
				],
				'update' => date("d-m-Y H:i")
			];
			$cache->save($cacheKey, $data, 3600);
		}
		return json_encode($data);
	}

	public function dataKunjungan()
	{
		$update = isset($_GET['update']) && $_GET['update'] == 1 ? true : false;
		$cache = \Config\Services::cache();
		$cacheKey = 'dashboard_kunjungan';
		$data = $cache->get($cacheKey);
		if (!$data || $update) {
			$sql = "SELECT b.nama, COUNT(*) AS jumlah, SUM(IF(a.DPJP IS NOT NULL,1,0)) AS periksa
					FROM t_pendaftaran a
					LEFT OUTER JOIN m_poly b ON a.KDPOLY = b.ID
					WHERE a.TGLREG = curdate() AND a.BATAL != 1
					GROUP BY a.KDPOLY, b.nama
					ORDER BY jumlah DESC";
			$result = $this->db->query($sql)->getResultArray();
			$data = ['kunjungan' => $result, 'update' => date('d-m-Y H:i')];
			$cache->save($cacheKey, $data, 3600);
		}
		echo json_encode($data);
	}

	public function dataTempatTidur()
	{
		$update = isset($_GET['update']) && $_GET['update'] == 1 ? true : false;
		$cache = \Config\Services::cache();
		$cacheKey = 'dashboard_tempat_tidur';
		$data = $cache->get($cacheKey);
		if (!$data || $update) {
			$aCol = ['kapasitas' => 0, 'terpakai' => 0];
			$aRow = ['I' => $aCol, 'II' => $aCol, 'III' => $aCol, 'VIP' => $aCol, 'Isolasi' => $aCol, 'VVIP' => $aCol, 'Intensif' => $aCol, 'SEMUA KELAS' => $aCol];
			$aRuang = [];
			$tot_kapasitas = 0;
			$tot_terpakai = 0;

			$sql = "SELECT a.NAMA, m_kelas.KELAS, a.RUANG_UNIT, aa.JUMLAH AS TERPAKAI, a.JUMLAH_TT AS KAPASITAS
                FROM m_ruang a 
                LEFT JOIN (SELECT b.IDRUANG, COUNT(b.ID_ADMISSION) AS JUMLAH FROM t_admission b LEFT JOIN m_ruang c ON c.ID = b.IDRUANG
                WHERE b.STATUSID = 1 GROUP BY b.IDRUANG) aa ON a.ID = aa.IDRUANG
                LEFT JOIN m_kelas ON a.KELAS = m_kelas.ID
                WHERE a.STATUSID = 1";
			$result = $this->db->query($sql)->getResult();

			if (!empty($result)) {
				foreach ($result as $row) {
					$kapasitas = $row->KAPASITAS;
					$terpakai = $row->TERPAKAI;
					// $jenis = $row->Jenis == "JIWA" ? "JIWA" : "NONJIWA";
					// $kategori = $row->RUANG_UNIT;
					$kelas = $row->KELAS;

					$aDetail['nama'] = $row->NAMA;
					// $aDetail['kategori'] = $kategori;
					$aDetail['kelas'] = $kelas;
					$aDetail['kapasitas'] = $kapasitas;
					$aDetail['terpakai'] = $terpakai;
					$aDetail['sisa'] = $kapasitas - $terpakai;
					$aDetail['group'] = $row->RUANG_UNIT;
					$aRuang[] = $aDetail;
					$tot_kapasitas += $kapasitas;
					$tot_terpakai += $terpakai;

					$aRow[$kelas]['terpakai'] += $terpakai;
					$aRow[$kelas]['kapasitas'] += $kapasitas;
				}
			}
			$data = ['ruang' => $aRuang, 'kelas' => $aRow, 'update' => date("d-m-Y H:i"), 'kapasitas' => $tot_kapasitas, 'terpakai' => $tot_terpakai];
			$cache->save($cacheKey, $data, 3600);
		}
		echo json_encode($data);
	}

	public function aplikasi()
	{
		$menuid = 383;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Dashboard / Aplikasi Ini';
		$data['menunav'] =  $this->lapp->menu_navigation(380);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
        return view($this->vfolder.'aplikasi_view',$data);
	}

	public function display_bed()
	{
		// Skip session requirement for this display page (public kiosk display)
		$menuid = 379;
		$data['content_title'] = 'Display Tempat Tidur';
		$data['menunav'] =  [];  // No navigation for kiosk display
		$data['breadcrumb'] = [];  // No breadcrumb for kiosk display
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['js_global'] = '';
		
		// Fetch room and bed data from database
		$ruangModel = new \App\Models\Table\RuangModel();
		$data['roomsData'] = $ruangModel->getRoomsWithBeds();
		
		return view($this->vfolder . 'display_bed_view', $data);
	}

	public function get_rooms_data_ajax()
	{
		// Skip session requirement for this AJAX endpoint (public API for kiosk)
		try {
			$ruangModel = new \App\Models\Table\RuangModel();
			$roomsData = $ruangModel->getRoomsWithBeds();
			
			if (empty($roomsData)) {
				return $this->response->setJSON(['status' => false, 'message' => 'Data kamar tidak ditemukan']);
			}
			
			return $this->response->setJSON(['status' => true, 'data' => $roomsData]);
		} catch (\Exception $e) {
			return $this->response->setStatusCode(500)->setJSON(['status' => false, 'error' => $e->getMessage()]);
		}
	}

	public function dataLoginAplikasi()
	{
		$range = $this->request->getGet('range') ?: '1h';
		$tglMulai = $this->request->getGet('tgl_mulai');
		$tglSampai = $this->request->getGet('tgl_sampai');

		$allowedRange = ['10m', '1h', '1d', '7d', 'custom'];
		if (!in_array($range, $allowedRange)) {
			$range = '1h';
		}

		$endDate = new \DateTime();
		$startDate = clone $endDate;

		if ($range == '10m') {
			$startDate->modify('-10 minutes');
			$bucketFormat = '%Y-%m-%d %H:%i';
			$labelFormat = '%H:%i';
			$titleRange = '10 menit terakhir';
		} elseif ($range == '1d') {
			$startDate->modify('-1 day');
			$bucketFormat = '%Y-%m-%d %H';
			$labelFormat = '%d/%m %H:00';
			$titleRange = '1 hari terakhir';
		} elseif ($range == '7d') {
			$startDate->modify('-7 days');
			$bucketFormat = '%Y-%m-%d';
			$labelFormat = '%d/%m';
			$titleRange = '7 hari terakhir';
		} elseif ($range == 'custom') {
			$customStart = \DateTime::createFromFormat('Y-m-d', $tglMulai ?: date('Y-m-d'));
			$customEnd = \DateTime::createFromFormat('Y-m-d', $tglSampai ?: date('Y-m-d'));

			if (!$customStart) {
				$customStart = new \DateTime(date('Y-m-d'));
			}

			if (!$customEnd) {
				$customEnd = clone $customStart;
			}

			if ($customEnd < $customStart) {
				$customEnd = clone $customStart;
			}

			$maxEnd = clone $customStart;
			$maxEnd->modify('+6 days');
			if ($customEnd > $maxEnd) {
				$customEnd = $maxEnd;
			}

			$startDate = $customStart->setTime(0, 0, 0);
			$endDate = $customEnd->setTime(23, 59, 59);
			$daysDiff = (int) $startDate->diff($endDate)->format('%a');
			$bucketFormat = $daysDiff <= 1 ? '%Y-%m-%d %H' : '%Y-%m-%d';
			$labelFormat = $daysDiff <= 1 ? '%d/%m %H:00' : '%d/%m';
			$titleRange = date('d-m-Y', $startDate->getTimestamp()) . ' s/d ' . date('d-m-Y', $endDate->getTimestamp());
		} else {
			$startDate->modify('-1 hour');
			$bucketFormat = '%Y-%m-%d %H:%i';
			$labelFormat = '%H:%i';
			$titleRange = '1 jam terakhir';
		}

		$startAt = $startDate->format('Y-m-d H:i:s');
		$endAt = $endDate->format('Y-m-d H:i:s');
		$queryParams = [$startAt, $endAt];
		$cacheSuffix = md5($range . '|' . $startAt . '|' . $endAt);
		$cache = \Config\Services::cache();
		$cacheKey = 'dashboard_login_aplikasi_' . $cacheSuffix;
		$data = $cache->get($cacheKey);

		if (!$data) {
			$sqlDaily = "SELECT
						DATE_FORMAT(log.STARTLOGIN, '{$bucketFormat}') AS BUCKET_KEY,
						DATE_FORMAT(MIN(log.STARTLOGIN), '{$labelFormat}') AS LABEL,
						COUNT(*) AS TOTAL_LOGIN,
						COUNT(DISTINCT log.USERID) AS UNIQUE_USERS
					FROM esirs_rshasta_genlogs.user_log log
					WHERE log.USERID NOT IN (1, 2)
						AND log.STARTLOGIN >= ?
						AND log.STARTLOGIN <= ?
					GROUP BY BUCKET_KEY
					ORDER BY BUCKET_KEY";
			$dailyResult = $this->db->query($sqlDaily, $queryParams)->getResultArray();

			$sqlTopUsers = "SELECT
						log.USERID,
						COALESCE(NULLIF(TRIM(CONCAT_WS(' ', e.GELAR_DEPAN, e.FIRSTNAME, e.LASTNAME, e.GELAR_BELAKANG)), ''), CONCAT('User #', log.USERID)) AS NAMA_LENGKAP,
						COUNT(*) AS TOTAL_LOGIN
					FROM esirs_rshasta_genlogs.user_log log
					LEFT JOIN esirs_rshasta.employees e ON log.USERID = e.ID
					WHERE log.USERID NOT IN (1, 2)
						AND log.STARTLOGIN >= ?
						AND log.STARTLOGIN <= ?
					GROUP BY log.USERID, NAMA_LENGKAP
					ORDER BY TOTAL_LOGIN DESC
					LIMIT 15";
			$topUsersResult = $this->db->query($sqlTopUsers, $queryParams)->getResultArray();

			$sqlSummary = "SELECT
						COUNT(*) AS TOTAL_LOGIN,
						COUNT(DISTINCT log.USERID) AS UNIQUE_USERS,
						MAX(log.STARTLOGIN) AS LAST_LOGIN
					FROM esirs_rshasta_genlogs.user_log log
					WHERE log.USERID NOT IN (1, 2)
						AND log.STARTLOGIN >= ?
						AND log.STARTLOGIN <= ?";
			$summary = $this->db->query($sqlSummary, $queryParams)->getRowArray();

			$sqlRecent = "SELECT
						log.USERID,
						COALESCE(NULLIF(TRIM(CONCAT_WS(' ', e.GELAR_DEPAN, e.FIRSTNAME, e.LASTNAME, e.GELAR_BELAKANG)), ''), CONCAT('User #', log.USERID)) AS NAMA_LENGKAP,
						log.STARTLOGIN,
						log.IPLOG,
						log.APPID
					FROM esirs_rshasta_genlogs.user_log log
					LEFT JOIN esirs_rshasta.employees e ON log.USERID = e.ID
					WHERE log.USERID NOT IN (1, 2)
						AND log.STARTLOGIN >= ?
						AND log.STARTLOGIN <= ?
					ORDER BY log.STARTLOGIN DESC
					LIMIT 20";
			$recentLogsResult = $this->db->query($sqlRecent, $queryParams)->getResultArray();

			// Query baru: Frekuensi login per user dalam rentang waktu
			$sqlUserFrequency = "SELECT
						log.USERID,
						COALESCE(NULLIF(TRIM(CONCAT_WS(' ', e.GELAR_DEPAN, e.FIRSTNAME, e.LASTNAME, e.GELAR_BELAKANG)), ''), CONCAT('User #', log.USERID)) AS NAMA_LENGKAP,
						COUNT(*) AS JUMLAH_LOGIN
					FROM esirs_rshasta_genlogs.user_log log
					LEFT JOIN esirs_rshasta.employees e ON log.USERID = e.ID
					WHERE log.USERID NOT IN (1, 2)
						AND log.STARTLOGIN >= ?
						AND log.STARTLOGIN <= ?
					GROUP BY log.USERID, NAMA_LENGKAP
					ORDER BY JUMLAH_LOGIN DESC";
			$userFrequencyResult = $this->db->query($sqlUserFrequency, $queryParams)->getResultArray();

			// Query untuk Heatmap: User vs Waktu (jam atau hari tergantung range)
			// Untuk range pendek (10m, 1h, 1d) -> group by HOUR
			// Untuk range panjang (7d, custom) -> group by DATE
			$useHourly = in_array($range, ['10m', '1h', '1d']);
			
			if ($useHourly) {
				$sqlHeatmap = "SELECT
							log.USERID,
							COALESCE(NULLIF(TRIM(CONCAT_WS(' ', e.GELAR_DEPAN, e.FIRSTNAME, e.LASTNAME, e.GELAR_BELAKANG)), ''), CONCAT('User #', log.USERID)) AS NAMA_LENGKAP,
							HOUR(log.STARTLOGIN) AS TIME_BUCKET,
							COUNT(*) AS LOGIN_COUNT
						FROM esirs_rshasta_genlogs.user_log log
						LEFT JOIN esirs_rshasta.employees e ON log.USERID = e.ID
						WHERE log.USERID NOT IN (1, 2)
							AND log.STARTLOGIN >= ?
							AND log.STARTLOGIN <= ?
						GROUP BY log.USERID, NAMA_LENGKAP, TIME_BUCKET
						ORDER BY NAMA_LENGKAP, TIME_BUCKET";
			} else {
				$sqlHeatmap = "SELECT
							log.USERID,
							COALESCE(NULLIF(TRIM(CONCAT_WS(' ', e.GELAR_DEPAN, e.FIRSTNAME, e.LASTNAME, e.GELAR_BELAKANG)), ''), CONCAT('User #', log.USERID)) AS NAMA_LENGKAP,
							DATE(log.STARTLOGIN) AS TIME_BUCKET,
							COUNT(*) AS LOGIN_COUNT
						FROM esirs_rshasta_genlogs.user_log log
						LEFT JOIN esirs_rshasta.employees e ON log.USERID = e.ID
						WHERE log.USERID NOT IN (1, 2)
							AND log.STARTLOGIN >= ?
							AND log.STARTLOGIN <= ?
						GROUP BY log.USERID, NAMA_LENGKAP, TIME_BUCKET
						ORDER BY NAMA_LENGKAP, TIME_BUCKET";
			}
			$heatmapResult = $this->db->query($sqlHeatmap, $queryParams)->getResultArray();

			$categoriesDaily = [];
			$totalLoginDaily = [];
			$uniqueUsersDaily = [];

			foreach ($dailyResult as $row) {
				$categoriesDaily[] = $row['LABEL'];
				$totalLoginDaily[] = (int) $row['TOTAL_LOGIN'];
				$uniqueUsersDaily[] = (int) $row['UNIQUE_USERS'];
			}

			$topUsers = [];
			foreach ($topUsersResult as $row) {
				$topUsers[] = [
					'userid' => (int) $row['USERID'],
					'nama_lengkap' => $row['NAMA_LENGKAP'],
					'total_login' => (int) $row['TOTAL_LOGIN'],
				];
			}

			$recentLogs = [];
			foreach ($recentLogsResult as $row) {
				$recentLogs[] = [
					'userid' => (int) $row['USERID'],
					'nama_lengkap' => $row['NAMA_LENGKAP'],
					'startlogin' => date('d-m-Y H:i:s', strtotime($row['STARTLOGIN'])),
					'iplog' => $row['IPLOG'],
					'appid' => $row['APPID'],
				];
			}

			// Format user frequency data
			$userFrequency = [];
			foreach ($userFrequencyResult as $row) {
				$userFrequency[] = [
					'userid' => (int) $row['USERID'],
					'nama_lengkap' => $row['NAMA_LENGKAP'],
					'jumlah_login' => (int) $row['JUMLAH_LOGIN'],
				];
			}

			// Format heatmap data
			// Struktur: [user_index, time_index, value]
			$userList = [];
			$timeBuckets = [];
			$heatmapData = [];
			
			// Build user list dan time buckets
			foreach ($heatmapResult as $row) {
				$userName = $row['NAMA_LENGKAP'];
				$timeBucket = $row['TIME_BUCKET'];
				
				if (!in_array($userName, $userList)) {
					$userList[] = $userName;
				}
				
				if ($useHourly) {
					$timeLabel = str_pad($timeBucket, 2, '0', STR_PAD_LEFT) . ':00';
				} else {
					$timeLabel = date('d/m', strtotime($timeBucket));
				}
				
				if (!in_array($timeLabel, $timeBuckets)) {
					$timeBuckets[] = $timeLabel;
				}
			}
			
			// Fill heatmap data array
			foreach ($heatmapResult as $row) {
				$userName = $row['NAMA_LENGKAP'];
				$timeBucket = $row['TIME_BUCKET'];
				$loginCount = (int) $row['LOGIN_COUNT'];
				
				if ($useHourly) {
					$timeLabel = str_pad($timeBucket, 2, '0', STR_PAD_LEFT) . ':00';
				} else {
					$timeLabel = date('d/m', strtotime($timeBucket));
				}
				
				$userIndex = array_search($userName, $userList);
				$timeIndex = array_search($timeLabel, $timeBuckets);
				
				if ($userIndex !== false && $timeIndex !== false) {
					$heatmapData[] = [$timeIndex, $userIndex, $loginCount];
				}
			}

			$totalLogin = (int) ($summary['TOTAL_LOGIN'] ?? 0);
			$rangeSeconds = max(1, $endDate->getTimestamp() - $startDate->getTimestamp());
			$rangeDays = max(1, $rangeSeconds / 86400);

			$data = [
				'status' => true,
				'filter' => [
					'range' => $range,
					'title_range' => $titleRange,
					'tgl_mulai' => $startDate->format('Y-m-d'),
					'tgl_sampai' => $endDate->format('Y-m-d'),
					'start_at' => $startAt,
					'end_at' => $endAt,
				],
				'heatmap' => [
					'users' => $userList,
					'time_categories' => $timeBuckets,
					'data' => $heatmapData,
					'type' => $useHourly ? 'hourly' : 'daily',
				],
				'user_frequency' => $userFrequency,
				'daily' => [
					'categories' => $categoriesDaily,
					'series' => [
						['name' => 'Total Login', 'data' => $totalLoginDaily],
						['name' => 'Unique Users', 'data' => $uniqueUsersDaily],
					],
				],
				'top_users' => $topUsers,
				'summary' => [
					'total_login' => $totalLogin,
					'unique_users' => (int) ($summary['UNIQUE_USERS'] ?? 0),
					'avg_login' => $totalLogin > 0 ? round($totalLogin / $rangeDays, 1) : 0,
					'last_login' => $summary['LAST_LOGIN'] ? date('d-m-Y H:i', strtotime($summary['LAST_LOGIN'])) : '-',
					'last_login_raw' => $summary['LAST_LOGIN'] ?: '',
				],
				'recent_logs' => $recentLogs,
				'update' => date('d-m-Y H:i'),
			];
			$cache->save($cacheKey, $data, 15);
		}

		return $this->response->setJSON($data);
	}

	public function get_user_log()
	{
		// Implementation for fetching user log data
		$db = db_connect();
		$sql = "SELECT
					log.ID,
					log.ACCESSDATE,
					log.USERID,
					CONCAT_WS(' ', e.GELAR_DEPAN, e.FIRSTNAME, e.LASTNAME, e.GELAR_BELAKANG) AS NAMA_LENGKAP,
					log.STARTLOGIN,
					log.IPLOG,
					log.APPID
				FROM esirs_rshasta_genlogs.user_log log
				LEFT JOIN esirs_rshasta.employees e ON log.USERID = e.ID
				WHERE log.USERID NOT IN (1, 2)
				ORDER BY log.STARTLOGIN DESC
				LIMIT 10";
		$query = $db->query($sql);
		$results = $query->getResultArray();
		return $this->response->setJSON(['status' => true, 'data' => $results]);
	}

	public function transfer_ruang()
	{
		$menuid = 383;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Dashboard / Aplikasi & Transfer';
		$data['menunav'] =  $this->lapp->menu_navigation(380);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'aplikasi_view',$data);
	}

	public function dataTransferRuang()
	{
		$range = $this->request->getGet('range') ?: '1d';
		$tglMulai = $this->request->getGet('tgl_mulai');
		$tglSampai = $this->request->getGet('tgl_sampai');
		$ruangPengirim = $this->request->getGet('ruang_pengirim');
		$ruangPenerima = $this->request->getGet('ruang_penerima');

		// DataTables parameters
		$draw = $this->request->getGet('draw') ?: 1;
		$start = $this->request->getGet('start') ?: 0;
		$length = $this->request->getGet('length') ?: 25;
		$searchValue = $this->request->getGet('search')['value'] ?? '';
		$orderColumnIndex = $this->request->getGet('order')[0]['column'] ?? 4;
		$orderDir = $this->request->getGet('order')[0]['dir'] ?? 'desc';

		$allowedRange = ['1d', '7d', '30d', 'custom'];
		if (!in_array($range, $allowedRange)) {
			$range = '1d';
		}

		$endDate = new \DateTime();
		$startDate = clone $endDate;

		if ($range == '1d') {
			$startDate = new \DateTime('today');
			$titleRange = 'Hari Ini';
		} elseif ($range == '7d') {
			$startDate->modify('-7 days');
			$titleRange = '7 Hari Terakhir';
		} elseif ($range == '30d') {
			$startDate->modify('-30 days');
			$titleRange = '30 Hari Terakhir';
		} elseif ($range == 'custom') {
			$customStart = \DateTime::createFromFormat('d-m-Y', $tglMulai ?: date('d-m-Y'));
			$customEnd = \DateTime::createFromFormat('d-m-Y', $tglSampai ?: date('d-m-Y'));

			if (!$customStart) {
				$customStart = new \DateTime('today');
			}

			if (!$customEnd) {
				$customEnd = clone $customStart;
			}

			if ($customEnd < $customStart) {
				$customEnd = clone $customStart;
			}

			$startDate = $customStart->setTime(0, 0, 0);
			$endDate = $customEnd->setTime(23, 59, 59);
			$titleRange = $startDate->format('d-m-Y') . ' s/d ' . $endDate->format('d-m-Y');
		}

		$startAt = $startDate->format('Y-m-d H:i:s');
		$endAt = $endDate->format('Y-m-d H:i:s');

		// Base query menggunakan t_transfer_internal
		$baseQuery = "FROM t_transfer_internal ti
					INNER JOIN t_pendaftaran tp ON ti.IDXDAFTAR = tp.IDXDAFTAR
					INNER JOIN m_pasien mp ON ti.IDXPASIEN = mp.ID
					INNER JOIN m_ruang mr_asal ON ti.IDRUANG_ASAL = mr_asal.ID
					INNER JOIN m_ruang mr_tujuan ON ti.IDRUANG_TUJUAN = mr_tujuan.ID
					LEFT JOIN employees e_pengirim ON ti.CREATED_BY = e_pengirim.ID
					LEFT JOIN employees e_penerima ON ti.PETUGAS_PENERIMA = e_penerima.ID
					WHERE ti.TGL_TRANSFER >= ? AND ti.TGL_TRANSFER <= ?
					AND ti.STATUSID = 1";

		$queryParams = [$startAt, $endAt];

		// Add search filter
		if (!empty($searchValue)) {
			$baseQuery .= " AND (mp.NOMR LIKE ? OR mp.NOMR_LAMA LIKE ? OR mp.NAMA LIKE ? OR mr_asal.NAMA LIKE ? OR mr_tujuan.NAMA LIKE ?)";
			$searchParam = "%{$searchValue}%";
			$queryParams = array_merge($queryParams, [$searchParam, $searchParam, $searchParam, $searchParam]);
		}

		// Filter ruangan
		if (!empty($ruangPengirim)) {
			$baseQuery .= " AND ti.IDRUANG_ASAL = ?";
			$queryParams[] = $ruangPengirim;
		}

		if (!empty($ruangPenerima)) {
			$baseQuery .= " AND ti.IDRUANG_TUJUAN = ?";
			$queryParams[] = $ruangPenerima;
		}

		// Count total records
		$sqlCount = "SELECT COUNT(*) as total " . $baseQuery;
		$totalRecords = $this->db->query($sqlCount, $queryParams)->getRow()->total;

		// Order columns mapping
		$orderColumns = ['ti.ID', 'mp.NOMR', 'mp.NAMA', 'mr_asal.NAMA', 'mr_tujuan.NAMA', 'ti.TGL_TRANSFER'];
		$orderColumn = $orderColumns[$orderColumnIndex] ?? 'ti.TGL_TRANSFER';

		// Main query with pagination
		$sqlData = "SELECT 
					ti.ID as id,
					mp.NOMR as no_rm,
					mp.NAMA as nama_pasien,
					mr_asal.NAMA as ruang_pengirim,
					mr_tujuan.NAMA as ruang_penerima,
					ti.NOTT_ASAL as tt_asal,
					ti.NOTT_TUJUAN as tt_tujuan,
					DATE_FORMAT(ti.TGL_TRANSFER, '%d-%m-%Y %H:%i') as waktu_transfer,
					DATE_FORMAT(ti.TGL_TERIMA, '%d-%m-%Y %H:%i') as waktu_terima,
					CASE 
						WHEN ti.TGL_TERIMA IS NOT NULL THEN 
							CONCAT(
								FLOOR(TIMESTAMPDIFF(MINUTE, ti.TGL_TRANSFER, ti.TGL_TERIMA) / 60), ' jam ',
								MOD(TIMESTAMPDIFF(MINUTE, ti.TGL_TRANSFER, ti.TGL_TERIMA), 60), ' menit'
							)
						ELSE NULL
					END as selisih_waktu,
					CONCAT_WS(' ', e_pengirim.GELAR_DEPAN, e_pengirim.FIRSTNAME, e_pengirim.LASTNAME) as petugas_pengirim,
					CONCAT_WS(' ', e_penerima.GELAR_DEPAN, e_penerima.FIRSTNAME, e_penerima.LASTNAME) as petugas_penerima,
					CASE 
						WHEN ti.TGL_TERIMA IS NOT NULL THEN 'selesai'
						WHEN ti.TGL_TERIMA IS NULL AND ti.TGL_TRANSFER IS NOT NULL THEN 'proses'
						ELSE 'menunggu'
					END as status,
					ti.ALASAN_TRANSFER as keterangan
					" . $baseQuery . "
					ORDER BY {$orderColumn} {$orderDir}
					LIMIT {$length} OFFSET {$start}";

		$dataResult = $this->db->query($sqlData, $queryParams)->getResultArray();

		// Get summary statistics - fokus pada transfer dari IGD (kode poli 14)
		$sqlSummary = "SELECT 
					COUNT(*) as total_transfer,
					SUM(CASE WHEN tp.KDPOLY = 14 THEN 1 ELSE 0 END) as from_igd,
					SUM(CASE WHEN tp.KDPOLY != 14 THEN 1 ELSE 0 END) as between_room
					FROM t_transfer_internal ti
					INNER JOIN t_pendaftaran tp ON ti.IDXDAFTAR = tp.IDXDAFTAR
					WHERE ti.TGL_TRANSFER >= ? AND ti.TGL_TRANSFER <= ?
					AND ti.STATUSID = 1";

		$summary = $this->db->query($sqlSummary, [$startAt, $endAt])->getRowArray();

		$totalTransfer = (int) ($summary['total_transfer'] ?? 0);
		$rangeSeconds = max(1, $endDate->getTimestamp() - $startDate->getTimestamp());
		$rangeDays = max(1, $rangeSeconds / 86400);

		return $this->response->setJSON([
			'draw' => (int) $draw,
			'recordsTotal' => $totalRecords,
			'recordsFiltered' => $totalRecords,
			'data' => $dataResult,
			'summary' => [
				'total_transfer' => $totalTransfer,
				'from_igd' => (int) ($summary['from_igd'] ?? 0),
				'between_room' => (int) ($summary['between_room'] ?? 0),
				'avg_transfer' => $totalTransfer > 0 ? round($totalTransfer / $rangeDays, 1) : 0,
			]
		]);
	}

	public function detailTransferRuang($id)
	{
		$sql = "SELECT 
				ti.ID as id,
				mp.NOMR as no_rm,
				mp.NAMA as nama_pasien,
				mr_asal.NAMA as ruang_pengirim,
				mr_tujuan.NAMA as ruang_penerima,
				DATE_FORMAT(ti.TGL_TRANSFER, '%d-%m-%Y %H:%i:%s') as waktu_transfer,
				DATE_FORMAT(ti.TGL_TERIMA, '%d-%m-%Y %H:%i:%s') as waktu_terima,
				CONCAT_WS(' ', e_pengirim.GELAR_DEPAN, e_pengirim.FIRSTNAME, e_pengirim.LASTNAME) as petugas_pengirim,
				CONCAT_WS(' ', e_penerima.GELAR_DEPAN, e_penerima.FIRSTNAME, e_penerima.LASTNAME) as petugas_penerima,
				CASE 
					WHEN ti.TGL_TERIMA IS NOT NULL THEN 'selesai'
					WHEN ti.TGL_TERIMA IS NULL AND ti.TGL_TRANSFER IS NOT NULL THEN 'proses'
					ELSE 'menunggu'
				END as status,
				ti.ALASAN_TRANSFER as keterangan,
				ti.ALASAN_MASUK,
				ti.KELUHAN_UTAMA,
				CONCAT('GCS: ', ti.GCS, ', TD: ', ti.TENSI, ', Nadi: ', ti.NADI, ', Suhu: ', ti.SUHU, ', RR: ', ti.PERNAFASAN, ', Nyeri: ', ti.NYERI) as vital_sign
				FROM t_transfer_internal ti
				INNER JOIN t_pendaftaran tp ON ti.IDXDAFTAR = tp.IDXDAFTAR
				INNER JOIN m_pasien mp ON ti.IDXPASIEN = mp.ID
				INNER JOIN m_ruang mr_asal ON ti.IDRUANG_ASAL = mr_asal.ID
				INNER JOIN m_ruang mr_tujuan ON ti.IDRUANG_TUJUAN = mr_tujuan.ID
				LEFT JOIN employees e_pengirim ON ti.CREATED_BY = e_pengirim.ID
				LEFT JOIN employees e_penerima ON ti.PETUGAS_PENERIMA = e_penerima.ID
				WHERE ti.ID = ? AND ti.STATUSID = 1";

		$result = $this->db->query($sql, [$id])->getRowArray();

		if ($result) {
			return $this->response->setJSON(['status' => true, 'data' => $result]);
		} else {
			return $this->response->setJSON(['status' => false, 'message' => 'Data tidak ditemukan']);
		}
	}

	public function getRuanganList()
	{
		$sql = "SELECT ID, NAMA FROM m_ruang WHERE STATUSID = 1 ORDER BY NAMA ASC";
		$result = $this->db->query($sql)->getResultArray();
		
		return $this->response->setJSON(['status' => true, 'data' => $result]);
	}
}
