<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();

$this->db = db_connect();
?>
<!DOCTYPE html>
<html>
<head><title>Detail Tarif</title>
<?=$this->include('tpl/header')?>
</head>
<body class="hold-transition text-sm">
<div class="wrapper">


    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Detail Tarif </h3>
            
            </div>
            <div class="card-body">
            <?php if(session()->getFlashdata('msg')):
    echo '<div class="alert alert-success">'.session()->getFlashdata('msg').'</div>';
endif;
echo $this->include('master/forms/fdetail_tarif');
?>
<?php                
 $q = $this->mapp->qtarif_1($addwhere=" AND ID='".trim($idtarif)."'");
if ($q->getNumRows()> 0) {
    $row = $q->getResultArray();
    $id_tarif = $row[0]['ID'];
    $nama_tarif = $row[0]['NAMA_TARIF'];
   echo '<p class="text-medium text-bold">Nama Tarif : '.$nama_tarif.'</p>';

?>
<table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
        <thead>
            <tr class="bg-gradient-lightblue">
                 <th></th>
                <th>ID Tarif</th>
                <th>Kelas</th>
                <th>Kelompok Pasien</th>
                <th>Nominal</th>
                <th></th>
            </tr>
        </thead>
        <tfoot>
            <tr class="bg-gradient-lightblue">
                 <th></th>
                <th>ID Tarif</th>
                <th>Kelas</th>
                <th>Kelompok Pasien</th>
                <th>Nominal</th>
                <th></th>
            </tr>
        </tfoot>
    </table>
    </div>
        </div> 
    </section>
 <?=$this->include('tpl/footer_popup')?>
 <script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
    <script>
        $(document).ready(function () {
            <?=$add_js?>
            const otable = $('#listdata').DataTable({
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
                "url": "<?=base_url()?>master/detail_tarif_getdata/<?=$id_tarif?>",
                "type": "POST",
                "dataType": "json"
            },
            "order": [[1, "asc"]],
            "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
            "columnDefs": [
            {
                "targets": [0],
                "searchable": false,
                "orderable": false,
                "visible": true,
                "className": 'dt-control',
             
           
          
            }, {
                "targets": [1],
                "searchable": true,
                "orderable": true,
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
            },{
                "targets": [4],
                "searchable": true,
                "orderable": true,
                "visible": true
            }, {
                "targets": [5],
                "searchable": true,
                "orderable": true,
                "visible": true
            }
            ],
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

            // Toggle child row for detail data
            $('#listdata tbody').on('click', 'td.dt-control', function () {
                const tr = $(this).closest('tr');
                const row = otable.row(tr);

                if (row.child.isShown()) {
                    // Close the row
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    // Open the row
                    const rowData = row.data();
                   
                    $.ajax({
                        url: '<?=base_url()?>master/detail_tarif_getdata_1',
                        method: 'POST',
                        data: { detail_id: rowData[0]},
                        success: function (details) {
                            row.child(details).show();
                            tr.addClass('shown');
                        }
                    });
                }
            });

            $('#listdata tbody').on('click', '#btndel', function() {
            if (confirm('Apakah anda mau menghapus data ini?')) {
                var data = otable.rows($(this).closest('tr')[0]);
                var kode = $(this).attr('kode');
                $.post('<?=base_url()?>master/detail_tarif_del', {
                    kode: kode
                }, function(data) {
                    otable.ajax.reload();
                });
            }

            });
    $( "#txttgl" ).datepicker({
    changeMonth: true,
    changeYear: true,
    yearRange: "-1:+10",
    dateFormat: "dd-mm-yy",
    timeFormat: "HH:mm"
    });
            

});
</script>
    <?php } else {    echo "Data Tidak Ditemukan"; } ?>
</body>
 </html>	