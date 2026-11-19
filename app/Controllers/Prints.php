<?php 
/* created on 5 Januari 2025 by irfani@gmail.com */
namespace App\Controllers;

use App\Models\Mapp;
use App\Models\Mreg;
use App\Models\Mdt;
use App\Models\Mrajal;

class Prints extends SimrsController {

	protected $db;
	public function __construct() {
		$this->db = db_connect();
		$this->mapp = new Mapp();
		$this->mreg = new Mreg();
		$this->mrajal = new Mrajal();
	
	}

	public function index()
	{
		

	}

	//s: triase gd
	public function print_triase() {
		$data = array();
		return view('igd/prints/print_triase',$data);
	}
	//e:triase gd

	public function print_asmedis_gd() {
		$data = array();
		return view('igd/prints/print_asmedis',$data);
	}
	
	public function print_asperawat_gd() {
		$data = array();
		return view('igd/prints/print_asperawat_gd',$data);
	}
	//s; igd

	//s; rawat jalan

	public function print_asmedis_baru() {
		$data = array();
		return view('rajal/prints/print_asmedis_baru',$data);
	}
	
	public function print_asmedis_lama() {
		$data = array();
		return view('rajal/prints/print_asmedis_lama',$data);
	}

	public function print_asmedis_pd_baru() {
		$data = array();
		return view('rajal/prints/print_asmedis_pd_baru',$data);
	}
	
	public function print_asmedis_pd_lama() {
		$data = array();
		return view('rajal/prints/print_asmedis_pd_lama',$data);
	}

	public function print_asmedis_anak_baru() {
		$data = array();
		return view('rajal/prints/print_asmedis_anak_baru',$data);
	}
	
	public function print_asmedis_anak_lama() {
		$data = array();
		return view('rajal/prints/print_asmedis_anak_lama',$data);
	}

	public function print_asmedis_bedah_baru() {
		$data = array();
		return view('rajal/prints/print_asmedis_bedah_baru',$data);
	}
	
	public function print_asmedis_bedah_lama() {
		$data = array();
		return view('rajal/prints/print_asmedis_bedah_lama',$data);
	}


	public function print_asmedis_obgyn_baru() {
		$data = array();
		return view('rajal/prints/print_asmedis_obgyn_baru',$data);
	}
	
	public function print_asmedis_obgyn_lama() {
		$data = array();
		return view('rajal/prints/print_asmedis_obgyn_lama',$data);
	}

	public function print_asmedis_gigi_baru() {
		$data = array();
		return view('rajal/prints/print_asmedis_gigi_baru',$data);
	}
	
	public function print_asmedis_gigi_lama() {
		$data = array();
		return view('rajal/prints/print_asmedis_gigi_lama',$data);
	}

	public function print_asmedis_mata_baru() {
		$data = array();
		return view('rajal/prints/print_asmedis_mata_baru',$data);
	}
	
	public function print_asmedis_mata_lama() {
		$data = array();
		return view('rajal/prints/print_asmedis_mata_lama',$data);
	}

	public function print_asmedis_tht_baru() {
		$data = array();
		return view('rajal/prints/print_asmedis_tht_baru',$data);
	}
	
	public function print_asmedis_tht_lama() {
		$data = array();
		return view('rajal/prints/print_asmedis_tht_lama',$data);
	}

	public function print_asmedis_rehab_baru() {
		$data = array();
		return view('rajal/prints/print_asmedis_rehab_baru',$data);
	}
	
	public function print_asmedis_rehab_lama() {
		$data = array();
		return view('rajal/prints/print_asmedis_rehab_lama',$data);
	}

	public function print_asperawat_dewasa_baru() {
		$data = array();
		return view('rajal/prints/print_asperawat_dewasa_baru',$data);
	}
	
	public function print_asperawat_dewasa_lama() {
		$data = array();
		return view('rajal/prints/print_asperawat_dewasa_lama',$data);
	}

	public function print_asperawat_anak_baru() {
		$data = array();
		return view('rajal/prints/print_asperawat_anak_baru',$data);
	}
	
	public function print_asperawat_anak_lama() {
		$data = array();
		return view('rajal/prints/print_asperawat_anak_lama',$data);
	}

	public function print_asbidan_baru() {
		$data = array();
		return view('rajal/prints/print_asbidan_baru',$data);
	}
	
	public function print_asbidan_lama() {
		$data = array();
		return view('rajal/prints/print_asbidan_lama',$data);
	}

	public function print_asperawat_geriatri_baru() {
		$data = array();
		return view('rajal/prints/print_asperawat_geriatri_baru',$data);
	}
	
	public function print_asperawat_geriatri_lama() {
		$data = array();
		return view('rajal/prints/print_asperawat_geriatri_lama',$data);
	}

	public function print_asperawat_homecare_baru() {
		$data = array();
		return view('rajal/prints/print_asperawat_homecare_baru',$data);
	}
	
