<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data Retur Ranap</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body">
            <form role="form" name="myform1" id="myform1" method="post">
                <div class="row match-height pb-2">
                    <?= hidden_('status', $response['status'] ?? '') ?>
                    <?= hidden_('message', $response['message'] ?? '') ?>
                    <div class="col-lg-2 col-md-2"><?= text_date('txttgl_dari', date('d-m-Y'), '20', '', '[Tgl Retur Dari]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= text_date('txttgl_sampai', date('d-m-Y'), '20', '', '[Tgl Retur Sampai]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= $this->helper->select_keyval('selstatus', '', $this->helper->status_retur(), '', 'Status') ?></div>
                    <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
                </div>
            </form>
            <p>&nbsp;</p>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th>KODE RETUR</th>
                        <th>NO. MR</th>
                        <th>NAMA PASIEN</th>
                        <th>CARA BAYAR</th>
                        <th>NAMA RUANG</th>
                        <th>TGL RETUR</th>
                        <th>DEPO</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                        <th width="8%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th>KODE RETUR</th>
                        <th>NO. MR</th>
                        <th>NAMA PASIEN</th>
                        <th>CARA BAYAR</th>
                        <th>NAMA RUANG</th>
                        <th>TGL RETUR</th>
                        <th>DEPO</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                        <th width="8%">Action</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<script type="text/javascript">
var otableretur;
$(document).ready(function() {
    <?= $add_js ?>
    let status = $('#status').val();
    let message = $('#message').val();
    if(status !== '' && status !== undefined) {
        if(status == 1) toastr.success(message);
        else toastr.error(message);
    }
    initDatepicker({
        fromSel : '#txttgl_dari',
        toSel   : '#txttgl_sampai',
        reinit  : true,
    });
    otableretur = $("#listdata").DataTable({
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
                                if (column === 8) {
                                    return data.replace(/\./g, '').replace(',', '.');
                                }
                                if (column === 10) {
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
                otableretur.rows().select();
            }
        },
        {
            text: 'Select none',
            className: 'btn btn-xs btn-default',
            action: function() {
            otableretur.rows().deselect();
            }
        },
        {
        extend: 'colvis',
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/returobatranap_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.tgldari= $('#txttgl_dari').val();
                data.tglsampai = $('#txttgl_sampai').val();
                data.status = $('#selstatus').val();
                data.khash = $('#khash').val();
                data.allretur = $('#allretur').val();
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
            "targets": [10],
            "searchable": false,
            "orderable": false
        }],
        "initComplete": function(){ 
            $("#listdata").show(); 
        }
    });
    
    otableretur.buttons().container().appendTo('#listdata_wrapper .col-sm-6:eq(0)' );
    
    $('#btn-filter,#btnreload').on('click',function(){ 
        otableretur.draw();
    });
    $('#listdata tbody').on('click', '#btndetail', function () {
        popUp('<?=base_url()?>farmasilogistik/returranap_detail?id=' + $(this).attr('data-id') + '&allretur=' + $('#allretur').val());
    });
}); /* e: doc ready */
</script>