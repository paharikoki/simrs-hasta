<?php

use App\Helpers\BpjsHelper;
use App\Models\Mapp;
use App\Models\Mreg;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->helper = new BpjsHelper();
$this->db = db_connect();
$this->dbfarmasi = db_connect('dbfarmasi');
?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Proses Bill Farmasi Non Pasien <input type="button" name="close" id="close" value="Close" class="pull-right btn btn-primary btn-sm"> </h3> 
            
            </div>
            <div class="card-body">
<?php
$id = trim($this->request->getGet('idbill'));
$q = $this->dbfarmasi->query("select b.*,a.* from v_bill_nonpasien a left join t_bayar_nonpasien b on a.ID=b.IDBILL_OBAT where a.ID='".$id."' order by a.ID desc limit 1");
if ($q->getNumRows() > 0) {
	$row = $q->getRow();
	$petugas_kasir = (!empty($row->PETUGAS_KASIR) OR trim($row->PETUGAS_KASIR)!='') ? $row->PETUGAS_KASIR : session()->get('idp');
	$BAYAR_DENGAN_CARA = (!empty($row->BAYAR_DENGAN_CARA) OR trim($row->BAYAR_DENGAN_CARA)!='') ? $row->BAYAR_DENGAN_CARA : 'Cash/Tunai';

	 $total_bayar = $this->mreg->qtotal_bill_farmasi($row->ID) ?? 0;
?>
<div class="content">
<table width="100%" class="table table-bordered table-striped">
<tr>
	<td width="15%">Nama Pasien</td>
	<td width="35%"><?=@$row->NAMA_PASIEN?></td>
	<td width="15%">No Nota</td>
	<td width="35%"><?=@$row->NOTRX_PENJUALAN?></td>
</tr>
<tr>
	<td width="15%">Alamat</td>
	<td width="35%"><?=@$row->ALAMAT?></td>
	<td>Petugas Farmasi</td>
	<td><?php if (@$row->CREATED_BY!=''): echo $this->simrs->get_nama_karyawan($row->CREATED_BY); endif; ?></td>
</tr>
</table>
<hr>
<?php if (@$row->JUMLAH_BAYAR!='') { ?>
<a target="_blank" class="btn btn-default btn-sm" href="<?=base_url()?>pembayaran/cetak_kwitansi_nonpasien?idbill=<?=@$row->IDBILL_OBAT?>&print=ok"><i class="fa fa-print"></i> Kwitansi (Thermal )</a>
<a target="_blank" class="btn btn-default btn-sm" href="<?=base_url()?>pembayaran/cetak_kwitansi_nonpasien_dot?idbill=<?=@$row->IDBILL_OBAT?>&print=ok"><i class="fa fa-print"></i> Kwitansi (Dot Matrix )</a>

<?php } ?>
<br><br>
<?php if (session()->get('message')!=''): echo pesan_sukses(); endif; ?>
<form role="form" name="myform1" id="myform1" method="post" action="<?=base_url()?>pembayaran/save_bayar_nonpasien">
<?=hidden_('txtIDBAYAR',@$row->IDBAYAR)?>
<?=hidden_('txtIDBILL',@$row->ID)?>
<table width="100%" class="table table-bordered table-striped">
<tr>
	<td width="15%">Tgl Pembayaran</td>
	<td width="35%">
<?=text_datetime('txttgl',date('d-m-Y H:i'),'20','required','[dd-mmm-YYYY] [hh:mm]')?>
</td>
<td width="15%">Petugas Kasir</td>
<td width="35%">
<?php
   echo $this->simrs->get_karyawan_group(@$petugas_kasir, 1,'3','selkasir');
?>
</td>
</tr>
<tr>
  <td>Total Tagihan </td>
	<td><?php echo text_simple_size_readonly('txttotal_tagihan',$total_bayar,'20','col-6 required','20','[Total Tagihan]'); ?>
		<span id="rp_txttotal_tagihan" class="text-bold"></span>
	</td>
	<td>Bayar Dengan</td>
	<td><?php $array_item = bayar_pake(); echo select_('selbayarpake',@$BAYAR_DENGAN_CARA,$array_item,'col-6','Bayar Dengan'); ?>
	
	</td>
</tr>
<tr>
  
</tr>
<table>

<table class="table table-bordered table-hover" id="bayar_tunai" width="100%">	
<tr>
  <td width="15%">Jumlah Uang Pasien</td>
	<td><?=text_number('txtjumlah_uang',numformat(@$row->JUMLAH_DUIT_PASIEN,0,1),'20','col-6 required','[Jumlah Uang Pasien]')?>
<span id="rp_txtjumlah_uang" class="text-bold"></span>
</td>
</tr>
<tr>
  <td>Jumlah Kembalian</td>
  <td><?= text_simple_size_readonly('txtjumlah_kembalian',numformat(@$row->JUMLAH_KEMBALIAN,0,1),'20','col-6 required','20','[Jumlah Kembalian]')?>
<span id="rp_txtjumlah_kembalian" class="text-bold"></span>
</td>
</tr>
</table>
	<table class="table table-bordered table-hover" id="bayar_nontunai" width="100%">
 
<tr>
  <td width="15%">Nama Bank</td>
	<td><?php echo text_('txtnamabank',@$row->BAYAR_NAMA_BANK,'100','col-6','[Nama Bank]') ?></td>
</tr>
<tr>
  <td>No Kartu / No Rekening</td>
	<td> <?php echo text_('txtnokartu',@$row->BAYAR_NO_KARTU,'100','col-6','[No Kartu Bank]') ?></td>
</tr>
<tr>
  <td>Biaya Admin Bank</td>
	<td> <?php echo text_simple_size_readonly('txtadmin_bank',numformat(@$row->ADMIN_BANK,0,1),'20','col-6 required','20','[Biaya Admin Bank]'); ?>
   <span id="rp_txtadmin_bank" class="text-bold"></span>
</td>
</tr>
<tr> 
</table>
<table class="table table-bordered table-hover" width="100%">
	<tr>
		<td width="15%">Total Yang Harus Dibayar</td>
		<td><?php echo text_simple_size_readonly('txttotal_bayar',numformat(@$row->JUMLAH_BAYAR,0,1),'20','col-6 required','20','[Total Bayar]'); ?>
				<span id="rp_txttotal_bayar" class="text-bold text-danger"></span>
	</td>
	</tr>
	<tr>
  <td>Catatan / Keterangan</td>
	<td> <?php echo text_('txtcatatan',@$row->CATATAN,'200','col-6','[Catatan]') ?></td>
</tr>
</table>	
<br>
<?php if(@$row->ISLOCK!='1'){  ?>
<input type="submit" name="simpan" id="simpan" value="Simpan" class="btn btn-sm btn-primary">&nbsp;&nbsp;
<input type="submit" name="simpan_cetak" id="simpan_cetak" value="Simpan & Cetak Kwitansi" class="btn btn-sm btn-primary">&nbsp;&nbsp;
<?php 

} else {
	echo '<div class="alert alert-info" role="alert">Sudah Diproes Oleh  : '.$this->simrs->get_nama_karyawan(@$row->PETUGAS_KASIR).' <br> Tanggal Bayar : '.dateformatindo(@$row->TGL_PEMBAYARAN,92).' 
	<button type="button" id="unlock" class="btn btn-xs btn-warning">Unlock</a></div>';
  
} ?>
<input type="button" name="batal" value="Tutup" id="batal"  class="btn btn-sm btn-warning">

</form>
<p>&nbsp;</p>


 </div>               
  <?php } ?>         
				</div>
		</div> 
