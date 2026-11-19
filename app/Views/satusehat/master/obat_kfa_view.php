<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Satu Sehat - Mapping Obat KFA</h3><?= card_element() ?>
        </div>
        <div class="card-body">
            <div id="overlay">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <div class="spinner"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <form role="form" name="myform1" id="myform1" method="post">
                        <div class="row mb-2">
                            <div class="col-md-2">&emsp; Cari Obat</div>
                            <div class="col-md-8"><?= text_('cari', '', '100', '', '[Cari Nama Obat]') ?></div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="row mb-1">
                                    <div class="col-md-1">Obat</div>
                                    <div class="col-md-2"><?= text_('kode_obat', '', '100', '', '[Kode Obat]') ?></div>
                                    <div class="col-md-9"><?= text_('nama_obat', '', '100', '', '[Nama Obat]') ?></div>
                                </div>

                                <!-- INSERT INTO `esirs_rshasta`.`mapping_kfa` (`ID`, `KFA3_CODE`, `KFA3_NAME`, `KFA2_CODE`, `KFA2_NAME`, `KFA1_CODE`, `KFA1_NAME`, `NUMERATOR_VALUE`, `NUMERATOR_CODE`, `NUMERATOR_SYSTEM`, `DENOMINATOR_1`, `DENOMINATOR_UCUM`, `DENOMINATOR_VALUE`, `DENOMINATOR_CODE`, `DENOMINATOR_UNIT`, `DENOMINATOR_SYSTEM`, `FORM_CODE`, `FORM_NAME`) VALUES (12014, 93012171, 'Piracetam 200 mg/mL Larutan Injeksi (NOVELL PHARMACEUTICAL LABORATORIES, 5 mL)', 92001189, 'Piracetam 200 mg/mL Larutan Injeksi', 91000781, 'Piracetam', '200', 'mg', 'http://unitsofmeasure.org', '1', 'mL', '1', 'IVSOL', 'Intravenous Solution', 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm', 'BS034', 'Larutan Injeksi'); -->
                                <div class="row mb-1">
                                    <div class="col-md-1">KFA3</div>
                                    <div class="col-md-2"><?= text_('kfa3_code', '', '100', '', '[KFA3 Code]') ?></div>
                                    <div class="col-md-9"><?= text_('kfa3_name', '', '100', '', '[KFA3 Name]') ?></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-1">KFA 2</div>
                                    <div class="col-md-2"><?= text_('kfa2_code', '', '100', '', '[KFA2 Code]') ?></div>
                                    <div class="col-md-9"><?= text_('kfa2_name', '', '100', '', '[KFA2 Name]') ?></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-1">KFA 1</div>
                                    <div class="col-md-2"><?= text_('kfa1_code', '', '100', '', '[KFA1 Code]') ?></div>
                                    <div class="col-md-9"><?= text_('kfa1_name', '', '100', '', '[KFA1 Name]') ?></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-3">Numerator</div>
                                    <div class="col-md-2"><?= text_('numerator_value', '', '100', '', '[Numerator Value]') ?></div>
                                    <div class="col-md-5"><?= text_('numerator_code', '', '100', '', '[Numerator Code]') ?></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-3"></div>
                                    <div class="col-md-7"><?= text_('numerator_system', '', '100', '', '[Numerator System]') ?></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-3">Denominator</div>
                                    <div class="col-md-2"><?= text_('denominator_value', '', '100', '', '[Denominator Value]') ?></div>
                                    <div class="col-md-5"><?= text_('denominator_code', '', '100', '', '[Denominator Code]') ?></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-3"></div>
                                    <div class="col-md-2"><?= text_('denominator_ucum', '', '100', '', '[Denominator UCUM]') ?></div>
                                    <div class="col-md-5"><?= text_('denominator_unit', '', '100', '', '[Denominator Unit]') ?></div>
                                    <div class="col-md-2"><?= text_('denominator_1', '', '100', '', '[Denominator 1]') ?></div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-md-3"></div>
                                    <div class="col-md-9"><?= text_('denominator_system', '', '100', '', '[Denominator System]') ?></div>
                                </div>

                                <div class="row mb-1">
                                    <div class="col-md-3">FORM</div>
                                    <div class="col-md-2"><?= text_('form_code', '', '100', '', '[Form Code]') ?></div>
                                    <div class="col-md-5"><?= text_('form_name', '', '100', '', '[Form Name]') ?></div>

                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="row">
                                    <div class="col-md-3"></div>
                                    <div class="col-md-9">
                                        <button type="button" class="btn btn-primary" onclick="submitdata();"><i class="fas fa-save"></i>&nbsp; Simpan Data Mapping</button> &emsp;
                                        <button type="reset" class="btn btn-default btn-sm"><i class="fas fa-redo"></i>&nbsp; Reset</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Master Mapping Obat KFA</h3>
                        </div>
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-md-2">&emsp; Cari KFA</div>
                                <div class="col-md-10"><?= text_('cariKFA', '', '100', '', '[Cari Obat KFA]') ?></div>
                            </div>
                            <table id="listdata" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%" align="center">
                                <thead class="bg-gradient-lightblue">
                                    <tr>
                                        <th>Pilih</th>
                                        <th>Nama KFA</th>
                                    </tr>
                                </thead>
                                <tbody> </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" style="display:none">
                <div class="card-header">
                    <h3 class="card-title">Hasil Mapping Obat KFA</h3>
                </div>
                <div class="card-body">
                    <table id="listhasil" class="table table-bordered table-striped table-hover table-responsive" cellspacing="0" width="100%" align="center">
                        <thead class="bg-gradient-lightblue">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Obat</th>
                                <th>KFA3</th>
                                <th>Nama KFA3</th>
                                <th>KFA2</th>
                                <th>KFA1</th>
                                <th>Numerator</th>
                                <th>Denominator</th>
                                <th>Form</th>
                                <th>Create</th>
                            </tr>

                        </thead>
                        <tbody> </tbody>

                    </table>
                </div>
            </div>

            <a href="<?= base_url('mastermapping/cek_mapping_kfa') ?>" class="btn btn-default btn-sm" target="_blank">Cek Mapping KFA</a>
            <p>&nbsp;</p>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>

<script type="text/javascript">
    var BASE_URL = '<?= base_url() ?>';

    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }

    function submitdata() {
        loading_start();
        var formData = $('#myform1').serializeArray();
        $.ajax({
            url: BASE_URL + "mastermapping/save_kfa",
            type: "POST",
            data: formData,
            dataType: "JSON",
            success: function(data) {
                loading_stop();
                if (data.status) {
                    alert('Berhasil Simpan !');
                } else {
                    alert('Gagal Simpan !');
                }
            },
            error: function(xhr, status, error) {
                loading_stop();
                alert('Error !' + error);
            }
        });
    }

    $(document).ready(function() {
        <?= $add_js ?>

        $("#cari").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: BASE_URL + "mastermapping/autocomplete_obat?term=" + request.term,
                    dataType: "json",
                    success: function(data) {
                        response(data);
                    },
                });
            },
            minLength: 3,
            height: "200px",
            select: function(event, ui) {
                $('input#nama_obat').val(ui.item.nama);
                $('input#kode_obat').val(ui.item.id);
                return false;
            },
            close: function(event, ui) {
                $(this).data().term = null;
            }
        });

        var otable = $('#listdata').DataTable({

            "processing": true,
            "serverSide": false,
            "responsive": true,
            "autoWidth": false,
            "lengthChange": true,
            "lengthMenu": [
                [15, 30, 50, -1],
                [15, 30, 50, "All"]
            ],
            "searching": true,
            "ordering": true,
            "select": {
                "style": 'single'
            },
            "order": [
                [0, 'asc']
            ],
            "ajax": {
                "url": BASE_URL + "mastermapping/list_kfa",
                "type": "POST",
                data: function(d) {
                    d.term = $('#cariKFA').val();
                },
                "dataType": "json"
            },
            "columns": [{
                    data: "ID",
                    render: function(data, type, row, meta) {
                        return type === 'display' ?
                            '<button type="button" class="pilih btn btn-success btn-sm" data-id="' + data + '" >Pilih</button>' :
                            data;
                    }
                },
                {
                    data: "NAMA"
                }
            ],
            "columnDefs": [{
                "targets": [0],
                "searchable": false,
                "orderable": false
            }, ],
            "initComplete": function() {
                $('#listdata').css('width', '100%').css('margin', 'auto');
                loading_stop();
            },
        });

        $("#cariKFA").keypress(function(e) {
            if (e.which == 13) {
                otable.ajax.reload();
            }
        });

        $(document).on('click', '.pilih', function(e) {
            $.ajax({
                url: BASE_URL + 'mastermapping/load_kfa',
                type: 'POST',
                data: {
                    'id': $(this).data('id'),
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(r) {
                    console.log(r);
                    // $('#kode').val(r.KODE);
                    // $('#nama').val(r.NAMA);
                    $('#kfa3_code').val(r.KFA3_CODE);
                    $('#kfa3_name').val(r.KFA3_NAME);
                    $('#kfa2_code').val(r.KFA2_CODE);
                    $('#kfa2_name').val(r.KFA2_NAME);
                    $('#kfa1_code').val(r.KFA1_CODE);
                    $('#kfa1_name').val(r.KFA1_NAME);
                    $('#numerator_value').val(r.NUMERATOR_VALUE);
                    $('#numerator_code').val(r.NUMERATOR_CODE);
                    $('#numerator_system').val(r.NUMERATOR_SYSTEM);
                    $('#denominator_value').val(r.DENOMINATOR_VALUE);
                    $('#denominator_code').val(r.DENOMINATOR_CODE);
                    $('#denominator_ucum').val(r.DENOMINATOR_UCUM);
                    $('#denominator_1').val(r.DENOMINATOR_1);
                    $('#denominator_unit').val(r.DENOMINATOR_UNIT);
                    $('#denominator_system').val(r.DENOMINATOR_SYSTEM);
                    $('#form_code').val(r.FORM_CODE);
                    $('#form_name').val(r.FORM_NAME);
                    loading_stop();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        async function otablehasil() { // var = ... pending
            await $('#listhasil').DataTable({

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
                    "url": BASE_URL + "mastermapping/getdata_kfa",
                    "type": "POST",
                    "dataType": "json"
                },
                "columnDefs": [{
                    "targets": [0],
                    "searchable": false,
                    "orderable": false
                }, ],
                "initComplete": function() {
                    $('#listdata').css('width', '100%').css('margin', 'auto');
                    loading_stop();
                },
            });

            otablehasil.buttons().container().appendTo('#listhasil_wrapper .col-sm-6:eq(0)');
            $('#btn-filter,#btnreload').on('click', function() {
                otablehasil.draw();
            });

        }

    });
</script>
<?= $this->endSection() ?>