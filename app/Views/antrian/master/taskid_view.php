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
            <?=card_element()?>
        </div>
        <div class="card-body">
            <table id="data" class="table table-bordered table-striped table-hover" width="100%">
                <thead class="bg-gradient-lightblue">
                    <tr>
                        <th width="5%">No</th>
                        <th>TASK ID</th>
                        <th>NAMA</th>
                        <th>DESKRIPSI</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready( function () {
    <?=$add_js?>
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>
