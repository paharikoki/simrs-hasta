<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php

use App\Models\Mapp;
use App\Models\Mfarmasi;
use App\Libraries\Lfarmasi;

$this->mapp = new Mapp();
$this->mfarmasi = new Mfarmasi();
$this->request = \Config\Services::request();
$this->simrs = new Lfarmasi();
// echo $this->include('farmasi/forms/fobat');
?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">Data</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">

            <table id="data" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jenis</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jenis</th>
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
$(document).ready(function() {
    <?= $add_js ?>

}); /* e: doc ready */
</script>
<?= $this->endSection() ?>