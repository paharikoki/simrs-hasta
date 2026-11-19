<a id="back-to-top" href="#" class="btn btn-primary back-to-top" role="button" aria-label="Scroll to top">
      <i class="fas fa-chevron-up"></i>
    </a>
<footer class="main-footer text-sm">
    <div class="float-right d-none d-sm-block">
      <b>Ver.</b> <?=APPVERSION?>
    </div>
     <strong><?=FOOTER?>
      <?php
      if (LINK_ANDROID !== '') {
        echo ' &nbsp; &nbsp; <a href="' . LINK_ANDROID . '" target="_blank" title="Donwload On Google Playstore"><img src="' . IMG_URL . 'logo_playstore.png" height="20"></a>';
      }
      if (LINK_IOS !== '') {
        echo '&nbsp; &nbsp; <a href="' . LINK_IOS . '" target="_blank" title="Donwload On Apple Appstore"><img src="' . IMG_URL . 'logo_ios.png" height="20"></a>';
      }
      ?>
    </strong>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- s: Modal -->
<div class="modal fade text-left" id="myModal" role="dialog" aria-labelledby="myModalLabel" data-keyboard="false" data-backdrop="static" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog modal-xl" style="max-width: 90%" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h4 class="modal-title"></h4>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                  </button>
                                </div>
                                <div class="modal-body">
                               
                               </div>
                                <div class="modal-footer">
                                  <!-- <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close</button> -->
                                
                                </div>
                              </div>
                            </div>
  </div>
<!-- e: Modal -->
<script src="<?=JS_URL?>adminlte.min.js"></script>
<script src="<?=PLUGIN_URL?>offline/offline.min.js" type="text/javascript"></script>
<script src="<?=PLUGIN_URL?>moment/moment.min.js"></script>    

<!-- DataTables  & Plugins -->
<script src="<?=PLUGIN_URL?>datatables/jquery.dataTables.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-select/js/dataTables.select.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-select/js/select.bootstrap4.min.js"></script>
<script src="<?=PLUGIN_URL?>jszip/jszip.min.js"></script>
<script src="<?=PLUGIN_URL?>pdfmake/pdfmake.min.js"></script>
<script src="<?=PLUGIN_URL?>pdfmake/vfs_fonts.js"></script>
<script src="<?=PLUGIN_URL?>datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?=PLUGIN_URL?>datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="<?=PLUGIN_URL?>jquery-validation/jquery.validate.min.js"></script>
<script src="<?=PLUGIN_URL?>jquery-validation/additional-methods.min.js"></script>
<script src="<?=PLUGIN_URL?>select2/js/select2.full.min.js"></script>
<script src="<?=PLUGIN_URL?>tooltip/tooltip.min.js"></script>
<script src="<?=PLUGIN_URL?>toastr/toastr.min.js"></script>
<script src="<?=JS_URL?>addcustom.min.js"></script>
<script src="<?=JS_URL?>ai-chat.js"></script>
