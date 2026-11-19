<?php
namespace App\Libraries;

class Lbridgesatusehat
{
    protected $service;

    public function __construct()
    {
        $this->service = new Satusehat();
    }
    
    private function getPatientID($data) {
        $patient_id = '';
        if (!$data['ID_SATUSEHAT']) { // If IHS patient ID is undefined
            $params = 'Patient?identifier=https://fhir.kemkes.go.id/id/nik|' . $data['nik'];
            $result_get = $this->service->get('base', $params);
            if ($this->responseSuccess($result_get['status_code'])) {
                if ($result_get['response']['total'] > 0) {
                    $patient_id = $result_get['response']['entry'][0]['resource']['id'];
                } 
            }

            if ($patient_id) { // If IHS Patient ID is found then Update Data Pasien
                // update db
            } else { // Create New Patient
                // insert db
            }

        } else {
            $patient_id = $data['ID_SATUSEHAT'];
        }

        return $patient_id;
    }

    // s: Organization
    public function organization() {
        $result_data = array(); // sql result
        $data = array();
        $response_data = array();
        $data_updated = array();
        foreach ($result_data as $row) {
            if (!$row['ihs_org_id']) { // if Empty then Add New Organization
                $data = $this->newOrganization($row);
                $response_data = $this->postOrganization($data);
                if ($this->responseSuccess($response_data['status_code'])) {
                    $data_updated[] = "POST id: " . $data['system_id']." name: ".$data['data']['name']." success.";
                } else {
                    $data_updated[] = "POST id: " . $data['system_id']." name: ".$data['data']['name']." Failed. Message: " . $response_data['response']['message'];
                }
            } else { // Update Existing Organization
                $data = $this->newOrganization($row);
                $data['data']['id'] = $row['ihs_org_id'];
                $response_data = $this->putOrganization($data);
                if ($this->responseSuccess($response_data['status_code'])) {
                    $data_updated[] = "PUT id: " . $data['system_id']." name: ".$data['data']['name']." success.";
                } else {
                    $data_updated[] = "PUT id: " . $data['system_id']." name: ".$data['data']['name']." Failed. Message: " . $response_data['response']['message'];
                }
            }

        }

        if (!$data_updated) {
            $data_updated[] = 'Tidak ada data yang di-update';
        }

        $result['response'] = $data_updated;
        $result['status_code'] = 200;
        return $result;
    }
    private function addTelecom($system, $value) {
        $result = [
            'system' => $system,
            'value' => $value,
            'use' => 'work'
        ];
        return $result;
    }
    private function addIdentifier($use, $id) {
        $result['system'] = 'http://sys-ids.kemkes.go.id/organization/'. $this->service->getOrgId();
        $result['value'] = $id;
        $result['use'] = $use;
        return $result;
    }
    private function addAddress($data) {
        $result = [
            'use' => 'work',
            'type' => 'both',
            'line' => [
                $data['ihs_addr_line'],
            ],
            'city' => $data['ihs_addr_city'],
            'postalCode' => $data['ihs_addr_postal_code'],
            'country' => $data['ihs_addr_country'],
            'extension' => [
                [
                    'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode',
                    'extension' => [
                        [
                            'url' => 'province',
                            'valueCode' => $data['ihs_addr_ext_province'],
                        ],
                        [
                            'url' => 'city',
                            'valueCode' => $data['ihs_addr_ext_city'],
                        ],
                        [
                            'url' => 'district',
                            'valueCode' => $data['ihs_addr_ext_district'],
                        ],
                        [
                            'url' => 'village',
                            'valueCode' => $data['ihs_addr_ext_village'],
                        ],
                    ],
                ],
            ],
        ];
        return $result;
    }
    private function newOrganization($data) {
        $organization = array();
        // Get Telecom and Address
        $configs = $this->getConfigs(
            'ihs_tel_phone, ihs_tel_email, ihs_tel_url, ihs_addr_line, ihs_addr_city,
            ihs_addr_postal_code, ihs_addr_country, 
            ihs_addr_ext_province, ihs_addr_ext_city, ihs_addr_ext_district, ihs_addr_ext_village');
        $organization['resourceType'] = 'Organization';
        $organization['active'] = $data['is_active'];
        $organization['identifier'][] = $this->addIdentifier('official', $data['org_code']);
        $organization['type'][] = [
            'coding' => [
                [
                    'system' => 'http://terminology.hl7.org/CodeSystem/organization-type',
                    'code' => 'dept',
                    'display' => 'Hospital Department',
                ],
            ]
        ];
        $organization['name'] = $data['org_name'];
        if ($data['tel_is_equal_root']) {
            $organization['telecom'][] = $this->addTelecom('phone', $configs['ihs_tel_phone']);
            $organization['telecom'][] = $this->addTelecom('email', $configs['ihs_tel_email']);
            $organization['telecom'][] = $this->addTelecom('url', $configs['ihs_tel_url']);          
        } else {
            $organization['telecom'][] = $this->addTelecom($organization, 'phone', $data['tel_phone']);
            $organization['telecom'][] = $this->addTelecom($organization, 'email', $data['tel_email']);
            $organization['telecom'][] = $this->addTelecom($organization, 'url', $data['tel_url']);          
        }
        if ($data['addr_is_equal_root']) {
            $organization['address'][] = $this->addAddress($configs);
        } else {
            $addr = array(
                'ihs_addr_line' => $data['addr_line'],
                'ihs_addr_city' => $data['addr_city'],
                'ihs_addr_postal_code' => $data['addr_postal_code'],
                'ihs_addr_country' => $data['addr_country'],
                'ihs_addr_ext_province' => $data['addr_ext_province'],
                'ihs_addr_ext_city' => $data['addr_ext_city'],
                'ihs_addr_ext_district' => $data['addr_ext_district'],
                'ihs_addr_ext_village' => $data['addr_ext_village']
            );
            $organization['address'][] = $this->addAddress($addr);
        }
        // Get Parent IHS Org ID
        if ($data['part_of'] == 0) {
            $parent_ihs_org_id = $this->service->getOrgId();
        } else {
            $sql = "SELECT ihs_org_id FROM ihs.m_organization WHERE org_id=?";
            $parent_ihs_org_id = $this->getSQLValueByParams($sql, array($data['org_id']));
            if (!$parent_ihs_org_id) {
                $parent_ihs_org_id = $this->service->getOrgId();
            }
        }
        $organization['partOf']['reference'] = "Organization/$parent_ihs_org_id";
        $result['data'] = $organization;
        $result['system_id'] = $data['org_id'];
        return $result;
    }
    private function postOrganization($data) {
        $params = 'Organization';
        $result = $this->post('base', $params, $data['data']);
        if ($result['status_code'] == 201) {
            $response_data = $result['response'];
            // Update ihs_org_id 
            $sql = 
                "UPDATE ihs.m_organization SET ihs_org_id=?, ihs_date_sync=CURRENT_TIMESTAMP WHERE org_id=?";
            try {
                $this->conn->beginTransaction();
                $result_st = $this->execSQLByParams($sql, array($response_data['id'], $data['system_id']));
                if (!$result_st) {
                    throw new Exception('Update Organization Error.');
                }    
                $this->conn->commit(); 
            } catch (Exception $e) {
                if ($this->conn->inTransaction()) {
                    $this->conn->rollback();
                }
                $result['status_code'] = 500;
                $result['response']['message'] = $e->getMessage();
            }
        } 
        return $result;
    }
    private function putOrganization($data) {
        $params = 'Organization/'.$data['data']['id'];
        $result = $this->put('base', $params, $data['data']);
        if ($result['status_code'] == 200) {
            // Update ihs_org_id 
            $sql = 
                "UPDATE ihs.m_organization SET ihs_date_sync=CURRENT_TIMESTAMP WHERE org_id=?";
            try {
                $this->conn->beginTransaction();
                $result_st = $this->execSQLByParams($sql, array($data['system_id']));
                if (!$result_st) {
                    throw new Exception('Update Organization Error.');
                }    
                $this->conn->commit(); 
            } catch (Exception $e) {
                if ($this->conn->inTransaction()) {
                    $this->conn->rollback();
                }
                $result['status_code'] = 500;
                $result['response']['message'] = $e->getMessage();
            }
        } 
        return $result;
    }
    // e: Organization

    private function responseSuccess($status_code) {
        return ($status_code == 200 OR $status_code==201); 
    }
}