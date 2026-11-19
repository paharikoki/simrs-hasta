<?php
$this->db = $this->load->database( 'default', true );
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    redirect(base_url('rawatjalan'), 'refresh');
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        redirect(base_url('rawatjalan'), 'refresh');
        exit();
} else {

    $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
	$jenis=trim($this->request->getGet('jenis'));
    $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
        $rpx = $qpx->getResultArray();
        $namapx = $rpx[0]['NAMA'];
        $idxdaftar = $rpx[0]['id_mrs'];
        $idxpasien =  $rpx[0]['id_mr'];
        $nomr= $rpx[0]['no_mr'];
        $cara_masuk= $rpx[0]['cara_masuk'];
        $perujuk = $rpx[0]['perujuk'];
        $nama_perujuk = $rpx[0]['nama_perujuk'];
        $tgl_mrs = $rpx[0]['tgl_mrs'];
        $tgllahir = dateformatindo($rpx[0]['tgl_lahir'],71);
        $umur_th = $rpx[0]['umur_thn'];
        $nama_kamar = $rpx[0]['nama_kamar'];
        $kdpoly = $rpx[0]['id_kamar'];
        $carabayar = $rpx[0]['pembayaran'];
    
			
		

			
    } else {
        redirect(base_url('rawatjalan'), 'refresh');
        exit();
    }
} 
?>
<html>
	<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
<style>

@page {
    margin-left: 0.5cm;
	margin-right: 0.5cm;
}

</style>
<?php 
if ($this->request->getGet('print') && $this->request->getGet('print')=='ok') {
 

?> 
<script type="text/javascript">
var lama = 1000000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}

</script>
<body OnLoad="Tutup()">
<?php
} else {
echo '<body>';
}

			  
    include APPPATH.'Views/inc.header_label.php'; 
	
		?>
       
        <table width="100%" border="0" class="font12">
         
          <tr>
            <td align="center"><strong><u>STIKER OBAT</u></strong></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
          </tr>
          
          <tr>
            <td>
            <?php
	 $qlist = $this->mpenunjang->qpenunjang_lainnya('0',$idxpasien,$idxdaftar);		
	 if ( $qlist->getNumRows() > 0 )	 {				
	?>					
 <table width="100%" border="1" cellpadding="2" cellspacing="0" class="font11">

    <tr valign="top" class="font12">

      <td width="10%">Tgl Pemeriksaan</td>
      <td width="15%">Jenis</td>
      <td width="55%" halign="center">File</td>
      <td width="20%">Penginput</td>
    </tr>
	
	 <tbody>
		 <?php
		 foreach ($qlist->getResultArray() as $rlist) :
		 ?>
    <tr>
      <td valign="top"><?php echo $rlist['TGL_PEMERIKSAAN'];?></td>
      <td valign="top"><?php $array_item = jenis_dokumen_penunjang(); echo extract_radio_single_1($rlist['JENIS'], $array_item); 
      ?></td>
  	    <td align="center" valign="top"><?php $filedisplay=''; 
				$filedisplay ='<img src="'.UPLOAD_URL.'files/penunjang_lainnya/'.$rlist['NAMA_FILE'].'" width="300">';

			
				 echo $filedisplay;
				 ?></td>
          
              
           <td valign="top"><?=$this->simrs->get_nama_karyawan(@$rlist['CREATED_BY'])?></td>
    </tr>
		 <?php endforeach; ?>
  </tbody>
</table>
					<?php } else {
					  echo '<h5 class="pt-2 text-md text-danger">Belum Ada Data</h5>';	
	 				}
					?>	
	
            </td>
          </tr>
         
        </table>
        </table>
        <br>
        <table width="100%" border="0" class="font12">
          <tr>
            <td colspan="2" rowspan="6" valign="bottom" align="left" class="font11">
            &nbsp; &nbsp; ID PASIEN <br><img alt="<?=$idxpasien?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$idxpasien?>" width="150"/>  
            <p class="font14">&nbsp;</p><br><p>&nbsp;</p><em>dicetak oleh <?=$this->session->userdata('user_fullname')?>, tgl <?=date('d-m-Y H:i:s') ?></em></td>
            <td width="40%" valign="top">Kepanjen, <?php echo dateformatindo($tgl_mrs,2); ?></td>
          </tr>
          <tr>
            <td width="40%" valign="top"></td>
          </tr>
          <tr>
            <td width="40%" valign="top"></td>
          </tr>
       
          <tr>
            <td width="40%" valign="top"></td>
          </tr>
       
        </table>

</body>
</html>