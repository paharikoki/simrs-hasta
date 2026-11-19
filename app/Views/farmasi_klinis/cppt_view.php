<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/farmasi_klinis/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD FARMASI KLINIS</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr(655,$current); ?> 
    <h5 class="pt-3 border-bottom">Catatan Perkembangan Pasien Terintegrasi (CPPT) (RM-14)</h5>
			<?php 
if ($this->request->getGet('mod') && ($this->request->getGet('mod')=='edit_cppt' OR $this->request->getGet('mod')=='edit_catatan')) {
$sql2 = "SELECT *
		  FROM t_cppt_ranap
		  WHERE ID='".$this->request->getGet('idt')."' limit 1";

$qry2 =$this->db->query($sql2);

foreach ($qry2->getResultArray() as $rdata2); 
$IDT	= !empty($rdata2['ID']) ? $rdata2['ID'] : '';
$IDRUANG	= !empty($rdata2['IDRUANG']) ? $rdata2['IDRUANG'] : '';
$NOTT	= !empty($rdata2['NOTT']) ? $rdata2['NOTT'] : '';
$EVALUASI_S	= $rdata2['EVALUASI_S'];
$EVALUASI_O	= $rdata2['EVALUASI_O'];
$EVALUASI_A	= $rdata2['EVALUASI_A'];
$EVALUASI_P	= $rdata2['EVALUASI_P'];
$PROFESI= $rdata2['PROFESI'] ;
$CREATED_BY = $rdata2['CREATED_BY'];
$TGL_INPUT=$rdata2['CREATED_DATE'];
$VERIFIKASI=$rdata2['VERIFIKASI'];
$VERIFIKASI_ID=$rdata2['VERIFIKASI_ID'];
$VERIFIKASI_DATE=$rdata2['VERIFIKASI_DATE'];

$REVIEW_ID=$rdata2['REVIEW_ID'];
$REVIEW_DATE=$rdata2['REVIEW_DATE'];
$REVIEW=$rdata2['REVIEW'];
$INSTRUKSI=$rdata2['INSTRUKSI'];

$CATATAN_DPJP_ID=$rdata2['CATATAN_DPJP_ID'];
$CATATAN_DPJP_DATE=$rdata2['CATATAN_DPJP_DATE'];
$CATATAN_DPJP=$rdata2['CATATAN_DPJP'];
$OPERAN=$rdata2['OPERAN'];
$SHIFT=$rdata2['SHIFT'];
$TGLOPERAN=$rdata2['TGLOPERAN'];
		
 }  else {
	
	  $TGL_INPUT=datenow();
	$IDT = $VERIFIKASI = $VERIFIKASI_ID = $VERIFIKASI_DATE  = $CREATED_BY = '';
	$IDRUANG=$idkamar; $NOTT=$nott;
 $EVALUASI_S = $EVALUASI_O = $EVALUASI_A= $EVALUASI_P='';
 $PROFESI=session()->get('idprofesi');
 $REVIEW_DATE='';
$REVIEW=$REVIEW_NIP='';
$INSTRUKSI='';

$CATATAN_DPJP_ID='';
$CATATAN_DPJP_DATE=datenow();
$CATATAN_DPJP='';
$OPERAN=$SHIFT=$TGLOPERAN='';
 }

 if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_cppt') {
	$judul = '<i class="fa fa-edit"></i> Edit CPPT';
    			$collapse = '';
 } else {
	$judul = '<i class="fa fa-plus"></i> Tulis CPPT';
				$collapse = 'collapsed-card';
 }
 

?>			
		<section id="adddata" class="content pt-4">
    <div class="card <?=$collapse?> card-outline card-secondary" id="tuliscppt">
    <div class="card-header">
      <div class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a>  </div>
      <div class="card-tools bg-red p-1">Jika ingin copy paste dari Microsoft Word, copy paste teks nya di Notepad dahulu, jangan langsung </div> 
     
  
    </div>    
    <div class="card-body">
            <form name="form_cppt" id="form_cppt" method="post" action="<?=base_url('farmasiklinis/save_cppt')?>">  
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidruang',$idkamar)?>
					<?=hidden_('txtjenis_layanan', '4')?>
					<?=hidden_('txtidt', $IDT)?>		
					<?=hidden_('txtkelas',$kelas)?>	
					<?=hidden_('txtnott',$nott)?> 
					<?=hidden_('txtida',$ida)?>
           <?=hidden_('txtnorawat',  $norawat)?>
          <?=hidden_('txtkdcarabayar',  $idcarabayar)?>
							<div class="text-right pt-2 pb-2">
        <?php
        $button = btn_submit_small();
		if ($CREATED_BY!='') {
			if ($CREATED_BY==session()->get('idp')) {
			 echo $button;
			} else {
				echo '';
			}
		   } else {
			 echo $button;  
		   }	
        ?>
      </div>  
            <?php include (APPPATH."Views/ranap/forms/fcppt.php"); ?> 
								<div class="pt-2 pb-2">
        <?php
      
	  if ($CREATED_BY!='') {
		if ($CREATED_BY==session()->get('idp')) {
		 echo $button;
		} else {
			echo '';
		}
	   } else {
		 echo $button;  
	   }				
       
        ?>
      </div>  
            </form>
					</div>
			</div>
						</section>	

