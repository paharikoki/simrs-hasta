<?php
/* model for web app by irfani@gmail.com */

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class Mrekammedis extends Model
{
    public function __construct()
	{
		$this->db = db_connect();
		$this->request = \Config\Services::request();
		$this->dbantiran = db_connect('dbantrian');
	}

  #region Lap Pengunjung
  /* s: lap pengunjung */
  private function _dt_query_pengunjung( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('b.NOMR,a.IDXPASIEN,a.IDXDAFTAR,a.PASIENBARU,a.IDCARABAYAR,b.TGLLAHIR,b.NAMA as namapx,
            b.JENISKELAMIN,b.AGAMA,b.STATUS_KAWIN,j.PENDIDIKAN,j.PENDIDIKAN as namapendidikan,b.PEKERJAAN,k.PEKERJAAN as namapekerjaan,a.KDPOLY,a.TGLREG,a.JAMREG,
            c.NAMA as nama_klinik, d.NAMA as carabayar,e.keterangan as statuskeluar,
            a.KDRUJUK,
            a.NAMA_PPK_RUJUK,
            a.CREATED_BY,
            b.PEKERJAAN,
            b.IDKELURAHAN,
            b.IDKECAMATAN,
            b.IDKOTA,
            b.IDPROVINSI,
            f.NAMAKELURAHAN,
            g.NAMAKECAMATAN,
            h.NAMAKOTA,
            i.NAMAPROVINSI,
            b.TGLLAHIR');
    $this->dt->join('m_pasien b', 'a.IDXPASIEN = b.ID' );
    $this->dt->join('m_poly c', 'c.ID = a.KDPOLY' );
    $this->dt->join('m_carabayar d', 'd.ID=a.IDCARABAYAR' );
    $this->dt->join('m_statuskeluar e', 'e.status=a.STATUS_KELUAR');
    $this->dt->join('m_kelurahan f', 'f.IDKELURAHAN=b.IDKELURAHAN');
    $this->dt->join('m_kecamatan g', 'g.IDKECAMATAN=b.IDKECAMATAN');
    $this->dt->join('m_kota h', 'h.IDKOTA=b.IDKOTA');
    $this->dt->join('m_provinsi i', 'i.IDPROVINSI=b.IDPROVINSI');
    $this->dt->join('m_pendidikan j', 'j.ID=b.PENDIDIKAN');
    $this->dt->join('m_pekerjaan k', 'k.ID=b.PEKERJAAN');

    //add filter
   if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->dt->where( "(DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TGLREG,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'klinik' ) && trim( $this->request->getPost( 'klinik' ) ) != '' ) {
      $this->dt->where( "a.KDPOLY='" . trim( $this->request->getPost( 'klinik' ) ) . "'" );
    }

    if ( $this->request->getPost( 'carabayar' ) && trim( $this->request->getPost( 'carabayar' ) ) != '' ) {
      $this->dt->where( "a.IDCARABAYAR='" . trim( $this->request->getPost( 'carabayar' ) ) . "'" );
    }


    $i = 0;
		foreach ($column_search as $item){
			if(!empty($this->request->getPost('search')['value'])){ 
				if($i===0){
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				}
				else{
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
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

  public function get_dt_pengunjung( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_pengunjung( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
  }

  public function count_filtered_pengunjung( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_pengunjung( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_pengunjung( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
    $this->builder->select('b.NOMR,a.IDXPASIEN,a.IDXDAFTAR,a.PASIENBARU,a.IDCARABAYAR,b.TGLLAHIR,b.NAMA as namapx,
      b.JENISKELAMIN,b.AGAMA,b.STATUS_KAWIN,b.PENDIDIKAN,j.PENDIDIKAN as namapendidikan,b.PEKERJAAN,k.PEKERJAAN as namapekerjaan,a.KDPOLY,a.TGLREG,a.JAMREG,
      c.NAMA as nama_klinik, d.NAMA as carabayar,e.keterangan as statuskeluar,
      a.KDRUJUK,
      a.NAMA_PPK_RUJUK,
      a.CREATED_BY,
      b.IDKELURAHAN,
      b.IDKECAMATAN,
      b.IDKOTA,
      b.IDPROVINSI,
      f.NAMAKELURAHAN,
      g.NAMAKECAMATAN,
      h.NAMAKOTA,
      i.NAMAPROVINSI');
    $this->builder->join('m_pasien b', 'a.IDXPASIEN = b.ID' );
    $this->builder->join('m_poly c', 'c.ID = a.KDPOLY' );
    $this->builder->join('m_carabayar d', 'd.ID=a.IDCARABAYAR' );
    $this->builder->join('m_statuskeluar e', 'e.status=a.STATUS_KELUAR');
    $this->builder->join('m_kelurahan f', 'f.IDKELURAHAN=b.IDKELURAHAN');
    $this->builder->join('m_kecamatan g', 'g.IDKECAMATAN=b.IDKECAMATAN');
    $this->builder->join('m_kota h', 'h.IDKOTA=b.IDKOTA');
    $this->builder->join('m_provinsi i', 'i.IDPROVINSI=b.IDPROVINSI');
    $this->builder->join('m_pendidikan j', 'j.ID=b.PENDIDIKAN');
    $this->builder->join('m_pekerjaan k', 'k.ID=b.PEKERJAAN');
    //add filter
    if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TGLREG,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'klinik' ) && trim( $this->request->getPost( 'klinik' ) ) != '' ) {
      $this->builder->where( "a.KDPOLY='" . trim( $this->request->getPost( 'klinik' ) ) . "'" );
    }

    if ( $this->request->getPost( 'carabayar' ) && trim( $this->request->getPost( 'carabayar' ) ) != '' ) {
      $this->builder->where( "a.IDCARABAYAR='" . trim( $this->request->getPost( 'carabayar' ) ) . "'" );
    }
  
 

    if ( $addwhere != '' ) {
       $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
  //e: lap pengunjung
  #endregion


  #region Lap Kunjungan
  /* s: lap kunjungan */
  private function _dt_query_kunjungan( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('a.IDXPASIEN,a.IDXDAFTAR,a.KDPOLY,b.PASIENBARU,b.UMUR,
      b.IDCARABAYAR,c.TGLLAHIR,c.NAMA as namapx,c.NOMR,
      c.JENISKELAMIN,c.ALAMAT,b.TGLREG,b.JAMREG, d.NAMA as nama_klinik, x.NAMA as carabayar, 
      e.keterangan as statuskeluar,a.DIAGNOSA_MEDIS,a.DIAGNOSA_MEDIS2,f.NAMAKELURAHAN,g.NAMAKECAMATAN,h.fullname as NAMADOKTER,i.id_diagnosis,i.created_by,b.KLL,b.NAMA_PPK_RUJUK');
    $this->dt->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->dt->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->dt->join('m_poly d', 'a.KDPOLY = d.ID' );
    $this->dt->join('m_carabayar x', 'b.IDCARABAYAR=x.ID' );
    $this->dt->join('m_statuskeluar e', 'e.status=a.TINDAK_LANJUT');
    $this->dt->join('m_kelurahan f', 'f.IDKELURAHAN=c.IDKELURAHAN');
    $this->dt->join('m_kecamatan g', 'g.IDKECAMATAN=c.IDKECAMATAN');
    $this->dt->join('v_alldokter h', 'a.DPJP=h.ID');
    $this->dt->join('t_diagnosakep i', 'a.IDXDAFTAR=i.IDXDAFTAR');
     //add filter
   if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->dt->where( "(DATE_FORMAT(b.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(b.TGLREG,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'klinik' ) ) {
      $klinik = $this->request->getPost( 'klinik' );
      if (is_array($klinik)) {
        $klinik = array_filter($klinik, function($v) { return trim($v) !== ''; });
        if (!empty($klinik)) {
          $klinikInts = array_map('intval', $klinik);
          $this->dt->whereIn('a.KDPOLY', $klinikInts);
        }
      } else if (trim($klinik) !== '') {
        $this->dt->where( "a.KDPOLY='" . trim($klinik) . "'" );
      }
    }

      if ( $this->request->getPost( 'dokter' ) && trim( $this->request->getPost( 'dokter' ) ) != '' ) {
      $this->dt->where( "a.DPJP='" . trim( $this->request->getPost( 'dokter' ) ) . "'" );
    }

    if ( $this->request->getPost( 'carabayar' ) ) {
      $carabayar = $this->request->getPost( 'carabayar' );
      if (is_array($carabayar)) {
        $carabayar = array_filter($carabayar, function($v) { return trim($v) !== ''; });
        if (!empty($carabayar)) {
          $carabayarInts = array_map('intval', $carabayar);
          $this->dt->whereIn('b.IDCARABAYAR', $carabayarInts);
        }
      } else if (trim($carabayar) !== '') {
        $this->dt->where( "b.IDCARABAYAR='" . trim($carabayar) . "'" );
      }
    }

    $i = 0;
		foreach ($column_search as $item){
			if(!empty($this->request->getPost('search')['value'])){ 
				if($i===0){
					$this->dt->groupStart();
					$this->dt->like($item, $this->request->getPost('search')['value']);
				}
				else{
					$this->dt->orLike($item, $this->request->getPost('search')['value']);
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

  public function get_dt_kunjungan( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_kunjungan( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
  }

  public function count_filtered_kunjungan( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_kunjungan( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_kunjungan( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
    $this->builder->select('a.IDXPASIEN,a.IDXDAFTAR,a.KDPOLY,b.PASIENBARU,b.UMUR,
      b.IDCARABAYAR,c.TGLLAHIR,c.NAMA as namapx,c.NOMR,
      c.JENISKELAMIN,c.ALAMAT,b.TGLREG,b.JAMREG, d.NAMA as nama_klinik, x.NAMA as carabayar, 
      e.keterangan as statuskeluar,a.DIAGNOSA_MEDIS,a.DIAGNOSA_MEDIS2,f.NAMAKELURAHAN,g.NAMAKECAMATAN,h.fullname as NAMADOKTER,i.id_diagnosis,i.created_by');
    $this->builder->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->builder->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->builder->join('m_poly d', 'a.KDPOLY = d.ID' );
    $this->builder->join('m_carabayar x', 'b.IDCARABAYAR=x.ID' );
    $this->builder->join('m_statuskeluar e', 'e.status=a.TINDAK_LANJUT');
    $this->builder->join('m_kelurahan f', 'f.IDKELURAHAN=c.IDKELURAHAN');
    $this->builder->join('m_kecamatan g', 'g.IDKECAMATAN=c.IDKECAMATAN');
    $this->builder->join('v_alldokter h', 'a.DPJP=h.ID');
    $this->builder->join('t_diagnosakep i', 'a.IDXDAFTAR=i.IDXDAFTAR');
    //add filter
    if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(b.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(b.TGLREG,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'klinik' ) ) {
      $klinik = $this->request->getPost( 'klinik' );
      if (is_array($klinik)) {
        $klinik = array_filter($klinik, function($v) { return trim($v) !== ''; });
        if (!empty($klinik)) {
          $klinikInts = array_map('intval', $klinik);
          $this->builder->whereIn('a.KDPOLY', $klinikInts);
        }
      } else if (trim($klinik) !== '') {
        $this->builder->where( "a.KDPOLY='" . trim($klinik) . "'" );
      }
    }

    if ( $this->request->getPost( 'carabayar' ) ) {
      $carabayar = $this->request->getPost( 'carabayar' );
      if (is_array($carabayar)) {
        $carabayar = array_filter($carabayar, function($v) { return trim($v) !== ''; });
        if (!empty($carabayar)) {
          $carabayarInts = array_map('intval', $carabayar);
          $this->builder->whereIn('b.IDCARABAYAR', $carabayarInts);
        }
      } else if (trim($carabayar) !== '') {
        $this->builder->where( "b.IDCARABAYAR='" . trim($carabayar) . "'" );
      }
    }
  

    if ( $addwhere != '' ) {
      $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
  //e: lap kunjungan
  #endregion
  

  #region Lap_Kunjungan Ranap
  /* s: data kunjungan pasien rawat inap */
  private function _dt_query_ranap( $tbl, $column_search, $column_order, $order ) {
    $fpost = $this->request->getPost();
		
    $this->dt = $this->db->table($tbl);
    $this->dt->select("a.ID_ADMISSION,a.IDXDAFTAR,a.IDXORDER, a.IDXPASIEN, a.NORAWAT,a.NOSEP,f.KELAS_RAWAT,a.DOKTERPJ,a.IS_TITIPAN,a.KELAS_ASAL,f.KDCARABAYAR, a.TGL_MASUKRS_AWAL,
    a.PJ_1,a.ALAMATPJ_1,a.TELP_PJ1,f.TGL_MASUKRS, f.IDRUANG, f.NOTT, f.ALASAN_MASUK,f.ALASAN_KELUAR,a.ICD_MASUK_1, a.NIP, a.TGL_PINDAH,f.TGL_KELUARRS,f.STATUSID,f.KELAS_RAWAT, 
    b.NOMR,b.TITLE,b.NAMA as namapasien, b.ID, b.ALAMAT, b.IDKECAMATAN, b.IDKOTA,b.TGLLAHIR,b.JENISKELAMIN, c.NAMA as carabayar, g.KELAS as kelas_asal,e.NAMA as namakamar,
    x.UMUR,x.JENISKASUS,x.PASIENBARU,x.IDKELOMPOK_PASIEN,x.TGLREG,x.KDPOLY,x.NOKARTU,x.NAMA_PPK_RUJUK,x.PASIENBARU");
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
  #endregion
  /* e: data kunjungan pasien rawat inap */

  #region M_status_masukranap
  /* s: status masuk rawat inap */
  public function qstatusmasukranap($id) {
    if ($id==0) {
    $q = $this->db->query("select * from m_status_masukranap where STATUSID=1 order by NAMASTATUS asc"); 
  
    } else {
      
      $q = $this->db->query("select * from m_status_masukranap where ID='".$id."' limit 1"); 
    }
    return $q;
    $q->freeResult();
  }
  /* e: status masuk rawat inap */
  #endregion
  #region M_status_keluarranap
  /* s: status keluar rawat inap */
  public function qstatuskeluarranap($id) {
    if ($id==0) {
    $q = $this->db->query("select * from m_status_keluarranap where STATUSID=1 order by NAMASTATUS asc"); 
    
    } else {
        
      $q = $this->db->query("select * from m_status_keluarranap where ID='".$id."' limit 1"); 
    }
    return $q;
    $q->freeResult();
  }
  /* e: status keluar rawat inap */

  #region Lap Rekap Poli x Cara Bayar
  /* s: Rekapitulasi Jenis Pelayanan (Poli) per Cara Bayar dengan pivot dinamis */
  public function getRekapPoliCaraBayar($tgl_mulai, $tgl_akhir, $klinik = null, $penjamin = null) {
    $qcarabayar = $this->db->query("SELECT ID, NAMA FROM m_carabayar ORDER BY NAMA ASC")->getResultArray();
    $carabayar  = $qcarabayar;

    $selectCases = "";
    foreach ($carabayar as $cb) {
      $cid = (int)$cb['ID'];
      $selectCases .= "SUM(CASE WHEN td.IDCARABAYAR = " . $cid . " THEN 1 ELSE 0 END) AS cb_" . $cid . ",";
    }

    $sql = "SELECT mp.ID, mp.NAMA as nama_poli, " . rtrim($selectCases, ',') . "\n            FROM m_poly mp\n            LEFT JOIN t_pendaftaran td ON mp.ID = td.KDPOLY\n              AND DATE(td.TGLREG) BETWEEN ? AND ?";

    $binds = [$tgl_mulai, $tgl_akhir];

    // support multiple klinik values (array) or single value
    if (!empty($klinik)) {
      if (is_array($klinik)) {
        $klinikInts = array_map('intval', $klinik);
        if (count($klinikInts) > 0) {
          $sql .= " AND td.KDPOLY IN (" . implode(',', $klinikInts) . ")";
        }
      } else if (trim($klinik) !== '') {
        $sql    .= " AND td.KDPOLY = ?";
        $binds[] = $klinik;
      }
    }

    // support multiple penjamin (cara bayar) values (array) or single value
    if (!empty($penjamin)) {
      if (is_array($penjamin)) {
        $penjaminInts = array_map('intval', $penjamin);
        if (count($penjaminInts) > 0) {
          $sql .= " AND td.IDCARABAYAR IN (" . implode(',', $penjaminInts) . ")";
        }
      } else if (trim($penjamin) !== '') {
        $sql    .= " AND td.IDCARABAYAR = ?";
        $binds[] = $penjamin;
      }
    }

    $sql .= " WHERE mp.STATUSID = 1\n              GROUP BY mp.ID, mp.NAMA\n              ORDER BY mp.NAMA ASC";

    $query  = $this->db->query($sql, $binds);
    $result = $query->getResultArray();

    return [
      'carabayar' => $carabayar,
      'data'      => $result,
    ];
  }
  /* e: Rekapitulasi Jenis Pelayanan (Poli) per Cara Bayar dengan pivot dinamis */
  #endregion

  // s: Laporan Ringkas Per Cara Bayar
  public function get_laporan_ringkas_carabayar($tgl1, $tgl2, $jenispel = '')
  {
    $sql = "
      SELECT 
        CASE 
          WHEN k.NAMA LIKE '%Anak%' OR k.NAMA LIKE '%anak%' THEN 'Anak'
          WHEN k.NAMA LIKE '%Bedah%' OR k.NAMA LIKE '%bedah%' THEN 'Bedah'
          WHEN k.NAMA LIKE '%JP%' THEN 'JP'
          WHEN k.NAMA LIKE '%Mata%' OR k.NAMA LIKE '%mata%' THEN 'Mata'
          WHEN k.NAMA LIKE '%Obgyn%' OR k.NAMA LIKE '%ObGyn%' THEN 'Obgyn'
          WHEN k.NAMA LIKE '%OT%' THEN 'OT'
          WHEN k.NAMA LIKE '%Penyakit Dalam%' OR k.NAMA LIKE '%penyakit dalam%' THEN 'Penyakit Dalam'
          WHEN k.NAMA LIKE '%Syaraf%' OR k.NAMA LIKE '%syaraf%' THEN 'Syaraf'
          WHEN k.NAMA LIKE '%THT%' THEN 'THT'
          WHEN k.NAMA LIKE '%Urologi%' OR k.NAMA LIKE '%urologi%' THEN 'Urologi'
          ELSE k.NAMA
        END as jenispelayanan,
        COALESCE(SUM(CASE WHEN cb.NAMA = 'Umum' THEN 1 ELSE 0 END), 0) as umum,
        COALESCE(SUM(CASE WHEN cb.NAMA = 'BPJS' THEN 1 ELSE 0 END), 0) as bpjs,
        COALESCE(SUM(CASE WHEN cb.NAMA NOT IN ('Umum', 'BPJS') THEN 1 ELSE 0 END), 0) as lainlain,
        COALESCE(COUNT(*), 0) as jumlah
      FROM t_pendaftaran a
      LEFT JOIN m_pasien b ON a.IDXPASIEN = b.ID
      LEFT JOIN m_carabayar cb ON a.IDCARABAYAR = cb.ID
      LEFT JOIN m_poly k ON a.KDPOLY = k.ID
      WHERE DATE_FORMAT(a.TGLREG, '%Y-%m-%d') BETWEEN '$tgl1' AND '$tgl2'
        AND a.STATUS_KELUAR != 11
    ";

    if (!empty($jenispel)) {
      $sql .= " AND (
        ('" . $jenispel . "' = 'anak' AND k.NAMA LIKE '%Anak%')
        OR ('" . $jenispel . "' = 'bedah' AND k.NAMA LIKE '%Bedah%')
        OR ('" . $jenispel . "' = 'jp' AND k.NAMA LIKE '%JP%')
        OR ('" . $jenispel . "' = 'mata' AND k.NAMA LIKE '%Mata%')
        OR ('" . $jenispel . "' = 'obgyn' AND k.NAMA LIKE '%Obgyn%')
        OR ('" . $jenispel . "' = 'ot' AND k.NAMA LIKE '%OT%')
        OR ('" . $jenispel . "' = 'penyakit_dalam' AND k.NAMA LIKE '%Penyakit Dalam%')
        OR ('" . $jenispel . "' = 'syaraf' AND k.NAMA LIKE '%Syaraf%')
        OR ('" . $jenispel . "' = 'tht' AND k.NAMA LIKE '%THT%')
        OR ('" . $jenispel . "' = 'urologi' AND k.NAMA LIKE '%Urologi%')
      )";
    }

    $sql .= " GROUP BY jenispelayanan
      ORDER BY FIELD(jenispelayanan, 'Anak', 'Bedah', 'JP', 'Mata', 'Obgyn', 'OT', 'Penyakit Dalam', 'Syaraf', 'THT', 'Urologi')
    ";

    $query = $this->db->query($sql);
    return $query->getResultArray();
  }
  // e: Laporan Ringkas Per Cara Bayar
}