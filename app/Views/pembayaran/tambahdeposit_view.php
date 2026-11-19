<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();


if (ctype_digit($this->request->getGet('ida'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
    exit();
} else {

   $ida = trim($this->request->getGet('ida'));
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
        $nokartu = $rpx[0]['NOKARTU'];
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
                <h3 class="card-title">Form Deposit Rawat Inap <input type="button" name="close" id="close" value="Close" class="pull-right btn btn-primary btn-sm"> </h3> 
            
            </div>
            <div class="card-body">
          
<div class="content">

<table width="100%" class="table table-bordered table-striped">
<tr><td width="15%">NOMR</td><td><?php echo $nomr;?></td></tr>
<tr><td>Nama Pasien</td><td><?php echo $namapx;?></td></tr>

<tr>
  <td>Ruang / No TT</td><td><?php echo $namakamar;?> / <?php echo $nott;?></td></tr>
<tr><td>Cara Bayar</td><td><?php echo $carabayar;?></td></tr>
</table>
<hr>
<table width="100%" class="table table-bordered table-striped">
<tr><td width="15%">No Billing</td><td><?php echo $norawat;?></td></tr>
<tr><td>Tgl Bayar</td><td>
<?=text_datetime('txttgl',date('Y-m-d H:i'),'20','required col-4','[YYYY-mmm-dd] [hh:mm]')?>
</td></tr>
<tr><td>Petugas Penerima</td><td>
<?php
   
	 $quser1 = $this->db->query("select ID,FIRSTNAME,LASTNAME from employees where STATUSID=1 order by FIRSTNAME ASC");
	 echo '<select name="selpetugas_penerima" id="selpetugas_penerima" class="form-control form-control-sm select2 col-4" >';
	 echo '<option value=""> [ Pilih ]</option>';
	 foreach ( $quser1->getResultArray() as $ruser1) {
	 $sel = ($ruser1['ID']==session()->get('idp'))?' selected':'';	 
	 echo '<option value="'.$ruser1['ID'].'"'.$sel.'>'.@$ruser1['FIRSTNAME'].' '.@$ruser1['LASTNAME'].'</option>';
	}
	echo '</select>';
	?>
</td></tr>
<tr>
  <td>Deposit Sekarang</td><td><?php echo numformat($this->request->getGet('depo'));?></td></tr>
<tr>
  <td>Tambah Deposit</td><td><input type="number" class="form-control form-control-sm col-4 calc" name="deposit" id="deposit" value="0" size="20">
	<span class="col">
	Terima Dari
	<input type="text" class="form-control form-control-sm col-4" id="terimadari" name="terimadari" value="" size="70" title="*"></span>
	</td></tr>
<tr>
  <td>Total Deposit</td><td><span id="text_total_deposit"><?php echo numformat($this->request->getGet('depo'));?></span></td></tr>

</table>
<?=hidden_('txtida',$ida)?>
<?=hidden_('idxpasien',$idxpasien)?>
<?=hidden_('idxdaftar',$idxdaftar)?>
<?=hidden_('nobill',$norawat)?>
<?=hidden_('deposekarang','')?>
<?=hidden_('total_deposit','')?>
<br>
<input type="button" name="simpan" id="simpan" value="Simpan" class="btn btn-sm btn-primary">&nbsp;&nbsp;
<input type="button" name="simpan" value="Tutup" id="batal"  class="btn btn-sm btn-warning">
</form>
<p>&nbsp;</p>
<h5> Data Rincian Deposit Rawat Inap</h5>
<?php
$q = $this->db->query("select * from t_deposit_ranap where IDXDAFTAR='".$idxdaftar."'  and STATUSID=1 order by TGLBAYAR DESC");
if ($q->getNumRows() > 0 ) : 
?>

<table width="100%" class="table table-bordered table-striped" id="data"> 
<thead>
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Pemberi Deposit</th>
<th>Penerima Deposit</th>
<th>Nominal</th>
<th></th>
</tr>
</thead>
<tbody>
<?php 
$i = 1; $total_deposit=0;
foreach($q->getResultArray() as $row) : ?>
<tr>
<td><?=$i?></td>
<td><?=$row['TGLBAYAR']?></td>
<td><?=$row['PEMBERI_DEPO']?></td>
<td><?=$row['PENERIMA_DEPO']?></td>
<td><?=numformat($row['DEPOSIT'])?></td>
<td>
<?php
if (session()->get('levelid')==1 OR session()->get('idp')==$row['CREATED_BY']) :

echo '<input type="button" name="Cancel" value="X" class="btn btn-sm btn-danger" id="btnbatal" kode="'.$row['ID'].'" idx="'.$row['IDXDAFTAR'].'"/>';

endif;
$total_deposit = $total_deposit + $row['DEPOSIT'];
?>
 <a class="btn btn-default btn-sm" id="formdeposit" onClick="popUp('<?=base_url()?>pembayaran/cetak_deposit_ranap?norawat=<?=$row['NORAWAT']?>')" title="Cetak Kwitansi%"><i class="fa fa-print"></i> </a>
</td>
</tr>
<?php $i++; endforeach; ?>
<tr>
<td></td>
<td></td>
<td></td>
<td><strong>TOTAL DEPOSIT</strong></td>
<td><?=numformat($total_deposit)?></td>
<td>
</td>
</tbody>
</table>
<? endif; ?>

 </div>               
           
            </div>
        </div> 
    </section>
</div> 
<?=$this->include('tpl/footer_popup')?>
<script src="<?=JS_URL?>jquery.calculation.js"></script> 
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
function counttotal(){
		$("#total_deposit").calc(
			"total + deposit",{
				total : $("#deposekarang"),
				deposit : $("#deposit")
			},
			function (s){
				return s.toFixed(0);
			},
			function ($this){
				var sums 		= $this.val();
				//alert(sums);
				$('#text_total_deposit').text(formatCurrency(sums));
			}
		);
	}
function formatCurrency(num) {
	num = num.toString().replace(/\$|\,/g,'');
	if(isNaN(num))
	num = "0";
	sign = (num == (num = Math.abs(num)));
	num = Math.floor(num*100+0.50000000001);
	cents = num%100;
	num = Math.floor(num/100).toString();
	if(cents<10)
	cents = "0" + cents;
	for (var i = 0; i < Math.floor((num.length-(1+i))/3); i++)
	num = num.substring(0,num.length-(4*i+3))+'.'+
	num.substring(num.length-(4*i+3));
	return (((sign)?'':'-') + '' + num);
}

$(document).ready(function(){

 $( "#txttgl" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-1:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

  $('table#data tbody').on('click', '#btnbatal', function () {
	 if(confirm('Apakah Mau Membatalkan Transaksi ini?')){
		var kode 	= $(this).attr('kode');
		var idxdaftar 	= $(this).attr('idx');
		$.post('<?=base_url('pembayaran/deposit_delete')?>',{kode:kode,idxdaftar:idxdaftar},function(data){
		if(data == 'ok'){
			window.close();
			if (window.opener && !window.opener.closed) {
				window.opener.location.reload();
			}		
		}
		})
	 } 
	});

	$('.col').hide();
	$('#deposit').val(0);
	$('#deposit').on('keyup',function(){
		var val = $(this).val();
		if(val!=0){
			$('.col').show();
			$('#terimadari').addClass('required');
		}else{
			$('.col').hide();
			$('#terimadari').removeClass('required');
		}
	});
	
	
	$('#simpan').on('click',function(){	
		var nobill 		= $('#nobill').val();
		var deposit 	= $('#deposit').val();
		var total_deposit 	= $('#total_deposit').val();
		var terimadari	= $('#terimadari').val();
		var idxpasien	= $('#idxpasien').val();
		var idxdaftar	= $('#idxdaftar').val();
		var tglbayar 	= $('#txttgl').val();
		var petugaspenerima	= $('#selpetugas_penerima').val();
		var ida	= $('#txtida').val();
	
		
		if(deposit!=0){
			if(terimadari.length < 1){
				alert('Terima Dari pembayaran belum diisi');
				return false;
			}
		}
		
		r = confirm("Yakin akan menyimpan data ini ??");
		if(r == true){
			$.post('<?=base_url()?>pembayaran/proses_deposit_ranap?ida='+ida+'&idp='+idxpasien,{idx:idxdaftar,tglbayar:tglbayar,terimadari:terimadari,deposit:deposit,petugaspenerima:petugaspenerima,nobill:nobill},function(data){
				
				if(data.trim() == 'ok'){
			window.close();
			if (window.opener && !window.opener.closed) {
				window.opener.location.reload();
			}																																																				      }
																																															});
			
		}else{
			return false;
		}
	});
	$('#batal').on('click',function(){
		window.close();
	});

	$('#close').click(function () {
			window.opener.location.reload(true);
			window.close();
  });


	$('.calc').on('keyup',function(){
		counttotal();
	});
	
});

</script>
</body>
</html>