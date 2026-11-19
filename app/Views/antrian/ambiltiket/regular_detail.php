<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;

$this->mapp = new Mapp();

use App\Libraries\Lapp;

$this->lapp = new Lapp();
$this->request = \Config\Services::request();

?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">RSK Bedah Hasta Husada</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                    <i class="fas fa-expand"></i>
                </button>
            </div>
        </div>
        <div class="card-body" style="background-color:#0d2b49;">
            <?= $channel ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready(function() {
    
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>