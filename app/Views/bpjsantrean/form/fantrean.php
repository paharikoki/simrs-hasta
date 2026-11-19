<?php
$output = '';
$judul = '<i class="fa fa-plus"></i> Add';  $card_element =  card_element_1();
$id = $kode = $poli = $dpjp = '';
$collapse = 'collapsed-card';
$output.='<section id="adddata" class="content">
    <div class="card '.$collapse.' card-outline card-secondary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;">'.$judul.'</a></h3>
        '.$card_element.'
    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" method="post">
    <div class="row match-height">
        <div class="col-md-2">
            ' . checkbox_1('pasienbaru', '', ['Pasien Baru' => '1'], '') . '
        </div>
    </div>
    <div class="row match-height">
        <div class="col-md-2">
            ' . text_icon('norm', '', '100', 'required', 'NORM', 'fa fa-search') .
            hidden_('idpasien', '') . '	
        </div>
        <div class="col-md-2">
            '. text_('nama', '', '255', 'required', 'Nama Pasien') .'
        </div>
        <div class="col-md-2">
            '. text_('kartu', '', '255', 'required', 'Kartu Pasien') .'
        </div>
        <div class="col-md-2">
            '. text_('nik', '', '255', 'required', 'NIK Pasien') .'
        </div>
        <div class="col-md-2">
            '. text_('hp', '', '255', 'required', 'HP Pasien') .'
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-2">
            '. text_date('tglperiksa', date('Y-m-d'), '10', 'required', 'Tanggal Periksa') .'
        </div>
        <div class="col-md-2">
            '. $this->helper->text_readonly('hari', '', '10', 'required', 'Hari') . hidden_('idhari', '') .'
        </div>
        <div class="col-md-2">
            <select id="poli" class="form-control form-control-sm select2 required"></select>
        </div>
        <div class="col-md-2">
            <select id="dpjp" class="form-control form-control-sm select2 required"></select>
        </div>
        <div class="col-md-2">
            '. text_readonly('jadwal', '', '255', 'required', 'Jadwal Dokter') . 
            hidden_('idjadwal', '') .'
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-2">
            '. $this->helper->select_keyval('jnskunjungan', '', $this->helper->jenis_kunjungan(), 'select2 required', 'Jenis Kunjungan') .'
        </div>
        <div class="col-md-4">
            '. text_('referensi', '', '255', 'required', 'No Referensi') .'
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-lg-3 col-md-3">
            ' . btn_submit_small() . '
        </div>
    </div>
    </form> 
    <div id="hasilsimpan" class="mt-1"></div>
    </div>
    </div>
</section>';
echo $output;
?>