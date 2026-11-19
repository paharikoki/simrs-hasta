<?php
namespace App\Helpers;

use NumberFormatter;

class BpjsHelper {

    protected $db;

    public function __construct() {
        $this->db = db_connect();
	}

    ///////////////////
    // function data //
    ///////////////////

    function asal_rujukan() {
        $_arr = ['Faskes Tingkat 1'=>'1', 'Faskes Tingkat 2'=>'2'];
        return $_arr;
    }
    
    function kriteria() {
        $_arr = ['BPJS'=>'1', 'NIK (e-KTP)'=>'2', 'e-KTP Reader'=>'3'];
        return $_arr;
    }

	function pelayanan() {
		$_arr = [];
		$_arr = ['Rawat Inap'=>'1', 'Rawat Jalan'=>'2'];
        return $_arr;
	}

	function kelas() {
		$_arr = [];
		$_arr = ['VVIP'=>'1', 'VIP'=>'2', 'Kelas 1'=>'3', 'Kelas 2'=>'4', 'Kelas 3'=>'5'];
		return $_arr;
	}

	function hak_kelas() {
		$_arr = [];
		$_arr = ['Kelas 1'=>'1', 'Kelas 2'=>'2', 'Kelas 3'=>'3'];
		return $_arr;
	}

	function cara_bayar() {
		$_arr = [];
		$_arr = ['Pribadi'=>'1', 'Pemberi Kerja'=>'2', 'Asuransi Kesehatan Tambahan'=>'3'];
		return $_arr;
	}

	function lakalantas() {
		$_arr = ['Bukan Kecelakaan Lalu Lintas (BKLL)'=>'0', 'KLL dan Bukan Kecelakaan Kerja (BKK)'=>'1', 'KLL dan KK'=>'2', 'KK'=>'3'];
		return $_arr;
	}

	function kunjungan() {
		$_arr = ['Normal'=>'0', 'Prosedur'=>'1', 'Konsul Dokter'=>'2'];
		return $_arr;
	}

	function procedure() {
		$_arr = ['Prosedur Tidak Berkelanjutan'=>'0', 'Prosedur dan Terapi Berkelanjutan'=>'1'];
		return $_arr;
	}
	
	function penunjang() {
		$_arr = ['Radioterapi'=>'1', 'Kemoterapi'=>'2', 'Rehabilitasi Medik'=>'3', 'Rehabilitasi Psikososial'=>'4', 'Transfusi Darah'=>'5', 'Pelayanan Gigi'=>'6', 'Laboratorium'=>'7', 'USG'=>'8', 'Farmasi'=>'9', 'Lain-Lain'=>'10', 'MRI'=>'11', 'HEMODIALISA'=>'12'];
		return $_arr;
	}
	
	function tipe_rujukan() {
		$_arr = ['Penuh' => '0','Partial' => '1','Balik PRB' => '2'];
		return $_arr;
	}

	function Asesmen() {
		$_arr = ['Poli spesialis tidak tersedia pada hari sebelumnya'=>'1', 'Jam poli telah berakhir pada hari sebelumnya'=>'2', 'Dokter spesialis yang dimaksud tidak praktek pada hari sebelumnya'=>'3', 'Atas instruksi RS'=>'4', 'Tujuan Kontrol'=>'5'];
		return $_arr;
	}

	function bulan_apol()
	{
		return [
			'1' => 'Januari',
			'2' => 'Februari',
			'3' => 'Maret',
			'4' => 'April',
			'5' => 'Mei',
			'6' => 'Juni',
			'7' => 'Juli',
			'8' => 'Agustus',
			'9' => 'September',
			'10' => 'Oktober',
			'11' => 'November',
			'12' => 'Desember',
		];
	}

	function jenis_obat_apol($includeSemua = true)
	{
		$_arr = [
			'1' => 'Obat PRB',
			'2' => 'Obat Kronis Blm Stabil',
			'3' => 'Obat Kemoterapi',
		];
		if ($includeSemua) {
			return ['0' => 'Semua'] + $_arr;
		}
		return $_arr;
	}

	function status_klaim_apol()
	{
		return [
			'0' => 'Belum Diverifikasi',
			'1' => 'Sudah Verifikasi',
		];
	}

	function tanggal_bridge_resep_apol()
	{
		return [
			'TGLPELSJP' => 'Tgl Pelayanan',
			'TGLRSP' => 'Tgl Resep',
		];
	}

	function tanggal_db_resep_apol()
	{
		return [
			'APOL_SENT_AT' => 'Tgl Kirim',
			'CREATED_AT' => 'Tgl Dibuat',
			'APOL_DELETED_AT' => 'Tgl Hapus',
		];
	}

