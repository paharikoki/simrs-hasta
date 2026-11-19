<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mok;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
use Config\App;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mok = new Mok();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
if (ctype_digit($id)==FALSE) {
  echo 'no data';
  exit();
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
                <h5 class="card-title">Set Rencana Operasi</h5>
                <div align="right">
 <input type="button" name="btnclose" id="btnclose" value="Close" class="btn btn-primary btn-sm"">
</div>
            </div>
            <div class="card-body">

<div class="content">
  <?php
  $qok = $this->mok->get_order_ok($id);
  if ($qok->getNumRows() > 0 ) {
    $rok = $qok->getResultArray();
    $id = $rok[0]['ID'];
    $idxdaftar = $rok[0]['IDXDAFTAR'];
    $idxpasien = $rok[0]['IDXPASIEN'];
    $namapx = $rok[0]['NAMA'];
    $nomr  = $rok[0]['NOMR'];
    $tgl = ($rok[0]['TANGGAL_RENCANA_SET']!='')?$rok[0]['TANGGAL_RENCANA_SET']:$rok[0]['TANGGAL_RENCANA'];
    $diagnosa = $rok[0]['DIAGNOSA'];
    $idkamar = $rok[0]['IDRUANG'];
    $nott = $rok[0]['NOTT'];
    $jenis = $rok[0]['JNSOPERASI'];
    $nama_operasi = $rok[0]['NAMA_OPERASI'];
    $operator = $rok[0]['ID_OPERATOR'];
    $operator1 = $rok[0]['ID_OPERATOR_1'];
    $anestesi = $rok[0]['ID_ANESTESI'];
    $asisten_1 = $rok[0]['ID_ASISTEN_1'];
    $asisten_2= $rok[0]['ID_ASISTEN_2'];
    $instrumen = $rok[0]['ID_INSTRUMEN'];
    $setby = $rok[0]['SET_BY'];
    $jenis_layanan =  $rok[0]['JENIS_LAYANAN'];
    $idkamar_ok = $rok[0]['IDKAMAR_OK'];
    $nott_ok = $rok[0]['NOTT_OK'];
    $drpengirim = $rok[0]['DRPENGIRIM'];
    $JOIN_OPERATOR = $rok[0]['JOIN_OPERATOR'];
  
  } else {
    $id = $namapx = $nomr = $idxdaftar = $idxpasien = $idkamar = $nott = $jenis = $jenis_layanan = $nott_ok = '';
    $tgl =  datenow();
    $diagnosa = $drpengirim = $nama_operasi = $operator =  $operator1 = $anestesi = $asisten_1 = $asisten_2 = $instrumen = $setby = $idkamar_ok =  '';
    $JOIN_OPERATOR = '0';
    
  }
 
    $message=session()->getFlashdata('message');
    echo $message == '' ? '' : '<div class="alert alert-success alert-dismissable ">
    <a href="#" class="close" data-dismiss="alert" aria-label="close">X</a>' .$message.'</div>';
  ?>

  <form method="post" name="myform1" id="myform1" action="<?=base_url()?>kamaroperasi/save_setrencana_operasi">
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar',$idkamar)?>
          <?=hidden_('txtnott',@$nott)?>
          <?=hidden_('txtjenis_layanan',$jenis_layanan)?>
					<?=hidden_('txtID', $id)?>
  <table width="100%" class="table table-bordered">
          <tr><td width="10%">No RM</td><td> : <?=$nomr?></td></tr>
          <tr><td>Nama</td><td> : <?=$namapx?></td></tr>
  </table>
<?php include APPPATH.'Views/okrajal/forms/fsetrencana_ok.php'; ?>
<br>
<?php
if ($setby!='') echo '<p class="text-red"><b>Order ini telah di proses oleh '.$this->simrs->get_nama_karyawan($setby).' pada '.date('d-m-Y H:i:s',strtotime($rok[0]['SET_DATE'])).'</b></p>';
         if ($setby=='') {
          echo btn_submit();
         }
         else if ($setby==session()->get('idp')) {
          echo btn_submit();
         } else {
          echo '';
         }  
        
        ?>
		</form>
 </div>               
           
            </div>
        </div> 
    </section>
 
<?=$this->include('tpl/footer_popup')?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
  $(document).ready(function(){
  <?=$add_js?>
  $( "#txttgl_rencana" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "dd-mm-yy",
timeFormat: "HH:mm"
});
  $('#myform1').validate();
  $('#btnclose').on('click', function () {
    window.close();
    //$('#listdata').DataTable().ajax.reload();
    window.opener.location.reload(true);
  })

  });
</script>  
</body>
</html>