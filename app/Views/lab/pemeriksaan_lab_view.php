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
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Pemeriksaan Lab</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <form role="form" name="myform1" id="myform1" method="get">
                <div class="row match-height pb-2">
                <?php 
                $get_norm = ($this->request->getGet('txtnorm') != '')?trim($this->request->getGet('txtnorm')):'';
                $get_nama = ($this->request->getGet('txtnama') != '')?trim($this->request->getGet('txtnama')):'';
                $get_tgl1 = ($this->request->getGet('txttgl1') != '')?trim($this->request->getGet('txttgl1')):date('d-m-Y');
                $get_tgl2 = ($this->request->getGet('txttgl2') != '')?trim($this->request->getGet('txttgl2')):date('d-m-Y');
                ?>
                  <div class="col-lg-3 col-md-3"><?=text_('txtnorm', $get_norm, '8', '','[NO RM]')?></div>
                  <div class="col-lg-3 col-md-3"><?=text_('txtnama', $get_nama, '100', '','[Nama Pasien]')?></div>
									 <div class="col-lg-2 col-md-2">
								
             <label class="checkbox-inline font-weight-normal"> <input type="checkbox" value="1" name="cektgl" id="cektgl"  <? if( $this->request->getGet('cektgl')=='1') echo 'checked'; ?>> &nbsp; Tanggal Order </label> </div>
           
                  <div class="col-lg-2 col-md-2"><?=text_date('txttgl1',$get_tgl1,'10','','[Tgl Periksa 1]')?></div>
                  <div class="col-lg-2 col-md-2"><?=text_date('txttgl2',$get_tgl2,'10','','[Tgl Periksa 2]')?></div>
                </div>  
                 <div class="row match-height pb-2">
                  <div class="col-lg-3 col-md-3">
                  
                  <button type="submit" class="btn btn-primary btn-sm">Cari</button> 
                  <button type="reset" name="reset" id="reset" class="btn btn-warning btn-sm" onclick="window.location = window.location.pathname;">Reset</button>
                  </div>
						</div>
            </form>
            <p>&nbsp;</p>  
           <?php
						
 $tgl_kunjungan = $tgl_kunjungan2 =''; 
 $search='where a.STATUSID!=0 ';  
 
 if ($this->request->getGet('cektgl') && trim($this->request->getGet('cektgl'))==1){	  
  $start  = date('Y-m-d');
  $end  = date('Y-m-d');
      if($this->request->getGet('txttgl1') != ''){
        $start = date('Y-m-d',strtotime($this->request->getGet('txttgl1')));
      }
      if($this->request->getGet('txttgl2') != ''){
        $end = date('Y-m-d',strtotime($this->request->getGet('txttgl2')));
      }
      $search= $search.' AND a.TANGGAL_ORDER >= \''.$start.' 00:00:00\' AND a.TANGGAL_ORDER <= \''.$end.' 23:59:59\'';

 } 

 
$norm = "";
if($this->request->getGet('txtnorm')!='') {
    $norm =trim($this->request->getGet('txtnorm'));
} 

if($norm !="") {
    $search = $search." AND b.NOMR LIKE '%".$norm."%' ";
}

$nama = "";
if($this->request->getGet('txtnama')!='') {
    $nama =trim($this->request->getGet('txtnama'));
} 

