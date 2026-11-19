<?php
$qot = $this->mrajal->qriwayat_okupasi_terapi($idp);
if ($qot->getNumRows() > 0 ) {
 $no=1;
?>

<h5>Okupasi Terapi</h5>
<table width="100%" class="table table-bordered table-hover table-striped" id="data_ot">
    <thead>
        <tr class="bg-teal">
            <th width="5%">No.</th>
            <th width="7%">Tanggal</th>
            <th width="8%">Klinik / Ruang</th>
            <th width="10%">Pemeriksa</th>
            <th width="15%">Subyektif</th>
            <th width="15%">Obyektif</th>
            <th width="20%">Asesmen</th>
            <th width="20%">Planning</th>
        </tr>
    </thead>   
    <tbody>
        <?php   foreach ($qot->getResultArray() as $rot) { 
             $kasus_bl = ($rot['KASUS_BL']=='1')?'<span class="badge bg-green">Kasus Baru</span>':'<span class="badge bg-gray">Kasus Lama</span>';?>
        <tr>
            <td><?=$no?></td>
            <td><?=dateformatindo($rot['JAM_MULAI'],71)?>
          
            </td>
            <td><?=$rot['nama_kamar']?>  <?=$kasus_bl?>
               <a href="<?=base_url()?>rawatjalan/print_okupasi_dewasa?idp=<?=$rot['IDXPASIEN']?>&idx=<?=$rot['IDXDAFTAR']?>" class="btn btn-sm btn-info" target="_blank">Detail</a>

            </td>
            <td><?=$this->simrs->get_nama_karyawan($rot['CREATED_BY'])?></td>
            <td><strong>Keluhan Utama:</strong> <?=$rot['KELUHAN_UTAMA']?>   <br>
            <button type="button" name="btncopy_ot" id="btncopy_ot" 
          data-keluhan="<?=$rot['KELUHAN_UTAMA']?>"  data-td="<?=$rot['TEKANAN_DARAH']?>" data-td1="<?=$rot['TEKANAN_DARAH_DIASTOLE']?>" data-nadi="<?=$rot['NADI']?>"  
          data-suhu="<?=$rot['SUHU']?>"  data-diag="<?=$rot['DIAGNOSA_TERAPI']?>" data-rencana="<?=$rot['RENCANA_INTERVENSI']?>" 
          data-intervensi="<?=$rot['INTERVENSI']?>"  data-adl="<?=$rot['OPA_1']?>" data-productivity="<?=$rot['OPA_2']?>" data-leisure="<?=$rot['OPA_3']?>" class="btn btn-sm btn-default"> <i class="fa fa-copy"></i> Salin ke Form Okupasi Terapi </button></td>
            <td><strong>TD:</strong>  <?=$rot['TEKANAN_DARAH']?> / <?=$rot['TEKANAN_DARAH_DIASTOLE']?> mmHg <br>
           <strong>Nadi:</strong>  <?=$rot['NADI']?>  x/menit <br>
           <strong>Suhu:</strong>  <?=$rot['SUHU']?>  <sup>o</sup>C <br>
           <strong>ADL:</strong>  <?=$rot['OPA_1']?> <br>
           <strong>Productivity:</strong>  <?=$rot['OPA_2']?> <br>
           <strong>Leisure:</strong>  <?=$rot['OPA_3']?> <br>
            </td>
            <td><strong>Diagnosa Terapi :</strong> <?=$rot['DIAGNOSA_TERAPI']?></td>
            <td><strong>Rencana Terapi :</strong> <?=$rot['RENCANA_INTERVENSI']?><br>
            <strong>Intervensi :</strong> <?=$rot['INTERVENSI']?>
            </td>
        </tr>
        <?php $no++; } ?>
    </tbody>
</table>
<p>&nbsp;</p>

<?php } ?>