<!-- s: form notifikasi -->
<?php 
if ($this->request->getGet('mod') && $this->request->getGet('mod')=='edit_catatan') {
	$teks1 = '<i class="fa fa-edit"> </i> Edit Catatan / Notasi DPJP'; 
 
   $coll1	='';
 } else {
	$teks1 =  '<i class="fa fa-plus"> </i> Tulis Catatan / Notasi DPJP';
   $coll1='collapsed-card';
 }
if (session()->get('idprofesi')==4) : ?>
<section id="adddata1" class="content pt-4">
    <div class="card <?=$coll1?> card-outline card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$teks1?></a></h3>
     
    </div>
    <div class="card-body">
	<form method="post" name="form_catatan_cppt" id="form_catatan_cppt" action="<?=base_url('farmasiklinis/save_catatan_cppt')?>"> 
					<?=hidden_('txtidxdaftar',$idxdaftar)?>
					<?=hidden_('txtidxpasien',$idxpasien)?>
					<?=hidden_('txtidruang',$idkamar)?>
					<?=hidden_('txtnott',$nott)?>
					<?=hidden_('txtjenis_layanan', '4')?>
					<?=hidden_('txtidt', $IDT)?>		
					<?=hidden_('txtkelas',$kelas)?>	
					<?=hidden_('txtida',$ida)?>	
		<div class="text-right pt-2 pb-2">
        <?php
        $button = btn_submit_small();
		if ($CREATED_BY!='') {
			if ($CREATED_BY==session()->get('idp')) {
			 echo $button;
			} else {
				echo '';
			}
		   } else {
			 echo $button;  
		   }	
        ?>
      </div>  
	  <table id="dtaform" class="table table-hover table-bordered" width="100%">
	
    <tr>
    <td width="10%">Tanggal </td>
    <td><?=text_datetime('txttgl_catatan', $TGL_INPUT,'20','required col-4','[yyyy-mm-dd hh:mm]')?></td>
    </tr>
    <tr>
    <td width="10%">Catatan / Notasi</td>
    <td>
	<?=textarea_('txtcatatan',$CATATAN_DPJP,'255','required','[Catatan DPJP]')?> 
	</td>
    
    </tr>
</table>              
<p><strong>Keterangan :</strong> Catatan / Notasi ini akan sekaligus memverifikasi CPPT yang ditulis pada tanggal <strong style="font-size:16px;"><span id="catatan_ket" class="text-red"><?=date('Y-m-d')?></span></strong></p>
        
				<div class="pt-2 pb-2">
        <?php
      
	  if ($CREATED_BY!='') {
		if ($CREATED_BY==session()->get('idp')) {
		 echo $button;
		} else {
			echo '';
		}
	   } else {
		 echo $button;  
	   }				
       
        ?>
      </div>  
            </form>
					</div>
			</div>
						</section>	
<?php endif; ?>
<!-- e: form notifikasi -->

