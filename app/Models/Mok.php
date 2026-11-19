<?php
/* model for web app by irfani@gmail.com */

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class Mok extends Model
{

	public function __construct()
	{
		$this->db = db_connect();
		$this->dblogs = db_connect('dblogs');
		$this->request = \Config\Services::request();
		$this->dbantiran = db_connect('dbantrian');
	}

  public function qkamar_ok() {
    $q = $this->db->query("select * from m_ruang_tempat_tidur where IDXRUANG='10' and STATUSID=1 order by NOTT asc");
    return $q;
    $q->freeResult();
  }

  /* s: data order ok rajal*/
  private function _dt_query_orderok_rajal( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('a.*,d.PASIENBARU,d.IDCARABAYAR,b.NOMR,b.NAMA as nama_lengkap,b.ALAMAT,b.JENISKELAMIN,b.TGLLAHIR as tgl_lahir,c.NAMA as nama_poly,e.NAMA as carabayar');
    $this->dt->join( 't_pendaftaran d', 'a.IDXDAFTAR=d.IDXDAFTAR' );
    $this->dt->join( 'm_pasien b', 'a.IDXPASIEN=b.ID' );
    $this->dt->join( 'm_poly c', 'a.IDRUANG=c.ID' );
    $this->dt->join( 'm_carabayar e', 'd.IDCARABAYAR=e.ID' );

    //add filter
    if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
       $this->dt->where( "(DATE_FORMAT(a.CREATED_DATE,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "') AND (DATE_FORMAT(a.CREATED_DATE,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
      $this->dt->where( "b.NOMR LIKE '%" . trim( $this->request->getPost( 'norm' ) ) . "%'" );
    }
    if ( $this->request->getPost( 'namapx' ) && trim( $this->request->getPost( 'namapx' ) ) != '' ) {
      $this->dt->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $this->request->getPost( 'namapx' ) ) ) . "%'" );
    }

    if ( $this->request->getPost( 'jnspenjamin' ) && $this->request->getPost( 'jnspenjamin' ) != '' ) {
      $this->dt->where( "d.IDCARABAYAR='" . trim( $this->request->getPost( 'jnspenjamin' )  ) . "'" );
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

  public function get_dt_orderok_rajal( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_orderok_rajal( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
  }

  public function count_filtered_orderok_rajal( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_orderok( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_orderok_rajal( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
    $this->builder->select( 'a.*,d.PASIENBARU,d.IDCARABAYAR,b.NOMR,b.NAMA as nama_lengkap,b.ALAMAT,b.JENISKELAMIN,b.TGLLAHIR as tgl_lahir,c.NAMA as nama_poly,e.NAMA as carabayar');
    $this->builder->join( 't_pendaftaran d', 'a.IDXDAFTAR=d.IDXDAFTAR' );
    $this->builder->join( 'm_pasien b', 'a.IDXPASIEN=b.ID' );
    $this->builder->join( 'm_poly c', 'a.IDRUANG=c.ID' );
    $this->builder->join( 'm_carabayar e', 'e.ID=d.IDCARABAYAR' );
    //add filter
    if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(a.CREATED_DATE,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "') AND (DATE_FORMAT(a.CREATED_DATE,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "')" );
   }


   if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
     $this->builder->where( "b.NOMR LIKE '%" . trim( $this->request->getPost( 'norm' ) ) . "%'" );
   }
   if ( $this->request->getPost( 'namapx' ) && trim( $this->request->getPost( 'namapx' ) ) != '' ) {
     $this->builder->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $this->request->getPost( 'namapx' ) ) ) . "%'" );
   }

   if ( $this->request->getPost( 'jnspenjamin' ) && $this->request->getPost( 'jnspenjamin' ) != '' ) {
     $this->builder->where( "d.IDCARABAYAR='" . trim( $this->request->getPost( 'jnspenjamin' )  ) . "'" );
   }

    if ( $addwhere != '' ) {
       $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }

  //s: list rencana ops rajal
  private function _dt_query_ok_rajal( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select( 'a.*,b.ID,b.NOMR,b.NAMA as nama_lengkap,b.ALAMAT,b.JENISKELAMIN,b.TGLLAHIR,c.NAMA as nama_poly,e.NAMA as carabayar');
    $this->dt->join( 't_pendaftaran d', 'a.IDXDAFTAR=d.IDXDAFTAR' );
    $this->dt->join( 'm_pasien b', 'a.IDXPASIEN=b.ID' );
    $this->dt->join( 'm_poly c', 'a.IDRUANG=c.ID' );
    $this->dt->join( 'm_carabayar e', 'd.IDCARABAYAR=e.ID' );

    //add filter
    if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
    $this->dt->where( "(a.TANGGAL_OP>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "') AND (a.TANGGAL_OP <= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
    $this->dt->where( "b.NOMR LIKE '%" . trim( $this->request->getPost( 'norm' ) ) . "%'" );
    }
    if ( $this->request->getPost( 'namapx' ) && trim( $this->request->getPost( 'namapx' ) ) != '' ) {
    $this->dt->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $this->request->getPost( 'namapx' ) ) ) . "%'" );
    }

    if ( $this->request->getPost( 'jnspenjamin' ) && $this->request->getPost( 'jnspenjamin' ) != '' ) {
    $this->dt->where( "d.IDCARABAYAR='" . trim( $this->request->getPost( 'jnspenjamin' )  ) . "'" );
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

  public function get_dt_ok_rajal( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_ok_rajal( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
    $this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
      $this->dt->where($addwhere);
    } 
    $query = $this->dt->get();
    return $query->getResult();
  }

  public function count_filtered_ok_rajal( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_ok_rajal( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();
  }

 public function count_all_ok_rajal( $tbl, $addwhere ) {
  $this->builder = $this->db->table($tbl);
  $this->builder->select( 'a.*,b.ID,b.NOMR,b.NAMA,b.ALAMAT,b.JENISKELAMIN,b.TGLLAHIR,c.NAMA as nama_poly,e.NAMA as carabayar');
  $this->builder->join( 't_pendaftaran d', 'a.IDXDAFTAR=d.IDXDAFTAR' );
  $this->builder->join( 'm_pasien b', 'a.IDXPASIEN=b.ID' );
  $this->builder->join( 'm_poly c', 'a.IDRUANG=c.ID' );
  $this->builder->join( 'm_carabayar e', 'd.IDCARABAYAR=e.ID' );

  //add filter
  if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
    $this->builder->where( "(a.TANGGAL_OP>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "') AND (a.TANGGAL_OP <= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "')" );
  }

  if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
    $this->builder->where( "b.NOMR LIKE '%" . trim( $this->request->getPost( 'norm' ) ) . "%'" );
  }
  if ( $this->request->getPost( 'namapx' ) && trim( $this->request->getPost( 'namapx' ) ) != '' ) {
    $this->builder->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $this->request->getPost( 'namapx' ) ) ) . "%'" );
  }

  if ( $this->request->getPost( 'jnspenjamin' ) && $this->request->getPost( 'jnspenjamin' ) != '' ) {
    $this->builder->where( "d.IDCARABAYAR='" . trim( $this->request->getPost( 'jnspenjamin' )  ) . "'" );
  }

  if ( $addwhere != '' ) {
    $this->builder->where( $addwhere );
  }
  return $this->builder->countAllResults();
 }
   //s: list rencana ops rajal

  /* s: data pasien order ok ranap */
  private function _dt_query_orderok( $tbl, $column_search, $column_order, $order ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select('a.*,d.ID_ADMISSION,d.KDCARABAYAR,b.NOMR,b.NAMA as nama_lengkap,b.ALAMAT,b.JENISKELAMIN,b.TGLLAHIR as tgl_lahir,c.NAMA as nama_ruang,e.NAMA as carabayar');
    $this->dt->join( 't_admission d', 'a.IDXDAFTAR=d.IDXDAFTAR','left' );
    $this->dt->join( 'm_pasien b', 'a.IDXPASIEN=b.ID','left' );
    $this->dt->join( 'm_ruang c', 'a.IDRUANG=c.ID','left' );
    $this->dt->join( 'm_carabayar e', 'd.KDCARABAYAR=e.ID','left' );

    //add filter
    if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
      $this->dt->where( "(DATE_FORMAT(a.CREATED_DATE,'%Y-%m-%d')>= '".date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 )."') AND (DATE_FORMAT(a.CREATED_DATE,'%Y-%m-%d') <= '".date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 )."')" );
   }

   if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
     $this->dt->where( "b.NOMR LIKE '%" . trim( $this->request->getPost( 'norm' ) ) . "%'" );
   }
   if ( $this->request->getPost( 'namapx' ) && trim( $this->request->getPost( 'namapx' ) ) != '' ) {
     $this->dt->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $this->request->getPost( 'namapx' ) ) ) . "%'" );
   }

   if ( $this->request->getPost( 'jnspenjamin' ) && $this->request->getPost( 'jnspenjamin' ) != '' ) {
     $this->dt->where( "d.KDCARABAYAR='" . trim( $this->request->getPost( 'jnspenjamin' )  ) . "'" );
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

  public function get_dt_orderok( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_orderok( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
    if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
    }

  public function count_filtered_orderok( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_orderok( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
        $this->dt->where($addwhere);
    }
    return $this->dt->countAllResults();

  }

  public function count_all_orderok( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
    $this->builder->select('a.*,d.ID_ADMISSION,d.KDCARABAYAR,b.NOMR,b.NAMA as nama_lengkap,b.ALAMAT,b.JENISKELAMIN,b.TGLLAHIR as tgl_lahir,c.NAMA as nama_ruang,e.NAMA as carabayar');
    $this->builder->join( 't_admission d', 'a.IDXDAFTAR=d.IDXDAFTAR','left' );
    $this->builder->join( 'm_pasien b', 'a.IDXPASIEN=b.ID','left' );
    $this->builder->join( 'm_ruang c', 'a.IDRUANG=c.ID','left' );
    $this->builder->join( 'm_carabayar e', 'd.KDCARABAYAR=e.ID','left' );

    //add filter
    if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(a.CREATED_DATE,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "') AND (DATE_FORMAT(a.CREATED_DATE,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
      $this->builder->where( "b.NOMR LIKE '%" . trim( $this->request->getPost( 'norm' ) ) . "%'" );
    }
    if ( $this->request->getPost( 'namapx' ) && trim( $this->request->getPost( 'namapx' ) ) != '' ) {
      $this->builder->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $this->request->getPost( 'namapx' ) ) ) . "%'" );
    }

    if ( $this->request->getPost( 'jnspenjamin' ) && $this->request->getPost( 'jnspenjamin' ) != '' ) {
      $this->builder->where( "d.KDCARABAYAR='" . trim( $this->request->getPost( 'jnspenjamin' )  ) . "'" );
    }

    if ( $addwhere != '' ) {
      $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }

  /* s: data pasien order ok ranap*/

 /* s: data pasien ok ranap */
 private function _dt_query_ok( $tbl, $column_search, $column_order, $order ) {
  $this->dt = $this->db->table($tbl);
  $this->dt->select( 'a.*,d.ID_ADMISSION,d.KDCARABAYAR,b.ID,b.NOMR,b.NAMA as nama_lengkap,b.ALAMAT,b.JENISKELAMIN,b.TGLLAHIR,c.NAMA as nama_ruang,e.NAMA as carabayar');
  $this->dt->join( 't_admission d', 'a.IDXDAFTAR=d.IDXDAFTAR','left' );
  $this->dt->join( 'm_pasien b', 'a.IDXPASIEN=b.ID','left' );
  $this->dt->join( 'm_ruang c', 'a.IDRUANG=c.ID','left' );
  $this->dt->join( 'm_carabayar e', 'd.KDCARABAYAR=e.ID','left' );

  //add filter
  if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
    $this->dt->where( "(DATE_FORMAT(a.TANGGAL_OP,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "') AND (a.TANGGAL_OP <= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "')" );
  }

  if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
  $this->dt->where( "b.NOMR LIKE '%" . trim( $this->request->getPost( 'norm' ) ) . "%'" );
  }
  if ( $this->request->getPost( 'namapx' ) && trim( $this->request->getPost( 'namapx' ) ) != '' ) {
  $this->dt->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $this->request->getPost( 'namapx' ) ) ) . "%'" );
  }

  if ( $this->request->getPost( 'jnspenjamin' ) && $this->request->getPost( 'jnspenjamin' ) != '' ) {
  $this->dt->where( "d.KDCARABAYAR='" . trim( $this->request->getPost( 'jnspenjamin' )  ) . "'" );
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

  public function get_dt_ok( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
    $this->_dt_query_ok( $tbl, $column_search, $column_order, $order );
    if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
    if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
    }

  public function count_filtered_ok( $tbl, $column_search, $column_order, $order, $addwhere ) {
    $this->_dt_query_ok( $tbl, $column_search, $column_order, $order );
    if ($addwhere!='') {
      $this->dt->where($addwhere);
    }
  return $this->dt->countAllResults();
  }

 public function count_all_ok( $tbl, $addwhere ) {
    $this->builder = $this->db->table($tbl);
    $this->builder->select( 'a.*,d.ID_ADMISSION,d.KDCARABAYAR,b.ID,b.NOMR,b.NAMA as nama_lengkap,b.ALAMAT,b.JENISKELAMIN,b.TGLLAHIR,c.NAMA as nama_ruang,e.NAMA as carabayar');
    $this->builder->join( 't_admission d', 'a.IDXDAFTAR=d.IDXDAFTAR','left' );
    $this->builder->join( 'm_pasien b', 'a.IDXPASIEN=b.ID','left' );
    $this->builder->join( 'm_ruang c', 'a.IDRUANG=c.ID','left' );
    $this->builder->join( 'm_carabayar e', 'd.KDCARABAYAR=e.ID','left' );

    //add filter
    if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(a.TANGGAL_OP,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "') AND (a.TANGGAL_OP <= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "')" );
    }

    if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
      $this->builder->where( "b.NOMR LIKE '%" . trim( $this->request->getPost( 'norm' ) ) . "%'" );
    }
    if ( $this->request->getPost( 'namapx' ) && trim( $this->request->getPost( 'namapx' ) ) != '' ) {
      $this->builder->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $this->request->getPost( 'namapx' ) ) ) . "%'" );
    }

    if ( $this->request->getPost( 'jnspenjamin' ) && $this->request->getPost( 'jnspenjamin' ) != '' ) {
      $this->builder->where( "d.KDCARABAYAR='" . trim( $this->request->getPost( 'jnspenjamin' )  ) . "'" );
    }

    if ( $addwhere != '' ) {
      $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
 }

  /* s: data pasien ok ranap */

  /* get order ok */
  public function get_order_ok($id) {
    $q = $this->db->query("select a.*,b.NAMA,b.NOMR from t_order_operasi a 
    left join m_pasien b on a.IDXPASIEN=b.ID
    where a.ID='".$id."' limit 1");

    return $q;
    $q->freeResult();
      
  }

  public function get_no_antrian_ok($tgl) {
    $q = $this->db->query("select * from t_no_antrian where TANGGAL = '".$tgl."' and CHANNEL='OK' limit 1");
    return $q;
    $q->freeResult();
  }

  public function ins_no_antrian_ok($tgl,$no_antrian) {
    $data = array(
      'NO_ANTRIAN'=>$no_antrian,
      'TANGGAL' => $tgl, 
      'CREATED_DATE'=>datenow(),
      'CHANNEL'=>'OK'
    );
    $this->db->table('t_no_antrian')->insert($data);
  }


  public function upd_no_antrian_ok($tgl,$no_antrian) {
    $data = array(
      'NO_ANTRIAN'=>$no_antrian,
      'TANGGAL' => $tgl, 
      'CREATED_DATE'=>datenow(),
      'CHANNEL'=>'OK'
    );

    $this->db->table('t_no_antrian')->where('TANGGAL',$tgl)->update($data);
  }

  

    public function get_pasien_bykunjungan_ok( $id_mrs, $id_mr ) {
      $q = $this->db->query( "select a.id_mrs,a.dari,c.nama_kamar,d.kunjungan,to_char(a.jam_masuk,'DD-MM-YYYY HH24:MI') as tgl_mrs,d.pembayaran,d.pj_biaya,d.instansi,d.asuransi,d.admission,d.tindak_lanjut,d.no_peserta,d.kelas,d.umur,d.umur_thn,d.cara_masuk,d.perujuk,d.nama_perujuk,
      a.id_kamar,b.IDXPASIEN,b.NOMR,b.NAMA,b.sex,to_char(b.tgl_lahir,'DD-MM-YYYY HH24:MI') as tgl_lahir,b.alamat,b.kecamatan,b.kabupaten,b.agama,b.pendidikan,b.jenis_kartu,b.no_jeniskartu,b.no_bpjs,b.kelas_bpjs,b.ibu_kandung,b.nama_pj,b.telp_pj, 
      b.titel,e.id_unit, e.nama_unit,f.IDKAMAR_OK as idkamar_ok
      from	rkm.reg_unit a 
      left join  t_pendaftaran d on a.id_mrs=d.id_mrs
      left join m_pasien b  ON d.id_mr=b.IDXPASIEN
      left join m_kamar c ON a.id_kamar=c.id_kamar
      left join m_dept e ON c.cc=e.id_unit 
      left join t_operasi f ON f.IDXDAFTAR=b.IDXDAFTAR
        where a.id_mrs='" . $id_mrs . "' and  b.IDXPASIEN='" . $id_mr . "' 
        limit 1" );
      return $q;
      $q->freeResult();
    }

    public function qoperasi($idxdaftar,$idxpasien){
      $q = $this->db->query( "select a.*,c.nama_kamar,d.kunjungan,to_char(a.jam_masuk,'DD-MM-YYYY HH24:MI') as tgl_mrs,d.pembayaran,d.pj_biaya,d.instansi,d.asuransi,d.admission,d.tindak_lanjut,d.no_peserta,d.kelas,d.umur,d.umur_thn,d.cara_masuk,d.perujuk,d.nama_perujuk,
      a.id_kamar,b.IDXPASIEN,b.NOMR,b.NAMA,b.sex,to_char(b.tgl_lahir,'DD-MM-YYYY HH24:MI') as tgl_lahir,b.alamat,b.kecamatan,b.kabupaten,b.jenis_kartu,b.no_jeniskartu,b.no_bpjs,b.kelas_bpjs,b.titel
      from t_operasi a 
      left join  t_pendaftaran d on a.IDXDAFTAR=d.id_mrs
      left join m_pasien b  ON d.id_mr=b.IDXPASIEN
      left join m_kamar c ON a.IDKAMAR=c.id_kamar
      where a.IDXDAFTAR='".$idxdaftar."' and a.IDXPASIEN='".$idxpasien."' and  a.STATUSID='1' order by a.TANGGAL_OP ASC limit 1" );
      return $q;
      $q->freeResult();
    }

    public function get_operasi($id){
      $q = $this->db->query( "select a.* from t_operasi a where a.ID='".$id."' limit 1");
      return $q;
      $q->freeResult();
    }
  
      public function get_operasi_1($idxdaftar,$idxpasien){
        $q = $this->db->query( "select a.* from t_operasi a where a.IDXDAFTAR='".$idxdaftar."' and a.IDXPASIEN='".$idxpasien."' and 
        a.STATUSID IN ('1','2') limit 1");
        return $q;
        $q->freeResult();
      }
  
      public function get_operasi_join($idxdaftar,$idxpasien){
        $q = $this->db->query( "select a.* from t_operasi a where a.IDXDAFTAR='".$idxdaftar."' and a.IDXPASIEN='".$idxpasien."' and 
        a.STATUSID IN ('1','2') and a.JOIN_OPERATOR='1' order by  a.TANGGAL_OP ASC");
        return $q;
        $q->freeResult();
      }
  
      public function qlaporan_operasi($idxdaftar,$idxpasien,$koderm=''){
        $q = $this->db->query( "select a.*
        from t_laporan_operasi a 
        left join t_pendaftaran d on a.IDXDAFTAR=d.IDXDAFTAR
        left join m_pasien b  ON a.IDXPASIEN=b.ID
        left join m_ruang c ON a.IDKAMAR=c.ID
        where a.IDXDAFTAR='".$idxdaftar."' and a.IDXPASIEN='".$idxpasien."' and  a.STATUSID='1' order by a.ID ASC limit 1" );
        return $q;
        $q->freeResult();
      }
  
      public function get_laporan_operasi($idxdaftar,$idxpasien){
        $q = $this->db->query( "select a.* from t_laporan_operasi a where a.IDXDAFTAR='".$idxdaftar."' and a.IDXPASIEN='".$idxpasien."' and a.STATUSID='1'");
        return $q;
        $q->freeResult();
      }
  
      public function get_laporan_operasi_1($id) {
        $q = $this->db->query( "select a.* from t_laporan_operasi a where a.ID='".$id."' and  a.STATUSID='1' limit 1");
        return $q;
        $q->freeResult();
      }
  
  
      public function batal_laporan_ok_del($id){
        $q = $this->db->query( "update t_laporan_operasi set STATUSID='0',MOD_DATE='".datenow()."',MOD_BY='".session()->get('idp')."' where ID ='" . trim( $id ) . "' ");
        return $q;
        $q->freeResult();
      }


    //s: as medis pra sedasi
    public function qasmedis_prasedasi($idx,$idp) {
      $q = $this->db->query("select a.* from t_medis_prasedasi a 
      where a.IDXDAFTAR='".$idx."' and  a.IDXPASIEN='".$idp."' and STATUSID=1 limit 1");
      return $q;
      $q->freeResult();
       
    }
    //e: as medis pra sedasi

    //s: as medis pra induksi
    public function qasmedis_by_daftarxpasien($table, $idx, $idp)
    {
      $q = $this->db->table($table)
                    ->where(['IDXDAFTAR' => $idx, 'IDXPASIEN' => $idp])
                    ->get()->getRowArray();
      return $q;
    }
    public function save_prainduksi()
    {
      $id = $this->request->getPost('txtid');
      $data = [
        'IDXDAFTAR' => $this->request->getPost('txtidxdaftar'),
        'IDXPASIEN' => $this->request->getPost('txtidxpasien'),
        'TANGGAL' => date_saveto_db($this->request->getPost('txttgl_asesmen')),
        'DOKTER_AN' => $this->request->getPost('txttgl_asesmen'),
        'B1' => $this->request->getPost('b1'),
        'B2' => $this->request->getPost('b2'),
        'B3' => $this->request->getPost('b3'),
        'B4' => $this->request->getPost('b4'),
        'B5' => $this->request->getPost('b5'),
        'LAYAK_INDUKSI' => $this->request->getPost('layak'),
        'CATATAN_LAYAK' => $this->request->getPost('catatan_layak'),
        'STATUS' => 1,
      ];
      if($id == '') {
        $data['CREATED_AT'] = date('Y-m-d H:i:s');
				$data['CREATED_BY'] = session()->get('idp');
      } else {
        $data['MOD_AT'] = date('Y-m-d H:i:s');
				$data['MOD_BY'] = session()->get('idp');
      }
      $db = \Config\Database::connect();
      $db->transBegin();
      try {
        if($id == '') $save = $db->table('t_medis_prainduksi')->insert($data);
        else $save = $db->table('t_medis_prainduksi')->where('ID', $id)->update($data);
        if($save == false) throw new \Exception('Data gagal disimpan');
        $db->transCommit();
        return [
          'status' => true, 
          'message' => 'Data pemesanan barang berhasil disimpan.'
        ];
      } catch (\Exception $e) {
        $db->transRollback();
        return [
          'status' => false, 
          'message' => $e->getMessage()
        ];
		}
    }
    //e: as medis pra induksi
  
  
} 
 