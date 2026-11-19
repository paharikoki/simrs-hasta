<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;

$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->db = db_connect();

 $qrd = $this->mrajal->riwayat_pasien_dokter($idp);
 if ($qrd->getNumRows() > 0 ) {
 $i=1;
?>
<h5>Riwayat Pemeriksaan Dokter</h5>
  <table id="data_dokter" border="1" width="100%" class="table table-striped table-hover table-bordered" width="98%" title="Ringkasan Riwayat Rawat Jalan Pasien">
      <thead>
        <tr class="bg-teal" valign="top">
          <th width="3%">No</th>
          <th width="7%">Tanggal &amp; Jam</th>
          <th width="8%">Klinik</th>
          <th width="10%">Nama Dokter</th>
          <th width="17%">Subyektif</th>
          <th width="15%">Obyektif</th>
          <th width="10%">Hasil Penting</th>
          <th width="10%">Asesmen</th>
          <th width="20%">Planning</th>
       
          <!-- <th width="20%">Cara Keluar</th> -->
        </tr>
      </thead>
      <tbody>
        <?php
          foreach ($qrd->getResultArray() as $rrd) {
          $kasus_bl = ($rrd['KASUS_BL']=='1')?'<span class="badge bg-green">Kasus Baru</span>':'<span class="badge bg-gray">Kasus Lama</span>';
          $qk = $this->mrajal->status_keluar( $rrd['TINDAK_LANJUT']);
					$rk = $qk->getResultArray();
					$status_keluar = @$rk[0]['keterangan'];
          $nama_icd10 = ($rrd['ICD_10DOK']!='')?$this->mapp->get_icd10($rrd['ICD_10DOK']):'';
          $nama_icd9 =  ($rrd['ICD_9DOK']!='')?$this->mapp->get_icd9($rrd['ICD_9DOK']):'';
        ?>
        <tr valign="top">
          <td><?=$i?></td>
          <td><?=dateformatindo($rrd['TANGGAL'],71)?><br>
          <button type="button" name="btncopy_asmedis" id="btncopy_asmedis" 
          data-keluhan="<?=$rrd['KELUHAN_UTAMA']?>" data-alergi="<?=$rrd['RIWAYAT_ALERGI']?>" data-td="<?=$rrd['TEKANAN_DARAH']?>" data-td1="<?=$rrd['TEKANAN_DARAH_DIASTOLE']?>" data-nadi="<?=$rrd['NADI']?>" data-rr="<?=$rrd['PERNAFASAN']?>" 
          data-suhu="<?=$rrd['SUHU']?>"  data-diagmedis="<?=$rrd['DIAGNOSA_MEDIS']?>" data-icd10="<?=$nama_icd10?>" data-icd10kode="<?=$rrd['ICD_10DOK']?>" data-plancare="<?=$rrd['PLANCARE']?>" 
          data-namaicd9="<?=$rrd['NAMA_ICD9']?>" data-icd9="<?=$nama_icd9?>" data-icd9kode="<?=$rrd['ICD_9DOK']?>" data-obat="" data-obatracikan="" data-plab="<?=$rrd['PENUNJANG_LAB']?>" 
          data-prad="<?=$rrd['PENUNJANG_RADIOLOGI']?>" data-pecg="<?=$rrd['PENUNJANG_ECG']?>" data-plain="<?=$rrd['PENUNJANG_LAIN']?>" data-obylain="<?=$rrd['OBYEKTIF_LAIN']?>"
          class="btn btn-sm btn-default"> 
            <i class="fa fa-copy"></i> Copy to As. Medis Rajal </button><br>
          <?php 
          $qtriase = $this->mrajal->triase_for_sharing_data($rrd['IDXPASIEN'],$rrd['IDXDAFTAR']);
          if ($qtriase->getNumRows() > 0 ) :
          echo '<a target="_blank" href="'.base_url().'igd/print_triase?idx='.$rrd['IDXDAFTAR'].'&idp='.$rrd['IDXPASIEN'].'" class="btn btn-sm btn-success" title="Triase IGD"> Triase IGD </a>'; 
          endif;
          ?>
          </td>
          <td><?=$rrd['nama_klinik']?>
          <?php
           $_link_medis = $this->mapp->linkasesmen_klinik($rrd['KDPOLY'],'1');
			     $link_as_medis = base_url().$_link_medis.'?idx='.$rrd['IDXDAFTAR'].'&idp='.$rrd['IDXPASIEN'].'&baru='.$rrd['KASUS_BL'];
         	echo '<br><a href="'.$link_as_medis.'" class="btn btn-info btn-sm" type="button" title="Asesmen Dokter" target="_blank"><span>
				Detail </span></a>';

          ?>
           </td>
          <td><?=$this->simrs->get_nama_karyawan($rrd['DPJP'])?> <br><?=$kasus_bl?></td>
        
          <td><?=$rrd['KELUHAN_UTAMA']?> <br>    <strong>Alergi : </strong> <?php echo str_replace(['0','1|'],['Tidak','Ya, Bahan Alergen : '],$rrd['RIWAYAT_ALERGI']);?></td>
          <td> <strong>TD:</strong>  <?=$rrd['TEKANAN_DARAH']?> / <?=$rrd['TEKANAN_DARAH_DIASTOLE']?> mmHg <br>
           <strong>Nadi:</strong>  <?=$rrd['NADI']?>  x/menit <br>
           <strong>RR:</strong>  <?=$rrd['PERNAFASAN']?>  x/menit <br>
           <strong>Suhu:</strong>  <?=$rrd['SUHU']?>  <sup>o</sup>C <br>
           <strong>BB:</strong>  <?=$rrd['BERAT_BADAN']?>  Kg <br>
           <strong>TB:</strong>  <?=$rrd['TINGGI_BADAN']?>  Cm <br>
          </td>
          <td>
        <?php    
            if (trim($rrd['PENUNJANG_LAB'])!='') {
                echo '<strong>Laboratorium : </strong>'.$rrd['PENUNJANG_LAB'].'<br>';
            }
           
            if (trim($rrd['PENUNJANG_RADIOLOGI'])!='') {
                echo '<strong>Radiologi : </strong>'.$rrd['PENUNJANG_RADIOLOGI'].'<br>';
            }

          
            if (trim($rrd['PENUNJANG_ECG'])!='') {
                echo '<strong>EKG : </strong>'.$rrd['PENUNJANG_ECG'].'<br>';
            }
            if (trim($rrd['PENUNJANG_LAIN'])!='') {
                echo '<strong>Lainnya : </strong>'.$rrd['PENUNJANG_LAIN'].'<br>';
            }
        
            ?> 

        </td>
          <td>
           <strong>Diagnosa :</strong>  <br> 
           <?php 
            if ($rrd['DIAGNOSA_MEDIS']!='') : 
              echo '- '.$rrd['DIAGNOSA_MEDIS'].'<br>';
           
            endif;
           
           if ($rrd['ICD_10DOK']!='') : 
             echo '- '.$this->mapp->get_icd10($rrd['ICD_10DOK']).'<br>';
          
           endif;
       
          ?>
          <strong>Penatalaksanaan (ICD-9)  :</strong>  <br> 
          <?php if ($rrd['NAMA_ICD9']!='') : 
              echo '- '.$rrd['NAMA_ICD9'].'<br>';
           
            endif;
            if ($rrd['ICD_9DOK']!='') : 
              echo '- '.$this->mapp->get_icd9($rrd['ICD_9DOK']).'<br>';
           
            endif;
            ?>
        </td>
          <td><strong>Plan Of Care :</strong> <?=$rrd['PLANCARE']?>
        <br>
        <strong>Pemberian Obat</strong> :<br>
        <?php
       
        
           $qdet = $this->mrajal->terapi_obat($idp,$rrd['IDXDAFTAR']);
            foreach ($qdet->getResultArray() as $rdet) {
           echo ' - '.nl2br($rdet['NAMA_OBAT']).' | '.$rdet['JUMLAH'].' | '.$rdet['SIGNA'].'<br>';
            
          }
          $qdet2 = $this->mrajal->terapi_obat_racikan($idp,$rrd['IDXDAFTAR']);
            foreach ($qdet2->getResultArray() as $rdet2) :
            echo ' - '.nl2br(str_replace(['#'],[' + '],$rdet2['NAMA_OBAT'])).' | '.$rdet2['JUMLAH'].' | '.$rdet2['SIGNA'].'<br>';
                          
            endforeach;
       
     
       
          ?>
      
        </td>
      
          <!-- <td><?=$status_keluar?></td> -->
        
          </tr>
        <?php
          $i++; }
        ?>  
      
        
    </tbody>
  </table><br>
    <?php
    }
    ?>
 <?php
