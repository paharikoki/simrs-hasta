<?php
$qgizi = $this->mrajal->riwayat_pasien_gizi($idp);
if ($qgizi->getNumRows() > 0 ) {
$j=1;
?>
<h5>Riwayat Pemeriksaan Gizi</h5>
  <table id="data_bidan" border="1" width="100%" class="table table-bordered table-responsive table-hover table-striped" width="98%">
      
      <thead  valign="top">
        <tr class="bg-teal">
          <th width="2%">NO</th>
          <th width="10%">Tanggal &amp; Jam</th>
          <th width="20%">Klinik</th>
          <th width="20%">Ahli Gizi</th>
          <th width="5%">Kasus B/L</th>
          <th width="20%">Antropometri</th>
          <th width="20%">Klinis</th>
          <th width="20%">Diagnosa</th>
          <th width="13%">Rencana Intervensi</th>
        </tr>
      </thead>
      <tbody>  
      <?php
         
          foreach ($qgizi->getResultArray() as $rgizi) {
          $kasus_bl = ($rgizi['KASUS_BL']=='1')?'Baru':'Lama';
        ?> 
    
        <tr class="bg_cyan">
          <td><?=$j?></td>
          <td><?=$rgizi['JAM_MULAI']?></td>
          <td>Gizi</td>
          <td><?=$this->simrs->get_nama_karyawan($rgizi['CREATED_BY'])?></td>
          <td><?=$kasus_bl?></td>
          <td><strong>BB saat ini:</strong> <?=$rgizi['BB']?> Kg <br>
          <strong>BBI:</strong> <?=$rgizi['BBI']?> Kg <br>
          <strong>TB:</strong> <?=$rgizi['TB']?> Cm <br>
          <strong>LLA:</strong> <?=$rgizi['LLA']?> <br>
          <strong>Status Gizi:</strong> <?=$rgizi['STATUS_GIZI']?> 
            </td>
          <td> <strong>Keluhan Utama :</strong> <?=$rgizi['KELUHAN_UTAMA']?> <br>
          <strong>Riwayat Penyakit :</strong> <?=$rgizi['RIWAYAT_PENYAKIT']?></td>
          <td>  <?php
          echo '<strong>Medis :</strong> '.$rgizi['DIAGNOSA'].'<br>';
          echo '<strong>Gizi : </strong>'.$rgizi['DIAGNOSIS_GIZI'];
          ?>
        
        </td>
          <td>
            <strong>Tujuan Diet  :</strong> <?=$rgizi['TUJUAN_DIET']?> <br>
            <strong>Rencana Terapi :</strong><?=$rgizi['RENCANA_TERAPI']?></td>
        </tr>
        <?php
          $j++; }
        ?>  
      
      </tbody>
  </table>
  <?php
  }
  ?>