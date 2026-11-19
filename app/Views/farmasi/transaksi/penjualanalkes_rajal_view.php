<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?= hidden_('allalkes', '1') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<?php include(APPPATH . 'Views/farmasi/transaksi/datatables/penjualanalkes_rajal.php'); ?>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<?= $js_notif ?>
<?= $this->endSection() ?>