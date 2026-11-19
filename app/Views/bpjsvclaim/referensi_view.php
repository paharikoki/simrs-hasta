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
    <div class="card card-primary">
        <div class="card-body">
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="diagnosa" data-title="Referensi Diagnosa" >Diagnosa</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="dokter" data-title="Referensi Dokter">Dokter</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="poli" data-title="Referensi Poli">Poli</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="faskes1" data-title="Referensi Faskes I">Faskes I</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="faskes2" data-title="Referensi Faskes II">Faskes II</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="procedure" data-title="Referensi Procedure / Tindakan">Procedure / Tindakan</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="kelasrawat" data-title="Referensi Kelas Rawat">Kelas Rawat</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="ruangrawat" data-title="Referensi Ruang Rawat">Ruang Rawat</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="spesialistik" data-title="Referensi Spesialistik">Spesialistik</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="carakeluar" data-title="Referensi Cara Keluar">Cara Keluar</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="pascapulang" data-title="Referensi Pasca Pulang">Pasca Pulang</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="propinsi" data-title="Referensi Propinsi">Propinsi</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="kabupaten" data-title="Referensi Kabupaten / Dati II">Kabupaten / Dati II</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="kecamatan" data-title="Referensi Kecamatan">Kecamatan</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="dpjp_rjtl" data-title="Referensi DPJP RJTL">DPJP RJTL</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="dpjp_ritl" data-title="Referensi DPJP RITL">DPJP RITL</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="diagnosa_prb" data-title="Referensi Diagnosa PRB">Diagnosa PRB</button>
            <button class="btn-referensi btn btn-flat btn-default m-1" data-id="obat_prb" data-title="Referensi Obat PRB">Obat PRB</button>
        </div>
    </div>
    <div class="card card-primary card-outline">
        <div class="card-header">
            <div class="card-title"><i class="far fa-folder-open"></i> <span id="title_ref">Referensi</span> </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group row">
                        <label for="txtkeyword" class="col-md-4 col-form-label">Keyword</label>
                        <div class="col-md-8">
                            <?php echo $this->bpjshelper->text_readonly('txtkeyword', '', '50', '', '[Keyword]') ?>
                        </div>
                    </div>
                    <div class="form-group row" id="div-kode" style="display: none;">
                        <label for="txtkode" class="col-md-4 col-form-label">Kode/Nama</label>
                        <div class="col-md-8">
                            <?php echo text_('txtkode', '', '50', '', '[Kode/Nama]') ?>
                        </div>
                    </div>
                    <div class="form-group row" id="div-tgl" style="display: none;">
                        <label class="col-md-4 col-form-label">Tangal Pelayanan/SEP</label>
                        <div class="col-md-8">
                            <?php echo text_date('txttgl','','20','','[yyyy-mm-dd]') ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-2"><button id="btn-cari" class="btn btn-sm btn-primary"><i class="fas fa-search"></i> Tampilkan</button></div>
            </div>

            <table id="tb-datatable" class="table table-bordered table-hover table-sm">
                <thead style="background-color: #D6EAF8;"></thead>
            </table>
            <hr>
            <strong>Response : </strong><br>
            <?php echo textarea_('response_json', '', '100000', 'auto-resize-textarea', '') ?>

        </div>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script>
    $(document).ready(function() {
        $('#div-kode').hide();
        $('#div-tgl').hide();
        let textarea = document.getElementById('response_json');
        const autoResizeTextarea = function(el) {
            if(!el) {
                return;
            }

            el.style.height = 'auto';
            el.style.overflowY = 'hidden';
            el.style.height = el.scrollHeight + 'px';
        };

        autoResizeTextarea(textarea);
        textarea.addEventListener('input', function() {
            autoResizeTextarea(this);
        });

        const buttons = document.querySelectorAll('.btn-referensi');
        buttons.forEach(button => {
            button.addEventListener('click', function() {
                $('#txtkode').val('');
                $('#txttgl').val('');
                $('.btn-referensi').removeClass('btn-info');
                $('.btn-referensi').addClass('btn-default');
                this.classList.remove("btn-default");
                this.classList.add("btn-info");
                let dataId = this.getAttribute('data-id');
                let dataTitle = this.getAttribute('data-title');
                let textContent = this.textContent;

                let titleRef = document.getElementById('title_ref');
                titleRef.textContent = dataTitle;
                
                let txtKeyword = document.querySelector('[name="txtkeyword"]');
                txtKeyword.value = dataId;

                if(
                    dataId == 'diagnosa' || dataId == 'dokter' || dataId == 'poli' || dataId == 'faskes1' || 
                    dataId == 'faskes2' || dataId == 'procedure' || dataId == 'kabupaten' || dataId == 'kecamatan' || 
                    dataId == 'dpjp_rjtl' || dataId == 'dpjp_ritl' || dataId == 'obat_prb'
                ) {
                    $('#div-kode').show();
                } else {
                    $('#div-kode').hide();
                }
                if(dataId == 'dpjp_rjtl' || dataId == 'dpjp_ritl') {
                    $('#div-tgl').show();
                } else {
                    $('#div-tgl').hide();
                }
                let kodeOrNama = '';
                if(dataId == 'kabupaten' || dataId == 'kecamatan' || dataId == 'dpjp_rjtl' || dataId == 'dpjp_ritl') {
                    kodeOrNama = 'Kode';
                } else if(dataId == 'obat_prb') {
                    kodeOrNama = 'Nama';
                } else {
                    kodeOrNama = 'Kode/Nama';
                }
                let txtKodeLabel = document.querySelector('[for="txtkode"]');
                txtKodeLabel.textContent = `${kodeOrNama} ${textContent}`;
                let txtKodePlaceholder = document.querySelector('[name="txtkode"]');
                txtKodePlaceholder.placeholder = `${kodeOrNama} ${textContent}`;
            });
        });
        $('#btn-cari').click(function() {
            textarea.value = '';
            autoResizeTextarea(textarea);
            $("#btn-cari").prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Tunggu sebentar...');
            let run = false;
            let kode = false;
            let tgl = false;
            if($('#div-kode').css('display') != 'none') {
                kode = true;
            }
            if($('#div-tgl').css('display') != 'none') {
                tgl = true;
            }
            if(kode && tgl) {
                if($('#txtkeyword').val() != '' && $('#txtkode').val() != '' && $('#txttgl').val() != '') {
                    run = true;
                }
            } else if(kode && !tgl) {
                if($('#txtkeyword').val() != '' && $('#txtkode').val() != '') {
                    run = true;
                }
            } else if(!kode && !tgl) {
                if($('#txtkeyword').val() != '') {
                    run = true;
                }
            }
            if(run) {
                $.post('<?=base_url()?>bpjsvclaim/load_referensi', {keyword:$('#txtkeyword').val(),kode:$('#txtkode').val(),tgl:$('#txttgl').val()})
                .done(function(data) {
                    $("#btn-cari").prop("disabled", false).html('<i class="fas fa-search"></i> Tampilkan');
                    if(data.code == '200') {
                        try {
                            let parsed = typeof data.response === 'string'
                                ? JSON.parse(data.response)
                                : data.response;
                            textarea.value = JSON.stringify(parsed, null, 4);
                        } catch (e) {
                            textarea.value = data.response;
                        }
                    } else {
                        textarea.value = data.response;
                    }
                    autoResizeTextarea(textarea);
                })
                .fail(function(xhr, status, error){
                    $("#btn-cari").prop("disabled", false).html('<i class="fas fa-search"></i> Tampilkan');
                    toastr.error('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                });
            } else {
                $("#btn-cari").prop("disabled", false).html('<i class="fas fa-search"></i> Tampilkan');
                textarea.value = "Inputan tidak boleh kosong";
                autoResizeTextarea(textarea);
            }
        });
        $("#txttgl").datepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "-100:+1",
            dateFormat: "yy-mm-dd"
        });
    });
</script>
<?= $this->endSection() ?>
