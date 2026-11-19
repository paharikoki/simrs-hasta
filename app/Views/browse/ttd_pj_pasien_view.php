<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mpenunjang = new Mpenunjang();
$this->simrs = new Lsimrs();
$this->db = db_connect();

if ($idp=='') {
    exit();
}

$q = $this->mrajal->qttd_pasien($idp);

if ($q->getNumRows() > 0) {
    	foreach ($q->getResultArray() as $r1);
		
		$nama_lengkap = strtoupper($r1['NAMA_PJ']);
    $nomr = $r1['NOMR'];
		$id_ttd = @$r1['ID'];

			
			if (trim($r1['FILE_TTD_PJ'])!=='') {
			$ttd ='<img src="'.UPLOAD_URL.'images/ttd_pj_pasien/'.$r1['FILE_TTD_PJ'].'" class="img-fluid" alt="Tanda tangan PJ Pasien '.$idp.'" style="width:40%">'; 
			}  else {
			$ttd = '<div class="text-bold text-danger">TTD PJ Belum Ada</div>'; 
			}	
           

} else {
//  echo 'no data';
//  exit();
$nama_lengkap = strtoupper(@$this->request->getGet('nm'));
$nomr = strtoupper(@$this->request->getGet('nomr'));
$ttd = '';
$id_ttd = '';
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
                <h3 class="card-title">AMBILL TANDA TANGAN PJ PASIEN </h3>
            
            </div>
            <div class="card-body">
                <section id="adddata" class="content">
                  Penanggung Jawab / Keluarga dari pasien :<br>  
                  <div class="text-bold text-md pb-2"> Nama : <?=$nama_lengkap?>, NOMR : <?=$nomr?></div>

                  <div class="card card-info card-tabs">
                  <div class="card-header p-0 pt-1">
                  <ul class="nav nav-tabs card-info" id="mytabPegawai" role="tablist">
                  
                  <li class="nav-item">

                    <li class="nav-item">
                    <a class="nav-link active" id="tandatangan-tab" data-toggle="tab" href="#tandatangan" role="tab">Tanda Tangan</a>
                    </li>
                  
                  </ul>
                  </div>
                  <div class="card-body">
                  <div class="tab-content mt-3" id="mytabPegawaiContent">


                  <div class="tab-pane fade active show" id="tandatangan" role="tabpanel" aria-labelledby="tandatangan">
                  <form method="POST" id="myform" name="myform">
                  <?=hidden_('txtid_td', @$id_ttd)?>
                  <?=hidden_('txtidxpasien', $idp)?>
                  <?=hidden_('txtttd', @$r1['FILE_TTD_PJ'])?>
                      <div class="row match-height">       
                          <div class="col-md-3">
                            Tandatangan <br>
                          
                            <div id="dsp_ttd_1"><?=$ttd?></div>
                            Nama  : <?=text_('txtnama_ttd',strtoupper(@$this->request->getGet('nm')),'150','','[Nama Yang tanda Tangan]')?>
                          </div>    
                          <div class="col-md-8">
                              <div id="sig"></div>
                              <br />

                              <textarea id="signature64" name="signature" style="display: none"></textarea>
                        
                          </div>

                      </div>
                          <button type="submit" name="save" id="save" class="btn btn-primary btn-sm">Simpan</button> 
                          <button class="btn btn-sm btn-warning" id="clear">&#x232B;Clear Signature</button>
                          &nbsp; <input type="button" name="back" id="close" value="Close" class="btn btn-info btn-sm" onClick="javascript:window.opener.location.reload();; window.close();">
                  </form>

                  </div>


                  </div>

                  </div>         
                        
                            
                      </div>

                </section>
            </div>
        </div>
  </section>    
</div>
 
  <?=$this->include('tpl/footer_popup')?>
  <style>
    .ui-datepicker{z-index:1600!important}
    .kbw-signature {
        width: 400px;
        height: 200px;
    }

    #sig canvas,#sig_1 canvas {
        width: 100% !important;
        height: auto;
    }
  </style>

<link rel="stylesheet" type="text/css" href="<?=PLUGIN_URL?>signature_pad/jquery.signature.css">
<script type="text/javascript" src="<?=PLUGIN_URL?>signature_pad/jquery.signature.min.js"></script>

<script>

 
		
    var sig = $('#sig').signature({
        syncField: '#signature64',
        syncFormat: 'PNG'
    });
  
    $('#clear').click(function(e) {
        e.preventDefault();
        sig.signature('clear');
        $("#signature64").val('');
    });

   

$(document).ready(function() {
  

    $('button#save').click(function(e) {
        e.preventDefault();
        var $this = $('button#save');
        $this.button('loading');
        var ttd_baru = $('#signature64').val();
		var id_ttd = $('#txtid_td').val();
        var id_pasien = $('#txtidxpasien').val();
        var ttd_nama = $('#txtnama_ttd').val();
        var ttd_lama = $('#txtttd').val();
      
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "<?=base_url()?>browse/save_tandatangan_pj_pasien",
            data: {id_ttd: id_ttd,ttd_baru: ttd_baru, ttd_lama: ttd_lama, id_pasien: id_pasien,ttd_nama: ttd_nama,save:true },
            success: function(response) {
                var options = {
                    "closeButton": true,
                    "positionClass": "toast-bottom-center",
                };
                if (response.status === 'success') {
                    toastr.success('Simpan Data Sukses', 'Sukses', options);

                    $('#dsp_ttd,#dsp_ttd_1').html(response.message);
                } else {
                    toastr.error('Gagal Simpan Data: ' + response.message, 'Gagal', options);
                }
                $this.button('reset');
                       
            },
            error: function(xhr, status, error) {
                console.error('Error occurred: ' + error);
                var options = {
                    "closeButton": true,
                    "positionClass": "toast-bottom-center",
                };
                toastr.error('Gagal Simpan Data', 'Gagal', options);
                $this.button('reset');
               
            }
        });
    });

   
})
   
</script>   


</body>
</html>