if($nama !="") {
    $search = $search." AND lower(b.NAMA) LIKE '%".strtolower($nama)."%' ";
}
            $qp = $this->mpenunjang->list_all_pemeriksaanlab($search);
            //$qp = $this->db->query("select * from dblink('db_link_con','select nama_lengkap from tpp.mr limit 100') as object_list(nama_lengkap varchar)");
            $no = 1;
            ?>
 

            <table id="listdata" class="table table-bordered table-striped table-hover" cellspacing="0" width="100%" align="center">
            <thead class="bg-gradient-lightblue">
              <tr>

                <th width="3%">NO </th>
								  <th>Tanggal Order</th>
                  <th>Tgl Pengambilan Sampel</th>
                <th>No RM</th>
              
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>Klinik/ Ruang</th>
								<th>Asal Order</th>
								<th>Dokter Pengirim</th>
                <th>Cara Bayar</th>
                <th>Tgl Periksa</th>
                <th>C/E</th>
                <th>Nama Pemeriksaan</th>
                <th>No Periksa</th>
                <th>Petugas</th>
                <th> </th>

              </tr>
                      
            </thead> 
							<tbody> 
							 <?php foreach ($qp->getResultArray() as $rp) {  $bgcolor = ($rp['STATUSID']==2)?'bg-teal':''; 
                
                 $qnp = $this->db->query("SELECT *
FROM v_namapemeriksaan_olab 
WHERE KHASH='".$rp['KHASH']."' limit 1")->getRowArray();
                ?>
            
							<tr class="<?=$bgcolor?>">

                <td width="3%"><?=$no?></td>
								 <td><?=$rp['TANGGAL_ORDER']?></td>
                 <td>  <?php if($rp['TGLPENGAMBILAN']!='1970-01-01 07:00:00' && trim($rp['TGLPENGAMBILAN'])!='') { echo $rp['TGLPENGAMBILAN']; } else { echo ''; }
                 echo ($rp['ORDER_KELUAR']==1)?'<br><span class="badge bg-success">Order Keluar RS</span>':'';
                 ?></td>
                <td><?=$rp['NOMR']?></td>
               
                <td><?=html_decode($rp['NAMA'])?></td>
               <td><?=$rp['ALAMAT']?> </td>
            <td><?php $link ='rawatjalan';
								if ($rp['JENIS_LAYANAN']=='2') {
								  $link = 'rawatjalan';
                  $s=3;
                  $asal_order = 'IGD';
                  $qkamar = $this->mapp->qpoly($rp['IDRUANG']);
                  $rk = $qkamar->getRowArray();
                  $kamar = $rk['NAMA'];
								}	else if ($rp['JENIS_LAYANAN']=='3') {
                  $link = 'rawatjalan';
                  $s=3;
                  $asal_order = 'Rawat Jalan';
                  $qkamar = $this->mapp->qpoly($rp['IDRUANG']);
                  $rk = $qkamar->getRowArray();
                  $kamar = $rk['NAMA'];
                } else if ($rp['JENIS_LAYANAN']=='4') {
									$link = 'rawatinap';
                  $s=4;
                  $asal_order = 'Rawat Inap';
                  $qkamar =  $this->mapp->qkamarkelas($rp['IDRUANG']);
                  $rk = $qkamar->getRowArray();
                  $kamar = $rk['NAMA'].'/'.@$rp['NOTT'];
								}	 
                
                echo $kamar;
                ?></td>
            <td><?=$rp['LAYANAN']?></td>
            <td><?=$this->simrs->get_nama_karyawan($rp['KDDOKTER'])?></td>
                <td><?php 
                    echo $rp['carabayar'];
               
                ?></td>
                <td><?=$rp['TGL_MULAI']?></td>
                <td><?php $jenis = ($rp['JENIS']=='c')?'<span class="badge bg-warning">Cito</span>':'<span class="badge bg-primary">Elektif</span>'; echo $jenis; ?></td>
                 <td><?php if (@$qnp['nama_pemeriksaan']!='') { echo @$qnp['nama_pemeriksaan']; } ?></td>
                <td><?=$rp['NOLAB']?></td>
                <td><?=$this->simrs->get_nama_karyawan($rp['PETUGAS'])?></td>
                <th> <? if ($rp['STATUSID'] == 1) { ?>

            <a href="<?=base_url()?>laboratorium/hasillab?s=<?=$s?>&idx=<?=$rp['IDXDAFTAR']?>&idp=<?=$rp['IDXPASIEN']?>&khash=<?=$rp['KHASH']?>" >
            <input type = "button" value = "PERIKSA" class="btn btn-info btn-sm" /></a >
            <?php } else  { 
			$qfile = $this->mpenunjang->list_uploadlab($rp['IDXPASIEN'],$rp['IDXDAFTAR']);
            if ($qfile->getNumRows() > 0 ) {
			  $jml = '<span class="badge badge-secondary">'.$qfile->getNumRows().'</span>';	
			} else {
			  $jml =''; 	
			}
									
								
			?>
                <a href = "<?=base_url()?>laboratorium/hasillab?s=<?=$s?>&idx=<?=$rp['IDXDAFTAR']?>&idp=<?=$rp['IDXPASIEN']?>&khash=<?=$rp['KHASH']?>" class="btn btn-success btn-sm">
                    SUDAH PERIKSA <?=$jml?></a >
            <?php } 
									
							 $link ='rawatjalan';
								if ($rp['JENIS_LAYANAN']=='2') {
									$link = 'igd';
								}	 else if ($rp['JENIS_LAYANAN']=='3') {
									$link = 'rawatjalan';
								}	 else if ($rp['JENIS_LAYANAN']=='4') {
									$link = 'rawatinap';
								}	 else if ($rp['JENIS_LAYANAN']=='5') {
									$link = 'kamarbersalin';
								}	 else if ($rp['JENIS_LAYANAN']=='6') {
									$link = 'kamaroperasi';
								}				 															
								$url_print =base_url().$link.'/order_lab_print?idp='.$rp['IDXPASIEN'].'&idx='.$rp['IDXDAFTAR'].'&khash='.$rp['KHASH'].'&print=ok';				
								?>
									
  &nbsp;  <a class="btn btn-default btn-sm" type="button" id="print_order" href="<?=$url_print?>" target="_blank" title="Print Order"> <i class="fa fa-print"> </i> Print Order </a> </th>

              </tr>
						<?php $no++;  } ?>	
						</tbody>
            <tfoot class="bg-gradient-lightblue">
              <tr>
             
                <th width="3%">NO </th>
                <th>Tgl Order</th>
                <th>Tgl Pengambilan Sampel</th>
                <th>No RM</th>
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>Klinik/ Ruang</th>
                <th>Asal Order</th>
                <th>Dokter Pengirim</th>
                <th>Cara Bayar</th>
                <th>Tgl Periksa</th>
                <th>C/E</th>
                 <th>Nama Pemeriksaan</th>
                <th>No Periksa</th>
                <th>Petugas</th>
                <th> </th>

              </tr>
            </tfoot>           
            </table>                          
            <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
 $(document).ready(function(){
   <?=$add_js?>

   $(".select2").select2();
 

 $( "#txttgl1" ).datepicker({
    changeMonth: true,
    changeYear: true,
    dateFormat: "dd-mm-yy", 
    yearRange: "-1:+0",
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
    yearRange: "-1:+0",
    defaultDate: "+1w",
    changeMonth: true,
    numberOfMonths: 1,
    onClose: function( selectedDate ) {
    $( "#txttgl1" ).datepicker( "option", "maxDate", selectedDate );
    }
  });
 
 

   var otable = $("#listdata").DataTable({
              dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
                "processing": true,
              "serverSide": false,
              "responsive": true,  
              "autoWidth": false,
              orderCellsTop: "true",
              fixedHeader: "true",
              select: "true",
              buttons: [
              {
                  extend: 'collection',
                  text: 'Export',
                  className: 'btn-primary btn-xs',
                  buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
              },
              {
                  text: 'Select all',
                  className: 'btn btn-xs',
                  action: function() {
                      otable.rows().select();
                  }
              },
              {
                  text: 'Select none',
                  className: 'btn btn-xs btn-default',
                  action: function() {
                    otable.rows().deselect();
                  }
              },
              {
                extend: 'colvis',
                text : 'ColVis',
                className: 'btn btn-xs btn-primary'
              }
              ],
              
              "order": [[1, "desc"]],
              "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
              "columnDefs": [
              {
                  "targets": [0],
                  "searchable": false,
                  "orderable": false,
                  "visible": true
              },  {
                  "targets": [1],
                  "searchable": false,
                  "orderable": false,
                  "visible": true
              }],
              "initComplete": function(){ 
                 $("#listdata").show(); 
              }
          });
      otable.buttons().container()
        .appendTo( '#listdata_wrapper .col-sm-6:eq(0)' );
      $('#btn-filter').click(function(){ 
        otable.draw();
      });
      
    var searchWait = 0;
    var searchWaitInterval;
    $('.dataTables_filter input')
    .unbind() // leave empty here
    .bind('input', function(e){ //leave input
        var item = $(this);
        searchWait = 0;
        if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
            if(searchWait >= 3){
                clearInterval(searchWaitInterval);
                searchWaitInterval = '';
                searchTerm = $(item).val();
                otable.search(searchTerm).draw(); // change to new api
                searchWait = 0;
            }
            searchWait++;
        },200);

    });
<?php if(!$this->request->getGet('cektgl')):  ?>
$("#txttgl1,#txttgl2").attr('disabled','disabled');
<?php endif; ?>
$('input:checkbox[name=cektgl]').on('change', function (e) {
e.preventDefault();
if ($(this).is(':checked')) {
$("#txttgl1,#txttgl2").removeAttr('disabled');
} else {
$("#txttgl1,#txttgl2").attr('disabled','disabled');
}
});   


  
  
  });
</script>
<?= $this->endSection() ?>