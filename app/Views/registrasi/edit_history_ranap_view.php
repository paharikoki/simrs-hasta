<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->mpenunjang = new Mpenunjang();
$this->simrs = new Lsimrs();
$this->db = db_connect();
//echo strlen($this->request->getGet('idx'));

$idhis = trim($this->request->getGet('idh'));
$ida = trim($this->request->getGet('ida'));
$q = $this->db->query("select a.*,b.nama namaruang,b.KODETARIF,c.NOMR,c.NAMA as nama_lengkap,g.NAMA CARABAYAR 
from t_history_ranap a 
left join m_ruang b on a.IDRUANG=b.ID 
left join m_pasien c on a.IDXPASIEN=c.ID
left join m_carabayar g on g.ID=a.KDCARABAYAR
where a.ID='".$idhis."' limit 1");
foreach ($q->getResultArray() as $row)

  $days = datediff_($row['TGL_MASUKRS'],datenow());
  $qnext = $this->db->query("select ID from t_history_ranap where ID_ADMISSION='".$row['ID_ADMISSION']."' AND ID > ".$idhis."  and STATUSID=1 limit 1");
	$rnext = $qnext->getResultArray();
	$idnext = @$rnext[0]['ID'];
	
	$q1  = $this->mranap->get_hisranap_2($idnext);
	foreach ($q1->getResultArray() as $row1) 

?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title text-bold">Edit Hitory Ranap</h3>
            
            </div>
            <div class="card-body">
          <table width="100%" class="table table-bordered">
                <tr><td width="10%">No RM</td><td> : <?=$row['NOMR']?></td></tr>
                <tr><td>Nama</td><td> :  <?=$row['nama_lengkap']?></td></tr>
            </table>
 
  <form method="post" name="form_keluar" id="form_keluar" action="<?=base_url()?>registrasi/edit_history_ranap_save">
    <?=hidden_('txtidhis',$idhis)?>
    <?=hidden_('txtida',$ida)?>
    <?=hidden_('txtidxpasien',$row['IDXPASIEN'])?>
    <?=hidden_('txtidxdaftar',$row['IDXDAFTAR'])?>
    <?=hidden_('txtkddokter_pj',$row['DOKTERPJ'])?>
    <?=hidden_('txtidkelompok_pasien',$row['IDKELOMPOK_PASIEN'])?>
     
     
<table width="100%" border="0" cellspacing="0" cellpadding="2" class="table table-bordered">
  <tbody>
    <tr>
      <td width="20%" valign="top">Tgl MRS</td>
      <td valign="top">
      <?=text_datetime('txttgl_masuk',@$row['TGL_MASUKRS'],'20','required col-8','[Tgl MRS]')?>  
    </td>
    </tr>
    <tr>
      <td width="20%" valign="top">Alasan Masuk</td>
      <td valign="top"><?php echo $this->simrs->get_statusmasukranap($row['ALASAN_MASUK']); ?>&nbsp;</td>
    </tr>
    <tr>
      <td width="20%" valign="top">Ruang</td>
      <td valign="top"><input name="txtruang" type="text" id="txtruang" class="form-control form-control-sm col-4 required" value="<?=$row['namaruang']?>" readonly/> 
        NO TT 
        <input name="txtnott" type="text" id="txtnott" class="required form-control form-control-sm col-4" value="<?=$row['NOTT']?>" size="10" readonly/>
        <?=hidden_('txtidruang',@$row['IDRUANG'])?>
        <?=hidden_('txtkodetarif',@$row['KODETARIF'])?>
        <input type="button" id="pilihkamar" class="btn btn-info btn-sm" value="Pilih Kamar"/>
      </td>
    </tr>
     <tr>
      <td width="20%" valign="top">Kelas Kamar</td>
      <td valign="top">
      <?php
            $qkelas = $this->mapp->qkelas(0);
            echo '<select name="txtkelas_perawatan" id="txtkelas_perawatan" class="form-control form-control-sm required" style="width: 100%;pointer-events:none;">';
            echo '<option value="">[Pilih Kelas]</option>';
            foreach ($qkelas->getResultArray() as $rkelas) {
                $sel = (@$row['KELAS_RAWAT']==$rkelas['ID'])?' selected':'';
                echo '<option value="' . $rkelas['ID'] . '" ' . $sel . '>' . $rkelas['KELAS'] . '</option>';
            }
            echo '</select>';
           
            ?>  
      </td>
    </tr>
    <tr>
      <td width="20%" valign="top">Cara Bayar</td>
      <td valign="top"><?php 
				   if ($days[2] > 1 ) {
				     echo ': '.$row['CARABAYAR'];
				   		if ($row['NOKARTU']!='') {
						echo ' &nbsp; | NO KARTU : '.$row['NOKARTU'];  
				   		}
				   		echo '<input name="seljenis_jaminan" type="hidden" value="'.$row['KDCARABAYAR'].'" />
				   		<input name="txtnokartu" type="hidden" value="'.$row['NOKARTU'].'" />';
				   
				   	} else {
					 echo $this->simrs->penjamin_spesifik($row['KDCARABAYAR'],'1',$addwhere=''); 
				   
				   	if ($row['KDCARABAYAR'] >= 2) {
						echo 'NO KARTU : <input type="text" name="txtnokartu" id="txtnokartu"  class="form-control form-control-sm col-6" size="20" value="'.$row['NOKARTU'].'">';  
				   	}
				  
				   }
				   ?>&nbsp;</td>
    </tr>
    <?php 
	 if ($row['ALASAN_KELUAR']!=0 && $row['ALASAN_KELUAR']!=''){ 
	?>
    <tr>
      <td width="20%" valign="top">Tgl Keluar</td>
      <td valign="top">
       <?=text_datetime('txttgl_keluar',@$row['TGL_KELUARRS'],'20','required col-8','[Tgl MRS]')?>    
     </td>
    </tr>
    
    <tr>
      <td width="20%" valign="top">Alasan Keluar</td>
      <td valign="top"><?php echo $this->simrs->get_statuskeluarranap($row['ALASAN_KELUAR']); ?></td>
    </tr>
     <tr>
              <td width="20%"></td>
              <td ><div id="dspalasan">
              <?php
			  $output='';
			  if ($row['ALASAN_KELUAR']==5 OR $row['ALASAN_KELUAR']==6) {
				 $output.='<table width="98%" class="table table-hover">
		<tr>
        	
            <td width="10%">Ruang</td>
            <td width="90%"><input name="txtruang1" type="text" id="txtruang1" class="form-control form-control-sm required col-8" value="'.$row1['nmruang'].'" readonly/> 
            <input type="button" id="pilihkamar1" class="btn btn-info btn-sm" value="Pilih Kamar"/>
             </td>
              
            </tr>
			<tr>
        	
            <td width="10%">NOTT</td>
            <td width="90%">
            <input name="txtnott1" type="text" id="txtnott1" class="required form-control form-control-sm col-4" value="'.$row1['NOTT'].'"/>
                   <input name="txtidruang1" type="hidden" id="txtidruang1" value="'.$row1['IDRUANG'].'" /> 
                   <input name="txtkodetarif1" type="hidden" id="txtkodetarif1" value="'.$row1['KODETARIF'].'" />
				   
             </td>
              
            </tr>
			<tr>
        	
            <td width="10%">Kelas Kamar</td>
            <td width="90%">';
            
              
            $qkelas = $this->mapp->qkelas(0);
            $output.= '<select name="txtkelas_perawatan1" id="txtkelas_perawatan1" class="form-control form-control-sm required" style="width: 100%;">';
            $output.='<option value="">[Pilih Kelas]</option>';
            foreach ($qkelas->getResultArray() as $rkelas) {
                $sel = (@$row['KELAS_RAWAT']==$rkelas['ID'])?' selected':'';
                 $output.= '<option value="' . $rkelas['ID'] . '" ' . $sel . '>' . $rkelas['KELAS'] . '</option>';
            }
             $output.= '</select>';
           
          
      
         $output.='
             </td>
              
            </tr>
			<tr>
        	
            <td width="10%">Cara Bayar</td>
            <td width="90%">'.$this->simrs->penjamin_spesifik($row1['KDCARABAYAR'],'1',$addwhere='').'';
         $output.='
             </td>
              
            </tr>
			<tr>
        	
            <td width="10%">NO KARTU</td>
            <td width="90%">'.text_('txtnokartu1',@$row1['NOKARTU'],'20','required col-8','[NO KARTU]').' 
             </td>
              
            </tr>
			<tr>
        	
            <td width="10%">Catatan</td>
            <td width="90%">'.text_('txtcatatan1',@$row1['CATATAN'],'200','required col-8','[Catatan]').'
             </td>
              
            </tr>';
			
      $output.='</table>';
	  
	  echo $output;  
		  
			  } 
			  
			  ?>
              
              </div></td>
             
            </tr>
        <? } ?>
    <tr>
      <td width="20%" valign="top">&nbsp;</td>
      <td valign="top"> <input type="submit" name="simpan" id="simpan" class="btn btn-primary btn-sm" value="Simpan" />
       &nbsp;                   
        <input type="reset" name="reset" id="reset" class="btn btn-warning btn-sm" value="Reset" /></td>
    </tr>
  </tbody>
</table>
</form>
<?php
if ($row['ALASAN_KELUAR']==1 OR $row['ALASAN_KELUAR']==8 OR $row['ALASAN_KELUAR']==2) :
?>
<input type="button" name="btnbatalpulang" id="btnbatalpulang" value="Batal Pulang" class="btn btn-sm btn-danger" ida="<?=$row['ID_ADMISSION']?>" idhis="<?=$idhis?>">
<? endif; ?>

            </div>
        </div> 
    </section>
 
    <?=$this->include('tpl/footer_popup')?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
$(document).ready(function(){
   <?=$add_js?>

$( "#txttgl_masuk,#txttgl_carabayar,#txttgl_keluar,#txttgl_mutasi" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-20:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

$('#pilihkamar').on('click', function(event){
     event.preventDefault();
      open_modal('Cari Kamar Ranap','<?=base_url()?>browse/kamar','Loading..');
     
    })
	
	$('#pilihkamar1').on('click', function(event){
     event.preventDefault();
      open_modal('Cari Kamar Ranap','<?=base_url()?>browse/kamar_mutasi','Loading..');
     
    })
	 $("#selkeluar").on('change',function(event) {
        event.preventDefault();
        var status = $('#selkeluar').val();
		var nmruang = $('#txtnmruang_awal').val();
		var idruang = $('#txtidruang_awal').val();
		var nott = $('#txtnott_awal').val();
		var kelas_perawatan = $('#txtkelas_perawatan_awal').val();
		var carabayar = $('#txtkdcarabayar_awal').val();
		var nokartu = $('#txtnokartu_awal').val();
		var kodetarif = $('#txtkodetarif_awal').val();
		
      $.post('<?=base_url()?>registrasi/alasan_keluar',{status:status,nmruang:nmruang,idruang:idruang,nott:nott,kelas_perawatan:kelas_perawatan,carabayar:carabayar,nokartu:nokartu,kodetarif:kodetarif,load_status:'true'},function(data){
      jQuery('#dspalasan').html(data);
    });
	 })
	 
	 $('input#btnbatalpulang').on('click', function () {
	 if(confirm('Apakah anda mau membatalkan Status Pulang?')){
		var ida 	= $(this).attr('ida');
		var idhis 	= $(this).attr('idhis');
		$.post('<?=base_url()?>registrasi/batalpulang_ranap',{ida:ida,idhis:idhis},function(data){
			  window.opener.location.reload(true);
			window.close();
		});
	 } 
	});
});

</script>
</body>
</html>