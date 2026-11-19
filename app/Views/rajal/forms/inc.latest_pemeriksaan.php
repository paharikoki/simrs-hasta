<?php
$qrd = $this->mrajal->riwayat_pasien_dokter($idp,$limit=" LIMIT 2 ");
 if ($qrd->getNumRows() > 0 ) {
 $i=1;
?>
<div class="text-md text-bold mt-2 mb-2">Riwayat Pemeriksaan Dokter</div>
  <table id="data_dokter" border="1" width="100%" class="table table-striped table-hover table-bordered" width="98%" title="Ringkasan Riwayat Rawat Jalan Pasien">
      <thead>
        <tr class="bg-teal" valign="top">
          <th width="3%">No</th>
          <th width="7%">Tanggal &amp; Jam</th>
          <th width="8%">Klinik</th>
          <th width="10%">Nama Dokter</th>
          <th width="17%">Subyektif</th>
          <th width="15%">Diagnosa</th>
          <th width="10%">Hasil Penting</th>
          <th width="10%">Penatalaksanaan</th>
          <th width="20%">Planning</th>
       
          <!-- <th width="20%">Cara Keluar</th> -->
        </tr>
      </thead>
      <tbody>
        <?php
          foreach ($qrd->getResultArray() as $rrd) {
          $kasus_bl = ($rrd['KASUS_BL']=='1')?'<span class="badge bg-green">Kasus Baru</span>':'<span class="badge bg-gray">Kasus Lama</span>';
          $qk = $this->mrajal->status_keluar( $rrd['TINDAK_LANJUT']);
					$rk = $qk->getResultArray();
					$status_keluar = @$rk[0]['keterangan'];
          $nama_icd10 = ($rrd['ICD_10DOK']!='')?$this->mapp->get_icd10($rrd['ICD_10DOK']):'';
          $nama_icd9 =  ($rrd['ICD_9DOK']!='')?$this->mapp->get_icd9($rrd['ICD_9DOK']):'';

          $datas = ['keluhan'=>$rrd['KELUHAN_UTAMA'],'alergi'=>$rrd['RIWAYAT_ALERGI'],'diagmedis'=>$rrd['DIAGNOSA_MEDIS'],'icd10'=>$rrd['ICD_10DOK'],'icd10kode'=>$rrd['ICD_10DOK'],
          'plancare'=>$rrd['PLANCARE'],'namaicd9'=>$rrd['NAMA_ICD9'],'icd9'=>$nama_icd9,'icd9kode'=>$rrd['ICD_9DOK'],'plab'=>$rrd['PENUNJANG_LAB'],
          'prad'=>$rrd['PENUNJANG_RADIOLOGI'],'pecg'=>$rrd['PENUNJANG_ECG'],'plain'=>$rrd['PENUNJANG_LAIN'],'obylain'=>$rrd['OBYEKTIF_LAIN']
          ];
          $json_data = htmlspecialchars(
              json_encode($datas, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT),
              ENT_QUOTES,
              'UTF-8'
          );
        ?>
        <tr valign="top">
          <td><?=$i?></td>
          <td><?=dateformatindo($rrd['TANGGAL'],71)?><br>
          <button type="button" name="btncopy_asmedis" id="btncopy_asmedis" 
          data-json="<?=$json_data?>"
          class="btn btn-sm btn-default"> 
            <i class="fa fa-copy"></i> Copy to As. Medis </button><br>
          <?php 
          $qtriase = $this->mrajal->triase_for_sharing_data($rrd['IDXPASIEN'],$rrd['IDXDAFTAR']);
          if ($qtriase->getNumRows() > 0 ) :
          echo '<a target="_blank" href="'.base_url().'igd/print_triase?idx='.$rrd['IDXDAFTAR'].'&idp='.$rrd['IDXPASIEN'].'" class="btn btn-sm btn-success" title="Triase IGD"> Triase IGD </a>'; 
          endif;
          ?>
          </td>
          <td><?=$rrd['nama_klinik']?>
          <?php
          $type = ($rrd['KASUS_BL']=='1')?'1.0':'1.1';
           $_link_medis = $this->mapp->linkasesmen_klinik($rrd['KDPOLY'],$type);
			     $link_as_medis = base_url().$_link_medis.'?idx='.$rrd['IDXDAFTAR'].'&idp='.$rrd['IDXPASIEN'].'&baru='.$rrd['KASUS_BL'];
         	echo '<br><a href="'.$link_as_medis.'" class="btn btn-info btn-default" type="button" title="Asesmen Dokter" target="_blank"><i class="fa fa-print"></i><span>
				Detail </span></a>';

          ?>
           </td>
          <td><?=$this->simrs->get_nama_karyawan($rrd['DPJP'])?> <br><?=$kasus_bl?></td>
        
          <td><?=replace_paragraf($rrd['KELUHAN_UTAMA'])?>   <strong>Alergi : </strong> <?php echo str_replace(['0','1|'],['Tidak','Ya, Bahan Alergen : '],$rrd['RIWAYAT_ALERGI']);?></td>
          <td> 
            
           <?php 
            for ($i = 1; $i <= 10; $i++) {
              $col = ($i == 1) ? 'DIAGNOSA_MEDIS' : 'DIAGNOSA_MEDIS' . $i;
              if (!empty($rrd[$col]) && trim($rrd[$col]) != '') {
                echo '- ' . $rrd[$col] . '<br>';
              }
            }
           
           if ($rrd['ICD_10DOK']!='') : 
             echo '- '.$this->mapp->get_icd10($rrd['ICD_10DOK']).'<br>';
          
           endif;
       
          ?>
          </td>
          <td>
        <?php    
            if (trim($rrd['PENUNJANG_LAB'])!='') {
                echo '<strong>Laboratorium : </strong>'.$rrd['PENUNJANG_LAB'].'<br>';
            }
           
            if (trim($rrd['PENUNJANG_RADIOLOGI'])!='') {
                echo '<strong>Radiologi : </strong>'.$rrd['PENUNJANG_RADIOLOGI'].'<br>';
            }

          
            if (trim($rrd['PENUNJANG_ECG'])!='') {
                echo '<strong>EKG : </strong>'.$rrd['PENUNJANG_ECG'].'<br>';
            }
            if (trim($rrd['PENUNJANG_LAIN'])!='') {
                echo '<strong>Lainnya : </strong>'.$rrd['PENUNJANG_LAIN'].'<br>';
            }
        
            ?> 

        </td>
          <td>
         
          <?php if ($rrd['NAMA_ICD9']!='') : 
              echo '- '.$rrd['NAMA_ICD9'].'<br>';
           
            endif;
            if ($rrd['ICD_9DOK']!='') : 
              echo '- '.$this->mapp->get_icd9($rrd['ICD_9DOK']).'<br>';
           
            endif;
            ?>
        </td>
          <td><strong>Plan Of Care :</strong> <?=replace_paragraf($rrd['PLANCARE'])?>
      
        <strong>Pemberian Obat</strong> :<br>
        <?php
       
        
           $qdet = $this->mrajal->terapi_obat3($idp,$rrd['IDXDAFTAR'],'2,3');
            foreach ($qdet->getResultArray() as $rdet) {
           echo ' - '.nl2br($rdet['NAMA_OBAT']).' | '.$rdet['JUMLAH'].' | '.$rdet['SIGNA'].'<br>';
            
          }
          $qdet2 = $this->mrajal->terapi_obat_racikan3($idp,$rrd['IDXDAFTAR'],'2,3');
            foreach ($qdet2->getResultArray() as $rdet2) :
            echo ' - '.nl2br(str_replace(['#'],[' + '],$rdet2['NAMA_OBAT'])).' | '.$rdet2['JUMLAH'].' | '.$rdet2['SIGNA'].'<br>';
                          
            endforeach;
       
     
       
          ?>
      
        </td>
      
          <!-- <td><?=$status_keluar?></td> -->
        
          </tr>
        <?php
          $i++; }
        ?>  
      
        
    </tbody>
  </table>
    <?php
    }
 
     ?>
<br>