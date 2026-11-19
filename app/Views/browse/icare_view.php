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
                <h3 class="card-title text-bold">ICARE JKN</h3>
            
            </div>
            <div class="card-body">
           

           ICARE JKN
           
            </div>
        </div> 
    </section>
 
    <?=$this->include('tpl/footer_popup')?>
<script>
$(document).ready(function(){
  
  
 
	
});

</script>
</body>
</html>