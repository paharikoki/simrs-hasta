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
<h5>Riwayat Rawat Inap</h5>
    <?php
        $q = $this->db->query("SELECT * FROM t_resumemedis_ranap WHERE STATUSID=1 AND IDXPASIEN = '".$idp."' ORDER BY TGL_KRS DESC lIMIT 50");
        if ($q->getNumRows() > 0) {
    echo '<table width="100%" class="table table-bordered table-hover table-striped">
    <thead>
        <tr class="bg-teal">
            <th width="10%">Tgl Ranap</th>
            <th width="10%">Kamar</th>
            <th width="10%">DPJP</th>
            <th width="15%">Subyektif</th>
            <th width="15%">Obyektif</th>
            <th width="15%">Asesmen</th>
            <th width="15%">Planning</th>
            <th width="15%">Tindak Lanjut</th>
        </tr>  
    </thead>
    <tbody>';
            foreach ($q->getResult() as $r) {
        ?>
                <tr>
                    <td><?php
                    $qmrs = $this->db->query("select ID_ADMISSION,TGL_MASUKRS_AWAL from t_admission where IDXDAFTAR='".$r->IDXDAFTAR."' and STATUSID=1 order by IDXDAFTAR desc limit 1");
                    $rmrs = $qmrs->getRow();
                    $tglmrs = $rmrs->TGL_MASUKRS_AWAL;
                    echo dateformatindo($tglmrs,92);
                    ?>
                    s/d <?= dateformatindo($r->TGL_KRS,92) ?></td>
                    <td><?php $qr = $this->mapp->qkamarkelas($r->IDRUANG);
                    $rr = $qr->getRow();
                    echo $rr->NAMA.'/'.$r->NOTT;
                    echo '<a target="_blank" href="'.base_url().'cetak/print_ringkasan_pulang?ida='.$rmrs->ID_ADMISSION.'" class="btn btn-sm btn-success" title="Ringkasan Pulang"> Ringkasan Pulang </a>'; 
                    ?></td>
                    <td><?= $this->simrs->get_nama_karyawan($r->KDDOKTER_PJ)?></td>
                    <td><?= $r->INDIKASI_DIRAWAT?></td>
                    <td><strong>Temuan Fisik : </strong>
                    <?= $r->PEMERIKSAAN_FISIK?> <br>
                    <strong>Tensi :</strong> <?=$r->TENSI?> / <?=$r->TENSI_DIASTOLE?> mmHg<br>
                    <strong> Nadi  : </strong><?=$r->NADI?> x/menit<br> 
                    <strong>RR : </strong> <?=$r->PERNAFASAN?> x/menit<br>
                    <strong>Suhu : </strong><?=$r->SUHU?> <sup>o</sup>C </td>
                    <td>
                        
                    <?php 
                    echo '<strong>Diagnosa Medis: </strong> ';
            if ($r->DIAGNOSA_MEDIS!='') : 
              echo '- '.$r->DIAGNOSA_MEDIS.'<br>';
           
            endif;
           
           if ($r->ICD_CODE1!='') : 
             echo '- '.$this->mapp->get_icd10($r->ICD_CODE1).'<br>';
          
           endif;
       
          ?>
          <strong>Penatalaksanaan (ICD-9)  :</strong>  <br> 
          <?php if ($r->NAMA_ICD9!='') : 
              echo '- '.$r->NAMA_ICD9.'<br>';
           
            endif;
            if ($r->ICD_91!='') : 
              echo '- '.$this->mapp->get_icd9($r->ICD_91).'<br>';
           
            endif;
            ?></td>
                    <td><strong> Instruksi Tindak Lanjut : </strong>
                    <?=$r->INSTRUKSI_TINDAK_LANJUT?> <br>
                    <?php if($r->OBAT_PULANG!=''): 
                    echo '<strong> Obat Pulang : </strong>'.$r->OBAT_PULANG.'<br>'; 
                    echo '<a target="_blank" href="'.base_url().'rawatinap/eresep?idx='.$r->IDXDAFTAR.'&idp='.$r->IDXPASIEN.'" class="btn btn-sm btn-success" title="Eresep"> Eresep </a>'; 
                    endif; 
                    ?> 

                    </td>
                    <td>
                    <?php 
                    if ($r->CARA_KELUAR!='') :
                    $qk = $this->mranap->qstatuskeluarranap($r->CARA_KELUAR);
					$rk = $qk->getResultArray();
					$status_keluar = @$rk[0]['NAMASTATUS'];    
                    echo '<strong>'.$status_keluar.'</strong><br>';
                    endif;
                    if ($r->TGL_KONTROL!='') : echo 'Tgl Kontrol : '.dateformatindo($r->TGL_KONTROL,3).'<br>'; endif;

                    if ($r->KDPOLY!='') : 
                        $qp = $this->mapp->qpoly($r->KDPOLY);
                        $rp = $qp->getRow();
                        $klinik = $rp->NAMA;
                        echo 'Ke Klinik : '.$klinik; endif;
                    ?>
                    </td>
                </tr>
        <?php
            }  
        echo '</tbody>
        </table>';     
        } else {
            echo '<h5 class="pt-2 text-md text-danger">Belum Ada Data</h5>';	
        }
        ?>          
        