//Riwayat Bidan
include (APPPATH.'Views/browse/inc.riwayat_perawat.php');
?>
   
<?php
//Riwayat Bidan
include (APPPATH.'Views/browse/inc.riwayat_bidan.php');
?>
 
<?php
//Riwayat Gizi
include (APPPATH.'Views/browse/inc.riwayat_gizi.php');
?>
<br>    
Page rendered in <strong>{elapsed_time}</strong> seconds.         
<script>
$('#data_dokter tbody').on('click','button#btncopy_asmedis',function(){
    // $('form#myform').show();
      var keluhan = $(this).attr('data-keluhan');
      var alergi = $(this).attr('data-alergi');
      if (alergi == 0) {
        window.opener.document.myform.selalergi.value=alergi;  
      } else {
        var alergi1  = alergi.split("|");
        window.opener.document.myform.selalergi.value=alergi1[0];
        window.opener.document.myform.txtalergi.value=alergi1[1];
      }
      // var td = $(this).attr('data-td');
      // var td1 = $(this).attr('data-td1');
      // var nadi = $(this).attr('data-nadi');
      // var rr = $(this).attr('data-rr');
      // var suhu = $(this).attr('data-suhu');
      var obylain = $(this).attr('data-obylain');
      var diagmedis = $(this).attr('data-diagmedis');
      var icd10kode = $(this).attr('data-icd10kode');
      var icd10 = $(this).attr('data-icd10');
      var namaicd9 = $(this).attr('data-namaicd9');
      var icd9kode = $(this).attr('data-icd9kode');
      var icd9 = $(this).attr('data-icd9');
      var plancare = $(this).attr('data-plancare');
      var plab = $(this).attr('data-plab');
      var prad = $(this).attr('data-prad');
      var pecg = $(this).attr('data-pecg');
      var plain = $(this).attr('data-plain');

    
    window.opener.CKEDITOR.instances.txtkeluhan_utama.insertHtml(keluhan);
    // window.opener.document.myform.txttekanan_darah.value=td;
    // window.opener.document.myform.txttekanan_darah_diastole.value=td1;   
    // window.opener.document.myform.txtnadi.value=nadi;  
    // window.opener.document.myform.txtrr.value=rr;  
    // window.opener.document.myform.txtsuhu.value=suhu;  
    window.opener.document.myform.txticd10x_1.value=diagmedis;  
    window.opener.document.myform.txticd10_1.value=icd10; 
    window.opener.document.myform.txticd10_kode_1.value=icd10kode; 
    window.opener.document.myform.txticd9x_1.value=namaicd9;  
    window.opener.document.myform.txticd9_1.value=icd9; 
    window.opener.document.myform.txticd9_kode_1.value=icd9kode; 
    window.opener.CKEDITOR.instances.txtobyektif_lainnya.insertHtml(obylain);
    window.opener.CKEDITOR.instances.txtplancare.insertHtml(plancare);
    window.opener.CKEDITOR.instances.txtpenunjang_lab.insertHtml(plab);
    window.opener.CKEDITOR.instances.txtpenunjang_rad.insertHtml(prad);
    window.opener.CKEDITOR.instances.txtpenunjang_ecg.insertHtml(pecg);
    window.opener.CKEDITOR.instances.txtpenunjang_lain.insertHtml(plain);
    alert('Data Berhasil di Copy');
    // window.close();
  
})
$('#data_perawat tbody').on('click','button#btncopy_asperawat',function(){
    // $('form#myform').show();
    var keluhan = $(this).attr('data-keluhan');
      var alergi = $(this).attr('data-alergi');
      if (alergi == 0) {
        window.opener.document.myform.selalergi.value=alergi;  
      } else {
        var alergi1  = alergi.split("|");
        window.opener.document.myform.selalergi.value=alergi1[0];
        window.opener.document.myform.txtalergi.value=alergi1[1];
      }
      // var td = $(this).attr('data-td');
      // var td1 = $(this).attr('data-td1');
      // var nadi = $(this).attr('data-nadi');
      // var rr = $(this).attr('data-rr');
      // var suhu = $(this).attr('data-suhu');
      var plancare = $(this).attr('data-plancare');
      /*console.log(subyektif);
      console.log(obyektif);
      console.log(planning);*/
    window.opener.CKEDITOR.instances.txtkeluhan_utama.insertHtml(keluhan);
    // window.opener.document.myform.txttekanan_darah.value=td;
    // window.opener.document.myform.txttekanan_darah_diastole.value=td1;   
    // window.opener.document.myform.txtnadi.value=nadi;  
    // window.opener.document.myform.txtrr.value=rr;  
    // window.opener.document.myform.txtsuhu.value=suhu;  
    window.opener.document.myform.txtplanning.value=plancare;  
    alert('Data Berhasil di Copy');
    // window.close();
  
  })

