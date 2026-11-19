<?php
namespace App\Libraries;

use App\Libraries\Decrypt;
use App\Models\Mapp;

class Lbridgeapol
{
    protected $decrypt, $consId, $secretKey, $userKey, $baseUrl, $service;

    public function __construct()
    {
        $mapp   = new Mapp();
        $bridge = $mapp->qbridging(0, " AND NAMA='APOL_DEV'")->getRowArray();
        
        $this->consId    = $bridge['USERNAME'];
        $this->secretKey = $bridge['PASSWD'];
        $this->userKey   = $bridge['TOKEN_KEY'];
        $this->baseUrl   = rtrim($bridge['URL_REST'], '/');
        // $this->service   = "apotek-rest";
        $this->service   = "apotek-rest-dev";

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

        // Gateway APOL menolak Content-Type application/json, tapi body tetap harus JSON.
        $contentType = 'application/x-www-form-urlencoded';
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

        return $this->requestResponse($resCurl, $timestamp, $httpCode, $duration, $curlError, $curlErrno);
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
    private function requestResponse($resCurl, $timestamp, $httpCode, $duration, string $curlError = '', int $curlErrno = 0): array
    {
        return $this->parseResponse($resCurl, $timestamp, $httpCode, $duration, $curlError, $curlErrno);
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

            if (isset($resData['response']) && is_string($resData['response'])) {
                $response = $this->decrypt->decompress(
                    $this->decrypt->stringDecrypt($key, $resData['response'])
                );
            } else {
                $response = json_encode(['response' => $resData['response'] ?? null]);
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
    public function refDpho(): array
    {
        return $this->hit("referensi/dpho");
    }
    public function refPoli(string $parameter): array
    {
        return $this->hit("referensi/poli/" . rawurlencode($parameter));
    }
    public function refPpk(string $jenis, string $parameter): array
    {
        return $this->hit("referensi/ppk/{$jenis}/" . rawurlencode($parameter));
    }
    public function refSettingPpk(string $kode): array
    {
        return $this->hit("referensi/settingppk/read/" . rawurlencode($kode));
    }
    public function refSpesialistik(): array
    {
        return $this->hit("referensi/spesialistik");
    }
    public function refObat(int $kode, string $tglresep, string $filter): array
    {
        return $this->hit("referensi/obat/{$kode}/{$tglresep}/" . rawurlencode($filter));
    }

    // SEP
    public function sep(string $sep): array
    {
        return $this->hit("sep/{$sep}");
    }

    // Monitoring
    public function monitoringKlaim(int $bulan, int $tahun, int $jenisObat, int $status): array
    {
        return $this->hit("monitoring/klaim/{$bulan}/{$tahun}/{$jenisObat}/{$status}");
    }

    // PRB
    public function rekapPesertaPrb(int $tahun, int $bulan): array
    {
        return $this->hit("Prb/rekappeserta/tahun/{$tahun}/bulan/{$bulan}");
    }

    // Resep
    public function resepInsert(array $payload): array
    {
        return $this->hit('sjpresep/v3/insert', 'form', 'POST', $payload);
    }
    public function resepHapus(array $payload): array
    {
        return $this->hit('hapusresep', 'form', 'DELETE', $payload);
    }
    public function resepDaftar(array $payload): array
    {
        return $this->hit('daftarresep', 'form', 'POST', $payload);
    }

    // Obat
    public function nonracikInsert(array $payload) : array
    {
        return $this->hit('obatnonracikan/v3/insert', 'form', 'POST', $payload);
    }
    public function racikInsert(array $payload) : array
    {
        return $this->hit('obatracikan/v3/insert', 'form', 'POST', $payload);
    }
    public function stokObatUpdate(array $payload) : array
    {
        return $this->hit('UpdateStokObat/updatestok', 'form', 'POST', $payload);
    }

    // Pelayanan Obat
    public function pelayananObatDelete(array $payload) : array
    {
        return $this->hit('pelayanan/obat/hapus/', 'form', 'DELETE', $payload);
    }
    public function pelayananObatList(string $sep) : array
    {
        return $this->hit("obat/daftar/{$sep}");
    }
    public function pelayananObatHistory(string $tglAwal, string $tglAkhir, string $noka) : array
    {
        return $this->hit("riwayatobat/{$tglAwal}/{$tglAkhir}/{$noka}");
    }
}
