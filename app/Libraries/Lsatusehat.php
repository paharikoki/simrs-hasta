<?php

namespace App\Libraries;

use App\Models\Mapp;
use Config\Services;

class Lsatusehat
{
    protected $orgId, $clientKey, $secretKey, $url, $auth, $base, $consent, $contentType, $formAuth, $timeOut, $token;

    #region BASE_FUNCTION

    public function __construct()
    {
        $mapp = new Mapp();
        // $bridge = $mapp->qbridging(0, " AND NAMA='SATUSEHAT_DEV'")->getRowArray();
        $bridge = $mapp->qbridging(0, " AND NAMA='SATUSEHAT_LIVE'")->getRowArray();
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

    function getToken()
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

    function getTokenCache($reset = false)
    {
        $cache = \Config\Services::cache();
        $cacheKey  = 'token_satusehat';
        $data = $cache->get($cacheKey);

        if (!$data || $reset) {
            $data = $this->getToken();
            $data['updated'] = date('Y-m-d H:i:s');
            $cache->save($cacheKey, $data, 3600 * 12); // Cache selama 12 jam
        }
        return $data;
    }

    function requestUrl($url = '', $parameter = '', $method = '', $data = '')
    {
        $ch = curl_init($url .  $parameter);

        $token = '';
        $tokenResponse = $this->getTokenCache();
        if (!empty($tokenResponse['response']['access_token'])) {
            $token = $tokenResponse['response']['access_token'];
        } else {
            return '{"http_code" : "401", "response" : {"message" : "Unable to get access token"}}';
        }

        if ($method == 'POST') {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        }
        if ($method == 'PUT') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'accept: */*',
            'Content-Type:application/json',
            'Authorization: Bearer ' . $token,
        ));

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        // curl_close($ch);

