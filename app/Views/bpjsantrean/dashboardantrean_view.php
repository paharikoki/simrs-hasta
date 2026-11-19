<?php

use App\Helpers\BpjsHelper;
use App\Libraries\Lbridgeantrean;

$request = \Config\Services::request();
$this->helper = new BpjsHelper();
$bridge = new Lbridgeantrean();

$tanggal = $request->getGet('tanggal') ?? date('Y-m-d');
$waktu = $request->getGet('waktu') ?? 'rs';

$list = $bridge->dashboardPerTanggal($tanggal, $waktu);
if($list['code'] == 200) {
    $list = json_decode($list['response'], true)['list'];
} else {
    $list = [];
}
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-body">
            <form method="get" action=''>
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            Tanggal
                            <?php echo text_date('tanggal', $tanggal, '20', 'required', '[YYYY-MM-DD]') ?>
                        </div>
                    </div>
                    <div class="col-md-3 ml-3">
                        <div class="form-group row">
                            Waktu Sync
                            <?= $this->helper->select_keyval('waktusync', $waktu, array('rs' => 'Rumah Sakit', 'server' => 'Server') , '', 'Waktu Sync') ?>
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
        <div class="card-body table-responsive">
            <div id="overlay">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <div class="spinner"></div>
                </div>
            </div>
            <table class="table table-bordered table-striped table-hover" id="data" style="width:100%">
                <thead class="bg-gradient-lightblue">
                    <tr class="table-active">
                        <th>No</th>
                        <th>Klinik</th>
                        <th>Antrean</th>
                        <th>1: Pendaftaran (tunggu)</th>
                        <th>2: Pendaftaran (dilayani)</th>
                        <th>3: Klinik (tunggu)</th>
                        <th>4: Klinik (dilayani)</th>
                        <th>5: Farmasi (tunggu)</th>
                        <th>5: Farmasi (dilayani)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 0;
                    foreach ($list as $value) {
                        ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $value['namapoli'] ?></td>
                            <td><?= $value['tanggal'] ?></td>
                            <td><?= $value['waktu_task1'] ?></td>
                            <td><?= $value['waktu_task2'] ?></td>
                            <td><?= $value['waktu_task3'] ?></td>
                            <td><?= $value['waktu_task4'] ?></td>
                            <td><?= $value['waktu_task5'] ?></td>
                            <td><?= $value['waktu_task6'] ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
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
    $("#data").dataTable({
        select: {
            style: 'single'  
        },
        "order": [[ 0, "asc" ]]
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