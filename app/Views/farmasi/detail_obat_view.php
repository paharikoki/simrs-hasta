<?= $this->extend('tpl/main_popup') ?>
<?= $this->section('content') ?>
<?php

use App\Helpers\BpjsHelper;
use App\Models\Mapp;
use App\Models\Mfarmasi;
use App\Libraries\Lfarmasi;

$this->mapp = new Mapp();
$this->mfarmasi = new Mfarmasi();
$this->request = \Config\Services::request();
$this->simrs = new Lfarmasi();
$this->helper = new BpjsHelper();
?>
<section class="content">
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-info-circle"></i> Detail Obat</h3>
            <div class="card-tools">
                <?= btn_custom_small('btnclose', 'Tutup', 'btn-primary', '<i class="fa fa-times"></i>') ?>
            </div>
        </div>
        <div class="card-body">
            <?php
            $marginobat = 25;
            $marginbpjsobat = 20;
            $qo = $this->mfarmasi->qobat($id, '');
            if (count($qo->getResult()) > 0) {
                $ro = $qo->getResult('array');
                $id = $ro[0]['ID'];
                $kode_obat = $ro[0]['KODE_OBAT'];
                $nama_obat = $ro[0]['NAMA_OBAT'];
                $barang_prod = $ro[0]['BARANG_PROD'];
                $produsen = $ro[0]['NAMA_PRODUSEN'];
                $minstok = $ro[0]['MINSTOK'];
                $maxstok = $ro[0]['MAXSTOK'];
                $idsupplier = $ro[0]['IDSUPPLIER'];
                $idsupplier = explode('#', $idsupplier);
                $stokall = $ro[0]['STOK_ALL_DEPO'] ?? 0;
                $volume = $ro[0]['VOLUME'] ?? 0;
                $hnaobat = $this->helper->formatAngka($ro[0]['HNA']);
                $hnabesarobat = $this->helper->formatAngka($ro[0]['HNA_BESAR']);
                $diskonobat = $this->helper->formatAngka($ro[0]['DISKON'], 3);
            } else {
                $id = $kode_obat = $nama_obat = $barang_prod = $produsen = $minstok = $maxstok = $idsupplier = '';
                $stokall = $volume = $hnaobat = $hnabesarobat = $diskonobat = 0;
            }

            $add = true;
            if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('ido')) {
                $judul = '<i class="fa fa-edit"></i> Edit Data';
                $ido = enc_dec(2, $this->request->getGet('ido'));
                $qdet = $this->mfarmasi->qdetail_obat($ido, '');
                if (count($qdet->getResult()) > 0) {
                    $row = $qdet->getResultArray();
                    $ido = $row[0]['ID'];
                    $batchfaktur = $row[0]['BATCH_FAKTUR'];
                    $nofaktur = $row[0]['NO_FAKTUR'];
                    $tgl_beli = dateformatindo($row[0]['TGL_BELI'], 71);
                    $tgl_expired = dateformatindo($row[0]['TGL_EXPIRED'], 71);
                    $iddepo = $row[0]['IDDEPO'];
                    $idsupp = $row[0]['IDSUPPLIER'];
                    $stok = $row[0]['STOK'];
                    $hna = $this->helper->formatAngka($row[0]['HNA']);
                    $hna_besar = $this->helper->formatAngka($row[0]['HNA_BESAR']);
                    $diskon = $this->helper->formatAngka($row[0]['DISKON'], 3);
                    $margin = $this->helper->formatAngka($row[0]['MARGIN'], 3);
                    $margin_bpjs = $this->helper->formatAngka($row[0]['MARGIN_BPJS'] ?? 20, 3);
                    $ppn = $this->helper->formatAngka($row[0]['PPN'], 3);
                    $keterangan = $row[0]['KETERANGAN'];
                    $add = false;
                } else {
                    $tgl_beli =  date('d-m-Y');
                    $ido =  $nobatch = $batchfaktur = $nofaktur = $tgl_expired =  $iddepo = $idsupp = $stok = $keterangan =  '';
                    $stok = $hna = $hna_besar = $diskon = 0;
                    $margin = 25;
                    $margin_bpjs = 20;
                    $ppn = ppn();
                }
            } else {
                $judul = '<i class="fa fa-plus"></i> Add Data';
                $tgl_beli =  date('d-m-Y');
                $ido =  $nobatch = $batchfaktur = $nofaktur = $tgl_expired =  $iddepo = $idsupp = $stok = $keterangan =  '';
                $hna = $hna_besar = $diskon = 0;
                $margin = 25;
                $margin_bpjs = 20;
                $ppn = ppn();
            }

            // Fetch additional master obat details for display
            $db = \Config\Database::connect('dbfarmasi');

            // Satuan Besar
            $satuanBesarNama = '-';
            if (!empty($ro[0]['SATUAN_BESAR'])) {
                $sbRow = $db->table('f_satuan_obat')->where('ID', $ro[0]['SATUAN_BESAR'])->get()->getRowArray();
                $satuanBesarNama = $sbRow['SATUAN'] ?? '-';
            }

            // Satuan Kecil
            $satuanKecilNama = '-';
            if (!empty($ro[0]['SATUAN'])) {
                $skRow = $db->table('f_satuan_obat')->where('ID', $ro[0]['SATUAN'])->get()->getRowArray();
                $satuanKecilNama = $skRow['SATUAN'] ?? '-';
            }

            // Bentuk Obat
            $bentukNama = !empty($ro[0]['IDBENTUK']) ? (bentuk_obat()[$ro[0]['IDBENTUK']] ?? '-') : '-';

            // Kelompok Terapi
            $terapiNama = '-';
            if (!empty($ro[0]['IDKELOMPOK_TERAPI'])) {
                $trpRow = $db->table('f_kelompok_terapi_obat')->where('ID', $ro[0]['IDKELOMPOK_TERAPI'])->get()->getRowArray();
                $terapiNama = $trpRow['NAMA'] ?? '-';
            }

            // Asal Barang
            $asalNama = !empty($ro[0]['IDASAL_BARANG']) ? (asal_barang()[$ro[0]['IDASAL_BARANG']] ?? '-') : '-';

            // Suppliers
            $supplierList = '-';
            if (!empty($ro[0]['IDSUPPLIER'])) {
                $sIds = explode('#', $ro[0]['IDSUPPLIER']);
                $qSupp = $db->table('f_supplier')->whereIn('ID', $sIds)->get()->getResultArray();
                $supps = [];
                foreach ($qSupp as $s) {
                    $supps[] = $s['NAMA'];
                }
                if (!empty($supps)) {
                    $supplierList = implode(', ', $supps);
                }
            }

            // Badges
            $formList = [];
            if (!empty($ro[0]['FORMULARIUM'])) {
                $fArray = explode('#', $ro[0]['FORMULARIUM']);
                foreach (formularium_obat() as $k => $v) {
                    if (in_array($k, $fArray)) $formList[] = '<span class="badge badge-info mr-1">' . $v . '</span>';
                }
            }
            $formBadges = !empty($formList) ? implode(' ', $formList) : '<span class="badge badge-secondary">Non-Formularium</span>';

            $statusList = [];
            if (!empty($ro[0]['STATUS_OBAT'])) {
                $sArray = explode('#', $ro[0]['STATUS_OBAT']);
                foreach (status_obat() as $k => $v) {
                    if (in_array($k, $sArray)) $statusList[] = '<span class="badge badge-primary mr-1">' . $v . '</span>';
                }
            }
            $statusBadges = !empty($statusList) ? implode(' ', $statusList) : '-';

            $peruntukanList = [];
            if (!empty($ro[0]['PERUNTUKAN'])) {
                $pArray = explode('#', $ro[0]['PERUNTUKAN']);
                foreach ($this->simrs->peruntukan_obat() as $k => $v) {
                    if (in_array($k, $pArray)) $peruntukanList[] = '<span class="badge badge-success mr-1">' . $v . '</span>';
                }
            }
            $peruntukanBadges = !empty($peruntukanList) ? implode(' ', $peruntukanList) : '-';

            $isRepacking = $ro[0]['IS_REPACKING'] ?? 0;
            $repackingBadge = $isRepacking == 1
                ? '<span class="badge badge-warning text-dark font-weight-bold"><i class="fa fa-sync-alt"></i> Barang Hasil Repacking</span>'
                : '<span class="badge badge-secondary">Bukan Repacking</span>';
            ?>

            <!-- Panel Informasi Master Obat -->
            <div class="card card-outline card-cyan mb-4">
                <div class="card-header bg-light p-2 pl-3 pr-3">
                    <h5 class="card-title font-weight-bold text-cyan m-0"><i class="fa fa-info-circle"></i> Informasi Detail Master Obat: <?= $barang_prod ?></h5>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool btn-xs" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="row m-0 border-bottom">
                        <div class="col-md-6 p-0 border-right">
                            <table class="table table-sm table-striped m-0">
                                <tr>
                                    <th width="35%" class="pl-3">Nama Obat (Generik)</th>
                                    <td>: <?= $nama_obat ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Nama Barang (Produsen)</th>
                                    <td>: <strong class="text-primary"><?= $barang_prod ?></strong></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Kode Obat / Barcode</th>
                                    <td>: <?= $kode_obat ?> <?= !empty($ro[0]['BARCODE']) ? ' / ' . $ro[0]['BARCODE'] : '' ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Kode BPJS</th>
                                    <td>: <?= !empty($ro[0]['KODEBPJS_OBAT']) ? $ro[0]['KODEBPJS_OBAT'] : '-' ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Kategori / Jenis</th>
                                    <td>: <?= $ro[0]['NAMA_KATEGORI'] ?? '-' ?> / <?= !empty($ro[0]['IDJENIS']) ? (jenis_obat()[$ro[0]['IDJENIS']] ?? '-') : '-' ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Golongan / Bentuk</th>
                                    <td>: <?= $ro[0]['NAMA_GOLONGAN'] ?? '-' ?> / <?= $bentukNama ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Kelompok Terapi</th>
                                    <td>: <?= $terapiNama ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Komposisi Zat Aktif</th>
                                    <td>: <?= !empty($ro[0]['KOMPOSISI']) ? $ro[0]['KOMPOSISI'] : '-' ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6 p-0">
                            <table class="table table-sm table-striped m-0">
                                <tr>
                                    <th width="35%" class="pl-3">Kemasan (Satuan)</th>
                                    <td>: <?= $satuanBesarNama ?> berisi <?= $ro[0]['ISI_SATUAN'] ?? 1 ?> <?= $satuanKecilNama ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Volume / Satuan Volume</th>
                                    <td>: <?= !empty($ro[0]['VOLUME']) ? $ro[0]['VOLUME'] : '0' ?> <?= !empty($ro[0]['SATUAN_VOLUME']) ? (satuan_volume()[$ro[0]['SATUAN_VOLUME']] ?? '-') : '' ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Produsen / Asal Barang</th>
                                    <td>: <?= $produsen ?> / <?= $asalNama ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Supplier Utama</th>
                                    <td>: <?= $supplierList ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Min / Max Stok</th>
                                    <td>: Min: <span class="badge badge-secondary"><?= $minstok ?: 0 ?></span> / Max: <span class="badge badge-secondary"><?= $maxstok ?: 0 ?></span></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Stok Semua Depo</th>
                                    <td>: <strong class="text-success"><?= $this->helper->formatStok($stokall) ?></strong> <?= $satuanKecilNama ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">HET / Harga Jual Master</th>
                                    <td>: HET: Rp <?= $this->helper->formatRupiah($ro[0]['HET']) ?></td>
                                </tr>
                                <tr>
                                    <th class="pl-3">Atribut / Status</th>
                                    <td>: <?= $repackingBadge ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="p-3 bg-light">
                        <div class="row">
                            <div class="col-md-4"><strong>Formularium:</strong><br><?= $formBadges ?></div>
                            <div class="col-md-4"><strong>Status Obat:</strong><br><?= $statusBadges ?></div>
                            <div class="col-md-4"><strong>Peruntukan:</strong><br><?= $peruntukanBadges ?></div>
                        </div>
                        <?php if (!empty($ro[0]['KETERANGAN'])): ?>
                            <div class="mt-2 pt-2 border-top">
                                <strong>Catatan / Keterangan:</strong><br>
                                <span class="text-muted"><?= $ro[0]['KETERANGAN'] ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="card card-secondary mb-4">
                <div class="card-header p-2 pl-3">
                    <h6 class="m-0 font-weight-bold text-white"><?= $judul ?></h6>
                </div>
                <div class="card-body">
                    <form role="form" name="myform1" id="myform1" method="post">
                        <!-- Hidden Inputs -->
                        <?= hidden_('txtkodeobat', $kode_obat) ?>
                        <?= hidden_('txtbarang', $barang_prod) ?>
                        <?= hidden_('txtIDOBAT', $id) ?>
                        <?= hidden_('txtID', $ido) ?>
                        <?= hidden_('txtstokbefore', $stok) ?>
                        <?= hidden_('txtstokall', $stokall) ?>
                        <?= hidden_('txtvolume', $volume) ?>

                        <div class="row pb-2">
                            <div class="col-md-6 col-sm-6">
                                <label for="batchfaktur" class="font-weight-normal mb-1">Nomor Batch</label>
                                <?= text_('batchfaktur', $batchfaktur, '255', '', '[Nomor Batch]') ?>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <label for="nofaktur" class="font-weight-normal mb-1">Nomor Faktur</label>
                                <?= text_simple_size_readonly('nofaktur', $nofaktur, '255', 'form-control form-control-sm', '', '[Nomor Faktur]') ?>
                            </div>
                        </div>

                        <div class="row pb-2">
                            <div class="col-md-3 col-sm-6">
                                <label for="tglbeli" class="font-weight-normal mb-1">Tanggal Penerimaan</label>
                                <?= text_date('tglbeli', $tgl_beli, '10', 'required', '[Tgl Penerimaan]') ?>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label for="tglexpired" class="font-weight-normal mb-1">Tanggal Expired</label>
                                <?= text_date('tglexpired', $tgl_expired, '10', 'required', '[Tgl Expired]') ?>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label for="seldepo" class="font-weight-normal mb-1">Depo Penyimpanan</label>
                                <?= $this->simrs->get_depo($iddepo, '', 'seldepo') ?>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label for="txtstok" class="font-weight-normal mb-1">Jumlah Stok (Satuan Kecil: <?= $satuanKecilNama ?>)</label>
                                <input type="text" class="form-control form-control-sm required hitung-harga" name="txtstok" placeholder="[Satuan Kecil]" data-toggle="tooltip" data-placement="top" title="[Satuan Kecil]" id="txtstok" maxlength="255" value="<?= $stok == '' ? '' : $this->helper->formatAngka($stok, 3) ?>" <?= ($add == false) ? 'readonly' : '' ?>>
                            </div>
                        </div>

                        <div class="row pb-2">
                            <div class="col-md-6 col-sm-12">
                                <label for="selsupplier" class="font-weight-normal mb-1">Supplier</label>
                                <?= $this->simrs->get_supplier($idsupp, $idsupplier, 0, '') ?>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <label for="txtketerangan" class="font-weight-normal mb-1">Catatan / Keterangan</label>
                                <?= textarea_('txtketerangan', $keterangan, '255', '', '[Catatan / Keterangan]') ?>
                            </div>
                        </div>

                        <div class="row pb-3">
                            <div class="col-12">
                                <label class="font-weight-normal mb-1">Rincian Harga & Nilai Ekonomi</label>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm m-0">
                                        <thead class="bg-light">
                                            <tr class="text-center">
                                                <th>HNA Kecil</th>
                                                <th>HNA Besar</th>
                                                <th>Diskon (%)</th>
                                                <th>Margin Umum (%)</th>
                                                <th>Margin BPJS (%)</th>
                                                <th>PPN (%)</th>
                                                <th>HPP (Rp)</th>
                                                <th>Harga Umum (Rp)</th>
                                                <th>Harga BPJS (Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <?= text_('txthna', $this->request->getGet('mod') == 'edit' ? $hna : $hnaobat, '255', 'required hitung-harga text-center', '[HNA]') ?>
                                                </td>
                                                <td>
                                                    <?= text_('txthnabesar', $this->request->getGet('mod') == 'edit' ? $hna_besar : $hnabesarobat, '255', 'required hitung-harga text-center', '[HNA Besar]') ?>
                                                </td>
                                                <td>
                                                    <?= text_('txtdiskon', $this->request->getGet('mod') == 'edit' ? $diskon : $diskonobat, '255', 'required hitung-harga text-center', '[Diskon (%)]') ?>
                                                </td>
                                                <td>
                                                    <?= text_('txtmargin', $this->request->getGet('mod') == 'edit' ? $margin : $marginobat, '255', 'required hitung-harga text-center', '[Margin (%)]') ?>
                                                </td>
                                                <td>
                                                    <?= text_('txtmarginbpjs', $this->request->getGet('mod') == 'edit' ? $margin_bpjs : $marginbpjsobat, '255', 'required hitung-harga text-center', '[Margin BPJS (%)]') ?>
                                                </td>
                                                <td class="text-center font-weight-bold pt-2"><?= $this->helper->text_readonly('txtppn', $ppn, '10', 'required text-center', '[PPN (%)]') ?></td>
                                                <td class="text-center font-weight-bold pt-2"><?= $this->helper->text_readonly('txthpp', 0, '255', 'required text-center', '[HPP]') ?></td>
                                                <td class="text-center font-weight-bold pt-2"><?= $this->helper->text_readonly('txthargajual', 0, '255', 'required text-center', '[Harga Jual]') ?></td>
                                                <td class="text-center font-weight-bold pt-2"><?= $this->helper->text_readonly('txthargajualbpjs', 0, '255', 'required text-center', '[Harga BPJS]') ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row pb-2">
                            <div class="col-lg-3 col-md-4">
                                <?= btn_submit_small() ?>
                                <?= btn_custom_small('btnreload', 'Reload Data', 'btn-success', '<i class="fas fa-sync-alt"></i>') ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row match-height pb-3">
                <div class="col-md-6">
                    <table id="depostok" class="table table-bordered table-striped table-hover table-sm" width="100%">
                        <thead class="bg-gradient-cyan">
                            <tr>
                                <th>Depo</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $depostock = $this->mfarmasi->stok_depo_detail($id)->getResultArray();
                            foreach ($depostock as $ds) : ?>
                                <tr>
                                    <td><?= $ds['depo'] ?></td>
                                    <td><?= $this->helper->formatStok($ds['STOK']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <table id="listdata" class="table table-bordered table-striped table-hover table-sm" width="100%">
                <thead class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>Kode Barang</th>
                        <th>No Batch</th>
                        <th>No Faktur</th>
                        <th>Tgl Penerimaan</th>
                        <th>Tgl Expired</th>
                        <th>HNA Kecil</th>
                        <th>HNA Besar</th>
                        <th>Diskon</th>
                        <th>Margin Umum</th>
                        <th>Margin BPJS</th>
                        <th>HPP</th>
                        <th>Harga Umum</th>
                        <th>Harga BPJS</th>
                        <th>Depo</th>
                        <th>Jumlah Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $qd = $this->mfarmasi->detail_x_obat($id, '');
                    $jumlah_stok = 0;
                    if (count($qd->getResult()) > 0) {
                        $i = 1;
                        foreach ($qd->getResultArray() as $rd) :
                            // $nobatch = $rd['KODE_BATCH'] . '' . (str_pad($rd['NO_BATCH'], 7, "0", STR_PAD_LEFT));
                    ?>
                            <tr>
                                <td width="8%"><?= $i ?></td>
                                <td><?= $kode_obat ?>
                                    <?php
                                    $button = '<a href="?mod=edit&ido=' . enc_dec(1, $rd['ID']) . '" id="btnedit" class="btn btn-info btn-xs"><i class="fa fa-edit"></i></a>';
                                    // <a href="#" id="btndel" kode="' . enc_dec(1, $rd['ID']) . '" data-idobat="' . $rd['IDOBAT'] . '" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></a>';
                                    echo $button;
                                    $jumlah_stok = $jumlah_stok + $rd['STOK'];
                                    ?>
                                </td>
                                <td><?= $rd['BATCH_FAKTUR'] ?></td>
                                <td><?= $rd['NO_FAKTUR'] ?></td>
                                <td><?= dateformatindo($rd['TGL_BELI'], 71) ?></td>
                                <td><?= dateformatindo($rd['TGL_EXPIRED'], 71) ?></td>
                                <td><?= $this->helper->formatRupiah($rd['HNA']) ?></td>
                                <td><?= $this->helper->formatRupiah($rd['HNA_BESAR']) ?></td>
                                <td><?= $this->helper->formatAngka($rd['DISKON'], 3) ?>%</td>
                                <td><?= $this->helper->formatAngka($rd['MARGIN'], 3) ?>%</td>
                                <td><?= $this->helper->formatAngka($rd['MARGIN_BPJS'], 3) ?>%</td>
                                <td><?= $this->helper->formatRupiah($rd['HPP']) ?></td>
                                <td><?= $this->helper->formatRupiah($rd['HARGA_JUAL']) ?></td>
                                <td><?= $this->helper->formatRupiah($rd['HARGA_JUAL_BPJS']) ?></td>
                                <td><?= $rd['depo'] ?></td>
                                <td><?= $this->helper->formatStok($rd['STOK']) ?></td>
                            </tr>
                    <?php
                            $i++;
                        endforeach;
                    }
                    ?>
                </tbody>
                <tfoot class="bg-gradient-cyan">
                    <tr>
                        <th width="8%">No</th>
                        <th>Kode Barang</th>
                        <th>No Batch</th>
                        <th>No Faktur</th>
                        <th>Tgl Pembelian</th>
                        <th>Tgl Expired</th>
                        <th>HNA</th>
                        <th>HNA Besar</th>
                        <th>Diskon</th>
                        <th>Margin</th>
                        <th>Margin BPJS</th>
                        <th>HPP</th>
                        <th>Harga Jual</th>
                        <th>Harga BPJS</th>
                        <th>Depo</th>
                        <th>Jumlah Stok : <?= $jumlah_stok ?></th>
                    </tr>
                </tfoot>
            </table>

        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script>
    $(document).ready(function() {
        var otable = $("#listdata").DataTable({
            dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
            "responsive": true,
            "autoWidth": false,
            orderCellsTop: "true",
            fixedHeader: "true",
            select: "true",
            buttons: [{
                    extend: 'collection',
                    text: 'Export',
                    className: 'btn-primary btn-xs',
                    buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
                },
                {
                    text: 'Select all',
                    className: 'btn btn-xs',
                    action: function() {
                        otable.rows().select();
                    }
                },
                {
                    text: 'Select none',
                    className: 'btn btn-xs btn-default',
                    action: function() {
                        otable.rows().deselect();
                    }
                },
                {
                    extend: 'colvis',
                    text: 'ColVis',
                    className: 'btn btn-xs btn-primary'
                }
            ],

            "order": [
                [6, "desc"]
            ],
            "lengthMenu": [
                [15, 30, 50, -1],
                [15, 30, 50, "All"]
            ],
            "columnDefs": [{
                "targets": [0],
                "searchable": false,
                "orderable": false,
                "visible": true
            }],
        });
        otable.buttons().container()
            .appendTo('#listdata_wrapper .col-sm-6:eq(0)');
        $('#btn-filter,#btnreload').on('click', function() {
            window.location.replace(window.location.pathname);
        });
        var searchWait = 0;
        var searchWaitInterval;
        $('.dataTables_filter input')
            .unbind()
            .bind('input', function(e) {
                var item = $(this);
                searchWait = 0;
                if (!searchWaitInterval) searchWaitInterval = setInterval(function() {
                    if (searchWait >= 3) {
                        clearInterval(searchWaitInterval);
                        searchWaitInterval = '';
                        searchTerm = $(item).val();
                        otable.search(searchTerm).draw();
                        searchWait = 0;
                    }
                    searchWait++;
                }, 200);

            });
        $('#listdata tbody').on('click', '#btndel', function() {
            if (confirm('Do You Want to Delete This Data?')) {
                var data = otable.rows($(this).closest('tr')[0]);
                var kode = $(this).attr('kode');
                var idobat = $(this).attr('data-idobat');
                $.post('<?= base_url() ?>farmasilogistik/detail_obat_del', {
                    kode: kode,
                    idobat: idobat
                }, function(data) {
                    window.location.replace(window.location.pathname);
                });
            }
        });

        $('#myform1').validate({
            onkeyup: false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
                $.ajax({
                    url: '<?= base_url() ?>farmasilogistik/detail_obat_save',
                    type: 'POST',
                    data: $('form').serialize(),
                    dataType: 'json',
                    success: function(response) {
                        toastr.success(response.message);
                        $this.button('reset');
                        if ($('#txtID').val() == '') {
                            $('input[type="text"],textarea').val('');
                        }
                        window.location.replace(window.location.pathname);
                    },
                    error: function(xhr, status, error) {
                        let msg = xhr.responseJSON?.error || "Gagal Simpan Detail Obat";
                        toastr.error(msg);
                    },

                })
                return false;
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);

            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');

            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');

            }
        });
        <?= $add_js ?>

        $("#tglbeli").datepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "-10:+10",
            dateFormat: "dd-mm-yy"
        });

        $("#tglexpired").datepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "-10:+10",
            dateFormat: "dd-mm-yy",
            minDate: 0
        });

        $('#btnclose').on('click', function() {
            window.opener.location.reload(true);
            window.close();
        })
        $("#selsupplier").on('change', function() {
            let selected = $(this).find("option:selected");
            let ppn = selected.data("ppn");
            if (ppn == 1) {
                $('#txtppn').val(0);
            } else {
                $('#txtppn').val(11);
            }
            updateTotalHarga();
        });
        $(document).on("keyup", ".hitung-harga", function() {
            let val = $(this).val();
            let id = $(this).attr('id');
            let volume = $('#txtvolume').val();
            val = val.replace(/,(?=.*,)/g, '');
            $(this).val(val);
            if (val.endsWith(',')) return;
            if (/,\d*0$/.test(val)) return;
            let raw = clearFormatAngka(val);
            if (id == 'txtstok') {
                $(this).val(formatAngka(raw, 3));
            } else {
                $(this).val(formatAngka(raw));
                updateTotalHarga();
            }
        });
        updateTotalHarga();
    }); /* e: doc ready */
    function updateTotalHarga() {
        let hna = clearFormatAngka(document.getElementById('txthna').value || 0);
        let diskon = clearFormatAngka(document.getElementById('txtdiskon').value || 0);
        let ppn = clearFormatAngka(document.getElementById('txtppn').value || 0);
        let margin = clearFormatAngka(document.getElementById('txtmargin').value || 0);
        let marginBpjs = clearFormatAngka(document.getElementById('txtmarginbpjs').value || 0);

        const pricing = calculateFarmasiPricing({
            hna,
            diskon,
            margin,
            marginBpjs,
            ppn
        });
        document.getElementById('txthargajual').value = formatAngka(pricing.harga_jual);
        document.getElementById('txthargajualbpjs').value = formatAngka(pricing.harga_jual_bpjs);
        document.getElementById('txthpp').value = formatAngka(pricing.hpp);
    }
</script>
<?= $this->endSection() ?>