        //return $result;
        return '{"http_code" : ' . $httpcode . ', "result":' . $result . '}';
    }

    public function request($parameter = '', $method = '', $data = '')
    {
        $url = $this->url . $this->base;
        return $this->requestUrl($url, $parameter, $method, $data);
    }

    public function requestKFA($parameter = '', $method = '', $data = '')
    {
        $url = $this->url . $this->base;
        return $this->requestUrl($url, $parameter, $method, $data);
    }

    function uuid()
    {
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex(random_bytes(16)), 4));
    }

    #endregion

    #region GET

    public function patient($nik)
    {
        $parameter = "Patient?identifier=https://fhir.kemkes.go.id/id/nik|" . $nik;
        return $this->request($parameter);
    }

    public function organization()
    {
        $parameter = "Organization?partof=" . $this->orgId;
        return $this->request($parameter);
    }

    public function location()
    {
        $parameter = "Location?organization=" . $this->orgId;
        return $this->request($parameter);
    }

    public function practitioner($nik)
    {
        $parameter = "Practitioner?identifier=https://fhir.kemkes.go.id/id/nik|" . $nik;
        return $this->request($parameter);
    }

    public function findKFA($kode = '', $keyword = '')
    {
        $parameter = '';
        if ($keyword != '') {
            $parameter = 'kfa-v2/products/all?page=1&size=100&product_type=farmasi&keyword=' . $keyword;
        } elseif ($kode != '') {
            $parameter = 'kfa-v2/products?identifier=kfa&code=' . $kode;
        }
        $url = $this->url . $parameter;
        return $this->requestUrl($url);
    }

    #endregion

    #region PART

    function partEncounter($data)
    {
        extract($data);
        if ($inap == 1) {
            $identifier = 'RI-' . $norawat;
            $classCode = 'IMP';
            $classDisplay = 'inpatient encounter';
        } elseif ($igd == 1) {
            $identifier = 'IGD-' . $norawat;
            $classCode = 'EMER';
            $classDisplay = 'emergency';
        } else {
            $identifier = 'RJ-' . $norawat;
            $classCode = 'AMB';
            $classDisplay = 'ambulatory';
        }
        $arr = [
            "resourceType" => "Encounter",
            "identifier" => [[
                "system" => "http://sys-ids.kemkes.go.id/encounter/" . $this->orgId,
                "value" => $identifier,
            ],],
            "status" => "arrived",
            "class" => [
                "system" => "http://terminology.hl7.org/CodeSystem/v3-ActCode",
                "code" => $classCode,
                "display" => $classDisplay,
            ],
            // "serviceType" => [
            //     "coding" => [
            //         "system" => "http://snomed.info.sct",    // http://terminology.hl7.org/CodeSystem/service-type
            //         "code" => "419192003",
            //         "display" => "Internal medicine"
            //     ]
            // ],
            "subject" => [
                "reference" => "Patient/" . $patientId,
                "display" => $patientName
            ],
            "participant" => [[
                "type" => [[
                    "coding" => [[
                        "system" => "http://terminology.hl7.org/CodeSystem/v3-ParticipationType",
                        "code" => "ATND",
                        "display" => "attender",
                    ],],
                ],],
                "individual" => [
                    "reference" => "Practitioner/" . $practitionerId,
                    "display" => $practitionerName,
                ],
            ],],
            "period" => [
                "start" => $masuk,
                // "end" => $keluar
            ],

            "location" => [[
                "location" => [
                    "reference" => "Location/" . $locationId,
                    "display" => $locationName,
                ],
                // "period" => ["start" => $masuk],
                // "extension" => [
                //     [
                //         "url" => "https://fhir.kemkes.go.id/r4/StructureDefinition/ServiceClass",
                //         "extension" => [
                //             [
                //                 "url" => "value",
                //                 "valueCodeableConcept" => [
                //                     "coding" => [[
                //                         "system" => "http://terminology.kemkes.go.id/CodeSystem/locationServiceClass-Outpatient",
                //                         "code" => "reguler",
                //                         "display" => "Kelas Reguler",
                //                     ],],
                //                 ],
                //             ],
                //             [
                //                 "url" => "upgradeClassIndicator",
                //                 "valueCodeableConcept" => [
                //                     "coding" => [
                //                         [
                //                             "system" => "http://terminology.kemkes.go.id/CodeSystem/locationUpgradeClass",
                //                             "code" => "kelas-tetap",
                //                             "display" => "Kelas Tetap Perawatan",
                //                         ],
                //                     ],
                //                 ],
                //             ],
                //         ],
                //     ],
                // ]
            ],],
            "statusHistory" => [],
            "serviceProvider" => ["reference" => "Organization/" . $this->orgId],
        ];

        if ($inap == 1) {
            $arr["statusHistory"] = [[
                "status" => "in-progress",
                "period" => ["start" => $masuk],
            ]];
            $arr["basedOn"] = [["reference" => "ServiceRequest/" . $serviceRequestId]];
        } else {
            $arr["statusHistory"] = [[
                "status" => "arrived",
                "period" => ["start" => $daftar],
            ]];
        }
        return $arr;
    }

    function partObservation($data, $vitalSigns)
    {
        extract($data);
        return [
            "resourceType" => "Observation",
            "status" => "final",
            "category" => [
                [
                    "coding" => [
                        [
                            "system" => "http://terminology.hl7.org/CodeSystem/observation-category",
                            "code" => "vital-signs",
                            "display" => "Vital Signs",
                        ],
                    ],
                ],
            ],
            "code" => [
                "coding" => [
                    [
                        "system" => "http://loinc.org",
                        "code" => $vitalSigns[0],
                        "display" => $vitalSigns[1],
                    ],
                ],
            ],
            "subject" => ["reference" => "Patient/" . $patientId],
            "encounter" => [
                "reference" => "urn:uuid:" . $encounterId,
                "display" => $vitalSigns[5],
            ],
            "effectiveDateTime" => $keluar,
            "issued" => $keluar,
            "performer" => [["reference" => "Practitioner/" . $practitionerId]],
            "valueQuantity" => [
                "value" => (float)$vitalSigns[2],
                "unit" => $vitalSigns[3],
                "system" => "http://unitsofmeasure.org",
                "code" => $vitalSigns[4],
            ],
        ];
    }

    function partAllergy($data)
    {
        extract($data);

        $mAlergi = [
            'ayam' => ['food', '226955001', 'Chicken - meat'],
            'ikan' => ['food', '735971005', 'Fish'],
            'debu' => ['environment', '128488006', 'House dust'],
            'udang' => ['food', '278840001', 'Shrimp'],
            'dingin' => ['environment', '256234008', 'Cold air'],
            'seafood' => ['food', '44027008', 'Seafood'],
        ];
        $stxt = strtolower($alergi);
        $category = $code = $display = "";
        if (preg_match('(ayam|ikan|debu|udang|dingin|seafood)', $stxt) === 1) {
            foreach ($mAlergi as $k => $v) {
                if (strpos($stxt, $k) !== false) {
                    $category = $v[0];
                    $code = $v[1];
                    $display = $v[2];
                    break;
                }
            }
        } else {
            return false;
        }
        if ($code == '') {
            return false;
        }

        $system = $category == 'medication' ? 'http://sys-ids.kemkes.go.id/kfa' : 'http://snomed.info/sct';

        return [
            "resourceType" => "AllergyIntolerance",
            "identifier" => [
                [
                    "system" => "http://sys-ids.kemkes.go.id/allergy/" . $this->orgId,
                    "use" => "official",
                    "value" => 'ALG-' . $norawat,
                ],
            ],
            "clinicalStatus" => [
                "coding" => [
                    [
                        "system" => "http://terminology.hl7.org/CodeSystem/allergyintolerance-clinical",
                        "code" => "active",
                        "display" => "Active",
                    ],
                ],
            ],
            "verificationStatus" => [
                "coding" => [
                    [
                        "system" => "http://terminology.hl7.org/CodeSystem/allergyintolerance-verification",
                        "code" => "confirmed",
                        "display" => "Confirmed",
                    ],
                ],
            ],
            "category" => [$category],
            "code" => [
                "coding" => [
                    [
                        "system" => $system,
                        "code" => $code,
                        "display" => $display,
                    ],
                ],
                "text" => $alergi,
            ],
            "patient" => [
                "reference" => "Patient/" . $patientId,
                "display" => $patientName
            ],
            "encounter" => ["reference" => "Encounter/" . $encounterId],
            "recordedDate" => $masuk,
            "recorder" => [
                "reference" => "Practitioner/" . $practitionerId,
                "display" => $practitionerName,
            ],
        ];
    }

    function partDiagnosis($data)
    {
        extract($data);
        return [
            "resourceType" => "Condition",
            "clinicalStatus" => [
                "coding" => [
                    [
                        "system" => "http://terminology.hl7.org/CodeSystem/condition-clinical",
                        "code" => "active",
                        "display" => "Active",
                    ],
                ],
            ],
            "category" => [
                [
                    "coding" => [
                        [
                            "system" => "http://terminology.hl7.org/CodeSystem/condition-category",
                            "code" => "encounter-diagnosis",
                            "display" => "Encounter Diagnosis",
                        ],
                    ],
                ],
            ],
            "code" => [
                "coding" => [
                    [
                        "system" => "http://hl7.org/fhir/sid/icd-10",
                        "code" => $code,
                        "display" => $display,
                    ],
                    // [
                    //     "system" => "http://snomed.info/sct",
                    //     "code" => "20927009",
                    //     "display" => "Dengue hemorrhagic fever",
                    // ],
                ],
                // "text" => "Diagnosis primer Demam Berdarah (DHF)",
            ],
            "subject" => [
                "reference" => "Patient/" . $patientId,
                "display" => $patientName,
            ],
            "encounter" => ["reference" => "Encounter/" . $encounterId],
            "onsetDateTime" => $masuk,
            "recordedDate" => $masuk,
            // "stage" => [
            //     [
            //         "assessment" => [
            //             ["reference" => "ClinicalImpression/{{Rasional_Klinis}}"],
            //         ],
            //     ],
            // ],
        ];
    }

    function partProcedure($data)
    {
        extract($data);
        return [
            "resourceType" => "Procedure",
            "status" => "completed",
            "category" => [
                "coding" => [
                    [
                        "system" => "http://snomed.info/sct",
                        "code" => "103693007",
                        "display" => "Diagnostic procedure",
                    ],
                ],
                "text" => "Prosedur diagnostik",
            ],
            "code" => [
                "coding" => [
                    [
                        "system" => "http://hl7.org/fhir/sid/icd-9-cm",
                        "code" => $code,
                        "display" => $display,
                    ],
                    // [
                    //     "system" => "http://snomed.info/sct",
                    //     "code" => "792805006",
                    //     "display" => "Fasting",
                    // ],
                ],
            ],
            "subject" => [
                "reference" => "Patient/" . $patientId,
                "display" => $patientName,
            ],
            "encounter" => ["reference" => "Encounter/" . $encounterId],
            "performedPeriod" => [
                "start" =>  $masuk,
                "end" => $masuk,
            ],
            "performer" => [
                [
                    "actor" => [
                        "reference" => "Practitioner/" . $practitionerId,
                        "display" => $practitionerName,
                    ],
                ],
            ],
            // "note" => [["text" => "Tidak puasa sebelum pemeriksaan radiologi"]],
        ];
    }

    function partClinicalImpression($data)
    {
        extract($data);
        $arr_prognosis = [
            'Baik' => ['170968001', 'Prognosis good', 'PR000001', 'Prognosis baik'],
            'Cenderung Baik' => ['65872000', 'Fair prognosis', 'PR000002', 'Prognosis dubia et bonam / cenderung baik'],
            'Cenderung Tidak Baik' => ['67334001', 'Guarded prognosis', 'PR000003', 'Prognosis dubia et malam / cenderung tidak baik'],
            'Tidak Baik' => ['170969009', 'Prognosis bad', 'PR000004', 'Prognosis tidak baik']
        ];

        $prognosis_code = $arr_prognosis[$prognosis][0];
        $prognosis_display = $arr_prognosis[$prognosis][1];
        $prognosis_summary = 'Prognosis ' . $diagnosis_code . ' : ' . $prognosis_display;

        return [
            "resourceType" => "ClinicalImpression",
            "identifier" => [
                [
                    "system" => "http://sys-ids.kemkes.go.id/clinicalimpression/" . $this->orgId,
                    "use" => "official",
                    "value" => 'CI-' . $norawat,
                ],
            ],
            "status" => "completed",
            // "description" => "Bapak Budi Santoso terdiagnosa TB, dan tidak menunjukkan adanya resistensi obat",
            "subject" => [
                "reference" => "Patient/" . $patientId,
                "display" => $patientName
            ],
            "encounter" => [
                "reference" => "Encounter/" . $encounterId,
                // "display" => "Kunjungan Budi Santoso di hari Selasa, 14 Juni 2022",
            ],
            "effectiveDateTime" => $masuk,
            "date" => $masuk,
            "assessor" => ["reference" => "Practitioner/" . $practitionerId],
            "problem" => [
                ["reference" => "Condition/" . $conditionId],
            ],
            // "investigation" => [
            //     [
            //         "code" => ["text" => "Pemeriksaan Sputum BTA"],
            //         "item" => [
            //             [
            //                 "reference" =>
            //                 "DiagnosticReport/a0fa6244-7638-43ba-bbc2-2af954761540",
            //             ],
            //             [
            //                 "reference" =>
            //                 "Observation/56819f05-28b9-43c2-b0d1-3785768aa886",
            //             ],
            //         ],
            //     ],
            // ],
            "summary" => $prognosis_summary,
            "finding" => [
                [
                    "itemCodeableConcept" => [
                        "coding" => [
                            [
                                "system" => "http://hl7.org/fhir/sid/icd-10",
                                "code" => $diagnosis_code,
                                "display" => $diagnosis_display,
                            ],
                        ],
                    ],
                    "itemReference" => [
                        "reference" => "Condition/" . $conditionId,
                    ],
                ],
            ],
            "prognosisCodeableConcept" => [
                [
                    "coding" => [
                        [
                            "system" => "http://snomed.info/sct",
                            "code" => $prognosis_code,
                            "display" => $prognosis_display,
                        ],
                    ],
                ],
            ],
        ];
    }

    function partMedicationStatement($data) // 24-06-2026
    {
        extract($data);
        return [
            "resourceType" => "MedicationStatement",
            "contained" => [
                [
                    "code" => [
                        "coding" => [[
                            "code" => $obat_code,
                            "display" => $obat_display,
                            "system" => "http://sys-ids.kemkes.go.id/kfa",
                        ],],
                    ],
                    "extension" => [
                        [
                            "url" => "https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType",
                            "valueCodeableConcept" => [
                                "coding" => [
                                    [
                                        "system" => "http://terminology.kemkes.go.id/CodeSystem/medication-type",
                                        "code" => $jenis_code,
                                        "display" => $jenis_display,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    "form" => [
                        "coding" => [
                            [
                                "system" => "http://terminology.kemkes.go.id/CodeSystem/medication-form",
                                "code" => $bentuk_code,
                                "display" => $bentuk_display,
                            ],
                        ],
                    ],
                    "id" => "2024070141486-med001",
                    "identifier" => [
                        [
                            "system" => "http://sys-ids.kemkes.go.id/medication/" . $this->orgId,
                            "use" => "official",
                            "value" => "2024070141486-med001",
                        ],
                    ],
                    "ingredient" => [
                        [
                            "isActive" => true,
                            "itemCodeableConcept" => [
                                "coding" => [
                                    [
                                        "system" => "http://sys-ids.kemkes.go.id/kfa",
                                        "code" => $bahan_code,
                                        "display" => $bahan_display,
                                    ],
                                ],
                            ],
                            "strength" => [
                                "denominator" => [
                                    "code" => $den_code,
                                    "system" => $den_system,
                                    "unit" => $den_unit,
                                    "value" => (float)$den_value,
                                ],
                                "numerator" => [
                                    "code" => $num_code,
                                    "system" => $num_system,
                                    "value" => (float)$num_value,
                                ],
                            ],
                        ],
                    ],
                    // "batch" => [
                    //     "lotNumber" => "",
                    //     "expirationDate" => "2025-07-28",
                    // ],
                    "meta" => [
                        "profile" => [
                            "https://fhir.kemkes.go.id/r4/StructureDefinition/Medication",
                        ],
                    ],
                    "resourceType" => "Medication",
                    "status" => "active",
                ],
            ],
            "status" => "completed",
            "category" => [
                "coding" => [
                    [
                        "system" => "http://terminology.hl7.org/CodeSystem/medication-statement-category",
                        "code" => "community",
                        "display" => "Community",
                    ],
                ],
            ],
            "medicationReference" => [
                "reference" => "#2024070141486-med001",
                "display" => $obat_display,
            ],
            "subject" => [
                "reference" => "Patient/" . $patientId,
                "display" => $patientName,
            ],
            // "dosage" => [
            //     [
            //         "text" => "Parasetamol 500 mg diminum 3x sehari",
            //         "timing" => [
            //             "repeat" => [
            //                 "frequency" => 3,
            //                 "period" => 1,
            //                 "periodUnit" => "d",
            //             ],
            //         ],
            //     ],
            // ],
            "effectiveDateTime" => $selesai, // dibawa pulang
            // "dateAsserted" => "2023-06-04T05:40:00+00:00",
            "informationSource" => [
                "reference" => "Patient/" . $patientId,
                "display" => $patientName,
            ],
            "context" => ["reference" => "Encounter/" . $encounterId],
        ];
    }

    #endregion

    #region POST

    public function encounter($data, $cek = false)
    {
        extract($data);

        $encounterId = $this->uuid();
        $data['encounterId'] = $encounterId;

        $arrVitalSigns = [
            ['8867-4', 'Heart rate', $nadi, 'beats/minute', '/min', 'Pemeriksaan Fisik Denyut Nadi / Detak Jantung'],
            ['9279-1', 'Respiratory rate', $pernafasan, 'breaths/minute', '/min', 'Pemeriksaan Fisik Pernafasan'],
            ['8480-6', 'Systolic blood pressure', $sistolik, 'mm[Hg]', 'mm[Hg]', 'Pemeriksaan Fisik Tekanan Darah Sistolik'],
            ['8462-4', 'Diastolic blood pressure', $diastolik, 'mm[Hg]', 'mm[Hg]', 'Pemeriksaan Fisik Tekanan Darah Diastolik'],
            ['8310-5', 'Body temperature', $suhu, 'C', 'Cel', 'Pemeriksaan Fisik Suhu Tubuh']
        ];

        $entry = [];
        array_push($entry, [
            "fullUrl" => "urn:uuid:" . $encounterId,
            "resource" => $this->partEncounter($data),
            "request" => ["method" => "POST", "url" => "Encounter"],
        ]);

        for ($x = 0; $x <= 4; $x++) {
            if ((float)$arrVitalSigns[$x][2] > 0) {
                array_push($entry, [
                    "fullUrl" => "urn:uuid:" . $this->uuid(),
                    "resource" => $this->partObservation($data, $arrVitalSigns[$x]),
                    "request" => ["method" => "POST", "url" => "Observation"],
                ]);
            }
        }

        if ($alergi != '') {
            $resourceAllergy =  $this->partAllergy($data);
            if (!empty($resourceAllergy)) {
                array_push($entry, [
                    "fullUrl" => "urn:uuid:" . $this->uuid(),
                    "resource" => $this->partAllergy($data),
                    "request" => ["method" => "POST", "url" => "AllergyIntolerance"],
                ]);
            }
        }

        $bundle = [
            "resourceType" => "Bundle",
            "type" => "transaction",
            "entry" => $entry
        ];

        if ($cek) {
            return json_encode($bundle);
        } else {
            return $this->request('', 'POST', json_encode($bundle));
        }
    }

    public function medication($data, $cek = false)
    {
        extract($data);

        $entry = [];
        foreach ($medication as $row) {
            // $dataMed = array_merge($val, [
            //     'idxdaftar' => $idxdaftar,
            //     'norawat' => $norawat,
            //     'encounterId' => $encounterId,
            //     'masuk' => $data['masuk'],
            //     'patientId' => $patientId,
            //     'patientName' => $patientName,
            //     'practitionerId' => $practitionerId,
            //     'practitionerName' => $practitionerName,
            // ]);
            extract($row);

            // $noresep = 'R' . $norawat;
            // $noresep_item = $noresep . '-' . $kode_obat;

            $medicationId = $this->uuid();
            $medicationRequestId = $this->uuid();

            $medication =  [
                "resourceType" => "Medication",
                "meta" => [
                    "profile" => [
                        "https://fhir.kemkes.go.id/r4/StructureDefinition/Medication",
                    ],
                ],
                "extension" => [
                    [
                        "url" => "https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType",
                        "valueCodeableConcept" => [
                            "coding" => [
                                [
                                    "system" => "http://terminology.kemkes.go.id/CodeSystem/medication-type",
                                    "code" =>  $jenis_code,
                                    "display" => $jenis_display,
                                ],
                            ],
                        ],
                    ],
                ],
                "identifier" => [
                    [
                        "use" => "official",
                        "system" => "http://sys-ids.kemkes.go.id/medication/" . $this->orgId,
                        "value" => 'MED-' . $noresep . '-' . $kode_obat,
                    ],
                ],
                "code" => [
                    "coding" => [
                        [
                            "system" => "http://sys-ids.kemkes.go.id/kfa",
                            "code" => $obat_code,
                            "display" => $obat_display,
                        ],
                    ],
                ],
                "status" => "active",
                // "manufacturer" => ["reference" => "Organization/900001"],
                "form" => [
                    "coding" => [
                        [
                            "system" => "http://terminology.kemkes.go.id/CodeSystem/medication-form",
                            "code" => $bentuk_code,
                            "display" => $bentuk_display,
                        ],
                    ],
                ],
                "ingredient" => [
                    [
                        "itemCodeableConcept" => [
                            "coding" => [
                                [
                                    "system" => "http://sys-ids.kemkes.go.id/kfa",
                                    "code" => $bahan_code,
                                    "display" => $bahan_display,
                                ],
                            ],
                        ],
                        "isActive" => true,
                        "strength" => [
                            "numerator" => [
                                "system" => $num_system,
                                "value" => (float)$num_value,
                                "code" => $num_code,
                            ],
                            "denominator" => [
                                "value" => (float)$den_value,
                                "unit" => $den_unit,
                                "system" => $den_system,
                                "code" => $den_code,
                            ],
                        ],
                    ],
                ],
            ];

            $request = [
                "resourceType" => "MedicationRequest",
                "identifier" => [
                    [
                        "system" => "http://sys-ids.kemkes.go.id/prescription/" . $this->orgId,
                        "use" => "official",
                        "value" => 'M.REQ-' . $noresep,
                    ],
                    [
                        "system" => "http://sys-ids.kemkes.go.id/prescription-item/" . $this->orgId,
                        "use" => "official",
                        "value" => 'M.REQ-' . $noresep . '-' . $kode_obat,
                    ],
                ],
                "status" => "completed",
                "intent" => "order",
                "category" => [
                    [
                        "coding" => [
                            [
                                "system" => "http://terminology.hl7.org/CodeSystem/medicationrequest-category",
                                "code" => $category_code,
                                "display" => $category_display,
                            ],
                        ],
                    ],
                ],
                "priority" => "routine",
                "medicationReference" => [
                    "reference" =>  "Medication/" . $medicationId,
                    "display" => $obat_display,
                ],
                "subject" => [
                    "reference" => "Patient/" . $patientId,
                    "display" => $patientName,
                ],
                "encounter" => ["reference" => "Encounter/" . $encounterId],
                "authoredOn" => $mulai,
                "requester" => [
                    "reference" => "Practitioner/" . $practitionerId,
                    "display" => $practitionerName,
                ],
                // "reasonReference" => [
                //     ["reference" => "Condition/{{Keluhan_002}}", "display" => "Demam"],
                // ],
                "dosageInstruction" => [
                    [
                        "sequence" => 1,
                        "text" => $signa,
                        // "additionalInstruction" => [
                        //     [
                        //         "coding" => [
                        //             [
                        //                 "system" => "http://snomed.info/sct",
                        //                 "code" => "418850000",
                        //                 "display" => "Contains aspirin and paracetamol. Do not take with any other paracetamol products",
                        //             ],
                        //         ],
                        //     ],
                        // ],
                        // "patientInstruction" => "Diminum 3x sehari jika Demam, jangan diminum bersamaan dengan produk paracetamol lainnya",
                        // "timing" => [
                        //     "repeat" => [
                        //         "frequency" => 1,
                        //         "period" => 8,
                        //         "periodUnit" => "h",
                        //         "when" => ["PC"],
                        //     ],
                        // ],
                        "route" => [
                            "coding" => [
                                [
                                    "system" => "http://www.whocc.no/atc",
                                    "code" => $route_code,
                                    "display" => $route_display,
                                ],
                            ],
                        ],
                        "doseAndRate" => [
                            [
                                "type" => [
                                    "coding" => [
                                        [
                                            "system" => "http://terminology.hl7.org/CodeSystem/dose-rate-type",
                                            "code" => "ordered",
                                            "display" => "Ordered",
                                        ],
                                    ],
                                ],
                                "doseQuantity" => [
                                    "value" => (float)$jumlah_dosis,
                                    "unit" => $den_unit,
                                    "system" => $den_system,
                                    "code" => $den_code,
                                ],
                            ],
                        ],
                    ],
                ],
                "dispenseRequest" => [
                    "dispenseInterval" => [
                        "value" => 1,
                        "unit" => "days",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "d",
                    ],
                    "validityPeriod" => [
                        "start" => $mulai,
                        "end" => $selesai,
                    ],
                    "numberOfRepeatsAllowed" => 0,
                    "quantity" => [
                        "value" => (float)$quantity,
                        "unit" => $den_unit,
                        "system" => $den_system,
                        "code" => $den_code,
                    ],
                    "expectedSupplyDuration" => [
                        "value" => (float)$jumlah_hari,
                        "unit" => "days",
                        "system" => "http://unitsofmeasure.org",
                        "code" => "d",
                    ],
                    "performer" => ["reference" => "Organization/" . $this->orgId],
                ],
            ];

            $dispense = [
                "resourceType" => "MedicationDispense",
                "identifier" => [
                    [
                        "use" => "official",
                        "system" => "http://sys-ids.kemkes.go.id/prescription/" . $this->orgId,
                        "value" =>  'M.DIS-' . $noresep,
                    ],
                    [
                        "use" => "official",
                        "system" =>
                        "http://sys-ids.kemkes.go.id/prescription-item/" . $this->orgId,
                        "value" => 'M.DIS-' . $noresep . '-' . $kode_obat,
                    ],
                ],
                "status" => "completed",
                "category" => [
                    "coding" => [
                        [
                            "system" => "http://terminology.hl7.org/fhir/CodeSystem/medicationdispense-category",
                            "code" => $category_code,
                            "display" => $category_display,
                        ],
                    ],
                ],
                "medicationReference" => [
                    "reference" => "Medication/" . $medicationId,
                    "display" => $obat_display,
                ],
                "subject" => [
                    "reference" => "Patient/" . $patientId,
                    "display" => $patientName,
                ],
                "context" => ["reference" => "Encounter/" . $encounterId],
                "performer" => [
                    [
                        "actor" => [
                            "reference" => "Practitioner/" . $apotekerId,
                            "display" => $apotekerName,
                        ],
                    ],
                ],
                "location" => [
                    "reference" => "Location/" . $locationId,
                    "display" => $locationName,
                ],
                "authorizingPrescription" => [
                    ["reference" =>  "MedicationRequest/" . $medicationRequestId],
                ],
                "quantity" => [
                    "value" => (float)$quantity,
                    "system" => $den_system,
                    "code" => $den_code,
                ],
                "daysSupply" => [
                    "value" => (float)$jumlah_hari,
                    "unit" => "Day",
                    "system" => "http://unitsofmeasure.org",
                    "code" => "d",
                ],
                "whenPrepared" => $selesai,
                "whenHandedOver" => $selesai,
                "dosageInstruction" => [
                    [
                        "sequence" => 1,
                        // "additionalInstruction" => [
                        //     [
                        //         "coding" => [
                        //             [
                        //                 "system" => "http://snomed.info/sct",
                        //                 "code" => "418577003",
                        //                 "display" =>
                        //                 "Take at regular intervals. Complete the prescribed course unless otherwise directed",
                        //             ],
                        //         ],
                        //     ],
                        // ],
                        // "patientInstruction" => "4 tablet perhari, diminum setiap hari tanpa jeda sampai prose pengobatan berakhir",
                        // "timing" => [
                        //     "repeat" => [
                        //         "frequency" => 1,
                        //         "period" => 1,
                        //         "periodUnit" => "d",
                        //     ],
                        // ],
                        "doseAndRate" => [
                            [
                                "type" => [
                                    "coding" => [
                                        [
                                            "system" =>
                                            "http://terminology.hl7.org/CodeSystem/dose-rate-type",
                                            "code" => "ordered",
                                            "display" => "Ordered",
                                        ],
                                    ],
                                ],
                                "doseQuantity" => [
                                    "value" => (float)$jumlah_dosis,
                                    "unit" => $den_unit,
                                    "system" => $den_system,
                                    "code" => $den_code,
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            $answer = ["1.1", "1.2", "1.3", "1.4", "2.1", "2.2", "2.3", "2.4", "3.1", "3.2", "3.3", "3.4", "3.5"];
            foreach ($answer as $val) {
                $answer[$val] = [["valueCoding" => [
                    "system" => "http://terminology.kemkes.go.id/CodeSystem/clinical-term",
                    "code" => "OV000052",
                    "display" => "Sesuai"
                ]]];
            }

            $questionnaire = [
                "resourceType" => "QuestionnaireResponse",
                "questionnaire" => "https://fhir.kemkes.go.id/Questionnaire/Q0007",
                "status" => "completed",
                "subject" => [
                    "reference" => "Patient/" . $patientId,
                    "display" => $patientName,
                ],
                "encounter" => ["reference" => "Encounter/" . $encounterId],
                "authored" => $selesai,
                "author" => [
                    "reference" => "Practitioner/" . $apotekerId,
                    "display" => $apotekerName,
                ],
                "source" => ["reference" => "Patient/" . $patientId],
                "item" => [
                    [
                        "linkId" => "1", "text" => "Persyaratan Administrasi",
                        "item" => [
                            ["linkId" => "1.1", "text" => "Apakah nama, umur, jenis kelamin, berat badan dan tinggi badan pasien sudah sesuai?", "answer" => $answer["1.1"]],
                            ["linkId" => "1.2", "text" => "Apakah nama, nomor ijin, alamat dan paraf dokter sudah sesuai?", "answer" => $answer["1.2"]],
                            ["linkId" => "1.3", "text" => "Apakah tanggal resep sudah sesuai?", "answer" => $answer["1.3"]],
                            ["linkId" => "1.4", "text" => "Apakah ruangan/unit asal resep sudah sesuai?", "answer" => $answer["1.4"]],
                        ],
                    ],
                    // [
                    //     "linkId" => "2", "text" => "Persyaratan Farmasetik",
                    //     "item" => [
                    //         ["linkId" => "2.1", "text" => "Apakah nama obat, bentuk dan kekuatan sediaan sudah sesuai?", "answer" => $answer["2.1"]],
                    //         ["linkId" => "2.2", "text" => "Apakah dosis dan jumlah obat sudah sesuai?", "answer" => $answer["2.2"]],
                    //         ["linkId" => "2.3", "text" => "Apakah stabilitas obat sudah sesuai?", "answer" => $answer["2.3"]],
                    //         ["linkId" => "2.4", "text" => "Apakah aturan dan cara penggunaan obat sudah sesuai?", "answer" => $answer["2.4"]],
                    //     ],
                    // ],
                    // [
                    //     "linkId" => "3", "text" => "Persyaratan Klinis",
                    //     "item" => [
                    //         ["linkId" => "3.1", "text" => "Apakah ketepatan indikasi, dosis, dan waktu penggunaan obat sudah sesuai?", "answer" => $answer["3.1"]],
                    //         ["linkId" => "3.2", "text" => "Apakah terdapat duplikasi pengobatan?", "answer" => [["valueBoolean" => false]]],
                    //         ["linkId" => "3.3", "text" => "Apakah terdapat alergi dan reaksi obat yang tidak dikehendaki (ROTD)?", "answer" => [["valueBoolean" => false]]],
                    //         ["linkId" => "3.4", "text" => "Apakah terdapat kontraindikasi pengobatan?", "answer" => [["valueBoolean" => false]]],
                    //         ["linkId" => "3.5", "text" => "Apakah terdapat dampak interaksi obat?", "answer" => [["valueBoolean" => false]]],
                    //     ],
                    // ],
                    [
                        "linkId" => "4", "text" => "Resep yang dilakukan pengkajian resep",
                        "answer" => [["valueReference" => ["reference" => "MedicationRequest/" . $medicationRequestId]]],
                    ],
                ],
            ];

            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $medicationId,
                "resource" => $medication,
                "request" => ["method" => "POST", "url" => "Medication"],
            ]);
            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $medicationRequestId,
                "resource" => $request,
                "request" => ["method" => "POST", "url" => "MedicationRequest"],
            ]);
            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $this->uuid(),
                "resource" => $dispense,
                "request" => ["method" => "POST", "url" => "MedicationDispense"],
            ]);
            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $this->uuid(),
                "resource" => $questionnaire,
                "request" => ["method" => "POST", "url" => "QuestionnaireResponse"],
            ]);
        }

        $bundle = [
            "resourceType" => "Bundle",
            "type" => "transaction",
            "entry" => $entry
        ];
        if ($cek) {
            return json_encode($bundle);
        } else {
            return $this->request('', 'POST', json_encode($bundle));
        }
    }

    public function laboratorium($data, $cek = false)
    {
        extract($data);
        $entry = [];
        $urut = 1;
        foreach ($laborat as $row) {
            extract($row);
            $serviceRequestId = $this->uuid();
            $specimenId = $this->uuid();
            $observationId = $this->uuid();

            $serviceRequest = [
                "resourceType" => "ServiceRequest",
                "identifier" => [
                    [
                        "system" => "http://sys-ids.kemkes.go.id/servicerequest/" . $this->orgId,
                        "value" => 'LAB.REQ-' . $norawat . '-' . $urut,
                    ],
                ],
                "status" => "active",
                "intent" => "original-order",
                "priority" => "routine",
                "category" => [
                    [
                        "coding" => [
                            [
                                "system" => "http://snomed.info/sct",
                                "code" => "108252007",
                                "display" => "Laboratory procedure",
                            ],
                        ],
                    ],
                ],
                "code" => [
                    "coding" => [
                        [
                            "system" => "http://loinc.org",
                            "code" => $loinc_code,
                            "display" => $loinc_display,
                        ],
                        // [
                        //     "system" => "http://terminology.kemkes.go.id/CodeSystem/kptl",
                        //     "code" => "30484",
                        //     "display" => "ELEKTROLIT DARAH (NA, K, CL)",
                        // ],
                    ],
                    "text" => $nama_pemeriksaan,
                ],
                "subject" => ["reference" => "Patient/" . $patientId],
                "encounter" => ["reference" => "Encounter/" . $encounterId],
                "occurrenceDateTime" => $waktu_order, // dilakukan
                "authoredOn" => $waktu_order, // permintaan
                "requester" => [
                    "reference" => "Practitioner/" . $reqPractitionerId,
                    "display" => $reqPractitionerName,
                ],
                "performer" => [
                    ["reference" => "Practitioner/" . $anaPractitionerId, "display" => $anaPractitionerName],
                ],
                "reasonCode" => [
                    ["text" => $reason],
                ],
                // "note" => [["text" => "Pasien tidak perlu berpuasa terlebih dahulu"]],
                // "supportingInfo" => [
                //     ["reference" => "Procedure/{{Procedure_StatusPuasa_Paket}}"],
                // ],
            ];

            $specimen = [
                "resourceType" => "Specimen",
                "identifier" => [
                    [
                        "system" => "http://sys-ids.kemkes.go.id/specimen/" . $this->orgId,
                        "value" => 'LAB.SPC-' . $norawat . '-' . $urut,
                        "assigner" => ["reference" => "Organization/" . $this->orgId],
                    ],
                ],
                "status" => "available",
                "type" => [
                    "coding" => [
                        [
                            "system" => "http://snomed.info/sct",
                            "code" => $specimen_code,
                            "display" => $specimen_name,
                        ],
                    ],
                ],
                "collection" => [
                    // "collector" => [
                    //     "reference" => "Practitioner/N10000005",
                    //     "display" => "Fatma",
                    // ],
                    "collectedDateTime" => $waktu_mulai,
                    // "quantity" => [
                    //     "value" => 10,
                    //     "code" => "mL",
                    //     "unit" => "mL",
                    //     "system" => "http://unitsofmeasure.org",
                    // ],
                    "method" => [
                        "coding" => [
                            [
                                "system" => "http://snomed.info/sct",
                                "code" => $specimen_collection_code,
                                "display" => $specimen_collection_name,
                            ],
                        ],
                    ],
                    // "bodySite" => [
                    //     "coding" => [
                    //         [
                    //             "system" => "http://snomed.info/sct",
                    //             "code" => "280388002",
                    //             "display" => "Structure of skin crease of elbow region",
                    //         ],
                    //     ],
                    // ],
                    // "fastingStatusCodeableConcept" => [
                    //     "coding" => [
                    //         [
                    //             "system" => "http://terminology.hl7.org/CodeSystem/v2-0916",
                    //             "code" => "NF",
                    //             "display" =>"The patient indicated they did not fast prior to the procedure.",
                    //         ],
                    //     ],
                    // ],
                ],
                // "processing" => [
                //     [
                //         "procedure" => [
                //             "coding" => [
                //                 [
                //                     "system" => "http://snomed.info/sct",
                //                     "code" => "9265001",
                //                     "display" => "Specimen processing",
                //                 ],
                //             ],
                //         ],
                //         "timeDateTime" => "2023-06-04T07:15:00+00:00",
                //     ],
                // ],
                // "condition" => [
                //     [
                //         "text" => "warna merah cerah, tidak ada tanda-tanda hemolisis atau lipemia",
                //     ],
                // ],
                "subject" => [
                    "reference" => "Patient/" . $patientId,
                    "display" => $patientName,
                ],
                "request" => [["reference" => "ServiceRequest/" . $serviceRequestId]],
                "receivedTime" => $waktu_mulai,
            ];

            $observation = [
                "resourceType" => "Observation",
                "identifier" => [
                    [
                        "system" => "http://sys-ids.kemkes.go.id/observation/" . $this->orgId,
                        "value" => 'LAB.OBS-' . $norawat . '-' . $urut,
                    ],
                ],
                "status" => "final",
                "category" => [
                    [
                        "coding" => [
                            [
                                "system" => "http://terminology.hl7.org/CodeSystem/observation-category",
                                "code" => "laboratory",
                                "display" => "Laboratory",
                            ],
                        ],
                    ],
                ],
                "code" => [
                    "coding" => [
                        [
                            "system" => "http://loinc.org",
                            "code" => $loinc_code,
                            "display" => $loinc_display,
                        ],
                    ],
                ],
                "subject" => ["reference" => "Patient/" . $patientId],
                "encounter" => ["reference" => "Encounter/" . $encounterId],
                "effectiveDateTime" => $waktu_mulai, // tanggal_observasi
                "issued" => $waktu_hasil, // waktu_selesai
                "performer" => [
                    ["reference" => "Practitioner/" . $anaPractitionerId], // Analis Laborat
                    ["reference" => "Organization/" . $this->orgId],
                ],
                "specimen" => ["reference" => "Specimen/" . $specimenId],
                "basedOn" => [["reference" => "ServiceRequest/" . $serviceRequestId]],
                "valueQuantity" => [
                    "value" => (float)$hasil_value,
                    "unit" => $hasil_satuan,
                    "system" => "http://unitsofmeasure.org",
                    "code" => $hasil_satuan,
                ],
                // "interpretation" => [
                //     [
                //         "coding" => [
                //             [
                //                 "system" =>"http://terminology.hl7.org/CodeSystem/v3-ObservationInterpretation",
                //                 "code" => "H",
                //                 "display" => "High",
                //             ],
                //         ],
                //     ],
                // ],
                // "referenceRange" => [
                //     [
                //         "low" => [
                //             "value" => 135,
                //             "unit" => "mmol/L",
                //             "system" => "http://unitsofmeasure.org",
                //             "code" => "mmol/L",
                //         ],
                //         "high" => [
                //             "value" => 145,
                //             "unit" => "mmol/L",
                //             "system" => "http://unitsofmeasure.org",
                //             "code" => "mmol/L",
                //         ],
                //     ],
                // ],
            ];

            $diagnosticReport = [
                "resourceType" => "DiagnosticReport",
                "identifier" => [
                    [
                        "system" => "http://sys-ids.kemkes.go.id/diagnostic/" . $this->orgId . "/lab",
                        "use" => "official",
                        "value" => 'LAB.DR-' . $norawat . '-' . $urut,
                    ],
                ],
                "status" => "final",
                "category" => [
                    [
                        "coding" => [
                            [
                                "system" => "http://terminology.hl7.org/CodeSystem/v2-0074",
                                "code" => $category_code,
                                "display" => $category_name,
                            ],
                        ],
                    ],
                ],
                "code" => [
                    "coding" => [
                        [
                            "system" => "http://loinc.org",
                            "code" => $loinc_code,
                            "display" => $loinc_display,
                        ],
                    ],
                ],
                "subject" => ["reference" => "Patient/" . $patientId],
                "encounter" => ["reference" => "Encounter/" . $encounterId],
                "effectiveDateTime" => $waktu_hasil,
                "issued" => $waktu_hasil,
                "performer" => [
                    ["reference" => "Practitioner/" . $expPractitionerId],
                    ["reference" => "Organization/" . $this->orgId],
                ],
                "result" => [
                    [
                        // "id" => "1", 
                        "reference" => "Observation/" . $observationId
                    ],
                    // ["id" => "2", "reference" => "Observation/{{Observation_Chloride}}"],
                    // ["id" => "3", "reference" => "Observation/{{Observation_Kalium}}"],
                ],
                "specimen" => [["reference" => "Specimen/" . $specimenId]],
                "basedOn" => [["reference" => "ServiceRequest/" . $serviceRequestId]],
                // "conclusion" => "Hipernatremia, Hiperkloremia, Hipokalemia",
            ];

            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $serviceRequestId,
                "resource" => $serviceRequest,
                "request" => ["method" => "POST", "url" => "ServiceRequest"],
            ]);
            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $specimenId,
                "resource" => $specimen,
                "request" => ["method" => "POST", "url" => "Specimen"],
            ]);
            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $observationId,
                "resource" => $observation,
                "request" => ["method" => "POST", "url" => "Observation"],
            ]);
            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $this->uuid(),
                "resource" => $diagnosticReport,
                "request" => ["method" => "POST", "url" => "DiagnosticReport"],
            ]);
            $urut++;
        }

        $bundle = [
            "resourceType" => "Bundle",
            "type" => "transaction",
            "entry" => $entry
        ];
        if ($cek) {
            return json_encode($bundle);
        } else {
            return $this->request('', 'POST', json_encode($bundle));
        }
    }

    public function diagnosis($data, $cek = false)
    {
        extract($data);

        $entry = [];
        $primary_code = $primary_display = $primary_id = '';
        foreach ($diagnosis as $key => $row) {
            $conditionId = $this->uuid();
            if ($key == 0) {
                $primary_code = $row['code'];
                $primary_display = $row['display'];
                $primary_id = $conditionId;
            }
            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $conditionId,
                "resource" => $this->partDiagnosis(array_merge($data, $row)),
                "request" => ["method" => "POST", "url" => "Condition"],
            ]);
        }

        foreach ($procedure as $row) {
            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $this->uuid(),
                "resource" => $this->partProcedure(array_merge($data, $row)),
                "request" => ["method" => "POST", "url" => "Procedure"],
            ]);
        }

        if ($prognosis != '') {
            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $this->uuid(),
                "resource" => $this->partClinicalImpression(array_merge($data, [
                    'prognosis' => $prognosis,
                    'diagnosis_code' => $primary_code,
                    'diagnosis_display' => $primary_display,
                    'conditionId' => $primary_id,
                ])),
                "request" => ["method" => "POST", "url" => "ClinicalImpression"],
            ]);
        }

        $bundle = [
            "resourceType" => "Bundle",
            "type" => "transaction",
            "entry" => $entry
        ];

        if ($cek) {
            return json_encode($bundle);
        } else {
            return $this->request('', 'POST', json_encode($bundle));
        }
    }

    public function newLocation($data)
    {
        extract($data);
        $arr = [
            "resourceType" => "Location",
            "identifier" => [
                [
                    "system" => "http://sys-ids.kemkes.go.id/location/" . $this->orgId,
                    "value" => $kode,
                ],
            ],
            "status" => "active",
            "name" => $nama,
            "description" => $deskripsi,
            "mode" => "instance",
            "telecom" => [
                ["system" => "phone", "use" => "work", "value" => "+6341-399499"],
                [
                    "system" => "email",
                    "use" => "work",
                    "value" => "info@rs-hastahusada.com",
                ],
                [
                    "system" => "url",
                    "use" => "work",
                    "value" => "https://www.rs-hastahusada.com",
                ],
            ],
            "address" => [
                "use" => "work",
                "line" => ["Jalan Bromo No.98-100"],
                "city" => "Malang",
                "postalCode" => "65163",
                "country" => "ID",
                "extension" => [
                    [
                        "url" => "https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode",
                        "extension" => [
                            ["url" => "province", "valueCode" => "35"],
                            ["url" => "city", "valueCode" => "3507"],
                            ["url" => "district", "valueCode" => "350713"],
                            ["url" => "village", "valueCode" => "3507131010"],
                            // ["url" => "rt", "valueCode" => "00"],
                            // ["url" => "rw", "valueCode" => "00"],
                        ],
                    ],
                ],
            ],
            // "partOf" => [
            //     "display" => "Instalasi Rawat Jalan",
            //     "reference" => "Location/a3b92094-46cf-4b4a-be2a-9f84c6827532"
            // ],
            "physicalType" => [
                "coding" => [
                    [
                        "system" => "http://terminology.hl7.org/CodeSystem/location-physical-type",
                        "code" => "ro",
                        "display" => "Room",
                    ],
                ],
            ],
            "position" => [
                "altitude" => 0,
                "latitude" => 112.56578438280017,
                "longitude" => -8.124193981614736,
            ],
            "managingOrganization" => ["reference" => "Organization/" . $this->orgId],
        ];
        return $this->request("Location", 'POST', json_encode($arr));
    }

    public function dietGizi($data, $cek = false)
    {
        extract($data);
        $arr = [
            "resourceType" => "Composition",
            "identifier" => [
                "system" => "http://sys-ids.kemkes.go.id/composition/" . $this->orgId,
                "value" => 'DG-' . $norawat,
            ],
            "status" => "final",
            "type" => [
                "coding" => [
                    [
                        "system" => "http://loinc.org",
                        "code" => "18842-5",
                        "display" => "Discharge summary",
                    ],
                ],
            ],
            "category" => [
                [
                    "coding" => [
                        [
                            "system" => "http://loinc.org",
                            "code" => "LP173421-1",
                            "display" => "Report",
                        ],
                    ],
                ],
            ],
            "subject" => [
                "reference" => "Patient/" . $patientId,
                "display" =>  $patientName
            ],
            "encounter" => [
                "reference" => "Encounter/" . $encounterId,
                // "display" => "Kunjungan Budi Santoso di hari Selasa, 14 Juni 2022",
            ],
            "date" => $masuk,
            "author" => [
                [
                    "reference" => "Practitioner/" . $practitionerId,
                    "display" => $practitionerName,
                ],
            ],
            "title" => "Diet Gizi", //"Resume Medis Rawat Jalan",
            "custodian" => ["reference" => "Organization/" . $this->orgId],
            "section" => [
                [
                    "code" => [
                        "coding" => [
                            [
                                "system" => "http://loinc.org",
                                "code" => "42344-2",
                                "display" => "Discharge diet (narrative)",
                            ],
                        ],
                    ],
                    "text" => [
                        "status" => "additional",
                        "div" => $diet, //"Rekomendasi diet rendah lemak, rendah kalori",
                    ],
                ],
            ],
        ];
        if ($cek) {
            return json_encode($arr);
        } else {
            return $this->request('Composition', 'POST', json_encode($arr));
        }
    }

    public function imunisasi($data, $cek = false)
    {
        extract($data);
        $arr = [
            "resourceType" => "Immunization",
            "status" => "completed",
            "vaccineCode" => [
                "coding" => [
                    [
                        "system" => "http://sys-ids.kemkes.go.id/kfa",
                        "code" => "93023162",
                        "display" => "Vaksin Hepatitis B Recombinant Protein 20 mcg/mL Suspensi Injeksi (BIO FARMA, 1, 1 mL)",
                    ],
                ],

            ],
            "patient" => [
                "reference" => "Patient/" . $patientId,
                "display" => $patientName
            ],
            "encounter" => ["reference" => "Encounter/" . $encounterId],
            "occurrenceDateTime" => $masuk,
            "recorded" => $masuk,
            "primarySource" => true,
            "location" => [
                "reference" => "Location/" . $locationId,
                "display" => $locationName,
            ],
            "lotNumber" => "0",
            "expirationDate" => "2027-01-01",
            "route" => [
                "coding" => [
                    [
                        "system" => "http://www.whocc.no/atc",
                        "code" => "inj.intramuscular",
                        "display" => "Injection Intramuscular",
                    ],
                ],
                "text" => "Imunisasi diberikan kepada Anak / Bayi"
            ],
            "doseQuantity" => [
                "value" => 1,
                "unit" => "mL",
                "system" => "http://unitsofmeasure.org",
                "code" => "ml",
            ],
            "performer" => [
                [
                    "function" => [
                        "coding" => [
                            [
                                "system" => "http://terminology.hl7.org/CodeSystem/v2-0443",
                                "code" => "AP",
                                "display" => "Administering Provider",
                            ],
                        ],
                    ],
                    "actor" => ["reference" => "Practitioner/" . $practitionerId,],
                ],
            ],

            "reasonCode" => [
                [
                    "coding" => [
                        //             [
                        //                 "system" =>
                        //                 "http://terminology.kemkes.go.id/CodeSystem/immunization-reason",
                        //                 "code" => "IM-Dasar",
                        //                 "display" => "Imunisasi Program Rutin Dasar",
                        //             ],
                        [
                            "system" => "http://terminology.kemkes.go.id/CodeSystem/immunization-routine-timing",
                            "code" => "IM-Ideal",
                            "display" => "Imunisasi Ideal",
                        ],
                    ],
                ],
            ],
            "statusReason" => ["text" => "Imunisasi diberikan kepada Anak / Bayi"],
            "protocolApplied" => [["doseNumberPositiveInt" => 1]],
        ];
        if ($cek) {
            return json_encode($arr);
        } else {
            return $this->request('Immunization', 'POST', json_encode($arr));
        }
    }

    public function conditionStable($data, $cek = false)
    {
        extract($data);
        $arr = [
            "resourceType" => "Condition",
            "clinicalStatus" => [
                "coding" => [[
                    "system" => "http://terminology.hl7.org/CodeSystem/condition-clinical",
                    "code" => "active",
                    "display" => "Active",
                ],],
            ],
            "category" => [
                ["coding" => [[
                    "system" => "http://terminology.hl7.org/CodeSystem/condition-category",
                    "code" => "problem-list-item",
                    "display" => "Problem List Item",
                ],],],
            ],
            "code" => [
                "coding" => [[
                    "system" => "http://snomed.info/sct",
                    "code" => "359746009",
                    "display" => "Patient`s condition stable",
                ],],
            ],
            "subject" => [
                "reference" => "Patient/" . $patientId,
                "display" => $patientName
            ],
            "encounter" => ["reference" => "Encounter/" . $encounterId],
        ];
        if ($cek) {
            return json_encode($arr);
        } else {
            return $this->request('Condition', 'POST', json_encode($arr));
        }
    }

    public function radiologi($data, $cek = false)
    {
        extract($data);
        $entry = [];
        $urut = 1;
        foreach ($radiologi as $row) {
            extract($row);
            $serviceRequestId = $this->uuid();
            $specimenId = $this->uuid();
            $observationId = $this->uuid();

            $serviceRequest = [
                "resourceType" => "ServiceRequest",
                "identifier" => [
                    [
                        "system" => "http://sys-ids.kemkes.go.id/servicerequest/" . $this->orgId,
                        "value" => 'RAD.REQ-' . $norawat . '-' . $urut, //"{{Rad_SRID_CXR}}",
                    ],
                    [
                        "use" => "usual",
                        "type" => [
                            "coding" => [[
                                "system" => "http://terminology.hl7.org/CodeSystem/v2-0203",
                                "code" => "ACSN",
                            ],],
                        ],
                        "system" => "http://sys-ids.kemkes.go.id/acsn/" . $this->orgId,
                        "value" => "ACSN-" . $norawat, //SEMENTARA $acsn,
                    ],
                ],
                "status" => "active",
                "intent" => "original-order",
                "priority" => "routine",
                "category" => [
                    [
                        "coding" => [
                            [
                                "system" => "http://snomed.info/sct",
                                "code" => "363679005",
                                "display" => "Imaging",
                            ],
                        ],
                    ],
                ],
                "code" => [
                    "coding" => [
                        [
                            "system" => "http://loinc.org",
                            "code" => $loinc_code, //"24648-8",
                            "display" =>  $loinc_display, //"XR Chest PA upright",
                        ],
                        // [
                        //     "system" => "http://terminology.kemkes.go.id/CodeSystem/kptl",
                        //     "code" => "31243.NP001.AP005",
                        //     "display" => "Radiografi Thorax 1 proyeksi (AP/PA/Lateral/Top)",
                        // ],
                    ],
                    "text" => $nama_pemeriksaan, //"Pemeriksaan CXR PA",
                ],
                // "orderDetail" => [
                //     [
                //         "coding" => [
                //             [
                //                 "system" => "http://dicom.nema.org/resources/ontology/DCM",
                //                 "code" => "DX",
                //             ],
                //         ],
                //         "text" => "Modality Code: DX",
                //     ],
                //     [
                //         "coding" => [
                //             [
                //                 "system" => "http://sys-ids.kemkes.go.id/ae-title",
                //                 "display" => "XR0001",
                //             ],
                //         ],
                //     ],
                //     [
                //         "coding" => [
                //             [
                //                 "system" => "http://sys-ids.kemkes.go.id/kfa",
                //                 "code" => "91000928",
                //                 "display" => "Barium Sulfate",
                //             ],
                //         ],
                //     ],
                // ],
                "subject" => ["reference" => "Patient/" . $patientId],
                "encounter" => ["reference" => "Encounter/" . $encounterId],
                "occurrenceDateTime" =>  $waktu_order,
                "requester" => [
                    "reference" => "Practitioner/" . $reqPractitionerId,
                    "display" => $reqPractitionerName,
                ],
                "performer" => [
                    [
                        "reference" => "Practitioner/" . $radPractitionerId,
                        "display" => $radPractitionerName,
                    ],
                ],
                "reasonCode" => [
                    [
                        // "coding" => [
                        //     [
                        //         "system" => "http://hl7.org/fhir/sid/icd-10",
                        //         "code" => "A91",
                        //         "display" => "Dengue haemorrhagic fever",
                        //     ],
                        // ],
                        "text" => $reason
                    ],
                ],
                // "supportingInfo" => [
                //     ["reference" => "Observation/{{Observation_Rad1}}"],
                //     ["reference" => "Procedure/{{Procedure_Rad}}"],
                //     ["reference" => "AllergyIntolerance/{{AllergyIntolerance_Rad}}"],
                // ],
            ];

            array_push($entry, [
                "fullUrl" => "urn:uuid:" . $serviceRequestId,
                "resource" => $serviceRequest,
                "request" => ["method" => "POST", "url" => "ServiceRequest"],
            ]);
        }

        $bundle = [
            "resourceType" => "Bundle",
            "type" => "transaction",
            "entry" => $entry
        ];
        if ($cek) {
            return json_encode($bundle);
        } else {
            return $this->request('', 'POST', json_encode($bundle));
        }
    }

    public function newRuang($data, $cek = false)
    {
        extract($data);
        $arr = [
            "resourceType" => "Location",
            "identifier" => [
                [
                    "system" => "http://sys-ids.kemkes.go.id/location/" . $this->orgId,
                    "value" => $kode,
                ],
            ],
            "status" => "active",
            "name" => $nama,
            "description" => $deskripsi,
            "mode" => "instance",
            "telecom" => [
                ["system" => "phone", "use" => "work", "value" => "+6341-399499"],
                [
                    "system" => "email",
                    "use" => "work",
                    "value" => "info@rs-hastahusada.com",
                ],
                [
                    "system" => "url",
                    "use" => "work",
                    "value" => "https://www.rs-hastahusada.com",
                ],
            ],
            "address" => [
                "use" => "work",
                "line" => ["Jalan Bromo No.98-100"],
                "city" => "Malang",
                "postalCode" => "65163",
                "country" => "ID",
                "extension" => [
                    [
                        "url" => "https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode",
                        "extension" => [
                            ["url" => "province", "valueCode" => "35"],
                            ["url" => "city", "valueCode" => "3507"],
                            ["url" => "district", "valueCode" => "350713"],
                            ["url" => "village", "valueCode" => "3507131010"],
                            // ["url" => "rt", "valueCode" => "00"],
                            // ["url" => "rw", "valueCode" => "00"],
                        ],
                    ],
                ],
            ],
            "partOf" => [
                "display" => "Instalasi Rawat Inap",
                "reference" => "Location/67346003-c028-4cea-b762-7794c7edcae5"
            ],
            "type" => [
                [
                    "coding" => [
                        [
                            "system" => "http://terminology.kemkes.go.id/CodeSystem/location-type",
                            "code" => "RT0016",
                            "display" => "Ruang Rawat Inap",
                        ],
                    ],
                ],
            ],
            "physicalType" => [
                "coding" => [
                    [
                        "system" => "http://terminology.hl7.org/CodeSystem/location-physical-type",
                        "code" => "wa",
                        "display" => "Ward",
                    ],
                ],
            ],
            "position" => [
                "altitude" => 0,
                "latitude" => 112.56578438280017,
                "longitude" => -8.124193981614736,
            ],
            "managingOrganization" => ["reference" => "Organization/" . $this->orgId],
            "extension" => [
                [
                    "url" => "https://fhir.kemkes.go.id/r4/StructureDefinition/LocationServiceClass",
                    "valueCodeableConcept" => [
                        "coding" => [
                            [
                                "system" => "http://terminology.kemkes.go.id/CodeSystem/locationServiceClass-Inpatient",
                                "code" => $kelas_code,
                                "display" => $kelas_nama,
                            ],
                        ],
                    ],
                ],
            ],
        ];
        if ($cek) {
            return json_encode($arr);
        } else {
            return $this->request("Location", 'POST', json_encode($arr));
        }
    }

    public function rawatInap($data, $cek = false)
    {
        extract($data);

        $serviceRequestId = $this->uuid();
        $serviceRequest = [
            "resourceType" => "ServiceRequest",
            "identifier" => [
                [
                    "system" => "http://sys-ids.kemkes.go.id/servicerequest/" . $this->orgId,
                    "value" => 'RI.REQ-' . $norawat,
                ],
            ],
            "status" => "active",
            "intent" => "order",
            "priority" => "urgent",
            "category" => [
                [
                    "coding" => [
                        [
                            "system" => "http://snomed.info/sct",
                            "code" => "3457005",
                            "display" => "Patient referral",
                        ],
                    ],
                ],
            ],
            "code" => [
                "coding" => [
                    [
                        "system" => "http://snomed.info/sct",
                        "code" => "737481003",
                        "display" => "Inpatient care management",
                    ],
                ],
                "text" => "Rawat inap pasca prosedur", // IGD = emergensi",
            ],
            "subject" => [
                "reference" => "Patient/" . $patientId,
                "display" => $patientName,
            ],
            "encounter" => ["reference" => "Encounter/" . $encounterIdRajal],
            "occurrenceDateTime" => $daftar,
            "requester" => [
                "reference" => "Practitioner/" . $practitionerId,
                "display" => $practitionerName,
            ],
            "performer" => [
                ["reference" => "Practitioner/" . $performerId, "display" => $performerName],
            ],
            "reasonCode" => [
                [
                    "coding" => [
                        [
                            "system" => "http://hl7.org/fhir/sid/icd-10",
                            "code" => $icd10Code,
                            "display" => $icd10Display,
                        ],
                    ],
                    "text" => $reason,
                ],
            ],
            "locationReference" => [
                [
                    "reference" => "Location/" . $locationId,
                    "display" => $locationName,
                ],
            ],
            "patientInstruction" => $patientInstruction,
        ];

        $entry = [];
        array_push($entry, [
            "fullUrl" => "urn:uuid:" . $serviceRequestId,
            "resource" => $serviceRequest,
            "request" => ["method" => "POST", "url" => "ServiceRequest"],
        ]);

        $encounterId = $this->uuid();
        $data['serviceRequestId'] = $serviceRequestId;
        array_push($entry, [
            "fullUrl" => "urn:uuid:" . $encounterId,
            "resource" => $this->partEncounter($data),
            "request" => ["method" => "POST", "url" => "Encounter"],
        ]);

        $bundle = [
            "resourceType" => "Bundle",
            "type" => "transaction",
            "entry" => $entry
        ];

        if ($cek) {
            return json_encode($bundle);
        } else {
            return $this->request('', 'POST', json_encode($bundle));
        }
    }

    #endregion

    #region PUT

    public function putEncounter($data, $cek = false) // Pasien Keluar/Pulang
    {
        extract($data);
        if ($igd == 1) {
            $identifier = 'IGD-' . $norawat;
            $classCode = 'EMER';
            $classDisplay = 'emergency';
        } else {
            $identifier = 'RJ-' . $norawat;
            $classCode = 'AMB';
            $classDisplay = 'ambulatory';
        }
        $putEncounter = [
            "resourceType" => "Encounter",
            "id" => $encounterId,
            "identifier" => [
                [
                    "system" => "http://sys-ids.kemkes.go.id/encounter/" . $this->orgId,
                    "value" => $identifier,
                ],
            ],
            "status" => "finished",
            "class" => [
                "system" => "http://terminology.hl7.org/CodeSystem/v3-ActCode",
                "code" => $classCode,
                "display" => $classDisplay,
            ],
            // "serviceType" => [
            //     "coding" => [
            //         [
            //             "system" => "http://snomed.info.sct",
            //             "code" => "419192003",
            //             "display" => "Internal medicine",
            //         ],
            //     ],
            // ],
            "subject" => [
                "reference" => "Patient/" . $patientId,
                "display" => $patientName,
            ],
            "participant" => [
                [
                    "type" => [
                        [
                            "coding" => [
                                [
                                    "system" => "http://terminology.hl7.org/CodeSystem/v3-ParticipationType",
                                    "code" => "ATND",
                                    "display" => "attender",
                                ],
                            ],
                        ],
                    ],
                    "individual" => [
                        "reference" => "Practitioner/" . $practitionerId,
                        "display" => $practitionerName,
                    ],
                ],
            ],
            "period" => [
                "start" => $masuk,
                "end" => $keluar,
            ],
            // "length" => [
            //     "value" => 300,
            //     "unit" => "min",
            //     "system" => "http://unitsofmeasure.org",
            //     "code" => "min",
            // ],
            "location" => [
                [
                    "location" => [
                        "reference" => "Location/" . $locationId,
                        "display" =>  $locationName,
                    ],
                    "period" => [
                        "start" => $masuk,
                        "end" => $keluar,
                    ],
                    // "extension" => [
                    //     [
                    //         "url" => "https://fhir.kemkes.go.id/r4/StructureDefinition/ServiceClass",
                    //         "extension" => [
                    //             [
                    //                 "url" => "value",
                    //                 "valueCodeableConcept" => [
                    //                     "coding" => [
                    //                         [
                    //                             "system" => "http://terminology.kemkes.go.id/CodeSystem/locationServiceClass-Outpatient",
                    //                             "code" => "reguler",
                    //                             "display" => "Kelas Reguler",
                    //                         ],
                    //                     ],
                    //                 ],
                    //             ],
                    //             [
                    //                 "url" => "upgradeClassIndicator",
                    //                 "valueCodeableConcept" => [
                    //                     "coding" => [
                    //                         [
                    //                             "system" => "http://terminology.kemkes.go.id/CodeSystem/locationUpgradeClass",
                    //                             "code" => "kelas-tetap",
                    //                             "display" => "Kelas Tetap Perawatan",
                    //                         ],
                    //                     ],
                    //                 ],
                    //             ],
                    //         ],
                    //     ],
                    // ],
                ],
            ],
            "diagnosis" => [
                // [
                //     "condition" => [
                //         "reference" => "Condition/{{Condition_KeluhanUtama}}",
                //     ],
                //     "use" => [
                //         "coding" => [
                //             [
                //                 "system" => "http://terminology.hl7.org/CodeSystem/diagnosis-role",
                //                 "code" => "CC",
                //                 "display" => "Chief Complaint",
                //             ],
                //         ],
                //     ],
                // ],
            ],
            "statusHistory" => [
                [
                    "status" => "arrived",
                    "period" => [
                        "start" => $daftar,
                        "end" => $masuk,
                    ],
                ],
                [
                    "status" => "in-progress",
                    "period" => [
                        "start" => $masuk,
                        "end" => $keluar,
                    ],
                ],
                [
                    "status" => "finished",
                    "period" => [
                        "start" => $keluar,
                        "end" =>  $keluar,
                    ],
                ],
            ],
            // "hospitalization" => [
            //     "dischargeDisposition" => [
            //         "coding" => [
            //             [
            //                 "system" => "http://terminology.hl7.org/CodeSystem/discharge-disposition",
            //                 "code" => "home",
            //                 "display" => "Home",
            //             ],
            //         ],
            //         "text" => "Anjuran dokter untuk pulang dan kontrol kembali 1 minggu setelah istirahat",
            //     ],
            // ],
            "serviceProvider" => ["reference" => "Organization/" . $this->orgId],
        ];

        $partCondition = [];
        $rank = 1;
        foreach ($condition as $row) {
            $partCondition[] = [
                "condition" => [
                    "reference" => "Condition/" . $row['id'],
                    "display" => $row['display'],
                ],
                "use" => [
                    "coding" => [
                        [
                            "system" => "http://terminology.hl7.org/CodeSystem/diagnosis-role",
                            "code" => "DD",
                            "display" => "Discharge diagnosis",
                        ],
                    ],
                ],
                "rank" => $rank,
            ];
            $rank++;
        }
        $putEncounter['diagnosis'] = $partCondition;

        if ($cek) {
            return json_encode($putEncounter);
        } else {
            return $this->request('Encounter/' . $encounterId, 'PUT', json_encode($putEncounter));
        }
    }

    #endregion




    #region NOT USED

    public function sendRest(string $method, string $base_url_type, string $params, ?array $payload = null)
    {
        // pastikan sudah punya token
        //if (empty($this->token)) {
        $token = '';
        $tokenResponse = $this->getTokenCache();
        if (!empty($tokenResponse['response']['access_token'])) {
            $token = $tokenResponse['response']['access_token'];
        } else {
            return [
                'status_code' => 401,
                'response' => ['message' => 'Unable to get access token'],
            ];
        }
        //}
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
            'Authorization' => 'Bearer ' . $token,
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
        return $this->sendRest('GET', $base_url_type,  $params);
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

    #endregion



    //
}
