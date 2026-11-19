<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Models\Mpenunjang;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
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
<?php //include APPPATH.'Views/radiologi/inc.pasien_bar.php';  

if ($this->request->getGet('s') && trim($this->request->getGet('s'))=='3') {
  include APPPATH.'Views/radiologi/inc.pasien_bar.php'; 
} else if ($this->request->getGet('s') && trim($this->request->getGet('s'))=='4') {
  include APPPATH.'Views/radiologi/inc.pasien_bar_ranap.php'; 
} else {
  return redirect()->to(base_url('radiologi'));
  exit();
}

$qorder = $this->mpenunjang->pasien_pemeriksaan_rad($idx,$idp,$khash);
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title"><i class="fa fa-film"></i> List Order Radiologi</h3>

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
        $url_print =base_url().$link.'/orderrad_print?idp='.$idp.'&idx='.$idx.'&khash='.$khash.'&print=ok';			
      ?>
      <p>&nbsp;  <a class="btn btn-default btn-sm" type="button" id="print_order" href="<?=$url_print?>" target="_blank" title="Print Order"> <i class="fa fa-print"> </i> Print Order </a></p>
      <!-- <form name="myform" id="myform" action="<?=base_url()?>radiologi/save_periksarad" method="post"> -->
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
                    $tarif = $this->simrs->get_tarif_nominal($rorder['KODEJASA'],$idkelompok_pasien);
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
                          <td width="10%"><?php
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
                        <?php
                      $total = $total + $subtotal;
                  } } ?>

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
              <td width="35%"><?=$rorder['TGL_MULAI']?>
                s/d
                <?=$rorder['TGL_SELESAI']?></td>
              <td width="15%">No Periksa / No Rad</td>
              <td width="35%"><?=$rorder['NOPERIKSA']?> / <?=$rorder['NORAD']?></td>
            </tr>
          </table>
          <table class="table table-bordered table-stripped table-hover" id="" width="100%">
            <tr>
              <td width="15%">Tanggal Order</td>
              <td  width="35%"><?=$rorder['TANGGAL_ORDER']?></td>
              <td width="15%">Alasan Permintaan </td>
              <td width="35%"><?=$rorder['KET']?> </td>
            </tr>
            <tr>
              <td>Diagnosis</td>  
              <td><?=$rorder['DIAGNOSA']?></td>
              <td>Pemeriksaan Radiologi Sebelumnya</td>
              <td><?=$rorder['PEMERIKSAAN_SEBELUMNYA']?></td>
            </tr>
            <tr>
              <td>Dokter Pembaca</td>
              <td><?=$this->simrs->get_nama_karyawan($rorder['KDDOKTER_PEMBACA'])?></td>
               <td>Tgl Pengambilan Hasil</td>
              <td><?=date_empty_1970($rorder['TGLPENGAMBILAN'])?></td>
            </tr>
            <tr>
              <td>Ukuran Film</td>
              <td><?=@$rorder['UKURAN_FILM']?></td>
           
            </tr>
        
          </table>
      <!-- </form> -->
      <br>
      <div class="row match-height">
        <div class="col-6">
          <div class="text-bold pb-2 text-md"> File Hasil Radiologi</div>

          <form enctype="multipart/form-data" action="<?=base_url()?>radiologi/do_upload" method="post" name="upload-form" id="upload-form">
            <div class="row">
              <div class="col-6">
              Tgl Selesai Periksa
              <?php
              $tgl_selesai = ($rorder['TGL_SELESAI']=='0000-00-00 00:00:00' || $rorder['TGL_SELESAI']=='')?datenow():$rorder['TGL_SELESAI'];
              echo text_datetime('txttgl_periksa',$tgl_selesai,'20','required col-10','[Tgl Periksa]');
              ?>
                    
              </div>
              <div class="col-6">
              Tgl Pengambilan Hasil
              <?php
              $tgl_pengambilan = ($rorder['TGLPENGAMBILAN']=='0000-00-00 00:00:00' || $rorder['TGLPENGAMBILAN']=='')?datenow():$rorder['TGLPENGAMBILAN'];
              echo text_datetime('txttgl_pengambilan',$tgl_pengambilan,'20','required col-10','[Tgl Pengambilan Hasil]');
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
          $qfile = $this->mpenunjang->list_uploadrad($this->request->getGet('idp'),$this->request->getGet('idx'));
          if ($qfile->getNumRows() > 0):
          ?>
            <h4>File yang telah diupload (<?=$qfile->getNumRows()?>)</h4>
            <div class="row">
              <?php foreach ($qfile->getResultArray() as $rfile) { ?>
              <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                  <div class="thumbnail">
                  <a  href="<?=UPLOAD_URL?>files/rad/<?=$rfile['UPLOAD_PATH']?>/<?=$rfile['UPLOAD_FILE']?>" target="_blank">
                  <?php  
                  $file_ext = pathinfo($rfile['UPLOAD_FILE'], PATHINFO_EXTENSION);
                  //echo strtolower($file_ext);

                  if ($file_ext=='pdf') {
                  echo '<i class="fa fa-file-pdf fa-2x"> File PDF</i>';   
                  } else {
                  echo  '<img class="img-responsive" src="'.UPLOAD_URL.'files/rad/'.$rfile['UPLOAD_PATH'].'/thumb/t_'.$rfile['UPLOAD_FILE'].'" alt="">';

                  }
                  ?>
                      
                  </a>
                  <div class = "caption">
                      <?=$rfile['CAPTION']?>
                      <em>( <?=$rfile['CREATED_DATE']?> | by <?=$this->simrs->get_nama_karyawan($rfile['CREATED_BY'])?> ) </em>
                      <?php if($rfile['CREATED_BY']==session()->get('idp') OR session()->get('levelid')=='1') { ?>

                      <input type="button" name="btnbatal" id="btndel" value=" X " class="btn btn-danger btn-sm" kode="<?=$rfile['ID']?>" title="Hapus">
                      <?php } ?>
                  </div>
                  </div>

              </div>

              <?php } ?>
            </div>
          <?php endif; ?>
        </div>
        <div class="col-6">
          <?php
          if ($this->request->getGet('mod')=='edit_exp' && is_numeric($this->request->getGet('idt'))) {
            
            $idt = $this->request->getGet('idt');
            $qhasil = $this->mpenunjang->qhasil_expertise($idt);
            foreach ($qhasil->getResultArray() as $rh);
            if  ($qhasil->getNumRows() > 0 ) {

            $text = 'Edit';
            $idexp = $rh['ID'];
            $norad = $rh['NORAD'];
            $nott = $rh['NOTT'];
            $idruang = $rh['IDRUANG'];
            $jenis_layanan = $rh['JENIS_RAWAT'];
            $khash = $rh['KHASH'];
            $nama_pemeriksaan = $rh['NAMA_PEMERIKSAAN'];
            $hasil = $rh['HASIL'];
            $kesimpulan = $rh['KESIMPULAN'];
            $tgl_hasil = $rh['TGL_HASIL'];
            $kddokter_pembaca_exp = $rh['KDDOKTER'];
            $created_by_exp = $rh['CREATED_BY'];
            $created_date_exp = $rh['CREATED_DATE'];            
            } 
          } else {
               $text = 'Tulis';
               $idexp = '';   $norad = @$rorder['NORAD']; $tgl_hasil = datenow();
               $idruang = @$rorder['IDRUANG']; $nott = @$rorder['NOTT']; 
               $jenis_layanan = @$rorder['JENIS_LAYANAN']; 
               $khash = @$rorder['KHASH']; $kddokter_pembaca_exp = @$rorder['KDDOKTER_PEMBACA']; 
               $created_by_exp =''; $created_date_exp =''; $hasil = ''; $kesimpulan = $nama_pemeriksaan = '';
            }
          ?>
            <div class="text-bold text-md pb-2"><?=$text?> Hasil Expertise Radiologi &nbsp; 
           
            <a href="#" class="btn btn-sm btn-info" title="Add Template Hasil Expertise" id="add_tpl_exp" onclick="popUp('<?=base_url()?>radiologi/browse_tpl_expertise');"><i class="fa fa-plus"> Add Template</i></a>
            </div>
            <form method="post" name="form_hasil" id="form_hasil" action="<?=base_url()?>radiologi/save_hasil_expertise">
              <?=hidden_('txtID',@$idexp)?>
              <?=hidden_('txtidxdaftar',@$idxdaftar)?>
              <?=hidden_('txtidxpasien',@$idxpasien)?>
              <?=hidden_('txtnorad',@$norad)?>
              <?=hidden_('txtkhash',@$khash)?>
              <?=hidden_('txtjenis_layanan',@$jenis_layanan)?>
              <?=hidden_('txtidruang',@$idruang)?>
              <?=hidden_('txtnott',@$nott)?>
              
              <table class="table table-bordered table-stripped table-hover" width="100%">
                <tr>
                  <td> Tanggal Hasil<br>
                  <?php
                  echo text_datetime('txttgl_hasil',$tgl_hasil,'20','required','[Tgl Hasil]');
                  ?>
                  </td>
                   <td> Dokter<br>
                    <?=$this->simrs->get_alldokter_spesifik(@$kddokter_pembaca_exp, 1, 'seldokter_pembaca',' AND GELAR_BELAKANG LIKE "%Rad%"')?>
               
                  </td>
                </tr>
              </table>
              <table class="table table-bordered table-stripped table-hover" width="100%">  
                <tr>
                  <td>Nama Pemeriksaan  <br>
                 
                    <select nama="txtnama_pemeriksaan" id="txtnama_pemeriksaan"
        class="form-control form-control-sm required"
        style="width:100%">
  <?php foreach ($qorder->getResultArray() as $ro): 
    $sel = ($ro['nama_tindakan']==$nama_pemeriksaan)?'selected':'';
    ?>
    <option value="<?= $ro['nama_tindakan'] ?>" <?= $sel ?>>
      <?= $ro['nama_tindakan'] ?>
    </option>
  <?php endforeach ?>