	public function print_asperawat_homecare_lama() {
		$data = array();
		return view('rajal/prints/print_asperawat_homecare_lama',$data);
	}

	public function print_asperawat_kemoterapi_baru() {
		$data = array();
		return view('rajal/prints/print_asperawat_kemoterapi_baru',$data);
	}
	
	public function print_asperawat_kemoterapi_lama() {
		$data = array();
		return view('rajal/prints/print_asperawat_kemoterapi_lama',$data);
	}

	public function print_asperawat_fisioterapi_baru() {
		$data = array();
		return view('rajal/prints/print_asperawat_fisioterapi_baru',$data);
	}
	
	public function print_asperawat_fisioterapi_lama() {
		$data = array();
		return view('rajal/prints/print_asperawat_fisioterapi_lama',$data);
	}

	public function print_asbidan_kaber_baru() {
		$data = array();
		return view('rajal/prints/print_asbidan_kaber_baru',$data);
	}
	
	public function print_asbidan_kaber_lama() {
		$data = array();
		return view('rajal/prints/print_asbidan_kaber_lama',$data);
	}


	public function surat_pengantar_ranap() {
		$data = array();
		return view('prints/surat_pengantar_ranap',$data);
	}

	//e: rawat jalan

	//s; rawat inap
	public function print_asmedis_ranap() {
		$data = array();
		return view('ranap/prints/print_asmedis_ranap',$data);
	}

	public function print_asmedis_pd() {
		$data = array();
		return view('ranap/prints/print_asmedis_pd',$data);
	}

	public function print_asmedis_anak() {
		$data = array();
		return view('ranap/prints/print_asmedis_anak',$data);
	}

	public function print_asmedis_bedah() {
		$data = array();
		return view('ranap/prints/print_asmedis_bedah',$data);
	}

	public function print_asmedis_rehab() {
		$data = array();
		return view('ranap/prints/print_asmedis_rehab',$data);
	}

	public function print_asperawat_dewasa() {
		$data = array();
		return view('ranap/prints/print_asperawat_ranap_dewasa',$data);
	}

	public function print_asperawat_anak() {
		$data = array();
		return view('ranap/prints/print_asperawat_anak',$data);
	}

	public function print_asperawat_geriatri() {
		$data = array();
		return view('ranap/prints/print_asperawat_ranap_geriatri',$data);
	}

	public function print_konsul_ranap() {
		$data['add_js'] = '';
		return view('ranap/prints/print_konsul',$data);
	}
	
	public function print_ringkasan_pulang() {
		$data = array();
		return view('prints/print_ringkasan_pulang',$data);
	}


	//e: rawat inap

	//s: ok 
	public function print_laporan_operasi() {
		$data['add_js'] = '';
		return view('ok/prints/print_laporan_operasi',$data);
	}
	//e: ok

	//s: monitoring hd 
	public function print_monitoring_hd() {
		$data= array();
		return view('hd/prints/print_monitoring',$data);
	}

	public function print_orderhd() {
		$data = array();
		return view('prints/print_orderhd',$data);
	}

	//e: monitoring hd

	//s: stiker obat
	public function print_stiker_obat() {
		$data = array();
		return view('prints/print_stiker_obat_view',$data);
	}
	//e: stiker obat

	//s: print persiapan ok
	public function print_persiapan_ok() {
		$data = array();
		return view('prints/print_persiapan_ok',$data);
	}

	public function print_persiapan_ok_ranap() {
		$data = array();
		return view('prints/print_persiapan_ok_ranap',$data);
	}
	//e: print persiapan ok

	//s: print hasil expertise 
	public function print_hasil_expertise() {
		$data = array();
		return view('prints/print_hasil_expertise',$data);
	}

	//s: print hasil PA Sitologi
	public function print_hasil_pasito() {
		$data = array();
		return view('prints/print_hasil_pasito',$data);
	}

		//s: print hasil PA Histopatologi
	public function print_hasil_pahisto() {
		$data = array();
		return view('prints/print_hasil_pahisto',$data);
	}

	public function print_perdosri() {
		$data = array();
		return view('prints/print_perdosri_view',$data);
	}


	public function print_hasillab() {
	$data = [];
	return view('prints/print_hasillab_view',$data);
}

//s: skd
	public function print_skd_sakit() {
		$data = array();
		return view('prints/skd/print_skd_sakit',$data);
	}

	public function print_skd_sehat() {
		$data = array();
		return view('prints/skd/print_skd_sehat',$data);
	}

	public function print_skd_kematian() {
		$data = array();
		return view('prints/skd/print_skd_kematian',$data);
	}

	public function print_skd_kelahiran() {
		$data = array();
		return view('prints/skd/print_skd_kelahiran',$data);
	}
//e: skd
	
} //e: class
?>