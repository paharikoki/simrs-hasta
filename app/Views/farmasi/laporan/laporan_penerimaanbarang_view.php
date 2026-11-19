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
                    <div class="col-lg-3 col-md-3"><?= text_date('txttgl_mulai', date('d-m-Y'), '20', '', '[Tanggal Mulai]') ?></div>
                    <div class="col-lg-3 col-md-3"><?= text_date('txttgl_akhir', date('d-m-Y'), '20', '', '[Tanggal Akhir]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
                </div>
            </form>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>NAMA SUPPLIER</th>
                        <th>NO. TERIMA</th>
                        <th>TANGGAL</th>
                        <th>NAMA BARANG</th>
                        <th>NO. FAKTUR</th>
                        <th>JUMLAH</th>
                        <th>SATUAN</th>
                        <th>HARGA</th>
                        <th>SUB TOTAL</th>
                        <th>DISKON</th>
                        <th>TOTAL</th>
                        <th>TOTAL + PPPN</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>NAMA SUPPLIER</th>
                        <th>NO. TERIMA</th>
                        <th>TANGGAL</th>
                        <th>NAMA BARANG</th>
                        <th>NO. FAKTUR</th>
                        <th>JUMLAH</th>
                        <th>SATUAN</th>
                        <th>HARGA</th>
                        <th>SUB TOTAL</th>
                        <th>DISKON</th>
                        <th>TOTAL</th>
                        <th>TOTAL + PPPN</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>/helper.farmasi.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $("#txttgl_mulai").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function( selectedDate ) {
            $("#txttgl_akhir").datepicker( "option", "minDate", selectedDate );
        }
    });
    $("#txttgl_akhir").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function( selectedDate ) {
            $("#txttgl_mulai").datepicker( "option", "maxDate", selectedDate );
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
        buttons: [
        {
            extend: 'collection',
            text: 'Export',
            className: 'btn-primary btn-xs',
            buttons: [
                'copyHtml5',
                {
                    extend: 'excelHtml5',
                    exportOptions: {
                        format: {
                            body: function (data, row, column, node) {
                                let stripped = data.toString().replace(/<[^>]*>/g, '');
                                if (column === 6 || column >= 8) {
                                    return clearFormatAngka(stripped);
                                }
                                return stripped;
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
                otable.rows(function(idx, data) {
                    return !data[1].toString().includes('Total ');
                }).select();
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
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/laporan_penerimaanbarang_getdata')?>",
            "type": "POST",
            "data": function (data) {
                data.tgldari   = $('#txttgl_mulai').val();
                data.tglsampai = $('#txttgl_akhir').val();
            },
            "dataType": "json"
        },
        "order": [[1, "desc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
            { "targets": [0], "searchable": false, "orderable": false },
            { "targets": [6], "searchable": false, "orderable": false },
            { "targets": [7], "searchable": false, "orderable": false },
            { "targets": [8], "searchable": false, "orderable": false },
            { "targets": [9], "searchable": false, "orderable": false },
            { "targets": [10], "searchable": false, "orderable": false },
            { "targets": [11], "searchable": false, "orderable": false },
            { "targets": [12], "searchable": false, "orderable": false },
            { "targets": [1, 6, 9, 11, 12], "render": function(data) { return data; } }
        ],

        "createdRow": function(row, data, index) {
            if (data[1] && data[1].toString().includes('Total ')) {
                $(row).addClass('table-warning');
                $(row).find('td').css('font-weight', 'bold');
                $(row).addClass('dt-select-disabled');
            }
        },

        "initComplete": function(){ 
            $("#listdata").show(); 
        }
    });
    
    otable.buttons().container().appendTo('#listdata_wrapper .col-sm-6:eq(0)' );

    $('#btn-filter,#btnreload').on('click',function(){ 
        otable.draw();
    });

    let searchWait = 0;
    let searchWaitInterval;
    $('.dataTables_filter input')
    .unbind() // leave empty here
    .bind('input', function(e){ //leave input
        let item = $(this);
        searchWait = 0;
        if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
            if(searchWait >= 3){
                clearInterval(searchWaitInterval);
                searchWaitInterval = '';
                searchTerm = $(item).val();
                otable.search(searchTerm).draw(); // change to new api
                searchWait = 0;
            }
            searchWait++;
        },200);
    });
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>