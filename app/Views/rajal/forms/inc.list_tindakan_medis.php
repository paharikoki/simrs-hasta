<?php

$q = $this->mrajal->riwayat_tindakanmedis($idxpasien);
if ($q->getNumRows() > 0 ) {
?>
<table width="98%"  class="table table-bordered table-striped table-hover" id="tbllist"> 
<tr >
<thead class="bg-teal">
  <th width="3%">No</th>
  <th width="10%">Tgl Tindakan</th>
  <th>Nama Tindakan</th>
  <th>Grup Tindakan</th>
  <th>Klinik / Kamar</th>
  <th>Qty</th>
  <th>Status Bayar</th>
  <th>penginput</th>
</thead>
  </tr> 
  <tbody>
 
<?php
$i=1;
foreach ($q->getResultArray() as $row) {
 $bgcolor = ($row['IDXDAFTAR']==$idxdaftar)?'bg-warning':'';
 $iskonsul = in_array($row['ID_KELOMPOK'], [28]);
 if ($iskonsul && $row['KDDOKTER'] != '0') {
   $namadokter = $this->simrs->get_nama_karyawan($row['KDDOKTER']);

} else {
  $namadokter = '';
}
?>
  <tr class="<?=$bgcolor?>">
  <td><?=$i?></td>
  <td><?=$row['MULAI']?></td>
  <td><?=$row['nama_jasa']?> <?=$namadokter ?>
  <?php
// if (session()->get('idp')==$row['CREATED_BY'] && $row['IDXDAFTAR']==$idxdaftar) {
 
// echo '<a href="#" title="Batalkan Tindakan Ini" class="btn btn-sm btn-danger" id="batal_tindakan" kode="'.$row['IDXBILL'].'" namat="'.base64_encode($row['nama_jasa']).'"><i class="fa fa-times" ></i></a>';
//   }

$idklinik = 18; // Klinik Rehab Medis
$privileged = in_array(session()->get('idp'), [710,612,610]);
$kdtarif = in_array($row['IDTARIF'], [1549]);


if (
    $row['IDXDAFTAR'] == $idxdaftar
    && (
        session()->get('idp') == $row['CREATED_BY']
        || ($privileged && @$row['KDPOLY'] == $idklinik && $kdtarif)
    )
) {
    echo '<a href="#" title="Batalkan Tindakan Ini" class="btn btn-sm btn-danger" id="batal_tindakan" 
          kode="'.$row['IDXBILL'].'" 
          namat="'.base64_encode($row['nama_jasa']).'">
          <i class="fa fa-times"></i></a>';
}


?>
  </td>
  <td><?=$row['nama_kelompok_tarif']?> </td>
  <td><?php
    if ($row['JENIS_LAYANAN']=='4' && trim($row['IDRUANG'])!='') {
        $qk = $this->mapp->qkamarkelas($row['IDRUANG']);
        $rk = $qk->getResultArray();
        $nama_kamar = $rk[0]['NAMA'].'/'.$row['NOTT'];
      }  else {
        $qk = $this->mapp->qpoly($row['KDPOLY']);
        $rk = $qk->getResultArray();
        $nama_kamar = $rk[0]['NAMA'];
      }   
      echo $nama_kamar;
  ?></td>
  <td><?=$row['QTY']?></td>
   <td><?=$row['STATUS']?></td>
  <td><?=$this->simrs->get_nama_karyawan($row['CREATED_BY'])?> <br>
    <small>tgl input : <?=$row['CREATED_DATE']?></small> 
 </td>
  </tr>
  <? $i++; } ?>
  </tbody>
</table>
<?php } else { echo 'Belum Ada Tindakan Medis'; } ?>
<script>
$('a#batal_tindakan').on('click', function(event){
   event.preventDefault();
	 var kode 	= $(this).attr('kode');
	 var namat 	= $(this).attr('namat');
      open_modal('Batalkan Tindakan','<?=base_url()?>browse/batal_tindakan/'+kode+'/'+namat,'Loading..');
    });
 </script>   
