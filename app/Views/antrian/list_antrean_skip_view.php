<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lantrian;

$this->request = \Config\Services::request();
$this->antrean = new Lantrian();
$this->helper = new BpjsHelper();

$loket = $this->request->getGet('loket');
$channel = $this->request->getGet('channel');
$poli = $this->request->getGet('poli') ?? '';
?>
<form role="form" name="myform1" id="myform1" method="post">
<div class="row match-height pb-2">
    <div class="col-lg-4 col-md-4"><?= $this->helper->select_keyval('poli', $poli, $this->antrean->get_poli_array(), '', 'Poli/Klinik') ?></div>
    <?= hidden_('loket', $loket) ?>
    <?= hidden_('channel', $channel) ?>
    <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
</div>
</form>
<p>&nbsp;</p>
<table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
<thead class="bg-gradient-cyan">
    <tr>
        <th width="20%">Action</th>
        <th>ANTREAN</th>
        <th>CHANNEL</th>
        <th>POLI/KLINIK</th>
        <th>DPJP</th>
        <th>DILEWATI OLEH</th>
        <th>DIPROSES OLEH</th>
        <th>JAM KEDATANGAN</th>
    </tr>
</thead>
<tbody></tbody>
<tfoot class="bg-gradient-cyan">
    <tr>
        <th width="20%">Action</th>
        <th>ANTREAN</th>
        <th>CHANNEL</th>
        <th>POLI/KLINIK</th>
        <th>DPJP</th>
        <th>DILEWATI OLEH</th>
        <th>DIPROSES OLEH</th>
        <th>JAM KEDATANGAN</th>
    </tr>
</tfoot>
</table>
<script type="text/javascript">
  $(document).ready(function() {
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
            "url": "<?=base_url('antrian/antreanskip_getdata')?>",
            "type": "POST",
            "data": function ( data ) {
                data.loket= $('#loket').val();
                data.channel = $('#channel').val();
                data.poli = $('#poli').val();
            },
            "dataType": "json"
        },
        "order": [[5, "asc"]],
        "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
        "columnDefs": [
        {
            "targets": [0],
            "searchable": false,
            "orderable": false,
            "visible": true
        }],
        "initComplete": function(){ 
            $("#listdata").show(); 
        }
    });
    
    otable.buttons().container().appendTo('#listdata_wrapper .col-sm-6:eq(0)' );
    
    $('#btn-filter,#btnreload').on('click',function() { 
        otable.draw();
    });

    $('#listdata tbody').on('click', '#btn-panggil-lewati', function () {
        const antrean = $(this).data('antrean');
        const split = antrean.split('-');
        const code = split[0];
        const nomor = split[1];
        const id = $(this).data('id');
        updatepanggil(id, null, antrean, nomor, code, 'panggil');
    });
    function updatepanggil(id, before, antrean, nomor, code, action) {
        const loket = localStorage.getItem('activeLoket');
        const channel = localStorage.getItem('activeChannel');
        const url = "<?= base_url('antrian/update_panggilan_register') ?>";
        let request = $.ajax({
            url: url,
            type: "POST",
            data: { id, before, code, loket, channel, nomor, antrean, action },
            dataType: "json"
        });
        request.done(function(result) {
            console.log('Data saved to the server');
            otable.draw();
        });
        request.fail(function(xhr) {
            let msg = xhr.responseJSON?.error || "Gagal Memanggil Pasien";
            toastr.error(msg);
        });
    }
  }); /* e: doc ready */
</script>