</select>
                  </td>
                </tr>
                <tr>
                  <td>Hasil <br>
                  <?=textarea_('txthasil',@$hasil,'5000','ckeditor required','[Hasil]')?></td>
                </tr>
                <tr>
                  <td>Kesimpulan<br>
                  <?=textarea_('txtkesimpulan',@$kesimpulan,'1000','ckeditor required','[Kesimpulan]')?></td>
                </tr>
                <tr>
                  <td>
                    <?=btn_submit_small()?>

                    <br><br>
                   
                  </td>
                </tr>
              </table>
            </form>
            <p class="text-bold text-md pt-2">List Hasil Expertise Radiologi <a class="btn btn-sm btn-info" href="<?=base_url()?>radiologi/hasilrad?s=<?=$jenis_layanan?>&idp=<?=$idxpasien?>&idx=<?=$idxdaftar?>&khash=<?=$khash?>"> <i class="fa fa-plus" ></i> Tulis Expertise</a></p>
            <?php 
            $qexp = $this->mpenunjang->qhasil_expertise_1($idxdaftar,$khash); 
            
            ?>
            <table width="100%" class="table table-bordered table-hover" id="data">
              <thead>
                <tr class="bg-gradient-lightblue">
                  <th width="15%">Tanggal</th>
                  <th width="15%">Dokter</th>
                  <th width="30%">Nama Pemeriksaan</th>
                  <th width="40%">Kesimpulan</th>
                </tr>
              </thead>
              <tbody>
              <?php foreach ($qexp->getResultArray() as $rexp) : 
                 $btn = '<a href="'.base_url().'radiologi/hasilrad?s='.$rexp['JENIS_RAWAT'].'&idp='.$idxpasien.'&idx='.$idxdaftar.'&khash='.$rexp['KHASH'].'&mod=edit_exp&idt='.$rexp['ID'].'" title="Edit Data" class="btn btn-sm btn-info"><i class="fa fa-edit" ></i></a> 
                 <a href="#" title="Hapus Data" class="btn btn-sm btn-danger" id="hapus_data" kode="'.$rexp['ID'].'"><i class="fa fa-times" ></i></a> '; 
                 $btn .= '<a href="'.base_url().'prints/print_hasil_expertise?idt='.$rexp['ID'].'&print=ok" target="_blank" class="btn btn-sm btn-default"><i class="fa fa-print"></i></a>';
                ?>  
                <tr>
                  <td><?=$rexp['TGL_HASIL']?> <?=$btn?></td>
                  <td><?=$this->simrs->get_nama_karyawan($rexp['KDDOKTER'])?></td>  
                  <td><?=$rexp['NAMA_PEMERIKSAAN']?></td>
                  <td><?=$rexp['KESIMPULAN']?></td> 
                </tr>
              <?php endforeach; ?>  
              </tbody>
            </table>      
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

        $('#txtnama_pemeriksaan').select2({
  tags: true,                // ✅ boleh input text bebas
  placeholder: '[Nama Pemeriksaan]',
  allowClear: true,
  width: '80%'
});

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
                  $('#progress-frame').attr('src','<?=base_url()?>radiologi/progress_upload?up_id=<?php echo uniqid(); ?>');
              }
              setTimeout(set);
          }
      });