</section>
</div> 
<?=$this->include('tpl/footer_popup')?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>

  function formatRupiah(angka) {
    if (!angka) return '';
    angka = parseFloat(angka.toString().replace(/[^0-9.]/g, ''));
	if (isNaN(angka)) return '';
	return 'Rp ' + angka.toLocaleString('id-ID', {
		minimumFractionDigits: 2,
		maximumFractionDigits: 2
	});
  }

  function updateSpan(inputSelector, spanSelector) {
    var val = $(inputSelector).val();
    $(spanSelector).text(formatRupiah(val));
  }

	function hitungKembalian() {
    /*var totalTagihan = parseInt($('#txttotal_tagihan').val().replace(/[^\d]/g,'')) || 0;
    var jumlahUang   = parseInt($('#txtjumlah_uang').val().replace(/[^\d]/g,'')) || 0;*/
		 var totalTagihan = parseFloat($('#txttotal_tagihan').val()) || 0;
    var jumlahUang   = parseFloat($('#txtjumlah_uang').val()) || 0;
    var kembalian    = jumlahUang - totalTagihan;

    $('#txtjumlah_kembalian').val(
        kembalian > 0 ? kembalian.toFixed(2) : '0.00'
    );

    updateSpan('#txttotal_tagihan', '#rp_txttotal_tagihan');
		updateSpan('#txtjumlah_uang', '#rp_txtjumlah_uang');
		updateSpan('#txtjumlah_kembalian', '#rp_txtjumlah_kembalian');
		updateSpan('#txttotal_bayar', '#rp_txttotal_bayar');
  }


