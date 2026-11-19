<?php

namespace App\Controllers;

use App\Libraries\Lbridgerme;

class Bpjsrme extends SimrsController
{

    protected $lrme;
    protected $kodeRS = '0187R018';

    public function __construct()
    {
        // parent::__construct();
        $this->lrme = new Lbridgerme();
    }

    public function index()
    {
    }

    public function insert()
    {
        // $result = $this->lrme->viewHeader();
        // $result = $this->lrme->dataKunjungan('2026-01-10');

        $data = $this->getMR($_GET['idx']);

        $stTGL = strtotime($data['TGLREG']);

        if (isset($_GET['cek']) && $_GET['cek'] == '1') {
            $aCek = ["request" => [
                "noSep" => '0187R0180126V001035', // $data['NO_SEP'],
                "jnsPelayanan" => "2",
                "bulan" => date('n', $stTGL),
                "tahun" => date('Y', $stTGL),
                "dataMR" => $this->MRbundle($data)
            ]];
            echo '<pre>' . json_encode($aCek, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';
            return false;
        }

        $dataMR = json_encode($this->MRbundle($data));
        $data_encrypt = $this->lrme->encrypt($dataMR);

        $arr = ["request" => [
            "noSep" => $data['NO_SEP'],
            "jnsPelayanan" => "2",
            "bulan" => date('n', $stTGL),
            "tahun" => date('Y', $stTGL),
            "dataMR" => $data_encrypt
        ]];

        // {\"sep\":[{\"noSep\":\"0187R0180126V001035\",\"tglSep\":\"2026-01-10\",\"tglPlgSep\":null,\"jnsPelayanan\":\"R.Jalan\",\"kelasRawat\":\"-\",\"noKartu\":\"0001278128981\",\"nama\":\"TETTY SUWARNI\",\"poli\":\"IRM\",\"diagnosa\":\"Z47.8\",\"noRujukan\":\"132432011025Y002562\"},
        //{\"noSep\":\"0187R0180126V001036\",\"tglSep\":\"2026-01-10\",\"tglPlgSep\":null,\"jnsPelayanan\":\"R.Jalan\",\"kelasRawat\":\"-\",\"noKartu\":\"0002904404286\",\"nama\":\"HARIONO\",\"poli\":\"ORT\",\"diagnosa\":\"L03.8\",\"noRujukan\":\"132419011125Y002805\"},
        //{\"noSep\":\"0187R0180126V001038\",\"tglSep\":\"2026-01-10\",\"tglPlgSep\":null,\"jnsPelayanan\":\"R.Jalan\",\"kelasRawat\":\"-\",\"noKartu\":\"0000682107849\",\"nama\":\"MATSARI\",\"poli\":\"ORT\",\"diagnosa\":\"M92\",\"noRujukan\":\"132422010126Y000336\"},

        // echo json_encode($data);
        // return false;

        $result = $this->lrme->insertMedicalRecord($arr);
        echo '<pre>' . json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre>';

        // echo json_encode($result);
    }

    function uuid()
    {
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex(random_bytes(16)), 4));
    }

    public function MRbundle($data)
    {
        extract($data);
        $baseId = $this->kodeRS . '-' . $IDXDAFTAR . '-' . $RAWAT . '-';
        $data['baseId'] = $baseId;
        $data['bundle_id'] =  $baseId . $this->uuid();
        $data['patient_id'] =  $baseId . $this->uuid();
        $data['encounter_id'] =  $baseId . $this->uuid();
        $data['organization_id'] =  $baseId . $this->uuid();
        $data['composition_id'] = $baseId . $this->uuid();
        $data['practitioner_id'] =  $baseId . $this->uuid();
        $data['medication_id'] =  $baseId . $this->uuid();
        // $data['diagnostic_report_id'] =  $baseId . $this->uuid();
        $data['procedure_id'] =  $baseId . $this->uuid();
        // $data['observation_id'] =  $baseId . $this->uuid();
        $data['device_id'] =  $baseId . $this->uuid();

        $entry = [
            $this->Patient($data),
            $this->Organization($data),
            // $this->Practitioner($data),
        ];

        // if (!empty($icd10)) {
        //     foreach ($icd10 as $k => $v) {
        //         $condition_id = $baseId . $this->uuid();
        //         array_push($entry, $this->condition([
        //             'condition_id' => $condition_id,
        //             'code' => $v['code'], 'display' => $v['display'],
        //             'patient_id' => $data['patient_id'],
        //             'mulai' => $data['mulai']
        //         ]));
        //         $data['icd10'][$k]['condition_id'] = $condition_id;
        //     }
        // }
        array_push($entry, $this->Encounter($data));
        // array_push($entry, $this->Medication($data));
        // array_push($entry, $this->Composition($data));
        // array_push($entry, $this->Procedure($data));
        // array_push($entry, $this->DiagnosticReport($data));

        return [
            'resourceType' => 'Bundle',
            'id' => $data['bundle_id'],
            'meta' => ['lastUpdated' => date('Y-m-d H:i:s')],
            'identifier' => [
                'system' => 'SEP',
                'value' => $NO_SEP
            ],
            'type' => 'document',
            'entry' => $entry
        ];
    }

    function getMR($idxdaftar)
    {
        // $sql = "SELECT pd.IDXDAFTAR, '2' AS RAWAT, pd.NOMR, pd.TGLREG, pd.JAMREG, pd.NO_SEP, pd.KDPOLY, pd.STATUS_KELUAR, pd.MASUKPOLY, pd.KELUARPOLY, pd.NORUJUK,
        //         px.NAMA AS NAMA_PASIEN, px.JENISKELAMIN, px.TGLLAHIR, 
        //         px.NOKTP, px.NO_KARTU, px.STATUS_KAWIN, px.PENANGGUNGJAWAB_PHONE_1 AS NOTELP, 
        //         px.ALAMAT, kec.namakecamatan AS KECAMATAN, kot.namakota AS KOTA, prov.namaprovinsi AS PROVINSI,
        //         po.nama AS POLY, dok.NAMADOKTER, dok.NO_SIP, dok.NIK, dok.JK AS GENDER_DOKTER, dok.TGL_LAHIR AS LAHIR_DOKTER,
        //         dt.ICD_10DOK AS ICD10, dt.SUHU, dt.TEKANAN_DARAH, dt.NADI, dt.PERNAFASAN 
        //         FROM t_pendaftaran pd 
        //         LEFT JOIN m_pasien px ON pd.IDPASIEN = px.id
        //         LEFT JOIN m_kecamatan kec ON px.KDKECAMATAN = kec.idkecamatan
        //         LEFT JOIN m_kota kot ON px.KOTA = kot.idkota
        //         LEFT JOIN m_provinsi prov ON px.KDPROVINSI = prov.idprovinsi
        //         LEFT JOIN m_poly po ON pd.KDPOLY = po.kode
        //         LEFT JOIN m_dokter dok ON pd.KDDOKTER = dok.KDDOKTER
        //         LEFT JOIN t_diagnosadanterapi dt ON pd.IDXDAFTAR = dt.IDXDAFTAR
        //         WHERE pd.IDXDAFTAR=" . $idxdaftar;
        // $data = $this->db->query($sql)->row_array();

        $data = [
            'IDXDAFTAR' => '12345',
            'RAWAT' => 2,
            'NOMR' => '123456',
            'TGLREG' => '2026-01-10',
            'JAMREG' => '2026-01-10 08:30:00',
            'NO_SEP' => '0187R0180126V001035',
            'KDPOLY' => 'IRM',
            'STATUS_KELUAR' => 1,
            'MASUKPOLY' => '2026-01-10 09:00:00',
            'KELUARPOLY' => '2026-01-10 09:30:00',
            'NORUJUK' => '132432011025Y002562',
            'NAMA_PASIEN' => 'TETTY SUWARNI',
            'JENISKELAMIN' => 'P',
            'TGLLAHIR' => '2000-01-01',
            'NOKTP' => '',
            'NO_KARTU' => '0001278128981',
            'STATUS_KAWIN' => '',
            'NOTELP' => '',
            'ALAMAT' => 'JALAN',
            'KECAMATAN' => 'KEPANJEN',
            'KOTA' => 'MALANG',
            'PROVINSI' => 'JAWA TIMUR',
            'POLY' => 'BEDAH',
            'NAMADOKTER' => 'dr. Dummy',
            'NO_SIP' => 'SIP_1234567890',
            'NIK' => '',
            'GENDER_DOKTER' => 'L',
            'LAHIR_DOKTER' => '2000-01-01',
            'ICD10' => 'Z09.1',
            'SUHU' => '36',
            'TEKANAN_DARAH' => '120',
            'NADI' => '',
            'PERNAFASAN' => ''
        ];

        $stStart = strtotime($data['JAMREG']);
        $stEnd = strtotime($data['TGLREG'] . ' ' . $data['KELUARPOLY']);

        // End Kosong
        if ($stEnd < $stStart) {
            $stEnd = strtotime($data['JAMREG'] . ' + 30 minute');
        }
        $data['mulai'] = date('Y-m-d H:i:s', $stStart);
        $data['selesai'] = date('Y-m-d H:i:s', $stEnd);
        $data['mulai_text'] = date('j F Y H:i', $stStart);
        $data['selesai_text'] = date('j F Y H:i', $stEnd);

        $data['medication'] = ''; //$this->getMedication($data['IDXDAFTAR'], $data['NOMR'], $data['TGLREG']);
        // $diagnosis = $this->getDiagnosis($idxdaftar);
        // $data = array_merge($data, $diagnosis);
        return $data;
    }

    function Encounter($data)
    {
        extract($data);

        if ($STATUS_KELUAR == 2) {
            $class_code = "IMP";
            $class_diplay = "inpatient encounter";
            // } elseif ($KDPOLY == 30) { // IGD
            //     $class_code = "AMB";
            //     $class_diplay = "ambulatory";
        } else {
            $class_code = "AMB";
            $class_diplay = "ambulatory";
        }

        $diagnosis = [];
        if (!empty($icd10)) {
            $rank = 1;
            foreach ($icd10 as $v) {
                $diagnosis[] = [
                    "condition" => [
                        "reference" => "Condition/" . $v['condition_id'],
                        "role" => [
                            "coding" => [
                                [
                                    "system" => "http://hl7.org/fhir/diagnosis-role",
                                    "code" => "DD",
                                    "display" => "Discharge Diagnosis",
                                ],
                            ],
                        ],
                        "rank" => $rank++,
                    ],
                ];
            }
        }

        return [
            "resource" => [
                "resourceType" => "Encounter",
                "id" => $encounter_id,
                "identifier" => [
                    [
                        "system" =>
                        "http://api.bpjs-kesehatan.go.id:8080/Vclaim-rest/SEP/",
                        "value" => $NO_SEP,
                    ],
                ],
                "subject" => [
                    "reference" => "Patient/" . $patient_id,
                    "display" => $NAMA_PASIEN,
                    "noSep" => $NO_SEP,
                ],
                "class" => [
                    "system" => "http://hl7.org/fhir/v3/ActCode",
                    "code" => $class_code,
                    "display" => $class_diplay,
                ],
                //-- skip
                "incomingReferral" => [
                    [
                        "identifier" => [
                            [
                                "system" => "nomor_rujukan_bpjs",
                                "value" => $NORUJUK,
                            ],
                            // [
                            //     "system" => "nomor_rujukan_internal_rs",
                            //     "value" => "belum di buat",
                            // ],
                        ],
                    ],
                ],
                "reason" => [
                    [
                        "coding" => [
                            [
                                "code" => "", //"F20.1",
                                "display" => "", //"Hebephrenic schizophrenia",
                                "system" => "http://hl7.org/fhir/sid/icd-10",
                            ],
                        ],
                        "text" => "-",
                    ],
                ],
                "diagnosis" => $diagnosis,
                "hospitalization" => [
                    "dischargeDisposition" => [
                        [
                            "coding" => [
                                [
                                    "code" => "home",
                                    "display" => "Home",
                                    "system" =>
                                    "http://hl7.org/fhir/discharge-disposition",
                                ],
                            ],
                        ],
                    ],
                ],
                "period" => [
                    "end" => $selesai,
                    "start" => $mulai,
                ],
                "status" => "finished",
                "text" => [
                    "div" => "Admitted to " . $POLY . " RS Dr.Radjiman Wediodiningrat between " . $mulai_text . " and " . $selesai_text,
                    "status" => "generated",
                ],
            ],
        ];
    }

    function Patient($data)
    {
        extract($data);
        return [
            "resource" => [
                "resourceType" => "Patient",
                "id" => $patient_id,
                "identifier" => [
                    [
                        "use" => "usual",
                        "type" => [
                            "coding" => [
                                [
                                    "system" => "http://hl7.org/fhir/v2/0203",
                                    "code" => "MR",
                                ],
                            ],
                        ],
                        "value" => $NOMR,
                        "assigner" => ["display" => "RS RADJIMAN WEDIODININGRAT"],
                    ],
                    [
                        "use" => "official",
                        "type" => [
                            "coding" => [
                                [
                                    "system" => "http://hl7.org/fhir/v2/0203",
                                    "code" => "MB",
                                ],
                            ],
                        ],
                        "value" => $NO_KARTU,
                        "assigner" => ["display" => "BPJS KESEHATAN"],
                    ],
                    [
                        "use" => "official",
                        "type" => [
                            "coding" => [
                                [
                                    "system" => "http://hl7.org/fhir/v2/0203",
                                    "code" => "NNIDN",
                                ],
                            ],
                        ],
                        "value" => $NOKTP,
                        "assigner" => ["display" => "KEMENDAGRI"],
                    ],
                ],
                "active" => true,
                "name" => [["use" => "official", "text" => $NAMA_PASIEN]],
                "maritalStatus" => [
                    "coding" => [
                        [
                            "system" => "http://hl7.org/fhir/v3/MaritalStatus",
                            "code" => ($STATUS_KAWIN == 2 ? 'M' : 'U'),
                        ],
                    ],
                ],
                "telecom" => [
                    ["system" => "phone", "value" =>  $NOTELP, "use" => "mobile"],
                ],
                "gender" => ($JENISKELAMIN == 'P' ? 'female' : 'male'),
                "birthDate" => $TGLLAHIR,
                "deceasedBoolean" => false,
                "address" => [
                    [
                        "line" => [$ALAMAT],
                        "city" => $KOTA,
                        "district" => $KECAMATAN,
                        "state" => $PROVINSI,
                        "postalCode" => "",
                        "text" =>  $ALAMAT,
                        "use" => "home",
                        "type" => "both",
                    ],
                ],
                "managingOrganization" => [
                    "reference" => "Organization/" . $organization_id,
                    "display" => "RS Radjiman Wediodiningrat",
                ],
            ],
        ];
    }

    function Organization($data)
    {
        extract($data);
        return [
            "resource" => [
                "resourceType" => "Organization",
                "id" => $organization_id,
                "identifier" => [
                    [
                        "use" => "official",
                        "system" => "urn:oid:bpjs",
                        "value" => "0187R018",
                    ],
                    [
                        "use" => "official",
                        "system" => "urn:oid:kemkes",
                        "value" => "3507248",
                    ],
                ],
                "type" => [
                    [
                        "coding" => [
                            [
                                "system" => "http://hl7.org/fhir/organization-type",
                                "code" => "prov",
                                "display" => "Healthcare Provider",
                            ],
                        ],
                    ],
                ],
                "name" => "RS Bedah Hasta Husada",
                "alias" => ["RSHH"],
                "telecom" => [
                    ["system" => "phone", "value" => "0341-399499", "use" => "work"],
                ],
                "address" => [
                    [
                        "use" => "work",
                        "text" => "Jl. Bromo No. 98-100, Kepanjen - Kabupaten Malang, Jawa Timur",
                        "line" => ["Jl. Bromo No. 98-100, Kepanjen"],
                        "city" => "Kabupaten Malang",
                        "state" => "Jawa Timur",
                        "postalCode" => "65163",
                        "country" => "IDN",
                    ],
                ],
                "contact" => [
                    [
                        "purpose" => [
                            "coding" => [
                                [
                                    "system" => "http://hl7.org/fhir/contactentity-type",
                                    "code" => "PATINF",
                                ],
                            ],
                        ],
                        "telecom" => [["system" => "phone", "value" => "0341-399499"]],
                    ],
                ],
            ],
        ];
    }
}
