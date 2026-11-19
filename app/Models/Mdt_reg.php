<?php
/* sepecific datatable model by irfani@gmail.com created on 30 Mar 2021*/
namespace App\Models;
use CodeIgniter\Model;

class Mdt_reg extends Model {
	
    public function __construct(){
        $this->request = \Config\Services::request();
        $this->db = db_connect();
				$this->dbfarmasi = db_connect('dbfarmasi');
				$this->dbantrian = db_connect('dbantrian');
    }
    
    private function _dt_query($tbl,$column_search,$column_order,$order){
        $this->dt = $this->db->table($tbl);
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

    public function get_dt($tbl,$column_search,$column_order,$order,$addwhere=''){
        
		$this->_dt_query($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
    }

    public function count_filtered($tbl,$column_search,$column_order,$order,$addwhere){
       
		$this->_dt_query($tbl,$column_search,$column_order,$order);
        if ($addwhere!='') {
            $this->dt->where($addwhere);
        }
        return $this->dt->countAllResults();
    }
    
    public function count_all($tbl,$addwhere){
        $this->builder = $this->db->table($tbl);
        if ($addwhere!='') {
            $this->builder->where($addwhere);
        }
      	return $this->builder->countAllResults();
    }

	/* s: global join 2 table */
	private function _dt_query_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order){
        $this->dt = $this->db->table($tbl);
		$this->dt->select($select_field);
		$this->dt->join($tbl_join,$join_on,'left');
		
		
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

    public function get_dt_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order,$addwhere=''){
        
		$this->_dt_query_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
    }

    public function count_filtered_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order,$addwhere){
	
		$this->_dt_query_join2($tbl,$select_field,$tbl_join,$join_on,$column_search,$column_order,$order);
        if ($addwhere!='') {
            $this->dt->where($addwhere);
        }
        return $this->dt->countAllResults();
    }
    
    public function count_all_join2($tbl,$select_field,$tbl_join,$join_on,$addwhere){
        $this->builder = $this->db->table($tbl);
		$this->builder->select($select_field);
		$this->builder->join($tbl_join, $join_on,'left');
	
        if ($addwhere!='') {
            $this->builder->where($addwhere);
        }
      	return $this->builder->countAllResults();
    }
	/* s: global join 2 table */

