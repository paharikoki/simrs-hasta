<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<link type="text/css" rel="stylesheet" href="<?=PLUGIN_URL?>nestable/jquery.nestable.css">
<script type="text/javascript" src="<?=PLUGIN_URL?>nestable/jquery.nestable.js"></script>
<style>

.dd-row {
    display: flex;
    align-items: center;
    margin-top: -4px;
    /* padding: 2px 2px 0px 2px;
    margin: 2px 0px 2px 4px; */
    /* border-bottom: 1px solid #dee2e6;*/
    font-weight: normal; 
}

.dd-table-header {
    display: flex;
    align-items: center;
    padding: 2px 2px 0px 2px;
    margin: 2px 0px 2px 4px;
    border: 1px solid #dee2e6;
    font-weight: normal;
    background: #f8f9fa;
    font-weight: bold;
    font-size: 0.875rem;
}

.col-nama {
    /* flex: 4; */
     flex: 4;
    padding-left: 5px;
}

.col-level {
    flex: 1;
    text-align: center;
}

.col-tarif {
    flex: 1;
    text-align: center;
}

.col-satuan {
    flex: 1;
    text-align: center;
}

.col-action {
    flex: 2;
    text-align: right;
}

.root-row {
    background: #e9ecef;
    font-weight: bold;
}

