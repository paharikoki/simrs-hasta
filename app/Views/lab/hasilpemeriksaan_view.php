<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
use Dom\Text;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap= new Mranap();
$this->mpenunjang = new Mpenunjang();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php 

if ($this->request->getGet('s') && trim($this->request->getGet('s'))!='4') {
  include APPPATH.'Views/lab/inc.pasien_bar.php'; 
} else if ($this->request->getGet('s') && trim($this->request->getGet('s'))=='4') {
  include APPPATH.'Views/lab/inc.pasien_bar_ranap.php'; 
} else {
  return redirect()->to(base_url('laboratorium'));
  exit();
}

$qorder = $this->mpenunjang->pasien_pemeriksaan_lab($idx,$idp,$khash);
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title"><i class="fa fa-film"></i> List Order Laboratorium</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
      <?php
      	$qlink_modul = $this->mapp->qjenis_layanan($this->request->getGet('s'));
        if ($qlink_modul->getNumRows() > 0 ) {
          $rlink = $qlink_modul->getResultArray();	
          $link = $rlink[0]['LINK_MODUL']; 
        } else {
          $link ='rawatjalan';
        }  
        $url_print =base_url().$link.'/order_lab_print?idp='.$idp.'&idx='.$idx.'&khash='.$khash.'&print=ok';			
      ?>
      <p>&nbsp;  <a class="btn btn-default btn-sm" type="button" id="print_order" href="<?=$url_print?>" target="_blank" title="Print Order"> <i class="fa fa-print"> </i> Print Order </a></p>
    
          <table class="table table-bordered table-striped table-hover" id="" width="100%">                                    
            <thead>
              <tr class="bg-gradient-lightblue">
                  <th width="5%">Tanggal</th>
                  <th>Nama Tindakan</th>
                  <th width="10%">Tarif</th>
                  <th width="5%">Qty</th>
                  <th width="10%">Sub Total Tarif</th>
                  <th>Dokter</th>
                  <th>Catatan</th> 
              </tr>
              </thead>

              <tbody>
              <?php
              $total =$subtotal=0; $tarif =0;
              if ($qorder->getNumRows() > 0 ) {
                  foreach ($qorder->getResultArray() as $rorder) {
                    $tarif = $this->simrs->get_tarif_nominal($rorder['KODEJASA'],@$idkelompok_pasien);
                      ?>
                      <tr>
                          <td width="5%"><?=$rorder['TANGGAL_ORDER']?>

                          </td>
                          <td><?=$rorder['nama_tindakan']?>

                          </td>
                          <td width="10%"><?=numformat($tarif)?>

                          </td>
                          <td width="5%"><?=$rorder['QTY']?>

                          </td>
                          <td width="10%"><?
                              $subtotal = $tarif * $rorder['QTY'];
                              echo numformat($subtotal);
                              ?>

                          </td>
                          <td>
                            <?php 
                                  echo $this->simrs->get_nama_karyawan($rorder['KDDOKTER']);
                            ?>
                            </td>
                          <td width="10%"><?=$rorder['CATATAN_ADDORDER']?>

                          </td>

                      </tr>
                      <?
                      $total = $total + $subtotal;
                  } } else { return redirect()->to(base_url('laboratorium')); } ?>

              </thead>
              <tr>
                  <th width="5%"></th>
                  <th></th>
                  <th width="10%"></th>
                  <th width="5%">Total</th>
                  <th width="10%"><?=numformat($total)?></th>
                  <th></th>
                  <th></th>
              </tr>
              </tbody>
          </table>
          <table class="table table-bordered table-stripped table-hover" width="100%">
            <tr>
              <td width="15%">Tgl Periksa</td>
              <td width="35%"><?=@$rorder['TGL_MULAI']?>
                s/d
                <?=@$rorder['TGL_SELESAI']?></td>
              <td width="15%">No Periksa / No LAB</td>
              <td width="35%"><?=@$rorder['NOPERIKSA']?> / <?=@$rorder['NOLAB']?></td>
            </tr>
          </table>
          <table class="table table-bordered table-stripped table-hover" id="" width="100%">
            <tr>
              <td width="15%">Tanggal Order</td>
              <td  width="35%"><?=@$rorder['TANGGAL_ORDER']?></td>
              <td width="15%">Alasan Permintaan </td>
              <td width="35%"><?=@$rorder['KET']?> </td>
            </tr>
            <tr>
              <td>Diagnosis</td>  
              <td><?=$rorder['DIAGNOSA']?></td>
              <td>JENIS</td>
              <td><?php echo ($rorder['JENIS']=='c')?'Cito':'Elektif';?> </td>
            </tr>
            <tr>
              <td>Tgl Pengambilan Sampel</td>
              <td><?=date_empty_1970($rorder['TGLPENGAMBILAN'])?></td>
               <td></td>
              <td></td>
            </tr>
        
          </table>

      <br>
      <div class="row match-height">
        <div class="col-4">
          <div class="text-bold pb-2 text-md"> Set Selesai Pemeriksaan Lab</div>

          <form enctype="multipart/form-data" action="<?=base_url()?>laboratorium/do_upload" method="post" name="upload-form" id="upload-form">
            <div class="row">
              <div class="col-4">
                No Periksa 
                <?php
                echo text_('txtnoperiksa',$rorder['NOPERIKSA'],'20','required','[No Periksa]');
                ?>
                        
              </div>
              <div class="col-4">
              Tgl Selesai Periksa
              <?php
              $tgl_selesai = ($rorder['TGL_SELESAI']=='0000-00-00 00:00:00' || $rorder['TGL_SELESAI']=='')?datenow():$rorder['TGL_SELESAI'];
              echo text_datetime('txttgl_periksa',$tgl_selesai,'20','required col-10','[Tgl Periksa]');
              ?>
                    
              </div>
              <div class="col-4">
              Tgl Pengambilan Sampel 
              <?php
              $tgl_pengambilan = ($rorder['TGLPENGAMBILAN']=='0000-00-00 00:00:00' || $rorder['TGLPENGAMBILAN']=='')?datenow():$rorder['TGLPENGAMBILAN'];
              echo text_datetime('txttgl_pengambilan',$tgl_pengambilan,'20','required col-10','[Tgl Pengambilan Sample]');
              ?>
                </div>      
                </div> 
                <br>   
                <?=hidden_('txtidxdaftar',$this->request->getGet('idx'))?>
                <?=hidden_('txtidxpasien',$this->request->getGet('idp'))?>
                <?=hidden_('txtjenis_layanan',$this->request->getGet('s'))?>
                <?=hidden_('txtkhash',$this->request->getGet('khash'))?>
                <!--hidden field-->
                <input type="hidden" value="demo" name="<?php echo ini_get("session.upload_progress.name"); ?>"/>
                <!---->
                <a href="javascript:_add_more(0);" class="btn btn-sm btn-info"><i class="fa fa-plus">Add Files</i></a><br>
                <div id="file-container">  
                <div id="dvFile0"><input type="file" name="item_file[]"  accept="image/*,application/pdf" id="image_file">
                  <br><input type="text" name="txtcaption[]" class="form-control form-control-sm col-10" maxlength="200" placeholder="Keterangan File">
                </div>
                </div>
                <br>
                <input type="submit" value="Upload! & Selesai Periksa" class="btn btn-sm btn-primary">    
          </form>

          <!--Include the progress bar frame-->
          <iframe style="position: relative; top: 5px;" height="10px" id="progress-frame" name="progress-frame" border="0" src="" scrollbar="no" frameborder="0" scrolling="no"> </iframe>
          <!---->
          <?php
          $qfile = $this->mpenunjang->list_uploadlab($this->request->getGet('idp'),$this->request->getGet('idx'));
          if ($qfile->getNumRows() > 0):
          ?>
            <h4>File yang telah diupload (<?=$qfile->getNumRows()?>)</h4>
            <div class="row">
              <?php foreach ($qfile->getResultArray() as $rfile) { ?>
              <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                  <div class="thumbnail">
                  <a  href="<?=UPLOAD_URL?>files/lab/<?=$rfile['UPLOAD_PATH']?>/<?=$rfile['UPLOAD_FILE']?>" target="_blank">
                  <?php  
                  $file_ext = pathinfo($rfile['UPLOAD_FILE'], PATHINFO_EXTENSION);
                  //echo strtolower($file_ext);

                  if ($file_ext=='pdf') {
                  echo '<i class="fa fa-file-pdf fa-2x"> File PDF</i>';   
                  } else {
                  echo  '<img class="img-responsive" src="'.UPLOAD_URL.'files/lab/'.$rfile['UPLOAD_PATH'].'/thumb/t_'.$rfile['UPLOAD_FILE'].'" alt="">';

                  }
                  ?>
                      
                  </a>
                  <div class = "caption">
                      <?=$rfile['CAPTION']?>
                      <em>( <?=$rfile['CREATED_DATE']?> | by <?=$this->simrs->get_nama_karyawan($rfile['CREATED_BY'])?> ) </em>
                      <?php if($rfile['CREATED_BY']==session()->get('idp') OR session()->get('levelid')=='1') { ?>

                      <input type="button" name="btnbatal" id="btndel" value=" X " class="btn btn-danger btn-sm" kode="<?=$rfile['ID']?>" title="Hapus">
                      <? } ?>
                  </div>
                  </div>

              </div>

              <?php } ?>
            </div>
          <?php endif; ?>
        </div>
        <div class="col-8">
          <?php
          if ($this->request->getGet('mod')=='edit' && is_numeric($this->request->getGet('idt'))) {
            
            $idt = $this->request->getGet('idt');
            $qhasil = $this->mpenunjang->qhasil_lab($idt);
            foreach ($qhasil->getResultArray() as $rh);
            if  ($qhasil->getNumRows() > 0 ) {

            $text = 'Edit';
            $idexp = $rh['ID'];
            $idorder = $rh['IDORDER'];
            $nolab = $rh['NOHASIL'];
            $nott = $rh['NOTT'];
            $idruang = $rh['IDRUANG'];
            $jenis_layanan = $rh['JENIS_RAWAT'];
            $khash = $rh['KHASH'];
          
            $kesimpulan = $rh['KESIMPULAN'];
            $tgl_hasil = $rh['TGLHASIL'];
            $kddokter = $rh['KDDOKTER'];
            $kdanalis_lab = $rh['KDANALIS_LAB'];
            $tglhasil = $rh['TGLHASIL'];
            $tglambil = $rh['TGLDIAMBIL'];
            $spesimen = $rh['SPESIMEN'];
            $created_by_exp = $rh['CREATED_BY'];
            $created_date_exp = $rh['CREATED_DATE'];            
            } 
          } else {
            $text = 'Tulis';
            $idexp = '';  $idorder=''; $nolab = @$rorder['NOLAB']; $tglhasil = datenow(); $tglambil = datenow();
            $idruang = @$rorder['IDRUANG']; $nott = @$rorder['NOTT']; 
            $jenis_layanan = @$rorder['JENIS_LAYANAN']; 
            $khash = @$rorder['KHASH']; $kddokter = @$rorder['KDDOKTER']; 
            $created_by_exp =''; $created_date_exp =''; $mikro = ''; $kesimpulan = $makro = '';
          }
          ?>
           <div class="text-bold pb-2 text-md"> <?=$text?> Hasil Lab</div>
          <?php
          if($created_by_exp!='' && $created_date_exp!='') {
            echo '<div class="alert alert-info">Hasil Lab ini ditulis oleh <strong>'.$this->simrs->get_nama_karyawan($created_by_exp).'</strong> pada tanggal <strong>'.dateformatindo($created_date_exp).'</strong></div>';
             echo '<a target="_blank" class="btn btn default btn-xs" href="'.base_url().'prints/print_hasillab?idt='.$idexp.'&idp='.$idp.'&idx='.$idx.'&print=ok"><i class="fa fa-print"></i> Hasil Lab</a> <br>';

           
          }
          ?>
           <form method="post" name="form_hasil" id="form_hasil" action="<?=base_url()?>laboratorium/save_hasil_lab">
              <?=hidden_('txtidorder',@$rorder['IDXORDERLAB'])?>
              <?=hidden_('txtID',@$idexp)?>
              <?=hidden_('txtidxdaftar',@$idxdaftar)?>
              <?=hidden_('txtidxpasien',@$idxpasien)?>
              <?=hidden_('txtnolab',@$nolab)?>
              <?=hidden_('txtkhash',@$khash)?>
              <?=hidden_('txtjenis_layanan',@$jenis_layanan)?>
              <?=hidden_('txtidruang',@$idruang)?>
              <?=hidden_('txtnott',@$nott)?>
              
              <table class="table table-bordered table-stripped table-hover" width="100%">
                <tr>
                  <td width="20%"> Tanggal Hasil<br>
                   
                  <?php
                  echo text_datetime('txttgl_hasil',@$tglhasil,'20','required','[Tgl Hasil]');
                  ?>
                  </td>
                   <td width="20%"> Tanggal Diambil Pasien<br>
                  <?php
                  echo text_datetime('txttgl_diambil',@$tglambil,'20','required','[Tgl Diambil Pasien]');
                  ?>
                  </td>
                     </td>
                   <td width="20%"> Analis Lab<br>
                  
                  <?=$this->simrs->get_karyawan_group(@$kdanalis_lab, 1,4,'selperawat')?>
                 
                  </td>
                     </td>
                   <td width="20%"> Dokter Lab<br>
                 <?=$this->simrs->get_alldokter_spesifik(@$kddokter, 1, 'seldokter',' AND (GELAR_BELAKANG LIKE "%Sp.PA%" OR GELAR_BELAKANG LIKE "%Sp.PK%")')?>
                  </td>
                     </td>
                   <td width="20%"> Spesimen<br>
                  <?php
                  //echo text_('txtspesimen',@$spesimen,'200','required','[Spesimen]');
                 
                    if ($this->request->getGet('mod')=='edit') { 
                      echo  $this->simrs->getspesimen_edit(@$spesimen,'1','txtspesimen'); 
                    } else { 
                      echo $this->simrs->getspesimen(@$spesimen,'1','txtspesimen'); 
                    } 
                  ?>
                  
                  </td>
                  
                </tr>
               
              </table>
                <?php include APPPATH.'Views/lab/forms/inc.input_hasil_lab.php';?>
              <table class="table table-bordered table-stripped table-hover" width="100%">
                <tr>
                  <td>
                    Kesan / Kesimpulan : <br>
                    <?=textarea_('txtkesimpulan',@$kesimpulan,'1000','ckeditor required','[Kesimpulan]')?>
                   
                  </td>
                </tr>
            
                  <tr>
                  <td>
                    <?=btn_submit_small()?>
                    <?php
                     if ($this->request->getGet('mod')=='edit' && is_numeric($this->request->getGet('idt'))) {
                       echo ' <button id="save1" type="submit" class="btn btn-sm btn-primary" name="save1" value="save1"><i class="fa fa-save"></i> Simpan & Edit Lagi </button>';
                     }
                    ?>
                    <br><br>
                  </td>
                </tr>
              </table>     
            </form>
            <p class="text-bold text-md pt-2">List Hasil Lab <a class="btn btn-sm btn-info" href="<?=base_url()?>laboratorium/hasillab?s=<?=@$jenis_layanan?>&idp=<?=$idp?>&idx=<?=$idx?>&khash=<?=$khash?>"> <i class="fa fa-plus" ></i> Tulis Hasil</a></p>
            <?php 
            $qhasil = $this->mpenunjang->qhasil_lab_list($idp,$idx);
            $list_hasil = $qhasil->getResultArray();
            if ($qhasil->getNumRows() > 0) {
            ?>
            <table id="data" class="table table-bordered table-stripped table-hover" width="100%">
              <thead>
              <tr class="bg-gradient-lightblue">
                <td width="10%">No LAB</td> 
                <td width="15%">Tgl Hasil</td> 
                <td width="15%">Tgl Diambil</td> 
                <td width="15%">Analis</td> 
                <td width="15%">Dokter</td> 
                <td width="20%">Kesimpulan</td> 
                <td width="10%">Aksi</td> 
              </tr>
            </thead>
            <tbody>
              <?php
              $no=1;
              foreach($list_hasil as $row) {
              ?>
              <tr>
                <td><?=$row['NOHASIL']?></td>
                <td><?=dateformatindo($row['TGLHASIL'])?></td> 
                <td><?=dateformatindo($row['TGLDIAMBIL'])?></td> 
                <td><?=$this->simrs->get_nama_karyawan($row['KDANALIS_LAB'])?></td> 
                <td><?=$this->simrs->get_nama_karyawan($row['KDDOKTER'])?></td> 
                <td><?=$row['KESIMPULAN']?></td>              
                <td>
                <?php
                  if($row['CREATED_BY']==session()->get('idp') OR session()->get('levelid')=='1'):
                    echo '<a class="btn btn-xs btn-info" href="'.base_url().'laboratorium/hasillab?s='.$row['JENIS_RAWAT'].'&idx='.$row['IDXDAFTAR'].'&idp='.$row['IDXPASIEN'].'&khash='.$row['KHASH'].'&mod=edit&idt='.$row['ID'].'"><i class="fa fa-edit"></i></a> ';  
                    echo '<a class="btn btn-xs btn-danger" href="#" id="btndel_hasil" kode="'.$row['ID'].'"><i class="fa fa-times"></i></a> ';  
                   
                  endif;  
                   echo '<a target="_blank" class="btn btn default btn-xs" href="'.base_url().'prints/print_hasillab?idt='.$row['ID'].'&idp='.$row['IDXPASIEN'].'&idx='.$row['IDXDAFTAR'].'&print=ok"><i class="fa fa-print"></i> Hasil Lab</a> ';
                ?>

                </td>
              </tr>  

              <?php } ?> 
               </tbody>  
            </table>
            <?php } ?>           
        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
