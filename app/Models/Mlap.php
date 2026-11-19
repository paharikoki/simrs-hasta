<?php
/* model for web app by irfani@gmail.com */

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class Mlap extends Model
{

	public function __construct()
	{
		$this->db = db_connect();
		$this->dblogs = db_connect('dblogs');
		$this->request = \Config\Services::request();
		$this->dbantiran = db_connect('dbantrian');
	}

  /* s: lap mpp */
  private function _dt_query_mpp( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('a.*,b.NOMR,b.NAMA as namapx,b.JENISKELAMIN,b.TGLLAHIR as tgl_lahir,c.IDRUANG,c.NOTT,d.NAMA as nama_ruang');
    $this->dt->join('m_pasien b', 'a.IDXPASIEN=b.ID' );
    $this->dt->join('t_admission c', 'a.ID_ADMISSION=c.ID_ADMISSION' );
    $this->dt->join('m_ruang d', 'c.IDRUANG=d.ID' );

    //add filter
    if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->dt->where( "(DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
      $this->dt->where( "b.NOMR LIKE '%" . trim( $this->request->getPost( 'norm' ) ) . "%'" );
    }
    if ( $this->request->getPost( 'namapx' ) && trim( $this->request->getPost( 'namapx' ) ) != '' ) {
      $this->dt->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $this->request->getPost( 'namapx' ) ) ) . "%'" );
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

  public function get_dt_mpp( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_mpp( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
  }

  public function count_filtered_mpp( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_mpp( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_mpp( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
    $this->builder->select('a.*,b.NOMR,b.NAMA as namapx,b.JENISKELAMIN,b.TGLLAHIR as tgl_lahir,c.IDRUANG,c.NOTT,d.NAMA as nama_ruang');
    $this->builder->join('m_pasien b', 'a.IDXPASIEN=b.ID' );
    $this->builder->join('t_admission c', 'a.ID_ADMISSION=c.ID_ADMISSION' );
    $this->builder->join('m_ruang d', 'c.IDRUANG=d.ID' );
    //add filter
    if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
      $this->builder->where( "b.NOMR LIKE '%" . trim( $this->request->getPost( 'norm' ) ) . "%'" );
    }
    if ( $this->request->getPost( 'namapx' ) && trim( $this->request->getPost( 'namapx' ) ) != '' ) {
      $this->builder->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $this->request->getPost( 'namapx' ) ) ) . "%'" );
    }

 

    if ( $addwhere != '' ) {
       $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
  //lap mpp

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
            i.NAMAPROVINSI');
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
  
 

    if ( $addwhere != '' ) {
       $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
  //e: lap pengunjung

  /* s: lap kunjungan */
  private function _dt_query_kunjungan( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('a.IDXPASIEN,a.IDXDAFTAR,a.KDPOLY,b.PASIENBARU,b.UMUR,
      b.IDCARABAYAR,c.TGLLAHIR,c.NAMA as namapx,c.NOMR,
      c.JENISKELAMIN,c.ALAMAT,b.TGLREG,b.JAMREG, d.NAMA as nama_klinik, x.NAMA as carabayar, 
      e.keterangan as statuskeluar,a.DIAGNOSA_MEDIS,a.DIAGNOSA_MEDIS2,f.NAMAKELURAHAN,g.NAMAKECAMATAN,h.fullname as NAMADOKTER,i.id_diagnosis,i.created_by');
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

    if ( $this->request->getPost( 'klinik' ) && trim( $this->request->getPost( 'klinik' ) ) != '' ) {
      $this->dt->where( "a.KDPOLY='" . trim( $this->request->getPost( 'klinik' ) ) . "'" );
    }

      if ( $this->request->getPost( 'dokter' ) && trim( $this->request->getPost( 'dokter' ) ) != '' ) {
      $this->dt->where( "a.DPJP='" . trim( $this->request->getPost( 'dokter' ) ) . "'" );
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

    if ( $this->request->getPost( 'klinik' ) && trim( $this->request->getPost( 'klinik' ) ) != '' ) {
      $this->builder->where( "a.KDPOLY='" . trim( $this->request->getPost( 'klinik' ) ) . "'" );
    }
  

    if ( $addwhere != '' ) {
      $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
  //e: lap kunjungan

    /* s: lap diagnosa dan tindakan */
  private function _dt_query_diagnosatindakan( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('a.*,b.PASIENBARU,b.UMUR,
      b.IDCARABAYAR,c.TGLLAHIR,c.NAMA as namapx,c.NOMR,
      c.JENISKELAMIN,c.ALAMAT,b.TGLREG,b.JAMREG, d.NAMA as nama_klinik, x.NAMA as carabayar, 
      e.keterangan as statuskeluar,h.fullname as NAMADOKTER');
    $this->dt->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->dt->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->dt->join('m_poly d', 'a.KDPOLY = d.ID' );
    $this->dt->join('m_carabayar x', 'b.IDCARABAYAR=x.ID' );
    $this->dt->join('m_statuskeluar e', 'e.status=a.TINDAK_LANJUT');
    $this->dt->join('v_alldokter h', 'a.DPJP=h.ID');
  
     //add filter
   if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->dt->where( "(DATE_FORMAT(b.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(b.TGLREG,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'klinik' ) && trim( $this->request->getPost( 'klinik' ) ) != '' ) {
      $this->dt->where( "a.KDPOLY='" . trim( $this->request->getPost( 'klinik' ) ) . "'" );
    }

    if ( $this->request->getPost( 'dokter' ) && trim( $this->request->getPost( 'dokter' ) ) != '' ) {
      $this->dt->where( "a.DPJP='" . trim( $this->request->getPost( 'dokter' ) ) . "'" );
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

  public function get_dt_diagnosatindakan( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_diagnosatindakan( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
  }

  public function count_filtered_diagnosatindakan( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_diagnosatindakan( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_diagnosatindakan( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
    $this->builder->select('a.*,b.PASIENBARU,b.UMUR,
      b.IDCARABAYAR,c.TGLLAHIR,c.NAMA as namapx,c.NOMR,
      c.JENISKELAMIN,c.ALAMAT,b.TGLREG,b.JAMREG, d.NAMA as nama_klinik, x.NAMA as carabayar, 
      e.keterangan as statuskeluar,h.fullname as NAMADOKTER');
    $this->builder->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->builder->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->builder->join('m_poly d', 'a.KDPOLY = d.ID' );
    $this->builder->join('m_carabayar x', 'b.IDCARABAYAR=x.ID' );
    $this->builder->join('m_statuskeluar e', 'e.status=a.TINDAK_LANJUT');
    $this->builder->join('v_alldokter h', 'a.DPJP=h.ID');

    //add filter
    if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(b.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(b.TGLREG,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'klinik' ) && trim( $this->request->getPost( 'klinik' ) ) != '' ) {
      $this->builder->where( "a.KDPOLY='" . trim( $this->request->getPost( 'klinik' ) ) . "'" );
    }
  

    if ( $addwhere != '' ) {
      $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
    /* s: lap diagnosa dan tindakan */

  
  //s: lap kunjungan rajal
	public function lap_kunjungan_rajal($addwhere) {
		$q = $this->db->query("select t_diagnosadanterapi.IDXPASIEN,t_diagnosadanterapi.IDXDAFTAR,t_pendaftaran.IDXPASIEN,t_pendaftaran.PASIENBARU,
t_pendaftaran.IDCARABAYAR,m_pasien.TGLLAHIR,m_pasien.NAMA,
m_pasien.JENISKELAMIN,m_pasien.ALAMAT,m_pasien.IDKOTA,t_pendaftaran.KDPOLY,t_pendaftaran.TGLREG,t_pendaftaran.JAMREG,t_pendaftaran.MASUKPOLY,t_pendaftaran.KELUARPOLY, m_poly.nama as nama_poly, 
m_carabayar.NAMA as carabayar,m_statuskeluar.keterangan as statuskeluar,t_diagnosadanterapi.ICD_10DOK,
v_alldokter.fullname as NAMADOKTER,
t_diagnosakep.id_diagnosis,askep_diagnosis.KODE,askep_diagnosis.NAMA_DIAGNOSIS,
employees.FIRSTNAME,employees.LASTNAME
        from t_diagnosadanterapi
        left join t_pendaftaran ON t_pendaftaran.IDXDAFTAR=t_diagnosadanterapi.IDXDAFTAR
        left join m_pasien ON t_pendaftaran.IDXPASIEN = m_pasien.id 
        left join m_poly ON m_poly.ID = t_pendaftaran.KDPOLY 
        left join m_carabayar ON m_carabayar.ID = t_pendaftaran.IDCARABAYAR
        left join m_statuskeluar ON  m_statuskeluar.status = t_pendaftaran.STATUS_KELUAR
		    left join t_diagnosakep ON t_diagnosakep.IDXDAFTAR=t_diagnosadanterapi.IDXDAFTAR
        left join askep_diagnosis on askep_diagnosis.KODE=t_diagnosakep.id_diagnosis
        /* left join icd ON icd.icd_code = t_diagnosadanterapi.ICD_10DOK*/
		    left join v_alldokter on v_alldokter.ID=t_pendaftaran.KDDOKTER
        left join employees ON employees.ID=t_diagnosadanterapi.CREATED_BY
      ".$addwhere."  order by t_diagnosadanterapi.IDXTERAPI DESC");
        return $q;
        $q->free_result();
	}

  	public function lap_kunjungan_diagnosa($addwhere) {
		$q = $this->db->query("select t_diagnosadanterapi.IDXPASIEN,t_diagnosadanterapi.IDXDAFTAR,t_pendaftaran.PASIENBARU,
t_pendaftaran.IDCARABAYAR,m_pasien.TGLLAHIR,m_pasien.NAMA,
m_pasien.JENISKELAMIN,t_pendaftaran.KDPOLY,t_pendaftaran.TGLREG,t_pendaftaran.JAMREG, m_poly.NAMA as nama_poly, 
m_statuskeluar.keterangan as statuskeluar,t_diagnosadanterapi.ICD_10DOK,t_diagnosadanterapi.ICD_10DOK2,t_diagnosadanterapi.ICD_10DOK3,t_diagnosadanterapi.ICD_10DOK4,
t_diagnosadanterapi.ICD_10DOK5,t_diagnosadanterapi.ICD_10DOK6,t_diagnosadanterapi.ICD_10DOK7,t_diagnosadanterapi.ICD_9DOK,t_diagnosadanterapi.ICD_9DOK2,
t_diagnosadanterapi.ICD_9DOK3,t_diagnosadanterapi.ICD_9DOK4,t_diagnosadanterapi.ICD_9DOK5,v_alldokter.fullname as NAMADOKTER

        from t_diagnosadanterapi
        left join t_pendaftaran ON t_pendaftaran.IDXDAFTAR=t_diagnosadanterapi.IDXDAFTAR
        left join m_pasien ON t_diagnosadanterapi.IDXPASIEN = m_pasien.ID
        left join m_poly ON m_poly.ID = t_pendaftaran.KDPOLY 
        left join m_statuskeluar ON  m_statuskeluar.status = t_pendaftaran.STATUS_KELUAR
		left join v_alldokter on v_alldokter.ID=t_pendaftaran.KDDOKTER
      ".$addwhere."  order by t_diagnosadanterapi.IDXTERAPI DESC");
        return $q;
        $q->free_result();
	}
    //e: lap kunjungan rajal

      /* s: lap kunjungan */
  private function _dt_query_rujukan( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('a.*,b.NAMA as namapx,b.JENISKELAMIN,b.ALAMAT,c.NAMA as namaklinik,d.NAMA as carabayar,e.NAMAKECAMATAN as namakecamatan');
    $this->dt->join('m_pasien b', 'a.IDXPASIEN = b.ID' );
    $this->dt->join('m_poly c', 'a.KDPOLY = c.ID' );
    $this->dt->join('m_carabayar d', 'a.IDCARABAYAR=d.ID' );
    $this->dt->join('m_kecamatan e', 'b.IDKECAMATAN=e.IDKECAMATAN');


     //add filter
   if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->dt->where( "(DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TGLREG,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'klinik' ) && trim( $this->request->getPost( 'klinik' ) ) != '' ) {
      $this->dt->where( "a.KDPOLY='" . trim( $this->request->getPost( 'klinik' ) ) . "'" );
    }

      if ( $this->request->getPost( 'jenis' ) && trim( $this->request->getPost( 'jenis' ) ) != '' ) {
      $this->dt->where( "a.KDRUJUK='" . trim( $this->request->getPost( 'jenis' ) ) . "'" );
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

  public function get_dt_rujukan( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_rujukan( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
  }

  public function count_filtered_rujukan( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_rujukan( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_rujukan( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
   $this->builder->select('a.*,b.NAMA as namapx,b.JENISKELAMIN,b.ALAMAT,c.NAMA as namaklinik,d.NAMA as carabayar,e.NAMAKECAMATAN as namakecamatan');
    $this->builder->join('m_pasien b', 'a.IDXPASIEN = b.ID' );
    $this->builder->join('m_poly c', 'a.KDPOLY = c.ID' );
    $this->builder->join('m_carabayar d', 'a.IDCARABAYAR=d.ID' );
    $this->builder->join('m_kecamatan e', 'b.IDKECAMATAN=e.IDKECAMATAN');


     //add filter
   if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TGLREG,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'klinik' ) && trim( $this->request->getPost( 'klinik' ) ) != '' ) {
      $this->builder->where( "a.KDPOLY='" . trim( $this->request->getPost( 'klinik' ) ) . "'" );
    }

      if ( $this->request->getPost( 'jenis' ) && trim( $this->request->getPost( 'jenis' ) ) != '' ) {
      $this->builder->where( "a.KDRUJUK='" . trim( $this->request->getPost( 'jenis' ) ) . "'" );
    }


    if ( $addwhere != '' ) {
      $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
  //e: lap kunjungan

  /* s: lap surat sehat */
  private function _dt_query_surat_sehat( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('a.*,c.NAMA as namapx,c.TGLLAHIR,c.NOMR,c.JENISKELAMIN,d.fullname as namadokter,COALESCE(e.NAMA, f.NAMA) as nama_ruang');
    $this->dt->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->dt->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->dt->join('v_alldokter d', 'a.KDDOKTER=d.ID');
    $this->dt->join('m_ruang e', 'a.IDRUANG = e.ID AND a.JENIS_RAWAT = 4', 'left');
    $this->dt->join('m_poly f', 'a.IDRUANG = f.ID AND a.JENIS_RAWAT != 4', 'left');
  
     //add filter
   if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->dt->where( "(DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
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

  public function get_dt_surat_sehat( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_surat_sehat( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
  }

  public function count_filtered_surat_sehat( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_surat_sehat( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_surat_sehat( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
    $this->dt->select('a.*,c.NAMA as namapx,c.TGLLAHIR,c.NOMR,c.JENISKELAMIN,d.fullname as namadokter,COALESCE(e.NAMA, f.NAMA) as nama_ruang');
    $this->dt->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->dt->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->dt->join('v_alldokter d', 'a.KDDOKTER=d.ID');
    $this->dt->join('m_ruang e', 'a.IDRUANG = e.ID AND a.JENIS_RAWAT = 4', 'left');
    $this->dt->join('m_poly f', 'a.IDRUANG = f.ID AND a.JENIS_RAWAT != 4', 'left');

    //add filter
    if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

   
    if ( $addwhere != '' ) {
      $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
  /* s: lap surat sehat */

  /* s: lap surat sakit */
  private function _dt_query_surat_sakit( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('a.*,c.NAMA as namapx,c.TGLLAHIR,c.NOMR,c.JENISKELAMIN,d.fullname as namadokter,COALESCE(e.NAMA, f.NAMA) as nama_ruang');
    $this->dt->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->dt->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->dt->join('v_alldokter d', 'a.KDDOKTER=d.ID');
    $this->dt->join('m_ruang e', 'a.IDRUANG = e.ID AND a.JENIS_RAWAT = 4', 'left');
    $this->dt->join('m_poly f', 'a.IDRUANG = f.ID AND a.JENIS_RAWAT != 4', 'left');
  
     //add filter
   if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->dt->where( "(DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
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

  public function get_dt_surat_sakit( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_surat_sakit( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
  }

  public function count_filtered_surat_sakit( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_surat_sakit( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_surat_sakit( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
    $this->dt->select('a.*,c.NAMA as namapx,c.TGLLAHIR,c.NOMR,c.JENISKELAMIN,d.fullname as namadokter,COALESCE(e.NAMA, f.NAMA) as nama_ruang');
    $this->dt->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->dt->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->dt->join('v_alldokter d', 'a.KDDOKTER=d.ID');
    $this->dt->join('m_ruang e', 'a.IDRUANG = e.ID AND a.JENIS_RAWAT = 4', 'left');
    $this->dt->join('m_poly f', 'a.IDRUANG = f.ID AND a.JENIS_RAWAT != 4', 'left');

    //add filter
    if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

   
    if ( $addwhere != '' ) {
      $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
  /* s: lap surat sakit */

  /* s: lap surat kelahiran */
  private function _dt_query_surat_kelahiran( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('a.*,c.NAMA as namapx,c.TGLLAHIR,c.NOMR,c.JENISKELAMIN,d.fullname as namadokter,COALESCE(e.NAMA, f.NAMA) as nama_ruang');
    $this->dt->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->dt->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->dt->join('v_alldokter d', 'a.KDDOKTER=d.ID');
    $this->dt->join('m_ruang e', 'a.IDRUANG = e.ID AND a.JENIS_RAWAT = 4', 'left');
    $this->dt->join('m_poly f', 'a.IDRUANG = f.ID AND a.JENIS_RAWAT != 4', 'left');
  
     //add filter
   if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->dt->where( "(DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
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

  public function get_dt_surat_kelahiran( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_surat_kelahiran( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
  }

  public function count_filtered_surat_kelahiran( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_surat_kelahiran( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_surat_kelahiran( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
    $this->dt->select('a.*,c.NAMA as namapx,c.TGLLAHIR,c.NOMR,c.JENISKELAMIN,d.fullname as namadokter,COALESCE(e.NAMA, f.NAMA) as nama_ruang');
    $this->dt->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->dt->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->dt->join('v_alldokter d', 'a.KDDOKTER=d.ID');
    $this->dt->join('m_ruang e', 'a.IDRUANG = e.ID AND a.JENIS_RAWAT = 4', 'left');
    $this->dt->join('m_poly f', 'a.IDRUANG = f.ID AND a.JENIS_RAWAT != 4', 'left');

    //add filter
    if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

   
    if ( $addwhere != '' ) {
      $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
  /* s: lap surat kelahiran */

  /* s: lap surat kematian */
  private function _dt_query_surat_kematian( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('a.*,c.NAMA as namapx,c.TGLLAHIR,c.NOMR,c.JENISKELAMIN,d.fullname as namadokter,COALESCE(e.NAMA, f.NAMA) as nama_ruang');
    $this->dt->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->dt->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->dt->join('v_alldokter d', 'a.KDDOKTER=d.ID');
    $this->dt->join('m_ruang e', 'a.IDRUANG = e.ID AND a.JENIS_LAYANAN = 4', 'left');
    $this->dt->join('m_poly f', 'a.IDRUANG = f.ID AND a.JENIS_LAYANAN != 4', 'left');
  
     //add filter
   if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->dt->where( "(DATE_FORMAT(a.TGL_MENINGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TGL_MENINGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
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

  public function get_dt_surat_kematian( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_surat_kematian( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
  }

  public function count_filtered_surat_kematian( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_surat_kematian( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_surat_kematian( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
    $this->dt->select('a.*,c.NAMA as namapx,c.TGLLAHIR,c.NOMR,c.JENISKELAMIN,d.fullname as namadokter,COALESCE(e.NAMA, f.NAMA) as nama_ruang');
    $this->dt->join('t_pendaftaran b', 'a.IDXDAFTAR = b.IDXDAFTAR' );
    $this->dt->join('m_pasien c', 'a.IDXPASIEN = c.ID' );
    $this->dt->join('v_alldokter d', 'a.KDDOKTER=d.ID');
    $this->dt->join('m_ruang e', 'a.IDRUANG = e.ID AND a.JENIS_LAYANAN = 4', 'left');
    $this->dt->join('m_poly f', 'a.IDRUANG = f.ID AND a.JENIS_LAYANAN != 4', 'left');

    //add filter
    if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(a.TGL_MENINGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(a.TGL_MENINGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

   
    if ( $addwhere != '' ) {
      $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
  /* s: lap surat kelahiran */

} 
 