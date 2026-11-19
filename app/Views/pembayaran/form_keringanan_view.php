<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->db = db_connect();

?>
<?=$this->include('tpl/header')?>

</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Keringanan Biaya Pasien  <input type="button" name="close" id="close" value="Close" class="pull-right btn btn-primary btn-sm"> </h3> 
            
            </div>
            <div class="card-body">
          
<div class="content">

<form id="form-popup">

<?php
$sql =$this->db->query("SELECT a.*, b.NAMA, b.ALAMAT,b.JENISKELAMIN,b.NOMR, 
c.IDCARABAYAR,c.KDPOLY, d.NAMA AS carabayar, e.NAMA AS namapoly
FROM t_billing_detail a 
LEFT JOIN m_pasien b ON b.ID = a.IDXPASIEN
LEFT JOIN t_pendaftaran c ON c.IDXDAFTAR = a.IDXDAFTAR
LEFT JOIN m_carabayar d ON d.ID = c.IDCARABAYAR
LEFT JOIN m_poly e ON e.ID = c.KDPOLY
where a.IDXBILL = '".$this->request->getGet('idxbill')."'");
foreach ($sql->getResultArray() as $qry);
?>
<table width="100%" class="table table-bordered table-striped table-hover">
<tr><td width="10%">NOMR</td><td><?php echo @$qry['NOMR'];?></td></tr>
<tr><td>Nama Pasien</td><td><?php echo @$qry['NAMA'];?> <?php echo ' &nbsp; &nbsp; <div class="badge badge-info">'.@$qry['JENISKELAMIN'].'</div>';?></td></tr>
<tr><td>Alamat</td><td><?php echo @$qry['ALAMAT'];?></td></tr>
<tr><td>Klinik</td><td><?php echo @$qry['namapoly'];?></td></tr>
<tr><td>Cara Bayar</td><td><?php echo @$qry['carabayar'];?></td></tr>
</table>
<hr>
<table width="100%" class="table table-bordered table-striped table-hover">
<tr><td width="10%">No Billing</td><td><?php echo @$qry['NORAWAT'];?></td></tr>
<tr><td>Total Tagihan</td><td><?php echo numformat(@$qry['TARIFRS']);?></td></tr>
<tr><td>Keringanan</td><td><input type="text" class="form-control form-control-sm col-4 calc" name="keringanan" id="keringanan" value="0" size="20">
	<span class="col pt-1">Alasan Keringanan <input type="text" class="form-control form-control-sm text col-4 col" id="alasan" name="alasan" value="" size="70" title="*"></span>
	</td></tr>
<tr><td>Total Yang Harus di Bayar</td><td><span id="text_total_bayar"><?php echo numformat(@$qry['TARIFRS']);?></span></td></tr>

</table><br>
<?=hidden_('carabayar',@$qry['IDCARABAYAR'])?>
<?=hidden_('idxbill',@$qry['IDXBILL'])?>
<?=hidden_('idxdaftar',@$qry['IDXDAFTAR'])?>
<?=hidden_('idxpasien',@$qry['IDXPASIEN'])?>
<?=hidden_('tottarif',@$qry['TARIFRS'])?>
<?=hidden_('total_bayar',@$qry['TARIFRS'])?>
<input type="button" name="simpan" id="simpan" value="Simpan" class="btn btn-primary btn-sm"> &nbsp; &nbsp;
<input type="button" name="batal" value="Batal" id="batal"  class="btn btn-danger btn-sm">
</form>
	
 </div>               
           
            </div>
        </div> 
    </section>
</div> 
<?=$this->include('tpl/footer_popup')?>
<script src="<?=JS_URL?>jquery.calculation.js"></script> 
<script>
// var lama = 1000000;
// t = null;
// function Tutup(){
// t = setTimeout("self.close()",lama);
// }

function counttotal(){
		$("#total_bayar").calc(
			"total - keringanan_biaya",{
				total : $("#tottarif"),
				keringanan_biaya : $("#keringanan")
			},
			function (s){
				return s.toFixed(0);
			},
			function ($this){
				var sums 		= $this.val();
				//alert(sums);
				$('#text_total_bayar').text(formatCurrency(sums));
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
	$('.col').hide();
	$('#keringanan').val(0);
	$('#keringanan').keyup(function(){
		var val = $(this).val();
		if(val > 0){
			$('.col').show();
			$('#alasan').addClass('required');
		}else{
			$('.col').hide();
			$('#alasan').removeClass('required');
		}
	});
	
	$('#simpan').on('click',function(){	
		var idxbill 		= $('#idxbill').val();
		var nobill 		= $('#nobill').val();
		var keringanan 	= $('#keringanan').val();
		var alasan 		= $('#alasan').val();
		var idxpasien	= $('#idxpasien').val();
		if(keringanan > 0){
			if(alasan.length < 1){
				alert('Alasan keringanan pembayaran belum diisi');
				return false;
			}
		}

		var r = confirm("Yakin akan menyimpan data keringanan ini ?");
		if(r == true){
			$.post('<?=base_url()?>pembayaran/proses_keringanan?idxb='+idxbill+'&idxpasien='+idxpasien,{nobill:nobill,alasan:alasan,keringanan:keringanan},function(data){
				if (data.trim()=='ok'){
					window.close();
					if (window.opener && !window.opener.closed) {
						window.opener.location.reload(true);
					} 
				
				
				}
			});
			
		} else  {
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