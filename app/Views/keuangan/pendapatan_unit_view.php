<?php
use App\Models\Mapp;
use App\Models\Mreg;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
      <form method="get" name="cari" id="cari">
         <div class="row match-height">
          <div class="col-3">
              <?php 
            $tgl1 = ($this->request->getGet('txttgl1'))?$this->request->getGet('txttgl1'):date('d-m-Y');  
            $tgl2 = ($this->request->getGet('txttgl2'))?$this->request->getGet('txttgl2'):date('d-m-Y');  
            ?>
            <?=text_date('txttgl1',$tgl1,'10','','[Periode 1]')?>
          </div>
          <div class="col-3">
            <?=text_date('txttgl2',$tgl2,'10','','[Periode 2]')?> 
          </div>
            <div class="col-4">
              <?=btn_submit_small()?>
          </div>
        </div>
        </form>
      <p>&nbsp;</p>
<?php
  $kondisi=$waktu='';$addwhere='';
$start  = "'".date('Y-m-d 00:00:00')."'";
$end  =  "'".date('Y-m-d 23:59:59')."'";
if ($this->request->getGet('txttgl1') && trim($this->request->getGet('txttgl1'))!=""){
  $start  = "'".date('Y-m-d 00:00:00',strtotime(trim($this->request->getGet('txttgl1'))))."'";
}
if ($this->request->getGet('txttgl2') && $this->request->getGet('txttgl2')!=""){
  $end  = "'".date('Y-m-d 23:59:59',strtotime(trim($this->request->getGet('txttgl2'))))."'";
}
$waktu  = " AND (a.MULAI between ".$start." and ".$end.")";

//$kondisi.=$waktu.$knama.$knomr.$kruang.$kbyr.$kpulang;
$kondisi.=$waktu;
//echo $kondisi;
$addwhere .= " where a.JENIS_LAYANAN!=4 and a.STATUS!='BATAL' ".$kondisi."";
        $rs = $this->db->query("select a.*,b.NAMA_TARIF,b.ID_KELOMPOK,c.NAMA as namapoly,gd.NAMA as nama_gruptindakan from t_billing_detail a 
			   left join m_tarif b on a.IDTARIF=b.ID
         left join m_kelompok_tarif gd on b.ID_KELOMPOK=gd.ID
			   left join m_poly c on a.KDPOLY=c.ID
			   ".$addwhere." group by b.NAMA_TARIF order by b.NAMA_TARIF ASC");

                   
?>                
    <table id="datalist" class="table table-bordered table-hover nowrap table-responsive" cellspacing="0" width="100%">
        <thead>
          <tr class="bg-gradient-lightblue">
                      
            <th width="3%">NO </th>
            <th width="10%">Nama Tindakan</th>
           <th width="7%">Grup Tindakan</th>
           <?
		   //$_arrpenunjang = array("11."=>"Elektromedis","17."=>"Laboratorium","20."=>"Radiologi");
		   $qklinik = $this->mapp->qpoly(0);
		   foreach ($qklinik->getResultArray() as $rklinik) :
		   
		   echo '<th width="5%">'.$rklinik['NAMA'].'</th>';
		   endforeach;
		   
		
		   ?>
            <th width="6%">Total</th>            
          </tr>
                 
        </thead> 
        <tbody>
        <?php
        $i = 1; $total_samping= $total_samping= $total_all=0; $total_all2=0; $total_all1=0;
        if ($rs->getNumRows() > 0 ) {
        foreach ($rs->getResultArray() as $row) {
			
        ?>
            <tr>
            <td><?=$i?></td>
            <td><?=$row['NAMA_TARIF']?></td>
            <td><?=$row['nama_gruptindakan']?></td>
            <?php
			 $total_samping1 = $total_samping2  = 0;
           foreach ($qklinik->getResultArray() as $rklinik) :
		     
		     $qsub = $this->db->query("select SUM(QTY*TARIFRS) as subtotal from t_billing_detail where  JENIS_LAYANAN!=4 and STATUS!='BATAL' AND KDPOLY='".$rklinik['ID']."' AND IDTARIF='".$row['IDTARIF']."' AND (MULAI between ".$start." and ".$end.") 
limit 1");
             $rsub = $qsub->getResultArray();
		   echo '<td align="right">'.Money(@$rsub[0]['subtotal']).'</td>';
		    $total_samping1 = $total_samping1 + @$rsub[0]['subtotal'];
		   endforeach;
		   
		   
		   ?>
             <td align="right">
             <?=Money(@$total_samping1)?>
             </td>
          </tr> 
          <?php  $total_all1 = $total_all1 +  $total_samping1;  $i++; } } ?>
        </tbody>
         <tfoot>
          <tr class="bg-gradient-lightblue">
                      
            <td width="3%">NO </td>
           <td width="10%">Nama Tindakan</td>
           <td width="7%">Grup Tindakan</td>
           <?
		  
		   $qklinik = $this->mapp->qpoly(0);
		   foreach ($qklinik->getResultArray() as $rklinik) :
		   $qsubtotal = $this->db->query("select SUM(QTY*TARIFRS) as subtotal from t_billing_detail where  JENIS_LAYANAN!=4 and STATUS!='BATAL' AND KDPOLY='".$rklinik['ID']."' AND (MULAI between ".$start." and ".$end.") 
limit 1");
             $rsubtotal = $qsubtotal->getResultArray();
		   echo '<td width="5%" align="right">'.Money(@$rsubtotal[0]['subtotal']).'</td>';
		   endforeach;
		   
		 
		   ?>
            <td width="6%" align="right"><?php    $total_all = $total_all1 + $total_all2; echo Money($total_all); ?></td>            
          </tr>
         </tfoot>
       
    </table>                                               
      <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
$("#datalist").DataTable({
    "responsive": false,
    "autoWidth": false,
    "paging":   true,
    "ordering": false,
    "info":     true
  });
$( "#txttgl1" ).datepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl2" ).datepicker( "option", "minDate", selectedDate );
}
});
$( "#txttgl2" ).datepicker({
changeMonth: true,
changeYear: true,
dateFormat: "dd-mm-yy", 
yearRange: "-2:+0",
defaultDate: "+1w",
changeMonth: true,
numberOfMonths: 1,
onClose: function( selectedDate ) {
$( "#txttgl1" ).datepicker( "option", "maxDate", selectedDate );
}
});
});
</script>
<?= $this->endSection() ?>