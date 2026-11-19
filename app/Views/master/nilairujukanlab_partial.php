 <?php
 use App\Libraries\Tree;
$this->tree = new Tree();
?>
  <div class="dd" id="labTree">
 <!-- HEADER TABLE -->
    <div class="dd-table-header">
        <div class="col-nama">Nama</div>
        <div class="col-tarif">Tarif</div>
        <div class="col-satuan">Satuan</div>
        <div class="col-action">Action</div>
    </div>
    
    <ol class="dd-list">
        <?=$this->tree->buildTreeTable($kategori, $sub) ?>
    </ol>

  </div>