<?php
$i =1;
$qt = $this->db->query("SELECT *
		  FROM t_cppt_ranap
		  WHERE IDXDAFTAR='".$idxdaftar."' and IDXPASIEN='".$idxpasien."' and STATUSID='1' order by CREATED_DATE DESC,ID DESC");
		  
if ($qt->getNumRows() > 0 ) {
?>
<div class="text-right"><a href="<?=base_url()?>cetak/print_form_cppt?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&print=ok" class="btn btn-sm btn-default" target="_blank"><i class="fa fa-print"></i> Print CPPT SOAP</a> </div><br>
 
 <form method="post" id="cekform" name="cekform" action="<?=base_url('farmasiklinis/verifikasi_cppt_cek')?>" >                     
 <?php 

 if (session()->get('idprofesi')==4) : ?>
    
 With Checked : 
<input type="submit" name="Verifikasi_Cek" value="Verifikasi" class="btn btn-sm btn-primary" id="btnbayar_all" 
           /> 
            
            <input type="submit" name="Batal_Cek" value="Batal Verifikasi" class="btn btn-sm btn-danger" id="btnbatal_all"/>
             <p>&nbsp;</p>
             
  <?php endif; ?> 						
<table id="data" class="table table-bordered table-hover table-responsive" cellspacing="0" width="100%">
<thead  valign="top">           
<tr class="bg-teal">
   <th width="10%">TANGGAL</th>
   <th width="5%">PROFESIONAL PEMBERI ASUHAN (PPA)</th>
	
   <th width="50%">HASIL ASESMEN PASIEN DAN PEMBERIAN PELAYANAN</th>
  
	<th width="15%">INSTRUKSI PPA
(TERMASUK PASCA BEDAH)
</th>
   
	<th width="20%">REVIEW DAN VERIFIKASI DPJP</th> 
	</tr>
</thead>

<tbody>
<?php foreach ($qt->getResultArray() as $rt) : ?>
<tr valign="top" class="<? if (trim($rt['CATATAN_DPJP_DATE'])!='') { echo 'warning'; }?>">

   
	<td><label class="checkbox-inline font-weight-normal"><input type="checkbox" id="check" value="<?=$rt['ID']?>" name="check[]" class="simple">
	<?php
	if (trim($rt['CATATAN_DPJP_DATE'])!='') {
	echo date('d-m-Y H:i:s',strtotime($rt['CREATED_DATE']));
	} else {
	 echo date('d-m-Y H:i:s',strtotime($rt['CREATED_DATE']));
	}
	?></label>
  
  <button type="button" class="btn btn-sm btn-default" name="btncopy" id="btncopy" data-sub="<?=strip_tags($rt['EVALUASI_S'])?>"  
  data-oby="<?=strip_tags($rt['EVALUASI_O'])?>" data-ase="<?=strip_tags($rt['EVALUASI_A'])?>" data-pla="<?=strip_tags($rt['EVALUASI_P'])?>"><i class="fa fa-copy" ></i> Salin Ke Form</button>

	<?php
	 if (session()->get('idp')==$rt['CREATED_BY'] && $rt['CATATAN_DPJP_ID']=='') :
	 ?>
	 <a href="<?=base_url('farmasiklinis/cppt?ida='.$ida.'&mod=edit_cppt&idt='.$rt['ID'].'')?>" title="Edit Data" class="btn btn-sm btn-info"><i class="fa fa-edit" ></i></a> 
	 <a href="#" title="Hapus Data" class="btn btn-sm btn-danger" id="hapus_data" kode="<?=$rt['ID']?>"><i class="fa fa-times" ></i></a> 
	 <?php endif; ?>
	</td>
   <td><?php echo $this->mapp->getprofesi($rt['PROFESI']);
    if (trim($rt['MOD_DATE'])!='') :
   echo '<br><em>( diedit tgl '.date('d-m-Y H:i:s',strtotime($rt['MOD_DATE'])).' )</em>'; 
   endif;
   ?>
	 </td>
   
   <td>
   
  <?php 
	if (trim($rt['CATATAN_DPJP'])!='') {
	   echo '<strong>CATATAN / NOTASI DPJP :</strong><br>'. $rt['CATATAN_DPJP'].' <br>';   
	   
	  echo  '<div class="text-right">	'.$this->simrs->dsp_ttd_small($rt['CATATAN_DPJP_ID']).' <br> '.$this->simrs->get_nama_karyawan($rt['CATATAN_DPJP_ID']).'
	  </div>';
	 if (session()->get('idp')==$rt['CATATAN_DPJP_ID']) :
	 ?>
	 <a href="<?=base_url('farmasiklinis/cppt?ida='.$ida.'&mod=edit_catatan&idt='.$rt['ID'].'')?>" title="Edit Data Catatan" class="btn btn-sm btn-info"><i class="fa fa-edit" ></i></a> 
	 <a href="#" title="Hapus Data Catatan" class="btn btn-sm btn-danger" id="hapus_data_catatan" kode="<?=$rt['ID']?>"><i class="fa fa-times" ></i></a> 
	 <? endif; 
	} else {
    if (trim($rt['PROFESI'])=='9') {
      echo '<strong>A :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_S']).'<br>'; 
      echo '<strong>D :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_O']).'<br>'; 
      echo '<strong>I :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_A']).'<br>'; 
      echo '<strong>ME :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_P']).'<br>'; 
      } else {
      echo '<strong>S :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_S']).'<br>'; 
      echo '<strong>O :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_O']).'<br>'; 
      echo '<strong>A :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_A']).'<br>'; 
      echo '<strong>P :</strong> '.str_replace(array('<p>','</p>'),array('','<br>'),$rt['EVALUASI_P']).'<br>'; 
     } 
   ?>
   <div class="text-right">	<?php echo $this->simrs->dsp_ttd_small($rt['CREATED_BY']).'<br>';
   echo $this->simrs->get_nama_karyawan($rt['CREATED_BY']);
	  ?></div>
	 <? } ?> 
   </td>
	
	<td>
	<? echo $rt['INSTRUKSI']; ?>
	</td>

	  <td>
	 <?php
	
	  if ($rt['VERIFIKASI']=='1') {
	  echo 'Telah dibaca dan diperiksa kebenarannya oleh <br>';
	  echo $this->simrs->dsp_ttd_small($rt['VERIFIKASI_ID']).'<br>';
	  echo '( '.$this->simrs->get_nama_karyawan($rt['VERIFIKASI_ID']).' ) <br>';
	  echo dateformatindo($rt['VERIFIKASI_DATE']); 
	  
	  } else { 
	  
	  echo 'Belum Diverifikasi'; 
	  
	  } 
	  
	  
	  ?>
	  </td>
	 
