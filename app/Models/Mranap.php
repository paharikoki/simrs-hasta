<?php
/* sepecific datatable model by irfani@gmail.com created on 30 Mar 2021*/
namespace App\Models;
use CodeIgniter\Model;

class Mranap extends Model {
  public function __construct(){
    $this->request = \Config\Services::request();
    $this->db = db_connect();
  }

  public function get_pasien_ranap($ida) {
		$q = $this->db->query("select a.*, x.UMUR,x.JENISKASUS,x.PASIENBARU,x.KDDOKTER,x.DPJP,x.TGLREG,x.KDPOLY,b.TITLE,x.NAMA_PPK_RUJUK,x.KDRUJUK,
			b.NAMA as namapasien,b.NAMA,b.NOMR,b.ALAMAT,b.JENISKELAMIN,b.TEMPAT,b.TGLLAHIR,b.IDKECAMATAN,b.IDKOTA,b.WARGA_NEGARA,b.NOTELP,b.NOKTP,
			b.NAMA_AYAH,b.NAMA_IBU,b.AGAMA,b.PENDIDIKAN,b.PEKERJAAN,b.STATUS_KAWIN,b.ISTRISUAMI,
			c.NAMA as carabayar, d.NAMA as POLY, d.KODE_BPJS,a.KDCARABAYAR,e.NAMA as namakamar,e.KODETARIF,e.KELAS as kelaskamar,
      f.NAMASTATUS statusmasuk,g.NAMASTATUS statuskeluar,h.PENDIDIKAN pendidikan,i.NAMAKECAMATAN
      from t_admission a
      left join t_pendaftaran x on a.IDXDAFTAR=x.IDXDAFTAR
      left join m_pasien b on a.IDXPASIEN=b.ID
      left join m_carabayar c on a.KDCARABAYAR=c.ID
      left join m_poly d on d.ID=x.KDPOLY
      left join m_ruang e on a.IDRUANG=e.ID
      left join m_status_masukranap f on a.ALASAN_MASUK=f.ID
      left join m_status_keluarranap g on a.ALASAN_KELUAR=g.ID
      left join m_pendidikan h on b.PENDIDIKAN=h.ID
      left join m_kecamatan i on b.IDKECAMATAN=i.IDKECAMATAN
      where a.ID_ADMISSION='".$ida."' limit 1");
    return $q;
    $q->freeResult();
  }

  public function get_pasien_ranap_1($idx,$idp) {
		$q = $this->db->query("select a.*, x.UMUR,x.JENISKASUS,x.PASIENBARU,x.KDDOKTER,x.TGLREG,x.KDPOLY,x.DPJP,x.NOKARTU,b.TITLE,x.NAMA_PPK_RUJUK,x.KDRUJUK,
			b.NAMA as namapasien,b.NAMA,b.NOMR,b.ALAMAT,b.JENISKELAMIN,b.TEMPAT,b.TGLLAHIR,b.IDKECAMATAN,b.IDKOTA,b.WARGA_NEGARA,b.NOTELP,b.NOKTP,
			b.NAMA_AYAH,b.NAMA_IBU,b.AGAMA,b.PENDIDIKAN,b.PEKERJAAN,b.STATUS_KAWIN,b.ISTRISUAMI,
			c.NAMA as carabayar, d.NAMA as POLY,  d.KODE_BPJS,a.KDCARABAYAR,e.NAMA namakamar,e.KODETARIF,e.KELAS as kelaskamar,
      f.NAMASTATUS statusmasuk,g.NAMASTATUS statuskeluar,h.PENDIDIKAN pendidikan,i.NAMAKECAMATAN
      from t_admission a
      left join t_pendaftaran x on a.IDXDAFTAR=x.IDXDAFTAR
      left join m_pasien b on a.IDXPASIEN=b.ID
      left join m_carabayar c on a.KDCARABAYAR=c.ID
      left join m_poly d on d.ID=x.KDPOLY
      left join m_ruang e on a.IDRUANG=e.ID
      left join m_status_masukranap f on a.ALASAN_MASUK=f.ID
      left join m_status_keluarranap g on a.ALASAN_KELUAR=g.ID
      left join m_pendidikan h on b.PENDIDIKAN=h.ID
      left join m_kecamatan i on b.IDKECAMATAN=i.IDKECAMATAN
      where a.IDXDAFTAR='".$idx."' AND a.IDXPASIEN='".$idp."' and a.STATUSID!=0 limit 1");
      return $q;
      $q->freeResult();
	}

   public function get_pasien_ranap_2($idp,$norawat) {
		$q = $this->db->query("select a.*, x.UMUR,x.JENISKASUS,x.PASIENBARU,x.KDDOKTER,x.TGLREG,x.KDPOLY,x.DPJP,x.NOKARTU,b.TITLE,x.NAMA_PPK_RUJUK,x.KDRUJUK,
			b.NAMA as namapasien,b.NAMA,b.NOMR,b.ALAMAT,b.JENISKELAMIN,b.TEMPAT,b.TGLLAHIR,b.IDKECAMATAN,b.IDKOTA,b.WARGA_NEGARA,b.NOTELP,b.NOKTP,
			b.NAMA_AYAH,b.NAMA_IBU,b.AGAMA,b.PENDIDIKAN,b.PEKERJAAN,b.STATUS_KAWIN,b.ISTRISUAMI,
			c.NAMA as carabayar, d.NAMA as POLY, d.KODE_BPJS, a.KDCARABAYAR,e.NAMA as namakamar,e.KODETARIF,e.KELAS as kelaskamar,
      f.NAMASTATUS statusmasuk,g.NAMASTATUS statuskeluar,h.PENDIDIKAN pendidikan,i.NAMAKECAMATAN
      from t_admission a
      left join t_pendaftaran x on a.IDXDAFTAR=x.IDXDAFTAR
      left join m_pasien b on a.IDXPASIEN=b.ID
      left join m_carabayar c on a.KDCARABAYAR=c.ID
      left join m_poly d on d.ID=x.KDPOLY
      left join m_ruang e on a.IDRUANG=e.ID
      left join m_status_masukranap f on a.ALASAN_MASUK=f.ID
      left join m_status_keluarranap g on a.ALASAN_KELUAR=g.ID
      left join m_pendidikan h on b.PENDIDIKAN=h.ID
      left join m_kecamatan i on b.IDKECAMATAN=i.IDKECAMATAN
      where a.NORAWAT='".$norawat."' AND a.IDXPASIEN='".$idp."' and a.STATUSID!=0 limit 1");
      return $q;
      $q->freeResult();
	}
    
  public function qstatusmasukranap($id) {
    if ($id==0) {
    $q = $this->db->query("select * from m_status_masukranap where STATUSID=1 order by NAMASTATUS asc"); 
  
    } else {
      
      $q = $this->db->query("select * from m_status_masukranap where ID='".$id."' limit 1"); 
    }
    return $q;
    $q->freeResult();
  }
  public function qstatuskeluarranap($id) {
    if ($id==0) {
    $q = $this->db->query("select * from m_status_keluarranap where STATUSID=1 order by NAMASTATUS asc"); 
    
    } else {
        
      $q = $this->db->query("select * from m_status_keluarranap where ID='".$id."' limit 1"); 
    }
    return $q;
    $q->freeResult();
  }

  public function qstatuskeluarranap_1($id='') {
   
    $q = $this->db->query("select * from m_status_keluarranap where ID IN ('".$id."') AND STATUSID=1 order by NAMASTATUS asc"); 
    return $q;
    $q->freeResult();
  }
  public function cek_isi_nott($idruang,$nott) {
        $q = $this->db->query("select a.ID_ADMISSION,a.IDXDAFTAR,b.NOMR,c.TITLE,c.NAMA as namapx from t_admission a 
        left join t_pendaftaran b on a.IDXDAFTAR=b.IDXDAFTAR
        left join m_pasien c on c.ID=b.IDXPASIEN
        where a.IDRUANG='".$idruang."' and a.NOTT='".$nott."' and a.STATUSID=1");
        return $q;
        $q->freeResult();
  }

    /* s: data kunjungan pasien rawat inap */
  private function _dt_query_ranap( $tbl, $column_search, $column_order, $order ) {
    $fpost = $this->request->getPost();
		
    $this->dt = $this->db->table($tbl);
    $this->dt->select("a.ID_ADMISSION,a.IDXDAFTAR,a.IDXORDER, a.IDXPASIEN, a.NORAWAT,a.NOSEP,f.KELAS_RAWAT,a.DOKTERPJ,a.IS_TITIPAN,a.KELAS_ASAL,f.KDCARABAYAR, a.TGL_MASUKRS_AWAL,
    a.PJ_1,a.ALAMATPJ_1,a.TELP_PJ1,f.TGL_MASUKRS, f.IDRUANG, f.NOTT, f.ALASAN_MASUK,f.ALASAN_KELUAR,a.ICD_MASUK_1, a.NIP, a.TGL_PINDAH,f.TGL_KELUARRS,f.STATUSID,f.KELAS_RAWAT, 
    b.NOMR,b.TITLE,b.NAMA as namapasien, b.ID, b.ALAMAT, b.IDKECAMATAN, b.IDKOTA,b.TGLLAHIR,b.JENISKELAMIN, c.NAMA as carabayar, g.KELAS as kelas_asal,e.NAMA as namakamar,
    x.UMUR,x.JENISKASUS,x.PASIENBARU,x.IDKELOMPOK_PASIEN,x.TGLREG,x.KDPOLY,x.NOKARTU");
    $this->dt->join( 't_pendaftaran x', 'a.IDXDAFTAR = x.IDXDAFTAR','left' );
    $this->dt->join( 't_history_ranap f', 'a.ID_ADMISSION = f.ID_ADMISSION','left' );
    $this->dt->join( 'm_pasien b', 'a.IDXPASIEN=b.ID','left' );
    $this->dt->join( 'm_carabayar c', 'f.KDCARABAYAR = c.ID','left' );
    $this->dt->join( 'm_ruang e', 'f.IDRUANG = e.ID','left' );
    $this->dt->join( 'm_kelas g', 'g.ID = a.KELAS_ASAL','left' );

    if ( @$fpost['cekbelum'] && trim(@$fpost['cekbelum'])==1){	  
      $this->dt->where(" (f.TGL_KELUARRS='0000-00-00 00:00:00' OR f.TGL_KELUARRS IS NULL)");
      //$this->dt->where("f.TGL_KELUARRS<>'0000-00-00 00:00:00' OR f.TGL_KELUARRS IS NOT NULL");
    }
    
    if ( @$fpost[ 'tglmrs1'] != '' && @$fpost['tglmrs2'] != '' ) {

      $this->dt->where( "f.TGL_MASUKRS >= '" . date_saveto_db( $fpost[ 'tglmrs1'], 1 ) . " 00:00:00' 
      AND f.TGL_MASUKRS <= '" . date_saveto_db( $fpost[ 'tglmrs2'], 1 ) . " 23:59:59'" );
    }

    if ( @$fpost[ 'tglkrs1'] != '' && @$fpost[ 'tglkrs2'] != '' ) {

        $this->dt->where( " (f.TGL_KELUARRS >= '" . date_saveto_db( $fpost[ 'tglkrs1'], 1 ) . " 00:00:00' 
        AND f.TGL_KELUARRS <= '" . date_saveto_db( $fpost[ 'tglkrs2'], 1 ) . " 23:59:59')" );
    }

    if ( @$fpost[ 'idkamar'] && @$fpost[ 'idkamar'] != '' ) {
      $this->dt->where( "f.IDRUANG='".@$fpost[ 'idkamar' ]."'");
    }

    if ( @$fpost[ 'dokter']  && @$fpost[ 'dokter'] != '' ) {
      $this->dt->where( "a.DOKTERPJ='".$fpost[ 'dokter']."' ");
    }

    if (@$fpost[ 'norm'] && trim( @$fpost[ 'norm'] ) != '' ) {
      $this->dt->where( "b.NOMR LIKE '%" . trim( $fpost[ 'norm'] ) . "%'" );
    }
    if ( @$fpost[ 'namapx'] && trim( @$fpost[ 'namapx'] ) != '' ) {
      $this->dt->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $fpost[ 'namapx'] ) ) . "%'" );
    }

    if ( @$fpost[ 'penjamin'] && @$fpost[ 'penjamin'] != '' ) {
      $this->dt->where( " f.KDCARABAYAR='".$fpost[ 'penjamin']."' ");
    }

    if (@$fpost['selmasuk']){
      $masuk1 = implode(',',@$fpost['selmasuk']);				  
      $this->dt->where("f.ALASAN_MASUK IN (".$masuk1.")");
    } 
    
    if (@$fpost['selkeluar']){
        $keluar1 = implode(',',@$fpost['selkeluar']);	
        $this->dt->where("f.ALASAN_KELUAR IN (".$keluar1.")");		
    } 

    $i = 0;
    foreach ($column_search as $item){
     
      if(!empty($fpost['search']['value'])){ 
        if($i===0){
          $this->dt->groupStart();
          $this->dt->like($item, $fpost['search']['value']);
        }
        else{
         
          $this->dt->orLike($item, $fpost['search']['value']);
         
        }
        if(count($column_search) - 1 == $i)
          $this->dt->groupEnd();
      }
      $i++;
      
    }
    if($this->request->getPost('order')){
        $this->dt->orderBy($column_order[$this->request->getPost('order')['0']['column']], $this->request->getPost('order')['0']['dir']);
      } 
    else if(isset($order)){
      $this->dt->orderBy(key($order), $order[key($order)]);
    }
  }

  public function get_dt_ranap( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_ranap($tbl,$column_search,$column_order,$order);
    if($this->request->getPost('length') != -1)
      $this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
    if ($addwhere!='') {
      $this->dt->where($addwhere);
    } 
    $query = $this->dt->get();
    return $query->getResult();
  }

  public function count_filtered_ranap( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_ranap($tbl,$column_search,$column_order,$order);
	
    if ($addwhere!='') {
      $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_ranap( $tbl, $addwhere ) {
    $this->dt = $this->db->table($tbl);
   $this->dt->select("a.ID_ADMISSION,a.IDXDAFTAR,a.IDXORDER, a.IDXPASIEN, a.NORAWAT,a.NOSEP,f.KELAS_RAWAT,a.DOKTERPJ,a.IS_TITIPAN,a.KELAS_ASAL,f.KDCARABAYAR, a.TGL_MASUKRS_AWAL,
    a.PJ_1,a.ALAMATPJ_1,a.TELP_PJ1,f.TGL_MASUKRS, f.IDRUANG, f.NOTT, f.ALASAN_MASUK,f.ALASAN_KELUAR,a.ICD_MASUK_1, a.NIP, a.TGL_PINDAH,f.TGL_KELUARRS,f.STATUSID,f.KELAS_RAWAT, 
    b.NOMR,b.TITLE,b.NAMA as namapasien, b.ID, b.ALAMAT, b.IDKECAMATAN, b.IDKOTA,b.TGLLAHIR,b.JENISKELAMIN, c.NAMA as carabayar, g.KELAS as kelas_asal,e.NAMA as namakamar,
    x.UMUR,x.JENISKASUS,x.PASIENBARU,x.IDKELOMPOK_PASIEN,x.TGLREG,x.KDPOLY,x.NOKARTU");
    $this->dt->join( 't_pendaftaran x', 'a.IDXDAFTAR = x.IDXDAFTAR','left' );
    $this->dt->join( 't_history_ranap f', 'a.ID_ADMISSION = f.ID_ADMISSION','left' );
    $this->dt->join( 'm_pasien b', 'a.IDXPASIEN=b.ID','left' );
    $this->dt->join( 'm_carabayar c', 'f.KDCARABAYAR = c.ID','left' );
    $this->dt->join( 'm_ruang e', 'f.IDRUANG = e.ID','left' );
    $this->dt->join( 'm_kelas g', 'g.ID = a.KELAS_ASAL','left' );

      
    if ( @$fpost['cekbelum'] && trim(@$fpost['cekbelum'])==1){	  
      $this->dt->where("(f.TGL_KELUARRS='0000-00-00 00:00:00' OR f.TGL_KELUARRS IS NULL)");
    }
      
    if ( @$fpost[ 'tglmrs1'] != '' && @$fpost['tglmrs2'] != '' ) {
      $this->dt->where( "f.TGL_MASUKRS >= '" . date_saveto_db( $fpost[ 'tglmrs1'], 1 ) . " 00:00:00' 
      AND f.TGL_MASUKRS <= '" . date_saveto_db( $fpost[ 'tglmrs2'], 1 ) . " 23:59:59'" );
    }

    if ( @$fpost[ 'tglkrs1'] != '' && @$fpost[ 'tglkrs2'] != '' ) {
      $this->dt->where( " (f.TGL_KELUARRS >= '" . date_saveto_db( $fpost[ 'tglkrs1'], 1 ) . " 00:00:00' 
      AND f.TGL_KELUARRS <= '" . date_saveto_db( $fpost[ 'tglkrs2'], 1 ) . " 23:59:59') " );
    }

    if ( @$fpost[ 'idkamar']  && @$fpost[ 'idkamar'] != '' ) {
       $this->dt->where( "f.IDRUANG='".@$fpost[ 'idkamar' ]."'");
    }
    
    if ( @$fpost[ 'dokter']  && @$fpost[ 'dokter'] != '' ) {
       $this->dt->where( "a.DOKTERPJ='".$fpost[ 'dokter']."' ");
    }

    if (@$fpost[ 'norm'] && trim( @$fpost[ 'norm'] ) != '' ) {
      $this->dt->where( "b.NOMR LIKE '%" . trim( $fpost[ 'norm'] ) . "%'" );
    }
    if ( @$fpost[ 'namapx'] && trim( @$fpost[ 'namapx'] ) != '' ) {
      $this->dt->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $fpost[ 'namapx'] ) ) . "%'" );
    }

    if ( @$fpost[ 'penjamin'] && @$fpost[ 'penjamin'] != '' ) {
         $this->dt->where( " f.KDCARABAYAR='".$fpost[ 'penjamin']."' ");
    }

    if (@$fpost['selmasuk']){
      $masuk1 = implode(',',@$fpost['selmasuk']);				  
      $this->dt->where("f.ALASAN_MASUK IN (".$masuk1.")");
    } 
    
    
    if (@$fpost['selkeluar']){
        $keluar1 = implode(',',@$fpost['selkeluar']);	
        
        $this->dt->where("f.ALASAN_KELUAR IN (".$keluar1.")");		
        
    } 

    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();
  }
  /* s: data kunjungan pasien rawat inap */

   //s: ews 
  public function get_ews($addwhere='') {
    $q = $this->db->query("SELECT a.*,b.ID_ADMISSION,d.NAMA nmruang,c.NAMA nmpasien,c.NOMR
    FROM t_pemeriksaan_ttv a
    left join t_admission b on a.IDXDAFTAR=b.IDXDAFTAR
    left join m_pasien c on a.IDXPASIEN = c.ID
    left join m_ruang d on a.IDRUANG=d.ID
    WHERE a.STATUSID=1 AND a.TOTAL_SCORE>='5'  ".$addwhere." order by a.ID DESC limit 30");
    return $q;
    $q->freeResult();
	}

  public function del_ttv($id) {
    $data_upd = array(
      'MOD_BY'=>session()->get('idp'),
      'MOD_DATE'=>datenow(),
      'STATUSID'=>0
      );
  
    $this->db->table('t_pemeriksaan_ttv')->where('ID', $id)->update($data_upd);
  }

  //e: ews

  //s: resume pulang
  public function get_resume_pulang($addwhere='') {
    $q = $this->db->query("SELECT a.*,b.ID_ADMISSION,d.NAMA nmruang,c.NAMA nmpasien,c.NOMR,f.NAMASTATUS
    FROM t_resumemedis_ranap a
    left join t_admission b on a.IDXDAFTAR=b.IDXDAFTAR
    left join m_pasien c on a.IDXPASIEN = c.ID
    left join m_ruang d on a.IDRUANG=d.ID
    left join m_status_keluarranap f on a.CARA_KELUAR=f.ID
    WHERE a.STATUSID=1 AND DATE_FORMAT(a.TGL_KRS,'%Y-%m-%d %H:%i')!='0000-00-00 00:00'  ".$addwhere." order by a.ID DESC limit 50");
    return $q;
    $q->freeResult();
	}
   //e: resume pulang

   //s: asemen medis ranap
  public function update_printcounter_asesmen($table,$idxdaftar,$koderm) {
    $q =  $this->db->query("update ".$table." set PRINT_COUNTER=PRINT_COUNTER+1,PRINT_BY='".session()->get('idp')."',PRINT_DATE='".datenow()."' where IDXDAFTAR='".$idxdaftar."' and KODE_RM='".$koderm."' and STATUSID='1'");
    return $q;
    $q->freeResult();
  } 
  public function asmedis($idxpasien,$idxdaftar,$koderm) {
		$q = $this->db->query("SELECT a.*,b.* FROM t_diagnosaterapi_ranap a 
    left join t_detail_diagnosaterapi_ranap b on a.IDXTERAPI=b.IDXTERAPI
    WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.KODE_RM='".$koderm."' ORDER BY a.IDXTERAPI limit 1");
		return $q;
		$q->freeResult();
	}
	
	public function dokter_x_diagnosis($idxdaftar,$koderm='') {
    $q = $this->db->query("select a.CREATED_BY,a.IDXDAFTAR,a.KODE_RM from t_diagnosaterapi_ranap a where  a.IDXDAFTAR='".$idxdaftar."' and a.KODE_RM='".$koderm."' and a.STATUSID='1'  order by  a.IDXTERAPI DESC LIMIT 1");
    return $q;
    $q->freeResult();
	}

  public function asmedis_ranap_for_sharing_data($idxpasien,$idxdaftar) {
    $q = $this->db->query("SELECT a.*,b.*
FROM t_diagnosaterapi_ranap a left join t_detail_diagnosaterapi_ranap b on a.IDXTERAPI=b.IDXTERAPI
WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' ORDER BY a.IDXTERAPI desc limit 1");
  return $q;
  $q->freeResult();
}
   //e:asesmen medis ranap

  
  //s : get images anno 
	public function get_img_anno($idxpasien,$idxdaftar,$idimage) {
		$q = $this->db->query("select * from t_diagnosa_images where IDXPASIEN='".$idxpasien."' and IDXDAFTAR='".$idxdaftar."' and IDIMAGE='".$idimage."' and STATUSID='1' order by ID ASC");
		return $q;
		$q->freeResult();
	}
	//e: get images anno

  	//s: as medis dicetak print ke
	public function asmedis_print_counter($idxpasien,$idxdaftar,$koderm) {
		$q = $this->db->query("SELECT a.PRINT_COUNTER FROM t_diagnosaterapi_ranap a
		WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.KODE_RM='".$koderm."' ORDER BY a.IDXTERAPI limit 1");
		foreach ($q->getResultArray() as $rcounter);
		return $rcounter['PRINT_COUNTER'];
		$q->freeResult();
	}
	//e: as medis dicetak print ke

    	//s: as medis dicetak print ke
	public function asperawat_print_counter($idxpasien,$idxdaftar,$koderm) {
		$q = $this->db->query("SELECT a.PRINT_COUNTER FROM t_diagnosakep_ranap a
				WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.KODE_RM='".$koderm."' ORDER BY a.id_diagnosakep limit 1");
		//foreach ($q->getResultArray() as $rcounter);
    $rcounter = $q->getRowArray();
		return @$rcounter['PRINT_COUNTER'] ?? 0;
		$q->freeResult();
	}
	//e: as medis dicetak print ke

  public function qget_alergi_ranap($idp,$limit=1) {
		$q = $this->db->query("(select b.RIWAYAT_ALERGI as riwayat_alergi,a.IDXTERAPI as idxterapi,a.CREATED_DATE as tanggal,
    a.CREATED_BY as createdby
    from t_diagnosaterapi_ranap a
    left join t_detail_diagnosaterapi_ranap b on a.IDXTERAPI=b.IDXTERAPI
    WHERE a.IDXPASIEN='".$idp."' and b.RIWAYAT_ALERGI<>'0'
    UNION ALL
    select b.RIWAYAT_ALERGI as riwayat_alergi,a.id_diagnosakep as idxterapi,a.jam_selesai as tanggal,a.created_by as createdby
    from t_diagnosakep_ranap a
    left join t_detail_diagnosakep_ranap b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
    WHERE a.IDXPASIEN='".$idp."' and b.RIWAYAT_ALERGI<>'0'
    ) order by tanggal desc limit ".$limit."");
		return $q;
		$q->freeResult();
	}

  public function get_status_lokalis($idx,$idp) {
    $q = $this->db->query("select b.STATUS_LOKALIS from t_detail_diagnosaterapi_ranap b left join
t_diagnosaterapi_ranap a on b.IDXTERAPI=a.IDXTERAPI 
where  a.IDXDAFTAR='".$idx."' and a.IDXPASIEN='".$idp."'");
$row =  $q ->getResultArray();
return @$row[0]['STATUS_LOKALIS'];
$q->freeResult();

  }

  //s: asesmen keperawatan
  public function asperawat($idxpasien,$idxdaftar,$koderm) {
		$q = $this->db->query("SELECT a.*,b.*,c.* FROM t_diagnosakep_ranap a 
        left join t_detail_diagnosakep_ranap b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
        left join t_detail_diagnosakep_ranap_2 c on a.id_diagnosakep=c.ID_DIAGNOSAKEP
		WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.KODE_RM='".$koderm."' ORDER BY a.id_diagnosakep limit 1");
		return $q;
		$q->freeResult();
	}


	public function perawat_x_diagnosis($idxdaftar,$koderm='') {
    $q = $this->db->query("select a.created_by,a.IDXDAFTAR,a.KODE_RM from t_diagnosakep_ranap a where  a.IDXDAFTAR='".$idxdaftar."' and a.KODE_RM='".$koderm."' and a.STATUSID='1' order by  a.id_diagnosakep DESC LIMIT 1");
    return $q;
    $q->freeResult();
	}

    public function asperawat_for_sharing_data($idxpasien,$idxdaftar) {
        $q = $this->db->query("SELECT a.id_kategori,a.id_diagnosis,a.KODE_RM,b.GCS,b.TEKANAN_DARAH,b.TEKANAN_DARAH_DIASTOLE,b.SPO2,b.TINGGI_BADAN,b.BERAT_BADAN,b.IMT,b.SUHU,b.PERNAFASAN,b.NADI,b.NADI_NOTE,
        b.RIWAYAT_ALERGI,b.ANAMNESIS, b.RIWAYAT_PENYAKIT
  FROM t_diagnosakep_ranap a left join t_detail_diagnosakep_ranap b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
    WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' ORDER BY a.id_diagnosakep desc limit 1");
      return $q;
      $q->freeResult();
    }

  //e: asesmen keperawatan

  //s: implementasi keperawatan
  public function qdischarge_planning($id,$idp,$idx) {
    if ($id==0 and $idp!='' and $idx!='') {
      $q = $this->db->query("select * from t_discharge where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TANGGAL ASC,ID ASC");
    } else {
      $q = $this->db->query("select * from t_discharge where ID='".$id."' limit 1");
    }
    return $q;
    $q->freeResult();
  }  

  public function del_discharge($id) {
    $q = $this->db->query( "update t_discharge set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID ='" . trim( $id ) . "' ");
    return $q;
    $q->freeResult();
  }
  //e: discharge planning

    //s: implementasi_kep
    public function qimplementasi_kep($id,$idp,$idx) {
      if ($id==0) {
        $q = $this->db->query("select * from t_diagnosakep_implementasi where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TGL_ASESMEN ASC,id_diagnosakep ASC");
      } else {
        $q = $this->db->query("select * from t_diagnosakep_implementasi where id_diagnosakep='".$id."' limit 1");
      }
      return $q;
      $q->freeResult();
    }  
  
    public function del_implementasi_kep($id) {
      $q = $this->db->query( "update t_diagnosakep_implementasi set STATUSID='0',MOD_DATE='".datenow()."' where id_diagnosakep ='" . trim( $id ) . "' ");
      return $q;
      $q->freeResult();
    }
    //e: implementasi keperawatan

     //s: implementasi kebidanan
  public function qimplementasi_keb($id,$idp,$idx) {
      if ($id==0) {
        $q = $this->db->query("select * from t_diagnosakeb_implementasi where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TGL_ASESMEN ASC,id_diagnosakep ASC");
      } else {
        $q = $this->db->query("select * from t_diagnosakeb_implementasi where id_diagnosakep='".$id."' limit 1");
      }
      return $q;
      $q->freeResult();
  }  
  
    public function del_implementasi_keb($id) {
      $q = $this->db->query( "update t_diagnosakeb_implementasi set STATUSID='0',MOD_DATE='".datenow()."' where id_diagnosakep ='" . trim( $id ) . "' ");
      return $q;
      $q->freeResult();
    }
    //e: implementasi keperawatan

   //s : asesmen kebidanan
	public function asbidan($idxpasien,$idxdaftar,$koderm) {
    $q = $this->db->query("SELECT a.*,b.* FROM t_diagnosakep_ranap a 
  left join t_detail_diagnosakep_bidan_ranap b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
    WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' and a.KODE_RM='".$koderm."' ORDER BY a.id_diagnosakep limit 1");
      return $q;
      $q->freeResult();
    }

    public function asbidan_for_sharing_data($idxpasien,$idxdaftar) {
    $q = $this->db->query("SELECT a.id_kategori,a.id_diagnosis,a.KODE_RM,b.GCS,b.TEKANAN_DARAH,b.TEKANAN_DARAH_DIASTOLE,b.SPO2,b.TINGGI_BADAN,b.BERAT_BADAN,b.IMT,b.SUHU,b.PERNAFASAN,b.NADI,b.NADI_NOTE,
    b.RIWAYAT_ALERGI,b.ANAMNESIS, b.RIWAYAT_PENYAKIT
FROM t_diagnosakep_ranap a left join t_detail_diagnosakep_bidan_ranap b on a.id_diagnosakep=b.ID_DIAGNOSAKEP
WHERE a.IDXPASIEN ='".$idxpasien."' and a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID='1' ORDER BY a.id_diagnosakep desc limit 1");
  return $q;
  $q->free_result();
}
    //s : asesmen kebidanan

      //s: terapi wicara 
  public function qterapi_wicara($idx,$idp) {
    $q = $this->db->query( "select * from t_terapi_wicara where JENIS_LAYANAN='4' and IDXDAFTAR ='" . trim( $idx ) . "' and IDXPASIEN ='" . trim( $idp ) . "' and STATUSID='1' order by ID DESC limit 1");
    return $q;
    $q->freeResult();
    
  }

  public function perawat_terapi_wicara($idx,$idp) {
    $q = $this->db->query( "select CREATED_BY from t_terapi_wicara where JENIS_LAYANAN='4' and IDXDAFTAR ='" . trim( $idx ) . "' and IDXPASIEN ='" . trim( $idp ) . "' and STATUSID='1' order by ID DESC limit 1");
    return $q;
    $q->freeResult();
    
  }
  //e: terapi wicara

  //s: okupasi terapi
  public function qokupasi_terapi($idx,$idp) {
    $q = $this->db->query( "select * from t_okupasi_terapi where JENIS_LAYANAN='4' and IDXDAFTAR ='" . trim( $idx ) . "' and IDXPASIEN ='" . trim( $idp ) . "' and STATUSID='1' order by ID DESC limit 1");
    return $q;
    $q->freeResult();
    
  }

  public function perawat_okupasi_terapi($idx,$idp) {
    $q = $this->db->query( "select CREATED_BY from t_okupasi_terapi where JENIS_LAYANAN='4' and IDXDAFTAR ='" . trim( $idx ) . "' and IDXPASIEN ='" . trim( $idp ) . "' and STATUSID='1' order by ID DESC limit 1");
    return $q;
    $q->freeResult();
    
  }
  //e: okupasi terapi

  //s: konsul ranap
  public function konsul_dokter($idxdaftar) {
    $q = $this->db->query("select a.*,b.NAMA as nama_kamar from t_konsul_ranap  a 
left join m_ruang b on a.IDRUANG=b.ID
where a.IDXDAFTAR='".$idxdaftar."' and a.JENIS_LAYANAN='4' and a.STATUSID=1  order by a.CREATED_DATE DESC,a.ID DESC");
return $q;
$q->freeResult();
  }

    public function konsul_dokter_all($idxdaftar) {
    $q = $this->db->query("SELECT a.*,COALESCE(b.NAMA, c.NAMA) AS nama_kamar FROM t_konsul_ranap a
LEFT JOIN m_ruang b 
    ON a.IDRUANG = b.ID AND a.JENIS_LAYANAN = 4
LEFT JOIN m_poly c 
    ON a.IDRUANG = c.ID AND a.JENIS_LAYANAN <> 4
WHERE a.IDXDAFTAR = '".$idxdaftar."'  AND a.STATUSID = 1 ORDER BY a.CREATED_DATE DESC, a.ID DESC");
return $q;
$q->freeResult();
  }

  public function del_konsul_ranap($id) {
    $data_upd = array(
      'MOD_BY'=>session()->get('idp'),
      'MOD_DATE' => datenow(),
      'STATUSID'=>0
      );
  
    $builder = $this->db->table('t_konsul_ranap');
    $builder->where('ID', $id);
    $builder->update($data_upd);
    
  }

  public function get_konsul_ranap($addwhere='') {
    $q = $this->db->query("select a.*,b.IDXDAFTAR,b.ID_ADMISSION,c.ID as IDXPASIEN,c.NOMR,c.NAMA as nama_lengkap, d.NAMA as nama_ruang
    from t_konsul_ranap a 
    left join t_admission  b on a.IDXDAFTAR=b.IDXDAFTAR
    left join m_pasien  c on c.ID=b.IDXPASIEN
    left join m_ruang d on a.IDRUANG=d.ID
    where a.STATUSID=1   ".$addwhere." order by a.TANGGAL DESC limit 25");
    return $q;
    $q->freeResult();
  }

  //e: konsul ranap

  //s: mpp
	public function qmpp($id,$idp,$idx) {
    if ($id==0) {
      $q = $this->db->query("select * from t_mpp where IDXPASIEN='".$idp."' and IDXDAFTAR='".$idx."' and STATUSID='1' order by TANGGAL DESC");
    } else {
      $q = $this->db->query("select * from t_mpp where ID='".$id."' limit 1");
    }
    return $q;
    $q->freeResult();
  } 
  
   public function mpp_edit($id) {
    $q = $this->db->query( "select * from t_mpp where ID='".$id."' limit 1");
    return $q;
    $q->freeResult();
  }

  public function mpp_del($id) {
    $q = $this->db->query( "update t_mpp set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID ='" . trim( $id ) . "' ");
    return $q;
    $q->freeResult();
  }
  //e: mpp

  /* s: evaluasi mpp */
  public function get_evaluasi_mpp($idxdaftar,$addwhere='') {
    $q = $this->db->query("select * from t_evaluasi_mpp  
    where STATUSID='1' and IDXDAFTAR='".$idxdaftar."' ".$addwhere." order by ID DESC");	  
    return $q;   
    $q->freeResult();  
  }
  /* e: evaluasi mpp */

  	/* s: history ranap */
	public function hisranap($ida) {
		$q =  $this->db->query("select a.*,b.NAMA nmruang,c.NAMASTATUS statusmasuk,d.NAMASTATUS statuskeluar,e.NAMA carabayar  from t_history_ranap a
		left join m_ruang b on a.IDRUANG = b.ID
		left join m_status_masukranap c on a.ALASAN_MASUK = c.ID
		left join m_status_keluarranap d on a.ALASAN_KELUAR = d.ID
		left join m_carabayar e on a.KDCARABAYAR = e.ID
		where a.ID_ADMISSION='".$ida."' and a.STATUSID!=0 order by a.TGL_MASUKRS DESC,a.ID DESC");
		return $q;
	$q->freeResult();  
		
	}
	
	public function hisranap_lainnya($idp) {
		$q =  $this->db->query("select a.*,b.NAMA nmruang,c.NAMASTATUS statusmasuk,d.NAMASTATUS statuskeluar,e.NAMA carabayar  from t_history_ranap a
		left join m_ruang b on a.IDRUANG = b.ID
		left join m_status_masukranap c on a.ALASAN_MASUK = c.ID
		left join m_status_keluarranap d on a.ALASAN_KELUAR = d.ID
		left join m_carabayar e on a.KDCARABAYAR = e.ID
		 where a.IDXPASIEN='".$idp."' and a.STATUSID!=0 order by a.TGL_MASUKRS DESC,a.ID DESC");
		return $q;
	$q->freeResult();  
		
	}
	
	public function get_hisranap($idhis) {
		$q =  $this->db->query("select a.*,b.NAMA nmruang,c.NAMASTATUS statusmasuk,d.NAMASTATUS statuskeluar,e.NAMA carabayar  from t_history_ranap a
		left join m_ruang b on a.IDRUANG = b.ID
		left join m_status_masukranap c on a.ALASAN_MASUK = c.ID
		left join m_status_keluarranap d on a.ALASAN_KELUAR = d.ID
		left join m_carabayar e on a.KDCARABAYAR = e.ID
		where a.ID='".$idhis."'");
		return $q;
	$q->freeResult();  
		
	}
	
		public function get_hisranap_2($idhis) {
		$q =  $this->db->query("select a.*,b.NAMA nmruang,b.KODETARIF KODETARIF,c.NAMASTATUS statusmasuk,d.NAMASTATUS statuskeluar,e.NAMA carabayar,g.NAMA namapasien,g.TEMPAT,g.TGLLAHIR,g.JENISKELAMIN,h.TGL_MASUKRS_AWAL,a.TGL_MASUKRS,  
    f.NOMR,f.TGLREG from t_history_ranap a
		left join m_ruang b on a.IDRUANG = b.ID
		left join m_status_masukranap c on a.ALASAN_MASUK = c.ID
		left join m_status_keluarranap d on a.ALASAN_KELUAR = d.ID
		left join m_carabayar e on a.KDCARABAYAR = e.ID
		left join t_pendaftaran f on a.IDXDAFTAR=f.IDXDAFTAR
		left join  m_pasien g on g.ID=f.IDXPASIEN
		left join  t_admission h on h.ID_ADMISSION=a.ID_ADMISSION
		where a.ID='".$idhis."'");
		return $q;
	$q->freeResult();  
		
	}
	
	/* s: history ranap */

  //s: mutasi / transfer ruang 
  public function get_mutasi_ruang($addwhere='') {
    $q = $this->db->query("SELECT a.*,x.ID_ADMISSION,d.NAMA nmruang,e.NAMA nmruang_tujuan,c.NAMA nmpasien
      FROM t_transfer_internal a
      left join t_admission x on x.IDXDAFTAR=a.IDXDAFTAR
      left join t_pendaftaran b on a.IDXDAFTAR=b.IDXDAFTAR
      left join m_pasien c on c.ID = b.IDXPASIEN
      left join m_ruang d on d.ID=a.IDRUANG_ASAL
      left join m_ruang e on e.ID=a.IDRUANG_TUJUAN
      WHERE a.STATUSID=1 and a.JENIS_LAYANAN='4' ".$addwhere." order by ID DESC");
    return $q;
    $q->freeResult();
  }

  public function  del_transfer_pasien($id) {
    $data_upd = array(
      'MOD_BY'=>session()->get('idp'),
      'MOD_DATE' => datenow(),
      'STATUSID'=>0
      );
  
    $this->db->table('t_transfer_internal')->where('ID', $id)->update($data_upd);
  }

  public function cek_transfer_pasien($idx,$idkamar) {
    $q = $this->db->query("select * from t_transfer_internal where IDXDAFTAR='".$idx."' and IDRUANG_TUJUAN='".$idkamar."' order by ID DESC limit 1");
    return $q;
    $q->freeResult();
  }
     //e: mutasi / transfer ruang

	
}