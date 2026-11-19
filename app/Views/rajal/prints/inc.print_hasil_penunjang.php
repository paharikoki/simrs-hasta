<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td colspan="2" class="bold">PEMERIKSAAN PENUNJANG</td>
  </tr>
  <tr>
    <td width="20%">Laboratorium <br>
     <?=$this->simrs->button_hasil_lab($idxpasien,$idxdaftar,'1')?><br>
			</td>
    <td width="80%"><?php
    echo $PENUNJANG_LAB;
    ?></td>
  </tr>
  <tr>
    <td width="20%">Radiologi<br>
     </td>
    <td><?php
    echo $PENUNJANG_RADIOLOGI;
    ?></td>
  </tr>
  <tr>
    <td width="20%">ECG <br>
    </td>
    <td><?php
    echo $PENUNJANG_ECG;
    ?></td>
  </tr>
  <tr>
    <td width="20%">Lain-lain <br><?=$this->simrs->button_hasil_penunjang_lain($idxpasien,$idxdaftar,'1')?></td>
    <td><?php
    echo $PENUNJANG_LAIN;
    ?></td>
  </tr>
</table>