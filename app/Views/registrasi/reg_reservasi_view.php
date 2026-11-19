<?php

$array_items = array('reservasi_nomr' => '','no_reservasi'=>'',  'reservasi_nama' => '','RESERVASI_SIDPASIEN'=>'','PENJAMIN'=>'');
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
      <h3 class="card-title"><i class="fa fa-book-medical"></i> Pendaftaran Reservasi</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
      <div class="row pb-4"> 
        <div class="col text-center">
        <button type="button" class="mulai btn btn-info btn-md">MULAI RESERVASI</button> &nbsp; 
        <button type="button" class="batal btn btn-warning btn-md">BATAL RESERVASI</button>
        <a href="<?=base_url().'registrasi/reservasi' ?>" id="lihat_pasienrajal" target="_blank"><button type="button" class="btn btn-primary btn-md">LIHAT PASIEN RESERVASI HARI INI</button></a>
        </div> 
      </div>
          
        <form role="form" class="form-horizontal" name="myform" id="myform" action="<?=base_url('registrasi/reservasi_save')?>" method="post">
          <div class="row">
            <div class="col-md-6">
              <div class="card card-outline card-secondary">
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Tgl Rencana Kunjungan</label>
                    <div class="col-sm-6">
                    <?php echo text_date('txttgl_kunjungan',''.date('d-m-Y').'','10','required','[dd-mm-yyyy]'); ?>
                    </div>
                    <div class="col-sm-3">
                    <?php echo hidden_('start_daftar',''); ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kunjungan</label>
                    <div class="col-sm-8">
                      <?php
                        $array_item = jenis_kasus();
                        echo radio_keyval('selstatus_pasien','1',$array_item,'required selstatus_pasien');
                        echo hidden_('PASIENBARU','1');
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">No MR</label>
                    <div class="col-sm-3">
                        <?php echo text_('txtnomr','','20','','[No MR]'); 
                        echo hidden_('txtID','');
                        ?>
                    </div>
                    <div class="col-sm-3">
                      <?php
                        echo   '<span  id="vlookup">'.btn_custom_small('btncari','Cari','btn-info','<i class="fa fa-search"></i>').'</span>';
                      ?> 
                       <div class="loader"></div>
                    </div>
                    
                  </div>
									
                
                 
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Nama</label>
                    <div class="col-sm-9">
                      <input type="txtnama1" class="form-control form-control-sm" id="txtnama1" placeholder="" disabled>
                    </div>
                   
                  </div>
                 <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Foto :</label>
                    <div class="col-sm-4">
                       <div id="photopasien"></div>
                   
                     </div>
                     <div class="col-sm-4">
                        <div id="hutangpasien"></div>
                   
                     </div>
                 </div>   
                     <hr class="m-1">
                     
                  <div class="form-group row mt-2">
                    <label class="col-sm-3 col-form-label font-weight-normal">Jenis Reservasi</label>
                      <div class="col-sm-9">
                          
                                <?php
                            $array_item = ['On Site ( Ke Petugas Pendaftaran ) '=>'2','Via WhatsApp'=>'3'];
                            echo select_keyval('seljenis_reservasi','',$array_item,'col-6 required','Jenis Reservasi');
                          ?>
                              <!-- <label for="regonline" class="custom-control-label font-weight-normal">Registrasi Online (via WA)</label> -->
                    </div>
                  </div>
                           
                           
                        

                  </div> 
                </div>
              </div>
      
            <div class="col-md-6">
              <div class="card card-widget card-outline card-secondary">
                <div class="card-body">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Klinik</label>
                    <div class="col-sm-8">
                    <?php
                       echo $this->simrs->poliklinik('', 1);
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Dokter <?php echo btn_custom_small('btn_alldokter','Semua Dokter','btn btn-xs btn-info',''); ?></label>
                    <div class="col-sm-8">
                      <select name="seldokter" id="seldokter" class="select2 form-control form-control-sm required">
                        <option value=""> [Pilih Dokter] </option>
                      </select>
                    </div>
                  </div>
               
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Transportasi</label>
                    <div class="col-sm-8">
                    <?php
                        echo hidden_('txtid_jadwal','');
                        echo hidden_('txtjam_praktek','');
                        $array_item = jenis_transportasi();
                        echo  radio_with_text('transportasi','1',$array_item,'');
                      ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-normal">Kasus Polisi</label>
                    <div class="col-sm-8 pt-2">
                      <?php
                      echo radio_ya_tidak_1('selkasus_polisi',0,1);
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
         
          </div>
             
        
        </form>

    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script>
  function toTimeZone(time, zone) {
      var format = 'HH:mm:ss';
      return moment(time, format).tz(zone).format(format);
  }

  function getHariKunjungan() {
    var tanggal = $('#txttgl_kunjungan').val();

    var namaHari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];

    // jika kosong / belum diubah → pakai hari ini
    if (!tanggal) {
        var today = new Date();
        return namaHari[today.getDay()];
    }

    var parts = tanggal.split('-');

    if (parts.length === 3) {
        var formattedISO = `${parts[2]}-${parts[1]}-${parts[0]}`;
        var date = new Date(formattedISO);

        if (!isNaN(date)) {
            return namaHari[date.getDay()];
        }
    }

    // fallback kalau parsing gagal
    var today = new Date();
    return namaHari[today.getDay()];
}

