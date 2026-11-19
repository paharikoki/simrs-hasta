<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card">
        <a href="<?= base_url('farmasilogistik/penjualannonpasien_edit'); ?>" id="btnprint" class="btn btn-info btn-xs"><i class="fa fa-plus"></i> Add Data</a>
    </div>
</section>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <form role="form" name="myform1" id="myform1" method="post">
                <div class="row match-height pb-2">
                    <?= hidden_('status', $response['status'] ?? '') ?>
                    <?= hidden_('message', $response['message'] ?? '') ?>
                    <div class="col-lg-3 col-md-3"><?= text_date('txttgl_penjualan_dari', date('d-m-Y'), '20', '', '[Tgl Penjualan Dari]') ?></div>
                    <div class="col-lg-3 col-md-3"><?= text_date('txttgl_penjualan_sampai', date('d-m-Y'), '20', '', '[Tgl Penjualan Sampai]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= select_keyval('selstatus', '', array('Proses' => 'proses', 'Obat Selesai' => 'final', 'Ambil Obat' => 'ambil'), '', 'Status') ?></div>
                    <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
                </div>
            </form>
            <?php if (session('error')) : ?>
                <div class="alert alert-danger">
                    <?= session('error') ?>
                </div>
            <?php endif; ?>
            <p>&nbsp;</p>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-lightblue">
                    <tr>
                        <th width="8%">No</th>
                        <th>KODE TRANSAKSI</th>
                        <th>NAMA PASIEN</th>
                        <th>TANGGAL PENJUALAN</th>
                        <th>TOTAL</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-lightblue">
                    <tr>
                        <th width="8%">No</th>
                        <th>KODE TRANSAKSI</th>
                        <th>NAMA PASIEN</th>
                        <th>TANGGAL PENJUALAN</th>
                        <th>TOTAL</th>
                        <th width="15%">Action</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<?= $js_notif ?>
<script src="<?=PLUGIN_URL?>jquery-ui/daterangepicker.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
$(document).ready(function() {
    let status = $('#status').val();
    let message = $('#message').val();
    if(status !== '' && status !== undefined) {
        if(status == 1) toastr.success(message);
        else toastr.error(message);
    }
    $("#txttgl_penjualan_dari" ).datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function( selectedDate ) {
            $( "#txttgl_penjualan_sampai" ).datepicker( "option", "minDate", selectedDate );
        }
    });
    $("#txttgl_penjualan_sampai" ).datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function( selectedDate ) {
            $( "#txttgl_penjualan_dari" ).datepicker( "option", "maxDate", selectedDate );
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
                                if (column === 4) {
                                    return clearFormatAngka(data);
                                }
                                if (column === 5) {
                                    return '';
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
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/penjualannonpasien_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.tgldari= $('#txttgl_penjualan_dari').val();
                data.tglsampai = $('#txttgl_penjualan_sampai').val();
                data.status = $('#selstatus').val();
            },
            "dataType": "json"
        },
        "order": [[1, "desc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
        {
            "targets": [0],
            "searchable": false,
            "orderable": false,
            "visible": true
        },  {
            "targets": [4],
            "searchable": false,
            "orderable": false
        }],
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

    $('#listdata tbody').on('click', '#btndetail', function () {
        popUp('<?=base_url()?>farmasilogistik/penjualannonpasien_detail?id=' + $(this).attr('data-id') + '&farmasi=true');
    })
}); /* e: doc ready */     
</script>
<?= $this->endSection() ?>