<?php

namespace App\Libraries;

use App\Models\Mapp;

use Exception;

class Lbridgeeklaim
{
    public $CI = "";

    protected $mapp;
    protected $url;
    protected $key;
    protected $url_dev;
    protected $key_dev;

    public function __construct()
    {
        $this->mapp = new Mapp();
        $query = $this->mapp->qbridging(10); // 10 => ID EKLAIM_LIVE
        $row = $query->getFirstRow();
        if ($row) {
            $this->key = $row->TOKEN_KEY;
            $this->url = $row->URL_REST;
        }
        $query = $this->mapp->qbridging(7); // 7 => ID EKLAIM_DEV
        $row = $query->getFirstRow();
        if ($row) {
            $this->key_dev = $row->TOKEN_KEY;
            $this->url_dev = $row->URL_REST;
        }
    }

    function encrypt($data, $key)
    {
        $key = hex2bin($key);
        if (mb_strlen($key, "8bit") !== 32) {
            throw new Exception("Needs a 256-bit key!");
        }
        $iv_size = openssl_cipher_iv_length("aes-256-cbc");
        $iv = openssl_random_pseudo_bytes($iv_size);
        $encrypted = openssl_encrypt($data, "aes-256-cbc", $key, OPENSSL_RAW_DATA, $iv);
        $signature = mb_substr(hash_hmac("sha256", $encrypted, $key, true), 0, 10, "8bit");
        $encoded = chunk_split(base64_encode($signature . $iv . $encrypted));
        return $encoded;
    }

    function decrypt($str, $strkey)
    {
        $key = hex2bin($strkey);
        if (mb_strlen($key, "8bit") !== 32) {
            throw new Exception("Needs a 256-bit key!");
        }
        $iv_size = openssl_cipher_iv_length("aes-256-cbc");
        $decoded = base64_decode($str);
        $signature = mb_substr($decoded, 0, 10, "8bit");
        $iv = mb_substr($decoded, 10, $iv_size, "8bit");
        $encrypted = mb_substr($decoded, $iv_size + 10, NULL, "8bit");
        $calc_signature = mb_substr(hash_hmac("sha256", $encrypted, $key, true), 0, 10, "8bit");
        if (!$this->compare($signature, $calc_signature)) {
            return "SIGNATURE_NOT_MATCH";
        }
        $decrypted = openssl_decrypt($encrypted, "aes-256-cbc", $key, OPENSSL_RAW_DATA, $iv);
        return $decrypted;
    }

    function compare($a, $b)
    {
        if (strlen($a) !== strlen($b)) {
            return false;
        }
        $result = 0;
        for ($i = 0; $i < strlen($a); $i++) {
            $result |= ord($a[$i]) ^ ord($b[$i]);
        }
        return $result == 0;
    }

