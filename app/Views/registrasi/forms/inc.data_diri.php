<!-- s : identitas pasien -->
<div class="row">
  <div class="col-md-6">
    <div class="card card-lightblue">
      <div class="card-header bg-lightblue">
        <h3 class="card-title"><i class="fa fa-user-md"></i> Identitas Pasien</h3>
        <?=card_element()?>
      </div>
      <div class="card-body">
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Nama Pasien</label>
          <div class="col-sm-6">
            <?php
            echo text_('txtnama','','255','required','[Nama Lengkap Pasien]') 
            ?>
          </div>
          <div class="col-sm-3">
            <?php
            $array_item = jenis_title();
            echo select_('seltitle','',$array_item,'required','Title');
            ?>
                </div>
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Tempat, Tgl Lahir</label>
          <div class="col-sm-5">
            <?php
            echo text_('txttempat_lahir','','100','required','[Tempat Lahir]') 
            ?>
        
          </div>
          <div class="col-sm-4">
            <?php
            
            echo text_date('txttgl_lahir','','10','required','dd-mm-yyyy');
            echo   add_error_css_group();
            ?>
            
          </div>
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Umur</label>
          <div class="col-sm-6">
            <?php
            echo text_('txtumur','','100','required','[Umur]') 
            ?>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Jenis Kelamin</label>
          <div class="col-sm-6">
            <?php
            $array_item = jenis_kelamin();
            echo radio_keyval('selgender','',$array_item,'required');
            echo add_error_css_group();
            ?>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Warga Negara</label>
          <div class="col-sm-6">
            <?php
            $array_item = warganegara();
            echo radio_('selwn','WNI',$array_item,'required');
            ?>
          <?=text_('txtnegara','','100','','[Asal Negara WNA]')?> 
    
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Status Perkawinan</label>
          <div class="col-sm-3">
            <?php
              $array_item = status_perkawinan();
              echo select_keyval('selstatus_kawin','1',$array_item,'required','Status Perkawinan');
            ?>
          </div>
          <label class="col-sm-3 control-label font-weight-normal"><span id="nama_pasangan"></span></label>
          <div class="col-sm-3">
          <?=text_('txtnama_pasangan','','100','','[Nama Pasangan]')?>  
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Pendidikan</label>
          <div class="col-sm-9">
          <?php
              echo $this->simrs->pendidikan();
          ?>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Suku Bangsa</label>
          <div class="col-sm-9">
          <?php
              $array_item = suku();
              echo select_('selsuku','Jawa',$array_item,'select2 required','Suku');
            ?>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Bahasa Dipakai</label>
          <div class="col-sm-9">
          <?php
              $array_item = bahasa();
              echo select_('selbahasa','Indonesia Aktif',$array_item,'select2 required','Bahasa');
            ?>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Agama</label>
          <div class="col-sm-9">
          <?php
              $array_item = agama();
              echo select_keyval('selagama','1',$array_item,'required','Agama');
            ?>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Cacat Fisik</label>
          <div class="col-sm-9">
          <?php 
              $array_item  = cacat_fisik();
              echo select_keyval('selcacat','1',$array_item,'required','Cacat Fisik');
          
          ?>
          
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Pekerjaan</label>
          <div class="col-sm-9">
          <?php
              echo $this->simrs->pekerjaan('','selpekerjaan',1);
          ?>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Nama Ibu</label>
          <div class="col-sm-9">
            <?php
            echo text_('txtibu','','100','required','[Nama Ibu]') 
            ?>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Nama Ayah</label>
          <div class="col-sm-9">
            <?php
            echo text_('txtayah','','100','','[Nama Ayah]') 
            ?>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Pekerjaan Orang Tua</label>
          <div class="col-sm-9">
          
          <?php
              echo $this->simrs->pekerjaan('','selpekerjaan_ortu',1);
          ?>
          </div>
          
        </div>
      
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card card-lightblue ">
    <div class="card-header bg-lightblue">
        <h3 class="card-title">Alamat Pasien</h3>
        <?=card_element()?>
      </div>
      <div class="card-body">
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">No. KTP / NIK</label>
          <div class="col-sm-9">
            <?php
            echo text_('txtnik','','100','required','[No KTP / NIK]') 
            ?>
          </div>
          <!-- <div class="col-sm-2" id="cari_no_ktp">
            
            <button class="btn btn-info btn-sm" type="button" id="btncari_no_ktp"><i class="fas fa-search"></i> Cari</button>
              
          </div> -->
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Alamat Domisili</label>
          <div class="col-sm-8">
            <?php
            echo text_('txtalamat','','200','required','[Alamat Domisili Pasien]') 
            ?>
          </div>
          <div class="col-sm-1" id="btncopy_alamat">
            
            <button class="btn btn-default btn-sm" type="button" id="btncopy_alamat"><i class="fas fa-arrow-down"></i></button>
              
          </div> 
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Alamat KTP</label>
          <div class="col-sm-9">
            <?php
            echo text_('txtalamat_ktp','','200','required','[Alamat Sesuai KTP]') 
            ?>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Provinsi</label>
          <div class="col-sm-9">
              <select name="selprovinsi" id="selprovinsi" class="select2 form-control form-control-sm required">
                <option value="">[Pilih Provinsi]</option>
              
              <?php
              $qprov = $this->mapp->qprovinsi(0);
              foreach ($qprov->getResultArray() as $rprov) {
                echo '<option value="'.$rprov['IDPROVINSI'].'">'.$rprov['NAMAPROVINSI'].'</option>';
              }
              ?>
              </select>
                <input value="<?php if (isset($_GET['KOTA'])) { echo $_GET['KOTA']; } ?>" type="hidden" name="KOTAHIDDEN" id="KOTAHIDDEN" >
                <input value="<?php if (isset($_GET['KECAMATAN'])) { echo $_GET['KECAMATAN']; } ?>" type="hidden" name="KECAMATANHIDDEN" id="KECAMATANHIDDEN" >
                <input  value="<?php if (isset($_GET['KELURAHAN'])) { echo $_GET['KELURAHAN']; } ?>" type="hidden" name="KELURAHANHIDDEN" id="KELURAHANHIDDEN" >
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Kabupaten / Kota</label>
          <div class="col-sm-9">
          <div id="kotapilih">
            <select name="selkota" id="selkota" class="required select2 form-control form-control-sm">
                <option value="0">-</option>
            </select>
          </div>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Kecamatan</label>
          <div class="col-sm-9">
            <div id="kecamatanpilih"><select name="selkecamatan" id="selkecamatan" class="required select2 form-control form-control-sm">
                <option value="0">-</option>
            </select></div>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">Kelurahan</label>
          <div class="col-sm-9">
            <div id="kelurahanpilih"><select name="selkelurahan" id="selkelurahan" class="required select2 form-control form-control-sm">
                <option value="0">-</option>
            </select></div>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">No. HP</label>
          <div class="col-sm-9">
            <?php
            echo text_number('txtno_hp','','50','required','[No HP]') 
        
            ?>
          </div>
          
        </div>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-normal">No. Telp Lainnya</label>
          <div class="col-sm-9">
            <?php
            echo text_('txtno_telp','','100','','[No Telp Lainnya]') 
            ?>
          </div>
          
        </div>
      


      </div>
    </div>
    <?php
      include APPPATH.'Views/registrasi/forms/inc.data_pj.php';
    ?> 
  </div>

</div>
  <!-- e : identitas pasien -->