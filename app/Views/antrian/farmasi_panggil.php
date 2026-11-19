<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lantrian;
use App\Models\Mdt_antrian;

$this->mdt = new Mdt_antrian();
$this->helper = new BpjsHelper();
$this->lib = new Lantrian();
$this->request = \Config\Services::request();
?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <table id="data" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-lightblue">
                    <tr>
                        <th width="15%">Panggil</th>
                        <th>NOMOR ANTREAN</th>
                        <th>JADWAL</th>
                        <th>NAMA PASIEN</th>
                        <th>Poli/Klinik</th>
                        <th>DOKTER</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-lightblue">
                    <tr>
                        <th width="15%">Panggil</th>
                        <th>NOMOR ANTREAN</th>
                        <th>JADWAL</th>
                        <th>NAMA PASIEN</th>
                        <th>Poli/Klinik</th>
                        <th>DOKTER</th>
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
    socket.on('updateQueueFarmasi', (data) => {
        console.log('Data received from server:', data);
        if (data.action === 'call-farmasi') {
            if (table) table.draw(false);
        }
    });

    $(document).ready(function() {
        <?= $add_js ?>
        table = otable;
        $('#data tbody').on('click', '#btn-panggil', function() {
            let antrean = $(this).data('antrean');
            const split = antrean.split('-');
            const code = split[0];
            const nomor = split[1];
            const id = $(this).data('id');
            updatePanggil(id, nomor, code);
        })
    }); /* e: doc ready */

    function updatePanggil(id, nomor, code) {
        const url = "<?= base_url('antrian/update_panggilan_farmasi') ?>";
        let request = $.ajax({
            url: url,
            type: "POST",
            data: {
                id,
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