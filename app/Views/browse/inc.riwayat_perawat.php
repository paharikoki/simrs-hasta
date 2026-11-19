<?php
      $qper = $this->mrajal->riwayat_pasien_perawat($idp);
      if ($qper->getNumRows() > 0 ) {
      $j=1;
    ?>
<h5>Riwayat Pemeriksaan Perawat</h5>
  <table id="data_perawat" border="1" width="100%" class="table table-striped table-hover table-bordered" width="98%">
      
      <thead  valign="top">
        <tr class="bg-teal">
          <th width="3%">NO</th>
          <th width="7%">Tanggal &amp; Jam</th>
          <th width="8%">Klinik</th>
          <th width="10%">Nama Perawat</th>
          <th width="17%">Subyektif</th>
          <th width="15%">Obyektif</th>
          <th width="10%">Asesmen</th>
          <th width="210%">Planning</th>
        </tr>
      </thead>
      <tbody>  
      <?php
        
          foreach ($qper->getResultArray() as $rper) {
          $kasus_bl = ($rper['KASUS_BL']=='1')?'<span class="badge bg-green">Baru</span>':'<span class="badge bg-gray">Lama</span>';
        ?> 
    
        <tr class="bg_cyan">
          <td><?=$j?></td>
          <td><?=dateformatindo($rper['jam_mulai'],71)?><br>
  
          <button type="button" name="btncopy_asperawat" id="btncopy_asperawat" 
          data-keluhan="<?=$rper['ANAMNESIS']?>" data-alergi="<?=$rper['RIWAYAT_ALERGI']?>" data-td="<?=$rper['TEKANAN_DARAH']?>" data-td1="<?=$rper['TEKANAN_DARAH_DIASTOLE']?>" data-nadi="<?=$rper['NADI']?>" data-rr="<?=$rper['PERNAFASAN']?>" 
          data-suhu="<?=$rper['SUHU']?>" data-plancare="<?=$rper['EVALUASI_P']?>" 
          class="btn btn-sm btn-default"> <i class="fa fa-copy"></i> Copy to As. Perawat Rajal </button>
          <?php 
          $qtriase = $this->mrajal->triase_for_sharing_data($rper['IDXPASIEN'],$rper['IDXDAFTAR']);
          if ($qtriase->getNumRows() > 0 ) :
          echo '<a target="_blank" href="'.base_url().'igd/print_triase?idx='.$rper['IDXDAFTAR'].'&idp='.$rper['IDXPASIEN'].'" class="btn btn-sm btn-success" title="Triase IGD"> Triase IGD </a>'; 
          endif;
          ?>
          </td>
          <td><?=$rper['nama_klinik']?>
          <?php
           $_link_perawat = $this->mapp->linkasesmen_klinik($rper['KDPOLY'],'2');
			     $link_as_perawat = base_url().$_link_perawat.'?idx='.$rper['IDXDAFTAR'].'&idp='.$rper['IDXPASIEN'].'&baru='.$rper['KASUS_BL'];
         	echo '<br><a href="'.$link_as_perawat.'" class="btn btn-info btn-sm" type="button" title="Asesmen Perawat" target="_blank"><span>
				Detail </span></a>';
          ?>
          </td>
          <td><?=$this->simrs->get_nama_karyawan($rper['created_by'])?><br><?=$kasus_bl?></td>
          <td><?=$rper['ANAMNESIS']?><br>
          <strong>Alergi : </strong> <?php echo str_replace(['0','1|'],['Tidak','Ya, Bahan Alergen : '],$rper['RIWAYAT_ALERGI']);?>
          </td>
          <td><strong>TD:</strong>  <?=$rper['TEKANAN_DARAH']?> / <?=$rper['TEKANAN_DARAH_DIASTOLE']?> mmHg <br>
           <strong>Nadi:</strong>  <?=$rper['NADI']?>  x/menit <br>
           <strong>RR:</strong>  <?=$rper['PERNAFASAN']?>  x/menit <br>
           <strong>Suhu:</strong>  <?=$rper['SUHU']?>  <sup>o</sup>C <br>
           <strong>BB:</strong>  <?=$rrd['BERAT_BADAN']?>  Kg <br>
           <strong>TB:</strong>  <?=$rrd['TINGGI_BADAN']?>  Cm <br>
          </td>
          <td>
          <?php
           $id_diagnosis = explode('#',$rper['id_diagnosis']);
           $get_id_diagnosis = implode_wrapper(",",$id_diagnosis, "'");
           //echo $get_id_diagnosis;
            $sql	= $this->db->query("select * from askep_diagnosis where KODE IN (".@$get_id_diagnosis.") and STATUSID=1 order by KODE ASC");
            if($sql->getNumRows() > 0){
            
              foreach($sql->getResultArray() as $ds){
                
                echo '- '.$ds['NAMA_DIAGNOSIS'].'<br>';
              }
            }  
          ?>
        
          </td>
          <td><?=$rper['EVALUASI_P']?>
          </td>
        </tr>
        <?php
          $j++; }
        ?>  
      
      </tbody>
  </table><br>
  <?php
  }
  ?>
