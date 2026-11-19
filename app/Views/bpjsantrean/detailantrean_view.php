<?php

use App\Helpers\BpjsHelper;

$this->helper = new BpjsHelper();
if($listtask['code'] == 200) {
    $listtask = json_decode($listtask['response'], true);
} else {
    $listtask = [];
}
?>
<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<section class="content">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detail Task Pasien</h3>
            <div class="text-right">
                <?= btn_custom_small('btnclose', 'close', 'btn-primary', '<i class="fa fa-times"></i>') ?>
            </div>
        </div>
        <div class="card-body">
            <table>
                <tr>
                    <td>TANGGAL KUNJUNGAN</td>
                    <td>:</td>
                    <td><?= $pasien['TANGGAL'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>NAMA PASIEN</td>
                    <td>:</td>
                    <td><?= $pasien['PASIEN'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>POLIKLINIK</td>
                    <td>:</td>
                    <td><?= $pasien['POLI'] ?? '-' ?></td>
                </tr>
                <tr>
                    <td>DPJP</td>
                    <td>:</td>
                    <td><?= $pasien['DPJP'] ?? '-' ?></td>
                </tr>
            </table>
            <table class="table table-bordered table-striped table-hover mt-3" id="data" style="width:100%">
                <thead class="bg-gradient-lightblue">
                    <tr>
                        <th>TASK ID</th>
                        <th>TASK</th>
                        <th>WAKTU RS</th>
                        <th>WAKTU SERVER</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach($listtask as $key => $val) {
                        echo '<tr>';
                        echo '<td>' . $val['taskid'] . '</td>';
                        echo '<td>' . $val['taskname'] . '</td>';
                        echo '<td>' . $val['wakturs'] . '</td>';
                        echo '<td>' . $val['waktu'] . '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready(function() {
    $('#btnclose').on('click', function() {
        window.close();
    });
});
</script>
<?= $this->endSection() ?>