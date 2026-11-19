<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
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
                    <div class="col-lg-2 col-md-2"><?= text_date('txttgl_penjualan_dari', date('d-m-Y'), '20', '', '[Tgl Penjualan Dari]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= text_date('txttgl_penjualan_sampai', date('d-m-Y'), '20', '', '[Tgl Penjualan Sampai]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= select_keyval('selstatus', '', array('Pending/Proses Penjualan' => '0', 'Selesai Penjualan' => '1'), '', 'Status') ?></div>
                    <div class="col-lg-2 col-md-2"><?= select_keyval('selkronis', '', array('Kronis' => 1, 'Non Kronis' => 0), '', 'Kronis') ?></div>
                    <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
                </div>
            </form>
            <p>&nbsp;</p>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th>KODE RM (NORESEP)</th>
                        <th>NO. MR</th>
                        <th>KODE TRANSAKSI</th>
                        <th>NAMA PASIEN</th>
                        <th>CARA BAYAR</th>
                        <th>KLINIK</th>
                        <th>TGL PENJUALAN</th>
                        <th>DEPO</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th>KODE RM (NORESEP)</th>
                        <th>NO. MR</th>
                        <th>KODE TRANSAKSI</th>
                        <th>NAMA PASIEN</th>
                        <th>CARA BAYAR</th>
                        <th>KLINIK</th>
                        <th>TGL PENJUALAN</th>
                        <th>DEPO</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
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
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
var otable;
$(document).ready(function() {
    <?= $add_js ?>
    let status = $('#status').val();
    let message = $('#message').val();
    console.log(status, message);
    if(status !== '' && status !== undefined) {
        if(status == 1) toastr.success(message);
        else toastr.error(message);
    }
    if(localStorage.getItem('resepDari') != null && localStorage.getItem('resepSampai') != null) {
        $('#txttgl_penjualan_dari').val(localStorage.getItem('resepDari'));
        $('#txttgl_penjualan_sampai').val(localStorage.getItem('resepSampai'));
    }
    function setParams() {
        localStorage.setItem('resepDari', $('#txttgl_penjualan_dari').val());
        localStorage.setItem('resepSampai', $('#txttgl_penjualan_sampai').val());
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
    otable = $("#listdata").DataTable({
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
                                    return data.split('<')[0];
                                }
                                if (column === 9) {
                                    return clearFormatAngka(data);
                                }
                                if (column === 11) {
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
            "url": "<?=base_url('farmasilogistik/penjualanrajal_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.tgldari= $('#txttgl_penjualan_dari').val();
                data.tglsampai = $('#txttgl_penjualan_sampai').val();
                data.status = $('#selstatus').val();
                data.kronis = $('#selkronis').val();
            },
            "dataType": "json"
        },
        "order": [[7, "desc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
        {
            "targets": [0],
            "searchable": false,
            "orderable": false,
            "visible": true
        }, {
            "targets": [11],
            "searchable": false,
            "orderable": false
        }],
        "initComplete": function(){ 
            $("#listdata").show(); 
        }
    });
    
    otable.buttons().container().appendTo('#listdata_wrapper .col-sm-6:eq(0)' );
    
    $('#btn-filter,#btnreload').on('click',function(){ 
        setParams();
        otable.draw();
    });
    $('#listdata tbody').on('click', '#btndetail', function () {
        popUp('<?=base_url()?>farmasilogistik/penjualanrajal_detail?id=' + $(this).attr('data-id'));
    });
    $('#listdata tbody').on('click', '#btnretur', function () {
        popUp('<?=base_url()?>farmasilogistik/form_returrajal?khash=' + $(this).attr('data-khash'));
    });
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>
