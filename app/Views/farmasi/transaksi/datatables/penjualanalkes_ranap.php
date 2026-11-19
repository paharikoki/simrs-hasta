<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data Penjualan Bmhp & Alkes Ranap</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body" id="tablealkes">
            <form role="form" name="myform1" id="myform1" method="post">
                <div class="row match-height pb-2">
                    <div class="col-lg-2 col-md-2"><?= text_date('txttgl_dari', date('d-m-Y'), '20', 'tgl-format', '[Tgl Penjualan Dari]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= text_date('txttgl_sampai', date('d-m-Y'), '20', 'tgl-format', '[Tgl Penjualan Sampai]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= select_keyval('selstatus', '', array('Pending/Proses Penjualan' => '0', 'Selesai Penjualan' => '1'), '', 'Status') ?></div>
                    <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
                </div>
            </form>
            <p>&nbsp;</p>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th width="8%">KODE TRANSAKSI</th>
                        <th width="8%">NO. MR</th>
                        <th width="20%">NAMA PASIEN</th>
                        <th width="8%">CARA BAYAR</th>
                        <th width="9%">RUANG</th>
                        <th width="5%">NOTT</th>
                        <th width="8%">TGL PENJUALAN</th>
                        <th width="8%">DEPO</th>
                        <th width="8%">TOTAL</th>
                        <th width="5%">STATUS</th>
                        <th width="8%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th width="8%">KODE TRANSAKSI</th>
                        <th width="8%">NO. MR</th>
                        <th width="20%">NAMA PASIEN</th>
                        <th width="8%">CARA BAYAR</th>
                        <th width="9%">RUANG</th>
                        <th width="5%">NOTT</th>
                        <th width="8%">TGL PENJUALAN</th>
                        <th width="8%">DEPO</th>
                        <th width="8%">TOTAL</th>
                        <th width="5%">STATUS</th>
                        <th width="8%">Action</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<script type="text/javascript">
var otablealkes;
$(document).ready(function() {
    initDatepicker({
        fromSel : '#txttgl_dari',
        toSel   : '#txttgl_sampai',
        reinit  : true,
    });
    otablealkes = $("#listdata").DataTable({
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
                                if (column === 3) {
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
            "url": "<?=base_url('farmasilogistik/penjualanalkesranap_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.tgldari= $('#txttgl_dari').val();
                data.tglsampai = $('#txttgl_sampai').val();
                data.status = $('#selstatus').val();
                data.idx = $('#idx').val();
                data.idp = $('#idp').val();
                data.allalkes = $('#allalkes').val();
            },
            "dataType": "json"
        },
        "order": [[6, "desc"]],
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
    otablealkes.buttons().container().appendTo('#listdata_wrapper .col-sm-6:eq(0)' );
    $('#btn-filter,#btnreload').on('click',function(){ 
        otablealkes.draw();
    });
    $('#listdata tbody').on('click', '#btndetail', function () {
        popUp('<?=base_url()?>farmasilogistik/penjualanalkesranap_detail?id=' + $(this).attr('data-id') + '&allalkes=' + $('#allalkes').val());
    });
});
</script>