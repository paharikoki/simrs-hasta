<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data</h3>

            <?= card_element() ?>
        </div>
        <div class="card-body" id="tableresep">
            <form role="form" name="myform1" id="myform1" method="post">
                <div class="row match-height pb-2">
                    <div class="col-lg-2 col-md-2"><?= text_date('txttgl_resep_dari', date('d-m-Y'), '20', '', '[Tgl Resep Dari]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= text_date('txttgl_resep_sampai', date('d-m-Y'), '20', '', '[Tgl Resep Sampai]') ?></div>
                    <div class="col-lg-2 col-md-2"><?= select_keyval('selstatus', '0', array('Dilayani' => '1', 'Belum Dilayani' => '0'), '', 'Status') ?></div>
                    <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
                </div>
            </form>
            <p>&nbsp;</p>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th>KODE RM</th>
                        <th>No. MR</th>
                        <th>NAMA PASIEN</th>
                        <th>CARA BAYAR</th>
                        <th>RUANGAN</th>
                        <th>NO TT</th>
                        <th>TGL RESEP</th>
                        <th>DEPO</th>
                        <th width="10%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="5%">No</th>
                        <th>KODE RM</th>
                        <th>No. MR</th>
                        <th>NAMA PASIEN</th>
                        <th>CARA BAYAR</th>
                        <th>RUANGAN</th>
                        <th>NO TT</th>
                        <th>TGL RESEP</th>
                        <th>DEPO</th>
                        <th width="10%">Action</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<?= $js_notif ?>
<script type="text/javascript">
var otable;
$(document).ready(function() {
    <?= $add_js ?>
    $("#txttgl_resep_dari" ).datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function( selectedDate ) {
            $( "#txttgl_resep_sampai" ).datepicker( "option", "minDate", selectedDate );
        }
    });
    $("#txttgl_resep_sampai" ).datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "dd-mm-yy", 
        yearRange: "-1:+0",
        defaultDate: "+1w",
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function( selectedDate ) {
            $( "#txttgl_resep_dari" ).datepicker( "option", "maxDate", selectedDate );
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
        text : 'ColVis',
        className: 'btn btn-xs btn-primary'
        }
        ],
        "ajax": {
            "url": "<?=base_url('farmasilogistik/resepnonobatranap_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.tgldari= $('#txttgl_resep_dari').val();
                data.tglsampai = $('#txttgl_resep_sampai').val();
                data.status = $('#selstatus').val();
            },
            "dataType": "json"
        },
        "order": [[0, "desc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
        {
            "targets": [0],
            "searchable": false,
            "orderable": false,
            "visible": true
        },  {
            "targets": [9],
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
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>