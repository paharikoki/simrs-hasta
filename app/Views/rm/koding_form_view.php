<?php
echo $this->extend('tpl/main');
echo $this->section('content');
// test
?>
<style>
    .my-label-right {
        border-right: 1px solid #F0F6FF;
        padding: 0.2rem 1rem 0.2rem 1rem;
        color: #acbcd4;
    }

    .my-border-top-bottom {
        border-top: 1px solid #F0F6FF;
        border-bottom: 1px solid #F0F6FF;
    }

    .my-padding {
        padding: 0.2rem 1rem 0.2rem 1rem;
    }

    .ui-autocomplete {
        max-height: 20rem !important;
    }

    .my-thead th {
        font-size: smaller;
        color: darkgray;
        padding: 0.1rem 0.5rem 0.1rem 0.5rem;
        background-color: #F2F3F4;
    }

    .tunjuk {
        cursor: pointer;
    }
</style>

<section class="content">

    <div class="card card-outline card-info sep-active sep-input">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list-alt"></i>&nbsp; Form Koding <?= $nama_rawat ?></h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <div id="overlay">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <div class="spinner"></div>
                </div>
            </div>

            <form id="form-koding">

                <?php
                echo hidden_('id', $id);
                echo hidden_('idxdaftar', $idxdaftar);
                echo hidden_('idxpasien', $idxpasien);
                echo hidden_('norawat', $norawat);
                echo hidden_('nomr', $nomr); //$cbg_sep->NOMR
                echo hidden_('jenis_rawat', $jenis_rawat);
                echo hidden_('id_carabayar', $id_carabayar);
                echo hidden_('id_lokasi', $id_lokasi);
                echo hidden_('tanggal', $tgl_masuk);
                echo hidden_('id_carabayar', $id_carabayar);
                echo hidden_('diagnosis', $diagnosis);
                echo hidden_('prosedur', $prosedur);
                ?>


                <div class="row mb-3">
                    <div class="col-md-12">
                        <table width="100%">
                            <tr>
                                <td width="15%" align="right" class="my-label-right">Nomor Rekam Medis</td>
                                <td width="35%" class="my-padding"><?= $nomr ?></td>

                                <td width="15%" align="right" class="my-label-right">Tanggal Lahir</td>
                                <td width="35%" class="my-padding"><?= $tgl_lahir . ' &emsp; umur : &nbsp; ' . $umur . ' tahun' ?></td>
                            </tr>
                            <tr class="my-border-top-bottom">
                                <td align="right" class="my-label-right">Nama Pasien</td>
                                <td class="my-padding"><span style="font-size: larger; font-weight:bold;"><?= $nama_pasien ?></span></td>
                                <td align="right" class="my-label-right">Jenis Kelamin</td>
                                <td class="my-padding"><?= $gender == 2 ? 'Perempuan' : 'Laki-laki';  ?></td>
                            </tr>
                            <tr>
                                <td colspan="4"></td>
                            </tr>
                            <tr class="my-border-top-bottom">
                                <td align="right" class="my-label-right">Jenis Rawat</td>
                                <td class="my-padding"><?= $nama_rawat ?></td>
                                <td align=" right" class="my-label-right">Jaminan / Kelas</td>
                                <td class="my-padding"><?= $nama_carabayar . ' / ' . $kelas_rawat ?></td>
                            </tr>
                            <tr class="my-border-top-bottom">
                                <td align="right" class="my-label-right">Lokasi</td>
                                <td class="my-padding"><?= $lokasi ?></td>
                                <td align="right" class="my-label-right">Dokter</td>
                                <td class="my-padding"><?= $nama_dokter ?></td>
                            </tr>
                            <tr class="my-border-top-bottom">
                                <td align="right" class="my-label-right">Tanggal Masuk</td>
                                <td class="my-padding"><?= date('d-m-Y . H:i:s', strtotime($tgl_masuk)) ?></td>
                                <td align="right" class="my-label-right">Tanggal Keluar</td>
                                <td class="my-padding">
                                    <?php
                                    echo date('d-m-Y . H:i:s', strtotime($tgl_keluar));
                                    echo ($jenis_rawat == 1) ? ' &emsp; LOS : ' . $los . ' hari' : '';
                                    ?></td>
                            </tr>
                            <tr class="my-border-top-bottom">
                                <td align="right" class="my-label-right">Cara Masuk</td>
                                <td class="my-padding"><?= $cara_masuk ?></td>
                                <td align="right" class="my-label-right">Cara Pulang</td>
                                <td class="my-padding"><?= $cara_pulang ?></td>
                            </tr>
                            <tr>
                                <td colspan="4"></td>
                            </tr>
                            <tr class="my-border-top-bottom">
                                <td align="right" class="my-label-right">Diagnosis</td>
                                <td class="my-padding"><?= $diagnosis_text ?></td>
                                <td align="right" class="my-label-right">ICD-10</td>
                                <td class="my-padding"><?= $icd10_text ?></td>
                            </tr>
                            <tr class="my-border-top-bottom">
                                <td align="right" class="my-label-right">Tindakan Prosedur</td>
                                <td class="my-padding"><?= $prosedur_text ?></td>
                                <td align="right" class="my-label-right">ICD-9-CM</td>
                                <td class="my-padding"><?= $icd9_text ?></td>
                            </tr>
                        </table>
                        <br>
                        <div class="row">
                            <div class="col-md-6 pr-3">

                                <div class="row mb-1">
                                    <div class="col-md-11">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text text-bold">Diagnosis ICD-10</span>
                                            </div>
                                            <input type="text" id="search_diag" class="form-control" placeholder="Cari Diagnosis" style="background-color: #F0F8FF;">
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <button id="clean_search_diag" class="btn btn-sm btn-light" title="Clean Search.."><i class="fas fa-eraser"></i></button>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-diag" width="100%">
                                            <thead class="my-thead">
                                                <tr>
                                                    <th>KODE</th>
                                                    <th>DIAGNOSIS</th>
                                                    <th class="inacbg-hide">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 pl-3">
                                <div class="row mb-1">
                                    <div class="col-md-11">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text text-bold">Prosedur ICD-9-CM</span>
                                            </div>
                                            <input type="text" id="search_pros" class="form-control" placeholder="Cari Prosedur" style="background-color: #F0FFF0;">
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <button id="clean_search_pros" class="btn btn-sm btn-light" title="Clean Search.."><i class="fas fa-eraser"></i></button>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <table class="table table-bordered table-pros" width="100%">
                                            <thead class="my-thead">
                                                <tr>
                                                    <th>KODE</th>
                                                    <th>PROSEDUR</th>
                                                    <th width="5%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>




                    </div>
                </div>
            </form>
        </div>
    </div>


    <div class="row">
        <div class="col-md-8">
            <button type="button" id="save-koding" class="btn btn-warning"><i class="fa fa-save"></i>&nbsp; Simpan Data Koding </button>
        </div>
        <div class="col-md-4 text-right">
            <?php
            $btn_link = $btn_print = '';
            $print_asesmen_rawat_jalan = '<a class="dropdown-item" href="#" id="print-asesmen" >Asesmen Rawat Jalan</a>';

            if ($jenis_rawat == 2) {
                $btn_print .=
                    // '<a class="dropdown-item" href="' . base_url('pembayaran/print_kwitansi_bayar_a4?idp=' . $IDXPASIEN . '&norawat=' . $NORAWAT) . '" target="_blank">Billing Rawat Jalan</a>' .
                    $print_asesmen_rawat_jalan .
                    '<a class="dropdown-item" href="' . base_url('browse/riwayat_pasien/' . $IDXDAFTAR . '/' . $IDXPASIEN) . '" target="_blank">CPPT Rawat Jalan (Riwayat)</a>' .
                    '<a class="dropdown-item" href="' . base_url('cetak/print_ringkasan_pulang_rajal?idp=' . $IDXPASIEN . '&idx=' . $IDXDAFTAR . '&print=ok') . '" target="_blank">Resume / Ringkasan Pulang</a>';
                $btn_link = '<button type="button" id="link-asesmen" class="btn btn-default"><i class="far fa-list-alt"></i>&nbsp; Form Asesmen Medis</button>&nbsp; ';
            } else {
                $btn_print .=
                    // '<a class="dropdown-item" href="' . base_url('pembayaran/print_kwitansi_bayar_ranap?idp=' . $IDXPASIEN . '&norawat=' . $NORAWAT) . '" target="_blank">Billing Rawat Inap</a>' .
                    '<a class="dropdown-item" href="' . base_url('rawatinap/print_asmedis_ranap?ida=' . $ID_ADMISSION . '&print=ok') . '" target="_blank">Asesmen Awal Rawat Inap</a>' .
                    $print_asesmen_rawat_jalan .
                    '<a class="dropdown-item" href="' . base_url('cetak/print_ringkasan_pulang?ida=' . $ID_ADMISSION . '&print=ok') . '" target="_blank">Ringkasan Pulang</a>' .
                    '<a class="dropdown-item" href="' . base_url('cetak/print_form_cppt?idp=' . $IDXPASIEN . '&idx=' . $IDXDAFTAR . '&print=ok') . '" target="_blank">CPPT Rawat Inap</a>' .
                    '<a class="dropdown-item" href="' . base_url('registrasi/surat_masukrs?ida=' . $ID_ADMISSION) . '" target="_blank">Surat Pengantar Rawat Inap</a>';
                $btn_link = '<button id="dd-asesmen" type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="far fa-list-alt"></i>&nbsp; Form Asesmen Medis </button>&nbsp; ' .
                    '<div class="dropdown-menu" aria-labelledby="dd-asesmen">' .
                    '<a class="dropdown-item" href="' . base_url('rawatinap/asmedis_ranap?ida=' . $ID_ADMISSION) . '" target="_blank">Form Asesmen Medis Rawat Inap</a>' .
                    '<a class="dropdown-item" href="#" id="link-asesmen">Form Asesmen Medis Rawat Jalan</a></div>';
            }
            echo $btn_link;
            ?>
            <span class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" id="dd-print" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-print"></i>&nbsp; Print Link Dokumen
                </button>
                <div class="dropdown-menu" aria-labelledby="dd-print">
                    <?= $btn_print ?>
                    <div id="list-print"></div>
                </div>
            </span>
        </div>
    </div>

