<h5 class="pt-3 border-bottom">Riwayat Resep Obat </h5>
<?php
  $qobat = $this->mrajal->terapi_obat_group_union($idxpasien,'limit 35');
  //if ($qobat_apotik->getNumRows() > 0 ) :
$router = service('router'); 
$classNameParts = explode('\\', basename($router->controllerName())); 
$namakelas= strtolower(end($classNameParts));
  $nomer = 1;
  $c = $qobat->getNumRows();
?>
      
      <table class="table table-bordered table-responsive table-hover table-striped" width="98%" id="tbllist">
           <thead  valign="top">           
				<tr class="bg-teal">
                
                       <th width="2%">NO</th>
                      <th width="10%">Tanggal </th>
                      <th width="10%">No Rawat</th>
                       <th width="10%">Nama Dokter</th>
                        <th>Nama Obat | Jumlah | Signa</th>
                         <th width="10%">No Resep</th>
                        <th width="10%">Iterasi</th>
         
                   </tr>
						   </thead>
                   <tbody>
<?php foreach($qobat->getResultArray() as $robat) :  

$noresep = $robat['NORESEP']; 
$bgcolor = ($idxdaftar==$robat['IDXDAFTAR'])?'class="bg-warning"':'';
$link_cetak_eresep = ($robat['JENIS_RAWAT']==4)?'print_resep_obat_ranap':'print_resep_obat';
?>         
                       <tr  <?=$bgcolor?>>
                       <td width="2%"><?=$nomer?></td>
                      <td width="10%"><?=$robat['TGL_RESEP']?> <br>
                        <a href="#" id="btncopy" class="btn btn-sm btn-info" title="Copy Resep Ini" onClick="popUp('<?=base_url()?>browse/copy_resep/<?=$idxdaftar?>/<?=$robat['IDXPASIEN']?>?mod=edit_resep&khash=<?=$robat['KHASH']?>&s=<?=$jenis_layanan?>&idxdaftar=<?=$idxdaftar?>');"><i class="fa fa-copy"></i> Copy</a>
                        <a href="<?=base_url()?>cetak/<?=$link_cetak_eresep?>?idp=<?=$robat['IDXPASIEN']?>&idx=<?=$robat['IDXDAFTAR']?>&khash=<?=$robat['KHASH']?>&print=ok" class="btn btn-sm btn-default" title="Cetak Resep" target="_blank"><i class="fa fa-print"></i></a>
                      </td>
                      <td><?=$robat['NORAWAT']?></td>
                      <td width="10%"><?php
                      
                      echo $this->simrs->get_nama_karyawan($robat['CREATED_BY']);
                      ?></td>
                      <td>
                         <?php
            $qobat2 = $this->mrajal->terapi_obat2($idxpasien,$robat['KHASH']);
            foreach ($qobat2->getResultArray() as $robat2) :
            echo ' - '.$robat2['NAMA_OBAT'].' | '.$robat2['JUMLAH'].' | '.$robat2['SIGNA'].'<br>';
            $print_counter = $robat2['PRINT_COUNTER'];       
            $last_print_by = $robat2['LAST_PRINT_BY'];
            $is_dikerjakan = $robat2['ISDIKERJAKAN'];
            $iterasi = $robat2['ITERASI'];
            $keterangan = $robat2['KETERANGAN'];
            endforeach;
            
            $qobat3 = $this->mrajal->terapi_obat_racikan2($idxpasien,$robat['KHASH']);
            foreach ($qobat3->getResultArray() as $robat3) :
            //echo ' - '.nl2br(str_replace(['#'],[' + '],$robat3['NAMA_OBAT'])).' | '.$robat3['JUMLAH'].' | '.$robat3['SIGNA'].'<br>';
            $_nama_obat = explode('#', $robat3['NAMA_OBAT']);
            $_dosis_obat = explode('#', $robat3['JUMLAH_DOSIS']);
            $_satuan_obat = explode('#', $robat3['CATATAN']);
            for ($i=0; $i < count($_nama_obat); $i++) {
            if ($i==0) {
              echo ' - ';
            } else {
              echo ' &nbsp;  ';
            }
            echo @$_nama_obat[$i].', '.@$_dosis_obat[$i].' '.@$_satuan_obat[$i].' <br> ';
            }
            echo '&nbsp; | '.$robat3['JUMLAH'].' | '.$robat3['SIGNA'].'<br>';
            $print_counter1 = $robat3['PRINT_COUNTER'];       
            $last_print_by1 = $robat3['LAST_PRINT_BY'];     
            $is_dikerjakan1 = $robat3['ISDIKERJAKAN'];     
            $iterasi = $robat3['ITERASI'];
            $keterangan = $robat3['KETERANGAN']; 
            endforeach;
            
            ?></td>
                         <td width="10%">
                       
          <?php echo $noresep.'<br>';
             if (@$is_dikerjakan==1 OR @$is_dikerjakan1==1) {
              echo '<span class="badge badge-success text-sm">Sudah Dikerjakan</span>';
               echo '<button class="btn btn-sm btn-default" title="Retur Obat" onClick="popUp(\''.base_url('farmasilogistik/form_returranap?khash='.$robat['KHASH'].'').'\')"><i class="fa fa-pills"></i> Retur</button>';
       
             } else {
              echo '<span class="badge badge-warning text-sm">Proses Dikerjakan</span>';
               if (session()->get('idp')==$robat['USER_INPUT'] && $idxdaftar==$robat['IDXDAFTAR']) :
                         
                     echo '<a href="'.base_url(''.$namakelas.'/eresep?ida='.$this->request->getGet('ida').'&mod=edit_resep&khash='.$robat['KHASH'].'').'" class="btn btn-sm btn-info" title="Edit Resep" id="edit_resep"><i class="fa fa-edit"></i></a>';
                     echo ' <a href="javascript:void(0)" idx="'.$idxdaftar.'" khash="'.$robat['KHASH'].'" class="btn btn-sm btn-danger" title="Delete Resep" id="delresep"><i class="fa fa-times"></i></a>';  
                                             
                     endif; 
             }
             ?></td>
            <td> <?php
              $array_iterasi = iterasi_obat();
              echo extract_radio_single_1(@$iterasi,$array_iterasi).'<br>';
              if (@$keterangan!='') echo ' Ket : '.@$keterangan;
              ?> <?php 
            //  if ($print_counter >= $print_counter1 ) {
            //   $last_print_by=(trim($last_print_by)!=='')?$this->simrs->get_nama_karyawan($last_print_by):'';
            //   echo '<strong>'. $print_counter.' X</strong> ';//.'(last print by:'.$last_print_by.')'; 
            //  } else {
            //   $last_print_by1=(trim($last_print_by1)!=='')?$this->simrs->get_nama_karyawan($last_print_by1):'';
            //   echo '<strong>'. $print_counter1.' X</strong> '; //.'(last print by:'.$last_print_by1.')'; 
            //  } 
             ?>
           </td>
                   </tr>
      <?php $nomer++; $c--; endforeach; ?>
                   </tbody>
       </table>                   
       <br>   