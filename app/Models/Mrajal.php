<?php
/* sepecific registration model by irfani@gmail.com created on 2 Feb 2024*/
namespace App\Models;
use CodeIgniter\Model;

class Mrajal extends Model {

    public function __construct(){
        $this->request = \Config\Services::request();
        $this->db = db_connect();
        $this->dbfarmasi = db_connect('dbfarmasi');
        $this->dblogs = db_connect('dblogs');
    }
    
	public function get_pasien_bykunjungan($idx,$idp) {
    $q = $this->db->query("select a.*,b.NAMA,b.TITLE,b.TGLLAHIR,b.TEMPAT,b.TGLLAHIR,b.JENISKELAMIN,b.ALAMAT,b.NOKTP,b.AGAMA,b.PENDIDIKAN,b.IDKECAMATAN,b.NAMA_IBU,b.ID_KELOMPOK_PASIEN,
    c.NAMA as namaklinik,d.NAMA as carabayar,e.NAMAKECAMATAN,f.NAMA as namakelompok,g.PENDIDIKAN pendidikan 
    from t_pendaftaran a 
    left join m_pasien b on a.IDXPASIEN=b.ID
    left join m_poly c on a.KDPOLY=c.ID
    left join m_carabayar d on a.IDCARABAYAR=d.ID
    left join m_kecamatan e on b.IDKECAMATAN=e.IDKECAMATAN
    left join m_kelompok_pasien f on a.IDKELOMPOK_PASIEN=f.ID
    left join m_pendidikan g on b.PENDIDIKAN=g.ID
    where a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."' limit 1");
    return $q;
	}

