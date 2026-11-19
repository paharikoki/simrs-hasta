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
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Antrean Pasien Booking</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <div id="overlay">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <div class="spinner"></div>
                </div>
            </div>
            <form role="form" name="myform1" id="myform1" method="post">
                <div class="row match-height pb-2">
                    <div class="col-lg-2 col-md-2"><?= text_date('tanggal', date('d-m-Y'), '20', 'tgl-format', 'Tanggal Booking') ?></div>
                    <div class="col-lg-2 col-md-2"><?= $this->helper->select_keyval('selpoli', '', $this->klinik->get_allpoli_array(), 'select2', 'Klinik') ?></div>
                    <div class="col-lg-2 col-md-2"><?= $this->helper->select_keyval('seldpjp', '', $this->klinik->get_alldpjp_array(), 'select2', 'Dokter') ?></div>
                    <div class="col-lg-2 col-md-2"><?= btn_filter_small() ?></div>
                </div>
            </form>
            <p>&nbsp;</p>
            <table id="listdata" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-lightblue">
                    <tr>
                        <th width="8%">No</th>
                        <th>ANTREAN</th>
                        <th>KODE BOOKING</th>
                        <th>REFERENSI</th>
                        <th>TANGGAL</th>
                        <th>DPJP/JADWAL/KLINIK</th>
                        <th>No RM</th>
                        <th>NIK/KARTU/HP</th>
                        <th>DIBUAT</th>
                        <th>STATUS</th>
                        <th>VIA</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-lightblue">
                    <tr>
                        <th width="8%">No</th>
                        <th>ANTREAN</th>
                        <th>KODE BOOKING</th>
                        <th>REFERENSI</th>
                        <th>TANGGAL</th>
                        <th>DPJP/JADWAL/KLINIK</th>
                        <th>No RM</th>
                        <th>NIK/KARTU/HP</th>
                        <th>DIBUAT</th>
                        <th>STATUS</th>
                        <th>VIA</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
    let table;
    $(document).ready(function() {
        initDatepicker();
        initConfirmAction({
            btnSelector: '.btn-batal',
            confirmType: 'swal',
            confirmTitle: 'Alasan Pembatalan',
            confirmOptions: {
                input: 'textarea',
                inputPlaceholder: 'Masukkan alasan pembatalan...',
                confirmButtonText: 'Batalkan',
                cancelButtonText: 'Kembali'
            },
            action: function(keterangan) {
                return postFetch(
                    "<?= base_url('antrian/batalkan_antreanpasienbook') ?>",
                    new URLSearchParams({
                        kodebooking: $(this).data('booking'),
                        keterangan: keterangan || ''
                    })
                );
            },
            onSuccess: function() {
                table.draw(false);
            }
        });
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
                "url": "<?= base_url('antrian/antreanpasienbook_getdata') ?>",
                "type": "POST",
                "data": function(data) {
                    data.tanggal = $('#tanggal').val();
                    data.poli = $('#selpoli').val();
                    data.dpjp = $('#seldpjp').val();
                },
                "dataType": "json"
            },
            "order": [
                [8, "ASC"]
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
    }); /* e: doc ready */

    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }
    document.addEventListener('click', async function(e) {
        const btn = e.target.closest('.btn-checkin');
        if (!btn) return;
        loading_start();
        try {
            const formData = new URLSearchParams();
            formData.append('booking', btn.dataset.booking);
            formData.append('antrean', btn.dataset.antrean);
            formData.append('poli', btn.dataset.poli);
            formData.append('dpjp', btn.dataset.dpjp);
            formData.append('tanggal', btn.dataset.tanggal);
            formData.append('jenis', btn.dataset.jenis);
            formData.append('referensi', btn.dataset.referensi);
            formData.append('kartu', btn.dataset.kartu);
            formData.append('nik', btn.dataset.nik);
            formData.append('rm', btn.dataset.rm);
            formData.append('hp', btn.dataset.hp);
            formData.append('createdate', btn.dataset.createdate);
            formData.append('status', btn.dataset.status);
            const response = await fetch("<?= base_url('bpjsantrean/checkin') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: formData
            });
            const result = await response.json();
            if (!response.ok) {
                throw new Error(result.error || 'Antrean gagal check-in');
            }
            toastr.success(result.message || 'Antrean berhasil check-in');
            table.draw();
        } catch (err) {
            toastr.error(err.message);
        } finally {
            loading_stop();
        }
    });
</script>
<?= $this->endSection() ?>