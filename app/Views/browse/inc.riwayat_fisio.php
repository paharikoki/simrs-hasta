<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();

$qf = $this->mrajal->qriwayat_fisioterapi($idp);
if ($qf->getNumRows() > 0 ) {
 $no=1;
?>

<h5>Fisioterapi</h5>
<table width="100%" class="table table-bordered table-hover table-striped" id="data_fisio">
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
        <?php   foreach ($qf->getResultArray() as $rf) { 
             $kasus_bl = ($rf['KASUS_BL']=='1')?'<span class="badge bg-green">Kasus Baru</span>':'<span class="badge bg-gray">Kasus Lama</span>';
             $link_cetak = ($rf['KASUS_BL']=='1')?'print_asperawat_fisioterapi_baru':'print_asperawat_fisioterapi_lama';
             ?>
        <tr>
            <td><?=$no?></td>
            <td><?=dateformatindo($rf['jam_mulai'],71)?>
          
            </td>
            <td><?=$rf['nama_klinik']?>  <?=$kasus_bl?>
               <a href="<?=base_url()?>rawatjalan/<?=$link_cetak?>?idp=<?=$rf['IDXPASIEN']?>&idx=<?=$rf['IDXDAFTAR']?>" class="btn btn-sm btn-info" target="_blank">Detail</a>

            </td>
            <td><?=$this->simrs->get_nama_karyawan($rf['created_by'])?></td>
            <td><strong>Keluhan Utama:</strong> <?=$rf['ANAMNESIS']?>   <br>
            <button type="button" name="btncopy_fisio" id="btncopy_fisio" 
          data-keluhan="<?=$rf['ANAMNESIS']?>"  data-td="<?=$rf['TEKANAN_DARAH']?>" data-td1="<?=$rf['TEKANAN_DARAH_DIASTOLE']?>" data-nadi="<?=$rf['NADI']?>"  
          data-suhu="<?=$rf['SUHU']?>" data-pemeriksaankhusus="<?=$rf['PEMERIKSAAN_KHUSUS']?>" data-imp="<?=$rf['IMPARTEMENT']?>" data-lim="<?=$rf['FUNCTIONAL_LIMITATION']?>" 
          data-rencana="<?=$rf['RENCANA_INTERVENSI']?>" data-intervensi="<?=$rf['INTERVENSI']?>"  class="btn btn-sm btn-default"> <i class="fa fa-copy"></i> Salin ke Form Fisioterapi </button></td>
            <td><strong>TD:</strong>  <?=$rf['TEKANAN_DARAH']?> / <?=$rf['TEKANAN_DARAH_DIASTOLE']?> mmHg <br>
           <strong>Nadi:</strong>  <?=$rf['NADI']?>  x/menit <br>
           <strong>Suhu:</strong>  <?=$rf['SUHU']?>  <sup>o</sup>C <br>
           <strong>Pemeriksaan Khusus:</strong> <?=$rf['PEMERIKSAAN_KHUSUS']?>
            </td>
            <td><strong>Impartement :</strong> <?=$rf['IMPARTEMENT']?><br>
            <strong>Functional Limitation :</strong> <?=$rf['FUNCTIONAL_LIMITATION']?>
        </td>
            <td><strong>Program Terapi :</strong> <?=$rf['RENCANA_INTERVENSI']?><br>
            <strong>Intervensi :</strong> <?=$rf['INTERVENSI']?>
            </td>
        </tr>
        <?php $no++; } ?>
    </tbody>
</table>
<p>&nbsp;</p>

<?php } ?>