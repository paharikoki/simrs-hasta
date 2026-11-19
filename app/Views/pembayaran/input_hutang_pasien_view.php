<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();

$this->mreg = new Mreg();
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
                <h3 class="card-title text-bold">Input Hutang Pasien</h3>
            
            </div>
            <div class="card-body">
            <table width="100%" class="table table-bordered">
                <tr><td width="10%">No RM</td><td width="40%"> : <?=trim($this->request->getGet('nomr'))?></td>
							  </tr>
                <tr><td>Nama</td><td width="40%"> : <?=trim($this->request->getGet('nama'))?></td>
						</tr>
            </table>
<p>&nbsp;</p>
            <?php
           
$output = '';
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
    $judul = '<i class="fa fa-edit"></i> Edit';
    $collapse = ''; $card_element =  card_element();
    $id = enc_dec(2,$this->request->getGet('id'));
    $q =  $this->mreg->qhutangpasien($id);
    if (count($q->getResult()) > 0) {
      $rdata2 = $q->getResultArray();
      $IDT	=  $rdata2[0]['ID']; 
      $IDPASIEN	=  $rdata2[0]['IDXPASIEN'];
      $NOMR	= $rdata2[0]['NOMR'];
      $NAMA	= $rdata2[0]['NAMA'];
      $HUTANG	= $rdata2[0]['HUTANG'];
      $KETERANGAN	= $rdata2[0]['KETERANGAN'];
      $TGL_INPUT	= $rdata2[0]['TANGGAL'];
      
    }
} else {
    $judul = '<i class="fa fa-plus"></i> Add Data';  $card_element =  card_element_1();
    $TGL_INPUT=datenow();
    $IDT = '';
    $IDPASIEN = $this->request->getGet('idp');
    $NOMR = $this->request->getGet('nomr');
    $NAMA = trim($this->request->getGet('nama'));
    $HUTANG = $KETERANGAN = '';
    $collapse = '';
}

$output.='<section id="adddata" class="content">
    <div class="card '.$collapse.' card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;">'.$judul.'</a></h3>
      '.$card_element.'
    </div>
    <div class="card-body">';
$output.='   <form role="form" name="myform_hutang" id="myform_hutang" method="post">
      '.hidden_('txtID', $IDT).'
      '.hidden_('txtidp', $IDPASIEN).'
    <div class="row match-height pb-2">
        <div class="col-lg-2 col-md-2">'.text_datetime('txttgl', $TGL_INPUT, 'required','[Tanggal Input]').'</div>
        <div class="col-lg-2 col-md-2">'.text_('txtnorm', $NOMR, '8', 'required','[NO RM]').'</div>
        <div class="col-lg-3 col-md-3">'.text_('txtnama', $NAMA, '100', 'required','[Nama Pasien]').'</div>
        <div class="col-lg-2 col-md-2">'.text_number('txthutang', $HUTANG, '100', 'required','[Hutang Pasien]').'</div>
        <div class="col-lg-3 col-md-3">'.textarea_('txtketerangan', $KETERANGAN, '255','required','[Keterangan]').'</div>
    </div>
    <div class="row match-height pb-2">
        <div class="col-lg-4 col-md-4">'.btn_submit_small().'</div>
    </div>
</form>';         
        $output.='
    </div>
  </div>
</section>';
echo $output;
?>
<div class="text-md bold mt-2">List Hutang Pasien</div>
<table width="100%" class="table table-bordered table-striped" id="tblhutangpasien">
    <thead>
        <tr class="bg-info text-sm">
            <th width="5%">No</th>
            <th width="15%">Tgl Input</th>
            <th width="15%">Hutang</th>
            <th>Keterangan</th>
            <th width="10%">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $no=1; $total_hutang=0;
    $qdata = $this->mreg->qhutangpasien_by_idpasien($this->request->getGet('idp'));
    foreach ($qdata->getResultArray() as $rdata) :
        $total_hutang = $total_hutang + $rdata['HUTANG'];
    ?>
        <tr class="text-sm">
            <td><?=$no++?></td>
            <td><?=$rdata['TANGGAL']?></td>
            <td class="text-right"><?=numformat($rdata['HUTANG'],0)?></td>
            <td><?=$rdata['KETERANGAN']?></td>
            <td>
                <a href="<?=base_url('pembayaran/input_hutang?mod=edit&id='.enc_dec(1,$rdata['ID']).'&idp='.$rdata['IDXPASIEN'].'&nomr='.$NOMR.'&nama='.urlencode($NAMA))?>" class="btn btn-xs btn-info" title="Edit Data"><i class="fa fa-edit"></i></a>
                <a href="#" class="btn btn-xs btn-danger" title="Hapus Data" id="hapus_data" kode="<?=enc_dec(1,$rdata['ID'])?>"><i class="fa fa-trash"></i></a>
            </td>            
        </tr>
    <?php endforeach; ?>
    <tr>
        <td colspan="2" class="text-right"><b>Total Hutang Pasien</b></td>
        <td class="text-right"><b><?=numformat($total_hutang)?></b></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
    </tr>
    </tbody>
</table>
            </div>
        </div> 
    </section>
 
    <?=$this->include('tpl/footer_popup')?>
    <link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
$(document).ready(function(){
   <?=$add_js?>
 
   $( "#txttgl" ).datetimepicker({
  changeMonth: true,
  changeYear: true,
  yearRange: "-100:+0",
  dateFormat: "yy-mm-dd",
  timeFormat: "HH:mm"
  });

$('#tblhutangpasien tbody').on('click', 'a#hapus_data', function () {
		 if(confirm('Apakah anda mau menghapus data ini?')){
			var data = $(this).closest('tr')[0];
			var kode 	= $(this).attr('kode');
			$.post('<?=base_url()?>pembayaran/hutangpasien_del',{kode:kode})
			.done(function(data){
				toastr.success("Berhasil Hapus Data");
				window.location.reload();
                if (window.opener && !window.opener.closed) {
                    window.opener.location.reload();
                }

			})
			.fail(function(xhr){
				let msg = xhr.responseJSON?.error || "Gagal Hapus Data";
				toastr.error(msg)
			});
		 } 
		});

     $('#myform_hutang').validate({ onkeyup:false,submitHandler: function(form) { 
			var $this = $('button#save');
			$this.button('loading');
		   $.ajax({
				url: '<?=base_url()?>pembayaran/hutangpasien_save_1',
				type: 'POST',
				data: $('form').serialize(),
				success:function(response) {
				var res = response;
				
				/*$('#hasilsimpan').html(res).fadeIn();
				$('#hasilsimpan').html(res).fadeOut(4000);*/
				toastr.success('Simpan Data Sukses');
				 $this.button('reset');
				 if ($('#txtID').val()=='' ) {
					$('input[type="text"],textarea').val('');
				 }
				
				window.location.reload();
                if (window.opener && !window.opener.closed) {
                    window.opener.location.reload();
                }
		  },
				error: function(xhr) { //alert('Gagal Simpan Data'); 
					let msg = xhr.responseJSON?.error || "Gagal Simpan Data";
					toastr.error(msg);
				},
				
		   })
		   return false;
		   },
		   errorElement: 'span',
		   errorPlacement: function (error, element) {
			 error.addClass('invalid-feedback');
			 element.closest('.form-group').append(error);
			 
		   },
		   highlight: function (element, errorClass, validClass) {
			 $(element).addClass('is-invalid');
			
		   },
		   unhighlight: function (element, errorClass, validClass) {
			 $(element).removeClass('is-invalid');
			
		   }});      
	
});



       


</script>
</body>
</html>