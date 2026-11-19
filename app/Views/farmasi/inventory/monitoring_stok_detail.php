<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lfarmasi;

$this->simrs = new Lfarmasi();
$this->helper = new BpjsHelper();
$this->request = \Config\Services::request();
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<?php
?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Monitoring Stok</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i> Tutup') ?>
            </div>
        </div>
        <div class="card-body">
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th>KODE RELASI</th>
                        <th>DEPO ASAL</th>
                        <th>DEPO TUJUAN</th>
                        <th>TANGGAL</th>
                        <th>USER</th>
                        <th>ITEM</th>
                        <th>STATUS</th>
                        <th>QTY MASUK</th>
                        <th>QTY KELUAR</th>
                        <th>QTY UPDATE</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th>KODE RELASI</th>
                        <th>DEPO ASAL</th>
                        <th>DEPO TUJUAN</th>
                        <th>TANGGAL</th>
                        <th>USER</th>
                        <th>ITEM</th>
                        <th>STATUS</th>
                        <th>QTY MASUK</th>
                        <th>QTY KELUAR</th>
                        <th>QTY UPDATE</th>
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
    $('#btnclose').on('click', function() {
        window.close();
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
                                if (column === 7) {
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
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/monitoring_stok_detail_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.id = <?= json_encode($id) ?>;
                data.depo = <?= json_encode($depo) ?>;
                data.tgl = <?= json_encode($tgl) ?>;
            },
            "dataType": "json"
        },
        "order": [[4, "desc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
        {
            "targets": [0],
            "searchable": false,
            "orderable": false,
            "visible": true
        },  {
            "targets": [2],
            "searchable": false,
            "orderable": false
        },  {
            "targets": [3],
            "searchable": false,
            "orderable": false
        },  {
            "targets": [6],
            "searchable": false,
            "orderable": false
        },  {
            "targets": [7],
            "searchable": false,
            "orderable": false
        },  {
            "targets": [8],
            "searchable": false,
            "orderable": false
        },  {
            "targets": [9],
            "searchable": false,
            "orderable": false
        },  {
            "targets": [10],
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
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>
