<table class="table table-bordered" width="100%">
    <tr class="bg-teal">
        <td width="20%">DIISI OLEH DOKTER</td>
        <td width="30%">Tanggal & Jam  : <?=text_datetime('txttgl_asesmen',$bedah['TANGGAL'] ?? date('d-m-Y h:i'),'20','required','[Tanggal Asesmen]')?> </td>
        <td>Oleh : <select name="dokter" id="dokter" class="form-control form-control-sm required">
            <?php if (!empty($bedah)) {
                if (trim($bedah['CREATED_BY'])==0 && session()->get('idprofesi')=='4') 
                    echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
                else echo '<option value="'.$bedah['CREATED_BY'].'">'.$this->simrs->get_nama_karyawan($bedah['CREATED_BY']).'</option>';
            } else {
                // if (session()->get('idprofesi')=='4') 
                    echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
                // else echo '<option value="0">Belum Ada Dokter Yang Menangani</option>';
            } ?>
        </select></td>
    </tr>
</table>
<table class="table table-bordered" width="100%">
    <tr>
        <td width="20%">Diagnosa Masuk</td>
        <td width="30%">
            <?= text_('diagnosa', '', '255', 'required', 'Diagnosa Masuk') ?>
        </td>
        <td width="20%">Asal Masuk</td>
        <td width="30%">
            <?= checkbox_('asal_masuk','',['Rawat Inap'=>'1','Dokter Prakter'=>'2','ICU'=>'2','IGD'=>'4'], 'required'); ?>
        </td>
    </tr>
    <tr>
        <td width="20%">Jenis Operasi</td>
        <td width="30%"><?= radio_keyval('jenis_op','',['Cito'=>'c','Elektif'=>'e'], 'required'); ?></td>
        <td colspan="2"></td>
    </tr>
</table>
<table class="table table-bordered" width="100%">
    <tr>
        <td colspan="4" class="bg-teal">ANAMESA & PEMERIKSAAN FISIK</td>
    </tr>
    <tr>
        <td width="20%">Riwayat Operasi</td>
        <td colspan="3">
            <textarea name="riwayat_op" id="riwayat_op" class="form-control form-control-sm required" rows="4" data-toggle="tooltip" data-placement="top" title="Riwayat Operasi" placeholder="Riwayat Operasi"><?= $bedah['RIWAYAT_OP'] ?? '' ?></textarea>
        </td>
    </tr>
    <tr>
        <td width="20%">Riwayat Pengobatan</td>
        <td colspan="3">
            <textarea name="riwayat_periksa" id="riwayat_periksa" class="form-control form-control-sm required" rows="4" data-toggle="tooltip" data-placement="top" title="Riwayat Pengobatan" placeholder="Riwayat Pengobatan"><?= $bedah['RIWAYAT_PERIKSA'] ?? '' ?></textarea>
        </td>
    </tr>
    <tr>
        <td width="20%">Riwayat Alergi</td>
        <td colspan="3"><?= radio_with_text('alergi', '', ['0'=>'Tidak', '1'=>'Ya, Bahan Alergen'], '');?></td>
    </tr>
    <tr>
        <td width="20%">Kepala Leher</td>
        <td width="30%">
            <?= radio_with_text('pemeriksaan1', '', ['0'=>'Tidak ada kelainan', '1'=>'Ada kelainan :'], '');?>
        </td>
        <td width="20%">Kardiovaskuler</td>
        <td width="30%">
            <?= radio_with_text('pemeriksaan1', '', ['0'=>'Tidak ada kelainan', '1'=>'Ada kelainan :'], '');?>
        </td>
    </tr>
    <tr>
        <td width="20%">Mulut dan Gigi</td>
        <td width="30%">
            <?= radio_with_text('pemeriksaan1', '', ['0'=>'Tidak ada kelainan', '1'=>'Ada kelainan :'], '');?>
        </td>
        <td width="20%">Genito Urinaria</td>
        <td width="30%">
            <?= radio_with_text('pemeriksaan1', '', ['0'=>'Tidak ada kelainan', '1'=>'Ada kelainan :'], '');?>
        </td>
    </tr>
    <tr>
        <td width="20%">Thorax</td>
        <td width="30%">
            <?= radio_with_text('pemeriksaan1', '', ['0'=>'Tidak ada kelainan', '1'=>'Ada kelainan :'], '');?>
        </td>
        <td width="20%">Muskuloskeletal</td>
        <td width="30%">
            <?= radio_with_text('pemeriksaan1', '', ['0'=>'Tidak ada kelainan', '1'=>'Ada kelainan :'], '');?>
        </td>
    </tr>
    <tr>
        <td width="20%">Abdomen</td>
        <td width="30%">
            <?= radio_with_text('pemeriksaan1', '', ['0'=>'Tidak ada kelainan', '1'=>'Ada kelainan :'], '');?>
        </td>
        <td width="20%">Alat Reproduksi</td>
        <td width="30%">
            <?= radio_with_text('pemeriksaan1', '', ['0'=>'Tidak ada kelainan', '1'=>'Ada kelainan :'], '');?>
        </td>
    </tr>
    <tr>
        <td width="20%">Riwayat Penyakit Terdahulu</td>
        <td width="30%">
            <?= radio_with_text('pemeriksaan1', '', ['0'=>'Tidak ada kelainan', '1'=>'Ada kelainan :'], '');?>
        </td>
        <td width="20%">Konsumsi Rokok</td>
        <td width="30%">
            <?= radio_with_text('pemeriksaan1', '', ['0'=>'Tidak konsumsi', '1'=>'Konsumsi :'], '');?>
        </td>
    </tr>
    <tr>
        <td width="20%">Penggunaan Zat Adiktif</td>
        <td width="30%">
            <?= radio_with_text('pemeriksaan1', '', ['0'=>'Tidak ada', '1'=>'Ada :'], '');?>
        </td>
        <td width="20%">Neurologi Kesadaran</td>
        <td width="30%">
            <?= checkbox_('pemeriksaan13', '', ['Baik'=>'1', 'Delirum'=>'2', 'Koma'=>'3', 'Lain-lain'=>'4']);?>
        </td>
    </tr>
    <tr>
        <td width="20%">Alat Bantu Yang Dipakai</td>
        <td width="30%">
            <?= checkbox_('pemeriksaan13', '', ['Kacamata'=>'1', 'Softlens'=>'2', 'Protese / Implat'=>'3', 'Alat bantu dengar'=>'4', 'Alat pacu jantung'=>'5', 'Gigi palsu'=>'6', 'Tidak ada'=>'7']);?>
        </td>
        <td colspan="2"></td>
    </tr>
