<?php

use App\Models\Mapp;
use App\Libraries\Lsimrs;

$this->mapp = new Mapp();
$this->request = \Config\Services::request();
$this->simrs = new Lsimrs();

echo $this->extend('tpl/main');
echo $this->section('content');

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
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data <?= $rawat == 1 ? 'Rawat Inap' : 'Rawat Jalan' ?></h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">

            <form method="get" id="myform" name="myform" action="">
                <?php
                echo hidden_('txtshift', 1);
                echo hidden_('rawat', $rawat);
                echo hidden_('periode', $periode);
                ?>
                <div class="row match-height pb-2">
                    <div class="col-md-3"><?= text_('txtnorm', '', '8', '', '[NO RM]') ?></div>
                    <div class="col-md-3"><?= text_('txtnama', '', '100', '', '[Nama Pasien]') ?></div>
                    <div class="col-md-1 text-right">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="chkperiode" name="chkperiode" value="1">
                            <label class="form-check-label" for="chkperiode">Periode <?= $rawat == 1 ? 'KRS' : '' ?></label>
                        </div>
                    </div>
                    <div class="col-md-2"><?= text_date('txttgl1', date('d-m-Y'), '10', '', '[Tanggal Pulang 1]') ?></div>
                    <div class="col-md-2"><?= text_date('txttgl2', date('d-m-Y'), '10', '', '[Tanggal Pulang 2]') ?></div>
                </div>
                <div class="row match-height pb-2">
                    <div class="col-lg-3 col-md-3">
                        <?php if ($rawat == 2) {
                            echo $this->simrs->poliklinik();
                        } else {
                            echo $this->simrs->get_ruang();
                        } ?></div>
                    <div class="col-lg-3 col-md-3"><?= $this->simrs->penjamin() ?></div>
                    <div class="col-lg-3 col-md-3 text-center"><?= btn_filter_small() ?></div>
                    <div class="col-lg-2 col-md-2">
                        <?= btn_custom_small('btnreload', 'Reload Data', 'btn-success', '<i class="fas fa-sync-alt"></i>') ?>
                    </div>
                </div>

            </form>
            <p>&nbsp;</p>

            <table id="listdata" class="table table-bordered table-striped" cellspacing="0" width="98%" align="center">
                <thead>
                    <?php
                    if ($rawat == 1) {
                        $thTgl = 'Tanggal KRS';
                        $tmTgl = 'Tanggal Masuk';
                        $thBL = '';
                        $thLokasi = 'Ruang';
                    } else {
                        $thTgl = 'Tanggal';
                        $thBL = 'Kasus';
                        $thLokasi = 'Poli';
                    }
                    ?>
                    <tr class="bg-gradient-lightblue">
                        <th width="3%">No</th>
                        <th>Proses</th>
                        <?= $rawat == 1 ? '<th>' . $tmTgl . '</th>' : '' ?>
                        <th><?= $thTgl ?></th>
                        <th>No RM</th>
                        <th>Nama&nbsp;Pasien&emsp;&emsp;&emsp;</th>
                        <th>Umur</th>
                        <th><?= $thBL ?></th>
                        <th><?= $thLokasi ?>&nbsp;/&nbsp;Dokter&emsp;&emsp;&emsp;</th>
                        <!-- <th>Dokter</th> -->
                        <th>Cara Bayar</th>
                        <th>Keluar</th>
                        <th>Dx.1</th>
                        <th>Dx.2</th>
                        <th>Dx.3</th>
                        <th>Dx.4</th>
                        <th>Dx.5</th>
                        <th>Tx.1</th>
                        <th>Tx.2</th>
                        <th>Tx.3</th>
                        <th>Tx.4</th>
                        <th>Tx.5</th>
                        <th>Koder</th>
                        <th>dibuat</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <p>&nbsp;</p>
        </div>
    </div>


</section>

