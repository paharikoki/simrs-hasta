<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
  <tr>
    <td colspan="2" class="bold">Pemeriksaan Penunjang</td>
  </tr>
  <tr>
    <td width="20%">Laboratorium <br>
     <?=$this->simrs->button_hasil_lab($idxpasien,$idxdaftar,'1')?><br>
			<?=$this->simrs->button_hasilpa($idxpasien,$idxdaftar,'1')?><br>
		</td>
    <td width="80%"><?php
    echo $PEMERIKSAAN_PENUNJANG;
    ?></td>
  </tr>
  <tr>
    <td width="20%">Radiologi<br>
     <?=$this->simrs->button_hasil_rad($idxpasien,$idxdaftar,'1')?></td>
    <td><?php
    echo $PENUNJANG_RADIOLOGI;
    ?></td>
  </tr>
  <tr>
    <td width="20%">ECG <br>
       <?=$this->simrs->button_hasil_ecg($idxpasien,$idxdaftar,'1')?></td>
    <td><?php
    echo $PENUNJANG_ECG;
    ?></td>
  </tr>
  <tr>
    <td width="20%">Lain-lain <br><?=$this->simrs->button_hasil_penunjang_lain($idxpasien,$idxdaftar,'1')?></td>
    <td><?php
    echo $LAIN_LAIN;
    ?></td>
  </tr>
</table>
    <table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr valign="top">
        <td width="20%">Terapi Farmakologi</td>
			<td>
			<?php
	if ($IDRESEP!='') {
	 /*$qobat = $this->db->query("select * from t_terapi_obat where IDXPASIEN='".$idxpasien."' and IDXDAFTAR='".$idxdaftar."' and ID IN (".$IDRESEP.")   order by CREATED_DATE DESC"); */
	 
	 $qobat = $this->db->query("select a.CREATED_DATE,a.KHASH,a.CREATED_BY from t_terapi_obat a
    where a.ID IN (".$IDRESEP.") group by a.KHASH,a.CREATED_DATE,a.CREATED_BY 
    order by a.CREATED_DATE DESC");
	 //if ($qobat_apotik->getNumRows() > 0 ) :
	 $nomer = 1;
	   ?>
        
       <table  border="1" cellpadding="2" cellspacing="0">
                    <tr>
                   
                       
                       <th width="10%">Tanggal </th>
                        <th width="10%">Nama Dokter</th>
                         <th>Nama Obat | Jumlah | Signa</th>
						
                    </tr>
                    <tbody>
          <?php foreach($qobat->getResultArray() as $robat) :  ?>         
                        <tr>
                       
                       <td width="10%"><?=$robat['CREATED_DATE']?>
                      
                       
                       </td>
                        <td width="10%"><?php
                        echo $this->simrs->get_nama_karyawan($robat['CREATED_BY']);
                        ?></td>
                         <td>
                         <?php
                         $qobat2 = $this->db->query("select * from t_terapi_obat where KHASH='".$robat['KHASH']."'");
						  foreach ($qobat2->getResultArray() as $robat2) :
						  echo ' - '.$robat2['NAMA_OBAT'].' | '.$robat2['JUMLAH'].' | '.$robat2['SIGNA'].'<br>';
                            
						  endforeach;
						  
					if ($IDRESEP_RACIKAN!='') :
					 $qobat3 = $this->db->query("select * from t_terapi_obat_racikan where KHASH='".$robat['KHASH']."'");
						  foreach ($qobat3->getResultArray() as $robat3) :
						  echo ' - '.nl2br($robat3['NAMA_OBAT']).' | '.$robat3['JUMLAH'].' | '.$robat3['SIGNA'].'<br>';
                            
						  endforeach;
						endif; 
						 ?></td>
						
                    </tr>
       <? $nomer++; endforeach; ?>
       
                    </tbody>
       </table>   <? } ?>            
			</td>
    </tr>

    </table>