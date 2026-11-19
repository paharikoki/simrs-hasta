<?php

use App\Models\Mapp;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->mapp = new Mapp();
$this->lapp = new Lapp();
$this->simrs = new Lsimrs();
$this->request = \Config\Services::request();

$output = '';

if ($id!='') {


  $q = $this->mapp->users_select($id);
      if (count($q->getResult()) > 0) {
          $row = $q->getResult('array');
          $id = $row[0]['ID'];
          $nik = $row[0]['NIK_ASLI'];
          $gelar_depan = $row[0]['GELAR_DEPAN'];
          $firstname = $row[0]['FIRSTNAME'];
          $lastname = $row[0]['LASTNAME'];
          $gelar_belakang = $row[0]['GELAR_BELAKANG'];
          $nama_panggilan = $row[0]['NAMA_PANGGILAN'];
          $email = $row[0]['EMAIL'];
          $password = base64_decode($row[0]['PWD']);
          $tempat_lahir = $row[0]['BIRTH_PLACE'];
          $tgl_lahir = dateformatindo($row[0]['BIRTH_DATE'],71);
          $gender = $row[0]['GENDER']; $agama = $row[0]['RELIGION']; $goldarah = $row[0]['BLOOD_TYPE'];
          $divisionid = $row[0]['DIVISIONID'];
          $deptid = $row[0]['DEPTID'];
          $jobid = $row[0]['JOBID'];
          $profesi_id = $row[0]['PROFESI_ID'];
          $jenis_identitas = $row[0]['JENIS_IDENTITAS'];
          $no_identitas = $row[0]['NO_IDENTITAS'];
          $alamat = $row[0]['ADDRESSHOME'];
          $rt = $row[0]['RTHOME'];
          $rw = $row[0]['RWHOME'];
          $kodepos = $row[0]['KODEPOSHOME'];
          $idprov = $row[0]['PROVHOME'];
          $idkota = $row[0]['CITYHOME'];
          $idkec = $row[0]['KECAMATANHOME'];
          $idkelurahan = $row[0]['KELURAHANHOME'];
          $alamat1 = $row[0]['ADDRESSDOMISILI'];
          $rt1 = $row[0]['RTDOMISILI'];
          $rw1 = $row[0]['RWDOMISILI'];
          $kodepos1 = $row[0]['KODEPOSDOMISILI'];
          $idprov1 = $row[0]['PROVDOMISILI'];
          $idkota1 = $row[0]['CITYDOMISILI'];
          $idkec1 = $row[0]['KECAMATANDOMISILI'];
          $idkelurahan1 = $row[0]['KELURAHANDOMISILI'];
          $mobile_phone = $row[0]['PHONEMOBILE'];
          $phone_home = $row[0]['PHONEHOME'];
          $phone_office = $row[0]['PHONEOFFICE'];
          $groupid = $row[0]['LEVELID'];
          $photo = $row[0]['PHOTO'];
          $paraf = $row[0]['PARAF'];
          $ttd = $row[0]['TTD'];
          $jenis_usr = $row[0]['JENIS_USER'];
          $pendidikan = $row[0]['PENDIDIKAN'];
          $kualifikasi_pendidikan = $row[0]['KUALIFIKASI_PENDIDIKAN'];
          $status_perkawinan = $row[0]['STATUS_KAWIN'];
          $pengalaman_kerja = $row[0]['PENGALAMAN_KERJA'];
      }
  } else {
   
      $id = $nik = $firstname = $lastname = $email = $password = '';
      $nama_panggilan = $gelar_depan = $gelar_belakang = '';
      $gender = $agama = $goldarah = '';
      $deptid = $divisionid = '';
      $tempat_lahir = $tgl_lahir ='';
      $jobid = '';
      $mobile_phone = $phone_home = $phone_office = '';
      $jenis_identitas = $no_identitas = '';
      $alamat = $rt = $rw = $kodepos = '';
      $idprov = $idkota = $idkec = $idkelurahan = '';
      $alamat1 = $rt1 = $rw1 = $kodepos1 = '';
      $idprov1 = $idkota1 = $idkec1 = $idkelurahan1 = '';
          
      $groupid = '';
      $photo = $paraf = $ttd = '';
      $profesi_id = $jenis_usr = '';
  
  }
