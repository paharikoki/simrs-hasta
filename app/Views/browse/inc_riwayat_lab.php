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
<h5>Riwayat Lab</h5>
<table width="100%" class="table table-bordered table-hover table-striped">
        <?php
        $q = $this->mpenunjang->get_hasil_lab_px($idp);
        // print_r($q);
        // exit();
        if ($q->getNumRows() > 0) {
    echo '<thead>
        <tr class="bg-teal">
            <th width="5%">No.</th>
            <th width="5%">No. Rawat</th>
            <th width="10%">Tgl Order</th>
            <th width="10%">Klinik / Ruang</th>
            <th width="10%">Dokter Pengirim</th>
            <th width="10%">No Lab</th>
            <th width="20%">Nama Pemeriksaan</th>
            <th width="20%">Hasil</th>
         
        </tr>  
    </thead>
    <tbody>';
      $i = 1;
            foreach ($q->getResultArray() as $r) {
                 $qnp = $this->db->query("SELECT *
FROM v_namapemeriksaan_olab 
WHERE KHASH='".$r['KHASH']."' limit 1")->getRowArray();
        ?>
                <tr>
                    <td><?=$i?></td>
                    <td><?= $r['NORAWAT'] ?></td>
                    <td><?= dateformatindo($r['TANGGAL_ORDER'],71)?></td>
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
                     <td><?=$this->simrs->get_nama_karyawan($r['DRPENGIRIM'])?></td> 
                     <td><?= $r['NOLAB']?></td>
                    <td>
                       <?php if ($qnp['nama_pemeriksaan']!='') { echo $qnp['nama_pemeriksaan']; } ?>
                     </td>
                   
                    <td> <?php 
                        if (trim($r['ID']) != '') {
                             echo '<a href="'.base_url().'prints/print_hasillab?idt='.$r['ID'].'&idp='.$r['IDXPASIEN'].'&idx='.$r['IDXDAFTAR'].'" class="btn btn-xs btn-info" target="_blank"><i class="fa fa-flask"></i> Hasil Lab</a> &nbsp; '; 
                        }
                           
                        
                        ?>
                    </td>
                </tr>
        <?php 
            $i++;
            }   
        } else {
            echo '<h5 class="pt-2 text-md text-danger">Belum Ada Data</h5>';	
        }
        ?>          
    </tbody>
</table>    
Page rendered in <strong>{elapsed_time}</strong> seconds.
