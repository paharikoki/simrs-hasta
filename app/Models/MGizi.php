<?php
/* model for web app by paharikoki@gmail.com */

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class MGizi extends Model
{
    public function __construct(){
        $this->request = \Config\Services::request();
        $this->db = db_connect();
    }

  /* s: list order diet */
  /**
   * Builder query DataTables server-side untuk list order diet khusus.
   * Referensi: qdiet_makanan (Mpenunjang) + _dt_query_pengunjung (Mrekammedis)
   */
  private function _dt_query_listorderdiet( $tbl, $column_search, $column_order, $order, $addwhere='' ) {
    $this->dt = $this->db->table($tbl);
    $this->dt->select("xx.*, b.NOMR, b.NAMA AS namapasien, b.id, b.ALAMAT, b.IDKOTA, b.TGLLAHIR, b.JENISKELAMIN,
        CASE
        WHEN xx.JENIS_RAWAT = 4 THEN (select x1.NAMA from m_ruang x1 where x1.ID=xx.IDRUANG)
        ELSE (select x2.NAMA from m_poly x2 where x2.ID=xx.IDRUANG)
    END AS namaruang");
    $this->dt->join('m_pasien b', 'xx.IDXPASIEN = b.ID', 'LEFT');

    // filter wajib: hanya yang aktif
    $this->dt->where('xx.STATUSID', '1');

    //add filter (tanggal diet)
    if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->dt->where( "(DATE_FORMAT(xx.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(xx.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }

    //add filter (jenis rawat: 2=IGD, 4=Rawat Inap)
    if ( $this->request->getPost( 'layanan' ) && trim( $this->request->getPost( 'layanan' ) ) != '' ) {
      $this->dt->where( "xx.JENIS_RAWAT='" . trim( $this->request->getPost( 'layanan' ) ) . "'" );
    }

    //add filter (no rm)
    if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
      $this->dt->like( 'b.NOMR', trim( $this->request->getPost( 'norm' ) ) );
    }

    //add filter (nama pasien)
    if ( $this->request->getPost( 'nama' ) && trim( $this->request->getPost( 'nama' ) ) != '' ) {
      $this->dt->like( 'b.NAMA', trim( $this->request->getPost( 'nama' ) ) );
    }

    //add filter (ruang)
    if ( $this->request->getPost( 'ruang' ) && trim( $this->request->getPost( 'ruang' ) ) != '' ) {
      $this->dt->where( "xx.IDRUANG='" . trim( $this->request->getPost( 'ruang' ) ) . "'" );
    }

    //add filter (shift: I=Pagi, II=Siang, III=Malam)
    if ( $this->request->getPost( 'shift' ) && trim( $this->request->getPost( 'shift' ) ) != '' ) {
      $this->dt->where( "xx.SHIFT='" . trim( $this->request->getPost( 'shift' ) ) . "'" );
    }

    //add where tambahan (array)
    if ( $addwhere != '' ) {
      $this->dt->where( $addwhere );
    }

    // global search (column_search)
    $i = 0;
    foreach ( $column_search as $item ) {
      if ( !empty( $this->request->getPost('search')['value'] ) ) {
        if ( $i === 0 ) {
          $this->dt->groupStart();
          $this->dt->like( $item, $this->request->getPost('search')['value'] );
        } else {
          $this->dt->orLike( $item, $this->request->getPost('search')['value'] );
        }
        if ( count( $column_search ) - 1 == $i ) {
          $this->dt->groupEnd();
        }
      }
      $i++;
    }

    // order by column
    if ( $this->request->getPost('order') ) {
      $this->dt->orderBy( $column_order[ $this->request->getPost('order')['0']['column'] ], $this->request->getPost('order')['0']['dir'] );
    } elseif ( isset( $order ) ) {
      foreach ( $order as $key => $val ) {
        $this->dt->orderBy( $key, $val );
      }
    }
  }

  public function get_dt_listorderdiet( $tbl, $column_search, $column_order, $order, $addwhere='' ) {
    $this->_dt_query_listorderdiet( $tbl, $column_search, $column_order, $order, $addwhere );
    if ( $this->request->getPost('length') != -1 ) {
      $this->dt->limit( $this->request->getPost('length'), $this->request->getPost('start') );
    }
    $query = $this->dt->get();
    return $query->getResult();
  }

  public function count_filtered_listorderdiet( $tbl, $column_search, $column_order, $order, $addwhere='' ) {
    $this->_dt_query_listorderdiet( $tbl, $column_search, $column_order, $order, $addwhere );
    return $this->dt->countAllResults();
  }

  public function count_all_listorderdiet( $tbl, $addwhere='' ) {
    $this->builder = $this->db->table($tbl);
    $this->builder->join('m_pasien b', 'xx.IDXPASIEN = b.ID', 'LEFT');
    $this->builder->where('xx.STATUSID', '1');

    if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
      $this->builder->where( "(DATE_FORMAT(xx.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "') AND (DATE_FORMAT(xx.TANGGAL,'%Y-%m-%d') <= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "')" );
    }
    if ( $this->request->getPost( 'layanan' ) && trim( $this->request->getPost( 'layanan' ) ) != '' ) {
      $this->builder->where( "xx.JENIS_RAWAT='" . trim( $this->request->getPost( 'layanan' ) ) . "'" );
    }
    if ( $this->request->getPost( 'norm' ) && trim( $this->request->getPost( 'norm' ) ) != '' ) {
      $this->builder->like( 'b.NOMR', trim( $this->request->getPost( 'norm' ) ) );
    }
    if ( $this->request->getPost( 'nama' ) && trim( $this->request->getPost( 'nama' ) ) != '' ) {
      $this->builder->like( 'b.NAMA', trim( $this->request->getPost( 'nama' ) ) );
    }
    if ( $this->request->getPost( 'ruang' ) && trim( $this->request->getPost( 'ruang' ) ) != '' ) {
      $this->builder->where( "xx.IDRUANG='" . trim( $this->request->getPost( 'ruang' ) ) . "'" );
    }
    if ( $this->request->getPost( 'shift' ) && trim( $this->request->getPost( 'shift' ) ) != '' ) {
      $this->builder->where( "xx.SHIFT='" . trim( $this->request->getPost( 'shift' ) ) . "'" );
    }
    if ( $addwhere != '' ) {
      $this->builder->where( $addwhere );
    }
    return $this->builder->countAllResults();
  }
  //e: list order diet

  /* s: query untuk print makanan diet (F4/A4 & stiker)
   * Mengambil data langsung dari t_diet_khusus (alias xx) + join m_pasien (alias b),
   * TIDAK menggunakan view v_diet_khusus_latest, agar kolom xx.ID dsb dapat difilter.
   * $addwhere: string kondisi tambahan (mis. "xx.ID IN (1,2,3)").
   */
  public function qprint_diet_makanan( $addwhere = '' ) {
    $sql = "SELECT xx.*, b.NOMR, b.NAMA AS namapasien, b.id, b.ALAMAT, b.IDKOTA, b.TGLLAHIR, b.JENISKELAMIN,
        CASE
        WHEN xx.JENIS_RAWAT = 4 THEN (select x1.NAMA from m_ruang x1 where x1.ID=xx.IDRUANG)
        ELSE (select x2.NAMA from m_poly x2 where x2.ID=xx.IDRUANG)
    END AS namaruang
    FROM t_diet_khusus xx
    LEFT JOIN m_pasien b ON xx.IDXPASIEN = b.ID
    WHERE xx.STATUSID='1' " . $addwhere . "
    ORDER BY xx.TANGGAL DESC, b.NAMA ASC, xx.SHIFT DESC";
    return $this->db->query( $sql );
  }
  //e: query print makanan diet
}
