<?php
/* Model farmasi */

namespace App\Models;

use App\Helpers\BpjsHelper;
use CodeIgniter\Model;

class Mfarmasi extends Model
{
	protected $request, $dbfarmasi, $helper, $db, $mantrean;
	public function __construct()
	{
		$this->request = \Config\Services::request();
		$this->dbfarmasi = db_connect('dbfarmasi');
		$this->helper = new BpjsHelper();
		$this->db = db_connect();
		$this->mantrean = new Mdt_antrian();
		helper('myref');
	}

	/**
	 * Kolom generated pada t_billing_obat. Tidak boleh ikut di INSERT/UPDATE.
	 */
	private const BILLING_OBAT_GENERATED = ['TOTAL_TAGIHAN'];

	//s: kategori barang
	public function qkategoribarang($id = 0)
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select * from f_kategori_barang order by ID ASC");
		} else {
			$q = $this->dbfarmasi->query("select * from f_kategori_barang where ID='" . $id . "' LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function kategoribarang_insert()
	{
		$fpost = $this->request->getPost();
		$data = array(
			'NAMA' => trim(@$fpost['txtnama']),
			'SINGKATAN' => trim(@$fpost['txtsingkatan'])
		);

		$builder = $this->dbfarmasi->table('f_kategori_barang');
		$builder->insert($data);
	}
	public function kategoribarang_upd($id)
	{
		$fpost = $this->request->getPost();
		$data = array(
			'NAMA' => trim(@$fpost['txtnama']),
			'SINGKATAN' => trim(@$fpost['txtsingkatan'])
		);

		$builder = $this->dbfarmasi->table('f_kategori_barang');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function kategoribarang_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);

		$builder = $this->dbfarmasi->table('f_kategori_barang');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: kategori barang

	//s: Golongan Obat
	public function qgolonganobat($id = 0)
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select * from f_golongan_obat order by ID ASC");
		} else {
			$q = $this->dbfarmasi->query("select * from f_golongan_obat where ID='" . $id . "' LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function golonganobat_insert()
	{
		$fpost = $this->request->getPost();
		$data = array(
			'NAMA_GOLONGAN' => trim(@$fpost['txtnama']),
			'DESKRIPSI' => trim(@$fpost['txtdeskripsi']),
		);

		$builder = $this->dbfarmasi->table('f_golongan_obat');
		$builder->insert($data);
	}
	public function golonganobat_upd($id)
	{
		$fpost = $this->request->getPost();
		$data = array(
			'NAMA_GOLONGAN' => trim(@$fpost['txtnama']),
			'DESKRIPSI' => trim(@$fpost['txtdeskripsi']),
		);

		$builder = $this->dbfarmasi->table('f_golongan_obat');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function golonganobat_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);

		$builder = $this->dbfarmasi->table('f_golongan_obat');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: kategori barang

	//s: produsen obat
	public function qprodusenobat($id = 0)
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select * from f_produsen where STATUSID=1 order by NAMA_PRODUSEN ASC");
		} else {
			$q = $this->dbfarmasi->query("select * from f_produsen where ID='" . $id . "' AND STATUSID=1 LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function produsenobat_insert()
	{
		$fpost = $this->request->getPost();
		$data = array(
			'NAMA_PRODUSEN' => trim(@$fpost['txtnama']),
			'PT' => trim(@$fpost['txtpt'])
		);

		$builder = $this->dbfarmasi->table('f_produsen');
		$builder->insert($data);
	}
	public function produsenobat_upd($id)
	{
		$fpost = $this->request->getPost();
		$data = array(
			'NAMA_PRODUSEN' => trim(@$fpost['txtnama']),
			'PT' => trim(@$fpost['txtpt'])
		);

		$builder = $this->dbfarmasi->table('f_produsen');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function produsenobat_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);

		$builder = $this->dbfarmasi->table('f_produsen');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: produsen obat

	//s: jenis barang
	public function qjenisbarang($id = 0)
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select * from f_jenis_barang where STATUSID=1 order by SATUAN ASC");
		} else {
			$q = $this->dbfarmasi->query("select * from f_jenis_barang where ID='" . $id . "' AND  STATUSID=1 LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function jenisbarang_insert()
	{
		$fpost = $this->request->getPost();
		$data = array(
			'SATUAN' => trim(@$fpost['txtsatuan']),
			'JENIS' => trim(@$fpost['seljenis_barang']),
			'DESKRIPSI' => trim(@$fpost['txtdeskripsi']),
			'STATUSID' => 1
		);

		$builder = $this->dbfarmasi->table('f_jenis_barang');
		$builder->insert($data);
	}
	public function jenisbarang_upd($id)
	{
		$fpost = $this->request->getPost();
		$data = array(
			'SATUAN' => trim(@$fpost['txtsatuan']),
			'JENIS' => trim(@$fpost['seljenis_barang']),
			'DESKRIPSI' => trim(@$fpost['txtdeskripsi'])
		);

		$builder = $this->dbfarmasi->table('f_jenis_barang');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function jenisbarang_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);

		$builder = $this->dbfarmasi->table('f_jenis_barang');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: jenis_barang

	public function qvolumebarang($id = 0)
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select * from f_volume_barang where STATUSID=1 order by ID ASC");
		} else {
			$q = $this->dbfarmasi->query("select * from f_volume_barang where ID='" . $id . "' AND  STATUSID=1 LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function volume_insert()
	{
		$fpost = $this->request->getPost();
		$data = array(
			'NAMA_VOLUME' => trim(@$fpost['txtvolume']),
			'KETERANGAN' => trim(@$fpost['txtdeskripsi']),
			'STATUSID' => 1
		);

		$builder = $this->dbfarmasi->table('f_volume_barang');
		$builder->insert($data);
	}
	public function volume_upd($id)
	{
		$fpost = $this->request->getPost();
		$data = array(
			'NAMA_VOLUME' => trim(@$fpost['txtvolume']),
			'KETERANGAN' => trim(@$fpost['txtdeskripsi'])
		);

		$builder = $this->dbfarmasi->table('f_volume_barang');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function volume_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);

		$builder = $this->dbfarmasi->table('f_volume_barang');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function qcarabayar($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_carabayar where STATUSID=1 order by ID ASC");
		} else {
			$q = $this->db->query("select * from m_carabayar where ID='" . $id . "' AND  STATUSID=1 LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}

	//s: satuan
	public function qsatuan_obat($id = 0)
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select * from f_satuan_obat where STATUSID=1 order by SATUAN ASC");
		} else {
			$q = $this->dbfarmasi->query("select * from f_satuan_obat where ID='" . $id . "' AND  STATUSID=1 LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function satuanobat_insert()
	{
		$data = array(
			'SATUAN' => trim($this->request->getPost('txtnama')),
			'DESKRIPSI' => trim($this->request->getPost('txtdeskripsi')),
			'STATUSID' => 1
		);

		$builder = $this->dbfarmasi->table('f_satuan_obat');
		$builder->insert($data);
	}
	public function satuanobat_upd($id)
	{
		$data = array(
			'SATUAN' => trim($this->request->getPost('txtnama')),
			'DESKRIPSI' => trim($this->request->getPost('txtdeskripsi'))
		);

		$builder = $this->dbfarmasi->table('f_satuan_obat');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function satuanobat_del($id)
	{
		$data = array(
			'STATUSID' => 0
		);

		$builder = $this->dbfarmasi->table('f_satuan_obat');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: satuan

	//s: group obat
	public function qgroup_obat($id = 0)
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select * from f_group_obat where STATUSID=1 order by SATUAN ASC");
		} else {
			$q = $this->dbfarmasi->query("select * from f_group_obat where ID='" . $id . "' AND  STATUSID=1 LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function groupobat_insert()
	{
		$data = array(
			'SATUAN' => trim($this->request->getPost('txtnama')),
			'DESKRIPSI' => trim($this->request->getPost('txtdeskripsi')),
			'STATUSID' => 1
		);

		$builder = $this->dbfarmasi->table('f_group_obat');
		$builder->insert($data);
	}
	public function groupobat_upd($id)
	{
		$data = array(
			'SATUAN' => trim($this->request->getPost('txtnama')),
			'DESKRIPSI' => trim($this->request->getPost('txtdeskripsi'))
		);

		$builder = $this->dbfarmasi->table('f_group_obat');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function groupobat_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);

		$builder = $this->dbfarmasi->table('f_group_obat');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: group_obat

	//s: depo
	public function qdepo($id = 0)
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select * from f_depo where STATUSID=1 order by NAMA ASC");
		} else {
			$q = $this->dbfarmasi->query("select * from f_depo where ID='" . $id . "' AND  STATUSID=1 LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function qdepo_where($where = '')
	{
		$q = $this->dbfarmasi->query("select * from f_depo where STATUSID=1 " . $where . " order by JENIS ASC");
		return $q;
		$q->freeResult();
	}
	public function depo_insert()
	{
		$data = array(
			'NAMA' => trim($this->request->getPost('txtnama')),
			'DESKRIPSI' => trim($this->request->getPost('txtdeskripsi')),
			'JENIS' => trim($this->request->getPost('seljenis')),
			'UNIT' => trim($this->request->getPost('selunit')),
			'IDDEPT' => trim($this->request->getPost('selparent')),
			'CREATED_DATE' => datenow(),
			'CREATED_BY' => session()->get('idp'),
			'STATUSID' => 1
		);

		$builder = $this->dbfarmasi->table('f_depo');
		$builder->insert($data);
	}
	public function depo_upd($id)
	{
		$data = array(
			'NAMA' => trim($this->request->getPost('txtnama')),
			'DESKRIPSI' => trim($this->request->getPost('txtdeskripsi')),
			'JENIS' => trim($this->request->getPost('seljenis')),
			'UNIT' => trim($this->request->getPost('selunit')),
			'IDDEPT' => trim($this->request->getPost('selparent')),
			'MOD_DATE' => datenow(),
			'MOD_BY' => session()->get('idp'),
		);

		$builder = $this->dbfarmasi->table('f_depo');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function depo_del($id)
	{
		$data = array(
			'MOD_DATE' => datenow(),
			'MOD_BY' => session()->get('idp'),
			'STATUSID' => 0,
		);

		$builder = $this->dbfarmasi->table('f_depo');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: depo

	//s: supplier
	public function qsupplier($id = 0, $arr_data = [])
	{
		if ($id == 0) {
			if (!empty($arr_data)) {
				$ids = implode(",", array_map('intval', $arr_data));
				$q = $this->dbfarmasi->query("SELECT * FROM f_supplier WHERE STATUSID=1 AND ID IN ($ids) ORDER BY NAMA ASC");
			} else {
				$q = $this->dbfarmasi->query("select * from f_supplier where STATUSID=1 order by NAMA ASC");
			}
		} else {
			$q = $this->dbfarmasi->query("select * from f_supplier where ID='" . $id . "' AND  STATUSID=1 LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function supplier_insert()
	{
		$fpost = $this->request->getPost();
		$type = trim($fpost['seljenis_supplier']);
		$row = $this->dbfarmasi->query(
			"SELECT MAX(CAST(SUBSTR(KODE, 4) AS UNSIGNED)) AS max_angka
			FROM f_supplier
			WHERE `TYPE` = ? FOR UPDATE",
			[$type]
		)->getRow();
		$maxAngka = $row->max_angka ?? 0;
		$kodeBaru = $type . str_pad($maxAngka + 1, 4, '0', STR_PAD_LEFT);
		$data = array(
			'KODE' => empty($type) ? null : $kodeBaru,
			'NAMA' => trim($fpost['txtnama']),
			'KONTAK' => trim($fpost['txtkontak']),
			'NOREK' => trim(@$fpost['txtnorek']),
			'NAMA_BANK' => trim(@$fpost['txtnama_bank']),
			'ALAMAT' => trim($fpost['txtalamat']),
			'NOTELP1' => trim($fpost['txtnotelp1']),
			'NOTELP2' => trim(@$fpost['txtnotelp2']),
			'FAX' => trim(@$fpost['txtfax']),
			'NPWP' => trim($fpost['txtnpwp']),
			'INCLUDEPPN' => trim($fpost['selincludeppn'] ?? 0),
			'TYPE' => $type,
			'CREATED_DATE' => datenow(),
			'CREATED_BY' => session()->get('idp'),
			'STATUSID' => 1
		);
		$builder = $this->dbfarmasi->table('f_supplier');
		$builder->insert($data);
	}
	public function supplier_upd($id)
	{
		$fpost = $this->request->getPost();
		$type = trim($fpost['seljenis_supplier']);
		$supplier = $this->dbfarmasi->table('f_supplier')->where('ID', $id)->get()->getRow();
		if ($supplier->TYPE != $type) {
			$row = $this->dbfarmasi->query(
				"SELECT MAX(CAST(SUBSTR(KODE, 4) AS UNSIGNED)) AS max_angka 
				FROM f_supplier
				WHERE `TYPE` = ? FOR UPDATE",
				[$type]
			)->getRow();
			$maxAngka = $row->max_angka ?? 0;
			$kodeBaru = $type . str_pad($maxAngka + 1, 4, '0', STR_PAD_LEFT);
		} else {
			$kodeBaru = $supplier->KODE;
		}
		$data = array(
			'KODE' => empty($type) ? null : $kodeBaru,
			'NAMA' => trim($fpost['txtnama']),
			'KONTAK' => trim($fpost['txtkontak']),
			'NOREK' => trim(@$fpost['txtnorek']),
			'NAMA_BANK' => trim(@$fpost['txtnama_bank']),
			'ALAMAT' => trim($fpost['txtalamat']),
			'NOTELP1' => trim($fpost['txtnotelp1']),
			'NOTELP2' => trim(@$fpost['txtnotelp2']),
			'FAX' => trim(@$fpost['txtfax']),
			'NPWP' => trim($fpost['txtnpwp']),
			'INCLUDEPPN' => trim($fpost['selincludeppn'] ?? 0),
			'MOD_DATE' => datenow(),
			'MOD_BY' => session()->get('idp'),
			'TYPE' => $type
		);
		$builder = $this->dbfarmasi->table('f_supplier');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function supplier_del($id)
	{
		$data = array(
			'STATUSID' => 0,
			'MOD_DATE' => datenow(),
			'MOD_BY' => session()->get('idp'),
		);

		$builder = $this->dbfarmasi->table('f_supplier');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: supplier

	//s: kelompok terapi
	public function qkelompok_terapi_obat($id = 0)
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select * from f_kelompok_terapi_obat where STATUSID=1 order by NAMA ASC");
		} else {
			$q = $this->dbfarmasi->query("select * from f_kelompok_terapi_obat where ID='" . $id . "' AND  STATUSID=1 LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function kelompok_terapi_insert()
	{
		$data = array(
			'NAMA' => trim($this->request->getPost('txtnama')),
			'DESKRIPSI' => trim($this->request->getPost('txtdeskripsi')),
			'STATUSID' => 1
		);
		$builder = $this->dbfarmasi->table('f_kelompok_terapi_obat');
		$builder->insert($data);
	}
	public function kelompok_terapi_upd($id)
	{
		$data = array(
			'NAMA' => trim($this->request->getPost('txtnama')),
			'DESKRIPSI' => trim($this->request->getPost('txtdeskripsi'))
		);

		$builder = $this->dbfarmasi->table('f_kelompok_terapi_obat');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function kelompok_terapi_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);
		$builder = $this->dbfarmasi->table('f_kelompok_terapi_obat');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: kelompok terapi

	//s: signa
	public function qsigna($id = 0)
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select * from f_signa order by ID ASC");
		} else {
			$q = $this->dbfarmasi->query("select * from f_signa where ID='" . $id . "' LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function signa_insert()
	{
		$fpost = $this->request->getPost();
		$data = array(
			'NAMA' => trim(@$fpost['txtnama']),
			'JUMLAH' => trim(@$fpost['txtjumlah']),
			'KETERANGAN' => trim(@$fpost['txtketerangan'])
		);

		$builder = $this->dbfarmasi->table('f_signa');
		$builder->insert($data);
	}
	public function signa_upd($id)
	{
		$fpost = $this->request->getPost();
		$data = array(
			'NAMA' => trim(@$fpost['txtnama']),
			'JUMLAH' => trim(@$fpost['txtjumlah']),
			'KETERANGAN' => trim(@$fpost['txtketerangan'])
		);

		$builder = $this->dbfarmasi->table('f_signa');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	public function signa_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);

		$builder = $this->dbfarmasi->table('f_signa');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: signa

	//s: obat
	public function qobat($id = 0, $addwhere = '')
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select a.*, b.ID as ID_PRODUSEN, b.NAMA_PRODUSEN, c.NAMA as NAMA_KATEGORI, d.NAMA_GOLONGAN
				from f_obat a left join f_produsen b on a.IDPROD = b.ID
				left join f_kategori_barang c on a.IDKATEGORI_BARANG = c.ID
				left join f_golongan_obat d on a.IDGOLONGAN = d.ID
				where a.STATUSID=1 " . $addwhere . " order by a.NAMA_OBAT ASC");
		} else {
			$q = $this->dbfarmasi->query("select a.*, b.ID as ID_PRODUSEN, b.NAMA_PRODUSEN, c.NAMA as NAMA_KATEGORI, d.NAMA_GOLONGAN
				from f_obat a left join f_produsen b on a.IDPROD = b.ID
				left join f_kategori_barang c on a.IDKATEGORI_BARANG = c.ID
				left join f_golongan_obat d on a.IDGOLONGAN = d.ID
				where a.ID='" . $id . "' and a.STATUSID=1 " . $addwhere . " LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function qobat_stokdepo($id = 0, $depo = 0, $addwhere = '')
	{
		$addwhere .= $id != 0 ? "AND a.ID='{$id}'" : "";
		$depowhere = $depo != 0 ? "AND e.IDDEPO='{$depo}'" : "";
		if ($id != 0 && $depo != 0) {
			$q = $this->dbfarmasi->query("select a.*, b.ID as ID_PRODUSEN, b.NAMA_PRODUSEN, c.NAMA as NAMA_KATEGORI, d.NAMA_GOLONGAN, f.NAMA, COALESCE(e.STOK, 0) as STOK, g.SATUAN as NAMA_SATUAN, h.SATUAN as NAMA_SATUAN_BESAR
				from f_obat a left join f_produsen b on a.IDPROD = b.ID
				left join f_kategori_barang c on a.IDKATEGORI_BARANG = c.ID
				left join f_golongan_obat d on a.IDGOLONGAN = d.ID
				left join f_depo_stok e on e.IDOBAT = a.ID {$depowhere}
				left join f_depo f on f.ID = e.IDDEPO
				left join f_satuan_obat g on a.SATUAN = g.ID
				left join f_satuan_obat h on a.SATUAN_BESAR = h.ID
				where a.STATUSID=1 {$addwhere} LIMIT 1");
		} else {
			$q = $this->dbfarmasi->query("select a.*, b.ID as ID_PRODUSEN, b.NAMA_PRODUSEN, c.NAMA as NAMA_KATEGORI, d.NAMA_GOLONGAN, f.NAMA, COALESCE(e.STOK, 0) as STOK, g.SATUAN as NAMA_SATUAN, h.SATUAN as NAMA_SATUAN_BESAR
				from f_obat a left join f_produsen b on a.IDPROD = b.ID
				left join f_kategori_barang c on a.IDKATEGORI_BARANG = c.ID
				left join f_golongan_obat d on a.IDGOLONGAN = d.ID
				left join f_depo_stok e on e.IDOBAT = a.ID  {$depowhere}
				left join f_depo f on f.ID = e.IDDEPO
				left join f_satuan_obat g on a.SATUAN = g.ID
				left join f_satuan_obat h on a.SATUAN_BESAR = h.ID
				where a.STATUSID=1 {$addwhere} order by a.NAMA_OBAT ASC");
		}
		return $q;
		$q->freeResult();
	}
	public function obat_insert()
	{
		try {
			$fpost = $this->request->getPost();
			$formularium = hand_checkbox($fpost['formulariumobat'] ?? []);
			$statusobat = hand_checkbox($fpost['statusobat'] ?? []);
			$peruntukan = hand_checkbox($fpost['peruntukanobat'] ?? []);
			$supplier = hand_checkbox($fpost['selsupplier'] ?? []);
			$zat = $fpost['nama_komposisi'] ?? [];
			$jumlah = $fpost['jml_komposisi'] ?? [];
			$satuan = $fpost['satuan_komposisi'] ?? [];
			$prod = trim($fpost['selprodusen']);
			$produsen = $this->qprodusenobat($prod)->getRowArray();
			$komposisi = $this->helper->hand_komposisi($zat, $jumlah, $satuan);
			$row = $this->dbfarmasi->query(
				"SELECT MAX(CAST(SUBSTR(KODE_OBAT, 2) AS UNSIGNED)) AS max_angka FROM f_obat"
			)->getRowArray();
			$angka   = (int)($row['max_angka'] ?? 0);
			$angka  += 1;
			$newKode = 'F' . str_pad($angka, 5, '0', STR_PAD_LEFT);
			$data = array(
				'KODE_OBAT' => trim($fpost['txtkode']) == '' ? $newKode : trim($fpost['txtkode']),
				'NAMA_OBAT' => trim($fpost['txtnama']),
				'BARANG_PROD' => !empty($produsen['NAMA_PRODUSEN']) ? trim($fpost['txtnama']) . ' - ' . $produsen['NAMA_PRODUSEN'] : trim($fpost['txtnama']),
				'MINSTOK' => trim($fpost['txtminstok']),
				'MAXSTOK' => trim($fpost['txtmaxstok']),
				'IDKATEGORI_BARANG' => trim($fpost['selkategoribarang']),
				'IDJENIS' => trim($fpost['seljenisobat']),
				'IDGOLONGAN' => trim($fpost['selgolonganobat']),
				'IDKELOMPOK_TERAPI' => trim($fpost['selkelompokterapiobat']),
				'KATEGORI_PARETO' => trim($fpost['selpareto']),
				'IDBENTUK' => trim($fpost['selbentukobat']),
				'IDPROD' => $prod,
				'IDASAL_BARANG' => trim($fpost['selasalbarang']),
				'SATUAN_BESAR' => trim($fpost['selsatuanbesar']),
				'SATUAN' => trim($fpost['selsatuan']),
				'ISI_SATUAN' => trim($fpost['txtisisatuan']),
				'SATUAN_VOLUME' => trim($fpost['selsatuanvolume']),
				'VOLUME' => trim($fpost['txtvolume']),
				'KETERANGAN' => trim(@$fpost['txtketerangan']),
				'FORMULARIUM' => $formularium,
				'STATUS_OBAT' => $statusobat,
				'PERUNTUKAN' => $peruntukan,
				'HET' => trim($fpost['txthet']),
				'IDSUPPLIER' => $supplier,
				'KOMPOSISI' => $komposisi,
				'IS_REPACKING' => isset($fpost['chkIsRepacking']) ? 1 : 0,
				'CREATED_BY' => session()->get('idp'),
				'CREATED_DATE' => datenow(),
				'STATUSID' => 1
			);

			$insert = $this->dbfarmasi->table('f_obat')->insert($data);
			if ($insert == false) throw new \Exception("Data obat gagal disimpan");

			return [
				'status' => true,
				'message' => 'Data berhasil disimpan.'
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'obat_insert()'
			];
		}
	}
	public function obat_upd($id)
	{
		try {
			$fpost = $this->request->getPost();
			$formularium = hand_checkbox($fpost['formulariumobat'] ?? []);
			$statusobat = hand_checkbox($fpost['statusobat'] ?? []);
			$peruntukan = hand_checkbox($fpost['peruntukanobat'] ?? []);
			$supplier = hand_checkbox($fpost['selsupplier'] ?? []);
			$zat = $fpost['nama_komposisi'];
			$jumlah = $fpost['jml_komposisi'];
			$satuan = $fpost['satuan_komposisi'];
			$prod = trim($fpost['selprodusen']);
			$produsen = $this->qprodusenobat($prod)->getRowArray();
			$komposisi = $this->helper->hand_komposisi($zat, $jumlah, $satuan);
			$row = $this->dbfarmasi->query(
				"SELECT MAX(CAST(SUBSTR(KODE_OBAT, 2) AS UNSIGNED)) AS max_angka FROM f_obat"
			)->getRowArray();

			$angka   = (int)($row['max_angka'] ?? 0);
			$angka  += 1;
			$newKode = 'F' . str_pad($angka, 5, '0', STR_PAD_LEFT);
			$data = array(
				'KODE_OBAT' => trim($fpost['txtkode']) == '' ? $newKode : trim($fpost['txtkode']),
				'NAMA_OBAT' => trim($fpost['txtnama']),
				'BARANG_PROD' => !empty($produsen['NAMA_PRODUSEN']) ? trim($fpost['txtnama']) . ' - ' . $produsen['NAMA_PRODUSEN'] : trim($fpost['txtnama']),
				'MINSTOK' => trim($fpost['txtminstok']),
				'MAXSTOK' => trim($fpost['txtmaxstok']),
				'IDKATEGORI_BARANG' => trim($fpost['selkategoribarang']),
				'IDJENIS' => trim($fpost['seljenisobat']),
				'IDGOLONGAN' => trim($fpost['selgolonganobat']),
				'IDKELOMPOK_TERAPI' => trim($fpost['selkelompokterapiobat']),
				'KATEGORI_PARETO' => trim($fpost['selpareto']),
				'IDBENTUK' => trim($fpost['selbentukobat']),
				'IDPROD' => $prod,
				'IDASAL_BARANG' => trim($fpost['selasalbarang']),
				'SATUAN_BESAR' => trim($fpost['selsatuanbesar']),
				'SATUAN' => trim($fpost['selsatuan']),
				'ISI_SATUAN' => trim($fpost['txtisisatuan']),
				'SATUAN_VOLUME' => trim($fpost['selsatuanvolume']),
				'VOLUME' => trim($fpost['txtvolume']),
				'KETERANGAN' => trim(@$fpost['txtketerangan']),
				'FORMULARIUM' => $formularium,
				'STATUS_OBAT' => $statusobat,
				'PERUNTUKAN' => $peruntukan,
				'HET' => trim($fpost['txthet']),
				'IDSUPPLIER' => $supplier,
				'KOMPOSISI' => $komposisi,
				'IS_REPACKING' => isset($fpost['chkIsRepacking']) ? 1 : 0,
				'MOD_BY' => session()->get('idp'),
				'MOD_DATE' => datenow(),
				'STATUSID' => 1
			);

			$update = $this->dbfarmasi->table('f_obat')->where('ID', $id)->update($data);
			if ($update === false) throw new \Exception("Gagal mengubah data");

			return [
				'status' => true,
				'message' => 'Data berhasil disimpan.'
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'obat_upd()'
			];
		}
	}
	public function obat_del($id)
	{
		$db = db_connect('dbfarmasi');
		try {
			$db->table('f_obat')->where('ID', $id)->update(['STATUSID' => 0]);
			if ($db->affectedRows() === 0) throw new \Exception("Gagal menghapus data atau data tidak berubah");

			return [
				'status' => true,
				'message' => 'Data berhasil dihapus.'
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'obat_upd()'
			];
		}
	}
	public function obat_active($id)
	{
		$db = db_connect('dbfarmasi');
		try {
			$db->table('f_obat')->where('ID', $id)->update(['STATUSID' => 1]);
			if ($db->affectedRows() === 0) throw new \Exception("Gagal mengaktifkan data atau data tidak berubah");

			return [
				'status' => true,
				'message' => 'Data berhasil diaktifkan.'
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'obat_active()'
			];
		}
	}
	//e: obat

	//s: detail obat
	public function detail_batchexpired($dataObat)
	{
		$batch = array();
		$expired = array();
		foreach ($dataObat as $index => $value) {
			$batArr = explode('#', $value['KODE_BATCH']);
			$expArr = explode('#', $value['EXPIRED_DATE']);
			if (!empty($batArr)) {
				foreach ($batArr as $key => $bat) {
					$batchList = $this->dbfarmasi->table('f_obat_detail')->where('ID', $bat)->get()->getRowArray();
					$nobatch = !empty($batchList) ? $batchList['BATCH_FAKTUR'] : '';
					$batch[$index][$key] = $nobatch;
					$expired[$index][$key] = !empty($expArr[$key]) ? date_empty_1970(dateformatindo($expArr[$key], 71)) : '';
				}
			} else {
				$batch[$index] = '';
				$expired[$index] = '';
			}
		}
		return ['batch' => $batch, 'expired' => $expired];
	}
	public function qdetail_obat($id = 0, $addwhere = '')
	{
		if ($id == 0) {
			$q = $this->dbfarmasi->query("select a.*, b.NAMA_OBAT, b.BARANG_PROD, b.STOK_ALL_DEPO, b.IDPROD as ID_PRODUSEN, c.NAMA_PRODUSEN, b.IDKATEGORI_BARANG as ID_KATEGORI, d.NAMA as NAMA_KATEGORI, b.IDGOLONGAN as ID_GOLONGAN, e.NAMA_GOLONGAN, f.NAMA as NAMA_SUPPLIER
				from f_obat_detail a left join f_obat b on a.IDOBAT=b.ID
				left join f_produsen c on b.IDPROD = c.ID
				left join f_kategori_barang d on b.IDKATEGORI_BARANG = d.ID
				left join f_golongan_obat e on b.IDGOLONGAN = e.ID
				left join f_supplier f on a.IDSUPPLIER = f.ID
				where a.STATUSID=1 " . $addwhere . " order by b.NAMA_OBAT ASC");
		} else {
			$q = $this->dbfarmasi->query("select a.*, b.NAMA_OBAT, b.BARANG_PROD, b.STOK_ALL_DEPO, b.IDPROD as ID_PRODUSEN, c.NAMA_PRODUSEN, b.IDKATEGORI_BARANG as ID_KATEGORI, d.NAMA as NAMA_KATEGORI, b.IDGOLONGAN as ID_GOLONGAN, e.NAMA_GOLONGAN, f.NAMA as NAMA_SUPPLIER
				from f_obat_detail a left join f_obat b on a.IDOBAT=b.ID
				left join f_produsen c on b.IDPROD = c.ID
				left join f_kategori_barang d on b.IDKATEGORI_BARANG = d.ID
				left join f_golongan_obat e on b.IDGOLONGAN = e.ID
				left join f_supplier f on a.IDSUPPLIER = f.ID
				where a.STATUSID=1 and a.ID='" . $id . "' " . $addwhere . " LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}
	public function detail_x_obat($idobat, $addwhere = '', $order = 'DESC')
	{
		$q = $this->dbfarmasi->query("select a.*, b.NAMA as depo, c.NAMA_OBAT, c.STOK_ALL_DEPO, c.HARGA_JUAL as HARGA, c.HARGA_JUAL_BPJS as HARGA_BPJS, c.PERUNTUKAN, c.KODE_OBAT, c.IDKATEGORI_BARANG
		from f_obat_detail a 
		left join f_depo b on a.IDDEPO=b.ID
		left join f_obat c on a.IDOBAT=c.ID
		where a.STATUSID=1 and a.IDOBAT='" . $idobat . "' " . $addwhere . " order by a.TGL_EXPIRED " . $order);
		return $q;
		$q->freeResult();
	}
	public function detail_obat_insert()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$fpost = $this->request->getPost();
			$idobat   = trim($fpost['txtIDOBAT'] ?? '');
			$supplier = $fpost['selsupplier'] ?? [];
			$supplier = is_array($supplier) ? $supplier : [$supplier];
			if (empty($idobat) || empty($fpost['txtstok']) || empty($fpost['seldepo'])) throw new \Exception("Field wajib tidak boleh kosong: ID Obat, Stok, atau Depo.");
			$stok 		= $this->helper->clearFormatAngka($fpost['txtstok']);
			$harga  	= $this->helper->clearFormatAngka(trim($fpost['txthargajual']));
			$hpp		= $this->helper->clearFormatAngka(trim($fpost['txthpp']));
			$hna		= $this->helper->clearFormatAngka(trim($fpost['txthna']));
			$hnabesar	= $this->helper->clearFormatAngka(trim($fpost['txthnabesar']));
			$diskon		= $this->helper->clearFormatAngka(trim($fpost['txtdiskon']));
			$margin		= $this->helper->clearFormatAngka(trim($fpost['txtmargin']));
			$marginBpjs = $this->helper->clearFormatAngka(trim($fpost['txtmarginbpjs'] ?? 20));
			$hargaBpjs  = $this->helper->clearFormatAngka(trim($fpost['txthargajualbpjs'] ?? 0));
			$ppn		= $this->helper->clearFormatAngka(trim($fpost['txtppn']));
			// Ambil batch terakhir
			$maxbatch = $db->table('f_obat_detail')
				->selectMax('NO_BATCH', 'batchmax')
				->where('IDOBAT', $idobat)
				->where('KODE_BATCH', 'ADD')
				->where('STATUSID', 1)
				->get()
				->getRow();
			$nobatch = (int)($maxbatch->batchmax ?? 0) + 1;
			$dataDetail = [
				'IDOBAT'      	=> $idobat,
				'KODE_BATCH'  	=> 'ADD',
				'NO_BATCH'    	=> $nobatch,
				'BATCH_FAKTUR'	=> $fpost['batchfaktur'] ?? null,
				'NO_FAKTUR'   	=> $fpost['nofaktur'] ?? null,
				'TGL_BELI'    	=> date_saveto_db($fpost['tglbeli'] ?? '', 1),
				'TGL_EXPIRED' 	=> date_saveto_db($fpost['tglexpired'] ?? '', 1),
				'IDDEPO'      	=> trim($fpost['seldepo'] ?? ''),
				'STOK'        	=> 0,
				'IDSUPPLIER'  	=> $supplier[0] ?? null,
				'HNA'         	=> $hna,
				'HNA_BESAR'   	=> $hnabesar,
				'DISKON'      	=> $diskon,
				'MARGIN'      	=> $margin,
				'MARGIN_BPJS' 	=> $marginBpjs,
				'PPN'         	=> $ppn,
				'HARGA_JUAL'  	=> $harga,
				'HARGA_JUAL_BPJS' => $hargaBpjs,
				'HPP'         	=> $hpp,
				'KETERANGAN'  	=> trim($fpost['txtketerangan'] ?? ''),
				'CREATED_BY'  	=> session()->get('idp'),
				'CREATED_DATE'	=> datenow(),
				'STATUSID'    	=> 1,
			];
			// Insert detail
			$insert = $db->table('f_obat_detail')->insert($dataDetail);
			if ($insert == false) throw new \Exception("Data obat detail gagal disimpan dengan obat id: " . $idobat);
			$batch[] 		= $db->insertID();
			$jumlahbatch[] 	= $stok;
			$expiredbatch[]	= date_saveto_db($fpost['tglexpired'] ?? '', 1);
			$mutasibatch[] 	= 1;

			$updateTambah = $this->updateTambahStokPenjualan($db, $batch, $jumlahbatch, $expiredbatch, $mutasibatch, 0, $fpost['seldepo'], $fpost['seldepo'], '');
			if ($updateTambah['status'] === false) {
				throw new \Exception($updateTambah['message']);
			}
			$this->updateMasterBeliMax($db, $idobat);
			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Data berhasil disimpan.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'detail_obat_insert()'
			];
		}
	}
	public function detail_obat_upd($id)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transStart();
		try {
			$fpost = $this->request->getPost();
			$obat = trim($fpost['txtIDOBAT'] ?? 0);
			$harga  	= $this->helper->clearFormatAngka(trim($fpost['txthargajual'] ?? 0));
			$hpp		= $this->helper->clearFormatAngka(trim($fpost['txthpp'] ?? 0));
			$hna		= $this->helper->clearFormatAngka(trim($fpost['txthna'] ?? 0));
			$hnabesar	= $this->helper->clearFormatAngka(trim($fpost['txthnabesar'] ?? 0));
			$diskon		= $this->helper->clearFormatAngka(trim($fpost['txtdiskon'] ?? 0));
			$margin		= $this->helper->clearFormatAngka(trim($fpost['txtmargin'] ?? 0));
			$marginBpjs = $this->helper->clearFormatAngka(trim($fpost['txtmarginbpjs'] ?? 20));
			$hargaBpjs  = $this->helper->clearFormatAngka(trim($fpost['txthargajualbpjs'] ?? 0));
			$ppn		= $this->helper->clearFormatAngka(trim($fpost['txtppn'] ?? 0));
			$data = [
				'IDSUPPLIER'  	=> $fpost['selsupplier'] ?? null,
				'BATCH_FAKTUR'	=> $fpost['batchfaktur'] ?? null,
				'NO_FAKTUR'   	=> $fpost['nofaktur'] ?? null,
				'TGL_BELI'    	=> date_saveto_db($fpost['tglbeli'] ?? '', 1),
				'TGL_EXPIRED' 	=> date_saveto_db($fpost['tglexpired'] ?? '', 1),
				'KETERANGAN'  	=> trim($fpost['txtketerangan'] ?? ''),
				'HNA'  		  	=> $hna,
				'HNA_BESAR'   	=> $hnabesar,
				'DISKON'  	  	=> $diskon,
				'MARGIN'  	  	=> $margin,
				'MARGIN_BPJS'  	=> $marginBpjs,
				'PPN'  		  	=> $ppn,
				'HARGA_JUAL'  	=> $harga,
				'HARGA_JUAL_BPJS' => $hargaBpjs,
				'HPP'  		  	=> $hpp,
			];
			// update detail obat
			$detailobat = $db->table('f_obat_detail');
			$update = $detailobat->where('ID', $id)->update($data);
			if ($update == false) throw new \Exception("Data obat detail dengan ID {$id} tidak ditemukan.");

			if (empty($obat)) {
				$existingDetail = $db->table('f_obat_detail')->where('ID', $id)->get()->getRow();
				$obat = $existingDetail->IDOBAT ?? 0;
			}
			$this->updateMasterBeliMax($db, $obat);

			$db->transCommit();

			return [
				'status' => true,
				'message' => "Obat berhasil di update"
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'detail_obat_upd()'
			];
		}
	}

	private function updateMasterBeliMax($db = null, $idobat = 0)
	{
		try {
			if (empty($idobat)) throw new \Exception("obat id is required.");
			if (!$db) throw new \Exception("Database connection is required.");

			// Ambil batch dengan tanggal beli (TGL_BELI) terbaru
			$latestBatch = $db->table('f_obat_detail')
				->where('IDOBAT', $idobat)
				->where('STATUSID', 1)
				->orderBy('TGL_BELI', 'DESC')
				->orderBy('ID', 'DESC')
				->get()
				->getRow();

			if ($latestBatch) {
				$dataMaster = [
					'HNA'             => $latestBatch->HNA,
					'HNA_BESAR'       => $latestBatch->HNA_BESAR,
					'DISKON'          => $latestBatch->DISKON,
					'HPP'             => $latestBatch->HPP,
					'HARGA_JUAL'      => $latestBatch->HARGA_JUAL,
					'HARGA_JUAL_BPJS' => $latestBatch->HARGA_JUAL_BPJS,
				];

				$db->table('f_obat')
					->where('ID', $idobat)
					->update($dataMaster);
			}
			return [
				'status' => true,
				'message' => 'Master obat berhasil di update.'
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'updateMasterBeliMax()'
			];
		}
	}

	public function detail_obat_clone($db, $batchs, $depo)
	{
		try {
			$insertedIdsGrouped  = [];
			$statusMutasiGrouped = [];
			foreach ($batchs as $batch) {
				$idList = explode('#', $batch);
				$insertedIdsRow  = [];
				$statusMutasiRow = [];
				foreach ($idList as $id) {
					$detail = $db->table('f_obat_detail')
						->where('ID', $id)
						->where('STATUSID', 1)
						->get()
						->getRow();
					if (!$detail) throw new \Exception("Data obat detail dengan ID {$id} tidak ditemukan.");
					$hasdetail = $db->table('f_obat_detail')
						->where([
							'IDOBAT' 		=> $detail->IDOBAT,
							'BATCH_FAKTUR' 	=> $detail->BATCH_FAKTUR,
							'NO_FAKTUR' 	=> $detail->NO_FAKTUR,
							'TGL_EXPIRED' 	=> $detail->TGL_EXPIRED,
							'IDSUPPLIER' 	=> $detail->IDSUPPLIER,
							'IDDEPO' 		=> $depo,
							'HNA' 			=> $detail->HNA,
							'HNA_BESAR' 	=> $detail->HNA_BESAR,
							'DISKON' 		=> $detail->DISKON,
							'MARGIN' 		=> $detail->MARGIN,
							'PPN' 			=> $detail->PPN,
							'HPP' 			=> $detail->HPP,
							'HARGA_JUAL' 	=> $detail->HARGA_JUAL,
							'STATUSID' 		=> 1
						])
						->get()
						->getRow();

					if ($hasdetail) {
						$newId = $hasdetail->ID;
					} else {
						// Ambil batch terakhir
						$maxbatch = $db->table('f_obat_detail')
							->selectMax('NO_BATCH', 'batchmax')
							->where('IDOBAT', $detail->IDOBAT)
							->where('KODE_BATCH', 'TRF')
							->where('STATUSID', 1)
							->get()
							->getRow();
						$nobatch = (int)($maxbatch->batchmax ?? 0) + 1;
						// Data baru hasil cloning
						$data = [
							'IDOBAT'       => $detail->IDOBAT,
							'KODE_BATCH'   => 'TRF',
							'NO_BATCH'     => $nobatch,
							'BATCH_FAKTUR' => $detail->BATCH_FAKTUR,
							'NO_FAKTUR'    => $detail->NO_FAKTUR,
							'TGL_BELI'     => $detail->TGL_BELI,
							'TGL_EXPIRED'  => $detail->TGL_EXPIRED,
							'IDDEPO'       => $depo,
							'STOK'         => 0,
							'IDSUPPLIER'   => $detail->IDSUPPLIER,
							'HNA'          => $detail->HNA,
							'HNA_BESAR'    => $detail->HNA_BESAR,
							'DISKON'       => $detail->DISKON,
							'MARGIN'       => $detail->MARGIN,
							'PPN'          => $detail->PPN,
							'HPP'          => $detail->HPP,
							'HARGA_JUAL'   => $detail->HARGA_JUAL,
							'KETERANGAN'   => $detail->KETERANGAN,
							'CREATED_DATE' => $detail->CREATED_DATE,
							'CREATED_BY'   => $detail->CREATED_BY,
							'STATUSID'     => 1
						];
						$insert = $db->table('f_obat_detail')->insert($data);
						if ($insert == false) throw new \Exception("Insert data obat detail gagal.");
						$newId = $db->insertID();
					}
					$insertedIdsRow[]  = $newId;
					$statusMutasiRow[] = '3';
				}
				$insertedIdsGrouped[]  = implode('#', $insertedIdsRow);
				$statusMutasiGrouped[] = implode('#', $statusMutasiRow);
			}
			return [
				'status' => true,
				'message' => 'Data berhasil disimpan.',
				'id' => $insertedIdsGrouped,
				'status_mutasi' => $statusMutasiGrouped
			];
		} catch (\Throwable $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'detail_obat_clone()'
			];
		}
	}
	public function detail_obat_po_insert($db, $kode, $no_faktur, $batch_faktur, $id_barang, $tgl_beli, $expired, $depo, $jumlah, $supplier, $hna, $hna_besar, $diskon, $margin, $marginBpjs, $ppn, $harga_jual, $hargaJualBpjs, $hpp, $keterangan)
	{
		try {
			$batch 			= [];
			$jumlahbatch	= [];
			$expiredbatch	= [];
			$mutasibatch	= [];
			$stokSetelahBatch = [];
			foreach ($id_barang as $index => $idobat) {
				$hasdetail = $db->table('f_obat_detail')
					->where([
						'IDOBAT' 		=> $idobat,
						'BATCH_FAKTUR' 	=> $batch_faktur[$index],
						'NO_FAKTUR' 	=> $no_faktur,
						'TGL_BELI'    	=> $tgl_beli,
						'TGL_EXPIRED' 	=> $expired[$index],
						'IDDEPO'      	=> $depo,
						'IDSUPPLIER'  	=> $supplier,
						'HNA'         	=> $hna[$index],
						'HNA_BESAR'   	=> $hna_besar[$index],
						'DISKON'      	=> $diskon[$index],
						'MARGIN'      	=> $margin[$index],
						'MARGIN_BPJS'  	=> $marginBpjs[$index],
						'PPN'         	=> $ppn[$index],
						'HARGA_JUAL'  	=> $harga_jual[$index],
						'HARGA_JUAL_BPJS' => $hargaJualBpjs[$index],
						'STATUSID' 		=> 1
					])
					->get()
					->getRow();
				if ($hasdetail) {
					$newId = $hasdetail->ID;
				} else {
					// Ambil batch terakhir
					$maxbatch = $db->table('f_obat_detail')
						->selectMax('NO_BATCH', 'batchmax')
						->where('IDOBAT', $idobat)
						->where('KODE_BATCH', 'PO')
						->where('STATUSID', 1)
						->get()
						->getRow();
					$nobatch = (int)($maxbatch->batchmax ?? 0) + 1;
					$dataDetail = [
						'IDOBAT'   		=> $idobat,
						'KODE_BATCH'  	=> 'PO',
						'NO_BATCH'    	=> $nobatch,
						'BATCH_FAKTUR'  => $batch_faktur[$index],
						'NO_FAKTUR'    	=> $no_faktur,
						'TGL_BELI'    	=> $tgl_beli,
						'TGL_EXPIRED' 	=> $expired[$index],
						'IDDEPO'      	=> $depo,
						'STOK'        	=> 0,
						'IDSUPPLIER'  	=> $supplier,
						'HNA'         	=> $hna[$index],
						'HNA_BESAR'   	=> $hna_besar[$index],
						'DISKON'      	=> $diskon[$index],
						'MARGIN'      	=> $margin[$index],
						'MARGIN_BPJS' 	=> $marginBpjs[$index],
						'PPN'         	=> $ppn[$index],
						'HARGA_JUAL'  	=> $harga_jual[$index],
						'HARGA_JUAL_BPJS' => $hargaJualBpjs[$index],
						'HPP'         	=> $hpp[$index],
						'KETERANGAN'  	=> $keterangan[$index],
						'CREATED_BY'  	=> session()->get('idp'),
						'CREATED_DATE'	=> datenow(),
						'STATUSID'    	=> 1,
					];
					// Insert detail
					$insert = $db->table('f_obat_detail')->insert($dataDetail);
					if ($insert == false) throw new \Exception('Insert detail obat gagal.');
					$newId = $db->insertID();
				}
				$batch[] 			= $newId;
				$jumlahbatch[] 		= $jumlah[$index];
				$expiredbatch[] 	= $expired[$index];
				$mutasibatch[] 		= '2';
			}
			$updateTambah = $this->updateTambahStokPenjualan($db, $batch, $jumlahbatch, $expiredbatch, $mutasibatch, 0, $depo, $depo, $kode, [], true);
			if ($updateTambah['status'] === false) {
				throw new \Exception($updateTambah['message']);
			}
			foreach ($batch as $idBatch) {
				$rowBatch = $db->table('f_obat_detail')->select('STOK')->where('ID', $idBatch)->get()->getRowArray();
				if (!$rowBatch) throw new \Exception('Snapshot stok batch penerimaan gagal dibaca.');
				$stokSetelahBatch[] = (float)$rowBatch['STOK'];
			}
			foreach (array_unique($id_barang) as $idobat) {
				$this->updateMasterBeliMax($db, $idobat);
			}
			return [
				'status' => true,
				'message' => 'Data berhasil disimpan.',
				'batch' => $batch,
				'stok_setelah' => $stokSetelahBatch
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'detail_obat_po_insert()'
			];
		}
	}
	//e: detail obat

	//s: stok depo
	public function stok_depo_detail($idobat, $addwhere = '')
	{
		$q = $this->dbfarmasi->query("select a.*, b.NAMA as depo
		from f_depo_stok a
		left join f_depo b on a.IDDEPO=b.ID
		where a.IDOBAT='" . $idobat . "' " . $addwhere . "and a.stok > 0");
		return $q;
		$q->freeResult();
	}
	//e: stok depo

	//s: resep
	public function get_list_obat($tbl, $where = [], $is_obat = true)
	{
		$data = $this->db->table($tbl)->join('esirs_rshasta_farmasi.f_obat o', 't.KODE_OBAT = o.ID', 'left');
		if ($is_obat == true) $data->where('(o.IDKATEGORI_BARANG = 1)');
		else $data->where('(o.IDKATEGORI_BARANG != 1)');
		$query = $data->select('t.*')->get();
		return $query->getResultArray();
	}
	public function get_list_data($tbl, $where = [], $groupby = '')
	{
		$data = $this->db->table($tbl)
			->select('*');

		if (!empty($where)) {
			foreach ($where as $key => $value) {
				$data->where($key, $value);
			}
		}

		if ($groupby != '') {
			$data->groupBy($groupby);
		}

		$query = $data->get();
		return $query->getResultArray();
	}
	public function get_list_data_farmasi($tbl, $where = [], $groupby = '')
	{
		$data = $this->dbfarmasi->table($tbl)
			->select('*');

		if (!empty($where)) {
			foreach ($where as $key => $value) {
				$data->where($key, $value);
			}
		}

		if ($groupby != '') {
			$data->groupBy($groupby);
		}

		$query = $data->get();
		return $query->getResultArray();
	}
	public function saveResepObat($db, $dbfarmasi)
	{
		$post = $this->request->getPost();
		$detailObat = json_decode($post['detail_obat'] ?? '[]', true) ?: [];
		$detailIter = json_decode($post['detail_iter'] ?? '[]', true) ?: [];
		$idTerapisObatArray = [];
		foreach ($detailObat as $item) {
			if (!empty($item['id_terapis_obat'])) {
				$idTerapisObatArray[] = $item['id_terapis_obat'];
			}
		}
		$tglIterasi = ($post['iter'] != '0') ? implode('#', array_column($detailIter, 'txttgl_iter')) : '';
		try {
			$getData = null;
			if (!empty($detailObat)) {
				$where = [
					'IDXDAFTAR' => $post['idx'],
					'IDXPASIEN' => $post['idp'],
					'KHASH'     => $post['khash'],
					'STATUSID'  => '1',
				];
				$getData = $db->table('t_terapi_obat')->where($where)->get()->getRowArray();
				if (empty($getData)) {
					$getData = $db->table('t_terapi_obat_racikan')->where($where)->get()->getRowArray();
				}
				if (empty($getData['STATUSID']) || $getData['STATUSID'] == '0') {
					throw new \Exception('Resep sudah dihapus oleh unit');
				}
				if ($getData['ISDIKERJAKAN'] == '1') {
					throw new \Exception("Resep ini sudah diproses, tidak bisa diubah lagi.");
				}
				foreach ($detailObat as $item) {
					if (!empty($item['id_terapis_obat'])) {
						$exists = $dbfarmasi->table('t_terapi_obat')
							->where('ID', $item['id_terapis_obat'])
							->get()->getRowArray();
						if (!empty($exists)) {
							$updateObat = [
								'KODE_OBAT'     		=> $item['obat_id'] ?? '',
								'NAMA_OBAT'     		=> $item['obat_nama'] ?? '',
								'JUMLAH'        		=> $this->helper->clearFormatAngka($item['jml'] ?? 0),
								'JUMLAH_HUTANG' 		=> $this->helper->clearFormatAngka($item['hutang'] ?? 0),
								'SIGNA'         		=> $item['signa'] ?? '',
								'IDSIGNA'       		=> $item['signa_id'] ?? '',
								'RUTE'          		=> $item['rute'] ?? '',
								'KETERANGAN'    		=> $item['keterangan'] ?? '',
								'WAKTU'         		=> $item['waktu'] ?? '',
								'MODDATE'       		=> date('Y-m-d H:i:s'),
								'MOD_BY'        		=> session()->get('idp'),
								'NORESEP'       		=> $getData['NORESEP'],
								'KODE_RM'       		=> $getData['KODE_RM'],
								'TGL_RESEP'     		=> date_saveto_db($post['txttgl']),
								'STATUSID'      		=> ($post['statusID'] != '') ? $post['statusID'] : 1,
								'ISDIKERJAKAN'  		=> $getData['ISDIKERJAKAN'],
								'ITERASI'       		=> $post['iter'],
								'TGL_ITERASI'   		=> $tglIterasi
							];
							$dbfarmasi->table('t_terapi_obat')
								->where('ID', $item['id_terapis_obat'])
								->update($updateObat);
						}
					} else {
						$addObat = [
							'IDXDAFTAR'     		=> $post['idx'],
							'IDXPASIEN'     		=> $post['idp'],
							'NORAWAT'       		=> $getData['NORAWAT'],
							'WAKTU'         		=> $item['waktu'] ?? '',
							'KODE_OBAT'     		=> $item['obat_id'] ?? '',
							'NAMA_OBAT'     		=> $item['obat_nama'] ?? '',
							'JUMLAH'        		=> $this->helper->clearFormatAngka($item['jml'] ?? 0),
							'JUMLAH_HUTANG' 		=> $this->helper->clearFormatAngka($item['hutang'] ?? 0),
							'SIGNA'         		=> $item['signa'] ?? '',
							'IDSIGNA'       		=> $item['signa_id'] ?? '',
							'RUTE'          		=> $item['rute'] ?? '',
							'KETERANGAN'    		=> $item['keterangan'] ?? '',
							'CREATED_DATE'  		=> $getData['CREATED_DATE'],
							'CREATED_BY'    		=> $getData['CREATED_BY'],
							'MODDATE'       		=> date('Y-m-d H:i:s'),
							'MOD_BY'        		=> session()->get('idp'),
							'NORESEP'       		=> $getData['NORESEP'],
							'KHASH'         		=> $getData['KHASH'],
							'KODE_RM'       		=> $getData['KODE_RM'],
							'USER_INPUT'    		=> $getData['USER_INPUT'],
							'JENIS_RAWAT'   		=> $getData['JENIS_RAWAT'],
							'IDRUANG'       		=> $getData['IDRUANG'],
							'NOTT'          		=> $getData['NOTT'],
							'IDDEPO'        		=> $getData['IDDEPO'],
							'STATUSID'      		=> $getData['STATUSID'],
							'ISDIKERJAKAN'  		=> $getData['ISDIKERJAKAN'],
							'TGL_RESEP'     		=> date_saveto_db($post['txttgl']),
							'ITERASI'       		=> $post['iter'],
							'TGL_ITERASI'   		=> $tglIterasi
						];
						$dbfarmasi->table('t_terapi_obat')->insert($addObat);
						$idTerapisObatArray[] = $dbfarmasi->insertID();
					}
				}
			}
			if (!empty($idTerapisObatArray)) {
				$dbfarmasi->table('t_terapi_obat')
					->where('KHASH', $post['khash'])
					->whereNotIn('ID', $idTerapisObatArray)
					->delete();
			} else {
				$dbfarmasi->table('t_terapi_obat')
					->where('KHASH', $post['khash'])
					->delete();
			}
			return ['status' => true, 'message' => 'Resep t_terapi_obat Berhasil di Simpan'];
		} catch (\Throwable $e) {
			return ['status' => false, 'message' => $e->getMessage()];
		}
	}
	public function saveResepObatRacik($db, $dbfarmasi)
	{
		$post = $this->request->getPost();
		$detailRacik = json_decode($post['detail_racik'] ?? '[]', true) ?: [];
		$detailIter  = json_decode($post['detail_iter'] ?? '[]', true) ?: [];
		$idTerapisObatRacikArray = [];
		foreach ($detailRacik as $item) {
			if (!empty($item['id_terapis_obat_racik'])) {
				$idTerapisObatRacikArray[] = $item['id_terapis_obat_racik'];
			}
		}
		$tglIterasi = ($post['iter'] != '0') ? implode('#', array_column($detailIter, 'txttgl_iter')) : '';
		try {
			$where = [
				'IDXDAFTAR' => $post['idx'],
				'IDXPASIEN' => $post['idp'],
				'KHASH'     => $post['khash'],
				'STATUSID'  => '1',
			];
			$getData = $db->table('t_terapi_obat_racikan')->where($where)->get()->getRowArray();
			if (empty($getData)) {
				$getData = $db->table('t_terapi_obat')->where($where)->get()->getRowArray();
			}
			if (empty($getData['STATUSID']) || $getData['STATUSID'] == '0') {
				throw new \Exception('Resep sudah dihapus oleh unit');
			}
			if ($getData['ISDIKERJAKAN'] == '1') {
				throw new \Exception("Resep ini sudah diproses, tidak bisa diubah lagi.");
			}
			foreach ($detailRacik as $item) {
				$children = $item['detail_obat_racik'] ?? [];
				if (!empty($item['id_terapis_obat_racik'])) {
					$exists = $dbfarmasi->table('t_terapi_obat_racikan')
						->where('ID', $item['id_terapis_obat_racik'])
						->get()->getRowArray();
					if (!empty($exists)) {
						$racikan = $this->buildRacikanDetail($children);
						$updateObat = array_merge($racikan, [
							'JUMLAH_HUTANG'  		=> ($item['hutang_racik'] == '0') ? '0' : $racikan['JUMLAH_OBAT'],
							'BENTUK_RACIKAN' 		=> $item['bentuk_racikan'] ?? '',
							'WAKTU'          		=> $item['waktu_racikan'] ?? '',
							'JUMLAH'         		=> $this->helper->clearFormatAngka($item['jml_racik'] ?? 0),
							'SIGNA'          		=> $item['signa_racik'] ?? '',
							'IDSIGNA'        		=> $item['signa_racik_id'] ?? '',
							'MODDATE'        		=> date('Y-m-d H:i:s'),
							'MOD_BY'         		=> session()->get('idp'),
							'NORESEP'        		=> $getData['NORESEP'],
							'KODE_RM'        		=> $getData['KODE_RM'],
							'TGL_RESEP'      		=> date_saveto_db($post['txttgl']),
							'STATUSID'       		=> ($post['statusID'] != '') ? $post['statusID'] : 1,
							'ISDIKERJAKAN'   		=> $getData['ISDIKERJAKAN'],
							'ITERASI'        		=> $post['iter'],
							'TGL_ITERASI'    		=> $tglIterasi
						]);
						$dbfarmasi->table('t_terapi_obat_racikan')
							->where('ID', $item['id_terapis_obat_racik'])
							->update($updateObat);
					}
				} else {
					if (!empty($children)) {
						$racikan = $this->buildRacikanDetail($children);
						$addObat = array_merge($racikan, [
							'IDXDAFTAR'      		=> $post['idx'],
							'IDXPASIEN'      		=> $post['idp'],
							'NORAWAT'        		=> $getData['NORAWAT'],
							'JUMLAH_HUTANG'  		=> ($item['hutang_racik'] == '0') ? '0' : $racikan['JUMLAH_OBAT'],
							'BENTUK_RACIKAN' 		=> $item['bentuk_racikan'] ?? '',
							'WAKTU'          		=> $item['waktu_racikan'] ?? '',
							'JUMLAH'         		=> $this->helper->clearFormatAngka($item['jml_racik'] ?? 0),
							'SIGNA'          		=> $item['signa_racik'] ?? '',
							'IDSIGNA'        		=> $item['signa_racik_id'] ?? '',
							'CATATAN'        		=> '',
							'CREATED_DATE'   		=> $getData['CREATED_DATE'],
							'CREATED_BY'     		=> $getData['CREATED_BY'],
							'MODDATE'        		=> date('Y-m-d H:i:s'),
							'MOD_BY'         		=> session()->get('idp'),
							'NORESEP'        		=> $getData['NORESEP'],
							'KHASH'          		=> $getData['KHASH'],
							'KODE_RM'        		=> $getData['KODE_RM'],
							'USER_INPUT'     		=> $getData['USER_INPUT'],
							'JENIS_RAWAT'    		=> $getData['JENIS_RAWAT'],
							'IDRUANG'        		=> $getData['IDRUANG'],
							'NOTT'           		=> $getData['NOTT'],
							'IDDEPO'         		=> $getData['IDDEPO'],
							'STATUSID'       		=> $getData['STATUSID'],
							'ISDIKERJAKAN'   		=> $getData['ISDIKERJAKAN'],
							'TGL_RESEP'      		=> date_saveto_db($post['txttgl']),
							'ITERASI'        		=> $post['iter'],
							'TGL_ITERASI'    		=> $tglIterasi
						]);
						$dbfarmasi->table('t_terapi_obat_racikan')->insert($addObat);
						$idTerapisObatRacikArray[] = $dbfarmasi->insertID();
					}
				}
			}
			if (!empty($idTerapisObatRacikArray)) {
				$dbfarmasi->table('t_terapi_obat_racikan')
					->where('KHASH', $post['khash'])
					->whereNotIn('ID', $idTerapisObatRacikArray)
					->delete();
			} else {
				$dbfarmasi->table('t_terapi_obat_racikan')
					->where('KHASH', $post['khash'])
					->delete();
			}
			return ['status' => true, 'message' => 'Resep t_terapi_obat_racikan Berhasil di Simpan'];
		} catch (\Throwable $e) {
			return ['status' => false, 'message' => $e->getMessage()];
		}
	}
	private function buildRacikanDetail(array $children): array
	{
		$kode = [];
		$nama = [];
		$jumlahDosis  = [];
		$jumlahObat   = [];
		$bagianVolume = [];
		foreach ($children as $child) {
			$kode[]       = $child['obat_racik_id'] ?? '';
			$nama[]       = $child['obat_racik_nama'] ?? '';
			$jumlahObat[] = $child['jumlah_id'] ?? '';
			$bagian = $child['bagian_obat'] ?? '';
			$volume = $child['volume_obat'] ?? '';
			$dosis  = $child['dosis_obat'] ?? '';
			if (!empty($bagian)) {
				$jumlahDosis[]  = $bagian;
				$bagianVolume[] = 'bagian';
			} elseif (!empty($volume)) {
				$jumlahDosis[]  = $this->helper->clearFormatAngka($volume);
				$bagianVolume[] = 'volume';
			} else {
				$jumlahDosis[]  = $dosis;
				$bagianVolume[] = 'volume';
			}
		}
		return [
			'KODE_OBAT'         => implode('#', $kode),
			'NAMA_OBAT'         => implode('#', $nama),
			'JUMLAH_DOSIS'      => implode('#', $jumlahDosis),
			'JUMLAH_OBAT'       => implode('#', $jumlahObat),
			'BAGIANVOLUME_OBAT' => implode('#', $bagianVolume),
		];
	}
	//e: resep

	//s: penjualan
	public function detail_penjualan($tbl, $where = [])
	{
		$dbfarmasi = $this->dbfarmasi->table($tbl);
		if ($tbl == 't_billing_obat as a' || $tbl == 't_retur_obat as a' || $tbl == 't_hutang_obat as a') {
			$dbfarmasi->select('a.*, b.NAMA, d.NAMA as CARABAYAR, d.JKN, h.NAMA as CARABAYAR_RANAP, h.JKN as JKN_RANAP, e.NAMA as NAMA_RUANG, e.KELAS, g.NOTT as NOTTRUANG, c.NOMR, f.NAMA AS POLY');
			$dbfarmasi->join('esirs_rshasta.t_pendaftaran c', 'a.IDXDAFTAR = c.IDXDAFTAR', 'left');
			$dbfarmasi->join('esirs_rshasta.m_carabayar d', 'c.IDCARABAYAR = d.ID', 'left');
			$dbfarmasi->join('esirs_rshasta.t_admission g', 'g.IDXDAFTAR = c.IDXDAFTAR', 'left');
			$dbfarmasi->join('esirs_rshasta.m_poly f', 'c.KDPOLY = f.ID', 'left');
		} else {
			$dbfarmasi->select('a.*, b.NAMA, d.NAMA as CARABAYAR, d.JKN, h.NAMA as CARABAYAR_RANAP, h.JKN as JKN_RANAP, e.NAMA as NAMA_RUANG, e.KELAS, g.NOTT as NOTTRUANG, f.NAMA AS POLY');
			$dbfarmasi->join('esirs_rshasta.m_carabayar d', 'a.IDCARABAYAR = d.ID', 'left');
			$dbfarmasi->join('esirs_rshasta.t_admission g', 'g.IDXDAFTAR = a.IDXDAFTAR', 'left');
			$dbfarmasi->join('esirs_rshasta.m_poly f', 'a.KDPOLY = f.ID', 'left');
		}
		$dbfarmasi->join('esirs_rshasta.m_ruang as e', 'g.IDRUANG = e.ID', 'left');
		$dbfarmasi->join('esirs_rshasta.m_pasien b', 'a.IDXPASIEN = b.ID', 'left');
		$dbfarmasi->join('esirs_rshasta.m_carabayar h', 'g.KDCARABAYAR = h.ID', 'left');
		if (!empty($where)) {
			foreach ($where as $key => $value) {
				$dbfarmasi->where($key, $value);
			}
		}
		$query = $dbfarmasi->get();
		return $query->getResultArray();
	}
	public function detail_obatpenjualan_old($where = '')
	{
		$dbfarmasi = $this->dbfarmasi->table('t_billing_obat_detail a')
			->select('a.*, 
				d.NORAWAT, 
				b.NOTT, 
				b.TGL_PENJUALAN, 
				c.NAMA as PASIEN, 
				c.TGLLAHIR, 
				d.NOMR, 
				d.IDCARABAYAR, 
				e.NAMA as NAMARUANG, 
				e.KELAS, 
				e.NO_RUANG, 
				f.NAMA as CARABAYAR, 
				f.JKN,
				g.TGL_RESEP,
				g.WAKTU,
				g.KETERANGAN,
				h.NAMA as SIGNA,
				i.NAMA as NAMAPOLY')
			->join('t_billing_obat b', 'b.ID = a.ID_BILLING_OBAT')
			->join('esirs_rshasta.m_pasien c', 'b.IDXPASIEN = c.ID', 'left')
			->join('esirs_rshasta.t_pendaftaran d', 'b.IDXDAFTAR = d.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_ruang as e', 'b.IDRUANG = e.ID', 'left')
			->join('esirs_rshasta.m_carabayar f', 'd.IDCARABAYAR = f.ID', 'left')
			->join('t_terapi_obat g', 'a.IDRESEP = g.ID', 'left')
			->join('f_signa h', 'g.IDSIGNA = h.ID', 'left')
			->join('esirs_rshasta.m_poly i', 'd.KDPOLY = i.ID', 'left');

		if ($where != '') $dbfarmasi->where($where);
		$query = $dbfarmasi->get();
		return $query->getResultArray();
	}
	public function detail_obatresep(array $where = [])
	{
		$model = $this->dbfarmasi->table('t_billing_obat_detail a')
			->select('a.*, c.SATUAN, b.PERUNTUKAN, d.NAMA as NAMA_SIGNA, d.JUMLAH as JUMLAH_PERHARI, e.SIGNA, f.SIGNA as SIGNA_RACIK, b.IDKATEGORI_BARANG')
			->join('f_obat b', 'b.ID = a.KODE_OBAT', 'left')
			->join('f_satuan_obat c', 'c.ID = b.SATUAN', 'left')
			->join('f_signa d', 'd.ID = a.IDSIGNA', 'left')
			->join('t_terapi_obat e', 'e.ID = a.IDRESEP AND a.ISRACIK = 0', 'left')
			->join('t_terapi_obat_racikan f', 'f.ID = a.IDRESEP AND a.ISRACIK = 1', 'left');

		if (!empty($where)) {
			foreach ($where as $key => $value) {
				$model->where($key, $value);
			}
		}

		return $model->get()->getResultArray();
	}
	public function detail_obatpenjualan($where = '')
	{
		$dbfarmasi = $this->dbfarmasi->table('t_billing_obat_detail a')
			->select('a.*, 
				d.NORAWAT, 
				b.NOTT, 
				b.TGL_PENJUALAN, 
				c.NAMA as PASIEN, 
				c.TGLLAHIR, 
				d.NOMR, 
				d.IDCARABAYAR, 
				e.NAMA as NAMARUANG, 
				e.KELAS, 
				e.NO_RUANG, 
				f.NAMA as CARABAYAR, 
				f.JKN,
				g.TGL_RESEP,
				g.WAKTU,
				g.KETERANGAN,
				h.NAMA as SIGNA,
				i.NAMA as NAMAPOLY,
				CASE 
					WHEN j.IDBENTUK = 1 THEN \'INFUS\'
					WHEN j.IDBENTUK = 2 THEN \'INHALASI\'
					WHEN j.IDBENTUK = 3 THEN \'INJEKSI\'
					WHEN j.IDBENTUK = 4 THEN \'OBAT LUAR\'
					WHEN j.IDBENTUK = 5 THEN \'ORAL\'
					ELSE \'-\'
				END as IDBENTUK', false)
			->join('t_billing_obat b', 'b.ID = a.ID_BILLING_OBAT')
			->join('esirs_rshasta.m_pasien c', 'b.IDXPASIEN = c.ID', 'left')
			->join('esirs_rshasta.t_pendaftaran d', 'b.IDXDAFTAR = d.IDXDAFTAR', 'left')
			->join('esirs_rshasta.m_ruang as e', 'b.IDRUANG = e.ID', 'left')
			->join('esirs_rshasta.m_carabayar f', 'd.IDCARABAYAR = f.ID', 'left')
			->join('t_terapi_obat g', 'a.IDRESEP = g.ID', 'left')
			->join('f_signa h', 'g.IDSIGNA = h.ID', 'left')
			->join('f_obat j', 'j.ID = COALESCE(NULLIF(a.ID_OBAT, \'\'), a.KODE_OBAT)', 'left')
			->join('esirs_rshasta.m_poly i', 'd.KDPOLY = i.ID', 'left');

		if ($where != '') $dbfarmasi->where($where);
		$query = $dbfarmasi->get();
		return $query->getResultArray();
	}
	public function storeResepPenjualan($where = [], $jkn = 0, $jenisRawat = '', $totalAll = 0)
	{
		$dbFarmasi = \Config\Database::connect('dbfarmasi');
		$dbFarmasi->transBegin();
		$db = \Config\Database::connect();
		$db->transBegin();
		$dbAntrean = \Config\Database::connect('dbantrian');
		$dbAntrean->transBegin();
		try {
			if (empty($where)) throw new \Exception("No where clause provided to identify the row to update");
			$hasObat = $dbFarmasi->table('t_terapi_obat')->where($where)->where('ISDIKERJAKAN', 0)->countAllResults();
			$hasRacik = $dbFarmasi->table('t_terapi_obat_racikan')->where($where)->where('ISDIKERJAKAN', 0)->countAllResults();
			$hasObatDpjp = $db->table('t_terapi_obat')->where($where)->where('ISDIKERJAKAN', 0)->countAllResults();
			$hasRacikDpjp = $db->table('t_terapi_obat_racikan')->where($where)->where('ISDIKERJAKAN', 0)->countAllResults();
			if ($hasObat == 0) {
				if ($hasRacik == 0) {
					$dbFarmasi->transCommit();
					$db->transCommit();
					$dbAntrean->transCommit();
					return ['status' => true, 'message' => 'Tidak ada resep baru yang perlu diproses'];
				}
			}
			$hasPenjualan = $dbFarmasi->table('t_billing_obat')->where($where)->where('STATUS !=',  'pending')->countAllResults();
			if ($hasPenjualan == 1) throw new \Exception("Resep ini sudah diproses, tidak bisa diubah lagi.");
			if ($hasObat > 0) {
				$dbFarmasi->table('t_terapi_obat')->where($where)->where('ISDIKERJAKAN', 0)->update(['ISDIKERJAKAN' => 1]);
				if ($dbFarmasi->affectedRows() == 0) throw new \Exception("t_terapi_obat (farmasi) gagal diupdate.");
			}
			if ($hasRacik > 0) {
				$dbFarmasi->table('t_terapi_obat_racikan')->where($where)->where('ISDIKERJAKAN', 0)->update(['ISDIKERJAKAN' => 1]);
				if ($dbFarmasi->affectedRows() == 0) throw new \Exception("t_terapi_obat_racikan (farmasi) gagal diupdate.");
			}
			if ($hasObatDpjp > 0) {
				$db->table('t_terapi_obat')->where($where)->where('ISDIKERJAKAN', 0)->update(['ISDIKERJAKAN' => 1]);
				if ($db->affectedRows() == 0) throw new \Exception("t_terapi_obat gagal diupdate meskipun data ditemukan.");
			}
			if ($hasRacikDpjp > 0) {
				$db->table('t_terapi_obat_racikan')->where($where)->where('ISDIKERJAKAN', 0)->update(['ISDIKERJAKAN' => 1]);
				if ($db->affectedRows() == 0) throw new \Exception("t_terapi_obat_racikan gagal diupdate meskipun data ditemukan.");
			}
			$recordsObat  = $hasObat  > 0 ? $dbFarmasi->table('t_terapi_obat')->where($where)->where('ISDIKERJAKAN', 1)->get()->getResultArray()         : [];
			$recordsRacik = $hasRacik > 0 ? $dbFarmasi->table('t_terapi_obat_racikan')->where($where)->where('ISDIKERJAKAN', 1)->get()->getResultArray() : [];
			$firstRecord = !empty($recordsObat) ? $recordsObat[0] : $recordsRacik[0];
			$billing = [
				'IDXDAFTAR'       => $firstRecord['IDXDAFTAR'],
				'IDXPASIEN'       => $firstRecord['IDXPASIEN'],
				'NORAWAT'         => $firstRecord['NORAWAT'],
				'NORESEP'         => $firstRecord['NORESEP'],
				'KHASH'           => $firstRecord['KHASH'],
				'KODE_RM'         => $firstRecord['KODE_RM'],
				'USER_INPUT'      => session()->get('idp'),
				'IDRUANG'         => $firstRecord['IDRUANG'],
				'NOTT'            => $firstRecord['NOTT'],
				'STATUS'          => 'proses',
				'JENIS_RAWAT'     => $jenisRawat,
				'TOTAL_AWAL'      => $totalAll,
				'TOTAL'           => $totalAll,
				// 'PPN'             => ((int) $jenisRawat !== 4 && (int) $jkn === 0) ? ppn() : 0,
				'PPN'             => ppn(),
				'IDDEPO'          => $firstRecord['IDDEPO'],
				'KODE_DOKTER'     => $firstRecord['CREATED_BY'],
				'START_PELAYANAN' => $firstRecord['CREATED_DATE'],
				'TGL_PENJUALAN'   => $firstRecord['TGL_RESEP'],
				'ITERASI'         => $firstRecord['ITERASI'],
			];

			$existingPenjualan = $dbFarmasi->table('t_billing_obat')->where($where)->get()->getRowArray();

			if (!empty($existingPenjualan)) {
				$billing['MODDATE'] = date('Y-m-d H:i:s');
				$billing['MOD_BY']   = session()->get('idp');
				$update = $dbFarmasi->table('t_billing_obat')->where('ID', $existingPenjualan['ID'])->update($billing);
				if ($update == false) throw new \Exception("Gagal update data penjualan dengan notrx: " . $existingPenjualan['NOTRX_PENJUALAN']);
				$penjualanId = $existingPenjualan['ID'];
			} else {
				$billing['CREATED_DATE']         = date('Y-m-d H:i:s');
				$billing['CREATED_BY']          = session()->get('idp');
				$billing['NOTRX_PENJUALAN'] = 'TRSPS' . date('YmdHis') . rand(100, 999);
				$insert = $dbFarmasi->table('t_billing_obat')->insert($billing);
				if ($insert == false) throw new \Exception("Gagal insert data penjualan.");
				$penjualanId = $dbFarmasi->insertID();
			}

			$dbFarmasi->table('t_billing_obat_detail')->where('ID_BILLING_OBAT', $penjualanId)->delete();

			$statusKronis = false;

			foreach ($recordsObat as $record) {
				$idDepo     = (int) $record['IDDEPO'];
				$whereStok  = "AND a.STOK > 0 AND b.ID = {$idDepo} AND DATE(a.TGL_EXPIRED) >= CURDATE()";
				$obatDetail = $this->ketersediaanObat($record['KODE_OBAT'], $record['JUMLAH'], $record['JUMLAH_HUTANG'], $whereStok);

				if ($obatDetail['jumlah'] > 0) throw new \Exception("Stok obat tidak mencukupi untuk obat " . $record['NAMA_OBAT'] . " sisa: " . $obatDetail['jumlah']);

				$statusMutasi = array_fill(0, count($obatDetail['idBatch']), '6');

				if (in_array($obatDetail['kategori'], ['2', '3'])) {
					$kronis 	= 0;
					$jmlInacbg 	= 0;
					$jmlApol 	= 0;
					$pKronis 	= 0;
					$jmlBmhp	= $obatDetail['kategori'] == '3' ? $record['JUMLAH'] : 0;
					$jmlAlkes	= $obatDetail['kategori'] == '2' ? $record['JUMLAH'] : 0;
				} else {
					if ($jkn == '1') {
						if (in_array('5', explode('#', $obatDetail['peruntukan']))) {
							$kronis    	= 1;
							$jmlInacbg 	= $record['JUMLAH'] < 1 ? $record['JUMLAH'] : 1;
							$jmlApol   	= $record['JUMLAH'] - $jmlInacbg;
							$pKronis   	= 1;
							$jmlBmhp	= 0;
							$jmlAlkes	= 0;
						} elseif ($record['IDSIGNA'] != 0 && $record['IDSIGNA'] != null) {
							$signa     	= $dbFarmasi->table('f_signa')->where('ID', $record['IDSIGNA'])->get()->getRowArray();
							$kronis    	= (floor($record['JUMLAH'] / $signa['JUMLAH'])) == 30 ? 1 : ((ceil($record['JUMLAH'] / $signa['JUMLAH'])) == 30 ? 1 : 0);
							$jmlInacbg 	= $kronis == 1 ? (floor(($record['JUMLAH'] / 30) * 7))  : $record['JUMLAH'];
							$jmlApol   	= $kronis == 1 ? (ceil(($record['JUMLAH']  / 30) * 23)) : 0;
							$pKronis   	= 0;
							$jmlBmhp	= 0;
							$jmlAlkes	= 0;
						} else {
							$kronis 	= 0;
							$jmlInacbg 	= $record['JUMLAH'];
							$jmlApol 	= 0;
							$pKronis 	= 0;
							$jmlBmhp	= 0;
							$jmlAlkes	= 0;
						}
					} else {
						$kronis 	= 0;
						$jmlInacbg 	= $record['JUMLAH'];
						$jmlApol 	= 0;
						$pKronis 	= 0;
						$jmlBmhp	= 0;
						$jmlAlkes	= 0;
					}
				}
				$harga = $jkn == '1' ? $obatDetail['hargaBpjs'] : $obatDetail['harga'];

				if ($statusKronis == false) $statusKronis = $kronis == 1;

				$insertO = $dbFarmasi->table('t_billing_obat_detail')->insert([
					'ID_BILLING_OBAT'  	=> $penjualanId,
					'KODE_OBAT'        	=> $record['KODE_OBAT'],
					'NAMA_OBAT'        	=> $record['NAMA_OBAT'],
					'IDRESEP'          	=> $record['ID'],
					'IDSIGNA'          	=> $record['IDSIGNA'],
					'JUMLAH_AWAL'      	=> $record['JUMLAH'],
					'JUMLAH'           	=> $record['JUMLAH'],
					'JUMLAH_HUTANG'    	=> $record['JUMLAH_HUTANG'],
					'JUMLAH_INACBG'    	=> $jmlInacbg,
					'JUMLAH_APOL'      	=> $jmlApol,
					'JUMLAH_BMHP'      	=> $jmlBmhp,
					'JUMLAH_ALKES'      => $jmlAlkes,
					'HARGA'            	=> $harga,
					'TOTAL_AWAL'       	=> $record['JUMLAH'] * $harga,
					'TOTAL'            	=> $record['JUMLAH'] * $harga,
					'TOTAL_HUTANG'     	=> $record['JUMLAH_HUTANG'] * $harga,
					'TOTAL_INACBG'     	=> $jmlInacbg * $harga,
					'TOTAL_APOL'       	=> $jmlApol * $harga,
					'TOTAL_BMHP'       	=> $jmlBmhp * $harga,
					'TOTAL_ALKES'       => $jmlAlkes * $harga,
					'KRONIS'           	=> $kronis,
					'PERUNTUKAN_KRONIS'	=> $pKronis,
					'ISRACIK'          	=> '0',
					'KODE_BATCH'       	=> implode('#', $obatDetail['idBatch']),
					'JUMLAH_BATCH'     	=> implode('#', $obatDetail['jumlahBatch']),
					'HARGA_BATCH'     	=> $jkn == '1' ? implode('#', $obatDetail['hargaBpjsBatch']) : implode('#', $obatDetail['hargaBatch']),
					'EXPIRED_DATE'     	=> implode('#', $obatDetail['expired']),
					'STATUS_MUTASI'    	=> implode('#', $statusMutasi),
					'CREATED_AT'       	=> date('Y-m-d H:i:s'),
				]);
				if ($insertO == false) throw new \Exception("Gagal insert detail obat dengan billing id: " . $penjualanId);
			}

			$racikke = 1;
			foreach ($recordsRacik as $record) {
				$kode_obat     = explode('#', $record['KODE_OBAT']);
				$nama_obat     = explode('#', $record['NAMA_OBAT']);
				$jumlah_obat   = explode('#', $record['JUMLAH_OBAT']);
				$bagian_volume = explode('#', $record['BAGIANVOLUME_OBAT']);
				$jumlah_dosis  = explode('#', $record['JUMLAH_DOSIS']);
				$jumlah_hutang  = explode('#', $record['JUMLAH_HUTANG']);
				$jumlah_racik  = $record['JUMLAH'];
				foreach ($kode_obat as $index => $kodeObat) {
					$idDepo     = (int) $record['IDDEPO'];
					$whereStok  = "AND a.STOK > 0 AND b.ID = {$idDepo} AND DATE(a.TGL_EXPIRED) >= CURDATE()";
					$obatDetail = $this->ketersediaanObat($kodeObat, $this->helper->clearFormatAngka($jumlah_obat[$index]), $jumlah_hutang[$index] ?? 0, $whereStok);

					if ($obatDetail['jumlah'] > 0) throw new \Exception("Stok racikan tidak cukup untuk obat " . $nama_obat[$index] . " sisa: " . $obatDetail['jumlah']);

					$statusMutasi = array_fill(0, count($obatDetail['idBatch']), '6');

					if ($jkn == '1') {
						if ($record['IDSIGNA'] != 0 && $record['IDSIGNA'] != null) {
							$signa     = $dbFarmasi->table('f_signa')->where('ID', $record['IDSIGNA'])->get()->getRowArray();
							$kronis    = (floor($jumlah_racik / $signa['JUMLAH'])) == 30 ? 1 : ((ceil($jumlah_racik / $signa['JUMLAH'])) == 30 ? 1 : 0);
							$jmlInacbg = $kronis == 1 ? (floor(($this->helper->clearFormatAngka($jumlah_obat[$index]) / 30) * 7))  : $this->helper->clearFormatAngka($jumlah_obat[$index]);
							$jmlApol   = $kronis == 1 ? (ceil(($this->helper->clearFormatAngka($jumlah_obat[$index])  / 30) * 23)) : 0;
						} else {
							$kronis = 0;
							$jmlInacbg = $this->helper->clearFormatAngka($jumlah_obat[$index]);
							$jmlApol = 0;
						}
						$harga = $obatDetail['hargaBpjs'];
					} else {
						$kronis = 0;
						$jmlInacbg = $this->helper->clearFormatAngka($jumlah_obat[$index]);
						$jmlApol = 0;
						$harga  = $obatDetail['harga'];
					}

					if ($statusKronis == false) $statusKronis = $kronis == 1;

					$insertR = $dbFarmasi->table('t_billing_obat_detail')->insert([
						'ID_BILLING_OBAT'  	=> $penjualanId,
						'KODE_OBAT'        	=> $kodeObat,
						'NAMA_OBAT'        	=> $nama_obat[$index],
						'IDRESEP'          	=> $record['ID'],
						'IDSIGNA'          	=> $record['IDSIGNA'],
						'JUMLAH_AWAL'      	=> $this->helper->clearFormatAngka($jumlah_obat[$index]),
						'JUMLAH'           	=> $this->helper->clearFormatAngka($jumlah_obat[$index]),
						'JUMLAH_HUTANG'    	=> $jumlah_hutang[$index] ?? 0,
						'JUMLAH_INACBG'    	=> $jmlInacbg,
						'JUMLAH_APOL'      	=> $jmlApol,
						'JUMLAH_BMHP'      	=> 0,
						'JUMLAH_ALKES'      => 0,
						'HARGA'            	=> $harga,
						'TOTAL_AWAL'       	=> $this->helper->clearFormatAngka($jumlah_obat[$index]) * $harga,
						'TOTAL'            	=> $this->helper->clearFormatAngka($jumlah_obat[$index]) * $harga,
						'TOTAL_INACBG'     	=> $jmlInacbg * $harga,
						'TOTAL_APOL'       	=> $jmlApol   * $harga,
						'TOTAL_BMHP'       	=> 0,
						'TOTAL_ALKES'       => 0,
						'KRONIS'           	=> $kronis,
						'PERUNTUKAN_KRONIS'	=> 0,
						'ISRACIK'          	=> '1',
						'VOLUME_RACIK'     	=> $bagian_volume[$index] == 'volume' ? $this->helper->clearFormatAngka($jumlah_dosis[$index]) : null,
						'BAGIAN_RACIK'     	=> $bagian_volume[$index] == 'bagian' ? $jumlah_dosis[$index] : null,
						'BENTUK_RACIK'     	=> $record['BENTUK_RACIKAN'],
						'JUMLAH_RACIK'     	=> $jumlah_racik,
						'RACIKKE'          	=> $racikke,
						'KODE_BATCH'       	=> implode('#', $obatDetail['idBatch']),
						'JUMLAH_BATCH'     	=> implode('#', $obatDetail['jumlahBatch']),
						'HARGA_BATCH'     	=> $jkn == '1' ? implode('#', $obatDetail['hargaBpjsBatch']) : implode('#', $obatDetail['hargaBatch']),
						'EXPIRED_DATE'     	=> implode('#', $obatDetail['expired']),
						'STATUS_MUTASI'    	=> implode('#', $statusMutasi),
						'CREATED_AT'       	=> date('Y-m-d H:i:s'),
					]);
					if ($insertR == false) throw new \Exception("Gagal insert detail racikan dengan billing id: " . $penjualanId);
				}
				$racikke++;
			}

			if ($firstRecord['ITERASI'] != '0') {
				if ($statusKronis == false) throw new \Exception('Resep tidak ada potensi kronis untuk diterapkan ke resep iterasi');
				$resepIterasi = $this->resepIterasi($dbFarmasi, $firstRecord['TGL_ITERASI'], $penjualanId);
				if ($resepIterasi['status'] == false) throw new \Exception($resepIterasi['message']);
			}

			$daftar = $db->table('t_pendaftaran d')->select('d.ID_ANTREAN')
				->join('m_poly p', 'd.KDPOLY = p.ID')
				->where('d.IDXDAFTAR', $firstRecord['IDXDAFTAR'])
				->where('d.IDXPASIEN', $firstRecord['IDXPASIEN'])
				->where('p.JENISPOLY', '3')->get()->getRowArray();
			if (!empty($daftar) && !empty($daftar['ID_ANTREAN'])) {
				$tablelog = $dbAntrean->table('log_task');
				$log = $this->mantrean->log_antrian_insert($tablelog, 6, $daftar['ID_ANTREAN'], $firstRecord['IDXDAFTAR']);
				if ($log === false) throw new \Exception('Gagal insert log task antrian');
				$updateantrean = $this->mantrean->antrian_update(['TASK_ID' => '6'], ['ID' => $daftar['ID_ANTREAN']], $dbAntrean->table('antrian_register'));
				if ($updateantrean === false) throw new \Exception('Gagal update antrian');
			}

			$dbFarmasi->transCommit();
			$db->transCommit();
			$dbAntrean->transCommit();

			return ['status' => true, 'message' => 'Resep berhasil di proses'];
		} catch (\Exception $e) {
			$dbFarmasi->transRollback();
			$db->transRollback();
			$dbAntrean->transRollback();
			return [
				'status'  => false,
				'message' => $e->getMessage(),
				'method'  => 'storeResepPenjualan()'
			];
		}
	}
	public function resepIterasi($db, $tglIterasi, $billId)
	{
		try {
			$billModel 			= $db->table('t_billing_obat');
			$billDetailModel 	= $db->table('t_billing_obat_detail');
			$billIter 			= $billModel->where('IDBILL_REF', $billId)->get()->getResultArray();
			$tglIter 			= explode('#', $tglIterasi) ?? [];
			if (!empty($billIter)) {
				foreach ($billIter as $iter) {
					$deleteIterDetail = $billDetailModel->where('ID_BILLING_OBAT', $iter['ID'])->delete();
					if ($deleteIterDetail == false) throw new \Exception("Gagal delete data penjualan iter detail.");
				}
				$deleteIter = $billModel->where('IDBILL_REF', $billId)->delete();
				if ($deleteIter == false) throw new \Exception("Gagal delete data penjualan iter.");
			}
			foreach ($tglIter as $index => $tgl) {
				$bill 	= $billModel->where('ID', $billId)->get()->getRowArray();
				$khash 	= enc_dec(1, date('ymdHi') . $bill['IDXPASIEN'] . session()->get('idp'));
				$khash 	= str_replace('+', '', $khash);
				$iter = [
					'KHASH' 			=> $khash,
					'IDXPASIEN' 		=> $bill['IDXPASIEN'],
					'NOTRX_PENJUALAN' 	=> 'TRSPSITR' . date('YmdHis') . rand(100, 999),
					'CREATED_DATE' 		=> date('Y-m-d H:i:s'),
					'CREATED_BY' 		=> session()->get('idp'),
					'IDDEPO' 			=> $bill['IDDEPO'],
					'START_PELAYANAN'	=> date_saveto_db($tgl),
					'TGL_PENJUALAN'		=> date_saveto_db($tgl),
					'ITERASI' 			=> $bill['ITERASI'],
					'ITERASIKE' 		=> $index + 1,
					'IDBILL_REF' 		=> $bill['ID'],
					'IDXDAFTAR_REF' 	=> $bill['IDXDAFTAR'],
				];
				$insertIter = $billModel->insert($iter);
				if ($insertIter == false) throw new \Exception("Gagal insert data penjualan iter.");
				$iterId 	= $db->insertID();
				$billDetail = $billDetailModel->where('ID_BILLING_OBAT', $billId)->where('KRONIS', 1)->get()->getResultArray();
				foreach ($billDetail as $detailBill) {
					$iterDetail = [
						'ID_BILLING_OBAT' 	=> $iterId,
						'KODE_OBAT'       	=> $detailBill['KODE_OBAT'],
						'NAMA_OBAT'       	=> $detailBill['NAMA_OBAT'],
						'IDRESEP'     	  	=> $detailBill['ID'],
						'IDSIGNA'     	  	=> $detailBill['IDSIGNA'],
						'JUMLAH_AWAL'       => $detailBill['JUMLAH_AWAL'],
						'JUMLAH'          	=> $detailBill['JUMLAH'],
						'JUMLAH_APOL'     	=> $detailBill['JUMLAH'],
						'KRONIS'          	=> $detailBill['KRONIS'],
						'PERUNTUKAN_KRONIS'	=> $detailBill['PERUNTUKAN_KRONIS'],
						'ISRACIK'         	=> $detailBill['ISRACIK'],
						'VOLUME_RACIK'    	=> $detailBill['VOLUME_RACIK'],
						'BAGIAN_RACIK'    	=> $detailBill['BAGIAN_RACIK'],
						'BENTUK_RACIK'    	=> $detailBill['BENTUK_RACIK'],
						'JUMLAH_RACIK'    	=> $detailBill['JUMLAH_RACIK'],
						'RACIKKE'         	=> $detailBill['RACIKKE'],
						'CREATED_AT'      	=> date('Y-m-d H:i:s'),
					];
					$insertIterDetail = $billDetailModel->insert($iterDetail);
					if ($insertIterDetail == false) throw new \Exception("Gagal insert data penjualan iter detail.");
				}
			}
			return [
				'status' => true,
				'message' => 'Resep iterasi berhasil disimpan'
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'resepIterasi()'
			];
		}
	}
	public function selectBatchPenjualan($id, $jkn)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$bill = $db->table('t_billing_obat');
			$billDetail = $db->table('t_billing_obat_detail');
			$resep = $bill->where('ID', $id)->get()->getRowArray();
			$resepDetail = $billDetail->where('ID_BILLING_OBAT', $id)->get()->getResultArray();
			foreach ($resepDetail as $detail) {
				$where 		= "AND a.STOK > 0 AND b.ID = '" . $resep['IDDEPO'] . "' AND DATE(a.TGL_EXPIRED) >= CURDATE()";
				$obatDetail = $this->ketersediaanObat($detail['KODE_OBAT'], $detail['JUMLAH'], $detail['JUMLAH_HUTANG'], $where);
				$statusMutasi  	= [];
				$statusMutasi  	= array_merge($statusMutasi, array_fill(0, count($obatDetail['idBatch']), '6'));
				if ($jkn == '1') {
					$harga		= $obatDetail['hargaBpjs'];
				} else {
					$harga		= $obatDetail['harga'];
				}
				if ($detail['DISKON'] != '0') $hargaDiskon = $harga - ($harga * $detail['DISKON'] / 100);
				else $hargaDiskon = $harga;
				$total          = $detail['JUMLAH'] * $hargaDiskon;
				$totalInacbg   	= $detail['JUMLAH_INACBG'] * $hargaDiskon;
				$totalApol   	= $detail['JUMLAH_APOL'] * $hargaDiskon;
				$totalBmhp   	= $detail['JUMLAH_BMHP'] * $hargaDiskon;
				$totalAlkes   	= $detail['JUMLAH_ALKES'] * $hargaDiskon;
				$totalHutang   	= $detail['JUMLAH_HUTANG'] * $hargaDiskon;
				$billingDetail 	= [
					'HARGA'           	=> $harga,
					'TOTAL'           	=> $total,
					'TOTAL_INACBG'    	=> $totalInacbg,
					'TOTAL_APOL'      	=> $totalApol,
					'TOTAL_BMHP'      	=> $totalBmhp,
					'TOTAL_ALKES'      	=> $totalAlkes,
					'TOTAL_HUTANG'      => $totalHutang,
					'KODE_BATCH'      	=> implode('#', $obatDetail['idBatch']),
					'JUMLAH_BATCH'    	=> implode('#', $obatDetail['jumlahBatch']),
					'HARGA_BATCH'   	=> $jkn == '1' ? implode('#', $obatDetail['hargaBpjsBatch']) : implode('#', $obatDetail['hargaBatch']),
					'EXPIRED_DATE'    	=> implode('#', $obatDetail['expired']),
					'STATUS_MUTASI'   	=> implode('#', $statusMutasi),
					'UPDATED_AT'      	=> date('Y-m-d H:i:s'),
				];
				if ($detail['TOTAL_AWAL'] != $total && $resep['TOTAL_RETUR'] == '0') $billingDetail['TOTAL_AWAL'] = $total;
				$update = $billDetail->where('ID', $detail['ID'])->update($billingDetail);
				if ($update == false) throw new \Exception("Gagal update data penjualan detail dengan obat : " . $detail['NAMA_OBAT']);
			}
			$db->transCommit();

			return [
				'status' => true,
				'message' => 'Batch berhasil diubah.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'selectBatch()'
			];
		}
	}
	public function updateKronis($detailId, $kronis, $jmlInacbg, $jmlApol, $stInacbg, $stApol)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			foreach ($detailId as $index => $id) {
				$bill = $db->table('t_billing_obat_detail bod')->select('o.IDKATEGORI_BARANG')
					->join('f_obat o', 'o.ID = bod.KODE_OBAT')->where('bod.ID', $id)
					->get()->getRowArray();
				if (in_array($bill['IDKATEGORI_BARANG'], ['2', '3'])) continue;
				$update = $db->table('t_billing_obat_detail')
					->where('ID', $id)
					->update([
						'KRONIS' 		=> $kronis[$index],
						'JUMLAH_INACBG' => $jmlInacbg[$index],
						'JUMLAH_APOL' 	=> $jmlApol[$index],
						'TOTAL_INACBG' 	=> $stInacbg[$index],
						'TOTAL_APOl' 	=> $stApol[$index],
					]);
				if ($update == false) throw new \Exception("Billing dengan ID {$id} gagal diupdate.");
			}
			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Nilai kronis berhasil diubah'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'updateKronis()'
			];
		}
	}
	public function pendingPenjualan($khash)
	{
		$dbFarmasi = \Config\Database::connect('dbfarmasi');
		$dbFarmasi->transBegin();
		$db = \Config\Database::connect();
		$db->transBegin();
		try {
			$obat 			= $db->table('t_terapi_obat')->where('KHASH', $khash);
			$racik 			= $db->table('t_terapi_obat_racikan')->where('KHASH', $khash);
			$obatFarmasi	= $dbFarmasi->table('t_terapi_obat')->where('KHASH', $khash);
			$racikFarmasi	= $dbFarmasi->table('t_terapi_obat_racikan')->where('KHASH', $khash);
			$data 			= ['ISDIKERJAKAN' => '0'];
			if ($obat->countAllResults(false) > 0) {
				$update = $obat->update($data);
				if ($update == false) throw new \Exception("Pending Resep Obat Gagal di Proses");
			}
			if ($racik->countAllResults(false) > 0) {
				$update = $racik->update($data);
				if ($update == false) throw new \Exception("Pending Resep Racik Gagal di Proses");
			}
			if ($obatFarmasi->countAllResults(false) > 0) {
				$update = $obatFarmasi->update($data);
				if ($update == false) throw new \Exception("Pending Resep Obat Farmasi Gagal di Proses");
			}
			if ($racikFarmasi->countAllResults(false) > 0) {
				$update = $racikFarmasi->update($data);
				if ($update == false) throw new \Exception("Pending Resep Racik Farmasi Gagal di Proses");
			}
			$bill = $dbFarmasi->table('t_billing_obat')->where('KHASH', $khash)->get()->getRowArray();
			if ($bill) {
				$pending = $dbFarmasi->table('t_billing_obat')->where('ID', $bill['ID'])->update(['STATUS' => 'pending', 'TOTAL_RETUR' => 0]);
				if ($pending == false) throw new \Exception("Status billing gagal diubah");
				$retur = $dbFarmasi->table('t_retur_obat')->where('ID_BILLING_OBAT', $bill['ID'])->get()->getRowArray();
				if ($retur) {
					$delDetail = $dbFarmasi->table('t_retur_obat_detail')->where('IDRETUR', $retur['ID'])->delete();
					if ($delDetail == false) throw new \Exception("Detail Retur Gagal di Hapus");
					$delRetur = $dbFarmasi->table('t_retur_obat')->where('ID', $retur['ID'])->delete();
					if ($delRetur == false) throw new \Exception("Retur Gagal di Hapus");
				}
			}
			$dbFarmasi->transCommit();
			$db->transCommit();

			return [
				'status' => true,
				'message' => 'Pending Resep Berhasil di Proses'
			];
		} catch (\Exception $e) {
			$dbFarmasi->transRollback();
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'pendingPenjualan()'
			];
		}
	}
	public function ambilObat($id, $ambil)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$data = $ambil == 1 ? ['STATUS' => 'ambil', 'STOP_PELAYANAN' => date('Y-m-d H:i:s')] : ['STATUS' => 'final'];
			$update = $db->table('t_billing_obat')->where('ID', $id)->update($data);
			if ($update == false) {
				$message = $ambil == 1 ? 'Ambil Resep Obat Gagal di Proses' : 'Batal Ambil Resep Obat Gagal di Proses';
				throw new \Exception($message);
			}
			$db->transCommit();

			$message = $ambil == 1 ? 'Ambil Resep Obat Berhasil di Proses' : 'Batal Ambil Resep Obat Berhasil di Proses';
			return [
				'status' => true,
				'message' => $message
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'ambilObat()'
			];
		}
	}
	public function selesaiPenjualan()
	{
		$db        = \Config\Database::connect('dbfarmasi');
		$dbantrian = \Config\Database::connect('dbantrian');
		$db->transBegin();
		$dbantrian->transBegin();
		try {
			$status       = $this->request->getPost('status');
			$khash        = $this->request->getPost('khash');
			$depo         = $this->request->getPost('depo');
			$kode         = $this->request->getPost('kode');
			$jkn          = $this->request->getPost('jkn');
			$isobat       = $this->request->getPost('isobat') ?? '1';
			$total        = $this->request->getPost('total');
			$total_hutang = $this->request->getPost('total_hutang') ?? 0;
			$total_bmhp   = $this->request->getPost('total_bmhp') ?? 0;
			$total_alkes  = $this->request->getPost('total_alkes') ?? 0;
			$total_inacbg = $this->request->getPost('total_inacbg') ?? 0;
			$total_apol   = $this->request->getPost('total_apol') ?? 0;
			$selpenerima    = $this->request->getPost('selpenerima');
			$selpenyiapan   = $this->request->getPost('selpenyiapan');
			$selverifikator = $this->request->getPost('selverifikator');
			$selpenyerahan  = $this->request->getPost('selpenyerahan');
			$detailItems = json_decode($this->request->getPost('detail_items'), true) ?? [];
			if (!$status || !$khash) throw new \Exception('Data tidak lengkap');
			if ($status === 'final') {
				$detail_id     = array_column($detailItems, 'detail_id');
				$obat_id       = array_column($detailItems, 'obat_id');
				$obat_jumlah   = array_column($detailItems, 'obat_jumlah');
				$expired       = array_column($detailItems, 'expired');
				$status_mutasi = array_column($detailItems, 'status_mutasi');
				$nilai_kronis  = array_column($detailItems, 'nilai_kronis');
				$jml_inacbg    = array_column($detailItems, 'jml_inacbg');
				$jml_apol      = array_column($detailItems, 'jml_apol');
				$st_inacbg     = array_column($detailItems, 'st_inacbg');
				$st_apol       = array_column($detailItems, 'st_apol');
				if ($jkn === '1' && $isobat === '1') {
					$updateKronis = $this->updateKronis($detail_id, $nilai_kronis, $jml_inacbg, $jml_apol, $st_inacbg, $st_apol);
					if ($updateKronis['status'] === false) throw new \Exception($updateKronis['message']);
				}
				$dataupdate = [
					'STATUS'        => 'final',
					'TOTAL'         => $total,
					'TOTAL_INACBG'  => $total_inacbg,
					'TOTAL_APOL'    => $total_apol,
					'TOTAL_BMHP'    => $total_bmhp,
					'TOTAL_ALKES'   => $total_alkes,
					'TOTAL_HUTANG'  => $total_hutang,
					'IDPENERIMA'    => $selpenerima ?? null,
					'IDPENYIAPAN'   => $selpenyiapan ?? null,
					'IDVERIFIKATOR' => $selverifikator ?? null,
					'IDPENYERAHAN'  => $selpenyerahan ?? null
				];
				$databill = $db->table('t_billing_obat bo')->select('bo.*, af.STATUS, ar.ID as IDANTREAN, p.JENISPOLY')
					->join('esirs_rshasta.t_pendaftaran d', 'd.IDXDAFTAR = bo.IDXDAFTAR AND d.IDXPASIEN = bo.IDXPASIEN', 'left')
					->join('esirs_rshasta_antrian.antrian_register ar', 'ar.ID = d.ID_ANTREAN', 'left')
					->join('esirs_rshasta_antrian.antrian_farmasi af', 'ar.ID = af.IDREG_ANTRIAN', 'left')
					->join('esirs_rshasta.m_poly p', 'd.KDPOLY = p.ID', 'left')
					->where('bo.KHASH', $khash)->get()->getRowArray();
				if (!$databill) throw new \Exception('Data billing obat tidak ditemukan');
				if ($databill['TOTAL_AWAL'] != $total && (!empty($databill['TOTAL_RETUR']) && $databill['TOTAL_RETUR'] == '0')) {
					$dataupdate['TOTAL_AWAL'] = $total;
				}
				$db->table('t_billing_obat')->where('KHASH', $khash)->update($dataupdate);
				if ($db->affectedRows() == 0) throw new \Exception('Gagal update status penjualan');
				if ($isobat === '1') {
					if (!empty($databill['IDANTREAN']) && !empty($databill['JENISPOLY']) && $databill['JENISPOLY'] == '3') {
						$log = $this->mantrean->log_antrian_insert($dbantrian->table('log_task'), 7, $databill['IDANTREAN'], $databill['IDXDAFTAR']);
						if ($log === false) throw new \Exception('Gagal insert log task antrian');
						$updateantrean = $this->mantrean->antrian_update(['TASK_ID' => '7'], ['ID' => $databill['IDANTREAN']]);
						if ($updateantrean === false) throw new \Exception('Gagal update antrian');
						if ($databill['STATUS'] == 'belum') {
							$hasracik = $db->table('t_billing_obat_detail')->where(['ID_BILLING_OBAT' => $databill['ID'], 'ISRACIK' => '1'])->countAllResults();
							$jenisresep = $hasracik > 1 ? 'racikan' : 'non racikan';
							$updateantreanfarmasi = $this->mantrean->antrian_update(['STATUS' => 'siap', 'JAM_MULAI' => date('Y-m-d H:i:s'), 'JENIS_RESEP' => $jenisresep], ['IDREG_ANTRIAN' => $databill['IDANTREAN']], $dbantrian->table('antrian_farmasi'));
							if ($updateantreanfarmasi === false) throw new \Exception('Gagal update antrian farmasi');
							$updatetotalfarmasi = $this->mantrean->updateantrian_farmasi(date('Y-m-d'), $jenisresep);
							if ($updatetotalfarmasi === false) throw new \Exception('Gagal update total antrian farmasi');
						}
					}
				}
				// kurangi stok
				$updatestok = $this->updateStokPenjualan($db, $obat_id, $obat_jumlah, $expired, $status_mutasi, $depo, 0, $depo, $kode);
				if ($updatestok['status'] === false) throw new \Exception($updatestok['message']);
			} else {
				$obat_id       = array_column($detailItems, 'obat_id');
				$obat_jumlah   = array_column($detailItems, 'obat_jumlah');
				$expired       = array_column($detailItems, 'expired');
				$status_mutasi = array_column($detailItems, 'status_mutasi');
				foreach ($status_mutasi as $k => $sm) {
					if (!empty($sm)) {
						$parts = explode('#', $sm);
						$newParts = array_fill(0, count($parts), '19');
						$status_mutasi[$k] = implode('#', $newParts);
					} else {
						$status_mutasi[$k] = '19';
					}
				}
				$hasretur = $db->table('t_retur_obat')
					->where(['KHASH' => $khash, 'STATUS' => 'proses'])
					->countAllResults();
				if ($hasretur > 0) throw new \Exception('Ada retur yang perlu di proses untuk melanjutkan batal selesai penjualan ini');
				$db->table('t_billing_obat')->where('KHASH', $khash)->update(['STATUS' => 'proses']);
				if ($db->affectedRows() == 0) throw new \Exception('Gagal update status penjualan');
				// tambah stok
				$updatestok = $this->updateTambahStokPenjualan($db, $obat_id, $obat_jumlah, $expired, $status_mutasi, 0, $depo, $depo, $kode);
				if ($updatestok['status'] === false) throw new \Exception($updatestok['message']);
			}
			$db->transCommit();
			$dbantrian->transCommit();
			return [
				'status'  => true,
				'message' => 'Status penjulan berhasil di perbaharui'
			];
		} catch (\Throwable $e) {
			$db->transRollback();
			$dbantrian->transRollback();
			return [
				'status'  => false,
				'message' => $e->getMessage(),
				'method'  => 'selesaiPenjualan()'
			];
		}
	}
	public function saveHutangObat()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$id     		= $this->request->getPost('id');
			$jkn     		= $this->request->getPost('jkn') ?? '0';
			$idbill  		= $this->request->getPost('idbill') ?? [];
			$jumlah_verif  	= $this->request->getPost('jumlah_verif') ?? [];
			$kode_obat      = $this->request->getPost('kode_obat') ?? [];
			if (empty($jumlah_verif)) throw new \Exception('Tidak ada hutang yang diinput');
			$billing = $db->table('t_billing_obat')->where('ID', $id)->get()->getRowArray();
			if (empty($billing)) throw new \Exception('Data billing tidak ditemukan');
			$statusPelunasan = $db->table('f_status_mutasi')->where('KODE', 'PHO')->where('STATUS', 1)->get()->getRowArray();
			if (!$statusPelunasan) throw new \Exception('Status mutasi Pelunasan Hutang Obat (PHO) belum tersedia. Jalankan migration 20260724_batal_hutang_obat.sql.');
			$kode = 'TRSHTG' . date('YmdHis') . rand(100, 999);
			$datahutang = [
				'IDBILL' => $id,
				'IDXDAFTAR' => $billing['IDXDAFTAR'],
				'IDXPASIEN' => $billing['IDXPASIEN'],
				'IDDEPO' => $billing['IDDEPO'],
				'KHASH' => $billing['KHASH'],
				'KODE_TRX' => $kode,
				'STATUS' => 'final',
				'IS_LEGACY' => 0,
				'CREATED_DATE' => date('Y-m-d H:i:s'),
				'CREATED_BY' => session()->get('idp'),
			];
			$db->table('t_hutang_obat')->insert($datahutang);
			$idhutang = $db->insertID();
			$total = 0;
			$proses = 0;
			$idobat = [];
			$jumlahobat = [];
			$expiredobat = [];
			$smutasiobat = [];
			foreach ($idbill as $index => $idb) {
				if (empty($jumlah_verif[$index])) continue;
				$bill = $db->query('SELECT * FROM t_billing_obat_detail WHERE ID = ? FOR UPDATE', [$idb])->getRowArray();
				if (empty($bill)) throw new \Exception('Data hutang obat tidak ditemukan');
				$billingSebelum = $bill;
				$selected_kode_obat = !empty($kode_obat[$index]) ? $kode_obat[$index] : $bill['KODE_OBAT'];
				$selected_nama_obat = $bill['NAMA_OBAT'];
				$selected_harga = $bill['HARGA'];
				if ($selected_kode_obat != $bill['KODE_OBAT']) {
					$new_obat = $db->table('f_obat')->where('ID', $selected_kode_obat)->get()->getRowArray();
					if (empty($new_obat)) throw new \Exception('Obat pengganti tidak ditemukan atau sudah tidak aktif.');
					$selected_nama_obat = $new_obat['BARANG_PROD'] ?? $new_obat['NAMA_OBAT'];
					$selected_harga = $jkn == '1' ? ($new_obat['HARGA_JUAL_BPJS'] ?? 0) : ($new_obat['HARGA_JUAL'] ?? 0);
				}
				$subtotal = $this->helper->clearFormatAngka($jumlah_verif[$index]) * $selected_harga;
				$total += $subtotal;
				$where 		= "AND a.STOK > 0 AND b.ID = '" . $billing['IDDEPO'] . "' AND DATE(a.TGL_EXPIRED) >= CURDATE()";
				$obatDetail = $this->ketersediaanObat($selected_kode_obat, $this->helper->clearFormatAngka($jumlah_verif[$index]), 0, $where);
				if ($obatDetail['jumlah'] > 0) throw new \Exception("Stok obat tidak mencukupi untuk obat {$selected_nama_obat} dengan sisa {$obatDetail['jumlah']}");
				$statusMutasi = array_fill(0, count($obatDetail['idBatch']), (string)$statusPelunasan['ID']);
				$batchlist = empty($bill['KODE_BATCH']) ? [] : explode('#', $bill['KODE_BATCH']);
				$jumlahlist = empty($bill['JUMLAH_BATCH']) ? [] : explode('#', $bill['JUMLAH_BATCH']);
				$hargalist = empty($bill['HARGA_BATCH']) ? [] : explode('#', $bill['HARGA_BATCH']);
				$expiredlist = empty($bill['EXPIRED_DATE']) ? [] : explode('#', $bill['EXPIRED_DATE']);
				$mutasilist = empty($bill['STATUS_MUTASI']) ? [] : explode('#', $bill['STATUS_MUTASI']);
				foreach ($obatDetail['idBatch'] as $detailIndex => $batch) {
					$batch 	= trim($batch);
					$posisi = array_search($batch, array_map('trim', $batchlist));
					if ($posisi !== false) {
						$jumlahlist[$posisi] = (float)$jumlahlist[$posisi]
							+ (float)$obatDetail['jumlahBatch'][$detailIndex];
					} else {
						$batchlist[]   = $batch;
						$jumlahlist[]  = (float)$obatDetail['jumlahBatch'][$detailIndex];
						$hargalist[]   = $jkn == '1' ? $obatDetail['hargaBpjsBatch'][$detailIndex] : $obatDetail['hargaBatch'][$detailIndex];
						$expiredlist[] = $obatDetail['expired'][$detailIndex] ?? '';
						$mutasilist[]  = (string)$statusPelunasan['ID'];
					}
				}
				$new_jumlah_hutang = $bill['JUMLAH_HUTANG'] - $this->helper->clearFormatAngka($jumlah_verif[$index]);
				$new_total_hutang  = $new_jumlah_hutang * $selected_harga;
				$new_total_awal    = $bill['JUMLAH'] * $selected_harga;
				$new_total         = $bill['JUMLAH'] * $selected_harga;
				$new_total_inacbg  = $bill['JUMLAH_INACBG'] * $selected_harga;
				$new_total_apol    = $bill['JUMLAH_APOL'] * $selected_harga;
				$new_total_bmhp    = $bill['JUMLAH_BMHP'] * $selected_harga;
				$new_total_alkes   = $bill['JUMLAH_ALKES'] * $selected_harga;

				$db->table('t_billing_obat_detail')->where('ID', $idb)->update([
					'KODE_OBAT'         => $selected_kode_obat,
					'NAMA_OBAT'         => $selected_nama_obat,
					'HARGA'             => $selected_harga,
					'TOTAL_AWAL'        => $new_total_awal,
					'TOTAL'             => $new_total,
					'JUMLAH_HUTANG' 	=> $new_jumlah_hutang,
					'TOTAL_HUTANG'  	=> $new_total_hutang,
					'TOTAL_INACBG'      => $new_total_inacbg,
					'TOTAL_APOL'        => $new_total_apol,
					'TOTAL_BMHP'        => $new_total_bmhp,
					'TOTAL_ALKES'       => $new_total_alkes,
					'KODE_BATCH'      	=> implode('#', $batchlist),
					'JUMLAH_BATCH'    	=> implode('#', $jumlahlist),
					'HARGA_BATCH'   	=> implode('#', $hargalist),
					'EXPIRED_DATE'    	=> implode('#', $expiredlist),
					'STATUS_MUTASI'   	=> implode('#', $mutasilist),
				]);
				$billingSetelah = $db->table('t_billing_obat_detail')->where('ID', $idb)->get()->getRowArray();
				$datahutangdetail = [
					'IDHUTANG' 			=> $idhutang,
					'IDBILL_DETAIL' 	=> $bill['ID'],
					'KODE_OBAT' 		=> $selected_kode_obat,
					'NAMA_OBAT' 		=> $selected_nama_obat,
					'HARGA' 			=> $selected_harga,
					'JUMLAH_HUTANG' 	=> $bill['JUMLAH_HUTANG'],
					'JUMLAH_VERIF' 		=> $this->helper->clearFormatAngka($jumlah_verif[$index]),
					'TOTAL' 			=> $subtotal,
					'KODE_BATCH'      	=> implode('#', $obatDetail['idBatch']),
					'JUMLAH_BATCH'    	=> implode('#', $obatDetail['jumlahBatch']),
					'HARGA_BATCH'   	=> $jkn == '1' ? implode('#', $obatDetail['hargaBpjsBatch']) : implode('#', $obatDetail['hargaBatch']),
					'EXPIRED_DATE'    	=> implode('#', $obatDetail['expired']),
					'STATUS_MUTASI'   	=> implode('#', $statusMutasi),
					'BISA_DIBATALKAN'  => 1,
					'CATATAN_SYNC'     => 'Snapshot transaksi tersedia',
					'BILLING_SEBELUM'  => json_encode($billingSebelum),
					'BILLING_SETELAH'  => json_encode($billingSetelah),
					'CREATED_DATE' 		=> date('Y-m-d H:i:s'),
				];
				if (!$db->table('t_hutang_obat_detail')->insert($datahutangdetail)) {
					throw new \Exception('Gagal menyimpan detail pelunasan hutang obat.');
				}

				$idobat[] 		= implode('#', $obatDetail['idBatch']);
				$jumlahobat[] 	= implode('#', $obatDetail['jumlahBatch']);
				$expiredobat[] 	= implode('#', $obatDetail['expired']);
				$smutasiobat[] 	= implode('#', $statusMutasi);
				$proses++;
			}
			if ($proses == 0) throw new \Exception("Data hutang obat tidak ditemukan.");
			$db->table('t_hutang_obat')->where('ID', $idhutang)->update(['TOTAL' => $total]);

			// Hitung ulang header
			$totals = $db->table('t_billing_obat_detail')
				->selectSum('TOTAL', 'total')
				->selectSum('TOTAL_AWAL', 'total_awal')
				->selectSum('TOTAL_HUTANG', 'total_hutang')
				->selectSum('TOTAL_INACBG', 'total_inacbg')
				->selectSum('TOTAL_APOL', 'total_apol')
				->selectSum('TOTAL_BMHP', 'total_bmhp')
				->selectSum('TOTAL_ALKES', 'total_alkes')
				->where('ID_BILLING_OBAT', $id)
				->get()->getRowArray();

			$db->table('t_billing_obat')->where('ID', $id)->update([
				'TOTAL'         => $totals['total'] ?? 0,
				'TOTAL_AWAL'    => $totals['total_awal'] ?? 0,
				'TOTAL_HUTANG'  => $totals['total_hutang'] ?? 0,
				'TOTAL_INACBG'  => $totals['total_inacbg'] ?? 0,
				'TOTAL_APOL'    => $totals['total_apol'] ?? 0,
				'TOTAL_BMHP'    => $totals['total_bmhp'] ?? 0,
				'TOTAL_ALKES'   => $totals['total_alkes'] ?? 0,
			]);

			$updatestok = $this->updateStokPenjualan($db, $idobat, $jumlahobat, $expiredobat, $smutasiobat, $billing['IDDEPO'], 0, $billing['IDDEPO'], $kode);
			if ($updatestok['status'] === false) throw new \Exception($updatestok['message']);
			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Hutang obat berhasil di simpan'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'saveHutangObat()'
			];
		}
	}

	private function kurangiBatchBillingHutang(array $billing, array $history): array
	{
		$batch = $billing['KODE_BATCH'] !== '' && $billing['KODE_BATCH'] !== null ? explode('#', $billing['KODE_BATCH']) : [];
		$jumlah = $billing['JUMLAH_BATCH'] !== '' && $billing['JUMLAH_BATCH'] !== null ? explode('#', $billing['JUMLAH_BATCH']) : [];
		$harga = $billing['HARGA_BATCH'] !== '' && $billing['HARGA_BATCH'] !== null ? explode('#', $billing['HARGA_BATCH']) : [];
		$expired = $billing['EXPIRED_DATE'] !== '' && $billing['EXPIRED_DATE'] !== null ? explode('#', $billing['EXPIRED_DATE']) : [];
		$mutasi = $billing['STATUS_MUTASI'] !== '' && $billing['STATUS_MUTASI'] !== null ? explode('#', $billing['STATUS_MUTASI']) : [];
		$historyBatch = explode('#', (string)$history['KODE_BATCH']);
		$historyJumlah = explode('#', (string)$history['JUMLAH_BATCH']);

		foreach ($historyBatch as $i => $batchId) {
			$qtyBatal = (float)($historyJumlah[$i] ?? 0);
			while ($qtyBatal > 0.0005) {
				$pos = array_search(trim($batchId), array_map('trim', $batch), true);
				if ($pos === false) throw new \Exception('Batch pelunasan tidak ditemukan pada billing saat ini.');
				$tersedia = (float)($jumlah[$pos] ?? 0);
				if ($tersedia <= 0) throw new \Exception('Jumlah batch billing tidak valid.');
				$ambil = min($tersedia, $qtyBatal);
				$jumlah[$pos] = $tersedia - $ambil;
				$qtyBatal -= $ambil;
				if ((float)$jumlah[$pos] <= 0.0005) {
					array_splice($batch, $pos, 1);
					array_splice($jumlah, $pos, 1);
					array_splice($harga, $pos, 1);
					array_splice($expired, $pos, 1);
					array_splice($mutasi, $pos, 1);
				}
			}
		}

		return [
			'KODE_BATCH' => implode('#', $batch),
			'JUMLAH_BATCH' => implode('#', $jumlah),
			'HARGA_BATCH' => implode('#', $harga),
			'EXPIRED_DATE' => implode('#', $expired),
			'STATUS_MUTASI' => implode('#', $mutasi),
		];
	}

	private function hitungUlangHeaderBillingHutang($db, int $idBilling): void
	{
		$totals = $db->table('t_billing_obat_detail')
			->selectSum('TOTAL', 'total')
			->selectSum('TOTAL_AWAL', 'total_awal')
			->selectSum('TOTAL_HUTANG', 'total_hutang')
			->selectSum('TOTAL_INACBG', 'total_inacbg')
			->selectSum('TOTAL_APOL', 'total_apol')
			->selectSum('TOTAL_BMHP', 'total_bmhp')
			->selectSum('TOTAL_ALKES', 'total_alkes')
			->where('ID_BILLING_OBAT', $idBilling)
			->get()->getRowArray();

		if (!$db->table('t_billing_obat')->where('ID', $idBilling)->update([
			'TOTAL' => $totals['total'] ?? 0,
			'TOTAL_AWAL' => $totals['total_awal'] ?? 0,
			'TOTAL_HUTANG' => $totals['total_hutang'] ?? 0,
			'TOTAL_INACBG' => $totals['total_inacbg'] ?? 0,
			'TOTAL_APOL' => $totals['total_apol'] ?? 0,
			'TOTAL_BMHP' => $totals['total_bmhp'] ?? 0,
			'TOTAL_ALKES' => $totals['total_alkes'] ?? 0,
		])) {
			throw new \Exception('Gagal menghitung ulang total billing obat.');
		}
	}

	public function batalHutangObat(int $idHutang, string $alasan): array
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			if ($idHutang <= 0) throw new \Exception('ID transaksi hutang tidak valid.');
			if (trim($alasan) === '') throw new \Exception('Alasan pembatalan wajib diisi.');
			$statusBatal = $db->table('f_status_mutasi')->where('KODE', 'BHO')->where('STATUS', 1)->get()->getRowArray();
			if (!$statusBatal) throw new \Exception('Status mutasi Batal Pelunasan Hutang Obat (BHO) belum tersedia.');

			$header = $db->query('SELECT * FROM t_hutang_obat WHERE ID = ? FOR UPDATE', [$idHutang])->getRowArray();
			if (!$header) throw new \Exception('History hutang obat tidak ditemukan.');
			if (($header['STATUS'] ?? 'final') !== 'final') throw new \Exception('Transaksi hutang obat sudah dibatalkan.');
			$details = $db->table('t_hutang_obat_detail')->where('IDHUTANG', $idHutang)->orderBy('ID', 'DESC')->get()->getResultArray();
			if (!$details) throw new \Exception('Detail history hutang obat tidak ditemukan.');

			foreach ($details as $detail) {
				if ((int)($detail['BISA_DIBATALKAN'] ?? 0) !== 1) {
					throw new \Exception($detail['CATATAN_SYNC'] ?: 'Detail hutang tidak dapat dibatalkan.');
				}
				$lebihBaru = $db->query(
					"SELECT COUNT(*) AS JUMLAH
					FROM t_hutang_obat_detail hod
					JOIN t_hutang_obat ho ON ho.ID = hod.IDHUTANG
					WHERE hod.IDBILL_DETAIL = ?
					  AND ho.STATUS = 'final'
					  AND (hod.CREATED_DATE > ? OR (hod.CREATED_DATE = ? AND hod.ID > ?))",
					[$detail['IDBILL_DETAIL'], $detail['CREATED_DATE'], $detail['CREATED_DATE'], $detail['ID']]
				)->getRowArray();
				if ((int)($lebihBaru['JUMLAH'] ?? 0) > 0) {
					throw new \Exception('Batalkan transaksi pelunasan yang lebih baru terlebih dahulu.');
				}

				$current = $db->query('SELECT * FROM t_billing_obat_detail WHERE ID = ? FOR UPDATE', [$detail['IDBILL_DETAIL']])->getRowArray();
				if (!$current) throw new \Exception('Billing detail asal sudah tidak tersedia.');
				$snapshotSebelum = json_decode((string)($detail['BILLING_SEBELUM'] ?? ''), true);
				$snapshotSetelah = json_decode((string)($detail['BILLING_SETELAH'] ?? ''), true);

				if (is_array($snapshotSebelum) && is_array($snapshotSetelah)) {
					foreach (['KODE_OBAT', 'JUMLAH_HUTANG', 'TOTAL_HUTANG', 'KODE_BATCH', 'JUMLAH_BATCH', 'HARGA_BATCH', 'EXPIRED_DATE', 'STATUS_MUTASI'] as $field) {
						if ((string)($current[$field] ?? '') !== (string)($snapshotSetelah[$field] ?? '')) {
							throw new \Exception('Billing ' . $detail['NAMA_OBAT'] . ' sudah berubah setelah pelunasan.');
						}
					}
					$restore = array_intersect_key($snapshotSebelum, array_flip($db->getFieldNames('t_billing_obat_detail')));
					unset($restore['ID']);
				} else {
					if ((string)$current['KODE_OBAT'] !== (string)$detail['KODE_OBAT']) {
						throw new \Exception('Obat billing legacy sudah berbeda sehingga pembatalan ditolak.');
					}
					$restore = $this->kurangiBatchBillingHutang($current, $detail);
					$restore['JUMLAH_HUTANG'] = (float)$current['JUMLAH_HUTANG'] + (float)$detail['JUMLAH_VERIF'];
					$restore['TOTAL_HUTANG'] = $restore['JUMLAH_HUTANG'] * (float)$current['HARGA'];
				}

				$statusBatch = implode('#', array_fill(0, count(explode('#', (string)$detail['KODE_BATCH'])), (string)$statusBatal['ID']));
				$tambahStok = $this->updateTambahStokPenjualan(
					$db,
					[(string)$detail['KODE_BATCH']],
					[(string)$detail['JUMLAH_BATCH']],
					[(string)$detail['EXPIRED_DATE']],
					[$statusBatch],
					0,
					(int)$header['IDDEPO'],
					(int)$header['IDDEPO'],
					$header['KODE_TRX'] . '-BTL'
				);
				if ($tambahStok['status'] === false) throw new \Exception($tambahStok['message']);
				if (!$db->table('t_billing_obat_detail')->where('ID', $detail['IDBILL_DETAIL'])->update($restore)) {
					throw new \Exception('Gagal mengembalikan billing detail ' . $detail['NAMA_OBAT'] . '.');
				}
			}

			$this->hitungUlangHeaderBillingHutang($db, (int)$header['IDBILL']);
			$kodeBatal = $header['KODE_TRX'] . '-BTL';
			if (!$db->table('t_hutang_obat')->where('ID', $idHutang)->update([
				'STATUS' => 'batal',
				'BATAL_DATE' => date('Y-m-d H:i:s'),
				'BATAL_BY' => session()->get('idp'),
				'ALASAN_BATAL' => trim($alasan),
				'KODE_BATAL' => $kodeBatal,
			])) {
				throw new \Exception('Gagal memperbarui status history hutang obat.');
			}

			$db->transCommit();
			return ['status' => true, 'message' => 'Pelunasan hutang obat berhasil dibatalkan.'];
		} catch (\Throwable $e) {
			$db->transRollback();
			return ['status' => false, 'message' => $e->getMessage(), 'method' => 'batalHutangObat()'];
		}
	}
	//e: penjualan

	//s: manage stok
	public function ketersediaanObat($kodeObat, $jumlahObat, $jumlahHutang = 0, $where = '', $order = 'ASC')
	{
		$obat			= $this->qobat($kodeObat)->getRow();
		$obatDetail  	= $this->detail_x_obat($kodeObat, $where, $order)->getResult();
		$jumlah      	= $jumlahObat - $jumlahHutang;
		$jumlahBatch 	= array();
		$hargaBatch 	= array();
		$hargaBpjsBatch = array();
		$idBatch     	= array();
		$expired     	= array();
		$harga       	= $obat->HARGA_JUAL;
		$hargaBpjs   	= $obat->HARGA_JUAL_BPJS;
		$peruntukan  	= $obat->PERUNTUKAN;
		$kategori 	 	= $obat->IDKATEGORI_BARANG;
		if ($jumlah > 0) {
			foreach ($obatDetail as $detail) {
				if ($detail->STOK >= $jumlah) {
					$jumlahBatch[] 		= $jumlah;
					$hargaBatch[]  		= $detail->HARGA_JUAL;
					$hargaBpjsBatch[]  	= $detail->HARGA_JUAL_BPJS;
					$idBatch[]     		= $detail->ID;
					$expired[]     		= $detail->TGL_EXPIRED;
					$jumlah        		= 0;
					break;
				} else {
					$jumlahBatch[] 		= $detail->STOK;
					$hargaBatch[]  		= $detail->HARGA_JUAL;
					$hargaBpjsBatch[]	= $detail->HARGA_JUAL_BPJS;
					$idBatch[]     		= $detail->ID;
					$expired[]     		= $detail->TGL_EXPIRED;
					$jumlah        		= $jumlah - $detail->STOK;
				}
			}
		}
		return array(
			'jumlah'      		=> $jumlah,
			'idBatch'     		=> $idBatch,
			'expired'     		=> $expired,
			'jumlahBatch' 		=> $jumlahBatch,
			'hargaBatch' 		=> $hargaBatch,
			'hargaBpjsBatch' 	=> $hargaBpjsBatch,
			'harga'       		=> $harga,
			'hargaBpjs'   		=> $hargaBpjs,
			'peruntukan'  		=> $peruntukan,
			'kategori'    		=> $kategori,
		);
	}
	public function updateStokPenjualan($db, $id, $jumlah, $expired, $statusMutasi, $depoAsal, $depoTujuan, $depo, $kode, $nobatch = [])
	{
		try {
			$newIdBatch      = array();
			$newExpired      = array();
			$newStatusMutasi = array();
			$idBarang        = array();
			$namaBarang      = array();
			$qty             = array();
			$saldoAllDepo    = array();
			$saldoDepo       = array();
			if (!empty($id)) {
				foreach ($id as $key => $obatList) {
					$list             = explode('#', $obatList);
					$listJumlah       = explode('#', $jumlah[$key]);
					$listExpired      = explode('#', $expired[$key]);
					$listBatch      = explode('#', $nobatch[$key] ?? '');
					$listStatusMutasi = explode('#', $statusMutasi[$key]);
					foreach ($list as $index => $obat_list) {
						if (empty($obat_list)) continue;
						$jumlahKurang = isset($listJumlah[$index]) ? (float)$listJumlah[$index] : 0;
						if ($jumlahKurang < 0) throw new \Exception("Jumlah pengurangan stok tidak valid untuk ID $obat_list.");
						if ($jumlahKurang == 0) continue;
						// Metadata dibaca untuk mutasi; saldo diubah secara atomik oleh database.
						$detail = $db->table('f_obat_detail od')->select('od.*, o.BARANG_PROD')->join('f_obat o', 'o.ID = od.IDOBAT')->where('od.ID', $obat_list)->where('od.STATUSID', 1)->get()->getRowArray();
						if (!$detail) throw new \Exception("Data detail obat ID $obat_list tidak ditemukan atau tidak aktif.");
						$masterLock = $db->query('SELECT ID FROM f_obat WHERE ID = ? AND STATUSID = 1 FOR UPDATE', [$detail['IDOBAT']])->getRowArray();
						if (!$masterLock) throw new \Exception("Data master obat ID {$detail['IDOBAT']} tidak ditemukan.");
						$detailUpdate = $db->table('f_obat_detail')
							->set('STOK', 'STOK - ' . $db->escape($jumlahKurang), false)
							->set('TGL_EXPIRED', $listExpired[$index]);
						if (!empty($listBatch[$index])) $detailUpdate->set('BATCH_FAKTUR', $listBatch[$index]);
						$detailUpdate->where('ID', $detail['ID'])->where('STATUSID', 1)->where('STOK >=', $jumlahKurang)->update();
						if ($db->affectedRows() !== 1) {
							throw new \Exception("Stok batch {$detail['BATCH_FAKTUR']} tidak mencukupi untuk {$detail['BARANG_PROD']} (Kurang: {$this->helper->formatAngka($jumlahKurang, 3)}).");
						}

						$db->table('f_depo_stok')
							->set('STOK', 'STOK - ' . $db->escape($jumlahKurang), false)
							->where('IDOBAT', $detail['IDOBAT'])->where('IDDEPO', $detail['IDDEPO'])
							->where('STOK >=', $jumlahKurang)->update();
						if ($db->affectedRows() !== 1) {
							throw new \Exception("Stok depo tidak mencukupi untuk {$detail['BARANG_PROD']} batch {$detail['BATCH_FAKTUR']}.");
						}
						$depoStokModel = $db->table('f_depo_stok')->select('STOK')->where('IDOBAT', $detail['IDOBAT'])->where('IDDEPO', $detail['IDDEPO'])->get()->getRowArray();
						$newStokDepo = (float) $depoStokModel['STOK'];

						$db->table('f_obat')
							->set('STOK_ALL_DEPO', 'STOK_ALL_DEPO - ' . $db->escape($jumlahKurang), false)
							->where('ID', $detail['IDOBAT'])->where('STATUSID', '1')
							->where('STOK_ALL_DEPO >=', $jumlahKurang)->update();
						if ($db->affectedRows() !== 1) {
							throw new \Exception("Stok seluruh depo tidak mencukupi untuk {$detail['BARANG_PROD']} batch {$detail['BATCH_FAKTUR']}.");
						}
						$obat = $db->table('f_obat')->select('ID, BARANG_PROD, STOK_ALL_DEPO')->where('ID', $detail['IDOBAT'])->get()->getRowArray();
						$newStokAll = (float) $obat['STOK_ALL_DEPO'];
						// new variable for mutasi
						$newIdBatch[]      = $obat_list;
						$newExpired[]      = $listExpired[$index];
						$newStatusMutasi[] = $listStatusMutasi[$index];
						$idBarang[]        = $obat['ID'];
						$namaBarang[]      = $obat['BARANG_PROD'];
						$qty[]             = $jumlahKurang;
						$saldoAllDepo[]    = $newStokAll;
						$saldoDepo[]       = $newStokDepo;
					}
				}
			}
			// insert mutasi
			$mutasi = $this->addMutasi($db, $depo, $depoAsal, $depoTujuan, $idBarang, $namaBarang, $newIdBatch, $newExpired, $newStatusMutasi, $qty, $saldoAllDepo, $saldoDepo, $kode, 'OUT');
			if ($mutasi['status'] === false) throw new \Exception($mutasi['message']);
			return [
				'status' => true,
				'message' => 'Berhasil Update Stok.'
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'updateStokPenjualan()'
			];
		}
	}
	public function updateTambahStokPenjualan($db, $id, $jumlah, $expired, $statusMutasi, $depoAsal, $depoTujuan, $depo, $kode, $nobatch = [], $updateharga = false)
	{
		try {
			$newIdBatch      = array();
			$newExpired      = array();
			$newStatusMutasi = array();
			$idBarang        = array();
			$namaBarang      = array();
			$qty             = array();
			$saldoAllDepo    = array();
			$saldoDepo       = array();
			if (!empty($id)) {
				foreach ($id as $key => $obatList) {
					$list             	= explode('#', $obatList);
					$listJumlah       	= explode('#', $jumlah[$key]);
					$listExpired      	= explode('#', $expired[$key]);
					$listBatch			= explode('#', $nobatch[$key] ?? '');
					$listStatusMutasi 	= explode('#', $statusMutasi[$key]);
					foreach ($list as $index => $obat_list) {
						if (empty($obat_list)) continue;
						$jumlahTambah = isset($listJumlah[$index]) ? (float)$listJumlah[$index] : 0;
						if ($jumlahTambah < 0) throw new \Exception("Jumlah penambahan stok tidak valid untuk ID $obat_list.");
						if ($jumlahTambah == 0) continue;
						// Metadata dibaca untuk harga/mutasi; saldo diubah secara atomik.
						$detail = $db->table('f_obat_detail')->where('ID', $obat_list)->where('STATUSID', 1)->get()->getRowArray();
						if (!$detail) throw new \Exception("Data detail obat ID $obat_list tidak ditemukan atau tidak aktif.");
						$masterLock = $db->query('SELECT ID FROM f_obat WHERE ID = ? AND STATUSID = 1 FOR UPDATE', [$detail['IDOBAT']])->getRowArray();
						if (!$masterLock) throw new \Exception("Data master obat ID {$detail['IDOBAT']} tidak ditemukan.");
						$detailUpdate = $db->table('f_obat_detail')
							->set('STOK', 'COALESCE(STOK, 0) + ' . $db->escape($jumlahTambah), false)
							->set('TGL_EXPIRED', $listExpired[$index]);
						if (!empty($listBatch[$index])) $detailUpdate->set('BATCH_FAKTUR', $listBatch[$index]);
						$detailUpdate->where('ID', $detail['ID'])->where('STATUSID', 1)->update();
						if ($db->affectedRows() !== 1) throw new \Exception("Data detail obat ID $obat_list gagal diupdate.");
						$db->table('f_depo_stok')
							->set('STOK', 'COALESCE(STOK, 0) + ' . $db->escape($jumlahTambah), false)
							->where('IDOBAT', $detail['IDOBAT'])->where('IDDEPO', $detail['IDDEPO'])->update();
						if ($db->affectedRows() === 0) {
							$insertS = $db->table('f_depo_stok')->insert([
								'IDOBAT' => $detail['IDOBAT'],
								'IDDEPO' => $detail['IDDEPO'],
								'STOK' => $jumlahTambah,
							]);
							if (!$insertS) throw new \Exception("Data depo obat ID {$detail['IDOBAT']} gagal disimpan.");
						}
						$depoStokModel = $db->table('f_depo_stok')->select('STOK')->where('IDOBAT', $detail['IDOBAT'])->where('IDDEPO', $detail['IDDEPO'])->get()->getRowArray();
						$newStokDepo = (float) $depoStokModel['STOK'];
						$obatUpdate = $db->table('f_obat')->set(
							'STOK_ALL_DEPO',
							'COALESCE(STOK_ALL_DEPO, 0) + ' . $db->escape($jumlahTambah),
							false
						);
						if ($updateharga == true) {
							$obatUpdate->set([
								'HARGA_JUAL'    => $detail['HARGA_JUAL'],
								'HARGA_JUAL_BPJS' => $detail['HARGA_JUAL_BPJS'] ?? $detail['HPP'],
								'HPP'    		=> $detail['HPP'],
								'HNA'    		=> $detail['HNA'],
								'HNA_BESAR' 	=> $detail['HNA_BESAR'],
								'DISKON'    	=> $detail['DISKON']
							]);
						}
						$obatUpdate->where('ID', $detail['IDOBAT'])->where('STATUSID', '1')->update();
						if ($db->affectedRows() !== 1) throw new \Exception("Data master obat ID {$detail['IDOBAT']} gagal diupdate.");
						$obat = $db->table('f_obat')->select('ID, BARANG_PROD, STOK_ALL_DEPO')->where('ID', $detail['IDOBAT'])->get()->getRowArray();
						$newStokAll = (float) $obat['STOK_ALL_DEPO'];
						// new variable for mutasi
						$newIdBatch[]      = $obat_list;
						$newExpired[]      = $listExpired[$index];
						$newStatusMutasi[] = $listStatusMutasi[$index];
						$idBarang[]        = $obat['ID'];
						$namaBarang[]      = $obat['BARANG_PROD'];
						$qty[]             = $jumlahTambah;
						$saldoAllDepo[]    = $newStokAll;
						$saldoDepo[]       = $newStokDepo;
					}
				}
			}
			// insert mutasi
			$mutasi = $this->addMutasi($db, $depo, $depoAsal, $depoTujuan, $idBarang, $namaBarang, $newIdBatch, $newExpired, $newStatusMutasi, $qty, $saldoAllDepo, $saldoDepo, $kode, 'IN');
			if ($mutasi['status'] === false) throw new \Exception($mutasi['message']);
			return [
				'status' => true,
				'message' => 'Berhasil Update Stok.'
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'updateTambahStokPenjualan()'
			];
		}
	}
	//e: manage stok

	//s: penjualan alkes
	public function saveAlkes()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		$fpost = $this->request->getPost();
		try {
			$penjualanId   = trim($fpost['txtID']);
			$penjualanData = [
				'IDXDAFTAR'       => trim($fpost['idx']),
				'IDXPASIEN'       => trim($fpost['idp']),
				'NORAWAT'         => $fpost['norawat'],
				'USER_INPUT'      => session()->get('idp'),
				'IDRUANG'         => $fpost['unit'],
				'NOTT'            => $fpost['nott'] ?? '',
				'ISOBAT'          => '0',
				'STATUS'          => 'proses',
				'JENIS_RAWAT'     => $fpost['jenisrawat'],
				'TOTAL_AWAL'      => $fpost['totalAll'],
				'TOTAL'           => $fpost['totalAll'],
				// 'PPN'             => ((int) $fpost['jenisrawat'] !== 4 && (int) $fpost['jkn'] === 0) ? ppn() : 0,
				'PPN'             => ppn(),
				'IDDEPO'          => $fpost['iddepo'],
				'KODE_DOKTER'     => $fpost['dpjp'] ?? '',
				'START_PELAYANAN' => date('Y-m-d H:i:s'),
				'TGL_PENJUALAN'   => date_saveto_db($fpost['txttgl']),
			];
			$billingModel = $db->table('t_billing_obat');
			if ($penjualanId != '') {
				$penjualanData['MODDATE'] = date('Y-m-d H:i:s');
				$penjualanData['MOD_BY']  = session()->get('idp');
				$update = $billingModel->where('ID', $penjualanId)->update($penjualanData);
				if ($update == false) throw new \Exception("Gagal update data penjualan dengan id : " . $penjualanId);
			} else {
				$penjualanData['CREATED_DATE']    = date('Y-m-d H:i:s');
				$penjualanData['CREATED_BY']      = session()->get('idp');
				$penjualanData['NOTRX_PENJUALAN'] = 'TRSALKS' . date('YmdHis') . rand(100, 999);
				$khash                            = enc_dec(1, date('ymdHi') . $fpost['idx'] . $fpost['idp'] . session()->get('idp'));
				$khash                            = str_replace('+', '', $khash);
				$penjualanData['KHASH']           = $khash;
				$insert = $billingModel->insert($penjualanData);
				if ($insert == false) throw new \Exception("Gagal insert data penjualan");
				$penjualanId = $db->insertID();
			}
			$billingDetailModel = $db->table('t_billing_obat_detail');
			$delete = $billingDetailModel->where('ID_BILLING_OBAT', $penjualanId)->delete();
			if ($delete == false) throw new \Exception("Gagal delete data penjualan detail dengan id : " . $penjualanId);
			// Ambil detail obat
			$detailRaw  = $fpost['detail_obat'] ?? null;
			$detailList = json_decode((string) $detailRaw, true) ?: [];
			if (empty($detailList)) throw new \Exception("Tidak ada BMHP / ALKES yang disimpan");
			$tBmhp     = 0;
			$tAlkes    = 0;
			$processed = 0;
			foreach ($detailList as $item) {
				$obatId     = $item['obat_id'] ?? null;
				$namaObat   = $item['obat_nama'] ?? null;
				$jumlah     = $this->helper->clearFormatAngka($item['jml'] ?? 0);
				$keterangan = $item['keterangan'] ?? null;
				// Lewati baris kosong
				if (!$obatId || $jumlah <= 0) continue;
				$where 		= "AND a.STOK > 0 AND b.ID = '" . trim($fpost['iddepo']) . "' AND DATE(a.TGL_EXPIRED) >= CURDATE()";
				$obatDetail = $this->ketersediaanObat($obatId, $jumlah, 0, $where);
				if ($obatDetail['jumlah'] > 0) throw new \Exception("Stok obat tidak mencukupi untuk obat " . $namaObat);
				$statusMutasi = array_fill(0, count($obatDetail['idBatch']), '6');
				$harga        = $fpost['jkn'] == '1' ? $obatDetail['hargaBpjs'] : $obatDetail['harga'];
				$subtotal     = $jumlah * $harga;
				if ($obatDetail['kategori'] == '3') $tBmhp += $subtotal;
				else $tAlkes += $subtotal;
				$obat = [
					'ID_BILLING_OBAT' => $penjualanId,
					'KODE_OBAT'       => $obatId,
					'NAMA_OBAT'       => $namaObat,
					'JUMLAH_AWAL'     => $jumlah,
					'JUMLAH'          => $jumlah,
					'JUMLAH_BMHP'     => $obatDetail['kategori'] == '3' ? $jumlah : 0,
					'JUMLAH_ALKES'    => $obatDetail['kategori'] == '2' ? $jumlah : 0,
					'HARGA'           => $harga,
					'TOTAL_AWAL'      => $subtotal,
					'TOTAL'           => $subtotal,
					'TOTAL_BMHP'      => $obatDetail['kategori'] == '3' ? $subtotal : 0,
					'TOTAL_ALKES'     => $obatDetail['kategori'] == '2' ? $subtotal : 0,
					'ISRACIK'         => '0',
					'KODE_BATCH'      => implode('#', $obatDetail['idBatch']),
					'JUMLAH_BATCH'    => implode('#', $obatDetail['jumlahBatch']),
					'HARGA_BATCH'     => $fpost['jkn'] == '1' ? implode('#', $obatDetail['hargaBpjsBatch']) : implode('#', $obatDetail['hargaBatch']),
					'EXPIRED_DATE'    => implode('#', $obatDetail['expired']),
					'STATUS_MUTASI'   => implode('#', $statusMutasi),
					'KETERANGAN'      => $keterangan,
					'CREATED_AT'      => date('Y-m-d H:i:s'),
					'UPDATED_AT'      => date('Y-m-d H:i:s'),
				];
				$insertObat = $billingDetailModel->insert($obat);
				if ($insertObat == false) throw new \Exception("Gagal insert data penjualan detail dengan obat " . $namaObat);
				$processed++;
			}
			if ($processed === 0) throw new \Exception("Tidak ada BMHP / ALKES yang valid untuk disimpan");
			$updatetotal = $billingModel->where('ID', $penjualanId)->update(['TOTAL_BMHP' => $tBmhp, 'TOTAL_ALKES' => $tAlkes]);
			if ($updatetotal == false) throw new \Exception("Gagal update total bmhp & total alkes");
			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Penjualan berhasil disimpan.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'storePenjualanNonpasien()'
			];
		}
	}
	//s: penjualan alkes

	//s: penjualan non pasien
	public function storePenjualanNonpasien()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		$fpost = $this->request->getPost();
		$detailObat  = json_decode($fpost['detail_obat']  ?? '[]', true) ?: [];
		$detailRacik = json_decode($fpost['detail_racik'] ?? '[]', true) ?: [];
		try {
			$penjualanId   = trim($this->request->getPost('txtID'));
			$penjualanData = [
				'NAMA_PASIEN'   => trim(@$fpost['txtpasien']),
				'ALAMAT'        => trim(@$fpost['txtalamat']),
				'USER_INPUT'    => session()->get('idp'),
				'TGL_PENJUALAN' => date_saveto_db(@$fpost['txttgl']),
				'NON_PASIEN'    => 1,
				'TOTAL_AWAL'    => trim(@$fpost['totalAll']),
				'TOTAL'         => trim(@$fpost['totalAll']),
				'PPN'           => ppn(),
				'IDDEPO'        => trim($this->request->getPost('txtDepo'))
			];
			$billingModel = $db->table('t_billing_obat');
			if ($penjualanId != '') {
				$penjualanData['MODDATE'] = date('Y-m-d H:i:s');
				$penjualanData['MOD_BY']  = session()->get('idp');
				$update = $billingModel->where('ID', $penjualanId)->update($penjualanData);
				if ($update == false) throw new \Exception("Gagal update data penjualan dengan id : " . $penjualanId);
			} else {
				$penjualanData['CREATED_DATE']    = date('Y-m-d H:i:s');
				$penjualanData['CREATED_BY']      = session()->get('idp');
				$penjualanData['NOTRX_PENJUALAN'] = 'TRSNPS' . date('YmdHis') . rand(100, 999);
				$khash = enc_dec(1, date('ymdHi') . $fpost['txtpasien'] . $fpost['txtalamat'] . session()->get('idp'));
				$khash = str_replace('+', '', $khash);
				$penjualanData['KHASH'] = $khash;
				$insert = $billingModel->insert($penjualanData);
				if ($insert == false) throw new \Exception("Gagal insert data penjualan");
				$penjualanId = $db->insertID();
			}
			$billingDetailModel = $db->table('t_billing_obat_detail');
			$delete = $billingDetailModel->where('ID_BILLING_OBAT', $penjualanId)->delete();
			if ($delete == false) throw new \Exception("Gagal delete data penjualan detail dengan id : " . $penjualanId);
			// --- Obat non-racikan ---
			foreach ($detailObat as $item) {
				$kodeObat = $item['obat_id'] ?? '';
				if (empty($kodeObat)) continue;
				$where = "AND a.STOK > 0 AND b.ID = '" . trim($this->request->getPost('txtDepo')) . "' AND DATE(a.TGL_EXPIRED) >= CURDATE()";
				$obatDetail = $this->ketersediaanObat($kodeObat, $this->helper->clearFormatAngka($item['jml'] ?? 0), 0, $where);
				if ($obatDetail['jumlah'] > 0) throw new \Exception("Stok obat tidak mencukupi untuk obat " . ($item['nama_obat'] ?? ''));
				$statusMutasi = array_fill(0, count($obatDetail['idBatch']), '6');
				$subtotal    = $this->helper->clearFormatAngka($item['jml'] ?? 0) * $obatDetail['harga'];
				$diskon      = $this->helper->clearFormatAngka($item['diskon'] ?? 0);
				$totaldiskon = $subtotal * $diskon / 100;
				$obat = [
					'ID_BILLING_OBAT' => $penjualanId,
					'KODE_OBAT'       => $kodeObat,
					'NAMA_OBAT'       => $item['nama_obat'] ?? '',
					'JUMLAH_AWAL'     => $this->helper->clearFormatAngka($item['jml'] ?? 0),
					'JUMLAH'          => $this->helper->clearFormatAngka($item['jml'] ?? 0),
					'DISKON'          => $diskon,
					'HARGA'           => $obatDetail['harga'],
					'SUBTOTAL'        => $subtotal,
					'TOTAL_DISKON'    => $totaldiskon,
					'TOTAL_AWAL'      => $this->helper->clearFormatAngka($item['sub_total_obat'] ?? 0),
					'TOTAL'           => $this->helper->clearFormatAngka($item['sub_total_obat'] ?? 0),
					'ISRACIK'         => '0',
					'KODE_BATCH'      => implode('#', $obatDetail['idBatch']),
					'JUMLAH_BATCH'    => implode('#', $obatDetail['jumlahBatch']),
					'HARGA_BATCH'     => implode('#', $obatDetail['hargaBatch']),
					'EXPIRED_DATE'    => implode('#', $obatDetail['expired']),
					'STATUS_MUTASI'   => implode('#', $statusMutasi),
					'CREATED_AT'      => date('Y-m-d H:i:s'),
					'UPDATED_AT'      => date('Y-m-d H:i:s'),
				];
				$insertObat = $billingDetailModel->insert($obat);
				if ($insertObat == false) throw new \Exception("Gagal insert data penjualan detail dengan obat " . ($item['obat_nama'] ?? ''));
			}
			// --- Obat racikan ---
			$racikke = 1;
			foreach ($detailRacik as $racikItem) {
				$children = $racikItem['detail_obat_racik'] ?? [];
				foreach ($children as $child) {
					$kodeObat = $child['obat_racik_id'] ?? '';
					if (empty($kodeObat)) continue;
					$where = "AND a.STOK > 0 AND b.ID = '" . trim($this->request->getPost('txtDepo')) . "' AND DATE(a.TGL_EXPIRED) >= CURDATE()";
					$obatDetail = $this->ketersediaanObat($kodeObat, $this->helper->clearFormatAngka($child['jumlah_id'] ?? 0), 0, $where);
					if ($obatDetail['jumlah'] > 0) throw new \Exception("Stok racikan tidak cukup untuk obat " . ($child['nama_obat_racik'] ?? ''));
					$statusMutasi = array_fill(0, count($obatDetail['idBatch']), '6');
					$subtotal     = $this->helper->clearFormatAngka($child['jumlah_id'] ?? 0) * $obatDetail['harga'];
					$volume       = $child['volume_obat'] ?? '';
					$bagian       = $child['bagian_obat'] ?? '';
					$obatRacik = [
						'ID_BILLING_OBAT' => $penjualanId,
						'KODE_OBAT'       => $kodeObat,
						'NAMA_OBAT'       => $child['nama_obat_racik'] ?? '',
						'JUMLAH_AWAL'     => $this->helper->clearFormatAngka($child['jumlah_id'] ?? 0),
						'JUMLAH'          => $this->helper->clearFormatAngka($child['jumlah_id'] ?? 0),
						'DISKON'          => 0,
						'HARGA'           => $obatDetail['harga'],
						'SUBTOTAL'        => $subtotal,
						'TOTAL_DISKON'    => 0,
						'TOTAL_AWAL'      => $subtotal,
						'TOTAL'           => $subtotal,
						'ISRACIK'         => '1',
						'VOLUME_RACIK'    => $volume === '' ? null : $this->helper->clearFormatAngka($volume),
						'BAGIAN_RACIK'    => $bagian === '' ? null : $bagian,
						'BENTUK_RACIK'    => $racikItem['bentuk_racikan'] ?? '',
						'JUMLAH_RACIK'    => $this->helper->clearFormatAngka($racikItem['jml_racik'] ?? 0),
						'RACIKKE'         => $racikke,
						'KODE_BATCH'      => implode('#', $obatDetail['idBatch']),
						'JUMLAH_BATCH'    => implode('#', $obatDetail['jumlahBatch']),
						'HARGA_BATCH'     => implode('#', $obatDetail['hargaBatch']),
						'EXPIRED_DATE'    => implode('#', $obatDetail['expired']),
						'STATUS_MUTASI'   => implode('#', $statusMutasi),
						'CREATED_AT'      => date('Y-m-d H:i:s'),
						'UPDATED_AT'      => date('Y-m-d H:i:s'),
					];
					$insertRacik = $billingDetailModel->insert($obatRacik);
					if ($insertRacik == false) throw new \Exception("Gagal insert data penjualan detail dengan obat " . ($child['obat_racik_nama'] ?? ''));
				}
				$racikke++;
			}
			$db->transCommit();
			return ['status' => true, 'message' => 'Penjualan berhasil disimpan.'];
		} catch (\Throwable $e) {
			$db->transRollback();
			return [
				'status'  => false,
				'message' => $e->getMessage(),
				'method'  => 'storePenjualanNonpasien()'
			];
		}
	}
	//e: penjualan non pasien

	//s: return obat
	public function detail_retur($tbl, $where = [])
	{

		$dbfarmasi = $this->dbfarmasi->table($tbl);

		$dbfarmasi->select('a.*, m_pasien.NAMA');
		$dbfarmasi->join('esirs_rshasta.m_pasien', 'a.IDXPASIEN = m_pasien.ID', 'left');

		if (!empty($where)) {
			foreach ($where as $key => $value) {
				$dbfarmasi->where($key, $value);
			}
		}

		$query = $dbfarmasi->get();
		return $query->getResultArray();
	}
	public function detail_obatretur($tbl, $where = [])
	{
		$dbfarmasi = $this->dbfarmasi->table($tbl)->select('a.*, bod.JUMLAH as JUMLAH_BILL')
			->join('t_billing_obat_detail bod', 'bod.ID = a.IDBILL_DETAIL');

		if (!empty($where)) {
			foreach ($where as $key => $value) {
				$dbfarmasi->where($key, $value);
			}
		}

		$query = $dbfarmasi->get();
		return $query->getResultArray();
	}
	public function saveReturObat()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$request           = $this->request->getPost();
			$returDetailModel  = $db->table('t_retur_obat_detail');
			$returModel        = $db->table('t_retur_obat');
			$kode              = 'RTRPS' . date('YmdHis') . rand(100, 999);
			$idxPasien     = $request['id_pasien'] ?? null;
			$idxDaftar     = $request['id_daftar'] ?? null;
			$idBillingObat = $request['id_billing_obat'] ?? null;
			$iDepo         = $request['id_depo'] ?? null;
			$khash         = $request['khash'] ?? null;
			$createdBy     = session()->get('idp');
			$jenisRawat    = $request['jenis_rawat'] ?? null;
			$returData = [
				'IDXPASIEN'       => $idxPasien,
				'IDXDAFTAR'       => $idxDaftar,
				'ID_BILLING_OBAT' => $idBillingObat,
				'KODE_TRX'        => $kode,
				'KHASH'           => $khash,
				'IDDEPO'          => $iDepo,
				'JENIS_RAWAT'     => $jenisRawat,
				'CREATED_DATE'    => date('Y-m-d H:i:s'),
				'CREATED_BY'      => $createdBy
			];
			$insert = $returModel->insert($returData);
			if ($insert == false) throw new \Exception("Gagal menyimpan data retur.");
			$idRetur = $db->insertID();
			// Ambil detail obat
			$detailRaw  = $request['detail_retur'] ?? null;
			$detailList = json_decode((string) $detailRaw, true) ?: [];
			$totalRetur = 0;
			$processed  = 0;
			foreach ($detailList as $item) {
				$kodeObat    = $item['obat_id'] ?? null;
				$jumlahRetur = $this->helper->clearFormatAngka($item['jml_retur'] ?? 0);
				$hargaRetur  = $this->helper->clearFormatAngka($item['harga'] ?? 0);
				$subtotal    = $jumlahRetur * $hargaRetur;
				// Lewati retur kosong
				if ($jumlahRetur <= 0) {
					continue;
				}
				$totalRetur += $subtotal;
				$detailData = [
					'IDRETUR'           => $idRetur,
					'IDBILL_DETAIL'     => $item['id'] ?? null,
					'KODE_OBAT'         => $kodeObat,
					'NAMA_OBAT'         => $item['nama_obat'] ?? '',
					'JUMLAH'            => ($item['jml'] ?? 0),
					'JUMLAHRETUR_MINTA' => $jumlahRetur,
					'HARGA'             => $hargaRetur,
					'TOTAL'             => $subtotal,
					'KODE_BATCH'        => $item['batch'] ?? '',
					'EXPIRED_DATE'      => $item['expired'] ?? '',
					'JENIS_OBAT'        => 'regular',
					'CREATED_DATE'      => date('Y-m-d H:i:s')
				];
				$insertDetail = $returDetailModel->insert($detailData);
				if ($insertDetail == false) {
					throw new \Exception("Gagal menyimpan data retur detail dengan obat " . ($item['nama_obat'] ?? ''));
				}
				$processed++;
			}
			if ($processed === 0) {
				throw new \Exception("Tidak ada obat yang diretur, isi jumlah retur untuk minimal 1 obat.");
			}
			$returModel->where('ID', $idRetur)->update(['TOTAL' => $totalRetur]);
			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Data retur berhasil disimpan.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'saveReturObat()'
			];
		}
	}
	public function updateReturObat()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$id 	= $this->request->getPost('id');
			$status = $this->request->getPost('status');
			if (empty($id) || !in_array($status, ['final', 'batal'], true)) throw new \Exception("Parameter retur tidak ada atau tidak sesuai");
			if ($status == 'batal') {
				$db->table('t_retur_obat')->where('ID', $id)->update(['STATUS' => 'batal']);
			} else {
				$detailRaw  = $this->request->getPost('detail_retur');
				$detailList = json_decode((string) $detailRaw, true) ?: [];
				$jumlahMap  = [];
				foreach ($detailList as $item) {
					$detId = $item['idretur'] ?? null;
					if ($detId === null) {
						continue;
					}
					$jumlahMap[$detId] = $item['jumlah_verif'] ?? 0;
				}
				$returDetailModel   = $db->table('t_retur_obat_detail');
				$returModel   		= $db->table('t_retur_obat');
				$billingDetailModel = $db->table('t_billing_obat_detail');
				$billingModel 		= $db->table('t_billing_obat');
				$retur				= $returModel->where('ID', $id)->get()->getRowArray();
				if (empty($retur)) throw new \Exception("Retur tidak ditemukan");
				if ($retur['STATUS'] !== 'proses') throw new \Exception('Retur ini sudah diproses sebelumnya.');
				$billingHeaderBefore = $billingModel->where('ID', $retur['ID_BILLING_OBAT'])->get()->getRowArray();
				if (!$billingHeaderBefore) throw new \Exception('Billing obat tidak ditemukan.');
				$returDetail		= $returDetailModel->where('IDRETUR', $retur['ID'])->get()->getResultArray();
				$depo 				= $retur['IDDEPO'];
				$batchlist        	= array();
				$jumlahlist       	= array();
				$hargalist       	= array();
				$expiredlist      	= array();
				$statusMutasilist 	= array();
				$totalKurang 		= 0;
				$totalInacbgKurang 	= 0;
				$totalApolKurang 	= 0;
				$totalBmhpKurang 	= 0;
				$totalAlkesKurang 	= 0;
				$totalHutangKurang 	= 0;
				$totalRetur 		= 0;
				foreach ($returDetail as $detail) {
					$jumlahRetur 		= $this->helper->clearFormatAngka($jumlahMap[$detail['ID']] ?? 0);
					$hargaRetur 		= $detail['HARGA'];
					$subtotal 			= $jumlahRetur * $hargaRetur;
					$totalRetur 		+= $subtotal;
					$bill               = $db->table('t_billing_obat_detail bod')->select('bod.*, o.IDKATEGORI_BARANG as KATEGORI')
						->join('f_obat o', 'o.ID = bod.KODE_OBAT')
						->where('bod.ID', $detail['IDBILL_DETAIL'])->get()->getRowArray();
					if ($bill['JUMLAH'] < $jumlahRetur) throw new \Exception("Jumlah obat " . $bill['NAMA_OBAT'] . " sisa : " . $bill['JUMLAH'] . " tidak valid jika dikurangi " . $jumlahRetur);
					$jRetur             = $jumlahRetur;
					$batch              = array();
					$jumlah             = array();
					$harga             	= array();
					$expired            = array();
					$statusMutasi       = array();
					$batchSimpan        = array();
					$jumlahSimpan       = array();
					$hargaSimpan       	= array();
					$expiredSimpan      = array();
					$statusMutasiSimpan = array();
					$data                = array();
					if ($jumlahRetur > 0) {
						$batchArr           = explode('#', $bill['KODE_BATCH']);
						$jumlahArr          = explode('#', $bill['JUMLAH_BATCH']);
						$hargaArr 			= explode('#', $bill['HARGA_BATCH']);
						$ExpiredArr         = explode('#', $bill['EXPIRED_DATE']);
						$statusMutasiArr    = explode('#', $bill['STATUS_MUTASI']);
						if (!empty($batchArr)) {
							for ($i = count($batchArr); $i > 0; $i--) {
								if ($jRetur >= (float)$jumlahArr[$i - 1] && $jRetur != 0) {
									$batch[]        = $batchArr[$i - 1];
									$jumlah[]       = (float)$jumlahArr[$i - 1];
									$harga[]       	= $hargaArr[$i - 1];
									$expired[]      = $ExpiredArr[$i - 1];
									$statusMutasi[] = $statusMutasiArr[$i - 1];
									$jRetur        -= (float)$jumlahArr[$i - 1];
								} else {
									if ($jRetur == 0) {
										$batchSimpan[]        	= $batchArr[$i - 1];
										$jumlahSimpan[]       	= (float)$jumlahArr[$i - 1];
										$hargaSimpan[]       	= $hargaArr[$i - 1];
										$expiredSimpan[]      	= $ExpiredArr[$i - 1];
										$statusMutasiSimpan[] 	= $statusMutasiArr[$i - 1];
									} else {
										$batch[]              	= $batchArr[$i - 1];
										$jumlah[]             	= $jRetur;
										$harga[]            	= $hargaArr[$i - 1];
										$expired[]            	= $ExpiredArr[$i - 1];
										$statusMutasi[]       	= $statusMutasiArr[$i - 1];
										$batchSimpan[]        	= $batchArr[$i - 1];
										$jumlahSimpan[]       	= (float)$jumlahArr[$i - 1] - $jRetur;
										$hargaSimpan[]      	= $hargaArr[$i - 1];
										$expiredSimpan[]      	= $ExpiredArr[$i - 1];
										$statusMutasiSimpan[] 	= $statusMutasiArr[$i - 1];
										$jRetur               	= 0;
									}
								}
							}
						}
						$jml = $bill['JUMLAH'] - $jumlahRetur;
						if ($jml == 0) {
							$kronis 			= 0;
							$jInacbg 			= 0;
							$jApol 				= 0;
							$jBmhp 				= 0;
							$jAlkes 			= 0;
							$jHutang 			= 0;
							$st 				= 0;
							$stInacbg 			= 0;
							$stApol				= 0;
							$stBmhp				= 0;
							$stAlkes			= 0;
							$stHutang			= 0;
						} else {
							if ($jumlahRetur > ($bill['JUMLAH'] - $bill['JUMLAH_HUTANG'])) $jHutang = $bill['JUMLAH_HUTANG'] - ($jumlahRetur - ($bill['JUMLAH'] - $bill['JUMLAH_HUTANG']));
							else $jHutang = $bill['JUMLAH_HUTANG'];
							$stHutang = $bill['HARGA'] * $jHutang;
							$st = $bill['HARGA'] * $jml;
							if (in_array($bill['KATEGORI'], ['2', '3'])) {
								$kronis 			= 0;
								$jInacbg 			= 0;
								$jApol 				= 0;
								$jBmhp 				= $bill['KATEGORI'] == '3' ? $jml : 0;
								$jAlkes 			= $bill['KATEGORI'] == '2' ? $jml : 0;
								$stInacbg 			= 0;
								$stApol				= 0;
								$stBmhp				= $bill['KATEGORI'] == '3' ? $st : 0;
								$stAlkes			= $bill['KATEGORI'] == '2' ? $st : 0;
							} else {
								if ($bill['KRONIS'] == 1) {
									$kronis 	= 0;
									$jInacbg	= 0;
									$jApol 		= 0;
									$jBmhp 		= 0;
									$jAlkes 	= 0;
									if ($bill['PERUNTUKAN_KRONIS'] == 1) {
										$kronis		= 1;
										$jInacbg 	= $jml < 1 ? $jml : 1;
										$jApol 		= $jml - $jInacbg;
									} else {
										$signa      = $db->table('f_signa')->where('ID', $bill['IDSIGNA'])->get()->getRowArray();
										$kronis		= (floor($jml / $signa['JUMLAH'])) == 30 ? 1 : ((ceil($jml / $signa['JUMLAH'])) == 30 ? 1 : 0);
										$jInacbg	= $kronis == 1 ? (floor(($jml / 30) * 7)) : $jml;
										$jApol		= $kronis == 1 ? (ceil(($jml / 30) * 23)) : 0;
									}
									$stInacbg 	= $bill['HARGA'] * $jInacbg;
									$stApol 	= $bill['HARGA'] * $jApol;
									$stBmhp 	= 0;
									$stAlkes 	= 0;
								} else {
									$kronis		= 0;
									$jInacbg 	= $jml;
									$jApol 		= 0;
									$jBmhp 		= 0;
									$jAlkes 	= 0;
									$stInacbg 	= $st;
									$stApol 	= 0;
									$stBmhp 	= 0;
									$stAlkes 	= 0;
								}
							}
						}
						$totalKurang		+= ($bill['TOTAL'] - $st);
						$totalInacbgKurang 	+= ($bill['TOTAL_INACBG'] - $stInacbg);
						$totalApolKurang 	+= ($bill['TOTAL_APOL'] - $stApol);
						$totalBmhpKurang 	+= ($bill['TOTAL_BMHP'] - $stBmhp);
						$totalAlkesKurang 	+= ($bill['TOTAL_ALKES'] - $stAlkes);
						$totalHutangKurang 	+= ($bill['TOTAL_HUTANG'] - $stHutang);
						$data = [
							'KODE_BATCH'   	=> implode('#', array_reverse($batchSimpan)),
							'JUMLAH_BATCH' 	=> implode('#', array_reverse($jumlahSimpan)),
							'HARGA_BATCH' 	=> implode('#', array_reverse($hargaSimpan)),
							'EXPIRED_DATE' 	=> implode('#', array_reverse($expiredSimpan)),
							'STATUS_MUTASI'	=> implode('#', array_reverse($statusMutasiSimpan)),
							'KRONIS'    	=> $kronis,
							'JUMLAH'       	=> $jml,
							'JUMLAH_INACBG'	=> $jInacbg,
							'JUMLAH_APOL'	=> $jApol,
							'JUMLAH_BMHP'	=> $jBmhp,
							'JUMLAH_ALKES'	=> $jAlkes,
							'JUMLAH_HUTANG' => $jHutang,
							'JUMLAH_RETUR'	=> $jumlahRetur + ($bill['JUMLAH_RETUR'] ?? 0),
							'TOTAL'       	=> $st,
							'TOTAL_INACBG'  => $stInacbg,
							'TOTAL_APOL'    => $stApol,
							'TOTAL_BMHP'    => $stBmhp,
							'TOTAL_ALKES'   => $stAlkes,
							'TOTAL_Hutang'  => $stHutang,
							'TOTAL_RETUR'   => $subtotal + ($bill['TOTAL_RETUR'] ?? 0),
						];
						$update = $billingDetailModel->where('ID', $detail['IDBILL_DETAIL'])->update($data);
						if ($update == false) throw new \Exception("Gagal update data billing detail dengan obat " . $detail['NAMA_OBAT']);
					}
					$batchlist[]        = implode('#', $batch);
					$jumlahlist[]       = implode('#', $jumlah);
					$hargalist[]       	= implode('#', $harga);
					$expiredlist[]      = implode('#', $expired);
					$statusMutasilist[] = implode('#', array_fill(0, count($statusMutasi), '16'));
					$detailData = [
						'JUMLAH' 			=> $bill['JUMLAH'],
						'JUMLAHRETUR_VERIF' => $jumlahRetur,
						'TOTAL'  			=> $subtotal,
						'KODE_BATCH'    	=> implode('#', $batch),
						'JUMLAH_BATCH'  	=> implode('#', $jumlah),
						'HARGA_BATCH'  		=> implode('#', $harga),
						'EXPIRED_DATE'  	=> implode('#', $expired),
						'STATUS_MUTASI' 	=> implode('#', $statusMutasi),
						'BILLING_SEBELUM_RETUR' => json_encode($bill),
						'BILLING_SETELAH_RETUR' => json_encode(array_merge($bill, $data ?? [])),
						'UPDATED_DATE'  	=> date('Y-m-d H:i:s')
					];
					$insertDetail = $returDetailModel->where('ID', $detail['ID'])->update($detailData);
					if ($insertDetail == false) throw new \Exception("Gagal menyimpan data retur detail dengan obat " . $detail['NAMA_OBAT']);
				}
				$billtotal = $billingModel->where('ID', $retur['ID_BILLING_OBAT'])->get()->getRowArray();
				if ($billtotal['STATUS'] != 'final' && $billtotal['STATUS'] != 'ambil') throw new \Exception("Resep sedang di proses ulang oleh farmasi");
				$totalall 		= $billtotal['TOTAL'];
				$totalallinacbg = $billtotal['TOTAL_INACBG'];
				$totalallapol 	= $billtotal['TOTAL_APOL'];
				$totalallbmhp 	= $billtotal['TOTAL_BMHP'];
				$totalallalkes 	= $billtotal['TOTAL_ALKES'];
				$totalallhutang = $billtotal['TOTAL_HUTANG'];
				$totalallretur 	= 0;
				$hasretur = $returModel->where('ID_BILLING_OBAT', $retur['ID_BILLING_OBAT'])->where('STATUS', 'final')->countAllResults();
				if ($hasretur > 0) $totalallretur = $billtotal['TOTAL_RETUR'];
				$returModel->where('ID', $retur['ID'])->update([
					'STATUS' 		=> 'final',
					'TOTAL' 		=> $totalRetur,
					'BILLING_HEADER_SEBELUM_RETUR' => json_encode($billingHeaderBefore),
					'UPDATED_DATE' 	=> date('Y-m-d H:i:s'),
					'UPDATED_BY' 	=> session()->get('idp'),
				]);
				$updateStok = $this->updateTambahStokPenjualan($db, $batchlist, $jumlahlist, $expiredlist, $statusMutasilist, 0, $depo, $depo, $retur['KODE_TRX']);
				if ($updateStok['status'] === false) throw new \Exception($updateStok['message']);
				foreach ($returDetail as $indexDetail => $detailReturSnapshot) {
					$stokSnapshot = [];
					foreach (array_filter(explode('#', $batchlist[$indexDetail] ?? '')) as $idBatchSnapshot) {
						$batchSnapshot = $db->table('f_obat_detail')->select('ID, STOK')->where('ID', $idBatchSnapshot)->get()->getRowArray();
						if (!$batchSnapshot) throw new \Exception('Batch hasil retur tidak ditemukan saat menyimpan snapshot.');
						$stokSnapshot[(string)$batchSnapshot['ID']] = (float)$batchSnapshot['STOK'];
					}
					if (!$returDetailModel->where('ID', $detailReturSnapshot['ID'])->update([
						'STOK_SETELAH_RETUR' => json_encode($stokSnapshot)
					])) throw new \Exception('Gagal menyimpan snapshot stok retur.');
				}
				$data = [
					'TOTAL'			=> $totalall - $totalKurang,
					'TOTAL_RETUR'	=> $totalallretur + $totalRetur,
					'TOTAL_INACBG'	=> $totalallinacbg - $totalInacbgKurang,
					'TOTAL_APOL'	=> $totalallapol - $totalApolKurang,
					'TOTAL_BMHP'	=> $totalallbmhp - $totalBmhpKurang,
					'TOTAL_ALKES'	=> $totalallalkes - $totalAlkesKurang,
					'TOTAL_HUTANG'	=> $totalallhutang - $totalHutangKurang,
				];
				$updateBill = $billingModel->where('ID', $retur['ID_BILLING_OBAT'])->update($data);
				if ($updateBill == false) throw new \Exception('Gagal update total data billing');
				$billingHeaderAfter = array_merge($billingHeaderBefore, $data);
				if (!$returModel->where('ID', $retur['ID'])->update([
					'BILLING_HEADER_SETELAH_RETUR' => json_encode($billingHeaderAfter)
				])) throw new \Exception('Gagal menyimpan snapshot billing retur.');
			}
			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Data retur berhasil disimpan.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'updateReturObat()'
			];
		}
	}

	public function cancelReturObat($id)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$statusBatalRetur = $db->table('f_status_mutasi')->where('KODE', 'BRP')->where('STATUS', 1)->get()->getRowArray();
			if (!$statusBatalRetur) throw new \Exception('Status mutasi Batal Retur Pasien (BRP) belum tersedia. Jalankan SQL status mutasi terbaru.');
			$retur = $db->query('SELECT * FROM t_retur_obat WHERE ID = ? FOR UPDATE', [$id])->getRowArray();
			if (!$retur) throw new \Exception('Data retur tidak ditemukan.');
			if ($retur['STATUS'] !== 'final') throw new \Exception('Hanya retur final yang dapat dibatalkan.');
			$billingHeaderBefore = json_decode((string)($retur['BILLING_HEADER_SEBELUM_RETUR'] ?? ''), true);
			$billingHeaderAfter = json_decode((string)($retur['BILLING_HEADER_SETELAH_RETUR'] ?? ''), true);
			if (!$billingHeaderBefore || !$billingHeaderAfter) {
				throw new \Exception('Retur lama belum memiliki snapshot billing sehingga tidak aman untuk dibatalkan.');
			}

			$billingHeaderCurrent = $db->query('SELECT * FROM t_billing_obat WHERE ID = ? FOR UPDATE', [$retur['ID_BILLING_OBAT']])->getRowArray();
			$headerKritis = ['TOTAL', 'TOTAL_RETUR', 'TOTAL_INACBG', 'TOTAL_APOL', 'TOTAL_BMHP', 'TOTAL_ALKES', 'TOTAL_HUTANG', 'STATUS'];
			foreach ($headerKritis as $field) {
				if ((string)($billingHeaderCurrent[$field] ?? '') !== (string)($billingHeaderAfter[$field] ?? '')) {
					throw new \Exception('Billing obat sudah berubah setelah retur sehingga pembatalan ditolak.');
				}
			}

			$details = $db->table('t_retur_obat_detail')->where('IDRETUR', $id)->get()->getResultArray();
			if (!$details) throw new \Exception('Detail retur tidak ditemukan.');
			foreach ($details as $detail) {
				$before = json_decode((string)($detail['BILLING_SEBELUM_RETUR'] ?? ''), true);
				$after = json_decode((string)($detail['BILLING_SETELAH_RETUR'] ?? ''), true);
				$stokSnapshot = json_decode((string)($detail['STOK_SETELAH_RETUR'] ?? ''), true);
				if (!$before || !$after || !is_array($stokSnapshot)) {
					throw new \Exception('Snapshot detail retur tidak lengkap sehingga pembatalan ditolak.');
				}

				$currentBillDetail = $db->query('SELECT * FROM t_billing_obat_detail WHERE ID = ? FOR UPDATE', [$detail['IDBILL_DETAIL']])->getRowArray();
				$detailKritis = ['JUMLAH', 'JUMLAH_RETUR', 'TOTAL', 'TOTAL_RETUR', 'KODE_BATCH', 'JUMLAH_BATCH', 'EXPIRED_DATE'];
				foreach ($detailKritis as $field) {
					if ((string)($currentBillDetail[$field] ?? '') !== (string)($after[$field] ?? '')) {
						throw new \Exception('Rincian billing ' . $detail['NAMA_OBAT'] . ' sudah berubah setelah retur.');
					}
				}

				$batchIds = array_filter(explode('#', (string)$detail['KODE_BATCH']));
				$jumlahBatch = array_filter(explode('#', (string)$detail['JUMLAH_BATCH']), static fn($value) => $value !== '');
				$expiredBatch = array_filter(explode('#', (string)$detail['EXPIRED_DATE']), static fn($value) => $value !== '');
				foreach ($batchIds as $batchId) {
					$batch = $db->query('SELECT ID, STOK FROM f_obat_detail WHERE ID = ? FOR UPDATE', [$batchId])->getRowArray();
					if (!$batch || !array_key_exists((string)$batchId, $stokSnapshot)) throw new \Exception('Snapshot batch retur tidak lengkap.');
					if (abs((float)$batch['STOK'] - (float)$stokSnapshot[(string)$batchId]) > 0.0005) {
						throw new \Exception('Stok hasil retur ' . $detail['NAMA_OBAT'] . ' sudah berubah sehingga tidak dapat dibatalkan.');
					}
				}
				if ($batchIds) {
					$statusBatalBatch = implode('#', array_fill(0, count($batchIds), (string)$statusBatalRetur['ID']));
					$kurangiStok = $this->updateStokPenjualan($db, [(string)$detail['KODE_BATCH']], [(string)$detail['JUMLAH_BATCH']], [(string)$detail['EXPIRED_DATE']], [$statusBatalBatch], $retur['IDDEPO'], 0, $retur['IDDEPO'], $retur['KODE_TRX'] . '-BTL');
					if ($kurangiStok['status'] === false) throw new \Exception($kurangiStok['message']);
				}

				$restoreDetail = array_intersect_key($before, array_flip($db->getFieldNames('t_billing_obat_detail')));
				unset($restoreDetail['ID']);
				if (!$db->table('t_billing_obat_detail')->where('ID', $detail['IDBILL_DETAIL'])->update($restoreDetail)) {
					throw new \Exception('Gagal mengembalikan billing detail ' . $detail['NAMA_OBAT'] . '.');
				}
				$db->table('t_retur_obat_detail')->where('ID', $detail['ID'])->update([
					'JUMLAHRETUR_VERIF' => 0,
					'KODE_BATCH' => '',
					'JUMLAH_BATCH' => '',
					'HARGA_BATCH' => '',
					'EXPIRED_DATE' => '',
					'STATUS_MUTASI' => '',
					'BILLING_SEBELUM_RETUR' => null,
					'BILLING_SETELAH_RETUR' => null,
					'STOK_SETELAH_RETUR' => null,
					'UPDATED_DATE' => date('Y-m-d H:i:s')
				]);
			}

			$restoreHeader = array_intersect_key($billingHeaderBefore, array_flip($db->getFieldNames('t_billing_obat')));
			unset($restoreHeader['ID']);
			// TOTAL_TAGIHAN kolom generated, ikut terhitung ulang dari TOTAL + PPN.
			foreach (self::BILLING_OBAT_GENERATED as $generated) unset($restoreHeader[$generated]);
			if (!$db->table('t_billing_obat')->where('ID', $retur['ID_BILLING_OBAT'])->update($restoreHeader)) {
				throw new \Exception('Gagal mengembalikan total billing obat.');
			}
			if (!$db->table('t_retur_obat')->where('ID', $id)->update([
				'STATUS' => 'proses',
				'TOTAL' => 0,
				'UPDATED_DATE' => date('Y-m-d H:i:s'),
				'UPDATED_BY' => session()->get('idp'),
				'BILLING_HEADER_SEBELUM_RETUR' => null,
				'BILLING_HEADER_SETELAH_RETUR' => null
			])) throw new \Exception('Gagal mengembalikan retur ke proses.');
			if ($db->transStatus() === false) throw new \Exception('Transaksi pembatalan retur gagal.');

			$db->transCommit();
			return ['status' => true, 'message' => 'Retur berhasil dibatalkan dan dikembalikan ke proses untuk diverifikasi ulang.'];
		} catch (\Throwable $e) {
			$db->transRollback();
			return ['status' => false, 'message' => $e->getMessage(), 'method' => 'cancelReturObat()'];
		}
	}
	//e: return obat

	//s: opname
	public function saveOpname()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();

		try {
			$json  = $this->request->getJSON(true);
			$items = $json['items'] ?? [];
			if (count($items) === 0) throw new \Exception('Belum ada data barang yang diisi.');
			$idOpname = $json['id_opname'];
			$opnameData = [
				'TANGGAL_OPNAME' => date_saveto_db($json['tanggal_opname'], 1),
				'IDDEPO'         => $json['depo'],
				'KETERANGAN'     => $json['keterangan'],
				'STATUS'         => 'draft',
			];
			$opnameModel       = $db->table('t_opname');
			$opnameDetailModel = $db->table('t_opname_detail');
			if ($idOpname) {
				// Update data opname
				$opnameData['UPDATED_AT'] 	= date('Y-m-d H:i:s');
				$opnameData['UPDATED_BY'] 	= session()->get('idp');
				$update 					= $opnameModel->where('ID', $idOpname)->update($opnameData);
				if ($update == false) throw new \Exception('Opname gagal diupdate dengan id ' . $idOpname);
				$opnameID = $idOpname;
				// Hapus detail lama
				$delete = $opnameDetailModel->where('ID_OPNAME', $opnameID)->delete();
				if ($delete == false) throw new \Exception('Detail opname gagal dihapus dengan id ' . $idOpname);
			} else {
				// Insert data opname baru
				$opnameData['KODE_OPNAME'] 	= 'OPNFRM' . date('YmdHis') . rand(100, 999);
				$opnameData['CREATED_AT']  	= date('Y-m-d H:i:s');
				$opnameData['CREATED_BY']  	= session()->get('idp');
				$insert 					= $opnameModel->insert($opnameData);
				if ($insert == false) throw new \Exception('Opname gagal disimpan');
				$opnameID = $db->insertID();
			}
			$totalAktual  = 0;
			$totalSelisih = 0;
			foreach ($items as $item) {
				$stokAktual = (float) $this->helper->clearFormatAngka($item['jumlah_aktual']);
				$stokSistem = (float) $item['stok_sistem'];
				$selisih = $stokAktual - $stokSistem;
				// STATUS dipertahankan untuk kompatibilitas: 0 = kurang/sesuai, 1 = lebih.
				$status = $selisih > 0 ? 1 : 0;
				$subTotalAktual   = $stokAktual * $item['hpp'];
				$totalAktual 	 += $subTotalAktual;
				$subTotalSelisih  = $selisih * $item['hpp'];
				$totalSelisih 	 += $subTotalSelisih;
				$opnameDetailData = [
					'ID_OPNAME'      	=> $opnameID,
					'ID_OBAT'        	=> $item['obat_id'] ?? null,
					'NAMA_OBAT'      	=> $item['nama_obat'] ?? null,
					'BATCH_FAKTUR'      => $item['batch_faktur'] ?? null,
					'EXPIRED_DATE'   	=> date_saveto_db($item['tgl_expired'] ?? date('Y-m-d'), 1),
					'KODE_BATCH'     	=> $item['batch_id'],
					'STOK_SISTEM'    	=> $item['stok_sistem'],
					'STOK_AKTUAL'    	=> $stokAktual,
					'SELISIH'        	=> $selisih,
					'STATUS_MUTASI'  	=> $item['alasan'],
					'STATUS'         	=> $status,
					'HPP'         	 	=> $item['hpp'],
					'SUB_TOTAL_AKTUAL'  => $subTotalAktual,
					'SUB_TOTAL_SELISIH' => $subTotalSelisih,
					'CREATED_AT'     	=> date('Y-m-d H:i:s'),
					'UPDATED_AT'     	=> date('Y-m-d H:i:s'),
				];
				$insertDetail = $opnameDetailModel->insert($opnameDetailData);
				if ($insertDetail == false) throw new \Exception('Detail opname gagal disimpan dengan id ' . $opnameID);
			}
			$opnameData['TOTAL_AKTUAL'] 	= $totalAktual;
			$opnameData['TOTAL_SELISIH'] 	= $totalSelisih;
			$updateTotal 					= $opnameModel->where('ID', $opnameID)->update($opnameData);
			if ($updateTotal == false) throw new \Exception('Total opname gagal diupdate dengan id ' . $opnameID);
			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Data opname berhasil disimpan.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'saveOpname()'
			];
		}
	}
	public function updateStatusOpname()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$body = json_decode($this->request->getBody(), true);
			if (json_last_error() !== JSON_ERROR_NONE) {
				throw new \Exception("Format JSON tidak valid");
			}
			$btn = $body['btn'] ?? null;
			$id  = $body['id']  ?? null;
			if (!$btn || !$id) {
				throw new \Exception("Data tidak lengkap");
			}
			$opnameRow = $db->table('t_opname')->where('ID', $id)->get()->getRowArray();
			if (!$opnameRow) {
				throw new \Exception("Data opname tidak ditemukan");
			}
			$depo = $opnameRow['IDDEPO'];
			$kode = $opnameRow['KODE_OPNAME'];
			$opname = $db->table('t_opname');
			$dataOpname = $btn == 'submitted'
				? ['STATUS' => $btn, 'SUBMITTED_BY' => session()->get('idp')]
				: ['STATUS' => $btn, 'VALIDATED_BY' => session()->get('idp')];
			$updated = $opname->where('ID', $id)->update($dataOpname);
			if (!$updated) {
				throw new \Exception("Data gagal diubah");
			}
			if ($btn == 'approved') {
				$items = $db->table('t_opname_detail')->where('ID_OPNAME', $id)->get()->getResultArray();
				if (empty($items)) {
					throw new \Exception("Data detail opname tidak ditemukan");
				}
				$tambahIds = $tambahJumlah = $tambahBatch = $tambahExpired = $tambahMutasi = [];
				$kurangIds = $kurangJumlah = $kurangBatch = $kurangExpired = $kurangMutasi = [];
				foreach ($items as $item) {
					// Hitung dari stok sumber agar dokumen lama yang menyimpan selisih absolut tetap aman.
					$selisih = (float) $item['STOK_AKTUAL'] - (float) $item['STOK_SISTEM'];
					$jumlah = abs($selisih);
					if ($jumlah == 0) continue;
					if ($selisih < 0) {
						$kurangIds[]     = $item['KODE_BATCH'];
						$kurangJumlah[]  = $jumlah;
						$kurangBatch[]   = $item['BATCH_FAKTUR'];
						$kurangExpired[] = $item['EXPIRED_DATE'];
						$kurangMutasi[]  = $item['STATUS_MUTASI'];
					} else {
						$tambahIds[]     = $item['KODE_BATCH'];
						$tambahJumlah[]  = $jumlah;
						$tambahBatch[]   = $item['BATCH_FAKTUR'];
						$tambahExpired[] = $item['EXPIRED_DATE'];
						$tambahMutasi[]  = $item['STATUS_MUTASI'];
					}
				}
				if (!empty($tambahIds)) {
					$update = $this->updateTambahStokPenjualan($db, $tambahIds, $tambahJumlah, $tambahExpired, $tambahMutasi, 0, $depo, $depo, $kode, $tambahBatch);
					if ($update['status'] === false) throw new \Exception($update['message']);
				}
				if (!empty($kurangIds)) {
					$update = $this->updateStokPenjualan($db, $kurangIds, $kurangJumlah, $kurangExpired, $kurangMutasi, $depo, 0, $depo, $kode, $kurangBatch);
					if ($update['status'] === false) throw new \Exception($update['message']);
				}
			}
			$db->transCommit();
			return ['status' => true, 'message' => 'Status opname berhasil diubah.'];
		} catch (\Exception $e) {
			$db->transRollback();
			return ['status' => false, 'message' => $e->getMessage(), 'method' => 'updateStatusOpname()'];
		}
	}
	public function cancelOpname($id)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$statusBatalOpname = $db->table('f_status_mutasi')->where('KODE', 'BSO')->where('STATUS', 1)->get()->getRowArray();
			if (!$statusBatalOpname) throw new \Exception('Status mutasi Batal Stok Opname (BSO) belum tersedia. Jalankan SQL status mutasi terbaru.');
			$opname = $db->query('SELECT * FROM t_opname WHERE ID = ? FOR UPDATE', [$id])->getRowArray();
			if (!$opname) throw new \Exception('Data stok opname tidak ditemukan.');
			if ($opname['STATUS'] !== 'approved') throw new \Exception('Hanya stok opname approved yang dapat dibatalkan.');
			$items = $db->table('t_opname_detail')->where('ID_OPNAME', $id)->get()->getResultArray();
			if (!$items) throw new \Exception('Detail stok opname tidak ditemukan.');

			// Kunci batch opname
			foreach ($items as $item) {
				$batch = $db->query('SELECT ID, STOK FROM f_obat_detail WHERE ID = ? AND IDDEPO = ? FOR UPDATE', [$item['KODE_BATCH'], $opname['IDDEPO']])->getRowArray();
				if (!$batch) throw new \Exception('Batch ' . $item['NAMA_OBAT'] . ' tidak ditemukan di depo opname.');
				$selisih = (float) $item['STOK_AKTUAL'] - (float) $item['STOK_SISTEM'];
				if ($selisih > 0 && (float)$batch['STOK'] < $selisih) {
					throw new \Exception('Stok ' . $item['NAMA_OBAT'] . ' batch ' . $item['BATCH_FAKTUR'] . ' tidak cukup untuk membatalkan opname (Tersedia: ' . $batch['STOK'] . ', Harus dikurangi: ' . $selisih . ').');
				}
			}

			$tambahIds = $tambahJumlah = $tambahExpired = $tambahMutasi = $tambahBatch = [];
			$kurangIds = $kurangJumlah = $kurangExpired = $kurangMutasi = $kurangBatch = [];
			foreach ($items as $item) {
				$selisih = (float) $item['STOK_AKTUAL'] - (float) $item['STOK_SISTEM'];
				$jumlah = abs($selisih);
				if ($jumlah == 0) continue;
				if ($selisih < 0) {
					// Kembalikan stok opname
					$tambahIds[] = $item['KODE_BATCH'];
					$tambahJumlah[] = $jumlah;
					$tambahExpired[] = $item['EXPIRED_DATE'];
					$tambahMutasi[] = $statusBatalOpname['ID'];
					$tambahBatch[] = $item['BATCH_FAKTUR'];
				} else {
					// Kurangi stok opname
					$kurangIds[] = $item['KODE_BATCH'];
					$kurangJumlah[] = $jumlah;
					$kurangExpired[] = $item['EXPIRED_DATE'];
					$kurangMutasi[] = $statusBatalOpname['ID'];
					$kurangBatch[] = $item['BATCH_FAKTUR'];
				}
			}
			$kodeBatal = $opname['KODE_OPNAME'] . '-BTL';
			if ($tambahIds) {
				$result = $this->updateTambahStokPenjualan($db, $tambahIds, $tambahJumlah, $tambahExpired, $tambahMutasi, 0, $opname['IDDEPO'], $opname['IDDEPO'], $kodeBatal, $tambahBatch);
				if ($result['status'] === false) throw new \Exception($result['message']);
			}
			if ($kurangIds) {
				$result = $this->updateStokPenjualan($db, $kurangIds, $kurangJumlah, $kurangExpired, $kurangMutasi, $opname['IDDEPO'], 0, $opname['IDDEPO'], $kodeBatal, $kurangBatch);
				if ($result['status'] === false) throw new \Exception($result['message']);
			}

			$updated = $db->table('t_opname')->where('ID', $id)->update([
				'STATUS' => 'draft',
				'SUBMITTED_BY' => null,
				'VALIDATED_BY' => null,
				'UPDATED_BY' => session()->get('idp'),
				'UPDATED_AT' => date('Y-m-d H:i:s')
			]);
			if (!$updated || $db->transStatus() === false) throw new \Exception('Gagal mengembalikan stok opname menjadi draft.');
			$db->transCommit();
			return ['status' => true, 'message' => 'Approval stok opname berhasil dibatalkan. Stok dikembalikan dan dokumen menjadi draft.'];
		} catch (\Throwable $e) {
			$db->transRollback();
			return ['status' => false, 'message' => $e->getMessage(), 'method' => 'cancelOpname()'];
		}
	}
	public function detail_opnamebarang($tbl, $where = [])
	{
		$dbfarmasi = $this->dbfarmasi->table($tbl);

		$dbfarmasi->select('a.*, od.KODE_BATCH AS KODE, od.NO_BATCH AS NO, od.BATCH_FAKTUR as BATCH_OBAT, od.STOK, od.HARGA_JUAL, o.KODE_OBAT as KODEOBAT');
		$dbfarmasi->join('f_obat_detail as od', 'a.KODE_BATCH = od.ID', 'left');
		$dbfarmasi->join('f_obat as o', 'od.IDOBAT = o.ID', 'left');

		if (!empty($where)) {
			foreach ($where as $key => $value) {
				$dbfarmasi->where($key, $value);
			}
		}

		$query = $dbfarmasi->get();
		return $query->getResultArray();
	}
	//e: opname

	//s: pemusnahan barang
	public function savePemusnahanBarang()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$json = $this->request->getJSON(true);
			$items = array_values(array_filter($json['items'] ?? [], static function ($item) {
				return isset($item['jumlah']) && (float) str_replace(',', '.', str_replace('.', '', (string) $item['jumlah'])) > 0;
			}));
			if (!$items) throw new \Exception('Isi jumlah barang yang akan dimusnahkan minimal satu barang.');
			$id = $json['id_pemusnahan'] ?? null;
			$headerTable = $db->table('t_pemusnahan_barang');
			$detailTable = $db->table('t_pemusnahan_barang_detail');
			if ($id) {
				$existing = $headerTable->where('ID', $id)->get()->getRowArray();
				if (!$existing || $existing['STATUS'] !== 'draft') throw new \Exception('Hanya data berstatus draft yang dapat diubah.');
			}
			$header = [
				'TANGGAL_PEMUSNAHAN' => date_saveto_db($json['tanggal_pemusnahan'], 1),
				'IDDEPO' => (int) $json['depo'],
				'NO_BERITA_ACARA' => trim((string) ($json['no_berita_acara'] ?? '')),
				'KETERANGAN' => trim((string) ($json['keterangan'] ?? '')),
				'STATUS' => 'draft',
				'UPDATED_AT' => date('Y-m-d H:i:s'),
				'UPDATED_BY' => session()->get('idp'),
			];
			if ($id) {
				if (!$headerTable->where('ID', $id)->update($header)) throw new \Exception('Data pemusnahan gagal diubah.');
				$detailTable->where('ID_PEMUSNAHAN', $id)->delete();
			} else {
				$header['KODE_PEMUSNAHAN'] = 'MUSFRM' . date('YmdHis') . random_int(100, 999);
				$header['CREATED_AT'] = date('Y-m-d H:i:s');
				$header['CREATED_BY'] = session()->get('idp');
				if (!$headerTable->insert($header)) throw new \Exception('Data pemusnahan gagal disimpan.');
				$id = $db->insertID();
			}
			$totalQty = 0;
			$totalNilai = 0;
			foreach ($items as $item) {
				$qty = $this->helper->clearFormatAngka($item['jumlah']);
				$batch = $db->table('f_obat_detail od')->select('od.*, o.BARANG_PROD')->join('f_obat o', 'o.ID=od.IDOBAT')->where('od.ID', $item['batch_id'])->where('od.IDDEPO', $json['depo'])->get()->getRowArray();
				if (!$batch) throw new \Exception('Batch barang tidak ditemukan pada depo yang dipilih.');
				if ($qty <= 0 || $qty > (float) $batch['STOK']) throw new \Exception('Jumlah pemusnahan ' . $batch['BARANG_PROD'] . ' melebihi stok tersedia.');
				$subtotal = $qty * (float) $batch['HPP'];
				if (!$detailTable->insert([
					'ID_PEMUSNAHAN' => $id,
					'ID_OBAT' => $batch['IDOBAT'],
					'NAMA_BARANG' => $batch['BARANG_PROD'],
					'KODE_BATCH' => $batch['ID'],
					'BATCH_FAKTUR' => $batch['BATCH_FAKTUR'],
					'EXPIRED_DATE' => $batch['TGL_EXPIRED'],
					'STOK_SISTEM' => $batch['STOK'],
					'JUMLAH' => $qty,
					'HPP' => $batch['HPP'],
					'SUB_TOTAL' => $subtotal,
					'ALASAN' => trim((string) ($item['alasan'] ?? '')),
					'KETERANGAN' => trim((string) ($item['keterangan_detail'] ?? '')),
					'CREATED_AT' => date('Y-m-d H:i:s'),
					'UPDATED_AT' => date('Y-m-d H:i:s')
				])) throw new \Exception('Detail pemusnahan gagal disimpan.');
				$totalQty += $qty;
				$totalNilai += $subtotal;
			}
			$headerTable->where('ID', $id)->update(['TOTAL_QTY' => $totalQty, 'TOTAL_NILAI' => $totalNilai]);
			if ($db->transStatus() === false) throw new \Exception('Transaksi database gagal disimpan.');
			$db->transCommit();
			return ['status' => true, 'message' => 'Data pemusnahan berhasil disimpan sebagai draft.'];
		} catch (\Throwable $e) {
			$db->transRollback();
			return ['status' => false, 'message' => $e->getMessage(), 'method' => 'savePemusnahanBarang()'];
		}
	}

	public function updateStatusPemusnahan()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$body = $this->request->getJSON(true);
			$id = $body['id'] ?? null;
			$status = $body['btn'] ?? null;
			if (!$id || !in_array($status, ['submitted', 'approved', 'rejected', 'executed'], true)) throw new \Exception('Permintaan perubahan status tidak valid.');
			$header = $db->query('SELECT * FROM t_pemusnahan_barang WHERE ID=? FOR UPDATE', [$id])->getRowArray();
			if (!$header) throw new \Exception('Data pemusnahan tidak ditemukan.');
			$allowed = ['draft' => ['submitted'], 'submitted' => ['approved', 'rejected'], 'approved' => ['executed']];
			if (!in_array($status, $allowed[$header['STATUS']] ?? [], true)) throw new \Exception('Perubahan status pemusnahan tidak diperbolehkan.');
			if (in_array($status, ['submitted', 'approved', 'executed'], true) && trim((string) ($header['NO_BERITA_ACARA'] ?? '')) === '') {
				throw new \Exception('Nomor berita acara wajib diisi sebelum dokumen pemusnahan diajukan, disetujui, atau dieksekusi.');
			}
			$update = ['STATUS' => $status, 'UPDATED_AT' => date('Y-m-d H:i:s'), 'UPDATED_BY' => session()->get('idp')];
			if ($status === 'submitted') $update['SUBMITTED_BY'] = session()->get('idp');
			if (in_array($status, ['approved', 'rejected'], true)) $update['VALIDATED_BY'] = session()->get('idp');
			if ($status === 'executed') {
				$update['EXECUTED_BY'] = session()->get('idp');
				$update['EXECUTED_AT'] = date('Y-m-d H:i:s');
			}
			if ($status === 'approved') {
				$statusPemusnahan = $db->table('f_status_mutasi')->where('KODE', 'PM')->where('STATUS', 1)->get()->getRowArray();
				if (!$statusPemusnahan) throw new \Exception('Status mutasi Pemusnahan (PM) belum tersedia. Jalankan SQL status mutasi terbaru.');
				$items = $db->table('t_pemusnahan_barang_detail')->where('ID_PEMUSNAHAN', $id)->get()->getResultArray();
				if (!$items) throw new \Exception('Detail pemusnahan tidak ditemukan.');
				$batchIds = $qtys = $expired = $mutasi = $batchFaktur = [];
				foreach ($items as $item) {
					$current = $db->query('SELECT STOK FROM f_obat_detail WHERE ID=? FOR UPDATE', [$item['KODE_BATCH']])->getRowArray();
					if (!$current || (float) $current['STOK'] < (float) $item['JUMLAH']) throw new \Exception('Stok ' . $item['NAMA_BARANG'] . ' tidak mencukupi saat approval.');
					$batchIds[] = $item['KODE_BATCH'];
					$qtys[] = $item['JUMLAH'];
					$expired[] = $item['EXPIRED_DATE'];
					$mutasi[] = $statusPemusnahan['ID'];
					$batchFaktur[] = $item['BATCH_FAKTUR'];
				}
				$result = $this->updateStokPenjualan($db, $batchIds, $qtys, $expired, $mutasi, $header['IDDEPO'], 0, $header['IDDEPO'], $header['KODE_PEMUSNAHAN'], $batchFaktur);
				if ($result['status'] === false) throw new \Exception($result['message']);
			}
			if (!$db->table('t_pemusnahan_barang')->where('ID', $id)->update($update)) throw new \Exception('Status pemusnahan gagal diubah.');
			if ($db->transStatus() === false) throw new \Exception('Transaksi database gagal diproses.');
			$db->transCommit();
			$message = $status === 'approved'
				? 'Pemusnahan disetujui dan stok berhasil dikurangi.'
				: ($status === 'executed' ? 'Pemusnahan fisik berhasil ditandai selesai dan dokumen menjadi final.' : 'Status pemusnahan berhasil diubah.');
			return ['status' => true, 'message' => $message];
		} catch (\Throwable $e) {
			$db->transRollback();
			return ['status' => false, 'message' => $e->getMessage(), 'method' => 'updateStatusPemusnahan()'];
		}
	}

	public function cancelPemusnahan($id)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$statusBatal = $db->table('f_status_mutasi')->where('KODE', 'BPM')->where('STATUS', 1)->get()->getRowArray();
			if (!$statusBatal) throw new \Exception('Status mutasi Batal Pemusnahan (BPM) belum tersedia. Jalankan SQL status mutasi terbaru.');
			$header = $db->query('SELECT * FROM t_pemusnahan_barang WHERE ID = ? FOR UPDATE', [$id])->getRowArray();
			if (!$header) throw new \Exception('Data pemusnahan tidak ditemukan.');
			if ($header['STATUS'] !== 'approved') throw new \Exception('Hanya pemusnahan approved yang belum dieksekusi yang dapat dibatalkan.');

			$items = $db->table('t_pemusnahan_barang_detail')->where('ID_PEMUSNAHAN', $id)->get()->getResultArray();
			if (!$items) throw new \Exception('Detail pemusnahan tidak ditemukan.');
			$batchIds = $qtys = $expired = $mutasi = $batchFaktur = [];
			foreach ($items as $item) {
				$batch = $db->query('SELECT ID FROM f_obat_detail WHERE ID = ? AND IDDEPO = ? FOR UPDATE', [$item['KODE_BATCH'], $header['IDDEPO']])->getRowArray();
				if (!$batch) throw new \Exception('Batch ' . $item['NAMA_BARANG'] . ' tidak ditemukan di depo pemusnahan.');
				$batchIds[] = $item['KODE_BATCH'];
				$qtys[] = $item['JUMLAH'];
				$expired[] = $item['EXPIRED_DATE'];
				$mutasi[] = $statusBatal['ID'];
				$batchFaktur[] = $item['BATCH_FAKTUR'];
			}

			$result = $this->updateTambahStokPenjualan($db, $batchIds, $qtys, $expired, $mutasi, 0, $header['IDDEPO'], $header['IDDEPO'], $header['KODE_PEMUSNAHAN'] . '-BTL', $batchFaktur);
			if ($result['status'] === false) throw new \Exception($result['message']);
			$updated = $db->table('t_pemusnahan_barang')->where('ID', $id)->update([
				'STATUS' => 'submitted',
				'VALIDATED_BY' => null,
				'EXECUTED_BY' => null,
				'EXECUTED_AT' => null,
				'UPDATED_BY' => session()->get('idp'),
				'UPDATED_AT' => date('Y-m-d H:i:s'),
			]);
			if (!$updated || $db->transStatus() === false) throw new \Exception('Gagal membatalkan approval pemusnahan.');
			$db->transCommit();
			return ['status' => true, 'message' => 'Approval dibatalkan, stok dikembalikan, dan dokumen kembali menjadi submitted.'];
		} catch (\Throwable $e) {
			$db->transRollback();
			return ['status' => false, 'message' => $e->getMessage(), 'method' => 'cancelPemusnahan()'];
		}
	}
	//e: pemusnahan barang

	//s: permintaan unit
	public function savePermintaanUnit()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$id = $this->request->getPost('id_permintaan');
			$data = [
				'TANGGAL'     => date_saveto_db($this->request->getPost('tanggal'), 1),
				'UNIT_ASAL'   => $this->request->getPost('unitasal'),
				'UNIT_TUJUAN' => $this->request->getPost('unittujuan'),
				'CATATAN'     => $this->request->getPost('catatan'),
				'STATUS'      => 'draft',
			];
			$permintaanModel       = $db->table('t_permintaan_unit');
			$permintaanDetailModel = $db->table('t_permintaan_unit_detail');
			if ($id) {
				// Update data
				$data['UPDATED_AT'] = date('Y-m-d H:i:s');
				$data['UPDATED_BY'] = session()->get('idp');
				$update = $permintaanModel->where('ID', $id)->update($data);
				if ($update == false) throw new \Exception('Permintaan unit gagal diupdate dengan id ' . $id);
				$permintaanID = $id;
				// Hapus detail lama
				$delete = $permintaanDetailModel->where('ID_PERMINTAANUNIT', $permintaanID)->delete();
				if ($delete == false) throw new \Exception('Detail permintaan unit gagal dihapus dengan id ' . $permintaanID);
			} else {
				// Insert data baru
				$data['KODE']       = 'REQUNT' . date('YmdHis') . rand(100, 999);
				$data['CREATED_AT'] = date('Y-m-d H:i:s');
				$data['CREATED_BY'] = session()->get('idp');
				$insert = $permintaanModel->insert($data);
				if ($insert == false) throw new \Exception('Permintaan unit gagal disimpan');
				$permintaanID = $db->insertID();
			}
			// Ambil detail barang
			$unittujuan = $this->request->getPost('unittujuan');
			$detailRaw  = $this->request->getPost('detail_barang');
			$detailList = json_decode((string) $detailRaw, true);
			if (empty($detailList) || !is_array($detailList)) throw new \Exception('Detail barang tidak boleh kosong');
			foreach ($detailList as $item) {
				$barangId    = $item['barang_id'] ?? null;
				$nama        = $item['nama_barang'] ?? null;
				$harga       = $item['harga_barang'] ?? null;
				$keterangan  = $item['keterangan'] ?? null;
				$jumlahMinta = $this->helper->clearFormatAngka($item['jumlah'] ?? 0);
				// Lewati baris kosong
				if (!$barangId || $jumlahMinta <= 0) continue;
				$where = "AND a.STOK > 0 AND b.ID = " . $db->escape($unittujuan) . " AND DATE(a.TGL_EXPIRED) >= CURDATE()";
				$obatDetail = $this->ketersediaanObat($barangId, $jumlahMinta, 0, $where);
				if ($obatDetail['jumlah'] > 0) throw new \Exception("Stok tidak cukup untuk barang " . $nama);
				$statusMutasi = array_fill(0, count($obatDetail['idBatch']), '7');
				$total        = $harga * $jumlahMinta;
				$dataDetail = [
					'ID_PERMINTAANUNIT' => $permintaanID,
					'ID_BARANG'         => $barangId,
					'NAMA_BARANG'       => $nama,
					'HARGA_BARANG'      => $harga,
					'JUMLAH_MINTA'      => $jumlahMinta,
					'TOTAL_MINTA'       => $total,
					'KODE_BATCH'        => implode('#', $obatDetail['idBatch']),
					'JUMLAH_BATCH'      => implode('#', $obatDetail['jumlahBatch']),
					'HARGA_BATCH'   	=> implode('#', $obatDetail['hargaBpjsBatch']),
					'EXPIRED_BATCH'     => implode('#', $obatDetail['expired']),
					'STATUS_MUTASI'     => implode('#', $statusMutasi),
					'KETERANGAN'        => $keterangan,
				];
				$insertDetail = $permintaanDetailModel->insert($dataDetail);
				if ($insertDetail == false) throw new \Exception('Detail permintaan unit gagal disimpan dengan barang ' . $nama);
			}
			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Data permintaan unit berhasil disimpan.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'savePermintaanUnit()'
			];
		}
	}
	public function updateStatusPermintaanUnit()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$btn = $this->request->getPost('btn') ?? null;
			$id  = $this->request->getPost('permintaan_id') ?? null;
			if (!$btn || !$id) throw new \Exception("Data tidak lengkap");
			$btnAllowed = ['submitted', 'approved', 'rejected'];
			if (!in_array($btn, $btnAllowed, true)) throw new \Exception("Status tidak valid");
			$permintaan       = $db->table('t_permintaan_unit')->where('ID', $id)->get()->getRowArray();
			$detailpermintaan = $db->table('t_permintaan_unit_detail')->where('ID_PERMINTAANUNIT', $id)->get()->getResultArray();
			if (!$permintaan) throw new \Exception("Data permintaan tidak ditemukan");
			if ($btn != 'rejected') {
				if (empty($detailpermintaan)) throw new \Exception("Data permintaan kosong");
			}
			$data = [];
			$data['STATUS'] = $btn;
			if ($btn == 'submitted') {
				$total = $this->request->getPost('total') ?? null;
				if (!$total) throw new \Exception("Data tidak lengkap");
				$data['TOTAL_MINTA']  = $total;
				$data['SUBMITTED_AT'] = date('Y-m-d H:i:s');
				$data['SUBMITTED_BY'] = session()->get('idp');
			} else {
				$data['VALIDATED_AT'] = date('Y-m-d H:i:s');
				$data['VALIDATED_BY'] = session()->get('idp');
			}
			$updated = $db->table('t_permintaan_unit')->where('ID', $id)->update($data);
			if (!$updated) throw new \Exception("Data permintaan gagal disimpan");
			if ($btn == 'approved') {
				$detailRaw   = $this->request->getPost('detail') ?? null;
				$detailInput = json_decode((string) $detailRaw, true);
				if (empty($detailInput) || !is_array($detailInput)) throw new \Exception("Data detail tidak lengkap");
				$jumlahMap = [];
				foreach ($detailInput as $item) {
					if (!isset($item['id_detail'])) continue;
					$jumlahMap[$item['id_detail']] = $item['jumlah_terima'] ?? 0;
				}
				$totalminta   		= 0;
				$totalapprove 		= 0;
				$idUpdate           = [];
				$jumlahUpdate       = [];
				$hargaUpdate        = [];
				$expiredUpdate      = [];
				$statusMutasiUpdate = [];
				foreach ($detailpermintaan as $detail) {
					if (!isset($jumlahMap[$detail['ID']])) continue;
					$jumlah = $this->helper->clearFormatAngka($jumlahMap[$detail['ID']]);
					$where 			= "AND a.STOK > 0 AND b.ID = '" . $permintaan['UNIT_TUJUAN'] . "' AND DATE(a.TGL_EXPIRED) >= CURDATE()";
					$obatDetail 	= $this->ketersediaanObat($detail['ID_BARANG'], $jumlah, 0, $where);
					if ($obatDetail['jumlah'] > 0) throw new \Exception('Stok terkini tidak cukup untuk barang ' . $detail['NAMA_BARANG']);
					$statusMutasi  	= [];
					$statusMutasi  	= array_merge($statusMutasi, array_fill(0, count($obatDetail['idBatch']), '7'));
					$totalminta 	+= ($obatDetail['hargaBpjs'] * $detail['JUMLAH_MINTA']);
					if ($jumlah <= 0) continue;
					$totalapprove 	+= ($obatDetail['hargaBpjs'] * $jumlah);
					$detailupdate 	= [
						'HARGA_BARANG'      => $obatDetail['hargaBpjs'],
						'JUMLAH_APPROVED'   => $jumlah,
						'TOTAL_MINTA'   	=> $obatDetail['hargaBpjs'] * $detail['JUMLAH_MINTA'],
						'TOTAL_APPROVED'   	=> $obatDetail['hargaBpjs'] * $jumlah,
						'KODE_BATCH'      	=> implode('#', $obatDetail['idBatch']),
						'JUMLAH_BATCH'    	=> implode('#', $obatDetail['jumlahBatch']),
						'HARGA_BATCH'   	=> implode('#', $obatDetail['hargaBpjsBatch']),
						'EXPIRED_BATCH'    	=> implode('#', $obatDetail['expired']),
						'STATUS_MUTASI'   	=> implode('#', $statusMutasi),
					];
					$db->table('t_permintaan_unit_detail')->where('ID', $detail['ID'])->update($detailupdate);
					$idUpdate[]           = implode('#', $obatDetail['idBatch']);
					$jumlahUpdate[]       = implode('#', $obatDetail['jumlahBatch']);
					$hargaUpdate[]        = implode('#', $obatDetail['hargaBpjsBatch']);
					$expiredUpdate[]      = implode('#', $obatDetail['expired']);
					$statusMutasiUpdate[] = implode('#', $statusMutasi);
				}
				$db->table('t_permintaan_unit')->where('ID', $id)->update([
					'TOTAL_MINTA' => $totalminta,
					'TOTAL_APPROVED' => $totalapprove
				]);
				$updateKurang = $this->updateStokPenjualan($db, $idUpdate, $jumlahUpdate, $expiredUpdate, $statusMutasiUpdate, $permintaan['UNIT_TUJUAN'], $permintaan['UNIT_ASAL'], $permintaan['UNIT_TUJUAN'], $permintaan['KODE']);
				if ($updateKurang['status'] === false) throw new \Exception($updateKurang['message']);
				$cloneObat = $this->detail_obat_clone($db, $idUpdate, $permintaan['UNIT_ASAL']);
				if ($cloneObat['status'] === false) throw new \Exception($cloneObat['message']);
				$updateTambah = $this->updateTambahStokPenjualan($db, $cloneObat['id'], $jumlahUpdate, $expiredUpdate, $cloneObat['status_mutasi'], $permintaan['UNIT_TUJUAN'], $permintaan['UNIT_ASAL'], $permintaan['UNIT_ASAL'], $permintaan['KODE']);
				if ($updateTambah['status'] === false) throw new \Exception($updateTambah['message']);
			}
			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Status permintaan unit berhasil diubah.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'updateStatusPermintaanUnit()'
			];
		}
	}
	public function get_permintaanunit($where = [])
	{
		$dbfarmasi = $this->dbfarmasi->table('t_permintaan_unit a')
			->select('a.*, b.NAMA as UNITASAL, c.NAMA as UNITTUJUAN')
			->join('f_depo b', 'a.UNIT_ASAL = b.ID', 'left')
			->join('f_depo c', 'a.UNIT_TUJUAN = c.ID', 'left');
		if (!empty($where)) {
			foreach ($where as $key => $value) {
				$dbfarmasi->where($key, $value);
			}
		}
		$query = $dbfarmasi->get();
		return $query->getResultArray();
	}
	public function detail_permintaanunit($tbl, $where = [])
	{
		$dbfarmasi = $this->dbfarmasi->table($tbl);

		$dbfarmasi->select('a.*, o.HARGA_JUAL, ds.STOK, so.SATUAN, o.KODE_OBAT');
		$dbfarmasi->join('f_obat as o', 'a.ID_BARANG = o.ID', 'left');
		$dbfarmasi->join('f_depo_stok as ds', 'ds.IDOBAT = o.ID', 'left');
		$dbfarmasi->join('f_satuan_obat as so', 'o.SATUAN = so.ID', 'left');

		if (!empty($where)) {
			foreach ($where as $key => $value) {
				$dbfarmasi->where($key, $value);
			}
		}

		$query = $dbfarmasi->orderBy('a.NAMA_BARANG', 'ASC')->get();
		return $query->getResultArray();
	}
	//e: permintaan unit

	//s: mutasi
	public function addMutasi($db, $depo, $depoAsal, $depoTujuan, $idBarang, $namaBarang, $batch, $expired, $statusMutasi, $qty, $saldoAllDepo, $saldoDepo, $kode, $inOut)
	{
		try {
			$data = [
				'KODE'          => 'MTSFRM' . date('YmdHis') . rand(100, 999),
				'KODE_RELASI'   => $kode,
				'TANGGAL'       => date('Y-m-d'),
				'IDDEPO'        => $depo,
				'DEPO_ASAL'     => $depoAsal == 0 ? null : $depoAsal,
				'DEPO_TUJUAN'   => $depoTujuan == 0 ? null : $depoTujuan,
				'STATUS'        => 1,
				'CREATED_AT'    => date('Y-m-d H:i:s'),
				'CREATED_BY'    => session()->get('idp')
			];
			$mutasiModel       	= $db->table('t_mutasi_stok');
			$mutasiDetailModel 	= $db->table('t_mutasi_stok_detail');
			$insert 			= $mutasiModel->insert($data);
			if ($insert == false) throw new \Exception('Data gagal disimpan.');
			$mutasiID = $db->insertID();
			foreach ($batch as $index => $batchId) {
				$detail = [
					'ID_MUTASI'      => $mutasiID,
					'ID_BARANG'      => $idBarang[$index],
					'NAMA_BARANG'    => $namaBarang[$index],
					'KODE_BATCH'     => $batchId,
					'EXPIRED_DATE'   => $expired[$index],
					'SALDO_ALL_DEPO' => $saldoAllDepo[$index],
					'SALDO_DEPO'     => $saldoDepo[$index],
					'STATUS_MUTASI'  => $statusMutasi[$index],
					'CREATED_AT'     => date('Y-m-d H:i:s')
				];
				if ($inOut == 'IN') {
					$detail['QTY_MASUK']  = $qty[$index];
				} else {
					$detail['QTY_KELUAR'] = $qty[$index];
				}
				$insertDetail = $mutasiDetailModel->insert($detail);
				if ($insertDetail == false) throw new \Exception('Data detail gagal disimpan.');
			}
			return [
				'status' => true,
				'message' => 'Data mutasi berhasil disimpan.'
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'addMutasi()'
			];
		}
	}
	public function status_mutasi($where = [])
	{
		$dbfarmasi = $this->dbfarmasi->table('f_status_mutasi');
		if (!empty($where)) {
			foreach ($where as $key => $value) {
				$dbfarmasi->where($key, $value);
			}
		}
		$query = $dbfarmasi->get();
		return $query->getResultArray();
	}
	//e: mutasi

	//s: pemesanan barang
	public function savePemesananBarang()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$id       = $this->request->getPost('id_pesanan') ?? null;
			$data = [
				'TANGGAL'    => date_saveto_db($this->request->getPost('tanggal'), 1),
				'IDSUPPLIER' => $this->request->getPost('selsupplier'),
				'CATATAN'    => $this->request->getPost('catatan'),
				'STATUS'     => 'draft',
			];
			$pesananModel       = $db->table('t_pemesanan_barang');
			$pesananDetailModel = $db->table('t_pemesanan_barang_detail');
			if ($id) {
				// Update data
				$data['UPDATED_AT'] = date('Y-m-d H:i:s');
				$data['UPDATED_BY'] = session()->get('idp');
				$update = $pesananModel->where('ID', $id)->update($data);
				if ($update == false) throw new \Exception('Data gagal diupdate dengan id ' . $id);
				$pesananID = $id;
				// Hapus detail lama
				$delete = $pesananDetailModel->where('ID_PESANAN', $pesananID)->delete();
				if ($delete == false) throw new \Exception('Data detail gagal dihapus dengan id ' . $pesananID);
			} else {
				// Insert data baru
				$data['KODE']       = 'POFRM' . date('YmdHis') . rand(100, 999);
				$data['CREATED_AT'] = date('Y-m-d H:i:s');
				$data['CREATED_BY'] = session()->get('idp');
				$insert = $pesananModel->insert($data);
				if ($insert == false) throw new \Exception('Data gagal disimpan');
				$pesananID = $db->insertID();
			}
			// Ambil detail barang
			$detailRaw  = $this->request->getPost('detail_barang');
			$detailList = json_decode((string) $detailRaw, true) ?: [];
			$dataDetail = [];
			foreach ($detailList as $item) {
				$barangId = $item['barang_id'] ?? null;
				$jumlah   = $this->helper->clearFormatAngka($item['jumlah'] ?? 0);
				// Lewati baris kosong
				if (!$barangId || $jumlah <= 0) continue;
				$statusSatuan = $item['satuan_pesanan'] ?? null;
				$besar        = $item['satuan_besar'] ?? null;
				$kecil        = $item['satuan_kecil'] ?? null;
				$dataDetail[] = [
					'ID_PESANAN'     => $pesananID,
					'ID_BARANG'      => $barangId,
					'NAMA_BARANG'    => $item['nama_barang'] ?? null,
					'JUMLAH'         => $jumlah,
					'SISA_PESANAN'   => $jumlah,
					'SATUAN_PESANAN' => $statusSatuan == '1' ? $besar : $kecil,
					'SATUAN_BESAR'   => $besar,
					'SATUAN_KECIL'   => $kecil,
					'STATUS_SATUAN'  => $statusSatuan,
					'ISI_SATUAN'     => $item['isi_satuan'] ?? null,
					'KETERANGAN'     => $item['keterangan'] ?? null,
				];
			}
			if (empty($dataDetail)) throw new \Exception('Detail pemesanan barang tidak boleh kosong.');
			$insertDetail = $pesananDetailModel->insertBatch($dataDetail);
			if ($insertDetail == false) throw new \Exception('Detail pemesanan barang gagal disimpan.');
			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Data pemesanan barang berhasil disimpan.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'savePemesananBarang()'
			];
		}
	}
	public function pesanan_barang($id)
	{
		$pesanan = $this->dbfarmasi->table('t_pemesanan_barang a')
			->select('a.*, b.NAMA as SUPPLIER, b.ALAMAT as ALAMAT_SUPPLIER, b.NOTELP1 as TELEPON1_SUPPLIER, b.NOTELP2 as TELEPON2_SUPPLIER, b.KONTAK as KONTAK_SUPPLIER')
			->join('f_supplier b', 'a.IDSUPPLIER = b.ID', 'left')
			->where('a.ID', $id)->get()->getRowArray();
		return $pesanan;
	}
	public function submit_pesanan_barang($id)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$data = [
				'STATUS' 		=> 'submitted',
				'SUBMITTED_AT' 	=> date('Y-m-d H:i:s'),
				'SUBMITTED_BY' 	=> session()->get('idp')
			];
			$update = $db->table('t_pemesanan_barang')->where('ID', $id)->update($data);
			if ($update == false) throw new \Exception('Data pemesanan barang gagal disimpan dengan id : ' . $id);
			$terima = $this->savePenerimaanBarang($id);
			if ($terima['status'] == false) throw new \Exception($terima['message']);

			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Data pemesanan barang berhasil disimpan.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'submit_pesanan_barang()'
			];
		}
	}
	//e: pemesan barang

	//s: penerimaan barang
	public function savePenerimaanBarang($id = 0, $generatenew = false)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			if ($id == 0) {
				$id        = $this->request->getPost('id_terima');
				$depo      = $this->request->getPost('depo');
				$supplier  = $this->request->getPost('id_supplier');
				$tglTerima = date('Y-m-d', strtotime($this->request->getPost('tgl_terima')));
				$currentTerima = $db->table('t_penerimaan_barang')->where('ID', $id)->get()->getRowArray();
				if (empty($currentTerima)) throw new \Exception("Data penerimaan barang tidak ditemukan dengan id : " . $id);
				if ($currentTerima['STATUS'] == 'received') {
					$depo = $currentTerima['IDDEPO'];
					$supplier = $currentTerima['IDSUPPLIER'];
				}
				$tagihanSistem = $this->helper->clearFormatAngka($this->request->getPost('head_tagihan'));
				$tagihanFakturPost = $this->request->getPost('head_tagihan_faktur');
				$tagihanFaktur = ($tagihanFakturPost !== null && $tagihanFakturPost !== '')
					? $this->helper->clearFormatAngka($tagihanFakturPost)
					: $tagihanSistem;
				// Pertahankan total retur
				$totalReturPenerimaan = (float)($currentTerima['TOTAL_RETUR'] ?? 0);
				$data = [
					'IDDEPO'           => $depo ?? null,
					'IDSUPPLIER'       => $supplier ?? null,
					'NO_FAKTUR'        => $this->request->getPost('no_faktur') ?? null,
					'TGL_FAKTUR'       => date_saveto_db($this->request->getPost('tgl_faktur'), 1) ?? null,
					'TGL_TERIMA'       => $tglTerima ?? null,
					'CARA_BAYAR'       => $this->request->getPost('cara_bayar') ?? null,
					'TEMPO_HARI'       => $this->request->getPost('jatuh_tempo') ?? null,
					'TGL_JATUH_TEMPO'  => date_saveto_db($this->request->getPost('tgl_tempo'), 1) ?? null,
					'CATATAN'          => $this->request->getPost('catatan') ?? null,
					'GROSS'            => $this->helper->clearFormatAngka($this->request->getPost('head_total')),
					'DISKON'           => $this->helper->clearFormatAngka($this->request->getPost('head_diskon_total')),
					'SUB_TOTAL'        => $this->helper->clearFormatAngka($this->request->getPost('head_after_diskon_total')),
					'PPN'              => $this->helper->clearFormatAngka($this->request->getPost('head_ppn_total')),
					'TAGIHAN_AWAL'     => $tagihanSistem,
					'TAGIHAN_FAKTUR_AWAL' => $tagihanFaktur,
					'TAGIHAN'          => max($tagihanSistem - $totalReturPenerimaan, 0),
					'TAGIHAN_FAKTUR'   => max($tagihanFaktur - $totalReturPenerimaan, 0),
					'SELISIH_TAGIHAN'  => $tagihanFaktur - $tagihanSistem
				];
				$updateTerima = $db->table('t_penerimaan_barang')->where('ID', $id)->update($data);
				if ($updateTerima == false) throw new \Exception("Data penerimaan barang gagal disimpan dengan id : " . $id);
				if ($currentTerima['STATUS'] == 'received') {
					$koreksi = $this->updateKoreksiPenerimaanReceived($db, $id, $data);
					if ($koreksi['status'] === false) throw new \Exception($koreksi['message']);
					$db->transCommit();
					return [
						'status' => true,
						'message' => 'Koreksi faktur penerimaan barang berhasil disimpan.'
					];
				}
				$deleteDetail = $db->table('t_penerimaan_barang_detail')->where('ID_TERIMA', $id)->delete();
				if ($deleteDetail == false) throw new \Exception("Data detail penerimaan barang gagal dihapus dengan id : " . $id);
				$detailItems = json_decode($this->request->getPost('detail_items'), true);
				if (empty($detailItems) || !is_array($detailItems)) throw new \Exception("Data detail penerimaan barang tidak ada.");
				$detailId       = [];
				$noBatchArr = $idBarangArr = $qtyArr = $expiredArr = [];
				$hnaArr = $hnaBesarArr = $diskonArr = $marginArr = $marginBpjsArr = $ppnArr = [];
				$hargaJualArr = $hargaJualBpjsArr = $hppArr = $keteranganArr = [];
				$idBarangPost = array_values(array_unique(array_filter(array_column($detailItems, 'id_barang'))));
				$isiSatuanMaster = [];
				if (!empty($idBarangPost)) {
					$masterRows = $db->table('f_obat')
						->select('ID, ISI_SATUAN')
						->whereIn('ID', $idBarangPost)
						->get()->getResultArray();
					foreach ($masterRows as $masterRow) {
						$isiSatuanMaster[$masterRow['ID']] = (float) $masterRow['ISI_SATUAN'];
					}
				}
				foreach ($detailItems as $item) {
					$row        = $item['iddetailpesan'] ?? null;
					$jmlTerima  = $this->helper->clearFormatAngka($item['jml_terima'] ?? 0);
					$idBarang = $item['id_barang'] ?? null;
					$satuanTerima = $item['satuan_terima'] ?? null;
					if (!$row || $jmlTerima < 0 || !in_array((string)$satuanTerima, ['0', '1'], true)) continue;
					$isiSatuan = (float) ($isiSatuanMaster[$idBarang] ?? 0);
					if ($isiSatuan <= 0) {
						throw new \Exception('Isi satuan master obat tidak valid untuk barang ID: ' . ($idBarang ?? '-'));
					}
					$qtyKecil = $satuanTerima == '1' ? $jmlTerima * max($isiSatuan, 1) : $jmlTerima;
					$harga = $this->helper->clearFormatAngka($item['harga'] ?? 0);
					$diskon = $this->helper->clearFormatAngka($item['diskon'] ?? 0);
					if ($harga < 0 || $diskon < 0 || $diskon > 100) throw new \Exception('Harga atau diskon penerimaan tidak valid.');
					$gross = $jmlTerima * $harga;
					$subTotal = $gross * (1 - ($diskon / 100));
					$dataDetail = [
						'ID_TERIMA'         => $id,
						'ID_PESANAN_DETAIL' => $row,
						'ID_BARANG'         => $idBarang,
						'NAMA_BARANG'       => $item['nama_barang'] ?? null,
						'JUMLAH_PESANAN'    => $item['jumlah_pesanan'] ?? null,
						'SATUAN_PESANAN'    => $item['satuan_pesanan'] ?? null,
						'SATUAN_BESAR'      => $item['satuan_besar'] ?? null,
						'SATUAN_KECIL'      => $item['satuan_kecil'] ?? null,
						'ISI_SATUAN'        => $isiSatuan,
						'STATUS_SATUAN'     => $satuanTerima,
						'JUMLAH_TERIMA'     => $jmlTerima,
						'NO_BATCH'          => $item['no_batch'] ?? null,
						'TGL_EXPIRED'       => date_saveto_db($item['expired'] ?? null, 1),
						'SATUAN_TERIMA'     => $satuanTerima == '1' ? ($item['satuan_besar'] ?? null) : ($item['satuan_kecil'] ?? null),
						'HARGA'             => $harga,
						'GROSS'             => $gross,
						'SUB_TOTAL'         => $subTotal,
						'DISKON'            => $diskon,
						'MARGIN'            => $this->helper->clearFormatAngka($item['margin'] ?? 25),
						'MARGIN_BPJS'       => $this->helper->clearFormatAngka($item['margin_bpjs'] ?? 20),
						'PPN'               => $this->helper->clearFormatAngka($item['ppn'] ?? 0),
						'HPP'               => (float) ($item['hpp'] ?? 0),
						'HARGA_JUAL'        => (float) ($item['jual_harga'] ?? 0),
						'HARGA_JUAL_BPJS'   => (float) ($item['jual_harga_bpjs'] ?? 0),
						'QTY'               => $qtyKecil,
						'KETERANGAN'        => $item['keterangan'] ?? null,
						'STATUS'            => 0,
					];
					$insert = $db->table('t_penerimaan_barang_detail')->insert($dataDetail);
					if ($insert === false) throw new \Exception("Gagal menyimpan detail penerimaan dengan kode barang : " . ($item['id_barang'] ?? ''));
					$detailId[] = $db->insertID();
					$noBatchArr[]    = $item['no_batch'] ?? null;
					$idBarangArr[]   = $idBarang;
					$qtyArr[]        = $qtyKecil;
					$expiredArr[]    = date_saveto_db($item['expired'] ?? null, 1);
					$hnaArr[]        = $this->helper->clearFormatAngka($item['hna'] ?? 0);
					$hnaBesarArr[]   = $this->helper->clearFormatAngka($item['hna_besar'] ?? 0);
					$diskonArr[]     = $this->helper->clearFormatAngka($item['diskon'] ?? 0);
					$marginArr[]     = $this->helper->clearFormatAngka($item['margin'] ?? 25);
					$marginBpjsArr[] = $this->helper->clearFormatAngka($item['margin_bpjs'] ?? 20);
					$ppnArr[]        = $this->helper->clearFormatAngka($item['ppn'] ?? 0);
					$hargaJualArr[]  = (float) ($item['jual_harga'] ?? 0);
					$hargaJualBpjsArr[] = (float) ($item['jual_harga_bpjs'] ?? 0);
					$hppArr[]        = (float) ($item['hpp'] ?? 0);
					$keteranganArr[] = $item['keterangan'] ?? null;
				}
				if (empty($detailId)) throw new \Exception("Tidak ada item yang valid untuk disimpan.");
				$syncTotal = $this->sinkronkanTotalPenerimaan($db, $id, $tagihanFaktur);
				if ($syncTotal['status'] === false) throw new \Exception($syncTotal['message']);
			} else {
				$pesanan 		= $db->table('t_pemesanan_barang')->where('ID', $id)->get()->getRowArray();
				if (empty($pesanan)) throw new \Exception('Data pesanan tidak ditemukan.');
				$pesananDetail 	= $db->table('t_pemesanan_barang_detail ppbd')
					->select('ppbd.*, o.ISI_SATUAN as ISI_SATUAN_MASTER')
					->join('f_obat o', 'o.ID = ppbd.ID_BARANG', 'left')
					->where('ppbd.ID_PESANAN', $id)->get()->getResultArray();
				$penerimaan		= $db->table('t_penerimaan_barang')->where('ID_PESANAN', $id)->orderBy('CREATED_AT', 'DESC')->get()->getRowArray();
				if (empty($penerimaan) || $generatenew) {
					$data = [
						'KODE' 		 => 'FTRFRM' . date('YmdHis') . random_int(100, 999),
						'ID_PESANAN' => $pesanan['ID'],
						'IDSUPPLIER' => $pesanan['IDSUPPLIER'],
						'STATUS' 	 => 'ordered',
						'CREATED_AT' => date('Y-m-d H:i:s'),
						'CREATED_BY' => session()->get('idp')
					];
					$insert = $db->table('t_penerimaan_barang')->insert($data);
					if ($insert === false) throw new \Exception("Gagal menyimpan penerimaan.");
					$idTerima = $db->insertID();
					$detail = [];
					foreach ($pesananDetail as $item) {
						$isiSatuan = (float) ($item['ISI_SATUAN_MASTER'] ?? 0);
						if ($isiSatuan <= 0) {
							throw new \Exception('Isi satuan master obat tidak valid untuk barang ID: ' . ($item['ID_BARANG'] ?? '-'));
						}
						$detail[] = [
							'ID_TERIMA' 		=> $idTerima,
							'ID_PESANAN_DETAIL' => $item['ID'],
							'ID_BARANG' 		=> $item['ID_BARANG'],
							'NAMA_BARANG' 		=> $item['NAMA_BARANG'],
							'JUMLAH_PESANAN' 	=> $item['JUMLAH'],
							'SATUAN_PESANAN'	=> $item['SATUAN_PESANAN'],
							'SATUAN_BESAR' 		=> $item['SATUAN_BESAR'],
							'SATUAN_KECIL' 		=> $item['SATUAN_KECIL'],
							'STATUS_SATUAN' 	=> $item['STATUS_SATUAN'],
							'ISI_SATUAN' 		=> $isiSatuan
						];
					}
					// Insert semua detail sekaligus
					if (empty($detail)) throw new \Exception("Data detail penerimaan barang tidak boleh kosong.");
					$result = $db->table('t_penerimaan_barang_detail')->insertBatch($detail);
					if ($result === false) throw new \Exception("Gagal menyimpan detail penerimaan.");
				}
			}
			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Data pemesanan barang berhasil disimpan.'
			];
		} catch (\Throwable $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'savePenerimaanBarang()'
			];
		}
	}
	public function penerimaan_barang($id)
	{
		$data = $this->dbfarmasi->table('t_penerimaan_barang a')
			->select('a.*, b.NAMA as SUPPLIER, c.NAMA as GUDANG, d.KODE as PESANAN')
			->join('f_supplier b', 'a.IDSUPPLIER = b.ID', 'left')
			->join('f_depo c', 'a.IDDEPO = c.ID', 'left')
			->join('t_pemesanan_barang d', 'a.ID_PESANAN = d.ID', 'left')
			->where('a.ID', $id)->get()->getRowArray();
		return $data;
	}
	private function updateKoreksiPenerimaanReceived($db, $idTerima, $headerData)
	{
		try {
			$detailItems = json_decode($this->request->getPost('detail_items'), true);
			if (empty($detailItems) || !is_array($detailItems)) throw new \Exception("Data detail penerimaan barang tidak ada.");

			$detailLama = $db->table('t_penerimaan_barang_detail')->where('ID_TERIMA', $idTerima)->get()->getResultArray();
			$detailMap = [];
			foreach ($detailLama as $row) {
				$detailMap[$row['ID']] = $row;
			}

			foreach ($detailItems as $item) {
				$idDetail = $item['id_detail'] ?? null;
				if (!$idDetail || !isset($detailMap[$idDetail])) continue;

				$lama = $detailMap[$idDetail];
				$jmlPost = $this->helper->clearFormatAngka($item['jml_terima'] ?? 0);
				if ((float) $jmlPost != (float) $lama['JUMLAH_TERIMA']) {
					throw new \Exception('Jumlah terima tidak boleh diubah setelah penerimaan disubmit.');
				}

				$satuanTerima = $item['satuan_terima'] ?? $lama['STATUS_SATUAN'];
				if ((string) $satuanTerima !== (string) $lama['STATUS_SATUAN']) {
					throw new \Exception('Satuan terima tidak boleh diubah setelah penerimaan disubmit.');
				}

				$harga = $this->helper->clearFormatAngka($item['harga'] ?? 0);
				$diskon = $this->helper->clearFormatAngka($item['diskon'] ?? 0);
				$margin = $this->helper->clearFormatAngka($item['margin'] ?? 25);
				$marginBpjs = $this->helper->clearFormatAngka($item['margin_bpjs'] ?? 20);
				$ppn = $this->helper->clearFormatAngka($item['ppn'] ?? 0);
				$gross = (float) $lama['JUMLAH_TERIMA'] * $harga;
				$diskonTotal = $gross * $diskon / 100;
				$subTotal = $gross - $diskonTotal;
				$ppnTotal = $subTotal * $ppn / 100;
				$total = $subTotal + $ppnTotal;
				$expired = date_saveto_db($item['expired'] ?? null, 1);
				$hna = $this->helper->clearFormatAngka($item['hna'] ?? 0);
				$hnaBesar = $this->helper->clearFormatAngka($item['hna_besar'] ?? 0);
				$hpp = (float) ($item['hpp'] ?? 0);
				$hargaJual = (float) ($item['jual_harga'] ?? 0);
				$hargaJualBpjs = (float) ($item['jual_harga_bpjs'] ?? 0);

				$detailData = [
					'NO_BATCH'      => $item['no_batch'] ?? null,
					'TGL_EXPIRED'   => $expired,
					'HARGA'         => $harga,
					'GROSS'         => $gross,
					'SUB_TOTAL'     => $subTotal,
					'DISKON'        => $diskon,
					'MARGIN'        => $margin,
					'MARGIN_BPJS'   => $marginBpjs,
					'PPN'           => $ppn,
					'HPP'           => $hpp,
					'HARGA_JUAL'    => $hargaJual,
					'HARGA_JUAL_BPJS' => $hargaJualBpjs,
					'KETERANGAN'    => $item['keterangan'] ?? null,
				];
				$updateDetail = $db->table('t_penerimaan_barang_detail')->where('ID', $idDetail)->update($detailData);
				if ($updateDetail === false) throw new \Exception("Gagal update detail penerimaan dengan kode barang : " . ($lama['ID_BARANG'] ?? ''));

				if (!empty($lama['KODE_BATCH']) && (float) $lama['JUMLAH_TERIMA'] > 0) {
					$batchlama = $db->table('f_obat_detail')->where('ID', $lama['KODE_BATCH'])->get()->getRowArray();
					if (empty($batchlama)) throw new \Exception("Batch obat tidak ditemukan dengan ID : " . $lama['KODE_BATCH']);
					$batchData = [
						'BATCH_FAKTUR' => $item['no_batch'] ?? null,
						'NO_FAKTUR'    => $this->request->getPost('no_faktur') ?? null,
						'TGL_BELI'     => $headerData['TGL_TERIMA'],
						'TGL_EXPIRED'  => $expired,
						'IDSUPPLIER'   => $headerData['IDSUPPLIER'] ?? null,
						'HNA'          => $hna,
						'HNA_BESAR'    => $hnaBesar,
						'DISKON'       => $diskon,
						'MARGIN'       => $margin,
						'MARGIN_BPJS'  => $marginBpjs,
						'PPN'          => $ppn,
						'HARGA_JUAL'   => $hargaJual,
						'HARGA_JUAL_BPJS' => $hargaJualBpjs,
						'HPP'          => $hpp,
						'KETERANGAN'   => $item['keterangan'] ?? null,
					];
					$updateBatchAllDepo = $db->table('f_obat_detail')
						->where([
							'IDOBAT' => $lama['ID_BARANG'],
							'STATUSID' => 1,
							'BATCH_FAKTUR' => $batchlama['BATCH_FAKTUR'],
							'NO_FAKTUR' => $batchlama['NO_FAKTUR'],
							'TGL_BELI' => $batchlama['TGL_BELI'],
							'TGL_EXPIRED' => $batchlama['TGL_EXPIRED'],
							'IDSUPPLIER' => $batchlama['IDSUPPLIER'],
							'HNA' => $batchlama['HNA'],
							'HNA_BESAR' => $batchlama['HNA_BESAR'],
							'DISKON' => $batchlama['DISKON'],
							'MARGIN' => $batchlama['MARGIN'],
							'MARGIN_BPJS' => $batchlama['MARGIN_BPJS'],
							'PPN' => $batchlama['PPN'],
							'HARGA_JUAL' => $batchlama['HARGA_JUAL'],
							'HARGA_JUAL_BPJS' => $batchlama['HARGA_JUAL_BPJS'],
							'HPP' => $batchlama['HPP'],
						])
						->update($batchData);
					if ($updateBatchAllDepo === false) throw new \Exception("Gagal update batch obat dengan ID : " . $lama['KODE_BATCH']);

					// Koreksi penerimaan tetap menjadikan batch penerimaan ini sebagai
					// sumber harga master, bukan memilih harga tertinggi dari batch lain.
					$updateMaster = $db->table('f_obat')->where('ID', $lama['ID_BARANG'])->update([
						'HARGA_JUAL' => $hargaJual,
						'HARGA_JUAL_BPJS' => $hargaJualBpjs,
						'HPP' => $hpp,
						'HNA' => $hna,
						'HNA_BESAR' => $hnaBesar,
						'DISKON' => $diskon,
					]);
					if ($updateMaster === false) throw new \Exception("Gagal memperbarui harga master obat dari koreksi penerimaan.");
				}
			}
			$syncTotal = $this->sinkronkanTotalPenerimaan($db, $idTerima, $headerData['TAGIHAN_FAKTUR_AWAL'] ?? null);
			if ($syncTotal['status'] === false) throw new \Exception($syncTotal['message']);

			return ['status' => true, 'message' => 'Koreksi faktur penerimaan berhasil disimpan.'];
		} catch (\Throwable $e) {
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'updateKoreksiPenerimaanReceived()'
			];
		}
	}
	private function sinkronkanTotalPenerimaan($db, int $idTerima, $tagihanFakturAwal = null): array
	{
		try {
			$total = $db->table('t_penerimaan_barang_detail')
				->select('COALESCE(SUM(GROSS),0) AS GROSS, COALESCE(SUM(GROSS-SUB_TOTAL),0) AS DISKON, COALESCE(SUM(SUB_TOTAL),0) AS SUB_TOTAL, COALESCE(SUM(SUB_TOTAL*PPN/100),0) AS PPN', false)
				->where('ID_TERIMA', $idTerima)->where('JUMLAH_TERIMA >', 0)->get()->getRowArray();
			$retur = $db->table('t_pengembalian_barang')->select('COALESCE(SUM(TOTAL),0) AS TOTAL_RETUR', false)
				->where('ID_TERIMA', $idTerima)->where('STATUS', 'final')->get()->getRowArray();
			$tagihanSistem = (float)$total['SUB_TOTAL'] + (float)$total['PPN'];
			$totalRetur = (float)($retur['TOTAL_RETUR'] ?? 0);
			if ($tagihanFakturAwal === null) {
				$header = $db->table('t_penerimaan_barang')->select('TAGIHAN_FAKTUR_AWAL, TAGIHAN_FAKTUR')->where('ID', $idTerima)->get()->getRowArray();
				$tagihanFakturAwal = $header['TAGIHAN_FAKTUR_AWAL'] ?? $header['TAGIHAN_FAKTUR'] ?? $tagihanSistem;
			}
			$updated = $db->table('t_penerimaan_barang')->where('ID', $idTerima)->update([
				'GROSS' => (float)$total['GROSS'],
				'DISKON' => (float)$total['DISKON'],
				'SUB_TOTAL' => (float)$total['SUB_TOTAL'],
				'PPN' => (float)$total['PPN'],
				'TAGIHAN_AWAL' => $tagihanSistem,
				'TAGIHAN_FAKTUR_AWAL' => (float)$tagihanFakturAwal,
				'TAGIHAN' => max($tagihanSistem - $totalRetur, 0),
				'TAGIHAN_FAKTUR' => max((float)$tagihanFakturAwal - $totalRetur, 0),
				'SELISIH_TAGIHAN' => (float)$tagihanFakturAwal - $tagihanSistem,
				'TOTAL_RETUR' => $totalRetur
			]);
			if (!$updated) throw new \Exception('Gagal menyinkronkan total penerimaan.');
			return ['status' => true, 'message' => 'Total penerimaan tersinkron.'];
		} catch (\Throwable $e) {
			return ['status' => false, 'message' => $e->getMessage()];
		}
	}
	public function submitPenerimaanBarang($id)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$terima = $db->query('SELECT * FROM t_penerimaan_barang WHERE ID = ? FOR UPDATE', [$id])->getRowArray();
			if (empty($terima)) throw new \Exception('Data penerimaan barang tidak ditemukan.');
			if ($terima['STATUS'] == 'received') throw new \Exception('Penerimaan barang sudah disubmit.');

			$detail = $db->table('t_penerimaan_barang_detail')->where('ID_TERIMA', $id)->get()->getResultArray();
			if (empty($detail)) throw new \Exception('Detail penerimaan barang belum diisi.');

			$detailPesanan = [];
			$sisaPesanan = [];
			$noBatchArr = $idBarangArr = $qtyArr = $expiredArr = [];
			$hnaArr = $hnaBesarArr = $diskonArr = $marginArr = $marginBpjsArr = $ppnArr = [];
			$hargaJualArr = $hargaJualBpjsArr = $hppArr = $keteranganArr = $detailId = $idPesananDetailArr = [];
			$sisaAwalPesanan = [];
			$jumlahLebihArr = [];

			foreach ($detail as $item) {
				$jmlTerima = (float) ($item['JUMLAH_TERIMA'] ?? 0);
				if ($jmlTerima <= 0) {
					continue;
				}

				$pesananDetail = $db->query('SELECT * FROM t_pemesanan_barang_detail WHERE ID = ? FOR UPDATE', [$item['ID_PESANAN_DETAIL']])->getRowArray();
				if (empty($pesananDetail)) throw new \Exception('Detail pesanan tidak ditemukan untuk barang : ' . ($item['NAMA_BARANG'] ?? ''));
				$sisaTersedia = $this->hitungSisaPesananDariPenerimaan($db, $pesananDetail, $id);
				if (!array_key_exists($item['ID_PESANAN_DETAIL'], $sisaAwalPesanan)) {
					$sisaAwalPesanan[$item['ID_PESANAN_DETAIL']] = $sisaTersedia;
				}

				$isiSatuan    = max((float)($item['ISI_SATUAN'] ?? 1), 1);
				$satuanTerima = (int)($item['STATUS_SATUAN'] ?? 0);
				$qtyKecil = $satuanTerima === 1 ? $jmlTerima * $isiSatuan : $jmlTerima;
				$statusSatuanPesanan = (int)($pesananDetail['STATUS_SATUAN'] ?? 0);
				if ($satuanTerima === $statusSatuanPesanan) {
					$qtyDalamSatuanPesanan = $jmlTerima;
				} elseif ($statusSatuanPesanan === 1) {
					// Pesanan satuan besar, penerimaan satuan kecil.
					$qtyDalamSatuanPesanan = $jmlTerima / $isiSatuan;
				} else {
					// Pesanan satuan kecil, penerimaan satuan besar.
					$qtyDalamSatuanPesanan = $jmlTerima * $isiSatuan;
				}
				$index = array_search($item['ID_PESANAN_DETAIL'], $detailPesanan);
				if ($index === false) {
					$detailPesanan[] = $item['ID_PESANAN_DETAIL'];
					$sisaPesanan[] = $sisaTersedia - $qtyDalamSatuanPesanan;
				} else {
					$sisaPesanan[$index] -= $qtyDalamSatuanPesanan;
				}

				// Hitung kelebihan per baris terima
				$sisaAwalItem = $sisaAwalPesanan[$item['ID_PESANAN_DETAIL']];
				if ($sisaAwalItem > 0) {
					$lebihItem = max(0.0, $qtyDalamSatuanPesanan - $sisaAwalItem);
				} else {
					$lebihItem = $qtyDalamSatuanPesanan;
				}

				$harga = (float) ($item['HARGA'] ?? 0);
				$hna = $satuanTerima == '1' ? ($harga / $isiSatuan) : $harga;
				$hnaBesar = $satuanTerima == '1' ? $harga : ($harga * $isiSatuan);

				$detailId[]           = $item['ID'];
				$idPesananDetailArr[] = $item['ID_PESANAN_DETAIL'];
				$jumlahLebihArr[]     = $lebihItem;
				$noBatchArr[]    = $item['NO_BATCH'] ?? null;
				$idBarangArr[]   = $item['ID_BARANG'] ?? null;
				$qtyArr[]        = $qtyKecil;
				$expiredArr[]    = $item['TGL_EXPIRED'] ?? null;
				$hnaArr[]        = $hna;
				$hnaBesarArr[]   = $hnaBesar;
				$diskonArr[]     = (float) ($item['DISKON'] ?? 0);
				$marginArr[]     = (float) ($item['MARGIN'] ?? 0);
				$marginBpjsArr[] = (float) ($item['MARGIN_BPJS'] ?? 20);
				$ppnArr[]        = (float) ($item['PPN'] ?? 0);
				$hargaJualArr[]  = (float) ($item['HARGA_JUAL'] ?? 0);
				$hargaJualBpjsArr[] = (float) ($item['HARGA_JUAL_BPJS'] ?? 0);
				$hppArr[]        = (float) ($item['HPP'] ?? 0);
				$keteranganArr[] = $item['KETERANGAN'] ?? null;
			}

			if (empty($detailId)) throw new \Exception('Tidak ada item yang valid untuk diverifikasi.');
			$batch = $this->detail_obat_po_insert(
				$db,
				$terima['KODE'],
				$terima['NO_FAKTUR'] ?? null,
				$noBatchArr,
				$idBarangArr,
				$terima['TGL_TERIMA'],
				$expiredArr,
				$terima['IDDEPO'],
				$qtyArr,
				$terima['IDSUPPLIER'],
				$hnaArr,
				$hnaBesarArr,
				$diskonArr,
				$marginArr,
				$marginBpjsArr,
				$ppnArr,
				$hargaJualArr,
				$hargaJualBpjsArr,
				$hppArr,
				$keteranganArr
			);
			if ($batch['status'] === false) throw new \Exception($batch['message']);

			foreach ($detailId as $index => $dtId) {
				$updateBatch = $db->table('t_penerimaan_barang_detail')
					->where('ID', $dtId)
					->update([
						'KODE_BATCH' => $batch['batch'][$index] ?? null,
						'STATUS'     => 1,
						'STOK_SETELAH_TERIMA' => $batch['stok_setelah'][$index] ?? null,
						'SISA_PESANAN_SEBELUM' => $sisaAwalPesanan[$idPesananDetailArr[$index]] ?? null,
						'JUMLAH_LEBIH' => $jumlahLebihArr[$index] ?? 0,
						'QTY' => $qtyArr[$index]
					]);
				if ($updateBatch === false) throw new \Exception('Gagal update detail penerimaan barang.');
			}

			foreach ($detailPesanan as $index => $pesanan) {
				$sisaAkhir = $sisaPesanan[$index];
				$updateDetailPesanan = $db->table('t_pemesanan_barang_detail')
					->where('ID', $pesanan)
					->update([
						'SISA_PESANAN' => max(0.0, $sisaAkhir),
						'JUMLAH_LEBIH' => max(0.0, -$sisaAkhir)
					]);
				if ($updateDetailPesanan === false) throw new \Exception('Gagal update sisa pesanan.');
			}
			$detailsPo = $db->table('t_pemesanan_barang_detail')->where('ID_PESANAN', $terima['ID_PESANAN'])->get()->getResultArray();
			$adaSisa = false;
			$adaLebih = false;
			foreach ($detailsPo as $dp) {
				if ((float)($dp['SISA_PESANAN'] ?? 0) > 0.0005) {
					$adaSisa = true;
				}
				if ((float)($dp['JUMLAH_LEBIH'] ?? 0) > 0.0005) {
					$adaLebih = true;
				}
			}
			if ($adaSisa) {
				$statusUpdate = 'partially_received';
			} elseif ($adaLebih) {
				$statusUpdate = 'over_received';
			} else {
				$statusUpdate = 'fully_received';
			}
			$updatePesanan = $db->table('t_pemesanan_barang')->where('ID', $terima['ID_PESANAN'])->update(['STATUS' => $statusUpdate]);
			if ($updatePesanan === false) throw new \Exception('Gagal update status pesanan.');

			$updateTerima = $db->table('t_penerimaan_barang')
				->where('ID', $id)
				->update([
					'STATUS'      => 'received',
					'RECEIVED_AT' => date('Y-m-d H:i:s'),
					'RECEIVED_BY' => session()->get('idp')
				]);
			if ($updateTerima === false) throw new \Exception('Gagal update status penerimaan barang.');

			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Penerimaan barang berhasil disubmit.'
			];
		} catch (\Throwable $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'submitPenerimaanBarang()'
			];
		}
	}

	public function cancelPenerimaanBarang($id)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$statusBatal = $db->table('f_status_mutasi')->where('KODE', 'BPN')->where('STATUS', 1)->get()->getRowArray();
			if (!$statusBatal) throw new \Exception('Status mutasi Batal Penerimaan (BPN) belum tersedia. Jalankan SQL terbaru.');
			$terima = $db->query('SELECT * FROM t_penerimaan_barang WHERE ID = ? FOR UPDATE', [$id])->getRowArray();
			if (!$terima) throw new \Exception('Data penerimaan barang tidak ditemukan.');
			if ($terima['STATUS'] !== 'received') throw new \Exception('Hanya penerimaan berstatus received yang dapat dibatalkan.');
			if ((float)($terima['TOTAL_RETUR'] ?? 0) > 0) throw new \Exception('Penerimaan yang sudah memiliki retur tidak dapat dibatalkan.');
			$hasRetur = $db->table('t_pengembalian_barang')->where('ID_TERIMA', $id)->whereIn('STATUS', ['proses', 'final'])->countAllResults();
			if ($hasRetur > 0) throw new \Exception('Selesaikan atau batalkan dokumen pengembalian supplier terlebih dahulu.');

			$details = $db->table('t_penerimaan_barang_detail')->where('ID_TERIMA', $id)->where('STATUS', 1)->get()->getResultArray();
			if (!$details) throw new \Exception('Detail batch penerimaan tidak ditemukan.');
			$batchGroups = [];
			foreach ($details as $detail) {
				$idBatch = (int)$detail['KODE_BATCH'];
				if (!isset($batchGroups[$idBatch])) {
					$batchGroups[$idBatch] = [
						'qty' => 0,
						'expired' => $detail['TGL_EXPIRED'],
						'no_batch' => $detail['NO_BATCH'],
						'expected' => $detail['STOK_SETELAH_TERIMA'] !== null ? (float)$detail['STOK_SETELAH_TERIMA'] : null
					];
				} elseif ($detail['STOK_SETELAH_TERIMA'] !== null) {
					$batchGroups[$idBatch]['expected'] = max((float)($batchGroups[$idBatch]['expected'] ?? 0), (float)$detail['STOK_SETELAH_TERIMA']);
				}
				$batchGroups[$idBatch]['qty'] += $this->jumlahDalamSatuanKecil($detail, 'JUMLAH_TERIMA');
			}
			// Gunakan mutasi penerimaan
			$mutasiTerima = $db->table('t_mutasi_stok_detail md')
				->select('md.KODE_BATCH, SUM(COALESCE(md.QTY_MASUK,0)) AS QTY_MASUK')
				->join('t_mutasi_stok m', 'm.ID=md.ID_MUTASI')
				->where('m.KODE_RELASI', $terima['KODE'])
				->where('md.QTY_MASUK >', 0)
				->groupBy('md.KODE_BATCH')->get()->getResultArray();
			foreach ($mutasiTerima as $mt) {
				$idBatch = (int)$mt['KODE_BATCH'];
				if (isset($batchGroups[$idBatch]) && (float)$mt['QTY_MASUK'] > 0) {
					$batchGroups[$idBatch]['qty'] = (float)$mt['QTY_MASUK'];
				}
			}

			$ids = $qtys = $expired = $mutasi = $batchNo = [];
			foreach ($batchGroups as $idBatch => $group) {
				$batch = $db->query('SELECT ID, STOK FROM f_obat_detail WHERE ID = ? AND IDDEPO = ? FOR UPDATE', [$idBatch, $terima['IDDEPO']])->getRowArray();
				if (!$batch) throw new \Exception('Batch penerimaan tidak ditemukan di depo terkait.');
				$expected = $group['expected'];
				if ($group['expected'] === null) {
					// Validasi penerimaan lama
					$waktuTerima = $terima['RECEIVED_AT'] ?? $terima['UPDATED_AT'] ?? $terima['CREATED_AT'];
					$pernahKeluar = $db->table('t_mutasi_stok_detail md')
						->join('t_mutasi_stok m', 'm.ID=md.ID_MUTASI')
						->where('md.KODE_BATCH', $idBatch)->where('md.QTY_KELUAR >', 0)
						->where('m.CREATED_AT >', $waktuTerima)->countAllResults();
					if ($pernahKeluar > 0) {
						throw new \Exception('Penerimaan tidak dapat dibatalkan karena batch ' . $group['no_batch'] . ' pernah memiliki mutasi keluar setelah diterima.');
					}
					$expected = $group['qty'];
				}
				if ((float)$batch['STOK'] + 0.0005 < $expected || (float)$batch['STOK'] + 0.0005 < $group['qty']) {
					throw new \Exception('Penerimaan tidak dapat dibatalkan karena stok batch ' . $group['no_batch'] . ' sudah berkurang (minimal: ' . max($expected, $group['qty']) . ', saat ini: ' . $batch['STOK'] . ').');
				}
				$ids[] = $idBatch;
				$qtys[] = $group['qty'];
				$expired[] = $group['expired'];
				$mutasi[] = $statusBatal['ID'];
				$batchNo[] = $group['no_batch'];
			}
			$result = $this->updateStokPenjualan($db, $ids, $qtys, $expired, $mutasi, $terima['IDDEPO'], 0, $terima['IDDEPO'], $terima['KODE'] . '-BTL', $batchNo);
			if ($result['status'] === false) throw new \Exception($result['message']);

			// Hitung sisa pesanan
			$pesananDetails = $db->table('t_pemesanan_barang_detail')->where('ID_PESANAN', $terima['ID_PESANAN'])->get()->getResultArray();
			foreach ($pesananDetails as $pd) {
				$diterimaLain = $db->table('t_penerimaan_barang_detail d')
					->select('d.JUMLAH_TERIMA, d.STATUS_SATUAN, d.ISI_SATUAN')
					->join('t_penerimaan_barang p', 'p.ID=d.ID_TERIMA')
					->where('d.ID_PESANAN_DETAIL', $pd['ID'])->where('p.STATUS', 'received')
					->where('p.ID !=', $id)->get()->getResultArray();
				$totalDalamSatuanPesanan = 0;
				foreach ($diterimaLain as $dl) {
					$jumlah = (float)$dl['JUMLAH_TERIMA'];
					$isi = max((float)$dl['ISI_SATUAN'], 1);
					if ((int)$dl['STATUS_SATUAN'] === (int)$pd['STATUS_SATUAN']) $totalDalamSatuanPesanan += $jumlah;
					elseif ((int)$pd['STATUS_SATUAN'] === 1) $totalDalamSatuanPesanan += $jumlah / $isi;
					else $totalDalamSatuanPesanan += $jumlah * $isi;
				}
				$sisaBaru = (float)$pd['JUMLAH'] - $totalDalamSatuanPesanan;
				$sisaClamped = max(0.0, $sisaBaru);
				$lebihBaru = max(0.0, -$sisaBaru);
				if (!$db->table('t_pemesanan_barang_detail')->where('ID', $pd['ID'])->update([
					'SISA_PESANAN' => $sisaClamped,
					'JUMLAH_LEBIH' => $lebihBaru
				])) {
					throw new \Exception('Gagal menghitung ulang sisa pesanan.');
				}
				$pd['SISA_PESANAN'] = $sisaClamped;
				$pd['JUMLAH_LEBIH'] = $lebihBaru;
			}
			$semuaBelumDiterima = true;
			$adaSisa = false;
			$adaLebih = false;
			foreach ($pesananDetails as $pd) {
				$sisa = (float)$pd['SISA_PESANAN'];
				$jml = (float)$pd['JUMLAH'];
				$lebih = (float)($pd['JUMLAH_LEBIH'] ?? 0);
				if ($sisa < $jml - 0.0005 || $lebih > 0.0005) {
					$semuaBelumDiterima = false;
				}
				if ($sisa > 0.0005) {
					$adaSisa = true;
				}
				if ($lebih > 0.0005) {
					$adaLebih = true;
				}
			}
			if ($semuaBelumDiterima) {
				$statusPesananBatal = 'submitted';
			} elseif ($adaSisa) {
				$statusPesananBatal = 'partially_received';
			} elseif ($adaLebih) {
				$statusPesananBatal = 'over_received';
			} else {
				$statusPesananBatal = 'fully_received';
			}
			$db->table('t_pemesanan_barang')->where('ID', $terima['ID_PESANAN'])->update(['STATUS' => $statusPesananBatal]);
			$db->table('t_penerimaan_barang_detail')->where('ID_TERIMA', $id)->update([
				'KODE_BATCH' => null,
				'STATUS' => null,
				'STOK_SETELAH_TERIMA' => null,
				'SISA_PESANAN_SEBELUM' => null,
				'JUMLAH_LEBIH' => 0
			]);
			if (!$db->table('t_penerimaan_barang')->where('ID', $id)->update([
				'STATUS' => 'ordered',
				'RECEIVED_AT' => null,
				'RECEIVED_BY' => null,
				'UPDATED_AT' => date('Y-m-d H:i:s'),
				'UPDATED_BY' => session()->get('idp')
			])) throw new \Exception('Gagal mengembalikan penerimaan agar dapat diproses ulang.');
			if ($db->transStatus() === false) throw new \Exception('Transaksi batal penerimaan gagal.');
			$db->transCommit();
			return ['status' => true, 'message' => 'Penerimaan berhasil dibatalkan. Stok dikembalikan dan dokumen dapat diproses ulang.'];
		} catch (\Throwable $e) {
			$db->transRollback();
			return ['status' => false, 'message' => $e->getMessage(), 'method' => 'cancelPenerimaanBarang()'];
		}
	}
	//e: penerimaan barang

	//s: pengembalian barang
	public function savePengembalianBarang()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$items = json_decode((string) $this->request->getPost('detail_retur'), true) ?: [];
			$idRetur = (int)$this->request->getPost('pengembalian_id');
			$idTerima = (int) $this->request->getPost('id_terima');
			$existingRetur = null;
			if ($idRetur > 0) {
				$existingRetur = $db->query('SELECT * FROM t_pengembalian_barang WHERE ID = ? FOR UPDATE', [$idRetur])->getRowArray();
				if (!$existingRetur || $existingRetur['STATUS'] !== 'proses') throw new \Exception('Hanya pengembalian berstatus proses yang dapat diedit.');
				if ((int)$existingRetur['ID_TERIMA'] !== $idTerima) throw new \Exception('Penerimaan pengembalian tidak sesuai.');
			}
			$terima = $db->table('t_penerimaan_barang')->where('ID', $idTerima)->where('STATUS', 'received')->get()->getRowArray();
			if (!$terima) throw new \Exception('Penerimaan barang tidak ditemukan atau belum diterima.');

			$validMap = [];
			foreach ($items as $item) {
				$idDetail = (int) ($item['id_detail'] ?? 0);
				$jumlah = (float) $this->helper->clearFormatAngka($item['jumlah'] ?? 0);
				if ($idDetail > 0 && $jumlah > 0) $validMap[$idDetail] = ($validMap[$idDetail] ?? 0) + $jumlah;
			}
			$valid = [];
			foreach ($validMap as $idDetail => $jumlah) $valid[] = compact('idDetail', 'jumlah');
			if (!$valid) throw new \Exception('Isi jumlah retur minimal untuk satu barang.');
			$idAlasanPengembalian = (int)$this->request->getPost('id_alasan_pengembalian');
			if (!array_key_exists($idAlasanPengembalian, $this->helper->alasan_pengembalian_supplier())) {
				throw new \Exception('Alasan pengembalian supplier tidak valid.');
			}

			$headerRetur = [
				'ID_TERIMA' => $idTerima,
				'IDDEPO' => $terima['IDDEPO'],
				'STATUS' => 'proses',
				'ID_ALASAN_PENGEMBALIAN' => $idAlasanPengembalian,
				'CATATAN' => $this->request->getPost('keterangan'),
				'UPDATED_AT' => date('Y-m-d H:i:s'),
				'UPDATED_BY' => session()->get('idp')
			];
			if ($existingRetur) {
				if (!$db->table('t_pengembalian_barang')->where('ID', $idRetur)->update($headerRetur)) throw new \Exception('Gagal memperbarui header pengembalian.');
				if (!$db->table('t_pengembalian_barang_detail')->where('ID_PENGEMBALIAN', $idRetur)->delete()) throw new \Exception('Gagal memperbarui detail pengembalian.');
			} else {
				$headerRetur['KODE_RETUR'] = 'RTB' . date('YmdHis') . random_int(100, 999);
				$headerRetur['TGL_RETUR'] = date('Y-m-d H:i:s');
				$headerRetur['CREATED_AT'] = date('Y-m-d H:i:s');
				$headerRetur['CREATED_BY'] = session()->get('idp');
				if (!$db->table('t_pengembalian_barang')->insert($headerRetur)) throw new \Exception('Gagal menyimpan header pengembalian.');
				$idRetur = $db->insertID();
			}
			$jumlahAll = $grossAll = $diskonAll = $subAll = $ppnAll = $totalAll = 0;

			foreach ($valid as $row) {
				$d = $db->query('SELECT * FROM t_penerimaan_barang_detail WHERE ID = ? AND ID_TERIMA = ? FOR UPDATE', [$row['idDetail'], $idTerima])->getRowArray();
				if (!$d) throw new \Exception('Detail penerimaan tidak valid.');
				if ((int)($d['STATUS'] ?? 0) !== 1 || empty($d['KODE_BATCH'])) throw new \Exception('Detail penerimaan belum memiliki batch aktif.');
				$sudah = (float) ($db->table('t_pengembalian_barang_detail d')->selectSum('d.JUMLAH_RETUR', 'JUMLAH')
					->join('t_pengembalian_barang r', 'r.ID=d.ID_PENGEMBALIAN')->where('d.ID_PENERIMAAN_DETAIL', $d['ID'])
					->whereIn('r.STATUS', ['proses', 'final'])->where('r.ID !=', $idRetur)->get()->getRowArray()['JUMLAH'] ?? 0);
				if ($row['jumlah'] > (float) $d['JUMLAH_TERIMA'] - $sudah) throw new \Exception('Jumlah retur ' . $d['NAMA_BARANG'] . ' melebihi sisa yang dapat diretur.');
				$gross = $row['jumlah'] * (float) $d['HARGA'];
				$diskon = $gross * (float) $d['DISKON'] / 100;
				$sub = $gross - $diskon;
				$ppn = $sub * (float) $d['PPN'] / 100;
				$total = $sub + $ppn;
				$detailQty = $d;
				$detailQty['JUMLAH_RETUR'] = $row['jumlah'];
				$qty = $this->jumlahDalamSatuanKecil($detailQty, 'JUMLAH_RETUR');
				// Petakan kolom detail
				$insert = [
					'ID_PENGEMBALIAN' => $idRetur,
					'ID_TERIMA' => $idTerima,
					'ID_PENERIMAAN_DETAIL' => $d['ID'],
					'ID_BARANG' => $d['ID_BARANG'],
					'NAMA_BARANG' => $d['NAMA_BARANG'],
					'JUMLAH_TERIMA' => $d['JUMLAH_TERIMA'],
					'JUMLAH_RETUR' => $row['jumlah'],
					'SATUAN_TERIMA' => $d['SATUAN_TERIMA'],
					'SATUAN_BESAR' => $d['SATUAN_BESAR'],
					'SATUAN_KECIL' => $d['SATUAN_KECIL'],
					'STATUS_SATUAN' => $d['STATUS_SATUAN'],
					'ISI_SATUAN' => $d['ISI_SATUAN'],
					'NO_BATCH' => $d['NO_BATCH'],
					'TGL_EXPIRED' => $d['TGL_EXPIRED'],
					'HARGA' => $d['HARGA'],
					'GROSS' => $gross,
					'SUB_TOTAL' => $sub,
					'DISKON' => $d['DISKON'],
					'MARGIN' => $d['MARGIN'],
					'PPN' => $d['PPN'],
					'TOTAL' => $total,
					'HPP' => $d['HPP'],
					'HARGA_JUAL' => $d['HARGA_JUAL'],
					'KODE_BATCH' => $d['KODE_BATCH'],
					'QTY' => $qty,
					'KETERANGAN' => $d['KETERANGAN'],
					'STATUS' => $d['STATUS'],
					'CREATED_AT' => date('Y-m-d H:i:s'),
					'CREATED_BY' => session()->get('idp')
				];
				if (!$db->table('t_pengembalian_barang_detail')->insert($insert)) throw new \Exception('Gagal menyimpan detail retur.');
				$jumlahAll += $row['jumlah'];
				$grossAll += $gross;
				$diskonAll += $diskon;
				$subAll += $sub;
				$ppnAll += $ppn;
				$totalAll += $total;
			}
			$updateHeader = $db->table('t_pengembalian_barang')->where('ID', $idRetur)->update([
				'JUMLAH_RETUR' => $jumlahAll,
				'GROSS' => $grossAll,
				'DISKON' => $diskonAll,
				'SUB_TOTAL' => $subAll,
				'PPN' => $ppnAll,
				'TOTAL' => $totalAll
			]);
			if (!$updateHeader) throw new \Exception('Gagal memperbarui total pengembalian.');
			$db->transCommit();
			return ['status' => true, 'message' => $existingRetur ? 'Pengembalian berhasil diperbarui.' : 'Pengembalian tersimpan dan menunggu accept/reject.', 'id' => $idRetur];
		} catch (\Throwable $e) {
			$db->transRollback();
			return ['status' => false, 'message' => $e->getMessage(), 'method' => 'savePengembalianBarang()'];
		}
	}

	public function updatePengembalianBarang($id, $action)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$statusReturSupplier = $db->table('f_status_mutasi')->where('KODE', 'RS')->where('STATUS', 1)->get()->getRowArray();
			if (!$statusReturSupplier) throw new \Exception('Status mutasi Retur ke Supplier (RS) belum tersedia.');
			$retur = $db->query('SELECT * FROM t_pengembalian_barang WHERE ID = ? FOR UPDATE', [$id])->getRowArray();
			if (!$retur || $retur['STATUS'] !== 'proses') throw new \Exception('Pengembalian tidak ditemukan atau sudah diproses.');
			if ($action === 'reject') {
				$db->table('t_pengembalian_barang')->where('ID', $id)->update(['STATUS' => 'batal', 'UPDATED_AT' => date('Y-m-d H:i:s'), 'UPDATED_BY' => session()->get('idp')]);
				$db->transCommit();
				return ['status' => true, 'message' => 'Pengembalian ditolak. Stok dan penerimaan tidak berubah.'];
			}
			if ($action !== 'accept') throw new \Exception('Aksi tidak valid.');
			$penerimaan = $db->query('SELECT * FROM t_penerimaan_barang WHERE ID = ? FOR UPDATE', [$retur['ID_TERIMA']])->getRowArray();
			if (!$penerimaan) throw new \Exception('Penerimaan barang untuk pengembalian tidak ditemukan.');
			$details = $db->table('t_pengembalian_barang_detail')->where('ID_PENGEMBALIAN', $id)->get()->getResultArray();
			if (!$details) throw new \Exception('Detail pengembalian tidak ditemukan.');
			$db->table('t_pengembalian_barang_batch')->where('ID_PENGEMBALIAN', $id)->delete();
			foreach ($details as $d) {
				$asal = $db->table('f_obat_detail')->where('ID', $d['KODE_BATCH'])->get()->getRowArray();
				if (!$asal) throw new \Exception('Batch asal ' . $d['NAMA_BARANG'] . ' tidak ditemukan.');
				$batches = $db->table('f_obat_detail')->where('IDOBAT', $asal['IDOBAT'])->where('BATCH_FAKTUR', $asal['BATCH_FAKTUR'])
					->where('NO_FAKTUR', $asal['NO_FAKTUR'])->where('TGL_EXPIRED', $asal['TGL_EXPIRED'])
					->where('IDDEPO', $retur['IDDEPO'])->where('STATUSID', 1)
					->orderBy("ID = " . (int)$asal['ID'], 'DESC', false)->get()->getResultArray();
				// Gunakan satuan kecil
				$sisa = $this->jumlahDalamSatuanKecil($d, 'JUMLAH_RETUR');
				foreach ($batches as $b) {
					if ($sisa <= 0) break;
					$ambil = min((float)$b['STOK'], $sisa);
					if ($ambil <= 0) continue;
					$sesudah = (float)$b['STOK'] - $ambil;
					$updateStokSupplier = $this->updateStokPenjualan($db, [$b['ID']], [$ambil], [$b['TGL_EXPIRED']], [(string)$statusReturSupplier['ID']], $b['IDDEPO'], 0, $b['IDDEPO'], $retur['KODE_RETUR']);
					if ($updateStokSupplier['status'] === false) throw new \Exception($updateStokSupplier['message']);
					$logBatch = $db->table('t_pengembalian_barang_batch')->insert([
						'ID_PENGEMBALIAN' => $id,
						'ID_PENGEMBALIAN_DETAIL' => $d['ID'],
						'ID_BATCH' => $b['ID'],
						'ID_BARANG' => $d['ID_BARANG'],
						'IDDEPO' => $b['IDDEPO'],
						'KODE_BATCH' => $b['KODE_BATCH'],
						'NO_BATCH' => $b['NO_BATCH'],
						'TGL_EXPIRED' => $b['TGL_EXPIRED'],
						'QTY_RETUR' => $ambil,
						'STOK_SEBELUM' => $b['STOK'],
						'STOK_SESUDAH' => $sesudah,
						'CREATED_AT' => date('Y-m-d H:i:s')
					]);
					if (!$logBatch) throw new \Exception('Gagal menyimpan snapshot batch pengembalian.');
					$sisa -= $ambil;
				}
				if ($sisa > 0) throw new \Exception('Stok batch ' . $d['NAMA_BARANG'] . ' tidak mencukupi.');
			}
			$db->table('t_pengembalian_barang')->where('ID', $id)->update(['STATUS' => 'final', 'UPDATED_AT' => date('Y-m-d H:i:s'), 'UPDATED_BY' => session()->get('idp')]);
			$syncRetur = $this->sinkronkanReturPenerimaan($db, (int)$retur['ID_TERIMA']);
			if ($syncRetur['status'] === false) throw new \Exception($syncRetur['message']);
			$db->transCommit();
			return ['status' => true, 'message' => 'Pengembalian diterima dan stok batch telah diproses.'];
		} catch (\Throwable $e) {
			$db->transRollback();
			return ['status' => false, 'message' => $e->getMessage(), 'method' => 'updatePengembalianBarang()'];
		}
	}

	public function cancelPengembalianBarang($id)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();
		try {
			$statusBatalSupplier = $db->table('f_status_mutasi')->where('KODE', 'BRS')->where('STATUS', 1)->get()->getRowArray();
			if (!$statusBatalSupplier) throw new \Exception('Status mutasi Batal Retur Supplier (BRS) belum tersedia. Jalankan SQL status mutasi terbaru.');
			$retur = $db->query('SELECT * FROM t_pengembalian_barang WHERE ID = ? FOR UPDATE', [$id])->getRowArray();
			if (!$retur) throw new \Exception('Pengembalian tidak ditemukan.');
			if ($retur['STATUS'] !== 'final') throw new \Exception('Hanya pengembalian final yang dapat dibatalkan.');
			$penerimaan = $db->query('SELECT * FROM t_penerimaan_barang WHERE ID = ? FOR UPDATE', [$retur['ID_TERIMA']])->getRowArray();
			if (!$penerimaan) throw new \Exception('Penerimaan barang untuk pengembalian tidak ditemukan.');
			$details = $db->table('t_pengembalian_barang_detail')->where('ID_PENGEMBALIAN', $id)->get()->getResultArray();
			$batches = $db->table('t_pengembalian_barang_batch')->where('ID_PENGEMBALIAN', $id)->get()->getResultArray();
			if (!$details) throw new \Exception('Riwayat detail pengembalian tidak lengkap.');
			if (!$batches) {
				// Rekonstruksi batch lama
				$mutasiRetur = $db->table('t_mutasi_stok_detail md')
					->select('md.KODE_BATCH AS ID_BATCH, md.EXPIRED_DATE AS TGL_EXPIRED, SUM(COALESCE(md.QTY_KELUAR,0)) AS QTY_RETUR')
					->join('t_mutasi_stok m', 'm.ID=md.ID_MUTASI')
					->where('m.KODE_RELASI', $retur['KODE_RETUR'])
					->where('md.QTY_KELUAR >', 0)
					->groupBy('md.KODE_BATCH, md.EXPIRED_DATE')->get()->getResultArray();
				foreach ($mutasiRetur as $mr) {
					$mr['NO_BATCH'] = '';
					$batches[] = $mr;
				}
			}
			if (!$batches) {
				// Fallback dokumen lama
				foreach ($details as $detail) {
					$idBatch = (int)($detail['KODE_BATCH'] ?? 0);
					if ($idBatch <= 0) throw new \Exception('Batch pengembalian lama tidak dapat direkonstruksi.');
					$qty = $this->jumlahDalamSatuanKecil($detail, 'JUMLAH_RETUR');
					if (!isset($batches[$idBatch])) {
						$batches[$idBatch] = ['ID_BATCH' => $idBatch, 'TGL_EXPIRED' => $detail['TGL_EXPIRED'], 'QTY_RETUR' => 0, 'NO_BATCH' => $detail['NO_BATCH'] ?? ''];
					}
					$batches[$idBatch]['QTY_RETUR'] += $qty;
				}
				$batches = array_values($batches);
			}

			// Kembalikan stok pengembalian
			foreach ($batches as $batchLog) {
				$batch = $db->query('SELECT ID, IDOBAT, IDDEPO FROM f_obat_detail WHERE ID = ? FOR UPDATE', [$batchLog['ID_BATCH']])->getRowArray();
				if (!$batch) throw new \Exception('Batch pengembalian ' . ($batchLog['NO_BATCH'] ?? '') . ' tidak ditemukan.');
				$qty = (float)$batchLog['QTY_RETUR'];
				$updateStokBatal = $this->updateTambahStokPenjualan($db, [$batch['ID']], [$qty], [$batchLog['TGL_EXPIRED']], [(string)$statusBatalSupplier['ID']], 0, $batch['IDDEPO'], $batch['IDDEPO'], $retur['KODE_RETUR'] . '-BTL', [$batchLog['NO_BATCH']]);
				if ($updateStokBatal['status'] === false) throw new \Exception($updateStokBatal['message']);
			}

			if (!$db->table('t_pengembalian_barang_batch')->where('ID_PENGEMBALIAN', $id)->delete()) throw new \Exception('Gagal membersihkan log batch pengembalian.');
			if (!$db->table('t_pengembalian_barang')->where('ID', $id)->update([
				'STATUS' => 'proses',
				'UPDATED_AT' => date('Y-m-d H:i:s'),
				'UPDATED_BY' => session()->get('idp')
			])) throw new \Exception('Gagal mengembalikan pengembalian menjadi proses.');
			$syncRetur = $this->sinkronkanReturPenerimaan($db, (int)$retur['ID_TERIMA']);
			if ($syncRetur['status'] === false) throw new \Exception($syncRetur['message']);
			if ($db->transStatus() === false) throw new \Exception('Transaksi batal pengembalian gagal.');
			$db->transCommit();
			return ['status' => true, 'message' => 'Pengembalian berhasil dibatalkan, stok dikembalikan, dan dokumen dapat diedit kembali.'];
		} catch (\Throwable $e) {
			$db->transRollback();
			return ['status' => false, 'message' => $e->getMessage(), 'method' => 'cancelPengembalianBarang()'];
		}
	}

	private function sinkronkanReturPenerimaan($db, int $idTerima): array
	{
		try {
			$header = $db->query('SELECT * FROM t_penerimaan_barang WHERE ID = ? FOR UPDATE', [$idTerima])->getRowArray();
			if (!$header) throw new \Exception('Penerimaan untuk sinkronisasi retur tidak ditemukan.');
			$rekap = $db->table('t_pengembalian_barang')->select('COALESCE(SUM(JUMLAH_RETUR),0) AS JUMLAH, COALESCE(SUM(TOTAL),0) AS TOTAL', false)
				->where('ID_TERIMA', $idTerima)->where('STATUS', 'final')->get()->getRowArray();
			$jumlahRetur = (float)($rekap['JUMLAH'] ?? 0);
			$totalRetur = (float)($rekap['TOTAL'] ?? 0);
			$totalReturLama = (float)($header['TOTAL_RETUR'] ?? 0);
			$tagihanAwal = $header['TAGIHAN_AWAL'] !== null ? (float)$header['TAGIHAN_AWAL'] : (float)$header['TAGIHAN'] + $totalReturLama;
			$tagihanFakturAwal = $header['TAGIHAN_FAKTUR_AWAL'] !== null ? (float)$header['TAGIHAN_FAKTUR_AWAL'] : (float)$header['TAGIHAN_FAKTUR'] + $totalReturLama;
			$updated = $db->table('t_penerimaan_barang')->where('ID', $idTerima)->update([
				'JUMLAH_RETUR' => $jumlahRetur,
				'TOTAL_RETUR' => $totalRetur,
				'TAGIHAN_AWAL' => $tagihanAwal,
				'TAGIHAN_FAKTUR_AWAL' => $tagihanFakturAwal,
				'TAGIHAN' => max($tagihanAwal - $totalRetur, 0),
				'TAGIHAN_FAKTUR' => max($tagihanFakturAwal - $totalRetur, 0),
				'SELISIH_TAGIHAN' => $tagihanFakturAwal - $tagihanAwal
			]);
			if (!$updated) throw new \Exception('Gagal menyinkronkan tagihan penerimaan.');
			if (!$db->table('t_penerimaan_barang_detail')->where('ID_TERIMA', $idTerima)->update(['JUMLAH_RETUR' => 0, 'TOTAL_RETUR' => 0])) {
				throw new \Exception('Gagal mereset rekap detail retur.');
			}
			$detailRetur = $db->table('t_pengembalian_barang_detail d')
				->select('d.ID_PENERIMAAN_DETAIL, SUM(d.JUMLAH_RETUR) AS JUMLAH, SUM(d.TOTAL) AS TOTAL')
				->join('t_pengembalian_barang r', 'r.ID=d.ID_PENGEMBALIAN')
				->where('r.ID_TERIMA', $idTerima)->where('r.STATUS', 'final')
				->groupBy('d.ID_PENERIMAAN_DETAIL')->get()->getResultArray();
			foreach ($detailRetur as $row) {
				if (!$db->table('t_penerimaan_barang_detail')->where('ID', $row['ID_PENERIMAAN_DETAIL'])->update([
					'JUMLAH_RETUR' => (float)$row['JUMLAH'],
					'TOTAL_RETUR' => (float)$row['TOTAL']
				])) throw new \Exception('Gagal menyinkronkan rekap detail retur.');
			}
			return ['status' => true, 'message' => 'Retur dan tagihan tersinkron.'];
		} catch (\Throwable $e) {
			return ['status' => false, 'message' => $e->getMessage()];
		}
	}

	private function jumlahDalamSatuanKecil(array $detail, string $jumlahField): float
	{
		$jumlah = (float)($detail[$jumlahField] ?? 0);
		if (!array_key_exists('STATUS_SATUAN', $detail) || $detail['STATUS_SATUAN'] === null) {
			$qtyLama = (float)($detail['QTY'] ?? 0);
			return $qtyLama > 0 ? $qtyLama : $jumlah;
		}
		$statusSatuan = (int)($detail['STATUS_SATUAN'] ?? 0);
		$isiSatuan = max((float)($detail['ISI_SATUAN'] ?? 1), 1);
		return $statusSatuan === 1 ? $jumlah * $isiSatuan : $jumlah;
	}

	private function hitungSisaPesananDariPenerimaan($db, array $pesananDetail, int $excludeTerima = 0): float
	{
		$builder = $db->table('t_penerimaan_barang_detail d')
			->select('d.JUMLAH_TERIMA, d.STATUS_SATUAN, d.ISI_SATUAN, d.QTY')
			->join('t_penerimaan_barang p', 'p.ID=d.ID_TERIMA')
			->where('d.ID_PESANAN_DETAIL', $pesananDetail['ID'])
			->where('p.STATUS', 'received');
		if ($excludeTerima > 0) $builder->where('p.ID !=', $excludeTerima);
		$totalDiterima = 0.0;
		foreach ($builder->get()->getResultArray() as $detail) {
			$jumlahTerima = (float)($detail['JUMLAH_TERIMA'] ?? 0);
			$isiSatuan = max((float)($detail['ISI_SATUAN'] ?? 1), 1);
			$statusTerima = (int)($detail['STATUS_SATUAN'] ?? 0);
			$statusPesanan = (int)($pesananDetail['STATUS_SATUAN'] ?? 0);
			if ($statusTerima === $statusPesanan) {
				$totalDiterima += $jumlahTerima;
			} elseif ($statusPesanan === 1) {
				$totalDiterima += $jumlahTerima / $isiSatuan;
			} else {
				$totalDiterima += $jumlahTerima * $isiSatuan;
			}
		}
		return (float)$pesananDetail['JUMLAH'] - $totalDiterima;
	}

	//e: pengembalian barang

	//s: repacking
	private function calculateFarmasiPricing(float $hna, float $diskon, float $margin, float $marginBpjs, float $ppn): array
	{
		// 1. Hitung HPP (HNA + PPN - Diskon)
		$hpp = $hna * (1 + $ppn / 100) * (1 - $diskon / 100);

		// 2. Hitung Harga Jual Raw dari HPP
		$hargaJualRaw = $hpp * (1 + $margin / 100);
		$hargaJualBpjsRaw = $hpp * (1 + $marginBpjs / 100);

		return [
			'hpp'             => $hpp,
			'harga_jual'      => $hargaJualRaw,
			'harga_jual_bpjs' => $hargaJualBpjsRaw,
		];
	}

	public function saveRepacking()
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();

		try {
			$json  = $this->request->getJSON(true);
			$repackingId = (int)($json['repacking_id'] ?? 0);
			$depo  = $json['depo'] ?? null;
			$tanggal = date_saveto_db($json['tanggal'] ?? date('d-m-Y'), 1);
			$keterangan = $json['keterangan'] ?? '';

			$idObatAsal = $json['id_obat_asal'] ?? null;
			$idBatchAsal = $json['id_batch_asal'] ?? null;
			$qtyAsal = (float)($json['qty_asal'] ?? 0);

			$idObatHasil = $json['id_obat_hasil'] ?? null;
			$qtyHasil = (float)($json['qty_hasil'] ?? 0);
			$batchHasilNo = trim($json['batch_hasil_no'] ?? '');
			$tglExpiredHasil = date_saveto_db($json['tgl_expired_hasil'] ?? '', 1);
			$marginHasil = (float)($json['margin_hasil'] ?? 25);
			$marginBpjsHasil = (float)($json['margin_bpjs_hasil'] ?? 20);

			if (empty($depo)) throw new \Exception('Depo/Gudang belum dipilih.');
			if (empty($idObatAsal) || empty($idBatchAsal) || $qtyAsal <= 0) throw new \Exception('Data barang asal tidak valid.');
			if (empty($idObatHasil) || $qtyHasil <= 0) throw new \Exception('Data barang hasil tidak valid.');
			if (empty($batchHasilNo)) throw new \Exception('Nomor Batch hasil repacking belum diisi.');
			if (empty($tglExpiredHasil)) throw new \Exception('Tanggal Expired hasil repacking belum diisi.');

			// Validasi stok asal
			$detailAsal = $db->table('f_obat_detail')->where('ID', $idBatchAsal)->where('IDDEPO', $depo)->get()->getRowArray();
			if (!$detailAsal) throw new \Exception('Data batch asal tidak ditemukan atau tidak berada di depo yang dipilih.');
			if ((string)$detailAsal['IDOBAT'] !== (string)$idObatAsal) throw new \Exception('Barang asal tidak sesuai dengan batch yang dipilih.');
			if ($detailAsal['STOK'] < $qtyAsal) throw new \Exception("Stok batch asal tidak mencukupi. Tersedia: {$detailAsal['STOK']}, Diminta: {$qtyAsal}");

			$obatAsal = $db->table('f_obat')->where('ID', $idObatAsal)->get()->getRowArray();
			if (!$obatAsal) throw new \Exception('Master barang asal tidak ditemukan.');
			$obatHasil = $db->table('f_obat')->where('ID', $idObatHasil)->get()->getRowArray();
			if (!$obatHasil) throw new \Exception('Master barang hasil tidak ditemukan.');

			// Hitung harga hasil
			$hppAsal = (float)$detailAsal['HPP'];
			$totalCostAsal = $qtyAsal * $hppAsal;
			$hppHasil = $totalCostAsal / $qtyHasil;

			// Alokasikan HNA hasil
			$hnaAsal = (float)($detailAsal['HNA'] ?? 0);
			if ($hnaAsal <= 0) $hnaAsal = (float)($obatAsal['HNA'] ?? 0);
			if ($hnaAsal <= 0) throw new \Exception('HNA barang asal belum tersedia.');
			$isiSatuanHasil = (float)($obatHasil['ISI_SATUAN'] ?? 0);
			if ($isiSatuanHasil <= 0) throw new \Exception('Isi satuan barang hasil belum diatur pada master barang.');
			$totalHnaAsal = $qtyAsal * $hnaAsal;
			$qtyBesarHasil = $qtyHasil / $isiSatuanHasil;
			if ($qtyBesarHasil <= 0) throw new \Exception('Jumlah satuan besar hasil repacking tidak valid.');
			$hnaBesarHasil = $totalHnaAsal / $qtyBesarHasil;
			$hnaHasil = $hnaBesarHasil / $isiSatuanHasil;
			$ppnRate = (float)ppn();
			$pricing = $this->calculateFarmasiPricing($hnaHasil, 0, $marginHasil, $marginBpjsHasil, $ppnRate);
			$hargaJualHasil = $pricing['harga_jual'];
			$hargaJualBpjsHasil = $pricing['harga_jual_bpjs'];

			// Perbarui draft lama
			if ($repackingId > 0) {
				$repack = $db->query('SELECT * FROM f_repacking WHERE ID = ? FOR UPDATE', [$repackingId])->getRowArray();
				if (!$repack) throw new \Exception('Draft repacking tidak ditemukan.');
				if ($repack['STATUS'] !== 'draft') throw new \Exception('Hanya repacking berstatus draft yang dapat diedit.');

				$detailDraft = $db->table('f_repacking_detail')->where('ID_REPACK', $repackingId)->get()->getResultArray();
				$idDetailAsal = $idDetailHasil = 0;
				foreach ($detailDraft as $detail) {
					if ($detail['JENIS'] === 'ASAL') $idDetailAsal = (int)$detail['ID'];
					if ($detail['JENIS'] === 'HASIL') $idDetailHasil = (int)$detail['ID'];
				}
				if (!$idDetailAsal || !$idDetailHasil) throw new \Exception('Detail draft repacking tidak lengkap.');

				$updateHeader = $db->table('f_repacking')->where('ID', $repackingId)->update([
					'TANGGAL' => $tanggal,
					'IDDEPO' => $depo,
					'KETERANGAN' => $keterangan,
					'UPDATED_BY' => session()->get('idp') ?? 1,
					'UPDATED_AT' => date('Y-m-d H:i:s')
				]);
				$updateAsal = $db->table('f_repacking_detail')->where('ID', $idDetailAsal)->update([
					'ID_BARANG' => $idObatAsal,
					'KODE_BATCH_DETAIL' => $idBatchAsal,
					'BATCH_NO' => $detailAsal['BATCH_FAKTUR'],
					'TGL_EXPIRED' => $detailAsal['TGL_EXPIRED'],
					'QTY' => $qtyAsal,
					'HPP' => $hppAsal,
					'HNA' => (float)($detailAsal['HNA'] ?? 0),
					'HNA_BESAR' => (float)($detailAsal['HNA_BESAR'] ?? 0),
					'HARGA_JUAL' => $detailAsal['HARGA_JUAL'],
					'HARGA_JUAL_BPJS' => $detailAsal['HARGA_JUAL_BPJS'] ?? $detailAsal['HPP'],
					'MARGIN' => $detailAsal['MARGIN'] ?? 0,
					'MARGIN_BPJS' => $detailAsal['MARGIN_BPJS'] ?? 0,
					'PPN' => $detailAsal['PPN'] ?? 0
				]);
				$updateHasil = $db->table('f_repacking_detail')->where('ID', $idDetailHasil)->update([
					'ID_BARANG' => $idObatHasil,
					'KODE_BATCH_DETAIL' => null,
					'BATCH_NO' => $batchHasilNo,
					'TGL_EXPIRED' => $tglExpiredHasil,
					'QTY' => $qtyHasil,
					'HPP' => $hppHasil,
					'HNA' => $hnaHasil,
					'HNA_BESAR' => $hnaBesarHasil,
					'HARGA_JUAL' => $hargaJualHasil,
					'HARGA_JUAL_BPJS' => $hargaJualBpjsHasil,
					'MARGIN' => $marginHasil,
					'MARGIN_BPJS' => $marginBpjsHasil,
					'PPN' => $ppnRate
				]);
				if (!$updateHeader || !$updateAsal || !$updateHasil || $db->transStatus() === false) {
					throw new \Exception('Gagal memperbarui draft repacking.');
				}
				$db->transCommit();
				return ['status' => true, 'message' => 'Draft repacking ' . $repack['NO_REPACK'] . ' berhasil diperbarui.'];
			}

			// Buat header repacking
			$noRepack = 'RPCK' . date('YmdHis') . rand(100, 999);
			$repackingData = [
				'NO_REPACK' => $noRepack,
				'TANGGAL' => $tanggal,
				'IDDEPO' => $depo,
				'KETERANGAN' => $keterangan,
				'STATUS' => 'draft',
				'CREATED_BY' => session()->get('idp') ?? 1,
				'CREATED_AT' => date('Y-m-d H:i:s')
			];
			if (!$db->table('f_repacking')->insert($repackingData)) {
				throw new \Exception('Gagal menyimpan header repacking.');
			}
			$repackingId = $db->insertID();

			// Buat detail repacking
			// Detail asal
			$insertAsal = $db->table('f_repacking_detail')->insert([
				'ID_REPACK' => $repackingId,
				'JENIS' => 'ASAL',
				'ID_BARANG' => $idObatAsal,
				'KODE_BATCH_DETAIL' => $idBatchAsal,
				'BATCH_NO' => $detailAsal['BATCH_FAKTUR'],
				'TGL_EXPIRED' => $detailAsal['TGL_EXPIRED'],
				'QTY' => $qtyAsal,
				'HPP' => $hppAsal,
				'HNA' => (float)($detailAsal['HNA'] ?? 0),
				'HNA_BESAR' => (float)($detailAsal['HNA_BESAR'] ?? 0),
				'HARGA_JUAL' => $detailAsal['HARGA_JUAL'],
				'HARGA_JUAL_BPJS' => $detailAsal['HARGA_JUAL_BPJS'] ?? $detailAsal['HPP'],
				'MARGIN' => $detailAsal['MARGIN'] ?? 0,
				'MARGIN_BPJS' => $detailAsal['MARGIN_BPJS'] ?? 0,
				'PPN' => $detailAsal['PPN'] ?? 0
			]);
			if (!$insertAsal) throw new \Exception('Gagal menyimpan detail barang asal.');

			// Detail hasil
			$insertHasil = $db->table('f_repacking_detail')->insert([
				'ID_REPACK' => $repackingId,
				'JENIS' => 'HASIL',
				'ID_BARANG' => $idObatHasil,
				'KODE_BATCH_DETAIL' => null,
				'BATCH_NO' => $batchHasilNo,
				'TGL_EXPIRED' => $tglExpiredHasil,
				'QTY' => $qtyHasil,
				'HPP' => $hppHasil,
				'HNA' => $hnaHasil,
				'HNA_BESAR' => $hnaBesarHasil,
				'HARGA_JUAL' => $hargaJualHasil,
				'HARGA_JUAL_BPJS' => $hargaJualBpjsHasil,
				'MARGIN' => $marginHasil,
				'MARGIN_BPJS' => $marginBpjsHasil,
				'PPN' => $ppnRate
			]);
			if (!$insertHasil) throw new \Exception('Gagal menyimpan detail barang hasil.');

			if ($db->transStatus() === false) {
				throw new \Exception('Transaksi database repacking gagal disimpan.');
			}

			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Transaksi repacking berhasil disimpan sebagai DRAFT dengan nomor: ' . $noRepack
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'saveRepacking()'
			];
		}
	}

	public function postRepacking($repackingId)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();

		try {
			// Ambil header repacking
			$repack = $db->query(
				'SELECT * FROM f_repacking WHERE ID = ? FOR UPDATE',
				[$repackingId]
			)->getRowArray();
			if (!$repack) throw new \Exception('Data repacking tidak ditemukan.');
			if ($repack['STATUS'] !== 'draft') throw new \Exception('Transaksi repacking sudah diposting sebelumnya.');

			$depo = $repack['IDDEPO'];
			$noRepack = $repack['NO_REPACK'];

			// Ambil detail repacking
			$detailAsal = $db->table('f_repacking_detail')->where('ID_REPACK', $repackingId)->where('JENIS', 'ASAL')->get()->getRowArray();
			if (!$detailAsal) throw new \Exception('Detail barang asal tidak ditemukan.');

			$detailHasil = $db->table('f_repacking_detail')->where('ID_REPACK', $repackingId)->where('JENIS', 'HASIL')->get()->getRowArray();
			if (!$detailHasil) throw new \Exception('Detail barang hasil tidak ditemukan.');

			// Kurangi stok asal
			$idBatchAsal = $detailAsal['KODE_BATCH_DETAIL'];
			$qtyAsal = (float)$detailAsal['QTY'];
			$tglExpiredAsal = $detailAsal['TGL_EXPIRED'];
			$batchAsal = $db->query(
				'SELECT * FROM f_obat_detail WHERE ID = ? AND IDDEPO = ? FOR UPDATE',
				[$idBatchAsal, $depo]
			)->getRowArray();
			if (!$batchAsal) throw new \Exception('Batch barang asal tidak ditemukan di depo repacking.');
			if ((string)$batchAsal['IDOBAT'] !== (string)$detailAsal['ID_BARANG']) {
				throw new \Exception('Barang asal tidak sesuai dengan batch repacking.');
			}
			$tglBeliAsal = $batchAsal['TGL_BELI'];

			$updateAsal = $this->updateStokPenjualan($db, [$idBatchAsal], [$qtyAsal], [$tglExpiredAsal], ['17'], $depo, 0, $depo, $noRepack);
			if ($updateAsal['status'] === false) throw new \Exception($updateAsal['message']);

			// Tambah stok hasil
			$idObatHasil = $detailHasil['ID_BARANG'];
			$qtyHasil = (float)$detailHasil['QTY'];
			$batchHasilNo = $detailHasil['BATCH_NO'];
			$tglExpiredHasil = $detailHasil['TGL_EXPIRED'];
			$hppHasil = (float)$detailHasil['HPP'];
			$marginHasil = (float)$detailHasil['MARGIN'];
			$marginBpjsHasil = (float)($detailHasil['MARGIN_BPJS'] ?? 20);
			$ppnRate = (float)$detailHasil['PPN'];
			$hargaJualHasil = (float)$detailHasil['HARGA_JUAL'];
			$hargaJualBpjsHasil = (float)($detailHasil['HARGA_JUAL_BPJS'] ?? $hppHasil);

			$obatHasil = $db->table('f_obat')->where('ID', $idObatHasil)->get()->getRowArray();
			if (!$obatHasil) throw new \Exception('Master barang hasil tidak ditemukan.');

			// Gunakan snapshot harga
			$hnaBesarHasil = (float)($detailHasil['HNA_BESAR'] ?? 0);
			if ($hnaBesarHasil <= 0) {
				throw new \Exception('Snapshot HNA besar barang hasil tidak valid.');
			}
			$hnaKecilHasil = (float)($detailHasil['HNA'] ?? 0);
			if ($hnaKecilHasil <= 0) {
				throw new \Exception('Snapshot HNA kecil barang hasil tidak valid.');
			}

			// Cari batch hasil
			$batchHasil = $db->table('f_obat_detail')
				->where('IDOBAT', $idObatHasil)
				->where('IDDEPO', $depo)
				->where('BATCH_FAKTUR', $batchHasilNo)
				->where('REPACK_FROM_DETAIL_ID', $idBatchAsal)
				->where('HNA', $hnaKecilHasil)
				->where('HNA_BESAR', $hnaBesarHasil)
				->where('MARGIN', $marginHasil)
				->where('MARGIN_BPJS', $marginBpjsHasil)
				->where('HPP', $hppHasil)
				->where('HARGA_JUAL', $hargaJualHasil)
				->where('HARGA_JUAL_BPJS', $hargaJualBpjsHasil)
				->get()->getRowArray();

			if ($batchHasil) {
				// Perbarui metadata batch
				$updateBatchHasil = $db->table('f_obat_detail')->where('ID', $batchHasil['ID'])->update([
					'TGL_BELI' => $tglBeliAsal,
					'TGL_EXPIRED' => $tglExpiredHasil,
					'PPN' => $ppnRate,
					'REPACK_FROM_DETAIL_ID' => $idBatchAsal,
					'MOD_DATE' => date('Y-m-d H:i:s'),
					'MOD_BY' => session()->get('idp') ?? 1
				]);
				if (!$updateBatchHasil) {
					throw new \Exception('Gagal memperbarui batch barang hasil repacking.');
				}
				$idBatchHasil = $batchHasil['ID'];
			} else {
				// Buat batch hasil
				$insertDetailHasil = [
					'IDOBAT' => $idObatHasil,
					'REPACK_FROM_DETAIL_ID' => $idBatchAsal,
					'IDDEPO' => $depo,
					'BATCH_FAKTUR' => $batchHasilNo,
					'TGL_BELI' => $tglBeliAsal,
					'TGL_EXPIRED' => $tglExpiredHasil,
					'STOK' => 0,
					'HPP' => $hppHasil,
					'HNA' => $hnaKecilHasil,
					'HNA_BESAR' => $hnaBesarHasil,
					'PPN' => $ppnRate,
					'DISKON' => 0,
					'MARGIN' => $marginHasil,
					'MARGIN_BPJS' => $marginBpjsHasil,
					'HARGA_JUAL' => $hargaJualHasil,
					'HARGA_JUAL_BPJS' => $hargaJualBpjsHasil,
					'STATUSID' => 1,
					'CREATED_DATE' => date('Y-m-d H:i:s'),
					'CREATED_BY' => session()->get('idp') ?? 1
				];
				$insertBatchHasil = $db->table('f_obat_detail')->insert($insertDetailHasil);
				if (!$insertBatchHasil) {
					throw new \Exception('Gagal membuat batch barang hasil repacking.');
				}
				$idBatchHasil = $db->insertID();
				if ((int)$idBatchHasil <= 0) {
					throw new \Exception('ID batch barang hasil repacking tidak valid.');
				}
			}

			// Tautkan batch hasil
			$updateDetailHasil = $db->table('f_repacking_detail')->where('ID', $detailHasil['ID'])->update([
				'KODE_BATCH_DETAIL' => $idBatchHasil
			]);
			if (!$updateDetailHasil) {
				throw new \Exception('Gagal menghubungkan detail repacking dengan batch hasil.');
			}

			// Tambah stok hasil
			// Batch hasil repacking menjadi sumber harga master terbaru.
			$updateHasil = $this->updateTambahStokPenjualan($db, [$idBatchHasil], [$qtyHasil], [$tglExpiredHasil], ['17'], 0, $depo, $depo, $noRepack, [], true);
			if ($updateHasil['status'] === false) throw new \Exception($updateHasil['message']);

			// Simpan snapshot stok
			$stokHasilSetelahPosting = $db->query(
				'SELECT STOK FROM f_obat_detail WHERE ID = ? AND IDDEPO = ? FOR UPDATE',
				[$idBatchHasil, $depo]
			)->getRowArray();
			if (!$stokHasilSetelahPosting) throw new \Exception('Stok batch hasil setelah posting tidak ditemukan.');
			$simpanSnapshotStok = $db->table('f_repacking_detail')->where('ID', $detailHasil['ID'])->update([
				'STOK_HASIL_SETELAH_POSTING' => (float)$stokHasilSetelahPosting['STOK']
			]);
			if (!$simpanSnapshotStok) throw new \Exception('Gagal menyimpan snapshot stok hasil repacking.');

			// Tandai sudah diposting
			$updateHeader = $db->table('f_repacking')->where('ID', $repackingId)->update([
				'STATUS' => 'posted',
				'POSTED_BY' => session()->get('idp') ?? 1,
				'POSTED_AT' => date('Y-m-d H:i:s'),
				'UPDATED_BY' => session()->get('idp') ?? 1,
				'UPDATED_AT' => date('Y-m-d H:i:s')
			]);
			if (!$updateHeader || $db->transStatus() === false) {
				throw new \Exception('Gagal mengubah status repacking menjadi posted.');
			}

			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Transaksi repacking berhasil diposting. Stok barang telah disesuaikan.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}

	public function cancelRepacking($repackingId)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$db->transBegin();

		try {
			// Ambil header repacking
			$repack = $db->query(
				'SELECT * FROM f_repacking WHERE ID = ? FOR UPDATE',
				[$repackingId]
			)->getRowArray();
			if (!$repack) throw new \Exception('Data repacking tidak ditemukan.');
			if ($repack['STATUS'] !== 'posted') throw new \Exception('Hanya transaksi repacking yang sudah diposting yang dapat dibatalkan.');

			$depo = $repack['IDDEPO'];
			$noRepack = $repack['NO_REPACK'];

			// Ambil detail repacking
			$detailAsal = $db->table('f_repacking_detail')->where('ID_REPACK', $repackingId)->where('JENIS', 'ASAL')->get()->getRowArray();
			if (!$detailAsal) throw new \Exception('Detail barang asal tidak ditemukan.');

			$detailHasil = $db->table('f_repacking_detail')->where('ID_REPACK', $repackingId)->where('JENIS', 'HASIL')->get()->getRowArray();
			if (!$detailHasil) throw new \Exception('Detail barang hasil tidak ditemukan.');

			// Validasi stok hasil
			$idBatchHasil = $detailHasil['KODE_BATCH_DETAIL'];
			$qtyHasil = (float)$detailHasil['QTY'];

			$batchHasil = $db->query(
				'SELECT * FROM f_obat_detail WHERE ID = ? AND IDDEPO = ? FOR UPDATE',
				[$idBatchHasil, $depo]
			)->getRowArray();
			if (!$batchHasil) throw new \Exception('Batch hasil tidak ditemukan.');
			$stokHasilSaatPosting = $detailHasil['STOK_HASIL_SETELAH_POSTING'] ?? null;
			if ($stokHasilSaatPosting === null) {
				// Validasi dokumen lama
				$stokHasilSaatPosting = $qtyHasil;
			}
			if (abs((float)$batchHasil['STOK'] - (float)$stokHasilSaatPosting) > 0.0005) {
				throw new \Exception("Tidak dapat membatalkan repacking. Stok batch hasil sudah berubah setelah posting (Saat posting: {$stokHasilSaatPosting}, Saat ini: {$batchHasil['STOK']}).");
			}

			// Kurangi stok hasil
			$updateHasil = $this->updateStokPenjualan($db, [$idBatchHasil], [$qtyHasil], [$batchHasil['TGL_EXPIRED']], ['18'], $depo, 0, $depo, $noRepack . '-CXL');
			if ($updateHasil['status'] === false) throw new \Exception($updateHasil['message']);

			// Kembalikan stok asal
			$idBatchAsal = $detailAsal['KODE_BATCH_DETAIL'];
			$qtyAsal = (float)$detailAsal['QTY'];

			$batchAsal = $db->table('f_obat_detail')->where('ID', $idBatchAsal)->where('IDDEPO', $depo)->get()->getRowArray();
			if (!$batchAsal) throw new \Exception('Batch asal tidak ditemukan.');

			$updateAsal = $this->updateTambahStokPenjualan($db, [$idBatchAsal], [$qtyAsal], [$batchAsal['TGL_EXPIRED']], ['18'], 0, $depo, $depo, $noRepack . '-CXL');
			if ($updateAsal['status'] === false) throw new \Exception($updateAsal['message']);

			// Kembalikan ke draft
			$updateHeader = $db->table('f_repacking')->where('ID', $repackingId)->update([
				'STATUS' => 'draft',
				'VOIDED_BY' => session()->get('idp') ?? 1,
				'VOIDED_AT' => date('Y-m-d H:i:s'),
				'POSTED_BY' => null,
				'POSTED_AT' => null,
				'UPDATED_BY' => session()->get('idp') ?? 1,
				'UPDATED_AT' => date('Y-m-d H:i:s')
			]);
			$clearSnapshotStok = $db->table('f_repacking_detail')->where('ID', $detailHasil['ID'])->update([
				'STOK_HASIL_SETELAH_POSTING' => null
			]);
			if (!$updateHeader || !$clearSnapshotStok || $db->transStatus() === false) {
				throw new \Exception('Gagal mengembalikan status repacking menjadi draft.');
			}

			$db->transCommit();
			return [
				'status' => true,
				'message' => 'Posting repacking berhasil dibatalkan. Stok telah dikembalikan dan dokumen menjadi draft agar dapat diedit.'
			];
		} catch (\Exception $e) {
			$db->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}


	public function getDetailRepacking($id)
	{
		$db = \Config\Database::connect('dbfarmasi');
		$repack = $db->table('f_repacking r')
			->select('r.*, d.NAMA as NAMADEPO')
			->join('f_depo d', 'd.ID = r.IDDEPO')
			->where('r.ID', $id)
			->get()->getRowArray();

		if ($repack) {
			$details = $db->table('f_repacking_detail rd')
				->select('rd.*, o.BARANG_PROD, o.KODE_OBAT, o.ISI_SATUAN, sk.SATUAN AS SATUAN_KECIL, sb.SATUAN AS SATUAN_BESAR, bd.STOK AS STOK_BATCH, bd.HPP AS HPP_BATCH, bd.HNA AS HNA_BATCH')
				->join('f_obat o', 'o.ID = rd.ID_BARANG')
				->join('f_satuan_obat sk', 'sk.ID = o.SATUAN', 'left')
				->join('f_satuan_obat sb', 'sb.ID = o.SATUAN_BESAR', 'left')
				->join('f_obat_detail bd', 'bd.ID = rd.KODE_BATCH_DETAIL', 'left')
				->where('rd.ID_REPACK', $id)
				->orderBy("FIELD(rd.JENIS, 'ASAL', 'HASIL')", '', false)
				->get()->getResultArray();
			$repack['details'] = $details;
		}

		return $repack;
	}
	//e: repacking

	// s: cbg
	public function cbg_tarif_obat($no_rawat)
	{
		$q = $this->dbfarmasi->query("SELECT SUM(TOTAL) as total
		FROM t_billing_obat
		WHERE NORAWAT = ?", $no_rawat);
		return $q->getRow();
	}
	// e: cbg
}
