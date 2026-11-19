<?php
               $qbid = $this->mrajal->riwayat_pasien_bidan($idp);
               if ($qbid->getNumRows() > 0 ) {
               $j=1;
              ?>
              <h5>Riwayat Pemeriksaan Bidan</h5>
  <table id="data_bidan" border="1" width="100%" class="table table-bordered table-responsive table-hover table-striped" width="98%">
      
      <thead  valign="top">
        <tr class="bg-teal">
          <th width="2%">NO</th>
          <th width="10%">Tanggal &amp; Jam</th>
          <th width="20%">Klinik</th>
          <th width="20%">Nama Perawat</th>
          <th width="20%">Subyektif</th>
          <th width="20%">Obyektif</th>
          <th width="20%">Asesmen</th>
          <th width="13%">Planning</th>
        </tr>
      </thead>
      <tbody>  
      <?php
         
          foreach ($qbid->getResultArray() as $rbid) {
          $kasus_bl = ($rbid['KASUS_BL']=='1')?'<span class="badge bg-green">Baru</span>':'<span class="badge bg-gray">Lama</span>';
        ?> 
    
        <tr class="bg_cyan">
          <td><?=$j?></td>
          <td><?=$rbid['jam_mulai']?>
          <button type="button" name="btncopy_asbidan" id="btncopy_asbidan" 
          data-keluhan="<?=$rper['ANAMNESIS']?>" data-alergi="<?=$rper['RIWAYAT_ALERGI']?>" data-td="<?=$rper['TEKANAN_DARAH']?>" data-td1="<?=$rper['TEKANAN_DARAH_DIASTOLE']?>" data-nadi="<?=$rper['NADI']?>" data-rr="<?=$rper['PERNAFASAN']?>" 
          data-suhu="<?=$rper['SUHU']?>" data-plancare="<?=$rper['EVALUASI_P']?>" 
          class="btn btn-sm btn-default"> <i class="fa fa-copy"></i> Salin ke Form As. Perawat Rajal </button>
        </td>
          <td><?=$rbid['nama_klinik']?>
          <?php
           $_link_perawat = $this->mapp->linkasesmen_klinik($rbid['KDPOLY'],'2');
			     $link_as_perawat = base_url().$_link_perawat.'?idx='.$rbid['IDXDAFTAR'].'&idp='.$rbid['IDXPASIEN'].'&baru='.$rbid['KASUS_BL'];
         	echo '<br><a href="'.$link_as_perawat.'" class="btn btn-info btn-sm" type="button" title="Asesmen Kebidanan" target="_blank"><span>
				Detail </span></a>';
          ?>
          </td>
          <td><?=$this->simrs->get_nama_karyawan($rbid['created_by'])?> <br><?=$kasus_bl?></td>
          <td><?=$rbid['ANAMNESIS']?></td>
          <td><?=$rbid['TEKANAN_DARAH']?></td>
          <td>  <?php
       
           $id_diagnosis = explode('#',$rbid['id_diagnosis']);
           $get_id_diagnosis = implode_wrapper(",",$id_diagnosis, "'");
            $sql	= $this->db->query("select * from askeb_diagnosis where \"KODE\" IN (".@$get_id_diagnosis.") and \"STATUSID\"=1 order by \"KODE\" ASC");
            if($sql->getNumRows() > 0){
            
              foreach($sql->getResultArray() as $ds){
                echo '- '.$ds['NAMA_DIAGNOSIS'].'<br>';
              }
            }  
          ?>
        
        </td>
          <td><?=$rbid['EVALUASI_P']?></td>
        </tr>
        <?php
          $j++; }
        ?>  
      
      </tbody>
  </table>
              <?php
              }
              ?>