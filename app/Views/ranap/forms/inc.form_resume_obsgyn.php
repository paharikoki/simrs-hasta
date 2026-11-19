<?php

$qob = $this->db->query("select * from t_persalinan where IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."' and DELIVERY_SEQUENCE='1' and STATUSID='1'  
order by ID ASC limit 1");
  if ($qob->getNumRows()>0) {
    $rob = $qob->getRowArray();
    $ID_PERSALINAN = $rob['ID'];
    $USIA_KEHAMILAN = $rob['USIA_KEHAMILAN'];
    $GRAVIDA = $rob['GRAVIDA'];
    $PARTUS = $rob['PARTUS'];
    $ABORTUS = $rob['ABORTUS'];
    $ONSET_KONTRAKSI = $rob['ONSET_KONTRAKSI'];
    $WAKTU_KELAHIRAN = $rob['DELIVERY_DTTM'];
    $CARA_KELAHIRAN = $rob['DELIVERY_METHOD'];
    $LETAK_PRESENTASI = $rob['LETAK_JANIN'];
    $KONDISI = $rob['KONDISI'];
    $SHK_AMBIL = $rob['SHK_SPESIMEN_AMBIL'];
    $SHK_LOKASI = $rob['SHK_LOKASI'];
    $SHK_SPESIMEN_DTTM = $rob['SHK_SPESIMEN_DTTM'];
    $SHK_ALASAN = $rob['SHK_ALASAN'];

} else {
  $WAKTU_KELAHIRAN = datenow();
  $SHK_SPESIMEN_DTTM = datenow(); 
  $SHK_AMBIL = 'ya';
}
?>

<table class="table table-bordered" width="100%">
    <tr>
      <td width="15%">Khusus Obsgyn / Persalinan  &nbsp;  &nbsp;  <label class="checkbox-inline font-weight-normal">
                  <input type="checkbox" class="checkbox-2x" name="cekpersalinan" id="cekpersalinan" value="1" <?=(@$IS_PERSALINAN==1)?'checked':''?>>
                    </label>  </td>
      <td width="85%">
      
        <div class="fobsgyn">
          <table class="table table-striped table-hover table-condensed" width="100%"  id="tbl_obsgyn">
            <tr>
              <td width="20%">Usia Kehamilan</td>
              <td width="80%"><?=text_satuan('txtusia_kehamilan',@$USIA_KEHAMILAN,'5','col-4','[Usia Kehamilan]','minggu')?></td>
            
            </tr>
           <tr>
              <td>Riwayat Kehamilan Sebelumnya</td>
              <td>
              <div class="form-row">
                <div class="col-md-4">
                  <?=text_awalan_satuan('txtgravida',@$GRAVIDA,'5','col-10','[Gravida]','Gravida','')?>
                </div>
                <div class="col-md-4">  
                  <?=text_awalan_satuan('txtpartus',@$PARTUS,'5','col-10','[Partus]','Partus','')?>
                </div>
                <div class="col-md-4">
                  <?=text_awalan_satuan('txtabortus',@$ABORTUS,'5','col-10','[Abortus]','Abortus','')?>
                </div>
              </div>
            </td>
            
            </tr>
            <tr>
              <td>Onset Kontraksi</td>
              <td><?php $array_item = ['Timbul Spontan'=>'spontan','Dengan Induksi'=>'induksi','SC Tanpa Kontraksi/Induksi'=>'non_spontan_non_induksi'];
              echo select_keyval('selonset_kontraksi',@$ONSET_KONTRAKSI,$array_item,'col-6','Onset Kontraksi');
              ?></td>
            
            </tr>
             <tr>
              <td>Kelahiran</td>
              <td>
              <div class="form-row">
                <div class="col-md-6">  
              Waktu Kelahiran <?=text_datetime('txtwaktu_kelahiran',@$WAKTU_KELAHIRAN,'20','required','[Waktu Kelahiran]')?>
                </div>
                <div class="col-md-6">
              Cara Kelahiran <?php $array_item = ['Vaginal'=>'vaginal','Sectio Caesarean'=>'sc'];
              echo select_keyval('selcara_kelahiran',@$CARA_KELAHIRAN,$array_item,'col-10','Cara Kelahiran');

              ?> </div></td>
            
            </tr>
            <tr>
              <td>Letak / Presentasi</td>
              <td><?php $array_item = ['Kepala'=>'kepala','Sungsang'=>'sungsang','Lintang/Oblique'=>'lintang'];
              echo select_keyval('selletak_presentasi',@$LETAK_PRESENTASI,$array_item,'col-6','Letak / Presentasi');
              ?></td>
            
            </tr>
            <tr>
              <td>Kondisi</td>
              <td><?php $array_item = ['Hidup'=>'livebirth','Meninggal'=>'stillbirth'];
              echo select_keyval('selkondisi',@$KONDISI,$array_item,'col-6','Kondisi'); ?></td>
            
            </tr>
            <tr>
              <td>Spesimen SHK</td>
              <td>
               <?php
                  $array_item = ['Diambil'=>'ya','Tidak Diambil'=>'tidak'];
                  echo select_keyval('selshk_ambil',@$SHK_AMBIL,$array_item,'col-6 required','Spesimen SHK'); 
               ?>
              <div class="form-row" id="ya_ambil">
                <div class="col-md-6">  
                  <?php 
                  echo 'Lokasi Pengambilan ';
                  $array_item = ['Tumit'=>'tumit','Vena'=>'vena'];
                  echo select_keyval('sellokasi_ambil',@$SHK_LOKASI,$array_item,'col-10','Spesimen SHK').'</div>'; 
                  echo '<div class="col-md-6">Waktu Pengambilan ';
                  echo text_datetime('txtwaktu_ambil_shk',@$SHK_SPESIMEN_DTTM,'20','','[Waktu Pengambilan SHK]');
                  echo '</div>';
                  ?>
                </div>
                <div class="form-row" id="tidak_ambil">
                   <div class="col-md-6">  
                  <?php  echo 'Alasan tidak diambil';
                  $array_item = ['Tidak dapat dilakukan'=>'tidak-dapat','Akses Sulit'=>'akses-sulit'];
                  echo select_keyval('seltidak_ambil',@$SHK_ALASAN,$array_item,'col-10',''); 
                  ?>
                  </div>
                </div>
             </td>
            
            </tr>
          </table>
        </div>  
      </td>
    </tr>
</table>