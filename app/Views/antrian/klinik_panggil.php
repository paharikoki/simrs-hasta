<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lantrian;
use App\Models\Mapp;

$this->mapp = new Mapp();

use App\Libraries\Lapp;

$this->lapp = new Lapp();
$this->request = \Config\Services::request();
$this->helper = new BpjsHelper();
$this->klinik = new Lantrian();
?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Panggil Antrean Poli/Klinik</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">

            <form role="form" name="myform1" id="myform1" method="post">
                <div class="row match-height pb-2">
                    <div class="col-lg-2 col-md-2"><?= $this->helper->select_keyval('selpoli', session()->get('idprofesi') == '4' ? $this->klinik->get_poli_by_dpjp(session()->get('idp')) : '', $this->klinik->get_allpoli_array(), 'select2 required', 'Klinik') ?></div>
                    <div class="col-lg-2 col-md-2"><?= $this->helper->select_keyval('seldpjp', session()->get('idprofesi') == '4' ? session()->get('idp') : '', $this->klinik->get_alldpjp_array(), 'select2 required', 'Dokter') ?></div>
                    <div class="col-lg-2 col-md-2"><button id="filter" type="submit" class="btn btn-sm btn-primary"><i class="fa fa-spinner"></i> Refresh </button></div>
                </div>
            </form>
            <p>&nbsp;</p>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-lightblue">
                    <tr>
                        <th width="15%">Panggil</th>
                        <th>ANTREAN</th>
                        <th>NOMOR ANTREAN</th>
                        <th>NAMA PASIEN</th>
                        <th>TANGGAL DAFTAR</th>
                        <th>Poli/Klinik</th>
                        <th>DOKTER</th>
                        <th>JAM REGISTRASI</th>
                        <th>JADWAL</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-lightblue">
                    <tr>
                        <th width="15%">Panggil</th>
                        <th>ANTREAN</th>
                        <th>NOMOR ANTREAN</th>
                        <th>NAMA PASIEN</th>
                        <th>TANGGAL DAFTAR</th>
                        <th>Poli/Klinik</th>
                        <th>DOKTER</th>
                        <th>JAM REGISTRASI</th>
                        <th>JADWAL</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<?= $js_global ?>
<script type="text/javascript">
    let table;

    socket.on('updateQueueKlinik', (data) => {
        console.log('Data received from server:', data);
        if (table) table.draw(false);
    });

    $(document).ready(function() {
        if (localStorage.getItem('poliPanggil')) {
            const poli = '<?= session()->get('idprofesi') == '4' ? $this->klinik->get_poli_by_dpjp(session()->get('idp')) : '' ?>';
            $('#selpoli').val(poli == '' ? localStorage.getItem('poliPanggil') : poli)
        }
        if (localStorage.getItem('poliPanggilDpjp')) {
            const dpjp = '<?= session()->get('idprofesi') == '4' ? session()->get('idp') : '' ?>';
            $('#seldpjp').val(dpjp == '' ? localStorage.getItem('poliPanggilDpjp') : dpjp)
        }

        otable();

        $('#myform1').validate({
            onkeyup: false,
            submitHandler: function(form) {
                let $this = $('button#filter');
                $this.button('loading');
                poli = $('#selpoli').val();
                dpjp = $('#seldpjp').val();
                localStorage.setItem('poliPanggil', poli);
                localStorage.setItem('poliPanggilDpjp', dpjp);
                table.draw();
                $this.button('reset');
                return false;
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });

        $('#listdata tbody').on('click', '#btn-panggil', function() {
            let antrean = $(this).data('antrean');
            const split = antrean.split('-');
            const code = split[0];
            const nomor = split[1];
            const poli = $(this).data('poli');
            const idpoli = $(this).data('idpoli');
            const id = $(this).data('id');
            // panggil(poli, nomor, code);
            updatePanggil(id, idpoli, poli, nomor, code);
        })
    }); /* e: doc ready */

    function otable() {
        table = $("#listdata").DataTable({
            dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
            "processing": true,
            "serverSide": true,
            "responsive": true,
            "autoWidth": false,
            orderCellsTop: "true",
            fixedHeader: "true",
            select: "true",
            buttons: [{
                    extend: 'collection',
                    text: 'Export',
                    className: 'btn-primary btn-xs',
                    buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
                },
                {
                    text: 'Select all',
                    className: 'btn btn-xs',
                    action: function() {
                        table.rows().select();
                    }
                },
                {
                    text: 'Select none',
                    className: 'btn btn-xs btn-default',
                    action: function() {
                        table.rows().deselect();
                    }
                },
                {
                    extend: 'colvis',
                    text: 'ColVis',
                    className: 'btn btn-xs btn-primary'
                }
            ],
            "ajax": {
                "url": "<?= base_url('antrian/klinik_panggil_getdata') ?>",
                "type": "POST",
                "data": function(data) {
                    data.poli = $('#selpoli').val();
                    data.dpjp = $('#seldpjp').val();
                },
                "dataType": "json"
            },
            "order": [
                [5, "ASC"]
            ],
            "lengthMenu": [
                [15, 30, 50, -1],
                [15, 30, 50, "All"]
            ],
            "columnDefs": [{
                "targets": [0],
                "searchable": false,
                "orderable": false,
                "visible": true
            }],
            "initComplete": function() {
                $("#listdata").show();
            }
        });

        table.buttons().container().appendTo('#listdata_wrapper .col-sm-6:eq(0)');

        $('#btn-filter,#btnreload').on('click', function() {
            table.draw();
        });

        let searchWait = 0;
        let searchWaitInterval;
        $('.dataTables_filter input')
            .unbind() // leave empty here
            .bind('input', function(e) { //leave input
                var item = $(this);
                searchWait = 0;
                if (!searchWaitInterval) searchWaitInterval = setInterval(function() {
                    if (searchWait >= 3) {
                        clearInterval(searchWaitInterval);
                        searchWaitInterval = '';
                        searchTerm = $(item).val();
                        table.search(searchTerm).draw(); // change to new api
                        searchWait = 0;
                    }
                    searchWait++;
                }, 200);
            });
    }

    function updatePanggil(id, idpoli, poli, nomor, code) {
        const url = "<?= base_url('antrian/update_panggilan_klinik') ?>";
        let request = $.ajax({
            url: url,
            type: "POST",
            data: {
                id,
                idpoli,
                poli,
                nomor,
                code,
            },
            dataType: "json"
        });

        request.done(function(result) {
            console.log('Data saved to the server');
            table.draw();
        });

        request.fail(function(xhr) {
            let msg = xhr.responseJSON?.error || "Gagal Memanggil Pasien";
            toastr.error(msg);
        });
    }
</script>
<?= $this->endSection() ?>