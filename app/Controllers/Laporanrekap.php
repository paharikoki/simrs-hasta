<?php
/* controller for Laporan Rekapitulasi */
namespace App\Controllers;
use App\Models\Mrekammedis;

class Laporanrekap extends SimrsController
{
	protected $db;
	protected $mdt;

	public function __construct()
	{
		$this->db  = db_connect();
		$this->mdt = new Mrekammedis();
		$this->vfolder = 'rm/';
	}

	public function index()
	{
		return redirect()->to('/laporanrekap/poli_carabayar');
	}

	#region Rekap Poli x Cara Bayar
	public function poli_carabayar()
	{
		if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
			return redirect()->to('/login');
		}

		$tgl_mulai = date('Y-m-d');
		$tgl_akhir = date('Y-m-d');

		try {
			$rekap = $this->mdt->getRekapPoliCaraBayar($tgl_mulai, $tgl_akhir, null, null);
		} catch (\Throwable $e) {
			log_message('error', '[laporanrekap::poli_carabayar] ' . $e->getMessage());
			$rekap = ['carabayar' => [], 'data' => []];
		}

		$data['rekap']   = $rekap;
		$data['content_title'] = 'Rekapitulasi Jenis Pelayanan Per Cara Bayar';
		$data['menunav']  = $this->lapp->menu_navigation(357);
		$data['breadcrumb'] = $this->lapp->breadcrumb(357);
		$data['main_content'] = '';
		$data['add_js'] = '';

		return view($this->vfolder . 'laporan_poli_carabayar', $data);
	}

	public function poli_carabayar_getdata()
	{
		header('Content-Type: application/json');

		try {
			$tgl_mulai_raw = $this->request->getPost('tgl_mulai');
			$tgl_akhir_raw = $this->request->getPost('tgl_akhir');
			$klinik   = $this->request->getPost('klinik');
			$penjamin = $this->request->getPost('penjamin');

			$tgl_mulai = !empty($tgl_mulai_raw) ? date_saveto_db($tgl_mulai_raw, 1) : date('Y-m-d');
			$tgl_akhir = !empty($tgl_akhir_raw) ? date_saveto_db($tgl_akhir_raw, 1) : date('Y-m-d');

			$result = $this->mdt->getRekapPoliCaraBayar($tgl_mulai, $tgl_akhir, $klinik, $penjamin);

			echo json_encode([
				'success'   => true,
				'tgl_mulai' => $tgl_mulai,
				'tgl_akhir' => $tgl_akhir,
				'carabayar' => $result['carabayar'],
				'data'      => $result['data'],
			]);
		} catch (\Throwable $e) {
			log_message('error', '[laporanrekap::poli_carabayar_getdata] ' . $e->getMessage() . ' | ' . $e->getTraceAsString());
			echo json_encode([
				'success' => false,
				'message' => $e->getMessage(),
			]);
		}
	}
	#endregion
}