</tr>
<? $i++; endforeach; ?>
</tbody>

</table>
<?php if (session()->get('idprofesi')==4) : ?>
  <p>&nbsp;</p>

             With Checked : <input type="submit" name="Verifikasi_Cek" value="Verifikasi" class="btn btn-sm btn-primary" id="btnbayar_all" >
            <input type="submit" name="Batal_Cek" value="Batal Verifikasi" class="btn btn-sm btn-danger" id="btnbatal_all"/>
  <?php endif; ?>          
            </form>
<?php } ?>
						</section>	
        </div>
				</div>
      </section>

            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 

<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
   $.ajaxSetup({
  async: true,
	cache: true 
 });
	
  $('a.dropdown-toggle').each(function() {
    if (!$(this).siblings('.dropdown-menu').length) {
      $(this).removeClass('dropdown-toggle');
      $(this).removeAttr('data-toggle');
    }
  });

  $('#cekform').submit(function() {
        window.open('', 'formpopup', 'width=400,height=400,resizeable,scrollbars');
        this.target = 'formpopup';
    });

	var otable = $("#data").DataTable({
              dom: '<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>',
              "processing": true,
              "serverSide": false,
              "responsive": true,  
              "autoWidth": false,
              orderCellsTop: "true",
              fixedHeader: "true",
              
              buttons: [
              {
                  extend: 'collection',
                  text: 'Export',
                  className: 'btn-primary btn-xs',
                  buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
              },
              {
                extend: 'colvis',
                text : 'ColVis',
                className: 'btn btn-xs btn-primary'
              }
              ],
            
              "order": [[0, "desc"]],
              "lengthMenu": [[15, 30, 50, -1], [15, 30, 50, "All"]],
              "columnDefs": [
              {
                  "targets": [0],
                  "searchable": false,
                  "orderable": true,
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
	
$('#form_cppt').validate({
ignore: [],
rules: {
               "txtevaluasi_s": { 
                    required: function(){CKEDITOR.instances.txtevaluasi_s.updateElement();}
                },
				 "txtevaluasi_o": { 
                    required: function(){CKEDITOR.instances.txtevaluasi_o.updateElement();}
                },
				 "txtevaluasi_a": { 
                    required: function(){CKEDITOR.instances.txtevaluasi_a.updateElement();}
                },
				 "txtevaluasi_p": { 
                    required: function(){CKEDITOR.instances.txtevaluasi_p.updateElement();}
                }
				
},
messages : {

 "txtevaluasi_s": { required: "Harus Diisi"},
 "txtevaluasi_o": { required: "Harus Diisi"},		
  "txtevaluasi_a": { required: "Harus Diisi"},
  "txtevaluasi_p": { required: "Harus Diisi"}				
},
errorPlacement: function(error, element) 
                {
                   
					if (element.attr("name")==element) 
                   {
                     error.insertBefore(element);
				
                    } else {
                    error.insertAfter(element);
					
					}
				}
} )

$('#form_catatan_cppt').validate();

$( "#txttgl,#txttgl_catatan,#txttgl_operan" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-10:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});


 $("#checkAll").on('change',function () {
    $("input#check").prop('checked', $(this).prop("checked"));
});

$('#txttgl_catatan').on('change',function() {
	var tgl_catatan_1 = new Date($("#txttgl_catatan").datepicker("getDate")); 
	var tgl_catatan_2 = tgl_catatan_1.getFullYear() + '-' + ((tgl_catatan_1.getMonth()+1) < 10 ? '0' + (tgl_catatan_1.getMonth()+1) : (tgl_catatan_1.getMonth()+1)) + '-' +(tgl_catatan_1.getDate() < 10 ? '0' + tgl_catatan_1.getDate() : tgl_catatan_1.getDate());
	$('span#catatan_ket').text(tgl_catatan_2);
	
	
})

/* $('a#hapus_data').on('click',  function () {*/
	 $('#data tbody').on('click', 'a#hapus_data,a#hapus_data_catatan', function () {   
	 if(confirm('Apakah Mau Menghapus CPPT ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url()?>farmasiklinis/cppt_hapus',{kode:kode},function(data){
		window.location="<?=base_url()?>farmasiklinis/cppt?ida=<?=$ida?>";
		});
	 } 
	});
	
  /* $('a#hapus_data1').on('click',  function () {*/
	  $('#data tbody').on('click', 'a#hapus_data1', function () {  
	 if(confirm('Apakah Mau Menghapus Tindakan Keperawatan ini?')){
		var kode 	= $(this).attr('kode');
		$.post('<?=base_url()?>farmasiklinis/cppt_tindakan_hapus',{kode:kode},function(data){
		window.location="<?=base_url()?>farmasiklinis/cppt?ida=<?=$ida?>";
		});
	 } 
	});
	
	/*$('a#add_data').on('click', function(event){
     event.preventDefault();*/
	 $('#data tbody').on('click', '#add_data', function () {
	 var kode 	= $(this).attr('kode');
      open_modal('Input Tindakan Keperawatan','<?=base_url()?>browse/input_tindakan_keperawatan/'+kode,'Loading...">');
    })
       
	/* $('a#edit_data').on('click', function(event){
     event.preventDefault();*/
	  $('#data tbody').on('click', 'a#edit_data', function () {
	 var kode 	= $(this).attr('kode');
      open_modal('Edit Tindakan Keperawatan','<?=base_url()?>browse/edit_tindakan_keperawatan/'+kode,'Loading...');
    })  
	
	<?php if ($OPERAN=='Ya') { ?>
	$('#operan_ya').show();
	<?php } else { ?>
	$('#operan_ya').hide();
  $('#selshift').removeClass('required'); 
	$('#txttgl_operan').removeClass('required'); 
	$('#txttgl_operan').val('');
	<?php } ?>
	 $('input#seloperan').on('change', function(event){
     event.preventDefault();
     	var val_cek = $('input:radio[name=seloperan]:checked'); 
	  if(val_cek.val()=='Ya') { 
	  $('#operan_ya').show();
	   $('#selshift').addClass('required');
	   $('#txttgl_operan').val('<?=date('Y-m-d H:i:s')?>'); 
	  } else {
		 $('#operan_ya').hide(); 
		 $('#selshift').removeClass('required'); 
		  $('#txttgl_operan').removeClass('required'); 
		  $('#txttgl_operan').val(''); 
	  }
	});
	
  /*$('#data tbody #btncopy').on('click',function(){*/
$('#data tbody').on('click','button#btncopy',function(){
    $('.card #tuliscppt').removeClass('collapsed-card');
      var subyektif = $(this).attr('data-sub');
      var obyektif = $(this).attr('data-oby');
      var asesmen = $(this).attr('data-ase');
      var planning = $(this).attr('data-pla');
      /*console.log(subyektif);
      console.log(obyektif);
      console.log(planning);*/
    CKEDITOR.instances.txtevaluasi_s.editable().setHtml(subyektif);
    CKEDITOR.instances.txtevaluasi_o.editable().setHtml(obyektif);
    CKEDITOR.instances.txtevaluasi_a.editable().setHtml(asesmen);
    CKEDITOR.instances.txtevaluasi_p.editable().setHtml(planning);
  
  })

   <?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>