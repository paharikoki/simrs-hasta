<?php

use App\Models\Mapp;
use App\Libraries\Lsimrs;

$this->mapp = new Mapp();
$this->request = \Config\Services::request();
$this->simrs = new Lsimrs();

echo $this->extend('tpl/main');
echo $this->section('content');

?>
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

<?php
echo $this->endSection('content');
echo $this->section('add_script');
?>
<script>
    $(document).ready(function() {
        <?= $add_js ?>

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
                "url": "<?= base_url('rekammedis/koding_data') ?>",
                "type": "POST",
                "data": function(data) {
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
                "dataType": "json"
            },
            // "order": [
            //     [2, "desc"]
            // ],
            "lengthMenu": [
                [15, 30, 50, -1],
                [15, 30, 50, "All"]
            ],
            "columnDefs": [{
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
            "initComplete": function() {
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


        //
    });
</script>
<?= $this->endSection() ?>