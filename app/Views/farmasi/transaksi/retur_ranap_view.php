<?php
use App\Helpers\BpjsHelper;

$this->helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?= hidden_('allretur', '1') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<?php include(APPPATH . 'Views/farmasi/transaksi/datatables/retur_ranap.php'); ?>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<?= $js_notif ?>
<?= $this->endSection() ?>