    function sendRequest($jsonRequest, $dev = false)
    {
        if ($dev) {
            $vkey = $this->key_dev;
            $vurl = $this->url_dev;
        } else {
            $vkey = $this->key;
            $vurl = $this->url;
        }

        $payload = $this->encrypt($jsonRequest, $vkey);
        $header = array("Content-Type: application/x-www-form-urlencoded");
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $vurl);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        $response = curl_exec($ch);
        $first = strpos($response, "\n") + 1;
        $last = strrpos($response, "\n") - 1;
        $response = substr($response, $first, strlen($response) - $first - $last);
        $response = $this->decrypt($response, $vkey);
        $msg = json_decode($response, true);
        return $msg;
    }

    public function newClaim($data, $dev = false)
    {
        extract($data);
        $request = '{"metadata": { 
                        "method": "new_claim" 
                    }, "data":{ 
                        "nomor_kartu" : "' . $nomor_kartu . '",
                        "nomor_sep" : "' . $nomor_sep . '",
                        "nomor_rm" : "' . $nomor_rm . '",
                        "nama_pasien" : "' . $nama_pasien . '",
                        "tgl_lahir" : "' . $tgl_lahir . '",
                        "gender" : "' . $gender . '"
                    }
                }';
        return $this->sendRequest($request, $dev);
        //return $request;
    }

    public function setClaimData($data, $dev = false)
    {
        extract($data);
        $arrAPGAR_1 = explode('#', $APGAR_1);
        $arrAPGAR_5 = explode('#', $APGAR_5);

        $arrReq = [
            "metadata" => [
                "method" => "set_claim_data",
                "nomor_sep" => $NOMOR_SEP,
            ],
            "data" => [
                "nomor_sep" => $NOMOR_SEP,
                "nomor_kartu" => $NOMOR_KARTU,
                "tgl_masuk" =>  $TGL_MASUK,
                "tgl_pulang" => $TGL_PULANG,
                "cara_masuk" => $CARA_MASUK,
                "jenis_rawat" => $JENIS_RAWAT,
                "kelas_rawat" => $KELAS_RAWAT,
                "adl_sub_acute" => $ADL_SUB_ACUTE,
                "adl_chronic" => $ADL_CHRONIC,
                "icu_indikator" => $ICU_INDIKATOR,
                "icu_los" => $ICU_LOS,
                "ventilator_hour" =>  $VENTILATOR_HOUR,
                "ventilator" => [
                    "use_ind" => $VENTILATOR_USE_IND,
                    "start_dttm" =>  $VENTILATOR_START_DTTM,
                    "stop_dttm" => $VENTILATOR_STOP_DTTM,
                ],
                "upgrade_class_ind" =>  $UPGRADE_CLASS_IND,
                "upgrade_class_class" =>  $UPGRADE_CLASS_CLASS,
                "upgrade_class_los" => $UPGRADE_CLASS_LOS,
                // "upgrade_class_payor" => "peserta",
                // "add_payment_pct" => "35",
                "birth_weight" => $BIRTH_WEIGHT,
                "sistole" => $SISTOLE,
                "diastole" => $DIASTOLE,
                "discharge_status" => $DISCHARGE_STATUS,
                "tarif_rs" => [
                    "prosedur_non_bedah" => $TARIF_PROSEDUR_NON_BEDAH,
                    "prosedur_bedah" => $TARIF_PROSEDUR_BEDAH,
                    "konsultasi" =>  $TARIF_KONSULTASI,
                    "tenaga_ahli" => $TARIF_TENAGA_AHLI,
                    "keperawatan" => $TARIF_KEPERAWATAN,
                    "penunjang" => $TARIF_PENUNJANG,
                    "radiologi" => $TARIF_RADIOLOGI,
                    "laboratorium" => $TARIF_LABORATORIUM,
                    "pelayanan_darah" => $TARIF_PELAYANAN_DARAH,
                    "rehabilitasi" => $TARIF_REHABILITASI,
                    "kamar" => $TARIF_KAMAR,
                    "rawat_intensif" => $TARIF_RAWAT_INTENSIF,
                    "obat" => $TARIF_OBAT,
                    "obat_kronis" => $TARIF_OBAT_KRONIS,
                    "obat_kemoterapi" => $TARIF_OBAT_KEMOTERAPI,
                    "alkes" => $TARIF_ALKES,
                    "bmhp" => $TARIF_BMHP,
                    "sewa_alat" => $TARIF_SEWA_ALAT,
                ],
                // "nomor_kartu_t" => "nik", // COVID-19
                // "bayi_lahir_status_cd" => 1,
                // "dializer_single_use" => 1,
                // "kantong_darah" => 1,
                // "alteplase_ind" => 0,
                "apgar" => [
                    "menit_1" => [
                        "appearance" => $arrAPGAR_1[0],
                        "pulse" => $arrAPGAR_1[1],
                        "grimace" => $arrAPGAR_1[2],
                        "activity" => $arrAPGAR_1[3],
                        "respiration" => $arrAPGAR_1[4],
                    ],
                    "menit_5" => [
                        "appearance" => $arrAPGAR_5[0],
                        "pulse" => $arrAPGAR_5[1],
                        "grimace" => $arrAPGAR_5[2],
                        "activity" => $arrAPGAR_5[3],
                        "respiration" => $arrAPGAR_5[4],
                    ],
                ],
                // "persalinan" => [
                //     "usia_kehamilan" => "22",
                //     "gravida" => "2",
                //     "partus" => "4",
                //     "abortus" => "2",
                //     "onset_kontraksi" => "induksi",
                //     "delivery" => [
                //         [
                //             "delivery_sequence" => "1",
                //             "delivery_method" => "vaginal",
                //             "delivery_dttm" => "2023-01-21 17:01:33",
                //             "letak_janin" => "kepala",
                //             "kondisi" => "livebirth",
                //             "use_manual" => "1",
                //             "use_forcep" => "0",
                //             "use_vacuum" => "1",
                //             "shk_spesimen_ambil" => "ya",
                //             "shk_lokasi" => "tumit",
                //             "shk_spesimen_dttm" => "2023-11-21 18:11:33",
                //         ],
                //         [
                //             "delivery_sequence" => "2",
                //             "delivery_method" => "vaginal",
                //             "delivery_dttm" => "2023-01-21 17:03:49",
                //             "letak_janin" => "lintang",
                //             "kondisi" => "livebirth",
                //             "use_manual" => "1",
                //             "use_forcep" => "0",
                //             "use_vacuum" => "0",
                //             "shk_spesimen_ambil" => "tidak",
                //             "shk_alasan" => "akses-sulit",
                //         ],
                //     ],
                // ],
                "tarif_poli_eks" =>  $TARIF_POLI_EKS,
                "nama_dokter" => $NAMA_DOKTER,
                "kode_tarif" => $KODE_TARIF,
                "payor_id" =>  $PAYOR_ID,
                "payor_cd" =>  $PAYOR_CD,
                // "cob_cd" => "0001",
                "coder_nik" => $CODER_NIK,
            ],
        ];
        $request = json_encode($arrReq);
        return $this->sendRequest($request, $dev);
    }

    public function setClaimDataFinal($data, $dev = false)
    {
        extract($data);
        $arrReq = [
            "metadata" => [
                "method" => "set_claim_data",
                "nomor_sep" => $nomor_sep,
            ],
            "data" => [
                "dializer_single_use" => $dializer_single_use,
                "kantong_darah" => $kantong_darah,
                "alteplase_ind" => $alteplase_ind,
                "coder_nik" => $coder_nik,
                "payor_id" => $payor_id
            ],
        ];

        $request = json_encode($arrReq);
        return $this->sendRequest($request, $dev);
    }

    public function setPersalinan($data, $dev = false)
    {
        $delivery = [];
        foreach ($data as $key => $val) {
            $delivery[] = [
                "delivery_sequence" => $val['DELIVERY_SEQUENCE'],
                "delivery_method" => $val['DELIVERY_METHOD'],
                "delivery_dttm" => $val['DELIVERY_DTTM'],
                "letak_janin" => $val['LETAK_JANIN'],
                "kondisi" => $val['KONDISI'],
                "use_manual" => $val['USE_MANUAL'],
                "use_forcep" => $val['USE_FORCEP'],
                "use_vacuum" => $val['USE_VACUUM'],
                "shk_spesimen_ambil" => $val['SHK_SPESIMEN_AMBIL'],
                "shk_lokasi" => $val['SHK_LOKASI'],
                "shk_spesimen_dttm" => $val['SHK_SPESIMEN_DTTM'],
                "shk_spesimen_ambil" => $val['SHK_SPESIMEN_AMBIL'],
                "shk_alasan" => $val['SHK_ALASAN'],
            ];
        }

        extract($data[0]);
        $arrReq = [
            "metadata" => [
                "method" => "set_claim_data",
                "nomor_sep" => $nomor_sep,
            ],
            "data" => [
                "persalinan" => [
                    "usia_kehamilan" => $USIA_KEHAMILAN,
                    "gravida" => $GRAVIDA,
                    "partus" => $PARTUS,
                    "abortus" => $ABORTUS,
                    "onset_kontraksi" => $ONSET_KONTRAKSI,
                    "delivery" => $delivery
                ],
                "coder_nik" => $coder_nik,
                'payor_id' => $payor_id
            ],
        ];

        $request = json_encode($arrReq);
        return $this->sendRequest($request, $dev);
        // return $arrReq;
    }

    public function idrgDiagnosaSet($data, $dev = false)
    {
        $request = '{ "metadata": { ' .
            '"method": "idrg_diagnosa_set", ' .
            '"nomor_sep": "' . $data['nomor_sep'] . '" }, ' .
            '"data": { "diagnosa": "' . $data['diagnosa'] . '" } }';
        return $this->sendRequest($request, $dev);
    }

    public function idrgProcedureSet($data, $dev = false)
    {
        $request = '{ "metadata": { ' .
            '"method": "idrg_procedure_set", ' .
            '"nomor_sep": "' . $data['nomor_sep'] . '" }, ' .
            '"data": { "procedure": "' . $data['procedure'] . '" } }';
        return $this->sendRequest($request, $dev);
    }

    public function grouperIdrg($data, $dev = false)
    {
        extract($data);
        $arr = [
            "metadata" => [
                "method" => "grouper",
                "stage" => $stage,
                "grouper" => "idrg"
            ],
            "data" => [
                "nomor_sep" => $nomor_sep
            ]
        ];
        if ($stage == 2) $arr["data"]["topup_codes"] = $topup_codes;
        $request = json_encode($arr);
        return $this->sendRequest($request, $dev);
    }

    // method :
    // idrg_grouper_final
    // idrg_to_inacbg_import
    // inacbg_grouper_final
    // get_claim_data
    // send_claim_individual
    public function methodRequest($data, $dev = false)
    {
        $request = '{ "metadata": { "method":"' . $data['method'] . '" }, ' .
            '"data": { "nomor_sep":"' . $data['nomor_sep'] . '" } }';
        return $this->sendRequest($request, $dev);
    }

    public function inacbgDiagnosaSet($data, $dev = false)
    {
        $request = '{ "metadata": { ' .
            '"method": "inacbg_diagnosa_set", ' .
            '"nomor_sep": "' . $data['nomor_sep'] . '" }, ' .
            '"data": { "diagnosa": "' . $data['diagnosa'] . '" } }';
        return $this->sendRequest($request, $dev);
    }

    public function inacbgProcedureSet($data, $dev = false)
    {
        $request = '{ "metadata": { ' .
            '"method": "inacbg_procedure_set", ' .
            '"nomor_sep": "' . $data['nomor_sep'] . '" }, ' .
            '"data": { "procedure": "' . $data['procedure'] . '" } }';
        return $this->sendRequest($request, $dev);
    }

    public function grouperInacbg1($data, $dev = false)
    {
        $request = '{
            "metadata": {
                "method":"grouper",
                "stage":"1",
                "grouper": "inacbg"
            },
            "data": {
                "nomor_sep":"' . $data['nomor_sep'] . '"
            }
        }';
        return $this->sendRequest($request, $dev);
    }

    public function grouperInacbg2($data, $dev = false)
    {
        $request = '{
            "metadata": {
                "method":"grouper",
                "stage":"2",
                "grouper": "inacbg"
            },
            "data": {
                "nomor_sep":"' . $data['nomor_sep'] . '",
                "special_cmg": "' . $data['special_cmg'] . '"
            }
        }';
        return $this->sendRequest($request, $dev);
    }

    public function claimFinal($data, $dev = false)
    {
        $request = '{
            "metadata": {
                "method":"claim_final"
            },
            "data": {
                "nomor_sep":"' . $data['nomor_sep'] . '",
                "coder_nik": "' . $data['coder_nik'] . '"
            }
        }';
        return $this->sendRequest($request, $dev);
    }

    public function claimPrint($nosep, $dev = false)
    {
        $request = '{
            "metadata": {
                "method": "claim_print"
            },
            "data": {
                "nomor_sep": "' . $nosep . '"
            }
        }';
        return $this->sendRequest($request, $dev);
    }

    public function deleteClaim($data, $dev = false)
    {
        $request = '{
            "metadata": {
                "method":"delete_claim"
            },
            "data": {
                "nomor_sep":"' . $data['nomor_sep'] . '",
                "coder_nik":"' . $data['coder_nik'] . '"
            }
        }';
        return $this->sendRequest($request, $dev);
    }

    public function validasiSITB($data, $dev = false)
    {
        $request = '{
            "metadata": {
                "method": "sitb_validate"
            },
            "data": {
                "nomor_sep": "' . $data['nomor_sep'] . '",
                "nomor_register_sitb": "' . $data['nomor_sitb'] . '"
            }
        }';
        return $this->sendRequest($request, $dev);
    }

    public function request($request, $dev = false)
    {
        return $this->sendRequest($request, $dev);
    }
}
