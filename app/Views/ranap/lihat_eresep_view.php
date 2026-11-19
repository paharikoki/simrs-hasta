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
	window.opener.CKEDITOR.instances.txtevaluasi_p.insertHtml(IDCPPT);
    window.opener.document.form_cppt.txtevaluasi_p.focus();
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
              
                <h3 class="card-title">Lihat E-Resep</h3>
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
$q = $this->mrajal->terapi_obat_group_union($idxpasien,'limit 35');
$no = 1; $subtotal=0;
	     ?><h5 class="borders-bottom">Riwayat Obat </h5>
			 <table id="data" border="1" class="table table-striped table-hover table-bordered">
				 <thead>
					<tr class="bg-info">
					<th width="3%">No</th>
					<th width="10%">Tanggal</th>
					<th width="10%">Nama Dokter</th>
					<th>Nama Obat | Jumlah | Signa</th>
				 </tr>
				</thead>
        <?php foreach ($q->getResultArray() as $row) :
            $i =1;
            echo '<tr>
              <td>'.$no.'</td>
              <td>'.$row['TGL_RESEP'].'
              <br>
              <input type="button" name="input" value="Pilih" id="input" ct="'.$no.'" class="btn btn-primary btn-sm">
              </td>
              <td>';
                echo $this->simrs->get_nama_karyawan($row['CREATED_BY']);
                
              echo '</td> <td id="list_obat'.$no.'">';
              $qdet = $this->mrajal->terapi_obat1($idxpasien,$idxdaftar,$row['KHASH']);
              foreach ($qdet->getResultArray() as $rdet) {
             echo ' - '.nl2br($rdet['NAMA_OBAT']).' | '.$rdet['JUMLAH'].' | '.$rdet['SIGNA'].'<br>';
            $i++;				   
            }
            $qobat3 = $this->mrajal->terapi_obat_racikan1($idxpasien,$idxdaftar,$row['KHASH']);
              foreach ($qobat3->getResultArray() as $robat3) :
            //  echo ' - '.nl2br(str_replace(['#'],[' + '],$robat3['NAMA_OBAT'])).' | '.$robat3['JUMLAH'].' | '.$robat3['SIGNA'].'<br>';
            $_nama_obat = explode('#', $robat3['NAMA_OBAT']);
            $_dosis_obat = explode('#', $robat3['JUMLAH_DOSIS']);
            $_satuan_obat = explode('#', $robat3['CATATAN']);
            for ($i=0; $i < count($_nama_obat); $i++) {
             if ($i==0) {
               echo ' - ';
             } else {
               echo ' &nbsp;  ';
             }
             echo @$_nama_obat[$i].', '.@$_dosis_obat[$i].' '.@$_satuan_obat[$i].' <br> ';
            }       
            	echo ' | '. $robat3['JUMLAH']. ' | ' . $robat3['SIGNA'].'<br>';             
              endforeach;
              
            echo '</td>
            </tr>';
        $no++;
            endforeach; 
            ?>
				</table>							 
 </div>               
           
            </div>
        </div> 
    </section>
 
<?=$this->include('tpl/footer_popup')?>

<script type="text/javascript">

  $(document).ready(function(){
   <?=$add_js?>


   $('#data tbody td').on("click","input#input",function() {
    var ctNumber = $(this).attr('ct');
    var tdId = '#list_obat' + ctNumber;
    var idtext = $(tdId).text().trim();
    pilihval(idtext);
/*alert(idtext);*/
 });

var oTable = $('#data').dataTable();
    

  });

</script>                       

</body>
</html>