<div class="modal fade" id="modal-koding">
    <div class="modal-dialog" style="max-width: 70%">
        <div class="modal-content">
            <div class="modal-header pt-1 pb-1">
                <h5 class="modal-title">
                <i class="fas fa-th-list"></i>&nbsp; Form Koding</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-koding">

                    <input type="hidden" id="id" name="id">
                    <input type="hidden" id="idxdaftar" name="idxdaftar">
                    <input type="hidden" id="idxpasien" name="idxpasien">
                    <input type="hidden" id="id_admission" name="id_admission">
                    <input type="hidden" id="norawat" name="norawat">
                    <input type="hidden" id="nomr" name="nomr">
                    <input type="hidden" id="jenis_rawat" name="jenis_rawat">
                    <input type="hidden" id="id_carabayar" name="id_carabayar">
                    <input type="hidden" id="id_lokasi" name="id_lokasi">
                    <input type="hidden" id="tanggal" name="tanggal">
                    <input type="hidden" id="diagnosis" name="diagnosis">
                    <input type="hidden" id="prosedur" name="prosedur">
                    <input type="hidden" id="kasus_baru" name="kasus_baru">

                    <div class="row">
                        <div class="col-md-12">
                            <table width="100%">
                                <tr>
                                    <td width="15%" align="right" class="my-label-right">Nomor Rekam Medis</td>
                                    <td width="35%" class="my-padding"><span id="_nomr"></span></td>

                                    <td width="15%" align="right" class="my-label-right">Tanggal Lahir</td>
                                    <td width="35%" class="my-padding"><span id="_tgl_lahir"></span></td>
                                </tr>
                                <tr class="my-border-top-bottom">
                                    <td align="right" class="my-label-right">Nama Pasien</td>
                                    <td class="my-padding"><span style="font-size: larger; font-weight:bold;" id="_nama_pasien"></span></td>
                                    <td align="right" class="my-label-right">Jenis Kelamin</td>
                                    <td class="my-padding"><span id="_jenis_kelamin"></span></td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                </tr>
                                <tr class="my-border-top-bottom">
                                    <td align="right" class="my-label-right">Jenis Rawat</td>
                                    <td class="my-padding"><span id="_nama_rawat"></span></td>
                                    <td align=" right" class="my-label-right">Jaminan / Kelas</td>
                                    <td class="my-padding"><span id="_carabayar_kelas"></span></td>
                                </tr>
                                <tr class="my-border-top-bottom">
                                    <td align="right" class="my-label-right">Lokasi</td>
                                    <td class="my-padding"><span id="_lokasi"></span></td>
                                    <td align="right" class="my-label-right">Dokter</td>
                                    <td class="my-padding"><span id="_nama_dokter"></span></td>
                                </tr>
                                <tr class="my-border-top-bottom">
                                    <td align="right" class="my-label-right">Tanggal Masuk</td>
                                    <td class="my-padding"><span id="_tgl_masuk"></span></td>
                                    <td align="right" class="my-label-right">Tanggal Keluar</td>
                                    <td class="my-padding"><span id="_tgl_keluar"></span><span id="los"></span></td>
                                </tr>
                                <tr class="my-border-top-bottom">
                                    <td align="right" class="my-label-right">Cara Masuk</td>
                                    <td class="my-padding"><span id="_cara_masuk"></span></td>
                                    <td align="right" class="my-label-right">Cara Pulang</td>
                                    <td class="my-padding"><span id="_cara_pulang"></span></td>
                                </tr>
                                <tr>
                                    <td colspan="4"></td>
                                </tr>
                                <tr class="my-border-top-bottom">
                                    <td align="right" class="my-label-right">Diagnosis</td>
                                    <td class="my-padding"><span id="_diagnosis_text"></span></td>
                                    <td align="right" class="my-label-right">ICD-10</td>
                                    <td class="my-padding"><span id="_icd10_text"></span></td>
                                </tr>
                                <tr class="my-border-top-bottom">
                                    <td align="right" class="my-label-right">Tindakan Prosedur</td>
                                    <td class="my-padding"><span id="_prosedur_text"></span></td>
                                    <td align="right" class="my-label-right">ICD-9-CM</td>
                                    <td class="my-padding"><span id="_icd9_text"></span></td>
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
                                            <table id="table-diag" class="table table-bordered" width="100%">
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
                                            <table id="table-pros" class="table table-bordered" width="100%">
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
            <div class="modal-footer">
                <div class="spinner-border text-primary" role="status" style="display: none;" id="spinner-loading">
                    <span class="sr-only">Loading...</span>
                </div>&emsp;&emsp;&emsp;&emsp;
                <button type="button" id="save-koding" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp; Simpan Data Koding </button>&emsp;&emsp; 
                <span class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dd-link" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-link"></i>&nbsp; Link Dokumen
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dd-link">
                        <!-- RAWAT JALAN -->
                        <a class="dropdown-item" href="#" onclick="linkDokumen(1);">Form Asesmen Rawat Jalan</a>
                        <a class="dropdown-item" href="#" onclick="linkDokumen(2);">Print Asesmen Rawat Jalan</a>
                        <a class="dropdown-item" href="#" onclick="linkDokumen(3);">Riwayat Pasien</a>
                        <a class="dropdown-item" href="#" onclick="linkDokumen(4);">Print Ringkasan Pulang</a>
                        <!-- RAWAT INAP -->
                         <div class="dropdown-divider item-ranap"></div>
                        <a class="dropdown-item item-ranap" href="#" onclick="linkDokumen(5);">Form Asesmen Rawat Inap</a>
                        <a class="dropdown-item item-ranap" href="#" onclick="linkDokumen(6);">Print Asesmen Rawat Inap</a>
                        <a class="dropdown-item item-ranap" href="#" onclick="linkDokumen(7);">Print Ringkasan Pulang Rawat Inap</a>
                        <a class="dropdown-item item-ranap" href="#" onclick="linkDokumen(8);">Print CPPT Rawat Inap</a>
                    </div>
                </span>&emsp;&emsp;             
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
          </div>
    </div>