// $output.=$this->request->getGet('mod');
$output .=  '<form role="form" name="myform1_personal" id="myform1_personal" action="' . base_url('hrdkepegawaian/users_save') . '" method="post">  <div class="row match-height">
        <div class="col-lg-2 col-md-2">
                ' . text_('txtnip', @$nik, '50', '','[NIP]') . '	
                  ' . hidden_('txtID', @$id) . '
         </div>
        <div class="col-lg-2 col-md-2">
                    ' . text_('txtgelar_depan', @$gelar_depan, '20', '','[Gelar Depan]') . '
         </div>
        <div class="col-lg-2 col-md-2">
                    ' . text_('txtfirstname', @$firstname, '50', 'required','[Nama Depan]') . '
                
           </div>
        <div class="col-lg-2 col-md-2">
                  ' . text_('txtlastname', @$lastname, '50', '','[Nama Belakang]') . '	
         </div>
        <div class="col-lg-2 col-md-2">
                    ' . text_('txtgelar_belakang', @$gelar_belakang, '20', '','[Gelar Belakang]') . '
         </div>
         <div class="col-lg-2 col-md-2">
                    ' . text_('txtnama_panggilan', @$nama_panggilan, '50', '','[Nama Panggilan]') . '
         </div>
    </div> 
    
    <div class="row match-height pt-1">
        <div class="col-lg-2 col-md-2">';
        $array_item = jenis_kelamin();
        $output.= select_keyval('selgender',@$gender,$array_item,'required','Jenis Kelamin');
        $output.='</div>
        <div class="col-lg-3 col-md-3">
                ' . text_('txttempatlahir', @$tempat_lahir, '50', '','[Tempat Lahir]') . '
        </div>
        <div class="col-lg-3 col-md-3">
                ' . text_date('txttgl_lahir',@$tgl_lahir,'20','','[Tanggal Lahir]') . '
        </div>
        <div class="col-lg-2 col-md-2">';
        $array_item = agama();
        $output.= select_keyval('selagama',@$agama,$array_item,'','Agama');
        $output.='</div>
        <div class="col-lg-2 col-md-2">';
        $array_item = goldarah();
        $output.= select_keyval('selgoldarah',@$goldarah,$array_item,'','Golongan Darah');
        $output.='</div>
    </div>
    <div class="row match-height pt-1 ">
      <div class="col-lg-4 col-md-4">';
      $output.=   $this->simrs->pendidikan(@$pendidikan,'1');
    
      
     
      $output.='</div>
      <div class="col-lg-4 col-md-4">';
      $output.= $this->simrs->kualifikasi_pendidikan(@$kualifikasi_pendidikan,'0');
       
      $output.='</div>
        <div class="col-lg-2 col-md-2">';
        $array_item = status_perkawinan(); 
        $output.= select_keyval('selstatus_perkawinan',@$status_perkawinan,$array_item,'','Status Perkawinan');
        $output.='
      </div>
        <div class="col-lg-2 col-md-2">
        '.text_satuan('txtpengalaman_kerja',@$pengalaman_kerja,'2','','[Pengalaman Kerja]','Tahun').'';
      $output.='</div>
    </div>
    <div class="border-bottom col-12">&nbsp;</div>
    <div class="row match-height pt-2">
        <div class="col-6 col-md-6">
            <div class="card-header bg-primary border-bottom text-bold-600"><i class="fa fa-id-card"></i> Kartu Identitas</div>
            <div class="row match-height pt-1">
            
                <div class="col-6 col-md-6">';
                $array_item =  jenis_identitas();
                $output.= select_keyval('selidentitas',@$jenis_identitas,$array_item,'','Jenis Identitas');
                $output.='</div>		
                <div class="col-6 col-md-6">		
                ' . text_('txtno_identitas', @$no_identitas, '50', '','[No Identitas]') . '
                </div>	
            </div>	
            <div class="row match-height pt-1">
                <div class="col-12 col-md-12">
                ' . text_('txtalamat', @$alamat, '100', '','[Alamat]') . '
                </div>		
            </div>	
            <div class="row match-height pt-1">
                <div class="col-4 col-md-4">
                ' . text_('txtrt', @$rt, '5', '','[RT]') . '
                </div>	
                <div class="col-4 col-md-4">
                ' . text_('txtrw', @$rw, '5', '','[RW]') . '
                </div>		
                <div class="col-4 col-md-4">
                ' . text_('txtkodepos', @$kodepos, '10', '','[Kode Pos]') . '
                </div>	
            </div>	
            <div class="row match-height pt-1 ">
                <div class="col-6 col-md-6">
                <select name="selprovinsi" id="selprovinsi" class="select2-size-sm form-control form-control-sm" 
                title="[Pilih Provinsi]" style="width:100%;">
                <option value="">[Pilih Provinsi]</option>';
               $qprov = $this->mapp->qprovinsi(0);
               foreach ($qprov->getResult('array') as $rprov) {
                 $sel = ($rprov['IDPROVINSI']==@$idprov)?' selected':'';  
                 $output.='<option value="'.$rprov['IDPROVINSI'].'"'.$sel.'>'.$rprov['NAMAPROVINSI'].'</option>';
               }
              
               $output.='</select>';
                $output.='<input value="'. ($this->request->getGet('KOTA') ?? '') . '" type="hidden" name="KOTAHIDDEN" id="KOTAHIDDEN" >';
                $output.='<input value="'. ($this->request->getGet('KECAMATAN') ?? '') . '" type="hidden" name="KECAMATANHIDDEN" id="KECAMATANHIDDEN" >';
                $output.='<input value="'. ($this->request->getGet('KELURAHAN') ?? '') . '" type="hidden" name="KELURAHANHIDDEN" id="KELURAHANHIDDEN" >';

                $output.='</div>	
                <div class="col-6 col-md-6">
                        <select name="selkota" id="selkota" class="select2-size-sm form-control form-control-sm" 
                        title="[Pilih Kab/Kota]" style="width:100%;">
                            <option value="0">-</option>';
                        if (trim($idkota)!=='') :
                          $qkota = $this->mapp->qkota_x_propinsi(@$idprov);
                          foreach ($qkota->getResult('array') as $rkota) {
                               $sel = (@$idkota==$rkota['IDKOTA'])?' selected':'';
                               $output.='<option value="'.$rkota['IDKOTA'].'"'.$sel.'>'.$rkota['NAMAKOTA'].'</option>';
                          }
                        endif;
                   $output.='</select>
                    
                </div>		
                
            </div>	
            <div class="row match-height pt-1 ">
                <div class="col-6 col-md-6">
                
                    <select name="selkecamatan" id="selkecamatan" class="select2-size-sm form-control form-control-sm" 
                    title="[Pilih Kecamatan]" style="width:100%;">
                          <option value="0">-</option>';
                          if (trim($idkec)!=='') :
                            $qkec = $this->mapp->qkecamatan_x_kota($idkota);
                            foreach ($qkec->getResult('array') as $rkec) {
                              $sel = (@$idkec==$rkec['IDKECAMATAN'])?' selected':'';
                              $output.='<option value="'.$rkec['IDKECAMATAN'].'"'.$sel.'>'.$rkec['NAMAKECAMATAN'].'</option>';
                            }
                         endif;
                      $output.='</select>
                   
                </div>	
                <div class="col-6 col-md-6">
                    
                        <select name="selkelurahan" id="selkelurahan" class="select2-size-sm form-control form-control-sm"
                        title="[Pilih Desa/Kelurahan]" style="width:100%;">
                             <option value="0">-</option>';
                            if (trim($idkelurahan)!=='') :
                             $qkel = $this->mapp->qkelurahan_x_kecamatan($idkec);
                             foreach ($qkel->getResult('array') as $rkel) {
                               $sel = (@$idkelurahan==$rkel['IDKELURAHAN'])?' selected':'';
                               $output.='<option value="'.$rkel['IDKELURAHAN'].'"'.$sel.'>'.$rkel['NAMAKELURAHAN'].'</option>';
                             }
                            endif;
                       $output.='</select>
                   
                </div>	
                
            </div>	
           
        </div>
        <div class="col-6 col-md-6">
        <div class="card-header bg-primary bg-lighten-4 border-bottom text-bold-600"><i class="fa fa-address-card"></i> Alamat / Domisili &nbsp; &nbsp;<span class="pl-4">';
        
        $array1 = ['Sama dengan ID'=>'1'];
        $output.=checkbox_('selcek_domisili','',$array1,''); 
        $output.='</span></div>';
        
        $output.='<div class="row match-height pt-1">
                <div class="col-12 col-md-12">
                ' . text_('txtalamat1', @$alamat1, '100', '','[Alamat]') . '
                </div>		
            </div>	
            <div class="row match-height pt-1">
                <div class="col-4 col-md-4">
                ' . text_('txtrt1', @$rt1, '5', '','[RT]') . '
                </div>	
                <div class="col-4 col-md-4">
                ' . text_('txtrw1', @$rw1, '5', '','[RW]') . '
                </div>		
                <div class="col-4 col-md-4">
                ' . text_('txtkodepos1', @$kodepos1, '10', '','[Kode Pos]') . '
                </div>	
            </div>	
            <div class="row match-height pt-1 ">
                <div class="col-6 col-md-6">
                <select name="selprovinsi1" id="selprovinsi1" class="select2-size-sm form-control form-control-sm" 
                title="[Pilih Provinsi]" style="width:100%;">
                <option value="">[Pilih Provinsi]</option>';
               $qprov = $this->mapp->qprovinsi(0);
               foreach ($qprov->getResult('array') as $rprov) {
                $sel = ($rprov['IDPROVINSI']==@$idprov1)?' selected':''; 
                 $output.='<option value="'.$rprov['IDPROVINSI'].'" '.$sel.'>'.$rprov['NAMAPROVINSI'].'</option>';
               }
              
                 $output.='</select>';
                 $output.='<input value="'. ($this->request->getGet('KOTA1') ?? '') . '" type="hidden" name="KOTAHIDDEN1" id="KOTAHIDDEN1" >';
                 $output.='<input value="'. ($this->request->getGet('KECAMATAN1') ?? '') . '" type="hidden" name="KECAMATANHIDDEN1" id="KECAMATANHIDDEN1" >';
                 $output.='<input value="'. ($this->request->getGet('KELURAHAN1') ?? '') . '" type="hidden" name="KELURAHANHIDDEN1" id="KELURAHANHIDDEN1" >';

                $output.='</div>	
                <div class="col-6 col-md-6">
                 
                        <select name="selkota1" id="selkota1" class="select2-size-sm form-control form-control-sm" 
                        title="[Pilih Kab/Kota]" style="width:100%;">
                            <option value="0">-</option>';
                             if (trim($idkota1)!=='') :
                                $qkota = $this->mapp->qkota_x_propinsi(@$idprov1);
                              foreach ($qkota->getResult('array') as $rkota) {
                                    $sel = (@$idkota1==$rkota['IDKOTA'])?' selected':'';
                                    $output.='<option value="'.$rkota['IDKOTA'].'"'.$sel.'>'.$rkota['NAMAKOTA'].'</option>';
                             }
                             endif;
                          $output.='</select>
                  
                </div>		
                
            </div>	
            <div class="row match-height pt-1 ">
                <div class="col-6 col-md-6">
                  
                        <select name="selkecamatan1" id="selkecamatan1" class="select2-size-sm form-control form-control-sm" 
                    title="[Pilih Kecamatan]" style="width:100%;">
                          <option value="0">-</option>';
                           if (trim($idkec1)!=='') :
                            $qkec = $this->mapp->qkecamatan_x_kota($idkota1);
                            foreach ($qkec->getResult('array') as $rkec) {
                              $sel = (@$idkec1==$rkec['IDKECAMATAN'])?' selected':'';
                              $output.='<option value="'.$rkec['IDKECAMATAN'].'"'.$sel.'>'.$rkec['NAMAKECAMATAN'].'</option>';
                            }
                         endif;
                           $output.='</select>
                    
                </div>	
                <div class="col-6 col-md-6">
                   
                        <select name="selkelurahan1" id="selkelurahan1" class="select2-size-sm form-control form-control-sm"
                        title="[Pilih Desa/Kelurahan]" style="width:100%;">
                         <option value="0">-</option>';
                          if (trim($idkelurahan1)!=='') :
                            $qkel = $this->mapp->qkelurahan_x_kecamatan($idkec1);
                            foreach ($qkel->getResult('array') as $rkel) {
                              $sel = (@$idkelurahan1==$rkel['IDKELURAHAN'])?' selected':'';
                              $output.='<option value="'.$rkel['IDKELURAHAN'].'"'.$sel.'>'.$rkel['NAMAKELURAHAN'].'</option>';
                            }
                           endif;
                           $output.='</select>
                   
                </div>	
                
            </div>	
           
        </div>
    </div>	  
  <div class="border-bottom col-12">&nbsp;</div>
    <div class="row match-height pt-1">
        
        <div class="col-lg-6 col-md-">
        ' . $this->simrs->dep_treeview($addwhere = '', @$deptid) . '	
        </div>
        <div class="col-lg-3 col-md-3">';
        $output .= '<select name="seljob" id="seljob" class="select2 required form-control form-control-sm" style=" width:100%;" title="[Pilih Job]">';
        $output .= '<option value="">[Pilih Job]</option>';
        $qjob = $this->mapp->qjobs(0);
        foreach ($qjob->getResult('array') as $rj) {
            $sel = ($rj['ID'] == @$jobid) ? ' selected' : '';
            $output .= '<option value="' . $rj['ID'] . '"' . $sel . '>' . $rj['JOBTITLE'] . '</option>';
        }
        $output .= '</select>';
        $output.='</div>
        <div class="col-lg-3 col-md-3">';
        $output .= '<select name="selprofesi" id="selprofesi" class="select2 required form-control form-control-sm" 
        style="width:100%;" title="[Pilih Profesi]">';
        $output .= '<option value="">[Pilih Profesi]</option>';
        $qpro = $this->mapp->qprofesi(0);
        foreach ($qpro->getResult('array') as $rpro) {
            $sel = ($rpro['ID'] == @$profesi_id) ? ' selected' : '';
            $output .= '<option value="' . $rpro['ID'] . '"' . $sel . '>' . $rpro['NAME'] . '</option>';
        }
        $output .= '</select>';
        $output .= '</div>
    </div>
    
    <div class="row match-height pt-1">
        <div class="col-lg-3 col-md-3">
        ' . text_('txtphone_home', @$phone_home, '20', '','[Telp Rumah]') . '
        
        </div>
        <div class="col-lg-3 col-md-3">
        ' . text_('txtmobile', @$mobile_phone, '20', 'required','[Telp Mobile/HP]') . '
          </div>
          <div class="col-lg-3 col-md-3">
          ' . text_('txtphone_office', @$phone_office, '20', '','[Telp Kantor]') . '
          </div>
          <div class="col-lg-3 col-md-3">
          ' . text_('txtemail', @$email, '100', '','[Email]') . '	
          
          </div>
          
    </div>
    <div class="row match-height pt-1">
        <div class="col-lg-4 col-md-4">
        <fieldset class="form-group">
        <label for="txtphoto">Photo';
            if (trim(@$photo) !== '') {
                  $output .= '<img src="' . UPLOAD_URL . 'images/photo_profile/' . @$photo . '" class="img" width="80"><br>';
            }
        $output .= '</label> <div class="input-group">
        ' . text_('txtphoto', @$photo, '120', '') . '	
      <div class="input-group-append">
          <a class="btn btn-info btn-sm"  id="browse_photo" type="button" >Pilih Gambar</a>
      </div>
          </div>	  
          </fieldset>
        
          </div>
          <div class="col-lg-4 col-md-4">
          <label for="txtparaf">Paraf';
          if (trim(@$paraf) !== '') {
            $output .= '<img src="' . UPLOAD_URL . 'images/paraf/' . @$paraf . '" class="img" width="80"><br>';
          }
          $output .= '</label>  		<div class="input-group">
                                          ' . text_('txtparaf', @$paraf, '120', '') . '	
                                        <div class="input-group-append">
                                            <a class="btn btn-info btn-sm"  id="browse_paraf" type="button" >Pilih Gambar</a>
                                        </div>
                                    </div>	  
                                    </fieldset>
        
          </div>
        <div class="col-lg-4 col-md-4">
        <label for="txtttd">Tanda Tangan';
        if (trim(@$ttd) !== '') {
          $output .= '<img src="' . UPLOAD_URL . 'images/ttd/' . @$ttd . '" class="img" width="80"><br>';
        }
        $output .= '</label>  		<div class="input-group">
                                        ' . text_('txtttd', @$ttd, '120', '') . '	
                                      <div class="input-group-append">
                                          <a class="btn btn-info btn-sm"  id="browse_ttd" type="button" >Pilih Gambar</a>
                                      </div>
                                  </div>	  
                                  </fieldset>
                                  
         </div>
          <div class="col-lg-3 col-md-3">
            
          </div>
      </div>';
       if (@$id != '') {
         
      $output.='<div class="row match-height pt-1">
        <div class="col-4">  <div align="right" >'.btn_custom_small('btnwebcam','Photo Webcam','btn-sm btn-info','<i class="fa fa-camera"></i>').'</div></div>
        <div class="col-4">  <div align="right" class="pt-2">'.btn_custom_small('btnparaf','Ambil Paraf','btn-sm btn-info','<i class="fa fa-signature"></i>').'</div></div>
        <div class="col-4"><div align="right" class="pt-2">'.btn_custom_small('btnttd','Ambil Tanda Tangan','btn-sm btn-info','<i class="fa fa-signature"></i>').'</div></div>
      </div>';  
       }
      $output.= '<div class="pt-2"> &nbsp; <input id="save_edit" type="submit" class="btn btn-md btn-primary" name="save_edit" value="Simpan & Edit"> &nbsp; ' . btn_submit() . '    </div>
    </div>';
    echo $output;
    ?>
    </form>
    <script>
  $(document).ready( function () {
    $('#myform1_personal').validate({
				/*onkeyup:false,*/
			//  rules: {
			// <?php if (!$this->request->getVar('mod')) : ?>
			// 	txtnip: {
			// 	required:true,
			// 	minlength:6,
			// 	maxlength:100,
			//    remote: { url:"<?=base_url('hrdkepegawaian/user_check') ?>"}
			//   },
			// <?php endif; ?>
					  
			//   }, //end rules
		 
			//  messages: {
				
			//   },
			 
       errorElement: 'span',
		   errorPlacement: function (error, element) {
			 error.addClass('invalid-feedback');
			 element.closest('.form-group').append(error);
			 
		   },
		   highlight: function (element, errorClass, validClass) {
			 $(element).addClass('is-invalid');
			
		   },
		   unhighlight: function (element, errorClass, validClass) {
			 $(element).removeClass('is-invalid');
       }
		 	   });
        $(".select2, .select2-size-sm").select2({
          width: '100%'
        }).on('change', function() {
          $(this).valid();
        });
       $('#btn-reset').click(function(){ 
          $('#myform1')[0].reset();
          otable.draw();  
          $("#selprovinsi").val(null).trigger("change");
          $("#selkecamatan").val(null).trigger("change");  
      });

    $("#browse_photo").on('click', function(){
      var URL = '<?=base_url()?>filemanager/filemanager/dialog.php?type=1&field_id=txtphoto&popup=1&fldr=images/photo_profile';
      popUp(URL);
    });

    $("#browse_paraf").on('click', function(){
      var URL = '<?=base_url()?>filemanager/filemanager/dialog.php?type=1&field_id=txtparaf&popup=1&fldr=images/paraf';
      popUp(URL);
    });

    $("#browse_ttd").on('click', function(){
      var URL = '<?=base_url()?>filemanager/filemanager/dialog.php?type=1&field_id=txtttd&popup=1&fldr=images/ttd';
      popUp(URL);
    });

   

    $('#data tbody').on('click', 'a#detail', function (event) {
     event.preventDefault();
     var kode = $(this).attr('kode');
     open_modal('Data Pegawai','<?=base_url()?>hrdkepegawaian/users_detail/'+kode,'<img src="<?=IMG_URL?>ajax-loader1.gif">');
   
    })


    $( "#txttgl_lahir" ).datepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "-85:+0",
            dateFormat: "dd-mm-yy",
            timeFormat: "HH:mm"
    });

    $("#selcek_domisili").on('change',function(){
    var cekdom = $(this).is(':checked');
    if (cekdom==true) {
      $('#txtalamat1').val($('#txtalamat').val());
      $('#txtrt1').val($('#txtrt').val());
      $('#txtrw1').val($('#txtrw').val());
      $('#txtkodepos1').val($('#txtkodepos').val());
      $("#selprovinsi1").val($("#selprovinsi").val()).trigger('change');
      $("#KOTAHIDDEN1").val($("#KOTAHIDDEN").val());
      $("select#selkota1").val($("#selkota").val()).trigger('change');
      $("#KECAMATANHIDDEN1").val($("#KECAMATANHIDDEN").val());
      $("#KELURAHANHIDDEN1").val($("#KELURAHANHIDDEN").val());
      $("#selkecamatan1").val($("#selkecamatan").val()).trigger('change');
      $("#selkelurahan1").val($("#selkelurahan").val()).trigger('change');
      
    } else {
      $('#txtalamat1').val('');
      $('#txtrt1').val('');
      $('#txtrw1').val('');
      $('#txtkodepos1').val('');
      $("#selprovinsi1").val('');
      $("#KOTAHIDDEN1").val('');
      $("#KECAMATANHIDDEN1").val('');
    }  

  });  

  $("#selprovinsi").on('change',function(){  
        var selectValues = $("#selprovinsi").val();
        var kotaHidden = $("#KOTAHIDDEN").val();
        var kecHidden = $("#KECAMATANHIDDEN").val();
        /*var kelHidden = $("#KELURAHANHIDDEN").val();*/
        var posting = $.post('<?=base_url()?>ajaxload/get_kota',{kdprov:selectValues,kotaHidden:kotaHidden,load_kota:'true'});
        posting.done(function(data){
          $('select#selkota').html(data);
          $('select#selkota').val(kotaHidden).trigger('change');
          //$('select#selkota').trigger('change');
          $('select#selkecamatan').html('<option value="">[Pilih Kecamatan]</option>');
          $('select#selkelurahan').html('<option value="">[Pilih Kelurahan]</option>');

        });
  });

  $("#selkota").on('change',function(){  
        var selectValues = $("#selkota").val();
        var kotaHidden = $("#KOTAHIDDEN").val();
        var kecHidden = $("#KECAMATANHIDDEN").val();
     
        var posting = $.post('<?=base_url()?>ajaxload/get_kecamatan',{kdkota:selectValues, kotaHidden:kotaHidden, kecHidden:kecHidden,load_kecamatan:'true'});
        posting.done(function(data){
          $('select#selkecamatan').html('<option value="">[Pilih Kecamatan]</option>');
          $('select#selkelurahan').html('<option value="">[Pilih Kelurahan]</option>');
          $('select#selkecamatan').html(data);
          $('select#selkecamatan').val(kecHidden).trigger('change');
         
         

        });
  });

  $("#selkecamatan").on('change',function(){  
        var selectValues = $("#selkecamatan").val();
        var kecHidden = $("#KECAMATANHIDDEN").val();
        var kelHidden = $("#KELURAHANHIDDEN").val();
        var posting = $.post('<?=base_url()?>ajaxload/get_kelurahan',{kdkec:selectValues, kecHidden:kecHidden, kelHidden:kelHidden,load_kelurahan:'true'});
        posting.done(function(data){
          $('select#selkelurahan').html('<option value="">[Pilih Kelurahan]</option>');
          $('select#selkelurahan').html(data);
          $('select#selkelurahan').val(kelHidden).trigger('change');
         

        });
  });


  $("#selprovinsi1").on('change',function(){  
        var selectValues = $("#selprovinsi1").val();
        var kotaHidden = $("#KOTAHIDDEN1").val();
        var kecHidden = $("#KECAMATANHIDDEN1").val();
        /*var kelHidden = $("#KELURAHANHIDDEN").val();*/
        var posting = $.post('<?=base_url()?>ajaxload/get_kota',{kdprov:selectValues,kotaHidden:kotaHidden,load_kota:'true'});
        posting.done(function(data){
          $('select#selkota1').html(data);
          $('select#selkota1').val(kotaHidden).trigger('change');
          //$('select#selkota').trigger('change');
          $('select#selkecamatan1').html('<option value="">[Pilih Kecamatan]</option>');
          $('select#selkelurahan1').html('<option value="">[Pilih Kelurahan]</option>');
          
            if  ($("#selcek_domisili").is(':checked')){
           
  
      $("#KOTAHIDDEN1").val($("#KOTAHIDDEN").val());
      $("select#selkota1").val($("#selkota").val()).trigger('change');
      // $("#KECAMATANHIDDEN1").val($("#KECAMATANHIDDEN").val());
      // $("#KELURAHANHIDDEN1").val($("#KELURAHANHIDDEN").val());
      // $("select#selkecamatan1").val($("#selkecamatan").val()).trigger('change');
      // $("select#selkelurahan1").val($("#selkelurahan").val()).trigger('change');
      //       
       }

        });
  });

  $("#selkota1").on('change',function(){  
        var selectValues = $("#selkota1").val();
        var kotaHidden = $("#KOTAHIDDEN1").val();
        var kecHidden = $("#KECAMATANHIDDEN1").val();
     
        var posting = $.post('<?=base_url()?>ajaxload/get_kecamatan',{kdkota:selectValues, kotaHidden:kotaHidden, kecHidden:kecHidden,load_kecamatan:'true'});
        posting.done(function(data){
          $('select#selkecamatan1').html('<option value="">[Pilih Kecamatan]</option>');
          $('select#selkelurahan1').html('<option value="">[Pilih Kelurahan]</option>');
          $('select#selkecamatan1').html(data);
          $('select#selkecamatan1').val(kecHidden).trigger('change');
         
          if  ($("#selcek_domisili").is(':checked')){
           
            $("#KECAMATANHIDDEN1").val($("#KECAMATANHIDDEN").val());
            $("select#selkecamatan1").val($("#selkecamatan").val()).trigger('change');
          }

          });
  });

  $("#selkecamatan1").on('change',function(){  
        var selectValues = $("#selkecamatan1").val();
        var kecHidden = $("#KECAMATANHIDDEN1").val();
        var kelHidden = $("#KELURAHANHIDDEN1").val();
        var posting = $.post('<?=base_url()?>ajaxload/get_kelurahan',{kdkec:selectValues, kecHidden:kecHidden, kelHidden:kelHidden,load_kelurahan:'true'});
        posting.done(function(data){
          $('select#selkelurahan1').html('<option value="">[Pilih Kelurahan]</option>');
          $('select#selkelurahan1').html(data);
          $('select#selkelurahan1').val(kelHidden).trigger('change');

          if  ($("#selcek_domisili").is(':checked')){
           
           $("#KELURAHANHIDDEN1").val($("#KELURAHANHIDDEN").val());
          $("select#selkelurahan1").val($("#selkelurahan").val()).trigger('change');
         

            }
         

        });
  });

  $("#btnwebcam,#btnttd,#btnparaf").on('click',function(){  
    var idpegawai = $("input#txtID").val();
    open_modal('Upload Foto, TTD dan Paraf Pegawai','<?=base_url()?>hrdkepegawaian/cam_pegawai?id='+idpegawai,'<img src="<?=IMG_URL?>ajax-loader1.gif">');

  });
}); 
</script>