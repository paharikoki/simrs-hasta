<?php
function jenis_title() {
    $_arr = ['Tn.'=>'Tn.','Ny.'=>'Ny.','Nn.'=>'Nn.','An.'=>'An.','Sdr.'=>'Sdr.'];
    return $_arr;
}

function jenis_kelamin() {
    $_arr = ['Laki-laki'=>'L','Perempuan'=>'P'];
    return $_arr;
}

function get_jenis_kelamin($id) : string {
    $jk = ($id=='L')?'Laki-laki':'Perempuan';
    return $jk;
}

function agama() {
    $_arr = ['Islam'=>'1','Kristen'=>'2','Katholik'=>'3','Hindu'=>'4','Budha'=>'5','Konghuchu'=>'6','Kepercayaan Tuhan YME'=>'7'];
    return $_arr;
}

function get_agama($val) : string {
    $_arr = ['Islam'=>'1','Kristen'=>'2','Katholik'=>'3','Hindu'=>'4','Budha'=>'5','Konghuchu'=>'6','Kepercayaan Tuhan YME'=>'7'];
    $nama_agama = '';
    foreach ($_arr as $key => $val1):
        if ($val==$val1) {
            $nama_agama = $key;
        } 
      
    endforeach; 
    return $nama_agama;    
}

function goldarah() {
    $_arr = ['A'=>'A','B'=>'B','AB'=>'AB','O'=>'O','A+'=>'A+','A-'=>'A-','B+'=>'B+','B-'=>'B-','AB+'=>'AB+','AB-'=>'AB-','O+'=>'O+','O-'=>'O-','Tidak Tahu'=>'Tidak Tahu'];
    return $_arr;
}

function status_perkawinan() {
    $_arr = ['Belum Kawin'=>'1','Kawin'=>'2','Cerai Hidup'=>'3','Cerai Mati'=>'4'];
    return $_arr;
}

function get_status_kawin(int $val) {
    $_arr = status_perkawinan();
    $nama = '';
    foreach ($_arr as $key => $val1):
        if ($val==$val1) {
            $nama = $key;
        } 
      
    endforeach; 
    return $nama;    
}

function jenis_user() {
    $_arr = ['Internal'=>'1','Eksternal'=>'2'];
    return $_arr;
}

function jenis_identitas() {
    $_arr = ['KTP'=>'1','SIM'=>'2','Passpor'=>'3','KTM'=>'4'];
    return $_arr;
}

function jenis_klinik() {
    $_arr = ['IGD'=>'1','UMUM'=>'2','SPESIALIS'=>'3','SUBSPESIALIS'=>'4','KONSULTASI'=>'5','PENUNJANG'=>'6'];
    return $_arr;
}

function jenis_dokter() {
    $_arr = ['Dokter Umum'=>'1','Dokter Spesialis'=>'2'];
    return $_arr;
}

function jenis_rujukan() {
    //  $_arr = ['Datang Sendiri'=>'1','FKTP'=>'2','Rumah Sakit'=>'3','Kontrol'=>'4','Rujukan Internal'=>'5','Lain-lain'=>'6'];
    $_arr = ['Datang Sendiri'=>'99','Rujukan FKTP'=>'1','Rujukan Internal'=>'2','Kontrol'=>'3','Rujukan Antar RS/FKTL'=>'4','Lain-lain'=>'100'];
    return $_arr;
}

function  get_jenis_rujukan(int $val) {
    $_arr = ['Datang Sendiri'=>'99','Rujukan FKTP'=>'1','Rujukan Internal'=>'2','Kontrol'=>'3','Rujukan Antar RS'=>'4','Lain-lain'=>'100'];
    $nama_rujukan = '';
    foreach ($_arr as $key => $val1):
        if ($val==$val1) {
            $nama_rujukan = $key;
        } 
      
    endforeach; 
    return $nama_rujukan;    
}

function jenis_kasus() {
    $_arr = array('Lama'=>'0','Baru'=>'1');
    return $_arr;
}

