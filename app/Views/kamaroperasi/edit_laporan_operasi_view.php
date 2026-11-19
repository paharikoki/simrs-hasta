<?php
//echo strlen($this->request->getGet('idx'));
if (strlen($idxdaftar)>'9' OR ctype_digit($idxdaftar)==FALSE) {
   echo 'no data';
    exit();
} 
else if (ctype_digit($idxpasien)==FALSE) {
    echo 'no data';
        exit();
} else {

    $idx=$idxdaftar;
    $idp=$idxpasien;
    $qpx = $this->mok->get_pasien_bykunjungan_ok($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
        $rpx = $qpx->getResultArray();
        $namapx = $rpx[0]['NAMA'];
        $idxdaftar = $rpx[0]['id_mrs'];
        $idxpasien =  $rpx[0]['id_mr'];
        $nomr= $rpx[0]['no_mr'];
        $cara_masuk= $rpx[0]['cara_masuk'];
        $perujuk = $rpx[0]['perujuk'];
        $nama_perujuk = $rpx[0]['nama_perujuk'];
		$umur_th = $rpx[0]['umur_thn'];
		$idkamar = $rpx[0]['id_kamar'];
        $namakamar = $rpx[0]['nama_kamar'];
        $kelas= $rpx[0]['kelas'];
        $idunit = $rpx[0]['id_unit'];
        $namaunit = $rpx[0]['nama_unit'];
			  
    } else {
        echo 'no data';
        exit();
    }
}  
?>
<?php $this->load->view(''.DIR_TPL.'header'); ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Laporan Operasi (RM-28)</h5>
                <?php
 $id = enc_dec(2,$this->request->getGet('id'));               
 $diag_qry = $this->mok->get_laporan_operasi_1($id);
 foreach ($diag_qry->getResultArray() as $dvd);
  $total_rows = $diag_qry->getNumRows(); 
 

$id= !empty($dvd['ID']) ? $dvd['ID'] :  '';
$idoperasi= (!empty($dvd['IDOPERASI']) OR @$dvd['IDOPERASI']!='') ? $dvd['IDOPERASI'] : '';
$nama_operasi	= !empty($dvd['NAMA_TINDAKAN']) ? $dvd['NAMA_TINDAKAN'] :'';
$idkamar_ok= !empty($dvd['IDKAMAR_OK']) ? $dvd['IDKAMAR_OK'] : '';
$jam_mulai	= !empty($dvd['JAM_MULAI']) ? $dvd['JAM_MULAI'] : '';
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : date('Y-m-d H:i');
$waktu	= !empty($dvd['WAKTU']) ? $dvd['WAKTU'] : '';
$jenis = !empty($dvd['JENIS_OP']) ? $dvd['JENIS_OP'] :'';
$diag_pra_bedah = !empty($dvd['DIAG_PRA_BEDAH']) ? $dvd['DIAG_PRA_BEDAH'] : '';
$diag_pasca_bedah = !empty($dvd['DIAG_PASCA_BEDAH']) ? $dvd['DIAG_PASCA_BEDAH'] : '';
$operator	= !empty($dvd['KDDOKTER']) ? $dvd['KDDOKTER'] : $this->session->userdata('user_id');
$anestesi = !empty($dvd['KDDOKTER_AN']) ? $dvd['KDDOKTER_AN'] : '';
$asisten_1= !empty($dvd['ASISTEN_1']) ? $dvd['ASISTEN_1'] : '';
$asisten_2 = !empty($dvd['ASISTEN_2']) ? $dvd['ASISTEN_2'] : '';
$instrumen = !empty($dvd['ID_INSTRUMEN']) ? $dvd['ID_INSTRUMEN'] : '';
$_arrvar_dokter = ['GOLONGAN_OP','JENIS_ANESTESI','JENIS_IMPLAN','PERDARAHAN','DRAIN_TAMPON','TRANFUSI','JARINGAN_SISI','KOMPLIKASI','DIKIRIM_PEMERIKSAAN',
'DIKIRIM_PEMERIKSAAN_YA','LAPORAN_RINCIAN','INSTRUKSI_PASCA'];
foreach ( $_arrvar_dokter as $val) :  
        ${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?@$dvd[''.$val.'']:'';
endforeach;		
$join_opeartor = !empty($dvd['JOIN_OPERATOR']) ? $dvd['JOIN_OPERATOR'] : '';
$created_by = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : '';
$created_date = !empty($dvd['CREATED_DATE']) ? $dvd['CREATED_DATE'] : '';
                ?>
                <div align="right">
 <input type="button" name="btnclose" id="btnclose" value="Close" class="btn btn-primary btn-sm"">
</div>
            </div>
            <div class="card-body">

<div class="content">
<?php if ($total_rows > 0) : ?>

  <form method="post" name="myform1" id="myform1" action="<?=base_url()?>kamaroperasi/save_add_laporan_operasi">
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar',$idkamar_ok)?>
                    <?=hidden_('txtjenis_layanan',6)?>
					<?=hidden_('txtID', $id)?>
                    <?=hidden_('txtIDOPERASI',$idoperasi)?> 
                    <?=hidden_('seljoin_op',$join_opeartor)?>
           <table width="100%" class="table table-bordered">
                <tr><td width="10%">No RM</td><td> : <?=$nomr?></td></tr>
                <tr><td>Nama</td><td> : <?=$namapx?></td></tr>
    </table>

    <?php include (APPPATH."Views/ok/forms/flaporan_operasi.php"); ?> 
    <div class="text-left p-2">
        <?php
					$button = btn_submit_small();
			 
      if ($total_rows > 0 ) {
           
          if ($created_by==$this->session->userdata('user_id')) {
            echo $button;
          }
         
         
      } 
        ?>
       
     
      </div>  
		</form>

  <?php endif; ?>      
 </div>               
           
            </div>
        </div> 
    </section>
 
<?php $this->load->view(''.DIR_TPL.'footer'); ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
  $(document).ready(function(){
  <?=$add_js?>
  $("#myform1").validate( {
ignore: [],
rules: {

               "txtlaporan": {
                    required: function(){CKEDITOR.instances.txtlaporan.updateElement();}
                },
                "txtinstruksi_pasca": {
                    required: function(){CKEDITOR.instances.txtinstruksi_pasca.updateElement();}
                }
	
},
messages : {

"txtlaporan": { required: "Harus Diisi"},
"txtinstruksi_pasca": { required: "Harus Diisi"}
},
errorPlacement: function(error, element) {

							if (element.attr("name")=="txtlaporan" && element.attr("name")=="txtinstruksi_pasca")
							{
												
									error.insertBefore("textarea.ckeditor");
							}

							else {
									error.insertAfter(element);
							}
				}
})

  $( "#txtjam_mulai" ).datetimepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    timeFormat: "HH:mm",
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txtjam_selesai" ).datetimepicker( "option", "minDate", selectedDate );
    }
  });
  $( "#txtjam_selesai" ).datetimepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy",
    timeFormat: "HH:mm", 
    yearRange: "-1:+1",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txtjam_mulai" ).datetimepicker( "option", "maxDate", selectedDate );
    }
  });

  <?php
$message=$this->session->flashdata('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
  window.close();
  window.opener.location.reload(true);
<?php }
?>


  $('#btnclose').on('click', function () {
    window.close();
    //$('#listdata').DataTable().ajax.reload();
    window.opener.location.reload(true);
  })

  });
</script>  
</body>
</html>