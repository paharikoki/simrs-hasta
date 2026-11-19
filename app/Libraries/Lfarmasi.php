<?php
/* Library for web app by irfani@gmail.com */

namespace App\Libraries;

use App\Models\Mfarmasi;

class Lfarmasi
{
	protected $db, $dbfarmasi, $mfarmasi;

	public function __construct()
	{
		$this->db = db_connect();
		$this->dbfarmasi = db_connect('dbfarmasi');
		$this->mfarmasi = new Mfarmasi();
	}

	public function updateHargaWhenUpdateCaraBayar($norawat)
	{
		$this->dbfarmasi->transBegin();
		try {
			$norawat = trim((string) $norawat);
			if ($norawat === '') throw new \InvalidArgumentException('Nomor rawat wajib diisi.');

			// Tentukan cara bayar
			$billingKasir = $this->db->table('t_billing')
				->select('CARABAYAR')->where('NORAWAT', $norawat)
				->orderBy('ID', 'DESC')->get(1)->getRowArray();
			$caraBayar = $billingKasir['CARABAYAR'] ?? null;
			if ($caraBayar === null || $caraBayar === '') {
				$admission = $this->db->table('t_admission')
					->select('KDCARABAYAR')->where('NORAWAT', $norawat)
					->orderBy('ID_ADMISSION', 'DESC')->get(1)->getRowArray();
				$caraBayar = $admission['KDCARABAYAR'] ?? null;
			}
			if ($caraBayar === null || $caraBayar === '') {
				$pendaftaran = $this->db->table('t_pendaftaran')
					->select('IDCARABAYAR')->where('NORAWAT', $norawat)
					->orderBy('IDXDAFTAR', 'DESC')->get(1)->getRowArray();
				$caraBayar = $pendaftaran['IDCARABAYAR'] ?? null;
			}
			if ($caraBayar === null || $caraBayar === '') throw new \RuntimeException('Cara bayar untuk nomor rawat ' . $norawat . ' tidak ditemukan.');

			$masterCaraBayar = $this->db->table('m_carabayar')
				->select('ID, NAMA, JKN')->where('ID', $caraBayar)->get()->getRowArray();
			if (!$masterCaraBayar) throw new \RuntimeException('Master cara bayar ID ' . $caraBayar . ' tidak ditemukan.');
			$isJkn = (string) $masterCaraBayar['JKN'] === '1';
			$kolomHarga = $isJkn ? 'HARGA_JUAL_BPJS' : 'HARGA_JUAL';
			$billings = $this->dbfarmasi->query('SELECT * FROM t_billing_obat WHERE NORAWAT = ? FOR UPDATE', [$norawat])->getResultArray();
			if (empty($billings)) throw new \RuntimeException('Billing obat untuk nomor rawat ' . $norawat . ' tidak ditemukan.');

			$hargaObat = static function (array $obat, string $kolom): float {
				return (float) ($obat[$kolom] ?? 0);
			};
			$hargaSetelahDiskon = static function (float $harga, $diskon): float {
				$persen = max(0, min(100, (float) $diskon));
				return $harga - ($harga * $persen / 100);
			};
			$updateHargaBatch = static function ($dbConn, string $kodeBatch, string $kolom): string {
				$ids = array_values(array_filter(explode('#', $kodeBatch), static fn($id) => trim($id) !== ''));
				$hasil = [];
				foreach ($ids as $id) {
					$batch = $dbConn->table('f_obat_detail')->select($kolom)->where('ID', trim($id))->get()->getRowArray();
					if (!$batch) throw new \RuntimeException('Batch obat ID ' . trim($id) . ' tidak ditemukan.');
					$hasil[] = (float) ($batch[$kolom] ?? 0);
				}
				return implode('#', $hasil);
			};
			$hitungUlangSnapshot = static function (array $snapshot, float $harga, string $hargaBatch) use ($hargaSetelahDiskon): array {
				$hargaNet = $hargaSetelahDiskon($harga, $snapshot['DISKON'] ?? 0);
				$subtotal = (float) ($snapshot['JUMLAH'] ?? 0) * $harga;
				$snapshot['HARGA'] = $harga;
				$snapshot['SUBTOTAL'] = $subtotal;
				$snapshot['TOTAL_DISKON'] = $subtotal - ((float) ($snapshot['JUMLAH'] ?? 0) * $hargaNet);
				$snapshot['TOTAL_AWAL'] = (float) ($snapshot['JUMLAH_AWAL'] ?? $snapshot['JUMLAH'] ?? 0) * $hargaNet;
				$snapshot['TOTAL'] = (float) ($snapshot['JUMLAH'] ?? 0) * $hargaNet;
				$snapshot['TOTAL_INACBG'] = (float) ($snapshot['JUMLAH_INACBG'] ?? 0) * $hargaNet;
				$snapshot['TOTAL_APOL'] = (float) ($snapshot['JUMLAH_APOL'] ?? 0) * $hargaNet;
				$snapshot['TOTAL_BMHP'] = (float) ($snapshot['JUMLAH_BMHP'] ?? 0) * $hargaNet;
				$snapshot['TOTAL_ALKES'] = (float) ($snapshot['JUMLAH_ALKES'] ?? 0) * $hargaNet;
				$snapshot['TOTAL_HUTANG'] = (float) ($snapshot['JUMLAH_HUTANG'] ?? 0) * $hargaNet;
				$snapshot['TOTAL_RETUR'] = (float) ($snapshot['JUMLAH_RETUR'] ?? 0) * $hargaNet;
				$snapshot['HARGA_BATCH'] = $hargaBatch;
				return $snapshot;
			};

			$jumlahDetail = 0;
			foreach ($billings as $billing) {
				$details = $this->dbfarmasi->query('SELECT * FROM t_billing_obat_detail WHERE ID_BILLING_OBAT = ? FOR UPDATE', [$billing['ID']])->getResultArray();
				foreach ($details as $detail) {
					$obat = $this->dbfarmasi->table('f_obat')->select('HARGA_JUAL_BPJS, HARGA_JUAL')->where('ID', $detail['KODE_OBAT'])->get()->getRowArray();
					if (!$obat) throw new \RuntimeException('Master obat ' . ($detail['NAMA_OBAT'] ?? $detail['KODE_OBAT']) . ' tidak ditemukan.');
					$harga = $hargaObat($obat, $kolomHarga);
					$hargaNet = $hargaSetelahDiskon($harga, $detail['DISKON'] ?? 0);
					$subtotal = (float) $detail['JUMLAH'] * $harga;
					$dataDetail = [
						'HARGA'        => $harga,
						'SUBTOTAL'     => $subtotal,
						'TOTAL_DISKON' => $subtotal - ((float) $detail['JUMLAH'] * $hargaNet),
						'TOTAL_AWAL'   => (float) ($detail['JUMLAH_AWAL'] ?? $detail['JUMLAH']) * $hargaNet,
						'TOTAL'        => (float) $detail['JUMLAH'] * $hargaNet,
						'TOTAL_INACBG' => (float) $detail['JUMLAH_INACBG'] * $hargaNet,
						'TOTAL_APOL'   => (float) $detail['JUMLAH_APOL'] * $hargaNet,
						'TOTAL_BMHP'   => (float) $detail['JUMLAH_BMHP'] * $hargaNet,
						'TOTAL_ALKES'  => (float) $detail['JUMLAH_ALKES'] * $hargaNet,
						'TOTAL_HUTANG' => (float) $detail['JUMLAH_HUTANG'] * $hargaNet,
						'TOTAL_RETUR'  => (float) ($detail['JUMLAH_RETUR'] ?? 0) * $hargaNet,
						'HARGA_BATCH'  => $updateHargaBatch($this->dbfarmasi, (string) ($detail['KODE_BATCH'] ?? ''), $kolomHarga),
						'UPDATED_AT'   => date('Y-m-d H:i:s'),
					];
					if (!$this->dbfarmasi->table('t_billing_obat_detail')->where('ID', $detail['ID'])->update($dataDetail)) {
						throw new \RuntimeException('Gagal memperbarui harga obat ' . ($detail['NAMA_OBAT'] ?? $detail['KODE_OBAT']) . '.');
					}
					$jumlahDetail++;
				}

				// Sesuaikan harga retur
				$returDetails = $this->dbfarmasi->table('t_retur_obat_detail rod')
					->select('rod.*, ro.STATUS')->join('t_retur_obat ro', 'ro.ID = rod.IDRETUR')
					->where('ro.ID_BILLING_OBAT', $billing['ID'])->whereIn('ro.STATUS', ['proses', 'final'])
					->get()->getResultArray();
				foreach ($returDetails as $returDetail) {
					$obat = $this->dbfarmasi->table('f_obat')->select('HARGA_JUAL_BPJS, HARGA_JUAL')->where('ID', $returDetail['KODE_OBAT'])->get()->getRowArray();
					if (!$obat) throw new \RuntimeException('Master obat retur ' . ($returDetail['NAMA_OBAT'] ?? '') . ' tidak ditemukan.');
					$harga = $hargaObat($obat, $kolomHarga);
					$hargaBatchRetur = $updateHargaBatch($this->dbfarmasi, (string) ($returDetail['KODE_BATCH'] ?? ''), $kolomHarga);
					$qty = $returDetail['STATUS'] === 'final'
						? (float) ($returDetail['JUMLAHRETUR_VERIF'] ?? 0)
						: (float) ($returDetail['JUMLAHRETUR_MINTA'] ?? 0);
					$dataRetur = [
						'HARGA' => $harga,
						'TOTAL' => $qty * $harga,
						'HARGA_BATCH' => $hargaBatchRetur,
						'UPDATED_DATE' => date('Y-m-d H:i:s'),
					];
					foreach (['BILLING_SEBELUM_RETUR', 'BILLING_SETELAH_RETUR'] as $snapshotField) {
						$snapshot = json_decode((string) ($returDetail[$snapshotField] ?? ''), true);
						if (is_array($snapshot)) {
							$hargaBatchSnapshot = $updateHargaBatch($this->dbfarmasi, (string) ($snapshot['KODE_BATCH'] ?? ''), $kolomHarga);
							$dataRetur[$snapshotField] = json_encode($hitungUlangSnapshot($snapshot, $harga, $hargaBatchSnapshot));
						}
					}
					if (!$this->dbfarmasi->table('t_retur_obat_detail')->where('ID', $returDetail['ID'])->update($dataRetur)) {
						throw new \RuntimeException('Gagal memperbarui detail retur obat.');
					}
				}
				$returHeaders = $this->dbfarmasi->table('t_retur_obat')->where('ID_BILLING_OBAT', $billing['ID'])
					->whereIn('STATUS', ['proses', 'final'])->get()->getResultArray();
				foreach ($returHeaders as $returHeader) {
					$totalRetur = $this->dbfarmasi->table('t_retur_obat_detail')->selectSum('TOTAL', 'TOTAL')->where('IDRETUR', $returHeader['ID'])->get()->getRowArray();
					if (!$this->dbfarmasi->table('t_retur_obat')->where('ID', $returHeader['ID'])->update(['TOTAL' => $totalRetur['TOTAL'] ?? 0])) {
						throw new \RuntimeException('Gagal memperbarui total retur obat.');
					}
				}

				$hutangDetails = $this->dbfarmasi->table('t_hutang_obat_detail hod')->select('hod.*')
					->join('t_hutang_obat ho', 'ho.ID = hod.IDHUTANG')->where('ho.IDBILL', $billing['ID'])->get()->getResultArray();
				foreach ($hutangDetails as $hutangDetail) {
					$obat = $this->dbfarmasi->table('f_obat')->select('HARGA_JUAL_BPJS, HARGA_JUAL')->where('ID', $hutangDetail['KODE_OBAT'])->get()->getRowArray();
					if (!$obat) throw new \RuntimeException('Master obat hutang ' . ($hutangDetail['NAMA_OBAT'] ?? '') . ' tidak ditemukan.');
					$harga = $hargaObat($obat, $kolomHarga);
					if (!$this->dbfarmasi->table('t_hutang_obat_detail')->where('ID', $hutangDetail['ID'])->update([
						'HARGA' => $harga,
						'TOTAL' => (float) ($hutangDetail['JUMLAH_VERIF'] ?? 0) * $harga,
						'HARGA_BATCH' => $updateHargaBatch($this->dbfarmasi, (string) ($hutangDetail['KODE_BATCH'] ?? ''), $kolomHarga),
					])) throw new \RuntimeException('Gagal memperbarui detail hutang obat.');
				}
				$hutangHeaders = $this->dbfarmasi->table('t_hutang_obat')->where('IDBILL', $billing['ID'])->get()->getResultArray();
				foreach ($hutangHeaders as $hutangHeader) {
					$totalHutang = $this->dbfarmasi->table('t_hutang_obat_detail')->selectSum('TOTAL', 'TOTAL')->where('IDHUTANG', $hutangHeader['ID'])->get()->getRowArray();
					if (!$this->dbfarmasi->table('t_hutang_obat')->where('ID', $hutangHeader['ID'])->update(['TOTAL' => $totalHutang['TOTAL'] ?? 0])) {
						throw new \RuntimeException('Gagal memperbarui total hutang obat.');
					}
				}

				$total = $this->dbfarmasi->table('t_billing_obat_detail')
					->select('COALESCE(SUM(TOTAL),0) TOTAL, COALESCE(SUM(TOTAL_AWAL),0) TOTAL_AWAL, COALESCE(SUM(TOTAL_INACBG),0) TOTAL_INACBG, COALESCE(SUM(TOTAL_APOL),0) TOTAL_APOL, COALESCE(SUM(TOTAL_BMHP),0) TOTAL_BMHP, COALESCE(SUM(TOTAL_ALKES),0) TOTAL_ALKES, COALESCE(SUM(TOTAL_HUTANG),0) TOTAL_HUTANG, COALESCE(SUM(TOTAL_RETUR),0) TOTAL_RETUR', false)
					->where('ID_BILLING_OBAT', $billing['ID'])->get()->getRowArray();
				if (!$this->dbfarmasi->table('t_billing_obat')->where('ID', $billing['ID'])->update($total)) {
					throw new \RuntimeException('Gagal memperbarui total billing obat.');
				}

				// Susun ulang snapshot
				$headerSnapshot = array_merge($billing, $total);
				$returFinal = $this->dbfarmasi->table('t_retur_obat')->where([
					'ID_BILLING_OBAT' => $billing['ID'],
					'STATUS' => 'final'
				])->orderBy('ID', 'DESC')->get()->getResultArray();
				$fieldsTotal = ['TOTAL', 'TOTAL_RETUR', 'TOTAL_INACBG', 'TOTAL_APOL', 'TOTAL_BMHP', 'TOTAL_ALKES', 'TOTAL_HUTANG'];
				foreach ($returFinal as $returFinalRow) {
					$headerSetelah = $headerSnapshot;
					$headerSebelum = $headerSetelah;
					$snapshotLengkap = true;
					$snapshotDetails = $this->dbfarmasi->table('t_retur_obat_detail')->where('IDRETUR', $returFinalRow['ID'])->get()->getResultArray();
					foreach ($snapshotDetails as $snapshotDetail) {
						$sebelum = json_decode((string) ($snapshotDetail['BILLING_SEBELUM_RETUR'] ?? ''), true);
						$setelah = json_decode((string) ($snapshotDetail['BILLING_SETELAH_RETUR'] ?? ''), true);
						if (!is_array($sebelum) || !is_array($setelah)) {
							$snapshotLengkap = false;
							break;
						}
						foreach ($fieldsTotal as $field) {
							$headerSebelum[$field] = (float) ($headerSebelum[$field] ?? 0)
								+ (float) ($sebelum[$field] ?? 0) - (float) ($setelah[$field] ?? 0);
						}
					}
					// Lewati retur lama
					if (!$snapshotLengkap) break;
					if (!$this->dbfarmasi->table('t_retur_obat')->where('ID', $returFinalRow['ID'])->update([
						'BILLING_HEADER_SEBELUM_RETUR' => json_encode($headerSebelum),
						'BILLING_HEADER_SETELAH_RETUR' => json_encode($headerSetelah),
					])) throw new \RuntimeException('Gagal memperbarui snapshot header retur.');
					$headerSnapshot = $headerSebelum;
				}
			}

			if ($this->dbfarmasi->transStatus() === false) throw new \RuntimeException('Transaksi pembaruan harga gagal.');
			$this->dbfarmasi->transCommit();
			return [
				'status' => true,
				'message' => 'Harga obat dan seluruh total berhasil diperbarui.',
				'norawat' => $norawat,
				'cara_bayar' => (string) $caraBayar,
				'nama_cara_bayar' => (string) $masterCaraBayar['NAMA'],
				'jkn' => (string) $masterCaraBayar['JKN'],
				'jenis_harga' => $isJkn ? 'JKN/HARGA_JUAL_BPJS' : 'NON-JKN/HARGA_JUAL',
				'billing_updated' => count($billings),
				'detail_updated' => $jumlahDetail,
			];
		} catch (\Throwable $e) {
			$this->dbfarmasi->transRollback();
			return [
				'status' => false,
				'message' => $e->getMessage(),
				'method' => 'updateHargaWhenUpdateCaraBayar()',
			];
		}
	}

