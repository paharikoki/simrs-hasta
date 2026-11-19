<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;

$helper = new BpjsHelper();
?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body">
            <form role="form" name="myform1" id="myform1" method="post">
                <div class="row match-height pb-2">
                    <div class="col-lg-3 col-md-3"><?= text_date('txttgl_dari', date('d-m-Y'), '20', '', '[Tgl Penerimaan Dari]') ?></div>
                    <div class="col-lg-3 col-md-3"><?= text_date('txttgl_sampai', date('d-m-Y'), '20', '', '[Tgl Penerimaan Sampai]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= $helper->select_keyval('selstatus', '', $helper->status_po(), '', 'Status') ?></div>
                    <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
                </div>
            </form>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>KODE TERIMA</th>
                        <th>KODE PESANAN</th>
                        <th>NO FAKTUR</th>
                        <th>SUPPLIER</th>
                        <th>TGL TERIMA</th>
                        <th>CATATAN</th>
                        <th>STATUS</th>
                        <th>RECEIVED BY</th>
                        <th>TAGIHAN SISTEM</th>
                        <th>SELISIH</th>
                        <th>TAGIHAN FAKTUR</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>KODE TERIMA</th>
                        <th>KODE PESANAN</th>
                        <th>NO FAKTUR</th>
                        <th>SUPPLIER</th>
                        <th>TGL TERIMA</th>
                        <th>CATATAN</th>
                        <th>STATUS</th>
                        <th>RECEIVED BY</th>
                        <th>TAGIHAN SISTEM</th>
                        <th>SELISIH</th>
                        <th>TAGIHAN FAKTUR</th>
                        <th width="15%">Action</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#txttgl_dari").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            yearRange: "-1:+0",
            defaultDate: "+1w",
            changeMonth: true,
            numberOfMonths: 1,
            onClose: function(selectedDate) {
                $("#txttgl_sampai").datepicker("option", "minDate", selectedDate);
            }
        });
        $("#txttgl_sampai").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            yearRange: "-1:+0",
            defaultDate: "+1w",
            changeMonth: true,
            numberOfMonths: 1,
            onClose: function(selectedDate) {
                $("#txttgl_dari").datepicker("option", "maxDate", selectedDate);
            }
        });
        let otable = $("#listdata").DataTable({
            dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
            "processing": true,
            "serverSide": true,
            "responsive": true,
            "autoWidth": false,
            orderCellsTop: "true",
            fixedHeader: "true",
            select: "true",
            buttons: [{
                    extend: 'collection',
                    text: 'Export',
                    className: 'btn-primary btn-xs',
                    buttons: [
                        'copyHtml5',
                        {
                            extend: 'excelHtml5',
                            exportOptions: {
                                format: {
                                    body: function(data, row, column, node) {
                                        if ([9, 10, 11].includes(column)) {
                                            return clearFormatAngka(data);
                                        }
                                        return data;
                                    }
                                }
                            }
                        },
                        'csvHtml5',
                        'pdfHtml5'
                    ]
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
                "url": "<?= base_url('farmasilogistik/penerimaanbarang_getdata') ?>",
                "type": "POST",
                "data": function(data) {
                    data.tgldari = $('#txttgl_dari').val();
                    data.tglsampai = $('#txttgl_sampai').val();
                    data.status = $('#selstatus').val();
                },
                "dataType": "json"
            },
            "order": [
                [1, "desc"]
            ],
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
                "targets": [12],
                "searchable": false,
                "orderable": false
            }],
            "initComplete": function() {
                $("#listdata").show();
            }
        });

        otable.buttons().container().appendTo('#listdata_wrapper .col-sm-6:eq(0)');

        $('#btn-filter,#btnreload').on('click', function() {
            otable.draw();
        });

        let searchWait = 0;
        let searchWaitInterval;
        $('.dataTables_filter input')
            .unbind() // leave empty here
            .bind('input', function(e) { //leave input
                let item = $(this);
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
        $('#listdata tbody').on('click', '#btndetail', function() {
            popUp('<?= base_url() ?>farmasilogistik/penerimaanbarang_detail?id=' + $(this).attr('data-id'));
        })
        $('#listdata tbody').on('click', '#btnretur', function(event) {
            event.preventDefault();
            popUp('<?= base_url() ?>farmasilogistik/form_pengembalianbarang?id=' + $(this).attr('data-id'));
        })
    }); /* e: doc ready */
</script>
<?= $this->endSection() ?>