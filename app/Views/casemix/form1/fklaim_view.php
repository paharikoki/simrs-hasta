<?php

// use App\Helpers\BpjsHelper;
// use App\Models\Mapp;
// use App\Models\Mreg;
// use App\Libraries\Lsimrs;
// use App\Models\Mrajal;
// use App\Models\Table\PendaftaranModel;

// $this->request = \Config\Services::request();
// $this->mapp = new Mapp();
// $this->mreg = new Mreg();
// $this->mrajal = new Mrajal();
// $this->PendaftaranModel = new PendaftaranModel();
// $this->simrs = new Lsimrs();
// $this->bpjshelper = new BpjsHelper();

function my_checkbox($name, $text, $value)
{
    echo '<div class="form-check form-check-inline">
    <input class="form-check-input" type="checkbox" id="' . $name . '" name="' . $name . '" value="1" ' . ($value == 1 ? 'checked' : '') . '>
    <label class="form-check-label" for="' . $name . '">&nbsp; ' . $text . ' &emsp;</label></div>';
}

?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link href="<?= CSS_URL ?>spinner-overlay.css" rel="stylesheet" type="text/css">
<style>
    .my-border-right {
        border-right: 1px solid #F0F6FF;
        padding: 0.2rem 1rem 0.2rem 1rem;
    }

    .my-border-top-bottom {
        border-top: 1px solid #F0F6FF;
        border-bottom: 1px solid #F0F6FF;
    }

    .my-padding {
        padding: 0.2rem 1rem 0.2rem 1rem;
    }

    .ui-autocomplete {
        max-height: 20rem !important;
    }

    .my-thead th {
        font-size: smaller;
        color: darkgray;
        padding: 0.1rem 0.5rem 0.1rem 0.5rem;
        background-color: #F2F3F4;
    }

    .tunjuk {
        cursor: pointer;
    }

    .multiplicity-class {
        border: none;
        outline: none;
    }

    input[type='checkbox'] {
        transform: scale(1.3);
    }

    <?php
    if ($idrg_final == 1) echo '.idrg-hide { display: none; }';
    if ($inacbg_final == 1) echo '.inacbg-hide { display: none; }';

    ?>
