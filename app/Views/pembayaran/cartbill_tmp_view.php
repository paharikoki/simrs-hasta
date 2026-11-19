
<?php
//echo $this->request->getGet('idx');
$this->db = db_connect();
$this->request = \Config\Services::request();
$query	= $this->db->query('select a.*,b.NAMA_TARIF, a.TARIF as harga from tmp_cartbayar a 
left join m_tarif b on b.ID = a.IDTARIF where a.IDXDAFTAR="'.$idx.'" and a.IDXPASIEN="'.$idp.'" and a.IP = "'.get_ip().'"');

if($query->getNumRows() > 0):
	$i = 1;
	$total	= 0;
	echo '<table width="80%" class="table table-bordered table-hover table-striped">';
	echo '<thead><tr><th>No</th><th>Nama Tindakan</th><th>Harga</th><th>Qty</th><th>Aksi</th></tr></thead>';
	echo '<tbody>';
	foreach($query->getResultArray() as $data){
		$jenis_layanan = $data['JENIS_LAYANAN'];
		echo '<tr><td>'.$i.'</td><td>'.$data['NAMA_TARIF'].'</td><td style="text-align:right;">'.numformat($data['harga'],2).'</td><td style="text-align:center;">'.$data['QTY'].'</td>
		<td><button type="button" class="batal btn btn-sm btn-danger" id="'.$data['IDXBAYAR'].'" idxdaftar="'.$data['IDXDAFTAR'].'" idxpasien="'.$data['IDXPASIEN'].'">Batal</button></td></tr>';
		$i++;
		$total = $total + ($data['harga'] * $data['QTY']);
	}
	echo '<tr><td colspan="2">Total</td><td style="text-align:right;">'.numformat($total,2).'</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
	
	echo '<tr><td colspan="5"> 
    <button type="button" name="simpan"  jenis_layanan="'.$jenis_layanan.'" norawat="'.$data['NORAWAT'].'" data-id="'.$data['IDXBAYAR'].'" idxdaftar="'.$data['IDXDAFTAR'].'" idxpasien="'.$data['IDXPASIEN'].'" class="simpan btn btn-sm btn-primary" id="simpan"><i class="fa fa-save"></i> Simpan</button>
    </td></tr>';
    echo '</tbody>';
	echo '</table>';
endif;
?>

<script>
$(document).ready(function(){
	
	$('.batal').on('click',function(){
		var idxbayar	= $(this).attr('id');
		var idxdaftar = $(this).attr('idxdaftar');
		var idxpasien = $(this).attr('idxpasien');
		$.post('<?=base_url()?>pembayaran/cartbill_tmp_batal',{idxbayar:idxbayar,idxdaftar:idxdaftar,idxpasien:idxpasien},function(data){
			$('#load_tmp_cartbayar').load('<?=base_url()?>pembayaran/cartbill_tmp/'+idxdaftar+'/'+idxpasien);
		});
	});
	$('button#simpan').on('click',function(){
		
		var idxdaftar	=$(this).attr('idxdaftar');
        var idxpasien	= $(this).attr('idxpasien');
        var norawat	    =  $(this).attr('norawat');
        var jenis_layanan =   $(this).attr('jenis_layanan');
		
		if (jenis_layanan=='4') { 
		var file = 'cartbill_save_bayar_ranap';
		} else { 
		var file = 'cartbill_save_bayar';
		} 
		
		console.log({idxpasien:idxpasien,idxdaftar:idxdaftar,norawat:norawat});
		$.post('<?=base_url()?>pembayaran/'+file,{idxpasien:idxpasien,idxdaftar:idxdaftar,norawat:norawat},function(data){
		
			// window.close();
			if (window.opener && !window.opener.closed) {
				window.opener.location.reload();
				window.close();
			} else {
				window.location.reload();
			}
		});
	});
});
</script>
