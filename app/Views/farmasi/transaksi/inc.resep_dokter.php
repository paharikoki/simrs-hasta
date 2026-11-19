<section id="resepdokter" class="content">
    <div class="card card-info card-outline card-outline-tabs">
        <div class="card-header p-0 border-bottom-0">
            <?= card_element() ?>
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link active" id="resepdokter" data-toggle="pill" href="#resepdokter" role="tab"
                        aria-controls="custom-tabs-four-home" aria-selected="true">Resep Dokter</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane fade active show" id="resepdokter" role="tabpanel">
                    <?php if (!empty($dataObat)) { ?>
                    <table class="table table-bordered">
                        <thead>
                            <td colspan="6">Obat</td>
                            <tr>
                                <td width="3%">No.</td>
                                <td width="37%">Nama Obat / Cairan</td>
                                <td width="15%">Jumlah</td>
                                <td width="15%">Signa</td>
                                <td width="15%">Rute</td>
                                <td width="15%">Waktu/Jam</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($dataObat as $obat) { ?>
                            <tr>
                                <td><?= $no++ ?>.</td>
                                <td><?= $obat['NAMA_OBAT'] ?></td>
                                <td><?= $obat['JUMLAH'] ?></td>
                                <td><?= $obat['SIGNA'] ?></td>
                                <td><?= $obat['RUTE'] ?></td>
                                <td><?= $obat['WAKTU'] ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <?php } ?>
                    <?php if (!empty($dataObatRacik)) { ?>
                    <table class="table table-bordered">
                        <thead>
                            <td colspan="6">Obat Racikan</td>
                            <tr>
                                <td width="3%">No.</td>
                                <td width="52%">Nama Obat / Cairan</td>
                                <td width="15%">Bentuk Racikan</td>
                                <td width="15%">Jumlah</td>
                                <td width="15%">Signa</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($dataObatRacik as $racik) { ?>
                            <tr>
                                <td><?= $no++ ?>.</td>
                                <td>
                                    <?php $nama = explode('#', $racik['NAMA_OBAT']);
                                    $dosis = explode('#', $racik['JUMLAH_DOSIS']);
                                    $catatan = explode('#', $racik['CATATAN']);
                                    $noObat = 1;
                                    foreach($nama as $key => $value) { ?>
                                    <?= $noObat++ ?>. <?= $value ?> - <?= $dosis[$key] ?> <?= $catatan[$key] ?><br>
                                    <?php } ?>
                                </td>
                                <td><?= $racik['BENTUK_RACIKAN'] ?></td>
                                <td><?= $racik['JUMLAH'] ?></td>
                                <td><?= $racik['SIGNA'] ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <?php } ?>
                </div>
            </div>
        </div>
</section>