</section>

<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>moment/moment-timezone-with-data.min.js"></script>
<link href="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>

<script type="text/javascript">
    var BASE_URL = '<?= base_url() ?>';
    var diagnosis = [];
    var prosedur = [];

    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }

    function deleteDiag(index) {
        diagnosis.splice(index, 1);
        listDiag();
    }

    function setPrimerDiag(index) {
        const item = diagnosis.splice(index, 1)[0];
        diagnosis.unshift(item);
        listDiag();
    }

    function listDiag() {
        let list = '';
        let count = 1;
        diagnosis.forEach((diag, index) => {
            if (count == 1) {
                status = '<span class="badge bg-primary">Primer</span>';
                setPrim = '';
            } else {
                status = '<span class="badge bg-secondary">Sekunder</span>';
                setPrim = `<i class="fas fa-arrow-alt-circle-up text-primary tunjuk" onClick="setPrimerDiag(${index})" title="Set Primary"></i>`;
            }
            list += `<tr>
                    <td><b>${diag.value}</b></td>
                    <td>${diag.desc} &nbsp;${status}${diag.message}</td>
                    <td class="inacbg-hide"><i class="fas fa-trash-alt text-danger tunjuk" onClick="deleteDiag(${index})" title="Hapus Data"></i> &nbsp; ${setPrim}</td>
                </tr>`;
            count++;
        });
        $('.table-diag tbody').html(list);
    }

    function deletePros(index) {
        prosedur.splice(index, 1);
        listPros();
    }

    function listPros() {
        let list = '';
        prosedur.forEach((pros, index) => {
            list += `<tr>
                    <td><b>${pros.value}</b></td>
                    <td>${pros.desc}${pros.message}</td>
                    <td class="inacbg-hide"><i class="fas fa-trash-alt text-danger tunjuk" onClick="deletePros(${index})" title="Hapus Data"></i> &nbsp;</td>
                </tr>`;
        });
        $('.table-pros tbody').html(list);
    }

    function loadINACBG(kode, system) {
        $.ajax({
            url: BASE_URL + 'rekammedis/ajaxINACBG',
            type: 'POST',
            dataType: "json",
            data: {
                kode: kode,
                system: system
            },
            success: function(data) {
                //console.log(data);
                if (system == 'ICD10') {
                    diagnosis = data;
                    listDiag();
                } else {
                    prosedur = data;
                    listPros();
                }
            },
            error: function(xhr, status, error) {
                console.log("Error: " + error);
            }
        });

    }



    $(document).ready(function() {

        loadINACBG($('#diagnosis').val(), 'ICD10');
        loadINACBG($('#prosedur').val(), 'ICD9');

        <?php
        if (isset($_SESSION['toast_message'])) {
            if ($_SESSION['toast_status']) {
                echo 'toastr.success("' . $_SESSION['toast_message'] . '");';
            } else {
                echo 'toastr.error("' . $_SESSION['toast_message'] . '");';
            }
        }
        ?>

        $("#save-koding").on('click', function() {

            var formData = $('#form-koding').serializeArray();
            var aDiag = [];
            $.each(diagnosis, function(i, v) {
                aDiag.push(v.value);
            });
            formData.push({
                name: 'diagnosis',
                value: aDiag.join('#')
            });

            var aProc = [];
            $.each(prosedur, function(i, v) {
                aProc.push(v.value);
            });
            formData.push({
                name: 'prosedur',
                value: aProc.join('#')
            });

            $.ajax({
                url: BASE_URL + 'rekammedis/saveKoding',
                type: 'POST',
                data: formData,
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    console.log(response);
                    loading_stop();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })

        });


        $("#search_diag").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: BASE_URL + 'rekammedis/autocomplete_diagnosis',
                    dataType: "json",
                    data: {
                        query: request.term
                    },
                    success: function(data) {
                        response(data);
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 2,
            select: function(event, ui) {
                var notif = '';
                if (ui.item.VALIDCODE == 0) {
                    notif = 'Tidak bisa digunakan untuk coding (header)';
                }
                if (notif != '') {
                    toastr.error(notif);
                } else {
                    diagnosis.push({
                        value: ui.item.value,
                        desc: ui.item.desc,
                        message: ''
                    });
                    listDiag();
                    $("#search_diag").val('');
                }
                return false;
            }
        });

        $("#search_pros").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: BASE_URL + 'rekammedis/autocomplete_prosedur',
                    dataType: "json",
                    data: {
                        query: request.term
                    },
                    success: function(data) {
                        response(data);
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 2, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                var notif = '';
                if (ui.item.VALIDCODE == 0) {
                    notif = 'Tidak bisa digunakan untuk coding (header)';
                }
                if (notif != '') {
                    toastr.error(notif);
                } else {
                    prosedur.push({
                        value: ui.item.value,
                        desc: ui.item.desc,
                        message: ''
                    });
                    listPros();
                    $("#search_pros").val('');
                }
                return false;
            }
        });

        $("#clean_search_diag").on('click', function() {
            $("#search_diag").val("");
        });
        $("#clean_search_pros").on('click', function() {
            $("#search_pros").val("");
        });


        function linkAsesmen(type) {
            var vUrl = BASE_URL + 'rekammedis/linkAsesmen?idklinik=<?= $id_lokasi ?>&type=' + type;
            $.get(vUrl, function(response) {
                if (type == 1) {
                    vUrl = BASE_URL + response + '<?php echo '?idx=' . $IDXDAFTAR . '&idp=' . $IDXPASIEN . '&baru=' . $kasus_baru; ?>';
                } else {
                    vUrl = BASE_URL + response + '<?php echo '?idp=' . $IDXPASIEN . '&idx=' . $IDXDAFTAR . '&print=ok'; ?>';
                }
                window.open(vUrl, '_blank');
            });
        }

        $('#link-asesmen').on('click', function() {
            linkAsesmen('1');
        });
        $('#print-asesmen').on('click', function() {
            linkAsesmen('<?php echo $id_lokasi == 14 ? '2.' . $kasus_baru : '1.' . $kasus_baru; ?>');
        });

    });
</script>
<?= $this->endSection() ?>