  public function get_pasien_bykunjungan_1($idp,$norawat) {
    $q = $this->db->query("select a.*,b.NAMA,b.TITLE,b.TGLLAHIR,b.TEMPAT,b.TGLLAHIR,b.JENISKELAMIN,b.ALAMAT,b.NOKTP,b.AGAMA,b.PENDIDIKAN,b.IDKECAMATAN,b.NAMA_IBU,b.ID_KELOMPOK_PASIEN,
    c.NAMA as namaklinik,d.NAMA as carabayar,e.NAMAKECAMATAN,f.NAMA as namakelompok,g.PENDIDIKAN pendidikan 
    from t_pendaftaran a 
    left join m_pasien b on a.IDXPASIEN=b.ID
    left join m_poly c on a.KDPOLY=c.ID
    left join m_carabayar d on a.IDCARABAYAR=d.ID
    left join m_kecamatan e on b.IDKECAMATAN=e.IDKECAMATAN
    left join m_kelompok_pasien f on a.IDKELOMPOK_PASIEN=f.ID
    left join m_pendidikan g on b.PENDIDIKAN=g.ID
    where a.IDXPASIEN='".$idp."' and a.NORAWAT='".$norawat."' order by a.IDXDAFTAR DESC  limit 1");
    return $q;
}

	public function get_pasien_byreservasi($idx,$idp) {
    $q = $this->db->query("select a.*,b.NAMA,b.TITLE,b.TGLLAHIR,b.TEMPAT,b.TGLLAHIR,b.JENISKELAMIN,b.ALAMAT,b.NOKTP,b.AGAMA,b.PENDIDIKAN,b.IDKECAMATAN,b.NAMA_IBU,b.ID_KELOMPOK_PASIEN,
    c.NAMA as namaklinik,d.NAMA as carabayar,e.NAMAKECAMATAN,f.NAMA as namakelompok,g.PENDIDIKAN pendidikan 
    from t_reservasi a 
    left join m_pasien b on a.IDXPASIEN=b.ID
    left join m_poly c on a.KDPOLY=c.ID
    left join m_carabayar d on a.IDCARABAYAR=d.ID
    left join m_kecamatan e on b.IDKECAMATAN=e.IDKECAMATAN
    left join m_kelompok_pasien f on b.ID_KELOMPOK_PASIEN=f.ID
    left join m_pendidikan g on b.PENDIDIKAN=g.ID
    where a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."' limit 1");
    return $q;
	}

  public function dokter_x_diagnosis($idxdaftar,$koderm='') {
    $q = $this->db->query("select a.CREATED_BY,a.IDXDAFTAR,a.KODE_RM from t_diagnosadanterapi a where  a.IDXDAFTAR='".$idxdaftar."' and a.KODE_RM='".$koderm."' and a.STATUSID='1' and a.IGD_LANJUTAN!='2' order by  a.IDXTERAPI DESC LIMIT 1");
    return $q;
  }
      
    public function dokter_x_diagnosis_lanjutan($idxdaftar,$koderm='') {
      $q = $this->db->query("select a.CREATED_BY,a.IDXDAFTAR,a.KODE_RM from t_diagnosadanterapi a where  a.IDXDAFTAR='".$idxdaftar."' and a.KODE_RM='".$koderm."' and a.IGD_LANJUTAN='2' and a.STATUSID='1' order by  a.IDXTERAPI DESC LIMIT 1");
      return $q;
            
      }
  
    public function cek_diagnosaterapi($idxdaftar) {
      $q = $this->db->query("select a.CREATED_BY,a.IDXDAFTAR,a.KODE_RM,a.TANGGAL,a.JAM_MULAI,a.TINDAK_LANJUT from t_diagnosadanterapi a where  a.IDXDAFTAR='".$idxdaftar."'  and a.STATUSID='1' order by  a.IDXTERAPI DESC LIMIT 1");
      return $q;
            
    }
    
    
        public function perawat_x_diagnosis($idxdaftar,$koderm='') {
        $q = $this->db->query("select a.created_by,a.IDXDAFTAR,a.KODE_RM from t_diagnosakep a where  a.IDXDAFTAR='".$idxdaftar."' and a.KODE_RM='".$koderm."' and a.STATUSID='1' order by  a.id_diagnosakep DESC LIMIT 1");
        return $q;
        
        }
    
    public function cek_diagnosakep($idxdaftar) {
       $q = $this->db->query("select a.created_by,a.IDXDAFTAR,a.KODE_RM from t_diagnosakep a where  a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' order by  a.id_diagnosakep DESC LIMIT 1");
      return $q;
          
    }
	//s: img annnote
	public function qdiag_images($id) {
		$q = $this->db->query( "select * from t_diagnosa_img where ID ='" . trim( $id ) . "' limit 1" );
    return $q;
    $q->freeResult();
	}
	
	//e: img annnote
	
	//s : get images anno 
	public function get_img_anno($idxpasien,$idxdaftar) {
		$q = $this->db->query("select * from t_diagnosa_images where IDXPASIEN='".$idxpasien."' and IDXDAFTAR='".$idxdaftar."' and STATUSID='1' order by ID ASC");
		return $q;
		$q->freeResult();
	}
	//e: get images anno
	


  //s: update print counter asesmen 
  public function update_printcounter_asesmen($table,$idxdaftar,$koderm) {
   $q =  $this->db->query("update ".$table." set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".$idxdaftar."' and KODE_RM='".$koderm."' and STATUSID='1'");
   return $q;
   $q->freeResult();
  } 
	//s: asesmen medis 
	public function asmedis($idxpasien,$idxdaftar,$koderm) {
		$q = $this->db->query("SELECT a.*,b.* FROM t_diagnosadanterapi a 
			left join t_detail_diagnosadanterapi b on a.IDXTERAPI=b.IDXTERAPI
				WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.KODE_RM='".$koderm."' and a.IGD_LANJUTAN!='2' ORDER BY a.IDXTERAPI limit 1");
		return $q;
		$q->freeResult();
	}
	
	public function asmedis_1($idxpasien,$idxdaftar,$kdpoly) {
		$q = $this->db->query("SELECT a.*,b.* FROM t_diagnosadanterapi a 
			left join t_detail_diagnosadanterapi b on a.IDXTERAPI=b.IDXTERAPI
				WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and KDPOLY='".$kdpoly."' ORDER BY a.IDXTERAPI DESC limit 1");
		return $q;
		$q->freeResult();
	}

  public function asmedis_gd_lanjutan($idxpasien,$idxdaftar,$koderm,$status) {
		$q = $this->db->query("SELECT a.*,b.* FROM t_diagnosadanterapi a 
			left join t_detail_diagnosadanterapi b on a.IDXTERAPI=b.IDXTERAPI
				WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.IGD_LANJUTAN='".$status."' ORDER BY a.IDXTERAPI desc limit 1");
		return $q;
		$q->freeResult();
	}

  public function asmedis_latest($idxpasien) {
		$q = $this->db->query("SELECT a.*,b.* FROM t_diagnosadanterapi a 
			left join t_detail_diagnosadanterapi b on a.IDXTERAPI=b.IDXTERAPI
				WHERE a.IDXPASIEN ='".$idxpasien."' and a.STATUSID='1' ORDER BY a.IDXTERAPI desc limit 1");
		return $q;
		$q->freeResult();
	}



  public function asmedis_for_sharing_data($idxpasien,$idxdaftar) {
    $q = $this->db->query("SELECT a.*,b.*
FROM t_diagnosadanterapi a left join t_detail_diagnosadanterapi b on a.IDXTERAPI=b.IDXTERAPI
WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' ORDER BY a.IDXTERAPI desc limit 1");
  return $q;
  $q->freeResult();
}

  	//s: as medis dicetak print ke
	public function asmedis_print_counter($idxpasien,$idxdaftar,$koderm) {
		$q = $this->db->query("SELECT a.PRINT_COUNTER FROM t_diagnosadanterapi a
				WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.KODE_RM='".$koderm."' ORDER BY a.IDXTERAPI limit 1");
		foreach ($q->getResultArray() as $rcounter);
		return @$rcounter['PRINT_COUNTER'];
		$q->freeResult();
	}
	//e: as medis dicetak print ke
  //e: as medis
  
  //s : asesmen keperawatan
	public function asperawat($idxpasien,$idxdaftar,$koderm) {
    $q = $this->db->query("SELECT a.*,b.* FROM t_diagnosakep a 
  left join t_detail_diagnosakep b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
    WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and KODE_RM='".$koderm."' ORDER BY a.id_diagnosakep limit 1");
      return $q;
      $q->freeResult();
    }

    public function asperawat_latest($idxpasien) {
    $q = $this->db->query("SELECT a.*,b.* FROM t_diagnosakep a 
  left join t_detail_diagnosakep b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
    WHERE a.IDXPASIEN ='".$idxpasien."' and a.STATUSID='1'  ORDER BY a.id_diagnosakep desc limit 1");
      return $q;
      $q->freeResult();
    }
    
    public function asperawat_print_counter($idxpasien,$idxdaftar,$koderm) {
      $q = $this->db->query("SELECT a.PRINT_COUNTER FROM t_diagnosakep a
          WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.KODE_RM='".$koderm."' ORDER BY a.id_diagnosakep limit 1");
      //foreach ($q->getResultArray() as $rcounter);
      $rcounter = $q->getResultArray();
      return @$rcounter[0]['PRINT_COUNTER'];
      
    }
    
    public function asperawat_for_sharing_data($idxpasien,$idxdaftar) {
        $q = $this->db->query("SELECT a.id_kategori,a.id_diagnosis,a.KODE_RM,b.GCS,b.TEKANAN_DARAH,b.TEKANAN_DARAH_DIASTOLE,b.SPO2,b.TINGGI_BADAN,b.BERAT_BADAN,b.IMT,b.SUHU,b.PERNAFASAN,b.NADI,b.NADI_NOTE,
        b.RIWAYAT_ALERGI,b.ANAMNESIS, b.RIWAYAT_PENYAKIT,b.GCS_AFTER,b.TEKANAN_DARAH_AFTER,b.TEKANAN_DARAH_DIASTOLE_AFTER,b.SUHU_AFTER,b.NADI_AFTER,b.NADI_NOTE_AFTER,b.SPO2_AFTER,b.RR_AFTER
  FROM t_diagnosakep a left join t_detail_diagnosakep b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
    WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' ORDER BY a.id_diagnosakep desc limit 1");
      return $q;
      $q->freeResult();
    }
  
    public function triase_for_sharing_data($idxpasien,$idxdaftar) {
      $q = $this->db->query("SELECT a.KELUHAN_UTAMA,a.ALERGI,a.GCS,a.TEKANAN_DARAH,a.TEKANAN_DARAH_DIASTOLE,
      a.NADI,a.SUHU,a.PERNAFASAN,a.SPO2,a.NADI_NOTE,a.GDS  
  FROM t_triase_igd a
  WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' ORDER BY a.IDXTERAPI desc limit 1");
    return $q;
    $q->freeResult();
  }

  public function get_diagnosakep($id=0) {
    if ($id==0) {
      $q = $this->db->query("select a.*,b.NAMAKATEGORI from askep_diagnosis a 
      left join askep_kategori b on a.IDKATEGORI=b.ID
      where a.STATUSID=1 ORDER BY a.NAMA_DIAGNOSIS ASC");
    } else {
      $q = $this->db->query("select a.*,b.NAMAKATEGORI from askep_diagnosis a 
      left join askep_kategori b on a.IDKATEGORI=b.ID
      where a.KODE='".$id."' ORDER BY a.KODE DESC LIMIT 1");
    }

return $q;
$q->freeResult();
  }

  public function get_diagnosakeb($id=0) {
    if ($id==0) {
      $q = $this->db->query("select a.* from askeb_diagnosis a where a.STATUSID=1 ORDER BY a.NAMA_DIAGNOSIS ASC");
    } else {
      $q = $this->db->query("select a.* from askeb_diagnosis a where a.KODE='".$id."' limit 1");
    }  
    return $q;
    $q->freeResult();
  }
  //e : asesmen keperawatan

  //s : asesmen kebidanan
	public function asbidan($idxpasien,$idxdaftar,$koderm) {
    $q = $this->db->query("SELECT a.*,b.* FROM t_diagnosakep a 
  left join t_detail_diagnosakep_bidan b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
    WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.KODE_RM='".$koderm."' ORDER BY a.id_diagnosakep limit 1");
      return $q;
      $q->freeResult();
    }

    	public function asbidan_for_sharing_data($idxpasien,$idxdaftar) {
    $q = $this->db->query("SELECT a.id_kategori,a.id_diagnosis,a.KODE_RM,b.GCS,b.TEKANAN_DARAH,b.TEKANAN_DARAH_DIASTOLE,b.SPO2,b.TINGGI_BADAN,b.BERAT_BADAN,b.IMT,b.SUHU,b.PERNAFASAN,b.NADI,b.NADI_NOTE,
    b.RIWAYAT_ALERGI,b.ANAMNESIS, b.RIWAYAT_PENYAKIT
FROM t_diagnosakep a left join t_detail_diagnosakep_bidan b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' ORDER BY a.id_diagnosakep desc limit 1");
  return $q;
  $q->free_result();
}

    //s : asesmen kebidanan

   //s: get terapi obat
  public function terapi_obat( $idxpasien, $idxdaftar) {
    $q = $this->db->query( "select * from t_terapi_obat where IDXPASIEN='" . $idxpasien . "' and IDXDAFTAR='" . $idxdaftar . "'  and STATUSID='1' 
    order by ID ASC" );
    return $q;
    $q->freeResult();
  }

  public function terapi_obat_racikan( $idxpasien, $idxdaftar) {
    $q = $this->db->query( "select * from t_terapi_obat_racikan where IDXPASIEN='" . $idxpasien . "' and IDXDAFTAR='" . $idxdaftar . "' and STATUSID='1'  order by ID ASC" );
    return $q;
    $q->freeResult();
  }

  public function terapi_obat1( $idxpasien, $idxdaftar,$khash) {
    $q = $this->db->query( "select * from t_terapi_obat where IDXPASIEN='" . $idxpasien . "' and IDXDAFTAR='" . $idxdaftar . "'  
    and KHASH='" . $khash . "'  order by ID ASC" );
    return $q;
    $q->freeResult();
  }

  public function terapi_obat_racikan1( $idxpasien, $idxdaftar,$khash) {
    $q = $this->db->query( "select * from t_terapi_obat_racikan where IDXPASIEN='" . $idxpasien . "' and IDXDAFTAR='" . $idxdaftar . "'  and KHASH='" . $khash . "' order by ID ASC" );
    return $q;
    $q->freeResult();
  }

  

  public function terapi_obat2( $idxpasien, $khash) {
    $q = $this->db->query( "select * from t_terapi_obat where IDXPASIEN='" . $idxpasien . "'  
    and KHASH='" . $khash . "' and STATUSID='1'  order by ID ASC" );
    return $q;
     $q->freeResult();
  }

  public function terapi_obat_racikan2( $idxpasien, $khash) {
    $q = $this->db->query( "select * from t_terapi_obat_racikan where IDXPASIEN='" . $idxpasien . "' and KHASH='" . $khash . "' and STATUSID='1' order by ID ASC" );
    return $q;
     $q->freeResult();
  }

   public function terapi_obat3( $idxpasien, $idxdaftar,$jenis_rawat) {
    $q = $this->db->query( "select * from t_terapi_obat where IDXPASIEN='" . $idxpasien . "' and IDXDAFTAR='" . $idxdaftar . "'  and JENIS_RAWAT IN (".$jenis_rawat.")
    and STATUSID='1'  order by ID ASC" );
    return $q;
    $q->freeResult();
  }

  public function terapi_obat_racikan3( $idxpasien, $idxdaftar,$jenis_rawat) {
    $q = $this->db->query( "select * from t_terapi_obat_racikan where IDXPASIEN='" . $idxpasien . "' and IDXDAFTAR='" . $idxdaftar . "'  and JENIS_RAWAT IN (".$jenis_rawat.")  and STATUSID='1' order by ID ASC" );
    return $q;
    $q->freeResult();
  }

  public function terapi_obat_group( $idxpasien, $limit = '' ) {
    //$q = $this->db->query( "select IDXDAFTAR,IDXPASIEN,CREATED_DATE,CREATED_BY from t_terapi_obat where IDXPASIEN='" .$idxpasien. "' group by IDXDAFTAR order by ID DESC " . $limit . "" );
    $q = $this->db->query( "select distinct IDXDAFTAR,IDXPASIEN,CREATED_DATE,CREATED_BY,NORESEP,KHASH from t_terapi_obat where IDXPASIEN='" .$idxpasien. "' order by IDXDAFTAR DESC " . $limit . "" );
    return $q;
    $q->freeResult();
  }

  public function terapi_obat_racikan_group( $idxpasien, $limit = '' ) {
    //$q = $this->db->query( "select IDXDAFTAR,IDXPASIEN,CREATED_DATE,CREATED_BY from t_terapi_obat_racikan where IDXPASIEN='" . $idxpasien. "' group by IDXDAFTAR order by ID DESC " . $limit . "" );
    $q = $this->db->query( "select distinct IDXDAFTAR,IDXPASIEN,CREATED_DATE,CREATED_BY from t_terapi_obat_racikan where IDXPASIEN='" . $idxpasien. "' order by ID DESC " . $limit . "" );
    return $q;
    $q->freeResult();
  }

  public function terapi_obat_group_union( $idxpasien, $limit = '' ) {
    $q = $this->db->query( "select IDXDAFTAR,IDXPASIEN,NORAWAT,NORESEP,KHASH,USER_INPUT,TGL_RESEP,CREATED_BY,JENIS_RAWAT from t_terapi_obat 
where IDXPASIEN='".$idxpasien."'  and STATUSID='1' GROUP BY IDXDAFTAR,IDXPASIEN,NORAWAT,NORESEP,KHASH,USER_INPUT,TGL_RESEP,CREATED_BY 
UNION
select IDXDAFTAR,IDXPASIEN,NORAWAT,NORESEP,KHASH,USER_INPUT,TGL_RESEP,CREATED_BY,JENIS_RAWAT from t_terapi_obat_racikan 
where IDXPASIEN='".$idxpasien."'   and STATUSID='1' GROUP BY IDXDAFTAR,IDXPASIEN,NORAWAT,NORESEP,KHASH,USER_INPUT,TGL_RESEP,CREATED_BY order by TGL_RESEP  DESC ".$limit."" );
    return $q;
   $q->freeResult();
  }

  public function tpl_obat_racikan_group($addwhere='') {
		$q = $this->dbfarmasi->query("select IDDOKTER,NAMA_RACIKAN,CONCAT_WS(NAMA_OBAT, ' + ') as nama_obat from f_template_obat  
    where STATUSID=1 ".$addwhere." group by IDDOKTER,NAMA_RACIKAN order by NAMA_RACIKAN asc");
		return $q;
     $q->freeResult();
	}

  public function tpl_obat_racikan($nama) {
		$q = $this->dbfarmasi->query("select * from f_template_obat  where STATUSID=1 and  NAMA_RACIKAN='".$nama."' order by NAMA_RACIKAN asc");
		return $q;
     $q->freeResult();
	}

  public function tpl_obat_racikan_dokter($id) {
		$q = $this->dbfarmasi->query("select NAMA_RACIKAN,IDDOKTER from f_template_obat  where STATUSID=1 and  IDDOKTER='".$id."' group by NAMA_RACIKAN,IDDOKTER order by NAMA_RACIKAN asc");
		return $q;
     $q->freeResult();
	}

  public function eresep_del( $khash, $idx ) {
    $data_upd = array(
      'STATUSID' => '0',
      'MODDATE' => datenow(),
      'MOD_BY' => session()->get('idp')
    );
    $builder = $this->db->table( 't_terapi_obat' );
    $builder->where( 'KHASH', $khash );
    $builder->where( 'IDXDAFTAR', $idx );
    $builder->update($data_upd);

    $builder1 = $this->db->table( 't_terapi_obat_racikan' );
    $builder1->where( 'KHASH', $khash );
    $builder1->where( 'IDXDAFTAR', $idx );
    $builder1->update($data_upd);
  
  
  }

  public function riwayat_obat_farmasi($idxdaftar) {
    $q = $this->dbfarmasi->query("select a.IDXDAFTAR,b.* from t_billing_obat a 
    left join t_billing_obat_detail b on a.ID=b.ID_BILLING_OBAT
    where a.IDXDAFTAR='".$idxdaftar."' and b.STATUS_MUTASI='PJ' order by b.NAMA_OBAT ASC");
    return $q;
    $q->freeResult();
  } 

  public function qtelaah_resep($idxdaftar,$khash) {
    $q = $this->db->query("select * from t_telaah_resep where STATUSID=1 and IDXDAFTAR='".$idxdaftar."' and KHASH='".$khash."' limit 1");
    return $q;
    $q->freeResult();
  }
   //s: get terapi obat

   	//s: get riwayat alergi
	public function qget_alergi($idp,$limit=1) {
		$q = $this->db->query("select b.RIWAYAT_ALERGI as riwayat_alergi,a.IDXTERAPI as idxterapi,a.CREATED_DATE as tanggal,
    a.CREATED_BY as createdby
    from t_diagnosadanterapi a
    left join t_detail_diagnosadanterapi b on a.IDXTERAPI=b.IDXTERAPI
    WHERE a.IDXPASIEN='".$idp."' and b.RIWAYAT_ALERGI<>'0'
    UNION ALL
    select b.RIWAYAT_ALERGI as riwayat_alergi,a.id_diagnosakep as idxterapi,a.jam_selesai as tanggal,a.created_by as createdby
    from t_diagnosakep a
    left join t_detail_diagnosakep b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
    WHERE a.IDXPASIEN='".$idp."' and b.RIWAYAT_ALERGI<>'0'
    order by tanggal desc limit ".$limit."");
		return $q;
		$q->freeResult();
	}

  public function qget_alergi_1($idx,$idp,$limit=1) {
		$q = $this->db->query("select b.RIWAYAT_ALERGI,a.IDXTERAPI,a.TANGGAL,a.JAM_SELESAI,a.CREATED_BY from t_diagnosadanterapi a
left join t_detail_diagnosadanterapi b on a.IDXTERAPI=b.IDXTERAPI
WHERE a.IDXPASIEN='".$idp."' and a.IDXDAFTAR='".$idx."' and RIWAYAT_ALERGI<>'0'
order by a.IDXTERAPI DESC limit ".$limit."");
		return $q;
		$q->freeResult();
	}
	//e: get riwayat alergi

  //s: riwayat pasien
  public function riwayat_pasien_dokter($idp,$limit='') {
    $q=$this->db->query("select a.*,b.*,d.NAMA as nama_pasien,d.NOMR,c.JAMREG,e.NAMA as nama_klinik
    from t_diagnosadanterapi a
    left join t_detail_diagnosadanterapi b  ON a.IDXTERAPI=b.IDXTERAPI
		left join t_pendaftaran c  ON a.IDXDAFTAR=c.IDXDAFTAR
		left join m_pasien d  ON a.IDXPASIEN=d.ID
    left join m_poly e  ON a.KDPOLY=e.ID
    where a.IDXPASIEN='".$idp."' and a.STATUSID=1 order by a.IDXTERAPI desc ".$limit."");
    return $q;
    $q->freeResult();
  }

  public function riwayat_pasien_perawat($idp,$limit='') {
    $q=$this->db->query("select a.*,b.*,d.NAMA as nama_pasien,d.NOMR,c.JAMREG,e.NAMA as nama_klinik
    from t_diagnosakep a
    left join t_detail_diagnosakep b  ON a.id_diagnosakep=b.ID_DIAGNOSAKEP
		left join t_pendaftaran c  ON a.IDXDAFTAR=c.IDXDAFTAR
		left join m_pasien d  ON a.IDXPASIEN=d.ID
    left join m_poly e  ON a.KDPOLY=e.ID
    where a.IDXPASIEN='".$idp."' and a.STATUSID=1 order by a.id_diagnosakep desc ".$limit."");
    return $q;
    $q->freeResult();
  }

  public function qriwayat_fisioterapi($idp) {
    $q=$this->db->query("select a.*,b.*,d.NAMA as nama_pasien,d.NOMR,c.JAMREG,e.NAMA as nama_klinik
    from t_diagnosakep a
    left join t_detail_diagnosakep b  ON a.id_diagnosakep=b.ID_DIAGNOSAKEP
		left join t_pendaftaran c  ON a.IDXDAFTAR=c.IDXDAFTAR
		left join m_pasien d  ON a.IDXPASIEN=d.ID
    left join m_poly e  ON a.KDPOLY=e.ID
    where a.IDXPASIEN='".$idp."' and a.KODE_RM='RM-59' and a.STATUSID=1 order by a.id_diagnosakep desc");
    return $q;
    $q->freeResult();
  }

  public function riwayat_pasien_bidan($idp) {
    $q=$this->db->query("select a.*,b.*,d.NAMA as nama_pasien,d.NOMR,c.JAMREG,e.NAMA as nama_klinik
    from t_diagnosakep a
    left join t_detail_diagnosakep_bidan b  ON a.id_diagnosakep=b.ID_DIAGNOSAKEP
		left join t_pendaftaran c  ON a.IDXDAFTAR=c.IDXDAFTAR
		left join m_pasien d  ON a.IDXPASIEN=d.ID
    left join m_poly e  ON a.KDPOLY=e.ID
    where (a.KODE_RM='RM-43b' OR a.KODE_RM='RM-03') and a.IDXPASIEN='".$idp."' and a.STATUSID=1 order by a.id_diagnosakep desc");
    return $q;
    $q->freeResult();
  }

  public function riwayat_pasien_gizi($idp) {
    $q=$this->db->query("select a.*,d.NAMA as nama_pasien,d.NOMR,c.JAMREG
    from t_asuhan_gizi a
		left join t_pendaftaran c  ON a.IDXDAFTAR=c.IDXDAFTAR
		left join m_pasien d  ON a.IDXPASIEN=d.ID
    where a.IDXPASIEN='".$idp."' and a.STATUSID=1 order by a.ID desc");
    return $q;
    $q->freeResult();
  }
  //e: riwayat pasien
  //s: status keluar
   public function status_keluar($id=0) {
    if ($id==0) {
      $q = $this->db->query("select * from m_statuskeluar order by keterangan asc");
    } else {
      $q = $this->db->query("select * from m_statuskeluar where status='".$id."' limit 1");
    }
    return $q;
    $q->freeResult();
  } 
   //s: status keluar

  //s: get ttd
  public function get_ttd($idp) {
    $q = $this->db->query("select ID, NIK, NIK_ASLI, FIRSTNAME, LASTNAME, TTD, PARAF from employees where ID='" . $idp . "'");
    return $q;
		$q->freeResult();
  }
  //e: get ttd

  //s: edukasi pasien

  public function get_edukasi_pasien($idx) {
    $q = $this->db->query("SELECT * FROM t_edukasi_pasien WHERE IDXDAFTAR='".$idx."' and RAJAL='1' and STATUSID='1'");
    return $q;
    $q->freeResult();
  }

  public function get_edukasi_pasien_1($idx) {
    $q = $this->db->query("SELECT * FROM t_edukasi_pasien WHERE IDXDAFTAR='".$idx."' and RAJAL='0' and STATUSID='1'");
    return $q;
    $q->freeResult();
  }

  public function get_dukasi_detail($id) {
		$q = $this->db->query( "select * from t_edukasi_pasien_detail where ID ='" . trim( $id ) . "' limit 1" );
    return $q;
    $q->freeResult();
	}
	
	public function edukasi_detail_del($id) {
			$q = $this->db->query( "update t_edukasi_pasien_detail set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID ='" . trim( $id ) . "' ");
    return $q;
    $q->freeResult();
	}
  //e: edukasi pasien

   //s: lembar observasi
	public function qlembar_observasi($id,$idp,$idx) {
    if ($id==0) {
      $q = $this->db->query("select * from t_lembar_observasi where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TANGGAL DESC");
    } else {
      $q = $this->db->query("select * from t_lembar_observasi where ID='".$id."' limit 1");
    }
    return $q;
    $q->freeResult();
  }  

  public function lembar_observasi_del($id) {
    $q = $this->db->query( "update t_lembar_observasi set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID ='" . trim( $id ) . "' ");
    return $q;
    $q->freeResult();
  }
  //e: lembar observasiiran

  //s: pemberian obat
	public function qpemberian_obat($id,$idp,$idx) {
    if ($id==0) {
      $q = $this->db->query("select * from t_pemberian_obat where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TANGGAL DESC");
    } else {
      $q = $this->db->query("select * from t_pemberian_obat where ID='".$id."' limit 1");
    }
    return $q;
    $q->freeResult();
  }  

  public function pemberian_obat_del($id) {
    $q = $this->db->query( "update t_pemberian_obat set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID ='" . trim( $id ) . "' ");
    return $q;
    $q->freeResult();
  }
  //e: pemberian obat

  //s: tindakan kolaborasi
	public function qtindakan_kolaborasi($id,$idp,$idx) {
    if ($id==0) {
      $q = $this->db->query("select * from t_tindakan_kolaborasi where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TANGGAL DESC");
    } else {
      $q = $this->db->query("select * from t_tindakan_kolaborasi where ID='".$id."' limit 1");
    }
    return $q;
    $q->freeResult();
  }  

  public function tindakan_kolaborasi_del($id) {
    $q = $this->db->query( "update t_tindakan_kolaborasi set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID ='" . trim( $id ) . "' ");
    return $q;
    $q->freeResult();
  }
  //e: tindakan kolaborasi  

  //s: pemberian cairan
	public function qpemberian_cairan($id,$idp,$idx) {
    if ($id==0) {
      $q = $this->db->query("select * from t_pemberian_cairan where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TANGGAL DESC");
    } else {
      $q = $this->db->query("select * from t_pemberian_cairan where ID='".$id."' limit 1");
    }
    return $q;
    $q->freeResult();
  }  

  public function pemberian_cairan_del($id) {
    $q = $this->db->query( "update t_pemberian_cairan set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID ='" . trim( $id ) . "' ");
    return $q;
    $q->freeResult();
  }
  //e: pemberian cairan

 //s: pencatatan tindakan medis
 public function qpencatatan_tindakan($id,$idp,$idx) {
  if ($id==0) {
    $q = $this->db->query("select * from t_pencatatan_tindakan where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TANGGAL_TINDAKAN DESC");
  } else {
    $q = $this->db->query("select * from t_pencatatan_tindakan where ID='".$id."' limit 1");
  }
  return $q;
  $q->freeResult();
}  

public function pencatatan_tindakan_del($id) {
  $q = $this->db->query( "update t_pencatatan_tindakan set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID ='" . trim( $id ) . "' ");
  return $q;
  $q->freeResult();
}
//e: pencatatan tindakan medis

  //get nomer print conunter 
  public function get_print_counter($tbl,$idxpasien,$idxdaftar) {
		$q = $this->db->query("SELECT a.PRINT_COUNTER FROM ".$tbl." a
				WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1'  ORDER BY a.ID limit 1");
		foreach ($q->getResultArray() as $row);
		return $row['PRINT_COUNTER'];
		$q->freeResult();
	}

  //s: get status lokalis
  public function get_status_lokalis($idx,$idp) {
    $q = $this->db->query("select b.STATUS_LOKALIS from t_detail_diagnosadanterapi b left join
t_diagnosadanterapi a on b.IDXTERAPI=a.IDXTERAPI 
where  a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."'");
$row =  $q ->getResultArray();
return @$row[0]['STATUS_LOKALIS'];
$q->freeResult();

  }
  //e: get status lokalis
 

  public function load_pemberian_obat($idxdaftar,$term) {
    $q = $this->db->query("select ID,NAMA_OBAT from t_terapi_obat WHERE IDXDAFTAR='".$idxdaftar."'  and LOWER(NAMA_OBAT) LIKE '%".$term."%'
    UNION ALL
    select ID,NAMA_OBAT from t_terapi_obat_racikan WHERE IDXDAFTAR='".$idxdaftar."'  and LOWER(NAMA_OBAT) LIKE '%".$term."%'
    order by NAMA_OBAT asc");
    return $q;
    $q->freeResult();
  }

  public function load_pemberian_obat1($idxdaftar) {
    $q = $this->db->query("select ID,NAMA_OBAT,SIGNA from t_terapi_obat WHERE IDXDAFTAR='".$idxdaftar."' 
    UNION ALL
    select ID,NAMA_OBAT,SIGNA from t_terapi_obat_racikan WHERE IDXDAFTAR='".$idxdaftar."' 
    order by NAMA_OBAT asc");
    return $q;
    $q->freeResult();
  }

  public function qobat($term)
	{
		$q = $this->dbfarmasi->query("select ID,NAMA_OBAT from f_obat where STATUSID=1 and NAMA_OBAT LIKE '%".$term."%' order by NAMA_OBAT ASC");
		return $q;
		$q->freeResult();
	}

  public function qobat_full($term)
	{
		$q = $this->dbfarmasi->query("select a.*,b.NAMA_PRODUSEN from f_obat a left JOIN f_produsen b on a.IDPROD=b.ID where a.STATUSID=1  and 
    (NAMA_OBAT LIKE '%".$term."%' or KOMPOSISI LIKE '%".$term."%' or b.NAMA_PRODUSEN LIKE '%".$term."%') order by NAMA_OBAT ASC limit 50");
		return $q;
		$q->freeResult();
	}

  public function konsul_dokter($idxdaftar) {
    $q = $this->db->query("select a.*,b.NAMA as namapoly from t_konsul_ranap  a 
left join m_poly b on a.IDRUANG=b.ID
where a.IDXDAFTAR='".$idxdaftar."'  and a.JENIS_LAYANAN<>'4' and a.STATUSID=1  order by a.CREATED_DATE DESC,a.ID DESC");
return $q;
$q->freeResult();
  }

  public function get_konsul_dokter($idt) {
       $q = $this->db->query("select a.* from t_konsul_ranap  a 
where a.ID='".$idt."'  and a.STATUSID=1 limit 1");
return $q;
$q->freeResult();
  }

  public function riwayat_tindakanmedis($idxpasien) {
   
    $q	= $this->db->query("SELECT b.IDXBILL,b.IDTARIF,b.IDXPASIEN, b.NORAWAT,b.KDPOLY,b.IDRUANG,b.NOTT,b.JENIS_LAYANAN,b.KDDOKTER,c.NAMA_TARIF AS nama_jasa, c.TARIF AS harga,c.ID_KELOMPOK, b.QTY,(b.TARIFRS * b.QTY) AS subtotal,
 b.IDXDAFTAR,b.PETUGAS_INPUT,b.CREATED_BY,b.CREATED_DATE, b.STATUS, b.MULAI, e.NAMA as nama_kelompok_tarif
 FROM t_billing_detail b 
 LEFT JOIN m_tarif c ON c.ID  = b.IDTARIF
LEFT JOIN m_kelompok_tarif e on c.ID_KELOMPOK = e.ID
 WHERE b.IDXPASIEN='".$idxpasien."' AND b.STATUS !='BATAL' 
 order by b.MULAI DESC");
    return $q;
    $q->freeResult();
  }

  public function status_pembayaran($idxdaftar,$idxpasien) {
    $q = $this->db->query("SELECT a.IDXDAFTAR, a.KDPOLY, a.IDRUANG, a.JENIS_LAYANAN, a.NORAWAT, a.NOTT, a.PETUGAS_INPUT, c.NAMA_TARIF, a.QTY as qty, a.TARIFRS as tarif, a.STATUS,d.NAMA AS carabayar, f.FIRSTNAME,
CASE a.STATUS WHEN 'LUNAS' THEN ('LUNAS') ELSE ('BELUM DI BAYAR') END AS lunas
FROM t_billing_detail a
LEFT JOIN t_billing b ON a.NORAWAT = b.NORAWAT
LEFT JOIN m_tarif c ON a.IDTARIF = c.ID 
LEFT JOIN m_carabayar d ON d.ID = a.CARABAYAR 
LEFT JOIN employees f on f.ID = a.PETUGAS_INPUT
where a.IDXPASIEN = '".$idxpasien."' and a.IDXDAFTAR ='".$idxdaftar."' and a.STATUS != 'BATAL' and c.ID_KELOMPOK<>'4'");
   
    return $q;
    $q->freeResult();
  }

  public function riwayat_asmedis($idxpasien) {
    $q = $this->db->query("SELECT a.*,b.NAMA as namapoly,c.NAMA as namadokter,d.STATUS_KELUAR,d.KET_STATUS_KELUAR,d.TL_RANAP_KDDOKTER,d.TL_KE_KLINIK_LAIN,d.TL_JENIS_KLINIK,
    d.TL_RUMAHSAKIT_ALASAN, d.TL_RUMAHSAKIT_LAIN_NAMA,e.NAMA as carabayar, x.PLANCARE, x.KELUHAN_UTAMA,x.KASUS_BL,x.KONSULTASI_SITUATION,f.keterangan
          FROM
          t_diagnosadanterapi  a
                LEFT JOIN t_detail_diagnosadanterapi x ON (a.IDXTERAPI = x.IDXTERAPI)
                LEFT JOIN m_poly b ON (a.KDPOLY = b.ID)
                LEFT JOIN m_dokter c ON (a.DPJP= c.IDEMP)
                LEFT JOIN t_pendaftaran d ON (a.IDXDAFTAR = d.IDXDAFTAR)
                LEFT JOIN m_carabayar e ON (e.ID = d.IDCARABAYAR)
                LEFT JOIN m_statuskeluar f ON (a.TINDAK_LANJUT = f.status)
          WHERE a.IDXPASIEN ='".$idxpasien."' ORDER BY a.IDXTERAPI DESC");
    return $q;
    $q->freeResult();
  }


    //s: konsul rajal
    public function get_konsul_rajal($addwhere='') {
      $q = $this->db->query("select a.*,b.IDXDAFTAR,b.JENISKASUS,b.PASIENBARU,c.ID as IDXPASIEN,c.NOMR,c.NAMA as nama_lengkap, d.NAMA as nama_klinik
      from t_konsul_ranap a 
      left join t_pendaftaran  b on a.IDXDAFTAR=b.IDXDAFTAR
			left join m_pasien  c on c.ID=b.IDXPASIEN
      left join m_poly d on a.IDRUANG=d.ID
      where a.STATUSID=1   ".$addwhere." order by a.TANGGAL DESC limit 25");
   return $q;
   
          $q->freeResult();
  }



  public function del_konsul_rajal($id) {
    $data_upd = array(
      'MOD_BY'=>session()->get('idp'),
      'MOD_DATE' => datenow(),
      'STATUSID'=>0
      );
  
    $builder = $this->db->table('t_konsul_ranap');
    $builder->where('ID', $id);
    $builder->update($data_upd);
    
  }
   


  //e: konsul rajal

  //s: terapi wicara 
  public function qterapi_wicara($idx,$idp) {
    $q = $this->db->query( "select * from t_terapi_wicara where IDXDAFTAR ='" . trim( $idx ) . "' and IDXPASIEN ='" . trim( $idp ) . "' and STATUSID='1' order by ID DESC limit 1");
    return $q;
    $q->freeResult();
    
  }

  public function qriwayat_terapi_wicara($idp) {
    $q = $this->db->query( "select a.*,e.NAMA as nama_kamar from t_terapi_wicara a 
     left join m_poly e  ON a.IDRUANG=e.ID
     where a.IDXPASIEN ='" . trim( $idp ) . "' and a.STATUSID='1'
    order by a.ID DESC limit 10");
    return $q;
    $q->freeResult();
    
  }

  public function perawat_terapi_wicara($idx,$idp) {
    $q = $this->db->query( "select CREATED_BY from t_terapi_wicara where IDXDAFTAR ='" . trim( $idx ) . "' and IDXPASIEN ='" . trim( $idp ) . "' and STATUSID='1' order by ID DESC limit 1");
    return $q;
    $q->freeResult();
    
  }
  //e: terapi wicara

  //s: okupasi terapi
  public function qokupasi_terapi($idx,$idp) {
    $q = $this->db->query( "select * from t_okupasi_terapi where IDXDAFTAR ='" . trim( $idx ) . "' and IDXPASIEN ='" . trim( $idp ) . "' and STATUSID='1' order by ID DESC limit 1");
    return $q;
    $q->freeResult();
  }

  public function qriwayat_okupasi_terapi($idp) {
    $q = $this->db->query( "select a.*,e.NAMA as nama_kamar from t_okupasi_terapi a 
     left join m_ruang e  ON a.IDRUANG=e.ID
    where a.IDXPASIEN ='" . trim( $idp ) . "' and a.STATUSID='1' order by a.ID DESC limit 10");
    return $q;
    $q->freeResult();
  }

  public function perawat_okupasi_terapi($idx,$idp) {
    $q = $this->db->query( "select CREATED_BY from t_okupasi_terapi where IDXDAFTAR ='" . trim( $idx ) . "' and IDXPASIEN ='" . trim( $idp ) . "' and STATUSID='1' order by ID DESC limit 1");
    return $q;
    $q->freeResult();
    
  }
  //e: okupasi terapi

     //s: order OK
	public function qorder_ok($id,$idp,$idx) {
    if ($id==0) {
      $q = $this->db->query("select * from t_order_operasi where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID!='0' order by TANGGAL_RENCANA DESC");
    } else {
      $q = $this->db->query("select * from t_order_operasi where ID='".$id."' limit 1");
    }
    return $q;
    $q->freeResult();
  }  

  public function order_ok_del($id) {
    $q = $this->db->query( "update t_order_operasi set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID ='" . trim( $id ) . "' ");
    return $q;
    $q->freeResult();
  }
  //e: order OK

  //s: persiapan ok
  public function persiapan_ok($idx,$idp) {
      $q = $this->db->query("select * from t_persiapan_ok where IDXPASIEN='".$idp."' and  IDXDAFTAR='".$idx."'  and  STATUSID='1' order by ID DESC limit 1");
      return $q;
      $q->freeResult();
  }
  
  public function nama_operasi($idtarif) {

  }
  //e: persiapan ok
  	//s: ttd pasien 
  public function qttd_pasien($idp) {
    $q = $this->db->query("select b.ID,b.NOMR,b.TITLE,b.NAMA,a.* from m_pasien b 
    left join m_ttd_pasien a  on b.ID=a.IDXPASIEN
    where b.ID='" . $idp . "' and a.STATUSID=1 order by a.ID DESC LIMIT 1");
    return $q;
    $q->freeResult();
  }

  //e: ttd pasien

  //s: form ppi del
  public function form_ppi_del($id)  {
 
    $q = $this->db->query( "update t_ppi set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID ='" .$id. "' ");
    return $q;
    $q->freeResult();
  }
  //e: form ppi del

   //s: cbg
	public function qcbg_sep($id_pasien, $id_daftar)
	{
		$q	= $this->db->query("SELECT 
			a.IDXDAFTAR,
			a.NORAWAT,
			a.IDXPASIEN,
			a.NO_PESERTA,
			a.NO_SEP,
			a.NOKARTU,
      a.UMUR,
			a.COB,
			a.KDRUJUK,
			a.COB_CARABAYAR_1,
			i.NAMA nama_cob,
			e.NOMR,
			e.NAMA,
			e.TGLLAHIR,
			e.JENISKELAMIN,
			g.ID as id_poli,
			g.NAMA as nama_poli,
			g.JENISPOLY,
			g.EKSEKUTIF,
			f.KDDOKTER_HFIS as kode_dokter,
			f.fullname as nama_dokter,
			h.TEKANAN_DARAH,
			h.TEKANAN_DARAH_DIASTOLE,
			d.`status`,
			d.keterangan,
			b.START_DAFTAR,
			c.JAM_SELESAI
		FROM t_pendaftaran a 
			JOIN t_pendaftaran_iso b ON b.IDXDAFTAR = a.IDXDAFTAR
			JOIN t_diagnosadanterapi c ON c.IDXDAFTAR = a.IDXDAFTAR
			JOIN m_statuskeluar d ON d.`status` = c.TINDAK_LANJUT
			JOIN m_pasien e ON e.ID = a.IDXPASIEN
			LEFT JOIN v_alldokter f ON f.ID = c.DPJP
			JOIN m_poly g ON g.ID = c.KDPOLY
			JOIN t_detail_diagnosadanterapi h ON c.IDXTERAPI = h.IDXTERAPI
			LEFT JOIN m_cob i ON i.ID = a.COB_CARABAYAR_1
		WHERE a.IDXPASIEN = ? AND a.IDXDAFTAR = ?", [$id_pasien, $id_daftar]);
		return $q->getRow();
		$q->freeResult();
	}
	
	public function qcbg_status_pulang($id_pasien, $id_daftar)
	{
		$q	= $this->db->query("SELECT b.*
		FROM t_diagnosadanterapi a 
			JOIN m_statuskeluar b ON b.`status` = a.TINDAK_LANJUT
		WHERE a.IDXPASIEN = ? AND a.IDXDAFTAR = ?", [$id_pasien, $id_daftar]);
		return $q->getRow();
		$q->freeResult();
	}
	
	public function qcbg_diagnosa($no_rawat)
	{
		$q	= $this->db->query("SELECT 
			a.NORAWAT,
			a.IDXDAFTAR,
			a.KDPOLY,
			c.NAMA,
			b.DIAGNOSA_MEDIS as DIAGNOSA_MEDIS1,
			b.ICD_10DOK as ICD_10DOK1,
			d.ID as IDD1,
			d.JENIS_PENYAKIT as JENIS_PENYAKIT1,
			b.DIAGNOSA_MEDIS2,
			b.ICD_10DOK2,
			f.ID as IDD2,
			f.JENIS_PENYAKIT as JENIS_PENYAKIT2,
			b.DIAGNOSA_MEDIS3,
			b.ICD_10DOK3,
			h.ID as IDD3,
			h.JENIS_PENYAKIT as JENIS_PENYAKIT3,
			b.DIAGNOSA_MEDIS4,
			b.ICD_10DOK4,
			j.ID as IDD4,
			j.JENIS_PENYAKIT as JENIS_PENYAKIT4,
			b.DIAGNOSA_MEDIS5,
			b.ICD_10DOK5,
			l.ID as IDD5,
			l.JENIS_PENYAKIT as JENIS_PENYAKIT5,
			b.DIAGNOSA_MEDIS6,
			b.ICD_10DOK6,
			n.ID as IDD6,
			n.JENIS_PENYAKIT as JENIS_PENYAKIT6,
			b.DIAGNOSA_MEDIS7,
			b.ICD_10DOK7,
			p.ID as IDD7,
			p.JENIS_PENYAKIT as JENIS_PENYAKIT7,
			b.DIAGNOSA_MEDIS8,
			b.ICD_10DOK8,
			r.ID as IDD8,
			r.JENIS_PENYAKIT as JENIS_PENYAKIT8,
			b.DIAGNOSA_MEDIS9,
			b.ICD_10DOK9,
			t.ID as IDD9,
			t.JENIS_PENYAKIT as JENIS_PENYAKIT9,
			b.DIAGNOSA_MEDIS10,
			b.ICD_10DOK10,
			v.ID as IDD10,
			v.JENIS_PENYAKIT as JENIS_PENYAKIT10,
			b.NAMA_ICD9 as NAMA_ICD91,
			b.ICD_9DOK as ICD_9DOK1,
			e.ID as IDP1,
			e.DESKRIPSI_PANJANG as DESKRIPSI_PANJANG1,
			b.NAMA_ICD92,
			b.ICD_9DOK2,
			g.ID as IDP2,
			g.DESKRIPSI_PANJANG as DESKRIPSI_PANJANG2,
			b.NAMA_ICD93,
			b.ICD_9DOK3,
			i.ID as IDP3,
			i.DESKRIPSI_PANJANG as DESKRIPSI_PANJANG3,
			b.NAMA_ICD94,
			b.ICD_9DOK4,
			k.ID as IDP4,
			k.DESKRIPSI_PANJANG as DESKRIPSI_PANJANG4,
			b.NAMA_ICD95,
			b.ICD_9DOK5,
			m.ID as IDP5,
			m.DESKRIPSI_PANJANG as DESKRIPSI_PANJANG5,
			b.NAMA_ICD96,
			b.ICD_9DOK6,
			o.ID as IDP6,
			o.DESKRIPSI_PANJANG as DESKRIPSI_PANJANG6,
			b.NAMA_ICD97,
			b.ICD_9DOK7,
			q.ID as IDP7,
			q.DESKRIPSI_PANJANG as DESKRIPSI_PANJANG7,
			b.NAMA_ICD98,
			b.ICD_9DOK8,
			s.ID as IDP8,
			s.DESKRIPSI_PANJANG as DESKRIPSI_PANJANG8,
			b.NAMA_ICD99,
			b.ICD_9DOK9,
			u.ID as IDP9,
			u.DESKRIPSI_PANJANG as DESKRIPSI_PANJANG9,
			b.NAMA_ICD910,
			b.ICD_9DOK10,
			w.ID as IDP10,
			w.DESKRIPSI_PANJANG as DESKRIPSI_PANJANG10
		FROM t_pendaftaran a
			JOIN t_diagnosadanterapi b ON b.IDXDAFTAR = a.IDXDAFTAR
			JOIN m_poly c ON c.ID = b.KDPOLY
			LEFT JOIN icd10 d ON d.KODE = b.ICD_10DOK
			LEFT JOIN icd9 e ON e.KODE = b.ICD_9DOK
			LEFT JOIN icd10 f ON f.KODE = b.ICD_10DOK2
			LEFT JOIN icd9 g ON g.KODE = b.ICD_9DOK2
			LEFT JOIN icd10 h ON h.KODE = b.ICD_10DOK3
			LEFT JOIN icd9 i ON i.KODE = b.ICD_9DOK3
			LEFT JOIN icd10 j ON j.KODE = b.ICD_10DOK4
			LEFT JOIN icd9 k ON k.KODE = b.ICD_9DOK4
			LEFT JOIN icd10 l ON l.KODE = b.ICD_10DOK5
			LEFT JOIN icd9 m ON m.KODE = b.ICD_9DOK5
			LEFT JOIN icd10 n ON n.KODE = b.ICD_10DOK6
			LEFT JOIN icd9 o ON o.KODE = b.ICD_9DOK6
			LEFT JOIN icd10 p ON p.KODE = b.ICD_10DOK7
			LEFT JOIN icd9 q ON q.KODE = b.ICD_9DOK7
			LEFT JOIN icd10 r ON r.KODE = b.ICD_10DOK8
			LEFT JOIN icd9 s ON s.KODE = b.ICD_9DOK8
			LEFT JOIN icd10 t ON t.KODE = b.ICD_10DOK9
			LEFT JOIN icd9 u ON u.KODE = b.ICD_9DOK9
			LEFT JOIN icd10 v ON v.KODE = b.ICD_10DOK10
			LEFT JOIN icd9 w ON w.KODE = b.ICD_9DOK10
		WHERE a.NORAWAT = ?", [$no_rawat]);
		return $q->getResult();
		$q->freeResult();
	}
	//e: cbg

  //s: skd 
  public function qskd_kematian($idp,$idx) {
    $q = $this->db->query("select * from t_skd_kematian where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by ID DESC LIMIT 1");
    return $q;
  }

  public function del_skd_kematian($id) {
    $q = $this->db->query( "update t_skd_kematian set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where \"ID\" ='" . trim( $id ) . "' ");
    return $q;
    $q->freeResult();
  }

  public function qskd($table,$idp,$id=''){
    if ($id=='') {
         $q = $this->db->query("select * from ".$table." where STATUSID='1' and IDXPASIEN='".$idp."' order by ID DESC");
    } else {
         $q = $this->db->query("select * from ".$table." where ID='".$id."' and IDXPASIEN='".$idp."'  LIMIT 1");
    }
 
    return $q;
  }

  public function del_skd($table,$id) {
    $q = $this->db->query( "update ".$table." set STATUSID='0',MOD_DATE='".datenow()."' where ID ='" . trim( $id ) . "' limit 1");
    return $q;
    $q->freeResult();
  }

  public function update_nomer_skd($jenis,$tahun) {
    $q = $this->dblogs->query( "select * from log_skd where JENIS='".$jenis."' and TAHUN='".$tahun."' limit 1");
    if ($q->getNumRows()>0) {
      $row = $q->getRowArray();
      $nomer = $row['NOMER']+1;
      $this->dblogs->query("update log_skd set NOMER='".$nomer."',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID='".$row['ID']."'");
    } else {
      $nomer = 1;
      $this->dblogs->query("insert into log_skd (JENIS,TAHUN,NOMER) values ('".$jenis."','".$tahun."','".$nomer."')");
    }
    return $nomer;
  }
  //e;: skd

}