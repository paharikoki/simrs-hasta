<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();

?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
      
                <table id="data" class="table table-bordered table-striped table-hover" width="100%">
                  <thead class="bg-gradient-lightblue">
                    <tr>
                      <th width="5%">No</th>
                      <th width="10%">Photo</th>
                      <th>Nama</th>
                      <th>Pendidikan Terakhir</th>
                      <th>Kualifikasi Pendidikan</th>
			                <th width="30%">Izin Profesi</th>
                      
                    </tr>
                  </thead>
                  <tbody></tbody>
                  <tfoot class="bg-gradient-lightblue">
                    <tr>
                    <th width="5%">No</th>
                      <th width="10%">Photo</th>
                      <th>Nama</th>
                      <th>Pendidikan Terakhir</th>
                      <th>Kualifikasi Pendidikan</th>
			                <th width="30%">Izin Profesi</th>
                    </tr>
                  </tfoot>
                </table>
                </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script>
    var otable;
    $(document).ready(function() {
        otable = $("#data").DataTable({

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
                text: 'ColVis',
                className: 'btn btn-xs btn-primary'
            }
            ],
            "ajax": {
                "url": "<?=base_url()?>master/datadokter_getdata",
                "type": "POST",
                "dataType": "json"
            },
            "order": [[2, "asc"]],
            "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
            "columnDefs": [
            {
                "targets": [0],
                "searchable": false,
                "orderable": false,
                "visible": true
            }, {
                "targets": [1],
                "searchable": false,
                "orderable": false,
                "visible": true
            }, {
                "targets": [2],
                "searchable": true,
                "orderable": true,
                "visible": true
            }, {
                "targets": [3],
                "searchable": true,
                "orderable": true,
                "visible": true
            }, {
                "targets": [4],
                "searchable": true,
                "orderable": true,
                "visible": true
            }, {
                "targets": [5],
                "searchable": false,
                "orderable": false,
                "visible": true
            }],
        });
        var searchWait = 0;
        var searchWaitInterval;
        $('.dataTables_filter input')
        .unbind()
        .bind('input', function(e) {
            var item = $(this);
            searchWait = 0;
            if (!searchWaitInterval)
                searchWaitInterval = setInterval(function() {
                    if (searchWait >= 3) {
                        clearInterval(searchWaitInterval);
                        searchWaitInterval = '';
                        searchTerm = $(item).val();
                        otable.search(searchTerm).draw();
                        searchWait = 0;
                    }
                    searchWait++;
                }, 200);

        });

        $('#data tbody').on('click', '#btnsetklinik', function () { 
            var idemp = $(this).data('idemp');
            open_modal('Set Klinik Dokter',"<?=base_url('master/dokter_setklinik')?>/"+idemp,'Loading...');
           
        });
    }); /* e: doc ready */
    </script>

<?= $this->endSection() ?>