	public function dep_treeview($addwhere, $coldb = '')
	{
		$config['ul_class'] = 'treeview';
		$config['table'] = 'departments';
		$tree = new Tree($config);

		$output = '';
		$options = '';
		$output .= '<select name="selparent" id="selparent" class="required select2 form-control form-control-sm" style="width:100%;"  
		title="[Pilih Departemen]">';
		$output .= '<option value="">[Pilih Departemen]</option>';
		$output .= '<option value="0">-- Root -- </option>';
		$get_options = $tree->dep_getTree($addwhere, 0, 0);
		if (count((array)$get_options) > 0) {
			foreach ($get_options as $key => $value) {
				$sel = ($key == $coldb) ? ' selected' : '';
				$options .= "<option value=\"$key\"" . $sel . ">$value</option>\n";
			}
		}
		$output .= $options;
		$output .= '</select>';
		return $output;
	}

	//s: farmasi
	public function get_jenis_barang($id = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="seljenis_barang" name="seljenis_barang"
		class="' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Jenis Barang]">
		<option value="">[Pilih Jenis Barang]</option>';
		$qkel = jenis_barang();
		foreach ($qkel as $rkel) :
			$sel = ($rkel == $id) ? ' selected' : '';
			$output .=  '<option value="' . $rkel . '"' . $sel . '>' . $rkel . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_depo_farmasi($id = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="seldepo" name="seldepo"
		class="' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Depo/Outlet]">
		<option value="">[Pilih Depo/Outlet]</option>';
		$qkel = jenis_depo();
		foreach ($qkel as $rkel) :
			$sel = ($rkel == $id) ? ' selected' : '';
			$output .=  '<option value="' . $rkel . '"' . $sel . '>' . $rkel . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function list_depo_farmasi($id = '', $isrequired = 1, $property = '')
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="seldepo" name="seldepo"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Depo/Outlet]" ' . $property . '>
		<option value="">[Pilih Depo/Outlet]</option>';
		$qkel = $this->mfarmasi->qdepo_where('AND JENIS IN("1", "2")');
		foreach ($qkel->getResultArray() as $rkel) :
			$sel = ($rkel['ID'] == $id) ? ' selected' : '';
			$output .=  '<option value="' . $rkel['ID'] . '"' . $sel . '>' . $rkel['NAMA'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_depo($id = '', $where = '', $nama = '', $isrequired = 1,)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="' . $nama . '" name="' . $nama . '"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Depo/Outlet]">
		<option value="">[Pilih Depo/Outlet]</option>';
		$qkel = $this->mfarmasi->qdepo_where($where);
		foreach ($qkel->getResultArray() as $index => $rkel) :
			$sel = $id != '' ? (($rkel['ID'] == $id) ? ' selected' : '') : ($index == 0 ? ' selected' : '');
			$output .=  '<option value="' . $rkel['ID'] . '"' . $sel . '>' . $rkel['NAMA'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_satuanobat($id = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="selsatuan" name="selsatuan"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Satuan Kecil]">';
		$q = $this->mfarmasi->qsatuan_obat(0);
		$output .= '<option value="">[Pilih Satuan Kecil]</option>';
		foreach ($q->getResultArray() as $row) :
			$sel = ($row['ID'] == $id) ? ' selected' : '';
			$output .=  '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['SATUAN'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_satuabesarnobat($id = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="selsatuanbesar" name="selsatuanbesar"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Satuan Besar Obat]">';
		$q = $this->mfarmasi->qsatuan_obat(0);
		$output .= '<option value="">[Pilih Satuan Besar]</option>';
		foreach ($q->getResultArray() as $row) :
			$sel = ($row['ID'] == $id) ? ' selected' : '';
			$output .=  '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['SATUAN'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_peruntukanobat($peruntukan = [], $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="txtperuntukan" name="txtperuntukan[]" multiple
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Peruntukan]">';

		$q = $this->mfarmasi->qcarabayar(0);
		foreach ($q->getResultArray() as $row) :
			$isSelected = '';
			if (is_array($peruntukan) && in_array($row['ID'], $peruntukan)) {
				$isSelected = ' selected';
			} elseif (!is_array($peruntukan) && $row['ID'] == $peruntukan) {
				$isSelected = ' selected';
			}
			$output .= '<option value="' . $row['ID'] . '"' . $isSelected . '>' . $row['NAMA'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_kategoribarang($id = '', $name = 'selkategoribarang', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="' . $name . '" name="' . $name . '"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Kategori Barang]">';
		$q = $this->mfarmasi->qkategoribarang(0);
		$output .= '<option value="">[Pilih Kategori Barang]</option>';
		foreach ($q->getResultArray() as $row) :
			$sel = ($row['ID'] == $id) ? ' selected' : '';
			$output .=  '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['NAMA'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_golonganobat($id = '', $name = 'selgolonganobat', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="' . $name . '" name="' . $name . '"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Golongan Obat]">';
		$q = $this->mfarmasi->qgolonganobat(0);
		$output .= '<option value="">[Pilih Golongan Obat]</option>';
		foreach ($q->getResultArray() as $row) :
			$sel = ($row['ID'] == $id) ? ' selected' : '';
			$output .=  '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['NAMA_GOLONGAN'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}


	public function get_kelompokterapiobat($id = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="selkelompokterapiobat" name="selkelompokterapiobat"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Kelompok Terapi Obat]">';
		$q = $this->mfarmasi->qkelompok_terapi_obat(0);
		$output .= '<option value="">[Pilih Kelompok Terapi Obat]</option>';
		foreach ($q->getResultArray() as $row) :
			$sel = ($row['ID'] == $id) ? ' selected' : '';
			$output .=  '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['NAMA'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_supplier($id = '', $arr_data = [], $isrequired = 1, $property = '')
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="selsupplier" name="selsupplier"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Supplier]" ' . $property . '>';
		$q = $this->mfarmasi->qsupplier(0, $arr_data);
		$output .= '<option value="">[Pilih Supplier]</option>';
		foreach ($q->getResultArray() as $row) :
			$sel = ($row['ID'] == $id) ? ' selected' : '';
			$data = '';
			if (!empty($arr_data)) {
				$data = 'data-ppn="' . $row['INCLUDEPPN'] . '"';
			}
			$output .=  '<option value="' . $row['ID'] . '" ' . $data . '' . $sel . '>' . $row['NAMA'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}
	public function get_suppliers($id = '', $arr_data = [], $isrequired = 1, $property = '')
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="selsupplier" name="selsupplier[]"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Supplier]" ' . $property . '>';
		$q = $this->mfarmasi->qsupplier(0, $arr_data);
		$output .= '<option value="">[Pilih Supplier]</option>';
		foreach ($q->getResultArray() as $row) :
			$sel = ($row['ID'] == $id) ? ' selected' : '';
			$data = '';
			if (!empty($arr_data)) {
				$data = 'data-ppn="' . $row['INCLUDEPPN'] . '"';
			}
			$output .=  '<option value="' . $row['ID'] . '" ' . $data . '' . $sel . '>' . $row['NAMA'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_jenisobat($jenisObat = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="seljenisobat" name="seljenisobat"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Jenis Obat]">';
		$output .= '<option value="">[Pilih Jenis Obat]</option>';
		foreach (jenis_obat() as $key => $value) :
			$sel = ($key == $jenisObat) ? ' selected' : '';
			$output .=  '<option value="' . $key . '"' . $sel . '>' . $value . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_bentukobat($bentukObat = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="selbentukobat" name="selbentukobat"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Bentuk Obat]">';
		$output .= '<option value="">[Pilih Bentuk Obat]</option>';
		foreach (bentuk_obat() as $key => $value) :
			$sel = ($key == $bentukObat) ? ' selected' : '';
			$output .=  '<option value="' . $key . '"' . $sel . '>' . $value . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_satuanvolume($satuanVolume = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="selsatuanvolume" name="selsatuanvolume"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Satuan Volume]">';
		$output .= '<option value="">[Pilih Satuan Volume]</option>';
		foreach (satuan_volume() as $row) :
			$sel = ($row == $satuanVolume) ? ' selected' : '';
			$output .=  '<option value="' . $row . '"' . $sel . '>' . $row . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_asalbarang($bentukObat = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="selasalbarang" name="selasalbarang"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Bentuk Obat]">';
		$output .= '<option value="">[Pilih Bentuk Obat]</option>';
		foreach (bentuk_obat() as $key => $value) :
			$sel = ($key == $bentukObat) ? ' selected' : '';
			$output .=  '<option value="' . $key . '"' . $sel . '>' . $value . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}
	public function get_formularium($id = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="selgrup" name="selgrup"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Formularium]">';
		$q = $this->mfarmasi->qgroup_obat(0);
		$output .= '<option value="">[Pilih Formularium]</option>';
		foreach ($q->getResultArray() as $row) :
			$sel = ($row['ID'] == $id) ? ' selected' : '';
			$output .=  '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['SATUAN'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_produsen($id = '', $isrequired = 1)
	{
		$output = '';
		$required = ($isrequired == 1) ? 'required' : '';
		$output .= '<select id="selprodusen" name="selprodusen"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="[Pilih Produsen]">';
		$q = $this->mfarmasi->qprodusenobat(0);
		$output .= '<option value="">[Pilih Produsen]</option>';
		foreach ($q->getResultArray() as $row) :
			$sel = ($row['ID'] == $id) ? ' selected' : '';
			$output .=  '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['NAMA_PRODUSEN'] . '</option>';
		endforeach;

		$output .= '</select>';
		return $output;
	}

