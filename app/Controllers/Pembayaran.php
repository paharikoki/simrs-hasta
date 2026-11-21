<?php
/* controller for Pembayaran by irfani@gmail.com on 11 April 2023*/

namespace App\Controllers;
use App\Models\Mreg;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mdt;
use App\Models\Mdt_reg;
use App\Libraries\Tree;

class Pembayaran extends SimrsController
{

	protected $db;
	public function __construct()
	{
		$this->db = db_connect();
		$this->dbfarmasi = db_connect('dbfarmasi');
		$this->vfolder ='pembayaran/';
		$this->mreg = new Mreg();
		$this->mrajal = new Mrajal();
		$this->mranap = new Mranap();
	}

	public function index()
	{
		return redirect()->to('/pembayaran/billrawatjalan');
	}

	//s : Bill Rawat Jalan
	public function billrawatjalan() {
		$menuid = 97;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Bill Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'bill_rajal_view', $data);
	}

	public function billrajal_getdata() {
		$this->mdt = new Mdt_reg();
		$tbl = "t_pendaftaran a";
		$column_order = [null,'a.TGLREG','b.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.keterangan','c.NAMA','e.TOTTARIFRS','e.STATUS',null];
		$column_search = ['a.TGLREG','b.NOMR','b.NAMA','b.TGLLAHIR','a.PASIENBARU','d.NAMA','f.keterangan','c.NAMA','e.STATUS'];
		$order = ['a.TGLREG' => 'DESC'];
		// $addwhere = ['a.BATAL'=>'0','a.BAYI_LAHIR !='=>'1'];
		$addwhere = "a.BATAL!=1 and a.BAYI_LAHIR!=1 and e.STATUS!='BATAL'";
	
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_billrajal($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			$totbayar=$total_all=0;$biaya_obat = 0;
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$isbaru = ($arow->PASIENBARU=='0')?'Lama':'Baru';
				$btn = '';
				$link_proses = '<a href="'.base_url().'pembayaran/billrajal_proses?idp='.$arow->IDXPASIEN.'&idx='.$arow->IDXDAFTAR.'"> 
				<input type="button" class="btn btn-sm btn-primary" value="Proses" /></a>'; 
        if($arow->STATUS_KELUAR!='0' AND $arow->STATUS_KELUAR!='') {
					$label_status = ' <span class="badge bg-success">Sudah Diperiksa</span>';
				} else {
					$label_status = '<span class="badge bg-default">Belum Diperiksa</span>';
				}
				
				$totbayar = $arow->TOTTARIFRS + $biaya_obat;
			
				$kunjungan_color = ($arow->PASIENBARU=='0')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = dateformatindo($arow->TGLREG,71);
				$row[2] = $arow->NOMR;
				$row[3] = html_decode($arow->NAMA).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[4] =  dateformatindo($arow->TGLLAHIR,71);
				$row[5] = '<span class="badge '.$kunjungan_color.'">'.$isbaru.'</span>';
				$row[6] = $arow->namaklinik;
				$row[7] = $arow->statuskeluar;
				$row[8] = $arow->carabayar;
				$row[9] = numformat($totbayar);
				$row[10] = $arow->statusbayar;
				$row[11] = $link_proses.'<br>'.$label_status;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_billrajal($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_billrajal($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		} 
	}

	public function billrajal_proses() {
		$data['menuid'] = $menuid =  97;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Tagihan Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'bill_rajal_proses_view', $data);
	}

	public function print_kwitansi_bank() {
		$data['menuid'] = $menuid =  97;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Print Kwitansi Bank';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'print_kwitansi_bank_view', $data);
	}

	public function print_kwitansi_bayar() {
		$data['menuid'] = $menuid =  97;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Print Kwitansi Bayar';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'print_kwitansi_bayar_view', $data);
	}
	public function print_kwitansi_bayar_a4() {
		$data['menuid'] = $menuid =  97;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Print Kwitansi Bayar A4';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'print_kwitansi_bayar_a4_view', $data);
	}

	public function print_kwitansi_detail() {
		$data['menuid'] = $menuid =  97;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Print Kwitansi Detail A4';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'print_kwitansi_detail_view', $data);
	}

	public function print_kwitansi_sementara() {
		$data['menuid'] = $menuid =  97;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Print Kwitansi Sementara';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'print_kwitansi_sementara_view', $data);
	}

	public function kwitansi_pilihan() {
		$ids = $this->request->getPost('check');
		if (!is_array($ids) || count($ids)==0) {
			return $this->response->setJSON(['status'=>'empty']);
		}
		$in = implode(',', array_map('intval', $ids));
		$q = $this->db->query("select
			count(*) as jml,
			sum(case when STATUS='LUNAS' then 1 else 0 end) as lunas,
			sum(case when STATUS='BATAL' then 1 else 0 end) as batal
			from t_billing_detail where IDXBILL IN (".$in.")");
		$r = $q->getRowArray();
		$jml = (int)$r['jml']; $lunas = (int)$r['lunas']; $batal = (int)$r['batal'];
		if ($jml == 0 || $jml == $batal) {
			return $this->response->setJSON(['status'=>'notfound','jml'=>0]);
		}
		if ($lunas < ($jml - $batal)) {
			return $this->response->setJSON(['status'=>'belum_lunas','jml'=>($jml - $batal - $lunas)]);
		}
		return $this->response->setJSON(['status'=>'found','jml'=>($jml - $batal)]);
	}

	public function print_kwitansi_pilihan() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if (!$this->mapp->have_menu_access(session()->get('levelid'), 81)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Print Kwitansi Pilihan';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb(97);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'print_kwitansi_pilihan_view', $data);
	}

	public function print_kwitansi_pilihan_ranap() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		if (!$this->mapp->have_menu_access(session()->get('levelid'), 81)) {
			return redirect()->to(base_url('warning/alert/2'));
		}
		$data['content_title'] = 'Print Kwitansi Pilihan Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb(106);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'print_kwitansi_pilihan_ranap_view', $data);
	}

	public function form_keringanan() {
		$data['menuid'] = $menuid =  97;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Form Keringanan Biaya';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'form_keringanan_view', $data);
	}

	public function proses_keringanan() {
		if($this->request->getGet('idxb')){
			$sql = $this->db->query("update t_billing_detail set KERINGANAN='".$this->request->getPost('keringanan')."',ALASAN_KERINGANAN='".$this->request->getPost('alasan')."',
			MOD_DATE=NOW(),MOD_BY='".session()->get('idp')."' where IDXBILL ='".$this->request->getGet('idxb')."' limit 1"); 
			echo 'ok';
		}
	}

	public function set_batal() {
    $id = $this->request->getPost('kode');
    $this->mreg->billing_trx_batal($id);
  }

  public function set_lunas() {
    $id = $this->request->getPost('kode');
    $this->mreg->billing_trx_lunas($id);
  }

	public function proses_cek() {
		$data['content_title'] ='Billing Cek';
		$data['add_js'] = '';
		return view($this->vfolder.'billrajal_prosescek_view',$data);
	}

	public function input_tindakan_rajal() {
		$data['content_title'] ='Input Tindakan Rajal';
		$data['add_js'] = '';
		return view($this->vfolder.'input_tindakan_rajal_view',$data);
	}

	//e : Bill Rawat Jalan

	//s : Bill Rawat Inap
	public function billrawatinap() {
		$menuid = 106;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Bill Rawat Inap';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'bill_ranap_view', $data);
	}

	public function pasien_getdata_billranap()
	{
		$tbl = "t_admission a";
		$column_order = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		$column_search = ['a.TGL_MASUKRS_AWAL','b.NOMR','a.NORAWAT','b.NAMA','a.DOKTERPJ','b.ALAMAT','b.TGLLAHIR','e.NAMA','c.NAMA'];
		$order = ['f.TGL_MASUKRS ' => 'DESC'];
		$addwhere = ['a.STATUSID!=' => '0','f.STATUSID!=' => '0'];
		if ($this->request->getPost()) {
			$lists = $this->mranap->get_dt_ranap($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
			
				$btn_act1 = '<a href="'.base_url().'pembayaran/billranap_proses?idp='.$arow->IDXPASIEN.'&idx='.$arow->IDXDAFTAR.'" class="btn btn-primary btn-sm" type="button" title="Billing Ranap">
				Proses </a>';
			
				if($arow->IDKECAMATAN!='') {
					$qkec = $this->mapp->qkecamatan($arow->IDKECAMATAN);
					if ($qkec->getNumRows() > 0) {
						$rkec = $qkec->getResultArray();
						$namakecamatan = 'Kec. '.@$rkec[0]['NAMAKECAMATAN'];
					} else {
						$namakecamatan = '';
					}
				}        

				if  ($arow->IS_TITIPAN==1) {
					$titipan = '<span class="badge bg-success">Titipan</span>';
				} else {
					$titipan = '';
				}
				//$kunjungan_color = ($arow->kunjungan=='Lama')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = $btn_act1;
				$row[2] = $arow->NOMR;
				$row[3] =  $arow->TITLE.' '.html_decode($arow->namapasien).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span><br>'.$titipan;
				$row[4] =  $arow->ALAMAT.' '.@$namakecamatan ;
				$row[5] =  dateformatindo($arow->TGLLAHIR,71);
				$row[6] = $arow->carabayar.' / '.$arow->kelas_asal;
				$row[7] = dateformatindo($arow->TGL_MASUKRS_AWAL,92);
				$row[8] = dateformatindo($arow->TGL_MASUKRS,92);
				$row[9] = date_empty_1970($arow->TGL_KELUARRS);
				$row[10] = $arow->namakamar.' / '.$arow->NOTT;
				$row[11] = '';
			
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mranap->count_all_ranap($tbl, $addwhere),
				"recordsFiltered" => $this->mranap->count_filtered_ranap($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function billranap_proses() {
		$data['menuid'] = $menuid =  106;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Tagihan Rawat Inap';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'bill_ranap_proses_view', $data);
	}

	public function print_kwitansi_bank_ranap() {
		$data['menuid'] = $menuid =  106;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Print Kwitansi Bank Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'print_kwitansi_bank_ranap_view', $data);
	}

	public function print_kwitansi_bayar_ranap() {
		$data['menuid'] = $menuid =  106;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Print Kwitansi Bayar Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'print_kwitansi_bayar_ranap_view', $data);
	}

	public function print_kwitansi_kategori_ranap() {
		$data['menuid'] = $menuid =  106;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Print Kwitansi Per Kategori Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'print_kwitansi_kategori_ranap_view', $data);
	}

	/**
	 * Jumlahkan baris billing (harga * qty) + keringanan, dengan validasi nilai.
	 * ponytail: validasi cukup tolak nilai negatif/non-numerik; tambah cek per-tarif kalau audit butuh detail.
	 */
	private function sumBillingRows(array $rows, $label)
	{
		$total = 0;
		$keringanan = 0;
		foreach ($rows as $row) {
			$harga = $row['harga'] ?? null;
			$qty = $row['QTY'] ?? null;
			$potongan = $row['KERINGANAN'] ?? 0;
			if (!is_numeric($harga) || !is_numeric($qty) || !is_numeric($potongan)) {
				throw new \UnexpectedValueException('Nilai billing tidak lengkap pada kategori ' . $label);
			}
			if ($harga < 0 || $qty < 0 || $potongan < 0) {
				throw new \UnexpectedValueException('Nilai billing negatif pada kategori ' . $label);
			}
			$total += $harga * $qty;
			$keringanan += $potongan;
		}
		return ['total' => $total, 'keringanan' => $keringanan, 'jumlah_item' => count($rows)];
	}

	private function kategoriByGroup($idp, $norawat, $groups, $label, $method = 'qbillranap_by_group')
	{
		return $this->sumBillingRows($this->mreg->{$method}($idp, $norawat, $groups)->getResultArray(), $label);
	}

	private function kategoriByEclaim($idp, $norawat, $eclaim, $label)
	{
		$sql = "SELECT b.TARIFRS AS harga, b.QTY, b.KERINGANAN
			FROM t_billing_detail b
			LEFT JOIN m_tarif c ON c.ID = b.IDTARIF
			WHERE b.IDXPASIEN = ? AND b.NORAWAT = ? AND b.STATUS != 'BATAL'
			AND b.JENIS_LAYANAN = '4' AND c.ID_KELOMPOK_EKLAIM = ?";
		return $this->sumBillingRows($this->db->query($sql, [$idp, $norawat, $eclaim])->getResultArray(), $label);
	}

	private function totalFarmasi($sql)
	{
		$val = $this->dbfarmasi->query($sql)->getRow()->total ?? 0;
		return is_numeric($val) ? (float) $val : 0;
	}

	/**
	 * GET pembayaran/kategori_ranap_getdata?idp=..&norawat=..
	 * Mengembalikan total tiap kategori kwitansi ranap secara terpisah.
	 */
	public function kategori_ranap_getdata()
	{
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return $this->response->setStatusCode(401)->setJSON(['error' => 'Belum login']);
		}

		$idp = trim((string) $this->request->getGet('idp'));
		$norawat = trim((string) $this->request->getGet('norawat'));
		if ($idp === '' || $norawat === '' || !ctype_digit($idp)) {
			return $this->response->setStatusCode(422)->setJSON(['error' => 'Parameter idp dan norawat tidak valid']);
		}

		$rpx = $this->mranap->get_pasien_ranap_2($idp, $norawat)->getRowArray();
		if (empty($rpx)) {
			return $this->response->setStatusCode(404)->setJSON(['error' => 'Data pasien ranap tidak ditemukan']);
		}
		$idxpasien = $rpx['IDXPASIEN'];
		$idxdaftar = $rpx['IDXDAFTAR'];

		try {
			$kategori = [
				'rawat_jalan' => $this->sumBillingRows($this->mreg->qbillrajal_1($idxpasien, $norawat)->getResultArray(), 'rawat_jalan'),
				'visite_konsultasi' => $this->kategoriByGroup($idxpasien, $norawat, '13,14,28', 'visite_konsultasi'),
				'penunjang_lab' => $this->kategoriByGroup($idxpasien, $norawat, '15,35', 'penunjang_lab'),
				'penunjang_radiologi' => $this->kategoriByGroup($idxpasien, $norawat, '19,20,21,37', 'penunjang_radiologi', 'qbillranap_by_group_1'),
				'penunjang_pa' => $this->kategoriByGroup($idxpasien, $norawat, '34,36', 'penunjang_pa'),
				'tindakan_operasi' => $this->kategoriByGroup($idxpasien, $norawat, '10', 'tindakan_operasi'),
				'tindakan_non_operasi' => $this->kategoriByGroup($idxpasien, $norawat, '11', 'tindakan_non_operasi'),
				'administrasi' => $this->kategoriByGroup($idxpasien, $norawat, '2,3', 'administrasi', 'qbillranap_by_group_1'),
				'lain_lain' => $this->kategoriByGroup($idxpasien, $norawat, '2,3,4,10,11,13,14,15,19,20,21,28,34,35,36,37', 'lain_lain', 'qbillranap_by_group_lain'),
				'tindakan_keperawatan' => $this->kategoriByEclaim($idxpasien, $norawat, 6, 'tindakan_keperawatan'),
			];

			// Tindakan keperawatan (eklaim 6) adalah subset kelompok 11, keluarkan agar tidak dobel
			$kategori['tindakan_non_operasi']['total'] -= $kategori['tindakan_keperawatan']['total'];
			$kategori['tindakan_non_operasi']['keringanan'] -= $kategori['tindakan_keperawatan']['keringanan'];

			// Akomodasi: kamar operasi (IDRUANG=10) tidak ditagihkan di kategori perawatan
			$akomodasi_rows = [];
			$deposit = 0;
			foreach ($this->mreg->qbillranap_akomodasi($idxpasien, $norawat)->getResultArray() as $row) {
				$deposit = is_numeric($row['DEPOSIT'] ?? null) ? (float) $row['DEPOSIT'] : $deposit;
				if ((string) ($row['IDRUANG'] ?? '') === '10') continue;
				$akomodasi_rows[] = $row;
			}
			$kategori['akomodasi'] = $this->sumBillingRows($akomodasi_rows, 'akomodasi');

			// Farmasi per subkategori (5.1 - 5.4 pada format kwitansi)
			$w = "IDXPASIEN='" . $this->dbfarmasi->escapeString($idxpasien) . "' AND NORAWAT='" . $this->dbfarmasi->escapeString($norawat) . "' AND STATUS!='retur'";
			$kategori['obat_depo_iko'] = ['total' => $this->totalFarmasi("SELECT SUM(TOTAL-TOTAL_RETUR) total FROM t_billing_obat WHERE $w AND IDDEPO=8 AND ISOBAT=1"), 'keringanan' => 0];
			$kategori['alkes'] = ['total' => $this->totalFarmasi("SELECT SUM(TOTAL) total FROM t_billing_obat WHERE $w AND TOTAL_ALKES>0"), 'keringanan' => 0];
			$kategori['obat_resep'] = ['total' => $this->totalFarmasi("SELECT SUM(TOTAL-TOTAL_RETUR) total FROM t_billing_obat WHERE $w AND ISOBAT=1 AND NORESEP IS NOT NULL AND NORESEP!=''"), 'keringanan' => 0];
			$kategori['obat_injeksi'] = ['total' => $this->totalFarmasi("SELECT SUM(d.TOTAL) total FROM t_billing_obat_detail d JOIN t_billing_obat b ON d.ID_BILLING_OBAT=b.ID JOIN f_obat o ON d.ID_OBAT=o.ID WHERE b.IDXPASIEN='" . $this->dbfarmasi->escapeString($idxpasien) . "' AND b.NORAWAT='" . $this->dbfarmasi->escapeString($norawat) . "' AND b.STATUS!='retur' AND o.IDBENTUK=3"), 'keringanan' => 0];

			$total_obat = 0;
			foreach ($this->mreg->qobat_apotik_1($idxpasien, $idxdaftar)->getResultArray() as $r) {
				$total_obat += (float) ($r['TOTAL'] ?? 0) - (float) ($r['TOTAL_RETUR'] ?? 0);
			}
			$kategori['obat_total'] = ['total' => $total_obat, 'keringanan' => 0];

			$total_bmhp = 0;
			foreach ($this->mreg->qobat_apotik_2($idxpasien, $idxdaftar)->getResultArray() as $r) {
				$total_bmhp += (float) ($r['TOTAL'] ?? 0) - (float) ($r['TOTAL_RETUR'] ?? 0);
			}
			$kategori['bmhp_alkes'] = ['total' => $total_bmhp, 'keringanan' => 0];
		} catch (\UnexpectedValueException $e) {
			return $this->response->setStatusCode(422)->setJSON(['error' => $e->getMessage()]);
		}

		$total_biaya = 0;
		$total_keringanan = 0;
		foreach ($kategori as $nama => $nilai) {
			if (!is_numeric($nilai['total']) || $nilai['total'] < 0) {
				return $this->response->setStatusCode(422)->setJSON(['error' => 'Total kategori tidak valid', 'kategori' => $nama]);
			}
			if ($nama === 'obat_depo_iko' || $nama === 'alkes' || $nama === 'obat_resep' || $nama === 'obat_injeksi') continue; // subkategori dari obat_total
			$total_biaya += $nilai['total'];
			$total_keringanan += $nilai['keringanan'];
		}

		$rb = $this->db->query("select BAYAR_ADMIN_BANK_RANAP from t_billing where NORAWAT='" . $this->db->escapeString($norawat) . "' limit 1")->getRow();
		$admin_bank = (float) ($rb->BAYAR_ADMIN_BANK_RANAP ?? 0);

		return $this->response->setJSON([
			'idp' => $idp,
			'idxpasien' => $idxpasien,
			'norawat' => $norawat,
			'kategori' => $kategori,
			'rekap' => [
				'total_biaya' => $total_biaya,
				'total_keringanan' => $total_keringanan,
				'deposit' => $deposit,
				'admin_bank' => $admin_bank,
				'total_bayar' => $total_biaya - ($total_keringanan + $deposit) + $admin_bank,
			],
		]);
	}

	public function cetak_kwitansi_kategori_ranap_dot() {
		$data['menuid'] = $menuid =  106;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Cetak Kwitansi Per Kategori Ranap Dot Matrix';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'cetak_kwitansi_kategori_ranap_dot_view', $data);
	}

	public function print_kwitansi_sementara_ranap() {
		$data['menuid'] = $menuid =  106;
		$data['current'] = $current = 81;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $current)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Print Kwitansi Sementara Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		return view($this->vfolder.'print_kwitansi_sementara_ranap_view', $data);
	}

	public function input_tindakan_ranap() {
		$data['content_title'] ='Input Tindakan Ranap';
		$data['add_js'] = '';
		return view($this->vfolder.'input_tindakan_ranap_view',$data);
	}
	//e : Bill Rawat Inap

	

	//s : Deposit Ranap
	public function depositrawatinap() {
		$menuid = 108;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Deposit Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'deposit_ranap_view', $data);
	}

	public function pasien_getdata_deposit()
	{
		$this->mdt = new Mdt_reg();
		$tbl = "t_admission a";
		$column_order = ['b.NOMR','b.NAMA','b.ALAMAT','b.TGLLAHIR','c.NAMA','a.TGL_MASUKRS_AWAL','a.TGL_KELUARRS','e.NAMA','a.NOTT'];
		$column_search = ['b.NOMR','b.NAMA','b.ALAMAT','b.TGLLAHIR','c.NAMA','a.TGL_MASUKRS_AWAL','a.TGL_KELUARRS','e.NAMA','a.NOTT'];
		$order = ['a.TGL_MASUKRS_AWAL' => 'DESC'];
		$addwhere = ['a.STATUSID!=' => '0'];
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_deposit($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
			
				$btn_act1 = '<br><a class="btn btn-success btn-sm" id="formdeposit" onClick="popUp(\''.base_url().'pembayaran/tambahdeposit?ida='.$arow->ID_ADMISSION.'&norawat='.$arow->NORAWAT.'&depo='.$arow->DEPOSIT.'\')">Deposit</a>';
				if ($arow->PEMBERI_DEPO!='') { 
					$btn_act1 .= '<br><a class="btn btn-default btn-sm" id="formdeposit" onClick="popUp(\''.base_url().'pembayaran/cetak_deposit_ranap?ida='.$arow->ID_ADMISSION.'&norawat='.$arow->NORAWAT.'&depo='.$arow->DEPOSIT.'\')">Cetak Kwitansi Deposit</a>';
				}     
				if($arow->IDKECAMATAN!='') {
					$qkec = $this->mapp->qkecamatan($arow->IDKECAMATAN);
					if ($qkec->getNumRows() > 0) {
						$rkec = $qkec->getResultArray();
						$namakecamatan = 'Kec. '.@$rkec[0]['NAMAKECAMATAN'];
					} else {
						$namakecamatan = '';
					}
				}        

				if  ($arow->IS_TITIPAN==1) {
					$titipan = '<span class="badge bg-success">Titipan</span>';
				} else {
					$titipan = '';
				}
				//$kunjungan_color = ($arow->kunjungan=='Lama')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = $arow->NOMR;
				$row[2] =  $arow->TITLE.' '.html_decode($arow->namapasien).' &nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span><br>'.$titipan;
				$row[3] =  $arow->ALAMAT.' '.$namakecamatan ;
				$row[4] =  dateformatindo($arow->TGLLAHIR,71);
				$row[5] = $arow->carabayar.' / '.$arow->KELAS_ASAL;
				$row[6] = dateformatindo($arow->TGL_MASUKRS_AWAL,92);
				$row[7] = date_empty_1970($arow->TGL_KELUARRS);
				$row[8] = $arow->namakamar;
				$row[9] = $arow->NOTT;
				$row[10] = numformat($arow->DEPOSIT).$btn_act1;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_deposit($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_deposit($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}


	public function tambahdeposit() {
		$menuid = 108;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Deposit Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'tambahdeposit_view', $data);
	}
	

	public function proses_deposit_ranap() {
		//update t_bayarrajal
		if($this->request->getGet('ida') && $this->request->getGet('idp')){
		$fpost =$this->request->getPost();
		//insert t_deposit_ranap
		$data_ins = array(
		'ID_ADMISSION'=>$this->request->getGet('ida'),
		'IDXPASIEN'=>$this->request->getGet('idp'),
		'IDXDAFTAR'=>@$fpost['idx'],
		'TGLBAYAR'=>@$fpost['tglbayar'],
		'NORAWAT'=>@$fpost['nobill'],
		'DEPOSIT'=>trim(@$fpost['deposit']),
		'PEMBERI_DEPO'=>trim(@$fpost['terimadari']),
		'PENERIMA_DEPO'=>trim(@$fpost['petugaspenerima']),
		'CREATED_BY'=>session()->get('idp'),
		'CREATED_DATE'=>datenow()
		);
		/*print_r($data_ins);
		exit;*/

		$this->db->table('t_deposit_ranap')->insert($data_ins);
		
		//get total deposit
		$qsum = $this->db->query("select SUM(DEPOSIT) totdep from t_deposit_ranap where NORAWAT='".@$fpost['nobill']."' and STATUSID=1");
		$rsum=$qsum->getResultArray();
		$totdep = @$rsum[0]['totdep'];
		
		//update deposit di t_bayarranap
		$sql = $this->db->query("update t_billing set DEPOSIT='".$totdep."',PEMBERI_DEPO='".trim(@$fpost['terimadari'])."' where NORAWAT='".@$fpost['nobill']."' limit 1"); 
		
		echo 'ok';
		}
	}
		
	public function deposit_delete() {
		if ($this->request->getPost('kode')) :	
			$data_upd = array(
			'MOD_BY'=>session()->get('idp'),
			'MOD_DATE'=>datenow(),
			'STATUSID'=>0
			);

			$this->db->table('t_deposit_ranap')->where('ID', $this->request->getPost('kode'))->update($data_upd);
				
			//get total deposit
			$qsum = $this->db->query("select SUM(DEPOSIT) totdep from t_deposit_ranap where NORAWAT='".$this->request->getPost('nobill')."' and STATUSID=1");
			$rsum=$qsum->getResultArray();
			$totdep = @$rsum[0]['totdep'];
		
			//update deposit di t_bayarranap
			$sql = $this->db->query("update t_billing set DEPOSIT='".$totdep."' where NORAWAT='".$this->request->getPost('nobill')."' limit 1"); 	
				
			echo 'ok';	
		endif;
	}
		
	public function cetak_deposit_ranap() {
		$menuid = 108;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Deposit Ranap';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
	
		$data['add_js'] = '';
		return view($this->vfolder.'cetak_deposit_ranap_view',$data);
	}

	//e : Deposit Ranap

	//s : Hutang pasien
	public function hutangpasien() {
		$menuid = 248;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Hutang Pasien';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		$data['add_js'] .= $this->lapp->js_dt_set('pembayaran/pasien_getdata_hutang', 6);
		$data['add_js'] .= $this->lapp->js_dt_del(base_url('pembayaran/hutangpasien_del'));
		$data['add_js'] .= $this->lapp->js_post_validasi(base_url('pembayaran/hutangpasien_save'));
		
		return view($this->vfolder.'hutang_pasien_view', $data);
	}

	public function pasien_getdata_hutang()
	{
		$this->mdt = new Mdt();
		$tbl = "t_hutang_pasien a";
		$column_order = ['a.NOMR', 'b.NAMA','b.TGLLAHIR','b.ALAMAT','a.HUTANG','a.KETERANGAN'];
		$column_search = ['a.NOMR', 'b.NAMA','b.TGLLAHIR','b.ALAMAT','a.HUTANG','a.KETERANGAN'];
		$order = ['b.NAMA' => 'asc'];
		$addwhere = ['a.STATUSID' => '1'];
		$select_field = 'a.*,b.NAMA,b.JENISKELAMIN,b.TGLLAHIR,b.ALAMAT';
		$tbl_join ='m_pasien b';
		$join_on = 'trim(a.NOMR)=trim(b.NOMR)';
		
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = $arow->NOMR;
				$row[2] = html_decode($arow->NAMA).'&nbsp;  <span class="badge bg-primary">'.$arow->JENISKELAMIN.'</span>';
				$row[3] = dateformatindo($arow->TGLLAHIR,71);
				$row[4] = $arow->ALAMAT;
				$row[5] = numformat($arow->HUTANG);
				$row[6] = $arow->KETERANGAN;
				$btn_act = '<a href="?mod=edit&id=' . enc_dec(1, $arow->ID) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a> 
				  <a href="#" id="btndel" kode="' . enc_dec(1, $arow->ID) . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a> ';
				$row[7] = $btn_act;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_join2($tbl,$select_field,$tbl_join,$join_on,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function hutangpasien_save() {
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mreg->hutangpasien_upd($id);
			} else {
				$this->mreg->hutangpasien_insert();
			}
			
		}
	
  }

		public function hutangpasien_save_1() {
		if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtID'));
			if ($id != '') {
				$this->mreg->hutangpasien_upd($id);
			} else {
				$this->mreg->hutangpasien_insert();
			}
			echo pesan_sukses();
			// session()->setFlashdata('msg', 'save data success');
			// return redirect()->to(base_url('pembayaran/input_hutang?idp='.$this->request->getPost('txtidp').'&nomr='.trim($this->request->getPost('txtnorm')).'&nama='.trim($this->request->getPost('txtnama')).''));
		}
	
  }

   public function hutangpasien_del() {
		$id = enc_dec(2, $this->request->getPost('kode'));
		$this->mreg->hutangpasien_del($id);
   }

	 public function input_hutang() {
		
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		$data['content_title'] = 'Input Hutang Pasien';
		$data['add_js'] = "";
		
		return view($this->vfolder.'input_hutang_pasien_view', $data);
	}
	//e : Hutang Pasien
	

	//s : Rekap baru per petugas dan shift
	private function rekapFilters()
	{
		$awal = $this->request->getPost('tgl1') ?: date('d-m-Y 00:00:00');
		$akhir = $this->request->getPost('tgl2') ?: date('d-m-Y 23:59:59');
		$tgl1 = date_saveto_db($awal);
		$tgl2 = date_saveto_db($akhir);
		return [$tgl1, $tgl2, $this->request->getPost('petugas'), $this->request->getPost('penjamin')];
	}

	private function rekapJenisWhere($jenis, $alias = 'b')
	{
		if ((int) $jenis === 4) {
			return "EXISTS (SELECT 1 FROM t_billing_detail d WHERE d.NORAWAT={$alias}.NORAWAT AND d.JENIS_LAYANAN=4 AND d.STATUS<>'BATAL')";
		}
		return "EXISTS (SELECT 1 FROM t_billing_detail d WHERE d.NORAWAT={$alias}.NORAWAT AND d.JENIS_LAYANAN IN (2,3) AND d.STATUS<>'BATAL') AND NOT EXISTS (SELECT 1 FROM t_billing_detail ri WHERE ri.NORAWAT={$alias}.NORAWAT AND ri.JENIS_LAYANAN=4 AND ri.STATUS<>'BATAL')";
	}

	private function rekapBaris($jenis)
	{
		[$tgl1, $tgl2, $petugas, $penjamin] = $this->rekapFilters();
		$builder = $this->db->table('t_billing b')
			->select("b.IDPETUGAS petugas_id, CONCAT(COALESCE(e.FIRSTNAME,''),' ',COALESCE(e.LASTNAME,'')) petugas, COALESCE(b.SHIFT,1) SHIFT, COUNT(*) transaksi, COUNT(DISTINCT b.IDXPASIEN) pasien, SUM(b.JMLBAYAR + COALESCE(b.TOTALKERINGANAN,0)) total_tagihan, SUM(COALESCE(b.TOTALKERINGANAN,0)) total_keringanan, SUM(CASE WHEN b.BAYAR_DENGAN_CARA='Cash/Tunai' THEN b.JMLBAYAR ELSE 0 END) tunai, SUM(CASE WHEN b.BAYAR_DENGAN_CARA<>'Cash/Tunai' OR b.BAYAR_DENGAN_CARA IS NULL THEN b.JMLBAYAR ELSE 0 END) non_tunai, SUM(COALESCE(b.DEPOSIT,0)) deposit, SUM((b.JMLBAYAR + COALESCE(b.TOTALKERINGANAN,0)) - COALESCE(b.TOTALKERINGANAN,0)) grand_total")
			->join('employees e', 'e.ID=b.IDPETUGAS', 'left')
			->where('b.LUNAS', 1)->where('b.STATUS', 'SELESAI')->where('b.IDPETUGAS IS NOT NULL', null, false)
			->where($this->rekapJenisWhere($jenis), null, false)
			->where("TIMESTAMP(b.TGLBAYAR,b.JAMBAYAR) >=", $tgl1)
			->where("TIMESTAMP(b.TGLBAYAR,b.JAMBAYAR) <=", $tgl2)
			->groupBy('b.IDPETUGAS, COALESCE(b.SHIFT,1)');
		if ($petugas) $builder->where('b.IDPETUGAS', $petugas);
		if ($penjamin) $builder->where('b.CARABAYAR', $penjamin);
		return $builder->get()->getResultArray();
	}

	private function rekapView($jenis)
	{
		$menuid = $jenis == 3 ? 752 : 753;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) return redirect()->to('/login');
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) return redirect()->to(base_url('warning/alert/2'));
		$data = ['content_title' => $jenis == 3 ? 'Rekap Petugas Rawat Jalan' : 'Rekap Petugas Rawat Inap', 'menunav' => $this->lapp->menu_navigation(81), 'breadcrumb' => $this->lapp->breadcrumb($menuid), 'add_js' => '', 'jenis' => $jenis];
		return view($this->vfolder . ($jenis == 3 ? 'new_rekap_rajal_view' : 'new_rekap_ranap_view'), $data);
	}

	public function rekaprajalnew() { return $this->rekapView(3); }
	public function rekapranapnew() { return $this->rekapView(4); }

	public function newrekap_getdata($jenis = 3)
	{
		return $this->response->setJSON(['data' => $this->rekapBaris((int) $jenis)]);
	}

	public function newrekap_itemdetail($jenis = 3)
	{
		$billId = $this->request->getPost('id');
		if (!is_numeric($billId)) return $this->response->setJSON(['data' => []]);
		$billing = $this->db->table('t_billing')->select('ID,NORAWAT,IDXDAFTAR')->where('ID', (int) $billId)->where('LUNAS', 1)->where('STATUS', 'SELESAI')->get()->getRowArray();
		if (!$billing) return $this->response->setJSON(['data' => []]);
		$items = $this->db->table('t_billing_detail d')
			->select("'TINDAKAN' jenis,t.NAMA_TARIF nama_item,d.QTY,d.TARIFRS tarif,(d.QTY*d.TARIFRS)-COALESCE(d.KERINGANAN,0) subtotal,d.KERINGANAN,d.STATUS")
			->join('v_tarif_aktif t','t.ID=d.IDTARIF','left')->where('d.NORAWAT',$billing['NORAWAT'])->where('d.STATUS','LUNAS')->get()->getResultArray();
		$obat = $this->dbfarmasi->query("SELECT 'OBAT' jenis,COALESCE(d.NAMA_OBAT,'Obat') nama_item,d.JUMLAH QTY,d.HARGA tarif,d.TOTAL subtotal,0 KERINGANAN,bo.STATUS FROM t_billing_obat bo LEFT JOIN t_billing_obat_detail d ON d.ID_BILLING_OBAT=bo.ID WHERE bo.IDXDAFTAR=? AND bo.STATUS IN ('final','ambil')", [$billing['IDXDAFTAR']])->getResultArray();
		return $this->response->setJSON(['data' => array_merge($items, $obat)]);
	}

	public function newrekap_detail($jenis = 3)
	{
		[$tgl1, $tgl2, $petugas, $penjamin] = $this->rekapFilters();
		$shift = (int) $this->request->getPost('shift');
		$builder = $this->db->table('t_billing b')
			->select("b.ID,b.NORAWAT,b.IDXDAFTAR,TIMESTAMP(b.TGLBAYAR,b.JAMBAYAR) waktu,p.NOMR,p.NAMA namapasien,cb.NAMA penjamin,b.BAYAR_DENGAN_CARA,b.BAYAR_NAMA_BANK,(b.JMLBAYAR + COALESCE(b.TOTALKERINGANAN,0)) total_tagihan,COALESCE(b.TOTALKERINGANAN,0) TOTALKERINGANAN,COALESCE(b.DEPOSIT,0) DEPOSIT,((b.JMLBAYAR + COALESCE(b.TOTALKERINGANAN,0)) - COALESCE(b.TOTALKERINGANAN,0)) grand_total,b.STATUS")
			->join('m_pasien p','p.ID=b.IDXPASIEN','left')
			->join('m_carabayar cb','cb.ID=b.CARABAYAR','left')
			->where('b.LUNAS',1)->where('b.STATUS','SELESAI')->where('b.IDPETUGAS',$petugas)
			->where('COALESCE(b.SHIFT,1)', $shift)
			->where("TIMESTAMP(b.TGLBAYAR,b.JAMBAYAR) >=",$tgl1)
			->where("TIMESTAMP(b.TGLBAYAR,b.JAMBAYAR) <=",$tgl2)
			->where($this->rekapJenisWhere($jenis),null,false)
			->orderBy('b.TGLBAYAR','desc')->orderBy('b.JAMBAYAR','desc');
		if ($penjamin) $builder->where('b.CARABAYAR',$penjamin);
		return $this->response->setJSON(['data'=>$builder->get()->getResultArray()]);
	}
	//e : Rekap baru per petugas dan shift

	//s : Laporan pendapatan per komponen
	public function rekappendapatan()
	{
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) return redirect()->to('/login');
		$data = ['content_title' => 'Laporan Pendapatan Per Komponen', 'menunav' => $this->lapp->menu_navigation(81), 'breadcrumb' => '', 'add_js' => ''];
		return view($this->vfolder . 'rekap_pendapatan_view', $data);
	}

	public function pendapatan_getdata()
	{
		$req = $this->request;
		$tgl1 = substr(date_saveto_db($req->getPost('tgl1') ?: date('d-m-Y 00:00:00')), 0, 10);
		$tgl2 = substr(date_saveto_db($req->getPost('tgl2') ?: date('d-m-Y 23:59:59')), 0, 10);
		$jenis = $req->getPost('jenis');
		$penjamin = (int) $req->getPost('penjamin');
		$srch = $req->getPost('search');
		$cari = trim((string) (is_array($srch) ? ($srch['value'] ?? '') : ''));
		$start = (int) ($req->getPost('start') ?? 0);
		$length = (int) ($req->getPost('length') ?? 50);
		if ($length < 1) $length = 50;

		$jns = "CASE WHEN d.JENIS_LAYANAN=4 THEN 'RI' ELSE 'RJ' END";
		$net = "(d.QTY*d.TARIFRS)-COALESCE(d.KERINGANAN,0)";
		$prwt = "(d.PERAWAT IS NOT NULL AND d.PERAWAT<>0)";
		$grp = function ($ids) use ($net, $prwt) {
			return "SUM(CASE WHEN NOT {$prwt} AND t.ID_KELOMPOK IN ({$ids}) THEN {$net} ELSE 0 END)";
		};
		$dipakai = '7,8,13,14,28,29,11,10,4,41,15,35,34,36,19,20,21,37,2,3,5,22';
		$kolomsql = $grp('7,8,13,14,28,29') . " visite,"
			. $grp('11') . " tindakan_nonop,"
			. $grp('10') . " tindakan_op,"
			. $grp('4,41') . " hp,"
			. $grp('15,35') . " lab,"
			. $grp('34,36') . " pa,"
			. $grp('19,20,21,37') . " foto,"
			. $grp('2,3,5') . " adm,"
			. $grp('22') . " fisio,"
			. "SUM(CASE WHEN {$prwt} THEN {$net} ELSE 0 END) dres,"
			. "SUM(CASE WHEN NOT {$prwt} AND (t.ID_KELOMPOK IS NULL OR t.ID_KELOMPOK NOT IN ({$dipakai})) THEN {$net} ELSE 0 END) lain,"
			. "SUM({$net}) total_tindakan";

		// filter dasar pada t_billing_detail
		$filter = function ($b) use ($jenis, $penjamin, $tgl1, $tgl2, $cari) {
			$b->where('d.STATUS', 'LUNAS')->where('d.TGL_BAYAR >=', $tgl1)->where('d.TGL_BAYAR <=', $tgl2);
			if ($jenis == 'RI') $b->where('d.JENIS_LAYANAN', 4);
			if ($jenis == 'RJ') $b->whereIn('d.JENIS_LAYANAN', [2, 3]);
			if ($penjamin) $b->where('d.CARABAYAR', $penjamin);
			if ($cari !== '') $b->groupStart()->like('p.NOMR', $cari)->orLike('p.NAMA', $cari)->groupEnd();
			return $b;
		};

		// 1. data halaman
		$rows = $filter($this->db->table('t_billing_detail d')
			->select("d.IDXDAFTAR, {$jns} jenis, d.CARABAYAR idcb, COALESCE(cb.NAMA,'-') carabayar, MIN(d.TGL_BAYAR) tglbayar, r.TGLREG tglreg, p.NOMR nomr, p.NAMA namapasien,
				CASE WHEN d.JENIS_LAYANAN=4 THEN COALESCE(rg.NAMA,'') ELSE COALESCE(po.NAMA,'') END unit,
				TRIM(CONCAT(COALESCE(NULLIF(CONCAT(dk.GELAR_DEPAN,'. '),'. '),''),COALESCE(dk.FIRSTNAME,''),' ',COALESCE(dk.LASTNAME,''),COALESCE(NULLIF(CONCAT(', ',dk.GELAR_BELAKANG),', '),''))) dokter,
				{$kolomsql}")
			->join('m_tarif t', 't.ID=d.IDTARIF', 'left')
			->join('t_pendaftaran r', 'r.IDXDAFTAR=d.IDXDAFTAR', 'left')
			->join('m_pasien p', 'p.ID=d.IDXPASIEN', 'left')
			->join('m_carabayar cb', 'cb.ID=d.CARABAYAR', 'left')
			->join('m_poly po', 'po.ID=r.KDPOLY', 'left')
			->join('m_ruang rg', 'rg.ID=d.IDRUANG', 'left')
			->join('employees dk', 'dk.ID=COALESCE(NULLIF(d.KDDOKTER,0),r.DPJP,r.KDDOKTER)', 'left'))
			->groupBy("d.IDXDAFTAR, {$jns}, d.CARABAYAR")
			->orderBy('tglbayar', 'asc')->orderBy('d.IDXDAFTAR', 'asc')
			->limit($length, $start)->get()->getResultArray();

		// 2. semua baris hasil filter (untuk hitung total + jumlah baris), 1x query
		$sub = $filter($this->db->table('t_billing_detail d')
			->select("d.IDXDAFTAR, {$jns} jenis, d.CARABAYAR idcb, COALESCE(cb.NAMA,'-') carabayar, MIN(d.TGL_BAYAR) tglbayar, {$kolomsql}")
			->join('m_tarif t', 't.ID=d.IDTARIF', 'left')
			->join('m_pasien p', 'p.ID=d.IDXPASIEN', 'left')
			->join('m_carabayar cb', 'cb.ID=d.CARABAYAR', 'left'))
			->groupBy("d.IDXDAFTAR, {$jns}, d.CARABAYAR")->getCompiledSelect();
		$perdaftar = $this->db->query($sub)->getResultArray();

		// 3. obat/alkes/injeksi/GA dari db farmasi, dibatasi periode yang sama
		$obat = [];
		$ids = array_unique(array_column($perdaftar, 'IDXDAFTAR'));
		if ($ids) {
			$in = implode(',', array_map('intval', $ids));
			$res = $this->dbfarmasi->query("SELECT bo.IDXDAFTAR, CASE WHEN bo.JENIS_RAWAT=4 THEN 'RI' ELSE 'RJ' END jenis,
					SUM(CASE WHEN COALESCE(bo.IDDEPO,0)=8 THEN od.TOTAL ELSE 0 END) ga,
					SUM(CASE WHEN COALESCE(bo.IDDEPO,0)<>8 AND fo.IDKATEGORI_BARANG=2 THEN od.TOTAL ELSE 0 END) alkes,
					SUM(CASE WHEN COALESCE(bo.IDDEPO,0)<>8 AND COALESCE(fo.IDKATEGORI_BARANG,0)<>2 AND fo.IDJENIS=7 THEN od.TOTAL ELSE 0 END) injeksi,
					SUM(CASE WHEN COALESCE(bo.IDDEPO,0)<>8 AND COALESCE(fo.IDKATEGORI_BARANG,0)<>2 AND COALESCE(fo.IDJENIS,0)<>7 THEN od.TOTAL ELSE 0 END) obat
				FROM t_billing_obat bo
				JOIN t_billing_obat_detail od ON od.ID_BILLING_OBAT=bo.ID
				LEFT JOIN f_obat fo ON fo.ID=od.KODE_OBAT
				WHERE bo.STATUS IN ('final','ambil') AND bo.IDXDAFTAR IN ({$in})
					AND DATE(bo.TGL_PENJUALAN) BETWEEN ? AND ?
				GROUP BY bo.IDXDAFTAR, jenis", [$tgl1, $tgl2])->getResultArray();
			foreach ($res as $o) $obat[$o['IDXDAFTAR'] . '-' . $o['jenis']] = $o;
		}

		// obat ditempel ke 1 baris cara bayar saja (tindakan terbesar) supaya tidak dobel
		$pemilik = [];
		foreach ($perdaftar as $d) {
			$kunci = $d['IDXDAFTAR'] . '-' . $d['jenis'];
			if (!isset($pemilik[$kunci]) || $d['total_tindakan'] > $pemilik[$kunci]['nilai']) {
				$pemilik[$kunci] = ['nilai' => $d['total_tindakan'], 'cb' => $d['idcb']];
			}
		}
		$ambilobat = function ($d) use ($obat, $pemilik) {
			$kunci = $d['IDXDAFTAR'] . '-' . $d['jenis'];
			if (!isset($obat[$kunci]) || ($pemilik[$kunci]['cb'] ?? null) != $d['idcb']) return null;
			return $obat[$kunci];
		};

		$kosong = ['ga' => 0, 'alkes' => 0, 'injeksi' => 0, 'obat' => 0];
		foreach ($rows as &$r) {
			$o = $ambilobat($r) ?? $kosong;
			foreach ($kosong as $k => $v) $r[$k] = $o[$k];
			$r['total_rs'] = $r['total_tindakan'] + $o['obat'] + $o['alkes'] + $o['injeksi'] + $o['ga'];
			$r['namapasien'] = html_decode($r['namapasien']);
			$r['tglreg'] = $r['tglreg'] ? date('d-m-Y', strtotime($r['tglreg'])) : '';
		}
		unset($r);

		// 4. total keseluruhan + pendapatan harian per cara bayar
		$kolomtindakan = ['visite', 'tindakan_nonop', 'tindakan_op', 'hp', 'lab', 'pa', 'foto', 'adm', 'fisio', 'dres', 'lain'];
		$totals = array_merge($kosong, array_fill_keys($kolomtindakan, 0), ['total_rs' => 0]);
		$harian = [];
		foreach ($perdaftar as $d) {
			$o = $ambilobat($d) ?? $kosong;
			foreach ($kosong as $k => $v) $totals[$k] += $o[$k];
			foreach ($kolomtindakan as $k) $totals[$k] += (float) $d[$k];
			$tot = $d['total_tindakan'] + $o['obat'] + $o['alkes'] + $o['injeksi'] + $o['ga'];
			$totals['total_rs'] += $tot;
			$tgl = $d['tglbayar'];
			$cb = $d['carabayar'];
			$harian[$tgl]['total'] = ($harian[$tgl]['total'] ?? 0) + $tot;
			$harian[$tgl]['cb'][$cb] = ($harian[$tgl]['cb'][$cb] ?? 0) + $tot;
		}

		ksort($harian);
		$listharian = [];
		foreach ($harian as $tgl => $h) {
			ksort($h['cb']);
			$tglfmt = date('d-m-Y', strtotime($tgl));
			foreach ($h['cb'] as $cb => $nilai) {
				$listharian[] = ['tgl' => $tglfmt, 'carabayar' => $cb, 'total' => $nilai, 'grand' => 0];
			}
			$listharian[] = ['tgl' => $tglfmt, 'carabayar' => 'TOTAL ' . $tglfmt, 'total' => $h['total'], 'grand' => 1];
		}

		return $this->response->setJSON([
			'draw' => (int) $req->getPost('draw'),
			'recordsTotal' => count($perdaftar),
			'recordsFiltered' => count($perdaftar),
			'data' => $rows,
			'totals' => $totals,
			'harian' => $listharian,
		]);
	}
	//e : Laporan pendapatan per komponen

	//s : Rekap per petugas
	public function rekapperpetugas() {
		return redirect()->to(base_url('pembayaran/rekaprajal'));
	}
	//e : Rekap Per petugas

	//s : Rekap petugas Rajal
	public function rekaprajal() {
		$menuid = 239;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Rekap Petugas Rawat Jalan';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'rekap_rajal_view', $data);
	}

	public function rekaprajal_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "t_billing_detail a";
		$column_order = [null,'a.MULAI', 'b.FIRSTNAME','e.NAMA_TARIF','g.NAMA','a.QTY','a.TARIFRS','a.TARIFRS','f.NAMA','f.NOMR','c.NAMA','d.NAMA','a.STATUS'];
		$column_search = ['a.MULAI', 'b.FIRSTNAME','e.NAMA_TARIF','g.NAMA','a.QTY','a.TARIFRS','f.NAMA','f.NOMR','c.NAMA','d.NAMA','a.STATUS'];
		$order = ['a.MULAI' => 'desc'];
		$addwhere = ['a.STATUS!=' => 'BATAL','a.CARABAYAR!= ' => '2'];
	
		
		// if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_rekaprajal($tbl,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$jml_tarif = $arow->TARIFRS * $arow->QTY;
				$nama_petugas = ($arow->CREATED_BY!='')?html_decode($this->simrs->get_nama_karyawan($arow->CREATED_BY)):'';
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = dateformatindo($arow->MULAI,92);
				$row[2] = $nama_petugas;
				$row[3] = $arow->NAMA_TARIF;
				$row[4] = $arow->namakelompok;
				$row[5] = $arow->QTY;
				$row[6] = $arow->TARIFRS;
				$row[7] = $jml_tarif;
				$row[8] = html_decode($arow->namapasien);
				$row[9] = $arow->NOMR;
				$row[10] = $arow->klinik;
				$row[11] = $arow->carabayar;
				$row[12] = $arow->STATUS;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_rekaprajal($tbl,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_rekaprajal($tbl,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// }
	}
	//e : Rekap petugas Rajal


	//s : Rekap petugas Ranap
	public function rekapranap() {
		$menuid = 240;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Rekap Petugas Rawat Inap';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'rekap_ranap_view', $data);
	}

	public function rekapranap_getdata()
	{
		$this->mdt = new Mdt();
		$tbl = "t_billing_detail a";
		$column_order = [null,'a.MULAI', 'b.FIRSTNAME','e.NAMA_TARIF','g.NAMA','a.QTY','a.TARIFRS','a.TARIFRS','f.NAMA','f.NOMR','c.NAMA','d.NAMA','a.STATUS'];
		$column_search = ['a.MULAI', 'b.FIRSTNAME','e.NAMA_TARIF','g.NAMA','a.QTY','a.TARIFRS','f.NAMA','f.NOMR','c.NAMA','d.NAMA','a.STATUS'];
		$order = ['a.MULAI' => 'desc'];
		$addwhere = ['a.STATUS!=' => 'BATAL','a.CARABAYAR!= ' => '2','h.STATUSID' => '2'];
	
		
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_rekapranap($tbl,$column_search,$column_order,$order,$addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				if ($arow->ID_KELOMPOK=='4') {
					$a = datediff_getday(@$arow->TGL_MASUKRS, @$arow->TGL_KELUARRS);
       		$qty = ($a<1)?1:$a;
				} else {
					$qty =  $arow->QTY;
				}
				$jml_tarif = $arow->TARIFRS * $qty;
				$nama_petugas = ($arow->CREATED_BY!='')?html_decode($this->simrs->get_nama_karyawan($arow->CREATED_BY)):'';
				$no++;
				$row = [];
				$row[0] = $no;
				$row[1] = dateformatindo($arow->MULAI,92);
				$row[2] = $nama_petugas;
				$row[3] = $arow->NAMA_TARIF;
				$row[4] = $arow->namakelompok;
				$row[5] = $qty;
				$row[6] = $arow->TARIFRS;
				$row[7] = $jml_tarif;
				$row[8] = html_decode($arow->namapasien);
				$row[9] = $arow->NOMR;
				$row[10] = $arow->kamar.' / '.$arow->NOTT;
				$row[11] = $arow->carabayar;
				$row[12] = $arow->STATUS;
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_rekapranap($tbl,$addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_rekapranap($tbl,$column_search,$column_order,$order,$addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}
	//e : Rekap petugas Ranap

	 /*s: cart bill add tindakan medik */
	public function cartbill_tmp_save() {
		$fpost = $this->request->getPost();
		$dokter	= @$fpost['dokter'];
		$idtarif= @$fpost['idtarif'];
		$nominal_tarif = @$fpost['nomtarif'];
		$idxdaftar= @$fpost['idxdaftar'];
		$idxpasien= @$fpost['idxpasien'];
		$norawat = @$fpost['norawat'];
		$ot = @$fpost['ot'];
		$qty = @$fpost['qty'];
		$tglinput = @$fpost['tglinput'];
	
		$sql=$this->db->query("select * from tmp_cartbayar where IP='".get_ip()."' and IDTARIF = '".$idtarif."' and IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."'");
		if($sql->getNumRows() > 0){
			$builder = $this->db->table('tmp_cartbayar');
			$builder->where('IDTARIF', $idtarif);
			$builder->where('IDXDAFTAR', $idxdaftar);
			$builder->where('IDXPASIEN', $idxpasien);
			$builder->where('IP', get_ip());
			$builder->update(array('QTY' => $sql->getRow()->QTY+$qty));

			//$this->db->query("update tmp_cartbayar set QTY=QTY+1 where IP='".get_ip()."' and IDTARIF='".$idtarif."' AND IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."'");
		}else{
			// $tarif	= $this->simrs->getTarif($idtarif);
			$data_ins = array(
				'IDXDAFTAR'=>$idxdaftar,
				'IDXPASIEN'=>$idxpasien,
				'NORAWAT' => $norawat,
				'IDTARIF' => $idtarif,
				'IP' => get_ip(),
				'QTY' => $qty,
				'KDPOLY' => @$fpost['poly'],
				'KDCARABAYAR' => @$fpost['carabayar'],
				'KDDOKTER' => $dokter,
				'UNIT' => @$fpost['poly'],
				'TARIF' => $nominal_tarif,
				'DISCOUNT' => '0',
				'TOTTARIF' => $nominal_tarif * $qty,
				'PERAWAT' => $ot,
				'TANGGAL' => $tglinput,
				'CREATED_DATE'=>datenow(),
				'CREATED_BY'=>session()->get('idp'),
				'JENIS_LAYANAN'=>3
			);
			$builder = $this->db->table('tmp_cartbayar');
			$builder->insert($data_ins);

			
		}	
	}

	public function cartbill_tmp_save_ranap() {
		$fpost = $this->request->getPost();
		$dokter	= @$fpost['dokter'];
		$idtarif= @$fpost['idtarif'];
		$nominal_tarif = @$fpost['nomtarif'];
		$idxdaftar= @$fpost['idxdaftar'];
		$idxpasien= @$fpost['idxpasien'];
		$norawat = @$fpost['norawat'];
		$ot = @$fpost['ot'];
		$qty = @$fpost['qty'];
		$tglinput = @$fpost['tglinput'];
	
		$sql=$this->db->query("select * from tmp_cartbayar where IP='".get_ip()."' and IDTARIF = '".$idtarif."' and IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."'");
		if($sql->getNumRows() > 0){
			$builder = $this->db->table('tmp_cartbayar');
			$builder->where('IDTARIF', $idtarif);
			$builder->where('IDXDAFTAR', $idxdaftar);
			$builder->where('IDXPASIEN', $idxpasien);
			$builder->where('IP', get_ip());
			$builder->update(array('QTY' => $sql->getRow()->QTY+$qty));

			//$this->db->query("update tmp_cartbayar set QTY=QTY+1 where IP='".get_ip()."' and IDTARIF='".$idtarif."' AND IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."'");
		}else{
			// $tarif	= $this->simrs->getTarif($idtarif);
			$data_ins = array(
				'IDXDAFTAR'=>$idxdaftar,
				'IDXPASIEN'=>$idxpasien,
				'NORAWAT' => $norawat,
				'IDTARIF' => $idtarif,
				'IP' => get_ip(),
				'QTY' => $qty,
				'IDRUANG' => @$fpost['idkamar'],
				'NOTT' => @$fpost['nott'],
				'KDCARABAYAR' => @$fpost['carabayar'],
				'KDDOKTER' => $dokter,
				'UNIT' => @$fpost['idkamar'],
				'TARIF' => $nominal_tarif,
				'DISCOUNT' => '0',
				'TOTTARIF' => $nominal_tarif * $qty,
				'PERAWAT' => $ot,
				'TANGGAL' => $tglinput,
				'CREATED_DATE'=>datenow(),
				'CREATED_BY'=>session()->get('idp'),
				'JENIS_LAYANAN'=>4
			);
			$builder = $this->db->table('tmp_cartbayar');
			$builder->insert($data_ins);

			
		}	
	}
		
	public function cartbill_tmp($idx,$idp) {
		$data['add_js'] = '';
		$data['idx'] = $idx;
		$data['idp'] = $idp;
		return view($this->vfolder.'cartbill_tmp_view',$data);
			
	}
		
	public function cartbill_tmp_batal() {
		$fpost = $this->request->getPost();
		$builder = $this->db->table('tmp_cartbayar');
		$builder->where('IDXBAYAR', @$fpost['idxbayar']);
		$builder->delete();
		
		$query	= $this->db->query('select a.IDXDAFTAR,a.IDXPASIEN,a.IDTARIF, a.QTY, a.IDXBAYAR, a.IDTARIF, a.KDPOLY, a.PERAWAT,b.NAMA_TARIF, a.TARIF as harga from tmp_cartbayar a left join 
		m_tarif b on a.IDTARIF = b.ID where a.IDXDAFTAR="'.@$fpost['idxdaftar'].'" and a.IDXPASIEN="'.@$fpost['idxpasien'].'" and a.IP="'.get_ip().'"');
		if($query->getNumRows() > 0):
			$i = 1;
			$total	= 0;
			echo '<table width="80%" class="table table-bordered table-hover table-striped">';
	echo '<thead><tr><th>No</th><th>Nama Tindakan</th><th>Harga</th><th>Qty</th><th>Aksi</th></tr></thead>';
	echo '<tbody>';
			foreach($query->getResultArray() as $data){
				echo '<tr><td>'.$i.'</td>
				<td>'.$data['NAMA_TARIF'].'</td>
				<td style="text-align:right;">'.numformat($data['harga'],2).'</td>
				<td style="text-align:center;">'.$data['QTY'].'</td>
				<td><button type="button" style="cursor:pointer;" class="batal btn btn-sm btn-danger" id="'.$data['IDXBAYAR'].'" idxdaftar="'.$data['IDXDAFTAR'].'" idxpasien="'.$data['IDXPASIEN'].'">Batal</button></td></tr>';
				$i++;
				$total = $total + ($data['harga'] * $data['QTY']);
			}
			echo '<tr><td colspan="2">Total</td><td style="text-align:right;">'.numformat($total,2).'</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
	
	echo '<tr><td colspan="5"><button norawat="'.$data['NORAWAT'].'" data-id="'.$data['IDXBAYAR'].'" idxdaftar="'.$data['IDXDAFTAR'].'" idxpasien="'.$data['IDXPASIEN'].'" type="button" name="simpan" style="cursor:pointer;" class="simpan btn btn-sm btn-primary" id="simpan">SIMPAN</button></td></tr>';
    echo '</tbody>';
	echo '</table>';
	endif;
			
	}
		
	public function cartbill_save_bayar() {
		$fpost = $this->request->getPost();
			
		$q = $this->db->query("select * from tmp_cartbayar where IDXDAFTAR='".@$fpost['idxdaftar']."' and IDXPASIEN='".@$fpost['idxpasien']."' and IP='".get_ip()."'");
			
		foreach ($q->getResultArray() as $row) :
			
			if ($row['KDCARABAYAR']=='2') {
				$status = 'LUNAS';
				$is_lunas = 1;
				$selesai = $row['TANGGAL'];
			} else {
				$status = 'BELUM';
				$is_lunas = 0;
				$selesai = '';
			}
		
		
		$data_ins = array('IDTARIF'=>$row['IDTARIF'],
			'IDXPASIEN'=>$row['IDXPASIEN'],
			'IDXDAFTAR'=>$row['IDXDAFTAR'],
			'KDPOLY'=>$row['KDPOLY'],
			'SHIFT'=>1,
			'PETUGAS_INPUT'=>session()->get('idp'),
			'NORAWAT'=>$row['NORAWAT'],
			'KDDOKTER'=>$row['KDDOKTER'],
			'PERAWAT'=>$row['PERAWAT'],
			'STATUS'=>$status,	
			'CARABAYAR'=>$row['KDCARABAYAR'],
			'UNIT'=>$row['UNIT'],
			'QTY'=>$row['QTY'],
			'TARIFRS'=>$row['TARIF'],
			'JENIS_LAYANAN'=>3,
			'TGL_BAYAR'=>date('Y-m-d',strtotime($row['TANGGAL'])),
			'SELESAI'=>$selesai
		);
		
		$builder = $this->db->table('t_billing_detail');
		$builder->set('MULAI',$row['TANGGAL']);
		$builder->set('CREATED_BY',session()->get('idp'));
		$builder->set('CREATED_DATE',datenow());
		
		// print_r($data_ins);
		// exit();
		$builder->insert($data_ins);

		$builder1 = $this->db->table('tmp_cartbayar');
		$builder1->where(array('IDXDAFTAR' => @$fpost['idxdaftar'], 'IDXPASIEN' => @$fpost['idxpasien'], 'IP' => get_ip()));
		$builder1->delete();
		
			
		endforeach;
		$this->mreg->upd_total_billing(@$fpost['idxpasien'],@$fpost['norawat']);
		
	}

	public function cartbill_save_bayar_ranap() {
		$fpost = $this->request->getPost();
			
		$q = $this->db->query("select * from tmp_cartbayar where IDXDAFTAR='".@$fpost['idxdaftar']."' and IDXPASIEN='".@$fpost['idxpasien']."' and IP='".get_ip()."'");
			
		foreach ($q->getResultArray() as $row) :
			
			if ($row['KDCARABAYAR']=='2') {
				$status = 'LUNAS';
				$is_lunas = 1;
				$selesai = $row['TANGGAL'];
			} else {
				$status = 'BELUM';
				$is_lunas = 0;
				$selesai = '';
			}
		
		
		$data_ins = array('IDTARIF'=>$row['IDTARIF'],
			'IDXPASIEN'=>$row['IDXPASIEN'],
			'IDXDAFTAR'=>$row['IDXDAFTAR'],
			'IDRUANG'=>$row['IDRUANG'],
			'NOTT'=>$row['NOTT'],
			'SHIFT'=>1,
			'PETUGAS_INPUT'=>session()->get('idp'),
			'NORAWAT'=>$row['NORAWAT'],
			'KDDOKTER'=>$row['KDDOKTER'],
			'PERAWAT'=>$row['PERAWAT'],
			'STATUS'=>$status,	
			'CARABAYAR'=>$row['KDCARABAYAR'],
			'UNIT'=>$row['UNIT'],
			'QTY'=>$row['QTY'],
			'TARIFRS'=>$row['TARIF'],
			'JENIS_LAYANAN'=>4,
			'TGL_BAYAR'=>date('Y-m-d',strtotime($row['TANGGAL'])),
		'SELESAI'=>$selesai
		);
		
		$builder = $this->db->table('t_billing_detail');
		$builder->set('MULAI',$row['TANGGAL']);
		$builder->set('CREATED_BY',session()->get('idp'));
		$builder->set('CREATED_DATE',datenow());
		
		// print_r($data_ins);
		// exit();
		$builder->insert($data_ins);

		$builder1 = $this->db->table('tmp_cartbayar');
		$builder1->where(array('IDXDAFTAR' => @$fpost['idxdaftar'], 'IDXPASIEN' => @$fpost['idxpasien'], 'IP' => get_ip()));
		$builder1->delete();
		
			
		endforeach;
		$this->mreg->upd_total_billing(@$fpost['idxpasien'],@$fpost['norawat']);
		
	}
	//e: cart bill tmp


	//s: bill farmasi nonpasien
	public function bill_farmasi_nonpasien() {
			$menuid = 238;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Bill Farmasi Non Pasien';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['add_js'] = '';
		return view($this->vfolder.'bill_farmasi_nonpasien_view', $data);
	}

	public function bill_nonpasien_getdata()
	{
		$this->mdt = new Mdt_reg();
		$tbl = "v_bill_nonpasien a";
		$column_order = [null,'a.TGL_PENJUALAN','a.NOTRX_PENJUALAN','a.NAMA_PASIEN','a.ALAMAT','a.IDPENERIMA','a.IDPENYIAPAN','a.TOTAL','b.JUMLAH_BAYAR','b.JUMLAH_KEMBALIAN','a.STOP_PELAYANAN'];
		$column_search = ['a.TGL_PENJUALAN','a.NOTRX_PENJUALAN','a.NAMA_PASIEN','a.ALAMAT','a.IDPENERIMA','a.IDPENYIAPAN','a.TOTAL','b.JUMLAH_BAYAR','b.JUMLAH_KEMBALIAN','a.STOP_PELAYANAN'];
		$order = ['a.TGL_PENJUALAN' => 'DESC'];
		$addwhere = [];
		// if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_bill_nonpasien($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
				$petugas = ($arow->CREATED_BY!='') ? $this->simrs->get_nama_karyawan($arow->CREATED_BY) : '';
				$penerima = ($arow->IDPENERIMA!='') ? $this->simrs->get_nama_karyawan($arow->IDPENERIMA) : '';
				$penyiapan = ($arow->IDPENYIAPAN!='') ? $this->simrs->get_nama_karyawan($arow->IDPENYIAPAN) : '';
			
				$btn_act1 = '<br><a class="btn btn-info btn-xs" id="btnproses_bayar" kode="'.$arow->ID.'" namapx="'.$arow->NAMA_PASIEN.'">Proses</a> 
				<a class="btn btn-primary btn-xs" id="btndetail" kode="'.enc_dec(1,$arow->ID).'" namapx="'.$arow->NAMA_PASIEN.'" notrx="'.$arow->NOTRX_PENJUALAN.'">Detail</a>';
			   
				$status_bayar = ($arow->STATUSID=='1')?'<span class="badge badge-success">Sudah Dibayar</span>':'<span class="badge badge-danger">Belum Dibayar</span>';
			  $total_bayar = $this->mreg->qtotal_bill_farmasi($arow->ID) ?? 0;
				//$kunjungan_color = ($arow->kunjungan=='Lama')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = date_empty_1970(dateformatindo($arow->TGL_PENJUALAN,92)).$btn_act1;
				$row[2] = $arow->NOTRX_PENJUALAN.'<br><div class="badge badge-success p-2 text-normal"> '.$arow->STATUS.' </div>'.$status_bayar;
				$row[3] = html_decode($arow->NAMA_PASIEN);
				$row[4] = $arow->ALAMAT;
				$row[5] = $petugas;
				$row[6] = numformat($total_bayar);
				$row[7] = @$arow->BAYAR_DENGAN_CARA;
				$row[8] = numformat($arow->JUMLAH_BAYAR);
				$row[9] = numformat($arow->JUMLAH_KEMBALIAN);
				$row[10] = date_empty_1970(dateformatindo($arow->STOP_PELAYANAN,92));
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_bill_nonpasien($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_bill_nonpasien($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		// }
	}


	public function bill_nonpasien_proses() {
			if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
	
		$data['add_js'] = $this->lapp->js_post_validasi(base_url('master/bill_nonpasien_save'));
		$data['content_title'] = 'Proses Bill Farmasi Non Pasien';
		return view($this->vfolder.'bill_nonpasien_proses_view', $data);
		
	}




	public function save_bayar_nonpasien() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
	
		if ($this->request->getPost('simpan') || $this->request->getPost('simpan_cetak')) {
			$fpost = $this->request->getPost();
			$idbayar = trim($fpost['txtIDBAYAR']);
			$idbill = trim($fpost['txtIDBILL']);
			$data_ins = array(
				'IDBILL_OBAT'=>$idbill,
				'TGL_PEMBAYARAN'=>date_saveto_db($fpost['txttgl']),
				'PETUGAS_KASIR'=>trim($fpost['selkasir']),
				'TOTAL_TAGIHAN'=>trim(@$fpost['txttotal_tagihan']),
				'BAYAR_DENGAN_CARA'=>@$fpost['selbayarpake'],
				'BAYAR_NAMA_BANK'=>trim(@$fpost['txtnamabank']),
				'BAYAR_NO_KARTU'=>trim(@$fpost['txtnokartu']),
				'ADMIN_BANK'=>trim(@$fpost['txtadmin_bank']),
				'JUMLAH_DUIT_PASIEN'=>trim(@$fpost['txtjumlah_uang']),
				'JUMLAH_KEMBALIAN'=>trim(@$fpost['txtjumlah_kembalian']),
				'JUMLAH_BAYAR'=>trim(@$fpost['txttotal_bayar']),
				'CATATAN'=>trim(@$fpost['txtcatatan']),
				'STATUSID'=>1,
				'ISLOCK'=>1
			);
			$this->dbfarmasi->transBegin();
			try {
			if ($idbayar=='') {	
				$data_ins += [
					'CREATED_BY'=>session()->get('idp'),
					'CREATED_DATE'=>datenow()
				];

				// print_r($data_ins);
				// exit();
				$this->dbfarmasi->table('t_bayar_nonpasien')->insert($data_ins);

			} else {
				$data_ins += [
					'MOD_BY'=>session()->get('idp'),
					'MOD_DATE'=>datenow()
				];
				$builder = $this->dbfarmasi->table('t_bayar_nonpasien');
				$builder->where('IDBAYAR', $idbayar);
				$builder->update($data_ins);
			}

			$this->dbfarmasi->transCommit();
			} catch(\Exception $e){
			$this->dbfarmasi->transRollback();
			return $e->getMessage();
			}
			session()->setFlashdata('message', 'Simpan Data Sukses');
			if ($this->request->getPost('simpan_cetak')) {
				return redirect()->to(base_url().'pembayaran/cetak_kwitansi_nonpasien?idbill='.$idbill.'&print=ok');
			} else {
					return redirect()->to(base_url().'pembayaran/bill_nonpasien_proses?idbill='.$idbill);
			}
			
		}	
		
	}

	public function bill_nonpasien_unlock() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data['content_title'] = 'Unlock Bill Farmasi Non Pasien';
		return view($this->vfolder.'unlock_bayar_nonpasien', $data);
	}

	public function unlock_bayar_nonpasien_save() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		 if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtIDBAYAR'));
			$data_upd = array(
				'ISLOCK'=>0,
				'ALASAN_UNLOCK'=>trim(@$this->request->getPost('txtalasan')),
				'UNLOCK_DATE'=>datenow(),
				'UNLOCK_BY'=>session()->get('idp')
			);
			$this->dbfarmasi->table('t_bayar_nonpasien')->where('IDBAYAR', $id)->update($data_upd);	
		
			echo pesan_sukses();
		}
	}

	public function cetak_kwitansi_nonpasien() {
		$data['content_title'] = 'Cetak Kwitansi Non Pasien';
		return view($this->vfolder.'cetak_kwitansi_nonpasien_view', $data);
	}

		public function cetak_kwitansi_nonpasien_dot() {
		$data['content_title'] = 'Cetak Kwitansi Non Pasien';
		return view($this->vfolder.'cetak_kwitansi_nonpasien_dot_view', $data);
	}
	//e: bill farmasi nonpasien

	//s: bill lainnya
	public function bill_lainnya() {
		$menuid = 682;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
			return redirect()->to(base_url('warning/alert/2'));
		}

		$data['content_title'] = 'Billing Lain-Lain ( Non Pasien )';
		$data['menunav'] =  $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		$data['main_content'] = '';
		$data['add_js'] = '';
		
		return view($this->vfolder.'bill_lainnya_view', $data);
	}

	public function bill_lainnya_getdata()
	{
		$this->mdt = new Mdt_reg();
		$tbl = "t_billing_lain a";
		$column_order = [null,null,'a.TGLBAYAR','a.NAMA','a.ALAMAT','a.TELP','a.BAYAR_DENGAN_CARA','a.JMLBAYAR','a.JUMLAH_UANG_PASIEN','a.JUMLAH_UANG_KEMBALIAN','b.FIRSTNAME'];
		$column_search = ['a.TGLBAYAR','a.NAMA','a.ALAMAT','a.TELP','a.BAYAR_DENGAN_CARA','a.JMLBAYAR','a.JUMLAH_UANG_PASIEN','a.JUMLAH_UANG_KEMBALIAN','b.FIRSTNAME'];
		$order = ['a.TGLBAYAR' => 'DESC'];
		$addwhere = ['STATUS!=' => 'BATAL'];
		$btn_act1 = $btn_act2 = ''; 
		if ($this->request->getPost()) {
			$lists = $this->mdt->get_dt_bill_lainnya($tbl, $column_search, $column_order, $order, $addwhere);
			$data = [];
			$no = $this->request->getPost("start");
			foreach ($lists as $arow) {
				$no++;
				$row = [];
			
			  if (session()->get('idp') == $arow->CREATED_BY) {
				$btn_act1 = '<a class="btn btn-info btn-xs" id="btnedit" href="?mod=edit&id='.enc_dec(1,$arow->ID).'&notrx='.$arow->NOTRX.'"><i class="fa fa-edit"></i></a> 
				<button type="button" class="btn btn-danger btn-xs" id="btndel" kode="'.enc_dec(1,$arow->ID).'" notrx="'.$arow->NOTRX.'"><i class="fa fa-times"></i></button> ';
				}
			   
			  $btn_act2 = '<button type="button" class="btn btn-primary btn-xs" id="btndetail" kode="'.enc_dec(1,$arow->ID).'" namapx="'.$arow->NAMA.'" notrx="'.$arow->NOTRX.'">Detail</button>
				<button class="btn btn-default btn-xs" id="btnprint_carbon" kode="'.enc_dec(1,$arow->ID).'" notrx="'.$arow->NOTRX.'"><i class="fa fa-print"></i> Nota Carbon</button> 
				<button class="btn btn-default btn-xs" id="btnprint_80" kode="'.enc_dec(1,$arow->ID).'" notrx="'.$arow->NOTRX.'"><i class="fa fa-print"></i> Nota 80x80</button>';	
			
				//$kunjungan_color = ($arow->kunjungan=='Lama')?'bg-secondary':'bg-success';
				$row[0] = $no;
				$row[1] = $btn_act1.$btn_act2;
				$row[2] = date_empty_1970(dateformatindo($arow->TGLBAYAR,92));
				$row[3] = html_decode($arow->NAMA);
				$row[4] = $arow->ALAMAT;
				$row[5] = $arow->TELP;
				$row[6] = @$arow->BAYAR_DENGAN_CARA;
				$row[7] = numformat($arow->JMLBAYAR);
				$row[8] = numformat($arow->JUMLAH_UANG_PASIEN);
				$row[9] = numformat($arow->JUMLAH_UANG_KEMBALIAN);
				$row[10] = $this->simrs->get_nama_karyawan($arow->IDPETUGAS);
				$data[] = $row;
			}
			$output = [
				"draw" => $this->request->getPost('draw'),
				"recordsTotal" => $this->mdt->count_all_bill_lainnya($tbl, $addwhere),
				"recordsFiltered" => $this->mdt->count_filtered_bill_lainnya($tbl, $column_search, $column_order, $order, $addwhere),
				"data" => $data
			];
			echo json_encode($output);
		}
	}

	public function bill_lainnya_save()
	{
		if ($this->request->getPost('save')) {
			include (APPPATH."Views/pembayaran/forms/inc.post_bill_nonpasien.php");
			session()->setFlashdata('message', 'Simpan Data Sukses');
			return redirect()->to(base_url('pembayaran/bill_lainnya'));
			
		}
	}

		public function bill_lainnya_del()
	{
		if ($this->request->getPost('idx')) {
			$id = enc_dec(2, $this->request->getPost('idx'));
			$notrx = trim($this->request->getPost('notrx'));
			$builder = $this->db->table('t_billing_lain');
			$builder->where('ID', $id);
			$builder->where('NOTRX', $notrx);
			$builder->update(['STATUS' => 'BATAL','MOD_DATE' => datenow(),'MOD_BY' => session()->get('idp')]);
			
			$this->db->table('t_billing_detail_lain')->where('NOTRX', $notrx)->update(['STATUSID' => 0,'MOD_DATE' => datenow(),'MOD_BY' => session()->get('idp')]);
			
		}
	}


	public function bill_lainnya_detail() {
		
		$data['content_title'] = 'Proses Bill Lain-Lain ( Non Pasien )';
		return view($this->vfolder.'bill_lainnya_detail_view', $data);
		
	}

	public function print_lainnya_carbon() {
		
		$data['content_title'] = 'Proses Bill Lain-Lain ( Non Pasien )';
		return view($this->vfolder.'prints/print_lainnya_carbon', $data);
		
	}

	public function print_lainnya_80() {
		
		$data['content_title'] = 'Proses Bill Lain-Lain ( Non Pasien )';
		return view($this->vfolder.'prints/print_lainnya_80', $data);
		
	}

	public function bill_lainnya_unlock() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		$data['content_title'] = 'Unlock Bill Lainnya Non Pasien';
		return view($this->vfolder.'unlock_lainnya_nonpasien', $data);
	}

	public function unlock_lainnya_nonpasien_save() {
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}
		 if ($this->request->getPost('save')) {
			$id = trim($this->request->getPost('txtIDBAYAR'));
			$data_upd = array(
				'STATUS'=>'BELUM',
				'LUNAS'=>0,
				'ALASAN_UNLOCK'=>trim(@$this->request->getPost('txtalasan'))
			);
			$this->db->table('t_billing_lain')->where('ID', $id)->update($data_upd);	
		
			echo pesan_sukses();
		}
	}
	//e: bill lainnya
	//s: laporan harian
	public function laporan_harian() {
		$menuid = 745;
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) return redirect()->to('/login');
		if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) return redirect()->to(base_url('warning/alert/2'));
		$data['content_title'] = 'Laporan Harian';
		$data['menunav'] = $this->lapp->menu_navigation(81);
		$data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
		return view($this->vfolder.'laporan_harian', $data);
	}
	public function laporan_harian_rajal() { return view($this->vfolder.'laporan/lap_harian_rajal'); }
	public function laporan_harian_ranap() { return view($this->vfolder.'laporan/lap_harian_ranap'); }
	public function laporan_harian_perpetugas_rajal() { return view($this->vfolder.'laporan/lap_harian_perpetugas_rajal'); }
	public function laporan_harian_perpetugas_ranap() { return view($this->vfolder.'laporan/lap_harian_perpetugas_ranap'); }
	//e: laporan harian
	//s: laporan harian full page
	public function laporan_harian_rajal_full() { return view($this->vfolder.'laporan/lap_harian_rajal_full'); }
	public function laporan_harian_ranap_full() { return view($this->vfolder.'laporan/lap_harian_ranap_full'); }
	public function laporan_harian_perpetugas_rajal_full() { return view($this->vfolder.'laporan/lap_harian_perpetugas_rajal_full'); }
	public function laporan_harian_perpetugas_ranap_full() { return view($this->vfolder.'laporan/lap_harian_perpetugas_ranap_full'); }
	//e: laporan harian full page
}