function jenis_id_sivitas() {
    $_arr = array('NIM'=>'1','NIP'=>'2','NIPT'=>'3');
    return $_arr;
}

function jenis_transportasi() {
    $_arr = array('1'=>'Kendaraan Pribadi','2'=>'Ambulans','3'=>'Lain-lain');
    return $_arr;
}

function  get_jenis_transportasi(int $val) {
    $_arr = array('1'=>'Kendaraan Pribadi','2'=>'Ambulans','3'=>'Lain-lain');
    $nama_rujukan = '';
    foreach ($_arr as $key => $val1):
        if ($val==$key) {
            $nama_rujukan = $val1;
        } 
      
    endforeach; 
    return $nama_rujukan;    
}

function warganegara() {
    $_arr = array('WNI','WNA');
    return $_arr;
}

function bahasa() {
    $_arrbahasa = array('-','Indonesia Aktif','Indonesia Pasif','Inggris Aktif','Inggris Pasif','Jawa','Ngapak','Sunda','Madura','Melayu','Batak','Minangkabau','Dayak','Bugis','Aceh','Bali','Banjar','Nusa Tenggara','Ambon','Papua','Mandarin','Arab');
    return $_arrbahasa;
}
    
function suku() {
    $_arrsuku = array('-','Jawa','Sunda','Madura','Batak','Minangkabau','Dayak','Bugis','Aceh','Bali','Banjar','Nusa Tenggara','Ambon','Papua','Mandarin','Arab');
    return $_arrsuku;
}
    
function cacat_fisik() {
    $_arrcacat= array("-"=>"0","Tidak Ada"=>"1","Bisu"=>"2","Buta"=>"3","Tuli"=>"4","Tidak Punya Tangan Kanan"=>"5","Tidak Punya Tangan Kiri"=>"6","Tidak Punya Kaki Kanan"=>"7","Tidak Punya Kaki Kiri"=>"8","Keterbelakangan Mental"=>"9","Cacat Pengendalian Diri"=>"10","Cacat Kombinasi"=>"11");
    return $_arrcacat;
}

//s: farmasi & logistik 
function jenis_barang() {
    $_arr= array("Obat Basah","Obat Kering","Pembalut","Alkes","Belum Ada");
    return $_arr;
}

function satuan_volume() {
    $_arr= array("%", "G", "gram", "IU", "MCG", "MG", "ML", "SACHET", "TAB", "UNIT");
    return $_arr;
}

function jenis_depo() {
    $_arr= array("Gudang","Outlet","Unit");
    return $_arr;
}

function jenis_supplier() {
    $_arr= array("Produsen"=>"Produsen","Distributor"=>"Distributor","Vendor"=>"Vendor","Importir"=>"Importir","Lainnya"=>"Lainnya");
    return $_arr;
}

function jenis_obat() {
    $_arr= array("1" => "GENERIK", "2" => "PATEN");
    return $_arr;
}
function bentuk_obat() {
    $_arr= array("1" => "INFUS", "2" => "INHALASI", "3" => "INJEKSI", "4" => "OBAT LUAR", "5" => "ORAL");
    return $_arr;
}
function asal_barang() {
    $_arr= array("1" => "Pembelian", "2" => "Konsinyasi", "3" => "Hibah Pemerintah", "4" => "Hibah Lainnya");
    return $_arr;
}
function formularium_obat() {
    $_arr= array("1" => "For RS", "2" => "For NAS", "3" => "For Nas PRB");
    return $_arr;
}
function status_obat() {
    $_arr= array("1" => "High Alert", "2" => "PO");
    return $_arr;
}
function peruntukan_obat() {
    $_arr= array("1" => "Umum", "2" => "BPJS", "3" => "IGD", "4" => "Asuransi");
    return $_arr;
}
function ppn() {
    $value = 11;
    return $value;
}

