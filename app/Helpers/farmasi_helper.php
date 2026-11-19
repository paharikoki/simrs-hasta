<?php

use App\Models\Table\ObatDetail;
use App\Models\Mfarmasi;



if (!function_exists('getBatchByIdObat')) {
    function getBatchByIdObat($idObat)
    {
        $obatDetailModel = new ObatDetail();

        $batchData = $obatDetailModel
            ->select('NO_BATCH, HARGA_JUAL, TGL_EXPIRED, STOK')
            ->where('IDOBAT', $idObat)
            ->findAll();

        return $batchData; // Mengembalikan array daftar batch
    }
}
if (!function_exists('farmasi_number')) {
    function farmasi_number($name, $val = '', $maxchar = '255', $addclass = '', $placeholder = '')
    {
        $var = '';
        $var .= '<input type="number" class="form-control form-control-sm" ' . $addclass . '" name="' . $name . '" placeholder="' . $placeholder . '" id="' . $name . '" maxlength="' . $maxchar . '" value="' . $val . '">';
        return $var;
    }
}

if (!function_exists('get_satuanobat')) {
    function get_satuanobat($id = '', $isrequired = 1)
    {
        $mfarmasi = new Mfarmasi();
        $output = '';
        $required = ($isrequired == 1) ? 'required' : '';
        $output .= '<select name="id_satuan"
		class="select2 ' . $required . ' form-control form-control-sm" data-toggle="tooltip"
		data-placement="top" title="Satuan">';
        $q = $mfarmasi->qsatuan_obat(0);
        $output .= '<option value="">Satuan</option>';
        foreach ($q->getResultArray() as $row) :
            $sel = ($row['ID'] == $id) ? ' selected' : '';
            $output .=  '<option value="' . $row['ID'] . '"' . $sel . '>' . $row['SATUAN'] . '</option>';
        endforeach;

        $output .= '</select>';
        return $output;
    }
}
if (!function_exists('generateKodeBatch')) {
    function generateKodeBatch($kodeObat)
    {
        // Ambil tanggal hari ini
        $today = date('Ymd'); // Format: YYYYMMDD

        // Gabungkan KODE_OBAT + Tanggal
        $kodeBatch = $kodeObat . $today;

        return $kodeBatch;
    }
}
