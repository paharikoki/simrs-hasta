<?php
$q = $this->db->query("select a.*,b.NAMA as nama_poly from t_konsul_ranap  a 
left join m_poly b on a.IDRUANG=b.ID
where a.IDXDAFTAR='".$idxdaftar."' and a.JENIS_LAYANAN='2' and a.STATUSID=1  order by a.CREATED_DATE DESC,a.ID DESC");
$total = $q->getNumRows();
?>
<table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">
  <tbody>
    <tr>
      <td width="20%"><strong>Konsultasi Dokter</strong></td>
      <td width="80%"><?php
      if ($total > 0 ) {
        echo 'Ada';
      } else { echo 'Tidak Ada'; }
      ?></td>
    </tr>
  </tbody>
</table>
				
<?php if ($total > 0 ) {	?>	
 <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">

  <thead>
  <tr>

<th width="3%"> No </th>
<th width="10%"> Tgl Konsul </th>
<th width="10%">Ruang/Nott</th>
<th width="10%">PPA  </th>
<th width="10%">Kepada</th>
<th width="30%">S-B-A-R </th>
<th width="20%"> Jawaban</th>
<th width="17%"> Verif Jawaban</th>

</tr>
    </thead>
    <tbody>
<?php
$no =1;
foreach ($q->getResultArray() as $row) :
?>
<tr valign="top">
<td> <?=$no?></td>
<td> <?=$row['TANGGAL']?></td>
<td> <?=$row['nam_poly']?> </td>
<td> 
<?php 
echo $this->simrs->get_nama_karyawan($row['CREATED_BY']);
?>
     
  </td>
<td>
  
 <?php
 echo $this->simrs->get_nama_karyawan($row['KDDOKTER']);
?>
</td>
<td><?=$row['SITUATION']?>
</td>
<td>
<?=$row['JAWABAN']?><br>
<? if (trim($row['TAMBAHAN_JAWABAN'])!='') : ?>
<strong>Tambahan Catatan :</strong><br>
<?=$row['TAMBAHAN_JAWABAN']?>
<? endif; ?>
</td>
<td>
<?php
if ($row['TGL_JAWAB']!=''):

			echo 'Telah dijawab dan diperiksa kebenarannya oleh';
		echo $this->simrs->dsp_ttd_large($row['JAWAB_NIP']);
		echo dateformatindo($row['TGL_JAWAB']);
	endif;
?>
</td>
</tr>
<? 
$no++;
endforeach;
?>
</tbody>

</table>
<?php } ?>