//e: farmasi & logistik
function jenis_dokumen_penunjang() {
    $_arr = ['EKG'=>'1','EEG'=>'2','Hasil Pemeriksaan dari RS/Klinik Lain'=>'3','Hasil Lab dari RS/Klinik Lain'=>'4','Hasil Radiologi dari RS/Klinik Lain'=>'5','Foto Keadaan Pasien'=>'6','Stiker Dialiser'=>'7','Laporan OK'=>'8',
     'Stiker Obat: Albumin (sepsis)'=>'9','Stiker Obat: Alteplase'=>'10','Stiker Obat: Streptokinase'=>'11','Stiker Obat Lainnya'=>'12','Present Perinatal'=>'13','Resep Kacamata'=>'14','Lainnya'=>'20'];
   return $_arr;
}

function profesi_cppt() {
   $_arr =  array("Dokter","Perawat","Apoteker","Gizi","Psikolog","Fisioterapis","Okupasi Terapi","Terapi Wicara","Analis Lab");
  return $_arr;
}

function rute_obat() {
    $_arr = array( 'per oral', 'parenteral', 'intra vena', 'intra muscular', 'sub cutan', 'intra artikuler', 'supositoria', 'sub lingual', 'gutai', 'usus ekternus','nebulasi','per vagina','per rectum/anus','topikal');
    return $_arr;
}

//s: hrd & kepegawaian
function jenis_kontrak() {
    $_arr = ['Kontrak'=>'1','Tetap'=>'2','Magang'=>'3','Training'=>'4'];
   return $_arr;
}

function jenis_jabatan() {
    $_arr = ['Fungsional'=>'1','Struktural'=>'2'];
   return $_arr;
}

function jenis_izin_profesi() {
    $_arr = ['STR'=>'1','SIP'=>'2','SIK'=>'3','RKK'=>'4','SPK'=>'5'];
   return $_arr;
}

function jenis_diklat() {
    $_arr = ['Fungsional'=>'1','Struktural'=>'2','Diklat Teknis'=>'3','Penataran'=>'4','Seminar / Lokakarya'=>'5'];
   return $_arr;
}

function nama_hari() {
    $_arr = ['Minggu'=>'Minggu','Senin'=>'Senin','Selasa'=>'Selasa','Rabu'=>'Rabu','Kamis'=>'Kamis','Jumat'=>'Jumat','Sabtu'=>'Sabtu'];
    return $_arr;
}
//e: hrd & kepegawaian