	function status_resep_apol()
	{
		return [
			'success' => 'Success',
			'failed' => 'Failed',
			'deleted' => 'Deleted',
			'delete_failed' => 'Delete Failed',
		];
	}

	function jenis_faskes_apol()
	{
		return [
			'1' => 'Faskes 1',
			'2' => 'Faskes 2 / RS',
		];
	}

	function bulan() {
		$_arr = [];
		$_arr = ['Januari'=>'1', 'Februari'=>'2', 'Maret'=>'3', 'April'=>'4', 'Mei'=>'5', 'Juni'=>'6', 'Juli'=>'7', 'Agustus'=>'8', 'September'=>'9', 'Oktober'=>'10', 'November'=>'11', 'Desember'=>'12'];
		return $_arr;
	}

	function tahun() {
		$_arr = [];
		$tahun_awal = date('Y')-10;
		$tahun_akhir = date('Y');
		for ($i=$tahun_awal; $i <= $tahun_akhir; $i++) { 
			$_arr[$i] = $i;
		}
		return $_arr;
	}

	function jenis_antrean() {
		$_arr = [];
		$_arr = ['Semua'=>'1', 'Onsite'=>'2', 'Online'=>'3', 'Mobile JKN'=>'4'];
		return $_arr;
	}

	function status_antrean() {
		$_arr = [];
		$_arr = ['Belum dilayani', 'Sedang dilayani', 'Selesai dilayani', 'Batal'];
		return $_arr;
	}

	function status_pulang() {
		$_arr = [];
		$_arr = ['Atas Persetujuan Dokter' => 1, 'Dirujuk' => 2, 'Atas Permintaan Sendiri' => 3, 'Meninggal' => 4, 'Lain-lain' => 5];
		return $_arr;
	}

	function status_pulang_flip() {
		$_arr = [];
		$_arr = [1 => 'Atas Persetujuan Dokter', 2 => 'Dirujuk', 3 => 'Atas Permintaan Sendiri', 4 => 'Meninggal', 5 => 'Lain-lain'];
		return $_arr;
	}

	function cara_masuk_cbg() {
		$_arr = [];
		$_arr = [
			'gp' => 'Rujukan FKTP',
			'hosp-trans' => 'Rujukan FKRTL',
			'mp' => 'Rujukan Spesialis',
			'outp' => 'Dari Rawat Jalan',
			'inp' => 'Dari Rawat Inap',
			'emd' => 'Dari Rawat Darurat',
			'born' => 'Lahir di RS',
			'nursing' => 'Rujukan Panti Jompo',
			'psych' => 'Rujukan dari RS Jiwa',
			'rehab' => 'Rujukan Fasilitas Rehab',
			'other' => 'Lain-lain'
		];
		return $_arr;
	}

	function status_pemesanan() {
		$_arr = [];
		$_arr = ['draft' => 'Draft', 'submitted' => 'Submitted', 'partially_received' => 'Diterima Sebagian', 'fully_received' => 'Diterima Semua', 'over_received' => 'Diterima Lebih'];
		return $_arr;
	}
	function status_submit() {
		$_arr = [];
		$_arr = ['draft' => 'Draft', 'submitted' => 'Submitted', 'approved' => 'Approved', 'rejected' => 'Rejected'];
		return $_arr;
	}
	function status_submit_validasi() {
		$_arr = [];
		$_arr = ['submitted' => 'Submitted', 'approved' => 'Approved', 'rejected' => 'Rejected'];
		return $_arr;
	}
	function status_po() {
		$_arr = [];
		$_arr = ['ordered' => 'Dikirim', 'received' => 'Diterima', 'canceled' => 'Dibatalkan'];
		return $_arr;
	}
	function status_retur() {
		$_arr = [];
		$_arr = ['proses' => 'Belum Proses', 'final' => 'Selesai Retur', 'batal' => 'Batal Retur'];
		return $_arr;
	}

	function alasan_pengembalian_supplier()
	{
		return [
			1 => 'Barang rusak',
			2 => 'Kemasan rusak',
			3 => 'Kedaluwarsa atau mendekati kedaluwarsa',
			4 => 'Barang tidak sesuai pesanan',
			5 => 'Jumlah barang berlebih',
			6 => 'Batch tidak sesuai',
			7 => 'Mutu barang tidak sesuai',
			8 => 'Lainnya',
		];
	}
	function alasan_opname() {
		$_arr = [];
		$_arr = ['1' => 'Selisih', '2' => 'Rusak', '3' => 'Expired', '4' => 'Lain-lain'];
		return $_arr;
	}
	function permission_group() {
		$_arr = ['Farmasi', 'Farmasi Gudang', 'Farmasi Vokasi'];
		return $_arr;
	}

