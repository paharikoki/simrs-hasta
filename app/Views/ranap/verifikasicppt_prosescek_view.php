
<?php use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->db = db_connect();
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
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
              
                <h3 class="card-title">Verifikasi CPPT </h3>
                <div class="card-tools"><input type="button" name="close" id="close"  value="Close" class="text-right btn btn-primary btn-sm"></div>
            </div>
            <div class="card-body">
           
<div class="content">
<?php
$pesan = '<p><strong class="text-danger">Tidak ada CPPT yang di Cek List</strong></p>';
//if ($this->request->getPost('Verifikasi_Cek') && count($this->request->getPost('check'))>0) :
if ($this->request->getPost('Verifikasi_Cek') &&  $this->request->getPost('check')) {
	$cek = $this->request->getPost('check');
	foreach ($cek as $val) {
    $this->db->query("update t_cppt_ranap set VERIFIKASI='1',VERIFIKASI_ID='".session()->get('idp')."',VERIFIKASI_DATE='".datenow()."' where ID='".$val."'");	
    echo '- Set CPPT ID  '.$val.' <strong>MENJADI TERVERIFIKASI</strong><br>';	
	}
} else {
    echo $pesan;
}
	
	//if ($this->request->getPost('Batal_Cek') && count($this->request->getPost('check'))>0) :
if ($this->request->getPost('Batal_Cek') && $this->request->getPost('check')) {
    $cek = $this->request->getPost('check');
    foreach ($cek as $val) {
        $this->db->query("update t_cppt_ranap set VERIFIKASI='0',VERIFIKASI_ID=NULL,VERIFIKASI_DATE=NULL where ID='".$val."'");	
    echo '- Set Set CPPT ID '.$val.' <strong>MENJADI TIDAK TERVERIFIKASI</strong><br>';
    }
} else {
    echo $pesan;
}
?>	
 </div>               
           
            </div>
        </div> 
    </section>
 
    <?=$this->include('tpl/footer_popup')?>

    <script>
$(document).ready(function () {
        $('#close').click(function () {
            window.opener.location.reload(true);
            window.close();
        });
    });
</script>               

</body>
</html>