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
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">No.</th>
                                <th>API Request</th>
                                <th style="width: 80px;" class="text-center">Aksi</th>
                                <th style="width: 150px;" class="text-center">Status Koneksi</th>
                                <th style="width: 150px;" class="text-center">Waktu Respon</th>
                                <th>Keterangan / Detail Respon</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center">1</td>
                                <td><strong>Cek Referensi Kelas</strong> <small class="text-muted">(vClaim)</small></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-primary btn-sm" id="btncekkelas" title="Cek Koneksi Kelas">
                                        <i class="fa fa-play"></i>
                                    </button>
                                </td>
                                <td id="status-kelas" class="text-center"><span class="badge badge-secondary">Belum Dicek</span></td>
                                <td id="duration-kelas" class="text-center">-</td>
                                <td id="desc-kelas" class="text-muted">-</td>
                            </tr>
                            <tr>
                                <td class="text-center">2</td>
                                <td><strong>Cek Peserta</strong> <small class="text-muted">(vClaim)</small></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-primary btn-sm" id="btncekpeserta" title="Cek Koneksi Peserta">
                                        <i class="fa fa-play"></i>
                                    </button>
                                </td>
                                <td id="status-peserta" class="text-center"><span class="badge badge-secondary">Belum Dicek</span></td>
                                <td id="duration-peserta" class="text-center">-</td>
                                <td id="desc-peserta" class="text-muted">-</td>
                            </tr>
                            <tr>
                                <td class="text-center">3</td>
                                <td><strong>Cek Rujukan</strong> <small class="text-muted">(vClaim)</small></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-primary btn-sm" id="btncekrujukan" title="Cek Koneksi Rujukan">
                                        <i class="fa fa-play"></i>
                                    </button>
                                </td>
                                <td id="status-rujukan" class="text-center"><span class="badge badge-secondary">Belum Dicek</span></td>
                                <td id="duration-rujukan" class="text-center">-</td>
                                <td id="desc-rujukan" class="text-muted">-</td>
                            </tr>
                            <tr>
                                <td class="text-center">4</td>
                                <td><strong>Cek Antrean</strong> <small class="text-muted">(Antrean RS)</small></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-primary btn-sm" id="btncekantrean" title="Cek Koneksi Antrean">
                                        <i class="fa fa-play"></i>
                                    </button>
                                </td>
                                <td id="status-antrean" class="text-center"><span class="badge badge-secondary">Belum Dicek</span></td>
                                <td id="duration-antrean" class="text-center">-</td>
                                <td id="desc-antrean" class="text-muted">-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script>
    $(document).ready(function(){
        function cekKoneksi(menu, btnId, statusId, durationId, descId) {
            var $btn = $(btnId);
            var $icon = $btn.find('i');
            var $status = $(statusId);
            var $duration = $(durationId);
            var $desc = $(descId);

            // Set loading state
            $icon.removeClass('fa-play').addClass('fa-spin fa-spinner');
            $btn.prop('disabled', true);
            $status.html('<span class="badge badge-warning"><i class="fa fa-spin fa-spinner"></i> Mengecek...</span>');
            $duration.html('-');
            $desc.html('-');

            $.post('<?=base_url()?>bpjsvclaim/load_koneksi', { menu: menu })
            .done(function(data) {
                $icon.removeClass('fa-spin fa-spinner').addClass('fa-play');
                $btn.prop('disabled', false);

                // Jika httpCode === 200 ATAU data.code tidak null/undefined, koneksi server berhasil
                if (data.httpCode === 200 || (data.code !== null && data.code !== undefined)) {
                    $status.html('<span class="badge badge-success"><i class="fa fa-check-circle"></i> Terhubung</span>');
                    $duration.html('<strong>' + (data.duration ? data.duration : 0) + '</strong> detik');
                    
                    var detailMsg = '';
                    if (data.code == '200') {
                        detailMsg = '<span class="text-success"><i class="fa fa-check"></i> Respon BPJS: Sukses (200)</span>';
                    } else {
                        var msg = typeof data.response === 'object' ? JSON.stringify(data.response) : data.response;
                        detailMsg = '<span class="text-info"><i class="fa fa-info-circle"></i> Respon BPJS (' + data.code + '): ' + msg + '</span>';
                    }
                    $desc.html(detailMsg);
                } else {
                    // Gagal koneksi (misal DNS timeout, connection refused, VPN putus)
                    $status.html('<span class="badge badge-danger"><i class="fa fa-times-circle"></i> Gagal Koneksi</span>');
                    $duration.html('-');
                    
                    var errorMsg = typeof data.response === 'object' ? JSON.stringify(data.response) : data.response;
                    $desc.html('<span class="text-danger"><strong>Error:</strong> ' + errorMsg + '</span>');
                    toastr.warning('Gagal terhubung ke API BPJS untuk menu ' + menu);
                }
            })
            .fail(function(xhr, status, error) {
                $icon.removeClass('fa-spin fa-spinner').addClass('fa-play');
                $btn.prop('disabled', false);
                $status.html('<span class="badge badge-danger"><i class="fa fa-exclamation-triangle"></i> Error Sistem</span>');
                $duration.html('-');
                $desc.html('<span class="text-danger">Kesalahan AJAX (' + status + '): ' + error + '</span>');
                toastr.error('Terjadi kesalahan AJAX saat memuat data ' + menu);
            });
        }

        $('#btncekkelas').click(function(){
            cekKoneksi('kelas', '#btncekkelas', '#status-kelas', '#duration-kelas', '#desc-kelas');
        });
        $('#btncekpeserta').click(function(){
            cekKoneksi('peserta', '#btncekpeserta', '#status-peserta', '#duration-peserta', '#desc-peserta');
        });
        $('#btncekrujukan').click(function(){
            cekKoneksi('rujukan', '#btncekrujukan', '#status-rujukan', '#duration-rujukan', '#desc-rujukan');
        });
        $('#btncekantrean').click(function(){
            cekKoneksi('antrean', '#btncekantrean', '#status-antrean', '#duration-antrean', '#desc-antrean');
        });
    });
</script>
<?= $this->endSection() ?>