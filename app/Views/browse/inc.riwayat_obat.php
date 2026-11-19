<?php
$q = $this->mrajal->terapi_obat_group_union($idxpasien,' limit 50');
$no = 1; $subtotal=0;
	     ?><h5 class="borders-bottom">Riwayat Obat</h5>
			 <table border="1" class="table table-striped table-hover table-bordered">
				 <thead>
					<tr class="bg-teal">
					<th width="3%">No</th>
					<th width="15%">Tanggal</th>
					<th width="15%">Nama Dokter</th>
					<th>Nama Obat | Jumlah | Signa</th>
				 </tr>
				</thead>
        <?php foreach ($q->getResultArray() as $row) :
            $i =1;
            //$bgcolor = ($idxdaftar==$row['IDXDAFTAR']) ? 'bg-warning' : '';
            echo '<tr>
              <td>'.$no.'</td>
              <td>'.dateformatindo($row['TGL_RESEP'],92).'';
              ?>
                  
                        
              <a href="<?=base_url()?>cetak/print_resep_obat_ranap?idp=<?=$row['IDXPASIEN']?>&idx=<?=$row['IDXDAFTAR']?>&khash=<?=$row['KHASH']?>&print=ok" class="btn btn-sm btn-default" title="Cetak Resep" target="_blank"><i class="fa fa-print"></i></a>
              <a href="#" id="btncopy_asmedis" class="btn btn-sm btn-default" title="Copy to As. Medis" idp="<?=$row['IDXPASIEN']?>" idx="<?=$row['IDXDAFTAR']?>" khash="<?=$row['KHASH']?>"><i class="fa fa-copy"></i> Copy to As. Medis</a>
                 
            <?php
             echo ' </td>
              <td>';
                echo $this->simrs->get_nama_karyawan($row['CREATED_BY']);
                
              echo '</td> <td>';
              $qdet = $this->mrajal->terapi_obat2($idxpasien,$row['KHASH']);
              foreach ($qdet->getResultArray() as $rdet) {
             echo ' - '.nl2br($rdet['NAMA_OBAT']).' | '.$rdet['JUMLAH'].' | '.$rdet['SIGNA'].'<br>';
            $i++;				   
            }
            $qdet2 = $this->mrajal->terapi_obat_racikan2($idxpasien,$row['KHASH']);
              foreach ($qdet2->getResultArray() as $rdet2) :
              echo ' - '.nl2br(str_replace(['#'],[' + '],$rdet2['NAMA_OBAT'])).' | '.$rdet2['JUMLAH'].' | '.$rdet2['SIGNA'].'<br>';
                            
              endforeach;
              ?>
<div align="right"> <a href="#" id="btncopy" class="btn btn-sm btn-info" title="Copy Resep Ini" onClick="popUp('<?=base_url()?>browse/copy_resep/<?=$row['IDXDAFTAR']?>/<?=$row['IDXPASIEN']?>?mod=edit_resep&khash=<?=$row['KHASH']?>&s=<?=$jenis_layanan?>&idxdaftar=<?=$row['IDXDAFTAR']?>', 'Copy Resep');"><i class="fa fa-copy"></i> Copy</a></div>
           <?php
           echo '</td>
            </tr>';


        $no++;
            endforeach; 
            ?>
				</table>
       <?php include (APPPATH.'Views/browse/inc.riwayat_obat_mersi.php'); ?>

       <script>
     
            $('a#btncopy_asmedis').on('click',function(event) {
              event.preventDefault();
              var idp = $(this).attr('idp'); 
              var idx = $(this).attr('idx'); 
              var khash = $(this).attr('khash');
                if (window.opener && !window.opener.closed) {
                    window.opener.reloadDiv(idp,idx,khash); 
                    alert('copy ke As. Medis Sukses');
                    window.close();  
                }
            });

            $('a#btncopy_asmedis_mersi').on('click',function(event) {
              event.preventDefault();
              var idt = $(this).attr('idt');
           
                if (window.opener && !window.opener.closed) {
                    window.opener.reloadDiv_mersi(idt); 
                    alert('copy ke As. Medis Sukses');
                    window.close();  
                }
            });
      
    </script>
