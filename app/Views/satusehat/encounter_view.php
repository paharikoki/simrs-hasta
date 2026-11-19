<html>
<link rel="stylesheet" href="<?= CSS_URL ?>adminlte.min.css">
<style>
    .my-label {
        color: gray;
        font-weight: normal !important;
        font-size: smaller;
        margin-bottom: 3px;
    }

    .my-value {
        background-color: #c9ebcaff;
        color: #116045;
        padding: 3px 10px 3px 10px;
        border-radius: 5px;
        font-weight: bold;
    }

    .my-value-id {
        background-color: #dddddd;
        color: grey;
        padding: 3px 10px 3px 10px;
        border-radius: 5px;
        font-size: smaller;
        font-weight: bold;
    }
</style>

<body>
    <div class="row m-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <p class="my-label">Nama Pasien &nbsp; : <?= $encounter->subject->reference ?></p>
                            <h4 style="color:#00B2A9;"><?= $encounter->subject->display ?></h4>
                        </div>
                        <div class="col text-right">
                            <?php if (isset($_GET['inap']) && $_GET['inap'] == 1) { ?>
                                <a href="<?= base_url('satusehat/viewEncounter?idx=' . $idxdaftar) ?>" type="button" class="btn btn-sm btn-info">View Rawat Jalan</a>
                            <?php } ?>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col">
                            <h4 style="color:#78BE20;">Encounter</h4>
                            ID : <span class="my-value-id"><?= $encounter_id ?></span>
                        </div>
                        <div class="col pt-3">
                            <p class="my-label">No. Register</p>
                            <span class="my-value"><?= $encounter->identifier[0]->value ?></span>
                        </div>
                        <div class="col pt-3">
                            <p class="my-label">Status</p>
                            <span class="my-value"><?= ucfirst($encounter->status) ?></span>
                        </div>
                    </div>
                    <hr>
                    <h5 style="color:#78BE20;">Informasi Kunjungan</h5>
                    <div class="row">
                        <div class="col-4">
                            <p class="my-label">Jenis Rawat</p>
                            <span class="my-value"><?= ucfirst($encounter->class->display) ?></span>
                        </div>

                        <?php
                        $stt_period_start = strtotime($encounter->period->start);
                        if (isset($encounter->period->end)) {
                            $stt_period_end = strtotime(@$encounter->period->end);
                            $waktu_selesai = date('j M Y H:i', $stt_period_end);
                            $durasi = round(abs($stt_period_end - $stt_period_start) / 60) . ' menit';
                        } else {
                            $waktu_selesai = '';
                            $durasi = '';
                        }
                        ?>
                        <div class="col-4">
                            <p class="my-label">Waktu Mulai</p>
                            <span class="my-value"><?= date('j M Y H:i', $stt_period_start) ?></span>
                        </div>
                        <div class="col-4">
                            <p class="my-label">Waktu Selesai</p>
                            <span class="my-value"><?= $waktu_selesai ?></span>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4">
                            <p class="my-label">Total Durasi</p>
                            <span class="my-value"><?= $durasi ?></span>
                        </div>
                        <div class="col-4">
                            <p class="my-label">Dokter Penanggung Jawab &nbsp; : <?= '' //$r1->participant[0]->individual->reference 
                                                                                    ?></p>
                            <span class="my-value"><?= $encounter->participant[0]->individual->display ?></span>
                        </div>
                        <div class="col-4">
                            <p class="my-label">Lokasi &nbsp; : <?= '' //$r1->location[0]->location->reference 
                                                                ?></p>
                            <span class="my-value"><?= $encounter->location[0]->location->display ?></span>
                        </div>
                    </div>

                    <hr>
                    <h5 style="color:#78BE20;">S - Subjective</h5>
                    <?php
                    $diagnosis = [];
                    $keluhan_utama = [];
                    $keluhan_penyerta = [];
                    $riwayat_penyakit_sekarang = [];
                    $riwayat_penyakit_terdahulu = [];

                    foreach ($condition as $row) {
                        //echo json_encode($row->resource) . '<hr>';
                        $tmp_category = $row->resource->category[0]->coding[0]->code;
                        $tmp_code_display = ['code' => $row->resource->code->coding[0]->code, 'display' => $row->resource->code->coding[0]->display, 'note' => @$row->resource->note[0]->text];

                        if ($tmp_category == "encounter-diagnosis") {
                            $diagnosis[] = $tmp_code_display;
                        } else if ($tmp_category == "chief-complaint") {
                            $keluhan_utama[] = $tmp_code_display;
                        } else if ($tmp_category == "problem-list-item") {
                            $keluhan_penyerta[] = $tmp_code_display;
                        } elseif ($tmp_category == "previous-condition") {
                            if ($row->resource->clinicalStatus->coding[0]->code == 'active') {
                                $riwayat_penyakit_sekarang[] = $tmp_code_display;
                            } elseif ($row->resource->clinicalStatus->coding[0]->code == 'inactive') {
                                $riwayat_penyakit_terdahulu[] = $tmp_code_display;
                            }
                        }
                    }

                    if (count($keluhan_utama) > 0) { ?>
                        <h5>Keluhan Utama &nbsp; <small>(<?= count($keluhan_utama) ?>)</small></h5>
                        <table class="table table-hover table-sm mb-3">
                            <?php foreach ($keluhan_utama as $row) { ?>
                                <tr>
                                    <td width="10%"><span class="my-value"><?= $row['code'] ?></span></td>
                                    <td><?= $row['display'] ?></td>
                                    <td colspan="2"><?= $row['note'] ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php }
                    if (count($keluhan_penyerta) > 0) { ?>
                        <h5>Keluhan Penyerta &nbsp; <small>(<?= count($keluhan_penyerta) ?>)</small></h5>
                        <table class="table table-hover table-sm mb-3">
                            <?php foreach ($keluhan_penyerta as $row) { ?>
                                <tr>
                                    <td width="10%"><span class="my-value"><?= $row['code'] ?></span></td>
                                    <td><?= $row['display'] ?></td>
                                    <td colspan="2"><?= $row['note'] ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php }
                    if (count($riwayat_penyakit_sekarang) > 0) { ?>
                        <h5>Riwayat Penyakit Sekarang &nbsp; <small>(<?= count($riwayat_penyakit_sekarang) ?>)</small></h5>
                        <table class="table table-hover table-sm mb-3">
                            <?php foreach ($riwayat_penyakit_sekarang as $row) { ?>
                                <tr>
                                    <td width="10%"><span class="my-value"><?= $row['code'] ?></span></td>
                                    <td><?= $row['display'] ?></td>
                                    <td colspan="2"><?= $row['note'] ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php }
                    if (count($riwayat_penyakit_terdahulu) > 0) { ?>
                        <h5>Riwayat Penyakit Terdahulu &nbsp; <small>(<?= count($riwayat_penyakit_terdahulu) ?>)</small></h5>
                        <table class="table table-hover table-sm mb-3">
                            <?php foreach ($riwayat_penyakit_terdahulu as $row) { ?>
                                <tr>
                                    <td width="10%"><span class="my-value"><?= $row['code'] ?></span></td>
                                    <td><?= $row['display'] ?></td>
                                    <td colspan="2"><?= $row['note'] ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php }

                    if (count($allergy) > 0) { ?>
                        <h5>Riwayat Alergi &nbsp; <small>(<?= count($allergy) ?>)</small></h5>
                        <table class="table table-hover table-sm mb-3">
                            <?php foreach ($allergy as $row) { ?>
                                <tr>
                                    <td width="10%"><span class="my-value"><?= $row->resource->code->coding[0]->code ?></span></td>
                                    <td><?= $row->resource->code->coding[0]->display ?></td>
                                    <td><?= $row->resource->category[0] ?></td>
                                    <td colspan="2"><?= $row->resource->code->text ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php }
                    ?>

                    <hr>
                    <h5 style="color:#78BE20;">O - Objective</h5>
                    <?php
                    $vital_sign = [];
                    $laboratory = [];
                    // echo json_encode($observation);
                    foreach ($observation as $row) {
                        //echo json_encode($row->resource) . '<hr>';
                        if ($row->resource->category[0]->coding[0]->code == "vital-signs") {
                            $vital_sign[] = [
                                'code' => $row->resource->code->coding[0]->code,
                                'display' => $row->resource->code->coding[0]->display,
                                'value' => $row->resource->valueQuantity->value,
                                'unit' => $row->resource->valueQuantity->unit,
                            ];
                        } elseif ($row->resource->category[0]->coding[0]->code == "laboratory") {
                            $laboratory[] = [
                                'code' => $row->resource->code->coding[0]->code,
                                'display' => $row->resource->code->coding[0]->display,
                                'value' => $row->resource->valueQuantity->value,
                                'unit' => $row->resource->valueQuantity->unit,
                            ];
                        }
                    }

                    if (count($vital_sign) > 0) { ?>
                        <h5>Vital Signs &nbsp; <small>(<?= count($vital_sign) ?>)</small></h5>
                        <table class="table table-hover table-sm mb-3">
                            <?php foreach ($vital_sign as $row) { ?>
                                <tr>
                                    <td width="30%"><?= $row['display'] ?> &nbsp; <span style="color:grey;"><?= $row['code'] ?></span></td>
                                    <td><span class="my-value"><?= $row['value'] ?></span> &nbsp; <?= $row['unit'] ?></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php }

                    if (count($laboratory) > 0) { ?>
                        <h5>Laboratory &nbsp; <small>(<?= count($laboratory) ?>)</small></h5>
                        <table class="table table-hover table-sm mb-3">
                            <?php foreach ($laboratory as $row) { ?>
                                <tr>
                                    <td><?= $row['display'] ?> &nbsp; <span style="color:grey;"><?= $row['code'] ?></span></td>
                                    <td><span class="my-value"><?= $row['value'] ?></span> &nbsp; <?= $row['unit'] ?></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php } ?>
                    <hr>
                    <h5 style="color:#78BE20;">A - Assessment</h5>
                    <?php
                    // $diagnosis = [];
                    // foreach ($r3 as $row) {
                    //     //echo json_encode($row->resource) . '<hr>';
                    //     if ($row->resource->category[0]->coding[0]->code == "encounter-diagnosis") {
                    //         $diagnosis[] = [
                    //             'code' => $row->resource->code->coding[0]->code,
                    //             'display' => $row->resource->code->coding[0]->display,
                    //         ];
                    //     }
                    // }

                    if (count($diagnosis) > 0) { ?>
                        <h5>Diagnosis &nbsp; <small>(<?= count($diagnosis) ?>)</small></h5>
                        <table class="table table-hover table-sm mb-3">
                            <?php foreach ($diagnosis as $row) { ?>
                                <tr>
                                    <td width="10%"><span class="my-value"><?= $row['code'] ?></span></td>
                                    <td><?= $row['display'] ?></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            <?php } ?>
                        </table>

                    <?php
                    }

                    $arrProcedure = [];
                    foreach ($procedure as $row) {
                        //echo json_encode($row->resource) . '<hr>';
                        if ($row->resource->resourceType == "Procedure") {
                            $arrProcedure[] = [
                                'code' => $row->resource->code->coding[0]->code,
                                'display' => $row->resource->code->coding[0]->display,
                            ];
                        }
                    }

                    if (count($arrProcedure) > 0) {
                    ?>
                        <h5>Procedure &nbsp; <small>(<?= count($arrProcedure) ?>)</small></h5>
                        <table class="table table-hover table-sm mb-3">
                            <?php foreach ($arrProcedure as $row) { ?>
                                <tr>
                                    <td width="10%"><span class="my-value"><?= $row['code'] ?></span></td>
                                    <td><?= $row['display'] ?></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php } ?>

                    <hr>
                    <h5 style="color:#78BE20;">P - Plan</h5>
                    <?php
                    $arrMedication = [];
                    foreach ($medication as $row) {
                        //echo json_encode($row->resource) . '<hr>';
                        if ($row->resource->resourceType == "MedicationRequest") {
                            $arrMedication[] = [
                                'code' => $row->resource->identifier[1]->value,
                                'display' => @$row->resource->medicationReference->display,
                                'value' => $row->resource->dispenseRequest->quantity->value,
                                'unit' => $row->resource->dispenseRequest->quantity->unit,
                            ];
                        }
                    }

                    if (count($arrMedication) > 0) {
                    ?>
                        <h5>Medication &nbsp; <small>(<?= count($arrMedication) ?>)</small></h5>
                        <table class="table table-hover table-sm">
                            <?php foreach ($arrMedication as $row) { ?>
                                <tr>
                                    <td><?= $row['display'] ?> &nbsp; <span style="color:grey;"><?= $row['code'] ?></span></td>
                                    <td><span class="my-value"><?= $row['value'] ?></span> &nbsp; <?= $row['unit'] ?></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php }

                    //--- DIET GIZI
                    $arrComposition = [];
                    foreach ($composition as $row) {
                        //echo json_encode($row->resource) . '<hr>';
                        if ($row->resource->resourceType == "Composition") {
                            $arrComposition[] = [
                                'code' => $row->resource->section[0]->code->coding[0]->code,
                                'display' => $row->resource->section[0]->code->coding[0]->display,
                                'value' => $row->resource->section[0]->text->div,
                            ];
                        }
                    }
                    if (count($arrComposition) > 0) {
                    ?>
                        <h5>Composition &nbsp; <small>(<?= count($arrComposition) ?>)</small></h5>
                        <table class="table table-hover table-sm">
                            <?php foreach ($arrComposition as $row) { ?>
                                <tr>
                                    <td><?= $row['display'] ?> &nbsp; <span style="color:grey;"><?= $row['code'] ?></span></td>
                                    <td><span class="my-value"><?= $row['value'] ?></span></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php }

                    //--- Prognosis / Clinical Impression

                    $arrCI = [];
                    foreach ($impression as $row) {
                        //echo json_encode($row->resource) . '<hr>';
                        if ($row->resource->resourceType == "ClinicalImpression") {
                            $arrCI[] = [
                                'code' => $row->resource->prognosisCodeableConcept[0]->coding[0]->code,
                                'display' => $row->resource->prognosisCodeableConcept[0]->coding[0]->display,
                                'value' => $row->resource->summary,
                            ];
                        }
                    }
                    if (count($arrCI) > 0) {
                    ?>
                        <h5>Clinical Impression &nbsp; <small>(<?= count($arrCI) ?>)</small></h5>
                        <table class="table table-hover table-sm">
                            <?php foreach ($arrCI as $row) { ?>
                                <tr>
                                    <td><?= $row['display'] ?> &nbsp; <span style="color:grey;"><?= $row['code'] ?></span></td>
                                    <td><span class="my-value"><?= $row['value'] ?></span></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php }

                    //--- Immunization
                    $arrImun = [];
                    foreach ($immunization as $row) {
                        if ($row->resource->resourceType == "Immunization") {
                            $arrImun[] = [
                                'code' => $row->resource->vaccineCode->coding[0]->code,
                                'display' => $row->resource->vaccineCode->coding[0]->display,
                                'value' => date('d-m-Y', strtotime($row->resource->recorded)) . ' ' . @$row->resource->statusReason->text
                            ];
                        }
                    }
                    if (count($arrImun) > 0) {
                    ?>
                        <h5>Immunization &nbsp; <small>(<?= count($arrImun) ?>)</small></h5>
                        <table class="table table-hover table-sm">
                            <?php foreach ($arrImun as $row) { ?>
                                <tr>
                                    <td><?= $row['display'] ?> &nbsp; <span style="color:grey;"><?= $row['code'] ?></span></td>
                                    <td><?= $row['value'] ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                        <?php }

                    //--- Service Request
                    if (!empty($service_request)) {
                        $arrServReq = [];
                        foreach ($service_request as $row) {
                            if ($row->resource->resourceType == "ServiceRequest") {
                                $arrServReq[] = [
                                    'code' => $row->resource->code->coding[0]->code,
                                    'display' => $row->resource->code->coding[0]->display,
                                    'value' => @$row->resource->code->text . ' ' . @$row->resource->identifier[1]->value
                                ];
                            }
                        }
                        if (count($arrServReq) > 0) {
                        ?>
                            <h5>Service Request &nbsp; <small>(<?= count($arrServReq) ?>)</small></h5>
                            <table class="table table-hover table-sm">
                                <?php foreach ($arrServReq as $row) { ?>
                                    <tr>
                                        <td><?= $row['display'] ?> &nbsp; <span style="color:grey;"><?= $row['code'] ?></span></td>
                                        <td><?= $row['value'] ?></td>
                                    </tr>
                                <?php } ?>
                            </table>
                    <?php }
                    } ?>
                </div>
            </div>
        </div>

        <script src="<?= PLUGIN_URL ?>jquery/jquery.min.js"></script>
        <script src="<?= PLUGIN_URL ?>bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>