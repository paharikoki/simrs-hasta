<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td colspan="2" class="bold">Pemeriksaan Penunjang</td>
  </tr>
  <tr>
    <td width="20%">Laboratorium <br>
     <?=$this->simrs->button_hasil_lab($idxpasien,$idxdaftar,'1')?><br>
			<?=$this->simrs->button_hasilpa($idxpasien,$idxdaftar,'1')?><br>
		</td>
    <td width="80%"><?php
    echo $PEMERIKSAAN_PENUNJANG;
    ?></td>
  </tr>
  <tr>
    <td width="20%">Radiologi<br>
     <?=$this->simrs->button_hasil_rad($idxpasien,$idxdaftar,'1')?></td>
    <td><?php
    echo $PENUNJANG_RADIOLOGI;
    ?></td>
  </tr>
  <tr>
    <td width="20%">ECG <br>
       <?=$this->simrs->button_hasil_ecg($idxpasien,$idxdaftar,'1')?></td>
    <td><?php
    echo $PENUNJANG_ECG;
    ?></td>
  </tr>
  <tr>
    <td width="20%">Lain-lain <br><?=$this->simrs->button_hasil_penunjang_lain($idxpasien,$idxdaftar,'1')?></td>
    <td><?php
    echo $LAIN_LAIN;
    ?></td>
  </tr>
</table>