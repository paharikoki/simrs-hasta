<?php
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
use App\Models\Mapp;
use App\Models\Mrajal;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();

$idxGet = $this->request->getGet('idx');
$idpGet = $this->request->getGet('idp');

if ($idxGet === null || $idxGet === '' || strlen($idxGet) > 9 || !ctype_digit($idxGet) || $idpGet === null || $idpGet === '' || !ctype_digit($idpGet)) {
    echo 'no data';
    exit();
}

$idx = trim($idxGet);
$idp = trim($idpGet);
$qpx = $this->mrajal->get_pasien_bykunjungan($idx, $idp);
if ($qpx->getNumRows() === 0) {
    echo 'no data';
    exit();
}

$rpx = $qpx->getResultArray();
$pasien = $rpx[0];
$namapx = $pasien['NAMA'];
$idxpasien = $pasien['IDXPASIEN'];
$nomr = $pasien['NOMR'];
$tglLahir = dateformatindo($pasien['TGLLAHIR'], 71);
$tglRegistrasi = dateformatindo($pasien['TGLREG'], 71);
$penanggungJawab = $pasien['PJ_NAMA'];
$namaPetugas = $this->simrs->get_nama_karyawan(session()->get('idp'));
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="<?= STATIC_PATH ?>css/print.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 7mm 6mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #000;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            line-height: 1.15;
        }

        .print-header {
            display: none;
        }

        .print-header {
            height: 32mm;
        }

        .sheet {
            padding-top: 34mm;
            position: relative;
        }

        .sheet+.sheet {
            page-break-before: always;
        }

        .form-header {
            min-height: 4mm;
        }

        .form-code {
            float: left;
            font-size: 9px;
            font-weight: bold;
        }

        .form-title {
            clear: both;
            margin: 0 0 3mm;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .identity {
            float: right;
            width: 31%;
            margin-top: -9mm;
            font-size: 9px;
            line-height: 1.45;
        }

        .clear {
            clear: both;
        }

        .boxed {
            width: 100%;
            border-collapse: collapse;
        }

        .boxed td,
        .boxed th {
            border: 1px solid #000;
            vertical-align: top;
        }

        .boxed td {
            padding: 3px 5px;
        }

        p {
            margin: 0 0 5px;
            text-align: justify;
        }

        ol {
            margin: 2px 0 0;
            padding-left: 18px;
        }

        li {
            margin-bottom: 3px;
            text-align: justify;
        }

        .sign-date {
            margin: 7px 0 2px;
            text-align: center;
        }

        .signatures {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        .signatures td {
            padding: 2px;
            vertical-align: bottom;
        }

        .signature-space {
            height: 45px;
        }

        .barcode img {
            display: block;
            margin: 3px auto 0;
        }

        .section-title {
            margin: 0 0 5px;
            font-size: 11px;
            font-weight: bold;
        }

        .subsection {
            margin-top: 8px;
        }

        .option {
            margin: 0 0 4px 3px;
        }

        .line {
            display: inline-block;
            min-width: 165px;
            border-bottom: 1px dotted #000;
            margin: 0 0.5px;
        }

        .small {
            font-size: 9px;
        }

        .two-cols {
            width: 100%;
            border-collapse: collapse;
        }

        .two-cols td {
            width: 50%;
            vertical-align: top;
            padding-right: 8px;
        }

        .two-cols td+td {
            padding-left: 8px;
            padding-right: 0;
        }

        @media print {
            .print-header {
                display: block;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                background: #fff;
                z-index: 10;
            }

            .sheet {
                padding-top: 34mm;
            }

            .sheet+.sheet {
                break-before: page;
            }
            p {
                page-break-inside: avoid;
                break-inside: avoid;
            }

        }
    </style>
</head>
<script>
    window.addEventListener('load', function() {
        window.print();
        setTimeout(function() {
            window.close();
        }, 1000000);
    });
</script>

<body>
    <?php $data = []; ?>
    <div class="print-header">
        <?php include APPPATH . 'Views/inc.header_label.php'; ?>
    </div>

    <section class="sheet">
        <div class="form-header">
            <div class="form-code">RM 2A</div>
        </div>
        <div class="form-title">Persetujuan Umum Untuk Pengobatan<br>(General Consent For Treatment)</div>
        <table class="" style="border-color:transparent">
            <tr>
                <td>
                    <p><strong>1. PERSETUJUAN ASUHAN KESEHATAN.</strong></p>
                    <p>Saya menyadari bahwa tindakan kedokteran adalah berisiko, meliputi tindakan medis berupa
                        preventif, diagnostik, terapeutik atau rehabilitatif yang dilakukan oleh dokter terhadap pasien.
                    </p>
                    <p>Saya menyetujui segala pelayanan medis di Rumah Sakit Khusus Bedah Hasta Husada sebagaimana
                        sesuai dengan keadaan medis saya selama mendapatkan pelayanan medis di Rumah Sakit Khusus Bedah
                        Hasta Husada.</p>
                    <p>Saya dengan ini memberikan persetujuan (kecuali yang membutuhkan persetujuan khusus/tertulis)
                        dengan tidak dapat ditarik kembali kepada Rumah Sakit Khusus Bedah Hasta Husada, dalam
                        memberikan pelayanan medis, pemeriksaan fisik, yang dapat dilakukan oleh dokter atau perawat
                        baik laki-laki maupun perempuan, dan melakukan prosedur diagnostik, atau terapi dan tatalaksana
                        sesuai pertimbangan dokter yang diperlukan atau disarankan pada pelayanan medis untuk saya. Hal
                        ini mencakup seluruh pemeriksaan dan prosedur diagnostik rutin, termasuk namun tidak terbatas
                        pada <em>x-ray</em>, pemberian dan atau tindakan kedokteran serta penyuntikan
                        (<em>intramuskular, intravena dan prosedur invasif lainnya</em>) produk farmasi dan obat-obatan,
                        pemasangan alat medis, dan pengambilan darah untuk pemeriksaan laboratorium atau pemeriksaan
                        patologi yang dibutuhkan untuk pelayanan medis saya.</p>
                    <p>Saya mempercayakan kepada semua tenaga kesehatan rumah sakit untuk memberikan perawatan,
                        diagnostik dan terapi kepada saya sebagai pasien rawat inap atau rawat jalan atau Instalasi
                        Gawat Darurat (IGD), termasuk semua pemeriksaan penunjang, yang dibutuhkan untuk pengobatan dan
                        tindakan yang diperlukan.</p>
                    <p><strong>2. KEJADIAN TIDAK TERDUGA DIHARAPKAN.</strong></p>
                    <p>Saya mengerti dan menyadari bahwa dalam tindakan kedokteran dapat terjadi adanya kejadian tidak
                        terduga/diharapkan (<em>unanticipated outcome</em>) yang dapat merupakan efek samping dari
                        tindakan kedokteran yang tidak dapat diduga sebelumnya (termasuk antara lain, namun tidak
                        terbatas pada Steven Johnson <em>Syndrome</em> dan syok anafilaktik).</p>
                    <p>Saya mengerti bahwa hasil asuhan dan pengobatan termasuk kejadian yang tidak terduga/diharapkan
                        akan diberitahukan kepada saya dan keluarga oleh Dokter Penanggung Jawab Pasien (DPJP).</p>
                    <p><strong>SAYA TELAH DIJELASKAN, MEMBACA, MEMAHAMI, dan SEPENUHNYA SETUJU</strong> terhadap
                        pernyataan tersebut di atas.</p>
                    <!-- <div class="sign-date">Kepanjen, <?= dateformatindo(date('Y-m-d '), 8) ?></div> -->
                    <table class="signatures">
                        <tr>
                            <td></td>
                            <td><div class="sign-date">Kepanjen, <?= $tglRegistrasi ?></div></td>
                        </tr>
                        <tr>
                            <td>Yang menjelaskan</td>
                            <td>Pasien / Penanggung jawab</td>
                        </tr>
                        <tr>
                            <td class="signature-space"><?=$this->simrs->dsp_ttd_large(session()->get('idp'))?></td>
                            <td class="signature-space"><?= $this->simrs->dsp_ttd_pasien($idxpasien) ?></td>
                        </tr>
                        <tr>
                            <td>( <?= $namaPetugas ?> )</td>
                            <td>( <?= $penanggungJawab ?> )</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </section>

    <section class="sheet">
        <div class="form-header">
            <div class="form-code">RM 2A.1</div>
        </div>
        <div class="form-title">General Consent (Persetujuan Umum)</div>
        <!-- <div class="identity">No. RM : <?= $nomr ?><br>Nama Pasien : <?= $namapx ?><br>Tanggal Lahir : <?= $tglLahir ?></div> -->
        <p>Sebagai pasien, saya</p>
        
        <table>
            <tr>
                <td>Nama</td>
                <td>: <?= $namapx ?></td>
            </tr>
            <tr>
                <td>Tanggal lahir</td>
                <td>: <?= $tglLahir ?></td>
            </tr>
        </table>
        <hr>
        <p>dengan ini menyatakan persetujuan atas hal-hal sebagai berikut :</p>
        <p><strong>1. HAK, KEWAJIBAN, DAN TANGGUNG JAWAB SEBAGAI PASIEN.</strong> Dengan menandatangani dokumen ini
            saya, pasien, atau penanggung jawab, wali ataupun keluarga yang menandatangani dokumen ini untuk dan atas
            nama saya menyatakan bahwa telah memperoleh dan telah menerima semua informasi mengenai hak-hak, kewajiban
            dan tanggung jawab Pasien pada saat proses pendaftaran Pasien dan selama mendapatkan pelayanan medis di
            Rumah Sakit Khusus Bedah Hasta Husada, antara lain, hak-hak dan kewajiban Pasien sebagaimana terdapat pada
            halaman belakang persetujuan umum ini.</p>
        <p><strong>2. AKSES INFORMASI KESEHATAN.</strong> Saya dengan ini memberikan persetujuan kepada Rumah Sakit
            Khusus Bedah Hasta Husada untuk memberikan informasi tentang hal-hal yang berkaitan dengan kesehatan saya
            kepada penanggung jawab, keluarga, atau pihak yang menjamin biaya perawatan saya di Rumah Sakit Khusus Bedah
            Hasta Husada.</p>
        <p><strong>3. RAHASIA KEDOKTERAN.</strong> Saya setuju Rumah Sakit Khusus Bedah Hasta Husada menjamin rahasia
            kedokteran saya dan hanya menggunakannya untuk kepentingan perawatan atau pengobatan, penagihan asuransi,
            pendidikan maupun penelitian, kecuali saya mengungkapkan sendiri atau orang lain/pihak lain yang saya beri
            kuasa untuk itu.</p>
        <p><strong>4. PRIVASI.</strong> Apabila saya memerlukan hal-hal yang menyangkut privasi saya sebagai pasien,
            saya menyampaikan kepada staf Rumah Sakit Khusus Bedah Hasta Husada.</p>
        <p>Sebutkan nama bila ada permintaan khusus :</p>
        <p>1. <span class="line"></span><span class="line"></span><span class="line"></span><span
                class="line"></span></p>
        <p>2. <span class="line"></span><span class="line"></span><span class="line"></span><span
                class="line"></span></p>
        <p>3. <span class="line"></span><span class="line"></span><span class="line"></span><span
                class="line"></span></p>
        <p><strong>5. BARANG PRIBADI.</strong> Saya menyatakan bahwa Rumah Sakit Khusus Bedah Hasta Husada telah
            menyarankan untuk tidak membawa barang-barang berharga (seperti perhiasan, elektronik, dll.). Dalam hal
            barang-barang berharga tersebut tetap dibawa ke lingkungan Rumah Sakit Khusus Bedah Hasta Husada oleh saya
            atau pihak manapun, maka Rumah Sakit Khusus Bedah Hasta Husada tidak akan bertanggung jawab atas kehilangan,
            kerusakan atau pencurian atas barang berharga tersebut.</p>
        <p><strong>6. PENGAJUAN KELUHAN.</strong> Saya dengan ini menyatakan bahwa saya telah menerima informasi dan
            telah mengerti tata cara pengajuan dan tindak lanjut bila ada keluhan saya sebagai pasien terkait pelayanan
            yang diberikan. Saya setuju untuk mengikuti tata cara pengajuan keluhan sesuai dengan prosedur yang ada.
            Rumah Sakit Khusus Bedah Hasta Husada tidak wajib menindak-lanjuti keluhan saya apabila tidak diajukan
            sesuai dengan prosedur yang berlaku, dan tidak wajib untuk bertanggung jawab atas setiap kerugian dalam
            bentuk apapun yang timbul dari atau sehubungan dengan keluhan yang tidak diajukan sesuai prosedur.</p>
        <p><strong>7. KEWAJIBAN PEMBAYARAN.</strong> Dengan ini saya atau penanggung jawab, wali, ataupun keluarga saya
            menyatakan setuju bahwa sesuai dengan pertimbangan pelayanan yang diberikan kepada saya, maka saya wajib
            untuk melakukan pembayaran atas seluruh biaya pelayanan, yang akan ditentukan berdasarkan acuan biaya dan
            ketentuan yang ditetapkan oleh Rumah Sakit Khusus Bedah Hasta Husada. Apabila asuransi kesehatan swasta atau
            program pemerintah menanggung pembiayaan atas pelayanan kesehatan terhadap saya, saya dengan ini memberikan
            kewenangan tanpa dapat dicabut kembali kepada Rumah Sakit Khusus Bedah Hasta Husada untuk memberi tagihan
            kepada asuransi terkait atas seluruh pelayanan dan tindakan kedokteran yang telah dilakukan.</p>
        <p>Tanggungan asuransi dari saya mungkin akan menyatakan bahwa sebagian pembayaran tetap menjadi tanggung jawab
            pribadi dari saya atau tidak ditanggung oleh asuransi tersebut, oleh karenanya Rumah Sakit Khusus Bedah
            Hasta Husada berhak untuk memberi tagihan atas biaya tagihan yang tidak ditanggung tersebut dan dengan ini
            saya atau penanggung jawab, wali, ataupun keluarga saya setuju untuk bertanggung jawab membayar biaya
            tagihan tersebut.</p>
        <p>Saya dengan ini juga memberikan persetujuan kepada Rumah Sakit Khusus Bedah Hasta Husada untuk dapat
            memberikan rahasia kedokteran atas rekam medis saya kepada perusahaan asuransi terkait sesuai dengan
            keperluan penagihan tersebut.</p>
        <p><strong>8. PERSETUJUAN PELEPASAN INFORMASI</strong></p>
        <ol>
            <li>Saya mengetahui dan menyetujui bahwa berdasarkan Peraturan Menteri Kesehatan Nomor 24 Tahun 2022 tentang
                Rekam Medis, fasilitas pelayanan kesehatan wajib membuka akses dan mengirim data rekam medis kepada
                Kementerian Kesehatan melalui Platform SATUSEHAT.</li>
            <li>Menyetujui untuk menerima dan membuka data pasien dari fasilitas pelayanan kesehatan lainnya melalui
                SATUSEHAT untuk kepentingan pelayanan kesehatan dan/atau rujukan.</li>
            <li>Memahami bahwa informasi yang ada di dalam diri pasien termasuk data rekam medis pasien yang akan
                digunakan untuk kepentingan perawatan medis pasien di RS Khusus Bedah Hasta Husada.</li>
            <li>Memberi persetujuan kepada pihak RS Khusus Bedah Hasta Husada untuk memberikan informasi rekam medis
                pasien kepada pihak instansi/asuransi/TPA bila diperlukan untuk proses klaim asuransi/perusahaan yang
                memberikan pertanggungan.</li>
            <li>Memberi persetujuan kepada pihak RS Khusus Bedah Hasta Husada untuk memberikan informasi dalam rekam
                medis pasien kepada:<br>1. <span class="line"></span>, hubungan keluarga : <span
                    class="line"></span><span class="line"></span> <br>2. <span class="line"></span>, hubungan
                keluarga : <span class="line"></span><span class="line"></span> </li>
        </ol>
        <p><strong>9. TATA TERTIB RS KHUSUS BEDAH HASTA HUSADA</strong></p>
        <p>1. Waktu berkunjung pasien Rawat Inap :</p>
        <ol>
            <li>Pagi : Pukul 10.00 - 14.00 WIB</li>
            <li>Sore : Pukul 17.00 - 19.00 WIB</li>
        </ol>
        <p>2. Waktu berkunjung pasien ICU/PERINATOLOGI :</p>
        <ol>
            <li>Pagi : Pukul 10.00 - 12.00 WIB</li>
            <li>Sore : Pukul 17.00 - 19.00 WIB</li>
        </ol>
        <p>3. Anak dibawah usia 12 tahun tidak diperbolehkan masuk ke dalam ruang perawatan. </p>
        <p>4. Setiap pasien hanya diperbolehkan ditunggu oleh 1 (satu) orang penunggu dengan menggunakan kartu tunggu
            pasien, penunggu pasien harus melalui proses screaning dan penunggu yang mengalami gejala batuk/pilek tidak
            diperkenankan menunggu pasien.</p>
        <p>5. Keluarga pasien selalu menjaga ketertiban dan ketenangan selama berada didalam ruang perawatan (tidak
            diperkenankan membawa benda barbau tajam, bicara keras keras membawa radio/tape atau membuat kegaduhan yang
            dapat mengganggu pasien). Untuk pasien UPI tidak diperkenankan membawa makanan dan minuman, pasien isolasi
            tidak boleh ditunggu.</p>
        <p>6. Tidak diperkenankan memberi obat kepada Pasien selain obat yang diresepkan Dokter RS Khusus Bedah Hasta
            Husada.</p>
        <p>7. Tidak diperkenankan merokok di semua lingkungan RS KHUSUS BEDAH HASTA HUSADA sesuai dasar hukum pasal 115
            UU Kesehatan No. 36 Tahun 2009 tentang Rumah Sakit. Petugas rumah sakit berhak menegur jika ditemukan ada
            yang merokok di kawasan rumah sakit.</p>
        <p>8. Pasien dapat dipindah dari tempat tidur atau kamar yang ditempati ke kamar dengan kelas yang sama sesuai
            kebutuhan rumah sakit. </p>
        <p>9. Penunggu pasien dilarang duduk atau tidur di tempat tidur kosong/ tempat tidur pasien/ kursi roda/ kereta
            dorong pasien. </p>
            <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
        <p>10. Makanan yang di bawa dari luar RS untuk diberikan kepada pasien harus dilaporkan kepada petugas RS </p>
        <p>11. Alat alat makan akan diambil petugas 1 jam setelah waktu penyajian. </p>
        <p >12. Mengingat biaya yang harus dikeluarkan terlebih dahulu oleh rumah sakit bagi pasien cukup besar (antara
            lain untuk pengadaan obat-obatan dan bahan pemeriksaan penunjang medis) maka pada hari kedua pasien dirawat,
            keluarga diminta untuk menitipkan uang di kasir sesuai ketentuan. </p>
        <p>13. Tidak diperkenankan membawa kasur dan guling. Petugas bagian keamanan rumah sakit akan mengamankan barang
            tersebut diatas bila dijumpai di ruang perawatan. Penggunaan tikar diperkenankan pada pukul 22.00-05.00 WIB.
        </p>
        <p>14. Tidak diperkenankan membawa senjata api, senjata tajam dan sejenisnya serta barang-barang berharga. RS
            KHUSUS BEDAH HASTA HUSADA tidak bertanggung jawab atas kerusakan dan kehilangan kendaraan, barang-barang
            berharga (uang, perhiasan, handphone, dll) </p>
        <p>15. Tidak diperkenankan membawa dan menggunakan barang-barang elektronik (VCD, Rice Cooker, dll), membawa
            minuman keras dan obat-obatan terlarang, dan membawa hewan peliharaan.</p>
        <p>16. Keluarga/pengunjung Pasien tidak diperkenankan menggunakan/meminjam peralatan makan/minum milik RS KHUSUS
            BEDAH HASTA HUSADA.</p>
        <p>17. Pasien dan penunggu pasien wajib mematuhi protokol kesehatan yang ditetapkan RS KHUSUS BEDAH HASTA HUSADA
            yaitu selalu memakai masker dilingkungan RS, menjaga jarak, menjaga kebersihan tangan dengan mencuci tangan.
        </p>
        <p><strong>10. KEWAJIBAN KEUANGAN (Pribadi/ Asuransi/ Perusahaan) </strong></p>
        <p>1. Membayar biaya rumah sakit meliputi jasa dokter, dan profesional lainnya yang terlibat dalam pelayanan,
            tindakan, fasilitas alat kesehatan, obat, serta pelayanan lainnya.</p>
        <p>2. Membayar biaya pelunasan dengan cara tunai, kartu debit/ kartu kredit. Invoice/ kwitansi asli hanya
            diberikan 1 (satu) kali sesuai nominal yang dibayar.</p>
        <p>3. Bagi pasien asuransi/ perusahaan bersedia menyelesaikan administrasi setelah proses verifikasi dari
            masing-masing provider asuransi/ perusahaan selesai (lama verifikasi tergantung dari provider asuransi/
            perusahaan).</p>
        <p>4. Bersedia membayar biaya pelayanan rumah sakit apabila tidak dijamin oleh pihak ketiga
            (asuransi/perusahaan) dan apabila dijamin pihak ketiga maka wajib mengikuti ketentuan baik dari pihak ketiga
            maupun pihak RS KHUSUS BEDAH HASTA HUSADA.</p>
        <p>5. Bersedia menyelesaikan biaya pelayanan dan tindakan apabila di kemudian hari terdapat koreksi selisih
            perhitungan.</p>
        <p>6. Bersedia mengikuti peraturan dan kebijakan yang ditetapkan RS KHUSUS BEDAH HASTA HUSADA, apabila selama
            pelayanan mengalami kesulitan dalam pembiayaan rumah sakit.</p>
        <p>7. Menyetujui untuk mengganti sepenuhnya biaya hukum yang dikeluarkan oleh RS KHUSUS BEDAH HASTA HUSADA dalam
            hal RS menuntut penyelesaian hukum atas pembayaran rekening pasien. Yang bertanda tangan dibawah ini
            menerangkan bahwa telah membaca syarat-syarat diatas, menerima satu buah salinannya dan setuju terikat
            dibawahnya, jika yang bertanda tangan dibawah ini bukan pasien yang bersangkutan, maka ia menjamin bahwa ia
            mendapat kuasa dari pasien untuk menerima syarat-syarat tersebut atas nama pasien. </p>
        <p class="subsection">Apabila di kemudian hari saya tidak lagi ditanggung oleh asuransi, maka saya atau
            penanggung jawab, wali, ataupun keluarga saya dengan ini setuju untuk secara pribadi bertanggung jawab dalam
            membayar seluruh biaya pelayanan dan tindakan kedokteran dari Rumah Sakit Khusus Bedah Hasta Husada. </p>
        <p><strong>SAYA TELAH DIJELASKAN, MEMBACA, MEMAHAMI, dan SEPENUHNYA SETUJU</strong> terhadap pernyataan tersebut
            diatas.</p>
        <!-- <div class="sign-date">Kepanjen, <?= $tglRegistrasi ?></div> -->
        <table class="signatures">
             <tr>
                <td></td>
                <td><div class="sign-date">Kepanjen, <?= $tglRegistrasi ?></div></td>
            </tr>
            <tr>
                <td>Yang menjelaskan</td>
                <td>Pasien / Penanggung jawab</td>
            </tr>
            <tr>
                <td class="signature-space"><?=$this->simrs->dsp_ttd_large(session()->get('idp'))?></td>
                <td class="signature-space"><?= $this->simrs->dsp_ttd_pasien($idxpasien) ?></td>
            </tr>
            <tr>
                <td>( <?= $namaPetugas ?> )</td>
                <td>( <?= $penanggungJawab ?> )</td>
            </tr>
        </table>
    </section>
    <section class="sheet">
        <div class="form-header">
            <div class="form-code">RM 28</div>
        </div>
        <div class="form-title">Form Pra Admisi</div>
        <p class="section-title">NILAI DAN KEYAKINAN</p>
        <p class="option">&#9633; Pasien tidak mau pulang hari Sabtu, atau hari tertentu</p>
        <p class="option">&#9633; Pasien vegetarian</p>
        <p class="option">&#9633; Pasien menolak dilakukan transfusi darah</p>
        <p class="option">&#9633; Pasien menolak obat dengan kecurigaan mengandung unsur babi</p>
        <p class="option">&#9633; Kepada bayi baru lahir tidak dilakukan imunisasi</p>
        <p class="option">&#9633; Pasien menolak dilakukan asuhan oleh laki-laki/perempuan</p>
        <p class="option">&#9633; Pasien menolak dilakukan tindakan pada hari tertentu <span class="line"></span><span
                class="line"></span></p>
        <p class="option">&#9633; Pasien menolak dirawat dalam kamar dengan angka <span class="line"></span><span
                class="line"></span></p>
        <p class="option">&#9633; Ibu pasca melahirkan menolak untuk <span class="line"></span><span
                class="line"></span></p>
        <p class="option">&#9633; Lain-lain: <span class="line"></span><span class="line"></span></p>
        <p class="section-title subsection">PERMINTAAN PRIVASI</p>
        <p class="option">&#9633; Pasien tidak mau diketahui keberadaannya di rumah sakit</p>
        <p class="option">&#9633; Pasien tidak mau dikunjungi</p>
        <p class="option">&#9633; Pasien tidak mau menerima telepon dari jaringan rumah sakit</p>
        <p class="option">&#9633; Pasien tidak mengijinkan penjelasan kondisi kesehatannya kepada keluarga/orang lain
            tanpa ijin</p>
        <p class="option">&#9633; Pasien hanya mengijinkan penjelasan kondisi kesehatannya kepada:</p>
        <p class="option" style="margin-left:18px">1. <span class="line"></span><span class="line"></span> (hubungan
            dengan pasien <span class="line"></span>)</p>
        <p class="option" style="margin-left:18px">2. <span class="line"></span><span class="line"></span> (hubungan
            dengan pasien <span class="line"></span>)</p>
        <p class="option">&#9633; Lain-lain: <span class="line"></span><span class="line"></span><span
                class="line"></span><span class="line"></span></p>
        <div style="margin-top:14mm; margin-left:57%; text-align:center; width:38%;">Kepanjen,
            <?= dateformatindo(date('Y-m-d H:i'), 1) ?><br>Pasien/Keluarga ................................ (sebutkan
            hubungan dengan pasien)<div class="signature-space"><?= $this->simrs->dsp_ttd_pasien($idxpasien) ?></div>( <?= $penanggungJawab ?> )</div>
    </section>

    <section class="sheet">
        <div class="form-header">
            <div class="form-code">RM 2A</div>
        </div>
        <p class="section-title">I. HAK PASIEN (UU Republik Indonesia Nomor 17 Tahun 2023 tentang Kesehatan)</p>
        <p>Pasal 276</p>
        <p>Pasien mempunyai hak :</p>
        <ol>
            <li>Mendapatkan informasi mengenai kesehatan dirinya.</li>
            <li>Mendapatkan penjelasan yang memadai mengenai pelayanan kesehatan yang diterimanya.</li>
            <li>Mendapatkan pelayanan kesehatan sesuai dengan kebutuhan medis, standar profesi, dan pelayanan yang
                bermutu.</li>
            <li>Menolak atau menyetujui tindakan medis, kecuali untuk tindakan medis yang diperlukan dalam rangka
                pencegahan penyakit menular dan penanggulangan KLB atau wabah.</li>
            <li>Mendapatkan akses terhadap informasi yang terdapat di dalam rekam medis.</li>
            <li>Meminta pendapat tenaga medis atau tenaga kesehatan.</li>
            <li>Mendapatkan hak lain sesuai dengan ketentuan peraturan perundang-undangan.</li>
        </ol>
        <p class="section-title subsection">II. KEWAJIBAN PASIEN (UU Republik Indonesia Nomor 17 Tahun 2023 tentang
            Kesehatan)</p>
        <p>Pasal 277</p>
        <p>Pasien mempunyai kewajiban :</p>
        <ol>
            <li>Memberikan informasi yang lengkap dan jujur tentang masalah kesehatannya.</li>
            <li>Mematuhi nasihat dan petunjuk tenaga medis dan tenaga kesehatannya.</li>
            <li>Mematuhi ketentuan yang berlaku pada fasilitas pelayanan kesehatan.</li>
            <li>Memberikan imbalan jasa atas pelayanan yang diterima.</li>
        </ol>
        <p class="section-title subsection">III. TANGGUNGJAWAB PASIEN DAN KELUARGA</p>
        <ol>
            <li>Mengajukan pertanyaan dan berpartisipasi aktif dalam diskusi pengambilan keputusan mengenai perawatan
                kesehatan pasien.</li>
            <li>Memberikan informasi yang lengkap dan akurat tentang kesehatan dan riwayat kesehatan termasuk kondisi
                sekarang, masa lalu penyakit, rawat inap, dan obat-obatan.</li>
            <li>Mendiskusikan masalah perawatan kesehatan, kekhawatiran, dan kebutuhan pribadi dengan penyedia layanan
                kesehatan secara jujur dan untuk menginformasikan kepada penyedia layanan kesehatan tentang setiap
                perubahan kondisi yang terjadi.</li>
            <li>Tidak mengkonsumsi narkoba dan alkohol selama masa perawatan di rumah sakit.</li>
            <li>Bekerja sama dengan semua petugas kesehatan yang terlibat dalam perawatan dan berperilaku sopan dan
                hormat.</li>
            <li>Menghormati hak penyedia layanan kesehatan dan bertukar informasi dengan cara yang tidak kasar baik
                secara fisik maupun lisan saat menerima perawatan.</li>
            <li>Mengikuti instruksi perawatan kesehatan atau memberitahu penyedia layanan kesehatan jika tidak dapat
                atau tidak akan mengikuti rencana perawatan.</li>
            <li>Menerima konsekuensi karena menolak perawatan atau tidak mengikuti rencana perawatan.</li>
            <li>Menghormati hak semua profesional perawatan kesehatan, karyawan, dan pasien lain.</li>
            <li>Menepati semua janji pertemuan yang dijadwalkan untuk memastikan bahwa semua pasien dilayani tepat
                waktu. Pasien bertanggung jawab untuk memberitahu 24 jam sebelumnya jika ada perubahan jadwal.</li>
            <li>Membayar layanan kesehatan yang diterima dan pasien menerima informasi terperinci mengenai tagihan.</li>
            <li>Memberitahu penyedia layanan kesehatan terhadap perubahan keputusan mengenai orang yang ditunjuk dalam
                membuat keputusan perawatan kesehatan.</li>
        </ol>
        <p class="subsection"><strong>Saya telah membaca dan sepenuhnya setuju dengan setiap pernyataan yang terdapat
                pada formulir ini dan menandatangani tanpa paksaan dan dengan kesadaran penuh.</strong></p>
        
        <table class="signatures">
            <tr>
                <td></td>
                <td><div class="sign-date">Kepanjen, <?= $tglRegistrasi ?></div></td>
            </tr>
            <tr>
                <td>Yang menjelaskan</td>
                <td>Pasien/Wali</td>
            </tr>
            <br>
            <br>
            <tr>
                <td class="signature-space"><?= $this->simrs->dsp_ttd_large(session()->get('idp')) ?></td>
                <td class="signature-space"><?= $this->simrs->dsp_ttd_pasien($idxpasien) ?></td>
            </tr>
            <tr>
                <td>( <?= $namaPetugas ?> )</td>
                <td>( <?= $penanggungJawab ?> )</td>
            </tr>
        </table>
    </section>
</body>

</html>
