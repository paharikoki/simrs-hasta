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
?>
<h5>Riwayat Operasi</h5>
<?php
$q = $this->db->query("select * from t_laporan_operasi where STATUSID!='0' and IDXPASIEN = '".$idp."' order by TANGGAL_OP desc limit 50");
$no = 1; $subtotal=0;
if ($q->getNumRows() > 0) {
?>
<table class="table table-bordered" width="100%">
    <thead class="bg-teal">
    <tr>
        <th width="5%">No</th>
        <th width="10%">Tgl Operasi</th>
        <th width="20%">Nama Operasi</th>
        <th width="20%">Diagnosa</th>
        <th width="20%">Diagnosa Pasca</th>
        <th width="20%">Dokter Operator</th>
    </tr>  
</thead>
<tbody>
<?php foreach ($q->getResult() as $r) {
?>    
<tr>
        <td width="5%"><?=$no?></td>
        <td width="10%"><?=$r->TANGGAL_OP?>
        <br>
        <a href="<?=base_url()?>kamaroperasi/print_laporan_operasi?idp=<?=$r->IDXPASIEN?>&idx=<?=$r->IDXDAFTAR?>&idt=<?=$r->ID?>" class="btn btn-sm btn-default" title="Laporan Operasi" target="_blank"><i class="fa fa-print"></i> Laporan</a>
        </td>
        <td width="20%"><?=$r->NAMA_TINDAKAN?></td>
        <td width="20%"><?=$r->DIAG_PRA_BEDAH?></td>
         <td width="20%"><?=$r->DIAG_PASCA_BEDAH?></td>
        <td width="20%"><?php if ($r->KDDOKTER!='') echo $this->simrs->get_nama_karyawan($r->KDDOKTER); ?></td>
</tr>  
<?php } ?>
</tbody>
</table>   
<?php
} else {
    echo '<h5 class="pt-2 text-md text-danger">Belum Ada Data</h5>';	
}
?>