function check_ext(id_div) {
var id_div_new = $('input#image_file'+id_div);
id_div_new.on("change",function () {
        var fileExtension = ['jpeg', 'jpg', 'png', 'gif','bmp','pdf'];
        if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
            alert("Only formats are allowed : "+fileExtension.join(', '));
			id_div_new.val('');
        }
		
    });	
}

$(document).ready(function(){
    <?=$add_js?>
  $(function(){

    let $spesimen = $('select#txtspesimen').select2({
      theme: 'bootstrap4',
      placeholder: '[Pilih Spesimen]',
      delimiter: '#',
      width: '100%',
      tags: true,
      allowClear: true
    });

    $spesimen.on('select2:select', function(e){
        let id = e.params.data.id;
        let $option = $(this).find('option[value="'+id+'"]');
        $option.detach();        
        $(this).append($option); 
        $(this).trigger('change');
    });


	
});
    $('form#form_hasil').validate({
    
    errorPlacement: function(error, element) {
        if (element.attr("id") == "txtcheck") {
            error.insertBefore(element.closest("div")); // taruh pesan setelah checkbox terakhir
        } else {
            error.insertAfter(element);
        }
    }
});
    $('select').select2();

  $("input#image_file").on('change',function () {
    var fileExtension = ['jpeg', 'jpg', 'png', 'gif','bmp','pdf'];
    if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
        alert("Only formats are allowed : "+fileExtension.join(', '));
        $("input#image_file").val("");
    }
  });

    //show the progress bar only if a file field was clicked
  var show_bar = 0;
  $('input[type="file"]').click(function(){
      show_bar = 1;
  });

//show iframe on form submit
  $("#upload-form").submit(function(){

      if (show_bar== 1) {
          $('#progress-frame').show();
          function set () {
              $('#progress-frame').attr('src','<?=base_url()?>laboratorium/progress_upload?up_id=<?php echo uniqid(); ?>');
          }
          setTimeout(set);
      }
  });
//
 
    var atable = $('#data_add').DataTable( {
        paging:false,
        responsive: false,
        scrollY: '200px',
        scrollX: true,
        ScrollXInner: '100%',
        scrollCollapse: true,
        searching: true,
        autoWidth: false,
        fixedColumns: true
        
    } );


    $( "#txttgl_periksa,#txttgl_hasil,#txttgl_pengambilan,#txttgl_diambil" ).datetimepicker({
    changeMonth: true,
    changeYear: true,
    yearRange: "-10:+1",
    dateFormat: "yy-mm-dd",
    timeFormat: "HH:mm"
    }); 

<?php
if (@$rorder['STATUSID']==2) { ?>
$('#btnadd_order').remove(); 
<?php } 
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 

    });

  let next_id = 0;
  const max_number = 5;

    function _add_more() {
        if (next_id >= max_number) {
        alert("Maximal 6 FILE!");
        return;
      }

      next_id++;

      const container = document.getElementById("kelompok-container");
      const wrapper = document.createElement("div");
      wrapper.setAttribute("id", "dvtable" + next_id);

      wrapper.innerHTML = `
        <br>
        <input type="file" name="item_file[]" accept="image/*,application/pdf" id="image_file${next_id}" onchange="check_ext(${next_id})">
        <br>
        <div class="d-flex mb-2 gap-2">
        <input type="text" name="txtcaption[]" class="form-control form-control-sm col-10" maxlength="200" placeholder="Keterangan File">
        <button type="button" class="btn btn-sm btn-danger ml-2" onclick="_remove_more(${next_id})"><i class="fa fa-minus"></i></button>
        </div>
      `;

      container.appendChild(wrapper);
    }

    function _remove_more(id) {
      const elem = document.getElementById("dvFile" + id);
      if (elem) {
        elem.remove();
        next_id--; 
      }
    }

    function validate(f){
        var chkFlg = false;
        for(var i=0; i < f.length; i++) {
            if(f.elements[i].type=="file" && f.elements[i].value != "") {
                chkFlg = true;
            }
        }
        if(!chkFlg) {
            alert('Please browse/choose at least one file');
            return false;
        }
        f.pgaction.value='upload';
        return true;
    }

