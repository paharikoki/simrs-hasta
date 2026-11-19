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
echo $this->include('antrian/forms/fkode');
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
                        <th>KODE</th>
                        <th>Poli/Klinik</th>
                        <th>Dokter</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-lightblue"> 
                    <tr>
                        <th width="5%">No</th>
                        <th>KODE</th>
                        <th>Poli/Klinik</th>
                        <th>Dokter</th>
                        <th width="15%">Action</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready( function () {
    <?=$add_js?>
    $('#selpoli').on('change', function() {
        let poli = $('#selpoli').val();
        $('#seldpjp').html('');
        $.ajax({
            url: '<?=base_url('antrian/get_dpjp')?>',
            method: 'POST',
            data: {
                poli
            },
            dataType: 'json',
            success: function (res) {
                const html = Object.entries(res.data)
                    .map(([id, name]) => `<option value="${id}">${name}</option>`)
                    .join('');
                $('#seldpjp').html(html);
            },
            error: function (xhr) {
                let msg = xhr.responseJSON?.error || "Gagal Ambil Data";
				toastr.error(msg);
            }
        });
    });
});
</script>
<?= $this->endSection() ?>