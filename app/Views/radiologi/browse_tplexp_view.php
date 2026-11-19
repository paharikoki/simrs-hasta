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
?>
<!DOCTYPE html>
<html>
<head><title>Template Hasil Expertise Radiologi</title>
<?=$this->include('tpl/header')?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<script type="text/javascript">
function pilihval(hasilStr,kesimpulanStr){
	  window.opener.CKEDITOR.instances.txthasil.insertHtml(hasilStr);
    window.opener.CKEDITOR.instances.txtkesimpulan.insertHtml(kesimpulanStr);
    window.opener.document.form_hasil.txtkesimpulan.focus();
    window.close();
    
  }
  </script>
</head>
<body class="hold-transition text-sm">
<div class="wrapper">


    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Template Hasil Expertise </h3>
            
            </div>
            <div class="card-body">
<?php 
echo $this->include('radiologi/forms/ftpl_expertise');
?>

<table id="data" class="table table-bordered table-striped table-hover" width="100%">
        <thead>
          <tr class="bg-gradient-lightblue">
            <th width="8%">No</th>
            <th width="10%">Judul</th>
            <th>Hasil</th>
            <th width="20%">Kesimpulan</th>
            <th width="15%">Action</th>
          </tr>
        </thead>
        <tbody></tbody>
        <tfoot>
          <tr class="bg-gradient-lightblue">
            <th width="8%">No</th>
            <th width="10%">Judul</th>
            <th>Hasil</th>
            <th width="20%">Kesimpulan</th>
            <th width="15%">Action</th>
          </tr>
        </tfoot>
    </table>
    </div>
        </div> 
    </section>
 <?=$this->include('tpl/footer_popup')?>



<script>
$(document).ready(function () {
    <?=$add_js?>
$('#myform1').validate({
        onkeyup: false,
        ignore: [],
        rules: {

		"txthasil1": {
			required: function(){CKEDITOR.instances.txthasil1.updateElement();}
		}
		
	
},
messages : {

"txthasil1": { required: "Harus Diisi"}
},
errorPlacement: function(error, element) {

					if (element.attr("name")=="txthasil1"  )
					{
										
							error.insertBefore("textarea.ckeditor");
					}

					else {
							error.insertAfter(element);
					}
				},
        submitHandler: function(form) {
            var $this = $('button#save');
            $this.button('loading');
            $.ajax({
                url: '<?=base_url()?>radiologi/tpl_expertise_save',
                type: 'POST',
                data: $('form').serialize(),
                success: function(response) {
                    var res = response;
                    toastr.success('Simpan Data Sukses');
                    $this.button('reset');
                    if ($('#txtID').val() == '') {
                        $('input[type="text"],textarea').val('');
                    }

                    otable.ajax.reload();
                },
                error: function() {
                    //alert('Gagal Simpan Data'); 
                    toastr.error('Gagal Simpan Data');
                },

            })
            return false;
        }
});
   $('#data tbody').on('click','button#pilih',function(){
    // $('form#myform').show();
      var hasil = $(this).attr('data-hasil');
      var kesimpulan = $(this).attr('data-kesimpulan');
     
    window.opener.CKEDITOR.instances.txthasil.insertHtml(hasil);
    window.opener.CKEDITOR.instances.txtkesimpulan.insertHtml(kesimpulan);
  
    alert('Data Berhasil di Copy');
    window.close();
  
})
});
</script>
  
</body>
 </html>	