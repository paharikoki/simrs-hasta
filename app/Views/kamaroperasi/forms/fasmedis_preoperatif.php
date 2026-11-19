<table class="table table-bordered" width="100%">
    <tr class="bg-teal">
        <td width="15%">DIISI OLEH DOKTER</td>
        <td width="35%">Tanggal & Jam  : <?=text_datetime('txttgl_asesmen',$bedah['TANGGAL'] ?? date('d-m-Y h:i'),'20','required','[Tanggal Asesmen]')?> </td>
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

    </tr>
</table>
<table class="table table-bordered" width="100%">
    <tr>
        <td width="15%">
            Diagnosa Masuk
        </td>
        <td width="35%">
            <?= text_('diagnosa', '', '255', 'required', '[Diagnosa Masuk]') ?>
        </td>
        <td width="15%">
            Asal Masuk
        </td>
        <td width="35%">
            <?= radio_keyval('seljenis','',['Cito'=>'c','Elektif'=>'e'], 'required'); ?>
        </td>
    </tr>
    <tr>
        <td width="15%">
            Diagnosa Masuk
        </td>
        <td width="35%">
            <?= text_('diagnosa', '', '255', 'required', '[Diagnosa Masuk]') ?>
        </td>
        <td width="15%">
            Jenis Operasi
        </td>
        <td width="35%">
            <?= radio_keyval('seljenis','',['Cito'=>'c','Elektif'=>'e'], 'required'); ?>
        </td>
    </tr>
</table>