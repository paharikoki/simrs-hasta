<?php

use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Helpers\BpjsHelper;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<section class="content">
    <div class="card card-outline card-info cari-form">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-book-medical"></i> Buat SEP dari Rujukan</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <div class="row">
                <label class="col-sm-2 col-form-label font-weight-normal">Pilih</label>
                <div class="col-sm-6">
                    <?= radio_keyval('selrujukan_cek', '1', ['Rujukan' => '1', 'Rujukan Manual/IGD' => '2'], '') ?>
                </div>
            </div>
            <div class="row rujukan_manual" style="display: none;">
                <label class="col-sm-2 col-form-label font-weight-normal">Pelayanan</label>
                <div class="col-sm-3">
                    <?= select_keyval('selpelayanan_cek_manual', '2', $helper->pelayanan(), '', 'Pelayanan') ?>
                </div>
            </div>
            <div class="row rujukan_non_manual">
                <label class="col-sm-2 col-form-label font-weight-normal">Tanggal SEP</label>
                <div class="col-sm-3">
                    <?= text_date('txttgl_sep_cek', date('Y-m-d'), '20', '', '[yyyy-mm-dd]'); ?>
                </div>
            </div>
            <div class="row rujukan_manual" style="display: none;">
                <label class="col-sm-2 col-form-label font-weight-normal">Tanggal SEP</label>
                <div class="col-sm-3">
                    <?= text_date('txttgl_sep_cek_manual', date('Y-m-d'), '20', '', '[yyyy-mm-dd]'); ?>
                </div>
            </div>
            <div class="row rujukan_non_manual">
                <label class="col-sm-2 col-form-label font-weight-normal">Asal Rujukan</label>
                <div class="col-sm-3">
                    <?= select_keyval('selasal_rujukan_cek', '1', $helper->asal_rujukan(), '', 'Asal Rujukan'); ?>
                </div>
            </div>
            <div class="row rujukan_manual" style="display: none;">
                <label class="col-sm-2 col-form-label font-weight-normal">PPK Asal Peserta</label>
                <div class="col-sm-4">
                    <?= hidden_('txtkode_ppk_manual', '') ?>
                    <?= $helper->text_('txtnama_ppk_manual', '', '100', 'autocomplate', '[Masukkan kode/nama PPK min 3 karakter ...]', 'data-search="faskes1" data-input="ppk_manual"') ?>
                </div>
            </div>
            <div class="row rujukan_manual" style="display: none;">
                <label class="col-sm-2 col-form-label font-weight-normal">Nomor</label>
                <div class="col-sm-4">
                    <?= text_('txtno_cek_manual', '', '100', '', '') ?>
                </div>
                <div class="col-sm-6 col-form-label">
                    <?= radio_keyval('selno_cek_manual', '1', ['NIK (e-KTP)' => '1', 'BPJS' => '2', 'eKTP Reader' => '3'], '') ?>
                </div>
            </div>
            <div class="row rujukan_non_manual">
                <label class="col-sm-2 col-form-label font-weight-normal">Nomor Rujukan</label>
                <div class="col-sm-4">
                    <?= text_('txtno_rujukan_cek', '', 't0', '', '[Nomor Rujukan]') ?>
                </div>
                <div class="col-sm-6">
                    <button id="open-cari-rujukan" class="btn btn-default"><i class="fa fa-list"></i> Cari Rujukan By Identitas</button>
                </div>
            </div>
            <div class="row">
                <label class="col-sm-2"></label>
                <div class="col-sm-2">
                    <button class="btn btn-primary" id="btn-cari-rujukan-sep"><i class="fa fa-search"></i> Cari Data</button>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-outline card-info sep-input">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-book-medical"></i> Form Input SEP (Surat Eligibilitas Peserta)</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">
            <form id="formSep">
                <div id="overlay">
                    <div class="w-100 d-flex justify-content-center align-items-center">
                        <div class="spinner"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-lightblue">
                            <div class="card-header bg-lightblue">
                                <h3 class="card-title"><i class="fa fa-user"></i> Peserta</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">No. Pseserta</label>
                                    <div class="col-sm-5">
                                        <?= text_icon('txtno_peserta', '', '100', 'required', '[No Peserta]', 'fa fa-search'); ?>
                                    </div>
                                    <div class="col-sm-5 prb" style="text-align: right; display: none;">
                                        <span class="p-2 bg-red">Potensi PRB</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">NIK</label>
                                    <div class="col-sm-5">
                                        <?= text_icon('txtnik', '', '100', 'required', '[NIK]', 'fa fa-search'); ?>
                                    </div>
                                    <label class="col-sm-1 col-form-label font-weight-normal">No. MR</label>
                                    <div class="col-sm-4">
                                        <?= text_('txtmr', '', '100', 'required', '[Nomor MR]'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Nama</label>
                                    <div class="col-sm-10">
                                        <?= $helper->text_readonly('txtnama_peserta', '', '100', 'required', '[Nama]'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Tgl. Lahir</label>
                                    <div class="col-sm-3">
                                        <?= $helper->text_readonly('txttgl_lahir', '', '20', 'required', '[Tgl Lahir]'); ?>
                                        <?= hidden_('txtumur', ''); ?>
                                    </div>
                                    <label class="col-sm-2 col-form-label font-weight-normal">Jenis Kelamin</label>
                                    <div class="col-sm-3">
                                        <?= $helper->text_readonly('txtjenis_kelamin', '', '100', 'required', '[Jenis Kelamin]'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Tgl. Aktif</label>
                                    <div class="col-sm-3">
                                        <?= $helper->text_readonly('txttgl_aktif', '', '20', 'required', '[Tgl Aktif]'); ?>
                                    </div>
                                    <label class="col-sm-2 col-form-label font-weight-normal">Sampai</label>
                                    <div class="col-sm-3">
                                        <?= $helper->text_readonly('txttgl_sampai', '', '20', 'required', '[Tgl Sampai]'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Status</label>
                                    <div class="col-sm-8">
                                        <?= hidden_('txtkode_status', '', '100') ?>
                                        <?= $helper->text_readonly('txtstatus', '', '100', 'required', '[Status]'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Hak Kelas</label>
                                    <div class="col-sm-3">
                                        <?= hidden_('txtkode_hak_kls', '', '100') ?>
                                        <?= $helper->text_readonly('txthak_kls', '', '100', 'required', '[Hak Kelas]'); ?>
                                    </div>
                                    <label class="col-sm-2 col-form-label font-weight-normal">No. Telp</label>
                                    <div class="col-sm-5">
                                        <?= text_('txttelp', '', '20', 'required', '[Nomor Telp]'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-lightblue">
                            <div class="card-header bg-lightblue">
                                <h3 class="card-title"><i class="fa fa-book-medical"></i> SEP</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">No. SEP</label>
                                    <div class="col-sm-5">
                                        <?= text_icon('txtno_sep', '', '100', '', '[Nomor SEP]', 'fa fa-search'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Tgl. SEP</label>
                                    <div class="col-sm-4">
                                        <?= text_date('txttgl_sep', date('Y-m-d'), '20', 'required', '[yyy-mm-dd]') ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Pelayanan</label>
                                    <div class="col-sm-4">
                                        <?= select_keyval('selpelayanan', '2', $helper->pelayanan(), 'required', 'Pelayanan') ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">PPK</label>
                                    <div class="col-sm-3">
                                        <?= $helper->text_readonly('txtkode_ppk', KODE_BPJS, '20', '', '[Kode PPK]'); ?>
                                    </div>
                                    <div class="col-sm-7">
                                        <?= $helper->text_readonly('txtnama_ppk', METATITLE, '100', '', '[Nama PPK]'); ?>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label font-weight-normal"></label>
                                    <div class="col-sm-3">
                                        <?= checkbox_1('chknaik_kelas', '0', ['Naik Kelas' => '1'], ''); ?>
                                    </div>
                                    <div class="col-sm-3" id="kelas" style="display: none;">
                                        <?= select_keyval('selkelas', '0', $helper->kelas(), '', 'Kelas') ?>
                                    </div>
                                </div>
                                <div class="row" id="cara_bayar" style="display: none;">
                                    <label class="col-sm-2 col-form-label font-weight-bold">Cara Bayar</label>
                                    <div class="col-sm-3">
                                        <?= select_keyval('selcara_bayar', '0', $helper->cara_bayar(), '', 'Cara Bayar'); ?>
                                    </div>
                                    <div class="col-sm-7">
                                        <?= text_('txtpenanggung_jawab', '', '100', '', '[Penanggung Jawab]'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2"></label>
                                    <div class="col-sm-3">
                                        <?= checkbox_1('chkcob', '0', ['Peserta COB' => '1'], ''); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ml-1 mb-3">
                            <button id="btn-sep-internal" class="btn btn-md btn-default"><i class="fa fa-list"></i> SEP Internal</button>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-lightblue">
                            <div class="card-header bg-lightblue">
                                <h3 class="card-title"><i class="fa fa-book-medical"></i> Rujukan</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Asal Rujukan</label>
                                    <div class="col-sm-5">
                                        <?= select_keyval('selasal_rujukan', '1', $helper->asal_rujukan(), '', 'Asal Rujukan'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Tgl. Rujukan</label>
                                    <div class="col-sm-4">
                                        <?= text_date('txttgl_rujukan', date('Y-m-d'), '20', '', '[yyyy-mm-dd]'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">No. Rujukan</label>
                                    <div class="col-sm-5">
                                        <?= text_icon('txtno_rujukan', '', '100', '', '[No Rujukan]', 'fa fa-search'); ?>
                                    </div>
                                    <div class="col-sm-5">
                                        <button id="btn-list-rujukan" class="btn btn-sm btn-default"><i class="fa fa-list"></i> List Rujukan</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">PPK Rujukan</label>
                                    <div class="col-sm-3">
                                        <?= $helper->text_readonly('txtkode_ppk_rujukan', '', '20', '', '[Kode PPK Rujukan]'); ?>
                                    </div>
                                    <div class="col-sm-7">
                                        <?= $helper->text_('txtnama_ppk_rujukan', '', '100', 'autocomplate', '[Nama PPK Rujukan]', 'data-search="faskes1" data-input="ppk_rujukan"'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card card-outline card-secondary">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-5 col-form-label font-weight-bold">
                                        <?= checkbox_('chkkontrol', '0', ['KONTROL / SPRI' => '1'], ''); ?>
                                    </div>
                                </div>
                                <div id="kontrol" style="display: none;">
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label font-weight-normal">Tanggal</label>
                                        <div class="col-sm-4">
                                            <?= text_date('txttgl_kontrol', '', '20', '', '[yyyy-mm-dd]'); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label font-weight-normal">Nomor</label>
                                        <div class="col-sm-5">
                                            <?= text_icon('txtno_kontrol', '', '20', '', '[Nomor]', 'fa fa-search'); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label font-weight-bold">DPJP</label>
                                        <div class="col-sm-3">
                                            <?= $helper->text_readonly('txtkode_dpjp_kontrol', '', '20', '', '[Kode DPJP]'); ?>
                                        </div>
                                        <div class="col-sm-7">
                                            <?= $helper->text_readonly('txtnama_dpjp_kontrol', '', '100', '', '[Nama DPJP]', 'fa fa-search'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card card-outline card-secondary">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-5 col-form-label font-weight-bold">
                                        <?= checkbox_('chklakalantas', '0', ['LAKA LANTAS' => '1'], ''); ?>
                                    </div>
                                </div>
                                <div id="lakalantas" style="display: none;">
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label font-weight-normal">Lakalantas</label>
                                        <div class="col-sm-5">
                                            <?= select_keyval('sellakalantas', '0', $helper->lakalantas(), '', 'Lakalantas'); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label font-weight-normal">Tgl Laka</label>
                                        <div class="col-sm-4">
                                            <?= text_date('txttgl_laka', '', '20', '', '[yyyy-mm-dd]'); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label font-weight-normal">No. LP</label>
                                        <div class="col-sm-5">
                                            <?= text_('txtno_lp', '', '50', '', '[Nomor LP]'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label font-weight-normal">Keterangan</label>
                                        <div class="col-sm-10">
                                            <?= textarea_('txtket_laka', '', '100', '', '[Keterangan]'); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label font-weight-normal">Suplesi</label>
                                        <div class="col-sm-3 pt-2">
                                            <?= radio_keyval('selsuplesi', '0', ['Tidak' => 0, 'Ya' => 1], '', 'Suplesi'); ?>
                                        </div>
                                        <label class="col-sm-2 col-form-label font-weight-normal">No. Suplesi</label>
                                        <div class="col-sm-5">
                                            <?= text_('txtno_suplesi', '', '20', '', '[Nomor Suplesi]'); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-sm-2 col-form-label font-weight-normal">Lokasi Laka</label>
                                        <div class="col-sm-3">
                                            <select name="selprovinsi" id="selprovinsi" class="select2 form-control form-control-sm">
                                                <option value="">[Pilih Provinsi]</option>
                                                <?php
                                                $qprov = $this->mapp->qprovinsi(0);
                                                foreach ($qprov->getResultArray() as $rprov) {
                                                    echo '<option value="' . $rprov['IDPROVINSI'] . '">' . $rprov['NAMAPROVINSI'] . '</option>';
                                                }
                                                ?>
                                            </select>
                                            <input value="<?php if (isset($_GET['KOTA'])) {
                                                                echo $_GET['KOTA'];
                                                            } ?>" type="hidden" name="KOTAHIDDEN" id="KOTAHIDDEN">
                                            <input value="<?php if (isset($_GET['KECAMATAN'])) {
                                                                echo $_GET['KECAMATAN'];
                                                            } ?>" type="hidden" name="KECAMATANHIDDEN" id="KECAMATANHIDDEN">
                                        </div>
                                        <div class="col-sm-3">
                                            <div id="kotapilih"><select name="selkota" id="selkota" class="select2 form-control form-control-sm">
                                                    <option value="0">-</option>
                                                </select></div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div id="kecamatanpilih"><select name="selkecamatan" id="selkecamatan" class="select2 form-control form-control-sm">
                                                    <option value="0">-</option>
                                                </select></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-lightblue">
                            <div class="card-header bg-lightblue">
                                <h3 class="card-title"><i class="fa fa-sign"></i> Kunjungan</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Poli Tujuan</label>
                                    <div class="col-sm-3">
                                        <?= $helper->text_readonly('txtkode_poli', '', '100', '', '[Kode Poli]'); ?>
                                    </div>
                                    <div class="col-sm-7">
                                        <?= $helper->text_('txtnama_poli', '', '100', 'autocomplate', '[Nama Poli]', 'data-search="poli" data-input="poli"'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal"></label>
                                    <div class="col-sm-3">
                                        <?= checkbox_1('seleksekutif', '0', ['Poli Eksekutif' => '1',], ''); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">DPJP</label>
                                    <div class="col-sm-3">
                                        <?= $helper->text_readonly('txtkode_dpjp_kunjungan', '', '100', 'required', '[Kode DPJP]'); ?>
                                    </div>
                                    <div class="col-sm-7">
                                        <?= $helper->text_('txtnama_dpjp_kunjungan', '', '100', 'required autocomplate', '[Nama DPJP]', 'data-search="dpjp" data-input="dpjp_kunjungan"'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Diagnosa</label>
                                    <div class="col-sm-3">
                                        <?= $helper->text_readonly('txtkode_diagnosa', '', '100', 'required', '[Kode Diagnosa]'); ?>
                                    </div>
                                    <div class="col-sm-7">
                                        <?= $helper->text_('txtnama_diagnosa', '', '100', 'required autocomplate', '[Nama Diagnosa]', 'data-search="diagnosa" data-input="diagnosa"'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Kunjungan</label>
                                    <div class="col-sm-5">
                                        <?= select_keyval('selkunjungan', '0', $helper->kunjungan(), '', 'Kunjungan'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Procedure</label>
                                    <div class="col-sm-5">
                                        <?= select_keyval('selprocedure', '0', $helper->procedure(), '', 'Prosedure'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Asesmen</label>
                                    <div class="col-sm-10">
                                        <?= select_keyval('selasesmen', '0', $helper->asesmen(), '', 'Asesmen'); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Catatan</label>
                                    <div class="col-sm-10">
                                        <?= textarea_('txtcatatan', '', '100', ''); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-sm-2 col-form-label font-weight-normal">Katarak</label>
                                    <div class="col-sm-10 pt-2">
                                        <?= checkbox_1('selkatarak', '0', ['Ya' => '1',], ''); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="form-group text-left p-2">
                <button id="save-sep" class="btn btn-sm btn-primary"><i class="fa fa-save"></i> Simpan </button>
                <button id="reset-form" class="btn btn-sm btn-warning"> Reset </button>
                <button id="hapus-sep" class="btn btn-sm btn-danger update-sep" style="display: none;"><i class="fa fa-trash"></i> Hapus </button>
                <button id="print-sep" class="btn btn-sm btn-secondary update-sep" style="display: none;"><i class="fa fa-print"></i> Print </button>
            </div>
        </div>
    </div>
    <div class="card card-outline card-info sep-histori">
        <div class="card-body">
            <div class="row mb-4">
                <button id="btn-histori" class="btn btn-info">History SEP</button>
            </div>
            <div class="table-responsive div-histori">
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>moment/moment-timezone-with-data.min.js"></script>
<script type="text/javascript">
    <?= $js_global ?>
    let status_input = null;

    $(document).ready(function() {
        $("input[name='selrujukan_cek']").on('change', function() {
            let val = $("input[name='selrujukan_cek']:checked").val();
            if (val == 1) {
                $('.rujukan_manual').hide();
                $('.rujukan_non_manual').show();
            } else {
                $('.rujukan_manual').show();
                $('.rujukan_non_manual').hide();
            }
        });

        $("#txttgl_sep_cek, #txttgl_sep, #txttgl_rujukan, #txttgl_kontrol, #txttgl_laka").datepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "-100:+1",
            dateFormat: "yy-mm-dd"
        });

        $(".autocomplate").autocomplete({
            source: function(request, response) {
                const el = $(this.element);
                const search = el.data('search');
                const tgl = $('#txttgl_sep').val();
                const poli = $('#txtkode_poli').val();
                const pelayanan = poli == 'IGD' ? '1' : $('#selpelayanan').val();
                $.ajax({
                    url: "<?= base_url('bpjsvclaim/autocomplete_search'); ?>", // Ganti dengan URL API yang sesuai
                    dataType: "json",
                    data: {
                        search,
                        tgl,
                        pelayanan,
                        poli,
                        kode: request.term
                    },
                    success: function(result) {
                        response(result.data); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        let msg = xhr.responseJSON?.error;
                        toastr.error(msg);
                        response([]);
                    }
                });
            },
            minLength: 3, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                const input = $(this).data('input');
                $("#txtkode_" + input).val(ui.item.value);
                $("#txtnama_" + input).val(ui.item.label);
                return false;
            }
        });

        $("label[for='txtno_peserta']").on("click", function() {
            setRujukanByPeserta($('#txtno_peserta').val(), 2, 'form');
        });

        $("label[for='txtnik']").on("click", function() {
            setRujukanByPeserta($('#txtnik').val(), 1, 'form');
        });

        $("label[for='txtno_sep']").on("click", function() {
            detailSep($('#txtno_sep').val());
        });

        $("label[for='txtno_rujukan']").on("click", function() {
            setRujukan($('#txtno_rujukan').val(), $('#selasal_rujukan').val());
        });

        $("label[for='txtno_kontrol']").on("click", function() {
            setKontrol($('#txtno_kontrol').val());
        });

        $('#btn-sep-internal').on('click', function(e) {
            e.preventDefault();
            const sep = $('#txtno_sep').val();
            if (sep == '') toastr.error('SEP tidak boleh kosong');
            else open_modal('SEP Internal', '<?= base_url() ?>bpjsvclaim/sepinternal?sep=' + sep, '<img src="<?= IMG_URL ?>loading_1.gif">');
        });

        $('#btn-list-rujukan').on('click', function(e) {
            e.preventDefault();
            const no = $('#txtno_peserta').val();
            const asal = $('#selasal_rujukan').val() || 1;
            const tgl = $('#txttgl_rujukan').val();
            open_modal('Rujukan Faskes Tingkat ' + asal, '<?= base_url() ?>bpjsvclaim/listrujukan?no=' + no + '&asal=' + asal + '&tgl=' + tgl + '&jenis=2', '<img src="<?= IMG_URL ?>loading_1.gif">');
        });

        $("#chknaik_kelas").on('change', function() {
            if ($(this).is(":checked")) {
                $('#kelas').show();
                $('#cara_bayar').show();
            } else {
                $('#kelas').hide();
                $('#cara_bayar').hide();
            }
        });

        $("#chkkontrol").on('change', function() {
            if ($(this).is(":checked")) {
                $('#kontrol').show();
            } else {
                $('#kontrol').hide();
            }
        });

        $("#chklakalantas").on('change', function() {
            if ($(this).is(":checked")) {
                $('#lakalantas').show();
            } else {
                $('#lakalantas').hide();
            }
        });

        $("#selprovinsi").on('blur change', function() {
            var selectValues = $("#selprovinsi").val();
            var kotaHidden = $("#KOTAHIDDEN").val();
            var kecHidden = $("#KECAMATANHIDDEN").val();

            var posting = $.post('<?= base_url() ?>ajaxload/lokasi', {
                kdprov: selectValues,
                kdkota: kotaHidden,
                kdkec: kecHidden,
                load_kota: 'true'
            });
            posting.done(function(data) {
                $('#kotapilih').html(data);
                $('select#selkota').val(kotaHidden).trigger('change');

                $('#kecamatanpilih').html("<select name=\"selkecamatan\" class=\"form-control input-sm\" title=\"[Pilih Kecamatan]\" id=\"selkecamatan\"><option value=\"0\"> - </option></select>");
            });
        });

        $('#open-cari-rujukan').on('click', function() {
            const no = '';
            const asal = $('#selasal_rujukan_cek').val() || 1;
            const tgl = $('#txttgl_sep_cek').val();
            const jenis = 1;
            open_modal('Rujukan Faskes Tingkat ' + asal, '<?= base_url() ?>bpjsvclaim/listrujukan?no=' + no + '&asal=' + asal + '&tgl=' + tgl + '&jenis=' + jenis, '<img src="<?= IMG_URL ?>loading_1.gif">');
        });

        $('#btn-cari-rujukan-sep').on('click', function() {
            let pilihan = $("input[name='selrujukan_cek']:checked").val();
            if (pilihan == 1) {
                const no = $('#txtno_rujukan_cek').val();
                const asal = $('#selasal_rujukan_cek').val();
                setRujukan(no, asal);
            } else if (pilihan == 2) {
                const jenis = document.querySelector('input[name="selno_cek_manual"]:checked')?.value;
                setRujukanByPeserta($('#txtno_cek_manual').val(), jenis, 'cek');
            }
        });

        $('#btn-histori').on('click', function() {
            histori();
        });

        $('#save-sep').on('click', function() {
            if (!validateForm()) {
                return;
            }
            if (status_input == 'add') {
                const url = "<?= base_url('bpjsvclaim/save_sep') ?>";
                saveSep(url);
            } else {
                const url = "<?= base_url('bpjsvclaim/update_sep') ?>";
                saveSep(url);
            }
        });

        $('#reset-form').on('click', function() {
            reset();
            $('.update-sep').hide();
            $('#save-sep').html('<i class="fa fa-save"></i> Simpan');
            fokus('.cari-form');
        });

        $('#hapus-sep').on('click', function() {
            const sep = $('#txtno_sep').val();
            if (sep == '') toastr.error('SEP tidak boleh kosong');
            else deleteSep(sep);
        });

        $('#print-sep').on('click', function() {
            const sep = $('#txtno_sep').val();
            if (sep == '') toastr.error('SEP tidak boleh kosong');
            else printSep(sep);
        });
    });

    const today = new Date().toISOString().split('T')[0];
    let historiTable = null;

    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }

    function setDataBySep(data) {
        const peserta = data.pesertaEks || data.peserta || {};
        const mr = peserta.mr || {};
        const statusPeserta = peserta.statusPeserta || {};
        const hakKelas = peserta.hakKelas || {};
        const klsRawat = data.klsRawat || {};
        const rujukan = data.rujukanEks?.rujukan || {};
        const provPerujuk = rujukan.provPerujuk || data.kontrolEks?.sep?.provPerujuk || {};
        const kontrol = data.kontrol || {};
        const lokasi = data.lokasiKejadian || {};
        const dpjp = data.dpjp || {};
        const kelasNaik = String(klsRawat.klsRawatNaik ?? '');
        const naikKelas = kelasNaik !== '' && kelasNaik !== '0';
        const isCob = data.cob === '1' || data.cob === 1 || data.cob === true;
        const statusLaka = String(data.kdStatusKecelakaan ?? '');
        const isLaka = statusLaka !== '' && statusLaka !== '0';
        const potensiPrb = peserta.potensiPRB ?? data.peserta?.potensiPRB;

        status_input = 'edit';
        $('#save-sep').html('<i class="fa fa-save"></i> Edit & Simpan');
        $('.update-sep').show();
        if (potensiPrb === 'True' || potensiPrb === true) $('.prb').show();
        else $('.prb').hide();
        // peserta
        $('#txtno_peserta').val(peserta.noKartu || '');
        $('#txtnik').val(peserta.nik || '');
        $('#txtmr').val(mr.noMR || '');
        $('#txtnama_peserta').val(peserta.nama || '');
        $('#txttgl_lahir').val(peserta.tglLahir || '');
        $('#txtjenis_kelamin').val(
            (peserta.sex || peserta.kelamin) === 'L' ? 'Laki-laki' : 'Perempuan'
        );
        $('#txttgl_aktif').val(peserta.tglTMT || '');
        $('#txttgl_sampai').val(peserta.tglTAT || '');
        $('#txtkode_status').val(statusPeserta.kode || '');
        $('#txtstatus').val(statusPeserta.keterangan || '');
        $('#txtkode_hak_kls').val(hakKelas.kode || '');
        $('#txthak_kls').val(hakKelas.keterangan || (typeof hakKelas === 'string' ? hakKelas : ''));
        $('#txttelp').val(mr.noTelepon || '');
        // sep
        $('#txtno_sep').val(data.noSep);
        $('#txttgl_sep').val(data.tglSep);
        $('#selpelayanan').val(data.jnsPelayanan == 'Rawat Jalan' ? 2 : 1);
        $('#txtkode_ppk').val('<?= KODE_BPJS ?>');
        $('#txtnama_ppk').val('<?= METATITLE ?>');
        $('#chknaik_kelas').prop('checked', naikKelas);
        $('#kelas, #cara_bayar').toggle(naikKelas);
        $('#selkelas').val(klsRawat.klsRawatNaik || '');
        $('#selcara_bayar').val(klsRawat.pembiayaan || '');
        $('#txtpenanggung_jawab').val(klsRawat.penanggungJawab || '');
        $('#chkcob').prop('checked', isCob);
        // rujukan
        $('#selasal_rujukan').val(data.rujukanEks?.asalFaskes || provPerujuk.asalRujukan || '');
        $('#txttgl_rujukan').val(rujukan.tglKunjungan || provPerujuk.tglRujukan || '');
        $('#txtno_rujukan').val(data.noRujukan || rujukan.noKunjungan || '');
        $('#txtkode_ppk_rujukan').val(provPerujuk.kode || provPerujuk.kdProviderPerujuk || '');
        $('#txtnama_ppk_rujukan').val(provPerujuk.nama || provPerujuk.nmProviderPerujuk || '');
        // kontrol / spri
        // $('#chkkontrol').val(data.kontrol.noSurat ? '1' : '0');
        $('#chkkontrol').prop('checked', !!kontrol.noSurat);
        if (kontrol.noSurat) {
            $('#kontrol').show();
            $('#txttgl_kontrol').val(data.kontrolEks?.tglRencanaKontrol || '');
            $('#txtno_kontrol').val(kontrol.noSurat);
            $('#txtkode_dpjp_kontrol').val(kontrol.kdDokter || '');
            $('#txtnama_dpjp_kontrol').val(kontrol.nmDokter || '');
        } else {
            $('#kontrol').hide();
        }
        // laka lantas
        $('#chklakalantas').prop('checked', isLaka);
        $('#lakalantas').toggle(isLaka);
        $('#sellakalantas').val(data.kdStatusKecelakaan || '0');
        $('#txttgl_laka').val(lokasi.tglKejadian || '');
        $('#txtno_lp').val('');
        $('#txtket_laka').val(lokasi.ketKejadian || '');
        $("input[name='selsuplesi']").prop('checked', false);
        $('#txtno_suplesi').val('');
        $('#KOTAHIDDEN').val(lokasi.kdKab || '');
        $('#KECAMATANHIDDEN').val(lokasi.kdKec || '');
        $('#selprovinsi').val(lokasi.kdProp || '').trigger('change');
        // kunjungan
        $('#txtkode_poli').val(rujukan.poliRujukan?.kode || data.kodePoli || '');
        $('#txtnama_poli').val(data.poli || rujukan.poliRujukan?.nama || '');
        $('#seleksekutif').val(data.poliEksekutif || '0');
        $('#txtkode_dpjp_kunjungan').val(dpjp.kdDPJP || '');
        $('#txtnama_dpjp_kunjungan').val(dpjp.nmDPJP || '');
        $('#txtkode_diagnosa').val(rujukan.diagnosa?.kode || data.kodeDiagnosa || '');
        $('#txtnama_diagnosa').val(data.diagnosa || rujukan.diagnosa?.nama || '');
        $('#selkunjungan').val(data.tujuanKunj?.kode || '');
        $('#selprocedure').val(data.flagProcedure?.kode || '');
        $('#selasesmen').val(data.assestmenPel?.kode || '');
        $('#txtcatatan').val(data.catatan || '');
        $('#selkatarak').val(data.katarak || '0');
    }

    function setDataByRujukan(data) {
        status_input = 'add';
        $('#save-sep').html('<i class="fa fa-save"></i> Simpan');
        $('.update-sep').hide();
        if (data.rujukan.peserta.informasi.prolanisPRB != null) $('.prb').show();
        else $('.prb').hide();
        const umur = hitungUmur(data.rujukan.peserta.tglLahir);
        $('#txtumur').val(umur.tahun);
        // peserta
        $('#txtno_peserta').val(data.rujukan.peserta.noKartu);
        $('#txtnik').val(data.rujukan.peserta.nik);
        $('#txtmr').val(data.rujukan.peserta.mr.noMR);
        $('#txtnama_peserta').val(data.rujukan.peserta.nama);
        $('#txttgl_lahir').val(data.rujukan.peserta.tglLahir);
        $('#txtjenis_kelamin').val(
            data.rujukan.peserta.sex == 'L' ? 'Laki-laki' : 'Perempuan'
        );
        $('#txttgl_aktif').val(data.rujukan.peserta.tglTMT);
        $('#txttgl_sampai').val(data.rujukan.peserta.tglTAT);
        $('#txtkode_status').val(data.rujukan.peserta.statusPeserta.kode);
        $('#txtstatus').val(data.rujukan.peserta.statusPeserta.keterangan);
        $('#txtkode_hak_kls').val(data.rujukan.peserta.hakKelas.kode);
        $('#txthak_kls').val(data.rujukan.peserta.hakKelas.keterangan);
        $('#txttelp').val(data.rujukan.peserta.mr.noTelepon);
        // sep
        $('#txtno_sep').val('');
        $('#txttgl_sep').val($('#txttgl_sep_cek').val());
        $('#selpelayanan').val(2);
        $('#txtkode_ppk').val('<?= KODE_BPJS ?>');
        $('#txtnama_ppk').val('<?= METATITLE ?>');
        $('#chknaik_kelas').val(0);
        $('#selkelas').val('');
        $('#selcara_bayar').val('');
        $('#txtpenanggung_jawab').val('');
        $('#chkcob').val('');
        // rujukan
        $('#selasal_rujukan').val(data.asalFaskes);
        $('#txttgl_rujukan').val(data.rujukan.tglKunjungan);
        $('#txtno_rujukan').val(data.rujukan.noKunjungan);
        $('#txtkode_ppk_rujukan').val(data.rujukan.provPerujuk.kode);
        $('#txtnama_ppk_rujukan').val(data.rujukan.provPerujuk.nama);
        // kontrol / spri
        // $('#chkkontrol').val(0);
        $('#chkkontrol').prop('checked', false);
        $('#kontrol').hide();
        $('#txttgl_kontrol').val('');
        $('#txtno_kontrol').val('');
        $('#txtkode_dpjp_kontrol').val('');
        $('#txtnama_dpjp_kontrol').val('');
        // laka lantas
        $('#chklakalantas').val('');
        $('#sellakalantas').val('');
        $('#txttgl_laka').val('');
        $('#txtno_lp').val('');
        $('#txtket_laka').val('');
        $('#selsuplesi').val('');
        $('#txtno_suplesi').val('');
        $('#selprovinsi').val('');
        $('#selkota').val('');
        $('#selkecamatan').val('');
        // kunjungan
        $('#txtkode_poli').val(data.rujukan.poliRujukan.kode);
        $('#txtnama_poli').val(data.rujukan.poliRujukan.nama);
        $('#seleksekutif').val(0);
        $('#txtkode_dpjp_kunjungan').val('');
        $('#txtnama_dpjp_kunjungan').val('');
        $('#txtkode_diagnosa').val(data.rujukan.diagnosa.kode);
        $('#txtnama_diagnosa').val(data.rujukan.diagnosa.nama);
        $('#selkunjungan').val('');
        $('#selprocedure').val('');
        $('#selasesmen').val('');
        $('#txtcatatan').val('');
        $('#selkatarak').val('');
    }

    function setDataByPeserta(data, action) {
        status_input = 'add';
        $('#save-sep').html('<i class="fa fa-save"></i> Simpan');
        $('.update-sep').hide();
        if (data.peserta.informasi.prolanisPRB != null) $('.prb').show();
        else $('.prb').hide();
        const umur = hitungUmur(data.peserta.tglLahir);
        $('#txtumur').val(umur.tahun);
        // peserta
        $('#txtno_peserta').val(data.peserta.noKartu);
        $('#txtnik').val(data.peserta.nik);
        $('#txtmr').val(data.peserta.mr.noMR);
        $('#txtnama_peserta').val(data.peserta.nama);
        $('#txttgl_lahir').val(data.peserta.tglLahir);
        $('#txtjenis_kelamin').val(
            data.peserta.sex == 'L' ? 'Laki-laki' : 'Perempuan'
        );
        $('#txttgl_aktif').val(data.peserta.tglTMT);
        $('#txttgl_sampai').val(data.peserta.tglTAT);
        $('#txtkode_status').val(data.peserta.statusPeserta.kode);
        $('#txtstatus').val(data.peserta.statusPeserta.keterangan);
        $('#txtkode_hak_kls').val(data.peserta.hakKelas.kode);
        $('#txthak_kls').val(data.peserta.hakKelas.keterangan);
        $('#txttelp').val(data.peserta.mr.noTelepon);
        // sep
        $('#txtno_sep').val('');
        $('#txttgl_sep').val(
            action == 'form' ? today : $('#txttgl_sep_cek').val()
        );
        $('#selpelayanan').val(
            action == 'form' ? 2 : $('#selpelayanan_cek_manual').val()
        );
        $('#txtkode_ppk').val('<?= KODE_BPJS ?>');
        $('#txtnama_ppk').val('<?= METATITLE ?>');
        $('#chknaik_kelas').val(0);
        $('#selkelas').val('');
        $('#selcara_bayar').val('');
        $('#txtpenanggung_jawab').val('');
        $('#chkcob').val('');
        // rujukan
        $('#selasal_rujukan').val(
            action == 'form' ? (data.rujukan?.asalFaskes || '') : '1'
        );
        $('#txttgl_rujukan').val(
            action == 'form' ? (data.rujukan?.rujukan.tglKunjungan || '') : ''
        );
        $('#txtno_rujukan').val(
            action == 'form' ? (data.rujukan?.rujukan.noKunjungan || '') : ''
        );
        $('#txtkode_ppk_rujukan').val(
            action == 'form' ? (data.rujukan?.rujukan.provPerujuk.kode || '') : $('#txtkode_ppk_manual').val()
        );
        $('#txtnama_ppk_rujukan').val(
            action == 'form' ? (data.rujukan?.rujukan.provPerujuk.nama || '') : $('#txtnama_ppk_manual').val()
        );
        // kontrol / spri
        // $('#chkkontrol').val(0);
        $('#chkkontrol').prop('checked', false);
        $('#kontrol').hide();
        $('#txttgl_kontrol').val('');
        $('#txtno_kontrol').val('');
        $('#txtkode_dpjp_kontrol').val('');
        $('#txtnama_dpjp_kontrol').val('');
        // laka lantas
        $('#chklakalantas').val('');
        $('#sellakalantas').val('');
        $('#txttgl_laka').val('');
        $('#txtno_lp').val('');
        $('#txtket_laka').val('');
        $('#selsuplesi').val('');
        $('#txtno_suplesi').val('');
        $('#selprovinsi').val('');
        $('#selkota').val('');
        $('#selkecamatan').val('');
        // kunjungan
        $('#txtkode_poli').val(
            action == 'form' ? (data.rujukan?.rujukan.poliRujukan.kode || '') : 'IGD'
        );
        $('#txtnama_poli').val(
            action == 'form' ? (data.rujukan?.rujukan.poliRujukan.nama || '') : 'INSTALASI GAWAT DARURAT'
        );
        $('#seleksekutif').val(0);
        $('#txtkode_dpjp_kunjungan').val('');
        $('#txtnama_dpjp_kunjungan').val('');
        $('#txtkode_diagnosa').val(
            action == 'form' ? (data.rujukan?.rujukan.diagnosa.kode || '') : ''
        );
        $('#txtnama_diagnosa').val(
            action == 'form' ? (data.rujukan?.rujukan.diagnosa.nama || '') : ''
        );
        $('#selkunjungan').val('');
        $('#selprocedure').val('');
        $('#selasesmen').val('');
        $('#txtcatatan').val('');
        $('#selkatarak').val('');
    }

    function setDataByKontrol(data) {
        status_input = 'add';
        $('#save-sep').html('<i class="fa fa-save"></i> Simpan');
        $('.update-sep').hide();
        if (data.peserta.informasi.prolanisPRB != null) $('.prb').show();
        else $('.prb').hide();
        const umur = hitungUmur(data.peserta.tglLahir);
        $('#txtumur').val(umur.tahun);
        // peserta
        $('#txtno_peserta').val(data.peserta.noKartu);
        $('#txtnik').val(data.peserta.nik);
        $('#txtmr').val(data.peserta.mr.noMR);
        $('#txtnama_peserta').val(data.peserta.nama);
        $('#txttgl_lahir').val(data.peserta.tglLahir);
        $('#txtjenis_kelamin').val(
            data.peserta.sex == 'L' ? 'Laki-laki' : 'Perempuan'
        );
        $('#txttgl_aktif').val(data.peserta.tglTMT);
        $('#txttgl_sampai').val(data.peserta.tglTAT);
        $('#txtkode_status').val(data.peserta.statusPeserta.kode);
        $('#txtstatus').val(data.peserta.statusPeserta.keterangan);
        $('#txtkode_hak_kls').val(data.peserta.hakKelas.kode);
        $('#txthak_kls').val(data.peserta.hakKelas.keterangan);
        $('#txttelp').val(data.peserta.mr.noTelepon);
        // sep
        $('#txtno_sep').val('');
        $('#txttgl_sep').val(today);
        $('#selpelayanan').val(data.jnsKontrol);
        $('#txtkode_ppk').val('<?= KODE_BPJS ?>');
        $('#txtnama_ppk').val('<?= METATITLE ?>');
        $('#chknaik_kelas').val(0);
        $('#selkelas').val('');
        $('#selcara_bayar').val('');
        $('#txtpenanggung_jawab').val('');
        $('#chkcob').val('');
        // rujukan
        $('#selasal_rujukan').val(data.sep.provPerujuk.asalRujukan);
        $('#txttgl_rujukan').val(data.sep.provPerujuk.tglRujukan);
        $('#txtno_rujukan').val(data.sep.provPerujuk.noRujukan);
        $('#txtkode_ppk_rujukan').val(data.sep.provPerujuk.kdProviderPerujuk);
        $('#txtnama_ppk_rujukan').val(data.sep.provPerujuk.nmProviderPerujuk);
        // kontrol / spri
        // $('#chkkontrol').val(1);
        $('#chkkontrol').prop('checked', true);
        $('#kontrol').show();
        $('#txttgl_kontrol').val(data.tglRencanaKontrol);
        $('#txtno_kontrol').val(data.noSuratKontrol);
        $('#txtkode_dpjp_kontrol').val(data.kodeDokterPembuat);
        $('#txtnama_dpjp_kontrol').val(data.namaDokterPembuat);
        // laka lantas
        $('#chklakalantas').val('');
        $('#sellakalantas').val('');
        $('#txttgl_laka').val('');
        $('#txtno_lp').val('');
        $('#txtket_laka').val('');
        $('#selsuplesi').val('');
        $('#txtno_suplesi').val('');
        $('#selprovinsi').val('');
        $('#selkota').val('');
        $('#selkecamatan').val('');
        // kunjungan
        $('#txtkode_poli').val(data.poliTujuan);
        $('#txtnama_poli').val(data.namaPoliTujuan);
        $('#seleksekutif').val(0);
        $('#txtkode_dpjp_kunjungan').val(data.kodeDokter);
        $('#txtnama_dpjp_kunjungan').val(data.namaDokter);
        const diagnosa = data.sep.diagnosa.split(' - ');
        $('#txtkode_diagnosa').val(diagnosa[0] || '');
        $('#txtnama_diagnosa').val(diagnosa[1] || '');
        $('#selkunjungan').val('');
        $('#selprocedure').val('');
        $('#selasesmen').val('');
        $('#txtcatatan').val('');
        $('#selkatarak').val('');
    }

    function reset() {
        $('#formSep input, #formSep textarea, #formSep select').val('');
        $(".div-histori").html('');
        $('#modal-rujukan').modal('hide');
        $('.prb').hide();
    }

    function fokus(element) {
        $('html, body').animate({
            scrollTop: $(element).offset().top
        }, 500, function() {
            $(element).focus();
        });
    }

    function setRujukan(no, asal) {
        $('#myModal').modal('hide');
        $('#txtno_rujukan_cek').val(no);
        $('#selasal_rujukan_cek').val(asal);
        loading_start();
        const url = "<?= base_url('bpjsvclaim/get_rujukanByRujukan') ?>";
        fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    no,
                    asal
                })
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    throw data;
                }
                return data;
            })
            .then(result => {
                reset();
                fokus('.sep-input');
                setDataByRujukan(result.data);
                toastr.success(result.message);
                histori();
            })
            .catch(xhr => {
                let msg = xhr?.error || "Gagal mengambil data rujukan";
                toastr.error(msg);
            })
            .finally(() => {
                loading_stop();
            });
    }

    function setRujukanByPeserta(no, jenis, action) {
        loading_start();
        const url = "<?= base_url('bpjsvclaim/get_rujukanByPeserta') ?>";
        fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    no,
                    jenis
                })
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    throw data;
                }
                return data;
            })
            .then(result => {
                reset();
                fokus('.sep-input');
                setDataByPeserta(result.data, action);
                toastr.success(result.message);
                histori();
            })
            .catch(xhr => {
                let msg = xhr?.error || "Gagal mengambil data rujukan peserta";
                toastr.error(msg);
            })
            .finally(() => {
                loading_stop();
            });
    }

    function setKontrol(no) {
        loading_start();
        const url = "<?= base_url('bpjsvclaim/get_kontrolByKontrol') ?>";
        fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    no
                })
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    throw data;
                }
                return data;
            })
            .then(result => {
                reset();
                fokus('.sep-input');
                setDataByKontrol(result.data);
                toastr.success(result.message);
                histori();
            })
            .catch(xhr => {
                let msg = xhr?.error || "Gagal mengambil data kontrol";
                toastr.error(msg);
            })
            .finally(() => {
                loading_stop();
            });
    }

    function detailSep(noSep) {
        loading_start();
        const url = "<?= base_url('bpjsvclaim/get_sepBySep') ?>";
        fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    no: noSep
                })
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    throw data;
                }
                return data;
            })
            .then(result => {
                reset();
                fokus('.sep-input');
                setDataBySep(result.data);
                toastr.success(result.message);
                histori();
            })
            .catch(xhr => {
                let msg = xhr?.error || "Gagal mengambil data SEP";
                toastr.error(msg);
            })
            .finally(() => {
                loading_stop();
            });
    }

    function histori() {
        loading_start();
        const no = $('#txtno_peserta').val();
        if (no !== '') {
            const url = "<?= base_url('bpjsvclaim/histori_sep') ?>";
            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        no
                    })
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) {
                        throw data;
                    }
                    return data;
                })
                .then(result => {
                    $(".div-histori").html(result.data);
                    if (!$.fn.DataTable.isDataTable('#tb-histori')) {
                        historiTable = $('#tb-histori').DataTable({
                            destroy: true,
                            select: {
                                style: 'single'
                            },
                            order: [
                                [0, "asc"]
                            ]
                        });
                    } else {
                        historiTable = $('#tb-histori').DataTable();
                    }
                    toastr.success(result.message);
                })
                .catch(xhr => {
                    let msg = xhr?.error || "Gagal mengambil histori SEP";
                    toastr.error(msg);
                })
                .finally(() => {
                    loading_stop();
                });
        } else {
            toastr.error('No kartu tidak boleh kosong');
            loading_stop();
        }
    }

    function deleteSep(noSep) {
        if (confirm("Apakah Anda yakin ingin menghapus SEP dengan nomor: " + noSep + "?")) {
            const url = "<?= base_url('bpjsvclaim/delete_sep') ?>";
            loading_start();
            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        noSep
                    })
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) {
                        throw data;
                    }
                    return data;
                })
                .then(result => {
                    reset();
                    toastr.success(result.message);
                })
                .catch(xhr => {
                    let msg = xhr?.error || "Gagal menghapus SEP";
                    toastr.error(msg);
                })
                .finally(() => {
                    loading_stop();
                });
        }
    }

    function saveSep(url) {
        loading_start();
        const form = document.getElementById('formSep');
        fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(new FormData(form))
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    throw data;
                }
                return data;
            })
            .then(result => {
                toastr.success(result.message);
                printSep(result.data);
                histori();
            })
            .catch(xhr => {
                let msg = xhr?.error || "Gagal menyimpan SEP";
                toastr.error(msg);
            })
            .finally(() => {
                loading_stop();
            });
    }

    function printSep(sep) {
        popUp('<?= base_url() ?>bpjsvclaim/print_sep?sep=' + sep);
    }

    function validateForm() {
        let isValid = true;
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        document.querySelectorAll('#formSep .required').forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.classList.add('is-invalid');
            }
        });
        return isValid;
    }
</script>
<?= $this->endSection() ?>