</div>

<?php
echo $this->endSection('content');
echo $this->section('add_script');
?>
<script type="text/javascript">
    <?= $add_js ?>
    var BASE_URL = "<?= base_url() ?>";

    var diagnosis = [];
    var prosedur = [];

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
        $('#table-diag > tbody').html(list);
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
        $('#table-pros > tbody').html(list);
    }

    function linkDokumen(item) {
        var jenis_rawat = $('#jenis_rawat').val();
        var idxdaftar = $('#idxdaftar').val();
        var idxpasien = $('#idxpasien').val();
        var id_admission = $('#id_admission').val();
        var id_lokasi = $('#id_lokasi').val();
        var kasus_baru = $('#kasus_baru').val();

        switch(item) {
        case 1:
        case 2: 
            var print = item == 2 ? 1 : 0;
            var vUrl = BASE_URL + 'rekammedis/linkAsesmen?idklinik=' + id_lokasi + '&print=' + print + '&idx=' + idxdaftar + '&idp=' + idxpasien + '&baru=' + kasus_baru;
            $.get(vUrl, function(response) {
                window.open(response, '_blank');
            });
            break;
        case 3:
            window.open(BASE_URL + 'browse/riwayat_pasien/' + idxdaftar + '/' + idxpasien, '_blank');
            break;
        case 4:
            window.open(BASE_URL + 'cetak/print_ringkasan_pulang_rajal?idp=' +idxpasien + '&idx=' +idxdaftar, '_blank');
            break;
        case 5:
            window.open(BASE_URL + 'rawatinap/asmedis_ranap?ida=' +id_admission, '_blank');
            break;
        case 6:
            window.open(BASE_URL + 'rawatinap/print_asmedis_ranap?ida=' +id_admission, '_blank');
            break;
        case 7:
            window.open(BASE_URL + 'cetak/print_ringkasan_pulang?ida=' +id_admission, '_blank');
            break;
        case 8:
            window.open(BASE_URL + 'cetak/print_form_cppt?idp=' +idxpasien + '&idx=' +idxdaftar, '_blank');
            break;
        }
    }

    $(document).ready(function() {

        $('#chkperiode').prop('checked', true);

        $("#txttgl1").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            yearRange: "-10:+0",
            defaultDate: "+1w",
            changeMonth: true,
            numberOfMonths: 1,
            onClose: function(selectedDate) {
                $("#txttgl2").datepicker("option", "minDate", selectedDate);
            }
        });
        $("#txttgl2").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            yearRange: "-10:+0",
            defaultDate: "+1w",
            changeMonth: true,
            numberOfMonths: 1,
            onClose: function(selectedDate) {
                $("#txttgl1").datepicker("option", "maxDate", selectedDate);
            }
        });

        var otable = $("#listdata").DataTable({
            dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
            "processing": true,
            "serverSide": true,
            "responsive": true,
            "autoWidth": false,
            orderCellsTop: "true",
            fixedHeader: "true",
            // select: "true",
            buttons: [{
                    extend: 'collection',
                    text: 'Export',
                    className: 'btn-primary btn-xs',
                    buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
                },
                {
                    text: 'Select all',
                    className: 'btn btn-xs',
                    action: function() {
                        otable.rows().select();
                    }
                },
                {
                    text: 'Select none',
                    className: 'btn btn-xs btn-default',
                    action: function() {
                        otable.rows().deselect();
                    }
                },
                {
                    extend: 'colvis',
                    text: 'ColVis',
                    className: 'btn btn-xs btn-primary'
                }
            ],
            "ajax": {
                url: BASE_URL + "rekammedis/koding_data",
                type: "POST",
                data: function(data) {

                    data.rawat = $('#rawat').val();
                    //data.dokter = $('select#seldokter').val();
                    //data.jenispx = $('select#seljenis_px').val();
                    data.norm = $('#txtnorm').val();
                    data.nama = $('#txtnama').val();
                    data.tgl1 = $('#txttgl1').val();
                    data.tgl2 = $('#txttgl2').val();
                    data.periode = $('#chkperiode').prop('checked') ? 1 : 0;
                    data.klinik = $('select#selklinik').val();
                    data.kamar = $('select#selkamar').val();
                    data.penjamin = $('select#selpenjamin').val();
                    console.log(data);
                },
                dataType: "json"
            },
            // "order": [
            //     [2, "desc"]
            // ],
            lengthMenu: [
                [15, 30, 50, -1],
                [15, 30, 50, "All"]
            ],
            columnDefs: [{
                    "targets": [0],
                    "searchable": false,
                    "orderable": false,
                    "visible": true
                }, {
                    "targets": [1],
                    "searchable": false,
                    "orderable": false,
                    "visible": true
                },
                <?= $rawat == 1 ? '{ targets:6,visible:false}' : '' ?>
            ],
            initComplete: function() {
                $("#listdata").show();
            }
        });
        otable.buttons().container()
            .appendTo('#listdata_wrapper .col-sm-6:eq(0)');
        $('#btn-filter,#btnreload').on('click', function() {
            otable.draw();
        });

        var searchWait = 0;
        var searchWaitInterval;
        $('.dataTables_filter input')
            .unbind() // leave empty here
            .bind('input', function(e) { //leave input
                var item = $(this);
                searchWait = 0;
                if (!searchWaitInterval) searchWaitInterval = setInterval(function() {
                    if (searchWait >= 3) {
                        clearInterval(searchWaitInterval);
                        searchWaitInterval = '';
                        searchTerm = $(item).val();
                        otable.search(searchTerm).draw(); // change to new api
                        searchWait = 0;
                    }
                    searchWait++;
                }, 200);
            });

        $('#chkperiode').on('change', function() {
            if ($(this).prop('checked')) {
                $('#txttgl1').prop('disabled', false);
                $('#txttgl2').prop('disabled', false);
            } else {
                $('#txttgl1').prop('disabled', true);
                $('#txttgl2').prop('disabled', true);
            }
        });

        //region FORM
        var nomor_button = '';

        $(document).on('click', '.btn-proses', function(e) {
            $.ajax({
                url: BASE_URL + 'rekammedis/getKoding',
                type: 'POST',
                data:{
                    rawat:$(this).data('rawat'),
                    idx:$(this).data('idx')
                },
                dataType: 'json',
                beforeSend: function() {
                   $('#spinner-loading').show();
                },
                success: function(data) {
                    // console.log(data);
                    $('#modal-koding').modal('show');

                    $('#id').val(data.id);
                    $('#idxdaftar').val(data.idxdaftar);
                    $('#idxpasien').val(data.idxpasien);
                    $('#id_admission').val(data.id_admission);
                    $('#norawat').val(data.norawat);
                    $('#nomr').val(data.nomr);
                    $('#jenis_rawat').val(data.jenis_rawat);
                    $('#id_carabayar').val(data.id_carabayar);
                    $('#id_lokasi').val(data.id_lokasi);
                    $('#tanggal').val(data.tanggal);
                    $('#diagnosis').val(data.diagnosis);
                    $('#prosedur').val(data.prosedur);
                    $('#kasus_baru').val(data.kasus_baru);
                    if(data.jenis_rawat==1){
                        $('.item-ranap').show();
                    }else{
                        $('.item-ranap').hide();
                    }

                    $('#_nomr').text(data.nomr);
                    $('#_tgl_lahir').html(data.tgl_lahir + ' &emsp;umur : ' + data.umur + ' ' + data.umur_satuan);
                    $('#_nama_pasien').text(data.nama_pasien);
                    $('#_jenis_kelamin').text(data.jenis_kelamin);
                    $('#_nama_rawat').text(data.nama_rawat);
                    $('#_carabayar_kelas').text(data.carabayar_kelas);
                    $('#_lokasi').text(data.lokasi);
                    $('#_nama_dokter').text(data.nama_dokter);
                    $('#_tgl_masuk').text(data.tgl_masuk);
                    $('#_tgl_keluar').text(data.tgl_keluar);
                    $('#_los').text(data.los);
                    $('#_cara_masuk').text(data.cara_masuk);
                    $('#_cara_pulang').text(data.cara_pulang);
                    $('#_diagnosis_text').text(data.diagnosis_text);
                    $('#_icd10_text').text(data.icd10_text);
                    $('#_prosedur_text').text(data.prosedur_text);
                    $('#_icd9_text').text(data.icd9_text);
                    $('#table-diag > tbody').html('');
                    diagnosis = data.diagnosis_data;
                    listDiag();
                    $('#table-pros > tbody').html('');
                    prosedur = data.prosedur_data;
                    listPros();
                    $('#spinner-loading').hide();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })

        });

        $("#save-koding").on('click', function() {

            var formData = $('#form-koding').serializeArray();
            var idxdaftar = $('#idxdaftar').val();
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
                    $('#spinner-loading').show();
                },
                success: function(response) {
                    // console.log(response);
                    $('#btn-proses-' + idxdaftar).removeClass('btn-primary');
                    if (response.status){
                        $('#btn-proses-' + idxdaftar).addClass('btn-warning');
                        $('#btn-proses-' + idxdaftar).text('Simpan');
                        toastr.success(response.message);
                    }else{
                        $('#btn-proses-' + idxdaftar).addClass('btn-danger');
                        $('#btn-proses-' + idxdaftar).text('Gagal');
                        toastr.error(response.message);
                    }
                    $('#spinner-loading').hide();
                    $('#modal-koding').modal('hide');
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    $('#spinner-loading').hide();
                    $('#modal-koding').modal('hide');
                    $('#btn-proses-' + idxdaftar).removeClass('btn-primary');
                    $('#btn-proses-' + idxdaftar).addClass('btn-danger');
                    $('#btn-proses-' + idxdaftar).text('Gagal');
                    toastr.error('Gagal menyimpan data');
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

});
</script>
<?= $this->endSection() ?>

