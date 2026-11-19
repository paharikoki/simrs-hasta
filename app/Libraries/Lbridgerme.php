<?php

namespace App\Libraries;

use App\Libraries\Decrypt;
use App\Models\Mapp;
// use Config\Services;
// use CodeIgniter\HTTP\ResponseInterface;

class Lbridgerme
{
    protected $decrypt, $consId, $secretKey, $userKey, $baseUrl, $service;

    public function __construct()
    {
        $mapp   = new Mapp();

        $bridge = $mapp->qbridging(0, " AND NAMA='RME_DEV'")->getRowArray();
        // $bridge = $mapp->qbridging(0, " AND NAMA='VCLAIM_DEV'")->getRowArray();

        $this->consId    = $bridge['USERNAME'];
        $this->secretKey = $bridge['PASSWD'];
        $this->userKey   = $bridge['TOKEN_KEY'];
        $this->baseUrl   = rtrim($bridge['URL_REST'], '/');
        // $this->service   = "erekammedis_dev";
        $this->kodeFaskes = '0187R018';

        $this->decrypt = new Decrypt();
    }

    private function buildHeaders(string $contentType): array
    {
        date_default_timezone_set('UTC');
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
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $duration = round((hrtime(true) - $startTime) / 1e9, 3);

        return $this->parseResponse($resCurl, $timestamp, $httpCode, $duration);
    }
    private function parseResponse($resCurl, $timestamp, $httpCode, $duration): array
    {
        if ($resCurl === false) {
            return [
                'response' => 'Curl Error',
                'code'     => null,
                'httpCode' => $httpCode,
                'duration' => $duration
            ];
        }

        $resData = json_decode($resCurl, true);

        $code = $resData['metaData']['code'] ?? null;

        if ($code == '200') {
            $key = $this->consId . $this->secretKey . $timestamp;

            $response = $this->decrypt->decompress(
                $this->decrypt->stringDecrypt($key, $resData['response'])
            );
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

    public function encrypt(string $data): string
    {
        $compressed = base64_encode(gzencode($data));

        $encrypt_key =  $this->consId . $this->secretKey . $this->kodeFaskes;
        $keyHash = hash('sha256', $encrypt_key, true);
        $iv      = substr($keyHash, 0, 16);

        return base64_encode(openssl_encrypt($compressed, 'AES-256-CBC', $keyHash, OPENSSL_RAW_DATA, $iv));
    }



    public function viewHeader()
    {
        return $this->buildHeaders('application/json; charset=utf-8');
    }

    public function refKelasRawat(): array
    {
        return $this->hit("referensi/kelasrawat");
    }

    public function insertMedicalRecord($data)
    {
        return $this->hit('eclaim/rekammedis/insert', 'text/plain', 'POST', $data);
    }

    public function dataKunjungan($tanggal)
    {
        return $this->hit('Monitoring/Kunjungan/Tanggal/' . $tanggal . '/JnsPelayanan/2');
    }
}