$('#txtjumlah_uang').on('input change', hitungKembalian);

  // Jalankan awal
  hitungKembalian(); 

  $('#txttotal_tagihan,#txtjumlah_uang,#txtjumlah_kembalian,#txtadmin_bank,#txttotal_bayar').on('input change', function() {
    var id = $(this).attr('id');
    updateSpan('#' + id, '#rp_' + id);
  });


$(document).ready(function(){

$( "#txttgl" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-1:+1",
dateFormat: "dd-mm-yy",
timeFormat: "HH:mm"
});

	$('table#bayar_nontunai').hide();
	$('#txttotal_bayar').val($('#txttotal_tagihan').val());
	$('select#selbayarpake').on('change',function(){
		var carabayar = $(this).val();
		if(carabayar == 'Cash/Tunai'){
			$('table#bayar_tunai').show();
			$('table#bayar_nontunai').hide();
			$('#txttotal_bayar').val($('#txttotal_tagihan').val());
			updateSpan('#txttotal_bayar', '#rp_txttotal_bayar');
			$('#txtnamabank,#txtnokartu').removeClass('required');
		} else {
			$('table#bayar_nontunai').show();
			$('table#bayar_tunai').hide();
			$('#txtnamabank,#txtnokartu').addClass('required');
				if (carabayar=='EDC Beda Bank' || carabayar=='QRIS Beda Bank') {
					var tax = '0.01';
					var admin_bank = parseFloat($('#txttotal_tagihan').val()*tax);
					$('#txtadmin_bank').val(admin_bank);
					updateSpan('#txtadmin_bank', '#rp_txtadmin_bank');
					var total_bayar = parseFloat($('#txttotal_tagihan').val())+admin_bank;
					$('#txttotal_bayar').val(total_bayar);	
					updateSpan('#txttotal_bayar', '#rp_txttotal_bayar');
				} else {
					var admin_bank = '0';
					$('#txtadmin_bank').val(admin_bank);
					updateSpan('#txtadmin_bank', '#rp_txtadmin_bank');
					$('#txttotal_bayar').val($('#txttotal_tagihan').val());
					updateSpan('#txttotal_bayar', '#rp_txttotal_bayar');
				}
				
		}
	});	

	
  $.validator.addMethod("greaterOrEqual", function(value, element, param) {
	var uang = parseFloat(value.toString().replace(/[^0-9.]/g, '')) || 0;
    var tagihan = parseFloat($(param).val().toString().replace(/[^0-9.]/g, '')) || 0;
    return uang >= tagihan;
  }, "Jumlah uang pasien harus lebih besar atau sama dengan total tagihan.");

  $('#myform1').validate({
    rules: {
      txtjumlah_uang: {
        required: true,
        number: true,
        greaterOrEqual: "#txttotal_tagihan"
      }
    },
    messages: {
      txtjumlah_uang: {
        required: "Masukkan jumlah uang pasien",
        number: "Harus berupa angka"
      }
    }
  });

	 $('#unlock').on('click',function(){
		open_modal('Unlock Bill Non Pasien','<?=base_url()?>pembayaran/bill_nonpasien_unlock?idbill=<?=$id?>','Loading...');
	});

	$('#batal').on('click',function(){
		window.close();
	});
	

	$('#close').on('click',function () {
			window.opener.location.reload(true);
			window.close();
  });


	
});  /* e: doc ready */

</script>
</body>
</html>