	public function get_apoteker()
	{
		$row = $this->db->table('employees')->where('PROFESI_ID', 5)->get()->getResultArray();
		$data = [];
		foreach ($row as $key => $value) {
			$data[$value['ID']] = $value['GELAR_DEPAN'] . ' ' . $value['FIRSTNAME'] . ' ' . $value['LASTNAME'] . ' ' . $value['GELAR_BELAKANG'];
		}
		return $data;
	}

	public function get_status_mutasi($where = [])
	{
		$model = $this->mfarmasi->status_mutasi($where);
		$data = [];
		foreach ($model as $row) :
			$data[$row['ID']] = $row['NAMA'];
		endforeach;
		return $data;
	}

	function peruntukan_obat()
	{
		$_arr = array("1" => "Umum", "2" => "BPJS", "3" => "IGD", "4" => "Asuransi", "5" => "Kronis Non-Tablet");
		return $_arr;
	}

	function jenis_supplier()
	{
		$_arr = array("PBF" => "Pedagang Besar Farmasi", "ALK" => "Distributor Alat Kesehatan", "BMH" => "Bahan Medis Habis Pakai", "LAB" => "Reagen Laboratorium");
		return $_arr;
	}

	function jenis_depo()
	{
		$_arr = array("1" => "Gudang", "2" => "Outlet", "3" => "Unit Klinik", "4" => "Unit Ruangan", "5" => "Unit Lainnya");
		return $_arr;
	}

	public function template_resep_type(): array
	{
		return [1 => 'Resep', 2 => 'Tindakan'];
	}

	public function template_resep_detail_type(): array
	{
		return [1 => 'Nonracik', 2 => 'Racik'];
	}
	//e: farmasi

}
