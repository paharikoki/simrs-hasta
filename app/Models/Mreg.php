<?php
/* sepecific registration model by irfani@gmail.com created on 6 dec 2023*/
namespace App\Models;
use CodeIgniter\Model;

class Mreg extends Model {
   
    public function __construct(){
        $this->request = \Config\Services::request();
        $this->db = db_connect();
				$this->dbfarmasi = db_connect('dbfarmasi');
    }
    
   //s:pasien
	public function pasien_max_nomr() {
		$q = $this->db->query("select ID,NOMR as maxid from m_pasien order by ID desc limit 1");
		 return $q;
	}
	
	public function pasien_max_id() {
	$q = $this->db->query("select max(ID) as maxid from m_pasien limit 1");
		return $q;
	}

	public function pasien_nomr($id) {
		$q = $this->db->query("select a.* from m_pasien a left
		join t_pendaftaran b on TRIM(a.NOMR)=TRIM(b.NOMR)
		where TRIM(a.NOMR)='".$id."' and a.STATUSID='1' order by a.ID desc limit 1");
		return $q;
		$q->freeResult();
	}

	public function qpasien($id) {
		$q = $this->db->query("select * from m_pasien where ID=".$id." limit 1");
		return $q;
		$q->freeResult();
	}
	
	//e: pasien
	//
	//s: t _pendaftaran
	public function daftar_max_id() {
	$q = $this->db->query("select max(IDXDAFTAR) as maxid from t_pendaftaran limit 1");
		return $q;
	}

	public function daftar_max_id2() {
	$q = $this->db->query("select IDXDAFTAR, NOMR FROM t_pendaftaran ORDER BY IDXDAFTAR DESC LIMIT 1");
		return $q;
	}
	
	public function daftar_max_id3($id) {
	$q = $this->db->query("select IDXDAFTAR,IDXPASIEN,NOMR FROM t_pendaftaran where IDXPASIEN='".$id."' ORDER BY IDXDAFTAR DESC LIMIT 1");
		return $q;
	}


	public function daftar_get($idx,$idp) {
		//$q = $this->db->get_where('t_pendaftaran',array('IDXDAFTAR'=>$idx,'IDXPASIEN'=>$idp));
		$q = $this->db->table('t_pendaftaran')
              ->where([
                  'IDXDAFTAR' => $idx,
                  'IDXPASIEN' => $idp
              ])
              ->get();

		return $q;
	}
	
	public function daftar_get2($idpasien,$nomr) {
		// $q = $this->db->get_where('t_pendaftaran',array('IDXPASIEN'=>$idpasien,'NOMR'=>$nomr));
		$q = $this->db->table('t_pendaftaran')
							->where([
									'IDXPASIEN' => $idpasien,
									'NOMR' => $nomr
							])
							->get();
		return $q;
	}
	
	public function pendaftaran_x_usernip($idxdaftar) {
		$q = $this->db->query("select a.CREATED_BY,b.FIRSTNAME,b.LASTNAME from t_pendaftaran a left join employees b on a.ID=b.CREATED_BY where a.IDXDAFTAR=".$idxdaftar."");
		return $q;
	}

	public function norawat_max() {
		$q = $this->db->query("select MAX(LAST_NUMBER) maxid from t_pendaftaran_log where TANGGAL=CURDATE()");
		return $q;
	}

	public function qpendaftaran_x_pasien($idx) {
		$q = $this->db->query("select a.*,b.* from t_pendaftaran a left join  m_pasien b on a.IDXPASIEN=b.ID where a.IDXDAFTAR=".$idx." limit 1");
		return $q;
		$q->freeResult();
	}
	//e: t_pendaftaran



	//s: billing
	public function hitung_billing($idxpasien,$norawat) {
		$totaltarif = 0 ;
		$q = $this->db->query("select SUM(TARIFRS) as jumlahbayar from t_billing_detail 
		where  IDXPASIEN='".$idxpasien."' and NORAWAT='".$norawat."' and STATUS!='BATAL'");
		/*$row = $q->getResult('array');
		$totaltarif = $row[0]['jumlahbayar'];
		return $totaltarif;*/
		return $q;
	}

	public function upd_total_billing($idxpasien,$norawat) {
		$qtot_bill = $this->hitung_billing($idxpasien,$norawat);  
		$rtot_bill = $qtot_bill->getResultArray();
		$totaltarif = @$rtot_bill[0]['jumlahbayar'];

		$builder1 = $this->db->table('t_billing');
		$builder1->set('TOTTARIFRS',$totaltarif);
		$builder1->where('NORAWAT', $norawat);
		$builder1->where('IDXPASIEN', $idxpasien);
		$builder1->update();
		
	}

	//s: list billing pasien rajal
  public function qbillrajal($idxpasien,$idxdaftar) {
    $q	= $this->db->query("SELECT a.IDXBILL,a.IDXPASIEN,a.IDXDAFTAR,a.NORAWAT,a.IDTARIF, a.KDDOKTER,a.TARIFRS AS harga, 
    a.QTY,(a.TARIFRS * a.QTY) AS subtotal,a.KERINGANAN,a.CREATED_BY,a.CREATED_DATE,a.PETUGAS_INPUT, a.STATUS, a.TGL_BAYAR,b.NAMA_TARIF as nama_jasa
    FROM t_billing_detail a 
    LEFT JOIN m_tarif b ON a.IDTARIF  = b.ID
    WHERE a.IDXPASIEN='".$idxpasien."' AND a.STATUS !='BATAL' AND  a.IDXDAFTAR ='".$idxdaftar."'
    order by a.CREATED_DATE ASC");
    return $q;
    $q->freeResult();
  }

  public function qbillrajal_1($idxpasien,$norawat) {
    $q	= $this->db->query("SELECT a.IDXBILL,a.IDXPASIEN,a.IDXDAFTAR,a.NORAWAT,a.IDTARIF,a.KDDOKTER, a.TARIFRS AS harga, 
    a.QTY,(a.TARIFRS * a.QTY) AS subtotal,a.KERINGANAN,a.CREATED_BY,a.CREATED_DATE,a.PETUGAS_INPUT, a.STATUS, a.TGL_BAYAR,b.NAMA_TARIF as nama_jasa,b.ID_KELOMPOK
    FROM t_billing_detail a 
    LEFT JOIN m_tarif b ON a.IDTARIF  = b.ID
    WHERE a.IDXPASIEN='".$idxpasien."' AND a.STATUS !='BATAL' AND  a.NORAWAT ='".$norawat."' and a.JENIS_LAYANAN!=4
    order by a.CREATED_DATE  ASC");
    return $q;
    $q->freeResult();
  }
  
  // public function qbillrajal_status($idxpasien,$norawat,$status) {
  //   $q	= $this->db->query("SELECT a.*, b.NAMA_TARIF AS nama_jasa,b.ID_KELOMPOK 
  //   FROM t_billing_detail a 
  //   LEFT JOIN m_tarif b ON a.IDTARIF  = b.ID
  //   WHERE  a.NORAWAT ='".$norawat."' and a.IDXPASIEN='".$idxpasien."' and a.JENIS_LAYANAN!=4 AND a.STATUS='".$status."' 
  //   order by a.CREATED_DATE ASC");
  //   return $q;
  //   $q->freeResult();
  // }

	public function qbillrajal_status($idxpasien,$norawat,$status) {
    $q	= $this->db->query("SELECT a.*, b.NAMA_TARIF AS nama_jasa,b.ID_KELOMPOK 
    FROM t_billing_detail a 
    LEFT JOIN m_tarif b ON a.IDTARIF  = b.ID
    WHERE  a.NORAWAT ='".$norawat."' and a.IDXPASIEN='".$idxpasien."' AND a.STATUS='".$status."' and a.JENIS_LAYANAN!=4
    order by a.CREATED_DATE ASC");
    return $q;
    $q->freeResult();
  }

	public function qbillrajal_all_status($idxpasien,$norawat) {
    $q	= $this->db->query("SELECT a.*, b.NAMA_TARIF  AS nama_jasa,b.ID_KELOMPOK 
    FROM t_billing_detail a 
    LEFT JOIN m_tarif b ON a.IDTARIF  = b.ID
    WHERE  a.NORAWAT ='".$norawat."' and a.IDXPASIEN='".$idxpasien."' and a.JENIS_LAYANAN!=4
    order by a.CREATED_DATE ASC");
    return $q;
    $q->freeResult();
  }

  public function billing_trx_lunas($id) {
	  $data = array('STATUS'=>'LUNAS','SELESAI'=>datenow()); 
    $this->db->table('t_billing_detail')->where('IDXBILL', $id)->update($data);
  }
  public function billing_trx_batal($id) {
	  $data = array('STATUS'=>'BATAL','SELESAI'=>datenow());
	  $this->db->table('t_billing_detail')->where('IDXBILL', $id)->update($data);     
  }
  //e:list billing pasien rajal

  //s: biaya obat 
  public function  qobat_apotik($idxpasien,$idxdaftar) {
		
		$q =  $this->dbfarmasi->query("select a.*,b.NAMA as namadepo from t_billing_obat a left join f_depo b on a.IDDEPO=b.ID where a.IDXPASIEN='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUS IN ('final','ambil') and a.JENIS_RAWAT IN ('2','3') order by a.ID ASC");
		return $q;
	  $q->freeResult();    
	}

	public function  qobat_apotik_1($idxpasien,$idxdaftar) {
		$q =  $this->dbfarmasi->query("select a.*,b.NAMA as namadepo from t_billing_obat a left join f_depo b on a.IDDEPO=b.ID where a.IDXPASIEN='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUS IN ('final','ambil') and ISOBAT='1' order by a.ID ASC");
		return $q;
	  $q->freeResult();    
	}

	public function  get_detail_obat_apotik($idbilling) {
		$q =  $this->dbfarmasi->query("select * from t_billing_obat_detail where ID_BILLING_OBAT='".$idbilling."' order by CREATED_AT ASC");
		return $q;
	  $q->freeResult();    
	}
  //e: biaya obat

	public function  qobat_apotik_2($idxpasien,$idxdaftar) {
		$q =  $this->dbfarmasi->query("select a.*,b.NAMA as namadepo from t_billing_obat a left join f_depo b on a.IDDEPO=b.ID where a.IDXPASIEN='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUS IN ('final','ambil') and ISOBAT='0' order by a.ID ASC");
		return $q;
	  $q->freeResult();    
	}
	//e: billing rajal

	  /* s; bill ranap */
	public function qbillranap($idp,$norawat) {
		$q	= $this->db->query("SELECT b.IDXBILL,b.IDXPASIEN, b.NORAWAT, c.ID_KELOMPOK,c.ID, c.NAMA_TARIF AS nama_jasa, b.QTY,(b.TARIFRS * b.QTY) AS subtotal,
		b.IDXDAFTAR,b.NIP, b.STATUS, b.TGL_BAYAR, b.KERINGANAN,x.DEPOSIT,d.NAMA carabayar,e.nama nmruang
		FROM t_billing_detail b 
		left join t_billing x on b.NORAWAT=x.NORAWAT
		LEFT JOIN m_tarif c ON c.ID  = b.IDTARIF
		LEFT JOIN m_carabayar d ON d.ID  = b.CARABAYAR
		LEFT JOIN m_ruang e ON e.ID  = b.IDRUANG
		WHERE b.IDXPASIEN='".$idp."' AND b.STATUS !='BATAL' AND  b.NORAWAT ='".$norawat."' and b.JENIS_LAYANAN='4'
		order by b.TGL_BAYAR ASC");
		return $q;
		$q->freeResult();
	}
		 
	public function qbillranap_by_group($idp,$norawat,$kodegrup) {
		$q	= $this->db->query("SELECT b.CARABAYAR as KDCARABAYAR,b.IDXBILL,b.IDXPASIEN, b.NORAWAT,b.KDDOKTER,c.ID, c.NAMA_TARIF AS nama_jasa,c.ID_KELOMPOK, b.TARIFRS AS harga, b.QTY,(b.TARIFRS * b.QTY) AS subtotal,
		b.IDXDAFTAR,b.CREATED_BY,b.CREATED_DATE, b.STATUS, b.TGL_BAYAR, b.KERINGANAN,b.IDRUANG,b.NOTT,x.DEPOSIT,d.NAMA carabayar,e.nama nmruang
		FROM t_billing_detail b 
		left join t_billing x on b.NORAWAT=x.NORAWAT
		LEFT JOIN m_tarif c ON c.ID  = b.IDTARIF
		LEFT JOIN m_carabayar d ON d.ID  = b.CARABAYAR
		LEFT JOIN m_ruang e ON e.ID  = b.IDRUANG
		WHERE b.IDXPASIEN='".$idp."' AND b.STATUS !='BATAL' AND  b.NORAWAT ='".$norawat."'   and b.JENIS_LAYANAN='4'
		and c.ID_KELOMPOK IN (".$kodegrup.")
		order by b.TGL_BAYAR ASC,b.IDXBILL ASC");
		return $q;
		$q->freeResult();
	}

	public function qbillranap_by_group_1($idp,$norawat,$kodegrup) {
		$q	= $this->db->query("SELECT b.CARABAYAR as KDCARABAYAR,b.IDXBILL,b.IDXPASIEN, b.NORAWAT,b.KDDOKTER,c.ID, c.NAMA_TARIF AS nama_jasa,c.ID_KELOMPOK, b.TARIFRS AS harga, b.QTY,(b.TARIFRS * b.QTY) AS subtotal,
		b.IDXDAFTAR,b.CREATED_BY,b.CREATED_DATE, b.STATUS, b.TGL_BAYAR, b.KERINGANAN,b.IDRUANG,b.NOTT,x.DEPOSIT,d.NAMA carabayar,e.nama nmruang
		FROM t_billing_detail b 
		left join t_billing x on b.NORAWAT=x.NORAWAT
		LEFT JOIN m_tarif c ON c.ID  = b.IDTARIF
		LEFT JOIN m_carabayar d ON d.ID  = b.CARABAYAR
		LEFT JOIN m_ruang e ON e.ID  = b.IDRUANG
		WHERE b.IDXPASIEN='".$idp."' AND b.STATUS !='BATAL' AND  b.NORAWAT ='".$norawat."'   and b.JENIS_LAYANAN='4'
		and c.ID_KELOMPOK IN (".$kodegrup.")
		order by b.TGL_BAYAR ASC,b.IDXBILL ASC");
		return $q;
		$q->freeResult();
	}
	
	public function qbillranap_akomodasi($idp,$norawat) {
		$q	= $this->db->query("SELECT b.IDXBILL,b.IDTARIF,b.CARABAYAR as KDCARABAYAR,b.IDXBILL,b.IDXPASIEN, b.ID_ADMISSION,b.NORAWAT,b.IDHISRANAP,b.JENIS_LAYANAN, c.NAMA_TARIF AS nama_jasa,c.ID_KELOMPOK, b.TARIFRS AS harga, b.QTY,(b.TARIFRS * b.QTY) AS subtotal,
		b.IDXDAFTAR,b.CREATED_BY,b.CREATED_DATE, b.STATUS, b.TGL_BAYAR, b.KERINGANAN,b.IDRUANG,b.NOTT,x.DEPOSIT,d.NAMA carabayar,e.nama nmruang
		FROM t_billing_detail b 
		left join t_billing x on b.NORAWAT=x.NORAWAT
		LEFT JOIN m_tarif c ON c.ID  = b.IDTARIF
		LEFT JOIN m_carabayar d ON d.ID  = b.CARABAYAR
		LEFT JOIN m_ruang e ON e.ID  = b.IDRUANG
		WHERE b.IDXPASIEN ='".$idp."'  AND b.STATUS !='BATAL' and b.NORAWAT ='".$norawat."'  and b.JENIS_LAYANAN='4'
		and c.ID_KELOMPOK='4'
		order by b.TGL_BAYAR ASC,b.IDXBILL ASC");
		return $q;
		$q->freeResult();
	}
		 
	public function qbillranap_by_group_lain($idp,$norawat,$kodegrup) {
		$q	= $this->db->query("SELECT b.CARABAYAR as KDCARABAYAR,b.IDXBILL,b.IDXPASIEN, b.NORAWAT,b.KDDOKTER,c.ID, c.NAMA_TARIF AS nama_jasa,c.ID_KELOMPOK, b.TARIFRS AS harga, b.QTY,(b.TARIFRS * b.QTY) AS subtotal,
		b.IDXDAFTAR,b.CREATED_BY,b.CREATED_DATE, b.STATUS, b.TGL_BAYAR, b.KERINGANAN,b.IDRUANG,b.NOTT,x.DEPOSIT,d.NAMA carabayar,e.nama nmruang
		FROM t_billing_detail b 
		left join t_billing x on b.NORAWAT=x.NORAWAT
		LEFT JOIN m_tarif c ON c.ID  = b.IDTARIF
		LEFT JOIN m_carabayar d ON d.ID  = b.CARABAYAR
		LEFT JOIN m_ruang e ON e.ID  = b.IDRUANG
		WHERE b.IDXPASIEN='".$idp."' AND b.STATUS !='BATAL' AND  b.NORAWAT ='".$norawat."' and b.JENIS_LAYANAN='4'
		and c.ID_KELOMPOK NOT IN (".$kodegrup.")
		order by b.TGL_BAYAR ASC,b.IDXBILL ASC");
		return $q;
		$q->freeResult();
	}
		/* e: bill ranap */ 

	//s: hutang pasien
	public function qhutangpasien($id=0)
	{ 
	  if ($id==0) {
	   	$q = $this->db->query("select * from t_hutang_pasien where STATUSID=1 order by NAMA ASC");
	  } else {
			$q = $this->db->query("select * from t_hutang_pasien where ID='" . $id . "' LIMIT 1");  
	  }
	  return $q;
	  $q->freeResult(); 
	}

	public function qhutangpasien_by_idpasien($idp)
	{ 
	   	$q = $this->db->query("select * from t_hutang_pasien where STATUSID=1 and IDXPASIEN='" . trim($idp) . "' order by TANGGAL DESC");
	  return $q;
	  $q->freeResult(); 
	}

	public function hutangpasien_insert()
	{
		$qcek = $this->db->query("select ID from m_pasien where NOMR='".trim($this->request->getPost('txtnorm'))."' limit 1")->getRow();
		if (!empty($qcek)) {
			$idpasien = $qcek->ID;
		} else {
			$idpasien = 0;
		}
	
		$data = array(
			'IDXPASIEN'=>$idpasien,	
			'NAMA' => trim($this->request->getPost('txtnama')),
			'NOMR' => trim($this->request->getPost('txtnorm')),
			'TANGGAL' => date_saveto_db($this->request->getPost('txttgl')),
			'HUTANG' => trim($this->request->getPost('txthutang')),
			'KETERANGAN' => trim($this->request->getPost('txtketerangan')),
			'CREATED_DATE' => datenow(),
			'CREATED_BY' => session()->get('idp')
		);
		$builder = $this->db->table('t_hutang_pasien');
		$builder->insert($data);
	}

	public function hutangpasien_upd($id)
	{
		$data = array(
			'IDXPASIEN'=>trim($this->request->getPost('txtidp')),	
			'NAMA' => trim($this->request->getPost('txtnama')),
			'NOMR' => trim($this->request->getPost('txtnorm')),
			'TANGGAL' => date_saveto_db($this->request->getPost('txttgl')),
			'HUTANG' => trim($this->request->getPost('txthutang')),
			'KETERANGAN' => trim($this->request->getPost('txtketerangan')),
			'MOD_DATE' => datenow(),
			'MOD_BY' => session()->get('idp')
		);
		$builder = $this->db->table('t_hutang_pasien');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function hutangpasien_del($id)
	{
		$data = array('STATUSID' => 0,'MOD_DATE' => datenow(),'MOD_BY' => session()->get('idp'));
		$builder = $this->db->table('t_hutang_pasien');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function qhutangpasien_total() {
		$q = $this->db->query("select sum(HUTANG) as total from t_hutang_pasien where STATUSID=1");
		$row = $q->getResult('array');
		return $row[0]['total'];
		$q->freeResult();
	}
	//e: hutang pasien

	public function qtotal_bill_farmasi($idbill) {
		$q = $this->dbfarmasi->query("select SUM(TOTAL) as TOTAL from t_billing_obat_detail where ID_BILLING_OBAT='".trim($idbill)."' limit 1");
		$row = $q->getRow();
		return $row->TOTAL;
		$q->freeResult();
	}
	

	// s: cbg
	public function cbg_tarif_pelayanan($no_rawat) {
		$q = $this->db->query("SELECT 
		c.ID_KELOMPOK_EKLAIM as ID,
		e.NAMA as NAMA,
		a.QTY,
		SUM(a.TARIFRS) as TOTAL
		FROM t_billing_detail a
		LEFT JOIN t_billing b ON a.NORAWAT = b.NORAWAT
		LEFT JOIN m_tarif c ON a.IDTARIF = c.ID 
		LEFT JOIN m_carabayar d ON d.ID = a.CARABAYAR
		LEFT JOIN m_kelompok_tarif_eklaim e ON e.ID = c.ID_KELOMPOK_EKLAIM
		WHERE a.STATUS != 'BATAL' AND a.NORAWAT = ?
		GROUP BY e.NAMA", $no_rawat);
		return $q->getResult();
	}
	// s: cbg

	//s: biling lainnya non pasien
	public function qbill_lainnya($idbill) {
		$q = $this->db->query("select * from t_billing_lain where ID='".$idbill."' limit 1");
		return $q;
		$q->freeResult();
	}

	// 	public function qbill_lainnya_detail($notrx) {
	// 	$q = $this->db->query("select * from t_billing_detail_lain where NOTRX='".$notrx."' and STATUSID=1 order by ID ASC");
	// 	return $q;
	// 	$q->freeResult();
	// }

	public function qbill_lainnya_detail($notrx) {
		$q = $this->db->query("select a.*,b.NAMA_TARIF from t_billing_detail_lain a left join m_tarif b on a.IDTARIF=b.ID where a.NOTRX='".$notrx."' and a.STATUSID=1 order by a.IDXBILL asc");
		return $q;
		$q->freeResult();
	}
	//e: billing lainnya non pasien

}