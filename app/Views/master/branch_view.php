<?php echo view('tpl/header.php'); 
echo $add_error_css;
?>
</head>
<body class="horizontal-layout horizontal-menu 2-columns   menu-expanded" data-open="hover"
data-menu="horizontal-menu" data-col="2-columns">
<?php echo view('tpl/navbar.php'); ?>
  <div class="app-content content">
    <div class="content-wrapper">
      <div class="content-header row">
          <div class="content-header-left col-md-6 col-12 mb-1">
          <h3 class="content-header-title"><?=$content_title?></h3>
          </div>
        <div class="content-header-right breadcrumbs-right breadcrumbs-top col-md-6 col-12">
          <div class="breadcrumb-wrapper col-12">
           <?=$breadcrumb?>
          </div>
        </div>
      </div>
     
      <div class="content-body">
       <?=$main_content?>
        <!-- s: List -->
        <section id="joblist" class="card">
          <div class="card-header">
            <h4 class="card-title">Data</h4>
            <a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
            <div class="heading-elements">
            <?=card_element_1()?> 
            </div>
          </div>
          <div class="card-content">
            <div class="card-body">
            <div class="table-responsive">
            <table id="data" class="table table-bordered table-striped" width="100%">
              <thead>
                <tr>
                  <th width="8%">No</th>
                  <th>Branch Code</th>
                  <th>Name</th>
                  <th>Address</th>
			            <th>Phone</th>
			            <th>Fax</th>
                  <th width="15%">Action</th>
                </tr>
              </thead>
              <tbody></tbody>
              <tfoot> 
                <tr>
                  <th width="8%">No</th>
                  <th>Branch Code</th>
                  <th>Name</th>
                  <th>Address</th>
			            <th>Phone</th>
			            <th>Fax</th>
                  <th width="15%">Action</th>
                </tr>
              </tfoot>
            </table>
            </div>
            </div>
            </div>
          </div>
        </section>
        <!--/ List -->
        
      </div>
    </div>
  </div>
 <?php echo view('tpl/footer.php'); ?>
 
<script type="text/javascript">
$(document).ready( function () {
   <?=$add_js?>
}); /* e: doc ready */
</script>
</body>
</html>