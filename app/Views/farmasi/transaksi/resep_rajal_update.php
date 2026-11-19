<?php
use App\Helpers\BpjsHelper;
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->helper = new BpjsHelper();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<link href="<?= CSS_URL ?>autocomplate-farmasi.css" rel="stylesheet" type="text/css">
<?php include(APPPATH . 'Views/farmasi/transaksi/inc.pasien_bar_rajal.php'); ?>
<section class="content">
    <form role="form" name="formAllObat" id="formAllObat" method="post">
        <div id="overlay">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <div class="spinner"></div>
            </div>
        </div>
        <input type="hidden" name="idx" value="<?= $idx; ?>" id="idx">
        <input type="hidden" name="idp" value="<?= $idp; ?>" id="idp">
        <input type="hidden" name="khash" value="<?= $khash; ?>" id="khash">
        <input type="hidden" name="txtDepo" value="<?= $depo['id']; ?>" id="txtDepo">
        <input type="hidden" name="statusID" id="statusId">
        <input type="hidden" name="jkn" value="<?= $pasien[0]['JKN'] ?>" id="jkn">
        <input type="hidden" name="jenisRawat" value="<?= $jenisRawat; ?>" id="jenisRawat">
        <?php
        $selectedResepSource = $selectedResepSource ?? ($hasResepFarmasi ? 'farmasi' : 'utama');
        $sourceQuery = [
            'idx' => $idx,
            'idp' => $idp,
            'khash' => $khash,
        ];
        $sourceFarmasiUrl = current_url() . '?' . http_build_query(array_merge($sourceQuery, ['source' => 'farmasi']));
        $sourceUtamaUrl = current_url() . '?' . http_build_query(array_merge($sourceQuery, ['source' => 'utama']));
        ?>
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Tulis Resep Obat</h3>
                <div class="card-tools">
                    <button class="btn btn-primary" type="button" id="submitForm">Simpan</button>
                    <button class="btn btn-warning" type="button" id="finishForm">Finish</button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                        <i class="fas fa-expand"></i>
                    </button>
                    <button type="button" class="btn btn-tool btn-xs" data-card-widget="collapse" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body" id="cardObat">
                <div class="form-group mb-3">
                    <label class="d-block">Sumber Resep</label>
                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                        <label class="btn btn-outline-info <?= $selectedResepSource === 'farmasi' ? 'active' : '' ?> <?= !$hasResepFarmasi ? 'disabled' : '' ?>">
                            <input type="radio" name="resep_source" value="farmasi" autocomplete="off"
                                data-url="<?= $sourceFarmasiUrl ?>" <?= $selectedResepSource === 'farmasi' ? 'checked' : '' ?> <?= !$hasResepFarmasi ? 'disabled' : '' ?>>
                            Farmasi <?= $hasResepFarmasi ? '' : '(Belum ada)' ?>
                        </label>
                        <label class="btn btn-outline-secondary <?= $selectedResepSource === 'utama' ? 'active' : '' ?> <?= !$hasResepUtama ? 'disabled' : '' ?>">
                            <input type="radio" name="resep_source" value="utama" autocomplete="off"
                                data-url="<?= $sourceUtamaUrl ?>" <?= $selectedResepSource === 'utama' ? 'checked' : '' ?> <?= !$hasResepUtama ? 'disabled' : '' ?>>
                            Dokter/Unit <?= $hasResepUtama ? '' : '(Belum ada)' ?>
                        </label>
                    </div>
                </div>
                <!-- Obat  -->
                <table class="table table-bordered">
                    <tr>
                        <td width="20%">Depo</td>
                        <td><?= $depo['nama'] ?></td>
                    </tr>
                    <tr>
                        <td width="20%">Tanggal Resep</td>
                        <td><?=text_datetime('txttgl', ($tglResep ?? date('d-m-Y H:i')), '20', 'required waktu-format', '[Tanggal Resep]')?></td>
                    </tr>
                    <?= hidden_('iter', $iter); ?>
                    <?php if($iter != '0') {
                        $plusDay = 0;
                        for($i=1; $i <= $iter; $i++) { 
                            $plusDay += 30;
                            $tglIter = date("d-m-Y H:i", strtotime(datenow() . " +".$plusDay." days")); ?>
                            <tr>
                                <td width="20%">Tanggal Iterasi <?= $i ?></td>
                                <td>
                                    <div class="input-group ">
                                        <input type="text" name="txttgl_iter[]" id="txttgl_iter<?= $i ?>"  class="form-control form-control-sm required waktu-format" value="<?= $tglIter ?>" placeholder="dd-mm-yyyy HH:ii" data-toggle="tooltip" data-placement="top" title="[Tanggal Iterasi]"/>
                                        <label class="input-group-append btn btn-sm btn-light" for="txttgl_iter<?= $i ?>" style="margin-bottom:0px;">
                                            <span class="fa fa-calendar" style="padding-top:2px;"></span>
                                        </label>
                                    </div>
                                </td>
                            </tr>
                    <?php }} ?>
                    <tr style="font-weight:bold; font-size: 20px">
                        <td width="20%">Total</td>
                        <?= hidden_('totalAll', 0) ?>
                        <td id="totalView"></td>
                    </tr>
                </table>
                <?php $dtObat = $selectedResepSource === 'farmasi' ? $dataObatFarmasi : $dataObat;
                $dtDetailObat = $selectedResepSource === 'farmasi' ? $detailObatFarmasi : $detailObat; ?>
                <table class="table table-bordered">
                    <td colspan="11">
                        Pemberian Obat / Infus <button class="btn btn-primary btn-sm" type="button"
                            id="addRow">Add</button>
                    </td>
                    <tr>
                        <td width="3%"></td>
                        <td width="29%">Nama Obat / Cairan</td>
                        <td width="5%">Jumlah</td>
                        <td width="5%">Jumlah Hutang</td>
                        <td width="10%">Signa 1</td>
                        <td width="10%">Signa 2</td>
                        <td width="10%">Keterangan</td>
                        <td width="8%">Rute</td>
                        <td width="10%">E-tiket</td>
                        <td width="10%">Sub Total</td>
                        <td width="5%">Aksi</td>
                    </tr>
                    <tbody id="medicineTable">
                        <?php if (!empty($dtObat)) {
                            $rowCount = 1;
                            foreach ($dtObat as $obat) {
                                $rowCountIndex = $rowCount - 1;
                                $signaId = $obat['IDSIGNA'] ?? '';
                                $hargaObat = $pasien[0]['JKN'] == 0 ? ($dtDetailObat[$rowCountIndex]['HARGA_JUAL'] ?? 0) : ($dtDetailObat[$rowCountIndex]['HARGA_JUAL_BPJS'] ?? 0);
                                $stockSafe = (floatval($obat['JUMLAH']) - floatval($obat['JUMLAH_HUTANG'] ?? 0)) > ($dtDetailObat[$rowCountIndex]['STOK'] ?? 0) ? false : true; ?>
                                <tr class="items-obat">
                                    <td class="row-number">
                                        <?= $rowCount; ?>.
                                        <input type="hidden" name="id_terapis_obat[]" value="<?= $selectedResepSource === 'farmasi' ? ($dataObatFarmasi[$rowCountIndex]['ID'] ?? '') : '' ?>">
                                    </td>
                                    <td>
                                        <input type="text" id="obat_label<?= $rowCount ?>" class="obat form-control form-control-sm required" placeholder="Nama Obat"
                                            name="nama_obat[]" data-id="<?= $rowCount ?>" value="<?= $dtDetailObat[$rowCountIndex]['BARANG_PROD'] ?? $obat['NAMA_OBAT'] ?>">
                                        <input type="hidden" id="obat_value<?= $rowCount ?>" name="obat_id[]" value="<?= $obat['KODE_OBAT'] ?>">
                                        <input type="hidden" id="obat_nama<?= $rowCount ?>" name="obat_nama[]" value="<?= $dtDetailObat[$rowCountIndex]['BARANG_PROD'] ?? $obat['NAMA_OBAT'] ?>">
                                        <input type="hidden" id="obat_stock<?= $rowCount ?>" name="obat_stock[]" value="<?= $dtDetailObat[$rowCountIndex]['STOK'] ?? 0 ?>">
                                        <input type="hidden" id="obat_harga<?= $rowCount ?>" name="obat_harga[]" value="<?= $hargaObat ?>">
                                        Stock : <span id="stock_obat<?= $rowCount ?>"><?= $this->helper->formatAngka($dtDetailObat[$rowCountIndex]['STOK'] ?? 0, 3) ?></span><br>
                                        Harga : <span id="harga_obat<?= $rowCount ?>"><?= $this->helper->formatAngka($hargaObat) ?></span><br>
                                        Komposisi : <span id="komposisi_obat<?= $rowCount ?>"><?= $dtDetailObat[$rowCountIndex]['KOMPOSISI'] ?? '' ?></span>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm required angkaobat" id="jml<?= $rowCount ?>" name="jml[]" 
                                            value="<?= $this->helper->formatAngka($obat['JUMLAH'], 3) ?>" data-id="<?= $rowCount ?>" <?= (!$stockSafe) ? 'style="background-color: red;"' : '' ?>>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm angkaobat" id="hutang<?= $rowCount ?>" name="hutang[]"
                                            value="<?= $this->helper->formatAngka($obat['JUMLAH_HUTANG'] ?? 0, 3) ?>" data-id="<?= $rowCount ?>">
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm required" name="signa[]" value="<?= $obat['SIGNA'] ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="waktu[]" value="<?= $obat['WAKTU'] ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="keterangan[]" value="<?= $obat['KETERANGAN'] ?>"></td>
                                    <td>
                                        <select class='form-control form-control-sm' name='rute[]'>
                                            <option value=''>Pilih Rute</option>
                                            <?php foreach ($rutes as $key => $value) : ?>
                                                <option value="<?= $value ?>" <?= ($obat['RUTE'] == $value) ? 'selected' : '' ?>>
                                                    <?= $value ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <select class='select2 form-control form-control-sm' name='signa_id[]'>
                                            <option value=''>Pilih Signa</option>
                                            <?php foreach ($signa as $value) : ?>
                                                <option value="<?= $value['ID'] ?>" <?= ($signaId == $value['ID']) ? 'selected' : '' ?>>
                                                    <?= $value['NAMA'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm" id="sub_total_obat<?= $rowCount?>" name="sub_total_obat[]" 
                                            value="<?= $this->helper->formatAngka((float)$hargaObat * (float)$obat['JUMLAH']) ?>" readonly>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-danger btn-sm remove-obat-row" type="button"><i class="fa fa-times"></i></button>
                                    </td>
                                </tr>
                                <?php $rowCount++;
                            }
                        } ?>
                    </tbody>
                </table>

                <!-- Obat Racikan -->
                <?php $dtRacik = $selectedResepSource === 'farmasi' ? $dataObatRacikFarmasi : $dataObatRacik;
                $dtDetailRacik = $selectedResepSource === 'farmasi' ? $detailRacikFarmasi : $detailRacik;
                $statusFarmasi = $selectedResepSource === 'farmasi' && !empty($dataObatRacikFarmasi); ?>
                <table class="table table-bordered">
                    <td colspan="10">
                        Pemberian Obat Racikan
                        <button class="btn btn-primary btn-sm" id="addRowRacik" type="button">Add</button>
                    </td>
                    <tr>
                        <td width="3%"></td>
                        <td width="40%">Nama Obat / Cairan</td>
                        <td width="7%">Bentuk Racikan</td>
                        <td width="5%">Jumlah</td>
                        <td width="5%">Hutang</td>
                        <td width="10%">Signa 1</td>
                        <td width="10%">Signa 2</td>
                        <td width="10%">E-tiket</td>
                        <td width="10%">Sub Total</td>
                        <td width="5%">Aksi</td>
                    </tr>
                    <tbody id="medicineRacikTable">
                        <?php if (!empty($dtRacik)) {
                            $rowCountRacik = 1;
                            foreach ($dtRacik as $racik) {
                                $rowCountRacikIndex = $rowCountRacik-1;
                                $signaRacikId = $racik['IDSIGNA'] ?? '';
                                $namaObatArray = explode('#', $racik['NAMA_OBAT']);
                                $kodeObatArray = explode('#', $racik['KODE_OBAT']);
                                $dosisObatArray = explode('#', $racik['JUMLAH_DOSIS']);
                                $dosisArray = explode('#', $dataObatRacik[$rowCountRacikIndex]['JUMLAH_DOSIS'] ?? '');
                                $catatanObatArray = explode('#', $dataObatRacik[$rowCountRacikIndex]['CATATAN'] ?? '');
                                if($statusFarmasi) $bagianvolumeArray = explode('#', $dataObatRacikFarmasi[$rowCountRacikIndex]['BAGIANVOLUME_OBAT']); ?>
                                <tr class="items-racik">
                                    <td class="racik-row-number"><?= $rowCountRacik; ?>.<input type="hidden" name="id_terapis_obat_racik[]"
                                            value="<?= $selectedResepSource === 'farmasi' ? ($dataObatRacikFarmasi[$rowCountRacikIndex]['ID'] ?? '') : '' ?>">
                                    </td>
                                    <td>
                                        <table class="table table-template">
                                            <thead>
                                                <tr>
                                                    <th class="bg-info text-white" width="50%">Item Obat</th>
                                                    <th class="bg-info text-white" width="10%">Referensi</th>
                                                    <th class="bg-info text-white" width="10%">Bagian</th>
                                                    <th class="bg-info text-white" width="10%">Vol/mg</th>
                                                    <th class="bg-info text-white" width="10%">Jumlah</th>
                                                    <th class="bg-info text-white text-center" width="10%">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="obatContainer">
                                                <?php
                                                $rowCountObatRacik = 1;
                                                $totalRows = count($namaObatArray);
                                                $subTotalRacik = 0;
                                                foreach ($namaObatArray as $index => $namaObat) {
                                                    $rowCountObatRacikIndex = $rowCountObatRacik-1;
                                                    $kodeObat = isset($kodeObatArray[$index]) ? $kodeObatArray[$index] : '';
                                                    $dosisObat = isset($dosisObatArray[$index]) ? $dosisObatArray[$index] : 1;
                                                    $dosis = isset($dosisArray[$index]) ? $dosisArray[$index] : '';
                                                    $catatanObat = isset($catatanObatArray[$index]) ? $catatanObatArray[$index] : '';
                                                    $bagian = false;
                                                    $volume = 0;
                                                    $decimal = 0;
                                                    if($statusFarmasi) {
                                                        $bagianvolume = isset($bagianvolumeArray[$index]) ? $bagianvolumeArray[$index] : '';
                                                        if($bagianvolume == 'bagian') {
                                                            $decimal = $dosisObat;
                                                            $bagian = true;
                                                            $splitDosis = str_split($dosisObat);
                                                            if(strpos($dosisObat, '/') !== false) {
                                                                list($numerator, $denominator) = explode('/', $dosisObat);
                                                                if (is_numeric($numerator) && is_numeric($denominator) && $denominator != 0) {
                                                                    $decimal = floatval($numerator) / floatval($denominator);
                                                                }
                                                            }
                                                        }
                                                    } else {
                                                        $splitDosis = str_split($dosisObat);
                                                        if(strpos($dosisObat, '/') !== false) {
                                                            list($numerator, $denominator) = explode('/', $dosisObat);
                                                            if (is_numeric($numerator) && is_numeric($denominator) && $denominator != 0) {
                                                                $decimal = floatval($numerator) / floatval($denominator);
                                                            }
                                                            $bagian = true;
                                                        } elseif(isset($splitDosis[0]) && is_numeric($splitDosis[0]) && !isset($splitDosis[1])) {
                                                            $decimal = floatval($dosisObat);
                                                            $bagian = true;
                                                        } elseif(preg_match('/^[0-9],[0-9]+$/', $dosisObat) || preg_match('/^[0-9].[0-9]+$/', $dosisObat)) {
                                                            $decimal = floatval(str_replace(',', '.', $dosisObat));
                                                            $bagian = true;
                                                        }
                                                    }
                                                    $decimal = is_numeric($decimal) ? (float) $decimal : 0;
                                                    $volumeObat = ($dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['VOLUME'] ?? 0) == 0 ? 1 : $dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['VOLUME'];
                                                    if($bagian) {
                                                        $volume = $decimal * floatval($racik['JUMLAH']) * floatval($volumeObat);
                                                    } else {
                                                        $vol = floatval(str_replace(',', '.', $dosisObat));
                                                        if (!is_nan($vol)) {
                                                            $volume = $vol * floatval($racik['JUMLAH']);
                                                        }
                                                    }   
                                                    $result = 0;
                                                    if ($volume > 0 && $volumeObat > 0) {
                                                        $result = ceil($volume / $volumeObat);
                                                    }
                                                    $hargaRacik = $pasien[0]['JKN'] == 0 ? ($dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['HARGA_JUAL'] ?? 0) : ($dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['HARGA_JUAL_BPJS'] ?? 0);
                                                    $total = $hargaRacik * $result;
                                                    $subTotalRacik += $total; ?>
                                                    <tr class="obat-row">
                                                        <td>
                                                            <input type="text" class="obatracik form-control form-control-sm required" placeholder="Nama Obat"
                                                                name="nama_obat_racik[<?= $rowCountRacik; ?>][]" value="<?= $dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['BARANG_PROD'] ?? $namaObat ?>"
                                                                id="obat_racik<?= $rowCountRacik . "-" . $rowCountObatRacik ?>" data-id="<?= $rowCountRacik . "-" . $rowCountObatRacik ?>" data-racikId="<?= $rowCountRacik ?>">
                                                            <input type="hidden" name="obat_racik_nama[<?= $rowCountRacik; ?>][]"
                                                                value="<?= $dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['BARANG_PROD'] ?? $namaObat ?>" id="obat_racik_nama<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            <input type="hidden" name="obat_racik_id[<?= $rowCountRacik; ?>][]"
                                                                value="<?= $kodeObat ?>" id="obat_racik_value<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            <input type="hidden" name="volume_racik[<?= $rowCountRacik; ?>][]"
                                                                value="<?= $volumeObat ?>" id="volume_racik<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            <input type="hidden" name="racik_stock[<?= $rowCountRacik; ?>][]"
                                                                value="<?= $dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['STOK'] ?? 0 ?>" id="racik_stock<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            <input type="hidden" name="racik_harga[<?= $rowCountRacik; ?>][]"
                                                                value="<?= $hargaRacik ?>" id="racik_harga<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            <input type="hidden" name="jumlah_id[<?= $rowCountRacik; ?>][]" value="<?= $result; ?>" id="jumlah_id<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                            Stock : <span id="stock_racik<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"><?= $this->helper->formatAngka($dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['STOK'] ?? 0, 3) ?></span><br>
                                                            Harga : <span id="harga_racik<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"><?= $this->helper->formatAngka($hargaRacik) ?></span><br>
                                                            Volume : <span id="volume_racik_detail<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"><?= $dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['VOLUME'] ?? 0 ?></span><br>
                                                            Komposisi : <span id="komposisi_racik<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"><?= $dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['KOMPOSISI'] ?? '' ?></span>
                                                        </td>
                                                        <td>
                                                            <?= $dosis .' '. $catatanObat ?>
                                                            <input type="hidden" name="dosis_obat[<?= $rowCountRacik; ?>][]" value="<?= $dosisObat ?>" id="dosis_obat<?= $rowCountRacik . "-" . $rowCountObatRacik ?>">
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control form-control-sm angkaracik" placeholder="Bagian" name="bagian_obat[<?= $rowCountRacik; ?>][]" id="bagian_obat<?= $rowCountRacik . "-" . $rowCountObatRacik ?>" 
                                                                value="<?= $bagian ? $decimal : '' ?>" data-id="<?= $rowCountRacik . "-" . $rowCountObatRacik ?>" />
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control form-control-sm angkaracik" placeholder="Volume" name="volume_obat[<?= $rowCountRacik; ?>][]" id="volume_obat<?= $rowCountRacik . "-" . $rowCountObatRacik ?>"
                                                                value="<?= !$bagian ? $this->helper->formatAngka($vol, 3) : '' ?>" data-id="<?= $rowCountRacik . "-" . $rowCountObatRacik ?>" />
                                                        </td>
                                                        <td id="jumlah<?= $rowCountRacik . "-" . $rowCountObatRacik ?>" 
                                                            <?= ($result > ($dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['STOK'] ?? 0) && empty($racik['JUMLAH_HUTANG'])) ? 'style="background-color: red;"' : 
                                                            ((($dtDetailRacik[$rowCountRacikIndex][$rowCountObatRacikIndex]['STOK'] ?? 0) == 0 && empty($racik['JUMLAH_HUTANG'])) ? 'style="background-color: red;"' : '') ?>>
                                                            <?= $this->helper->formatAngka($result, 3); ?>
                                                        </td>
                                                        <td class="text-center action-buttons">
                                                            <?php if ($index == $totalRows - 1) {
                                                            ?>
                                                                <button type="button" class="btn btn-primary btn-sm addRow"
                                                                    data-array="<?= $rowCountRacik; ?>"><b>+</b></button>
                                                                <button type="button" class="btn btn-danger btn-sm removeRow"
                                                                    data-array="<?= $rowCountRacik; ?>"><b>-</b></button>
                                                            <?php } ?>
                                                        </td>
                                                    </tr>
                                                <?php
                                                    $rowCountObatRacik++;
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm required" name="bentuk_racikan[]" value="<?= $racik['BENTUK_RACIKAN'] ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm required angkaracik" name="jml_racik[]" id="jml_racik<?= $rowCountRacik ?>" data-id="<?= $rowCountRacik ?>" value="<?= $this->helper->formatAngka($racik['JUMLAH'], 3) ?>"></td>
                                    <td>
                                        <?php $hutangracik = empty($racik['JUMLAH_HUTANG']) ? 0 : 1; ?>
                                        <select class="form-control form-control-sm" name="hutang_racik[]" id="hutang_racik<?= $rowCountRacik ?>" data-id="<?= $rowCountRacik ?>">
                                            <option value="0" <?= $hutangracik == 0 ? 'selected' : '' ?>>Tidak</option>
                                            <option value="1" <?= $hutangracik == 1 ? 'selected' : '' ?>>Ya</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm required" name="signa_racik[]" value="<?= $racik['SIGNA'] ?>"></td>
                                    <td><input type="text" class="form-control form-control-sm" name="waktu_racikan[]" value="<?= $racik['WAKTU'] ?>"></td>
                                    <td>
                                        <select class='select2 form-control form-control-sm' name='signa_racik_id[]'>
                                            <option value=''>Pilih Signa</option>
                                            <?php foreach ($signa as $value) : ?>
                                                <option value="<?= $value['ID'] ?>" <?= ($signaRacikId == $value['ID']) ? 'selected' : '' ?>>
                                                    <?= $value['NAMA'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td><input type="text" class="form-control form-control-sm" id="sub_total_racikan<?= $rowCountRacik ?>" name="sub_total_racikan[]" value="<?= $this->helper->formatAngka($subTotalRacik) ?>" readonly></td>
                                    <td class="text-center">
                                        <button class="btn btn-danger btn-sm remove-racik-row" type="button"><i class="fa fa-times"></i></button>
                                    </td>
                                </tr>
                                <?php $rowCountRacik++;
                            }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<?= $js_notif ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>sweetalert2/sweetalert2.all.min.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script src="<?= JS_URL ?>helper.farmasi.js"></script>
<script type="text/javascript">
let rowCount = 0;
let rowCountRacik = 0;
$(document).ready(function() {
    $(document).on('change', 'input[name="resep_source"]', function() {
        const url = $(this).data('url');
        if (url) window.location.href = url;
    });
    initObatAutocomplete('.obat', '<?= base_url('farmasilogistik/autocomplete_obat') ?>', $('#txtDepo').val(), 0, $('#jkn').val(), 'obat');
    initObatAutocomplete('.obatracik', '<?= base_url('farmasilogistik/autocomplete_obat') ?>', $('#txtDepo').val(), 0, $('#jkn').val(), 'racik');
    initConfirmAction({
        btnSelector: '#finishForm',
        validate: () => validateForm('#formAllObat'),
        confirmType: 'swal',
        confirmTitle: 'Apa anda yakin proses resep ini?',
        action: async () => {
            const simpan = await simpanResep();
            if (!simpan || simpan.status !== true) {
                throw new Error(simpan?.message || 'Simpan resep gagal');
            }
            const params = new URLSearchParams({
                idx:         $('#idx').val(),
                idp:         $('#idp').val(),
                jenis_rawat: $('#jenisRawat').val(),
                khash:       $('#khash').val(),
                jkn:         $('#jkn').val(),
                total_all:   $('#totalAll').val(),
            });
            const response = await postFetch(
                "<?= base_url('farmasilogistik/update_statusresepobat') ?>",
                params
            );
            if (!response || response.status !== true) {
                throw new Error(response?.message || 'Update resep gagal');
            }
            return response;
        },
        redirectAction: 'href',
        redirectUrl: '<?= base_url('farmasilogistik/resepobatrajal'); ?>'
    });
    initTimepicker();
    totalAll();
    
    rowCount = $('.items-obat').length ?? 0;
    refreshObatRows();
    $("#addRow").click(function() {
        rowCount++;
        let newRow = `
            <tr class="items-obat">
                <td class="row-number">${rowCount}. <input type="hidden" name="id_terapis_obat[]" value=""></td>
                <td>
                    <input type="text" id="obat_label${rowCount}" class="obat form-control form-control-sm required" name="nama_obat[]" placeholder="Nama Obat" data-id="${rowCount}">
                    <input type="hidden" id="obat_value${rowCount}" name="obat_id[]">
                    <input type="hidden" id="obat_nama${rowCount}" name="obat_nama[]">
                    <input type="hidden" id="obat_stock${rowCount}" name="obat_stock[]">
                    <input type="hidden" id="obat_harga${rowCount}" name="obat_harga[]">
                    Stock : <span id="stock_obat${rowCount}"></span><br>
                    Harga : <span id="harga_obat${rowCount}"></span><br>
                    Komposisi : <span id="komposisi_obat${rowCount}"></span>
                </td>
                <td><input type="text" style="background-color: red;" class="form-control form-control-sm required angkaobat" id="jml${rowCount}" data-id="${rowCount}" name="jml[]"></td>
                <td><input type="text" class="form-control form-control-sm required angkaobat" id="hutang${rowCount}" data-id="${rowCount}" name="hutang[]"></td>
                <td><input type="text" class="form-control form-control-sm required" name="signa[]"></td>
                <td><input type="text" class="form-control form-control-sm" name="waktu[]"></td>
                <td><input type="text" class="form-control form-control-sm" name="keterangan[]"></td>
                <td>
                    <select class="form-control form-control-sm" name="rute[]">
                        <option value="">Pilih Rute</option>
                        <?php foreach ($rutes as $key => $value) : ?>
                        <option value="<?= $value ?>">
                            <?= $value ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>
                    <select class="form-control form-control-sm" name="signa_id[]">
                        <option value="">Pilih Signa</option>
                        <?php foreach ($signa as $value) : ?>
                        <option value="<?= $value['ID'] ?>">
                            <?= $value['NAMA'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td><input type="text" class="form-control form-control-sm" id="sub_total_obat${rowCount}" name="sub_total_obat[]" readonly></td>
                <td class="text-center">
                    <button class="btn btn-danger btn-sm remove-obat-row" type="button"><i class="fa fa-times"></i></button>
                </td>
            </tr>`;
        $("#medicineTable").append(newRow);
        refreshObatRows();
    });
    rowCountRacik = $('.items-racik').length ?? 0;
    refreshRacikRows();
    updateButtons();
    $("#addRowRacik").click(function() {
        rowCountRacik++;
        let newRow = `
            <tr class="items-racik">
                <td class="racik-row-number">${rowCountRacik}.<input type="hidden" name="id_terapis_obat_racik[]" value=""></td>
                <td>
                    <table class="table table-template">
                        <thead>
                            <tr>
                                <th class="bg-info text-white" width="50%">Item Obat</th>
                                <th class="bg-info text-white" width="10%">Referensi</th>
                                <th class="bg-info text-white" width="10%">Bagian</th>
                                <th class="bg-info text-white" width="10%">Vol/mg</th>
                                <th class="bg-info text-white" width="10%">Jumlah</th>
                                <th class="bg-info text-white text-center" width="10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="obatContainer">
                            <tr class="obat-row">
                                <td>
                                    <input type="text" class="obatracik form-control form-control-sm required" placeholder="Nama Obat" name="nama_obat_racik[${rowCountRacik}][]" id="obat_racik${rowCountRacik}-1" data-id="${rowCountRacik}-1" data-racikId="${rowCountRacik}">
                                    <input type="hidden" name="obat_racik_id[${rowCountRacik}][]" id="obat_racik_value${rowCountRacik}-1">
                                    <input type="hidden" name="obat_racik_nama[${rowCountRacik}][]" id="obat_racik_nama${rowCountRacik}-1">
                                    <input type="hidden" name="volume_racik[${rowCountRacik}][]" id="volume_racik${rowCountRacik}-1">
                                    <input type="hidden" name="racik_stock[${rowCountRacik}][]" id="racik_stock${rowCountRacik}-1">
                                    <input type="hidden" name="racik_harga[${rowCountRacik}][]" id="racik_harga${rowCountRacik}-1">
                                    <input type="hidden" name="jumlah_id[${rowCountRacik}][]" id="jumlah_id${rowCountRacik}-1">
                                    Stock : <span id="stock_racik${rowCountRacik}-1"></span><br>
                                    Harga : <span id="harga_racik${rowCountRacik}-1"></span><br>
                                    Volume : <span id="volume_racik_detail${rowCountRacik}-1"></span><br>
                                    Komposisi : <span id="komposisi_racik${rowCountRacik}-1"></span>
                                </td>
                                <td></td>
                                <td>
                                    <input type="text" class="form-control form-control-sm angkaracik" placeholder="Bagian" name="bagian_obat[${rowCountRacik}][]" id="bagian_obat${rowCountRacik}-1" data-id="${rowCountRacik}-1" />
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm angkaracik" placeholder="Volume" name="volume_obat[${rowCountRacik}][]" id="volume_obat${rowCountRacik}-1" data-id="${rowCountRacik}-1" />
                                </td>
                                <td id="jumlah${rowCountRacik}-1" style="background-color: red;">0</td>
                                <td class="text-center action-buttons">
                                    <button type="button" class="btn btn-primary btn-sm addRow" data-array="${rowCountRacik}"><b>+</b></button>
                                    <button type="button" class="btn btn-danger btn-sm removeRow" data-array="${rowCountRacik}"><b>-</b></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
                <td><input type="text" class="form-control form-control-sm required" name="bentuk_racikan[]"></td>
                <td><input type="text" class="form-control form-control-sm required angkaracik" name="jml_racik[]" id="jml_racik${rowCountRacik}" data-id="${rowCountRacik}"></td>
                <td>
                    <select class="form-control form-control-sm" name="hutang_racik[]" id="hutang_racik${rowCountRacik}" data-id="${rowCountRacik}">
                        <option value="0" selected>Tidak</option>
                        <option value="1">Ya</option>
                    </select>
                </td>
                <td><input type="text" class="form-control form-control-sm required" name="signa_racik[]"></td>
                <td><input type="text" class="form-control form-control-sm" name="waktu_racikan[]"></td>
                <td>
                    <select class="form-control form-control-sm" name="signa_racik_id[]">
                        <option value="">Pilih Signa</option>
                        <?php foreach ($signa as $value) : ?>
                        <option value="<?= $value['ID'] ?>">
                            <?= $value['NAMA'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td><input type="text" class="form-control form-control-sm" name="sub_total_racikan[]" id="sub_total_racikan${rowCountRacik}"></td>
                <td class="text-center">
                    <button class="btn btn-danger btn-sm remove-racik-row" type="button"><i class="fa fa-times"></i></button>
                </td>
            </tr>`;
        $("#medicineRacikTable").append(newRow);
        refreshRacikRows();
        updateButtons();
    });
    $(document).on('click', '.addRow', function() {
        let table = $(this).closest('table');
        let rowCountRacik = $(this).data('array');
        let rowCountObatRacik = table.find('.obat-row').length + 1;
        let newRow = `
            <tr class="obat-row">
                <td>
                    <input type="text" class="obatracik form-control form-control-sm required" placeholder="Nama Obat" name="nama_obat_racik[${rowCountRacik}][]" id="obat_racik${rowCountRacik}-${rowCountObatRacik}" data-id="${rowCountRacik}-${rowCountObatRacik}" data-racikId="${rowCountRacik}">
                    <input type="hidden" name="obat_racik_id[${rowCountRacik}][]" id="obat_racik_value${rowCountRacik}-${rowCountObatRacik}">
                    <input type="hidden" name="obat_racik_nama[${rowCountRacik}][]" id="obat_racik_nama${rowCountRacik}-${rowCountObatRacik}">
                    <input type="hidden" name="volume_racik[${rowCountRacik}][]" id="volume_racik${rowCountRacik}-${rowCountObatRacik}">
                    <input type="hidden" name="racik_stock[${rowCountRacik}][]" id="racik_stock${rowCountRacik}-${rowCountObatRacik}">
                    <input type="hidden" name="racik_harga[${rowCountRacik}][]" id="racik_harga${rowCountRacik}-${rowCountObatRacik}">
                    <input type="hidden" name="jumlah_id[${rowCountRacik}][]" id="jumlah_id${rowCountRacik}-${rowCountObatRacik}">
                    Stock : <span id="stock_racik${rowCountRacik}-${rowCountObatRacik}"></span><br>
                    Harga : <span id="harga_racik${rowCountRacik}-${rowCountObatRacik}"></span><br>
                    Volume : <span id="volume_racik_detail${rowCountRacik}-${rowCountObatRacik}"></span><br>
                    Komposisi : <span id="komposisi_racik${rowCountRacik}-${rowCountObatRacik}"></span>
                </td>
                <td></td>
                <td>
                    <input type="text" class="form-control form-control-sm angkaracik" placeholder="Bagian" name="bagian_obat[${rowCountRacik}][]" id="bagian_obat${rowCountRacik}-${rowCountObatRacik}" data-id="${rowCountRacik}-${rowCountObatRacik}" />
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm angkaracik" placeholder="Volume" name="volume_obat[${rowCountRacik}][]" id="volume_obat${rowCountRacik}-${rowCountObatRacik}" data-id="${rowCountRacik}-${rowCountObatRacik}" />
                </td>
                <td id="jumlah${rowCountRacik}-${rowCountObatRacik}" style="background-color: red;">0</td>
                <td class="text-center action-buttons">
                    <button type="button" class="btn btn-primary btn-sm addRow" data-array="${rowCountRacik}"><b>+</b></button>
                    <button type="button" class="btn btn-danger btn-sm removeRow" data-array="${rowCountRacik}"><b>-</b></button>
                </td>
            </tr>`;

        table.find('tbody').append(newRow);
        refreshRacikRows();
        updateButtons();
    });
    $(document).on('click', '.removeRow', function() {
        let table = $(this).closest('table');
        let racikId = $(this).data('array');
        if (table.find('.obat-row').length <= 1) {
            alert("Minimal 1 baris");
            return;
        }
        $(this).closest('.obat-row').remove();
        refreshRacikRows();
        updateButtons();
        subTotalRacik(racikId);
    });

    $(document).on('click', '.remove-obat-row', function() {
        $(this).closest('.items-obat').remove();
        refreshObatRows();
        actionFinishButton();
        totalAll();
    });

    $(document).on('click', '.remove-racik-row', function() {
        $(this).closest('.items-racik').remove();
        refreshRacikRows();
        updateButtons();
        actionFinishButton();
        totalAll();
    });
    $(document).on("keyup", ".angkaobat", function () {
        let val   = $(this).val();
        let iddom = $(this).attr('id').replace(/\d+$/, '');
        let id    = $(this).data("id");
        val = val.replace(/,(?=.*,)/g, '');
        $(this).val(val);
        if (val.endsWith(',')) return;
        if (/,\d*0$/.test(val)) return;
        let raw = clearFormatAngka(val);
        if (isNaN(raw)) return;
        if (iddom == 'diskon' && raw > 100) raw = 100;
        else if (iddom == 'hutang' && raw > clearFormatAngka($('#jml'+id).val())) raw = clearFormatAngka($('#jml'+id).val());
        else if (iddom == 'jml' && raw < clearFormatAngka($('#hutang'+id).val())) $('#hutang'+id).val(formatAngka(raw, 3));
        $(this).val(formatAngka(raw, 3));
        updateJumlahObat(id);
    });
    $(document).on("keyup", ".angkaracik", function () {
        let val   = $(this).val();
        let iddom = $(this).attr('id').replace(/[\d-]+$/, '');
        let id    = $(this).data("id");
        if (iddom == 'jml_racik' || iddom == 'volume_obat') {
            val = val.replace(/,(?=.*,)/g, '');
            $(this).val(val);
            if (val.endsWith(',')) return;
            if (/,\d*0$/.test(val)) return;
            let raw = clearFormatAngka(val);
            if (isNaN(raw)) return;
            $(this).val(formatAngka(raw, 3));
            if (iddom == 'volume_obat') {
                document.getElementById(`bagian_obat${id}`).value = '';
                id = id.split('-')[0];
            }
        }
        if (iddom == 'bagian_obat') {
            document.getElementById(`volume_obat${id}`).value = '';
            id = id.split('-')[0];
        }
        subTotalRacik(id);
    });
    $(document).on('change', '[id^="hutang_racik"]', function() {
        let id = $(this).data('id');
        let val = $(this).val();
        subTotalRacik(id);
    });
    $("#submitForm").on("click", async function () {
        if (!validateForm("#formAllObat")) return;
        try {
            const response = await simpanResep();
            toastr.success(response.message);
            window.location.href = '<?= base_url('farmasilogistik/resepobatrajal'); ?>';
        } catch (err) {
            const msg = err?.error || "Gagal Simpan Resep";
            toastr.error(msg);
        }
    });
});
function refreshObatRows() {
    rowCount = $('.items-obat').length;
    $('.items-obat').each(function(index) {
        const id = index + 1;
        const row = $(this);
        row.find('.row-number').contents().first()[0].textContent = id + '. ';
        row.find('input[name="nama_obat[]"]').attr('id', 'obat_label' + id).attr('data-id', id).data('id', id);
        row.find('input[name="obat_id[]"]').attr('id', 'obat_value' + id);
        row.find('input[name="obat_nama[]"]').attr('id', 'obat_nama' + id);
        row.find('input[name="obat_stock[]"]').attr('id', 'obat_stock' + id);
        row.find('input[name="obat_harga[]"]').attr('id', 'obat_harga' + id);
        row.find('span[id^="stock_obat"]').attr('id', 'stock_obat' + id);
        row.find('span[id^="harga_obat"]').attr('id', 'harga_obat' + id);
        row.find('span[id^="komposisi_obat"]').attr('id', 'komposisi_obat' + id);
        row.find('input[name="jml[]"]').attr('id', 'jml' + id).attr('data-id', id).data('id', id);
        row.find('input[name="hutang[]"]').attr('id', 'hutang' + id).attr('data-id', id).data('id', id);
        row.find('input[name="sub_total_obat[]"]').attr('id', 'sub_total_obat' + id);
    });
}
function refreshRacikRows() {
    rowCountRacik = $('.items-racik').length;
    $('.items-racik').each(function(index) {
        const racikId = index + 1;
        const row = $(this);
        row.find('.racik-row-number').contents().first()[0].textContent = racikId + '.';
        row.find('input[name="jml_racik[]"]').attr('id', 'jml_racik' + racikId).attr('data-id', racikId).data('id', racikId);
        row.find('select[name="hutang_racik[]"]').attr('id', 'hutang_racik' + racikId).attr('data-id', racikId).data('id', racikId);
        row.find('input[name="sub_total_racikan[]"]').attr('id', 'sub_total_racikan' + racikId);

        row.find('.obat-row').each(function(childIndex) {
            const childId = childIndex + 1;
            const dataId = racikId + '-' + childId;
            const child = $(this);
            child.find('input.obatracik').attr('name', `nama_obat_racik[${racikId}][]`).attr('id', 'obat_racik' + dataId).attr('data-id', dataId).attr('data-racikId', racikId).data('id', dataId).data('racikId', racikId);
            child.find('input[name^="obat_racik_nama["]').attr('name', `obat_racik_nama[${racikId}][]`).attr('id', 'obat_racik_nama' + dataId);
            child.find('input[name^="obat_racik_id["]').attr('name', `obat_racik_id[${racikId}][]`).attr('id', 'obat_racik_value' + dataId);
            child.find('input[name^="volume_racik["]').attr('name', `volume_racik[${racikId}][]`).attr('id', 'volume_racik' + dataId);
            child.find('input[name^="racik_stock["]').attr('name', `racik_stock[${racikId}][]`).attr('id', 'racik_stock' + dataId);
            child.find('input[name^="racik_harga["]').attr('name', `racik_harga[${racikId}][]`).attr('id', 'racik_harga' + dataId);
            child.find('input[name^="jumlah_id["]').attr('name', `jumlah_id[${racikId}][]`).attr('id', 'jumlah_id' + dataId);
            child.find('input[name^="dosis_obat["]').attr('name', `dosis_obat[${racikId}][]`).attr('id', 'dosis_obat' + dataId);
            child.find('input[name^="bagian_obat["]').attr('name', `bagian_obat[${racikId}][]`).attr('id', 'bagian_obat' + dataId).attr('data-id', dataId).data('id', dataId);
            child.find('input[name^="volume_obat["]').attr('name', `volume_obat[${racikId}][]`).attr('id', 'volume_obat' + dataId).attr('data-id', dataId).data('id', dataId);
            child.find('td[id^="jumlah"]').attr('id', 'jumlah' + dataId);
            child.find('span[id^="stock_racik"]').attr('id', 'stock_racik' + dataId);
            child.find('span[id^="harga_racik"]').attr('id', 'harga_racik' + dataId);
            child.find('span[id^="volume_racik_detail"]').attr('id', 'volume_racik_detail' + dataId);
            child.find('span[id^="komposisi_racik"]').attr('id', 'komposisi_racik' + dataId);
            child.find('.addRow, .removeRow').attr('data-array', racikId).data('array', racikId);
        });
    });
}
function setObatData(id, item, type) {
    if(type === 'obat') {
        $(`#obat_value${id}`).val(item.value);
        $(`#obat_label${id}`).val(item.label);
        $(`#obat_nama${id}`).val(item.label ?? item.obat);
        $(`#obat_stock${id}`).val(item.stock);
        $(`#obat_harga${id}`).val(item.harga);
        $(`#stock_obat${id}`).text(formatAngka(item.stock ?? 0, 3));
        $(`#harga_obat${id}`).text(formatAngka(item.harga ?? 0));
        $(`#komposisi_obat${id}`).text(item.komposisi ?? '');
        updateJumlahObat(id);
    } else {
        $(`#obat_racik_value${id}`).val(item.value);
        $(`#obat_racik${id}`).val(item.label);
        $(`#obat_racik_nama${id}`).val(item.label ?? item.obat);
        $(`#volume_racik${id}`).val(item.volume ?? 0);
        $(`#racik_stock${id}`).val(item.stock ?? 0);
        $(`#racik_harga${id}`).val(item.harga);
        $(`#stock_racik${id}`).text(formatAngka(item.stock ?? 0, 3));
        $(`#harga_racik${id}`).text(formatAngka(item.harga ?? 0));
        $(`#volume_racik_detail${id}`).text(item.volume ?? 0);
        $(`#komposisi_racik${id}`).text(item.komposisi ?? '');
        subTotalRacik(id.split('-')[0]);
    }
}
function updateButtons() {
    $('.table-template').each(function(index) {
        let table = $(this);
        let nomorTemplate = index + 1;
        let rowLength = table.find('.obat-row').length;
        table.find('.obat-row').each(function(rowIndex) {
            let actionButtons = $(this).find('.action-buttons');
            let isLast = rowIndex === rowLength - 1;
            actionButtons.html(`
                ${isLast ? `<button type="button" class="btn btn-primary btn-sm addRow" data-array="${nomorTemplate}"><b>+</b></button>` : ''}
                <button type="button" class="btn btn-danger btn-sm removeRow" data-array="${nomorTemplate}" ${rowLength <= 1 ? 'disabled' : ''}><b>-</b></button>
            `);
        });
    });
}
function updateJumlahObat(dataId) {
    const stok = document.querySelector(`#obat_stock${dataId}`);
    const jmlInput = document.querySelector(`#jml${dataId}`);
    const jml = clearFormatAngka(jmlInput?.value);
    const hutang = clearFormatAngka(document.querySelector(`#hutang${dataId}`)?.value);
    const harga = document.querySelector(`#obat_harga${dataId}`)?.value ?? 0;
    const subTotal = jml * harga;
    document.querySelector(`#sub_total_obat${dataId}`).value = formatAngka(subTotal);
    if((jml-hutang) > stok.value || jml <= 0) jmlInput.style.backgroundColor = "red";
    else jmlInput.style.backgroundColor = "";
    actionFinishButton();
    totalAll();
}
function updateJumlah(dataId) {
    const bagianInput = document.querySelector(`#bagian_obat${dataId}`);
    const volumeInput = document.querySelector(`#volume_obat${dataId}`);
    const racikId = dataId.split('-')[0];
    const jmlInput = document.querySelector(`#jml_racik${racikId}`);
    const jmlRacik = clearFormatAngka(jmlInput?.value);
    const jumlahTd = document.querySelector(`#jumlah${dataId}`);
    const jumlahHidden = document.querySelector(`#jumlah_id${dataId}`);
    const hutang = document.querySelector(`#hutang_racik${racikId}`).value;
    const volumeRacik = document.querySelector(`#volume_racik${dataId}`);
    const stokObat = document.querySelector(`#racik_stock${dataId}`);
    const hargaObat = document.querySelector(`#racik_harga${dataId}`)?.value || 0;
    if (!volumeRacik) return; // Jika volume racik tidak ditemukan, hentikan
    const volRacikValue = volumeRacik.value || 1;
    let result = 0;
    if (bagianInput && bagianInput.value.trim() !== '') {
        const decimal = fractionToDecimal(bagianInput.value.trim());
        result = Math.ceil(decimal * jmlRacik);
    } else if (volumeInput && volumeInput.value.trim() !== '') {
        const vol = clearFormatAngka(volumeInput.value);
        result = Math.ceil((vol * jmlRacik) / volRacikValue);
    }
    jumlahTd.textContent = formatAngka(result, 3);
    jumlahHidden.value = result;
    if((result > stokObat.value || result <= 0) && hutang == 0) jumlahTd.style.backgroundColor = "red";
    else jumlahTd.style.backgroundColor = "";
    actionFinishButton();
    return result * hargaObat;
}
function totalAll() {
    const obat = sumInputs('input[name="sub_total_obat[]"]');
    const racik = sumInputs('input[name="sub_total_racikan[]"]');
    const total = obat + racik;
    $(`#totalAll`).val(total);
    $(`#totalView`).text(formatAngka(total));
}
function subTotalRacik(dataId) {
    let subTotalRacik = 0;
    $(`[data-racikId="${dataId}"]`).each(function () {
        subTotalRacik += updateJumlah(this.dataset.id);
    });
    $(`#sub_total_racikan${dataId}`).val(formatAngka(subTotalRacik));
    totalAll();
}
function actionFinishButton() {
    let disable = false;
    $('input[name="jml[]"]').each(function () {
        const stock = parseFloat($(this).closest('tr').find('[id^="obat_stock"]').val() ?? 0);
        const hutang = clearFormatAngka($(this).closest('tr').find('[id^="hutang"]').val());
        const jml = clearFormatAngka(this.value);
        if ((jml-hutang) > stock || jml <= 0) {
            disable = true;
            return false; // break loop
        }
    });
    if(disable == false) {
        $('input[name="jml_racik[]"]').each(function () {
            const stock = parseFloat($(this).closest('tr').find('[id^="racik_stock"]').val() ?? 0);
            const hutang = $(this).closest('tr').find('[id^="hutang_racik"]').val() ?? '0';
            const jml = clearFormatAngka(this.value);
            if ((jml > stock && hutang == '0') || jml <= 0) {
                disable = true;
                return false; // break loop
            }
        });
    }
    $('#finishForm').prop('disabled', disable);
}
async function simpanResep() {
    const obatFields = [
        'id_terapis_obat', 'nama_obat', 'obat_id', 'obat_nama', 'obat_stock',
        'obat_harga', 'jml', 'hutang', 'signa', 'waktu', 'keterangan', 'rute',
        'signa_id', 'sub_total_obat'
    ];
    const racikParentFields = [
        'id_terapis_obat_racik', 'bentuk_racikan', 'jml_racik', 'hutang_racik',
        'signa_racik', 'waktu_racikan', 'signa_racik_id', 'sub_total_racikan'
    ];
    const racikChildFields = [
        'nama_obat_racik', 'obat_racik_nama', 'obat_racik_id', 'volume_racik',
        'racik_stock', 'racik_harga', 'jumlah_id', 'dosis_obat', 'bagian_obat', 'volume_obat'
    ];
    const iterFields = ['txttgl_iter'];
    const fd = buildFormDataWithJsonDetails('#formAllObat', [
        { jsonFieldName: 'detail_obat',  fields: obatFields },
        { jsonFieldName: 'detail_racik', fields: racikParentFields, nested: { key: 'detail_obat_racik', fields: racikChildFields } },
        { jsonFieldName: 'detail_iter',  fields: iterFields },
    ]);
    return await postFetch(
        "<?= base_url('farmasilogistik/simpan_resepobat') ?>",
        fd
    );
}
function loading_start() {
    document.getElementById("overlay").style.display = "flex";
}
function loading_stop() {
    document.getElementById("overlay").style.display = "none";
}
</script>
<?= $this->endSection() ?>
