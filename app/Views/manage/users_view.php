<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();
$get = $this->request->getGet();
echo $this->include('manage/forms/fusers');
$output ='';
?>
<section class="content">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Data</h3>

      <div class="card-tools">
        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
          <i class="fas fa-minus"></i>
        </button>
      
      </div>
    </div>
    <div class="card-body">
    <table id="data" class="table table-bordered table-striped table-hover" width="100%">
              <thead class="bg-gradient-lightblue">
                <tr>
                  <th width="8%">No</th>
                  <th>Name</th>
                  <th>User Name</th>
                  <th>User Group</th>
                  <th>Profesi</th>
                  <th>Departemen</th>
                  <th>Status Login</th>
                  <th width="15%">Action</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot class="bg-gradient-lightblue"> 
                <tr>
                  <th width="8%">No</th>
                  <th>Name</th>
                  <th>User Name</th>
                  <th>User Group</th>
                  <th>Profesi</th>
                  <th>Departemen</th>
                  <th>Status Login</th>
                  <th width="15%">Action</th>
                </tr>
              </tfoot>
            </table>
     
           
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>

<script>

  $(document).ready( function () {
  
    <?=$add_js?> 
    
    $('#data tbody').on('click', '#btnaktif', function() {
            if (confirm('Apakah kamu ingin Mengaktifkan User ini?')) {
                var data = otable.rows($(this).closest('tr')[0]);
                var kode = $(this).attr('kode');
                $.post('<?=base_url()?>manage/users_aktif', {
                    kode: kode
                }, function(data) {
                    otable.ajax.reload();
                });
            }
        });

     
    

    $('#selceknik').on('click', function() {
      var cek = $(this).is(':checked');
      var fnip = $('#txtnip').val();
      if (cek==true) {
        $('#txtnik').val(fnip);
      } else {
        $('#txtnik').val('');
      }
    });

   
  

}); /* e: doc ready */     
</script>
<?= $this->endSection() ?>