.level-1 { background:#ffffff; }
.level-2 { background:#fdfdfd; }
.level-3 { background:#fcfcfc; }
.level-4 { background:#fafafa; }

.dd-handle {
    cursor: move;
}

/* HOVER EFFECT */
.dd-row:hover {
    background: #f1f3f5;
}

.dd-item > button.dd-collapse,
.dd-item > button.dd-expand {
    font-size: 13px;
    font-weight: normal;
}

/* Sembunyikan tombol collapse/expand jika ol (daftar anak) kosong */
.dd-item > ol:empty ~ button {
    display: none !important;
}

/* Atau jika struktur HTML menghapus elemen <ol> sepenuhnya saat tidak ada anak */
.dd-item:not(:has(li)) > button {
    display: none !important;
}

</style>

<?php

use App\Models\Mapp;
use App\Libraries\Tree;
$this->mapp = new Mapp();
$this->tree = new Tree();
$this->request = \Config\Services::request();
$this->db = db_connect();
echo $this->include('master/forms/fnilai_rujukan_lab');

?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
       <div id="nestable-menu">
        <button type="button" data-action="expand-all" class="btn btn-info btn-xs">Expand All</button>
        <button type="button" data-action="collapse-all" class="btn btn-info btn-xs">Collapse All</button>
    </div>
      <div id="TreeWrapper">
        <div class="dd" id="labTree">
      <!-- HEADER TABLE -->
          <div class="dd-table-header">
              <div class="col-nama">Nama</div>
              <div class="col-tarif">Tarif</div>
              <div class="col-satuan">Satuan</div>
              <div class="col-action">Action</div>
          </div>
          
          <ol class="dd-list">
              <?= $this->tree->buildTreeTable($kategori, $sub) ?>
          </ol>

        </div>
      </div>
<input type="hidden" id="labTree-output">
<button id="saveTree" class="btn btn-primary btn-md mt-3">
    Simpan 
</button>
<div id="load"></div>
            </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>

<script type="text/javascript">
function reloadTree(){
    $('#TreeWrapper').load(
        "<?=base_url('master/load_tree')?>",
        function(){
            $('#labTree').nestable({
                maxDepth: 6
                
            });

        }
    );

}

$(document).ready( function () {
   <?=$add_js?>

    $('#nestable-menu').on('click', function(e)
    {
        var target = $(e.target),
            action = target.data('action');
        if (action === 'expand-all') {
            $('.dd').nestable('expandAll');
        }
        if (action === 'collapse-all') {
            $('.dd').nestable('collapseAll');
        }
    });

     var updateOutput = function(e)
    {
        var list   = e.length ? e : $(e.target),
            output = list.data('output');
        if (window.JSON) {
            output.val(window.JSON.stringify(list.nestable('serialize')));//, null, 2));
        } else {
            output.val('JSON browser support required');
        }
    };

$('#labTree').nestable({
    maxDepth: 6
})  .on('change', updateOutput);

    // output initial serialised data
    updateOutput($('#labTree').data('output', $('#labTree-output')));

    $('#nestable-menu').on('click', function(e)
    {
        var target = $(e.target),
            action = target.data('action');
        if (action === 'expand-all') {
            $('.dd').nestable('expandAll');
        }
        if (action === 'collapse-all') {
            $('.dd').nestable('collapseAll');
        }
    });



$("#load").hide();
    $(document).on('change','.dd', function() {
        $("#load").show();
     
          var dataString = { 
              data : $("#labTree-output").val(),
            };

        $.ajax({
            type: "POST",
            url: "<?=base_url('master/nilairujukanlab_save1')?>",
            data: dataString,
            cache : false,
            success: function(data){
              $("#load").hide();
              //console.log('simpan sukses');
              toastr.success('Simpan Data Sukses');
            } ,error: function(xhr, status, error) {
               let msg = xhr.responseJSON?.error || "Gagal Simpan Data";
                    toastr.error(msg);
            },
        });
    });

    $("#saveTree").click(function(){
         $("#load").show();
     
          var dataString = { 
              data : $("#labTree-output").val(),
            };

        $.ajax({
            type: "POST",
            url: "<?=base_url('master/nilairujukanlab_save1')?>",
            data: dataString,
            cache : false,
            success: function(data){
              $("#load").hide();
              //alert('Data Berhasil Disimpan');
                toastr.success('Simpan Data Sukses');
          
            } ,error: function(xhr, status, error) {
               let msg = xhr.responseJSON?.error || "Gagal Simpan Data";
                    toastr.error(msg);
              //alert(error);
            },
        });
    });

 
    $(document).on("click","button.btn-add",function() {
        var id = $(this).data('id');
       open_modal('Form Nilai Rujukan','<?=base_url()?>master/detail_nilairujukanlab_add/'+id,'<img src="<?=IMG_URL?>ajax-loader1.gif">');
    });

    $(document).on("click","a.del-button",function() {
        var x = confirm('Apakah anda yakin mau menghapus?');
        var id = $(this).data('id');
        if(x){
            $("#load").show();
             $.ajax({
                type: "POST",
                url: "<?=base_url('master/nilairujukanlab_del')?>",
                data: { kode : id },
                cache : false,
                success: function(data){
                  $("#load").hide();
                  $("li[data-id='" + id +"']").remove();
                } ,error: function(xhr, status, error) {
                  alert(error);
                  
                },
            });
        }
    });

   

$('#myform1').validate({
            onkeyup: false,
            submitHandler: function(form) {
                var $this = $('button#save');
                $this.button('loading');
                $.ajax({
                    url: '<?= base_url()?>master/nilairujukanlab_save',
                    type: 'POST',
                    data: $('form').serialize(),
                    success: function(response) {
                        var res = response;

                        /*$('#hasilsimpan').html(res).fadeIn();
                        				$('#hasilsimpan').html(res).fadeOut(4000);*/
                        toastr.success('Simpan Data Sukses');
                        $this.button('reset');
                        if ($('#txtID').val() == '') {
                            $('input[type="text"],textarea').val('');
                        }

                        reloadTree();
                    },
                    error: function(xhr) {
                        //alert('Gagal Simpan Data'); 
                        let msg = xhr.responseJSON?.error || "Gagal Simpan Data";
                        toastr.error(msg);
                    },

                })
                return false;
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);

            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');

            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');

            }
        });

        $('.dd-item').each(function() {
    // Cek apakah item ini tidak memiliki anak (li) di dalam listnya
    if ($(this).children('ol').children('li').length === 0) {
        // Sembunyikan tombol collapse dan expand
        $(this).children('button[data-action="collapse"]').hide();
        $(this).children('button[data-action="expand"]').hide();
        // Opsional: Hapus list kosongnya agar tidak memakan space
        $(this).children('ol').remove();
    }
});
  
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>