$('#data_bidan tbody').on('click','button#btncopy_asbidan',function(){
    var keluhan = $(this).attr('data-keluhan');
      var alergi = $(this).attr('data-alergi');
      if (alergi == 0) {
        window.opener.document.myform.selalergi.value=alergi;  
      } else {
        var alergi1  = alergi.split("|");
        window.opener.document.myform.selalergi.value=alergi1[0];
        window.opener.document.myform.txtalergi.value=alergi1[1];
      }
      var td = $(this).attr('data-td');
      var td1 = $(this).attr('data-td1');
      var nadi = $(this).attr('data-nadi');
      var rr = $(this).attr('data-rr');
      var suhu = $(this).attr('data-suhu');
      var plancare = $(this).attr('data-plancare');
      /*console.log(subyektif);
      console.log(obyektif);
      console.log(planning);*/
    window.opener.CKEDITOR.instances.txtkeluhan_utama.insertHtml(keluhan);
    // window.opener.document.myform.txttekanan_darah.value=td;
    // window.opener.document.myform.txttekanan_darah_diastole.value=td1;   
    // window.opener.document.myform.txtnadi.value=nadi;  
    // window.opener.document.myform.txtrr.value=rr;  
    // window.opener.document.myform.txtsuhu.value=suhu;  
    window.opener.document.myform.txtplanning.value=plancare;  
    alert('Data Berhasil di Copy');
    // window.close();
    
  
})


</script>
