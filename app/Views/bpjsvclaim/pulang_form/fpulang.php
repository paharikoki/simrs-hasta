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
    <form action="" method="get">
        <div class="card-body" style="background-color: #F4F6F6;">
            <div class="form-group row mb-1">
                <div class="col-md-2"><span id="lab-filter">No. Kartu</span></div>
                <div class="col-md-3">
                    <?php echo text_('kartu', $kartu, '50', '', 'Nomor Kartu Peserta') ?>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search"></i> Tampilkan</button>
                </div>
            </div>
        </div>
    </form>
</div>
<?php
if($kartu != '') {
    $tglStart = date("Y-m-d", strtotime("-90 days"));
    $tglEnd = date('Y-m-d');
    $histori = $this->bridge->historyMonitoring($kartu, $tglStart, $tglEnd);
    if($histori['code'] == 200) {
        $histori = json_decode($histori['response'], true)['histori'];
    } else {
        $histori = [];
    }
} else {
    $histori = [];
}
?>
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-lightblue">
            <tr>
                <th width="5%">No.</th>
                <th>Action</th>
                <th>No.SEP</th>
                <th>Tgl. SEP</th>
                <th>Jenis</th>
                <th>No. Kartu</th>
                <th>Nama Peserta</th>
                <th>No.Rujukan</th>
                <th>PPK Pelayanan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            foreach ($histori as $value) {
                if($value['jnsPelayanan'] == '2' || $value['tglPlgSep'] != '') {
                    continue;
                }
            ?>
            <tr>
                <td><?= ++$no ?></td>
                <td>
                    <button type="button" class="btn btn-xs btn-danger" onclick="updatePulang('<?= $value['noSep'] ?>');" data-toggle="tooltip" title="Pulang"><i class="fa fa-sign-out-alt"></i></button>
                </td>
                <?php /* <td><a href="javascript:void(0)" id="updatePulang" sep="<?= $value['noSep'] ?>" class="btn btn-danger btn-xs"  data-toggle="tooltip" title="Pulang"><i class="fa fa-sign-out-alt"></i></a></td>*/?>
                <td><?= $value['noSep'] ?></td>
                <td><?= $value['tglSep'] ?></td>
                <td><?= ($value['jnsPelayanan'] == '2' ? 'Rawat Jalan' : 'Rawat Inap') ?></td>
                <td><?= $value['noKartu'] ?></td>
                <td><?= $value['namaPeserta'] ?></td>
                <td><?= $value['noRujukan'] ?></td>
                <td><?= $value['ppkPelayanan'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<!------ Modal Pulang ----->
<div class="modal fade" id="modal-updatePulang" tabindex="-1" role="dialog" aria-labelledby="updatePulang-modal" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="padding-top:5px; padding-bottom:5px">
                <h5 class="modal-title"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12" style="padding: 10px;">
                        <div class="row border-bottom">
                            <div class="col-md-3">Nama</div>
                            <div class="col-md-9"><span id="pulang-nama" style="font-size: larger; font-weight: bold"></span></div>
                        </div>
                        <div class="row border-bottom">
                            <div class="col-md-3">No. SEP</div>
                            <div class="col-md-9"><span id="pulang-sep" style="font-weight: bold"></span></div>
                        </div>
                        <div class="row border-bottom">
                            <div class="col-md-3">No. Kartu</div>
                            <div class="col-md-9"><span id="pulang-kartu" style="font-weight: bold"></span></div>
                        </div>
                        <div class="row border-bottom">
                            <div class="col-md-3">No. RM</div>
                            <div class="col-md-9"><span id="pulang-rm" style="font-weight: bold"></span></div>
                        </div>
                    </div>
                </div>
                <form id="form-pulang" method="POST">
                    <?php echo hidden_('sep', ''); ?>
                    <div class="row">
                        <label class="col-sm-3 col-form-label font-weight-normal">Tanggal Pulang</label>
                        <div class="col-sm-5">
                            <?php echo text_date('txttgl_pulang', date('Y-m-d'), '20', '', '[yyyy-mm-dd]'); ?>
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-sm-3 col-form-label font-weight-normal">Status Pulang</label>
                        <div class="col-sm-5">
                            <?php echo select_keyval('selstatus_pulang', '', $this->bpjshelper->status_pulang(), '', 'Status Pulang'); ?>
                        </div>
                    </div>
                    <div class="row meninggal" style="display: none;">
                        <label class="col-sm-3 col-form-label font-weight-normal">No. Surat Meninggal</label>
                        <div class="col-sm-8">
                            <?php echo text_('txtno_meninggal', '', '50', '', 'Nomor Surat Meninggal'); ?>
                        </div>
                    </div>
                    <div class="row meninggal" style="display: none;">
                        <label class="col-sm-3 col-form-label font-weight-normal">Tanggal Meninggal</label>
                        <div class="col-sm-5">
                            <?php echo text_date('txttgl_meninggal', date('Y-m-d'), '20', '', '[yyyy-mm-dd]'); ?>
                        </div>
                    </div>
                    <div class="row kll">
                        <label class="col-sm-3 col-form-label font-weight-normal">No. LP</label>
                        <div class="col-sm-8">
                            <?php echo text_('txtno_lp', '', '50', '', 'Nomor Surat Meninggal'); ?>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button id="btn-updatepulang" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Proses Update Pulang</button>
            </div>
        </div>
    </div>
</div>
<script>
    
    $(document).ready(function() {
        $("#selstatus_pulang").on('change', function() {
            if($(this).val() == '4') {
                $('.meninggal').show();
            } else {
                $('.meninggal').hide();
            }
        });

        initDatepicker({
            selector: '#txttgl_pulang, #txttgl_meninggal',
            dateFormat: 'yy-mm-dd',
            yearRange: '-100:+1'
        });

        $('#btn-updatepulang').on('click', async function(){
            const $btn = $(this);
            if ($btn.prop('disabled')) return;
            $btn.prop('disabled', true);

            try {
                let res = await postFetch('<?=base_url()?>bpjsvclaim/update_pulang', formToParams('#form-pulang'));
                if(String(res.code) !== '200') {
                    toastr.error(res.response);
                } else {
                    location.reload();
                    toastr.success('Pasien berhasil dipulangkan');
                }
            } catch (err) {
                toastr.error(err?.response || err?.error || err?.message || 'Terjadi kesalahan saat memuat data. Silakan coba lagi.');
            } finally {
                $btn.prop('disabled', false);
            }
        });
    });
    /*$('a#updatePulang').on('click',function(){
        var sep = $(this).attr('sep');
        open_modal('Update <span class="text-bold">' + sep + '</span>', '<?//=base_url()?>bpjsvclaim/input_pulang?sep=' + sep, '<img src="<?//=IMG_URL?>ajax-loader1.gif">');
    });*/
    function updatePulang(sep) {
        $(".kll").hide();
        postFetch('<?=base_url()?>bpjsvclaim/get_sep', new URLSearchParams({no: sep}))
        .then(function(res){
            if(String(res.code) === '200') {
                let kll = res.response.kdStatusKecelakaan;
                $("#pulang-nama").text(res.response.peserta.nama);
                $("#pulang-sep").text(res.response.noSep);
                $("#pulang-kartu").text(res.response.peserta.noKartu);
                $("#pulang-rm").text(res.response.peserta.noMr);

                if(kll != 0) {
                    $(".kll").show();
                }
            }
        })
        .catch(function(err) {
            toastr.error(err?.response || err?.error || err?.message || 'Gagal mengambil data SEP');
        });
        $('#modal-updatePulang').modal({backdrop: 'static',keyboard: false});
        $('#modal-updatePulang .modal-title').html('Update <span class="text-bold"></span>');
        $('#modal-updatePulang .modal-title span').text(sep);
        $("#sep").val(sep);
    }
</script>
