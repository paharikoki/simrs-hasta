<?php

use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Helpers\BpjsHelper;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->bpjshelper = new BpjsHelper();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-body">
            <form method="get" action="">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            Tanggal
                            <?php echo text_date('tanggal', date('d-m-Y'), '20', 'required', '') ?>
                        </div>
                    </div>
                    <div class="col-md-2 ml-3" style="margin-top: 15px;">
                        <button type="submit" id="btn-reload" class="btn btn-primary"><i class="fas fa-sync-alt"></i>
                            Tampilkan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card card-outline card-secondary">
        <div class="card-body">
            <table class="table" id="data" style="width:100%">
                <thead>
                    <tr class="table-active">
                        <th>No</th>
                        <th>Tgl Kunjungan</th>
                        <th>Tgl Daftar</th>
                        <th>Kode Booking</th>
                        <th>No Antrian</th>
                        <th>Poli</th>
                        <th>Dokter</th>
                        <th>SEP/S.Kontrol/Rujukan</th>
                        <th>NOMR</th>
                        <th>Kartu BPJS</th>
                        <th>Cek In</th> 
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>moment/moment-timezone-with-data.min.js"></script>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<script>
$(document).ready(function() {
    <?= $add_js ?>
    $('#tanggal').datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: 'yy-mm-dd',
        yearRange: "-100:+1",
    });
});

function stopRKey(evt) {
    var evt = (evt) ? evt : ((event) ? event : null);
    var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
    if ((evt.keyCode == 13) && (node.type == "text")) {
        return false;
    }
}
document.onkeypress = stopRKey;
</script>
<?= $this->endSection() ?>