</table>
<?php
$NYERI = '';
$SKOR_NYERI = '';
$SKALA_NYERI = '';
$FREKUENSI_NYERI = '';
$LAMA_NYERI = '';
$MENJALAR_NYERI = '';
$KUALITAS_NYERI = '';
$PEMICU_NYERI = '';
$FAKTOR_NYERI = '';
$LOKASI_NYERI = '';
include APPPATH.'Views/rajal/forms/inc.nyeri.php';
$PEMERIKSAAN_PENUNJANG = '';
$PENUNJANG_RADIOLOGI = '';
$PENUNJANG_ECG = '';
$LAIN_LAIN = '';
include APPPATH.'Views/rajal/forms/inc.perawat_penunjang_new.php'; ?>
<table class="table table-bordered" width="100%">
    <tr>
        <td width="20%">Rencana Tindakan Pembedahan</td>
        <td>
            <textarea name="rencana_tindakan" id="rencana_tindakan" class="form-control form-control-sm" rows="4" data-toggle="tooltip" data-placement="top" title="Rencana Tindakan Pembedahan" placeholder="Rencana Tindakan Pembedahan"><?= $bedah['RIWAYAT_PERIKSA'] ?? '' ?></textarea>
        </td>
    </tr>
    <tr>
        <td width="20%">Catatan Khusus Dokter</td>
        <td>
            <textarea name="catatan" id="catatan" class="form-control form-control-sm" rows="4" data-toggle="tooltip" data-placement="top" title="Catatan Khusus Dokter" placeholder="Catatan Khusus Dokter"><?= $bedah['RIWAYAT_PERIKSA'] ?? '' ?></textarea>
        </td>
    </tr>
    <tr>
        <td width="20%">Rencana Pasca Pembedahan</td>
        <td>
            <?= checkbox_text_sebutkan('rencana_pasca', '', '4', 'Rujuk ke', ['Ambulatory'=>'1', 'Rawat Inap'=>'2', 'Rawat di ICU'=>'3']);?>
        </td>
    </tr>
</table>