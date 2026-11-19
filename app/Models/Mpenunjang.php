<?php
/* sepecific penunjang model by irfani@gmail.com created on 22 aprik 2024*/
namespace App\Models;
use CodeIgniter\Model;
use App\Libraries\Lapp;

class Mpenunjang extends Model {
   
    public function __construct(){
      $this->request = \Config\Services::request();
	
			$this->lapp = new Lapp();
      $this->db = db_connect();
    }
    
	//s: list order lab

	public function jenistarif_lab() {
		$q = $this->db->query("select DISTINCT(jenis) from m_tarif where lab='1' and tampil='1' and jenis<>'HISTOPATOLOGI' and jenis<>'SITOLOGI' order by jenis asc");    
		return $q; 
		$q->freeResult();
		 
	}
	  
	public function alltarif_lab() {
		$q = $this->db->query("select * from m_tarif where lab='1' and tampil='1' and jenis<>'HISTOPATOLOGI' and jenis<>'SITOLOGI' order by jenis,uraian asc");    
		return $q; 
		$q->freeResult();
	}
	  
	public function gettarif_lab($khash) {
		$q = $this->db->query("select GROUP_CONCAT(DISTINCT KODEJASA ORDER BY KODEJASA SEPARATOR ',') as kodejasa from tmp_cartorderlab where KHASH='".$khash."' and STATUSID!=0");	
		return $q; 
		$q->freeResult();
	}
	  