/* s: input hasil */
 function add_kelompoklab(max_item) {
      var div_target = $('#add_item_1');
      var jumlah = $('#jumlah_item_1');
      var x  = parseInt(jumlah.val())+1;
	  
	    if (x <= max_item) {
      var div_idnew = 'kelompoklabDiv';
      
    let inputHTML = `

      <table class="table table-bordered table-stripped table-hover" width="100%" id="${div_idnew}">
        <tr>
          <td width="3%">${x} </td>
          <td>
            <select name="seljenis_pemeriksaan_${x}" 
                    id="seljenis_pemeriksaan_${x}" 
                    class="select2 jenis_pemeriksaan required form-control form-control-sm col-8">
              <option value="">[Pilih]</option>
              <?php
                $qkel = $this->mapp->qkeltariflab(0);
                foreach ($qkel->getResultArray() as $rkel) {
                  echo '<option value="'.$rkel['ID'].'">'.$rkel['NAMA'].'</option>';
                }
              ?> 
            </select>
          </td>
        </tr>
      </table>
      <div class="hasil_nilairujukan_${x}"></div>
    </div>
  `;
     $('table#'+div_idnew+':last').focus();
      $(inputHTML).appendTo(div_target);
        $(jumlah).attr('value',x);
      
        }  else {
            
             alert('maksimal ' +max_item+ ' item');
            
      }
        $(`#seljenis_pemeriksaan_${x}`).select2();
     return false;
  }


