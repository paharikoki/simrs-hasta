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

//echo strlen($this->request->getGet('idx'));
if (strlen($this->request->getGet('idx'))>'9' OR ctype_digit($this->request->getGet('idx'))==FALSE) {
    return redirect()->to(base_url('rawatinap'));
    exit();
} 
else if (ctype_digit($this->request->getGet('idp'))==FALSE) {
        return redirect()->to(base_url('rawatinap'));
        exit();
} else {

    $idx=trim($this->request->getGet('idx'));
    $idp=trim($this->request->getGet('idp'));
    $qpx = $this->mranap->get_pasien_ranap_1($idx,$idp);
    if ($qpx->getNumRows() > 0 ) {
        $rpx = $qpx->getResultArray();
        $ida = $rpx[0]['ID_ADMISSION'];
        $idxdaftar = $idx =  $rpx[0]['IDXDAFTAR'];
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
<script type="text/javascript">
function pilihval(IDCPPT){
	window.opener.CKEDITOR.instances.txtevaluasi_a.insertHtml(IDCPPT);
    window.opener.document.form_cppt.txtevaluasi_a.focus();
    window.close();
    
  }
  </script>
</head>
<body class="text-sm">
<!-- Site wrapper -->
<div class="wrapper">
 
    <section class="content">
        <div class="card">
            <div class="card-header">
              
                <h3 class="card-title">Lihat Pemeriksaan TTV</h3>
                <div class="card-tools"><input type="button" name="back" onClick="javascript:window.close()" value="Close" class="pull-right btn btn-primary btn-sm"></div>
            </div>
            <div class="card-body">
           
<div class="content">
<table width="100%" class="table table-bordered pb-2">
    <tr><td width="10%">No RM</td><td> : <?=$nomr?></td></tr>
    <tr><td>Nama</td><td> : <?=$namapx?></td></tr>
</table>
   <p>&nbsp;&nbsp; </p>
	<?php


$i =1;

$qh = $this->db->query("select a.*,b.NAMAKATEGORI from askep_diagnosis a 
left join askep_kategori b on a.IDKATEGORI=b.ID
where a.STATUSID=1 ORDER BY a.NAMA_DIAGNOSIS ASC");

if ($qh->getNumRows() > 0 ) { 
?>
<table width="100%" class="table table-bordered table-hover" id="listdata">
  
  <thead>
    <tr class="bg-cyan">
      <th width="5%">No</th>
      <th width="60%">Nama Diagnosis</th>
      <th width="35%">Kategori</th>
    </tr>
    </thead>
    <tbody>
   <?php foreach ($qh->getResultArray() as $rh) { ?>
    <tr>
      <td><?=$i?></td>
      <td><label class="checkbox-inline font-weight-normal">
      <input type="checkbox" name="seldiag[]" id="seldiag" class="text" value="<?=$rh['NAMA_DIAGNOSIS']?>"> <?=$rh['NAMA_DIAGNOSIS']?></label></td>
      <td><?=$rh['NAMAKATEGORI']?></td>
    </tr>
    <?php $i++; } ?>
   
   </tbody>
</table>
Diagnosis Keperawatan yang dipilih :<br>
<div id="diagpilih" class="text-bold"></div>
<?=btn_custom_small('btnpilih','Pilih','btn btn-sm btn-primary','<i class="fa fa-check"></i>')?>
<?php } else { echo 'Data Belum Ada'; }?>
 </div>               
           
            </div>
        </div> 
    </section>
 
<?=$this->include('tpl/footer_popup')?>
<script type="text/javascript">

  $(document).ready(function(){
   <?=$add_js?>
   var oTable = $('#listdata').DataTable();
$('#listdata tbody').on('change','input#seldiag',function(){
        var selected = [];
        $('input[name="seldiag[]"').each(function(){
            if($(this).is(":checked")){
                selected.push($(this).val());
            }
        });
        var concatenated = selected.join(', ');
        $('#diagpilih').text(concatenated);
    });
    
$('button#btnpilih').on("click",function() {
    var textpilih	= $('#diagpilih').text();
    pilihval(textpilih);
/*alert(idcppt);*/
 });


  });

</script>                       

</body>
</html>