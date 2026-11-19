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
//echo strlen($this->input->get('idx'));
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
  $qpx = $this->mrajal->get_pasien_bykunjungan($idx,$idp);
  if (count($qpx->getResult()) > 0 ) {
    //if ($qpx->getResult()) {
      $rpx = $qpx->getResult('array');
      $namapx = $rpx[0]['NAMA'];
      $idxdaftar = $rpx[0]['IDXDAFTAR'];
      $idxpasien =  $rpx[0]['IDXPASIEN'];
      $norawat = $rpx[0]['NORAWAT'];
      $nomr= $rpx[0]['NOMR'];
      $umur_th = $rpx[0]['UMUR'];
      $umur_th_only = trim(substr($umur_th, 0, 3));
      $kdrujuk = $rpx[0]['KDRUJUK'];
     $kdpoly = $idkamar  = $rpx[0]['KDPOLY'];
      $kddokter =  $rpx[0]['KDDOKTER'];
      $dpjp =  $rpx[0]['DPJP'];
  $namaklinik =  $rpx[0]['namaklinik'];
      $idcarabayar = $rpx[0]['IDCARABAYAR'];
      $carabayar =  $rpx[0]['carabayar'];
      $kunjungan = ($rpx[0]['PASIENBARU']=='1')?'Baru':'Lama';
      $idkelompok_pasien =  $rpx[0]['ID_KELOMPOK_PASIEN'];
      $kelompok_pasien =  $rpx[0]['namakelompok'];
      $cara_masuk = $rpx[0]['KDRUJUK'];
      $transportasi = $rpx[0]['TRANSPORTASI_DATANG'];
      $transportasi_lain = $rpx[0]['TRANSPORTASI_DATANG_LAIN'];
      $kelas = $rpx[0]['KELAS_RAWAT'];
  } else {
      return redirect()->to(base_url('okrajal'));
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
               
                <?php
                 $koderm = 'RM-28';
                 echo '<h5 class="card-title">Add Form Laporan Operasi ('.$koderm.')</h5>';
 $diag_qry = $this->mok->qlaporan_operasi($idxdaftar,$idxpasien); 
 foreach ($diag_qry->getResultArray() as $dvd);
  $total_rows = $diag_qry->getNumRows(); 
 

 $sql1 = $this->mok->get_operasi_1($idxdaftar,$idxpasien);
  foreach ($sql1->getResultArray() as $rdata);	

$id= !empty($dvd['ID']) ? $dvd['ID'] :  '';
$idoperasi= (!empty($dvd['IDOPERASI']) OR @$dvd['IDOPERASI']!='') ? $dvd['IDOPERASI'] :  $rdata['ID'];
$nama_operasi	= !empty($dvd['NAMA_TINDAKAN']) ? $dvd['NAMA_TINDAKAN'] : $rdata['NAMA_TINDAKAN'];
$idkamar_ok= !empty($dvd['IDKAMAR_OK']) ? $dvd['IDKAMAR_OK'] :  $rdata['IDKAMAR_OK'];
$nott_ok= !empty($dvd['NOTT_OK']) ? $dvd['NOTT_OK'] :  $rdata['NOTT_OK'];

$jam_mulai	= !empty($dvd['JAM_MULAI']) ? $dvd['JAM_MULAI'] : $rdata['JAM_MULAI'];
$jam_selesai	= !empty($dvd['JAM_SELESAI']) ? $dvd['JAM_SELESAI'] : date('Y-m-d H:i');
$waktu	= !empty($dvd['WAKTU']) ? $dvd['WAKTU'] : '';
$jenis = !empty($dvd['JENIS_OP']) ? $dvd['JENIS_OP'] : $rdata['JENIS_OP'];
$diag_pra_bedah = !empty($dvd['DIAG_PRA_BEDAH']) ? $dvd['DIAG_PRA_BEDAH'] : $rdata['DIAG_PRA_BEDAH'];
$diag_pasca_bedah = !empty($dvd['DIAG_PASCA_BEDAH']) ? $dvd['DIAG_PASCA_BEDAH'] : '';
$operator	= !empty($dvd['KDDOKTER']) ? $dvd['KDDOKTER'] : session()->get('idp');
$anestesi = !empty($dvd['KDDOKTER_AN']) ? $dvd['KDDOKTER_AN'] : $rdata['KDDOKTER_AN'];
$asisten_1= !empty($dvd['ASISTEN_1']) ? $dvd['ASISTEN_1'] : $rdata['ASISTEN_1'];
$asisten_2 = !empty($dvd['ASISTEN_2']) ? $dvd['ASISTEN_2'] : $rdata['ASISTEN_2'];
$instrumen = !empty($dvd['ID_INSTRUMEN']) ? $dvd['ID_INSTRUMEN'] : $rdata['ID_INSTRUMEN'];
$_arrvar_dokter = ['GOLONGAN_OP','JENIS_ANESTESI','JENIS_IMPLAN','PERDARAHAN','DRAIN_TAMPON','TRANFUSI','JARINGAN_SISI','KOMPLIKASI','DIKIRIM_PEMERIKSAAN',
'DIKIRIM_PEMERIKSAAN_YA','LAPORAN_RINCIAN','INSTRUKSI_PASCA'];
foreach ( $_arrvar_dokter as $val) :  
        ${$val} = (!empty($dvd[''.$val.'']) OR @$dvd[''.$val.'']!='')?'':'';
endforeach;		
$join_opeartor = !empty($dvd['JOIN_OPERATOR']) ? $dvd['JOIN_OPERATOR'] : $rdata['JOIN_OPERATOR'];
$created_by = !empty($dvd['CREATED_BY']) ? $dvd['CREATED_BY'] : '';
$created_date = !empty($dvd['CREATED_DATE']) ? $dvd['CREATED_DATE'] : '';
                ?>
                <div align="right">
 <input type="button" name="btnclose" id="btnclose" value="Close" class="btn btn-primary btn-sm"">
</div>
            </div>
            <div class="card-body">

<div class="content">
  

  <form method="post" name="myform1" id="myform1" action="<?=base_url()?>okrajal/save_add_laporan_operasi">
          <?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidkamar', $idkamar)?>
          <?=hidden_('txtnott', @$nott)?>
          <?=hidden_('txtidkamar_ok', @$idkamar_ok)?>
          <?=hidden_('txtnott_ok', @$nott_ok)?>
					<?=hidden_('txtjenis_layanan', '3')?>
					<?=hidden_('txtkelas',$kelas)?>	
			 		<?=hidden_('txtkode_rm',$koderm)?> 
          <?=hidden_('txtID','')?> 
          <?=hidden_('txtIDOPERASI',$idoperasi)?> 
          <?=hidden_('seljoin_op',$join_opeartor)?>
          <?=hidden_('txtmod_edit',$mod_edit)?>
           <table width="100%" class="table table-bordered">
                <tr><td width="10%">No RM</td><td> : <?=$nomr?></td></tr>
                <tr><td>Nama</td><td> : <?=$namapx?></td></tr>
    </table>

    <?php include (APPPATH."Views/okrajal/forms/flaporan_operasi.php"); ?> 
    <div class="text-left p-2">
        <?php
					$button = btn_submit_small();
			 
      if ($total_rows > 0 ) {
         
          echo $button;
         
      } else {
          if ( session()->get( 'idprofesi' ) == '6'
          OR session()->get( 'idprofesi' ) == '4' ) {
          echo $button;
          } else {
          echo '';
        }
      }
        ?>
       </div>  
		</form>
 </div>               
           
            </div>
        </div> 
    </section>
 
<?=$this->include('tpl/footer_popup')?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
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
$message=session()->get('message');
if ($message!='') { ?>
toastr.options.positionClass = 'toast-bottom-full-width'; 
toastr.success('<?=$message?>');
// window.close();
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