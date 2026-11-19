<?php
use App\Models\Mapp;
use App\Models\Mranap;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mranap = new Mranap();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->db = db_connect();

//echo strlen($this->request->getGet('idx'));

if (ctype_digit($this->request->getGet('ida'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
    exit();
} else {

    $ida = trim($this->request->getGet('ida'));
    $idt = trim($this->request->getGet('idt'));
    $qpx = $this->mranap->get_pasien_ranap($ida);
    if (count($qpx->getResult()) > 0 ) {
      //if ($qpx->getResult()) {
        $rpx = $qpx->getResult('array');
        $ida = $rpx[0]['ID_ADMISSION'];
        $idxdaftar = $rpx[0]['IDXDAFTAR'];
        $idxpasien =  $rpx[0]['IDXPASIEN'];
        $namapx = $rpx[0]['namapasien'];
        $norawat = $rpx[0]['NORAWAT'];
        $nomr= $rpx[0]['NOMR'];
        $umur_th = $rpx[0]['UMUR'];
        $umur_th_only = trim(substr($umur_th, 0, 3));
        $kdrujuk = $rpx[0]['KDRUJUK'];
		$kdpoly = $idkamar  = $rpx[0]['IDRUANG'];
        $dpjp =  $rpx[0]['DOKTERPJ'];
		$namakamar =  $rpx[0]['namakamar'];
        $nott = $rpx[0]['NOTT'];
        $kelaskamar = $rpx[0]['kelaskamar'];
        $idcarabayar = $rpx[0]['KDCARABAYAR'];
        $carabayar =  $rpx[0]['carabayar'];
        $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
        $idkelompok_pasien =  $rpx[0]['IDKELOMPOK_PASIEN'];
        $cara_masuk = $rpx[0]['KDRUJUK'];
        $kelas = $rpx[0]['KELAS_RAWAT'];
        $tgl_masukrs_awal = $rpx[0]['TGL_MASUKRS_AWAL'];
        $tgl_masukrs = $rpx[0]['TGL_MASUKRS'];
        $titipan = $rpx[0]['IS_TITIPAN'];
        $kelas_asal = $rpx[0]['KELAS_ASAL'];
        $alamat = $rpx[0]['ALAMAT'];
        $idkecamatan = $rpx[0]['IDKECAMATAN'];
        $status_masuk = $rpx[0]['statusmasuk'];
        $status_keluar = $rpx[0]['statuskeluar'];
    } else {
        return redirect()->to(base_url('rawatinap'));
        exit();
    }
}  
?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Jawaban Konsultasi </h3>
            
            </div>
            <div class="card-body">
            <div align="right">&nbsp; <input type="button" name="back" id="close" value="Close" class="btn btn-warning btn-sm" onClick="javascript:window.close();">
</div><br>
<div class="content">
<table width="100%" class="table table-bordered">
                <tr><td width="10%" valign="top">No RM</td>
                  <td width="40%" valign="top"><?=$nomr?></td>
                  <td width="10%" valign="top">TGL MRS AWAL</td>
                  <td valign="top"><?php echo dateformatindo($tgl_masukrs_awal); ?></td>
                </tr>
                <tr><td valign="top">Nama</td>
                  <td width="40%" valign="top"><?=$namapx?></td>
                  <td width="10%" valign="top">Kamar / NOTT</td>
                  <td valign="top"> <?=$namakamar?> / <?=$nott?> </td>
                </tr>
            </table>
            <?php
$q = $this->mrajal->get_konsul_dokter($idt);
if ($q->getNumRows() > 0 ) {
foreach ($q->getResultArray() as $row)	
?>
                                
<form method="post" name="form_cppt" id="form_cppt" action="<?=base_url('rawatinap/save_jawaban_konsul')?>"> 
<?=hidden_('txtidxdaftar',$idxdaftar)?>
<?=hidden_('txtidxpasien',$idxpasien)?>
<?=hidden_('txtidkamar',$idkamar)?>
<?=hidden_('txtnott',$nott)?>
<?=hidden_('txtjenis_layanan', '4')?>
<?=hidden_('txtidt', $row['ID'])?>		
<?=hidden_('txtida', $ida)?>	
     <table class="table table-bordered table-hover">
	<tr>
		<td width="50%"><strong><u>FORM KONSULTASI </u></strong></td>
		<td width="50%"><strong><u>JAWABAN KONSULTASI (Tulis-Baca Ulang-Konfirmasi)</u></strong></td>
	</tr>
	<tr>
		<td> 
        <strong>Pengirim : </strong>
        <?php
        echo $this->simrs->get_nama_karyawan($row['CREATED_BY']);
        ?>
       <br>
        <strong>Kepada : </strong>
      <?php
      echo $this->simrs->get_nama_karyawan($row['KDDOKTER']);
    //   $qd = $this->mapp->dokter_emp_1($row['KDDOKTER']);
    //   if ($qd->getNumRows() > 0 ) :
    //     $rd = $qd->getResultArray();
    //     echo $rd[0]['NAMA'];
    //   endif; 
      ?>
  <br>
		<p>
	<strong>Tanggal dan Jam Konsul: </strong>
		<?=date('d-m-Y H:i:s', strtotime($row['TANGGAL']))?>
                      
                   </p>

        <p><strong>S-B-A-R :</strong> <?=$row['SITUATION']?></p>
      
		</td>
		<td valign="top">
        <?php if ( trim($row['JAWABAN'])!='') {  echo '<strong>JAWABAN : </strong>'. $row['JAWABAN']; ?>
          <?=hidden_('txtjawaban', $row['JAWABAN'])?>	

 <?php } else { ?> 
 <textarea class="form-control input-sm" name="txtjawaban" id="txtjawaban" >
 </textarea>
  <?php } ?>
 <br><br>
      <p>Tanggal Verifikasi : 
                  <?php $tgljawab = ($row['TGL_JAWAB']!='')?$row['TGL_JAWAB']:datenow(); ?>
                  <?=text_datetime('txttgl',$tgljawab,$maxchar='20','required','[Tanggal Verifikasi]')?></p> 
                   

 <br>
   <label class="checkbox-inline"> <input type="checkbox" name="txtcatatan" id="txtcatatan" value="1" class="simple" <? if(trim($row['TAMBAHAN_JAWABAN'])!='') echo 'checked'; else echo ''; ?>> Tambahkan Catatan </label>
   
   <textarea class="form-control input-sm" name="txttambah_jawaban" id="txttambah_jawaban"><?=@$row['TAMBAHAN_JAWABAN']?></textarea>
 <br>
   &nbsp;<br>
   <?php $button=' <input type="submit" name="save" class="btn btn-primary btn-sm" value="Simpan sebagai Verifikasi">';
 if (session()->get('idp')==$row['KDDOKTER']) {
								    echo $button;
									} else {
									echo '';
									}
			 ?>
   </td>
	</tr>
</table>         
</form>
<p>&nbsp;</p>
<?php } ?>
</div>               
            </div>
        </div> 
    </section>
 
    <?=$this->include('tpl/footer_popup')?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 

<script type="text/javascript">
$(document).ready(function(){
$('#form_cppt').validate();
$( "#txttgl").datetimepicker({
  changeMonth: true,
  changeYear: true,
  yearRange: "-2:+0",
  dateFormat: "yy-mm-dd",
  timeFormat: "HH:mm"
});

<?php
if (trim(@$row['TAMBAHAN_JAWABAN'])!='') { ?>
$('#txttambah_jawaban').show();
<?php } else { ?>
$('#txttambah_jawaban').hide();
<?php } ?>
$('input#txtcatatan').on('change', function(event){
     event.preventDefault();
     	var val_cek = $('input:checkbox[name=txtcatatan]:checked'); 
	  if(val_cek.val()==1) {  
	    $("#txttambah_jawaban").show();
      $("#txttambah_jawaban").addClass('required');
	  } else {
		  $("#txttambah_jawaban").hide(); 
	    $("#txttambah_jawaban").removeClass('required');
	    $("label[for=txttambah_jawaban]").hide();
	  }
    });

}) 
</script>
</body>
</html>