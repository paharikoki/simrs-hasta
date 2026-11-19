<?php
$this->request = \Config\Services::request();
$no = $this->request->getGet('no') ?? '';
$tgl = $this->request->getGet('tgl') ?? date('Y-m-d');
$asal = $this->request->getGet('asal') ?? 1;
$jenis = $this->request->getGet('jenis') ?? 1;
echo hidden_('tgl', $tgl);
echo hidden_('asal', $asal);
?>
<div class="row">
    <label class="col-sm-2 col-form-label font-weight-normal">Nomor</label>
    <div class="col-sm-7">
        <?php echo text_('txtno_cari_rujuk',$no,'100','','') ?>
    </div>
    <div class="col-sm-3" style="padding-top: 10px;">
        <?php echo radio_keyval('sel_cari_rujuk', $jenis, ['NIK (e-KTP)' => '1', 'BPJS' => '2'], '') ?>
    </div>
</div>
<div class="row">
    <div class="col-sm-2"></div>
    <div class="col-sm-3">
        <button id="btn-rujukan-peserta" class="btn btn-md btn-danger"><i class="fa fa-search"></i> Cari</button>
    </div>
</div>
<table id="table-rujukan" class="table table-bordered table-striped table-hover mt-4" width="100%">
    <thead>
        <tr>
            <th>No.</th>
            <th>No. Rujukan</th>
            <th>Nama Pasien</th>
            <th>Tgl Rujukan</th>
            <th>No. Kartu</th>
            <th>PPK Perujuk</th>
            <th>Sub/Spesialis</th>
        </tr>
    </thead>
    <tbody>
        <?= $data ?>
    </tbody>
</table>
<script type="text/javascript">
var rujukanTable = null;
$(document).ready(function() {
    if (!$.fn.DataTable.isDataTable('#table-rujukan')) {
        rujukanTable = $('#table-rujukan').DataTable({
            destroy: true,
            select: { style: 'single' },
            order: [[0, "asc"]]
        });
    } else {
        rujukanTable = $('#table-rujukan').DataTable();
    }
    $('button#btn-rujukan-peserta').on('click', function() {
        loading_start();
        const no = $('#txtno_cari_rujuk').val();
        const tgl = $('#tgl').val();
        const asal = $('#asal').val();
        const jenis = document.querySelector('input[name="sel_cari_rujuk"]:checked')?.value;
        const url = "<?= base_url('bpjsvclaim/get_rujukanMulti') ?>";
        const request = $.ajax({
            url: url,
            type: "POST",
            data: { no, tgl, asal, jenis },
            dataType: "json"
        });
         
        request.done(function(result) {
           
            toastr.success(result.message)
            rujukanTable.clear();
            rujukanTable.rows.add($(result.table)).draw();
            loading_stop();
        });
        request.fail(function(xhr) {
            let msg = xhr.responseJSON?.error;
            toastr.error(msg);
            loading_stop();
        });
    });
});