function removeElement_new(dividnew,divjumlah,divtarget) {
  
	var divtarget = $('#'+divtarget);
	var jumlah = $('#'+divjumlah).val();
	var div_idnew = 'input'+(jumlah)+'Div';
	var olddiv = $('table#'+div_idnew);

	$('table#'+dividnew+':last').remove();

	/*divtarget.find(olddiv).remove();*/

	if (jumlah >  1){
	jumlah--;
  $("div[class^='hasil_nilairujukan_']").last().remove();
	$('#'+divjumlah).val(jumlah);

	}
	return false;
}	

$(document).on("change", "select.jenis_pemeriksaan", function(){
  let selectedVal = $(this).val();
  let idSelect = $(this).attr("id");           
  let nomer = idSelect.split("_").pop();         // ambil index
  let $targetDiv = $(".hasil_nilairujukan_" + nomer);

  if(selectedVal !== ""){
    $targetDiv.html("<em>Loading...</em>");
    let jenis = '<?=@$jenis_kelamin?>';
    let th = '<?=@$umur_tahun?>';
    let bln = '<?=@$umur_bulan?>';
    let hr = '<?=@$umur_hari?>';
    $.ajax({
      url: "<?=base_url()?>ajaxload/get_nilai_rujukan_lab",
      type: "POST",
      data: { no:nomer,idkelompok: selectedVal,jk: jenis,th: th,bln: bln,hr: hr },
      success: function(res){
        $targetDiv.html(res);
      },
      error: function(){
        $targetDiv.html("<span class='text-danger m-2'>Gagal ambil data</span>");
      }
    });
  } else {
    $targetDiv.empty();
  }
});

		var btable = $('#nilai_rujukan_lab').DataTable( {
		destroy: true, 
		paging:false,
		responsive: false,
		scrollX: false,
		searching: true,
    autoWidth: false,
    fixedColumns: true,
    ordering: false,
		fixedHeader: true
    
} );
//  $(document).on('click','table#nilai_rujukan_lab tbody #txtcheck',function() {
// 	  let isChecked = $(this).is(':checked');
// 		let row = $(this).closest('tr');
// 		if (isChecked) {
// 				row.find('input[type="text"]').prop('readonly', false);
// 				// row.find('input[id="txthasil_pemeriksaan"]').addClass('required');
			
