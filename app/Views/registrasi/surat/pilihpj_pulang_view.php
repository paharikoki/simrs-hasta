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

?>
<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pilih Penanggung Jawab Pulang </h3>
            
            </div>
            <div class="card-body">
            
<div class="content">
<table width="100%" class="table table-bordered">
                <tr><td width="10%">No RM</td><td> : <?=$this->request->getGet('nomr')?></td></tr>
                <tr><td>Nama</td><td> : <?=$this->request->getGet('nama')?></td></tr>
            </table>
<?php
$q = $this->db->query("select * from t_admission where ID_ADMISSION='".$this->request->getGet('ida')."' limit 1");
foreach ($q->getResultArray() as $baris)
?>
 <form id="form_admission" name="form_admission" method="post" action="<?=base_url('registrasi/pilihpj_pulang_save')?>">
 <input type="hidden" name="txtida" value="<?=$this->request->getGet('ida')?>">
 <input type="hidden" name="txthid" value="<?=$this->request->getGet('hid')?>">
 <table width="100%" class="table table-bordered table-striped table-hover">
  <tr>
    <th width="5%"> PJ</th>
     <th width="20%"> Nama</th>
     <th width="20%"> Alamat</th>
      <th width="20%"> Hubungan</th>
        <th width="20%"> Telp</th>
      <th width="5%"> Pilih</th>
   </tr>
   <? 
   for ($i=1;$i<=2;$i++) :
   ?>
    <tr>
    <td><?=$i?></td>
     <td> <?=$baris['PJ_'.$i.'']?></td>
     <td> <?
     if ($i==1)
	 $alamat = $baris['ALAMATPJ_1']; 
	 else 
	 $alamat =  $baris['ALAMAT_PJ'.$i.'']; 
	 
	 echo $alamat;
	 ?></td>
     <td width="20%"> <?php	$qhub = $this->mapp->qhubungankeluarga(@$baris['HUBPJ_'.$i.''])->getRowArray(); echo $qhub['HUBUNGAN'];?></td>
      <td width="20%"> <?=$baris['TELP_PJ'.$i.'']?></td>
      <td width="5%"> 
      <a href="#" id="pilih" class="" nama="<?=$baris['PJ_'.$i.'']?>" alamat="<?=$alamat?>" hubungan="<?=$baris['HUBPJ_'.$i.'']?>" telp="<?=$baris['TELP_PJ'.$i.'']?>">
      <i class="fa fa-down"> </i> Pilih</a></td >
   </tr>
   <? endfor; ?>
 </table>   
<table width="100%" class="table table-bordered table-striped table-hover">
  <tr>
    <td width="20%"> Penanggung Jawab Pulang</td>
    <td><input type="text" name="txtpj4" class="required form-control input-sm" id="txtpj4" value="<?=$baris['PJ_PULANG']?>"/></td>
  </tr>
  <tr>
    <td width="20%">Hubungan PJ Pulang</td>
    <td><?php
    echo $this->simrs->hubungan_dengan_pasien(@$baris['HUBPJ_PULANG'],1,$addname='selhubungan4');

    // echo '<select name="selhubungan4" id="selhubungan4" class="required form-control input-sm">
    //    <option value="">[ Pilih ]</option>';
    
    // foreach ($qpekerjaan->getResultArray() as $rpek) {
		// 	$sel = (trim($rpek['Hubungan'])==trim($baris['HUBPJ_PULANG']))?' selected':''; 
    //   echo '<option value="'.$rpek['Hubungan'].'"'.$sel.'>'.$rpek['Hubungan'].'</option>';
    // }
    //  echo '</select>';
    ?></td>
  </tr>
  <tr>
    <td width="20%">Alamat PJ Pulang</td>
    <td><input type="text" name="txtpj_alamat4" class="required form-control input-sm" id="txtpj_alamat4" value="<?=$baris['ALAMATPJ_PULANG']?>"/></td>
  </tr>
  <tr>
    <td width="20%">No Telp / HP PJ Pulang</td>
    <td><input type="text" name="txtpj_telp4" class="form-control input-sm" id="txtpj_telp4" value="<?=$baris['TELPPJ_PULANG']?>"/></td>
  </tr>
  <tr>
    <td width="20%">&nbsp;</td>
    <td><input name="save"  id="save" type="submit" class="btn btn-sm btn-primary" value="Simpan & Cetak Surat Pernyataan Pulang">
</td>
  </tr>
</table>
</form>        
 </div>               
           
            </div>
        </div> 
    </section>
</div> 
 
    <?=$this->include('tpl/footer_popup')?>
<script type="text/javascript">
 $(document).ready(function(){
	$("#form_admission").validate();
	 $('a#pilih').on('click', function(event){
     event.preventDefault();
	$("#txtpj4").val($(this).attr('nama'));
    $("#selhubungan4").val($(this).attr('hubungan'));
	$("#txtpj_alamat4").val($(this).attr('alamat'));
	$("#txtpj_telp4").val($(this).attr('telp'));
    })
 })
 </script>
    </body>
</html>