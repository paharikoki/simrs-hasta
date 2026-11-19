<?php
$pengkajian_akhir_kehidupan = [
  ['label' => '1) Manajemen gejala dan respons pasien', 'field' => 'KEADAAN_UMUM', 'name' => 'txtkeadaan_umum', 'options' => ['Tidak ada gejala', 'Nyeri ringan', 'Nyeri sedang', 'Nyeri berat', 'Mual', 'Muntah', 'Sesak napas ringan', 'Sesak napas berat']],
  ['label' => '2) Faktor yang memperparah gejala fisik', 'field' => 'PERFUSI', 'name' => 'txtperfusi', 'options' => ['Kurang ventilasi', 'Suhu tidak mendukung', 'Infeksi aktif', 'Gangguan metabolik', 'Gangguan emosional pasien']],
  ['label' => '3) Orientasi spiritual pasien dan keluarga', 'field' => 'POLA_NAFAS', 'name' => 'txtpola_nafas', 'options' => ['Tidak diketahui', 'Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Lainnya', 'Tidak tergabung agama']],
  ['label' => '4) Keprihatinan spiritual pasien dan keluarga', 'field' => 'KONDISI_LAIN', 'name' => 'txtkondisi_lain', 'options' => ['Aktif dalam kelompok agama', 'Tidak aktif dalam kelompok agama', 'Putus asa', 'Rasa bersalah', 'Ketakutan akan kematian', 'Keinginan rekonsiliasi', 'Tidak ada keluhan', 'Pasien tidak bisa diajak bicara']],
  ['label' => '5) Status psikososial pasien dan keluarga', 'field' => 'ALAT_BANTU', 'name' => 'txtalat_bantu', 'options' => ['Hubungan keluarga harmonis', 'Hubungan keluarga tidak harmonis', 'Tinggal dengan keluarga', 'Tinggal sendirian', 'Tempat tinggal layak', 'Tempat tinggal tidak layak', 'Ada dukungan emosional', 'Tidak ada dukungan emosional', 'Coping adaptif', 'Coping maladaptif']],
  ['label' => '6) Kebutuhan bantuan atau penundaan layanan', 'field' => 'KONDISI_PSIKOLOGIS', 'name' => 'txtkondisi_psikologis', 'options' => ['Menerima penyakit', 'Menolak penyakit', 'Marah', 'Pasrah', 'Bantuan keuangan', 'Bantuan logistik', 'Penundaan pulang', 'Tidak perlu bantuan', 'Keluarga belum siap']],
  ['label' => '7) Kebutuhan alternatif atau tingkat layanan', 'field' => 'PENERIMAAN_KONDISI', 'name' => 'txtpenerimaan_kondisi', 'options' => ['Konsul paliatif', 'Layanan psikologi', 'Pindah ke ruang intensif', 'Rujukan hospice']],
  ['label' => '8) Faktor risiko bagi yang ditinggalkan', 'field' => 'PSIKOLOGIS_KELUARGA', 'name' => 'txtpsikologis_keluarga', 'options' => ['Tidak ada perubahan', 'Gangguan emosi', 'Riwayat gangguan psikologis', 'Tidak ada dukungan sosial', 'Risiko duka patologis', 'Dukungan spiritual/sosial kuat']],
  ['label' => '9) Keterlibatan dalam pengambilan keputusan', 'field' => 'HUBUNGAN_KELUARGA', 'name' => 'txthubungan_keluarga', 'options' => ['Pasien sadar dan terlibat', 'Keluarga sebagai wakil', 'Tidak ada kesepakatan', 'Persetujuan tertulis', 'Belum dilakukan diskusi']],
];
?>
<style>
  .akhir-kehidupan-options {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 2px 12px;
  }
  .akhir-kehidupan-options > label {
    margin-bottom: 0;
    font-weight: normal;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  @media (max-width: 992px) {
    .akhir-kehidupan-options { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
</style>
<table class="table table-bordered table-hover" width="100%">
  <thead>
    <tr class="bg-teal"><th colspan="2">TANGGAL & PUPIL</th></tr>
  </thead>
  <tbody>
  <tr>
    <td width="15%">Tanggal</td>
    <td width="35%"><?=text_datetime('txttanggal',@$TGL_INPUT,'20','required','[Tanggal]')?></td>
  </tr>
  <tr>
    <td width="15%">Pupil</td>
    <td width="35%"><?php
    $array_item = [ 'Isokor' => '1', 'Anisokor' => '2', 'Midriasis' => '3', 'Miosis' => '4' ];
    echo checkbox_lain( 'selpupil', @$PUPIL, $array_item, '100', 'required', '20' );
    ?></td>
  </tr>
  </tbody>
</table>
<table class="table table-bordered table-hover" width="100%">
  <thead>
    <tr class="bg-teal"><th colspan="2">TANDA-TANDA VITAL</th></tr>
  </thead>
  <tbody>
  <tr>
    <td width="15%">Tanda-tanda Vital</td>
    <td><table width="100%">
        <tr class="border-bottom">
          <td width="15%">Tekanan Darah</td>
          <td width="30%"><?php
			    echo text_awalan_satuan('txttekanan_darah',@$TENSI,'5','required col-3','[Tekanan Darah Sistole]','Sistole','mmHg');
          echo text_awalan_satuan('txttekanan_darah_diastole',@$TENSI_DIASTOLE,'5','required col-3','[Tekanan Darah Diastole]','Diastole','mmHg');
		      ?>
        </td>
          <td width="15%">Nadi</td>
          <td width="30%"><?php
         
          echo text_number_satuan('txtnadi',@$NADI,'5','required col-3','[Nadi]','x/menit');
					$array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
          echo radio_keyval( 'selnadi_note', @$NADI_NOTE, $array_item, '');
          ?>
           </td>
        </tr>
        <tr>
          <td>RR</td>
          <td><?php
          echo text_number_satuan('txtrr',@$RR,'5','required col-3','[RR]','x/menit');
          ?>
           
            </td>
          <td>Suhu </td>
          <td><?php
          echo text_number_satuan('txtsuhu',@$SUHU,'5','required col-3','[Suhu]','<sup style="margin-top:0.7em">o</sup>C');
          ?>   </td>
        </tr>
     
        <tr>
          <td>SpO2</td>
          <td><?php
          echo text_number_satuan('txtspo2',@$SPO2,'5','required col-3','[SpO2]',' % ');
          ?> </td>
          <td></td>
          <td>
           </td>
        </tr>
      </table></td>
  </tr>
  </tbody>
</table>
<table class="table table-bordered table-hover" width="100%">
  <thead>
    <tr class="bg-teal"><th colspan="2">TABEL PENGKAJIAN MENJELANG AKHIR KEHIDUPAN</th></tr>
    <tr><th width="30%">Aspek Pengkajian</th><th>Pilihan (Checklist)</th></tr>
  </thead>
  <tbody>
    <?php foreach ($pengkajian_akhir_kehidupan as $item) : ?>
      <tr>
        <td><?=esc($item['label'])?></td>
        <td>
          <?php $selected = array_filter(array_map('trim', explode('|', (string) @${$item['field']}))); ?>
          <div class="akhir-kehidupan-options">
            <?php foreach ($item['options'] as $option) : ?>
              <label title="<?=esc($option)?>">
                <input type="checkbox" class="akhir-kehidupan-option" data-target="<?=$item['name']?>" value="<?=esc($option)?>" <?=in_array($option, $selected, true) ? 'checked' : ''?>> <?=esc($option)?>
              </label>
            <?php endforeach; ?>
          </div>
          <input type="hidden" id="<?=$item['name']?>" name="<?=$item['name']?>" value="<?=esc((string) @${$item['field']})?>">
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="15%">Nama Staf</td>
    <td width="35%"><?=$this->simrs->get_allperawat(@$PETUGAS_MEDIS,'1')?></td>
    <td width="15%">Profesi</td>
    <td width="35%"><?=text_('txtprofesi',@$PROFESI,'50','','[Profesi]')?></td>
  </tr>
</table>
<script>
document.querySelectorAll('.akhir-kehidupan-option').forEach(function (checkbox) {
  checkbox.addEventListener('change', function () {
    var target = document.getElementById(this.dataset.target);
    target.value = Array.from(document.querySelectorAll('.akhir-kehidupan-option[data-target="' + this.dataset.target + '"]:checked')).map(function (item) { return item.value; }).join('|');
  });
});
</script>