</style>
<section class="content">
    <div class="card card-outline card-info sep-active sep-input">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-book-medical"></i> Coding Klaim</h3>
            <?= card_element() ?>
        </div>
        <div class="card-body">

            <form id="formKlaim">

                <div id="overlay">
                    <div class="w-100 d-flex justify-content-center align-items-center">
                        <div class="spinner"></div>
                    </div>
                </div>

                <?php
                #region Hidden Fields
                echo hidden_('id_klaim', $id_klaim);
                echo hidden_('id_daftar', $id_daftar);
                echo hidden_('id_pasien', $id_pasien);
                echo hidden_('no_rawat', $no_rawat);
                echo hidden_('nomor_rm', $nomor_rm); //$cbg_sep->NOMR
                echo hidden_('nama_pasien', $nama_pasien); //$cbg_sep->NAMA
                echo hidden_('tgl_lahir', $tgl_lahir); //$cbg_sep->TGLLAHIR
                echo hidden_('gender', $gender); //($cbg_sep->JENISKELAMIN == 'L' ? '1' : '2')
                // echo hidden_('nomor_sep', $nomor_sep); //$cbg_sep->NO_SEP
                // echo hidden_('nomor_kartu', $nomor_kartu); //$cbg_sep->NO_PESERTA
                // echo hidden_('tgl_masuk', $tgl_masuk);
                // echo hidden_('tgl_keluar', $tgl_keluar);
                //echo hidden_('cara_masuk', $cara_masuk);
                // echo hidden_('jenis_rawat', $jenis_rawat);
                //echo hidden_('kelas_rawat', $kelas_rawat);
                echo hidden_('diagnosa', $diagnosa);
                echo hidden_('procedure', $procedure);
                echo hidden_('diagnosa_inacbg', $diagnosa_inacbg);
                echo hidden_('procedure_inacbg', $procedure_inacbg);

                echo hidden_('upgrade_class_payor', '');
                echo hidden_('add_payment_pct', '');
                $berat_bayi = '';
                echo hidden_('berat_bayi', $berat_bayi);

                //echo hidden_('nama_dokter', $nama_dokter);
                echo hidden_('payor_id', '3');
                echo hidden_('payor_cd', 'JKN');
                echo hidden_('cob_cd', $cob_cd);

                echo hidden_('new_claim', $new_claim);

                #endregion
                ?>

                <!-- PESERTA -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <table width="100%">
                            <tr>
                                <td rowspan="2" width="10%" valign="top">
                                    <h3 class="card-title text-info"><i class="fa fa-user"></i>&nbsp; Peserta</h3>
                                </td>
                                <td width="20%" align="right" class="my-border-right">Nomor Rekam Medis</td>
                                <td width="30%" class="my-padding"><?= $nomor_rm ?></td>
                                <td width="15%" align="right" class="my-border-right">Tanggal Lahir</td>
                                <td width="25%" class="my-padding"><?= $tgl_lahir . ' &emsp; umur : &nbsp; ' . $umur . ' tahun' ?></td>
                            </tr>
                            <tr class="my-border-top-bottom">
                                <td align="right" class="my-border-right">Nama Pasien</td>
                                <td class="my-padding"><span style="font-size: larger; font-weight:bold;"><?= html_decode($nama_pasien) ?></span></td>
                                <td align="right" class="my-border-right">Jenis Kelamin</td>
                                <td class="my-padding"><?= $gender == 2 ? 'Perempuan' : 'Laki-laki';  ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <!-- PELAYANAN -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-outline card-info">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-medkit"></i>&nbsp; Pelayanan</h3>
                            </div>
                            <div class="card-body">
                                <table width="100%">
                                    <tr class="my-border-top-bottom">
                                        <td width="15%" align="right" class="my-border-right">Jaminan / Cara Bayar</td>
                                        <td width="40%" class="my-padding">
                                            <?php echo select_keyval('payor_id', $payor_id, $arr_payor, 'w-auto', 'Payor ID') ?>
                                        </td>
                                        <td width="15%" align="right" class="my-border-right">COB</td>
                                        <td width="30%" class="my-padding"><?= $nama_cob ?></td>
                                    </tr>
                                    <tr class="my-border-top-bottom">
                                        <td align="right" class="my-border-right">No. SEP</td>
                                        <td class="my-padding"><?= text_('nomor_sep', $nomor_sep, 50, '', '') ?></td>
                                        <td align="right" class="my-border-right">No. Peserta</td>
                                        <td class="my-padding"><?= text_('nomor_kartu', $nomor_kartu, 50, '', '') ?></td>
                                    </tr>
                                    <tr class="my-border-top-bottom">
                                        <td align="right" class="my-border-right">Jenis Rawat</td>
                                        <td class="my-padding">
                                            <table width="100%">
                                                <tr>
                                                    <td><?php echo select_keyval('jenis_rawat', $jenis_rawat, ['Rawat Jalan' => 2, 'Rawat Inap' => 1], 'w-auto', 'Jenis Rawat'); ?></td>
                                                    <td>&emsp; Lokasi</td>
                                                    <td><input type="text" name="lokasi" class="form-control form-control-sm" value="<?= $lokasi ?>" readonly /></td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td align=" right" class="my-border-right">Kelas Hak</td>
                                        <td class="my-padding">
                                            <?php echo select_keyval('kelas_rawat', $kelas_rawat, ['Kelas I' => 1, 'Kelas II' => 2, 'Kelas III' => 3], 'w-auto', 'Kelas Rawat') ?></td>
                                    </tr>
                                    <tr class="my-border-top-bottom">
                                        <td align="right" class="my-border-right">Tanggal Rawat</td>
                                        <td colspan="3" class="my-padding">
                                            <table>
                                                <tr>
                                                    <td align="right">Masuk : &nbsp;</td>
                                                    <td><?= text_datetime('tgl_masuk', $tgl_masuk, '', '', '') ?></td>
                                                    <td align="right">&emsp;&emsp; Pulang : &nbsp;</td>
                                                    <td><?= text_datetime('tgl_pulang', $tgl_pulang, '', '', '') ?></td>
                                                    <td align="right">&emsp;&emsp; LOS : &nbsp;</td>
                                                    <td width="100px"><?= text_('los', $los, 5, '', '') ?></td>
                                                    <td>&nbsp; Hari</td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr class="my-border-top-bottom">
                                        <td align="right" class="my-border-right">Cara Masuk</td>
                                        <td class="my-padding">
                                            <?php
                                            $arr_cara_masuk = [
                                                'Rujukan FKTP' => 'gp',
                                                'Rujukan FKRTL' => 'hosp-trans',
                                                'Rujukan Spesialis' => 'mp',
                                                'Dari Rawat Jalan' => 'outp',
                                                'Dari Rawat Inap' => 'inp',
                                                'Dari Rawat Darurat' => 'emd',
                                                'Lahir di RS' => 'born',
                                                'Rujukan Panti Jompo' => 'nursing',
                                                'Rujukan dari RS Jiwa' => 'psych',
                                                'Rujukan Fasilitas Rehab' => 'rehab',
                                                'Lain-lain' => 'other'
                                            ];
                                            echo select_keyval('cara_masuk', $cara_masuk, $arr_cara_masuk, 'w-auto', 'Cara Masuk');
                                            ?>
                                        </td>
                                        <td align="right" class="my-border-right">Cara Pulang</td>
                                        <td class="my-padding">
                                            <?php
                                            $arr_cara_pulang = ["Atas persetujuan dokter" => 1, "Dirujuk" => 2, "Atas permintaan sendiri" => 3, "Meninggal" => 4, "Lain-lain" => 5];
                                            echo select_keyval('cara_pulang', $cara_pulang, $arr_cara_pulang, 'w-auto', 'Cara Pulang');
                                            ?>
                                        </td>
                                    </tr>
                                    <tr class="my-border-top-bottom">
                                        <td align="right" class="my-border-right">DPJP</td>
                                        <td class="my-padding"><?= text_('nama_dokter', $nama_dokter, 100, '', '') ?></td>
                                        <td align="right" class="my-border-right">Jenis Tarif</td>
                                        <td class="pl-3"><?php echo select_keyval('kode_tarif', $kode_tarif, ['RS KELAS C SWASTA' => 'CS', 'RS KELAS D SWASTA' => 'DS', '# KELAS A PUSAT' => 'AP'], '', 'Jenis Tarif') ?></td>
                                        <!-- '# KELAS C PUSAT' => 'CP', -->
                                    </tr>
                                    <tr class="my-border-top-bottom">
                                        <td align="right" class="my-border-right">Tekanan Darah (mmHg)</td>
                                        <td>
                                            <table>
                                                <tr>
                                                    <td align="right">Sistole &nbsp;</td>
                                                    <td width="120px" style="padding-right: 30px;"><?= text_('sistole', $sistole, '', '5', ''); ?></td>
                                                    <td align="right">Diastole &nbsp;</td>
                                                    <td width="120px" style="padding-right: 30px;"><?= text_('diastole', $diastole, '5', '', '0'); ?></td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td align="right" class="my-border-right">Berat Lahir (gram)</td>
                                        <td class="my-padding"><?= $berat_bayi == '' ? '-' : $berat_bayi ?></td>
                                    </tr>
                                    <tr class="my-border-top-bottom div-rawat">
                                        <td align="right" class="my-border-right">&nbsp;</td>
                                        <td colspan="3" class="pl-3 pt-3">
                                            <div class="rawat-jalan">
                                                <?= my_checkbox('eksekutif', 'Kelas Eksekutif', $eksekutif); ?>
                                            </div>
                                            <div class="rawat-inap">
                                                <?php
                                                my_checkbox('upgrade_class_ind', 'Naik / Turun Kelas', $upgrade_class_ind);
                                                my_checkbox('intensif', 'Ada Rawat Intensif', $intensif);
                                                ?>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr class="my-border-top-bottom" id="div-eksekutif" <?= $eksekutif == 1 ? '' : 'style="display:none"' ?>>
                                        <td align="right" class="my-border-right"><em>Kelas Eksekutif</em></td>
                                        <td colspan="3" class="my-padding">
                                            <table>
                                                <tr>
                                                    <td>Tarif &nbsp;</td>
                                                    <td><?php echo text_('tarif_poli_eks', $tarif_poli_eks, '20', '', '0'); ?></td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>

                                    <tr class="my-border-top-bottom" id="div-upgrade-class" <?= $upgrade_class_ind == 1 ? '' : 'style="display:none"' ?>>
                                        <td align="right" class="my-border-right"><em>Naik / Turun Kelas</em></td>
                                        <td colspan="3" class="my-padding">
                                            <table>
                                                <tr>
                                                    <td align="right">Kelas Pelayanan &nbsp;</td>
                                                    <td class="pr-3"><?php echo select_keyval('upgrade_class', $upgrade_class, ['Kelas I' => 'kelas_1', 'Kelas II' => 'kelas_2', 'Kelas VIP' => 'vip', 'Kelas VVIP' => 'vvip'], 'w-auto', 'Kelas Pelayanan') ?></td>
                                                    <td align="right">&nbsp; Lama (hari) &nbsp;</td>
                                                    <td width="100px"><?php echo text_('upgrade_class_los', $upgrade_class_los, '10', '', '0'); ?></td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>

                                    <tr class="my-border-top-bottom" id="div-intensif" <?= $intensif == 1 ? '' : 'style="display:none"' ?>>
                                        <td align="right" class="my-border-right"><em>Rawat Intensif</em></td>
                                        <td colspan="3" class="my-padding">
                                            <table width="100%">
                                                <tr>
                                                    <td width="10%" align="right">Lama (hari) &nbsp;</td>
                                                    <td width="10%" style="padding-right: 30px;"><?php echo text_('intensif_los', $intensif_los, '5', '', '0'); ?></td>
                                                    <td width="12%" style="padding-right: 10px;">
                                                        <?= my_checkbox('ventilator', 'Ventilator', $ventilator); ?>
                                                    </td>
                                                    <td width="60%" style="padding-right: 10px;">
                                                        <div id="div-ventilator" <?= $ventilator == 1 ? '' : 'style="display:none"' ?>>
                                                            <table>
                                                                <tr>
                                                                    <td align="right">Intubasi &nbsp;</td>
                                                                    <td width="200px" style="padding-right: 30px;"><?= text_datetime('ventilator_start', $ventilator_start, '', '', '') ?></td>
                                                                    <td align="right">Ekstubasi &nbsp;</td>
                                                                    <td width="200px" style="padding-right: 30px;"><?= text_datetime('ventilator_stop', $ventilator_stop, '', '', '') ?></td>
                                                                    <td align="right">Hour &nbsp;</td>
                                                                    <td width="100px" style="padding-right: 30px;"><?php echo text_('ventilator_hour', $ventilator_hour, '5', '', '0'); ?></td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>

                                    <tr class="my-border-top-bottom rawat-inap">
                                        <td align="right" class="my-border-right">ADL Score</td>
                                        <td colspan="3">
                                            <table>
                                                <tr>
                                                    <td align="right">Sub Acute &nbsp;</td>
                                                    <td width="100px" style="padding-right: 30px;"><?php echo text_('adl_sub_acute', $adl_sub_acute, '5', '', '0'); ?></td>
                                                    <td align="right">Chronic &nbsp;</td>
                                                    <td width="100px" style="padding-right: 30px;"><?php echo text_('adl_chronic', $adl_chronic, '5', '', '0'); ?></td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>

                                    <tr class="my-border-top-bottom">
                                        <td align="right" class="my-border-right">Pasien TB</td>
                                        <td class="pl-3">
                                            <table width="100%">
                                                <tr>
                                                    <td><?= my_checkbox('tb', 'Ya', $tb); ?></td>
                                                    <td class="tb-hide" <?= $tb != 1 ? 'style="display:none;"' : ''; ?>><?php echo text_icon('no_sitb', $no_sitb, '30', 'btn-validasi-sitb', '[Nomor Register SITB]', 'fa fa-check '); ?></td>
                                                    <td>
                                                        <div id="msg-tb" class="ml-3"></div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td align="right" class="my-border-right">User NIK</td>
                                        <td class="my-padding"><input type="text" id="coder_nik" name="coder_nik" class="form-control form-control-sm w-auto" value="<?= $coder_nik ?>" readonly /></td>
                                    </tr>

                                    <!-- <tr class="my-border-top-bottom">
                                            <td align="right" class="my-border-right">Co-Insidense COVID-19</td>
                                            <td colspan="3" class="pl-3">
                                                <table width="50%">
                                                    <tr>
                                                        <td width="20%">< ?= my_checkbox('covid', 'Ya', $covid); ?></td>
                                                        <td width="80%" class="covid" style="display: none;">< ?php echo text_icon('no_klaim_covid', '', '30', '', '[Nomor Klaim COVID-19]', 'fa fa-check'); ?></td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr> -->

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- TARIF RS -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-outline card-info">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-money-bill-alt"></i>&nbsp; Tarif Rumah Sakit &emsp; Total : <b><span id="total_tarif">Rp 0,00</span></b></h3>
                                <div class="card-tools">
                                    <button type="button" id="reset-tarif" class="btn btn-default btn-sm"><i class="fas fa-sync-alt"></i>&nbsp; Reset Tarif</button> &nbsp;
                                    <button type="button" class="btn btn-tool multi-collapse" data-card-widget="collapse" title="Collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <?php echo hidden_('tarif_total_rs', ''); ?>
                                <div class="row">
                                    <?php foreach ($aTarif as $rt) {
                                        if ($rt[0] != '') {
                                    ?>
                                            <div class="col-md-2 text-right"><?= $rt[0] ?></div>
                                            <div class="col-md-2">
                                                <input type="text" placeholder="0" class="form-control form-control-sm mb-1" name="<?= $rt[1] ?>" id="<?= $rt[1] ?>" value="<?= $rt[2] ?>" data-toggle="tooltip" data-placement="top" title="<?= $rt[0] ?>">
                                            </div>
                                    <?php }
                                    } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- SIMPAN -->
                <div class="row">
                    <div class="col-md-8">
                        <button type="button" id="save-klaim" class="btn btn-warning"><i class="fa fa-save"></i>&nbsp; <?= $id_klaim == '' ? 'Simpan' : 'Update' ?> Data Klaim </button> &emsp; <small><em>* Set Claim Data</em></small>
                        &emsp; <span style="color: #48a7f5"><?= $coder_info ?></span>
                        <!-- <button id="grouper-klaim" class="btn btn-sm btn-primary"><i class="fa fa-arrow-down"></i> Grouper </button> -->
                    </div>
                    <div class="col-md-4 text-right">
                        <?php
                        $btn_link = '';
                        $btn_print = '<a class="dropdown-item" href="' . base_url('bpjsvclaim/print_sep?sep=' . $nomor_sep) . '" target="_blank">SEP BPJS</a>';
                        $tmp_igdrajal = $id_lokasi == 14 ? 'igd/asmedis_gd' : 'rawatjalan/asmedis_rajal'; // IGD
                        $print_asesmen_rawat_jalan = '<a class="dropdown-item" href="' . base_url($tmp_igdrajal . '?idp=' . $id_pasien . '&idx=' . $id_daftar . '&print=ok') . '" target="_blank">Asesmen Rawat Jalan</a>';
                        $url_igdrajal = base_url($tmp_igdrajal . '?idx=' . $id_daftar . '&idp=' . $id_pasien . '&baru=' . $kasus_baru);
                        if ($jenis_rawat == 2) {
                            $btn_print .= '<a class="dropdown-item" href="' . base_url('pembayaran/print_kwitansi_bayar_a4?idp=' . $id_pasien . '&norawat=' . $no_rawat) . '" target="_blank">Billing Rawat Jalan</a>' .
                                $print_asesmen_rawat_jalan .
                                '<a class="dropdown-item" href="' . base_url('browse/riwayat_pasien/' . $id_daftar . '/' . $id_pasien) . '" target="_blank">CPPT Rawat Jalan (Riwayat)</a>' .
                                '<a class="dropdown-item" href="' . base_url('cetak/print_ringkasan_pulang_rajal?idp=' . $id_pasien . '&idx=' . $id_daftar . '&print=ok') . '" target="_blank">Resume / Ringkasan Pulang</a>';
                            $btn_link = '<a href="' . $url_igdrajal . '" class="btn btn-default" target="_blank"><i class="far fa-list-alt"></i>&nbsp; Form Asesmen Medis</a>&nbsp; ';
                        } else {
                            $btn_print .= '<a class="dropdown-item" href="' . base_url('pembayaran/print_kwitansi_bayar_ranap?idp=' . $id_pasien . '&norawat=' . $no_rawat) . '" target="_blank">Billing Rawat Inap</a>' .
                                '<a class="dropdown-item" href="' . base_url('rawatinap/print_asmedis_ranap?ida=' . $id_admission . '&print=ok') . '" target="_blank">Asesmen Awal Rawat Inap</a>' .
                                $print_asesmen_rawat_jalan .
                                '<a class="dropdown-item" href="' . base_url('cetak/print_ringkasan_pulang?ida=' . $id_admission . '&print=ok') . '" target="_blank">Ringkasan Pulang</a>' .
                                '<a class="dropdown-item" href="' . base_url('cetak/print_form_cppt?idp=' . $id_pasien . '&idx=' . $id_daftar . '&print=ok') . '" target="_blank">CPPT Rawat Inap</a>' .
                                '<a class="dropdown-item" href="' . base_url('registrasi/surat_masukrs?ida=' . $id_admission) . '" target="_blank">Surat Pengantar Rawat Inap</a>';
                            $btn_link = '<button id="dd-asesmen" type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="far fa-list-alt"></i>&nbsp; Form Asesmen Medis </button>&nbsp; ' .
                                '<div class="dropdown-menu" aria-labelledby="dd-asesmen">' .
                                '<a class="dropdown-item" href="' . base_url('rawatinap/asmedis_ranap?ida=' . $id_admission) . '" target="_blank">Form Asesmen Medis Rawat Inap</a>' .
                                '<a class="dropdown-item" href="' . $url_igdrajal . '" target="_blank">Form Asesmen Medis Rawat Jalan</a></div>';
                        }
                        echo $btn_link;
                        ?>
                        <span class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dd-print" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-print"></i>&nbsp; Print Link Dokumen
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dd-print">
                                <?= $btn_print ?>


                                <div id="list-print"></div>
                            </div>
                        </span>



                    </div>
                </div>
            </form>
            <br>

            <div class="row">
                <!-- IDRG -->
                <div class="col-md-6">
                    <div class="card card-outline card-success">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-layer-group"></i>&nbsp; iDRG
                                <?php if ($idrg_final == 1 && $grouper_idrg == 1) { ?>
                                    &emsp; <span class="text-success text-bold fs-16"><i class="fas fa-check-circle"></i> &nbsp; FINAL &emsp;</span>
                                <?php } ?>
                            </h3>
                        </div>
                        <div class="card-body">

                            <div class="row mb-1 idrg-hide">
                                <div class="col-md-11">
                                    <?php // echo text_('search_diag', '', '200', '', 'Cari Diagnosa',); 
                                    ?>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text text-bold">Diagnosa ICD-10</span>
                                        </div>
                                        <input type="text" id="search_diag" class="form-control" placeholder="Cari Diagnosa" style="background-color: #F0F8FF;">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <button id="clean_search_diag" class="btn btn-sm btn-light" title="Clean Search.."><i class="fas fa-eraser"></i></button>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <table id="idrg_diag" class="table table-bordered idrg_diag" width="100%">
                                        <!-- style="text-align: center; margin-bottom: 10px;"> -->
                                        <thead class="my-thead">
                                            <tr>
                                                <th>KODE</th>
                                                <th>DIAGNOSA</th>
                                                <th class="idrg-hide">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>

                                </div>
                            </div>

                            <div class="row mb-1 idrg-hide">
                                <div class="col-md-11">
                                    <?php // echo text_('search_unu_pros', '', '200', '', 'Cari Prosedur'); 
                                    ?>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text text-bold">Prosedur ICD-9-CM</span>
                                        </div>
                                        <input type="text" id="search_pros" class="form-control" placeholder="Cari Prosedur" style="background-color: #F0FFF0;">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <button id="clean_search_pros" class="btn btn-sm btn-light" title="Clean Search.."><i class="fas fa-eraser"></i></button>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <table class="table table-bordered idrg_pros" width="100%">
                                        <thead class="my-thead">
                                            <tr>
                                                <th>KODE</th>
                                                <th>PROSEDUR</th>
                                                <th width="5%">Multiplicity</th>
                                                <th width="5%" class="idrg-hide">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <?php
                                    if ($idrg_final != 1) { ?>
                                        <button type="button" id="grouping-idrg" class="btn btn-sm btn-info mr-3"><i class="fas fa-cog"></i>&nbsp; Grouping iDRG </button>
                                        <?php }
                                    if ($grouper_idrg == 1) {
                                        if ($idrg_final != 1) { ?>
                                            <button type="button" id="final-idrg" class="btn btn-sm btn-info mr-3"><i class="fas fa-flag"></i>&nbsp; Final iDRG </button>
                                        <?php }
                                        if ($idrg_final == 1 && $inacbg_final != 1) { ?>
                                            <button type="button" id="edit-idrg" class="btn btn-sm btn-warning mr-3"><i class="fas fa-edit"></i>&nbsp; Edit iDRG </button>
                                    <?php }
                                    } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- INACBG -->
                <div class="col-md-6">
                    <div class="card card-outline card-warning" <?= $idrg_final != 1 ? 'style="display:none"' : '' ?>>
                        <div class="card-header pt-1 pb-1">
                            <h3 class="card-title pt-2"><i class="fas fa-layer-group"></i>&nbsp; INACBG
                                <?php if ($inacbg_final == 1) { ?>
                                    &emsp; <span class="text-success text-bold fs-16"><i class="fas fa-check-circle"></i> &nbsp; FINAL &emsp;</span>
                                <?php } ?>
                            </h3>
                        </div>
                        <div class="card-body">
                            <?php //echo text_('search_ina_diag', '', '200', '', 'Cari Diagnosa'); 
                            ?></td>
                            <div class="row mb-1 inacbg-hide">
                                <div class="col-md-11">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text text-bold">Diagnosa ICD-10</span>
                                        </div>
                                        <input type="text" id="search_diag_ina" class="form-control" placeholder="Cari Diagnosa" style="background-color: #F0F8FF;">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <button id="clean_search_diag_ina" class="btn btn-sm btn-light" title="Clean Search.."><i class="fas fa-eraser"></i></button>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <table class="table table-bordered ina_diag" width="100%">
                                        <thead class="my-thead">
                                            <tr>
                                                <th>KODE</th>
                                                <th>DIAGNOSA</th>
                                                <th class="inacbg-hide">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row mb-1 inacbg-hide">
                                <div class="col-md-11">
                                    <?php //echo text_('search_ina_pros', '', '200', '', 'Cari Prosedur'); 
                                    ?>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text text-bold">Prosedur ICD-9-CM</span>
                                        </div>
                                        <input type="text" id="search_pros_ina" class="form-control" placeholder="Cari Prosedur" style="background-color: #F0FFF0;">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <button id="clean_search_pros_ina" class="btn btn-sm btn-light" title="Clean Search.."><i class="fas fa-eraser"></i></button>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <table class="table table-bordered ina_pros" width="100%">
                                        <thead class="my-thead">
                                            <tr>
                                                <th>KODE</th>
                                                <th>PROSEDUR</th>
                                                <th width="5%" class="inacbg-hide">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <?php if ($inacbg_final != 1) { ?>
                                    <div class="col-md-9">
                                        <button type="button" id="grouping-inacbg" class="btn btn-sm btn-success"><i class="fas fa-cog"></i>&nbsp; Grouping INACBG </button>
                                    </div>
                                    <div class="col-md-3 text-right">
                                        <button id="import-coding" class="btn btn-sm btn-warning"><i class="fas fa-cloud-download-alt"></i> &nbsp; Import Coding </button>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>


                </div>
            </div>

            <!-- HASIL -->
            <div class="row">
                <div class="col-md-5">
                    <div class="card" <?= $grouper_idrg != 1 ? 'style="display:none"' : '' ?>>
                        <div class="card-header card-outline card-info">
                            <div class="row">
                                <h5 class="card-title text-info mb-0">
                                    <i class="fas fa-clipboard-check"></i> &nbsp; Hasil Grouping iDRG
                                </h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php
                            $arr_response_idrg = json_decode($response_idrg, true);
                            $mdc_number = @$arr_response_idrg['mdc_number'];
                            $st_mdc_number = $mdc_number == 36 ? 'style="color: red;"' : '';
                            ?>
                            <table class="table">
                                <tr>
                                    <td>Info</td>
                                    <td colspan="2"><?= @$arr_response_idrg['script_version'] . ' / ' . @$arr_response_idrg['logic_version'] ?></td>
                                </tr>
                                <tr>
                                    <td>MDC</td>
                                    <td <?= $st_mdc_number ?>><?= @$arr_response_idrg['mdc_description'] ?></td>
                                    <td <?= $st_mdc_number ?>><?= $mdc_number ?></td>
                                </tr>
                                <tr>
                                    <td>DRG</td>
                                    <td <?= $st_mdc_number ?>><?= @$arr_response_idrg['drg_description'] ?></td>
                                    <td <?= $st_mdc_number ?>><?= @$arr_response_idrg['drg_code'] ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3">Cost Weight ** ) &emsp; <b><?= @$arr_response_idrg['cost_weight'] ?></b>
                                        &emsp; NBR ** ) &emsp; <b><?= number_format((float)@$arr_response_idrg['nbr'], 0, ',', '.') ?></b></td>
                                </tr>
                            </table>
                            <small><em>** ) Catatan: Nilai belum final, sewaktu-waktu bisa berubah</em></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card card-outline card-success" style="<?= $idrg_final != 1 || $grouper_inacbg_1 != 1 ? 'display:none' : '' ?>">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="card-title text-success mb-0">
                                        <i class="fas fa-clipboard-check"></i> &nbsp; Hasil Grouping INACBG
                                    </h5>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <form id="formCMG">
                                <?php

                                $arr_response_inacbg = json_decode($response_inacbg, true);
                                $arr_special = json_decode($special_cmg_option, true);
                                $arr_special_selected = explode("#", $special_cmg);

                                $_sp = ['Special Procedure' => [], 'Special Drug' => [], 'Special Investigation' => [], 'Special Prosthesis' => []];
                                if ($special_cmg_option != '') {
                                    foreach ($arr_special as $key => $val) {
                                        $val['selected'] = '';
                                        foreach ($arr_special_selected as $val2) {
                                            if ($val['code'] == $val2) {
                                                $val['selected'] = 'selected';
                                                break;
                                            }
                                        }
                                        $_sp[$val['type']]['option'][] = $val;
                                    }
                                }

                                $info_response_inacbg = $base_tariff = $total_tariff = '';
                                $cbg_code = $cbg_description = '';
                                if ($response_inacbg != '') {
                                    $info_response_inacbg = $arr_response_inacbg['inacbg_version'] . ' &emsp; ' . $arr_response_inacbg['kelas'];
                                    $base_tariff = isset($arr_response_inacbg['base_tariff']) ? number_format((float)$arr_response_inacbg['base_tariff'], 0, ',', '.') : '';
                                    $total_tariff = isset($arr_response_inacbg['tariff']) ? number_format((float)$arr_response_inacbg['tariff'], 0, ',', '.') : '';
                                    if (isset($arr_response_inacbg['special_cmg'])) {
                                        foreach ($arr_response_inacbg['special_cmg'] as $val) {
                                            $_sp[$val['type']]['hasil'] = $val;
                                        }
                                    }
                                    $cbg_description = $arr_response_inacbg['cbg']['description'];
                                    $cbg_code = $arr_response_inacbg['cbg']['code'];
                                }

                                ?>

                                <table class="table table-sm" width="100%">
                                    <tr>
                                        <td>Info</td>
                                        <td colspan="4">INACBG Version : <b><?= $info_response_inacbg ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Group</td>
                                        <?php
                                        $st_cbg_code = substr($cbg_code, 0, 1) == 'X' ? 'style="color: red;"' : '';
                                        ?>
                                        <td <?= $st_cbg_code ?>><b><?= $cbg_description ?></b></td>
                                        <td <?= $st_cbg_code ?>><b><?= $cbg_code ?></b></td>
                                        <td align="right" style="color: grey;">Rp.</td>
                                        <td align="right" width="15%"><b><?= $base_tariff ?></b></td>
                                    </tr>
                                    <?php if (isset($arr_response_inacbg['sub_acute'])) { ?>
                                        <tr>
                                            <td>Sub Acute</td>
                                            <td><b><?= $arr_response_inacbg['sub_acute']['description'] ?></b></td>
                                            <td><b><?= $arr_response_inacbg['sub_acute']['code'] ?></b></td>
                                            <td align="right" style="color: grey;">Rp.</td>
                                            <td align="right"><b><?= number_format((float)$arr_response_inacbg['sub_acute']['tariff'], 0, ',', '.') ?></b></td>
                                        </tr>
                                    <?php }
                                    if (isset($arr_response_inacbg['chronic'])) { ?>
                                        <tr>
                                            <td>Chronic</td>
                                            <td><b><?= $arr_response_inacbg['chronic']['description'] ?></b></td>
                                            <td><b><?= $arr_response_inacbg['chronic']['code'] ?></b></td>
                                            <td align="right" style="color: grey;">Rp.</td>
                                            <td align="right"><b><?= number_format((float)$arr_response_inacbg['chronic']['tariff'], 0, ',', '.') ?></b></td>
                                        </tr>
                                    <?php } ?>

                                    <!-- SPECIAL CMG : -->
                                    <?php
                                    foreach ($_sp as $key => $val) {
                                        if (!empty($val['option'])) {
                                    ?>
                                            <tr>
                                                <td><?= $key ?></td>
                                                <td>
                                                    <select name="special_cmg[]" class="form-control" style="width:90%">
                                                        <option value="">-- pilih --</option>
                                                        <?php
                                                        foreach ($val['option'] as $key1 => $val1) {
                                                            echo '<option value="' . $val1['code'] . '" ' . $val1['selected'] . '>' . $val1['description'] . ' - ' . $val1['code']  . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </td>
                                                <td><b><?= isset($val['hasil']['code'])  ? $val['hasil']['code'] : '' ?></b></td>
                                                <td align="right" style="color: grey;">Rp.</td>
                                                <td align="right"><b><?= isset($val['hasil']['tariff']) ? number_format((float)$val['hasil']['tariff'], 0, ',', '.') : '' ?></b></td>
                                            </tr>
                                    <?php
                                        }
                                    }
                                    ?>
                                    <tr <?= $cbg_code == 'G-4-14' ? '' : 'style="display:none"' ?>>
                                        <td>Pemberian Alteplase</td>
                                        <td colspan="4">
                                            <div class="form-check-inline mr-3"><label class="form-check-label"><input type="radio" name="alteplase_ind" value="0" <?= $alteplase_ind == "0" ? "checked" : "" ?> /> &nbsp; Tidak diberikan</label></div>
                                            <div class="form-check-inline mr-3"><label class="form-check-label"><input type="radio" name="alteplase_ind" value="1" <?= $alteplase_ind == "1" ? "checked" : "" ?> /> &nbsp; Diberikan</label></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Total Klaim</td>
                                        <td></td>
                                        <td></td>
                                        <td align="right" style="color: grey;">Rp.</td>
                                        <td align="right"><b class="text-success" style="font-size: larger;"><?= $total_tariff ?></b></td>
                                    </tr>
                                </table>
                            </form>
                        </div>
                        <div class="card-footer">
                            <?php
                            if ($inacbg_final != 1) {
                                if ($grouper_inacbg_1 == 1) {
                                    if ($special_cmg_option != '') {
                            ?>
                                        <button type="button" id="grouping-inacbg2" class="btn btn-sm btn-success mr-3"><i class="fas fa-cog"></i>&nbsp; Grouping INACBG Stage 2 </button>
                                    <?php
                                    }
                                    if (substr($cbg_code, 0, 1) != 'X') { ?>
                                        <button type="button" id="final-inacbg" class="btn btn-sm btn-primary"><i class="fas fa-flag"></i>&nbsp; Final INACBG </button>
                                    <?php }
                                }
                            } else {
                                if ($claim_final != 1) { ?>
                                    <button type="button" id="edit-inacbg" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i>&nbsp; Edit INACBG </button>
                            <?php }
                            } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <div class="row">
                <div class="col-md-8">
                    <?php if ($inacbg_final == 1) { ?>
                        <?php if ($claim_final != 1) { ?>
                            <button type="button" id="claim-final" class="btn btn-md btn-primary"><i class="fas fa-flag"></i>&nbsp; Final Klaim </button>
                        <?php } else { ?>
                            <span class="text-success text-bold fs-16"><i class="fas fa-check-circle"></i> &nbsp; KLAIM FINAL</span> &emsp;
                            <button type="button" id="edit-claim" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i>&nbsp; Edit Klaim </button> &emsp;

                            <a href="<?= base_url(); ?>casemixinacbgs/printClaim?nosep=<?= $nomor_sep; ?>" target="_blank" type="button" class="btn btn-sm btn-secondary"><i class="fas fa-print"></i>&nbsp; Cetak Klaim </a> &emsp;
                            <button type="button" id="send-claim" class="btn btn-sm btn-primary"><i class="fas fa-cloud-upload-alt"></i>&nbsp; Kirim Klaim Online</button> &nbsp;
                            <span id="div-claim-send" style="display:none" class="text-primary text-bold fs-16"><i class="fas fa-check-circle"></i> &nbsp; CLAIM SEND</span>

                    <?php }
                    } ?>
                </div>
                <div class="col-md-4 text-right">
                    <?php
                    if ($new_claim == 1) {
                    ?>
                        <button type="button" id="delete-claim" class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i>&nbsp; Delete Klaim</button> &nbsp;
                        <a href="<?= base_url('casemixinacbgs/getClaimData?nosep=' . $nomor_sep) ?>" type="button" target="_blank" class="btn btn-sm btn-outline-info"><i class="fas fa-code"></i>&nbsp; Data eKlaim</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <!-- UPLOAD -->
    <div class="card card-outline card-primary mt-3" style="<?= $id_klaim == '' ? 'display:none;' : '' ?>">
        <div class="card-header pt-2 pb-1">
            <div class="card-title"><i class="fas fa-folder-open"></i>&nbsp; File Dokumen / Berkas Klaim</div>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
            </div><!-- /. tools -->
        </div><!-- /.card-header -->

        <div class="card-body">
            <form method="post" id="cekform" name="cekform" action="<?= base_url("rekammedik/mergedokumen_proses"); ?>">
                <input type="hidden" name="filename_nosep" value="<?= $nomor_sep ?>" />
                <input type="hidden" name="carabayar_merge" value="<?= '' //$KDCARABAYAR 
                                                                    ?>" />
                <table id="datadok" class="table table-bordered table-sm table-hover" cellspacing="0" width="98%">
                    <thead>
                        <tr>
                            <th width="1%">No.</th>
                            <th>Tanggal Input</th>
                            <th>Judul</th>
                            <th>Filename</th>
                            <th>Urutan</th>
                            <th>Download</th>
                            <th>User</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id='tbody-upload'></tbody>
                </table>
            </form>

            <div class="row mt-3">
                <div class="col-md-4">
                    <button type="button" id="tambah-upload" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-upload"><i class="fas fa-cloud-upload-alt"></i>&nbsp; Tambah Upload File</button> &emsp;
                    <button type="button" id="merge-file" class="btn btn-sm btn-warning"><i class="fas fa-server"></i>&nbsp; Merge File</button> &emsp;
                </div>
                <div class="col-md-8 text-right">
                    <?php
                    if ($claim_final == 1) { ?>
                        Upload Otomatis : &nbsp;
                        <button type="button" id="upload-eklaim" class="btn btn-warning btn-sm btn-flat"><i class="fas fa-cloud-upload-alt"></i>&nbsp; e-Klaim</button> &nbsp;
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- modal upload -->
<div class="modal fade" id="modal-upload">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header pt-1 pb-1">
                <h5 class="modal-title"><i class="fas fa-cloud-upload-alt"></i>&nbsp; Upload File</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form method="post" name="formUpload" id="formUpload">

                    <input type="hidden" name="up_nomr" value="<?= $nomor_rm ?>">
                    <input type="hidden" name="up_idxdaftar" value="<?= $id_daftar ?>">
                    <input type="hidden" name="up_idxklaim" value="<?= $id_klaim ?>">
                    <input type="hidden" name="up_tanggal" value="<?= date('Y-m-d', strtotime($tgl_masuk)) ?>" />
                    <input type="hidden" name="up_id" id="up_id" />
                    <input type="hidden" name="up_rawat" value="<?= $jenis_rawat == '1' ? 'RANAP' : 'RAJAL' ?>" />
                    <input type="hidden" name="up_idxpasien" value="<?= $id_pasien ?>">
                    <input type="hidden" name="up_nosep" value="<?= $nomor_sep ?>">

                    <label>Nama Dokumen</label>
                    <input type="text" name="up_title" id="up_title" list="nama_dokumen" class="form-control" value="">
                    <datalist id="nama_dokumen">
                        <option value="SEP">
                        <option value="BILLING">
                        <option value="EKLAIM">
                        <option value="ASESMEN RAWAT JALAN">
                        <option value="RESUME">
                        <option value="MERGE">
                        <option value="RADIOLOGI">
                        <option value="LABORAT">
                        <option value="LEMBAR PELAYANAN">
                        <option value="PROTOKOL">
                    </datalist>

                    <div id="div-browse-file">
                        <br>
                        <label>Browse File</label>
                        <!-- < ?php
                                    if ($this->input->get("mod", true) && $this->input->get("mod") == "edit_upload") { ?>
                                        <label><input type="radio" name="selkeep" value="1" id="selkeep" checked /> Keep</label> &nbsp; &nbsp;
                                        <label><input type="radio" name="selkeep" value="2" id="selkeep" /> Change</label>
                                    < ?php } ?> -->
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="file_upload" id="file_upload" accept="application/pdf">
                                <label class="custom-file-label" for="file_upload">Pilih file</label>
                            </div>
                        </div>
                    </div>

                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Urutan</label>
                            <select name="up_urut" id="up_urut" class="form-control" style="width: 80%;">
                                <option value="">Pilih</option>
                                <?php
                                for ($i = 1; $i <= 20; $i++) {
                                    $sel = ''; //$i == $SEQ ? " selected" : "";
                                    if ($i > 15 && $i != 20) {
                                        $_txturut = $i . ' (extra)';
                                    } elseif ($i == 20) {
                                        $_txturut = $i . ' (merge)';
                                    } else {
                                        $_txturut = $i;
                                    }
                                    echo '<option value="' . $i . '" ' . $sel . '>' . $_txturut . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6" style="padding-top: 25px;">
                            <button type="submit" id="simpan-upload" class="btn btn-primary"><i class="fas fa-cloud-upload-alt"></i>&nbsp; Simpan & Upload</button>
                        </div>
                    </div>
                    <br>
                    <div id="p-upload" style="display:none">
                        <div id="pbar-upload" class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%"><span class="sr-only">0%</span></div>
                    </div>
                    <!-- <div id="msg-upload" class="alert alert-info" role="alert" style="display:none"></div> -->
                </form>

            </div>
            <div class="modal-footer pt-1 pb-1">
                <button type="button" id="update-upload" class="btn btn-info" style="display: none;"><i class="fas fa-save"></i>&nbsp; Update Data Upload</button>
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- modal preview -->
<div class="modal fade" id="modal-preview">
    <div class="modal-dialog" style="max-width: 70%">
        <div class="modal-content">
            <div class="modal-header pt-1 pb-1">
                <h5 class="modal-title"><i class="fas fa-file-pdf"></i>&nbsp; Preview</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div>
                    <!-- <img id="img-preview" style="width:100%;display:none" /> -->
                    <embed id="embed-preview-pdf" src="" width="100%" height="1024px" />
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?= PLUGIN_URL ?>moment/moment-timezone-with-data.min.js"></script>
<link href="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="<?= PLUGIN_URL ?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script>
<script type="text/javascript" src="<?= PLUGIN_URL ?>bs-custom-file-input/bs-custom-file-input.min.js"></script>

<script type="text/javascript">
    var diagnosa_idrg = [];
    var prosedur_idrg = [];
    var diagnosa_ina = [];
    var prosedur_ina = [];
    var BASE_URL = '<?= base_url() ?>';

    //region FUNCTION
    function loading_start() {
        document.getElementById("overlay").style.display = "flex";
    }

    function loading_stop() {
        document.getElementById("overlay").style.display = "none";
    }

    function setJenisRawat(id) {
        if (id == 2) {
            $('.rawat-jalan').show();
            $('.rawat-inap').hide();
        } else if (id == 1) {
            $('.rawat-inap').show();
            $('.rawat-jalan').hide();
        } else {
            $('.div-rawat').hide();
        }
    }

    const inputIds = [
        'tarif_poli_eks',
        'tarif_prosedur_non_bedah',
        'tarif_prosedur_bedah',
        'tarif_konsultasi',
        'tarif_tenaga_ahli',
        'tarif_keperawatan',
        'tarif_penunjang',
        'tarif_radiologi',
        'tarif_laboratorium',
        'tarif_pelayanan_darah',
        'tarif_rehabilitasi',
        'tarif_kamar',
        'tarif_rawat_intensif',
        'tarif_obat',
        'tarif_obat_kronis',
        'tarif_obat_kemoterapi',
        'tarif_alkes',
        'tarif_bmhp',
        'tarif_sewa_alat'
    ];

    function parseRupiah(rupiah) {
        return parseFloat(rupiah.replace(/[^0-9,-]+/g, '').replace(',', '.')) || 0;
    }

    function updateTotalTarif() {
        let total = 0;
        for (let id of inputIds) {
            if (id != 'tarif_poli_eks') {
                const value = document.getElementById(id)?.value || '0';
                total += parseRupiah(value);
            }
        }

        document.getElementById('total_tarif').innerText = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(total);
        $('#tarif_total_rs').val(total);
    }

    inputIds.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            if (id != 'tarif_poli_eks') {
                el.addEventListener('input', updateTotalTarif);
            }
            el.addEventListener('input', function(e) {
                let angka = e.target.value.replace(/[^0-9]/g, '');
                e.target.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            });
        }
    });

    function hitungLOS() {
        let date1 = new Date($("#tgl_masuk").val());
        let date2 = new Date($("#tgl_pulang").val());
        let hari = Math.round((date2 - date1) / (1000 * 60 * 60 * 24)) + 1;
        $("#los").val(hari);
    }

    //endregion FUNCTION

    //region IDRG

    function listDiagIDRG() {
        let list = '';
        let count = 1;
        diagnosa_idrg.forEach((diagnosa, index) => {
            if (count == 1) {
                status = '<span class="badge bg-primary">Primer</span>';
                setPrim = '';
            } else {
                status = '<span class="badge bg-secondary">Sekunder</span>';
                setPrim = `<i class="fas fa-arrow-alt-circle-up text-primary tunjuk" onClick="setPrimerDiagIDRG(${index})" title="Set Primary"></i>`;
            }
            list += `<tr>
                    <td><b>${diagnosa.value}</b></td>
                    <td>${diagnosa.desc} &nbsp;${status}</td>
                    <td class="idrg-hide">
                        <i class="fas fa-trash-alt text-danger tunjuk" onClick="deleteDiagIDRG(${index})" title="Hapus Data"></i> &nbsp;
                        ${setPrim}
                    </td>
                </tr>`;
            count++;
        });
        $('.idrg_diag tbody').html(list);
    }

    function deleteDiagIDRG(index) {
        diagnosa_idrg.splice(index, 1);
        listDiagIDRG();
    }

    function setPrimerDiagIDRG(index) {

        var notif = '';
        if (diagnosa_idrg[index].ACCPDX == 'N') {
            notif = 'Tidak bisa jadi diagnosa primer (ACCPDX=N)';
        }
        if (diagnosa_idrg[index].ASTERISK == '1') {
            notif = 'Tidak bisa jadi diagnosa primer (ASTERISK)';
        }
        if (notif != '') {
            toastr.error(notif);
        } else {
            const item = diagnosa_idrg.splice(index, 1)[0];
            diagnosa_idrg.unshift(item);
            listDiagIDRG();
        }
    }

    function loadIDRG(kode, system) {
        $.ajax({
            url: BASE_URL + 'casemixinacbgs/ajaxIDRG',
            type: 'POST',
            dataType: "json",
            data: {
                kode: kode,
                system: system
            },
            success: function(data) {
                if (system == 'ICD10') {
                    diagnosa_idrg = data;
                    listDiagIDRG();
                } else {
                    prosedur_idrg = data;
                    listProsIDRG();
                }
            },
            error: function(xhr, status, error) {
                console.log("Error: " + error);
            }
        });

    }

    function deleteProsIDRG(index) {
        prosedur_idrg.splice(index, 1);
        listProsIDRG();
    }

    function listProsIDRG() {
        let list = '';
        prosedur_idrg.forEach((prosedur, index) => {
            list += `<tr>
                    <td><b>${prosedur.value}</b></td>
                    <td>${prosedur.desc}</td>
                    <td style="padding:0"><input type="text" name="multiplicity${index}" data-id="${index}" class="form-control form-control-sm multiplicity-class" value="${prosedur.multiplicity}" ></td>
                    <td class="idrg-hide"><i class="fas fa-trash-alt text-danger tunjuk" onClick="deleteProsIDRG(${index})" title="Hapus Data"></i> &nbsp;</td>
                </tr>`;
        });
        $('.idrg_pros tbody').html(list);
    }

    //endregion

    //region INACBG

    function deleteDiagIna(index) {
        diagnosa_ina.splice(index, 1);
        listDiagIna();
    }

    function setPrimerDiagIna(index) {
        const item = diagnosa_ina.splice(index, 1)[0];
        diagnosa_ina.unshift(item);
        listDiagIna();
    }

    function listDiagIna() {
        let list = '';
        let count = 1;
        diagnosa_ina.forEach((diagnosa, index) => {
            if (count == 1) {
                status = '<span class="badge bg-primary">Primer</span>';
                setPrim = '';
            } else {
                status = '<span class="badge bg-secondary">Sekunder</span>';
                setPrim = `<i class="fas fa-arrow-alt-circle-up text-primary tunjuk" onClick="setPrimerDiagIna(${index})" title="Set Primary"></i>`;
            }
            list += `<tr>
                    <td><b>${diagnosa.value}</b></td>
                    <td>${diagnosa.desc} &nbsp;${status}${diagnosa.message}</td>
                    <td class="inacbg-hide"><i class="fas fa-trash-alt text-danger tunjuk" onClick="deleteDiagIna(${index})" title="Hapus Data"></i> &nbsp; ${setPrim}</td>
                </tr>`;
            count++;
        });
        $('.ina_diag tbody').html(list);
    }

    function deleteProsIna(index) {
        prosedur_ina.splice(index, 1);
        listProsIna();
    }

    function listProsIna() {
        let list = '';
        prosedur_ina.forEach((prosedur, index) => {
            list += `<tr>
                    <td><b>${prosedur.value}</b></td>
                    <td>${prosedur.desc}${prosedur.message}</td>
                    <td class="inacbg-hide"><i class="fas fa-trash-alt text-danger tunjuk" onClick="deleteProsIna(${index})" title="Hapus Data"></i> &nbsp;</td>
                </tr>`;
        });
        $('.ina_pros tbody').html(list);
    }

    function loadINACBG(kode, system) {
        $.ajax({
            url: BASE_URL + 'casemixinacbgs/ajaxINACBG',
            type: 'POST',
            dataType: "json",
            data: {
                kode: kode,
                system: system
            },
            success: function(data) {
                //console.log(data);
                if (system == 'ICD10') {
                    diagnosa_ina = data;
                    listDiagIna();
                } else {
                    prosedur_ina = data;
                    listProsIna();
                }
            },
            error: function(xhr, status, error) {
                console.log("Error: " + error);
            }
        });

    }

    //endregion

    $(document).ready(function() {

        $("#formKlaim").on("submit", function(event) {
            event.preventDefault();
        });

        //region START
        <?php
        if (isset($_SESSION['toast_message'])) {
            if ($_SESSION['toast_status']) {
                echo 'toastr.success("' . $_SESSION['toast_message'] . '");';
            } else {
                echo 'toastr.error("' . $_SESSION['toast_message'] . '");';
            }
        }
        ?>
        setJenisRawat($('#jenis_rawat').val());
        updateTotalTarif();
        loadIDRG($('#diagnosa').val(), 'ICD10');
        loadIDRG($('#procedure').val(), 'ICD9');
        loadINACBG($('#diagnosa_inacbg').val(), 'ICD10');
        loadINACBG($('#procedure_inacbg').val(), 'ICD9');

        <?php if ($idrg_final == 1) { ?>
            $('#formKlaim').find(':input').attr('disabled', true);
        <?php }

        if ($inacbg_final == 1) { ?>
            $('#formCMG').find(':input').attr('disabled', true);
        <?php } ?>
        $('#dd-print').attr('disabled', false);
        $('#dd-asesmen').attr('disabled', false);

        //endregion

        //region FORM
        $("#tgl_masuk, #tgl_pulang, #ventilator_start, #ventilator_stop").datetimepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "-10:+1",
            dateFormat: "yy-mm-dd",
            timeFormat: "HH:mm",
            controlType: "select",
            oneLine: true,
        });
        $("#eksekutif").on('change', function() {
            if ($(this).is(":checked")) {
                $('#div-eksekutif').show();
            } else {
                $('#div-eksekutif').hide();
            }
        });
        $("#upgrade_class_ind").on('change', function() {
            if ($(this).is(":checked")) {
                $('#div-upgrade-class').show();
            } else {
                $('#div-upgrade-class').hide();
            }
        });
        $("#intensif").on('change', function() {
            if ($(this).is(":checked")) {
                $('#div-intensif').show();
            } else {
                $('#div-intensif').hide();
            }
        });
        $("#tb").on('change', function() {
            if ($(this).is(":checked")) {
                $('.tb-hide').show();
            } else {
                $('.tb-hide').hide();
            }
        });
        $("#covid").on('change', function() {
            if ($(this).is(":checked")) {
                $('.covid').show();
            } else {
                $('.covid').hide();
            }
        });
        $("#ventilator").on('change', function() {
            if ($(this).is(":checked")) {
                $('#div-ventilator').show();
            } else {
                $('#div-ventilator').hide();
            }
        });

        $("#jenis_rawat").on('change', function() {
            setJenisRawat($(this).val());
        });

        $("#tgl_masuk").on('change', function() {
            hitungLOS();
        });

        $("#tgl_pulang").on('change', function() {
            hitungLOS();
        });


        //endregion

        $("#save-klaim").on('click', function() {
            $('#formKlaim').find(':disabled').prop('disabled', false);
            let params = $('#formKlaim').serialize();

            $.ajax({
                url: BASE_URL + 'casemixinacbgs/save',
                type: 'POST',
                data: {
                    'params': params,
                    // 'diagnosa_idrg': diagnosa_idrg,
                    // 'prosedur_idrg': prosedur_idrg,
                    // 'diagnosa_ina': diagnosa_ina,
                    // 'prosedur_ina': prosedur_ina
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    console.log(response);
                    loading_stop();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })

        });

        //region AUTOCOMPLETE

        $("#search_diag").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: BASE_URL + 'casemixinacbgs/autocomplete_diagnosa',
                    dataType: "json",
                    data: {
                        query: request
                            .term // Parameter yang dikirim ke server untuk pencarian
                    },
                    success: function(data) {
                        response(
                            data
                        ); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 2, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                var notif = '';
                if (ui.item.VALIDCODE == 0) {
                    notif = 'Tidak bisa digunakan untuk coding (header)';
                }
                if (diagnosa_idrg.length == 0) {
                    if (ui.item.ACCPDX == 'N') {
                        notif = 'Tidak bisa jadi diagnosa primer (ACCPDX=N)';
                    }
                    if (ui.item.ASTERISK == '1') {
                        notif = 'Tidak bisa jadi diagnosa primer (ASTERISK)';
                    }
                }
                if (notif != '') {
                    toastr.error(notif);
                } else {
                    diagnosa_idrg.push({
                        value: ui.item.value,
                        desc: ui.item.desc,
                        ACCPDX: ui.item.ACCPDX,
                        ASTERISK: ui.item.ASTERISK
                    });
                    listDiagIDRG();
                    $("#search_diag").val('');
                }
                return false;
            }
        }).autocomplete("instance")._renderItem = function(ul, item) {
            return $("<li>")
                .append("<div " + (item.VALIDCODE == '0' ? 'class="text-red"' : '') + ">" + item.label + "</div>")
                .appendTo(ul);
        };

        $("#search_pros").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: BASE_URL + 'casemixinacbgs/autocomplete_prosedur',
                    dataType: "json",
                    data: {
                        query: request
                            .term // Parameter yang dikirim ke server untuk pencarian
                    },
                    success: function(data) {
                        response(
                            data
                        ); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 2, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                var notif = '';
                if (ui.item.VALIDCODE == 0) {
                    toastr.error('Tidak bisa digunakan untuk coding (header)');
                } else {
                    prosedur_idrg.push({
                        value: ui.item.value,
                        desc: ui.item.desc,
                        ACCPDX: ui.item.ACCPDX,
                        ASTERISK: ui.item.ASTERISK,
                        multiplicity: 1
                    });
                    listProsIDRG();
                    $("#search_pros").val('');
                }
                return false;
            }
        }).autocomplete("instance")._renderItem = function(ul, item) {
            return $("<li>")
                .append("<div " + (item.VALIDCODE == '0' ? 'class="text-red"' : '') + ">" + item.label + "</div>")
                .appendTo(ul);
        };

        $("#search_diag_ina").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: BASE_URL + 'casemixinacbgs/autocomplete_diagnosa_inacbg',
                    dataType: "json",
                    data: {
                        query: request
                            .term // Parameter yang dikirim ke server untuk pencarian
                    },
                    success: function(data) {
                        response(
                            data
                        ); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 2, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                var notif = '';
                if (ui.item.VALIDCODE == 0) {
                    notif = 'Tidak bisa digunakan untuk coding (header)';
                }
                if (notif != '') {
                    toastr.error(notif);
                } else {
                    diagnosa_ina.push({
                        value: ui.item.value,
                        desc: ui.item.desc,
                        message: ''
                    });
                    listDiagIna();
                    $("#search_diag_ina").val('');
                }
                return false;
            }
        });

        $("#search_pros_ina").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: BASE_URL + 'casemixinacbgs/autocomplete_prosedur_inacbg',
                    dataType: "json",
                    data: {
                        query: request
                            .term // Parameter yang dikirim ke server untuk pencarian
                    },
                    success: function(data) {
                        response(
                            data
                        ); // Mengembalikan data ke fungsi autocomplete
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                    }
                });
            },
            minLength: 2, // Jumlah karakter minimal sebelum autocomplete dipicu
            select: function(event, ui) {
                var notif = '';
                if (ui.item.VALIDCODE == 0) {
                    notif = 'Tidak bisa digunakan untuk coding (header)';
                }
                if (notif != '') {
                    toastr.error(notif);
                } else {
                    prosedur_ina.push({
                        value: ui.item.value,
                        desc: ui.item.desc,
                        message: ''
                    });
                    listProsIna();
                    $("#search_pros_ina").val('');
                }
                return false;
            }
        });

        $("#clean_search_diag").on('click', function() {
            $("#search_diag").val("");
        });
        $("#clean_search_pros").on('click', function() {
            $("#search_pros").val("");
        });
        $("#clean_search_diag_ina").on('click', function() {
            $("#search_diag_ina").val("");
        });
        $("#clean_search_pros_ina").on('click', function() {
            $("#search_pros_ina").val("");
        });

        //endregion AUTOCOMPLETE

        $(document).on('change', '.multiplicity-class', function() {
            prosedur_idrg[$(this).data('id')].multiplicity = $(this).val();
        });

        //region PROSES GROUPING

        $('button#grouping-idrg').on('click', function() {
            $('#formKlaim').find(':disabled').prop('disabled', false);
            var formData = $('#formKlaim').serializeArray();
            var aDiag = [];
            $.each(diagnosa_idrg, function(i, v) {
                aDiag.push(v.value);
            });
            formData.push({
                name: 'diagnosa',
                value: aDiag.join('#')
            });

            var aProc = [];
            var sMulti = '';
            var sProc = '';
            //if (!empty(prosedur_idrg)) {
            $.each(prosedur_idrg, function(i, v) {
                sMulti = (v.multiplicity > 1) ? '+' + v.multiplicity : '';
                aProc.push(v.value + sMulti);
            });
            sProc = aProc.join('#');
            // }
            formData.push({
                name: 'procedure',
                value: sProc
            });

            $.ajax({
                url: BASE_URL + 'casemixinacbgs/groupingIDRG',
                type: 'POST',
                data: formData,
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    console.log(response);
                    loading_stop();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        $('button#final-idrg').on('click', function() {
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/finalIDRG',
                type: 'POST',
                data: {
                    'id_klaim': $('#id_klaim').val(),
                    'nomor_sep': $('#nomor_sep').val()
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    console.log(response);
                    loading_stop();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        $('button#edit-idrg').on('click', function() {
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/editIDRG',
                type: 'POST',
                data: {
                    'id_klaim': $('#id_klaim').val(),
                    'nomor_sep': $('#nomor_sep').val()
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    //console.log(response);
                    loading_stop();
                    location.reload();

                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        //endregion PROSES GROUPING

        //region INACBG
        $('button#import-coding').on('click', function() {
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/importCoding',
                type: 'POST',
                data: {
                    'id_klaim': $('#id_klaim').val(),
                    'nomor_sep': $('#nomor_sep').val()
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    console.log(response);
                    var diagnosa = response.diagnosa.data.expanded;
                    var procedure = response.procedure.data.expanded;
                    var vMessage = '';

                    diagnosa_ina = [];
                    $.each(diagnosa, function(index, value) {
                        vMessage = value['metadata']['code'] != '200' ?
                            '&nbsp;<span class="badge bg-danger">' + value['metadata']['message'] + '</span>' : '';
                        diagnosa_ina.push({
                            value: value['code'],
                            desc: value['display'],
                            message: vMessage,
                        });
                    });
                    listDiagIna();

                    prosedur_ina = [];
                    $.each(procedure, function(index, value) {
                        vMessage = value['metadata']['code'] != '200' ?
                            '&nbsp;<span class="badge bg-danger">' + value['metadata']['message'] + '</span>' : '';
                        prosedur_ina.push({
                            value: value['code'],
                            desc: value['display'],
                            message: vMessage,
                        });
                    });
                    listProsIna();

                    loading_stop();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        $('button#grouping-inacbg').on('click', function() {
            $('#formKlaim').find(':disabled').prop('disabled', false);
            var formData = $('#formKlaim').serializeArray();
            var aDiag = [];
            $.each(diagnosa_ina, function(i, v) {
                aDiag.push(v.value);
            });
            formData.push({
                name: 'diagnosa_ina',
                value: aDiag.join('#')
            });

            var aProc = [];
            var sProc = '';
            //if (!empty(prosedur_ina)) {
            $.each(prosedur_ina, function(i, v) {
                aProc.push(v.value);
            });
            sProc = aProc.join('#');
            // }
            formData.push({
                name: 'procedure_ina',
                value: sProc
            });
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/groupingINACBG',
                type: 'POST',
                data: formData,
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    //console.log(response);
                    loading_stop();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        $('button#grouping-inacbg2').on('click', function() {
            $('#formKlaim').find(':disabled').prop('disabled', false);
            var formData = $('#formKlaim').serialize() + '&' + $('#formCMG').serialize();
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/groupingINACBG2',
                type: 'POST',
                data: formData,
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    // console.log(response);
                    loading_stop();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        $('button#final-inacbg').on('click', function() {
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/finalINACBG',
                type: 'POST',
                data: {
                    'id_klaim': $('#id_klaim').val(),
                    'nomor_sep': $('#nomor_sep').val()
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    //console.log(response);
                    loading_stop();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        $('button#edit-inacbg').on('click', function() {
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/editINACBG',
                type: 'POST',
                data: {
                    'id_klaim': $('#id_klaim').val(),
                    'nomor_sep': $('#nomor_sep').val()
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    //console.log(response);
                    loading_stop();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        //endregion

        //region CLAIM
        $('button#claim-final').on('click', function() {
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/claimFinal',
                type: 'POST',
                data: {
                    'id_klaim': $('#id_klaim').val(),
                    'nomor_sep': $('#nomor_sep').val(),
                    'coder_nik': $('#coder_nik').val()
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    //console.log(response);
                    loading_stop();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        $('button#edit-claim').on('click', function() {
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/editClaim',
                type: 'POST',
                data: {
                    'id_klaim': $('#id_klaim').val(),
                    'nomor_sep': $('#nomor_sep').val(),
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    //console.log(response);
                    loading_stop();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        $('button#send-claim').on('click', function() {
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/sendClaim',
                type: 'POST',
                data: {
                    'id_klaim': $('#id_klaim').val(),
                    'nomor_sep': $('#nomor_sep').val()
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    //console.log(response);
                    loading_stop();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        $(document).on('click', '#delete-claim', function(e) {
            if (confirm('Apakah anda yakin Delete / Hapus Data Klaim ?')) {
                $.ajax({
                    url: BASE_URL + 'casemixinacbgs/deleteClaim',
                    type: 'POST',
                    data: {
                        'id_klaim': $('#id_klaim').val(),
                        'nomor_sep': $('#nomor_sep').val(),
                        'coder_nik': $('#coder_nik').val()
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        loading_start();
                    },
                    success: function(response) {
                        //console.log(response);
                        loading_stop();
                        location.reload();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                    },
                })
            }
        });
        //endregion CLAIM

        $('.btn-validasi-sitb').on('click', function() {
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/validasiSITB',
                type: 'POST',
                data: {
                    'id_klaim': $('#id_klaim').val(),
                    'nomor_sep': $('#nomor_sep').val(),
                    'nomor_sitb': $('#no_sitb').val()
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(r) {
                    console.log(r);
                    loading_stop();
                    //location.reload();
                    var color_tb = r.response.status == 'VALID' ? 'success' : 'danger';
                    $('#msg-tb').html('<span class="text-danger">' + r.response.detail + '</span>');
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        //region UPLOAD

        $(function() {
            bsCustomFileInput.init();
        });

        function listUpload() {
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/listUpload?id=' + $('#id_klaim').val(),
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    //console.log(data);
                    var vhtml = '';
                    if ($.trim(data)) {
                        $.each(data, function(index, item) {
                            vhtml += '<tr><td>' + item.nomor + '</td>' +
                                '<td>' + item.CREATED_DATE + '</td>' +
                                '<td>' + item.JUDUL + '</td>' +
                                '<td>' + item.FILENAME + '</td>' +
                                '<td>' + item.SEQUENCE + '</td>' +
                                '<td>' + item.status_download + '</td>' +
                                '<td>' + item.nama + '</td>' +
                                '<td>' + item.action + '</td><tr>';
                        });
                        $('#merge-file').show();
                    } else {
                        $('#merge-file').hide();
                    }
                    $('#tbody-upload').html(vhtml);
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        }
        listUpload();

        $('form#formUpload').validate({
            submitHandler: function(form) {
                var formData = new FormData(
                    $('form#formUpload')[0]);
                //$('#msg-upload').hide();
                $('#p-upload').show();
                $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener('progress', function(e) {
                            if (e.lengthComputable) {
                                // console.log('Bytes Loaded : ' + e.loaded);
                                // console.log('Total Size : ' + e.total);
                                // console.log('Persen : ' + (e.loaded / e.total));
                                var percent = Math.round((e.loaded / e.total) * 100);
                                $('#pbar-upload').attr('aria-valuenow', percent).css('width', percent + '%').text(percent + '%');
                            }
                        });
                        return xhr;
                    },
                    type: 'POST',
                    url: '<?= base_url("casemixinacbgs/uploadFile") ?>',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        /*\$('form#form_upload')[0].reset();*/
                        $('#p-upload').hide();
                        //$('#msg-upload').show();
                        //console.log(response);
                        //$('#msg-upload').text(response.message);
                        //location.reload();
                        $('#modal-upload').modal('hide');
                        listUpload();
                    }
                });
                return false;
            }
        });

        $(document).on('click', '.preview-upload', function(e) {
            var PATH_PREVIEW = $(this).data('path');
            var TIPE = 'pdf'; //$(this).data('tipe');

            $('#modal-preview').modal('show');
            // $('#img-preview').hide();
            //$('#embed-preview-pdf').hide();

            //if (TIPE == 'pdf') {
            let PATH_PREVIEW_PDF = BASE_URL + 'casemixinacbgs/previewUpload?path=' + PATH_PREVIEW;
            $('#embed-preview-pdf').attr('src', PATH_PREVIEW_PDF);
            // $('#embed-preview-pdf').show();
            // } else {
            //     $('#img-preview').attr('src', URL_PREVIEW);
            //     $('#img-preview').show();
            // }

            return false;
        })

        $(document).on('click', '#tambah-upload', function(e) {
            $('#up_id').val('');
            $('#up_title').val('');
            $('#up_urut').val('');
            $('#div-browse-file').show();
            $('#simpan-upload').show();
            $('#update-upload').hide();
        });

        $(document).on('click', '.edit-upload', function(e) {
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            var urut = $(this).data('urut');

            $('#modal-upload').modal('show');
            $('#up_id').val(id);
            $('#up_title').val(nama);
            $('#up_urut').val(urut);
            $('#div-browse-file').hide();
            $('#update-upload').show();
            $('#simpan-upload').hide();
        });

        $(document).on('click', '#update-upload', function(e) {
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/updateUpload',
                type: 'POST',
                data: {
                    'id': $('#up_id').val(),
                    'nama': $('#up_title').val(),
                    'urut': $('#up_urut').val()
                },
                dataType: 'json',
                beforeSend: function() {
                    loading_start();
                },
                success: function(response) {
                    //console.log(response);
                    loading_stop();
                    //location.reload();
                    listUpload();
                    $('#modal-upload').modal('hide');
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })
        });

        $(document).on('click', '.delete-upload', function() {

            if (confirm('Apakah anda yakin menghapus file ' + $(this).data('nama') + ' ?')) {
                $.ajax({
                    url: BASE_URL + 'casemixinacbgs/deleteUpload',
                    type: 'POST',
                    data: {
                        'id': $(this).data('id')
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        loading_start();
                    },
                    success: function(response) {
                        //console.log(response);
                        loading_stop();
                        //location.reload();
                        listUpload();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                    },
                })
            }
        });

        $(document).on('click', '.download-file', function() {
            window.location.href = BASE_URL + 'casemixinacbgs/downloadFile?id=' + $(this).data('id');
            listUpload();
        });

        $(document).on('click', '#upload-eklaim', function(e) {
            if (confirm('Apakah anda yakin Upload EKlaim ?')) {
                $.ajax({
                    url: BASE_URL + 'casemixinacbgs/uploadEKlaim',
                    type: 'POST',
                    data: $("#formUpload").serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        loading_start();
                    },
                    success: function(response) {
                        //console.log(response);
                        loading_stop();
                        //location.reload();
                        listUpload();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                    },
                })
            }
        });

        $(document).on('click', '#merge-file', function(e) {
            if (confirm('Apakah anda yakin proses Merger File ?')) {
                $.ajax({
                    url: BASE_URL + 'casemixinacbgs/mergeFile?id=' + $('#id_klaim').val(),
                    type: 'GET',
                    dataType: 'json',
                    beforeSend: function() {
                        loading_start();
                    },
                    success: function(response) {
                        //console.log(response);
                        loading_stop();
                        //location.reload();
                        listUpload();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                    },
                })
            }
        });

        //endregion UPLOAD

        $(document).on('click', '#dd-print', function(e) { // 13-01-2026
            $.ajax({
                url: BASE_URL + 'casemixinacbgs/listPrint?idx=' + $('#id_daftar').val(),
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    console.log(response);
                    $.each(response, function(index, value) {
                        if (value[0] == 'LABORAT') {
                            $('#list-print').append('<a class="dropdown-item" href="' + BASE_URL + 'laboratorium/hasillab?s=' + value[3] + '&idp=' + $('#id_pasien').val() + '&idx=' + $('#id_daftar').val() + '&khash=' + value[1] + '" target="_blank">Form Hasil Laboratorium</a>');
                            $('#list-print').append('<a class="dropdown-item" href="' + BASE_URL + 'prints/print_hasillab?idt=' + value[2] + '&idp=' + $('#id_pasien').val() + '&idx=' + $('#id_daftar').val() + '&print=ok" target="_blank">Print Hasil Laboratorium</a>');
                            // rawatjalan/order_lab_print?idp=' + $('#id_pasien').val() + '&idx=' + $('#id_daftar').val() + '&khash=' + value[1] + '&print=ok" target="_blank">Laboratorium</a>');
                        } else if (value[0] == 'RADIOLOGI') {
                            //$('#list-print').append('<a class="dropdown-item" href="' + BASE_URL + 'rawatjalan/orderrad_print?idp=' + $('#id_pasien').val() + '&idx=' + $('#id_daftar').val() + '&khash=' + value[1] + '&print=ok" target="_blank">Radiologi</a>');
                            $('#list-print').append('<a class="dropdown-item" href="' + BASE_URL + 'radiologi/hasilrad?s=' + value[3] + '&idp=' + $('#id_pasien').val() + '&idx=' + $('#id_daftar').val() + '&khash=' + value[1] + '" target="_blank">Form Hasil Radiologi</a>');
                            $('#list-print').append('<a class="dropdown-item" href="' + BASE_URL + 'prints/print_hasil_expertise?idt=' + value[2] + '&print=ok" target="_blank">Print Expertise Radiologi</a>');
                        } else if (value[0] == 'OPERASI') {
                            var tmp_operasi = $('#jenis_rawat').val() == 1 ? 'kamaroperasi' : 'okrajal';
                            $('#list-print').append('<a class="dropdown-item" href="' + BASE_URL + tmp_operasi + '/print_laporan_operasi?idp=' + $('#id_pasien').val() + '&idx=' + $('#id_daftar').val() + '&print=ok" target="_blank">Operasi</a>');
                        }
                    });
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                },
            })

        });

        $('button#reset-tarif').on('click', function() {
            if (confirm('Apakah anda yakin reset tarif / kembalikan tarif awal ?')) {
                $.ajax({
                    url: BASE_URL + 'casemixinacbgs/fillTarif',
                    type: 'POST',
                    data: {
                        'id_daftar': $('#id_daftar').val(),
                        'no_rawat': $('#no_rawat').val()
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        loading_start();
                    },
                    success: function(response) {
                        //console.log(response);
                        var aTarif = [];
                        $.each(response, function(index, item) {
                            if (item[2] != '' && item[2] != '0') {
                                aTarif.push(item);
                            }
                        });


                        $.each(aTarif, function(index, item) {
                            for (let id of inputIds) {
                                if (id == item[1]) {
                                    document.getElementById(id).value = item[2];
                                } else {
                                    document.getElementById(id).value = 0;
                                }
                            }
                        });
                        updateTotalTarif();
                        loading_stop();

                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert("Ajax Error : " + textStatus + " , HTTP: " + errorThrown);
                    },
                })
            }
        });

        // end doc
    });
</script>
<?= $this->endSection() ?>