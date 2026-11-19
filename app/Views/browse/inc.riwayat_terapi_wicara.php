<?php
$qtw = $this->mrajal->qriwayat_terapi_wicara($idp);
if ($qtw->getNumRows() > 0 ) {
 $no=1;
?>

<h5>Terapi Wicara</h5>
<table width="100%" class="table table-bordered table-hover table-striped" id="data_tw">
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
        <?php   foreach ($qtw->getResultArray() as $rtw) { 
             $kasus_bl = ($rtw['KASUS_BL']=='1')?'<span class="badge bg-green">Kasus Baru</span>':'<span class="badge bg-gray">Kasus Lama</span>';?>
        <tr>
            <td><?=$no?></td>
            <td><?=dateformatindo($rtw['JAM_MULAI'])?>
          
            </td>
            <td><?=$rtw['nama_kamar']?>  <?=$kasus_bl?>
               <a href="<?=base_url()?>rawatjalan/print_terapi_wicara?idp=<?=$rtw['IDXPASIEN']?>&idx=<?=$rtw['IDXDAFTAR']?>" class="btn btn-sm btn-info" target="_blank">Detail</a>

            </td>
            <td><?=$this->simrs->get_nama_karyawan($rtw['CREATED_BY'])?></td>
            <td><strong>Keluhan Utama:</strong> <?=$rtw['KELUHAN_UTAMA']?>   <br>
            <button type="button" name="btncopy_tw" id="btncopy_tw" 
          data-keluhan="<?=$rtw['KELUHAN_UTAMA']?>"  data-td="<?=$rtw['TEKANAN_DARAH']?>" data-td1="<?=$rtw['TEKANAN_DARAH_DIASTOLE']?>" data-nadi="<?=$rtw['NADI']?>"  
          data-suhu="<?=$rtw['SUHU']?>" data-diag="<?=$rtw['DIAGNOSA_TERAPI']?>" data-rencana="<?=$rtw['PROGRAM_TERAPI']?>" data-intervensi="<?=$rtw['INTERVENSI']?>" class="btn btn-sm btn-default"> <i class="fa fa-copy"></i> Salin ke Form Terapi Wicara </button></td>
            <td><strong>TD:</strong>  <?=$rtw['TEKANAN_DARAH']?> / <?=$rtw['TEKANAN_DARAH_DIASTOLE']?> mmHg <br>
           <strong>Nadi:</strong>  <?=$rtw['NADI']?>  x/menit <br>
           <strong>Suhu:</strong>  <?=$rtw['SUHU']?>  <sup>o</sup>C <br>
           <strong>Bahasa:</strong>  Reseptif <?=$rtw['BAHASA_1']?>, Ekspresif <?=$rtw['BAHASA_1']?> <br>
           <strong>Suara:</strong> <?=$rtw['SUARA_1']?>
            </td>
            <td><strong>Diagnosa Terapi :</strong> <?=$rtw['DIAGNOSA_TERAPI']?></td>
            <td><strong>Program Terapi :</strong> <?=$rtw['PROGRAM_TERAPI']?><br>
            <strong>Intervensi :</strong> <?=$rtw['INTERVENSI']?>
            </td>
        </tr>
        <?php $no++; } ?>
    </tbody>
</table>
<p>&nbsp;</p>

<?php } ?>