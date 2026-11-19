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
	 <h5 class="pt-3 border-bottom">Data Upload Dokumen</h5>
            <?php
	 $qlist = $this->mpenunjang->riwayat_penunjang_lainnya($idp);
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>					
 <table width="100%" class="table table-bordered table-hover table-striped" id="datalist">
  <thead>
      <tr class="bg-teal">
      <td width="20%">Tgl Pemeriksaan</td>
      <td width="20%">Judul</td>
      <td width="15%">Jenis</td>
      <td width="15%">Nama Instansi</td>
			<td width="15%">Pemeriksa</td>
      <td width="15%">File</td>
     
    </tr>
	</thead>	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
      <td width="20%" data-order="<?=date('Y-m-d H:i',strtotime($rlist['TGL_PEMERIKSAAN']))?>"><?=date('d-m-Y H:i',strtotime($rlist['TGL_PEMERIKSAAN']))?></td>
      <td width="20%"><?=$rlist['JUDUL']?></td>
      <td width="15%"><?php $array_item = jenis_dokumen_penunjang(); echo extract_radio_single_1($rlist['JENIS'], $array_item); 
      
      if ($rlist['JENIS']=='9' OR $rlist['JENIS']=='10' OR $rlist['JENIS']=='11' OR $rlist['JENIS']=='12') { 
        echo '<br><a target="_blank" href="'.base_url().'prints/print_stiker_obat?idx='.$rlist['IDXDAFTAR'].'&idp='.$idp.'&print=ok" class="btn btn-xs btn-default" title="Cetak Stiker" target="_blank">
        <i class="fa fa-print"></i> Cetak Stiker</a>'; 
     }
      
      ?></td>
      <td width="15%"><?=$rlist['NAMA_INSTANSI']?></td>
			<td width="15%"><?=$rlist['PEMERIKSA']?></td>
      <td width="15%"><?php $filedisplay=''; if  ($rlist['TYPE']=='1') {
					$filedisplay ='<img src="'.UPLOAD_URL.'files/penunjang_lainnya/thumb/t_'.$rlist['NAMA_FILE'].'" width="100">';

				} else {
					if ($rlist['FILETYPE']=='xls' || $rlist['FILETYPE']=='xlsx') {
						$filedisplay ='<i class="fa fa-file-excel fa-3x"> </i>';	
					} else if ($rlist['FILETYPE']=='zip' || $rlist['FILETYPE']=='rar') {
						$filedisplay ='<i class="fa fa-file-archive fa-3x"> </i>';	
					} else if ($rlist['FILETYPE']=='pdf' ) {
						$filedisplay ='<i class="fa fa-file-pdf fa-3x"> </i>';	
					}
				} 
		 $add_btn = '
				<a href="'.UPLOAD_URL.'files/penunjang_lainnya/'.$rlist['NAMA_FILE'].'" target="_blank" class="btn btn-info btn-sm">Lihat File</a>
				';
				 echo $filedisplay.'<br>'.$add_btn;
				 ?></td>
     
    </tr>
		 <?php endforeach; ?>
  </tbody>
</table>
					<?php } else {
					  echo '<h5 class="pt-2 text-md text-danger">Belum Ada Data</h5>';	
	 				}
					?>	
						