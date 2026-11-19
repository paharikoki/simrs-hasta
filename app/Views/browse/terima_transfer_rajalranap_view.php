<?php
use App\Models\Mapp;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();

//echo strlen($this->request->getGet('idx'));

?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Penerima Transfer Pasien Rawat Jalan ke Rawat Inap </h3>
            
            </div>
            <div class="card-body">
            <div align="right">&nbsp; <input type="button" name="back" id="close" value="Close" class="btn btn-warning btn-sm" onClick="javascript:window.close();">
</div><br>
<?php
    $idt = trim($this->request->getGet('idt'));
     $sql2 = $this->db->query("SELECT *
     FROM t_transfer_internal
     WHERE ID='".$idt."' and STATUSID='1'");
     $total_rows = $sql2->getNumRows();
     foreach ($sql2->getResultArray() as $rdata2);

$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$idxdaftar	= !empty($rdata2['IDXDAFTAR']) ? $rdata2['IDXDAFTAR'] : '';
$idxpasien	= !empty($rdata2['IDXPASIEN']) ? $rdata2['IDXPASIEN'] : '';
$TGL_TRANSFER = !empty($rdata2['TGL_TRANSFER']) ? $rdata2['TGL_TRANSFER'] : datenow();
$TGL_TERIMA = !empty($rdata2['TGL_TERIMA']) ? $rdata2['TGL_TERIMA'] : datenow();
$ALASAN_TRANSFER= !empty($rdata2['ALASAN_TRANSFER']) ? $rdata2['ALASAN_TRANSFER'] : '';

$CREATED_BY	= !empty($rdata2['CREATED_BY']) ? $rdata2['CREATED_BY'] : '';
$IDRUANG_ASAL= !empty($rdata2['IDRUANG_ASAL']) ? $rdata2['IDRUANG_ASAL'] : '';
if ($IDRUANG_ASAL!='') {
	$qkamar = $this->mapp->qpoly($IDRUANG_ASAL);
	$rkamar = $qkamar->getResultArray();
	$namakamar_asal = @$rkamar[0]['NAMA'];
}	else {					
	$namakamar_asal ='';
}
$NOTT_ASAL= !empty($rdata2['NOTT_ASAL']) ? $rdata2['NOTT_ASAL'] : '';
$KELAS_RAWAT_ASAL= !empty($rdata2['KELAS_RAWAT_ASAL']) ? $rdata2['KELAS_RAWAT_ASAL'] : $kelas;
						
$IDRUANG_TUJUAN= !empty($rdata2['IDRUANG_TUJUAN']) ? $rdata2['IDRUANG_TUJUAN'] : '';
if ($IDRUANG_TUJUAN!='') {
  $qkamar = $this->mapp->qkamarkelas($IDRUANG_TUJUAN);
  $rkamar = $qkamar->getResultArray();
  $namakamar_tujuan = @$rkamar[0]['NAMA'];
}	else {					
  $namakamar_tujuan ='';
}
$NOTT_TUJUAN= !empty($rdata2['NOTT_TUJUAN']) ? $rdata2['NOTT_TUJUAN'] : '';
$KELAS_RAWAT_TUJUAN= !empty($rdata2['KELAS_RAWAT_TUJUAN']) ? $rdata2['KELAS_RAWAT_TUJUAN'] : '';
$_arrvar_perawat = array('NADI_AFTER',
'TENSI_DIASTOLE_AFTER',														 
'SUHU_AFTER',
'TENSI_AFTER',
'SPO2_AFTER',
'PERNAFASAN_AFTER',
'GCS_AFTER',
'NYERI_AFTER',
'PUPIL_AFTER',
'REFLEK_CAHAYA_AFTER',
'TENSI_DIASTOLE',
'TENSI_DIASTOLE_AFTER',
'PETUGAS_PEMINDAH'											
);

  foreach ( $_arrvar_perawat as $val) :  
		 ${$val} = (!empty($rdata2[''.$val.'']) OR @$rdata2[''.$val.'']!='')?@$rdata2[''.$val.'']:'';
  endforeach;
  $NADI_NOTE_AFTER  = 	(!empty($rdata2['NADI_NOTE_AFTER']) OR @$rdata2['NADI_NOTE_AFTER']!='')  ? $rdata2['NADI_NOTE_AFTER'] : '1';
  $PETUGAS_PENERIMA = (!empty($rdata2['PETUGAS_PENERIMA']) OR @$rdata2['PETUGAS_PENERIMA']!='')?@$rdata2['PETUGAS_PENERIMA']:session()->get('idp');
  $PENERIMA_FORMBY = (!empty($rdata2['PENERIMA_FORMBY']) OR @$rdata2['PENERIMA_FORMBY']!='')?@$rdata2['PENERIMA_FORMBY']:'';
  $PENERIMA_CREATED_DATE = (!empty($rdata2['PENERIMA_CREATED_DATE']) OR @$rdata2['PENERIMA_CREATED_DATE']!='')?@$rdata2['PENERIMA_CREATED_DATE']:'';
?>

<form name="myform" id="myform" method="post" action="<?=base_url('browse/terima_transfer_save')?>">
            <?=hidden_('txtID',$IDT)?>
            <?=hidden_('txtidxdaftar',$idxdaftar)?>
            <?=hidden_('txtidxpasien',$idxpasien)?>
            <?=hidden_('txtpenerima_formby',$PENERIMA_FORMBY)?>
            <?php include (APPPATH."Views/ranap/forms/terima_transfer.php"); ?>
        <div class="box-footer pt-2 pb-2">
        <?php
        $button = btn_submit_small();
        //echo $button;

        if (  $PENERIMA_FORMBY =='' ){
            echo $button;
        } else {
            if ( $PENERIMA_FORMBY == session()->get( 'idp' ) ) {
              echo $button;
            } else {
              echo '';
            }
            
        }
          if ($PENERIMA_FORMBY!='') {
            echo '<p class="pt-2"><em>Form Terima Transfer di buat oleh '.$this->simrs->get_nama_karyawan($PENERIMA_FORMBY).' pada tgl. '.$PENERIMA_CREATED_DATE.'</em></p>';
          }  
        ?>
						</div>
					
        </form>

            </div>
        </div> 
    </section>
 
    <?=$this->include('tpl/footer_popup')?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 

<script type="text/javascript">
$(document).ready(function(){
    <?=$add_js?>
    $('form#myform').validate();

    $( "#txttgl_terima" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

$('#btnclose').on('click', function () {
    window.close();
    window.opener.location.reload(true);
  })
<?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
}) 
</script>
</body>
</html>