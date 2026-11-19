<?php

namespace App\Libraries;

use App\Libraries\Decrypt;
use App\Models\Mapp;

class Lbridgeantrean
{
    protected $decrypt, $consId, $secretKey, $userKey, $baseUrl, $service;

    public function __construct()
    {
        $mapp   = new Mapp();
        $bridge = $mapp->qbridging(0, " AND NAMA='ANTREAN_LIVE'")->getRowArray();
        
        $this->consId    = $bridge['USERNAME'];
        $this->secretKey = $bridge['PASSWD'];
        $this->userKey   = $bridge['TOKEN_KEY'];
        $this->baseUrl   = rtrim($bridge['URL_REST'], '/');
        $this->service   = "antreanrs";

        $this->decrypt = new Decrypt();
    }

    private function buildHeaders(string $contentType): array
    {
        $timestamp = (string) time();

        $signature = base64_encode(
            hash_hmac(
                'sha256',
                $this->consId . "&" . $timestamp,
                $this->secretKey,
                true
            )
        );

        return [
            'timestamp' => $timestamp,
            'headers' => [
                "X-cons-id: {$this->consId}",
                "X-timestamp: {$timestamp}",
                "X-signature: {$signature}",
                "user_key: {$this->userKey}",
                "Content-Type: {$contentType}"
            ]
        ];
    }
    private function request(string $endpoint, string $type = 'json', string $method = 'GET', ?array $data = null): array
    {
        $startTime = hrtime(true);

        $contentType = $type == 'json' ? 'application/json; charset=utf-8' : 'Application/x-www-form-urlencoded';
        $auth     = $this->buildHeaders($contentType);
        $headers  = $auth['headers'];
        $timestamp = $auth['timestamp'];

        $url = "{$this->baseUrl}/{$this->service}/{$endpoint}";

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        if (in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH'])) {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
        }

        $resCurl  = curl_exec($ch);
        $curlError = curl_error($ch);
        $curlErrno = curl_errno($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $duration = round((hrtime(true) - $startTime) / 1e9, 3);

        $result = $this->parseResponse($resCurl, $timestamp, $httpCode, $duration, $curlError, $curlErrno);
        $result['endpoint'] = $endpoint;
        $result['method'] = $method;
        $result['payload'] = $data;

        return $result;
    }
    private function formatCurlError(string $curlError, int $curlErrno = 0): string
    {
        if (empty($curlError)) {
            return 'Terjadi kesalahan koneksi cURL (tidak diketahui).';
        }

        $errorMsg = strtolower($curlError);

        // DNS Lookup Failure / Name lookup timed out
        if ($curlErrno === 6 || strpos($errorMsg, 'could not resolve host') !== false || strpos($errorMsg, 'name lookup timed out') !== false || strpos($errorMsg, 'resolve') !== false) {
            return 'Gagal menghubungkan ke server BPJS: Domain tidak dapat ditemukan. Mohon pastikan koneksi internet aktif dan VPN BPJS Anda sudah terhubung.';
        }

        // Connection Timeout
        if ($curlErrno === 28 || strpos($errorMsg, 'timeout') !== false || strpos($errorMsg, 'timed out') !== false) {
            return 'Koneksi terputus: Batas waktu terhubung ke server BPJS habis (Timeout). Silakan periksa jaringan internet atau VPN Anda dan coba beberapa saat lagi.';
        }

        // Failed to connect / Refused
        if ($curlErrno === 7 || strpos($errorMsg, 'failed to connect') !== false || strpos($errorMsg, 'connection refused') !== false) {
            return 'Gagal terhubung ke server BPJS: Koneksi ditolak. Pastikan jaringan internet stabil, VPN BPJS terhubung, and port tidak diblokir.';
        }

        // SSL Certificate Issue
        if (in_array($curlErrno, [35, 51, 60], true) || strpos($errorMsg, 'ssl') !== false || strpos($errorMsg, 'certificate') !== false) {
            return 'Masalah keamanan SSL: Sertifikat SSL tidak valid atau tidak dipercaya oleh server Anda.';
        }

        return 'Koneksi cURL gagal: ' . $curlError . ' (Kode error: ' . $curlErrno . ')';
    }
    private function parseResponse($resCurl, $timestamp, $httpCode, $duration, string $curlError = '', int $curlErrno = 0): array
    {
        if ($resCurl === false) {
            return [
                'response' => $this->formatCurlError($curlError, $curlErrno),
                'code'     => null,
                'httpCode' => $httpCode,
                'duration' => $duration
            ];
        }

        $resData = json_decode($resCurl, true);

        $code = $resData['metadata']['code'] ?? null;

        if ($code == '200') {
            $key = $this->consId . $this->secretKey . $timestamp;

            if (!isset($resData['response'])) {
                $response = $resData['metaData']['message'] ?? $resData;
            } else {
                $response = $this->decrypt->decompress(
                    $this->decrypt->stringDecrypt($key, $resData['response'])
                );
            }
        } else {
            $response = $resData['metadata']['message'] ?? $resData;
        }

        return [
            'response' => $response,
            'code'     => $code,
            'httpCode' => $httpCode,
            'duration' => $duration
        ];
    }
    private function hit(string $endpoint, string $type = 'json', string $method = 'GET', ?array $payload = null): array 
    {
        return $this->request($endpoint, $type, $method, $payload);
    }

    public function refPoli()
    {
        return $this->hit("ref/poli");
    }

    public function refDokter()
    {
        return $this->hit("ref/dokter");
    }

    public function jadwalDokter()
    {
        $poli = $_REQUEST['kode_poli'];
        $tgl = date('Y-m-d', strtotime($_REQUEST['tanggal']));
        return $this->hit("jadwaldokter/kodepoli/{$poli}/tanggal/{$tgl}");
    }

    public function updateJadwalDokter()
    {
        $kodepoli = $_REQUEST['kodepoli'];
        $kodedokter = $_REQUEST['kodedokter'];
        $kodesubspesialis = $_REQUEST['kodesubspesialis'];
        $namahari = $_REQUEST['namahari'];
        $jam_buka = $_REQUEST['jam_buka'];
        $jam_tutup = $_REQUEST['jam_tutup'];

        $bpjsService = new BpjsService();
        $idHari = $bpjsService->getIdHariBpjs($namahari);
        $data = [
            'kodepoli' => trim($kodepoli),
            'kodesubspesialis' => trim($kodesubspesialis),
            'kodedokter' => trim($kodedokter),
            'jadwal' => [
                [
                    'hari' => $idHari,
                    'buka' => $jam_buka,
                    'tutup' => $jam_tutup,
                ]
            ]
        ];
        return $this->hit("jadwaldokter/updatejadwaldokter", 'json', 'POST', $data);
    }
    
    public function getListTask(string $kodebooking)
    {
        $data = [
            'kodebooking' => trim($kodebooking),
        ];
        return $this->hit("antrean/getlisttask", 'json', 'POST', $data);
    }

    public function dashboardPerTanggal(string $tanggal, string $waktu = 'server')
    {
        return $this->hit("dashboard/waktutunggu/tanggal/{$tanggal}/waktu/{$waktu}");
    }

    public function dashboardPerBulan(string $bulan, string $tahun, string $waktu = 'server')
    {
        return $this->hit("dashboard/waktutunggu/bulan/{$bulan}/tahun/{$tahun}/waktu/{$waktu}");
    }

    public function antreanPerTanggal(string $tgl)
    {
        return $this->hit("antrean/pendaftaran/tanggal/{$tgl}");
    }

    public function antreanPerKodeBooking()
    {
        $kodebooking = date('Y-m-d', strtotime($_REQUEST['kodebooking']));
        return $this->hit("antrean/pendaftaran/kodebooking/{$kodebooking}");
    }

    public function antreanBelumDilayani()
    {
        return $this->hit("antrean/pendaftaran/aktif");
    }

    public function tambahAntrean(
        $kodeBook = '',
        $jenisPasien = '', // JKN / NON JKN
        $nomorKartu = '', // noka pasien BPJS,diisi kosong jika NON JKN
        $nik = '',
        $noHp = '',
        $kodePoli = '',
        $namaPoli = '',
        $pasienBaru = '', // 1(Ya),0(Tidak)
        $norm = '',
        $tanggalPeriksa = '',
        $kodeDokter = '',
        $namaDokter = '',
        $jamPraktek = '', // 08:00-16:00
        $jenisKunjungan = '', // 1 (Rujukan FKTP), 2 (Rujukan Internal), 3 (Kontrol), 4 (Rujukan Antar RS)
        $nomorReferensi = '', // norujukan/kontrol pasien JKN,diisi kosong jika NON JKN
        $nomorAntrean = '', // A-12
        $angkaAntrean = '', // 12
        $estimasiDilayani = '', // date(Y-m-d H:i:s)
        $sisaKuotaJkn = '',
        $kuotaJkn = '',
        $sisaKuotaNonJkn = '',
        $kuotaNonJkn = '',
        $keterangan = 'Peserta harap 30 menit lebih awal guna pencatatan administrasi.'
    ) {
        $data = [
            'kodebooking' => $kodeBook,
            'jenispasien' => $jenisPasien,
            'nomorkartu' => $nomorKartu,
            'nik' => $nik,
            'nohp' => $noHp,
            'kodepoli' => $kodePoli,
            'namapoli' => $namaPoli,
            'pasienbaru' => $pasienBaru,
            'norm' => $norm,
            'tanggalperiksa' => $tanggalPeriksa,
            'kodedokter' => $kodeDokter,
            'namadokter' => $namaDokter,
            'jampraktek' => $jamPraktek,
            'jeniskunjungan' => $jenisKunjungan,
            'nomorreferensi' => $nomorReferensi,
            'nomorantrean' => $nomorAntrean,
            'angkaantrean' => $angkaAntrean,
            'estimasidilayani' => strtotime($estimasiDilayani) * 1000, // waktu estimasi dilayani dalam miliseconds
            'sisakuotajkn' => $sisaKuotaJkn,
            'kuotajkn' => $kuotaJkn,
            'sisakuotanonjkn' => $sisaKuotaNonJkn,
            'kuotanonjkn' => $kuotaNonJkn,
            'keterangan' => $keterangan,
        ];
        return $this->hit("antrean/add", 'json', 'POST', $data);
    }

    public function tambahAntreanFarmasi(
        $kodeBook = '',
        $jenisResep = '', // racikan / non racikan
        $nomorAntrean = '', // 12
        $keterangan = ''
    ) {
        $data = [
            'kodebooking' => $kodeBook,
            'jenisresep' => $jenisResep,
            'nomorantrean' => $nomorAntrean,
            'keterangan' => $keterangan
        ];
        return $this->hit("antrean/farmasi/add", 'json', 'POST', $data);
    }

    public function updateWaktuAntrean(
        $kodeBook = '',
        $taskId = '',
        /* 1 (mulai waktu tunggu admisi), 
        2 (akhir waktu tunggu admisi/mulai waktu layan admisi), 
        3 (akhir waktu layan admisi/mulai waktu tunggu poli), 
        4 (akhir waktu tunggu poli/mulai waktu layan poli),  
        5 (akhir waktu layan poli/mulai waktu tunggu farmasi), 
        6 (akhir waktu tunggu farmasi/mulai waktu layan farmasi membuat obat), 
        7 (akhir waktu obat selesai dibuat),
        99 (tidak hadir/batal) */
        $dateTime = '', // date(Y-m-d H:i:s)
        $jenisResep = '' // "Tidak ada/Racikan/Non racikan"
    ) {
        $data = [
            'kodebooking' => $kodeBook,
            'taskid' => $taskId,
            'waktu' => strtotime($dateTime) * 1000, // waktu dalam timestamp milisecond
            'jenisresep' => $jenisResep
        ];
        return $this->hit("antrean/updatewaktu", 'json', 'POST', $data);
    }

    public function antreanBatal(string $kodeBook, string $keterangan = '')
    {
        $data = [
            "kodebooking" => $kodeBook,
            "keterangan" => $keterangan
        ];
        return $this->hit("antrean/batal", 'json', 'POST', $data);
    }
}
