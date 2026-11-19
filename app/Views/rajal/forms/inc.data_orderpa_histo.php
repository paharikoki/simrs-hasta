<h5 class="pt-3 border-bottom">Data Order PA Histopatologi</h5>
	<?php
	 $qlist = $this->mpenunjang->list_orderpa_histo($idxdaftar,$idxpasien,$jenis_layanan);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>					
 <table id="datalist" width="100%" class="table table-bordered table-hover table-striped">
  <thead>
    <tr class="bg-teal">
      <td width="10%">Tgl Permintaan</td>
      <td width="10%">Tgl Pengambilan Sampel</td>
      <td width="25%">Item Order</td>
      <td width="10%">Tgl Pemeriksaan</td>
      <td width="15%">Petugas Lab</td>
			<td width="15%">Dokter</td>
      <td width="10%">Status</td>
      <td width="10%">Action</td>
    </tr>
	</thead>	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
      <td><?=$rlist['TGLDAFTAR']?></td>
      <td><?php if (trim($rlist['TGLPENGAMBILAN']) != ''): echo $rlist['TGLPENGAMBILAN']; endif; ?></td>
      <td><?php
                  $qlab = $this->mpenunjang->gettarifpa_histo($rlist['KHASH']);
                 if ($qlab->getNumRows() > 0) :
                     foreach ($qlab->getResultArray() as $rlab)
                         $qt = $this->mapp->gettarif($rlab['kodejasa']);
		 										foreach($qt->getResultArray() as $rt) {
													  echo '- '. $rt['NAMA_TARIF'].'<br>';
												}		
                    
                 endif;

                 ?></td>
      <td> <?php
                 $ql = $this->db->query("select IDXPASIEN,IDXDAFTAR,TGL_MULAI,TGL_SELESAI,PETUGAS,STATUSID from t_orderpa
             where  IDXDAFTAR='".$idxdaftar."' and JENIS_PA='2' and KHASH='".$rlist['KHASH']."'");
                if ($ql->getNumRows() > 0 ) {
                      foreach ($ql->getResultArray() as $rl) {
                          $petugas_lab = $rl['PETUGAS'];
                          $tgl = @$rlab['TGL_MULAI'].' s/d '.@$rl['TGL_SELESAI'];
                          if ($rl['STATUSID']==1) {
                              $status = 'Proses Periksa';
                          } else {
                              $status = 'Selesai <input type="button" id="hasilpa_histo" class="btn btn-info btn-sm" value="Lihat Hasil Pa Histo"></td>';
                          }
                      }

                } else {
                    $petugas_lab = '';
                    $tgl = '';
                    $status = 'Belum Diproses <button kode="'.$rlist['KHASH'].'" id="btndel" class="btn btn-warning btn-sm">Batalkan</button>';
                 }
             ?> <?=$tgl?></td>
     <td><?php if ($petugas_lab!='') { echo $this->simrs->get_nama_karyawan($petugas_lab); } ?></td>
     <td><?php if ($rlist['KDDOKTER']!='') echo $this->simrs->get_nama_karyawan($rlist['KDDOKTER']); ?></td>
      <td class="text-bold" ><?=$status?></td>
      <td><button class="btn btn-default btn-sm" type="button" id="print_order" onClick="popUp('<?=base_url()?>rawatjalan/orderpa_histo_print?idp=<?=$rlist['IDXPASIEN']?>&idx=<?=$rlist['IDXDAFTAR']?>&print=ok&khash=<?=$rlist['KHASH']?>');"> <i class="fa fa-print"> </i> </button></td>
    </tr>
		 <?php endforeach; ?>
  </tbody>
</table>
						 <br>
             <label class="alert alert-danger"><strong>Jika Status Belum Diproses, dan akan melakukan penambahan atau koreksi atau membatalkan silahkan kontak petugas PA di lab</strong></label>
					<?php } else {
					  echo '<h5 class="pt-2 text-md text-danger">Belum Ada Data</h5>';	
	 				}
					?>	