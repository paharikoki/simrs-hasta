<?php
use App\Helpers\BpjsHelper;
use App\Libraries\Lapp;
use App\Libraries\Lbridgevclaim;
use App\Libraries\Lsimrs;

$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$this->bpjshelper = new BpjsHelper();
$this->bridge = new Lbridgevclaim();
$kartu = $kartu == 0 ? '' : $kartu;
?>
<div class="card">
    <form action="" method="post">
        <div class="card-body" style="background-color: #F4F6F6;">
            <div class="row">
                <div class="col-md-1">
                    Filter
                </div>
                <div class="col-md-4">
                    <?php echo radio_keyval('filter', $filter, ['Tanggal Entri' => '1', 'Tanggal Kontrol' => '2'], '') ?>
                </div>
                <div class="col-md-3 text-center">
                    <div class="custom-control custom-checkbox">
                        <?php echo checkbox_('noka', $noka, ['Filter by Nomor Kartu' => '1'], '') ?>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-8" id="div-tanggal">
                    <div class="row">
                        <div class="col-md-1">Tanggal</div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <?php echo text_date('tglStart', $tglStart, '20', 'tgl-format', '[dd-mm-yyyy]'); ?>
                            </div>
                        </div>
                        <div class="col-md-1">sampai</div>
                        <div class="col-md-3">
                            <div class="form-group">
                            <?php echo text_date('tglEnd', $tglEnd, '20', 'tgl-format', '[dd-mm-yyyy]'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8" id="div-nokartu" style="display: none;">
                    <div class="row">
                        <div class="col-md-1">Bulan</div>
                        <div class="col-md-3">
                            <?php echo select_keyval('bulan', $bulan, $this->bpjshelper->bulan(), '', 'Bulan'); ?>
                        </div>
                        <div class="col-md-1">Tahun</div>
                        <div class="col-md-3">
                            <?php echo select_keyval('tahun', $tahun, $this->bpjshelper->tahun(), '', 'Tahun'); ?>
                        </div>
                        <div class="col-md-1" title="Nomor Kartu Peserta">NoKa</div>
                        <div class="col-md-3">
                            <?php echo text_('kartuL', $kartu, '20', '', '[Nomor Kartu Peserta]') ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Tampilkan</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<?php
if($noka == 0) {
    $list = $this->bridge->dataKontrol(date_saveto_db($tglStart, 1), date_saveto_db($tglEnd, 1), $filter);
    if($list['code'] == 200) {
        $list = json_decode($list['response'], true)['list'];
    } else {
        $list = [];
    }
} elseif($noka == 1) {
    if($kartu != '') {
        $list = $this->bridge->kontrolByKartu(sprintf('%02d', $bulan), $tahun, $kartu, $filter);
        if($list['code'] == 200) {
            $list = json_decode($list['response'], true)['list'];
        } else {
            $list = [];
        }
    } else {
        $list = [];
    }
} else {
    $list = [];
}
?>
<div class="table-responsive">
    <table id="tb-listkontrol" class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-lightblue">
            <tr>
                <th width="5%">No.</th>
				<th>Action</th>
				<th>No.Surat</th>
				<th>Kontrol/Inap</th>
				<th>Jenis Kontrol</th>
				<th>Tanggal Rencana</th>
				<th>Tanggal Entri</th>
				<th>No.SEP Asal</th>
				<th>Poli Asal</th>
				<th>Poli Tuju</th>
				<th>Nama DPJP</th>
				<th>No.Kartu</th>
				<th>Nama Lengkap</th>
				<th>Terbit SEP</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            foreach ($list as $value) {
            ?>
            <tr>
                <td><?= ++$no ?></td>
                <td>
					<button type="button" class="btn btn-xs btn-primary" onclick="setKontrol('<?= trim($value['noSuratKontrol']) ?>', '<?= trim($value['noKartu']) ?>');"><i class="fa fa-edit"></i></button>
				</td>
				<td><?= $value['noSuratKontrol'] ?></td>
				<td><?= $value['jnsPelayanan'] ?></td>
				<td><?= $value['namaJnsKontrol'] ?></td>
				<td><?= $value['tglRencanaKontrol'] ?></td>
				<td><?= $value['tglTerbitKontrol'] ?></td>
				<td><?= $value['noSepAsalKontrol'] ?></td>
				<td><?= $value['namaPoliAsal'] ?></td>
				<td><?= $value['namaPoliTujuan'] ?></td>
				<td><?= $value['namaDokter'] ?></td>
				<td><?= $value['noKartu'] ?></td>
				<td><?= $value['nama'] ?></td>
				<td><?= $value['terbitSEP'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function(){
        initDatepicker({ fromSel: '#tglStart', toSel: '#tglEnd', yearRange: '-100:+1' });
        if($("#noka").is(":checked")) {
            $('#div-nokartu').show();
            $('#div-tanggal').hide();
        }
        $("#noka").on('change', function() {
            if($(this).is(":checked")) {
                $('#div-nokartu').show();
                $('#div-tanggal').hide();
            } else {
                $('#div-nokartu').hide();
                $('#div-tanggal').show();
            }
        });

    });
</script>