function loadDokter() {

    var poly = $('#selklinik').val();
    var hari = getHariKunjungan();

    console.log('Poly:', poly);
    console.log('Hari:', hari);

    if (!poly) return; // guard kalau belum pilih klinik

    if (poly == 14) {

        $.post('<?=base_url()?>ajaxload/load_alldokter_hfis', {
            load_dokter: true
        }, function (data) {
            $('#seldokter').html(data);
        });

        $('#txt_noantrian').removeClass('required').val('');
        $('#diag_awal_1').show();
        $('#txtdiag_awal_1').addClass('required').val('');

    } else {

        $.post('<?=base_url()?>ajaxload/load_alldokter_perday', {
            hari: hari,
            poly: poly,
            load_dokter: true
        }, function (data) {
            $('#seldokter').html(data);
        });
       

        $('#txt_noantrian').addClass('required');
        $('#diag_awal_1').hide();
        $('#txtdiag_awal_1').removeClass('required').val('');
       
    }

    // klinik eksekutif
    $.post('<?=base_url()?>ajaxload/load_klinik_eksekutif', {
        poly: poly,
        load_klinik: true
    }, function (data) {
        $('#txtis_eksekutif').val(data);
    });
}
$(document).ready(function(){
    <?=$add_js?>
    loadDokter();
  $('form#myform').hide();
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

		$('#vlookup').on('click', function(event){
      event.preventDefault();
      open_modal('Cari Data Pasien','<?=base_url()?>browse/all_pasien','<img src="<?=IMG_URL?>loading_1.gif">');
    })
		$( "#txttgl_kunjungan,#txttgl_lahir,#txttgl_rujukan,#txttgl_daftar,#txttgl_lahir_pj,#txttgl_laka,#txttgl_kontrol" ).datepicker({
      changeMonth: true,
      changeYear: true,
      yearRange: "-100:+1",
      dateFormat: "dd-mm-yy",
      onSelect: function () {
          $(this).trigger('change');
      }
		});

   
    $('.loader').hide();
    $('#caridata').hide();	
		
    <?php 
    $q = $this->mreg->pasien_max_nomr();
    $row = $q->getResultArray();
    $maxid = $row[0]['maxid']+1;
    ?> 
    $('#txtnomr').attr('disabled','disabled').val('<?=digitnorm($maxid)?>');
    $('.selstatus_pasien').on('change',function(e){
      e.preventDefault();
      var status_val  = $(this).val();	
      if(status_val == 1){
        $('#vlookup').hide();
        $('#txtnomr').attr('disabled','disabled').val('<?=digitnorm($maxid)?>');
        $('#PASIENBARU').val(1);
        $('#txtnama').val('');
        $('#txtnama1').val('');
        $('#seltitle').val('');
        $('#txttempat_lahir').val('');
        $('#txttgl_lahir').val('');
        $('#txtumur').val('');
        $('#txtalamat').val('');
        $('#txtalamat_ktp').val('');
        $('#selkelurahan').val('').trigger('change');
        $('#selkecamatan').val('').trigger('change');
        $('#selkota').val('').trigger('change');
        $('#selprovinsi').val('').trigger('change');
        $('#txtno_hp').val('');
        $('#txtno_telp').val('');
        $('#txtnik').val('');
        $('#txtnama_pasangan').val('');
        $('#selpekerjaan').val('').trigger('change');
        $('#selpendidikan').val('').trigger('change');
        $('#txtibu').val('');
        $('#txtayah').val('');
        $('#selpekerjaan_ortu').val('').trigger('change');
        $("input:checkbox[name=pasien_is_pj][value='']").prop('checked',false);
        $('#txtnama_pj').val('');
        $('#selhubungan_pj').val('').trigger('change');
        $('#txtalamat_pj').val('');
        $('#txthp_pj').val('');
        $("input:checkbox[name=pasien_is_pj]").prop('checked',false);
      
        $('.loader').hide();
      }else{
     
        $('#txtnomr').removeAttr('disabled').val('');
        $('#txtnomr').addClass('required');
        $('#PASIENBARU').val(0); $('#vlookup').show(); 

      }
    });
    
	  $('#txtnama_pasangan').hide();
  
    $("input:radio[name=selgender],#selstatus_kawin").on('change',function(){
      var a = $('input:radio[name=selgender]:checked'); 
      var b = $('#selstatus_kawin');
    
      if (a.val()=='L' && b.val()==2) {
        $('#nama_pasangan').show().text('Nama Istri');
        $('#txtnama_pasangan').show().addClass('required');
      } else if (a.val()=='P' && b.val()==2) {
        $('#nama_pasangan').show().text('Nama Suami');
        $('#txtnama_pasangan').show().addClass('required');
      } else {
        $('#nama_pasangan').hide();
        $('#txtnama_pasangan').hide().removeClass('required');
      }
    
    }); 
    
    $('#txtnomr').on('blur change',function(){
      var nomr  = $(this).val();
      if(nomr != ''){
        $('.loader').show();
        $.get('<?=base_url()?>ajaxload/pasien?psn='+nomr,function(data){
          newdata = data.split("|");
          //$('#STATUSPASIEN_'+newdata[0]).attr('checked','checked');
          if(newdata[0] == 0){
            //$('#txtnomr').attr('disabled','disabled');
            $('.loader').hide();
          }
          //$('#txtnomr').trigger('blur');
          $('#txtID').val(newdata[2]);
          $('#txtnomr').val(newdata[3]);
          $('#txtnama1').val(newdata[4]);
          $('#txtnama').val(newdata[4]);
          $('select#seltitle').val(newdata[5]).trigger('change');
          $('select#selpenjamin').val(newdata[6]).trigger('change');
          $('#txttempat_lahir').val(newdata[7]);
        
          let dob = (typeof newdata[8] !== 'undefined' && newdata[8] !== null) ? String(newdata[8]) : '';
          if (dob && dob.length >= 10) {
            let tahun = dob.substr(0,4);
            let bulan = dob.substr(5,2);
            let hari = dob.substr(8,2);
            $('#txttgl_lahir').val(hari+"-"+bulan+"-"+tahun);
          } else {
            $('#txttgl_lahir').val('');
          }
          $('#txtumur').val(newdata[9]);
          /*$('#selgender').val(newdata[10]).prop('checked',true);*/
          $("input:radio[name=selgender][value="+newdata[10]+"]").prop('checked',true);
          $('#selwn').val(newdata[11]).prop('checked',true);
          $('#txtnegara').val(newdata[12]);
          $('#selstatus_kawin').val(newdata[13]).trigger('change');
          $('#txtnama_pasangan').val(newdata[14]);
          $('#selpendidikan').val(newdata[15]).trigger('change');
          $('select#selsuku').val(newdata[16]).trigger('change');
          $('select#selbahasa').val(newdata[17]).trigger('change');
          $('#selagama').val(newdata[18]).trigger('change');
          $('#selcacat').val(newdata[19]).trigger('change');
          $('#selpekerjaan').val(newdata[20]).trigger('change');
          $('#txtnik').val(newdata[21]);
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
          $('#txtayah').val(newdata[30]);
          $('#txtibu').val(newdata[31]);
          $('#selpekerjaan_ortu').val(newdata[32]).trigger('change');
          $('#txtnama_pj').val(newdata[33]);
         
          $('#selhubungan_pj').val(newdata[36]).trigger('change');
          $('#txtalamat_pj').val(newdata[37]);
          $('#txthp_pj').val(newdata[38]);
         
          $('#txtno_peserta').val(newdata[41]);
          $('#photopasien').html(newdata[42]);
         
          if (newdata[43]=='1') {
            $("input:checkbox[name=pasien_is_pj]").prop('checked',true);
          } else {
            $("input:checkbox[name=pasien_is_pj]").prop('checked',false);
          }

          $('#hutangpasien').html(newdata[44]);

          //alert(newdata[48]);
          let a = $('input:radio[name=selgender]:checked').val(); 
          let b = $('select#selstatus_kawin').val();
        
          if (newdata[10]=='L' && newdata[13]=='2') {  
            $('#nama_pasangan').show().text('Nama Istri');
            $('#txtnama_pasangan').show().addClass('required');
          } else if ((newdata[10]=='P' && newdata[13]=='2')) {
      
            $('#nama_pasangan').show().text('Nama Suami');
            $('#txtnama_pasangan').show().addClass('required');
          } else {
            $('#nama_pasangan').hide();
            $('#txtnama_pasangan').hide().removeClass('required');
          }
          //alert (newdata[43])
    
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
              // $.get('<?=base_url()?>' + 'registrasi/getno_rujukaninternal').done(function(data) {
              //     //console.log(data);
              //     $("#txtno_rujukan").val('');
              // });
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

    $(document).on('blur change',"#selprovinsi_kll",function(){  
        var selectValues = $("#selprovinsi_kll").val();
        var kotaHidden = $("#KOTAHIDDEN_KLL").val();
        var kecHidden = $("#KECAMATANHIDDEN_KLL").val();
        /*var kelHidden = $("#KELURAHANHIDDEN").val();*/
        var posting = $.post('<?=base_url()?>ajaxload/lokasi_kll',{kdprov:selectValues, kdkota:kotaHidden, kdkec:kecHidden,  load_kota:'true'});
        posting.done(function(data){
          $('#kotapilih_kll').html(data);
          $('select#selkota_kll').val(kotaHidden).trigger('change');
          //$('select#selkota').trigger('change');
          $('#kecamatanpilih_kll').html("<select name=\"selkecamatan_kll\" class=\"form-control input-sm required\" title=\"[Pilih Kecamatan]\" id=\"selkecamatan_kll\"><option value=\"0\"> - </option></select>");
       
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


  $('#btn_alldokter').on('click',function(){
    var posting = $.post('<?=base_url()?>ajaxload/load_alldokter',{load_alldokter:'true'});
        posting.done(function(data){
          $('#seldokter').html(data);
        });
  });

  $('select#selklinik').on('change', function () {
    loadDokter();
  });

  $(document).on('change', '#txttgl_kunjungan', function () {
    loadDokter();
  });

  $("#selkll").on('change', function() {
      if($(this).is(":checked")) {
          $('#lakalantas').show();
           $('#txttgl_laka,#txtno_lp,#txtno_suplesi,#txtket_laka,#selprovinsi_kll').addClass('required');
      } else {
          $('#lakalantas').hide();
          $('#txttgl_laka,#txtno_lp,#txtno_suplesi,#txtket_laka,#selprovinsi_kll').removeClass('required');
      }
  });

  $("#regonline").on('change', function() {
        if($(this).is(":checked")) {
            $('#noreservasi').show();
            $('#seljenis_reservasi,#txt_noreservasi').addClass('required');
        } else {
            $('#noreservasi').hide();
            $('#txt_noreservasi').removeClass('required');
        }
  });

  var cache = {}; 
$("input#txtdiag_awal_1").autocomplete({
minLength: 3,
delay : 300,
source: function( request, response ) {

var term = request.term;
if ( term in cache ) {
response( cache[ term ] );
return;
}
$.getJSON( "<?=base_url()?>ajaxload/autocomplete_icd10_full_1", request, function( data, status, xhr ) {
cache[ term ] = data;
response( data );
 
});
},
select: function(event, ui) {
      $('input#txtdiag_awal_1').val(ui.item.value);
      //$('input#txticd10_kode_1').val(ui.item.idnya);
 },
  
 close: function( event, ui ) {
    $(this).data().term = null;
 } 

});
/* e: icd 10 default */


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
  
 
   
	
  }); //e : doc ready  
	
function stopRKey(evt) {
  var evt = (evt) ? evt : ((event) ? event : null);
  var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
  if ((evt.keyCode == 13) && (node.type=="text"))  {return false;}
}
document.onkeypress = stopRKey;
</script>
<?= $this->endSection() ?>