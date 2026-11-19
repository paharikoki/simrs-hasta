<?php
/* sepecific datatable model by irfani@gmail.com created on 30 Mar 2021*/
namespace App\Models;
use CodeIgniter\Model;

class Mdt extends Model {
   
    public function __construct(){
			$this->request = \Config\Services::request();
			$this->db = db_connect();
			$this->dbfarmasi = db_connect('dbfarmasi');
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
		/*$this->dt->select('a.*,b.NAME_CAT');
		$this->dt->join('task_category b', 'b.ID = a.IDCAT','left');*/
		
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

	/* s: dt employees */
	private function _dt_query_emp($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		
        $this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.NAME as `depname`,c.NAME as `jobname`,d.NAME as `groupname`,e.NAME as `profesi`')
				->join('departments b', 'b.ID = a.DEPTID','left')
				->join('jobs c', 'c.ID = a.JOBID','left')
				->join('user_level d', 'd.ID = a.LEVELID','left')
				->join('profesi e', 'e.ID = a.PROFESI_ID','left');

		
        $i = 0;
		foreach ($column_search as $item){
			if(!empty($post['search']['value'])){ 
				if($i===0){
					$this->dt->groupStart();
					$this->dt->like($item, $post['search']['value']);
				}
				else{
					$this->dt->orLike($item, $post['search']['value']);
				}
				if(count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}
		 
		if($this->request->getPost('order')){
				$this->dt->orderBy($column_order[$post['order']['0']['column']], $post['order']['0']['dir']);
			} 
		else if(isset($order)){
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
    }

    public function get_dt_emp($tbl,$column_search,$column_order,$order,array $addwhere=[]){
        $post = $this->request->getPost();
		$this->_dt_query_emp($tbl,$column_search,$column_order,$order);
		if($post['length'] != -1)
			$this->dt->limit($post['length'], $post['start']);
        if (!empty($addwhere)) {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
    }

    public function count_filtered_emp($tbl,$column_search,$column_order,$order,array $addwhere=[]){
	
		$this->_dt_query_emp($tbl,$column_search,$column_order,$order);
        if (!empty($addwhere)) {
            $this->dt->where($addwhere);
        }
        return $this->dt->countAllResults();
    }
    
    public function count_all_emp($tbl,array $addwhere=[]){
        $this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.NAME as `depname`,c.NAME as `jobname`,d.NAME as `groupname`,e.NAME as `profesi`')
					  ->join('departments b', 'b.ID = a.DEPTID','left')
					  ->join('jobs c', 'c.ID = a.JOBID','left')
					  ->join('user_level d', 'd.ID = a.LEVELID','left')
					  ->join('profesi e', 'e.ID = a.PROFESI_ID','left');

        if (!empty($addwhere)) {
            $this->builder->where($addwhere);
        }
      	return $this->builder->countAllResults();
    }
	/* e: dt employees */

	/* s: dt dokter */
	private function _dt_query_dokter($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.PENDIDIKAN as `pendidikan`,c.NAME as `kualifikasi`')
					->join('m_pendidikan b', 'b.ID = a.PENDIDIKAN','left')
					->join('m_kualifikasi_pendidikan c', 'c.ID = a.KUALIFIKASI_PENDIDIKAN','left');
			

		
		$i = 0;
		foreach ($column_search as $item){
			if(!empty($post['search']['value'])){ 
				if($i===0){
					$this->dt->groupStart();
					$this->dt->like($item, $post['search']['value']);
				}
				else{
					$this->dt->orLike($item, $post['search']['value']);
				}
				if(count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}
			
		if($this->request->getPost('order')){
				$this->dt->orderBy($column_order[$post['order']['0']['column']], $post['order']['0']['dir']);
			} 
		else if(isset($order)){
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}

	public function get_dt_dokter($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->_dt_query_dokter($tbl,$column_search,$column_order,$order);
		if (isset($post['length']) && $post['length'] != -1) {
			$this->dt->limit($post['length'], $post['start']);
		}
		
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_dokter($tbl,$column_search,$column_order,$order){
	
		$this->_dt_query_dokter($tbl,$column_search,$column_order,$order);
	
		return $this->dt->countAllResults();
	}
	
	public function count_all_dokter($tbl){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.PENDIDIKAN as `pendidikan`,c.NAME as `kualifikasi`')
		->join('m_pendidikan b', 'b.ID = a.PENDIDIKAN','left')
		->join('m_kualifikasi_pendidikan c', 'c.ID = a.KUALIFIKASI_PENDIDIKAN','left');
		return $this->builder->countAllResults();
	}
	/* e: dt dokter */

	/* s: dt jadwal dokter */
	private function _dt_query_jadwaldokter($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.fullname,c.NAMA');
		$this->dt->join('v_alldokter b', 'b.ID = a.IDDOKTER','left');
		$this->dt->join('m_poly c', 'c.ID = a.KDPOLY','left');

		
		
		//add filter
		if($post['dokter'])
		{
			$this->dt->where('a.IDDOKTER', $post['dokter']);
		}

		if($post['klinik'])
		{
			$this->dt->where('a.KDPOLY', $post['klinik']);
		}
		if($post['hari'])
		{
			$this->dt->where('a.HARI', $post['hari']);
		}
				
		
		$i = 0;
		foreach ($column_search as $item){
			if(!empty($post['search']['value'])){ 
				if($i===0){
					$this->dt->groupStart();
					$this->dt->like($item, $post['search']['value']);
				}
				else{
					$this->dt->orLike($item, $post['search']['value']);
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

	public function get_dt_jadwaldokter($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_jadwaldokter($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_jadwaldokter($tbl,$column_search,$column_order,$order,$addwhere){
		$this->_dt_query_jadwaldokter($tbl,$column_search,$column_order,$order);
		
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}

	public function count_all_jadwaldokter($tbl,$addwhere){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.fullname,c.NAMA');
		$this->builder->join('v_alldokter b', 'b.ID = a.IDDOKTER','left');
		$this->builder->join('m_poly c', 'c.ID = a.KDPOLY','left');
		if ($addwhere!='') {
			$this->builder->where($addwhere);
		}
		return $this->builder->countAllResults();
	}
	/* e: dt jadwal dokter */

	/* s: dt perawat */
	private function _dt_query_perawat($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.PENDIDIKAN as `pendidikan`,c.NAME as `kualifikasi`')
					->join('m_pendidikan b', 'b.ID = a.PENDIDIKAN','left')
					->join('m_kualifikasi_pendidikan c', 'c.ID = a.KUALIFIKASI_PENDIDIKAN','left');
			

		
		$i = 0;
		foreach ($column_search as $item){
			if(!empty($post['search']['value'])){ 
				if($i===0){
					$this->dt->groupStart();
					$this->dt->like($item, $post['search']['value']);
				}
				else{
					$this->dt->orLike($item, $post['search']['value']);
				}
				if(count($column_search) - 1 == $i)
					$this->dt->groupEnd();
			}
			$i++;
		}
			
		if($this->request->getPost('order')){
				$this->dt->orderBy($column_order[$post['order']['0']['column']], $post['order']['0']['dir']);
			} 
		else if(isset($order)){
			$this->dt->orderBy(key($order), $order[key($order)]);
		}
	}

	public function get_dt_perawat($tbl,$column_search,$column_order,$order){
		$post = $this->request->getPost();
		$this->_dt_query_perawat($tbl,$column_search,$column_order,$order);
		if (isset($post['length']) && $post['length'] != -1) {
			$this->dt->limit($post['length'], $post['start']);
		}
		
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_perawat($tbl,$column_search,$column_order,$order){
	
		$this->_dt_query_dokter($tbl,$column_search,$column_order,$order);
	
		return $this->dt->countAllResults();
	}
	
	public function count_all_perawat($tbl){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.PENDIDIKAN as `pendidikan`,c.NAME as `kualifikasi`')
		->join('m_pendidikan b', 'b.ID = a.PENDIDIKAN','left')
		->join('m_kualifikasi_pendidikan c', 'c.ID = a.KUALIFIKASI_PENDIDIKAN','left');
		return $this->builder->countAllResults();
	}
	/* e: dt perawat */


	/* s: dt desa/kelurahan */
private function _dt_query_desa($tbl,$column_search,$column_order,$order){
	$post = $this->request->getPost();
	$this->dt = $this->db->table($tbl);
	$this->dt->select('a.IDKELURAHAN, a.IDKECAMATAN,a.NAMAKELURAHAN as `namakelurahan`,b.NAMAKECAMATAN as `namakecamatan`,c.NAMAKOTA,d.NAMAPROVINSI,c.IDKOTA,d.IDPROVINSI');
	$this->dt->join('m_kecamatan b', 'b.IDKECAMATAN = a.IDKECAMATAN','left');
	$this->dt->join('m_kota c', 'c.IDKOTA = b.IDKOTA','left');
	$this->dt->join('m_provinsi d', 'd.IDPROVINSI = c.IDPROVINSI','left');
	
	
	//add filter
	if($post['provinsi'])
	{
		$this->dt->where('d.IDPROVINSI', $post['provinsi']);
	}

	if($post['kota'])
	{
		$this->dt->where('c.IDKOTA', $post['kota']);
	}
	if($post['kec'])
	{
		$this->dt->where('b.IDKECAMATAN', $post['kec']);
	}
			
	
	$i = 0;
	foreach ($column_search as $item){
		if(!empty($post['search']['value'])){ 
			if($i===0){
				$this->dt->groupStart();
				$this->dt->like($item, $post['search']['value']);
			}
			else{
				$this->dt->orLike($item, $post['search']['value']);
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

public function get_dt_desa($tbl,$column_search,$column_order,$order,$addwhere=''){
	
	$this->_dt_query_desa($tbl,$column_search,$column_order,$order);
	if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
	if ($addwhere!='') {
		 $this->dt->where($addwhere);
	} 
	$query = $this->dt->get();
	return $query->getResult();
}

public function count_filtered_desa($tbl,$column_search,$column_order,$order,$addwhere){
	$this->_dt_query_desa($tbl,$column_search,$column_order,$order);
	
	if ($addwhere!='') {
		$this->dt->where($addwhere);
	}
	return $this->dt->countAllResults();
}

public function count_all_desa($tbl,$addwhere){
	$this->builder = $this->db->table($tbl);
	$this->builder->select('a.IDKELURAHAN, a.IDKECAMATAN,a.NAMAKELURAHAN as `namakelurahan`,b.NAMAKECAMATAN as `namakecamatan`,c.NAMAKOTA,d.NAMAPROVINSI,c.IDKOTA,d.IDPROVINSI')
				 ->join('m_kecamatan b', 'b.IDKECAMATAN = a.IDKECAMATAN','left')
				 ->join('m_kota c', 'c.IDKOTA = b.IDKOTA','left')
				 ->join('m_provinsi d', 'd.IDPROVINSI = c.IDPROVINSI','left');
	
	if ($addwhere!='') {
		$this->builder->where($addwhere);
	}
	  return $this->builder->countAllResults();
}
	/* e: dt desa/kelurahan */

	/* s: dt tarif tindakan */
	private function _dt_query_tarif($tbl,$column_search,$column_order,$order){
        $this->dt = $this->db->table($tbl);
		$this->dt->select('
				a.ID,
				a.KODE_TARIF,
				a.NAMA_TARIF,
				a.STATUSID,
				b.NAMA as `namakelompok`,
				c.NAMA as `namakelompok_eklaim`,
				GROUP_CONCAT(f.NAMA SEPARATOR "#") AS `kelompok_pasien`,
				GROUP_CONCAT(g.KELAS SEPARATOR "#") AS `kelas_tarif`,
				GROUP_CONCAT(e.TOTAL_TARIF SEPARATOR "#") AS `total_tarif`')
			->join('m_kelompok_tarif b', 'b.ID = a.ID_KELOMPOK','left')
			->join('m_kelompok_tarif_eklaim c', 'c.ID = a.ID_KELOMPOK_EKLAIM','left')
			->join('departments d', 'd.ID = a.ID_UNIT','left')
			->join('m_tarif_detail e', 'a.ID = e.ID_TARIF','left')
			->join('m_kelompok_pasien f', 'e.IDKELOMPOK_PASIEN = f.ID','left')
			->join('m_kelas g', 'e.ID_KELAS = g.ID','left')
			->groupBy('a.ID, a.KODE_TARIF, a.NAMA_TARIF, a.STATUSID, b.NAMA, c.NAMA')
			->where('e.STATUSID', 1);

		if ( trim($this->request->getPost( 'nama' )) != '' ) {
			$this->dt->where( " a.NAMA_TARIF like '%" .trim( $this->request->getPost( 'nama' )) . "%' " );
		}

		if ( trim($this->request->getPost( 'status' )) != '' ) {
			$this->dt->where( " a.STATUSID= '" .trim( $this->request->getPost('status')) . "' " );
		}

		if ( trim($this->request->getPost( 'kelompok_tarif' )) != '' ) {
			$this->dt->where( " a.ID_KELOMPOK= '" .trim( $this->request->getPost('kelompok_tarif' )) . "' " );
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

  public function get_dt_tarif($tbl,$column_search,$column_order,$order,$addwhere=''){
        
		$this->_dt_query_tarif($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
  }

  public function count_filtered_tarif($tbl,$column_search,$column_order,$order,$addwhere){
	
		$this->_dt_query_tarif($tbl,$column_search,$column_order,$order);
			if ($addwhere!='') {
					$this->dt->where($addwhere);
			}
			return $this->dt->countAllResults();
  }
    
  public function count_all_tarif($tbl,$addwhere){
        $this->builder = $this->db->table($tbl);
		$this->builder->select('
				a.ID,
				a.KODE_TARIF,
				a.NAMA_TARIF,
				a.STATUSID,
				b.NAMA as `namakelompok`,
				c.NAMA as `namakelompok_eklaim`,
				GROUP_CONCAT(f.NAMA SEPARATOR "#") AS `kelompok_pasien`')
			->join('m_kelompok_tarif b', 'b.ID = a.ID_KELOMPOK','left')
			->join('m_kelompok_tarif_eklaim c', 'c.ID = a.ID_KELOMPOK_EKLAIM','left')
			->join('departments d', 'd.ID = a.ID_UNIT','left')
			->join('m_tarif_detail e', 'a.ID = e.ID_TARIF','left')
			->join('m_kelompok_pasien f', 'e.IDKELOMPOK_PASIEN = f.ID','left')
			->groupBy('a.ID, a.KODE_TARIF, a.NAMA_TARIF, a.STATUSID, b.NAMA, c.NAMA')
			->where('e.STATUSID', 1);

		if ( trim($this->request->getPost( 'nama' )) != '' ) {
			$this->builder->where( " a.NAMA_TARIF like '%" .trim( $this->request->getPost( 'nama' )) . "%' " );
		}

		if ( trim($this->request->getPost( 'status' )) != '' ) {
			$this->builder->where( " a.STATUSID= '" .trim( $this->request->getPost('status')) . "' " );
		}

		if ( trim($this->request->getPost( 'kelompok_tarif' )) != '' ) {
			$this->builder->where( " a.ID_KELOMPOK= '" .trim( $this->request->getPost('kelompok_tarif' )) . "' " );
		}
        if ($addwhere!='') {
            $this->builder->where($addwhere);
        }
      	return $this->builder->countAllResults();
  }
	/* e: dt tarif tindakan */

	/* s: dt Default Tarif */
	private function _dt_query_default_tarif($tbl,$column_search,$column_order,$order){
        $this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.NAMA as nama_klinik,d.NAMA as nama_kelompok_pasien')
			->join('m_poly b', 'a.ID_KLINIK = b.ID','left')
			->join('m_kelompok_pasien d', 'a.ID_KELOMPOK_PASIEN = d.ID','left');

		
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

    public function get_dt_default_tarif($tbl,$column_search,$column_order,$order,$addwhere=''){
        
		$this->_dt_query_default_tarif($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
        if ($addwhere!='') {
		 	$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
    }

    public function count_filtered_default_tarif($tbl,$column_search,$column_order,$order,$addwhere){
	
		$this->_dt_query_default_tarif($tbl,$column_search,$column_order,$order);
        if ($addwhere!='') {
            $this->dt->where($addwhere);
        }
        return $this->dt->countAllResults();
    }
    
    public function count_all_default_tarif($tbl,$addwhere){
        $this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.NAMA as nama_klinik,d.NAMA as nama_kelompok_pasien')
			->join('m_poly b', 'a.ID_KLINIK = b.ID','left')
			->join('m_kelompok_pasien d', 'a.ID_KELOMPOK_PASIEN = d.ID','left');
	
        if ($addwhere!='') {
            $this->builder->where($addwhere);
        }
      	return $this->builder->countAllResults();
    }
	/* e: dt default Tarif */

	/* s: dt kamar dan kelas */
	private function _dt_query_kamar($tbl,$column_search,$column_order,$order){
			$this->dt = $this->db->table($tbl);
			$this->dt->select('a.*,b.KELAS as `namakelas`,c.NAME as `namadep`');
			$this->dt->join('m_kelas b', 'b.ID = a.KELAS','left');
			$this->dt->join('departments c', 'c.ID = a.DEPTID','left');
			$this->dt->join('m_kelompok_tarif d', 'd.ID = a.KELOMPOKTARIF','left');
				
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
	
	public function get_dt_kamar($tbl,$column_search,$column_order,$order,$addwhere=''){
			
			$this->_dt_query_kamar($tbl,$column_search,$column_order,$order);
			if($this->request->getPost('length') != -1)
				$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
			if ($addwhere!='') {
				 $this->dt->where($addwhere);
			} 
			$query = $this->dt->get();
			return $query->getResult();
		}
	
	public function count_filtered_kamar($tbl,$column_search,$column_order,$order,$addwhere){
		
			$this->_dt_query_kamar($tbl,$column_search,$column_order,$order);
			if ($addwhere!='') {
				$this->dt->where($addwhere);
			}
			return $this->dt->countAllResults();
		}
		
	public function count_all_kamar($tbl,$addwhere){
			$this->builder = $this->db->table($tbl);
			$this->builder->select('a.*,b.KELAS as `namakelas`,c.NAME as `namadep`');
			$this->builder->join('m_kelas b', 'b.ID = a.KELAS','left');
			$this->builder->join('departments c', 'c.ID = a.DEPTID','left');
			$this->builder->join('m_kelompok_tarif d', 'd.ID = a.KELOMPOKTARIF','left');
			// $this->dt->join('m_tarif_detail e', 'e.ID_TARIF = a.KODETARIF','left');
	
			if ($addwhere!='') {
				$this->builder->where($addwhere);
			}
			  return $this->builder->countAllResults();
	}
	/* e: dt kamar kelas */


	/* s: dt nilai rujukan lab */
	private function _dt_query_nilairujukanlab($tbl,$column_search,$column_order,$order){
		$this->dt = $this->db->table($tbl);
		$this->dt->select('a.*,b.NAMA,c.NAMA_TARIF')
			->join('m_lab_kelompok b', 'a.IDKELOMPOK=b.ID','left')
			->join('v_tarif_lab c', 'a.KODETARIF=c.ID','left');

		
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

	public function get_dt_nilairujukanlab($tbl,$column_search,$column_order,$order,$addwhere=''){
		
		$this->_dt_query_nilairujukanlab($tbl,$column_search,$column_order,$order);
		if($this->request->getPost('length') != -1)
			$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
		if ($addwhere!='') {
				$this->dt->where($addwhere);
		} 
		$query = $this->dt->get();
		return $query->getResult();
	}

	public function count_filtered_nilairujukanlab($tbl,$column_search,$column_order,$order,$addwhere){
	
		$this->_dt_query_nilairujukanlab($tbl,$column_search,$column_order,$order);
		if ($addwhere!='') {
			$this->dt->where($addwhere);
		}
		return $this->dt->countAllResults();
	}
	
	public function count_all_nilairujukanlab($tbl,$addwhere){
		$this->builder = $this->db->table($tbl);
		$this->builder->select('a.*,b.NAMA,c.NAMA_TARIF')
					->join('m_lab_kelompok b', 'a.IDKELOMPOK=b.ID','left')
					->join('v_tarif_lab c', 'a.KODETARIF=c.ID','left');

	
			return $this->builder->countAllResults();
	}
	/* e: dt nilai rujukan lab */
	
		/* s: dt ppk/faskes */
private function _dt_query_ppk_rujukan($tbl,$column_search,$column_order,$order){
	$post = $this->request->getPost();
	$this->dt = $this->db->table($tbl);
	$this->dt->select('a.*,b.nama_jns_ins,c.nama_tipe_ins');
	$this->dt->join('m_jenis_faskes b', 'b.kd_jns_ins = a.kd_jns_ins','left');
	$this->dt->join('m_tipe_faskes c', 'c.kd_tipe_ins = a.kd_tipe_ins','left');

	$i = 0;
	foreach ($column_search as $item){
		if(!empty($post['search']['value'])){ 
			if($i===0){
				$this->dt->groupStart();
				$this->dt->like($item, $post['search']['value']);
			}
			else{
				$this->dt->orLike($item, $post['search']['value']);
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

public function get_dt_ppk_rujukan($tbl,$column_search,$column_order,$order,$addwhere=''){
	
	$this->_dt_query_ppk_rujukan($tbl,$column_search,$column_order,$order);
	if($this->request->getPost('length') != -1)
		$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
	if ($addwhere!='') {
		 $this->dt->where($addwhere);
	} 
	$query = $this->dt->get();
	return $query->getResult();
}

public function count_filtered_ppk_rujukan($tbl,$column_search,$column_order,$order,$addwhere){
	$this->_dt_query_ppk_rujukan($tbl,$column_search,$column_order,$order);
	
	if ($addwhere!='') {
		$this->dt->where($addwhere);
	}
	return $this->dt->countAllResults();
}

public function count_all_ppk_rujukan($tbl,$addwhere){
	$this->builder = $this->db->table($tbl);
	$this->builder->select('a.*,b.nama_jns_ins,c.nama_tipe_ins');
	$this->builder->join('m_jenis_faskes b', 'b.kd_jns_ins = a.kd_jns_ins','left');
	$this->builder->join('m_tipe_faskes c', 'c.kd_tipe_ins = a.kd_tipe_ins','left');
	
	if ($addwhere!='') {
		$this->builder->where($addwhere);
	}
	  return $this->builder->countAllResults();
}
	/* e: dt ppk/faskes */

	/* s: dt pembayaran rekap rajal */
	private function _dt_query_rekaprajal($tbl,$column_search,$column_order,$order){
			$this->dt = $this->db->table($tbl);
			$this->dt->select('a.*,b.FIRSTNAME,b.LASTNAME,c.NAMA as klinik,d.NAMA as carabayar,e.NAMA_TARIF,f.NAMA as namapasien,g.NAMA as namakelompok,f.NOMR,f.JENISKELAMIN');
			$this->dt->join('employees b', 'b.ID = a.CREATED_BY','left');
			$this->dt->join('m_poly c', 'c.ID = a.KDPOLY','left');
			$this->dt->join('m_carabayar d', 'd.ID = a.CARABAYAR','left');
			$this->dt->join('v_tarif_aktif e', 'e.ID = a.IDTARIF','left');
			$this->dt->join('m_kelompok_tarif g', 'g.ID = e.ID_KELOMPOK','left');
			$this->dt->join('m_pasien f', 'f.ID = a.IDXPASIEN','left');
			$this->dt->whereIn('a.JENIS_LAYANAN', [2,3]);

			if ( trim($this->request->getPost( 'petugas' )) != '' ) {
				$this->dt->where( " a.CREATED_BY= '" .trim( $this->request->getPost('petugas')) . "' " );
			}

			if ( trim($this->request->getPost( 'tgl1' )) != '' && trim($this->request->getPost( 'tgl2' )) != '' ) {
				$this->dt->where( " a.MULAI >= '" .date_saveto_db( trim( $this->request->getPost('tgl1')),1 ) . " 00:00:00' and a.MULAI <= '" .date_saveto_db( trim( $this->request->getPost('tgl2')),1 ) . " 23:59:59' " );
			}

			if ( trim($this->request->getPost( 'kelompoktarif' )) != '' ) {
				$this->dt->where( " g.ID= '" .trim( $this->request->getPost('kelompoktarif' )) . "' " );
			}

			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->dt->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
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
	
	public function get_dt_rekaprajal($tbl,$column_search,$column_order,$order,$addwhere=''){
			
			$this->_dt_query_rekaprajal($tbl,$column_search,$column_order,$order);
			if($this->request->getPost('length') != -1)
				$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
			if ($addwhere!='') {
				 $this->dt->where($addwhere);
			} 
			$query = $this->dt->get();
			return $query->getResult();
		}
	
	public function count_filtered_rekaprajal($tbl,$column_search,$column_order,$order,$addwhere){
		
			$this->_dt_query_rekaprajal($tbl,$column_search,$column_order,$order);
			if ($addwhere!='') {
				$this->dt->where($addwhere);
			}
			return $this->dt->countAllResults();
		}
		
	public function count_all_rekaprajal($tbl,$addwhere){
			$this->builder = $this->db->table($tbl);
			$this->builder->select('a.*,b.FIRSTNAME,b.LASTNAME,c.NAMA as klinik,d.NAMA as carabayar,e.NAMA_TARIF,f.NAMA as namapasien,g.NAMA as namakelompok,f.NOMR,f.JENISKELAMIN');
			$this->builder->join('employees b', 'b.ID = a.CREATED_BY','left');
			$this->builder->join('m_poly c', 'c.ID = a.KDPOLY','left');
			$this->builder->join('m_carabayar d', 'd.ID = a.CARABAYAR','left');
			$this->builder->join('v_tarif_aktif e', 'e.ID = a.IDTARIF','left');
			$this->builder->join('m_kelompok_tarif g', 'g.ID = e.ID_KELOMPOK','left');
			$this->builder->join('m_pasien f', 'f.ID = a.IDXPASIEN','left');
			$this->builder->whereIn('a.JENIS_LAYANAN', [2,3]);

			if ( trim($this->request->getPost( 'petugas' )) != '' ) {
				$this->builder->where( " a.CREATED_BY= '" .trim( $this->request->getPost('petugas')) . "' " );
			}

			if ( trim($this->request->getPost( 'tgl1' )) != '' && trim($this->request->getPost( 'tgl2' )) != '' ) {
				$this->builder->where( " a.MULAI >= '" .date_saveto_db( trim( $this->request->getPost('tgl1')),1 ) . " 00:00:00' and a.MULAI <= '" .date_saveto_db( trim( $this->request->getPost('tgl2')),1 ) . " 23:59:59' " );
			}

			if ( trim($this->request->getPost( 'kelompoktarif' )) != '' ) {
				$this->builder->where( " g.ID= '" .trim( $this->request->getPost('kelompoktarif' )) . "' " );
			}

			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->builder->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
			}
	
			if ($addwhere!='') {
				$this->builder->where($addwhere);
			}
			  return $this->builder->countAllResults();
	}
	/* e: dt pembayaran rekap rajal */


	/* s: dt pembayaran rekap ranap */
	private function _dt_query_rekapranap($tbl,$column_search,$column_order,$order){
			$this->dt = $this->db->table($tbl);
			$this->dt->select('a.*,b.FIRSTNAME,b.LASTNAME,c.NAMA as kamar,d.NAMA as carabayar,e.NAMA_TARIF,e.ID_KELOMPOK,f.NAMA as namapasien,g.NAMA as namakelompok,f.NOMR,f.JENISKELAMIN,
			h.STATUSID as status_admisi,h.TGL_MASUKRS,h.TGL_KELUARRS');
			$this->dt->join('employees b', 'b.ID = a.CREATED_BY','left');
			$this->dt->join('m_ruang c', 'c.ID = a.IDRUANG','left');
			$this->dt->join('m_carabayar d', 'd.ID = a.CARABAYAR','left');
			$this->dt->join('v_tarif_aktif e', 'e.ID = a.IDTARIF','left');
			$this->dt->join('m_kelompok_tarif g', 'g.ID = e.ID_KELOMPOK','left');
			$this->dt->join('m_pasien f', 'f.ID = a.IDXPASIEN','left');
			$this->dt->join('t_admission h', 'h.IDXDAFTAR = a.IDXDAFTAR','left');
			$this->dt->whereIn('a.JENIS_LAYANAN', [4]);

			if ( trim($this->request->getPost( 'petugas' )) != '' ) {
				$this->dt->where( " a.CREATED_BY= '" .trim( $this->request->getPost('petugas')) . "' " );
			}

			if ( trim($this->request->getPost( 'tgl1' )) != '' && trim($this->request->getPost( 'tgl2' )) != '' ) {
				$this->dt->where( " a.MULAI >= '" .date_saveto_db( trim( $this->request->getPost('tgl1')),1 ) . " 00:00:00' and a.MULAI <= '" .date_saveto_db( trim( $this->request->getPost('tgl2')),1 ) . " 23:59:59' " );
			}

			if ( trim($this->request->getPost( 'kelompoktarif' )) != '' ) {
				$this->dt->where( " g.ID= '" .trim( $this->request->getPost('kelompoktarif' )) . "' " );
			}

			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->dt->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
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
	
	public function get_dt_rekapranap($tbl,$column_search,$column_order,$order,$addwhere=''){
			
			$this->_dt_query_rekapranap($tbl,$column_search,$column_order,$order);
			if($this->request->getPost('length') != -1)
				$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
			if ($addwhere!='') {
				 $this->dt->where($addwhere);
			} 
			$query = $this->dt->get();
			return $query->getResult();
		}
	
	public function count_filtered_rekapranap($tbl,$column_search,$column_order,$order,$addwhere){
		
			$this->_dt_query_rekapranap($tbl,$column_search,$column_order,$order);
			if ($addwhere!='') {
				$this->dt->where($addwhere);
			}
			return $this->dt->countAllResults();
		}
		
	public function count_all_rekapranap($tbl,$addwhere){
			$this->builder = $this->db->table($tbl);
			$this->builder->select('a.*,b.FIRSTNAME,b.LASTNAME,c.NAMA as kamar,d.NAMA as carabayar,e.NAMA_TARIF,e.ID_KELOMPOK,f.NAMA as namapasien,g.NAMA as namakelompok,f.NOMR,f.JENISKELAMIN,h.STATUSID as status_admisi,h.TGL_MASUKRS,h.TGL_KELUARRS');
			$this->builder->join('employees b', 'b.ID = a.CREATED_BY','left');
			$this->builder->join('m_ruang c', 'c.ID = a.IDRUANG','left');
			$this->builder->join('m_carabayar d', 'd.ID = a.CARABAYAR','left');
			$this->builder->join('v_tarif_aktif e', 'e.ID = a.IDTARIF','left');
			$this->builder->join('m_kelompok_tarif g', 'g.ID = e.ID_KELOMPOK','left');
			$this->builder->join('m_pasien f', 'f.ID = a.IDXPASIEN','left');
			$this->builder->join('t_admission h', 'h.IDXDAFTAR = a.IDXDAFTAR','left');
			$this->builder->whereIn('a.JENIS_LAYANAN', [4]);

			if ( trim($this->request->getPost( 'petugas' )) != '' ) {
				$this->builder->where( " a.CREATED_BY= '" .trim( $this->request->getPost('petugas')) . "' " );
			}

			if ( trim($this->request->getPost( 'tgl1' )) != '' && trim($this->request->getPost( 'tgl2' )) != '' ) {
				$this->builder->where( " a.MULAI >= '" .date_saveto_db( trim( $this->request->getPost('tgl1')),1 ) . " 00:00:00' and a.MULAI <= '" .date_saveto_db( trim( $this->request->getPost('tgl2')),1 ) . " 23:59:59' " );
			}

			if ( trim($this->request->getPost( 'kelompoktarif' )) != '' ) {
				$this->builder->where( " g.ID= '" .trim( $this->request->getPost('kelompoktarif' )) . "' " );
			}

			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->builder->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
			}
	
			if ($addwhere!='') {
				$this->builder->where($addwhere);
			}
			  return $this->builder->countAllResults();
	}
	/* e: dt pembayaran rekap ranap */


			/* s: dt laporan kegiatan laboratorium */
	private function _dt_query_lapkegiatanlab($tbl,$column_search,$column_order,$order){
		$seljenis = trim($this->request->getPost('jenis'));

			$this->dt = $this->db->table($tbl);

			$this->dt->select("
			a.*,
			b.NAMA_TARIF,
			c.NAMA as namapx,
			c.NOMR,
			c.ALAMAT,
			c.JENISKELAMIN,
			e.NAMA as carabayar,
			g.KELAS as kelasrawat,
			CASE 
					WHEN a.JENIS_LAYANAN = 4 THEN h.NAMA
					ELSE i.NAMA
			END as namaruang,
			j.LAYANAN as jenislayanan
			", false);

			$this->dt->join('m_tarif b','b.ID=a.KODEJASA','left');
			$this->dt->join('m_pasien c','c.ID=a.IDXPASIEN','left');
			$this->dt->join('jenis_layanan j','j.ID=a.JENIS_LAYANAN','left');

			$this->dt->join('t_admission d','d.IDXDAFTAR=a.IDXDAFTAR','left');
			$this->dt->join('t_pendaftaran f','f.IDXDAFTAR=a.IDXDAFTAR','left');

			$this->dt->join('m_ruang h','h.ID=d.IDRUANG','left');
			$this->dt->join('m_poly i','i.ID=f.KDPOLY','left');

			if ($seljenis == '4') {

					$this->dt->join('m_carabayar e','e.ID=d.KDCARABAYAR','left');
					$this->dt->join('m_kelas g','d.KELAS_RAWAT=g.ID','left');

					$this->dt->where('a.JENIS_LAYANAN',4);

			} elseif ($seljenis == '2' || $seljenis == '3') {

					$this->dt->join('m_carabayar e','e.ID=f.IDCARABAYAR','left');
					$this->dt->join('m_kelas g','f.KELAS_RAWAT=g.ID','left');

					$this->dt->whereIn('a.JENIS_LAYANAN',['2','3']);

			} else {

					$this->dt->join('m_carabayar e','e.ID = COALESCE(d.KDCARABAYAR,f.IDCARABAYAR)','left');
					$this->dt->join('m_kelas g','g.ID = COALESCE(d.KELAS_RAWAT,f.KELAS_RAWAT)','left');

			}

			if ( trim($this->request->getPost( 'bulan' )) != '') {
				$this->dt->where( " a.TGL_MULAI LIKE '" .trim( $this->request->getPost('bulan')) . "%' " );
			}

			if ( trim($this->request->getPost( 'jenis' )) != '' ) {
				$this->dt->where( " a.JENIS_LAYANAN='" .trim( $this->request->getPost('jenis' )) . "' " );
			}

			if ( trim($this->request->getPost( 'tarif' )) != '' ) {
				//$this->dt->whereIn( " b.KODEJASA",['".trim( $this->request->getPost('tarif' ))."'] ); 
				  $arr_tarif = explode(',', trim($this->request->getPost( 'tarif' )));
    			$this->dt->whereIn('a.KODEJASA', $arr_tarif);
			}


			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->dt->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
			}
		  	
				
			$i = 0;
		$searchVal = $this->request->getPost('search')['value'] ?? '';
		foreach ($column_search as $item){
			if(!empty($searchVal)){
				// ponytail: alias 'namaruang' (ekspresi CASE) tidak bisa dipakai di WHERE.
				// Cari ke kolom dasarnya: h.NAMA (m_ruang) atau i.NAMA (m_poly).
				if($item === 'namaruang'){
					if($i===0){
						$this->dt->groupStart();
						$this->dt->like('h.NAMA', $searchVal);
					}
					else{
						$this->dt->orLike('h.NAMA', $searchVal);
					}
					$this->dt->orLike('i.NAMA', $searchVal);
				}
				elseif($i===0){
					$this->dt->groupStart();
					$this->dt->like($item, $searchVal);
				}
				else{
					$this->dt->orLike($item, $searchVal);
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

	public function get_dt_lapkegiatanlab($tbl,$column_search,$column_order,$order,$addwhere=''){
			
			$this->_dt_query_lapkegiatanlab($tbl,$column_search,$column_order,$order);
			if($this->request->getPost('length') != -1)
				$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
			if ($addwhere!='') {
				 $this->dt->where($addwhere);
			} 
			$query = $this->dt->get();
			return $query->getResult();
		}
	
	public function count_filtered_lapkegiatanlab($tbl,$column_search,$column_order,$order,$addwhere){
		
			$this->_dt_query_lapkegiatanlab($tbl,$column_search,$column_order,$order);
			if ($addwhere!='') {
				$this->dt->where($addwhere);
			}
			return $this->dt->countAllResults();
	}
		
	public function count_all_lapkegiatanlab($tbl,$addwhere){
		 $seljenis = trim($this->request->getPost( 'jenis' ));
			$this->builder = $this->db->table($tbl);
					$this->builder->select("
			a.*,
			b.NAMA_TARIF,
			c.NAMA as namapx,
			c.NOMR,
			c.ALAMAT,
			c.JENISKELAMIN,
			e.NAMA as carabayar,
			g.KELAS as kelasrawat,
			CASE 
					WHEN a.JENIS_LAYANAN = 4 THEN h.NAMA
					ELSE i.NAMA
			END as namaruang,
			j.LAYANAN as jenislayanan
			", false);

			$this->builder->join('m_tarif b','b.ID=a.KODEJASA','left');
			$this->builder->join('m_pasien c','c.ID=a.IDXPASIEN','left');
			$this->builder->join('jenis_layanan j','j.ID=a.JENIS_LAYANAN','left');

			$this->builder->join('t_admission d','d.IDXDAFTAR=a.IDXDAFTAR','left');
			$this->builder->join('t_pendaftaran f','f.IDXDAFTAR=a.IDXDAFTAR','left');

			$this->builder->join('m_ruang h','h.ID=d.IDRUANG','left');
			$this->builder->join('m_poly i','i.ID=f.KDPOLY','left');

			if ($seljenis == '4') {

					$this->builder->join('m_carabayar e','e.ID=d.KDCARABAYAR','left');
					$this->builder->join('m_kelas g','d.KELAS_RAWAT=g.ID','left');

					$this->builder->where('a.JENIS_LAYANAN',4);

			} elseif ($seljenis == '2' || $seljenis == '3') {

					$this->builder->join('m_carabayar e','e.ID=f.IDCARABAYAR','left');
					$this->builder->join('m_kelas g','f.KELAS_RAWAT=g.ID','left');

					$this->builder->whereIn('a.JENIS_LAYANAN',['2','3']);

			} else {

					$this->builder->join('m_carabayar e','e.ID = COALESCE(d.KDCARABAYAR,f.IDCARABAYAR)','left');
					$this->builder->join('m_kelas g','g.ID = COALESCE(d.KELAS_RAWAT,f.KELAS_RAWAT)','left');

			}


				if ( trim($this->request->getPost( 'bulan' )) != '') {
				$this->builder->where( " a.TGL_MULAI LIKE '" .trim( $this->request->getPost('bulan')) . "%' " );
			}

			if ( trim($this->request->getPost( 'jenis' )) != '' ) {
				$this->builder->where( " a.JENIS_LAYANAN='" .trim( $this->request->getPost('jenis' )) . "' " );
			}

			if ( trim($this->request->getPost( 'tarif' )) != '' ) {
				//$this->builder->whereIn( " b.KODEJASA",['".trim( $this->request->getPost('tarif' ))."'] ); 
				  $arr_tarif = explode(',', trim($this->request->getPost( 'tarif' )));
    			$this->builder->whereIn('a.KODEJASA', $arr_tarif);
			}


			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->builder->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
			}
		  	
	
			if ($addwhere!='') {
				$this->builder->where($addwhere);
			}
			  return $this->builder->countAllResults();
	}
	/* e: dt laporan kegiatan laboratorium */

		/* s: dt laporan kegiatan patologi anatomi */
	private function _dt_query_lapkegiatanpa($tbl,$column_search,$column_order,$order){
		$seljenis = trim($this->request->getPost('jenis'));

			$this->dt = $this->db->table($tbl);

			$this->dt->select("
			a.*,
			b.NAMA_TARIF,
			c.NAMA as namapx,
			c.NOMR,
			c.ALAMAT,
			c.JENISKELAMIN,
			e.NAMA as carabayar,
			g.KELAS as kelasrawat,
			CASE 
					WHEN a.JENIS_LAYANAN = 4 THEN h.NAMA
					ELSE i.NAMA
			END as namaruang,
			j.LAYANAN as jenislayanan
			", false);

			$this->dt->join('m_tarif b','b.ID=a.KODEJASA','left');
			$this->dt->join('m_pasien c','c.ID=a.IDXPASIEN','left');
			$this->dt->join('jenis_layanan j','j.ID=a.JENIS_LAYANAN','left');

			$this->dt->join('t_admission d','d.IDXDAFTAR=a.IDXDAFTAR','left');
			$this->dt->join('t_pendaftaran f','f.IDXDAFTAR=a.IDXDAFTAR','left');

			$this->dt->join('m_ruang h','h.ID=d.IDRUANG','left');
			$this->dt->join('m_poly i','i.ID=f.KDPOLY','left');

			if ($seljenis == '4') {

					$this->dt->join('m_carabayar e','e.ID=d.KDCARABAYAR','left');
					$this->dt->join('m_kelas g','d.KELAS_RAWAT=g.ID','left');

					$this->dt->where('a.JENIS_LAYANAN',4);

			} elseif ($seljenis == '2' || $seljenis == '3') {

					$this->dt->join('m_carabayar e','e.ID=f.IDCARABAYAR','left');
					$this->dt->join('m_kelas g','f.KELAS_RAWAT=g.ID','left');

					$this->dt->whereIn('a.JENIS_LAYANAN',['2','3']);

			} else {

					$this->dt->join('m_carabayar e','e.ID = COALESCE(d.KDCARABAYAR,f.IDCARABAYAR)','left');
					$this->dt->join('m_kelas g','g.ID = COALESCE(d.KELAS_RAWAT,f.KELAS_RAWAT)','left');

			}

			if ( trim($this->request->getPost( 'bulan' )) != '') {
				$this->dt->where( " a.TGL_MULAI LIKE '" .trim( $this->request->getPost('bulan')) . "%' " );
			}

			if ( trim($this->request->getPost( 'jenis' )) != '' ) {
				$this->dt->where( " a.JENIS_LAYANAN='" .trim( $this->request->getPost('jenis' )) . "' " );
			}

			if ( trim($this->request->getPost( 'tarif' )) != '' ) {
				//$this->dt->whereIn( " b.KODEJASA",['".trim( $this->request->getPost('tarif' ))."'] ); 
				  $arr_tarif = explode(',', trim($this->request->getPost( 'tarif' )));
    			$this->dt->whereIn('a.KODEJASA', $arr_tarif);
			}


			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->dt->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
			}
		  	
				
			$i = 0;
		$searchVal = $this->request->getPost('search')['value'] ?? '';
		foreach ($column_search as $item){
			if(!empty($searchVal)){
				// ponytail: alias 'namaruang' (ekspresi CASE) tidak bisa dipakai di WHERE.
				// Cari ke kolom dasarnya: h.NAMA (m_ruang) atau i.NAMA (m_poly).
				if($item === 'namaruang'){
					if($i===0){
						$this->dt->groupStart();
						$this->dt->like('h.NAMA', $searchVal);
					}
					else{
						$this->dt->orLike('h.NAMA', $searchVal);
					}
					$this->dt->orLike('i.NAMA', $searchVal);
				}
				elseif($i===0){
					$this->dt->groupStart();
					$this->dt->like($item, $searchVal);
				}
				else{
					$this->dt->orLike($item, $searchVal);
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

	public function get_dt_lapkegiatanpa($tbl,$column_search,$column_order,$order,$addwhere=''){
			
			$this->_dt_query_lapkegiatanpa($tbl,$column_search,$column_order,$order);
			if($this->request->getPost('length') != -1)
				$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
			if ($addwhere!='') {
				 $this->dt->where($addwhere);
			} 
			$query = $this->dt->get();
			return $query->getResult();
		}
	
	public function count_filtered_lapkegiatanpa($tbl,$column_search,$column_order,$order,$addwhere){
		
			$this->_dt_query_lapkegiatanpa($tbl,$column_search,$column_order,$order);
			if ($addwhere!='') {
				$this->dt->where($addwhere);
			}
			return $this->dt->countAllResults();
		}
		
	public function count_all_lapkegiatanpa($tbl,$addwhere){
		 $seljenis = trim($this->request->getPost( 'jenis' ));
			$this->builder = $this->db->table($tbl);
					$this->builder->select("
			a.*,
			b.NAMA_TARIF,
			c.NAMA as namapx,
			c.NOMR,
			c.ALAMAT,
			c.JENISKELAMIN,
			e.NAMA as carabayar,
			g.KELAS as kelasrawat,
			CASE 
					WHEN a.JENIS_LAYANAN = 4 THEN h.NAMA
					ELSE i.NAMA
			END as namaruang,
			j.LAYANAN as jenislayanan
			", false);

			$this->builder->join('m_tarif b','b.ID=a.KODEJASA','left');
			$this->builder->join('m_pasien c','c.ID=a.IDXPASIEN','left');
			$this->builder->join('jenis_layanan j','j.ID=a.JENIS_LAYANAN','left');

			$this->builder->join('t_admission d','d.IDXDAFTAR=a.IDXDAFTAR','left');
			$this->builder->join('t_pendaftaran f','f.IDXDAFTAR=a.IDXDAFTAR','left');

			$this->builder->join('m_ruang h','h.ID=d.IDRUANG','left');
			$this->builder->join('m_poly i','i.ID=f.KDPOLY','left');

			if ($seljenis == '4') {

					$this->builder->join('m_carabayar e','e.ID=d.KDCARABAYAR','left');
					$this->builder->join('m_kelas g','d.KELAS_RAWAT=g.ID','left');

					$this->builder->where('a.JENIS_LAYANAN',4);

			} elseif ($seljenis == '2' || $seljenis == '3') {

					$this->builder->join('m_carabayar e','e.ID=f.IDCARABAYAR','left');
					$this->builder->join('m_kelas g','f.KELAS_RAWAT=g.ID','left');

					$this->builder->whereIn('a.JENIS_LAYANAN',['2','3']);

			} else {

					$this->builder->join('m_carabayar e','e.ID = COALESCE(d.KDCARABAYAR,f.IDCARABAYAR)','left');
					$this->builder->join('m_kelas g','g.ID = COALESCE(d.KELAS_RAWAT,f.KELAS_RAWAT)','left');

			}


				if ( trim($this->request->getPost( 'bulan' )) != '') {
				$this->builder->where( " a.TGL_MULAI LIKE '" .trim( $this->request->getPost('bulan')) . "%' " );
			}

			if ( trim($this->request->getPost( 'jenis' )) != '' ) {
				$this->builder->where( " a.JENIS_LAYANAN='" .trim( $this->request->getPost('jenis' )) . "' " );
			}

			if ( trim($this->request->getPost( 'tarif' )) != '' ) {
				//$this->builder->whereIn( " b.KODEJASA",['".trim( $this->request->getPost('tarif' ))."'] ); 
				  $arr_tarif = explode(',', trim($this->request->getPost( 'tarif' )));
    			$this->builder->whereIn('a.KODEJASA', $arr_tarif);
			}


			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->builder->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
			}
		  	
	
			if ($addwhere!='') {
				$this->builder->where($addwhere);
			}
			  return $this->builder->countAllResults();
	}
	/* e: dt laporan kegiatan patologi anatomi */

	/* s: dt laporan kegiatan radiologi */
	private function _dt_query_lapkegiatanrad($tbl,$column_search,$column_order,$order){
		$seljenis = trim($this->request->getPost('jenis'));

			$this->dt = $this->db->table($tbl);

			$this->dt->select("
			a.*,
			b.NAMA_TARIF,
			c.NAMA as namapx,
			c.NOMR,
			c.ALAMAT,
			c.JENISKELAMIN,
			e.NAMA as carabayar,
			g.KELAS as kelasrawat,
			CASE 
					WHEN a.JENIS_LAYANAN = 4 THEN h.NAMA
					ELSE i.NAMA
			END as namaruang,
			j.LAYANAN as jenislayanan
			", false);

			$this->dt->join('m_tarif b','b.ID=a.KODEJASA','left');
			$this->dt->join('m_pasien c','c.ID=a.IDXPASIEN','left');
			$this->dt->join('jenis_layanan j','j.ID=a.JENIS_LAYANAN','left');

			$this->dt->join('t_admission d','d.IDXDAFTAR=a.IDXDAFTAR','left');
			$this->dt->join('t_pendaftaran f','f.IDXDAFTAR=a.IDXDAFTAR','left');

			$this->dt->join('m_ruang h','h.ID=d.IDRUANG','left');
			$this->dt->join('m_poly i','i.ID=f.KDPOLY','left');

			if ($seljenis == '4') {

					$this->dt->join('m_carabayar e','e.ID=d.KDCARABAYAR','left');
					$this->dt->join('m_kelas g','d.KELAS_RAWAT=g.ID','left');

					$this->dt->where('a.JENIS_LAYANAN',4);

			} elseif ($seljenis == '2' || $seljenis == '3') {

					$this->dt->join('m_carabayar e','e.ID=f.IDCARABAYAR','left');
					$this->dt->join('m_kelas g','f.KELAS_RAWAT=g.ID','left');

					$this->dt->whereIn('a.JENIS_LAYANAN',['2','3']);

			} else {

					$this->dt->join('m_carabayar e','e.ID = COALESCE(d.KDCARABAYAR,f.IDCARABAYAR)','left');
					$this->dt->join('m_kelas g','g.ID = COALESCE(d.KELAS_RAWAT,f.KELAS_RAWAT)','left');

			}

			if ( trim($this->request->getPost( 'bulan' )) != '') {
				$this->dt->where( " a.TGL_MULAI LIKE '" .trim( $this->request->getPost('bulan')) . "%' " );
			}

			if ( trim($this->request->getPost( 'jenis' )) != '' ) {
				$this->dt->where( " a.JENIS_LAYANAN='" .trim( $this->request->getPost('jenis' )) . "' " );
			}

			if ( trim($this->request->getPost( 'tarif' )) != '' ) {
				//$this->dt->whereIn( " b.KODEJASA",['".trim( $this->request->getPost('tarif' ))."'] ); 
				  $arr_tarif = explode(',', trim($this->request->getPost( 'tarif' )));
    			$this->dt->whereIn('a.KODEJASA', $arr_tarif);
			}


			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->dt->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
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
	
	public function get_dt_lapkegiatanrad($tbl,$column_search,$column_order,$order,$addwhere=''){
			
			$this->_dt_query_lapkegiatanrad($tbl,$column_search,$column_order,$order);
			if($this->request->getPost('length') != -1)
				$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
			if ($addwhere!='') {
				 $this->dt->where($addwhere);
			} 
			$query = $this->dt->get();
			return $query->getResult();
		}
	
	public function count_filtered_lapkegiatanrad($tbl,$column_search,$column_order,$order,$addwhere){
		
			$this->_dt_query_lapkegiatanrad($tbl,$column_search,$column_order,$order);
			if ($addwhere!='') {
				$this->dt->where($addwhere);
			}
			return $this->dt->countAllResults();
		}
		
	public function count_all_lapkegiatanrad($tbl,$addwhere){
		 $seljenis = trim($this->request->getPost( 'jenis' ));
			$this->builder = $this->db->table($tbl);
					$this->builder->select("
			a.*,
			b.NAMA_TARIF,
			c.NAMA as namapx,
			c.NOMR,
			c.ALAMAT,
			c.JENISKELAMIN,
			e.NAMA as carabayar,
			g.KELAS as kelasrawat,
			CASE 
					WHEN a.JENIS_LAYANAN = 4 THEN h.NAMA
					ELSE i.NAMA
			END as namaruang,
			j.LAYANAN as jenislayanan
			", false);

			$this->builder->join('m_tarif b','b.ID=a.KODEJASA','left');
			$this->builder->join('m_pasien c','c.ID=a.IDXPASIEN','left');
			$this->builder->join('jenis_layanan j','j.ID=a.JENIS_LAYANAN','left');

			$this->builder->join('t_admission d','d.IDXDAFTAR=a.IDXDAFTAR','left');
			$this->builder->join('t_pendaftaran f','f.IDXDAFTAR=a.IDXDAFTAR','left');

			$this->builder->join('m_ruang h','h.ID=d.IDRUANG','left');
			$this->builder->join('m_poly i','i.ID=f.KDPOLY','left');

			if ($seljenis == '4') {

					$this->builder->join('m_carabayar e','e.ID=d.KDCARABAYAR','left');
					$this->builder->join('m_kelas g','d.KELAS_RAWAT=g.ID','left');

					$this->builder->where('a.JENIS_LAYANAN',4);

			} elseif ($seljenis == '2' || $seljenis == '3') {

					$this->builder->join('m_carabayar e','e.ID=f.IDCARABAYAR','left');
					$this->builder->join('m_kelas g','f.KELAS_RAWAT=g.ID','left');

					$this->builder->whereIn('a.JENIS_LAYANAN',['2','3']);

			} else {

					$this->builder->join('m_carabayar e','e.ID = COALESCE(d.KDCARABAYAR,f.IDCARABAYAR)','left');
					$this->builder->join('m_kelas g','g.ID = COALESCE(d.KELAS_RAWAT,f.KELAS_RAWAT)','left');

			}


				if ( trim($this->request->getPost( 'bulan' )) != '') {
				$this->builder->where( " a.TGL_MULAI LIKE '" .trim( $this->request->getPost('bulan')) . "%' " );
			}

			if ( trim($this->request->getPost( 'jenis' )) != '' ) {
				$this->builder->where( " a.JENIS_LAYANAN='" .trim( $this->request->getPost('jenis' )) . "' " );
			}

			if ( trim($this->request->getPost( 'tarif' )) != '' ) {
				//$this->builder->whereIn( " b.KODEJASA",['".trim( $this->request->getPost('tarif' ))."'] ); 
				  $arr_tarif = explode(',', trim($this->request->getPost( 'tarif' )));
    			$this->builder->whereIn('a.KODEJASA', $arr_tarif);
			}


			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->builder->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
			}
		  	
	
			if ($addwhere!='') {
				$this->builder->where($addwhere);
			}
			  return $this->builder->countAllResults();
	}
	/* e: dt laporan kegiatan radiologi */

			/* s: dt laporan kegiatan  layanan all */
	private function _dt_query_lapkegiatanlayanan($tbl,$column_search,$column_order,$order){
		$seljenis= trim($this->request->getPost('jenis'));

			$this->dt = $this->db->table($tbl);

			$this->dt->select("
			a.*,
			b.NAMA_TARIF,
			k.NAMA as namakelompok,
			c.NAMA as namapx,
			c.NOMR,
			c.ALAMAT,
			c.JENISKELAMIN,
			e.NAMA as carabayar,
			g.KELAS as kelasrawat,
			CASE 
					WHEN a.JENIS_LAYANAN = 4 THEN h.NAMA
					ELSE i.NAMA
			END as namaruang,
			j.LAYANAN as jenislayanan
			", false);

			$this->dt->join('m_tarif b','b.ID=a.IDTARIF','left');
			$this->dt->join('m_kelompok_tarif k','k.ID=b.ID_KELOMPOK','left');
			$this->dt->join('m_pasien c','c.ID=a.IDXPASIEN','left');
			$this->dt->join('jenis_layanan j','j.ID=a.JENIS_LAYANAN','left');

			$this->dt->join('t_admission d','d.IDXDAFTAR=a.IDXDAFTAR','left');
			$this->dt->join('t_pendaftaran f','f.IDXDAFTAR=a.IDXDAFTAR','left');

			$this->dt->join('m_ruang h','h.ID=d.IDRUANG','left');
			$this->dt->join('m_poly i','i.ID=f.KDPOLY','left');

			if ($seljenis == '4') {

					$this->dt->join('m_carabayar e','e.ID=d.KDCARABAYAR','left');
					$this->dt->join('m_kelas g','d.KELAS_RAWAT=g.ID','left');

					$this->dt->where('a.JENIS_LAYANAN',4);

			} elseif ($seljenis == '2' || $seljenis == '3') {

					$this->dt->join('m_carabayar e','e.ID=f.IDCARABAYAR','left');
					$this->dt->join('m_kelas g','f.KELAS_RAWAT=g.ID','left');

					$this->dt->whereIn('a.JENIS_LAYANAN',['2','3']);

			} else {

					$this->dt->join('m_carabayar e','e.ID = COALESCE(d.KDCARABAYAR,f.IDCARABAYAR)','left');
					$this->dt->join('m_kelas g','g.ID = COALESCE(d.KELAS_RAWAT,f.KELAS_RAWAT)','left');

			}

			if ( trim($this->request->getPost( 'bulan' )) != '') {
				$this->dt->where( " a.MULAI LIKE '" .trim( $this->request->getPost('bulan')) . "%' " );
			}

			if ( trim($this->request->getPost( 'jenis' )) != '' ) {
				$this->dt->where( " a.JENIS_LAYANAN='" .trim( $this->request->getPost('jenis' )) . "' " );
			}

			if ( trim($this->request->getPost( 'kelompok' )) != '' ) {
				  $arr_tarif = explode(',', trim($this->request->getPost( 'kelompok' )));
    			$this->dt->whereIn('b.ID_KELOMPOK', $arr_tarif);
			}


			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->dt->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
			}
		  	
				
			$i = 0;
		$searchVal = $this->request->getPost('search')['value'] ?? '';
		foreach ($column_search as $item){
			if(!empty($searchVal)){
				// ponytail: alias 'namaruang' (ekspresi CASE) tidak bisa dipakai di WHERE.
				// Cari ke kolom dasarnya: h.NAMA (m_ruang) atau i.NAMA (m_poly).
				if($item === 'namaruang'){
					if($i===0){
						$this->dt->groupStart();
						$this->dt->like('h.NAMA', $searchVal);
					}
					else{
						$this->dt->orLike('h.NAMA', $searchVal);
					}
					$this->dt->orLike('i.NAMA', $searchVal);
				}
				elseif($i===0){
					$this->dt->groupStart();
					$this->dt->like($item, $searchVal);
				}
				else{
					$this->dt->orLike($item, $searchVal);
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

	public function get_dt_lapkegiatanlayanan($tbl,$column_search,$column_order,$order,$addwhere=''){
			
			$this->_dt_query_lapkegiatanlayanan($tbl,$column_search,$column_order,$order);
			if($this->request->getPost('length') != -1)
				$this->dt->limit($this->request->getPost('length'), $this->request->getPost('start'));
			if ($addwhere!='') {
				 $this->dt->where($addwhere);
			} 
			$query = $this->dt->get();
			return $query->getResult();
		}
	
	public function count_filtered_lapkegiatanlayanan($tbl,$column_search,$column_order,$order,$addwhere){
		
			$this->_dt_query_lapkegiatanlayanan($tbl,$column_search,$column_order,$order);
			if ($addwhere!='') {
				$this->dt->where($addwhere);
			}
			return $this->dt->countAllResults();
		}
		
	public function count_all_lapkegiatanlayanan($tbl,$addwhere){
		 $seljenis = trim($this->request->getPost( 'jenis' ));
			$this->builder = $this->db->table($tbl);
					$this->builder->select("
			a.*,
			b.NAMA_TARIF,
			k.NAMA as namakelompok,
			c.NAMA as namapx,
			c.NOMR,
			c.ALAMAT,
			c.JENISKELAMIN,
			e.NAMA as carabayar,
			g.KELAS as kelasrawat,
			CASE 
					WHEN a.JENIS_LAYANAN = 4 THEN h.NAMA
					ELSE i.NAMA
			END as namaruang,
			j.LAYANAN as jenislayanan
			", false);

			$this->builder->join('m_tarif b','b.ID=a.IDTARIF','left');
			$this->builder->join('m_kelompok_tarif k','k.ID=b.ID_KELOMPOK','left');
			$this->builder->join('m_pasien c','c.ID=a.IDXPASIEN','left');
			$this->builder->join('jenis_layanan j','j.ID=a.JENIS_LAYANAN','left');

			$this->builder->join('t_admission d','d.IDXDAFTAR=a.IDXDAFTAR','left');
			$this->builder->join('t_pendaftaran f','f.IDXDAFTAR=a.IDXDAFTAR','left');

			$this->builder->join('m_ruang h','h.ID=d.IDRUANG','left');
			$this->builder->join('m_poly i','i.ID=f.KDPOLY','left');

			if ($seljenis == '4') {

					$this->builder->join('m_carabayar e','e.ID=d.KDCARABAYAR','left');
					$this->builder->join('m_kelas g','d.KELAS_RAWAT=g.ID','left');

					$this->builder->where('a.JENIS_LAYANAN',4);

			} elseif ($seljenis == '2' || $seljenis == '3') {

					$this->builder->join('m_carabayar e','e.ID=f.IDCARABAYAR','left');
					$this->builder->join('m_kelas g','f.KELAS_RAWAT=g.ID','left');

					$this->builder->whereIn('a.JENIS_LAYANAN',['2','3']);

			} else {

					$this->builder->join('m_carabayar e','e.ID = COALESCE(d.KDCARABAYAR,f.IDCARABAYAR)','left');
					$this->builder->join('m_kelas g','g.ID = COALESCE(d.KELAS_RAWAT,f.KELAS_RAWAT)','left');

			}


				if ( trim($this->request->getPost( 'bulan' )) != '') {
				$this->builder->where( " a.MULAI LIKE '" .trim( $this->request->getPost('bulan')) . "%' " );
			}

			if ( trim($this->request->getPost( 'jenis' )) != '' ) {
				$this->builder->where( " a.JENIS_LAYANAN='" .trim( $this->request->getPost('jenis' )) . "' " );
			}

			if ( trim($this->request->getPost( 'kelompok' )) != '' ) {
				  $arr_tarif = explode(',', trim($this->request->getPost( 'kelompok' )));
    			$this->builder->whereIn('b.ID_KELOMPOK', $arr_tarif);
			}


			if ( trim($this->request->getPost( 'penjamin' )) != '' ) {
				$this->builder->where( " a.CARABAYAR= '" .trim( $this->request->getPost('penjamin' )) . "' " );
			}
		  	
	
			if ($addwhere!='') {
				$this->builder->where($addwhere);
			}
			  return $this->builder->countAllResults();
	}
	/* e: dt laporan kegiatan layanan all */



}