	public function list_order_lab($idx,$idp,$jnslayanan) {
		$q = $this->db->query("select a.TGLDAFTAR,a.TGLPENGAMBILAN,a.IDXPASIEN,a.IDXDAFTAR,a.KDDOKTER,a.STATUSID,a.KHASH
		from tmp_cartorderlab a
			where a.IDXDAFTAR='".$idx."'
			and a.IDXPASIEN='".$idp."' and JENIS_LAYANAN='".$jnslayanan."' and a.STATUSID!=0
			group by a.TGLDAFTAR,a.TGLPENGAMBILAN,a.IDXPASIEN,a.IDXDAFTAR,a.KDDOKTER,a.STATUSID,a.KHASH order by a.TGLDAFTAR DESC");
		return $q; 
		$q->freeResult();   
	}
	  
	public function pasien_order_lab($idx,$idp,$khash) {
		$q = $this->db->query("select a.IDXORDERLAB,a.IDXPASIEN,a.IDXDAFTAR,a.KODEJASA,a.QTY,a.TGLDAFTAR,a.TGLPENGAMBILAN,a.STATUSID,a.KET,a.DIAGNOSA,a.JENIS,a.CATATAN_ADDORDER,
		a.IDRUANG,a.NOTT,a.JENIS_LAYANAN,a.KET,a.KHASH,a.TGL_MULAI_PERIKSA,a.NOPERIKSA,a.KDDOKTER,b.NAMA_TARIF
		from tmp_cartorderlab a
		left join m_tarif b on a.KODEJASA=b.ID
		where a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."' and a.KHASH='".$khash."' and a.STATUSID!=0 order by b.NAMA_TARIF ASC");  
		return $q; 
			$q->freeResult();   
	}
	  
	  
	// Ambil kelompok lab yang unik berdasarkan KODEJASA dari order (khash)
	// Jika 1 KODEJASA cocok di beberapa kelompok, ambil kelompok paling spesifik (KODETARIF paling sedikit item)
	public function get_kelompok_from_order($idx, $idp, $khash) {
		$q = $this->db->query("
			SELECT b.ID, b.NAMA
			FROM tmp_cartorderlab a
			JOIN m_lab_kelompok b ON FIND_IN_SET(a.KODEJASA, b.KODETARIF)
			WHERE a.IDXDAFTAR='".$idx."' AND a.IDXPASIEN='".$idp."' AND a.KHASH='".$khash."' AND a.STATUSID!=0 AND b.STATUSID=1
			GROUP BY b.ID, b.NAMA
			ORDER BY (
				SELECT COUNT(*) FROM tmp_cartorderlab x
				WHERE x.KHASH='".$khash."' AND x.STATUSID!=0 AND FIND_IN_SET(x.KODEJASA, b.KODETARIF)
			) DESC, b.URUTAN ASC
		");
		return $q;
		$q->freeResult();
	}

	public function order_lab_insert() {
		$fpost = $this->request->getPost();
		$khash = enc_dec(1,date('ymdHi').$fpost['txtidxdaftar'].$fpost['txtjenis_layanan'].$fpost['seldokter'].session()->get('idp'));
		$khash = str_replace('+','',$khash);
		$ip	= get_ip(); 
		$kode1 = [];
		foreach($this->request->getPost('kodetarif') as $kode) {
			$kode1[] = $kode;
		}
		$jml_kode	= count($this->request->getPost('kodetarif')); 
		for ($i = 0; $i < $jml_kode	; $i++) {
			$data_ins = array(
				'KODEJASA'=> $kode1[$i],
				'QTY'=>'1',
				'IP'=>$ip,
				'KET'=>trim(@$fpost['txtcatatan']),
				'KDDOKTER'=>trim(@$fpost['seldokter']),
				'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
				'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
				'TGLDAFTAR'=>date_saveto_db(@$fpost['txttgl_permintaan']),
				'JENIS'=>trim(@$fpost['seljenis']),
				'DIAGNOSA'=>trim(@$fpost['txtdiag']),
				'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
				'IDRUANG'=>@$fpost['txtidkamar'],
				'NOTT'=>@$fpost['txtnott'],
				'KHASH'=>$khash,
				'STATUSID'=>1,
				'KELAS'=>@$fpost['txtkelas'],
				'CARABAYAR'=>@$fpost['kdcarabayar'],
				'TGLPENGAMBILAN'=>date_saveto_db(@$fpost['txttgl_pengambilan']),
				'CREATED_BY'=>session()->get('idp'),
				'CREATED_DATE'=>datenow()
			);
			//print_r ($data);
			
			$builder = $this->db->table('tmp_cartorderlab');
			$builder->insert($data_ins);
			
			}
	}

	public function order_lab_insert_pendaftaran() {
		$fpost = $this->request->getPost();
		$khash = enc_dec(1,date('ymdHi').$id_daftar.'3'.$fpost['seldokter'].session()->get('idp'));
		$khash = str_replace('+','',$khash);
		$ip	= get_ip(); 
		
			$data_ins_p = array(
				'IP'=>$ip,
				'KET'=>trim(@$fpost['txtcatatan']),
				'KDDOKTER'=>trim(@$fpost['seldokter']),
				'IDXPASIEN'=>$idpasien,
				'IDXDAFTAR'=>$id_daftar,
				'TGLDAFTAR'=>date_saveto_db(@$fpost['txttgl_kunjungan']),
				'JENIS'=>'e',
				'DIAGNOSA'=>trim(@$fpost['txtdiag_awal']),
				'JENIS_LAYANAN'=>'3',
				'IDRUANG'=>@$fpost['selklinik'],
				'KHASH'=>$khash,
				'STATUSID'=>1,
				'KELAS'=>5,
				'CARABAYAR'=>@$fpost['selpenjamin'],
				'CREATED_BY'=>session()->get('idp'),
				'CREATED_DATE'=>datenow(),
				'STATUSID'=>1
			);
			//print_r ($data_ins_p);
			
			$b2 = $this->db->table('tmp_cartorderlab');
			$b2->insert($data_ins_p);
			
	}
	  
	  
	public function save_add_orderlab() {
		
		$fpost = $this->request->getPost();
	   
		if (is_array(@$fpost['check'])):
		$kode1 = array();
		foreach($fpost['check'] as $kode) {
		  $kode1[] = $kode;
		}
		endif;
	  
		$ip	= get_ip();
		$jml_kode	= count(@$fpost['check']); //count($_REQUEST['checkbox']);
		//save tmp order lab
		 for($i=0; $i<$jml_kode; $i++):
		  //echo $_POST['check'][$i].' - '.$_POST['selqty'][$i].'<br>';
		  //check if kodejasa ada, then add quantity
		  
		  $pattern= $kode1[$i];
		  $qty1 = $this->request->getPost('selqty_'.$pattern.'');
		  $kddokter1 = (trim($this->request->getPost('seldokter_'.$pattern.''))!=='')?$this->request->getPost('seldokter_'.$pattern.''):NULL;
		  $catatan1 = $this->request->getPost('txtcatatan_add_'.$pattern.'');
		  
		  $data_ins[$i] = array(
			'KODEJASA'=> $kode1[$i],
			'QTY'=>@$qty1,
			'IP'=>$ip,
			'KET'=>trim(@$fpost['txtcatatan']),
			'KDDOKTER'=>@$kddokter1,
			'IDXPASIEN'=>@$fpost['txtidxpasien'],
			'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
			'JENIS'=>@$fpost['txtjenis'],
			'DIAGNOSA'=>trim(@$fpost['txtdiag']),
			'CATATAN_ADDORDER'=>@$catatan1,
			'JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
			'IDRUANG'=>@$fpost['txtidkamar'],
			'NOTT'=>@$fpost['txtnott'],
			'KELAS'=>@$fpost['txtkelas'],
			'CARABAYAR'=>@$fpost['kdcarabayar'],
			'CREATED_BY'=>session()->get('idp'),
			'KHASH'=>@$fpost['txtkhash'],
			'STATUSID'=>'1',
			'TGLPENGAMBILAN'=>date_saveto_db(@$fpost['txttgl_pengambilan']),
			'CREATED_DATE'=>datenow(),
			'TGLDAFTAR'=>datenow()
		  );
		  
		  $builder = $this->db->table('tmp_cartorderlab');
		  $builder->insert($data_ins[$i]);
		
	  
		   /*print_r ($data_ins[$i]);
		   exit();*/
	  
		endfor;
	}
	  
	public function order_lab_del($id) {
		$q = $this->db->query( "update tmp_cartorderlab set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where KHASH ='" . trim( $id ) . "' ");
		return $q;
		$q->freeResult();
	}
	  
	  
	public function list_all_orderlab($addwhere='') {
		$q = $this->db->query("SELECT a.*, b.NOMR, b.NAMA, b.ALAMAT, d.ID AS kdcarabayar,d.NAMA AS carabayar,c.NAMA as namaklinik, e.fullname as namadokter
		FROM tmp_cartorderlab a 
		JOIN m_pasien b ON a.IDXPASIEN = b.ID
		JOIN m_poly c ON a.IDRUANG = c.ID
		JOIN t_pendaftaran f ON f.IDXDAFTAR = a.IDXDAFTAR
		LEFT JOIN m_carabayar d ON f.IDCARABAYAR= d.ID
		LEFT JOIN v_alldokter e ON e.ID = a.KDDOKTER 
		".$addwhere." GROUP BY a.KHASH,a.IDXDAFTAR order by a.TGLDAFTAR desc LIMIT 700");
		return $q;
		$q->freeResult();
	}
			
	// public function list_all_pemeriksaanlab($addwhere='') {
	// 			$q = $this->db->query("select a.*,b.NOMR,b.NAMA,b.ALAMAT,e.IDCARABAYAR,c.LAYANAN,d.NAMA as carabayar 
	// 	from t_orderlab a 
	// 	left join m_pasien b on a.IDXPASIEN=b.ID
	// 	left join t_pendaftaran e on a.IDXDAFTAR=e.IDXDAFTAR
	// 	left join m_carabayar d on e.IDCARABAYAR=d.ID
	// 	left join jenis_layanan c on a.JENIS_LAYANAN=c.ID ".$addwhere." group by a.KHASH,a.IDXDAFTAR order by a.TANGGAL_ORDER desc limit 700
	// 	");
	// 	return $q;
	// 	  $q->freeResult();
	// }

	public function list_all_pemeriksaanlab($addwhere='') {

    $q = $this->db->query("
        SELECT 
            a.*,
            b.NOMR,
            b.NAMA,
            b.ALAMAT,
            c.LAYANAN,
            COALESCE(d1.NAMA, d2.NAMA) AS carabayar

        FROM t_orderlab a 

        LEFT JOIN m_pasien b 
            ON a.IDXPASIEN = b.ID

        /* Jika JENIS_LAYANAN 2 atau 3 */
        LEFT JOIN t_pendaftaran e 
            ON a.IDXDAFTAR = e.IDXDAFTAR 
            AND a.JENIS_LAYANAN IN (2,3)

        LEFT JOIN m_carabayar d1 
            ON e.IDCARABAYAR = d1.ID

        /* Jika JENIS_LAYANAN 4 */
        LEFT JOIN t_admission f 
            ON a.IDXDAFTAR = f.IDXDAFTAR 
            AND a.JENIS_LAYANAN = 4

        LEFT JOIN m_carabayar d2 
            ON f.KDCARABAYAR = d2.ID

        LEFT JOIN jenis_layanan c 
            ON a.JENIS_LAYANAN = c.ID

        ".$addwhere."

        GROUP BY a.KHASH, a.IDXDAFTAR
        ORDER BY a.TANGGAL_ORDER DESC
        LIMIT 700
    ");

    return $q;
}
	  
	public function pasien_pemeriksaan_lab($idx,$idp,$khash) {
		$q = $this->db->query("select a.*,b.NAMA_TARIF as nama_tindakan
		from t_orderlab a
		left join m_tarif b on a.KODEJASA=b.ID
		where a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."' and a.STATUSID!=0 and a.KHASH='".$khash."' order by b.NAMA_TARIF ASC");
		  return $q;
		  $q->freeResult();
	}
	
	public function list_uploadlab($idp,$idx){
		$q = $this->db->query("select * from t_orderlab_file where  STATUSID='1'  AND IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' order by ID DESC");
		return $q;
		$q->freeResult();
	}

		public function save_hasil_lab() {
		$fpost = $this->request->getPost();
		$id = @$fpost['txtID'];
		$data_ins = array(
			'KHASH'=>@$fpost['txtkhash'],
			'NOLAB'=>@$fpost['txtnolab'],
			'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
			'IDXPASIEN'=>@$fpost['txtidxpasien'],
			'IDRUANG'=>@$fpost['txtidruang'],
			'NOTT'=>@$fpost['txtnott'],
			'TGLHASIL'=>date_saveto_db(@$fpost['txttgl_hasil']),
			'KDDOKTER'=>@$fpost['seldokter'],
			'KESIMPULAN'=>trim(@$fpost['txtkesimpulan']),
			'JENIS_RAWAT'=>@$fpost['txtjenis_layanan'],
			'STATUSID'=>1
		);
		if ($id=='') {
			$data_ins += ['CREATED_BY'=>session()->get('idp'),'CREATED_DATE'=>datenow()];
			$builder = $this->db->table('t_hasillab');
			$builder->insert($data_ins);
		} else {
			$data_ins += ['MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow()];
			$builder = $this->db->table('t_hasillab');
			$builder->where('ID', $id);
			$builder->update($data_ins);
		}
		
	}

	public function qhasil_lab($id=0) {
		$q = $this->db->query("select * from t_hasillab where ID='".$id."'  limit 1");
		return $q;
		$q->freeResult();
	}

	public function qhasil_lab_list($idp,$idx) {
		$q = $this->db->query("select * from t_hasillab where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TGLHASIL DESC");
		return $q;
		$q->freeResult();
	}

	public function qhasil_lab_header($idhasil) {
		$q = $this->db->query("select distinct(a.IDKELOMPOKLAB),b.NAMA as namakelompok from t_hasillab_detail a left join m_lab_kelompok b on a.IDKELOMPOKLAB=b.ID where a.IDHASIL='".$idhasil."' and a.STATUSID=1 order by b.URUTAN ASC");
		return $q;
		$q->freeResult();
	}

		public function qhasil_lab_header_1($khash) {
		$q = $this->db->query("select distinct(a.IDKELOMPOKLAB),b.NAMA as namakelompok,c.ID as idhasil from t_hasillab_detail a 
left join m_lab_kelompok b on a.IDKELOMPOKLAB=b.ID 
right join t_hasillab c on a.IDHASIL=c.ID
where c.KHASH='".$khash."' and a.STATUSID=1 order by b.URUTAN ASC");
		return $q;
		$q->freeResult();
	}



	public function qhasil_lab_detail($idhasil) {
		$q = $this->db->query("select * from t_hasillab_detail a left join m_lab_kelompok b on a.IDKELOMPOKLAB=b.ID where a.IDHASIL='".$idhasil."' and a.STATUSID=1");
		return $q;
		$q->freeResult();
	}

	public function get_hasil_lab_px($idp) {
		$q = $this->db->query("select a.*,b.ID,b.TGLHASIL,c.NORAWAT 
	from t_orderlab a 
	left join t_hasillab b on a.KHASH=b.KHASH
	left join t_pendaftaran c on a.IDXDAFTAR=c.IDXDAFTAR
	where a.IDXPASIEN='".$idp."' and a.STATUSID=2 GROUP BY a.KHASH order by a.IDXORDERLAB desc");
		return $q;
		$q->freeResult();
	}
	//e: list order lab


	public function get_hasil_pa_px($idp) {
		$q = $this->db->query("select a.*,b.ID,b.TGLHASIL,b.MIKROSKOPIS,b.MAKROSKOPIS,b.KESIMPULAN,c.NORAWAT 
	from t_orderpa a 
	left join t_hasilpa b on a.KHASH=b.KHASH
	left join t_pendaftaran c on a.IDXDAFTAR=c.IDXDAFTAR
	where a.IDXPASIEN='".$idp."' and a.STATUSID=2 GROUP BY a.KHASH order by a.IDXORDER desc");
		return $q;
		$q->freeResult();
	}

	public function list_uploadpa($idp,$idx){
		$q = $this->db->query("select * from t_orderpa_file where STATUSID='1' AND IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."'  order by ID DESC");
		return $q;
		$q->freeResult();
	}

	//s: list order PA Sito

	public function list_uploadpa_sito($idp,$idx){
		$q = $this->db->query("select * from t_orderpa_file where JENIS_PA=1 AND STATUSID='1' AND IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."'  order by ID DESC");
		return $q;
		$q->freeResult();
	}

	public function list_uploadpa_histo($idp,$idx){
		$q = $this->db->query("select * from t_orderpa_file where JENIS_PA=2 AND STATUSID='1' AND IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."'  order by ID DESC");
		return $q;
		$q->freeResult();
	}

	public function jenistarifpa() {
		$q = $this->db->query("select * from m_kelompok_tarif where STATUSID=1 and ID=34 order by NAMA asc");    
		return $q; 
		$q->freeResult();
	}

	public function orderpa_del($id) {
		$q = $this->db->query( "update tmp_cartorderpa set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where KHASH ='" . trim( $id ) . "' ");
		return $q;
		$q->freeResult();
}

	  
	public function alltarif_pasito() {
		$q = $this->db->query("select * from m_tarif where ID_KELOMPOK='34' and STATUSID='1' order by NAMA_TARIF asc");    
		return $q; 
		$q->freeResult();
	}
	  
	public function gettarifpa_sito($khash) {
		$q = $this->db->query("select GROUP_CONCAT(DISTINCT KODEJASA ORDER BY KODEJASA SEPARATOR ',') as kodejasa from tmp_cartorderpa where KHASH='".$khash."' and JENIS_PA='1'");	
		return $q; 
		$q->freeResult();
	}
	  
	  
	public function list_orderpa_sito($idx,$idp,$jnslayanan) {
		  $q = $this->db->query("select a.TGLDAFTAR,a.TGLPENGAMBILAN,a.IDXPASIEN,a.IDXDAFTAR,a.KDDOKTER,a.STATUSID,a.KHASH
			from tmp_cartorderpa a
			 where a.IDXDAFTAR='".$idx."'
			 and a.IDXPASIEN='".$idp."' and JENIS_PA='1' and JENIS_LAYANAN='".$jnslayanan."' and a.STATUSID!=0
			 group by a.TGLDAFTAR,a.IDXPASIEN,a.IDXDAFTAR,a.KDDOKTER,a.STATUSID,a.KHASH,a.TGLPENGAMBILAN order by a.TGLDAFTAR DESC");
		  return $q; 
		  $q->freeResult();   
	}

	public function pasien_order_pasito($idx,$idp,$khash) {
		$q = $this->db->query("select a.*,
		b.NAMA_TARIF from tmp_cartorderpa a
		left join m_tarif b on a.KODEJASA=b.ID
		where a.JENIS_PA='1' and a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."' and a.KHASH='".$khash."' and a.STATUSID!=0 order by b.NAMA_TARIF ASC");  
		return $q; 
		$q->freeResult();   
	}
	
	public function orderpa_sito_insert() {
			$fpost = $this->request->getPost();
			$khash = enc_dec(1,date('ymdHi').$fpost['txtidxdaftar'].$fpost['txtjenis_layanan'].$fpost['txtjenispa'].$fpost['seldokter'].session()->get('idp'));
			$khash = str_replace('+','',$khash);
			$ip	= get_ip(); 
			$fiksasi = hand_checkbox(@$fpost['selfiksasi']);
			$kode1 = [];
			foreach($this->request->getPost('kodetarif') as $kode) {
				$kode1[] = $kode;
			}
			$jml_kode	= count($this->request->getPost('kodetarif')); 
			for ($i = 0; $i < $jml_kode	; $i++) {
				$data_ins = array(
					'KODEJASA'=> $kode1[$i],
					'QTY'=>'1',
					'IP'=>$ip,
					'KET'=>trim(@$fpost['txtcatatan']),
					'KDDOKTER'=>trim(@$fpost['seldokter']),
					'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
					'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
					'TGLDAFTAR'=>date_saveto_db(@$fpost['txttgl_permintaan']),
					'JENIS_TINDAKAN'=>trim(@$fpost['txtjenis_tindakan']),
					'DIAGNOSA'=>trim(@$fpost['txtdiag']),
					'LOKASI_SPESIMEN'=>trim(@$fpost['txtlokasi']),
					'FIKSASI'=>$fiksasi,
					'JENIS_PA'=>trim(@$fpost['txtjenispa']),
					'PEMERIKSAAN_SEBELUMNYA'=>trim(@$fpost['txtpa_sebelumnya']),
					'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
					'IDRUANG'=>@$fpost['txtidkamar'],
					'NOTT'=>@$fpost['txtnott'],
					'KHASH'=>$khash,
					'STATUSID'=>1,
					'KELAS'=>@$fpost['txtkelas'],
					'CARABAYAR'=>@$fpost['kdcarabayar'],
					'TGLPENGAMBILAN'=>date_saveto_db(@$fpost['txttgl_pengambilan']),
					'CREATED_BY'=>session()->get('idp'),
					'CREATED_DATE'=>datenow()
				);
				//print_r ($data);
				
				$this->db->table('tmp_cartorderpa')->insert($data_ins);
				
				}
		
	  }

		public function order_pa_insert_pendaftaran() {
			$fpost = $this->request->getPost();
			$khash = enc_dec(1,date('ymdHi').$id_daftar.'3'.$fpost['seldokter'].session()->get('idp'));
			$khash = str_replace('+','',$khash);
			$ip	= get_ip(); 
			
			$data_ins = array(
				'IP'=>$ip,
				'KET'=>trim(@$fpost['txtcatatan']),
				'KDDOKTER'=>trim(@$fpost['seldokter']),
				'IDXPASIEN'=>$idpasien,
				'IDXDAFTAR'=>$id_daftar,
				'TGLDAFTAR'=>date_saveto_db(@$fpost['txttgl_kunjungan']),
				'JENIS_TINDAKAN'=>'e',
				'DIAGNOSA'=>trim(@$fpost['txtdiag_awal']),
				'JENIS_PA'=>1,
				'JENIS_LAYANAN'=>3,
				'IDRUANG'=>@$fpost['selklinik'],
				'KHASH'=>$khash,
				'STATUSID'=>1,
				'KELAS'=>5,
				'CARABAYAR'=>@$fpost['selpenjamin'],
				'CREATED_BY'=>session()->get('idp'),
				'CREATED_DATE'=>datenow()
			);
				//print_r ($data);
				
				$b2 = $this->db->table('tmp_cartorderpa');
				$b2->insert($data_ins);
		}
	  
	
		public function save_add_orderpasito() {
		
			$fpost = $this->request->getPost();
		  $fiksasi = hand_checkbox(@$fpost['txtfiksasi']);
			if (is_array(@$fpost['check'])):
			$kode1 = array();
			foreach($fpost['check'] as $kode) {
				$kode1[] = $kode;
			}
			endif;
			
			$ip	= get_ip();
			$jml_kode	= count(@$fpost['check']); //count($_REQUEST['checkbox']);
			//save tmp order lab
			for($i=0; $i<$jml_kode; $i++):
				//echo $_POST['check'][$i].' - '.$_POST['selqty'][$i].'<br>';
				//check if kodejasa ada, then add quantity
				
				$pattern= $kode1[$i];
				$qty1 = $this->request->getPost('selqty_'.$pattern.'');
				$kddokter1 = (trim($this->request->getPost('seldokter_'.$pattern.''))!=='')?$this->request->getPost('seldokter_'.$pattern.''):NULL;
				$catatan1 = $this->request->getPost('txtcatatan_add_'.$pattern.'');
				
				$data_ins[$i] = array('IDXPASIEN'=>@$fpost['txtidxpasien'],
					'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
					'KODEJASA'=> $kode1[$i],
					'QTY'=>@$qty1,
					'IP'=>$ip,
					'KET'=>trim(@$fpost['txtalasan']),
					'KDDOKTER'=>@$kddokter1,
					'TGLDAFTAR'=>datenow(),
					'CARABAYAR'=>@$fpost['txtkdcarabayar'],
					'DIAGNOSA'=>trim(@$fpost['txtdiagnosa']),
					'CATATAN_ADDORDER'=>@$catatan1,
					'IDRUANG'=>@$fpost['txtidruang'],
					'NOTT'=>@$fpost['txtnott'],
					'KELAS'=>@$fpost['txtkelas'],
					'JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
					'KHASH'=>@$fpost['txtkhash'],
					'JENIS_PA'=>@$fpost['txtjenis_pa'],
					'LOKASI_SPESIMEN'=>trim(@$fpost['txtlokasi_spesimen']),
					'FIKSASI'=>@$fiksasi,
					'PEMERIKSAAN_SEBELUMNYA'=>trim(@$fpost['txtpemeriksaan_sebelumnya']),
					'JENIS_TINDAKAN'=>trim(@$fpost['txtjenis_tindakan']),
					'TGLPENGAMBILAN'=>date_saveto_db(trim(@$fpost['txttgl_pengambilan'])),
					'CREATED_BY'=>session()->get('idp'),
					'CREATED_DATE'=>datenow()
				);
			
				// print_r ($data_ins[$i]);
				// exit();
				$this->db->table('tmp_cartorderpa')->insert($data_ins[$i]);
			
			endfor;
	}
	  
	public function list_all_orderpa_sito($addwhere='') {
				$q = $this->db->query("SELECT a.*, b.NOMR, b.NAMA, b.ALAMAT, d.ID AS kdcarabayar,d.NAMA AS carabayar,c.NAMA as namaklinik, e.fullname as namadokter
		FROM tmp_cartorderpa a 
		JOIN m_pasien b ON a.IDXPASIEN = b.ID
		JOIN m_poly c ON a.IDRUANG = c.ID
		JOIN t_pendaftaran f ON f.IDXDAFTAR = a.IDXDAFTAR
		LEFT JOIN m_carabayar d ON f.IDCARABAYAR= d.ID
		LEFT JOIN v_alldokter e ON e.ID = a.KDDOKTER 
		".$addwhere." GROUP BY a.KHASH,a.IDXDAFTAR order by a.TGLDAFTAR desc LIMIT 700");
				return $q;
				$q->freeResult();
	  }
	  
	
	//   public function list_all_pemeriksaanpa_sito($addwhere='') {
	// 	$q = $this->db->query("select a.*,b.NOMR,b.NAMA,b.ALAMAT,c.IDCARABAYAR,d.LAYANAN,e.NAMA as carabayar 
	// 	from t_orderpa a 
	// 	left join m_pasien b on a.IDXPASIEN=b.ID
	// 	left join t_pendaftaran c on a.IDXDAFTAR=c.IDXDAFTAR
	// 	left join jenis_layanan d on a.JENIS_LAYANAN=d.ID 
	// 	left join m_carabayar e on c.IDCARABAYAR=e.ID
	// 	".$addwhere."  group by a.KHASH,a.IDXDAFTAR order by a.TANGGAL_ORDER desc limit 700
	// 	");
	// 	return $q;
	// 	  $q->freeResult();
	// }

	public function list_all_pemeriksaanpa_sito($addwhere='') {
    $q = $this->db->query("
        SELECT 
            a.*,
            b.NOMR,
            b.NAMA,
            b.ALAMAT,
            d.LAYANAN,
            COALESCE(cb1.NAMA, cb2.NAMA) AS carabayar

        FROM t_orderpa a 

        LEFT JOIN m_pasien b 
            ON a.IDXPASIEN = b.ID

        /* Jika JENIS_LAYANAN 2 atau 3 */
        LEFT JOIN t_pendaftaran c 
            ON a.IDXDAFTAR = c.IDXDAFTAR
            AND a.JENIS_LAYANAN IN (2,3)

        LEFT JOIN m_carabayar cb1 
            ON c.IDCARABAYAR = cb1.ID

        /* Jika JENIS_LAYANAN 4 */
        LEFT JOIN t_admission f 
            ON a.IDXDAFTAR = f.IDXDAFTAR
            AND a.JENIS_LAYANAN = 4

        LEFT JOIN m_carabayar cb2 
            ON f.KDCARABAYAR = cb2.ID

        LEFT JOIN jenis_layanan d 
            ON a.JENIS_LAYANAN = d.ID

        ".$addwhere."

        GROUP BY a.KHASH, a.IDXDAFTAR
        ORDER BY a.TANGGAL_ORDER DESC
        LIMIT 700
    ");

    return $q;
		$q->freeResult();
}	
		  
	public function pasien_pemeriksaan_pasito($idx,$idp,$khash) {
		 	$q = $this->db->query("select a.*,b.NAMA_TARIF as nama_tindakan
		from t_orderpa a
		left join m_tarif b on a.KODEJASA=b.ID
		where a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."' and a.STATUSID!=0 and a.KHASH='".$khash."' order by b.NAMA_TARIF ASC");
		  return $q;
		  $q->freeResult();
	}


	public function save_hasil_pasito() {
		$fpost = $this->request->getPost();
		$id = @$fpost['txtID'];
		$data_ins = array(
			'KHASH'=>@$fpost['txtkhash'],
			'NOLAB'=>@$fpost['txtnolab'],
			'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
			'IDXPASIEN'=>@$fpost['txtidxpasien'],
			'IDRUANG'=>@$fpost['txtidruang'],
			'NOTT'=>@$fpost['txtnott'],
			'TGLHASIL'=>date_saveto_db(@$fpost['txttgl_hasil']),
			'KDDOKTER'=>@$fpost['seldokter'],
			'MIKROSKOPIS'=>trim(@$fpost['txtmikro']),
			'MAKROSKOPIS'=>trim(@$fpost['txtmakro']),
			'KESIMPULAN'=>trim(@$fpost['txtkesimpulan']),
			'JENIS_RAWAT'=>@$fpost['txtjenis_layanan'],
			'JENIS_PA'=>@$fpost['txtjenis_pa'],
			'STATUSID'=>1
		);
		if ($id=='') {
			$data_ins += ['CREATED_BY'=>session()->get('idp'),'CREATED_DATE'=>datenow()];
			$builder = $this->db->table('t_hasilpa');
			$builder->insert($data_ins);
		} else {
			$data_ins += ['MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow()];
			$builder = $this->db->table('t_hasilpa');
			$builder->where('ID', $id);
			$builder->update($data_ins);
		}
		
	}

	public function qhasil_pa($id=0) {
		$q = $this->db->query("select * from t_hasilpa where ID='".$id."'  limit 1");
		return $q;
		$q->freeResult();
	}

	public function qhasil_pa_list($idp,$idx) {
		$q = $this->db->query("select * from t_hasilpa where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TGLHASIL DESC");
		return $q;
		$q->freeResult();
	}

	public function qhasil_pa_1($idx,$khash,$idjenis) {
		$q = $this->db->query("select * from t_hasilpa where JENIS_PA='".$idjenis."' AND IDXDAFTAR='".$idx."' and KHASH='".$khash."' and STATUSID='1' order by TGLHASIL DESC");
		return $q;
		$q->freeResult();
	}
	public function list_hasil_pa($idp,$idx,$idjenis) {
		$q = $this->db->query("select * from t_hasilpa where JENIS_PA='".$idjenis."' AND IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TGLHASIL DESC");
		return $q;
		$q->freeResult();
	}

	//e: list order PA Sitologi

	//s: list order PA Histopatologi
	public function gettarifpa_histo($khash) {
		$q = $this->db->query("select GROUP_CONCAT(DISTINCT KODEJASA ORDER BY KODEJASA SEPARATOR ',') as kodejasa from tmp_cartorderpa where KHASH='".$khash."' and JENIS_PA='2'");	
		return $q; 
		$q->freeResult();
	}
	  
	  
	public function list_orderpa_histo($idx,$idp,$jnslayanan) {
		  $q = $this->db->query("select a.TGLDAFTAR,a.TGLPENGAMBILAN,a.IDXPASIEN,a.IDXDAFTAR,a.KDDOKTER,a.STATUSID,a.KHASH
			from tmp_cartorderpa a
			 where a.IDXDAFTAR='".$idx."'
			 and a.IDXPASIEN='".$idp."' and JENIS_PA='2' and JENIS_LAYANAN='".$jnslayanan."' and a.STATUSID!=0
			 group by a.TGLDAFTAR,a.IDXPASIEN,a.IDXDAFTAR,a.KDDOKTER,a.STATUSID,a.KHASH,a.TGLPENGAMBILAN order by a.TGLDAFTAR DESC");
		  return $q; 
		  $q->freeResult();   
	}

	public function pasien_order_pahisto($idx,$idp,$khash) {
		$q = $this->db->query("select a.*,
		b.NAMA_TARIF from tmp_cartorderpa a
		left join m_tarif b on a.KODEJASA=b.ID
		where a.JENIS_PA='2' and a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."' and a.KHASH='".$khash."' and a.STATUSID!=0 order by b.NAMA_TARIF ASC");  
		return $q; 
		$q->freeResult();   
	}
	
	public function orderpa_histo_insert() {
			$fpost = $this->request->getPost();
			$khash = enc_dec(1,date('ymdHi').$fpost['txtidxdaftar'].$fpost['txtjenis_layanan'].$fpost['txtjenispa'].$fpost['seldokter'].session()->get('idp'));
			$khash = str_replace('+','',$khash);
			$ip	= get_ip(); 
			$fiksasi = hand_checkbox(@$fpost['selfiksasi']);
			$kode1 = [];
			foreach($this->request->getPost('kodetarif') as $kode) {
				$kode1[] = $kode;
			}
			$jml_kode	= count($this->request->getPost('kodetarif')); 
			for ($i = 0; $i < $jml_kode	; $i++) {
				$data_ins = array(
					'KODEJASA'=> $kode1[$i],
					'QTY'=>'1',
					'IP'=>$ip,
					'KET'=>trim(@$fpost['txtcatatan']),
					'KDDOKTER'=>trim(@$fpost['seldokter']),
					'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
					'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
					'TGLDAFTAR'=>date_saveto_db(@$fpost['txttgl_permintaan']),
					'JENIS_TINDAKAN'=>trim(@$fpost['txtjenis_tindakan']),
					'DIAGNOSA'=>trim(@$fpost['txtdiag']),
					'LOKASI_SPESIMEN'=>trim(@$fpost['txtlokasi']),
					'FIKSASI'=>$fiksasi,
					'JENIS_PA'=>trim(@$fpost['txtjenispa']),
					'PEMERIKSAAN_SEBELUMNYA'=>trim(@$fpost['txtpa_sebelumnya']),
					'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
					'IDRUANG'=>@$fpost['txtidkamar'],
					'NOTT'=>@$fpost['txtnott'],
					'KHASH'=>$khash,
					'STATUSID'=>1,
					'KELAS'=>@$fpost['txtkelas'],
					'CARABAYAR'=>@$fpost['kdcarabayar'],
					'TGLPENGAMBILAN'=>date_saveto_db(@$fpost['txttgl_pengambilan']),
					'CREATED_BY'=>session()->get('idp'),
					'CREATED_DATE'=>datenow()
				);
				//print_r ($data);
				
				$this->db->table('tmp_cartorderpa')->insert($data_ins);
				
				}
		
	}

		public function save_add_orderpahisto() {
			$fpost = $this->request->getPost();
		  $fiksasi = hand_checkbox(@$fpost['txtfiksasi']);
			if (is_array(@$fpost['check'])):
			$kode1 = array();
			foreach($fpost['check'] as $kode) {
				$kode1[] = $kode;
			}
			endif;
			
			$ip	= get_ip();
			$jml_kode	= count(@$fpost['check']); //count($_REQUEST['checkbox']);
			//save tmp order lab
			for($i=0; $i<$jml_kode; $i++):
				//echo $_POST['check'][$i].' - '.$_POST['selqty'][$i].'<br>';
				//check if kodejasa ada, then add quantity
				
				$pattern= $kode1[$i];
				$qty1 = $this->request->getPost('selqty_'.$pattern.'');
				$kddokter1 = (trim($this->request->getPost('seldokter_'.$pattern.''))!=='')?$this->request->getPost('seldokter_'.$pattern.''):NULL;
				$catatan1 = $this->request->getPost('txtcatatan_add_'.$pattern.'');
				
				$data_ins[$i] = array('IDXPASIEN'=>@$fpost['txtidxpasien'],
					'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
					'KODEJASA'=> $kode1[$i],
					'QTY'=>@$qty1,
					'IP'=>$ip,
					'KET'=>trim(@$fpost['txtalasan']),
					'KDDOKTER'=>@$kddokter1,
					'TGLDAFTAR'=>datenow(),
					'CARABAYAR'=>@$fpost['txtkdcarabayar'],
					'DIAGNOSA'=>trim(@$fpost['txtdiagnosa']),
					'CATATAN_ADDORDER'=>@$catatan1,
					'IDRUANG'=>@$fpost['txtidruang'],
					'NOTT'=>@$fpost['txtnott'],
					'KELAS'=>@$fpost['txtkelas'],
					'JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
					'KHASH'=>@$fpost['txtkhash'],
					'JENIS_PA'=>@$fpost['txtjenis_pa'],
					'LOKASI_SPESIMEN'=>trim(@$fpost['txtlokasi_spesimen']),
					'FIKSASI'=>@$fiksasi,
					'PEMERIKSAAN_SEBELUMNYA'=>trim(@$fpost['txtpemeriksaan_sebelumnya']),
					'JENIS_TINDAKAN'=>trim(@$fpost['txtjenis_tindakan']),
					'TGLPENGAMBILAN'=>date_saveto_db(trim(@$fpost['txttgl_pengambilan'])),
					'CREATED_BY'=>session()->get('idp'),
					'CREATED_DATE'=>datenow()
				);
			
				// print_r ($data_ins[$i]);
				// exit();
				$this->db->table('tmp_cartorderpa')->insert($data_ins[$i]);
			
			endfor;
		}
	  
	public function list_all_orderpa_histo($addwhere='') {
				$q = $this->db->query("SELECT a.*, b.NOMR, b.NAMA, b.ALAMAT, d.ID AS kdcarabayar,d.NAMA AS carabayar,c.NAMA as namaklinik, e.fullname as namadokter
		FROM tmp_cartorderpa a 
		JOIN m_pasien b ON a.IDXPASIEN = b.ID
		JOIN m_poly c ON a.IDRUANG = c.ID
		JOIN t_pendaftaran f ON f.IDXDAFTAR = a.IDXDAFTAR
		LEFT JOIN m_carabayar d ON f.IDCARABAYAR= d.ID
		LEFT JOIN v_alldokter e ON e.ID = a.KDDOKTER 
		".$addwhere." GROUP BY a.KHASH,a.IDXDAFTAR order by a.TGLDAFTAR desc LIMIT 700");
				return $q;
				$q->freeResult();
	}

	// public function list_all_pemeriksaanpa_histo($addwhere='') {
	// 	$q = $this->db->query("select a.*,b.NOMR,b.NAMA,b.ALAMAT,c.IDCARABAYAR,d.LAYANAN,e.NAMA as carabayar 
	// 	from t_orderpa a 
	// 	left join m_pasien b on a.IDXPASIEN=b.ID
	// 	left join t_pendaftaran c on a.IDXDAFTAR=c.IDXDAFTAR
	// 	left join jenis_layanan d on a.JENIS_LAYANAN=d.ID 
	// 	left join m_carabayar e on c.IDCARABAYAR=e.ID
	// 	".$addwhere."  group by a.KHASH,a.IDXDAFTAR order by a.TANGGAL_ORDER desc limit 700
	// 	");
	// 	return $q;
	// 	$q->freeResult();
	// }

		public function list_all_pemeriksaanpa_histo($addwhere='') {
    $q = $this->db->query("
        SELECT 
            a.*,
            b.NOMR,
            b.NAMA,
            b.ALAMAT,
            d.LAYANAN,
            COALESCE(cb1.NAMA, cb2.NAMA) AS carabayar

        FROM t_orderpa a 

        LEFT JOIN m_pasien b 
            ON a.IDXPASIEN = b.ID

        /* Jika JENIS_LAYANAN 2 atau 3 */
        LEFT JOIN t_pendaftaran c 
            ON a.IDXDAFTAR = c.IDXDAFTAR
            AND a.JENIS_LAYANAN IN (2,3)

        LEFT JOIN m_carabayar cb1 
            ON c.IDCARABAYAR = cb1.ID

        /* Jika JENIS_LAYANAN 4 */
        LEFT JOIN t_admission f 
            ON a.IDXDAFTAR = f.IDXDAFTAR
            AND a.JENIS_LAYANAN = 4

        LEFT JOIN m_carabayar cb2 
            ON f.KDCARABAYAR = cb2.ID

        LEFT JOIN jenis_layanan d 
            ON a.JENIS_LAYANAN = d.ID

        ".$addwhere."

        GROUP BY a.KHASH, a.IDXDAFTAR
        ORDER BY a.TANGGAL_ORDER DESC
        LIMIT 700
    ");

    return $q;
		$q->freeResult();
	}	

	public function pasien_pemeriksaan_pahisto($idx,$idp,$khash) {
		$q = $this->db->query("select a.*,b.NAMA_TARIF as nama_tindakan
		from t_orderpa a
		left join m_tarif b on a.KODEJASA=b.ID
		where a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."' and a.STATUSID!=0 and a.KHASH='".$khash."' order by b.NAMA_TARIF ASC");
		return $q;
		$q->freeResult();
	}

	public function save_hasil_pahisto() {
		$fpost = $this->request->getPost();
		$id = @$fpost['txtID'];
		$data_ins = array(
			'KHASH'=>@$fpost['txtkhash'],
			'NOLAB'=>@$fpost['txtnolab'],
			'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
			'IDXPASIEN'=>@$fpost['txtidxpasien'],
			'IDRUANG'=>@$fpost['txtidruang'],
			'NOTT'=>@$fpost['txtnott'],
			'TGLHASIL'=>date_saveto_db(@$fpost['txttgl_hasil']),
			'KDDOKTER'=>@$fpost['seldokter'],
			'MIKROSKOPIS'=>trim(@$fpost['txtmikro']),
			'MAKROSKOPIS'=>trim(@$fpost['txtmakro']),
			'KESIMPULAN'=>trim(@$fpost['txtkesimpulan']),
			'JENIS_RAWAT'=>@$fpost['txtjenis_layanan'],
			'JENIS_PA'=>@$fpost['txtjenis_pa'],
			'STATUSID'=>1
		);
		if ($id=='') {
			$data_ins += ['CREATED_BY'=>session()->get('idp'),'CREATED_DATE'=>datenow()];
			$builder = $this->db->table('t_hasilpa');
			$builder->insert($data_ins);
		} else {
			$data_ins += ['MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow()];
			$builder = $this->db->table('t_hasilpa');
			$builder->where('ID', $id);
			$builder->update($data_ins);
		}
		
	}

	//e: list order PA Histopatologi

	//s: list order radiologi
	public function jenistarif_rad() {
		$q = $this->db->query("select * from m_kelompok_tarif where STATUSID=1 and ID IN (19,20,21) order by NAMA asc");    
		return $q; 
		$q->freeResult();
		 
	  }

	  public function gettarif_rad($khash) {
		$q = $this->db->query("select GROUP_CONCAT(DISTINCT KODEJASA ORDER BY KODEJASA SEPARATOR ',') as kodejasa from tmp_cartorderrad where KHASH='".$khash."'");	
		return $q; 
		$q->freeResult();
	  }
	  
	  public function alltarif_rad() {
		$q = $this->db->query("select * from v_tarif_rad where order by NAMA_TARIF asc");    
		return $q; 
		$q->freeResult();
	  }

	  public function list_order_rad($idx,$idp,$jnslayanan) {
		$q = $this->db->query("select a.*
	  from tmp_cartorderrad a
		   where a.IDXDAFTAR='".$idx."'
		   and a.IDXPASIEN='".$idp."' and  JENIS_LAYANAN IN (".$jnslayanan.") and a.STATUSID!=0
		   group by a.TGLDAFTAR,a.IDXPASIEN,a.IDXDAFTAR,a.KDDOKTER,a.STATUSID,a.KHASH,a.TGLPENGAMBILAN order by a.TGLDAFTAR DESC");
		return $q; 
		$q->freeResult();   
	}
	
	public function pasien_order_rad($idx,$idp,$khash) {
	  $q = $this->db->query("select a.*,b.NAMA_TARIF
	  from tmp_cartorderrad a
	  left join v_tarif_rad b on a.KODEJASA=b.ID
	  where a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."' and a.KHASH='".$khash."' and a.STATUSID!=0 order by b.NAMA_TARIF ASC");  
	  return $q; 
	 $q->freeResult();   
	}
	
	public function orderrad_insert() {
	  $fpost = $this->request->getPost();
	  $khash = enc_dec(1,date('ymdHi').$fpost['txtidxdaftar'].$fpost['txtjenis_layanan'].$fpost['seldokter'].session()->get('idp'));
	  $khash = str_replace('+','',$khash);
	  $ip	= get_ip(); 
	  $kode1 = [];
	  foreach($this->request->getPost('kodetarif') as $kode) {
		  $kode1[] = $kode;
	  }
	  $jml_kode	= count($this->request->getPost('kodetarif')); 
	  for ($i = 0; $i < $jml_kode; $i++) {
		  $data_ins = array(
			'KODEJASA'=> $kode1[$i],
			'QTY'=>'1',
			'IP'=>$ip,
			'KET'=>trim(@$fpost['txtcatatan']),
			'KDDOKTER'=>trim(@$fpost['seldokter']),
			'IDXPASIEN'=>trim(@$fpost['txtidxpasien']),
			'IDXDAFTAR'=>trim(@$fpost['txtidxdaftar']),
			'TGLDAFTAR'=>date_saveto_db(@$fpost['txttgl_permintaan']),
			'DIAGNOSA'=>trim(@$fpost['txtdiag']),
			'PEMERIKSAAN_SEBELUMNYA'=>trim(@$fpost['txtpemeriksaan_sebelumnya']),
			'JENIS_LAYANAN'=>trim(@$fpost['txtjenis_layanan']),
			'IDRUANG'=>@$fpost['txtidkamar'],
			'NOTT'=>@$fpost['txtnott'],
			'KHASH'=>$khash,
			'STATUSID'=>1,
			'KELAS'=>@$fpost['txtkelas'],
			'CARABAYAR'=>@$fpost['kdcarabayar'],
			'CREATED_DATE'=>datenow(),
			'CREATED_BY'=>session()->get('idp')
		  );
		  /*print_r ($data_ins);
		  exit();*/
		  $builder = $this->db->table('tmp_cartorderrad');
		  $builder->insert($data_ins);
		 
		}
	}

	public function order_rad_insert_pendaftaran() {
		$fpost = $this->request->getPost();
		$khash = enc_dec(1,date('ymdHi').$id_daftar.'3'.$fpost['seldokter'].session()->get('idp'));
		$khash = str_replace('+','',$khash);
		$ip	= get_ip(); 
		
		$data_ins = array(
			'IP'=>$ip,
			'KET'=>trim(@$fpost['txtcatatan']),
			'KDDOKTER'=>trim(@$fpost['seldokter']),
			'IDXPASIEN'=>$idpasien,
			'IDXDAFTAR'=>$id_daftar,
			'TGLDAFTAR'=>date_saveto_db(@$fpost['txttgl_kunjungan']),
			'DIAGNOSA'=>trim(@$fpost['txtdiag_awal']),
			'JENIS_LAYANAN'=>3,
			'IDRUANG'=>@$fpost['selklinik'],
			'KHASH'=>$khash,
			'STATUSID'=>1,
			'KELAS'=>5,
			'CARABAYAR'=>@$fpost['selpenjamin'],
			'CREATED_BY'=>session()->get('idp'),
			'CREATED_DATE'=>datenow()
		);

			//print_r ($data);
			
			$b2 = $this->db->table('tmp_cartorderrad');
			$b2->insert($data_ins);
	}
	
	public function save_add_orderrad() {
	  
	  $fpost = $this->request->getPost();
	 
	  if (is_array(@$fpost['check'])):
	  $kode1 = array();
	  foreach($fpost['check'] as $kode) {
		$kode1[] = $kode;
	  }
	  endif;
	
	  $ip	= get_ip();
	  $jml_kode	= count(@$fpost['check']); //count($_REQUEST['checkbox']);
	  //save tmp order lab
	   for($i=0; $i<$jml_kode; $i++):
		//echo $_POST['check'][$i].' - '.$_POST['selqty'][$i].'<br>';
		//check if kodejasa ada, then add quantity
		
		$pattern= $kode1[$i];
		$qty1 = $this->request->getPost('selqty_'.$pattern.'');
		$kddokter1 = (trim($this->request->getPost('seldokter_'.$pattern.''))!=='')?$this->request->getPost('seldokter_'.$pattern.''):NULL;
		$catatan1 = $this->request->getPost('txtcatatan_add_'.$pattern.'');
		
		$data_ins[$i] = array(
		  'KODEJASA'=> $kode1[$i],
		  'QTY'=>@$qty1,
		  'IP'=>$ip,
		  'KET'=>trim(@$fpost['txtcatatan']),
		  'KDDOKTER'=>@$kddokter1,
		  'IDXPASIEN'=>@$fpost['txtidxpasien'],
		  'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
		  'CATATAN_ADDORDER'=>@$catatan1,
		  'JENIS_LAYANAN'=>@$fpost['txtjenis_layanan'],
		  'IDRUANG'=>@$fpost['txtidkamar'],
		  'NOTT'=>@$fpost['txtnott'],
		  'KELAS'=>@$fpost['txtkelas'],
		  'CARABAYAR'=>@$fpost['kdcarabayar'],
		  'CREATED_BY'=>session()->get('idp'),
		  'KHASH'=>@$fpost['txtkhash'],
		  'STATUSID'=>'1',
		  'CREATED_DATE'=>datenow(),
		  'TGLDAFTAR'=>datenow()
		);
		  $builder = $this->db->table('tmp_cartorderrad');
		  $builder->insert($data_ins[$i]);
		
	
		 /*print_r ($data_ins[$i]);
		 exit();*/
	  endfor;
	}
	

	
	public function list_all_orderrad($addwhere='') {

			$q = $this->db->query("SELECT a.*, b.NOMR, b.NAMA, b.ALAMAT, d.ID AS kdcarabayar,d.NAMA AS carabayar,c.NAMA as namaklinik, e.fullname as namadokter
	FROM tmp_cartorderrad a 
	JOIN m_pasien b ON a.IDXPASIEN = b.ID
	JOIN m_poly c ON a.IDRUANG = c.ID
	JOIN t_pendaftaran f ON f.IDXDAFTAR = a.IDXDAFTAR
	LEFT JOIN m_carabayar d ON f.IDCARABAYAR= d.ID
	LEFT JOIN v_alldokter e ON e.ID = a.KDDOKTER 
	".$addwhere." GROUP BY a.KHASH,a.IDXDAFTAR order by a.TGLDAFTAR desc LIMIT 700");
	  return $q;
		$q->freeResult();
	  }
	
	  public function list_all_pemeriksaanrad($addwhere='') {
		// $q = $this->db->query("select a.*,b.NOMR,b.NAMA,b.ALAMAT,e.IDCARABAYAR,c.LAYANAN,d.NAMA as carabayar 
		// from t_radiologi a 
		// left join m_pasien b on a.IDXPASIEN=b.ID
		// left join t_pendaftaran e on a.IDXDAFTAR=e.IDXDAFTAR
		// left join m_carabayar d on e.IDCARABAYAR=d.ID
		// left join jenis_layanan c on a.JENIS_LAYANAN=c.ID ".$addwhere." group by a.KHASH,a.IDXDAFTAR order by a.TANGGAL_ORDER desc limit 700
		// ");
		$q = $this->db->query("SELECT 
    a.*,
    b.NOMR,
    b.NAMA,
    b.ALAMAT,
    c.LAYANAN,
    COALESCE(d1.NAMA, d2.NAMA) AS carabayar

FROM t_radiologi a 

LEFT JOIN m_pasien b 
    ON a.IDXPASIEN = b.ID

/* Untuk JENIS_LAYANAN 2 atau 3 */
LEFT JOIN t_pendaftaran e 
    ON a.IDXDAFTAR = e.IDXDAFTAR 
    AND a.JENIS_LAYANAN IN (2,3)

LEFT JOIN m_carabayar d1 
    ON e.IDCARABAYAR = d1.ID

/* Untuk JENIS_LAYANAN 4 */
LEFT JOIN t_admission f 
    ON a.IDXDAFTAR = f.IDXDAFTAR 
    AND a.JENIS_LAYANAN = 4

LEFT JOIN m_carabayar d2 
    ON f.KDCARABAYAR = d2.ID

LEFT JOIN jenis_layanan c 
    ON a.JENIS_LAYANAN = c.ID

".$addwhere."

GROUP BY a.KHASH, a.IDXDAFTAR
ORDER BY a.TANGGAL_ORDER DESC
LIMIT 700");
		return $q;
		  $q->freeResult();
	  }
	  
	  public function pasien_pemeriksaan_rad($idx,$idp,$khash) {
		$q = $this->db->query("select a.*,b.NAMA_TARIF as nama_tindakan
		from t_radiologi a
		left join m_tarif b on a.KODEJASA=b.ID
		where a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."' and a.STATUSID!=0 and a.KHASH='".$khash."' order by b.NAMA_TARIF ASC");
		  return $q;
		  $q->freeResult();
	  }
	  
  	public function list_uploadrad($idp,$idx){
		$q = $this->db->query("select * from t_orderrad_file where  STATUSID='1'  AND IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' order by ID DESC");
		return $q;
		$q->freeResult();
	}
	public function order_rad_del($id) {
		$q = $this->db->query( "update tmp_cartorderrad set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where KHASH ='" . trim( $id ) . "' ");
		return $q;
		$q->freeResult();
	}
  
	public function save_hasil_expertise() {
		$fpost = $this->request->getPost();
		$id = @$fpost['txtID'];
		$nama_pemeriksaan = hand_checkbox(@$fpost['txtnama_pemeriksaan'],'#');
		$data_ins = array(
			'KHASH'=>@$fpost['txtkhash'],
			'NORAD'=>@$fpost['txtnorad'],
			'IDXDAFTAR'=>@$fpost['txtidxdaftar'],
			'IDXPASIEN'=>@$fpost['txtidxpasien'],
			'IDRUANG'=>@$fpost['txtidruang'],
			'NOTT'=>@$fpost['txtnott'],
			'TGL_HASIL'=>date_saveto_db(@$fpost['txttgl_hasil']),
			'KDDOKTER'=>@$fpost['seldokter_pembaca'],
			'NAMA_PEMERIKSAAN'=>$nama_pemeriksaan,
			'HASIL'=>trim(@$fpost['txthasil']),
			'KESIMPULAN'=>trim(@$fpost['txtkesimpulan']),
			'JENIS_RAWAT'=>@$fpost['txtjenis_layanan'],
			'STATUSID'=>1
		);
		if ($id=='') {
			$data_ins += ['CREATED_BY'=>session()->get('idp'),'CREATED_DATE'=>datenow()];
			// print_r ($data_ins);
			//  exit();
			$builder = $this->db->table('t_radiologi_expertise');
			$builder->insert($data_ins);
		} else {
			$data_ins += ['MOD_BY'=>session()->get('idp'),'MOD_DATE'=>datenow()];
			$builder = $this->db->table('t_radiologi_expertise');
			$builder->where('ID', $id);
			$builder->update($data_ins);
		}
		
	}

	public function qhasil_expertise($id) {
		$q = $this->db->query("select * from t_radiologi_expertise where ID='".$id."' and STATUSID='1'");
		return $q;
		$q->freeResult();
	}

		public function qhasil_expertise_1($idx,$khash) {
		$q = $this->db->query("select * from t_radiologi_expertise where IDXDAFTAR='".$idx."' and KHASH='".$khash."' and STATUSID='1' order by TGL_HASIL DESC");
		return $q;
		$q->freeResult();
	}

	public function qhasil_expertise_list($idp,$idx) {
		$q = $this->db->query("select * from t_radiologi_expertise where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TGL_HASIL DESC");
		return $q;
		$q->freeResult();
	}

	public function qtpl_expertise($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_radiologi_template where STATUSID=1 order by ID ASC");
		} else {
			$q = $this->db->query("select * from m_radiologi_template where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function tpl_expertise_insert()
	{
		$fpost = $this->request->getPost();
		$data_ins = array(
			'JUDUL' => trim(@$fpost['txtjudul1']),
			'KETERANGAN' => trim(@$fpost['txthasil1']),
			'KESIMPULAN' => trim(@$fpost['txtkesimpulan1']),
			'CREATED_BY' => session()->get('idp'),
			'CREATED_DATE' => datenow()
		);
		$this->db->table('m_radiologi_template')->insert($data_ins);
		
	}

	public function tpl_expertise_upd($id)
	{
		$fpost = $this->request->getPost();
		$data_ins = array(
			'JUDUL' => trim(@$fpost['txtjudul1']),
			'KETERANGAN' => trim(@$fpost['txthasil1']),
			'KESIMPULAN' => trim(@$fpost['txtkesimpulan1']),
			'MOD_BY' => session()->get('idp'),
			'MOD_DATE' => datenow()
		);
		$this->db->table('m_radiologi_template')->where('ID', $id)->update($data_ins);
	}

	public function tpl_expertise_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_radiologi_template');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function get_hasil_rad_px($idp) {
		$q = $this->db->query("select a.*,c.NORAWAT 
	from t_radiologi a 
	left join t_pendaftaran c on a.IDXDAFTAR=c.IDXDAFTAR
	where a.IDXPASIEN='".$idp."' and a.STATUSID=2 GROUP BY a.KHASH order by a.IDXORDERRAD desc");
		return $q;
		$q->freeResult();
	}
	//e: list order radiologi

	public function qpenunjang_lainnya($id=0,$idp,$idx) {
		if ($id==0) {
		  $q = $this->db->query("select * from t_penunjang_lainnya where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' ");
		} else {
		  $q = $this->db->query("select * from t_penunjang_lainnya where ID='".$id."' and IDXPASIEN='".$idp."'");
		}
		return $q;
		$q->freeResult();
	  }


	public function riwayat_penunjang_lainnya($idp) {
		$q = $this->db->query("select * from t_penunjang_lainnya where IDXPASIEN='".$idp."' and STATUSID='1' order by TGL_PEMERIKSAAN DESC");
		return $q;
		$q->freeResult();
	}
	  
	  public function qpenunjang_ecg($idp,$idx) {
		$q = $this->db->query("select * from t_penunjang_lainnya where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and JENIS='1' and STATUSID='1' ");
		return $q;
		$q->freeResult();
	  }
	  
	  public function qpenunjang_jenis($idp,$idx,$jenis) {
		$q = $this->db->query("select * from t_penunjang_lainnya where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and JENIS='".$jenis."' 
		and STATUSID='1' ");
		return $q;
		$q->freeResult();
	  }
	  
	  public function penunjang_lainnya_insert() {
	   
		$fpost = $this->request->getPost();
		$khash = enc_dec(1,date('ymdhis').session()->get('idp'));
		$khash = str_replace('+','',$khash);
		$foldernya=FCPATH."public/uploads/files/";
		$upload_path1 = "penunjang_lainnya/";
		$upload_path = $foldernya.$upload_path1;
		$upload_thumb ='';
		$files = $_FILES;
		$jmlfile = count($files['upload_files']['name']);
	  
		for ($i = 0; $i < $jmlfile; $i++) {
		  $date = date('ymd'); 
		  $nama_file = $files['upload_files']['name'][$i];
		  $path_tmp = $files['upload_files']['tmp_name'][$i];
		  $newfile = $date.'_'.cutstr(cleanteks($nama_file),100);
		  $ext = pathinfo($nama_file, PATHINFO_EXTENSION);
		 
			if (@$fpost['seltype']=='1') {
			 
			  $upload_thumb = $upload_path.'thumb/';
			  @move_uploaded_file($path_tmp, $upload_path.$newfile);
			  $this->lapp->imgresize($upload_path.$newfile,$upload_thumb.'t_'.$newfile,200,'');
			 
			} else {
			  @move_uploaded_file($path_tmp, $upload_path.$newfile);
		
			}
			$filesize = filesize($upload_path.$newfile); // bytes
			$filesize = round($filesize / 1024, 2); //kb
		   
			//echo $upload_path1;
			$data_ins = array(
			  'IDXDAFTAR' => $fpost['txtidxdaftar'],
			  'IDXPASIEN' => $fpost['txtidxpasien'],
			  'TGL_PEMERIKSAAN' => date_saveto_db(@$fpost['txttgl_pemeriksaan']),
			  'JUDUL' => trim($fpost['txtjudul_dokumen']),
			  'JENIS' => trim($fpost['seljenis_dokumen']),
			  'NAMA_INSTANSI' => trim($fpost['txtinstansi']),
			  'PEMERIKSA' => trim($fpost['txtpemeriksa']),
			  'JENIS_LAYANAN'=>@$fpost['txjenis_layanan'],
			  'KHASH'=>$khash, 
			  'NAMA_FILE' => $newfile,
			  'FILETYPE' => $ext,
			  'FILESIZE' => $filesize,
			  'TYPE' => $fpost['seltype'],
			  'STATUSID' => 1
			);
			//print_r ($data);
			$data_ins += ['CREATED_DATE'=>datenow(),'CREATED_BY'=>session()->get('idp')]; 
			$builder = $this->db->table('t_penunjang_lainnya');
			$builder->insert($data_ins);
		  }
		
	  }
	  
	  public function penunjang_lainnya_upd($id) {
		//$filepath = $filename = $filesize ='';
		$fpost = $this->request->getPost();
		if ($fpost['txtstatus_edit']=='Keep') {
		  $data_ins = array(
			'IDXDAFTAR' => $fpost['txtidxdaftar'],
			'IDXPASIEN' => $fpost['txtidxpasien'],
			'TGL_PEMERIKSAAN' => date_saveto_db(@$fpost['txttgl_pemeriksaan']),
			'JUDUL' => trim($fpost['txtjudul_dokumen']),
			'JENIS' => trim($fpost['seljenis_dokumen']),
			'NAMA_INSTANSI' => trim($fpost['txtinstansi']),
			'PEMERIKSA' => trim($fpost['txtpemeriksa']),
			'TYPE' => $fpost['seltype']
		  );

		   $data_ins += ['MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp')]; 
		   $builder = $this->db->table('t_penunjang_lainnya'); 	
		   $builder->where('ID', $id);
			$builder->update($data_ins);
		} else if ($fpost['txtstatus_edit']=='Change') {
		  $foldernya=UPLOAD_PATH."files/";
		  $upload_path1 = "penunjang_lainnya/";
		  $upload_path = $foldernya.$upload_path1;
		  $upload_thumb ='';
		  $files = $_FILES;
		  $jmlfile = count($files['upload_files']['name']);
		
		  for ($i = 0; $i < $jmlfile; $i++) {
		  
			  $date = date('ymd'); 
			  $nama_file = $files['upload_files']['name'][$i];
			  $path_tmp = $files['upload_files']['tmp_name'][$i];
			  $newfile = $date.'_'.cutstr(cleanteks($nama_file),100);
			  $ext = pathinfo($nama_file, PATHINFO_EXTENSION);
			  if ($fpost['seltype']=='1') {
				$upload_thumb = $upload_path.'thumb/';
				@move_uploaded_file($path_tmp, $upload_path.$newfile);
				$this->lapp->imgresize($upload_path.$newfile,$upload_thumb.'t_'.$newfile,200,'');
			  } else {
				@move_uploaded_file($path_tmp, $upload_path.$newfile);
			  }
			  $filesize = filesize($upload_path.$newfile); // bytes
			  $filesize = round($filesize / 1024, 2); //kb
			 
		   
			  $data_ins = array(
				'IDXDAFTAR' => $fpost['txtidxdaftar'],
				'IDXPASIEN' => $fpost['txtidxpasien'],
				'TGL_PEMERIKSAAN' => date_saveto_db(@$fpost['txttgl_pemeriksaan']),
				'JUDUL' => trim($fpost['txtjudul_dokumen']),
				'JENIS' => trim($fpost['seljenis_dokumen']),
				'NAMA_INSTANSI' => trim($fpost['txtinstansi']),
				'PEMERIKSA' => trim($fpost['txtpemeriksa']),
				'NAMA_FILE' => $newfile,
				'FILETYPE' => $ext,
				'FILESIZE' => $filesize,
				'TYPE' => $fpost['seltype']
				);
				$data_ins += ['MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp')]; 
				$builder = $this->db->table('t_penunjang_lainnya'); 	
				$builder->where('ID', $id);
				 $builder->update($data_ins);
				
			  //print_r ($data);
		   
		  }
		}
	  }
	  
	  
	  public function penunjang_lainnya_del($id) {
		$data_upd = ['MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp'),'STATUSID'=>0]; 
		$builder = $this->db->table('t_penunjang_lainnya');
		$builder->where('ID',$id);
		$builder->update($data_upd);
		
	  }

	  public function getmax_nomer_penunjang($tgl,$jenis) {
		$q = $this->db->query( "select MAX(nomer) as maxno from no_penunjang where tanggal='".$tgl."' and jenis='".$jenis."' limit 1");
	   
		return $q;
		$q->freeResult();
	  }
	  
	  public function ins_nomer_penunjang($nomer,$jenis) {
		$data_ins = ['nomer'=>$nomer,'jenis'=>$jenis,'tanggal'=>date('ym')];
		$this->db->table('no_penunjang')->insert($data_ins);
		$q->freeResult();
	  }


		/* s: gizi */
public function qasuhan_gizi($idx,$jenis_layanan) {
  $q = $this->db->query("select * from t_asuhan_gizi where IDXDAFTAR='".$idx."' 
  and STATUSID='1' and JENIS_LAYANAN='".$jenis_layanan."' ");
  return $q;
  $q->freeResult();
}

public function get_asuhan_gizi($idx,$id=0) {
  if ($id==0) {
    $q = $this->db->query("select * from t_asuhan_gizi where  IDXDAFTAR='".$idx."' and STATUSID='1' ");
  } else {
  $q = $this->db->query("select * from t_asuhan_gizi where  IDXDAFTAR='".$idx."' and ID='".$id."' limit 1");
  }
  return $q;
  $q->freeResult();
}

public function ahligizi_x_diagnosis($idxdaftar,$koderm='') {
  $q = $this->db->query("select a.CREATED_BY,a.IDXDAFTAR,a.KODE_RM from t_asuhan_gizi a where  a.IDXDAFTAR='".$idxdaftar."' and a.KODE_RM='".$koderm."' and a.STATUSID='1' order by  a.ID DESC LIMIT 1");
  return $q;
  $q->freeResult();
}

public function asgizi_print_counter($idxpasien,$idxdaftar,$koderm) {
  $q = $this->db->query("SELECT a.PRINT_COUNTER FROM t_asuhan_gizi a
      WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.KODE_RM='".$koderm."' ORDER BY a.ID DESC limit 1");
 
  $rcounter = $q->getResultArray();
  return @$rcounter[0]['PRINT_COUNTER'];
  
}

//s: diet makanan
  public function qdiet_makanan($addwhere='',$limit='') {
		$q = $this->db->query("SELECT xx.*,b.NOMR,b.NAMA AS namapasien, b.id, b.ALAMAT, b.IDKOTA, b.TGLLAHIR, b.JENISKELAMIN, 
		CASE 
        WHEN xx.JENIS_RAWAT = 4 THEN (select x1.NAMA from m_ruang x1 where x1.ID=xx.IDRUANG)
        ELSE (select x2.NAMA from m_poly x2 where x2.ID=xx.IDRUANG)
    END AS namaruang
		FROM t_diet_khusus xx
LEFT JOIN m_pasien b ON xx.IDXPASIEN = b.ID ".$addwhere." ORDER BY xx.TANGGAL DESC, b.NAMA ASC, xx.SHIFT DESC ".$limit."");
		return $q;
		$q->freeResult();
	}
	
	
	public function qdiet_makanan1($addwhere='') {
		
		$q = $this->db->query("SELECT xx.*,b.NOMR,b.NAMA AS namapasien, b.id, b.ALAMAT, b.IDKOTA, b.TGLLAHIR, b.JENISKELAMIN, 
		CASE 
        WHEN xx.JENIS_RAWAT = 4 THEN (select x1.NAMA from m_ruang x1 where x1.ID=xx.IDRUANG)
        ELSE (select x2.NAMA from m_poly x2 where x2.ID=xx.IDRUANG)
    END AS namaruang
		FROM t_diet_khusus xx
LEFT JOIN m_pasien b ON xx.IDXPASIEN = b.ID ".$addwhere."
ORDER BY xx.TANGGAL DESC, xx.SHIFT ASC");
		return $q;

		$q->freeResult();
	}
	
	public function qdiet_makanan_latest($addwhere='') {
		$q = $this->db->query("SELECT * FROM v_diet_khusus_latest ".$addwhere." order by NAMA ASC");
		return $q;
		$q->freeResult();
	}
   //e: diet makanan

/* e: gizi */

  
}