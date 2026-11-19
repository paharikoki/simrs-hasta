<!-- s : cara bayar -->
<div class="row">
  <div class="col-md-6">
    <div class="card card-lightblue">
        <div class="card-header bg-lightblue disabled">
          <h3 class="card-title"><i class="fas fa-shield-alt"></i> Cara Bayar & Penjamin</h3>
          <?=card_element()?>
        </div>
        <div class="card-body">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label font-weight-normal">Cara Bayar</label>
            <div class="col-sm-8">
              <?php
              echo $this->simrs->penjamin($row[0]['IDCARABAYAR'],1);
              ?>
            </div>
          </div>
          <div id="non_umum">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label font-weight-normal">No Peserta</label>
            <div class="col-sm-7">
              <?php
              echo  text_satuan('txtno_peserta',@$row[0]['NOKARTU'],'50','','[No Peserta / Kartu]','<i class="fas fa-id-card"></i>');
              ?>
                <span class="invalid-feedback" style="display:none;margin-top:-2px;"></span>
            </div>
            <div class="col-sm-2" id="cari_no_asuransi">
            
              <button class="btn btn-info btn-sm" type="button" id="btncari_no_asuransi"><i class="fas fa-search"></i> Cari</button>
                
            </div>
          </div>
            <div class="form-group row">
            <label class="col-sm-3 col-form-label font-weight-normal">No SEP</label>
            <div class="col-sm-7">
              <?php
              echo  text_satuan('txtno_sep',@$row[0]['NO_SEP'],'50','','[No SEP]','<i class="fas fa-id-card"></i>');
              ?>
                <span class="invalid-feedback" style="display:none;margin-top:-2px;"></span>
            </div>
           
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label font-weight-normal">COB</label>
            <div class="col-sm-8">
              <?php
              echo radio_ya_tidak_1('selcob',$row[0]['COB'] ?? 0,'1');
              ?>
            </div>
          </div>
          <div id="cob">
            <div class="form-group row">
            
              <div class="col-sm-6">
              <label for="" class="font-weight-normal">Penjamin COB</label>
                <?php
                  echo  $this->simrs->penjamin_cob(@$row[0]['COB_CARABAYAR_1']);
                ?>
              </div>
              <div class="col-sm-6">
              <label for="" class="font-weight-normal">No Peserta</label>
                <?php
                echo  text_satuan('txtcob_no_peserta_1',@$row[0]['COB_NOKARTU_1'],'50','','[No Peserta / Kartu]','<i class="fas fa-id-card"></i>');
                echo   add_error_css_group();
                ?>
            
              </div>
            </div>
          
          </div>
          </div>
        </div>  
    </div>
  </div>

  <div class="col-md-6">
    <div class="card card-lightblue">
      <div class="card-header bg-lightblue disabled">
        <h3 class="card-title"><i class="fas fa-link"></i> Rujukan</h3>
        <?=card_element()?>
      </div>
        <div class="card-body">
          <div class="form-group row">
              <label class="col-sm-3 col-form-label font-weight-normal">Rujukan</label>
              <div class="col-sm-9">
                <?php
                  $array_item = jenis_rujukan();
                  echo radio_keyval_simple('selrujukan',@$row[0]['KDRUJUK'] ?? 99,$array_item,'');
                  //echo  radio_with_text('rujukan','1',$array_item,'');
                ?>
              </div>
          </div>
          <div id="detail_rujukan">
            <div class=" form-group row" id="no_kontrol">
                <label class="col-sm-3 col-form-label font-weight-normal">No. Kontrol</label>
                <div class="col-sm-4">
              
                  <?php
                  echo text_button('txtno_kontrol',@$row[0]['NO_KONTROL'] ?? '','50','','[Nomor Kontrol]','btncari_no_kontrol','<i class="fa fa-search"> Cari </i>');
                 ?>
              
                </div>
                 <label class="col-sm-2 col-form-label font-weight-normal text-right">Tgl. Kontrol</label>
                <div class="col-sm-3">
              
                
                <?php echo text_date('txttgl_kontrol',date_empty_1970(dateformatindo(@$row[0]['TGL_KONTROL_JKN'],71)), '10','','[Tanggal Kontrol]'); ?>
                
              
                </div>
              
            </div>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label font-weight-normal" id="label_rujukan">Rujukan Dari</label>
              <div class="col-sm-9">
              <?php
                  echo text_button('txtnama_ppk_perujuk',@$row[0]['NAMA_PPK_RUJUK'],'100','','[Nama PPK]','btncari_ppk','<i class="fa fa-search"> Cari </i>');
              ?>
            
              </div>
            </div>
            <div class="form-group row">  
              <div class="col-6">
                    <div class="form-group">
                        <label class="font-weight-normal" title="Tanggal Rujukan">Tanggal Rujukan</label>
                      
                        <?php echo text_date('txttgl_rujukan',date_empty_1970(dateformatindo($row[0]['TGLRUJUK'],71)), '10','','[Tanggal Rujukan]'); ?>
                    </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label class="font-weight-normal" title="Nomor Rujukan">Nomor Rujukan</label>
                  <?php
                      //echo  text_('txtno_rujukan','','50','','[Nomor Rujukan]');
                      echo text_button('txtno_rujukan',@$row[0]['NORUJUK'],'20',' text-uppercase','[Nomor Rujukan]','btncari_no_rujukan','<i class="fa fa-search"> Cari </i>');
                  ?>
                </div>
              </div>
            </div>
            <div class="form-group row">  
              <div class="col-6">
                <div class="form-group">
                  <label class="font-weight-normal" title="Kode PPK">Kode PPK</label>
                  <?php
                      echo  text_('txtkode_ppk',@$row[0]['KODE_PPK_RUJUK'],'100','','[Kode PPK]');
                  ?>
                </div>
              </div>
              <div class="col-6">
              <div class="form-group">
                  <label class="font-weight-normal" title="Diagnosa Awal">Diagnosa Awal</label>
                  <?php
                      echo  text_('txtdiag_awal',@$row[0]['ICD_AWAL'],'200','','[Diagnosa Awal]');
                      echo hidden_('txtkelompok_peserta',@$row[0]['KELOMPOK_PESERTA']);
                      echo hidden_('txtprb',@$row[0]['PASIEN_RB']);
                  ?>
                </div>
                </div>
            </div>
          
            <div class="form-group row">
              <div class="col-6">
                <div class="form-group">                    
                  <label class="font-weight-normal">Kunjungan</label>
                    <?php echo select_keyval('selkunjungan',@$row[0]['KUNJUNGAN_JKN'],$this->bpjshelper->kunjungan(),'','Kunjungan'); ?>
                  </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label class="font-weight-normal">Procedure</label>
                    <?php echo select_keyval('selprocedure',@$row[0]['PROCEDURE_JKN'],$this->bpjshelper->procedure(),'','Prosedure'); ?>
                </div>
                </div>
            </div>
            <div class="form-group row">
              <div class="col-6">
                <div class="form-group">                    
                  <label class="font-weight-normal">Asesmen</label>
                   <?php echo select_keyval('selasesmen',@$row[0]['ASESMEN_JKN'],$this->bpjshelper->asesmen(),'','Asesmen'); ?>
                  </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label class="font-weight-normal mr-2">Katarak</label>
                       <?php echo checkbox_('selkatarak', @$row[0]['KATARAK_JKN'] ?? 0, ['Ya' => '1'], ''); ?>
                </div>
                </div>
            </div>   
                              
                            
          </div>  
        </div>
                                      
                                    
    </div>
  </div> 
</div>

<!-- e : cara bayar -->