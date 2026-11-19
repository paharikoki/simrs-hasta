<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();
echo $this->include('master/forms/fdep');
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
     
     <p><button class="btn btn-success btn-sm" name="btnexp" id="btnexp">Expand</button> 
			<button class="btn btn-success btn-sm" name="btncol" id="btncol">Collapse</button></p>
			<table class="table tree1">
				   <tr>
						<td><i class="fa fa-desktop"></i> Root</td><td></td><td></td>
					</tr>
    <?php   
    $output='';
    $qmenu = $this->mapp->qdep(0);   
		foreach ($qmenu->getResult('array') as $row) {
			if ($row['PARENTID'] != 0) {
				$addtree = ' treegrid-parent-' . $row['PARENTID'] . '';
			} else {
				$addtree = '';
			}
    
			$output .= '<tr class="treegrid-' . $row['ID'] . '' . $addtree . '">
						<td>' . $row['NAME'] . '</td>
						<td>' . $row['SEQ'] . '</td>
						<td>
						<a href="?mod=edit&id=" id="btnstaff" class="btn btn-warning btn-xs" title="isi staff"><i class="fa fa-user"></i></a> 
						<a href="?mod=edit&id=' .  enc_dec(1, $row['ID']) . '" id="btnedit" class="btn btn-success btn-xs" title="Edit Data"><i class="fa fa-edit"></i></a> 
            <a href="#" id="btndel" kode1="' . enc_dec(1,$row['ID']) . '" class="btn btn-danger btn-xs" title="Delete"><i class="fa  fa-times"></i></a></td></tr>';
		}
		$output .= '</table>';
    echo $output;
    ?>
   
       
      </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link rel="stylesheet" href="<?=PLUGIN_URL?>jquery-treegrid/jquery.treegrid.css">
<script type="text/javascript" src="<?=PLUGIN_URL?>jquery-treegrid/jquery.treegrid.min.js"></script>
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
   
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>