	/* s: data semua pasien */
	private function _dt_query_pasien($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.NAMA as `carabayar`')
				 ->join('m_carabayar b', 'b.ID = a.IDCARABAYAR','left');
				
		
		//add filter
		if($this->request->getPost('norm') && trim($this->request->getPost('norm'))!='')
		{
			$this->dt->where('a.NOMR LIKE "%'.trim($this->request->getPost('norm')).'%"');
		}
		if($this->request->getPost('namapx') && $this->request->getPost('namapx')!='')
		{
			$this->dt->where('a.NAMA LIKE "%'.trim($this->request->getPost('namapx')).'%"');
		}
		if($this->request->getPost('tgllahir') && $this->request->getPost('tgllahir')!='')
		{
			$this->dt->where('a.TGLLAHIR', dateformatindo(trim($this->request->getPost('tgllahir')),6));
		}
		if($this->request->getPost('namaayah') && $this->request->getPost('namaayah')!='')
		{
			$this->dt->where('a.NAMA_AYAH LIKE "%'.trim($this->request->getPost('namaayah')).'%"');
		}
		if($this->request->getPost('namaibu') && $this->request->getPost('namaibu')!='')
		{
			$this->dt->where('a.NAMA_IBU LIKE "%'.trim($this->request->getPost('namaibu')).'%"');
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
	
	public function get_dt_pasien($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_pasien($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
			 $this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_pasien($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_pasien($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	
	public function count_all_pasien($tbl,$addwhere){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.NAMA as `carabayar`')
					 ->join('m_carabayar b', 'b.ID = a.IDCARABAYAR','left');
		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
		  return $this->builder->countAllResults();
	}
	/* s: data semua pasien */

	/* s: data pasien rawat jalan */
	private function _dt_query_rajal($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.ID,b.NAMA as `namapx`,b.NOMR,b.TGLLAHIR,b.JENISKELAMIN,c.NAMA as `carabayar`,d.NAMA as `namapoly`,e.keterangan')
				->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
				->join('m_carabayar c', 'a.IDCARABAYAR=c.ID','left')
				->join('m_poly d', 'd.ID = a.KDPOLY','left')
				->join('m_statuskeluar e', 'a.STATUS_KELUAR = e.status','left');
				
		
		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->dt->where( "DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TGLREG,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "'" );
		}
		if($this->request->getPost('norm') && trim($this->request->getPost('norm'))!='')
		{
			$this->dt->where('a.NOMR LIKE "%'.trim($this->request->getPost('norm')).'%"');
		}
		if($this->request->getPost('namapx') && $this->request->getPost('namapx')!='')
		{
			$this->dt->where('b.NAMA LIKE "%'.trim($this->request->getPost('namapx')).'%"');
		}
		
		if($this->request->getPost('klinik') && $this->request->getPost('klinik')!='')
		{
			$this->dt->where('a.KDPOLY', $this->request->getPost('klinik'));
		}
		if($this->request->getPost('penjamin') && $this->request->getPost('penjamin')!='')
		{
			$this->dt->where('a.IDCARABAYAR', $this->request->getPost('penjamin'));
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
	
	public function get_dt_rajal($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_rajal($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
			 $this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_rajal($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_rajal($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	
	public function count_all_rajal($tbl,$addwhere){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.ID,b.NAMA as `namapx`,b.NOMR,b.TGLLAHIR,b.JENISKELAMIN,c.NAMA as `carabayar`,d.NAMA as `namapoly`,e.keterangan')
			->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
			->join('m_carabayar c', 'a.IDCARABAYAR = c.ID','left')
			->join('m_poly d', 'd.ID = a.KDPOLY','left')
			->join('m_statuskeluar e', 'a.STATUS_KELUAR = e.status','left');
		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->builder->where( "DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TGLREG,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "'" );
		}
		if($this->request->getPost('norm') && trim($this->request->getPost('norm'))!='')
		{
			$this->builder->where('a.NOMR LIKE "%'.trim($this->request->getPost('norm')).'%"');
		}
		if($this->request->getPost('namapx') && $this->request->getPost('namapx')!='')
		{
			$this->builder->where('b.NAMA LIKE "%'.trim($this->request->getPost('namapx')).'%"');
		}
		
		if($this->request->getPost('klinik') && $this->request->getPost('klinik')!='')
		{
			$this->builder->where('a.KDPOLY', $this->request->getPost('klinik'));
		}
		if($this->request->getPost('penjamin') && $this->request->getPost('penjamin')!='')
		{
			$this->builder->where('a.IDCARABAYAR', $this->request->getPost('penjamin'));
		}
			
		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
		  return $this->builder->countAllResults();
	}
	/* s: data pasien rawat jalan */

	/* s: data kunjungan pasien */
	private function _dt_query_kunjungan($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.NAMA as `namapx`,b.TITLE,b.NOMR,b.TGLLAHIR,b.JENISKELAMIN,b.ALAMAT,c.NAMA as `carabayar`,c.ASURANSI,d.NAMA as `namapoly`,f.DPJP,f.JAM_MULAI,f.JAM_SELESAI,e.keterangan,
		g.START_DAFTAR,g.STOP_DAFTAR')
				->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
				->join('m_carabayar c', 'a.IDCARABAYAR=c.ID','left')
				->join('m_poly d', 'd.ID = a.KDPOLY','left')
				->join('t_diagnosadanterapi f', 'a.IDXDAFTAR = f.IDXDAFTAR','left')
				->join('t_pendaftaran_iso g', 'a.IDXDAFTAR = g.IDXDAFTAR','left')
				->join('m_statuskeluar e', 'e.status = f.TINDAK_LANJUT','left')
				->whereNotIn('a.KDPOLY', [15, 16, 22]);
				
		
		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->dt->where( "(DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TGLREG,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "')" );
		}
		if($this->request->getPost('norm') && trim($this->request->getPost('norm'))!='')
		{
			$this->dt->where('a.NOMR LIKE "%'.trim($this->request->getPost('norm')).'%"');
		}
		if($this->request->getPost('namapx') && $this->request->getPost('namapx')!='')
		{
			$this->dt->where('b.NAMA LIKE "%'.trim($this->request->getPost('namapx')).'%"');
		}
		
		if($this->request->getPost('klinik') && $this->request->getPost('klinik')!='')
		{
			$this->dt->where('a.KDPOLY', $this->request->getPost('klinik'));
		}

		if($this->request->getPost('dokter') && $this->request->getPost('dokter')!='')
		{
			$this->dt->where('a.KDDOKTER', $this->request->getPost('dokter'));
		}
		if($this->request->getPost('penjamin') && $this->request->getPost('penjamin')!='')
		{
			$this->dt->where('a.IDCARABAYAR', $this->request->getPost('penjamin'));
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
	

	public function get_dt_kunjungan($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_kunjungan($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
				$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_kunjungan($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_kunjungan($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	
	public function count_all_kunjungan($tbl,$addwhere){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.NAMA as `namapx`,b.TITLE,b.NOMR,b.TGLLAHIR,b.JENISKELAMIN,b.ALAMAT,c.NAMA as `carabayar`,c.ASURANSI,d.NAMA as `namapoly`,f.DPJP,f.JAM_MULAI,f.JAM_SELESAI,e.keterangan,
		g.START_DAFTAR,g.STOP_DAFTAR')
		->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
		->join('m_carabayar c', 'a.IDCARABAYAR = c.ID','left')
		->join('m_poly d', 'd.ID = a.KDPOLY','left')
		->join('t_diagnosadanterapi f', 'a.IDXDAFTAR = f.IDXDAFTAR','left')
		->join('t_pendaftaran_iso g', 'a.IDXDAFTAR = g.IDXDAFTAR','left')
		->join('m_statuskeluar e', 'e.status = f.TINDAK_LANJUT','left')
		->whereNotIn('a.KDPOLY', [15, 16, 22]);
				

		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->builder->where( "(DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TGLREG,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "')" );
		}
		if($this->request->getPost('norm') && trim($this->request->getPost('norm'))!='')
		{
			$this->builder->where('a.NOMR LIKE "%'.trim($this->request->getPost('norm')).'%"');
		}
		if($this->request->getPost('namapx') && $this->request->getPost('namapx')!='')
		{
			$this->builder->where('b.NAMA LIKE "%'.trim($this->request->getPost('namapx')).'%"');
		}
		
		if($this->request->getPost('klinik') && $this->request->getPost('klinik')!='')
		{
			$this->builder->where('a.KDPOLY', $this->request->getPost('klinik'));
		}


		if($this->request->getPost('dokter') && $this->request->getPost('dokter')!='')
		{
			$this->builder->where('a.KDDOKTER', $this->request->getPost('dokter'));
		}

		if($this->request->getPost('penjamin') && $this->request->getPost('penjamin')!='')
		{
			$this->builder->where('a.IDCARABAYAR', $this->request->getPost('penjamin'));
		}
		

		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
			return $this->builder->countAllResults();
	}
	/* s: data kunjungan rawat jalan */

	/* s: data kunjungan dokter */
	private function _dt_query_kunjungan_dokter($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.NAMA as `namapx`,b.NOMR,b.TGLLAHIR,b.JENISKELAMIN,c.NAMA as `carabayar`,d.NAMA as `namapoly`,e.keterangan,f.PASIENBARU,f.BATAL,
		g.START_DAFTAR,g.STOP_DAFTAR')
				->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
				->join('t_pendaftaran f', 'a.IDXDAFTAR = f.IDXDAFTAR','left')
				->join('m_carabayar c', 'f.IDCARABAYAR=c.ID','left')
				->join('m_poly d', 'd.ID = a.KDPOLY','left')
				->join('t_pendaftaran_iso g', 'a.IDXDAFTAR = g.IDXDAFTAR','left')
				->join('m_statuskeluar e', 'e.status = a.TINDAK_LANJUT','left');
				
		
		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->dt->where( "DATE_FORMAT(g.START_DAFTAR,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(g.START_DAFTAR,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "'" );
		}
		if($this->request->getPost('norm') && trim($this->request->getPost('norm'))!='')
		{
			$this->dt->where('a.NOMR LIKE "%'.trim($this->request->getPost('norm')).'%"');
		}
		if($this->request->getPost('dokter') && $this->request->getPost('dokter')!='')
		{
			$this->dt->where('a.DPJP="'.trim($this->request->getPost('dokter')).'"');
		}

		if($this->request->getPost('jenispx') OR $this->request->getPost('jenispx')!='')
		{
			$this->dt->where('f.PASIENBARU="'.trim($this->request->getPost('jenispx')).'"');
		}
		
		if($this->request->getPost('klinik') && $this->request->getPost('klinik')!='')
		{
			$this->dt->where('a.KDPOLY', $this->request->getPost('klinik'));
		}
		if($this->request->getPost('penjamin') && $this->request->getPost('penjamin')!='')
		{
			$this->dt->where('f.IDCARABAYAR', $this->request->getPost('penjamin'));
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
		
	
	public function get_dt_kunjungan_dokter($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_kunjungan_dokter($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
				$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_kunjungan_dokter($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_kunjungan_dokter($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	
	public function count_all_kunjungan_dokter($tbl,$addwhere){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.NAMA as `namapx`,b.NOMR,b.TGLLAHIR,b.JENISKELAMIN,c.NAMA as `carabayar`,d.NAMA as `namapoly`,e.keterangan,f.PASIENBARU,f.BATAL,
		g.START_DAFTAR,g.STOP_DAFTAR')
			->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
			->join('t_pendaftaran f', 'a.IDXDAFTAR = f.IDXDAFTAR','left')
			->join('m_carabayar c', 'f.IDCARABAYAR=c.ID','left')
			->join('m_poly d', 'd.ID = a.KDPOLY','left')
			->join('t_pendaftaran_iso g', 'a.IDXDAFTAR = g.IDXDAFTAR','left')
			->join('m_statuskeluar e', 'e.status = a.TINDAK_LANJUT','left');
		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
			return $this->builder->countAllResults();
	}
	/* s: data kunjungan dokter */

	/* s: data kunjungan perawat */
	private function _dt_query_kunjungan_perawat($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.NAMA as `namapx`,b.NOMR,b.TGLLAHIR,b.JENISKELAMIN,c.NAMA as `carabayar`,d.NAMA as `namapoly`,f.PASIENBARU,f.BATAL,
		g.START_DAFTAR,g.STOP_DAFTAR')
				->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
				->join('t_pendaftaran f', 'a.IDXDAFTAR = f.IDXDAFTAR','left')
				->join('m_carabayar c', 'f.IDCARABAYAR=c.ID','left')
				->join('m_poly d', 'd.ID = a.KDPOLY','left')
				->join('t_pendaftaran_iso g', 'a.IDXDAFTAR = g.IDXDAFTAR','left');
				
		
		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->dt->where( "DATE_FORMAT(g.START_DAFTAR,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(g.START_DAFTAR,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "'" );
		}
		if($this->request->getPost('norm') && trim($this->request->getPost('norm'))!='')
		{
			$this->dt->where('a.NOMR LIKE "%'.trim($this->request->getPost('norm')).'%"');
		}
		if($this->request->getPost('perawat') && $this->request->getPost('perawat')!='')
		{
			$this->dt->where('a.created_by="'.trim($this->request->getPost('perawat')).'"');
		}

		if($this->request->getPost('jenispx') OR $this->request->getPost('jenispx')!='')
		{
			$this->dt->where('f.PASIENBARU="'.trim($this->request->getPost('jenispx')).'"');
		}
		
		if($this->request->getPost('klinik') && $this->request->getPost('klinik')!='')
		{
			$this->dt->where('a.KDPOLY', $this->request->getPost('klinik'));
		}
		if($this->request->getPost('penjamin') && $this->request->getPost('penjamin')!='')
		{
			$this->dt->where('f.IDCARABAYAR', $this->request->getPost('penjamin'));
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
		
	
	public function get_dt_kunjungan_perawat($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_kunjungan_perawat($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
				$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_kunjungan_perawat($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_kunjungan_perawat($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	
	public function count_all_kunjungan_perawat($tbl,$addwhere){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.NAMA as `namapx`,b.NOMR,b.TGLLAHIR,b.JENISKELAMIN,c.NAMA as `carabayar`,d.NAMA as `namapoly`,e.keterangan,f.PASIENBARU,f.BATAL,
		g.START_DAFTAR,g.STOP_DAFTAR')
			->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
			->join('t_pendaftaran f', 'a.IDXDAFTAR = f.IDXDAFTAR','left')
			->join('m_carabayar c', 'f.IDCARABAYAR=c.ID','left')
			->join('m_poly d', 'd.ID = a.KDPOLY','left')
			->join('t_pendaftaran_iso g', 'a.IDXDAFTAR = g.IDXDAFTAR','left');
		
		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
			return $this->builder->countAllResults();
	}
	/* s: data kunjungan dokter */
	/* s: data order admisssion */
	private function _dt_query_orderranap($tbl,$column_search,$column_order,$order){
		$fpost = $this->request->getPost();
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.NOMR, b.NAMA as namapx, b.ALAMAT, b.TEMPAT, b.TGLLAHIR, b.JENISKELAMIN, c.NAMA AS namapoly, d.fullname as namadokter, f.IDCARABAYAR,e.NAMA AS carabayar')
		->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
		->join('t_pendaftaran f', 'a.IDXDAFTAR = f.IDXDAFTAR','left')
		->join('m_poly c', 'c.ID = a.POLYPENGIRIM','left')
		->join('v_alldokter d', 'd.ID = a.DRPENGIRIM','left')
		->join('m_carabayar e', 'e.ID = f.IDCARABAYAR','left');
		
		//add filter
		if ( @$fpost['tgldaftar1'] != '' && @$fpost['tgldaftar2'] != '' ) {
			$this->dt->where( "a.TGLORDER >= '" . date_saveto_db( @$fpost['tgldaftar1'], 1 ) . " 00:00:00' 
			AND a.TGLORDER <= '" . date_saveto_db( @$fpost['tgldaftar2'], 1 ) . " 23:59:59'" );
		}
		if(@$fpost['norm'] && trim(@$fpost['norm'])!='')
		{
			$this->dt->where("b.NOMR LIKE '%".trim(@$fpost['norm'])."%'");
		}
		if(@$fpost['namapx'] && @$fpost['namapx']!='')
		{
			$this->dt->where("b.NAMA LIKE '%".trim(@$fpost['namapx'])."%'");
		}
		
		if(@$fpost['klinik'] && @$fpost['klinik']!='')
		{
			$this->dt->where("a.POLYPENGIRIM", @$fpost['klinik']);
		}
		if(@$fpost['penjamin'] && @$fpost['penjamin']!='')
		{
			$this->dt->where("f.IDCARABAYAR", @$fpost['penjamin']);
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
	

	public function get_dt_orderranap($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_orderranap($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
				$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_orderranap($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_orderranap($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	
	public function count_all_orderranap($tbl,$addwhere){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.NOMR, b.NAMA as namapx, b.ALAMAT, b.TEMPAT, b.TGLLAHIR, b.JENISKELAMIN, c.NAMA AS namapoly, d.fullname as namadokter, f.IDCARABAYAR, e.NAMA AS carabayar')
		->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
		->join('t_pendaftaran f', 'a.IDXDAFTAR = f.IDXDAFTAR','left')
		->join('m_poly c', 'c.ID = a.POLYPENGIRIM','left')
		->join('v_alldokter d', 'd.ID = a.DRPENGIRIM','left')
		->join('m_carabayar e', 'e.ID = f.IDCARABAYAR','left');

		
		//add filter
		if ( @$fpost['tgldaftar1'] != '' && @$fpost['tgldaftar2'] != '' ) {
			$this->builder->where( "a.TGLORDER >= '" . date_saveto_db( @$fpost['tgldaftar1'], 1 ) . " 00:00:00' 
			AND a.TGLORDER <= '" . date_saveto_db( @$fpost['tgldaftar2'], 1 ) . " 23:59:59'" );
		}
		if(@$fpost['norm'] && trim(@$fpost['norm'])!='')
		{
			$this->builder->where("b.NOMR LIKE '%".trim(@$fpost['norm'])."%'");
		}
		if(@$fpost['namapx'] && @$fpost['namapx']!='')
		{
			$this->builder->where("b.NAMA LIKE '%".trim(@$fpost['namapx'])."%'");
		}
		
		if(@$fpost['klinik'] && @$fpost['klinik']!='')
		{
			$this->builder->where("a.POLYPENGIRIM", @$fpost['klinik']);
		}
		if(@$fpost['penjamin'] && @$fpost['penjamin']!='')
		{
			$this->builder->where("f.IDCARABAYAR", @$fpost['penjamin']);
		}
		
		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
			return $this->builder->countAllResults();
	}
	/* s: data order admisssion */


	/* s: data bill rajal */
	private function _dt_query_billrajal($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.IDXDAFTAR,a.IDXPASIEN,a.TGLREG,a.PASIENBARU,a.IDCARABAYAR,a.KDPOLY,a.STATUS_KELUAR,a.BATAL,a.BAYI_LAHIR,b.NAMA,b.NOMR,b.TGLLAHIR,
		b.JENISKELAMIN,c.NAMA AS carabayar,d.NAMA AS namaklinik,e.STATUS as statusbayar,e.TOTTARIFRS,f.keterangan AS statuskeluar')
				->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
				->join('m_carabayar c', 'a.IDCARABAYAR=c.ID','left')
				->join('m_poly d', 'd.ID = a.KDPOLY','left')
				->join('t_billing e', 'a.IDXDAFTAR = e.IDXDAFTAR','left')
				->join('m_statuskeluar f', 'a.STATUS_KELUAR = f.status','left');
				
		
		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->dt->where( "DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TGLREG,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "'" );
		}
		if($this->request->getPost('norm') && trim($this->request->getPost('norm'))!='')
		{
			$this->dt->where('b.NOMR LIKE "%'.trim($this->request->getPost('norm')).'%"');
		}
		if($this->request->getPost('namapx') && $this->request->getPost('namapx')!='')
		{
			$this->dt->where('b.NAMA LIKE "%'.trim($this->request->getPost('namapx')).'%"');
		}
		
		if($this->request->getPost('klinik') && $this->request->getPost('klinik')!='')
		{
			$this->dt->where('a.KDPOLY', $this->request->getPost('klinik'));
		}
		if($this->request->getPost('penjamin') && $this->request->getPost('penjamin')!='')
		{
			$this->dt->where('a.IDCARABAYAR', $this->request->getPost('penjamin'));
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
	

	public function get_dt_billrajal($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_billrajal($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
				$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_billrajal($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_billrajal($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	
	public function count_all_billrajal($tbl,$addwhere){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.IDXDAFTAR,a.IDXPASIEN,a.TGLREG,a.PASIENBARU,a.IDCARABAYAR,a.KDPOLY,a.STATUS_KELUAR,a.BATAL,a.BAYI_LAHIR,b.NAMA,b.NOMR,b.TGLLAHIR,
		b.JENISKELAMIN,c.NAMA AS carabayar,d.NAMA AS namaklinik,e.STATUS as statusbayar,f.keterangan AS statuskeluar')
			->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
			->join('m_carabayar c', 'a.IDCARABAYAR=c.ID','left')
			->join('m_poly d', 'd.ID = a.KDPOLY','left')
			->join('t_billing e', 'e.IDXDAFTAR = a.IDXDAFTAR','left')
			->join('m_statuskeluar f', 'a.STATUS_KELUAR = f.status','left');
				

		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->builder->where( "DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TGLREG,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "'" );
		}
		if($this->request->getPost('norm') && trim($this->request->getPost('norm'))!='')
		{
			$this->builder->where('b.NOMR LIKE "%'.trim($this->request->getPost('norm')).'%"');
		}
		if($this->request->getPost('namapx') && $this->request->getPost('namapx')!='')
		{
			$this->builder->where('b.NAMA LIKE "%'.trim($this->request->getPost('namapx')).'%"');
		}
		
		if($this->request->getPost('klinik') && $this->request->getPost('klinik')!='')
		{
			$this->builder->where('a.KDPOLY', $this->request->getPost('klinik'));
		}
		if($this->request->getPost('penjamin') && $this->request->getPost('penjamin')!='')
		{
			$this->builder->where('a.IDCARABAYAR', $this->request->getPost('penjamin'));
		}
		

		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
			return $this->builder->countAllResults();
	}
	//e: data bill rajal

		//s: list deposit pasien
		private function _dt_query_deposit( $tbl, $column_search, $column_order, $order ) {
			$fpost = $this->request->getPost();
			
			$this->dt = $this->db->table($tbl);
			$this->dt->select("a.ID_ADMISSION,a.IDXPASIEN,a.IDXDAFTAR,a.IDXORDER, a.NORAWAT, a.KDCARABAYAR, a.TGL_MASUKRS_AWAL,a.TGL_KELUARRS, a.IDRUANG, a.NOTT, a.KELAS_ASAL,a.IS_TITIPAN,
 b.NAMA as namapasien,b.NOMR, b.TITLE,b.ALAMAT, b.TGLLAHIR,b.JENISKELAMIN,b.IDKECAMATAN,c.NAMA as carabayar,e.NAMA as namakamar,d.ID,d.DEPOSIT,d.PEMBERI_DEPO");
			$this->dt->join( 'm_pasien b', 'a.IDXPASIEN=b.ID','left' );
			$this->dt->join( 'm_carabayar c', 'a.KDCARABAYAR = c.ID','left' );
			$this->dt->join( 't_billing d', 'a.NORAWAT = d.NORAWAT','left' );
			$this->dt->join( 'm_ruang e', 'a.IDRUANG = e.ID','left' );
		
	
			if ( @$fpost[ 'idkamar'] != '' && @$fpost[ 'idkamar'] != '' ) {
				$this->dt->where( "a.IDRUANG", @$fpost[ 'idkamar' ] );
			}
	
			if (@$fpost[ 'norm'] && trim( @$fpost[ 'norm'] ) != '' ) {
				$this->dt->where( "b.NOMR LIKE '%" . trim( $fpost[ 'norm'] ) . "%'" );
			}
			if ( @$fpost[ 'namapx'] && trim( @$fpost[ 'namapx'] ) != '' ) {
				$this->dt->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $fpost[ 'namapx'] ) ) . "%'" );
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
	
		public function get_dt_deposit( $tbl, $column_search, $column_order, $order, $addwhere = '' ) {
			$this->_dt_query_deposit($tbl,$column_search,$column_order,$order);
			if($this->request->getPost('length') != -1)
				$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
			if ($addwhere!='') {
				$this->dt->where($addwhere);
			} 
			$query = $this->dt->get();
			return $query->getResult();
		}
	
		public function count_filtered_deposit( $tbl, $column_search, $column_order, $order, $addwhere ) {
			$this->_dt_query_deposit($tbl,$column_search,$column_order,$order);
		
			if ($addwhere!='') {
				$this->dt->where($addwhere);
			}
			return $this->dt->countAllResults();
	
		}
	
		public function count_all_deposit( $tbl, $addwhere ) {
			$this->dt = $this->db->table($tbl);
			$this->dt->select("a.ID_ADMISSION,a.IDXPASIEN,a.IDXDAFTAR,a.IDXORDER, a.NORAWAT, a.KDCARABAYAR, a.TGL_MASUKRS_AWAL,a.TGL_KELUARRS, a.IDRUANG, a.NOTT, a.KELAS_ASAL,a.IS_TITIPAN,
 b.NAMA as namapasien,b.NOMR, b.TITLE,b.ALAMAT, b.TGLLAHIR,b.JENISKELAMIN,b.IDKECAMATAN,c.NAMA as carabayar,e.NAMA as namakamar,d.ID,d.DEPOSIT,d.PEMBERI_DEPO");
			$this->dt->join( 'm_pasien b', 'a.IDXPASIEN=b.ID','left' );
			$this->dt->join( 'm_carabayar c', 'a.KDCARABAYAR = c.ID','left' );
			$this->dt->join( 't_billing d', 'a.NORAWAT = d.NORAWAT','left' );
			$this->dt->join( 'm_ruang e', 'a.IDRUANG = e.ID','left' );

			
			if ( @$fpost[ 'idkamar'] != '' && @$fpost[ 'idkamar'] != '' ) {
				$this->dt->where( "a.IDRUANG", @$fpost[ 'idkamar' ] );
			}
	
			if (@$fpost[ 'norm'] && trim( @$fpost[ 'norm'] ) != '' ) {
				$this->dt->where( "b.NOMR LIKE '%" . trim( $fpost[ 'norm'] ) . "%'" );
			}
			if ( @$fpost[ 'namapx'] && trim( @$fpost[ 'namapx'] ) != '' ) {
				$this->dt->where( "LOWER(b.NAMA) LIKE '%" . trim( strtolower( $fpost[ 'namapx'] ) ) . "%'" );
			}
	
			if ($addwhere!='') {
					$this->dt->where($addwhere);
			}
			return $this->dt->countAllResults();
		}
		//e: deposit pasien
	
	//s: cbg Rajal
	public function _dt_query_cbgrajal($tbl, $column_search, $column_order, $order) {
		$fpost = $this->request->getPost();

        $this->dt = $this->db->table($tbl);
		$this->dt->select('
			a.NORAWAT,
			a.IDXPASIEN,
			e.NOMR,
			e.NAMA,
			e.TGLLAHIR,
			e.JENISKELAMIN,
			sub.PASIENBARU,
			a.IDXDAFTAR,
			sub.IDXDAFTAR as SUB_IDXDAFTAR,
			sub.nama_poli,
			sub.kode_dokter,
			sub.nama_dokter,
			d.`status`,
			d.keterangan,
			sub.id_cara_bayar,
			sub.cara_bayar,
			b.START_DAFTAR,
			sub.JAM_SELESAI
		');
		$this->dt->join('t_pendaftaran_iso b', 'b.IDXDAFTAR = a.IDXDAFTAR');
		$this->dt->join('t_diagnosadanterapi c', 'c.IDXDAFTAR = a.IDXDAFTAR');
		$this->dt->join('m_statuskeluar d', 'd.status = c.TINDAK_LANJUT');
		$this->dt->join('m_pasien e', 'e.ID = a.IDXPASIEN');
		$this->dt->join('esirs_rshasta_farmasi.t_billing_obat f', 'f.IDXDAFTAR = a.IDXDAFTAR', 'left');
		$this->dt->join('(
			SELECT IDXDAFTAR, ISDIKERJAKAN, MIN(ID) as min_obat
			FROM t_terapi_obat
			GROUP BY IDXDAFTAR
		) as g', 'g.IDXDAFTAR = a.IDXDAFTAR', 'left');
		$this->dt->join('(
			SELECT IDXDAFTAR, ISDIKERJAKAN, MIN(ID) as min_obat
			FROM t_terapi_obat_racikan
			GROUP BY IDXDAFTAR
		) as h', 'h.IDXDAFTAR = a.IDXDAFTAR', 'left');
		$this->dt->join("(
			SELECT 
				z.NORAWAT,
				z.IDXDAFTAR,
				z.PASIENBARU,
				u.ID as id_poli,
				u.NAMA as nama_poli,
				x.DPJP,
				q.KDDOKTER_HFIS as kode_dokter,
				q.fullname as nama_dokter,
				w.ID as id_cara_bayar,
				w.NAMA as cara_bayar,
				x.JAM_SELESAI
			FROM t_pendaftaran z
			JOIN t_pendaftaran_iso y ON y.IDXDAFTAR = z.IDXDAFTAR
			JOIN t_diagnosadanterapi x ON x.IDXDAFTAR = z.IDXDAFTAR
			JOIN m_poly u ON u.ID = x.KDPOLY
			JOIN m_carabayar w ON w.ID = z.IDCARABAYAR
			LEFT JOIN v_alldokter q ON q.ID = x.DPJP
			JOIN (
				SELECT NORAWAT, MIN(IDXDAFTAR) AS MIN_IDXDAFTAR
				FROM t_pendaftaran
				GROUP BY NORAWAT
			) zz ON zz.MIN_IDXDAFTAR = z.IDXDAFTAR
			WHERE y.KDPOLY IS NOT NULL
		) sub", 'sub.NORAWAT = a.NORAWAT');
		$this->dt->where('b.KDPOLY IS NOT NULL')
		->groupStart()
			->whereIn('d.status', ['1', '8', '9'])
		->groupEnd()
		->groupStart()
			->groupStart()
				->where('g.ISDIKERJAKAN IS NULL')
				->where('h.ISDIKERJAKAN IS NULL')
			->groupEnd()
			->orGroupStart()
				->where('f.STATUS', 'final')
				->groupStart()
					->where('g.ISDIKERJAKAN', 1)
					->orWhere('h.ISDIKERJAKAN', 1)
				->groupEnd()
			->groupEnd()
		->groupEnd();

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

    public function get_dt_cbgrajal($tbl, $column_search, $column_order, $order, $addwhere=''){
		$this->_dt_query_cbgrajal($tbl, $column_search, $column_order, $order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_cbgrajal($tbl, $column_search, $column_order, $order, $addwhere){
		$this->_dt_query_cbgrajal($tbl, $column_search, $column_order, $order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_cbgrajal($tbl,$addwhere){
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*');
		$this->dt->join('t_pendaftaran_iso b', 'b.IDXDAFTAR = a.IDXDAFTAR');
		$this->dt->join('t_diagnosadanterapi c', 'c.IDXDAFTAR = a.IDXDAFTAR');
		$this->dt->join('m_statuskeluar d', 'd.status = c.TINDAK_LANJUT');
		$this->dt->join('m_pasien e', 'e.ID = a.IDXPASIEN');
		$this->dt->join('esirs_rshasta_farmasi.t_billing_obat f', 'f.IDXDAFTAR = a.IDXDAFTAR', 'left');
		$this->dt->join('(
			SELECT IDXDAFTAR, ISDIKERJAKAN, MIN(ID) as min_obat
			FROM t_terapi_obat
			GROUP BY IDXDAFTAR
		) as g', 'g.IDXDAFTAR = a.IDXDAFTAR', 'left');
		$this->dt->join('(
			SELECT IDXDAFTAR, ISDIKERJAKAN, MIN(ID) as min_obat
			FROM t_terapi_obat_racikan
			GROUP BY IDXDAFTAR
		) as h', 'h.IDXDAFTAR = a.IDXDAFTAR', 'left');
		$this->dt->join("(
			SELECT 
				z.NORAWAT,
				z.IDXDAFTAR,
				z.PASIENBARU,
				u.ID as id_poli,
				u.NAMA as nama_poli,
				x.DPJP,
				q.KDDOKTER_HFIS as kode_dokter,
				q.fullname as nama_dokter,
				w.ID as id_cara_bayar,
				w.NAMA as cara_bayar,
				x.JAM_SELESAI
			FROM t_pendaftaran z
			JOIN t_pendaftaran_iso y ON y.IDXDAFTAR = z.IDXDAFTAR
			JOIN t_diagnosadanterapi x ON x.IDXDAFTAR = z.IDXDAFTAR
			JOIN m_poly u ON u.ID = x.KDPOLY
			JOIN m_carabayar w ON w.ID = z.IDCARABAYAR
			LEFT JOIN v_alldokter q ON q.ID = x.DPJP
			JOIN (
				SELECT NORAWAT, MIN(IDXDAFTAR) AS MIN_IDXDAFTAR
				FROM t_pendaftaran
				GROUP BY NORAWAT
			) zz ON zz.MIN_IDXDAFTAR = z.IDXDAFTAR
			WHERE y.KDPOLY IS NOT NULL
		) sub", 'sub.NORAWAT = a.NORAWAT');
		$this->dt->where('b.KDPOLY IS NOT NULL')
		->groupStart()
			->whereIn('d.status', ['1', '8', '9'])
		->groupEnd()
		->groupStart()
			->groupStart()
				->where('g.ISDIKERJAKAN IS NULL')
				->where('h.ISDIKERJAKAN IS NULL')
			->groupEnd()
			->orGroupStart()
				->where('f.STATUS', 'final')
				->groupStart()
					->where('g.ISDIKERJAKAN', 1)
					->orWhere('h.ISDIKERJAKAN', 1)
				->groupEnd()
			->groupEnd()
		->groupEnd();

		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	//e: cbg Rajal

	//s: cbg Ranap
	public function _dt_query_cbgranap($tbl, $column_search, $column_order, $order) {
		$fpost = $this->request->getPost();

        $this->dt = $this->db->table($tbl);
		$this->dt->select('
			a.NORAWAT,
			a.IDXPASIEN,
			e.NOMR,
			e.NAMA,
			e.TGLLAHIR,
			e.JENISKELAMIN,
			sub.PASIENBARU,
			a.IDXDAFTAR,
			sub.IDXDAFTAR as SUB_IDXDAFTAR,
			sub.kode_dokter,
			sub.nama_dokter,
			d.ID as id_keluar,
			d.NAMASTATUS as ket_keluar,
			sub.id_cara_bayar,
			sub.cara_bayar,
			b.START_DAFTAR,
			c.TGL_KELUARRS,
		');
		$this->dt->join('t_pendaftaran_iso_ranap b', 'b.IDXDAFTAR = a.IDXDAFTAR');
		$this->dt->join('t_admission c', 'c.ID_ADMISSION = b.ID_ADMISSION');
		$this->dt->join('m_status_keluarranap d', 'd.ID = c.ALASAN_KELUAR');
		$this->dt->join('m_pasien e', 'e.ID = a.IDXPASIEN');
		$this->dt->join("(
			SELECT 
				z.NORAWAT,
				z.IDXDAFTAR,
				z.PASIENBARU,
				x.DOKTERPJ,
				q.KDDOKTER_HFIS as kode_dokter,
				q.fullname as nama_dokter,
				w.ID as id_cara_bayar,
				w.NAMA as cara_bayar
			FROM t_pendaftaran z
				JOIN t_pendaftaran_iso_ranap y ON y.IDXDAFTAR = z.IDXDAFTAR
				JOIN t_admission x ON x.ID_ADMISSION = y.ID_ADMISSION
				LEFT JOIN v_alldokter q ON q.ID = x.DOKTERPJ
				JOIN m_carabayar w ON w.ID = z.IDCARABAYAR
				JOIN (
					SELECT NORAWAT, MIN(IDXDAFTAR) AS MIN_IDXDAFTAR
					FROM t_pendaftaran
					GROUP BY NORAWAT
				) zz ON zz.MIN_IDXDAFTAR = z.IDXDAFTAR
			WHERE y.ID_ADMISSION IS NOT NULL
		) sub", 'sub.NORAWAT = a.NORAWAT');
		$this->dt->where('b.ID_ADMISSION IS NOT NULL');
		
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

    public function get_dt_cbgranap($tbl, $column_search, $column_order, $order, $addwhere=''){
		$this->_dt_query_cbgranap($tbl, $column_search, $column_order, $order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_cbgranap($tbl, $column_search, $column_order, $order, $addwhere){
		$this->_dt_query_cbgranap($tbl, $column_search, $column_order, $order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_cbgranap($tbl,$addwhere){
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*');
		$this->dt->join('t_pendaftaran_iso_ranap b', 'b.IDXDAFTAR = a.IDXDAFTAR');
		$this->dt->join('t_admission c', 'c.ID_ADMISSION = b.ID_ADMISSION');
		$this->dt->join('m_status_keluarranap d', 'd.ID = c.ALASAN_KELUAR');
		$this->dt->join('m_pasien e', 'e.ID = a.IDXPASIEN');
		$this->dt->where('b.ID_ADMISSION IS NOT NULL');
		
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	//e: cbg Ranap

	/* s: bill farmasi non pasien */
	private function _dt_query_bill_nonpasien($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->dt = $this->dbfarmasi->table($tbl);
		$this->dt->select('a.*,b.TGL_PEMBAYARAN,b.PETUGAS_KASIR,b.BAYAR_DENGAN_CARA,b.BAYAR_NO_KARTU,b.BAYAR_NAMA_BANK,b.TOTAL_TAGIHAN,b.JUMLAH_BAYAR,b.JUMLAH_KEMBALIAN,b.STATUSID')
		->join('t_bayar_nonpasien b', 'a.ID = b.IDBILL_OBAT','left');
				
		
		//add filter
		if($this->request->getPost('namapx') && $this->request->getPost('namapx')!='')
		{
			$this->dt->where('a.NAMA_PASIEN LIKE "%'.trim($this->request->getPost('namapx')).'%"');
		}
		
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->dt->where( "DATE_FORMAT(a.TGL_PENJUALAN,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TGL_PENJUALAN,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "'" );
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
		
	
	public function get_dt_bill_nonpasien($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_bill_nonpasien($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
				$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_bill_nonpasien($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_bill_nonpasien($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	
	public function count_all_bill_nonpasien($tbl,$addwhere){
		$this->builder = $this->dbfarmasi->table($tbl);
		//$this->builder->select('a.*,b.TGL_PEMBAYARAN,b.PETUGAS_KASIR,b.BAYAR_DENGAN_CARA,b.BAYAR_NO_KARTU,b.BAYAR_NAMA_BANK,b.TOTAL_TAGIHAN,b.JUMLAH_BAYAR,b.JUMLAH_KEMBALIAN,b.STATUSID')->join('t_bayar_nonpasien b', 'a.ID = b.IDBILL_OBAT','left');
			$this->builder->select('a.*,b.TGL_PEMBAYARAN,b.PETUGAS_KASIR,b.BAYAR_DENGAN_CARA,b.BAYAR_NO_KARTU,b.BAYAR_NAMA_BANK,b.TOTAL_TAGIHAN,b.JUMLAH_BAYAR,b.JUMLAH_KEMBALIAN,b.STATUSID')
		->join('t_bayar_nonpasien b', 'a.ID = b.IDBILL_OBAT','left');
				
		
		//add filter
		if($this->request->getPost('namapx') && $this->request->getPost('namapx')!='')
		{
			$this->builder->where('a.NAMA_PASIEN LIKE "%'.trim($this->request->getPost('namapx')).'%"');
		}
		
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->builder->where( "DATE_FORMAT(a.TGL_PENJUALAN,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TGL_PENJUALAN,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "'" );
		}
		
		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
			return $this->builder->countAllResults();
	}
	/* e: data farmasi non pasien */

	/* s: bill lainnya non pasien */
	private function _dt_query_bill_lainnya($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.FIRSTNAME')->join('employees b', 'b.ID = a.IDPETUGAS','left');
				
		
		//add filter
		if($this->request->getPost('nama1') && $this->request->getPost('nama1')!='')
		{
			$this->dt->where('a.NAMA LIKE "%'.trim($this->request->getPost('nama1')).'%"');
		}

			if($this->request->getPost('petugas') && $this->request->getPost('petugas')!='')
		{
			$this->dt->where('a.IDPETUGAS', $this->request->getPost('petugas'));
		}
		
		if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
			$this->dt->where( "DATE_FORMAT(a.TGLBAYAR,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "' AND DATE_FORMAT(a.TGLBAYAR,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "'" );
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
		
	
	public function get_dt_bill_lainnya($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_bill_lainnya($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
				$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_bill_lainnya($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_bill_lainnya($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	
	public function count_all_bill_lainnya($tbl,$addwhere){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.FIRSTNAME')->join('employees b', 'b.ID = a.IDPETUGAS','left');
		//add filter
		if($this->request->getPost('nama1') && $this->request->getPost('nama1')!='')
		{
			$this->builder->where('a.NAMA LIKE "%'.trim($this->request->getPost('nama1')).'%"');
		}

			if($this->request->getPost('petugas') && $this->request->getPost('petugas')!='')
		{
			$this->builder->where('a.IDPETUGAS', $this->request->getPost('petugas'));
		}
		
		if ( $this->request->getPost( 'tgl1' ) != '' && $this->request->getPost( 'tgl2' ) != '' ) {
			$this->builder->where( "DATE_FORMAT(a.TGLBAYAR,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tgl1' ), 1 ) . "' AND DATE_FORMAT(a.TGLBAYAR,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tgl2' ), 1 ) . "'" );
		}
		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
			return $this->builder->countAllResults();
	}
	/* e: bill lainnya non pasien */

	/* s: data antrian pasien */
	private function _dt_query_antrian($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->dt = $this->dbantrian->table($tbl);
		$this->dt->select('a.*,b.KODE,b.STATUS as status_reservasi,b.JENIS_RUJUKAN,b.JENIS')->join('reservasi as b', 'a.ID_RESERVASI = b.ID','left');
			
	
		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->dt->where( "(DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "')" );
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
	

	public function get_dt_antrian($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_antrian($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
				$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_antrian($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_antrian($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_antrian($tbl,$addwhere){
		$this->builder = $this->dbantrian->table($tbl);
		$this->builder->select('a.*,b.KODE,b.STATUS as status_reservasi,b.JENIS_RUJUKAN,b.JENIS')->join('reservasi as b', 'a.ID_RESERVASI = b.ID','left');
		

		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->builder->where( "(DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TANGGAL,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "')" );
		}
		

		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
			return $this->builder->countAllResults();
	}
	/* s: data antrian */

	/* s: data list reservasi pasien */
	private function _dt_query_reservasi($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.NAMA as `namapx`,b.NOMR,b.TGLLAHIR,b.JENISKELAMIN,c.NAMA as `carabayar`,d.NAMA as `namapoly`')
				->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
				->join('m_carabayar c', 'a.IDCARABAYAR=c.ID','left')
				->join('m_poly d', 'd.ID = a.KDPOLY','left');
				
		
		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->dt->where( "DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TGLREG,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "'" );
		}
		if($this->request->getPost('norm') && trim($this->request->getPost('norm'))!='')
		{
			$this->dt->where('a.NOMR LIKE "%'.trim($this->request->getPost('norm')).'%"');
		}
		if($this->request->getPost('namapx') && $this->request->getPost('namapx')!='')
		{
			$this->dt->where('b.NAMA LIKE "%'.trim($this->request->getPost('namapx')).'%"');
		}
		
		if($this->request->getPost('klinik') && $this->request->getPost('klinik')!='')
		{
			$this->dt->where('a.KDPOLY', $this->request->getPost('klinik'));
		}
		if($this->request->getPost('penjamin') && $this->request->getPost('penjamin')!='')
		{
			$this->dt->where('a.IDCARABAYAR', $this->request->getPost('penjamin'));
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
	
	public function get_dt_reservasi($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_reservasi($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
			 $this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}
	
	public function count_filtered_reservasi($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_reservasi($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	
	public function count_all_reservasi($tbl,$addwhere){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.NAMA as `namapx`,b.NOMR,b.TGLLAHIR,b.JENISKELAMIN,c.NAMA as `carabayar`,d.NAMA as `namapoly`')
			->join('m_pasien b', 'b.ID = a.IDXPASIEN','left')
			->join('m_carabayar c', 'a.IDCARABAYAR = c.ID','left')
			->join('m_poly d', 'd.ID = a.KDPOLY','left');
		//add filter
		if ( $this->request->getPost( 'tglmrs1' ) != '' && $this->request->getPost( 'tglmrs2' ) != '' ) {
			$this->builder->where( "DATE_FORMAT(a.TGLREG,'%Y-%m-%d')>= '" . date_saveto_db( $this->request->getPost( 'tglmrs1' ), 1 ) . "' AND DATE_FORMAT(a.TGLREG,'%Y-%m-%d')<= '" . date_saveto_db( $this->request->getPost( 'tglmrs2' ), 1 ) . "'" );
		}
		if($this->request->getPost('norm') && trim($this->request->getPost('norm'))!='')
		{
			$this->builder->where('a.NOMR LIKE "%'.trim($this->request->getPost('norm')).'%"');
		}
		if($this->request->getPost('namapx') && $this->request->getPost('namapx')!='')
		{
			$this->builder->where('b.NAMA LIKE "%'.trim($this->request->getPost('namapx')).'%"');
		}
		
		if($this->request->getPost('klinik') && $this->request->getPost('klinik')!='')
		{
			$this->builder->where('a.KDPOLY', $this->request->getPost('klinik'));
		}
		if($this->request->getPost('penjamin') && $this->request->getPost('penjamin')!='')
		{
			$this->builder->where('a.IDCARABAYAR', $this->request->getPost('penjamin'));
		}
			
		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
		  return $this->builder->countAllResults();
	}
	/* e: data list reservasi pasien */
}