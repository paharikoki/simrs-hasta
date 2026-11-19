<div class="card card-outline card-warning">
    <div class="card-header">
      <h3 class="card-title">Penanggung Jawab</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <div class="form-group row">
        
        <div class="col-sm-12">
        
            <label class="checkbox-inline font-weight-normal"><input type="checkbox" name="pasien_is_pj" id="pasien_is_pj" value="1" class="simple"> PJ adalah Pasien Sendiri</label>
        </div>
        
      </div>
      <div class="form-group row">
        <label class="col-sm-3 col-form-label font-weight-normal">Nama PJ</label>
        <div class="col-sm-9">
          <?php
          echo text_('txtnama_pj','','100','','[Nama Penanggung Jawab]');
          ?>
        </div>
        
      </div>
    
      
      <div class="form-group row">
        <label class="col-sm-3 col-form-label font-weight-normal">Hubungan dengan Pasien</label>
        <div class="col-sm-9">
        <?php
        echo $this->simrs->hubungan_dengan_pasien('','','selhubungan_pj');
        ?>
            
        </div>
        
      </div>
      <div class="form-group row">
        <label class="col-sm-3 col-form-label font-weight-normal">Alamat PJ</label>
        <div class="col-sm-9">
          <?php
          echo text_('txtalamat_pj','','100','','[Alamat Penanggung Jawab]') 
          ?>
        </div>
        
      </div>
      <div class="form-group row">
        <label class="col-sm-3 col-form-label font-weight-normal">No. HP</label>
        <div class="col-sm-9">
          <?php
          echo text_number('txthp_pj','','100','','[No. HP]') 
          ?>
        </div>
        
      </div>
 
  </div>
</div>