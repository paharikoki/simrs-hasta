<?php
namespace App\Libraries;

use App\Models\Mapp;
use Config\Services;

class Satusehat
{
    protected $orgId, $clientKey, $secretKey, $url, $auth, $base, $consent, $contentType, $formAuth, $timeOut, $token;

    public function __construct()
    {
        $mapp = new Mapp();
        $bridge = $mapp->qbridging(0, " AND NAMA='SATUSEHAT_DEV'")->getRowArray();
        $this->orgId = $bridge['USERNAME'];
		$this->clientKey = $bridge['PASSWD'];
		$this->secretKey = $bridge['TOKEN_KEY'];
		$this->url = $bridge['URL_REST'];
		$this->auth = "oauth2/v1/";
		$this->base = "fhir-r4/v1/";
		$this->consent = "consent/v1/";

        $this->formAuth = [
            'client_id' => $this->clientKey,
            'client_secret' => $this->secretKey,
        ];
        
        $this->timeOut = 20;
    }

    public function getOrgId()
    {
        return $this->orgId;
    }

    public function getToken()
    {
        $headers = [
            'Content-Type' => 'application/x-www-form-urlencoded',
        ];
        $url = $this->url . $this->auth;
        $client = Services::curlrequest([
            'baseURI' => $url,
            'timeout' => $this->timeOut,
        ]);
        $params = 'accesstoken?grant_type=client_credentials';
        try {
            $response = $client->post($params, [
                'headers'     => $headers,
                'form_params' => $this->formAuth,
            ]);
            $status_code   = $response->getStatusCode();
            $response_data = json_decode($response->getBody(), true);
            if ($status_code == 200) {
                $this->token = $response_data['access_token'] ?? '';
            } else {
                $this->token = '';
            }
            $result = [
                'status_code' => $status_code,
                'response'    => $response_data,
            ];
        } catch (\Exception $e) {
            $result = [
                'status_code' => 400,
                'response'    => ['message' => $e->getMessage()],
            ];
        }
        return $result;
    }

    public function sendRest(string $method, string $base_url_type, string $params, ?array $payload = null)
    {
        // pastikan sudah punya token
        if (empty($this->token)) {
            $tokenResponse = $this->getToken();
            if (!empty($tokenResponse['response']['access_token'])) {
                $this->token = $tokenResponse['response']['access_token'];
            } else {
                return [
                    'status_code' => 401,
                    'response' => ['message' => 'Unable to get access token'],
                ];
            }
        }
        // Tentukan base URL
        switch ($base_url_type) {
            case 'auth':
                $base_url = $this->url . $this->auth;
                break;
            case 'base':
                $base_url = $this->url . $this->base;
                break;
            default:
                $base_url = $this->url . $this->consent;
                break;
        }
        // Header
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->token,
        ];
        // Build HTTP client
        $client = Services::curlrequest([
            'baseURI' => $base_url,
            'timeout' => $this->timeOut,
        ]);
        // Options untuk request
        $options = [
            'headers' => $headers,
        ];
        if (!empty($payload)) {
            $options['json'] = $payload; // otomatis jadi Content-Type: application/json
        }
        try {
            $response = $client->request($method, $params, $options);
            $status_code = $response->getStatusCode();
            $response_data = json_decode($response->getBody(), true);
            $result = [
                'status_code' => $status_code,
                'response' => $response_data,
            ];
        } catch (\Exception $e) {
            $result = [
                'status_code' => 400,
                'response' => ['message' => $e->getMessage()],
            ];
        }
        return $result;
    }

    public function get(string $base_url_type, string $params)
    {
        return $this->sendRest('GET', $base_url_type, $params);
    }

    public function post(string $base_url_type, string $params, array $payload)
    {
        return $this->sendRest('POST', $base_url_type, $params, $payload);
    }

    public function put(string $base_url_type, string $params, array $payload)
    {
        return $this->sendRest('PUT', $base_url_type, $params, $payload);
    }

    public function patch(string $base_url_type, string $params, array $payload)
    {
        return $this->sendRest('PATCH', $base_url_type, $params, $payload);
    }
}