	function cara_bayar_supplier() {
		$_arr = [];
		$_arr = ['1' => 'Kredit', '2' => 'COD', '3' => 'Tunai'];
		return $_arr;
	}

	function pareto() {
		$_arr= array("1" => "VITAL", "2" => "ESENSIAL", "3" => "NON-ESENSIAL");
		return $_arr;
	}

	function hari() {
		return array('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu');
	}

	function jenis_kunjungan() {
		return array('1' => 'Rujukan FKTP', '2' => 'Rujukan Internal', '3' => 'Kontrol', '4' => 'Rujukan Antar RS');
	}

    /////////////////
    // function db //
    /////////////////


	//////////////////////
    // function control //
    //////////////////////
	public function generateRujukanIgd_($tanggal = null) {
		$tanggal = $tanggal ?: date('Y-m-d');
		$timestamp = strtotime($tanggal);
		if ($timestamp === false) {
			$timestamp = time();
		}

		//$prefix = 'IGD' . date('ymd', $timestamp);
		$prefix = 'IGD' . date('ymdHi', $timestamp);
		$lastNumber = 0;

		if ($this->db->tableExists('t_pendaftaran')) {
			$rows = $this->db->table('t_pendaftaran')
				->select('NORUJUK')
				->like('NORUJUK', $prefix, 'after')
				->orderBy('NORUJUK', 'DESC')
				->limit(100)
				->get()
				->getResultArray();

			foreach ($rows as $row) {
				$number = (int) substr((string) ($row['NORUJUK'] ?? ''), strlen($prefix));
				if ($number > $lastNumber) {
					$lastNumber = $number;
				}
			}
		}

		do {
			$lastNumber++;
			$noRujukan = $prefix . str_pad((string) $lastNumber, 1, '0', STR_PAD_LEFT);
		} while (
			$this->db->tableExists('t_pendaftaran')
			&& $this->db->table('t_pendaftaran')->where('NORUJUK', $noRujukan)->countAllResults() > 0
		);

		return $noRujukan;
	}

	public function generateRujukanIgd($tanggal = null) {
		$randomNumber = random_int(1, 9);
		$noRujukan = 'IGD'.date('ymdHi').$randomNumber;
		return $noRujukan;
	}
	public function tarif_convert($ind = 1, $tarif = 0) {
		if($tarif != 0) {
			if ($ind == 1) {	
				$angka = preg_replace('/[^0-9]/', '', $tarif);
				$angka = number_format($angka, 0, '', '.');
			} else {
				$angka = str_replace('.', '', $tarif);
			}
		} else {
			$angka = $tarif;
		}
		return $angka;
	}
	
	function pisahkanZat($string) {
		if (preg_match('/^(.*?)(\d+(?:[.,]?\d*)?)\s*([^\d\s]+.*)$/u', trim($string), $match)) {
			return [
				trim($match[1]),
				$match[2],
				strtoupper($match[3])
			];
		} else {
			return [$string, '', ''];
		}
	}

	function hand_komposisi($zat, $jumlah, $satuan) {
		$val='';
		if (!is_null($zat)) {
			$post = is_array($zat) ? $zat : array($zat);
			$index = 0;
			foreach($post as $pos){
				$val = $val.$pos.' '.$jumlah[$index].' '.$satuan[$index].', ';
				$index++;
			}
			$val = substr_replace($val ,"",-2);
		} else {
			$val='';
		}
		return 	$val;
	}

	function parseNumber($value) {
    	return $value ? floatval(str_replace('.', '', $value)) : 0;
	}