//
 $("#form_hasil").validate( {
ignore: [],
rules: {

	"txthasil": {
		required: function(){CKEDITOR.instances.txthasil.updateElement();}
	},
	"txtkesimpulan": {
		required: function(){CKEDITOR.instances.txtkesimpulan.updateElement();}
	}
	
},
messages : {

"txthasil": { required: "Harus Diisi"},
"txtkesimpulan": { required: "Harus Diisi"}
},
errorPlacement: function(error, element) {

					if (element.attr("name")=="txthasil" && element.attr("name")=="txtkesimpulan")
					{
										
							error.insertBefore("textarea.ckeditor");
					}

					else {
							error.insertAfter(element);
					}
				}
} );	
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
<?php echo $this->lapp->js_dt_batal(base_url('radiologi/hapus_expertise'),base_url('radiologi/hasilrad?s='.$this->request->getGet('s').'&idp='.$this->request->getGet('idp').'&idx='.$this->request->getGet('idx').'&khash='.$this->request->getGet('khash').''),'hapus_data'); ?>
	 

      $( "#txttgl_periksa,#txttgl_hasil,#txttgl_pengambilan" ).datetimepicker({
      changeMonth: true,
      changeYear: true,
      yearRange: "-10:+1",
      dateFormat: "yy-mm-dd",
      timeFormat: "HH:mm"
      }); 

    // $( "a#add_tpl_exp" ).on( "click", function() {
    //   open_modal('Template Expertise Radiologi ','<?=base_url()?>radiologi/template_expertise','Loading..');
    // })
      
      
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
        alert("Maximal 6 File!");
        return;
      }

      next_id++;

      const container = document.getElementById("file-container");
      const wrapper = document.createElement("div");
      wrapper.setAttribute("id", "dvFile" + next_id);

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
        next_id--; // penting agar bisa tambah lagi setelah menghapus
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

 
</script>

<?= $this->endSection() ?>