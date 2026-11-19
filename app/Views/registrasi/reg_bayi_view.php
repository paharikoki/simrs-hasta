<?php
$array_items = array('register_nomr' => '', 'register_norawat' => '', 'register_nama' => '','PENJAMIN'=>'');
session()->set($array_items);
//session()->get($array_items);
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
use App\Helpers\BpjsHelper;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->bpjshelper = new BpjsHelper();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<style type="text/css">
      .loader{background:url(<?=IMG_URL?>loading.gif) no-repeat; width:20px; height:20px; float:right; margin-right:30px;}
      #myModal .modal-dialog { width:90%; }
      .margin-bottom {margin-bottom:5px;}
      .margin-right {margin-right:5px;}
      .input-sm { font-size: 14px; }
      .row { margin-bottom: 1px;}
    </style>

<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title"><i class="fa fa-book-medical"></i> Pendaftaran Bayi Lahir</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
      <div class="row pb-4"> 
        <div class="col text-center">
        <button type="button" class="mulai btn btn-info btn-md">MULAI DAFTAR</button> &nbsp; 
        <button type="button" class="batal btn btn-warning btn-md">BATAL DAFTAR</button>
        <a href="#" id="lihat_pasienrajal"><button type="button" class="btn btn-primary btn-md">LIHAT PASIEN RAJAL HARI INI</button></a>
        </div> 
      </div>
          
        <form role="form" class="form-horizontal" name="myform" id="myform" action="<?=base_url('registrasi/pendaftaran_bayi_save')?>" method="post">
          <div class="row">
            <div class="col-md-6">
              <div class="card card-outline card-secondary">
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Tgl Masuk RS</label>
                    <div class="col-sm-6">
                    <?php echo text_date('txttgl_kunjungan',''.date('d-m-Y').'','10','required','[dd-mm-yyyy]'); ?>
                    </div>
                    <div class="col-sm-3">
                    <?php echo text_('start_daftar','','20','required','[HH:mm:ss]'); ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No MR</label>
                    <div class="col-sm-3">
                        <?php echo text_('txtnomr','','20','required','[No MR]'); 
                        echo hidden_('txtID','');
                        echo hidden_('selstatus_pasien',1);
                        echo hidden_('PASIENBARU','1');
                        ?>
                    </div>
                  
                    
                  </div>
									
                
                  <div class="form-group row">
                      <label class="col-sm-3 col-form-label font-weight-normal">No MR Ibu</label>
                      <div class="col-sm-4">
                            <input class="form-control form-control-sm" type="text" name="txtnomr_ibu" id="txtnomr_ibu" value="" style="text-transform:uppercase; font-weight:bold;">
                      </div>
                      <div class="col-sm-3">
                        <?php
                          echo   btn_custom_small('btnlookup','Cari','btn-info','<i class="fa fa-search"></i>');
                        ?> 
                        <div class="loader"></div>
                      </div>
                  </div>
              
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Anak dari Ibu</label>
                    <div class="col-sm-9">
                      <input type="txtnama1" class="form-control form-control-sm" id="txtnama1" placeholder="" disabled>
                      <?php echo hidden_('txtidpasien_ibu',''); ?>
                    </div>

                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Foto Ibu</label>
                    <div class="col-sm-4">
                      <div id="photopasien"></div>

                    </div>
                    <div class="col-sm-4">
                        <div id="hutangpasien"></div>

                    </div>
                    

                  </div> 
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card card-widget card-outline card-secondary">
                <div class="card-body">
                  <div class="form-group row pb-2">
                    <label class="col-sm-3 col-form-label font-weight-normal">Pilih Kamar</label>
                    <div class="col-sm-8">
                    <input type="button" id="pilihkamar" class="btn btn-info btn-sm" value="Pilih Kamar"/><br>
                    <?=text_simple_size_readonly('txtnama_kamar','','100','required','30','[Nama Kamar]')?>
                    <?=text_simple_size_readonly('txtnott','','100','required col-4','10','[No TT]')?>
                    <?=hidden_('txtidkamar','')?>
                    <?=hidden_('txtkodetarif','')?>
                    <?php
                    echo hidden_('selkasus_polisi',0);
                    echo hidden_('selkll',0);
                    ?>
                    </div>
                  </div>
                  <div class="form-group row pb-2">
                  <label class="col-sm-3 col-form-label font-weight-normal">Kelas Rawat</label>
                    <div class="col-sm-8">
                      <?php
                      $qkelas = $this->mapp->qkelas(0);
                      echo '<select name="selkelas_rawat" id="selkelas_rawat" class="form-control form-control-sm required" style="width: 100%;">';
                      echo '<option value="">[Pilih Kelas]</option>';
                      foreach ($qkelas->getResultArray() as $rkelas) {
                      $sel = '';
                      echo '<option value="' . $rkelas['ID'] . '" ' . $sel . '>' . $rkelas['KELAS'] . '</option>';
                      }
                      echo '</select>';

                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">DPJP <?php echo btn_custom_small('btn_alldokter','Semua Dokter','btn btn-xs btn-info',''); ?></label>
                    <div class="col-sm-8">
                       <?php  echo $this->simrs->get_alldokter('', 1); ?>
                    
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Transportasi</label>
                    <div class="col-sm-8">
                    <?php
                        $array_item = jenis_transportasi();
                        echo  radio_with_text('transportasi','1',$array_item,'');
                      ?>
                    </div>
                  </div>
                
                
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Catatan</label>
                    <div class="col-sm-8">
                      <?php
                        echo text_('txtcatatan','','100','','[Catatan Tentang Pasien]'); 
                      ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
         <?php
            include APPPATH.'Views/registrasi/forms/inc.cara_bayar.php';
            include APPPATH.'Views/registrasi/forms/inc.data_diri.php';
          ?>
          
            <div class="text-left p-2 sticky-save-button">
              <input type="hidden" name="stop_daftar" id="stop_daftar">
                <?php
                echo btn_submit();
                ?>
            </div>
  
        
        </form>

    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
  function toTimeZone(time, zone) {
      var format = 'HH:mm:ss';
      return moment(time, format).tz(zone).format(format);
  }
  $(document).ready(function(){
    <?=$add_js?>
  $('form#myform').validate({  
   
  errorPlacement: function(error, element) {
    if (element.attr('name') == 'txttgl_lahir' || element.attr('name') == 'txtno_peserta' || element.attr('name') == 'selgender') {
      error.appendTo(element.parent().next('.invalid-feedback'));
      element.parent().next('.invalid-feedback').show();
      error.appendTo(element.closest('.form-group').find('.invalid-feedback'));
      element.closest('.form-group').find('.invalid-feedback').show();
    } else {
      error.insertAfter(element);
    }
  }
  });


    $('form#myform').hide();
    $('button.mulai').on('click', function(event){
      event.preventDefault();
      $('form#myform').show().slideDown('fast');
      var d = new Date();
      
      var curr_hour = d.getHours();
      var curr_min = d.getMinutes();
      var curr_sec = d.getSeconds();
      var time = curr_hour + ":" + curr_min+ ":" + curr_sec;
      var cur_time = toTimeZone(time,'Asia/Jakarta');
      $('button.mulai').hide();
      $("#start_daftar").val(cur_time);

    })
    
    $('button.batal,input[name=resetfrm]').on('click', function(event){
      event.preventDefault();
      window.location = window.location.pathname;
    })

		$('#btnlookup').on('click', function(event){
      event.preventDefault();
      open_modal('Cari Data Pasien','<?=base_url()?>browse/all_pasien_perempuan','<img src="<?=IMG_URL?>loading_1.gif">');
    })
		$( "#txttgl_kunjungan,#txttgl_lahir,#txttgl_rujukan,#txttgl_daftar,#txttgl_lahir_pj,#txttgl_kontrol" ).datepicker({
      changeMonth: true,
      changeYear: true,
      yearRange: "-100:+1",
      dateFormat: "dd-mm-yy"
		});

    $("#txtjam_lahir").timepicker({
    timeFormat: 'HH:mm',
    hourGrid: 4,
    minuteGrid: 10
    });

    $("#start_daftar").timepicker({
    timeFormat: 'HH:mm:ss'
    });

    $('.loader').hide();
    // $('#caridata').hide();	
		
    <?php 
    $q = $this->mreg->pasien_max_nomr();
    $row = $q->getResultArray();
    $maxid = $row[0]['maxid']+1;
    ?> 
    $('#txtnomr').attr('disabled','disabled').val('<?=digitnorm($maxid)?>');
    
    $('#txtnomr_ibu').on('blur change',function(){
      var nomr  = $(this).val();
      if(nomr != ''){
        $('.loader').show();
        $.get('<?=base_url()?>ajaxload/pasien_perempuan?psn='+nomr,function(data){
          newdata = data.split("|");
          if(newdata[0] == 0){
            $('.loader').hide();
          }
          //$('#txtnomr').trigger('blur');
          $('#txtidpasien_ibu').val(newdata[2]);
          $('#txtnomr_ibu').val(newdata[3]);
          $('#txtnama1').val(newdata[4]);
          $('#txtnama').val('Bayi Ny. '+newdata[4]);
          $('select#seltitle').val('An.').trigger('change');
          $('select#selpenjamin').val('1').trigger('change');
          $('#txttempat_lahir').val('Malang');
          $('#txttgl_lahir').val('');
          $('#txtumur').val('');
          $('#selwn').val(newdata[11]).prop('checked',true);
          $('#txtnegara').val(newdata[12]);
          $('#selstatus_kawin').val('1').trigger('change');
          $('#txtnama_pasangan').val('');
          $('#selpendidikan').val('1').trigger('change');
          $('select#selsuku').val(newdata[16]).trigger('change');
          $('select#selbahasa').val('-').trigger('change');
          $('#selagama').val(newdata[18]).trigger('change');
          $('#selcacat').val(newdata[19]).trigger('change');
          $('#selpekerjaan').val('25').trigger('change');
          $('#txtnik').val('-');
          $('#txtalamat').val(newdata[22]);
          $('#txtalamat_ktp').val(newdata[23]);
          $('#KOTAHIDDEN').val(newdata[25]);
          $('#KECAMATANHIDDEN').val(newdata[26]);
          $('#KELURAHANHIDDEN').val(newdata[27]);
          $('select#selprovinsi').val(newdata[24]).trigger('change');
          $('select#selkota').val(newdata[25]).trigger('change');
		      $('select#selkecamatan').val(newdata[26]).trigger('change');
          $('select#selkelurahan').val(newdata[27]).trigger('change');
          $('#txtno_hp').val(newdata[28]);
          $('#txtno_telp').val(newdata[29]);
          $('#txtayah').val('');
          $('#txtibu').val(newdata[4]);
          $('#selpekerjaan_ortu').val(newdata[32]).trigger('change');
          $('#txtnama_pj').val(newdata[4]);
          $('#selhubungan_pj').val('2').trigger('change');
          $('#txtalamat_pj').val(newdata[37]);
          $('#txthp_pj').val(newdata[38]);
          $('#txtno_peserta').val(newdata[41]);
          $('#photopasien').html(newdata[42]);
    
        });
      }
    });

  
    $('#txtnegara').hide();
    $('input:radio[name=selwn]').on('change', function (e) {
      e.preventDefault();
      let val = $('input:radio[name=selwn]:checked').val();
    //alert(val);
      if(val == 'WNA'){
        $('#txtnegara').show().addClass('required');
      }else{
      $('#txtnegara').hide().removeClass('required');
      }
    });
  
    $('#cob').hide();
    $('input:radio[name=selcob]').on('change', function () {
      const val = $(this).val();
      $('#cob').toggle(val === '1');
      $('#selcob_penjamin_1,#txtcob_no_peserta_1').toggleClass('required', val === '1');
    });

  //s: rujukan 
    var tmp_rujukan = '';
    var tmp_kode_ppk = '';
    var tmp_norujukan = '';
    $('#detail_rujukan').hide();
    $('input:radio[name=selrujukan]').on('change', function (e) {
      e.preventDefault();
      $("#txt_nokontrol").removeClass("required");
      if (tmp_rujukan != '') {
          $("#txtnama_ppk_perujuk").val(tmp_rujukan);
      }
      if (tmp_kode_ppk != '') {
          $("#txtkode_ppk").val(tmp_kode_ppk);
      }
      if (tmp_norujukan != '') {
          $("#txtno_rujukan").val(tmp_norujukan);
      }
      var val_rujukan = $(this).val();
      if (val_rujukan != 99) {
          $("#detail_rujukan").show();
          $("#txtnama_ppk_perujuk").show().addClass("required");
          $("#no_kontrol").hide();
          $("#label_rujukan").text("Rujukan dari");
          if (val_rujukan == 1) {
              $("#label_rujukan").text("FKTP");
              $("#txtnama_ppk_perujuk").val('<?=METATITLE?>');
              $("#txtkode_ppk").val('<?=KODE_BPJS?>');
          } else if (val_rujukan == 2) {
              $("#label_rujukan").text("Rumah Sakit");
              $("#txtnama_ppk_perujuk").val('');
              $("#txtkode_ppk").val('');
          } else if (val_rujukan == 3) {
              $("#no_kontrol").show();
              $("#txtno_kontrol").addClass("required");
              $("#txtnama_ppk_perujuk").val('<?=METATITLE?>');
              $("#txtkode_ppk").val('<?=KODE_BPJS?>');
          } else if (val_rujukan == 4) { 
              tmp_rujukan = $("#txtnama_ppk_perujuk").val();
              tmp_kode_ppk = $("#txtkode_ppk").val();
              tmp_norujukan = $("#txtno_rujukan").val();

              $("#txtnama_ppk_perujuk").val('<?=METATITLE?>');
              $("#txtkode_ppk").val('<?=KODE_BPJS?>');
              $.get('<?=base_url()?>' + 'registrasi/getno_rujukaninternal').done(function(data) {
                  //console.log(data);
                  $("#txtno_rujukan").val('');
              });
          }
      } else {
        $("#detail_rujukan").hide();
        $("#txtnama_ppk_perujuk").hide().removeClass("required");
      }          
    });  
    //e: rujukan

    //s: penjamin
    $('#non_umum').hide(); $('#cari_no_asuransi').hide();
    $('select#selpenjamin').on('blur change',function() {
      const val_penjamin = $(this).val();
      if (val_penjamin!=1 && val_penjamin!=3) {
        $('#non_umum').show();
        $('#cari_no_asuransi').hide();
        $('#txtno_peserta').removeClass('required');
        if (val_penjamin==2 || val_penjamin==20) {
          $('#txtno_peserta').addClass('required');
          $('#cari_no_asuransi').show();
        }
      } else {
        $('#non_umum').hide();
        $('#txtno_peserta').removeClass('required');
        $('#cari_no_asuransi').hide();
      }
    });  
    //e:penjamin

    $('input#pasien_is_pj').on('change',function() {
      let val1 = $('input#pasien_is_pj:checked');
      // let jk = $('input:radio[name=selgender]:checked').val();
    
      if (val1.val()=='1') {
        
        $('#txtnama_pj').val($('#txtnama').val());
        // $('input:radio[name=selgender_pj][value='+jk+']').prop('checked',true);
        // $('#txttgl_lahir_pj').val($('#txttgl_lahir').val());
        $('#selhubungan_pj').val('37').trigger('change');
        $('#txtalamat_pj').val($('#txtalamat').val());
        $('#txthp_pj').val($('#txtno_hp').val());
        // $('#txttelp_pj').val($('#txtno_telp').val());
        // $('#selpekerjaan_pj').val($('#selpekerjaan').val()).trigger('change');
        
      } else {
        
        $('#txtnama_pj').val('');
        // $('input:radio[name=selgender_pj]').prop('checked',false);
        // $('#txttgl_lahir_pj').val('');
        $('#selhubungan_pj').val('').trigger('change');
        $('#txtalamat_pj').val('');
        $('#txthp_pj').val('');
        // $('#txttelp_pj').val('');
        // $('#selpekerjaan_pj').val('').trigger('change');
        
      }
      
    });
  
    $('#vlookup').hide(); 
    $(document).on('blur change',"#selprovinsi",function(){  
        var selectValues = $("#selprovinsi").val();
        var kotaHidden = $("#KOTAHIDDEN").val();
        var kecHidden = $("#KECAMATANHIDDEN").val();
        /*var kelHidden = $("#KELURAHANHIDDEN").val();*/
        var posting = $.post('<?=base_url()?>ajaxload/lokasi',{kdprov:selectValues, kdkota:kotaHidden, kdkec:kecHidden,  load_kota:'true'});
        posting.done(function(data){
          $('#kotapilih').html(data);
          $('select#selkota').val(kotaHidden).trigger('change');
          //$('select#selkota').trigger('change');
          $('#kecamatanpilih').html("<select name=\"selkecamatan\" class=\"form-control input-sm required\" title=\"[Pilih Kecamatan]\" id=\"selkecamatan\"><option value=\"0\"> - </option></select>");
          $('#kelurahanpilih').html("<select name=\"selkelurahan\" class=\"form-control input-sm required\" title=\"[Pilih Kelurahan]\" id=\"selkelurahan\"><option value=\"0\"> - </option></select>"); 
        });
    });

  $( "#txttgl_lahir" ).on("input change", function() {
    let tgllahire =  $( this ).prop("value");
    calage1(tgllahire,"txtumur");
  });    
  
  
		
  $('a#lihat_pasienrajal').on('click',function(){
    popUp('<?=base_url()?>registrasi/datapasienrawatjalan');
  });

  $('#diag_awal_1').hide(); 
  $('select#selklinik').on('change',function(){
    var poly = $(this).val();
    var hari = '<?=dateformatindo(date('Y-m-d'),13)?>';
    var posting = $.post('<?=base_url()?>ajaxload/load_alldokter_perday',{hari:hari,poly:poly,load_dokter:true});
        posting.done(function(data){
          $('#seldokter').html(data);
        });
  });
  $('#btn_alldokter').on('click',function(){
    var posting = $.post('<?=base_url()?>ajaxload/load_alldokter',{load_alldokter:'true'});
        posting.done(function(data){
          $('#seldokter').html(data);
        });
  });


 $('#btncari_antrian,#btncari_reservasi').on('click',function(){
    open_modal('Cari Antrean','<?=base_url()?>registrasi/cariantrean','<img src="<?=IMG_URL?>loading_1.gif">');
  });  

  $('#btncari_no_asuransi').on('click',function(){
    let nokartu = $('#txtno_peserta').val();
    open_modal('Pencarian No Peserta BPJS','<?=base_url()?>registrasi/carino_bpjs?no='+nokartu,'<img src="<?=IMG_URL?>loading_1.gif">');
  }); 

  $('#btncari_no_kontrol').on('click',function(){
    let nokontrol = $('#txtno_kontrol').val();
    open_modal('Pencarian No Kontrol','<?=base_url()?>registrasi/carino_kontrol?no='+nokontrol,'<img src="<?=IMG_URL?>loading_1.gif">');
  }); 

  $('#btncari_ppk').on('click',function(){
    open_modal('Pencarian PPK / Faskes','<?=base_url()?>registrasi/cari_ppk','<img src="<?=IMG_URL?>loading_1.gif">');
  }); 

  $('#btncari_no_rujukan').on('click',function(){
    let norujuk = $('#txtno_rujukan').val();
    open_modal('Pencarian Nomer Rujukan','<?=base_url()?>registrasi/carino_rujukan?no='+norujuk,'<img src="<?=IMG_URL?>loading_1.gif">');
  }); 



  $('#btncopy_alamat').on('click',function(){
    const val_alamat = $('input#txtalamat').val();
    $('input#txtalamat_ktp').val(val_alamat);
  });  

  $(document).on('click', '#pilihkamar', function(event) {
	open_modal('Pilih Kamar Rawat Inap','<?=base_url()?>browse/pilih_kamar_ranap_daftar','loading..');	
});
	
  }); //e : doc ready  
	
function stopRKey(evt) {
  var evt = (evt) ? evt : ((event) ? event : null);
  var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
  if ((evt.keyCode == 13) && (node.type=="text"))  {return false;}
}
document.onkeypress = stopRKey;
</script>
<?= $this->endSection() ?>