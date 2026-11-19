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
            <form method="GET" action="">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            Cari
                            <select name="filtes" class="form-control form-control-sm" id="filters">
                                <option value="">Tanggal</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            Tanggal
                            <?php echo text_date('tanggal', date('d-m-Y'), '20', 'required', '') ?>
                        </div>
                    </div>
                    <div class="col-md-3 ml-3">
                        <div class="form-group row">
                            Klinik
                            <?php echo $this->simrs->get_kode_poliklinik(0, '') ?>
                        </div>
                    </div>
                    <div class="col-md-2 ml-3" style="margin-top: 15px;">
                        <button type="submit" id="btn-reload" class="btn btn-primary"><i class="fas fa-sync-alt"></i>
                            Tampilkan</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 ml-2">
                        <div class="form-group row">
                            <label>Jenis Antrian :</label>  
                            <?php echo radio_keyval('selantrean', '1', $this->bpjshelper->jenis_antrean(), '') ?>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="custom-control custom-checkbox">
                            <?php echo checkbox_('chkBelum', '0', ['Belum dipanggil' => '1'], '') ?>
                        </div>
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
                        <th>Booking</th>
                        <th>Tanggal</th>
                        <th>Dokter/Jadwal/Klinik</th>
                        <th>No RM/Peserta/Ref</th>
                        <th>NIK/NO HP</th>
                        <th>VIA</th>
                        <th>No Antrean</th>
                        <th>Status</th>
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