// 		} else {
// 				row.find('input[type="text"]').prop('readonly', true);
// 				row.find('input[type="text"]').val('');
// 				row.find('input[type="checkbox"]').prop('checked', false);
// 			 		// row.find(\'input[id="txthasil_pemeriksaan"]\').removeClass(\'required\');
		
// 		}	
// 	 });
    
$(document).on('input', 'input[name^="txthasil_pemeriksaan_"]', function () {

    let $row = $(this).closest('tr');
    let $checkbox = $row.find('input[name^="txttampil_"]');

    if ($(this).val().trim() !== '') {
        $checkbox.prop('checked', true);
    } else {
        $checkbox.prop('checked', false);
    }

});

<?php echo $this->lapp->js_dt_batal(base_url('laboratorium/del_hasillab'),base_url('laboratorium/hasillab?s='.$this->request->getGet('s').'&idp='.$this->request->getGet('idp').'&idx='.$this->request->getGet('idx').'&khash='.$this->request->getGet('khash').''),'btndel_hasil'); ?>
	 

$(document).on('click', '#add_link', function(event) {
	var num = $(this).data('num');
	open_modal('Pilih Nilai Rujukan Lab','<?=base_url()?>browse/nilai_rujukan_lab/'+num,'loading..');	
});

$(document).on("click","table#nilai_rujukan_lab tbody button#btncari",function() {
        var id = $(this).data('idpemeriksaan');
       open_modal('Form Nilai Rujukan','<?=base_url()?>master/detail_nilairujukanlab_add/'+id+'?lab=1','<img src="<?=IMG_URL?>ajax-loader1.gif">');
    	});
/* e: input hasil */   
</script>

<?= $this->endSection() ?>