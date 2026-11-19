<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
use App\Libraries\Lapp;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->db = db_connect();
$this->request = \Config\Services::request();
echo $this->include('master/forms/fkamarkelas');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
            <table id="data" class="table table-bordered table-striped" width="100%">
              <thead class="bg-gradient-lightblue">
                <tr>
                <th width="5%">No</th>
                <th>NAMA</th>
                <th>KELAS</th>	
                <th>DEPARTEMEN</th>	
                <th>JUMLAH TT</th>
                <th>FASILITAS</th>
                <th>KETERANGAN</th>
                <th>NO RUANG</th>
			          <th>TARIF</th>
                <th width="15%">Action</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot class="bg-gradient-lightblue">
                <tr>
                <th width="5%">No</th>
                <th>NAMA</th>
                <th>KELAS</th>	
                <th>DEPARTEMEN</th>	
                <th class="text-right"><?php
                $qtot = $this->db->query("select sum(JUMLAH_TT) jumlah_tt from m_ruang where STATUSID=1 AND IS_KAPASITAS=1");
                $rtot = $qtot->getRow();
                echo $rtot->jumlah_tt;
                ?></th>
                <th>FASILITAS</th>
                <th>KETERANGAN</th>
                <th>NO RUANG</th>
			          <th>TARIF</th>
                <th width="15%">Action</th>
                </tr>
              </tfoot>
            </table>
                  
    </div>
  </div>
</section>

<?= $this->endSection() ?>
<!-- s: Modal -->
<div class="modal fade text-left" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h4 class="modal-title"></h4>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                  </button>
                                </div>
                                <div class="modal-body">
                               
                               </div>
                                <div class="modal-footer">
                                  <!-- <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close</button> -->
                                
                                </div>
                              </div>
                            </div>
  </div>
<!-- e: Modal -->
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready( function () {
    <?=$add_js?>
    $('#data tbody').on('click', '#btnadd', function (event) {
      event.preventDefault();
      var kode = $(this).attr('kode');
      open_modal('Detail Kamar','<?=base_url()?>master/detail_ruang/'+kode,'<img src="<?=IMG_URL?>ajax-loader1.gif">');
    })

    $("select#selkelompok_tarif").on('change',function (){
      
    
      var selectValues = $("#selkelompok_tarif").val();
      var tarif_hidden = $("#TARIFHIDDEN").val();
      var posting = $.post('<?=base_url()?>ajaxload/kelompoktarif',{kdkelompok:selectValues, kdtarif:tarif_hidden, load_tarif:'true'});
        posting.done(function(data){
          $('#seltarif').html(data);
        })
    })
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>