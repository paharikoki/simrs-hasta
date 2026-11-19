<h5>Riwayat Rehab Medis</h5>
<?php include (APPPATH."Views/browse/inc.riwayat_fisio.php"); ?>
<?php include (APPPATH."Views/browse/inc.riwayat_terapi_wicara.php"); ?>
<?php include (APPPATH."Views/browse/inc.riwayat_okupasi_dewasa.php"); ?>
<br>
Page rendered in <strong>{elapsed_time}</strong> seconds.       
<script>
     $('#data_fisio tbody').on('click','button#btncopy_fisio',function(){
    // $('form#myform').show();
    var keluhan = $(this).attr('data-keluhan');
    var td = $(this).attr('data-td');
    var td1 = $(this).attr('data-td1');
    var nadi = $(this).attr('data-nadi');
    var suhu = $(this).attr('data-suhu');
    var pemeriksaankhusus = $(this).attr('data-pemeriksaankhusus');
    var imp = $(this).attr('data-imp');
    var lim = $(this).attr('data-lim');
    var rencana = $(this).attr('data-rencana');
    var intervensi = $(this).attr('data-intervensi');

    window.opener.CKEDITOR.instances.txtkeluhan_utama.insertHtml(keluhan);
    window.opener.document.myform.txttekanan_darah.value=td;
    window.opener.document.myform.txttekanan_darah_diastole.value=td1;   
    window.opener.document.myform.txtnadi.value=nadi;  
    window.opener.document.myform.txtsuhu.value=suhu;  
    window.opener.document.myform.txtpemeriksaan_khusus.value=pemeriksaankhusus;  
    window.opener.document.myform.txtimpartement.value=imp;  
    window.opener.document.myform.txtfunctional.value=lim;  
    window.opener.document.myform.txtrencana_intervensi.value=rencana;  
    window.opener.document.myform.txtintervensi.value=intervensi;  
 
    // window.close();
  
  })

    $('#data_tw tbody').on('click','button#btncopy_tw',function(){
    // $('form#myform').show();
    var keluhan = $(this).attr('data-keluhan');
    
      var td = $(this).attr('data-td');
      var td1 = $(this).attr('data-td1');
      var nadi = $(this).attr('data-nadi');
     var suhu = $(this).attr('data-suhu');
     var diag = $(this).attr('data-diag');
     var rencana = $(this).attr('data-rencana');
     var intervensi = $(this).attr('data-intervensi');

    window.opener.CKEDITOR.instances.txtkeluhan_utama.insertHtml(keluhan);
    window.opener.document.myform.txttekanan_darah.value=td;
    window.opener.document.myform.txttekanan_darah_diastole.value=td1;   
    window.opener.document.myform.txtnadi.value=nadi;  
    window.opener.document.myform.txtsuhu.value=suhu;  
    window.opener.document.myform.txtdiag_terapi.value=diag;  
    window.opener.document.myform.txtprogram.value=rencana;  
    window.opener.document.myform.txtintervensi.value=intervensi;  
  
    // window.close();
  
  })

  $('#data_ot tbody').on('click','button#btncopy_ot',function(){
    // $('form#myform').show();
    var keluhan = $(this).attr('data-keluhan');
    
    var td = $(this).attr('data-td');
    var td1 = $(this).attr('data-td1');
    var nadi = $(this).attr('data-nadi');
    var suhu = $(this).attr('data-suhu');
    var diag = $(this).attr('data-diag');
    var rencana = $(this).attr('data-rencana');
    var intervensi = $(this).attr('data-intervensi');
    var adl = $(this).attr('data-adl');
    var productivity = $(this).attr('data-productivity');
    var leisure = $(this).attr('data-leisure');
      
   
    window.opener.CKEDITOR.instances.txtkeluhan_utama.insertHtml(keluhan);
    window.opener.document.myform.txttekanan_darah.value=td;
    window.opener.document.myform.txttekanan_darah_diastole.value=td1;   
    window.opener.document.myform.txtnadi.value=nadi;  
    window.opener.document.myform.txtsuhu.value=suhu;  
    window.opener.document.myform.txtdiag_terapi.value=diag; 
    window.opener.document.myform.txtrencana.value=rencana; 
    window.opener.document.myform.txtintervensi.value=intervensi; 
    window.opener.document.myform.txtopa1.value=adl; 
    window.opener.document.myform.txtopa2.value=productivity; 
    window.opener.document.myform.txtopa3.value=leisure; 
  
    // window.close();
  
  })
</script>
