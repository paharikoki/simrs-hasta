<table class="table table-bordered" width="100%">
    <tr class="bg-teal">
        <td width="15%">DIISI OLEH DOKTER</td>
        <td width="35%">Tanggal & Jam  : <?=text_datetime('txttgl_asesmen',$induksi['TANGGAL'] ?? date('d-m-Y h:i'),'20','required','[Tanggal Asesmen]')?> </td>
        <td>Oleh : <select name="dokter" id="dokter" class="form-control form-control-sm required">
            <?php if (!empty($induksi)) {
                if (trim($induksi['CREATED_BY'])==0 && session()->get('idprofesi')=='4') 
                    echo '<option value="'.session()->get('idp').'">'.$this->simrs->get_nama_karyawan(session()->get('idp')).'</option>';
                else echo '<option value="'.$induksi['CREATED_BY'].'">'.$this->simrs->get_nama_karyawan($induksi['CREATED_BY']).'</option>';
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
        <td width="15%">
            <strong>B1 :</strong>
            <ul style="margin-left: 20px;">
                <li>Batuk</li>
                <li>Pilek</li>
                <li>Sesak</li>
                <li>Ronchi / Wheezing</li>
                <li>RR</li>
            </ul>
        </td>
        <td width="35%">
            <textarea name="b1" id="b1" class="form-control form-control-sm required" rows="4" induksi-toggle="tooltip" induksi-placement="top" title="Hasil Observasi" placeholder="Hasil Observasi"><?= $induksi['B1'] ?? '' ?></textarea>
        </td>
        <td width="15%">
            <strong>B2 :</strong>
            <ul style="margin-left: 20px;">
                <li>Tensi</li>
                <li>Nadi</li>
                <li>Perfusi</li>
            </ul>
        </td>
        <td width="35%">
            <textarea name="b2" id="b2" class="form-control form-control-sm required" rows="4" induksi-toggle="tooltip" induksi-placement="top" title="Hasil Observasi" placeholder="Hasil Observasi"><?= $induksi['B2'] ?? '' ?></textarea>
        </td>
    </tr>
    <tr>
        <td width="15%">
            <strong>B3 :</strong>
            <ul style="margin-left: 20px;">
                <li>GCS</li>
                <li>Status Mental</li>
            </ul>
        </td>
        <td width="35%">
            <textarea name="b3" id="b3" class="form-control form-control-sm required" rows="4" induksi-toggle="tooltip" induksi-placement="top" title="Hasil Observasi" placeholder="Hasil Observasi"><?= $induksi['B3'] ?? '' ?></textarea>
        </td>
        <td width="15%">
            <strong>B4 :</strong>
            <ul style="margin-left: 20px;">
                <li>Produksi Urine</li>
                <li>Warna</li>
            </ul>
        </td>
        <td width="35%">
            <textarea name="b4" id="b4" class="form-control form-control-sm required" rows="4" induksi-toggle="tooltip" induksi-placement="top" title="Hasil Observasi" placeholder="Hasil Observasi"><?= $induksi['B4'] ?? '' ?></textarea>
        </td>
    </tr>
    <tr>
        <td width="15%">
            <strong>B5 :</strong>
            <ul style="margin-left: 20px;">
                <li>Puasa</li>
                <li>Lavement</li>
            </ul>
        </td>
        <td width="35%">
            <textarea name="b5" id="b5" class="form-control form-control-sm required" rows="4" induksi-toggle="tooltip" induksi-placement="top" title="Hasil Observasi" placeholder="Hasil Observasi"><?= $induksi['B5'] ?? '' ?></textarea>
        </td>
        <td width="15%">
            <strong>Layak Induksi :</strong>
        </td>
        <td width="35%">
            <?= radio_ya_tidak_1('layak', $induksi['LAYAK_INDUKSI'] ?? '', 1) ?> <br>
            <textarea name="catatan_layak" id="catatan_layak" class="form-control form-control-sm" title="Catatan" placeholder="Catatan"><?= $induksi['CATATAN_LAYAK'] ?? '' ?></textarea>
        </td>
    </tr>
</table>