//keterangan status ranap
function keterangan_status_ranap(int $val=0) {
    $_arr = ['Kelas Sesuai Hak Pasien'=>'1','⁠Naik Kelas Dititipkan
'=>'2','Turun Kelas Dititipkan'=>'3','Naik Kelas Atas Permintaan Pasien'=>'4'];
    if ($val==0 ) {
        return $_arr;
    } else {
        $nama_keterangan = '';
        foreach ($_arr as $key => $val1):
            if ($val==$val1) {
                $nama_keterangan = $key;
            } 
          
        endforeach; 
        return $nama_keterangan;    
    }
   
}

function sex_rujukanlab() {
    $_arr = ['L/P'=>'L/P','Laki-laki'=>'L','Perempuan'=>'P'];
    return $_arr;
}

function get_sex_rujukanlab($id) : string {
    $jk = $id=='L/P'?'L/P':($id=='L'?'Laki-laki':'Perempuan');
    return $jk;
}

function waktu() {
    $_arr = ['Hari'=>'Hr','Bulan'=>'Bln','Tahun'=>'Th'];
    return $_arr;
}

function bayar_pake () {
    $_arr = ['Cash/Tunai'=>'Cash/Tunai','EDC Sesama Bank'=>'EDC Sesama Bank','EDC Beda Bank'=>'EDC Beda Bank','Transfer Bank'=>'Transfer Bank','QRIS Sesama Bank'=>'QRIS Sesama Bank','QRIS Beda Bank'=>'QRIS Beda Bank'];
    return $_arr;
}

function kelola_mpp() {
         $_arr  = [
    "Usia tidak terbatas pada usia tertentu tergantung ada permasalahan / kasus pasien (neonatus sampai dengan lansia / geriatri)" => 1,
    "Pasien dengan fungsi kognitif rendah" => 2,
    "Pasien dengan risiko tinggi" => 3,
    "Potensi komplain tinggi" => 4,
    "Kasus dengan penyakit kronis, katastrofik, terminal" => 5,
    "Status fungsional rendah, kebutuhan ADL (activity daily living) yang tinggi" => 6,
    "Pasien dengan riwayat penggunaan peralatan medis di masa lalu" => 7,
    "Riwayat gangguan mental, upayah bunuh diri, krisis keluarga, isu sosial seperti terlantar - tinggal sendiri, narkoba" => 8,
    "Sering masuk IGD, readmisi rumah sakit" => 9,
    "Perkiraan asuhan dengan biaya tinggi" => 10,
    "Kemungkinan sistem pembiayaan yang kompleks, adanya masalah finansial" => 11,
    "Kasus yang melebihi rata-rata lama rawat" => 12,
    "Kasus yang diidentifikasi rencana pemulangannya penting / berisiko atau yang membutuhkan kontinuitas pelayanan" => 13
];
 return $_arr;
}

function jenis_reservasi() {
    $_arr = ['Mobile JKN'=>'1','On Site ( Ke Petugas Pendaftaran ) '=>'2','Via WhatsApp'=>'3','APM'=>'4'];
    return $_arr;
}
function  get_jenis_reservasi(int $val) {
    $_arr = ['Mobile JKN'=>'1','On Site ( Ke Petugas Pendaftaran ) '=>'2','Via WhatsApp'=>'3','APM'=>'4'];
    $nama_reservasi = '';
    foreach ($_arr as $key => $val1):
        if ($val==$val1) {
            $nama_reservasi = $key;
        } 
      
    endforeach; 
    return $nama_reservasi;    
}

function iterasi_obat() {
    $_arr = ['Tanpa Iterasi'=>'0','Diperbolehkan Iterasi 1 kali'=>'1','Diperbolehkan Iterasi 2 kali'=>'2'];
    return $_arr;
}

function spesimen_lab() {
    $_arr = ['Darah'=>'Darah','Urine'=>'Urine','Feses'=>'Feses','Sputum'=>'Sputum','Pus'=>'Pus'];
    return $_arr;
}

/* s: triase gawat darurat ( ATS level I - V & DOA ) */
function level_triase() {
    $_arr = ['P1','P2','P3','P4','P5','P0'];
    return $_arr;
}

function label_triase(string $level) {
    $_map = ['P1'=>'Level I','P2'=>'Level II','P3'=>'Level III','P4'=>'Level IV','P5'=>'Level V','P0'=>'DOA'];
    return isset($_map[$level]) ? $_map[$level] : $level;
}

function kolom_triase(string $level) {
    return $level; // identitas: level = nama kolom
}

function kategori_triase(string $level) {
    $_arr = [
    'P1'=>['kategori'=>'Resuscitation','uraian'=>'Kondisi mengancam nyawa / memerlukan resusitasi segera','bgcolor'=>'#007bff','fontcolor'=>'#ffffff'],
    'P2'=>['kategori'=>'Emergent','uraian'=>'Kondisi sangat gawat, potensial mengancam jiwa / organ','bgcolor'=>'#dc3545','fontcolor'=>'#000000'],
    'P3'=>['kategori'=>'Urgent','uraian'=>'Kondisi berpotensi serius, memerlukan tindakan segera','bgcolor'=>'#ffc107','fontcolor'=>'#ffffff'],
    'P4'=>['kategori'=>'Less Urgent','uraian'=>'Kondisi semi urgent, kurang mendesak, tidak mengancam jiwa','bgcolor'=>'#28a745','fontcolor'=>'#ffffff'],
    'P5'=>['kategori'=>'Non Urgent','uraian'=>'Kondisi tidak mendesak, masalah minor / kronik stabil','bgcolor'=>'#f8f9fa','fontcolor'=>'#000000'],
    'P0'=>['kategori'=>'Dead On Arrival','uraian'=>'Pasien meninggal saat tiba di IGD / cedera fatal yang tidak mungkin diresusitasi','bgcolor'=>'#000000','fontcolor'=>'#ffffff']
    ];
    return isset($_arr[$level]) ? $_arr[$level] : ['kategori'=>'','uraian'=>'','bgcolor'=>'#ffffff','fontcolor'=>'#000000'];
}

function indikator_triase(string $level) {
    $_arr = [
    'P1'=>['Tidak ada respon'=>'1','Kejang'=>'2','GCS &le; 8'=>'3','Hanya merespon nyeri'=>'4',
      'Obstruksi total jalan nafas'=>'5','Obstruksi partial jalan nafas'=>'6','RR &lt; 10x/mnt'=>'7',
      'SpO2 &lt; 90%'=>'8','Distress pernafasan berat (sianosis sentral)'=>'9','Henti jantung'=>'10',
      'Bradycardi HR &lt; 40x/mnt'=>'11','TDS &lt; 80 mmHg'=>'12','Gangguan hemodinamik berat'=>'13'],
    'P2'=>['GCS &lt; 13'=>'1','Nyeri berat'=>'2','Obstruksi partial jalan nafas'=>'3','RR &gt; 40x/mnt'=>'4',
      'SpO2 &lt; 92%'=>'5','Distress pernafasan sedang (sianosis partial)'=>'6','Nadi teraba lemah'=>'7',
      'HR &lt; 50x/mnt'=>'8','HR &gt; 150x/mnt'=>'9','TDS &gt; 180 mmHg'=>'10','TDD &gt; 120 mmHg'=>'11',
      'Suhu &gt; 39 <sup>o</sup>C'=>'12','CRT &gt; 2 dtk'=>'13','Gangguan hemodinamik sedang'=>'14'],
    'P3'=>['GCS 13-15'=>'1','Riwayat kejang'=>'2','Nyeri sedang'=>'3','Tidak ada obstruksi jalan nafas'=>'4',
      'RR &gt; 25x/mnt'=>'5','Wheezing'=>'6','Distress pernafasan ringan'=>'7','Nadi teraba cukup kuat'=>'8',
      'HR &lt; 60x/mnt'=>'9','HR &gt; 100x/mnt'=>'10','TDS 130-180 mmHg'=>'11','TDD 100-130 mmHg'=>'12',
      'Suhu &gt; 38 <sup>o</sup>C'=>'13','Pendarahan sedang'=>'14','Dehidrasi'=>'15','Kulit pucat, dingin dan kering'=>'16'],
    'P4'=>['GCS 15'=>'1','Nyeri ringan'=>'2','Tidak ada obstruksi jalan nafas'=>'3','Tidak ada gangguan pernafasan'=>'4',
      'RR 16-20x/mnt'=>'5','Nadi teraba kuat'=>'6','HR 60-80x/mnt'=>'7','TDS 100-130 mmHg'=>'8','TDD 70-90 mmHg'=>'9',
      'Perdarahan ringan'=>'10','Cedera kepala ringan'=>'11','Muntah / diare tanpa dehidrasi'=>'12'],
    'P5'=>['GCS 15'=>'1','Tidak ada obstruksi jalan nafas'=>'2','Tidak ada gangguan pernafasan'=>'3',
      'RR 16-20x/mnt'=>'4','Nadi teraba kuat'=>'5','HR 60-80x/mnt'=>'6','Luka ringan'=>'7',
      'TDS 100-130 mmHg'=>'8','TDD 70-90 mmHg'=>'9'],
    'P0'=>['Nadi tidak teraba'=>'1','Tidak ada nafas'=>'2','Pupil dilatasi maksimal'=>'3']
    ];
    return isset($_arr[$level]) ? $_arr[$level] : [];
}
/* e: triase gawat darurat */

?>