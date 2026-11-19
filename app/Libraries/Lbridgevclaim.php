<?php
namespace App\Libraries;

use App\Libraries\Decrypt;
use App\Models\Mapp;

class Lbridgevclaim
{
    protected $decrypt, $consId, $secretKey, $userKey, $baseUrl, $service;

    public function __construct()
    {
        $mapp   = new Mapp();
        $bridge = $mapp->qbridging(0, " AND NAMA='VCLAIM_LIVE'")->getRowArray();
        
        $this->consId    = $bridge['USERNAME'];
        $this->secretKey = $bridge['PASSWD'];
        $this->userKey   = $bridge['TOKEN_KEY'];
        $this->baseUrl   = rtrim($bridge['URL_REST'], '/');
        $this->service   = "vclaim-rest";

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
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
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

        return $this->parseResponse($resCurl, $timestamp, $httpCode, $duration, $curlError, $curlErrno);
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
            return 'Gagal terhubung ke server BPJS: Koneksi ditolak. Pastikan jaringan internet stabil, VPN BPJS terhubung, dan port tidak diblokir.';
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

        $code = $resData['metaData']['code'] ?? null;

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
            $response = $resData['metaData']['message'] ?? $resData;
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

    // Referensi
    public function refDiagnosa(string $diagnosa): array
    {
        return $this->hit("referensi/diagnosa/{$diagnosa}");
    }
    public function refDokter(string $dokter): array
    {
        return $this->hit("referensi/dokter/{$dokter}");
    }
    public function refPoli(string $poli): array
    {
        return $this->hit("referensi/poli/{$poli}");
    }
    public function refFaskes(string $kode, string $jenis): array
    {
        return $this->hit("referensi/faskes/{$kode}/{$jenis}");
    }
    public function refProcedure(string $procedure): array
    {
        return $this->hit("referensi/procedure/{$procedure}");
    }
    public function refKelasRawat(): array
    {
        return $this->hit("referensi/kelasrawat");
    }
    public function refRuangRawat(): array
    {
        return $this->hit("referensi/ruangrawat");
    }
    public function refSpesialistik(): array
    {
        return $this->hit("referensi/spesialistik");
    }
    public function refCarakeluar(): array
    {
        return $this->hit("referensi/carakeluar");
    }
    public function refPascaPulang(): array
    {
        return $this->hit("referensi/pascapulang");
    }
    public function refPropinsi(): array
    {
        return $this->hit("referensi/propinsi");
    }
    public function refKabupaten(string $propinsi): array
    {
        return $this->hit("referensi/kabupaten/propinsi/{$propinsi}");
    }
    public function refKecamatan(string $kabupaten): array
    {
        return $this->hit("referensi/kecamatan/kabupaten/{$kabupaten}");
    }
    public function refDpjp(int $pelayanan, string $tgl, string $spesialis): array
    {
        return $this->hit("referensi/dokter/pelayanan/{$pelayanan}/tglPelayanan/{$tgl}/Spesialis/{$spesialis}");
    }
    public function refDiagnosaPrb(): array
    {
        return $this->hit("referensi/diagnosaprb");
    }
    public function refObatPrb(string $obat): array
    {
        return $this->hit("referensi/obatprb/{$obat}");
    }
    // End Referensi

    // SEP Finger Print
    public function cekFingerPrint(string $noka, string $tgl): array
    {
        return $this->hit("SEP/FingerPrint/Peserta/{$noka}/TglPelayanan/{$tgl}", 'form');
    }
    public function listFingerPrint(string $tgl): array
    {
        return $this->hit("SEP/FingerPrint/List/Peserta/TglPelayanan/{$tgl}", 'form');
    }
    // End SEP Finger Print

    // Update Tgl Pulang SEP
    public function listTglPulang(string $bulan, string $tahun, string $filter = ''): array
    {
        return $this->hit("Sep/updtglplg/list/bulan/{$bulan}/tahun/{$tahun}/{$filter}", 'form');
    }
    public function updateTglPulang(array $request): array
    {
        return $this->hit(
            "SEP/2.0/updtglplg",
            'form',
            'PUT',
            ['request' => ['t_sep' => $request]]);
    }
    // End Update Tgl Pulang SEP

    // Monitoring
    public function kunjunganMonitoring(string $tgl, int $pelayanan): array
    {
        return $this->hit("Monitoring/Kunjungan/Tanggal/{$tgl}/JnsPelayanan/{$pelayanan}");
    }
    public function historyMonitoring(string $noka, string $tglMulai, string $tglAkhir): array
    {
        return $this->hit("monitoring/HistoriPelayanan/NoKartu/{$noka}/tglMulai/{$tglMulai}/tglAkhir/{$tglAkhir}");
    }
    public function klaimMonitoring(string $tgl, int $pelayanan, int $status): array
    {
        return $this->hit("Monitoring/Klaim/Tanggal/{$tgl}/JnsPelayanan/{$pelayanan}/Status/{$status}");
    }
    public function klaimRaharjaMonitoring(int $pelayanan, string $tglMulai, string $tglAkhir): array
    {
        return $this->hit("monitoring/JasaRaharja/JnsPelayanan/{$pelayanan}/tglMulai/{$tglMulai}/tglAkhir/{$tglAkhir}");
    }
    // End Monitoring

    // Rencana Kontrol
    public function dataKontrol(string $tglAwal, string $tglAkhir, int $filter): array
    {
        return $this->hit("RencanaKontrol/ListRencanaKontrol/tglAwal/{$tglAwal}/tglAkhir/{$tglAkhir}/filter/{$filter}", 'form');
    }
    public function kontrolByKartu(string $bulan, int $tahun, string $noka, int $filter): array
    {
        return $this->hit("RencanaKontrol/ListRencanaKontrol/Bulan/{$bulan}/Tahun/{$tahun}/Nokartu/{$noka}/filter/{$filter}", 'form');
    }
    public function kontrolBySep(string $sep): array
    {
        return $this->hit("RencanaKontrol/nosep/{$sep}", 'form');
    }
    public function kontrolBySurat(string $surkon): array
    {
        return $this->hit("RencanaKontrol/noSuratKontrol/{$surkon}", 'form');
    }
    public function createRencanaKontrol(array $request): array
    {
        return $this->hit(
            "RencanaKontrol/insert",
            'form',
            'POST',
            ['request' => $request]
        );
    }
    public function updateRencanaKontrol(array $request): array
    {
        return $this->hit(
            "RencanaKontrol/Update",
            'form',
            'PUT',
            ['request' => $request]
        );
    }
    public function deleteRencanaKontrol(array $request): array
    {
        return $this->hit(
            "RencanaKontrol/Delete",
            'form',
            'DELETE',
            ['request' => $request]
        );
    }
    public function createSpri(array $request): array
    {
        return $this->hit(
            "RencanaKontrol/InsertSPRI",
            'form',
            'POST',
            ['request' => $request]
        );
    }
    public function updateSpri(array $request): array
    {
        return $this->hit(
            "RencanaKontrol/UpdateSPRI",
            'form',
            'PUT',
            ['request' => $request]
        );
    }
    // End Rencana Kontrol

    // Rujukan
    public function listRujukan(string $tglMulai, string $tglAkhir): array
    {
        return $this->hit("Rujukan/Keluar/List/tglMulai/{$tglMulai}/tglAkhir/{$tglAkhir}", 'form');
    }
    public function listRujukanPrbByTgl(string $tglMulai, string $tglAkhir): array
    {
        return $this->hit("prb/tglMulai/{$tglMulai}/tglAkhir/{$tglAkhir}");
    }
    public function listSarana(string $ppk): array
    {
        return $this->hit("Rujukan/ListSarana/PPKRujukan/{$ppk}", 'form');
    }
    public function listRujukanSpesialistik(string $ppk, string $tgl): array
    {
        return $this->hit("Rujukan/ListSpesialistik/PPKRujukan/{$ppk}/TglRujukan/{$tgl}", 'form');
    }
    public function listRujukanKhusus(int $bulan, int $tahun): array
    {
        return $this->hit("Rujukan/Khusus/List/Bulan/{$bulan}/Tahun/{$tahun}", 'form');
    }
    public function rujukanKeluarByRujukan(string $rujuk): array
    {
        return $this->hit("Rujukan/Keluar/{$rujuk}", 'form');
    }
    public function createRujukan(array $request): array
    {
        return $this->hit(
            "Rujukan/2.0/insert",
            'form',
            'POST',
            ['request' => ['t_rujukan' => $request]]
        );
    }
    public function updateRujukan(array $request): array
    {
        return $this->hit(
            "Rujukan/2.0/Update",
            'form',
            'PUT',
            ['request' => ['t_rujukan' => $request]]
        );
    }
    public function deleteRujukan(array $request): array
    {
        return $this->hit(
            "Rujukan/delete",
            'form',
            'DELETE',
            ['request' => ['t_rujukan' => $request]]
        );
    }
    public function createRujukanKhusus(array $request): array
    {
        return $this->hit(
            "Rujukan/Khusus/insert",
            'form',
            'POST',
            $request
        );
    }
    public function deleteRujukanKhusus(array $request): array
    {
        return $this->hit(
            "Rujukan/Khusus/delete",
            'form',
            'POST',
            ['request' => ['t_rujukan' => $request]]
        );
    }
    public function createPrb(array $request): array
    {
        return $this->hit(
            "PRB/insert",
            'form',
            'POST',
            ['request' => ['t_prb' => $request]]
        );
    }
    public function updatePrb(array $request): array
    {
        return $this->hit(
            "PRB/Update",
            'form',
            'PUT',
            ['request' => ['t_prb' => $request]]
        );
    }
    public function deletePrb(array $request): array
    {
        return $this->hit(
            "PRB/Delete",
            'form',
            'DELETE',
            ['request' => ['t_prb' => $request]]
        );
    }
    public function srbBySrb(string $srb, string $sep): array
    {
        return $this->hit("prb/{$srb}/nosep/{$sep}");
    }
    // End Rujukan

    // Penjaminan SEP
    public function listPersetujuanPenjaminan(int $bulan, int $tahun): array
    {
        return $this->hit("Sep/persetujuanSEP/list/bulan/{$bulan}/tahun/{$tahun}", 'form');
    }
    public function createPengajuanPenjaminan(array $request): array
    {
        return $this->hit(
            "Sep/pengajuanSEP",
            'form',
            'POST',
            ['request' => ['t_sep' => $request]]
        );
    }
    public function approvalPengajuanPenjaminan(array $request): array
    {
        return $this->hit(
            "Sep/aprovalSEP",
            'form',
            'POST',
            ['request' => ['t_sep' => $request]]
        );
    }
    // End Penjaminan SEP

    // SEP
    public function pesertaByNoKartu(string $noka, string $tgl): array
    {
        return $this->hit("Peserta/nokartu/{$noka}/tglSEP/{$tgl}");
    }
    public function pesertaByNIK(string $nik, string $tgl): array
    {
        return $this->hit("Peserta/nik/{$nik}/tglSEP/{$tgl}");
    }
    public function sepByRujukan(string $rujuk): array
    {
        return $this->hit("Rujukan/lastsep/norujukan/{$rujuk}", 'form');
    }
    public function rujukanByNoKartu(string $noka): array
    {
        return $this->hit("Rujukan/Peserta/{$noka}");
    }
    public function rujukanByNoKartuRS(string $noka): array
    {
        return $this->hit("Rujukan/RS/Peserta/{$noka}");
    }
    public function rujukanByNoKartuMulti(string $noka): array
    {
        return $this->hit("Rujukan/List/Peserta/{$noka}");
    }
    public function rujukanByNoKartuMultiRS(string $noka): array
    {
        return $this->hit("Rujukan/RS/List/Peserta/{$noka}");
    }
    public function rujukanByRujukan(string $rujuk): array
    {
        return $this->hit("Rujukan/{$rujuk}");
    }
    public function rujukanByRujukanRS(string $rujuk): array
    {
        return $this->hit("Rujukan/RS/{$rujuk}");
    }
    public function sepInternal(string $sep): array
    {
        return $this->hit("SEP/Internal/{$sep}", 'form');
    }
    public function sepCount(int $jenis, string $rujuk): array
    {
        return $this->hit("Rujukan/JumlahSEP/{$jenis}/{$rujuk}", 'form');
    }
    public function sepBySep(string $sep): array
    {
        return $this->hit("SEP/{$sep}", 'form');
    }
    public function createSep(array $request): array
    {
        return $this->hit(
            "SEP/2.0/insert",
            'form',
            'POST',
            ['request' => ['t_sep' => $request]]
        );
    }
    public function updateSep(array $request): array
    {
        return $this->hit(
            "SEP/2.0/update",
            'form',
            'PUT',
            ['request' => ['t_sep' => $request]]
        );
    }
    public function deleteSep(array $request): array
    {
        return $this->hit(
            "SEP/2.0/delete",
            'form',
            'DELETE',
            ['request' => ['t_sep' => $request]]
        );
    }
    // End SEP
}
