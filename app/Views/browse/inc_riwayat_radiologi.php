<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mpenunjang = new Mpenunjang();
$this->simrs = new Lsimrs();
$this->db = db_connect();
?>
<h5>Riwayat Radiologi</h5>
<?php
        $q = $this->mpenunjang->get_hasil_rad_px($idp);
        if ($q->getNumRows() > 0) {
            $no=1;
    echo '<table width="100%" class="table table-bordered table-hover table-striped">
    <thead>
        <tr class="bg-teal">
            <th width="3%">No</th>
            <th width="7%">No Rawat</th>
            <th width="7%">Tgl Order</th>
            <th width="7%">No Rad</th>
            <th width="10%">Klinik / Ruang</th>
            <th width="15%">Nama Pemeriksaan</th>
            <th width="15%">Dokter Pengirim</th>
            <th width="14%">Hasil</th>
        </tr>  
    </thead>
    <tbody>';
    $no=1;
            foreach ($q->getResultArray() as $r) {
                 	$qnp = $this->db->query("SELECT GROUP_CONCAT(b.NAMA_TARIF SEPARATOR ', ') as nama_pemeriksaan
                FROM t_radiologi a 
                LEFT JOIN m_tarif b ON a.KODEJASA=b.ID
                WHERE a.STATUSID!=0 
                AND a.KHASH='".$r['KHASH']."' limit 1")->getRowArray(); 
        ?>
                <tr>
                    <td><?=$no?></td>
                    <td><?=$r['NORAWAT']?></td>
                    <td><?=dateformatindo($r['TANGGAL_ORDER'],71) ?></td>
                    <td><?=$r['NORAD']?></td>
                    <td><?php 
                    if ($r['JENIS_LAYANAN']=='4') {
									
                      $qkamar =  $this->mapp->qkamarkelas($r['IDRUANG']);
                      $rk = $qkamar->getRowArray();
                      $kamar = $rk['NAMA'].'/'.@$r['NOTT'];
					          }	 else {
                      $qkamar = $this->mapp->qpoly($r['IDRUANG']);
                      $rk = $qkamar->getRowArray();
                      $kamar = $rk['NAMA'];
                    }
                    echo $kamar;
                    ?> </td>
                    <td> <?php if ($qnp['nama_pemeriksaan']!='') { echo $qnp['nama_pemeriksaan']; } ?></td>
                    <td><?php $dokter_pengirim = (!empty($r['DRPENGIRIM']) && trim($r['DRPENGIRIM'])!='')?$this->simrs->get_nama_karyawan($r['DRPENGIRIM']):'';
                    echo @$dokter_pengirim;
                    ?></td>
                    <td>
                  
                        <?php 
                       $qh = $this->mpenunjang->qhasil_expertise_1($r['IDXDAFTAR'],$r['KHASH']);
                       if ($qh->getNumRows() > 0) {
                        foreach ($qh->getResultArray() as $rh):
                        echo '<a href="'.base_url().'prints/print_hasil_expertise?idt='.$rh['ID'].'" class="btn btn-xs btn-info mb-2" target="_blank"><i class="fa fa-film"></i> '.$rh['NAMA_PEMERIKSAAN'].'</a> &nbsp; <br>'; 
                        endforeach;
                       }

 
                        ?>
                    </td>
                </tr>
        <?php
         $no++;   }  
        echo '</tbody>
        </table>';     
        } else {
            echo '<h5 class="pt-2 text-md text-danger">Belum Ada Data</h5>';	 
        }
        ?>          
        Page rendered in <strong>{elapsed_time}</strong> seconds.

<script>
    $(document).ready(function(){
        $('div[idrad]').each(function() {
        var idrad = $(this).attr('idrad');  
        var element = $(this); 
    
        $.ajax({
            url: '<?=base_url()?>browse/get_hasil_pacs/' + idrad, 
            type: 'GET', 
            // async: false,
            crossDomain: true,
            cache: true,
            
            success: function(response) {
                element.html(response); 
            },
            error: function(xhr, status, error) {
                console.log('Error: ' + error); 
            }
        });
    });
});
</script>