	function formatAngka($angka, $max = 2)
	{
		$angka = is_numeric($angka) ? (float) $angka : 0;
		$formatter = new NumberFormatter('id_ID', NumberFormatter::DECIMAL);
		$formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, $max);
		$formatter->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, 0);

		return $formatter->format($angka);
	}
	function clearFormatAngka($angka)
	{
		if (!$angka) return 0;
		$bersih = str_replace('.', '', $angka);
		$bersih = str_replace(',', '.', $bersih);
		return (float) $bersih ?: 0;
	}
	function formatRupiah($angka)
	{
		$formatter = new NumberFormatter('id_ID', NumberFormatter::DECIMAL);
		$formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, 2);
		$formatter->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, 0);

		return $formatter->format($angka);
	}
	function clearformatRupiah($angka)
	{
		return number_format($angka, 2, ',', '.');
	}

	function formatStok($angka)
	{
		$formatter = new NumberFormatter('id_ID', NumberFormatter::DECIMAL);
		$formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, 3);
		$formatter->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, 0);

		return $formatter->format($angka);
	}
	function clearformatStok($angka)
	{
		return number_format($angka, 3, ',', '.');
	}

    ///////////////////
    // function form //
    ///////////////////

	function text_readonly($name,$val='',$maxchar='255',$addclass='',$placeholder='') {
		$var ='';	
		$var .= '<input type="text" placeholder="'.$placeholder.'" class="form-control form-control-sm '.$addclass.'"  name="'.$name.'" id="'.$name.'" maxlength="'.$maxchar.'" value="'.$val.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'" readonly="readonly">';
		return $var;
	}

	function text_time($name,$val='',$maxchar='255',$addclass='',$placeholder='') {
		$var ='';
		$var .= '<input type="time" placeholder="'.$placeholder.'" class="form-control form-control-sm '.$addclass.'"  name="'.$name.'" id="'.$name.'" maxlength="'.$maxchar.'" value="'.$val.'">';
		return $var;
	}

	function text_number($name,$val='',$maxchar='255',$min='',$max='',$addclass='',$placeholder='') {
	$var ='';	
	$var .= '<input type="number" class="form-control form-control-sm '.$addclass.'" name="'.$name.'" id="'.$name.'" maxlength="'.$maxchar.'" min="'.$min.'" max="'.$max.'" value="'.$val.'"  data-toggle="tooltip"  data-toggle="tooltip" data-placement="top" title="'.$placeholder.'" placeholder="'.$placeholder.'">';
	return $var;
}

	function select_keyval($name,$val='',$array_item=[] ,$addclass='',$placeholder='',$disabled='') {
		$var ='';
		$var.='<select name="'.$name.'" id="'.$name.'" class="form-control form-control-sm '.$addclass.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'" '.$disabled.'>';
		$var.='<option value="">[Pilih '.$placeholder.']</option>';	
		foreach ($array_item as $key => $val_) :
		$sel = ($val == $key)?' selected':'';	
		$var .='<option value="'.$key.'"'.$sel.'>'.$val_.'</option>';	
		endforeach;	
		$var.='</select>';	
		return $var;	
	}

	function checkbox_($name,$val='',$array_item=[],$addclass='') {
		$var ='';
		$var.='<div class="form-group">';
		$_arr = explode('#', $val);
		foreach ($array_item as $key => $val_) :
		$sel = (in_array($key,$_arr)) ? ' checked' : '';
		$var .= '
		<label class="checkbox-inline font-weight-normal">
		<input type="checkbox" class="'.$addclass.'" name="'.$name.'" id="'.$name.'" value="'.$key.'" '.$sel.' >
		&nbsp;'.$val_.'</label>   &nbsp;  &nbsp;  ';
		endforeach;
		$var .='</div>';		
		return $var;	
	}

	function text_($name,$val='',$maxchar='255',$addclass='',$placeholder='',$extend='') {
		$var ='';	
		$id = stripos($extend, 'id=') === false ? ' id="'.$name.'"' : '';
		$var .= '<input type="text" placeholder="'.$placeholder.'" class="form-control form-control-sm '.$addclass.'"  name="'.$name.'"'.$id.' maxlength="'.$maxchar.'" value="'.$val.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'" '.$extend.'>';
		return $var;
	}

	function text_icon($name,$val='',$maxchar='100',$addclass='',$placeholder='',$icon='',$extend='') {
		$var ='';
		$var .='<div class="input-group ">
						<input type="text" name="'.$name.'" id="'.$name.'"  class="form-control form-control-sm '.$addclass.'" value="'.$val.'" maxlength="'.$maxchar.'" placeholder="'.$placeholder.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'" '.$extend.'/>
					<label class="input-group-append btn btn-sm btn-light" for="'.$name.'" style="margin-bottom:0px;">
						<span class="'.$icon.'" style="padding-top:2px;"></span>
					</label>
				</div>';
		return $var;	
	}

	function text_date($name,$id,$val='',$maxchar='10',$addclass='',$placeholder='',$extend='') {
	$var ='';
	// <input type="date" name="tanggal" id="tanggal" pattern="[0-9]{2}-[a-zA-Z]{3}-[0-9]{2}" placeholder="dd-mm-yyyyy">
	$var .='<div class="input-group ">
						<input type="text" name="'.$name.'"  id="'.$id.'"  class="form-control form-control-sm '.$addclass.'" value="'.$val.'" maxlength="'.$maxchar.'" placeholder="'.$placeholder.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'" '.$extend.'/>
						<label class="input-group-append btn btn-sm btn-light" for="'.$name.'"   style="margin-bottom:0px;">
							<span class="fa fa-calendar" style="padding-top:2px;"></span>
						</label>
						 
          </div>';
	return $var;	
	}
}
?>
