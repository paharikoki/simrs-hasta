<?php
namespace App\Libraries;

use App\Models\Mapp;


class Laplicare
{
    private $cons_id,$secretKey,$userKey ,$base_url,$kodeppk;

    public function __construct()
    {
        $mapp   = new Mapp();
        $bridge = $mapp->qbridging(0, " AND NAMA='APLICARE'")->getRowArray();
        
        $this->cons_id    = trim($bridge['USERNAME']);
        $this->secretKey = trim($bridge['PASSWD']);
        $this->userKey   = trim($bridge['TOKEN_KEY']);
        $this->base_url   = trim($bridge['URL_REST']);
        $this->kodeppk   = '0187R018';
        
        
    }

   public function buildHeaders(string $contentType): array
    {
          date_default_timezone_set('UTC');
          //date_default_timezone_set('Asia/Jakarta');
       $timestamp = strval(time()-strtotime('1970-01-01 00:00:00'));
       //$timestamp = (string) time();
  
        $signature = base64_encode(
                hash_hmac('sha256', $this->cons_id."&".$timestamp, $this->secretKey, true)
            );

        return [
            'timestamp' => $timestamp,
            'headers' => [
                "X-cons-id: {$this->cons_id}",
                "X-timestamp: {$timestamp}",
                "X-signature: {$signature}",
                "user_key: " . $this->userKey,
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

        $url = "{$this->base_url}{$endpoint}";

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_TIMEOUT => 10, 
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
            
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

            $response = $resData['response'];
           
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
    public function refKelas():array
    {
        return $this->hit("ref/kelas",'json','GET');
    }
    public function updateBed(array $data): array
    {
        return $this->hit("bed/update/".$this->kodeppk,'json','POST',$data);
    }


    public function addBed(array $data): array
{
    return $this->hit("bed/create/".$this->kodeppk,'json','POST',$data);
}
    public function readBed(int $start, int $limit): array
    {
        return $this->hit("bed/read/".$this->kodeppk.'/{$start}/{$limit}','json','GET');
    }

    public function deleteBed(array $data): array
    {
        return $this->hit("bed/delete/".$this->kodeppk,'json','POST',$data);
    }

}