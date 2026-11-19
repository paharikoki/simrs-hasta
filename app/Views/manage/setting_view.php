<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
$this->request = \Config\Services::request();
?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Data</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
            <?php
                      if(session()->getFlashdata('msg')):
                        echo '<div class="alert alert-success">'.session()->getFlashdata('msg').'</div>';
                      endif;
                     
		        ?>
            <form role="form" name="myform" id="myform" action="<?=base_url('manage/appsetting_save')?>" method="post">
            <div align="right"> <?php echo btn_submit();?></div> <br>
              <div class="row">
                <div class="col-xl-6 col-lg-6 col-12">
                  
                      <fieldset class="form-group">
                        <label for="txttitle">Nama Klinik</label>
                          <?php echo text_('txttitle',METATITLE,'100','required'); 
                          echo hidden_('txtID',ID);
                          ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtalamat">Alamat Klinik</label>
                          <?php 
                            echo text_('txtalamat',CONTACT_ADDRESS,'250','required'); 
                          ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtcontact_name">Contact Name</label>
                          <?php echo text_('txtcontact_name',CONTACT_NAME,'100','required'); ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtcontact_email">Contact Email</label>
                          <?php echo text_('txtcontact_email',CONTACT_EMAIL,'100','required'); ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtcontact_phone">Contact Phone</label>
                          <?php echo text_('txtcontact_phone',CONTACT_PHONE,'100','required'); ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtcontact_fax">Faximile</label>
                          <?php echo text_('txtcontact_fax',CONTACT_FAX,'100',''); ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtalamat_web">Alamat Web</label>
                          <?php echo text_('txtalamat_web',WEBSITE,'200',''); ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtkode_rs">Kode RS Online ( Kemkes )</label>
                          <?php echo text_('txtkode_rs',KODE_RS,'10',''); ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtkode_bpjs">Kode BPJS</label>
                          <?php echo text_('txtkode_bpjs',KODE_BPJS,'10',''); ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtkeyword">Keyword</label>
                          <?php echo text_('txtkeyword',METAKEYWORD,'100','required'); ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtdesc">Description</label>
                          <?php echo textarea_('txtdesc',METADESC,'100','required'); ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtfooter">Footer</label>
                          <?php echo text_('txtfooter',FOOTER,'100','required'); ?>
                       </fieldset>
                     
                  </div>
                <div class="col-xl-6 col-lg-6 col-12">
                 
                      <fieldset class="form-group">
                        <label for="txtlogo">Brand Logo</label>
                            <img src="<?=UPLOAD_URL?>images/logo/<?=LOGO_BESAR?>" width="100">
                             <div class="input-group">
                                <?php echo text_('txtlogo',LOGO_BESAR,'100','required'); ?>
                               <div class="input-group-append">
                                  <button class="btn btn-info btn-sm"  name="browse_logo" id="browse_logo" type="button" >Pick Image</button>
                              </div>
                             </div>
                             Best Size in width = 200 px, height = 100 px  
                            
                      </fieldset>  
                      
                      <fieldset class="form-group">
                        <label for="txtlogo_small">Small Logo</label>
                        <img src="<?=UPLOAD_URL?>images/logo/<?=LOGO_KECIL?>" width="32">
                        <div class="input-group">
                            <?php echo text_('txtlogo_small',LOGO_KECIL,'100','required'); ?>
                            <div class="input-group-append">
                                  <button class="btn btn-info btn-sm"  name="browse_image1" id="browse_image1" type="button" >Pick Image</button>
                              </div>
                        </div>
                            Best Size in width = 32 px, height = 32 px  
                      </fieldset> 

                      <fieldset class="form-group">
                        <label for="txticon">Fav Icon</label>
                        <img src="<?=UPLOAD_URL?>images/ico/<?=LOGO_ICON?>" width="16">
                          <div class="input-group">
                            <?php echo text_('txticon',LOGO_ICON,'100','required'); ?>
                            <div class="input-group-append">
                            <button class="btn btn-info btn-sm"  name="browse_image2" id="browse_image2" type="button" >Pick Image</button>
                            </div>  
                          </div>
                            Best Size in width = 32 px, height = 32 px  
                      </fieldset> 
                      <fieldset class="form-group">
                        <label for="txticon">Background</label>
                        <img src="<?=UPLOAD_URL?>images/logo/<?=BGROUND?>" width="100">
                          <div class="input-group">
                            <?php echo text_('txtbg',BGROUND,'100','required'); ?>
                            <div class="input-group-append">
                            <button class="btn btn-info btn-sm"  name="browse_image3" id="browse_image3" type="button" >Pick Image</button>
                            </div>  
                          </div>
                            Best Size in width = 1200 px, height = 900 px  
                      </fieldset> 
                      <fieldset class="form-group">
                        <label for="txtga">Google Analytics Code</label>
                          <?php echo textarea_('txtga',GA_CODE,'100',''); ?>            
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtlink_android">Link App Android</label>
                          <?php echo text_('txtlink_android',LINK_ANDROID,'150',''); ?>
                       </fieldset>
                       <fieldset class="form-group">
                        <label for="txtlink_ios">Link App IOS</label>
                          <?php echo text_('txtlink_ios',LINK_IOS,'150',''); ?>
                       </fieldset>
                    </div>
                  
              </div>
            <div class="card-footer">
              <?php echo btn_submit();?>
            </div>
            </form>  
            </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link rel="stylesheet" href="<?=PLUGIN_URL?>jquery-treegrid/jquery.treegrid.css">
<script type="text/javascript" src="<?=PLUGIN_URL?>jquery-treegrid/jquery.treegrid.min.js"></script>
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
   $("#browse_logo").on('click', function(){
      var URL = '<?=base_url()?>filemanager/filemanager/dialog.php?type=1&field_id=txtlogo&popup=1&fldr=images/logo';
      popUp(URL);
    });
    $("#browse_image1").on('click', function(){
      var URL = '<?=base_url()?>filemanager/filemanager/dialog.php?type=1&field_id=txtlogo_small&popup=1&fldr=images/logo';
      popUp(URL);
    });

    $("#browse_image2").on('click', function(){
      var URL = '<?=base_url()?>filemanager/filemanager/dialog.php?type=0&field_id=txticon&popup=1&fldr=images/ico';
      popUp(URL);
    });

    $("#browse_image3").on('click', function(){
      var URL = '<?=base_url()?>filemanager/filemanager/dialog.php?type=0&field_id=txtbg&popup=1&fldr=images/logo';
      popUp(URL);
    });
   
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>