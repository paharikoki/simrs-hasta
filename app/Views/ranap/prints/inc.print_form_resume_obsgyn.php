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
  $WAKTU_KELAHIRAN = '';
  $SHK_SPESIMEN_DTTM = ''; 
  $SHK_AMBIL = '';
}
?>

<table class="font11" width="100%" cellpadding="2" cellspacing="0" border="1">
    <tr valign="top">
      <td width="15%">Khusus Obsgyn / Persalinan  &nbsp;  &nbsp;   </td>
      <td width="85%">
      
        <div class="fobsgyn">
          <table class="font11" width="100%" cellpadding="2" cellspacing="0" border="1">
            <tr>
              <td width="20%">Usia Kehamilan</td>
              <td width="80%"><?=@$USIA_KEHAMILAN?> minggu</td>
            
            </tr>
           <tr>
              <td>Riwayat Kehamilan Sebelumnya</td>
              <td>
                Gravida : <?=@$GRAVIDA?> &nbsp; &nbsp;
                Partus : <?=@$PARTUS?> &nbsp; &nbsp;
                Abortus : <?=@$ABORTUS?> &nbsp; &nbsp;
              
            </td>
            
            </tr>
            <tr>
              <td>Onset Kontraksi</td>
              <td><?php $array_item = ['Timbul Spontan'=>'spontan','Dengan Induksi'=>'induksi','SC Tanpa Kontraksi/Induksi'=>'non_spontan_non_induksi'];
              echo extract_radio_single_1(@$ONSET_KONTRAKSI,$array_item);
              ?></td>
            
            </tr>
             <tr>
              <td>Kelahiran</td>
              <td>
             
              Waktu Kelahiran : <?=@$WAKTU_KELAHIRAN?> <br>
                Cara Kelahiran :
               <?php $array_item = ['Vaginal'=>'vaginal','Sectio Caesarean'=>'sc'];
              echo extract_radio_single_1(@$CARA_KELAHIRAN,$array_item);

              ?> </td>
            
            </tr>
            <tr>
              <td>Letak / Presentasi</td>
              <td><?php $array_item = ['Kepala'=>'kepala','Sungsang'=>'sungsang','Lintang/Oblique'=>'lintang'];
              echo extract_radio_single_1(@$LETAK_PRESENTASI,$array_item);
              ?></td>
            
            </tr>
            <tr>
              <td>Kondisi</td>
              <td><?php $array_item = ['Hidup'=>'livebirth','Meninggal'=>'stillbirth'];
              echo extract_radio_single_1(@$KONDISI,$array_item); ?></td>
            
            </tr>
            <tr>
              <td>Spesimen SHK</td>
              <td>
               <?php
                  $array_item = ['Diambil'=>'ya','Tidak Diambil'=>'tidak'];
                  echo extract_radio_single_1(@$SHK_AMBIL,$array_item); 
               ?>
             
                  <?php 
                  if (@$SHK_AMBIL == 'ya') :
                  echo 'Lokasi Pengambilan : ';
                  $array_item = ['Tumit'=>'tumit','Vena'=>'vena'];
                  echo extract_radio_single_1(@$SHK_LOKASI,$array_item).' &nbsp; &nbsp; '; 
                  echo 'Waktu Pengambilan : ';
                  echo @$SHK_SPESIMEN_DTTM;
                 
                  endif;
                   echo '<br>';
                  ?>
               
                  <?php  
                  if (@$SHK_AMBIL == 'tidak') :
                  echo 'Alasan tidak diambil : ';
                  $array_item = ['Tidak dapat dilakukan'=>'tidak-dapat','Akses Sulit'=>'akses-sulit'];
                  echo extract_radio_single_1(@$SHK_ALASAN,$array_item); 
                  endif;
                  ?>
                  
             </td>
            
            </tr>
          </table>
        </div>  
      </td>
    </tr>
</table>